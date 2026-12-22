@aware(['isTailwind', 'isBootstrap'])

@php
    $attributes = $attributes->merge(['wire:key' => 'empty-message-' . $this->getId()]);
    $emptyTitle = $this->getEmptyMessage() ?: __('vibe/datatable.no_records');
    $emptyDescription = method_exists($this, 'getEmptyDescription') && $this->getEmptyDescription() !== null
        ? $this->getEmptyDescription()
        : __('vibe/datatable.empty_description');
    $emptyIcon = method_exists($this, 'getEmptyIcon') && $this->getEmptyIcon() !== null
        ? $this->getEmptyIcon()
        : 'search';
@endphp

<tr {{ $attributes->class(['vibe-datatable-empty hover:bg-transparent!']) }}>
    <td colspan="{{ $this->getColspanCount() }}" class="p-0">
        <vibe:empty
            variant="compact"
            :icon="$emptyIcon"
            :title="$emptyTitle"
            :description="$emptyDescription"
            class="py-12 px-4"
        />
    </td>
</tr>
