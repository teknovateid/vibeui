@php
    $phpArr = static fn (array $items): string => "['" . implode("', '", array_map(static fn ($v) => str_replace("'", "\\'", (string) $v), $items)) . "']";
    $phpStr = static fn (string $v): string => "'" . str_replace("'", "\\'", $v) . "'";
    $dbCategories = $categoryMetrics ?? \App\Models\SalesMetric::where('month', 'Total')->orderByDesc('revenue')->get();
@endphp

{{-- 5. Bar & Orientation Suite --}}
<x-docs.ui.section id="bar-chart" :title="__('docs/chart.bar.title')" :description="__('docs/chart.bar.desc')" :badge="__('docs/chart.bar.badge')" badgeVariant="primary" divider>
    <div class="space-y-6">
        {{-- 5.1 Vertical Grouped Bar --}}
        <div class="space-y-2.5">
            <h3 id="bar-vertical" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.vertical_card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.vertical_card_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.vertical_card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.vertical_card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.labels')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.bar.datasets.q1')) !!}, 'data' => [44, 55, 57, 56, 61], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80'],
                    ['label' => {!! $phpStr(__('docs/chart.bar.datasets.q2')) !!}, 'data' => [76, 85, 101, 98, 87], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80'],
                ],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.vertical_card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.bar.vertical_card_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-vertical" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.labels'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.bar.datasets.q1'), 'data' => [44, 55, 57, 56, 61], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80', 'borderWidth' => 1.5, 'borderRadius' => 6],
                                        ['label' => __('docs/chart.bar.datasets.q2'), 'data' => [76, 85, 101, 98, 87], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80', 'borderWidth' => 1.5, 'borderRadius' => 6],
                                    ],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 5.2 Horizontal Bar --}}
        <div class="space-y-2.5">
            <h3 id="bar-horizontal" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.horizontal_card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.horizontal_card_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.horizontal_card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.horizontal_card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.bar.datasets.revenue_m')) !!},
                    'data' => [385, 275, 195, 145, 88],
                    'borderColor' => 'chart-1',
                    'backgroundColor' => ['chart-1/85', 'chart-2/85', 'chart-3/85', 'chart-4/85', 'chart-5/85'],
                ]],
            ],
            'options' => [
                'indexAxis' => 'y',
                'plugins' => ['tooltip' => ['prefix' => 'Rp ', 'suffix' => ' Jt']],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.horizontal_card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.bar.horizontal_card_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-horizontal" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.labels'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.bar.datasets.revenue_m'),
                                        'data' => [385, 275, 195, 145, 88],
                                        'borderColor' => 'chart-1',
                                        'backgroundColor' => ['chart-1/85', 'chart-2/85', 'chart-3/85', 'chart-4/85', 'chart-5/85'],
                                        'borderWidth' => 1.5,
                                        'borderRadius' => 6,
                                    ]],
                                ],
                                'options' => [
                                    'indexAxis' => 'y',
                                    'plugins' => ['tooltip' => ['prefix' => 'Rp ', 'suffix' => ' Jt']],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 5.3 Vertical Stacked Bar --}}
        <div class="space-y-2.5">
            <h3 id="bar-stacked-vertical" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.stacked_vertical_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.stacked_vertical_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.stacked_vertical_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.stacked_vertical_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.months_short')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.bar.channels.dine_in')) !!}, 'data' => [32, 36, 40, 38, 45, 52], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80'],
                    ['label' => {!! $phpStr(__('docs/chart.bar.channels.takeaway')) !!}, 'data' => [18, 22, 24, 21, 28, 30], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80'],
                    ['label' => {!! $phpStr(__('docs/chart.bar.channels.delivery')) !!}, 'data' => [12, 15, 18, 20, 22, 26], 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/80'],
                ],
            ],
            'options' => [
                'scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true]],
            ],
        ]" :height="250" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.stacked_vertical_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.bar.stacked_vertical_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-stacked-v" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.months_short'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.bar.channels.dine_in'), 'data' => [32, 36, 40, 38, 45, 52], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80'],
                                        ['label' => __('docs/chart.bar.channels.takeaway'), 'data' => [18, 22, 24, 21, 28, 30], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80'],
                                        ['label' => __('docs/chart.bar.channels.delivery'), 'data' => [12, 15, 18, 20, 22, 26], 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/80'],
                                    ],
                                ],
                                'options' => ['scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true]]],
                            ]" :height="250" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 5.4 Horizontal Stacked Bar --}}
        <div class="space-y-2.5">
            <h3 id="bar-stacked-horizontal" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.stacked_horizontal_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.stacked_horizontal_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.stacked_horizontal_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.stacked_horizontal_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.months_short')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.bar.channels.dine_in')) !!}, 'data' => [32, 36, 40, 38, 45, 52], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80'],
                    ['label' => {!! $phpStr(__('docs/chart.bar.channels.takeaway')) !!}, 'data' => [18, 22, 24, 21, 28, 30], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80'],
                    ['label' => {!! $phpStr(__('docs/chart.bar.channels.delivery')) !!}, 'data' => [12, 15, 18, 20, 22, 26], 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/80'],
                ],
            ],
            'options' => [
                'indexAxis' => 'y',
                'scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true]],
            ],
        ]" :height="250" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.stacked_horizontal_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.bar.stacked_horizontal_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-stacked-h" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.months_short'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.bar.channels.dine_in'), 'data' => [32, 36, 40, 38, 45, 52], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80'],
                                        ['label' => __('docs/chart.bar.channels.takeaway'), 'data' => [18, 22, 24, 21, 28, 30], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80'],
                                        ['label' => __('docs/chart.bar.channels.delivery'), 'data' => [12, 15, 18, 20, 22, 26], 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/80'],
                                    ],
                                ],
                                'options' => [
                                    'indexAxis' => 'y',
                                    'scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true]],
                                ],
                            ]" :height="250" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 5.5 Floating Range Bar --}}
        <div class="space-y-2.5">
            <h3 id="bar-floating" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.floating_card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.floating_card_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.floating_card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.floating_card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.bar.datasets.range_sla')) !!},
                    'data' => [[8, 16], [5, 12], [3, 9], [10, 22], [12, 28]],
                    'borderColor' => 'info',
                    'backgroundColor' => 'info/45',
                    'borderRadius' => 6,
                    'borderSkipped' => false,
                ]],
            ],
        ]" :height="250" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.floating_card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.bar.floating_card_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-floating" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.labels'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.bar.datasets.range_sla'),
                                        'data' => [[8, 16], [5, 12], [3, 9], [10, 22], [12, 28]],
                                        'borderColor' => 'info',
                                        'backgroundColor' => 'info/45',
                                        'borderWidth' => 1.5,
                                        'borderRadius' => 6,
                                        'borderSkipped' => false,
                                    ]],
                                ],
                            ]" :height="250" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 5.6 Diverging Profit/Loss (+/- Bar) --}}
        <div class="space-y-2.5">
            <h3 id="bar-diverging" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.diverging_card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.diverging_card_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.diverging_card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.diverging_card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.months_short')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.bar.datasets.net_variance')) !!},
                    'data' => [14, -7, 19, -11, 23, 31],
                    'borderColor' => ['chart-2', 'destructive', 'chart-2', 'destructive', 'chart-2', 'chart-2'],
                    'backgroundColor' => ['chart-2/75', 'destructive/75', 'chart-2/75', 'destructive/75', 'chart-2/75', 'chart-2/75'],
                ]],
            ],
            'options' => ['plugins' => ['tooltip' => ['prefix' => 'Rp ', 'suffix' => ' Jt']]],
        ]" :height="250" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.diverging_card_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.bar.diverging_card_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-diverging" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.months_short'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.bar.datasets.net_variance'),
                                        'data' => [14, -7, 19, -11, 23, 31],
                                        'borderColor' => ['chart-2', 'destructive', 'chart-2', 'destructive', 'chart-2', 'chart-2'],
                                        'backgroundColor' => ['chart-2/75', 'destructive/75', 'chart-2/75', 'destructive/75', 'chart-2/75', 'chart-2/75'],
                                        'borderWidth' => 1.5,
                                        'borderRadius' => 6,
                                    ]],
                                ],
                                'options' => ['plugins' => ['tooltip' => ['prefix' => 'Rp ', 'suffix' => ' Jt']]],
                            ]" :height="250" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 5.7 Grouped Stacks --}}
        <div class="space-y-2.5">
            <h3 id="bar-stack-groups" class="text-base font-semibold text-foreground">{{ __('docs/chart.bar.stack_groups_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.bar.stack_groups_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.bar.stack_groups_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.bar.stack_groups_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.bar.months_short')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.bar.stack_groups_series.online')) !!}, 'data' => [28, 34, 39, 36, 44, 51], 'stack' => 'actual', 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80', 'barPercentage' => 0.78],
                    ['label' => {!! $phpStr(__('docs/chart.bar.stack_groups_series.offline')) !!}, 'data' => [22, 25, 27, 29, 31, 35], 'stack' => 'actual', 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80', 'barPercentage' => 0.78],
                    ['label' => {!! $phpStr(__('docs/chart.bar.stack_groups_series.target')) !!}, 'data' => [48, 55, 62, 68, 72, 82], 'stack' => 'target', 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/65', 'barPercentage' => 0.78],
                ],
            ],
            'options' => [
                'scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.bar.stack_groups_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.bar.stack_groups_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bar-stack-groups" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.bar.months_short'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.bar.stack_groups_series.online'), 'data' => [28, 34, 39, 36, 44, 51], 'stack' => 'actual', 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/80', 'barPercentage' => 0.78],
                                        ['label' => __('docs/chart.bar.stack_groups_series.offline'), 'data' => [22, 25, 27, 29, 31, 35], 'stack' => 'actual', 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/80', 'barPercentage' => 0.78],
                                        ['label' => __('docs/chart.bar.stack_groups_series.target'), 'data' => [48, 55, 62, 68, 72, 82], 'stack' => 'target', 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/65', 'barPercentage' => 0.78],
                                    ],
                                ],
                                'options' => ['scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true]]],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>

    <x-docs.ui.callout variant="info" :title="__('docs/chart.bar.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/chart.bar.callout_desc')) !!}
    </x-docs.ui.callout>
</x-docs.ui.section>

{{-- 6. Line & Area Suite --}}
<x-docs.ui.section id="line-chart" :title="__('docs/chart.line.title')" :description="__('docs/chart.line.desc')" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="line-smooth-area" class="text-base font-semibold text-foreground">{{ __('docs/chart.line.area_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.line.area_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.line.area_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.line.area_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.line.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.line.datasets.visitors')) !!},
                    'data' => [1240, 1520, 1490, 1980, 2340, 3120, 2890],
                    'borderColor' => 'chart-1',
                    'backgroundColor' => 'chart-1/20',
                    'fill' => true,
                    'tension' => 0.4,
                ]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.line.area_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.line.area_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-line-area" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.labels'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.line.datasets.visitors'),
                                        'data' => [1240, 1520, 1490, 1980, 2340, 3120, 2890],
                                        'borderColor' => 'chart-1',
                                        'backgroundColor' => 'chart-1/20',
                                        'fill' => true,
                                        'tension' => 0.4,
                                    ]],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="line-multi-dashed" class="text-base font-semibold text-foreground">{{ __('docs/chart.line.dashed_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.line.dashed_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.line.dashed_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.line.dashed_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.line.months')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.line.datasets.actual')) !!}, 'data' => [45, 59, 64, 58, 76, 92], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/15', 'fill' => true],
                    ['label' => {!! $phpStr(__('docs/chart.line.datasets.target')) !!}, 'data' => [50, 55, 60, 65, 72, 85], 'borderColor' => 'chart-3', 'borderDash' => [6, 4], 'fill' => false],
                ],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.line.dashed_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.line.dashed_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-line-dashed" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.months'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.line.datasets.actual'), 'data' => [45, 59, 64, 58, 76, 92], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/15', 'fill' => true],
                                        ['label' => __('docs/chart.line.datasets.target'), 'data' => [50, 55, 60, 65, 72, 85], 'borderColor' => 'chart-3', 'borderDash' => [6, 4], 'fill' => false],
                                    ],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="line-stepped" class="text-base font-semibold text-foreground">{{ __('docs/chart.line.stepped_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.line.stepped_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.line.stepped_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.line.stepped_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.line.months')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.line.datasets.tier_rate')) !!},
                    'data' => [25, 25, 35, 35, 45, 45],
                    'borderColor' => 'chart-4',
                    'backgroundColor' => 'chart-4/15',
                    'stepped' => true,
                    'fill' => true,
                ]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.line.stepped_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.line.stepped_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-line-stepped" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.months'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.line.datasets.tier_rate'),
                                        'data' => [25, 25, 35, 35, 45, 45],
                                        'borderColor' => 'chart-4',
                                        'backgroundColor' => 'chart-4/15',
                                        'stepped' => true,
                                        'fill' => true,
                                    ]],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 6.4 Stacked Area Chart --}}
        <div class="space-y-2.5">
            <h3 id="line-stacked-area" class="text-base font-semibold text-foreground">{{ __('docs/chart.line.stacked_area_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.line.stacked_area_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.line.stacked_area_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.line.stacked_area_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.line.months')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.line.stacked_series.cashier')) !!}, 'data' => [18, 22, 26, 24, 30, 34], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/25', 'fill' => true],
                    ['label' => {!! $phpStr(__('docs/chart.line.stacked_series.qr')) !!}, 'data' => [12, 16, 19, 23, 27, 32], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/25', 'fill' => true],
                    ['label' => {!! $phpStr(__('docs/chart.line.stacked_series.delivery')) !!}, 'data' => [8, 11, 14, 15, 19, 22], 'borderColor' => 'chart-4', 'backgroundColor' => 'chart-4/25', 'fill' => true],
                ],
            ],
            'options' => [
                'interaction' => ['mode' => 'index', 'intersect' => false],
                'scales' => ['y' => ['stacked' => true]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.line.stacked_area_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.line.stacked_area_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-area-stacked" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.months'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.line.stacked_series.cashier'), 'data' => [18, 22, 26, 24, 30, 34], 'borderColor' => 'chart-1', 'backgroundColor' => 'chart-1/25', 'fill' => true],
                                        ['label' => __('docs/chart.line.stacked_series.qr'), 'data' => [12, 16, 19, 23, 27, 32], 'borderColor' => 'chart-2', 'backgroundColor' => 'chart-2/25', 'fill' => true],
                                        ['label' => __('docs/chart.line.stacked_series.delivery'), 'data' => [8, 11, 14, 15, 19, 22], 'borderColor' => 'chart-4', 'backgroundColor' => 'chart-4/25', 'fill' => true],
                                    ],
                                ],
                                'options' => [
                                    'interaction' => ['mode' => 'index', 'intersect' => false],
                                    'scales' => ['y' => ['stacked' => true]],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 6.5 Boundary Fill Above / Below Origin --}}
        <div class="space-y-2.5">
            <h3 id="line-above-below" class="text-base font-semibold text-foreground">{{ __('docs/chart.line.boundary_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.line.boundary_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.line.boundary_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.line.boundary_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.line.months')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.line.datasets.net_cashflow')) !!},
                    'data' => [16, -9, 24, -14, 19, 32],
                    'borderColor' => 'primary',
                    'fill' => [
                        'target' => 'origin',
                        'above' => 'chart-2/25',
                        'below' => 'destructive/25',
                    ],
                ]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.line.boundary_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.line.boundary_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-area-above-below" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.months'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.line.datasets.net_cashflow'),
                                        'data' => [16, -9, 24, -14, 19, 32],
                                        'borderColor' => 'primary',
                                        'fill' => [
                                            'target' => 'origin',
                                            'above' => 'chart-2/25',
                                            'below' => 'destructive/25',
                                        ],
                                    ]],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 6.6 Point Styles & Dynamic Segment Styling --}}
        <div class="space-y-2.5">
            <h3 id="line-segment-points" class="text-base font-semibold text-foreground">{{ __('docs/chart.line.segments_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.line.segments_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.line.segments_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.line.segments_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.line.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.line.datasets.sla_uptime')) !!},
                    'data' => [99, 98, 94, 92, 97, 99, 100],
                    'borderColor' => 'chart-2',
                    'pointStyle' => 'rectRounded',
                    'pointRadius' => 6,
                    'pointHoverRadius' => 8,
                    'segment' => [
                        'borderColor' => 'ctx => ctx.p0.parsed.y < 96 || ctx.p1.parsed.y < 96 ? \'#ef4444\' : \'#10b981\'',
                        'borderDash' => 'ctx => ctx.p1.parsed.y < 96 ? [6, 4] : undefined',
                    ],
                ]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.line.segments_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.line.segments_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-line-segments-points" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => __('docs/chart.line.labels'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.line.datasets.sla_uptime'),
                                        'data' => [99, 98, 94, 92, 97, 99, 100],
                                        'borderColor' => 'chart-2',
                                        'pointStyle' => 'rectRounded',
                                        'pointRadius' => 6,
                                        'pointHoverRadius' => 8,
                                        'segment' => [
                                            'borderColor' => 'ctx => ctx.p0.parsed.y < 96 || ctx.p1.parsed.y < 96 ? \'#ef4444\' : \'#10b981\'',
                                            'borderDash' => 'ctx => ctx.p1.parsed.y < 96 ? [6, 4] : undefined',
                                        ],
                                    ]],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- 7. Circular & Radial Gallery --}}
