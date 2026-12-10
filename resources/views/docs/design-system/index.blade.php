<x-docs.ui.page
    :title="__('docs/design-system.seo_title')"
    :description="__('docs/design-system.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/design-system.breadcrumb'), 'url' => route('docs.design-system.index')],
    ]"
    currentRoute="docs.design-system.index"
>
    <x-docs.ui.hero
        :badge="__('docs/design-system.header.badge')"
        badgeVariant="primary"
        secondaryBadge="CSS Tokens"
        :group="__('docs/design-system.header.subtitle')"
        :title="__('docs/design-system.header.title')"
        :description="__('docs/design-system.header.desc')"
        currentRoute="docs.design-system.index"
    />

    <x-docs.ui.callout variant="info" :title="__('docs/sidebar.nav.typography')">
        <p class="text-xs text-muted-foreground leading-relaxed">
            {!! \App\Support\DocsText::inline(__('docs/typography.description')) !!}
        </p>
        <div class="mt-2">
            <vibe:button href="{{ route('docs.typography.index') }}" variant="secondary">
                {{ __('docs/sidebar.nav.typography') }} &rarr;
            </vibe:button>
        </div>
    </x-docs.ui.callout>

    {{-- 1. TOKEN WARNA --}}
    <x-docs.ui.section
        id="token-warna"
        :title="__('docs/design-system.sections.tokens.title')"
        :description="__('docs/design-system.sections.tokens.desc')"
        divider
    >
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @php
                $palette = [
                    ['name' => 'primary',     'bg' => 'bg-primary',     'text' => 'text-primary-foreground',     'token' => '--primary',     'value' => '#18181b / #fafafa (dark)', 'role' => __('docs/design-system.sections.tokens.palette.primary.role')],
                    ['name' => 'secondary',   'bg' => 'bg-secondary',   'text' => 'text-secondary-foreground',   'token' => '--secondary',   'value' => '#f4f4f5 / #27272a (dark)', 'role' => __('docs/design-system.sections.tokens.palette.secondary.role')],
                    ['name' => 'success',     'bg' => 'bg-success',     'text' => 'text-success-foreground',     'token' => '--success',     'value' => '#10b981',                  'role' => __('docs/design-system.sections.tokens.palette.success.role')],
                    ['name' => 'warning',     'bg' => 'bg-warning',     'text' => 'text-warning-foreground',     'token' => '--warning',     'value' => '#f59e0b',                  'role' => __('docs/design-system.sections.tokens.palette.warning.role')],
                    ['name' => 'destructive', 'bg' => 'bg-destructive', 'text' => 'text-destructive-foreground', 'token' => '--destructive', 'value' => '#ef4444',                  'role' => __('docs/design-system.sections.tokens.palette.destructive.role')],
                    ['name' => 'info',        'bg' => 'bg-info',        'text' => 'text-info-foreground',        'token' => '--info',        'value' => '#0ea5e9',                  'role' => __('docs/design-system.sections.tokens.palette.info.role')],
                    ['name' => 'muted',       'bg' => 'bg-muted',       'text' => 'text-muted-foreground',       'token' => '--muted',       'value' => '#f4f4f5 / #1f1f23 (dark)', 'role' => __('docs/design-system.sections.tokens.palette.muted.role')],
                ];
            @endphp
            @foreach ($palette as $color)
                <vibe:card class="p-0 overflow-hidden">
                    <div class="{{ $color['bg'] }} {{ $color['text'] }} px-4 py-5 flex flex-col gap-1">
                        <span class="text-xs font-mono font-bold opacity-80">{{ $color['token'] }}</span>
                        <span class="text-base font-semibold capitalize">{{ $color['name'] }}</span>
                    </div>
                    <div class="px-3 py-2.5 space-y-0.5">
                        <p class="text-[11px] text-muted-foreground font-mono truncate">{{ $color['value'] }}</p>
                        <p class="text-[11px] text-muted-foreground/70">{{ $color['role'] }}</p>
                    </div>
                </vibe:card>
            @endforeach
        </div>

        <div class="space-y-3 pt-2">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.tokens.surface_table.title') }}</h3>
            @php
                $surfaceTokens = [
                    ['--background',       '#fafafa', '#09090b', __('docs/design-system.sections.tokens.surface_table.items.background')],
                    ['--foreground',       '#09090b', '#fafafa', __('docs/design-system.sections.tokens.surface_table.items.foreground')],
                    ['--card',             '#ffffff', '#121215', __('docs/design-system.sections.tokens.surface_table.items.card')],
                    ['--card-foreground',  '#09090b', '#fafafa', __('docs/design-system.sections.tokens.surface_table.items.card_foreground')],
                    ['--popover',          '#ffffff', '#121215', __('docs/design-system.sections.tokens.surface_table.items.popover')],
                    ['--border',           '#e4e4e7', '#27272a', __('docs/design-system.sections.tokens.surface_table.items.border')],
                    ['--input',            '#e4e4e7', '#27272a', __('docs/design-system.sections.tokens.surface_table.items.input')],
                    ['--ring',             '#18181b', '#a1a1aa', __('docs/design-system.sections.tokens.surface_table.items.ring')],
                    ['--muted-foreground', '#71717a', '#a1a1aa', __('docs/design-system.sections.tokens.surface_table.items.muted_foreground')],
                    ['--sidebar',          '#ffffff', '#0f0f12', __('docs/design-system.sections.tokens.surface_table.items.sidebar')],
                    ['--header',           '#ffffff', '#0f0f12', __('docs/design-system.sections.tokens.surface_table.items.header')],
                ];
            @endphp
            <x-docs.ui.props-table
                :headers="array_values(__('docs/design-system.sections.tokens.surface_table.columns'))"
                :items="$surfaceTokens"
            />
        </div>
    </x-docs.ui.section>

    {{-- 2. RUMUS VARIANT --}}
    <x-docs.ui.section
        id="rumus-variant"
        :title="__('docs/design-system.sections.formulas.title')"
        :description="__('docs/design-system.sections.formulas.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:card class="p-0 overflow-hidden">
                <vibe:card.header class="bg-primary text-primary-foreground px-4 py-3 border-b-0 flex-row flex-wrap items-center justify-between gap-3">
                    <span class="font-semibold text-sm">{{ __('docs/design-system.sections.formulas.solid.title') }}</span>
                    <vibe:badge variant="secondary">{{ __('docs/design-system.sections.formulas.solid.badge') }}</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="p-4 space-y-4">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.formulas.solid.desc')) !!}</p>
                    @php
                        $solidFormulaCode = <<<'PHP'
