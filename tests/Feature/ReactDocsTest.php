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

    expect(count($catalog))->toBe(59);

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

test('every react component page strictly follows the single-preview-except-variant-and-size rule and mounts valid demos', function () {
    $components = ReactDocsRegistry::allComponents();
    $demoIndex = file_get_contents(resource_path('js/react/demos/index.tsx'));

    expect(count($components))->toBe(50);

    foreach ($components as $key => $spec) {
        $sections = $spec['sections'];
        expect($sections)->not->toBeEmpty()
            ->and($sections[0]['id'])->toBe('overview')
            ->and(count($sections))->toBeLessThanOrEqual(3);

        foreach ($sections as $idx => $section) {
            if ($idx > 0) {
                expect($section['id'])->toBeIn(['variants', 'sizes']);
            }
            if (! empty($section['previews'])) {
                foreach ($section['previews'] as $preview) {
                    expect($demoIndex)->toContain("'".$preview['demo']."':");
                }
            } else {
                expect($demoIndex)->toContain("'".$section['demo']."':");
            }
        }
    }

    expect($components['chart']['sections'])->toHaveCount(2);
    expect($components['chart']['sections'][0]['demo'])->toBe('chart-overview');
    expect($components['chart']['sections'][1]['id'])->toBe('variants');

    $buttonHtml = $this->get(route('docs.react.button.index'))->assertOk()->getContent();
    expect($buttonHtml)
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
    $sidebarCss = file_get_contents(resource_path('css/vibe/layouts/sidebar.css'));
    expect($alertTsx)
        ->toContain('open:flex open:flex-col')
        ->not->toMatch("/dialog[^>]+className=\\{cn\\([^)]*'[^']*\\bflex flex-col\\b/s");
    expect($sheetTsx)->toContain('open:flex open:flex-col');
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
