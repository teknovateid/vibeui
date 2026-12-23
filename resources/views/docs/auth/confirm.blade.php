@php
    $confirmDemoConfig = [
        'emptyMsg' => __('docs/auth.confirm.sections.page_demo.js_empty'),
        'verifiedMsg' => __('docs/auth.confirm.sections.page_demo.js_verified'),
    ];

    $confirmRoutesCode = "// " . __('docs/auth.confirm.sections.page_demo.comment_timed') . "\n"
        . "Route::get('/billing', BillingController::class)\n"
        . "    ->middleware(['auth', 'confirm:600']);\n\n"
        . "// " . __('docs/auth.confirm.sections.page_demo.comment_single') . "\n"
        . "Route::get('/security/delete-account', DeleteAccountController::class)\n"
        . "    ->middleware(['auth', 'confirm']);";

    $modalFormLabel = __('docs/auth.confirm.sections.modal_demo.field_name');
    $modalFormSave = __('docs/auth.confirm.sections.modal_demo.submit_btn');
    $modalFormCode = <<<BLADE
<vibe:form method="PUT" :action="route('users.update', \$user->id)" status="toast">
    @csrf
    <vibe:input label="{$modalFormLabel}" name="name" :value="\$user->name" />
    <vibe:button type="submit" variant="primary">{$modalFormSave}</vibe:button>
</vibe:form>
BLADE;
@endphp

<x-docs.ui.page
    :title="__('docs/auth.confirm.seo_title')"
    :description="__('docs/auth.confirm.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.confirm.breadcrumb'), 'url' => route('docs.auth.confirm')],
    ]"
    currentRoute="docs.auth.confirm"
