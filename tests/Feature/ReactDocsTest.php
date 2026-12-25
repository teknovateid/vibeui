<?php

declare(strict_types=1);

use App\Support\DocsCatalog;
use App\Support\DocsText;
use App\Support\ReactDocsPayload;
use App\Support\ReactDocsRegistry;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * Decode embedded bootstrap payload JSON from the thin React SPA Blade shell.
 *
 * @return array<string, mixed>
 */
function extractReactDocsPayload(string $html): array
{
    expect($html)
        ->toContain('id="vibe-react-docs-root"')
        ->toContain('id="vibe-react-docs-payload"');

    $matched = preg_match(
        '/<script\s+id="vibe-react-docs-payload"\s+type="application\/json">(.*?)<\/script>/s',
        $html,
        $captures,
    );

    expect($matched)->toBe(1, 'Bootstrap payload JSON script missing from React docs shell.');

    return json_decode($captures[1], true, 512, JSON_THROW_ON_ERROR);
}

test('root url keeps serving 200 and legacy /docs routes redirect cleanly to /docs/blade', function () {
    $this->get('/')->assertStatus(200);

    $this->get('/docs')->assertRedirect('/docs/blade');
    $this->get('/docs/button')->assertRedirect('/docs/blade/button');
    $this->get('/docs/auth/installation')->assertRedirect('/docs/blade/auth/installation');
    $this->get('/docs/livewire')->assertRedirect('/docs/blade');
    $this->get('/docs/livewire/button')->assertRedirect('/docs/blade/button');
});

test('all react catalog routes render 200 in en and id locales as pure React SPA payloads without translation leaks or Livewire bloat', function () {
    $catalog = DocsCatalog::react();

    expect(count($catalog))->toBe(72);

    foreach (['en', 'id'] as $locale) {
        foreach ($catalog as $entry) {
            $response = $this->withSession(['locale' => $locale])->get(route($entry['route']));
            $response->assertStatus(200);

            $html = $response->getContent();
            expect($html)
                ->toContain('<meta name="color-scheme" content="light dark">')
                ->not->toContain('livewire.js')
                ->not->toContain('@livewireScripts');

            $payload = extractReactDocsPayload($html);
            $encodedPayload = json_encode($payload, JSON_THROW_ON_ERROR);

            expect($payload['locale'])->toBe($locale)
                ->and($payload['route'])->toBe($entry['route'])
                ->and($encodedPayload)->not->toMatch('/"[^"]*docs\/(?:react|common)\.[a-z0-9_.-]+/i')
                ->not->toContain('/docs/blade/datatable')
                ->not->toContain('/docs/livewire/datatable')
                ->not->toContain('/docs/react/auth');

            $adjacent = DocsCatalog::adjacent($entry['route']);
            if ($adjacent['next']) {
                expect($payload['adjacent']['next']['url'] ?? null)
                    ->toBe(route($adjacent['next']['route'], $adjacent['next']['params'] ?? [], false));
            }
            if ($adjacent['prev']) {
                expect($payload['adjacent']['prev']['url'] ?? null)
                    ->toBe(route($adjacent['prev']['route'], $adjacent['prev']['params'] ?? [], false));
            }
        }
    }

    // SPA JSON payload endpoint and live layout showcase routes work cleanly
    $jsonPayload = $this->withSession(['locale' => 'en'])
        ->getJson(route('docs.react.payload', ['path' => '/docs/react/button']))
        ->assertOk()
        ->json();
    expect($jsonPayload['route'])->toBe('docs.react.button.index')
        ->and($jsonPayload['page']['kind'])->toBe('component')
        ->and($jsonPayload['page']['title'])->toBe('Button');

    foreach (['sidebar', 'sidebar-classic', 'topbar'] as $layoutStyle) {
        $demoHtml = $this->get(route('docs.react.layouts.demo', ['style' => $layoutStyle, 'embed' => 1]))
            ->assertOk()
            ->getContent();
        $demoPayload = extractReactDocsPayload($demoHtml);
        expect($demoPayload['page']['kind'])->toBe('layout-demo')
            ->and($demoPayload['page']['style'])->toBe($layoutStyle)
            ->and($demoPayload['page']['embed'])->toBeTrue();
    }
});

