import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { FieldLabel, FieldMessage } from './Field';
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
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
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

export function DynamicForm({
    label,
    description,
    error,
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
    variant = 'card',
    addText = 'Add row',
    emptyTitle = 'No entries yet',
    emptyDescription = 'Add a new item to start building this collection.',
    className,
}: DynamicFormProps) {
    const reactId = React.useId();
    const nextCounterRef = React.useRef(100);
    const [uncontrolled, setUncontrolled] = React.useState<DynamicFormItem[]>(
        () => defaultItems ?? [{ id: `${reactId}-0` }],
    );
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
                        <div key={item.id} className={VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.card}>
                            <div className="flex items-center justify-between gap-2">
                                <span className="text-xs font-mono font-semibold text-muted-foreground">
                                    #{idx + 1}
                                </span>
                                <div className="flex items-center gap-1">
                                    {allowReorder ? (
                                        <>
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon-xs"
                                                aria-label="Move row up"
                                                disabled={idx === 0}
                                                onClick={() => handleMove(idx, -1)}
                                            >
                                                ↑
                                            </Button>
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="icon-xs"
                                                aria-label="Move row down"
                                                disabled={idx === current.length - 1}
                                                onClick={() => handleMove(idx, 1)}
                                            >
                                                ↓
                                            </Button>
                                        </>
                                    ) : null}
                                    {allowDuplicate ? (
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="icon-xs"
                                            aria-label="Duplicate row"
                                            disabled={max !== undefined && current.length >= max}
                                            onClick={() => handleDuplicate(idx)}
                                        >
                                            ⧉
                                        </Button>
                                    ) : null}
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-xs"
                                        aria-label="Remove row"
                                        disabled={current.length <= min}
                                        onClick={() => handleRemove(idx)}
                                        className="text-destructive hover:text-destructive"
                                    >
                                        ×
                                    </Button>
                                </div>
                            </div>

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
                        </div>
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

            <FieldMessage id={reactId} error={error} />
        </div>
    );
}
