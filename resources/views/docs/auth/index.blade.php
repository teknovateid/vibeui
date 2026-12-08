<x-docs.ui.page
    :title="__('docs/auth.index.seo_title')"
    :description="__('docs/auth.index.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.index.breadcrumb'), 'url' => route('docs.auth.index')],
    ]"
    currentRoute="docs.auth.index"
>
    <x-docs.ui.hero
        :badge="__('docs/auth.index.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.index.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.index.title')"
        :description="__('docs/auth.index.description')"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login" variant="primary" size="sm">
                {{ __('docs/auth.index.actions.login_card') }} &rarr;
            </vibe:button>
            <vibe:button href="/login?layout=split" variant="secondary" size="sm">
                {{ __('docs/auth.index.actions.login_split') }}
            </vibe:button>
            <vibe:button href="/login?layout=simple" variant="secondary" size="sm">
                {{ __('docs/auth.index.actions.login_simple') }}
            </vibe:button>
            <vibe:button href="/register" variant="ghost" size="sm">
                {{ __('docs/auth.index.actions.register') }}
            </vibe:button>
            <vibe:button href="/forgot-password" variant="ghost" size="sm">
                {{ __('docs/auth.index.actions.forgot') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Authentication Module Map --}}
    <x-docs.ui.section
        id="module-map"
        :title="__('docs/auth.index.sections.modules.title')"
        :description="__('docs/auth.index.sections.modules.description')"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('docs.auth.installation') }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="p-2.5 rounded-xl bg-primary/10 text-primary">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.modules.cards.installation.badge') }}</vibe:badge>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">{{ __('docs/auth.index.sections.modules.cards.installation.title') }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.index.sections.modules.cards.installation.desc') }}</p>
                </div>
                <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                    <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </div>
            </a>

            <a href="{{ route('docs.auth.confirm') }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="p-2.5 rounded-xl bg-warning/10 text-warning">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z"/><circle cx="12" cy="16" r="2"/><path d="M6 10V8a6 6 0 1 1 12 0v2"/></svg>
                    </div>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.modules.cards.confirm.badge') }}</vibe:badge>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">{{ __('docs/auth.index.sections.modules.cards.confirm.title') }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.index.sections.modules.cards.confirm.desc') }}</p>
                </div>
                <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                    <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </div>
            </a>

            <a href="{{ route('docs.auth.idle') }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="p-2.5 rounded-xl bg-info/10 text-info">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.modules.cards.idle.badge') }}</vibe:badge>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">{{ __('docs/auth.index.sections.modules.cards.idle.title') }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.index.sections.modules.cards.idle.desc') }}</p>
                </div>
                <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                    <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </div>
            </a>

            <a href="{{ route('docs.auth.two-factor') }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="p-2.5 rounded-xl bg-success/10 text-success">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>
                    </div>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.modules.cards.two_factor.badge') }}</vibe:badge>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">{{ __('docs/auth.index.sections.modules.cards.two_factor.title') }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.index.sections.modules.cards.two_factor.desc') }}</p>
                </div>
                <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                    <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </div>
            </a>

            <a href="{{ route('docs.auth.passkey') }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="p-2.5 rounded-xl bg-secondary text-secondary-foreground">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
                    </div>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.modules.cards.passkey.badge') }}</vibe:badge>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">{{ __('docs/auth.index.sections.modules.cards.passkey.title') }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.index.sections.modules.cards.passkey.desc') }}</p>
                </div>
                <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                    <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </div>
            </a>

            <a href="{{ route('docs.auth.qr-login') }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="p-2.5 rounded-xl bg-primary/10 text-primary">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                    </div>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.modules.cards.qr_login.badge') }}</vibe:badge>
                </div>
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">{{ __('docs/auth.index.sections.modules.cards.qr_login.title') }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.index.sections.modules.cards.qr_login.desc') }}</p>
                </div>
                <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                    <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                    <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                </div>
            </a>
        </div>
    </x-docs.ui.section>

    {{-- 2. Layered Security Lifecycle --}}
    <x-docs.ui.section
        id="security-lifecycle"
        :title="__('docs/auth.index.sections.flow.title')"
        :description="__('docs/auth.index.sections.flow.description')"
        :divider="true"
    >
        <div class="p-6 rounded-2xl border border-border bg-card shadow-xs">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                @foreach (__('docs/auth.index.sections.flow.steps') as $index => $step)
                    <div class="p-4 rounded-xl bg-muted/40 border border-border space-y-2 relative">
                        <div class="size-7 rounded-lg {{ $index === 3 ? 'bg-warning/15 text-warning' : ($index === 2 ? 'bg-info/15 text-info' : ($index === 1 ? 'bg-success/15 text-success' : 'bg-primary text-primary-foreground')) }} flex items-center justify-center text-xs font-bold tabular-nums">
                            {{ $index + 1 }}
                        </div>
                        <h4 class="text-xs font-bold text-foreground">{{ $step['title'] }}</h4>
                        <p class="text-[11px] text-muted-foreground leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 3. Feature & Capability Matrix --}}
    <x-docs.ui.section
        id="feature-matrix"
        :title="__('docs/auth.index.sections.matrix.title')"
        :description="__('docs/auth.index.sections.matrix.description')"
        :divider="true"
    >
        <vibe:table>
            <vibe:table.header>
                @foreach (__('docs/auth.index.sections.matrix.headers') as $heading)
                    <vibe:table.column>{{ $heading }}</vibe:table.column>
                @endforeach
            </vibe:table.header>
            <vibe:table.rows>
                @foreach (__('docs/auth.index.sections.matrix.rows') as $row)
                    <vibe:table.row>
                        <vibe:table.cell class="font-medium text-foreground whitespace-nowrap">{{ $row[0] }}</vibe:table.cell>
                        <vibe:table.cell class="font-mono text-xs text-muted-foreground whitespace-nowrap">{{ $row[1] }}</vibe:table.cell>
                        <vibe:table.cell class="text-muted-foreground">{{ $row[2] }}</vibe:table.cell>
                        <vibe:table.cell>
                            <vibe:badge variant="success" size="xs" class="rounded-full">{{ $row[3] }}</vibe:badge>
                        </vibe:table.cell>
                    </vibe:table.row>
                @endforeach
            </vibe:table.rows>
        </vibe:table>
    </x-docs.ui.section>

    {{-- 4. Scaffolded File Architecture --}}
    <x-docs.ui.section
        id="file-architecture"
        :title="__('docs/auth.index.sections.files.title')"
        :description="__('docs/auth.index.sections.files.description')"
        :divider="true"
    >
        <vibe:highlight language="text">
