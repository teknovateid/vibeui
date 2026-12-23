@php
    $directAddSnippet = <<<'JS'
// resources/js/vibe/shortcut.js -> di dalam array SHORTCUT_DEFINITIONS
{
    id: 'export_csv',
    category: 'crud',
    keys: 'Mod+Shift+E',
    altKeys: ['Alt+e'],
    canQuickRun: true,
    fallbackTitle: 'Export CSV',
    fallbackDescription: 'Unduh data tabel aktif ke berkas CSV.',
    available: () => Boolean(document.getElementById('btn-export-csv')),
    action: () => document.getElementById('btn-export-csv')?.click(),
},
JS;

    $directRemoveSnippet = <<<'JS'
// resources/js/vibe/shortcut.js -> hapus atau beri komentar entri di SHORTCUT_DEFINITIONS
// Contoh: menonaktifkan navigasi Backspace & mode Fullscreen F11
// {
//     id: 'fullscreen', keys: 'F11', triggerInInputs: true, canQuickRun: true,
//     fallbackTitle: 'Toggle Fullscreen Mode', fallbackDescription: '...',
//     available: () => ...,
//     action: () => ...,
// },
// {
//     id: 'back', keys: 'Backspace', altKeys: ['Alt+ArrowLeft'], ...
// },
JS;

    $runtimeDisableSnippet = <<<'JS'
// Nonaktifkan shortcut bawaan tertentu tanpa menyentuh core defaults
window.VibeShortcut?.register({
    id: 'back',
    keys: 'Backspace',
    available: () => false,
    action: () => {},
});
JS;

    $i18nSnippet = <<<'JS'
window.VibeShortcutI18n = {
    modal: {
        title: 'Pintasan Keyboard',
        subtitle: 'Navigasi cepat & perintah aksi',
        close: 'Tutup modal pintasan',
    },
    categories: {
        global: 'Navigasi Global',
        crud: 'Tabel, Data & Form',
        pos: 'Kasir & Transaksi POS',
    },
    labels: {
        run: 'Jalankan',
        unavailable: 'Tidak Aktif',
    },
    items: {
        export_csv: {
            title: 'Ekspor CSV',
            description: 'Unduh laporan periode aktif sebagai CSV.',
        },
    },
};
JS;
@endphp

<x-docs.ui.page
    :title="__('docs/shortcut.title')"
    :description="__('docs/shortcut.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/shortcut.title'), 'url' => route('docs.shortcut.index')],
    ]"
    currentRoute="docs.shortcut.index"
>
    <x-docs.ui.hero
        :badge="__('docs/shortcut.badge')"
        badgeVariant="primary"
        secondaryBadge="shortcut.js"
        :group="__('docs/shortcut.group')"
        :title="__('docs/shortcut.title')"
        :description="__('docs/shortcut.description')"
        currentRoute="docs.shortcut.index"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button type="button" variant="primary" :x-data="false" @click="window.VibeShortcut?.openModal()">
                {{ __('docs/shortcut.hero.open_modal') }}
            </vibe:button>
            <vibe:button href="#tambah-shortcut" variant="secondary">
                {{ __('docs/shortcut.hero.add_guide') }}
            </vibe:button>
            <vibe:button href="#hapus-shortcut" variant="secondary">
                {{ __('docs/shortcut.hero.remove_guide') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Overview & Editable Rule --}}
    <x-docs.ui.section
        id="ringkasan-editable"
        :title="__('docs/shortcut.overview.title')"
        :description="__('docs/shortcut.overview.desc')"
    >
        <x-docs.ui.callout
            variant="info"
            :title="__('docs/shortcut.overview.callout_title')"
        >
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/shortcut.overview.callout_desc')) !!}
            </p>
        </x-docs.ui.callout>

        <vibe:preview :title="__('docs/shortcut.overview.preview_title')">
            <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <\vibe:card.title>Global Shortcuts</\vibe:card.title>
                <\vibe:card.description>Press F1 or Mod+D anytime, or click below.</\vibe:card.description>
            </div>
            <\vibe:badge variant="outline" class="rounded-full font-mono text-[11px]">F1 / Mod+D</\vibe:badge>
        </div>
    </\vibe:card.header>
    <\vibe:card.content class="flex flex-wrap items-center gap-2.5">
        <\vibe:button type="button" variant="primary" @click="window.VibeShortcut?.openModal()">
            Open F1 Modal
        </\vibe:button>
        <\vibe:button type="button" variant="secondary" @click="window.VibeShortcut?.run('theme')">
            Toggle Theme (Mod+D)
        </\vibe:button>
    </\vibe:card.content>
