import * as React from 'react';
import { type EmptyProps } from './Empty';
export interface GridContextValue {
    cols: number;
    reorderable: boolean;
    resizable: boolean;
    dragHandle: 'hover' | 'visible' | 'hidden';
    order: string[];
    spans: Record<string, number>;
    draggingId: string | null;
    dragOverId: string | null;
    registerItem: (id: string, defaultSpan: number) => void;
    startDrag: (id: string) => void;
    dragOver: (id: string) => void;
    endDrag: () => void;
    dropOn: (targetId: string) => void;
    resizeSpan: (id: string, nextSpan: number) => void;
    resetLayout: () => void;
}
export declare function useGrid(): GridContextValue | null;
export interface GridProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange'> {
    cols?: 1 | 2 | 3 | 4 | 6 | 12;
    gap?: '2' | '3' | '4' | '6' | '8';
    responsive?: boolean;
    reorderable?: boolean;
    resizable?: boolean;
    persist?: boolean;
    storageKey?: string;
    dragHandle?: 'hover' | 'visible' | 'hidden';
}
declare const VALID_TITLE_TAGS: readonly ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span'];
export type GridTitleTag = (typeof VALID_TITLE_TAGS)[number];
export declare const Grid: React.ForwardRefExoticComponent<GridProps & React.RefAttributes<HTMLDivElement>>;
export interface GridItemProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    colSpan?: 1 | 2 | 3 | 4 | 6 | 8 | 12;
    rowSpan?: number;
    title?: React.ReactNode;
    description?: React.ReactNode;
    variant?: 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
    padding?: 'none' | 'sm' | 'default' | 'lg';
}
export declare const GridItem: React.ForwardRefExoticComponent<GridItemProps & React.RefAttributes<HTMLDivElement>>;
export interface GridCardProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    title?: React.ReactNode;
    titleTag?: GridTitleTag;
    description?: React.ReactNode;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    footer?: React.ReactNode;
    colSpan?: number;
    rowSpan?: number;
    minColSpan?: number;
    maxColSpan?: number;
    resizable?: boolean;
    reorderable?: boolean;
    dragHandle?: 'hover' | 'visible' | 'hidden';
    variant?: 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
    padding?: 'none' | 'sm' | 'default' | 'lg';
}
export declare const GridCard: React.ForwardRefExoticComponent<GridCardProps & React.RefAttributes<HTMLDivElement>>;
export interface GridToolbarProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    showReset?: boolean;
    resetLabel?: string;
}
export declare const GridToolbar: React.ForwardRefExoticComponent<GridToolbarProps & React.RefAttributes<HTMLDivElement>>;
export type GridEmptyProps = EmptyProps;
/**
 * Full-span empty-state fallback rendered inside Grid boards when no widgets exist.
 */
export declare const GridEmpty: React.ForwardRefExoticComponent<Omit<EmptyProps, "ref"> & React.RefAttributes<HTMLDivElement>>;
export {};
