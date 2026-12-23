<x-docs.ui.page
    :title="__('docs/typography.seo_title')"
    :description="__('docs/typography.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/typography.title'), 'url' => route('docs.typography.index')],
    ]"
    currentRoute="docs.typography.index"
>
    <x-docs.ui.hero
        :badge="__('docs/typography.badge')"
        badgeVariant="primary"
        secondaryBadge=".vibe-prose"
        :group="__('docs/typography.group')"
        :title="__('docs/typography.title')"
        :description="__('docs/typography.description')"
        currentRoute="docs.typography.index"
    />

    {{-- 1. Font Families --}}
    <x-docs.ui.section
        :id="__('docs/typography.families.id')"
        :title="__('docs/typography.families.title')"
        :description="__('docs/typography.families.desc')"
    >
        @php
            $fontStacks = [
                'Figtree' => "'Figtree', ui-sans-serif, system-ui, sans-serif",
                'Inter' => "'Inter', ui-sans-serif, system-ui, sans-serif",
                'Plus Jakarta Sans' => "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
                'Outfit' => "'Outfit', ui-sans-serif, system-ui, sans-serif",
            ];
            $viteFontsSnippet = <<<'JS'
// vite.config.js (Bunny Fonts integration)
fonts: [
    bunny("Figtree", { weights: [400, 500, 600, 700], display: "swap", preload: false }),
    bunny("Inter", { weights: [400, 500, 600, 700], display: "swap", preload: false }),
    bunny("Plus Jakarta Sans", { weights: [400, 500, 600, 700], display: "swap", preload: false }),
    bunny("Outfit", { weights: [400, 500, 600, 700], display: "swap", preload: false }),
]
JS;
        @endphp
        <div x-data="{
            activeFont: 'Figtree',
            fonts: {{ \Illuminate\Support\Js::from($fontStacks) }}
        }">
            <vibe:preview :title="__('docs/typography.families.preview_title')" :center="false">
                <vibe:preview.code>
<div x-data="{ activeFont: 'Figtree' }" class="space-y-5">
    <\vibe:button.group variant="ghost" class="flex-wrap gap-2 p-0">
        <\vibe:button variant="secondary" @click="activeFont = 'Figtree'">Figtree</\vibe:button>
        <\vibe:button variant="secondary" @click="activeFont = 'Inter'">Inter</\vibe:button>
        <\vibe:button variant="secondary" @click="activeFont = 'Outfit'">Outfit</\vibe:button>
    </\vibe:button.group>

    <\vibe:card class="p-5 sm:p-6 space-y-4">
        <p class="text-2xl sm:text-3xl font-bold tracking-tight text-foreground text-balance">
            Built for clarity and fast scanning.
        </p>
        <p class="text-sm sm:text-base text-muted-foreground leading-relaxed max-w-[65ch]">
            Balanced line heights and semantic font roles keep dashboards readable.
        </p>
        <code class="vibe-code-inline text-xs">tabular-nums font-mono</code>
    </\vibe:card>
</div>
                </vibe:preview.code>

                <div class="p-4 sm:p-6 space-y-5 w-full">
                    <vibe:button.group variant="ghost" class="flex-wrap gap-2 p-0" :aria-label="__('docs/typography.families.selector_aria')">
                        @foreach (__('docs/typography.families.fonts') as $name => $desc)
                            <vibe:button
                                variant="secondary"
                                :x-data="false"
                                @click="activeFont = '{{ $name }}'"
                                x-bind:aria-pressed="activeFont === '{{ $name }}'"
                                x-bind:class="activeFont === '{{ $name }}' ? 'border-primary! bg-primary/10! text-primary!' : ''"
                            >
                                {{ $name }}
                            </vibe:button>
                        @endforeach
                    </vibe:button.group>

                    <vibe:card class="p-5 sm:p-6 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-border/60">
                            <span class="text-xs font-mono text-muted-foreground" x-text="'font-family: ' + fonts[activeFont]"></span>
                            <div class="flex items-center gap-1.5 text-xs text-muted-foreground">
                                <span class="font-normal">400</span>
                                <span>/</span>
                                <span class="font-medium">500</span>
                                <span>/</span>
                                <span class="font-semibold">600</span>
                                <span>/</span>
                                <span class="font-bold">700</span>
                            </div>
                        </div>

                        <div class="space-y-3" :style="{ fontFamily: fonts[activeFont] }">
                            <p class="text-2xl sm:text-3xl font-bold tracking-tight text-foreground text-balance">
                                {{ __('docs/typography.families.specimen_heading') }}
                            </p>
                            <p class="text-sm sm:text-base text-muted-foreground leading-relaxed max-w-[65ch] text-pretty">
                                {{ __('docs/typography.families.specimen_body') }}
                            </p>
                            <p class="text-xs text-muted-foreground/80">
                                @foreach (__('docs/typography.families.fonts') as $name => $desc)
                                    <span x-show="activeFont === '{{ $name }}'" style="display: none;">{{ $desc }}</span>
                                @endforeach
                            </p>
                        </div>

                        <div class="pt-3 border-t border-border/60 flex flex-wrap items-center justify-between gap-3">
                            <span class="text-xs text-muted-foreground">font-mono</span>
                            <code class="vibe-code-inline text-xs">{{ __('docs/typography.families.mono_sample') }}</code>
                        </div>
                    </vibe:card>
                </div>
            </vibe:preview>
        </div>

        <vibe:highlight language="javascript" :title="__('docs/typography.families.config_title')" :lineNumbers="true" :code="$viteFontsSnippet" />
    </x-docs.ui.section>

    {{-- 2. Typographic Scale --}}
    <x-docs.ui.section
        :id="__('docs/typography.scale.id')"
        :title="__('docs/typography.scale.title')"
        :description="__('docs/typography.scale.desc')"
        divider
    >
        <vibe:preview :title="__('docs/typography.scale.preview_title')" :center="false">
            <vibe:preview.code>
