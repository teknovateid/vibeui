import * as React from 'react';
import { cn } from '../lib/cn';
import { FieldLabel, FieldMessage, buildDescribedBy } from './Field';
import { useFieldError } from './Form';
import { useFloatingPosition } from '../hooks/useFloatingPosition';
import type { InputSize, InputVariant } from './Input';

export interface VibeSelectOption {
    value: string;
    label: string;
    description?: string;
    disabled?: boolean;
    group?: string;
}

export interface SelectProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    required?: boolean;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    options: VibeSelectOption[];
    value?: string | string[];
    defaultValue?: string | string[];
    onValueChange?: (value: string | string[]) => void;
    placeholder?: string;
    searchPlaceholder?: string;
    emptyText?: string;
    multiple?: boolean;
    searchable?: boolean;
    clearable?: boolean;
    placement?: 'auto' | 'bottom' | 'top';
    badgeVariant?: 'secondary' | 'primary' | 'outline' | 'cycle';
    defaultOpen?: boolean;
    disabled?: boolean;
    size?: InputSize;
    variant?: InputVariant;
    max?: number;
    wrapperClassName?: string;
    className?: string;
}

const TRIGGER_SIZES: Record<
    InputSize,
    {
        single: string;
        multi: string;
        textClass: string;
        radius: string;
        pl: string;
        pr: string;
        prClear: string;
        chevron: string;
        chevronPos: string;
        badge: string;
    }
> = {
    xs: { single: 'h-7', multi: 'min-h-7 py-0.5', textClass: 'text-xs', radius: 'rounded-md', pl: 'pl-2.5', pr: 'pr-7', prClear: 'pr-11', chevron: 'size-3.5', chevronPos: 'right-2', badge: 'h-5 px-1.5 text-[10px] gap-1 rounded-sm' },
    sm: { single: 'h-8', multi: 'min-h-8 py-1', textClass: 'text-xs', radius: 'rounded-md', pl: 'pl-3', pr: 'pr-8', prClear: 'pr-12', chevron: 'size-3.5', chevronPos: 'right-2.5', badge: 'h-5.5 px-2 text-[11px] gap-1 rounded-sm' },
    md: { single: 'h-9', multi: 'min-h-9 py-1', textClass: 'text-sm', radius: 'rounded-lg', pl: 'pl-3.5', pr: 'pr-9', prClear: 'pr-13', chevron: 'size-4', chevronPos: 'right-3', badge: 'h-6 px-2 text-xs gap-1.5 rounded-md' },
    lg: { single: 'h-10', multi: 'min-h-10 py-1.5', textClass: 'text-sm', radius: 'rounded-lg', pl: 'pl-4', pr: 'pr-10', prClear: 'pr-14', chevron: 'size-4.5', chevronPos: 'right-3', badge: 'h-6.5 px-2.5 text-xs gap-1.5 rounded-md' },
    xl: { single: 'h-11', multi: 'min-h-11 py-1.5', textClass: 'text-base', radius: 'rounded-xl', pl: 'pl-5', pr: 'pr-11', prClear: 'pr-16', chevron: 'size-5', chevronPos: 'right-3.5', badge: 'h-7 px-3 text-sm gap-2 rounded-lg' },
};

const MULTI_BADGE_CYCLE = [
    'bg-info/15 text-info border-info/25',
    'bg-primary/15 text-primary border-primary/25',
    'bg-success/15 text-success border-success/25',
    'bg-warning/15 text-warning border-warning/25',
    'bg-secondary text-secondary-foreground border-border',
];

function getBadgeTone(badgeVariant: SelectProps['badgeVariant'], idx: number): string {
    if (badgeVariant === 'primary') return 'bg-primary/15 text-primary border-primary/25';
    if (badgeVariant === 'secondary') return 'bg-secondary text-secondary-foreground border-border';
    if (badgeVariant === 'outline') return 'bg-background text-foreground border-border';
    return MULTI_BADGE_CYCLE[idx % MULTI_BADGE_CYCLE.length];
}

