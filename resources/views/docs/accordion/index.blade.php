<x-docs.ui.page
    :title="__('docs/accordion.title')"
    :description="__('docs/accordion.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/accordion.title'), 'url' => route('docs.accordion.index')],
    ]"
    currentRoute="docs.accordion.index"
>
    <x-docs.ui.hero
        :badge="__('docs/accordion.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:accordion"
        :group="__('docs/accordion.group')"
        :title="__('docs/accordion.title')"
        :description="__('docs/accordion.description')"
        currentRoute="docs.accordion.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/accordion.hero_preview.title')">
        <vibe:preview.code>
<\vibe:accordion selected="q1">
    <\vibe:accordion.item value="q1" title="{{ __('docs/accordion.hero_preview.q1_title') }}">
        {{ __('docs/accordion.hero_preview.q1_desc') }}
    </\vibe:accordion.item>
    <\vibe:accordion.item value="q2" title="{{ __('docs/accordion.hero_preview.q2_title') }}">
        {{ __('docs/accordion.hero_preview.q2_desc') }}
    </\vibe:accordion.item>
    <\vibe:accordion.item value="q3" title="{{ __('docs/accordion.hero_preview.q3_title') }}">
        {{ __('docs/accordion.hero_preview.q3_desc') }}
    </\vibe:accordion.item>
</\vibe:accordion>
        </vibe:preview.code>

        <div class="w-full max-w-xl">
            <vibe:accordion selected="q1">
                <vibe:accordion.item value="q1" :title="__('docs/accordion.hero_preview.q1_title')">
                    {!! \App\Support\DocsText::inline(__('docs/accordion.hero_preview.q1_desc')) !!}
                </vibe:accordion.item>
                <vibe:accordion.item value="q2" :title="__('docs/accordion.hero_preview.q2_title')">
                    {!! \App\Support\DocsText::inline(__('docs/accordion.hero_preview.q2_desc')) !!}
                </vibe:accordion.item>
                <vibe:accordion.item value="q3" :title="__('docs/accordion.hero_preview.q3_title')">
                    {!! \App\Support\DocsText::inline(__('docs/accordion.hero_preview.q3_desc')) !!}
                </vibe:accordion.item>
            </vibe:accordion>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/accordion.installation.title')"
        :description="__('docs/accordion.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/accordion.installation.cli_title')"
            code="php artisan vibe:component accordion"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/accordion.usage.title')"
        :description="__('docs/accordion.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/accordion.usage.blade_title')">
<\vibe:accordion selected="policy">
    <\vibe:accordion.item value="policy" title="{{ __('docs/accordion.usage.sample_title') }}">
        {{ __('docs/accordion.usage.sample_body') }}
    </\vibe:accordion.item>
</\vibe:accordion>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic & Granular --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/accordion.basic_usage.title')"
        :description="__('docs/accordion.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/accordion.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:accordion selected="faq-1">
    <\vibe:accordion.item value="faq-1" title="{{ __('docs/accordion.basic_usage.q1_title') }}">
        {{ __('docs/accordion.basic_usage.q1_desc') }}
    </\vibe:accordion.item>
    <\vibe:accordion.item value="faq-2">
        <\vibe:accordion.heading>{{ __('docs/accordion.basic_usage.q2_title') }}</\vibe:accordion.heading>
        <\vibe:accordion.content>{{ __('docs/accordion.basic_usage.q2_desc') }}</\vibe:accordion.content>
    </\vibe:accordion.item>
    <\vibe:accordion.item value="faq-3" title="{{ __('docs/accordion.basic_usage.q3_title') }}">
        {{ __('docs/accordion.basic_usage.q3_desc') }}
    </\vibe:accordion.item>
</\vibe:accordion>
            </vibe:preview.code>

            <div class="w-full max-w-xl">
                <vibe:accordion selected="faq-1">
                    <vibe:accordion.item value="faq-1" :title="__('docs/accordion.basic_usage.q1_title')">
                        {{ __('docs/accordion.basic_usage.q1_desc') }}
                    </vibe:accordion.item>
                    <vibe:accordion.item value="faq-2">
                        <vibe:accordion.heading>{{ __('docs/accordion.basic_usage.q2_title') }}</vibe:accordion.heading>
                        <vibe:accordion.content>{{ __('docs/accordion.basic_usage.q2_desc') }}</vibe:accordion.content>
                    </vibe:accordion.item>
                    <vibe:accordion.item value="faq-3" :title="__('docs/accordion.basic_usage.q3_title')">
                        {{ __('docs/accordion.basic_usage.q3_desc') }}
                    </vibe:accordion.item>
                </vibe:accordion>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Single vs Multiple --}}
    <x-docs.ui.section
        id="expansion-types"
        :title="__('docs/accordion.types.title')"
        :description="__('docs/accordion.types.desc')"
        divider
    >
        <vibe:preview :title="__('docs/accordion.types.preview_title')">
            <vibe:preview.code>
