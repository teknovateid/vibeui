@php
    $twoFactorDemoConfig = [
        'successPrefix' => __('docs/auth.two_factor.sections.demo.success_prefix'),
        'errorPrefix' => __('docs/auth.two_factor.sections.demo.error_prefix'),
        'msgIncomplete' => __('docs/auth.two_factor.sections.demo.js_incomplete'),
        'msgVerified' => __('docs/auth.two_factor.sections.demo.js_verified'),
        'msgCopiedCodes' => __('docs/auth.two_factor.sections.demo.js_copied_codes'),
        'copiedLabel' => __('docs/auth.two_factor.sections.demo.copied'),
        'copySecretLabel' => __('docs/auth.two_factor.sections.demo.copy_secret'),
    ];

    $otpChallengeCode = "{{-- " . __('docs/auth.two_factor.sections.otp_syntax.code_comment') . " --}}\n"
        . "<form wire:submit=\"challenge\" class=\"space-y-5\">\n"
        . "    <vibe:input.otp\n"
        . "        id=\"two-factor-otp\"\n"
        . "        name=\"code\"\n"
        . "        length=\"6\"\n"
        . "        wire:model=\"code\"\n"
        . "        auto-submit\n"
        . "    />\n\n"
        . "    <vibe:button type=\"submit\" variant=\"primary\" class=\"w-full justify-center\" wire:target=\"challenge\" loading>\n"
        . "        " . __('docs/auth.two_factor.sections.otp_syntax.code_submit') . "\n"
        . "    </vibe:button>\n"
        . "</form>";
@endphp

<x-docs.ui.page
    :title="__('docs/auth.two_factor.seo_title')"
    :description="__('docs/auth.two_factor.seo_description')"
    :breadcrumbs="[
        ['name' => __('docs/auth.common.home'), 'url' => '/'],
        ['name' => __('docs/auth.common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/auth.common.auth'), 'url' => route('docs.auth.index')],
        ['name' => __('docs/auth.two_factor.breadcrumb'), 'url' => route('docs.auth.two-factor')],
    ]"
    currentRoute="docs.auth.two-factor"
