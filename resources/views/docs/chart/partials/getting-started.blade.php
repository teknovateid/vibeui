@php
    $phpArr = static fn (array $items): string => "['" . implode("', '", array_map(static fn ($v) => str_replace("'", "\\'", (string) $v), $items)) . "']";
    $phpStr = static fn (string $v): string => "'" . str_replace("'", "\\'", $v) . "'";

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

    $method3State = [
        'datasetLabel' => __('docs/chart.usage.demo.dataset_label'),
    ];

    $dbMonthly = $monthlyMetrics ?? \App\Models\SalesMetric::where('category', 'Semua Kategori')->orderBy('id')->get();
@endphp

{{-- 1. Quick Start & Config Anatomy --}}
<x-docs.ui.section id="cara-penggunaan" :title="__('docs/chart.usage.title')" :description="__('docs/chart.usage.desc')" divider>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <vibe:card class="space-y-1.5">
            <div class="flex items-center gap-2 text-primary font-semibold text-xs">
                <span class="size-2 rounded-full bg-primary"></span>
                {{ __('docs/chart.usage.features.vite_title') }}
            </div>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.usage.features.vite_desc')) !!}</p>
        </vibe:card>
        <vibe:card class="space-y-1.5">
            <div class="flex items-center gap-2 text-primary font-semibold text-xs">
                <span class="size-2 rounded-full bg-chart-2"></span>
                {{ __('docs/chart.usage.features.colors_title') }}
            </div>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.usage.features.colors_desc')) !!}</p>
        </vibe:card>
        <vibe:card class="space-y-1.5">
            <div class="flex items-center gap-2 text-primary font-semibold text-xs">
                <span class="size-2 rounded-full bg-chart-4"></span>
                {{ __('docs/chart.usage.features.native_title') }}
            </div>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.usage.features.native_desc')) !!}</p>
        </vibe:card>
    </div>

    <vibe:preview vibe:toc:ignore :title="__('docs/chart.usage.preview_title')">
        <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex items-center justify-between gap-2">
            <div>
                <\vibe:card.title>{{ __('docs/chart.usage.demo.card_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.usage.demo.card_desc') }}</\vibe:card.description>
            </div>
            <\vibe:badge variant="destructive" class="rounded-full font-mono text-xs">{{ __('docs/chart.usage.demo.badge_text') }}</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.usage.demo.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.usage.demo.dataset_label')) !!},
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
            <li>{!! \App\Support\DocsText::inline('`type` — ' . __('docs/chart.usage.config_anatomy.type')) !!}</li>
            <li>{!! \App\Support\DocsText::inline('`data.labels` — ' . __('docs/chart.usage.config_anatomy.labels')) !!}</li>
            <li>{!! \App\Support\DocsText::inline('`data.datasets` — ' . __('docs/chart.usage.config_anatomy.datasets')) !!}</li>
            <li>{!! \App\Support\DocsText::inline('`options` — ' . __('docs/chart.usage.config_anatomy.options')) !!}</li>
            <li>{!! \App\Support\DocsText::inline('`:height` — ' . __('docs/chart.usage.config_anatomy.height')) !!}</li>
        </ul>
    </vibe:card>
</x-docs.ui.section>

{{-- 2. Four Invocation Methods --}}
<x-docs.ui.section id="metode-pemanggilan" :title="__('docs/chart.methods.title')" :description="__('docs/chart.methods.desc')" :badge="__('docs/chart.methods.badge')" badgeVariant="secondary" divider>
    <div class="space-y-6">
        {{-- Method 1: :config --}}
        <div class="space-y-2.5">
            <h3 id="metode-config" class="text-base font-semibold text-foreground">{{ __('docs/chart.methods.tabs.method1') }}</h3>
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.methods.banners.method1')) !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method1')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'bar',
            'data' => [
                'labels' => {!! $phpArr(__('docs/chart.usage.demo.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.usage.demo.dataset_label')) !!},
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
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.methods.banners.method2')) !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method2')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.content>
        <\vibe:chart
            type="bar"
            :data="[
                'labels' => {!! $phpArr(__('docs/chart.usage.demo.labels')) !!},
                'datasets' => [[
                    'label' => {!! $phpStr(__('docs/chart.usage.demo.dataset_label')) !!},
                    'data' => [8, 19, 34, 58],
                    'borderColor' => 'destructive',
                    'backgroundColor' => 'destructive/20',
                ]],
            ]"
            :options="['plugins' => ['legend' => ['display' => true, 'position' => 'top']]]"
            :height="240"
        />
    </\vibe:card.content>
</\vibe:card>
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
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.methods.banners.method3')) !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method3')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs font-mono text-muted-foreground">#chart-method3-live</span>
            <\vibe:button variant="secondary" @click="randomizeMethod3()">Randomize Data</\vibe:button>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart id="chart-method3-live" :config="$chartConfig" :height="240" />
    </\vibe:card.content>
</\vibe:card>
<script>
    VibeChart.update('#chart-method3-live', {
        datasets: [{
            label: {!! $phpStr(__('docs/chart.usage.demo.dataset_label')) !!},
            data: [14, 29, 41, 63],
            borderColor: 'destructive',
            backgroundColor: 'destructive/20',
        }],
    });
