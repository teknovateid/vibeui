<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Console\Tester\CommandTester;
use Teknovate\VibeUi\Commands\AssetsCommand;
use Teknovate\VibeUi\Commands\AuthCommand;
use Teknovate\VibeUi\Commands\CleanCommand;
use Teknovate\VibeUi\Commands\InstallCommand;
use Teknovate\VibeUi\Support\AssetPublisher;
use Teknovate\VibeUi\VibeServiceProvider;

function makeTempViteConfig(string $sandbox): string
{
    $vitePath = "{$sandbox}/vite.config.js";
    File::put($vitePath, <<<'JS'
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
JS);

    return $vitePath;
}

test('service provider registers granular core, component, and per-layout publish tags', function () {
    $corePaths = array_values(ServiceProvider::pathsToPublish(VibeServiceProvider::class, 'vibe-core-assets'));
    $componentPaths = array_values(ServiceProvider::pathsToPublish(VibeServiceProvider::class, 'vibe-component-assets'));
    $allAssetPaths = array_values(ServiceProvider::pathsToPublish(VibeServiceProvider::class, 'vibe-assets'));

    expect($corePaths)
        ->toContain(resource_path('css/vibe/vibe.css'))
        ->toContain(resource_path('js/vibe/core.js'))
        ->toContain(resource_path('js/vibe/layouts/core.js'))
        ->toContain(public_path('vibe'))
        ->not->toContain(resource_path('css/vibe/layouts/sidebar.css'))
        ->not->toContain(resource_path('css/vibe/chart.css'));

    expect($componentPaths)
        ->toContain(resource_path('css/vibe/chart.css'))
        ->toContain(resource_path('js/vibe/modal.js'))
        ->not->toContain(resource_path('css/vibe/vibe.css'))
        ->not->toContain(resource_path('css/vibe/layouts/topbar.css'));

    foreach (AssetPublisher::BUILTIN_LAYOUTS as $layout) {
        $paths = array_values(ServiceProvider::pathsToPublish(VibeServiceProvider::class, "vibe-layout-{$layout}"));
        expect($paths)
            ->toContain(resource_path('js/vibe/layouts/core.js'))
            ->toContain(resource_path("css/vibe/layouts/{$layout}.css"))
            ->toContain(resource_path("js/vibe/layouts/{$layout}.js"));

        foreach (AssetPublisher::BUILTIN_LAYOUTS as $other) {
            if ($other === $layout) {
                continue;
            }
            expect($paths)
                ->not->toContain(resource_path("css/vibe/layouts/{$other}.css"))
                ->not->toContain(resource_path("js/vibe/layouts/{$other}.js"));
        }
    }

    expect($allAssetPaths)
        ->toContain(resource_path('css/vibe'))
        ->toContain(resource_path('js/vibe'))
        ->toContain(public_path());
});

