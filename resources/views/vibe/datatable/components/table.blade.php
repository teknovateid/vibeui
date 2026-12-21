@aware(['tableName', 'isTailwind', 'isBootstrap'])

@php
    $customAttributes = [
        'wrapper' => $this->getTableWrapperAttributes(),
        'table' => $this->getTableAttributes(),
        'thead' => $this->getTheadAttributes(),
        'tbody' => $this->getTbodyAttributes(),
    ];
@endphp

<div
    wire:key="{{ $tableName }}-twrap"
    {{ $attributes->merge([
            'role' => 'region',
            'tabindex' => '0',
            'aria-label' => 'Data table',
        ])->merge($customAttributes['wrapper'])
        ->class([
            'vibe-datatable-wrapper w-full overflow-x-auto border border-table-border bg-card text-card-foreground shadow-2xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring' => $customAttributes['wrapper']['default'] ?? true
        ])
        ->except(['default','default-styling','default-colors']) }}
>
    @php($hasBulkActionsSection = $this->showBulkActionsSections())
    @php($enableDragSelect = $hasBulkActionsSection && (! method_exists($this, 'getDragSelectStatus') || $this->getDragSelectStatus()))
    @php($enableColResize = method_exists($this, 'getResizableColumnsStatus') && $this->getResizableColumnsStatus())
    @php($enableColReorder = method_exists($this, 'getColumnReorderStatus') && $this->getColumnReorderStatus())
    @php($tableDensity = method_exists($this, 'getDensity') ? $this->getDensity() : 'default')
    @php($layoutStorageKey = method_exists($this, 'getLayoutStorageKey') ? $this->getLayoutStorageKey() : null)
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
        @if($layoutStorageKey)
            vibe:datatable:storage-key="{{ $layoutStorageKey }}"
        @endif
        {{ $attributes->merge($customAttributes['table'])
            ->class([
                'w-full text-left text-sm caption-bottom select-text border-collapse' => $customAttributes['table']['default'] ?? true,
                'vibe-datatable-bulk-select' => $hasBulkActionsSection,
                'vibe-datatable-drag-select' => $enableDragSelect,
                'vibe-datatable-resizable' => $enableColResize,
                'vibe-datatable-col-reorder' => $enableColReorder,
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
