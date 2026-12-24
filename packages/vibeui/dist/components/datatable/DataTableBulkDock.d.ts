import * as React from 'react';
import type { DataTableBulkAction, DataTableBulkActionHelpers, DataTableLabels } from './types';
export interface DataTableBulkDockProps<T> {
    visible: boolean;
    selectedKeys: string[];
    totalItemsCount: number;
    canSelectAllAcrossPages: boolean;
    selectAllAcrossPages: boolean;
    onSelectAllAcrossPages: () => void;
    onClearSelected: () => void;
    bulkActions: Array<DataTableBulkAction<T>>;
    bulkActionsAsDropdown: boolean;
    renderBulkActions?: (helpers: DataTableBulkActionHelpers<T>) => React.ReactNode;
    helpers: DataTableBulkActionHelpers<T>;
    onTriggerAction: (action: DataTableBulkAction<T>) => void;
    labels: Required<DataTableLabels>;
}
export declare function DataTableBulkDock<T>({ visible, selectedKeys, totalItemsCount, canSelectAllAcrossPages, selectAllAcrossPages, onSelectAllAcrossPages, onClearSelected, bulkActions, bulkActionsAsDropdown, renderBulkActions, helpers, onTriggerAction, labels, }: DataTableBulkDockProps<T>): React.JSX.Element | null;
