<?php

declare(strict_types=1);

use App\Support\DocsCatalog;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;

test('docs show page renders successfully', function () {
    $response = $this->get('/docs/blade/show');

    $response->assertStatus(200);
    $response->assertSee('vibe:button.show', false);
    $response->assertSee('vibe:show.each', false);
    $response->assertSee('vibe:show:attr', false);
    $response->assertSee('VibeShow.populate', false);
});

test('docs button page renders standardized sections, uniform subcomponents, one-prop-per-row tables, and full en/id parity', function () {
    $enLang = require lang_path('en/docs/button.php');
    $idLang = require lang_path('id/docs/button.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enLang)))
        ->toBe(array_keys(\Illuminate\Support\Arr::dot($idLang)));

    foreach (['button_props', 'group_props', 'show_props', 'edit_props', 'delete_props'] as $tableKey) {
        foreach ($enLang['api'][$tableKey] as $row) {
            expect($row)->toHaveCount(4)
                ->and($row[0])->not->toContain(' / ');
        }
        foreach ($idLang['api'][$tableKey] as $row) {
            expect($row)->toHaveCount(4)
                ->and($row[0])->not->toContain(' / ');
        }
    }

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/button');
        $html = $response->assertStatus(200)->getContent();

        $response->assertSee('vibe:button.group', false);
        $response->assertSee('vibe:button.show', false);
        $response->assertSee('vibe:button.edit', false);
        $response->assertSee('vibe:button.delete', false);
        $response->assertSee('vibeConfirmDelete', false);
        $response->assertSee('wire:navigate', false);
        $response->assertSee('docs-heading-anchor', false);
        $response->assertDontSee('php artisan vibe:install', false);
        $response->assertSee('php artisan vibe:component button', false);
        $response->assertSee('table-fixed', false);
        $response->assertSee('min-w-[260px]', false);
        $response->assertSee('w-[34%]', false);
        $response->assertSee('w-[36%]', false);
        $response->assertSee('vibe-highlight-header', false);
        $response->assertDontSee('vibe-highlight-btn--floating', false);
        $response->assertSee('vibe-card-alert', false);
        $response->assertSee('vibe-badge vibe-badge-sm', false);
        $response->assertSee('<code>loading</code>', false);
        $response->assertSee('<code>wire:click</code>', false);
        $response->assertSee('<code>wire:target</code>', false);
        $response->assertSee('<code>wire:submit</code>', false);
        $response->assertSee('<code>disabled</code>', false);
        $response->assertSee('Execution Modes', false);
        $response->assertDontSee('md:grid-cols-2', false);
        $response->assertDontSee('grid-rows-subgrid', false);

        // Verify exact shadcn-style flow order: Installation -> Usage -> Examples -> Subcomponents -> API Reference
        $installPos = strpos($html, 'id="installation"');
        $usagePos = strpos($html, 'id="usage"');
        $sizePos = strpos($html, 'id="size"');
        $variantsPos = strpos($html, 'id="variants"');
        $iconPos = strpos($html, 'id="icon"');
        $pillPos = strpos($html, 'id="pill"');
        $loadingPos = strpos($html, 'id="loading"');
        $animPos = strpos($html, 'id="animations-states"');
        $linkPos = strpos($html, 'id="as-link"');
        $groupPos = strpos($html, 'id="button-group"');
        $showPos = strpos($html, 'id="button-show"');
        $editPos = strpos($html, 'id="button-edit"');
        $deletePos = strpos($html, 'id="button-delete"');
        $apiPos = strpos($html, 'id="api-reference"');
        expect($installPos)->not->toBeFalse()
            ->and($usagePos)->toBeGreaterThan($installPos)
            ->and($sizePos)->toBeGreaterThan($usagePos)
            ->and($variantsPos)->toBeGreaterThan($sizePos)
            ->and($iconPos)->toBeGreaterThan($variantsPos)
            ->and($pillPos)->toBeGreaterThan($iconPos)
            ->and($loadingPos)->toBeGreaterThan($pillPos)
            ->and($animPos)->toBeGreaterThan($loadingPos)
            ->and($linkPos)->toBeGreaterThan($animPos)
            ->and($groupPos)->toBeGreaterThan($linkPos)
            ->and($showPos)->toBeGreaterThan($groupPos)
            ->and($editPos)->toBeGreaterThan($showPos)
            ->and($deletePos)->toBeGreaterThan($editPos)
            ->and($apiPos)->toBeGreaterThan($deletePos);
    }

    // Reactive Alpine ::loading combined with custom loading text must NOT render pre-locked/disabled
    $reactiveHtml = Blade::render(
        '<div x-data="{ busy: false }"><vibe:button ::loading="busy" loading="Processing...">Save</vibe:button></div>'
    );
    expect($reactiveHtml)
        ->toContain('Processing...')
        ->toContain(':disabled="Boolean(busy)"')
        ->toContain('vibe:loading="false"')
        ->not->toContain('is-loading"');
});

