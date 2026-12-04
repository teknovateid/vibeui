<?php

namespace Teknovate\VibeUi;

require_once __DIR__.'/helpers.php';

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Console\OutputStyle;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\CachesConfiguration;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\ComponentAttributeBag;
use Laravel\Passkeys\Events\PasskeyVerified;
use Laravel\Passkeys\Passkeys;
use Livewire\Blaze\BlazeManager;
use Rappasoft\LaravelLivewireTables\Mechanisms\RappasoftFrontendAssets;
use TailwindMerge\Contracts\TailwindMergeContract;
use TailwindMerge\TailwindMerge;
use Teknovate\VibeUi\Commands\AssetsCommand;
use Teknovate\VibeUi\Commands\AuthCommand;
use Teknovate\VibeUi\Commands\CleanCommand;
use Teknovate\VibeUi\Commands\ComponentCommand;
use Teknovate\VibeUi\Commands\CrudCommand;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Commands\LayoutCommand;
use Teknovate\VibeUi\Commands\McpCommand;
use Teknovate\VibeUi\Commands\McpInstallCommand;
use Teknovate\VibeUi\Commands\PageCommand;
use Teknovate\VibeUi\Commands\ReleaseCommand;
use Teknovate\VibeUi\Commands\SyncCommand;
use Teknovate\VibeUi\Commands\TableMakeCommand;
use Teknovate\VibeUi\Commands\VibeCommand;
use Teknovate\VibeUi\Support\AssetPublisher;
use Teknovate\VibeUi\Mcp\Handlers\PromptHandler;
use Teknovate\VibeUi\Mcp\Handlers\ResourceHandler;
use Teknovate\VibeUi\Mcp\Handlers\ToolHandler;
use Teknovate\VibeUi\Mcp\McpServer;
use Teknovate\VibeUi\Mcp\Registry\VibeMetadataRegistry;
use Teknovate\VibeUi\Http\Middleware\RequirePasswordConfirmation;
use Teknovate\VibeUi\Http\Middleware\SetLocale;
use Teknovate\VibeUi\Http\Middleware\TrackNavigationState;
use Teknovate\VibeUi\Http\Middleware\VibeIdleTimeout;

class VibeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $hasAppConfig = is_file($this->app->configPath('vibe.php'));
        $appHadSoundsKey = $hasAppConfig
            && array_key_exists('sounds', (array) $this->app->make('config')->get('vibe', []));

        $this->mergeConfigFrom(
            __DIR__.'/../config/vibe.php',
            'vibe'
        );

        // Preserve deliberate deletion of the top-level 'sounds' key in published config/vibe.php.
        if ($hasAppConfig
            && ! $appHadSoundsKey
            && ! ($this->app instanceof CachesConfiguration && $this->app->configurationIsCached())) {
            $vibeConfig = (array) $this->app->make('config')->get('vibe', []);
            unset($vibeConfig['sounds']);
            $this->app->make('config')->set('vibe', $vibeConfig);
        }

        // Register TailwindMerge bindings
        if (! $this->app->bound(TailwindMergeContract::class)) {
            $this->app->singleton(TailwindMergeContract::class, static function ($app): TailwindMerge {
                $factory = TailwindMerge::factory()
                    ->withConfiguration(config('tailwind-merge', []));

                try {
                    if ($app->bound('cache')) {
                        $defaultStore = $app->isProduction() ? config('cache.default', 'array') : 'array';
                        $cacheStore = config('tailwind-merge.cache', config('vibe.tailwind_merge_cache', $defaultStore));
                        $factory->withCache($app->make('cache')->store($cacheStore));
                    }
                } catch (\Throwable $e) {
                    // Ignore cache store failure (e.g. during early bootstrap or testing)
                }

                return $factory->make();
            });

            $this->app->alias(TailwindMergeContract::class, 'tailwind-merge');
            $this->app->alias(TailwindMergeContract::class, TailwindMerge::class);
        }

        // Register TwoFactorManager
        $this->app->singleton(Services\TwoFactorManager::class, function () {
            return new Services\TwoFactorManager;
        });

        // Register ThemeService
        $this->app->singleton(Services\ThemeService::class, function () {
            return new Services\ThemeService;
        });

        // Register QR Login Manager and Service
        $this->app->singleton(Services\QrLogin\QrLoginManager::class, function ($app) {
            return new Services\QrLogin\QrLoginManager($app);
        });

        $this->app->singleton(Services\QrLogin\QrLoginService::class, function ($app) {
            return new Services\QrLogin\QrLoginService(
                $app->make(Services\QrLogin\QrLoginManager::class),
            );
        });

        // Register MCP Registry and Server
        $this->app->singleton(VibeMetadataRegistry::class, function () {
            return new VibeMetadataRegistry;
        });

        $this->app->singleton(McpServer::class, function ($app) {
            $registry = $app->make(VibeMetadataRegistry::class);

            return new McpServer(
                new ToolHandler($registry),
                new ResourceHandler($registry),
                new PromptHandler,
            );
        });

        // Suppress passkey routes if disabled
        if (class_exists(Passkeys::class) && ! (config('passkeys.enabled') || config('vibe.passkeys_enabled'))) {
            Passkeys::ignoreRoutes();
        }
    }

    public function boot(): void
    {
        // Load package theme routes automatically
        $this->loadRoutesFrom(__DIR__.'/routes/theme.php');

        // Load package database migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $packageRoot = dirname(__DIR__);

            $this->publishes([
                __DIR__.'/../config/vibe.php' => config_path('vibe.php'),
            ], 'vibe-config');

            $this->publishes(
                AssetPublisher::corePublishMap($packageRoot),
                'vibe-core-assets'
            );

            $this->publishes(
                AssetPublisher::componentPublishMap($packageRoot),
                'vibe-component-assets'
            );

            foreach (AssetPublisher::availableLayouts($packageRoot) as $layoutKey) {
                $this->publishes(
                    AssetPublisher::layoutPublishMap($layoutKey, $packageRoot),
                    "vibe-layout-{$layoutKey}"
                );
            }

            $this->publishes([
                __DIR__.'/../resources/css/vibe' => resource_path('css/vibe'),
                __DIR__.'/../resources/js/vibe' => resource_path('js/vibe'),
                __DIR__.'/../public' => public_path(),
            ], ['vibe-assets', 'laravel-assets']);

            $this->publishes([
                __DIR__.'/../lang' => $this->app->langPath(),
            ], 'vibe-lang');

            $this->publishes([
                __DIR__.'/../.agents/skills/vibeui' => base_path('.agents/skills/vibeui'),
            ], 'vibe-skills');

            $this->publishes([
                __DIR__.'/../stubs/database/migrations' => database_path('migrations'),
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'vibe-migrations');
        }

        // Load translations from package lang folder
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'vibe');

        // Automatically exclude theme cookie from Laravel cookie encryption so no manual app.php configuration is needed
        $prefix = config('vibe.prefix', 'vibe');
        if (class_exists(EncryptCookies::class)) {
            EncryptCookies::except([
                $prefix.'_theme',
            ]);
        }

        // Register Vibe middleware aliases
        if ($this->app->bound('router')) {
            $router = $this->app->make('router');
            $router->aliasMiddleware('confirm', RequirePasswordConfirmation::class);
            $router->aliasMiddleware('idle', VibeIdleTimeout::class);
            $router->aliasMiddleware('password.confirm', RequirePasswordConfirmation::class);
            $router->aliasMiddleware('setlocale', SetLocale::class);
            $router->aliasMiddleware('locale', SetLocale::class);

            $router->pushMiddlewareToGroup('web', SetLocale::class);
            $router->pushMiddlewareToGroup('web', TrackNavigationState::class);
        }

        // Listen to Passkey confirmation event to synchronize Vibe single-page auth session
        if (class_exists(PasskeyVerified::class)) {
            Event::listen(PasskeyVerified::class, function ($event) {
                $session = request()->hasSession() ? request()->session() : (session()->isStarted() ? session() : null);
                if (! $session && app()->bound('session')) {
                    $session = app('session')->driver();
                }

                if ($session) {
                    $session->forget('auth.session_locked');
                    $session->put('auth.last_activity_time', time());
                    $session->put('auth.password_confirmed_at', time());

                    $target = $session->get('auth.target_route') ?: $session->get('url.intended');
                    if ($target) {
                        // Simpan URL path (bukan route name) agar middleware dapat me-match ulang
                        // rute berparameter setelah passkey confirmation.
                        // Jika $target berupa route name, resolve ke URL path-nya.
                        if (! str_contains($target, '/') && Route::has($target)) {
                            try {
                                $resolved = route($target);
                                $confirmedIdentifier = trim(parse_url($resolved, PHP_URL_PATH) ?: $resolved, '/');
                            } catch (\Throwable $e) {
                                $confirmedIdentifier = $target;
                            }
                        } else {
                            $confirmedIdentifier = trim(parse_url($target, PHP_URL_PATH) ?: $target, '/');
                        }
                        $session->put('auth.confirmed_route', $confirmedIdentifier);
                        $session->put('auth.is_single_page_confirm', true);
                    }
                }
            });
        }

        // Register anonymous component path for the 'vibe' namespace.
        // Allows calling <x-vibe::button>, <x-vibe::card>, etc.
        // User published views take precedence, fallback to package views.
        Blade::anonymousComponentPath(resource_path('views/vibe'), 'vibe');
        $packageViews = __DIR__.'/../resources/views/vibe';
        if (is_dir($packageViews)) {
            Blade::anonymousComponentPath($packageViews, 'vibe');
        }

        // Override livewire-tables views with Vibe UI custom theme views
        $vibeDatatableViews = resource_path('views/vibe/datatable');
        if (is_dir($vibeDatatableViews)) {
            View::prependNamespace('livewire-tables', $vibeDatatableViews);
        }
        $packageDatatableViews = __DIR__.'/../resources/views/vibe/datatable';
        if (is_dir($packageDatatableViews)) {
            View::prependNamespace('livewire-tables', $packageDatatableViews);
        }

        // Configure Rappasoft Livewire Tables script attributes for Livewire SPA wire:navigate
        if (class_exists(RappasoftFrontendAssets::class)) {
            app(RappasoftFrontendAssets::class)->useRappasoftTableScriptTagAttributes([
                'data-navigate-once' => 'true',
                'onload' => 'window.VibeInitDataTable ? window.VibeInitDataTable() : null',
            ]);
        }

        // Register custom @vibeAlert and @vibeToast directives
        Blade::directive('vibeAlert', fn (?string $expression) => $this->compileOverlayDispatchDirective('alert', $expression));
        Blade::directive('vibeToast', fn (?string $expression) => $this->compileOverlayDispatchDirective('toast', $expression));

        // Register custom @vibeStyles directive for theme init (Anti-FOUC), fonts preloading, and global configuration in <head>
        Blade::directive('vibeStyles', function () {
            return "<?php
                \$fontsHtml = '';
                if (class_exists(\Illuminate\Support\Facades\Vite::class)) {
                    try {
                        \$fontsHtml = (string) \Illuminate\Support\Facades\Vite::fonts();
                        if (\$fontsHtml !== '') {
                            echo str_replace('<link ', '<link data-navigate-once ', str_replace('<style', '<style data-navigate-once', \$fontsHtml));
                        }
                    } catch (\Throwable \$e) {}
                }
                \$rawPrefix = (string) \Illuminate\Support\Facades\Config::get('vibe.prefix', 'vibe');
                \$prefix = preg_replace('/[^a-zA-Z0-9_-]/', '', \$rawPrefix) ?: 'vibe';
                \$historyConfig = json_encode(\Illuminate\Support\Facades\Config::get('vibe.history'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                \$escapeJsSq = static fn (string \$value): string => str_replace([\"\\\\\", \"'\", \"<\", \">\", \"\\n\", \"\\r\"], [\"\\\\\\\\\", \"\\\\'\", \"\\\\u003C\", \"\\\\u003E\", '', ''], \$value);
                \$rawConfirmUrl = \Illuminate\Support\Facades\Route::has('password.confirm') ? route('password.confirm', [], false) : '/confirm-password';
                \$confirmUrl = \$escapeJsSq(\$rawConfirmUrl);
                \$idleLockUrl = \$escapeJsSq(\Illuminate\Support\Facades\Route::has('password.idle-lock') ? route('password.idle-lock', [], false) : (\$rawConfirmUrl . '/idle-lock'));
                \$keepAliveUrl = \$escapeJsSq(\Illuminate\Support\Facades\Route::has('auth.keep-alive') ? route('auth.keep-alive', [], false) : '/keep-alive');
                
                try {
                    \$vibeThemeService = app(\Teknovate\VibeUi\Services\ThemeService::class);
                    \$globalTheme = \$vibeThemeService->getGlobalTheme();
                    \$storageMode = \$vibeThemeService->getStorageMode();
                    \$canManageTheme = \$vibeThemeService->canManage(\Illuminate\Support\Facades\Auth::user()) ? 'true' : 'false';
                    \$rawPreRenderedCss = (\$storageMode !== 'local_only' && \$globalTheme && !empty(\$globalTheme['css'])) ? (string) \$globalTheme['css'] : '';
                    \$preRenderedCss = \$rawPreRenderedCss !== '' ? (\$vibeThemeService->sanitizeCss(\$rawPreRenderedCss) ?? '') : '';
                } catch (\Throwable \$e) {
                    \$globalTheme = null;
                    \$storageMode = 'hybrid';
                    \$canManageTheme = 'false';
                    \$preRenderedCss = '';
                }
                \$activeGlobalFont = (\$storageMode !== 'local_only' && is_array(\$globalTheme) && is_array(\$globalTheme['tokens'] ?? null))
                    ? (string) (\$globalTheme['tokens']['selectedFontName'] ?? \$globalTheme['tokens']['fontName'] ?? '')
                    : '';
                \$bunnyFontSlugMap = [
                    'figtree' => ['slug' => 'figtree', 'family' => 'Figtree'],
                    'inter' => ['slug' => 'inter', 'family' => 'Inter'],
                    'plus jakarta' => ['slug' => 'plus-jakarta-sans', 'family' => 'Plus Jakarta Sans'],
                    'plus jakarta sans' => ['slug' => 'plus-jakarta-sans', 'family' => 'Plus Jakarta Sans'],
                    'outfit' => ['slug' => 'outfit', 'family' => 'Outfit'],
                ];
                \$normalizedGlobalFontKey = strtolower(trim(\$activeGlobalFont));
                if (isset(\$bunnyFontSlugMap[\$normalizedGlobalFontKey])) {
                    \$fontMeta = \$bunnyFontSlugMap[\$normalizedGlobalFontKey];
                    if (stripos(\$fontsHtml, \$fontMeta['family']) === false) {
                        echo '<link id=\"vibe-bunny-font-' . \$fontMeta['slug'] . '\" rel=\"stylesheet\" href=\"https://fonts.bunny.net/css?family=' . \$fontMeta['slug'] . ':400,500,600,700&display=swap\" data-navigate-once=\"true\" />';
                    }
                }
                \$globalThemeForClient = is_array(\$globalTheme) ? \$globalTheme : null;
                if (is_array(\$globalThemeForClient)) {
                    unset(\$globalThemeForClient['css']);
                }
                \$globalThemeJson = json_encode(\$globalThemeForClient, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

                echo '<meta name=\"color-scheme\" content=\"light dark\">';

                // Pre-rendered Anti-FOUC Theme Shield style tag with server-cached global CSS
                echo '<style id=\"' . \$prefix . '-theme-override\" data-navigate-once=\"true\">' . \$preRenderedCss . '</style>';

                echo '<script data-navigate-once=\"true\">
                    (function() {
                        window.VIBE_PREFIX = \'' . \$prefix . '\';
                        window.VIBE_GLOBAL_THEME = ' . \$globalThemeJson . ';
                        window.VIBE_THEME_STORAGE_MODE = \'' . \$storageMode . '\';
                        window.VIBE_CAN_MANAGE_THEME = ' . \$canManageTheme . ';
                        window.VIBE_HISTORY_CONFIG = ' . \$historyConfig . ';
                        window.VIBE_CONFIRM_URL = \'' . \$confirmUrl . '\';
                        window.VIBE_IDLE_LOCK_URL = \'' . \$idleLockUrl . '\';
                        window.VIBE_KEEP_ALIVE_URL = \'' . \$keepAliveUrl . '\';
                        if (\'scrollRestoration\' in history) {
                            history.scrollRestoration = \'manual\';
                        }
                        try {
                            var k = window.VIBE_PREFIX + \'-theme\';
                            var mode = window.VIBE_THEME_STORAGE_MODE || \'hybrid\';
                            var g = window.VIBE_GLOBAL_THEME;
                            var isLocked = g && g.is_locked;
                            var allowLocalMode = (mode === \'global_only\') || !isLocked;
                            var allowLocalTokens = (mode === \'local_only\') || (mode === \'hybrid\' && !isLocked);
                            var s = null;

                            if (allowLocalMode) {
                                try {
                                    s = localStorage.getItem(k);
                                } catch (e) {}
                            }

                            var d = false;
                            var metaScheme = \'light dark\';
                            var parsed = null;
                            if (s) {
                                if (s === \'dark\') { d = true; metaScheme = \'dark\'; }
                                else if (s === \'system\') { d = window.matchMedia(\'(prefers-color-scheme: dark)\').matches; metaScheme = \'light dark\'; }
                                else if (s === \'light\') { d = false; metaScheme = \'light\'; }
                                else {
                                    try {
                                        parsed = JSON.parse(s);
                                        if (parsed.mode === \'dark\') { d = true; metaScheme = \'dark\'; }
                                        else if (parsed.mode === \'light\') { d = false; metaScheme = \'light\'; }
                                        else { d = window.matchMedia(\'(prefers-color-scheme: dark)\').matches; metaScheme = \'light dark\'; }
                                    } catch (e) {}
                                }
                            } else if (mode !== \'local_only\' && g && g.tokens && g.tokens.mode) {
                                if (g.tokens.mode === \'dark\') { d = true; metaScheme = \'dark\'; }
                                else if (g.tokens.mode === \'light\') { d = false; metaScheme = \'light\'; }
                                else { d = window.matchMedia(\'(prefers-color-scheme: dark)\').matches; metaScheme = \'light dark\'; }
                            } else {
                                d = window.matchMedia(\'(prefers-color-scheme: dark)\').matches;
                            }

                            var csMeta = document.querySelector(\'meta[name=\"color-scheme\"]\');
                            if (csMeta) csMeta.content = metaScheme;

                            if (d) {
                                document.documentElement.classList.add(\'dark\');
                                try {
                                    document.cookie = window.VIBE_PREFIX + \'_theme=dark; path=/; max-age=31536000; SameSite=Lax\';
                                } catch (e) {}
                            } else {
                                document.documentElement.classList.remove(\'dark\');
                                try {
                                    document.cookie = window.VIBE_PREFIX + \'_theme=light; path=/; max-age=31536000; SameSite=Lax\';
                                } catch (e) {}
                            }

                            // Anti-FOUC Theme CSS Override:
                            var activeCss = null;
                            if (allowLocalTokens && parsed && parsed.css) {
                                activeCss = parsed.css;
                            } else if (mode !== \'local_only\' && g && g.css) {
                                activeCss = g.css;
                            } else if (allowLocalTokens && parsed && (parsed.preset || parsed.customHex)) {
                                var presets = {
                                    zinc: { light: \'#0a0b0a\', lightFg: \'#f9fafa\', dark: \'#f9fafa\', darkFg: \'#0a0b0a\' },
                                    indigo: { light: \'#4f46e5\', lightFg: \'#ffffff\', dark: \'#818cf8\', darkFg: \'#0a0b0a\' },
                                    violet: { light: \'#7c3aed\', lightFg: \'#ffffff\', dark: \'#a78bfa\', darkFg: \'#0a0b0a\' },
                                    blue: { light: \'#2563eb\', lightFg: \'#ffffff\', dark: \'#38bdf8\', darkFg: \'#0a0b0a\' },
                                    emerald: { light: \'#059669\', lightFg: \'#ffffff\', dark: \'#34d399\', darkFg: \'#0a0b0a\' },
                                    rose: { light: \'#e11d48\', lightFg: \'#ffffff\', dark: \'#fb7185\', darkFg: \'#0a0b0a\' },
                                    amber: { light: \'#d97706\', lightFg: \'#ffffff\', dark: \'#fbbf24\', darkFg: \'#0a0b0a\' },
                                    cyan: { light: \'#0891b2\', lightFg: \'#ffffff\', dark: \'#22d3ee\', darkFg: \'#0a0b0a\' }
                                };
                                var vibePickFg = function(hex) {
                                    var c = (hex || \'\').replace(\'#\', \'\');
                                    if (c.length === 3) c = c[0]+c[0]+c[1]+c[1]+c[2]+c[2];
                                    if (c.length !== 6) return \'#ffffff\';
                                    var lin = function(v) { var s = v / 255; return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4); };
                                    var lum = 0.2126 * lin(parseInt(c.substr(0,2),16)) + 0.7152 * lin(parseInt(c.substr(2,2),16)) + 0.0722 * lin(parseInt(c.substr(4,2),16));
                                    return lum > 0.17913 ? \'#09090b\' : \'#ffffff\';
                                };
                                var lightP = parsed.customHex || (presets[parsed.preset] || presets.zinc).light;
                                var darkP = parsed.customHex || (presets[parsed.preset] || presets.zinc).dark;
                                var lightFg = (parsed.primaryFgModeLight === \'custom\' && parsed.primaryCustomFgLight)
                                    ? parsed.primaryCustomFgLight
                                    : (parsed.customHex ? vibePickFg(lightP) : (presets[parsed.preset] || presets.zinc).lightFg);
                                var darkFg = (parsed.primaryFgModeDark === \'custom\' && parsed.primaryCustomFgDark)
                                    ? parsed.primaryCustomFgDark
                                    : (parsed.customHex ? vibePickFg(darkP) : (presets[parsed.preset] || presets.zinc).darkFg);
                                var col = { light: lightP, lightFg: lightFg, dark: darkP, darkFg: darkFg };
                                var rad = parsed.radius || \'0.5rem\';
                                var font = parsed.fontValue || \"\'Figtree\', ui-sans-serif, system-ui, sans-serif\";
                                var lightFgExtra = \'\';
                                var darkFgExtra = \'\';
                                if (parsed.selectedSurfaceLight === \'custom\' || parsed.selectedSurface === \'custom\') {
                                    if (parsed.surfaceCustomBgLight) lightFgExtra += \'--background:\'+parsed.surfaceCustomBgLight+\' !important;--color-background:\'+parsed.surfaceCustomBgLight+\' !important;\';
                                    if (parsed.surfaceCustomFgLight) lightFgExtra += \'--foreground:\'+parsed.surfaceCustomFgLight+\' !important;--color-foreground:\'+parsed.surfaceCustomFgLight+\' !important;\';
                                    if (parsed.surfaceCustomCardLight) lightFgExtra += \'--card:\'+parsed.surfaceCustomCardLight+\' !important;--color-card:\'+parsed.surfaceCustomCardLight+\' !important;\';
                                    if (parsed.surfaceCustomCardFgLight) lightFgExtra += \'--card-foreground:\'+parsed.surfaceCustomCardFgLight+\' !important;--color-card-foreground:\'+parsed.surfaceCustomCardFgLight+\' !important;\';
                                    if (parsed.surfaceCustomMutedFgLight) lightFgExtra += \'--muted-foreground:\'+parsed.surfaceCustomMutedFgLight+\' !important;--color-muted-foreground:\'+parsed.surfaceCustomMutedFgLight+\' !important;\';
                                }
                                if (parsed.selectedSurfaceDark === \'custom\' || parsed.selectedSurface === \'custom\') {
                                    if (parsed.surfaceCustomBgDark) darkFgExtra += \'--background:\'+parsed.surfaceCustomBgDark+\' !important;--color-background:\'+parsed.surfaceCustomBgDark+\' !important;\';
                                    if (parsed.surfaceCustomFgDark) darkFgExtra += \'--foreground:\'+parsed.surfaceCustomFgDark+\' !important;--color-foreground:\'+parsed.surfaceCustomFgDark+\' !important;\';
                                    if (parsed.surfaceCustomCardDark) darkFgExtra += \'--card:\'+parsed.surfaceCustomCardDark+\' !important;--color-card:\'+parsed.surfaceCustomCardDark+\' !important;\';
                                    if (parsed.surfaceCustomCardFgDark) darkFgExtra += \'--card-foreground:\'+parsed.surfaceCustomCardFgDark+\' !important;--color-card-foreground:\'+parsed.surfaceCustomCardFgDark+\' !important;\';
                                    if (parsed.surfaceCustomMutedFgDark) darkFgExtra += \'--muted-foreground:\'+parsed.surfaceCustomMutedFgDark+\' !important;--color-muted-foreground:\'+parsed.surfaceCustomMutedFgDark+\' !important;\';
                                }
                                var radRules = rad === \'0rem\' ? 
                                    \'--radius:0rem !important;--radius-xs:0rem !important;--radius-sm:0rem !important;--radius-md:0rem !important;--radius-lg:0rem !important;--radius-xl:0rem !important;--radius-2xl:0rem !important;--radius-3xl:0rem !important;--radius-4xl:0rem !important;--radius-5xl:0rem !important;\' :
                                    \'--radius:\'+rad+\' !important;--radius-xs:calc(\'+rad+\'*0.3) !important;--radius-sm:calc(\'+rad+\'*0.5) !important;--radius-md:calc(\'+rad+\'*0.75) !important;--radius-lg:\'+rad+\' !important;--radius-xl:calc(\'+rad+\'*1.25) !important;--radius-2xl:calc(\'+rad+\'*1.5) !important;--radius-3xl:calc(\'+rad+\'*2) !important;--radius-4xl:calc(\'+rad+\'*2.5) !important;--radius-5xl:calc(\'+rad+\'*3) !important;\';
                                var layoutRadCss = rad === \'0rem\' ?
                                    \'html .layout-sidebar,html body:has(.layout-sidebar){--vibe-layout-radius:0rem !important;--vibe-nav-item-radius:0rem !important;}html .layout-sidebar-classic,html body:has(.layout-sidebar-classic){--vibe-layout-radius:0rem !important;}html .layout-topbar,html body:has(.layout-topbar){--vibe-layout-radius:0rem !important;}\' :
                                    \'html .layout-sidebar,html body:has(.layout-sidebar){--vibe-layout-radius:min(2rem,calc(\'+rad+\'*3)) !important;--vibe-nav-item-radius:min(1rem,calc(\'+rad+\'*1.5)) !important;}html .layout-sidebar-classic,html body:has(.layout-sidebar-classic){--vibe-layout-radius:calc(\'+rad+\'*0.75) !important;}html .layout-topbar,html body:has(.layout-topbar){--vibe-layout-radius:min(1.25rem,calc(\'+rad+\'*1.5)) !important;}\';
                                activeCss = \':root:root,html:root:root,html.light:root,html:not(#__vibe_shield__):root{--primary:\'+col.light+\' !important;--primary-foreground:\'+col.lightFg+\' !important;--color-primary-foreground:\'+col.lightFg+\' !important;--ring:\'+col.light+\' !important;--font-sans:\'+font+\' !important;font-family:\'+font+\' !important;\'+lightFgExtra+radRules+\'}html.dark:root:root,html.dark:not(#__vibe_shield__):root{--primary:\'+col.dark+\' !important;--primary-foreground:\'+col.darkFg+\' !important;--color-primary-foreground:\'+col.darkFg+\' !important;--ring:\'+col.dark+\' !important;--font-sans:\'+font+\' !important;font-family:\'+font+\' !important;\'+darkFgExtra+radRules+\'}body{font-family:\'+font+\' !important;}\'+layoutRadCss;
                            }

                            if (activeCss) {
                                var styleEl = document.getElementById(window.VIBE_PREFIX + \'-theme-override\');
                                if (styleEl && styleEl.textContent !== activeCss) {
                                    styleEl.textContent = activeCss;
                                }
                            }

                            // Prevent Alpine / Livewire wire:navigate from stripping the \'dark\' class during HTML attribute replacement
                            var origRemoveAttr = Element.prototype.removeAttribute;
                            Element.prototype.removeAttribute = function(attr) {
                                if (this === document.documentElement && attr === \'class\') {
                                    if (document.documentElement.classList.contains(\'dark\')) {
                                        this.className = \'dark\';
                                        return;
                                    }
                                }
                                return origRemoveAttr.apply(this, arguments);
                            };
                        } catch (e) {}

                        // Scroll Anti-FOUC (Instant Micro-Shielding):
                        try {
                            var p = window.VIBE_PREFIX;
                            var mainKey = p + \'-scroll-\' + window.location.pathname;
                            var sideKey = p + \'-scroll-sidebar-menu-body\';
                            var ms = parseInt(sessionStorage.getItem(mainKey) || \'0\', 10);
                            var ss = parseInt(sessionStorage.getItem(sideKey) || \'0\', 10);

                            if (ms > 0) document.documentElement.classList.add(\'vibe-restoring-main\');
                            if (ss > 0) document.documentElement.classList.add(\'vibe-restoring-side\');

                            var unshieldMain = function() {
                                document.documentElement.classList.remove(\'vibe-restoring-main\');
                            };
                            var unshieldSide = function() {
                                document.documentElement.classList.remove(\'vibe-restoring-side\');
                            };

                            var scrollSel = (typeof CSS !== \'undefined\' && CSS.escape) ? CSS.escape(\'vibe:scroll\') : null;
                            var enforceScroll = function() {
                                if (ms > 0) {
                                    var main = document.getElementById(\'docs-main-scroll\') || document.querySelector(\'.scroll-main\' + (scrollSel ? \', [\' + scrollSel + \'=\"main\"]\' : \'\'));
                                    if (main) {
                                        main.scrollTop = ms;
                                        if (main.scrollTop >= ms - 15) {
                                            unshieldMain();
                                        }
                                    }
                                }
                                if (ss > 0) {
                                    var side = document.getElementById(\'sidebar-menu-body\') || document.querySelector(\'.scroll-sidebar\' + (scrollSel ? \', [\' + scrollSel + \'=\"sidebar\"]\' : \'\'));
                                    if (side) {
                                        side.scrollTop = ss;
                                        if (side.scrollTop >= ss - 15) {
                                            unshieldSide();
                                        }
                                    }
                                }
                                var others = document.querySelectorAll(\'.vibe-scroll\' + (scrollSel ? \', [\' + scrollSel + \']\' : \'\'));
                                for (var i = 0; i < others.length; i++) {
                                    var id = others[i].getAttribute(\'vibe:scroll\');
                                    if (id) {
                                        var val = parseInt(sessionStorage.getItem(p + \'-scroll-\' + id) || \'0\', 10);
                                        if (val > 0 && others[i].scrollTop < val) others[i].scrollTop = val;
                                    }
                                }
                            };

                            if (\'MutationObserver\' in window) {
                                var obs = new MutationObserver(enforceScroll);
                                obs.observe(document.documentElement, { childList: true, subtree: true });
                                
                                var cleanup = function() {
                                    enforceScroll();
                                    obs.disconnect();
                                    unshieldMain();
                                    unshieldSide();

                                    // Remove anti-FOUC transition blocker
                                    var style = document.getElementById(\'vibe-anti-fouc-transitions\');
                                    if (style) style.remove();
                                };

                                document.addEventListener(\'DOMContentLoaded\', cleanup);
                                document.addEventListener(\'livewire:navigated\', cleanup);

                                // Fast safety timeout: never keep shielded for more than 80ms
                                setTimeout(cleanup, 80);
                            }
                        } catch (e) {}
                    })();
                </script>
                <style id=\"vibe-anti-fouc-transitions\">
                    *, *::before, *::after {
                        transition: none !important;
                    }
                </style>';
            ?>";
        });

        // Register the <vibe:> tag parser BEFORE Blaze hooks in.
        // Using direct prepareStringsForCompilationUsing (no booted wrapper)
        // ensures our callback is index-0 in the precompiler queue.
        // When Blaze later registers via booted(), it appends at index-1 and
        // thus runs AFTER our vibe: → x-vibe:: conversion.
        app('blade.compiler')->prepareStringsForCompilationUsing([$this, 'parseVibeTags']);

        // Register 'vibe:' as a native Blaze prefix via Reflection.
        // This makes Blaze's Tokenizer understand <vibe:*> tags the same way
        // it natively understands <flux:*> tags — critical for @blaze(fold: true)
        // to work correctly when vibe components call other vibe components.
        $this->registerVibeAsBlazePrefixAfterBoot();

        // Register TailwindMerge directives and ComponentAttributeBag macros
        $this->registerTailwindMerge();

        if ($this->app->runningInConsole()) {
            /** @var Dispatcher $events */
            $events = $this->app->make(Dispatcher::class);
            $events->listen(CommandStarting::class, function (CommandStarting $event): void {
                if (($event->command === 'vibe' || str_starts_with((string) $event->command, 'vibe:')) && $event->command !== 'vibe:mcp') {
                    $this->app->bind(OutputStyle::class, OutputStyle::class);
                    $event->output->setDecorated(true);
                }
            });

            $commands = [
                AssetsCommand::class,
                AuthCommand::class,
                LayoutCommand::class,
                ComponentCommand::class,
                VibeCommand::class,
                CleanCommand::class,
                PageCommand::class,
                CrudCommand::class,
                InstallCommand::class,
                TableMakeCommand::class,
                McpCommand::class,
                McpInstallCommand::class,
            ];

            if (is_dir(base_path('packages'))) {
                $commands[] = SyncCommand::class;
                $commands[] = ReleaseCommand::class;
            }

            $this->commands($commands);
        }
    }

    /**
     * Inject 'vibe:' as a native prefix in Livewire Blaze's Tokenizer.
     *
     * Flux UI works with @blaze(fold: true) because 'flux:' is hardcoded in
     * Blaze's Tokenizer::$prefixes. We mirror that behaviour for 'vibe:' using
     * Reflection so Blaze can parse and fold <vibe:*> components natively,
     * without removing @blaze(fold: true) from any view.
     */
    protected function registerVibeAsBlazePrefixAfterBoot(): void
    {
        $this->app->booted(function () {
            $this->injectVibePrefixIntoBlaze();
        });
    }

    /**
     * Use Reflection to add 'vibe:' to Blaze's Tokenizer $prefixes array.
     */
    protected function injectVibePrefixIntoBlaze(): void
    {
        // Silently skip if Blaze is not installed
        if (! class_exists(BlazeManager::class)) {
            return;
        }

        try {
            /** @var BlazeManager $manager */
            $manager = app(BlazeManager::class);

            // BlazeManager creates the parser as: new Parser(new Tokenizer, ...)
            // We access the parser's tokenizer via Reflection.
            $managerReflection = new \ReflectionClass($manager);

            if (! $managerReflection->hasProperty('parser')) {
                return;
            }

            $parserProp = $managerReflection->getProperty('parser');
            $parserProp->setAccessible(true);
            $parser = $parserProp->getValue($manager);

            if (! $parser) {
                return;
            }

            $parserReflection = new \ReflectionClass($parser);

            if (! $parserReflection->hasProperty('tokenizer')) {
                return;
            }

            $tokenizerProp = $parserReflection->getProperty('tokenizer');
            $tokenizerProp->setAccessible(true);
            $tokenizer = $tokenizerProp->getValue($parser);

            if (! $tokenizer) {
                return;
            }

            // Inject 'vibe:' just like 'flux:' is defined natively in Blaze.
            $tokenizerReflection = new \ReflectionClass($tokenizer);

            if (! $tokenizerReflection->hasProperty('prefixes')) {
                return;
            }

            $prefixesProp = $tokenizerReflection->getProperty('prefixes');
            $prefixesProp->setAccessible(true);
            $prefixes = $prefixesProp->getValue($tokenizer);

            // Only add if not already registered
            if (is_array($prefixes) && ! isset($prefixes['vibe:'])) {
                $prefixes = array_merge(
                    ['vibe:' => ['namespace' => 'vibe::', 'slot' => 'x-slot']],
                    $prefixes
                );
                $prefixesProp->setValue($tokenizer, $prefixes);
            }
        } catch (\Throwable $e) {
            // Fail silently in production — fallback parser handles tag conversion.
            if (config('app.debug')) {
                logger()->debug('[VibeUI] Failed to inject Blaze prefix: '.$e->getMessage());
            }
        }
    }

    /**
     * Parse <vibe:*> tags into standard Laravel <x-vibe::*> tags.
     *
     * This fallback precompiler handles non-@blaze templates (or templates
     * where Blaze is not installed). Blaze-folded templates are handled
     * natively via the injected 'vibe:' prefix in Blaze's Tokenizer.
     *
     * Example conversions:
     *   <vibe:card>    → <x-vibe::card>
     *   </vibe:button> → </x-vibe::button>
     */
    public function parseVibeTags(string $string): string
    {
        // 1. Fast-path: Skip immediately if template does not contain any <vibe: tags
        if (! str_contains($string, '<vibe:')) {
            return $string;
        }

        // 2. Shield <vibe:* and <x-* tags inside <vibe:preview.code>...</vibe:preview.code> blocks
        // so Blade and Blaze do not compile them into rendered components, while allowing
        // dynamic Blade expressions (like {{ __('...') }}) to evaluate for multilingual docs.
        if (str_contains($string, '<vibe:preview.code')) {
            $string = preg_replace_callback('/(<vibe:preview\.code(?:"[^"]*"|\'[^\']*\'|[^\'">])*(?<!\/)>)(.*?)(<\/vibe:preview\.code>)/s', function ($m) {
                $inner = preg_replace('/<(\/?)(vibe:|x-)/', '<$1\\\\$2', $m[2]);

                return $m[1].$inner.$m[3];
            }, $string);
        }

        // 3. Fast-path: If template has no @verbatim, convert directly without array allocation & preg_split
        if (! str_contains($string, '@verbatim')) {
            $string = preg_replace('/<vibe:([a-zA-Z0-9\-\.]+)/', '<x-vibe::$1', $string);

            return preg_replace('/<\/vibe:([a-zA-Z0-9\-\.]+)/', '</x-vibe::$1', $string);
        }

        // 4. Protect @verbatim ... @endverbatim blocks from tag conversion
        $parts = preg_split('/(?<!@)(@verbatim.*?@endverbatim)/s', $string, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as &$part) {
            if (str_starts_with($part, '@verbatim')) {
                continue;
            }

            // Convert opening <vibe:component> tags
            $part = preg_replace('/<vibe:([a-zA-Z0-9\-\.]+)/', '<x-vibe::$1', $part);

            // Convert closing </vibe:component> tags
            $part = preg_replace('/<\/vibe:([a-zA-Z0-9\-\.]+)/', '</x-vibe::$1', $part);
        }

        return implode('', $parts);
    }

    /**
     * Compile @vibeAlert and @vibeToast overlay dispatch directives into a single script block.
     */
    protected function compileOverlayDispatchDirective(string $defaultEvent, ?string $expression): string
    {
        return "<?php
            \$args = [{$expression}];
            \$eventName = count(\$args) > 1 ? \$args[0] : '{$defaultEvent}';
            \$payload = count(\$args) > 1 ? \$args[1] : \$args[0];
            \$encodedEvent = json_encode((string) \$eventName, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            \$encodedPayload = json_encode(\$payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
            echo '<script>
                (function() {
                    var fired = false;
                    var trigger = function() {
                        if (fired) return;
                        fired = true;
                        window.dispatchEvent(new CustomEvent(' . \$encodedEvent . ', { detail: ' . \$encodedPayload . ' }));
                    };
                    if (document.readyState === \"loading\") {
                        document.addEventListener(\"alpine:initialized\", function() {
                            setTimeout(trigger, 10);
                        });
                        window.addEventListener(\"DOMContentLoaded\", function() {
                            setTimeout(trigger, 50);
                        });
                    } else {
                        setTimeout(trigger, 50);
                    }
                })();
            </script>';
        ?>";
    }

    /**
     * Register TailwindMerge Blade directives and ComponentAttributeBag macros.
     */
    protected function registerTailwindMerge(): void
    {
        // 1. Blade directive: @twMerge(...)
        $this->app->afterResolving('blade.compiler', function (BladeCompiler $bladeCompiler): void {
            $name = config('tailwind-merge.blade_directive', 'twMerge');

            if ($name !== null && ! array_key_exists($name, $bladeCompiler->getCustomDirectives())) {
                $bladeCompiler->directive($name, fn (?string $expression): string => "<?php echo twMerge({$expression}); ?>");
            }
        });

        // 2. ComponentAttributeBag macro: twMerge
        if (! ComponentAttributeBag::hasMacro('twMerge')) {
            ComponentAttributeBag::macro('twMerge', function (...$args): ComponentAttributeBag {
                /** @var ComponentAttributeBag $this */
                $userClass = $this->get('class', '');
                if (($userClass === '' || $userClass === null) && count($args) === 1 && is_string($args[0])) {
                    $this->offsetSet('class', trim(preg_replace('/\s+/', ' ', $args[0]) ?? $args[0]));

                    return $this;
                }

                $this->offsetSet('class', resolve(TailwindMergeContract::class)->merge($args, $userClass));

                return $this;
            });
        }

        // 3. ComponentAttributeBag macro: twMergeFor
        if (! ComponentAttributeBag::hasMacro('twMergeFor')) {
            ComponentAttributeBag::macro('twMergeFor', function (string $for, ...$args): ComponentAttributeBag {
                /** @var ComponentAttributeBag $this */
                $attribute = 'class'.($for !== '' ? ':'.$for : '');
                $classes = $this->get($attribute, '');
                if (($classes === '' || $classes === null) && count($args) === 1 && is_string($args[0])) {
                    $this->offsetSet('class', trim(preg_replace('/\s+/', ' ', $args[0]) ?? $args[0]));

                    return $this->only('class');
                }

                $instance = resolve(TailwindMergeContract::class);
                $this->offsetSet('class', $instance->merge($args, $classes));

                return $this->only('class');
            });
        }

        // 4. ComponentAttributeBag macro: withoutTwMergeClasses
        if (! ComponentAttributeBag::hasMacro('withoutTwMergeClasses')) {
            ComponentAttributeBag::macro('withoutTwMergeClasses', function (): ComponentAttributeBag {
                /** @var ComponentAttributeBag $this */
                return $this->whereDoesntStartWith('class:');
            });
        }
    }
}
