import * as React from 'react';
import { cn } from '../../lib/cn';
import { Button } from '../Button';
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from '../Dropdown';
import type { DataTableBulkAction, DataTableBulkActionHelpers, DataTableLabels } from './types';

function DefaultBulkActionIcon({ actionKey, label }: { actionKey: string; label: string }) {
    const lower = `${actionKey} ${label}`.toLowerCase();
    const isExport = lower.includes('export') || lower.includes('ekspor') || lower.includes('csv');
    const isDelete = lower.includes('delete') || lower.includes('hapus') || lower.includes('trash');

    if (isExport) {
        return (
            <svg className="size-3.5 text-emerald-600 dark:text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M4 7c0-1.886 0-2.828.586-3.414C5.172 3 6.114 3 8 3h6.172a3 3 0 0 1 2.121.879l2.828 2.828A3 3 0 0 1 20 8.828V17c0 1.886 0 2.828-.586 3.414C18.828 21 17.886 21 16 21H8c-1.886 0-2.828 0-3.414-.586C4 19.828 4 18.886 4 17V7z" />
                <path d="M8 12h8M8 16h5" />
            </svg>
        );
    }

    if (isDelete) {
        return (
            <svg className="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
            </svg>
        );
    }

    return (
        <svg className="size-3.5 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M8 12l3 3 5-5" />
        </svg>
    );
}

export interface DataTableBulkDockProps<T> {
    visible: boolean;
    selectedKeys: string[];
    totalItemsCount: number;
    canSelectAllAcrossPages: boolean;
    selectAllAcrossPages: boolean;
    onSelectAllAcrossPages: () => void;
    onClearSelected: () => void;
    bulkActions: Array<DataTableBulkAction<T>>;
    bulkActionsAsDropdown: boolean;
    renderBulkActions?: (helpers: DataTableBulkActionHelpers<T>) => React.ReactNode;
    helpers: DataTableBulkActionHelpers<T>;
    onTriggerAction: (action: DataTableBulkAction<T>) => void;
    labels: Required<DataTableLabels>;
}

