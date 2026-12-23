@php
    $phpArr = static fn (array $items): string => "['" . implode("', '", array_map(static fn ($v) => str_replace("'", "\\'", (string) $v), $items)) . "']";
    $phpStr = static fn (string $v): string => "'" . str_replace("'", "\\'", $v) . "'";

    $zoomDemoLabels = ['Sep 1', 'Sep 2', 'Sep 3', 'Sep 4', 'Sep 5', 'Sep 6', 'Sep 7', 'Sep 8', 'Sep 9', 'Sep 10', 'Sep 11', 'Sep 12', 'Sep 13', 'Sep 14', 'Sep 15', 'Sep 16', 'Sep 17', 'Sep 18', 'Sep 19', 'Sep 20', 'Sep 21', 'Sep 22', 'Sep 23', 'Sep 24', 'Sep 25', 'Sep 26', 'Sep 27', 'Sep 28', 'Sep 29', 'Sep 30'];
    $zoomDemoTraffic = [120, 135, 148, 140, 165, 190, 210, 195, 180, 225, 240, 230, 215, 260, 290, 310, 295, 280, 320, 350, 340, 325, 360, 390, 410, 400, 385, 430, 460, 480];
    $zoomDemoServer = [45, 50, 52, 48, 55, 62, 68, 65, 60, 72, 75, 71, 68, 78, 85, 89, 84, 80, 91, 95, 92, 88, 94, 98, 102, 99, 95, 105, 110, 115];

    $drilldownState = [
        'clickedPrefix' => __('docs/chart.custom_scales.clicked_prefix'),
    ];
    $zoomState = [
        'modeSelect' => __('docs/chart.zoom_pan.mode_select'),
        'modePan' => __('docs/chart.zoom_pan.mode_pan'),
    ];
    $radarState = [
        'industryAvgLabel' => __('docs/chart.direct_js.datasets.industry_avg'),
    ];
@endphp

{{-- 10. Custom Scales, Currency Ticks, Tooltips & Click Drilldown --}}
<x-docs.ui.section id="kustomisasi-skala-tooltip" :title="__('docs/chart.custom_scales.title')" :description="__('docs/chart.custom_scales.desc')" :badge="__('docs/chart.custom_scales.badge')" badgeVariant="warning" divider>
    <vibe:preview vibe:toc:ignore :title="__('docs/chart.custom_scales.preview_title')">
        <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <\vibe:card.title>{{ __('docs/chart.custom_scales.card_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.custom_scales.card_desc') }}</\vibe:card.description>
            </div>
            <\vibe:badge variant="primary" class="rounded-full font-mono text-xs">Selected point</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart id="chart-scales-drilldown" :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.custom_scales.labels')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.custom_scales.datasets.revenue')) !!}, 'data' => [45000000, 58000000, 62000000, 54000000, 78000000, 92000000], 'borderColor' => 'primary', 'backgroundColor' => 'primary/20', 'yAxisID' => 'y'],
                    ['type' => 'line', 'label' => {!! $phpStr(__('docs/chart.custom_scales.datasets.growth')) !!}, 'data' => [12.5, 15.6, 17.3, -4.9, 27.6, 18.9], 'borderColor' => 'chart-3', 'borderDash' => [5, 5], 'yAxisID' => 'y1'],
                ],
            ],
            'options' => [
                'onClick' => 'function(evt, els, chart) { if (!els.length) return; const { datasetIndex, index } = els[0]; window.dispatchEvent(new CustomEvent(\'chart-clicked\', { detail: { label: chart.data.labels[index], value: chart.data.datasets[datasetIndex].data[index] } })); }',
                'scales' => [
                    'y' => ['position' => 'left', 'ticks' => ['callback' => 'function(v) { return \'Rp \' + (v / 1000000).toLocaleString(\'id-ID\') + \' Jt\'; }']],
                    'y1' => ['position' => 'right', 'grid' => ['drawOnChartArea' => false], 'ticks' => ['callback' => 'function(v) { return v + \'%\'; }']],
                ],
            ],
        ]" :height="280" />
    </\vibe:card.content>
