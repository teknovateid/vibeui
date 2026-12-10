<?php

declare(strict_types=1);

use App\Support\DocsCatalog;
use App\Support\ReactDocsRegistry;
use Illuminate\Support\Arr;

test('root url keeps serving 200 and legacy /docs routes redirect cleanly to /docs/blade', function () {
    $this->get('/')->assertStatus(200);

    $this->get('/docs')->assertRedirect('/docs/blade');
    $this->get('/docs/button')->assertRedirect('/docs/blade/button');
    $this->get('/docs/auth/installation')->assertRedirect('/docs/blade/auth/installation');
    $this->get('/docs/livewire')->assertRedirect('/docs/blade');
    $this->get('/docs/livewire/button')->assertRedirect('/docs/blade/button');
});

test('all react catalog routes render 200 in en and id locales without translation leaks or Livewire exclusions', function () {
    $catalog = DocsCatalog::react();

    expect(count($catalog))->toBe(60);

    foreach (['en', 'id'] as $locale) {
        foreach ($catalog as $entry) {
            $response = $this->withSession(['locale' => $locale])->get(route($entry['route']));
            $response->assertStatus(200);

            $html = $response->getContent();
            $visible = preg_replace('#<pre[^>]*>.*?</pre>#is', '', $html);
            $visible = preg_replace('#<code[^>]*>.*?</code>#is', '', $visible);

            expect($visible)->not->toMatch('/\bdocs\/[a-z0-9_-]+\.[a-z0-9_.-]+/i');

            expect($html)
                ->not->toContain('/docs/blade/datatable')
                ->not->toContain('/docs/livewire/datatable')
                ->not->toContain('/docs/react/datatable')
                ->not->toContain('/docs/react/auth');

            $adjacent = DocsCatalog::adjacent($entry['route']);
            if ($adjacent['next']) {
                expect($html)->toContain(route($adjacent['next']['route']));
            }
            if ($adjacent['prev']) {
                expect($html)->toContain(route($adjacent['prev']['route']));
            }
        }
    }
});

