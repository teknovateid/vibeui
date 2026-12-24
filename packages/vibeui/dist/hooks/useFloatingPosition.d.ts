import * as React from 'react';
export interface UseFloatingPositionOptions {
    open: boolean;
    anchorRef: React.RefObject<HTMLElement | null>;
    floatingRef: React.RefObject<HTMLElement | null>;
    align?: 'start' | 'end' | 'center';
    placement?: 'auto' | 'top' | 'bottom';
    gap?: number;
    matchAnchorWidth?: boolean;
    /** Force fixed + top-layer positioning even without clipping ancestors (e.g. viewport collision flip). */
    forceViewportFixed?: boolean;
}
/**
 * Mirrors Blade's dropdown/select clipping-ancestor detection and Top Layer
 * `popover="manual"` escape so menus/selects/date-pickers inside `overflow-x-auto`
 * DataTables, Modals, and Sheets never clip and auto-flip cleanly near viewport edges.
 */
export declare function useFloatingPosition({ open, anchorRef, floatingRef, align, placement, gap, matchAnchorWidth, forceViewportFixed, }: UseFloatingPositionOptions): {
    flippedUp: boolean;
    updatePosition: () => void;
};
