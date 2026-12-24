import * as React from 'react';
import { type BadgeVariant } from './Badge';
export type TabsVariant = 'pill' | 'underline' | 'button' | 'sidebar';
export type TabsLayout = 'rows' | 'cols' | 'columns' | '2-cols' | 'vertical';
export type TabsOrientation = 'horizontal' | 'vertical';
export type TabsMobileMode = 'auto' | 'collapsible' | 'scroll' | 'stack';
export type TabsSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type TabsButtonVariant = 'primary' | 'secondary' | 'outline' | 'ghost' | 'surface' | 'destructive' | 'danger' | 'success' | 'warning' | 'info' | 'default';
export interface TabsProps extends React.HTMLAttributes<HTMLDivElement> {
    id?: string;
    value?: string;
    selected?: string;
    defaultValue?: string;
    default?: string;
    onValueChange?: (value: string) => void;
    variant?: TabsVariant;
    layout?: TabsLayout;
    orientation?: TabsOrientation;
    mobileMode?: TabsMobileMode;
    persist?: boolean;
    syncUrl?: boolean | string;
    size?: TabsSize;
    fitted?: boolean;
    animation?: boolean | 'auto';
}
export declare const Tabs: React.ForwardRefExoticComponent<TabsProps & React.RefAttributes<HTMLDivElement>>;
export interface TabsListProps extends React.HTMLAttributes<HTMLDivElement> {
    fitted?: boolean;
    grow?: boolean;
    footer?: React.ReactNode;
    mobileTitle?: string;
    label?: string;
}
export declare const TabsList: React.ForwardRefExoticComponent<TabsListProps & React.RefAttributes<HTMLDivElement>>;
export interface TabsTriggerProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    value: string;
    icon?: React.ReactNode;
    right?: React.ReactNode;
    badge?: string | number;
    badgeVariant?: BadgeVariant;
    href?: string;
    target?: string;
    rel?: string;
    activeVariant?: TabsButtonVariant;
    inactiveVariant?: TabsButtonVariant;
    size?: TabsSize;
}
export declare const TabsTrigger: React.ForwardRefExoticComponent<TabsTriggerProps & React.RefAttributes<HTMLElement>>;
export interface TabsPanelsProps extends React.HTMLAttributes<HTMLDivElement> {
}
export declare const TabsPanels: React.ForwardRefExoticComponent<TabsPanelsProps & React.RefAttributes<HTMLDivElement>>;
export interface TabsPanelProps extends React.HTMLAttributes<HTMLDivElement> {
    value: string;
    lazy?: boolean;
}
export declare const TabsPanel: React.ForwardRefExoticComponent<TabsPanelProps & React.RefAttributes<HTMLDivElement>>;
export declare const TabsItem: React.ForwardRefExoticComponent<TabsTriggerProps & React.RefAttributes<HTMLElement>>;
export declare const Tab: React.ForwardRefExoticComponent<TabsTriggerProps & React.RefAttributes<HTMLElement>>;
export declare const TabsContent: React.ForwardRefExoticComponent<TabsPanelProps & React.RefAttributes<HTMLDivElement>>;
