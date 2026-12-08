import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import type { InputSize } from './Input';

export type EditableVariant = 'ghost' | 'outline' | 'underline' | 'flush';
export type EditableType = 'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'textarea' | 'select';
export type EditableTrigger = 'click' | 'dblclick' | 'button';

export interface EditableOption {
    value: string;
    label: string;
}

export interface EditableProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    onSave?: (value: string) => void | Promise<void>;
    type?: EditableType;
    options?: EditableOption[];
    placeholder?: string;
    emptyText?: string;
    variant?: EditableVariant;
    size?: InputSize;
    trigger?: EditableTrigger;
    actions?: boolean;
    saveOnBlur?: boolean;
    submitOnEnter?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}

const EDITABLE_SIZES: Record<InputSize, string> = {
    xs: 'text-xs min-h-7 px-2 py-1 rounded-md',
    sm: 'text-xs min-h-8 px-2.5 py-1 rounded-md',
    md: 'text-sm min-h-9 px-3 py-1.5 rounded-lg',
    lg: 'text-base min-h-10 px-3.5 py-2 rounded-lg',
    xl: 'text-lg min-h-11 px-4 py-2 rounded-xl',
};

const EDITABLE_VARIANTS: Record<EditableVariant, string> = {
    ghost: 'border border-transparent hover:bg-muted/60 hover:border-border/70',
    outline: 'border border-input bg-background hover:border-primary/50',
    underline: 'border-b border-dashed border-border rounded-none px-0 hover:border-primary',
    flush: 'border-0 rounded-none px-0 hover:text-primary',
};

