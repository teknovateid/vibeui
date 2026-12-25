<?php

namespace Teknovate\VibeUi\Support;

use Illuminate\Support\Facades\File;

class AssetPublisher
{
    public const CORE_CSS_FILES = [
        'app.css',
        'vibe.css',
        'custom-variant.css',
        'animation.css',
    ];

    public const CORE_JS_FILES = [
        'app.js',
        'core.js',
        'motion.js',
        'motion.d.ts',
        'sound.js',
        'sound.d.ts',
        'theme.js',
        'state.js',
        'shortcut.js',
        'idle.js',
        'appearance.js',
        'tooltip.js',
    ];

    public const BUILTIN_LAYOUTS = [
        'sidebar',
        'sidebar-classic',
        'topbar',
        'auth-card',
        'auth-simple',
        'auth-split',
    ];

    /**
     * Companion JS/CSS assets associated with specific component directories.
     *
     * @var array<string, array{css?: array<int, string>, js?: array<int, string>}>
     */
    public const COMPONENT_ASSET_MAP = [
        'button' => ['js' => ['show.js']],
        'calendar' => ['js' => ['calendar.js']],
        'chart' => ['css' => ['chart.css'], 'js' => ['chart.js']],
        'chat' => ['js' => ['chat.js', 'image-lightbox.js']],
        'datatable' => ['js' => ['datatable.js']],
        'date-time' => ['js' => ['date-time.js']],
        'display' => ['js' => ['qrcode.js']],
        'document-editor' => ['css' => ['document-editor.css'], 'js' => ['document-editor.js']],
        'dynamic-form' => ['js' => ['dynamic-form.js']],
        'editable' => ['js' => ['editable.js']],
        'editor' => ['css' => ['editor.css'], 'js' => ['editor.js']],
        'filepond' => ['css' => ['filepond.css'], 'js' => ['filepond.js']],
        'form' => ['js' => ['form.js', 'passkeys.js']],
        'grid' => ['js' => ['grid.js']],
        'highlight' => ['css' => ['highlightjs.css'], 'js' => ['highlightjs.js']],
        'image' => ['js' => ['image-lightbox.js']],
        'modal' => ['js' => ['modal.js']],
        'popover' => ['js' => ['popover.js']],
        'tooltip' => ['js' => ['tooltip.js']],
        'select' => ['js' => ['select.js']],
        'sheet' => ['js' => ['sheet.js']],
        'show' => ['js' => ['show.js']],
        'slider' => ['css' => ['slider.css'], 'js' => ['slider.js', 'image-lightbox.js']],
        'table' => ['js' => ['table.js']],
        'textarea' => ['js' => ['textarea.js', 'image-lightbox.js']],
        'todo' => ['js' => ['todo.js']],
    ];

    public function __construct(
        protected ?string $packageRoot = null,
        protected ?string $targetBasePath = null,
    ) {
        $this->packageRoot = rtrim($packageRoot ?: dirname(__DIR__, 2), DIRECTORY_SEPARATOR);
        $this->targetBasePath = $targetBasePath !== null ? rtrim($targetBasePath, DIRECTORY_SEPARATOR) : null;
    }

    public static function packageRootPath(): string
    {
        return dirname(__DIR__, 2);
    }

    public function targetBase(string $relative = ''): string
    {
        if ($this->targetBasePath !== null) {
            return $this->targetBasePath.($relative !== '' ? DIRECTORY_SEPARATOR.ltrim($relative, DIRECTORY_SEPARATOR) : '');
        }

        return base_path($relative);
    }

    public function targetResource(string $relative = ''): string
    {
        if ($this->targetBasePath !== null) {
            return $this->targetBase('resources'.($relative !== '' ? DIRECTORY_SEPARATOR.ltrim($relative, DIRECTORY_SEPARATOR) : ''));
        }

        return resource_path($relative);
    }

    public function targetPublic(string $relative = ''): string
    {
        if ($this->targetBasePath !== null) {
            return $this->targetBase('public'.($relative !== '' ? DIRECTORY_SEPARATOR.ltrim($relative, DIRECTORY_SEPARATOR) : ''));
        }

        return public_path($relative);
    }

