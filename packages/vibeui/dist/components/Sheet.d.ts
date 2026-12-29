import * as React from 'react';
import { type ResizableEdge } from '../hooks/useResizableSize';
export type SheetPosition = 'right' | 'left' | 'top' | 'bottom';
export type SheetSize = 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number;
export type SheetVariant = 'default' | 'card' | 'muted' | 'sidebar';
export type SheetLayout = 'fixed' | 'absolute' | 'relative' | 'sticky';
export type SheetBehavior = 'collapsible' | 'static' | 'minify';
export type SheetAnimation = 'slide' | 'fade-up' | 'pop' | 'bounce' | 'shake' | 'pulse' | 'wobble' | 'auto' | 'none' | 'false' | boolean;
export type SheetGroupCloseMode = 'one' | 'all';
export type SheetGroupUnderlayClick = 'dismiss' | 'focus';
export declare function closeSheetGroup(groupId: string): void;
export declare function closeTopSheet(groupId: string): void;
export declare function getSheetGroupStack(groupId: string): string[];
export declare function getSheetGroupCount(groupId: string): number;
export declare function getSheetGroupTop(groupId: string): string | null;
export interface SheetGroupProps {
    id?: string;
    closeMode?: SheetGroupCloseMode;
    escapeMode?: SheetGroupCloseMode;
    stackedEffect?: boolean;
    singleBackdrop?: boolean;
    underlayClick?: SheetGroupUnderlayClick;
    offset?: number;
    maxVisibleDepth?: number;
    baseZIndex?: number;
    zStep?: number;
    children?: React.ReactNode;
}
/** Coordinates stacked `<Sheet>` overlays with dynamic z-index/top-layer order, single backdrop, depth offset, and `one`/`all` dismissal. */
export declare function SheetGroup({ id, closeMode, escapeMode, stackedEffect, singleBackdrop, underlayClick, offset, maxVisibleDepth, baseZIndex, zStep, children, }: SheetGroupProps): React.JSX.Element;
export declare namespace SheetGroup {
    var displayName: string;
}
export declare function openSheet(id: string): void;
export declare function closeSheet(id?: string): void;
export declare function toggleSheet(id: string): void;
export declare function closeAllSheets(): void;
export interface SheetProps extends Omit<React.DialogHTMLAttributes<HTMLDialogElement>, 'title'> {
    group?: string;
    open?: boolean;
    defaultOpen?: boolean;
    onOpenChange?: (open: boolean) => void;
    position?: SheetPosition;
    size?: SheetSize;
    variant?: SheetVariant;
    layout?: SheetLayout;
    behavior?: SheetBehavior;
    animation?: SheetAnimation;
    resizable?: boolean;
    resizeHandle?: 'auto' | 'edge' | 'both' | 'none' | false | React.ReactNode;
    showToggle?: boolean;
    persist?: boolean;
    backdrop?: boolean;
    backdropClassName?: string;
    minSize?: number;
    maxSize?: number;
    minifiedSize?: number;
    minified?: boolean;
    onMinifiedChange?: (minified: boolean) => void;
    dismissible?: boolean;
    closeOnOutsideClick?: boolean;
    showClose?: boolean;
    dismissibleButton?: boolean;
    title?: React.ReactNode;
    description?: React.ReactNode;
    footer?: React.ReactNode;
}
export interface SheetResizeHandleProps {
    edge: ResizableEdge;
    isResizing: boolean;
    valueNow: number;
    valueMin: number;
    valueMax: number;
    onStartResize: (event: React.MouseEvent | React.TouchEvent) => void;
    onStepResize?: (event: React.KeyboardEvent) => void;
    label?: string;
    children?: React.ReactNode;
    className?: string;
}
/** Shared resizer strip matching Blade `sheet-body.blade.php` edge handle & active hairline. */
export declare const SheetResizeHandle: React.ForwardRefExoticComponent<SheetResizeHandleProps & React.RefAttributes<HTMLDivElement>>;
export declare const Sheet: React.ForwardRefExoticComponent<SheetProps & React.RefAttributes<HTMLElement>>;
export declare const SheetHeader: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export declare const SheetTitle: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLHeadingElement> & React.RefAttributes<HTMLHeadingElement>>;
export declare const SheetDescription: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLParagraphElement> & React.RefAttributes<HTMLParagraphElement>>;
export declare const SheetContent: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export declare const SheetFooter: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export interface SheetHandleProps extends React.HTMLAttributes<HTMLDivElement> {
    children?: React.ReactNode;
    label?: string;
}
/** Custom in-sheet drag handle (default pill or custom SVG/children) bound to the parent Sheet resize controller. */
export declare const SheetHandle: React.ForwardRefExoticComponent<SheetHandleProps & React.RefAttributes<HTMLDivElement>>;
export declare const SheetClose: React.ForwardRefExoticComponent<React.ButtonHTMLAttributes<HTMLButtonElement> & React.RefAttributes<HTMLButtonElement>>;
