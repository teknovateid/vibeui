import * as React from 'react';
import { cn } from '../lib/cn';
import { DateTime } from './DateTime';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import type { InputSize } from './Input';
import { Select } from './Select';
import { useOptionalVibeToast } from './Toast';

export type EditableVariant = 'ghost' | 'outline' | 'underline' | 'flush';
export type EditableType = 'text' | 'email' | 'url' | 'tel' | 'number' | 'date' | 'datetime' | 'time' | 'textarea' | 'select';
export type EditableTrigger = 'click' | 'dblclick' | 'button';
export type EditableActionLayout = 'auto' | 'inline' | 'below';

export interface EditableOption {
    value: string;
    label: string;
}

export interface EditableEditorContext {
    id: string;
    value: string;
    setValue: (value: string) => void;
    commit: (value?: string) => Promise<void>;
    cancel: () => void;
    saving: boolean;
    error: string | boolean | null | undefined;
    describedBy?: string;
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
    displayValue?: React.ReactNode;
    display?: React.ReactNode;
    prefix?: React.ReactNode;
    suffix?: React.ReactNode;
    onValueChange?: (value: string) => void;
    onSave?: (value: string) => void | Promise<void>;
    onEditStart?: () => void;
    onSaved?: (value: string) => void;
    onCancel?: () => void;
    onError?: (message: string, error: unknown) => void;
    type?: EditableType;
    options?: EditableOption[];
    native?: boolean;
    searchable?: boolean;
    clearable?: boolean;
    block?: boolean;
    formatDisplay?: (value: string) => React.ReactNode;
    renderEditor?: (context: EditableEditorContext) => React.ReactNode;
    placeholder?: string;
    emptyText?: string;
    variant?: EditableVariant;
    size?: InputSize;
    trigger?: EditableTrigger;
    icon?: React.ReactNode;
    showEditIcon?: boolean | 'hover';
    editLabel?: string;
    actions?: boolean;
    actionLayout?: EditableActionLayout;
    saveLabel?: string;
    cancelLabel?: string;
    saveOnBlur?: boolean | 'auto';
    saveOnChange?: boolean | 'auto';
    submitOnEnter?: boolean;
    autoResize?: boolean;
    rows?: number;
    savedToast?: boolean | string;
    required?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
    'aria-label'?: string;
}

const SIZE_PRESETS: Record<
    InputSize,
    {
        triggerHeightText: string;
        triggerPadRadius: string;
        iconBox: string;
        editBtn: string;
        actionBtn: string;
        actionIcon: string;
        control: string;
        select: string;
        textarea: string;
    }
> = {
    xs: {
        triggerHeightText: 'min-h-6 py-0.5 text-xs gap-1',
        triggerPadRadius: 'px-1.5 rounded-sm',
        iconBox: 'size-3 [&>svg]:size-3',
        editBtn: 'min-h-6 min-w-6 text-xs rounded-sm',
        actionBtn: 'size-6 rounded-sm',
        actionIcon: 'size-3',
        control: 'h-6 px-2 text-xs rounded-sm',
        select: 'h-6 pl-2 pr-6 text-xs rounded-sm',
        textarea: 'px-2 py-1 text-xs rounded-sm',
    },
    sm: {
        triggerHeightText: 'min-h-7 py-0.5 text-xs gap-1.5',
        triggerPadRadius: 'px-2 rounded-md',
        iconBox: 'size-3.5 [&>svg]:size-3.5',
        editBtn: 'min-h-7 min-w-7 text-xs rounded-md',
        actionBtn: 'size-7 rounded-md',
        actionIcon: 'size-3.5',
        control: 'h-7 px-2 text-xs rounded-md',
        select: 'h-7 pl-2 pr-7 text-xs rounded-md',
        textarea: 'px-2.5 py-1.5 text-xs rounded-md',
    },
    md: {
        triggerHeightText: 'min-h-8 py-1 text-sm gap-1.5',
        triggerPadRadius: 'px-2.5 rounded-md',
        iconBox: 'size-3.5 [&>svg]:size-3.5',
        editBtn: 'min-h-7 min-w-7 text-xs rounded-md',
        actionBtn: 'size-8 rounded-md',
        actionIcon: 'size-3.5',
        control: 'h-8 px-2.5 text-sm rounded-md',
        select: 'h-8 pl-2.5 pr-7 text-sm rounded-md',
        textarea: 'px-2.5 py-1.5 text-sm rounded-md',
    },
    lg: {
        triggerHeightText: 'min-h-9 py-1.5 text-sm gap-2',
        triggerPadRadius: 'px-3 rounded-lg',
        iconBox: 'size-4 [&>svg]:size-4',
        editBtn: 'min-h-8 min-w-8 text-sm rounded-lg',
        actionBtn: 'size-9 rounded-lg',
        actionIcon: 'size-4',
        control: 'h-9 px-3 text-sm rounded-lg',
        select: 'h-9 pl-3 pr-8 text-sm rounded-lg',
        textarea: 'px-3 py-2 text-sm rounded-lg',
    },
    xl: {
        triggerHeightText: 'min-h-10 py-2 text-base gap-2',
        triggerPadRadius: 'px-3.5 rounded-xl',
        iconBox: 'size-4 [&>svg]:size-4',
        editBtn: 'min-h-9 min-w-9 text-sm rounded-xl',
        actionBtn: 'size-10 rounded-xl',
        actionIcon: 'size-4',
        control: 'h-10 px-3.5 text-base rounded-xl',
        select: 'h-10 pl-3.5 pr-9 text-base rounded-xl',
        textarea: 'px-3.5 py-2.5 text-base rounded-xl',
    },
};

