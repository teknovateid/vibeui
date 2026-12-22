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
    icon?: React.ReactNode;
    avatar?: string;
    disabled?: boolean;
    selected?: boolean;
    group?: string;
}

export interface SelectOptionProps {
    value: string;
    label?: string;
    description?: string;
    icon?: React.ReactNode;
    avatar?: string;
    disabled?: boolean;
    selected?: boolean;
    children?: React.ReactNode;
}

export interface SelectGroupProps {
    label: string;
    children?: React.ReactNode;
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
    options?: VibeSelectOption[];
    children?: React.ReactNode;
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
    keyboard?: boolean;
    separator?: string;
    badgeVariant?: 'secondary' | 'primary' | 'outline' | 'cycle';
    colorCycle?: string[];
    min?: number;
    max?: number;
    defaultOpen?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    size?: InputSize;
    variant?: InputVariant;
    wrapperClassName?: string;
    className?: string;
    'aria-label'?: string;
}

/** Declarative option marker for JSX composition inside `<Select>` and `<SelectGroup>`. */
export function SelectOption(_props: SelectOptionProps): React.ReactElement | null {
    return null;
}
SelectOption.displayName = 'SelectOption';

/** Declarative group marker for JSX composition inside `<Select>`. */
export function SelectGroup(_props: SelectGroupProps): React.ReactElement | null {
    return null;
}
SelectGroup.displayName = 'SelectGroup';

export interface SelectSizeTokens {
    single: string;
    multi: string;
    textClass: string;
    radius: string;
    gap: string;
    pl: string;
    pr: string;
    prClear: string;
    flushPr: string;
    flushPrClear: string;
    chevron: string;
    chevronPos: string;
    badge: string;
    badgeRemove: string;
}

export const SELECT_TRIGGER_SIZES: Record<InputSize, SelectSizeTokens> = {
    xs: {
        single: 'h-7',
        multi: 'min-h-7 py-0.5',
        textClass: 'text-xs',
        radius: 'rounded-md',
        gap: 'gap-1',
        pl: 'pl-2.5',
        pr: 'pr-7',
        prClear: 'pr-11',
        flushPr: 'pr-5',
        flushPrClear: 'pr-9',
        chevron: 'size-3.5',
        chevronPos: 'right-2',
        badge: 'h-5 px-1.5 text-[10px] gap-1 rounded-sm',
        badgeRemove: 'size-2.5',
    },
    sm: {
        single: 'h-8',
        multi: 'min-h-8 py-1',
        textClass: 'text-xs',
        radius: 'rounded-md',
        gap: 'gap-1.5',
        pl: 'pl-3',
        pr: 'pr-8',
        prClear: 'pr-12',
        flushPr: 'pr-6',
        flushPrClear: 'pr-10',
        chevron: 'size-3.5',
        chevronPos: 'right-2.5',
        badge: 'h-5.5 px-2 text-[11px] gap-1 rounded-sm',
        badgeRemove: 'size-2.5',
    },
    md: {
        single: 'h-9',
        multi: 'min-h-9 py-1',
        textClass: 'text-sm',
        radius: 'rounded-lg',
        gap: 'gap-2',
        pl: 'pl-3.5',
        pr: 'pr-9',
        prClear: 'pr-13',
        flushPr: 'pr-7',
        flushPrClear: 'pr-12',
        chevron: 'size-4',
        chevronPos: 'right-3',
        badge: 'h-6 px-2 text-xs gap-1.5 rounded-md',
        badgeRemove: 'size-3',
    },
    lg: {
        single: 'h-10',
        multi: 'min-h-10 py-1.5',
        textClass: 'text-sm',
        radius: 'rounded-lg',
        gap: 'gap-2',
        pl: 'pl-4',
        pr: 'pr-10',
        prClear: 'pr-14',
        flushPr: 'pr-8',
        flushPrClear: 'pr-13',
        chevron: 'size-4.5',
        chevronPos: 'right-3',
        badge: 'h-6.5 px-2.5 text-xs gap-1.5 rounded-md',
        badgeRemove: 'size-3',
    },
    xl: {
        single: 'h-11',
        multi: 'min-h-11 py-1.5',
        textClass: 'text-base',
        radius: 'rounded-xl',
        gap: 'gap-2.5',
        pl: 'pl-5',
        pr: 'pr-11',
        prClear: 'pr-16',
        flushPr: 'pr-9',
        flushPrClear: 'pr-14',
        chevron: 'size-5',
        chevronPos: 'right-3.5',
        badge: 'h-7 px-3 text-sm gap-2 rounded-lg',
        badgeRemove: 'size-3.5',
    },
};