test('docs sidebar and classic sidebar layouts use dvh shell and overscroll containment', function () {
    $response = $this->get('/docs/blade/show');
    $response->assertStatus(200)
        ->assertSee('flex h-dvh overflow-hidden relative', false)
        ->assertSee('min-h-0 overflow-y-auto overscroll-y-contain', false)
        ->assertDontSee('flex h-screen overflow-hidden relative', false);

    $classicHtml = Blade::render('<x-docs.layouts.sidebar-classic>Content</x-docs.layouts.sidebar-classic>');
    expect($classicHtml)
        ->toContain('flex h-dvh overflow-hidden relative')
        ->toContain('h-full min-h-0 overflow-y-auto overscroll-y-contain')
        ->not->toContain('flex h-screen');
});

test('docs landing and typography pages render localized content and catalog in en and id', function () {
    foreach (['en', 'id'] as $locale) {
        $landing = $this->withSession(['locale' => $locale])->get(route('docs.index'));
        $landing->assertStatus(200)
            ->assertSee(route('docs.typography.index'), false)
            ->assertSee(route('docs.button.index'), false)
            ->assertSee('x-model.debounce.120ms="query"', false);

        $typography = $this->withSession(['locale' => $locale])->get(route('docs.typography.index'));
        $typography->assertStatus(200)
            ->assertSee('.vibe-prose', false)
            ->assertSee('.vibe-lead', false)
            ->assertSee('.vibe-kbd', false)
            ->assertSee('.vibe-code-inline', false)
            ->assertSee(route('docs.design-system.index'), false)
            ->assertSee(route('docs.appearance.index'), false);
    }
});

test('all docs navigation menus and search modal include typography and catalog parity', function () {
    $expectedUrl = route('docs.typography.index');

    foreach ([
        'components.docs.partials.sidebar-menu',
        'components.docs.partials.sidebar-classic-menu',
        'components.docs.partials.topbar-menu',
        'components.docs.partials.topbar-sheet-menu',
    ] as $view) {
        $normalized = str_replace(['\\\\/', '\\/'], '/', view($view)->render());
        expect($normalized)->toContain($expectedUrl)
            ->toContain(route('docs.mcp.index'))
            ->toContain(route('docs.shortcut.index'))
            ->toContain(route('docs.sound.index'));
    }

    $searchModalHtml = str_replace(['\\\\/', '\\/'], '/', view('components.docs.partials.optional.search-modal')->render());
    expect($searchModalHtml)
        ->toContain(route('docs.search.catalog', ['locale' => app()->getLocale()]))
        ->toContain('data-navigate-once="true"')
        ->not->toContain('"menuItems":');

    $catalogResponse = $this->getJson(route('docs.search.catalog', ['locale' => 'en']));
    $catalogResponse->assertOk()
        ->assertJsonStructure(['menuItems', 'actionItems']);

    $catalogPayload = json_encode($catalogResponse->json(), JSON_UNESCAPED_SLASHES);
    expect($catalogPayload)
        ->toContain($expectedUrl)
        ->toContain(route('docs.mcp.index'))
        ->toContain(route('docs.shortcut.index'))
        ->toContain(route('docs.sound.index'));
});