>
    <x-docs.ui.hero
        :badge="__('docs/auth.two_factor.badge')"
        badgeVariant="primary"
        :secondaryBadge="__('docs/auth.two_factor.secondary_badge')"
        :group="__('docs/auth.common.group')"
        :title="__('docs/auth.two_factor.title')"
        :description="__('docs/auth.two_factor.description')"
        currentRoute="docs.auth.two-factor"
    >
        <div class="flex flex-wrap items-center gap-2">
            <vibe:button href="{{ route('docs.settings.security') }}" variant="secondary">
                {{ __('docs/auth.two_factor.actions.security_settings') }} &rarr;
            </vibe:button>
        </div>
    </x-docs.ui.hero>

    {{-- 1. Live Interactive Demo: 2FA Setup Simulator --}}
    <x-docs.ui.section
        id="demo-2fa"
        :title="__('docs/auth.two_factor.sections.demo.title')"
        :description="__('docs/auth.two_factor.sections.demo.description')"
    >
        <div
            class="p-6 rounded-2xl border border-border bg-card space-y-6 shadow-xs"
            x-data="{
                cfg: {{ \Illuminate\Support\Js::from($twoFactorDemoConfig) }},
                step: 1,
                secretKey: 'JBSWY3DPEHPK3PXP',
                copiedSecret: false,
                loading: false,
                feedback: null,
                feedbackType: 'info',
                otpCode: '',
                recoveryCodes: [
                    'a8f9-4b21-9c3e',
                    '7e12-88f0-1a2b',
                    'd345-6671-889a',
                    '991c-2234-55ff',
                    '12ab-99ef-8833',
                    'ff23-7744-11cc',
                    '44bb-6611-9988',
                    '33aa-11ff-7722'
                ],

                copySecret() {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(this.secretKey);
                    }
                    this.copiedSecret = true;
                    setTimeout(() => { this.copiedSecret = false; }, 2000);
                },

                verifyOtp() {
                    const hidden = document.getElementById('demo-2fa-otp');
                    const code = this.otpCode || (hidden ? hidden.value : '');
                    if (!code || code.length < 6) {
                        this.feedbackType = 'error';
                        this.feedback = this.cfg.msgIncomplete;
                        return;
                    }

                    this.loading = true;
                    this.feedback = null;

                    setTimeout(() => {
                        this.loading = false;
                        this.step = 2;
                        this.feedbackType = 'success';
                        this.feedback = this.cfg.msgVerified;
                    }, 800);
                },

                copyRecoveryCodes() {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(this.recoveryCodes.join('\n'));
                    }
                    this.feedbackType = 'success';
                    this.feedback = this.cfg.msgCopiedCodes;
                },

                finishSetup() {
                    this.step = 3;
                },

                resetDemo() {
                    this.step = 1;
                    this.otpCode = '';
                    this.feedback = null;
                    const hidden = document.getElementById('demo-2fa-otp');
                    if (hidden) {
                        hidden.value = '';
                        hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                }
            }"
        >
            {{-- Status Steps Header --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-border pb-4">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full" :class="step === 3 ? 'bg-success' : 'bg-primary animate-pulse'"></span>
                    <h3 vibe:toc:ignore class="text-sm font-semibold text-foreground">
                        <span x-show="step === 1">{{ __('docs/auth.two_factor.sections.demo.step1_title') }}</span>
                        <span x-show="step === 2" x-cloak>{{ __('docs/auth.two_factor.sections.demo.step2_title') }}</span>
                        <span x-show="step === 3" x-cloak>{{ __('docs/auth.two_factor.sections.demo.step3_title') }}</span>
                    </h3>
                </div>

                <template x-if="step === 3">
                    <vibe:button type="button" :x-data="false" variant="secondary" size="xs" @click="resetDemo()" class="cursor-pointer">
                        {{ __('docs/auth.two_factor.sections.demo.reset_btn') }}
                    </vibe:button>
                </template>
            </div>

            {{-- Feedback Banner --}}
            <div x-show="feedback" x-cloak class="p-3.5 rounded-xl text-xs space-y-1 border" :class="feedbackType === 'success' ? 'bg-success/10 text-success border-success/20' : 'bg-destructive/10 text-destructive border-destructive/20'">
                <p class="font-semibold" x-text="feedbackType === 'success' ? cfg.successPrefix : cfg.errorPrefix"></p>
                <p x-text="feedback" class="leading-relaxed"></p>
            </div>

            {{-- Step 1: Scan QR & Input OTP --}}
            <div x-show="step === 1" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div class="p-5 rounded-xl bg-muted/40 border border-border flex flex-col items-center justify-center text-center space-y-3">
                        <vibe:display.qrcode
                            value="otpauth://totp/Vibe%20UI:demo@example.com?secret=JBSWY3DPEHPK3PXP&issuer=Vibe%20UI"
                            size="150"
                            level="M"
                            class="p-2.5 rounded-xl bg-white shadow-xs border border-border/80"
                        />
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-foreground">{{ __('docs/auth.two_factor.sections.demo.qr_title') }}</p>
                            <p class="text-[11px] text-muted-foreground">{{ __('docs/auth.two_factor.sections.demo.qr_desc') }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-foreground">{{ __('docs/auth.two_factor.sections.demo.secret_label') }}</label>
                            <div class="flex items-center gap-2">
                                <code class="px-3 py-2 bg-muted rounded-lg font-mono text-xs text-foreground flex-1 tracking-wider border border-border" x-text="secretKey"></code>
                                <vibe:button type="button" :x-data="false" variant="secondary" @click="copySecret()" class="cursor-pointer shrink-0">
                                    <span x-text="copiedSecret ? cfg.copiedLabel : cfg.copySecretLabel"></span>
                                </vibe:button>
                            </div>
                            <p class="text-[11px] text-muted-foreground">{{ __('docs/auth.two_factor.sections.demo.secret_hint') }}</p>
                        </div>

                        <div class="space-y-2 pt-2">
                            <label class="text-xs font-semibold text-foreground flex items-center justify-between">
                                <span>{{ __('docs/auth.two_factor.sections.demo.otp_label') }}</span>
                                <span class="text-[10px] text-muted-foreground font-normal">{{ __('docs/auth.two_factor.sections.demo.otp_paste_hint') }}</span>
                            </label>

                            <div @otp-change="otpCode = $event.detail; if ($event.detail.length === 6) verifyOtp()">
                                <vibe:input.otp
                                    id="demo-2fa-otp"
                                    name="demo_otp"
                                    length="6"
                                    size="md"
                                />
                            </div>
                        </div>

                        <vibe:button type="button" :x-data="false" variant="primary" @click="verifyOtp()" ::disabled="loading" class="w-full justify-center cursor-pointer mt-2">
                            <span x-show="!loading">{{ __('docs/auth.two_factor.sections.demo.verify_btn') }} &rarr;</span>
                            <span x-show="loading" x-cloak>{{ __('docs/auth.two_factor.sections.demo.verifying_btn') }}</span>
                        </vibe:button>
                    </div>
                </div>
            </div>

            {{-- Step 2: Emergency Recovery Codes --}}
            <div x-show="step === 2" x-cloak class="space-y-4">
                <div class="p-4 rounded-xl bg-warning/10 border border-warning/20 text-xs text-warning space-y-1">
                    <p class="font-bold">{{ __('docs/auth.two_factor.sections.demo.recovery_warning_title') }}</p>
                    <p>{{ __('docs/auth.two_factor.sections.demo.recovery_warning_body') }}</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 p-4 rounded-xl bg-muted/40 border border-border font-mono text-xs text-foreground">
                    <template x-for="code in recoveryCodes" :key="code">
                        <div class="p-2 rounded-lg bg-background border border-border text-center" x-text="code"></div>
                    </template>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <vibe:button type="button" :x-data="false" variant="secondary" @click="copyRecoveryCodes()" class="cursor-pointer">
                        {{ __('docs/auth.two_factor.sections.demo.copy_codes_btn') }}
                    </vibe:button>
                    <vibe:button type="button" :x-data="false" variant="primary" @click="finishSetup()" class="cursor-pointer">
                        {{ __('docs/auth.two_factor.sections.demo.finish_btn') }} &rarr;
                    </vibe:button>
                </div>
            </div>

            {{-- Step 3: 2FA Active State --}}
            <div x-show="step === 3" x-cloak class="p-6 rounded-xl bg-success/10 border border-success/20 text-center space-y-3">
                <div class="size-12 rounded-full bg-success text-white flex items-center justify-center mx-auto">
                    <svg class="size-6" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.6111L8.92308 17.5L20 6.5"/></svg>
                </div>
                <h4 vibe:toc:ignore class="text-base font-bold text-foreground">{{ __('docs/auth.two_factor.sections.demo.active_title') }}</h4>
                <p class="text-xs text-muted-foreground max-w-md mx-auto">
                    {{ __('docs/auth.two_factor.sections.demo.active_desc') }}
                </p>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 2. Challenge Flow --}}
    <x-docs.ui.section
        id="challenge-flow"
        :title="__('docs/auth.two_factor.sections.flow.title')"
        :description="__('docs/auth.two_factor.sections.flow.description')"
        divider
    >
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach (__('docs/auth.two_factor.sections.flow.steps') as $index => $step)
                <div class="p-4 rounded-xl border border-border bg-card space-y-2">
                    <div class="size-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-xs font-bold tabular-nums">{{ $index + 1 }}</div>
                    <h4 vibe:toc:ignore class="text-xs font-bold text-foreground">{{ $step['title'] }}</h4>
                    <p class="text-xs text-muted-foreground leading-relaxed">{!! \App\Support\DocsText::inline($step['desc']) !!}</p>
                </div>
            @endforeach
        </div>
    </x-docs.ui.section>

    {{-- 3. OTP Component Syntax --}}
    <x-docs.ui.section
        id="otp-syntax"
        :title="__('docs/auth.two_factor.sections.otp_syntax.title')"
        :description="__('docs/auth.two_factor.sections.otp_syntax.description')"
        divider
    >
        <div class="space-y-4">
            <vibe:highlight
                language="blade"
                :title="__('docs/auth.two_factor.sections.otp_syntax.code_title')"
                :code="$otpChallengeCode"
            />

            <div>
                <vibe:button href="{{ route('docs.input.otp') }}" variant="secondary">
                    {{ __('docs/auth.two_factor.sections.otp_syntax.otp_docs_btn') }} &rarr;
                </vibe:button>
            </div>
        </div>
    </x-docs.ui.section>

    {{-- 4. Configuration & Challenge Reference --}}
    <x-docs.ui.section
        id="api-reference"
        :title="__('docs/auth.two_factor.sections.api.title')"
        :description="__('docs/auth.two_factor.sections.api.description')"
        divider
    >
        <div class="space-y-2.5">
            <h3 id="api-two-factor" class="text-base font-semibold text-foreground">{{ __('docs/auth.two_factor.sections.api.config_title') }}</h3>
            <x-docs.ui.props-table :items="__('docs/auth.two_factor.sections.api.config_props')" />
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
