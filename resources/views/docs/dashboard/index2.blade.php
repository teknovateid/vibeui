<x-docs.layouts.sidebar>
    <vibe:seo
        :title="__('docs/sidebar.dashboard_items.orders') . ' — ' . __('docs/sidebar.groups.dashboard')"
        :description="__('docs/datatable.description')"
    />

    <div class="mx-auto w-full max-w-7xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-border/70">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <vibe:badge variant="secondary" class="rounded-full">{{ __('docs/sidebar.groups.dashboard') }}</vibe:badge>
                    <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">&lt;vibe:datatable&gt;</vibe:badge>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-foreground">{{ __('docs/sidebar.dashboard_items.orders') }}</h1>
            </div>

            <vibe:button href="{{ route('docs.datatable.index') }}" variant="secondary" size="sm">
                {{ __('docs/sidebar.nav.datatable') }} &rarr;
            </vibe:button>
        </div>

        <vibe:datatable component="demo-users-table" />
    </div>
</x-docs.layouts.sidebar>
