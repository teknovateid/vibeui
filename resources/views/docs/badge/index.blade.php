<x-docs.ui.page
    :title="__('docs/badge.title')"
    :description="__('docs/badge.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/badge.title'), 'url' => route('docs.badge.index')],
    ]"
    currentRoute="docs.badge.index"
>
    <x-docs.ui.hero
        :badge="__('docs/badge.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:badge"
        :group="__('docs/badge.group')"
        :title="__('docs/badge.title')"
        :description="__('docs/badge.description')"
        currentRoute="docs.badge.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/badge.hero_preview.title')">
        <vibe:preview.code>
<\vibe:badge variant="success" dot dotPulse>{{ __('docs/badge.hero_preview.live') }}</\vibe:badge>
<\vibe:badge variant="primary" prefix="v" class="rounded-full">{{ __('docs/badge.hero_preview.version') }}</\vibe:badge>
<\vibe:badge variant="secondary" dismissible>{{ __('docs/badge.hero_preview.tag') }}</\vibe:badge>
        </vibe:preview.code>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:badge variant="success" dot dotPulse>{{ __('docs/badge.hero_preview.live') }}</vibe:badge>
            <vibe:badge variant="primary" prefix="v" class="rounded-full">{{ __('docs/badge.hero_preview.version') }}</vibe:badge>
            <vibe:badge variant="secondary" dismissible>{{ __('docs/badge.hero_preview.tag') }}</vibe:badge>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/badge.installation.title')"
        :description="__('docs/badge.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/badge.installation.cli_title')"
            code="php artisan vibe:component badge"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/badge.usage.title')"
        :description="__('docs/badge.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/badge.usage.blade_title')">
<\vibe:badge>{{ __('docs/badge.usage.label') }}</\vibe:badge>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/badge.variants.title')"
        :description="__('docs/badge.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.variants.preview_title')">
            <vibe:preview.code>
{{-- Core Variants --}}
<\vibe:badge variant="default">{{ __('docs/badge.variants.items.default') }}</\vibe:badge>
<\vibe:badge variant="primary">{{ __('docs/badge.variants.items.primary') }}</\vibe:badge>
<\vibe:badge variant="secondary">{{ __('docs/badge.variants.items.secondary') }}</\vibe:badge>
<\vibe:badge variant="outline">{{ __('docs/badge.variants.items.outline') }}</\vibe:badge>
<\vibe:badge variant="ghost">{{ __('docs/badge.variants.items.ghost') }}</\vibe:badge>

{{-- Semantic Variants --}}
<\vibe:badge variant="destructive">{{ __('docs/badge.variants.items.destructive') }}</\vibe:badge>
<\vibe:badge variant="success">{{ __('docs/badge.variants.items.success') }}</\vibe:badge>
<\vibe:badge variant="warning">{{ __('docs/badge.variants.items.warning') }}</\vibe:badge>
<\vibe:badge variant="info">{{ __('docs/badge.variants.items.info') }}</\vibe:badge>
            </vibe:preview.code>
            <div class="w-full max-w-2xl space-y-5">
                <div class="space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/badge.variants.core_heading') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2.5">
                        @foreach (['default', 'primary', 'secondary', 'outline', 'ghost'] as $variant)
                            <vibe:badge :variant="$variant">{{ __('docs/badge.variants.items.' . $variant) }}</vibe:badge>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-border/60 pt-4 space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/badge.variants.semantic_heading') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2.5">
                        @foreach (['destructive', 'success', 'warning', 'info'] as $variant)
                            <vibe:badge :variant="$variant">{{ __('docs/badge.variants.items.' . $variant) }}</vibe:badge>
                        @endforeach
                    </div>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Sizes --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/badge.sizes.title')"
        :description="__('docs/badge.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:badge size="xs" variant="primary">Extra Small (xs)</\vibe:badge>
<\vibe:badge size="sm" variant="primary">Small (sm)</\vibe:badge>
<\vibe:badge size="md" variant="primary">Medium (md)</\vibe:badge>
<\vibe:badge size="lg" variant="primary">Large (lg)</\vibe:badge>
<\vibe:badge size="xl" variant="primary">Extra Large (xl)</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:badge size="xs" variant="primary">Extra Small (xs)</vibe:badge>
                <vibe:badge size="sm" variant="primary">Small (sm)</vibe:badge>
                <vibe:badge size="md" variant="primary">Medium (md)</vibe:badge>
                <vibe:badge size="lg" variant="primary">Large (lg)</vibe:badge>
                <vibe:badge size="xl" variant="primary">Extra Large (xl)</vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Rounded / Pill --}}
    <x-docs.ui.section
        id="pill"
        :title="__('docs/badge.pill.title')"
        :description="__('docs/badge.pill.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.pill.preview_title')">
            <vibe:preview.code>
<\vibe:badge class="rounded-full" variant="primary">{{ __('docs/badge.pill.primary') }}</\vibe:badge>
<\vibe:badge class="rounded-full" variant="secondary">{{ __('docs/badge.pill.secondary') }}</\vibe:badge>
<\vibe:badge class="rounded-full" variant="success">{{ __('docs/badge.pill.success') }}</\vibe:badge>
<\vibe:badge class="rounded-full" variant="warning">{{ __('docs/badge.pill.warning') }}</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:badge class="rounded-full" variant="primary">{{ __('docs/badge.pill.primary') }}</vibe:badge>
                <vibe:badge class="rounded-full" variant="secondary">{{ __('docs/badge.pill.secondary') }}</vibe:badge>
                <vibe:badge class="rounded-full" variant="success">{{ __('docs/badge.pill.success') }}</vibe:badge>
                <vibe:badge class="rounded-full" variant="warning">{{ __('docs/badge.pill.warning') }}</vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Status Dot & Pulse --}}
    <x-docs.ui.section
        id="status-dot"
        :title="__('docs/badge.dot.title')"
        :description="__('docs/badge.dot.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.dot.preview_title')">
            <vibe:preview.code>
