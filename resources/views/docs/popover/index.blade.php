<x-docs.ui.page
    :title="__('docs/popover.title')"
    :description="__('docs/popover.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/popover.title'), 'url' => route('docs.popover.index')],
    ]"
    currentRoute="docs.popover.index"
>
    <x-docs.ui.hero
        :badge="__('docs/popover.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:popover"
        :group="__('docs/popover.group')"
        :title="__('docs/popover.title')"
        :description="__('docs/popover.description')"
        currentRoute="docs.popover.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/popover.hero_preview.title')" minHeight="280px">
        <vibe:preview.code>
<\vibe:popover id="filter-popover" width="w-80">
    <x-slot:trigger>
        <\vibe:button variant="secondary">
            {{ __('docs/popover.hero_preview.trigger') }}
        </\vibe:button>
    </x-slot:trigger>

    <\vibe:popover.header class="flex-row items-start justify-between gap-3">
        <div class="min-w-0 flex-1 space-y-0.5">
            <h3 vibe:toc:ignore class="text-sm font-semibold leading-snug text-popover-foreground truncate">
                {{ __('docs/popover.hero_preview.panel_title') }}
            </h3>
            <p class="text-xs leading-relaxed text-muted-foreground">
                {{ __('docs/popover.hero_preview.panel_desc') }}
            </p>
        </div>
        <\vibe:popover.close />
    </\vibe:popover.header>

    <\vibe:popover.content class="space-y-4">
        <\vibe:select
            label="{{ __('docs/popover.hero_preview.env_label') }}"
            :options="['production' => '{{ __('docs/popover.hero_preview.env_prod') }}', 'staging' => '{{ __('docs/popover.hero_preview.env_staging') }}', 'preview' => '{{ __('docs/popover.hero_preview.env_preview') }}']"
            value="production"
        />
        <\vibe:switch label="{{ __('docs/popover.hero_preview.failed_only') }}" />
    </\vibe:popover.content>

    <\vibe:popover.footer>
        <\vibe:button variant="secondary" vibe:popover-close>{{ __('docs/popover.hero_preview.reset') }}</\vibe:button>
        <\vibe:button vibe:popover-close>{{ __('docs/popover.hero_preview.apply') }}</\vibe:button>
    </\vibe:popover.footer>
</\vibe:popover>
        </vibe:preview.code>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <vibe:popover id="filter-popover" width="w-80">
                <x-slot:trigger>
                    <vibe:button variant="secondary">
                        <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                        </svg>
                        <span>{{ __('docs/popover.hero_preview.trigger') }}</span>
                    </vibe:button>
                </x-slot:trigger>

                <vibe:popover.header class="flex-row items-start justify-between gap-3">
                    <div class="min-w-0 flex-1 space-y-0.5">
                        <h3 vibe:toc:ignore class="text-sm font-semibold leading-snug text-popover-foreground truncate">
                            {{ __('docs/popover.hero_preview.panel_title') }}
                        </h3>
                        <p class="text-xs leading-relaxed text-muted-foreground">
                            {{ __('docs/popover.hero_preview.panel_desc') }}
                        </p>
                    </div>
                    <vibe:popover.close />
                </vibe:popover.header>

                <vibe:popover.content class="space-y-4">
                    <vibe:select
                        :label="__('docs/popover.hero_preview.env_label')"
                        :options="[
                            'production' => __('docs/popover.hero_preview.env_prod'),
                            'staging' => __('docs/popover.hero_preview.env_staging'),
                            'preview' => __('docs/popover.hero_preview.env_preview'),
                        ]"
                        value="production"
                    />
                    <vibe:switch :label="__('docs/popover.hero_preview.failed_only')" />
                </vibe:popover.content>

                <vibe:popover.footer>
                    <vibe:button variant="secondary" vibe:popover-close>{{ __('docs/popover.hero_preview.reset') }}</vibe:button>
                    <vibe:button vibe:popover-close>{{ __('docs/popover.hero_preview.apply') }}</vibe:button>
                </vibe:popover.footer>
            </vibe:popover>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/popover.installation.title')"
        :description="__('docs/popover.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/popover.installation.cli_title')"
            code="php artisan vibe:component popover"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/popover.usage.title')"
        :description="__('docs/popover.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/popover.usage.blade_title')">
<\vibe:popover title="{{ __('docs/popover.usage.panel_title') }}">
    <x-slot:trigger>
        <\vibe:button variant="secondary">{{ __('docs/popover.usage.trigger') }}</\vibe:button>
    </x-slot:trigger>

    <p class="text-sm text-muted-foreground">
        {{ __('docs/popover.usage.body') }}
    </p>