    /**
     * Discover all available built-in layout asset keys in the package.
     *
     * @return array<int, string>
     */
    public static function availableLayouts(?string $packageRoot = null): array
    {
        $root = rtrim($packageRoot ?: static::packageRootPath(), DIRECTORY_SEPARATOR);
        $layouts = [];

        foreach ([
            $root.'/resources/css/vibe/layouts/*.css',
            $root.'/resources/js/vibe/layouts/*.js',
        ] as $pattern) {
            foreach (glob($pattern) ?: [] as $file) {
                $name = pathinfo($file, PATHINFO_FILENAME);
                if ($name !== '' && $name !== 'core') {
                    $layouts[] = $name;
                }
            }
        }

        if ($layouts === []) {
            return self::BUILTIN_LAYOUTS;
        }

        $layouts = array_values(array_unique($layouts));
        sort($layouts);

        return $layouts;
    }

    /**
     * List non-layout component CSS/JS asset basenames bundled in the package.
     *
     * @return array{css: array<int, string>, js: array<int, string>}
     */
    public static function availableComponentAssets(?string $packageRoot = null): array
    {
        $root = rtrim($packageRoot ?: static::packageRootPath(), DIRECTORY_SEPARATOR);
        $css = [];
        $js = [];

        foreach (glob($root.'/resources/css/vibe/*.css') ?: [] as $file) {
            $name = basename($file);
            if (! in_array($name, self::CORE_CSS_FILES, true)) {
                $css[] = $name;
            }
        }

        foreach (glob($root.'/resources/js/vibe/*.js') ?: [] as $file) {
            $name = basename($file);
            if (! in_array($name, self::CORE_JS_FILES, true)) {
                $js[] = $name;
            }
        }

        sort($css);
        sort($js);

        return ['css' => $css, 'js' => $js];
    }

    /**
     * Build source => destination publish map for core Vibe assets.
     *
     * @return array<string, string>
     */
    public static function corePublishMap(?string $packageRoot = null, ?string $targetBasePath = null): array
    {
        $instance = new self($packageRoot, $targetBasePath);
        $map = [];

        foreach (self::CORE_CSS_FILES as $file) {
            $src = "{$instance->packageRoot}/resources/css/vibe/{$file}";
            if (is_file($src)) {
                $map[$src] = $instance->targetResource("css/vibe/{$file}");
            }
        }

        foreach (self::CORE_JS_FILES as $file) {
            $src = "{$instance->packageRoot}/resources/js/vibe/{$file}";
            if (is_file($src)) {
                $map[$src] = $instance->targetResource("js/vibe/{$file}");
            }
        }

        $layoutCore = "{$instance->packageRoot}/resources/js/vibe/layouts/core.js";
        if (is_file($layoutCore)) {
            $map[$layoutCore] = $instance->targetResource('js/vibe/layouts/core.js');
        }

        $publicVibe = "{$instance->packageRoot}/public/vibe";
        if (is_dir($publicVibe)) {
            $map[$publicVibe] = $instance->targetPublic('vibe');
        }

        return $map;
    }

    /**
     * Build source => destination publish map for component (non-layout) CSS & JS assets.
     *
     * @return array<string, string>
     */
    public static function componentPublishMap(?string $packageRoot = null, ?string $targetBasePath = null): array
    {
        $instance = new self($packageRoot, $targetBasePath);
        $available = static::availableComponentAssets($instance->packageRoot);
        $map = [];

        foreach ($available['css'] as $file) {
            $map["{$instance->packageRoot}/resources/css/vibe/{$file}"] = $instance->targetResource("css/vibe/{$file}");
        }

        foreach ($available['js'] as $file) {
            $map["{$instance->packageRoot}/resources/js/vibe/{$file}"] = $instance->targetResource("js/vibe/{$file}");
        }

        return $map;
    }

