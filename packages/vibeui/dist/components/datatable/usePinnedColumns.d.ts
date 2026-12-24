import * as React from 'react';
export declare function syncPinnedColumnOffsets(tableEl: HTMLTableElement | null, hasPinnedClass?: string): void;
export declare function usePinnedColumns(tableRef: React.RefObject<HTMLTableElement | null>, options?: {
    hasPinnedClass?: string;
    deps?: unknown[];
}): void;