export const DEFAULT_COLOR_CYCLE = ['info', 'primary', 'success', 'warning', 'secondary', 'purple'];

const CYCLE_TONE_CLASSES: Record<string, string> = {
    info: 'bg-info/15 text-info border-info/30 hover:bg-info/20',
    primary: 'bg-primary/15 text-primary border-primary/30 hover:bg-primary/20',
    success: 'bg-success/15 text-success border-success/30 hover:bg-success/20',
    warning: 'bg-warning/15 text-warning border-warning/30 hover:bg-warning/20',
    secondary: 'bg-muted/80 text-foreground border-border/70 hover:bg-muted',
    purple: 'bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/30 hover:bg-purple-500/20',
    pink: 'bg-pink-500/15 text-pink-600 dark:text-pink-400 border-pink-500/30 hover:bg-pink-500/20',
    emerald: 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30 hover:bg-emerald-500/20',
    cyan: 'bg-cyan-500/15 text-cyan-600 dark:text-cyan-400 border-cyan-500/30 hover:bg-cyan-500/20',
};

export function getSelectBadgeTone(
    badgeVariant: SelectProps['badgeVariant'],
    idx: number,
    colorCycle?: string[],
): string {
    if (badgeVariant === 'primary') return 'bg-primary text-primary-foreground border-transparent shadow-2xs';
    if (badgeVariant === 'outline') return 'bg-transparent text-foreground border-border hover:bg-muted';
    if (badgeVariant === 'cycle') {
        const palette = colorCycle && colorCycle.length > 0 ? colorCycle : DEFAULT_COLOR_CYCLE;
        const token = palette[idx % palette.length];
        return CYCLE_TONE_CLASSES[token] ?? CYCLE_TONE_CLASSES.info;
    }
    return 'bg-muted/80 text-foreground border-border/70 hover:bg-muted';
}

export function getSelectVariantClasses(variant: InputVariant, hasError: boolean): string {
    if (hasError) {
        switch (variant) {
            case 'filled':
                return 'bg-destructive/10 border border-destructive text-destructive focus:bg-background focus:border-destructive focus:ring-2 focus:ring-destructive/20 focus-visible:bg-background focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20';
            case 'flush':
                return 'border-b border-destructive text-destructive bg-transparent rounded-none focus:border-destructive focus:ring-0 focus-visible:border-destructive focus-visible:ring-0';
            case 'ghost':
                return 'border-transparent text-destructive bg-transparent focus:ring-2 focus:ring-destructive/20 focus-visible:ring-2 focus-visible:ring-destructive/20';
            default:
                return 'border border-destructive bg-background text-destructive shadow-2xs focus:border-destructive focus:ring-2 focus:ring-destructive/20 focus-visible:border-destructive focus-visible:ring-2 focus-visible:ring-destructive/20';
        }
    }

    switch (variant) {
        case 'filled':
            return 'bg-muted/60 border border-transparent text-foreground hover:bg-muted/80 focus:bg-background focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:bg-background focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20';
        case 'flush':
            return 'border-b border-input text-foreground bg-transparent rounded-none focus:border-primary focus-visible:border-primary';
        case 'ghost':
            return 'border-transparent text-foreground bg-transparent hover:bg-muted/40 focus:ring-2 focus:ring-primary/20 focus-visible:ring-2 focus-visible:ring-primary/20';
        case 'outline':
            return 'border border-input bg-background text-foreground shadow-2xs focus:border-ring focus:ring-2 focus:ring-ring/20 focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/20';
        default:
            return 'border border-input bg-background text-foreground shadow-2xs focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20';
    }
}

export function getSelectOpenClasses(variant: InputVariant, hasError: boolean): string {
    if (variant === 'flush') return hasError ? '!border-destructive ring-0' : '!border-primary ring-0';
    if (variant === 'ghost') return hasError ? 'ring-2 ring-destructive/20' : 'ring-2 ring-primary/20';
    if (variant === 'filled') {
        return hasError
            ? 'bg-background !border-destructive ring-2 ring-destructive/20'
            : 'bg-background !border-primary ring-2 ring-primary/20';
    }
    if (variant === 'outline') return hasError ? '!border-destructive ring-2 ring-destructive/20' : '!border-ring ring-2 ring-ring/20';
    return hasError ? '!border-destructive ring-2 ring-destructive/20' : '!border-primary ring-2 ring-primary/20';
}

export function isSafeSelectUrl(rawUrl: string): boolean {
    const trimmed = rawUrl.trim();
    if (!trimmed) return false;
    if (trimmed.startsWith('/') || trimmed.startsWith('./') || trimmed.startsWith('../')) return true;
    if (/^data:image\/(png|jpeg|jpg|webp|gif|svg\+xml);/i.test(trimmed)) return true;
    try {
        const parsed = new URL(trimmed, 'http://localhost');
        return parsed.protocol === 'http:' || parsed.protocol === 'https:';
    } catch {
        return false;
    }
}

