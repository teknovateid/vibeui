<x-docs.ui.page
    :title="__('docs/tabs.title')"
    :description="__('docs/tabs.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/common.breadcrumbs.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/common.breadcrumbs.components'), 'url' => route('docs.index') . '#catalog'],
        ['name' => __('docs/tabs.title'), 'url' => route('docs.tabs.index')],
    ]"
    currentRoute="docs.tabs.index"
>
    <x-docs.ui.hero
        :badge="__('docs/tabs.badge')"
        badgeVariant="primary"
        secondaryBadge="vibe:tabs"
        :group="__('docs/tabs.group')"
        :title="__('docs/tabs.title')"
        :description="__('docs/tabs.description')"
        currentRoute="docs.tabs.index"
    />

    {{-- Hero Preview --}}
    <vibe:preview :title="__('docs/tabs.hero_preview.title')">
        <vibe:preview.code>
<\vibe:tabs default="overview" variant="pill">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="overview">Overview</\vibe:tabs.tab>
        <\vibe:tabs.tab name="analytics">Analytics</\vibe:tabs.tab>
        <\vibe:tabs.tab name="settings">Settings</\vibe:tabs.tab>
    </\vibe:tabs.list>
    <\vibe:tabs.panel name="overview">
        <\vibe:card variant="container">
            <p class="text-sm text-muted-foreground">Key metrics and workspace activity summary.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="analytics">
        <\vibe:card variant="container">
            <p class="text-sm text-muted-foreground">Traffic trends, conversion funnels, and latency charts.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
    <\vibe:tabs.panel name="settings">
        <\vibe:card variant="container">
            <p class="text-sm text-muted-foreground">Configure workspace defaults and integrations.</p>
        </\vibe:card>
    </\vibe:tabs.panel>
</\vibe:tabs>
        </vibe:preview.code>

        <div class="w-full max-w-xl">
            <vibe:tabs default="overview" variant="pill">
                <vibe:tabs.list>
                    <vibe:tabs.tab name="overview">{{ __('docs/tabs.hero_preview.tab_overview') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="analytics">{{ __('docs/tabs.hero_preview.tab_analytics') }}</vibe:tabs.tab>
                    <vibe:tabs.tab name="settings">{{ __('docs/tabs.hero_preview.tab_settings') }}</vibe:tabs.tab>
                </vibe:tabs.list>
                <vibe:tabs.panel name="overview">
                    <vibe:card variant="container">
                        <p class="text-sm text-muted-foreground">{{ __('docs/tabs.hero_preview.overview_text') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="analytics">
                    <vibe:card variant="container">
                        <p class="text-sm text-muted-foreground">{{ __('docs/tabs.hero_preview.analytics_text') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
                <vibe:tabs.panel name="settings">
                    <vibe:card variant="container">
                        <p class="text-sm text-muted-foreground">{{ __('docs/tabs.hero_preview.settings_text') }}</p>
                    </vibe:card>
                </vibe:tabs.panel>
            </vibe:tabs>
        </div>
    </vibe:preview>

    {{-- Installation --}}
    <x-docs.ui.section
        id="installation"
        :title="__('docs/tabs.installation.title')"
        :description="__('docs/tabs.installation.desc')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/tabs.installation.cli_title')"
            code="php artisan vibe:component tabs"
        />
    </x-docs.ui.section>

    {{-- Usage --}}
    <x-docs.ui.section
        id="usage"
        :title="__('docs/tabs.usage.title')"
        :description="__('docs/tabs.usage.desc')"
        divider
    >
        <vibe:highlight language="blade" :title="__('docs/tabs.usage.blade_title')">
<\vibe:tabs default="account">
    <\vibe:tabs.list>
        <\vibe:tabs.tab name="account">{{ __('docs/tabs.usage.tab_account') }}</\vibe:tabs.tab>
        <\vibe:tabs.tab name="password">{{ __('docs/tabs.usage.tab_password') }}</\vibe:tabs.tab>
    </\vibe:tabs.list>
    <\vibe:tabs.panel name="account">{{ __('docs/tabs.usage.account_body') }}</\vibe:tabs.panel>
    <\vibe:tabs.panel name="password">{{ __('docs/tabs.usage.password_body') }}</\vibe:tabs.panel>
</\vibe:tabs>
        </vibe:highlight>
    </x-docs.ui.section>

    @include('docs.tabs.partials.examples')
    @include('docs.tabs.partials.api-reference')
</x-docs.ui.page>
