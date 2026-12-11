import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { useFloatingPosition } from '../hooks/useFloatingPosition';
import type { VibeSelectOption, SelectProps } from './Select';
import type { InputSize, InputVariant } from './Input';

export interface SelectRemoteProps
    extends Omit<SelectProps, 'options' | 'searchable'> {
    api: string;
    method?: 'GET' | 'POST';
    searchParam?: string;
    minChars?: number;
    debounce?: number;
    headers?: Record<string, string>;
    params?: Record<string, string>;
    initialLabel?: string;
    dataKey?: string;
    valueKey?: string;
    labelKey?: string;
    mapOption?: (raw: Record<string, unknown>) => VibeSelectOption;
}

const SIZE_CLASSES: Record<InputSize, string> = {
    xs: 'h-7 text-xs rounded-md px-2.5',
    sm: 'h-8 text-xs rounded-md px-3',
    md: 'h-9 text-sm rounded-lg px-3.5',
    lg: 'h-10 text-sm rounded-lg px-4',
    xl: 'h-11 text-base rounded-xl px-5',
};

const VARIANT_CLASSES: Record<InputVariant, string> = {
    default: 'border border-input bg-background shadow-2xs',
    primary: 'border border-input bg-background shadow-2xs',
    outline: 'border border-input bg-background shadow-2xs',
    filled: 'border border-transparent bg-muted/60 hover:bg-muted/80',
    flush: 'border-b border-input bg-transparent rounded-none px-0',
    ghost: 'border-transparent bg-transparent hover:bg-muted/40',
};