'primary'     => 'bg-primary text-primary-foreground shadow-xs hover:bg-primary/90'
'success'     => 'bg-success text-success-foreground shadow-xs hover:bg-success/90'
'warning'     => 'bg-warning text-warning-foreground shadow-xs hover:bg-warning/90'
'destructive' => 'bg-destructive text-destructive-foreground shadow-xs hover:bg-destructive/90'
'info'        => 'bg-info text-info-foreground shadow-xs hover:bg-info/90'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.formulas.solid.code_title')" :code="$solidFormulaCode" />
                    <div class="flex flex-wrap gap-2 pt-1">
                        <vibe:button variant="primary">Primary</vibe:button>
                        <vibe:button variant="success">Success</vibe:button>
                        <vibe:button variant="warning">Warning</vibe:button>
                        <vibe:button variant="destructive">Destructive</vibe:button>
                        <vibe:button variant="info">Info</vibe:button>
                    </div>
                </vibe:card.content>
            </vibe:card>

            <vibe:card class="p-0 overflow-hidden">
                <vibe:card.header class="bg-success/15 text-success px-4 py-3 border-b border-success/20 flex-row flex-wrap items-center justify-between gap-3">
                    <span class="font-semibold text-sm">{{ __('docs/design-system.sections.formulas.soft.title') }}</span>
                    <vibe:badge variant="success">{{ __('docs/design-system.sections.formulas.soft.badge') }}</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="p-4 space-y-4">
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.formulas.soft.desc')) !!}</p>
                    @php
                        $softFormulaCode = <<<'PHP'
