<x-docs.ui.page
    :title="__('docs/avatar.title')"
    :description="__('docs/avatar.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/avatar.title'), 'url' => route('docs.avatar.index')],
    ]"
    currentRoute="docs.avatar.index"
>
    <x-docs.ui.hero
        :badge="__('docs/avatar.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:avatar"
        :group="__('docs/avatar.group')"
        :title="__('docs/avatar.title')"
        :description="__('docs/avatar.description')"
        currentRoute="docs.avatar.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/avatar.hero_preview.title')">
        <vibe:preview.code>
<\vibe:avatar src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" alt="Sarah Jenkins" indicator="online" />
<\vibe:avatar name="Fahril Royanza" color="auto" />
<\vibe:avatar.group limit="3" :total="7">
    <\vibe:avatar initials="SJ" color="purple" />
    <\vibe:avatar initials="AL" color="blue" />
    <\vibe:avatar initials="EM" color="green" />
</\vibe:avatar.group>
        </vibe:preview.code>
        <div class="flex flex-wrap items-center justify-center gap-6">
            <vibe:avatar src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" alt="Sarah Jenkins" indicator="online" />
            <vibe:avatar name="Fahril Royanza" color="auto" />
            <vibe:avatar.group limit="3" :total="7">
                <vibe:avatar initials="SJ" color="purple" />
                <vibe:avatar initials="AL" color="blue" />
                <vibe:avatar initials="EM" color="green" />
            </vibe:avatar.group>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/avatar.installation.title')"
        :description="__('docs/avatar.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/avatar.installation.cli_title')"
            code="php artisan vibe:component avatar"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/avatar.usage.title')"
        :description="__('docs/avatar.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/avatar.usage.blade_title')">
<\vibe:avatar name="Sarah Jenkins" color="auto" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Fallbacks & Initials --}}
    <x-docs.ui.section
        id="fallbacks"
        :title="__('docs/avatar.basic_usage.title')"
        :description="__('docs/avatar.basic_usage.desc')"
        divider
    >
        <vibe:preview :title="__('docs/avatar.basic_usage.preview_title')">
            <vibe:preview.code>
<\vibe:avatar src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" alt="Sarah Jenkins" />
<\vibe:avatar name="Fahril Royanza" color="purple" />
<\vibe:avatar color="blue">
    <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /></svg>
</\vibe:avatar>
<\vibe:avatar />
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-8">
                <div class="flex flex-col items-center gap-2">
                    <vibe:avatar src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" alt="Sarah Jenkins" />
                    <span class="text-xs text-muted-foreground">{{ __('docs/avatar.basic_usage.image_label') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <vibe:avatar name="Fahril Royanza" color="purple" />
                    <span class="text-xs text-muted-foreground">{{ __('docs/avatar.basic_usage.name_label') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <vibe:avatar color="blue">
                        <svg class="size-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                        </svg>
                    </vibe:avatar>
                    <span class="text-xs text-muted-foreground">{{ __('docs/avatar.basic_usage.custom_icon_label') }}</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <vibe:avatar />
                    <span class="text-xs text-muted-foreground">{{ __('docs/avatar.basic_usage.fallback_label') }}</span>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Sizes --}}
    <x-docs.ui.section
        id="size"
        :title="__('docs/avatar.sizes.title')"
        :description="__('docs/avatar.sizes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/avatar.sizes.preview_title')">
            <vibe:preview.code>
<\vibe:avatar size="xs" initials="XS" color="blue" />
<\vibe:avatar size="sm" initials="SM" color="green" />
<\vibe:avatar size="md" initials="MD" color="yellow" />
<\vibe:avatar size="lg" initials="LG" color="orange" />
<\vibe:avatar size="xl" initials="XL" color="red" />
<\vibe:avatar size="2xl" initials="2X" color="purple" />
            </vibe:preview.code>
            <div class="flex flex-wrap items-end justify-center gap-6">
                @foreach ([['xs', 'XS', 'blue', '24px'], ['sm', 'SM', 'green', '32px'], ['md', 'MD', 'yellow', '40px'], ['lg', 'LG', 'orange', '48px'], ['xl', 'XL', 'red', '56px'], ['2xl', '2X', 'purple', '64px']] as [$sz, $ini, $col, $px])
                    <div class="flex flex-col items-center gap-2">
                        <vibe:avatar :size="$sz" :initials="$ini" :color="$col" />
                        <div class="text-center">
                            <span class="block text-xs font-mono font-semibold text-foreground">{{ $sz }}</span>
                            <span class="block text-[10px] text-muted-foreground">{{ $px }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 3. Shapes --}}
    <x-docs.ui.section
        id="shapes"
        :title="__('docs/avatar.shapes.title')"
        :description="__('docs/avatar.shapes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/avatar.shapes.preview_title')">
            <vibe:preview.code>
<\vibe:avatar shape="circle" size="lg" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80" alt="Alex" indicator="online" />
<\vibe:avatar shape="rounded" size="lg" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80" alt="Alex" indicator="online" />
<\vibe:avatar shape="square" size="lg" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80" alt="Alex" indicator="online" />
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-10">
                @foreach (['circle', 'rounded', 'square'] as $shape)
                    <div class="flex flex-col items-center gap-2">
                        <vibe:avatar :shape="$shape" size="lg" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80" alt="Alex" indicator="online" />
                        <span class="text-xs font-mono text-muted-foreground">shape="{{ $shape }}"</span>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. Status Indicators --}}
    <x-docs.ui.section
        id="indicators"
        :title="__('docs/avatar.indicators.title')"
        :description="__('docs/avatar.indicators.desc')"
        divider
    >
        <vibe:preview :title="__('docs/avatar.indicators.preview_title')">
            <vibe:preview.code>
