import * as React from 'react';
export declare function DataTableLazySkeleton(): React.JSX.Element;
export declare function DataTableLoadingRows({ rowCount, columnCount, prefixCells, collapseCellClassName, }: {
    rowCount?: number;
    columnCount: number;
    prefixCells?: number;
    collapseCellClassName?: string;
}): React.JSX.Element;