test('every react component page strictly follows the gold-standard docs structure and mounts valid demos', function () {
    $components = ReactDocsRegistry::allComponents();
    $demoIndex = file_get_contents(resource_path('js/react/demos/index.tsx'));

    expect(count($components))->toBe(50);

    foreach ($components as $key => $spec) {
        $heroPreview = $spec['heroPreview'] ?? null;
        expect($heroPreview)->toBeArray()->not->toBeEmpty()
            ->and($demoIndex)->toContain("'".$heroPreview['demo']."':");

        expect($spec['installSlug'] ?? null)->toBeString()->not->toBeEmpty()
            ->and($spec['usage'] ?? null)->toBeArray()->not->toBeEmpty();

        foreach ($spec['props'] ?? [] as $row) {
            expect((string) ($row[0] ?? ''))->not->toContain(' / ');
        }

        foreach ($spec['propGroups'] ?? [] as $group) {
            foreach ($group['items'] ?? [] as $row) {
                expect((string) ($row[0] ?? ''))->not->toContain(' / ');
            }
        }

        $sections = $spec['sections'];
        expect($sections)->not->toBeEmpty();

        $seenIds = [];
        foreach ($sections as $section) {
            expect($section['id'])->not->toBeIn($seenIds);
            $seenIds[] = $section['id'];

            if (! empty($section['previews'])) {
                foreach ($section['previews'] as $preview) {
                    expect($demoIndex)->toContain("'".$preview['demo']."':");
                }
            } elseif (! empty($section['demo'])) {
                expect($demoIndex)->toContain("'".$section['demo']."':");
            }
        }
    }

    expect($components['input']['sections'])->toHaveCount(9);
    expect($components['input']['propGroups'][0]['id'])->toBe('field-primitives');
    expect($components['modal']['sections'])->toHaveCount(4);
    expect($components['modal']['propGroups'][0]['id'])->toBe('modal-subcomponents');
    expect($components['table']['sections'])->toHaveCount(3);
    expect($components['chart']['heroPreview']['demo'])->toBe('chart-overview');
    expect($components['chart']['sections'])->toHaveCount(2);
    expect($components['chart']['sections'][0]['id'])->toBe('variants');

    $aiHtml = $this->get(route('docs.react.ai'))->assertOk()->getContent();
    expect($aiHtml)
        ->toContain('vibeui-react')
        ->not->toContain('php artisan');

    $buttonHtml = $this->get(route('docs.react.button.index'))->assertOk()->getContent();
    expect($buttonHtml)
        ->toContain('id="installation"')
        ->toContain('id="usage"')
        ->toContain('id="size"')
        ->toContain('id="variants"')
        ->toContain('id="icon"')
        ->toContain('id="pill"')
        ->toContain('id="loading"')
        ->toContain('id="animations-states"')
        ->toContain('id="as-link"')
        ->toContain('id="button-group"')
        ->toContain('id="api-reference"')
        ->toContain('id="preview-button-overview-wrapper"')
        ->toContain('id="preview-button-variants-wrapper"')
        ->toContain('id="preview-button-sizes-wrapper"')
        ->toContain('data-vibe-react-demo="button-overview"')
        ->toContain('data-vibe-react-demo="button-variants"')
        ->toContain('data-vibe-react-demo="button-sizes"');

    $tableHtml = $this->get(route('docs.react.table.index'))->assertOk()->getContent();
    expect($tableHtml)
        ->toContain('data-vibe-react-demo="table-variant-default"')
        ->toContain('data-vibe-react-demo="table-variant-striped"')
        ->toContain('data-vibe-react-demo="table-variant-bordered"')
        ->toContain('data-vibe-react-demo="table-variant-flush"')
        ->not->toContain('data-vibe-react-demo="table-variants"');

    $modalHtml = $this->get(route('docs.react.modal.index'))->assertOk()->getContent();
    expect($modalHtml)
        ->toContain('data-vibe-react-demo="modal-overview"')
        ->toContain('data-vibe-react-demo="modal-variants"')
        ->toContain('data-vibe-react-demo="modal-sizes"');

    $chartHtml = $this->get(route('docs.react.chart.index'))->assertOk()->getContent();
    expect($chartHtml)
        ->toContain('data-vibe-react-demo="chart-overview"')
        ->toContain('data-vibe-react-demo="chart-variant-bar"')
        ->toContain('data-vibe-react-demo="chart-variant-line"')
        ->toContain('data-vibe-react-demo="chart-variant-doughnut"')
        ->not->toContain('data-vibe-react-demo="chart-showcase"');

    $layoutsHtml = $this->get(route('docs.react.layouts'))->assertOk()->getContent();
    expect($layoutsHtml)
        ->toContain('data-vibe-react-demo="layout-sidebar"')
        ->toContain('data-vibe-react-demo="layout-topbar"')
        ->not->toContain('data-vibe-react-demo="layouts-demo"');
});

test('react docs installation page covers npm/npx and Tera setup without PHP/Composer commands and dialog styling stays gated', function () {
    $this->withVite();

    $response = $this->get(route('docs.react.installation'));
    $response->assertStatus(200)
        ->assertSee('npm install vibeui', false)
        ->assertSee('npx vibeui init', false)
        ->assertSee('meta name="color-scheme"', false)
        ->assertSee('react-docs.tsx', false)
        ->assertDontSee('composer require teknovate/vibeui', false)
        ->assertDontSee('php artisan vibe:install', false);

    $alertTsx = file_get_contents(resource_path('js/react/components/Alert.tsx'));
    $sheetTsx = file_get_contents(resource_path('js/react/components/Sheet.tsx'));
    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    $sidebarCss = file_get_contents(resource_path('css/vibe/layouts/sidebar.css'));
    expect($alertTsx)
        ->toContain('open:flex flex-col')
        ->not->toContain('open:flex open:flex-col')
        ->not->toMatch("/dialog[^>]+className=\\{cn\\([^)]*'[^']*(?<!open:)\\bflex flex-col\\b/s");
    expect($sheetTsx)
        ->toContain('open:flex flex-col')
        ->toContain('`vibe-sheet-${position}`')
        ->not->toContain('rounded-none')
        ->not->toContain('open:flex open:flex-col');
    expect($vibeCss)->toContain(':where(.vibe-sheet)');
    expect($sidebarCss)
        ->toContain('--vibe-component-radius: var(--radius-xl, calc(var(--radius, 0.5rem) * 1.25));')
        ->not->toContain('--vibe-component-radius: var(--radius-5xl');
});