<x-docs.ui.section id="circular-radial" :title="__('docs/chart.radial.title')" :description="__('docs/chart.radial.desc')" :badge="__('docs/chart.radial.badge')" badgeVariant="info" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="chart-type-doughnut" class="text-base font-semibold text-foreground">{{ __('docs/chart.radial.donut_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.radial.donut_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-lg mx-auto">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.radial.donut_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.radial.donut_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'doughnut',
            'data' => [
                'labels' => $dbCategories->pluck('category')->toArray(),
                'datasets' => [[
                    'data' => $dbCategories->pluck('revenue')->map(fn($v) => round($v / 1000000))->toArray(),
                    'backgroundColor' => ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'],
                    'borderWidth' => 2,
                ]],
            ],
            'options' => ['cutout' => '68%'],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-lg mx-auto">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.radial.donut_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.radial.donut_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-doughnut-db" :config="[
                                'type' => 'doughnut',
                                'data' => [
                                    'labels' => $dbCategories->pluck('category')->toArray(),
                                    'datasets' => [[
                                        'data' => $dbCategories->pluck('revenue')->map(fn($v) => round($v / 1000000))->toArray(),
                                        'backgroundColor' => ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'],
                                        'borderWidth' => 2,
                                    ]],
                                ],
                                'options' => ['cutout' => '68%'],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="chart-type-gauge" class="text-base font-semibold text-foreground">{{ __('docs/chart.radial.gauge_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.radial.gauge_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-lg mx-auto">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.radial.gauge_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.radial.gauge_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <div class="relative">
            <\vibe:chart :config="[
                'type' => 'doughnut',
                'data' => [
                    'labels' => {!! $phpArr(__('docs/chart.radial.gauge_labels')) !!},
                    'datasets' => [['data' => [82, 18], 'backgroundColor' => ['chart-2', 'muted/30'], 'borderWidth' => 0]],
                ],
                'options' => [
                    'rotation' => -90,
                    'circumference' => 180,
                    'cutout' => '75%',
                    'plugins' => ['legend' => ['position' => 'bottom', 'align' => 'center']],
                ],
            ]" :height="240" />
            <div class="pointer-events-none absolute inset-x-0 bottom-10 text-center">
                <span class="block text-2xl font-bold text-foreground">82%</span>
                <span class="block text-xs text-muted-foreground">{{ __('docs/chart.radial.gauge_center_label') }}</span>
            </div>
        </div>
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-lg mx-auto">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.radial.gauge_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.radial.gauge_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <div class="relative">
                                <vibe:chart id="chart-gauge-half" :config="[
                                    'type' => 'doughnut',
                                    'data' => [
                                        'labels' => __('docs/chart.radial.gauge_labels'),
                                        'datasets' => [[
                                            'data' => [82, 18],
                                            'backgroundColor' => ['chart-2', 'muted/30'],
                                            'borderWidth' => 0,
                                        ]],
                                    ],
                                    'options' => [
                                        'rotation' => -90,
                                        'circumference' => 180,
                                        'cutout' => '75%',
                                        'plugins' => ['legend' => ['position' => 'bottom', 'align' => 'center']],
                                    ],
                                ]" :height="240" />
                                <div class="pointer-events-none absolute inset-x-0 bottom-10 text-center">
                                    <span class="block text-2xl font-bold text-foreground">82%</span>
                                    <span class="block text-[11px] text-muted-foreground">{{ __('docs/chart.radial.gauge_center_label') }}</span>
                                </div>
                            </div>
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="chart-type-pie" class="text-base font-semibold text-foreground">{{ __('docs/chart.radial.pie_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.radial.pie_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-lg mx-auto">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.radial.pie_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.radial.pie_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'pie',
            'data' => [
                'labels' => $dbCategories->pluck('category')->toArray(),
                'datasets' => [[
                    'data' => $dbCategories->pluck('orders_count')->toArray(),
                    'backgroundColor' => ['primary', 'info', 'success', 'warning', 'destructive'],
                    'borderWidth' => 2,
                ]],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-lg mx-auto">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.radial.pie_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.radial.pie_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-pie-db" :config="[
                                'type' => 'pie',
                                'data' => [
                                    'labels' => $dbCategories->pluck('category')->toArray(),
                                    'datasets' => [[
                                        'data' => $dbCategories->pluck('orders_count')->toArray(),
                                        'backgroundColor' => ['primary', 'info', 'success', 'warning', 'destructive'],
                                        'borderWidth' => 2,
                                    ]],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="chart-type-radar" class="text-base font-semibold text-foreground">{{ __('docs/chart.radial.radar_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.radial.radar_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-xl mx-auto">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.radial.radar_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.radial.radar_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'radar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.radial.radar_labels')) !!},
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.radial.radar_datasets.vibe')) !!}, 'data' => [95, 90, 98, 88, 92, 96], 'borderColor' => 'primary', 'backgroundColor' => 'primary/20'],
                    ['label' => {!! $phpStr(__('docs/chart.radial.radar_datasets.avg')) !!}, 'data' => [72, 76, 70, 68, 80, 75], 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/15'],
                ],
            ],
            'options' => ['scales' => ['r' => ['suggestedMin' => 0, 'suggestedMax' => 100]]],
        ]" :height="280" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-xl mx-auto">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.radial.radar_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.radial.radar_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-radar-blade" :config="[
                                'type' => 'radar',
                                'data' => [
                                    'labels' => __('docs/chart.radial.radar_labels'),
                                    'datasets' => [
                                        ['label' => __('docs/chart.radial.radar_datasets.vibe'), 'data' => [95, 90, 98, 88, 92, 96], 'borderColor' => 'primary', 'backgroundColor' => 'primary/20'],
                                        ['label' => __('docs/chart.radial.radar_datasets.avg'), 'data' => [72, 76, 70, 68, 80, 75], 'borderColor' => 'chart-3', 'backgroundColor' => 'chart-3/15'],
                                    ],
                                ],
                                'options' => ['scales' => ['r' => ['suggestedMin' => 0, 'suggestedMax' => 100]]],
                            ]" :height="280" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="chart-type-polar" class="text-base font-semibold text-foreground">{{ __('docs/chart.radial.polar_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.radial.polar_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-xl mx-auto">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.radial.polar_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.radial.polar_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'polarArea',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.radial.polar_labels')) !!},
                'datasets' => [['label' => {!! $phpStr(__('docs/chart.radial.polar_dataset')) !!}, 'data' => [38, 28, 16, 12, 6]]],
            ],
        ]" :height="280" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-xl mx-auto">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.radial.polar_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.radial.polar_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-polar-blade" :config="[
                                'type' => 'polarArea',
                                'data' => [
                                    'labels' => __('docs/chart.radial.polar_labels'),
                                    'datasets' => [[
                                        'label' => __('docs/chart.radial.polar_dataset'),
                                        'data' => [38, 28, 16, 12, 6],
                                    ]],
                                ],
                            ]" :height="280" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- 7.6 Multi-Series Pie --}}
        <div class="space-y-2.5">
            <h3 id="chart-type-multi-pie" class="text-base font-semibold text-foreground">{{ __('docs/chart.radial.multi_pie_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.radial.multi_pie_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-xl mx-auto">
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.radial.multi_pie_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.radial.multi_pie_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'pie',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.radial.multi_pie_labels')) !!},
                'datasets' => [
                    ['label' => '2026', 'data' => [48, 24, 18, 10], 'backgroundColor' => ['chart-1', 'chart-2', 'chart-3', 'chart-4']],
                    ['label' => '2025', 'data' => [38, 28, 24, 10], 'backgroundColor' => ['chart-1/55', 'chart-2/55', 'chart-3/55', 'chart-4/55']],
                ],
            ],
        ]" :height="280" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-xl mx-auto">
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.radial.multi_pie_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.radial.multi_pie_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-pie-multi-series" :config="[
                                'type' => 'pie',
                                'data' => [
                                    'labels' => __('docs/chart.radial.multi_pie_labels'),
                                    'datasets' => [
                                        ['label' => '2026', 'data' => [48, 24, 18, 10], 'backgroundColor' => ['chart-1', 'chart-2', 'chart-3', 'chart-4']],
                                        ['label' => '2025', 'data' => [38, 28, 24, 10], 'backgroundColor' => ['chart-1/55', 'chart-2/55', 'chart-3/55', 'chart-4/55']],
                                    ],
                                ],
                            ]" :height="280" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- 8. Scatter & Bubble --}}
<x-docs.ui.section id="relational-charts" :title="__('docs/chart.relational.title')" :description="__('docs/chart.relational.desc')" :badge="__('docs/chart.relational.badge')" badgeVariant="outline" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="chart-type-scatter" class="text-base font-semibold text-foreground">{{ __('docs/chart.relational.scatter_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.relational.scatter_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.relational.scatter_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.relational.scatter_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'scatter',
            'data' => [
                'datasets' => [
                    [
                        'label' => {!! $phpStr(__('docs/chart.relational.scatter_series_a')) !!},
                        'data' => [['x' => 18, 'y' => 145], ['x' => 22, 'y' => 132], ['x' => 28, 'y' => 104], ['x' => 35, 'y' => 76]],
                        'borderColor' => 'chart-1',
                        'backgroundColor' => 'chart-1/65',
                        'pointRadius' => 6,
                    ],
                    [
                        'label' => {!! $phpStr(__('docs/chart.relational.scatter_series_b')) !!},
                        'data' => [['x' => 15, 'y' => 120], ['x' => 25, 'y' => 98], ['x' => 32, 'y' => 112], ['x' => 45, 'y' => 68]],
                        'borderColor' => 'chart-2',
                        'backgroundColor' => 'chart-2/65',
                        'pointRadius' => 6,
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
                            <vibe:card.title>{{ __('docs/chart.relational.scatter_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.relational.scatter_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-scatter-demo" :config="[
                                'type' => 'scatter',
                                'data' => [
                                    'datasets' => [
                                        [
                                            'label' => __('docs/chart.relational.scatter_series_a'),
                                            'data' => [['x' => 18, 'y' => 145], ['x' => 22, 'y' => 132], ['x' => 28, 'y' => 104], ['x' => 35, 'y' => 76], ['x' => 42, 'y' => 58]],
                                            'borderColor' => 'chart-1',
                                            'backgroundColor' => 'chart-1/65',
                                            'pointRadius' => 6,
                                        ],
                                        [
                                            'label' => __('docs/chart.relational.scatter_series_b'),
                                            'data' => [['x' => 15, 'y' => 120], ['x' => 25, 'y' => 98], ['x' => 32, 'y' => 112], ['x' => 45, 'y' => 68], ['x' => 52, 'y' => 44]],
                                            'borderColor' => 'chart-2',
                                            'backgroundColor' => 'chart-2/65',
                                            'pointRadius' => 6,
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
            <h3 id="chart-type-bubble" class="text-base font-semibold text-foreground">{{ __('docs/chart.relational.bubble_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.relational.bubble_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.relational.bubble_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.relational.bubble_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bubble',
            'data' => [
                'datasets' => [
                    [
                        'label' => {!! $phpStr(__('docs/chart.relational.bubble_series_a')) !!},
                        'data' => [['x' => 15, 'y' => 22, 'r' => 9], ['x' => 28, 'y' => 38, 'r' => 16], ['x' => 44, 'y' => 32, 'r' => 13]],
                        'borderColor' => 'chart-4',
                        'backgroundColor' => 'chart-4/50',
                    ],
                    [
                        'label' => {!! $phpStr(__('docs/chart.relational.bubble_series_b')) !!},
                        'data' => [['x' => 20, 'y' => 45, 'r' => 12], ['x' => 36, 'y' => 27, 'r' => 15], ['x' => 50, 'y' => 48, 'r' => 18]],
                        'borderColor' => 'chart-3',
                        'backgroundColor' => 'chart-3/50',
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
                            <vibe:card.title>{{ __('docs/chart.relational.bubble_title') }}</vibe:card.title>
                            <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.relational.bubble_desc')) !!}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-bubble-demo" :config="[
                                'type' => 'bubble',
                                'data' => [
                                    'datasets' => [
                                        [
                                            'label' => __('docs/chart.relational.bubble_series_a'),
                                            'data' => [['x' => 15, 'y' => 22, 'r' => 9], ['x' => 28, 'y' => 38, 'r' => 16], ['x' => 44, 'y' => 32, 'r' => 13]],
                                            'borderColor' => 'chart-4',
                                            'backgroundColor' => 'chart-4/50',
                                        ],
                                        [
                                            'label' => __('docs/chart.relational.bubble_series_b'),
                                            'data' => [['x' => 20, 'y' => 45, 'r' => 12], ['x' => 36, 'y' => 27, 'r' => 15], ['x' => 50, 'y' => 48, 'r' => 18]],
                                            'borderColor' => 'chart-3',
                                            'backgroundColor' => 'chart-3/50',
                                        ],
                                    ],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- 9. Mixed & Sparkline --}}
<x-docs.ui.section id="mixed-sparkline" :title="__('docs/chart.mixed.title')" :description="__('docs/chart.mixed.desc')" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="chart-type-mixed" class="text-base font-semibold text-foreground">{{ __('docs/chart.mixed.card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.mixed.card_title')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <\vibe:card.title>{{ __('docs/chart.mixed.card_title') }}</\vibe:card.title>
        <\vibe:card.description>{{ __('docs/chart.mixed.card_desc') }}</\vibe:card.description>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.mixed.labels')) !!},
                'datasets' => [
                    ['type' => 'bar', 'label' => {!! $phpStr(__('docs/chart.mixed.datasets.orders')) !!}, 'data' => [120, 190, 150, 220, 280, 310, 350], 'borderColor' => 'primary', 'backgroundColor' => 'primary/20', 'yAxisID' => 'y'],
                    ['type' => 'line', 'label' => {!! $phpStr(__('docs/chart.mixed.datasets.conversion')) !!}, 'data' => [15, 22, 18, 28, 35, 39, 44], 'borderColor' => 'chart-2', 'yAxisID' => 'y1'],
                ],
            ],
            'options' => [
                'scales' => [
                    'y' => ['position' => 'left'],
                    'y1' => ['position' => 'right', 'grid' => ['drawOnChartArea' => false]],
                ],
            ],
        ]" :height="260" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <vibe:card.title>{{ __('docs/chart.mixed.card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.mixed.card_desc') }}</vibe:card.description>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-mixed-demo" :config="[
                                'type' => 'bar',
                                'data' => [
                                    'labels' => __('docs/chart.mixed.labels'),
                                    'datasets' => [
                                        [
                                            'type' => 'bar',
                                            'label' => __('docs/chart.mixed.datasets.orders'),
                                            'data' => [120, 190, 150, 220, 280, 310, 350],
                                            'borderColor' => 'primary',
                                            'backgroundColor' => 'primary/20',
                                            'borderWidth' => 1.5,
                                            'borderRadius' => 6,
                                            'yAxisID' => 'y',
                                        ],
                                        [
                                            'type' => 'line',
                                            'label' => __('docs/chart.mixed.datasets.conversion'),
                                            'data' => [15, 22, 18, 28, 35, 39, 44],
                                            'borderColor' => 'chart-2',
                                            'backgroundColor' => 'chart-2/15',
                                            'borderWidth' => 2.5,
                                            'yAxisID' => 'y1',
                                        ],
                                    ],
                                ],
                                'options' => [
                                    'scales' => [
                                        'y' => ['position' => 'left'],
                                        'y1' => ['position' => 'right', 'grid' => ['drawOnChartArea' => false]],
                                    ],
                                ],
                            ]" :height="260" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="sparkline-revenue" class="text-base font-semibold text-foreground">{{ __('docs/chart.mixed.sparkline_cards.revenue_heading') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.mixed.sparkline_cards.revenue_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-xs p-4 flex flex-col justify-between gap-2">
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-medium text-muted-foreground">{{ __('docs/chart.mixed.sparkline_cards.revenue_title') }}</span>
            <div class="text-xl font-bold text-foreground">Rp 84.5 Jt</div>
        </div>
        <\vibe:badge variant="success" class="rounded-full">+14.2%</\vibe:badge>
    </div>
    <\vibe:chart :sparkline="true" :height="54" :config="[
        'type' => 'line',
        'data' => ['labels' => ['1', '2', '3', '4', '5', '6', '7'], 'datasets' => [['data' => [18, 22, 19, 27, 25, 32, 38], 'borderColor' => 'success', 'backgroundColor' => 'success/15', 'fill' => true, 'pointRadius' => 0]]],
    ]" />
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-xs mx-auto p-4 flex flex-col justify-between gap-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-medium text-muted-foreground">{{ __('docs/chart.mixed.sparkline_cards.revenue_title') }}</span>
                                <div class="text-xl font-bold text-foreground">Rp 84.5 Jt</div>
                            </div>
                            <vibe:badge variant="success" class="rounded-full">+14.2%</vibe:badge>
                        </div>
                        <vibe:chart id="chart-spark-revenue" :sparkline="true" :height="54" :config="[
                            'type' => 'line',
                            'data' => ['labels' => ['1', '2', '3', '4', '5', '6', '7'], 'datasets' => [['data' => [18, 22, 19, 27, 25, 32, 38], 'borderColor' => 'success', 'backgroundColor' => 'success/15', 'fill' => true, 'pointRadius' => 0]]],
                        ]" />
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="sparkline-users" class="text-base font-semibold text-foreground">{{ __('docs/chart.mixed.sparkline_cards.users_heading') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.mixed.sparkline_cards.users_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-xs p-4 flex flex-col justify-between gap-2">
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-medium text-muted-foreground">{{ __('docs/chart.mixed.sparkline_cards.users_title') }}</span>
            <div class="text-xl font-bold text-foreground">{{ __('docs/chart.mixed.sparkline_cards.users_val') }}</div>
        </div>
        <\vibe:badge variant="info" class="rounded-full">+8.1%</\vibe:badge>
    </div>
    <\vibe:chart :sparkline="true" :height="54" :config="[
        'type' => 'bar',
        'data' => ['labels' => ['1', '2', '3', '4', '5', '6', '7'], 'datasets' => [['data' => [20, 35, 28, 42, 38, 52, 60], 'borderColor' => 'info', 'backgroundColor' => 'info/75']]],
    ]" />
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-xs mx-auto p-4 flex flex-col justify-between gap-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-medium text-muted-foreground">{{ __('docs/chart.mixed.sparkline_cards.users_title') }}</span>
                                <div class="text-xl font-bold text-foreground">{{ __('docs/chart.mixed.sparkline_cards.users_val') }}</div>
                            </div>
                            <vibe:badge variant="info" class="rounded-full">+8.1%</vibe:badge>
                        </div>
                        <vibe:chart id="chart-spark-users" :sparkline="true" :height="54" :config="[
                            'type' => 'bar',
                            'data' => ['labels' => ['1', '2', '3', '4', '5', '6', '7'], 'datasets' => [['data' => [20, 35, 28, 42, 38, 52, 60], 'borderColor' => 'info', 'backgroundColor' => 'info/75']]],
                        ]" />
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="sparkline-bounce" class="text-base font-semibold text-foreground">{{ __('docs/chart.mixed.sparkline_cards.bounce_heading') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.mixed.sparkline_cards.bounce_title')">
                <vibe:preview.code>
<\vibe:card class="max-w-xs p-4 flex flex-col justify-between gap-2">
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-medium text-muted-foreground">{{ __('docs/chart.mixed.sparkline_cards.bounce_title') }}</span>
            <div class="text-xl font-bold text-foreground">24.8%</div>
        </div>
        <\vibe:badge variant="destructive" class="rounded-full">-2.4%</\vibe:badge>
    </div>
    <\vibe:chart :sparkline="true" :height="54" :config="[
        'type' => 'line',
        'data' => ['labels' => ['1', '2', '3', '4', '5', '6', '7'], 'datasets' => [['data' => [32, 29, 31, 27, 28, 26, 24], 'borderColor' => 'destructive', 'backgroundColor' => 'destructive/15', 'fill' => true, 'pointRadius' => 0]]],
    ]" />
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card class="max-w-xs mx-auto p-4 flex flex-col justify-between gap-2">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-medium text-muted-foreground">{{ __('docs/chart.mixed.sparkline_cards.bounce_title') }}</span>
                                <div class="text-xl font-bold text-foreground">24.8%</div>
                            </div>
                            <vibe:badge variant="destructive" class="rounded-full">-2.4%</vibe:badge>
                        </div>
                        <vibe:chart id="chart-spark-bounce" :sparkline="true" :height="54" :config="[
                            'type' => 'line',
                            'data' => ['labels' => ['1', '2', '3', '4', '5', '6', '7'], 'datasets' => [['data' => [32, 29, 31, 27, 28, 26, 24], 'borderColor' => 'destructive', 'backgroundColor' => 'destructive/15', 'fill' => true, 'pointRadius' => 0]]],
                        ]" />
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>
