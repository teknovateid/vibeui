<x-docs.ui.page
    :title="__('docs/auth.idle.seo_title')"
    :description="__('docs/auth.idle.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.idle.breadcrumb'), 'url' => route('docs.auth.idle')],
    ]"
    currentRoute="docs.auth.idle"
>
    <x-docs.ui.hero
        :badge="__('docs/auth.idle.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.idle.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.idle.title')"
        :description="__('docs/auth.idle.description')"
    />

    {{-- 1. Live Interactive Demo: Idle Playground --}}
    <x-docs.ui.section
        id="idle-playground"
        :title="__('docs/auth.idle.sections.demo.title')"
        :description="__('docs/auth.idle.sections.demo.description')"
    >
        <div
            class="p-6 rounded-2xl border border-border bg-card space-y-6 shadow-xs relative overflow-hidden"
            x-data="{
                configuredTimeout: 10,
                remaining: 10,
                isLocked: false,
                lastActivity: {{ Js::from(__('docs/auth.idle.sections.demo.init_label')) }},
                activityCount: 0,
                intervalId: null,
                mouseLabel: {{ Js::from(__('docs/auth.idle.sections.demo.mouse_event')) }},
                keyLabel: {{ Js::from(__('docs/auth.idle.sections.demo.key_event')) }},
                statusLocked: {{ Js::from(__('docs/auth.idle.sections.demo.status_locked')) }},
                statusWarning: {{ Js::from(__('docs/auth.idle.sections.demo.status_warning')) }},
                statusActive: {{ Js::from(__('docs/auth.idle.sections.demo.status_active')) }},
                secondsUnit: {{ Js::from(__('docs/auth.idle.sections.demo.seconds_unit')) }},

                init() {
                    this.resetTimer();
                    this.startCountdown();
                },

                startCountdown() {
                    if (this.intervalId) clearInterval(this.intervalId);
                    this.intervalId = setInterval(() => {
                        if (!this.isLocked) {
                            if (this.remaining > 0) {
                                this.remaining--;
                            } else {
                                this.isLocked = true;
                            }
                        }
                    }, 1000);
                },

                registerActivity(type) {
                    if (this.isLocked) return;
                    this.lastActivity = type + ' (' + new Date().toLocaleTimeString() + ')';
                    this.activityCount++;
                    this.remaining = this.configuredTimeout;
                },

                resetTimer() {
                    this.remaining = this.configuredTimeout;
                    this.isLocked = false;
                    this.startCountdown();
                },

                unlockSession() {
                    this.isLocked = false;
                    this.resetTimer();
                }
            }"
            @mousemove.window.debounce.300ms="registerActivity(mouseLabel)"
            @keydown.window.debounce.300ms="registerActivity(keyLabel)"
        >
            {{-- Lock screen overlay simulation --}}
            <div x-show="isLocked" x-cloak class="absolute inset-0 z-30 bg-background/90 backdrop-blur-sm flex flex-col items-center justify-center p-6 text-center">
                <div class="size-14 rounded-2xl bg-destructive/10 text-destructive flex items-center justify-center mb-3">
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z"/><circle cx="12" cy="16" r="2"/><path d="M6 10V8a6 6 0 1 1 12 0v2"/></svg>
                </div>
                <h4 class="text-base font-bold text-foreground">{{ __('docs/auth.idle.sections.demo.overlay_title') }}</h4>
                <p class="text-xs text-muted-foreground max-w-sm mt-1 mb-4">
                    {{ __('docs/auth.idle.sections.demo.overlay_desc_prefix') }}<span x-text="configuredTimeout"></span>{{ __('docs/auth.idle.sections.demo.overlay_desc_suffix') }}
                </p>
                <vibe:button type="button" variant="primary" size="sm" @click="unlockSession()" class="cursor-pointer">
                    {{ __('docs/auth.idle.sections.demo.unlock_btn') }}
                </vibe:button>
            </div>

            {{-- Top Status Bar --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-border pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="size-2.5 rounded-full" :class="isLocked ? 'bg-destructive animate-ping' : (remaining <= 3 ? 'bg-warning animate-pulse' : 'bg-success')"></span>
                        <h3 class="text-sm font-semibold text-foreground" x-text="isLocked ? statusLocked : (remaining <= 3 ? statusWarning : statusActive)"></h3>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ __('docs/auth.idle.sections.demo.remaining_label') }}
                        <strong class="text-foreground text-sm tabular-nums" x-text="remaining + ' ' + secondsUnit"></strong>
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-muted-foreground">{{ __('docs/auth.idle.sections.demo.duration_label') }}</span>
                    <div class="flex items-center gap-1.5 bg-muted p-1 rounded-lg">
                        <button type="button" @click="configuredTimeout = 5; resetTimer();" :class="configuredTimeout === 5 ? 'bg-background text-foreground font-bold shadow-2xs' : 'text-muted-foreground hover:text-foreground'" class="px-2 py-0.5 text-xs rounded transition-all cursor-pointer tabular-nums">5s</button>
                        <button type="button" @click="configuredTimeout = 10; resetTimer();" :class="configuredTimeout === 10 ? 'bg-background text-foreground font-bold shadow-2xs' : 'text-muted-foreground hover:text-foreground'" class="px-2 py-0.5 text-xs rounded transition-all cursor-pointer tabular-nums">10s</button>
                        <button type="button" @click="configuredTimeout = 20; resetTimer();" :class="configuredTimeout === 20 ? 'bg-background text-foreground font-bold shadow-2xs' : 'text-muted-foreground hover:text-foreground'" class="px-2 py-0.5 text-xs rounded transition-all cursor-pointer tabular-nums">20s</button>
                    </div>
                </div>
            </div>

            {{-- Progress Bar Countdown --}}
            <div class="space-y-1.5">
                <div class="w-full h-2.5 rounded-full bg-muted overflow-hidden">
                    <div class="h-full transition-all duration-1000 ease-linear rounded-full" :class="remaining <= 3 ? 'bg-destructive' : 'bg-primary'" :style="'width: ' + ((remaining / configuredTimeout) * 100) + '%;'"></div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-muted-foreground tabular-nums">
                    <span>{{ __('docs/auth.idle.sections.demo.start_label') }} (<span x-text="configuredTimeout"></span>s)</span>
                    <span>{{ __('docs/auth.idle.sections.demo.last_activity_label') }} <strong class="text-foreground" x-text="lastActivity"></strong></span>
                    <span>{{ __('docs/auth.idle.sections.demo.locked_label') }}</span>
                </div>
            </div>

            {{-- Activity Test Box --}}
            <div class="p-4 rounded-xl bg-muted/40 border border-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                <div class="space-y-0.5">
                    <p class="font-semibold text-foreground">{{ __('docs/auth.idle.sections.demo.hint_title') }}</p>
                    <p class="text-muted-foreground">{{ __('docs/auth.idle.sections.demo.hint_desc') }}</p>
                </div>
                <div class="px-3 py-1.5 rounded-lg bg-background border border-border font-mono text-[11px] shrink-0 tabular-nums">
                    {{ __('docs/auth.idle.sections.demo.events_label') }} <strong class="text-primary" x-text="activityCount"></strong>
                </div>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 2. Middleware Usage --}}
    <x-docs.ui.section
        id="middleware-usage"
        :title="__('docs/auth.idle.sections.middleware.title')"
        :description="__('docs/auth.idle.sections.middleware.description')"
        :divider="true"
    >
        <vibe:highlight language="php">
use Illuminate\Support\Facades\Route;

// Lock routes after 600 seconds (10 minutes) of inactivity
Route::middleware(['auth', 'idle:600'])->group(function () {
    Route::get('/settings/login-history', [LoginHistoryController::class, 'index']);
    Route::get('/finance/dashboard', [FinanceController::class, 'dashboard']);
});
        </vibe:highlight>

        <x-docs.ui.callout variant="default" :title="__('docs/auth.idle.sections.middleware.how_title')">
            <ol class="list-decimal list-inside space-y-1 text-xs leading-relaxed">
                @foreach (__('docs/auth.idle.sections.middleware.steps') as $step)
                    <li>{!! $step !!}</li>
                @endforeach
            </ol>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 3. Keep-Alive Endpoint --}}
    <x-docs.ui.section
        id="keep-alive"
        :title="__('docs/auth.idle.sections.keep_alive.title')"
        :description="__('docs/auth.idle.sections.keep_alive.description')"
        :divider="true"
    >
        <vibe:highlight language="javascript">
// idle.js sends lightweight keep-alive pings while activity is detected
fetch('/keep-alive', {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
    }
});
        </vibe:highlight>
    </x-docs.ui.section>
</x-docs.ui.page>
