<?php

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\File;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Teknovate\VibeUi\Support\AssetPublisher;

use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class LayoutCommand extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe:layout
        {path : The path of your layout.}
        {--style= : The layout style to scaffold (e.g. sidebar, sidebar-classic, topbar)}
        {--with-assets : Generate panel-specific CSS & JS overrides in resources/{css,js}/vibe/layouts/}
        {--no-route : Skip route file generation}
        {--skip-vite : Skip updating vite.config.js when publishing panel assets}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate layout panel.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $rawPath = trim((string) $this->argument('path'));
        $path = str()->slug($rawPath);

        if (empty($path)) {
            $this->components->error('The layout path is required and cannot be empty.');

            return;
        }

        if (in_array($path, ['components', 'vibe'])) {
            $this->components->error("The layout path '{$path}' is reserved. Please choose another name.");

            return;
        }

        $layoutsDir = __DIR__.'/../../stubs/resources/views/components/panel/layouts';
        $layoutFiles = glob($layoutsDir.'/*.blade.php');
        $layoutOptions = [];

        foreach ($layoutFiles as $file) {
            $name = basename($file, '.blade.php');
            if ($name !== 'base') {
                $layoutOptions[$name] = ucfirst($name);
            }
        }

        if (empty($layoutOptions)) {
            $layoutOptions['sidebar'] = 'Sidebar';
        }

        $requestedStyle = $this->option('style');
        if (is_string($requestedStyle) && trim($requestedStyle) !== '') {
            $normalizedStyle = trim($requestedStyle);
            if (! array_key_exists($normalizedStyle, $layoutOptions)) {
                $this->components->error("Layout style '{$normalizedStyle}' not found. Available styles: ".implode(', ', array_keys($layoutOptions)));

                return;
            }
            $chosenLayout = $normalizedStyle;
        } else {
            $chosenLayout = select(
                'Which layout style do you want to use?',
                $layoutOptions,
                default: array_key_first($layoutOptions) ?? 'sidebar'
            );
        }

        $layout = $this->generateLayouts($path, $chosenLayout);
        $layoutAssets = $layout ? $this->publishSelectedLayoutAssets($chosenLayout) : [];
        $panelAssets = $this->option('with-assets') ? $this->generatePanelAssets($path, $chosenLayout) : [];

        if ($layout && ! $this->option('skip-vite')) {
            (new InstallCommand)->registerViteAssets();
        }

        $route = $this->option('no-route') ? false : $this->generateRoute($path);

        $this->newLine();
        $list = [];
        if ($layout) {
            $this->components->success('Layout created');
            $list[] = "resources/views/{$path}";
            $list[] = "resources/views/{$path}/settings";
            $list[] = "resources/views/components/{$path}";
        } else {
            $this->components->info('Layout skipped.');
        }

        foreach (array_values(array_unique(array_merge($layoutAssets, $panelAssets))) as $assetFile) {
            $list[] = $assetFile;
        }

        if ($route) {
            $this->components->success('Route file created and linked in bootstrap/app.php');
            $list[] = "routes/{$path}.php";
        } else {
            $this->components->info('Route skipped.');
        }

        if (count($list) > 0) {
            $this->components->bulletList($list);
        }
        $this->newLine();
    }

    protected function generateLayouts(string $path, string $chosenLayout): bool
    {
        $componentsDir = __DIR__.'/../../stubs/resources/views/components/panel';
        $destComponentsDir = resource_path("views/components/{$path}");

        if (File::exists($destComponentsDir)) {
            if ($this->confirm("Layout components for {$path} already exist. Overwrite them?", false)) {
                File::copyDirectory($componentsDir, $destComponentsDir);
                $this->cleanupUnusedLayouts($destComponentsDir, $chosenLayout);
                $this->updateComponentReferences($destComponentsDir, $path);
            }
        } else {
            File::copyDirectory($componentsDir, $destComponentsDir);
            $this->cleanupUnusedLayouts($destComponentsDir, $chosenLayout);
            $this->updateComponentReferences($destComponentsDir, $path);
        }

        $pages = [
            'index' => 'pages/index.blade.php',
        ];

        $settingsTemplatesDir = __DIR__.'/../../stubs/resources/views/panel/settings';
        if (File::isDirectory($settingsTemplatesDir)) {
            foreach (File::files($settingsTemplatesDir) as $file) {
                $name = basename($file->getFilename(), '.blade.php');
                $pages["settings.{$name}"] = "settings/{$file->getFilename()}";
            }
        }

        foreach ($pages as $component => $templatePath) {
            $templateFile = __DIR__."/../../stubs/resources/views/panel/{$templatePath}";
            $destView = resource_path("views/{$path}/".str_replace('.', '/', $component).'.blade.php');

            if (File::exists($templateFile)) {
                $titleName = str($path)->headline().' '.str(str_replace('.', ' ', $component))->headline();
                $content = File::get($templateFile);

                if ($component === 'settings.tabs') {
                    $wrappedContent = str_replace('[path]', $path, $content);
                } elseif (str_contains($content, '<x-[path].layouts.')) {
                    $wrappedContent = str_replace(
                        ['[path]', '[style]', '[Title]'],
                        [$path, $chosenLayout, $titleName],
                        $content
                    );
                } else {
                    $content = str_replace('[path]', $path, $content);
                    $wrappedContent = "<x-{$path}.layouts.{$chosenLayout}>\n    <vibe:seo title=\"{$titleName}\" />\n".$content."\n</x-{$path}.layouts.{$chosenLayout}>\n";
                }

                // Ensure directory exists
                $dir = dirname($destView);
                if (! File::isDirectory($dir)) {
                    File::makeDirectory($dir, 0755, true);
                }

                File::put($destView, $wrappedContent);
            }
        }

        // Ensure settings translations are published if not already present
        foreach (['id', 'en'] as $locale) {
            $destLang = lang_path("{$locale}/vibe/settings.php");
            $srcLang = __DIR__."/../../lang/{$locale}/vibe/settings.php";
            if (File::exists($srcLang) && ! File::exists($destLang)) {
                File::ensureDirectoryExists(dirname($destLang));
                File::copy($srcLang, $destLang);
            }
        }

        // Ensure settings Livewire components are published dynamically if not already present
        $settingsLivewireDir = __DIR__.'/../../app/Livewire/Settings';
        if (File::isDirectory($settingsLivewireDir)) {
            File::ensureDirectoryExists(app_path('Livewire/Settings'));
            foreach (File::files($settingsLivewireDir) as $file) {
                $destComponent = app_path("Livewire/Settings/{$file->getFilename()}");
                if (! File::exists($destComponent)) {
                    File::copy($file->getPathname(), $destComponent);
                }
            }
        }

        // Ensure settings Livewire views are published dynamically if not already present
        $settingsViewsDir = __DIR__.'/../../resources/views/livewire/settings';
        if (File::isDirectory($settingsViewsDir)) {
            File::ensureDirectoryExists(resource_path('views/livewire/settings'));
            foreach (File::files($settingsViewsDir) as $file) {
                $destView = resource_path("views/livewire/settings/{$file->getFilename()}");
                if (! File::exists($destView)) {
                    File::copy($file->getPathname(), $destView);
                }
            }
        }

        return true;
    }

    protected function cleanupUnusedLayouts(string $destDir, string $chosenLayout): void
    {
        $layoutsPath = $destDir.'/layouts';
        if (File::isDirectory($layoutsPath)) {
            $files = File::files($layoutsPath);
            foreach ($files as $file) {
                $filename = $file->getFilename();
                // We want to keep base.blade.php and the chosen layout.
                if ($filename !== 'base.blade.php' && $filename !== "{$chosenLayout}.blade.php") {
                    File::delete($file->getPathname());
                }
            }
        }

        $partialsPath = $destDir.'/partials';
        if (File::isDirectory($partialsPath)) {
            $keepMenus = ["{$chosenLayout}-menu.blade.php"];
            if ($chosenLayout === 'topbar') {
                $keepMenus[] = 'topbar-sheet-menu.blade.php';
            }

            $files = File::files($partialsPath);
            foreach ($files as $file) {
                $filename = $file->getFilename();
                // Keep only the chosen layout's menu partial(s)
                if (! in_array($filename, $keepMenus, true)) {
                    File::delete($file->getPathname());
                }
            }
        }
    }

    /**
     * Automatically publish CSS & JS assets ONLY for the chosen layout style.
     *
     * @return array<int, string>
     */
    protected function publishSelectedLayoutAssets(string $chosenLayout): array
    {
        return (new AssetPublisher)->publishLayout($chosenLayout, force: false);
    }

    /**
     * Generate panel-specific CSS & JS override files referencing the base layout assets.
     *
     * @return array<int, string>
     */
    protected function generatePanelAssets(string $path, string $chosenLayout): array
    {
        $created = [];
        $cssRel = "resources/css/vibe/layouts/{$path}-{$chosenLayout}.css";
        $jsRel = "resources/js/vibe/layouts/{$path}-{$chosenLayout}.js";
        $cssPath = base_path($cssRel);
        $jsPath = base_path($jsRel);

        File::ensureDirectoryExists(dirname($cssPath));
        File::ensureDirectoryExists(dirname($jsPath));

        if (! File::exists($cssPath)) {
            $baseImport = File::exists(resource_path("css/vibe/layouts/{$chosenLayout}.css"))
                ? "@import './{$chosenLayout}.css';\n"
                : '';
            $cssStub = <<<CSS
{$baseImport}@reference "tailwindcss";
@reference "../app.css";

@layer theme, base, components, utilities;

/* ==========================================================================
   Panel-specific overrides for '{$path}' ({$chosenLayout})
   ========================================================================== */
@layer theme {
    .panel-{$path},
    .layout-{$chosenLayout}.panel-{$path} {
        /* --background: #ffffff; */
        /* --foreground: #09090b; */
        /* --primary: #09090b; */
        /* --primary-foreground: #ffffff; */
        /* --vibe-layout-radius: 1rem; */
        /* --vibe-layout-content-padding: 1.5rem; */
    }

    .dark .panel-{$path},
    .dark .layout-{$chosenLayout}.panel-{$path} {
        /* --background: #09090b; */
        /* --foreground: #fafafa; */
        /* --primary: #fafafa; */
        /* --primary-foreground: #09090b; */
    }
}

@layer base {
    /* Optional panel root defaults */
}

@layer components {
    /* Overridable component defaults (e.g. .layout-{$chosenLayout}.panel-{$path} .vibe-card) */
}

@layer utilities {
    /* High-precedence panel overrides when overriding inline Blade utilities */
}
CSS;
            File::put($cssPath, $cssStub."\n");
        }
        $created[] = $cssRel;

        if (! File::exists($jsPath)) {
            $baseImport = File::exists(resource_path("js/vibe/layouts/{$chosenLayout}.js"))
                ? "import './{$chosenLayout}';\n\n"
                : "import './core';\n\n";
            $jsStub = <<<JS
{$baseImport}// Panel-specific scripts for '{$path}' ({$chosenLayout})
document.addEventListener('livewire:navigated', () => {
    const shell = document.querySelector('.layout-{$chosenLayout}.panel-{$path}');
    if (!shell) return;
});
JS;
            File::put($jsPath, $jsStub."\n");
        }
        $created[] = $jsRel;

        $layoutBladePath = resource_path("views/components/{$path}/layouts/{$chosenLayout}.blade.php");
        if (File::exists($layoutBladePath)) {
            $content = File::get($layoutBladePath);
            $content = str_replace("'panel' => null,", "'panel' => '{$path}',", $content);
            $content = str_replace(
                "@pushOnce('head', 'vibe-layout-{$chosenLayout}')",
                "@pushOnce('head', 'vibe-layout-{$path}-{$chosenLayout}')",
                $content
            );
            $content = str_replace(
                "@vite(['resources/css/vibe/layouts/{$chosenLayout}.css', 'resources/js/vibe/layouts/{$chosenLayout}.js'])",
                "@vite(['{$cssRel}', '{$jsRel}'])",
                $content
            );
            File::put($layoutBladePath, $content);
        }

        return $created;
    }

    protected function updateComponentReferences(string $dir, string $path): void
    {
        $files = File::allFiles($dir);
        $humanTitle = (string) str($path)->headline();

        foreach ($files as $file) {
            if ($file->getExtension() === 'php') {
                $content = File::get($file->getPathname());

                // Replace opening and closing tags
                $content = preg_replace('/<x-layouts\./', '<x-'.$path.'.layouts.', $content);
                $content = preg_replace('/<\/x-layouts\./', '</x-'.$path.'.layouts.', $content);

                $content = preg_replace('/<x-partials\./', '<x-'.$path.'.partials.', $content);
                $content = preg_replace('/<\/x-partials\./', '</x-'.$path.'.partials.', $content);

                // Replace [path] and [Title] placeholders in components (like menu files)
                $content = str_replace(
                    ['[path]', '[Title]'],
                    [$path, $humanTitle],
                    $content
                );

                // Site settings dropdown link
                $settingsHref = "{{ Route::has('{$path}.settings.index') ? route('{$path}.settings.index') : '#' }}";
                $content = str_replace(
                    ['<!-- Site settings -->'."\n".'                        <vibe:dropdown.item href="#" class="gap-3">',
                        '<!-- Site settings -->'."\n".'                                <vibe:dropdown.item href="#" class="gap-3">',
                        '<!-- Site settings -->'."\n".'                                        <vibe:dropdown.item href="#" class="gap-3">'],
                    '<!-- Site settings -->'."\n".'                        <vibe:dropdown.item href="'.$settingsHref.'" class="gap-3">',
                    $content
                );

                File::put($file->getPathname(), $content);
            }
        }
    }

    protected function generateRoute(string $path): bool
    {
        if (! $this->confirm("Create a new route file for '{$path}'? (routes/{$path}.php)", true)) {
            return false;
        }

        $routePath = base_path("routes/{$path}.php");
        $stubRouteContent = str_replace('[path]', $path, File::get(__DIR__.'/../../stubs/routes/panel.stub'));

        if (File::exists($routePath)) {
            if (! $this->confirm("The route file '{$routePath}' already exists. Overwrite?", false)) {
                return false;
            }
        }

        File::put($routePath, $stubRouteContent);

        $appPath = base_path('bootstrap/app.php');
        if (File::exists($appPath)) {
            $appContent = File::get($appPath);

            if (! str_contains($appContent, "routes/{$path}.php")) {
                // Case 1: web: is already an array
                if (preg_match('/web:\s*\[/s', $appContent)) {
                    $appContent = preg_replace('/(web:\s*\[)/', "$1\n            __DIR__.'/../routes/{$path}.php',", $appContent);
                    File::put($appPath, $appContent);
                }
                // Case 2: web: is a single route file string
                elseif (preg_match('/web:\s*(__DIR__\s*\.\s*[\'"][^\'"]+[\'"])\s*,/', $appContent, $matches)) {
                    $originalRoute = $matches[1];
                    $replacement = "web: [\n            {$originalRoute},\n            __DIR__.'/../routes/{$path}.php',\n        ],";
                    $appContent = str_replace($matches[0], $replacement, $appContent);
                    File::put($appPath, $appContent);
                }
                // Case 3: Generic fallback for web: <expression>,
                elseif (preg_match('/web:\s*([^,\n]+),/', $appContent, $matches)) {
                    $expr = trim($matches[1]);
                    $replacement = "web: [\n            {$expr},\n            __DIR__.'/../routes/{$path}.php',\n        ],";
                    $appContent = str_replace($matches[0], $replacement, $appContent);
                    File::put($appPath, $appContent);
                }
            }
        }

        return true;
    }

    protected function configureLivewire(string $path): bool
    {
        $configPath = base_path('config/livewire.php');

        if (! File::exists($configPath)) {
            $this->call('livewire:publish', ['--config' => true]);
        }

        if (File::exists($configPath)) {
            $content = File::get($configPath);
            $changed = false;

            // Fix component_layout issue (Livewire default might be layouts::app)
            if (str_contains($content, "'component_layout' => 'layouts::app'")) {
                $content = str_replace(
                    "'component_layout' => 'layouts::app'",
                    "'component_layout' => 'components.layouts.app'",
                    $content
                );
                $changed = true;
            }

            if ($changed) {
                File::put($configPath, $content);

                return true;
            }
        }

        return false;
    }

    protected function promptForMissingArguments(InputInterface $input, OutputInterface $output): void
    {
        if ($this->didReceiveOptions($input)) {
            return;
        }

        $rawPath = (string) $input->getArgument('path');

        if (empty(trim($rawPath))) {
            $path = text(
                label: 'What is the name of the layout path you want to generate?',
                placeholder: 'e.g. admin',
                required: 'The layout path is required.',
                validate: fn (string $value) => match (true) {
                    empty(trim($value)) => 'The layout path is required.',
                    empty(str()->slug(trim($value))) => 'The layout path must contain valid alphanumeric characters.',
                    in_array(str()->slug(trim($value)), ['components', 'vibe']) => 'The layout path "'.str()->slug(trim($value)).'" is reserved. Please choose another name.',
                    default => null,
                }
            );

            $input->setArgument('path', $path);
        }
    }
}