</\vibe:card>
            </vibe:preview.code>
            <div class="w-full p-4 sm:p-6">
                <vibe:card>
                    <vibe:card.header>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <vibe:card.title vibe:toc:ignore>{{ __('docs/shortcut.overview.card_title') }}</vibe:card.title>
                                <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/shortcut.overview.card_desc')) !!}</vibe:card.description>
                            </div>
                            <vibe:badge variant="outline" class="rounded-full font-mono text-[11px]">
                                {{ __('docs/shortcut.overview.btn_show_format') }}
                            </vibe:badge>
                        </div>
                    </vibe:card.header>
                    <vibe:card.content class="flex flex-wrap items-center gap-2.5">
                        <vibe:button type="button" variant="primary" :x-data="false" @click="window.VibeShortcut?.openModal()">
                            {{ __('docs/shortcut.overview.btn_open_f1') }}
                        </vibe:button>
                        <vibe:button type="button" variant="secondary" :x-data="false" @click="window.VibeShortcut?.run('theme')">
                            {{ __('docs/shortcut.overview.btn_toggle_theme') }}
                        </vibe:button>
                    </vibe:card.content>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Built-in Default Shortcuts --}}
    <x-docs.ui.section
        id="daftar-bawaan"
        :title="__('docs/shortcut.defaults.title')"
        :description="__('docs/shortcut.defaults.desc')"
        divider
    >
        <vibe:table :caption="__('docs/shortcut.defaults.caption')">
            <vibe:table.header>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/shortcut.defaults.col_id') }}</vibe:table.column>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/shortcut.defaults.col_category') }}</vibe:table.column>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/shortcut.defaults.col_keys') }}</vibe:table.column>
                <vibe:table.column class="whitespace-nowrap">{{ __('docs/shortcut.defaults.col_alt') }}</vibe:table.column>
                <vibe:table.column>{{ __('docs/shortcut.defaults.col_desc') }}</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                @foreach (__('docs/shortcut.defaults.items') as [$id, $category, $keys, $alt, $desc])
                    <vibe:table.row>
                        <vibe:table.cell class="font-mono text-xs font-semibold text-foreground whitespace-nowrap">{{ $id }}</vibe:table.cell>
                        <vibe:table.cell class="whitespace-nowrap">
                            <vibe:badge variant="{{ $category === 'global' ? 'secondary' : 'outline' }}" class="font-mono text-[11px]">{{ $category }}</vibe:badge>
                        </vibe:table.cell>
                        <vibe:table.cell class="whitespace-nowrap">
                            <span class="inline-flex items-center gap-1">
                                @foreach (explode('+', $keys) as $token)
                                    <kbd class="vibe-kbd">{{ $token }}</kbd>
                                @endforeach
                            </span>
                        </vibe:table.cell>
                        <vibe:table.cell class="whitespace-nowrap">
                            @if ($alt !== '-')
                                <span class="inline-flex items-center gap-1">
                                    @foreach (explode('+', $alt) as $token)
                                        <kbd class="vibe-kbd">{{ $token }}</kbd>
                                    @endforeach
                                </span>
                            @else
                                <span class="text-muted-foreground text-xs">—</span>
                            @endif
                        </vibe:table.cell>
                        <vibe:table.cell class="text-muted-foreground text-xs">{!! \App\Support\DocsText::inline($desc) !!}</vibe:table.cell>
                    </vibe:table.row>
                @endforeach
            </vibe:table.rows>
        </vibe:table>
    </x-docs.ui.section>

    {{-- 3. How to Add Shortcuts --}}
    <x-docs.ui.section
        id="tambah-shortcut"
        :title="__('docs/shortcut.adding.title')"
        :description="__('docs/shortcut.adding.desc')"
        :badge="__('docs/shortcut.adding.badge')"
        badgeVariant="primary"
        divider
    >
        <div class="space-y-4">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.adding.direct_title') }}</h3>
            <vibe:highlight language="javascript" :title="__('docs/shortcut.adding.direct_file')" :code="$directAddSnippet" />
        </div>

        <vibe:preview :title="__('docs/shortcut.adding.preview_title')">
            <vibe:preview.code>
<\vibe:card>
    <\vibe:card.header>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <\vibe:card.title>Custom Export Shortcut</\vibe:card.title>
                <\vibe:card.description>Scoped to the active panel via available().</\vibe:card.description>
            </div>
            <\vibe:button type="button" variant="primary" @click="window.VibeShortcut?.run('docs_demo_export')">
                Export Demo (Mod+Shift+Y)
            </\vibe:button>
        </div>
    </\vibe:card.header>
    <\vibe:card.content>
        <p class="text-xs text-muted-foreground">Press Mod+Shift+Y or click Export Demo.</p>
    </\vibe:card.content>
