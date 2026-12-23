@php
    $phpArr = static fn (array $items): string => "['" . implode("', '", array_map(static fn ($v) => str_replace("'", "\\'", (string) $v), $items)) . "']";
    $phpStr = static fn (string $v): string => "'" . str_replace("'", "\\'", $v) . "'";
    $objectSeriesRows = [
        ['bulan' => 'Jan', 'laba' => 18, 'biaya' => 11],
        ['bulan' => 'Feb', 'laba' => 24, 'biaya' => 14],
        ['bulan' => 'Mar', 'laba' => 31, 'biaya' => 16],
        ['bulan' => 'Apr', 'laba' => 29, 'biaya' => 15],
        ['bulan' => 'Mei', 'laba' => 38, 'biaya' => 19],
    ];
@endphp

{{-- A. Scales: Logarithmic & Bounds/Axis Titles --}}
<x-docs.ui.section id="skala-chartjs" :title="__('docs/chart.scales_adv.title')" :description="__('docs/chart.scales_adv.desc')" :badge="__('docs/chart.scales_adv.badge')" badgeVariant="outline" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="scale-logarithmic" class="text-base font-semibold text-foreground">{{ __('docs/chart.scales_adv.log_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.scales_adv.log_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.scales_adv.log_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.scales_adv.log_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.scales_adv.log_dataset')) !!},
                    'data' => [12, 95, 780, 5400, 42000, 310000],
                    'borderColor' => 'chart-4',
                    'backgroundColor' => 'chart-4/15',
                    'fill' => true,
                ]],
            ],
            'options' => [
                'scales' => [
                    'y' => [
                        'type' => 'logarithmic',
                        'title' => ['display' => true, 'text' => {!! $phpStr(__('docs/chart.scales_adv.log_axis_title')) !!}],
                    ],
                ],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.scales_adv.log_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.scales_adv.log_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-scale-logarithmic" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
                                    'datasets' => [[
                                        'label' => __('docs/chart.scales_adv.log_dataset'),
                                        'data' => [12, 95, 780, 5400, 42000, 310000],
                                        'borderColor' => 'chart-4',
                                        'backgroundColor' => 'chart-4/15',
                                        'fill' => true,
                                    ]],
                                ],
                                'options' => [
                                    'scales' => [
                                        'y' => [
                                            'type' => 'logarithmic',
                                            'title' => ['display' => true, 'text' => __('docs/chart.scales_adv.log_axis_title')],
                                        ],
                                    ],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="scale-bounds-titles" class="text-base font-semibold text-foreground">{{ __('docs/chart.scales_adv.bounds_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.scales_adv.bounds_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.scales_adv.bounds_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.scales_adv.bounds_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'],
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.scales_adv.bounds_dataset')) !!},
                    'data' => [78, 84, 89, 86, 92, 95],
                    'borderColor' => 'chart-2',
                ]],
            ],
            'options' => [
                'scales' => [
                    'x' => ['title' => ['display' => true, 'text' => {!! $phpStr(__('docs/chart.scales_adv.bounds_x_title')) !!}]],
                    'y' => [
                        'suggestedMin' => 60,
                        'suggestedMax' => 100,
                        'ticks' => ['stepSize' => 10],
                        'title' => ['display' => true, 'text' => {!! $phpStr(__('docs/chart.scales_adv.bounds_y_title')) !!}],
                    ],
                ],
            ],
        ]" :height="250" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.scales_adv.bounds_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.scales_adv.bounds_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-scale-titles-bounds" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'],
                                    'datasets' => [[
                                        'label' => __('docs/chart.scales_adv.bounds_dataset'),
                                        'data' => [78, 84, 89, 86, 92, 95],
                                        'borderColor' => 'chart-2',
                                        'backgroundColor' => 'chart-2/15',
                                        'fill' => true,
                                    ]],
                                ],
                                'options' => [
                                    'scales' => [
                                        'x' => ['title' => ['display' => true, 'text' => __('docs/chart.scales_adv.bounds_x_title')]],
                                        'y' => [
                                            'suggestedMin' => 60,
                                            'suggestedMax' => 100,
                                            'ticks' => ['stepSize' => 10],
                                            'title' => ['display' => true, 'text' => __('docs/chart.scales_adv.bounds_y_title')],
                                        ],
                                    ],
                                ],
                            ]" :height="250" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- B. Data Structures & Object Key Parsing --}}
<x-docs.ui.section id="struktur-data-parsing" :title="__('docs/chart.parsing_adv.title')" :description="__('docs/chart.parsing_adv.desc')" divider>
    <div class="space-y-2.5">
        <h3 id="parsing-objects" class="text-base font-semibold text-foreground">{{ __('docs/chart.parsing_adv.card_title') }}</h3>
        <vibe:preview vibe:toc:ignore :title="__('docs/chart.parsing_adv.card_title')">
            <vibe:preview.code>
