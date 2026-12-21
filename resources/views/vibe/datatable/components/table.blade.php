@aware(['tableName', 'isTailwind', 'isBootstrap'])

@php
    $customAttributes = [
        'wrapper' => $this->getTableWrapperAttributes(),
        'table' => $this->getTableAttributes(),
        'thead' => $this->getTheadAttributes(),
        'tbody' => $this->getTbodyAttributes(),
    ];
    $enableStickyHeader = method_exists($this, 'getStickyHeaderStatus') && $this->getStickyHeaderStatus();
    $enableStickyFooter = method_exists($this, 'getStickyFooterStatus') && $this->getStickyFooterStatus();
    $tableMaxHeight = method_exists($this, 'getTableMaxHeight') ? $this->getTableMaxHeight() : null;
    $hasPinnedColumns = method_exists($this, 'hasPinnedColumns') && $this->hasPinnedColumns();
    $isScrollableViewport = $tableMaxHeight !== null || $enableStickyHeader || $enableStickyFooter;
    $enableColResize = method_exists($this, 'getResizableColumnsStatus') && $this->getResizableColumnsStatus();
    $enableColReorder = method_exists($this, 'getColumnReorderStatus') && $this->getColumnReorderStatus();
    $enableDensityToggle = method_exists($this, 'getDensityToggleStatus') && $this->getDensityToggleStatus();
    $tableDensity = method_exists($this, 'getDensity') ? $this->getDensity() : 'default';
    $layoutStorageKey = method_exists($this, 'getLayoutStorageKey') ? $this->getLayoutStorageKey() : null;
    $hasBulkActionsSection = $this->showBulkActionsSections();
    $enableDragSelect = $hasBulkActionsSection && (! method_exists($this, 'getDragSelectStatus') || $this->getDragSelectStatus());
    if ($isScrollableViewport && isset($customAttributes['wrapper']['class'])) {
        $customAttributes['wrapper']['class'] = trim((string) preg_replace('/\boverflow-x-auto\b/', '', (string) $customAttributes['wrapper']['class']));
    }
@endphp

<div
    wire:key="{{ $tableName }}-twrap"
    @if ($tableMaxHeight !== null) style="--vibe-table-max-height: {{ $tableMaxHeight }};" @endif
    {{ $attributes->merge([
            'role' => 'region',
            'tabindex' => '0',
            'aria-label' => 'Data table',
        ])->merge($customAttributes['wrapper'])
        ->class([
            'vibe-datatable-wrapper w-full border border-table-border bg-card text-card-foreground shadow-2xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring' => $customAttributes['wrapper']['default'] ?? true,
            'overflow-x-auto' => ! $isScrollableViewport,
            'vibe-table-scrollable overflow-auto' => $isScrollableViewport,
        ])
        ->except(['default','default-styling','default-colors']) }}
>
    <table
        wire:key="{{ $tableName }}-table"
        @if($hasBulkActionsSection)
            vibe:datatable:bulk-select="true"
            vibe:datatable:confirm-unselect-title="{{ __('vibe/datatable.confirm_unselect_title') }}"
            vibe:datatable:confirm-unselect-message="{{ __('vibe/datatable.confirm_unselect_message') }}"
            vibe:datatable:confirm-unselect-confirm="{{ __('vibe/datatable.confirm_unselect_confirm') }}"
            vibe:datatable:confirm-unselect-cancel="{{ __('vibe/datatable.confirm_unselect_cancel') }}"
        @endif
        @if($enableDragSelect)
            vibe:datatable:drag-select="true"
            vibe:datatable:drag-label-select="{{ __('vibe/datatable.drag_selecting') }}"
            vibe:datatable:drag-label-deselect="{{ __('vibe/datatable.drag_deselecting') }}"
        @endif
        @if($enableColResize)
            vibe:datatable:resizable="true"
        @endif
        @if($enableColReorder)
            vibe:datatable:column-reorder="true"
        @endif
        @if($enableDensityToggle)
            vibe:datatable:density-toggle="true"
        @endif
        @if($hasPinnedColumns)
            vibe:datatable:pinned="true"
        @endif
        @if($layoutStorageKey)
            vibe:datatable:storage-key="{{ $layoutStorageKey }}"
        @endif
        {{ $attributes->merge($customAttributes['table'])
            ->class([
                'w-full text-left text-sm caption-bottom select-text' => $customAttributes['table']['default'] ?? true,
                'vibe-datatable-bulk-select' => $hasBulkActionsSection,
                'vibe-datatable-drag-select' => $enableDragSelect,
                'vibe-datatable-resizable' => $enableColResize,
                'vibe-datatable-col-reorder' => $enableColReorder,
                'vibe-datatable-sticky-header' => $enableStickyHeader,
                'vibe-datatable-sticky-footer' => $enableStickyFooter,
                'vibe-datatable-has-pinned' => $hasPinnedColumns,
                "vibe-datatable-density-{$tableDensity}",
            ])
            ->except(['default','default-styling','default-colors']) }}
    >
        <thead
            wire:key="{{ $tableName }}-thead"
            {{ $attributes->merge($customAttributes['thead'])
                ->class([
                    'border-b border-table-border bg-table-header text-xs font-semibold uppercase tracking-wider text-table-header-foreground' => $customAttributes['thead']['default'] ?? true
                ])
                ->except(['default','default-styling','default-colors']) }}
        >
            <tr>
                {{ $thead }}
            </tr>
        </thead>

        <tbody
            wire:key="{{ $tableName }}-tbody"
            id="{{ $tableName }}-tbody"
            {{ $attributes->merge($customAttributes['tbody'])
                ->class([
                    'divide-y divide-table-border text-sm' => $customAttributes['tbody']['default'] ?? true
                ])
                ->except(['default','default-styling','default-colors']) }}
        >
            {{ $slot }}
        </tbody>

        @isset($tfoot)
            <tfoot
                wire:key="{{ $tableName }}-tfoot"
                class="border-t border-table-border bg-table-footer text-xs font-semibold uppercase tracking-wider text-table-header-foreground"
            >
                {{ $tfoot }}
            </tfoot>
        @endisset
    </table>
</div>
