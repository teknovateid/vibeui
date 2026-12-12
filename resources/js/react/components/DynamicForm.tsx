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
    className?: string;
}

const VARIANT_CLASSES: Record<DynamicFormVariant, string> = {
    card: 'vibe-dynamic-form-card group/df-row rounded-xl border border-border bg-card shadow-2xs overflow-hidden',
    bordered: 'vibe-dynamic-form-card group/df-row rounded-xl border border-border/90 bg-background/60 p-3.5 space-y-3',
    table: 'group/df-row py-3 px-4 border-b border-border last:border-b-0 flex flex-col sm:flex-row sm:items-end gap-3',
    ghost: 'group/df-row bg-muted/30 rounded-xl p-3 space-y-2',
};

export interface DynamicFormRowProps {
    index: number;
    total: number;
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

export function DynamicFormRow({
    index,
    total,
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
}: DynamicFormRowProps) {
    const showGrip = allowReorder && dragHandle !== 'hidden';

    const gripElement = showGrip ? (
        <span
            className={cn(
                'vibe-drag-handle text-muted-foreground/60 hover:text-muted-foreground cursor-grab active:cursor-grabbing select-none transition-opacity',
                dragHandle === 'hover' && 'opacity-0 group-hover/df-row:opacity-100',
            )}
            aria-hidden="true"
        >
            <svg className="size-3.5" viewBox="0 0 24 24" fill="currentColor">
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

    if (variant === 'table') {
        return (
            <div
                draggable={draggable}
                onDragStart={onDragStart}
                onDragEnd={onDragEnd}
                onDragOver={onDragOver}
                onDragLeave={onDragLeave}
                onDrop={onDrop}
                className={cn(
                    VARIANT_CLASSES.table,
                    isDragged && 'opacity-45',
                    isDragOver && 'ring-2 ring-primary/40 bg-primary/5',
                )}
            >
                <div className="flex items-center gap-2 shrink-0 sm:self-center">
                    {gripElement}
                    {collapsible ? (
                        <button
                            type="button"
                            onClick={onToggleCollapse}
                            aria-expanded={!collapsed}
                            className="inline-flex items-center gap-1 text-xs font-mono font-semibold text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            <span>{title ?? `#${index + 1}`}</span>
                        </button>
                    ) : (
                        <span className="text-xs font-mono font-semibold text-muted-foreground w-6">
                            {title ?? `#${index + 1}`}
                        </span>
                    )}
                </div>
                {!collapsed ? <div className="flex-1 min-w-0">{children}</div> : <div className="flex-1 text-xs text-muted-foreground italic">Collapsed</div>}
                {actionButtons}
            </div>
        );
    }

    const isCard = variant === 'card';
    return (
        <div
            draggable={draggable}
            onDragStart={onDragStart}
            onDragEnd={onDragEnd}
            onDragOver={onDragOver}
            onDragLeave={onDragLeave}
            onDrop={onDrop}
            className={cn(
                VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.card,
                isDragged && 'opacity-45',
                isDragOver && 'ring-2 ring-primary/40 border-primary',
            )}
        >
            <div
                className={cn(
                    'flex items-center justify-between gap-2 select-none group/header',
                    isCard
                        ? 'px-4 py-2.5 bg-muted/40 border-b border-border/60 rounded-t-[inherit]'
                        : 'pb-2 mb-3 border-b border-border/50',
                )}
            >
                <div className="flex items-center gap-2">
                    {gripElement}
                    {collapsible ? (
                        <button
                            type="button"
                            onClick={onToggleCollapse}
                            aria-expanded={!collapsed}
                            className="inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg
                                className={cn('size-3.5 text-muted-foreground transition-transform', collapsed && '-rotate-90')}
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth={2}
                                aria-hidden="true"
                            >
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                            <span
                                className={cn(
                                    'vibe-dynamic-form-badge text-xs font-semibold font-mono',
                                    isCard
                                        ? 'inline-flex items-center px-2 py-0.5 rounded-md bg-primary/10 text-primary'
                                        : 'text-primary',
                                )}
                            >
                                {title ?? `#${index + 1}`}
                            </span>
                        </button>
                    ) : (
                        <span
                            className={cn(
                                'vibe-dynamic-form-badge text-xs font-semibold font-mono',
                                isCard
                                    ? 'inline-flex items-center px-2 py-0.5 rounded-md bg-primary/10 text-primary'
                                    : 'text-primary',
                            )}
                        >
                            {title ?? `#${index + 1}`}
                        </span>
                    )}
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
}

interface AddRowButtonProps {
    variant: ButtonVariant;
    size: ButtonSize;
    disabled: boolean;
    label: string;
    onClick: () => void;
}

function AddRowButton({ variant, size, disabled, label, onClick }: AddRowButtonProps) {
    if (variant === 'secondary') {
        return (
            <Button type="button" variant="secondary" size={size} disabled={disabled} onClick={onClick}>
                + {label}
            </Button>
        );
    }
    return (
        <Button type="button" variant={variant} size={size} disabled={disabled} onClick={onClick}>
            + {label}
        </Button>
    );
}

export function DynamicForm({
    id,
    name,
    label,
    description,
    error,
    errorName,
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
    collapsible = false,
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
    className,
}: DynamicFormProps) {
    const reactId = React.useId();
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const vibeAlert = useOptionalVibeAlert();
    const activeFields = schema ?? fields;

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

    const nextCounterRef = React.useRef(100);
    const [uncontrolled, setUncontrolled] = React.useState<DynamicFormItem[]>(() => {
        if (defaultItems) return defaultItems;
        const targetCount = Math.max(min, max !== undefined ? Math.min(max, defaultCount) : defaultCount);
        return Array.from({ length: targetCount }, (_, i) => buildBlankItem(`${reactId}-${i}`));
    });
    const [collapsedIds, setCollapsedIds] = React.useState<Record<string, boolean>>({});
    const [dragIdx, setDragIdx] = React.useState<number | null>(null);
    const [overIdx, setOverIdx] = React.useState<number | null>(null);

    const current = items !== undefined ? items : uncontrolled;

    const commit = (next: DynamicFormItem[]) => {
        if (items === undefined) setUncontrolled(next);
        onItemsChange?.(next);
    };

    const nextId = () => `${reactId}-${nextCounterRef.current++}`;

    const handleAdd = () => {
        if (max !== undefined && current.length >= max) return;
        const fresh = buildBlankItem(nextId());
        commit([...current, fresh]);
    };

    const handleDuplicate = (idx: number) => {
        if (max !== undefined && current.length >= max) return;
        const clone = { ...current[idx], id: nextId() };
        const next = [...current.slice(0, idx + 1), clone, ...current.slice(idx + 1)];
        commit(next);
    };

    const handleMove = (idx: number, dir: -1 | 1) => {
        const target = idx + dir;
        if (target < 0 || target >= current.length) return;
        const copy = current.slice();
        const [moved] = copy.splice(idx, 1);
        copy.splice(target, 0, moved);
        commit(copy);
    };

    const handleDropRow = (fromIdx: number, toIdx: number) => {
        if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0) return;
        const copy = current.slice();
        const [moved] = copy.splice(fromIdx, 1);
        copy.splice(toIdx, 0, moved);
        commit(copy);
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
        commit(current.filter((_, i) => i !== idx));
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

        if (field.type === 'date-time' || field.type === 'datetime') {
            return (
                <DateTime
                    key={field.name}
                    name={fieldName}
                    size="sm"
                    type={field.type === 'datetime' ? 'datetime' : 'single'}
                    label={variant === 'table' ? undefined : field.label}
                    placeholder={field.placeholder ?? field.label}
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

    return (
        <div id={id} className={cn('vibe-dynamic-form w-full space-y-3', className)}>
            {label || description ? (
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <FieldLabel label={label} description={description} />
                    <AddRowButton
                        variant={addButtonVariant}
                        size={addButtonSize}
                        disabled={max !== undefined && current.length >= max}
                        label={addText}
                        onClick={handleAdd}
                    />
                </div>
            ) : null}

            {current.length === 0 ? (
                <div className="vibe-dynamic-form-empty border border-dashed border-border rounded-xl p-6 text-center space-y-2">
                    <p className="text-sm font-semibold text-foreground">{emptyTitle}</p>
                    <p className="text-xs text-muted-foreground">{emptyDescription}</p>
                    <AddRowButton
                        variant={addButtonVariant}
                        size={addButtonSize}
                        disabled={false}
                        label={addText}
                        onClick={handleAdd}
                    />
                </div>
            ) : (
                <div className={cn(variant === 'table' ? 'vibe-dynamic-form-table rounded-xl border border-border bg-card overflow-hidden' : 'space-y-3')}>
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

                    {current.map((item, idx) => (
                        <DynamicFormRow
                            key={item.id}
                            index={idx}
                            total={current.length}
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
                            canAddMore={max === undefined || current.length < max}
                            draggable={allowReorder}
                            isDragged={dragIdx === idx}
                            isDragOver={overIdx === idx}
                            onDragStart={(e) => {
                                e.dataTransfer.setData('text/plain', String(idx));
                                e.dataTransfer.effectAllowed = 'move';
                                setDragIdx(idx);
                            }}
                            onDragEnd={() => {
                                setDragIdx(null);
                                setOverIdx(null);
                            }}
                            onDragOver={(e) => {
                                if (!allowReorder || dragIdx === null || dragIdx === idx) return;
                                e.preventDefault();
                                setOverIdx(idx);
                            }}
                            onDragLeave={() => setOverIdx(null)}
                            onDrop={(e) => {
                                e.preventDefault();
                                const from = dragIdx ?? Number.parseInt(e.dataTransfer.getData('text/plain'), 10);
                                setDragIdx(null);
                                setOverIdx(null);
                                if (Number.isFinite(from)) handleDropRow(from, idx);
                            }}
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
                                        'grid gap-3',
                                        variant === 'table'
                                            ? 'grid-cols-1 items-center'
                                            : 'grid-cols-1 sm:grid-cols-2',
                                    )}
                                    style={
                                        variant === 'table'
                                            ? { gridTemplateColumns: `repeat(${Math.max(1, activeFields.length)}, minmax(0, 1fr))` }
                                            : undefined
                                    }
                                >
                                    {activeFields.map((field) => (
                                        <div key={field.name} className={cn(field.colSpan === 2 && 'sm:col-span-2')}>
                                            {renderFieldControl(item, idx, field)}
                                        </div>
                                    ))}
                                </div>
                            )}
                        </DynamicFormRow>
                    ))}
                </div>
            )}

            {!label && !description && current.length > 0 ? (
                <AddRowButton
                    variant={addButtonVariant}
                    size={addButtonSize}
                    disabled={max !== undefined && current.length >= max}
                    label={addText}
                    onClick={handleAdd}
                />
            ) : null}

            <FieldMessage id={reactId} error={resolvedError} />
        </div>
    );
}
