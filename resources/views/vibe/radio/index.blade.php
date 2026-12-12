@blaze

@props([
    'label' => null,
    'id' => null,
    'name' => null,
    'value' => null,
    'checked' => false,
    'description' => null,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary/default, secondary, success, warning, danger/destructive, info, card
    'color' => null, // optional color override: primary, secondary, success, warning, danger/destructive, info
    'card' => false,
    'error' => null,
    'errorName' => null,
    'info' => null,
    'disabled' => false,
    'wrapperClass' => null,
    'indicator' => true,
    'hideIndicator' => false,
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $safeNamePrefix = $name ? trim((string) preg_replace('/[^a-zA-Z0-9_-]+/', '-', $name), '-') : '';
    $safeValueSuffix = $value !== null ? trim((string) preg_replace('/[^a-zA-Z0-9_-]+/', '-', (string) $value), '-') : '';
    $id = $id ?? (($safeNamePrefix !== '' ? $safeNamePrefix : 'radio') . '-' . ($safeValueSuffix !== '' ? $safeValueSuffix : bin2hex(random_bytes(4))));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = ($error && !is_bool($error)) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isIndicatorHidden = $hideIndicator || $attributes->has('hide-indicator') || $attributes->has('hide_indicator');
    $indicatorVal = filter_var($indicator, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    $showIndicator = ($indicatorVal ?? (bool) $indicator) && !$isIndicatorHidden;

    $isCardVariant = str_starts_with((string) $variant, 'card');
    $isCard = $card || $isCardVariant || $attributes->has('card');

    $cardColor = null;
    if ($isCardVariant && $variant !== 'card') {
        $cardColor = str_replace(['card-', 'card_'], '', (string) $variant);
    }

    $resolvedVariant = $color ?? $cardColor ?? ($variant === 'card' ? 'primary' : $variant);
    if ($resolvedVariant === 'default') {
        $resolvedVariant = 'primary';
    }

    [$outerSizes, $dotSizes, $labelSizes, $descSizes] = match ($size) {
        'xs' => ['size-3', 'size-1', 'text-xs', 'text-[10px]'],
        'sm' => ['size-3.5', 'size-1.5', 'text-xs', 'text-[11px]'],
        'lg' => ['size-4.5', 'size-2', 'text-sm', 'text-xs'],
        'xl' => ['size-5', 'size-2.5', 'text-base', 'text-sm'],
        default => ['size-4', 'size-2', 'text-sm', 'text-xs'],
    };

    $uncheckedBase = 'border-input dark:border-foreground/30 hover:border-foreground/50 bg-background';

    // Outer circle variant colors
    $colorClasses = match ($resolvedVariant) {
        'secondary' => $hasError
            ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
            : "{$uncheckedBase} peer-checked:border-secondary-foreground/80 text-secondary-foreground peer-checked:bg-secondary/40",
        'success' => $hasError
            ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
            : "{$uncheckedBase} peer-checked:border-success text-success peer-checked:bg-success/5",
        'warning' => $hasError
            ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
            : "{$uncheckedBase} peer-checked:border-warning text-warning peer-checked:bg-warning/5",
        'danger', 'destructive' => $hasError
            ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
            : "{$uncheckedBase} peer-checked:border-destructive text-destructive peer-checked:bg-destructive/5",
        'info' => $hasError
            ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
            : "{$uncheckedBase} peer-checked:border-info text-info peer-checked:bg-info/5",
        default => $hasError
            ? 'border-destructive bg-background peer-checked:border-destructive text-destructive'
            : "{$uncheckedBase} peer-checked:border-primary text-primary peer-checked:bg-primary/5",
    };

    // Inner dot colors
    $dotColor = $hasError
        ? 'bg-destructive'
        : match ($resolvedVariant) {
            'secondary' => 'bg-secondary-foreground',
            'success' => 'bg-success',
            'warning' => 'bg-warning',
            'danger', 'destructive' => 'bg-destructive',
            'info' => 'bg-info',
            default => 'bg-primary',
        };

    // Card checked accent colors
    $cardCheckedClasses = match ($resolvedVariant) {
        'secondary' => 'has-checked:border-secondary-foreground/70 has-checked:ring-1 has-checked:ring-secondary-foreground/20 has-checked:bg-secondary/40 has-checked:hover:border-secondary-foreground/80 has-checked:hover:bg-secondary/60',
        'success' => 'has-checked:border-success has-checked:ring-1 has-checked:ring-success/20 has-checked:bg-success/5 has-checked:hover:border-success has-checked:hover:bg-success/10',
        'warning' => 'has-checked:border-warning has-checked:ring-1 has-checked:ring-warning/20 has-checked:bg-warning/5 has-checked:hover:border-warning has-checked:hover:bg-warning/10',
        'danger', 'destructive' => 'has-checked:border-destructive has-checked:ring-1 has-checked:ring-destructive/20 has-checked:bg-destructive/5 has-checked:hover:border-destructive has-checked:hover:bg-destructive/10',
        'info' => 'has-checked:border-info has-checked:ring-1 has-checked:ring-info/20 has-checked:bg-info/5 has-checked:hover:border-info has-checked:hover:bg-info/10',
        default => 'has-checked:border-primary has-checked:ring-1 has-checked:ring-primary/20 has-checked:bg-primary/5 has-checked:hover:border-primary has-checked:hover:bg-primary/10',
    };
    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);

    $hasXShow = $attributes->has('x-show');
    $xShow = $attributes->get('x-show');
    $hasXCloak = $attributes->has('x-cloak');
    $hasWireKey = $attributes->has('wire:key');
    $wireKey = $attributes->get('wire:key');

    $inputAttributes = $attributes->except(['x-show', 'x-cloak', 'wire:key', 'disabled']);
    $describedBy = [];
    if ($hasError && $errorMessage) {
        $describedBy[] = "{$id}-error";
    }
    if (!empty($description)) {
        $describedBy[] = "{$id}-description";
    }
    if ($info && !$hasError) {
        $describedBy[] = "{$id}-info";
    }
    $describedByString = !empty($describedBy) ? implode(' ', $describedBy) : null;
@endphp

<div
    class="{{ trim('vibe-radio ' . ($wrapperClass ?? '')) }}"
    @if($hasWireKey) wire:key="{{ $wireKey }}" @endif
    @if($hasXShow) x-show="{{ $xShow }}" @endif
    @if($hasXCloak) x-cloak @endif
>
    @if ($isCard)
        {{-- Card Variant --}}
        <label for="{{ $id }}" class="vibe-radio-card relative h-full flex items-start gap-3 p-3.5 border transition-all duration-150 cursor-pointer select-none {{ $hasError ? 'border-destructive/60 bg-destructive/5' : 'border-border bg-muted hover:bg-muted/80 hover:border-border/80' }} {{ $cardCheckedClasses }} has-focus-visible:ring-2 has-focus-visible:ring-ring has-disabled:opacity-50 has-disabled:pointer-events-none shadow-2xs">
            @if ($showIndicator)
                <div class="relative flex items-center justify-center shrink-0 mt-0.5">
                    <input
                        type="radio"
                        id="{{ $id }}"
                        @if($name) name="{{ $name }}" @endif
                        value="{{ $value }}"
                        vibe:error="{{ $id }}-error"
                        @if($hasError) aria-invalid="true" @else aria-invalid="false" @endif
                        @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @checked($checked)
                        @disabled($isDisabled)
                        {{ $inputAttributes->merge(['class' => 'peer absolute inset-0 opacity-0 w-full h-full cursor-pointer z-10 m-0']) }}
                    />
                    <div class="{{ $outerSizes }} {{ $colorClasses }} rounded-full border transition-all duration-150 flex items-center justify-center shadow-2xs peer-checked:[&_.radio-dot]:scale-100">
                        <span class="{{ $dotSizes }} {{ $dotColor }} rounded-full scale-0 radio-dot transition-transform duration-150"></span>
                    </div>
                </div>
            @else
                <input
                    type="radio"
                    id="{{ $id }}"
                    @if($name) name="{{ $name }}" @endif
                    value="{{ $value }}"
                    vibe:error="{{ $id }}-error"
                    @if($hasError) aria-invalid="true" @else aria-invalid="false" @endif
                    @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
                    @checked($checked)
                    @disabled($isDisabled)
                    {{ $inputAttributes->merge(['class' => 'peer sr-only']) }}
                />
            @endif

            <div class="flex-1 min-w-0">
                @if ($label)
                    <div class="{{ $labelSizes }} font-medium text-foreground leading-snug">
                        {{ $label }}
                    </div>
                @endif
                @if ($description)
                    <p id="{{ $id }}-description" class="{{ $descSizes }} text-muted-foreground mt-0.5 leading-relaxed">{{ $description }}</p>
                @endif
                @if ($slot->isNotEmpty())
                    <div class="{{ $label || $description ? 'mt-1.5' : ($labelSizes . ' font-medium text-foreground leading-snug') }}">
                        {{ $slot }}
                    </div>
                @endif
            </div>
        </label>
    @else
        {{-- Standard / Inline Variant --}}
        @php
            $hasInlineText = $label || $description || $slot->isNotEmpty();
            $inlineAlignClass = ($hasInlineText && $description) ? 'items-start' : 'items-center';
            $inlineIndicatorOffset = ($hasInlineText && $description) ? 'mt-0.5' : '';
        @endphp
        <label for="{{ $id }}" class="inline-flex {{ $inlineAlignClass }} gap-2.5 select-none cursor-pointer has-disabled:opacity-50 has-disabled:cursor-not-allowed has-disabled:pointer-events-none {{ $isDisabled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '' }}">
            @if ($showIndicator)
                <div class="relative flex items-center justify-center shrink-0 {{ $outerSizes }} {{ $inlineIndicatorOffset }}">
                    <input
                        type="radio"
                        id="{{ $id }}"
                        @if($name) name="{{ $name }}" @endif
                        value="{{ $value }}"
                        vibe:error="{{ $id }}-error"
                        @if($hasError) aria-invalid="true" @else aria-invalid="false" @endif
                        @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
                        @checked($checked)
                        @disabled($isDisabled)
                        {{ $inputAttributes->merge(['class' => 'peer absolute inset-0 opacity-0 w-full h-full cursor-pointer z-10 m-0']) }}
                    />
                    <div class="{{ $outerSizes }} {{ $colorClasses }} rounded-full border transition-all duration-150 flex items-center justify-center shadow-2xs peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-disabled:opacity-50 peer-disabled:pointer-events-none pointer-events-none peer-checked:[&_.radio-dot]:scale-100">
                        <span class="{{ $dotSizes }} {{ $dotColor }} rounded-full scale-0 radio-dot transition-transform duration-150"></span>
                    </div>
                </div>
            @else
                <input
                    type="radio"
                    id="{{ $id }}"
                    @if($name) name="{{ $name }}" @endif
                    value="{{ $value }}"
                    vibe:error="{{ $id }}-error"
                    @if($hasError) aria-invalid="true" @else aria-invalid="false" @endif
                    @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
                    @checked($checked)
                    @disabled($isDisabled)
                    {{ $inputAttributes->merge(['class' => 'peer sr-only']) }}
                />
            @endif

            @if ($hasInlineText)
                <div class="flex flex-col">
                    <span class="{{ $labelSizes }} font-medium leading-tight peer-disabled:opacity-50 {{ $hasError ? 'text-destructive' : 'text-foreground' }}">
                        {{ $label ?? $slot }}
                    </span>
                    @if ($description)
                        <p id="{{ $id }}-description" class="{{ $descSizes }} text-muted-foreground mt-0.5 leading-normal">{{ $description }}</p>
                    @endif
                </div>
            @endif
        </label>
    @endif

    {{-- Error / Info Message --}}
    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" marginClass="mt-1" />
</div>
