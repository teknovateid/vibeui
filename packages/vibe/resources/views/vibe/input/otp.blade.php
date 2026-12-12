@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'length' => 6,
    'mask' => false,
    'autoSubmit' => false,
    'alphanumeric' => false,
    'separator' => null,
    'separatorAt' => null,
    'autofocus' => false,
    'description' => null,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary, outline, filled
    'info' => null,
    'error' => null,
    'errorName' => null,
    'disabled' => false,
    'readonly' => false,
    'value' => '',
    'useWebOtp' => true,
    'wrapperClass' => null,
    'animation' => false,
])

@php
    $length = max(2, min(12, (int) $length));
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $id = $id ?? ($name ?? 'otp-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isRequired = $attributes->has('required') && $attributes->get('required') !== false;
    $isAlphanumeric = (bool) $alphanumeric;
    $hasAutofocus = (bool) $autofocus || ($attributes->has('autofocus') && $attributes->get('autofocus') !== false);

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

    $resolvedSeparator = is_string($separator) && $separator !== '' ? $separator : null;
    $resolvedSeparatorAt = $resolvedSeparator !== null
        ? ($separatorAt !== null ? max(1, min($length - 1, (int) $separatorAt)) : ($length >= 4 && $length % 2 === 0 ? intdiv($length, 2) : null))
        : null;

    $initialVal = '';
    if (!empty($name) && !is_array(old($name))) {
        $initialVal = (string) old($name, !is_array($value ?? null) ? ($value ?? '') : '');
    } elseif (!empty($value) && !is_array($value)) {
        $initialVal = (string) $value;
    }
    $wireModel = $attributes->wire('model')->value();

    $gapClasses = $length >= 7 ? 'gap-1 sm:gap-1.5' : 'gap-2';
    $boxSizeClasses = match ($size) {
        'xs' => 'w-7 h-7 text-xs rounded-md',
        'sm' => $length >= 7 ? 'w-7 h-8 sm:w-8 sm:h-8 text-xs rounded-md' : 'w-8 h-8 text-xs rounded-md',
        'lg' => $length >= 7 ? 'w-8 h-10 sm:w-10 sm:h-11 text-base sm:text-lg rounded-lg' : 'w-11 h-11 text-lg rounded-lg',
        'xl' => $length >= 7 ? 'w-10 h-11 sm:w-12 sm:h-13 text-lg sm:text-xl rounded-xl' : 'w-12 h-13 text-xl rounded-xl',
        default => $length >= 7 ? 'w-7 h-9 sm:w-9 sm:h-10 text-sm sm:text-base rounded-lg' : 'w-9 h-10 text-base rounded-lg',
    };

    $variantClasses = match ($variant) {
        'outline' => 'bg-transparent border-input focus:border-primary focus:ring-primary/20',
        'filled' => 'bg-muted/60 border-transparent focus:bg-background focus:border-primary focus:ring-primary/20',
        default => 'bg-background border-input focus:border-primary focus:ring-primary/20',
    };

    $errorBoxClasses = $hasError ? 'border-destructive text-destructive focus:border-destructive focus:ring-destructive/20' : '';

    $animationClass = match ($animation) {
        true, 'auto' => ($hasError ? 'animate-vibe-shake' : ''),
        'shake' => 'animate-vibe-shake',
        'pop', 'bounce' => 'animate-vibe-pop',
        'pulse' => 'animate-vibe-pulse',
        'wobble' => 'animate-vibe-wobble',
        default => '',
    };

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
@endphp

<div {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input-otp w-fit max-w-full {$wrapperClass}")]) }} id="{{ $id }}-container">
    <vibe:partials.field-label
        :labelId="$id . '-label'"
        :for="$id . '-0'"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    <div
        x-data="{
            length: {{ $length }},
            mask: {{ $mask ? 'true' : 'false' }},
            autoSubmit: {{ $autoSubmit ? 'true' : 'false' }},
            alphanumeric: {{ $isAlphanumeric ? 'true' : 'false' }},
            isDisabled: {{ $isDisabled ? 'true' : 'false' }},
            isReadonly: {{ $isReadonly ? 'true' : 'false' }},
            useWebOtp: {{ $useWebOtp ? 'true' : 'false' }},
            digits: Array({{ $length }}).fill(''),
            idPrefix: '{{ $id }}-',
            _lastAutoSubmitted: null,
            _otpAbort: null,
            _formRef: null,
            _onFormSubmit: null,
            sanitize(val) {
                const raw = String(val ?? '');
                return this.alphanumeric
                    ? raw.toUpperCase().replace(/[^A-Z0-9]/g, '')
                    : raw.replace(/\D/g, '');
            },
            init() {
                let initVal = '{{ addslashes($initialVal) }}';
                if (initVal) {
                    this.populateFromValue(initVal);
                }

                // Listen to external input event for vibe:form restoreFromStorage() or Livewire updates
                this.$nextTick(() => {
                    let hidden = this.$refs.hiddenInput;
                    if (hidden) {
                        hidden.addEventListener('input', (e) => {
                            let sanitized = this.sanitize(e.target.value);
                            if (sanitized !== this.digits.join('')) {
                                this.populateFromValue(sanitized);
                            }
                        });
                    }
                });

                // Progressive enhancement: WebOTP auto-fill for numeric SMS codes
                if (this.useWebOtp && !this.alphanumeric && !this.isDisabled && !this.isReadonly && typeof window !== 'undefined' && 'OTPCredential' in window && typeof navigator?.credentials?.get === 'function') {
                    this._otpAbort = new AbortController();
                    const form = this.$el?.closest('form');
                    if (form) {
                        this._formRef = form;
                        this._onFormSubmit = () => this._otpAbort?.abort();
                        form.addEventListener('submit', this._onFormSubmit);
                    }
                    navigator.credentials.get({
                        otp: { transport: ['sms'] },
                        signal: this._otpAbort.signal,
                    }).then((otp) => {
                        if (otp?.code) {
                            this.populateFromValue(otp.code);
                            this.updateValue();
                        }
                    }).catch(() => {});
                    if (typeof this.$cleanup === 'function') {
                        this.$cleanup(() => {
                            this._otpAbort?.abort();
                            if (this._formRef && this._onFormSubmit) {
                                this._formRef.removeEventListener('submit', this._onFormSubmit);
                            }
                        });
                    }
                }
            },
            populateFromValue(val) {
                if (!val) {
                    this.digits = Array(this.length).fill('');
                    this._lastAutoSubmitted = null;
                    for (let i = 0; i < this.length; i++) {
                        let el = document.getElementById(this.idPrefix + i);
                        if (el) el.value = '';
                    }
                    return;
                }
                let clean = this.sanitize(val).slice(0, this.length).split('');
                for (let i = 0; i < this.length; i++) {
                    this.digits[i] = clean[i] || '';
                    let el = document.getElementById(this.idPrefix + i);
                    if (el) el.value = clean[i] || '';
                }
            },
            updateValue() {
                let full = this.digits.join('');
                let hidden = this.$refs.hiddenInput;
                if (hidden) {
                    hidden.value = full;
                    // Bubble input event for Livewire wire:model and vibe:form saveToStorage
                    hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                }
                this.$dispatch('otp-change', full);

                if (full.length < this.length) {
                    this._lastAutoSubmitted = null;
                } else if (this.autoSubmit && this.digits.every((d) => d !== '') && full !== this._lastAutoSubmitted) {
                    this._lastAutoSubmitted = full;
                    this._otpAbort?.abort();
                    this.$nextTick(() => {
                        let form = this.$el.closest('form');
                        if (form) {
                            form.requestSubmit ? form.requestSubmit() : form.submit();
                        }
                    });
                }
            },
            handleInput(index, event) {
                if (this.isDisabled || this.isReadonly) return;
                let val = event.target.value;
                if (!val) {
                    this.digits[index] = '';
                    this.updateValue();
                    return;
                }
                let cleaned = this.sanitize(val);
                if (cleaned.length > 1) {
                    this.distributeText(cleaned, index);
                    return;
                }
                let clean = cleaned;
                this.digits[index] = clean;
                event.target.value = clean;
                this.updateValue();

                if (clean && index < this.length - 1) {
                    this.focusBox(index + 1);
                }
            },
            handleKeyDown(index, event) {
                if (this.isDisabled || this.isReadonly) return;
                const keyPattern = this.alphanumeric ? /^[a-zA-Z0-9]$/ : /^[0-9]$/;
                if (!event.ctrlKey && !event.metaKey && !event.altKey && keyPattern.test(event.key)) {
                    event.preventDefault();
                    let ch = this.alphanumeric ? event.key.toUpperCase() : event.key;
                    this.digits[index] = ch;
                    event.target.value = ch;
                    this.updateValue();
                    if (index < this.length - 1) {
                        this.focusBox(index + 1);
                    }
                    return;
                }

                if (event.key === 'Backspace') {
                    event.preventDefault();
                    if (this.digits[index]) {
                        this.digits[index] = '';
                        event.target.value = '';
                        this.updateValue();
                    } else if (index > 0) {
                        this.digits[index - 1] = '';
                        let prev = document.getElementById(this.idPrefix + (index - 1));
                        if (prev) prev.value = '';
                        this.updateValue();
                        this.focusBox(index - 1);
                    }
                    return;
                }

                if (event.key === 'Delete') {
                    event.preventDefault();
                    this.digits[index] = '';
                    event.target.value = '';
                    this.updateValue();
                    return;
                }

                if (event.key === 'ArrowLeft' && index > 0) {
                    event.preventDefault();
                    this.focusBox(index - 1);
                    return;
                }

                if (event.key === 'ArrowRight' && index < this.length - 1) {
                    event.preventDefault();
                    this.focusBox(index + 1);
                    return;
                }

                if (event.key === 'Home') {
                    event.preventDefault();
                    this.focusBox(0);
                    return;
                }

                if (event.key === 'End') {
                    event.preventDefault();
                    this.focusBox(this.length - 1);
                    return;
                }
            },
            handlePaste(event) {
                if (this.isDisabled || this.isReadonly) return;
                event.preventDefault();
                let paste = (event.clipboardData || window.clipboardData)?.getData('text') || '';
                let clean = this.sanitize(paste);
                if (clean) {
                    this.distributeText(clean, 0);
                }
            },
            distributeText(text, startIndex = 0) {
                let clean = this.sanitize(text);
                let chars = clean.split('');
                for (let i = 0; i < chars.length && (startIndex + i) < this.length; i++) {
                    let idx = startIndex + i;
                    this.digits[idx] = chars[i];
                    let el = document.getElementById(this.idPrefix + idx);
                    if (el) el.value = chars[i];
                }
                this.updateValue();
                let nextFocus = Math.min(startIndex + chars.length, this.length - 1);
                this.focusBox(nextFocus);
            },
            focusBox(idx) {
                if (idx < 0 || idx >= this.length) return;
                const doFocus = () => {
                    let input = document.getElementById(this.idPrefix + idx);
                    if (input) {
                        input.focus();
                        input.select();
                    }
                };
                doFocus();
                this.$nextTick(doFocus);
                setTimeout(doFocus, 10);
            }
        }"
        role="group"
        @if($label) aria-labelledby="{{ $id }}-label" @endif
        @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
        {{ $controlAttrBag->twMerge(['class' => trim("inline-flex flex-wrap items-center justify-center {$gapClasses} {$animationClass}")]) }}
        @paste="handlePaste($event)"
        @vibe-otp-reset.window="if (!$event.detail?.id || $event.detail.id === '{{ $id }}') { populateFromValue(''); updateValue(); focusBox(0); }"
    >
        {{-- Hidden input for traditional HTML form submit, vibe:form, and Livewire --}}
        <input
            type="hidden"
            x-ref="hiddenInput"
            id="{{ $id }}"
            @if($name) name="{{ $name }}" @endif
            @if($initialVal) value="{{ $initialVal }}" @endif
            @if($wireModel) wire:model="{{ $wireModel }}" @endif
        />

        {{-- Character / Digit Slot Boxes --}}
        @for ($i = 0; $i < $length; $i++)
            @if ($resolvedSeparator && $i === $resolvedSeparatorAt)
                <span aria-hidden="true" class="text-muted-foreground font-mono font-bold select-none shrink-0 px-0.5">{{ $resolvedSeparator }}</span>
            @endif

            <input
                type="{{ $mask ? 'password' : 'text' }}"
                inputmode="{{ $isAlphanumeric ? 'text' : 'numeric' }}"
                pattern="{{ $isAlphanumeric ? '[A-Za-z0-9]*' : '[0-9]*' }}"
                maxlength="{{ $length }}"
                id="{{ $id }}-{{ $i }}"
                @if($i === 0) vibe:error="{{ $id }}-error" @endif
                vibe:otp:index="{{ $i }}"
                x-model="digits[{{ $i }}]"
                @input="handleInput({{ $i }}, $event)"
                @keydown="handleKeyDown({{ $i }}, $event)"
                @paste="handlePaste($event)"
                @focus="$event.target.select()"
                aria-invalid="{{ $hasError ? 'true' : 'false' }}"
                @if($isRequired && $i === 0) required @endif
                @if($isDisabled) disabled @endif
                @if($isReadonly) readonly @endif
                @if($hasAutofocus && $i === 0) autofocus @endif
                @if($isAlphanumeric)
                    autocomplete="off"
                    autocapitalize="characters"
                    spellcheck="false"
                @else
                    autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                @endif
                class="text-center font-bold font-mono tabular-nums border shadow-2xs focus:ring-2 focus:outline-none transition-all duration-150 select-none disabled:opacity-50 disabled:cursor-not-allowed read-only:bg-muted/20 read-only:cursor-default {{ $isAlphanumeric ? 'uppercase ' : '' }}{{ $boxSizeClasses }} {{ $variantClasses }} {{ $errorBoxClasses }}"
                aria-label="{{ $isAlphanumeric ? ('Character ' . ($i + 1) . ' of ' . $length) : (__('vibe/input.digit_label', ['digit' => $i + 1, 'total' => $length]) ?? 'Digit ' . ($i + 1)) }}"
            />
        @endfor
    </div>

    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" />
</div>
