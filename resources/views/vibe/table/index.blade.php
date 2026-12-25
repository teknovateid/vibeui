@blaze

@props([
    'variant' => 'default', // default, striped, bordered, flush
    'dense' => false,
    'size' => null, // sm, md, lg (defaults to sm if dense, else md)
    'hoverable' => true,
    'caption' => null,
    'containerClass' => null,
    'selectable' => false,
    'resizable' => false,
    'minColumnWidth' => 64,
    'reorderRows' => false,
    'reorderColumns' => false,
    'storageKey' => null,
    'showSizeControl' => false,
    'stickyHeader' => false,
    'stickyFooter' => false,
    'maxHeight' => null,
    'animation' => true,
])

@php
    $resolvedSize = in_array($size, ['sm', 'md', 'lg'], true) ? $size : ($dense ? 'sm' : 'md');
    $normalizedMaxHeight = ($maxHeight !== null && trim((string) $maxHeight) !== '')
        ? (is_numeric($maxHeight) ? trim((string) $maxHeight) . 'px' : trim((string) $maxHeight))
        : null;
    $hasSlotPins = str_contains((string) $slot, 'vibe-table-pin-');
    $hasExplicitContainerHeight = preg_match('/(?:^|\s)(?:!?(?:max-h|h)-)/', (string) $containerClass) === 1;
    $isScrollable = $normalizedMaxHeight !== null || (bool) $stickyHeader || (bool) $stickyFooter || $hasExplicitContainerHeight;
    $overflowClass = $isScrollable ? 'vibe-table-scrollable overflow-auto' : 'overflow-x-auto';

    $baseContainerClasses = match ($variant) {
        'flush' => "vibe-table-flush w-full {$overflowClass}",
        default => "w-full {$overflowClass} border border-table-border bg-card text-card-foreground shadow-2xs",
    };

    $containerCompiledClasses = trim("vibe-table-wrapper {$baseContainerClasses} {$containerClass}");

    $baseTableClasses = 'vibe-table w-full text-left caption-bottom select-text';

    $sizeClasses = "vibe-table-size-{$resolvedSize}";

    $variantClasses = match ($variant) {
        'striped' => '[&_tbody_tr:nth-child(even)]:bg-muted/40 dark:[&_tbody_tr:nth-child(even)]:bg-muted/20',
        'bordered' => 'border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border',
        'flush' => '',
        default => '',
    };

    $hoverClasses = $hoverable ? '[&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-table-row-hover' : '';

    $selectableClasses = $selectable ? 'vibe-table-selectable vibe-datatable-drag-select' : '';
    $resizableClasses = $resizable ? 'vibe-table-resizable' : '';
    $reorderClasses = trim(($reorderRows ? 'vibe-table-reorder-rows' : '') . ' ' . ($reorderColumns ? 'vibe-table-col-reorder vibe-table-reorder-columns' : ''));
    $stickyClasses = trim(
        ($stickyHeader ? 'vibe-table-sticky-header' : '') . ' ' .
        ($stickyFooter ? 'vibe-table-sticky-footer' : '') . ' ' .
        ($hasSlotPins ? 'vibe-table-has-pinned' : '')
    );

    $tableCompiledClasses = trim("{$baseTableClasses} {$sizeClasses} {$variantClasses} {$hoverClasses} {$selectableClasses} {$resizableClasses} {$reorderClasses} {$stickyClasses}");
    $sizeOptions = [
        'sm' => __('vibe/table.size_sm'),
        'md' => __('vibe/table.size_md'),
        'lg' => __('vibe/table.size_lg'),
    ];
@endphp

@pushOnce('head', 'vibe-table-js')
    @vite(['resources/js/vibe/table.js'])
@endPushOnce

@if ($showSizeControl)
    <div class="vibe-table-toolbar mb-2 flex flex-wrap items-center justify-between gap-2 text-xs">
        <div class="inline-flex items-center gap-0.5 rounded-lg border border-border bg-muted/40 p-0.5" role="group" aria-label="{{ __('vibe/table.size_label') }}">
            @foreach ($sizeOptions as $sizeKey => $sizeLabel)
                <button
                    type="button"
                    vibe:table:size-btn="{{ $sizeKey }}"
                    aria-pressed="{{ $resolvedSize === $sizeKey ? 'true' : 'false' }}"
                    onclick="window.vibeSetTableSize(this, '{{ $sizeKey }}')"
                    class="rounded-md px-2.5 py-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring {{ $resolvedSize === $sizeKey ? 'bg-background text-foreground shadow-2xs' : 'text-muted-foreground hover:text-foreground' }}"
                >
                    {{ $sizeLabel }}
                </button>
            @endforeach
        </div>
        @if ($resizable || $reorderColumns)
            <vibe:button
                type="button"
                variant="secondary"
                size="xs"
                onclick="window.vibeResetTableLayout(this)"
            >
                {{ __('vibe/table.reset_widths') }}
            </vibe:button>
        @endif
    </div>
@endif

<div
    class="{{ $containerCompiledClasses }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
    @if ($normalizedMaxHeight !== null) style="--vibe-table-max-height: {{ $normalizedMaxHeight }};" @endif
    role="region"
    tabindex="0"
    aria-label="{{ $caption ?: 'Table' }}"
>
    <div class="vibe-table-status sr-only" role="status" aria-live="polite" vibe:table:status></div>
    <table
        {{ $attributes->twMerge(['class' => $tableCompiledClasses]) }}
        vibe:table:size="{{ $resolvedSize }}"
        @if($stickyHeader) vibe:table:sticky-header="true" @endif
        @if($stickyFooter) vibe:table:sticky-footer="true" @endif
        @if($selectable)
            vibe:table:selectable="true"
            vibe:table:drag-label-select="{{ __('vibe/table.drag_selecting') }}"
            vibe:table:drag-label-deselect="{{ __('vibe/table.drag_deselecting') }}"
            vibe:table:confirm-unselect-title="{{ __('vibe/table.confirm_unselect_title') }}"
            vibe:table:confirm-unselect-message="{{ __('vibe/table.confirm_unselect_message') }}"
            vibe:table:confirm-unselect-confirm="{{ __('vibe/table.confirm_unselect_confirm') }}"
            vibe:table:confirm-unselect-cancel="{{ __('vibe/table.confirm_unselect_cancel') }}"
        @endif
        @if($resizable)
            vibe:table:resizable="true"
            vibe:table:min-col-width="{{ (int) $minColumnWidth }}"
            vibe:table:label-resize="{{ __('vibe/table.resize_column') }}"
        @endif
        @if($reorderRows)
            vibe:table:reorder-rows="true"
            vibe:table:label-reorder-row="{{ __('vibe/table.reorder_row') }}"
            vibe:table:label-row-moved="{{ __('vibe/table.row_moved') }}"
            vibe:table:label-reorder-cancelled="{{ __('vibe/table.reorder_cancelled') }}"
        @endif
        @if($reorderColumns)
            vibe:table:reorder-columns="true"
            vibe:table:label-reorder-col="{{ __('vibe/table.reorder_column') }}"
            vibe:table:label-col-moved="{{ __('vibe/table.column_moved') }}"
            vibe:table:label-reorder-cancelled="{{ __('vibe/table.reorder_cancelled') }}"
        @endif
        @if($storageKey)
            vibe:table:storage-key="{{ $storageKey }}"
        @endif
        @if(! $animation)
            vibe:table:animation="false"
        @endif
    >
        @if ($caption)
            <caption class="mt-4 text-xs text-muted-foreground p-3">{{ $caption }}</caption>
        @endif
        {{ $slot }}
    </table>
</div>
