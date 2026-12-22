import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { useFloatingPosition } from '../hooks/useFloatingPosition';
import {
    SELECT_TRIGGER_SIZES,
    SelectAvatarOrIcon,
    SelectMultiCounter,
    SelectOptionItem,
    SelectSearchInput,
    SelectSelectedBadges,
    SelectTrailingControls,
    findInitialSelectActiveIndex,
    getSelectOpenClasses,
    getSelectVariantClasses,
    handleSelectKeyDown,
    handleSelectKeyUp,
    isSafeSelectUrl,
    normalizeSelectValueList,
    type SelectProps,
    type VibeSelectOption,
} from './Select';

export interface SelectRemoteBeforeRequestContext {
    url: string;
    method: string;
    headers: Record<string, string | null>;
    params: Record<string, string | number | boolean | null | undefined>;
    query: string;
    searchParam: string;
}

export interface SelectRemoteProps
    extends Omit<SelectProps, 'options' | 'children' | 'searchable'> {
    api: string;
    method?: 'GET' | 'POST' | 'PUT' | 'PATCH';
    searchParam?: string;
    minChars?: number;
    debounce?: number;
    headers?: Record<string, string | null>;
    params?: Record<string, string | number | boolean | null | undefined>;
    credentials?: RequestCredentials;
    beforeRequest?: (
        ctx: SelectRemoteBeforeRequestContext,
    ) =>
        | void
        | Partial<Pick<SelectRemoteBeforeRequestContext, 'url' | 'headers' | 'params'>> & { body?: unknown }
        | Promise<void | (Partial<Pick<SelectRemoteBeforeRequestContext, 'url' | 'headers' | 'params'>> & { body?: unknown })>;
    request?: RequestInit;
    initialLabel?: string | string[];
    initialAvatar?: string | string[];
    initialIcon?: React.ReactNode | string | Array<React.ReactNode | string>;
    initialOptions?: VibeSelectOption[];
    selectedLabel?: string | string[];
    selectedAvatar?: string | string[];
    selectedIcon?: React.ReactNode | string | Array<React.ReactNode | string>;
    avatar?: string;
    icon?: React.ReactNode;
    dataKey?: string;
    valueKey?: string;
    labelKey?: string;
    mapOption?: (raw: Record<string, unknown>) => VibeSelectOption;
}

function buildSeedOptionMap(
    selectedValues: string[],
    opts: {
        initialOptions?: VibeSelectOption[];
        lbls?: string | string[];
        avatars?: string | string[];
        icons?: React.ReactNode | string | Array<React.ReactNode | string>;
    },
): Record<string, VibeSelectOption> {
    const map: Record<string, VibeSelectOption> = {};
    (opts.initialOptions ?? []).forEach((item) => {
        map[String(item.value)] = { ...item, value: String(item.value) };
    });

    const lblArr = Array.isArray(opts.lbls) ? opts.lbls : opts.lbls ? [opts.lbls] : [];
    const avArr = Array.isArray(opts.avatars) ? opts.avatars : opts.avatars ? [opts.avatars] : [];
    const icArr = Array.isArray(opts.icons) ? opts.icons : opts.icons ? [opts.icons] : [];

    selectedValues.forEach((val, idx) => {
        const existing = map[val];
        map[val] = {
            value: val,
            label: existing?.label ?? lblArr[idx] ?? val,
            description: existing?.description,
            avatar: existing?.avatar ?? avArr[idx],
            icon: existing?.icon ?? icArr[idx],
        };
    });
    return map;
}

