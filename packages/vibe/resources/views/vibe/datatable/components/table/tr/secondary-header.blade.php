@aware(['tableName'])

@php($orderedColumns = method_exists($this, 'getOrderedSelectedVisibleColumns') ? $this->getOrderedSelectedVisibleColumns() : $this->selectedVisibleColumns)
@php($hasLeftPin = method_exists($this, 'hasLeftPinnedColumns') && $this->hasLeftPinnedColumns())

<tr
    wire:key="{{ $tableName }}-secondary-header"
    class="border-b border-table-border bg-muted/20"
>
    <x-livewire-tables::table.td.plain x-cloak x-show="currentlyReorderingStatus" :displayMinimisedOnReorder="true" wire:key="{{ $tableName }}-header-test" />

    @if ($this->showBulkActionsSections)
        <td class="p-2 align-middle border-b border-table-border text-center {{ $hasLeftPin ? 'vibe-table-pin-left' : '' }}" @if($hasLeftPin) vibe:datatable:pin="left" @endif wire:key="{{ $tableName }}-header-hasBulkActions"></td>
    @endif

    @if ($this->collapsingColumnsAreEnabled() && $this->hasCollapsedColumns())
        <x-livewire-tables::table.td.collapsed-columns :hidden="true" :displayMinimisedOnReorder="true" wire:key="{{ $tableName }}-header-collapsed-hide" rowIndex="-1" />
    @endif

    @foreach($orderedColumns as $colIndex => $column)
        @php($pinSide = method_exists($this, 'getColumnPinSide') ? $this->getColumnPinSide($column) : null)
        <td
            wire:key="{{ $tableName }}-secondary-header-show-{{ $column->getSlug() }}"
            @if($pinSide) vibe:datatable:pin="{{ $pinSide }}" @endif
            class="p-2 align-middle border-b border-table-border {{ $pinSide ? "vibe-table-pin-{$pinSide}" : '' }}"
        >
            @if($column->hasSecondaryHeader() && $column->hasSecondaryHeaderCallback())
                @if($column->secondaryHeaderCallbackIsFilter())
                    {!! $column->getSecondaryHeaderFilter($column->getSecondaryHeaderCallback(), $this->getFilterGenericData) !!}    
                @elseif($column->secondaryHeaderCallbackIsString())
                    {!! $column->getSecondaryHeaderFilter($this->getFilterByKey($column->getSecondaryHeaderCallback()), $this->getFilterGenericData) !!}
                @else
                    {!! $column->getNewSecondaryHeaderContents($this->getRows) !!}
                @endif
            @endif
        </td>
    @endforeach
</tr>
