@blaze

@props([
    'mode' => 'checkbox', // checkbox, switch
    'baseClass' => 'vibe-checkbox-group',
    'label' => null,
    'description' => null,
    'error' => null,
    'errorName' => null,
    'orientation' => 'vertical', // vertical, horizontal, grid
    'columns' => 2, // 1, 2, 3, 4
    'required' => false,
    'disabled' => false,
    'checkAll' => false,
    'checkAllLabel' => null,
    'checkAllDescription' => null,
    'variant' => 'primary',
    'size' => 'md',
    'labelPlacement' => 'right',
])

@php
    $groupId = $attributes->get('id') ?? ($baseClass . '-' . bin2hex(random_bytes(4)));
    $hasError = !empty($error) || ($errorName && $errors->has($errorName));
    $errorMessage = ($error && !is_bool($error)) ? $error : ($errorName ? $errors->first($errorName) : null);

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

    $normalizedCheckAll = is_string($checkAll) ? trim($checkAll) : $checkAll;
    $isCheckAllString = is_string($normalizedCheckAll)
        && $normalizedCheckAll !== ''
        && ! in_array(strtolower($normalizedCheckAll), ['true', 'false', '1', '0'], true);
    $showCheckAll = $isCheckAllString
        || filter_var($normalizedCheckAll, FILTER_VALIDATE_BOOLEAN);
    $resolvedCheckAllLabel = $checkAllLabel ?? ($isCheckAllString ? $normalizedCheckAll : __('vibe/common.select_all'));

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
    vibe:choice-group="{{ $mode }}"
    @if($disabled) disabled @endif
    @if($hasError) aria-invalid="true" @endif
    @if($describedByString) aria-describedby="{{ $describedByString }}" @endif
    {{ $attributes->twMerge(['class' => "{$baseClass} space-y-2"]) }}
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

    @if ($showCheckAll)
        <div class="pb-2 border-b border-border/60">
            @if ($mode === 'switch')
                <vibe:switch.all
                    :label="$resolvedCheckAllLabel"
                    :description="$checkAllDescription"
                    :variant="$variant"
                    :size="$size"
                    :label-placement="$labelPlacement"
                    :disabled="$disabled"
                />
            @else
                <vibe:checkbox.all
                    :label="$resolvedCheckAllLabel"
                    :description="$checkAllDescription"
                    :variant="$variant"
                    :size="$size"
                    :disabled="$disabled"
                />
            @endif
        </div>
    @endif

    <div class="{{ $layoutClasses }} pt-0.5">
        {{ $slot }}
    </div>

    <vibe:partials.field-message :id="$groupId" :hasError="$hasError" :errorMessage="$errorMessage" marginClass="mt-1" />
</fieldset>
