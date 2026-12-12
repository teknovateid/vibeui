@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'prefix' => null,
    'suffix' => null,
    'thousandSeparator' => '.',
    'decimalSeparator' => ',',
    'precision' => 0,
    'allowNegative' => false,
    'integer' => false,
    'stripDecimals' => false,
    'round' => false,
    'raw' => true,
    'keepFormat' => false,
    'min' => null,
    'max' => null,
    'step' => 1,
    'clamp' => false,
    'stepper' => false,
    'keyboard' => true,
    'description' => null,
    'size' => 'md',
    'variant' => 'primary',
    'info' => null,
    'error' => null,
    'errorName' => null,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => '0',
    'value' => null,
    'wrapperClass' => null,
    'animation' => false,
])

@php
    $bindName = $attributes->get('x-bind:name') ?? $attributes->get(':name');
    $bindId = $attributes->get('x-bind:id') ?? $attributes->get(':id');
    $xModel = $attributes->whereStartsWith('x-model')->first();

    $name = $name ?? ($bindName ? null : $attributes->whereStartsWith('wire:model')->first());
    $id = $id ?? ($name ?? 'number-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isRequired = $attributes->has('required') && $attributes->get('required') !== false;

    $isInteger = $integer || $stripDecimals || ($attributes->has('integer') && $attributes->get('integer') !== false) || ($attributes->has('strip-decimals') && $attributes->get('strip-decimals') !== false) || (int) $precision === 0;

    $isRaw = $raw && !$keepFormat && !$attributes->has('keep-format');

    $initialRaw = '';
    if (!empty($name) && !is_array(old($name))) {
        $initialRaw = (string) old($name, !is_array($value ?? null) ? ($value ?? '') : '');
    } elseif ($value !== null && !is_array($value) && $value !== '') {
        $initialRaw = (string) $value;
    }

    if ($initialRaw !== '') {
        $trimmedInit = trim($initialRaw);
        $isDotDecimalInitial = $thousandSeparator === '.'
            && $decimalSeparator !== '.'
            && !str_contains($trimmedInit, (string) $decimalSeparator)
            && preg_match('/^-?\d+\.\d+$/', $trimmedInit)
            && !preg_match('/^-?\d{1,3}(\.\d{3})+$/', $trimmedInit);

        if ($isDotDecimalInitial) {
            $cleanInit = $trimmedInit;
        } else {
            $cleanInit = ($thousandSeparator !== '' && $thousandSeparator !== null) ? str_replace($thousandSeparator, '', $trimmedInit) : $trimmedInit;
            $cleanInit = ($decimalSeparator !== '' && $decimalSeparator !== null) ? str_replace($decimalSeparator, '.', $cleanInit) : $cleanInit;
        }

        if ($isInteger && str_contains($cleanInit, '.')) {
            if ($round) {
                $initialRaw = (string) round((float) $cleanInit);
            } else {
                $initialRaw = explode('.', $cleanInit)[0];
            }
        } else {
            $initialRaw = $cleanInit;
        }
    }

    $wireModel = $attributes->wire('model')->value();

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

    [$hTextRadius, $plClass, $prClass, $inputFontSize] = match ($size) {
        'xs' => ['h-7 text-xs', 'rounded-md', $stepper ? 'pl-2.5 pr-0.5' : 'px-2.5', 'text-xs'],
        'sm' => ['h-8 text-xs', 'rounded-md', $stepper ? 'pl-3 pr-0.5' : 'px-3', 'text-xs'],
        'lg' => ['h-10 text-sm', 'rounded-lg', $stepper ? 'pl-4 pr-1' : 'px-4', 'text-sm'],
        'xl' => ['h-11 text-base', 'rounded-xl', $stepper ? 'pl-5 pr-1.5' : 'px-5', 'text-base'],
        default => ['h-9 text-sm', 'rounded-lg', $stepper ? 'pl-3.5 pr-1' : 'px-3.5', 'text-sm'],
    };

    $sizeClasses = $variant === 'flush'
        ? "{$hTextRadius} rounded-none px-0"
        : "{$hTextRadius} {$plClass} {$prClass}";

    $variantClasses = match ($variant) {
        'filled' => $hasError
            ? 'bg-destructive/10 border border-destructive text-destructive focus-within:bg-background focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'bg-muted/60 border border-transparent hover:bg-muted/80 focus-within:bg-background focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        'flush' => $hasError
            ? 'border-b border-destructive text-destructive bg-transparent focus-within:border-destructive focus-within:ring-0'
            : 'border-b border-input bg-transparent focus-within:border-primary focus-within:ring-0',
        'ghost' => $hasError
            ? 'border-transparent text-destructive bg-transparent focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border-transparent bg-transparent hover:bg-muted/40 focus-within:bg-transparent focus-within:ring-2 focus-within:ring-primary/20',
        'outline' => $hasError
            ? 'border border-destructive bg-background text-destructive shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border border-input bg-background shadow-2xs focus-within:border-ring focus-within:ring-2 focus-within:ring-ring/20',
        'primary' => $hasError
            ? 'border border-destructive bg-background text-destructive shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
        default => $hasError
            ? 'border border-destructive bg-background text-destructive shadow-2xs focus-within:border-destructive focus-within:ring-2 focus-within:ring-destructive/20'
            : 'border border-input bg-background shadow-2xs focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20',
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

    $controlClasses = trim("vibe-input-control relative flex items-center w-full transition-colors duration-150 cursor-text overflow-hidden {$sizeClasses} {$variantClasses} {$stateControlClasses} {$animationClass}");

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

<div {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input-number w-full {$wrapperClass}")]) }} @if($bindId) :id="'container-' + ({{ $bindId }})" @elseif($bindName) :id="'container-' + ({{ $bindName }})" @else id="{{ $id }}-container" @endif>
    @if (!$bindId && !$bindName)
        <vibe:partials.field-label
            :for="$id . '-display'"
            :label="$label"
            :required="$isRequired"
            :description="$description"
            :descriptionId="$id . '-description'"
        />
    @else
        @if ($label)
            <label @if($bindId) :for="'display-' + ({{ $bindId }})" @else :for="'display-' + ({{ $bindName }})" @endif class="block text-xs font-semibold text-foreground mb-1.5 select-none">
                {{ $label }}
                @if ($isRequired)
                    <span class="text-destructive font-bold ml-0.5" aria-hidden="true">*</span>
                @endif
            </label>
        @endif

        @if ($description)
            <p @if($bindId) :id="'description-' + ({{ $bindId }})" @else :id="'description-' + ({{ $bindName }})" @endif class="mb-1.5 text-xs text-muted-foreground select-none">{{ $description }}</p>
        @endif
    @endif

    <div 
        x-data="{
            rawValue: '{{ $initialRaw !== null && $initialRaw !== '' ? (string) $initialRaw : '' }}',
            displayValue: '',
            thousandSep: '{{ $thousandSeparator }}',
            decimalSep: '{{ $decimalSeparator }}',
            precision: {{ (int) $precision }},
            allowNegative: {{ $allowNegative ? 'true' : 'false' }},
            isInteger: {{ $isInteger ? 'true' : 'false' }},
            round: {{ $round ? 'true' : 'false' }},
            isRaw: {{ $isRaw ? 'true' : 'false' }},
            min: {{ $min !== null ? (float) $min : 'null' }},
            max: {{ $max !== null ? (float) $max : 'null' }},
            step: {{ (float) $step }},
            clamp: {{ $clamp ? 'true' : 'false' }},
            isDisabled: {{ $isDisabled ? 'true' : 'false' }},
            isReadonly: {{ $isReadonly ? 'true' : 'false' }},

            init() {
                @if ($xModel)
                    let getVal = () => {
                        try {
                            return {{ $xModel }};
                        } catch (e) {
                            return null;
                        }
                    };

                    let initialVal = getVal();
                    if (initialVal !== null && initialVal !== undefined && initialVal !== '') {
                        this.rawValue = this.normalizeRaw(initialVal);
                        this.displayValue = this.formatNumber(this.rawValue);
                    } else if (this.rawValue !== '') {
                        this.rawValue = this.normalizeRaw(this.rawValue);
                        this.displayValue = this.formatNumber(this.rawValue);
                    }

                    this.$watch(() => {
                        try {
                            return {{ $xModel }};
                        } catch (e) {
                            return null;
                        }
                    }, (newVal) => {
                        let clean = (newVal !== null && newVal !== undefined && newVal !== '') ? this.normalizeRaw(newVal) : '';
                        if (clean !== this.rawValue) {
                            this.rawValue = clean;
                            this.displayValue = this.formatNumber(this.rawValue);
                            let hidden = this.$refs.hiddenInput;
                            if (hidden) {
                                hidden.value = this.isRaw ? this.rawValue : this.displayValue;
                            }
                        }
                    });
                @else
                    if (this.rawValue !== '') {
                        this.rawValue = this.normalizeRaw(this.rawValue);
                        this.displayValue = this.formatNumber(this.rawValue);
                    }
                @endif

                this.$nextTick(() => {
                    let hidden = this.$refs.hiddenInput;
                    if (hidden) {
                        hidden.addEventListener('input', (e) => {
                            let clean = this.normalizeRaw(e.target.value);
                            if (clean !== this.rawValue) {
                                this.rawValue = clean;
                                this.displayValue = this.formatNumber(this.rawValue);
                                @if ($xModel)
                                    this.syncModel();
                                @endif
                            }
                        });
                    }
                });
            },

            normalizeRaw(val) {
                if (val === null || val === undefined || val === '') return '';
                if (typeof val === 'number') {
                    if (!Number.isFinite(val)) return '';
                    val = String(val);
                }
                let str = String(val).trim();
                if (!str) return '';

                if (
                    /^-?(?:\d+(?:\.\d+)?|\.\d+)$/.test(str) &&
                    !(this.thousandSep === '.' && this.decimalSep !== '.' && /^-?\d{1,3}(\.\d{3})+$/.test(str))
                ) {
                    let isNeg = this.allowNegative && str.startsWith('-');
                    let unsigned = str.replace(/^-/, '');

                    if (this.isInteger || this.precision === 0) {
                        let num = this.round && unsigned.includes('.')
                            ? String(Math.round(parseFloat(unsigned)))
                            : (unsigned.split('.')[0] || '0').replace(/^0+(?=\d)/, '');
                        return (isNeg && num !== '0' ? '-' : '') + num;
                    }

                    let parts = unsigned.split('.');
                    let intPart = (parts[0] || '0').replace(/^0+(?=\d)/, '');
                    let decPart = parts[1] !== undefined ? parts[1].slice(0, this.precision) : '';
                    return (isNeg && (intPart !== '0' || decPart) ? '-' : '') + (decPart ? intPart + '.' + decPart : intPart);
                }

                return this.sanitizeRaw(str);
            },

            sanitizeRaw(val) {
                if (val === null || val === undefined || val === '') return '';
                let str = String(val);
                let isNeg = this.allowNegative && str.startsWith('-');
                
                let clean = str;
                if (this.thousandSep) {
                    clean = clean.split(this.thousandSep).join('');
                }
                if (this.decimalSep) {
                    clean = clean.split(this.decimalSep).join('.');
                }
                clean = clean.trim().replace(/[^\d.]/g, '');

                if (!clean) return isNeg ? '-' : '';

                if (this.isInteger || this.precision === 0) {
                    if (this.round && clean.includes('.')) {
                        return (isNeg ? '-' : '') + String(Math.round(parseFloat(clean)));
                    }
                    let intPart = clean.split('.')[0] || '0';
                    return (isNeg ? '-' : '') + intPart;
                }

                let parts = clean.split('.');
                let intPart = parts[0] || '0';
                let decPart = parts[1] !== undefined ? parts[1].slice(0, this.precision) : '';
                return (isNeg ? '-' : '') + (decPart ? intPart + '.' + decPart : intPart);
            },

            formatNumber(val) {
                if (val === null || val === undefined || val === '') return '';
                let str = String(val);
                let isNeg = this.allowNegative && str.startsWith('-');
                str = str.replace(/[^\d.]/g, '');
                if (!str) return isNeg ? '-' : '';

                let parts = str.split('.');
                let integerPart = parts[0] || '0';
                let decimalPart = (this.isInteger || this.precision === 0) 
                    ? '' 
                    : (parts[1] !== undefined ? parts[1].slice(0, this.precision) : '');

                let formattedInt = this.thousandSep 
                    ? integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, this.thousandSep)
                    : integerPart;

                let result = (isNeg ? '-' : '') + formattedInt;
                if (this.precision > 0 && !this.isInteger && decimalPart !== '') {
                    result += (this.decimalSep || '.') + decimalPart;
                }
                return result;
            },

            stepUp() {
                if (this.isDisabled || this.isReadonly) return;
                let current = this.rawValue !== '' && this.rawValue !== '-' ? parseFloat(this.rawValue) : 0;
                let next = current + this.step;
                if (this.max !== null && next > this.max) next = this.max;
                this.setValue(next);
            },

            stepDown() {
                if (this.isDisabled || this.isReadonly) return;
                let current = this.rawValue !== '' && this.rawValue !== '-' ? parseFloat(this.rawValue) : 0;
                let next = current - this.step;
                if (this.min !== null && next < this.min) next = this.min;
                this.setValue(next);
            },

            clampValue() {
                if (!this.clamp || this.rawValue === '' || this.rawValue === '-') return;
                let num = parseFloat(this.rawValue);
                if (isNaN(num)) return;
                let clamped = num;
                if (this.min !== null && clamped < this.min) clamped = this.min;
                if (this.max !== null && clamped > this.max) clamped = this.max;
                if (clamped !== num) {
                    this.setValue(clamped);
                }
            },

            syncModel() {
                @if ($xModel)
                    try {
                        let parsed = null;
                        if (this.rawValue !== '' && this.rawValue !== '-') {
                            parsed = (this.isInteger || this.precision === 0)
                                ? parseInt(this.rawValue, 10)
                                : parseFloat(this.rawValue);
                        }
                        {{ $xModel }} = parsed;
                    } catch (e) {}
                @endif
            },

            setValue(num) {
                let str = String(num);
                if (this.precision > 0 && !this.isInteger) {
                    str = Number(num).toFixed(this.precision);
                }
                this.rawValue = this.normalizeRaw(str);
                this.displayValue = this.formatNumber(this.rawValue);
                this.syncHidden();
            },

            syncHidden() {
                let hidden = this.$refs.hiddenInput;
                if (hidden) {
                    hidden.value = this.isRaw ? this.rawValue : this.displayValue;
                    hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                }
                @if ($xModel)
                    this.syncModel();
                @endif
                this.$dispatch('input', this.rawValue);
                this.$dispatch('change', this.rawValue);
            },

            handleInput(e) {
                let inputVal = e.target.value;
                this.rawValue = this.sanitizeRaw(inputVal);
                this.displayValue = this.formatNumber(this.rawValue);
                this.syncHidden();
            }
        }"
        {{ $attributes->whereStartsWith('@') }}
        {{ $controlAttrBag->twMerge(['class' => $controlClasses]) }}
        onclick="if (!event.target.closest('button, a, input')) this.querySelector('input:not([type=hidden])')?.focus()"
    >
        @if ($prefix)
            <span class="mr-2 text-muted-foreground font-semibold select-none text-xs pointer-events-none shrink-0">
                {{ $prefix }}
            </span>
        @endif

        <input 
            type="text"
            inputmode="{{ ($precision > 0 && !$isInteger) ? 'decimal' : 'numeric' }}"
            @if($bindId)
                :id="'display-' + ({{ $bindId }})"
            @elseif($bindName)
                :id="'display-' + ({{ $bindName }})"
            @else
                id="{{ $id }}-display"
            @endif
            vibe:error="{{ $id }}-error"
            x-model="displayValue"
            @input="handleInput($event)"
            @if ($keyboard)
                @keydown.up.prevent="stepUp()"
                @keydown.down.prevent="stepDown()"
            @endif
            @blur="clampValue()"
            placeholder="{{ $placeholder }}"
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if (!$bindId && !$bindName && $describedByString) aria-describedby="{{ $describedByString }}" @endif
            @if($isDisabled) disabled @endif
            @if($isReadonly) readonly @endif
            @if($isRequired) required @endif
            class="w-full bg-transparent {{ $inputFontSize }} {{ $hasError ? 'text-destructive placeholder:text-destructive/50' : 'text-foreground placeholder:text-muted-foreground' }} focus:outline-none text-left font-medium tabular-nums min-w-0 disabled:pointer-events-none read-only:cursor-default"
        />

        @if ($suffix)
            <span class="ml-2 text-muted-foreground font-semibold select-none text-xs pointer-events-none shrink-0">
                {{ $suffix }}
            </span>
        @endif

        @if ($stepper)
            <div class="flex flex-col border-l border-border/60 pl-1 ml-2 self-stretch justify-center my-0.5 shrink-0 select-none">
                <button 
                    type="button" 
                    tabindex="-1" 
                    @click.stop="stepUp()" 
                    :disabled="isDisabled || isReadonly || (max !== null && parseFloat(rawValue || 0) >= max)" 
                    class="px-1.5 text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-xs transition-colors flex items-center justify-center flex-1 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:pointer-events-none"
                    aria-label="{{ __('vibe/input.increase_value') }}"
                >
                    <svg class="size-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                </button>
                <button 
                    type="button" 
                    tabindex="-1" 
                    @click.stop="stepDown()" 
                    :disabled="isDisabled || isReadonly || (min !== null && parseFloat(rawValue || 0) <= min)" 
                    class="px-1.5 text-muted-foreground hover:text-foreground hover:bg-muted/60 rounded-xs transition-colors flex items-center justify-center flex-1 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:pointer-events-none"
                    aria-label="{{ __('vibe/input.decrease_value') }}"
                >
                    <svg class="size-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </div>
        @endif

        <input 
            type="hidden" 
            x-ref="hiddenInput"
            @if($bindId)
                :id="{{ $bindId }}"
            @elseif($bindName)
                :id="'hidden-' + ({{ $bindName }})"
            @else
                id="{{ $id }}"
            @endif
            @if($name)
                name="{{ $name }}"
            @elseif($bindName)
                :name="{{ $bindName }}"
            @endif
            :value="isRaw ? rawValue : displayValue"
            @if($wireModel) wire:model="{{ $wireModel }}" @endif
        />
    </div>

    <vibe:partials.field-message
        :id="$id"
        :hasError="$hasError"
        :errorMessage="$errorMessage"
        :info="$info"
        :errorBindId="$bindName ? ('\'error-\' + (' . $bindName . ')') : null"
        :infoBindId="$bindName ? ('\'info-\' + (' . $bindName . ')') : null"
    />
</div>
