@php
    $qrConfigCode = <<<'PHP'
'auth' => [
    'qr_login' => [
        'enabled' => env('VIBE_QR_LOGIN_ENABLED', true),
        'driver' => env('VIBE_QR_LOGIN_DRIVER', 'pusher'),
        'ttl' => (int) env('VIBE_QR_LOGIN_TTL', 120),
        'auto_refresh' => env('VIBE_QR_LOGIN_AUTO_REFRESH', true),
        'max_auto_refresh' => (int) env('VIBE_QR_LOGIN_MAX_AUTO_REFRESH', 0),
        'bypass_two_factor' => env('VIBE_QR_LOGIN_BYPASS_2FA', false),
    ],
],
PHP;

    $qrEnvCode = <<<'INI'
VIBE_QR_LOGIN_ENABLED=true
VIBE_QR_LOGIN_DRIVER=pusher
VIBE_QR_LOGIN_TTL=120
VIBE_QR_LOGIN_AUTO_REFRESH=true
VIBE_QR_LOGIN_MAX_AUTO_REFRESH=0

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=ap1
INI;

    $qrBackendDriverCode = <<<'PHP'
use Teknovate\VibeUi\Contracts\QrLoginDriver;
use Teknovate\VibeUi\Vibe;

// In AppServiceProvider::boot()
Vibe::qrLogin()->extend('my-socket', function ($app): QrLoginDriver {
    return new \App\Services\CustomQrDriver();
});
PHP;

    $qrFrontendDriverCode = <<<'JS'
// Register matching JS listener if not using Pusher / Reverb / Echo
window.VibeQrLogin?.registerDriver('my-socket', (config, onUpdate, onError) => {
    const ws = new WebSocket(`wss://socket.example.com/${config.channel}`);
    ws.onmessage = (event) => onUpdate(JSON.parse(event.data));
    ws.onerror = (err) => onError(err);
    return () => ws.close();
});
JS;

    $qrCliCode = <<<'BASH'
# Scaffold auth with QR Login enabled (default)
php artisan vibe:auth --with-qr-login

# Or exclude QR Login routes/UI during scaffolding
php artisan vibe:auth --without-qr-login
BASH;
@endphp

<x-docs.ui.page
    :title="__('docs/auth.qr_login.seo_title')"
    :description="__('docs/auth.qr_login.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.qr_login.breadcrumb'), 'url' => route('docs.auth.qr-login')],
    ]"
    currentRoute="docs.auth.qr-login"
>
    <x-docs.ui.hero
        :badge="__('docs/auth.qr_login.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.qr_login.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.qr_login.title')"
        :description="__('docs/auth.qr_login.description')"
        currentRoute="docs.auth.qr-login"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login?method=qrcode" variant="primary">
                {{ __('docs/auth.qr_login.actions.try_qr') }} &rarr;
            </vibe:button>
            <vibe:button href="{{ route('docs.display.qrcode') }}" variant="secondary">
                {{ __('docs/auth.qr_login.actions.qr_component') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Minimal Configuration --}}
    <x-docs.ui.section
        id="minimal-config"
        :title="__('docs/auth.qr_login.sections.config.title')"
        :description="__('docs/auth.qr_login.sections.config.description')"
    >
        <div class="space-y-5">
            <vibe:highlight
                language="php"
                :title="__('docs/auth.qr_login.sections.config.php_title')"
                :code="$qrConfigCode"
            />

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.config.env_caption')) !!}
                </p>
                <vibe:highlight
                    language="ini"
                    :title="__('docs/auth.qr_login.sections.config.env_title')"
                    :code="$qrEnvCode"
                />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 2. Swapping Transport Drivers --}}
    <x-docs.ui.section
        id="swappable-drivers"
        :title="__('docs/auth.qr_login.sections.drivers.title')"
        :description="__('docs/auth.qr_login.sections.drivers.description')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">pusher</span>
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.pusher.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.drivers.items.pusher.desc')) !!}</p>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">reverb</span>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.reverb.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.drivers.items.reverb.desc')) !!}</p>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">ably / mercure / echo</span>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.echo.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.drivers.items.echo.desc')) !!}</p>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">polling</span>
                    <vibe:badge variant="secondary" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.polling.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.drivers.items.polling.desc')) !!}</p>
            </div>
        </div>

        <div class="space-y-4 pt-2">
            <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">{{ __('docs/auth.qr_login.sections.drivers.custom_title') }}</h3>
            <div class="space-y-5">
                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.drivers.backend_caption')) !!}
                    </p>
                    <vibe:highlight
                        language="php"
                        :title="__('docs/auth.qr_login.sections.drivers.backend_title')"
                        :code="$qrBackendDriverCode"
                    />
                </div>

                <div class="space-y-2">
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        {!! \App\Support\DocsText::inline(__('docs/auth.qr_login.sections.drivers.frontend_caption')) !!}
                    </p>
                    <vibe:highlight
                        language="javascript"
                        :title="__('docs/auth.qr_login.sections.drivers.frontend_title')"
                        :code="$qrFrontendDriverCode"
                    />
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 3. Security & CLI --}}
    <x-docs.ui.section
        id="security-cli"
        :title="__('docs/auth.qr_login.sections.security.title')"
        :description="__('docs/auth.qr_login.sections.security.description')"
        divider
    >
        <vibe:highlight
            language="bash"
            :title="__('docs/auth.common.terminal')"
            :code="$qrCliCode"
        />
    </x-docs.ui.section>

    {{-- 4. Configuration & Events Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/auth.qr_login.sections.api.title')"
        :description="__('docs/auth.qr_login.sections.api.description')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-qr-config" class="text-base font-semibold text-foreground">{{ __('docs/auth.qr_login.sections.api.config_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/auth.qr_login.sections.api.config_props')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-qr-events" class="text-base font-semibold text-foreground">{{ __('docs/auth.qr_login.sections.api.events_title') }}</h3>
                <x-docs.ui.props-table mode="events" :items="__('docs/auth.qr_login.sections.api.events')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
