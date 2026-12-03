@blaze

@props([
    'id' => null,
    'name' => 'value',
    'value' => null,
    'displayValue' => null,
    'type' => 'text',          // text, email, url, tel, number, date, datetime, time, textarea, select
    'options' => [],           // ['a' => 'A'] or [['value' => 'a', 'label' => 'A']]
    'searchable' => false,
    'clearable' => false,
    'native' => false,         // Force native HTML select/date/textarea instead of Vibe widgets
    'label' => null,
    'description' => null,
    'placeholder' => null,
    'emptyText' => null,
    'variant' => 'ghost',      // ghost, outline, underline, flush
    'size' => 'md',            // xs, sm, md, lg, xl
    'trigger' => 'click',      // click, dblclick, button
    'icon' => null,            // Optional developer-supplied icon prop or icon slot
    'showEditIcon' => true,    // Visibility of custom icon slot when provided: true, 'hover', false
    'block' => false,
    'actions' => false,
    'actionLayout' => 'auto',  // auto, inline, below
    'saveOnBlur' => 'auto',    // auto (true when actions=false, false when actions=true), true, false
    'saveOnChange' => 'auto',  // auto (true when actions=false for select/date/time), true, false
    'submitOnEnter' => true,
    'autoResize' => true,
    'rows' => 3,
    'disabled' => false,
    'readonly' => false,
    'required' => false,
    'error' => null,
    'errorName' => null,
    'savedToast' => false,     // Optional client-side toast on commit (true, false, or custom message string)
    // Optional standalone endpoint shorthand (use wrapping vibe:form for advanced REST config or multi-field updates)
    'url' => null,
    'method' => 'PATCH',
    // Livewire integration
    'wireSave' => null,
    'wireParams' => [],
    // Labels & styling
    'editLabel' => null,
    'saveLabel' => null,
    'cancelLabel' => null,
    'wrapperClass' => null,
])

