@php
    $heroPhpArr = static fn (array $items): string => "['" . implode("', '", array_map(static fn ($v) => str_replace("'", "\\'", (string) $v), $items)) . "']";
    $heroPhpStr = static fn (string $v): string => "'" . str_replace("'", "\\'", $v) . "'";
    $heroConfig = [
        'type' => 'line',
        'data' => [
            'labels' => __('docs/chart.hero_preview.labels'),
            'datasets' => [
                [
                    'label' => __('docs/chart.hero_preview.dataset_revenue'),
                    'data' => [42, 56, 51, 68, 82, 96],
                    'borderColor' => 'chart-1',
                    'backgroundColor' => 'chart-1/20',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => __('docs/chart.hero_preview.dataset_target'),
                    'data' => [45, 52, 58, 64, 74, 85],
                    'borderColor' => 'chart-3',
                    'borderDash' => [5, 5],
                    'fill' => false,
                    'tension' => 0.35,
                ],
            ],
        ],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/chart.title')"
    :description="__('docs/chart.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/chart.title'), 'url' => route('docs.chart.index')],
    ]"
    currentRoute="docs.chart.index"
>
    <x-docs.ui.hero
        :badge="__('docs/chart.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:chart"
        :group="__('docs/chart.group')"
        :title="__('docs/chart.title')"
        :description="__('docs/chart.description')"
        currentRoute="docs.chart.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/chart.hero_preview.title')">
        <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex items-center justify-between gap-2">
            <div>
                <\vibe:card.title>{{ __('docs/chart.hero_preview.card_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.hero_preview.card_desc') }}</\vibe:card.description>
            </div>
            <\vibe:badge variant="success" class="rounded-full font-mono text-xs">{{ __('docs/chart.hero_preview.badge_text') }}</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $heroPhpArr(__('docs/chart.hero_preview.labels')) !!},
                'datasets' => [
                    ['label' => {!! $heroPhpStr(__('docs/chart.hero_preview.dataset_revenue')) !!}, 'data' => [42, 56, 51, 68, 82, 96], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/20', 'fill' => true],
                    ['label' => {!! $heroPhpStr(__('docs/chart.hero_preview.dataset_target')) !!}, 'data' => [45, 52, 58, 64, 74, 85], 'borderColor' => 'chart-3', 'borderDash' => [5, 5], 'fill' => false],
                ],
            ],
        ]" :height="240" />
    </\vibe:card.content>
</\vibe:card>
        </vibe:preview.code>
        <div class="w-full max-w-2xl">
            <vibe:card>
                <vibe:card.header>
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <vibe:card.title>{{ __('docs/chart.hero_preview.card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.hero_preview.card_desc') }}</vibe:card.description>
                        </div>
                        <vibe:badge variant="success" class="rounded-full font-mono text-xs">{{ __('docs/chart.hero_preview.badge_text') }}</vibe:badge>
                    </div>
                </vibe:card.header>
                <vibe:card.content>
                    <vibe:chart id="chart-hero-showcase" :config="$heroConfig" :height="240" />
                </vibe:card.content>
            </vibe:card>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/chart.installation.title')"
        :description="__('docs/chart.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/chart.installation.cli_title')"
            code="php artisan vibe:component chart"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/chart.usage_quick.title')"
        :description="__('docs/chart.usage_quick.desc')"
        divider
    >
        <vibe:highlight
            language="blade"
            :title="__('docs/chart.usage_quick.blade_title')"
        >
<\vibe:chart
    type="line"
    :data="[
        'labels' => {!! $heroPhpArr(__('docs/chart.usage_quick.labels')) !!},
        'datasets' => [[
            'label' => {!! $heroPhpStr(__('docs/chart.usage_quick.dataset_label')) !!},
            'data' => [24, 38, 34, 49, 61, 74],
            'borderColor' => 'chart-1',
            'fill' => true,
        ]],
    ]"
