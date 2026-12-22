<?php

namespace Teknovate\VibeUi\DataTable;

use Rappasoft\LaravelLivewireTables\DataTableComponent;

abstract class VibeDataTableComponent extends DataTableComponent
{
    /**
     * Convenience factory for creating inline-editable Vibe UI columns without format/label boilerplate.
     */
    protected function editableColumn(string $title, ?string $from = null): EditableColumn
    {
        return EditableColumn::make($title, $from);
    }

    /**
     * Default configurations for Vibe UI tables.
     * Child components can override configure() and call parent::configure()
     * or add custom settings.
     */
    public function configure(): void
    {
        $this->setTheme('tailwind');
        $this->setPrimaryKey('id');
        $this->setSearchDebounce(350);
        $this->setPerPageAccepted([10, 25, 50, 100]);
        $this->setDefaultPerPage(10);
        $this->setLoadingPlaceholderEnabled();
        $this->setHideBulkActionsWhenEmptyEnabled();

        // Custom default attributes tailored to Vibe UI design tokens
        $this->setComponentWrapperAttributes([
            'class' => 'w-full space-y-4 text-foreground antialiased @container',
        ]);

        $this->setTableWrapperAttributes([
            'class' => 'vibe-datatable-wrapper w-full overflow-x-auto border border-table-border bg-card text-card-foreground shadow-2xs',
        ]);

        $this->syncTableAttributes();

        $this->setTheadAttributes([
            'class' => 'border-b border-table-border bg-table-header text-xs font-semibold uppercase tracking-wider text-table-header-foreground',
        ]);

        $this->setTbodyAttributes([
            'class' => 'divide-y divide-table-border text-sm',
        ]);

        $this->setTrAttributes(function ($row, $index) {
            return [
                'class' => 'transition-colors hover:bg-table-row-hover',
            ];
        });

        $this->setThAttributes(function ($column) {
            if ($column->getTitle() === 'bulkactions' && $column->isLabel()) {
                return [
                    'class' => 'w-14 min-w-14 px-2 py-3 text-center align-middle font-semibold text-table-header-foreground whitespace-nowrap select-none',
                ];
            }

            return [
                'class' => 'py-3 px-4 font-semibold text-table-header-foreground whitespace-nowrap',
            ];
        });

        $this->setTdAttributes(function ($column, $row, $colIndex, $rowIndex) {
            if ($column instanceof EditableColumn) {
                $wrapClass = $column->getEditableType() === 'textarea'
                    ? 'whitespace-normal'
                    : 'whitespace-nowrap';

                return [
                    'default' => false,
                    'class' => "py-2 px-3 align-middle text-sm text-foreground {$wrapClass}",
                ];
            }

            return [
                'class' => 'py-3.5 px-4 align-middle text-foreground whitespace-nowrap',
            ];
        });
    }

    protected const BASE_TABLE_CLASSES = 'w-full text-left text-sm caption-bottom select-text';

    protected const BORDERED_TABLE_CLASSES = 'border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border';

    protected const STRIPED_TABLE_CLASSES = 'vibe-datatable-striped';

    protected bool $borderedStatus = false;

    protected bool $stripedStatus = false;

    /**
     * Resolve utility classes for DataTable visual variants.
     */
    public static function variantTableClasses(bool $bordered = false, bool $striped = false): string
    {
        return trim(implode(' ', array_filter([
            $bordered ? self::BORDERED_TABLE_CLASSES : '',
            $striped ? self::STRIPED_TABLE_CLASSES : '',
        ])));
    }

    protected function syncTableAttributes(): void
    {
        $variantClasses = self::variantTableClasses($this->borderedStatus, $this->stripedStatus);

        $this->setTableAttributes([
            'class' => trim(self::BASE_TABLE_CLASSES . ' ' . $variantClasses),
        ]);
    }

    public function getBorderedStatus(): bool
    {
        return $this->borderedStatus;
    }

    public function setBorderedStatus(bool $status): self
    {
        $this->borderedStatus = $status;
        $this->syncTableAttributes();

        return $this;
    }