export const SelectRemote = React.forwardRef<HTMLElement, SelectRemoteProps>(function SelectRemote(
    {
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
        credentials,
        beforeRequest,
        request,
        initialLabel,
        initialAvatar,
        initialIcon,
        initialOptions,
        selectedLabel,
        selectedAvatar,
        selectedIcon,
        avatar,
        icon,
        dataKey = 'data',
        valueKey = 'value',
        labelKey = 'label',
        mapOption,
        value,
        defaultValue,
        onValueChange,
        placeholder = 'Select an option...',
        searchPlaceholder = 'Type to search...',
        emptyText = 'No matching options found.',
        multiple = false,
        clearable = false,
        placement = 'auto',
        keyboard = true,
        separator,
        badgeVariant = 'secondary',
        colorCycle,
        min,
        max,
        defaultOpen = false,
        disabled = false,
        readOnly = false,
        size = 'md',
        variant = 'primary',
        wrapperClassName,
        className,
        'aria-label': ariaLabel,
    },
    ref,
) {
    const reactId = React.useId();
    const selectId = id ?? name ?? `vibe-select-remote-${reactId}`;
    const labelId = `${selectId}-label`;
    const listboxId = `${selectId}-listbox`;

    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;
    const hasError = Boolean(resolvedError);
    const describedBy = buildDescribedBy(selectId, { error: resolvedError, description, info });

    const resolvedInitialValues = React.useMemo(() => {
        if (defaultValue !== undefined) {
            return normalizeSelectValueList(defaultValue, multiple, separator);
        }
        if (initialOptions && initialOptions.length > 0) {
            return multiple ? initialOptions.map((o) => String(o.value)) : [String(initialOptions[0].value)];
        }
        return [];
    }, [defaultValue, initialOptions, multiple, separator]);

    const [internalVal, setInternalVal] = React.useState<string | string[]>(() => {
        if (multiple) return resolvedInitialValues;
        return resolvedInitialValues[0] ?? '';
    });

    const isControlled = value !== undefined;
    const currentValue = isControlled ? value : internalVal;
    const selectedValues = React.useMemo(
        () => normalizeSelectValueList(currentValue, multiple, separator),
        [currentValue, multiple, separator],
    );

    const [open, setOpen] = React.useState(defaultOpen);
    const [search, setSearch] = React.useState('');
    const [loading, setLoading] = React.useState(false);
    const [hasNetworkError, setHasNetworkError] = React.useState(false);
    const [hasLoadedOnce, setHasLoadedOnce] = React.useState(false);
    const [fetchNonce, setFetchNonce] = React.useState(0);
    const [activeIndex, setActiveIndex] = React.useState(0);
    const [remoteOptions, setRemoteOptions] = React.useState<VibeSelectOption[]>([]);
    const [knownOptions, setKnownOptions] = React.useState<Record<string, VibeSelectOption>>(() =>
        buildSeedOptionMap(selectedValues, {
            initialOptions,
            lbls: initialLabel ?? selectedLabel,
            avatars: initialAvatar ?? avatar ?? selectedAvatar,
            icons: initialIcon ?? icon ?? selectedIcon,
        }),
    );

    const rootRef = React.useRef<HTMLDivElement>(null);
    const triggerRef = React.useRef<HTMLElement | null>(null);
    const setTriggerRefs = React.useCallback(
        (node: HTMLElement | null) => {
            triggerRef.current = node;
            if (typeof ref === 'function') ref(node);
            else if (ref) ref.current = node;
        },
        [ref],
    );
    const floatingRef = React.useRef<HTMLDivElement>(null);
    const searchInputRef = React.useRef<HTMLInputElement>(null);
    const optionRefs = React.useRef<Array<HTMLButtonElement | null>>([]);
    const suppressSpaceKeyUpRef = React.useRef(false);
    const hasLoadedOnceRef = React.useRef(false);
    const headersRef = React.useRef(headers);
    const paramsRef = React.useRef(params);
    const requestRef = React.useRef(request);
    const beforeRequestRef = React.useRef(beforeRequest);
    const mapOptionRef = React.useRef(mapOption);
    headersRef.current = headers;
    paramsRef.current = params;
    requestRef.current = request;
    beforeRequestRef.current = beforeRequest;
    mapOptionRef.current = mapOption;

    const paramsKey = React.useMemo(() => JSON.stringify(params ?? {}), [params]);
    const headersKey = React.useMemo(() => JSON.stringify(headers ?? {}), [headers]);

    React.useEffect(() => {
        const nextSeed = buildSeedOptionMap(selectedValues, {
            initialOptions,
            lbls: initialLabel ?? selectedLabel,
            avatars: initialAvatar ?? avatar ?? selectedAvatar,
            icons: initialIcon ?? icon ?? selectedIcon,
        });
        if (Object.keys(nextSeed).length === 0) return;
        setKnownOptions((prev) => ({ ...nextSeed, ...prev }));
    }, [avatar, icon, initialAvatar, initialIcon, initialLabel, initialOptions, selectedAvatar, selectedIcon, selectedLabel, selectedValues]);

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
            if (rootRef.current && !rootRef.current.contains(e.target as Node)) {
                setOpen(false);
                setSearch('');
            }
        };
        document.addEventListener('mousedown', onDown);
        requestAnimationFrame(() => searchInputRef.current?.focus());
        return () => document.removeEventListener('mousedown', onDown);
    }, [open]);

    React.useEffect(() => {
        if (!open || !api) return;
        const trimmed = search.trim();
        if (trimmed.length < minChars) {
            setRemoteOptions([]);
            setLoading(false);
            setHasNetworkError(false);
            return;
        }

        const ac = new AbortController();
        const delayMs = !hasLoadedOnceRef.current && trimmed === '' ? 0 : debounce;
        const timer = window.setTimeout(async () => {
            setLoading(true);
            setHasNetworkError(false);
            try {
                const upperMethod = method.toUpperCase();
                const reqOpts = requestRef.current;
                const mergedHeaders: Record<string, string | null> = {
                    Accept: 'application/json',
                    ...(headersRef.current ?? {}),
                };
                if (reqOpts?.headers && !(reqOpts.headers instanceof Headers) && !Array.isArray(reqOpts.headers)) {
                    Object.assign(mergedHeaders, reqOpts.headers);
                }
                const mergedParams: Record<string, string | number | boolean | null | undefined> = { ...(paramsRef.current ?? {}) };
                let targetUrl = api;
                let customBody: unknown;

                if (beforeRequestRef.current) {
                    const patch = await beforeRequestRef.current({
                        url: targetUrl,
                        method: upperMethod,
                        headers: mergedHeaders,
                        params: mergedParams,
                        query: trimmed,
                        searchParam,
                    });
                    if (patch?.url) targetUrl = patch.url;
                    if (patch?.headers) Object.assign(mergedHeaders, patch.headers);
                    if (patch?.params) Object.assign(mergedParams, patch.params);
                    if (patch?.body !== undefined) customBody = patch.body;
                }

                const origin = typeof window !== 'undefined' ? window.location.origin : 'http://localhost';
                const url = new URL(targetUrl, origin);
                Object.entries(mergedParams).forEach(([k, v]) => {
                    if (v !== null && v !== undefined) url.searchParams.set(k, String(v));
                });

                const finalHeaders: Record<string, string> = {};
                Object.entries(mergedHeaders).forEach(([k, v]) => {
                    if (v !== null && v !== undefined) finalHeaders[k] = String(v);
                });

                const isBodyMethod = upperMethod !== 'GET' && upperMethod !== 'HEAD';
                const init: RequestInit = {
                    ...(reqOpts ?? {}),
                    method: upperMethod,
                    headers: finalHeaders,
                    signal: ac.signal,
                };
                if (credentials) init.credentials = credentials;

                if (!isBodyMethod) {
                    url.searchParams.set(searchParam, trimmed);
                } else {
                    const reqBodyObj =
                        reqOpts?.body &&
                        typeof reqOpts.body === 'object' &&
                        !(reqOpts.body instanceof FormData) &&
                        !(reqOpts.body instanceof URLSearchParams) &&
                        !(reqOpts.body instanceof Blob)
                            ? (reqOpts.body as unknown as Record<string, unknown>)
                            : {};
                    init.headers = { 'Content-Type': 'application/json', ...finalHeaders };
                    init.body = JSON.stringify(customBody ?? { ...reqBodyObj, [searchParam]: trimmed });
                }

                const res = await fetch(url.toString(), init);
                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const payload = (await res.json()) as Record<string, unknown> | Array<Record<string, unknown>>;
                const rawList = Array.isArray(payload)
                    ? payload
                    : Array.isArray(payload[dataKey])
                        ? (payload[dataKey] as Array<Record<string, unknown>>)
                        : Array.isArray(payload.data)
                            ? (payload.data as Array<Record<string, unknown>>)
                            : Array.isArray(payload.items)
                                ? (payload.items as Array<Record<string, unknown>>)
                                : Array.isArray(payload.results)
                                    ? (payload.results as Array<Record<string, unknown>>)
                                    : [];

                const mapper = mapOptionRef.current;
                const normalized: VibeSelectOption[] = rawList.map((row) => {
                    if (mapper) return mapper(row);
                    const rawAv = typeof row.avatar === 'string' ? row.avatar : '';
                    const rawIc = typeof row.icon === 'string' ? row.icon : '';
                    const iconAsImg = rawIc && isSafeSelectUrl(rawIc) && !rawIc.trim().startsWith('<');
                    return {
                        value: String(row[valueKey] ?? row.id ?? ''),
                        label: String(row[labelKey] ?? row.name ?? row.title ?? row[valueKey] ?? row.id ?? ''),
                        description: typeof (row.description ?? row.desc) === 'string' ? String(row.description ?? row.desc) : undefined,
                        avatar: rawAv && isSafeSelectUrl(rawAv) ? rawAv : iconAsImg ? rawIc : undefined,
                        icon: rawIc && !iconAsImg ? rawIc : undefined,
                        disabled: Boolean(row.disabled),
                    };
                });

                hasLoadedOnceRef.current = true;
                setRemoteOptions(normalized);
                setHasLoadedOnce(true);
                setActiveIndex(0);
                setKnownOptions((prev) => {
                    const next = { ...prev };
                    normalized.forEach((opt) => {
                        next[opt.value] = opt;
                    });
                    return next;
                });
            } catch {
                if (!ac.signal.aborted) {
                    setHasNetworkError(true);
                    setRemoteOptions([]);
                }
            } finally {
                if (!ac.signal.aborted) setLoading(false);
            }
        }, delayMs);

        return () => {
            window.clearTimeout(timer);
            ac.abort();
        };
    }, [api, credentials, dataKey, debounce, fetchNonce, headersKey, labelKey, method, minChars, open, paramsKey, search, searchParam, valueKey]);

    const updateValue = React.useCallback(
        (next: string | string[]) => {
            if (!isControlled) setInternalVal(next);
            onValueChange?.(next);
        },
        [isControlled, onValueChange],
    );

    const toggleOption = React.useCallback(
        (opt: VibeSelectOption) => {
            if (disabled || readOnly || opt.disabled) return;
            setKnownOptions((prev) => ({ ...prev, [opt.value]: opt }));
            if (multiple) {
                const exists = selectedValues.includes(opt.value);
                if (exists) {
                    if (min !== undefined && selectedValues.length <= min) return;
                    updateValue(selectedValues.filter((v) => v !== opt.value));
                } else {
                    if (max !== undefined && selectedValues.length >= max) return;
                    updateValue([...selectedValues, opt.value]);
                }
            } else {
                updateValue(opt.value);
                setOpen(false);
                setSearch('');
                requestAnimationFrame(() => triggerRef.current?.focus());
            }
        },
        [disabled, readOnly, max, min, multiple, selectedValues, updateValue],
    );

    const handleClear = React.useCallback(() => {
        if (disabled || readOnly) return;
        if (multiple) {
            if (min !== undefined && min > 0) {
                if (selectedValues.length > min) {
                    updateValue(selectedValues.slice(0, min));
                }
                return;
            }
            updateValue([]);
            return;
        }
        updateValue('');
    }, [disabled, readOnly, min, multiple, selectedValues, updateValue]);

    const toggleOpen = () => {
        if (disabled || readOnly) return;
        if (open) {
            setOpen(false);
            setSearch('');
        } else {
            setActiveIndex(findInitialSelectActiveIndex(remoteOptions, selectedValues, multiple, max));
            setOpen(true);
        }
    };

    const handleKeyDown = (event: React.KeyboardEvent) =>
        handleSelectKeyDown(event, {
            disabled: disabled || readOnly,
            keyboard,
            open,
            searchable: true,
            multiple,
            max,
            options: remoteOptions,
            selectedValues,
            activeIndex,
            setOpen,
            setActiveIndex,
            clearSearch: () => setSearch(''),
            onSelectOption: toggleOption,
            triggerRef,
            searchInputRef,
            optionRefs,
            suppressSpaceKeyUpRef,
        });

    optionRefs.current.length = remoteOptions.length;
    const sc = SELECT_TRIGGER_SIZES[size] ?? SELECT_TRIGGER_SIZES.md;
    const selectedItems = React.useMemo(
        () => selectedValues.map((v) => knownOptions[v] ?? { value: v, label: v }),
        [selectedValues, knownOptions],
    );
    const hasRightClear = clearable && selectedValues.length > 0 && !disabled && !readOnly;
    const activeOptionId = open && remoteOptions[activeIndex] ? `${selectId}-opt-${activeIndex}` : undefined;

    const triggerClasses = cn(
        'vibe-select-trigger relative w-full flex items-center justify-between text-left transition-colors duration-150 focus:outline-none focus-visible:outline-none select-none cursor-pointer disabled:pointer-events-none disabled:opacity-50 disabled:bg-muted/40 disabled:cursor-not-allowed',
        multiple ? sc.multi : sc.single,
        sc.textClass,
        variant === 'flush'
            ? cn('rounded-none pl-0', sc.gap, hasRightClear ? sc.flushPrClear : sc.flushPr)
            : cn(sc.radius, sc.pl, sc.gap, hasRightClear ? sc.prClear : sc.pr),
        getSelectVariantClasses(variant, hasError),
        open && getSelectOpenClasses(variant, hasError),
        disabled && 'pointer-events-none opacity-50 bg-muted/40',
        !disabled && readOnly && 'bg-muted/20 cursor-default',
        className,
    );

    const triggerDisplay = (
        <div className={cn('flex items-center min-w-0 flex-1', multiple ? 'flex-wrap gap-1.5 py-0.5 sm:py-0' : 'gap-2 truncate')}>
            {selectedItems.length === 0 ? (
                <span className="truncate text-muted-foreground">{placeholder}</span>
            ) : multiple ? (
                <SelectSelectedBadges
                    items={selectedItems}
                    sc={sc}
                    badgeVariant={badgeVariant}
                    colorCycle={colorCycle}
                    disabled={disabled || readOnly}
                    min={min}
                    onRemove={(val) => updateValue(selectedValues.filter((v) => v !== val))}
                />
            ) : (
                <>
                    <SelectAvatarOrIcon
                        avatar={selectedItems[0]?.avatar}
                        icon={selectedItems[0]?.icon}
                        alt=""
                        mediaSize="trigger"
                    />
                    <span className="truncate text-foreground font-medium">{selectedItems[0]?.label}</span>
                </>
            )}
        </div>
    );

    const multiInputName = name ? (name.endsWith('[]') ? name : `${name}[]`) : undefined;

    return (
        <div
            ref={rootRef}
            className={cn('vibe-select vibe-select-remote', multiple ? 'vibe-select-multiple' : 'vibe-select-single', 'relative w-full', wrapperClassName)}
            {...{ 'vibe:select': '', ...(multiple ? { 'vibe:select:multiple': '' } : {}) }}
            onKeyDown={handleKeyDown}
            onKeyUp={(event) => handleSelectKeyUp(event, suppressSpaceKeyUpRef, searchInputRef)}
        >
            <FieldLabel
                labelId={label ? labelId : undefined}
                htmlFor={`${selectId}-trigger`}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${selectId}-description` : undefined}
            />
            {name ? (
                multiple ? (
                    separator ? (
                        <input type="hidden" name={name} value={selectedValues.join(separator)} />
                    ) : (
                        selectedValues.map((v) => <input key={v} type="hidden" name={multiInputName} value={v} />)
                    )
                ) : (
                    <input type="hidden" name={name} value={selectedValues[0] ?? ''} />
                )
            ) : null}

            <div className="relative">
                {multiple ? (
                    <div
                        ref={setTriggerRefs}
                        id={`${selectId}-trigger`}
                        role="combobox"
                        tabIndex={disabled ? -1 : 0}
                        aria-label={!label ? ariaLabel : undefined}
                        aria-labelledby={label ? labelId : undefined}
                        aria-expanded={open}
                        aria-controls={open ? listboxId : undefined}
                        aria-haspopup="listbox"
                        aria-activedescendant={activeOptionId}
                        aria-disabled={disabled || undefined}
                        aria-readonly={readOnly || undefined}
                        aria-required={required || undefined}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        onClick={toggleOpen}
                        className={triggerClasses}
                    >
                        {triggerDisplay}
                    </div>
                ) : (
                    <button
                        ref={setTriggerRefs}
                        id={`${selectId}-trigger`}
                        type="button"
                        role="combobox"
                        aria-label={!label ? ariaLabel : undefined}
                        aria-expanded={open}
                        aria-controls={open ? listboxId : undefined}
                        aria-haspopup="listbox"
                        aria-activedescendant={activeOptionId}
                        aria-readonly={readOnly || undefined}
                        aria-required={required || undefined}
                        aria-invalid={hasError ? 'true' : 'false'}
                        aria-describedby={describedBy}
                        disabled={disabled}
                        onClick={toggleOpen}
                        className={triggerClasses}
                    >
                        {triggerDisplay}
                    </button>
                )}

                <SelectTrailingControls
                    sc={sc}
                    clearable={clearable}
                    hasValue={selectedValues.length > 0}
                    disabled={disabled || readOnly}
                    open={open}
                    hasError={hasError}
                    onClear={handleClear}
                />

                {open ? (
                    <div
                        ref={floatingRef}
                        className={cn(
                            'vibe-select-dropdown absolute left-0 right-0 z-50 w-full p-0 border border-border bg-popover text-popover-foreground shadow-xl overflow-hidden focus:outline-none animate-vibe-fade-up',
                            flippedUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5',
                        )}
                    >
                        <SelectSearchInput
                            inputRef={searchInputRef}
                            value={search}
                            placeholder={searchPlaceholder}
                            loading={loading}
                            onChange={(next) => {
                                setSearch(next);
                                setActiveIndex(0);
                            }}
                            onClear={() => {
                                setSearch('');
                                setFetchNonce((n) => n + 1);
                            }}
                        />

                        {multiple ? (
                            <SelectMultiCounter
                                count={selectedValues.length}
                                min={min}
                                max={max}
                                onReset={handleClear}
                            />
                        ) : null}

                        <div
                            id={listboxId}
                            role="listbox"
                            aria-multiselectable={multiple || undefined}
                            className="max-h-52 overflow-y-auto p-1 space-y-0.5 scrollbar focus:outline-none"
                        >
                            {loading && remoteOptions.length === 0 ? (
                                <div role="status" aria-live="polite" className="py-8 px-4 text-center text-xs text-muted-foreground flex flex-col items-center justify-center gap-2">
                                    <svg className="size-5 animate-spin text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" aria-hidden="true">
                                        <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                                    </svg>
                                    <span>Loading options...</span>
                                </div>
                            ) : hasNetworkError ? (
                                <div role="alert" className="py-6 px-3 text-center text-xs text-destructive flex flex-col items-center gap-1.5">
                                    <svg className="size-5 text-destructive/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="7.5" x2="12" y2="12.75" />
                                        <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
                                    </svg>
                                    <span>Failed to load options.</span>
                                    <button
                                        type="button"
                                        onClick={() => setFetchNonce((n) => n + 1)}
                                        className="mt-1 px-2 py-1 rounded-xs text-[11px] underline text-foreground hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer"
                                    >
                                        Retry
                                    </button>
                                </div>
                            ) : search.trim().length < minChars && remoteOptions.length === 0 ? (
                                <div role="status" aria-live="polite" className="py-6 px-3 text-center text-xs text-muted-foreground">
                                    Type at least {minChars} {minChars === 1 ? 'character' : 'characters'}...
                                </div>
                            ) : remoteOptions.length === 0 && hasLoadedOnce ? (
                                <div role="status" aria-live="polite" className="py-6 px-3 text-center text-xs text-muted-foreground">
                                    <svg className="size-6 mx-auto mb-1.5 text-muted-foreground/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="11.5" cy="11.5" r="9.5" />
                                        <path d="m20 20-2-2" />
                                        <path d="M9 11.5h5" />
                                    </svg>
                                    <span>{emptyText}</span>
                                </div>
                            ) : (
                                remoteOptions.map((opt, idx) => {
                                    const isSelected = selectedValues.includes(opt.value);
                                    const isMaxLocked = multiple && max !== undefined && !isSelected && selectedValues.length >= max;
                                    return (
                                        <SelectOptionItem
                                            key={opt.value}
                                            id={`${selectId}-opt-${idx}`}
                                            option={opt}
                                            multiple={multiple}
                                            isSelected={isSelected}
                                            isFocused={idx === activeIndex}
                                            isDisabled={Boolean(opt.disabled) || isMaxLocked}
                                            buttonRef={(el) => {
                                                optionRefs.current[idx] = el;
                                            }}
                                            onHover={() => setActiveIndex(idx)}
                                            onSelect={() => toggleOption(opt)}
                                        />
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
});
