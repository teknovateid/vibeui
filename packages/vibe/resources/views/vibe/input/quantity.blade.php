@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'value' => null,
    'min' => 0,
    'max' => null,
    'step' => 1,
    'size' => 'md', // xs (28px), sm (32px), md (36px), lg (40px), xl (44px)
    'layout' => 'split', // split, grouped, stacked
    'variant' => 'default', // default, outline, filled, ghost
    'unit' => null,
    'description' => null,
    'info' => null,
    'error' => null,
    'errorName' => null,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => null,
    'allowZero' => true,
    'longPress' => true,
    'wrapperClass' => null,
    'animation' => false,
])

@php
    $wireModel = $attributes->wire('model')->value();
    $name = $name ?? ($wireModel ?: null);
    $id = $id ?? ($name ?? 'qty-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isRequired = $attributes->has('required') && $attributes->get('required') !== false;
    $isDecimalStep = str_contains((string) $step, '.');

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

    // Initial value resolution
    $effectiveMin = $min !== null ? (float) $min : ($allowZero ? 0 : 1);
    $initialRaw = null;
    if (!empty($name) && !is_array(old($name))) {
        $initialRaw = old($name, !is_array($value ?? null) ? ($value ?? null) : null);
    } elseif ($value !== null && !is_array($value)) {
        $initialRaw = $value;
    }
    $initialValue = $initialRaw !== null && is_numeric($initialRaw) ? (float) $initialRaw : $effectiveMin;

    // Sizing system (Harmonized with Vibe UI Density Scale)
    $isPill = str_contains($rawExtraClass, 'rounded-full');

    [$heightClass, $btnWidthClass, $iconSizeClass, $sizeRadius] = match ($size) {
        'xs' => ['h-7 text-xs', 'w-7', 'size-3', 'rounded-md'],
        'sm' => ['h-8 text-xs', 'w-8', 'size-3.5', 'rounded-md'],
        'lg' => ['h-10 text-sm', 'w-10', 'size-4.5', 'rounded-lg'],
        'xl' => ['h-11 text-base', 'w-11', 'size-5', 'rounded-xl'],
        default => ['h-9 text-sm', 'w-9', 'size-4', 'rounded-lg'],
    };

    $radiusClass = $isPill ? 'rounded-full' : $sizeRadius;

    $errorClasses = $hasError
        ? 'border-destructive focus-within:border-destructive focus-within:ring-destructive/20'
        : 'border-input focus-within:border-primary focus-within:ring-primary/20';

    $stateClasses = $isDisabled
        ? 'opacity-60 pointer-events-none bg-muted/40 cursor-not-allowed select-none'
        : ($isReadonly ? 'bg-muted/20 cursor-default' : '');

    $animationClass = match ($animation) {
        true, 'auto' => ($hasError ? 'animate-vibe-shake' : ''),
        'shake' => 'animate-vibe-shake',
        'pop', 'bounce' => 'animate-vibe-pop',
        'pulse' => 'animate-vibe-pulse',
        'wobble' => 'animate-vibe-wobble',
        default => '',
    };

    $btnSplitBg = $isDisabled
        ? 'bg-transparent'
        : ($isReadonly ? 'bg-muted/30' : 'bg-muted/50 hover:bg-muted');

    $variantClasses = $isDisabled || $isReadonly
        ? 'bg-transparent'
        : match ($variant) {
            'outline' => 'bg-transparent',
            'filled' => 'bg-muted/60',
            'ghost' => 'bg-transparent border-transparent',
            default => 'bg-background',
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

<div
    {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input-quantity w-full {$wrapperClass}")]) }}
    x-data="{
        value: {{ $initialValue }},
        min: {{ $min !== null ? (float) $min : 'null' }},
        max: {{ $max !== null ? (float) $max : 'null' }},
        step: {{ (float) $step }},
        allowZero: {{ $allowZero ? 'true' : 'false' }},
        longPress: {{ $longPress ? 'true' : 'false' }},
        isDisabled: {{ $isDisabled ? 'true' : 'false' }},
        isReadonly: {{ $isReadonly ? 'true' : 'false' }},
        holdTimeout: null,
        holdInterval: null,

        get precision() {
            const stepStr = this.step.toString();
            return stepStr.includes('.') ? stepStr.split('.')[1].length : 0;
        },

        canDecrement() {
            if (this.isDisabled || this.isReadonly) return false;
            if (this.min !== null) return this.value > this.min;
            return this.allowZero ? this.value > 0 : this.value > 1;
        },

        canIncrement() {
            if (this.isDisabled || this.isReadonly) return false;
            if (this.max !== null) return this.value < this.max;
            return true;
        },

        decrement() {
            if (!this.canDecrement()) return;
            const factor = Math.pow(10, this.precision);
            let next = Math.round((Number(this.value) - Number(this.step)) * factor) / factor;
            if (this.min !== null && next < this.min) next = this.min;
            if (!this.allowZero && next < 1) next = 1;
            this.setValue(next);
        },

        increment() {
            if (!this.canIncrement()) return;
            const factor = Math.pow(10, this.precision);
            let next = Math.round((Number(this.value) + Number(this.step)) * factor) / factor;
            if (this.max !== null && next > this.max) next = this.max;
            this.setValue(next);
        },

        setValue(val) {
            this.value = val;
            if (this.$refs.input) {
                this.$refs.input.value = val;
                this.$refs.input.dispatchEvent(new Event('input', { bubbles: true }));
                this.$refs.input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },

        onInput(e) {
            let val = e.target.value;
            if (val === '' || isNaN(val)) return;
            this.value = Number(val);
        },

        onBlur(e) {
            let val = Number(e.target.value);
            if (isNaN(val) || e.target.value.trim() === '') {
                val = this.min !== null ? this.min : (this.allowZero ? 0 : 1);
            }
            if (this.min !== null && val < this.min) val = this.min;
            if (!this.allowZero && val < 1) val = 1;
            if (this.max !== null && val > this.max) val = this.max;
            this.setValue(val);
        },

        startHold(action) {
            if (this.isDisabled || this.isReadonly) return;
            if (action === 'decrement' && !this.canDecrement()) return;
            if (action === 'increment' && !this.canIncrement()) return;

            this[action]();
            if (!this.longPress) return;

            this.clearHold();
            this.holdTimeout = setTimeout(() => {
                this.holdInterval = setInterval(() => {
                    if (action === 'decrement' && !this.canDecrement()) {
                        this.clearHold();
                        return;
                    }
                    if (action === 'increment' && !this.canIncrement()) {
                        this.clearHold();
                        return;
                    }
                    this[action]();
                }, 85);
            }, 300);
        },

        clearHold() {
            if (this.holdTimeout) {
                clearTimeout(this.holdTimeout);
                this.holdTimeout = null;
            }
            if (this.holdInterval) {
                clearInterval(this.holdInterval);
                this.holdInterval = null;
            }
        },

        init() {
            @if ($wireModel)
                this.$watch('value', (val) => {
                    @this?.set('{{ $wireModel }}', val);
                });
            @endif
        }
    }"
    @mouseup.window="clearHold()"
    @touchend.window="clearHold()"
    @mouseleave.window="clearHold()"
>
    <vibe:partials.field-label
        :for="$id"
        :label="$label"
        :required="$isRequired"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    {{-- Controls Wrapper --}}
    <div {{ $attributes->except(['wire:model', 'class', 'required', 'disabled', 'readonly', 'placeholder'])->merge(['class' => $controlAttrBag->twMerge(['class' => 'relative inline-flex items-center w-full'])->get('class')]) }}>

        @if ($layout === 'split')
            {{-- 1. LAYOUT SPLIT: [-] [ 10 pcs ] [+] --}}
            <div class="vibe-input-quantity-control inline-flex items-stretch w-full {{ $heightClass }} shadow-2xs {{ $radiusClass }} border divide-x overflow-hidden focus-within:ring-2 focus-within:ring-offset-0 {{ $errorClasses }} {{ $hasError ? 'divide-destructive' : 'divide-border' }} {{ $stateClasses }} {{ $animationClass }}">
                {{-- Decrement Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.decrease_value') }}"
                    @mousedown="startHold('decrement')"
                    @touchstart.passive="startHold('decrement')"
                    @click.prevent
                    :disabled="!canDecrement()"
                    class="inline-flex items-center justify-center {{ $btnWidthClass }} shrink-0 {{ $btnSplitBg }} text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-40 disabled:cursor-not-allowed select-none active:scale-[0.98]"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>

                {{-- Number Input --}}
                <div class="relative flex-1 min-w-0 flex items-center justify-center {{ $variantClasses }}">
                    <input
                        x-ref="input"
                        id="{{ $id }}"
                        @if ($name) name="{{ $name }}" @endif
                        vibe:error="{{ $id }}-error"
                        type="text"
                        inputmode="{{ $isDecimalStep ? 'decimal' : 'numeric' }}"
                        @if (!$isDecimalStep) pattern="[0-9]*" @endif
                        :value="value"
                        @input="onInput($event)"
                        @blur="onBlur($event)"
                        @keydown.up.prevent="increment()"
                        @keydown.down.prevent="decrement()"
                        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
                        @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @if ($isRequired) required @endif
                        @if ($isDisabled) disabled @endif
                        @if ($isReadonly) readonly @endif
                        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                        class="w-full h-full text-center font-semibold tabular-nums text-foreground bg-transparent border-0 focus:outline-none focus:ring-0 p-0 select-all disabled:cursor-not-allowed"
                    />

                    @if ($unit)
                        <span class="pr-2.5 text-xs text-muted-foreground select-none pointer-events-none shrink-0 font-medium">
                            {{ $unit }}
                        </span>
                    @endif
                </div>

                {{-- Increment Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.increase_value') }}"
                    @mousedown="startHold('increment')"
                    @touchstart.passive="startHold('increment')"
                    @click.prevent
                    :disabled="!canIncrement()"
                    class="inline-flex items-center justify-center {{ $btnWidthClass }} shrink-0 {{ $btnSplitBg }} text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-40 disabled:cursor-not-allowed select-none active:scale-[0.98]"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>
            </div>

        @elseif ($layout === 'grouped')
            {{-- 2. LAYOUT GROUPED: Pill Segmented Wrapper [-| 10 |+] --}}
            <div class="vibe-input-quantity-control inline-flex items-stretch w-full {{ $heightClass }} shadow-2xs {{ $radiusClass }} border {{ $errorClasses }} divide-x {{ $hasError ? 'divide-destructive' : 'divide-border' }} overflow-hidden {{ $variantClasses }} focus-within:ring-2 focus-within:ring-offset-0 {{ $stateClasses }} {{ $animationClass }}">
                {{-- Decrement Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.decrease_value') }}"
                    @mousedown="startHold('decrement')"
                    @touchstart.passive="startHold('decrement')"
                    @click.prevent
                    :disabled="!canDecrement()"
                    class="inline-flex items-center justify-center {{ $btnWidthClass }} shrink-0 text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed select-none active:scale-[0.98]"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>

                {{-- Center Display/Input --}}
                <div class="relative flex-1 min-w-0 flex items-center justify-center px-1">
                    <input
                        x-ref="input"
                        id="{{ $id }}"
                        @if ($name) name="{{ $name }}" @endif
                        vibe:error="{{ $id }}-error"
                        type="text"
                        inputmode="{{ $isDecimalStep ? 'decimal' : 'numeric' }}"
                        @if (!$isDecimalStep) pattern="[0-9]*" @endif
                        :value="value"
                        @input="onInput($event)"
                        @blur="onBlur($event)"
                        @keydown.up.prevent="increment()"
                        @keydown.down.prevent="decrement()"
                        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
                        @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @if ($isRequired) required @endif
                        @if ($isDisabled) disabled @endif
                        @if ($isReadonly) readonly @endif
                        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                        class="w-full h-full text-center font-semibold tabular-nums text-foreground bg-transparent border-0 focus:outline-none focus:ring-0 p-0 select-all disabled:opacity-50 disabled:cursor-not-allowed"
                    />

                    @if ($unit)
                        <span class="pr-2 text-xs text-muted-foreground select-none pointer-events-none shrink-0 font-medium">
                            {{ $unit }}
                        </span>
                    @endif
                </div>

                {{-- Increment Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.increase_value') }}"
                    @mousedown="startHold('increment')"
                    @touchstart.passive="startHold('increment')"
                    @click.prevent
                    :disabled="!canIncrement()"
                    class="inline-flex items-center justify-center {{ $btnWidthClass }} shrink-0 text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed select-none active:scale-[0.98]"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>
            </div>

        @elseif ($layout === 'stacked')
            {{-- 3. LAYOUT STACKED: Vertical Spinner Controls on the Right --}}
            <div class="vibe-input-quantity-control inline-flex items-stretch w-full {{ $heightClass }} shadow-2xs {{ $radiusClass }} border {{ $errorClasses }} overflow-hidden {{ $variantClasses }} focus-within:ring-2 focus-within:ring-offset-0 {{ $stateClasses }} {{ $animationClass }}">
                {{-- Input Display --}}
                <div class="relative flex-1 min-w-0 flex items-center px-3">
                    <input
                        x-ref="input"
                        id="{{ $id }}"
                        @if ($name) name="{{ $name }}" @endif
                        vibe:error="{{ $id }}-error"
                        type="text"
                        inputmode="{{ $isDecimalStep ? 'decimal' : 'numeric' }}"
                        @if (!$isDecimalStep) pattern="[0-9]*" @endif
                        :value="value"
                        @input="onInput($event)"
                        @blur="onBlur($event)"
                        @keydown.up.prevent="increment()"
                        @keydown.down.prevent="decrement()"
                        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
                        @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @if ($isRequired) required @endif
                        @if ($isDisabled) disabled @endif
                        @if ($isReadonly) readonly @endif
                        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                        class="w-full h-full text-left font-semibold tabular-nums text-foreground bg-transparent border-0 focus:outline-none focus:ring-0 p-0 select-all disabled:cursor-not-allowed"
                    />

                    @if ($unit)
                        <span class="pr-2 text-xs text-muted-foreground select-none pointer-events-none shrink-0 font-medium">
                            {{ $unit }}
                        </span>
                    @endif
                </div>

                {{-- Stacked Vertical Buttons --}}
                <div class="w-7 sm:w-8 shrink-0 flex flex-col border-l {{ $hasError ? 'border-destructive divide-destructive' : 'border-border divide-border' }} divide-y">
                    <button
                        type="button"
                        tabindex="-1"
                        aria-label="{{ __('vibe/input.increase_value') }}"
                        @mousedown="startHold('increment')"
                        @touchstart.passive="startHold('increment')"
                        @click.prevent
                        :disabled="!canIncrement()"
                        class="flex-1 flex items-center justify-center text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer select-none"
                    >
                        <svg class="size-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        tabindex="-1"
                        aria-label="{{ __('vibe/input.decrease_value') }}"
                        @mousedown="startHold('decrement')"
                        @touchstart.passive="startHold('decrement')"
                        @click.prevent
                        :disabled="!canDecrement()"
                        class="flex-1 flex items-center justify-center text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer select-none"
                    >
                        <svg class="size-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        @elseif ($layout === 'gap' || $layout === 'separated')
            {{-- 4. LAYOUT GAP: Detached Buttons with Gap [-] [ 10 ] [+] --}}
            <div class="inline-flex items-center gap-2 w-full {{ $stateClasses }} {{ $animationClass }}">
                {{-- Decrement Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.decrease_value') }}"
                    @mousedown="startHold('decrement')"
                    @touchstart.passive="startHold('decrement')"
                    @click.prevent
                    :disabled="!canDecrement()"
                    class="vibe-input-quantity-control inline-flex items-center justify-center {{ $btnWidthClass }} {{ $heightClass }} shrink-0 border {{ $hasError ? 'border-destructive/70' : 'border-input' }} bg-card hover:bg-muted text-foreground transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed select-none active:scale-[0.96] {{ $radiusClass }} shadow-2xs hover:border-border"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>

                {{-- Center Input Box --}}
                <div class="vibe-input-quantity-control relative flex-1 min-w-0 flex items-center justify-center {{ $heightClass }} border {{ $radiusClass }} {{ $variantClasses }} shadow-2xs focus-within:ring-2 focus-within:ring-offset-0 transition-all {{ $errorClasses }}">
                    <input
                        x-ref="input"
                        id="{{ $id }}"
                        @if ($name) name="{{ $name }}" @endif
                        vibe:error="{{ $id }}-error"
                        type="text"
                        inputmode="{{ $isDecimalStep ? 'decimal' : 'numeric' }}"
                        @if (!$isDecimalStep) pattern="[0-9]*" @endif
                        :value="value"
                        @input="onInput($event)"
                        @blur="onBlur($event)"
                        @keydown.up.prevent="increment()"
                        @keydown.down.prevent="decrement()"
                        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
                        @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @if ($isRequired) required @endif
                        @if ($isDisabled) disabled @endif
                        @if ($isReadonly) readonly @endif
                        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                        class="w-full h-full text-center font-semibold tabular-nums text-foreground bg-transparent border-0 focus:outline-none focus:ring-0 px-2 py-0 select-all disabled:cursor-not-allowed"
                    />

                    @if ($unit)
                        <span class="pr-2.5 text-xs text-muted-foreground select-none pointer-events-none shrink-0 font-medium">
                            {{ $unit }}
                        </span>
                    @endif
                </div>

                {{-- Increment Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.increase_value') }}"
                    @mousedown="startHold('increment')"
                    @touchstart.passive="startHold('increment')"
                    @click.prevent
                    :disabled="!canIncrement()"
                    class="vibe-input-quantity-control inline-flex items-center justify-center {{ $btnWidthClass }} {{ $heightClass }} shrink-0 border {{ $hasError ? 'border-destructive/70' : 'border-input' }} bg-card hover:bg-muted text-foreground transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed select-none active:scale-[0.96] {{ $radiusClass }} shadow-2xs hover:border-border"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>
            </div>

        @elseif ($layout === 'subtle' || $layout === 'minimal')
            {{-- 5. LAYOUT SUBTLE / MINIMAL: Floating Pill Buttons with Soft Background --}}
            <div class="vibe-input-quantity-control inline-flex items-center gap-2 w-full p-1 bg-muted/50 {{ $isPill ? 'rounded-full' : 'rounded-xl' }} border {{ $hasError ? 'border-destructive focus-within:ring-2 focus-within:ring-destructive/20' : 'border-border/40 focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary' }} focus-within:ring-offset-0 {{ $stateClasses }} {{ $animationClass }}">
                {{-- Decrement Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.decrease_value') }}"
                    @mousedown="startHold('decrement')"
                    @touchstart.passive="startHold('decrement')"
                    @click.prevent
                    :disabled="!canDecrement()"
                    class="vibe-input-quantity-control inline-flex items-center justify-center {{ $btnWidthClass }} {{ $heightClass }} shrink-0 {{ $radiusClass }} bg-background hover:bg-card text-foreground shadow-2xs transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed select-none active:scale-[0.96]"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>

                {{-- Center Input --}}
                <div class="relative flex-1 min-w-0 flex items-center justify-center">
                    <input
                        x-ref="input"
                        id="{{ $id }}"
                        @if ($name) name="{{ $name }}" @endif
                        vibe:error="{{ $id }}-error"
                        type="text"
                        inputmode="{{ $isDecimalStep ? 'decimal' : 'numeric' }}"
                        @if (!$isDecimalStep) pattern="[0-9]*" @endif
                        :value="value"
                        @input="onInput($event)"
                        @blur="onBlur($event)"
                        @keydown.up.prevent="increment()"
                        @keydown.down.prevent="decrement()"
                        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
                        @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @if ($isRequired) required @endif
                        @if ($isDisabled) disabled @endif
                        @if ($isReadonly) readonly @endif
                        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                        class="w-full h-full text-center font-semibold tabular-nums text-foreground bg-transparent border-0 focus:outline-none focus:ring-0 p-0 select-all disabled:opacity-50 disabled:cursor-not-allowed"
                    />

                    @if ($unit)
                        <span class="pr-2 text-xs text-muted-foreground select-none pointer-events-none shrink-0 font-medium">
                            {{ $unit }}
                        </span>
                    @endif
                </div>

                {{-- Increment Button --}}
                <button
                    type="button"
                    tabindex="-1"
                    aria-label="{{ __('vibe/input.increase_value') }}"
                    @mousedown="startHold('increment')"
                    @touchstart.passive="startHold('increment')"
                    @click.prevent
                    :disabled="!canIncrement()"
                    class="vibe-input-quantity-control inline-flex items-center justify-center {{ $btnWidthClass }} {{ $heightClass }} shrink-0 {{ $radiusClass }} bg-background hover:bg-card text-foreground shadow-2xs transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-30 disabled:cursor-not-allowed select-none active:scale-[0.96]"
                >
                    <svg class="{{ $iconSizeClass }} shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </button>
            </div>
        @endif

    </div>

    {{-- Error Message / Helper Info --}}
    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" />
</div>