    public function setBorderedEnabled(): self
    {
        return $this->setBorderedStatus(true);
    }

    public function setBorderedDisabled(): self
    {
        return $this->setBorderedStatus(false);
    }

    public function getStripedStatus(): bool
    {
        return $this->stripedStatus;
    }

    public function setStripedStatus(bool $status): self
    {
        $this->stripedStatus = $status;
        $this->syncTableAttributes();

        return $this;
    }

    public function setStripedEnabled(): self
    {
        return $this->setStripedStatus(true);
    }

    public function setStripedDisabled(): self
    {
        return $this->setStripedStatus(false);
    }

    public function setZebraStatus(bool $status): self
    {
        return $this->setStripedStatus($status);
    }

    public function setZebraEnabled(): self
    {
        return $this->setStripedEnabled();
    }

    public function setZebraDisabled(): self
    {
        return $this->setStripedDisabled();
    }

    /**
     * Set DataTable visual variant (default, striped, zebra, bordered).
     * Compose setBorderedEnabled()->setStripedEnabled() to combine both styles.
     */
    public function setVariant(string $variant): self
    {
        $normalized = strtolower(trim($variant));

        return match ($normalized) {
            'default' => $this->setBorderedStatus(false)->setStripedStatus(false),
            'striped', 'zebra' => $this->setBorderedStatus(false)->setStripedStatus(true),
            'bordered' => $this->setStripedStatus(false)->setBorderedStatus(true),
            default => throw new \InvalidArgumentException("Unsupported DataTable variant [{$variant}]. Allowed: default, striped, zebra, bordered."),
        };
    }

    protected bool $dragSelectStatus = true;

    public function setDragSelectStatus(bool $status): self
    {
        $this->dragSelectStatus = $status;

        return $this;
    }

    public function setDragSelectEnabled(): self
    {
        return $this->setDragSelectStatus(true);
    }

    public function setDragSelectDisabled(): self
    {
        return $this->setDragSelectStatus(false);
    }

    public function getDragSelectStatus(): bool
    {
        return $this->dragSelectStatus;
    }