</\vibe:popover>
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- Placements & Arrow --}}
    <x-docs.ui.section
        id="placements"
        :title="__('docs/popover.placements.title')"
        :description="__('docs/popover.placements.desc')"
        divider
    >
        <vibe:preview :title="__('docs/popover.placements.preview_title')" minHeight="220px">
            <vibe:preview.code>
<div class="flex flex-wrap items-center justify-center gap-3">
    <\vibe:popover position="top" arrow title="{{ __('docs/popover.placements.top_title') }}">
        <x-slot:trigger><\vibe:button variant="secondary">{{ __('docs/popover.placements.top_btn') }}</\vibe:button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.top_body') }}</p>
    </\vibe:popover>

    <\vibe:popover position="bottom" arrow title="{{ __('docs/popover.placements.bottom_title') }}">
        <x-slot:trigger><\vibe:button variant="secondary">{{ __('docs/popover.placements.bottom_btn') }}</\vibe:button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.bottom_body') }}</p>
    </\vibe:popover>

    <\vibe:popover position="left" arrow title="{{ __('docs/popover.placements.left_title') }}">
        <x-slot:trigger><\vibe:button variant="secondary">{{ __('docs/popover.placements.left_btn') }}</\vibe:button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.left_body') }}</p>
    </\vibe:popover>

    <\vibe:popover position="right" arrow title="{{ __('docs/popover.placements.right_title') }}">
        <x-slot:trigger><\vibe:button variant="secondary">{{ __('docs/popover.placements.right_btn') }}</\vibe:button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.right_body') }}</p>
    </\vibe:popover>

    <\vibe:popover position="bottom-start" title="{{ __('docs/popover.placements.start_title') }}">
        <x-slot:trigger><\vibe:button variant="secondary">{{ __('docs/popover.placements.start_btn') }}</\vibe:button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.start_body') }}</p>
    </\vibe:popover>

    <\vibe:popover position="bottom-end" title="{{ __('docs/popover.placements.end_title') }}">
        <x-slot:trigger><\vibe:button variant="secondary">{{ __('docs/popover.placements.end_btn') }}</\vibe:button></x-slot:trigger>
        <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.end_body') }}</p>
    </\vibe:popover>
</div>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:popover position="top" arrow :title="__('docs/popover.placements.top_title')">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/popover.placements.top_btn') }}</vibe:button>
                    </x-slot:trigger>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.top_body') }}</p>
                </vibe:popover>

                <vibe:popover position="bottom" arrow :title="__('docs/popover.placements.bottom_title')">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/popover.placements.bottom_btn') }}</vibe:button>
                    </x-slot:trigger>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.bottom_body') }}</p>
                </vibe:popover>

                <vibe:popover position="left" arrow :title="__('docs/popover.placements.left_title')">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/popover.placements.left_btn') }}</vibe:button>
                    </x-slot:trigger>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.left_body') }}</p>
                </vibe:popover>

                <vibe:popover position="right" arrow :title="__('docs/popover.placements.right_title')">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/popover.placements.right_btn') }}</vibe:button>
                    </x-slot:trigger>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.right_body') }}</p>
                </vibe:popover>

                <vibe:popover position="bottom-start" :title="__('docs/popover.placements.start_title')">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/popover.placements.start_btn') }}</vibe:button>
                    </x-slot:trigger>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.start_body') }}</p>
                </vibe:popover>

                <vibe:popover position="bottom-end" :title="__('docs/popover.placements.end_title')">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">{{ __('docs/popover.placements.end_btn') }}</vibe:button>
                    </x-slot:trigger>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.placements.end_body') }}</p>
                </vibe:popover>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Hover Trigger & Bare Mode --}}
    <x-docs.ui.section
        id="hover-bare"
        :title="__('docs/popover.hover_bare.title')"
        :description="__('docs/popover.hover_bare.desc')"
        divider
    >
        <vibe:preview :title="__('docs/popover.hover_bare.preview_title')" minHeight="220px">
            <vibe:preview.code>
