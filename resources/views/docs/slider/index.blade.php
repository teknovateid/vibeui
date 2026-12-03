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
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">effect</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">duration</vibe:badge>
            <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">video</vibe:badge>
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
        description="Hover and click the image (or press F) to inspect in <vibe:image.lightbox>."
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
                        description="Hover and click the image (or press F) to inspect in vibe:image.lightbox."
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
    zoom
>
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        badge="Featured"
        title="Modern Living Room"
        subtitle="Interior"
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        title="Nordic Lounge"
        subtitle="Studio"
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        title="Bright Kitchen"
        subtitle="Home"
    />
    <vibe:slider.item
        src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80"
        aspect="4/3"
        title="Minimalist Loft"
        subtitle="Workspace"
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
                    zoom
                >
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        badge="Featured"
                        title="Modern Living Room"
                        subtitle="Interior"
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        title="Nordic Lounge"
                        subtitle="Studio"
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        title="Bright Kitchen"
                        subtitle="Home"
                    />
                    <vibe:slider.item
                        src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80"
                        aspect="4/3"
                        title="Minimalist Loft"
                        subtitle="Workspace"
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
        description="Transparent overlay text without background by default (pass scrim for gradient)."
        textPosition="overlay-center"
        textAlign="center"
        :fullscreen="false"
    >
        <x-slot:actions>
            <vibe:button variant="primary" size="xs" class="rounded-full" @click="openFullscreen(2)">Inspect</vibe:button>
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
                        description="Transparent overlay text without background by default (pass scrim for gradient)."
                        textPosition="overlay-center"
                        textAlign="center"
                        :fullscreen="false"
                    >
                        <x-slot:actions>
                            <vibe:button variant="primary" size="xs" class="rounded-full" @click="openFullscreen(2)">Inspect</vibe:button>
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
<vibe:slider :controls="false" keyboard fullscreen fullscreenPosition="custom" aspect="16/9" class="max-w-3xl mx-auto">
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
    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80" title="Slide 3" />

    <x-slot:indicators>
        <vibe:slider.indicators type="thumbnails" class="justify-start" />
    </x-slot:indicators>
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider :controls="false" keyboard fullscreen fullscreenPosition="custom" aspect="16/9" class="max-w-3xl mx-auto">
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
                    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80" title="Slide 3" />

                    <x-slot:indicators>
                        <vibe:slider.indicators type="thumbnails" class="justify-start" />
                    </x-slot:indicators>
                </vibe:slider>
            </div>
        </vibe:preview>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.customization.preview_progress')">
            <vibe:preview.code>
