import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { FieldLabel, FieldMessage } from './Field';
import { useFieldError } from './Form';
import { Input } from './Input';

export type DynamicFormVariant = 'card' | 'bordered' | 'table' | 'ghost';

export interface DynamicFormFieldSchema {
    name: string;
    label: string;
    type?: 'text' | 'email' | 'number' | 'url';
    placeholder?: string;
}

export interface DynamicFormItem {
    id: string;
    [key: string]: string | number | boolean | undefined;
}

export interface DynamicFormProps {
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    items?: DynamicFormItem[];
    defaultItems?: DynamicFormItem[];
    onItemsChange?: (items: DynamicFormItem[]) => void;
    fields?: DynamicFormFieldSchema[];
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
    variant?: DynamicFormVariant;
    addText?: string;
    emptyTitle?: string;
    emptyDescription?: string;
    className?: string;
}

const VARIANT_CLASSES: Record<DynamicFormVariant, string> = {
    card: 'vibe-dynamic-form-card border border-border bg-card shadow-xs p-4 space-y-3',
    bordered: 'vibe-dynamic-form-card border border-border/90 bg-background/60 p-3.5 space-y-3',
    table: 'border-b border-border py-3 last:border-b-0 space-y-2',
    ghost: 'bg-muted/30 rounded-xl p-3 space-y-2',
};

export interface DynamicFormRowProps {
    index: number;
    total: number;
    title?: React.ReactNode;
    variant?: DynamicFormVariant;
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
            <div className="flex items-center justify-between gap-2">
                <div className="flex items-center gap-1.5">
                    {allowReorder && (
                        <span
                            className="text-muted-foreground/60 hover:text-muted-foreground cursor-grab active:cursor-grabbing select-none"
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
                    )}
                    {collapsible ? (
                        <button
                            type="button"
                            onClick={onToggleCollapse}
                            aria-expanded={!collapsed}
                            className="inline-flex items-center gap-1.5 text-xs font-mono font-semibold text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            <svg
                                className={cn('size-3.5 transition-transform', collapsed && '-rotate-90')}
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth={2}
                                aria-hidden="true"
                            >
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                            <span>{title ?? `#${index + 1}`}</span>
                        </button>
                    ) : (
                        <span className="text-xs font-mono font-semibold text-muted-foreground">
                            {title ?? `#${index + 1}`}
                        </span>
                    )}
                </div>

                <div className="flex items-center gap-1">
                    {allowReorder ? (
                        <>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-xs"
                                aria-label="Move row up"
                                disabled={index === 0}
                                onClick={onMoveUp}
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
                        className="text-destructive hover:text-destructive"
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </Button>
                </div>
            </div>

            {!collapsed && children}
        </div>
    );
}

export function DynamicForm({
    name,
    label,
    description,
    error,
    errorName,
    items,
    defaultItems,
    onItemsChange,
    fields = [
        { name: 'key', label: 'Key', placeholder: 'APP_ENV' },
        { name: 'value', label: 'Value', placeholder: 'production' },
    ],
    createItem,
    renderItem,
    min = 0,
    max,
    allowReorder = true,
    allowDuplicate = true,
    collapsible = false,
    variant = 'card',
    addText = 'Add row',
    emptyTitle = 'No entries yet',
    emptyDescription = 'Add a new item to start building this collection.',
    className,
}: DynamicFormProps) {
    const reactId = React.useId();
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;

    const nextCounterRef = React.useRef(100);
    const [uncontrolled, setUncontrolled] = React.useState<DynamicFormItem[]>(
        () => defaultItems ?? [{ id: `${reactId}-0` }],
    );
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
        const fresh = createItem ? createItem() : { id: nextId() };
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

    const handleRemove = (idx: number) => {
        if (current.length <= min) return;
        commit(current.filter((_, i) => i !== idx));
    };

    return (
        <div className={cn('vibe-dynamic-form w-full space-y-3', className)}>
            {label || description ? (
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <FieldLabel label={label} description={description} />
                    <Button
                        type="button"
                        variant="secondary"
                        size="sm"
                        disabled={max !== undefined && current.length >= max}
                        onClick={handleAdd}
                    >
                        + {addText}
                    </Button>
                </div>
            ) : null}

            {current.length === 0 ? (
                <div className="vibe-dynamic-form-empty border border-dashed border-border rounded-xl p-6 text-center space-y-2">
                    <p className="text-sm font-semibold text-foreground">{emptyTitle}</p>
                    <p className="text-xs text-muted-foreground">{emptyDescription}</p>
                    <Button type="button" variant="secondary" size="sm" onClick={handleAdd}>
                        + {addText}
                    </Button>
                </div>
            ) : (
                <div className={cn(variant === 'table' ? 'rounded-xl border border-border bg-card px-4 divide-y divide-border' : 'space-y-3')}>
                    {current.map((item, idx) => (
                        <DynamicFormRow
                            key={item.id}
                            index={idx}
                            total={current.length}
                            variant={variant}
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
                            onRemove={() => handleRemove(idx)}
                        >
                            {renderItem ? (
                                renderItem(item, idx, (patch) => {
                                    const next = current.map((row, i) => (i === idx ? { ...row, ...patch } : row));
                                    commit(next);
                                })
                            ) : (
                                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    {fields.map((field) => (
                                        <Input
                                            key={field.name}
                                            name={name ? `${name}[${idx}][${field.name}]` : undefined}
                                            size="sm"
                                            type={field.type ?? 'text'}
                                            label={field.label}
                                            placeholder={field.placeholder}
                                            value={String(item[field.name] ?? '')}
                                            onChange={(e) => {
                                                const nextVal = e.currentTarget.value;
                                                const next = current.map((row, i) =>
                                                    i === idx ? { ...row, [field.name]: nextVal } : row,
                                                );
                                                commit(next);
                                            }}
                                        />
                                    ))}
                                </div>
                            )}
                        </DynamicFormRow>
                    ))}
                </div>
            )}

            {!label && !description && current.length > 0 ? (
                <Button
                    type="button"
                    variant="secondary"
                    size="sm"
                    disabled={max !== undefined && current.length >= max}
                    onClick={handleAdd}
                >
                    + {addText}
                </Button>
            ) : null}

            <FieldMessage id={reactId} error={resolvedError} />
        </div>
    );
}
