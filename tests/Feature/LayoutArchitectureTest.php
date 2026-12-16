<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Vibe;

afterEach(function () {
    File::deleteDirectory(resource_path('views/tmp-layout-arch'));
    File::deleteDirectory(resource_path('views/components/tmp-layout-arch'));
    File::delete(base_path('routes/tmp-layout-arch.php'));
    File::delete(resource_path('css/vibe/layouts/tmp-layout-arch-topbar.css'));
    File::delete(resource_path('js/vibe/layouts/tmp-layout-arch-topbar.js'));
});

test('Vibe layout helpers sanitize css variables and safely render external or local assets', function () {
    $cssVars = Vibe::cssVarsStyle([
        'radius' => '1.25rem',
        '--vibe-header-height' => '4rem',
        'bad;key' => '1px; background: url(evil)',
        'malicious' => 'javascript:alert(1)',
    ]);

    expect($cssVars)
        ->toContain('--vibe-layout-radius: 1.25rem')
        ->toContain('--vibe-header-height: 4rem')
        ->not->toContain('javascript:')
        ->not->toContain('url(evil)');

    $assetTags = Vibe::renderAssetTags(
        ['/css/custom-layout.css', 'https://example.com/theme.css', 'resources/css/vibe/layouts/nonexistent.css'],
        ['/js/custom-layout.js', 'resources/js/vibe/layouts/nonexistent.js']
    );

    expect($assetTags)
        ->toContain('<link rel="stylesheet" href="/css/custom-layout.css" data-navigate-once="true" />')
        ->toContain('<link rel="stylesheet" href="https://example.com/theme.css" data-navigate-once="true" />')
        ->toContain('<script type="module" src="/js/custom-layout.js" data-navigate-once="true"></script>')
        ->not->toContain('nonexistent');
});

test('sidebar, sidebar-classic, and topbar panel layouts render isolated scopes, custom props, and named slots', function () {
    $modern = Blade::render(<<<'BLADE'
<x-docs.layouts.sidebar
    panel="docs"
    shell="floating"
    :cssVars="['radius' => '1.25rem']"
    :styles="['/css/extra-sidebar.css']"
    :scripts="['/js/extra-sidebar.js']"
>
    <x-slot:headerCenter><span>Center Pill</span></x-slot:headerCenter>
    <div>Modern Workspace</div>
</x-docs.layouts.sidebar>
BLADE);

    expect($modern)
        ->toContain('layout-sidebar')
        ->toContain('layout-group-panel')
        ->toContain('panel-docs')
        ->toContain('shell-floating')
        ->toContain('--vibe-layout-radius: 1.25rem')
        ->toContain('/css/extra-sidebar.css')
        ->toContain('/js/extra-sidebar.js')
        ->toContain('Center Pill')
        ->toContain('vibe:scroll="main"')
        ->toContain('scroll-main')
        ->toContain('flex h-dvh overflow-hidden relative')
        ->not->toContain('@if=')
        ->not->toContain('@endif');

    $classic = Blade::render('<x-docs.layouts.sidebar-classic><div>Classic Workspace</div></x-docs.layouts.sidebar-classic>');
    expect($classic)
        ->toContain('layout-sidebar-classic')
        ->toContain('shell-flush')
        ->toContain('nav-variant-line')
        ->toContain('nav-density-compact')
        ->toContain('nav-indicator')
        ->toContain('Classic Workspace')
        ->not->toContain('@if=')
        ->not->toContain('@endif');

    $topbar = Blade::render(<<<'BLADE'
<x-docs.layouts.topbar>
    <x-slot:subHeader><div>Breadcrumb Ribbon</div></x-slot:subHeader>
    <div>Horizontal Workspace</div>
    <x-slot:footer><div>Topbar Footer</div></x-slot:footer>
</x-docs.layouts.topbar>
BLADE);

    expect($topbar)
        ->toContain('layout-topbar')
        ->toContain('shell-horizontal')
        ->toContain('<nav aria-label="Primary"')
        ->toContain('topbar-sheet-trigger')
        ->toContain('topbar-menu-sheet')
        ->toContain('Breadcrumb Ribbon')
        ->toContain('Horizontal Workspace')
        ->toContain('Topbar Footer');
});

test('auth layouts support isolated semantic classes, custom styling props, and named slots', function () {
    $cardHtml = view('auth.layouts.card', [
        'title' => 'Sign In',
        'surface' => 'glass',
        'backdropPattern' => 'grid',
        'maxWidth' => '30rem',
        'styles' => ['/css/auth-extra.css'],
        'slot' => 'Card Body',
    ])->render();

    expect($cardHtml)
        ->toContain('layout-auth-card')
        ->toContain('layout-group-auth')
        ->toContain('surface-glass')
        ->toContain('backdrop-pattern-grid')
        ->toContain('--vibe-auth-max-width: 30rem')
        ->toContain('/css/auth-extra.css');

    $simpleHtml = view('auth.layouts.simple', [
        'title' => 'Register',
        'slot' => 'Simple Body',
    ])->render();

    expect($simpleHtml)
        ->toContain('layout-auth-simple')
        ->toContain('Simple Body');

    $splitHtml = view('auth.layouts.split', [
        'title' => 'Welcome',
        'mediaPosition' => 'right',
        'slot' => 'Split Body',
    ])->render();

    expect($splitHtml)
        ->toContain('layout-auth-split')
        ->toContain('media-position-right')
        ->toContain('split-showcase');
});

test('InstallCommand auto-discovers per-layout CSS/JS assets and @vibeStyles supports generic scroll attributes', function () {
    $assets = (new InstallCommand)->getVibeAssets();

    expect($assets)
        ->toContain('resources/css/vibe/layouts/sidebar.css')
        ->toContain('resources/css/vibe/layouts/sidebar-classic.css')
        ->toContain('resources/css/vibe/layouts/topbar.css')
        ->toContain('resources/css/vibe/layouts/auth-card.css')
        ->toContain('resources/css/vibe/layouts/auth-simple.css')
        ->toContain('resources/css/vibe/layouts/auth-split.css')
        ->toContain('resources/js/vibe/layouts/sidebar.js')
        ->toContain('resources/js/vibe/layouts/sidebar-classic.js')
        ->toContain('resources/js/vibe/layouts/topbar.js')
        ->toContain('resources/js/vibe/layouts/auth-card.js')
        ->toContain('resources/js/vibe/layouts/auth-simple.js')
        ->toContain('resources/js/vibe/layouts/auth-split.js')
        ->not->toContain('resources/js/vibe/layouts/core.js');

    $vibeStyles = Blade::render('@vibeStyles');
    $initJs = file_get_contents(public_path('vibe/init.js'));
    expect($vibeStyles)
        ->toContain('/vibe/init.js');
    expect($initJs)
        ->toContain('.scroll-main')
        ->toContain('.scroll-sidebar')
        ->toContain('vibe:scroll');
});

