@blaze

@props([
    'instanceId' => 'vibe-editable-editor',
    'name' => 'value',
    'type' => 'text',
    'options' => [],
    'value' => null,
    'rawValue' => '',
    'placeholder' => null,
    'size' => 'md',
    'searchable' => false,
    'clearable' => false,
    'rows' => 3,
    'autoResize' => true,
    'required' => false,
])

@if ($type === 'select')
    <vibe:select
        :id="$instanceId . '-select'"
        :name="$name"
        :options="$options"
        :value="$value"
        :placeholder="$placeholder"
        :size="$size"
        :searchable="$searchable"
        :clearable="$clearable"
        :required="$required"
        :keyboard="true"
    />
@elseif (in_array($type, ['date', 'datetime', 'time'], true))
    <vibe:date-time
        :id="$instanceId . '-dt'"
        :name="$name"
        :type="$type === 'date' ? 'single' : $type"
        :value="$value"
        :placeholder="$placeholder"
        :size="$size"
        :clearable="$clearable"
        :required="$required"
    />
@elseif ($type === 'textarea')
    <vibe:textarea
        :id="$instanceId . '-textarea'"
        :name="$name"
        :rows="$rows"
        :autoResize="$autoResize"
        :placeholder="$placeholder"
        :size="$size"
        :required="$required"
    >{{ $rawValue }}</vibe:textarea>
@endif
