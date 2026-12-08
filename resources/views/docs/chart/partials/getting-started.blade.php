@php
    $usageDemoConfig = [
        'type' => 'bar',
        'data' => [
            'labels' => __('docs/chart.usage.demo.labels'),
            'datasets' => [[
                'label' => __('docs/chart.usage.demo.dataset_label'),
                'data' => [8, 19, 34, 58],
                'borderColor' => 'destructive',
                'backgroundColor' => 'destructive/20',
                'borderWidth' => 1.5,
                'borderRadius' => 6,
            ]],
        ],
    ];

    $dbMonthly = $monthlyMetrics ?? \App\Models\SalesMetric::where('category', 'Semua Kategori')->orderBy('id')->get();
@endphp

{{-- 1. Quick Start & Config Anatomy --}}
<x-docs.ui.section id="cara-penggunaan" :title="__('docs/chart.usage.title')" :description="__('docs/chart.usage.desc')">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <vibe:card class="space-y-1.5">
            <div class="flex items-center gap-2 text-primary font-semibold text-xs">
                <span class="size-2 rounded-full bg-primary"></span>
                {{ __('docs/chart.usage.features.vite_title') }}
            </div>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.usage.features.vite_desc') !!}</p>
        </vibe:card>
        <vibe:card class="space-y-1.5">
            <div class="flex items-center gap-2 text-primary font-semibold text-xs">
                <span class="size-2 rounded-full bg-chart-2"></span>
                {{ __('docs/chart.usage.features.colors_title') }}
            </div>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.usage.features.colors_desc') !!}</p>
        </vibe:card>
        <vibe:card class="space-y-1.5">
            <div class="flex items-center gap-2 text-primary font-semibold text-xs">
                <span class="size-2 rounded-full bg-chart-4"></span>
                {{ __('docs/chart.usage.features.native_title') }}
            </div>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.usage.features.native_desc') !!}</p>
        </vibe:card>
    </div>

    <vibe:preview vibe:toc:ignore :title="__('docs/chart.usage.preview_title')">
        <vibe:preview.code>
@verbatim
<\vibe:card>
    <\vibe:card.header>
        <div class="flex items-center justify-between gap-2">
            <div>
                <\vibe:card.title>Status Tiket Bantuan</\vibe:card.title>
                <\vibe:card.description>Monitoring insiden aktif berdasarkan urgensi</\vibe:card.description>
            </div>
            <\vibe:badge variant="destructive" class="rounded-full font-mono text-xs">119 Tiket</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => ['Kritis', 'Tinggi', 'Sedang', 'Rendah'],
                'datasets' => [[
                    'label' => 'Jumlah Tiket Aktif',
                    'data' => [8, 19, 34, 58],
                    'borderColor' => 'destructive',
                    'backgroundColor' => 'destructive/20',
                    'borderWidth' => 1.5,
                    'borderRadius' => 6,
                ]],
            ],
        ]" :height="240" />
    </\vibe:card.content>
