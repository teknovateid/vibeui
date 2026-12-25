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
function prepareSortKey(value, sortType) {
	if (value == null) return null;
	if (sortType === "number") {
		const n = Number(value);
		return Number.isNaN(n) ? String(value) : n;
	}
	if (sortType === "date") {
		if (value instanceof Date) return value.getTime();
		const t = Date.parse(String(value));
		return Number.isNaN(t) ? String(value) : t;
	}
	if (typeof value === "number") return value;
	if (value instanceof Date) return value.getTime();
	return String(value);
}
function comparePreparedValues(a, b, sortType) {
	if (a === null && b === null) return 0;
	if (a === null) return 1;
	if (b === null) return -1;
	if (typeof a === "number" && typeof b === "number") return a - b;
	if (sortType === "number") {
		const na = Number(a);
		const nb = Number(b);
		if (!Number.isNaN(na) && !Number.isNaN(nb)) return na - nb;
	}
	return TEXT_COLLATOR.compare(String(a), String(b));
}
function prepareFilterMatcher(filter, value) {
	if (!isFilterValueActive(filter, value)) return null;
	if (filter.filterFn) return (row) => filter.filterFn(row, value);
	const key = filter.key;
	switch (filter.type) {
		case "select": {
			const expected = String(value);
			return (row) => String(row !== null && typeof row === "object" ? row[key] ?? "" : "") === expected;
		}
		case "multi-select": {
			const allowed = new Set(Array.isArray(value) ? value : []);
			return (row) => allowed.has(String(row !== null && typeof row === "object" ? row[key] ?? "" : ""));
		}
		case "number": {
			const target = Number(value);
			if (Number.isNaN(target)) return () => false;
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				const num = Number(raw);
				return !Number.isNaN(num) && num === target;
			};
		}
		case "text": {
			const needle = String(value).trim().toLowerCase();
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				return String(raw ?? "").toLowerCase().includes(needle);
			};
		}
		case "boolean": {
			const wantTrue = value === "true";
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				const truthy = raw === true || raw === 1 || raw === "1" || raw === "true" || Boolean(raw && raw !== "false" && raw !== "0");
				return wantTrue ? truthy : !truthy;
			};
		}
		case "date": {
			const targetIso = String(value).slice(0, 10);
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				return String(raw ?? "").slice(0, 10) === targetIso;
			};
		}
		case "datetime": {
			const targetStr = String(value).trim().replace(" ", "T");
			const target16 = targetStr.slice(0, 16);
			const target10 = targetStr.slice(0, 10);
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				const rawStr = String(raw ?? "").trim().replace(" ", "T");
				return rawStr.slice(0, 16) === target16 || rawStr.slice(0, 10) === target10;
			};
		}
		case "date-range": {
			const [start, end] = Array.isArray(value) ? value : ["", ""];
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				const iso = String(raw ?? "").slice(0, 10);
				if (!iso) return false;
				if (start && iso < start) return false;
				if (end && iso > end) return false;
				return true;
			};
		}
		case "number-range": {
			const [minStr, maxStr] = Array.isArray(value) ? value : ["", ""];
			const hasMin = minStr !== "";
			const hasMax = maxStr !== "";
			const minNum = hasMin ? Number(minStr) : 0;
			const maxNum = hasMax ? Number(maxStr) : 0;
			return (row) => {
				const raw = row !== null && typeof row === "object" ? row[key] : void 0;
				const num = Number(raw);
				if (Number.isNaN(num)) return false;
				if (hasMin && num < minNum) return false;
				if (hasMax && num > maxNum) return false;
				return true;
			};
		}
	}
}
function filterAndSortDataTableRows(rows, columns, filters, state) {
	const trimmedSearch = state.search.trim().toLowerCase();
	const explicitSearchableCols = columns.filter((col) => col.searchable === true);
	const searchableCols = explicitSearchableCols.length > 0 ? explicitSearchableCols : columns.filter((col) => col.searchable !== false);
	const colMap = /* @__PURE__ */ new Map();
	for (const col of columns) {
		colMap.set(col.key, col);
		if (col.sortKey) colMap.set(col.sortKey, col);
	}
	const activeColumnSearches = [];
	for (const [colKey, rawNeedle] of Object.entries(state.columnSearch)) {
		const needle = rawNeedle.trim().toLowerCase();
		if (needle === "") continue;
		const col = colMap.get(colKey);
		if (col) activeColumnSearches.push({
			col,
			needle
		});
	}
	const filterMatchers = [];
	for (const filter of filters) {
		const matcher = prepareFilterMatcher(filter, state.filters[filter.key]);
		if (matcher) filterMatchers.push(matcher);
	}
	const filteredRows = trimmedSearch === "" && activeColumnSearches.length === 0 && filterMatchers.length === 0 ? rows : rows.filter((row) => {
		if (trimmedSearch !== "" && searchableCols.length > 0) {
			if (!searchableCols.some((col) => resolveColumnSearchText(row, col).toLowerCase().includes(trimmedSearch))) return false;
		}
		for (let i = 0; i < activeColumnSearches.length; i++) {
			const entry = activeColumnSearches[i];
			if (!resolveColumnSearchText(row, entry.col).toLowerCase().includes(entry.needle)) return false;
		}
		for (let i = 0; i < filterMatchers.length; i++) if (!filterMatchers[i](row)) return false;
		return true;
	});
	const resolvedSorts = [];
	for (const rule of state.sorts) {
		const col = colMap.get(rule.key);
		if (col) resolvedSorts.push({
			col,
			dir: rule.direction === "desc" ? -1 : 1,
			sortType: col.sortType ?? "auto"
		});
	}
	let sortedRows;
	if (resolvedSorts.length === 0 || filteredRows.length <= 1) sortedRows = filteredRows;
	else if (resolvedSorts.length === 1) {
		const { col, dir, sortType } = resolvedSorts[0];
		const decorated = filteredRows.map((row) => ({
			row,
			key: prepareSortKey(resolveColumnSortValue(row, col), sortType)
		}));
		decorated.sort((a, b) => comparePreparedValues(a.key, b.key, sortType) * dir);
		sortedRows = decorated.map((entry) => entry.row);
	} else {
		const sortCount = resolvedSorts.length;
		const decorated = filteredRows.map((row) => {
			const keys = new Array(sortCount);
			for (let i = 0; i < sortCount; i++) {
				const s = resolvedSorts[i];
				keys[i] = prepareSortKey(resolveColumnSortValue(row, s.col), s.sortType);
			}
			return {
				row,
				keys
			};
		});
		decorated.sort((a, b) => {
			for (let i = 0; i < sortCount; i++) {
				const s = resolvedSorts[i];
				const cmp = comparePreparedValues(a.keys[i], b.keys[i], s.sortType);
				if (cmp !== 0) return cmp * s.dir;
			}
			return 0;
		});
		sortedRows = decorated.map((entry) => entry.row);
	}
	return {
		filteredRows,
		sortedRows
	};
}
function applyDataTableQuery(rows, columns, filters, state) {
	const { filteredRows, sortedRows } = filterAndSortDataTableRows(rows, columns, filters, state);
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
export { applyDataTableQuery, filterAndSortDataTableRows, formatFilterPillValue, getDefaultFilterValues, isFilterValueActive, resolveColumnRawValue, resolveColumnSearchText, resolveColumnSortValue, useDataTableState };
