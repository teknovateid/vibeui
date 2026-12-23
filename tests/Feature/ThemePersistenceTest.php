<?php

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Teknovate\VibeUi\Models\ThemeSetting;
use Teknovate\VibeUi\Services\ThemeService;

uses(DatabaseTransactions::class);

beforeEach(function () {
    $themeService = app(ThemeService::class);
    $themeService->clearCache();
    ThemeSetting::where('key', 'global')->delete();
    $themeService->clearCache();
});

test('theme service resolves config storage mode by default and allows persistent db cache override', function () {
    Config::set('vibe.theme.storage_mode', 'hybrid');
    $themeService = app(ThemeService::class);

    expect($themeService->getStorageMode())->toBe('hybrid');

    $saved = $themeService->saveStorageMode('global_only', 'Tester');

    expect($saved['storage_mode'])->toBe('global_only')
        ->and($themeService->getStorageMode())->toBe('global_only');
});

test('theme storage mode endpoint validates input, respects gate authorization, and persists mode', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('vibe.theme.global.storage-mode'), [
            'storage_mode' => 'invalid_mode',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['storage_mode']);

    Config::set('vibe.theme.gate', 'vibe.manage-theme-test');
    Gate::define('vibe.manage-theme-test', fn ($authUser) => false);

    $this->actingAs($user)
        ->postJson(route('vibe.theme.global.storage-mode'), [
            'storage_mode' => 'global_only',
        ])
        ->assertForbidden();

    Gate::define('vibe.manage-theme-test', fn ($authUser) => true);

    $this->actingAs($user)
        ->postJson(route('vibe.theme.global.storage-mode'), [
            'storage_mode' => 'global_only',
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('storage_mode', 'global_only')
        ->assertJsonPath('theme.storage_mode', 'global_only');

    $this->actingAs($user)
        ->getJson(route('vibe.theme.global.show'))
        ->assertOk()
        ->assertJsonPath('storage_mode', 'global_only')
        ->assertJsonPath('can_manage', true);

    Config::set('vibe.theme.gate', null);
});

test('resetting global theme tokens preserves configured storage mode', function () {
    $themeService = app(ThemeService::class);
    $themeService->saveGlobalTheme(
        tokens: ['customHex' => '#4f46e5', 'mode' => 'dark'],
        css: ':root { --primary: #4f46e5; }',
        isLocked: true,
        updatedBy: 'Admin',
        storageMode: 'global_only',
    );

    expect($themeService->getStorageMode())->toBe('global_only');

    $themeService->resetGlobalTheme();

    $global = $themeService->getGlobalTheme();

    expect($global['tokens'])->toBeNull()
        ->and($global['css'])->toBeNull()
        ->and($global['is_locked'])->toBeFalse()
        ->and($themeService->getStorageMode())->toBe('global_only');
});

test('vibeStyles injects global_only storage mode while keeping light/dark mode in localStorage', function () {
    $themeService = app(ThemeService::class);
    $themeService->saveGlobalTheme(
        tokens: ['customHex' => '#2563eb', 'mode' => 'light'],
        css: ':root { --primary: #2563eb; }',
        isLocked: false,
        updatedBy: 'Admin',
        storageMode: 'global_only',
    );

    $rendered = Blade::render('@vibeStyles');
    $initJs = file_get_contents(public_path('vibe/init.js'));

    expect($rendered)
        ->toContain('<script id="vibe-config" type="application/json" data-navigate-once="true">')
        ->toContain('"storageMode":"global_only"')
        ->toContain('<link id="vibe-theme-override" rel="stylesheet" href="'.route('vibe.theme.override-css'))
        ->toContain(asset('vibe/init.js'));

    expect($initJs)
        ->toContain("var allowLocalMode = (mode === 'global_only') || !isLocked")
        ->toContain("var allowLocalTokens = (mode === 'local_only') || (mode === 'hybrid' && !isLocked)");

    $this->get(route('vibe.theme.override-css'))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/css; charset=UTF-8')
        ->assertSee(':root { --primary: #2563eb; }', false);
});

test('appearance settings page renders vibe:radio controls for selecting storage method', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('name="theme_storage_mode"', false)
        ->assertSee('value="hybrid"', false)
        ->assertSee('value="local_only"', false)
        ->assertSee('value="global_only"', false)
        ->assertSee('changeStorageMode(', false)
        ->assertSee('name="is_global_locked"', false)
        ->assertSee('check-icon', false)
        ->assertSee(__('vibe/settings.appearance.storage_mode_title'))
        ->assertDontSee('switchScope(', false)
        ->assertDontSee(__('vibe/settings.appearance.local_pref_tab'))
        ->assertDontSee(__('vibe/settings.appearance.global_system_tab'));
});

