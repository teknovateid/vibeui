@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'description' => null,
    'info' => null,
    'error' => null,
    'errorName' => null,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary, outline, filled, flush, ghost
    'disabled' => false,
    'readonly' => false,
    'placeholder' => null,
    'value' => null,
    'icon' => null,
    'generator' => 'random', // random, pattern, uuid, slug, none
    'length' => 8,
    'charset' => 'alphanumeric', // alphanumeric, numeric, alphabetic, uppercase, lowercase, hex, or custom string
    'pattern' => null, // e.g. 'PRD-####-****'
    'prefix' => null,
    'suffix' => null,
    'separator' => null,
    'chunk' => null,
    'uppercase' => true,
    'url' => null, // Backend API endpoint to generate code
    'method' => 'POST', // POST or GET
    'responseKey' => 'code', // JSON key containing generated code
    'checkUrl' => null, // Backend API endpoint to check availability/uniqueness
    'checkMethod' => 'GET', // GET or POST
    'checkDebounce' => 400, // Debounce time in ms
    'autoCheck' => true, // Automatically check availability on generate/input
    'headers' => [], // Custom HTTP headers (e.g. Authorization Bearer token)
    'checkHeaders' => [], // Additional headers specifically for checkUrl
    'params' => [], // Extra query parameters
    'credentials' => null, // same-origin | include | omit
    'beforeRequest' => null, // JS callback hook (ctx) => ...
    'request' => [], // Extra Fetch RequestInit options
    'copyable' => true, // Show copy button
    'autoGenerate' => false, // Automatically generate on mount if empty
    'wrapperClass' => null,
    'animation' => false,
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $id = $id ?? ($name ?? 'input-generate-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isRequired = $attributes->has('required') && $attributes->get('required') !== false;

    $rawExtraClass = trim((string) $attributes->get('class', ''));
    $wrapperTokens = [];
    $controlTokens = [];
    foreach (preg_split('/\s+/', $rawExtraClass, -1, PREG_SPLIT_NO_EMPTY) as $token) {
        $baseToken = preg_replace('/^(?:[a-z0-9-]+:)+/i', '', $token);
        if (preg_match('/^(?:w-|min-w-|max-w-|col-span-|col-start-|col-end-|row-span-|row-start-|row-end-|flex-|grow(?:$|\/|-)|shrink(?:$|\/|-)|basis-|order-|self-|justify-self-|place-self-|m-|mx-|my-|mt-|mr-|mb-|ml-|ms-|me-|-m)/', $baseToken)) {
            $wrapperTokens[] = $token;
        } else {
            $controlTokens[] = $token;
        }
    }
    $wrapperExtraClass = implode(' ', $wrapperTokens);
    $controlExtraClass = implode(' ', $controlTokens);
    $wrapperAttrBag = new \Illuminate\View\ComponentAttributeBag($wrapperExtraClass !== '' ? ['class' => $wrapperExtraClass] : []);
    $controlAttrBag = new \Illuminate\View\ComponentAttributeBag($controlExtraClass !== '' ? ['class' => $controlExtraClass] : []);

    $initialVal = '';
    if (!empty($name) && !is_array(old($name))) {
        $initialVal = (string) old($name, !is_array($value ?? null) ? ($value ?? '') : '');
    } elseif (!empty($value) && !is_array($value)) {
        $initialVal = (string) $value;
    }

    $baseControlClasses = 'vibe-input-control relative w-full flex items-center transition-colors duration-150 cursor-text overflow-hidden';

    [$sizeHeightText, $sizeRadius, $leadingPadding, $trailingPadding, $plDefault, $inputFontSize, $iconSizeClass, $actionBtnPadding] = match ($size) {
        'xs' => ['h-7 text-xs', 'rounded-md', 'pl-2 pr-1', 'pr-1.5 pl-1', 'pl-2.5 ', 'text-xs font-mono tracking-wide', 'size-3.5', 'p-0.5'],
        'sm' => ['h-8 text-xs', 'rounded-md', 'pl-2.5 pr-1.5', 'pr-2 pl-1', 'pl-3 ', 'text-xs font-mono tracking-wide', 'size-3.5', 'p-1'],
        'lg' => ['h-10 text-sm', 'rounded-lg', 'pl-3.5 pr-2', 'pr-2.5 pl-1.5', 'pl-4 ', 'text-sm font-mono tracking-wide', 'size-4.5', 'p-1'],
        'xl' => ['h-11 text-base', 'rounded-xl', 'pl-4 pr-2.5', 'pr-3 pl-1.5', 'pl-5 ', 'text-base font-mono tracking-wide', 'size-5', 'p-1.5'],
        default => ['h-9 text-sm', 'rounded-lg', 'pl-3 pr-1.5', 'pr-2 pl-1.5', 'pl-3.5 ', 'text-sm font-mono tracking-wide', 'size-4', 'p-1'],
    };

    $sizeControlClasses = $variant === 'flush'
        ? "{$sizeHeightText} rounded-none px-0"
        : "{$sizeHeightText} {$sizeRadius}";

    $variantControlClasses = match ($variant) {
        'filled' => $hasError ? 'bg-destructive/10 border border-destructive focus-within:bg-background focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20' : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        'flush' => $hasError ? 'border-b border-destructive bg-transparent focus-within:border-destructive focus-within:ring-0' : 'border-b border-input bg-transparent focus-within:border-primary focus-within:ring-0',
        'ghost' => $hasError ? 'border-transparent text-destructive bg-transparent focus-within:ring-2 focus-within:ring-destructive/20' : 'border-transparent bg-transparent hover:bg-muted/40 focus-within:bg-transparent focus-within:ring-2 focus-within:ring-primary/20',
        'outline' => $hasError ? 'border border-destructive bg-background shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20' : 'border border-input bg-background shadow-2xs focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20',
        'primary' => $hasError ? 'border border-destructive bg-background shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20' : 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        default => $hasError ? 'border border-destructive bg-background shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20' : 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
    };

    $stateControlClasses = '';
    if ($isDisabled) {
        $stateControlClasses = 'opacity-50 pointer-events-none bg-muted/40 cursor-not-allowed';
    } elseif ($isReadonly) {
        $stateControlClasses = 'bg-muted/20 cursor-default';
    }

    $animationClass = match ($animation) {
        true, 'auto' => ($hasError ? 'animate-vibe-shake' : ''),
        'shake' => 'animate-vibe-shake',
        'pop', 'bounce' => 'animate-vibe-pop',
        'pulse' => 'animate-vibe-pulse',
        'wobble' => 'animate-vibe-wobble',
        default => '',
    };

    $controlClasses = trim("{$baseControlClasses} {$sizeControlClasses} {$variantControlClasses} {$stateControlClasses} {$animationClass}");

    $inputPadding = ($icon ? 'pl-0 ' : $plDefault) . 'pr-1';
    $inputTextColor = $hasError ? 'text-destructive placeholder:text-destructive/50' : 'text-foreground placeholder:text-muted-foreground';
    $inputClasses = trim("w-full flex-1 min-w-0 h-full bg-transparent border-0 py-0 focus:outline-none focus:ring-0 {$inputFontSize} {$inputPadding} {$inputTextColor} disabled:pointer-events-none read-only:cursor-default");

    $describedBy = [];
    if ($hasError && $errorMessage) {
        $describedBy[] = "{$id}-error";
    }
    if ($description) {
        $describedBy[] = "{$id}-description";
    }
    if ($info && !$hasError) {
        $describedBy[] = "{$id}-info";
    }
    $describedByString = !empty($describedBy) ? implode(' ', $describedBy) : null;

    $normalizeMapProp = static fn ($val) => $val instanceof \Illuminate\Contracts\Support\Arrayable ? $val->toArray() : $val;

    $config = [
        'value' => $initialVal,
        'generator' => (string) $generator,
        'length' => max(1, (int) $length),
        'charset' => (string) $charset,
        'pattern' => $pattern ? (string) $pattern : '',
        'prefix' => $prefix ? (string) $prefix : '',
        'suffix' => $suffix ? (string) $suffix : '',
        'separator' => $separator ? (string) $separator : '',
        'chunk' => $chunk ? (int) $chunk : null,
        'uppercase' => (bool) $uppercase,
        'url' => $url ? (string) $url : '',
        'method' => strtoupper($method),
        'responseKey' => (string) $responseKey,
        'checkUrl' => $checkUrl ? (string) $checkUrl : '',
        'checkMethod' => strtoupper($checkMethod),
        'checkDebounce' => (int) $checkDebounce,
        'autoCheck' => (bool) $autoCheck,
        'autoGenerate' => (bool) $autoGenerate,
        'disabled' => (bool) $isDisabled,
        'readonly' => (bool) $isReadonly,
        'copiedText' => __('vibe/input.copied_clipboard'),
        'headers' => $normalizeMapProp($headers),
        'checkHeaders' => $normalizeMapProp($checkHeaders),
        'params' => $normalizeMapProp($params),
        'credentials' => $credentials,
        'beforeRequest' => $beforeRequest,
        'request' => $normalizeMapProp($request),
    ];
@endphp

<div 
    {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input-generate w-full {$wrapperClass}")]) }}
    x-data="vibeInputGenerate(@js($config))"
>
    <vibe:partials.field-label
        :for="$id"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    <div {{ $controlAttrBag->twMerge(['class' => $controlClasses]) }} onclick="if (!event.target.closest('button, a, input')) this.querySelector('input')?.focus()">
        {{-- Leading Icon --}}
        @if (isset($icon))
            <div class="flex items-center {{ $leadingPadding }} gap-1.5 shrink-0 text-muted-foreground select-none pointer-events-none" aria-hidden="true">
                <span class="{{ $iconSizeClass }} flex items-center justify-center shrink-0 [&>svg]:w-full [&>svg]:h-full">{{ $icon }}</span>
            </div>
        @endif

        {{-- Main Input Field --}}
        <input 
            x-ref="input"
            type="text" 
            id="{{ $id }}" 
            @if ($name) name="{{ $name }}" @endif
            vibe:error="{{ $id }}-error"
            autocomplete="off"
            spellcheck="false"
            :value="value"
            @input="handleInput($event)"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
            @if ($isRequired) required @endif
            @if ($isDisabled) disabled @endif 
            @if ($isReadonly) readonly @endif 
            {{ $attributes->except(['class', 'disabled', 'readonly', 'required'])->twMerge(['class' => $inputClasses]) }}
        />

        {{-- Trailing Actions Area --}}
        <div class="flex items-center {{ $trailingPadding }} gap-1 shrink-0 text-muted-foreground select-none">
            {{-- Status Indicator (When checkUrl is active) --}}
            @if ($checkUrl)
                <div class="flex items-center justify-center shrink-0 mr-0.5" :title="statusMessage" aria-hidden="true">
                    {{-- Checking Spinner --}}
                    <svg x-show="isChecking" x-cloak class="{{ $iconSizeClass }} animate-spin text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>

                    {{-- Available Checkmark --}}
                    <span x-show="!isChecking && status === 'available'" x-cloak class="text-success transition-transform transform scale-100">
                        <svg class="{{ $iconSizeClass }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                    </span>

                    {{-- Taken / Duplicate Cross --}}
                    <span x-show="!isChecking && status === 'taken'" x-cloak class="text-destructive transition-transform transform scale-100">
                        <svg class="{{ $iconSizeClass }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="15" y1="9" x2="9" y2="15" />
                            <line x1="9" y1="9" x2="15" y2="15" />
                        </svg>
                    </span>

                    {{-- Error Triangle --}}
                    <span x-show="!isChecking && status === 'error'" x-cloak class="text-warning transition-transform transform scale-100">
                        <svg class="{{ $iconSizeClass }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                    </span>
                </div>
            @endif

            {{-- Copy to Clipboard Button --}}
            @if ($copyable)
                <button 
                    type="button" 
                    @click.stop="copyToClipboard()" 
                    :disabled="!value || {{ $isDisabled ? 'true' : 'false' }}"
                    class="inline-flex items-center justify-center min-w-6 min-h-6 {{ $actionBtnPadding }} rounded-md text-muted-foreground hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-40 disabled:pointer-events-none"
                    :title="copied ? @js(__('vibe/input.copied_clipboard')) : @js(__('vibe/input.copy_clipboard'))"
                    aria-label="{{ __('vibe/input.copy_code') }}"
                >
                    {{-- Copy Icon --}}
                    <svg x-show="!copied" class="{{ $iconSizeClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                    </svg>

                    {{-- Copied Feedback Icon --}}
                    <svg x-show="copied" x-cloak class="{{ $iconSizeClass }} text-success" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </button>
            @endif

            {{-- Divider between copy & generate if both present --}}
            @if ($copyable && $generator !== 'none')
                <span class="h-3.5 w-px bg-border/80 self-center" aria-hidden="true"></span>
            @endif

            {{-- Generate Button --}}
            @if ($generator !== 'none')
                <button 
                    type="button" 
                    @click.stop="generate()" 
                    :disabled="isGenerating || disabled || readonly"
                    class="inline-flex items-center justify-center min-w-6 min-h-6 {{ $actionBtnPadding }} rounded-md text-primary hover:text-primary-foreground hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-all cursor-pointer disabled:opacity-50 disabled:pointer-events-none"
                    :title="isGenerating ? @js(__('vibe/input.generating_code')) : @js(__('vibe/input.generate_new_code'))"
                    aria-label="{{ __('vibe/input.generate_code_aria') }}"
                >
                    {{-- Refresh Icon with spin on generating --}}
                    <svg :class="{ 'animate-spin': isGenerating }" class="{{ $iconSizeClass }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                        <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                        <path d="M16 21h5v-5" />
                    </svg>
                </button>
            @endif
        </div>
    </div>

    <p role="status" aria-live="polite" class="sr-only" x-text="liveAnnouncement"></p>

    {{-- Feedback & Validation Messages --}}
    @if ($hasError && $errorMessage)
        <p id="{{ $id }}-error" role="alert" class="mt-1.5 text-xs font-medium text-destructive flex items-center gap-1">
            <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="7.5" x2="12" y2="12.75" />
                <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
            </svg>
            <span>{{ $errorMessage }}</span>
        </p>
    @elseif ($checkUrl)
        <div x-show="statusMessage" x-cloak role="status" aria-live="polite" class="mt-1.5 text-xs flex items-center gap-1.5 font-medium"
            :class="{
                'text-success': status === 'available',
                'text-destructive': status === 'taken',
                'text-warning': status === 'error',
                'text-muted-foreground': status === 'checking'
            }"
        >
            <span x-text="statusMessage"></span>
        </div>
    @elseif ($info)
        <p id="{{ $id }}-info" class="mt-1.5 text-xs text-muted-foreground">{{ $info }}</p>
    @endif
</div>

@pushOnce('head', 'vibe-input-generate-script')
<script>
if (typeof window.vibeInputGenerate === 'undefined') {
    window.vibeInputGenerate = function(config) {
        return {
            value: config.value || '',
            generator: config.generator || 'random',
            length: config.length || 8,
            charset: config.charset || 'alphanumeric',
            pattern: config.pattern || '',
            prefix: config.prefix || '',
            suffix: config.suffix || '',
            separator: config.separator || '',
            chunk: config.chunk || null,
            uppercase: config.uppercase !== false,
            url: config.url || '',
            method: config.method || 'POST',
            responseKey: config.responseKey || 'code',
            checkUrl: config.checkUrl || '',
            checkMethod: config.checkMethod || 'GET',
            checkDebounce: config.checkDebounce || 400,
            autoCheck: config.autoCheck !== false,
            autoGenerate: config.autoGenerate || false,
            disabled: Boolean(config.disabled),
            readonly: Boolean(config.readonly),
            copiedText: config.copiedText || 'Copied!',
            liveAnnouncement: '',
            headers: config.headers || {},
            checkHeaders: config.checkHeaders || {},
            params: config.params || {},
            credentials: config.credentials || null,
            beforeRequest: config.beforeRequest || null,
            request: config.request || {},
            isGenerating: false,
            isChecking: false,
            status: 'idle',
            statusMessage: '',
            copied: false,
            debounceTimer: null,
            copyTimer: null,

            announce(msg) {
                this.liveAnnouncement = '';
                setTimeout(() => {
                    this.liveAnnouncement = msg || '';
                }, 20);
            },

            init() {
                if (this.autoGenerate && !this.value && !this.disabled && !this.readonly && this.generator !== 'none') {
                    this.$nextTick(() => this.generate());
                } else if (this.value && this.checkUrl && this.autoCheck) {
                    this.$nextTick(() => this.checkAvailability(this.value));
                }
            },

            getRandomInt(max) {
                if (window.crypto && window.crypto.getRandomValues) {
                    var arr = new Uint32Array(1);
                    window.crypto.getRandomValues(arr);
                    return arr[0] % max;
                }
                return Math.floor(Math.random() * max);
            },

            getCharacterSet() {
                var charsets = {
                    alphanumeric: 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789',
                    numeric: '0123456789',
                    alphabetic: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
                    uppercase: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
                    lowercase: 'abcdefghijklmnopqrstuvwxyz',
                    hex: '0123456789ABCDEF'
                };
                return charsets[this.charset] || this.charset || charsets.alphanumeric;
            },

            generateFrontend() {
                var result = '';

                if (this.generator === 'uuid') {
                    if (window.crypto && window.crypto.randomUUID) {
                        result = window.crypto.randomUUID();
                    } else {
                        var self = this;
                        result = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
                            var r = self.getRandomInt(16);
                            var v = c === 'x' ? r : (r & 0x3 | 0x8);
                            return v.toString(16);
                        });
                    }
                } else if (this.generator === 'slug') {
                    var slugPool = 'abcdefghijklmnopqrstuvwxyz0123456789';
                    var left = '';
                    for (var s1 = 0; s1 < 4; s1++) {
                        left += slugPool[this.getRandomInt(slugPool.length)];
                    }
                    var rightLen = Math.max(4, this.length - 4);
                    var right = '';
                    for (var s2 = 0; s2 < rightLen; s2++) {
                        right += slugPool[this.getRandomInt(slugPool.length)];
                    }
                    result = (this.prefix || '') + left + '-' + right + (this.suffix || '');
                } else if (this.generator === 'pattern' && this.pattern) {
                    var digits = '0123456789';
                    var alpha = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                    var alphaNum = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                    var lower = 'abcdefghijklmnopqrstuvwxyz';
                    var self = this;

                    result = this.pattern.replace(/[#*@?]/g, function(token) {
                        if (token === '#') return digits[self.getRandomInt(digits.length)];
                        if (token === '*') return alphaNum[self.getRandomInt(alphaNum.length)];
                        if (token === '@') return alpha[self.getRandomInt(alpha.length)];
                        if (token === '?') return lower[self.getRandomInt(lower.length)];
                        return token;
                    });
                } else {
                    var pool = this.getCharacterSet();
                    var randomBody = '';
                    for (var i = 0; i < this.length; i++) {
                        randomBody += pool[this.getRandomInt(pool.length)];
                    }

                    if (this.chunk && this.separator && this.chunk > 0) {
                        var regex = new RegExp('.{1,' + this.chunk + '}', 'g');
                        var matches = randomBody.match(regex);
                        if (matches) {
                            randomBody = matches.join(this.separator);
                        }
                    }

                    result = (this.prefix || '') + randomBody + (this.suffix || '');
                }

                if (this.uppercase && this.generator !== 'uuid' && this.generator !== 'slug') {
                    result = result.toUpperCase();
                }

                return result;
            },

            async requestEndpoint(targetUrl, targetMethod, options = {}) {
                var upperMethod = String(targetMethod || 'GET').toUpperCase();
                var queryParams = options.queryParams || {};
                var body = options.body;
                var extraHeaders = options.extraHeaders || {};

                if (window.VibeCore && typeof window.VibeCore.buildApiRequest === 'function') {
                    var baseParams = window.VibeCore.normalizeRequestMap(this.params);
                    var req = await window.VibeCore.buildApiRequest({
                        component: 'input.generate',
                        el: this.$el,
                        url: targetUrl,
                        method: upperMethod,
                        headers: this.headers,
                        extraHeaders: extraHeaders,
                        params: Object.assign({}, baseParams, queryParams),
                        body: body,
                        credentials: this.credentials,
                        beforeRequest: this.beforeRequest,
                        fetchOptions: this.request,
                    });
                    return fetch(req.url, req.fetchOptions);
                }

                // Fallback when VibeCore is not mounted on a standalone page
                var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                if (csrfMeta && upperMethod !== 'GET' && upperMethod !== 'HEAD') {
                    headers['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');
                }
                Object.assign(headers, typeof this.headers === 'object' && this.headers ? this.headers : {}, extraHeaders || {});
                var fetchUrl = targetUrl;
                var qEntries = Object.entries(queryParams);
                if (qEntries.length > 0) {
                    var sep = fetchUrl.indexOf('?') !== -1 ? '&' : '?';
                    fetchUrl += sep + qEntries.map(function(p) { return encodeURIComponent(p[0]) + '=' + encodeURIComponent(p[1]); }).join('&');
                }
                var fetchOptions = { method: upperMethod, headers: headers };
                if (this.credentials) fetchOptions.credentials = this.credentials;
                if (upperMethod !== 'GET' && upperMethod !== 'HEAD' && body !== undefined) {
                    headers['Content-Type'] = headers['Content-Type'] || 'application/json';
                    fetchOptions.body = JSON.stringify(body);
                }
                return fetch(fetchUrl, fetchOptions);
            },

            async generate() {
                if (this.isGenerating || this.disabled || this.readonly || this.generator === 'none') return;

                this.status = 'idle';
                this.statusMessage = '';

                if (this.url) {
                    this.isGenerating = true;
                    try {
                        var body = this.method === 'POST' ? {
                            prefix: this.prefix,
                            suffix: this.suffix,
                            length: this.length,
                            pattern: this.pattern
                        } : undefined;

                        var response = await this.requestEndpoint(this.url, this.method, { body: body });
                        if (!response.ok) {
                            throw new Error('HTTP ' + response.status);
                        }

                        var data = await response.json();
                        var generated = null;

                        if (this.responseKey.indexOf('.') !== -1) {
                            generated = this.responseKey.split('.').reduce(function(acc, part) {
                                return acc && acc[part];
                            }, data);
                        } else {
                            generated = data[this.responseKey] !== undefined 
                                ? data[this.responseKey] 
                                : (data.data && data.data[this.responseKey] !== undefined 
                                    ? data.data[this.responseKey] 
                                    : (data.code !== undefined ? data.code : data.value));
                        }

                        if (generated !== null && generated !== undefined) {
                            this.setValue(String(generated));
                            if (this.checkUrl && this.autoCheck) {
                                this.checkAvailability(this.value);
                            }
                        } else {
                            throw new Error('Key not found in API response');
                        }
                    } catch (err) {
                        console.error('VibeInputGenerate Error:', err);
                        this.status = 'error';
                        this.statusMessage = 'Gagal menghubungi server untuk generate kode.';
                    } finally {
                        this.isGenerating = false;
                    }
                    return;
                }

                this.isGenerating = true;
                try {
                    var code = this.generateFrontend();
                    this.setValue(code);

                    if (this.checkUrl && this.autoCheck) {
                        await this.checkAvailability(code);
                    }
                } finally {
                    var self = this;
                    setTimeout(function() {
                        self.isGenerating = false;
                    }, 150);
                }
            },

            setValue(val) {
                var formatted = val;
                if (this.uppercase && this.generator !== 'uuid' && this.generator !== 'slug') {
                    formatted = formatted.toUpperCase();
                }
                this.value = formatted;

                var inputEl = this.$refs.input;
                if (inputEl) {
                    inputEl.value = formatted;
                    inputEl.dispatchEvent(new Event('input', { bubbles: true }));
                    inputEl.dispatchEvent(new Event('change', { bubbles: true }));
                }

                this.$dispatch('generated', { value: formatted });
                this.announce(formatted);
            },

            handleInput(e) {
                var val = e.target.value;
                if (this.uppercase && this.generator !== 'uuid' && this.generator !== 'slug') {
                    val = val.toUpperCase();
                    e.target.value = val;
                }
                this.value = val;

                if (this.checkUrl && this.autoCheck) {
                    clearTimeout(this.debounceTimer);
                    var self = this;
                    this.debounceTimer = setTimeout(function() {
                        self.checkAvailability(val);
                    }, this.checkDebounce);
                } else {
                    this.status = 'idle';
                    this.statusMessage = '';
                }
            },

            async checkAvailability(code) {
                if (!this.checkUrl || !code || !code.trim()) {
                    this.status = 'idle';
                    this.statusMessage = '';
                    return;
                }

                this.isChecking = true;
                this.status = 'checking';

                try {
                    var trimmedCode = code.trim();
                    var response = await this.requestEndpoint(this.checkUrl, this.checkMethod, {
                        queryParams: this.checkMethod === 'POST' ? {} : { code: trimmedCode },
                        body: this.checkMethod === 'POST' ? { code: trimmedCode } : undefined,
                        extraHeaders: this.checkHeaders,
                    });

                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }

                    var data = await response.json();
                    var isAvailable = (data.available === true || data.valid === true || data.status === 'available' || data.is_unique === true) && data.available !== false && data.valid !== false;

                    if (isAvailable) {
                        this.status = 'available';
                        this.statusMessage = data.message || 'Kode tersedia dan siap digunakan';
                    } else {
                        this.status = 'taken';
                        this.statusMessage = data.message || 'Kode sudah digunakan atau tidak valid';
                    }
                } catch (err) {
                    console.error('VibeInputGenerate Check Error:', err);
                    this.status = 'error';
                    this.statusMessage = 'Gagal memverifikasi keunikan kode';
                } finally {
                    this.isChecking = false;
                }
            },

            async copyToClipboard() {
                if (!this.value) return;

                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(this.value);
                    } else {
                        var ta = document.createElement('textarea');
                        ta.value = this.value;
                        ta.style.position = 'fixed';
                        ta.style.left = '-9999px';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                    }

                    this.copied = true;
                    this.announce(this.copiedText);
                    clearTimeout(this.copyTimer);
                    var self = this;
                    this.copyTimer = setTimeout(function() {
                        self.copied = false;
                    }, 2000);

                    this.$dispatch('copied', { value: this.value });
                } catch (err) {
                    console.error('Clipboard error:', err);
                }
            }
        };
    };

    if (typeof window !== 'undefined') {
        if (window.Alpine) {
            window.Alpine.data('vibeInputGenerate', window.vibeInputGenerate);
        } else {
            document.addEventListener('alpine:init', function() {
                window.Alpine.data('vibeInputGenerate', window.vibeInputGenerate);
            });
        }
    }
}
</script>
@endPushOnce
