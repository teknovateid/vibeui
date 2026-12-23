{{-- Basic Composition --}}
<x-docs.ui.section
    id="basic-usage"
    :title="__('docs/modal.basic_usage.title')"
    :description="__('docs/modal.basic_usage.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.basic_usage.preview_title')">
        <vibe:preview.code>
<\vibe:button @click="$vibe.modal('demo-basic-modal').show()" variant="primary">
    {{ __('docs/modal.basic_usage.btn') }}
</\vibe:button>

<\vibe:modal id="demo-basic-modal">
    <\vibe:modal.header>
        <span>{{ __('docs/modal.basic_usage.modal_title') }}</span>
        <p class="text-sm font-normal text-muted-foreground">{{ __('docs/modal.basic_usage.modal_desc') }}</p>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground">{{ __('docs/modal.common.compound_desc') }}</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.basic_usage.btn_cancel') }}</\vibe:button>
        <\vibe:button type="button" variant="primary" @click="close">{{ __('docs/modal.basic_usage.btn_confirm') }}</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button @click="$vibe.modal('demo-basic-modal-live').show()" variant="primary">
                {{ __('docs/modal.basic_usage.btn') }}
            </vibe:button>

            <vibe:modal id="demo-basic-modal-live">
                <vibe:modal.header>
                    <span>{{ __('docs/modal.basic_usage.modal_title') }}</span>
                    <p class="text-sm font-normal text-muted-foreground">{{ __('docs/modal.basic_usage.modal_desc') }}</p>
                </vibe:modal.header>
                <vibe:modal.content>
                    <p class="text-sm text-muted-foreground leading-relaxed">{{ __('docs/modal.common.compound_desc') }}</p>
                </vibe:modal.content>
                <vibe:modal.footer>
                    <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.basic_usage.btn_cancel') }}</vibe:button>
                    <vibe:button type="button" variant="primary" @click="close">{{ __('docs/modal.basic_usage.btn_confirm') }}</vibe:button>
                </vibe:modal.footer>
            </vibe:modal>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Variants --}}
<x-docs.ui.section
    id="variants"
    :title="__('docs/modal.variants.title')"
    :description="__('docs/modal.variants.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.variants.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" class="capitalize" @click="$vibe.modal('modal-variant-default').show()">default</\vibe:button>
<\vibe:button variant="secondary" class="capitalize" @click="$vibe.modal('modal-variant-elevated').show()">elevated</\vibe:button>
<\vibe:button variant="secondary" class="capitalize" @click="$vibe.modal('modal-variant-container').show()">container</\vibe:button>

<\vibe:modal id="modal-variant-elevated" variant="elevated" maxWidth="md">
    <\vibe:modal.header>
        <div class="flex items-center gap-2">
            <span>Elevated Variant</span>
            <\vibe:badge variant="outline" class="font-mono">elevated</\vibe:badge>
        </div>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Solid elevated surface dialog.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            @foreach (['default', 'elevated', 'container'] as $variant)
                <vibe:button variant="secondary" class="capitalize" @click="$vibe.modal('modal-variant-{{ $variant }}-live').show()">
                    {{ $variant }}
                </vibe:button>

                <vibe:modal id="modal-variant-{{ $variant }}-live" variant="{{ $variant }}" maxWidth="md">
                    <vibe:modal.header>
                        <div class="flex items-center gap-2">
                            <span>{{ __('docs/modal.variants.modal_title', ['variant' => $variant]) }}</span>
                            <vibe:badge variant="outline" class="font-mono">{{ $variant }}</vibe:badge>
                        </div>
                    </vibe:modal.header>
                    <vibe:modal.content>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            {{ __('docs/modal.variants.modal_desc', ['variant' => $variant]) }}
                        </p>
                    </vibe:modal.content>
                    <vibe:modal.footer>
                        <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.common.btn_close') }}</vibe:button>
                    </vibe:modal.footer>
                </vibe:modal>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Sizes --}}
<x-docs.ui.section
    id="sizes"
    :title="__('docs/modal.sizes.title')"
    :description="__('docs/modal.sizes.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.sizes.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-size-sm')">Small (sm)</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-size-md')">Medium (md)</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-size-lg')">Large (lg)</\vibe:button>
<\vibe:button variant="primary" @click="$dispatch('open-modal', 'modal-size-2xl')">Default (2xl)</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-size-4xl')">Wide (4xl)</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-size-full')">Full Width (full)</\vibe:button>