<\vibe:avatar initials="ON" color="green" indicator="online" />
<\vibe:avatar initials="BS" color="red" indicator="busy" />
<\vibe:avatar initials="AW" color="yellow" indicator="away" />
<\vibe:avatar initials="OF" color="orange" indicator="offline" />
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-8">
                @foreach ([['online', 'ON', 'green'], ['busy', 'BS', 'red'], ['away', 'AW', 'yellow'], ['offline', 'OF', 'orange']] as [$ind, $ini, $col])
                    <div class="flex flex-col items-center gap-2">
                        <vibe:avatar :initials="$ini" :color="$col" :indicator="$ind" size="lg" />
                        <span class="text-xs font-medium text-foreground">{{ __('docs/avatar.indicators.' . $ind) }}</span>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. Initials Colors & Auto Hashing --}}
    <x-docs.ui.section
        id="colors"
        :title="__('docs/avatar.colors.title')"
        :description="__('docs/avatar.colors.desc')"
        divider
    >
        <vibe:preview :title="__('docs/avatar.colors.preview_title')">
            <vibe:preview.code>
<\vibe:avatar initials="BL" color="blue" />
<\vibe:avatar initials="GR" color="green" />
<\vibe:avatar initials="RD" color="red" />
<\vibe:avatar initials="PR" color="purple" />
<\vibe:avatar initials="YL" color="yellow" />
<\vibe:avatar initials="PK" color="pink" />
<\vibe:avatar initials="OR" color="orange" />
<\vibe:avatar name="Auto Hash" color="auto" />
            </vibe:preview.code>
            <div class="flex flex-wrap items-center justify-center gap-5">
                @foreach ([['blue', 'BL'], ['green', 'GR'], ['red', 'RD'], ['purple', 'PR'], ['yellow', 'YL'], ['pink', 'PK'], ['orange', 'OR'], ['auto', 'AH']] as [$col, $ini])
                    <div class="flex flex-col items-center gap-1.5">
                        <vibe:avatar :initials="$ini" :color="$col" />
                        <span class="text-[11px] font-mono text-muted-foreground">{{ $col }}</span>
                    </div>
                @endforeach
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 6. Avatar Group (<vibe:avatar.group>) --}}
    <x-docs.ui.section
        id="avatar-group"
        :title="__('docs/avatar.group_sec.title')"
        :description="__('docs/avatar.group_sec.desc')"
        divider
    >
        <vibe:preview :title="__('docs/avatar.group_sec.preview_title')">
            <vibe:preview.code>
<\vibe:avatar.group limit="4" :total="9">
    <\vibe:avatar src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" alt="Sarah" />
    <\vibe:avatar src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80" alt="Alex" />
    <\vibe:avatar src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80" alt="Emily" />
    <\vibe:avatar initials="JD" color="blue" />
</\vibe:avatar.group>

<\vibe:avatar.group :overlap="false">
    <\vibe:avatar initials="MK" color="purple" />
    <\vibe:avatar initials="RB" color="green" />
    <\vibe:avatar initials="TL" color="orange" />
</\vibe:avatar.group>
            </vibe:preview.code>
            <div class="flex flex-col items-center justify-center gap-7">
                <div class="flex flex-col items-center gap-2.5">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/avatar.group_sec.sample_team') }}</span>
                    <vibe:avatar.group limit="4" :total="9">
                        <vibe:avatar src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80" alt="Sarah" />
                        <vibe:avatar src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80" alt="Alex" />
                        <vibe:avatar src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80" alt="Emily" />
                        <vibe:avatar initials="JD" color="blue" />
                    </vibe:avatar.group>
                </div>

                <div class="flex flex-col items-center gap-2.5">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-muted-foreground">{{ __('docs/avatar.group_sec.spaced_team') }}</span>
                    <vibe:avatar.group :overlap="false">
                        <vibe:avatar initials="MK" color="purple" />
                        <vibe:avatar initials="RB" color="green" />
                        <vibe:avatar initials="TL" color="orange" />
                        <vibe:avatar initials="AN" color="blue" />
                    </vibe:avatar.group>
                </div>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/avatar.api.title')"
        :description="__('docs/avatar.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-avatar" class="text-base font-semibold text-foreground">{{ __('docs/avatar.api.avatar_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/avatar.api.avatar_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-avatar-group" class="text-base font-semibold text-foreground">{{ __('docs/avatar.api.group_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/avatar.api.group_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-slots" class="text-base font-semibold text-foreground">{{ __('docs/avatar.api.slots_title') }}</h3>
                <x-docs.ui.props-table mode="slots" :items="__('docs/avatar.api.slots')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
