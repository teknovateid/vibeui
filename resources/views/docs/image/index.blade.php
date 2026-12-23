<x-docs.ui.page
    :title="__('docs/image.title')"
    :description="__('docs/image.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/image.title'), 'url' => route('docs.image.index')],
    ]"
    currentRoute="docs.image.index"
>
    <x-docs.ui.hero
        :badge="__('docs/image.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:image"
        :group="__('docs/image.group')"
        :title="__('docs/image.title')"
        :description="__('docs/image.description')"
        currentRoute="docs.image.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/image.hero_preview.title')">
        <vibe:preview.code>
<\vibe:image
    src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
    alt="{{ __('docs/image.hero_preview.alt') }}"
    caption="{{ __('docs/image.hero_preview.caption') }}"
    zoom
    class="w-full max-w-md aspect-video rounded-xl"
/>
        </vibe:preview.code>

        <div class="w-full flex justify-center">
            <vibe:image
                src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
                :alt="__('docs/image.hero_preview.alt')"
                :caption="__('docs/image.hero_preview.caption')"
                zoom
                class="w-full max-w-md aspect-video rounded-xl"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/image.installation.title')"
        :description="__('docs/image.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/image.installation.cli_title')"
            code="php artisan vibe:component image"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/image.usage.title')"
        :description="__('docs/image.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/image.usage.blade_title')">
<\vibe:image
    src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80"
    alt="{{ __('docs/image.usage.alt') }}"
    class="w-full max-w-md aspect-video rounded-xl"
/>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Basic & Skeleton --}}
    <x-docs.ui.section
        id="basic-usage"
        :title="__('docs/image.basic_usage.title')"
        :description="__('docs/image.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:image
    src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=800&auto=format&fit=crop&q=80"
    alt="{{ __('docs/image.basic_usage.alt_text') }}"
    :skeleton="true"
    class="w-full max-w-md aspect-video rounded-xl"
/>
            </vibe:preview.code>

            <div class="w-full flex justify-center">
                <vibe:image
                    src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=800&auto=format&fit=crop&q=80"
                    :alt="__('docs/image.basic_usage.alt_text')"
                    :skeleton="true"
                    class="w-full max-w-md aspect-video rounded-xl"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. LCP Priority --}}
    <x-docs.ui.section
        id="priority"
        :title="__('docs/image.priority.title')"
        :description="__('docs/image.priority.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.priority.preview_title')">
            <vibe:preview.code>
<\vibe:image
    src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1200&auto=format&fit=crop&q=80"
    alt="{{ __('docs/image.priority.alt_text') }}"
    caption="{{ __('docs/image.priority.caption') }}"
    :priority="true"
    class="w-full max-w-lg aspect-video rounded-xl"
/>
            </vibe:preview.code>

            <div class="w-full flex justify-center">
                <vibe:image
                    src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1200&auto=format&fit=crop&q=80"
                    :alt="__('docs/image.priority.alt_text')"
                    :caption="__('docs/image.priority.caption')"
                    :priority="true"
                    class="w-full max-w-lg aspect-video rounded-xl"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Fallbacks --}}
    <x-docs.ui.section
        id="fallback"
        :title="__('docs/image.fallback.title')"
        :description="__('docs/image.fallback.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.fallback.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:image src="/broken-image-path.jpg" alt="{{ __('docs/image.fallback.broken_alt') }}" fallback="placeholder" class="aspect-square rounded-xl" />
<\vibe:image src="/broken-image-path.jpg" initials="VB" class="aspect-square rounded-xl bg-primary/10 text-primary" />
<\vibe:image src="/broken-image-path.jpg" name="Fahril Hadi" class="aspect-square rounded-xl bg-info/10 text-info" />
<\vibe:image src="/broken-image-path.jpg" fallback="https://images.unsplash.com/photo-1557683316-973673baf926?w=400" class="aspect-square rounded-xl" />
            </vibe:preview.code>

            <div class="w-full grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="space-y-1.5">
                    <vibe:image src="/broken-404.png" :alt="__('docs/image.fallback.broken_alt')" fallback="placeholder" class="w-full aspect-square rounded-xl border border-border" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.fallback.broken_label') }}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="/broken-404.png" initials="VB" class="w-full aspect-square rounded-xl bg-primary/10 text-primary" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.fallback.initials_label') }}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="/broken-404.png" name="Fahril Hadi" class="w-full aspect-square rounded-xl bg-info/10 text-info" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.fallback.name_label') }}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="/broken-404.png" :alt="__('docs/image.fallback.custom_url_alt')" fallback="https://images.unsplash.com/photo-1557683316-973673baf926?w=400&auto=format&fit=crop&q=80" class="w-full aspect-square rounded-xl" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.fallback.fallback_label') }}</p>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Lightbox Zoom & Gallery --}}
    <x-docs.ui.section
        id="lightbox-gallery"
        :title="__('docs/image.lightbox.title')"
        :description="__('docs/image.lightbox.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.lightbox.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:image.gallery group="rooms" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <\vibe:image src=".../photo-1600585154340-be6161a56a0c?w=500" previewSrc="...w=1600" caption="{{ __('docs/image.lightbox.room_1') }}" zoom class="aspect-square rounded-xl" />
    <\vibe:image src=".../photo-1616594039964-ae9021a400a0?w=500" caption="{{ __('docs/image.lightbox.room_2') }}" zoom class="aspect-square rounded-xl" />
    <\vibe:image src=".../photo-1556911220-bff31c812dba?w=500" caption="{{ __('docs/image.lightbox.room_3') }}" zoom class="aspect-square rounded-xl" />
    <\vibe:image src=".../photo-1600566753376-12c8ab7fb75b?w=500" caption="{{ __('docs/image.lightbox.room_4') }}" zoom standalone class="aspect-square rounded-xl" />
