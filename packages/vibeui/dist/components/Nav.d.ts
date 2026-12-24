import * as React from 'react';
export type NavVariant = 'sidebar' | 'primary' | 'subtle' | 'line';
export type NavDensity = 'compact' | 'default' | 'relaxed';
export type NavBadgeColor = 'vibe' | 'secondary' | 'primary' | 'success' | 'green' | 'info' | 'blue' | 'warning' | 'yellow' | 'destructive' | 'danger' | 'red';
export interface PinnedNavEntry {
    id: string;
    label: string;
    href?: string;
    icon?: React.ReactNode;
    active?: boolean;
}
export interface NavProps extends React.HTMLAttributes<HTMLElement> {
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
    pinnable?: boolean;
    maxPin?: number;
    storageKey?: string;
    pinLabel?: string;
    unpinLabel?: string;
}
export declare const Nav: React.ForwardRefExoticComponent<NavProps & React.RefAttributes<HTMLElement>>;
export interface NavLabelProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title' | 'onToggle'> {
    collapsible?: boolean;
    defaultOpen?: boolean;
    open?: boolean;
    onToggle?: (open: boolean) => void;
    children?: React.ReactNode;
    title?: string;
}
export declare const NavLabel: React.ForwardRefExoticComponent<NavLabelProps & React.RefAttributes<HTMLDivElement>>;
export interface NavGroupProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title: React.ReactNode;
    icon?: React.ReactNode;
    active?: boolean;
    defaultOpen?: boolean;
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
    children: React.ReactNode;
}
export declare const NavGroup: React.ForwardRefExoticComponent<NavGroupProps & React.RefAttributes<HTMLDivElement>>;
export interface NavItemProps extends React.AnchorHTMLAttributes<HTMLAnchorElement> {
    active?: boolean;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    badgeColor?: NavBadgeColor;
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
    pinnable?: boolean;
    pinId?: string;
    renderLink?: (props: {
        href?: string;
        className: string;
        children: React.ReactNode;
        'aria-current'?: 'page';
    }) => React.ReactNode;
}
export declare const NavItem: React.ForwardRefExoticComponent<NavItemProps & React.RefAttributes<HTMLAnchorElement>>;
export interface NavPinnedProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    defaultOpen?: boolean;
    items?: PinnedNavEntry[];
    onItemSelect?: (entry: PinnedNavEntry) => void;
    resolveEntry?: (entry: PinnedNavEntry) => PinnedNavEntry;
    renderLink?: NavItemProps['renderLink'];
}
export declare const NavPinned: React.ForwardRefExoticComponent<NavPinnedProps & React.RefAttributes<HTMLDivElement>>;
export interface NavHistoryEntry {
    url: string;
    title: string;
}
export interface NavHistoryProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title' | 'onSelect'> {
    title?: React.ReactNode;
    defaultOpen?: boolean;
    limit?: number;
    storageKey?: string;
    items?: NavHistoryEntry[];
    currentUrl?: string;
    onClear?: () => void;
    onRemoveItem?: (entry: NavHistoryEntry) => void;
    onSelect?: (entry: NavHistoryEntry) => void;
}
export declare const NavHistory: React.ForwardRefExoticComponent<NavHistoryProps & React.RefAttributes<HTMLDivElement>>;