export function SelectRemote({
    id,
    name,
    label,
    required = false,
    description,
    info,
    error,
    errorName,
    api,
    method = 'GET',
    searchParam = 'q',
    minChars = 0,
    debounce = 300,
    headers,
    params,
    initialLabel,
    dataKey = 'data',
    valueKey = 'value',
    labelKey = 'label',
    mapOption,
    value,
    defaultValue,
    onValueChange,
    placeholder = 'Select an option...',
    searchPlaceholder = 'Type to search...',
    emptyText = 'No remote results found.',
    multiple = false,
    clearable = false,
    placement = 'auto',
    defaultOpen = false,
    disabled = false,
    size = 'md',
    variant = 'default',
    max,
    wrapperClassName,
    className,
}: SelectRemoteProps) {
    const reactId = React.useId();
    const selectId = id ?? name ?? `vibe-select-remote-${reactId}`;
    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(selectId, { error: resolvedError, description, info });

    const [internalVal, setInternalVal] = React.useState<string | string[]>(() =>
        defaultValue !== undefined ? defaultValue : multiple ? [] : '',
    );
    const currentValue = value !== undefined ? value : internalVal;
    const selectedValues = React.useMemo(
        () => (Array.isArray(currentValue) ? currentValue : currentValue ? [currentValue] : []),
        [currentValue],
    );

    const [open, setOpen] = React.useState(defaultOpen);
    const [search, setSearch] = React.useState('');
    const [loading, setLoading] = React.useState(false);
    const [remoteOptions, setRemoteOptions] = React.useState<VibeSelectOption[]>([]);
    const [knownLabels, setKnownLabels] = React.useState<Record<string, string>>(() =>
        !Array.isArray(currentValue) && currentValue && initialLabel
            ? { [currentValue]: initialLabel }
            : {},
    );

    const rootRef = React.useRef<HTMLDivElement>(null);
    const triggerRef = React.useRef<HTMLButtonElement>(null);
    const floatingRef = React.useRef<HTMLDivElement>(null);
    const searchInputRef = React.useRef<HTMLInputElement>(null);

    const { flippedUp } = useFloatingPosition({
        open,
        anchorRef: triggerRef,
        floatingRef,
        align: 'start',
        placement,
        gap: 6,
        matchAnchorWidth: true,
    });

    React.useEffect(() => {
        if (!open) return;
        const onDown = (e: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(e.target as Node)) setOpen(false);
        };
        const onEsc = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setOpen(false);
        };
        document.addEventListener('mousedown', onDown);
        document.addEventListener('keydown', onEsc);
        requestAnimationFrame(() => searchInputRef.current?.focus());
        return () => {
            document.removeEventListener('mousedown', onDown);
            document.removeEventListener('keydown', onEsc);
        };
    }, [open]);

    React.useEffect(() => {
        if (!open || !api) return;
        if (search.trim().length < minChars) {
            setRemoteOptions([]);
            return;
        }

        const ac = new AbortController();
        const timer = window.setTimeout(async () => {
            setLoading(true);
            try {
                const url = new URL(api, window.location.origin);
                if (params) {
                    Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, v));
                }
                const init: RequestInit = {
                    method,
                    headers: { Accept: 'application/json', ...(headers ?? {}) },
                    signal: ac.signal,
                };
                if (method === 'GET') {
                    if (search.trim()) url.searchParams.set(searchParam, search.trim());
                } else {
                    init.headers = { 'Content-Type': 'application/json', ...init.headers };
                    init.body = JSON.stringify({ [searchParam]: search.trim(), ...(params ?? {}) });
                }
                const res = await fetch(url.toString(), init);
                const payload = (await res.json()) as Record<string, unknown> | Array<Record<string, unknown>>;
                const rawList = Array.isArray(payload)
                    ? payload
                    : Array.isArray(payload[dataKey])
                        ? (payload[dataKey] as Array<Record<string, unknown>>)
                        : [];

                const normalized: VibeSelectOption[] = rawList.map((row) =>
                    mapOption
                        ? mapOption(row)
                        : {
                              value: String(row[valueKey] ?? row.id ?? ''),
                              label: String(row[labelKey] ?? row.name ?? row.title ?? row.id ?? ''),
                              description: typeof row.description === 'string' ? row.description : undefined,
                          },
                );
                setRemoteOptions(normalized);
                setKnownLabels((prev) => {
                    const next = { ...prev };
                    normalized.forEach((opt) => {
                        next[opt.value] = opt.label;
                    });
                    return next;
                });
            } catch {
                if (!ac.signal.aborted) setRemoteOptions([]);
            } finally {
                if (!ac.signal.aborted) setLoading(false);
            }
        }, debounce);

        return () => {
            window.clearTimeout(timer);
            ac.abort();
        };
    }, [api, dataKey, debounce, headers, labelKey, mapOption, method, minChars, open, params, search, searchParam, valueKey]);

    const updateValue = (next: string | string[]) => {
        if (value === undefined) setInternalVal(next);
        onValueChange?.(next);
    };

    const toggleOption = (opt: VibeSelectOption) => {
        if (opt.disabled) return;
        setKnownLabels((prev) => ({ ...prev, [opt.value]: opt.label }));
        if (multiple) {
            const exists = selectedValues.includes(opt.value);
            if (exists) {
                updateValue(selectedValues.filter((v) => v !== opt.value));
            } else {
                if (max !== undefined && selectedValues.length >= max) return;
                updateValue([...selectedValues, opt.value]);
            }
        } else {
            updateValue(opt.value);
            setOpen(false);
        }
    };

    return (
        <div ref={rootRef} className={cn('vibe-select vibe-select-remote relative w-full', wrapperClassName)}>
            <FieldLabel
                htmlFor={`${selectId}-trigger`}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${selectId}-description` : undefined}
            />
            {name ? (
                multiple ? (
                    selectedValues.map((v) => <input key={v} type="hidden" name={`${name}[]`} value={v} />)
                ) : (
                    <input type="hidden" name={name} value={selectedValues[0] ?? ''} />
                )
            ) : null}

            <div className="relative">
                <button
                    ref={triggerRef}
                    id={`${selectId}-trigger`}
                    type="button"
                    role="combobox"
                    aria-expanded={open}
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    disabled={disabled}
                    onClick={() => setOpen((p) => !p)}
                    className={cn(
                        'vibe-select-trigger w-full flex items-center justify-between gap-2 text-left transition-colors cursor-pointer disabled:opacity-50 disabled:pointer-events-none',
                        SIZE_CLASSES[size] ?? SIZE_CLASSES.md,
                        VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.default,
                        hasError && '!border-destructive text-destructive',
                        className,
                    )}
                >
                    <span className={cn('truncate', selectedValues.length === 0 ? 'text-muted-foreground' : 'text-foreground font-medium')}>
                        {selectedValues.length === 0
                            ? placeholder
                            : multiple
                                ? `${selectedValues.length} selected`
                                : (knownLabels[selectedValues[0]] ?? selectedValues[0])}
                    </span>
                    <span className="flex items-center gap-1 shrink-0 text-muted-foreground">
                        {clearable && selectedValues.length > 0 && !disabled ? (
                            <span
                                role="button"
                                tabIndex={-1}
                                aria-label="Clear selection"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    updateValue(multiple ? [] : '');
                                }}
                                className="hover:text-destructive px-0.5 cursor-pointer"
                            >
                                ×
                            </span>
                        ) : null}
                        <svg className={cn('size-4 transition-transform', open && 'rotate-180 text-primary')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                            <path d="m19 9-7 6-7-6" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                    </span>
                </button>

                {open ? (
                    <div
                        ref={floatingRef}
                        role="listbox"
                        aria-multiselectable={multiple || undefined}
                        className={cn(
                            'vibe-select-dropdown absolute left-0 right-0 z-50 w-full border border-border bg-popover text-popover-foreground shadow-xl overflow-hidden',
                            flippedUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5',
                        )}
                    >
                        <div className="p-2 border-b border-border bg-muted/20">
                            <input
                                ref={searchInputRef}
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.currentTarget.value)}
                                placeholder={searchPlaceholder}
                                className="w-full h-8 px-2.5 text-xs rounded-md border border-input bg-background text-foreground focus:outline-none focus:border-primary"
                            />
                        </div>

                        <div className="max-h-52 overflow-y-auto p-1 space-y-0.5">
                            {loading ? (
                                <div className="py-5 text-center text-xs text-muted-foreground">Searching...</div>
                            ) : search.trim().length < minChars ? (
                                <div className="py-5 text-center text-xs text-muted-foreground">
                                    Type at least {minChars} characters...
                                </div>
                            ) : remoteOptions.length === 0 ? (
                                <div className="py-5 text-center text-xs text-muted-foreground">{emptyText}</div>
                            ) : (
                                remoteOptions.map((opt) => {
                                    const selected = selectedValues.includes(opt.value);
                                    return (
                                        <button
                                            key={opt.value}
                                            type="button"
                                            role="option"
                                            aria-selected={selected}
                                            disabled={opt.disabled}
                                            onClick={() => toggleOption(opt)}
                                            className={cn(
                                                'vibe-select-option w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg text-left text-sm hover:bg-muted/80 cursor-pointer',
                                                selected && 'bg-primary/10 text-primary font-medium',
                                            )}
                                        >
                                            <div className="min-w-0 flex-1">
                                                <div className="truncate">{opt.label}</div>
                                                {opt.description ? <div className="truncate text-xs text-muted-foreground">{opt.description}</div> : null}
                                            </div>
                                            {selected ? (
                                                <svg className="size-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                                    <path d="M4 12l5 5L20 7" />
                                                </svg>
                                            ) : null}
                                        </button>
                                    );
                                })
                            )}
                        </div>
                    </div>
                ) : null}
            </div>

            <FieldMessage id={selectId} error={resolvedError} info={info} />
        </div>
    );
}