@@php
    $rows = [
        ['bulan' => 'Jan', 'laba' => 18, 'biaya' => 11],
        ['bulan' => 'Feb', 'laba' => 24, 'biaya' => 14],
        ['bulan' => 'Mar', 'laba' => 31, 'biaya' => 16],
        ['bulan' => 'Apr', 'laba' => 29, 'biaya' => 15],
        ['bulan' => 'Mei', 'laba' => 38, 'biaya' => 19],
    ];
@@endphp

<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.parsing_adv.card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.parsing_adv.card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'datasets' => [
                    [
                        'label' => {!! $phpStr(__('docs/chart.parsing_adv.series_profit')) !!},
                        'data' => $rows,
                        'parsing' => ['xAxisKey' => 'bulan', 'yAxisKey' => 'laba'],
                        'borderColor' => 'chart-2',
                        'backgroundColor' => 'chart-2/80',
                    ],
                    [
                        'label' => {!! $phpStr(__('docs/chart.parsing_adv.series_cost')) !!},
                        'data' => $rows,
                        'parsing' => ['xAxisKey' => 'bulan', 'yAxisKey' => 'biaya'],
                        'borderColor' => 'chart-5',
                        'backgroundColor' => 'chart-5/75',
                    ],
                ],
            ],
        ]" :height="250" />
    </\vibe:card.content>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full p-4 sm:p-6">
                <vibe:card>
                    <vibe:card.header>
                        <vibe:card.title>{{ __('docs/chart.parsing_adv.card_title') }}</vibe:card.title>
                        <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.parsing_adv.card_desc')) !!}</vibe:card.description>
                    </vibe:card.header>
                    <vibe:card.content>
                        <vibe:chart id="chart-parsing-objects" :config="[
                            'type' => 'bar',
                            'data' => [
                                'datasets' => [
                                    [
                                        'label' => __('docs/chart.parsing_adv.series_profit'),
                                        'data' => $objectSeriesRows,
                                        'parsing' => ['xAxisKey' => 'bulan', 'yAxisKey' => 'laba'],
                                        'borderColor' => 'chart-2',
                                        'backgroundColor' => 'chart-2/80',
                                    ],
                                    [
                                        'label' => __('docs/chart.parsing_adv.series_cost'),
                                        'data' => $objectSeriesRows,
                                        'parsing' => ['xAxisKey' => 'bulan', 'yAxisKey' => 'biaya'],
                                        'borderColor' => 'chart-5',
                                        'backgroundColor' => 'chart-5/75',
                                    ],
                                ],
                            ],
                        ]" :height="250" />
                    </vibe:card.content>
                </vibe:card>
            </div>
        </vibe:preview>
    </div>
</x-docs.ui.section>

