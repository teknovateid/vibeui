'use client';
import { cn } from "../lib/cn.js";
import { useOptionalVibeAlert } from "../lib/alert-context.js";
import { Button } from "./Button.js";
import { Empty } from "./Empty.js";
import { animateTableBody } from "../lib/motion-engine.js";
import "../lib/motion.js";
import { Checkbox } from "./Checkbox.js";
import { Modal } from "./Modal.js";
import "./Alert.js";
import { useShiftDragRowSelection } from "./datatable/useShiftDragRowSelection.js";
import { usePinnedColumns } from "./datatable/usePinnedColumns.js";
import { useTableColumnResize } from "./datatable/useTableColumnResize.js";
import { Dropdown, DropdownItem, DropdownLabel, DropdownMenu, DropdownSeparator, DropdownTrigger, handleMenuKeyDown } from "./Dropdown.js";
import { DataTableBulkDock } from "./datatable/DataTableBulkDock.js";
import { filterAndSortDataTableRows, getDefaultFilterValues, resolveColumnRawValue } from "./datatable/query-engine.js";
import { DataTableCellEditor } from "./datatable/DataTableCellEditor.js";
import { DataTablePagination } from "./datatable/DataTablePagination.js";
import { DataTableLazySkeleton, DataTableLoadingRows } from "./datatable/DataTableSkeleton.js";
import { DataTableToolbar } from "./datatable/DataTableToolbar.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { createPortal } from "react-dom";
//#region src/components/DataTable.tsx
var DEFAULT_LABELS = {
	searchPlaceholder: "Search...",
	clearSearch: "Clear search",
	filters: "Filters",
	resetFilter: "Reset Filter",
	resetAllFilters: "Reset All",
	columns: "Columns",
	allColumns: "All Columns",
	allRows: "All",
	reorder: "Reorder",
	saveOrder: "Save Order",
	cancelReorder: "Cancel",
	selectedCount: "selected",
	selectPageOrAll: "Select this page or all data",
	selectThisPage: "Select this page",
	selectAll: "Select all",
	clearSelected: "Clear",
	deselectAll: "Deselect all",
	bulkActions: "Bulk Actions",
	loading: "Loading data...",
	emptyTitle: "No records found.",
	emptyDescription: "Try adjusting your search terms or filters to find what you are looking for.",
	showing: "Showing",
	to: "to",
	of: "of",
	results: "results",
	previous: "Previous",
	next: "Next",
	toggleDetails: "Toggle row details",
	dragSelecting: "Selecting :count rows",
	dragDeselecting: "Deselecting :count rows",
	confirmUnselectTitle: "Deselect Data?",
	confirmUnselectMessage: "Are you sure you want to clear :count selected items?",
	confirmUnselectConfirm: "Deselect",
	confirmUnselectCancel: "Cancel",
	confirmDeleteTitle: "Confirm Action",
	confirmDeleteMessage: "Are you sure you want to continue with this action?",
	confirmDeleteConfirm: "Confirm",
	confirmDeleteCancel: "Cancel",
	density: "Density",
	densityCompact: "Compact",
	densityDefault: "Default",
	densityRelaxed: "Relaxed",
	reorderColumns: "Reorder columns",
	resetColumns: "Reset",
	resizeColumn: "Resize column :name",
	moveColumnLeft: "Move column earlier",
	moveColumnRight: "Move column later",
	moveRowUp: "Move row up",
	moveRowDown: "Move row down"
};
function readDtStoredJson(storageKey, suffix) {
	if (!storageKey || typeof window === "undefined") return null;
	try {
		const raw = window.localStorage.getItem(`${storageKey}:${suffix}`);
		return raw ? JSON.parse(raw) : null;
	} catch {
		return null;
	}
}
function writeDtStoredJson(storageKey, suffix, value) {
	if (!storageKey || typeof window === "undefined") return;
	try {
		if (value === null || value === void 0 || Array.isArray(value) && value.length === 0) window.localStorage.removeItem(`${storageKey}:${suffix}`);
		else window.localStorage.setItem(`${storageKey}:${suffix}`, JSON.stringify(value));
	} catch {}
}
var BORDERED_CLASSES = "border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border";
var CONTEXT_WIDTH_MAP = {
	"44": "w-44",
	"48": "w-48",
	"52": "w-52",
	"56": "w-56",
	"64": "w-64",
	"72": "w-72"
};
function isSafeNavigationUrl(url) {
	if (!url) return false;
	const trimmed = url.trim();
	if (!trimmed) return false;
	if (trimmed.startsWith("/") && !trimmed.startsWith("//")) return true;
	try {
		const parsed = new URL(trimmed);
		return parsed.protocol === "http:" || parsed.protocol === "https:";
	} catch {
		return false;
	}
}
function getCollapseHideClass(mode) {
	if (mode === "always") return "hidden";
	if (mode === "tablet") return "hidden lg:table-cell";
	if (mode === "mobile") return "hidden md:table-cell";
	return "";
}
function getCollapsedDrawerItemClass(mode) {
	if (mode === "always") return "block";
	if (mode === "tablet") return "block lg:hidden";
	if (mode === "mobile") return "block md:hidden";
	return "hidden";
}
function getAlignClass(align) {
	if (align === "center") return "text-center";
	if (align === "right") return "text-right";
	return "text-left";
}
function normalizeConfirmConfig(confirm, labels, defaultDestructive = false) {
	if (!confirm) return null;
	if (confirm === true) return {
		title: labels.confirmDeleteTitle,
		message: labels.confirmDeleteMessage,
		confirmText: labels.confirmDeleteConfirm,
		cancelText: labels.confirmDeleteCancel,
		destructive: true
	};
	if (typeof confirm === "string") return {
		title: labels.confirmDeleteTitle,
		message: confirm,
		confirmText: labels.confirmDeleteConfirm,
		cancelText: labels.confirmDeleteCancel,
		destructive: defaultDestructive
	};
	return {
		title: confirm.title ?? labels.confirmDeleteTitle,
		message: confirm.message ?? labels.confirmDeleteMessage,
		confirmText: confirm.confirmText ?? labels.confirmDeleteConfirm,
		cancelText: confirm.cancelText ?? labels.confirmDeleteCancel,
		destructive: confirm.destructive ?? defaultDestructive,
		confirmVariant: confirm.confirmVariant
	};
}
var MemoDataTableToolbar = React$1.memo(DataTableToolbar);
var MemoDataTablePagination = React$1.memo(DataTablePagination);
var MemoDataTableRow = React$1.memo(function DataTableRowInner({ row, rowIndex, rowCount, rowPk, tableId, isChecked, isExpanded, rowSelectable, reordering, isDragSource, isDropTop, isDropBottom, hasBulkActions, hasLeftPinned, hasCollapsedCols, collapsibleCols, displayedColumns, collapseToggleCellBreakpoint, totalColSpan, rowClickable, safeHref, hasContextMenu, trClassName, tdClassName, toggleDetailsLabel, onToggleRowSelection, onToggleRowExpand, onCellRowClick, onContextRow, onMoveRow, onDragStartRow, onDragOverRow, onDropRow, onDragEndRow }) {
	const customTr = typeof trClassName === "function" ? trClassName(row, rowIndex) : trClassName;
	return /* @__PURE__ */ jsxs(React$1.Fragment, { children: [/* @__PURE__ */ jsxs("tr", {
		"data-row-pk": rowPk,
		"aria-selected": hasBulkActions ? isChecked : void 0,
		draggable: reordering,
		onDragStart: () => reordering && onDragStartRow(rowIndex),
		onDragOver: (e) => {
			if (!reordering) return;
			e.preventDefault();
			onDragOverRow(e, rowIndex);
		},
		onDrop: (e) => {
			if (!reordering) return;
			e.preventDefault();
			onDropRow(rowIndex);
		},
		onDragEnd: onDragEndRow,
		onContextMenu: (e) => onContextRow(e, row),
		className: cn("transition-colors hover:bg-table-row-hover", isChecked && "is-selected", rowClickable && "cursor-pointer", hasContextMenu && "cursor-context-menu", isDragSource && "vibe-datatable-dragging", isDropTop && "vibe-datatable-highlight-top", isDropBottom && "vibe-datatable-highlight-bottom", customTr),
		children: [
			reordering ? /* @__PURE__ */ jsx("td", {
				className: "px-2 py-2.5 text-center align-middle whitespace-nowrap",
				children: /* @__PURE__ */ jsxs("div", {
					className: "inline-flex items-center gap-0.5 text-muted-foreground",
					children: [
						/* @__PURE__ */ jsx("span", {
							className: "cursor-grab active:cursor-grabbing p-1",
							"aria-hidden": "true",
							title: "Drag to reorder",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-4",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.75",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: /* @__PURE__ */ jsx("path", { d: "M9 5h.01M9 12h.01M9 19h.01M15 5h.01M15 12h.01M15 19h.01" })
							})
						}),
						/* @__PURE__ */ jsx("button", {
							type: "button",
							disabled: rowIndex === 0,
							onClick: () => onMoveRow(rowIndex, rowIndex - 1),
							"aria-label": `Move row ${rowIndex + 1} up`,
							className: "p-0.5 rounded hover:bg-muted hover:text-foreground disabled:opacity-30 cursor-pointer",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "2",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "M18 15l-6-6-6 6" })
							})
						}),
						/* @__PURE__ */ jsx("button", {
							type: "button",
							disabled: rowIndex === rowCount - 1,
							onClick: () => onMoveRow(rowIndex, rowIndex + 1),
							"aria-label": `Move row ${rowIndex + 1} down`,
							className: "p-0.5 rounded hover:bg-muted hover:text-foreground disabled:opacity-30 cursor-pointer",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "2",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "M6 9l6 6 6-6" })
							})
						})
					]
				})
			}) : null,
			hasBulkActions ? /* @__PURE__ */ jsx("td", {
				"data-vibe-pin": hasLeftPinned ? "left" : void 0,
				className: cn("vibe-datatable-bulk-cell w-14 min-w-14 px-2 py-3.5 text-center align-middle text-foreground select-none", hasLeftPinned && "vibe-table-pin-left"),
				children: rowSelectable ? /* @__PURE__ */ jsx("div", {
					className: "flex items-center justify-center",
					children: /* @__PURE__ */ jsx("div", {
						className: "vibe-checkbox inline-flex items-center justify-center",
						children: /* @__PURE__ */ jsxs("label", {
							className: "relative flex items-center justify-center shrink-0 size-4 cursor-pointer select-none",
							children: [/* @__PURE__ */ jsx("input", {
								type: "checkbox",
								value: rowPk,
								checked: isChecked,
								"aria-label": `Select row ${rowPk}`,
								onChange: (event) => onToggleRowSelection(rowPk, event.currentTarget.checked),
								className: "peer absolute inset-0 opacity-0 w-full h-full cursor-pointer z-10 m-0 appearance-none"
							}), /* @__PURE__ */ jsx("div", {
								className: "vibe-checkbox-box relative size-4 rounded-sm border border-input dark:border-foreground/30 hover:border-foreground/50 bg-transparent text-primary-foreground peer-checked:bg-primary peer-checked:border-primary transition-colors duration-150 flex items-center justify-center shadow-2xs pointer-events-none peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-1 peer-focus-visible:ring-offset-background peer-checked:[&_.check-icon]:opacity-100 peer-checked:[&_.check-icon]:scale-100",
								children: /* @__PURE__ */ jsx("svg", {
									className: "check-icon size-3 stroke-2 pointer-events-none fill-none stroke-current shrink-0 absolute inset-0 m-auto opacity-0 scale-75 transition-all duration-100 ease-out",
									viewBox: "0 0 24 24",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", { d: "M4 12l5 5L20 7" })
								})
							})]
						})
					})
				}) : null
			}) : null,
			hasCollapsedCols ? /* @__PURE__ */ jsx("td", {
				className: cn("w-12 min-w-12 px-2 py-2.5 text-center align-middle", collapseToggleCellBreakpoint),
				children: /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: () => onToggleRowExpand(rowPk),
					"aria-expanded": isExpanded,
					"aria-controls": `${tableId}-collapsed-${rowPk}`,
					"aria-label": toggleDetailsLabel,
					title: toggleDetailsLabel,
					className: "vibe-datatable-collapse-btn inline-flex size-7 items-center justify-center rounded-md border border-border/80 bg-secondary/60 text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer",
					children: /* @__PURE__ */ jsx("svg", {
						className: cn("size-3.5 transition-transform duration-150", isExpanded && "rotate-90 text-foreground"),
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "2",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "m9 18 6-6-6-6" })
					})
				})
			}) : null,
			displayedColumns.map((col, colIndex) => {
				const isEditable = Boolean(col.editable);
				const editableType = typeof col.editable === "object" ? col.editable.type : "text";
				const customTd = typeof tdClassName === "function" ? tdClassName(col, row) : tdClassName;
				const perCellClass = typeof col.cellClassName === "function" ? col.cellClassName(row, rowIndex) : col.cellClassName;
				let content;
				if (isEditable) content = /* @__PURE__ */ jsx(DataTableCellEditor, {
					row,
					column: col
				});
				else if (col.render) content = col.render(row, rowIndex, colIndex);
				else {
					const raw = resolveColumnRawValue(row, col);
					content = raw === null || raw === void 0 ? "" : String(raw);
				}
				const canClickCell = rowClickable && !isEditable && col.clickable !== false;
				return /* @__PURE__ */ jsx("td", {
					onClick: (e) => {
						if (!canClickCell || e.shiftKey) return;
						if (e.target?.closest("a[href], button, input, select, textarea, label, [role=\"button\"], .vibe-editable-editor, .vibe-editable-trigger")) return;
						onCellRowClick(row, rowIndex, safeHref);
					},
					"data-vibe-pin": col.pin,
					className: cn(isEditable ? cn("py-2 px-3 align-middle text-sm text-foreground", editableType === "textarea" ? "whitespace-normal" : "whitespace-nowrap") : "py-3.5 px-4 align-middle text-foreground whitespace-nowrap", getAlignClass(col.align), getCollapseHideClass(col.collapse), col.pin && `vibe-table-pin-${col.pin}`, customTd, perCellClass),
					children: content
				}, `${rowPk}-${col.key}`);
			})
		]
	}), hasCollapsedCols && isExpanded ? /* @__PURE__ */ jsx("tr", {
		id: `${tableId}-collapsed-${rowPk}`,
		className: "vibe-datatable-collapsed-row bg-muted/30 dark:bg-muted/20 text-foreground transition-colors",
		children: /* @__PURE__ */ jsx("td", {
			colSpan: totalColSpan,
			className: "px-4 py-3.5 sm:px-6 text-left align-top",
			children: /* @__PURE__ */ jsx("dl", {
				className: "grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-3",
				children: collapsibleCols.map((col, cIdx) => {
					const valueNode = col.editable ? /* @__PURE__ */ jsx(DataTableCellEditor, {
						row,
						column: col
					}) : col.render ? col.render(row, rowIndex, cIdx) : String(resolveColumnRawValue(row, col) ?? "");
					return /* @__PURE__ */ jsxs("div", {
						className: cn("min-w-0", getCollapsedDrawerItemClass(col.collapse)),
						children: [/* @__PURE__ */ jsx("dt", {
							className: "text-[11px] font-semibold uppercase tracking-wider text-muted-foreground",
							children: col.title
						}), /* @__PURE__ */ jsx("dd", {
							className: "mt-0.5 text-sm text-foreground whitespace-normal wrap-break-word",
							children: valueNode
						})]
					}, `${rowPk}-drawer-${col.key}`);
				})
			})
		})
	}) : null] });
});
function DataTable({ rows, columns, primaryKey = "id", getRowKey, caption, mode = "client", totalItems: externalTotalItems, variant = "default", bordered = false, striped = false, zebra = false, lazy = false, placeholder, loading = false, loadingPlaceholder, searchable = true, search: controlledSearch, defaultSearch = "", onSearchChange, searchDebounce = 350, searchPlaceholder, columnSearch: controlledColumnSearch, defaultColumnSearch = {}, onColumnSearchChange, filters = [], filterLayout = "popover", defaultFiltersOpen = false, filterValues: controlledFilterValues, defaultFilterValues, onFiltersChange, showFilterPills = true, showSortPills = false, sorts: controlledSorts, defaultSort, onSortChange, multiSort = false, columnSelect = true, visibleColumns: controlledVisibleColumns, defaultVisibleColumns, onVisibleColumnsChange, columnSelectHiddenOn = null, collapsibleColumns = true, secondaryHeader = false, footer = false, useHeaderAsFooter = false, stickyHeader = false, stickyFooter = false, maxHeight, bulkActions = [], bulkActionsAsDropdown = false, hideBulkActionsWhenEmpty = true, renderBulkActions, selectedKeys: controlledSelectedKeys, defaultSelectedKeys = [], onSelectionChange, selectAllOnInit = false, selectAllAcrossPages: controlledSelectAllAcrossPages, onSelectAllAcrossPagesChange, isRowSelectable, dragSelect, reorderable = false, onReorder, resizableColumns = false, minColumnWidth = 64, columnWidths: controlledColumnWidths, defaultColumnWidths, onColumnWidthsChange, reorderableColumns = false, columnOrder: controlledColumnOrder, defaultColumnOrder, onColumnOrderChange, density: controlledDensity, defaultDensity = "default", onDensityChange, showDensityToggle = false, storageKey, contextMenu, contextMenuItems, contextMenuWidth = "48", closeContextMenuOnClick = true, onRowClick, rowHref, rowTarget = "_self", pagination = true, paginationMethod = "standard", page: controlledPage, defaultPage = 1, onPageChange, perPage: controlledPerPage, defaultPerPage = 10, onPerPageChange, perPageOptions = [
	10,
	25,
	50,
	100
], showPerPage = true, showPaginationDetails = true, onStateChange, keyboardShortcuts = true, animation = true, emptyTitle, emptyDescription, emptyIcon, emptyActions, emptyState, slots, labels: customLabels, className, wrapperClassName, tableClassName, theadClassName, tbodyClassName, trClassName, thClassName, tdClassName }) {
	const tableId = `vibe-dt-${React$1.useId().replace(/:/g, "")}`;
	const labels = React$1.useMemo(() => ({
		...DEFAULT_LABELS,
		...customLabels,
		...searchPlaceholder ? { searchPlaceholder } : {},
		...emptyTitle ? { emptyTitle } : {},
		...emptyDescription ? { emptyDescription } : {}
	}), [
		customLabels,
		emptyDescription,
		emptyTitle,
		searchPlaceholder
	]);
	const optionalAlert = useOptionalVibeAlert();
	const rootRef = React$1.useRef(null);
	const tableRef = React$1.useRef(null);
	const tbodyRef = React$1.useRef(null);
	const lazySentinelRef = React$1.useRef(null);
	const contextMenuRef = React$1.useRef(null);
	const masterCheckboxRef = React$1.useRef(null);
	const [statusAnnouncement, setStatusAnnouncement] = React$1.useState("");
	const [lazyMounted, setLazyMounted] = React$1.useState(!lazy);
	React$1.useEffect(() => {
		if (lazyMounted || !lazy) return;
		if (typeof window === "undefined" || typeof IntersectionObserver === "undefined") {
			setLazyMounted(true);
			return;
		}
		const el = lazySentinelRef.current;
		if (!el) {
			setLazyMounted(true);
			return;
		}
		const observer = new IntersectionObserver((entries) => {
			if (entries.some((e) => e.isIntersecting)) {
				setLazyMounted(true);
				observer.disconnect();
			}
		}, { rootMargin: "160px" });
		observer.observe(el);
		return () => observer.disconnect();
	}, [lazy, lazyMounted]);
	const resolveRowPk = React$1.useCallback((row, index) => {
		if (getRowKey) return String(getRowKey(row, index));
		if (row !== null && typeof row === "object" && primaryKey in row) {
			const raw = row[primaryKey];
			if (raw !== null && raw !== void 0) return String(raw);
		}
		return String(index);
	}, [getRowKey, primaryKey]);
	const [uncontrolledSearch, setUncontrolledSearch] = React$1.useState(defaultSearch);
	const activeSearch = controlledSearch !== void 0 ? controlledSearch : uncontrolledSearch;
	const [searchInput, setSearchInput] = React$1.useState(activeSearch);
	const lastCommittedSearchRef = React$1.useRef(activeSearch);
	React$1.useEffect(() => {
		if (activeSearch !== lastCommittedSearchRef.current) {
			lastCommittedSearchRef.current = activeSearch;
			setSearchInput(activeSearch);
		}
	}, [activeSearch]);
	const [uncontrolledColSearch, setUncontrolledColSearch] = React$1.useState(defaultColumnSearch);
	const activeColumnSearch = controlledColumnSearch !== void 0 ? controlledColumnSearch : uncontrolledColSearch;
	const [colSearchInputs, setColSearchInputs] = React$1.useState(activeColumnSearch);
	const colSearchTimersRef = React$1.useRef({});
	const hoveredRef = React$1.useRef(false);
	React$1.useEffect(() => {
		setColSearchInputs(activeColumnSearch);
	}, [activeColumnSearch]);
	React$1.useEffect(() => {
		return () => {
			Object.values(colSearchTimersRef.current).forEach((id) => window.clearTimeout(id));
		};
	}, []);
	const initialFilterDefaults = React$1.useMemo(() => ({
		...getDefaultFilterValues(filters),
		...defaultFilterValues
	}), [defaultFilterValues, filters]);
	const [uncontrolledFilters, setUncontrolledFilters] = React$1.useState(initialFilterDefaults);
	const activeFilterValues = controlledFilterValues !== void 0 ? controlledFilterValues : uncontrolledFilters;
	const normalizedDefaultSort = React$1.useMemo(() => {
		if (!defaultSort) return [];
		return Array.isArray(defaultSort) ? defaultSort : [defaultSort];
	}, [defaultSort]);
	const [uncontrolledSorts, setUncontrolledSorts] = React$1.useState(normalizedDefaultSort);
	const activeSorts = controlledSorts !== void 0 ? controlledSorts : uncontrolledSorts;
	const [uncontrolledPage, setUncontrolledPage] = React$1.useState(defaultPage);
	const activePage = controlledPage !== void 0 ? controlledPage : uncontrolledPage;
	const prevAnimPageRef = React$1.useRef(activePage);
	React$1.useLayoutEffect(() => {
		if (!animation || !lazyMounted) return;
		const tbody = tbodyRef.current;
		if (!tbody) return;
		if (prevAnimPageRef.current !== activePage) {
			prevAnimPageRef.current = activePage;
			animateTableBody(tbody, { force: true });
			return;
		}
		animateTableBody(tbody);
	}, [
		activePage,
		animation,
		lazyMounted
	]);
	const [uncontrolledPerPage, setUncontrolledPerPage] = React$1.useState(defaultPerPage);
	const activePerPage = controlledPerPage !== void 0 ? controlledPerPage : uncontrolledPerPage;
	const allDefaultVisibleKeys = React$1.useMemo(() => defaultVisibleColumns ?? columns.filter((c) => !c.hide).map((c) => c.key), [columns, defaultVisibleColumns]);
	const [uncontrolledVisibleCols, setUncontrolledVisibleCols] = React$1.useState(allDefaultVisibleKeys);
	const activeVisibleColumns = controlledVisibleColumns !== void 0 ? controlledVisibleColumns : uncontrolledVisibleCols;
	const initialSelectedList = React$1.useMemo(() => {
		if (selectAllOnInit) return rows.filter((r) => isRowSelectable ? isRowSelectable(r) : true).map((r, i) => resolveRowPk(r, i));
		return defaultSelectedKeys;
	}, [
		defaultSelectedKeys,
		isRowSelectable,
		resolveRowPk,
		rows,
		selectAllOnInit
	]);
	const [uncontrolledSelected, setUncontrolledSelected] = React$1.useState(initialSelectedList);
	const activeSelectedKeys = controlledSelectedKeys !== void 0 ? controlledSelectedKeys : uncontrolledSelected;
	const [uncontrolledSelectAll, setUncontrolledSelectAll] = React$1.useState(selectAllOnInit);
	const activeSelectAllAcrossPages = controlledSelectAllAcrossPages !== void 0 ? controlledSelectAllAcrossPages : uncontrolledSelectAll;
	const [reordering, setReordering] = React$1.useState(false);
	const [draftOrderRows, setDraftOrderRows] = React$1.useState(rows);
	const [dragSourceIdx, setDragSourceIdx] = React$1.useState(null);
	const [dragTargetInfo, setDragTargetInfo] = React$1.useState(null);
	const [uncontrolledColumnOrder, setUncontrolledColumnOrder] = React$1.useState(() => {
		const stored = readDtStoredJson(storageKey, "colOrder");
		if (Array.isArray(stored) && stored.length > 0) return stored;
		return defaultColumnOrder ?? [];
	});
	const rawColumnOrder = controlledColumnOrder ?? uncontrolledColumnOrder;
	const [uncontrolledDensity, setUncontrolledDensity] = React$1.useState(() => {
		const stored = readDtStoredJson(storageKey, "density");
		if (stored === "compact" || stored === "default" || stored === "relaxed") return stored;
		return defaultDensity;
	});
	const activeDensity = controlledDensity ?? uncontrolledDensity;
	const orderedColumns = React$1.useMemo(() => {
		if (!reorderableColumns && rawColumnOrder.length === 0) return columns;
		const orderKeys = rawColumnOrder.filter((k) => columns.some((c) => c.key === k));
		const missing = columns.filter((c) => !orderKeys.includes(c.key)).map((c) => c.key);
		const fullOrder = [...orderKeys, ...missing];
		const byKey = new Map(columns.map((c) => [c.key, c]));
		return fullOrder.map((k) => byKey.get(k)).filter(Boolean);
	}, [
		columns,
		rawColumnOrder,
		reorderableColumns
	]);
	React$1.useEffect(() => {
		if (!reordering) setDraftOrderRows(rows);
	}, [reordering, rows]);
	const [expandedKeys, setExpandedKeys] = React$1.useState(() => /* @__PURE__ */ new Set());
	const [contextMenuState, setContextMenuState] = React$1.useState(null);
	const [confirmModalState, setConfirmModalState] = React$1.useState({
		open: false,
		config: {}
	});
	const requestConfirm = React$1.useCallback((rawConfig) => {
		if (optionalAlert) return optionalAlert.confirm({
			title: rawConfig.title ?? labels.confirmDeleteTitle,
			message: rawConfig.message ?? labels.confirmDeleteMessage,
			confirmText: rawConfig.confirmText ?? labels.confirmDeleteConfirm,
			cancelText: rawConfig.cancelText ?? labels.confirmDeleteCancel,
			destructive: rawConfig.destructive,
			confirmVariant: rawConfig.confirmVariant
		});
		return new Promise((resolve) => {
			setConfirmModalState({
				open: true,
				config: rawConfig,
				resolve
			});
		});
	}, [
		labels.confirmDeleteCancel,
		labels.confirmDeleteConfirm,
		labels.confirmDeleteMessage,
		labels.confirmDeleteTitle,
		optionalAlert
	]);
	const settleFallbackConfirm = (ok) => {
		setConfirmModalState((prev) => {
			prev.resolve?.(ok);
			return {
				open: false,
				config: {},
				resolve: void 0
			};
		});
	};
	const emitStateChange = React$1.useCallback((partial) => {
		onStateChange?.({
			search: partial.search ?? activeSearch,
			columnSearch: partial.columnSearch ?? activeColumnSearch,
			filters: partial.filters ?? activeFilterValues,
			sorts: partial.sorts ?? activeSorts,
			page: partial.page ?? activePage,
			perPage: partial.perPage ?? activePerPage,
			visibleColumns: partial.visibleColumns ?? activeVisibleColumns,
			columnOrder: partial.columnOrder ?? rawColumnOrder,
			columnWidths: partial.columnWidths,
			density: partial.density ?? activeDensity
		});
	}, [
		activeColumnSearch,
		activeDensity,
		activeFilterValues,
		activePage,
		activePerPage,
		activeSearch,
		activeSorts,
		activeVisibleColumns,
		onStateChange,
		rawColumnOrder
	]);
	const handleDensityChange = React$1.useCallback((next) => {
		if (controlledDensity === void 0) setUncontrolledDensity(next);
		writeDtStoredJson(storageKey, "density", next);
		onDensityChange?.(next);
		emitStateChange({ density: next });
		setStatusAnnouncement(`${labels.density}: ${next}`);
	}, [
		controlledDensity,
		emitStateChange,
		labels.density,
		onDensityChange,
		storageKey
	]);
	const commitColumnOrder = React$1.useCallback((nextOrder) => {
		if (controlledColumnOrder === void 0) setUncontrolledColumnOrder(nextOrder);
		writeDtStoredJson(storageKey, "colOrder", nextOrder);
		onColumnOrderChange?.(nextOrder);
		emitStateChange({ columnOrder: nextOrder });
	}, [
		controlledColumnOrder,
		emitStateChange,
		onColumnOrderChange,
		storageKey
	]);
	const handleMoveColumn = React$1.useCallback((key, direction) => {
		const currentKeys = orderedColumns.map((c) => c.key);
		const selectableKeys = orderedColumns.filter((c) => !c.excludeFromColumnSelect && c.reorderable !== false).map((c) => c.key);
		const pos = selectableKeys.indexOf(key);
		const targetPos = pos + direction;
		if (pos < 0 || targetPos < 0 || targetPos >= selectableKeys.length) return;
		const neighborKey = selectableKeys[targetPos];
		const idxA = currentKeys.indexOf(key);
		const idxB = currentKeys.indexOf(neighborKey);
		if (idxA < 0 || idxB < 0) return;
		const next = [...currentKeys];
		const [moved] = next.splice(idxA, 1);
		next.splice(idxB, 0, moved);
		commitColumnOrder(next);
		setStatusAnnouncement(`Column ${key} moved`);
	}, [commitColumnOrder, orderedColumns]);
	const setPageSafe = React$1.useCallback((nextPage) => {
		if (controlledPage === void 0) setUncontrolledPage(nextPage);
		onPageChange?.(nextPage);
		emitStateChange({ page: nextPage });
	}, [
		controlledPage,
		emitStateChange,
		onPageChange
	]);
	const commitSearch = React$1.useCallback((nextSearch) => {
		if (nextSearch === activeSearch) return;
		lastCommittedSearchRef.current = nextSearch;
		if (controlledSearch === void 0) setUncontrolledSearch(nextSearch);
		onSearchChange?.(nextSearch);
		if (controlledPage === void 0) setUncontrolledPage(1);
		onPageChange?.(1);
		emitStateChange({
			search: nextSearch,
			page: 1
		});
	}, [
		activeSearch,
		controlledPage,
		controlledSearch,
		emitStateChange,
		onPageChange,
		onSearchChange
	]);
	React$1.useEffect(() => {
		if (searchInput === "") {
			commitSearch("");
			return;
		}
		const timer = window.setTimeout(() => {
			commitSearch(searchInput);
		}, Math.max(0, searchDebounce));
		return () => window.clearTimeout(timer);
	}, [
		commitSearch,
		searchDebounce,
		searchInput
	]);
	const commitColumnSearchValue = React$1.useCallback((key, value) => {
		const next = {
			...activeColumnSearch,
			[key]: value
		};
		if (controlledColumnSearch === void 0) setUncontrolledColSearch(next);
		onColumnSearchChange?.(next);
		if (controlledPage === void 0) setUncontrolledPage(1);
		onPageChange?.(1);
		emitStateChange({
			columnSearch: next,
			page: 1
		});
	}, [
		activeColumnSearch,
		controlledColumnSearch,
		controlledPage,
		emitStateChange,
		onColumnSearchChange,
		onPageChange
	]);
	const handleColumnSearchChange = React$1.useCallback((key, value) => {
		setColSearchInputs((prev) => ({
			...prev,
			[key]: value
		}));
		if (colSearchTimersRef.current[key]) window.clearTimeout(colSearchTimersRef.current[key]);
		if (value === "") {
			commitColumnSearchValue(key, "");
			return;
		}
		colSearchTimersRef.current[key] = window.setTimeout(() => {
			delete colSearchTimersRef.current[key];
			commitColumnSearchValue(key, value);
		}, 300);
	}, [commitColumnSearchValue]);
	const handleClearColumnSearch = React$1.useCallback((key) => {
		if (key && colSearchTimersRef.current[key]) {
			window.clearTimeout(colSearchTimersRef.current[key]);
			delete colSearchTimersRef.current[key];
		} else if (!key) {
			Object.values(colSearchTimersRef.current).forEach((id) => window.clearTimeout(id));
			colSearchTimersRef.current = {};
		}
		const next = key ? {
			...activeColumnSearch,
			[key]: ""
		} : {};
		setColSearchInputs(next);
		if (controlledColumnSearch === void 0) setUncontrolledColSearch(next);
		onColumnSearchChange?.(next);
		if (controlledPage === void 0) setUncontrolledPage(1);
		onPageChange?.(1);
		emitStateChange({
			columnSearch: next,
			page: 1
		});
	}, [
		activeColumnSearch,
		controlledColumnSearch,
		controlledPage,
		emitStateChange,
		onColumnSearchChange,
		onPageChange
	]);
	const handleFilterChange = React$1.useCallback((key, value) => {
		const next = {
			...activeFilterValues,
			[key]: value
		};
		if (controlledFilterValues === void 0) setUncontrolledFilters(next);
		onFiltersChange?.(next);
		if (controlledPage === void 0) setUncontrolledPage(1);
		onPageChange?.(1);
		emitStateChange({
			filters: next,
			page: 1
		});
	}, [
		activeFilterValues,
		controlledFilterValues,
		controlledPage,
		emitStateChange,
		onFiltersChange,
		onPageChange
	]);
	const handleResetFilter = React$1.useCallback((key) => {
		const def = initialFilterDefaults[key];
		handleFilterChange(key, def);
	}, [handleFilterChange, initialFilterDefaults]);
	const handleResetAllFilters = React$1.useCallback(() => {
		const defaults = { ...initialFilterDefaults };
		if (controlledFilterValues === void 0) setUncontrolledFilters(defaults);
		onFiltersChange?.(defaults);
		if (controlledPage === void 0) setUncontrolledPage(1);
		onPageChange?.(1);
		emitStateChange({
			filters: defaults,
			page: 1
		});
	}, [
		controlledFilterValues,
		controlledPage,
		emitStateChange,
		initialFilterDefaults,
		onFiltersChange,
		onPageChange
	]);
	const handleToggleSort = React$1.useCallback((column) => {
		if (!column.sortable || reordering) return;
		const sortKey = column.sortKey ?? column.key;
		const existing = activeSorts.find((s) => s.key === sortKey);
		let nextSorts;
		if (!existing) {
			const added = {
				key: sortKey,
				direction: "asc"
			};
			nextSorts = multiSort ? [...activeSorts, added] : [added];
		} else if (existing.direction === "asc") nextSorts = activeSorts.map((s) => s.key === sortKey ? {
			...s,
			direction: "desc"
		} : s);
		else nextSorts = activeSorts.filter((s) => s.key !== sortKey);
		if (controlledSorts === void 0) setUncontrolledSorts(nextSorts);
		onSortChange?.(nextSorts);
		emitStateChange({ sorts: nextSorts });
		const nextRule = nextSorts.find((s) => s.key === sortKey);
		const label = typeof column.title === "string" ? column.title : sortKey;
		setStatusAnnouncement(nextRule ? `Sorted by ${label}, ${nextRule.direction === "asc" ? "ascending" : "descending"}` : `Cleared sort on ${label}`);
	}, [
		activeSorts,
		controlledSorts,
		emitStateChange,
		multiSort,
		onSortChange,
		reordering
	]);
	const handleClearSort = React$1.useCallback((key) => {
		const nextSorts = key ? activeSorts.filter((s) => s.key !== key) : [];
		if (controlledSorts === void 0) setUncontrolledSorts(nextSorts);
		onSortChange?.(nextSorts);
		emitStateChange({ sorts: nextSorts });
		if (key) {
			const targetCol = columns.find((c) => (c.sortKey ?? c.key) === key || c.key === key);
			const colLabel = typeof targetCol?.title === "string" && targetCol.title.trim() ? targetCol.title.trim() : key;
			setStatusAnnouncement(`Cleared sort on ${colLabel}`);
		} else setStatusAnnouncement("Cleared all sorts");
	}, [
		activeSorts,
		columns,
		controlledSorts,
		emitStateChange,
		onSortChange
	]);
	const handlePerPageChange = React$1.useCallback((nextPerPage) => {
		if (controlledPerPage === void 0) setUncontrolledPerPage(nextPerPage);
		onPerPageChange?.(nextPerPage);
		if (controlledPage === void 0) setUncontrolledPage(1);
		onPageChange?.(1);
		emitStateChange({
			perPage: nextPerPage,
			page: 1
		});
	}, [
		controlledPage,
		controlledPerPage,
		emitStateChange,
		onPageChange,
		onPerPageChange
	]);
	const updateVisibleCols = React$1.useCallback((nextKeys) => {
		if (controlledVisibleColumns === void 0) setUncontrolledVisibleCols(nextKeys);
		onVisibleColumnsChange?.(nextKeys);
		emitStateChange({ visibleColumns: nextKeys });
	}, [
		controlledVisibleColumns,
		emitStateChange,
		onVisibleColumnsChange
	]);
	const handleToggleColumn = React$1.useCallback((key) => {
		const next = activeVisibleColumns.includes(key) ? activeVisibleColumns.filter((k) => k !== key) : [...activeVisibleColumns, key];
		updateVisibleCols(next);
	}, [activeVisibleColumns, updateVisibleCols]);
	const handleSelectAllColumns = React$1.useCallback(() => {
		updateVisibleCols(columns.filter((c) => !c.excludeFromColumnSelect).map((c) => c.key));
	}, [columns, updateVisibleCols]);
	const handleDeselectAllColumns = React$1.useCallback(() => {
		updateVisibleCols([]);
	}, [updateVisibleCols]);
	const displayedColumns = React$1.useMemo(() => {
		if (!columnSelect) return orderedColumns;
		return orderedColumns.filter((col) => col.excludeFromColumnSelect || activeVisibleColumns.includes(col.key));
	}, [
		activeVisibleColumns,
		columnSelect,
		orderedColumns
	]);
	const filteredAndSorted = React$1.useMemo(() => {
		if (reordering) return {
			filteredRows: draftOrderRows,
			sortedRows: draftOrderRows
		};
		if (mode === "server") return {
			filteredRows: rows,
			sortedRows: rows
		};
		return filterAndSortDataTableRows(rows, columns, filters, {
			search: activeSearch,
			columnSearch: activeColumnSearch,
			filters: activeFilterValues,
			sorts: activeSorts
		});
	}, [
		activeColumnSearch,
		activeFilterValues,
		activeSearch,
		activeSorts,
		columns,
		draftOrderRows,
		filters,
		mode,
		reordering,
		rows
	]);
	const queryResult = React$1.useMemo(() => {
		const { filteredRows, sortedRows } = filteredAndSorted;
		if (reordering) return {
			filteredRows,
			sortedRows,
			pagedRows: sortedRows,
			totalItems: sortedRows.length,
			totalPages: 1,
			currentPage: 1,
			from: sortedRows.length > 0 ? 1 : 0,
			to: sortedRows.length
		};
		if (mode === "server") {
			const total = externalTotalItems ?? rows.length;
			const effectivePerPage = activePerPage <= 0 ? Math.max(1, total) : Math.max(1, activePerPage);
			const totalPages = pagination ? Math.max(1, Math.ceil(total / effectivePerPage)) : 1;
			const currentPage = Math.min(Math.max(1, activePage), totalPages);
			const from = total === 0 ? 0 : (currentPage - 1) * effectivePerPage + 1;
			return {
				filteredRows,
				sortedRows,
				pagedRows: sortedRows,
				totalItems: total,
				totalPages,
				currentPage,
				from,
				to: total === 0 ? 0 : Math.min(total, from + rows.length - 1)
			};
		}
		const totalItems = sortedRows.length;
		const isShowAll = !pagination || activePerPage <= 0;
		const effectivePerPage = isShowAll ? Math.max(1, totalItems) : Math.max(1, activePerPage);
		const totalPages = Math.max(1, isShowAll ? 1 : Math.ceil(totalItems / effectivePerPage));
		const currentPage = Math.min(Math.max(1, activePage), totalPages);
		const startIdx = isShowAll ? 0 : (currentPage - 1) * effectivePerPage;
		const pagedRows = isShowAll ? sortedRows : sortedRows.slice(startIdx, startIdx + effectivePerPage);
		return {
			filteredRows,
			sortedRows,
			pagedRows,
			totalItems,
			totalPages,
			currentPage,
			from: totalItems === 0 ? 0 : startIdx + 1,
			to: totalItems === 0 ? 0 : startIdx + pagedRows.length
		};
	}, [
		activePage,
		activePerPage,
		externalTotalItems,
		filteredAndSorted,
		mode,
		pagination,
		reordering,
		rows.length
	]);
	const currentRows = queryResult.pagedRows;
	const currentRowKeys = React$1.useMemo(() => currentRows.map((row, idx) => resolveRowPk(row, idx)), [currentRows, resolveRowPk]);
	const selectableKeySet = React$1.useMemo(() => {
		const set = /* @__PURE__ */ new Set();
		currentRows.forEach((row, idx) => {
			if (!isRowSelectable || isRowSelectable(row)) set.add(resolveRowPk(row, idx));
		});
		return set;
	}, [
		currentRows,
		isRowSelectable,
		resolveRowPk
	]);
	const commitSelection = React$1.useCallback((nextKeys, nextSelectAll) => {
		const resolvedSelectAll = nextSelectAll ?? activeSelectAllAcrossPagesRef.current;
		if (controlledSelectedKeys === void 0) setUncontrolledSelected(nextKeys);
		onSelectionChange?.(nextKeys);
		if (controlledSelectAllAcrossPages === void 0) setUncontrolledSelectAll(resolvedSelectAll);
		onSelectAllAcrossPagesChange?.(resolvedSelectAll);
	}, [
		controlledSelectAllAcrossPages,
		controlledSelectedKeys,
		onSelectAllAcrossPagesChange,
		onSelectionChange
	]);
	const clearSelection = React$1.useCallback(() => {
		commitSelection([], false);
	}, [commitSelection]);
	const selectAllOnPage = React$1.useCallback(() => {
		const merged = new Set(activeSelectedKeys);
		selectableKeySet.forEach((k) => merged.add(k));
		commitSelection(Array.from(merged), false);
	}, [
		activeSelectedKeys,
		commitSelection,
		selectableKeySet
	]);
	const selectAllRowsAcrossPages = React$1.useCallback(() => {
		const allKeys = queryResult.sortedRows.filter((row) => isRowSelectable ? isRowSelectable(row) : true).map((row, idx) => resolveRowPk(row, idx));
		commitSelection(allKeys, true);
	}, [
		commitSelection,
		isRowSelectable,
		queryResult.sortedRows,
		resolveRowPk
	]);
	const activeSelectedSet = React$1.useMemo(() => new Set(activeSelectedKeys), [activeSelectedKeys]);
	const activeSelectedKeysRef = React$1.useRef(activeSelectedKeys);
	const activeSelectAllAcrossPagesRef = React$1.useRef(activeSelectAllAcrossPages);
	activeSelectedKeysRef.current = activeSelectedKeys;
	activeSelectAllAcrossPagesRef.current = activeSelectAllAcrossPages;
	const handleToggleRowSelection = React$1.useCallback((rowPk, checked) => {
		const current = activeSelectedKeysRef.current;
		const next = checked ? current.includes(rowPk) ? current : [...current, rowPk] : current.filter((k) => k !== rowPk);
		commitSelection(next, checked ? activeSelectAllAcrossPagesRef.current : false);
	}, [commitSelection]);
	const hasBulkActions = (bulkActions.length > 0 || Boolean(renderBulkActions)) && !reordering;
	const showBulkDock = (bulkActions.length > 0 || Boolean(renderBulkActions)) && !reordering && (activeSelectedKeys.length > 0 || activeSelectAllAcrossPages || !hideBulkActionsWhenEmpty);
	const enableDragSelect = hasBulkActions && (dragSelect ?? true);
	const selectedRowCount = activeSelectAllAcrossPages ? queryResult.totalItems : activeSelectedKeys.length;
	const allCurrentPageSelected = React$1.useMemo(() => selectableKeySet.size > 0 && Array.from(selectableKeySet).every((k) => activeSelectedSet.has(k)), [activeSelectedSet, selectableKeySet]);
	const someSelected = activeSelectedKeys.length > 0 && !allCurrentPageSelected && !activeSelectAllAcrossPages;
	useShiftDragRowSelection({
		tableRef,
		enabled: enableDragSelect,
		escapeEnabled: hasBulkActions,
		orderedKeys: currentRowKeys,
		selectableKeys: selectableKeySet,
		selectedKeys: activeSelectedKeys,
		selectedTotalCount: selectedRowCount,
		onCommitSelection: (nextKeys, meta) => {
			commitSelection(nextKeys, meta.deselectedAny ? false : activeSelectAllAcrossPages);
		},
		onRequestEscapeConfirm: async (count) => {
			if (await requestConfirm({
				title: labels.confirmUnselectTitle,
				message: labels.confirmUnselectMessage.replace(":count", String(count)),
				confirmText: labels.confirmUnselectConfirm,
				cancelText: labels.confirmUnselectCancel,
				destructive: true
			})) clearSelection();
		},
		formatDragLabel: (selectMode, rangeCount) => (selectMode ? labels.dragSelecting : labels.dragDeselecting).replace(":count", String(rangeCount))
	});
	React$1.useLayoutEffect(() => {
		const el = contextMenuRef.current;
		if (!contextMenuState || !el || typeof window === "undefined") return;
		const rect = el.getBoundingClientRect();
		const vw = window.innerWidth || 1024;
		const vh = window.innerHeight || 768;
		const clampedX = Math.max(8, Math.min(contextMenuState.x, vw - rect.width - 8));
		const clampedY = Math.max(8, Math.min(contextMenuState.y, vh - rect.height - 8));
		if (Math.round(clampedX) !== Math.round(contextMenuState.x) || Math.round(clampedY) !== Math.round(contextMenuState.y)) setContextMenuState((prev) => prev ? {
			...prev,
			x: clampedX,
			y: clampedY
		} : null);
	}, [contextMenuState]);
	React$1.useEffect(() => {
		if (!contextMenuState || typeof document === "undefined") return;
		const onPointerDown = (event) => {
			if (contextMenuRef.current && !contextMenuRef.current.contains(event.target)) setContextMenuState(null);
		};
		const onEscape = (event) => {
			if (event.key === "Escape") setContextMenuState(null);
		};
		const onViewportScroll = (event) => {
			if (contextMenuRef.current && event.target instanceof Node && contextMenuRef.current.contains(event.target)) return;
			setContextMenuState(null);
		};
		document.addEventListener("mousedown", onPointerDown);
		document.addEventListener("keydown", onEscape);
		window.addEventListener("scroll", onViewportScroll, {
			capture: true,
			passive: true
		});
		window.addEventListener("resize", onViewportScroll, { passive: true });
		return () => {
			document.removeEventListener("mousedown", onPointerDown);
			document.removeEventListener("keydown", onEscape);
			window.removeEventListener("scroll", onViewportScroll, { capture: true });
			window.removeEventListener("resize", onViewportScroll);
		};
	}, [Boolean(contextMenuState)]);
	const normalizedVariant = String(variant).toLowerCase().trim();
	const isBordered = bordered || normalizedVariant === "bordered";
	const isStriped = striped || zebra || normalizedVariant === "striped" || normalizedVariant === "zebra";
	const collapsibleCols = React$1.useMemo(() => collapsibleColumns ? displayedColumns.filter((c) => Boolean(c.collapse)) : [], [collapsibleColumns, displayedColumns]);
	const hasCollapsedCols = collapsibleCols.length > 0 && !reordering;
	const collapseToggleCellBreakpoint = React$1.useMemo(() => {
		if (collapsibleCols.some((c) => c.collapse === "always")) return "";
		if (collapsibleCols.some((c) => c.collapse === "tablet")) return "lg:hidden";
		return "md:hidden";
	}, [collapsibleCols]);
	const columnSlotCtx = {
		columnSearch: activeColumnSearch,
		setColumnSearch: handleColumnSearchChange,
		clearColumnSearch: handleClearColumnSearch,
		visibleRows: currentRows,
		filteredRows: queryResult.filteredRows
	};
	const hasSecondaryHeader = !reordering && (secondaryHeader || displayedColumns.some((col) => Boolean(col.secondaryHeader) || Boolean(col.columnSearch && (typeof col.columnSearch !== "object" || col.columnSearch.location !== "footer"))));
	const hasFooterRow = !reordering && (footer || displayedColumns.some((col) => Boolean(col.footer) || Boolean(typeof col.columnSearch === "object" && col.columnSearch.location === "footer")));
	const totalColSpan = displayedColumns.length + (reordering ? 1 : 0) + (hasBulkActions ? 1 : 0) + (hasCollapsedCols ? 1 : 0);
	const needsRenderSelectedRows = React$1.useMemo(() => Boolean(renderBulkActions) || bulkActions.some((a) => typeof a.disabled === "function"), [bulkActions, renderBulkActions]);
	const resolveSelectedRowsObjects = React$1.useCallback((keySet) => queryResult.sortedRows.filter((row, idx) => keySet.has(resolveRowPk(row, idx))), [queryResult.sortedRows, resolveRowPk]);
	const selectedRowsObjects = React$1.useMemo(() => {
		if (!needsRenderSelectedRows) return [];
		return resolveSelectedRowsObjects(activeSelectedSet);
	}, [
		activeSelectedSet,
		needsRenderSelectedRows,
		resolveSelectedRowsObjects
	]);
	const bulkHelpers = {
		selectedKeys: activeSelectedKeys,
		selectedRows: selectedRowsObjects,
		selectAllAcrossPages: activeSelectAllAcrossPages,
		clearSelected: clearSelection
	};
	const handleTriggerBulkAction = async (action) => {
		const confirmCfg = normalizeConfirmConfig(action.confirm, labels, action.variant === "destructive");
		if (confirmCfg) {
			if (!await requestConfirm(confirmCfg)) return;
		}
		const resolvedRows = needsRenderSelectedRows ? selectedRowsObjects : resolveSelectedRowsObjects(activeSelectedSet);
		await action.onClick(activeSelectedKeys, {
			...bulkHelpers,
			selectedRows: resolvedRows
		});
	};
	const draftOrderRowsRef = React$1.useRef(draftOrderRows);
	draftOrderRowsRef.current = draftOrderRows;
	const moveDraftRow = React$1.useCallback((fromIdx, toIdx) => {
		const currentDraft = draftOrderRowsRef.current;
		if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0 || fromIdx >= currentDraft.length || toIdx >= currentDraft.length) return;
		const copy = [...currentDraft];
		const [moved] = copy.splice(fromIdx, 1);
		copy.splice(toIdx, 0, moved);
		setDraftOrderRows(copy);
		setStatusAnnouncement(`Moved row from position ${fromIdx + 1} to ${toIdx + 1}`);
	}, []);
	const renderSecondaryOrFooterControl = (col, placement) => {
		if (placement === "secondaryHeader" && col.secondaryHeader) return typeof col.secondaryHeader === "function" ? col.secondaryHeader(columnSlotCtx) : col.secondaryHeader;
		if (placement === "footer" && col.footer) return typeof col.footer === "function" ? col.footer(currentRows, queryResult.filteredRows, columnSlotCtx) : col.footer;
		const csConfig = typeof col.columnSearch === "object" ? col.columnSearch : {};
		if (!(Boolean(col.columnSearch) && (placement === "footer" && csConfig.location === "footer" || placement === "secondaryHeader" && csConfig.location !== "footer"))) return null;
		const colVal = colSearchInputs[col.key] ?? "";
		const colTitle = typeof col.title === "string" ? col.title : col.key;
		return /* @__PURE__ */ jsxs("div", {
			className: "relative",
			children: [/* @__PURE__ */ jsx("input", {
				type: "text",
				value: colVal,
				onChange: (e) => handleColumnSearchChange(col.key, e.currentTarget.value),
				placeholder: csConfig.placeholder ?? `Search ${colTitle}...`,
				"aria-label": `Search ${colTitle}`,
				className: cn("h-8 w-full min-w-24 rounded-lg border border-border bg-background px-2.5 text-xs text-foreground shadow-2xs placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring", colVal ? "pr-7" : "", csConfig.className)
			}), colVal ? /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: () => handleClearColumnSearch(col.key),
				"aria-label": `${labels.clearSearch} ${colTitle}`,
				title: labels.clearSearch,
				className: "absolute inset-y-0 right-0 flex items-center pr-2 text-muted-foreground hover:text-foreground transition-colors cursor-pointer",
				children: /* @__PURE__ */ jsx("svg", {
					className: "size-3.5",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.75",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", {
						strokeLinecap: "round",
						strokeLinejoin: "round",
						d: "M18 6 6 18M6 6l12 12"
					})
				})
			}) : null]
		});
	};
	const toggleRowExpand = React$1.useCallback((rowKey) => {
		setExpandedKeys((prev) => {
			const next = new Set(prev);
			if (next.has(rowKey)) next.delete(rowKey);
			else next.add(rowKey);
			return next;
		});
	}, []);
	const hasContextMenu = Boolean(contextMenu || contextMenuItems);
	const openContextForRow = React$1.useCallback((event, row) => {
		if (!hasContextMenu) return;
		event.preventDefault();
		const vw = typeof window !== "undefined" ? window.innerWidth : 1024;
		const vh = typeof window !== "undefined" ? window.innerHeight : 768;
		setContextMenuState({
			row,
			x: Math.min(event.clientX, Math.max(8, vw - 240)),
			y: Math.min(event.clientY, Math.max(8, vh - 240))
		});
	}, [hasContextMenu]);
	const handleCellRowClick = React$1.useCallback((row, rowIndex, safeHref) => {
		if (onRowClick) onRowClick(row, rowIndex);
		else if (safeHref && typeof window !== "undefined") window.open(safeHref, rowTarget);
	}, [onRowClick, rowTarget]);
	const dragTargetInfoRef = React$1.useRef(dragTargetInfo);
	const dragSourceIdxRef = React$1.useRef(dragSourceIdx);
	dragTargetInfoRef.current = dragTargetInfo;
	dragSourceIdxRef.current = dragSourceIdx;
	const handleDragStartRow = React$1.useCallback((rowIndex) => setDragSourceIdx(rowIndex), []);
	const handleDragOverRow = React$1.useCallback((e, rowIndex) => {
		const rect = e.currentTarget.getBoundingClientRect();
		const pos = e.clientY - rect.top > rect.height / 2 ? "bottom" : "top";
		setDragTargetInfo({
			idx: rowIndex,
			pos
		});
	}, []);
	const handleDropRow = React$1.useCallback((rowIndex) => {
		const source = dragSourceIdxRef.current;
		const targetInfo = dragTargetInfoRef.current;
		if (source === null) return;
		let targetIdx = rowIndex;
		if (targetInfo?.pos === "bottom" && source < rowIndex) targetIdx = rowIndex;
		else if (targetInfo?.pos === "top" && source > rowIndex) targetIdx = rowIndex;
		else if (targetInfo?.pos === "bottom" && source > rowIndex) targetIdx = Math.min(draftOrderRowsRef.current.length - 1, rowIndex + 1);
		else if (targetInfo?.pos === "top" && source < rowIndex) targetIdx = Math.max(0, rowIndex - 1);
		moveDraftRow(source, targetIdx);
		setDragSourceIdx(null);
		setDragTargetInfo(null);
	}, [moveDraftRow]);
	const handleDragEndRow = React$1.useCallback(() => {
		setDragSourceIdx(null);
		setDragTargetInfo(null);
	}, []);
	const handleStartReorder = React$1.useCallback(() => {
		setDraftOrderRows(rows);
		setReordering(true);
	}, [rows]);
	const handleFinishReorder = React$1.useCallback(async () => {
		await onReorder?.(draftOrderRowsRef.current);
		setReordering(false);
	}, [onReorder]);
	const handleCancelReorder = React$1.useCallback(() => {
		setDraftOrderRows(rows);
		setReordering(false);
	}, [rows]);
	const colLimits = React$1.useMemo(() => {
		const map = {};
		columns.forEach((col) => {
			if (col.minWidth !== void 0 || col.maxWidth !== void 0) map[col.key] = {
				minWidth: col.minWidth,
				maxWidth: col.maxWidth
			};
		});
		return map;
	}, [columns]);
	const prefixColKeys = React$1.useMemo(() => {
		const keys = [];
		if (reordering) keys.push("__prefix_reorder");
		if (hasBulkActions) keys.push("__prefix_bulk");
		if (hasCollapsedCols) keys.push("__prefix_collapse");
		return keys;
	}, [
		hasBulkActions,
		hasCollapsedCols,
		reordering
	]);
	const { widths: activeColumnWidths, activeResizeKey, hasExplicitWidths, startResize: startColResize, resetColumnWidth, resetAllWidths, handleResizeKeyDown: handleColResizeKeyDown } = useTableColumnResize({
		tableRef,
		enabled: resizableColumns,
		columnKeys: React$1.useMemo(() => [...prefixColKeys, ...displayedColumns.map((c) => c.key)], [displayedColumns, prefixColKeys]),
		controlledWidths: controlledColumnWidths,
		defaultWidths: defaultColumnWidths,
		onWidthsChange: (nextWidths) => {
			onColumnWidthsChange?.(nextWidths);
			emitStateChange({ columnWidths: nextWidths });
		},
		minWidth: minColumnWidth,
		columnLimits: colLimits,
		declaredWidths: React$1.useMemo(() => {
			const map = {};
			displayedColumns.forEach((col) => {
				if (col.width !== void 0 && col.width !== null) map[col.key] = col.width;
			});
			return map;
		}, [displayedColumns]),
		storageKey,
		onAnnounce: setStatusAnnouncement
	});
	const normalizedMaxHeight = maxHeight !== void 0 && maxHeight !== null && String(maxHeight).trim() !== "" ? typeof maxHeight === "number" || /^\d+(?:\.\d+)?$/.test(String(maxHeight).trim()) ? `${String(maxHeight).trim()}px` : String(maxHeight).trim() : void 0;
	const hasPinnedColumns = displayedColumns.some((c) => c.pin === "left" || c.pin === "right");
	const hasLeftPinned = displayedColumns.some((c) => c.pin === "left");
	const hasExplicitHeightClass = /(?:^|\s)(?:!?(?:max-h|h)-)/.test(wrapperClassName ?? "");
	const isScrollableViewport = Boolean(normalizedMaxHeight || stickyHeader || stickyFooter || hasExplicitHeightClass);
	usePinnedColumns(tableRef, {
		hasPinnedClass: "vibe-datatable-has-pinned",
		deps: [
			displayedColumns,
			activeColumnWidths,
			activeDensity,
			hasBulkActions,
			hasCollapsedCols,
			reordering,
			loading,
			currentRows.length
		]
	});
	const hasAnyDeclaredColWidth = React$1.useMemo(() => displayedColumns.some((c) => c.width !== void 0 && c.width !== null), [displayedColumns]);
	const hasCustomColumnLayout = rawColumnOrder.length > 0 || Object.keys(activeColumnWidths).length > 0;
	const handleResetColumnLayout = React$1.useCallback(() => {
		if (reorderableColumns || rawColumnOrder.length > 0) commitColumnOrder([]);
		if (resizableColumns || Object.keys(activeColumnWidths).length > 0) resetAllWidths();
		setStatusAnnouncement("Column layout reset");
	}, [
		activeColumnWidths,
		commitColumnOrder,
		rawColumnOrder.length,
		reorderableColumns,
		resetAllWidths,
		resizableColumns
	]);
	const colReorderKbRef = React$1.useRef(null);
	const startHeaderColDrag = React$1.useCallback((colKey, th, handle, event, immediate = true) => {
		if (!reorderableColumns || event.button !== 0) return;
		const table = tableRef.current;
		if (!table) return;
		const headerThs = Array.from(table.querySelectorAll("thead tr:first-child > th[data-vibe-col-key]"));
		if (headerThs.findIndex((el) => el.getAttribute("data-vibe-col-key") === colKey) < 0) return;
		if (immediate) {
			event.preventDefault();
			event.stopPropagation();
		}
		const pointerId = event.pointerId;
		const startX = event.clientX;
		let active = immediate;
		let targetKey = colKey;
		const clearMarkers = () => {
			headerThs.forEach((el) => el.classList.remove("vibe-table-col-drop-start", "vibe-table-col-drop-end"));
		};
		const activate = () => {
			if (active) return;
			active = true;
			th.classList.add("vibe-table-col-dragging");
			document.body.classList.add("vibe-body-table-reordering");
			try {
				handle.setPointerCapture?.(pointerId);
			} catch {}
		};
		const onMove = (e) => {
			if (e.pointerId !== pointerId) return;
			if (!active) {
				if (Math.abs(e.clientX - startX) < 5) return;
				activate();
			}
			const rtl = typeof getComputedStyle === "function" && getComputedStyle(table).direction === "rtl";
			clearMarkers();
			for (let i = 0; i < headerThs.length; i++) {
				const rect = headerThs[i].getBoundingClientRect();
				if (rtl ? e.clientX > rect.left + rect.width / 2 : e.clientX < rect.left + rect.width / 2) {
					const k = headerThs[i].getAttribute("data-vibe-col-key") || "";
					if (k && k !== colKey) headerThs[i].classList.add("vibe-table-col-drop-start");
					targetKey = k || colKey;
					return;
				}
			}
			const last = headerThs[headerThs.length - 1];
			if (last) {
				const k = last.getAttribute("data-vibe-col-key") || "";
				if (k && k !== colKey) last.classList.add("vibe-table-col-drop-end");
				targetKey = k || colKey;
			}
		};
		const cleanup = (commit) => {
			const wasActive = active;
			clearMarkers();
			th.classList.remove("vibe-table-col-dragging");
			document.body.classList.remove("vibe-body-table-reordering");
			document.removeEventListener("pointermove", onMove);
			document.removeEventListener("pointerup", onUp);
			document.removeEventListener("pointercancel", onCancel);
			document.removeEventListener("keydown", onEsc, true);
			try {
				if (handle.hasPointerCapture?.(pointerId)) handle.releasePointerCapture(pointerId);
			} catch {}
			if (wasActive && !immediate) {
				const suppressClick = (clickEvt) => {
					clickEvt.preventDefault();
					clickEvt.stopPropagation();
				};
				document.addEventListener("click", suppressClick, true);
				setTimeout(() => document.removeEventListener("click", suppressClick, true), 0);
			}
			if (!wasActive) return;
			if (commit && targetKey !== colKey) {
				const currentKeys = orderedColumns.map((c) => c.key);
				const fromIdx = currentKeys.indexOf(colKey);
				const toIdx = currentKeys.indexOf(targetKey);
				if (fromIdx >= 0 && toIdx >= 0 && fromIdx !== toIdx) {
					const next = [...currentKeys];
					const [moved] = next.splice(fromIdx, 1);
					next.splice(toIdx, 0, moved);
					commitColumnOrder(next);
					setStatusAnnouncement(`Column ${colKey} moved`);
				}
			} else if (!commit) setStatusAnnouncement("Column reorder cancelled");
		};
		const onUp = (e) => {
			if (e.pointerId === pointerId) cleanup(true);
		};
		const onCancel = (e) => {
			if (e.pointerId === pointerId) cleanup(false);
		};
		const onEsc = (e) => {
			if (active && e.key === "Escape") {
				e.preventDefault();
				e.stopPropagation();
				cleanup(false);
			}
		};
		if (active) {
			th.classList.add("vibe-table-col-dragging");
			document.body.classList.add("vibe-body-table-reordering");
			try {
				handle.setPointerCapture?.(pointerId);
			} catch {}
		}
		document.addEventListener("pointermove", onMove);
		document.addEventListener("pointerup", onUp);
		document.addEventListener("pointercancel", onCancel);
		document.addEventListener("keydown", onEsc, true);
	}, [
		commitColumnOrder,
		orderedColumns,
		reorderableColumns
	]);
	const renderSortableHeaderCell = (col, keyPrefix, colIndex) => {
		const sortKey = col.sortKey ?? col.key;
		const sortRule = activeSorts.find((s) => s.key === sortKey);
		const ariaSort = col.sortable && sortRule ? sortRule.direction === "asc" ? "ascending" : "descending" : void 0;
		const customTh = typeof thClassName === "function" ? thClassName(col) : thClassName;
		const isColResizable = keyPrefix === "th" && resizableColumns && col.resizable !== false;
		const isColReorderable = keyPrefix === "th" && reorderableColumns && !reordering && col.reorderable !== false;
		const titleStr = typeof col.title === "string" ? col.title : col.key;
		return /* @__PURE__ */ jsxs("th", {
			scope: "col",
			"data-vibe-col-key": col.key,
			"data-vibe-pin": col.pin,
			"aria-sort": ariaSort,
			onPointerDown: isColReorderable ? (e) => {
				if (e.target?.closest(".vibe-table-resize-handle, .vibe-table-col-handle, input, select, textarea, label")) return;
				startHeaderColDrag(col.key, e.currentTarget, e.currentTarget, e, false);
			} : void 0,
			className: cn("py-3 px-4 text-xs font-semibold uppercase tracking-wider text-table-header-foreground select-none whitespace-nowrap", getAlignClass(col.align), getCollapseHideClass(col.collapse), !col.pin && (isColResizable || isColReorderable) && "relative", col.pin && `vibe-table-pin-${col.pin}`, customTh, col.headerClassName),
			children: [
				isColReorderable ? /* @__PURE__ */ jsx("button", {
					type: "button",
					"aria-pressed": "false",
					"aria-label": `${labels.reorderColumns}: ${titleStr}`,
					title: labels.reorderColumns,
					onPointerDown: (e) => {
						const thEl = e.currentTarget.closest("th");
						if (thEl) startHeaderColDrag(col.key, thEl, e.currentTarget, e, true);
					},
					onKeyDown: (e) => {
						if (e.key === " " || e.key === "Enter") {
							e.preventDefault();
							e.stopPropagation();
							if (!colReorderKbRef.current) {
								colReorderKbRef.current = {
									key: col.key,
									handle: e.currentTarget,
									startOrder: orderedColumns.map((c) => c.key)
								};
								e.currentTarget.setAttribute("aria-pressed", "true");
							} else {
								colReorderKbRef.current.handle.setAttribute("aria-pressed", "false");
								colReorderKbRef.current = null;
							}
							return;
						}
						if (e.key === "Escape" && colReorderKbRef.current) {
							e.preventDefault();
							e.stopPropagation();
							commitColumnOrder(colReorderKbRef.current.startOrder);
							colReorderKbRef.current.handle.setAttribute("aria-pressed", "false");
							colReorderKbRef.current = null;
							return;
						}
						if (colReorderKbRef.current && (e.key === "ArrowLeft" || e.key === "ArrowRight")) {
							e.preventDefault();
							e.stopPropagation();
							handleMoveColumn(col.key, e.key === "ArrowRight" ? 1 : -1);
						}
					},
					onClick: (e) => e.stopPropagation(),
					className: "vibe-table-reorder-handle vibe-table-col-handle inline-flex items-center justify-center size-4 rounded text-muted-foreground/70 hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
					children: /* @__PURE__ */ jsxs("svg", {
						className: "size-3 pointer-events-none",
						"aria-hidden": "true",
						viewBox: "0 0 24 24",
						fill: "currentColor",
						children: [
							/* @__PURE__ */ jsx("circle", {
								cx: "9",
								cy: "6",
								r: "1.5"
							}),
							/* @__PURE__ */ jsx("circle", {
								cx: "15",
								cy: "6",
								r: "1.5"
							}),
							/* @__PURE__ */ jsx("circle", {
								cx: "9",
								cy: "12",
								r: "1.5"
							}),
							/* @__PURE__ */ jsx("circle", {
								cx: "15",
								cy: "12",
								r: "1.5"
							}),
							/* @__PURE__ */ jsx("circle", {
								cx: "9",
								cy: "18",
								r: "1.5"
							}),
							/* @__PURE__ */ jsx("circle", {
								cx: "15",
								cy: "18",
								r: "1.5"
							})
						]
					})
				}) : null,
				/* @__PURE__ */ jsx("div", {
					className: cn("inline-flex items-center gap-1 w-full min-w-0", col.align === "center" ? "justify-center" : col.align === "right" ? "justify-end" : "justify-start"),
					children: col.sortable && !reordering ? /* @__PURE__ */ jsxs("button", {
						type: "button",
						"aria-description": "Sortable",
						onClick: () => handleToggleSort(col),
						className: cn("group inline-flex items-center gap-1.5 min-w-0 flex-1 text-xs font-semibold uppercase tracking-wider text-table-header-foreground hover:text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm", col.align === "center" ? "justify-center" : col.align === "right" ? "justify-end" : "justify-start"),
						children: [/* @__PURE__ */ jsx("span", {
							className: "truncate",
							children: col.title
						}), /* @__PURE__ */ jsx("span", {
							className: "relative inline-flex items-center shrink-0 text-muted-foreground group-hover:text-foreground transition-colors",
							"aria-hidden": "true",
							children: sortRule?.direction === "asc" ? /* @__PURE__ */ jsx("svg", {
								className: "size-3.5 text-primary",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: /* @__PURE__ */ jsx("path", { d: "M19 15l-7-6-7 6" })
							}) : sortRule?.direction === "desc" ? /* @__PURE__ */ jsx("svg", {
								className: "size-3.5 text-primary",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
							}) : /* @__PURE__ */ jsx("svg", {
								className: "size-3.5 opacity-40 group-hover:opacity-100 transition-opacity",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								children: /* @__PURE__ */ jsx("path", { d: "M16 9.5l-4-4-4 4M8 14.5l4 4 4-4" })
							})
						})]
					}) : /* @__PURE__ */ jsx("span", {
						className: "truncate",
						children: col.title
					})
				}),
				isColResizable ? /* @__PURE__ */ jsx("button", {
					type: "button",
					role: "separator",
					"aria-orientation": "vertical",
					"aria-label": labels.resizeColumn.replace(":name", titleStr),
					onPointerDown: (e) => startColResize(col.key, prefixColKeys.length + colIndex, e),
					onDoubleClick: (e) => {
						e.stopPropagation();
						resetColumnWidth(col.key);
					},
					onKeyDown: (e) => handleColResizeKeyDown(col.key, prefixColKeys.length + colIndex, e),
					onClick: (e) => e.stopPropagation(),
					className: cn("vibe-table-resize-handle", activeResizeKey === col.key && "is-resizing")
				}) : null
			]
		}, `${keyPrefix}-${col.key}`);
	};
	const isScopeActive = React$1.useCallback(() => {
		if (typeof document === "undefined") return false;
		const active = document.activeElement;
		if (rootRef.current && active && rootRef.current.contains(active)) return true;
		if (hoveredRef.current) return true;
		return document.querySelectorAll(".vibe-datatable-root").length <= 1;
	}, []);
	const renderBulkHeaderControl = (withDropdown) => /* @__PURE__ */ jsx("div", {
		className: "flex items-center justify-center",
		children: /* @__PURE__ */ jsxs("div", {
			className: "relative inline-flex items-center justify-center",
			children: [/* @__PURE__ */ jsx(Checkbox, {
				ref: withDropdown ? masterCheckboxRef : void 0,
				"aria-label": labels.selectAll,
				indeterminate: someSelected,
				checked: allCurrentPageSelected || activeSelectAllAcrossPages,
				onChange: () => {
					if (activeSelectAllAcrossPages || allCurrentPageSelected) clearSelection();
					else selectAllOnPage();
				}
			}), withDropdown && pagination && paginationMethod === "standard" ? /* @__PURE__ */ jsx("div", {
				className: "absolute left-full top-1/2 -translate-y-1/2 ml-0.5 flex items-center",
				children: /* @__PURE__ */ jsxs(Dropdown, { children: [/* @__PURE__ */ jsx(DropdownTrigger, {
					"aria-label": labels.selectPageOrAll,
					title: labels.selectPageOrAll,
					className: "flex items-center justify-center size-4 rounded text-muted-foreground hover:text-foreground hover:bg-muted/60 transition-colors",
					children: /* @__PURE__ */ jsx("svg", {
						className: "size-3",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
					})
				}), /* @__PURE__ */ jsxs(DropdownMenu, {
					align: "start",
					className: "w-56",
					children: [
						/* @__PURE__ */ jsx(DropdownItem, {
							onClick: selectAllOnPage,
							className: "justify-between text-xs gap-2",
							icon: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5 text-muted-foreground",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("rect", {
									width: "18",
									height: "18",
									x: "3",
									y: "3",
									rx: "4"
								}), /* @__PURE__ */ jsx("path", { d: "M8 12h8" })]
							}),
							children: /* @__PURE__ */ jsxs("span", {
								className: "flex items-center justify-between gap-2 w-full",
								children: [/* @__PURE__ */ jsx("span", { children: labels.selectThisPage }), /* @__PURE__ */ jsx("span", {
									className: "text-[10px] font-mono px-1.5 py-0.5 rounded bg-muted text-muted-foreground tabular-nums",
									children: selectableKeySet.size
								})]
							})
						}),
						/* @__PURE__ */ jsx(DropdownItem, {
							onClick: selectAllRowsAcrossPages,
							className: "justify-between text-xs gap-2",
							icon: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5 text-muted-foreground",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("path", { d: "m12 2 9 4.5-9 4.5-9-4.5L12 2Z" }), /* @__PURE__ */ jsx("path", { d: "m3 12 9 4.5 9-4.5M3 17.5 12 22l9-4.5" })]
							}),
							children: /* @__PURE__ */ jsxs("span", {
								className: "flex items-center justify-between gap-2 w-full",
								children: [/* @__PURE__ */ jsx("span", { children: labels.selectAll }), /* @__PURE__ */ jsx("span", {
									className: "text-[10px] font-mono px-1.5 py-0.5 rounded bg-muted text-muted-foreground tabular-nums",
									children: queryResult.totalItems
								})]
							})
						}),
						/* @__PURE__ */ jsx(DropdownSeparator, {}),
						/* @__PURE__ */ jsx(DropdownItem, {
							variant: "destructive",
							disabled: selectedRowCount === 0,
							onClick: clearSelection,
							className: "text-xs font-medium gap-2",
							icon: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "1.5",
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("circle", {
									cx: "12",
									cy: "12",
									r: "10"
								}), /* @__PURE__ */ jsx("path", { d: "m15 9-6 6M9 9l6 6" })]
							}),
							children: labels.deselectAll
						})
					]
				})] })
			}) : null]
		})
	});
	if (!lazyMounted) return /* @__PURE__ */ jsx("div", {
		ref: lazySentinelRef,
		className: cn("vibe-datatable w-full", className),
		children: placeholder ?? /* @__PURE__ */ jsx(DataTableLazySkeleton, {})
	});
	const activeContextEntries = contextMenuState && contextMenuItems ? contextMenuItems(contextMenuState.row) : null;
	return /* @__PURE__ */ jsxs("div", {
		ref: rootRef,
		onMouseEnter: () => {
			hoveredRef.current = true;
		},
		onMouseLeave: () => {
			hoveredRef.current = false;
		},
		className: cn("vibe-datatable vibe-datatable-root w-full space-y-4 text-foreground antialiased @container", className),
		children: [
			/* @__PURE__ */ jsx("p", {
				className: "vibe-visually-hidden",
				role: "status",
				"aria-live": "polite",
				children: statusAnnouncement
			}),
			slots?.beforeWrapper,
			slots?.beforeTools,
			slots?.beforeToolbar,
			/* @__PURE__ */ jsx(MemoDataTableToolbar, {
				tableId,
				searchable,
				searchInputValue: searchInput,
				onSearchInputChange: setSearchInput,
				searchPlaceholder: labels.searchPlaceholder,
				clearSearchLabel: labels.clearSearch,
				keyboardShortcuts,
				isScopeActive,
				filters,
				filterLayout,
				defaultFiltersOpen,
				filterValues: activeFilterValues,
				onFilterChange: handleFilterChange,
				onResetFilter: handleResetFilter,
				onResetAllFilters: handleResetAllFilters,
				showFilterPills,
				sorts: activeSorts,
				columns: orderedColumns,
				onClearSort: handleClearSort,
				showSortPills,
				columnSelect,
				visibleColumnKeys: activeVisibleColumns,
				onToggleColumn: handleToggleColumn,
				onSelectAllColumns: handleSelectAllColumns,
				onDeselectAllColumns: handleDeselectAllColumns,
				columnSelectHiddenOn,
				showPerPage,
				perPage: activePerPage,
				perPageOptions,
				onPerPageChange: handlePerPageChange,
				reorderable,
				reordering,
				onStartReorder: handleStartReorder,
				onFinishReorder: handleFinishReorder,
				onCancelReorder: handleCancelReorder,
				reorderableColumns,
				onMoveColumn: handleMoveColumn,
				onResetColumnLayout: handleResetColumnLayout,
				hasCustomColumnLayout,
				showDensityToggle,
				density: activeDensity,
				onDensityChange: handleDensityChange,
				toolbarLeftStart: slots?.toolbarLeftStart,
				toolbarLeftEnd: slots?.toolbarLeftEnd,
				toolbarRightStart: slots?.toolbarRightStart,
				toolbarRightEnd: slots?.toolbarRightEnd,
				labels
			}),
			slots?.afterToolbar,
			slots?.afterTools,
			/* @__PURE__ */ jsx("div", {
				role: "region",
				tabIndex: 0,
				"aria-label": typeof caption === "string" ? caption : "Data table",
				style: normalizedMaxHeight ? { "--vibe-table-max-height": normalizedMaxHeight } : void 0,
				className: cn("vibe-datatable-wrapper w-full border border-table-border bg-card text-card-foreground shadow-2xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isScrollableViewport ? "vibe-table-scrollable overflow-auto" : "overflow-x-auto", wrapperClassName),
				children: /* @__PURE__ */ jsxs("table", {
					ref: tableRef,
					id: tableId,
					className: cn("w-full text-left text-sm caption-bottom select-text", `vibe-datatable-density-${activeDensity}`, hasBulkActions && "vibe-datatable-bulk-select", enableDragSelect && "vibe-datatable-drag-select", resizableColumns && "vibe-datatable-resizable", reorderableColumns && "vibe-datatable-col-reorder", hasExplicitWidths && "vibe-datatable-resized", stickyHeader && "vibe-datatable-sticky-header", stickyFooter && "vibe-datatable-sticky-footer", hasPinnedColumns && "vibe-datatable-has-pinned", isStriped && "vibe-datatable-striped", isBordered && BORDERED_CLASSES, tableClassName),
					children: [
						caption ? /* @__PURE__ */ jsx("caption", {
							className: "p-3 text-xs text-muted-foreground",
							children: caption
						}) : null,
						resizableColumns || hasAnyDeclaredColWidth ? /* @__PURE__ */ jsxs("colgroup", { children: [
							reordering ? /* @__PURE__ */ jsx("col", { style: { width: "64px" } }) : null,
							hasBulkActions ? /* @__PURE__ */ jsx("col", { style: { width: "56px" } }) : null,
							hasCollapsedCols ? /* @__PURE__ */ jsx("col", { style: { width: "48px" } }) : null,
							displayedColumns.map((col) => {
								if (resizableColumns) return /* @__PURE__ */ jsx("col", {}, col.key);
								const w = activeColumnWidths[col.key];
								const styleWidth = w !== void 0 ? `${w}px` : col.width !== void 0 ? typeof col.width === "number" ? `${col.width}px` : col.width : void 0;
								return /* @__PURE__ */ jsx("col", { style: styleWidth ? { width: styleWidth } : void 0 }, col.key);
							})
						] }) : null,
						/* @__PURE__ */ jsx("thead", {
							className: cn("border-b border-table-border bg-table-header text-xs font-semibold uppercase tracking-wider text-table-header-foreground", theadClassName),
							children: /* @__PURE__ */ jsxs("tr", { children: [
								reordering ? /* @__PURE__ */ jsx("th", {
									scope: "col",
									"aria-label": "Reorder",
									className: "w-16 px-2 py-3 text-center align-middle select-none",
									children: "#"
								}) : null,
								hasBulkActions ? /* @__PURE__ */ jsx("th", {
									scope: "col",
									"data-vibe-pin": hasLeftPinned ? "left" : void 0,
									className: cn("w-14 min-w-14 px-2 py-3 text-center align-middle font-semibold text-table-header-foreground whitespace-nowrap select-none", hasLeftPinned && "vibe-table-pin-left"),
									children: renderBulkHeaderControl(true)
								}) : null,
								hasCollapsedCols ? /* @__PURE__ */ jsx("th", {
									scope: "col",
									"aria-label": labels.toggleDetails,
									className: cn("w-12 min-w-12 px-2 py-3 text-center align-middle text-table-header-foreground whitespace-nowrap select-none", collapseToggleCellBreakpoint)
								}) : null,
								displayedColumns.map((col, idx) => renderSortableHeaderCell(col, "th", idx))
							] })
						}),
						/* @__PURE__ */ jsxs("tbody", {
							ref: tbodyRef,
							className: cn("divide-y divide-table-border text-sm", tbodyClassName),
							children: [hasSecondaryHeader ? /* @__PURE__ */ jsxs("tr", {
								className: "border-b border-table-border bg-muted/20",
								children: [
									hasBulkActions ? /* @__PURE__ */ jsx("td", {
										"data-vibe-pin": hasLeftPinned ? "left" : void 0,
										className: cn("p-2 border-b border-table-border", hasLeftPinned && "vibe-table-pin-left")
									}) : null,
									hasCollapsedCols ? /* @__PURE__ */ jsx("td", { className: cn("p-2 border-b border-table-border", collapseToggleCellBreakpoint) }) : null,
									displayedColumns.map((col) => /* @__PURE__ */ jsx("td", {
										"data-vibe-pin": col.pin,
										className: cn("p-2 align-middle border-b border-table-border", getCollapseHideClass(col.collapse), col.pin && `vibe-table-pin-${col.pin}`),
										children: renderSecondaryOrFooterControl(col, "secondaryHeader")
									}, `sh-${col.key}`))
								]
							}) : null, loading ? loadingPlaceholder ? /* @__PURE__ */ jsx("tr", { children: /* @__PURE__ */ jsx("td", {
								colSpan: totalColSpan,
								className: "p-0",
								children: loadingPlaceholder
							}) }) : /* @__PURE__ */ jsx(DataTableLoadingRows, {
								rowCount: activePerPage > 0 ? activePerPage : 5,
								columnCount: displayedColumns.length,
								prefixCells: (reordering ? 1 : 0) + (hasBulkActions ? 1 : 0),
								collapseCellClassName: hasCollapsedCols ? collapseToggleCellBreakpoint : void 0
							}) : currentRows.length === 0 ? /* @__PURE__ */ jsx("tr", {
								className: "vibe-datatable-empty hover:bg-transparent!",
								children: /* @__PURE__ */ jsx("td", {
									colSpan: totalColSpan,
									className: "p-0",
									children: emptyState ?? /* @__PURE__ */ jsx(Empty, {
										variant: "compact",
										icon: emptyIcon ?? "search",
										title: labels.emptyTitle,
										description: labels.emptyDescription,
										actions: emptyActions,
										className: "py-12 px-4"
									})
								})
							}) : currentRows.map((row, rowIndex) => {
								const rowPk = resolveRowPk(row, rowIndex);
								const isChecked = activeSelectedSet.has(rowPk);
								const rowSelectable = !isRowSelectable || isRowSelectable(row);
								const isExpanded = expandedKeys.has(rowPk);
								const resolvedRowUrl = rowHref ? rowHref(row) : null;
								const safeHref = isSafeNavigationUrl(resolvedRowUrl) ? resolvedRowUrl : null;
								const rowClickable = Boolean(onRowClick || safeHref);
								const isDragSource = reordering && dragSourceIdx === rowIndex;
								const isDropTop = reordering && dragTargetInfo?.idx === rowIndex && dragTargetInfo.pos === "top";
								const isDropBottom = reordering && dragTargetInfo?.idx === rowIndex && dragTargetInfo.pos === "bottom";
								return /* @__PURE__ */ jsx(MemoDataTableRow, {
									row,
									rowIndex,
									rowCount: currentRows.length,
									rowPk,
									tableId,
									isChecked,
									isExpanded,
									rowSelectable,
									reordering,
									isDragSource,
									isDropTop,
									isDropBottom,
									hasBulkActions,
									hasLeftPinned,
									hasCollapsedCols,
									collapsibleCols,
									displayedColumns,
									collapseToggleCellBreakpoint,
									totalColSpan,
									rowClickable,
									safeHref,
									rowTarget,
									hasContextMenu,
									trClassName,
									tdClassName,
									toggleDetailsLabel: labels.toggleDetails,
									onToggleRowSelection: handleToggleRowSelection,
									onToggleRowExpand: toggleRowExpand,
									onCellRowClick: handleCellRowClick,
									onContextRow: openContextForRow,
									onMoveRow: moveDraftRow,
									onDragStartRow: handleDragStartRow,
									onDragOverRow: handleDragOverRow,
									onDropRow: handleDropRow,
									onDragEndRow: handleDragEndRow
								}, rowPk);
							})]
						}),
						(hasFooterRow || useHeaderAsFooter && !reordering) && !loading ? /* @__PURE__ */ jsxs("tfoot", {
							className: "border-t border-table-border bg-table-footer text-xs font-semibold uppercase tracking-wider text-table-header-foreground",
							children: [hasFooterRow ? /* @__PURE__ */ jsxs("tr", {
								className: "border-t border-table-border bg-table-footer text-xs font-semibold tracking-wider text-muted-foreground",
								children: [
									hasBulkActions ? /* @__PURE__ */ jsx("td", {
										"data-vibe-pin": hasLeftPinned ? "left" : void 0,
										className: cn("py-3 px-4", hasLeftPinned && "vibe-table-pin-left")
									}) : null,
									hasCollapsedCols ? /* @__PURE__ */ jsx("td", { className: cn("py-3 px-4", collapseToggleCellBreakpoint) }) : null,
									displayedColumns.map((col) => /* @__PURE__ */ jsx("td", {
										"data-vibe-pin": col.pin,
										className: cn("py-3 px-4 text-xs font-semibold tracking-wider text-muted-foreground whitespace-nowrap", getAlignClass(col.align), getCollapseHideClass(col.collapse), col.pin && `vibe-table-pin-${col.pin}`, col.footerClassName),
										children: renderSecondaryOrFooterControl(col, "footer")
									}, `ft-${col.key}`))
								]
							}) : null, useHeaderAsFooter && !reordering ? /* @__PURE__ */ jsxs("tr", {
								className: "border-t border-table-border bg-table-header text-xs font-semibold uppercase tracking-wider text-table-header-foreground",
								children: [
									hasBulkActions ? /* @__PURE__ */ jsx("th", {
										scope: "col",
										"data-vibe-pin": hasLeftPinned ? "left" : void 0,
										className: cn("w-14 min-w-14 px-2 py-3 text-center align-middle font-semibold text-table-header-foreground whitespace-nowrap select-none", hasLeftPinned && "vibe-table-pin-left"),
										children: renderBulkHeaderControl(false)
									}) : null,
									hasCollapsedCols ? /* @__PURE__ */ jsx("th", {
										scope: "col",
										className: cn("py-3 px-4", collapseToggleCellBreakpoint)
									}) : null,
									displayedColumns.map((col, colIdx) => renderSortableHeaderCell(col, "tfoot-th", colIdx))
								]
							}) : null]
						}) : null
					]
				})
			}),
			slots?.beforePagination,
			/* @__PURE__ */ jsx(MemoDataTablePagination, {
				tableId,
				pagination,
				paginationMethod,
				showDetails: showPaginationDetails,
				page: queryResult.currentPage,
				totalPages: queryResult.totalPages,
				totalItems: queryResult.totalItems,
				from: queryResult.from,
				to: queryResult.to,
				currentCount: currentRows.length,
				onPageChange: setPageSafe,
				keyboardShortcuts,
				isScopeActive,
				labels
			}),
			slots?.afterPagination,
			/* @__PURE__ */ jsx(DataTableBulkDock, {
				visible: showBulkDock,
				selectedKeys: activeSelectedKeys,
				totalItemsCount: queryResult.totalItems,
				canSelectAllAcrossPages: pagination && paginationMethod === "standard",
				selectAllAcrossPages: activeSelectAllAcrossPages,
				onSelectAllAcrossPages: selectAllRowsAcrossPages,
				onClearSelected: clearSelection,
				bulkActions,
				bulkActionsAsDropdown,
				renderBulkActions,
				helpers: bulkHelpers,
				onTriggerAction: handleTriggerBulkAction,
				labels
			}),
			slots?.afterWrapper,
			contextMenuState && typeof document !== "undefined" ? createPortal(/* @__PURE__ */ jsx("div", {
				ref: contextMenuRef,
				role: "menu",
				"aria-label": "Row actions",
				onKeyDown: (e) => handleMenuKeyDown(e, () => setContextMenuState(null)),
				style: {
					left: contextMenuState.x,
					top: contextMenuState.y
				},
				className: cn("vibe-context-menu fixed z-100 border border-border bg-popover text-popover-foreground p-1.5 shadow-xl animate-vibe-fade-up", CONTEXT_WIDTH_MAP[contextMenuWidth] ?? "w-48"),
				children: contextMenu ? contextMenu(contextMenuState.row, { close: () => setContextMenuState(null) }) : activeContextEntries?.map((entry, idx) => {
					if (entry.type === "label") return /* @__PURE__ */ jsx(DropdownLabel, {
						className: "normal-case tracking-normal",
						children: entry.label
					}, `ctx-lbl-${idx}`);
					if (entry.type === "separator") return /* @__PURE__ */ jsx(DropdownSeparator, {}, `ctx-sep-${idx}`);
					const rowRef = contextMenuState.row;
					const triggerEntry = async () => {
						if (closeContextMenuOnClick) setContextMenuState(null);
						const confirmCfg = normalizeConfirmConfig(entry.confirm, labels, Boolean(entry.destructive));
						if (confirmCfg) {
							if (!await requestConfirm(confirmCfg)) return;
						}
						if (entry.href && isSafeNavigationUrl(entry.href) && typeof window !== "undefined") window.open(entry.href, entry.target ?? "_blank", "noopener,noreferrer");
						await entry.onSelect?.(rowRef);
					};
					return /* @__PURE__ */ jsx(DropdownItem, {
						variant: entry.destructive ? "destructive" : "default",
						icon: entry.icon,
						disabled: entry.disabled,
						onClick: () => void triggerEntry(),
						children: entry.label
					}, entry.key ?? `ctx-item-${idx}`);
				})
			}), document.body) : null,
			/* @__PURE__ */ jsx(Modal, {
				open: confirmModalState.open,
				onOpenChange: (nextOpen) => {
					if (!nextOpen) settleFallbackConfirm(false);
				},
				size: "sm",
				title: confirmModalState.config.title ?? labels.confirmDeleteTitle,
				description: confirmModalState.config.message ?? labels.confirmDeleteMessage,
				footer: /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Button, {
					variant: "secondary",
					onClick: () => settleFallbackConfirm(false),
					children: confirmModalState.config.cancelText ?? labels.confirmDeleteCancel
				}), /* @__PURE__ */ jsx(Button, {
					variant: confirmModalState.config.confirmVariant ?? (confirmModalState.config.destructive ? "destructive" : "primary"),
					onClick: () => settleFallbackConfirm(true),
					children: confirmModalState.config.confirmText ?? labels.confirmDeleteConfirm
				})] })
			})
		]
	});
}
DataTable.displayName = "DataTable";
//#endregion
export { DataTable };