test('vibe:layout supports --style=topbar --with-assets and vibe:page appends items to topbar menu', function () {
    $this->artisan('vibe:layout', [
        'path' => 'tmp-layout-arch',
        '--style' => 'topbar',
        '--with-assets' => true,
        '--no-route' => true,
        '--skip-vite' => true,
    ])->assertSuccessful();

    $layoutPath = resource_path('views/components/tmp-layout-arch/layouts/topbar.blade.php');
    $menuPath = resource_path('views/components/tmp-layout-arch/partials/topbar-menu.blade.php');
    $sheetMenuPath = resource_path('views/components/tmp-layout-arch/partials/topbar-sheet-menu.blade.php');
    $cssPath = resource_path('css/vibe/layouts/tmp-layout-arch-topbar.css');
    $jsPath = resource_path('js/vibe/layouts/tmp-layout-arch-topbar.js');

    expect(File::exists($layoutPath))->toBeTrue();
    expect(File::exists($menuPath))->toBeTrue();
    expect(File::exists($sheetMenuPath))->toBeTrue();
    expect(File::exists(resource_path('views/components/tmp-layout-arch/partials/optional/search-modal.blade.php')))->toBeTrue();
    expect(File::exists($cssPath))->toBeTrue();
    expect(File::exists($jsPath))->toBeTrue();

    expect(File::get($menuPath))
        ->toContain('Tmp Layout Arch')
        ->not->toContain('docs.button.index');
    expect(File::get($sheetMenuPath))
        ->toContain('Tmp Layout Arch')
        ->toContain('<vibe:nav');

    expect(File::get($layoutPath))
        ->toContain("'panel' => 'tmp-layout-arch'")
        ->toContain("@pushOnce('head', 'vibe-layout-tmp-layout-arch-topbar')")
        ->toContain('topbar-menu-sheet')
        ->toContain('<x-tmp-layout-arch.partials.topbar-sheet-menu')
        ->toContain('resources/css/vibe/layouts/tmp-layout-arch-topbar.css')
        ->toContain('resources/js/vibe/layouts/tmp-layout-arch-topbar.js');

    expect(File::get($cssPath))
        ->toContain("@import './topbar.css';")
        ->toContain('@reference "tailwindcss";')
        ->toContain('@reference "../app.css";')
        ->toContain('@layer theme, base, components, utilities;')
        ->toContain('@layer theme')
        ->toContain('@layer base')
        ->toContain('@layer components')
        ->toContain('@layer utilities')
        ->toContain('.panel-tmp-layout-arch,')
        ->toContain('.layout-topbar.panel-tmp-layout-arch')
        ->toContain('.dark .panel-tmp-layout-arch,');

    // Create stub route so vibe:page detects the panel group
    File::put(base_path('routes/tmp-layout-arch.php'), "<?php\n// test\n");

    $this->artisan('vibe:page', [
        'layout' => 'tmp-layout-arch',
        'name' => 'reports',
        '--blank' => true,
    ])->assertSuccessful();

    expect(File::get($menuPath))->toContain('Reports');
    expect(File::get($sheetMenuPath))->toContain('Reports');
});