</\vibe:card>
        </vibe:preview.code>
        <div
            class="w-full p-4 sm:p-6"
            x-data="{
                selectedPoint: null,
                drilldown: {{ \Illuminate\Support\Js::from($drilldownState) }}
            }"
            @vibe-chart-drilldown.window="selectedPoint = $event.detail"
        >
            <vibe:card>
                <vibe:card.header>
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <vibe:card.title>{{ __('docs/chart.custom_scales.card_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.custom_scales.card_desc')) !!}</vibe:card.description>
                        </div>
                        <template x-if="selectedPoint">
                            <vibe:badge variant="primary" class="rounded-full font-mono text-xs">
                                <span x-text="drilldown.clickedPrefix + ' ' + selectedPoint.label + ' • ' + selectedPoint.series + ': ' + selectedPoint.formatted"></span>
                            </vibe:badge>
                        </template>
                        <template x-if="!selectedPoint">
                            <span class="text-xs text-muted-foreground">{{ __('docs/chart.custom_scales.click_hint') }}</span>
                        </template>
                    </div>
                </vibe:card.header>
                <vibe:card.content>
                    <vibe:chart id="chart-scales-drilldown" :config="[
                        'type' => 'bar',
                        'data' => [
                            'labels' => __('docs/chart.custom_scales.labels'),
                            'datasets' => [
                                [
                                    'label' => __('docs/chart.custom_scales.datasets.revenue'),
                                    'data' => [45000000, 58000000, 62000000, 54000000, 78000000, 92000000],
                                    'borderColor' => 'primary',
                                    'backgroundColor' => 'primary/20',
                                    'borderWidth' => 1.5,
                                    'borderRadius' => 6,
                                    'yAxisID' => 'y',
                                ],
                                [
                                    'type' => 'line',
                                    'label' => __('docs/chart.custom_scales.datasets.growth'),
                                    'data' => [12.5, 15.6, 17.3, -4.9, 27.6, 18.9],
                                    'borderColor' => 'chart-3',
                                    'borderWidth' => 2.5,
                                    'borderDash' => [5, 5],
                                    'yAxisID' => 'y1',
                                ],
                            ],
                        ],
                        'options' => [
                            'interaction' => ['mode' => 'index', 'intersect' => false],
                            'onClick' => 'function(evt, els, chart) { if (!els.length) return; const p = els[0]; const ds = chart.data.datasets[p.datasetIndex]; const val = ds.data[p.index]; const formatted = ds.yAxisID === \'y1\' ? val + \'%\' : \'Rp \' + Number(val).toLocaleString(\'id-ID\'); window.dispatchEvent(new CustomEvent(\'vibe-chart-drilldown\', { detail: { label: chart.data.labels[p.index], series: ds.label, formatted } })); }',
                            'scales' => [
                                'y' => [
                                    'type' => 'linear',
                                    'position' => 'left',
                                    'ticks' => [
                                        'callback' => 'function(v) { return \'Rp \' + (v / 1000000).toLocaleString(\'id-ID\') + \' Jt\'; }',
                                    ],
                                ],
                                'y1' => [
                                    'type' => 'linear',
                                    'position' => 'right',
                                    'grid' => ['drawOnChartArea' => false],
                                    'ticks' => [
                                        'callback' => 'function(v) { return v + \'%\'; }',
                                    ],
                                ],
                            ],
                            'plugins' => [
                                'tooltip' => [
                                    'mode' => 'index',
                                    'intersect' => false,
                                    'callbacks' => [
                                        'label' => 'function(ctx) { const v = ctx.parsed.y; return ctx.dataset.yAxisID === \'y1\' ? ctx.dataset.label + \': \' + v + \'%\' : ctx.dataset.label + \': Rp \' + v.toLocaleString(\'id-ID\'); }',
                                    ],
                                ],
                            ],
                        ],
                    ]" :height="280" />
                </vibe:card.content>
            </vibe:card>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 11. Zoom, Pan, Drag Selection & Export PNG --}}