</\vibe:card>

<script>
    const initPageShortcuts = () => {
        if (!window.VibeShortcut) return;

        window.VibeShortcut.registerCategory('docs_demo', 'Custom Demo');
        window.VibeShortcut.add('Mod+Shift+Y', () => {
            window.$vibe?.toast?.success('Shortcut Executed', 'docs_demo_export triggered');
        }, {
            id: 'docs_demo_export',
            category: 'docs_demo',
            title: 'Export Demo',
            description: 'Scoped to the active panel via available().',
            canQuickRun: true,
            available: () => Boolean(document.getElementById('shortcut-demo-box')),
        });
    };

    document.addEventListener('livewire:navigated', initPageShortcuts);
    initPageShortcuts();
</script>
            </vibe:preview.code>
            @php
                $addingDemoData = [
                    'toastTitle' => __('docs/shortcut.adding.toast_title'),
                    'toastMessage' => __('docs/shortcut.adding.toast_message'),
                    'demoTitle' => __('docs/shortcut.adding.demo_title'),
                ];
            @endphp
            <div
                id="shortcut-demo-box"
                class="w-full p-4 sm:p-6"
                x-data="{
                    count: 0,
                    demo: {{ \Illuminate\Support\Js::from($addingDemoData) }},
                    init() {
                        const handler = () => {
                            this.count++;
                            window.$vibe?.toast?.success(
                                this.demo.toastTitle,
                                this.demo.toastMessage
                            );
                        };
                        const registerDemo = () => {
                            if (!window.VibeShortcut) return;
                            window.VibeShortcut.registerCategory('docs_demo', 'Custom Demo');
                            window.VibeShortcut.add('Mod+Shift+Y', handler, {
                                id: 'docs_demo_export',
                                category: 'docs_demo',
                                title: this.demo.demoTitle,
                                description: this.demo.toastMessage,
                                canQuickRun: true,
                                triggerInInputs: true,
                                available: () => Boolean(document.getElementById('shortcut-demo-box')),
                            });
                        };
                        if (window.VibeShortcut) registerDemo();
                        else setTimeout(registerDemo, 60);
                    }
                }"
            >
                <vibe:card>
                    <vibe:card.header>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <vibe:card.title vibe:toc:ignore>{{ __('docs/shortcut.adding.demo_title') }}</vibe:card.title>
                                <vibe:card.description>{!! \App\Support\DocsText::inline(__('docs/shortcut.adding.demo_desc')) !!}</vibe:card.description>
                            </div>
                            <vibe:button type="button" variant="primary" :x-data="false" @click="window.VibeShortcut?.run('docs_demo_export')">
                                {{ __('docs/shortcut.adding.btn_run_demo') }}
                            </vibe:button>
                        </div>
                    </vibe:card.header>
                    <vibe:card.content>
                        <p class="text-xs text-muted-foreground">
                            <span x-show="count === 0">{{ __('docs/shortcut.adding.status_idle') }}</span>
                            <span x-show="count > 0" class="text-foreground font-medium">
                                <span x-text="count"></span>&times; — {{ __('docs/shortcut.adding.toast_title') }}
                            </span>
                        </p>
                    </vibe:card.content>
                </vibe:card>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 4. How to Remove or Disable Shortcuts --}}
    <x-docs.ui.section
        id="hapus-shortcut"
        :title="__('docs/shortcut.removing.title')"
        :description="__('docs/shortcut.removing.desc')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2.5">
                <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.removing.direct_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/shortcut.removing.direct_desc')) !!}</p>
                <vibe:highlight language="javascript" title="resources/js/vibe/shortcut.js" :code="$directRemoveSnippet" />
            </div>

            <div class="space-y-2.5">
                <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.removing.runtime_title') }}</h3>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/shortcut.removing.runtime_desc')) !!}</p>
                <vibe:highlight language="javascript" title="Runtime Disable Example" :code="$runtimeDisableSnippet" />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 5. Declarative Blade & HTML Hooks --}}
    <x-docs.ui.section
        id="atribut-blade"
        :title="__('docs/shortcut.attributes.title')"
        :description="__('docs/shortcut.attributes.desc')"
        divider
    >
        <vibe:preview :title="__('docs/shortcut.attributes.preview_title')">
            <vibe:preview.code>