'success'     => 'bg-success/15 text-success border border-success/20'
'warning'     => 'bg-warning/15 text-warning border border-warning/20'
'destructive' => 'bg-destructive/15 text-destructive border border-destructive/20'
'info'        => 'bg-info/15 text-info border border-info/20'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.formulas.soft.code_title')" :code="$softFormulaCode" />
                    <div class="flex flex-wrap gap-2 pt-1">
                        <vibe:badge variant="success">Success</vibe:badge>
                        <vibe:badge variant="warning">Warning</vibe:badge>
                        <vibe:badge variant="destructive">Destructive</vibe:badge>
                        <vibe:badge variant="info">Info</vibe:badge>
                    </div>
                </vibe:card.content>
            </vibe:card>
        </div>

        <div class="space-y-3 pt-2">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.formulas.opacity.title') }}</h3>
            @php
                $opacityHeaders = [
                    __('docs/design-system.sections.formulas.opacity.columns.modifier'),
                    __('docs/design-system.sections.formulas.opacity.columns.example'),
                    __('docs/design-system.sections.formulas.opacity.columns.usage'),
                ];
            @endphp
            <x-docs.ui.props-table
                :headers="$opacityHeaders"
                :items="__('docs/design-system.sections.formulas.opacity.items')"
            />
        </div>
    </x-docs.ui.section>

    {{-- 3. RUMUS PER KOMPONEN --}}
    <x-docs.ui.section
        id="rumus-per-komponen"
        :title="__('docs/design-system.sections.components.title')"
        :description="__('docs/design-system.sections.components.desc')"
        divider
    >
        <div class="space-y-6">
            {{-- BUTTON --}}
            @php
                $buttonVariants = [
                    ['default',     'border border-border bg-card text-card-foreground shadow-2xs', 'hover:bg-muted hover:text-foreground'],
                    ['primary',     'bg-primary text-primary-foreground shadow-xs',                  'hover:bg-primary/90'],
                    ['secondary',   'bg-secondary text-secondary-foreground shadow-2xs',             'hover:bg-secondary/80'],
                    ['outline',     'border border-input bg-background text-foreground shadow-2xs',  'hover:bg-muted hover:text-foreground'],
                    ['ghost',       'text-foreground',                                               'hover:bg-muted hover:text-foreground'],
                    ['surface',     'bg-card border border-border/80 text-card-foreground shadow-2xs', 'hover:bg-muted/60'],
                    ['destructive', 'bg-destructive text-destructive-foreground shadow-xs',          'hover:bg-destructive/90'],
                    ['success',     'bg-success text-success-foreground shadow-xs',                  'hover:bg-success/90'],
                    ['warning',     'bg-warning text-warning-foreground shadow-xs',                  'hover:bg-warning/90'],
                    ['info',        'bg-info text-info-foreground shadow-xs',                        'hover:bg-info/90'],
                    ['link',        'text-primary underline-offset-4 shadow-none',                   'hover:underline'],
                ];
                $buttonFormulaRows = array_map(
                    static fn (array $row): array => [$row[0], $row[1], '`' . $row[2] . '`'],
                    $buttonVariants
                );
            @endphp
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.button.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">vibe/button/index.blade.php</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-4">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2">
                        @foreach ($buttonVariants as [$variant])
                            <vibe:button :variant="$variant" class="w-full">{{ $variant }}</vibe:button>
                        @endforeach
                    </div>
                    <x-docs.ui.props-table
                        :headers="array_values(__('docs/design-system.sections.components.button.columns'))"
                        :items="$buttonFormulaRows"
                    />
                </vibe:card.content>
            </vibe:card>

            {{-- BADGE --}}
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.badge.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">vibe/badge/index.blade.php</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-4">
                    <div class="flex flex-wrap gap-2">
                        <vibe:badge variant="primary">primary</vibe:badge>
                        <vibe:badge variant="secondary">secondary</vibe:badge>
                        <vibe:badge variant="outline">outline</vibe:badge>
                        <vibe:badge variant="ghost">ghost</vibe:badge>
                        <vibe:badge variant="destructive">destructive</vibe:badge>
                        <vibe:badge variant="success">success</vibe:badge>
                        <vibe:badge variant="warning">warning</vibe:badge>
                        <vibe:badge variant="info">info</vibe:badge>
                    </div>
                    <p class="text-xs text-muted-foreground font-semibold">{{ __('docs/design-system.sections.components.badge.formula_label') }}</p>
                    @php
                        $badgeFormulaCode = <<<'PHP'
