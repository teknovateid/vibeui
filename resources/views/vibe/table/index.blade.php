@blaze

@props([
    'variant' => 'default', // default, striped, bordered, flush
    'dense' => false,
    'hoverable' => true,
    'caption' => null,
    'containerClass' => null,
    'selectable' => false,
])

@php
    $baseContainerClasses = match ($variant) {
        'flush' => 'vibe-table-flush w-full overflow-x-auto',
        default => 'w-full overflow-x-auto border border-table-border bg-card text-card-foreground shadow-2xs',
    };

    $containerCompiledClasses = trim("vibe-table-wrapper {$baseContainerClasses} {$containerClass}");

    $baseTableClasses = 'vibe-table w-full text-left text-sm caption-bottom select-text';

    $densityClasses = $dense 
        ? '[&_th]:py-2 [&_th]:px-3 [&_td]:py-2 [&_td]:px-3 text-xs' 
        : '[&_th]:py-3 [&_th]:px-4 [&_td]:py-3.5 [&_td]:px-4';

    $variantClasses = match ($variant) {
        'striped' => '[&_tbody_tr:nth-child(even)]:bg-muted/40 dark:[&_tbody_tr:nth-child(even)]:bg-muted/20',
        'bordered' => 'border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border',
        'flush' => '',
        default => '',
    };

    $hoverClasses = $hoverable ? '[&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-table-row-hover' : '';

    $selectableClasses = $selectable ? 'vibe-table-selectable vibe-datatable-drag-select' : '';

    $tableCompiledClasses = trim("{$baseTableClasses} {$densityClasses} {$variantClasses} {$hoverClasses} {$selectableClasses}");
@endphp

@pushOnce('head', 'vibe-table-js')
    @vite(['resources/js/vibe/table.js'])
@endPushOnce

<div class="{{ $containerCompiledClasses }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" role="region" tabindex="0" aria-label="{{ $caption ?: 'Table' }}">
    <div class="vibe-table-status sr-only" role="status" aria-live="polite" vibe:table:status></div>
    <table {{ $attributes->twMerge(['class' => $tableCompiledClasses]) }} @if($selectable) vibe:table:selectable="true" vibe:table:drag-label-select="{{ __('vibe/table.drag_selecting') }}" vibe:table:drag-label-deselect="{{ __('vibe/table.drag_deselecting') }}" vibe:table:confirm-unselect-title="{{ __('vibe/table.confirm_unselect_title') }}" vibe:table:confirm-unselect-message="{{ __('vibe/table.confirm_unselect_message') }}" vibe:table:confirm-unselect-confirm="{{ __('vibe/table.confirm_unselect_confirm') }}" vibe:table:confirm-unselect-cancel="{{ __('vibe/table.confirm_unselect_cancel') }}" @endif>
        @if ($caption)
            <caption class="mt-4 text-xs text-muted-foreground p-3">{{ $caption }}</caption>
        @endif
        {{ $slot }}
    </table>
</div>
