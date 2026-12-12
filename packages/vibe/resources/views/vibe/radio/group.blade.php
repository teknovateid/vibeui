@blaze

@props([
    'label' => null,
    'name' => null,
    'description' => null,
    'error' => null,
    'errorName' => null,
    'orientation' => 'vertical', // vertical, horizontal, grid
    'columns' => 2, // 1, 2, 3, 4
    'required' => false,
    'disabled' => false,
])

@php
    $groupId = $attributes->get('id') ?? ('vibe-radio-group-' . bin2hex(random_bytes(4)));
    $errorKey = $errorName ?? ($name ? str_replace(['[', ']'], ['.', ''], rtrim($name, ']')) : null);
    $hasError = !empty($error) || ($errorKey && $errors->has($errorKey));
    $errorMessage = ($error && !is_bool($error)) ? $error : ($errorKey ? $errors->first($errorKey) : null);

    $gridCols = match ((int) $columns) {
        1 => 'grid-cols-1',
        3 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3',
        4 => 'grid-cols-1 sm:grid-cols-2 md:grid-cols-4',
        default => 'grid-cols-1 sm:grid-cols-2',
    };

    $layoutClasses = match ($orientation) {
        'horizontal' => 'flex flex-wrap items-center gap-4 sm:gap-6',
        'grid' => "grid {$gridCols} gap-3",
        default => 'flex flex-col gap-2.5',
    };

    $describedBy = [];
    if ($hasError && $errorMessage) {
        $describedBy[] = "{$groupId}-error";
    }
    if ($description) {
        $describedBy[] = "{$groupId}-description";
    }
    $describedByString = !empty($describedBy) ? implode(' ', $describedBy) : null;
@endphp

<fieldset
    @if($disabled) disabled @endif
    @if($hasError) aria-invalid="true" @endif
    @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
    {{ $attributes->twMerge(['class' => 'vibe-radio-group space-y-2']) }}
>
    @if ($label)
        <legend class="text-xs font-semibold text-foreground select-none">
            {{ $label }}
            @if ($required)
                <span class="text-destructive font-bold ml-0.5" aria-hidden="true">*</span>
            @endif
        </legend>
    @endif

    @if ($description)
        <p id="{{ $groupId }}-description" class="text-xs text-muted-foreground">{{ $description }}</p>
    @endif

    <div class="{{ $layoutClasses }} pt-0.5">
        {{ $slot }}
    </div>

    <vibe:partials.field-message :id="$groupId" :hasError="$hasError" :errorMessage="$errorMessage" marginClass="mt-1" />
</fieldset>
