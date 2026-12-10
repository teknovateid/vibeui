@blaze

@props([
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

<vibe:partials.choice-group
    mode="switch"
    base-class="vibe-switch-group"
    :label="$label"
    :description="$description"
    :error="$error"
    :error-name="$errorName"
    :orientation="$orientation"
    :columns="$columns"
    :required="$required"
    :disabled="$disabled"
    :check-all="$checkAll"
    :check-all-label="$checkAllLabel"
    :check-all-description="$checkAllDescription"
    :variant="$variant"
    :size="$size"
    :label-placement="$labelPlacement"
    {{ $attributes }}
>
    {{ $slot }}
</vibe:partials.choice-group>
