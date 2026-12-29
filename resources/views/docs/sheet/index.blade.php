<x-docs.ui.page
    :title="__('docs/sheet.title')"
    :description="__('docs/sheet.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/sheet.title'), 'url' => route('docs.sheet.index')],
    ]"
    currentRoute="docs.sheet.index"
>
    <x-docs.ui.hero
        :badge="__('docs/sheet.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:sheet"
        :group="__('docs/sheet.group')"
        :title="__('docs/sheet.title')"
        :description="__('docs/sheet.description')"
        currentRoute="docs.sheet.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/sheet.hero_preview.title')">
        <vibe:preview.code>
<\vibe:button variant="primary" @click="$vibe.sheet('hero-sheet').show()">
    {{ __('docs/sheet.hero_preview.btn') }}
</\vibe:button>

<\vibe:sheet id="hero-sheet" position="right" size="md">
    <\vibe:sheet.header>
        <p class="font-semibold text-sm text-foreground">{{ __('docs/sheet.hero_preview.sheet_title') }}</p>
        <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/sheet.hero_preview.sheet_desc') }}</p>
    </\vibe:sheet.header>
    <\vibe:sheet.content class="space-y-4">
        <\vibe:input label="{{ __('docs/sheet.hero_preview.label_region') }}" value="{{ __('docs/sheet.hero_preview.value_region') }}" />
    </\vibe:sheet.content>
    <\vibe:sheet.footer class="flex justify-end gap-2">
        <\vibe:button type="button" variant="secondary" @click="close">{{ __('docs/sheet.hero_preview.btn_cancel') }}</\vibe:button>
        <\vibe:button type="button" variant="primary" @click="close">{{ __('docs/sheet.hero_preview.btn_save') }}</\vibe:button>
    </\vibe:sheet.footer>
</\vibe:sheet>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button variant="primary" @click="$vibe.sheet('hero-sheet-live').show()">
                {{ __('docs/sheet.hero_preview.btn') }}
            </vibe:button>

            <vibe:sheet id="hero-sheet-live" position="right" size="md">
                <vibe:sheet.header>
                    <p class="font-semibold text-sm text-foreground">{{ __('docs/sheet.hero_preview.sheet_title') }}</p>
                    <p class="text-xs text-muted-foreground mt-0.5">{{ __('docs/sheet.hero_preview.sheet_desc') }}</p>
                </vibe:sheet.header>
                <vibe:sheet.content class="space-y-4">
                    <vibe:input :label="__('docs/sheet.hero_preview.label_region')" :value="__('docs/sheet.hero_preview.value_region')" />
                </vibe:sheet.content>
                <vibe:sheet.footer class="flex justify-end gap-2">
                    <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/sheet.hero_preview.btn_cancel') }}</vibe:button>
                    <vibe:button type="button" variant="primary" @click="close">{{ __('docs/sheet.hero_preview.btn_save') }}</vibe:button>
                </vibe:sheet.footer>
            </vibe:sheet>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/sheet.installation.title')"
        :description="__('docs/sheet.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/sheet.installation.cli_title')"
            code="php artisan vibe:component sheet"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/sheet.usage.title')"
        :description="__('docs/sheet.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/sheet.usage.blade_title')">
<\vibe:button @click="$vibe.sheet('example-sheet').toggle()">{{ __('docs/sheet.usage.btn') }}</\vibe:button>

<\vibe:sheet id="example-sheet" position="right">
    <\vibe:sheet.header>{{ __('docs/sheet.usage.sample_title') }}</\vibe:sheet.header>
    <\vibe:sheet.content>{{ __('docs/sheet.usage.sample_body') }}</\vibe:sheet.content>
</\vibe:sheet>
        </vibe:highlight>
    </x-docs.ui.section>

    @include('docs.sheet.partials.basics')
    @include('docs.sheet.partials.advanced')
    @include('docs.sheet.partials.group')
    @include('docs.sheet.partials.api-reference')
</x-docs.ui.page>