    /**
     * Build source => destination publish map for a single layout style.
     * Always includes layouts/core.js so per-layout JS imports resolve cleanly.
     *
     * @return array<string, string>
     */
    public static function layoutPublishMap(string $layoutKey, ?string $packageRoot = null, ?string $targetBasePath = null): array
    {
        $instance = new self($packageRoot, $targetBasePath);
        $normalized = static::normalizeLayoutKey($layoutKey);
        $map = [];

        $layoutCore = "{$instance->packageRoot}/resources/js/vibe/layouts/core.js";
        if (is_file($layoutCore)) {
            $map[$layoutCore] = $instance->targetResource('js/vibe/layouts/core.js');
        }

        $cssSrc = "{$instance->packageRoot}/resources/css/vibe/layouts/{$normalized}.css";
        if (is_file($cssSrc)) {
            $map[$cssSrc] = $instance->targetResource("css/vibe/layouts/{$normalized}.css");
        }

        $jsSrc = "{$instance->packageRoot}/resources/js/vibe/layouts/{$normalized}.js";
        if (is_file($jsSrc)) {
            $map[$jsSrc] = $instance->targetResource("js/vibe/layouts/{$normalized}.js");
        }

        return $map;
    }

    /**
     * Normalize layout names such as 'card' (in auth context) or 'auth-card'.
     */
    public static function normalizeLayoutKey(string $layout, bool $isAuth = false): string
    {
        $clean = trim($layout);
        if ($isAuth && $clean !== '' && ! str_starts_with($clean, 'auth-')) {
            return 'auth-'.$clean;
        }

        return $clean;
    }

    /**
     * Publish core Vibe CSS, core JS, shared layouts/core.js, and public files.
     *
     * @return array<int, string>
     */
    public function publishCore(bool $force = true, bool $includePublic = true): array
    {
        $map = static::corePublishMap($this->packageRoot, $this->targetBasePath);
        if (! $includePublic) {
            unset($map["{$this->packageRoot}/public/vibe"]);
        }

        return $this->copyPublishMap($map, $force);
    }

    /**
     * Publish CSS & JS assets ONLY for the specified layout(s), plus shared layouts/core.js.
     *
     * @param  string|array<int, string>  $layouts
     * @return array<int, string>
     */
    public function publishLayout(string|array $layouts, bool $force = true): array
    {
        $list = is_string($layouts) ? [$layouts] : $layouts;
        $map = [];

        foreach ($list as $layout) {
            $layoutKey = trim((string) $layout);
            if ($layoutKey === '') {
                continue;
            }
            $map = array_merge($map, static::layoutPublishMap($layoutKey, $this->packageRoot, $this->targetBasePath));
        }

        return $this->copyPublishMap($map, $force);
    }

    /**
     * Publish CSS & JS assets for all components, or only the named components/files.
     *
     * @param  string|array<int, string>  $components
     * @return array<int, string>
     */
    public function publishComponent(string|array $components = [], bool $force = true): array
    {
        $names = is_string($components) ? [$components] : $components;
        $names = array_values(array_filter(array_map('trim', $names), static fn (string $v) => $v !== ''));

        if ($names === []) {
            return $this->copyPublishMap(static::componentPublishMap($this->packageRoot, $this->targetBasePath), $force);
        }

        $map = [];
        foreach ($names as $name) {
            $slug = (string) str($name)->slug();
            $mapped = self::COMPONENT_ASSET_MAP[$slug] ?? [];

            $cssFiles = array_unique(array_merge(["{$slug}.css"], $mapped['css'] ?? []));
            $jsFiles = array_unique(array_merge(["{$slug}.js"], $mapped['js'] ?? []));

            foreach ($cssFiles as $file) {
                $src = "{$this->packageRoot}/resources/css/vibe/{$file}";
                if (is_file($src)) {
                    $map[$src] = $this->targetResource("css/vibe/{$file}");
                }
            }

            foreach ($jsFiles as $file) {
                $src = "{$this->packageRoot}/resources/js/vibe/{$file}";
                if (is_file($src)) {
                    $map[$src] = $this->targetResource("js/vibe/{$file}");
                }
            }
        }

        return $this->copyPublishMap($map, $force);
    }

