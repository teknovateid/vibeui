@php
    $layoutConfigCode = <<<'PHP'
// config/vibe.php
'auth' => [
    'default_layout' => 'card', // 'card' | 'simple' | 'split'
],
PHP;

    $credentialsConfigCode = <<<'PHP'
// config/vibe.php
'auth' => [
    'login_by' => ['email'], // ['email'], ['email', 'username'], ['email', 'username', 'phone']
    'default_layout' => 'card',
    'redirect_after_login' => '/',
],
PHP;
@endphp

<x-docs.ui.page
    :title="__('docs/auth.installation.seo_title')"
    :description="__('docs/auth.installation.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.installation.breadcrumb'), 'url' => route('docs.auth.installation')],
    ]"
    currentRoute="docs.auth.installation"
>
    <x-docs.ui.hero
        :badge="__('docs/auth.installation.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.installation.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.installation.title')"
        :description="__('docs/auth.installation.description')"
        currentRoute="docs.auth.installation"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login" variant="primary">
                {{ __('docs/auth.installation.actions.card') }} &rarr;
            </vibe:button>
            <vibe:button href="/login?layout=split" variant="secondary">
                {{ __('docs/auth.installation.actions.split') }}
            </vibe:button>
            <vibe:button href="/login?layout=simple" variant="secondary">
                {{ __('docs/auth.installation.actions.simple') }}
            </vibe:button>
            <vibe:button href="/register" variant="secondary">
                {{ __('docs/auth.installation.actions.register') }}
            </vibe:button>
            <vibe:button href="/forgot-password" variant="secondary">
                {{ __('docs/auth.installation.actions.forgot') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. CLI Scaffolding --}}
    <x-docs.ui.section
        id="cli-scaffolding"
        :title="__('docs/auth.installation.sections.cli.title')"
        :description="__('docs/auth.installation.sections.cli.description')"
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/auth.installation.sections.cli.interactive_caption')) !!}
                </p>
                <vibe:highlight
                    language="bash"
                    :title="__('docs/auth.common.terminal')"
                    code="php artisan vibe:auth"
                />
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/auth.installation.sections.cli.non_interactive')) !!}
                </p>
                <vibe:highlight
                    language="bash"
                    :title="__('docs/auth.common.terminal')"
                    code="php artisan vibe:auth --layout=card --login-by=email --force"
                />
            </div>

            <x-docs.ui.callout variant="default" :title="__('docs/auth.installation.sections.cli.generated_title')">
                <ul class="list-disc list-inside space-y-1.5 text-xs leading-relaxed">
                    @foreach (__('docs/auth.installation.sections.cli.generated_items') as $item)
                        <li>{!! \App\Support\DocsText::inline($item) !!}</li>
                    @endforeach
                </ul>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- 2. Responsive Layouts --}}
    <x-docs.ui.section
        id="layout-presets"
        :title="__('docs/auth.installation.sections.layouts.title')"
        :description="__('docs/auth.installation.sections.layouts.description')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach (['card' => 'primary', 'simple' => 'outline', 'split' => 'outline'] as $presetKey => $badgeVariant)
                <a href="/login?layout={{ $presetKey }}" class="group block p-4 rounded-xl border border-border bg-card hover:border-primary/50 transition-colors space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-foreground">{{ __("docs/auth.installation.sections.layouts.cards.{$presetKey}.title") }}</span>
                        <vibe:badge :variant="$badgeVariant" size="xs" class="rounded-full">{{ __("docs/auth.installation.sections.layouts.cards.{$presetKey}.badge") }}</vibe:badge>
                    </div>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __("docs/auth.installation.sections.layouts.cards.{$presetKey}.desc") }}</p>
                </a>
            @endforeach
        </div>

        <div class="space-y-2 pt-1">
            <p class="text-xs text-muted-foreground leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/auth.installation.sections.layouts.config_label')) !!}
            </p>

            <vibe:highlight
                language="php"
                :title="__('docs/auth.installation.sections.layouts.config_title')"
                :code="$layoutConfigCode"
            />
        </div>
    </x-docs.ui.section>

    {{-- 3. Multi-Credential Settings --}}
    <x-docs.ui.section
        id="login-credentials"
        :title="__('docs/auth.installation.sections.credentials.title')"
        :description="__('docs/auth.installation.sections.credentials.description')"
        divider
    >
        <vibe:highlight
            language="php"
            :title="__('docs/auth.installation.sections.credentials.config_title')"
            :code="$credentialsConfigCode"
        />

        <x-docs.ui.callout variant="info" :title="__('docs/auth.installation.sections.credentials.note_title')">
            <p class="text-xs leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/auth.installation.sections.credentials.note_body')) !!}
            </p>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 4. Supporting Form Components --}}
    <x-docs.ui.section
        id="auth-components"
        :title="__('docs/auth.installation.sections.components.title')"
        :description="__('docs/auth.installation.sections.components.description')"
        divider
    >
        <vibe:preview :title="__('docs/auth.installation.sections.components.preview_title')">
            <vibe:preview.code>
<\vibe:input
    type="password"
    label="{{ __('docs/auth.installation.sections.components.password_label') }}"
    placeholder="{{ __('docs/auth.installation.sections.components.password_placeholder') }}"
    viewable
/>

<\vibe:separator text="{{ __('docs/auth.installation.sections.components.or_continue') }}" />

<\vibe:button variant="secondary" class="w-full justify-center">
    {{ __('docs/auth.installation.sections.components.continue_google') }}
</\vibe:button>
            </vibe:preview.code>
            <div class="w-full max-w-sm space-y-4">
                <vibe:input
                    type="password"
                    :label="__('docs/auth.installation.sections.components.password_label')"
                    :placeholder="__('docs/auth.installation.sections.components.password_placeholder')"
                    viewable
                />
                <vibe:separator :text="__('docs/auth.installation.sections.components.or_continue')" />
                <vibe:button variant="secondary" class="w-full justify-center">
                    {{ __('docs/auth.installation.sections.components.continue_google') }}
                </vibe:button>
            </div>
        </vibe:preview>
    </x-docs.ui.section>

    {{-- 5. CLI & Configuration Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/auth.installation.api.title')"
        :description="__('docs/auth.installation.api.desc')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-cli-options" class="text-base font-semibold text-foreground">{{ __('docs/auth.installation.api.cli_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/auth.installation.api.cli_options')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-auth-config" class="text-base font-semibold text-foreground">{{ __('docs/auth.installation.api.config_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/auth.installation.api.config_options')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