<x-docs.ui.section id="zoom-pan" :title="__('docs/chart.zoom_pan.title')" :description="__('docs/chart.zoom_pan.desc')" :badge="__('docs/chart.zoom_pan.badge')" badgeVariant="primary" divider>
    <vibe:preview vibe:toc:ignore :title="__('docs/chart.zoom_pan.preview_title')">
        <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <\vibe:card.title>{{ __('docs/chart.zoom_pan.card_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.zoom_pan.card_desc') }}</\vibe:card.description>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <\vibe:button variant="plain" @click="toggleDragMode()">Pan / Select</\vibe:button>
                <\vibe:button.group variant="surface">
                    <\vibe:button variant="plain" size="none" @click="VibeChart.zoom('#chart-zoom-demo', 1.25)">+</\vibe:button>
                    <\vibe:button variant="plain" size="none" @click="VibeChart.zoom('#chart-zoom-demo', 0.8)">-</\vibe:button>
                    <\vibe:button variant="plain" size="none" @click="VibeChart.resetZoom('#chart-zoom-demo')">Reset</\vibe:button>
                    <\vibe:button variant="plain" size="none" @click="VibeChart.download('#chart-zoom-demo', 'traffic-metrics.png')">PNG</\vibe:button>
                </\vibe:button.group>
            </div>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart id="chart-zoom-demo" :zoom="[
            'pan' => ['enabled' => true, 'mode' => 'x'],
            'zoom' => ['wheel' => ['enabled' => true], 'pinch' => ['enabled' => true], 'mode' => 'x'],
        ]" :config="$trafficConfig" :height="280" />
    </\vibe:card.content>
</\vibe:card>
        </vibe:preview.code>
        <div
            class="w-full p-4 sm:p-6"
            x-data="{
                dragSelectMode: false,
                labels: {{ \Illuminate\Support\Js::from($zoomState) }},
                toggleDragMode() {
                    this.dragSelectMode = !this.dragSelectMode;
                    const c = document.querySelector('#chart-zoom-demo canvas');
                    const chart = c && window.Chart ? window.Chart.getChart(c) : null;
                    if (chart?.options?.plugins?.zoom) {
                        chart.options.plugins.zoom.zoom.drag.enabled = this.dragSelectMode;
                        chart.options.plugins.zoom.pan.enabled = !this.dragSelectMode;
                        chart.update('none');
                    }
                }
            }"
        >
            <vibe:card>
                <vibe:card.header>
                    <div class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <vibe:card.title>{{ __('docs/chart.zoom_pan.card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.zoom_pan.card_desc') }}</vibe:card.description>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-2 shrink-0 sm:ml-auto">
                            <vibe:button
                                :x-data="false"
                                variant="plain"
                                @click="toggleDragMode()"
                                x-bind:aria-pressed="dragSelectMode"
                                x-bind:class="dragSelectMode ? 'bg-primary text-primary-foreground border-primary' : 'bg-background text-foreground border-input hover:bg-accent'"
                                class="border text-xs font-medium rounded-lg px-2.5 py-1"
                            >
                                <span x-text="dragSelectMode ? labels.modeSelect : labels.modePan"></span>
                            </vibe:button>

                            <vibe:button.group variant="surface" aria-label="{{ __('docs/chart.zoom_pan.controls_aria') }}">
                                <vibe:button :x-data="false" variant="plain" size="none" @click="window.VibeChart?.zoom('#chart-zoom-demo', 1.25)" class="px-2 py-1 min-h-6 min-w-6 text-xs" aria-label="{{ __('docs/chart.zoom_pan.zoom_in_title') }}" title="{{ __('docs/chart.zoom_pan.zoom_in_title') }}">+</vibe:button>
                                <vibe:button :x-data="false" variant="plain" size="none" @click="window.VibeChart?.zoom('#chart-zoom-demo', 0.8)" class="px-2 py-1 min-h-6 min-w-6 text-xs" aria-label="{{ __('docs/chart.zoom_pan.zoom_out_title') }}" title="{{ __('docs/chart.zoom_pan.zoom_out_title') }}">−</vibe:button>
                                <vibe:button :x-data="false" variant="plain" size="none" @click="window.VibeChart?.resetZoom('#chart-zoom-demo')" class="px-2.5 py-1 min-h-6 text-xs">{{ __('docs/chart.zoom_pan.reset_title') }}</vibe:button>
                                <vibe:button :x-data="false" variant="plain" size="none" @click="window.VibeChart?.download('#chart-zoom-demo', 'traffic-metrics.png')" class="px-2.5 py-1 min-h-6 text-xs font-medium text-primary">{{ __('docs/chart.zoom_pan.download_title') }}</vibe:button>
                            </vibe:button.group>
                        </div>
                    </div>
                </vibe:card.header>
                <vibe:card.content>
                    <vibe:chart id="chart-zoom-demo" :config="[
                        'type' => 'line',
                        'data' => [
                            'labels' => $zoomDemoLabels,
                            'datasets' => [
                                [
                                    'label' => __('docs/chart.zoom_pan.datasets.traffic'),
                                    'data' => $zoomDemoTraffic,
                                    'borderColor' => 'primary',
                                    'backgroundColor' => 'primary/15',
                                    'fill' => true,
                                    'pointRadius' => 2.5,
                                ],
                                [
                                    'label' => __('docs/chart.zoom_pan.datasets.server'),
                                    'data' => $zoomDemoServer,
                                    'borderColor' => 'chart-3',
                                    'backgroundColor' => 'chart-3/15',
                                    'borderDash' => [4, 4],
                                    'fill' => false,
                                    'pointRadius' => 2.5,
                                ],
                            ],
                        ],
                        'options' => [
                            'interaction' => ['mode' => 'index', 'intersect' => false],
                            'plugins' => [
                                'zoom' => [
                                    'pan' => ['enabled' => true, 'mode' => 'x'],
                                    'zoom' => [
                                        'wheel' => ['enabled' => true],
                                        'pinch' => ['enabled' => true],
                                        'mode' => 'x',
                                        'drag' => ['enabled' => false, 'borderColor' => 'primary', 'backgroundColor' => 'primary/20', 'borderWidth' => 1],
                                    ],
                                ],
                            ],
                        ],
                    ]" :height="280" />
                </vibe:card.content>
            </vibe:card>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 12. States & Responsive Best Practices --}}
