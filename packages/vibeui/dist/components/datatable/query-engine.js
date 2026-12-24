'use client';
import * as React$1 from "react";
//#region src/components/datatable/query-engine.ts
var TEXT_COLLATOR = new Intl.Collator(void 0, {
	numeric: true,
	sensitivity: "base"
});
function resolveColumnRawValue(row, column) {
	if (typeof column.accessor === "function") return column.accessor(row);
	const key = column.accessor ?? column.key;
	if (row !== null && typeof row === "object") return row[key];
}
function resolveColumnSearchText(row, column) {
	if (typeof column.searchValue === "function") return String(column.searchValue(row) ?? "");
	const raw = resolveColumnRawValue(row, column);
	if (raw === null || raw === void 0) return "";
	if (raw instanceof Date) return raw.toISOString();
	if (typeof raw === "object") return JSON.stringify(raw);
	return String(raw);
}
function resolveColumnSortValue(row, column) {
	if (typeof column.sortValue === "function") return column.sortValue(row);
	const raw = resolveColumnRawValue(row, column);
	if (raw instanceof Date || typeof raw === "number" || typeof raw === "string") return raw;
	if (typeof raw === "boolean") return raw ? 1 : 0;
	if (raw === null || raw === void 0) return null;
	return String(raw);
}
function compareValues(a, b, sortType = "auto") {
	if (a == null && b == null) return 0;
	if (a == null) return 1;
	if (b == null) return -1;
	if (sortType === "number" || typeof a === "number" && typeof b === "number") {
		const na = Number(a);
		const nb = Number(b);
		if (!Number.isNaN(na) && !Number.isNaN(nb)) return na - nb;
	}
	if (sortType === "date" || a instanceof Date && b instanceof Date) {
		const ta = a instanceof Date ? a.getTime() : Date.parse(String(a));
		const tb = b instanceof Date ? b.getTime() : Date.parse(String(b));
		if (!Number.isNaN(ta) && !Number.isNaN(tb)) return ta - tb;
	}
	return TEXT_COLLATOR.compare(String(a), String(b));
}
function getDefaultFilterValues(filters) {
	const defaults = {};
	for (const f of filters) if (f.defaultValue !== void 0) defaults[f.key] = f.defaultValue;
	else if (f.type === "multi-select") defaults[f.key] = [];
	else if (f.type === "date-range" || f.type === "number-range") defaults[f.key] = ["", ""];
	else defaults[f.key] = "";
	return defaults;
}
function isFilterValueActive(filter, val) {
	if (val === void 0 || val === null) return false;
	if (Array.isArray(val)) return filter.type === "multi-select" ? val.length > 0 : Boolean(val[0]?.trim() || val[1]?.trim());
	return String(val).trim() !== "";
}
function formatFilterPillValue(filter, val) {
	if (val === void 0 || val === null) return "";
	if (filter.type === "select") return filter.options.find((o) => o.value === val)?.label ?? String(val);
	if (filter.type === "multi-select" && Array.isArray(val)) return val.map((v) => filter.options.find((o) => o.value === v)?.label ?? v).join(", ");
	if (filter.type === "boolean") {
		if (val === "true") return filter.trueLabel ?? "Yes";
		if (val === "false") return filter.falseLabel ?? "No";
		return "";
	}
	if ((filter.type === "date-range" || filter.type === "number-range") && Array.isArray(val)) {
		const [from, to] = val;
		if (from && to) return `${from} – ${to}`;
		if (from) return `>= ${from}`;
		if (to) return `<= ${to}`;
		return "";
	}
	return String(val);
}
function matchesDefaultFilter(row, filter, value) {
	if (!isFilterValueActive(filter, value)) return true;
	if (filter.filterFn) return filter.filterFn(row, value);
	const raw = row !== null && typeof row === "object" ? row[filter.key] : void 0;
	switch (filter.type) {
		case "select": return String(raw ?? "") === String(value);
		case "multi-select": return (Array.isArray(value) ? value : []).includes(String(raw ?? ""));
		case "number": {
			const num = Number(raw);
			const target = Number(value);
			return !Number.isNaN(num) && !Number.isNaN(target) && num === target;
		}
		case "text": return String(raw ?? "").toLowerCase().includes(String(value).trim().toLowerCase());
		case "boolean": {
			const truthy = raw === true || raw === 1 || raw === "1" || raw === "true" || Boolean(raw && raw !== "false" && raw !== "0");
			return value === "true" ? truthy : !truthy;
		}
		case "date": return String(raw ?? "").slice(0, 10) === String(value).slice(0, 10);
		case "datetime": {
			const rawStr = String(raw ?? "").trim().replace(" ", "T");
			const targetStr = String(value).trim().replace(" ", "T");
			return rawStr.slice(0, 16) === targetStr.slice(0, 16) || rawStr.slice(0, 10) === targetStr.slice(0, 10);
		}
		case "date-range": {
			const [start, end] = Array.isArray(value) ? value : ["", ""];
			const iso = String(raw ?? "").slice(0, 10);
			if (!iso) return false;
			if (start && iso < start) return false;
			if (end && iso > end) return false;
			return true;
		}
		case "number-range": {
			const [minStr, maxStr] = Array.isArray(value) ? value : ["", ""];
			const num = Number(raw);
			if (Number.isNaN(num)) return false;
			if (minStr !== "" && num < Number(minStr)) return false;
			if (maxStr !== "" && num > Number(maxStr)) return false;
			return true;
		}
	}
}
function applyDataTableQuery(rows, columns, filters, state) {
	const trimmedSearch = state.search.trim().toLowerCase();
	const explicitSearchableCols = columns.filter((col) => col.searchable === true);
	const searchableCols = explicitSearchableCols.length > 0 ? explicitSearchableCols : columns.filter((col) => col.searchable !== false);
	const activeColumnSearches = Object.entries(state.columnSearch).filter(([, v]) => v.trim() !== "");
	const activeFilters = filters.filter((f) => isFilterValueActive(f, state.filters[f.key]));
	const filteredRows = rows.filter((row) => {
		if (trimmedSearch !== "" && searchableCols.length > 0) {
			if (!searchableCols.some((col) => resolveColumnSearchText(row, col).toLowerCase().includes(trimmedSearch))) return false;
		}
		for (const [colKey, needle] of activeColumnSearches) {
			const col = columns.find((c) => c.key === colKey);
			if (!col) continue;
			if (!resolveColumnSearchText(row, col).toLowerCase().includes(needle.trim().toLowerCase())) return false;
		}
		for (const filter of activeFilters) if (!matchesDefaultFilter(row, filter, state.filters[filter.key])) return false;
		return true;
	});
	const sortedRows = state.sorts.length === 0 ? filteredRows : [...filteredRows].sort((a, b) => {
		for (const rule of state.sorts) {
			const col = columns.find((c) => (c.sortKey ?? c.key) === rule.key || c.key === rule.key);
			if (!col) continue;
			const cmp = compareValues(resolveColumnSortValue(a, col), resolveColumnSortValue(b, col), col.sortType ?? "auto");
			if (cmp !== 0) return rule.direction === "desc" ? -cmp : cmp;
		}
		return 0;
	});
	const totalItems = sortedRows.length;
	const isShowAll = state.perPage <= 0;
	const effectivePerPage = isShowAll ? Math.max(1, totalItems) : Math.max(1, state.perPage);
	const totalPages = Math.max(1, isShowAll ? 1 : Math.ceil(totalItems / effectivePerPage));
	const currentPage = Math.min(Math.max(1, state.page), totalPages);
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
}
function useDataTableState(initial = {}) {
	const [search, setSearchState] = React$1.useState(initial.search ?? "");
	const [columnSearch, setColumnSearchState] = React$1.useState({});
	const [filters, setFiltersState] = React$1.useState(initial.filters ?? {});
	const [sorts, setSorts] = React$1.useState(initial.defaultSort ?? []);
	const [page, setPage] = React$1.useState(1);
	const [perPage, setPerPageState] = React$1.useState(initial.perPage ?? 10);
	const setSearch = React$1.useCallback((next) => {
		setSearchState(next);
		setPage(1);
	}, []);
	const setColumnSearch = React$1.useCallback((next) => {
		setColumnSearchState(next);
		setPage(1);
	}, []);
	const setFilters = React$1.useCallback((next) => {
		setFiltersState(next);
		setPage(1);
	}, []);
	const setPerPage = React$1.useCallback((next) => {
		setPerPageState(next);
		setPage(1);
	}, []);
	const toQueryParams = React$1.useCallback(() => {
		const params = {
			page,
			per_page: perPage
		};
		if (search.trim() !== "") params.search = search.trim();
		if (sorts.length > 0) {
			params.sort = sorts[0].key;
			params.direction = sorts[0].direction;
		}
		Object.entries(filters).forEach(([k, v]) => {
			if (Array.isArray(v) ? v.some(Boolean) : v !== void 0 && String(v).trim() !== "") params[`filter_${k}`] = v;
		});
		Object.entries(columnSearch).forEach(([k, v]) => {
			if (v.trim() !== "") params[`col_${k}`] = v.trim();
		});
		return params;
	}, [
		columnSearch,
		filters,
		page,
		perPage,
		search,
		sorts
	]);
	return {
		state: {
			search,
			columnSearch,
			filters,
			sorts,
			page,
			perPage
		},
		search,
		columnSearch,
		filters,
		sorts,
		page,
		perPage,
		setSearch,
		setColumnSearch,
		setFilters,
		setSorts,
		setPage,
		setPerPage,
		toQueryParams
	};
}
//#endregion
export { applyDataTableQuery, formatFilterPillValue, getDefaultFilterValues, isFilterValueActive, resolveColumnRawValue, resolveColumnSearchText, resolveColumnSortValue, useDataTableState };
