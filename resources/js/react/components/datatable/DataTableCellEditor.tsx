import * as React from 'react';
import { Editable } from '../Editable';
import { useOptionalVibeToast } from '../Toast';
import { resolveColumnRawValue } from './query-engine';
import type { DataTableColumn, DataTableEditableConfig } from './types';

export interface DataTableCellEditorProps<T> {
    row: T;
    column: DataTableColumn<T>;
}

export function DataTableCellEditor<T>({ row, column }: DataTableCellEditorProps<T>) {
    const toast = useOptionalVibeToast();
    const cfg: DataTableEditableConfig<T> =
        typeof column.editable === 'object' && column.editable !== null ? column.editable : {};

    const fieldName = cfg.name ?? column.key;
    const rawVal = resolveColumnRawValue(row, column);
    const resolvedValue = cfg.getValue
        ? cfg.getValue(row)
        : rawVal === null || rawVal === undefined
          ? ''
          : String(rawVal);

    const options =
        typeof cfg.options === 'function'
            ? cfg.options(row)
            : (cfg.options ?? []);

    const isDisabled =
        typeof cfg.disabled === 'function' ? cfg.disabled(row) : Boolean(cfg.disabled);

    return (
        <Editable
            name={fieldName}
            type={cfg.type ?? 'text'}
            value={resolvedValue}
            options={options}
            native={cfg.native ?? false}
            searchable={cfg.searchable}
            clearable={cfg.clearable}
            variant={cfg.variant ?? 'flush'}
            size={cfg.size ?? 'sm'}
            block={cfg.block ?? false}
            actions={cfg.actions ?? false}
            saveOnBlur={cfg.saveOnBlur ?? true}
            placeholder={cfg.placeholder}
            emptyText={cfg.emptyText}
            disabled={isDisabled}
            formatDisplay={cfg.formatDisplay ? (val) => cfg.formatDisplay?.(val, row) : undefined}
            onSave={async (nextValue) => {
                await cfg.onSave?.(row, fieldName, nextValue);
                if (cfg.savedToast && toast) {
                    const message =
                        typeof cfg.savedToast === 'function'
                            ? cfg.savedToast(row, nextValue)
                            : typeof cfg.savedToast === 'string'
                              ? cfg.savedToast
                              : `Updated ${fieldName} to "${nextValue}"`;
                    toast.success(message);
                }
            }}
        />
    );
}
