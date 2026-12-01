<?php

namespace Teknovate\VibeUi\Commands;

use Illuminate\Console\Command;
use Teknovate\VibeUi\Support\AssetPublisher;

use function Laravel\Prompts\multiselect;
use function Laravel\Prompts\select;

class AssetsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vibe:assets
        {--layout=* : Layout style(s) to publish (or "used")}
        {--component=* : Specific component CSS/JS assets to publish}
        {--core : Publish core Vibe CSS, JS, and public assets}
        {--used : Publish core assets and only layouts detected in resources/views}
        {--all : Publish all Vibe assets including every layout}
        {--sync-vite : Prune unused layout entries from vite.config and sync active entries}
        {--skip-vite : Skip updating vite.config}
        {--force : Overwrite existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish Vibe UI core, component, or layout-specific CSS & JS assets';

    protected function targetBasePath(): ?string
    {
        return null;
    }

    public function handle(): int
    {
        $publisher = new AssetPublisher(targetBasePath: $this->targetBasePath());
        $force = (bool) $this->option('force');
        $availableLayouts = AssetPublisher::availableLayouts();
        $published = [];

        $requestedLayouts = array_values(array_filter((array) $this->option('layout')));
        $requestedComponents = array_values(array_filter((array) $this->option('component')));
        $wantCore = (bool) $this->option('core');
        $wantUsed = (bool) $this->option('used');
        $wantAll = (bool) $this->option('all');
        $wantSyncVite = (bool) $this->option('sync-vite');

        $hasExplicitAction = $wantCore || $wantUsed || $wantAll || $wantSyncVite
            || $requestedLayouts !== []
            || $requestedComponents !== [];

        if (! $hasExplicitAction) {
            if (! $this->input->isInteractive()) {
                $wantUsed = true;
            } else {
                $choice = select(
                    label: 'Which Vibe UI assets would you like to publish?',
                    options: [
                        'used' => 'Used layouts + core assets (Recommended)',
                        'layout' => 'Specific layout(s) only',
                        'component' => 'Specific component(s) CSS/JS only',
                        'core' => 'Core CSS, JS, & public assets only',
                        'all' => 'All assets (core, all components, & all layouts)',
                    ],
                    default: 'used'
                );

                if ($choice === 'used') {
                    $wantUsed = true;
                } elseif ($choice === 'core') {
                    $wantCore = true;
                } elseif ($choice === 'all') {
                    $wantAll = true;
                } elseif ($choice === 'layout') {
                    $requestedLayouts = multiselect(
                        label: 'Select layout style(s) to publish:',
                        options: array_combine($availableLayouts, $availableLayouts),
                        required: true,
                    );
                } elseif ($choice === 'component') {
                    $componentOptions = array_keys(AssetPublisher::COMPONENT_ASSET_MAP);
                    sort($componentOptions);
                    $requestedComponents = multiselect(
                        label: 'Select component(s) whose CSS/JS assets you want to publish:',
                        options: array_combine($componentOptions, $componentOptions),
                        required: true,
                    );
                }
            }
        }

        if ($wantAll) {
            $published = array_merge(
                $published,
                $publisher->publishCore($force),
                $publisher->publishComponent([], $force),
                $publisher->publishLayout($availableLayouts, $force),
            );
        } else {
            if ($wantCore || $wantUsed) {
                $published = array_merge($published, $publisher->publishCore($force));
            }

            if ($wantUsed) {
                $usedLayouts = $publisher->detectUsedLayouts();
                if ($usedLayouts !== []) {
                    $published = array_merge($published, $publisher->publishLayout($usedLayouts, $force));
                }
            }

            if ($requestedLayouts !== []) {
                $resolvedLayouts = [];
                foreach ($requestedLayouts as $entry) {
                    if ($entry === 'used') {
                        $resolvedLayouts = array_merge($resolvedLayouts, $publisher->detectUsedLayouts());
                    } elseif (in_array($entry, $availableLayouts, true)) {
                        $resolvedLayouts[] = $entry;
                    } else {
                        $this->components->warn("Unknown layout asset key '{$entry}'. Available: ".implode(', ', $availableLayouts));
                    }
                }
                if ($resolvedLayouts !== []) {
                    $published = array_merge($published, $publisher->publishLayout(array_unique($resolvedLayouts), $force));
                }
            }

            if ($requestedComponents !== []) {
                $published = array_merge($published, $publisher->publishComponent($requestedComponents, $force));
            }
        }

        if (! $this->option('skip-vite')) {
            (new InstallCommand)->syncViteAssets(
                targetBasePath: $this->targetBasePath(),
                pruneUnusedLayouts: $wantUsed || $wantSyncVite
            );
        }

        $published = array_values(array_unique($published));
        sort($published);

        if ($published !== []) {
            $this->components->success('Vibe UI assets synchronized.');
            $this->components->bulletList($published);
        } else {
            $this->components->info('No new Vibe UI assets needed publishing.');
        }

        return self::SUCCESS;
    }
}