test('react docs navigation payload and blade react nav menu group all 56 components into the five categories', function () {
    app()->setLocale('en');

    $indexPayload = ReactDocsPayload::forRoute('docs.react.index');
    $componentGroups = $indexPayload['navigation'][1]['items'] ?? [];

    expect($indexPayload['navigation'][1]['key'])->toBe('components')
        ->and(array_column($componentGroups, 'label'))
        ->toBe(['Display', 'Input', 'Layout', 'Overlay', 'External'])
        ->and(array_column($componentGroups, 'kind'))
        ->toBe(['group', 'group', 'group', 'group', 'group'])
        ->and(array_column($componentGroups, 'icon'))
        ->toBe(['display_group', 'input_group', 'layout_group', 'overlay_group', 'external_group']);

    foreach ($componentGroups as $group) {
        expect($group['active'])->toBeFalse();
    }

    $groupedChildUrls = collect($componentGroups)
        ->flatMap(fn (array $group): array => array_column($group['items'], 'url'))
        ->values();

    $catalogComponentUrls = collect(DocsCatalog::react())
        ->filter(fn (array $entry): bool => in_array($entry['group'], ['forms', 'actions', 'data_nav'], true))
        ->map(fn (array $entry): string => route($entry['route'], $entry['params'] ?? [], false))
        ->values();

    expect($groupedChildUrls)->toHaveCount(60)
        ->and($catalogComponentUrls)->toHaveCount(60)
        ->and($groupedChildUrls->sort()->values()->all())
        ->toBe($catalogComponentUrls->sort()->values()->all());

    $buttonPayload = ReactDocsPayload::forRoute('docs.react.button.index');
    $buttonGroups = $buttonPayload['navigation'][1]['items'];
    expect(array_column($buttonGroups, 'active', 'label'))->toBe([
        'Display' => false,
        'Input' => true,
        'Layout' => false,
        'Overlay' => false,
        'External' => false,
    ]);

    $renderedReactNav = str_replace(['\\\\/', '\\/'], '/', view('components.docs.partials.react-nav-items')->render());

    foreach ($catalogComponentUrls as $url) {
        expect($renderedReactNav)->toContain($url);
    }

    expect($renderedReactNav)
        ->toContain(route('docs.react.sound', [], false))
        ->toContain(route('docs.react.motion', [], false));

    $lastPos = -1;
    foreach (['Display', 'Input', 'Layout', 'Overlay', 'External'] as $groupLabel) {
        $matched = preg_match('/>\s*' . preg_quote($groupLabel, '/') . '\s*</', $renderedReactNav, $matches, PREG_OFFSET_CAPTURE);
        expect($matched)->toBe(1, "Missing group label {$groupLabel} in react-nav-items");
        $pos = $matches[0][1];
        expect($pos)->toBeGreaterThan($lastPos, "Out-of-order group label {$groupLabel} in react-nav-items");
        $lastPos = $pos;
    }
});