test('docs layouts showcase and live demo routes render cleanly in both id and en locales', function () {
    foreach (['id', 'en'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get('/docs/blade/layouts')
            ->assertStatus(200)
            ->assertSee('sidebar')
            ->assertSee('sidebar-classic')
            ->assertSee('topbar');

        foreach (['sidebar', 'sidebar-classic', 'topbar'] as $style) {
            $response = $this->withSession(['locale' => $locale])
                ->get("/docs/blade/layouts/demo/{$style}")
                ->assertStatus(200)
                ->assertSee("layout-{$style}", false);

            if ($style === 'topbar') {
                $response
                    ->assertSee('topbar-menu-sheet', false)
                    ->assertSee(route('docs.design-system.index'), false)
                    ->assertSee(route('docs.auth.index'), false)
                    ->assertSee(route('docs.datatable.index'), false)
                    ->assertSee(route('docs.chart.index'), false)
                    ->assertSee(route('docs.settings.index'), false);
            }
        }
    }
});

test('sidebar and sidebar-classic keep rightmost viewport scroller and aligned headers', function () {
    $sidebarHtml = Blade::render('<x-docs.layouts.sidebar><p>Content</p></x-docs.layouts.sidebar>');

    expect($sidebarHtml)
        ->toContain('sidebar-header')
        ->toContain('sheet-header')
        ->toContain('panel-sheet')
        ->toContain('layout-header')
        ->toContain('vibe:scroll="main"')
        ->toContain('scroll-main')
        ->toContain('main-shell')
        ->toContain('shell-top-cap')
        ->toContain('shell-bottom-cap');

    // In sidebar layout, vibe:scroll="main" (.scroll-main) owns the rightmost viewport scrollbar and wraps inset .main-shell with persistent sticky top/bottom rounded caps
    $scrollPos = strpos($sidebarHtml, 'id="docs-main-scroll" vibe:scroll="main"');
    $shellPos = strpos($sidebarHtml, '<div class="main-shell');
    expect($scrollPos)->not->toBeFalse()
        ->and($shellPos)->not->toBeFalse()
        ->and($scrollPos)->toBeLessThan($shellPos);

    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    expect($sidebarCss)
        ->toContain('--vibe-shell-bg:')
        ->toContain('--vibe-shell-border:')
        ->toContain('.content-max-width')
        ->toContain('@apply max-w-7xl;')
        ->toContain('.panel-sheet')
        ->toContain('.vibe-sheet-fixed.panel-sheet')
        ->toContain('border-radius: var(--radius-5xl);')
        ->not->toContain('--vibe-layout-gap')
        ->not->toContain('--vibe-layout-radius')
        ->not->toContain('--vibe-nav-item-radius')
        ->not->toContain('--vibe-header-height')
        ->not->toContain('--vibe-layout-content-padding')
        ->not->toContain('.vibe-sheet-header')
        ->not->toContain('@apply rounded-5xl')
        ->not->toContain('.sidebar-header')
        ->not->toContain('.shell-bottom-cap')
        ->not->toContain('.main-container')
        ->not->toContain('.main-content-wrap')
        ->not->toContain('--vibe-main-bg')
        ->not->toContain('--vibe-nav-inset-')
        ->not->toContain('1px dashed')
        ->not->toContain('scrollbar-gutter: stable')
        ->not->toContain('[data-')
        ->not->toContain('[vibe:');

    expect($sidebarHtml)
        ->toContain('content-max-width')
        ->toContain('h-14');

    expect(File::get(resource_path('css/vibe/vibe.css')))
        ->toContain('dialog.vibe-modal:not([open])')
        ->not->toContain('[data-')
        ->not->toContain('[vibe:');

    $panelNotifStub = File::get(base_path('packages/vibe/stubs/resources/views/components/panel/partials/optional/notification-sheet.blade.php'));
    $docsNotif = File::get(resource_path('views/components/docs/partials/optional/notification-sheet.blade.php'));
    expect($panelNotifStub)
        ->toContain('panel-sheet')
        ->toContain('<vibe:sheet.header')
        ->not->toContain('data-vibe-')
        ->not->toContain('border-dashed');
    expect($docsNotif)
        ->toContain('panel-sheet')
        ->toContain('<vibe:sheet.header')
        ->not->toContain('data-vibe-')
        ->not->toContain('border-dashed');

    $classicHtml = Blade::render('<x-docs.layouts.sidebar-classic><p>Content</p></x-docs.layouts.sidebar-classic>');
    expect($classicHtml)
        ->toContain('sidebar-header')
        ->toContain('layout-header')
        ->toContain('content-max-width')
        ->toContain('h-14');

    $classicCss = File::get(resource_path('css/vibe/layouts/sidebar-classic.css'));
    expect($classicCss)
        ->toContain('.content-max-width')
        ->toContain('@apply max-w-7xl;')
        ->not->toContain('--vibe-layout-gap')
        ->not->toContain('--vibe-layout-radius')
        ->not->toContain('--vibe-header-height')
        ->not->toContain('--vibe-layout-content-padding')
        ->not->toContain('.vibe-sheet-header')
        ->not->toContain('.sidebar-header')
        ->not->toContain('.main-container')
        ->not->toContain('.main-content-wrap')
        ->not->toContain('[data-')
        ->not->toContain('[vibe:');
});

test('card components and views use unprefixed semantic anatomy classes without attribute styling', function () {
    $cardHtml = Blade::render(<<<'BLADE'
<vibe:card>
    <vibe:card.header>
        <vibe:card.title>Title</vibe:card.title>
        <vibe:card.description>Desc</vibe:card.description>
    </vibe:card.header>
    <vibe:card.content>Body</vibe:card.content>
    <vibe:card.footer>Footer</vibe:card.footer>
</vibe:card>
BLADE);

    expect($cardHtml)
        ->toContain('vibe-card')
        ->toContain('vibe-card-header')
        ->toContain('vibe-card-title')
        ->toContain('vibe-card-description')
        ->toContain('vibe-card-content')
        ->toContain('vibe-card-footer')
        ->not->toContain('rounded-xl')
        ->not->toContain('data-vibe-');

    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    expect($vibeCss)
        ->toContain(':where(.vibe-card)')
        ->toContain('.vibe-modal:not(.vibe-image-lightbox)')
        ->toContain('.vibe-preview')
        ->toContain('.vibe-accordion:not(.vibe-accordion-flush, .vibe-accordion-separated, .vibe-accordion-card)')
        ->toContain('.vibe-table-wrapper:not(.vibe-table-flush)')
        ->toContain('.vibe-highlight')
        ->toContain('.vibe-date-time-panel')
        ->toContain('.vibe-card-alert')
        ->toContain('.vibe-toast')
        ->toContain('--vibe-component-radius');
    expect($sidebarCss)
        ->toContain('@reference "tailwindcss";')
        ->toContain('@reference "../app.css";')
        ->toContain('--vibe-component-radius: var(--radius-xl, calc(var(--radius, 0.5rem) * 1.25));')
        ->toContain('--vibe-component-inner-radius: var(--radius-md, calc(var(--radius, 0.5rem) * 0.75));')
        ->toContain('border-radius: var(--radius-5xl);')
        ->not->toContain('@apply rounded-5xl;')
        ->not->toContain(':has(> .vibe-dropdown-items)')
        ->not->toContain('--vibe-component-radius: var(--radius-5xl');

    $modalHtml = Blade::render('<vibe:modal id="arch-modal">Modal Body</vibe:modal>');
    $gridCardHtml = Blade::render('<vibe:grid><vibe:grid.card title="Tile">Tile Body</vibe:grid.card></vibe:grid>');
    $tocHtml = Blade::render('<vibe:toc />');
    $previewHtml = Blade::render('<vibe:preview title="Demo"><p>Hello</p></vibe:preview>');
    $tableHtml = Blade::render('<vibe:table><vibe:table.header><vibe:table.column>Col</vibe:table.column></vibe:table.header></vibe:table>');
    $cardAlertDefaultHtml = Blade::render('<vibe:card.alert title="Notice">Body</vibe:card.alert>');
    $cardAlertExplicitHtml = Blade::render('<vibe:card.alert title="Notice" rounded="sm">Body</vibe:card.alert>');

    expect($modalHtml)->toContain('vibe-modal')->not->toContain('rounded-xl');
    expect($tocHtml)->toContain('vibe-toc')->not->toContain('rounded-xl');
    expect($previewHtml)
        ->toContain('vibe-preview')
        ->toContain('rounded-t-[inherit]')
        ->toContain('rounded-b-[inherit]')
        ->not->toContain('rounded-2xl')
        ->not->toContain('rounded-b-2xl');
    expect($tableHtml)->toContain('vibe-table-wrapper')->not->toContain('rounded-xl');
    expect(preg_match('/class="[^"]*\bvibe-card-alert\b[^"]*"/', $cardAlertDefaultHtml, $alertClassMatch))->toBe(1);
    expect($alertClassMatch[0])->not->toContain('rounded-xl');
    expect($cardAlertExplicitHtml)->toContain('rounded-sm');
    expect(preg_match('/class="[^"]*\bvibe-grid-card\b[^"]*"/', $gridCardHtml, $gridClassMatch))->toBe(1);
    expect($gridClassMatch[0])->not->toContain('rounded-xl');
});

test('appearance settings support sidebar, sidebar-classic, and topbar layouts without blocking overrides', function () {
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    $classicCss = File::get(resource_path('css/vibe/layouts/sidebar-classic.css'));
    $topbarCss = File::get(resource_path('css/vibe/layouts/topbar.css'));
    $appearanceJs = File::get(resource_path('js/vibe/appearance.js'));
    $sidebarBlade = File::get(resource_path('views/components/docs/layouts/sidebar.blade.php'));
    $topbarBlade = File::get(resource_path('views/components/docs/layouts/topbar.blade.php'));
    $topbarSheetStub = File::get(base_path('packages/vibe/stubs/resources/views/components/panel/partials/topbar-sheet-menu.blade.php'));

    expect($sidebarBlade)
        ->toContain("'navVariant' => null");

    expect($topbarBlade)
        ->toContain('id="topbar-menu-sheet"')
        ->toContain('variant="sidebar"');

    expect($topbarSheetStub)
        ->toContain("'variant' => null");

    expect($sidebarCss)
        ->toContain('@layer components')
        ->toContain(':where(.layout-sidebar.shell-inset)')
        ->toContain('.content-max-width')
        ->toContain('.layout-sidebar:is(.shell-inset, .shell-floating) .vibe-sheet-sidebar')
        ->toContain('height: 100% !important;')
        ->not->toContain(':where(.layout-sidebar) .sticky-header')
        ->not->toContain('background-color: transparent;')
        ->not->toContain('border-color: transparent;')
        ->not->toContain(':where(.layout-sidebar.shell-inset .vibe-sheet-sidebar)')
        ->not->toContain(':where(.layout-sidebar.shell-floating .vibe-sheet-sidebar)')
        ->not->toContain('--vibe-nav-inset-active-bg')
        ->not->toContain('--vibe-main-bg');

    expect($sidebarBlade)
        ->toContain('layout-header')
        ->toContain('bg-background')
        ->toContain('md:bg-transparent md:border-transparent')
        ->toContain('md:h-[calc(3.5rem+1px)]')
        ->toContain('md:pe-3')
        ->toContain('[&.is-scrolled]:bg-background');

    expect($classicCss)
        ->toContain('@layer components')
        ->toContain(':where(.layout-sidebar-classic)')
        ->toContain('var(--nav-indicator, var(--primary))')
        ->not->toContain('border-inline-end: 1px solid var(--sidebar-border)')
        ->not->toContain('--vibe-classic-nav-active-bg')
        ->not->toContain('var(--primary) !important;');

    expect($topbarCss)
        ->toContain('@layer theme')
        ->toContain(':where(.layout-topbar)')
        ->toContain('.content-max-width')
        ->toContain('@apply max-w-7xl;')
        ->toContain('@layer base')
        ->toContain('@layer components')
        ->toContain('@layer utilities')
        ->not->toContain('.topbar-header')
        ->not->toContain('.topbar-submenu')
        ->not->toContain('--vibe-topbar-header-bg')
        ->not->toContain('--vibe-topbar-header-blur')
        ->not->toContain('backdrop-filter:')
        ->not->toContain('background-color:');

    expect($topbarBlade)
        ->toContain('bg-header/88 text-header-foreground border-b border-header-border/88 backdrop-blur-md')
        ->toContain('bg-sidebar text-sidebar-foreground border border-sidebar-border');

    expect($appearanceJs)
        ->toContain('--vibe-shell-bg')
        ->toContain('--vibe-shell-border')
        ->toContain('--vibe-topbar-header-bg')
        ->not->toContain('--vibe-nav-inset-active-bg')
        ->not->toContain('--vibe-classic-nav-active-bg')
        ->toContain('.layout-topbar .topbar-header')
        ->toContain('.layout-topbar .topbar-header.is-wide .topbar-link[aria-current="page"]::after')
        ->toContain('.topbar-menu-sheet');
});

test('sharp radius token propagation covers layout shells, topbar drawer, and checkboxes without affecting rounded-full', function () {
    $appCss = file_get_contents(resource_path('css/vibe/app.css'));
    $topbarCss = file_get_contents(resource_path('css/vibe/layouts/topbar.css'));
    $classicCss = file_get_contents(resource_path('css/vibe/layouts/sidebar-classic.css'));
    $checkboxBlade = file_get_contents(resource_path('views/vibe/checkbox/index.blade.php'));
    $appearanceJs = file_get_contents(resource_path('js/vibe/appearance.js'));
    $initJs = file_get_contents(public_path('vibe/init.js'));

    expect($appCss)
        ->toContain('--radius-4xl: calc(var(--radius) * 2.5);')
        ->toContain('--radius-5xl: calc(var(--radius) * 3);');
    $topbarMenuBlade = file_get_contents(resource_path('views/components/docs/partials/topbar-menu.blade.php'));
    expect($topbarCss)
        ->toContain('.content-max-width')
        ->toContain('@apply max-w-7xl;')
        ->not->toContain('--vibe-layout-gap')
        ->not->toContain('--vibe-layout-radius')
        ->not->toContain('--vibe-nav-item-radius')
        ->not->toContain('--vibe-header-height')
        ->not->toContain('--vibe-layout-content-padding')
        ->not->toContain('border-radius: 1.25rem;');
    expect($topbarMenuBlade)
        ->toContain('rounded-2xl')
        ->toContain('[&:popover-open]:grid');
    expect($classicCss)
        ->toContain('border-radius: 0 min(3px, var(--radius-md)) min(3px, var(--radius-md)) 0;')
        ->not->toContain('border-radius: 0 3px 3px 0;');
    expect($checkboxBlade)
        ->toContain('rounded-xs')
        ->toContain('rounded-sm')
        ->not->toContain('rounded-[3px]')
        ->not->toContain('rounded-[4px]')
        ->not->toContain('rounded-[5px]');
    expect($appearanceJs)
        ->toContain('--radius-4xl:')
        ->toContain('--radius-5xl:')
        ->toContain('html .layout-sidebar, html body:has(.layout-sidebar)')
        ->toContain('html .layout-sidebar-classic, html body:has(.layout-sidebar-classic)')
        ->toContain('html .layout-topbar, html body:has(.layout-topbar)')
        ->toContain('--vibe-nav-item-radius:')
        ->not->toContain('.rounded-full');
    expect($initJs)
        ->toContain('--radius-4xl:0rem !important;--radius-5xl:0rem !important;')
        ->toContain('--vibe-layout-radius:0rem !important;--vibe-nav-item-radius:0rem !important;');
});

test('per-layout css, js, and isolated color tokens work across sidebar, topbar, and auth layouts', function () {
    $vars = Vibe::cssVarsStyle([
        'background' => '#ffffff',
        'primary' => '#000000',
        'primary-foreground' => '#ffffff',
        'vibe-shell-bg' => '#ffffff',
        'radius' => '1rem',
        '--sidebar' => '#ffffff',
    ]);

    expect($vars)
        ->toContain('--background: #ffffff')
        ->toContain('--primary: #000000')
        ->toContain('--primary-foreground: #ffffff')
        ->toContain('--vibe-shell-bg: #ffffff')
        ->toContain('--vibe-layout-radius: 1rem')
        ->toContain('--sidebar: #ffffff')
        ->not->toContain('--vibe-layout-background')
        ->not->toContain('--vibe-layout-primary');

    $sidebarHtml = Blade::render(<<<'BLADE'
<x-docs.layouts.sidebar
    panel="alpha"
    :styles="['/css/alpha-sidebar.css']"
    :scripts="['/js/alpha-sidebar.js']"
    :cssVars="['background' => '#ffffff', 'primary' => '#000000']"
>
    <div>Alpha Content</div>
</x-docs.layouts.sidebar>
BLADE);

    $topbarHtml = Blade::render(<<<'BLADE'
<x-docs.layouts.topbar
    panel="beta"
    :styles="['/css/beta-topbar.css']"
    :scripts="['/js/beta-topbar.js']"
    :cssVars="['background' => '#f4f4f5', 'primary' => '#2563eb']"
>
    <div>Beta Content</div>
</x-docs.layouts.topbar>
BLADE);

    expect($sidebarHtml)
        ->toContain('/css/alpha-sidebar.css')
        ->toContain('/js/alpha-sidebar.js')
        ->toMatch('/<body[^>]*layout-theme-sidebar[^>]*panel-alpha/')
        ->toMatch('/<body[^>]*style="[^"]*--background: #ffffff; --primary: #000000/')
        ->not->toMatch('/<body[^>]*class="[^"]*\blayout-sidebar\b/');

    expect($topbarHtml)
        ->toContain('/css/beta-topbar.css')
        ->toContain('/js/beta-topbar.js')
        ->toMatch('/<body[^>]*layout-theme-topbar[^>]*panel-beta/')
        ->toMatch('/<body[^>]*style="[^"]*--background: #f4f4f5; --primary: #2563eb/')
        ->not->toMatch('/<body[^>]*class="[^"]*\blayout-topbar\b/');

    $authHtml = view('auth.layouts.card', [
        'title' => 'Portal Login',
        'panel' => 'portal',
        'cssVars' => [
            'background' => '#f4f4f5',
            'primary' => '#2563eb',
        ],
        'slot' => 'Login Form',
    ])->render();

    expect($authHtml)
        ->toMatch('/<body[^>]*layout-theme-auth-card[^>]*panel-portal/')
        ->toMatch('/<body[^>]*style="[^"]*--background: #f4f4f5; --primary: #2563eb/')
        ->toContain('layout-root layout-auth-card layout-group-auth panel-portal');

    $appCss = File::get(resource_path('css/vibe/app.css'));
    expect($appCss)
        ->toContain('@theme inline {')
        ->toContain(':where(:root),')
        ->not->toContain('--background: #fafafa !important;')
        ->not->toContain('--primary: #18181b !important;')
        ->not->toContain('--background: #09090b !important;')
        ->not->toContain('--primary: #fafafa !important;');

    $chartJs = File::get(resource_path('js/vibe/chart.js'));
    expect($chartJs)
        ->toContain("document.querySelector('.layout-root') || document.body || document.documentElement");
});

test('sidebar layout header keeps no bottom divider border in css, blade, and appearance overrides', function () {
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    $sidebarBlade = File::get(resource_path('views/components/docs/layouts/sidebar.blade.php'));
    $appearanceJs = File::get(resource_path('js/vibe/appearance.js'));

    expect($sidebarCss)
        ->toContain('@layer components')
        ->toContain('.content-max-width')
        ->not->toContain('0 1px 0 0 color-mix(in oklab, var(--border) 80%, transparent)');

    expect($sidebarBlade)
        ->toContain('md:ps-0.5')
        ->toContain('md:mx-0')
        ->not->toContain('-mx-[1px]')
        ->toContain('[&.is-scrolled]:border-b-transparent [&.is-scrolled]:shadow-none')
        ->toContain('border-b-0');

    expect($appearanceJs)
        ->toContain("m.hdBorderMode === 'high' ? 'border-bottom: 1px solid var(--header-border) !important;' : 'border-bottom: 0 !important; box-shadow: none !important;'");
});

test('sidebar layout sticky header keeps identical background color and no glass tint when scrolled', function () {
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    $appearanceJs = File::get(resource_path('js/vibe/appearance.js'));
    $renderedSidebar = Blade::render('<x-docs.layouts.sidebar><div>Body</div></x-docs.layouts.sidebar>');

    expect(preg_match('/<header\b(.*?)<h2\b/s', $renderedSidebar, $matches))->toBe(1);
    $headerHtml = $matches[0];

    expect($headerHtml)
        ->toContain('bg-background')
        ->toContain('has-custom-scrolled')
        ->toContain('[&.is-scrolled]:bg-background')
        ->toContain('[&.is-scrolled]:backdrop-blur-none')
        ->not->toContain('[&.is-scrolled]:bg-header/80')
        ->not->toContain('[&.is-scrolled]:backdrop-blur-md')
        ->not->toContain('&amp;.is-scrolled');

    expect($sidebarCss)
        ->toContain('.content-max-width')
        ->not->toContain('--vibe-header-height')
        ->not->toContain('backdrop-filter: none;');

    expect($appearanceJs)
        ->toContain("const stickySidebarHdBg = hasCustomHd ? hdBg : 'var(--background)';")
        ->not->toContain("color-mix(in oklab, var(--background) 84%, transparent)");
});

test('docs layouts documentation renders contributor guide and dynamically discovered layouts across id and en locales', function () {
    $enLang = require lang_path('en/docs/layouts.php');
    $idLang = require lang_path('id/docs/layouts.php');
    expect(array_keys(\Illuminate\Support\Arr::dot($enLang)))
        ->toBe(array_keys(\Illuminate\Support\Arr::dot($idLang)));

    expect(\App\Support\LayoutDocsCatalog::slugs())
        ->toBe(['sidebar', 'sidebar-classic', 'topbar']);

    foreach (['id', 'en'] as $locale) {
        $html = $this->withSession(['locale' => $locale])
            ->get(route('docs.layouts.index'))
            ->assertOk()
            ->assertSee('contributing-layout', false)
            ->assertSee('available-layouts', false)
            ->assertSee('layout-sidebar', false)
            ->assertSee('layout-sidebar-classic', false)
            ->assertSee('layout-topbar', false)
            ->assertSee('registerLayoutHook', false)
            ->assertSee('syncRootAttributes', false)
            ->getContent();

        expect($html)
            ->toContain('vibe-preview')
            ->toContain('Modern Sidebar')
            ->toContain('Classic Sidebar')
            ->toContain('Horizontal Topbar')
            ->toContain('resources/views/components/docs/layouts/sidebar.blade.php')
            ->toContain('resources/views/components/docs/layouts/sidebar-classic.blade.php')
            ->toContain('resources/views/components/docs/layouts/topbar.blade.php')
            ->toContain('resources/css/vibe/layouts/sidebar.css')
            ->toContain('resources/js/vibe/layouts/sidebar.js')
            ->toContain('/docs/blade/layouts/demo/sidebar?embed=1')
            ->toContain('/docs/blade/layouts/demo/sidebar-classic?embed=1')
            ->toContain('/docs/blade/layouts/demo/topbar?embed=1')
            ->toContain('VibeLayoutPreview')
            ->toContain('frameHeight')
            ->toContain('stageHeight')
            ->not->toContain('MRR Growth')
            ->not->toContain('layout-cockpit')
            ->not->toContain('x-auth.layouts.')
            ->not->toContain('docs/layouts.contributing')
            ->not->toContain('docs/layouts.catalog')
            ->not->toContain('docs/layouts.previews');
    }

    foreach (\App\Support\LayoutDocsCatalog::slugs() as $slug) {
        $demoHtml = $this->get(route('docs.layouts.demo', $slug))->assertOk()->getContent();
        $embedHtml = $this->get(route('docs.layouts.demo', ['style' => $slug, 'embed' => 1]))
            ->assertOk()
            ->getContent();

        expect($demoHtml)
            ->toContain('layout-demo-showcase')
            ->toContain('data-layout-demo-tokens="true"');

        expect($embedHtml)
            ->toContain('layout-demo-showcase')
            ->toContain('data-layout-demo-tokens="true"')
            ->not->toContain('Back to Layout Docs');
    }

    $themeJs = File::get(resource_path('js/vibe/theme.js'));
    expect($themeJs)
        ->toContain('const resolvedGlobalCssUrl = !resolvedGlobalCss')
        ->toContain('syncOverrideStyleElement(styleId, activeCss)')
        ->toContain('syncOverrideLinkElement(styleId, activeCssUrl)');

    $topbarBlade = File::get(resource_path('views/components/docs/layouts/topbar.blade.php'));
    $topbarCss = File::get(resource_path('css/vibe/layouts/topbar.css'));
    expect($topbarBlade)->toContain('shell-frame relative overflow-x-clip');
    expect($topbarCss)->toContain('.content-max-width');
});

test('layout docs catalog automatically discovers newly added layouts while ignoring base', function () {
    $tempDir = sys_get_temp_dir().'/vibe-layout-discovery-'.uniqid('', true);
    File::ensureDirectoryExists($tempDir);

    try {
        File::put($tempDir.'/base.blade.php', '<html>{{ $slot }}</html>');
        File::put($tempDir.'/sidebar.blade.php', '<div>Sidebar</div>');
        File::put($tempDir.'/zenith.blade.php', '<div>Zenith</div>');

        $discovered = \App\Support\LayoutDocsCatalog::all($tempDir);
        expect(array_column($discovered, 'slug'))->toBe(['sidebar', 'zenith']);

        $zenith = $discovered[1];
        expect($zenith)
            ->toHaveKey('title', 'Zenith')
            ->toHaveKey('tag', '.layout-zenith')
            ->toHaveKey('panel_tag', '<x-panel.layouts.zenith>');
        expect($zenith['code'])->toBe('<div>Zenith</div>');
        expect($zenith['blade_code'])->toBe('<div>Zenith</div>');
    } finally {
        File::deleteDirectory($tempDir);
    }
});

test('all layouts and layout-actions omit the fullscreen toggle control', function () {
    $files = [
        resource_path('views/vibe/partials/layout-actions.blade.php'),
        resource_path('views/components/docs/layouts/base.blade.php'),
        resource_path('views/components/docs/layouts/sidebar.blade.php'),
        resource_path('views/components/docs/layouts/sidebar-classic.blade.php'),
        resource_path('views/components/docs/layouts/topbar.blade.php'),
        resource_path('js/vibe/layouts/core.js'),
        base_path('packages/vibe/resources/views/vibe/partials/layout-actions.blade.php'),
        base_path('packages/vibe/stubs/resources/views/components/panel/layouts/base.blade.php'),
        base_path('packages/vibe/stubs/resources/views/components/panel/layouts/sidebar.blade.php'),
        base_path('packages/vibe/stubs/resources/views/components/panel/layouts/sidebar-classic.blade.php'),
        base_path('packages/vibe/stubs/resources/views/components/panel/layouts/topbar.blade.php'),
        base_path('packages/vibe/resources/js/vibe/layouts/core.js'),
    ];

    foreach ($files as $file) {
        expect(File::get($file))
            ->not->toContain('showFullscreen')
            ->not->toContain('toggleFullscreen')
            ->not->toContain('syncFullscreenState')
            ->not->toContain('isFullscreen');
    }

    $renderedSidebar = Blade::render('<x-docs.layouts.sidebar>Body</x-docs.layouts.sidebar>');
    $renderedClassic = Blade::render('<x-docs.layouts.sidebar-classic>Body</x-docs.layouts.sidebar-classic>');
    $renderedTopbar = Blade::render('<x-docs.layouts.topbar>Body</x-docs.layouts.topbar>');

    foreach ([$renderedSidebar, $renderedClassic, $renderedTopbar] as $html) {
        expect($html)
            ->not->toContain('aria-label="Toggle fullscreen"')
            ->not->toContain('toggleFullscreen()');
    }
});

test('all layout stylesheets and core vibe css declare complete cascade layer architecture', function () {
    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain('@layer theme, base, components, utilities;')
        ->toContain('@layer theme')
        ->toContain('@layer components');

    foreach (['sidebar', 'sidebar-classic', 'topbar', 'auth-card', 'auth-simple', 'auth-split'] as $layout) {
        $css = File::get(resource_path("css/vibe/layouts/{$layout}.css"));

        expect($css)
            ->toContain('@reference "tailwindcss";')
            ->toContain('@reference "../app.css";')
            ->toContain('@layer theme, base, components, utilities;')
            ->toContain('@layer theme {')
            ->toContain('@layer base {')
            ->toContain('@layer components {')
            ->toContain('@layer utilities {');
    }
});

test('layout-actions quick search button aligns label and kbd badge evenly', function () {
    $actionsBlade = File::get(resource_path('views/vibe/partials/layout-actions.blade.php'));
    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));

    expect($actionsBlade)
        ->toContain('ps-3 pe-1.5 rounded-full')
        ->toContain('vibe-text-trim font-normal leading-none')
        ->toContain('h-5 px-2 rounded-full bg-muted/70 border border-border/80 text-[11px] font-sans font-medium leading-none')
        ->not->toContain('<span class="text-xs">⌘</span>K');

    expect($vibeCss)->toContain('text-box: trim-both cap alphabetic;');
});

