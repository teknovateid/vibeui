@aware(['isTailwind', 'isBootstrap'])
@props(['column', 'index', 'inFooter' => false])

@php
    $allThAttributes = $this->getAllThAttributes($column);
    $customThAttributes = $allThAttributes['customAttributes'];
    $customSortButtonAttributes = $allThAttributes['sortButtonAttributes'];
    $customLabelAttributes = $allThAttributes['labelAttributes'];
    $customIconAttributes = $this->getThSortIconAttributes($column);
    $direction = $column->hasField() ? $this->getSort($column->getColumnSelectName()) : $this->getSort($column->getSlug()) ?? null;
    $isColumnSortable = $this->sortingIsEnabled() && ($column->isSortable() || $column->getSortCallback());
    $enableColResize = ! $inFooter && method_exists($this, 'getResizableColumnsStatus') && $this->getResizableColumnsStatus();
    $enableColReorder = ! $inFooter && method_exists($this, 'getColumnReorderStatus') && $this->getColumnReorderStatus();
    $pinSide = method_exists($this, 'getColumnPinSide') ? $this->getColumnPinSide($column) : null;
    $colSlug = (string) $column->getSlug();
    $resizeAria = str_replace(':name', (string) $column->getTitle(), __('vibe/datatable.resize_column'));
@endphp

<th
    scope="col"
    vibe:datatable:col-key="{{ $colSlug }}"
    @if ($pinSide) vibe:datatable:pin="{{ $pinSide }}" @endif
    @if ($isColumnSortable && ($direction === 'asc' || $direction === 'desc'))
        aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}"
    @endif
    {{
    $attributes->merge($customThAttributes)
        ->class([
            'py-3 px-4 text-left text-xs font-semibold uppercase tracking-wider text-table-header-foreground select-none whitespace-nowrap' => ($customThAttributes['default-styling'] ?? true) || ($customThAttributes['default'] ?? true),
            'relative' => ! $pinSide && ($enableColResize || $enableColReorder),
            "vibe-table-pin-{$pinSide}" => (bool) $pinSide,
            'hidden' => $column->shouldCollapseAlways(),
            'hidden md:table-cell' => $column->shouldCollapseOnMobile(),
            'hidden lg:table-cell' => $column->shouldCollapseOnTablet(),
        ])
        ->except(['default', 'default-colors', 'default-styling'])
}}>
    @if ($enableColReorder)
        <button
            type="button"
            vibe:datatable:col-handle="true"
            aria-pressed="false"
            aria-label="{{ __('vibe/datatable.reorder_columns') }}: {{ $column->getTitle() }}"
            title="{{ __('vibe/datatable.reorder_columns') }}"
            onclick="event.stopPropagation()"
            class="vibe-table-reorder-handle vibe-table-col-handle inline-flex items-center justify-center size-4 rounded text-muted-foreground/70 hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
        >
            <svg class="size-3 pointer-events-none" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="9" cy="6" r="1.5" /><circle cx="15" cy="6" r="1.5" />
                <circle cx="9" cy="12" r="1.5" /><circle cx="15" cy="12" r="1.5" />
                <circle cx="9" cy="18" r="1.5" /><circle cx="15" cy="18" r="1.5" />
            </svg>
        </button>
    @endif

    <div class="inline-flex items-center gap-1 w-full min-w-0">
        @if($column->getColumnLabelStatus())
            @unless ($isColumnSortable)
                <x-livewire-tables::table.th.label :$customLabelAttributes :columnTitle="$column->getTitle()" />
            @else
                <button
                    type="button"
                    aria-description="Sortable"
                    wire:click="sortBy('{{ $column->getColumnSortKey() }}')"
                    {{
                        $attributes->merge($customSortButtonAttributes)
                            ->class([
                                'group inline-flex items-center gap-1.5 min-w-0 flex-1 text-left text-xs font-semibold uppercase tracking-wider text-table-header-foreground hover:text-foreground transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm' => (($customSortButtonAttributes['default-styling'] ?? true) || ($customSortButtonAttributes['default'] ?? true)),
                            ])
                            ->except(['default', 'default-colors', 'default-styling', 'wire:key'])
                    }}
                >
                    <x-livewire-tables::table.th.label :$customLabelAttributes :columnTitle="$column->getTitle()" />
                    <x-livewire-tables::table.th.sort-icons :$direction :$customIconAttributes />
                </button>
            @endunless
        @endif
    </div>

    @if ($enableColResize)
        <button
            type="button"
            role="separator"
            aria-orientation="vertical"
            aria-label="{{ $resizeAria }}"
            vibe:datatable:resize-handle="true"
            onclick="event.stopPropagation()"
            class="vibe-table-resize-handle"
        ></button>
    @endif
</th>