<div class="space-y-5">
    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-foreground text-balance">Page Heading</h1>
    <p class="vibe-lead">Supporting lead paragraph.</p>
    <p class="text-sm sm:text-base text-muted-foreground leading-relaxed max-w-[65ch]">Body copy styled for readability.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <\vibe:card class="p-4 space-y-1">
            <span class="text-xs font-semibold text-muted-foreground">Proportional</span>
            <div class="font-mono text-sm">111,111.00 / 888,888.88</div>
        </\vibe:card>
        <\vibe:card class="p-4 space-y-1 border-primary/40">
            <span class="text-xs font-semibold text-primary">Tabular (tabular-nums)</span>
            <div class="font-mono tabular-nums text-sm">111,111.00 / 888,888.88</div>
        </\vibe:card>
    </div>
</div>
            </vibe:preview.code>

            <div class="w-full p-4 sm:p-6 space-y-5">
                <div class="divide-y divide-border rounded-xl border border-border bg-card overflow-hidden">
                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.display.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.display.meta') }}</span>
                        </div>
                        <p class="font-bold tracking-tight text-foreground text-balance" style="font-size: clamp(2rem, 1.5rem + 1.8vw, 3rem); line-height: 1.15;">
                            {{ __('docs/typography.scale.roles.display.sample') }}
                        </p>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.h1.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.h1.meta') }}</span>
                        </div>
                        <p class="text-3xl sm:text-4xl font-bold tracking-tight text-foreground text-balance">
                            {{ __('docs/typography.scale.roles.h1.sample') }}
                        </p>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.h2.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.h2.meta') }}</span>
                        </div>
                        <p class="text-xl sm:text-2xl font-bold tracking-tight text-foreground text-balance">
                            {{ __('docs/typography.scale.roles.h2.sample') }}
                        </p>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.h3.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.h3.meta') }}</span>
                        </div>
                        <p class="text-base sm:text-lg font-semibold text-foreground">
                            {{ __('docs/typography.scale.roles.h3.sample') }}
                        </p>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.lead.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.lead.meta') }}</span>
                        </div>
                        <p class="vibe-lead">{{ __('docs/typography.scale.roles.lead.sample') }}</p>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.body.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.body.meta') }}</span>
                        </div>
                        <p class="text-sm sm:text-base text-muted-foreground leading-relaxed max-w-[65ch]">
                            {{ __('docs/typography.scale.roles.body.sample') }}
                        </p>
                    </div>

                    <div class="p-4 sm:p-5 space-y-1">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-mono text-muted-foreground">
                            <span>{{ __('docs/typography.scale.roles.caption.label') }}</span>
                            <span>{{ __('docs/typography.scale.roles.caption.meta') }}</span>
                        </div>
                        <p class="text-xs text-muted-foreground">{{ __('docs/typography.scale.roles.caption.sample') }}</p>
                    </div>
                </div>

                {{-- Tabular Numbers Showcase --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <vibe:card class="p-4 space-y-2">
                        <span class="text-xs font-semibold text-muted-foreground">{{ __('docs/typography.scale.tabular_proportional') }}</span>
                        <div class="font-mono text-sm text-foreground space-y-1">
                            <div>111,111.00</div>
                            <div>888,888.88</div>
                            <div>492,015.40</div>
                        </div>
                    </vibe:card>
                    <vibe:card class="p-4 space-y-2 border-primary/40">
                        <span class="text-xs font-semibold text-primary">{{ __('docs/typography.scale.tabular_aligned') }}</span>
                        <div class="font-mono tabular-nums text-sm text-foreground space-y-1">
                            <div>111,111.00</div>
                            <div>888,888.88</div>
                            <div>492,015.40</div>
                        </div>
                    </vibe:card>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Semantic Text Colors --}}
    <x-docs.ui.section
        :id="__('docs/typography.colors.id')"
        :title="__('docs/typography.colors.title')"
        :description="__('docs/typography.colors.desc')"
        divider
    >
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach (__('docs/typography.colors.items') as $item)
                <vibe:card class="p-4 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-base font-semibold {{ $item['class'] }}">{{ $item['class'] }}</span>
                        <code class="text-[11px] font-mono">{{ $item['token'] }}</code>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ $item['desc'] }}</p>
                </vibe:card>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 4. Long-Form Readability (.vibe-prose) & Inline Elements --}}
    <x-docs.ui.section
        :id="__('docs/typography.prose.id')"
        :title="__('docs/typography.prose.title')"
        :description="__('docs/typography.prose.desc')"
        divider
    >
        @php
            $proseP1 = __('docs/typography.prose.sample_p1', [
                'prose_class' => '<code>class="vibe-prose"</code>',
                'font_token' => '<code>--font-sans</code>',
                'kbd_ctrl' => '<kbd>Ctrl</kbd>',
                'kbd_k' => '<kbd>K</kbd>',
            ]);
            $proseLi1 = __('docs/typography.prose.sample_list_1', [
                'line_height' => '<strong>line-height: 1.65</strong>',
            ]);
            $proseLi2 = __('docs/typography.prose.sample_list_2', [
                'semantic_link' => '<a href="#semantic-colors">' . e(__('docs/typography.prose.sample_link_text')) . '</a>',
            ]);
            $proseLi3 = __('docs/typography.prose.sample_list_3', [
                'tabular_class' => '<code>tabular-nums</code>',
            ]);
        @endphp
        <vibe:preview :title="__('docs/typography.prose.preview_title')" :center="false">
            <vibe:preview.code>