test('preview, stepper, shortcut, sheet, and layout shell fixes keep surfaces, topbar scrollspy, and sharp radii consistent', function () {
    $previewHtml = Blade::render('<vibe:preview title="Demo"><p>Body</p></vibe:preview>');
    expect($previewHtml)->not->toContain("\n}\n");

    $stepperHtml = Blade::render('<vibe:stepper><vibe:stepper.header><vibe:stepper.step step="1" title="One" /></vibe:stepper.header></vibe:stepper>');
    expect($stepperHtml)
        ->toContain('role="none"')
        ->toContain('vibe-stepper-step')
        ->not->toContain('vibe-stepper-step group/step relative focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 rounded-lg');

    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));
    $classicCss = File::get(resource_path('css/vibe/layouts/sidebar-classic.css'));
    $topbarCss = File::get(resource_path('css/vibe/layouts/topbar.css'));
    $shortcutJs = File::get(resource_path('js/vibe/shortcut.js'));
    $sheetJs = File::get(resource_path('js/vibe/sheet.js'));
    $coreJs = File::get(resource_path('js/vibe/core.js'));

    expect($sidebarCss)
        ->toContain('border-radius: var(--radius-5xl);')
        ->not->toContain('.vibe-todo-group');
    expect($classicCss)->toContain('border-radius: var(--radius-md);');
    expect($topbarCss)->toContain('.content-max-width');
    expect($shortcutJs)->toContain('dialog.className = \'vibe-modal vibe-modal-container vibe-modal-dismissible bg-card text-card-foreground border border-border shadow-2xl');
    expect($sheetJs)
        ->toContain("contains('vibe-sheet')")
        ->toContain('const sheetEl = this.getSheetElement();');
    expect($coreJs)
        ->toContain("docsStyle.overflowY === 'auto' || docsStyle.overflowY === 'scroll'")
        ->toContain('header.topbar-header');
});

