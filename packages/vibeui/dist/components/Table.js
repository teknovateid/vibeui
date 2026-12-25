'use client';
import { cn } from "../lib/cn.js";
import { useOptionalVibeAlert } from "../lib/alert-context.js";
import { Button } from "./Button.js";
import { Empty } from "./Empty.js";
import { animateTableBody } from "../lib/motion-engine.js";
import "../lib/motion.js";
import { Modal } from "./Modal.js";
import "./Alert.js";
import { useShiftDragRowSelection } from "./datatable/useShiftDragRowSelection.js";
import { usePinnedColumns } from "./datatable/usePinnedColumns.js";
import { useTableColumnResize } from "./datatable/useTableColumnResize.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Table.tsx
var TableContext = React$1.createContext(null);
var TableSelectionContext = React$1.createContext(null);
var TableSectionContext = React$1.createContext(null);
var TEXT_COLLATOR = new Intl.Collator(void 0, {
	numeric: true,
	sensitivity: "base"
});
var tableRowCheckboxCache = /* @__PURE__ */ new WeakMap();
function moveDomNodeBefore(container, item, refNode) {
	const maybeMoveBefore = container.moveBefore;
	if (typeof maybeMoveBefore === "function") try {
		maybeMoveBefore.call(container, item, refNode);
		return;
	} catch {}
	if (refNode) refNode.before(item);
	else container.append(item);
}
function tableHasMergedCells(table) {
	return Array.from(table.querySelectorAll("th[colspan], td[colspan], th[rowspan], td[rowspan]")).some((cell) => {
		const cs = Number.parseInt(cell.getAttribute("colspan") || "1", 10);
		const rs = Number.parseInt(cell.getAttribute("rowspan") || "1", 10);
		return cs > 1 || rs > 1;
	});
}
function getHeaderColKey(th, idx) {
	return th.getAttribute("data-vibe-col-key") || (th.textContent || "").trim().toLowerCase().replace(/[^a-z0-9]+/g, "_") || String(idx);
}
function moveTableColumnDom(table, fromIdx, toIdx) {
	if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0 || tableHasMergedCells(table)) return false;
	const colgroup = table.querySelector(":scope > colgroup");
	if (colgroup) {
		const cols = Array.from(colgroup.children);
		const srcCol = cols[fromIdx];
		const refCol = toIdx > fromIdx ? cols[toIdx + 1] ?? null : cols[toIdx] ?? null;
		if (srcCol) moveDomNodeBefore(colgroup, srcCol, refCol);
	}
	table.querySelectorAll(":scope > thead > tr, :scope > tbody > tr, :scope > tfoot > tr").forEach((tr) => {
		const cells = Array.from(tr.children);
		const srcCell = cells[fromIdx];
		if (!srcCell) return;
		moveDomNodeBefore(tr, srcCell, toIdx > fromIdx ? cells[toIdx + 1] ?? null : cells[toIdx] ?? null);
	});
	return true;
}
function getBodyDataRows(table) {
	const tbody = table.querySelector("tbody");
	if (!tbody) return [];
	return Array.from(tbody.querySelectorAll("tr")).filter((row) => row.closest("table") === table && !row.classList.contains("vibe-table-empty") && !row.closest("tfoot"));
}
function getRowSelectionCheckbox(row) {
	const cached = tableRowCheckboxCache.get(row);
	if (cached !== void 0 && (cached === null || cached.isConnected !== false)) return cached;
	const boxes = row.querySelectorAll("input[type=\"checkbox\"]");
	let resolved = null;
	for (const cb of boxes) if (!cb.closest(".vibe-editable")) {
		resolved = cb;
		break;
	}
	tableRowCheckboxCache.set(row, resolved);
	return resolved;
}
function mergeRefs(...refs) {
	return (node) => {
		for (const ref of refs) if (typeof ref === "function") ref(node);
		else if (ref && typeof ref === "object") ref.current = node;
	};
}
var Table = React$1.forwardRef(function Table({ variant = "default", dense = false, size: controlledSize, onSizeChange, showSizeControl = false, hoverable = true, caption, wrapperClassName, containerClass, className, selectable = false, dragSelect, selectedKeys: controlledSelectedKeys, defaultSelectedKeys = [], onSelectionChange, resizable = false, minColumnWidth = 64, columnWidths: controlledColumnWidths, defaultColumnWidths, onColumnWidthsChange, reorderRows = false, onRowReorder, reorderColumns = false, onColumnReorder, storageKey, stickyHeader = false, stickyFooter = false, maxHeight, confirmUnselectLabels, dragLabels, animation = true, children, ...props }, ref) {
	const tableRef = React$1.useRef(null);
	const optionalAlert = useOptionalVibeAlert();
	const [uncontrolledSize, setUncontrolledSize] = React$1.useState(controlledSize ?? (dense ? "sm" : "md"));
	const isSizeControlled = controlledSize !== void 0 && onSizeChange !== void 0;
	const activeSize = isSizeControlled ? controlledSize : uncontrolledSize;
	const [uncontrolledSelected, setUncontrolledSelected] = React$1.useState(defaultSelectedKeys);
	const activeSelectedKeys = controlledSelectedKeys ?? uncontrolledSelected;
	const [orderedKeys, setOrderedKeys] = React$1.useState([]);
	const [statusAnnouncement, setStatusAnnouncement] = React$1.useState("");
	const [sortState, setSortState] = React$1.useState(null);
	const [confirmModalState, setConfirmModalState] = React$1.useState({
		open: false,
		count: 0,
		resolver: null
	});
	const seededInitialRowsRef = React$1.useRef(false);
	const [columnKeysOrder, setColumnKeysOrder] = React$1.useState([]);
	const columnMetaRef = React$1.useRef({});
	const [columnMetaVersion, setColumnMetaVersion] = React$1.useState(0);
	const registerColumnMeta = React$1.useCallback((key, meta) => {
		const prev = columnMetaRef.current[key];
		if (!prev || prev.minWidth !== meta.minWidth || prev.maxWidth !== meta.maxWidth || prev.width !== meta.width) {
			columnMetaRef.current[key] = meta;
			setColumnMetaVersion((v) => v + 1);
		}
	}, []);
	const hasDeclaredWidths = React$1.useMemo(() => {
		return Object.values(columnMetaRef.current).some((m) => m.width !== void 0 && m.width !== null);
	}, [columnMetaVersion]);
	React$1.useLayoutEffect(() => {
		const table = tableRef.current;
		if (!table || !resizable && !hasDeclaredWidths && !reorderColumns) return;
		const keys = Array.from(table.querySelectorAll("thead tr:first-child > th")).map((th, idx) => getHeaderColKey(th, idx));
		setColumnKeysOrder((prev) => prev.length === keys.length && prev.every((k, i) => k === keys[i]) ? prev : keys);
	}, [
		children,
		hasDeclaredWidths,
		reorderColumns,
		resizable
	]);
	const declaredWidths = React$1.useMemo(() => {
		const map = {};
		for (const [key, meta] of Object.entries(columnMetaRef.current)) if (meta.width !== void 0 && meta.width !== null) map[key] = meta.width;
		return map;
	}, [columnMetaVersion]);
	const { widths: activeColumnWidths, activeResizeKey, hasExplicitWidths, startResize, resetColumnWidth, resetAllWidths, handleResizeKeyDown } = useTableColumnResize({
		tableRef,
		enabled: resizable,
		columnKeys: columnKeysOrder,
		controlledWidths: controlledColumnWidths,
		defaultWidths: defaultColumnWidths,
		onWidthsChange: onColumnWidthsChange,
		minWidth: minColumnWidth,
		columnLimits: columnMetaRef.current,
		declaredWidths,
		storageKey,
		onAnnounce: setStatusAnnouncement
	});
	const handleSizeSelect = (next) => {
		if (!isSizeControlled) setUncontrolledSize(next);
		onSizeChange?.(next);
		setStatusAnnouncement(`Table size changed to ${next}`);
	};
	const rowKbStateRef = React$1.useRef(null);
	const colKbStateRef = React$1.useRef(null);
	const startRowReorderDrag = React$1.useCallback((row, handle, event) => {
		if (!reorderRows || event.button !== 0) return;
		const table = tableRef.current;
		if (!table) return;
		const fromIdx = getBodyDataRows(table).indexOf(row);
		if (fromIdx < 0) return;
		event.preventDefault();
		event.stopPropagation();
		const pointerId = event.pointerId;
		let targetIdx = fromIdx;
		const clearMarkers = () => {
			table.querySelectorAll("tr.vibe-table-drop-top, tr.vibe-table-drop-bottom").forEach((tr) => {
				tr.classList.remove("vibe-table-drop-top", "vibe-table-drop-bottom");
			});
		};
		const onMove = (e) => {
			if (e.pointerId !== pointerId) return;
			const currentRows = getBodyDataRows(table);
			clearMarkers();
			for (let i = 0; i < currentRows.length; i++) {
				const rect = currentRows[i].getBoundingClientRect();
				if (e.clientY < rect.top + rect.height / 2) {
					if (i !== fromIdx) currentRows[i].classList.add("vibe-table-drop-top");
					targetIdx = i > fromIdx ? i - 1 : i;
					return;
				}
			}
			const lastIdx = currentRows.length - 1;
			if (lastIdx >= 0 && lastIdx !== fromIdx) currentRows[lastIdx].classList.add("vibe-table-drop-bottom");
			targetIdx = lastIdx;
		};
		const cleanup = (commit) => {
			clearMarkers();
			row.classList.remove("vibe-table-row-dragging");
			document.body.classList.remove("vibe-body-table-reordering");
			document.removeEventListener("pointermove", onMove);
			document.removeEventListener("pointerup", onUp);
			document.removeEventListener("pointercancel", onCancel);
			document.removeEventListener("keydown", onEsc, true);
			try {
				if (handle.hasPointerCapture?.(pointerId)) handle.releasePointerCapture(pointerId);
			} catch {}
			if (commit && targetIdx !== fromIdx) {
				const tbody = row.parentElement;
				const currentRows = getBodyDataRows(table);
				const refNode = targetIdx > fromIdx ? currentRows[targetIdx + 1] ?? null : currentRows[targetIdx] ?? null;
				if (tbody) moveDomNodeBefore(tbody, row, refNode);
				handle.focus?.({ preventScroll: true });
				const nextValues = getBodyDataRows(table).map((r, i) => r.getAttribute("data-row-pk") ?? r.id ?? String(i));
				onRowReorder?.(fromIdx, targetIdx, nextValues);
				setStatusAnnouncement(`Row moved from position ${fromIdx + 1} to ${targetIdx + 1}`);
			} else if (!commit) setStatusAnnouncement("Reorder cancelled");
		};
		const onUp = (e) => {
			if (e.pointerId === pointerId) cleanup(true);
		};
		const onCancel = (e) => {
			if (e.pointerId === pointerId) cleanup(false);
		};
		const onEsc = (e) => {
			if (e.key === "Escape") {
				e.preventDefault();
				e.stopPropagation();
				cleanup(false);
			}
		};
		row.classList.add("vibe-table-row-dragging");
		document.body.classList.add("vibe-body-table-reordering");
		try {
			handle.setPointerCapture?.(pointerId);
		} catch {}
		document.addEventListener("pointermove", onMove);
		document.addEventListener("pointerup", onUp);
		document.addEventListener("pointercancel", onCancel);
		document.addEventListener("keydown", onEsc, true);
	}, [onRowReorder, reorderRows]);
	const handleRowReorderKeyDown = React$1.useCallback((row, handle, event) => {
		if (!reorderRows) return;
		const table = tableRef.current;
		const tbody = row.parentElement;
		if (!table || !tbody) return;
		if (event.key === " " || event.key === "Enter") {
			event.preventDefault();
			event.stopPropagation();
			if (!rowKbStateRef.current) {
				const rows = getBodyDataRows(table);
				rowKbStateRef.current = {
					row,
					handle,
					startIdx: rows.indexOf(row),
					snapshot: rows.slice()
				};
				handle.setAttribute("aria-pressed", "true");
				row.classList.add("vibe-table-row-dragging");
			} else {
				const st = rowKbStateRef.current;
				const endIdx = getBodyDataRows(table).indexOf(st.row);
				st.handle.setAttribute("aria-pressed", "false");
				st.row.classList.remove("vibe-table-row-dragging");
				rowKbStateRef.current = null;
				if (endIdx !== st.startIdx && endIdx >= 0) {
					const nextValues = getBodyDataRows(table).map((r, i) => r.getAttribute("data-row-pk") ?? r.id ?? String(i));
					onRowReorder?.(st.startIdx, endIdx, nextValues);
					setStatusAnnouncement(`Row moved from position ${st.startIdx + 1} to ${endIdx + 1}`);
				}
			}
			return;
		}
		if (event.key === "Escape" && rowKbStateRef.current) {
			event.preventDefault();
			event.stopPropagation();
			const st = rowKbStateRef.current;
			st.snapshot.forEach((r) => moveDomNodeBefore(tbody, r, null));
			st.handle.setAttribute("aria-pressed", "false");
			st.row.classList.remove("vibe-table-row-dragging");
			st.handle.focus?.({ preventScroll: true });
			rowKbStateRef.current = null;
			setStatusAnnouncement("Reorder cancelled");
			return;
		}
		if (rowKbStateRef.current && (event.key === "ArrowUp" || event.key === "ArrowDown")) {
			event.preventDefault();
			event.stopPropagation();
			const rows = getBodyDataRows(table);
			const idx = rows.indexOf(row);
			const nextIdx = event.key === "ArrowUp" ? Math.max(0, idx - 1) : Math.min(rows.length - 1, idx + 1);
			if (nextIdx !== idx) {
				moveDomNodeBefore(tbody, row, nextIdx > idx ? rows[nextIdx + 1] ?? null : rows[nextIdx]);
				row.scrollIntoView?.({
					block: "nearest",
					inline: "nearest"
				});
				handle.focus?.({ preventScroll: true });
			}
		}
	}, [onRowReorder, reorderRows]);
	const startColReorderDrag = React$1.useCallback((th, handle, event, immediate = true) => {
		if (!reorderColumns || event.button !== 0) return;
		const table = tableRef.current;
		if (!table || tableHasMergedCells(table)) return;
		const fromIdx = Array.from(table.querySelectorAll("thead tr:first-child > th")).indexOf(th);
		if (fromIdx < 0) return;
		if (immediate) {
			event.preventDefault();
			event.stopPropagation();
		}
		const pointerId = event.pointerId;
		const startX = event.clientX;
		let active = immediate;
		let targetIdx = fromIdx;
		const clearMarkers = () => {
			table.querySelectorAll("th.vibe-table-col-drop-start, th.vibe-table-col-drop-end").forEach((cell) => {
				cell.classList.remove("vibe-table-col-drop-start", "vibe-table-col-drop-end");
			});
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
			const currentThs = Array.from(table.querySelectorAll("thead tr:first-child > th"));
			const rtl = typeof getComputedStyle === "function" && getComputedStyle(table).direction === "rtl";
			clearMarkers();
			for (let i = 0; i < currentThs.length; i++) {
				const rect = currentThs[i].getBoundingClientRect();
				if (rtl ? e.clientX > rect.left + rect.width / 2 : e.clientX < rect.left + rect.width / 2) {
					if (i !== fromIdx) currentThs[i].classList.add("vibe-table-col-drop-start");
					targetIdx = i > fromIdx ? i - 1 : i;
					return;
				}
			}
			const lastIdx = currentThs.length - 1;
			if (lastIdx >= 0 && lastIdx !== fromIdx) currentThs[lastIdx].classList.add("vibe-table-col-drop-end");
			targetIdx = lastIdx;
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
			if (commit && targetIdx !== fromIdx && moveTableColumnDom(table, fromIdx, targetIdx)) {
				handle.focus?.({ preventScroll: true });
				const order = Array.from(table.querySelectorAll("thead tr:first-child > th")).map((cell, i) => getHeaderColKey(cell, i));
				setColumnKeysOrder(order);
				onColumnReorder?.(fromIdx, targetIdx, order);
				setStatusAnnouncement(`Column moved from position ${fromIdx + 1} to ${targetIdx + 1}`);
			} else if (!commit) setStatusAnnouncement("Reorder cancelled");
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
	}, [onColumnReorder, reorderColumns]);
	const handleColReorderKeyDown = React$1.useCallback((th, handle, event) => {
		if (!reorderColumns) return;
		const table = tableRef.current;
		if (!table || tableHasMergedCells(table)) return;
		if (event.key === " " || event.key === "Enter") {
			event.preventDefault();
			event.stopPropagation();
			if (!colKbStateRef.current) {
				const ths = Array.from(table.querySelectorAll("thead tr:first-child > th"));
				colKbStateRef.current = {
					th,
					handle,
					startIdx: ths.indexOf(th)
				};
				handle.setAttribute("aria-pressed", "true");
				th.classList.add("vibe-table-col-dragging");
			} else {
				const st = colKbStateRef.current;
				const ths = Array.from(table.querySelectorAll("thead tr:first-child > th"));
				const endIdx = ths.indexOf(st.th);
				st.handle.setAttribute("aria-pressed", "false");
				st.th.classList.remove("vibe-table-col-dragging");
				colKbStateRef.current = null;
				if (endIdx !== st.startIdx && endIdx >= 0) {
					const order = ths.map((cell, i) => getHeaderColKey(cell, i));
					setColumnKeysOrder(order);
					onColumnReorder?.(st.startIdx, endIdx, order);
					setStatusAnnouncement(`Column moved from position ${st.startIdx + 1} to ${endIdx + 1}`);
				}
			}
			return;
		}
		if (event.key === "Escape" && colKbStateRef.current) {
			event.preventDefault();
			event.stopPropagation();
			const st = colKbStateRef.current;
			const curIdx = Array.from(table.querySelectorAll("thead tr:first-child > th")).indexOf(st.th);
			if (curIdx !== st.startIdx && curIdx >= 0) moveTableColumnDom(table, curIdx, st.startIdx);
			st.handle.setAttribute("aria-pressed", "false");
			st.th.classList.remove("vibe-table-col-dragging");
			st.handle.focus?.({ preventScroll: true });
			colKbStateRef.current = null;
			setStatusAnnouncement("Reorder cancelled");
			return;
		}
		if (colKbStateRef.current && (event.key === "ArrowLeft" || event.key === "ArrowRight")) {
			event.preventDefault();
			event.stopPropagation();
			const rtl = typeof getComputedStyle === "function" && getComputedStyle(table).direction === "rtl";
			const ths = Array.from(table.querySelectorAll("thead tr:first-child > th"));
			const idx = ths.indexOf(th);
			const dir = (event.key === "ArrowRight" ? 1 : -1) * (rtl ? -1 : 1);
			const nextIdx = Math.max(0, Math.min(ths.length - 1, idx + dir));
			if (nextIdx !== idx && moveTableColumnDom(table, idx, nextIdx)) handle.focus?.({ preventScroll: true });
		}
	}, [onColumnReorder, reorderColumns]);
	const commitSelection = React$1.useCallback((nextKeys, announce = true) => {
		if (controlledSelectedKeys === void 0) setUncontrolledSelected(nextKeys);
		onSelectionChange?.(nextKeys);
		if (announce) setStatusAnnouncement(nextKeys.length > 0 ? `${nextKeys.length} rows selected` : "Selection cleared");
	}, [controlledSelectedKeys, onSelectionChange]);
	const requestConfirm = React$1.useCallback((count) => {
		const title = confirmUnselectLabels?.title ?? "Deselect Data?";
		const message = (confirmUnselectLabels?.message ?? "Are you sure you want to clear :count selected items?").replace(":count", String(count));
		const confirmText = confirmUnselectLabels?.confirm ?? "Deselect";
		const cancelText = confirmUnselectLabels?.cancel ?? "Cancel";
		if (optionalAlert) return optionalAlert.confirm({
			title,
			message,
			confirmText,
			cancelText,
			destructive: true
		});
		return new Promise((resolve) => {
			setConfirmModalState({
				open: true,
				count,
				resolver: resolve
			});
		});
	}, [confirmUnselectLabels, optionalAlert]);
	const syncOrderedAndCheckboxes = React$1.useCallback((activeKeys) => {
		const table = tableRef.current;
		if (!table || !selectable) return;
		const rows = getBodyDataRows(table);
		const activeSet = new Set(activeKeys);
		const keys = [];
		let selectedCountOnTable = 0;
		rows.forEach((row, idx) => {
			const pk = row.getAttribute("data-row-pk") ?? row.id ?? String(idx);
			if (!row.hasAttribute("data-row-pk")) row.setAttribute("data-row-pk", pk);
			keys.push(pk);
			const isSelected = activeSet.has(pk);
			if (isSelected) selectedCountOnTable++;
			const cb = getRowSelectionCheckbox(row);
			if (cb && cb.checked !== isSelected) cb.checked = isSelected;
		});
		setOrderedKeys((prev) => prev.length === keys.length && prev.every((k, i) => k === keys[i]) ? prev : keys);
		const masterCb = table.querySelector("thead input[type=\"checkbox\"]");
		if (masterCb && masterCb.closest("table") === table && keys.length > 0) {
			masterCb.checked = selectedCountOnTable > 0 && selectedCountOnTable === keys.length;
			masterCb.indeterminate = selectedCountOnTable > 0 && selectedCountOnTable < keys.length;
		}
	}, [selectable]);
	const selectableKeySet = React$1.useMemo(() => new Set(orderedKeys), [orderedKeys]);
	useShiftDragRowSelection({
		tableRef,
		enabled: selectable && (dragSelect ?? true),
		escapeEnabled: selectable,
		orderedKeys,
		selectableKeys: selectableKeySet,
		selectedKeys: activeSelectedKeys,
		selectedTotalCount: activeSelectedKeys.length,
		onCommitSelection: (nextKeys) => commitSelection(nextKeys, true),
		onRequestEscapeConfirm: async (count) => {
			if (await requestConfirm(count)) commitSelection([], true);
		},
		formatDragLabel: (selectMode, rangeCount) => (selectMode ? dragLabels?.selecting ?? "Selecting :count rows" : dragLabels?.deselecting ?? "Deselecting :count rows").replace(":count", String(rangeCount))
	});
	React$1.useLayoutEffect(() => {
		if (!animation) return;
		animateTableBody(tableRef.current?.tBodies?.[0]);
	}, [animation]);
	React$1.useLayoutEffect(() => {
		const table = tableRef.current;
		if (!table || !selectable) return;
		if (!seededInitialRowsRef.current && controlledSelectedKeys === void 0 && defaultSelectedKeys.length === 0) {
			seededInitialRowsRef.current = true;
			const rows = getBodyDataRows(table);
			const preselected = [];
			rows.forEach((row, idx) => {
				const pk = row.getAttribute("data-row-pk") ?? row.id ?? String(idx);
				const cb = getRowSelectionCheckbox(row);
				if (row.classList.contains("is-selected") || cb?.checked) preselected.push(pk);
			});
			if (preselected.length > 0) {
				setUncontrolledSelected(preselected);
				syncOrderedAndCheckboxes(preselected);
				return;
			}
		}
		syncOrderedAndCheckboxes(activeSelectedKeys);
	}, [
		activeSelectedKeys,
		children,
		controlledSelectedKeys,
		defaultSelectedKeys.length,
		selectable,
		syncOrderedAndCheckboxes
	]);
	const activeSelectedKeysRef = React$1.useRef(activeSelectedKeys);
	const orderedKeysRef = React$1.useRef(orderedKeys);
	activeSelectedKeysRef.current = activeSelectedKeys;
	orderedKeysRef.current = orderedKeys;
	const onCheckboxChange = React$1.useCallback((cb) => {
		const table = tableRef.current;
		if (!table || !selectable || cb.closest(".vibe-editable")) return;
		const thead = table.querySelector("thead");
		if (thead && thead.contains(cb)) {
			const nextChecked = Boolean(cb.checked);
			commitSelection(nextChecked ? [...orderedKeysRef.current] : [], true);
			return;
		}
		const row = cb.closest("tr[data-row-pk]");
		if (!row) return;
		const pk = row.getAttribute("data-row-pk") ?? "";
		if (!pk) return;
		const currentKeys = activeSelectedKeysRef.current;
		const next = cb.checked ? Array.from(/* @__PURE__ */ new Set([...currentKeys, pk])) : currentKeys.filter((k) => k !== pk);
		commitSelection(next, true);
	}, [commitSelection, selectable]);
	const handleNativeChange = (event) => {
		const target = event.target;
		if (target instanceof HTMLInputElement && target.type === "checkbox") onCheckboxChange(target);
	};
	const onTriggerDomSort = React$1.useCallback((th) => {
		const table = tableRef.current;
		if (!table) return;
		const tbody = table.querySelector("tbody");
		if (!tbody) return;
		const colIndex = th.cellIndex;
		setSortState((prev) => {
			const nextDir = prev && prev.colIndex === colIndex && prev.direction === "asc" ? "desc" : "asc";
			const rows = getBodyDataRows(table);
			if (rows.length > 1) {
				const getVal = (row) => {
					const cell = row.children[colIndex];
					if (!cell) return "";
					if (cell.dataset && cell.dataset.value !== void 0) return String(cell.dataset.value).trim();
					const timeEl = cell.querySelector("time[datetime]");
					if (timeEl) {
						const dt = timeEl.getAttribute("datetime");
						if (dt !== null && dt !== "") return dt.trim();
					}
					return (cell.innerText || cell.textContent || "").trim();
				};
				const cleanVal = (v) => v.replace(/[$€£¥%,\s]/g, "");
				const isNumeric = (v) => {
					if (!v.trim()) return false;
					const cleaned = cleanVal(v);
					return !Number.isNaN(Number(cleaned)) && !Number.isNaN(Number.parseFloat(cleaned));
				};
				const isColNumeric = rows.every((r) => {
					const v = getVal(r);
					return v === "" || isNumeric(v);
				});
				rows.sort((a, b) => {
					const va = getVal(a);
					const vb = getVal(b);
					if (isColNumeric) {
						const na = isNumeric(va) ? Number.parseFloat(cleanVal(va)) : 0;
						const nb = isNumeric(vb) ? Number.parseFloat(cleanVal(vb)) : 0;
						return nextDir === "asc" ? na - nb : nb - na;
					}
					const cmp = TEXT_COLLATOR.compare(va, vb);
					return nextDir === "asc" ? cmp : -cmp;
				});
				const maybeMoveBefore = tbody.moveBefore;
				if (typeof maybeMoveBefore === "function") rows.forEach((row) => maybeMoveBefore.call(tbody, row, null));
				else {
					const frag = document.createDocumentFragment();
					rows.forEach((row) => frag.appendChild(row));
					tbody.appendChild(frag);
				}
			}
			const headerText = (th.innerText || th.textContent || "").trim() || `Column ${colIndex + 1}`;
			setStatusAnnouncement(`Sorted by ${headerText}, ${nextDir === "asc" ? "ascending" : "descending"}, ${rows.length} rows`);
			return {
				colIndex,
				direction: nextDir
			};
		});
	}, []);
	const registerRowKey = React$1.useCallback((_key, _defaultSelected) => {}, []);
	const normalizedMaxHeight = maxHeight !== void 0 && maxHeight !== null && String(maxHeight).trim() !== "" ? typeof maxHeight === "number" || /^\d+(?:\.\d+)?$/.test(String(maxHeight).trim()) ? `${String(maxHeight).trim()}px` : String(maxHeight).trim() : void 0;
	const hasExplicitHeightClass = /(?:^|\s)(?:!?(?:max-h|h)-)/.test(`${wrapperClassName ?? ""} ${containerClass ?? ""}`);
	const overflowClass = Boolean(normalizedMaxHeight || stickyHeader || stickyFooter || hasExplicitHeightClass) ? "vibe-table-scrollable overflow-auto" : "overflow-x-auto";
	usePinnedColumns(tableRef, {
		hasPinnedClass: "vibe-table-has-pinned",
		deps: [
			columnKeysOrder,
			activeColumnWidths,
			activeSize,
			children
		]
	});
	const containerSurface = variant === "flush" ? `vibe-table-flush w-full ${overflowClass}` : `w-full ${overflowClass} border border-table-border bg-card text-card-foreground shadow-2xs`;
	const variantClasses = (() => {
		if (variant === "striped") return "[&_tbody_tr:nth-child(even)]:bg-muted/40 dark:[&_tbody_tr:nth-child(even)]:bg-muted/20";
		if (variant === "bordered") return "border-collapse [&_th]:border [&_th]:border-table-border [&_td]:border [&_td]:border-table-border";
		return "";
	})();
	const confirmMsg = (confirmUnselectLabels?.message ?? "Are you sure you want to clear :count selected items?").replace(":count", String(confirmModalState.count));
	const activeSelectedSet = React$1.useMemo(() => new Set(activeSelectedKeys), [activeSelectedKeys]);
	const tableContextValue = React$1.useMemo(() => ({
		selectable,
		registerRowKey,
		sortState,
		onTriggerDomSort,
		onCheckboxChange,
		resizable,
		reorderRows,
		reorderColumns,
		columnWidths: activeColumnWidths,
		activeResizeKey,
		registerColumnMeta,
		startResize,
		resetColumnWidth,
		handleResizeKeyDown,
		startColReorderDrag,
		handleColReorderKeyDown,
		startRowReorderDrag,
		handleRowReorderKeyDown
	}), [
		selectable,
		registerRowKey,
		sortState,
		onTriggerDomSort,
		onCheckboxChange,
		resizable,
		reorderRows,
		reorderColumns,
		activeColumnWidths,
		activeResizeKey,
		registerColumnMeta,
		startResize,
		resetColumnWidth,
		handleResizeKeyDown,
		startColReorderDrag,
		handleColReorderKeyDown,
		startRowReorderDrag,
		handleRowReorderKeyDown
	]);
	return /* @__PURE__ */ jsx(TableContext.Provider, {
		value: tableContextValue,
		children: /* @__PURE__ */ jsxs(TableSelectionContext.Provider, {
			value: activeSelectedSet,
			children: [
				showSizeControl ? /* @__PURE__ */ jsxs("div", {
					className: "vibe-table-toolbar mb-2 flex flex-wrap items-center justify-between gap-2 text-xs",
					children: [/* @__PURE__ */ jsx("div", {
						className: "inline-flex items-center gap-0.5 rounded-lg border border-border bg-muted/40 p-0.5",
						role: "group",
						"aria-label": "Table size",
						children: [
							["sm", "Compact"],
							["md", "Default"],
							["lg", "Relaxed"]
						].map(([sz, label]) => /* @__PURE__ */ jsx("button", {
							type: "button",
							"aria-pressed": activeSize === sz,
							onClick: () => handleSizeSelect(sz),
							className: cn("rounded-md px-2.5 py-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", activeSize === sz ? "bg-background text-foreground shadow-2xs" : "text-muted-foreground hover:text-foreground"),
							children: label
						}, sz))
					}), resizable && hasExplicitWidths ? /* @__PURE__ */ jsx(Button, {
						type: "button",
						variant: "secondary",
						size: "xs",
						onClick: resetAllWidths,
						children: "Reset widths"
					}) : null]
				}) : null,
				/* @__PURE__ */ jsxs("div", {
					role: "region",
					tabIndex: 0,
					"aria-label": typeof caption === "string" ? caption : "Table",
					style: normalizedMaxHeight ? { "--vibe-table-max-height": normalizedMaxHeight } : void 0,
					className: cn("vibe-table-wrapper focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", containerSurface, containerClass, wrapperClassName),
					children: [/* @__PURE__ */ jsx("div", {
						className: "vibe-table-status sr-only",
						role: "status",
						"aria-live": "polite",
						children: statusAnnouncement
					}), /* @__PURE__ */ jsxs("table", {
						ref: mergeRefs(tableRef, ref),
						onChange: handleNativeChange,
						...animation ? {} : { "vibe:table:animation": "false" },
						className: cn("vibe-table w-full text-left caption-bottom select-text", `vibe-table-size-${activeSize}`, selectable && "vibe-table-selectable vibe-datatable-drag-select", resizable && "vibe-table-resizable", reorderColumns && "vibe-table-col-reorder", hasExplicitWidths && "vibe-table-resized", stickyHeader && "vibe-table-sticky-header", stickyFooter && "vibe-table-sticky-footer", variantClasses, hoverable && "[&_tbody_tr]:transition-colors [&_tbody_tr:hover]:bg-table-row-hover", className),
						...props,
						children: [
							caption ? /* @__PURE__ */ jsx("caption", {
								className: "mt-4 text-xs text-muted-foreground p-3",
								children: caption
							}) : null,
							(resizable || hasDeclaredWidths) && columnKeysOrder.length > 0 ? /* @__PURE__ */ jsx("colgroup", { children: columnKeysOrder.map((key) => {
								if (resizable) return /* @__PURE__ */ jsx("col", {}, key);
								const explicit = activeColumnWidths[key];
								const declared = columnMetaRef.current[key]?.width;
								const styleWidth = explicit !== void 0 ? `${explicit}px` : declared !== void 0 ? typeof declared === "number" ? `${declared}px` : declared : void 0;
								return /* @__PURE__ */ jsx("col", { style: styleWidth ? { width: styleWidth } : void 0 }, key);
							}) }) : null,
							children
						]
					})]
				}),
				!optionalAlert ? /* @__PURE__ */ jsx(Modal, {
					open: confirmModalState.open,
					onOpenChange: (nextOpen) => {
						if (!nextOpen) {
							confirmModalState.resolver?.(false);
							setConfirmModalState({
								open: false,
								count: 0,
								resolver: null
							});
						}
					},
					size: "sm",
					title: confirmUnselectLabels?.title ?? "Deselect Data?",
					description: confirmMsg,
					footer: /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Button, {
						variant: "secondary",
						onClick: () => {
							confirmModalState.resolver?.(false);
							setConfirmModalState({
								open: false,
								count: 0,
								resolver: null
							});
						},
						children: confirmUnselectLabels?.cancel ?? "Cancel"
					}), /* @__PURE__ */ jsx(Button, {
						variant: "destructive",
						onClick: () => {
							confirmModalState.resolver?.(true);
							setConfirmModalState({
								open: false,
								count: 0,
								resolver: null
							});
						},
						children: confirmUnselectLabels?.confirm ?? "Deselect"
					})] })
				}) : null
			]
		})
	});
});
Table.displayName = "Table";
var TableHeader = React$1.forwardRef(function TableHeader({ sticky = false, className, ...props }, ref) {
	return /* @__PURE__ */ jsx(TableSectionContext.Provider, {
		value: "header",
		children: /* @__PURE__ */ jsx("thead", {
			ref,
			className: cn("vibe-table-header border-b border-table-border bg-table-header text-table-header-foreground font-medium text-xs", sticky && "sticky top-0 bg-table-header z-10 shadow-2xs", className),
			...props
		})
	});
});
TableHeader.displayName = "TableHeader";
var TableBody = React$1.forwardRef(function TableBody({ className, ...props }, ref) {
	return /* @__PURE__ */ jsx(TableSectionContext.Provider, {
		value: "body",
		children: /* @__PURE__ */ jsx("tbody", {
			ref,
			className: cn("vibe-table-rows divide-y divide-table-border text-foreground", className),
			...props
		})
	});
});
TableBody.displayName = "TableBody";
var TableFooter = React$1.forwardRef(function TableFooter({ sticky = false, className, ...props }, ref) {
	return /* @__PURE__ */ jsx(TableSectionContext.Provider, {
		value: "footer",
		children: /* @__PURE__ */ jsx("tfoot", {
			ref,
			className: cn("vibe-table-footer border-t-2 border-table-border bg-table-footer font-medium text-xs text-table-header-foreground", sticky && "sticky bottom-0 bg-table-footer z-15 shadow-2xs", className),
			...props
		})
	});
});
TableFooter.displayName = "TableFooter";
var TableRow = React$1.forwardRef(function TableRow({ selected = false, clickable = false, value, reorderable, className, children, ...props }, ref) {
	const rowRef = React$1.useRef(null);
	const tableCtx = React$1.useContext(TableContext);
	const selectedSet = React$1.useContext(TableSelectionContext);
	const sectionCtx = React$1.useContext(TableSectionContext);
	const rowPk = value !== void 0 ? String(value) : void 0;
	const isSelected = Boolean(selected || rowPk && tableCtx?.selectable && selectedSet?.has(rowPk));
	const isRowReorderable = sectionCtx === "body" && (reorderable ?? Boolean(tableCtx?.reorderRows));
	const enhancedChildren = React$1.useMemo(() => {
		if (!isRowReorderable || !tableCtx) return children;
		const arr = React$1.Children.toArray(children);
		if (arr.length === 0) return children;
		const first = arr[0];
		if (!React$1.isValidElement(first)) return children;
		const firstProps = first.props;
		const grip = /* @__PURE__ */ jsx("button", {
			type: "button",
			"aria-pressed": "false",
			"aria-label": `Reorder row ${rowPk ?? ""}`.trim(),
			title: "Reorder row (Space to pick up, arrows to move)",
			onPointerDown: (e) => {
				if (rowRef.current) tableCtx.startRowReorderDrag(rowRef.current, e.currentTarget, e);
			},
			onKeyDown: (e) => {
				if (rowRef.current) tableCtx.handleRowReorderKeyDown(rowRef.current, e.currentTarget, e);
			},
			onClick: (e) => e.stopPropagation(),
			className: "vibe-table-reorder-handle inline-flex items-center justify-center size-5 mr-1.5 -ml-1 rounded text-muted-foreground/60 hover:text-foreground hover:bg-muted/80 align-middle focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
			children: /* @__PURE__ */ jsxs("svg", {
				className: "size-3.5 pointer-events-none",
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
		}, "__vibe_row_grip");
		arr[0] = React$1.cloneElement(first, { children: /* @__PURE__ */ jsxs(Fragment, { children: [grip, firstProps.children] }) });
		return arr;
	}, [
		children,
		isRowReorderable,
		rowPk,
		tableCtx
	]);
	return /* @__PURE__ */ jsx("tr", {
		ref: mergeRefs(rowRef, ref),
		"data-row-pk": rowPk,
		"aria-selected": tableCtx?.selectable ? isSelected ? "true" : "false" : void 0,
		className: cn("vibe-table-row group/row transition-colors", isSelected && "is-selected bg-primary/5 hover:bg-primary/10 dark:bg-primary/10 dark:hover:bg-primary/15", clickable && "cursor-pointer active:bg-muted/70", className),
		...props,
		children: enhancedChildren
	});
});
TableRow.displayName = "TableRow";
var TableHead = React$1.forwardRef(function TableHead({ align = "left", sortable = false, sorted, direction = null, onSort, columnKey, width, minWidth, maxWidth, resizable, reorderable, pin, scope, style, className, children, ...props }, ref) {
	const thRef = React$1.useRef(null);
	const tableCtx = React$1.useContext(TableContext);
	const labelText = typeof children === "string" ? children : "";
	const resolvedKey = columnKey || (labelText ? labelText.trim().toLowerCase().replace(/[^a-z0-9]+/g, "_") : "");
	React$1.useLayoutEffect(() => {
		if (!tableCtx || !resolvedKey) return;
		if (width !== void 0 || minWidth !== void 0 || maxWidth !== void 0) tableCtx.registerColumnMeta(resolvedKey, {
			width,
			minWidth,
			maxWidth
		});
	}, [
		maxWidth,
		minWidth,
		resolvedKey,
		tableCtx,
		width
	]);
	const isControlledSort = sorted !== void 0 || onSort !== void 0;
	const isDomMatch = !isControlledSort && Boolean(sortable && thRef.current && tableCtx?.sortState && thRef.current.cellIndex === tableCtx.sortState.colIndex);
	const activeSorted = isControlledSort ? Boolean(sorted) : isDomMatch;
	const activeDirection = isControlledSort ? direction : isDomMatch ? tableCtx?.sortState?.direction ?? null : null;
	const isResizable = resizable ?? Boolean(tableCtx?.resizable);
	const isReorderable = reorderable ?? Boolean(tableCtx?.reorderColumns);
	const alignClass = align === "center" ? "text-center" : align === "right" ? "text-right" : "text-left";
	const sortedClass = activeSorted && activeDirection === "asc" ? "is-sorted-asc" : activeSorted && activeDirection === "desc" ? "is-sorted-desc" : "";
	const mergedStyle = !isResizable && width !== void 0 ? {
		width: typeof width === "number" ? `${width}px` : width,
		...style
	} : style;
	const resolvedPin = pin === "left" || pin === "right" ? pin : void 0;
	return /* @__PURE__ */ jsxs("th", {
		ref: mergeRefs(thRef, ref),
		scope: scope ?? "col",
		"data-vibe-col-key": resolvedKey || void 0,
		"data-vibe-pin": resolvedPin,
		"aria-sort": sortable && activeSorted && activeDirection ? activeDirection === "asc" ? "ascending" : "descending" : void 0,
		style: mergedStyle,
		onPointerDown: isReorderable && tableCtx ? (e) => {
			if (e.target?.closest(".vibe-table-resize-handle, .vibe-table-col-handle, input, select, textarea, label")) return;
			tableCtx.startColReorderDrag(e.currentTarget, e.currentTarget, e, false);
		} : void 0,
		className: cn("vibe-table-column font-semibold text-foreground select-none transition-colors whitespace-nowrap", alignClass, sortable && "vibe-table-column-sortable group/col hover:text-foreground/90 cursor-pointer", !resolvedPin && (isResizable || isReorderable) && "relative", resolvedPin && `vibe-table-pin-${resolvedPin}`, sortedClass, className),
		...props,
		children: [
			isReorderable && tableCtx ? /* @__PURE__ */ jsx("button", {
				type: "button",
				"aria-pressed": "false",
				"aria-label": `Reorder column ${labelText || resolvedKey}`,
				title: "Reorder column (Space to pick up, left/right arrows to move)",
				onPointerDown: (e) => {
					if (thRef.current) tableCtx.startColReorderDrag(thRef.current, e.currentTarget, e, true);
				},
				onKeyDown: (e) => {
					if (thRef.current) tableCtx.handleColReorderKeyDown(thRef.current, e.currentTarget, e);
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
				className: cn("inline-flex items-center gap-1 w-full min-w-0", align === "center" ? "justify-center" : align === "right" ? "justify-end" : "justify-start"),
				children: sortable ? /* @__PURE__ */ jsxs("button", {
					type: "button",
					"aria-description": "Sortable",
					onClick: () => {
						if (onSort) onSort();
						else if (thRef.current) tableCtx?.onTriggerDomSort(thRef.current);
					},
					className: cn("inline-flex items-center gap-1.5 min-w-0 flex-1 font-semibold text-foreground select-none cursor-pointer group/col hover:text-foreground/90 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm", align === "center" ? "justify-center" : align === "right" ? "justify-end" : "justify-start"),
					children: [/* @__PURE__ */ jsx("span", {
						className: "truncate",
						children
					}), /* @__PURE__ */ jsx("span", {
						className: "inline-flex shrink-0",
						"aria-hidden": "true",
						children: activeSorted && activeDirection === "asc" ? /* @__PURE__ */ jsx("svg", {
							className: "size-3.5 text-primary",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M19 15l-7-6-7 6" })
						}) : activeSorted && activeDirection === "desc" ? /* @__PURE__ */ jsx("svg", {
							className: "size-3.5 text-primary",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
						}) : /* @__PURE__ */ jsx("svg", {
							className: "size-3.5 text-muted-foreground/40 group-hover/col:text-muted-foreground transition-colors",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: "1.5",
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M16 9.5l-4-4-4 4M8 14.5l4 4 4-4" })
						})
					})]
				}) : /* @__PURE__ */ jsx("span", {
					className: "truncate",
					children
				})
			}),
			isResizable && tableCtx ? /* @__PURE__ */ jsx("button", {
				type: "button",
				role: "separator",
				"aria-orientation": "vertical",
				"aria-label": `Resize column ${labelText || resolvedKey}`,
				onPointerDown: (e) => {
					if (thRef.current) {
						const key = resolvedKey || String(thRef.current.cellIndex);
						tableCtx.startResize(key, thRef.current.cellIndex, e);
					}
				},
				onDoubleClick: (e) => {
					e.stopPropagation();
					if (thRef.current) {
						const key = resolvedKey || String(thRef.current.cellIndex);
						tableCtx.resetColumnWidth(key);
					}
				},
				onKeyDown: (e) => {
					if (thRef.current) {
						const key = resolvedKey || String(thRef.current.cellIndex);
						tableCtx.handleResizeKeyDown(key, thRef.current.cellIndex, e);
					}
				},
				onClick: (e) => e.stopPropagation(),
				className: cn("vibe-table-resize-handle", resolvedKey && tableCtx.activeResizeKey === resolvedKey && "is-resizing")
			}) : null
		]
	});
});
TableHead.displayName = "TableHead";
var TableCell = React$1.forwardRef(function TableCell({ align = "left", variant = "default", nowrap = false, pin, className, ...props }, ref) {
	const resolvedPin = pin === "left" || pin === "right" ? pin : void 0;
	return /* @__PURE__ */ jsx("td", {
		ref,
		"data-vibe-pin": resolvedPin,
		className: cn("vibe-table-cell align-middle", align === "center" ? "text-center" : align === "right" ? "text-right" : "text-left", variant === "strong" ? "font-semibold text-foreground" : variant === "muted" ? "text-muted-foreground" : "text-foreground", nowrap && "whitespace-nowrap", resolvedPin && `vibe-table-pin-${resolvedPin}`, className),
		...props
	});
});
TableCell.displayName = "TableCell";
var TableEmpty = React$1.forwardRef(function TableEmpty({ colSpan = 100, title = "No data available", description, icon = "search", variant = "compact", size = "md", actions, children, className, ...props }, ref) {
	return /* @__PURE__ */ jsx("tr", {
		ref,
		className: cn("vibe-table-row vibe-table-empty hover:bg-transparent!", className),
		...props,
		children: /* @__PURE__ */ jsx("td", {
			colSpan,
			className: "p-0",
			children: /* @__PURE__ */ jsx(Empty, {
				variant,
				size,
				icon,
				titleTag: "p",
				title,
				description,
				actions,
				className: "py-12 px-4",
				children
			})
		})
	});
});
TableEmpty.displayName = "TableEmpty";
var TablePagination = React$1.forwardRef(function TablePagination({ page, totalPages, onPageChange, totalItems, className }, ref) {
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("flex flex-wrap items-center justify-between gap-3 px-1 pt-3 text-xs text-muted-foreground", className),
		children: [/* @__PURE__ */ jsxs("div", { children: [
			"Page ",
			/* @__PURE__ */ jsx("span", {
				className: "font-semibold text-foreground",
				children: page
			}),
			" of",
			" ",
			/* @__PURE__ */ jsx("span", {
				className: "font-semibold text-foreground",
				children: Math.max(1, totalPages)
			}),
			totalItems !== void 0 ? ` (${totalItems} items)` : null
		] }), /* @__PURE__ */ jsxs("div", {
			className: "flex items-center gap-1.5",
			children: [/* @__PURE__ */ jsx(Button, {
				variant: "secondary",
				size: "xs",
				disabled: page <= 1,
				onClick: () => onPageChange(Math.max(1, page - 1)),
				children: "Previous"
			}), /* @__PURE__ */ jsx(Button, {
				variant: "secondary",
				size: "xs",
				disabled: page >= totalPages,
				onClick: () => onPageChange(Math.min(totalPages, page + 1)),
				children: "Next"
			})]
		})]
	});
});
TablePagination.displayName = "TablePagination";
//#endregion
export { Table, TableBody, TableCell, TableEmpty, TableFooter, TableHead, TableHeader, TablePagination, TableRow };
