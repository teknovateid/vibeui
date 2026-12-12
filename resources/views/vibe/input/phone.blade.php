@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'country' => 'ID',
    'mask' => '+62 8##-####-####',
    'placeholder' => '+62 812-3456-7890',
    'description' => null,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary, outline, filled, flush, ghost
    'info' => null,
    'error' => null,
    'errorName' => null,
    'disabled' => false,
    'readonly' => false,
    'value' => null,
    'clean' => false,       // Jika true: POST/Livewire menerima digits bersih (tanpa +, -, spasi). Nilai: true, false, 'local', 'prefix'
    'cleanPrefix' => true,  // Jika true (default): sertakan kode negara (misal 628xx). false = lokal saja (08xx)
    'wrapperClass' => null,
    'animation' => false,
])

@php
    $wireModel = $attributes->wire('model')->value();
    $name = $name ?? ($wireModel ?: $attributes->whereStartsWith('wire:model')->first());
    $id = $id ?? ($name ?? 'phone-' . bin2hex(random_bytes(4)));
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

    // Clean mode logic
    $isClean = false;
    $withCleanPrefix = (bool) $cleanPrefix;

    if ($clean === true || $clean === 1 || $clean === '1' || $clean === 'true' || $clean === 'clean' || $clean === 'digits' || $clean === 'intl') {
        $isClean = true;
    } elseif ($clean === 'local') {
        $isClean = true;
        $withCleanPrefix = false;
    }

    if ($cleanPrefix === false || $cleanPrefix === 0 || $cleanPrefix === '0' || $cleanPrefix === 'false') {
        $withCleanPrefix = false;
    }

    // Resolve initial raw value (from old input, explicit value, or Livewire component property)
    $initialVal = '';
    if (!empty($name) && !is_array(old($name))) {
        $initialVal = (string) old($name, !is_array($value ?? null) ? ($value ?? '') : '');
    } elseif (!empty($value) && !is_array($value)) {
        $initialVal = (string) $value;
    }

    if ($initialVal === '' && !empty($wireModel) && isset($this) && is_object($this) && method_exists($this, 'getPropertyValue')) {
        try {
            $lwVal = data_get($this, $wireModel);
            if (!is_null($lwVal) && !is_array($lwVal)) {
                $initialVal = (string) $lwVal;
            }
        } catch (\Throwable $e) {
            // Ignore if property is inaccessible
        }
    }

    // Pre-calculate clean digits for initial HTML render of hidden input
    $initialCleanVal = '';
    if ($initialVal !== '') {
        $cleanDigits = preg_replace('/\D/', '', $initialVal);
        if ($cleanDigits !== '') {
            if (str_starts_with($mask, '+62') && str_starts_with($cleanDigits, '08')) {
                $cleanDigits = '62' . substr($cleanDigits, 1);
            }
            if (!$withCleanPrefix && str_starts_with($cleanDigits, '62')) {
                $cleanDigits = '0' . substr($cleanDigits, 2);
            }
            $initialCleanVal = $cleanDigits;
        }
    }

    [$sizeBase, $inputFontSize] = match ($size) {
        'xs' => ['h-7 text-xs rounded-md px-2.5', 'text-xs'],
        'sm' => ['h-8 text-xs rounded-md px-3', 'text-xs'],
        'lg' => ['h-10 text-sm rounded-lg px-4', 'text-sm'],
        'xl' => ['h-11 text-base rounded-xl px-5', 'text-base'],
        default => ['h-9 text-sm rounded-lg px-3.5', 'text-sm'],
    };

    $sizeClasses = $variant === 'flush'
        ? preg_replace('/rounded-\S+\s*px-\S+/', 'rounded-none px-0', $sizeBase)
        : $sizeBase;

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

