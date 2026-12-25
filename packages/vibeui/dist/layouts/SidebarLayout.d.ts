import * as React from 'react';
export interface VibeNavItem {
    id?: string;
    label: string;
    href: string;
    active?: boolean;
    badge?: string;
    icon?: React.ReactNode;
    children?: VibeNavItem[];
}
export interface VibeNavGroup {
    label?: string;
    collapsible?: boolean;
    defaultOpen?: boolean;
    items: VibeNavItem[];
}
export type SidebarShell = 'inset' | 'floating' | 'flush';
export type SidebarBehavior = 'collapsible' | 'minify' | 'static';
export interface SidebarLayoutProps {
    brand: React.ReactNode;
    brandMini?: React.ReactNode;
    brandHref?: string;
    groups?: VibeNavGroup[];
    shell?: SidebarShell;
    sidebarPosition?: 'left' | 'right';
    sidebarHeaderExtra?: React.ReactNode;
    sidebarContent?: React.ReactNode;
    headerStart?: React.ReactNode;
    headerCenter?: React.ReactNode;
    headerContent?: React.ReactNode;
    headerActions?: React.ReactNode;
    subHeader?: React.ReactNode;
    footer?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
    frameOverlays?: React.ReactNode;
    skipToContent?: boolean;
    mainContentId?: string;
    mainScrollId?: string;
    skipToContentLabel?: string;
    collapsible?: boolean;
    behavior?: SidebarBehavior;
    resizable?: boolean;
    persist?: boolean;
    sidebarId?: string;
    defaultSize?: number;
    minSize?: number;
    maxSize?: number;
    minifiedSize?: number;
    collapsed?: boolean;
    defaultCollapsed?: boolean;
    onCollapsedChange?: (collapsed: boolean) => void;
    containerMaxWidth?: string;
    showThemeToggle?: boolean;
    labels?: {
        openMenu?: string;
        collapseSidebar?: string;
        expandSidebar?: string;
        toggleTheme?: string;
        resizeSidebar?: string;
    };
    renderLink?: (item: VibeNavItem, className: string, content?: React.ReactNode) => React.ReactNode;
    className?: string;
    headerClassName?: string;
    mainClassName?: string;
    children: React.ReactNode;
}
export declare function DefaultBrandMiniEmblem({ className }: {
    className?: string;
}): React.JSX.Element;
export declare function isEditableKeyTarget(target: EventTarget | null): boolean;
export declare function hasActiveNavBranch(item: VibeNavItem): boolean;
export declare const SidebarLayout: React.ForwardRefExoticComponent<SidebarLayoutProps & React.RefAttributes<HTMLDivElement>>;
