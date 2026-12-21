@blaze

@aware([
    'resizable' => false,
    'reorderColumns' => false,
    'minColumnWidth' => 64,
])

@props([
    'align' => 'left', // left, center, right
    'sortable' => false,
    'sorted' => false,
    'direction' => null, // asc, desc
    'columnKey' => null,
    'width' => null,
    'minWidth' => null,
    'maxWidth' => null,
    'reorderable' => null,
    'pin' => null, // left, right
])

@php
    $explicitResizable = $attributes->has('resizable') ? filter_var($attributes->get('resizable'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null;
    $isResizable = $explicitResizable !== null ? $explicitResizable : (bool) $resizable;
    $isReorderable = $reorderable === null ? (bool) $reorderColumns : (bool) $reorderable;
    $resolvedMinWidth = $minWidth !== null ? (int) $minWidth : (int) $minColumnWidth;
    $resolvedPin = in_array($pin, ['left', 'right'], true) ? $pin : null;

    $alignClasses = match ($align) {
        'center' => 'text-center',
        'right' => 'text-right',
        default => 'text-left',
    };

    $baseClasses = 'vibe-table-column font-semibold text-foreground select-none transition-colors whitespace-nowrap';
    $sortableClasses = $sortable ? 'vibe-table-column-sortable group/col hover:text-foreground/90 cursor-pointer' : '';
    $sortedClass = ($sorted && $direction === 'asc') ? 'is-sorted-asc' : (($sorted && $direction === 'desc') ? 'is-sorted-desc' : '');
    $relClass = (!$resolvedPin && ($isResizable || $isReorderable)) ? 'relative' : '';
    $pinClass = $resolvedPin ? "vibe-table-pin-{$resolvedPin}" : '';

    $compiledClasses = trim("{$baseClasses} {$alignClasses} {$sortableClasses} {$sortedClass} {$relClass} {$pinClass}");
    $initialState = ($sorted && $direction === 'asc') ? 'asc' : (($sorted && $direction === 'desc') ? 'desc' : 'neutral');
    $colLabelText = trim(strip_tags((string) $slot));
    $resolvedColKey = $columnKey ?: ($colLabelText !== '' ? \Illuminate\Support\Str::slug($colLabelText, '_') : null);
    $widthStyle = (!$isResizable && $width !== null) ? (is_numeric($width) ? "width: {$width}px;" : "width: {$width};") : '';
    $resizeAria = str_replace(':name', $colLabelText !== '' ? $colLabelText : 'column', __('vibe/table.resize_column'));
    $reorderAria = str_replace(':name', $colLabelText !== '' ? $colLabelText : 'column', __('vibe/table.reorder_column'));
@endphp

<th 
    @if(!$attributes->has('scope')) scope="col" @endif
    @if($resolvedColKey) vibe:table:col-key="{{ $resolvedColKey }}" @endif
    @if($width !== null) vibe:table:col-width="{{ $width }}" @endif
    @if($minWidth !== null) vibe:table:col-min-width="{{ $resolvedMinWidth }}" @endif
    @if($maxWidth !== null) vibe:table:col-max-width="{{ (int) $maxWidth }}" @endif
    @if($isResizable) vibe:table:col-resizable="true" @endif
    @if($isReorderable) vibe:table:col-reorderable="true" @endif
    @if($resolvedPin) vibe:table:pin="{{ $resolvedPin }}" @endif
    @if($widthStyle !== '') style="{{ trim($widthStyle . ' ' . $attributes->get('style', '')) }}" @endif
    @if ($sortable)
        vibe:table:sortable="true"
        @if ($sorted && $direction)
            aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}"
            vibe:table:sort-direction="{{ $direction }}"
        @endif
    @endif
    {{ $attributes->except(['style', 'resizable'])->twMerge(['class' => $compiledClasses]) }}
>
    @if ($isReorderable)
        <button
            type="button"
            vibe:table:col-handle="true"
            aria-pressed="false"
            aria-label="{{ $reorderAria }}"
            title="{{ $reorderAria }}"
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

    <div class="inline-flex items-center gap-1 w-full min-w-0 {{ $align === 'center' ? 'justify-center' : ($align === 'right' ? 'justify-end' : 'justify-start') }}">
        @if ($sortable)
            <button 
                type="button"
                aria-description="Sortable"
                onclick="window.vibeSortTable(this)"
                class="inline-flex items-center gap-1.5 min-w-0 flex-1 font-semibold text-foreground select-none cursor-pointer group/col hover:text-foreground/90 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm {{ $align === 'center' ? 'justify-center' : ($align === 'right' ? 'justify-end' : 'justify-start') }}"
            >
                <span class="truncate">{{ $slot }}</span>
                <span class="inline-flex shrink-0" aria-hidden="true">
                    {{-- Ascending Icon --}}
                    <svg aria-hidden="true" vibe:table:sort-icon="asc" @if($initialState !== 'asc') style="display: none;" @endif class="size-3.5 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 15l-7-6-7 6"/>
                    </svg>

                    {{-- Descending Icon --}}
                    <svg aria-hidden="true" vibe:table:sort-icon="desc" @if($initialState !== 'desc') style="display: none;" @endif class="size-3.5 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 9l-7 6-7-6"/>
                    </svg>

                    {{-- Neutral Sortable Icon --}}
                    <svg aria-hidden="true" vibe:table:sort-icon="neutral" @if($initialState !== 'neutral') style="display: none;" @endif class="size-3.5 text-muted-foreground/40 group-hover/col:text-muted-foreground transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 9.5l-4-4-4 4M8 14.5l4 4 4-4"/>
                    </svg>
                </span>
            </button>
        @else
            <span class="truncate">{{ $slot }}</span>
        @endif
    </div>

    @if ($isResizable)
        <button
            type="button"
            role="separator"
            aria-orientation="vertical"
            aria-label="{{ $resizeAria }}"
            vibe:table:resize-handle="true"
            onclick="event.stopPropagation()"
            class="vibe-table-resize-handle"
        ></button>
    @endif
</th>