<div {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input-phone w-full {$wrapperClass}")]) }} id="{{ $id }}-container">
    <vibe:partials.field-label
        :for="$isClean ? $id . '-display' : $id"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    <div 
        x-data="{
            phoneVal: '{{ addslashes((string) $initialVal) }}',
            maskPattern: '{{ $mask }}',
            cleanMode: {{ $isClean ? 'true' : 'false' }},
            withPrefix: {{ $withCleanPrefix ? 'true' : 'false' }},

            formatClean(val) {
                if (!val) return '';
                let digits = String(val).replace(/\D/g, '');
                if (!digits) return '';

                if (this.maskPattern.startsWith('+62') && digits.startsWith('08')) {
                    digits = '62' + digits.slice(1);
                }

                if (!this.withPrefix && digits.startsWith('62')) {
                    digits = '0' + digits.slice(2);
                }

                return digits;
            },

            get cleanVal() {
                return this.formatClean(this.phoneVal);
            },

            init() {
                if (this.cleanMode && this.$wire && '{{ $wireModel }}') {
                    let wireVal = this.$wire.get('{{ $wireModel }}');
                    if (wireVal && !this.phoneVal) {
                        this.phoneVal = this.applyMask(wireVal);
                    }
                }

                if (this.phoneVal) {
                    this.phoneVal = this.applyMask(this.phoneVal);
                }

                // If in clean mode, sync initial clean value to hidden input
                if (this.cleanMode && this.$refs.hiddenInput) {
                    this.$refs.hiddenInput.value = this.cleanVal;
                }

                // Watch Livewire property updates from backend
                if (this.cleanMode && window.Livewire && this.$wire && '{{ $wireModel }}') {
                    this.$watch('$wire.{{ $wireModel }}', (newVal) => {
                        let clean = this.formatClean(newVal);
                        if (clean !== this.cleanVal) {
                            this.phoneVal = this.applyMask(newVal || '');
                            if (this.$refs.hiddenInput) {
                                this.$refs.hiddenInput.value = this.cleanVal;
                            }
                        }
                    });
                }

                // Listen to external input/change on hidden input (e.g. vibe:form restoreFromStorage)
                this.$nextTick(() => {
                    let hidden = this.$refs.hiddenInput;
                    if (hidden) {
                        hidden.addEventListener('input', (e) => {
                            if (e.target.value !== this.cleanVal) {
                                this.phoneVal = this.applyMask(e.target.value || '');
                            }
                        });
                        hidden.addEventListener('change', (e) => {
                            if (e.target.value !== this.cleanVal) {
                                this.phoneVal = this.applyMask(e.target.value || '');
                            }
                        });
                    }
                });
            },

            applyMask(val) {
                if (!val) return '';
                let digits = String(val).replace(/\D/g, '');
                
                if (this.maskPattern.startsWith('+62') && digits.startsWith('08')) {
                    digits = '62' + digits.slice(1);
                }

                let digitIdx = 0;
                let masked = '';

                for (let i = 0; i < this.maskPattern.length && digitIdx < digits.length; i++) {
                    let patternChar = this.maskPattern[i];
                    if (patternChar === '#') {
                        masked += digits[digitIdx++];
                    } else {
                        masked += patternChar;
                        if (patternChar === digits[digitIdx]) {
                            digitIdx++;
                        }
                    }
                }

                return masked;
            },

            syncHidden() {
                if (this.cleanMode) {
                    let hidden = this.$refs.hiddenInput;
                    if (hidden) {
                        hidden.value = this.cleanVal;
                        hidden.dispatchEvent(new Event('input', { bubbles: true }));
                        hidden.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    this.$dispatch('phone-change', this.cleanVal);
                } else {
                    this.$dispatch('phone-change', this.phoneVal);
                }
            },

            handleInput(e) {
                let formatted = this.applyMask(e.target.value);
                this.phoneVal = formatted;
                e.target.value = formatted;
                this.syncHidden();
            }
        }"
        {{ $controlAttrBag->twMerge(['class' => $controlClasses]) }}
        onclick="if (!event.target.closest('button, a, input')) this.querySelector('input[type=tel]')?.focus()"
    >
        {{-- Country Icon/Prefix Indicator --}}
        <div class="flex items-center gap-1.5 mr-2 shrink-0 select-none text-muted-foreground pointer-events-none" aria-hidden="true">
            @if(strtoupper($country) === 'ID')
                {{-- Indonesian Flag SVG --}}
                <span class="vibe-phone-flag inline-flex flex-col w-4 h-3 rounded-sm overflow-hidden border border-border/80 shadow-2xs">
                    <span class="w-full h-1.5 bg-red-600"></span>
                    <span class="w-full h-1.5 bg-white"></span>
                </span>
                <svg class="size-3.5 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.05 6a5 5 0 0 1 3.95 3.95M14.05 2a9 9 0 0 1 9 9m-4.5 9c-1.39 1.39-3.23 1.98-5.04 1.57-3.9-.88-7.53-4.51-8.41-8.41-.41-1.81.18-3.65 1.57-5.04l1.45-1.45a2 2 0 0 1 2.83 0l2.12 2.12a2 2 0 0 1 0 2.83l-1.06 1.06a8.6 8.6 0 0 0 3.44 3.44l1.06-1.06a2 2 0 0 1 2.83 0l2.12 2.12a2 2 0 0 1 0 2.83l-1.45 1.45z" />
                </svg>
            @endif
        </div>

        {{-- Visible Masked Input --}}
        <input 
            type="tel"
            inputmode="tel"
            autocomplete="tel"
            x-ref="phoneInput"
            id="{{ $isClean ? $id . '-display' : $id }}"
            vibe:error="{{ $id }}-error"
            @if(!$isClean && $name) name="{{ $name }}" @endif
            x-model="phoneVal"
            @input="handleInput($event)"
            placeholder="{{ $placeholder }}"
            @if(!$isClean) {{ $attributes->whereStartsWith('wire:model') }} @endif
            @if($isRequired) required @endif
            @if($isDisabled) disabled @endif
            @if($isReadonly) readonly @endif
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
            {{ $attributes->whereDoesntStartWith(['wire:model'])->except(['class', 'disabled', 'readonly', 'required', 'id', 'name', 'value', 'type', 'placeholder']) }}
            class="w-full bg-transparent {{ $inputFontSize }} {{ $hasError ? 'text-destructive placeholder:text-destructive/50' : 'text-foreground placeholder:text-muted-foreground' }} focus:outline-none font-medium tabular-nums text-left disabled:pointer-events-none read-only:cursor-default"
        />

        @if($isClean)
            {{-- Hidden input carrying clean numeric value for Form POST & Livewire --}}
            <input 
                type="hidden" 
                x-ref="hiddenInput"
                id="{{ $id }}"
                @if($name) name="{{ $name }}" @endif
                value="{{ $initialCleanVal }}"
                :value="cleanVal"
                {{ $attributes->whereStartsWith('wire:model') }}
            />
        @endif
    </div>

    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" />
</div>