export function DataTableBulkDock<T>({
    visible,
    selectedKeys,
    totalItemsCount,
    canSelectAllAcrossPages,
    selectAllAcrossPages,
    onSelectAllAcrossPages,
    onClearSelected,
    bulkActions,
    bulkActionsAsDropdown,
    renderBulkActions,
    helpers,
    onTriggerAction,
    labels,
}: DataTableBulkDockProps<T>) {
    const toolbarRef = React.useRef<HTMLDivElement | null>(null);
    const [bulkDropdownOpen, setBulkDropdownOpen] = React.useState(false);

    if (!visible || (bulkActions.length === 0 && !renderBulkActions)) {
        return null;
    }

    const displayCount = selectAllAcrossPages ? totalItemsCount : selectedKeys.length;
    const hasSelection = selectedKeys.length > 0 || selectAllAcrossPages;

    const handleToolbarKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        if (!toolbarRef.current) return;
        const buttons = Array.from(
            toolbarRef.current.querySelectorAll<HTMLButtonElement>('button:not([disabled])'),
        ).filter((btn) => btn.offsetParent !== null);
        const idx = buttons.indexOf(document.activeElement as HTMLButtonElement);
        if (idx === -1 || buttons.length < 2) return;

        let nextIdx = -1;
        if (event.key === 'ArrowRight') nextIdx = (idx + 1) % buttons.length;
        else if (event.key === 'ArrowLeft') nextIdx = (idx - 1 + buttons.length) % buttons.length;
        else if (event.key === 'Home') nextIdx = 0;
        else if (event.key === 'End') nextIdx = buttons.length - 1;

        if (nextIdx !== -1) {
            event.preventDefault();
            buttons[nextIdx]?.focus();
        }
    };

    return (
        <div className="pointer-events-none sticky bottom-5 z-20 mt-4 flex justify-center px-3 w-full transition-all duration-200">
            <div
                ref={toolbarRef}
                role="toolbar"
                data-vibe-bulk-toolbar="true"
                aria-label={labels.bulkActions}
                onKeyDown={handleToolbarKeyDown}
                {...({ focusgroup: 'toolbar wrap' } as Record<string, string>)}
                className="pointer-events-auto inline-flex flex-wrap items-center justify-center gap-2 max-w-full rounded-2xl sm:rounded-full border border-border/75 dark:border-border/80 bg-popover/95 supports-backdrop-filter:bg-popover/85 text-popover-foreground backdrop-blur-xl px-3 py-1.5 sm:ps-4 sm:pe-1.5 sm:py-1.5 shadow-[0_10px_28px_-6px_rgb(0_0_0/0.14),0_2px_6px_-1px_rgb(0_0_0/0.06)] dark:shadow-[0_10px_28px_-6px_rgb(0_0_0/0.45),0_2px_8px_-2px_rgb(0_0_0/0.25)] animate-vibe-pop transition-all duration-200 starting:opacity-0 starting:translate-y-2"
            >
                <div role="group" aria-label={labels.selectedCount} className="flex flex-wrap items-center gap-1.5 text-xs">
                    <span className="inline-flex items-center gap-1 text-xs whitespace-nowrap">
                        <span className="font-semibold text-foreground tabular-nums">{displayCount}</span>
                        <span className="text-muted-foreground">{labels.selectedCount}</span>
                    </span>

                    {canSelectAllAcrossPages && selectedKeys.length > 0 && selectedKeys.length < totalItemsCount && !selectAllAcrossPages ? (
                        <button
                            type="button"
                            onClick={onSelectAllAcrossPages}
                            className="inline-flex items-center min-h-7 min-w-6 px-2 rounded-full text-xs font-medium text-primary hover:bg-primary/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            {labels.selectAll} (<span className="tabular-nums">{totalItemsCount}</span>)
                        </button>
                    ) : null}

                    {hasSelection ? (
                        <button
                            type="button"
                            onClick={onClearSelected}
                            className="inline-flex items-center min-h-7 min-w-6 px-2 rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            {labels.clearSelected}
                        </button>
                    ) : null}
                </div>

                <span role="separator" aria-orientation="vertical" className="hidden sm:block h-4 w-0 border-l border-border/80 shrink-0 mx-0.5" />

                <div role="group" aria-label={labels.bulkActions} className="flex flex-wrap items-center justify-center gap-1.5 shrink-0">
                    {renderBulkActions ? (
                        renderBulkActions(helpers)
                    ) : bulkActionsAsDropdown ? (
                        <Dropdown onOpenChange={setBulkDropdownOpen}>
                            <DropdownTrigger asChild>
                                <Button
                                    variant="secondary"
                                    size="xs"
                                    className="rounded-full min-h-7 px-3 gap-1.5 font-medium"
                                >
                                    <svg className="size-3.5 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M4 6h16M4 12h10M4 18h7" />
                                    </svg>
                                    <span>
                                        {labels.bulkActions}
                                        {hasSelection ? ` (${displayCount})` : ''}
                                    </span>
                                    <svg
                                        className={cn(
                                            'size-3.5 text-muted-foreground transition-transform duration-150',
                                            bulkDropdownOpen && 'rotate-180',
                                        )}
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="1.5"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M6 9l6 6 6-6" />
                                    </svg>
                                </Button>
                            </DropdownTrigger>
                            <DropdownMenu align="top-end" className="min-w-48">
                                {bulkActions.map((action) => {
                                    const lower = `${action.key} ${action.label}`.toLowerCase();
                                    const isDelete =
                                        action.variant === 'destructive' ||
                                        lower.includes('delete') ||
                                        lower.includes('hapus') ||
                                        lower.includes('trash');
                                    const isDisabled =
                                        !hasSelection ||
                                        (typeof action.disabled === 'function' ? action.disabled(helpers) : Boolean(action.disabled));
                                    return (
                                        <DropdownItem
                                            key={action.key}
                                            variant={isDelete ? 'destructive' : 'default'}
                                            disabled={isDisabled}
                                            onClick={() => onTriggerAction(action)}
                                            className="gap-2"
                                        >
                                            {action.icon ?? <DefaultBulkActionIcon actionKey={action.key} label={action.label} />}
                                            <span>{action.label}</span>
                                        </DropdownItem>
                                    );
                                })}
                            </DropdownMenu>
                        </Dropdown>
                    ) : (
                        bulkActions.map((action) => {
                            const lower = `${action.key} ${action.label}`.toLowerCase();
                            const isDelete =
                                action.variant === 'destructive' ||
                                lower.includes('delete') ||
                                lower.includes('hapus') ||
                                lower.includes('trash');
                            const buttonVariant = action.variant ?? (isDelete ? 'destructive' : 'secondary');
                            const isDisabled =
                                !hasSelection ||
                                (typeof action.disabled === 'function' ? action.disabled(helpers) : Boolean(action.disabled));

                            return (
                                <Button
                                    key={action.key}
                                    type="button"
                                    size="xs"
                                    variant={buttonVariant}
                                    disabled={isDisabled}
                                    onClick={() => onTriggerAction(action)}
                                    className={cn(
                                        'rounded-full min-h-7 flex-1 sm:flex-none justify-center gap-1.5 font-medium px-3',
                                        isDelete ? 'shadow-xs' : 'shadow-none',
                                    )}
                                    title={action.label}
                                    aria-label={action.label}
                                >
                                    {action.icon ?? <DefaultBulkActionIcon actionKey={action.key} label={action.label} />}
                                    <span className="text-xs">{action.label}</span>
                                </Button>
                            );
                        })
                    )}
                </div>
            </div>
        </div>
    );
}
