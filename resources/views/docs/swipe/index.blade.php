<x-docs.ui.page
    :title="__('docs/swipe.title')"
    :description="__('docs/swipe.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/swipe.title'), 'url' => route('docs.swipe.index')],
    ]"
    currentRoute="docs.swipe.index"
>
    <x-docs.ui.hero
        :badge="__('docs/swipe.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:swipe"
        :group="__('docs/swipe.group')"
        :title="__('docs/swipe.title')"
        :description="__('docs/swipe.description')"
        currentRoute="docs.swipe.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/swipe.hero_preview.title')">
        <vibe:preview.code>
<\vibe:swipe
    label="{{ __('docs/swipe.hero_preview.label') }}"
    confirmedLabel="{{ __('docs/swipe.hero_preview.confirmed') }}"
    :autoReset="2200"
/>
        </vibe:preview.code>

        <div class="w-full max-w-sm">
            <vibe:swipe
                :label="__('docs/swipe.hero_preview.label')"
                :confirmedLabel="__('docs/swipe.hero_preview.confirmed')"
                :autoReset="2200"
                @click="$vibe.toast.success({{ \Illuminate\Support\Js::from(__('docs/swipe.hero_preview.toast')) }})"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/swipe.installation.title')"
        :description="__('docs/swipe.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/swipe.installation.cli_title')"
            code="php artisan vibe:component swipe"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/swipe.usage.title')"
        :description="__('docs/swipe.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/swipe.usage.blade_title')">
<\vibe:swipe label="{{ __('docs/swipe.usage.label') }}" confirmedLabel="{{ __('docs/swipe.usage.confirmed') }}" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic Usage & Click Interop --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/swipe.basic_usage.title')"
        :description="__('docs/swipe.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/swipe.basic_usage.preview_title')">
            <vibe:preview.code>
<div x-data="{ clicks: 0 }">
    <\vibe:card variant="container" class="space-y-4">
        <div class="flex items-center justify-between gap-2">
            <div>
                <p class="font-semibold text-sm text-foreground">Slide to Confirm</p>
                <p class="text-xs text-muted-foreground">Drag the handle right to trigger action.</p>
            </div>
            <\vibe:badge variant="secondary" class="font-mono">Count: <span x-text="clicks">0</span></\vibe:badge>
        </div>

        <\vibe:swipe
            label="Slide to confirm"
            confirmedLabel="Confirmed!"
            :autoReset="1800"
            @click="clicks++"
        />
    </\vibe:card>
</div>
            </vibe:preview.code>

            <div class="w-full max-w-md space-y-4" x-data="{ clicks: 0 }">
                <vibe:card variant="container" class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-sm text-foreground">{{ __('docs/swipe.basic_usage.card_title') }}</p>
                            <p class="text-xs text-muted-foreground">{{ __('docs/swipe.basic_usage.card_desc') }}</p>
                        </div>
                        <vibe:badge variant="secondary" class="font-mono">{{ __('docs/swipe.basic_usage.counter') }} <span x-text="clicks">0</span></vibe:badge>
                    </div>

                    <vibe:swipe
                        :label="__('docs/swipe.basic_usage.label')"
                        :confirmedLabel="__('docs/swipe.basic_usage.confirmed')"
                        :autoReset="1800"
                        @click="clicks++; $vibe.toast.success({{ \Illuminate\Support\Js::from(__('docs/swipe.basic_usage.toast')) }})"
                    />
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Form Submit --}}
    <x-docs.ui.section
        id="form-submit"
        :title="__('docs/swipe.form_submit.title')"
        :description="__('docs/swipe.form_submit.desc')"
        divider
    >
        <vibe:preview :title="__('docs/swipe.form_submit.preview_title')">
            <vibe:preview.code>
<form @submit.prevent="submitOrder">
    <\vibe:input name="account" label="{{ __('docs/swipe.form_submit.input_label') }}" required />
    <\vibe:swipe type="submit" name="confirmed" value="yes" label="{{ __('docs/swipe.form_submit.label') }}" />
</form>
            </vibe:preview.code>

            <form
                @submit.prevent="$vibe.toast.success({{ \Illuminate\Support\Js::from(__('docs/swipe.form_submit.toast')) }})"
                class="w-full max-w-sm space-y-4"
            >
                <vibe:input name="account" :label="__('docs/swipe.form_submit.input_label')" :placeholder="__('docs/swipe.form_submit.input_ph')" value="8219-3910-2910" required />
                <vibe:swipe type="submit" name="confirmed" value="1" :label="__('docs/swipe.form_submit.label')" :confirmedLabel="__('docs/swipe.form_submit.confirmed')" :autoReset="2000" />
            </form>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Sizes --}}
    <x-docs.ui.section
        id="sizes"
        :title="__('docs/swipe.sizes.title')"
        :description="__('docs/swipe.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/swipe.sizes.preview_title')">
            <vibe:preview.code>
<div class="w-full max-w-sm space-y-3">
    <div class="flex items-center gap-3">
        <\vibe:badge variant="outline" class="font-mono w-10 justify-center shrink-0">xs</\vibe:badge>
        <\vibe:swipe size="xs" label="Slide (xs)" />
    </div>
    <div class="flex items-center gap-3">
        <\vibe:badge variant="outline" class="font-mono w-10 justify-center shrink-0">sm</\vibe:badge>
        <\vibe:swipe size="sm" label="Slide (sm)" />
    </div>
    <div class="flex items-center gap-3">
        <\vibe:badge variant="outline" class="font-mono w-10 justify-center shrink-0">md</\vibe:badge>
        <\vibe:swipe size="md" label="Slide (md)" />
    </div>
    <div class="flex items-center gap-3">
        <\vibe:badge variant="outline" class="font-mono w-10 justify-center shrink-0">lg</\vibe:badge>
        <\vibe:swipe size="lg" label="Slide (lg)" />
    </div>
    <div class="flex items-center gap-3">
        <\vibe:badge variant="outline" class="font-mono w-10 justify-center shrink-0">xl</\vibe:badge>
        <\vibe:swipe size="xl" label="Slide (xl)" />
    </div>