/>
        </vibe:highlight>
    </x-docs.ui.section>

    @include('docs.chart.partials.getting-started')
    @include('docs.chart.partials.chart-types')
    @include('docs.chart.partials.chartjs-advanced')
    @include('docs.chart.partials.customization-api')

    <x-slot:overlays>
        @push('head')
        <script>
            (function () {
                const initStandaloneDemos = () => {
                    if (!window.VibeChart) return;

                    const method4Canvas = document.querySelector('#canvas-pure-js-demo');
                    if (method4Canvas && !window.Chart?.getChart(method4Canvas)) {
                        window.VibeChart.create(method4Canvas, {
                            type: 'bar',
                            data: {
                                labels: @json(__('docs/chart.usage.demo.labels')),
                                datasets: [{
                                    label: @json(__('docs/chart.usage.demo.dataset_label')),
                                    data: [8, 19, 34, 58],
                                    borderColor: 'destructive',
                                    backgroundColor: 'destructive/20',
                                    borderWidth: 1.5,
                                    borderRadius: 6,
                                }],
                            },
                        });
                    }

                    const radarCanvas = document.querySelector('#standalone-radar-demo');
                    if (radarCanvas && !window.Chart?.getChart(radarCanvas)) {
                        window.VibeChart.create(radarCanvas, {
                            type: 'radar',
                            data: {
                                labels: @json(__('docs/chart.direct_js.labels')),
                                datasets: [
                                    {
                                        label: 'Vibe UI',
                                        data: [95, 90, 98, 88, 92, 96],
                                        borderColor: 'primary',
                                        backgroundColor: 'primary/20',
                                    },
                                    {
                                        label: @json(__('docs/chart.direct_js.datasets.industry_avg')),
                                        data: [70, 75, 68, 65, 80, 78],
                                        borderColor: 'muted-foreground',
                                        backgroundColor: 'muted-foreground/15',
                                    },
                                ],
                            },
                            options: {
                                scales: { r: { suggestedMin: 0, suggestedMax: 100 } },
                                plugins: { legend: { position: 'bottom', align: 'center' } },
                            },
                        });
                    }

                    const bgCanvas = document.querySelector('#canvas-plugin-background');
                    if (bgCanvas && !window.Chart?.getChart(bgCanvas)) {
                        window.VibeChart.create(bgCanvas, {
                            type: 'bar',
                            data: {
                                labels: @json(__('docs/chart.bar.months_short')),
                                datasets: [{
                                    label: @json(__('docs/chart.usage.demo.dataset_label')),
                                    data: [42, 65, 58, 79, 94, 88],
                                    borderColor: 'primary',
                                    backgroundColor: 'primary/25',
                                    borderWidth: 1.5,
                                    borderRadius: 6,
                                }],
                            },
                            plugins: [{
                                id: 'canvasBackground',
                                beforeDraw(chart) {
                                    const { ctx, width, height } = chart;
                                    ctx.save();
                                    ctx.fillStyle = window.VibeChart.resolveColor('secondary');
                                    ctx.fillRect(0, 0, width, height);
                                    ctx.restore();
                                },
                            }],
                        });
                    }

                    const decimationCanvas = document.querySelector('#canvas-decimation-lttb');
                    if (decimationCanvas && !window.Chart?.getChart(decimationCanvas)) {
                        const telemetryPoints = [];
                        for (let i = 0; i < 600; i++) {
                            telemetryPoints.push({
                                x: i,
                                y: Math.round((65 + Math.sin(i * 0.045) * 28 + Math.cos(i * 0.17) * 14) * 10) / 10,
                            });
                        }

                        window.VibeChart.create(decimationCanvas, {
                            type: 'line',
                            data: {
                                datasets: [{
                                    label: 'Telemetry (LTTB)',
                                    data: telemetryPoints,
                                    borderColor: 'chart-2',
                                    borderWidth: 1.5,
                                    pointRadius: 0,
                                    tension: 0,
                                }],
                            },
                            options: {
                                parsing: false,
                                animation: false,
                                plugins: {
                                    decimation: { enabled: true, algorithm: 'lttb', samples: 60, threshold: 200 },
                                },
                                scales: {
                                    x: { type: 'linear' },
                                },
                            },
                        });
                    }

                    renderProgressiveChart(false);
                };

                const renderProgressiveChart = (force = false) => {
                    if (!window.VibeChart) return;
                    const canvas = document.querySelector('#canvas-progressive-animation');
                    if (!canvas) return;

                    const existing = window.Chart?.getChart(canvas);
                    if (existing) {
                        if (!force) return;
                        existing.destroy();
                    }

                    const points = [];
                    let prev = 55;
                    for (let i = 0; i < 90; i++) {
                        prev += (Math.sin(i * 0.28) * 7) + (i % 6 === 0 ? 5 : -2);
                        points.push({ x: i, y: Math.round(prev * 10) / 10 });
                    }

                    const prefersReduced = Boolean(window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches);
                    const totalDuration = 1800;
                    const delayBetweenPoints = totalDuration / points.length;

                    window.VibeChart.create(canvas, {
                        type: 'line',
                        data: {
                            datasets: [{
                                label: @json(__('docs/chart.anim_perf.progressive_title')),
                                data: points,
                                borderColor: 'chart-1',
                                borderWidth: 2,
                                pointRadius: 0,
                                fill: false,
                            }],
                        },
                        options: {
                            interaction: { intersect: false },
                            plugins: { legend: { display: false } },
                            animation: (!force && prefersReduced) ? false : {
                                x: {
                                    type: 'number',
                                    easing: 'linear',
                                    duration: delayBetweenPoints,
                                    from: NaN,
                                    delay(ctx) {
                                        if (ctx.type !== 'data' || ctx.xStarted) return 0;
                                        ctx.xStarted = true;
                                        return ctx.index * delayBetweenPoints;
                                    },
                                },
                                y: {
                                    type: 'number',
                                    easing: 'linear',
                                    duration: delayBetweenPoints,
                                    from(ctx) {
                                        return ctx.index === 0
                                            ? (ctx.chart.scales?.y?.getPixelForValue?.(55) ?? 0)
                                            : (ctx.chart.getDatasetMeta(ctx.datasetIndex).data[ctx.index - 1]?.getProps?.(['y'], true)?.y ?? 55);
                                    },
                                    delay(ctx) {
                                        if (ctx.type !== 'data' || ctx.yStarted) return 0;
                                        ctx.yStarted = true;
                                        return ctx.index * delayBetweenPoints;
                                    },
                                },
                            },
                            scales: {
                                x: { type: 'linear' },
                            },
                        },
                    });
                };

                window.replayProgressiveChart = () => renderProgressiveChart(true);

                const runInit = () => {
                    if (window.VibeChart) {
                        initStandaloneDemos();
                    } else {
                        window.addEventListener('vibe-chart-ready', initStandaloneDemos, { once: true });
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', runInit, { once: true });
                } else {
                    setTimeout(runInit, 50);
                }

                document.addEventListener('livewire:navigated', runInit);
                document.addEventListener('livewire:navigating', () => {
                    for (const selector of [
                        '#standalone-radar-demo',
                        '#canvas-pure-js-demo',
                        '#canvas-plugin-background',
                        '#canvas-progressive-animation',
                        '#canvas-decimation-lttb',
                    ]) {
                        const el = document.querySelector(selector);
                        if (el && window.Chart) {
                            try { window.Chart.getChart(el)?.destroy(); } catch {}
                        }
                    }
                });
            })();
        </script>
        @endpush
    </x-slot:overlays>
</x-docs.ui.page>
