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
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/login?method=qrcode" variant="primary" size="sm">
                {{ __('docs/auth.qr_login.actions.try_qr') }} &rarr;
            </vibe:button>
            <vibe:button href="{{ route('docs.display.qrcode') }}" variant="secondary" size="sm">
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
        <vibe:highlight language="php" class="rounded-xl overflow-hidden text-xs">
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
        </vibe:highlight>

        <div class="space-y-2 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{!! __('docs/auth.qr_login.sections.config.env_title') !!}</h3>
            <vibe:highlight language="env" class="rounded-xl overflow-hidden text-xs">
VIBE_QR_LOGIN_ENABLED=true
VIBE_QR_LOGIN_DRIVER=pusher
VIBE_QR_LOGIN_TTL=120
VIBE_QR_LOGIN_AUTO_REFRESH=true
VIBE_QR_LOGIN_MAX_AUTO_REFRESH=0

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=ap1
            </vibe:highlight>
        </div>
    </x-docs.ui.section>

    {{-- 2. Swapping Transport Drivers --}}
    <x-docs.ui.section
        id="swappable-drivers"
        :title="__('docs/auth.qr_login.sections.drivers.title')"
        :description="__('docs/auth.qr_login.sections.drivers.description')"
        :divider="true"
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">pusher</span>
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.pusher.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! __('docs/auth.qr_login.sections.drivers.items.pusher.desc') !!}</p>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">reverb</span>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.reverb.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! __('docs/auth.qr_login.sections.drivers.items.reverb.desc') !!}</p>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">ably / mercure / echo</span>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.echo.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! __('docs/auth.qr_login.sections.drivers.items.echo.desc') !!}</p>
            </div>

            <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-foreground font-mono">polling</span>
                    <vibe:badge variant="secondary" size="xs" class="rounded-full">{{ __('docs/auth.qr_login.sections.drivers.items.polling.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! __('docs/auth.qr_login.sections.drivers.items.polling.desc') !!}</p>
            </div>
        </div>

        <div class="space-y-3 pt-2">
            <h3 class="text-sm font-semibold text-foreground">{{ __('docs/auth.qr_login.sections.drivers.custom_title') }}</h3>
            <vibe:highlight language="php" class="rounded-xl overflow-hidden text-xs">
use Teknovate\VibeUi\Contracts\QrLoginDriver;
use Teknovate\VibeUi\Vibe;

// In AppServiceProvider::boot()
Vibe::qrLogin()->extend('my-socket', function ($app): QrLoginDriver {
    return new \App\Services\CustomQrDriver();
});
            </vibe:highlight>

            <vibe:highlight language="javascript" class="rounded-xl overflow-hidden text-xs">
// Register matching JS listener if not using pusher / Reverb / Echo
window.VibeQrLogin?.registerDriver('my-socket', (config, onUpdate, onError) => {
    const ws = new WebSocket(`wss://socket.example.com/${config.channel}`);
    ws.onmessage = (event) => onUpdate(JSON.parse(event.data));
    ws.onerror = (err) => onError(err);
    return () => ws.close();
});
            </vibe:highlight>
        </div>
    </x-docs.ui.section>

    {{-- 3. Security & CLI --}}
    <x-docs.ui.section
        id="security-cli"
        :title="__('docs/auth.qr_login.sections.security.title')"
        :description="__('docs/auth.qr_login.sections.security.description')"
        :divider="true"
    >
        <vibe:highlight language="bash" class="rounded-xl overflow-hidden text-xs">
# Scaffold auth with QR Login enabled (default)
php artisan vibe:auth --with-qr-login

# Or exclude QR Login routes/UI during scaffolding
php artisan vibe:auth --without-qr-login
        </vibe:highlight>
    </x-docs.ui.section>
</x-docs.ui.page>