'destructive' => 'bg-destructive/15 text-destructive border border-destructive/20'
'success'     => 'bg-success/15 text-success border border-success/20'
'warning'     => 'bg-warning/15 text-warning border border-warning/20'
'info'        => 'bg-info/15 text-info border border-info/20'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.components.badge.code_title')" :code="$badgeFormulaCode" />
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.components.badge.note')) !!}</p>
                </vibe:card.content>
            </vibe:card>

            {{-- SWITCH --}}
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.switch.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">vibe/switch/index.blade.php</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-lg">
                        <vibe:switch name="sw_p" variant="primary" label="Primary" checked />
                        <vibe:switch name="sw_s" variant="success" label="Success" checked />
                        <vibe:switch name="sw_w" variant="warning" label="Warning" checked />
                        <vibe:switch name="sw_d" variant="danger" label="Danger" checked />
                        <vibe:switch name="sw_i" variant="info" label="Info" checked />
                    </div>
                    <p class="text-xs text-muted-foreground font-semibold">{{ __('docs/design-system.sections.components.switch.formula_label') }}</p>
                    @php
                        $switchFormulaCode = <<<'PHP'
// Track inactive: bg-input border-border/70
// Track checked:
'primary'     => 'peer-checked:bg-primary peer-checked:border-primary'
'success'     => 'peer-checked:bg-success peer-checked:border-success'
'warning'     => 'peer-checked:bg-warning peer-checked:border-warning'
'destructive' => 'peer-checked:bg-destructive peer-checked:border-destructive'
'info'        => 'peer-checked:bg-info peer-checked:border-info'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.components.switch.code_title')" :code="$switchFormulaCode" />
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.components.switch.note')) !!}</p>
                </vibe:card.content>
            </vibe:card>

            {{-- RANGE --}}
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.range.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">vibe/range/index.blade.php</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-4">
                    <div class="w-full max-w-md space-y-4">
                        <vibe:range name="ds_r_p" variant="primary" label="Primary" :value="65" :showValue="true" valueSuffix="%" />
                        <vibe:range name="ds_r_s" variant="success" label="Success" :value="55" :showValue="true" valueSuffix="%" />
                        <vibe:range name="ds_r_w" variant="warning" label="Warning" :value="72" :showValue="true" valueSuffix="%" />
                        <vibe:range name="ds_r_d" variant="danger" label="Danger" :value="88" :showValue="true" valueSuffix="%" />
                        <vibe:range name="ds_r_i" variant="info" label="Info" :value="30" :showValue="true" valueSuffix="%" />
                    </div>
                    <p class="text-xs text-muted-foreground font-semibold">{{ __('docs/design-system.sections.components.range.formula_label') }}</p>
                    @php
                        $rangeFormulaCode = <<<'PHP'
