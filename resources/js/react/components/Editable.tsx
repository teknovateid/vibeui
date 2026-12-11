import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { DateTime } from './DateTime';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import type { InputSize } from './Input';
import { Select } from './Select';

export type EditableVariant = 'ghost' | 'outline' | 'underline' | 'flush';
export type EditableType = 'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'datetime' | 'time' | 'textarea' | 'select';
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
    errorName?: string;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    onSave?: (value: string) => void | Promise<void>;
    type?: EditableType;
    options?: EditableOption[];
    native?: boolean;
    searchable?: boolean;
    clearable?: boolean;
    block?: boolean;
    formatDisplay?: (value: string) => React.ReactNode;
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
    errorName,
    value,
    defaultValue = '',
    onValueChange,
    onSave,
    type = 'text',
    options = [],
    native = false,
    searchable = false,
    clearable = false,
    block = false,
    formatDisplay,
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
    const formError = useFieldError(errorName ?? name ?? '');
    const [internalError, setInternalError] = React.useState<string | null>(null);
    const resolvedError = error ?? internalError ?? formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(fieldId, { error: resolvedError, description });

    const [uncontrolled, setUncontrolled] = React.useState(defaultValue);
    const current = value !== undefined ? value : uncontrolled;
    const [editing, setEditing] = React.useState(false);
    const [draft, setDraft] = React.useState(current);
    const [saving, setSaving] = React.useState(false);
    const editorContainerRef = React.useRef<HTMLDivElement | null>(null);

    React.useEffect(() => {
        if (!editing) setDraft(current);
    }, [current, editing]);

    const commit = React.useCallback(async (nextValue?: string) => {
        const targetValue = nextValue !== undefined ? nextValue : draft;
        if (targetValue === current) {
            setInternalError(null);
            setEditing(false);
            return;
        }
        setInternalError(null);
        setSaving(true);
        try {
            await onSave?.(targetValue);
            if (value === undefined) setUncontrolled(targetValue);
            onValueChange?.(targetValue);
            setEditing(false);
        } catch (err) {
            setInternalError(err instanceof Error ? err.message : String(err || 'Validation failed.'));
        } finally {
            setSaving(false);
        }
    }, [current, draft, onSave, onValueChange, value]);

    const cancel = React.useCallback(() => {
        setDraft(current);
        setInternalError(null);
        setEditing(false);
    }, [current]);

    const isRichPicker = !native && (type === 'select' || type === 'date' || type === 'datetime' || type === 'time');

    React.useEffect(() => {
        if (!editing || !isRichPicker) return;
        const onPointerDownOutside = (event: MouseEvent) => {
            if (editorContainerRef.current && !editorContainerRef.current.contains(event.target as Node)) {
                if (saveOnBlur && !actions) {
                    void commit();
                } else {
                    cancel();
                }
            }
        };
        const onEscape = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                cancel();
            }
        };
        document.addEventListener('mousedown', onPointerDownOutside);
        document.addEventListener('keydown', onEscape);
        return () => {
            document.removeEventListener('mousedown', onPointerDownOutside);
            document.removeEventListener('keydown', onEscape);
        };
    }, [actions, cancel, commit, editing, isRichPicker, saveOnBlur]);

    const displayText =
        type === 'select'
            ? options.find((o) => o.value === current)?.label ?? current
            : current;

    const beginEdit = () => {
        if (!disabled && !readOnly) {
            setInternalError(null);
            setDraft(current);
            setEditing(true);
        }
    };

    const renderedIdle = formatDisplay ? formatDisplay(current) : (displayText || emptyText);

    const pencilSvg = (
        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
            <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" strokeLinecap="round" strokeLinejoin="round" />
        </svg>
    );

    return (
        <div className={cn('vibe-editable space-y-1', block ? 'w-full' : 'inline-block min-w-0 max-w-full', wrapperClassName)}>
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
                    <span className={cn('truncate', !displayText && !formatDisplay && 'text-muted-foreground italic')}>
                        {renderedIdle}
                    </span>
                    {!disabled && !readOnly ? (
                        trigger === 'button' ? (
                            <button
                                type="button"
                                aria-label="Edit value"
                                onClick={beginEdit}
                                className="shrink-0 text-muted-foreground hover:text-foreground transition-colors cursor-pointer"
                            >
                                {pencilSvg}
                            </button>
                        ) : (
                            <span
                                aria-hidden="true"
                                className="shrink-0 text-muted-foreground opacity-60 group-hover:opacity-100 transition-opacity"
                            >
                                {pencilSvg}
                            </span>
                        )
                    ) : null}
                </div>
            ) : (
                <div ref={editorContainerRef} className="vibe-editable-editor flex flex-wrap items-center gap-2">
                    {type === 'textarea' ? (
                        <textarea
                            id={fieldId}
                            autoFocus
                            rows={3}
                            value={draft}
                            disabled={saving}
                            placeholder={placeholder}
                            aria-describedby={describedBy}
                            onChange={(e) => {
                                setInternalError(null);
                                setDraft(e.currentTarget.value);
                            }}
                            onBlur={() => saveOnBlur && !actions && void commit()}
                            onKeyDown={(e) => {
                                if (e.key === 'Escape') {
                                    cancel();
                                } else if (e.key === 'Enter' && !e.shiftKey && submitOnEnter && !e.nativeEvent.isComposing) {
                                    e.preventDefault();
                                    void commit();
                                }
                            }}
                            className={cn(
                                'flex-1 min-w-44 border border-primary bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-primary/20',
                                EDITABLE_SIZES[size] ?? EDITABLE_SIZES.md,
                            )}
                        />
                    ) : type === 'select' && !native ? (
                        <div className="vibe-editable-control-wrap flex-1 min-w-36">
                            <Select
                                id={fieldId}
                                value={draft}
                                options={options}
                                searchable={searchable}
                                clearable={clearable}
                                defaultOpen
                                size={size}
                                disabled={saving}
                                error={resolvedError}
                                placeholder={placeholder}
                                onValueChange={(next) => {
                                    const nextStr = typeof next === 'string' ? next : (next[0] ?? '');
                                    setDraft(nextStr);
                                    setInternalError(null);
                                    if (!actions) {
                                        void commit(nextStr);
                                    }
                                }}
                            />
                        </div>
                    ) : type === 'select' ? (
                        <select
                            id={fieldId}
                            autoFocus
                            value={draft}
                            disabled={saving}
                            onChange={(e) => {
                                const next = e.currentTarget.value;
                                setDraft(next);
                                setInternalError(null);
                                if (!actions) {
                                    void commit(next);
                                }
                            }}
                            onBlur={() => saveOnBlur && !actions && cancel()}
                            onKeyDown={(e) => e.key === 'Escape' && cancel()}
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
                    ) : (type === 'date' || type === 'datetime' || type === 'time') && !native ? (
                        <div className="vibe-editable-control-wrap flex-1 min-w-40">
                            <DateTime
                                id={fieldId}
                                type={type === 'date' ? 'single' : type}
                                value={draft}
                                size={size}
                                clearable={clearable}
                                defaultOpen
                                disabled={saving}
                                error={resolvedError}
                                placeholder={placeholder}
                                onValueChange={(next) => {
                                    const nextStr = typeof next === 'string' ? next : (next[0] ?? '');
                                    setDraft(nextStr);
                                    setInternalError(null);
                                    if (!actions && type === 'date') {
                                        void commit(nextStr);
                                    }
                                }}
                            />
                        </div>
                    ) : (
                        <input
                            id={fieldId}
                            autoFocus
                            type={type === 'datetime' ? 'datetime-local' : type}
                            value={draft}
                            disabled={saving}
                            placeholder={placeholder}
                            aria-describedby={describedBy}
                            onChange={(e) => {
                                setInternalError(null);
                                setDraft(e.currentTarget.value);
                            }}
                            onBlur={() => saveOnBlur && !actions && void commit()}
                            onKeyDown={(e) => {
                                if (e.key === 'Escape') cancel();
                                if (e.key === 'Enter' && submitOnEnter && !e.nativeEvent.isComposing) {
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
                            <Button
                                type="button"
                                variant="primary"
                                size="xs"
                                aria-label="Save value"
                                disabled={saving}
                                loading={saving}
                                onClick={() => void commit()}
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M5 12l5 5L20 7" />
                                </svg>
                                <span className="sr-only sm:not-sr-only">Save</span>
                            </Button>
                            <Button
                                type="button"
                                variant="secondary"
                                size="xs"
                                aria-label="Cancel editing"
                                disabled={saving}
                                onClick={cancel}
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2.2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                                <span className="sr-only sm:not-sr-only">Cancel</span>
                            </Button>
                        </div>
                    ) : null}
                </div>
            )}

            <FieldMessage id={fieldId} error={resolvedError} />
        </div>
    );
}
