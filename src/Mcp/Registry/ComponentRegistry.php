<?php

declare(strict_types=1);

namespace Teknovate\VibeUi\Mcp\Registry;

use Illuminate\Support\Facades\File;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Teknovate\VibeUi\Mcp\Parsers\BladePropParser;

class ComponentRegistry
{
    public function __construct(
        protected BladePropParser $parser,
        protected string $packageRoot,
        protected string $appBasePath,
    ) {}

    /**
     * List all discovered Vibe UI components, optionally filtered by category, query, or published state.
     *
     * @return array<int, array<string, mixed>>
     */
    public function list(?string $category = null, ?string $search = null, bool $publishedOnly = false): array
    {
        $catalog = $this->buildCatalog();
        $docsMeta = $this->parseDocsComponentReference();
        $results = [];

        foreach ($catalog as $tag => $meta) {
            $enriched = $this->mergeWithReference($meta, $docsMeta[$tag] ?? $docsMeta[$meta['group']] ?? null);

            if ($publishedOnly && ! $enriched['is_published']) {
                continue;
            }

            if ($category !== null && $category !== '' && strcasecmp($enriched['category'], $category) !== 0) {
                continue;
            }

            if ($search !== null && $search !== '') {
                $haystack = strtolower(implode(' ', [
                    $enriched['tag'],
                    $enriched['name'],
                    $enriched['category'],
                    $enriched['description'],
                    implode(' ', $enriched['subcomponents']),
                    implode(' ', array_column($enriched['props'], 'name')),
                ]));

                if (! str_contains($haystack, strtolower($search))) {
                    continue;
                }
            }

            $results[] = [
                'tag' => $enriched['tag'],
                'name' => $enriched['name'],
                'group' => $enriched['group'],
                'category' => $enriched['category'],
                'description' => $enriched['description'],
                'props_count' => count($enriched['props']),
                'subcomponents' => $enriched['subcomponents'],
                'is_published' => $enriched['is_published'],
                'has_js' => $enriched['has_js'],
                'has_css' => $enriched['has_css'],
            ];
        }

        return $results;
    }

    /**
     * Get full schema for a specific <vibe:*> component (including props, slots, subcomponents, and optional source).
     *
     * @return array<string, mixed>|null
     */
    public function get(string $name, bool $includeSource = true): ?array
    {
        $normalized = $this->normalizeTagName($name);
        if ($normalized === null) {
            return null;
        }

        $catalog = $this->buildCatalog();
        if (! isset($catalog[$normalized])) {
            return null;
        }

        $docsMeta = $this->parseDocsComponentReference();
        $meta = $catalog[$normalized];
        $entry = $this->mergeWithReference($meta, $docsMeta[$normalized] ?? $docsMeta[$meta['group']] ?? null);

        $subDetails = [];
        foreach ($entry['subcomponent_tags'] as $subTag) {
            if (isset($catalog[$subTag]) && $subTag !== $normalized) {
                $sub = $catalog[$subTag];
                $subDetails[] = [
                    'tag' => $sub['tag'],
                    'name' => $sub['name'],
                    'props' => $sub['props'],
                    'slots' => $sub['slots'],
                    'has_default_slot' => $sub['has_default_slot'],
                    'is_published' => $sub['is_published'],
                ];
            }
        }

        $result = [
            'tag' => $entry['tag'],
            'name' => $entry['name'],
            'group' => $entry['group'],
            'category' => $entry['category'],
            'description' => $entry['description'],
            'rules' => $this->componentRules($entry['group'], $entry['name']),
            'example' => $this->buildExampleSnippet($entry),
            'props' => $entry['props'],
            'slots' => $entry['slots'],
            'has_default_slot' => $entry['has_default_slot'],
            'blaze' => $entry['blaze'],
            'subcomponents' => $subDetails,
            'assets' => [
                'vite_in_blade' => $entry['vite_assets'],
                'js' => $entry['js_path'],
                'css' => $entry['css_path'],
            ],
            'source_origin' => $entry['is_published'] ? 'host_published' : 'package_default',
            'view_path' => $entry['relative_path'],
        ];

        if ($includeSource && config('vibe.mcp.include_component_source', true)) {
            $source = $this->readSafeBladeSource($entry['full_path']);
            if ($source !== null) {
                $result['source'] = $source;
            }
        }

        return $result;
    }