<\vibe:modal id="modal-size-sm" maxWidth="sm">
    <\vibe:modal.header>
        <div class="flex items-center gap-2">
            <span>Small Modal</span>
            <\vibe:badge variant="outline" class="font-mono">sm</\vibe:badge>
        </div>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Compact dialog sized at sm.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            @foreach ([
                ['key' => 'sm', 'label' => __('docs/modal.sizes.sm_btn'), 'variant' => 'secondary'],
                ['key' => 'md', 'label' => __('docs/modal.sizes.md_btn'), 'variant' => 'secondary'],
                ['key' => 'lg', 'label' => __('docs/modal.sizes.lg_btn'), 'variant' => 'secondary'],
                ['key' => '2xl', 'label' => __('docs/modal.sizes.xl2_btn'), 'variant' => 'primary'],
                ['key' => '4xl', 'label' => __('docs/modal.sizes.xl4_btn'), 'variant' => 'secondary'],
                ['key' => 'full', 'label' => __('docs/modal.sizes.full_btn'), 'variant' => 'secondary'],
            ] as $s)
                <vibe:button @click="$dispatch('open-modal', 'modal-size-{{ $s['key'] }}')" variant="{{ $s['variant'] }}">
                    {{ $s['label'] }}
                </vibe:button>

                <vibe:modal id="modal-size-{{ $s['key'] }}" maxWidth="{{ $s['key'] }}">
                    <vibe:modal.header>
                        <div class="flex items-center gap-2">
                            <span>{{ __('docs/modal.sizes.modal_title', ['size' => $s['key']]) }}</span>
                            <vibe:badge variant="outline" class="font-mono">{{ $s['key'] }}</vibe:badge>
                        </div>
                    </vibe:modal.header>
                    <vibe:modal.content>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            {{ __('docs/modal.sizes.modal_desc', ['size' => $s['key']]) }}
                        </p>
                    </vibe:modal.content>
                    <vibe:modal.footer>
                        <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.sizes.btn_close') }}</vibe:button>
                    </vibe:modal.footer>
                </vibe:modal>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Positions --}}
<x-docs.ui.section
    id="positions"
    :title="__('docs/modal.positions.title')"
    :description="__('docs/modal.positions.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.positions.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-pos-top')">Top</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-pos-center')">Center</\vibe:button>
<\vibe:button variant="secondary" @click="$dispatch('open-modal', 'modal-pos-bottom')">Bottom</\vibe:button>

<\vibe:modal id="modal-pos-top" position="top" maxWidth="md">
    <\vibe:modal.header>
        <div class="flex items-center gap-2">
            <span>Top Modal</span>
            <\vibe:badge variant="outline" class="font-mono">top</\vibe:badge>
        </div>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Aligned to the top of the viewport.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>

<\vibe:modal id="modal-pos-center" position="center" maxWidth="md">
    <\vibe:modal.header>
        <div class="flex items-center gap-2">
            <span>Center Modal</span>
            <\vibe:badge variant="outline" class="font-mono">center</\vibe:badge>
        </div>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Centered in the viewport.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>

<\vibe:modal id="modal-pos-bottom" position="bottom" maxWidth="md">
    <\vibe:modal.header>
        <div class="flex items-center gap-2">
            <span>Bottom Modal</span>
            <\vibe:badge variant="outline" class="font-mono">bottom</\vibe:badge>
        </div>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Anchored near the bottom of the viewport.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">Close</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            @foreach ([
                ['key' => 'top', 'label' => __('docs/modal.positions.top_btn')],
                ['key' => 'center', 'label' => __('docs/modal.positions.center_btn')],
                ['key' => 'bottom', 'label' => __('docs/modal.positions.bottom_btn')],
            ] as $pos)
                <vibe:button @click="$dispatch('open-modal', 'modal-pos-{{ $pos['key'] }}')" variant="secondary">
                    {{ $pos['label'] }}
                </vibe:button>

                <vibe:modal id="modal-pos-{{ $pos['key'] }}" position="{{ $pos['key'] }}" maxWidth="md">
                    <vibe:modal.header>
                        <div class="flex items-center gap-2">
                            <span>{{ __('docs/modal.positions.modal_title', ['position' => $pos['key']]) }}</span>
                            <vibe:badge variant="outline" class="font-mono">{{ $pos['key'] }}</vibe:badge>
                        </div>
                    </vibe:modal.header>
                    <vibe:modal.content>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            {{ __('docs/modal.positions.modal_desc', ['position' => $pos['key']]) }}
                        </p>
                    </vibe:modal.content>
                    <vibe:modal.footer>
                        <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.positions.btn_close') }}</vibe:button>
                    </vibe:modal.footer>
                </vibe:modal>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Static / Non-Dismissible --}}
<x-docs.ui.section
    id="non-dismissible"
    :title="__('docs/modal.non_dismissible.title')"
    :description="__('docs/modal.non_dismissible.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.non_dismissible.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="destructive" @click="$dispatch('open-modal', 'modal-static-confirm')">
    {{ __('docs/modal.non_dismissible.btn') }}
