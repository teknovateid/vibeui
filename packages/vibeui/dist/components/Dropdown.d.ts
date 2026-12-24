import * as React from 'react';
export declare function openDropdown(id: string): void;
export declare function closeDropdown(id?: string): void;
export declare function toggleDropdown(id: string): void;
export declare function closeAllDropdowns(): void;
export interface DropdownContextValue {
    open: boolean;
    setOpen: (next: boolean) => void;
    animation: boolean | 'auto';
    keyboard: boolean;
    triggerId: string;
    menuId: string;
    popoverRef: React.RefObject<HTMLDivElement | null>;
    triggerRef: React.RefObject<HTMLElement | null>;
    pendingFocusRef: React.MutableRefObject<'first' | 'last' | null>;
}
export interface DropdownProps {
    id?: string;
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    keyboard?: boolean;
    animation?: boolean | 'auto';
    children: React.ReactNode;
    className?: string;
}
export declare const Dropdown: React.ForwardRefExoticComponent<DropdownProps & React.RefAttributes<HTMLDivElement>>;
export interface DropdownTriggerProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    asChild?: boolean;
}
export declare const DropdownTrigger: React.ForwardRefExoticComponent<DropdownTriggerProps & React.RefAttributes<HTMLElement>>;
export type DropdownMenuVariant = 'default' | 'compact';
export type DropdownAlign = 'start' | 'end' | 'left' | 'right' | 'center' | 'top' | 'top-start' | 'top-end' | 'top-left' | 'top-right' | 'top-center' | 'bottom' | 'bottom-left' | 'bottom-right' | 'bottom-center';
export type DropdownWidth = '48' | '56' | '64' | '72' | '80' | '96' | 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'min' | 'full' | 'auto' | (string & {});
export interface DropdownMenuProps extends React.HTMLAttributes<HTMLDivElement> {
    align?: DropdownAlign;
    placement?: 'auto' | 'top' | 'bottom';
    width?: DropdownWidth;
    variant?: DropdownMenuVariant;
}
export declare function handleMenuKeyDown(event: React.KeyboardEvent<HTMLDivElement>, onClose: () => void): void;
export declare const DropdownMenu: React.ForwardRefExoticComponent<DropdownMenuProps & React.RefAttributes<HTMLDivElement>>;
export interface DropdownItemProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: 'default' | 'destructive';
    destructive?: boolean;
    href?: string;
    target?: string;
    rel?: string;
    icon?: React.ReactNode;
    shortcut?: string;
}
export declare const DropdownItem: React.ForwardRefExoticComponent<DropdownItemProps & React.RefAttributes<HTMLElement>>;
export declare const DropdownLabel: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export declare const DropdownSeparator: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLHRElement> & React.RefAttributes<HTMLHRElement>>;
export interface DropdownSubProps {
    label?: React.ReactNode;
    defaultOpen?: boolean;
    position?: 'absolute' | 'tree';
    align?: 'left' | 'right' | 'default';
    width?: DropdownWidth;
    className?: string;
    children: React.ReactNode;
}
export declare const DropdownSub: React.ForwardRefExoticComponent<DropdownSubProps & React.RefAttributes<HTMLDivElement>>;
export declare const DropdownSubTrigger: React.ForwardRefExoticComponent<React.ButtonHTMLAttributes<HTMLButtonElement> & React.RefAttributes<HTMLButtonElement>>;
export interface DropdownSubItemsProps extends React.HTMLAttributes<HTMLDivElement> {
    position?: 'absolute' | 'tree';
    align?: 'left' | 'right' | 'default';
    width?: DropdownWidth;
}
export declare const DropdownSubItems: React.ForwardRefExoticComponent<DropdownSubItemsProps & React.RefAttributes<HTMLDivElement>>;
