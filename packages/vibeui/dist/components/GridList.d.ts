import * as React from 'react';
import { type BadgeVariant } from './Badge';
import { type CardPadding, type CardVariant } from './Card';
import { type EmptyIconPreset, type EmptySize, type EmptyVariant } from './Empty';
declare const VALID_TITLE_TAGS: readonly ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span'];
export type GridListTitleTag = (typeof VALID_TITLE_TAGS)[number];
export interface GridListProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    title?: React.ReactNode;
    description?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    layout?: 'grid' | 'list';
    defaultLayout?: 'grid' | 'list';
    onLayoutChange?: (layout: 'grid' | 'list') => void;
    persist?: boolean;
    showSwitcher?: boolean;
    gridClassName?: string;
    listClassName?: string;
}
export declare const GridList: React.ForwardRefExoticComponent<GridListProps & React.RefAttributes<HTMLDivElement>>;
export interface GridListCardProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: CardVariant;
    padding?: CardPadding;
    hover?: boolean;
    title?: React.ReactNode;
    titleTag?: GridListTitleTag;
    description?: React.ReactNode;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    footer?: React.ReactNode;
}
export declare const GridListCard: React.ForwardRefExoticComponent<GridListCardProps & React.RefAttributes<HTMLDivElement>>;
export declare const GridListItem: React.ForwardRefExoticComponent<GridListCardProps & React.RefAttributes<HTMLDivElement>>;
export interface GridListEmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: EmptyIconPreset | React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
    actions?: React.ReactNode;
}
export declare const GridListEmpty: React.ForwardRefExoticComponent<GridListEmptyProps & React.RefAttributes<HTMLDivElement>>;
export {};