test('button group delegates default radii to component layer and scales cleanly in sidebar layout', function () {
    $groupTag = static function (string $html): string {
        preg_match('/^<div\b(?:"[^"]*"|\'[^\']*\'|[^>])*>/', trim($html), $matches);

        return $matches[0] ?? $html;
    };

    $defaultTag = $groupTag(Blade::render('<vibe:button.group variant="surface"><vibe:button variant="plain">One</vibe:button></vibe:button.group>'));
    $largeTag = $groupTag(Blade::render('<vibe:button.group size="lg"><vibe:button variant="plain">One</vibe:button></vibe:button.group>'));
    $attachedTag = $groupTag(Blade::render('<vibe:button.group :attached="true"><vibe:button>One</vibe:button><vibe:button>Two</vibe:button></vibe:button.group>'));
    $overrideTag = $groupTag(Blade::render('<vibe:button.group variant="surface" class="rounded-lg"><vibe:button variant="plain">One</vibe:button></vibe:button.group>'));

    expect($defaultTag)
        ->toContain('vibe-button-group')
        ->toContain('vibe-button-group-horizontal')
        ->toContain('vibe-button-group-surface')
        ->not->toContain('rounded-')
        ->not->toContain('rounded-lg')
        ->not->toContain('rounded-xl')
        ->not->toContain('rounded-2xl');

    expect($largeTag)
        ->toContain('vibe-button-group-lg')
        ->not->toContain('rounded-xl');

    expect($attachedTag)
        ->toContain('vibe-button-group-attached')
        ->toContain('rounded-e-none!')
        ->toContain('rounded-s-none!')
        ->not->toContain('rounded-r-none!')
        ->not->toContain('rounded-l-none!');

    expect($overrideTag)->toContain('rounded-lg');

    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));

    expect($vibeCss)
        ->toContain('.vibe-button-group:not(.vibe-button-group-attached)')
        ->toContain('.vibe-button-group:is(.vibe-button-group-md, .vibe-button-group-lg):not(.vibe-button-group-attached)')
        ->toContain('.vibe-button-group.vibe-button-group-xl:not(.vibe-button-group-attached)')
        ->toContain('--vibe-group-inner-radius: max(0px, calc(var(--vibe-group-outer-radius) - var(--vibe-group-pad) - var(--vibe-group-border)));');

    expect($sidebarCss)
        ->toContain('--vibe-component-radius: var(--radius-xl, calc(var(--radius, 0.5rem) * 1.25));')
        ->toContain('--vibe-component-inner-radius: var(--radius-md, calc(var(--radius, 0.5rem) * 0.75));')
        ->not->toContain('.vibe-button-group')
        ->not->toContain(':is(.rounded, .rounded-xs, .rounded-sm, .rounded-md, .rounded-lg,');

    $buttonDefaultHtml = Blade::render('<vibe:button>Default</vibe:button>');
    $buttonOverrideHtml = Blade::render('<vibe:button class="rounded-md">Override</vibe:button>');
    $buttonLinkHtml = Blade::render('<vibe:button variant="link">Link</vibe:button>');

    expect($buttonDefaultHtml)
        ->toContain('vibe-button')
        ->toContain('rounded-lg')
        ->not->toContain('vibe-button-rounded-custom');
    expect($buttonOverrideHtml)
        ->toContain('vibe-button-rounded-custom')
        ->toContain('rounded-md');
    expect($buttonLinkHtml)->toContain('vibe-button-link');
});