<\vibe:badge variant="success" dot dotPulse>{{ __('docs/badge.dot.online') }}</\vibe:badge>
<\vibe:badge variant="warning" dot dotPulse>{{ __('docs/badge.dot.away') }}</\vibe:badge>
<\vibe:badge variant="destructive" dot>{{ __('docs/badge.dot.offline') }}</\vibe:badge>
<\vibe:badge variant="info" dot>{{ __('docs/badge.dot.maintenance') }}</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:badge variant="success" dot dotPulse>{{ __('docs/badge.dot.online') }}</vibe:badge>
                <vibe:badge variant="warning" dot dotPulse>{{ __('docs/badge.dot.away') }}</vibe:badge>
                <vibe:badge variant="destructive" dot>{{ __('docs/badge.dot.offline') }}</vibe:badge>
                <vibe:badge variant="info" dot>{{ __('docs/badge.dot.maintenance') }}</vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Animation & Pulse --}}
    <x-docs.ui.section
        id="animations"
        :title="__('docs/badge.animation.title')"
        :description="__('docs/badge.animation.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.animation.preview_title')">
            <vibe:preview.code>
<\vibe:badge variant="destructive" pulse>{{ __('docs/badge.animation.live') }}</\vibe:badge>
<\vibe:badge variant="success" animation="pulse">{{ __('docs/badge.animation.active') }}</\vibe:badge>
<\vibe:badge variant="primary" animation="pop">{{ __('docs/badge.animation.new_tag') }}</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <vibe:badge variant="destructive" pulse>{{ __('docs/badge.animation.live') }}</vibe:badge>
                <vibe:badge variant="success" animation="pulse">{{ __('docs/badge.animation.active') }}</vibe:badge>
                <vibe:badge variant="primary" animation="pop">{{ __('docs/badge.animation.new_tag') }}</vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Icons, Prefix & Suffix --}}
    <x-docs.ui.section
        id="icons-addons"
        :title="__('docs/badge.icons_addons.title')"
        :description="__('docs/badge.icons_addons.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.icons_addons.preview_title')">
            <vibe:preview.code>
<\vibe:badge variant="primary">
    <x-slot:icon>
        <svg class="stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" /></svg>
    </x-slot:icon>
    {{ __('docs/badge.icons_addons.featured') }}
</\vibe:badge>

<\vibe:badge variant="secondary">
    {{ __('docs/badge.icons_addons.verified') }}
    <x-slot:trailingIcon>
        <svg class="stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
    </x-slot:trailingIcon>
</\vibe:badge>

<\vibe:badge variant="outline" prefix="$" suffix="USD">99.00</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:badge variant="primary">
                    <x-slot:icon>
                        <svg class="stroke-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </x-slot:icon>
                    {{ __('docs/badge.icons_addons.featured') }}
                </vibe:badge>

                <vibe:badge variant="secondary">
                    {{ __('docs/badge.icons_addons.verified') }}
                    <x-slot:trailingIcon>
                        <svg class="stroke-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </x-slot:trailingIcon>
                </vibe:badge>

                <vibe:badge variant="outline" prefix="$" suffix="USD">99.00</vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Dismissible --}}
    <x-docs.ui.section
        id="dismissible"
        :title="__('docs/badge.dismissible.title')"
        :description="__('docs/badge.dismissible.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.dismissible.preview_title')">
            <vibe:preview.code>
<\vibe:badge variant="secondary" dismissible>Laravel</\vibe:badge>
<\vibe:badge variant="secondary" dismissible>Tailwind CSS</\vibe:badge>
<\vibe:badge variant="secondary" dismissible>Livewire</\vibe:badge>
<\vibe:badge variant="primary" dismissible>Alpine.js</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:badge variant="secondary" dismissible>Laravel</vibe:badge>
                <vibe:badge variant="secondary" dismissible>Tailwind CSS</vibe:badge>
                <vibe:badge variant="secondary" dismissible>Livewire</vibe:badge>
                <vibe:badge variant="primary" dismissible>Alpine.js</vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 8. As Link --}}
    <x-docs.ui.section
        id="as-link"
        :title="__('docs/badge.link.title')"
        :description="__('docs/badge.link.desc')"
        divider
    >
        <vibe:preview :title="__('docs/badge.link.preview_title')">
            <vibe:preview.code>
<\vibe:badge href="/docs/blade/button" variant="secondary">
    {{ __('docs/badge.link.changelog') }}
    <x-slot:trailingIcon>
        <svg class="stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7" /></svg>
    </x-slot:trailingIcon>
</\vibe:badge>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:badge href="/docs/blade/button" variant="secondary">
                    {{ __('docs/badge.link.changelog') }}
                    <x-slot:trailingIcon>
                        <svg class="stroke-current" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </x-slot:trailingIcon>
                </vibe:badge>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/badge.api.title')"
        :description="__('docs/badge.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-badge" class="text-base font-semibold text-foreground">{{ __('docs/badge.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/badge.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/badge.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/badge.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