</div>
            </vibe:preview.code>

            <div class="w-full max-w-sm space-y-3">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $sz)
                    <div class="flex items-center gap-3">
                        <vibe:badge variant="outline" class="font-mono w-10 justify-center shrink-0">{{ $sz }}</vibe:badge>
                        <div class="flex-1">
                            <vibe:swipe size="{{ $sz }}" :label="__('docs/swipe.sizes.label') . ' (' . $sz . ')'" :autoReset="1500" />
                        </div>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Corner Shape --}}
    <x-docs.ui.section
        id="corner-shape"
        :title="__('docs/swipe.corner_shape.title')"
        :description="__('docs/swipe.corner_shape.desc')"
        divider
    >
        <vibe:preview :title="__('docs/swipe.corner_shape.preview_title')">
            <vibe:preview.code>
<\vibe:swipe label="{{ __('docs/swipe.corner_shape.label_standard') }}" />
<\vibe:swipe class="rounded-full" label="{{ __('docs/swipe.corner_shape.label_pill') }}" />
            </vibe:preview.code>

            <div class="w-full max-w-sm space-y-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-muted-foreground">{{ __('docs/swipe.corner_shape.standard_label') }}</p>
                    <vibe:swipe :label="__('docs/swipe.corner_shape.label_standard')" :autoReset="1500" />
                </div>
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-muted-foreground">{{ __('docs/swipe.corner_shape.pill_label') }}</p>
                    <vibe:swipe class="rounded-full" :label="__('docs/swipe.corner_shape.label_pill')" :autoReset="1500" />
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Variants --}}
    <x-docs.ui.section
        id="variants"
        :title="__('docs/swipe.variants.title')"
        :description="__('docs/swipe.variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/swipe.variants.preview_title')">
            <vibe:preview.code>
<\vibe:swipe variant="primary" label="{{ __('docs/swipe.variants.slide_continue') }}" />
<\vibe:swipe variant="success" label="{{ __('docs/swipe.variants.slide_pay') }}" />
<\vibe:swipe variant="destructive" label="{{ __('docs/swipe.variants.slide_delete') }}" />
<\vibe:swipe variant="warning" label="{{ __('docs/swipe.variants.slide_cancel') }}" />
<\vibe:swipe variant="info" label="{{ __('docs/swipe.variants.slide_sync') }}" />
<\vibe:swipe variant="secondary" label="{{ __('docs/swipe.variants.slide_archive') }}" />
            </vibe:preview.code>

            <div class="w-full max-w-sm space-y-3">
                @foreach ([
                    'primary' => __('docs/swipe.variants.slide_continue'),
                    'success' => __('docs/swipe.variants.slide_pay'),
                    'destructive' => __('docs/swipe.variants.slide_delete'),
                    'warning' => __('docs/swipe.variants.slide_cancel'),
                    'info' => __('docs/swipe.variants.slide_sync'),
                    'secondary' => __('docs/swipe.variants.slide_archive'),
                ] as $var => $lbl)
                    <vibe:swipe variant="{{ $var }}" :label="$lbl" :autoReset="1500" />
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Reset & Disabled --}}
    <x-docs.ui.section
        id="reset-disabled"
        :title="__('docs/swipe.reset_disabled.title')"
        :description="__('docs/swipe.reset_disabled.desc')"
        divider
    >
        <vibe:preview :title="__('docs/swipe.reset_disabled.preview_title')">
            <vibe:preview.code>
<\vibe:swipe id="ext-reset-swipe" label="{{ __('docs/swipe.reset_disabled.label') }}" />
<\vibe:button variant="secondary" @click="$dispatch('reset-swipe', 'ext-reset-swipe')">{{ __('docs/swipe.reset_disabled.btn_reset') }}</\vibe:button>
<\vibe:swipe :disabled="true" label="{{ __('docs/swipe.reset_disabled.disabled_label') }}" />
            </vibe:preview.code>

            <div class="w-full max-w-sm space-y-4">
                <div class="space-y-2">
                    <vibe:swipe id="ext-reset-swipe-live" :label="__('docs/swipe.reset_disabled.label')" :confirmedLabel="__('docs/swipe.reset_disabled.confirmed')" />
                    <div class="flex justify-center">
                        <vibe:button variant="secondary" @click="$dispatch('reset-swipe', 'ext-reset-swipe-live')">
                            {{ __('docs/swipe.reset_disabled.btn_reset') }}
                        </vibe:button>
                    </div>
                </div>
                <vibe:swipe :disabled="true" :label="__('docs/swipe.reset_disabled.disabled_label')" />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/swipe.api.title')"
        :description="__('docs/swipe.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-swipe-props" class="text-base font-semibold text-foreground">{{ __('docs/swipe.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/swipe.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-swipe-events" class="text-base font-semibold text-foreground">{{ __('docs/swipe.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :headers="__('docs/swipe.api.events_headers')" :items="__('docs/swipe.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