test('every react component page strictly follows the gold-standard docs structure and mounts valid demos', function () {
    $components = ReactDocsRegistry::allComponents();
    $demoIndex = file_get_contents(resource_path('js/react/demos/index.tsx'));

    expect(count($components))->toBe(60);

    foreach ($components as $key => $spec) {
        $heroPreview = $spec['heroPreview'] ?? null;
        expect($heroPreview)->toBeArray()->not->toBeEmpty()
            ->and($demoIndex)->toContain("'" . $heroPreview['demo'] . "':");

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
                    expect($demoIndex)->toContain("'" . $preview['demo'] . "':");
                }
            } elseif (! empty($section['demo'])) {
                expect($demoIndex)->toContain("'" . $section['demo'] . "':");
            }
        }
    }

    expect($components['input']['sections'])->toHaveCount(10);
    expect($components['input']['propGroups'][0]['id'])->toBe('field-primitives');
    expect($components['modal']['sections'])->toHaveCount(10);
    expect(array_column($components['modal']['sections'], 'id'))->toBe([
        'basic-usage',
        'variants',
        'sizes',
        'positions',
        'non-dismissible',
        'animations',
        'form-autofocus',
        'persistence',
        'programmatic-control',
        'composition',
    ]);
    expect($components['modal']['propGroups'][0]['id'])->toBe('modal-subcomponents');
    expect($components['modal']['propGroups'][1]['id'])->toBe('modal-imperative-helpers');
    expect(array_column($components['sheet']['sections'], 'id'))->toContain('basic-usage', 'show-toggle', 'outside-click', 'programmatic-control');
    expect(array_column($components['dropdown']['sections'], 'id'))->toContain('programmatic');
    expect(array_column($components['context']['sections'], 'id'))->toContain('basic-usage', 'programmatic');
    expect(array_column($components['stepper']['sections'], 'id'))->toContain('persistence');
    expect(array_column($components['image']['sections'], 'id'))->toContain('priority');
    expect(array_column($components['show']['sections'], 'id'))->toContain('formatting');
    expect(array_column($components['nav']['sections'], 'id'))->toContain('minified-sheet');
    expect($components['table']['sections'])->toHaveCount(5);
    expect($components['chart']['heroPreview']['demo'])->toBe('chart-overview');
    expect($components['chart']['sections'])->toHaveCount(13);
    expect($components['chart']['sections'][0]['id'])->toBe('variants');

    $aiPayload = extractReactDocsPayload($this->get(route('docs.react.ai'))->assertOk()->getContent());
    $aiJson = json_encode($aiPayload, JSON_THROW_ON_ERROR);
    expect($aiJson)
        ->toContain('vibeui-react')
        ->not->toContain('php artisan');

    $buttonPayload = extractReactDocsPayload($this->get(route('docs.react.button.index'))->assertOk()->getContent());
    $buttonPage = $buttonPayload['page'];
    $buttonSectionIds = array_column($buttonPage['sections'], 'id');
    $buttonDemos = [$buttonPage['heroPreview']['demo']];
    foreach ($buttonPage['sections'] as $section) {
        foreach ($section['previews'] ?? [] as $prev) {
            $buttonDemos[] = $prev['demo'];
        }
    }

    expect($buttonPage['installation']['id'])->toBe('installation')
        ->and($buttonPage['usage']['id'])->toBe('usage')
        ->and($buttonPage['apiReference']['id'])->toBe('api-reference')
        ->and($buttonSectionIds)->toContain('size', 'variants', 'icon', 'pill', 'loading', 'animations-states', 'as-link', 'button-group')
        ->and($buttonDemos)->toContain('button-overview', 'button-variants', 'button-sizes');

    $tablePayload = extractReactDocsPayload($this->get(route('docs.react.table.index'))->assertOk()->getContent());
    $tableDemos = [];
    foreach ($tablePayload['page']['sections'] as $section) {
        foreach ($section['previews'] ?? [] as $prev) {
            $tableDemos[] = $prev['demo'];
        }
    }
    expect($tableDemos)
        ->toContain('table-variant-default', 'table-variant-striped', 'table-variant-bordered', 'table-variant-flush')
        ->not->toContain('table-variants');

    $modalPayload = extractReactDocsPayload($this->get(route('docs.react.modal.index'))->assertOk()->getContent());
    $modalDemos = [$modalPayload['page']['heroPreview']['demo']];
    foreach ($modalPayload['page']['sections'] as $section) {
        foreach ($section['previews'] ?? [] as $prev) {
            $modalDemos[] = $prev['demo'];
        }
    }
    expect($modalDemos)->toContain('modal-overview', 'modal-variants', 'modal-sizes');

    $chartPayload = extractReactDocsPayload($this->get(route('docs.react.chart.index'))->assertOk()->getContent());
    $chartDemos = [$chartPayload['page']['heroPreview']['demo']];
    foreach ($chartPayload['page']['sections'] as $section) {
        foreach ($section['previews'] ?? [] as $prev) {
            $chartDemos[] = $prev['demo'];
        }
    }
    expect($chartDemos)
        ->toContain('chart-overview', 'chart-variant-bar', 'chart-variant-line', 'chart-variant-doughnut')
        ->not->toContain('chart-showcase');

    $layoutsPayload = extractReactDocsPayload($this->get(route('docs.react.layouts'))->assertOk()->getContent());
    $liveLayoutDemos = $layoutsPayload['page']['sections'][0]['liveLayoutDemos'] ?? [];
    $layoutSectionIds = array_column($layoutsPayload['page']['sections'], 'id');
    expect($layoutSectionIds)->toContain('shells', 'create-layout', 'inertia-router', 'custom-composition', 'guidelines', 'api-reference')
        ->and(array_column($liveLayoutDemos, 'slug'))->toBe(['sidebar', 'sidebar-classic', 'topbar'])
        ->and($liveLayoutDemos[0]['iframeUrl'])->toBe('/docs/react/layouts/demo/sidebar?embed=1')
        ->and($liveLayoutDemos[1]['iframeUrl'])->toBe('/docs/react/layouts/demo/sidebar-classic?embed=1')
        ->and($liveLayoutDemos[2]['iframeUrl'])->toBe('/docs/react/layouts/demo/topbar?embed=1')
        ->and($liveLayoutDemos[0]['codeTabs'][1]['code'])->toContain('export function SidebarLayout')
        ->and($liveLayoutDemos[1]['codeTabs'][1]['code'])->toContain('export function SidebarClassicLayout')
        ->and($liveLayoutDemos[2]['codeTabs'][1]['code'])->toContain('export function TopbarLayout');

    $pagesPayload = extractReactDocsPayload($this->get(route('docs.react.pages'))->assertOk()->getContent());
    $pagesSectionIds = array_column($pagesPayload['page']['sections'], 'id');
    expect($pagesPayload['page']['callout'] ?? null)->toBeNull()
        ->and($pagesPayload['page']['sections'][0]['divider'] ?? false)->toBeFalse()
        ->and($pagesSectionIds)->toContain('standard-page', 'list-page', 'form-page', 'routing', 'checklist');

    $designPayload = extractReactDocsPayload($this->get(route('docs.react.design_system'))->assertOk()->getContent());
    $designJson = json_encode($designPayload['page'], JSON_THROW_ON_ERROR);
    expect($designJson)
        ->not->toContain('--accent')
        ->not->toContain('bg-accent');
});