test('all Vibe controls, menus, and DataTable elements sync with Appearance radius in sidebar layout without pill hijack', function () {
    $badgeHtml = Blade::render('<vibe:badge>New</vibe:badge>');
    $badgeOverrideHtml = Blade::render('<vibe:badge class="rounded-lg">Custom</vibe:badge>');
    $checkboxCardHtml = Blade::render('<vibe:checkbox name="agree" card="true" label="Agree" />');
    $imageHtml = Blade::render('<vibe:image src="/sample.png" alt="Sample" />');
    $imageCircleHtml = Blade::render('<vibe:image src="/sample.png" alt="Avatar" class="rounded-full" />');
    $contextMenuHtml = Blade::render('<vibe:context><vibe:context.menu><span>Copy</span></vibe:context.menu></vibe:context>');
    $dropdownItemsHtml = Blade::render('<vibe:dropdown><vibe:dropdown.trigger><button type="button">Menu</button></vibe:dropdown.trigger><vibe:dropdown.items><span>One</span></vibe:dropdown.items></vibe:dropdown>');
    $tabOverrideHtml = Blade::render('<vibe:tabs><vibe:tabs.list class="rounded-2xl"><vibe:tabs.tab name="a" class="rounded-xl">One</vibe:tabs.tab></vibe:tabs.list></vibe:tabs>');
    $dateTimeHtml = Blade::render('<vibe:date-time name="dt" />');
    $swipeHtml = Blade::render('<vibe:swipe label="Confirm" />');

    expect($badgeHtml)->toContain('vibe-badge')->not->toContain('rounded-md');
    expect($badgeOverrideHtml)->toContain('rounded-lg');
    expect($checkboxCardHtml)->toContain('vibe-checkbox-card')->not->toContain('rounded-xl');
    expect($imageHtml)->toContain('vibe-image')->not->toContain('rounded-lg');
    expect($imageCircleHtml)->toContain('rounded-full');
    expect($contextMenuHtml)->toContain('vibe-context-menu')->not->toContain('rounded-md');
    expect($dropdownItemsHtml)->toContain('vibe-dropdown-items')->toContain('vibe-dropdown-menu-panel')->not->toContain('rounded-md');
    expect($tabOverrideHtml)->toContain('vibe-rounded-custom');
    expect($dateTimeHtml)->toContain('vibe-date-time-trigger');
    expect($swipeHtml)->toContain('vibe-swipe-track')->toContain('vibe-swipe-handle');

    $datatableHtml = \Livewire\Livewire::test(\App\Livewire\DemoUsersTable::class)->html();
    expect($datatableHtml)
        ->toContain('vibe-datatable-wrapper')
        ->toContain('vibe-datatable-root')
        ->toContain('search-data')
        ->toContain('vibe-datatable-control')
        ->toContain('vibe-datatable-pagination')
        ->not->toContain('vibe-datatable-wrapper w-full overflow-x-auto rounded-xl');

    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    $sidebarCss = File::get(resource_path('css/vibe/layouts/sidebar.css'));

    expect($vibeCss)
        ->toContain('.vibe-badge:is(.vibe-badge-xs, .vibe-badge-sm)')
        ->toContain('.vibe-checkbox-card')
        ->toContain('.vibe-image')
        ->toContain('.vibe-context-menu');

    expect($sidebarCss)
        ->toContain('--vibe-component-radius: var(--radius-xl, calc(var(--radius, 0.5rem) * 1.25));')
        ->toContain('--vibe-component-inner-radius: var(--radius-md, calc(var(--radius, 0.5rem) * 0.75));')
        ->not->toContain('.vibe-swipe-fill')
        ->not->toContain('.vibe-dropdown-menu');
});

