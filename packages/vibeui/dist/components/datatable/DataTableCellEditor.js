'use client';
import { useOptionalVibeToast } from "../Toast.js";
import { Editable } from "../Editable.js";
import { resolveColumnRawValue } from "./query-engine.js";
import "react";
import { jsx } from "react/jsx-runtime";
//#region src/components/datatable/DataTableCellEditor.tsx
function DataTableCellEditor({ row, column }) {
	const toast = useOptionalVibeToast();
	const cfg = typeof column.editable === "object" && column.editable !== null ? column.editable : {};
	const fieldName = cfg.name ?? column.key;
	const rawVal = resolveColumnRawValue(row, column);
	const resolvedValue = cfg.getValue ? cfg.getValue(row) : rawVal === null || rawVal === void 0 ? "" : String(rawVal);
	const options = typeof cfg.options === "function" ? cfg.options(row) : cfg.options ?? [];
	const isDisabled = typeof cfg.disabled === "function" ? cfg.disabled(row) : Boolean(cfg.disabled);
	return /* @__PURE__ */ jsx(Editable, {
		name: fieldName,
		type: cfg.type ?? "text",
		value: resolvedValue,
		options,
		native: cfg.native ?? false,
		searchable: cfg.searchable,
		clearable: cfg.clearable,
		variant: cfg.variant ?? "flush",
		size: cfg.size ?? "sm",
		block: cfg.block ?? false,
		actions: cfg.actions ?? false,
		saveOnBlur: cfg.saveOnBlur ?? true,
		placeholder: cfg.placeholder,
		emptyText: cfg.emptyText,
		disabled: isDisabled,
		formatDisplay: cfg.formatDisplay ? (val) => cfg.formatDisplay?.(val, row) : void 0,
		onSave: async (nextValue) => {
			await cfg.onSave?.(row, fieldName, nextValue);
			if (cfg.savedToast && toast) {
				const message = typeof cfg.savedToast === "function" ? cfg.savedToast(row, nextValue) : typeof cfg.savedToast === "string" ? cfg.savedToast : `Updated ${fieldName} to "${nextValue}"`;
				toast.success(message);
			}
		}
	});
}
//#endregion
export { DataTableCellEditor };
