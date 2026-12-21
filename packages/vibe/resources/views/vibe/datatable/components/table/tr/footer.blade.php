@aware(['tableName'])

@php($orderedColumns = method_exists($this, 'getOrderedSelectedVisibleColumns') ? $this->getOrderedSelectedVisibleColumns() : $this->selectedVisibleColumns)
@php($hasLeftPin = method_exists($this, 'hasLeftPinnedColumns') && $this->hasLeftPinnedColumns())

<tr
    wire:key="{{ $tableName . '-footer' }}"
    class="border-t border-table-border bg-table-footer text-xs font-semibold uppercase tracking-wider text-table-header-foreground"
>
    @if ($this->showBulkActionsSections)
        <td class="py-3 px-4 {{ $hasLeftPin ? 'vibe-table-pin-left' : '' }}" @if($hasLeftPin) vibe:datatable:pin="left" @endif wire:key="{{ $tableName . '-footer-bulkactions' }}"></td>
    @endif

    @if ($this->collapsingColumnsAreEnabled() && $this->hasCollapsedColumns())
        <td class="hidden py-3 px-4" wire:key="{{ $tableName . '-footer-collapse' }}"></td>
    @endif

    @foreach($orderedColumns as $colIndex => $column)
        @php($pinSide = method_exists($this, 'getColumnPinSide') ? $this->getColumnPinSide($column) : null)
        <td
            wire:key="{{ $tableName . '-footer-shown-' . $column->getSlug() }}"
            @if($pinSide) vibe:datatable:pin="{{ $pinSide }}" @endif
            class="py-3 px-4 text-left text-xs font-semibold tracking-wider text-muted-foreground whitespace-nowrap {{ $pinSide ? "vibe-table-pin-{$pinSide}" : '' }} {{ $column->shouldCollapseAlways() ? 'hidden' : '' }} {{ $column->shouldCollapseOnMobile() ? 'hidden md:table-cell' : '' }} {{ $column->shouldCollapseOnTablet() ? 'hidden lg:table-cell' : '' }}"
        >
            @if($column->hasFooter() && $column->hasFooterCallback())
                @if($column->footerCallbackIsFilter())
                    {!! $column->getFooterFilter($column->getFooterCallback(), $this->getFilterGenericData) !!}
                @elseif($column->footerCallbackIsString())
                    {!! $column->getFooterFilter($this->getFilterByKey($column->getFooterCallback()), $this->getFilterGenericData) !!}
                @else
                    {!! $column->getNewFooterContents($this->getRows) !!}
                @endif
            @endif
        </td>
    @endforeach
</tr>
