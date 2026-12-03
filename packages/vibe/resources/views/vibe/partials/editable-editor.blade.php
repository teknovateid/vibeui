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
    />
@elseif ($type === 'textarea')
    <vibe:textarea
        :id="$instanceId . '-textarea'"
        :name="$name"
        :rows="$rows"
        :autoResize="$autoResize"
        :placeholder="$placeholder"
        :size="$size"
    >{{ $rawValue }}</vibe:textarea>
@endif