<\vibe:popover hover position="bottom-start" width="w-72" bare>
    <x-slot:trigger>
        <\vibe:button variant="ghost">{{ __('docs/popover.hover_bare.trigger') }}</\vibe:button>
    </x-slot:trigger>

    <div class="p-4">
        <div class="flex items-center gap-3">
            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-foreground">
                {{ __('docs/popover.hover_bare.initials') }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-foreground">{{ __('docs/popover.hover_bare.name') }}</p>
                <p class="truncate text-xs text-muted-foreground">{{ __('docs/popover.hover_bare.role') }}</p>
            </div>
        </div>
        <p class="mt-3 text-xs leading-relaxed text-muted-foreground">
            {{ __('docs/popover.hover_bare.bio') }}
        </p>
    </div>
</\vibe:popover>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:popover hover position="bottom-start" width="w-72" bare>
                    <x-slot:trigger>
                        <vibe:button variant="ghost">{{ __('docs/popover.hover_bare.trigger') }}</vibe:button>
                    </x-slot:trigger>

                    <div class="p-4">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-foreground">
                                {{ __('docs/popover.hover_bare.initials') }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-foreground">{{ __('docs/popover.hover_bare.name') }}</p>
                                <p class="truncate text-xs text-muted-foreground">{{ __('docs/popover.hover_bare.role') }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-muted-foreground">
                            {{ __('docs/popover.hover_bare.bio') }}
                        </p>
                    </div>
                </vibe:popover>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Mega Menu --}}
    <x-docs.ui.section
        id="mega-menu"
        :title="__('docs/popover.mega_menu.title')"
        :description="__('docs/popover.mega_menu.desc')"
        divider
    >
        <vibe:preview :title="__('docs/popover.mega_menu.preview_title')" minHeight="340px">
            <vibe:preview.code>
<\vibe:popover id="mega-menu-popover" position="bottom-start" offset="10" width="w-[680px]">
    <x-slot:trigger>
        <\vibe:button variant="secondary">
            <span>{{ __('docs/popover.mega_menu.trigger') }}</span>
            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m6 9 6 6 6-6" />
            </svg>
        </\vibe:button>
    </x-slot:trigger>

    <\vibe:popover.content class="p-0">
        <div class="grid grid-cols-1 sm:grid-cols-12">
            <div class="p-4 sm:col-span-8">
                <p class="mb-2.5 px-2 text-xs font-medium text-muted-foreground">
                    {{ __('docs/popover.mega_menu.group_label') }}
                </p>
                <div class="grid grid-cols-1 gap-1 sm:grid-cols-2">
                    <a href="/deployments" vibe:popover-close class="group flex items-start gap-3 rounded-lg p-2.5 transition-colors hover:bg-muted/70">
                        <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border/70 bg-muted/40 text-foreground">
                            <!-- Icon -->
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-foreground">{{ __('docs/popover.mega_menu.items.deployments.title') }}</span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.items.deployments.desc') }}</span>
                        </span>
                    </a>
                    <!-- ...3 more links -->
                </div>
            </div>

            <div class="flex flex-col justify-between border-t border-border/60 bg-muted/30 p-4 sm:col-span-4 sm:border-t-0 sm:border-l">
                <div class="space-y-2">
                    <p class="text-xs font-medium text-muted-foreground">{{ __('docs/popover.mega_menu.featured_label') }}</p>
                    <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/popover.mega_menu.featured_title') }}</h4>
                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.featured_desc') }}</p>
                </div>
                <a href="/changelog" vibe:popover-close class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-foreground hover:underline">
                    <span>{{ __('docs/popover.mega_menu.featured_cta') }}</span>
                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </\vibe:popover.content>

    <\vibe:popover.footer class="justify-between">
        <span class="text-xs text-muted-foreground">{{ __('docs/popover.mega_menu.footer_hint') }}</span>
        <\vibe:button variant="secondary" vibe:popover-close>{{ __('docs/popover.mega_menu.footer_cta') }}</\vibe:button>
    </\vibe:popover.footer>
</\vibe:popover>
            </vibe:preview.code>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <vibe:popover id="mega-menu-popover" position="bottom-start" offset="10" width="w-[680px]">
                    <x-slot:trigger>
                        <vibe:button variant="secondary">
                            <span>{{ __('docs/popover.mega_menu.trigger') }}</span>
                            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </vibe:button>
                    </x-slot:trigger>

                    <vibe:popover.content class="p-0">
                        <div class="grid grid-cols-1 sm:grid-cols-12">
                            <div class="p-4 sm:col-span-8">
                                <p class="mb-2.5 px-2 text-xs font-medium text-muted-foreground">
                                    {{ __('docs/popover.mega_menu.group_label') }}
                                </p>
                                <div class="grid grid-cols-1 gap-1 sm:grid-cols-2">
                                    <a href="#mega-menu" @click.prevent vibe:popover-close class="group flex items-start gap-3 rounded-lg p-2.5 transition-colors hover:bg-muted/70">
                                        <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border/70 bg-muted/40 text-foreground transition-colors group-hover:bg-background">
                                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09Z" />
                                                <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2Z" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-foreground">{{ __('docs/popover.mega_menu.items.deployments.title') }}</span>
                                            <span class="mt-0.5 block text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.items.deployments.desc') }}</span>
                                        </span>
                                    </a>

                                    <a href="#mega-menu" @click.prevent vibe:popover-close class="group flex items-start gap-3 rounded-lg p-2.5 transition-colors hover:bg-muted/70">
                                        <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border/70 bg-muted/40 text-foreground transition-colors group-hover:bg-background">
                                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-foreground">{{ __('docs/popover.mega_menu.items.observability.title') }}</span>
                                            <span class="mt-0.5 block text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.items.observability.desc') }}</span>
                                        </span>
                                    </a>

                                    <a href="#mega-menu" @click.prevent vibe:popover-close class="group flex items-start gap-3 rounded-lg p-2.5 transition-colors hover:bg-muted/70">
                                        <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border/70 bg-muted/40 text-foreground transition-colors group-hover:bg-background">
                                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z" />
                                                <path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65" />
                                                <path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-foreground">{{ __('docs/popover.mega_menu.items.queues.title') }}</span>
                                            <span class="mt-0.5 block text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.items.queues.desc') }}</span>
                                        </span>
                                    </a>

                                    <a href="#mega-menu" @click.prevent vibe:popover-close class="group flex items-start gap-3 rounded-lg p-2.5 transition-colors hover:bg-muted/70">
                                        <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border/70 bg-muted/40 text-foreground transition-colors group-hover:bg-background">
                                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <ellipse cx="12" cy="5" rx="9" ry="3" />
                                                <path d="M3 5V19A9 3 0 0 0 21 19V5" />
                                                <path d="M3 12A9 3 0 0 0 21 12" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-medium text-foreground">{{ __('docs/popover.mega_menu.items.storage.title') }}</span>
                                            <span class="mt-0.5 block text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.items.storage.desc') }}</span>
                                        </span>
                                    </a>
                                </div>
                            </div>

                            <div class="flex flex-col justify-between border-t border-border/60 bg-muted/30 p-4 sm:col-span-4 sm:border-t-0 sm:border-l">
                                <div class="space-y-2">
                                    <p class="text-xs font-medium text-muted-foreground">{{ __('docs/popover.mega_menu.featured_label') }}</p>
                                    <h4 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/popover.mega_menu.featured_title') }}</h4>
                                    <p class="text-xs leading-relaxed text-muted-foreground">{{ __('docs/popover.mega_menu.featured_desc') }}</p>
                                </div>
                                <a href="#mega-menu" @click.prevent vibe:popover-close class="mt-4 inline-flex items-center gap-1.5 text-xs font-medium text-foreground hover:underline">
                                    <span>{{ __('docs/popover.mega_menu.featured_cta') }}</span>
                                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </vibe:popover.content>

                    <vibe:popover.footer class="justify-between">
                        <span class="text-xs text-muted-foreground">{{ __('docs/popover.mega_menu.footer_hint') }}</span>
                        <vibe:button variant="secondary" vibe:popover-close>{{ __('docs/popover.mega_menu.footer_cta') }}</vibe:button>
                    </vibe:popover.footer>
                </vibe:popover>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- Programmatic Control & Events --}}
    <x-docs.ui.section
        id="js-api"
        :title="__('docs/popover.js_api.title')"
        :description="__('docs/popover.js_api.desc')"
        divider
    >
        <div class="space-y-5">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/popover.js_api.modes_title') }}</h3>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/popover.js_api.vibe_helper_caption')) !!}</p>
                <vibe:highlight language="js" :title="__('docs/popover.js_api.vibe_helper_title')">