<x-docs.ui.section id="states-best-practices" :title="__('docs/chart.states.title')" :description="__('docs/chart.states.desc')" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="state-empty" class="text-base font-semibold text-foreground">{{ __('docs/chart.states.empty_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.states.empty_title')">
                <vibe:preview.code>
<\vibe:chart.empty
    class="max-w-lg mx-auto"
    :height="220"
    titleTag="p"
    title="No chart data available"
    description="Connect a dataset or adjust your active date filter to render metrics."
/>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:chart.empty
                        class="max-w-lg mx-auto"
                        :height="220"
                        titleTag="p"
                        :title="__('docs/chart.states.empty_title')"
                        :description="__('docs/chart.states.empty_desc')"
                    />
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="state-responsive" class="text-base font-semibold text-foreground">{{ __('docs/chart.states.height_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.states.height_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.states.height_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.states.height_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart
            id="chart-responsive-height"
            height="clamp(180px, 26vw, 260px)"
            :config="[
                'type' => 'line',
                'data' => [
                    'labels' => {!! $phpArr(__('docs/chart.line.months')) !!},
                    'datasets' => [['label' => {!! $phpStr(__('docs/chart.states.responsive_dataset')) !!}, 'data' => [24, 38, 34, 49, 61, 74], 'borderColor' => 'chart-2', 'fill' => true]],
                ],
            ]"
        />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.states.height_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.states.height_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-responsive-height" height="clamp(180px, 26vw, 260px)" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.months'),
                                    'datasets' => [['label' => __('docs/chart.states.responsive_dataset'), 'data' => [24, 38, 34, 49, 61, 74], 'borderColor' => 'chart-2', 'fill' => true]],
                                ],
                            ]" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>

    <x-docs.ui.callout variant="info" :title="__('docs/chart.states.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/chart.states.callout_desc')) !!}
    </x-docs.ui.callout>
</x-docs.ui.section>

{{-- 13. Pure JS API --}}
<x-docs.ui.section id="direct-js" :title="__('docs/chart.direct_js.title')" :description="__('docs/chart.direct_js.desc')" :badge="__('docs/chart.direct_js.badge')" badgeVariant="info" divider>
    <vibe:preview vibe:toc:ignore :title="__('docs/chart.direct_js.preview_title')">
        <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <\vibe:card.title>{{ __('docs/chart.direct_js.card_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.direct_js.card_desc') }}</\vibe:card.description>
            </div>
            <div class="flex items-center gap-2">
                <\vibe:button variant="secondary" @click="randomizeRadar()">Update Data</\vibe:button>
                <\vibe:button variant="secondary" @click="VibeChart.download('#standalone-radar-demo', 'radar-benchmark.png')">Export PNG</\vibe:button>
            </div>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <div class="w-full h-72"><canvas id="standalone-radar-demo"></canvas></div>
    </\vibe:card.content>
</\vibe:card>
<script>
    document.addEventListener('vibe-chart-ready', () => {
        VibeChart.create('#standalone-radar-demo', {
            type: 'radar',
            data: {
                labels: {!! $phpArr(__('docs/chart.direct_js.labels')) !!},
                datasets: [
                    { label: 'Vibe UI', data: [94, 88, 96, 90, 92, 95], borderColor: 'primary', backgroundColor: 'primary/20' },
                    { label: 'Industry Avg', data: [70, 75, 68, 65, 80, 78], borderColor: 'muted-foreground', backgroundColor: 'muted-foreground/15' },
                ],
            },
        });
    });

    VibeChart.download('#standalone-radar-demo', 'radar-benchmark.png');
</script>
        </vibe:preview.code>
        <div
            class="w-full p-4 sm:p-6"
            x-data="{
                radar: {{ \Illuminate\Support\Js::from($radarState) }},
                randomizeRadar() {
                    window.VibeChart?.update('#standalone-radar-demo', {
                        datasets: [
                            {
                                label: 'Vibe UI',
                                data: Array.from({ length: 6 }, () => Math.floor(Math.random() * 20) + 80),
                                borderColor: 'primary',
                                backgroundColor: 'primary/20',
                            },
                            {
                                label: this.radar.industryAvgLabel,
                                data: [70, 75, 68, 65, 80, 78],
                                borderColor: 'muted-foreground',
                                backgroundColor: 'muted-foreground/15',
                            },
                        ],
                    });
                }
            }"
        >
            <vibe:card>
                <vibe:card.header>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <vibe:card.title>{{ __('docs/chart.direct_js.card_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.direct_js.card_desc')) !!}</vibe:card.description>
                        </div>
                        <div class="flex items-center gap-2">
                            <vibe:button :x-data="false" variant="secondary" @click="randomizeRadar()">{{ __('docs/chart.direct_js.btn_update') }}</vibe:button>
                            <vibe:button :x-data="false" variant="secondary" @click="window.VibeChart?.download('#standalone-radar-demo', 'radar-benchmark.png')">{{ __('docs/chart.direct_js.btn_export') }}</vibe:button>
                        </div>
                    </div>
                </vibe:card.header>
                <vibe:card.content>
                    <div class="w-full h-72 flex items-center justify-center">
                        <canvas id="standalone-radar-demo" class="max-h-72" role="img" aria-label="{{ __('docs/chart.direct_js.card_title') }}"></canvas>
                    </div>
                </vibe:card.content>
            </vibe:card>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- 14. API Reference --}}