</\vibe:image.gallery>
            </vibe:preview.code>

            <div class="w-full">
                <vibe:image.gallery group="rooms-demo" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <vibe:image
                        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=500&auto=format&fit=crop&q=80"
                        previewSrc="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&auto=format&fit=crop&q=85"
                        :caption="__('docs/image.lightbox.room_1')"
                        :alt="__('docs/image.lightbox.room_1')"
                        zoom
                        class="w-full aspect-square rounded-xl"
                    />
                    <vibe:image
                        src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=500&auto=format&fit=crop&q=80"
                        :caption="__('docs/image.lightbox.room_2')"
                        :alt="__('docs/image.lightbox.room_2')"
                        zoom
                        class="w-full aspect-square rounded-xl"
                    />
                    <vibe:image
                        src="https://images.unsplash.com/photo-1556911220-bff31c812dba?w=500&auto=format&fit=crop&q=80"
                        :caption="__('docs/image.lightbox.room_3')"
                        :alt="__('docs/image.lightbox.room_3')"
                        zoom
                        class="w-full aspect-square rounded-xl"
                    />
                    <vibe:image
                        src="https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?w=500&auto=format&fit=crop&q=80"
                        :caption="__('docs/image.lightbox.room_4') . ' (standalone)'"
                        :alt="__('docs/image.lightbox.room_4')"
                        zoom
                        standalone
                        class="w-full aspect-square rounded-xl"
                    />
                </vibe:image.gallery>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Aspect Ratios & Figcaption --}}
    <x-docs.ui.section
        id="aspect-ratios"
        :title="__('docs/image.aspect_ratios.title')"
        :description="__('docs/image.aspect_ratios.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.aspect_ratios.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:image src="..." class="aspect-video rounded-xl" />
<\vibe:image src="..." class="aspect-square rounded-xl" />
<\vibe:image src="..." class="aspect-4/3 rounded-xl">
    <div class="flex items-center justify-between pt-2">
        <span class="text-xs font-medium">{{ __('docs/image.aspect_ratios.slot_title') }}</span>
        <\vibe:badge variant="secondary">{{ __('docs/image.aspect_ratios.slot_tag') }}</\vibe:badge>
    </div>
</\vibe:image>
            </vibe:preview.code>

            <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                <div class="space-y-1.5">
                    <vibe:image src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" alt="16:9" class="w-full aspect-video rounded-xl" />
                    <p class="text-[11px] text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/image.aspect_ratios.ratio_16_9')) !!}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" alt="1:1" class="w-full aspect-square rounded-xl" />
                    <p class="text-[11px] text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/image.aspect_ratios.ratio_1_1')) !!}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" alt="4:3" class="w-full aspect-4/3 rounded-xl">
                        <div class="flex items-center justify-between pt-1.5">
                            <span class="text-xs font-medium text-foreground">{{ __('docs/image.aspect_ratios.slot_title') }}</span>
                            <vibe:badge variant="secondary">{{ __('docs/image.aspect_ratios.slot_tag') }}</vibe:badge>
                        </div>
                    </vibe:image>
                    <p class="text-[11px] text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/image.aspect_ratios.ratio_4_3')) !!}</p>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Styling & Object Fit --}}
    <x-docs.ui.section
        id="styling"
        :title="__('docs/image.styling.title')"
        :description="__('docs/image.styling.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.styling.preview_title')" :center="false">
            <vibe:preview.code>
