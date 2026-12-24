'use client';
import { cn } from "../../lib/cn.js";
import { useVibeShortcut } from "../../hooks/useVibeShortcut.js";
import { Button } from "../Button.js";
import { DateTime } from "../DateTime.js";
import { Select } from "../Select.js";
import { Checkbox } from "../Checkbox.js";
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from "../Dropdown.js";
import { formatFilterPillValue, isFilterValueActive } from "./query-engine.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/datatable/DataTableToolbar.tsx
function renderFilterControl(tableId, filter, value, onChange, allLabel) {
	const inputId = `${tableId}-filter-${filter.key}`;
	switch (filter.type) {
		case "select": {
			const opts = filter.options.map((o) => ({
				value: o.value,
				label: o.label,
				description: o.description
			}));
			return /* @__PURE__ */ jsx(Select, {
				id: inputId,
				label: filter.label,
				size: "sm",
				options: opts,
				value: typeof value === "string" ? value : "",
				placeholder: filter.placeholder ?? "Select...",
				searchable: filter.searchable,
				clearable: filter.clearable,
				onValueChange: (next) => onChange(typeof next === "string" ? next : next[0] ?? "")
			});
		}
		case "multi-select": {
			const opts = filter.options.map((o) => ({
				value: o.value,
				label: o.label,
				description: o.description
			}));
			return /* @__PURE__ */ jsx(Select, {
				id: inputId,
				label: filter.label,
				size: "sm",
				multiple: true,
				options: opts,
				value: Array.isArray(value) ? value : [],
				placeholder: filter.placeholder ?? "Select...",
				searchable: filter.searchable,
				clearable: true,
				onValueChange: (next) => onChange(Array.isArray(next) ? next : next ? [next] : [])
			});
		}
		case "boolean": {
			const opts = [
				{
					value: "",
					label: filter.allLabel ?? allLabel
				},
				{
					value: "true",
					label: filter.trueLabel ?? "Yes"
				},
				{
					value: "false",
					label: filter.falseLabel ?? "No"
				}
			];
			return /* @__PURE__ */ jsx(Select, {
				id: inputId,
				label: filter.label,
				size: "sm",
				options: opts,
				value: typeof value === "string" ? value : "",
				onValueChange: (next) => onChange(typeof next === "string" ? next : "")
			});
		}
		case "date": return /* @__PURE__ */ jsx(DateTime, {
			id: inputId,
			label: filter.label,
			size: "sm",
			type: "single",
			value: typeof value === "string" ? value : "",
			minDate: filter.minDate,
			maxDate: filter.maxDate,
			placeholder: filter.placeholder ?? "YYYY-MM-DD",
			clearable: true,
			onValueChange: (next) => onChange(typeof next === "string" ? next : next[0] ?? "")
		});
		case "datetime": return /* @__PURE__ */ jsx(DateTime, {
			id: inputId,
			label: filter.label,
			size: "sm",
			type: "datetime",
			value: typeof value === "string" ? value : "",
			minDate: filter.minDate,
			maxDate: filter.maxDate,
			placeholder: filter.placeholder ?? "YYYY-MM-DD HH:mm",
			clearable: true,
			onValueChange: (next) => onChange(typeof next === "string" ? next : next[0] ?? "")
		});
		case "number": return /* @__PURE__ */ jsxs("div", {
			className: "space-y-1.5",
			children: [/* @__PURE__ */ jsx("label", {
				htmlFor: inputId,
				className: "block text-xs font-medium text-foreground",
				children: filter.label
			}), /* @__PURE__ */ jsx("input", {
				id: inputId,
				type: "number",
				value: typeof value === "string" ? value : "",
				min: filter.min,
				max: filter.max,
				step: filter.step,
				placeholder: filter.placeholder ?? "0",
				onChange: (e) => onChange(e.currentTarget.value),
				className: "vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-3 text-xs text-foreground shadow-2xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
			})]
		});
		case "date-range": return /* @__PURE__ */ jsx(DateTime, {
			id: inputId,
			label: filter.label,
			size: "sm",
			type: "range",
			value: Array.isArray(value) ? value.filter(Boolean) : [],
			minDate: filter.minDate,
			maxDate: filter.maxDate,
			clearable: true,
			onValueChange: (next) => {
				const arr = Array.isArray(next) ? next : [next];
				onChange([arr[0] ?? "", arr[1] ?? ""]);
			}
		});
		case "number-range": {
			const pair = Array.isArray(value) ? value : ["", ""];
			return /* @__PURE__ */ jsxs("div", {
				className: "space-y-1.5",
				children: [/* @__PURE__ */ jsx("label", {
					htmlFor: `${inputId}-min`,
					className: "block text-xs font-medium text-foreground",
					children: filter.label
				}), /* @__PURE__ */ jsxs("div", {
					className: "grid grid-cols-2 gap-2",
					children: [/* @__PURE__ */ jsx("input", {
						id: `${inputId}-min`,
						type: "number",
						value: pair[0] ?? "",
						placeholder: filter.minPlaceholder ?? "Min",
						onChange: (e) => onChange([e.currentTarget.value, pair[1] ?? ""]),
						className: "vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-2.5 text-xs text-foreground shadow-2xs focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
					}), /* @__PURE__ */ jsx("input", {
						id: `${inputId}-max`,
						type: "number",
						value: pair[1] ?? "",
						placeholder: filter.maxPlaceholder ?? "Max",
						onChange: (e) => onChange([pair[0] ?? "", e.currentTarget.value]),
						className: "vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-2.5 text-xs text-foreground shadow-2xs focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
					})]
				})]
			});
		}
		case "text": return /* @__PURE__ */ jsxs("div", {
			className: "space-y-1.5",
			children: [/* @__PURE__ */ jsx("label", {
				htmlFor: inputId,
				className: "block text-xs font-medium text-foreground",
				children: filter.label
			}), /* @__PURE__ */ jsx("input", {
				id: inputId,
				type: "text",
				value: typeof value === "string" ? value : "",
				placeholder: filter.placeholder ?? "Search...",
				onChange: (e) => onChange(e.currentTarget.value),
				className: "vibe-datatable-control h-9 w-full rounded-lg border border-input bg-background px-3 text-xs text-foreground shadow-2xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-ring"
			})]
		});
	}
}
function DataTableToolbar({ tableId, searchable, searchInputValue, onSearchInputChange, searchPlaceholder, clearSearchLabel, keyboardShortcuts, isScopeActive, filters, filterLayout, defaultFiltersOpen = false, filterValues, onFilterChange, onResetFilter, onResetAllFilters, showFilterPills, sorts, columns, onClearSort, showSortPills, columnSelect, visibleColumnKeys, onToggleColumn, onSelectAllColumns, onDeselectAllColumns, columnSelectHiddenOn = null, showPerPage, perPage, perPageOptions, onPerPageChange, reorderable, reordering, onStartReorder, onFinishReorder, onCancelReorder, reorderableColumns = false, onMoveColumn, onResetColumnLayout, hasCustomColumnLayout = false, showDensityToggle = false, density = "default", onDensityChange, toolbarLeftStart, toolbarLeftEnd, toolbarRightStart, toolbarRightEnd, labels }) {
	const searchInputRef = React$1.useRef(null);
	const filterContainerRef = React$1.useRef(null);
	const [filtersOpen, setFiltersOpen] = React$1.useState(defaultFiltersOpen);
	useVibeShortcut([{
		id: `${tableId}-search`,
		keys: "/",
		altKeys: ["mod+f"],
		available: () => keyboardShortcuts && searchable && !reordering && (isScopeActive ? isScopeActive() : true),
		action: () => {
			searchInputRef.current?.focus();
			searchInputRef.current?.select();
		}
	}]);
	React$1.useEffect(() => {
		if (!filtersOpen || filterLayout !== "popover" || typeof document === "undefined") return;
		const hasOpenInnerWidget = () => {
			const root = filterContainerRef.current;
			if (!root) return false;
			return Boolean(root.querySelector("[role=\"combobox\"][aria-expanded=\"true\"], .vibe-select-dropdown, .vibe-date-time-popover, [role=\"listbox\"]"));
		};
		const onPointerDown = (event) => {
			const target = event.target;
			if (filterContainerRef.current && target) {
				if (filterContainerRef.current.contains(target)) return;
				if (target.closest(".vibe-select-dropdown, .vibe-date-time-popover, [role=\"listbox\"]")) return;
				setFiltersOpen(false);
			}
		};
		const onEscape = (event) => {
			if (event.key === "Escape") {
				if (event.defaultPrevented || hasOpenInnerWidget()) return;
				event.preventDefault();
				setFiltersOpen(false);
			}
		};
		document.addEventListener("mousedown", onPointerDown);
		document.addEventListener("keydown", onEscape);
		return () => {
			document.removeEventListener("mousedown", onPointerDown);
			document.removeEventListener("keydown", onEscape);
		};
	}, [filterLayout, filtersOpen]);
	const activeFilters = filters.filter((f) => isFilterValueActive(f, filterValues[f.key]));
	const activeFilterCount = activeFilters.length;
	const selectableColumns = columns.filter((col) => !col.excludeFromColumnSelect);
	const allColumnsSelected = selectableColumns.length > 0 && selectableColumns.every((c) => visibleColumnKeys.includes(c.key));
	const hasFilterControls = filters.length > 0;
	const columnSelectResponsiveClass = columnSelectHiddenOn === "mobile" ? "hidden sm:block" : columnSelectHiddenOn === "tablet" ? "hidden md:block" : "";
	const hasAnyControl = reorderable || searchable || hasFilterControls || columnSelect || showPerPage || Boolean(toolbarLeftStart) || Boolean(toolbarLeftEnd) || Boolean(toolbarRightStart) || Boolean(toolbarRightEnd);
	if (!hasAnyControl && !(showFilterPills && activeFilterCount > 0) && !(showSortPills && sorts.length > 0)) return null;
	return /* @__PURE__ */ jsxs("div", {
		className: "flex flex-col gap-3 mb-4",
		children: [
			showSortPills && sorts.length > 0 || showFilterPills && activeFilterCount > 0 ? /* @__PURE__ */ jsxs("div", {
				className: "flex flex-wrap items-center gap-2 text-xs",
				children: [
					showSortPills ? sorts.map((rule) => {
						const colTitle = columns.find((c) => (c.sortKey ?? c.key) === rule.key || c.key === rule.key)?.title ?? rule.key;
						return /* @__PURE__ */ jsxs("span", {
							className: "inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-muted text-foreground border border-border shadow-2xs",
							children: [
								/* @__PURE__ */ jsxs("span", {
									className: "font-semibold text-muted-foreground",
									children: [colTitle, ":"]
								}),
								/* @__PURE__ */ jsx("span", {
									className: "uppercase",
									children: rule.direction
								}),
								/* @__PURE__ */ jsx("button", {
									type: "button",
									onClick: () => onClearSort(rule.key),
									"aria-label": `Remove sort ${String(colTitle)}`,
									className: "ml-0.5 rounded-full p-0.5 text-muted-foreground hover:text-foreground hover:bg-background/60 transition-colors cursor-pointer",
									children: /* @__PURE__ */ jsx("svg", {
										className: "size-3",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "2",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", {
											strokeLinecap: "round",
											strokeLinejoin: "round",
											d: "M6 18L18 6M6 6l12 12"
										})
									})
								})
							]
						}, `sort-${rule.key}`);
					}) : null,
					showFilterPills ? activeFilters.map((filter) => /* @__PURE__ */ jsxs("span", {
						className: "inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-muted text-foreground border border-border shadow-2xs",
						children: [
							/* @__PURE__ */ jsxs("span", {
								className: "font-semibold text-muted-foreground",
								children: [filter.label, ":"]
							}),
							/* @__PURE__ */ jsx("span", { children: formatFilterPillValue(filter, filterValues[filter.key]) }),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								onClick: () => onResetFilter(filter.key),
								"aria-label": `${labels.resetFilter} ${filter.label}`,
								className: "ml-0.5 rounded-full p-0.5 text-muted-foreground hover:text-foreground hover:bg-background/60 transition-colors cursor-pointer",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-3",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", {
										strokeLinecap: "round",
										strokeLinejoin: "round",
										d: "M6 18L18 6M6 6l12 12"
									})
								})
							})
						]
					}, `pill-${filter.key}`)) : null,
					showFilterPills && activeFilterCount > 1 ? /* @__PURE__ */ jsx("button", {
						type: "button",
						onClick: onResetAllFilters,
						className: "text-xs font-medium text-destructive hover:underline cursor-pointer px-1.5",
						children: labels.resetAllFilters
					}) : null
				]
			}) : null,
			hasAnyControl ? /* @__PURE__ */ jsxs("div", {
				className: "flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between w-full",
				children: [/* @__PURE__ */ jsxs("div", {
					className: "flex flex-wrap items-center gap-2 w-full sm:w-auto sm:flex-1",
					children: [
						!reordering && toolbarLeftStart ? /* @__PURE__ */ jsx("div", {
							className: "inline-flex items-center shrink-0",
							children: toolbarLeftStart
						}) : null,
						reorderable ? /* @__PURE__ */ jsx("div", {
							className: "inline-flex items-center gap-1.5 shrink-0",
							children: !reordering ? /* @__PURE__ */ jsxs(Button, {
								variant: "secondary",
								onClick: onStartReorder,
								children: [/* @__PURE__ */ jsx("svg", {
									className: "size-3.5 text-muted-foreground",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.75",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", { d: "M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" })
								}), /* @__PURE__ */ jsx("span", { children: labels.reorder })]
							}) : /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Button, {
								variant: "primary",
								onClick: onFinishReorder,
								children: /* @__PURE__ */ jsx("span", { children: labels.saveOrder })
							}), /* @__PURE__ */ jsx(Button, {
								variant: "secondary",
								onClick: onCancelReorder,
								children: /* @__PURE__ */ jsx("span", { children: labels.cancelReorder })
							})] })
						}) : null,
						searchable && !reordering ? /* @__PURE__ */ jsxs("div", {
							className: "relative flex-1 min-w-44 sm:max-w-xs",
							children: [
								/* @__PURE__ */ jsx("div", {
									className: "pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground",
									children: /* @__PURE__ */ jsxs("svg", {
										className: "size-4",
										xmlns: "http://www.w3.org/2000/svg",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: [/* @__PURE__ */ jsx("circle", {
											cx: "11.5",
											cy: "11.5",
											r: "9.5"
										}), /* @__PURE__ */ jsx("path", { d: "M18.5 18.5L22 22" })]
									})
								}),
								/* @__PURE__ */ jsx("input", {
									ref: searchInputRef,
									type: "text",
									value: searchInputValue,
									onChange: (e) => onSearchInputChange(e.currentTarget.value),
									placeholder: searchPlaceholder,
									"aria-label": searchPlaceholder,
									className: cn("search-data h-9 w-full rounded-lg border border-border bg-background py-1.5 pl-9 text-sm text-foreground shadow-2xs placeholder:text-muted-foreground transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring", searchInputValue ? "pr-9" : "pr-3")
								}),
								searchInputValue ? /* @__PURE__ */ jsx("button", {
									type: "button",
									onClick: () => onSearchInputChange(""),
									title: clearSearchLabel,
									"aria-label": clearSearchLabel,
									className: "absolute inset-y-0 right-0 flex items-center pr-3 text-muted-foreground hover:text-foreground transition-colors cursor-pointer",
									children: /* @__PURE__ */ jsx("svg", {
										className: "size-4",
										xmlns: "http://www.w3.org/2000/svg",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M18 6L6 18M6 6l12 12" })
									})
								}) : null
							]
						}) : null,
						hasFilterControls && !reordering ? /* @__PURE__ */ jsxs("div", {
							ref: filterContainerRef,
							className: "relative inline-block text-left shrink-0",
							children: [/* @__PURE__ */ jsxs("button", {
								type: "button",
								onClick: () => setFiltersOpen((prev) => !prev),
								"aria-haspopup": "true",
								"aria-expanded": filtersOpen,
								className: "vibe-datatable-control inline-flex items-center justify-center gap-2 h-9 px-3 text-sm font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none",
								children: [
									/* @__PURE__ */ jsx("svg", {
										className: "size-3.5 text-muted-foreground",
										xmlns: "http://www.w3.org/2000/svg",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M4 4h16c.8 0 1.2 1 .6 1.6l-5.6 6.5v6.4l-4 2v-8.4L3.4 5.6C2.8 5 3.2 4 4 4z" })
									}),
									/* @__PURE__ */ jsx("span", { children: labels.filters }),
									activeFilterCount > 0 ? /* @__PURE__ */ jsx("span", {
										className: "inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-[11px] font-semibold rounded-full bg-primary text-primary-foreground tabular-nums",
										children: activeFilterCount
									}) : null
								]
							}), filterLayout === "popover" && filtersOpen ? /* @__PURE__ */ jsxs("div", {
								role: "dialog",
								"aria-label": labels.filters,
								className: "vibe-datatable-filter-popover absolute left-0 z-50 mt-2 w-72 max-w-[calc(100vw-2rem)] border border-border bg-popover p-4 text-popover-foreground shadow-lg origin-top-left space-y-4 animate-vibe-fade-up",
								children: [/* @__PURE__ */ jsxs("div", {
									className: "flex items-center justify-between border-b border-border/50 pb-2.5",
									children: [/* @__PURE__ */ jsx("span", {
										className: "text-[11px] font-bold uppercase tracking-wider text-muted-foreground",
										children: labels.filters
									}), activeFilterCount > 0 ? /* @__PURE__ */ jsx("button", {
										type: "button",
										onClick: onResetAllFilters,
										className: "text-xs font-medium text-destructive hover:underline cursor-pointer focus:outline-none transition-colors",
										children: labels.resetFilter
									}) : null]
								}), /* @__PURE__ */ jsx("div", {
									className: "space-y-3",
									children: filters.map((filter) => /* @__PURE__ */ jsx("div", { children: renderFilterControl(tableId, filter, filterValues[filter.key], (next) => onFilterChange(filter.key, next), labels.allRows) }, filter.key))
								})]
							}) : null]
						}) : null,
						!reordering && toolbarLeftEnd ? /* @__PURE__ */ jsx("div", {
							className: "inline-flex items-center shrink-0",
							children: toolbarLeftEnd
						}) : null
					]
				}), !reordering ? /* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-2 w-full sm:w-auto sm:justify-end",
					children: [
						toolbarRightStart,
						columnSelect && selectableColumns.length > 0 ? /* @__PURE__ */ jsx("div", {
							className: cn("w-1/2 sm:w-auto flex-1 sm:flex-none shrink-0", columnSelectResponsiveClass),
							children: /* @__PURE__ */ jsxs(Dropdown, {
								className: "w-full sm:w-auto",
								children: [/* @__PURE__ */ jsxs(DropdownTrigger, {
									className: "vibe-datatable-control inline-flex items-center justify-between sm:justify-center gap-2 h-9 px-3 w-full sm:w-auto text-xs font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none",
									children: [/* @__PURE__ */ jsxs("span", {
										className: "inline-flex items-center gap-2",
										children: [/* @__PURE__ */ jsxs("svg", {
											className: "size-3.5 text-muted-foreground shrink-0",
											xmlns: "http://www.w3.org/2000/svg",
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
											}), /* @__PURE__ */ jsx("path", { d: "M9 3v18M15 3v18" })]
										}), /* @__PURE__ */ jsx("span", { children: labels.columns })]
									}), /* @__PURE__ */ jsx("svg", {
										className: "size-3.5 text-muted-foreground shrink-0",
										xmlns: "http://www.w3.org/2000/svg",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
									})]
								}), /* @__PURE__ */ jsxs(DropdownMenu, {
									align: "end",
									className: "w-64 max-h-72 overflow-y-auto p-1.5",
									children: [/* @__PURE__ */ jsxs("div", {
										className: "border-b border-border/50 pb-1.5 mb-1.5 px-2 pt-1 flex items-center justify-between gap-2",
										children: [/* @__PURE__ */ jsx(Checkbox, {
											size: "sm",
											checked: allColumnsSelected,
											label: labels.allColumns,
											onCheckedChange: () => {
												if (allColumnsSelected) onDeselectAllColumns();
												else onSelectAllColumns();
											}
										}), hasCustomColumnLayout && onResetColumnLayout ? /* @__PURE__ */ jsx("button", {
											type: "button",
											onClick: onResetColumnLayout,
											className: "text-[11px] font-medium text-muted-foreground hover:text-foreground transition-colors cursor-pointer",
											children: labels.resetColumns
										}) : null]
									}), /* @__PURE__ */ jsx("div", {
										className: "space-y-1 px-2 pb-1",
										children: selectableColumns.map((col, idx) => {
											const checked = visibleColumnKeys.includes(col.key);
											const canMove = Boolean(reorderableColumns && col.reorderable !== false && onMoveColumn);
											return /* @__PURE__ */ jsxs("div", {
												className: "flex items-center justify-between gap-1",
												children: [/* @__PURE__ */ jsx(Checkbox, {
													size: "sm",
													checked,
													label: col.title,
													onCheckedChange: () => onToggleColumn(col.key)
												}), canMove ? /* @__PURE__ */ jsxs("span", {
													className: "inline-flex items-center gap-0.5 shrink-0",
													children: [/* @__PURE__ */ jsx("button", {
														type: "button",
														disabled: idx === 0,
														"aria-label": `${labels.moveColumnLeft}: ${typeof col.title === "string" ? col.title : col.key}`,
														onClick: () => onMoveColumn?.(col.key, -1),
														className: "p-0.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted disabled:opacity-30 cursor-pointer",
														children: /* @__PURE__ */ jsx("svg", {
															className: "size-3.5",
															viewBox: "0 0 24 24",
															fill: "none",
															stroke: "currentColor",
															strokeWidth: "2",
															"aria-hidden": "true",
															children: /* @__PURE__ */ jsx("path", { d: "M18 15l-6-6-6 6" })
														})
													}), /* @__PURE__ */ jsx("button", {
														type: "button",
														disabled: idx === selectableColumns.length - 1,
														"aria-label": `${labels.moveColumnRight}: ${typeof col.title === "string" ? col.title : col.key}`,
														onClick: () => onMoveColumn?.(col.key, 1),
														className: "p-0.5 rounded text-muted-foreground hover:text-foreground hover:bg-muted disabled:opacity-30 cursor-pointer",
														children: /* @__PURE__ */ jsx("svg", {
															className: "size-3.5",
															viewBox: "0 0 24 24",
															fill: "none",
															stroke: "currentColor",
															strokeWidth: "2",
															"aria-hidden": "true",
															children: /* @__PURE__ */ jsx("path", { d: "M6 9l6 6 6-6" })
														})
													})]
												}) : null]
											}, col.key);
										})
									})]
								})]
							})
						}) : null,
						showDensityToggle && onDensityChange ? /* @__PURE__ */ jsx("div", {
							className: "shrink-0",
							children: /* @__PURE__ */ jsxs(Dropdown, {
								className: "w-auto",
								children: [/* @__PURE__ */ jsx(DropdownTrigger, {
									"aria-label": labels.density,
									title: `${labels.density}: ${density === "compact" ? labels.densityCompact : density === "relaxed" ? labels.densityRelaxed : labels.densityDefault}`,
									className: "vibe-datatable-control inline-flex items-center justify-center size-9 rounded-lg border border-border bg-background text-muted-foreground hover:text-foreground hover:bg-muted shadow-2xs transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none",
									children: density === "compact" ? /* @__PURE__ */ jsx("svg", {
										className: "size-4 shrink-0",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.6",
										strokeLinecap: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M4 7h16M4 10.3h16M4 13.7h16M4 17h16" })
									}) : density === "relaxed" ? /* @__PURE__ */ jsx("svg", {
										className: "size-4 shrink-0",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.6",
										strokeLinecap: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M4 6h16M4 18h16" })
									}) : /* @__PURE__ */ jsx("svg", {
										className: "size-4 shrink-0",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.6",
										strokeLinecap: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M4 6.5h16M4 12h16M4 17.5h16" })
									})
								}), /* @__PURE__ */ jsxs(DropdownMenu, {
									align: "end",
									variant: "compact",
									className: "min-w-36 p-1",
									children: [/* @__PURE__ */ jsx("div", {
										className: "px-2.5 py-1 text-[11px] font-medium text-muted-foreground",
										children: labels.density
									}), [
										["compact", labels.densityCompact],
										["default", labels.densityDefault],
										["relaxed", labels.densityRelaxed]
									].map(([key, text]) => /* @__PURE__ */ jsxs(DropdownItem, {
										onClick: () => onDensityChange?.(key),
										className: cn("flex items-center justify-between gap-2 text-xs", density === key && "bg-muted font-medium text-foreground"),
										children: [/* @__PURE__ */ jsx("span", { children: text }), density === key ? /* @__PURE__ */ jsx("svg", {
											className: "size-3.5 text-primary shrink-0",
											viewBox: "0 0 24 24",
											fill: "none",
											stroke: "currentColor",
											strokeWidth: "2",
											strokeLinecap: "round",
											strokeLinejoin: "round",
											"aria-hidden": "true",
											children: /* @__PURE__ */ jsx("path", { d: "M20 6 9 17l-5-5" })
										}) : null]
									}, key))]
								})]
							})
						}) : null,
						showPerPage && perPageOptions.length > 0 ? /* @__PURE__ */ jsx("div", {
							className: "w-1/2 sm:w-auto flex-1 sm:flex-none shrink-0",
							children: /* @__PURE__ */ jsxs(Dropdown, {
								className: "w-full sm:w-auto",
								children: [/* @__PURE__ */ jsxs(DropdownTrigger, {
									className: "vibe-datatable-control inline-flex items-center justify-between gap-2 h-9 px-3 w-full sm:w-auto min-w-18 text-xs font-medium rounded-lg border border-border bg-background text-foreground shadow-2xs hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring select-none",
									children: [/* @__PURE__ */ jsx("span", {
										className: "tabular-nums",
										children: perPage <= 0 ? labels.allRows : perPage
									}), /* @__PURE__ */ jsx("svg", {
										className: "size-3.5 text-muted-foreground shrink-0",
										xmlns: "http://www.w3.org/2000/svg",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
									})]
								}), /* @__PURE__ */ jsx(DropdownMenu, {
									align: "end",
									variant: "compact",
									className: "min-w-20",
									children: perPageOptions.map((item) => {
										return /* @__PURE__ */ jsx(DropdownItem, {
											onClick: () => onPerPageChange(item),
											className: cn("justify-center text-xs tabular-nums", perPage === item && "bg-muted font-semibold"),
											children: item <= 0 ? labels.allRows : item
										}, item);
									})
								})]
							})
						}) : null,
						toolbarRightEnd
					]
				}) : null]
			}) : null,
			hasFilterControls && filterLayout === "slide-down" && !reordering ? /* @__PURE__ */ jsx("div", {
				className: cn("grid transition-[grid-template-rows,opacity] duration-200 ease-out", filtersOpen ? "grid-rows-[1fr] opacity-100" : "grid-rows-[0fr] opacity-0 pointer-events-none"),
				"aria-hidden": !filtersOpen,
				children: /* @__PURE__ */ jsx("div", {
					className: "overflow-hidden",
					children: /* @__PURE__ */ jsxs("div", {
						className: "vibe-datatable-filter-popover border border-border bg-card/80 p-4 space-y-3 shadow-2xs",
						children: [/* @__PURE__ */ jsxs("div", {
							className: "flex items-center justify-between border-b border-border/50 pb-2",
							children: [/* @__PURE__ */ jsx("span", {
								className: "text-xs font-semibold uppercase tracking-wider text-muted-foreground",
								children: labels.filters
							}), activeFilterCount > 0 ? /* @__PURE__ */ jsx("button", {
								type: "button",
								onClick: onResetAllFilters,
								className: "text-xs font-medium text-destructive hover:underline cursor-pointer",
								children: labels.resetFilter
							}) : null]
						}), /* @__PURE__ */ jsx("div", {
							className: "grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3",
							children: filters.map((filter) => /* @__PURE__ */ jsx("div", { children: renderFilterControl(tableId, filter, filterValues[filter.key], (next) => onFilterChange(filter.key, next), labels.allRows) }, filter.key))
						})]
					})
				})
			}) : null
		]
	});
}
//#endregion
export { DataTableToolbar };