export function normalizeSelectValueList(
    raw: string | string[] | undefined,
    multiple: boolean,
    separator?: string,
): string[] {
    if (Array.isArray(raw)) return raw.map(String);
    if (typeof raw !== 'string' || raw === '') return [];
    if (multiple && separator) {
        return raw
            .split(separator)
            .map((part) => part.trim())
            .filter(Boolean);
    }
    return [raw];
}

function extractPlainText(node: React.ReactNode): string {
    if (typeof node === 'string' || typeof node === 'number') return String(node);
    if (Array.isArray(node)) return node.map(extractPlainText).join('');
    if (React.isValidElement(node)) {
        return extractPlainText((node.props as { children?: React.ReactNode }).children);
    }
    return '';
}

function collectOptionsFromChildren(
    children: React.ReactNode,
    groupName?: string,
): VibeSelectOption[] {
    const collected: VibeSelectOption[] = [];
    React.Children.forEach(children, (child) => {
        if (!React.isValidElement(child)) return;
        if (child.type === React.Fragment) {
            const fragProps = child.props as { children?: React.ReactNode };
            collected.push(...collectOptionsFromChildren(fragProps.children, groupName));
            return;
        }
        if (child.type === SelectGroup) {
            const gProps = child.props as SelectGroupProps;
            collected.push(...collectOptionsFromChildren(gProps.children, gProps.label));
            return;
        }
        if (child.type === SelectOption) {
            const oProps = child.props as SelectOptionProps;
            const fallbackLabel = extractPlainText(oProps.children).trim();
            collected.push({
                value: String(oProps.value),
                label: oProps.label ?? (fallbackLabel || String(oProps.value)),
                description: oProps.description,
                icon: oProps.icon,
                avatar: oProps.avatar,
                disabled: oProps.disabled,
                selected: oProps.selected,
                group: groupName,
            });
        }
    });
    return collected;
}

export function SelectAvatarOrIcon({
    avatar,
    icon,
    alt,
    compact = false,
    mediaSize,
}: {
    avatar?: string;
    icon?: React.ReactNode;
    alt: string;
    compact?: boolean;
    mediaSize?: 'compact' | 'trigger' | 'option';
}) {
    const resolvedSize = mediaSize ?? (compact ? 'compact' : 'option');
    const imgSizeClass = resolvedSize === 'compact' ? 'size-3.5' : resolvedSize === 'trigger' ? 'size-5' : 'size-6';

    if (avatar && isSafeSelectUrl(avatar)) {
        return (
            <img
                src={avatar}
                alt={alt}
                className={cn(
                    'rounded-full object-cover shrink-0 border border-border/60',
                    imgSizeClass,
                )}
            />
        );
    }
    if (!icon) return null;
    if (typeof icon === 'string') {
        const trimmed = icon.trim();
        if (isSafeSelectUrl(trimmed) && (trimmed.startsWith('http') || trimmed.startsWith('/') || trimmed.startsWith('data:'))) {
            return (
                <img
                    src={trimmed}
                    alt={alt}
                    className={cn(
                        'rounded-full object-cover shrink-0 border border-border/60',
                        imgSizeClass,
                    )}
                />
            );
        }
        return (
            <span
                className={cn(
                    'rounded-full bg-muted border border-border/60 flex items-center justify-center font-bold text-muted-foreground shrink-0',
                    resolvedSize === 'compact' ? 'size-3.5 text-[8px]' : resolvedSize === 'trigger' ? 'size-5 text-[10px]' : 'size-6 text-[10px]',
                )}
            >
                {trimmed.slice(0, 2).toUpperCase()}
            </span>
        );
    }
    return (
        <span
            className={cn(
                'shrink-0 flex items-center justify-center text-muted-foreground group-hover:text-foreground transition-colors',
                compact ? 'size-3 [&>svg]:size-3' : 'size-4 [&>svg]:size-4',
            )}
            aria-hidden="true"
        >
            {icon}
        </span>
    );
}