<\vibe:image src="..." imgClass="object-contain bg-muted/40 p-2" class="aspect-video rounded-xl border" />
<\vibe:image src="..." imgClass="object-cover transition-transform duration-300 hover:scale-105" class="aspect-video rounded-xl overflow-hidden" />
<\vibe:image src="..." imgClass="object-cover grayscale hover:grayscale-0 transition-all duration-300" class="aspect-video rounded-xl" />
            </vibe:preview.code>

            <div class="w-full grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <vibe:image src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" alt="Contain" imgClass="w-full h-full object-contain p-2" class="w-full aspect-video rounded-xl border border-border bg-muted/30" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.styling.contain_label') }}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" alt="Zoom hover" imgClass="w-full h-full object-cover transition-transform duration-300 hover:scale-105" class="w-full aspect-video rounded-xl overflow-hidden" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.styling.zoom_label') }}</p>
                </div>
                <div class="space-y-1.5">
                    <vibe:image src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" alt="Grayscale" imgClass="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-300" class="w-full aspect-video rounded-xl" />
                    <p class="text-[11px] text-center text-muted-foreground">{{ __('docs/image.styling.filter_label') }}</p>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 7. Card Compositions --}}
    <x-docs.ui.section
        id="compositions"
        :title="__('docs/image.compositions.title')"
        :description="__('docs/image.compositions.desc')"
        divider
    >
        <vibe:preview :title="__('docs/image.compositions.preview_title')">
            <vibe:preview.code>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
    <\vibe:card class="p-0 overflow-hidden">
        <\vibe:image src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=80" alt="Workspace" class="w-full aspect-video" />
        <\vibe:card.content class="p-4 space-y-2">
            <\vibe:badge variant="secondary">Article</\vibe:badge>
            <p class="font-semibold text-sm">Modern UI Systems</p>
            <p class="text-xs text-muted-foreground">Consistent spacing and adaptive surfaces.</p>
            <\vibe:button variant="secondary">Read More</\vibe:button>
        </\vibe:card.content>
    </\vibe:card>

    <\vibe:card class="p-5 flex items-center gap-4">
        <\vibe:image src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=250&auto=format&fit=crop&q=80" name="Alya Kusuma" class="size-16 rounded-full shrink-0" />
        <div class="space-y-1.5 min-w-0">
            <p class="font-semibold text-sm truncate">Alya Kusuma</p>
            <p class="text-xs text-muted-foreground truncate">Product Designer</p>
            <\vibe:button variant="secondary" size="xs">View Profile</\vibe:button>
        </div>
    </\vibe:card>
</div>
            </vibe:preview.code>

            <div class="w-full max-w-2xl grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                <vibe:card class="p-0 overflow-hidden">
                    <vibe:image src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=80" :alt="__('docs/image.compositions.blog_card_title')" class="w-full aspect-video" />
                    <vibe:card.content class="p-4 space-y-2">
                        <div class="flex items-center justify-between text-xs text-muted-foreground">
                            <vibe:badge variant="secondary">{{ __('docs/image.compositions.blog_card_category') }}</vibe:badge>
                            <span>{{ __('docs/image.compositions.blog_card_date') }}</span>
                        </div>
                        <p class="font-semibold text-sm text-foreground">{{ __('docs/image.compositions.blog_card_title') }}</p>
                        <p class="text-xs text-muted-foreground">{{ __('docs/image.compositions.blog_card_desc') }}</p>
                        <div class="pt-1">
                            <vibe:button variant="secondary">{{ __('docs/image.compositions.blog_card_btn') }}</vibe:button>
                        </div>
                    </vibe:card.content>
                </vibe:card>

                <vibe:card class="p-5 flex items-center gap-4">
                    <vibe:image src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=250&auto=format&fit=crop&q=80" :name="__('docs/image.compositions.profile_card_name')" class="size-16 rounded-full shrink-0" />
                    <div class="space-y-1.5 min-w-0">
                        <p class="font-semibold text-sm text-foreground truncate">{{ __('docs/image.compositions.profile_card_name') }}</p>
                        <p class="text-xs text-muted-foreground truncate">{{ __('docs/image.compositions.profile_card_role') }}</p>
                        <vibe:button variant="secondary" size="xs">{{ __('docs/image.compositions.profile_card_btn') }}</vibe:button>
                    </div>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/image.api.title')"
        :description="__('docs/image.api.desc')"
    >
        <div class="space-y-8">
            <div class="space-y-3">
                <h3 id="api-image-props" class="text-base font-semibold text-foreground">{{ __('docs/image.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/image.api.main_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-image-gallery-props" class="text-base font-semibold text-foreground">{{ __('docs/image.api.gallery_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/image.api.gallery_props')" />
            </div>

            <div class="space-y-3">
                <h3 id="api-image-slots" class="text-base font-semibold text-foreground">{{ __('docs/image.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/image.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
