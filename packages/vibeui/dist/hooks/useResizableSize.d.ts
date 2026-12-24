import * as React from 'react';
export type ResizableEdge = 'left' | 'right' | 'top' | 'bottom';
export type ResizableBehavior = 'collapsible' | 'static' | 'minify';
export interface UseResizableSizeOptions {
    enabled: boolean;
    edge: ResizableEdge;
    size: number;
    onSizeChange: (nextSize: number) => void;
    minSize: number;
    maxSize: number;
    behavior?: ResizableBehavior;
    minifiedSize?: number;
    isMinified?: boolean;
    isCollapsed?: boolean;
    onMinifiedChange?: (minified: boolean) => void;
    onCollapsedChange?: (collapsed: boolean) => void;
    desktopOnly?: boolean;
}
/** Shared drag & keyboard resize controller matching Blade `vibeSheet` resize semantics. */
export declare function useResizableSize({ enabled, edge, size, onSizeChange, minSize, maxSize, behavior, minifiedSize, isMinified, isCollapsed, onMinifiedChange, onCollapsedChange, desktopOnly, }: UseResizableSizeOptions): {
    isResizing: boolean;
    isSnapping: boolean;
    startResize: (event: React.MouseEvent | React.TouchEvent) => void;
    stepResize: (event: React.KeyboardEvent) => void;
    minBound: number;
    maxBound: number;
};
