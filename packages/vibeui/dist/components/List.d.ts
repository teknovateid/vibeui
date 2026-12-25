import * as React from 'react';
export type ListAs = 'ul' | 'ol' | 'dl';
export type ListVariant = 'default' | 'bordered' | 'divided' | 'flush';
export type ListSize = 'sm' | 'md' | 'lg';
export type ListMarker = 'none' | 'disc' | 'decimal';
export interface ListProps extends React.HTMLAttributes<HTMLElement> {
    as?: ListAs;
    variant?: ListVariant;
    size?: ListSize;
    marker?: ListMarker;
    hover?: boolean;
    horizontal?: boolean;
}
export declare const List: React.ForwardRefExoticComponent<ListProps & React.RefAttributes<HTMLElement>>;
export interface ListItemProps extends Omit<React.LiHTMLAttributes<HTMLLIElement>, 'title' | 'onClick'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    leading?: React.ReactNode;
    trailing?: React.ReactNode;
    href?: string;
    renderAnchor?: (props: React.AnchorHTMLAttributes<HTMLAnchorElement> & {
        href: string;
    }) => React.ReactNode;
    onClick?: React.MouseEventHandler<HTMLButtonElement | HTMLAnchorElement>;
    active?: boolean;
    disabled?: boolean;
}
export declare const ListItem: React.ForwardRefExoticComponent<ListItemProps & React.RefAttributes<HTMLLIElement>>;
export interface ListHeaderProps extends React.LiHTMLAttributes<HTMLLIElement> {
    actions?: React.ReactNode;
}
export declare function ListHeader({ actions, className, children, ...rest }: ListHeaderProps): React.JSX.Element;
export interface ListDetailProps extends React.HTMLAttributes<HTMLDivElement> {
    label: React.ReactNode;
    value?: React.ReactNode;
    stacked?: boolean;
}
export declare function ListDetail({ label, value, stacked, className, children, ...rest }: ListDetailProps): React.JSX.Element;
export interface ListEmptyProps extends Omit<React.LiHTMLAttributes<HTMLLIElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
}
export declare function ListEmpty({ title, description, className, children, ...rest }: ListEmptyProps): React.JSX.Element;
