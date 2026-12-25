<?php

declare(strict_types=1);

namespace App\Support;

use App\Support\ReactDocs\DemoSourceExtractor;
use App\Support\ReactDocs\FoundationsDocs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Teknovate\VibeUi\Vibe;

/**
 * Serializes localized page specs, navigation, search catalog, breadcrumbs,
 * and pagination into JSON payloads consumed by resources/js/react-docs.tsx.
 */
final class ReactDocsPayload
{
    /**
     * Resolve payload for the currently matched Laravel route.
     *
     * @return array<string, mixed>
     */
    public static function forCurrentRequest(Request $request): array
    {
        $route = $request->route();
        $routeName = (string) ($route?->getName() ?? 'docs.react.index');
        $style = $route?->parameter('style');
        $pageKey = $route?->parameter('pageKey');

        return self::forRoute(
            routeName: $routeName,
            style: is_string($style) ? $style : null,
            pageKey: is_string($pageKey) ? $pageKey : null,
            embed: $request->boolean('embed'),
        );
    }

    /**
     * Resolve payload from an internal SPA path such as /docs/react/button.
     *
     * @return array<string, mixed>
     */
    public static function forPath(string $rawPath): array
    {
        $parsed = parse_url($rawPath);
        $path = '/' . ltrim((string) ($parsed['path'] ?? '/docs/react'), '/');
        $queryString = (string) ($parsed['query'] ?? '');
        parse_str($queryString, $queryParams);

        abort_unless($path === '/docs/react' || str_starts_with($path, '/docs/react/'), 404);

        try {
            $syntheticRequest = Request::create($path . ($queryString !== '' ? '?' . $queryString : ''), 'GET');
            $matchedRoute = Route::getRoutes()->match($syntheticRequest);
        } catch (\Throwable) {
            abort(404);
        }

        $routeName = (string) ($matchedRoute->getName() ?? '');
        abort_unless($routeName !== '' && str_starts_with($routeName, 'docs.react.') && $routeName !== 'docs.react.payload', 404);

        $style = $matchedRoute->parameter('style');
        $pageKey = $matchedRoute->parameter('pageKey');

        return self::forRoute(
            routeName: $routeName,
            style: is_string($style) ? $style : null,
            pageKey: is_string($pageKey) ? $pageKey : null,
            embed: filter_var($queryParams['embed'] ?? false, FILTER_VALIDATE_BOOLEAN),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function forRoute(
        string $routeName,
        ?string $style = null,
        ?string $pageKey = null,
        bool $embed = false,
    ): array {
        $foundationKey = FoundationsDocs::keyForRoute($routeName);

        if ($routeName === 'docs.react.layouts.demo') {
            $page = self::buildLayoutDemoPage($style ?? 'sidebar', $embed);
            $breadcrumbs = [
                ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
                ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.react.index', [], false)],
                ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index', [], false)],
                ['name' => __('docs/react.nav.layouts'), 'url' => route('docs.react.layouts', [], false)],
                ['name' => $page['title'], 'url' => route('docs.react.layouts.demo', ['style' => $page['style']], false)],
            ];
            $adjacent = ['prev' => null, 'next' => null];
        } elseif ($foundationKey !== null) {
            $page = self::hydrateDemoCodes(FoundationsDocs::build($foundationKey));
            $breadcrumbs = self::foundationBreadcrumbs($routeName, $foundationKey, $page['title']);
            $adjacent = self::formatAdjacent(DocsCatalog::adjacent($routeName));
        } else {
            $resolvedKey = $pageKey ?: self::componentKeyByRoute($routeName);
            abort_if($resolvedKey === null, 404);

            $page = self::buildComponentPage($resolvedKey);
            $groupLabel = __('docs/react.groups.' . $page['groupKey']);
            $breadcrumbs = [
                ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
                ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.react.index', [], false)],
                ['name' => $groupLabel, 'url' => route('docs.react.index', [], false) . '#catalog'],
                ['name' => $page['title'], 'url' => route($page['route'], [], false)],
            ];
            $adjacent = self::formatAdjacent(DocsCatalog::adjacent($page['route']));
        }

        $locale = app()->getLocale();
        $resolvedPath = $routeName === 'docs.react.layouts.demo'
            ? route('docs.react.layouts.demo', array_filter(['style' => $page['style'] ?? 'sidebar', 'embed' => $embed ? 1 : null]), false)
            : route($routeName, [], false);

        return [
            'route' => $routeName,
            'path' => $resolvedPath,
            'locale' => $locale,
            'locales' => [
                ['code' => 'id', 'label' => 'ID', 'url' => route('locale.switch', 'id', false)],
                ['code' => 'en', 'label' => 'EN', 'url' => route('locale.switch', 'en', false)],
            ],
            'bladeHomeUrl' => route('docs.index', [], false),
            'reactHomeUrl' => route('docs.react.index', [], false),
            'payloadEndpoint' => route('docs.react.payload', [], false),
            'vibeVersion' => Vibe::version(),
            'sounds' => [
                'alert' => Vibe::resolveSound('alert'),
                'toast' => Vibe::resolveSound('toast'),
            ],
            'ui' => self::uiStrings(),
            'navigation' => self::navigation($routeName),
            'searchIndex' => self::searchIndex(),
            'breadcrumbs' => $breadcrumbs,
            'adjacent' => $adjacent,
            'page' => $page,
        ];
    }

    private static function componentKeyByRoute(string $routeName): ?string
    {
        foreach (ReactDocsRegistry::allComponents() as $key => $spec) {
            if (($spec['route'] ?? null) === $routeName) {
                return $key;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private static function buildLayoutDemoPage(string $style, bool $embed): array
    {
        $allowed = ['sidebar', 'sidebar-classic', 'topbar'];
        $resolvedStyle = in_array($style, $allowed, true) ? $style : 'sidebar';
        $demos = FoundationsDocs::layoutDemos();
        $styleTitle = match ($resolvedStyle) {
            'topbar' => 'TopbarLayout',
            'sidebar-classic' => 'SidebarClassicLayout',
            default => 'SidebarLayout',
        };

        return [
            'kind' => 'layout-demo',
            'key' => 'layout-demo',
            'style' => $resolvedStyle,
            'embed' => $embed,
            'title' => __('docs/layouts.demo.title') . ' — ' . $styleTitle,
            'heading' => __('docs/layouts.demo.title'),
            'subtitle' => __('docs/layouts.demo.subtitle', ['style' => $resolvedStyle]),
            'switchHint' => __('docs/layouts.demo.switch_hint'),
            'backToDocsLabel' => __('docs/layouts.demo.back_to_docs'),
            'docsUrl' => route('docs.react.layouts', [], false),
            'sampleCardTitle' => __('docs/react.pages.layouts.demo_card_title'),
            'sampleCardDesc' => __('docs/react.pages.layouts.demo_card_desc'),
            'description' => __('docs/react.pages.layouts.demo_card_desc'),
            'demoStrings' => __('docs/react.pages.layouts.demo_ui'),
            'options' => array_map(static fn (array $item): array => [
                'slug' => $item['slug'],
                'title' => $item['title'],
                'url' => route('docs.react.layouts.demo', array_filter([
                    'style' => $item['slug'],
                    'embed' => $embed ? 1 : null,
                ]), false),
            ], $demos),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function buildComponentPage(string $pageKey): array
    {
        $spec = ReactDocsRegistry::component($pageKey);
        $routeName = $spec['route'];
        $groupLabel = __('docs/react.groups.' . $spec['groupKey']);
        $title = __('docs/react.components.' . $pageKey . '.title');
        $description = __('docs/react.components.' . $pageKey . '.description');
        $secondaryBadge = $spec['secondaryBadge'] ?? ('<' . str_replace(' ', '', $title) . '>');
        $installSlug = array_key_exists('installSlug', $spec) ? $spec['installSlug'] : $pageKey;

        $resolvePropRows = static function (array $rows): array {
            return array_map(static function (array $row): array {
                $lastIdx = count($row) - 1;
                if ($lastIdx >= 0 && is_string($row[$lastIdx]) && (str_starts_with($row[$lastIdx], 'components.') || str_starts_with($row[$lastIdx], 'pages.'))) {
                    $row[$lastIdx] = __('docs/react.' . $row[$lastIdx]);
                }

                return $row;
            }, $rows);
        };

        $callout = null;
        if (! empty($spec['callout'])) {
            $callout = [
                'variant' => $spec['callout']['variant'] ?? 'info',
                'title' => ! empty($spec['callout']['titleKey'])
                    ? __('docs/react.' . $spec['callout']['titleKey'])
                    : ($spec['callout']['title'] ?? null),
                'body' => ! empty($spec['callout']['bodyKey'])
                    ? __('docs/react.' . $spec['callout']['bodyKey'])
                    : ($spec['callout']['body'] ?? ''),
            ];
        }

        $heroPreview = null;
        if (! empty($spec['heroPreview'])) {
            $hp = $spec['heroPreview'];
            $heroPreview = [
                'id' => $hp['id'] ?? null,
                'demo' => $hp['demo'],
                'code' => DemoSourceExtractor::forDemo($hp['demo']) ?? $hp['code'],
                'title' => ! empty($hp['titleKey'])
                    ? __('docs/react.' . $hp['titleKey'])
                    : ($hp['title'] ?? __('docs/react.pages.common.hero_preview_title', ['title' => $title])),
                'center' => $hp['center'] ?? true,
                'minHeight' => $hp['minHeight'] ?? '180px',
            ];
        }

        $usage = null;
        if (! empty($spec['usage'])) {
            $usageSpec = $spec['usage'];
            $usage = [
                'id' => 'usage',
                'title' => __('docs/react.pages.common.usage_title'),
                'description' => ! empty($usageSpec['descKey'])
                    ? __('docs/react.' . $usageSpec['descKey'])
                    : ($usageSpec['description'] ?? null),
                'language' => $usageSpec['language'] ?? 'tsx',
                'codeTitle' => ! empty($usageSpec['titleKey'])
                    ? __('docs/react.' . $usageSpec['titleKey'])
                    : ($usageSpec['title'] ?? __('docs/react.pages.common.usage_code_title')),
                'code' => $usageSpec['code'],
            ];
        }

        $sections = [];
        foreach ($spec['sections'] as $section) {
            $sectionCallout = null;
            if (! empty($section['callout'])) {
                $sc = $section['callout'];
                $sectionCallout = [
                    'variant' => $sc['variant'] ?? 'info',
                    'title' => ! empty($sc['titleKey']) ? __('docs/react.' . $sc['titleKey']) : ($sc['title'] ?? null),
                    'body' => ! empty($sc['bodyKey']) ? __('docs/react.' . $sc['bodyKey']) : ($sc['body'] ?? ''),
                ];
            }

            $previews = [];
            if (! empty($section['previews'])) {
                foreach ($section['previews'] as $preview) {
                    $previews[] = [
                        'id' => $preview['id'] ?? null,
                        'demo' => $preview['demo'],
                        'code' => DemoSourceExtractor::forDemo($preview['demo']) ?? $preview['code'],
                        'title' => ! empty($preview['titleKey'])
                            ? __('docs/react.' . $preview['titleKey'])
                            : ($preview['title'] ?? __('docs/react.pages.common.live_preview')),
                        'center' => $preview['center'] ?? ($section['center'] ?? true),
                        'minHeight' => $preview['minHeight'] ?? ($section['minHeight'] ?? '180px'),
                    ];
                }
            } elseif (! empty($section['demo'])) {
                $previews[] = [
                    'id' => $section['previewId'] ?? null,
                    'demo' => $section['demo'],
                    'code' => DemoSourceExtractor::forDemo($section['demo']) ?? $section['code'],
                    'title' => ! empty($section['previewTitleKey'])
                        ? __('docs/react.' . $section['previewTitleKey'])
                        : ($section['previewTitle'] ?? __('docs/react.pages.common.live_preview')),
                    'center' => $section['center'] ?? true,
                    'minHeight' => $section['minHeight'] ?? '180px',
                ];
            }

            $highlights = [];
            if (! empty($section['highlights'])) {
                foreach ($section['highlights'] as $hl) {
                    $highlights[] = [
                        'caption' => ! empty($hl['captionKey'])
                            ? __('docs/react.' . $hl['captionKey'])
                            : ($hl['caption'] ?? null),
                        'language' => $hl['language'] ?? 'tsx',
                        'title' => ! empty($hl['titleKey'])
                            ? __('docs/react.' . $hl['titleKey'])
                            : ($hl['title'] ?? null),
                        'lineNumbers' => (bool) ($hl['lineNumbers'] ?? false),
                        'maxHeight' => $hl['maxHeight'] ?? null,
                        'code' => $hl['code'],
                    ];
                }
            } elseif (! empty($section['highlight'])) {
                $hl = $section['highlight'];
                $highlights[] = [
                    'caption' => null,
                    'language' => $hl['language'] ?? 'tsx',
                    'title' => ! empty($hl['titleKey'])
                        ? __('docs/react.' . $hl['titleKey'])
                        : ($hl['title'] ?? null),
                    'lineNumbers' => (bool) ($hl['lineNumbers'] ?? false),
                    'maxHeight' => $hl['maxHeight'] ?? null,
                    'code' => $hl['code'],
                ];
            }

            $codeTabs = [];
            foreach ($section['codeTabs'] ?? [] as $idx => $ct) {
                $codeTabs[] = [
                    'id' => $ct['id'] ?? ('tab-' . $idx),
                    'label' => ! empty($ct['labelKey']) ? __('docs/react.' . $ct['labelKey']) : ($ct['label'] ?? 'Tab'),
                    'caption' => ! empty($ct['captionKey']) ? __('docs/react.' . $ct['captionKey']) : ($ct['caption'] ?? null),
                    'title' => ! empty($ct['titleKey']) ? __('docs/react.' . $ct['titleKey']) : ($ct['title'] ?? null),
                    'language' => $ct['language'] ?? 'tsx',
                    'lineNumbers' => (bool) ($ct['lineNumbers'] ?? false),
                    'maxHeight' => $ct['maxHeight'] ?? '380px',
                    'code' => $ct['code'],
                ];
            }

            $sectionTables = [];
            foreach ($section['tables'] ?? [] as $tIdx => $tbl) {
                $sectionTables[] = [
                    'id' => $tbl['id'] ?? ($section['id'] . '-table-' . $tIdx),
                    'title' => ! empty($tbl['titleKey']) ? __('docs/react.' . $tbl['titleKey']) : ($tbl['title'] ?? null),
                    'description' => ! empty($tbl['descKey']) ? __('docs/react.' . $tbl['descKey']) : ($tbl['description'] ?? null),
                    'mode' => $tbl['mode'] ?? 'props',
                    'headers' => ! empty($tbl['headersKey']) ? __('docs/react.' . $tbl['headersKey']) : ($tbl['headers'] ?? null),
                    'items' => $resolvePropRows($tbl['items'] ?? []),
                ];
            }

            $sections[] = [
                'id' => $section['id'],
                'title' => ! empty($section['titleKey']) ? __('docs/react.' . $section['titleKey']) : ($section['title'] ?? ''),
                'description' => ! empty($section['descKey']) ? __('docs/react.' . $section['descKey']) : ($section['description'] ?? null),
                'divider' => true,
                'callout' => $sectionCallout,
                'previews' => $previews,
                'codeTabs' => $codeTabs,
                'highlights' => $highlights,
                'tables' => $sectionTables,
            ];
        }

        $apiReference = null;
        if (! empty($spec['props']) || ! empty($spec['propGroups'])) {
            $tables = [];
            if (! empty($spec['props'])) {
                $mainPropsTitle = ! empty($spec['propsTitleKey'])
                    ? __('docs/react.' . $spec['propsTitleKey'])
                    : __('docs/react.pages.common.main_props_title', ['component' => $secondaryBadge]);
                $tables[] = [
                    'id' => 'api-' . $pageKey,
                    'title' => $mainPropsTitle,
                    'description' => null,
                    'mode' => 'props',
                    'headers' => null,
                    'items' => $resolvePropRows($spec['props']),
                ];
            }

            foreach ($spec['propGroups'] ?? [] as $group) {
                $tables[] = [
                    'id' => $group['id'],
                    'title' => ! empty($group['titleKey']) ? __('docs/react.' . $group['titleKey']) : ($group['title'] ?? ''),
                    'description' => ! empty($group['descKey']) ? __('docs/react.' . $group['descKey']) : ($group['description'] ?? null),
                    'mode' => $group['mode'] ?? 'props',
                    'headers' => ! empty($group['headersKey']) ? __('docs/react.' . $group['headersKey']) : ($group['headers'] ?? null),
                    'items' => $resolvePropRows($group['items']),
                ];
            }

            $apiReference = [
                'id' => 'api-reference',
                'title' => __('docs/react.pages.common.api_title'),
                'description' => ! empty($spec['propsDescKey'])
                    ? __('docs/react.' . $spec['propsDescKey'])
                    : __('docs/react.pages.common.api_desc', ['component' => $secondaryBadge]),
                'tables' => $tables,
            ];
        }

        return [
            'kind' => 'component',
            'key' => $pageKey,
            'route' => $routeName,
            'groupKey' => $spec['groupKey'],
            'title' => $title,
            'description' => $description,
            'hero' => [
                'badge' => __('docs/react.pages.badge'),
                'badgeVariant' => 'primary',
                'secondaryBadge' => $secondaryBadge,
                'group' => $groupLabel,
                'title' => $title,
                'description' => $description,
            ],
            'callout' => $callout,
            'heroPreview' => $heroPreview,
            'installation' => ($installSlug !== false && $installSlug !== null) ? [
                'id' => 'installation',
                'title' => __('docs/react.pages.common.installation_title'),
                'description' => __('docs/react.pages.common.installation_desc', ['component' => $secondaryBadge]),
                'command' => 'npx vibe add ' . $installSlug,
            ] : null,
            'usage' => $usage,
            'sections' => $sections,
            'apiReference' => $apiReference,
        ];
    }

    /**
     * @return array<int, array{name: string, url: string}>
     */
    private static function foundationBreadcrumbs(string $routeName, string $key, string $title): array
    {
        if ($routeName === 'docs.react.index') {
            return [
                ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
                ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.react.index', [], false)],
                ['name' => $title, 'url' => route('docs.react.index', [], false)],
            ];
        }

        return [
            ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
            ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.react.index', [], false)],
            ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index', [], false)],
            ['name' => __('docs/react.nav.' . ($key === 'overview' ? 'overview' : $key)), 'url' => route($routeName, [], false)],
        ];
    }

    /**
     * @param  array{prev: ?array<string, mixed>, next: ?array<string, mixed>}  $adjacent
     * @return array{prev: ?array<string, mixed>, next: ?array<string, mixed>}
     */
    private static function formatAdjacent(array $adjacent): array
    {
        $mapItem = static function (?array $item): ?array {
            if (! $item || empty($item['route']) || ! Route::has($item['route'])) {
                return null;
            }

            return [
                'route' => $item['route'],
                'url' => route($item['route'], $item['params'] ?? [], false),
                'label' => isset($item['label_key']) ? __($item['label_key']) : ($item['label'] ?? ''),
                'tag' => $item['tag'] ?? null,
            ];
        };

        return [
            'prev' => $mapItem($adjacent['prev']),
            'next' => $mapItem($adjacent['next']),
        ];
    }

    /**
     * Structured navigation tree matching react-nav-items.blade.php exactly.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function navigation(string $activeRoute): array
    {
        $getStarted = [
            ['route' => 'docs.react.index', 'icon' => 'overview', 'label' => __('docs/react.nav.overview')],
            ['route' => 'docs.react.installation', 'icon' => 'installation', 'label' => __('docs/react.nav.installation')],
            ['route' => 'docs.react.directories', 'icon' => 'directories', 'label' => __('docs/react.nav.directories')],
            ['route' => 'docs.react.layouts', 'icon' => 'layouts', 'label' => __('docs/react.nav.layouts')],
            ['route' => 'docs.react.pages', 'icon' => 'pages', 'label' => __('docs/react.nav.pages')],
            ['route' => 'docs.react.design_system', 'icon' => 'design_system', 'label' => __('docs/react.nav.design_system')],
            ['route' => 'docs.react.typography', 'icon' => 'typography', 'label' => __('docs/react.nav.typography')],
            ['route' => 'docs.react.theming', 'icon' => 'theming', 'label' => __('docs/react.nav.theming')],
            ['route' => 'docs.react.ai', 'icon' => 'ai', 'label' => __('docs/react.nav.ai')],
            ['route' => 'docs.react.shortcut', 'icon' => 'shortcut', 'label' => __('docs/react.nav.shortcut')],
            ['route' => 'docs.react.sound', 'icon' => 'sound', 'label' => __('docs/react.nav.sound')],
            ['route' => 'docs.react.motion', 'icon' => 'motion', 'label' => __('docs/react.nav.motion')],
        ];

        $mapUrl = static fn (array $item): array => [
            'route' => $item['route'],
            'url' => route($item['route'], [], false),
            'icon' => $item['icon'],
            'label' => $item['label'],
            'active' => $item['route'] === $activeRoute,
        ];

        $componentGroups = [
            'display' => [
                'icon' => 'display_group',
                'label' => __('docs/react.component_groups.display'),
                'routes' => [
                    'docs.react.badge.index' => 'badge',
                    'docs.react.avatar.index' => 'avatar',
                    'docs.react.image.index' => 'image',
                    'docs.react.slider.index' => 'slider',
                    'docs.react.skeleton.index' => 'skeleton',
                    'docs.react.empty.index' => 'empty',
                    'docs.react.list.index' => 'list',
                    'docs.react.table.index' => 'table',
                    'docs.react.datatable.index' => 'datatable',
                    'docs.react.pagination.index' => 'pagination',
                    'docs.react.stat.index' => 'stat',
                    'docs.react.toc.index' => 'toc',
                    'docs.react.show.index' => 'show',
                    'docs.react.todo.index' => 'todo',
                    'docs.react.calendar.index' => 'calendar',
                    'docs.react.chat.index' => 'chat',
                    'docs.react.clipboard.index' => 'clipboard',
                    'docs.react.display.qrcode' => 'qrcode',
                ],
            ],
            'input' => [
                'icon' => 'input_group',
                'label' => __('docs/react.component_groups.input'),
                'routes' => [
                    'docs.react.form' => 'form',
                    'docs.react.input.index' => 'input',
                    'docs.react.input.otp' => 'input-otp',
                    'docs.react.input.currency' => 'input-currency',
                    'docs.react.input.number' => 'input-number',
                    'docs.react.input.phone' => 'input-phone',
                    'docs.react.input.quantity' => 'input-quantity',
                    'docs.react.input.generate' => 'input-generate',
                    'docs.react.input.multiple' => 'input-multiple',
                    'docs.react.input.file' => 'input-file',
                    'docs.react.textarea.index' => 'textarea',
                    'docs.react.select.index' => 'select',
                    'docs.react.checkbox.index' => 'checkbox',
                    'docs.react.radio.index' => 'radio',
                    'docs.react.switch.index' => 'switch',
                    'docs.react.range.index' => 'range',
                    'docs.react.date-time.index' => 'date-time',
                    'docs.react.dynamic-form.index' => 'dynamic-form',
                    'docs.react.editable.index' => 'editable',
                    'docs.react.button.index' => 'button',
                    'docs.react.swipe.index' => 'swipe',
                ],
            ],
            'layout' => [
                'icon' => 'layout_group',
                'label' => __('docs/react.component_groups.layout'),
                'routes' => [
                    'docs.react.card.index' => 'card',
                    'docs.react.separator.index' => 'separator',
                    'docs.react.grid.index' => 'grid',
                    'docs.react.grid-list.index' => 'grid-list',
                    'docs.react.header.index' => 'header',
                    'docs.react.nav.index' => 'nav',
                    'docs.react.breadcrumb.index' => 'breadcrumb',
                    'docs.react.tabs.index' => 'tabs',
                    'docs.react.accordion.index' => 'accordion',
                    'docs.react.stepper.index' => 'stepper',
                ],
            ],
            'overlay' => [
                'icon' => 'overlay_group',
                'label' => __('docs/react.component_groups.overlay'),
                'routes' => [
                    'docs.react.modal.index' => 'modal',
                    'docs.react.sheet.index' => 'sheet',
                    'docs.react.dropdown.index' => 'dropdown',
                    'docs.react.popover.index' => 'popover',
                    'docs.react.tooltip.index' => 'tooltip',
                    'docs.react.context.index' => 'context',
                    'docs.react.alert.index' => 'alert',
                    'docs.react.toast.index' => 'toast',
                ],
            ],
            'external' => [
                'icon' => 'external_group',
                'label' => __('docs/react.component_groups.external'),
                'routes' => [
                    'docs.react.highlight.index' => 'highlight',
                    'docs.react.chart.index' => 'chart',
                    'docs.react.document-editor.index' => 'document-editor',
                ],
            ],
        ];

        $componentItems = [];
        foreach ($componentGroups as $group) {
            $children = [];
            foreach ($group['routes'] as $routeName => $labelKey) {
                $children[] = [
                    'route' => $routeName,
                    'url' => route($routeName, [], false),
                    'label' => __('docs/react.nav.' . $labelKey),
                    'active' => $routeName === $activeRoute,
                ];
            }

            $componentItems[] = [
                'kind' => 'group',
                'icon' => $group['icon'],
                'label' => $group['label'],
                'active' => array_key_exists($activeRoute, $group['routes']),
                'items' => $children,
            ];
        }

        return [
            [
                'key' => 'get_started',
                'title' => __('docs/react.groups.get_started'),
                'items' => array_map($mapUrl, $getStarted),
            ],
            [
                'key' => 'components',
                'title' => __('docs/react.groups.components'),
                'items' => $componentItems,
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function searchIndex(): array
    {
        return array_map(static function (array $entry): array {
            $groupKey = $entry['group'];

            return [
                'route' => $entry['route'],
                'url' => route($entry['route'], $entry['params'] ?? [], false),
                'label' => __($entry['label_key']),
                'description' => isset($entry['desc_key']) ? __($entry['desc_key']) : '',
                'group' => $groupKey,
                'groupLabel' => __('docs/react.groups.' . $groupKey),
                'tag' => $entry['tag'] ?? null,
            ];
        }, DocsCatalog::react());
    }

    /**
     * @return array<string, mixed>
     */
    private static function uiStrings(): array
    {
        return [
            'home' => __('docs/common.home'),
            'docs' => __('docs/common.docs'),
            'components' => __('docs/common.components'),
            'previous' => __('docs/common.previous'),
            'next' => __('docs/common.next'),
            'language' => __('docs/common.language'),
            'copyLink' => __('docs/common.copy_link'),
            'table' => __('docs/common.table'),
            'preview' => array_merge(__('vibe/preview'), [
                'renderError' => __('docs/react.pages.preview.render_error'),
                'demoMissing' => __('docs/react.pages.preview.demo_missing'),
                'iframeTitle' => __('docs/react.pages.preview.iframe_title'),
            ]),
            'openLiveDemo' => __('docs/layouts.catalog_section.preview_demo'),
            'tocTitle' => __('vibe/toc.title'),
            'searchPlaceholder' => __('docs/react.pages.overview.search_placeholder'),
            'searchEmptyTitle' => __('docs/search.no_results.title'),
            'shell' => [
                'stackLabel' => __('docs/react.pages.shell.stack_label'),
                'stackBlade' => __('docs/react.pages.shell.stack_blade'),
                'stackReact' => __('docs/react.pages.shell.stack_react'),
                'openMenu' => __('docs/react.pages.shell.open_menu'),
                'searchButtonAria' => __('docs/react.pages.shell.search_button_aria'),
                'searchButtonLabel' => __('docs/react.pages.shell.search_button_label'),
                'notifications' => __('docs/react.pages.shell.notifications'),
                'profile' => __('docs/react.pages.shell.profile'),
                'themeToggle' => __('docs/react.pages.shell.theme_toggle'),
                'collapseSidebar' => __('docs/react.pages.shell.collapse_sidebar'),
                'expandSidebar' => __('docs/react.pages.shell.expand_sidebar'),
                'resizeSidebar' => __('docs/react.pages.shell.resize_sidebar'),
                'pinned' => __('vibe/nav.pinned'),
                'pin' => __('vibe/nav.pin'),
                'unpin' => __('vibe/nav.unpin'),
                'proBadge' => __('docs/react.pages.shell.pro_badge'),
                'home' => __('docs/sidebar.profile.home'),
                'layouts' => __('docs/react.nav.layouts'),
                'theming' => __('docs/react.nav.theming'),
                'shortcut' => __('docs/react.nav.shortcut'),
                'settings' => __('docs/sidebar.profile.settings'),
                'darkMode' => __('docs/search.actions.theme_title'),
            ],
            'searchModal' => [
                'title' => __('docs/react.pages.search_modal.title'),
                'clear' => __('docs/react.pages.search_modal.clear'),
                'filterAria' => __('docs/react.pages.search_modal.filter_aria'),
                'pin' => __('docs/react.pages.search_modal.pin'),
                'unpin' => __('docs/react.pages.search_modal.unpin'),
                'tagReset' => __('docs/react.pages.search_modal.tag_reset'),
                'tagTheme' => __('docs/react.pages.search_modal.tag_theme'),
                'emptyDesc' => __('docs/react.pages.search_modal.empty_desc'),
                'emptyHint' => __('docs/react.pages.search_modal.empty_hint'),
                'clearHistoryToast' => __('docs/search.actions.clear_history_toast'),
                'filters' => __('docs/search.filters'),
                'categories' => __('docs/search.categories'),
                'sections' => __('docs/react.pages.search_modal.sections'),
                'footer' => __('docs/search.footer'),
                'actions' => [
                    'themeTitle' => __('docs/search.actions.theme_title'),
                    'themeSubtitle' => __('docs/search.actions.theme_subtitle'),
                    'switchLangTitle' => __('docs/search.actions.switch_lang_target'),
                    'switchLangSubtitle' => __('docs/search.actions.switch_lang_subtitle'),
                    'targetLocale' => __('docs/search.actions.target_locale'),
                    'fullscreenTitle' => __('docs/search.actions.fullscreen_title'),
                    'fullscreenSubtitle' => __('docs/search.actions.fullscreen_subtitle'),
                    'clearHistoryTitle' => __('docs/search.actions.clear_history_title'),
                    'clearHistorySubtitle' => __('docs/search.actions.clear_history_subtitle'),
                ],
            ],
            'notifications' => [
                'title' => __('docs/react.pages.notifications.title'),
                'newCount' => __('docs/react.pages.notifications.new_count'),
                'markAllRead' => __('docs/react.pages.notifications.mark_all_read'),
                'clearAll' => __('docs/react.pages.notifications.clear_all'),
                'emptyTitle' => __('docs/react.pages.notifications.empty_title'),
                'emptyDesc' => __('docs/react.pages.notifications.empty_desc'),
                'items' => __('docs/react.pages.notifications.items'),
            ],
        ];
    }

    /**
     * Replace manual preview code strings in foundation pages with live demo TSX source.
     *
     * @param array<string, mixed> $page
     * @return array<string, mixed>
     */
    private static function hydrateDemoCodes(array $page): array
    {
        if (! empty($page['heroPreview']['demo'])) {
            $extracted = DemoSourceExtractor::forDemo((string) $page['heroPreview']['demo']);
            if ($extracted !== null) {
                $page['heroPreview']['code'] = $extracted;
            }
        }

        if (! empty($page['sections']) && is_array($page['sections'])) {
            foreach ($page['sections'] as &$section) {
                if (! empty($section['demo']) && is_string($section['demo'])) {
                    $extracted = DemoSourceExtractor::forDemo($section['demo']);
                    if ($extracted !== null) {
                        $section['code'] = $extracted;
                    }
                }
                if (! empty($section['previews']) && is_array($section['previews'])) {
                    foreach ($section['previews'] as &$preview) {
                        if (! empty($preview['demo']) && is_string($preview['demo'])) {
                            $extracted = DemoSourceExtractor::forDemo($preview['demo']);
                            if ($extracted !== null) {
                                $preview['code'] = $extracted;
                            }
                        }
                    }
                    unset($preview);
                }
            }
            unset($section);
        }

        return $page;
    }
}
