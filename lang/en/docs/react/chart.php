<?php

return [
    'chart' => [
        'title' => 'Charts',
        'description' => 'Unified Chart.js v4 React wrapper supporting Cartesian, Radial, and Relational charts, shorthand props (`type`, `data`, `options`), sparklines, zoom & pan, automatic OKLCH color token resolution, light/dark MutationObserver reactivity, and an imperative `ref` API (`VibeChartHandle`).',
        'usage' => [
            'desc' => 'Pass any standard Chart.js `config` object — or split shorthand `type`, `data`, and `options` props — to `<VibeChart>`. Defaults to `type="line"`, `height={300}`, and live OKLCH light/dark synchronization.',
        ],
        'sections' => [
            'variants' => [
                'title' => 'Core Chart Types (`bar`, `line`, `doughnut`)',
                'desc' => 'Render standard vertical columns, smoothed filled lines, or doughnut rings directly using Vibe color tokens and responsive height constraints.',
            ],
            'bar_variations' => [
                'title' => 'Bar Variations (Horizontal, Stacked, Floating & Diverging)',
                'desc' => 'Configure horizontal (`indexAxis: \'y\'`), stacked vertical/horizontal series, min/max `[from, to]` floating intervals, and positive/negative diverging net-flow bars.',
            ],
            'line_variations' => [
                'title' => 'Line & Area Variations (Stepped, Dashed, Stacked & Boundary Fill)',
                'desc' => 'Mix solid actuals with dashed targets, step-interpolated capacity curves, stacked area layers, and threshold fills using `fill: { target: \'origin\', above, below }`.',
            ],
            'radial_relational' => [
                'title' => 'Radial & Relational Charts (Gauge, Pie, Radar, Polar Area, Scatter & Bubble)',
                'desc' => 'Render half-doughnut gauges (`circumference: 180`), pie splits, multi-axis radar polygons, polar area sectors, `{x, y}` scatter correlations, and `{x, y, r}` weighted bubbles.',
            ],
            'mixed_sparkline' => [
                'title' => 'Mixed Charts & Compact Sparkline KPI Cards',
                'desc' => 'Combine Bar and Line datasets across dual axes (`y` and `y1`), or enable `sparkline` inside `<Stat>` cards to hide legends and axes cleanly.',
            ],
            'dataset' => [
                'title' => 'Shorthand Props (`type`, `data`, `options`) & Reactive Switching',
                'desc' => 'Supply `type`, `data`, and `options` separately instead of constructing `config`. Switching `type` or mutating datasets cleanly updates or rebuilds the canvas with zero memory leaks.',
            ],
            'colors' => [
                'title' => 'Vibe Color Tokens & Automatic Dark Mode Sync',
                'desc' => 'Reference semantic design tokens (`chart-1`–`chart-5`, `primary`, `success`, `warning`, `destructive`) with optional Tailwind slash opacity (`success/20`, `chart-1/25`). Theme toggles automatically repaint axes, grids, tooltips, and series colors.',
            ],
            'custom_scales' => [
                'title' => 'Formatted Axis Ticks, Dual Y-Axes & Click Drilldown',
                'desc' => 'Format axis tick labels via `scales.*.ticks.callback`, pair independent left/right Y axes (`y`/`y1`), and inspect clicked bars or points via `options.onClick`.',
            ],
            'zoom_pan' => [
                'title' => 'Data Exploration: Zoom, Pan & PNG Export via `ref`',
                'desc' => 'Pass `zoom` (lazy-registering `chartjs-plugin-zoom` on the client without breaking SSR) and attach a `ref` typed as `VibeChartHandle` to call `zoom()`, `resetZoom()`, `pan()`, and `download()`.',
                'callout_title' => 'Lazy SSR-Safe Zoom Plugin Loading',
                'callout_body' => '`chartjs-plugin-zoom` is dynamically imported only inside the browser when `zoom` or `config.options.plugins.zoom` is enabled, keeping Vite SSR/server bundles error-free.',
            ],
            'states' => [
                'title' => 'Loading Skeletons, Empty Fallback & Responsive Height',
                'desc' => 'Pass `loading` to display a pulsing chart bar shimmer skeleton matching container height, swap cleanly to `<ChartEmpty>` when datasets return empty, or supply fluid CSS units such as `clamp(200px, 32vw, 280px)`.',
            ],
            'plugins' => [
                'title' => 'Logarithmic Scales, Native Titles & `beforeDraw` Canvas Plugins',
                'desc' => 'Render Chart.js logarithmic scales alongside native `plugins.title`, `plugins.subtitle`, and custom 2D canvas lifecycle plugins such as `beforeDraw`.',
            ],
            'performance' => [
                'title' => 'Progressive Line Animation & LTTB Data Decimation',
                'desc' => 'Downsample high-frequency datasets (600+ telemetry points) smoothly to crisp visual peaks using `parsing: false` and `plugins.decimation: { algorithm: \'lttb\' }` on linear scales.',
            ],
            'a11y' => [
                'title' => 'Accessibility (`label` / `ariaLabel`) & Fallback Table',
                'desc' => 'Forward descriptive descriptions via `label` onto `<canvas role="img">` and pass structured tabular markup in `fallback` inside the canvas subtree for assistive technologies.',
            ],
        ],
        'props' => [
            'id' => 'Optional DOM `id` forwarded onto the chart wrapper `<div>`.',
            'config' => 'Full Chart.js v4 `ChartConfiguration` object cloned and themed automatically.',
            'type' => 'Shorthand Chart.js chart type used when `config` is omitted.',
            'data' => 'Shorthand `ChartData` object merged with `type` when `config` is omitted.',
            'options' => 'Shorthand `ChartOptions` object merged with `type` when `config` is omitted.',
            'sparkline' => 'Hides legends and `x`/`y` scales automatically for compact inline KPI sparklines.',
            'zoom' => 'Lazily registers `chartjs-plugin-zoom` for wheel/pinch zoom and horizontal pan, or accepts custom plugin config.',
            'height' => 'Canvas wrapper height in `px` (`number`) or valid CSS length (`string`).',
            'loading' => 'Displays an animated multi-bar chart skeleton shimmer instead of mounting `<canvas>`.',
            'label' => 'Accessible description mapped onto `<canvas role="img" aria-label>` (takes priority over `ariaLabel`).',
            'ariaLabel' => 'Fallback accessible `aria-label` on `<canvas role="img">` when `label` is omitted.',
            'fallback' => 'Fallback `ReactNode` (e.g. a semantic `<table>`) rendered inside `<canvas>` for assistive technologies.',
            'className' => 'Additional Tailwind classes merged onto the outer `.vibe-chart` wrapper.',
        ],
        'propGroups' => [
            'handle' => [
                'title' => '`VibeChartHandle` (`ref` Methods)',
                'desc' => 'Imperative methods exposed via `useRef<VibeChartHandle>(null)` on `<VibeChart ref={...} />`.',
                'headers' => ['Method', 'Signature', 'Description'],
                'items' => [
                    'getChart' => 'Returns the underlying active Chart.js instance (or `null` when loading/unmounted).',
                    'getCanvas' => 'Returns the underlying `<canvas>` DOM element.',
                    'zoom' => 'Programmatically zooms in (`> 1`) or out (`< 1`) when `chartjs-plugin-zoom` is active.',
                    'resetZoom' => 'Resets zoom and pan viewport bounds back to default ranges.',
                    'pan' => 'Pans the active zoom viewport by a pixel delta number or `{ x, y }` offset.',
                    'download' => 'Exports the active chart canvas as a PNG image download (`vibe-chart.png` default).',
                    'update' => 'Triggers `chart.update(mode)` manually on imperative external data mutations.',
                ],
            ],
            'theme' => [
                'title' => 'Chart OKLCH Theme Utilities',
                'desc' => 'Standalone helpers exported from `vibeui` for resolving Vibe CSS variables in custom Chart.js plugins.',
                'headers' => ['Helper', 'Signature', 'Notes'],
                'items' => [
                    'applyVibeChartTheme' => 'Clones a `ChartConfiguration` and applies Vibe palette colors, axis grids, ticks, legend contrast, and tooltips.',
                    'getDefaultChartPalette' => 'Returns resolved color values for `chart-1` through `chart-5` matching current dark/light scheme.',
                    'resolveVibeColor' => 'Resolves token names (including slash alpha like `chart-1/20`), CSS variables, `#hex`, or `oklch()` values cleanly.',
                    'isVibeDarkActive' => 'Detects active dark scheme from `.dark`, `.canvas-theme-dark`, or `meta[name="color-scheme"]`.',
                    'cloneChartConfig' => 'Deep-clones Chart configurations safely while preserving functions, dates, regexes, and DOM nodes.',
                ],
            ],
        ],
    ],
];
