import * as React from 'react';
import { useOptionalVibeAlert } from '../lib/alert-context';
import { cn } from '../lib/cn';
import { Button, type ButtonSize, type ButtonVariant } from './Button';
import { Checkbox } from './Checkbox';
import { DateTime } from './DateTime';
import { FieldLabel, FieldMessage } from './Field';
import { useFieldError } from './Form';
import { Input } from './Input';
import { Select, type VibeSelectOption } from './Select';
import { Switch } from './Switch';
import { Textarea } from './Textarea';

export type DynamicFormVariant = 'card' | 'bordered' | 'table' | 'ghost';
export type DynamicFormDragHandle = 'visible' | 'hover' | 'hidden';
export type DynamicFormFieldType =
    | 'input'
    | 'text'
    | 'email'
    | 'number'
    | 'url'
    | 'password'
    | 'tel'
    | 'date'
    | 'date-time'
    | 'datetime'
    | 'time'
    | 'textarea'
    | 'select'
    | 'checkbox'
    | 'switch';

export interface DynamicFormFieldSchema {
    name: string;
    label: string;
    type?: DynamicFormFieldType;
    placeholder?: string;
    options?: VibeSelectOption[];
    required?: boolean;
    rows?: number;
    defaultValue?: string | number | boolean;
    colSpan?: 1 | 2;
    mode?: 'single' | 'range' | 'datetime' | 'time';
    clearable?: boolean;
}

export interface DynamicFormItem {
    id: string;
    [key: string]: string | number | boolean | undefined;
}

export interface DynamicFormProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    required?: boolean;
    items?: DynamicFormItem[];
    defaultItems?: DynamicFormItem[];
    defaultCount?: number;
    onItemsChange?: (items: DynamicFormItem[]) => void;
    fields?: DynamicFormFieldSchema[];
    schema?: DynamicFormFieldSchema[];
    createItem?: () => DynamicFormItem;
    renderItem?: (
        item: DynamicFormItem,
        index: number,
        updateItem: (patch: Partial<DynamicFormItem>) => void,
    ) => React.ReactNode;
    min?: number;
    max?: number;
    allowReorder?: boolean;
    allowDuplicate?: boolean;
    collapsible?: boolean;
    confirmDelete?: boolean;
    confirmDeleteTitle?: string;
    confirmDeleteMessage?: string;
    confirmDeleteText?: string;
    confirmCancelText?: string;
    dragHandle?: DynamicFormDragHandle;
    variant?: DynamicFormVariant;
    addText?: string;
    addButtonVariant?: ButtonVariant;
    addButtonSize?: ButtonSize;
    emptyTitle?: string;
    emptyDescription?: string;
    itemsLabel?: string;
    maxReachedText?: string;
    itemTitlePrefix?: string;
    getItemTitle?: (item: DynamicFormItem, index: number) => React.ReactNode;
    wrapperClassName?: string;
    className?: string;
}

const VARIANT_CLASSES: Record<DynamicFormVariant, string> = {
    card: 'vibe-dynamic-form-card group/df-row w-full border border-border bg-card text-card-foreground shadow-2xs relative transition-all duration-150 focus-within:z-30',
    bordered: 'vibe-dynamic-form-card group/df-row w-full border border-border bg-background p-4 relative transition-all duration-150 focus-within:z-30',
    table: 'group/df-row py-3 px-4 border-b border-border last:border-b-0 flex flex-col sm:flex-row sm:items-end gap-3 relative transition-all duration-150 focus-within:z-30',
    ghost: 'group/df-row w-full border-b border-border/60 pb-4 pt-2 relative transition-all duration-150 focus-within:z-30',
};