test('appearance settings font radio cards and font module avoid duplicate selectFont overrides and register all four fonts', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('docs.settings.appearance'))
        ->assertOk()
        ->assertSee('role="radiogroup"', false)
        ->assertSee('@click="selectFont(f.name, f.value)"', false)
        ->assertSee("selectedFontName === f.name ? 'border-primary bg-primary text-primary-foreground'", false)
        ->assertSee(':style="{ fontFamily: f.value }"', false)
        ->assertDontSee('block pt-1 font-mono', false);

    $appearanceJs = file_get_contents(resource_path('js/vibe/appearance.js'));
    expect($appearanceJs)
        ->toContain('resolveFont(')
        ->toContain('ensureFontLoaded(');

    expect(substr_count($appearanceJs, 'selectFont('))->toBe(1)
        ->and(substr_count($appearanceJs, 'selectRadius('))->toBe(1);

    $viteConfig = file_get_contents(base_path('vite.config.js'));
    expect($viteConfig)
        ->toMatch('/bunny\([\'"]Figtree[\'"]/')
        ->toMatch('/bunny\([\'"]Inter[\'"]/')
        ->toMatch('/bunny\([\'"]Plus Jakarta Sans[\'"]/')
        ->toMatch('/bunny\([\'"]Outfit[\'"]/');
});