export function SelectSelectedBadges({
    items,
    sc,
    badgeVariant,
    colorCycle,
    disabled,
    min,
    onRemove,
}: {
    items: VibeSelectOption[];
    sc: SelectSizeTokens;
    badgeVariant: SelectProps['badgeVariant'];
    colorCycle?: string[];
    disabled: boolean;
    min?: number;
    onRemove: (value: string) => void;
}) {
    const lockedAtMin = min !== undefined && items.length <= min;
    return (
        <>
            {items.map((opt, idx) => (
                <span
                    key={opt.value}
                    className={cn(
                        'inline-flex items-center font-medium border select-none transition-colors shrink-0 max-w-full',
                        sc.badge,
                        getSelectBadgeTone(badgeVariant, idx, colorCycle),
                    )}
                >
                    <SelectAvatarOrIcon avatar={opt.avatar} icon={opt.icon} alt="" compact />
                    <span className="truncate max-w-44 sm:max-w-56">{opt.label}</span>
                    <button
                        type="button"
                        disabled={disabled || lockedAtMin}
                        aria-label={`Remove ${opt.label}`}
                        onClick={(event) => {
                            event.stopPropagation();
                            if (!disabled && !lockedAtMin) onRemove(opt.value);
                        }}
                        className={cn(
                            'hover:text-destructive hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-xs p-0.5 transition-colors cursor-pointer shrink-0',
                            (disabled || lockedAtMin) && 'opacity-30 cursor-not-allowed',
                        )}
                    >
                        <svg className={sc.badgeRemove} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <path d="m16 8-8 8m0-8 8 8" />
                        </svg>
                    </button>
                </span>
            ))}
        </>
    );
}

export function SelectTrailingControls({
    sc,
    clearable,
    hasValue,
    disabled,
    open,
    hasError,
    onClear,
}: {
    sc: SelectSizeTokens;
    clearable: boolean;
    hasValue: boolean;
    disabled: boolean;
    open: boolean;
    hasError: boolean;
    onClear: () => void;
}) {
    return (
        <div className={cn('pointer-events-none absolute inset-y-0 flex items-center gap-1 text-muted-foreground', sc.chevronPos)}>
            {clearable && hasValue && !disabled ? (
                <button
                    type="button"
                    aria-label="Clear selection"
                    onClick={(event) => {
                        event.stopPropagation();
                        onClear();
                    }}
                    className="pointer-events-auto min-w-6 min-h-6 rounded-md hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring inline-flex items-center justify-center transition-colors cursor-pointer"
                >
                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m14.5 9.5-5 5m0-5 5 5" />
                    </svg>
                </button>
            ) : null}
            <svg
                className={cn(
                    sc.chevron,
                    'shrink-0 transition-transform duration-200 pointer-events-none',
                    open && (hasError ? 'rotate-180 text-destructive' : 'rotate-180 text-primary'),
                )}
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
    );
}

export function SelectSearchInput({
    inputRef,
    value,
    placeholder,
    loading = false,
    onChange,
    onClear,
}: {
    inputRef: React.RefObject<HTMLInputElement | null>;
    value: string;
    placeholder: string;
    loading?: boolean;
    onChange: (next: string) => void;
    onClear: () => void;
}) {
    return (
        <div className="p-2 border-b border-border bg-muted/20">
            <div className="relative flex items-center">
                <div className="size-3.5 absolute left-2.5 text-muted-foreground pointer-events-none flex items-center justify-center">
                    {loading ? (
                        <svg className="size-3.5 animate-spin text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" aria-hidden="true">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56" />
                        </svg>
                    ) : (
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <circle cx="11.5" cy="11.5" r="9.5" />
                            <path d="m20 20-2-2" />
                        </svg>
                    )}
                </div>
                <input
                    ref={inputRef}
                    type="text"
                    aria-label={placeholder}
                    value={value}
                    onChange={(event) => onChange(event.currentTarget.value)}
                    placeholder={placeholder}
                    className="w-full h-8 pl-8 pr-7 text-xs rounded-md border border-input bg-background text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                />
                {value.length > 0 ? (
                    <button
                        type="button"
                        aria-label="Clear search"
                        onClick={() => {
                            onClear();
                            inputRef.current?.focus();
                        }}
                        className="absolute right-1.5 rounded-sm text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring min-w-6 min-h-6 flex items-center justify-center cursor-pointer"
                    >
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m14.5 9.5-5 5m0-5 5 5" />
                        </svg>
                    </button>
                ) : null}
            </div>
        </div>
    );
}