@verbatim
<div class="space-y-4">
    <\vibe:input
        vibe:shortcut:search="true"
        label="Search Records (Mod+F or /)"
        placeholder="Press Ctrl/Cmd+F to focus..."
    />

    <div class="flex flex-wrap items-center gap-2">
        <\vibe:button type="button" vibe:shortcut:add="true" variant="primary" @click="onAdd()">
            Add Record (Alt+N)
        </\vibe:button>
        <\vibe:button type="button" vibe:shortcut:print="true" variant="secondary" @click="onPrint()">
            Print View (Mod+P)
        </\vibe:button>
    </div>

    <form vibe:shortcut:ignore @submit.prevent="onManualSubmit()">
        <\vibe:input label="Form excluded from Mod+S" />
        <\vibe:button type="submit" variant="secondary" class="mt-2">Submit</\vibe:button>
    </form>
</div>
@endverbatim
            </vibe:preview.code>
            @php
                $hookToasts = [
                    'add' => __('docs/shortcut.attributes.add_toast'),
                    'print' => __('docs/shortcut.attributes.print_toast'),
                    'ignore' => __('docs/shortcut.attributes.ignore_toast'),
                ];
            @endphp
            <div
                class="w-full p-4 sm:p-6 space-y-4"
                x-data="{ toasts: {{ \Illuminate\Support\Js::from($hookToasts) }} }"
            >
                <vibe:input
                    vibe:shortcut:search="true"
                    :label="__('docs/shortcut.attributes.search_label')"
                    :placeholder="__('docs/shortcut.attributes.search_placeholder')"
                />

                <div class="flex flex-wrap items-center gap-2">
                    <vibe:button
                        type="button"
                        vibe:shortcut:add="true"
                        variant="primary"
                        :x-data="false"
                        @click="window.$vibe?.toast?.info('vibe:shortcut:add', toasts.add)"
                    >
                        {{ __('docs/shortcut.attributes.btn_add') }}
                    </vibe:button>
                    <vibe:button
                        type="button"
                        vibe:shortcut:print="true"
                        variant="secondary"
                        :x-data="false"
                        @click="window.$vibe?.toast?.info('vibe:shortcut:print', toasts.print)"
                    >
                        {{ __('docs/shortcut.attributes.btn_print') }}
                    </vibe:button>
                </div>

                <form
                    vibe:shortcut:ignore
                    class="flex flex-col sm:flex-row sm:items-end gap-2 pt-2 border-t border-border/70"
                    @submit.prevent="window.$vibe?.toast?.success('vibe:shortcut:ignore', toasts.ignore)"
                >
                    <div class="flex-1 min-w-0">
                        <vibe:input
                            :label="__('docs/shortcut.attributes.ignore_label')"
                            :placeholder="__('docs/shortcut.attributes.ignore_placeholder')"
                        />
                    </div>
                    <vibe:button type="submit" variant="secondary">
                        {{ __('docs/shortcut.attributes.ignore_submit') }}
                    </vibe:button>
                </form>
            </div>
        </vibe:preview>

        <div class="space-y-2.5">
            <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.attributes.table_title') }}</h3>
            <x-docs.ui.props-table
                :headers="[__('docs/shortcut.attributes.col_attr'), __('docs/shortcut.attributes.col_shortcut'), __('docs/shortcut.attributes.col_behavior')]"
                :items="__('docs/shortcut.attributes.rows')"
            />
        </div>
    </x-docs.ui.section>

    {{-- 6. Schema, Key Tokens, Localization & JS API --}}
    <x-docs.ui.section
        id="konfigurasi-api"
        :title="__('docs/shortcut.api.title')"
        :description="__('docs/shortcut.api.desc')"
        divider
    >
        <div class="space-y-6">
            <div class="space-y-2">
                <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.api.schema_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/shortcut.api.schema_items')" />
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.api.js_title') }}</h3>
                <x-docs.ui.props-table
                    :items="__('docs/shortcut.api.js_items')"
                    :headers="[__('docs/common.table.prop'), __('docs/common.table.type'), __('docs/common.table.default'), __('docs/common.table.description')]"
                />
            </div>

            <div class="space-y-2">
                <h3 class="text-base font-semibold text-foreground">{{ __('docs/shortcut.api.i18n_title') }}</h3>
                <vibe:highlight language="javascript" title="window.VibeShortcutI18n" :code="$i18nSnippet" />
            </div>

            <x-docs.ui.callout
                variant="info"
                :title="__('docs/shortcut.api.callout_title')"
            >
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/shortcut.api.callout_desc')) !!}
                </p>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
