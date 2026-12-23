@php
    $modules = [
        [
            'key' => 'installation',
            'route' => 'docs.auth.installation',
            'iconBg' => 'bg-primary/10 text-primary',
            'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/>',
        ],
        [
            'key' => 'confirm',
            'route' => 'docs.auth.confirm',
            'iconBg' => 'bg-warning/10 text-warning',
            'icon' => '<path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z"/><circle cx="12" cy="16" r="2"/><path d="M6 10V8a6 6 0 1 1 12 0v2"/>',
        ],
        [
            'key' => 'idle',
            'route' => 'docs.auth.idle',
            'iconBg' => 'bg-info/10 text-info',
            'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        ],
        [
            'key' => 'two_factor',
            'route' => 'docs.auth.two-factor',
            'iconBg' => 'bg-success/10 text-success',
            'icon' => '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
        ],
        [
            'key' => 'passkey',
            'route' => 'docs.auth.passkey',
            'iconBg' => 'bg-secondary text-secondary-foreground',
            'icon' => '<path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>',
        ],
        [
            'key' => 'qr_login',
            'route' => 'docs.auth.qr-login',
            'iconBg' => 'bg-primary/10 text-primary',
            'icon' => '<rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/>',
        ],
    ];

    $fileTree = implode("\n", [
        'app/Livewire/Auth/',
        '├── Concerns/AuthenticatesUsers.php  (' . __('docs/auth.index.sections.files.comments.concerns') . ')',
        '├── Login.php                          (' . __('docs/auth.index.sections.files.comments.login') . ')',
        '├── Register.php                       (' . __('docs/auth.index.sections.files.comments.register') . ')',
        '├── ForgotPassword.php                 (' . __('docs/auth.index.sections.files.comments.forgot') . ')',
        '├── ResetPassword.php                  (' . __('docs/auth.index.sections.files.comments.reset') . ')',
        '├── ConfirmPassword.php                (' . __('docs/auth.index.sections.files.comments.confirm') . ')',
        '├── VerifyEmail.php                    (' . __('docs/auth.index.sections.files.comments.verify') . ')',
        '├── TwoFactorChallenge.php             (' . __('docs/auth.index.sections.files.comments.two_factor') . ')',
        '└── QrApprove.php                      (' . __('docs/auth.index.sections.files.comments.qr_approve') . ')',
        '',
        'resources/views/auth/',
        '├── layouts/{card,simple,split}.blade.php',
        '├── login.blade.php, register.blade.php, confirm-password.blade.php',
        '├── forgot-password.blade.php, reset-password.blade.php',
        '├── verify-email.blade.php, two-factor-challenge.blade.php',
        '└── qr-approve.blade.php',
        '',
        'routes/auth.php                        (' . __('docs/auth.index.sections.files.comments.routes') . ')',
        'config/{vibe,passkeys}.php             (' . __('docs/auth.index.sections.files.comments.config') . ')',
    ]);
@endphp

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
        currentRoute="docs.auth.index"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login" variant="primary">
                {{ __('docs/auth.index.actions.login_card') }} &rarr;
            </vibe:button>
            <vibe:button href="/login?layout=split" variant="secondary">
                {{ __('docs/auth.index.actions.login_split') }}
            </vibe:button>
            <vibe:button href="/login?layout=simple" variant="secondary">
                {{ __('docs/auth.index.actions.login_simple') }}
            </vibe:button>
            <vibe:button href="/register" variant="secondary">
                {{ __('docs/auth.index.actions.register') }}
            </vibe:button>
            <vibe:button href="/forgot-password" variant="secondary">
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
            @foreach ($modules as $module)
                <a href="{{ route($module['route']) }}" class="group block p-5 rounded-2xl border border-border bg-card hover:border-primary/50 transition-all shadow-2xs hover:shadow-xs space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="p-2.5 rounded-xl {{ $module['iconBg'] }}">
                            <svg class="size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">{!! $module['icon'] !!}</svg>
                        </div>
                        <vibe:badge variant="outline" size="xs" class="rounded-full">
                            {{ __("docs/auth.index.sections.modules.cards.{$module['key']}.badge") }}
                        </vibe:badge>
                    </div>
                    <div class="space-y-1">
                        <h3 vibe:toc:ignore class="text-sm font-bold text-foreground group-hover:text-primary transition-colors">
                            {{ __("docs/auth.index.sections.modules.cards.{$module['key']}.title") }}
                        </h3>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {!! \App\Support\DocsText::inline(__("docs/auth.index.sections.modules.cards.{$module['key']}.desc")) !!}
                        </p>
                    </div>
                    <div class="text-[11px] font-semibold text-primary inline-flex items-center gap-1 pt-1">
                        <span>{{ __('docs/auth.index.sections.modules.explore') }}</span>
                        <span class="group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 2. Layered Security Lifecycle --}}
    <x-docs.ui.section
        id="security-lifecycle"
        :title="__('docs/auth.index.sections.flow.title')"
        :description="__('docs/auth.index.sections.flow.description')"
        divider
    >
        <div class="p-6 rounded-2xl border border-border bg-card shadow-xs">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                @foreach (__('docs/auth.index.sections.flow.steps') as $index => $step)
                    <div class="p-4 rounded-xl bg-muted/40 border border-border space-y-2 relative">
                        <div class="size-7 rounded-lg {{ $index === 3 ? 'bg-warning/15 text-warning' : ($index === 2 ? 'bg-info/15 text-info' : ($index === 1 ? 'bg-success/15 text-success' : 'bg-primary text-primary-foreground')) }} flex items-center justify-center text-xs font-bold tabular-nums">
                            {{ $index + 1 }}
                        </div>
                        <h4 vibe:toc:ignore class="text-xs font-bold text-foreground">{{ $step['title'] }}</h4>
                        <p class="text-[11px] text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline($step['desc']) !!}</p>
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
        divider
    >
        <x-docs.ui.props-table
            :headers="__('docs/auth.index.sections.matrix.headers')"
            :items="__('docs/auth.index.sections.matrix.rows')"
        />
    </x-docs.ui.section>

    {{-- 4. Scaffolded File Architecture --}}
    <x-docs.ui.section
        id="file-architecture"
        :title="__('docs/auth.index.sections.files.title')"
        :description="__('docs/auth.index.sections.files.description')"
        divider
    >
        <vibe:highlight
            language="plaintext"
            :title="__('docs/auth.index.sections.files.tree_title')"
            :code="$fileTree"
        />
    </x-docs.ui.section>

    {{-- 5. Quick Start --}}
    <x-docs.ui.section
        id="quick-start"
        :title="__('docs/auth.index.sections.quickstart.title')"
        :description="__('docs/auth.index.sections.quickstart.description')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-foreground">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.quickstart.step1_badge') }}</vibe:badge>
                    <span>{{ __('docs/auth.index.sections.quickstart.step1_title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.index.sections.quickstart.step1_caption')) !!}</p>
                <vibe:highlight
                    language="bash"
                    :title="__('docs/auth.common.terminal')"
                    code="php artisan vibe:auth"
                />
            </div>

            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-foreground">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.quickstart.step2_badge') }}</vibe:badge>
                    <span>{{ __('docs/auth.index.sections.quickstart.step2_title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.index.sections.quickstart.step2_caption')) !!}</p>
                <vibe:highlight
                    language="bash"
                    :title="__('docs/auth.common.terminal')"
                    code="php artisan vibe:auth --layout=card --login-by=email"
                />
            </div>

            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-semibold text-foreground">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.index.sections.quickstart.step3_badge') }}</vibe:badge>
                    <span>{{ __('docs/auth.index.sections.quickstart.step3_title') }}</span>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.index.sections.quickstart.step3_caption')) !!}</p>
                <vibe:highlight
                    language="bash"
                    :title="__('docs/auth.common.terminal')"
                    code="php artisan migrate"
                />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