// PHP match() -> --range-active-color:
'primary'     => 'var(--primary)'
'secondary'   => 'var(--secondary)'
'success'     => 'var(--success, #10b981)'
'warning'     => 'var(--warning, #f59e0b)'
'destructive' => 'var(--destructive)'
'info'        => 'var(--info, #0ea5e9)'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.components.range.code_title')" :code="$rangeFormulaCode" />
                </vibe:card.content>
            </vibe:card>

            {{-- INPUT GROUP --}}
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.form_group.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">{{ __('docs/design-system.sections.components.form_group.badge') }}</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <vibe:input name="ds_i1" :label="__('docs/design-system.sections.components.form_group.labels.default')" :placeholder="__('docs/design-system.sections.components.form_group.labels.default_placeholder')" />
                        <vibe:input name="ds_i2" :label="__('docs/design-system.sections.components.form_group.labels.error')" :placeholder="__('docs/design-system.sections.components.form_group.labels.error_placeholder')" :error="__('docs/design-system.sections.components.form_group.labels.error_msg')" />
                        <vibe:input name="ds_i3" :label="__('docs/design-system.sections.components.form_group.labels.info')" :placeholder="__('docs/design-system.sections.components.form_group.labels.info_placeholder')" :info="__('docs/design-system.sections.components.form_group.labels.info_msg')" />
                        <vibe:input name="ds_i4" :label="__('docs/design-system.sections.components.form_group.labels.readonly')" :value="__('docs/design-system.sections.components.form_group.labels.readonly_val')" readonly />
                    </div>
                    <p class="text-xs text-muted-foreground font-semibold">{{ __('docs/design-system.sections.components.form_group.formula_label') }}</p>
                    @php
                        $formGroupFormulaCode = <<<'PLAINTEXT'
Normal   => border border-input bg-background | focus-within: border-primary ring-2 ring-primary/20
Error    => border border-destructive bg-background | focus-within: ring-2 ring-destructive/20
Info     => text-muted-foreground text-xs
Disabled => opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed
Readonly => bg-muted/20 cursor-default
PLAINTEXT;
                    @endphp
                    <vibe:highlight language="plaintext" :title="__('docs/design-system.sections.components.form_group.code_title')" :code="$formGroupFormulaCode" />
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.components.form_group.note')) !!}</p>
                </vibe:card.content>
            </vibe:card>

            {{-- DROPDOWN --}}
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.dropdown.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">vibe/dropdown/</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-3">
                    <p class="text-xs text-muted-foreground font-semibold">{{ __('docs/design-system.sections.components.dropdown.formula_label') }}</p>
                    @php
                        $dropdownFormulaCode = <<<'PHP'
// Default item:
'default'     => 'text-popover-foreground hover:bg-muted hover:text-foreground'
// Destructive item ($destructive || $variant === 'destructive' | 'danger'):
'destructive' => 'text-destructive hover:bg-destructive/10 hover:text-destructive active:bg-destructive/20'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.components.dropdown.code_title')" :code="$dropdownFormulaCode" />
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.components.dropdown.note')) !!}</p>
                </vibe:card.content>
            </vibe:card>

            {{-- MODAL & SHEET --}}
            <vibe:card>
                <vibe:card.header class="flex-row items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-foreground">{{ __('docs/design-system.sections.components.modal_sheet.title') }}</h3>
                    <vibe:badge variant="outline" class="font-mono text-[10px]">vibe/modal/, sheet/</vibe:badge>
                </vibe:card.header>
                <vibe:card.content class="space-y-3">
                    <p class="text-xs text-muted-foreground font-semibold">{{ __('docs/design-system.sections.components.modal_sheet.formula_label') }}</p>
                    @php
                        $modalSheetFormulaCode = <<<'PLAINTEXT'
