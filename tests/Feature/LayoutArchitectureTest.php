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
        ->toContain('popovertarget="vibe-topbar-menu"')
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
    expect($vibeStyles)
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
    $cssPath = resource_path('css/vibe/layouts/tmp-layout-arch-topbar.css');
    $jsPath = resource_path('js/vibe/layouts/tmp-layout-arch-topbar.js');

    expect(File::exists($layoutPath))->toBeTrue();
    expect(File::exists($menuPath))->toBeTrue();
    expect(File::exists(resource_path('views/components/tmp-layout-arch/partials/optional/search-modal.blade.php')))->toBeTrue();
    expect(File::exists($cssPath))->toBeTrue();
    expect(File::exists($jsPath))->toBeTrue();

    expect(File::get($layoutPath))
        ->toContain("'panel' => 'tmp-layout-arch'")
        ->toContain('resources/css/vibe/layouts/tmp-layout-arch-topbar.css')
        ->toContain('resources/js/vibe/layouts/tmp-layout-arch-topbar.js');

    expect(File::get($cssPath))
        ->toContain("@import './topbar.css';")
        ->toContain('.layout-topbar.panel-tmp-layout-arch');

    // Create stub route so vibe:page detects the panel group
    File::put(base_path('routes/tmp-layout-arch.php'), "<?php\n// test\n");

    $this->artisan('vibe:page', [
        'layout' => 'tmp-layout-arch',
        'name' => 'reports',
        '--blank' => true,
    ])->assertSuccessful();

    expect(File::get($menuPath))->toContain('Reports');
});

test('docs layouts showcase and live demo routes render cleanly in both id and en locales', function () {
    foreach (['id', 'en'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get('/docs/layouts')
            ->assertStatus(200)
            ->assertSee('sidebar')
            ->assertSee('sidebar-classic')
            ->assertSee('topbar');

        foreach (['sidebar', 'sidebar-classic', 'topbar'] as $style) {
            $this->withSession(['locale' => $locale])
                ->get("/docs/layouts/demo/{$style}")
                ->assertStatus(200)
                ->assertSee("layout-{$style}", false);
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
        ->toContain('--vibe-layout-radius: 1.5rem;')
        ->toContain('.sidebar-header')
        ->toContain('.sheet-header')
        ->toContain('.panel-sheet')
        ->toContain('.sheet-fixed.panel-sheet')
        ->toContain('.layout-header')
        ->toContain('.shell-bottom-cap')
        ->toContain('block-size: calc(var(--vibe-header-height, 3.5rem) + 1px)')
        ->toContain('padding-inline-end: var(--vibe-layout-gap);')
        ->toContain('background-color: var(--header) !important;')
        ->toContain('border-bottom: 1px solid var(--sidebar-border)')
        ->toContain('border-bottom: 0 !important;')
        ->toContain('overflow-x: clip;')
        ->not->toContain('1px dashed')
        ->not->toContain('scrollbar-gutter: stable')
        ->not->toContain('[data-')
        ->not->toContain('[vibe:');

    expect(File::get(resource_path('css/vibe/vibe.css')))
        ->toContain('dialog.modal-dialog:not([open])')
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
        ->toContain('layout-header');

    $classicCss = File::get(resource_path('css/vibe/layouts/sidebar-classic.css'));
    expect($classicCss)
        ->toContain('.sidebar-header')
        ->toContain('.layout-header')
        ->toContain('block-size: var(--vibe-header-height)')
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
        ->toContain('card')
        ->toContain('card-header')
        ->toContain('card-title')
        ->toContain('card-description')
        ->toContain('card-content')
        ->toContain('card-footer')
        ->not->toContain('data-vibe-');
});
