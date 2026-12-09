{{-- 4. Loading State & Livewire Auto-Wiring --}}
<x-docs.ui.section
    id="status-loading"
    :title="__('docs/button.loading.title')"
    :description="__('docs/button.loading.desc')"
    divider
>
    <div class="space-y-4">
        <vibe:preview :title="__('docs/button.loading.preview_title')">
            <vibe:preview.code>
{{-- 1. Static Boolean & Custom Text --}}
<\vibe:button loading variant="primary">{{ __('docs/button.loading.saving') }}</\vibe:button>
<\vibe:button loading="{{ __('docs/button.loading.custom_text_loading') }}" variant="secondary">{{ __('docs/button.loading.custom_text_btn') }}</\vibe:button>
<\vibe:button loading variant="secondary" size="icon-md" aria-label="{{ __('docs/button.loading.saving') }}" />

{{-- 2. Interactive Reactive Alpine --}}
<div x-data="{ isProcessing: false }">
    <\vibe:button
        ::loading="isProcessing"
        loading="{{ __('docs/button.loading.alpine_demo_busy') }}"
        @click="isProcessing = true; setTimeout(() => isProcessing = false, 2000)"
        variant="primary"
    >
        {{ __('docs/button.loading.alpine_demo_btn') }}
    </\vibe:button>
</div>

{{-- 3. Auto-Wired Livewire --}}
<\vibe:button wire:click="save" loading variant="primary">{{ __('docs/button.livewire.sync') }}</\vibe:button>
<\vibe:button type="submit" wire:target="updatePassword" loading="{{ __('docs/button.loading.updating_text') }}" variant="secondary">{{ __('docs/button.loading.update_password_btn') }}</\vibe:button>
            </vibe:preview.code>
            <div class="w-full max-w-2xl space-y-5">
                <div class="space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/button.loading.interactive_label') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <vibe:button loading variant="primary">
                            {{ __('docs/button.loading.saving') }}
                        </vibe:button>
                        <vibe:button :loading="__('docs/button.loading.custom_text_loading')" variant="secondary">
                            {{ __('docs/button.loading.custom_text_btn') }}
                        </vibe:button>
                        <vibe:button loading variant="secondary" size="icon-md" :aria-label="__('docs/button.loading.saving')" />
                        <div x-data="{ isProcessing: false }">
                            <vibe:button
                                ::loading="isProcessing"
                                :loading="__('docs/button.loading.alpine_demo_busy')"
                                @click="isProcessing = true; setTimeout(() => isProcessing = false, 2000)"
                                variant="primary"
                            >
                                {{ __('docs/button.loading.alpine_demo_btn') }}
                            </vibe:button>
                        </div>
                    </div>
                </div>

                <div class="border-t border-border/60 pt-4 space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/button.loading.livewire_label') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <vibe:button variant="primary">{{ __('docs/button.livewire.sync') }}</vibe:button>
                        <vibe:button variant="secondary">{{ __('docs/button.loading.update_password_btn') }}</vibe:button>
                    </div>
                </div>
            </div>
        </vibe:preview>

        <x-docs.ui.callout variant="info">
            {!! \App\Support\DocsText::inline(__('docs/button.loading.livewire_note')) !!}
        </x-docs.ui.callout>
    </div>
</x-docs.ui.section>

{{-- 5. Animations, States & Hyperlinks --}}
<x-docs.ui.section
    id="status-tautan"
    :title="__('docs/button.states_links.title')"
    :description="__('docs/button.states_links.desc')"
    divider
>
    <div class="space-y-6">
        <vibe:preview :title="__('docs/button.states_links.preview_states_title')">
            <vibe:preview.code>
{{-- Attention Animations --}}
<\vibe:button pulse variant="primary">{{ __('docs/button.animation.cta') }}</\vibe:button>
<\vibe:button animation="shake" variant="destructive">{{ __('docs/button.animation.danger') }}</\vibe:button>
<\vibe:button animation="pop" variant="secondary">{{ __('docs/button.animation.pop') }}</\vibe:button>
<\vibe:button animation="wobble" variant="warning">{{ __('docs/button.animation.wobble') }}</\vibe:button>

{{-- Disabled & HTML Form Types --}}
<\vibe:button disabled variant="primary">{{ __('docs/button.status.disabled') }}</\vibe:button>
<\vibe:button disabled variant="secondary">{{ __('docs/button.status.disabled_secondary') }}</\vibe:button>
<\vibe:button type="submit" variant="primary">{{ __('docs/button.status.submit') }}</\vibe:button>
<\vibe:button type="reset" variant="secondary">{{ __('docs/button.status.reset') }}</\vibe:button>
            </vibe:preview.code>
            <div class="w-full max-w-2xl space-y-5">
                <div class="space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/button.states_links.animations_label') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <vibe:button pulse variant="primary">{{ __('docs/button.animation.cta') }}</vibe:button>
                        <vibe:button animation="shake" variant="destructive">{{ __('docs/button.animation.danger') }}</vibe:button>
                        <vibe:button animation="pop" variant="secondary">{{ __('docs/button.animation.pop') }}</vibe:button>
                        <vibe:button animation="wobble" variant="warning">{{ __('docs/button.animation.wobble') }}</vibe:button>
                    </div>
                </div>

                <div class="border-t border-border/60 pt-4 space-y-2.5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground text-center">
                        {{ __('docs/button.states_links.states_label') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3">
                        <vibe:button disabled variant="primary">{{ __('docs/button.status.disabled') }}</vibe:button>
                        <vibe:button disabled variant="secondary">{{ __('docs/button.status.disabled_secondary') }}</vibe:button>
                        <vibe:button type="submit" variant="primary">{{ __('docs/button.status.submit') }}</vibe:button>
                        <vibe:button type="reset" variant="secondary">{{ __('docs/button.status.reset') }}</vibe:button>
                    </div>
                </div>
            </div>
        </vibe:preview>

        <vibe:preview :title="__('docs/button.states_links.preview_link_title')">
            <vibe:preview.code>
{{-- Renders <a wire:navigate href="..."> --}}
<\vibe:button href="/docs/blade" variant="primary">{{ __('docs/button.link.docs') }}</\vibe:button>

<\vibe:button href="/docs/blade/input" variant="secondary">
    {{ __('docs/button.link.explore_input') }}
    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
</\vibe:button>

<\vibe:button href="/docs/blade" target="_blank" rel="noopener noreferrer" variant="secondary">{{ __('docs/button.states_links.external_docs') }}</\vibe:button>
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:button href="/docs/blade" variant="primary">{{ __('docs/button.link.docs') }}</vibe:button>
                <vibe:button href="/docs/blade/input" variant="secondary">
                    {{ __('docs/button.link.explore_input') }}
                    <svg class="size-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </vibe:button>
                <vibe:button href="/docs/blade" target="_blank" rel="noopener noreferrer" variant="secondary">{{ __('docs/button.states_links.external_docs') }}</vibe:button>
            </div>
        </vibe:preview>
    </div>
</x-docs.ui.section>
