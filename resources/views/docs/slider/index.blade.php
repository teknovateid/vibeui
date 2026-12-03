<x-docs.ui.page
    :title="__('docs/slider.title')"
    :description="__('docs/slider.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/slider.title'), 'url' => route('docs.slider.index')],
    ]"
    currentRoute="docs.slider.index"
>
    <x-docs.ui.hero
        :badge="__('docs/slider.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:slider"
        :group="__('docs/slider.group')"
        :title="__('docs/slider.title')"
        :description="__('docs/slider.description')"
    >
        <div class="flex flex-wrap items-center gap-1.5">
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">cols</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">keyboard</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">fullscreen</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">vibe:image</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">indicators</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">autoplay</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">loop</vibe:badge>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Basic Slider & Fullscreen Lightbox --}}
    <section id="penggunaan-dasar" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.basic.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.basic.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.basic.preview_title')">
            <vibe:preview.code>
<vibe:slider keyboard fullscreen zoom aspect="video" class="max-w-2xl mx-auto">
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
        previewSrc="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1800&auto=format&fit=crop&q=85"
        alt="Yosemite Valley"
        title="Yosemite Valley"
        description="Click the fullscreen button or image to inspect in <vibe:image.lightbox>."
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80"
        previewSrc="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=1800&auto=format&fit=crop&q=85"
        alt="Misty Forest"
        title="Misty Pine Ridge"
        description="Zoom, pan, download, and navigate with Arrow keys inside the lightbox."
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80"
        alt="Developer Workspace"
        title="Focused Workspace"
        description="Supports keyboard navigation when the keyboard attribute is enabled."
    />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider keyboard fullscreen zoom aspect="video" class="max-w-2xl mx-auto">
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
                        previewSrc="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1800&auto=format&fit=crop&q=85"
                        alt="Yosemite Valley"
                        title="Yosemite Valley"
                        description="Click the fullscreen button or image to inspect in vibe:image.lightbox."
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80"
                        previewSrc="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=1800&auto=format&fit=crop&q=85"
                        alt="Misty Forest"
                        title="Misty Pine Ridge"
                        description="Zoom, pan, download, and navigate with Arrow keys inside the lightbox."
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80"
                        alt="Developer Workspace"
                        title="Focused Workspace"
                        description="Supports keyboard navigation when the keyboard attribute is enabled."
                    />
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 2. Multi-Column Responsive Slider --}}
    <section id="multi-kolom" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.columns.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.columns.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.columns.preview_title')">
            <vibe:preview.code>
<vibe:slider
    cols="1 sm:2 lg:3"
    gap="md"
    step="page"
    peek="sm"
    indicators="pills"
    keyboard
    fullscreen
>
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        badge="Featured"
        title="Modern Living Room"
        subtitle="Interior"
        textPosition="bottom"
        class="border border-border bg-card"
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        title="Nordic Lounge"
        subtitle="Studio"
        textPosition="bottom"
        class="border border-border bg-card"
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        title="Bright Kitchen"
        subtitle="Home"
        textPosition="bottom"
        class="border border-border bg-card"
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        title="Minimalist Loft"
        subtitle="Workspace"
        textPosition="bottom"
        class="border border-border bg-card"
    />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider
                    cols="1 sm:2 lg:3"
                    gap="md"
                    step="page"
                    peek="sm"
                    indicators="pills"
                    keyboard
                    fullscreen
                >
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        badge="Featured"
                        title="Modern Living Room"
                        subtitle="Interior"
                        textPosition="bottom"
                        class="border border-border bg-card"
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        title="Nordic Lounge"
                        subtitle="Studio"
                        textPosition="bottom"
                        class="border border-border bg-card"
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        title="Bright Kitchen"
                        subtitle="Home"
                        textPosition="bottom"
                        class="border border-border bg-card"
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        title="Minimalist Loft"
                        subtitle="Workspace"
                        textPosition="bottom"
                        class="border border-border bg-card"
                    />
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 3. Text, Overlay & Custom Card Slides --}}
    <section id="teks-dan-kartu" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.text_cards.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.text_cards.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.text_cards.preview_title')">
            <vibe:preview.code>
