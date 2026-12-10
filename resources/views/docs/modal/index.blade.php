<x-docs.ui.page
    :title="__('docs/modal.title')"
    :description="__('docs/modal.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/modal.title'), 'url' => route('docs.modal.index')],
    ]"
    currentRoute="docs.modal.index"
>
    <x-docs.ui.hero
        :badge="__('docs/modal.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:modal"
        :group="__('docs/modal.group')"
        :title="__('docs/modal.title')"
        :description="__('docs/modal.description')"
        currentRoute="docs.modal.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/modal.hero_preview.title')">
        <vibe:preview.code>
<\vibe:button @click="$vibe.modal('hero-modal').show()" variant="primary">
    {{ __('docs/modal.hero_preview.btn') }}
</\vibe:button>

<\vibe:modal id="hero-modal" maxWidth="md">
    <\vibe:modal.header>
        <p class="font-semibold text-foreground">{{ __('docs/modal.hero_preview.modal_title') }}</p>
        <p class="text-xs font-normal text-muted-foreground">{{ __('docs/modal.hero_preview.modal_desc') }}</p>
    </\vibe:modal.header>
    <\vibe:modal.content class="space-y-4">
        <\vibe:input label="{{ __('docs/modal.hero_preview.label_name') }}" value="{{ __('docs/modal.hero_preview.value_name') }}" />
        <\vibe:input label="{{ __('docs/modal.hero_preview.label_slug') }}" value="{{ __('docs/modal.hero_preview.value_slug') }}" />
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.hero_preview.btn_cancel') }}</\vibe:button>
        <\vibe:button type="button" variant="primary" @click="close">{{ __('docs/modal.hero_preview.btn_save') }}</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button @click="$vibe.modal('hero-modal-live').show()" variant="primary">
                {{ __('docs/modal.hero_preview.btn') }}
            </vibe:button>

            <vibe:modal id="hero-modal-live" maxWidth="md">
                <vibe:modal.header>
                    <p class="font-semibold text-foreground">{{ __('docs/modal.hero_preview.modal_title') }}</p>
                    <p class="text-xs font-normal text-muted-foreground">{{ __('docs/modal.hero_preview.modal_desc') }}</p>
                </vibe:modal.header>
                <vibe:modal.content class="space-y-4">
                    <vibe:input :label="__('docs/modal.hero_preview.label_name')" :value="__('docs/modal.hero_preview.value_name')" />
                    <vibe:input :label="__('docs/modal.hero_preview.label_slug')" :value="__('docs/modal.hero_preview.value_slug')" />
                </vibe:modal.content>
                <vibe:modal.footer>
                    <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.hero_preview.btn_cancel') }}</vibe:button>
                    <vibe:button type="button" variant="primary" @click="close">{{ __('docs/modal.hero_preview.btn_save') }}</vibe:button>
                </vibe:modal.footer>
            </vibe:modal>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/modal.installation.title')"
        :description="__('docs/modal.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/modal.installation.cli_title')"
            code="php artisan vibe:component modal"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/modal.usage.title')"
        :description="__('docs/modal.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/modal.usage.blade_title')">
<\vibe:button @click="$vibe.modal('example-modal').show()">{{ __('docs/modal.usage.trigger_text') }}</\vibe:button>

<\vibe:modal id="example-modal">
    <\vibe:modal.header>{{ __('docs/modal.usage.sample_title') }}</\vibe:modal.header>
    <\vibe:modal.content>{{ __('docs/modal.usage.sample_body') }}</\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button variant="secondary" @click="close">{{ __('docs/modal.usage.sample_close') }}</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:highlight>
    </x-docs.ui.section>

    @include('docs.modal.partials.examples')
    @include('docs.modal.partials.advanced')
    @include('docs.modal.partials.api-reference')
</x-docs.ui.page>