const EDITABLE_VARIANTS: Record<EditableVariant, string> = {
    ghost: 'border border-transparent hover:bg-muted/70 hover:text-foreground',
    outline: 'border border-border/80 bg-background hover:border-primary/50 hover:bg-muted/30 shadow-2xs',
    underline: 'border-b border-dashed border-muted-foreground/45 rounded-none px-0.5 hover:border-primary hover:bg-muted/40',
    flush: 'border border-transparent px-1.5 hover:bg-muted/60 rounded-md',
};

const CONTROL_BASE_CLASSES =
    'w-full min-w-0 border border-input bg-background text-foreground placeholder:text-muted-foreground shadow-2xs transition-colors focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:outline-none focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20';

const ERROR_CONTROL_CLASSES =
    'border-destructive focus:border-destructive focus:ring-destructive/20 focus-visible:border-destructive focus-visible:ring-destructive/20';

function syncTextareaHeight(el: HTMLTextAreaElement | null, enabled: boolean, supportsFieldSizing: boolean) {
    if (!el || !enabled || supportsFieldSizing) return;
    el.style.height = 'auto';
    el.style.height = `${Math.max(el.scrollHeight, 36)}px`;
}

export const Editable = React.forwardRef<HTMLDivElement, EditableProps>(function Editable(
    {
        id,
        name,
        label,
        description,
        error,
        errorName,
        value,
        defaultValue = '',
        displayValue,
        display,
        prefix,
        suffix,
        onValueChange,
        onSave,
        onEditStart,
        onSaved,
        onCancel,
        onError,
        type = 'text',
        options = [],
        native = false,
        searchable = false,
        clearable = false,
        block = false,
        formatDisplay,
        renderEditor,
        placeholder = 'Enter value...',
        emptyText = 'Click to edit',
        variant = 'ghost',
        size = 'md',
        trigger = 'click',
        icon,
        showEditIcon = true,
        editLabel = 'Edit',
        actions = false,
        actionLayout = 'auto',
        saveLabel = 'Save',
        cancelLabel = 'Cancel',
        saveOnBlur = 'auto',
        saveOnChange = 'auto',
        submitOnEnter = true,
        autoResize = true,
        rows = 3,
        savedToast = false,
        required = false,
        disabled = false,
        readOnly = false,
        wrapperClassName,
        className,
        'aria-label': ariaLabelProp,
    },
    forwardedRef,
) {
    const reactId = React.useId();
    const fieldId = id ?? name ?? `vibe-editable-${reactId}`;
    const toast = useOptionalVibeToast();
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
    const [statusMessage, setStatusMessage] = React.useState('');

    const hostRef = React.useRef<HTMLDivElement | null>(null);
    const setHostRef = React.useCallback(
        (node: HTMLDivElement | null) => {
            hostRef.current = node;
            if (typeof forwardedRef === 'function') {
                forwardedRef(node);
            } else if (forwardedRef) {
                forwardedRef.current = node;
            }
        },
        [forwardedRef],
    );
    const triggerRef = React.useRef<HTMLButtonElement | null>(null);
    const editorContainerRef = React.useRef<HTMLDivElement | null>(null);
    const textInputRef = React.useRef<HTMLInputElement | null>(null);
    const textareaRef = React.useRef<HTMLTextAreaElement | null>(null);
    const composingRef = React.useRef(false);
    const [supportsFieldSizing, setSupportsFieldSizing] = React.useState(false);

    React.useEffect(() => {
        if (typeof CSS !== 'undefined' && typeof CSS.supports === 'function') {
            setSupportsFieldSizing(CSS.supports('field-sizing', 'content'));
        }
    }, []);

    React.useEffect(() => {
        if (!editing) setDraft(current);
    }, [current, editing]);

    const resolvedSaveOnBlur = saveOnBlur === 'auto' ? !actions : Boolean(saveOnBlur);
    const resolvedSaveOnChange = saveOnChange === 'auto'
        ? (!actions && (type === 'select' || type === 'date' || type === 'datetime' || type === 'time'))
        : Boolean(saveOnChange);
    const resolvedActionLayout: 'inline' | 'below' = actionLayout === 'auto' ? (type === 'textarea' ? 'below' : 'inline') : actionLayout;

    // Elevate enclosing table cell or card while editing so overlays don't clip behind siblings
    React.useEffect(() => {
        if (!editing || !hostRef.current) return;
        const container = hostRef.current.closest('td, .vibe-table-cell, .vibe-card');
        if (!container) return;
        container.classList.add('relative', 'z-30');
        return () => {
            container.classList.remove('z-30');
        };
    }, [editing]);

    const restoreTriggerFocus = React.useCallback(() => {
        if (typeof requestAnimationFrame === 'undefined') return;
        requestAnimationFrame(() => {
            try {
                triggerRef.current?.focus({ preventScroll: true });
            } catch {
                triggerRef.current?.focus();
            }
        });
    }, []);

    const cancel = React.useCallback((restoreFocus = true) => {
        setDraft(current);
        setInternalError(null);
        setEditing(false);
        onCancel?.();
        if (restoreFocus) {
            restoreTriggerFocus();
        }
    }, [current, onCancel, restoreTriggerFocus]);

    const commit = React.useCallback(async (nextValue?: string, { fromBlur = false }: { fromBlur?: boolean } = {}) => {
        if (saving) return;
        const targetValue = nextValue !== undefined ? nextValue : draft;

        if (fromBlur && targetValue === current && !internalError) {
            cancel(false);
            return;
        }

        const activeCtrl = textInputRef.current ?? textareaRef.current;
        if (activeCtrl && typeof activeCtrl.checkValidity === 'function' && !activeCtrl.checkValidity()) {
            const msg = activeCtrl.validationMessage || 'Invalid value.';
            setInternalError(msg);
            onError?.(msg, null);
            activeCtrl.focus();
            return;
        }

        if (targetValue === current && !internalError) {
            cancel(!fromBlur);
            return;
        }

        setInternalError(null);
        setSaving(true);
        setStatusMessage('Saving...');
        try {
            await onSave?.(targetValue);
            if (value === undefined) setUncontrolled(targetValue);
            onValueChange?.(targetValue);
            setEditing(false);
            setStatusMessage('Saved');
            if (!fromBlur) {
                restoreTriggerFocus();
            }
            if (savedToast && toast) {
                const msg = typeof savedToast === 'string' && savedToast.trim() !== ''
                    ? savedToast
                    : 'Changes saved successfully.';
                toast.success(msg);
            }
            onSaved?.(targetValue);
        } catch (err) {
            const message = err instanceof Error ? err.message : String(err || 'Validation failed.');
            setInternalError(message);
            setStatusMessage('');
            onError?.(message, err);
            if (savedToast && toast) {
                toast.error(message);
            }
        } finally {
            setSaving(false);
        }
    }, [cancel, current, draft, internalError, onError, onSave, onSaved, onValueChange, restoreTriggerFocus, savedToast, saving, toast, value]);

    const isRichPicker = Boolean(renderEditor) || (!native && (type === 'select' || type === 'date' || type === 'datetime' || type === 'time'));

    React.useEffect(() => {
        if (!editing) return;
        if (type === 'textarea' && textareaRef.current) {
            try {
                textareaRef.current.focus({ preventScroll: true });
            } catch {
                textareaRef.current.focus();
            }
            syncTextareaHeight(textareaRef.current, autoResize, supportsFieldSizing);
        } else if (textInputRef.current) {
            try {
                textInputRef.current.focus({ preventScroll: true });
            } catch {
                textInputRef.current.focus();
            }
            if (['text', 'email', 'url', 'tel'].includes(type)) {
                try {
                    textInputRef.current.select();
                } catch {
                    // ignore unsupported selection inputs
                }
            }
        }
    }, [autoResize, editing, supportsFieldSizing, type]);

    React.useEffect(() => {
        if (!editing || !isRichPicker || !resolvedSaveOnBlur) return;
        const onPointerDownOutside = (event: MouseEvent) => {
            const target = event.target as HTMLElement | null;
            if (editorContainerRef.current && target && !editorContainerRef.current.contains(target)) {
                if (target.closest('.vibe-select-dropdown, .vibe-date-time-panel')) {
                    return;
                }
                void commit(undefined, { fromBlur: true });
            }
        };
        document.addEventListener('mousedown', onPointerDownOutside);
        return () => {
            document.removeEventListener('mousedown', onPointerDownOutside);
        };
    }, [commit, editing, isRichPicker, resolvedSaveOnBlur]);

    React.useEffect(() => {
        if (!editing || !isRichPicker) return;
        const onEscape = (event: KeyboardEvent) => {
            if (event.isComposing || event.keyCode === 229 || composingRef.current) return;
            if (event.key === 'Escape') {
                if (event.defaultPrevented) return;
                if (editorContainerRef.current?.querySelector('.vibe-select-dropdown, .vibe-date-time-panel')) {
                    return;
                }
                event.preventDefault();
                cancel(true);
            }
        };
        document.addEventListener('keydown', onEscape);
        return () => {
            document.removeEventListener('keydown', onEscape);
        };
    }, [cancel, editing, isRichPicker]);

    const sizePreset = SIZE_PRESETS[size] ?? SIZE_PRESETS.md;
    const isInteractive = !disabled && !readOnly;

    const selectLabel =
        type === 'select'
            ? options.find((o) => o.value === current)?.label ?? current
            : current;

    const computedDisplay: React.ReactNode =
        display !== undefined && display !== null
            ? display
            : formatDisplay
              ? formatDisplay(current)
              : displayValue !== undefined && displayValue !== null
                ? displayValue
                : selectLabel;

    const isEmpty =
        display === undefined &&
        displayValue === undefined &&
        !formatDisplay &&
        String(selectLabel ?? '').trim() === '';

    const renderedIdle: React.ReactNode = isEmpty ? emptyText : computedDisplay;

    const beginEdit = () => {
        if (!isInteractive) return;
        setInternalError(null);
        setDraft(current);
        setEditing(true);
        onEditStart?.();
    };

    const showIconMode =
        showEditIcon === false ? 'none' : showEditIcon === 'hover' ? 'hover' : 'always';
    const hasCustomIcon = icon !== undefined && icon !== null && icon !== false && showIconMode !== 'none';
    const iconVisibilityClasses =
        showIconMode === 'always'
            ? 'opacity-65 group-hover/editable:opacity-100'
            : 'opacity-0 group-hover/editable:opacity-75 group-focus-within/editable:opacity-100';

    const triggerSizeClasses = `${sizePreset.triggerHeightText}${variant === 'flush' ? '' : ` ${sizePreset.triggerPadRadius}`}`;
    const controlMinWidthClass = block ? 'min-w-0' : 'min-w-36 sm:min-w-44';
    const textFlowClass =
        type === 'textarea'
            ? 'whitespace-pre-line break-words'
            : block
              ? 'truncate'
              : 'whitespace-nowrap';

    const labelText = typeof label === 'string' && label ? `${label}: ` : '';
    const previewText = typeof renderedIdle === 'string' ? renderedIdle : String(selectLabel || emptyText);
    const resolvedAriaLabel = ariaLabelProp ?? `${editLabel} ${labelText}${previewText}`.trim();

    return (
        <div
            ref={setHostRef}
            {...{
                'vibe:editable': '',
                ...(size !== 'md' ? { 'vibe:editable:size': size } : {}),
            }}
            className={cn(
                'vibe-editable',
                `vibe-editable-${size}`,
                'relative group/editable max-w-full',
                block ? 'flex flex-col w-full' : 'inline-flex flex-col align-middle',
                editing && 'is-editing',
                saving && 'is-loading',
                disabled && 'opacity-55 pointer-events-none',
                wrapperClassName,
            )}
        >
            <span className="sr-only" role="status" aria-live="polite" aria-atomic="true">
                {statusMessage}
            </span>
            <FieldLabel
                htmlFor={fieldId}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${fieldId}-description` : undefined}
            />
            {name ? <input type="hidden" name={name} value={current} className="vibe-editable-input-hidden" /> : null}

            {!editing ? (
                !isInteractive ? (
                    <span
                        className={cn(
                            'vibe-editable-static inline-flex items-center max-w-full text-foreground',
                            triggerSizeClasses,
                            block && 'w-full',
                            className,
                        )}
                    >
                        {prefix ? <span className="vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground">{prefix}</span> : null}
                        <span className={cn('vibe-editable-text min-w-0', textFlowClass, isEmpty && 'text-muted-foreground italic')}>
                            {renderedIdle}
                        </span>
                        {suffix ? <span className="vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground">{suffix}</span> : null}
                    </span>
                ) : trigger === 'button' ? (
                    <span className={cn('vibe-editable-display-wrap inline-flex items-center gap-1.5 max-w-full', block && 'w-full justify-between')}>
                        {prefix ? <span className="vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground">{prefix}</span> : null}
                        <span className={cn('vibe-editable-text min-w-0', textFlowClass, isEmpty ? 'text-muted-foreground italic' : 'text-foreground')}>
                            {renderedIdle}
                        </span>
                        {suffix ? <span className="vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground">{suffix}</span> : null}
                        <button
                            ref={triggerRef}
                            id={fieldId}
                            type="button"
                            onClick={beginEdit}
                            aria-label={resolvedAriaLabel}
                            aria-expanded={false}
                            aria-invalid={hasError ? 'true' : undefined}
                            aria-describedby={describedBy}
                            className={cn(
                                'vibe-editable-trigger inline-flex items-center justify-center gap-1 shrink-0 border text-muted-foreground hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer',
                                hasCustomIcon ? 'border-transparent' : 'border-border/80 bg-background px-2 font-medium shadow-2xs',
                                sizePreset.editBtn,
                                hasError && 'border-destructive',
                                className,
                            )}
                        >
                            {hasCustomIcon ? (
                                <span className={cn('vibe-editable-icon inline-flex items-center justify-center shrink-0 [&>svg]:shrink-0', sizePreset.iconBox)} aria-hidden="true">
                                    {icon}
                                </span>
                            ) : (
                                <span>{editLabel}</span>
                            )}
                        </button>
                    </span>
                ) : (
                    <button
                        ref={triggerRef}
                        id={fieldId}
                        type="button"
                        onClick={() => trigger === 'click' && beginEdit()}
                        onDoubleClick={() => trigger === 'dblclick' && beginEdit()}
                        aria-label={resolvedAriaLabel}
                        aria-expanded={false}
                        aria-invalid={hasError ? 'true' : undefined}
                        aria-describedby={describedBy}
                        className={cn(
                            'vibe-editable-trigger inline-flex items-center max-w-full text-left text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                            triggerSizeClasses,
                            EDITABLE_VARIANTS[variant] ?? EDITABLE_VARIANTS.ghost,
                            block && 'w-full justify-between',
                            hasError && 'border-destructive',
                            className,
                        )}
                    >
                        {prefix ? <span className="vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground">{prefix}</span> : null}
                        <span className={cn('vibe-editable-text min-w-0', textFlowClass, isEmpty && 'text-muted-foreground italic')}>
                            {renderedIdle}
                        </span>
                        {suffix ? <span className="vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground">{suffix}</span> : null}
                        {hasCustomIcon ? (
                            <span
                                className={cn(
                                    'vibe-editable-icon inline-flex items-center justify-center shrink-0 text-muted-foreground transition-opacity [&>svg]:shrink-0',
                                    iconVisibilityClasses,
                                    sizePreset.iconBox,
                                )}
                                aria-hidden="true"
                            >
                                {icon}
                            </span>
                        ) : null}
                    </button>
                )
            ) : (
                <div
                    ref={editorContainerRef}
                    role="group"
                    onCompositionStart={() => {
                        composingRef.current = true;
                    }}
                    onCompositionEnd={() => {
                        composingRef.current = false;
                    }}
                    className={cn(
                        'vibe-editable-editor flex w-full min-w-0',
                        resolvedActionLayout === 'below' ? 'flex-col items-stretch gap-1.5' : 'items-center gap-1',
                    )}
                >
                    <div className={cn('vibe-editable-control-wrap flex-1 min-w-0', controlMinWidthClass)}>
                        {renderEditor ? (
                            renderEditor({
                                id: fieldId,
                                value: draft,
                                setValue: (nextVal) => {
                                    setInternalError(null);
                                    setDraft(nextVal);
                                },
                                commit: (nextVal) => commit(nextVal),
                                cancel: () => cancel(true),
                                saving,
                                error: resolvedError,
                                describedBy,
                            })
                        ) : type === 'textarea' ? (
                            <textarea
                                ref={textareaRef}
                                id={fieldId}
                                rows={rows}
                                required={required}
                                value={draft}
                                disabled={saving}
                                placeholder={placeholder}
                                aria-invalid={hasError ? 'true' : 'false'}
                                aria-describedby={describedBy}
                                onChange={(e) => {
                                    setInternalError(null);
                                    setDraft(e.currentTarget.value);
                                    syncTextareaHeight(e.currentTarget, autoResize, supportsFieldSizing);
                                }}
                                onBlur={() => resolvedSaveOnBlur && void commit(undefined, { fromBlur: true })}
                                onKeyDown={(e) => {
                                    if (e.nativeEvent.isComposing || e.keyCode === 229 || composingRef.current) return;
                                    if (e.key === 'Escape') {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        cancel(true);
                                    } else if (e.key === 'Enter') {
                                        if (e.shiftKey && !e.ctrlKey && !e.metaKey) return;
                                        const shouldCommit = submitOnEnter || e.ctrlKey || e.metaKey;
                                        if (!shouldCommit) return;
                                        e.preventDefault();
                                        e.stopPropagation();
                                        void commit();
                                    }
                                }}
                                className={cn(
                                    CONTROL_BASE_CLASSES,
                                    sizePreset.textarea,
                                    autoResize && supportsFieldSizing && 'field-sizing-content',
                                    hasError && ERROR_CONTROL_CLASSES,
                                    'resize-y min-h-[2.5rem]',
                                )}
                            />
                        ) : type === 'select' && !native ? (
                            <Select
                                id={fieldId}
                                value={draft}
                                options={options}
                                searchable={searchable}
                                clearable={clearable}
                                defaultOpen
                                size={size}
                                disabled={saving}
                                error={hasError ? true : undefined}
                                placeholder={placeholder}
                                onValueChange={(next) => {
                                    const nextStr = typeof next === 'string' ? next : (next[0] ?? '');
                                    setDraft(nextStr);
                                    setInternalError(null);
                                    if (resolvedSaveOnChange) {
                                        void commit(nextStr);
                                    }
                                }}
                            />
                        ) : type === 'select' ? (
                            <select
                                id={fieldId}
                                autoFocus
                                required={required}
                                value={draft}
                                disabled={saving}
                                aria-invalid={hasError ? 'true' : 'false'}
                                aria-describedby={describedBy}
                                onChange={(e) => {
                                    const next = e.currentTarget.value;
                                    setDraft(next);
                                    setInternalError(null);
                                    if (resolvedSaveOnChange) {
                                        void commit(next);
                                    }
                                }}
                                onBlur={() => resolvedSaveOnBlur && void commit(undefined, { fromBlur: true })}
                                onKeyDown={(e) => {
                                    if (e.nativeEvent.isComposing || e.keyCode === 229 || composingRef.current) return;
                                    if (e.key === 'Escape') {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        cancel(true);
                                    } else if (e.key === 'Enter' && submitOnEnter) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        void commit();
                                    }
                                }}
                                className={cn(CONTROL_BASE_CLASSES, sizePreset.select, hasError && ERROR_CONTROL_CLASSES, 'cursor-pointer')}
                            >
                                {options.map((opt) => (
                                    <option key={opt.value} value={opt.value}>
                                        {opt.label}
                                    </option>
                                ))}
                            </select>
                        ) : (type === 'date' || type === 'datetime' || type === 'time') && !native ? (
                            <DateTime
                                id={fieldId}
                                type={type === 'date' ? 'single' : type}
                                value={draft}
                                size={size}
                                clearable={clearable}
                                defaultOpen
                                disabled={saving}
                                error={hasError ? true : undefined}
                                placeholder={placeholder}
                                onValueChange={(next) => {
                                    const nextStr = typeof next === 'string' ? next : (next[0] ?? '');
                                    setDraft(nextStr);
                                    setInternalError(null);
                                    if (resolvedSaveOnChange && (type === 'date' || saveOnChange === true)) {
                                        void commit(nextStr);
                                    }
                                }}
                            />
                        ) : (
                            <input
                                ref={textInputRef}
                                id={fieldId}
                                required={required}
                                type={type === 'datetime' ? 'datetime-local' : type}
                                value={draft}
                                disabled={saving}
                                placeholder={placeholder}
                                aria-invalid={hasError ? 'true' : 'false'}
                                aria-describedby={describedBy}
                                onChange={(e) => {
                                    setInternalError(null);
                                    setDraft(e.currentTarget.value);
                                }}
                                onBlur={() => resolvedSaveOnBlur && void commit(undefined, { fromBlur: true })}
                                onKeyDown={(e) => {
                                    if (e.nativeEvent.isComposing || e.keyCode === 229 || composingRef.current) return;
                                    if (e.key === 'Escape') {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        cancel(true);
                                    } else if (e.key === 'Enter' && submitOnEnter) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        void commit();
                                    }
                                }}
                                className={cn(CONTROL_BASE_CLASSES, sizePreset.control, hasError && ERROR_CONTROL_CLASSES)}
                            />
                        )}
                    </div>

                    {actions ? (
                        <div
                            className={cn(
                                'vibe-editable-actions inline-flex items-center gap-1 shrink-0',
                                resolvedActionLayout === 'below' && 'justify-end',
                            )}
                        >
                            <button
                                type="button"
                                aria-label={saveLabel}
                                title={saveLabel}
                                aria-busy={saving}
                                disabled={saving}
                                onMouseDown={(e) => e.preventDefault()}
                                onClick={() => void commit()}
                                className={cn(
                                    'vibe-editable-save inline-flex items-center justify-center shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-50',
                                    sizePreset.actionBtn,
                                )}
                            >
                                {saving ? (
                                    <svg className={cn('animate-spin', sizePreset.actionIcon)} viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" strokeWidth="2.5" className="opacity-25" />
                                        <path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" />
                                    </svg>
                                ) : (
                                    <svg className={sizePreset.actionIcon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                )}
                            </button>
                            <button
                                type="button"
                                aria-label={cancelLabel}
                                title={cancelLabel}
                                disabled={saving}
                                onMouseDown={(e) => e.preventDefault()}
                                onClick={() => cancel(true)}
                                className={cn(
                                    'vibe-editable-cancel inline-flex items-center justify-center shrink-0 border border-border bg-background text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-50',
                                    sizePreset.actionBtn,
                                )}
                            >
                                <svg className={sizePreset.actionIcon} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    ) : null}
                </div>
            )}

            <FieldMessage id={fieldId} error={resolvedError} marginClassName="mt-1" className="vibe-editable-error" />
        </div>
    );
});

Editable.displayName = 'Editable';