<x-docs.ui.section id="api-reference" :title="__('docs/chart.props.title')" :description="__('docs/chart.props.desc')" divider>
    <div id="referensi-api" class="space-y-8">
        <div class="space-y-2.5">
            <h3 id="api-chart" class="text-base font-semibold text-foreground">{{ __('docs/chart.props.blade_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/chart.props.blade_items')" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-chart-slots" class="text-base font-semibold text-foreground">{{ __('docs/chart.props.slots_title') }}</h3>
            <x-docs.ui.props-table mode="slots" :items="__('docs/chart.props.slots_items')" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-chart-options" class="text-base font-semibold text-foreground">{{ __('docs/chart.props.shorthand_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/chart.props.shorthand_items')" />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-chart-js" class="text-base font-semibold text-foreground">{{ __('docs/chart.props.js_api_title') }}</h3>
            <x-docs.ui.props-table
                :items="__('docs/chart.props.js_api_items')"
                :headers="[
                    __('docs/chart.props.js_api_headers.method'),
                    __('docs/chart.props.js_api_headers.returns'),
                    __('docs/chart.props.js_api_headers.description'),
                ]"
            />
        </div>

        <div class="space-y-2.5">
            <h3 id="api-chart-events" class="text-base font-semibold text-foreground">{{ __('docs/chart.props.events_title') }}</h3>
            <x-docs.ui.props-table mode="events" :items="__('docs/chart.props.events_items')" />
        </div>

        <x-docs.ui.callout variant="info" :title="__('docs/chart.props.chartjs_callout_title')">
            {!! \App\Support\DocsText::inline(__('docs/chart.props.chartjs_callout_desc')) !!}
        </x-docs.ui.callout>
    </div>
</x-docs.ui.section>
