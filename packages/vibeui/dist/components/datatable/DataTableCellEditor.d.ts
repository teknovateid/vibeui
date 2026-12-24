import * as React from 'react';
import type { DataTableColumn } from './types';
export interface DataTableCellEditorProps<T> {
    row: T;
    column: DataTableColumn<T>;
}
export declare function DataTableCellEditor<T>({ row, column }: DataTableCellEditorProps<T>): React.JSX.Element;