test('all layouts support Tailwind-first headerClass, subHeader, footer, right-aligned sidebar symmetry, and topbar nav toggles', function () {
    $sidebarRight = Blade::render(<<<'BLADE'
<x-docs.layouts.sidebar sidebarPosition="right" headerClass="bg-card" shell="floating">
    <x-slot:subHeader><div>Right Subheader</div></x-slot:subHeader>
    <div>Main Content</div>
    <x-slot:footer><div>Right Footer</div></x-slot:footer>
</x-docs.layouts.sidebar>
BLADE);

    expect($sidebarRight)
        ->toContain('bg-card')
        ->toContain('order-2 right-0')
        ->toContain('md:ps-0')
        ->toContain('md:ps-3')
        ->toContain('Right Subheader')
        ->toContain('Right Footer');

    $classicRight = Blade::render(<<<'BLADE'
<x-docs.layouts.sidebar-classic sidebarPosition="right" headerClass="bg-card">
    <x-slot:subHeader><div>Classic Subheader</div></x-slot:subHeader>
    <div>Classic Body</div>
    <x-slot:footer><div>Classic Footer</div></x-slot:footer>
</x-docs.layouts.sidebar-classic>
BLADE);

    expect($classicRight)
        ->toContain('bg-card')
        ->toContain('order-2 right-0 md:border-l')
        ->toContain('Classic Subheader')
        ->toContain('Classic Footer');

    $topbarCustom = Blade::render(<<<'BLADE'
<x-docs.layouts.topbar headerClass="py-3 bg-card" :showNav="false" :showSheetTrigger="false" mainScrollId="pos-scroll">
    <x-slot:subHeader><div>POS Ribbon</div></x-slot:subHeader>
    <div>POS Content</div>
    <x-slot:footer><div>POS Footer</div></x-slot:footer>
</x-docs.layouts.topbar>
BLADE);

    expect($topbarCustom)
        ->not->toContain('topbar-header')
        ->not->toContain('topbar-inner')
        ->not->toContain('topbar-menu-sheet panel-sheet')
        ->toContain('content-max-width')
        ->toContain('py-3 bg-card')
        ->not->toContain('bg-header/88')
        ->toContain('id="pos-scroll"')
        ->toContain('POS Ribbon')
        ->toContain('POS Footer')
        ->not->toContain('aria-label="Primary"')
        ->not->toContain('topbar-sheet-trigger');

    expect($sidebarRight)->toContain('content-max-width');
    expect($classicRight)->toContain('content-max-width');
});
