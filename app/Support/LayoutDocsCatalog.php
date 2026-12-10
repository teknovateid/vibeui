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
     *     css_file: string|null,
     *     js_file: string|null,
     *     preview_view: string|null,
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

        return $slugs->map(static function (string $slug): array {
            $titleKey = "docs/layouts.catalog.{$slug}.title";
            $tagKey = "docs/layouts.catalog.{$slug}.tag";
            $descKey = "docs/layouts.catalog.{$slug}.desc";

            $title = Lang::has($titleKey) ? (string) __($titleKey) : Str::headline($slug);
            $tag = Lang::has($tagKey) ? (string) __($tagKey) : ".layout-{$slug}";
            $desc = Lang::has($descKey)
                ? (string) __($descKey)
                : (string) __('docs/layouts.catalog_fallback_desc', ['slug' => $slug]);

            $cssRel = "resources/css/vibe/layouts/{$slug}.css";
            $jsRel = "resources/js/vibe/layouts/{$slug}.js";
            $previewView = "docs.layouts.previews.{$slug}";

            return [
                'slug' => $slug,
                'title' => $title,
                'tag' => $tag,
                'desc' => $desc,
                'panel_tag' => "<x-panel.layouts.{$slug}>",
                'component' => "docs.layouts.{$slug}",
                'css_file' => File::exists(base_path($cssRel)) ? $cssRel : null,
                'js_file' => File::exists(base_path($jsRel)) ? $jsRel : null,
                'preview_view' => View::exists($previewView) ? $previewView : null,
                'code' => self::usageSnippet($slug, $title),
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

    private static function usageSnippet(string $slug, string $title): string
    {
        return match ($slug) {
            'sidebar' => <<<'BLADE'
<x-panel.layouts.sidebar
    shell="inset"
    sidebarBehavior="minify"
    :sidebarSize="260"
    :sidebarResizable="true"
>
    <x-slot:brand>Vibe Cloud</x-slot:brand>
    <x-slot:headerActions>
        <vibe:button variant="secondary" size="xs">Deploy</vibe:button>
    </x-slot:headerActions>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <vibe:stat label="MRR Growth" value="$48.2k" trend="up" delta="+14.2%" />
        <vibe:stat label="Active Teams" value="1,284" />
        <vibe:stat label="SLA Uptime" value="99.98%" />
    </div>
</x-panel.layouts.sidebar>
BLADE,
            'sidebar-classic' => <<<'BLADE'
<x-panel.layouts.sidebar-classic
    shell="flush"
    headerVariant="default"
    :sticky="false"
    navVariant="line"
    navDensity="compact"
    :navIndicator="true"
>
    <x-slot:brand>Admin Core</x-slot:brand>
    <vibe:card>
        <vibe:card.header>
            <vibe:card.title>Classic Admin Workspace</vibe:card.title>
        </vibe:card.header>
        <vibe:card.content>{{ $slot }}</vibe:card.content>
    </vibe:card>
</x-panel.layouts.sidebar-classic>
BLADE,
            'topbar' => <<<'BLADE'
<x-panel.layouts.topbar
    :sticky="true"
    collapseMode="auto"
    :hoverPreview="true"
    containerMaxWidth="1600px"
>
    <x-slot:brand>Vibe Cloud</x-slot:brand>
    <x-slot:subHeader>
        <span class="text-xs text-muted-foreground">Environment: Production</span>
    </x-slot:subHeader>

    {{ $slot }}

    <x-slot:footer>© {{ date('Y') }} Vibe UI Portal</x-slot:footer>
</x-panel.layouts.topbar>
BLADE,
            default => <<<BLADE
<x-panel.layouts.{$slug}>
    <x-slot:brand>{$title}</x-slot:brand>

    <vibe:card>
        <vibe:card.header>
            <vibe:card.title>{$title}</vibe:card.title>
        </vibe:card.header>
        <vibe:card.content>{{ \$slot }}</vibe:card.content>
    </vibe:card>
</x-panel.layouts.{$slug}>
BLADE,
        };
    }
}