<\vibe:accordion type="multiple" :selected="['sec', 'notif']">
    <\vibe:accordion.item value="sec" title="{{ __('docs/accordion.types.multi_q1') }}">{{ __('docs/accordion.types.multi_q1_desc') }}</\vibe:accordion.item>
    <\vibe:accordion.item value="notif" title="{{ __('docs/accordion.types.multi_q2') }}">{{ __('docs/accordion.types.multi_q2_desc') }}</\vibe:accordion.item>
    <\vibe:accordion.item value="api" title="{{ __('docs/accordion.types.multi_q3') }}">{{ __('docs/accordion.types.multi_q3_desc') }}</\vibe:accordion.item>
</\vibe:accordion>
            </vibe:preview.code>

            <div class="w-full max-w-xl">
                <vibe:accordion type="multiple" :selected="['sec', 'notif']">
                    <vibe:accordion.item value="sec" :title="__('docs/accordion.types.multi_q1')">{{ __('docs/accordion.types.multi_q1_desc') }}</vibe:accordion.item>
                    <vibe:accordion.item value="notif" :title="__('docs/accordion.types.multi_q2')">{{ __('docs/accordion.types.multi_q2_desc') }}</vibe:accordion.item>
                    <vibe:accordion.item value="api" :title="__('docs/accordion.types.multi_q3')">{{ __('docs/accordion.types.multi_q3_desc') }}</vibe:accordion.item>
                </vibe:accordion>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Visual Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/accordion.variants.title')"
        :description="__('docs/accordion.variants.desc')"
        divider
    >
        <div class="space-y-6">
            <vibe:preview :title="__('docs/accordion.variants.preview_separated_title')">
                <vibe:preview.code>
<\vibe:accordion variant="separated" selected="support">
    <\vibe:accordion.item value="support" title="{{ __('docs/accordion.variants.card_q1') }}">{{ __('docs/accordion.variants.card_q1_desc') }}</\vibe:accordion.item>
    <\vibe:accordion.item value="sla" title="{{ __('docs/accordion.variants.card_q2') }}">{{ __('docs/accordion.variants.card_q2_desc') }}</\vibe:accordion.item>
    <\vibe:accordion.item value="backup" title="{{ __('docs/accordion.variants.card_q3') }}">{{ __('docs/accordion.variants.card_q3_desc') }}</\vibe:accordion.item>
</\vibe:accordion>
                </vibe:preview.code>

                <div class="w-full max-w-xl">
                    <vibe:accordion variant="separated" selected="support">
                        <vibe:accordion.item value="support" :title="__('docs/accordion.variants.card_q1')">{{ __('docs/accordion.variants.card_q1_desc') }}</vibe:accordion.item>
                        <vibe:accordion.item value="sla" :title="__('docs/accordion.variants.card_q2')">{{ __('docs/accordion.variants.card_q2_desc') }}</vibe:accordion.item>
                        <vibe:accordion.item value="backup" :title="__('docs/accordion.variants.card_q3')">{{ __('docs/accordion.variants.card_q3_desc') }}</vibe:accordion.item>
                    </vibe:accordion>
                </div>
            </vibe:preview>

            <vibe:preview :title="__('docs/accordion.variants.preview_flush_title')">
                <vibe:preview.code>
<\vibe:accordion variant="flush">
    <\vibe:accordion.item value="f1" title="{{ __('docs/accordion.variants.card_q1') }}">{{ __('docs/accordion.variants.card_q1_desc') }}</\vibe:accordion.item>
    <\vibe:accordion.item value="f2" title="{{ __('docs/accordion.variants.card_q2') }}">{{ __('docs/accordion.variants.card_q2_desc') }}</\vibe:accordion.item>
</\vibe:accordion>
                </vibe:preview.code>

                <div class="w-full max-w-xl">
                    <vibe:accordion variant="flush">
                        <vibe:accordion.item value="f1" :title="__('docs/accordion.variants.card_q1')">{{ __('docs/accordion.variants.card_q1_desc') }}</vibe:accordion.item>
                        <vibe:accordion.item value="f2" :title="__('docs/accordion.variants.card_q2')">{{ __('docs/accordion.variants.card_q2_desc') }}</vibe:accordion.item>
                    </vibe:accordion>
                </div>
            </vibe:preview>
        </div>
    </x-docs.ui.section>

    {{-- 4. Sizes --}}
    <x-docs.ui.section
        id="sizes"
        :title="__('docs/accordion.sizes.title')"
        :description="__('docs/accordion.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/accordion.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:accordion size="sm">
    <\vibe:accordion.item value="sm" title="Small">Compact spacing for sidebars.</\vibe:accordion.item>
</\vibe:accordion>
<\vibe:accordion size="md">
    <\vibe:accordion.item value="md" title="Medium">Default balanced spacing.</\vibe:accordion.item>
