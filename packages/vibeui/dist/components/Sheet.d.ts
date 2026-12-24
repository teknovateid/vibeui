import * as React from 'react';
import { type ResizableEdge } from '../hooks/useResizableSize';
export type SheetPosition = 'right' | 'left' | 'top' | 'bottom';
export type SheetSize = 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full' | number;
export type SheetVariant = 'default' | 'card' | 'muted' | 'sidebar';
export type SheetLayout = 'fixed' | 'absolute' | 'relative' | 'sticky';
export type SheetBehavior = 'collapsible' | 'static' | 'minify';
export type SheetAnimation = 'slide' | 'fade-up' | 'pop' | 'bounce' | 'shake' | 'pulse' | 'wobble' | 'auto' | 'none' | 'false' | boolean;
export declare function openSheet(id: string): void;
export declare function closeSheet(id?: string): void;
export declare function toggleSheet(id: string): void;
export declare function closeAllSheets(): void;
export interface SheetProps extends Omit<React.DialogHTMLAttributes<HTMLDialogElement>, 'title'> {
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