test('global theme save endpoint persists tokens and css in global_only mode and appearance.js uses unified buildThemeCss', function () {
    $user = User::factory()->create();

    $tokens = [
        'mode' => 'system',
        'customHex' => '#2563eb',
        'selectedRadius' => '0.75rem',
        'selectedFontName' => 'Outfit',
        'selectedFontValue' => "'Outfit', ui-sans-serif, system-ui, sans-serif",
        'tablesView' => 'compact',
    ];
    $css = ":root, html, body { --primary: #2563eb !important; --font-sans: 'Outfit', ui-sans-serif, system-ui, sans-serif !important; }";

    $this->actingAs($user)
        ->postJson(route('vibe.theme.global.save'), [
            'tokens' => $tokens,
            'css' => $css,
            'is_locked' => false,
            'storage_mode' => 'global_only',
        ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('storage_mode', 'global_only')
        ->assertJsonPath('theme.tokens.selectedFontName', 'Outfit')
        ->assertJsonPath('theme.tokens.customHex', '#2563eb')
        ->assertJsonPath('theme.css', $css);

    $this->actingAs($user)
        ->getJson(route('vibe.theme.global.show'))
        ->assertOk()
        ->assertJsonPath('storage_mode', 'global_only')
        ->assertJsonPath('theme.tokens.selectedFontName', 'Outfit')
        ->assertJsonPath('theme.css', $css);

    $appearanceJs = file_get_contents(resource_path('js/vibe/appearance.js'));
    expect($appearanceJs)
        ->toContain('buildThemeCss()')
        ->toContain('return this.buildThemeCss();')
        ->toContain('flushPendingGlobalSave()')
        ->toContain('_pendingGlobalSave');

    $themeJs = file_get_contents(resource_path('js/vibe/theme.js'));
    expect($themeJs)
        ->toContain('_liveGlobalOverride');
});

test('vibeStyles adds fallback bunny stylesheet link for global selected font only when missing from Vite fonts', function () {
    $themeService = app(ThemeService::class);
    $themeService->saveGlobalTheme(
        tokens: ['selectedFontName' => 'Outfit'],
        css: ":root { --font-sans: 'Outfit', ui-sans-serif, system-ui, sans-serif !important; }",
        isLocked: false,
        updatedBy: 'Admin',
        storageMode: 'global_only',
    );

    \Illuminate\Support\Facades\Vite::shouldReceive('fonts')
        ->once()
        ->andReturn('<style>@font-face { font-family: "Instrument Sans"; }</style>');

    $missingRendered = Blade::render('@vibeStyles');
    expect($missingRendered)
        ->toContain('id="vibe-bunny-font-outfit"')
        ->toContain('https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap');

    \Illuminate\Support\Facades\Vite::shouldReceive('fonts')
        ->once()
        ->andReturn('<style>@font-face { font-family: "Outfit"; }</style>');

    $presentRendered = Blade::render('@vibeStyles');
    expect($presentRendered)
        ->not->toContain('id="vibe-bunny-font-outfit"');
});

test('theme service and vibeStyles sanitize CSS and JSON payloads to prevent stored XSS', function () {
    $themeService = app(ThemeService::class);
    $maliciousCss = ":root { --primary: #2563eb; }\n</style><script>alert(1)</script><img src=x onerror=alert(2)>\n@import url(https://evil.example/x.css);\nbody { background: expression(alert(3)); }";
    $maliciousTokens = [
        'customHex' => '</script><script>alert(4)</script>',
        'mode' => 'light',
    ];

    $saved = $themeService->saveGlobalTheme(
        tokens: $maliciousTokens,
        css: $maliciousCss,
        isLocked: false,
        updatedBy: 'Auditor',
        storageMode: 'global_only',
    );

    expect($saved['css'])
        ->toContain('--primary: #2563eb;')
        ->not->toContain('</style>')
        ->not->toContain('<script>')
        ->not->toContain('<img')
        ->not->toContain('@import')
        ->not->toContain('expression(');

    $rendered = Blade::render('@vibeStyles');

    expect($rendered)
        ->not->toContain('</style><script>')
        ->not->toContain('</script><script>')
        ->toContain('\u003C\/script\u003E\u003Cscript\u003Ealert(4)\u003C\/script\u003E');
});

test('theme gate authorization respects dynamic Gate::before abilities even without Gate::define', function () {
    $allowedUser = User::factory()->create();
    $deniedUser = User::factory()->create();

    Config::set('vibe.theme.gate', 'dynamic.spatie.like.permission');

    Gate::before(function ($user, string $ability) use ($allowedUser) {
        if ($ability === 'dynamic.spatie.like.permission') {
            return (int) $user->id === (int) $allowedUser->id ? true : null;
        }

        return null;
    });

    $themeService = app(ThemeService::class);
    expect($themeService->canManage($deniedUser))->toBeFalse()
        ->and($themeService->canManage($allowedUser))->toBeTrue();

    $this->actingAs($deniedUser)
        ->postJson(route('vibe.theme.global.storage-mode'), [
            'storage_mode' => 'global_only',
        ])
        ->assertForbidden();

    $this->actingAs($allowedUser)
        ->postJson(route('vibe.theme.global.storage-mode'), [
            'storage_mode' => 'global_only',
        ])
        ->assertOk();

    Config::set('vibe.theme.gate', null);
});

test('foreground design tokens and custom foreground css variables persist safely across save and ssr injection', function () {
    $user = User::factory()->create();

    $tokens = [
        'mode' => 'light',
        'customHex' => '#f59e0b',
        'primaryFgModeLight' => 'custom',
        'primaryCustomFgLight' => '#18181b',
        'selectedSurfaceLight' => 'custom',
        'surfaceCustomBgLight' => '#f8fafc',
        'surfaceCustomFgLight' => '#0f172a',
        'surfaceCustomCardLight' => '#ffffff',
        'surfaceCustomCardFgLight' => '#1e293b',
        'surfaceCustomSecondaryFgLight' => '#334155',
        'surfaceCustomMutedFgLight' => '#64748b',
        'surfaceCustomPopoverFgLight' => '#0f172a',
        'surfaceCustomContainerFgLight' => '#1e293b',
        'sidebarStyleLight' => 'custom',
        'sidebarFgModeLight' => 'custom',
        'sidebarCustomFgLight' => '#0f172a',
        'headerStyleLight' => 'custom',
        'headerFgModeLight' => 'custom',
        'headerCustomFgLight' => '#1e293b',
        'navStyleLight' => 'custom',
        'navCustomHoverFgLight' => '#0284c7',
        'tableStyleLight' => 'custom',
        'tableFgModeLight' => 'custom',
        'tableCustomHeaderFgLight' => '#475569',
        'selectedSemantic' => 'custom',
        'semanticCustomSuccessFg' => '#ffffff',
        'semanticCustomWarningFg' => '#09090b',
        'semanticCustomDestructiveFg' => '#ffffff',
        'semanticCustomInfoFg' => '#09090b',
    ];

    $css = <<<'CSS'
:root { --success-foreground: #ffffff !important; --warning-foreground: #09090b !important; }
html:not(.dark) { --primary: #f59e0b !important; --primary-foreground: #18181b !important; --foreground: #0f172a !important; --card-foreground: #1e293b !important; --popover-foreground: #0f172a !important; --container-foreground: #1e293b !important; --secondary-foreground: #334155 !important; --muted-foreground: #64748b !important; --sidebar-foreground: #0f172a !important; --header-foreground: #1e293b !important; --nav-hover-fg: #0284c7 !important; --table-header-foreground: #475569 !important; }
CSS;

    $this->actingAs($user)
        ->postJson(route('vibe.theme.global.save'), [
            'tokens' => $tokens,
            'css' => $css,
            'is_locked' => false,
            'storage_mode' => 'global_only',
        ])
        ->assertOk()
        ->assertJsonPath('theme.tokens.surfaceCustomFgLight', '#0f172a')
        ->assertJsonPath('theme.tokens.semanticCustomWarningFg', '#09090b')
        ->assertJsonPath('theme.css', trim($css));

    $rendered = Blade::render('@vibeStyles');
    expect($rendered)
        ->toContain('<link id="vibe-theme-override" rel="stylesheet" href="'.route('vibe.theme.override-css'))
        ->toContain('primaryCustomFgLight');

    $this->get(route('vibe.theme.override-css'))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/css; charset=UTF-8')
        ->assertSee('--foreground: #0f172a', false)
        ->assertSee('--card-foreground: #1e293b', false)
        ->assertSee('--muted-foreground: #64748b', false)
        ->assertSee('--primary-foreground: #18181b', false)
        ->assertSee('--warning-foreground: #09090b', false);
});

test('head assets serve clean external stylesheets and init script with cache headers', function () {
    $themeService = app(ThemeService::class);
    $themeService->saveGlobalTheme(
        tokens: ['customHex' => '#18181b', 'mode' => 'system'],
        css: ':root { --primary: #18181b; }',
        isLocked: false,
        updatedBy: 'Auditor',
        storageMode: 'global_only',
    );

    $overrideResponse = $this->get(route('vibe.theme.override-css'));
    $overrideResponse->assertOk()
        ->assertHeader('Content-Type', 'text/css; charset=UTF-8')
        ->assertSee(':root { --primary: #18181b; }', false);

    $overrideHash = substr(sha1(':root { --primary: #18181b; }'), 0, 12);
    $immutableOverride = $this->get(route('vibe.theme.override-css', ['v' => $overrideHash]));
    $immutableOverride->assertOk();
    expect((string) $immutableOverride->headers->get('Cache-Control'))->toContain('immutable');

    $initJsResponse = $this->get(route('vibe.theme.init-js'));
    $initJsResponse->assertOk()
        ->assertHeader('Content-Type', 'application/javascript; charset=UTF-8')
        ->assertSee('window.VIBE_PREFIX', false);

    $reactHtml = $this->get(route('docs.react.index'))->assertOk()->getContent();
    $reactHead = explode('</head>', $reactHtml, 2)[0] ?? '';
    expect($reactHead)
        ->toContain('id="vibe-theme-override"')
        ->toContain('id="vibe-config"')
        ->toContain('id="vibe-init-script"')
        ->not->toContain('id="vibe-anti-fouc-transitions"')
        ->not->toContain('var rawTheme = localStorage.getItem')
        ->not->toContain('<style id="vibe-theme-override"');

    $bladeHtml = $this->get(route('docs.index'))->assertOk()->getContent();
    $bladeHead = explode('</head>', $bladeHtml, 2)[0] ?? '';
    expect($bladeHead)
        ->toContain('id="vibe-theme-override"')
        ->toContain('id="vibe-config"')
        ->toContain('id="vibe-init-script"')
        ->not->toContain('id="vibe-anti-fouc-transitions"')
        ->not->toContain('<style id="vibe-theme-override"');

    \Illuminate\Support\Facades\Vite::shouldReceive('fonts')
        ->once()
        ->andReturn('<style>@font-face { font-family: "Inter"; src: url("/fonts/inter.woff2") format("woff2"); }</style>');

    $fontsResponse = $this->get(route('vibe.theme.fonts-css'));
    $fontsResponse->assertOk()
        ->assertHeader('Content-Type', 'text/css; charset=UTF-8')
        ->assertSee('@font-face', false)
        ->assertSee('font-family: "Inter"', false);
});

test('motionPreset and themeAnimation tokens persist cleanly via global save endpoint and render in vibeStyles', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('vibe.theme.global.save'), [
            'tokens' => [
                'reduceMotion' => false,
                'motionPage' => true,
                'motionFeel' => 'snappy',
                'motionPreset' => 'blurIn',
                'themeAnimation' => 'shutter',
            ],
            'css' => ':root {}',
            'is_locked' => false,
            'storage_mode' => 'global_only',
        ])
        ->assertOk()
        ->assertJsonPath('theme.tokens.motionPreset', 'blurIn')
        ->assertJsonPath('theme.tokens.themeAnimation', 'shutter')
        ->assertJsonPath('theme.tokens.motionFeel', 'snappy');

    $rendered = Blade::render('@vibeStyles');
    expect($rendered)
        ->toContain('"motionPreset":"blurIn"')
        ->toContain('"themeAnimation":"shutter"');
});
