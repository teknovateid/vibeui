import * as React from 'react';
import { type SidebarLayoutProps } from './SidebarLayout';
export interface SidebarClassicLayoutProps extends SidebarLayoutProps {
    navVariant?: 'line' | 'sidebar' | 'primary' | 'subtle';
    navDensity?: 'compact' | 'default' | 'relaxed';
    navIndicator?: boolean;
    navPinnable?: boolean;
    hideBrandTitle?: boolean;
}
export declare const SidebarClassicLayout: React.ForwardRefExoticComponent<SidebarClassicLayoutProps & React.RefAttributes<HTMLDivElement>>;