Backdrop:    backdrop:bg-black/60 backdrop:backdrop-blur-xs
Panel:       bg-card text-card-foreground border border-border shadow-2xl
Header:      border-b border-border
Footer:      border-t border-border bg-muted/30
Close btn:   text-muted-foreground hover:text-foreground hover:bg-muted rounded-lg
PLAINTEXT;
                    @endphp
                    <vibe:highlight language="plaintext" :title="__('docs/design-system.sections.components.modal_sheet.code_title')" :code="$modalSheetFormulaCode" />
                </vibe:card.content>
            </vibe:card>
        </div>
    </x-docs.ui.section>

    {{-- 4. COLOR-MIX --}}
    <x-docs.ui.section
        id="formula-color-mix"
        :title="__('docs/design-system.sections.color_mix.title')"
        :description="__('docs/design-system.sections.color_mix.desc')"
        divider
    >
        <div class="space-y-4">
            @php
                $colorMixHeaders = [
                    __('docs/design-system.sections.color_mix.columns.formula'),
                    __('docs/design-system.sections.color_mix.columns.where'),
                    __('docs/design-system.sections.color_mix.columns.usage'),
                ];
            @endphp
            <x-docs.ui.props-table
                :headers="$colorMixHeaders"
                :items="__('docs/design-system.sections.color_mix.items')"
            />

            <x-docs.ui.callout variant="info" :title="__('docs/design-system.sections.color_mix.faq_title')">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/design-system.sections.color_mix.faq_desc')) !!}
                </p>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- 5. DARK MODE --}}
    <x-docs.ui.section
        id="aturan-dark-mode"
        :title="__('docs/design-system.sections.dark_mode.title')"
        :description="__('docs/design-system.sections.dark_mode.desc')"
        divider
    >
        <div class="space-y-5">
            <vibe:card>
                <vibe:card.header>
                    <h3 class="font-semibold text-sm text-foreground">{{ __('docs/design-system.sections.dark_mode.correct_title') }}</h3>
                </vibe:card.header>
                <vibe:card.content class="space-y-3">
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.dark_mode.correct_desc')) !!}</p>
                    @php
                        $darkCorrectCode = <<<'PHP'
// Use semantic tokens:
'bg-primary text-primary-foreground'
'bg-card border-border text-foreground'
'text-muted-foreground'
'hover:bg-muted'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.dark_mode.correct_code_title')" :code="$darkCorrectCode" />
                </vibe:card.content>
            </vibe:card>

            <vibe:card>
                <vibe:card.header>
                    <h3 class="font-semibold text-sm text-destructive">{{ __('docs/design-system.sections.dark_mode.avoid_title') }}</h3>
                </vibe:card.header>
                <vibe:card.content class="space-y-3">
                    <p class="text-xs text-muted-foreground">{!! \App\Support\DocsText::inline(__('docs/design-system.sections.dark_mode.avoid_desc')) !!}</p>
                    @php
                        $darkAvoidCode = <<<'PHP'
// Avoid literal colors:
'bg-gray-800 text-white'
'bg-white border-gray-200'

// Avoid per-component dark: overrides:
'dark:bg-gray-900 dark:text-gray-100'
PHP;
                    @endphp
                    <vibe:highlight language="php" :title="__('docs/design-system.sections.dark_mode.avoid_code_title')" :code="$darkAvoidCode" />
                </vibe:card.content>
            </vibe:card>
        </div>

        <x-docs.ui.callout variant="info" :title="__('docs/design-system.sections.dark_mode.exceptions_title')">
            <ul class="text-xs text-muted-foreground space-y-1.5 list-disc list-inside">
                @foreach (__('docs/design-system.sections.dark_mode.exceptions') as $exception)
                    <li>{!! \App\Support\DocsText::inline($exception) !!}</li>
                @endforeach
            </ul>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 6. GUIDELINES --}}
    <x-docs.ui.section
        id="panduan-pemilihan"
        :title="__('docs/design-system.sections.guidelines.title')"
        :description="__('docs/design-system.sections.guidelines.desc')"
        divider
    >
        @php
            $guidelineHeaders = [
                __('docs/design-system.sections.guidelines.columns.variant'),
                __('docs/design-system.sections.guidelines.columns.context'),
                __('docs/design-system.sections.guidelines.columns.note'),
            ];
            $guidelineRows = array_map(
                static fn (array $item): array => [$item[1], $item[0], $item[2]],
                __('docs/design-system.sections.guidelines.items')
            );
        @endphp
        <x-docs.ui.props-table
            :headers="$guidelineHeaders"
            :items="$guidelineRows"
        />
    </x-docs.ui.section>
</x-docs.ui.page>
