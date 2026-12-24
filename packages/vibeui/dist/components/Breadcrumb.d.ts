import * as React from 'react';
export type BreadcrumbSeparatorType = 'chevron' | 'slash' | 'arrow' | 'dot' | '>' | '/' | '->' | '•';
export interface BreadcrumbItemData {
    label: React.ReactNode;
    href?: string;
    current?: boolean;
    active?: boolean;
}
export interface BreadcrumbProps extends Omit<React.HTMLAttributes<HTMLElement>, 'title'> {
    items?: BreadcrumbItemData[];
    separator?: BreadcrumbSeparatorType | React.ReactNode;
    maxItems?: number;
    homeHref?: string;
    homeLabel?: React.ReactNode;
    showHome?: boolean;
    title?: boolean | React.ReactNode;
    titleTag?: 'h1' | 'h2' | 'h3' | 'h4' | 'span' | 'div';
    titleClassName?: string;
    appName?: string;
    actions?: React.ReactNode;
    wrap?: boolean;
    auto?: boolean;
    pathname?: string;
    routeLabels?: Record<string, string>;
    hideNumericIds?: boolean;
    renderLink?: (item: BreadcrumbItemData, className: string) => React.ReactNode;
}
export interface BreadcrumbItemProps extends React.LiHTMLAttributes<HTMLLIElement> {
    href?: string;
    active?: boolean;
    current?: boolean;
    separator?: BreadcrumbSeparatorType | React.ReactNode;
    wrapperClassName?: string;
    renderLink?: BreadcrumbProps['renderLink'];
}
export declare const BreadcrumbItem: React.ForwardRefExoticComponent<BreadcrumbItemProps & React.RefAttributes<HTMLLIElement>>;
export declare const Breadcrumb: React.ForwardRefExoticComponent<BreadcrumbProps & React.RefAttributes<HTMLElement>>;
