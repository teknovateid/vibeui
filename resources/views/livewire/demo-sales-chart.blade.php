<vibe:card>
    <vibe:card.header>
        <div class="w-full flex flex-col gap-3">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <vibe:card.title>{{ __('docs/chart.livewire_demo.card_title') }}</vibe:card.title>
                    <vibe:card.description>{{ __('docs/chart.livewire_demo.card_desc') }}</vibe:card.description>
                </div>
                <vibe:badge variant="outline" size="sm" class="rounded-full font-mono text-[11px]">wire:ignore + VibeChart.update()</vibe:badge>
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-1">
                <vibe:button.group variant="surface" size="sm" class="text-xs" aria-label="{{ __('docs/chart.livewire_demo.aria.period') }}">
                    @foreach (['all' => __('docs/chart.livewire_demo.periods.all'), 'h1' => 'H1', 'h2' => 'H2'] as $qKey => $qLabel)
                        <vibe:button
                            variant="plain"
                            size="none"
                            wire:click="$set('quarter', '{{ $qKey }}')"
                            @class([
                                'px-2.5 py-1 min-h-6 rounded-md transition-colors',
                                'bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold' => $quarter === $qKey,
                                'text-muted-foreground hover:text-card-foreground' => $quarter !== $qKey,
                            ])
                            aria-pressed="{{ $quarter === $qKey ? 'true' : 'false' }}"
                        >{{ $qLabel }}</vibe:button>
                    @endforeach
                </vibe:button.group>

                <vibe:button.group variant="surface" size="sm" class="text-xs" aria-label="{{ __('docs/chart.livewire_demo.aria.metric') }}">
                    @foreach (['revenue' => __('docs/chart.livewire_demo.metrics.revenue_short'), 'profit' => __('docs/chart.livewire_demo.metrics.profit_short'), 'orders_count' => __('docs/chart.livewire_demo.metrics.orders_short')] as $mKey => $mLabel)
                        <vibe:button
                            variant="plain"
                            size="none"
                            wire:click="$set('metric', '{{ $mKey }}')"
                            @class([
                                'px-2.5 py-1 min-h-6 rounded-md transition-colors',
                                'bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold' => $metric === $mKey,
                                'text-muted-foreground hover:text-card-foreground' => $metric !== $mKey,
                            ])
                            aria-pressed="{{ $metric === $mKey ? 'true' : 'false' }}"
                        >{{ $mLabel }}</vibe:button>
                    @endforeach
                </vibe:button.group>

                <vibe:button.group variant="surface" size="sm" class="text-xs sm:ml-auto" aria-label="{{ __('docs/chart.livewire_demo.aria.orientation') }}">
                    @foreach (['vertical' => __('docs/chart.livewire_demo.orientations.vertical'), 'horizontal' => __('docs/chart.livewire_demo.orientations.horizontal')] as $oKey => $oLabel)
                        <vibe:button
                            variant="plain"
                            size="none"
                            wire:click="$set('orientation', '{{ $oKey }}')"
                            @class([
                                'px-2.5 py-1 min-h-6 rounded-md transition-colors',
                                'bg-muted text-card-foreground shadow-2xs ring-1 ring-border/60 font-semibold' => $orientation === $oKey,
                                'text-muted-foreground hover:text-card-foreground' => $orientation !== $oKey,
                            ])
                            aria-pressed="{{ $orientation === $oKey ? 'true' : 'false' }}"
                        >{{ $oLabel }}</vibe:button>
                    @endforeach
                </vibe:button.group>
            </div>
        </div>
    </vibe:card.header>

    <vibe:card.content>
        <div
            wire:ignore
            x-data
            @demo-sales-chart-updated.window="window.VibeChart?.update('#demo-livewire-sales-chart', $event.detail?.payload ?? $event.detail?.[0]?.payload)"
        >
            <vibe:chart id="demo-livewire-sales-chart" :config="$initialConfig" :height="280" />
        </div>
    </vibe:card.content>
</vibe:card>