function getSelectVariantClasses(variant: InputVariant, hasError: boolean): string {
    if (hasError) {
        switch (variant) {
            case 'filled':
                return 'bg-destructive/10 border border-destructive text-destructive';
            case 'flush':
                return 'border-b border-destructive text-destructive bg-transparent rounded-none';
            case 'ghost':
                return 'border-transparent text-destructive bg-transparent';
            default:
                return 'border border-destructive bg-background text-destructive shadow-2xs';
        }
    }

    switch (variant) {
        case 'filled':
            return 'bg-muted/60 border border-transparent text-foreground hover:bg-muted/80';
        case 'flush':
            return 'border-b border-input text-foreground bg-transparent rounded-none';
        case 'ghost':
            return 'border-transparent text-foreground bg-transparent hover:bg-muted/40';
        case 'outline':
            return 'border border-input bg-background text-foreground shadow-2xs focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/20';
        default:
            return 'border border-input bg-background text-foreground shadow-2xs focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20';
    }
}

export function Select({
    id,
    name,
    label,
    required = false,
    description,
    info,
    error,
    errorName,
    options,
    value,
    defaultValue,
    onValueChange,
    placeholder = 'Select an option...',
    searchPlaceholder = 'Search...',
    emptyText = 'No matching options found.',
    multiple = false,
    searchable = false,
    clearable = false,
    placement = 'auto',
    badgeVariant = 'cycle',
    defaultOpen = false,
    disabled = false,
    size = 'md',
    variant = 'default',
    max,
    wrapperClassName,
    className,
}: SelectProps) {
    const reactId = React.useId();
    const selectId = id ?? name ?? `vibe-select-${reactId}`;
    const listboxId = `${selectId}-listbox`;

    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;

    const [internalValue, setInternalValue] = React.useState<string | string[]>(() => {
        if (defaultValue !== undefined) return defaultValue;
        return multiple ? [] : '';
    });

    const isControlled = value !== undefined;
    const currentValue = isControlled ? value : internalValue;
    const selectedValues = React.useMemo(
        () => (Array.isArray(currentValue) ? currentValue : currentValue ? [currentValue] : []),
        [currentValue],
    );

    const [open, setOpen] = React.useState(defaultOpen);
    const [search, setSearch] = React.useState('');
    const [activeIndex, setActiveIndex] = React.useState(0);
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const triggerRef = React.useRef<HTMLButtonElement | null>(null);
    const floatingRef = React.useRef<HTMLDivElement | null>(null);
    const searchInputRef = React.useRef<HTMLInputElement | null>(null);

    const { flippedUp } = useFloatingPosition({
        open,
        anchorRef: triggerRef,
        floatingRef,
        align: 'start',
        placement,
        gap: 6,
        matchAnchorWidth: true,
    });

    const filteredOptions = React.useMemo(() => {
        const q = search.trim().toLowerCase();
        if (!q) return options;
        return options.filter(
            (opt) =>
                opt.label.toLowerCase().includes(q) ||
                opt.value.toLowerCase().includes(q) ||
                Boolean(opt.group?.toLowerCase().includes(q)) ||
                Boolean(opt.description?.toLowerCase().includes(q)),
        );
    }, [options, search]);

    const groupedSections = React.useMemo(() => {
        const sections: Array<{ group: string | null; items: Array<{ option: VibeSelectOption; flatIdx: number }> }> = [];
        const groupMap = new Map<string | null, number>();

        filteredOptions.forEach((option, flatIdx) => {
            const g = option.group ?? null;
            let sectionIdx = groupMap.get(g);
            if (sectionIdx === undefined) {
                sectionIdx = sections.length;
                groupMap.set(g, sectionIdx);
                sections.push({ group: g, items: [] });
            }
            sections[sectionIdx].items.push({ option, flatIdx });
        });

        return sections;
    }, [filteredOptions]);

    const updateValue = React.useCallback(
        (next: string | string[]) => {
            if (!isControlled) {
                setInternalValue(next);
            }
            onValueChange?.(next);
        },
        [isControlled, onValueChange],
    );

    const selectOption = React.useCallback(
        (option: VibeSelectOption) => {
            if (option.disabled) return;
            if (multiple) {
                const exists = selectedValues.includes(option.value);
                if (exists) {
                    updateValue(selectedValues.filter((v) => v !== option.value));
                } else {
                    if (max !== undefined && selectedValues.length >= max) return;
                    updateValue([...selectedValues, option.value]);
                }
            } else {
                updateValue(option.value);
                setOpen(false);
                setSearch('');
            }
        },
        [multiple, selectedValues, max, updateValue],
    );

    React.useEffect(() => {
        if (!open) return;
        const handleOutsideClick = (event: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(event.target as Node)) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', handleOutsideClick);
        return () => document.removeEventListener('mousedown', handleOutsideClick);
    }, [open]);

    React.useEffect(() => {
        if (open && searchable) {
            requestAnimationFrame(() => searchInputRef.current?.focus());
        }
    }, [open, searchable]);

    const handleKeyDown = (event: React.KeyboardEvent) => {
        if (disabled) return;
        if (event.key === 'Escape') {
            setOpen(false);
            return;
        }
        if (!open && (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            setOpen(true);
            setActiveIndex(0);
            return;
        }
        if (!open) return;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setActiveIndex((prev) => Math.min(prev + 1, Math.max(0, filteredOptions.length - 1)));
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setActiveIndex((prev) => Math.max(0, prev - 1));
        } else if (event.key === 'Enter' && filteredOptions[activeIndex]) {
            event.preventDefault();
            selectOption(filteredOptions[activeIndex]);
        }
    };

    const hasError = Boolean(resolvedError);
    const sc = TRIGGER_SIZES[size] ?? TRIGGER_SIZES.md;
    const describedBy = buildDescribedBy(selectId, { error: resolvedError, description, info });
    const selectedOptionObjects = options.filter((opt) => selectedValues.includes(opt.value));

    return (
        <div ref={rootRef} className={cn('vibe-select relative w-full', wrapperClassName)} onKeyDown={handleKeyDown}>
            <FieldLabel
                htmlFor={`${selectId}-trigger`}
                label={label}
                required={required}
                description={description}
                descriptionId={description ? `${selectId}-description` : undefined}
            />

            {name ? (
                multiple ? (
                    selectedValues.map((val) => <input key={val} type="hidden" name={`${name}[]`} value={val} />)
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
                    aria-controls={listboxId}
                    aria-haspopup="listbox"
                    aria-invalid={hasError ? 'true' : 'false'}
                    aria-describedby={describedBy}
                    disabled={disabled}
                    onClick={() => setOpen((prev) => !prev)}
                    className={cn(
                        'vibe-select-trigger relative w-full flex items-center justify-between text-left transition-colors duration-150 focus:outline-none focus-visible:outline-none select-none cursor-pointer disabled:pointer-events-none disabled:opacity-50 disabled:bg-muted/40 disabled:cursor-not-allowed',
                        multiple ? sc.multi : sc.single,
                        sc.textClass,
                        variant === 'flush'
                            ? cn('rounded-none pl-0', clearable ? sc.prClear : sc.pr, 'gap-2')
                            : cn(sc.radius, sc.pl, clearable ? sc.prClear : sc.pr, 'gap-2'),
                        getSelectVariantClasses(variant, hasError),
                        open && (hasError ? '!border-destructive ring-2 ring-destructive/20' : '!border-primary ring-2 ring-primary/20'),
                        className,
                    )}
                >
                    <div className={cn('flex items-center min-w-0 flex-1', multiple ? 'flex-wrap gap-1.5 py-0.5 sm:py-0' : 'truncate')}>
                        {selectedOptionObjects.length === 0 ? (
                            <span className="truncate text-muted-foreground">{placeholder}</span>
                        ) : multiple ? (
                            selectedOptionObjects.map((opt, idx) => (
                                <span
                                    key={opt.value}
                                    className={cn(
                                        'inline-flex items-center font-medium border select-none transition-colors shrink-0 max-w-full',
                                        sc.badge,
                                        getBadgeTone(badgeVariant, idx),
                                    )}
                                >
                                    <span className="truncate max-w-44 sm:max-w-56">{opt.label}</span>
                                    <span
                                        role="button"
                                        tabIndex={-1}
                                        aria-label={`Remove ${opt.label}`}
                                        onClick={(event) => {
                                            event.stopPropagation();
                                            updateValue(selectedValues.filter((v) => v !== opt.value));
                                        }}
                                        className="hover:text-destructive hover:bg-destructive/10 rounded-xs p-0.5 transition-colors cursor-pointer shrink-0"
                                    >
                                        <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                            <path d="m16 8-8 8m0-8 8 8" />
                                        </svg>
                                    </span>
                                </span>
                            ))
                        ) : (
                            <span className="truncate text-foreground font-medium">{selectedOptionObjects[0]?.label}</span>
                        )}
                    </div>

                    <div className={cn('pointer-events-auto absolute inset-y-0 flex items-center gap-1 text-muted-foreground', sc.chevronPos)}>
                        {clearable && selectedValues.length > 0 && !disabled ? (
                            <span
                                role="button"
                                tabIndex={-1}
                                aria-label="Clear selection"
                                onClick={(event) => {
                                    event.stopPropagation();
                                    updateValue(multiple ? [] : '');
                                }}
                                className="size-4 hover:text-foreground inline-flex items-center justify-center transition-colors cursor-pointer mr-0.5"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="m14.5 9.5-5 5m0-5 5 5" />
                                </svg>
                            </span>
                        ) : null}
                        <svg
                            className={cn(sc.chevron, 'shrink-0 transition-transform duration-200 pointer-events-none', open && (hasError ? 'rotate-180 text-destructive' : 'rotate-180 text-primary'))}
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m19 9-7 6-7-6" />
                        </svg>
                    </div>
                </button>

                {open ? (
                    <div
                        ref={floatingRef}
                        id={listboxId}
                        role="listbox"
                        aria-multiselectable={multiple || undefined}
                        className={cn(
                            'vibe-select-dropdown absolute left-0 right-0 z-50 w-full border border-border bg-popover text-popover-foreground shadow-xl overflow-hidden focus:outline-none animate-vibe-pop',
                            flippedUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5',
                        )}
                    >
                        {searchable ? (
                            <div className="p-2 border-b border-border bg-muted/20">
                                <div className="relative flex items-center">
                                    <svg className="size-3.5 absolute left-2.5 text-muted-foreground pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="11.5" cy="11.5" r="9.5" />
                                        <path d="m20 20-2-2" />
                                    </svg>
                                    <input
                                        ref={searchInputRef}
                                        type="text"
                                        value={search}
                                        onChange={(event) => {
                                            setSearch(event.currentTarget.value);
                                            setActiveIndex(0);
                                        }}
                                        placeholder={searchPlaceholder}
                                        className="w-full h-8 pl-8 pr-7 text-xs rounded-md border border-input bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                                    />
                                    {search.length > 0 ? (
                                        <button
                                            type="button"
                                            aria-label="Clear search"
                                            onClick={() => {
                                                setSearch('');
                                                searchInputRef.current?.focus();
                                            }}
                                            className="absolute right-2 text-muted-foreground hover:text-foreground size-4 flex items-center justify-center cursor-pointer"
                                        >
                                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="m14.5 9.5-5 5m0-5 5 5" />
                                            </svg>
                                        </button>
                                    ) : null}
                                </div>
                            </div>
                        ) : null}

                        {multiple ? (
                            <div className="px-3 py-1.5 text-xs font-medium border-b border-border bg-muted/30 flex items-center justify-between select-none">
                                <span className="text-muted-foreground">
                                    Selected: <span className="font-bold text-foreground">{selectedValues.length}</span>
                                    {max !== undefined ? <span> / {max}</span> : null}
                                </span>
                                {selectedValues.length > 0 ? (
                                    <button
                                        type="button"
                                        onClick={(event) => {
                                            event.stopPropagation();
                                            updateValue([]);
                                        }}
                                        className="text-[11px] text-muted-foreground hover:text-destructive transition-colors cursor-pointer"
                                    >
                                        Reset
                                    </button>
                                ) : null}
                            </div>
                        ) : null}

                        <div className="max-h-52 overflow-y-auto p-1 space-y-0.5 scrollbar focus:outline-none">
                            {filteredOptions.length === 0 ? (
                                <div className="py-6 px-3 text-center text-xs text-muted-foreground">
                                    <svg className="size-6 mx-auto mb-1.5 text-muted-foreground/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="11.5" cy="11.5" r="9.5" />
                                        <path d="m20 20-2-2" />
                                        <path d="M9 11.5h5" />
                                    </svg>
                                    <span>{emptyText}</span>
                                </div>
                            ) : (
                                groupedSections.map((section, sectionIdx) => (
                                    <div key={section.group ?? `ungrouped-${sectionIdx}`} role={section.group ? 'group' : undefined} aria-label={section.group ?? undefined}>
                                        {section.group ? (
                                            <div className="px-2.5 pt-2 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground select-none">
                                                {section.group}
                                            </div>
                                        ) : null}
                                        {section.items.map(({ option: opt, flatIdx }) => {
                                            const isSelected = selectedValues.includes(opt.value);
                                            const isFocused = flatIdx === activeIndex;
                                            return (
                                                <button
                                                    key={opt.value}
                                                    type="button"
                                                    role="option"
                                                    aria-selected={isSelected}
                                                    disabled={opt.disabled}
                                                    onMouseEnter={() => setActiveIndex(flatIdx)}
                                                    onClick={() => selectOption(opt)}
                                                    className={cn(
                                                        'vibe-select-option w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg text-left text-sm transition-colors cursor-pointer disabled:opacity-45 disabled:pointer-events-none',
                                                        isFocused && 'bg-muted/80',
                                                        isSelected && 'bg-primary/10 text-primary font-medium',
                                                    )}
                                                >
                                                    <div className="flex items-center gap-2 min-w-0 flex-1">
                                                        {multiple ? (
                                                            <span
                                                                aria-hidden="true"
                                                                className={cn(
                                                                    'size-4 rounded border flex items-center justify-center shrink-0 transition-colors',
                                                                    isSelected
                                                                        ? 'bg-primary border-primary text-primary-foreground'
                                                                        : 'border-input bg-background',
                                                                )}
                                                            >
                                                                {isSelected ? (
                                                                    <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
                                                                        <path d="M5 12l5 5L20 7" />
                                                                    </svg>
                                                                ) : null}
                                                            </span>
                                                        ) : null}
                                                        <div className="min-w-0 flex-1">
                                                            <div className="truncate">{opt.label}</div>
                                                            {opt.description ? (
                                                                <div className="truncate text-xs text-muted-foreground">{opt.description}</div>
                                                            ) : null}
                                                        </div>
                                                    </div>
                                                    {!multiple && isSelected ? (
                                                        <svg className="size-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                                            <path d="M4 12l5 5L20 7" />
                                                        </svg>
                                                    ) : null}
                                                </button>
                                            );
                                        })}
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                ) : null}
            </div>

            <FieldMessage id={selectId} error={resolvedError} info={info} />
        </div>
    );
}
