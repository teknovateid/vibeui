<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Registry;

use Illuminate\Support\Facades\File;
use Teknovate\VibeUi\Mcp\Parsers\BladePropParser;

class LayoutRegistry
{
    public function __construct(
        protected BladePropParser $parser,
        protected string $packageRoot,
        protected string $appBasePath,
    ) {}

    /**
     * Collect built-in panel/auth layouts and active custom panel layouts in the host app.
     *
     * @return array<string, mixed>
     */
    public function list(bool $includeSource = false): array
    {
        return [
            'built_in_panel_layouts' => $this->scanLayoutDir(
                $this->packageRoot.'/stubs/resources/views/components/panel/layouts',
                'package_stub',
                $includeSource,
            ),
            'built_in_auth_layouts' => $this->scanLayoutDir(
                $this->packageRoot.'/resources/views/auth/layouts',
                'auth_layout',
                $includeSource,
            ),
            'project_panel_layouts' => $this->scanProjectPanelLayouts($includeSource),
            'project_layout_assets' => $this->scanProjectLayoutAssets(),
            'base_contract' => [
                'required_head_meta' => ['viewport', 'color-scheme', 'csrf-token'],
                'required_directives' => ['@vibeStyles', '@vite([...])', '@livewireStyles', '@livewireScripts'],
                'scoping_classes' => ['layout-theme-<style>', 'layout-theme-group-<group>', 'panel-<panel>', 'layout-root'],
                'css_vars_helper' => 'Teknovate\VibeUi\Vibe::cssVarsStyle(array $cssVars)',
                'js_hook_helper' => 'registerLayoutHook(flag, callback) from resources/js/vibe/layouts/core.js',
            ],
        ];
    }

    /**
     * Scan panel layouts generated or customized under `resources/views/components/<panel>/layouts/*.blade.php`.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function scanProjectPanelLayouts(bool $includeSource): array
    {
        $componentsRoot = $this->appBasePath.'/resources/views/components';
        if (! is_dir($componentsRoot)) {
            return [];
        }

        $layouts = [];
        foreach (File::directories($componentsRoot) as $panelDir) {
            $panel = basename($panelDir);
            $layoutsDir = $panelDir.'/layouts';
            if (! is_dir($layoutsDir)) {
                continue;
            }

            foreach ($this->scanLayoutDir($layoutsDir, 'project_panel', $includeSource) as $item) {
                $item['panel'] = $panel;
                $item['blade_component'] = "x-{$panel}.layouts.{$item['name']}";
                $layouts[] = $item;
            }
        }

        return $layouts;
    }

    /**
     * Scan a single layouts directory and parse props, slots, and paired per-layout assets.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function scanLayoutDir(string $dir, string $kind, bool $includeSource): array
    {
        if (! is_dir($dir)) {
            return [];
        }

        $items = [];
        $files = File::files($dir);
        usort($files, static fn ($a, $b) => strcmp($a->getFilename(), $b->getFilename()));

        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $name = substr($file->getFilename(), 0, -strlen('.blade.php'));
            $content = File::get($file->getPathname());
            $parsed = $this->parser->parse($content);

            $entry = [
                'name' => $name,
                'kind' => $kind,
                'props' => $parsed['props'],
                'slots' => $parsed['slots'],
                'has_default_slot' => $parsed['has_default_slot'],
                'assets' => $parsed['assets'],
                'path' => ltrim(str_replace($this->appBasePath.'/', '', $file->getPathname()), '/'),
            ];

            if ($includeSource && config('vibe.mcp.include_component_source', true)) {
                $entry['source'] = $content;
            }

            $items[] = $entry;
        }

        return $items;
    }

    /**
     * List dedicated per-layout CSS/JS overrides under `resources/{css,js}/vibe/layouts/`.
     *
     * @return array{css: array<int, string>, js: array<int, string>}
     */
    protected function scanProjectLayoutAssets(): array
    {
        return [
            'css' => $this->listAssetBasenames($this->appBasePath.'/resources/css/vibe/layouts', 'resources/css/vibe/layouts'),
            'js' => $this->listAssetBasenames($this->appBasePath.'/resources/js/vibe/layouts', 'resources/js/vibe/layouts'),
        ];
    }

    /**
     * @return array<int, string>
     */
    protected function listAssetBasenames(string $dir, string $prefix): array
    {
        if (! is_dir($dir)) {
            return [];
        }

        $paths = [];
        foreach (File::files($dir) as $file) {
            $paths[] = "{$prefix}/{$file->getFilename()}";
        }
        sort($paths);

        return $paths;
    }
}
