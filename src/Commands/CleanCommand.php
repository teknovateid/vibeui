<?php

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Support\AssetPublisher;

class CleanCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe:clean
        {--layouts : Remove unused layout CSS/JS assets and prune Vite entries}
        {--force : Force delete without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove published Vibe UI components that are not used in your project';

    protected function targetBasePath(): ?string
    {
        return null;
    }

    protected function targetResourcePath(string $path = ''): string
    {
        $base = $this->targetBasePath();
        if ($base !== null) {
            return rtrim($base, DIRECTORY_SEPARATOR)
                .DIRECTORY_SEPARATOR.'resources'
                .($path !== '' ? DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR) : '');
        }

        return resource_path($path);
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $publishedDir = $this->targetResourcePath('views/vibe');
        $publishedComponents = File::isDirectory($publishedDir)
            ? array_values(array_filter(
                array_map('basename', File::directories($publishedDir)),
                fn (string $dir): bool => $dir !== 'partials' && ! str_starts_with($dir, '_')
            ))
            : [];

        if (empty($publishedComponents)) {
            $this->components->info('No published components found.');
        } else {
            // Scan all blade files in resources/views (including other vibe components)
            $viewsDir = $this->targetResourcePath('views');
            $allFiles = File::allFiles($viewsDir);

            $bladeFiles = array_filter($allFiles, function ($file) {
                return str_ends_with($file->getFilename(), '.blade.php');
            });

            $usedComponents = [];
            foreach ($bladeFiles as $file) {
                $content = file_get_contents($file->getPathname());
                foreach ($publishedComponents as $component) {
                    if (
                        str_contains($content, "<vibe:{$component}") ||
                        str_contains($content, "<x-vibe::{$component}") ||
                        str_contains($content, "</vibe:{$component}>") ||
                        str_contains($content, "</x-vibe::{$component}>")
                    ) {
                        $usedComponents[] = $component;
                    }
                }
            }

            $usedComponents = array_unique($usedComponents);
            $unusedComponents = array_diff($publishedComponents, $usedComponents);

            if (empty($unusedComponents)) {
                $this->components->info('All published components are currently being used. Nothing to clean.');
            } else {
                $this->components->warn('The following components appear to be UNUSED in your views:');
                $this->components->bulletList($unusedComponents);

                if ($this->option('force') || $this->confirm('Do you want to delete these unused components?')) {
                    foreach ($unusedComponents as $component) {
                        File::deleteDirectory($this->targetResourcePath("views/vibe/{$component}"));

                        if (File::exists($this->targetResourcePath("js/vibe/{$component}.js"))) {
                            File::delete($this->targetResourcePath("js/vibe/{$component}.js"));
                        }
                        if (File::exists($this->targetResourcePath("css/vibe/{$component}.css"))) {
                            File::delete($this->targetResourcePath("css/vibe/{$component}.css"));
                        }
                    }
                    $this->components->success('Unused components have been successfully removed.');
                } else {
                    $this->components->info('Cleanup cancelled.');
                }
            }
        }

        if ($this->option('layouts')) {
            $this->cleanUnusedLayouts();
        }
    }

    protected function cleanUnusedLayouts(): void
    {
        $usedLayouts = (new AssetPublisher(targetBasePath: $this->targetBasePath()))->detectUsedLayouts();
        $builtinLayouts = AssetPublisher::availableLayouts();
        $unused = [];

        foreach ($builtinLayouts as $layoutKey) {
            if (in_array($layoutKey, $usedLayouts, true)) {
                continue;
            }
            foreach ([
                $this->targetResourcePath("css/vibe/layouts/{$layoutKey}.css"),
                $this->targetResourcePath("js/vibe/layouts/{$layoutKey}.js"),
            ] as $path) {
                if (File::exists($path)) {
                    $unused[] = $path;
                }
            }
        }

        if ($unused === []) {
            $this->components->info('No unused layout assets found.');

            return;
        }

        $this->components->warn('The following unused layout asset files will be removed:');
        $this->components->bulletList($unused);

        if ($this->option('force') || $this->confirm('Delete unused layout assets and prune Vite entries?')) {
            foreach ($unused as $path) {
                File::delete($path);
            }
            (new InstallCommand)->syncViteAssets(
                targetBasePath: $this->targetBasePath(),
                pruneUnusedLayouts: true
            );
            $this->components->success('Unused layout assets removed.');
        }
    }
}
