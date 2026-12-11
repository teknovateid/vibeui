<x-docs.ui.page
    :title="__('docs/toc.title')"
    :description="__('docs/toc.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/toc.title'), 'url' => route('docs.toc.index')],
    ]"
    currentRoute="docs.toc.index"
>
    <x-docs.ui.hero
        :badge="__('docs/toc.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:toc"
        :group="__('docs/toc.group')"
        :title="__('docs/toc.title')"
        :description="__('docs/toc.description')"
        currentRoute="docs.toc.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/toc.hero_preview.title')">
        <vibe:preview.code>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div id="article-body" class="md:col-span-2 space-y-4">
        <h2>Introduction</h2>
        <h3>Subtopic</h3>
        <h2>Custom Exclusions</h2>
    </div>
    <\vibe:toc title="{{ __('docs/toc.hero_preview.toc_heading') }}" selector="#article-body" levels="h2, h3" />
</div>
        </vibe:preview.code>
        <div class="w-full max-w-2xl grid grid-cols-1 md:grid-cols-3 gap-5 items-start">
            <div id="toc-demo-article" class="md:col-span-2 space-y-3 rounded-xl border border-border bg-card p-4">
                <h4 id="toc-sample-intro" class="text-sm font-semibold text-foreground">{{ __('docs/toc.hero_preview.article_h2_1') }}</h4>
                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/toc.hero_preview.article_p_1') }}</p>
                <h5 id="toc-sample-fouc" class="text-xs font-semibold text-foreground pl-2">{{ __('docs/toc.hero_preview.article_h3_1') }}</h5>
                <p class="text-xs text-muted-foreground leading-relaxed pl-2">{{ __('docs/toc.hero_preview.article_p_2') }}</p>
                <h4 id="toc-sample-ignore" class="text-sm font-semibold text-foreground">{{ __('docs/toc.hero_preview.article_h2_2') }}</h4>
                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/toc.hero_preview.article_p_3') }}</p>
            </div>
            <vibe:toc
                :title="__('docs/toc.hero_preview.toc_heading')"
                selector="#toc-demo-article"
                levels="h4, h5"
                :offset="80"
            />
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/toc.installation.title')"
        :description="__('docs/toc.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/toc.installation.cli_title')"
            code="php artisan vibe:component toc"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/toc.usage.title')"
        :description="__('docs/toc.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/toc.usage.blade_title')">
<\vibe:toc selector="#docs-content" levels="h2, h3" :offset="72" />
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 1. Auto Scan --}}
    <x-docs.ui.section
        id="auto-scan"
        :title="__('docs/toc.auto_scan.title')"
        :description="__('docs/toc.auto_scan.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toc.auto_scan.preview_title')">
            <vibe:preview.code>
<\vibe:toc title="On this page" selector="#docs-content" levels="h2, h3" :offset="72" />
            </vibe:preview.code>
            <div class="w-full max-w-xs">
                <vibe:toc
                    :title="__('docs/toc.hero_preview.toc_heading')"
                    selector="#toc-demo-article"
                    levels="h4, h5"
                    :offset="80"
                />
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 2. Manual Composition & Rail Variants --}}
    <x-docs.ui.section
        id="manual-variants"
        :title="__('docs/toc.manual_variants.title')"
        :description="__('docs/toc.manual_variants.desc')"
        divider
    >
        <vibe:preview :title="__('docs/toc.manual_variants.preview_title')">
            <vibe:preview.code>
<\vibe:toc :title="__('docs/toc.manual_variants.bordered_label')" collapsible>
    <\vibe:toc.item href="#intro" :depth="1" :active="true">{{ __('docs/toc.hero_preview.manual_intro') }}</\vibe:toc.item>
    <\vibe:toc.item href="#auth" :depth="2">{{ __('docs/toc.hero_preview.manual_auth') }}</\vibe:toc.item>
    <\vibe:toc.item href="#tokens" :depth="3">{{ __('docs/toc.hero_preview.manual_tokens') }}</\vibe:toc.item>
    <\vibe:toc.item href="#deploy" :depth="1">{{ __('docs/toc.hero_preview.manual_deploy') }}</\vibe:toc.item>
</\vibe:toc>

<\vibe:toc :title="__('docs/toc.manual_variants.borderless_label')" :bordered="false">
    <\vibe:toc.item href="#intro" :depth="1" :active="true">{{ __('docs/toc.hero_preview.manual_intro') }}</\vibe:toc.item>
    <\vibe:toc.item href="#auth" :depth="2">{{ __('docs/toc.hero_preview.manual_auth') }}</\vibe:toc.item>
</\vibe:toc>
            </vibe:preview.code>
            <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-4 max-w-2xl">
                <vibe:toc :title="__('docs/toc.manual_variants.bordered_label')" collapsible>
                    <vibe:toc.item href="#toc-sample-intro" :depth="1" :active="true">{{ __('docs/toc.hero_preview.manual_intro') }}</vibe:toc.item>
                    <vibe:toc.item href="#toc-sample-fouc" :depth="2">{{ __('docs/toc.hero_preview.manual_auth') }}</vibe:toc.item>
                    <vibe:toc.item href="#toc-sample-ignore" :depth="3">{{ __('docs/toc.hero_preview.manual_tokens') }}</vibe:toc.item>
                    <vibe:toc.item href="#api-reference" :depth="1">{{ __('docs/toc.hero_preview.manual_deploy') }}</vibe:toc.item>
                </vibe:toc>

                <vibe:toc :title="__('docs/toc.manual_variants.borderless_label')" :bordered="false">
                    <vibe:toc.item href="#toc-sample-intro" :depth="1" :active="true">{{ __('docs/toc.hero_preview.manual_intro') }}</vibe:toc.item>
                    <vibe:toc.item href="#toc-sample-fouc" :depth="2">{{ __('docs/toc.hero_preview.manual_auth') }}</vibe:toc.item>
                    <vibe:toc.item href="#api-reference" :depth="1">{{ __('docs/toc.hero_preview.manual_deploy') }}</vibe:toc.item>
                </vibe:toc>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- API Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/toc.api.title')"
        :description="__('docs/toc.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-toc" class="text-base font-semibold text-foreground">{{ __('docs/toc.api.main_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/toc.api.main_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-toc-item" class="text-base font-semibold text-foreground">{{ __('docs/toc.api.item_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/toc.api.item_props')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
