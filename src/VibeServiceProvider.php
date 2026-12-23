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
use Teknovate\VibeUi\Support\BoundedArrayCache;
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

                $explicitStore = config('tailwind-merge.cache', config('vibe.tailwind_merge_cache'));

                if (is_string($explicitStore) && $explicitStore !== '' && $app->bound('cache')) {
                    try {
                        $factory->withCache($app->make('cache')->store($explicitStore));
                    } catch (\Throwable $e) {
                        $factory->withCache(new BoundedArrayCache(4096));
                    }
                } else {
                    $factory->withCache(new BoundedArrayCache(4096));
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

        // Register custom @vibeStyles directive for external fonts/theme CSS, config payload, and sync anti-FOUC JS in <head>
        Blade::directive('vibeStyles', static fn () => '<?php echo \Teknovate\VibeUi\Vibe::renderHeadAssets(); ?>');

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
            $string = $this->normalizeJsDirectivesInVibeAttributes($string);
            $string = preg_replace('/<vibe:([a-zA-Z0-9\-\.]+)/', '<x-vibe::$1', $string);

            return preg_replace('/<\/vibe:([a-zA-Z0-9\-\.]+)/', '</x-vibe::$1', $string);
        }

        // 4. Protect @verbatim ... @endverbatim blocks from tag conversion
        $parts = preg_split('/(?<!@)(@verbatim.*?@endverbatim)/s', $string, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as &$part) {
            if (str_starts_with($part, '@verbatim')) {
                continue;
            }

            $part = $this->normalizeJsDirectivesInVibeAttributes($part);

            // Convert opening <vibe:component> tags
            $part = preg_replace('/<vibe:([a-zA-Z0-9\-\.]+)/', '<x-vibe::$1', $part);

            // Convert closing </vibe:component> tags
            $part = preg_replace('/<\/vibe:([a-zA-Z0-9\-\.]+)/', '</x-vibe::$1', $part);
        }

        return implode('', $parts);
    }

    /**
     * Normalize @js(...) directives inside HTML attributes of <vibe:*> tags into {{ \Illuminate\Support\Js::from(...) }}
     * so @blaze(fold: true) and @blaze components compile dynamic JS payloads reliably even when other props prevent folding.
     */
    protected function normalizeJsDirectivesInVibeAttributes(string $chunk): string
    {
        if (! str_contains($chunk, '@js(') || ! str_contains($chunk, '<vibe:')) {
            return $chunk;
        }

        return (string) preg_replace_callback(
            '/<vibe:(?!preview\.code\b)([a-zA-Z0-9\-\.]+)(\s+(?:"[^"]*"|\'[^\']*\'|[^>])*)(\/?>)/s',
            function (array $matches): string {
                $attrStr = $matches[2];
                if (! str_contains($attrStr, '@js(')) {
                    return $matches[0];
                }

                $normalized = (string) preg_replace_callback(
                    '/([a-zA-Z0-9_:.\-]+\s*=\s*)("([^"]*)"|\'([^\']*)\')/s',
                    function (array $attrMatch): string {
                        $quote = $attrMatch[2][0];
                        $inner = $quote === '"' ? ($attrMatch[3] ?? '') : ($attrMatch[4] ?? '');
                        if (! str_contains($inner, '@js(')) {
                            return $attrMatch[0];
                        }

                        $replaced = $this->replaceBalancedJsDirectives($inner);

                        return $attrMatch[1].$quote.$replaced.$quote;
                    },
                    $attrStr
                );

                return '<vibe:'.$matches[1].$normalized.$matches[3];
            },
            $chunk
        );
    }

    /**
     * Replace unescaped @js(expr) occurrences with {{ \Illuminate\Support\Js::from(expr) }} using balanced-paren scanning.
     */
    protected function replaceBalancedJsDirectives(string $input): string
    {
        $len = strlen($input);
        $offset = 0;
        $out = '';

        while (($pos = strpos($input, '@js(', $offset)) !== false) {
            if ($pos > 0 && $input[$pos - 1] === '@') {
                $out .= substr($input, $offset, $pos - $offset + 4);
                $offset = $pos + 4;
                continue;
            }

            $out .= substr($input, $offset, $pos - $offset);
            $i = $pos + 4;
            $depth = 1;
            $inSingle = false;
            $inDouble = false;

            while ($i < $len && $depth > 0) {
                $ch = $input[$i];
                if ($inSingle) {
                    if ($ch === '\\' && $i + 1 < $len) {
                        $i += 2;
                        continue;
                    }
                    if ($ch === "'") {
                        $inSingle = false;
                    }
                } elseif ($inDouble) {
                    if ($ch === '\\' && $i + 1 < $len) {
                        $i += 2;
                        continue;
                    }
                    if ($ch === '"') {
                        $inDouble = false;
                    }
                } else {
                    if ($ch === "'") {
                        $inSingle = true;
                    } elseif ($ch === '"') {
                        $inDouble = true;
                    } elseif ($ch === '(') {
                        $depth++;
                    } elseif ($ch === ')') {
                        $depth--;
                    }
                }
                $i++;
            }

            if ($depth === 0) {
                $expr = substr($input, $pos + 4, $i - ($pos + 5));
                $out .= '{{ \\Illuminate\\Support\\Js::from('.trim($expr).') }}';
                $offset = $i;
            } else {
                $out .= '@js(';
                $offset = $pos + 4;
            }
        }

        return $out.substr($input, $offset);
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