    /**
     * Check whether a component tag exists in the catalog (full `vibe:...` or short `button.delete`).
     */
    public function exists(string $name): bool
    {
        $normalized = $this->normalizeTagName($name);
        if ($normalized === null) {
            return false;
        }

        return isset($this->buildCatalog()[$normalized]);
    }

    /**
     * Get flat map of all tag names (`button`, `button.delete`, ...) to metadata for validation and search.
     *
     * @return array<string, array<string, mixed>>
     */
    public function allRaw(): array
    {
        return $this->buildCatalog();
    }

    /**
     * Normalize component input like `<vibe:button.delete>`, `vibe:button.delete`, or `button.delete`.
     */
    public function normalizeTagName(string $input): ?string
    {
        $trimmed = trim($input, "<> \t\n\r/");
        if (str_starts_with($trimmed, 'vibe:')) {
            $trimmed = substr($trimmed, 5);
        } elseif (str_starts_with($trimmed, 'x-vibe::')) {
            $trimmed = substr($trimmed, 8);
        }

        if ($trimmed === '' || ! preg_match('/^[a-z0-9][a-z0-9\-\.]*$/', $trimmed) || str_contains($trimmed, '..')) {
            return null;
        }

        return $trimmed;
    }

    /**
     * Scan package and host published component views, keeping host overrides on top.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function buildCatalog(): array
    {
        $packageViews = $this->packageRoot.'/resources/views/vibe';
        $hostViews = $this->appBasePath.'/resources/views/vibe';

        $files = [];
        foreach ($this->scanComponentFiles($packageViews) as $name => $path) {
            $files[$name] = ['path' => $path, 'published' => false];
        }
        foreach ($this->scanComponentFiles($hostViews) as $name => $path) {
            $files[$name] = ['path' => $path, 'published' => true];
        }

        ksort($files);

        $catalog = [];
        $groupChildren = [];

        foreach ($files as $name => $info) {
            $group = explode('.', $name)[0];
            $groupChildren[$group][] = $name;
        }

        foreach ($files as $name => $info) {
            $content = File::get($info['path']);
            $parsed = $this->parser->parse($content);
            $group = explode('.', $name)[0];

            $jsPath = $this->resolveAssetPath('js', $group);
            $cssPath = $this->resolveAssetPath('css', $group);

            $catalog[$name] = [
                'name' => $name,
                'tag' => "vibe:{$name}",
                'group' => $group,
                'props' => $parsed['props'],
                'slots' => $parsed['slots'],
                'has_default_slot' => $parsed['has_default_slot'],
                'blaze' => $parsed['blaze'],
                'vite_assets' => $parsed['assets'],
                'has_js' => $jsPath !== null,
                'has_css' => $cssPath !== null,
                'js_path' => $jsPath,
                'css_path' => $cssPath,
                'is_published' => $info['published'],
                'full_path' => $info['path'],
                'relative_path' => ltrim(str_replace($this->appBasePath.'/', '', $info['path']), '/'),
                'subcomponent_tags' => array_values(array_filter(
                    $groupChildren[$group] ?? [],
                    static fn (string $candidate): bool => $candidate !== $name
                )),
            ];
        }

        return $catalog;
    }

    /**
     * Recursively find public `<vibe:*>` Blade files mapped by dot-notation name.
     *
     * @return array<string, string>
     */
    protected function scanComponentFiles(string $baseDir): array
    {
        if (! is_dir($baseDir)) {
            return [];
        }

        $result = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relative = ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($baseDir))), '/');

            // Skip internal partials, hidden folders, and Rappasoft DataTable internal templates.
            if (
                str_starts_with($relative, 'partials/')
                || str_starts_with($relative, '_')
                || str_contains($relative, '/_')
                || str_starts_with($relative, 'datatable/components/')
                || str_starts_with($relative, 'datatable/includes/')
            ) {
                continue;
            }

            $withoutExt = substr($relative, 0, -strlen('.blade.php'));
            $segments = explode('/', $withoutExt);
            if (end($segments) === 'index') {
                array_pop($segments);
            }
            if ($segments === []) {
                continue;
            }

            $dotName = implode('.', $segments);
            $result[$dotName] = $file->getPathname();
        }

        return $result;
    }

    /**
     * Parse category and key usage notes from bundled `.agents/skills/vibeui/references/components.md`.
     *
     * @return array<string, array{category: string, notes: string, key_props: string}>
     */
    protected function parseDocsComponentReference(): array
    {
        $path = $this->packageRoot.'/.agents/skills/vibeui/references/components.md';
        if (! is_file($path)) {
            return [];
        }

        $lines = preg_split('/\R/', File::get($path)) ?: [];
        $category = 'General';
        $map = [];

        foreach ($lines as $line) {
            if (preg_match('/^##\s+(.+)$/', $line, $heading)) {
                $category = trim($heading[1]);

                continue;
            }

            if (preg_match('/^\|\s*`([^`]+)`\s*\|\s*([^|]*)\|\s*([^|]*)\|/', $line, $row)) {
                $tagsCell = $row[1];
                $keyProps = trim(str_replace('`', '', $row[2]));
                $notes = trim($row[3]);

                if (preg_match_all('/vibe:([a-z0-9\-\.]+)/', $tagsCell, $tagMatches)) {
                    foreach ($tagMatches[1] as $tagName) {
                        $map[$tagName] = [
                            'category' => $category,
                            'key_props' => $keyProps,
                            'notes' => $notes,
                        ];
                    }
                }
            }
        }

        return $map;
    }

    /**
     * @param  array<string, mixed>  $meta
     * @param  array{category: string, notes: string, key_props: string}|null  $ref
     * @return array<string, mixed>
     */
    protected function mergeWithReference(array $meta, ?array $ref): array
    {
        $subList = array_map(
            static fn (string $t): string => "vibe:{$t}",
            $meta['subcomponent_tags']
        );

        return array_merge($meta, [
            'category' => $ref['category'] ?? $this->inferCategory($meta['group']),
            'description' => $ref['notes'] ?? "Vibe UI <{$meta['tag']}> component.",
            'subcomponents' => $subList,
        ]);
    }

    protected function inferCategory(string $group): string
    {
        return match ($group) {
            'form', 'input', 'textarea', 'select', 'checkbox', 'radio', 'switch', 'range', 'date-time', 'filepond', 'editor', 'document-editor', 'dynamic-form', 'editable' => 'Forms & Inputs',
            'modal', 'sheet', 'dropdown', 'popover', 'tooltip', 'context', 'alert', 'toast', 'preview' => 'Actions, Overlays & Feedback',
            'datatable', 'table', 'list', 'grid', 'grid-list', 'pagination', 'show', 'highlight', 'todo', 'calendar', 'chat', 'stepper', 'swipe', 'slider', 'clipboard', 'chart', 'display' => 'Data, Lists & Display',
            'header', 'nav', 'breadcrumb', 'tabs', 'accordion', 'toc', 'seo' => 'Layout, Navigation & SEO',
            default => 'UI Primitives',
        };
    }

    /**
     * Highlight critical author constraints relevant to the requested component.
     *
     * @return array<int, string>
     */
    protected function componentRules(string $group, string $name): array
    {
        $rules = ["Always invoke as <vibe:{$name}> (never <x-vibe::{$name}>)."];

        if (in_array($group, ['button', 'input'], true)) {
            $rules[] = 'Never pass a `pill` prop; use class="rounded-full" instead.';
        }

        if ($group === 'form') {
            $rules[] = 'In `onSuccess` / `onError` string expressions, use `$vibe`, `data`, `response`, and `$el` rather than Alpine `$dispatch`.';
        }

        if ($group === 'editable') {
            $rules[] = 'Minimal zero-idle-DOM inline editor (Hybrid persistence): use shorthand :url + method (default PATCH) for single table cells/one-liners, wrap in <vibe:form> for multi-field cards or advanced HTTP lifecycle (auto-submits when submitless, or batch submits with submit button and maps 422 field errors), use Teknovate\\VibeUi\\DataTable\\EditableColumn::make(...) (or wire:model / wireSave + :wireParams) for Livewire/DataTable without format/label boilerplate. Omit default pencil icon (<x-slot:icon> opt-in) and use buttonless Enter/blur/Esc default (optional :actions="true").';
        }

        if ($group === 'select' && str_contains($name, 'remote')) {
            $rules[] = 'Supports custom HTTP headers (`:headers`), query params (`:params`), `credentials`, and `beforeRequest` JS hook.';
        }

        if (in_array($group, ['modal', 'sheet'], true)) {
            $rules[] = "Trigger programmatically via `\$vibe.{$group}('id').open()/.close()` or Alpine `\$dispatch('open-{$group}', 'id')`.";
        }

        if ($group === 'calendar') {
            $rules[] = 'Pass structured `events` (`id`, `title`, `start`, optional `end`, `allDay`, `category`, `color`, `location`, `description`, `url`) and `categories` (`key`, `label`, `color`); listen to `vibe:calendar-event-click` (cancelable to suppress built-in `detailModal`), `vibe:calendar-date-click`, `vibe:calendar-view-change`, and `vibe:calendar-navigate`.';
        }

        if ($group === 'chat') {
            $rules[] = 'Compose `<vibe:chat>` (`align`: `split`|`left`|`right`, `autoScroll`, `surface`) with `<vibe:chat.bubble>` (`position`, `variant`, `grouped`, `tail`, `avatar`, `name`, `role`, `time`, `edited`, `status`, `reply`, `attachments` rendered as `size-16` tiles with ImageLightbox, `reactions`), `<vibe:chat.typing>`, and `<vibe:chat.date>`; pair with `<vibe:textarea>` or `<vibe:textarea.prompt>` inside `x-slot:composer`.';
        }

        return $rules;
    }

    /**
     * Build a concise idiomatic `<vibe:*>` usage snippet based on discovered props and slots.
     *
     * @param  array<string, mixed>  $entry
     */
    protected function buildExampleSnippet(array $entry): string
    {
        $tag = $entry['tag'];
        $sampleProps = [];
        $commonOrder = ['label', 'name', 'variant', 'size', 'type', 'placeholder', 'title', 'id', 'api', 'component'];
        $propMap = [];
        foreach ($entry['props'] as $p) {
            $propMap[$p['name']] = $p;
        }

        foreach ($commonOrder as $candidate) {
            if (! isset($propMap[$candidate])) {
                continue;
            }
            $default = $propMap[$candidate]['default'];
            $value = is_string($default) && $default !== '' ? $default : match ($candidate) {
                'label' => ucfirst(str_replace(['.', '-'], ' ', $entry['name'])),
                'name' => str_replace(['.', '-'], '_', $entry['name']),
                'id' => str_replace('.', '-', $entry['name']).'-1',
                'title' => 'Example Title',
                'placeholder' => 'Enter value...',
                'api' => '/api/items',
                'component' => 'items-table',
                default => null,
            };
            if (is_string($value) && $value !== '') {
                $sampleProps[] = "{$candidate}=\"{$value}\"";
            }
            if (count($sampleProps) >= 3) {
                break;
            }
        }

        $attrString = $sampleProps !== [] ? ' '.implode(' ', $sampleProps) : '';

        if (! $entry['has_default_slot'] && $entry['slots'] === []) {
            return "<{$tag}{$attrString} />";
        }

        return "<{$tag}{$attrString}>\n    ...\n</{$tag}>";
    }

    protected function resolveAssetPath(string $type, string $group): ?string
    {
        $ext = $type === 'js' ? 'js' : 'css';
        $relative = "resources/{$type}/vibe/{$group}.{$ext}";

        if (is_file("{$this->appBasePath}/{$relative}")) {
            return $relative;
        }
        if (is_file("{$this->packageRoot}/{$relative}")) {
            return "vendor/teknovate/vibeui/{$relative}";
        }

        return null;
    }

    protected function readSafeBladeSource(string $path): ?string
    {
        $real = realpath($path);
        if ($real === false) {
            return null;
        }

        $allowedRoots = array_filter([
            realpath($this->packageRoot.'/resources/views/vibe'),
            realpath($this->appBasePath.'/resources/views/vibe'),
        ]);

        foreach ($allowedRoots as $root) {
            if (str_starts_with($real, $root.DIRECTORY_SEPARATOR)) {
                return File::get($real);
            }
        }

        return null;
    }
}