export interface DynamicFormRowProps {
    index: number;
    total: number;
    rowId?: string;
    title?: React.ReactNode;
    variant?: DynamicFormVariant;
    dragHandle?: DynamicFormDragHandle;
    collapsible?: boolean;
    collapsed?: boolean;
    onToggleCollapse?: () => void;
    allowReorder?: boolean;
    allowDuplicate?: boolean;
    canRemove?: boolean;
    canAddMore?: boolean;
    draggable?: boolean;
    isDragged?: boolean;
    isDragOver?: boolean;
    dragOffsetY?: number;
    dropIndicator?: 'before' | 'after' | null;
    onDragHandlePointerDown?: (e: React.PointerEvent<HTMLElement>) => void;
    onDragStart?: (e: React.DragEvent<HTMLDivElement>) => void;
    onDragEnd?: () => void;
    onDragOver?: (e: React.DragEvent<HTMLDivElement>) => void;
    onDragLeave?: () => void;
    onDrop?: (e: React.DragEvent<HTMLDivElement>) => void;
    onMoveUp?: () => void;
    onMoveDown?: () => void;
    onDuplicate?: () => void;
    onRemove?: () => void;
    children?: React.ReactNode;
}

export const DynamicFormRow = React.forwardRef<HTMLDivElement, DynamicFormRowProps>(function DynamicFormRow(
    {
        index,
        total,
        rowId,
        title,
        variant = 'card',
        dragHandle = 'visible',
        collapsible = false,
        collapsed = false,
        onToggleCollapse,
        allowReorder = true,
        allowDuplicate = true,
        canRemove = true,
        canAddMore = true,
        draggable = false,
        isDragged = false,
        isDragOver = false,
        dragOffsetY = 0,
        dropIndicator = null,
        onDragHandlePointerDown,
        onDragStart,
        onDragEnd,
        onDragOver,
        onDragLeave,
        onDrop,
        onMoveUp,
        onMoveDown,
        onDuplicate,
        onRemove,
        children,
    },
    ref,
) {
    const showGrip = allowReorder && dragHandle !== 'hidden';

    const gripElement = showGrip ? (
        <span
            onPointerDown={allowReorder ? onDragHandlePointerDown : undefined}
            className={cn(
                'vibe-drag-handle text-muted-foreground/60 hover:text-foreground cursor-grab active:cursor-grabbing select-none touch-none transition-opacity p-0.5 rounded',
                dragHandle === 'hover' && 'opacity-100 md:opacity-0 md:group-hover/df-row:opacity-100 md:group-focus-within/df-row:opacity-100',
            )}
            aria-hidden="true"
        >
            <svg className="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <circle cx="9" cy="6" r="1.5" />
                <circle cx="15" cy="6" r="1.5" />
                <circle cx="9" cy="12" r="1.5" />
                <circle cx="15" cy="12" r="1.5" />
                <circle cx="9" cy="18" r="1.5" />
                <circle cx="15" cy="18" r="1.5" />
            </svg>
        </span>
    ) : null;

    const actionButtons = (
        <div className="flex items-center gap-1 shrink-0">
            {allowReorder ? (
                <>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-xs"
                        aria-label="Move row up"
                        disabled={index === 0}
                        onClick={onMoveUp}
                        className="vibe-dynamic-form-move-up"
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="m18 15-6-6-6 6" />
                        </svg>
                    </Button>
                    <Button
                        type="button"
                        variant="ghost"
                        size="icon-xs"
                        aria-label="Move row down"
                        disabled={index === total - 1}
                        onClick={onMoveDown}
                        className="vibe-dynamic-form-move-down"
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </Button>
                    <span className="w-px h-3.5 bg-border mx-0.5" aria-hidden="true" />
                </>
            ) : null}
            {allowDuplicate ? (
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-xs"
                    aria-label="Duplicate row"
                    disabled={!canAddMore}
                    onClick={onDuplicate}
                    className="vibe-dynamic-form-duplicate"
                >
                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                </Button>
            ) : null}
            {collapsible ? (
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-xs"
                    aria-label={collapsed ? 'Expand row' : 'Collapse row'}
                    aria-expanded={!collapsed}
                    onClick={onToggleCollapse}
                    className="vibe-dynamic-form-collapse"
                >
                    <svg
                        className={cn('vibe-dynamic-form-chevron size-3.5 transition-transform duration-200', collapsed && '-rotate-90')}
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth={1.75}
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </Button>
            ) : null}
            <Button
                type="button"
                variant="ghost"
                size="icon-xs"
                aria-label="Remove row"
                disabled={!canRemove}
                onClick={onRemove}
                className="vibe-dynamic-form-delete text-destructive/80 hover:text-destructive hover:bg-destructive/10"
            >
                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <path d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" />
                </svg>
            </Button>
        </div>
    );

    const dragTransformStyle = isDragged
        ? { transform: `translate3d(0, ${dragOffsetY}px, 0) scale(1.01)` }
        : undefined;

    if (variant === 'table') {
        return (
            <div
                ref={ref}
                data-df-row-id={rowId}
                draggable={draggable || undefined}
                onDragStart={onDragStart}
                onDragEnd={onDragEnd}
                onDragOver={onDragOver}
                onDragLeave={onDragLeave}
                onDrop={onDrop}
                style={dragTransformStyle}
                className={cn(
                    VARIANT_CLASSES.table,
                    'relative',
                    isDragged && 'transition-none z-20 shadow-lg opacity-95 ring-2 ring-primary/40 bg-card',
                    isDragOver && !dropIndicator && 'ring-2 ring-primary/40 bg-primary/5',
                    dropIndicator === 'before' && 'before:content-[""] before:absolute before:inset-x-2 before:-top-0.5 before:h-0.5 before:rounded-full before:bg-primary before:pointer-events-none',
                    dropIndicator === 'after' && 'after:content-[""] after:absolute after:inset-x-2 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-primary after:pointer-events-none',
                )}
            >
                <div className="flex items-center gap-2 shrink-0 sm:self-center">
                    {gripElement}
                    <span className="vibe-dynamic-form-badge inline-flex items-center justify-center text-xs font-mono font-bold px-2 py-1 rounded bg-muted text-muted-foreground shrink-0">
                        #{index + 1}
                    </span>
                </div>
                {!collapsed ? <div className="flex-1 min-w-0">{children}</div> : <div className="flex-1 text-xs text-muted-foreground italic">Collapsed</div>}
                {actionButtons}
            </div>
        );
    }

    const isCard = variant === 'card';
    return (
        <div
            ref={ref}
            data-df-row-id={rowId}
            draggable={draggable || undefined}
            onDragStart={onDragStart}
            onDragEnd={onDragEnd}
            onDragOver={onDragOver}
            onDragLeave={onDragLeave}
            onDrop={onDrop}
            style={dragTransformStyle}
            className={cn(
                VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.card,
                'relative',
                isDragged && 'transition-none z-20 shadow-lg opacity-95 ring-2 ring-primary/40',
                isDragOver && !dropIndicator && 'ring-2 ring-primary/40 border-primary',
                dropIndicator === 'before' && 'before:content-[""] before:absolute before:inset-x-1 before:-top-2 before:h-0.5 before:rounded-full before:bg-primary before:pointer-events-none',
                dropIndicator === 'after' && 'after:content-[""] after:absolute after:inset-x-1 after:-bottom-2 after:h-0.5 after:rounded-full after:bg-primary after:pointer-events-none',
            )}
        >
            <div
                onPointerDown={allowReorder ? onDragHandlePointerDown : undefined}
                className={cn(
                    'flex items-center justify-between gap-2 select-none group/header',
                    allowReorder && 'cursor-grab active:cursor-grabbing',
                    isCard
                        ? cn('px-4 py-2.5 bg-muted/40 border-b border-border/60 rounded-t-[inherit]', collapsed && 'rounded-[inherit] border-b-0')
                        : 'pb-2 mb-3 border-b border-border/50',
                )}
            >
                <div className="flex items-center gap-2 min-w-0">
                    {gripElement}
                    <span
                        className={cn(
                            'vibe-dynamic-form-badge text-xs font-semibold font-mono shrink-0',
                            isCard
                                ? 'inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-md bg-primary/10 text-primary'
                                : 'text-primary',
                        )}
                    >
                        #{index + 1}
                    </span>
                    {title ? (
                        <span className="vibe-dynamic-form-title text-xs font-semibold text-foreground truncate">
                            {title}
                        </span>
                    ) : null}
                </div>

                {actionButtons}
            </div>

            {!collapsed && (
                <div className={cn('vibe-dynamic-form-body', isCard && 'p-4 rounded-b-[inherit]')}>
                    {children}
                </div>
            )}
        </div>
    );
});

