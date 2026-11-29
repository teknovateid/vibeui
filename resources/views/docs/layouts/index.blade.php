<x-docs.ui.page
    :title="__('docs/layouts.title')"
    :description="__('docs/layouts.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => '/docs'],
        ['name' => __('docs/layouts.title'), 'url' => route('docs.layouts.index')],
    ]"
    currentRoute="docs.layouts.index"
>
    <x-docs.ui.hero
        :badge="__('docs/layouts.badge')"
        :group="__('docs/layouts.subtitle')"
        :title="__('docs/layouts.title')"
        :description="__('docs/layouts.description')"
    />

    {{-- Section 1 --}}
    <x-docs.ui.section
        id="layout-variants"
        :title="__('docs/layouts.sections.architecture.title')"
        :description="__('docs/layouts.sections.architecture.desc')"
    >

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ([
                        'sidebar' => 'sidebar',
                        'sidebar_classic' => 'sidebar-classic',
                        'topbar' => 'topbar',
                    ] as $cardKey => $styleSlug)
                        <vibe:card class="flex flex-col justify-between gap-4 p-5">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <vibe:badge variant="outline" size="sm" class="font-mono text-[11px]">
                                        {{ __("docs/layouts.sections.architecture.cards.{$cardKey}.tag") }}
                                    </vibe:badge>
                                </div>
                                <h3 class="text-sm font-semibold text-foreground">
                                    {{ __("docs/layouts.sections.architecture.cards.{$cardKey}.title") }}
                                </h3>
                                <p class="text-xs text-muted-foreground leading-relaxed">
                                    {{ __("docs/layouts.sections.architecture.cards.{$cardKey}.desc") }}
                                </p>
                            </div>
                            <div class="pt-2 border-t border-border/60 flex items-center justify-between gap-2">
                                <code class="text-[10px] font-mono text-muted-foreground truncate">layouts/{{ $styleSlug }}.css</code>
                                <vibe:button href="{{ route('docs.layouts.demo', $styleSlug) }}" variant="outline" size="xs">
                                    {{ __('docs/layouts.sections.architecture.preview_demo') }}
                                </vibe:button>
                            </div>
                        </vibe:card>
                    @endforeach
                </div>
    </x-docs.ui.section>

    {{-- Section 2 --}}
    <x-docs.ui.section
        id="props-and-slots"
        :title="__('docs/layouts.sections.props_slots.title')"
        :description="__('docs/layouts.sections.props_slots.desc')"
    >

                <vibe:highlight language="html" title="Custom Props, CSS Vars & Slots" :lineNumbers="true">
&lt;x-docs.layouts.sidebar
    shell="floating"
    navVariant="primary"
    :sidebarSize="280"
    :cssVars="['radius' => '1.25rem', 'gap' => '1rem']"
    :styles="['resources/css/custom/my-panel.css']"
    :scripts="['resources/js/custom/my-panel.js']"
&gt;
    &lt;x-slot:headerCenter&gt;
        &lt;vibe:badge variant="primary" size="sm"&gt;Custom Workspace&lt;/vibe:badge&gt;
    &lt;/x-slot:headerCenter&gt;

    {{ $slot ?? '' }}
&lt;/x-docs.layouts.sidebar&gt;
                </vibe:highlight>
    </x-docs.ui.section>

    {{-- Section 3 --}}
    <x-docs.ui.section
        id="custom-panels"
        :title="__('docs/layouts.sections.custom_panel.title')"
        :description="__('docs/layouts.sections.custom_panel.desc')"
    >

                <vibe:highlight language="bash" title="Artisan Layout Generator CLI">
# Generate panel admin memakai style topbar + file CSS/JS override terisolasi
php artisan vibe:layout admin --style=topbar --with-assets

# Generate panel portal memakai classic sidebar
php artisan vibe:layout portal --style=sidebar-classic
                </vibe:highlight>
    </x-docs.ui.section>
</x-docs.ui.page>
