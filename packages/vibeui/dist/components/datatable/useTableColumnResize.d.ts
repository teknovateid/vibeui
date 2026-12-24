import * as React from 'react';
export interface TableColumnResizeLimits {
    minWidth?: number;
    maxWidth?: number;
    initialWidth?: number;
}
export interface UseTableColumnResizeOptions {
    tableRef: React.RefObject<HTMLTableElement | null>;
    enabled: boolean;
    columnKeys: string[];
    controlledWidths?: Record<string, number>;
    defaultWidths?: Record<string, number>;
    onWidthsChange?: (widths: Record<string, number>) => void;
    minWidth?: number;
    maxWidth?: number;
    columnLimits?: Record<string, TableColumnResizeLimits>;
    declaredWidths?: Record<string, number | string>;
    storageKey?: string;
    onAnnounce?: (message: string) => void;
}
export declare function useTableColumnResize({ tableRef, enabled, columnKeys, controlledWidths, defaultWidths, onWidthsChange, minWidth, maxWidth, columnLimits, declaredWidths, storageKey, onAnnounce, }: UseTableColumnResizeOptions): {
    widths: Record<string, number>;
    activeResizeKey: string | null;
    hasExplicitWidths: boolean;
    startResize: (key: string, colIndex: number, event: React.PointerEvent<HTMLElement>) => void;
    resetColumnWidth: (key: string) => void;
    resetAllWidths: () => void;
    handleResizeKeyDown: (key: string, colIndex: number, event: React.KeyboardEvent<HTMLElement>) => void;
};
