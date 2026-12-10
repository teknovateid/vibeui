@php
    $passkeyConsoleConfig = [
        'confirmUrl' => route('password.confirm'),
        'supported' => __('docs/auth.passkey.sections.console.supported'),
        'unsupported' => __('docs/auth.passkey.sections.console.unsupported'),
        'deleteConfirm' => __('docs/auth.passkey.sections.console.delete_confirm'),
        'processing' => __('docs/auth.passkey.sections.console.processing'),
        'msgNameRequired' => __('docs/auth.passkey.sections.console.js_name_required'),
        'msgPreparing' => __('docs/auth.passkey.sections.console.js_preparing'),
        'msgModuleMissing' => __('docs/auth.passkey.sections.console.js_module_missing'),
        'msgRegistered' => __('docs/auth.passkey.sections.console.js_registered'),
        'msgRedirectConfirm' => __('docs/auth.passkey.sections.console.js_redirect_confirm'),
        'msgCancelled' => __('docs/auth.passkey.sections.console.js_cancelled'),
        'msgError' => __('docs/auth.passkey.sections.console.js_error'),
        'successPrefix' => __('docs/auth.passkey.sections.console.success_prefix'),
        'errorPrefix' => __('docs/auth.passkey.sections.console.error_prefix'),
    ];

    $passkeyClientCode = <<<'JS'
// 1. Register a new Passkey (after user password sudo verification)
async function registerPasskey(name) {
    const response = await window.VibePasskeyService.register(name);
    if (response.success) {
        console.log('Passkey registered successfully!');
    }
}

// 2. Passwordless Sign-In with Passkey
async function loginWithPasskey() {
    const response = await window.VibePasskeyService.authenticate();
    if (response.success) {
        window.location.href = '/docs';
    }
}
JS;

    $passkeyDisableEnvCode = <<<'INI'
# Disable Passkey & WebAuthn globally
PASSKEYS_ENABLED=false
INI;
@endphp

<x-docs.ui.page
    :title="__('docs/auth.passkey.seo_title')"
    :description="__('docs/auth.passkey.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.passkey.breadcrumb'), 'url' => route('docs.auth.passkey')],
    ]"
    currentRoute="docs.auth.passkey"