export function SelectMultiCounter({
    count,
    min,
    max,
    onReset,
}: {
    count: number;
    min?: number;
    max?: number;
    onReset: () => void;
}) {
    const canReset = count > 0 && (min === undefined || count > min);
    return (
        <div className="px-3 py-1.5 text-xs font-medium border-b border-border bg-muted/30 flex items-center justify-between gap-2 select-none">
            <span className="text-muted-foreground">
                Selected: <span className="font-bold text-foreground">{count}</span>
                {max !== undefined ? <span> / {max}</span> : null}
            </span>
            <div className="flex items-center gap-2">
                {min !== undefined && count < min ? (
                    <span className="text-[11px] text-muted-foreground font-medium">Min {min} required</span>
                ) : null}
                {max !== undefined && count >= max ? (
                    <span className="text-[11px] text-muted-foreground font-medium">Max limit reached</span>
                ) : null}
                {canReset ? (
                    <button
                        type="button"
                        onClick={(event) => {
                            event.stopPropagation();
                            onReset();
                        }}
                        className="text-[11px] px-1.5 py-0.5 rounded-xs text-muted-foreground hover:text-destructive focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer"
                    >
                        Reset
                    </button>
                ) : null}
            </div>
        </div>
    );
}

export function SelectOptionItem({
    id,
    option,
    multiple,
    isSelected,
    isFocused,
    isDisabled,
    buttonRef,
    onHover,
    onSelect,
}: {
    id: string;
    option: VibeSelectOption;
    multiple: boolean;
    isSelected: boolean;
    isFocused: boolean;
    isDisabled: boolean;
    buttonRef?: (el: HTMLButtonElement | null) => void;
    onHover: () => void;
    onSelect: () => void;
}) {
    const isDisabledOption = isDisabled;
    return (
        <button
            ref={buttonRef}
            id={id}
            type="button"
            role="option"
            tabIndex={-1}
            aria-selected={isSelected}
            disabled={isDisabledOption}
            onMouseEnter={onHover}
            onClick={onSelect}
            className={cn(
                'vibe-select-option group relative w-full flex items-center gap-2.5 px-3 sm:px-2.5 py-2.5 sm:py-1.5 text-sm sm:text-xs rounded-lg text-left select-none transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-primary/40 focus-visible:ring-inset',
                isDisabledOption ? 'opacity-40 cursor-not-allowed pointer-events-none' : 'cursor-pointer',
                isSelected
                    ? cn(
                        'text-foreground font-medium',
                        multiple ? 'bg-primary/10' : 'bg-primary/15',
                        isFocused
                            ? cn(multiple ? 'bg-primary/15' : 'bg-primary/20', 'ring-1 ring-primary/40 ring-inset')
                            : !isDisabledOption && (multiple ? 'hover:bg-primary/15' : 'hover:bg-primary/20'),
                    )
                    : cn(
                        'text-popover-foreground',
                        isFocused && !isDisabledOption
                            ? 'bg-muted text-foreground ring-1 ring-foreground/15 ring-inset'
                            : !isDisabledOption && 'hover:bg-muted/70',
                    ),
            )}
        >
            <SelectAvatarOrIcon avatar={option.avatar} icon={option.icon} alt={option.label} />
            <div className="flex-1 min-w-0 text-left">
                <span className="block truncate font-medium">{option.label}</span>
                {option.description ? (
                    <span
                        className={cn(
                            'block text-[11px] font-normal leading-snug truncate',
                            isSelected ? 'text-foreground/75' : 'text-muted-foreground',
                        )}
                    >
                        {option.description}
                    </span>
                ) : null}
            </div>
            {multiple ? (
                <span
                    className={cn(
                        'vibe-select-indicator shrink-0 size-4 rounded-sm border flex items-center justify-center transition-colors',
                        isSelected ? 'bg-primary border-primary text-primary-foreground' : 'border-input bg-background',
                    )}
                    aria-hidden="true"
                >
                    {isSelected ? (
                        <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                            <path d="M4 12.611 8.923 17.5 20 6.5" />
                        </svg>
                    ) : null}
                </span>
            ) : (
                <span className="vibe-select-indicator shrink-0 flex items-center justify-center text-primary" aria-hidden="true">
                    {isSelected ? (
                        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
                            <path d="M4 12.611 8.923 17.5 20 6.5" />
                        </svg>
                    ) : null}
                </span>
            )}
        </button>
    );
}

export function findNextEnabledSelectIndex(
    items: VibeSelectOption[],
    selectedValues: string[],
    multiple: boolean,
    max: number | undefined,
    startIdx: number,
    delta: 1 | -1,
): number {
    if (items.length === 0) return -1;
    const isRowDisabled = (opt: VibeSelectOption) =>
        Boolean(opt.disabled) || (multiple && max !== undefined && !selectedValues.includes(opt.value) && selectedValues.length >= max);
    let idx = startIdx;
    for (let step = 0; step < items.length; step++) {
        if (idx >= 0 && idx < items.length && !isRowDisabled(items[idx])) {
            return idx;
        }
        idx = (idx + delta + items.length) % items.length;
    }
    return -1;
}

