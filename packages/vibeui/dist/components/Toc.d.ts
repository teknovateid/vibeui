import * as React from 'react';
export interface TocItem {
    id: string;
    label: string;
    depth: number;
}
export interface TocLinkProps extends Omit<React.AnchorHTMLAttributes<HTMLAnchorElement>, 'onSelect'> {
    href: string;
    depth?: number;
    active?: boolean;
    onSelectTarget?: (id: string) => void;
    children: React.ReactNode;
}
export declare const TocLink: React.ForwardRefExoticComponent<TocLinkProps & React.RefAttributes<HTMLAnchorElement>>;
export interface TocProps extends React.HTMLAttributes<HTMLElement> {
    title?: string;
    selector?: string;
    levels?: string;
    offset?: number;
    collapsible?: boolean;
    bordered?: boolean;
    items?: TocItem[];
    children?: React.ReactNode;
}
export declare const Toc: React.ForwardRefExoticComponent<TocProps & React.RefAttributes<HTMLElement>>;
