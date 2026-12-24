import * as React from 'react';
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
export declare function SelectOption(_props: SelectOptionProps): React.ReactElement | null;
export declare namespace SelectOption {
    var displayName: string;
}
/** Declarative group marker for JSX composition inside `<Select>`. */
export declare function SelectGroup(_props: SelectGroupProps): React.ReactElement | null;
export declare namespace SelectGroup {
    var displayName: string;
}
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
export declare const SELECT_TRIGGER_SIZES: Record<InputSize, SelectSizeTokens>;
export declare const DEFAULT_COLOR_CYCLE: string[];
export declare function getSelectBadgeTone(badgeVariant: SelectProps['badgeVariant'], idx: number, colorCycle?: string[]): string;
export declare function getSelectVariantClasses(variant: InputVariant, hasError: boolean): string;
export declare function getSelectOpenClasses(variant: InputVariant, hasError: boolean): string;
export declare function isSafeSelectUrl(rawUrl: string): boolean;
export declare function normalizeSelectValueList(raw: string | string[] | undefined, multiple: boolean, separator?: string): string[];
export declare function SelectAvatarOrIcon({ avatar, icon, alt, compact, mediaSize, }: {
    avatar?: string;
    icon?: React.ReactNode;
    alt: string;
    compact?: boolean;
    mediaSize?: 'compact' | 'trigger' | 'option';
}): React.JSX.Element | null;
export declare function SelectSelectedBadges({ items, sc, badgeVariant, colorCycle, disabled, min, onRemove, }: {
    items: VibeSelectOption[];
    sc: SelectSizeTokens;
    badgeVariant: SelectProps['badgeVariant'];
    colorCycle?: string[];
    disabled: boolean;
    min?: number;
    onRemove: (value: string) => void;
}): React.JSX.Element;
export declare function SelectTrailingControls({ sc, clearable, hasValue, disabled, open, hasError, onClear, }: {
    sc: SelectSizeTokens;
    clearable: boolean;
    hasValue: boolean;
    disabled: boolean;
    open: boolean;
    hasError: boolean;
    onClear: () => void;
}): React.JSX.Element;
export declare function SelectSearchInput({ inputRef, value, placeholder, loading, onChange, onClear, }: {
    inputRef: React.RefObject<HTMLInputElement | null>;
    value: string;
    placeholder: string;
    loading?: boolean;
    onChange: (next: string) => void;
    onClear: () => void;
}): React.JSX.Element;
export declare function SelectMultiCounter({ count, min, max, onReset, }: {
    count: number;
    min?: number;
    max?: number;
    onReset: () => void;
}): React.JSX.Element;
export declare function SelectOptionItem({ id, option, multiple, isSelected, isFocused, isDisabled, buttonRef, onHover, onSelect, }: {
    id: string;
    option: VibeSelectOption;
    multiple: boolean;
    isSelected: boolean;
    isFocused: boolean;
    isDisabled: boolean;
    buttonRef?: (el: HTMLButtonElement | null) => void;
    onHover: () => void;
    onSelect: () => void;
}): React.JSX.Element;
export declare function findNextEnabledSelectIndex(items: VibeSelectOption[], selectedValues: string[], multiple: boolean, max: number | undefined, startIdx: number, delta: 1 | -1): number;
/** Resolve the initial active option index when opening a Select listbox. */
export declare function findInitialSelectActiveIndex(items: VibeSelectOption[], selectedValues: string[], multiple: boolean, max: number | undefined): number;
/** Shared keyboard handler for Select and SelectRemote (navigation + Enter/Space selection). */
export declare function handleSelectKeyDown(event: React.KeyboardEvent, ctx: {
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
}): void;
export declare function handleSelectKeyUp(event: React.KeyboardEvent, suppressSpaceKeyUpRef: React.MutableRefObject<boolean>, searchInputRef: React.RefObject<HTMLInputElement | null>): void;
export declare const Select: React.ForwardRefExoticComponent<SelectProps & React.RefAttributes<HTMLElement>>;