@php
    $instanceId = $id ?? 'vibe-editable-' . uniqid();
    $wireModelAttr = $attributes->wire('model');
    $wireModelName = $wireModelAttr ? ($wireModelAttr->value() ?: null) : null;
    $resolvedName = ($name !== 'value' || ! $wireModelName) ? (string) $name : $wireModelName;

    $resolvedMode = (! empty($wireModelName) || ! empty($wireSave))
        ? 'livewire'
        : (! empty($url) ? 'api' : 'form');

    $normalizedOptions = [];
    if (is_array($options)) {
        foreach ($options as $optKey => $optVal) {
            if (is_array($optVal) && array_key_exists('value', $optVal)) {
                $normalizedOptions[] = [
                    'value' => (string) $optVal['value'],
                    'label' => (string) ($optVal['label'] ?? $optVal['value']),
                ];
            } else {
                $normalizedOptions[] = [
                    'value' => (string) $optKey,
                    'label' => (string) $optVal,
                ];
            }
        }
    }

    $hasValueProp = $value !== null;
    $isJsonValue = is_array($value) || is_object($value);
    $rawValue = $hasValueProp
        ? ($isJsonValue ? json_encode($value) : (string) $value)
        : '';

    $resolvedDisplayText = $displayValue !== null ? (string) $displayValue : null;
    if ($resolvedDisplayText === null) {
        if ($type === 'select' && $hasValueProp && ! $isJsonValue) {
            foreach ($normalizedOptions as $opt) {
                if ($opt['value'] === $rawValue) {
                    $resolvedDisplayText = $opt['label'];
                    break;
                }
            }
        }
        if ($resolvedDisplayText === null) {
            $resolvedDisplayText = $isJsonValue
                ? implode(', ', array_map('strval', (array) $value))
                : $rawValue;
        }
    }

    $resolvedEmptyText = (string) ($emptyText ?? $placeholder ?? __('vibe/editable.empty'));
    $hasDisplayText = trim((string) $resolvedDisplayText) !== '';
    $textForDisplay = $hasDisplayText ? $resolvedDisplayText : $resolvedEmptyText;

    $isDisabled = $disabled || ($attributes->has('disabled') && $attributes->get('disabled') !== false);
    $isReadonly = $readonly || ($attributes->has('readonly') && $attributes->get('readonly') !== false);
    $isInteractive = ! $isDisabled && ! $isReadonly;

    $normalizedSize = in_array((string) $size, ['xs', 'sm', 'md', 'lg', 'xl'], true) ? (string) $size : 'md';
    [$triggerHeightTextClasses, $triggerPadRadiusClasses, $iconBoxClass, $editBtnSize] = match ($normalizedSize) {
        'xs' => ['min-h-6 py-0.5 text-xs gap-1', 'px-1.5 rounded-sm', 'size-3 [&>svg]:size-3', 'min-h-6 min-w-6 text-xs rounded-sm'],
        'sm' => ['min-h-7 py-0.5 text-xs gap-1.5', 'px-2 rounded-md', 'size-3.5 [&>svg]:size-3.5', 'min-h-7 min-w-7 text-xs rounded-md'],
        'lg' => ['min-h-9 py-1.5 text-sm gap-2', 'px-3 rounded-lg', 'size-4 [&>svg]:size-4', 'min-h-8 min-w-8 text-sm rounded-lg'],
        'xl' => ['min-h-10 py-2 text-base gap-2', 'px-3.5 rounded-xl', 'size-4 [&>svg]:size-4', 'min-h-9 min-w-9 text-sm rounded-xl'],
        default => ['min-h-8 py-1 text-sm gap-1.5', 'px-2.5 rounded-md', 'size-3.5 [&>svg]:size-3.5', 'min-h-7 min-w-7 text-xs rounded-md'],
    };
    $triggerSizeClasses = $triggerHeightTextClasses . ((string) $variant === 'flush' ? '' : ' ' . $triggerPadRadiusClasses);

    $variantClasses = match ((string) $variant) {
        'outline' => 'border border-border/80 bg-background hover:border-primary/50 hover:bg-muted/30 shadow-2xs',
        'underline' => 'border-b border-dashed border-muted-foreground/45 rounded-none px-0.5 hover:border-primary hover:bg-muted/40',
        'flush' => 'border border-transparent px-1.5 hover:bg-muted/60 rounded-md',
        default => 'border border-transparent hover:bg-muted/70 hover:text-foreground',
    };

    $textFlowClass = $type === 'textarea'
        ? 'whitespace-pre-line break-words'
        : ($block ? 'truncate' : 'whitespace-nowrap');

    $resolvedAriaLabel = $attributes->get('aria-label')
        ?? __('vibe/editable.edit_aria', ['label' => $label ? "{$label}: {$textForDisplay}" : $textForDisplay]);
    $resolvedErrorKey = $errorName ?? $wireModelName ?? $resolvedName;
    $hasServerError = ! empty($error) || ($resolvedErrorKey && isset($errors) && $errors->has($resolvedErrorKey));
    $serverErrorMessage = ($error && ! is_bool($error))
        ? (string) $error
        : ($resolvedErrorKey && isset($errors) && $errors->has($resolvedErrorKey) ? $errors->first($resolvedErrorKey) : null);

    $hasCustomIcon = isset($icon) && trim((string) $icon) !== '';

    $showIconMode = ($showEditIcon === false || $showEditIcon === 'false' || $showEditIcon === 0 || $showEditIcon === '0')
        ? 'none'
        : ($showEditIcon === 'hover' ? 'hover' : 'always');

    $iconVisibilityClasses = $showIconMode === 'always'
        ? 'opacity-65 group-hover/editable:opacity-100'
        : 'opacity-0 group-hover/editable:opacity-75 group-focus-within/editable:opacity-100';

    $hostAttrs = [
        'vibe:editable' => '',
        'vibe:editable:mode' => $resolvedMode,
        'vibe:editable:value' => $rawValue,
        'vibe:editable:name' => $resolvedName,
    ];

    if ($isJsonValue) {
        $hostAttrs['vibe:editable:value-type'] = 'json';
    }
    if ($hasValueProp) {
        $hostAttrs['vibe:editable:has-value'] = '1';
    }
    if ($displayValue !== null) {
        $hostAttrs['vibe:editable:display-value'] = (string) $displayValue;
    }
    if ($type !== 'text') {
        $hostAttrs['vibe:editable:type'] = $type;
    }
    if (! empty($normalizedOptions)) {
        $hostAttrs['vibe:editable:options'] = json_encode($normalizedOptions);
    }
    if ($normalizedSize !== 'md') {
        $hostAttrs['vibe:editable:size'] = $normalizedSize;
    }
    if ($label) {
        $hostAttrs['vibe:editable:label'] = $label;
    }
    if ($placeholder !== null) {
        $hostAttrs['vibe:editable:placeholder'] = $placeholder;
    }
    if ($emptyText !== null || $placeholder !== null) {
        $hostAttrs['vibe:editable:empty-text'] = $resolvedEmptyText;
    }
    if ($trigger !== 'click') {
        $hostAttrs['vibe:editable:trigger'] = $trigger;
    }
    if ($block) {
        $hostAttrs['vibe:editable:block'] = 'true';
    }
    if ($actions) {
        $hostAttrs['vibe:editable:actions'] = 'true';
    }
    if ($actionLayout !== 'auto') {
        $hostAttrs['vibe:editable:action-layout'] = $actionLayout;
    }
    $resolvedSaveOnBlur = ($saveOnBlur === 'auto' || $saveOnBlur === null)
        ? ! $actions
        : filter_var($saveOnBlur, FILTER_VALIDATE_BOOLEAN);
    if ($resolvedSaveOnBlur) {
        $hostAttrs['vibe:editable:save-on-blur'] = 'true';
    } elseif ($saveOnBlur !== 'auto' && $saveOnBlur !== null) {
        $hostAttrs['vibe:editable:save-on-blur'] = 'false';
    }
    if ($saveOnChange === 'auto' || $saveOnChange === null) {
        $resolvedSaveOnChange = ! $actions && in_array($type, ['select', 'date', 'datetime', 'time'], true);
    } else {
        $resolvedSaveOnChange = filter_var($saveOnChange, FILTER_VALIDATE_BOOLEAN);
    }
    if ($resolvedSaveOnChange) {
        $hostAttrs['vibe:editable:save-on-change'] = 'true';
    }
    if (! $submitOnEnter) {
        $hostAttrs['vibe:editable:submit-on-enter'] = 'false';
    }
    if (! $autoResize) {
        $hostAttrs['vibe:editable:auto-resize'] = 'false';
    }
    if ((int) $rows !== 3) {
        $hostAttrs['vibe:editable:rows'] = (string) (int) $rows;
    }
    if ($required) {
        $hostAttrs['vibe:editable:required'] = 'true';
    }
    if ($isDisabled) {
        $hostAttrs['vibe:editable:disabled'] = 'true';
    }
    if ($isReadonly) {
        $hostAttrs['vibe:editable:readonly'] = 'true';
    }
    if ($resolvedErrorKey !== $resolvedName) {
        $hostAttrs['vibe:editable:error-name'] = $resolvedErrorKey;
    }
    if ($wireModelName) {
        $hostAttrs['vibe:editable:wire-model'] = $wireModelName;
    }
    if ($wireSave) {
        $hostAttrs['vibe:editable:wire-save'] = $wireSave;
    }
    if (! empty($wireParams)) {
        $hostAttrs['vibe:editable:wire-params'] = is_string($wireParams) ? $wireParams : json_encode(array_values((array) $wireParams));
    }
    if ($url) {
        $hostAttrs['vibe:editable:url'] = $url;
        if (strtoupper((string) $method) !== 'PATCH') {
            $hostAttrs['vibe:editable:method'] = strtoupper((string) $method);
        }
    }
    if ($savedToast !== false && $savedToast !== null) {
        $hostAttrs['vibe:editable:saved-toast'] = is_string($savedToast) && trim($savedToast) !== '' ? $savedToast : 'true';
    }
    if ($saveLabel) {
        $hostAttrs['vibe:editable:save-label'] = $saveLabel;
    }
    if ($cancelLabel) {
        $hostAttrs['vibe:editable:cancel-label'] = $cancelLabel;
    }

    $forwarded = $attributes
        ->except(['class', 'id', 'disabled', 'readonly', 'type', 'aria-label'])
        ->whereDoesntStartWith('wire:model');