<vibe:slider cols="1 md:2" gap="lg" keyboard fullscreen indicators="dots">
    <vibe:slider.item label="Testimonial 1">
        <vibe:card class="h-full p-6 flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <vibe:badge variant="success" size="xs" class="rounded-full">Case Study</vibe:badge>
                <p class="text-sm sm:text-base text-foreground leading-relaxed">
                    "Vibe Slider gives us native scroll-snap smoothness, keyboard support, and unified lightbox fullscreen without extra npm packages."
                </p>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-border/60">
                <vibe:avatar name="Rina Putri" size="sm" />
                <div>
                    <p class="text-sm font-semibold text-foreground">Rina Putri</p>
                    <p class="text-xs text-muted-foreground">Design Systems Engineer</p>
                </div>
            </div>
        </vibe:card>
    </vibe:slider.item>

    <vibe:slider.item label="Announcement" class="bg-primary text-primary-foreground p-6 justify-center">
        <vibe:slider.caption
            badge="Release"
            badgeVariant="secondary"
            title="Composable Slide Captions"
            description="Drop arbitrary cards, announcements, CTAs, or custom layouts inside any slide."
            align="center"
            :scrim="false"
            titleClass="text-primary-foreground"
            descriptionClass="text-primary-foreground/85"
        >
            <x-slot:actions>
                <vibe:button variant="secondary" size="sm" class="rounded-full">Explore Docs</vibe:button>
            </x-slot:actions>
        </vibe:slider.caption>
    </vibe:slider.item>

    <vibe:slider.item
        src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80"
        aspect="video"
        badge="Hardware"
        title="Overlay Text + CTA"
        description="Overlay captions automatically apply a contrast scrim."
        textPosition="overlay-center"
        textAlign="center"
    >
        <x-slot:actions>
            <vibe:button variant="primary" size="xs" class="rounded-full">Inspect</vibe:button>
        </x-slot:actions>
    </vibe:slider.item>
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider cols="1 md:2" gap="lg" keyboard fullscreen indicators="dots">
                    <vibe:slider.item label="Testimonial 1">
                        <vibe:card class="h-full p-6 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <vibe:badge variant="success" size="xs" class="rounded-full">Case Study</vibe:badge>
                                <p class="text-sm sm:text-base text-foreground leading-relaxed">
                                    "Vibe Slider gives us native scroll-snap smoothness, keyboard support, and unified lightbox fullscreen without extra npm packages."
                                </p>
                            </div>
                            <div class="flex items-center gap-3 pt-2 border-t border-border/60">
                                <vibe:avatar name="Rina Putri" size="sm" />
                                <div>
                                    <p class="text-sm font-semibold text-foreground">Rina Putri</p>
                                    <p class="text-xs text-muted-foreground">Design Systems Engineer</p>
                                </div>
                            </div>
                        </vibe:card>
                    </vibe:slider.item>

                    <vibe:slider.item label="Announcement" class="bg-primary text-primary-foreground p-6 justify-center">
                        <vibe:slider.caption
                            badge="Release"
                            badgeVariant="secondary"
                            title="Composable Slide Captions"
                            description="Drop arbitrary cards, announcements, CTAs, or custom layouts inside any slide."
                            align="center"
                            :scrim="false"
                            titleClass="text-primary-foreground"
                            descriptionClass="text-primary-foreground/85"
                        >
                            <x-slot:actions>
                                <vibe:button variant="secondary" size="sm" class="rounded-full">Explore Docs</vibe:button>
                            </x-slot:actions>
                        </vibe:slider.caption>
                    </vibe:slider.item>

                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80"
                        aspect="video"
                        badge="Hardware"
                        title="Overlay Text + CTA"
                        description="Overlay captions automatically apply a contrast scrim."
                        textPosition="overlay-center"
                        textAlign="center"
                    >
                        <x-slot:actions>
                            <vibe:button variant="primary" size="xs" class="rounded-full">Inspect</vibe:button>
                        </x-slot:actions>
                    </vibe:slider.item>
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 4. Full Button & Indicator Customization --}}
    <section id="kustomisasi-penuh" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.customization.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.customization.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.customization.preview_title')">
            <vibe:preview.code>