    /**
     * Detect which built-in layout styles are actively present in the application's views.
     *
     * @return array<int, string>
     */
    public function detectUsedLayouts(): array
    {
        $used = [];
        $available = static::availableLayouts($this->packageRoot);

        // 1. Panel layouts: resources/views/components/<panel>/layouts/*.blade.php
        $componentsRoot = $this->targetResource('views/components');
        if (File::isDirectory($componentsRoot)) {
            foreach (File::directories($componentsRoot) as $panelDir) {
                $layoutsDir = $panelDir.DIRECTORY_SEPARATOR.'layouts';
                if (! File::isDirectory($layoutsDir)) {
                    continue;
                }

                foreach (File::files($layoutsDir) as $file) {
                    if (! str_ends_with($file->getFilename(), '.blade.php')) {
                        continue;
                    }
                    $style = substr($file->getFilename(), 0, -strlen('.blade.php'));
                    if ($style !== 'base' && in_array($style, $available, true)) {
                        $used[] = $style;
                    }

                    $content = File::get($file->getPathname());
                    foreach ($available as $candidate) {
                        if (
                            str_contains($content, "layouts/{$candidate}.css")
                            || str_contains($content, "layouts/{$candidate}.js")
                        ) {
                            $used[] = $candidate;
                        }
                    }
                }
            }
        }

        // 2. Auth layouts: resources/views/auth/layouts/*.blade.php
        $authLayoutsDir = $this->targetResource('views/auth/layouts');
        if (File::isDirectory($authLayoutsDir)) {
            foreach (File::files($authLayoutsDir) as $file) {
                if (! str_ends_with($file->getFilename(), '.blade.php')) {
                    continue;
                }
                $variant = substr($file->getFilename(), 0, -strlen('.blade.php'));
                $key = static::normalizeLayoutKey($variant, isAuth: true);
                if (in_array($key, $available, true)) {
                    $used[] = $key;
                }
            }
        }

        $used = array_values(array_unique($used));
        sort($used);

        return $used;
    }

    /**
     * Determine whether we are executing inside the monorepo root where resources/ is the source of truth.
     */
    protected function isMonorepoSelfTarget(): bool
    {
        if ($this->targetBasePath !== null && realpath($this->targetBasePath) !== realpath(base_path())) {
            return false;
        }

        return File::isDirectory(base_path('packages/vibe/src'))
            && realpath($this->packageRoot) === realpath(base_path('packages/vibe'));
    }

    /**
     * Execute a source => destination publish map cleanly and return relative published paths.
     *
     * @param  array<string, string>  $map
     * @return array<int, string>
     */
    protected function copyPublishMap(array $map, bool $force): array
    {
        $published = [];
        $basePrefix = rtrim($this->targetBase(), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
        $isMonorepoSelf = $this->isMonorepoSelfTarget();

        foreach ($map as $src => $dest) {
            if (is_dir($src)) {
                if ($isMonorepoSelf && File::isDirectory($dest)) {
                    $published[] = str_replace('\\', '/', str_starts_with($dest, $basePrefix) ? substr($dest, strlen($basePrefix)) : $dest);

                    continue;
                }

                File::ensureDirectoryExists($dest);
                if ($force || count(File::allFiles($dest)) === 0) {
                    File::copyDirectory($src, $dest);
                }

                $published[] = str_replace('\\', '/', str_starts_with($dest, $basePrefix) ? substr($dest, strlen($basePrefix)) : $dest);

                continue;
            }

            if (! is_file($src)) {
                continue;
            }

            if ($isMonorepoSelf && File::exists($dest)) {
                $published[] = str_replace('\\', '/', str_starts_with($dest, $basePrefix) ? substr($dest, strlen($basePrefix)) : $dest);

                continue;
            }

            if ($force || ! File::exists($dest)) {
                File::ensureDirectoryExists(dirname($dest));
                File::copy($src, $dest);
            }

            $published[] = str_replace('\\', '/', str_starts_with($dest, $basePrefix) ? substr($dest, strlen($basePrefix)) : $dest);
        }

        $published = array_values(array_unique($published));
        sort($published);

        return $published;
    }
}