</script>
                </vibe:preview.code>
                <div
                    class="w-full p-4 sm:p-6"
                    x-data="{
                        state: {{ \Illuminate\Support\Js::from($method3State) }},
                        randomizeMethod3() {
                            window.VibeChart?.update('#chart-method3-live', {
                                datasets: [{
                                    label: this.state.datasetLabel,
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
                                <vibe:button :x-data="false" variant="secondary" @click="randomizeMethod3()">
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
            <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/chart.methods.banners.method4')) !!}</p>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.methods.tabs.method4')">
                <vibe:preview.code>
<\vibe:card>
    <\vibe:card.content>
        <div class="w-full h-60"><canvas id="canvas-pure-js-demo" role="img" aria-label="{{ __('docs/chart.methods.tabs.method4') }}"></canvas></div>
    </\vibe:card.content>
</\vibe:card>
<script>
    document.addEventListener('vibe-chart-ready', () => {
        VibeChart.create('#canvas-pure-js-demo', {
            type: 'bar',
            data: {
                labels: {!! $phpArr(__('docs/chart.usage.demo.labels')) !!},
                datasets: [{ label: {!! $phpStr(__('docs/chart.usage.demo.dataset_label')) !!}, data: [8, 19, 34, 58], borderColor: 'destructive', backgroundColor: 'destructive/20' }],
            },
        });
    });
</script>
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

    <x-docs.ui.callout variant="info" :title="__('docs/chart.colors.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/chart.colors.callout_desc')) !!}
    </x-docs.ui.callout>
</x-docs.ui.section>

{{-- 4. Database & Livewire 3 --}}
<x-docs.ui.section id="integrasi-database" :title="__('docs/chart.database.title')" :description="__('docs/chart.database.desc')" :badge="__('docs/chart.database.badge')" badgeVariant="primary" divider>
    <div class="space-y-6">
        <div class="space-y-2.5">
            <h3 id="eloquent-trend" class="text-base font-semibold text-foreground">{{ __('docs/chart.database.card_title') }}</h3>
            <vibe:preview vibe:toc:ignore :title="__('docs/chart.database.card_title')">
                <vibe:preview.code>
@@php
    $monthly = \App\Models\SalesMetric::where('category', 'Semua Kategori')->orderBy('id')->get();
@@endphp
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <\vibe:card.title>{{ __('docs/chart.database.card_title') }}</\vibe:card.title>
                <\vibe:card.description>{{ __('docs/chart.database.card_desc') }}</\vibe:card.description>
            </div>
            <\vibe:badge variant="success" class="rounded-full">12 months</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <\vibe:chart :config="[
            'type' => 'line',
            'data' => [
                'labels' => $monthly->pluck('month')->toArray(),
                'datasets' => [
                    ['label' => {!! $phpStr(__('docs/chart.database.datasets.revenue')) !!}, 'data' => $monthly->pluck('revenue')->map(fn($v) => round($v / 1000000, 1))->toArray(), 'borderColor' => 'chart-1', 'fill' => true],
                    ['label' => {!! $phpStr(__('docs/chart.database.datasets.profit')) !!}, 'data' => $monthly->pluck('profit')->map(fn($v) => round($v / 1000000, 1))->toArray(), 'borderColor' => 'chart-2', 'fill' => true],
                ],
            ],
        ]" :height="280" />
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <vibe:card>
                        <vibe:card.header>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <vibe:card.title>{{ __('docs/chart.database.card_title') }}</vibe:card.title>
                                    <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/chart.database.card_desc')) !!}</vibe:card.description>
                                </div>
                                <vibe:badge variant="success" class="rounded-full">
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
<\vibe:card>
    <\vibe:card.header>
        <div class="w-full flex flex-col gap-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <\vibe:card.title>Livewire Reactive Chart</\vibe:card.title>
                    <\vibe:card.description>Filter periods, metrics, and orientation reactively via Livewire.</\vibe:card.description>
                </div>
                <\vibe:badge variant="outline" size="sm" class="rounded-full font-mono text-[11px]">wire:ignore + VibeChart.update()</\vibe:badge>
            </div>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <\vibe:button.group variant="surface" size="sm" class="text-xs">
                    <\vibe:button variant="plain" size="none" wire:click="$set('quarter', 'all')">All</\vibe:button>
                    <\vibe:button variant="plain" size="none" wire:click="$set('quarter', 'h1')">H1</\vibe:button>
                    <\vibe:button variant="plain" size="none" wire:click="$set('quarter', 'h2')">H2</\vibe:button>
                </\vibe:button.group>
                <\vibe:button.group variant="surface" size="sm" class="text-xs">
                    <\vibe:button variant="plain" size="none" wire:click="$set('metric', 'revenue')">Revenue</\vibe:button>
                    <\vibe:button variant="plain" size="none" wire:click="$set('metric', 'profit')">Profit</\vibe:button>
                    <\vibe:button variant="plain" size="none" wire:click="$set('metric', 'orders_count')">Orders</\vibe:button>
                </\vibe:button.group>
                <\vibe:button.group variant="surface" size="sm" class="text-xs sm:ml-auto">
                    <\vibe:button variant="plain" size="none" wire:click="$set('orientation', 'vertical')">Vertical</\vibe:button>
                    <\vibe:button variant="plain" size="none" wire:click="$set('orientation', 'horizontal')">Horizontal</\vibe:button>
                </\vibe:button.group>
            </div>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <div
            wire:ignore
            x-data
            @@demo-sales-chart-updated.window="window.VibeChart?.update('#demo-livewire-sales-chart', $event.detail?.payload ?? $event.detail?.[0]?.payload)"
        >
            <\vibe:chart id="demo-livewire-sales-chart" :config="$initialConfig" :height="280" />
        </div>
    </\vibe:card.content>
</\vibe:card>
                </vibe:preview.code>
                <div class="w-full p-4 sm:p-6">
                    <livewire:demo-sales-chart />
                </div>
            </vibe:preview>
        </div>
    </div>

    <x-docs.ui.callout variant="warning" :title="__('docs/chart.database.callout_title')">
        {!! \App\Support\DocsText::inline(__('docs/chart.database.callout_desc')) !!}
    </x-docs.ui.callout>
</x-docs.ui.section>