<vibe:slider :controls="false" keyboard fullscreen aspect="21/9" class="max-w-3xl mx-auto">
    <x-slot:header>
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <h3 class="text-base font-semibold text-foreground">Editorial Gallery</h3>
                <p class="text-xs text-muted-foreground">Custom header buttons + thumbnail indicators</p>
            </div>
            <div class="flex items-center gap-2">
                <vibe:slider.prev variant="outline" size="sm" class="rounded-full">Prev</vibe:slider.prev>
                <vibe:slider.next variant="primary" size="sm" class="rounded-full">Next</vibe:slider.next>
                <vibe:slider.fullscreen variant="ghost" size="icon-sm" class="rounded-full" />
            </div>
        </div>
    </x-slot:header>

    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80" title="Slide 1" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80" title="Slide 2" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=900&auto=format&fit=crop&q=80" title="Slide 3" />

    <x-slot:indicators>
        <vibe:slider.indicators type="thumbnails" class="justify-start" />
    </x-slot:indicators>
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6 space-y-8">
                <vibe:slider :controls="false" keyboard fullscreen aspect="21/9" class="max-w-3xl mx-auto">
                    <x-slot:header>
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                            <div>
                                <h3 class="text-base font-semibold text-foreground">Editorial Gallery</h3>
                                <p class="text-xs text-muted-foreground">Custom header buttons + thumbnail indicators</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <vibe:slider.prev variant="outline" size="sm" class="rounded-full">Prev</vibe:slider.prev>
                                <vibe:slider.next variant="primary" size="sm" class="rounded-full">Next</vibe:slider.next>
                                <vibe:slider.fullscreen variant="ghost" size="icon-sm" class="rounded-full" />
                            </div>
                        </div>
                    </x-slot:header>

                    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80" title="Slide 1" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80" title="Slide 2" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=900&auto=format&fit=crop&q=80" title="Slide 3" />

                    <x-slot:indicators>
                        <vibe:slider.indicators type="thumbnails" class="justify-start" />
                    </x-slot:indicators>
                </vibe:slider>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto">
                    <vibe:slider indicators="progress" controlsPosition="bottom-between" counter keyboard :items="[
                        ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=700&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 1'],
                        ['src' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=700&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 2'],
                        ['src' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=700&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 3'],
                    ]" aspect="video" />

                    <vibe:slider indicators="numbers" controlsPosition="outside" keyboard :items="[
                        ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=700&auto=format&fit=crop&q=80', 'title' => 'Numbered 1'],
                        ['src' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=700&auto=format&fit=crop&q=80', 'title' => 'Numbered 2'],
                        ['src' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=700&auto=format&fit=crop&q=80', 'title' => 'Numbered 3'],
                    ]" aspect="video" />
                </div>
            </div>
        </vibe:preview>
    </section>

    {{-- 5. Keyboard, Vertical, Loop & Autoplay --}}
    <section id="keyboard-dan-autoplay" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.keyboard_autoplay.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.keyboard_autoplay.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.keyboard_autoplay.preview_title')">
            <vibe:preview.code>
<vibe:slider
    orientation="vertical"
    :autoplay="4500"
    loop
    keyboard
    fullscreen
    indicators="bars"
    controlsPosition="top-right"
    class="max-w-xl mx-auto"
    trackClass="h-64"
>
    <vibe:slider.item label="Step 1" class="h-full bg-card border border-border p-6 justify-center">
        <vibe:slider.caption badge="01" title="Native Scroll Snap" description="Press ArrowUp / ArrowDown or Home / End when focused." :scrim="false" />
    </vibe:slider.item>
    <vibe:slider.item label="Step 2" class="h-full bg-card border border-border p-6 justify-center">
        <vibe:slider.caption badge="02" title="Accessible Autoplay" description="Pauses automatically on hover, focus, or reduced-motion." :scrim="false" />
    </vibe:slider.item>
    <vibe:slider.item label="Step 3" class="h-full bg-card border border-border p-6 justify-center">
        <vibe:slider.caption badge="03" title="Press F for Fullscreen" description="Opens the active slide inside <vibe:image.lightbox>." :scrim="false" />
    </vibe:slider.item>
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6 space-y-3">
                <p class="text-xs text-muted-foreground text-center">{{ __('docs/slider.keyboard_autoplay.keyboard_hint') }}</p>
                <vibe:slider
                    orientation="vertical"
                    :autoplay="4500"
                    loop
                    keyboard
                    fullscreen
                    indicators="bars"
                    controlsPosition="top-right"
                    class="max-w-xl mx-auto"
                    trackClass="h-64"
                >
                    <vibe:slider.item label="Step 1" class="h-full bg-card border border-border p-6 justify-center">
                        <vibe:slider.caption badge="01" title="Native Scroll Snap" description="Press ArrowUp / ArrowDown or Home / End when focused." :scrim="false" />
                    </vibe:slider.item>
                    <vibe:slider.item label="Step 2" class="h-full bg-card border border-border p-6 justify-center">
                        <vibe:slider.caption badge="02" title="Accessible Autoplay" description="Pauses automatically on hover, focus, or reduced-motion." :scrim="false" />
                    </vibe:slider.item>
                    <vibe:slider.item label="Step 3" class="h-full bg-card border border-border p-6 justify-center">
                        <vibe:slider.caption badge="03" title="Press F for Fullscreen" description="Opens the active slide inside vibe:image.lightbox." :scrim="false" />
                    </vibe:slider.item>
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 6. API Reference --}}
    <section id="referensi-api" class="space-y-6">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.props.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.props.desc') !!}</p>
        </div>

        <p class="text-sm font-semibold text-foreground">{!! __('docs/slider.props.slider_title') !!}</p>
        <x-docs.ui.props-table :items="[
            ['cols', 'int|string|array', '1', __('docs/slider.props_items.cols')],
            ['gap', 'string', '\'md\'', __('docs/slider.props_items.gap')],
            ['step', 'int|string', '1', __('docs/slider.props_items.step')],
            ['orientation', 'string', '\'horizontal\'', __('docs/slider.props_items.orientation')],
            ['align', 'string', '\'start\'', __('docs/slider.props_items.align')],
            ['snap', 'string', '\'mandatory\'', __('docs/slider.props_items.snap')],
            ['peek', 'bool|string', 'false', __('docs/slider.props_items.peek')],
            ['effect', 'string', '\'slide\'', __('docs/slider.props_items.effect')],
            ['loop', 'bool', 'false', __('docs/slider.props_items.loop')],
            ['autoplay', 'bool|int', 'false', __('docs/slider.props_items.autoplay')],
            ['keyboard', 'bool', 'false', __('docs/slider.props_items.keyboard')],
            ['fullscreen', 'bool', 'false', __('docs/slider.props_items.fullscreen')],
            ['controls', 'bool|string', 'true', __('docs/slider.props_items.controls')],
            ['controlsPosition', 'string', '\'inside\'', __('docs/slider.props_items.controlsPosition')],
            ['indicators', 'string|bool', '\'dots\'', __('docs/slider.props_items.indicators')],
            ['indicatorsPosition', 'string', '\'bottom\'', __('docs/slider.props_items.indicatorsPosition')],
            ['items', 'array|null', 'null', __('docs/slider.props_items.items')],
        ]" />

        <p class="text-sm font-semibold text-foreground pt-2">{!! __('docs/slider.props.item_title') !!}</p>
        <x-docs.ui.props-table :items="[
            ['src', 'string|null', 'null', __('docs/slider.props_items.item_src')],
            ['textPosition', 'string', '\'overlay-bottom\'', __('docs/slider.props_items.item_textPosition')],
            ['zoom', 'bool|null', 'null', __('docs/slider.props_items.item_zoom')],
        ]" />

        <p class="text-sm font-semibold text-foreground pt-2">{{ __('docs/slider.props.sub_title') }}</p>
        <x-docs.ui.props-table mode="slots" :headers="[__('docs/common.table.prop'), __('docs/common.table.description')]" :items="[
            ['<' . 'vibe:slider.item>', __('docs/slider.subcomponents_items.item')],
            ['<' . 'vibe:slider.caption>', __('docs/slider.subcomponents_items.caption')],
            ['<' . 'vibe:slider.prev>', __('docs/slider.subcomponents_items.prev')],
            ['<' . 'vibe:slider.next>', __('docs/slider.subcomponents_items.next')],
            ['<' . 'vibe:slider.indicators>', __('docs/slider.subcomponents_items.indicators')],
            ['<' . 'vibe:slider.fullscreen>', __('docs/slider.subcomponents_items.fullscreen')],
        ]" />

        <p class="text-sm font-semibold text-foreground pt-2">{{ __('docs/slider.props.slots_title') }}</p>
        <x-docs.ui.props-table mode="slots" :items="[
            ['default ($slot)', __('docs/slider.slots_items.default')],
            ['header', __('docs/slider.slots_items.header')],
            ['prev / next', __('docs/slider.slots_items.prev_next')],
            ['controls', __('docs/slider.slots_items.controls')],
            ['indicators', __('docs/slider.slots_items.indicators')],
            ['footer', __('docs/slider.slots_items.footer')],
        ]" />

        <p class="text-sm font-semibold text-foreground pt-2">{{ __('docs/slider.props.events_title') }}</p>
        <x-docs.ui.props-table mode="events" :items="[
            ['slider-change', '{ id, index, total }', __('docs/slider.events_items.slider_change')],
        ]" />
    </section>
</x-docs.ui.page>