test('all blade docs navigation menus organize components into the five grouped categories without missing routes', function () {
    app()->setLocale('en');

    $componentUrls = collect(DocsCatalog::blade())
        ->filter(fn (array $entry): bool => in_array($entry['group'], ['forms', 'actions', 'data_nav'], true))
        ->map(fn (array $entry): string => route($entry['route'], $entry['params'] ?? []))
        ->values();

    expect($componentUrls)->toHaveCount(58);

    foreach ([
        'components.docs.partials.sidebar-menu',
        'components.docs.partials.sidebar-classic-menu',
        'components.docs.partials.topbar-menu',
        'components.docs.partials.topbar-sheet-menu',
    ] as $view) {
        $normalized = str_replace(['\\\\/', '\\/'], '/', view($view)->render());

        foreach ($componentUrls as $url) {
            expect($normalized)->toContain($url);
        }

        $lastPos = -1;
        foreach (['Display', 'Input', 'Layout', 'Overlay', 'External'] as $groupLabel) {
            $matched = preg_match('/>\s*' . preg_quote($groupLabel, '/') . '\s*</', $normalized, $matches, PREG_OFFSET_CAPTURE);
            expect($matched)->toBe(1, "Missing group label {$groupLabel} in {$view}");
            $pos = $matches[0][1];
            expect($pos)->toBeGreaterThan($lastPos, "Out-of-order group label {$groupLabel} in {$view}");
            $lastPos = $pos;
        }
    }
});

test('mcp setup documentation page renders localized guides and client snippets cleanly', function () {
    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get(route('docs.mcp.index'));

        $response->assertStatus(200)
            ->assertSee('php artisan vibe:mcp:install --client=antigravity --print', false)
            ->assertSee('list_components', false)
            ->assertSee('validate_blade_snippet', false)
            ->assertSee('vibe://rules', false);
    }
});

test('filepond docs page degrades gracefully when storage listing fails with access denied', function () {
    Storage::shouldReceive('allFiles')
        ->once()
        ->with('public/presigned')
        ->andThrow(\League\Flysystem\UnableToListContents::atLocation('public/presigned', true, new \RuntimeException('AccessDenied')));

    $response = $this->get(route('docs.filepond.index'))
        ->assertStatus(200);

    $normalized = str_replace(['\\u002F', '\\u002f', '\\\\/', '\\/'], '/', $response->getContent());
    expect($normalized)->toContain('vibe/favicon/web-app-manifest-512x512.png');
});