export function Editable({
    id,
    name,
    label,
    description,
    error,
    value,
    defaultValue = '',
    onValueChange,
    onSave,
    type = 'text',
    options = [],
    placeholder = 'Enter value...',
    emptyText = 'Click to edit',
    variant = 'ghost',
    size = 'md',
    trigger = 'click',
    actions = false,
    saveOnBlur = true,
    submitOnEnter = true,
    disabled = false,
    readOnly = false,
    wrapperClassName,
    className,
}: EditableProps) {
    const reactId = React.useId();
    const fieldId = id ?? name ?? `vibe-editable-${reactId}`;
    const hasError = Boolean(error);
    const describedBy = buildDescribedBy(fieldId, { error, description });

    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const current = value !== undefined ? value : uncontrolled;
    const [editing, setEditing] = React.useState(false);
    const [draft, setDraft] = React.useState(current);
    const [saving, setSaving] = React.useState(false);

    React.useEffect(() => {
        if (!editing) setDraft(current);
    }, [current, editing]);

    const commit = async () => {
        if (draft === current) {
            setEditing(false);
            return;
        }
        setSaving(true);
        try {
            await onSave?.(draft);
            if (value === undefined) setUncontrolled(draft);
            onValueChange?.(draft);
            setEditing(false);
        } finally {
            setSaving(false);
        }
    };

    const cancel = () => {
        setDraft(current);
        setEditing(false);
    };

    const displayText =
        type === 'select'
            ? options.find((o) => o.value === current)?.label ?? current
            : current;

    const beginEdit = () => {
        if (!disabled && !readOnly) {
            setDraft(current);
            setEditing(true);
        }
    };

    return (
        <div className={cn('vibe-editable w-full space-y-1', wrapperClassName)}>
            <FieldLabel
                htmlFor={fieldId}
                label={label}
                description={description}
                descriptionId={description ? `${fieldId}-description` : undefined}
            />
            {name ? <input type="hidden" name={name} value={current} /> : null}

            {!editing ? (
                <div
                    role={trigger === 'button' ? undefined : 'button'}
                    tabIndex={trigger === 'button' || disabled || readOnly ? undefined : 0}
                    onClick={() => trigger === 'click' && beginEdit()}
                    onDoubleClick={() => trigger === 'dblclick' && beginEdit()}
                    onKeyDown={(e) => {
                        if ((e.key === 'Enter' || e.key === ' ') && trigger !== 'button') {
                            e.preventDefault();
                            beginEdit();
                        }
                    }}
                    className={cn(
                        'vibe-editable-trigger group flex items-center justify-between gap-2 transition-colors',
                        trigger !== 'button' && !disabled && !readOnly && 'cursor-pointer',
                        EDITABLE_SIZES[size] ?? EDITABLE_SIZES.md,
                        EDITABLE_VARIANTS[variant] ?? EDITABLE_VARIANTS.ghost,
                        hasError && 'border-destructive',
                        disabled && 'opacity-50 pointer-events-none',
                        className,
                    )}
                >
                    <span className={cn('truncate', !displayText && 'text-muted-foreground italic')}>
                        {displayText || emptyText}
                    </span>
                    {!disabled && !readOnly ? (
                        <button
                            type="button"
                            aria-label="Edit value"
                            onClick={(e) => {
                                e.stopPropagation();
                                beginEdit();
                            }}
                            className={cn(
                                'shrink-0 text-muted-foreground hover:text-foreground transition-opacity cursor-pointer',
                                trigger === 'button' ? 'opacity-100' : 'opacity-60 group-hover:opacity-100',
                            )}
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" strokeLinecap="round" strokeLinejoin="round" />
                            </svg>
                        </button>
                    ) : null}
                </div>
            ) : (
                <div className="flex flex-wrap items-center gap-2">
                    {type === 'textarea' ? (
                        <textarea
                            id={fieldId}
                            autoFocus
                            rows={3}
                            value={draft}
                            disabled={saving}
                            placeholder={placeholder}
                            aria-describedby={describedBy}
                            onChange={(e) => setDraft(e.currentTarget.value)}
                            onBlur={() => saveOnBlur && !actions && void commit()}
                            onKeyDown={(e) => e.key === 'Escape' && cancel()}
                            className={cn(
                                'flex-1 min-w-44 border border-primary bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20',
                                EDITABLE_SIZES[size] ?? EDITABLE_SIZES.md,
                            )}
                        />
                    ) : type === 'select' ? (
                        <select
                            id={fieldId}
                            autoFocus
                            value={draft}
                            disabled={saving}
                            onChange={(e) => {
                                const next = e.currentTarget.value;
                                setDraft(next);
                                if (!actions) {
                                    if (value === undefined) setUncontrolled(next);
                                    onValueChange?.(next);
                                    void onSave?.(next);
                                    setEditing(false);
                                }
                            }}
                            onBlur={() => saveOnBlur && !actions && setEditing(false)}
                            className={cn(
                                'flex-1 border border-primary bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20',
                                EDITABLE_SIZES[size] ?? EDITABLE_SIZES.md,
                            )}
                        >
                            {options.map((opt) => (
                                <option key={opt.value} value={opt.value}>
                                    {opt.label}
                                </option>
                            ))}
                        </select>
                    ) : (
                        <input
                            id={fieldId}
                            autoFocus
                            type={type}
                            value={draft}
                            disabled={saving}
                            placeholder={placeholder}
                            aria-describedby={describedBy}
                            onChange={(e) => setDraft(e.currentTarget.value)}
                            onBlur={() => saveOnBlur && !actions && void commit()}
                            onKeyDown={(e) => {
                                if (e.key === 'Escape') cancel();
                                if (e.key === 'Enter' && submitOnEnter) {
                                    e.preventDefault();
                                    void commit();
                                }
                            }}
                            className={cn(
                                'flex-1 min-w-40 border border-primary bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20',
                                EDITABLE_SIZES[size] ?? EDITABLE_SIZES.md,
                            )}
                        />
                    )}

                    {actions ? (
                        <div className="inline-flex items-center gap-1">
                            <button
                                type="button"
                                disabled={saving}
                                onClick={() => void commit()}
                                className="rounded-md bg-primary px-2.5 py-1.5 text-xs font-medium text-primary-foreground cursor-pointer disabled:opacity-50"
                            >
                                {saving ? '...' : 'Save'}
                            </button>
                            <button
                                type="button"
                                disabled={saving}
                                onClick={cancel}
                                className="rounded-md border border-border px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground cursor-pointer"
                            >
                                Cancel
                            </button>
                        </div>
                    ) : null}
                </div>
            )}

            <FieldMessage id={fieldId} error={error} />
        </div>
    );
}