<article class="vibe-prose">
    <h2>{{ __('docs/typography.prose.sample_h2') }}</h2>
    <p>{!! $proseP1 !!}</p>
    <blockquote>{{ __('docs/typography.prose.sample_blockquote') }}</blockquote>
    <ul>
        <li>{!! $proseLi1 !!}</li>
        <li>{!! $proseLi2 !!}</li>
        <li>{!! $proseLi3 !!}</li>
    </ul>
</article>
            </vibe:preview.code>

            <div class="p-5 sm:p-8 w-full bg-card">
                <article class="vibe-prose">
                    <h2 vibe:toc:ignore>{{ __('docs/typography.prose.sample_h2') }}</h2>
                    <p>{!! $proseP1 !!}</p>
                    <blockquote>{{ __('docs/typography.prose.sample_blockquote') }}</blockquote>
                    <ul>
                        <li>{!! $proseLi1 !!}</li>
                        <li>{!! $proseLi2 !!}</li>
                        <li>{!! $proseLi3 !!}</li>
                    </ul>
                </article>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Accessibility & Readability Guardrails --}}
    <x-docs.ui.section
        :id="__('docs/typography.accessibility.id')"
        :title="__('docs/typography.accessibility.title')"
        :description="__('docs/typography.accessibility.desc')"
        divider
    >
        <x-docs.ui.callout variant="info" :title="__('docs/typography.accessibility.callout_title')">
            <ul class="mt-2 space-y-1.5 list-disc list-inside text-xs sm:text-sm">
                @foreach (__('docs/typography.accessibility.callout_items') as $bullet)
                    <li>{!! \App\Support\DocsText::inline($bullet) !!}</li>
                @endforeach
            </ul>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 6. Reference Table --}}
    <x-docs.ui.section
        :id="__('docs/typography.reference.id')"
        :title="__('docs/typography.reference.title')"
        :description="__('docs/typography.reference.desc')"
        divider
    >
        <x-docs.ui.props-table
            :headers="__('docs/typography.reference.headers')"
            :items="__('docs/typography.reference.rows')"
        />
    </x-docs.ui.section>
</x-docs.ui.page>