test('react docs installation page covers npm/npx and Tera setup without PHP/Composer commands and dialog styling stays gated', function () {
    $this->withVite();

    $response = $this->get(route('docs.react.installation'));
    $response->assertStatus(200);
    $payload = extractReactDocsPayload($response->getContent());
    $encoded = json_encode($payload['page'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

    expect($encoded)
        ->toContain('npm install @teknovate/vibeui')
        ->toContain('npx vibe install')
        ->toContain('npx vibe init')
        ->toContain('npx vibe layout')
        ->toContain('npx vibe page')
        ->toContain('color-scheme')
        ->toContain('ToastProvider')
        ->toContain('AlertProvider')
        ->not->toContain('composer require teknovate/vibeui')
        ->not->toContain('php artisan vibe:install');

    expect($response->getContent())->toContain('react-docs.tsx');

    $alertTsx = file_get_contents(resource_path('js/react/components/Alert.tsx'));
    $sheetTsx = file_get_contents(resource_path('js/react/components/Sheet.tsx'));
    $sidebarLayoutTsx = file_get_contents(resource_path('js/react/layouts/SidebarLayout.tsx'));
    $buttonTsx = file_get_contents(resource_path('js/react/components/Button.tsx'));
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
    expect($sidebarLayoutTsx)
        ->toContain('sidebarContent')
        ->toContain('sidebarHeaderExtra')
        ->toContain('collapsible');
    expect($buttonTsx)->toContain('vibe-button-group-segmented');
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
    $reactDocsPreviewTsx = file_get_contents(resource_path('js/react-docs/components/DocsPreview.tsx'));
    $reactDocsEntry = file_get_contents(resource_path('js/react-docs.tsx'));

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
        ->toContain('registerVibeHighlightEngine')
        ->not->toContain('font-mono text-xs font-semibold text-foreground truncate');

    expect($highlightBlade)
        ->toContain('vibe-highlight-header highlight-header')
        ->toContain('vibe-highlight-title')
        ->toContain('vibe-highlight-badge')
        ->toContain('vibe-highlight-gutter highlight-gutter')
        ->not->toContain('text-foreground truncate');

    expect($reactDocsPreviewTsx)->toContain('flex flex-col items-center justify-center');
    expect($reactDocsEntry)->toContain('registerVibeHighlightEngine(hljs)');
});

test('react sidebar mirrors blade component hierarchy, icons, and input group labels', function () {
    $payload = extractReactDocsPayload($this->get(route('docs.react.input.index'))->assertOk()->getContent());
    $navJson = json_encode($payload['navigation'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    expect($payload['navigation'])->toHaveCount(2)
        ->and($payload['navigation'][0]['key'])->toBe('get_started')
        ->and($payload['navigation'][1]['key'])->toBe('components')
        ->and($navJson)
        ->toContain('Components')
        ->toContain('Standard Input')
        ->toContain('Input Multiple / Tags')
        ->toContain('Input File / Upload')
        ->not->toContain('Form & Inertia Adapter');

    $navIconsSource = file_get_contents(resource_path('js/react-docs/components/navIcons.tsx'));
    foreach ($payload['navigation'] as $section) {
        foreach ($section['items'] as $item) {
            expect($item['icon'] ?? null)->toBeString()->not->toBeEmpty();
            expect($navIconsSource)->toContain($item['icon']);
        }
    }
});

test('docs inline prose and api tables escape literal html tags, format backticks with vibe badge, and match custom column counts', function () {
    expect(DocsText::inline('Accessible `<canvas role="img">` description.'))
        ->toContain('vibe-badge vibe-badge-sm')
        ->toContain('<code>&lt;canvas role=&quot;img&quot;&gt;</code>');

    expect(DocsText::inline('Native <dialog>, <label>, <Link>, and <a> stay escaped while <strong>bold</strong> and <a href="#top">links</a> stay rich.'))
        ->toBe('Native &lt;dialog&gt;, &lt;label&gt;, &lt;Link&gt;, and &lt;a&gt; stay escaped while <strong>bold</strong> and <a href="#top">links</a> stay rich.');

    expect(DocsText::inline('Preserves `&lt;link rel="preload"&gt;` without double encoding.'))
        ->toContain('vibe-badge vibe-badge-sm')
        ->toContain('<code>&lt;link rel=&quot;preload&quot;&gt;</code>');

    $docsInlineTsx = file_get_contents(resource_path('js/react-docs/components/DocsInlineText.tsx'));
    expect($docsInlineTsx)
        ->toContain('InlineCodeBadge')
        ->toContain('isSafeHref')
        ->not->toContain('dangerouslySetInnerHTML');

    $chartPayload = ReactDocsPayload::forRoute('docs.react.chart.index');
    $chartText = implode("\n", Arr::flatten($chartPayload['page']));
    expect($chartText)
        ->toContain('`<canvas role="img">`')
        ->toContain('`px`');

    $aiPayload = ReactDocsPayload::forRoute('docs.react.ai');
    $guardrailsTable = $aiPayload['page']['sections'][2]['tables'][0];
    expect($guardrailsTable['headers'])->toBe(['Rule', 'Avoid', 'Use Instead'])
        ->and($guardrailsTable['items'][0])->toHaveCount(3);

    $bladeDatatable = $this->get(route('docs.datatable.index'))->assertOk()->getContent();
    expect($bladeDatatable)
        ->toContain('<code class="font-mono text-xs">EditableColumn::make()</code>')
        ->toContain('Editable Docs</a>');
});

test('highlight decodes html newline entities in code attributes and renders clean multi-line react cli snippet', function () {
    $reactIndexPayload = extractReactDocsPayload($this->get(route('docs.react.index'))->assertOk()->getContent());
    $cliCode = $reactIndexPayload['page']['sections'][0]['highlights'][1]['code'] ?? '';
    expect($cliCode)
        ->toBe("npx vibe init\nnpx vibe add button input modal table toast")
        ->not->toContain('&#10;');

    $renderedAttrHighlight = Blade::render(
        '<vibe:highlight language="bash" code="echo first&#10;echo second" />'
    );
    expect($renderedAttrHighlight)
        ->toContain("echo first\necho second")
        ->not->toContain('&#10;')
        ->not->toContain('&amp;#10;');
});

test('all react translation files maintain 100% EN/ID key parity and vibeui CLI registry resolves cleanly', function () {
    foreach (['react.php', 'react/actions.php', 'react/forms.php', 'react/overlays.php', 'react/datatable.php', 'react/chart.php', 'react/date-time.php', 'react/form.php', 'react/pagination.php', 'react/slider.php', 'react/textarea.php', 'react/toc.php', 'react/todo.php', 'react/calendar.php', 'react/chat.php'] as $rel) {
        $en = require base_path("lang/en/docs/{$rel}");
        $id = require base_path("lang/id/docs/{$rel}");

        $enKeys = array_keys(Arr::dot($en));
        $idKeys = array_keys(Arr::dot($id));

        expect($enKeys)->toBe($idKeys, "EN/ID key mismatch in {$rel}");
    }

    foreach ([
        'docs.react.modal.index' => ['size', "'2xl'"],
        'docs.react.clipboard.index' => ['variant', "'outline'"],
        'docs.react.grid-list.index' => ['defaultLayout', "'list'"],
        'docs.react.empty.index' => ['variant', "'default'"],
        'docs.react.editable.index' => ['native', 'false'],
        'docs.react.pagination.index' => ['mode', "'standard'"],
        'docs.react.toc.index' => ['offset', '72'],
    ] as $routeName => [$propName, $expectedDefault]) {
        $payload = ReactDocsPayload::forRoute($routeName);
        $props = $payload['page']['apiReference']['tables'][0]['items'] ?? [];
        $matched = collect($props)->first(fn (array $row): bool => ($row[0] ?? null) === $propName);

        expect($matched)->not->toBeNull("Missing prop row {$propName} on {$routeName}")
            ->and($matched[2] ?? null)->toBe($expectedDefault);
    }

    $cliPath = base_path('packages/vibeui/bin/cli.mjs');
    $cliContent = File::get($cliPath);
    foreach (['pagination', 'toc', 'select-remote', 'textarea-prompt', 'choice-group', 'field', 'vibe-form', 'input-tags', 'calendar', 'chat'] as $slug) {
        expect($cliContent)->toContain($slug);
    }

    expect($cliContent)->toContain('collectTransitiveFiles');

    expect(File::exists(base_path('packages/vibeui/src/components/Pagination.tsx')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/components/Toc.tsx')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/components/TextareaPrompt.tsx')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/components/Calendar.tsx')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/components/Chat.tsx')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/components/SelectRemote.tsx')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/layouts/SidebarClassicLayout.tsx')))->toBeTrue();

    $bladeSlugs = collect(DocsCatalog::blade())->pluck('route')->all();
    foreach (['docs.separator.index', 'docs.skeleton.index', 'docs.empty.index', 'docs.stat.index', 'docs.pagination.index', 'docs.toc.index', 'docs.calendar.index', 'docs.chat.index'] as $bladeRoute) {
        expect($bladeSlugs)->toContain($bladeRoute);
    }
});

test('all react docs payloads in en and id locales exclude rust, axum, tera, cargo, and vite plus framing', function () {
    $catalog = DocsCatalog::react();
    $forbiddenPattern = '/\b(rust|axum|tera|cargo|vite plus)\b/i';

    foreach (['en', 'id'] as $locale) {
        app()->setLocale($locale);

        foreach ($catalog as $entry) {
            $payload = ReactDocsPayload::forRoute($entry['route']);
            $encoded = json_encode($payload['page'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

            expect($encoded)->not->toMatch(
                $forbiddenPattern,
                "Unexpected Rust-stack reference found on {$entry['route']} ({$locale})"
            );
        }

        foreach (['sidebar', 'sidebar-classic', 'topbar'] as $style) {
            $demoPayload = ReactDocsPayload::forRoute('docs.react.layouts.demo', $style);
            expect($demoPayload['page']['demoStrings'])->toBeArray()->not->toBeEmpty();
            $encodedDemo = json_encode($demoPayload['page'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            expect($encodedDemo)->not->toMatch($forbiddenPattern);
        }
    }

    app()->setLocale('en');
});

test('react skeleton docs include load-more, infinite-scroll, and modal loading sections in EN and ID', function () {
    foreach (['en', 'id'] as $locale) {
        app()->setLocale($locale);
        $payload = ReactDocsPayload::forRoute('docs.react.skeleton.index');
        $sectionIds = array_column($payload['page']['sections'], 'id');

        expect($sectionIds)->toContain('variants', 'toggle', 'load-more', 'infinite-scroll', 'modal-loading');
    }

    app()->setLocale('en');
});

test('react sound docs page renders presets, assets, configuration, and api reference in EN and ID', function () {
    foreach (['en', 'id'] as $locale) {
        app()->setLocale($locale);
        $payload = ReactDocsPayload::forRoute('docs.react.sound');
        $sectionIds = array_column($payload['page']['sections'], 'id');

        expect($payload['page']['kind'])->toBe('foundation')
            ->and($sectionIds)->toBe(['presets', 'assets', 'provider-config', 'custom-code', 'api-reference'])
            ->and($payload['page']['sections'][0]['demo'])->toBe('sound-presets')
            ->and($payload['page']['sections'][1]['demo'])->toBe('sound-assets');
    }

    app()->setLocale('en');
});

test('react motion docs page renders playground, presets, sequence, scroll, defaults, and api reference in EN and ID', function () {
    foreach (['en', 'id'] as $locale) {
        app()->setLocale($locale);
        $payload = ReactDocsPayload::forRoute('docs.react.motion');
        $sectionIds = array_column($payload['page']['sections'], 'id');

        expect($payload['page']['kind'])->toBe('foundation')
            ->and($sectionIds)->toBe(['playground', 'presets', 'sequence-registry', 'scroll-linked', 'component-defaults', 'api-reference'])
            ->and($payload['page']['sections'][0]['demo'])->toBe('motion-playground')
            ->and($payload['page']['sections'][1]['demo'])->toBe('motion-presets')
            ->and($payload['page']['sections'][2]['demo'])->toBe('motion-sequence')
            ->and($payload['page']['sections'][3]['demo'])->toBe('motion-scroll')
            ->and($payload['page']['sections'][4]['demo'])->toBe('motion-defaults');
    }

    app()->setLocale('en');

    expect(File::exists(base_path('packages/vibeui/src/lib/motion.ts')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/lib/motion-engine.js')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/src/hooks/useVibeMotion.ts')))->toBeTrue()
        ->and(File::get(base_path('packages/vibeui/bin/cli.mjs')))->toContain('motion');
});

test('modal supports only solid opaque surface variants across blade and react', function () {
    $bladeModalExamples = $this->get(route('docs.modal.index'))->assertOk()->getContent();
    expect($bladeModalExamples)
        ->toContain('modal-variant-default-live', 'modal-variant-elevated-live', 'modal-variant-container-live')
        ->not->toContain('modal-variant-outline-live')
        ->not->toContain('modal-variant-ghost-live')
        ->not->toContain('modal-variant-flat-live')
        ->not->toContain('modal-variant-muted-live');

    $modalPayload = extractReactDocsPayload($this->get(route('docs.react.modal.index'))->assertOk()->getContent());
    $variantsSection = collect($modalPayload['page']['sections'] ?? [])->firstWhere('id', 'variants');
    expect($variantsSection['description'] ?? '')
        ->toContain('default', 'elevated', 'container')
        ->not->toContain('outline')
        ->not->toContain('ghost')
        ->not->toContain('flat')
        ->not->toContain('muted');

    $modalSpec = ReactDocsRegistry::allComponents()['modal'];
    $modalProps = collect($modalSpec['props'] ?? [])->keyBy(fn ($row) => $row[0] ?? '');
    expect($modalProps->get('variant')[1] ?? '')->toBe("'default' | 'elevated' | 'container'");
});

test('vibeui package builds self-contained dist entrypoints and CLI copies complete typed files without __tests__', function () {
    $pkg = json_decode(File::get(base_path('packages/vibeui/package.json')), true, 512, JSON_THROW_ON_ERROR);

    expect($pkg['main'] ?? null)->toBe('./dist/index.js')
        ->and($pkg['types'] ?? null)->toBe('./dist/index.d.ts')
        ->and($pkg['bin']['vibe'] ?? null)->toBe('bin/cli.mjs')
        ->and(array_key_exists('vibeui', $pkg['bin'] ?? []))->toBeFalse()
        ->and($pkg['exports']['.']['default'] ?? null)->toBe('./dist/index.js')
        ->and($pkg['exports']['.']['types'] ?? null)->toBe('./dist/index.d.ts')
        ->and($pkg['files'] ?? [])->toContain('dist')
        ->and(File::exists(base_path('packages/vibeui/dist/index.js')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/dist/index.d.ts')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/dist/lib/motion-engine.d.ts')))->toBeTrue()
        ->and(File::exists(base_path('packages/vibeui/dist/lib/sound-engine.d.ts')))->toBeTrue()
        ->and(File::isDirectory(base_path('packages/vibeui/src/components/__tests__')))->toBeFalse()
        ->and(File::get(base_path('packages/vibeui/src/lib/motion.ts')))->not->toContain('../../vibe/motion.js');

    foreach (['sidebar.css', 'sidebar-classic.css', 'topbar.css'] as $layoutCss) {
        $bundledLayoutCss = base_path('packages/vibeui/styles/layouts/'.$layoutCss);
        expect(File::exists($bundledLayoutCss))->toBeTrue("Missing bundled layout CSS: {$layoutCss}")
            ->and(File::get($bundledLayoutCss))
            ->not->toContain('@reference')
            ->toContain('max-width: var(--container-7xl, 80rem);');
    }

    $tempRoot = sys_get_temp_dir().'/vibeui-cli-check-'.uniqid('', true);

    try {
        File::ensureDirectoryExists($tempRoot.'/src');
        File::put($tempRoot.'/src/index.css', "@import \"tailwindcss\";\n");

        $bareMenu = Process::path($tempRoot)->input('')->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
        ]);
        expect($bareMenu->successful())->toBeTrue($bareMenu->errorOutput()."\n".$bareMenu->output())
            ->and($bareMenu->output())->toContain('Available commands:')
            ->and($bareMenu->output())->toContain('[1] install')
            ->and($bareMenu->output())->toContain('[2] layout')
            ->and($bareMenu->output())->toContain('[3] page')
            ->and($bareMenu->output())->toContain('[4] add')
            ->and($bareMenu->output())->toContain('[5] init')
            ->and($bareMenu->output())->toContain('[6] list');

        $installRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'install',
        ]);
        expect($installRes->successful())->toBeTrue($installRes->errorOutput()."\n".$installRes->output())
            ->and(File::get($tempRoot.'/src/index.css'))->toContain('@import "@teknovate/vibeui/styles.css";');

        $layoutRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'layout',
            'admin',
            '--style',
            'sidebar',
            '--router',
            'react-router',
        ]);
        expect($layoutRes->successful())->toBeTrue($layoutRes->errorOutput()."\n".$layoutRes->output())
            ->and(File::exists($tempRoot.'/src/layouts/AdminLayout.tsx'))->toBeTrue()
            ->and(File::get($tempRoot.'/src/layouts/AdminLayout.tsx'))->toContain('{content ?? item.label}')
            ->and(File::exists($tempRoot.'/src/pages/admin/Index.tsx'))->toBeTrue();

        $pageRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'page',
            'admin',
            'invoices',
            '--type',
            'list',
        ]);
        expect($pageRes->successful())->toBeTrue($pageRes->errorOutput()."\n".$pageRes->output())
            ->and(File::exists($tempRoot.'/src/pages/admin/InvoicesPage.tsx'))->toBeTrue()
            ->and(File::get($tempRoot.'/src/layouts/AdminLayout.tsx'))->toContain("href: '/admin/invoices'");

        $addAll = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'add',
            'all',
            '--dir',
            'src/vibe',
        ]);
        expect($addAll->successful())->toBeTrue($addAll->errorOutput()."\n".$addAll->output());

        foreach ([
            'index.ts',
            'components/Editor.tsx',
            'components/Filepond.tsx',
            'components/Preview.tsx',
            'components/Seo.tsx',
            'components/ChatConfirm.tsx',
            'lib/motion-engine.js',
            'lib/motion-engine.d.ts',
            'lib/sound-engine.js',
            'lib/sound-engine.d.ts',
        ] as $relPath) {
            expect(File::exists($tempRoot.'/src/vibe/'.$relPath))->toBeTrue("Missing CLI file: {$relPath}");
        }
    } finally {
        File::deleteDirectory($tempRoot);
    }
});