{{-- C. Built-in Title/Subtitle & Custom Canvas Plugin --}}
<x-docs.ui.section id="plugin-judul-subtitle" :title="__('docs/chart.plugins_adv.title')" :description="__('docs/chart.plugins_adv.desc')" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="plugins-title-subtitle" class="text-base font-semibold text-foreground">{{ __('docs/chart.plugins_adv.builtin_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.plugins_adv.builtin_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => ['Q1', 'Q2', 'Q3', 'Q4'],
                'datasets' => [['label' => {!! $phpStr(__('docs/chart.plugins_adv.retention_label')) !!}, 'data' => [72, 78, 84, 89], 'borderColor' => 'chart-1', 'fill' => true]],
            ],
            'options' => [
                'plugins' => [
                    'title' => ['display' => true, 'text' => {!! $phpStr(__('docs/chart.plugins_adv.chart_title_text')) !!}, 'align' => 'start'],
                    'subtitle' => ['display' => true, 'text' => {!! $phpStr(__('docs/chart.plugins_adv.chart_subtitle_text')) !!}, 'align' => 'start', 'padding' => ['bottom' => 12]],
                    'legend' => ['position' => 'bottom', 'align' => 'center'],
                ],
            ],
        ]" :height="270" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.content>
                            <vibe:chart id="chart-plugins-title-subtitle" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => ['Q1', 'Q2', 'Q3', 'Q4'],
                                    'datasets' => [['label' => __('docs/chart.plugins_adv.retention_label'), 'data' => [72, 78, 84, 89], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/20', 'fill' => true]],
                                ],
                                'options' => [
                                    'plugins' => [
                                        'title' => ['display' => true, 'text' => __('docs/chart.plugins_adv.chart_title_text'), 'align' => 'start'],
                                        'subtitle' => ['display' => true, 'text' => __('docs/chart.plugins_adv.chart_subtitle_text'), 'align' => 'start', 'padding' => ['bottom' => 12]],
                                        'legend' => ['position' => 'bottom', 'align' => 'center'],
                                    ],
                                ],
                            ]" :height="270" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="plugins-canvas-background" class="text-base font-semibold text-foreground">{{ __('docs/chart.plugins_adv.custom_bg_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.plugins_adv.custom_bg_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.plugins_adv.custom_bg_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.plugins_adv.custom_bg_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <div class="w-full h-64"><canvas id="canvas-plugin-background"></canvas></div>
    </\vibe:card.content>
</\vibe:card>
<script>
    const canvasBackgroundPlugin = {
        id: 'canvasBackground',
        beforeDraw(chart) {
            const { ctx, width, height } = chart;
            ctx.save();
            ctx.fillStyle = VibeChart.resolveColor('secondary');
            ctx.fillRect(0, 0, width, height);
            ctx.restore();
        },
    };

    VibeChart.create('#canvas-plugin-background', {
        type: 'bar',
        data: { labels: {!! $phpArr(__('docs/chart.bar.months_short')) !!}, datasets: [{ label: {!! $phpStr(__('docs/chart.plugins_adv.custom_bg_dataset')) !!}, data: [42, 65, 58, 79, 94, 88], borderColor: 'primary', backgroundColor: 'primary/25' }] },
        plugins: [canvasBackgroundPlugin],
    });
</script>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.plugins_adv.custom_bg_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.plugins_adv.custom_bg_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <div class="w-full h-64">
                                <canvas id="canvas-plugin-background" role="img" aria-label="{{ __('docs/chart.plugins_adv.custom_bg_title') }}"></canvas>
                            </div>
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- D. Animations & Data Decimation --}}
<x-docs.ui.section id="animasi-performa" :title="__('docs/chart.anim_perf.title')" :description="__('docs/chart.anim_perf.desc')" :badge="__('docs/chart.anim_perf.badge')" badgeVariant="primary" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="progressive-line-animation" class="text-base font-semibold text-foreground">{{ __('docs/chart.anim_perf.progressive_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.anim_perf.progressive_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <\vibe:card.title>{{ __('docs/chart.anim_perf.progressive_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.anim_perf.progressive_desc') }}</\vibe:card.description>
            </div>
            <\vibe:button variant="secondary" @click="window.replayProgressiveChart?.()">Replay</\vibe:button>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <div class="w-full h-64"><canvas id="canvas-progressive-animation"></canvas></div>
    </\vibe:card.content>
</\vibe:card>
<script>
    const totalDuration = 2200;
    const delayBetweenPoints = totalDuration / points.length;

    VibeChart.create('#canvas-progressive-animation', {
        type: 'line',
        data: { datasets: [{ label: {!! $phpStr(__('docs/chart.anim_perf.progressive_title')) !!}, data: points, borderColor: 'chart-1', pointRadius: 0 }] },
        options: {
            animation: {
                x: {
                    type: 'number', easing: 'linear', duration: delayBetweenPoints, from: NaN,
                    delay: (ctx) => ctx.type === 'data' && !ctx.xStarted ? ((ctx.xStarted = true), ctx.index * delayBetweenPoints) : 0,
                },
                y: {
                    type: 'number', easing: 'linear', duration: delayBetweenPoints,
                    from: (ctx) => ctx.index === 0 ? ctx.chart.scales.y.getPixelForValue(50) : (ctx.chart.getDatasetMeta(ctx.datasetIndex).data[ctx.index - 1]?.getProps?.(['y'], true)?.y ?? 50),
                    delay: (ctx) => ctx.type === 'data' && !ctx.yStarted ? ((ctx.yStarted = true), ctx.index * delayBetweenPoints) : 0,
                },
            },
            scales: { x: { type: 'linear' } },
        },
    });
</script>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <vibe:card.title>{{ __('docs/chart.anim_perf.progressive_title') }}</vibe:card.title>
                                    <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.anim_perf.progressive_desc')) !!}</vibe:card.description>
                                </div>
                                <vibe:button :x-data="false" variant="secondary" @click="window.replayProgressiveChart?.()">
                                    {{ __('docs/chart.anim_perf.btn_replay') }}
                                </vibe:button>
                            </div>
                        </vibe:card.header>
                        <vibe:card.content>
                            <div class="w-full h-64">
                                <canvas id="canvas-progressive-animation" role="img" aria-label="{{ __('docs/chart.anim_perf.progressive_title') }}"></canvas>
                            </div>
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="decimation-lttb" class="text-base font-semibold text-foreground">{{ __('docs/chart.anim_perf.decimation_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.anim_perf.decimation_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <\vibe:card.title>{{ __('docs/chart.anim_perf.decimation_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.anim_perf.decimation_desc') }}</\vibe:card.description>
            </div>
            <\vibe:badge variant="success" class="rounded-full font-mono text-[11px]">parsing: false + lttb</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <div class="w-full h-64"><canvas id="canvas-decimation-lttb"></canvas></div>
    </\vibe:card.content>
</\vibe:card>
<script>
    VibeChart.create('#canvas-decimation-lttb', {
        type: 'line',
        data: {
            datasets: [{
                label: {!! $phpStr(__('docs/chart.anim_perf.decimation_dataset')) !!},
                data: hugePointsArray,
                borderColor: 'chart-2',
                borderWidth: 1.5,
                pointRadius: 0,
                tension: 0,
            }],
        },
        options: {
            parsing: false,
            animation: false,
            scales: { x: { type: 'linear' } },
            plugins: {
                decimation: { enabled: true, algorithm: 'lttb', samples: 60, threshold: 200 },
            },
        },
    });
</script>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <vibe:card.title>{{ __('docs/chart.anim_perf.decimation_title') }}</vibe:card.title>
                                    <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.anim_perf.decimation_desc')) !!}</vibe:card.description>
                                </div>
                                <vibe:badge variant="success" class="rounded-full font-mono text-[11px]">parsing: false + lttb</vibe:badge>
                            </div>
                        </vibe:card.header>
                        <vibe:card.content>
                            <div class="w-full h-64">
                                <canvas id="canvas-decimation-lttb" role="img" aria-label="{{ __('docs/chart.anim_perf.decimation_title') }}"></canvas>
                            </div>
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- E. Accessibility (a11y) & Fallback Table --}}
<x-docs.ui.section id="aksesibilitas-chart" :title="__('docs/chart.a11y.title')" :description="__('docs/chart.a11y.desc')" divider>
    <div class="space-y-2.5">
        <h3 id="a11y-fallback" class="text-base font-semibold text-foreground">{{ __('docs/chart.a11y.card_title') }}</h3>
        <vibe:preview vibe:toc:ignore :title="__('docs/chart.a11y.card_title')">
            <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.a11y.card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.a11y.card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart
            id="chart-a11y-accessible"
            aria-label="{{ __('docs/chart.a11y.aria_label') }}"
            :config="$usageDemoConfig"
            :height="240"
        >
            <table>
                <caption>{{ __('docs/chart.a11y.card_title') }}</caption>
                <thead><tr><th scope="col">{{ __('docs/chart.a11y.col_label') }}</th><th scope="col">{{ __('docs/chart.a11y.col_value') }}</th></tr></thead>
                <tbody>
                    @@foreach (array_combine(__('docs/chart.usage.demo.labels'), [8, 19, 34, 58]) as $rowLabel => $rowVal)
                    <tr><td>@{{ $rowLabel }}</td><td>@{{ $rowVal }}</td></tr>
                    @@endforeach
                </tbody>
            </table>
        </\vibe:chart>
    </\vibe:card.content>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full p-4 sm:p-6">
                <vibe:card>
                    <vibe:card.header>
                        <vibe:card.title>{{ __('docs/chart.a11y.card_title') }}</vibe:card.title>
                        <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.a11y.card_desc')) !!}</vibe:card.description>
                    </vibe:card.header>
                    <vibe:card.content>
                        <vibe:chart
                            id="chart-a11y-accessible"
                            :aria-label="__('docs/chart.a11y.aria_label')"
                            :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.usage.demo.labels'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.usage.demo.dataset_label'),
                                        'data' => [8, 19, 34, 58],
                                        'borderColor' => 'chart-1',
                                        'backgroundColor' => 'chart-1/75',
                                    ]],
                                ],
                            ]"
                            :height="240"
                        >
                            <table>
                                <caption>{{ __('docs/chart.a11y.card_title') }}</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('docs/chart.a11y.col_label') }}</th>
                                        <th scope="col">{{ __('docs/chart.a11y.col_value') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (array_combine(__('docs/chart.usage.demo.labels'), [8, 19, 34, 58]) as $rowLabel => $rowVal)
                                        <tr>
                                            <td>{{ $rowLabel }}</td>
                                            <td>{{ $rowVal }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </vibe:chart>
                    </vibe:card.content>
                </vibe:card>
            </div>
        </vibe:preview>
    </div>

    <x-docs.ui.callout variant="info" :title="__('docs/chart.a11y.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/chart.a11y.callout_desc')) !!}
    </x-docs.ui.callout>
</x-docs.ui.section>
