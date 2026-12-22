<x-docs.ui.page
    :title="__('docs/directories.title')"
    :description="__('docs/directories.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/directories.title'), 'url' => route('docs.directories.index')],
    ]"
    currentRoute="docs.directories.index"
>
    <x-docs.ui.hero
        :badge="__('docs/directories.badge')"
        badgeVariant="primary"
        secondaryBadge="resources/"
        :group="__('docs/directories.subtitle')"
        :title="__('docs/directories.title')"
        :description="__('docs/directories.description')"
        currentRoute="docs.directories.index"
    />

    {{-- 1. Directory Tree --}}
    <x-docs.ui.section
        id="ringkasan-struktur"
        :title="__('docs/directories.overview.title')"
        :description="__('docs/directories.overview.desc')"
    >
        @php
            $directoryTree = "vibe-project/\n"
                . "├── config/\n"
                . "│   └── vibe.php                      # " . __('docs/directories.overview.tree_comments.config') . "\n"
                . "├── lang/\n"
                . "│   ├── en/\n"
                . "│   │   └── vibe/                     # " . __('docs/directories.overview.tree_comments.lang_en') . "\n"
                . "│   └── id/\n"
                . "│       └── vibe/                     # " . __('docs/directories.overview.tree_comments.lang_id') . "\n"
                . "├── resources/\n"
                . "│   ├── css/\n"
                . "│   │   └── vibe/\n"
                . "│   │       ├── app.css               # " . __('docs/directories.overview.tree_comments.css_app') . "\n"
                . "│   │       ├── custom-variant.css    # " . __('docs/directories.overview.tree_comments.css_variant') . "\n"
                . "│   │       ├── vibe.css              # " . __('docs/directories.overview.tree_comments.css_vibe') . "\n"
                . "│   │       ├── highlightjs.css       # " . __('docs/directories.overview.tree_comments.css_highlight') . "\n"
                . "│   │       └── layouts/              # " . __('docs/directories.overview.tree_comments.css_layouts') . "\n"
                . "│   ├── js/\n"
                . "│   │   └── vibe/\n"
                . "│   │       ├── theme.js              # " . __('docs/directories.overview.tree_comments.js_theme') . "\n"
                . "│   │       ├── shortcut.js           # " . __('docs/directories.overview.tree_comments.js_shortcut') . "\n"
                . "│   │       ├── highlightjs.js        # " . __('docs/directories.overview.tree_comments.js_highlight') . "\n"
                . "│   │       └── layouts/              # " . __('docs/directories.overview.tree_comments.js_layouts') . "\n"
                . "│   └── views/\n"
                . "│       └── vibe/                     # " . __('docs/directories.overview.tree_comments.views') . "\n"
                . "│           ├── alert/\n"
                . "│           ├── avatar/\n"
                . "│           ├── badge/\n"
                . "│           ├── button/\n"
                . "│           ├── card/\n"
                . "│           ├── clipboard/\n"
                . "│           ├── datatable/\n"
                . "│           ├── dropdown/\n"
                . "│           ├── editor/\n"
                . "│           ├── filepond/\n"
                . "│           ├── form/\n"
                . "│           ├── grid/\n"
                . "│           ├── header/\n"
                . "│           ├── highlight/\n"
                . "│           ├── input/\n"
                . "│           ├── modal/\n"
                . "│           ├── nav/\n"
                . "│           ├── pagination/\n"
                . "│           ├── preview/\n"
                . "│           ├── select/\n"
                . "│           ├── seo/\n"
                . "│           ├── sheet/\n"
                . "│           ├── show/\n"
                . "│           ├── tabs/\n"
                . "│           ├── toast/\n"
                . "│           ├── toc/\n"
                . "│           └── todo/\n"
                . "└── routes/\n"
                . "    └── docs.php                      # " . __('docs/directories.overview.tree_comments.routes');
        @endphp

        <vibe:highlight language="plaintext" :title="__('docs/directories.overview.tree_title')" :code="$directoryTree" />
    </x-docs.ui.section>

    {{-- 2. Blade Views --}}
    <x-docs.ui.section
        id="komponen-blade"
        :title="__('docs/directories.blade_views.title')"
        :description="__('docs/directories.blade_views.desc')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <vibe:card class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-primary/10 text-primary font-mono text-xs font-bold">views/vibe/</span>
                    <span class="text-sm font-semibold text-foreground">{{ __('docs/directories.blade_views.structure_card.title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/directories.blade_views.structure_card.desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-primary/10 text-primary font-mono text-xs font-bold">@@props([...])</span>
                    <span class="text-sm font-semibold text-foreground">{{ __('docs/directories.blade_views.props_card.title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/directories.blade_views.props_card.desc')) !!}
                </p>
            </vibe:card>
        </div>
    </x-docs.ui.section>

    {{-- 3. CSS Tokens & Styling --}}
    <x-docs.ui.section
        id="styling-css"
        :title="__('docs/directories.css_styling.title')"
        :description="__('docs/directories.css_styling.desc')"
        divider
    >
        @php
            $cssFiles = [
                ['vibe/app.css', __('docs/directories.css_styling.rows.app')],
                ['vibe/custom-variant.css', __('docs/directories.css_styling.rows.custom_variant')],
                ['vibe/vibe.css', __('docs/directories.css_styling.rows.vibe')],
                ['vibe/highlightjs.css', __('docs/directories.css_styling.rows.highlight')],
            ];
        @endphp
        <x-docs.ui.props-table
            :headers="[__('docs/directories.css_styling.columns.file'), __('docs/directories.css_styling.columns.desc')]"
            :items="$cssFiles"
        />
    </x-docs.ui.section>

    {{-- 4. JavaScript Assets --}}
    <x-docs.ui.section
        id="aset-javascript"
        :title="__('docs/directories.js_assets.title')"
        :description="__('docs/directories.js_assets.desc')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <vibe:card class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-muted text-foreground font-mono text-xs font-bold">theme.js</span>
                    <span class="text-sm font-semibold text-foreground">{{ __('docs/directories.js_assets.theme_card.title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/directories.js_assets.theme_card.desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-muted text-foreground font-mono text-xs font-bold">highlightjs.js</span>
                    <span class="text-sm font-semibold text-foreground">{{ __('docs/directories.js_assets.highlight_card.title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/directories.js_assets.highlight_card.desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-muted text-foreground font-mono text-xs font-bold">shortcut.js</span>
                    <span class="text-sm font-semibold text-foreground">{{ __('docs/directories.js_assets.shortcut_card.title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/directories.js_assets.shortcut_card.desc')) !!}
                </p>
            </vibe:card>

            <vibe:card class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-muted text-foreground font-mono text-xs font-bold">motion.js</span>
                    <span class="text-sm font-semibold text-foreground">{{ __('docs/directories.js_assets.motion_card.title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/directories.js_assets.motion_card.desc')) !!}
                </p>
            </vibe:card>
        </div>
    </x-docs.ui.section>

    {{-- 5. Multi-Language --}}
    <x-docs.ui.section
        id="bahasa-dan-terjemahan"
        :title="__('docs/directories.localization.title')"
        :description="__('docs/directories.localization.desc')"
        divider
    >
        <vibe:card class="space-y-3">
            <p class="text-xs text-muted-foreground">
                {!! \App\Support\DocsText::inline(__('docs/directories.localization.card_desc')) !!}
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs font-mono">
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/alert.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/datatable.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/modal.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/nav.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/pagination.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/preview.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/sheet.php</span>
                <span class="p-2 rounded-lg bg-muted border border-border text-foreground">vibe/toast.php</span>
            </div>
        </vibe:card>
    </x-docs.ui.section>

    {{-- 6. Config --}}
    <x-docs.ui.section
        id="file-konfigurasi"
        :title="__('docs/directories.config.title')"
        :description="__('docs/directories.config.desc')"
        divider
    >
        @php
            $configSnippet = <<<'PHP'
return [
    /*
    |--------------------------------------------------------------------------
    | Vibe LocalStorage Prefix
    |--------------------------------------------------------------------------
    */
    'prefix' => 'vibe',
];
PHP;
        @endphp

        <vibe:highlight language="php" title="config/vibe.php" :code="$configSnippet" />
    </x-docs.ui.section>
</x-docs.ui.page>