/** Resolve the initial active option index when opening a Select listbox. */
export function findInitialSelectActiveIndex(
    items: VibeSelectOption[],
    selectedValues: string[],
    multiple: boolean,
    max: number | undefined,
): number {
    if (!multiple && selectedValues.length > 0) {
        const selectedIdx = items.findIndex((opt) => !opt.disabled && selectedValues.includes(opt.value));
        if (selectedIdx >= 0) return selectedIdx;
    }
    return Math.max(0, findNextEnabledSelectIndex(items, selectedValues, multiple, max, 0, 1));
}

/** Shared keyboard handler for Select and SelectRemote (navigation + Enter/Space selection). */
export function handleSelectKeyDown(
    event: React.KeyboardEvent,
    ctx: {
        disabled: boolean;
        keyboard: boolean;
        open: boolean;
        searchable: boolean;
        multiple: boolean;
        max?: number;
        options: VibeSelectOption[];
        selectedValues: string[];
        activeIndex: number;
        setOpen: (next: boolean) => void;
        setActiveIndex: (idx: number) => void;
        clearSearch: () => void;
        onSelectOption: (opt: VibeSelectOption) => void;
        triggerRef: React.RefObject<HTMLElement | null>;
        searchInputRef: React.RefObject<HTMLInputElement | null>;
        optionRefs: React.MutableRefObject<Array<HTMLButtonElement | null>>;
        suppressSpaceKeyUpRef: React.MutableRefObject<boolean>;
    },
): void {
    if (ctx.disabled || event.nativeEvent.isComposing) return;
    if (event.key === 'Escape') {
        if (ctx.open) {
            event.stopPropagation();
            ctx.setOpen(false);
            ctx.clearSearch();
            requestAnimationFrame(() => ctx.triggerRef.current?.focus());
        }
        return;
    }
    if (!ctx.keyboard) return;

    if (!ctx.open && (event.key === 'ArrowDown' || event.key === 'ArrowUp' || event.key === 'Enter' || event.key === ' ')) {
        if (ctx.triggerRef.current && event.target !== ctx.triggerRef.current) return;
        event.preventDefault();
        if (event.key === ' ') ctx.suppressSpaceKeyUpRef.current = true;
        ctx.setActiveIndex(findInitialSelectActiveIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max));
        ctx.setOpen(true);
        return;
    }
    if (!ctx.open) return;

    const isTypingInSearch = Boolean(ctx.searchable && ctx.searchInputRef.current && event.target === ctx.searchInputRef.current);
    const focusOption = (idx: number) => {
        ctx.setActiveIndex(idx);
        const el = ctx.optionRefs.current[idx];
        if (el) {
            el.focus?.({ preventScroll: true });
            el.scrollIntoView?.({ block: 'nearest' });
        }
    };

    if (event.key === 'ArrowDown') {
        event.preventDefault();
        const next = findNextEnabledSelectIndex(
            ctx.options,
            ctx.selectedValues,
            ctx.multiple,
            ctx.max,
            Math.min(ctx.activeIndex + 1, Math.max(0, ctx.options.length - 1)),
            1,
        );
        if (next >= 0) focusOption(next);
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        const firstEnabled = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, 0, 1);
        if (ctx.searchable && !isTypingInSearch && firstEnabled >= 0 && ctx.activeIndex <= firstEnabled) {
            ctx.searchInputRef.current?.focus();
            return;
        }
        const prev = findNextEnabledSelectIndex(
            ctx.options,
            ctx.selectedValues,
            ctx.multiple,
            ctx.max,
            Math.max(0, ctx.activeIndex - 1),
            -1,
        );
        if (prev >= 0) focusOption(prev);
    } else if (event.key === 'Home') {
        if (isTypingInSearch) return;
        event.preventDefault();
        const first = findNextEnabledSelectIndex(ctx.options, ctx.selectedValues, ctx.multiple, ctx.max, 0, 1);
        if (first >= 0) focusOption(first);
    } else if (event.key === 'End') {
        if (isTypingInSearch) return;
        event.preventDefault();
        const last = findNextEnabledSelectIndex(
            ctx.options,
            ctx.selectedValues,
            ctx.multiple,
            ctx.max,
            Math.max(0, ctx.options.length - 1),
            -1,
        );
        if (last >= 0) focusOption(last);
    } else if ((event.key === 'Enter' || (event.key === ' ' && !isTypingInSearch)) && ctx.options[ctx.activeIndex]) {
        const targetOpt = ctx.options[ctx.activeIndex];
        const isRowDisabled =
            Boolean(targetOpt.disabled) ||
            (ctx.multiple && ctx.max !== undefined && !ctx.selectedValues.includes(targetOpt.value) && ctx.selectedValues.length >= ctx.max);
        if (isRowDisabled) return;
        event.preventDefault();
        if (event.key === ' ') ctx.suppressSpaceKeyUpRef.current = true;
        ctx.onSelectOption(targetOpt);
    }
}