test('en and id react docs translation files share identical key parity', function () {
    $enKeys = array_keys(Arr::dot(require base_path('lang/en/docs/react.php')));
    $idKeys = array_keys(Arr::dot(require base_path('lang/id/docs/react.php')));

    sort($enKeys);
    sort($idKeys);

    expect($idKeys)->toBe($enKeys);
});

test('functional buttons default to secondary instead of outline across react and blade components', function () {
    expect(file_get_contents(resource_path('js/react/components/DynamicForm.tsx')))
        ->toContain('variant="secondary"')
        ->not->toContain('variant="outline"');

    expect(file_get_contents(resource_path('js/react/components/QrCode.tsx')))
        ->toContain('variant="secondary"')
        ->not->toContain('variant="outline"');

    expect(file_get_contents(resource_path('js/react/components/Table.tsx')))
        ->toContain('variant="secondary"')
        ->not->toContain('variant="outline"');

    expect(file_get_contents(resource_path('views/vibe/stepper/previous.blade.php')))
        ->toContain("'variant' => 'secondary'")
        ->not->toContain("'variant' => 'outline'");

    expect(file_get_contents(resource_path('views/vibe/dynamic-form/index.blade.php')))
        ->toContain("'addButtonVariant' => 'secondary'")
        ->not->toContain("'addButtonVariant' => 'outline'");
});

test('highlight component maintains dark and light contrast and react previews center content', function () {
    $highlightCss = file_get_contents(resource_path('css/vibe/highlightjs.css'));
    $highlightTsx = file_get_contents(resource_path('js/react/components/Highlight.tsx'));
    $highlightBlade = file_get_contents(resource_path('views/vibe/highlight/index.blade.php'));

    expect($highlightCss)
        ->toContain('color-scheme: only light;')
        ->toContain('color-scheme: only dark;')
        ->toContain('.vibe-highlight-title')
        ->toContain('.vibe-highlight-badge')
        ->toContain('.vibe-highlight-btn')
        ->toContain('--hl-header-fg:')
        ->toContain('--hl-syntax-section: #58a6ff;');

    expect($highlightTsx)
        ->toContain('vibe-highlight-title')
        ->toContain('vibe-highlight-badge')
        ->toContain('vibe-highlight-btn')
        ->not->toContain('font-mono text-xs font-semibold text-foreground truncate');

    expect($highlightBlade)
        ->toContain('vibe-highlight-header highlight-header')
        ->toContain('vibe-highlight-title')
        ->toContain('vibe-highlight-badge')
        ->toContain('vibe-highlight-gutter highlight-gutter')
        ->not->toContain('text-foreground truncate');

    foreach ([
        route('docs.react.highlight.index'),
        route('docs.react.input.index'),
        route('docs.react.card.index'),
        route('docs.react.layouts'),
    ] as $url) {
        $html = $this->get($url)->assertOk()->getContent();
        expect($html)->toContain('flex flex-col items-center justify-center');
    }
});

test('react sidebar mirrors blade component hierarchy, icons, and input group labels', function () {
    $html = $this->get(route('docs.react.input.index'))->assertOk()->getContent();

    expect($html)
        ->toContain('Components')
        ->toContain('Standard Input')
        ->toContain('Input Multiple / Tags')
        ->toContain('Input File / Upload')
        ->not->toContain('Form &amp; Inertia Adapter');

    // Every top-level component link and group trigger in react-nav-items renders an icon
    $navItemsSource = file_get_contents(resource_path('views/components/docs/partials/react-nav-items.blade.php'));
    expect($navItemsSource)
        ->toContain("__('docs/react.groups.components')")
        ->toContain("renderIcon('input_group')")
        ->toContain('renderIcon($labelKey)');
});