</\vibe:card>
@endverbatim
        </vibe:preview.code>
        <div class="w-full p-4 sm:p-6">
            <vibe:card>
                <vibe:card.header>
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <vibe:card.title>{{ __('docs/chart.usage.demo.card_title') }}</vibe:card.title>
                            <vibe:card.description>{{ __('docs/chart.usage.demo.card_desc') }}</vibe:card.description>
                        </div>
                        <vibe:badge variant="destructive" class="rounded-full font-mono text-xs">{{ __('docs/chart.usage.demo.badge_text') }}</vibe:badge>
                    </div>
                </vibe:card.header>
                <vibe:card.content>
                    <vibe:chart id="chart-quick-start" :config="$usageDemoConfig" :height="240" />
                </vibe:card.content>
            </vibe:card>
        </div>
    </vibe:preview>

    <vibe:card vibe:toc:ignore class="space-y-2.5">
        <p class="text-sm font-semibold text-foreground">{{ __('docs/chart.usage.config_anatomy.title') }}</p>
        <ul class="space-y-1.5 text-xs text-muted-foreground leading-relaxed list-disc pl-5">
            <li><code class="font-mono text-foreground font-semibold">type</code> — {!! __('docs/chart.usage.config_anatomy.type') !!}</li>
            <li><code class="font-mono text-foreground font-semibold">data.labels</code> — {!! __('docs/chart.usage.config_anatomy.labels') !!}</li>
            <li><code class="font-mono text-foreground font-semibold">data.datasets</code> — {!! __('docs/chart.usage.config_anatomy.datasets') !!}</li>
            <li><code class="font-mono text-foreground font-semibold">options</code> — {!! __('docs/chart.usage.config_anatomy.options') !!}</li>
            <li><code class="font-mono text-foreground font-semibold">:height</code> — {!! __('docs/chart.usage.config_anatomy.height') !!}</li>
        </ul>
    </vibe:card>
</x-docs.ui.section>

{{-- 2. Four Invocation Methods (masing-masing dalam <vibe:preview> terpisah) --}}
<x-docs.ui.section id="metode-pemanggilan" :title="__('docs/chart.methods.title')" :description="__('docs/chart.methods.desc')" :badge="__('docs/chart.methods.badge')" badgeVariant="secondary" divider>
    <div class="space-y-6">
        {{-- Method 1: :config --}}
        <div class="space-y-2.5">
            <h3 id="metode-config" class="text-base font-semibold text-foreground">{{ __('docs/chart.methods.tabs.method1') }}</h3>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.methods.banners.method1') !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method1')">
                <vibe:preview.code>
@verbatim
<\vibe:chart :config="[
    'type' => 'bar',
    'data' => [
        'labels' => ['Kritis', 'Tinggi', 'Sedang', 'Rendah'],
        'datasets' => [[
            'label' => 'Jumlah Tiket Aktif',
            'data' => [8, 19, 34, 58],
            'borderColor' => 'destructive',
            'backgroundColor' => 'destructive/20',
            'borderWidth' => 1.5,
            'borderRadius' => 6,
        ]],
    ],
]" :height="240" />
@endverbatim
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.content>
                            <vibe:chart id="chart-method1-demo" :config="$usageDemoConfig" :height="240" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- Method 2: Shorthand Props --}}
        <div class="space-y-2.5">
            <h3 id="metode-shorthand" class="text-base font-semibold text-foreground">{{ __('docs/chart.methods.tabs.method2') }}</h3>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.methods.banners.method2') !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method2')">
                <vibe:preview.code>
@verbatim
<\vibe:chart
    type="bar"
    :data="[
        'labels' => ['Kritis', 'Tinggi', 'Sedang', 'Rendah'],
        'datasets' => [[
            'label' => 'Jumlah Tiket Aktif',
            'data' => [8, 19, 34, 58],
            'borderColor' => 'destructive',
            'backgroundColor' => 'destructive/20',
        ]],
    ]"
    :options="['plugins' => ['legend' => ['display' => true, 'position' => 'top']]]"
    :height="240"
/>
@endverbatim
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.content>
                            <vibe:chart id="chart-method2-demo" type="bar" :data="$usageDemoConfig['data']" :options="['plugins' => ['legend' => ['display' => true, 'position' => 'top']]]" :height="240" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- Method 3: Custom ID + VibeChart.update() --}}
        <div class="space-y-2.5">
            <h3 id="metode-custom-id" class="text-base font-semibold text-foreground">{{ __('docs/chart.methods.tabs.method3') }}</h3>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.methods.banners.method3') !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method3')">
                <vibe:preview.code>