$vibe.popover('filter-popover').open();
$vibe.popover('filter-popover').toggle();
$vibe.popover('filter-popover').close();
$vibe.popovers.close();
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/popover.js_api.instance_caption')) !!}</p>
                <vibe:highlight language="js" :title="__('docs/popover.js_api.instance_title')">
const popover = window.VibePopover.get('filter-popover');

if (popover) {
    popover.on('opened', ({ id }) => console.log('Popover opened:', id));
    popover.on('closed', ({ id }) => console.log('Popover closed:', id));
    popover.open();
}

window.VibePopover.closeAll();
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <p class="text-sm text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/popover.js_api.close_attr_caption')) !!}</p>
                <vibe:highlight language="blade" :title="__('docs/popover.js_api.close_attr_title')">
<\vibe:button variant="secondary" vibe:popover-close>{{ __('docs/popover.hero_preview.reset') }}</\vibe:button>
<\vibe:button vibe:popover-close="filter-popover">{{ __('docs/popover.hero_preview.apply') }}</\vibe:button>
                </vibe:highlight>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/popover.api.title')"
        :description="__('docs/popover.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-popover" class="text-base font-semibold text-foreground">{{ __('docs/popover.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/popover.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/popover.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/popover.api.slots')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-events" class="text-base font-semibold text-foreground">{{ __('docs/popover.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/popover.api.events')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-js" class="text-base font-semibold text-foreground">{{ __('docs/popover.api.js_title') }}</h3>
                <x-docs.ui.props-table :headers="__('docs/popover.api.js_headers')" :items="__('docs/popover.api.js_methods')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