test('docs inline prose and api tables escape literal html tags, format backticks with vibe badge, and match custom column counts', function () {
    expect(\App\Support\DocsText::inline('Accessible `<canvas role="img">` description.'))
        ->toContain('vibe-badge vibe-badge-sm')
        ->toContain('<code>&lt;canvas role=&quot;img&quot;&gt;</code>');

    expect(\App\Support\DocsText::inline('Native <dialog>, <label>, <Link>, and <a> stay escaped while <strong>bold</strong> and <a href="#top">links</a> stay rich.'))
        ->toBe('Native &lt;dialog&gt;, &lt;label&gt;, &lt;Link&gt;, and &lt;a&gt; stay escaped while <strong>bold</strong> and <a href="#top">links</a> stay rich.');

    expect(\App\Support\DocsText::inline('Preserves `&lt;link rel="preload"&gt;` without double encoding.'))
        ->toContain('vibe-badge vibe-badge-sm')
        ->toContain('<code>&lt;link rel=&quot;preload&quot;&gt;</code>');

    $chartHtml = $this->get(route('docs.react.chart.index'))->assertOk()->getContent();
    expect($chartHtml)
        ->toContain('<code>&lt;canvas role=&quot;img&quot;&gt;</code>')
        ->toContain('<code>px</code>')
        ->toContain('vibe-badge vibe-badge-sm')
        ->not->toContain('<canvas role="img">')
        ->not->toContain('`px`');

    $inputHtml = $this->get(route('docs.react.input.index'))->assertOk()->getContent();
    expect($inputHtml)
        ->toContain('&lt;label&gt;, description, and error messages.')
        ->toContain('underlying &lt;input&gt; element');

    $cardHtml = $this->get(route('docs.react.card.index'))->assertOk()->getContent();
    expect($cardHtml)
        ->toContain('&lt;h3&gt; headline')
        ->toContain('&lt;p&gt; muted subtitle')
        ->toContain('<code>justify-between</code>');

    // Custom 3-column table rows in React AI Guardrails should not render a blank 4th cell
    $aiHtml = $this->get(route('docs.react.ai'))->assertOk()->getContent();
    expect($aiHtml)
        ->toContain('Use React &lt;Input&gt;')
        ->toContain('npx vibeui list / add &lt;slug&gt;')
        ->and(preg_match('/<tr\b(?:(?!<\/tr>).)*?Framework Scope.*?<\/tr>/s', $aiHtml, $rowMatch))->toBe(1)
        ->and(substr_count($rowMatch[0], '<td'))->toBe(3);

    // Trusted Blade formatting tags remain intact
    $bladeDatatable = $this->get(route('docs.datatable.index'))->assertOk()->getContent();
    expect($bladeDatatable)
        ->toContain('<code class="font-mono text-xs">EditableColumn::make()</code>')
        ->toContain('Editable Docs</a>');
});

test('highlight decodes html newline entities in code attributes and renders clean multi-line react cli snippet', function () {
    $reactIndexHtml = $this->get(route('docs.react.index'))->assertOk()->getContent();
    expect($reactIndexHtml)
        ->toContain("npx vibeui init\nnpx vibeui add button input modal table toast")
        ->not->toContain('&#10;')
        ->not->toContain('&amp;#10;');

    $renderedAttrHighlight = \Illuminate\Support\Facades\Blade::render(
        '<vibe:highlight language="bash" code="echo first&#10;echo second" />'
    );
    expect($renderedAttrHighlight)
        ->toContain("echo first\necho second")
        ->not->toContain('&#10;')
        ->not->toContain('&amp;#10;');
});