    /**
     * Default skeleton loading placeholder for Livewire 3 lazy loading.
     * Prevents Cumulative Layout Shift (CLS) and matches Vibe UI table design tokens.
     * Child components can override this method for custom loading states.
     */
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="vibe-datatable-root">
            <div wire:key="vibe-datatable-loading-skeleton" class="w-full space-y-4 animate-pulse antialiased select-none" aria-hidden="true">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 p-1">
                    <div class="vibe-datatable-skeleton-control h-9 w-64 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60"></div>
                    <div class="flex items-center gap-2">
                        <div class="vibe-datatable-skeleton-control h-9 w-24 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60"></div>
                        <div class="vibe-datatable-skeleton-control h-9 w-24 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60"></div>
                    </div>
                </div>
                <div class="vibe-datatable-wrapper w-full overflow-hidden border border-table-border bg-card shadow-2xs">
                    <div class="h-10 bg-table-header border-b border-table-border flex items-center px-4 gap-6">
                        <div class="h-3 w-16 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded"></div>
                        <div class="h-3 w-32 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded"></div>
                        <div class="h-3 w-40 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded"></div>
                        <div class="h-3 w-28 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded"></div>
                    </div>
                    <div class="divide-y divide-table-border">
                        <div class="h-12 flex items-center px-4 gap-6">
                            <div class="h-3.5 w-12 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-28 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-36 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-24 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                        </div>
                        <div class="h-12 flex items-center px-4 gap-6">
                            <div class="h-3.5 w-12 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-32 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-28 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-24 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                        </div>
                        <div class="h-12 flex items-center px-4 gap-6">
                            <div class="h-3.5 w-12 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-24 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-40 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-20 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                        </div>
                        <div class="h-12 flex items-center px-4 gap-6">
                            <div class="h-3.5 w-12 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-36 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-28 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                            <div class="h-3.5 w-24 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        HTML;
    }

    /**
     * Context Menu flag.
     * Can be set to true directly ($this->contextMenu = true) or via $this->setContextMenuEnabled().
     */
    public bool $contextMenu = false;

    public string $contextMenuWidth = '48';

    public bool $contextMenuCloseOnClick = true;

    protected bool $contextMenuStatus = false;

    public function setContextMenuWidth(string $width): self
    {
        $this->contextMenuWidth = $width;

        return $this;
    }

    public function setContextMenuCloseOnClick(bool $status): self
    {
        $this->contextMenuCloseOnClick = $status;

        return $this;
    }

    public function setContextMenuStatus(bool $status): self
    {
        $this->contextMenuStatus = $status;

        return $this;
    }

    public function setContextMenuEnabled(): self
    {
        return $this->setContextMenuStatus(true);
    }

    public function setContextMenuDisabled(): self
    {
        return $this->setContextMenuStatus(false);
    }

    public function hasContextMenu(): bool
    {
        return ($this->contextMenu || $this->contextMenuStatus) && ! empty($this->contextMenu());
    }

    /**
     * Data passed from the row to Alpine $context.data on right-click.
     * Can be overridden by child tables to provide additional row fields.
     */
    public function contextData($row): array
    {
        return [
            'id' => $row->{$this->getPrimaryKey()},
        ];
    }

    /**
     * Default context menu template.
     * Can be overridden by child tables (similar to placeholder()).
     */
    public function contextMenu(): ?string
    {
        return <<<'HTML'
            <vibe:context.label class="normal-case tracking-normal">
                <span class="block truncate font-medium text-foreground" x-text="$context.data.name"></span>
            </vibe:context.label>
            <vibe:context.divider />
            <vibe:context.item @click="$wire.edit($context.data.id)">
                <svg class="size-4 mr-2 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                Edit
            </vibe:context.item>
            <vibe:context.item.delete wire:click="delete($context.data.id)" />
        HTML;
    }

    /**
     * Custom Bulk Actions template view (Blade HTML string).
     */
    public ?string $bulkActionsView = null;

    /**
     * Whether to render bulk actions as a traditional dropdown instead of button group.
     */
    public bool $bulkActionsAsDropdown = false;

    public function setBulkActionsView(?string $view): self
    {
        $this->bulkActionsView = $view;

        return $this;
    }

    public function setBulkActionsAsDropdown(bool $status = true): self
    {
        $this->bulkActionsAsDropdown = $status;

        return $this;
    }

    public function isBulkActionsAsDropdown(): bool
    {
        return $this->bulkActionsAsDropdown;
    }

    /**
     * Default Bulk Actions template (mirip placeholder() dan contextMenu()).
     * Secara bawaan langsung merender Button Group dengan vibe:button.group dan vibe:button.delete.
     * Dapat di-override oleh child table jika ingin kustomisasi tata letak.
     */
    public function bulkActionsView(): ?string
    {
        if ($this->bulkActionsView !== null) {
            return $this->bulkActionsView;
        }

        return <<<'HTML'
            <div x-cloak x-show="(selectedItems?.length ?? 0) > 0 || selectAllStatus || hideBulkActionsWhenEmpty == false" class="flex flex-wrap items-center justify-center gap-1.5">
                @foreach ($table->getBulkActions() as $action => $title)
                    @php
                        $actionLower = strtolower($action);
                        $titleLower = strtolower($title);
                        $isExport = str_contains($actionLower, 'export') || str_contains($titleLower, 'export') || str_contains($titleLower, 'ekspor') || str_contains($titleLower, 'csv');
                        $isDelete = str_contains($actionLower, 'delete') || str_contains($titleLower, 'delete') || str_contains($titleLower, 'hapus') || str_contains($titleLower, 'trash');
                    @endphp

                    @if ($isDelete)
                        <vibe:button.delete
                            variant="destructive"
                            size="xs"
                            wire:click="{{ $action }}"
                            :message="$table->hasConfirmationMessage($action) ? $table->getBulkActionConfirmMessage($action) : null"
                            wire:key="{{ $table->getTableName() }}-bulk-action-btn-{{ $action }}"
                            wire:loading.attr="disabled"
                            x-bind:disabled="(selectedItems?.length ?? 0) === 0 && !selectAllStatus"
                            class="rounded-full min-h-7 flex-1 sm:flex-none justify-center gap-1.5 font-medium px-3 shadow-xs"
                            title="{{ $title }}"
                            aria-label="{{ $title }}"
                        >
                            <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                            <span class="text-xs">{{ $title }}</span>
                        </vibe:button.delete>
                    @else
                        <vibe:button
                            type="button"
                            variant="secondary"
                            size="xs"
                            wire:click="{{ $action }}"
                            :wire:confirm="$table->hasConfirmationMessage($action) ? $table->getBulkActionConfirmMessage($action) : null"
                            wire:key="{{ $table->getTableName() }}-bulk-action-btn-{{ $action }}"
                            wire:loading.attr="disabled"
                            x-bind:disabled="(selectedItems?.length ?? 0) === 0 && !selectAllStatus"
                            class="rounded-full min-h-7 flex-1 sm:flex-none justify-center gap-1.5 font-medium px-3 shadow-none"
                            title="{{ $title }}"
                            aria-label="{{ $title }}"
                        >
                            @if ($isExport)
                                <svg class="size-3.5 text-emerald-600 dark:text-emerald-400 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 7c0-1.886 0-2.828.586-3.414C5.172 3 6.114 3 8 3h6.172a3 3 0 0 1 2.121.879l2.828 2.828A3 3 0 0 1 20 8.828V17c0 1.886 0 2.828-.586 3.414C18.828 21 17.886 21 16 21H8c-1.886 0-2.828 0-3.414-.586C4 19.828 4 18.886 4 17V7z" />
                                    <path d="M8 12h8M8 16h5" />
                                </svg>
                            @else
                                <svg class="size-3.5 text-muted-foreground shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 12l3 3 5-5" />
                                </svg>
                            @endif
                            <span class="text-xs">{{ $title }}</span>
                        </vibe:button>
                    @endif
                @endforeach
            </div>
        HTML;
    }

    /**
     * Determine if bulk actions should be considered present.
     */
    public function hasBulkActions(): bool
    {
        if ($this->bulkActionsView !== null) {
            return ! empty($this->bulkActionsView);
        }

        return count($this->bulkActions()) > 0;
    }

    /**
     * Opt-in column width resizing (client-side <colgroup> + rAF pointer capture).
     */
    protected bool $resizableColumnsStatus = false;

    public function setResizableColumnsStatus(bool $status): self
    {
        $this->resizableColumnsStatus = $status;

        return $this;
    }

    public function setResizableColumnsEnabled(): self
    {
        return $this->setResizableColumnsStatus(true);
    }

    public function setResizableColumnsDisabled(): self
    {
        return $this->setResizableColumnsStatus(false);
    }

    public function getResizableColumnsStatus(): bool
    {
        return $this->resizableColumnsStatus;
    }

    /**
     * Opt-in column reordering (header drag handle + Columns dropdown Up/Down).
     */
    protected bool $columnReorderStatus = false;

    /** @var array<int, string> */
    public array $columnOrder = [];

    public function setColumnReorderStatus(bool $status): self
    {
        $this->columnReorderStatus = $status;

        return $this;
    }

    public function setColumnReorderEnabled(): self
    {
        return $this->setColumnReorderStatus(true);
    }

    public function setColumnReorderDisabled(): self
    {
        return $this->setColumnReorderStatus(false);
    }

    public function getColumnReorderStatus(): bool
    {
        return $this->columnReorderStatus;
    }

    /**
     * Persist updated column slug order.
     *
     * @param  array<int, string>  $order
     */
    public function updateColumnOrder(array $order): void
    {
        $this->columnOrder = array_values(array_unique(array_filter(array_map('strval', $order), static fn ($v) => $v !== '')));
    }

    public function moveColumnOrder(string $slug, int $direction): void
    {
        $current = array_keys($this->getOrderedColumnsForSelect());
        $pos = array_search($slug, $current, true);
        if ($pos === false) {
            return;
        }
        $target = $pos + $direction;
        if ($target < 0 || $target >= count($current)) {
            return;
        }
        $swap = $current[$target];
        $current[$target] = $slug;
        $current[$pos] = $swap;
        $this->updateColumnOrder($current);
    }

    public function resetColumnOrder(): void
    {
        $this->columnOrder = [];
    }

    /**
     * Return selectedVisibleColumns sorted by $this->columnOrder when column reorder is active.
     */
    public function getOrderedSelectedVisibleColumns()
    {
        $visible = $this->selectedVisibleColumns;
        if (! $this->columnReorderStatus || empty($this->columnOrder)) {
            return $visible;
        }

        $rank = array_flip($this->columnOrder);

        $sorted = collect($visible)->sortBy(static function ($column, $index) use ($rank) {
            $slug = method_exists($column, 'getSlug') ? (string) $column->getSlug() : (string) $index;

            return $rank[$slug] ?? (1000 + (int) $index);
        })->values();

        return is_array($visible) ? $sorted->all() : $sorted;
    }

    /**
     * Return column select options ordered by $this->columnOrder when column reorder is active.
     *
     * @return array<string, string>
     */
    public function getOrderedColumnsForSelect(): array
    {
        $cols = $this->getColumnsForColumnSelect();
        if (! is_array($cols)) {
            $cols = iterator_to_array($cols);
        }
        if (! $this->columnReorderStatus || empty($this->columnOrder)) {
            return $cols;
        }

        $ordered = [];
        foreach ($this->columnOrder as $slug) {
            if (array_key_exists($slug, $cols)) {
                $ordered[$slug] = $cols[$slug];
            }
        }
        foreach ($cols as $slug => $title) {
            if (! array_key_exists($slug, $ordered)) {
                $ordered[$slug] = $title;
            }
        }

        return $ordered;
    }

    /**
     * Table density size ('compact' | 'default' | 'relaxed').
     */
    public string $density = 'default';

    protected bool $densityToggleStatus = false;

    public function setDensity(string $density): self
    {
        $normalized = strtolower(trim($density));
        if (! in_array($normalized, ['compact', 'default', 'relaxed'], true)) {
            throw new \InvalidArgumentException("Unsupported DataTable density [{$density}]. Allowed: compact, default, relaxed.");
        }
        $this->density = $normalized;

        return $this;
    }

    public function getDensity(): string
    {
        return in_array($this->density, ['compact', 'default', 'relaxed'], true) ? $this->density : 'default';
    }

    public function setDensityToggleStatus(bool $status): self
    {
        $this->densityToggleStatus = $status;

        return $this;
    }

    public function setDensityToggleEnabled(): self
    {
        return $this->setDensityToggleStatus(true);
    }

    public function setDensityToggleDisabled(): self
    {
        return $this->setDensityToggleStatus(false);
    }

    public function getDensityToggleStatus(): bool
    {
        return $this->densityToggleStatus;
    }

    /**
     * Optional localStorage key for persisting client-side column widths & density.
     */
    protected ?string $layoutStorageKey = null;

    public function setLayoutStorageKey(?string $key): self
    {
        $this->layoutStorageKey = $key !== null && trim($key) !== '' ? trim($key) : null;

        return $this;
    }

    public function getLayoutStorageKey(): ?string
    {
        return $this->layoutStorageKey;
    }

    /**
     * Sticky thead / tfoot and bounded vertical scroll viewport height.
     */
    protected bool $stickyHeaderStatus = false;

    protected bool $stickyFooterStatus = false;

    protected ?string $tableMaxHeight = null;

    /** @var array<string, 'left'|'right'> */
    protected array $pinnedColumns = [];

    public function setStickyHeaderStatus(bool $status): self
    {
        $this->stickyHeaderStatus = $status;

        return $this;
    }

    public function setStickyHeaderEnabled(): self
    {
        return $this->setStickyHeaderStatus(true);
    }

    public function setStickyHeaderDisabled(): self
    {
        return $this->setStickyHeaderStatus(false);
    }

    public function getStickyHeaderStatus(): bool
    {
        return $this->stickyHeaderStatus;
    }

    public function setStickyFooterStatus(bool $status): self
    {
        $this->stickyFooterStatus = $status;

        return $this;
    }

    public function setStickyFooterEnabled(): self
    {
        return $this->setStickyFooterStatus(true);
    }

    public function setStickyFooterDisabled(): self
    {
        return $this->setStickyFooterStatus(false);
    }

    public function getStickyFooterStatus(): bool
    {
        return $this->stickyFooterStatus;
    }

    public function setTableMaxHeight(int|string|null $height): self
    {
        if ($height === null) {
            $this->tableMaxHeight = null;

            return $this;
        }
        $raw = trim((string) $height);
        $this->tableMaxHeight = $raw === '' ? null : (is_numeric($raw) ? "{$raw}px" : $raw);

        return $this;
    }

    public function getTableMaxHeight(): ?string
    {
        return $this->tableMaxHeight;
    }

    /**
     * Pin specific columns ('left' or 'right') inside the horizontal table scroll viewport.
     *
     * @param  array<string, string>  $pinned
     */
    public function setPinnedColumns(array $pinned): self
    {
        $normalized = [];
        foreach ($pinned as $slug => $side) {
            $key = trim((string) $slug);
            $dir = strtolower(trim((string) $side));
            if ($key !== '' && in_array($dir, ['left', 'right'], true)) {
                $normalized[$key] = $dir;
            }
        }
        $this->pinnedColumns = $normalized;

        return $this;
    }

    public function setPinnedColumn(string $slug, string $side = 'left'): self
    {
        $dir = strtolower(trim($side));
        if (! in_array($dir, ['left', 'right'], true)) {
            throw new \InvalidArgumentException("Unsupported pin side [{$side}]. Allowed: left, right.");
        }
        $key = trim($slug);
        if ($key !== '') {
            $this->pinnedColumns[$key] = $dir;
        }

        return $this;
    }

    /** @return array<string, 'left'|'right'> */
    public function getPinnedColumns(): array
    {
        return $this->pinnedColumns;
    }

    public function hasPinnedColumns(): bool
    {
        return $this->pinnedColumns !== [];
    }

    public function hasLeftPinnedColumns(): bool
    {
        return in_array('left', $this->pinnedColumns, true);
    }

    public function getColumnPinSide($column): ?string
    {
        if ($this->pinnedColumns === [] || ! $column) {
            return null;
        }

        $candidates = [];
        if (method_exists($column, 'getSlug')) {
            $candidates[] = (string) $column->getSlug();
        }
        if (method_exists($column, 'getField') && $column->hasField()) {
            $candidates[] = (string) $column->getField();
        }
        if (method_exists($column, 'getTitle')) {
            $candidates[] = \Illuminate\Support\Str::slug((string) $column->getTitle(), '_');
            $candidates[] = \Illuminate\Support\Str::slug((string) $column->getTitle(), '-');
        }

        foreach ($candidates as $candidate) {
            if ($candidate !== '' && isset($this->pinnedColumns[$candidate])) {
                return $this->pinnedColumns[$candidate];
            }
        }

        return null;
    }

    protected ?string $emptyDescription = null;

    protected ?string $emptyIcon = null;

    public function setEmptyDescription(?string $description): self
    {
        $this->emptyDescription = $description !== null && trim($description) !== '' ? trim($description) : null;

        return $this;
    }

    public function getEmptyDescription(): ?string
    {
        return $this->emptyDescription;
    }

    public function setEmptyIcon(?string $icon): self
    {
        $this->emptyIcon = $icon !== null && trim($icon) !== '' ? trim($icon) : null;

        return $this;
    }

    public function getEmptyIcon(): ?string
    {
        return $this->emptyIcon;
    }
}