DynamicFormRow.displayName = 'DynamicFormRow';

interface AddRowButtonProps {
    variant: ButtonVariant;
    size: ButtonSize;
    disabled: boolean;
    label: string;
    onClick: () => void;
}

function AddRowButton({ variant, size, disabled, label, onClick }: AddRowButtonProps) {
    return (
        <Button type="button" variant={variant === 'secondary' ? 'secondary' : variant} size={size} disabled={disabled} onClick={onClick}>
            <svg className="size-3.5 mr-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>{label}</span>
        </Button>
    );
}

export const DynamicForm = React.forwardRef<HTMLDivElement, DynamicFormProps>(function DynamicForm(
    {
        id,
        name,
        label,
        description,
        error,
        errorName,
        required = false,
        items,
        defaultItems,
        defaultCount = 1,
        onItemsChange,
        fields = [
            { name: 'key', label: 'Key', placeholder: 'APP_ENV' },
            { name: 'value', label: 'Value', placeholder: 'production' },
        ],
        schema,
        createItem,
        renderItem,
        min = 0,
        max,
        allowReorder = true,
        allowDuplicate = true,
        collapsible = true,
        confirmDelete = false,
        confirmDeleteTitle = 'Delete row?',
        confirmDeleteMessage = 'Are you sure you want to remove this row?',
        confirmDeleteText = 'Delete',
        confirmCancelText = 'Cancel',
        dragHandle = 'visible',
        variant = 'card',
        addText = 'Add row',
        addButtonVariant = 'secondary',
        addButtonSize = 'sm',
        emptyTitle = 'No entries yet',
        emptyDescription = 'Add a new item to start building this collection.',
        itemsLabel = 'items',
        maxReachedText,
        itemTitlePrefix = 'Item #:index',
        getItemTitle,
        wrapperClassName,
        className,
    },
    forwardedRef,
) {
    const reactId = React.useId();
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const vibeAlert = useOptionalVibeAlert();
    const activeFields = schema ?? fields;
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const setRootRef = React.useCallback(
        (node: HTMLDivElement | null) => {
            rootRef.current = node;
            if (typeof forwardedRef === 'function') {
                forwardedRef(node);
            } else if (forwardedRef) {
                forwardedRef.current = node;
            }
        },
        [forwardedRef],
    );

    const buildBlankItem = React.useCallback(
        (idStr: string): DynamicFormItem => {
            if (createItem) return createItem();
            const item: DynamicFormItem = { id: idStr };
            for (const f of activeFields) {
                if (f.defaultValue !== undefined) {
                    item[f.name] = f.defaultValue;
                } else if (f.type === 'checkbox' || f.type === 'switch') {
                    item[f.name] = false;
                }
            }
            return item;
        },
        [createItem, activeFields],
    );

    const containerRef = React.useRef<HTMLDivElement | null>(null);
    const nextCounterRef = React.useRef(100);
    const [uncontrolled, setUncontrolled] = React.useState<DynamicFormItem[]>(() => {
        if (defaultItems) return defaultItems;
        const targetCount = Math.max(min, max !== undefined ? Math.min(max, defaultCount) : defaultCount);
        return Array.from({ length: targetCount }, (_, i) => buildBlankItem(`${reactId}-${i}`));
    });
    const [collapsedIds, setCollapsedIds] = React.useState<Record<string, boolean>>({});
    const [dragState, setDragState] = React.useState<{
        activeId: string;
        fromIdx: number;
        targetIdx: number;
        offsetY: number;
    } | null>(null);
    const [statusMessage, setStatusMessage] = React.useState('');
    const pendingFocusRef = React.useRef<{ itemId: string; direction: -1 | 1 } | null>(null);

    const current = items !== undefined ? items : uncontrolled;
    const currentRef = React.useRef(current);
    currentRef.current = current;

    React.useLayoutEffect(() => {
        const pending = pendingFocusRef.current;
        if (!pending || !rootRef.current) return;
        pendingFocusRef.current = null;
        const rowEl = rootRef.current.querySelector<HTMLElement>(`[data-df-row-id="${CSS.escape ? CSS.escape(pending.itemId) : pending.itemId}"]`);
        if (!rowEl) return;
        if (typeof rowEl.scrollIntoView === 'function') {
            rowEl.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        }
        const preferredSelector = pending.direction === -1 ? '.vibe-dynamic-form-move-up' : '.vibe-dynamic-form-move-down';
        const fallbackSelector = pending.direction === -1 ? '.vibe-dynamic-form-move-down' : '.vibe-dynamic-form-move-up';
        const preferred = rowEl.querySelector<HTMLButtonElement>(preferredSelector);
        const fallback = rowEl.querySelector<HTMLButtonElement>(fallbackSelector);
        const targetBtn = preferred && !preferred.disabled ? preferred : fallback;
        if (targetBtn) {
            try {
                targetBtn.focus({ preventScroll: true });
            } catch {
                targetBtn.focus();
            }
        }
    }, [current]);

    const commit = (next: DynamicFormItem[]) => {
        if (items === undefined) setUncontrolled(next);
        onItemsChange?.(next);
    };
    const commitRef = React.useRef(commit);
    commitRef.current = commit;

    const nextId = () => {
        let candidate = `${reactId}-${nextCounterRef.current++}`;
        while (currentRef.current.some((item) => item.id === candidate)) {
            candidate = `${reactId}-${nextCounterRef.current++}`;
        }
        return candidate;
    };

    const activeDragRef = React.useRef<{ cleanup: () => void } | null>(null);

    React.useEffect(() => {
        return () => {
            activeDragRef.current?.cleanup();
        };
    }, []);

    const handleAdd = () => {
        if (max !== undefined && current.length >= max) return;
        const fresh = buildBlankItem(nextId());
        const next = [...current, fresh];
        commit(next);
        setStatusMessage(`Added item ${next.length} of ${next.length}.`);
    };

    const handleDuplicate = (idx: number) => {
        if (max !== undefined && current.length >= max) return;
        const clone = { ...current[idx], id: nextId() };
        const next = [...current.slice(0, idx + 1), clone, ...current.slice(idx + 1)];
        commit(next);
        setStatusMessage(`Duplicated item ${idx + 1}.`);
    };

    const handleMove = (idx: number, dir: -1 | 1) => {
        const target = idx + dir;
        if (target < 0 || target >= current.length) return;
        const copy = current.slice();
        const [moved] = copy.splice(idx, 1);
        copy.splice(target, 0, moved);
        pendingFocusRef.current = { itemId: moved.id, direction: dir };
        commit(copy);
        setStatusMessage(`Moved row to position ${target + 1} of ${copy.length}.`);
    };

    const handleDropRow = (fromIdx: number, toIdx: number) => {
        const latest = currentRef.current;
        if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0 || fromIdx >= latest.length || toIdx >= latest.length) return;
        const copy = latest.slice();
        const [moved] = copy.splice(fromIdx, 1);
        copy.splice(toIdx, 0, moved);
        commitRef.current(copy);
        setStatusMessage(`Moved row to position ${toIdx + 1} of ${copy.length}.`);
    };

    const startPointerDrag = (e: React.PointerEvent<HTMLElement>, itemId: string, fromIdx: number) => {
        if (!allowReorder || currentRef.current.length < 2) return;
        if (e.button > 0) return;
        if (activeDragRef.current !== null) return;

        const targetEl = e.target as HTMLElement | null;
        if (
            targetEl
            && !targetEl.closest('.vibe-drag-handle')
            && targetEl.closest('button, a, input, select, textarea, label, [contenteditable], [role="button"]')
        ) {
            return;
        }

        const container = containerRef.current;
        if (!container) return;

        const rowEls = Array.from(container.querySelectorAll<HTMLElement>(':scope > [data-df-row-id]'));
        if (rowEls.length < 2) return;

        e.preventDefault();

        const pointerId = e.pointerId;
        const startX = e.clientX;
        const startY = e.clientY;
        const startScrollY = window.scrollY || 0;
        const captureEl = e.currentTarget;
        const snapshots = rowEls.map((el) => {
            const rect = el.getBoundingClientRect();
            const top = rect.top + startScrollY;
            return {
                id: el.dataset.dfRowId ?? '',
                midY: top + rect.height / 2,
            };
        });

        try {
            captureEl.setPointerCapture?.(pointerId);
        } catch {
            // Synthetic events in tests may not map to an active native pointer
        }

        let started = false;
        let targetIdx = fromIdx;

        const teardown = () => {
            window.removeEventListener('pointermove', onPointerMove);
            window.removeEventListener('pointerup', onPointerUp);
            window.removeEventListener('pointercancel', onPointerCancel);
            window.removeEventListener('keydown', onKeyDown);
            document.documentElement.classList.remove('vibe-df-dragging');
            try {
                if (captureEl.hasPointerCapture?.(pointerId)) {
                    captureEl.releasePointerCapture(pointerId);
                }
            } catch {
                // Ignore if pointer capture was already released
            }
            activeDragRef.current = null;
            setDragState(null);
        };

        const computeTargetIdx = (offsetY: number, fallbackClientY: number) => {
            const origin = snapshots[fromIdx];
            const draggedMidY = origin ? origin.midY + offsetY : fallbackClientY + (window.scrollY || 0);
            let slot = 0;
            for (let i = 0; i < snapshots.length; i++) {
                if (i !== fromIdx && snapshots[i].midY < draggedMidY) {
                    slot++;
                }
            }
            return slot;
        };

        const onPointerMove = (ev: PointerEvent) => {
            if (ev.pointerId !== pointerId) return;
            const dx = ev.clientX - startX;
            const dy = ev.clientY - startY;
            if (!started) {
                if (Math.hypot(dx, dy) < 4) return;
                started = true;
                document.documentElement.classList.add('vibe-df-dragging');
            }
            const offsetY = dy + ((window.scrollY || 0) - startScrollY);
            targetIdx = computeTargetIdx(offsetY, ev.clientY);
            setDragState({
                activeId: itemId,
                fromIdx,
                targetIdx,
                offsetY,
            });
        };

        const onPointerUp = (ev: PointerEvent) => {
            if (ev.pointerId !== pointerId) return;
            const shouldDrop = started && targetIdx !== fromIdx;
            const dropTo = targetIdx;
            teardown();
            if (shouldDrop) {
                handleDropRow(fromIdx, dropTo);
            }
        };

        const onPointerCancel = (ev: PointerEvent) => {
            if (ev.pointerId !== pointerId) return;
            teardown();
        };

        const onKeyDown = (ev: KeyboardEvent) => {
            if (ev.key !== 'Escape') return;
            ev.preventDefault();
            teardown();
        };

        activeDragRef.current = { cleanup: teardown };
        window.addEventListener('pointermove', onPointerMove);
        window.addEventListener('pointerup', onPointerUp);
        window.addEventListener('pointercancel', onPointerCancel);
        window.addEventListener('keydown', onKeyDown);
    };

    const handleRemove = async (idx: number) => {
        if (current.length <= min) return;
        if (confirmDelete) {
            let confirmed = true;
            if (vibeAlert) {
                confirmed = await vibeAlert.confirm({
                    title: confirmDeleteTitle,
                    message: confirmDeleteMessage,
                    confirmText: confirmDeleteText,
                    cancelText: confirmCancelText,
                    destructive: true,
                });
            } else if (typeof window !== 'undefined' && typeof window.confirm === 'function') {
                confirmed = window.confirm(`${confirmDeleteTitle}\n${confirmDeleteMessage}`);
            }
            if (!confirmed) return;
        }
        const next = current.filter((_, i) => i !== idx);
        commit(next);
        setStatusMessage(`Removed row ${idx + 1}. ${next.length} ${itemsLabel} remaining.`);
    };

    const renderFieldControl = (item: DynamicFormItem, idx: number, field: DynamicFormFieldSchema) => {
        const fieldName = name ? `${name}[${idx}][${field.name}]` : undefined;
        const val = item[field.name];
        const updateVal = (nextVal: string | number | boolean) => {
            const next = current.map((row, i) => (i === idx ? { ...row, [field.name]: nextVal } : row));
            commit(next);
        };

        if (field.type === 'select') {
            return (
                <Select
                    key={field.name}
                    name={fieldName}
                    size="sm"
                    label={variant === 'table' ? undefined : field.label}
                    placeholder={field.placeholder ?? field.label}
                    required={field.required}
                    options={field.options ?? []}
                    value={String(val ?? '')}
                    onValueChange={(nextVal) => updateVal(Array.isArray(nextVal) ? nextVal[0] ?? '' : nextVal)}
                />
            );
        }

        if (field.type === 'textarea') {
            return (
                <Textarea
                    key={field.name}
                    name={fieldName}
                    size="sm"
                    rows={field.rows ?? 2}
                    label={variant === 'table' ? undefined : field.label}
                    placeholder={field.placeholder ?? field.label}
                    required={field.required}
                    value={String(val ?? '')}
                    onChange={(e) => updateVal(e.currentTarget.value)}
                />
            );
        }

        if (field.type === 'checkbox') {
            return (
                <Checkbox
                    key={field.name}
                    name={fieldName}
                    size="sm"
                    label={field.label}
                    checked={Boolean(val)}
                    onCheckedChange={(checked) => updateVal(checked)}
                    wrapperClassName={variant === 'table' ? 'self-center' : 'pt-2'}
                />
            );
        }

        if (field.type === 'switch') {
            return (
                <Switch
                    key={field.name}
                    name={fieldName}
                    size="sm"
                    label={field.label}
                    checked={Boolean(val)}
                    onCheckedChange={(checked) => updateVal(checked)}
                    wrapperClassName={variant === 'table' ? 'self-center' : 'pt-2'}
                />
            );
        }

        if (field.type === 'date-time' || field.type === 'datetime' || field.type === 'time') {
            return (
                <DateTime
                    key={field.name}
                    name={fieldName}
                    size="sm"
                    type={field.mode ?? (field.type === 'datetime' ? 'datetime' : field.type === 'time' ? 'time' : 'single')}
                    label={variant === 'table' ? undefined : field.label}
                    placeholder={field.placeholder ?? field.label}
                    clearable={field.clearable}
                    required={field.required}
                    value={String(val ?? '')}
                    onValueChange={(nextVal) => updateVal(Array.isArray(nextVal) ? nextVal[0] ?? '' : nextVal)}
                />
            );
        }

        const resolvedInputType = field.type === 'input' || !field.type ? 'text' : field.type;
        return (
            <Input
                key={field.name}
                name={fieldName}
                size="sm"
                type={resolvedInputType}
                label={variant === 'table' ? undefined : field.label}
                placeholder={field.placeholder ?? (variant === 'table' ? field.label : undefined)}
                required={field.required}
                value={String(val ?? '')}
                onChange={(e) => updateVal(e.currentTarget.value)}
            />
        );
    };

    const canAddMore = max === undefined || current.length < max;

    return (
        <div ref={setRootRef} id={id} className={cn('vibe-dynamic-form w-full space-y-3.5', wrapperClassName, className)}>
            <p role="status" aria-live="polite" aria-atomic="true" className="sr-only">
                {statusMessage}
            </p>

            {label || description ? (
                <div className="flex items-start justify-between gap-4 pb-1">
                    <div className="space-y-0.5">
                        {label ? (
                            <div className="flex items-center gap-2">
                                <FieldLabel label={label} required={required} />
                                {max !== undefined ? (
                                    <span className="text-[10px] font-mono text-muted-foreground px-1.5 py-0.5 rounded bg-muted">
                                        max: {max}
                                    </span>
                                ) : null}
                            </div>
                        ) : null}
                        {description ? (
                            <p className="text-xs text-muted-foreground">{description}</p>
                        ) : null}
                    </div>

                    {current.length > 0 ? (
                        <span className="text-[11px] font-mono font-medium text-muted-foreground bg-muted/60 px-2 py-0.5 rounded-full shrink-0 select-none">
                            {current.length}
                            {max !== undefined ? <span className="text-muted-foreground/60">/{max}</span> : null} {itemsLabel}
                        </span>
                    ) : null}
                </div>
            ) : null}

            {current.length === 0 ? (
                <div className="vibe-dynamic-form-empty w-full flex flex-col items-center justify-center p-8 text-center border border-dashed border-border/80 bg-muted/20">
                    <div className="size-12 rounded-full bg-muted flex items-center justify-center text-muted-foreground mb-3 shadow-2xs">
                        <svg className="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.5} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="3" rx="3" />
                            <path d="M7 8h10M7 12h10M7 16h6" />
                        </svg>
                    </div>
                    <h4 className="text-sm font-semibold text-foreground mb-1">{emptyTitle}</h4>
                    <p className="text-xs text-muted-foreground max-w-sm mb-4">{emptyDescription}</p>
                    <AddRowButton
                        variant={addButtonVariant}
                        size={addButtonSize}
                        disabled={false}
                        label={addText}
                        onClick={handleAdd}
                    />
                </div>
            ) : (
                <div ref={containerRef} className={cn('vibe-dynamic-form-container w-full', variant === 'table' ? 'vibe-dynamic-form-table rounded-xl border border-border bg-card' : 'space-y-3')}>
                    {variant === 'table' && !renderItem ? (
                        <div className="hidden sm:flex items-center gap-3 px-4 py-2 bg-muted/40 border-b border-border text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                            <span className="w-12 shrink-0">#</span>
                            <div className="flex-1 grid gap-3" style={{ gridTemplateColumns: `repeat(${Math.max(1, activeFields.length)}, minmax(0, 1fr))` }}>
                                {activeFields.map((field) => (
                                    <span key={field.name} className="truncate">{field.label}</span>
                                ))}
                            </div>
                            <span className="w-20 text-right shrink-0">Actions</span>
                        </div>
                    ) : null}

                    {current.map((item, idx) => {
                        const isDraggedRow = dragState?.activeId === item.id;
                        const dropIndicator =
                            dragState && dragState.targetIdx !== dragState.fromIdx && dragState.targetIdx === idx
                                ? (dragState.targetIdx > dragState.fromIdx ? 'after' : 'before')
                                : null;
                        return (
                        <DynamicFormRow
                            key={item.id}
                            rowId={item.id}
                            index={idx}
                            total={current.length}
                            title={getItemTitle ? getItemTitle(item, idx) : itemTitlePrefix.replace(':index', String(idx + 1))}
                            variant={variant}
                            dragHandle={dragHandle}
                            collapsible={collapsible}
                            collapsed={Boolean(collapsedIds[item.id])}
                            onToggleCollapse={() =>
                                setCollapsedIds((prev) => ({ ...prev, [item.id]: !prev[item.id] }))
                            }
                            allowReorder={allowReorder}
                            allowDuplicate={allowDuplicate}
                            canRemove={current.length > min}
                            canAddMore={canAddMore}
                            isDragged={isDraggedRow}
                            dragOffsetY={isDraggedRow ? dragState.offsetY : 0}
                            dropIndicator={dropIndicator}
                            onDragHandlePointerDown={(e) => startPointerDrag(e, item.id, idx)}
                            onMoveUp={() => handleMove(idx, -1)}
                            onMoveDown={() => handleMove(idx, 1)}
                            onDuplicate={() => handleDuplicate(idx)}
                            onRemove={() => {
                                void handleRemove(idx);
                            }}
                        >
                            {renderItem ? (
                                renderItem(item, idx, (patch) => {
                                    const next = current.map((row, i) => (i === idx ? { ...row, ...patch } : row));
                                    commit(next);
                                })
                            ) : (
                                <div
                                    className={cn(
                                        'grid gap-4',
                                        variant === 'table'
                                            ? 'grid-cols-1 items-center'
                                            : 'grid-cols-1 md:grid-cols-2',
                                    )}
                                    style={
                                        variant === 'table'
                                            ? { gridTemplateColumns: `repeat(${Math.max(1, activeFields.length)}, minmax(0, 1fr))` }
                                            : undefined
                                    }
                                >
                                    {activeFields.map((field) => (
                                        <div key={field.name} className={cn(field.colSpan === 2 && 'md:col-span-2')}>
                                            {renderFieldControl(item, idx, field)}
                                        </div>
                                    ))}
                                </div>
                            )}
                        </DynamicFormRow>
                        );
                    })}
                </div>
            )}

            {current.length > 0 ? (
                <div className="pt-1 flex items-center justify-between gap-3">
                    <AddRowButton
                        variant={addButtonVariant}
                        size={addButtonSize}
                        disabled={!canAddMore}
                        label={addText}
                        onClick={handleAdd}
                    />
                    {max !== undefined && !canAddMore ? (
                        <p className="text-xs text-muted-foreground">
                            {maxReachedText ?? `Maximum of ${max} items reached.`}
                        </p>
                    ) : null}
                </div>
            ) : null}

            <FieldMessage id={reactId} error={resolvedError} />
        </div>
    );
});

DynamicForm.displayName = 'DynamicForm';
