<x-[path].layouts.[style]>
    <vibe:seo :title="__('vibe/settings.title')" :description="__('vibe/settings.subtitle')" :breadcrumbs="[
        ['name' => __('vibe/settings.breadcrumb.home'), 'url' => '/'],
        ['name' => __('vibe/settings.breadcrumb.pages'), 'url' => '#'],
        ['name' => __('vibe/settings.breadcrumb.settings'), 'url' => route('[path].settings.account')],
    ]" />

    <div class="mx-auto w-full space-y-6">
        <vibe:breadcrumb :title="__('vibe/settings.title')">
            <vibe:breadcrumb.item href="{{ route('[path].index') }}">{{ __('vibe/settings.breadcrumb.home') }}</vibe:breadcrumb.item>
            <vibe:breadcrumb.item>{{ __('vibe/settings.breadcrumb.pages') }}</vibe:breadcrumb.item>
            <vibe:breadcrumb.item active>{{ __('vibe/settings.breadcrumb.settings') }}</vibe:breadcrumb.item>
        </vibe:breadcrumb>

        <vibe:card class="p-0 overflow-clip">
            <vibe:tabs selected="account" variant="sidebar" class="min-h-155">
                @include('[path].settings.tabs', ['active' => 'account'])

                <div class="flex-1 min-w-0 p-6 space-y-6">
                    {{-- Header --}}
                    <div class="border-b border-border/50 pb-4">
                        <h2 class="text-lg sm:text-xl font-bold text-foreground">{{ __('vibe/settings.profile.header_title') }}</h2>
                        <p class="text-sm text-muted-foreground mt-1 leading-relaxed">
                            {{ __('vibe/settings.profile.header_desc') }}
                        </p>
                    </div>

                    <livewire:settings.profile />
                </div>
            </vibe:tabs>
        </vibe:card>
    </div>
</x-[path].layouts.[style]>