<vibe:slider indicators="progress" :controls="true" controlsPosition="bottom-between" counter keyboard :items="[
    ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 1'],
    ['src' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 2'],
    ['src' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 3'],
]" aspect="video" class="max-w-2xl mx-auto" />
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider indicators="progress" :controls="true" controlsPosition="bottom-between" counter keyboard :items="[
                    ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 1'],
                    ['src' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 2'],
                    ['src' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80', 'title' => 'Progress Bar 3'],
                ]" aspect="video" class="max-w-2xl mx-auto" />
            </div>
        </vibe:preview>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.customization.preview_numbers')">
            <vibe:preview.code>
<vibe:slider indicators="numbers" :controls="true" controlsPosition="outside" keyboard :items="[
    ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&auto=format&fit=crop&q=80', 'title' => 'Numbered 1'],
    ['src' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800&auto=format&fit=crop&q=80', 'title' => 'Numbered 2'],
    ['src' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800&auto=format&fit=crop&q=80', 'title' => 'Numbered 3'],
]" aspect="video" class="max-w-2xl mx-auto" />
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider indicators="numbers" :controls="true" controlsPosition="outside" keyboard :items="[
                    ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&auto=format&fit=crop&q=80', 'title' => 'Numbered 1'],
                    ['src' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800&auto=format&fit=crop&q=80', 'title' => 'Numbered 2'],
                    ['src' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800&auto=format&fit=crop&q=80', 'title' => 'Numbered 3'],
                ]" aspect="video" class="max-w-2xl mx-auto" />
            </div>
        </vibe:preview>
    </section>

    {{-- 4B. Indicator Positions (Top, Left Side, Right Side) --}}
    <section id="posisi-indikator" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.indicator_positions.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.indicator_positions.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.indicator_positions.preview_top')">
            <vibe:preview.code>
<vibe:slider indicators="dots" indicatorsPosition="top" keyboard aspect="video" :items="[
    ['src' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80', 'title' => 'Top Indicators — Slide 1'],
    ['src' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80', 'title' => 'Top Indicators — Slide 2'],
    ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80', 'title' => 'Top Indicators — Slide 3'],
]" class="max-w-2xl mx-auto" />
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider indicators="dots" indicatorsPosition="top" keyboard aspect="video" :items="[
                    ['src' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80', 'title' => 'Top Indicators — Slide 1'],
                    ['src' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80', 'title' => 'Top Indicators — Slide 2'],
                    ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80', 'title' => 'Top Indicators — Slide 3'],
                ]" class="max-w-2xl mx-auto" />
            </div>
        </vibe:preview>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.indicator_positions.preview_left')">
            <vibe:preview.code>
<vibe:slider indicators="pills" indicatorsPosition="left" keyboard aspect="video" :items="[
    ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&auto=format&fit=crop&q=80', 'title' => 'Left Indicators — Slide 1'],
    ['src' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900&auto=format&fit=crop&q=80', 'title' => 'Left Indicators — Slide 2'],
    ['src' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=900&auto=format&fit=crop&q=80', 'title' => 'Left Indicators — Slide 3'],
]" class="max-w-2xl mx-auto" />
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider indicators="pills" indicatorsPosition="left" keyboard aspect="video" :items="[
                    ['src' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&auto=format&fit=crop&q=80', 'title' => 'Left Indicators — Slide 1'],
                    ['src' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900&auto=format&fit=crop&q=80', 'title' => 'Left Indicators — Slide 2'],
                    ['src' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=900&auto=format&fit=crop&q=80', 'title' => 'Left Indicators — Slide 3'],
                ]" class="max-w-2xl mx-auto" />
            </div>
        </vibe:preview>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.indicator_positions.preview_right')">
            <vibe:preview.code>
<vibe:slider indicators="bars" indicatorsPosition="right" keyboard aspect="video" :items="[
    ['src' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=900&auto=format&fit=crop&q=80', 'title' => 'Right Indicators — Slide 1'],
    ['src' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?w=900&auto=format&fit=crop&q=80', 'title' => 'Right Indicators — Slide 2'],
    ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80', 'title' => 'Right Indicators — Slide 3'],
]" class="max-w-2xl mx-auto" />
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider indicators="bars" indicatorsPosition="right" keyboard aspect="video" :items="[
                    ['src' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=900&auto=format&fit=crop&q=80', 'title' => 'Right Indicators — Slide 1'],
                    ['src' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?w=900&auto=format&fit=crop&q=80', 'title' => 'Right Indicators — Slide 2'],
                    ['src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80', 'title' => 'Right Indicators — Slide 3'],
                ]" class="max-w-2xl mx-auto" />
            </div>
        </vibe:preview>
    </section>

    {{-- 5. Animation Variants Showcase (Separated Previews) --}}
    <section id="varian-animasi" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.animations.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.animations.desc') !!}</p>
        </div>

        {{-- 5A. Stacked Transitions --}}
        <vibe:preview vibe:toc:ignore :title="__('docs/slider.animations.preview_stacked')">
            <vibe:preview.code>
{{-- Stacked single-column transitions: slide | fade | zoom-fade | slide-up | ken-burns --}}
<vibe:slider effect="zoom-fade" loop keyboard aspect="video" class="max-w-2xl mx-auto">
    <x-slot:header>
        <div class="flex flex-wrap items-center gap-1.5 mb-3">
            <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setEffect('slide')">Slide</vibe:button>
            <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setEffect('fade')">Fade</vibe:button>
            <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setEffect('zoom-fade')">Zoom Fade</vibe:button>
            <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setEffect('slide-up')">Slide Up</vibe:button>
            <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setEffect('ken-burns')">Ken Burns</vibe:button>
        </div>
    </x-slot:header>

    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80" title="Zoom Fade & Ken Burns" description="Switch effects live with compositor-only transform & opacity transitions." />
    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80" title="Reduced Motion Safe" description="Transitions automatically simplify when prefers-reduced-motion is reduced." />
    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80" title="Smooth Focus" description="Full keyboard & swipe gesture support inside stacked tracks." />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider effect="zoom-fade" loop keyboard aspect="video" class="max-w-2xl mx-auto">
                    <x-slot:header>
                        <div class="flex flex-wrap items-center gap-1.5 mb-3">
                            @foreach (['slide' => 'Slide', 'fade' => 'Fade', 'zoom-fade' => 'Zoom Fade', 'slide-up' => 'Slide Up', 'ken-burns' => 'Ken Burns'] as $fxKey => $fxLabel)
                                <vibe:button
                                    type="button"
                                    size="xs"
                                    variant="outline"
                                    class="rounded-full"
                                    @click="setEffect('{{ $fxKey }}')"
                                    x-bind:class="effect === '{{ $fxKey }}' ? 'border-primary bg-primary text-primary-foreground' : ''"
                                >{{ $fxLabel }}</vibe:button>
                            @endforeach
                        </div>
                    </x-slot:header>

                    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80" title="Zoom Fade & Ken Burns" description="Switch effects live with compositor-only transform & opacity transitions." />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80" title="Reduced Motion Safe" description="Transitions automatically simplify when prefers-reduced-motion is reduced." />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80" title="Smooth Focus" description="Full keyboard & swipe gesture support inside stacked tracks." />
                </vibe:slider>
            </div>
        </vibe:preview>

        {{-- 5B. Coverflow Scroll-Driven Effect --}}
        <vibe:preview vibe:toc:ignore :title="__('docs/slider.animations.preview_coverflow')">
            <vibe:preview.code>
<vibe:slider effect="coverflow" cols="1 sm:3" gap="md" align="center" keyboard zoom>
    <vibe:slider.item src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 1" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 2" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 3" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 4" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 5" />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider effect="coverflow" cols="1 sm:3" gap="md" align="center" keyboard zoom>
                    <vibe:slider.item src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 1" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 2" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 3" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 4" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Coverflow 5" />
                </vibe:slider>
            </div>
        </vibe:preview>

        {{-- 5C. Scale Scroll-Driven Effect --}}
        <vibe:preview vibe:toc:ignore :title="__('docs/slider.animations.preview_scale')">
            <vibe:preview.code>
<vibe:slider effect="scale" cols="1 sm:3" gap="md" align="center" keyboard zoom>
    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 1" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 2" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 3" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 4" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 5" />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider effect="scale" cols="1 sm:3" gap="md" align="center" keyboard zoom>
                    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 1" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 2" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 3" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 4" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Scale 5" />
                </vibe:slider>
            </div>
        </vibe:preview>

        {{-- 5D. Lift Scroll-Driven Effect --}}
        <vibe:preview vibe:toc:ignore :title="__('docs/slider.animations.preview_lift')">
            <vibe:preview.code>
<vibe:slider effect="lift" cols="1 sm:3" gap="md" align="center" keyboard zoom>
    <vibe:slider.item src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 1" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 2" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 3" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 4" />
    <vibe:slider.item src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 5" />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider effect="lift" cols="1 sm:3" gap="md" align="center" keyboard zoom>
                    <vibe:slider.item src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 1" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 2" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 3" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 4" />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=600&auto=format&fit=crop&q=80" aspect="4/3" title="Lift 5" />
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 6. Video & Mixed Media Slider --}}
    <section id="slider-video" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.video.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.video.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.video.preview_title')">
            <vibe:preview.code>
<vibe:slider fullscreen keyboard aspect="video" indicators="thumbnails" class="max-w-2xl mx-auto">
    <vibe:slider.item
        video="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
        poster="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
        title="Flower Timelapse (MP4)"
        description="Autoplays muted and looped with overlay text and hidden player controls."
        :priority="true"
    />
    <vibe:slider.item
        video="https://media.w3.org/2010/05/bunny/trailer.mp4"
        poster="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80"
        title="Big Buck Bunny Trailer"
        description="Transparent overlay caption directly over video without background card box."
    />
    <vibe:slider.item
        label="Custom Media Slot"
        title="Custom Media Slot Video"
        description="Drop a muted, looping autoplay HTML5 video with clean overlay caption."
        thumb="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80"
    >
        <x-slot:media>
            <video
                autoplay
                muted
                loop
                playsinline
                aria-hidden="true"
                loading="lazy"
                preload="metadata"
                width="1280"
                height="720"
                poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80"
                class="block w-full h-full object-cover"
            >
                <source src="https://media.w3.org/2010/05/sintel/trailer.mp4" type="video/mp4" />
            </video>
        </x-slot:media>
    </vibe:slider.item>
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider fullscreen keyboard aspect="video" indicators="thumbnails" class="max-w-2xl mx-auto">
                    <vibe:slider.item
                        video="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                        poster="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80"
                        title="Flower Timelapse (MP4)"
                        description="Autoplays muted and looped with overlay text and hidden player controls."
                        :priority="true"
                    />
                    <vibe:slider.item
                        video="https://media.w3.org/2010/05/bunny/trailer.mp4"
                        poster="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80"
                        title="Big Buck Bunny Trailer"
                        description="Transparent overlay caption directly over video without background card box."
                    />
                    <vibe:slider.item
                        label="Custom Media Slot"
                        title="Custom Media Slot Video"
                        description="Drop a muted, looping autoplay HTML5 video with clean overlay caption."
                        thumb="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80"
                    >
                        <x-slot:media>
                            <video
                                autoplay
                                muted
                                loop
                                playsinline
                                aria-hidden="true"
                                loading="lazy"
                                preload="metadata"
                                width="1280"
                                height="720"
                                poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80"
                                class="block w-full h-full object-cover"
                            >
                                <source src="https://media.w3.org/2010/05/sintel/trailer.mp4" type="video/mp4" />
                            </video>
                        </x-slot:media>
                    </vibe:slider.item>
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 7. Autoslide & Duration Control --}}
    <section id="autoslide-dan-durasi" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.autoslide.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.autoslide.desc') !!}</p>
        </div>

        {{-- 7A. Autoslide & Interval Duration --}}
        <vibe:preview vibe:toc:ignore :title="__('docs/slider.autoslide.preview_interval')">
            <vibe:preview.code>
{{-- Pass boolean true (4000ms default) or exact milliseconds e.g. :autoplay="3000" --}}
<vibe:slider
    :autoplay="3000"
    loop
    keyboard
    :pauseOnHover="true"
    :pauseOnFocus="true"
    playButton="auto"
    aspect="video"
    class="max-w-2xl mx-auto"
>
    <x-slot:header>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setAutoplay(1500)">1500ms</vibe:button>
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setAutoplay(3000)">3000ms</vibe:button>
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setAutoplay(6000)">6000ms</vibe:button>
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setAutoplay(0)">Off</vibe:button>
            </div>
            <span class="text-xs font-mono text-muted-foreground" x-text="autoplayInterval > 0 ? (autoplayInterval + 'ms · ' + (isPlaying ? 'Playing' : 'Paused')) : 'Off'"></span>
        </div>
    </x-slot:header>

    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80" title="Custom Interval (ms)" description="Set :autoplay=&quot;3000&quot; for 3s per slide, or :autoplay=&quot;true&quot; for 4s default." />
    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80" title="Hover &amp; Focus Pause" description="Autoplay automatically pauses while hovering or focusing interactive controls." />
    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80" title="Play / Pause Control" description="Built-in Play/Pause button renders automatically and works with Spacebar." />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider
                    :autoplay="3000"
                    loop
                    keyboard
                    :pauseOnHover="true"
                    :pauseOnFocus="true"
                    playButton="auto"
                    aspect="video"
                    class="max-w-2xl mx-auto"
                >
                    <x-slot:header>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach ([1500 => '1500ms', 3000 => '3000ms', 6000 => '6000ms', 0 => 'Off'] as $ms => $msLabel)
                                    <vibe:button
                                        type="button"
                                        size="xs"
                                        variant="outline"
                                        class="rounded-full"
                                        @click="setAutoplay({{ $ms }})"
                                        x-bind:class="autoplayInterval === {{ $ms }} ? 'border-primary bg-primary text-primary-foreground' : ''"
                                    >{{ $msLabel }}</vibe:button>
                                @endforeach
                            </div>
                            <span
                                class="text-xs font-mono text-muted-foreground"
                                x-text="autoplayInterval > 0 ? (autoplayInterval + 'ms · ' + (isPlaying ? '{{ __('docs/slider.autoslide.status_active') }}' : '{{ __('docs/slider.autoslide.status_paused') }}')) : '{{ __('docs/slider.autoslide.status_off') }}'"
                            >3000ms</span>
                        </div>
                    </x-slot:header>

                    <vibe:slider.item src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80" title="Custom Interval (ms)" description="Set :autoplay='3000' for 3s per slide, or :autoplay='true' for 4s default." />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=900&auto=format&fit=crop&q=80" title="Hover & Focus Pause" description="Autoplay automatically pauses while hovering or focusing interactive controls." />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=900&auto=format&fit=crop&q=80" title="Play / Pause Control" description="Built-in Play/Pause button renders automatically and works with Spacebar." />
                </vibe:slider>
            </div>
        </vibe:preview>

        {{-- 7B. Transition Animation Duration --}}
        <vibe:preview vibe:toc:ignore :title="__('docs/slider.autoslide.preview_transition')">
            <vibe:preview.code>
{{-- Configure transition speed via duration (ms or CSS time e.g. '700', '0.7s') --}}
<vibe:slider effect="zoom-fade" :duration="700" :autoplay="3500" loop keyboard aspect="video" class="max-w-2xl mx-auto">
    <x-slot:header>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setDuration(150)">150ms</vibe:button>
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setDuration(700)">700ms</vibe:button>
                <vibe:button type="button" size="xs" variant="outline" class="rounded-full" @click="setDuration('1.2s')">1.2s</vibe:button>
            </div>
            <span class="text-xs font-mono text-muted-foreground" x-text="'duration: ' + (duration || 'default')"></span>
        </div>
    </x-slot:header>

    <vibe:slider.item src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=900&auto=format&fit=crop&q=80" title="Snappy vs Cinematic Transitions" description="Bind :duration in milliseconds or seconds independently of autoslide interval." />
    <vibe:slider.item src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&auto=format&fit=crop&q=80" title="Ken Burns Pacing" description="Works with fade, zoom-fade, slide-up, and Ken Burns zoom duration." />
    <vibe:slider.item src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900&auto=format&fit=crop&q=80" title="Reduced Motion Respected" description="Transitions automatically simplify when prefers-reduced-motion is enabled." />
</vibe:slider>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6">
                <vibe:slider effect="zoom-fade" :duration="700" :autoplay="3500" loop keyboard aspect="video" class="max-w-2xl mx-auto">
                    <x-slot:header>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach (['150ms' => '150ms', '700ms' => '700ms', '1.2s' => '1.2s'] as $durVal => $durLabel)
                                    <vibe:button
                                        type="button"
                                        size="xs"
                                        variant="outline"
                                        class="rounded-full"
                                        @click="setDuration('{{ $durVal }}')"
                                        x-bind:class="duration === '{{ $durVal }}' ? 'border-primary bg-primary text-primary-foreground' : ''"
                                    >{{ $durLabel }}</vibe:button>
                                @endforeach
                            </div>
                            <span class="text-xs font-mono text-muted-foreground" x-text="'duration: ' + (duration || 'default')">700ms</span>
                        </div>
                    </x-slot:header>

                    <vibe:slider.item src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=900&auto=format&fit=crop&q=80" title="Snappy vs Cinematic Transitions" description="Bind :duration in milliseconds or seconds independently of autoslide interval." />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900&auto=format&fit=crop&q=80" title="Ken Burns Pacing" description="Works with fade, zoom-fade, slide-up, and Ken Burns zoom duration." />
                    <vibe:slider.item src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900&auto=format&fit=crop&q=80" title="Reduced Motion Respected" description="Transitions automatically simplify when prefers-reduced-motion is enabled." />
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 8. Keyboard Navigation & Vertical Orientation --}}
    <section id="keyboard-dan-vertikal" class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-foreground">{{ __('docs/slider.keyboard_autoplay.title') }}</h2>
            <p class="text-sm text-muted-foreground">{!! __('docs/slider.keyboard_autoplay.desc') !!}</p>
        </div>

        <vibe:preview vibe:toc:ignore :title="__('docs/slider.keyboard_autoplay.preview_title')">
            <vibe:preview.code>
<vibe:slider
    orientation="vertical"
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
        <vibe:slider.caption badge="02" title="CSS Order Loop" description="Continuous wrapping without cloning DOM slides." :scrim="false" />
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
                        <vibe:slider.caption badge="02" title="CSS Order Loop" description="Continuous wrapping without cloning DOM slides." :scrim="false" />
                    </vibe:slider.item>
                    <vibe:slider.item label="Step 3" class="h-full bg-card border border-border p-6 justify-center">
                        <vibe:slider.caption badge="03" title="Press F for Fullscreen" description="Opens the active slide inside vibe:image.lightbox." :scrim="false" />
                    </vibe:slider.item>
                </vibe:slider>
            </div>
        </vibe:preview>
    </section>

    {{-- 9. API Reference --}}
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
            ['duration', 'int|string|null', 'null', __('docs/slider.props_items.duration')],
            ['loop', 'bool', 'false', __('docs/slider.props_items.loop')],
            ['autoplay', 'bool|int', 'false', __('docs/slider.props_items.autoplay')],
            ['pauseOnHover / pauseOnFocus', 'bool', 'true / true', __('docs/slider.props_items.pause_behavior')],
            ['playButton', 'string|bool', '\'auto\'', __('docs/slider.props_items.play_button')],
            ['keyboard', 'bool', 'false', __('docs/slider.props_items.keyboard')],
            ['fullscreen', 'bool', 'false', __('docs/slider.props_items.fullscreen')],
            ['fullscreenPosition', 'string', '\'media\'', __('docs/slider.props_items.fullscreenPosition')],
            ['controls', 'bool|string', '\'hover\'', __('docs/slider.props_items.controls')],
            ['controlsPosition', 'string', '\'inside\'', __('docs/slider.props_items.controlsPosition')],
            ['indicators', 'string|bool', '\'dots\'', __('docs/slider.props_items.indicators')],
            ['indicatorsPosition', 'string', '\'bottom\'', __('docs/slider.props_items.indicatorsPosition')],
            ['items', 'array|null', 'null', __('docs/slider.props_items.items')],
        ]" />

        <p class="text-sm font-semibold text-foreground pt-2">{!! __('docs/slider.props.item_title') !!}</p>
        <x-docs.ui.props-table :items="[
            ['src', 'string|null', 'null', __('docs/slider.props_items.item_src')],
            ['video', 'string|null', 'null', __('docs/slider.props_items.item_video')],
            ['poster', 'string|null', 'null', __('docs/slider.props_items.item_poster')],
            ['autoplayVideo / videoControls / muted / loopVideo', 'bool', 'true / false / true / true', __('docs/slider.props_items.item_video_controls')],
            ['textPosition', 'string', '\'overlay-bottom\'', __('docs/slider.props_items.item_textPosition')],
            ['scrim', 'bool', 'false', __('docs/slider.props_items.item_scrim')],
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