>
    @if (config('passkeys.enabled', true))
        @push('head')
            @vite('resources/js/vibe/passkeys.js')
        @endpush
    @endif

    <x-docs.ui.hero
        :badge="__('docs/auth.confirm.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.confirm.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.confirm.title')"
        :description="__('docs/auth.confirm.description')"
        currentRoute="docs.auth.confirm"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="/confirm-password" variant="primary">
                {{ __('docs/auth.confirm.actions.try_confirm') }} &rarr;
            </vibe:button>
            <vibe:button href="{{ route('password.lock') }}" variant="secondary">
                {{ __('docs/auth.confirm.actions.lock_sudo') }}
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- Active Session Status & Demo Account Banner --}}
    <div>
        @auth
            @php
                $isConfirmed = session()->has('auth.password_confirmed_at') && (time() - session('auth.password_confirmed_at') < 10800);
            @endphp
            <div class="p-4 rounded-xl border border-border bg-card flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-muted-foreground">{{ __('docs/auth.confirm.banner.logged_in_as') }}</span>
                    <strong class="text-foreground">{{ auth()->user()->email }}</strong>
                    <vibe:badge :variant="$isConfirmed ? 'success' : 'warning'" size="xs" class="rounded-full">
                        {{ $isConfirmed ? __('docs/auth.confirm.banner.sudo_confirmed') : __('docs/auth.confirm.banner.sudo_locked') }}
                    </vibe:badge>
                </div>
                <vibe:button href="{{ route('password.lock') }}" variant="secondary" size="xs">
                    {{ __('docs/auth.confirm.banner.lock_now') }}
                </vibe:button>
            </div>
        @else
            <x-docs.ui.callout variant="info">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.confirm.banner.guest_notice')) !!}</p>
                    <div class="flex items-center gap-2 shrink-0">
                        @if (Route::has('dev.login.demo'))
                            <form method="POST" action="{{ route('dev.login.demo') }}">
                                @csrf
                                <vibe:button type="submit" variant="primary" size="xs" class="cursor-pointer">
                                    {{ __('docs/auth.confirm.banner.login_demo') }}
                                </vibe:button>
                            </form>
                        @endif
                        <vibe:button href="/login" variant="secondary" size="xs">
                            {{ __('docs/auth.confirm.banner.open_login') }}
                        </vibe:button>
                    </div>
                </div>
            </x-docs.ui.callout>
        @endauth
    </div>

    {{-- 1. Standalone Confirm Page & Interactive Preview --}}
    <x-docs.ui.section
        id="standalone-confirm"
        :title="__('docs/auth.confirm.sections.page_demo.title')"
        :description="__('docs/auth.confirm.sections.page_demo.description')"
    >
        <div class="space-y-5">
            {{-- Interactive /confirm-password Card Mock --}}
            <div class="p-6 rounded-2xl border border-border bg-card shadow-xs space-y-5 max-w-md mx-auto w-full" x-data="{
                cfg: {{ \Illuminate\Support\Js::from($confirmDemoConfig) }},
                password: '',
                loading: false,
                feedback: null,
                feedbackType: 'success',
                confirmPasskeyDemo() {
                    this.feedbackType = 'success';
                    this.feedback = this.cfg.verifiedMsg;
                },
                submitConfirm() {
                    if (!this.password.trim()) {
                        this.feedbackType = 'error';
                        this.feedback = this.cfg.emptyMsg;
                        return;
                    }
                    this.loading = true;
                    this.feedback = null;
                    setTimeout(() => {
                        this.loading = false;
                        this.feedbackType = 'success';
                        this.feedback = this.cfg.verifiedMsg;
                    }, 500);
                }
            }">
                <div class="flex items-center gap-3 pb-3 border-b border-border">
                    <div class="size-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        <svg class="size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 16c0-2.828 0-4.243.879-5.121C3.757 10 5.172 10 8 10h8c2.828 0 4.243 0 5.121.879C22 11.757 22 13.172 22 16c0 2.828 0 4.243-.879 5.121C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.879C2 20.243 2 18.828 2 16Z"/><circle cx="12" cy="16" r="2"/><path d="M6 10V8a6 6 0 1 1 12 0v2"/></svg>
                    </div>
                    <div>
                        <h3 vibe:toc:ignore class="text-sm font-bold text-foreground">{{ __('docs/auth.confirm.sections.page_demo.card_title') }}</h3>
                        <p class="text-[11px] text-muted-foreground">{{ __('docs/auth.confirm.sections.page_demo.card_subtitle') }}</p>
                    </div>
                </div>

                <p class="text-xs text-muted-foreground leading-relaxed">{{ __('docs/auth.confirm.sections.page_demo.card_notice') }}</p>

                <div x-show="feedback" x-cloak class="p-3 rounded-xl text-xs border" :class="feedbackType === 'success' ? 'bg-success/10 text-success border-success/20' : 'bg-destructive/10 text-destructive border-destructive/20'" x-text="feedback"></div>

                @if (config('passkeys.enabled', true))
                    <vibe:button type="button" :x-data="false" variant="secondary" class="w-full justify-center cursor-pointer" @click="confirmPasskeyDemo()">
                        <svg class="size-4 text-primary shrink-0 mr-1.5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/></svg>
                        {{ __('docs/auth.confirm.sections.page_demo.with_passkey') }}
                    </vibe:button>

                    <vibe:separator :text="__('docs/auth.confirm.sections.page_demo.or_password')" />
                @endif

                <form @submit.prevent="submitConfirm()" class="space-y-4">
                    <vibe:input
                        type="password"
                        :label="__('docs/auth.confirm.sections.page_demo.password_label')"
                        x-model="password"
                        placeholder="••••••••"
                        :description="__('docs/auth.confirm.sections.page_demo.password_hint')"
                        viewable
                    />
                    <vibe:button type="submit" :x-data="false" variant="primary" class="w-full justify-center cursor-pointer" ::disabled="loading">
                        <span x-show="!loading">{{ __('docs/auth.confirm.sections.page_demo.confirm_btn') }}</span>
                        <span x-show="loading" x-cloak>{{ __('docs/auth.confirm.sections.page_demo.verifying') }}</span>
                    </vibe:button>
                </form>
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.confirm.sections.page_demo.routes_title')) !!}</p>
                <vibe:highlight
                    language="php"
                    :title="__('docs/auth.confirm.sections.page_demo.code_title')"
                    :code="$confirmRoutesCode"
                />
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 2. Inline Modal & Sheet Interception in <vibe:form> --}}
    <x-docs.ui.section
        id="inline-form-interception"
        :title="__('docs/auth.confirm.sections.modal_demo.title')"
        :description="__('docs/auth.confirm.sections.modal_demo.description')"
        divider
    >
        <div class="space-y-5">
            <div class="p-6 rounded-2xl border border-border bg-card shadow-xs space-y-5 max-w-xl mx-auto w-full">
                <div class="flex items-start justify-between gap-2 pb-3 border-b border-border">
                    <div>
                        <h3 vibe:toc:ignore class="text-sm font-bold text-foreground">{{ __('docs/auth.confirm.sections.modal_demo.demo_title') }}</h3>
                        <p class="text-xs text-muted-foreground">{{ __('docs/auth.confirm.sections.modal_demo.demo_subtitle') }}</p>
                    </div>
                    <vibe:badge variant="warning" size="xs" class="rounded-full shrink-0">{{ __('docs/auth.confirm.sections.modal_demo.demo_badge') }}</vibe:badge>
                </div>

                <vibe:form
                    method="PUT"
                    :action="route('docs.auth.confirm.demo_update', ['id' => 42])"
                    status="toast"
                    class="space-y-4"
                >
                    <vibe:input
                        :label="__('docs/auth.confirm.sections.modal_demo.field_name')"
                        name="name"
                        value="Fahril Vibe UI"
                        required
                    />
                    <vibe:input
                        type="email"
                        :label="__('docs/auth.confirm.sections.modal_demo.field_email')"
                        name="email"
                        value="demo@vibeui.test"
                        required
                    />
                    <vibe:textarea
                        :label="__('docs/auth.confirm.sections.modal_demo.field_notes')"
                        name="notes"
                        rows="2"
                    >{{ __('docs/auth.confirm.sections.modal_demo.field_notes_default') }}</vibe:textarea>

                    <div class="pt-1">
                        <vibe:button type="submit" variant="primary" class="cursor-pointer">
                            {{ __('docs/auth.confirm.sections.modal_demo.submit_btn') }}
                        </vibe:button>
                    </div>
                </vibe:form>
            </div>

            <div class="space-y-2">
                <p class="text-xs text-muted-foreground leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/auth.confirm.sections.modal_demo.blade_caption')) !!}
                </p>
                <vibe:highlight
                    language="blade"
                    :title="__('docs/auth.confirm.sections.modal_demo.blade_title')"
                    :code="$modalFormCode"
                />
            </div>

            <x-docs.ui.callout variant="info" :title="__('docs/auth.confirm.sections.modal_demo.tip_title')">
                <p class="text-xs leading-relaxed">
                    {!! \App\Support\DocsText::inline(__('docs/auth.confirm.sections.modal_demo.tip_body')) !!}
                </p>
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    {{-- 3. Operation Modes --}}
    <x-docs.ui.section
        id="operation-modes"
        :title="__('docs/auth.confirm.sections.modes.title')"
        :description="__('docs/auth.confirm.sections.modes.description')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-5 rounded-2xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <code class="text-xs font-bold font-mono text-primary">confirm:{seconds}</code>
                    <vibe:badge variant="primary" size="xs" class="rounded-full">{{ __('docs/auth.confirm.sections.modes.timed.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.confirm.sections.modes.timed.desc')) !!}</p>
            </div>

            <div class="p-5 rounded-2xl border border-border bg-card space-y-2">
                <div class="flex items-center justify-between">
                    <code class="text-xs font-bold font-mono text-foreground">confirm</code>
                    <vibe:badge variant="outline" size="xs" class="rounded-full">{{ __('docs/auth.confirm.sections.modes.single.badge') }}</vibe:badge>
                </div>
                <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline(__('docs/auth.confirm.sections.modes.single.desc')) !!}</p>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 4. Route Parameters --}}
    <x-docs.ui.section
        id="route-parameters"
        :title="__('docs/auth.confirm.sections.params.title')"
        :description="__('docs/auth.confirm.sections.params.description')"
        divider
    >
        <x-docs.ui.callout variant="warning" :title="__('docs/auth.confirm.sections.params.box_title')">
            <p class="text-xs leading-relaxed">
                {!! \App\Support\DocsText::inline(__('docs/auth.confirm.sections.params.box_body')) !!}
            </p>
        </x-docs.ui.callout>
    </x-docs.ui.section>

    {{-- 5. Passkey Sudo Mode --}}
    <x-docs.ui.section
        id="passkey-sudo"
        :title="__('docs/auth.confirm.sections.passkey_sudo.title')"
        :description="__('docs/auth.confirm.sections.passkey_sudo.description')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach (__('docs/auth.confirm.sections.passkey_sudo.steps') as $index => $step)
                <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                    <div class="size-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-xs font-bold tabular-nums">{{ $index + 1 }}</div>
                    <h4 vibe:toc:ignore class="text-xs font-bold text-foreground">{{ $step['title'] }}</h4>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline($step['desc']) !!}</p>
                </div>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 6. API & Props Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/auth.confirm.sections.props.title')"
        :description="__('docs/auth.confirm.sections.props.description')"
        divider
    >
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="api-form-sudo" class="text-base font-semibold text-foreground">{{ __('docs/auth.confirm.sections.props.form_title') }}</h3>
                <x-docs.ui.props-table :items="__('docs/auth.confirm.sections.props.items')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="api-confirm-middleware" class="text-base font-semibold text-foreground">{{ __('docs/auth.confirm.sections.props.middleware_title') }}</h3>
                <x-docs.ui.props-table
                    mode="events"
                    :headers="__('docs/auth.confirm.sections.props.middleware_headers')"
                    :items="__('docs/auth.confirm.sections.props.middleware_items')"
                />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