>
    @if (config('passkeys.enabled', true))
        @push('head')
            @vite('resources/js/vibe/passkeys.js')
        @endpush
    @endif

    <x-docs.ui.hero
        :badge="__('docs/auth.passkey.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.passkey.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.passkey.title')"
        :description="__('docs/auth.passkey.description')"
        currentRoute="docs.auth.passkey"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login" variant="primary">
                {{ __('docs/auth.passkey.actions.test_login') }} &rarr;
            </vibe:button>
            <vibe:button href="{{ route('docs.settings.security') }}" variant="secondary">
                {{ __('docs/auth.passkey.actions.security_settings') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- WebAuthn Security Notice --}}
    <x-docs.ui.callout variant="warning" :title="__('docs/auth.passkey.notice.title')">
        <ul class="list-disc list-inside space-y-1.5 text-xs leading-relaxed">
            @foreach (__('docs/auth.passkey.notice.items') as $item)
                <li>{!! \App\Support\DocsText::inline($item) !!}</li>
            @endforeach
        </ul>
    </x-docs.ui.callout>

    {{-- 1. Live Passkey Test Console --}}
    <x-docs.ui.section
        id="live-console"
        :title="__('docs/auth.passkey.sections.console.title')"
        :description="__('docs/auth.passkey.sections.console.description')"
    >
        <div
            class="p-6 rounded-2xl border border-border bg-card space-y-5 shadow-xs"
            x-data="{
                cfg: {{ \Illuminate\Support\Js::from($passkeyConsoleConfig) }},
                supported: false,
                isIpAddress: typeof window !== 'undefined' && (window.location.hostname === '127.0.0.1' || window.location.hostname === '::1'),
                localhostUrl: typeof window !== 'undefined' ? window.location.href.replace('127.0.0.1', 'localhost') : '',
                registerName: 'Device (' + (typeof navigator !== 'undefined' && navigator.userAgent.includes('Mac') ? 'Mac Touch ID' : (typeof navigator !== 'undefined' && navigator.userAgent.includes('Windows') ? 'Windows Hello' : 'Biometric')) + ')',
                loading: false,
                statusText: '',
                feedbackMessage: null,
                feedbackType: 'info',

                init() {
                    this.supported = !!(window.PublicKeyCredential && (window.VibePasskeyService?.isSupported() ?? true));
                },

                confirmPasskeyDelete(event) {
                    if (!confirm(this.cfg.deleteConfirm)) {
                        event.preventDefault();
                    }
                },

                async submitRegisterPasskey() {
                    if (!this.registerName) {
                        this.feedbackType = 'error';
                        this.feedbackMessage = this.cfg.msgNameRequired;
                        return;
                    }

                    this.loading = true;
                    this.statusText = this.cfg.msgPreparing;
                    this.feedbackMessage = null;

                    try {
                        if (!window.VibePasskeyService) {
                            throw new Error(this.cfg.msgModuleMissing);
                        }

                        const regRes = await window.VibePasskeyService.register(this.registerName || 'My Device');
                        if (regRes.success) {
                            this.feedbackType = 'success';
                            this.feedbackMessage = this.cfg.msgRegistered;
                            setTimeout(() => window.location.reload(), 2000);
                        } else if (regRes.confirmationRequired) {
                            this.statusText = this.cfg.msgRedirectConfirm;
                            window.location.href = this.cfg.confirmUrl;
                        } else {
                            this.feedbackType = 'error';
                            this.feedbackMessage = regRes.message || this.cfg.msgCancelled;
                        }
                    } catch (err) {
                        if (err?.response?.status === 423 || err?.status === 423 || err?.message?.includes('423') || err?.message?.toLowerCase().includes('password confirmation')) {
                            this.statusText = this.cfg.msgRedirectConfirm;
                            window.location.href = this.cfg.confirmUrl;
                            return;
                        }
                        this.feedbackType = 'error';
                        this.feedbackMessage = err.message || this.cfg.msgError;
                    } finally {
                        this.loading = false;
                        this.statusText = '';
                    }
                }
            }"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="p-2 rounded-lg bg-primary/10 text-primary">
                        <svg class="size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
                    </div>
                    <div>
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/auth.passkey.sections.console.sensor_title') }}</h3>
                        <p class="text-xs text-muted-foreground">{{ __('docs/auth.passkey.sections.console.sensor_subtitle') }}</p>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium" :class="supported ? 'bg-success/10 text-success' : 'bg-destructive/10 text-destructive'">
                    <span class="size-1.5 rounded-full" :class="supported ? 'bg-success' : 'bg-destructive'"></span>
                    <span x-text="supported ? cfg.supported : cfg.unsupported"></span>
                </span>
            </div>

            {{-- Warning if accessed on 127.0.0.1 --}}
            <template x-if="isIpAddress">
                <div class="p-3 rounded-xl bg-warning/10 border border-warning/20 text-xs text-warning flex items-center justify-between gap-3">
                    <span class="leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.passkey.sections.console.ip_warning')) !!}</span>
                    <a :href="localhostUrl" class="shrink-0 px-3 py-1.5 bg-warning text-white rounded-lg font-medium hover:opacity-90 transition-opacity text-xs">
                        {{ __('docs/auth.passkey.sections.console.open_localhost') }} &rarr;
                    </a>
                </div>
            </template>

            {{-- Feedback banner --}}
            <div x-show="feedbackMessage" x-cloak class="p-3.5 rounded-xl text-xs space-y-1 border" :class="feedbackType === 'success' ? 'bg-success/10 text-success border-success/20' : 'bg-destructive/10 text-destructive border-destructive/20'">
                <p class="font-semibold" x-text="feedbackType === 'success' ? cfg.successPrefix : cfg.errorPrefix"></p>
                <p x-text="feedbackMessage" class="leading-relaxed"></p>
            </div>

            @auth
                <div class="space-y-4">
                    <div class="p-3.5 rounded-xl bg-muted/40 border border-border flex items-center justify-between gap-2">
                        <div class="text-xs space-y-0.5">
                            <div class="text-muted-foreground">{{ __('docs/auth.passkey.sections.console.logged_in_as') }}</div>
                            <div class="font-semibold text-foreground">{{ auth()->user()->name }} ({{ auth()->user()->email }})</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <vibe:button type="submit" variant="secondary" size="xs">
                                {{ __('docs/auth.passkey.sections.console.logout') }}
                            </vibe:button>
                        </form>
                    </div>

                    @php
                        $userPasskeys = auth()->user()->passkeys ?? collect();
                    @endphp
                    <div class="space-y-2">
                        <h4 vibe:toc:ignore class="text-xs font-semibold text-foreground uppercase tracking-wider">
                            {{ __('docs/auth.passkey.sections.console.registered_title') }} ({{ $userPasskeys->count() }})
                        </h4>
                        @if ($userPasskeys->isEmpty())
                            <p class="text-xs text-muted-foreground italic">{{ __('docs/auth.passkey.sections.console.no_keys') }}</p>
                        @else
                            <div class="divide-y divide-border rounded-xl border border-border overflow-hidden">
                                @foreach ($userPasskeys as $key)
                                    <div class="p-3 bg-card flex items-center justify-between text-xs">
                                        <div class="space-y-0.5">
                                            <div class="font-medium text-foreground">{{ $key->name }}</div>
                                            <div class="text-[10px] text-muted-foreground">{{ __('docs/auth.passkey.sections.console.added_prefix') }} {{ $key->created_at?->diffForHumans() }}</div>
                                        </div>
                                        <form method="POST" action="/user/passkeys/{{ $key->id }}" @submit="confirmPasskeyDelete($event)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-destructive/80 hover:text-destructive text-[11px] font-medium cursor-pointer">
                                                {{ __('docs/auth.passkey.sections.console.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-border space-y-3">
                        <div>
                            <h4 vibe:toc:ignore class="text-xs font-semibold text-foreground">{{ __('docs/auth.passkey.sections.console.register_title') }}</h4>
                            <p class="text-[11px] text-muted-foreground">{{ __('docs/auth.passkey.sections.console.register_desc') }}</p>
                        </div>

                        <form @submit.prevent="submitRegisterPasskey()" class="p-3.5 rounded-xl bg-muted/30 border border-border/70 space-y-3">
                            <div class="space-y-1 max-w-sm">
                                <vibe:input
                                    type="text"
                                    :label="__('docs/auth.passkey.sections.console.device_name_label')"
                                    x-model="registerName"
                                    :placeholder="__('docs/auth.passkey.sections.console.device_name_placeholder')"
                                    required
                                />
                            </div>

                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 pt-1">
                                <span class="text-[11px] text-muted-foreground">{{ __('docs/auth.passkey.sections.console.sensor_hint') }}</span>

                                <vibe:button type="submit" :x-data="false" variant="primary" ::disabled="loading || !registerName" class="shrink-0 cursor-pointer">
                                    <span x-show="!loading">+ {{ __('docs/auth.passkey.sections.console.register_btn') }}</span>
                                    <span x-show="loading" x-cloak x-text="statusText || cfg.processing"></span>
                                </vibe:button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="space-y-3">
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.passkey.sections.console.guest_desc') }}</p>

                    <div class="p-3 rounded-xl bg-muted/50 border border-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="text-muted-foreground">{{ __('docs/auth.passkey.sections.console.demo_account_label') }} </span>
                            <code class="font-semibold text-foreground">demo@vibeui.test</code>
                            <span class="text-muted-foreground"> / {{ __('docs/auth.passkey.sections.console.demo_password_label') }} </span>
                            <code class="font-semibold text-foreground">password</code>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @if (Route::has('dev.login.demo'))
                                <form method="POST" action="{{ route('dev.login.demo') }}">
                                    @csrf
                                    <vibe:button type="submit" variant="primary" size="xs" class="cursor-pointer">
                                        {{ __('docs/auth.passkey.sections.console.login_demo_btn') }}
                                    </vibe:button>
                                </form>
                            @endif
                            <vibe:button href="/login" variant="secondary" size="xs">
                                {{ __('docs/auth.passkey.sections.console.open_login_btn') }}
                            </vibe:button>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </x-docs.ui.section>

    {{-- 2. Client-Side JavaScript Integration --}}
    <x-docs.ui.section
        id="client-integration"
        :title="__('docs/auth.passkey.sections.client.title')"
        :description="__('docs/auth.passkey.sections.client.description')"
        divider
    >
        <vibe:highlight
            language="javascript"
            :title="__('docs/auth.passkey.sections.client.code_title')"
            :code="$passkeyClientCode"
        />
    </x-docs.ui.section>

    {{-- 3. Disabling Passkeys --}}
    <x-docs.ui.section
        id="disable-passkey"
        :title="__('docs/auth.passkey.sections.disabling.title')"
        :description="__('docs/auth.passkey.sections.disabling.description')"
        divider
    >
        <div class="space-y-5">
            <div class="space-y-3 p-5 rounded-2xl border border-border bg-card shadow-xs">
                <div class="flex items-center gap-2">
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.passkey.sections.disabling.method1_badge') }}</vibe:badge>
                    <h3 vibe:toc:ignore class="font-semibold text-foreground text-sm">{{ __('docs/auth.passkey.sections.disabling.method1_title') }}</h3>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.passkey.sections.disabling.method1_desc')) !!}</p>
                <vibe:highlight
                    language="ini"
                    :title="__('docs/auth.passkey.sections.disabling.method1_code_title')"
                    :code="$passkeyDisableEnvCode"
                />
                <p class="text-xs font-medium text-foreground pt-1">{{ __('docs/auth.passkey.sections.disabling.method1_effects_title') }}</p>
                <ul class="list-disc list-inside text-xs text-muted-foreground space-y-1.5 pl-1">
                    @foreach (__('docs/auth.passkey.sections.disabling.method1_effects') as $effect)
                        <li>{!! \App\Support\DocsText::inline($effect) !!}</li>
                    @endforeach
                </ul>
            </div>

            <div class="space-y-3 p-5 rounded-2xl border border-border bg-card shadow-xs">
                <div class="flex items-center gap-2">
                    <vibe:badge variant="secondary" size="xs" class="rounded-full">{{ __('docs/auth.passkey.sections.disabling.method2_badge') }}</vibe:badge>
                    <h3 vibe:toc:ignore class="font-semibold text-foreground text-sm">{{ __('docs/auth.passkey.sections.disabling.method2_title') }}</h3>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.passkey.sections.disabling.method2_desc')) !!}</p>
                <vibe:highlight
                    language="bash"
                    :title="__('docs/auth.common.terminal')"
                    code="php artisan vibe:auth --without-passkeys"
                />
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.passkey.sections.disabling.method2_note')) !!}</p>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 4. Configuration & JS Service Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/auth.passkey.sections.api.title')"
        :description="__('docs/auth.passkey.sections.api.description')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-passkeys-config" class="text-base font-semibold text-foreground">{{ __('docs/auth.passkey.sections.api.config_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/auth.passkey.sections.api.config_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-passkeys-js" class="text-base font-semibold text-foreground">{{ __('docs/auth.passkey.sections.api.js_title') }}</h3>
                <x-docs.ui.props-table
                    mode="events"
                    :headers="__('docs/auth.passkey.sections.api.js_headers')"
                    :items="__('docs/auth.passkey.sections.api.js_methods')"
                />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