export function handleSelectKeyUp(
    event: React.KeyboardEvent,
    suppressSpaceKeyUpRef: React.MutableRefObject<boolean>,
    searchInputRef: React.RefObject<HTMLInputElement | null>,
): void {
    if (event.key === ' ' && suppressSpaceKeyUpRef.current) {
        suppressSpaceKeyUpRef.current = false;
        if (event.target !== searchInputRef.current) {
            event.preventDefault();
        }
    }
}

export const Select = React.forwardRef<HTMLElement, SelectProps>(function Select(
    {
        id,
        name,
        label,
        required = false,
        description,
        info,
        error,
        errorName,
        options,
        children,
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
    const selectId = id ?? name ?? `vibe-select-${reactId}`;
    const labelId = `${selectId}-label`;
    const listboxId = `${selectId}-listbox`;

    const resolvedOptions = React.useMemo(() => {
        const fromChildren = children ? collectOptionsFromChildren(children) : [];
        return options && options.length > 0 ? [...options, ...fromChildren] : fromChildren;
    }, [options, children]);

    const formError = useFieldError(errorName ?? name ?? '');
    const resolvedError = error !== undefined ? error : formError;

    const [internalValue, setInternalValue] = React.useState<string | string[]>(() => {
        if (defaultValue !== undefined) {
            if (multiple) return normalizeSelectValueList(defaultValue, true, separator);
            return Array.isArray(defaultValue) ? (defaultValue[0] ?? '') : defaultValue;
        }
        const preselected = resolvedOptions.filter((opt) => opt.selected).map((opt) => opt.value);
        if (preselected.length > 0) {
            return multiple ? preselected : preselected[0];
        }
        return multiple ? [] : '';
    });

    const isControlled = value !== undefined;
    const currentValue = isControlled ? value : internalValue;
    const selectedValues = React.useMemo(
        () => normalizeSelectValueList(currentValue, multiple, separator),
        [currentValue, multiple, separator],
    );

    const [open, setOpen] = React.useState(defaultOpen);
    const [search, setSearch] = React.useState('');
    const [activeIndex, setActiveIndex] = React.useState(0);
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const triggerRef = React.useRef<HTMLElement | null>(null);
    const setTriggerRefs = React.useCallback(
        (node: HTMLElement | null) => {
            triggerRef.current = node;
            if (typeof ref === 'function') ref(node);
            else if (ref) ref.current = node;
        },
        [ref],
    );
    const floatingRef = React.useRef<HTMLDivElement | null>(null);
    const searchInputRef = React.useRef<HTMLInputElement | null>(null);
    const optionRefs = React.useRef<Array<HTMLButtonElement | null>>([]);
    const suppressSpaceKeyUpRef = React.useRef(false);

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
        if (!q) return resolvedOptions;
        return resolvedOptions.filter(
            (opt) =>
                opt.label.toLowerCase().includes(q) ||
                opt.value.toLowerCase().includes(q) ||
                Boolean(opt.group?.toLowerCase().includes(q)) ||
                Boolean(opt.description?.toLowerCase().includes(q)),
        );
    }, [resolvedOptions, search]);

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
            if (!isControlled) setInternalValue(next);
            onValueChange?.(next);
        },
        [isControlled, onValueChange],
    );

    const selectOption = React.useCallback(
        (option: VibeSelectOption) => {
            if (disabled || readOnly || option.disabled) return;
            if (multiple) {
                const exists = selectedValues.includes(option.value);
                if (exists) {
                    if (min !== undefined && selectedValues.length <= min) return;
                    updateValue(selectedValues.filter((v) => v !== option.value));
                } else {
                    if (max !== undefined && selectedValues.length >= max) return;
                    updateValue([...selectedValues, option.value]);
                }
            } else {
                updateValue(option.value);
                setOpen(false);
                setSearch('');
                requestAnimationFrame(() => triggerRef.current?.focus());
            }
        },
        [disabled, readOnly, multiple, selectedValues, min, max, updateValue],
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
    }, [disabled, multiple, min, selectedValues, updateValue]);

    React.useEffect(() => {
        if (!open) return;
        const handleOutsideClick = (event: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(event.target as Node)) {
                setOpen(false);
                setSearch('');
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

    const toggleOpen = () => {
        if (disabled || readOnly) return;
        if (open) {
            setOpen(false);
            setSearch('');
        } else {
            setActiveIndex(findInitialSelectActiveIndex(filteredOptions, selectedValues, multiple, max));
            setOpen(true);
        }
    };

    const handleKeyDown = (event: React.KeyboardEvent) =>
        handleSelectKeyDown(event, {
            disabled: disabled || readOnly,
            keyboard,
            open,
            searchable,
            multiple,
            max,
            options: filteredOptions,
            selectedValues,
            activeIndex,
            setOpen,
            setActiveIndex,
            clearSearch: () => setSearch(''),
            onSelectOption: selectOption,
            triggerRef,
            searchInputRef,
            optionRefs,
            suppressSpaceKeyUpRef,
        });

    const hasError = Boolean(resolvedError);
    const sc = SELECT_TRIGGER_SIZES[size] ?? SELECT_TRIGGER_SIZES.md;
    const describedBy = buildDescribedBy(selectId, { error: resolvedError, description, info });
    const optionMap = React.useMemo(() => {
        const map = new Map<string, VibeSelectOption>();
        resolvedOptions.forEach((opt) => map.set(opt.value, opt));
        return map;
    }, [resolvedOptions]);

    const selectedOptionObjects = React.useMemo(
        () => selectedValues.map((v) => optionMap.get(v) ?? { value: v, label: v }),
        [selectedValues, optionMap],
    );

    optionRefs.current.length = filteredOptions.length;
    const activeOptionId = open && filteredOptions[activeIndex] ? `${selectId}-opt-${activeIndex}` : undefined;
    const hasRightClear = clearable && selectedValues.length > 0 && !disabled && !readOnly;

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
            {selectedOptionObjects.length === 0 ? (
                <span className="truncate text-muted-foreground">{placeholder}</span>
            ) : multiple ? (
                <SelectSelectedBadges
                    items={selectedOptionObjects}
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
                        avatar={selectedOptionObjects[0]?.avatar}
                        icon={selectedOptionObjects[0]?.icon}
                        alt=""
                        mediaSize="trigger"
                    />
                    <span className="truncate text-foreground font-medium">{selectedOptionObjects[0]?.label}</span>
                </>
            )}
        </div>
    );

    const multiInputName = name ? (name.endsWith('[]') ? name : `${name}[]`) : undefined;

    return (
        <div
            ref={rootRef}
            className={cn('vibe-select', multiple ? 'vibe-select-multiple' : 'vibe-select-single', 'relative w-full', wrapperClassName)}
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
                        selectedValues.map((val) => <input key={val} type="hidden" name={multiInputName} value={val} />)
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
                        {searchable ? (
                            <SelectSearchInput
                                inputRef={searchInputRef}
                                value={search}
                                placeholder={searchPlaceholder}
                                onChange={(next) => {
                                    setSearch(next);
                                    setActiveIndex(0);
                                }}
                                onClear={() => {
                                    setSearch('');
                                    setActiveIndex(0);
                                }}
                            />
                        ) : null}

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
                            {filteredOptions.length === 0 ? (
                                <div role="status" aria-live="polite" className="py-6 px-3 text-center text-xs text-muted-foreground">
                                    <svg className="size-6 mx-auto mb-1.5 text-muted-foreground/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <circle cx="11.5" cy="11.5" r="9.5" />
                                        <path d="m20 20-2-2" />
                                        <path d="M9 11.5h5" />
                                    </svg>
                                    <span>{emptyText}</span>
                                </div>
                            ) : (
                                groupedSections.map((section, sectionIdx) => (
                                    <div key={section.group ?? `ungrouped-${sectionIdx}`} role={section.group ? 'group' : undefined} aria-label={section.group ?? undefined} className={section.group ? 'vibe-select-group pt-1.5 first:pt-0.5' : undefined}>
                                        {section.group ? (
                                            <div className="px-2.5 pt-1.5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground/75 select-none">
                                                {section.group}
                                            </div>
                                        ) : null}
                                        <div className={section.group ? 'space-y-0.5' : undefined}>
                                        {section.items.map(({ option: opt, flatIdx }) => {
                                            const isSelected = selectedValues.includes(opt.value);
                                            const isMaxLocked = multiple && max !== undefined && !isSelected && selectedValues.length >= max;
                                            return (
                                                <SelectOptionItem
                                                    key={opt.value}
                                                    id={`${selectId}-opt-${flatIdx}`}
                                                    option={opt}
                                                    multiple={multiple}
                                                    isSelected={isSelected}
                                                    isFocused={flatIdx === activeIndex}
                                                    isDisabled={Boolean(opt.disabled) || isMaxLocked}
                                                    buttonRef={(el) => {
                                                        optionRefs.current[flatIdx] = el;
                                                    }}
                                                    onHover={() => setActiveIndex(flatIdx)}
                                                    onSelect={() => selectOption(opt)}
                                                />
                                            );
                                        })}
                                        </div>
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
});