</\vibe:accordion>
<\vibe:accordion size="lg">
    <\vibe:accordion.item value="lg" title="Large">Spacious layout for marketing FAQs.</\vibe:accordion.item>
</\vibe:accordion>
            </vibe:preview.code>

            <div class="w-full max-w-xl space-y-4">
                @foreach ([
                    'sm' => __('docs/accordion.sizes.size_sm'),
                    'md' => __('docs/accordion.sizes.size_md'),
                    'lg' => __('docs/accordion.sizes.size_lg'),
                ] as $sz => $lbl)
                    <vibe:accordion size="{{ $sz }}">
                        <vibe:accordion.item value="{{ $sz }}" :title="$lbl">
                            {{ __('docs/accordion.sizes.sample_content') }}
                        </vibe:accordion.item>
                    </vibe:accordion>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Icons, Badges & Subtitles --}}
    <x-docs.ui.section
        id="icons-badges"
        :title="__('docs/accordion.icons_badges.title')"
        :description="__('docs/accordion.icons_badges.desc')"
        divider
    >
        <vibe:preview :title="__('docs/accordion.icons_badges.preview_title')">
            <vibe:preview.code>
<\vibe:accordion variant="separated" selected="billing">
    <\vibe:accordion.item
        value="billing"
        title="{{ __('docs/accordion.icons_badges.billing_title') }}"
        subtitle="{{ __('docs/accordion.icons_badges.billing_sub') }}"
        badge="Active"
        badgeVariant="success"
    >
        <x-slot:icon><svg class="size-4" ... /></x-slot:icon>
        {{ __('docs/accordion.icons_badges.billing_desc') }}
    </\vibe:accordion.item>
</\vibe:accordion>
            </vibe:preview.code>

            <div class="w-full max-w-xl">
                <vibe:accordion variant="separated" selected="billing">
                    <vibe:accordion.item value="billing" :title="__('docs/accordion.icons_badges.billing_title')" :subtitle="__('docs/accordion.icons_badges.billing_sub')" badge="Active" badgeVariant="success">
                        <x-slot:icon><svg class="size-4 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg></x-slot:icon>
                        {{ __('docs/accordion.icons_badges.billing_desc') }}
                    </vibe:accordion.item>
                    <vibe:accordion.item value="team" :title="__('docs/accordion.icons_badges.team_title')" :subtitle="__('docs/accordion.icons_badges.team_sub')" badge="5 seats">
                        <x-slot:icon><svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></x-slot:icon>
                        {{ __('docs/accordion.icons_badges.team_desc') }}
                    </vibe:accordion.item>
                    <vibe:accordion.item value="api" :title="__('docs/accordion.icons_badges.api_title')" :subtitle="__('docs/accordion.icons_badges.api_sub')" badge="Protected" badgeVariant="warning">
                        <x-slot:icon><svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg></x-slot:icon>
                        {{ __('docs/accordion.icons_badges.api_desc') }}
                    </vibe:accordion.item>
                </vibe:accordion>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Chevron & Disabled --}}
    <x-docs.ui.section
        id="chevron-and-disabled"
        :title="__('docs/accordion.chevron.title')"
        :description="__('docs/accordion.chevron.desc')"
        divider
    >
        <vibe:preview :title="__('docs/accordion.chevron.preview_title')">
            <vibe:preview.code>
<\vibe:accordion chevronPosition="left" :collapsible="false" selected="open">
    <\vibe:accordion.item value="open" title="{{ __('docs/accordion.chevron.q1') }}">
        {{ __('docs/accordion.chevron.q1_desc') }}
    </\vibe:accordion.item>
    <\vibe:accordion.item value="locked" title="{{ __('docs/accordion.chevron.disabled_item') }}" :disabled="true">
        {{ __('docs/accordion.chevron.disabled_desc') }}
    </\vibe:accordion.item>
</\vibe:accordion>
            </vibe:preview.code>

            <div class="w-full max-w-xl">
                <vibe:accordion chevronPosition="left" :collapsible="false" selected="open">
                    <vibe:accordion.item value="open" :title="__('docs/accordion.chevron.q1')">
                        {{ __('docs/accordion.chevron.q1_desc') }}
                    </vibe:accordion.item>
                    <vibe:accordion.item value="locked" :title="__('docs/accordion.chevron.disabled_item')" :disabled="true">
                        {{ __('docs/accordion.chevron.disabled_desc') }}
                    </vibe:accordion.item>
                </vibe:accordion>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/accordion.api.title')"
        :description="__('docs/accordion.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-accordion-props" class="text-base font-semibold text-foreground">{{ __('docs/accordion.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/accordion.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-accordion-item-props" class="text-base font-semibold text-foreground">{{ __('docs/accordion.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/accordion.api.item_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-accordion-heading-props" class="text-base font-semibold text-foreground">{{ __('docs/accordion.api.heading_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/accordion.api.heading_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-accordion-slots" class="text-base font-semibold text-foreground">{{ __('docs/accordion.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/accordion.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
