<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class LayoutDocsCatalog
{
    /**
     * Preferred display priority for core built-in layouts.
     * Any newly added layout automatically appends alphabetically after these.
     *
     * @var array<string, int>
     */
    private const PRIORITY = [
        'sidebar' => 0,
        'sidebar-classic' => 1,
        'topbar' => 2,
    ];

    /**
     * Dynamically discover all available panel layouts from docs/layouts component templates.
     * Adding a new `<slug>.blade.php` (other than `base.blade.php`) automatically registers it here.
     *
     * @return array<int, array{
     *     slug: string,
     *     title: string,
     *     tag: string,
     *     desc: string,
     *     panel_tag: string,
     *     component: string,
     *     blade_file: string,
     *     css_file: string|null,
     *     js_file: string|null,
     *     preview_view: string|null,
     *     blade_code: string,
     *     css_code: string|null,
     *     js_code: string|null,
     *     code: string
     * }>
     */
    public static function all(?string $layoutsDir = null): array
    {
        $directory = $layoutsDir ?? resource_path('views/components/docs/layouts');

        if (! File::isDirectory($directory)) {
            return [];
        }

        $slugs = collect(File::files($directory))
            ->map(fn (\SplFileInfo $file): ?string => str_ends_with($file->getFilename(), '.blade.php')
                ? substr($file->getFilename(), 0, -strlen('.blade.php'))
                : null)
            ->filter(fn (?string $slug): bool => $slug !== null && $slug !== '' && $slug !== 'base')
            ->unique()
            ->sort(static function (string $a, string $b): int {
                $pa = self::PRIORITY[$a] ?? PHP_INT_MAX;
                $pb = self::PRIORITY[$b] ?? PHP_INT_MAX;

                return $pa === $pb ? strcmp($a, $b) : ($pa <=> $pb);
            })
            ->values();

        return $slugs->map(static function (string $slug) use ($directory): array {
            $titleKey = "docs/layouts.catalog.{$slug}.title";
            $tagKey = "docs/layouts.catalog.{$slug}.tag";
            $descKey = "docs/layouts.catalog.{$slug}.desc";

            $title = Lang::has($titleKey) ? (string) __($titleKey) : Str::headline($slug);
            $tag = Lang::has($tagKey) ? (string) __($tagKey) : ".layout-{$slug}";
            $desc = Lang::has($descKey)
                ? (string) __($descKey)
                : (string) __('docs/layouts.catalog_fallback_desc', ['slug' => $slug]);

            $bladeAbs = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "{$slug}.blade.php";
            $basePrefix = rtrim(base_path(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
            $bladeFile = str_starts_with($bladeAbs, $basePrefix)
                ? str_replace(DIRECTORY_SEPARATOR, '/', substr($bladeAbs, strlen($basePrefix)))
                : "resources/views/components/docs/layouts/{$slug}.blade.php";
            $bladeCode = File::exists($bladeAbs) ? (string) File::get($bladeAbs) : '';

            $cssRel = "resources/css/vibe/layouts/{$slug}.css";
            $jsRel = "resources/js/vibe/layouts/{$slug}.js";
            $hasCss = File::exists(base_path($cssRel));
            $hasJs = File::exists(base_path($jsRel));
            $previewView = "docs.layouts.previews.{$slug}";

            return [
                'slug' => $slug,
                'title' => $title,
                'tag' => $tag,
                'desc' => $desc,
                'panel_tag' => "<x-panel.layouts.{$slug}>",
                'component' => "docs.layouts.{$slug}",
                'blade_file' => $bladeFile,
                'css_file' => $hasCss ? $cssRel : null,
                'js_file' => $hasJs ? $jsRel : null,
                'preview_view' => View::exists($previewView) ? $previewView : null,
                'blade_code' => $bladeCode,
                'css_code' => $hasCss ? (string) File::get(base_path($cssRel)) : null,
                'js_code' => $hasJs ? (string) File::get(base_path($jsRel)) : null,
                'code' => $bladeCode,
            ];
        })->all();
    }

    /**
     * Ordered list of discovered layout slugs.
     *
     * @return array<int, string>
     */
    public static function slugs(?string $layoutsDir = null): array
    {
        return array_column(self::all($layoutsDir), 'slug');
    }

    /**
     * Look up a single layout entry by slug.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $slug, ?string $layoutsDir = null): ?array
    {
        foreach (self::all($layoutsDir) as $entry) {
            if ($entry['slug'] === $slug) {
                return $entry;
            }
        }

        return null;
    }
}
