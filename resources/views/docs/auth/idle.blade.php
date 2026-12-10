@php
    $idleDemoConfig = [
        'initLabel' => __('docs/auth.idle.sections.demo.init_label'),
        'mouseEvent' => __('docs/auth.idle.sections.demo.mouse_event'),
        'keyEvent' => __('docs/auth.idle.sections.demo.key_event'),
        'statusLocked' => __('docs/auth.idle.sections.demo.status_locked'),
        'statusWarning' => __('docs/auth.idle.sections.demo.status_warning'),
        'statusActive' => __('docs/auth.idle.sections.demo.status_active'),
        'secondsUnit' => __('docs/auth.idle.sections.demo.seconds_unit'),
    ];

    $idleMiddlewareCode = "use Illuminate\\Support\\Facades\\Route;\n\n"
        . "// " . __('docs/auth.idle.sections.middleware.comment') . "\n"
        . "Route::middleware(['auth', 'idle:600'])->group(function () {\n"
        . "    Route::get('/settings/login-history', [LoginHistoryController::class, 'index']);\n"
        . "    Route::get('/finance/dashboard', [FinanceController::class, 'dashboard']);\n"
        . "});";

    $keepAliveCode = "// " . __('docs/auth.idle.sections.keep_alive.comment') . "\n"
        . "fetch('/keep-alive', {\n"
        . "    method: 'GET',\n"
        . "    headers: {\n"
        . "        'X-Requested-With': 'XMLHttpRequest'\n"
        . "    }\n"
        . "});";
@endphp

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
        currentRoute="docs.auth.idle"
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
                cfg: {{ \Illuminate\Support\Js::from($idleDemoConfig) }},
                configuredTimeout: 10,
                remaining: 10,
                isLocked: false,
                lastActivity: '',
                activityCount: 0,
                intervalId: null,

                init() {
                    this.lastActivity = this.cfg.initLabel;
                    this.resetTimer();
                    this.startCountdown();
                },

                destroy() {
                    if (this.intervalId) {
                        clearInterval(this.intervalId);
                        this.intervalId = null;
                    }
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

                setTimeoutOption(seconds) {
                    this.configuredTimeout = seconds;
                    this.resetTimer();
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
            @mousemove.window.debounce.300ms="registerActivity(cfg.mouseEvent)"
            @keydown.window.debounce.300ms="registerActivity(cfg.keyEvent)"
        >
            {{-- Lock screen overlay simulation --}}
            <div x-show="isLocked" x-cloak class="absolute inset-0 z-30 bg-background/90 backdrop-blur-sm flex flex-col items-center justify-center p-6 text-center">
                <div class="size-14 rounded-2xl bg-destructive/10 text-destructive flex items-center justify-center mb-3">
                    <svg class="size-7" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z"/><circle cx="12" cy="16" r="2"/><path d="M6 10V8a6 6 0 1 1 12 0v2"/></svg>
                </div>
                <h4 vibe:toc:ignore class="text-base font-bold text-foreground">{{ __('docs/auth.idle.sections.demo.overlay_title') }}</h4>
                <p class="text-xs text-muted-foreground max-w-sm mt-1 mb-4">
                    {{ __('docs/auth.idle.sections.demo.overlay_desc_prefix') }}<span x-text="configuredTimeout"></span>{{ __('docs/auth.idle.sections.demo.overlay_desc_suffix') }}
                </p>
                <vibe:button type="button" :x-data="false" variant="primary" @click="unlockSession()" class="cursor-pointer">
                    {{ __('docs/auth.idle.sections.demo.unlock_btn') }}
                </vibe:button>
            </div>

            {{-- Top Status Bar --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-border pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="size-2.5 rounded-full" :class="isLocked ? 'bg-destructive animate-ping' : (remaining <= 3 ? 'bg-warning animate-pulse' : 'bg-success')"></span>
                        <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground" x-text="isLocked ? cfg.statusLocked : (remaining <= 3 ? cfg.statusWarning : cfg.statusActive)"></h3>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ __('docs/auth.idle.sections.demo.remaining_label') }}
                        <strong class="text-foreground text-sm tabular-nums" x-text="remaining + ' ' + cfg.secondsUnit"></strong>
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-muted-foreground">{{ __('docs/auth.idle.sections.demo.duration_label') }}</span>
                    <vibe:button.group variant="surface" size="md" class="rounded-lg gap-1.5" aria-label="{{ __('docs/auth.idle.sections.demo.duration_label') }}">
                        @foreach ([5, 10, 20] as $timeoutOpt)
                            <vibe:button :x-data="false" variant="plain" size="none" @click="setTimeoutOption({{ $timeoutOpt }})" x-bind:aria-pressed="configuredTimeout === {{ $timeoutOpt }}" x-bind:class="configuredTimeout === {{ $timeoutOpt }} ? 'bg-muted text-card-foreground font-bold shadow-2xs ring-1 ring-border/60' : 'text-muted-foreground hover:text-card-foreground hover:bg-muted/50'" class="px-2 py-0.5 min-h-6 text-xs rounded transition-all tabular-nums">{{ $timeoutOpt }}s</vibe:button>
                        @endforeach
                    </vibe:button.group>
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
        divider
    >
        <div class="space-y-5">
            <vibe:highlight
                language="php"
                :title="__('docs/auth.idle.sections.middleware.code_title')"
                :code="$idleMiddlewareCode"
            />

            <x-docs.ui.callout variant="default" :title="__('docs/auth.idle.sections.middleware.how_title')">
                <ol class="list-decimal list-inside space-y-1.5 text-xs leading-relaxed">
                    @foreach (__('docs/auth.idle.sections.middleware.steps') as $step)
                        <li>{!! \App\Support\DocsText::inline($step) !!}</li>
                    @endforeach
                </ol>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- 3. Keep-Alive Endpoint --}}
    <x-docs.ui.section
        id="keep-alive"
        :title="__('docs/auth.idle.sections.keep_alive.title')"
        :description="__('docs/auth.idle.sections.keep_alive.description')"
        divider
    >
        <vibe:highlight
            language="javascript"
            :title="__('docs/auth.idle.sections.keep_alive.code_title')"
            :code="$keepAliveCode"
        />
    </x-docs.ui.section>

    {{-- 4. Headers, Attributes & Endpoints Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/auth.idle.sections.api.title')"
        :description="__('docs/auth.idle.sections.api.description')"
        divider
    >
        <div class="space-y-2.5">
            <h3 id="api-idle-headers" class="text-base font-semibold text-foreground">{{ __('docs/auth.idle.sections.api.headers_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/auth.idle.sections.api.headers_props')" />
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