@verbatim
<\vibe:chart id="chart-method3-live" :config="$chartConfig" :height="240" />
<script>
    VibeChart.update('#chart-method3-live', {
        datasets: [{
            label: 'Jumlah Tiket Aktif',
            data: [14, 29, 41, 63],
            borderColor: 'destructive',
            backgroundColor: 'destructive/20',
        }],
    });
</script>
@endverbatim
                </vibe:preview.code>
                <div
                    class="w-full p-4 sm:p-6"
                    x-data="{
                        randomizeMethod3() {
                            window.VibeChart?.update('#chart-method3-live', {
                                datasets: [{
                                    label: @js(__('docs/chart.usage.demo.dataset_label')),
                                    data: [
                                        Math.floor(Math.random() * 25) + 5,
                                        Math.floor(Math.random() * 35) + 15,
                                        Math.floor(Math.random() * 45) + 20,
                                        Math.floor(Math.random() * 55) + 35,
                                    ],
                                    borderColor: 'destructive',
                                    backgroundColor: 'destructive/20',
                                    borderWidth: 1.5,
                                    borderRadius: 6,
                                }],
                            });
                        }
                    }"
                >
                    <vibe:card>
                        <vibe:card.header>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-mono text-muted-foreground">#chart-method3-live</span>
                                <vibe:button size="sm" variant="secondary" @click="randomizeMethod3()">
                                    {{ __('docs/chart.methods.banners.btn_randomize') }}
                                </vibe:button>
                            </div>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-method3-live" :config="$usageDemoConfig" :height="240" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        {{-- Method 4: Pure JavaScript --}}
        <div class="space-y-2.5">
            <h3 id="metode-pure-js" class="text-base font-semibold text-foreground">{{ __('docs/chart.methods.tabs.method4') }}</h3>
            <p class="text-xs text-muted-foreground">{!! __('docs/chart.methods.banners.method4') !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method4')">
                <vibe:preview.code>
@verbatim
<div class="w-full h-60"><canvas id="canvas-pure-js-demo" role="img" aria-label="Pure JS Chart"></canvas></div>
<script>
    document.addEventListener('vibe-chart-ready', () => {
        VibeChart.create('#canvas-pure-js-demo', {
            type: 'bar',
            data: {
                labels: ['Kritis', 'Tinggi', 'Sedang', 'Rendah'],
                datasets: [{ label: 'Tiket', data: [8, 19, 34, 58], borderColor: 'destructive', backgroundColor: 'destructive/20' }],
            },
        });
    });
</script>
@endverbatim
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.content>
                            <div class="w-full h-60"><canvas id="canvas-pure-js-demo" role="img" aria-label="{{ __('docs/chart.methods.tabs.method4') }}"></canvas></div>
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>
    </div>
</x-docs.ui.section>

{{-- 3. Design Tokens & Dark Mode --}}
<x-docs.ui.section id="sistem-warna" :title="__('docs/chart.colors.title')" :description="__('docs/chart.colors.desc')" divider>
    <vibe:card vibe:toc:ignore class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-2">
                <p class="font-semibold text-xs uppercase tracking-wider text-muted-foreground">{{ __('docs/chart.colors.semantic_title') }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach (['primary' => 'bg-primary', 'info' => 'bg-info', 'success' => 'bg-success', 'warning' => 'bg-warning', 'destructive' => 'bg-destructive'] as $token => $dotClass)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-muted/60 border border-border text-xs font-mono text-foreground">
                            <span class="size-2 rounded-full {{ $dotClass }}"></span> {{ $token }}
                        </span>
                    @endforeach
                </div>
            </div>
            <div class="space-y-2">
                <p class="font-semibold text-xs uppercase tracking-wider text-muted-foreground">{{ __('docs/chart.colors.palette_title') }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach (['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'] as $token)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-muted/60 border border-border text-xs font-mono text-foreground">
                            <span class="size-2 rounded-full" style="background-color: var(--{{ $token }});"></span> {{ $token }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </vibe:card>

    <x-docs.ui.callout variant="info" :title="__('docs/chart.colors.callout_title')" :description="__('docs/chart.colors.callout_desc')" />
</x-docs.ui.section>

{{-- 4. Database & Livewire 3 (terpisah 1 chart per <vibe:preview>) --}}
<x-docs.ui.section id="integrasi-database" :title="__('docs/chart.database.title')" :description="__('docs/chart.database.desc')" :badge="__('docs/chart.database.badge')" badgeVariant="primary" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="eloquent-trend" class="text-base font-semibold text-foreground">{{ __('docs/chart.database.card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.database.card_title')">
                <vibe:preview.code>
@verbatim
@php
    $monthly = \App\Models\SalesMetric::where('category', 'Semua Kategori')->orderBy('id')->get();
@endphp
<\vibe:chart :config="[
    'type' => 'line',
    'data' => [
        'labels' => $monthly->pluck('month')->toArray(),
        'datasets' => [
            ['label' => 'Omzet (Jt)', 'data' => $monthly->pluck('revenue')->map(fn($v) => round($v / 1000000, 1))->toArray(), 'borderColor' => 'chart-1', 'fill' => true],
            ['label' => 'Laba (Jt)', 'data' => $monthly->pluck('profit')->map(fn($v) => round($v / 1000000, 1))->toArray(), 'borderColor' => 'chart-2', 'fill' => true],
        ],
    ],
]" :height="280" />
@endverbatim
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <vibe:card.title>{{ __('docs/chart.database.card_title') }}</vibe:card.title>
                                    <vibe:card.description>{!! __('docs/chart.database.card_desc') !!}</vibe:card.description>
                                </div>
                                <vibe:badge size="sm" variant="success" class="rounded-full">
                                    {{ __('docs/chart.database.months_tracked', ['count' => $dbMonthly->count()]) }}
                                </vibe:badge>
                            </div>
                        </vibe:card.header>
                        <vibe:card.content>
                            <vibe:chart id="chart-eloquent-monthly" :config="[
                                'type' => 'line',
                                'data' => [
                                    'labels' => $dbMonthly->pluck('month')->toArray(),
                                    'datasets' => [
                                        [
                                            'label' => __('docs/chart.database.datasets.revenue'),
                                            'data' => $dbMonthly->pluck('revenue')->map(fn($v) => round($v / 1000000, 1))->toArray(),
                                            'borderColor' => 'chart-1',
                                            'backgroundColor' => 'chart-1/15',
                                            'borderWidth' => 2,
                                            'fill' => true,
                                            'tension' => 0.4,
                                        ],
                                        [
                                            'label' => __('docs/chart.database.datasets.profit'),
                                            'data' => $dbMonthly->pluck('profit')->map(fn($v) => round($v / 1000000, 1))->toArray(),
                                            'borderColor' => 'chart-2',
                                            'backgroundColor' => 'chart-2/15',
                                            'borderWidth' => 2,
                                            'fill' => true,
                                            'tension' => 0.4,
                                        ],
                                    ],
                                ],
                            ]" :height="280" />
                        </vibe:card.content>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <div class="space-y-2.5">
            <h3 id="livewire-reactive" class="text-base font-semibold text-foreground">{{ __('docs/chart.livewire_demo.card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.livewire_demo.card_title')">
                <vibe:preview.code>
@verbatim
<div
    wire:ignore
    x-data
    @demo-sales-chart-updated.window="VibeChart.update('#demo-livewire-sales-chart', $event.detail.payload)"
>
    <\vibe:chart id="demo-livewire-sales-chart" :config="$initialConfig" :height="280" />
</div>
@endverbatim
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <livewire:demo-sales-chart />
                </div>
            </vibe:preview>
        </div>
    </div>

    <x-docs.ui.callout variant="warning" :title="__('docs/chart.database.callout_title')" :description="__('docs/chart.database.callout_desc')" />
</x-docs.ui.section>
