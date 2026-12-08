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
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login" variant="primary" size="sm">
                {{ __('docs/auth.installation.actions.card') }} &rarr;
            </vibe:button>
            <vibe:button href="/login?layout=split" variant="secondary" size="sm">
                {{ __('docs/auth.installation.actions.split') }}
            </vibe:button>
            <vibe:button href="/login?layout=simple" variant="secondary" size="sm">
                {{ __('docs/auth.installation.actions.simple') }}
            </vibe:button>
            <vibe:button href="/register" variant="ghost" size="sm">
                {{ __('docs/auth.installation.actions.register') }}
            </vibe:button>
            <vibe:button href="/forgot-password" variant="ghost" size="sm">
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
        <vibe:highlight language="bash">
php artisan vibe:auth
        </vibe:highlight>

        <p class="text-xs text-muted-foreground">{{ __('docs/auth.installation.sections.cli.non_interactive') }}</p>

        <vibe:highlight language="bash">
php artisan vibe:auth --layout=card --login-by=email --force
        </vibe:highlight>

        <x-docs.ui.callout variant="default" :title="__('docs/auth.installation.sections.cli.generated_title')">
            <ul class="list-disc list-inside space-y-1 font-mono text-[11px] leading-relaxed">
                <li>app/Livewire/Auth/{Login, Register, ForgotPassword, ResetPassword, VerifyEmail, ConfirmPassword, TwoFactorChallenge}.php</li>
                <li>resources/views/auth/{login, register, forgot-password, reset-password, verify-email, confirm-password, two-factor-challenge}.blade.php</li>
                <li>resources/views/auth/layouts/{card, simple, split}.blade.php</li>
                <li>routes/auth.php &amp; config/vibe.php</li>
            </ul>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 2. Responsive Layouts --}}
    <x-docs.ui.section
        id="layout-presets"
        :title="__('docs/auth.installation.sections.layouts.title')"
        :description="__('docs/auth.installation.sections.layouts.description')"
        :divider="true"
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="/login?layout=card" class="group block p-4 rounded-xl border border-border bg-card hover:border-primary/50 transition-colors space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-foreground">{{ __('docs/auth.installation.sections.layouts.cards.card.title') }}</span>
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.installation.sections.layouts.cards.card.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.installation.sections.layouts.cards.card.desc') }}</p>
            </a>

            <a href="/login?layout=simple" class="group block p-4 rounded-xl border border-border bg-card hover:border-primary/50 transition-colors space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-foreground">{{ __('docs/auth.installation.sections.layouts.cards.simple.title') }}</span>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.installation.sections.layouts.cards.simple.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.installation.sections.layouts.cards.simple.desc') }}</p>
            </a>

            <a href="/login?layout=split" class="group block p-4 rounded-xl border border-border bg-card hover:border-primary/50 transition-colors space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-foreground">{{ __('docs/auth.installation.sections.layouts.cards.split.title') }}</span>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.installation.sections.layouts.cards.split.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.installation.sections.layouts.cards.split.desc') }}</p>
            </a>
        </div>

        <p class="text-xs text-muted-foreground">{!! __('docs/auth.installation.sections.layouts.config_label') !!}</p>

        <vibe:highlight language="php">
// config/vibe.php
'auth' => [
    'layout' => env('VIBE_AUTH_LAYOUT', 'card'), // 'card', 'simple', 'split'
],
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 3. Multi-Credential Settings --}}
    <x-docs.ui.section
        id="login-credentials"
        :title="__('docs/auth.installation.sections.credentials.title')"
        :description="__('docs/auth.installation.sections.credentials.description')"
        :divider="true"
    >
        <vibe:highlight language="php">
// config/vibe.php
'auth' => [
    'login_by' => env('VIBE_AUTH_LOGIN_BY', 'email'), // 'email', 'username', 'phone', 'any'
    'redirect_after_login' => '/dashboard',
    'redirect_after_logout' => '/login',
],
        </vibe:highlight>

        <x-docs.ui.callout variant="info" :title="__('docs/auth.installation.sections.credentials.note_title')">
            {!! __('docs/auth.installation.sections.credentials.note_body') !!}
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 4. Supporting Form Components --}}
    <x-docs.ui.section
        id="auth-components"
        :title="__('docs/auth.installation.sections.components.title')"
        :description="__('docs/auth.installation.sections.components.description')"
        :divider="true"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            <vibe:preview>
                <div class="w-full max-w-sm">
                    <vibe:input
                        type="password"
                        :label="__('docs/auth.installation.sections.components.password_label')"
                        :placeholder="__('docs/auth.installation.sections.components.password_placeholder')"
                        viewable
                    />
                </div>

                <vibe:preview.code>
<\vibe:input type="password" label="Password" placeholder="Enter your password..." viewable />
                </vibe:preview.code>
            </vibe:preview>

            <vibe:preview>
                <div class="w-full max-w-sm space-y-4">
                    <vibe:separator :text="__('docs/auth.installation.sections.components.or_continue')" />
                    <vibe:button variant="secondary" class="w-full justify-center">
                        {{ __('docs/auth.installation.sections.components.continue_google') }}
                    </vibe:button>
                </div>

                <vibe:preview.code>
<\vibe:separator text="Or sign in with" />
<\vibe:button variant="secondary" class="w-full justify-center">Continue with Google</\vibe:button>
                </vibe:preview.code>
            </vibe:preview>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