app/Livewire/Auth/
├── Login.php                 (Email/Username/Phone + Passkey + QR Login triggers)
├── Register.php              (Validation, dynamic identifier, auto-login)
├── ForgotPassword.php        (Signed reset link dispatch)
├── ResetPassword.php         (Token verification + password update)
├── ConfirmPassword.php       (Dual Password / WebAuthn Sudo UI)
├── VerifyEmail.php           (Resend notice & email verification prompt)
└── TwoFactorChallenge.php    (6-digit TOTP token & emergency recovery input)

resources/views/auth/
├── layouts/{card,simple,split}.blade.php
├── login.blade.php, register.blade.php, confirm-password.blade.php
├── forgot-password.blade.php, reset-password.blade.php
├── verify-email.blade.php, two-factor-challenge.blade.php
└── qr-login-approve.blade.php

routes/auth.php               (Named routes, confirm, idle, passkeys, qr-login)
config/{vibe,passkeys}.php    (Auth layout presets, identifier, TTL & passkey flags)
        </vibe:highlight>
    </x-docs.ui.section>

    {{-- 5. Quick Start --}}
    <x-docs.ui.section
        id="quick-start"
        :title="__('docs/auth.index.sections.quickstart.title')"
        :description="__('docs/auth.index.sections.quickstart.description')"
        :divider="true"
    >
        <div class="space-y-4">
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-foreground">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.quickstart.step1_badge') }}</vibe:badge>
                    <span>{{ __('docs/auth.index.sections.quickstart.step1_title') }}</span>
                </div>
                <vibe:highlight language="bash">
php artisan vibe:auth
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-foreground">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.quickstart.step2_badge') }}</vibe:badge>
                    <span>{{ __('docs/auth.index.sections.quickstart.step2_title') }}</span>
                </div>
                <vibe:highlight language="bash">
# Choose Login Identifier: email | username | phone | any
# Choose Default Auth Layout: card | simple | split
                </vibe:highlight>
            </div>

            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-foreground">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.quickstart.step3_badge') }}</vibe:badge>
                    <span>{{ __('docs/auth.index.sections.quickstart.step3_title') }}</span>
                </div>
                <vibe:highlight language="bash">
php artisan migrate
                </vibe:highlight>
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