test('vibe CLI scaffolds non-Laravel Next.js App Router projects cleanly without Laravel paths', function () {
    $tempRoot = sys_get_temp_dir().'/vibeui-nextjs-check-'.uniqid('', true);

    try {
        File::ensureDirectoryExists($tempRoot.'/app');
        File::ensureDirectoryExists($tempRoot.'/public');
        File::put($tempRoot.'/package.json', json_encode([
            'name' => 'next-app',
            'dependencies' => ['next' => '^15.0.0', 'react' => '^19.0.0'],
        ], JSON_PRETTY_PRINT));
        File::put($tempRoot.'/app/globals.css', "@import \"tailwindcss\";\n");

        $installRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'install',
        ]);
        expect($installRes->successful())->toBeTrue($installRes->errorOutput()."\n".$installRes->output())
            ->and(File::get($tempRoot.'/app/globals.css'))->toContain('@import "@teknovate/vibeui/styles.css";');

        $addRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'add',
            'button',
        ]);
        expect($addRes->successful())->toBeTrue($addRes->errorOutput()."\n".$addRes->output())
            ->and(File::exists($tempRoot.'/components/vibe/components/Button.tsx'))->toBeTrue()
            ->and(File::isDirectory($tempRoot.'/resources'))->toBeFalse();

        $initRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'init',
        ]);
        expect($initRes->successful())->toBeTrue($initRes->errorOutput()."\n".$initRes->output())
            ->and(File::exists($tempRoot.'/app/vibe/index.css'))->toBeTrue()
            ->and(File::exists($tempRoot.'/app/vibe/layouts/sidebar.css'))->toBeTrue()
            ->and(File::exists($tempRoot.'/app/vibe/layouts/sidebar-classic.css'))->toBeTrue()
            ->and(File::exists($tempRoot.'/app/vibe/layouts/topbar.css'))->toBeTrue()
            ->and(File::isDirectory($tempRoot.'/resources'))->toBeFalse();

        $layoutRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'layout',
            'admin',
            '--style',
            'sidebar',
        ]);
        expect($layoutRes->successful())->toBeTrue($layoutRes->errorOutput()."\n".$layoutRes->output())
            ->and(File::exists($tempRoot.'/app/admin/layout.tsx'))->toBeTrue()
            ->and(File::exists($tempRoot.'/app/admin/page.tsx'))->toBeTrue();

        $layoutCode = File::get($tempRoot.'/app/admin/layout.tsx');
        expect($layoutCode)
            ->toContain("'use client';")
            ->toContain("from 'next/navigation'")
            ->toContain('usePathname')
            ->toContain("from 'next/link'")
            ->toContain('SidebarLayout');

        $pageRes = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'page',
            'admin',
            'invoices',
            '--type',
            'list',
        ]);
        expect($pageRes->successful())->toBeTrue($pageRes->errorOutput()."\n".$pageRes->output())
            ->and(File::exists($tempRoot.'/app/admin/invoices/page.tsx'))->toBeTrue()
            ->and(File::get($tempRoot.'/app/admin/layout.tsx'))->toContain("href: '/admin/invoices'");

        $invoiceCode = File::get($tempRoot.'/app/admin/invoices/page.tsx');
        expect($invoiceCode)
            ->toContain("'use client';")
            ->not->toContain('AdminLayout');
    } finally {
        File::deleteDirectory($tempRoot);
    }
});