@endphp

@pushOnce('head', 'vibe-editable-scripts')
    @vite('resources/js/vibe/editable.js')
    <script data-navigate-once="true">
        window.VibeEditableI18n = Object.assign(@js(__('vibe/editable')), window.VibeEditableI18n || {});
    </script>
@endPushOnce

<span
    id="{{ $instanceId }}"
    {{ $forwarded->merge($hostAttrs) }}
    {{ $attributes->only('class')->twMerge(['class' => trim('vibe-editable relative group/editable max-w-full ' . ($block ? 'flex flex-col w-full' : 'inline-flex flex-col align-middle') . ' ' . ($isDisabled ? 'opacity-55 pointer-events-none' : '') . ' ' . $wrapperClass)]) }}
>
    @if ($label || $description)
        <vibe:partials.field-label
            :label="$label"
            :required="$required"
            :description="$description"
            :descriptionId="$instanceId . '-description'"
        />
    @endif

    @if (! $isInteractive)
        <span class="vibe-editable-static inline-flex items-center max-w-full text-foreground {{ $triggerSizeClasses }} {{ $block ? 'w-full' : '' }}">
            <span class="vibe-editable-text truncate {{ ! $hasDisplayText ? 'text-muted-foreground italic' : '' }}">@if(isset($display)){{ $display }}@else{{ $textForDisplay }}@endif</span>
        </span>
    @elseif ($trigger === 'button')
        <span class="vibe-editable-display-wrap inline-flex items-center gap-1.5 max-w-full {{ $block ? 'w-full justify-between' : '' }}">
            @if (isset($prefix))
                <span class="vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground">{{ $prefix }}</span>
            @endif
            <span class="vibe-editable-text min-w-0 {{ $textFlowClass }} {{ ! $hasDisplayText ? 'text-muted-foreground italic' : 'text-foreground' }}">@if(isset($display)){{ $display }}@else{{ $textForDisplay }}@endif</span>
            @if (isset($suffix))
                <span class="vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground">{{ $suffix }}</span>
            @endif
            <button
                type="button"
                class="vibe-editable-trigger inline-flex items-center justify-center gap-1 shrink-0 border {{ $hasCustomIcon ? 'border-transparent' : 'border-border/80 bg-background px-2 font-medium shadow-2xs' }} text-muted-foreground hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer {{ $editBtnSize }}"
                aria-label="{{ $resolvedAriaLabel }}"
                aria-expanded="false"
                @if($description) aria-describedby="{{ $instanceId }}-description" @endif
            >
                @if ($hasCustomIcon && $showIconMode !== 'none')
                    <span class="vibe-editable-icon inline-flex items-center justify-center shrink-0 [&>svg]:shrink-0 {{ $iconBoxClass }}" aria-hidden="true">{{ $icon }}</span>
                @else
                    <span>{{ $editLabel ?? __('vibe/editable.edit_label') }}</span>
                @endif
            </button>
        </span>
    @else
        <button
            type="button"
            class="vibe-editable-trigger inline-flex items-center max-w-full text-left text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring {{ $triggerSizeClasses }} {{ $variantClasses }} {{ $block ? 'w-full justify-between' : '' }}"
            aria-label="{{ $resolvedAriaLabel }}"
            aria-expanded="false"
            @if($description) aria-describedby="{{ $instanceId }}-description" @endif
        >
            @if (isset($prefix))
                <span class="vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground">{{ $prefix }}</span>
            @endif
            <span class="vibe-editable-text min-w-0 {{ $textFlowClass }} {{ ! $hasDisplayText ? 'text-muted-foreground italic' : '' }}">@if(isset($display)){{ $display }}@else{{ $textForDisplay }}@endif</span>
            @if (isset($suffix))
                <span class="vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground">{{ $suffix }}</span>
            @endif
            @if ($hasCustomIcon && $showIconMode !== 'none')
                <span class="vibe-editable-icon inline-flex items-center justify-center shrink-0 text-muted-foreground transition-opacity {{ $iconVisibilityClasses }} [&>svg]:shrink-0 {{ $iconBoxClass }}" aria-hidden="true">{{ $icon }}</span>
            @endif
        </button>
    @endif

    @if ($resolvedMode === 'form' && $resolvedName !== '')
        <input type="hidden" name="{{ $resolvedName }}" value="{{ $rawValue }}" class="vibe-editable-input-hidden" />
    @endif

    @if (isset($editor))
        <template class="vibe-editable-editor-template">{{ $editor }}</template>
    @elseif (! $native && $type === 'select')
        <template class="vibe-editable-editor-template">
            <vibe:select
                :id="$instanceId . '-select'"
                :name="$resolvedName"
                :options="$normalizedOptions"
                :value="$value"
                :placeholder="$placeholder"
                :size="$normalizedSize"
                :searchable="$searchable"
                :clearable="$clearable"
                :keyboard="true"
            />
        </template>
    @elseif (! $native && in_array($type, ['date', 'datetime', 'time'], true))
        <template class="vibe-editable-editor-template">
            <vibe:date-time
                :id="$instanceId . '-dt'"
                :name="$resolvedName"
                :type="$type === 'date' ? 'single' : $type"
                :value="$value"
                :placeholder="$placeholder"
                :size="$normalizedSize"
                :clearable="$clearable"
            />
        </template>
    @elseif (! $native && $type === 'textarea')
        <template class="vibe-editable-editor-template">
            <vibe:textarea
                :id="$instanceId . '-textarea'"
                :name="$resolvedName"
                :rows="$rows"
                :autoResize="$autoResize"
                :placeholder="$placeholder"
                :size="$normalizedSize"
            >{{ $rawValue }}</vibe:textarea>
        </template>
    @endif

    @if ($hasServerError && $serverErrorMessage)
        <p id="{{ $instanceId }}-error" role="alert" class="vibe-editable-error mt-1 text-xs font-medium text-destructive flex items-center gap-1">
            <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 8v5M12 16h.01" />
            </svg>
            <span>{{ $serverErrorMessage }}</span>
        </p>
    @endif
</span>
