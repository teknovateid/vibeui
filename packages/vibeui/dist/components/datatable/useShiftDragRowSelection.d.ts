import * as React from 'react';
export interface ComputeDragRangeOptions {
    orderedKeys: string[];
    anchorKey: string;
    targetKey: string;
    baseKeys: Set<string>;
    selectMode: boolean;
    selectableKeys?: Set<string>;
}
export interface ComputeDragRangeResult {
    nextKeys: string[];
    rangeKeys: string[];
    deselectedAny: boolean;
}
/**
 * Pure inclusive range computation for Shift+Drag marquee row selection.
 * Mirrors resources/js/vibe/core.js attachShiftDragRowSelection semantics so
 * backtracking while dragging reverts previously painted rows cleanly.
 */
export declare function computeDragRangeSelection({ orderedKeys, anchorKey, targetKey, baseKeys, selectMode, selectableKeys, }: ComputeDragRangeOptions): ComputeDragRangeResult;
export interface UseShiftDragRowSelectionOptions {
    tableRef: React.RefObject<HTMLTableElement | null>;
    enabled: boolean;
    escapeEnabled: boolean;
    orderedKeys: string[];
    selectableKeys: Set<string>;
    selectedKeys: string[];
    selectedTotalCount: number;
    onCommitSelection: (nextKeys: string[], meta: {
        selectMode: boolean;
        deselectedAny: boolean;
    }) => void;
    onRequestEscapeConfirm: (count: number) => void;
    formatDragLabel: (selectMode: boolean, rangeCount: number) => string;
}
/**
 * Coordinates Shift+Click single-row toggle, zero-re-render Shift+Drag marquee
 * row selection (with 55ms/2px cursor pill, cached row DOM handles, O(1) hover
 * lookup + binary fallback, smooth ancestor/horizontal auto-scroll), and global
 * Escape-to-unselect confirmation matching resources/js/vibe/core.js.
 */
export declare function useShiftDragRowSelection({ tableRef, enabled, escapeEnabled, orderedKeys, selectableKeys, selectedKeys, selectedTotalCount, onCommitSelection, onRequestEscapeConfirm, formatDragLabel, }: UseShiftDragRowSelectionOptions): {};