test('all catalog docs routes render 200 without translation key leaks across en and id', function () {
    $catalog = DocsCatalog::all();

    expect(count($catalog))->toBeGreaterThanOrEqual(60);

    foreach (['en', 'id'] as $locale) {
        foreach ($catalog as $entry) {
            if ($entry['route'] === 'docs.filepond.index') {
                Storage::fake();
            }

            $response = $this->withSession(['locale' => $locale])->get(route($entry['route']));
            $response->assertStatus(200);

            $html = $response->getContent();
            $visible = preg_replace('#<pre[^>]*>.*?</pre>#is', '', $html);
            $visible = preg_replace('#<code[^>]*>.*?</code>#is', '', $visible);

            expect($visible)->not->toMatch('/\bdocs\/[a-z0-9_-]+\.[a-z0-9_.-]+/i');
            expect($visible)->not->toContain('<vibe:preview.code');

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

test('segmented switchers and inline button sets use vibe:button.group consistently', function () {
    $heroHtml = Blade::render('<x-docs.ui.hero title="Sample" />');
    expect($heroHtml)
        ->toContain('vibe-button-group')
        ->toContain('role="group"')
        ->toContain('rounded-full')
        ->toContain('bg-card')
        ->toContain('bg-muted text-card-foreground')
        ->toContain('vibe-button')
        ->not->toContain('wire:navigate');

    $gridListHtml = Blade::render('<vibe:grid-list id="gl_btn_group_test"><div>Item</div></vibe:grid-list>');
    expect($gridListHtml)
        ->toContain('vibe-button-group')
        ->toContain('bg-card')
        ->toContain('bg-muted text-card-foreground')
        ->toContain('vibe-glb-grid-gl_btn_group_test')
        ->toContain('vibe-glb-list-gl_btn_group_test');

    $previewHtml = Blade::render('<vibe:preview title="Sample"><div>Body</div></vibe:preview>');
    expect($previewHtml)
        ->toContain('vibe-button-group')
        ->toContain('vibe-button-group-md')
        ->toContain('vibe-button-group-segmented')
        ->toContain('bg-card')
        ->toContain('is-active')
        ->not->toContain('vibe-button-rounded-custom')
        ->not->toContain('[&.rounded-full]');

    foreach ([
        route('docs.index'),
        route('docs.typography.index'),
        route('docs.chart.index'),
        route('docs.button.index'),
        route('docs.auth.idle'),
    ] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertSee('vibe-button-group', false);
    }

    $vibeCss = \Illuminate\Support\Facades\File::get(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('.vibe-button-group-segmented')
        ->toContain('background-color: var(--muted);')
        ->toContain('.vibe-badge code')
        ->toContain('background: transparent;')
        ->toContain(':not(.vibe-badge *)');

    $settingsIndexHtml = view('docs.settings.index')->render();
    expect($settingsIndexHtml)
        ->toContain('vibe-button-group')
        ->toContain('bg-muted text-card-foreground')
        ->not->toContain('inline-flex p-1 rounded-xl bg-muted/50 border border-border/60 gap-1');
});

test('highlight copy buttons use icon-only vibe button without visible copy text', function () {
    $headerHighlightHtml = Blade::render('<vibe:highlight language="bash" title="Terminal" code="php artisan vibe:component button" />');

    expect($headerHighlightHtml)
        ->toContain('vibe-highlight-btn')
        ->toContain('vibe-button')
        ->toContain('bg-secondary')
        ->toContain('size-7 p-0 rounded-md')
        ->toContain('aria-label="Copy Terminal"')
        ->toContain('aria-hidden="true"')
        ->toContain('role="status"')
        ->not->toContain('<span>Copy</span>')
        ->not->toContain('<span>Copied!</span>');

    $floatingHighlightHtml = Blade::render('<vibe:highlight language="blade" :header="false" :code="$snippet" />', [
        'snippet' => '<vibe:button>Save</vibe:button>',
    ]);

    expect($floatingHighlightHtml)
        ->toContain('vibe-highlight-btn--floating')
        ->toContain('vibe-button')
        ->toContain('size-8 p-0 rounded-md')
        ->toContain('aria-label="Copy BLADE"')
        ->not->toContain('<span>Copy</span>')
        ->not->toContain('<span>Copied!</span>');
});

test('clipboard copyable hover trigger overrides utility relative positioning and documents large bank account numbers', function () {
    $vibeCss = \Illuminate\Support\Facades\File::get(resource_path('css/vibe/vibe.css'));
    $utilitiesPos = strpos($vibeCss, '@layer utilities {');
    $utilitiesCss = $utilitiesPos !== false ? substr($vibeCss, $utilitiesPos) : '';

    expect($utilitiesPos)->not->toBeFalse()
        ->and($vibeCss)->toContain('min-width: 0;')
        ->and($utilitiesCss)->toContain('.vibe-copyable .vibe-clipboard {')
        ->and($utilitiesCss)->toContain('position: absolute;')
        ->and($utilitiesCss)->toContain('inset-block-start: 0.5rem;')
        ->and($utilitiesCss)->toContain('inset-inline-end: 0.5rem;');

    $enLang = require lang_path('en/docs/clipboard.php');
    $idLang = require lang_path('id/docs/clipboard.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enLang)))
        ->toBe(array_keys(\Illuminate\Support\Arr::dot($idLang)));

    foreach (['en', 'id'] as $locale) {
        $bladeResponse = $this->withSession(['locale' => $locale])->get('/docs/blade/clipboard');
        $bladeResponse->assertStatus(200)
            ->assertSee('id="hover-block"', false)
            ->assertSee('id="bank-account"', false)
            ->assertSee('8801 2345 6789 0120', false)
            ->assertSee('8801234567890120', false)
            ->assertSee('tabular-nums', false)
            ->assertSee('vibe-card', false)
            ->assertSee('vibe-badge', false);

        $reactResponse = $this->withSession(['locale' => $locale])->get('/docs/react/clipboard');
        $reactResponse->assertStatus(200);
        preg_match('/<script\s+id="vibe-react-docs-payload"\s+type="application\/json">(.*?)<\/script>/s', $reactResponse->getContent(), $clipMatch);
        $clipPayload = json_decode($clipMatch[1] ?? '{}', true, 512, JSON_THROW_ON_ERROR);
        $clipSectionIds = array_column($clipPayload['page']['sections'] ?? [], 'id');
        expect($clipSectionIds)->toContain('bank-account');
        expect(json_encode($clipPayload['page'], JSON_THROW_ON_ERROR))
            ->toContain('8801 2345 6789 0120')
            ->toContain('8801234567890120');
    }
});

test('docs callouts default to subtle appearance with colored icons and formatted inline code badges', function () {
    $calloutHtml = Blade::render('<x-docs.ui.callout variant="info" title="Usage Tip" description="Use `September` or `2026`." />');

    expect($calloutHtml)
        ->toContain('bg-info/10 border border-info/20 text-info')
        ->not->toContain('border-s-4 border-s-info')
        ->toContain('vibe-badge')
        ->toContain('<code>September</code>')
        ->toContain('<code>2026</code>')
        ->not->toContain('`September`');

    $dateTimeResponse = $this->withSession(['locale' => 'en'])->get('/docs/blade/date-time');
    $dateTimeResponse->assertStatus(200)
        ->assertSee('Usage Tip', false)
        ->assertSee('<code>September</code>', false)
        ->assertSee('<code>2026</code>', false)
        ->assertDontSee('`September`', false)
        ->assertDontSee('border-s-4 border-s-info', false);
});

test('docs design system palette and formula cards use flush p-0 headers with balanced padding and en/id parity', function () {
    $enLang = require lang_path('en/docs/design-system.php');
    $idLang = require lang_path('id/docs/design-system.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enLang)))
        ->toBe(array_keys(\Illuminate\Support\Arr::dot($idLang)));

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/design-system');
        $response->assertStatus(200)
            ->assertSee('vibe-card text-card-foreground bg-card border border-border shadow-2xs p-0 overflow-hidden', false)
            ->assertSee('bg-primary text-primary-foreground px-4 py-3 border-b-0 flex-row flex-wrap items-center justify-between gap-3', false)
            ->assertSee('bg-success/15 text-success px-4 py-3 border-b border-success/20 flex-row flex-wrap items-center justify-between gap-3', false)
            ->assertSee('vibe-card-content text-sm text-card-foreground p-4 space-y-4', false)
            ->assertDontSee('vibe-card-header flex border-border bg-primary text-primary-foreground rounded-none', false)
            ->assertDontSee('vibe-card-header flex bg-success/15 text-success border-b border-success/20 rounded-none', false);
    }
});

test('docs index quick start renders uncarded steps and no docs page renders double hero-to-section border', function () {
    $indexResponse = $this->withSession(['locale' => 'en'])->get(route('docs.index'));
    $indexResponse->assertStatus(200);
    $indexHtml = $indexResponse->getContent();

    if (preg_match('/<section[^>]*aria-labelledby="quick-start".*?<\/section>/s', $indexHtml, $qs)) {
        expect($qs[0])
            ->toContain('1. Install via Composer')
            ->toContain('composer require teknovate/vibeui')
            ->not->toContain('vibe-card');
    } else {
        $this->fail('Quick Start section not found in docs.index HTML.');
    }

    $checkedBladeRoutes = [
        'docs.index',
        'docs.instalation.index',
        'docs.directories.index',
        'docs.appearance.index',
        'docs.typography.index',
        'docs.layouts.index',
        'docs.pages.index',
        'docs.mcp.index',
        'docs.shortcut.index',
        'docs.sound.index',
        'docs.motion.index',
    ];

    foreach ($checkedBladeRoutes as $routeName) {
        $html = $this->withSession(['locale' => 'en'])->get(route($routeName))->getContent();
        expect($html)->not->toMatch(
            '/<header\b[^>]*border-b[^>]*>.*?<\/header>\s*<section\b[^>]*border-t\b/s',
            "Double horizontal border found between hero and first section on route {$routeName}"
        );
    }

    foreach ([
        'docs.react.directories',
        'docs.react.layouts',
        'docs.react.pages',
        'docs.react.theming',
        'docs.react.typography',
    ] as $reactRoute) {
        $html = $this->withSession(['locale' => 'en'])->get(route($reactRoute))->getContent();
        preg_match('/<script\s+id="vibe-react-docs-payload"\s+type="application\/json">(.*?)<\/script>/s', $html, $m);
        $payload = json_decode($m[1] ?? '{}', true, 512, JSON_THROW_ON_ERROR);
        expect($payload['page']['callout'] ?? null)->toBeNull();
        expect($payload['page']['sections'][0]['divider'] ?? false)->toBeFalse();
    }

    $enSound = require lang_path('en/docs/sound.php');
    $idSound = require lang_path('id/docs/sound.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enSound)))
        ->toBe(array_keys(\Illuminate\Support\Arr::dot($idSound)));

    foreach (['en', 'id'] as $locale) {
        $soundResp = $this->withSession(['locale' => $locale])->get(route('docs.sound.index'));
        $soundResp->assertStatus(200)
            ->assertSee('id="presets"', false)
            ->assertSee('id="assets"', false)
            ->assertSee('id="configuration"', false)
            ->assertSee('id="api-reference"', false)
            ->assertSee('alert-toast-success.mp3', false);
    }

    $enMotion = require lang_path('en/docs/motion.php');
    $idMotion = require lang_path('id/docs/motion.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enMotion)))
        ->toBe(array_keys(\Illuminate\Support\Arr::dot($idMotion)));

    foreach (['en', 'id'] as $locale) {
        $motionResp = $this->withSession(['locale' => $locale])->get(route('docs.motion.index'));
        $motionResp->assertStatus(200)
            ->assertSee('id="playground"', false)
            ->assertSee('id="presets"', false)
            ->assertSee('id="advanced-patterns"', false)
            ->assertSee('id="built-in-defaults"', false)
            ->assertSee('id="api-reference"', false)
            ->assertSee('VibeMotion', false)
            ->assertSee('vibe:motion', false)
            ->assertSee('vibe:select="motion_preset"', false)
            ->assertSee('window.vibeMotionPlayground', false);

        $motionBodyWithoutScripts = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $motionResp->getContent()) ?? '';
        expect($motionBodyWithoutScripts)
            ->not->toContain('onSelectControlChange(detail)')
            ->not->toContain('rangeEl.dispatchEvent');

        expect($motionResp->getContent())
            ->toContain('window.vibeMotionPlayground = function')
            ->not->toContain('class="vibe-card text-card-foreground p-4 bg-card border border-border shadow-2xs">' . "\n" . '    Vibe UI Motion Card');
    }

    foreach (['instalation', 'layouts', 'pages'] as $guideSlug) {
        $enGuide = require lang_path("en/docs/{$guideSlug}.php");
        $idGuide = require lang_path("id/docs/{$guideSlug}.php");
        $enKeys = array_keys(\Illuminate\Support\Arr::dot($enGuide));
        $idKeys = array_keys(\Illuminate\Support\Arr::dot($idGuide));
        sort($enKeys);
        sort($idKeys);
        expect($enKeys)->toBe($idKeys);
    }

    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])->get(route('docs.instalation.index'))
            ->assertStatus(200)
            ->assertSee('id="prerequisites"', false)
            ->assertSee('php artisan vibe:install', false)
            ->assertSee('id="troubleshooting"', false);

        $this->withSession(['locale' => $locale])->get(route('docs.layouts.index'))
            ->assertStatus(200)
            ->assertSee('id="creating-layout"', false)
            ->assertSee('id="available-layouts"', false)
            ->assertSee('id="contributing-layout"', false)
            ->assertSee('php artisan vibe:layout', false);

        $this->withSession(['locale' => $locale])->get(route('docs.pages.index'))
            ->assertStatus(200)
            ->assertSee('id="cli-page"', false)
            ->assertSee('id="manual-blade-page"', false)
            ->assertSee('id="livewire-page"', false)
            ->assertSee('id="crud-generator"', false)
            ->assertSee('php artisan vibe:page', false);
    }
});
