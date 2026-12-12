@blaze

@props([
    'label' => null,
    'id' => null,
    'type' => 'text',
    'name' => null,
    'description' => null,
    'size' => 'md', // xs, sm, md, lg, xl
    'variant' => 'primary', // primary, outline, filled, flush, ghost
    'info' => null,
    'error' => null,
    'errorName' => null,
    'wrapperClass' => null,
    'icon' => null,
    'trailingIcon' => null,
    'prefix' => null,
    'suffix' => null,
    'disabled' => false,
    'readonly' => false,
    'viewable' => false,
    'animation' => false,
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $id = $id ?? ($name ?? 'input-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);

    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = $error && !is_bool($error) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isViewable = ($viewable || $attributes->has('viewable')) && $type === 'password';

    $hasLeading = isset($icon) || !empty($prefix);
    $hasTrailing = isset($trailingIcon) || !empty($suffix) || $isViewable;

    // Split incoming class attribute into outer layout utilities vs inner control classes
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

    // Outer control box classes (holds border, background, focus ring, rounded, height)
    $baseControlClasses = 'vibe-input-control relative w-full flex items-center transition-colors duration-150 cursor-text overflow-hidden';

    [$sizeHeightText, $sizeRadius, $leadingPadding, $trailingPadding, $plDefault, $prDefault, $addonIconClass, $toggleIconSize, $affixTextClass, $inputFontSize] = match ($size) {
        'xs' => ['h-7 text-xs', 'rounded-md', 'pl-2 pr-1', 'pr-2 pl-1', 'pl-2.5 ', 'pr-2.5', 'size-3.5 [&>svg]:size-3.5', 'size-3.5', 'text-xs', 'text-xs'],
        'sm' => ['h-8 text-xs', 'rounded-md', 'pl-2.5 pr-1.5', 'pr-2.5 pl-1.5', 'pl-3 ', 'pr-3', 'size-3.5 [&>svg]:size-3.5', 'size-3.5', 'text-xs', 'text-xs'],
        'lg' => ['h-10 text-sm', 'rounded-lg', 'pl-3.5 pr-2', 'pr-3.5 pl-2', 'pl-4 ', 'pr-4', 'size-4.5 [&>svg]:size-4.5', 'size-4.5', 'text-sm', 'text-sm'],
        'xl' => ['h-11 text-base', 'rounded-xl', 'pl-4 pr-2.5', 'pr-4 pl-2.5', 'pl-5 ', 'pr-5', 'size-5 [&>svg]:size-5', 'size-5', 'text-sm', 'text-base'],
        default => ['h-9 text-sm', 'rounded-lg', 'pl-3 pr-1.5', 'pr-3 pl-1.5', 'pl-3.5 ', 'pr-3.5', 'size-4 [&>svg]:size-4', 'size-4', 'text-xs', 'text-sm'],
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

    // Padding for addons and input
    if ($variant === 'flush') {
        $leadingPadding = 'pl-0 pr-1.5';
        $trailingPadding = 'pr-0 pl-1.5';
        $inputPadding = 'px-0';
    } else {
        $inputPadding = ($hasLeading ? 'pl-0 ' : $plDefault) . ($hasTrailing ? 'pr-0' : $prDefault);
    }

    $inputTextColor = $hasError ? 'text-destructive placeholder:text-destructive/50' : 'text-foreground placeholder:text-muted-foreground';
    $inputClasses = trim("w-full flex-1 min-w-0 h-full bg-transparent border-0 py-0 focus:outline-none focus:ring-0 {$inputFontSize} {$inputPadding} {$inputTextColor} disabled:pointer-events-none read-only:cursor-default");

    // Compute ARIA describedby IDs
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

<div {{ $wrapperAttrBag->twMerge(['class' => trim("vibe-input w-full {$wrapperClass}")]) }}>
    <vibe:partials.field-label
        :for="$id"
        :label="$label"
        :required="$attributes->has('required') && $attributes->get('required') !== false"
        :description="$description"
        :descriptionId="$id . '-description'"
    />

    <div @if($isViewable) x-data="{ showPassword: false }" @endif {{ $controlAttrBag->twMerge(['class' => $controlClasses]) }} onclick="if (!event.target.closest('button, a, input')) this.querySelector('input')?.focus()">
        @if ($hasLeading)
            <div class="flex items-center {{ $leadingPadding }} gap-1.5 shrink-0 text-muted-foreground select-none pointer-events-none [&_button]:pointer-events-auto [&_a]:pointer-events-auto">
                @if (isset($icon))
                    <span class="{{ $addonIconClass }} flex items-center justify-center shrink-0">{{ $icon }}</span>
                @endif
                @if (!empty($prefix))
                    <span class="font-medium {{ $affixTextClass }} select-none">{{ $prefix }}</span>
                @endif
            </div>
        @endif

        <input @if($isViewable) :type="showPassword ? 'text' : 'password'" @else type="{{ $type }}" @endif id="{{ $id }}" @if ($name) name="{{ $name }}" @endif vibe:error="{{ $id }}-error" @if ($hasError) aria-invalid="true" @else aria-invalid="false" @endif @if ($describedByString) aria-describedby="{{ $describedByString }}" @endif @if ($isDisabled) disabled @endif @if ($isReadonly) readonly @endif {{ $attributes->except(['class', 'disabled', 'readonly'])->twMerge(['class' => $inputClasses]) }}>

        @if ($hasTrailing)
            <div class="flex items-center {{ $trailingPadding }} gap-1.5 shrink-0 text-muted-foreground select-none pointer-events-none [&_button]:pointer-events-auto [&_a]:pointer-events-auto">
                @if (!empty($suffix))
                    <span class="font-medium {{ $affixTextClass }} select-none">{{ $suffix }}</span>
                @endif
                @if (isset($trailingIcon))
                    <span class="{{ $addonIconClass }} flex items-center justify-center shrink-0">{{ $trailingIcon }}</span>
                @endif
                @if ($isViewable)
                    <button 
                        type="button" 
                        @click.stop="showPassword = !showPassword" 
                        class="inline-flex items-center justify-center min-w-6 min-h-6 text-muted-foreground hover:text-foreground rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer"
                        aria-label="{{ __('vibe/input.toggle_password') }}"
                        :aria-pressed="showPassword"
                    >
                        <svg x-show="!showPassword" class="{{ $toggleIconSize }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="{{ $toggleIconSize }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 2l20 20M9.88 9.88A3 3 0 1 0 14.12 14.12M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                        </svg>
                    </button>
                @endif
            </div>
        @endif
    </div>

    <vibe:partials.field-message :id="$id" :hasError="$hasError" :errorMessage="$errorMessage" :info="$info" />
</div>