test('vibe:assets publishes core, component, single layout, or detected used layouts selectively in sandbox', function () {
    $sandbox = sys_get_temp_dir().'/vibe_assets_cmd_'.uniqid();
    File::ensureDirectoryExists($sandbox);

    try {
        $makeAssetsCommand = function () use ($sandbox) {
            $command = new class($sandbox) extends AssetsCommand
            {
                public function __construct(protected string $root)
                {
                    parent::__construct();
                }

                protected function targetBasePath(): ?string
                {
                    return $this->root;
                }
            };
            $command->setLaravel(app());

            return $command;
        };

        makeTempViteConfig($sandbox);

        // 1. Publish ONLY topbar layout assets
        $testerLayout = new CommandTester($makeAssetsCommand());
        $testerLayout->execute(['--layout' => ['topbar']]);
        expect($testerLayout->getStatusCode())->toBe(0);

        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/core.js"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/topbar.css"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/topbar.js"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/sidebar.css"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/sidebar-classic.css"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/auth-card.css"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/css/vibe/vibe.css"))->toBeFalse();

        // 2. Publish ONLY chart component assets
        $testerComp = new CommandTester($makeAssetsCommand());
        $testerComp->execute(['--component' => ['chart'], '--skip-vite' => true]);
        expect($testerComp->getStatusCode())->toBe(0);
        expect(File::exists("{$sandbox}/resources/css/vibe/chart.css"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/js/vibe/chart.js"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/editor.css"))->toBeFalse();

        // 3. Detect used layouts when views only use sidebar-classic and prune unused topbar from Vite
        File::ensureDirectoryExists("{$sandbox}/resources/views/components/admin/layouts");
        File::put(
            "{$sandbox}/resources/views/components/admin/layouts/sidebar-classic.blade.php",
            "@vite(['resources/css/vibe/layouts/sidebar-classic.css', 'resources/js/vibe/layouts/sidebar-classic.js'])"
        );

        $testerUsed = new CommandTester($makeAssetsCommand());
        $testerUsed->execute(['--used' => true]);
        expect($testerUsed->getStatusCode())->toBe(0);

        expect(File::exists("{$sandbox}/resources/css/vibe/vibe.css"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/sidebar-classic.css"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/sidebar-classic.js"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/sidebar.css"))->toBeFalse();

        $viteContent = File::get("{$sandbox}/vite.config.js");
        expect($viteContent)
            ->toContain('resources/css/vibe/layouts/sidebar-classic.css')
            ->toContain('resources/js/vibe/layouts/sidebar-classic.js')
            ->not->toContain('resources/css/vibe/layouts/topbar.css')
            ->not->toContain('resources/js/vibe/layouts/topbar.js');
    } finally {
        File::deleteDirectory($sandbox);
    }
});

test('install command avoids registering unused layout assets until a layout is used or published', function () {
    $sandbox = sys_get_temp_dir().'/vibe_install_selective_'.uniqid();
    File::ensureDirectoryExists($sandbox);

    try {
        $vitePath = makeTempViteConfig($sandbox);
        $install = new InstallCommand;

        $assetsEmpty = $install->getVibeAssets($sandbox);
        foreach (AssetPublisher::BUILTIN_LAYOUTS as $layout) {
            expect($assetsEmpty)
                ->not->toContain("resources/css/vibe/layouts/{$layout}.css")
                ->not->toContain("resources/js/vibe/layouts/{$layout}.js");
        }

        (new AssetPublisher(targetBasePath: $sandbox))->publishLayout('sidebar');
        $install->registerViteAssets($vitePath, $sandbox);

        $viteContent = File::get($vitePath);
        expect($viteContent)
            ->toContain('resources/css/vibe/layouts/sidebar.css')
            ->toContain('resources/js/vibe/layouts/sidebar.js')
            ->not->toContain('resources/css/vibe/layouts/sidebar-classic.css')
            ->not->toContain('resources/css/vibe/layouts/topbar.css')
            ->not->toContain('resources/css/vibe/layouts/auth-card.css');
    } finally {
        File::deleteDirectory($sandbox);
    }
});

test('vibe:auth publishes only selected auth layout assets unless --all-layouts is passed', function () {
    $sandbox = sys_get_temp_dir().'/vibe_auth_selective_'.uniqid();
    File::ensureDirectoryExists($sandbox);

    try {
        $makeAuthCommand = function () use ($sandbox) {
            $command = new class($sandbox) extends AuthCommand
            {
                public function __construct(protected string $root)
                {
                    parent::__construct();
                }

                protected function targetBasePath(string $path = ''): string
                {
                    return $this->root.($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : '');
                }

                protected function targetAppPath(string $path = ''): string
                {
                    return $this->targetBasePath('app'.($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : ''));
                }

                protected function targetResourcePath(string $path = ''): string
                {
                    return $this->targetBasePath('resources'.($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : ''));
                }

                protected function targetConfigPath(string $path = ''): string
                {
                    return $this->targetBasePath('config'.($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : ''));
                }

                protected function targetDatabasePath(string $path = ''): string
                {
                    return $this->targetBasePath('database'.($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : ''));
                }

                protected function targetLangPath(string $path = ''): string
                {
                    return $this->targetBasePath('lang'.($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : ''));
                }
            };
            $command->setLaravel(app());

            return $command;
        };

        File::ensureDirectoryExists("{$sandbox}/bootstrap");
        File::put("{$sandbox}/bootstrap/app.php", "<?php\nreturn Application::configure()->withRouting(web: __DIR__.'/../routes/web.php');\n");
        File::ensureDirectoryExists("{$sandbox}/config");
        File::put("{$sandbox}/config/vibe.php", File::get(config_path('vibe.php')));
        File::put("{$sandbox}/.env", "APP_NAME=Test\n");
        File::put("{$sandbox}/package.json", json_encode(['dependencies' => []]));
        makeTempViteConfig($sandbox);

        // 1. Default single auth layout ('split')
        $single = new CommandTester($makeAuthCommand());
        $single->execute([
            '--layout' => 'split',
            '--login-by' => 'email',
            '--without-passkeys' => true,
            '--without-qr-login' => true,
        ], ['interactive' => false]);

        expect($single->getStatusCode())->toBe(0);
        expect(File::exists("{$sandbox}/resources/views/auth/layouts/split.blade.php"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/auth-split.css"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/auth-split.js"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/core.js"))->toBeTrue();

        expect(File::exists("{$sandbox}/resources/views/auth/layouts/card.blade.php"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/views/auth/layouts/simple.blade.php"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/auth-card.css"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/auth-simple.css"))->toBeFalse();

        expect(File::get("{$sandbox}/vite.config.js"))
            ->toContain('resources/css/vibe/layouts/auth-split.css')
            ->not->toContain('resources/css/vibe/layouts/auth-card.css')
            ->not->toContain('resources/css/vibe/layouts/auth-simple.css');

        // 2. --all-layouts publishes all three auth variants
        $all = new CommandTester($makeAuthCommand());
        $all->execute([
            '--layout' => 'split',
            '--login-by' => 'email',
            '--without-passkeys' => true,
            '--without-qr-login' => true,
            '--all-layouts' => true,
        ], ['interactive' => false]);

        expect($all->getStatusCode())->toBe(0);
        foreach (['card', 'simple', 'split'] as $variant) {
            expect(File::exists("{$sandbox}/resources/views/auth/layouts/{$variant}.blade.php"))->toBeTrue();
            expect(File::exists("{$sandbox}/resources/css/vibe/layouts/auth-{$variant}.css"))->toBeTrue();
            expect(File::exists("{$sandbox}/resources/js/vibe/layouts/auth-{$variant}.js"))->toBeTrue();
        }
    } finally {
        File::deleteDirectory($sandbox);
    }
});

test('vibe:layout scaffolds single chosen style and --with-assets imports only that chosen style', function () {
    $panel = 'selftestpanel';
    try {
        $this->artisan('vibe:layout', [
            'path' => $panel,
            '--style' => 'sidebar-classic',
            '--with-assets' => true,
            '--no-route' => true,
            '--skip-vite' => true,
        ])->assertSuccessful();

        expect(File::exists(resource_path("views/components/{$panel}/layouts/sidebar-classic.blade.php")))->toBeTrue();
        expect(File::exists(resource_path("views/components/{$panel}/layouts/sidebar.blade.php")))->toBeFalse();
        expect(File::exists(resource_path("views/components/{$panel}/layouts/topbar.blade.php")))->toBeFalse();

        $cssOverride = File::get(resource_path("css/vibe/layouts/{$panel}-sidebar-classic.css"));
        $jsOverride = File::get(resource_path("js/vibe/layouts/{$panel}-sidebar-classic.js"));

        expect($cssOverride)
            ->toContain("@import './sidebar-classic.css';")
            ->not->toContain('sidebar.css')
            ->not->toContain('topbar.css');

        expect($jsOverride)
            ->toContain("import './sidebar-classic';")
            ->not->toContain("'./sidebar'")
            ->not->toContain("'./topbar'");
    } finally {
        File::deleteDirectory(resource_path("views/{$panel}"));
        File::deleteDirectory(resource_path("views/components/{$panel}"));
        File::delete(resource_path("css/vibe/layouts/{$panel}-sidebar-classic.css"));
        File::delete(resource_path("js/vibe/layouts/{$panel}-sidebar-classic.js"));
    }
});

test('vibe:clean --layouts removes unused layout assets and prunes Vite entries even when no published components exist', function () {
    $sandbox = sys_get_temp_dir().'/vibe_clean_layouts_'.uniqid();
    File::ensureDirectoryExists($sandbox);

    try {
        makeTempViteConfig($sandbox);
        $publisher = new AssetPublisher(targetBasePath: $sandbox);
        $publisher->publishLayout(['sidebar', 'topbar']);

        File::ensureDirectoryExists("{$sandbox}/resources/views/components/panel/layouts");
        File::put(
            "{$sandbox}/resources/views/components/panel/layouts/sidebar.blade.php",
            "@vite(['resources/css/vibe/layouts/sidebar.css', 'resources/js/vibe/layouts/sidebar.js'])"
        );

        (new InstallCommand)->registerViteAssets("{$sandbox}/vite.config.js", $sandbox);

        $cleanCommand = new class($sandbox) extends CleanCommand
        {
            public function __construct(protected string $root)
            {
                parent::__construct();
            }

            protected function targetBasePath(): ?string
            {
                return $this->root;
            }
        };
        $cleanCommand->setLaravel(app());

        $tester = new CommandTester($cleanCommand);
        $tester->execute(['--layouts' => true, '--force' => true]);

        expect($tester->getStatusCode())->toBe(0);
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/sidebar.css"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/sidebar.js"))->toBeTrue();
        expect(File::exists("{$sandbox}/resources/css/vibe/layouts/topbar.css"))->toBeFalse();
        expect(File::exists("{$sandbox}/resources/js/vibe/layouts/topbar.js"))->toBeFalse();

        expect(File::get("{$sandbox}/vite.config.js"))
            ->toContain('resources/css/vibe/layouts/sidebar.css')
            ->not->toContain('resources/css/vibe/layouts/topbar.css');
    } finally {
        File::deleteDirectory($sandbox);
    }
});