</\vibe:button>

<\vibe:modal id="modal-static-confirm" :dismissible="false" :dismissibleButton="false" maxWidth="md">
    <\vibe:modal.header>
        <span class="text-destructive">{{ __('docs/modal.non_dismissible.modal_title') }}</span>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground">{{ __('docs/modal.non_dismissible.modal_desc') }}</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.non_dismissible.btn_cancel') }}</\vibe:button>
        <\vibe:button type="button" variant="destructive" @click="close">{{ __('docs/modal.non_dismissible.btn_confirm') }}</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex justify-center">
            <vibe:button @click="$dispatch('open-modal', 'modal-static-confirm-live')" variant="destructive">
                {{ __('docs/modal.non_dismissible.btn') }}
            </vibe:button>

            <vibe:modal id="modal-static-confirm-live" :dismissible="false" :dismissibleButton="false" maxWidth="md">
                <vibe:modal.header>
                    <span class="text-destructive">{{ __('docs/modal.non_dismissible.modal_title') }}</span>
                </vibe:modal.header>
                <vibe:modal.content>
                    <p class="text-sm text-muted-foreground leading-relaxed">{{ __('docs/modal.non_dismissible.modal_desc') }}</p>
                </vibe:modal.content>
                <vibe:modal.footer>
                    <vibe:button type="button" variant="secondary" @click="close">{{ __('docs/modal.non_dismissible.btn_cancel') }}</vibe:button>
                    <vibe:button type="button" variant="destructive" @click="close">{{ __('docs/modal.non_dismissible.btn_confirm') }}</vibe:button>
                </vibe:modal.footer>
            </vibe:modal>
        </div>
    </vibe:preview>
</x-docs.ui.section>

{{-- Entrance Animations --}}
<x-docs.ui.section
    id="animations"
    :title="__('docs/modal.animation.title')"
    :description="__('docs/modal.animation.desc')"
    divider
>
    <vibe:preview :title="__('docs/modal.animation.preview_title')">
        <vibe:preview.code>
<\vibe:button variant="secondary" class="font-mono text-xs" @click="$dispatch('open-modal', 'modal-anim-pop')">pop</\vibe:button>
<\vibe:button variant="secondary" class="font-mono text-xs" @click="$dispatch('open-modal', 'modal-anim-bounce')">bounce</\vibe:button>
<\vibe:button variant="secondary" class="font-mono text-xs" @click="$dispatch('open-modal', 'modal-anim-pulse')">pulse</\vibe:button>
<\vibe:button variant="secondary" class="font-mono text-xs" @click="$dispatch('open-modal', 'modal-anim-wobble')">wobble</\vibe:button>
<\vibe:button variant="secondary" class="font-mono text-xs" @click="$dispatch('open-modal', 'modal-anim-shake')">shake</\vibe:button>

<\vibe:modal id="modal-anim-bounce" animation="bounce" maxWidth="md">
    <\vibe:modal.header>
        <div class="flex items-center gap-2">
            <span>Entrance Animation</span>
            <\vibe:badge variant="outline" class="font-mono">bounce</\vibe:badge>
        </div>
    </\vibe:modal.header>
    <\vibe:modal.content>
        <p class="text-sm text-muted-foreground leading-relaxed">Plays the selected entrance animation preset on open.</p>
    </\vibe:modal.content>
    <\vibe:modal.footer>
        <\vibe:button type="button" variant="primary" @click="close">Close</\vibe:button>
    </\vibe:modal.footer>
</\vibe:modal>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-2.5">
            @foreach (['pop', 'bounce', 'pulse', 'wobble', 'shake'] as $anim)
                <vibe:button variant="secondary" class="font-mono text-xs" @click="$dispatch('open-modal', 'modal-anim-{{ $anim }}')">
                    {{ $anim }}
                </vibe:button>

                <vibe:modal id="modal-anim-{{ $anim }}" animation="{{ $anim }}" maxWidth="md">
                    <vibe:modal.header>
                        <div class="flex items-center gap-2">
                            <span>{{ __('docs/modal.animation.modal_title') }}</span>
                            <vibe:badge variant="outline" class="font-mono">{{ $anim }}</vibe:badge>
                        </div>
                    </vibe:modal.header>
                    <vibe:modal.content>
                        <p class="text-sm text-muted-foreground leading-relaxed">{{ __('docs/modal.animation.modal_desc') }}</p>
                    </vibe:modal.content>
                    <vibe:modal.footer>
                        <vibe:button type="button" variant="primary" @click="close">{{ __('docs/modal.animation.btn_close') }}</vibe:button>
                    </vibe:modal.footer>
                </vibe:modal>
            @endforeach
        </div>
    </vibe:preview>
</x-docs.ui.section>
