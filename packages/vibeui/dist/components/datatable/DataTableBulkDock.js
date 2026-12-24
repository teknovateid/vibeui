'use client';
import { cn } from "../../lib/cn.js";
import { Button } from "../Button.js";
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from "../Dropdown.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/datatable/DataTableBulkDock.tsx
function DefaultBulkActionIcon({ actionKey, label }) {
	const lower = `${actionKey} ${label}`.toLowerCase();
	const isExport = lower.includes("export") || lower.includes("ekspor") || lower.includes("csv");
	const isDelete = lower.includes("delete") || lower.includes("hapus") || lower.includes("trash");
	if (isExport) return /* @__PURE__ */ jsxs("svg", {
		className: "size-3.5 text-emerald-600 dark:text-emerald-400 shrink-0",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.75",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("path", { d: "M4 7c0-1.886 0-2.828.586-3.414C5.172 3 6.114 3 8 3h6.172a3 3 0 0 1 2.121.879l2.828 2.828A3 3 0 0 1 20 8.828V17c0 1.886 0 2.828-.586 3.414C18.828 21 17.886 21 16 21H8c-1.886 0-2.828 0-3.414-.586C4 19.828 4 18.886 4 17V7z" }), /* @__PURE__ */ jsx("path", { d: "M8 12h8M8 16h5" })]
	});
	if (isDelete) return /* @__PURE__ */ jsx("svg", {
		className: "size-3.5 shrink-0",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.75",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("path", { d: "M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" })
	});
	return /* @__PURE__ */ jsxs("svg", {
		className: "size-3.5 text-muted-foreground shrink-0",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.75",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("circle", {
			cx: "12",
			cy: "12",
			r: "10"
		}), /* @__PURE__ */ jsx("path", { d: "M8 12l3 3 5-5" })]
	});
}
function DataTableBulkDock({ visible, selectedKeys, totalItemsCount, canSelectAllAcrossPages, selectAllAcrossPages, onSelectAllAcrossPages, onClearSelected, bulkActions, bulkActionsAsDropdown, renderBulkActions, helpers, onTriggerAction, labels }) {
	const toolbarRef = React$1.useRef(null);
	const [bulkDropdownOpen, setBulkDropdownOpen] = React$1.useState(false);
	if (!visible || bulkActions.length === 0 && !renderBulkActions) return null;
	const displayCount = selectAllAcrossPages ? totalItemsCount : selectedKeys.length;
	const hasSelection = selectedKeys.length > 0 || selectAllAcrossPages;
	const handleToolbarKeyDown = (event) => {
		if (!toolbarRef.current) return;
		const buttons = Array.from(toolbarRef.current.querySelectorAll("button:not([disabled])")).filter((btn) => btn.offsetParent !== null);
		const idx = buttons.indexOf(document.activeElement);
		if (idx === -1 || buttons.length < 2) return;
		let nextIdx = -1;
		if (event.key === "ArrowRight") nextIdx = (idx + 1) % buttons.length;
		else if (event.key === "ArrowLeft") nextIdx = (idx - 1 + buttons.length) % buttons.length;
		else if (event.key === "Home") nextIdx = 0;
		else if (event.key === "End") nextIdx = buttons.length - 1;
		if (nextIdx !== -1) {
			event.preventDefault();
			buttons[nextIdx]?.focus();
		}
	};
	return /* @__PURE__ */ jsx("div", {
		className: "pointer-events-none sticky bottom-5 z-20 mt-4 flex justify-center px-3 w-full transition-all duration-200",
		children: /* @__PURE__ */ jsxs("div", {
			ref: toolbarRef,
			role: "toolbar",
			"data-vibe-bulk-toolbar": "true",
			"aria-label": labels.bulkActions,
			onKeyDown: handleToolbarKeyDown,
			focusgroup: "toolbar wrap",
			className: "pointer-events-auto inline-flex flex-wrap items-center justify-center gap-2 max-w-full rounded-2xl sm:rounded-full border border-border/75 dark:border-border/80 bg-popover/95 supports-backdrop-filter:bg-popover/85 text-popover-foreground backdrop-blur-xl px-3 py-1.5 sm:ps-4 sm:pe-1.5 sm:py-1.5 shadow-[0_10px_28px_-6px_rgb(0_0_0/0.14),0_2px_6px_-1px_rgb(0_0_0/0.06)] dark:shadow-[0_10px_28px_-6px_rgb(0_0_0/0.45),0_2px_8px_-2px_rgb(0_0_0/0.25)] animate-vibe-fade-up transition-all duration-200",
			children: [
				/* @__PURE__ */ jsxs("div", {
					role: "group",
					"aria-label": labels.selectedCount,
					className: "flex flex-wrap items-center gap-1.5 text-xs",
					children: [
						/* @__PURE__ */ jsxs("span", {
							className: "inline-flex items-center gap-1 text-xs whitespace-nowrap",
							children: [/* @__PURE__ */ jsx("span", {
								className: "font-semibold text-foreground tabular-nums",
								children: displayCount
							}), /* @__PURE__ */ jsx("span", {
								className: "text-muted-foreground",
								children: labels.selectedCount
							})]
						}),
						canSelectAllAcrossPages && selectedKeys.length > 0 && selectedKeys.length < totalItemsCount && !selectAllAcrossPages ? /* @__PURE__ */ jsxs("button", {
							type: "button",
							onClick: onSelectAllAcrossPages,
							className: "inline-flex items-center min-h-7 min-w-6 px-2 rounded-full text-xs font-medium text-primary hover:bg-primary/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: [
								labels.selectAll,
								" (",
								/* @__PURE__ */ jsx("span", {
									className: "tabular-nums",
									children: totalItemsCount
								}),
								")"
							]
						}) : null,
						hasSelection ? /* @__PURE__ */ jsx("button", {
							type: "button",
							onClick: onClearSelected,
							className: "inline-flex items-center min-h-7 min-w-6 px-2 rounded-full text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted/70 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: labels.clearSelected
						}) : null
					]
				}),
				/* @__PURE__ */ jsx("span", {
					role: "separator",
					"aria-orientation": "vertical",
					className: "hidden sm:block h-4 w-0 border-l border-border/80 shrink-0 mx-0.5"
				}),
				/* @__PURE__ */ jsx("div", {
					role: "group",
					"aria-label": labels.bulkActions,
					className: "flex flex-wrap items-center justify-center gap-1.5 shrink-0",
					children: renderBulkActions ? renderBulkActions(helpers) : bulkActionsAsDropdown ? /* @__PURE__ */ jsxs(Dropdown, {
						onOpenChange: setBulkDropdownOpen,
						children: [/* @__PURE__ */ jsx(DropdownTrigger, {
							asChild: true,
							children: /* @__PURE__ */ jsxs(Button, {
								variant: "secondary",
								size: "xs",
								className: "rounded-full min-h-7 px-3 gap-1.5 font-medium",
								children: [
									/* @__PURE__ */ jsx("svg", {
										className: "size-3.5 text-muted-foreground",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M4 6h16M4 12h10M4 18h7" })
									}),
									/* @__PURE__ */ jsxs("span", { children: [labels.bulkActions, hasSelection ? ` (${displayCount})` : ""] }),
									/* @__PURE__ */ jsx("svg", {
										className: cn("size-3.5 text-muted-foreground transition-transform duration-150", bulkDropdownOpen && "rotate-180"),
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M6 9l6 6 6-6" })
									})
								]
							})
						}), /* @__PURE__ */ jsx(DropdownMenu, {
							align: "top-end",
							className: "min-w-48",
							children: bulkActions.map((action) => {
								const lower = `${action.key} ${action.label}`.toLowerCase();
								const isDelete = action.variant === "destructive" || lower.includes("delete") || lower.includes("hapus") || lower.includes("trash");
								const isDisabled = !hasSelection || (typeof action.disabled === "function" ? action.disabled(helpers) : Boolean(action.disabled));
								return /* @__PURE__ */ jsxs(DropdownItem, {
									variant: isDelete ? "destructive" : "default",
									disabled: isDisabled,
									onClick: () => onTriggerAction(action),
									className: "gap-2",
									children: [action.icon ?? /* @__PURE__ */ jsx(DefaultBulkActionIcon, {
										actionKey: action.key,
										label: action.label
									}), /* @__PURE__ */ jsx("span", { children: action.label })]
								}, action.key);
							})
						})]
					}) : bulkActions.map((action) => {
						const lower = `${action.key} ${action.label}`.toLowerCase();
						const isDelete = action.variant === "destructive" || lower.includes("delete") || lower.includes("hapus") || lower.includes("trash");
						return /* @__PURE__ */ jsxs(Button, {
							type: "button",
							size: "xs",
							variant: action.variant ?? (isDelete ? "destructive" : "secondary"),
							disabled: !hasSelection || (typeof action.disabled === "function" ? action.disabled(helpers) : Boolean(action.disabled)),
							onClick: () => onTriggerAction(action),
							className: cn("rounded-full min-h-7 flex-1 sm:flex-none justify-center gap-1.5 font-medium px-3", isDelete ? "shadow-xs" : "shadow-none"),
							title: action.label,
							"aria-label": action.label,
							children: [action.icon ?? /* @__PURE__ */ jsx(DefaultBulkActionIcon, {
								actionKey: action.key,
								label: action.label
							}), /* @__PURE__ */ jsx("span", {
								className: "text-xs",
								children: action.label
							})]
						}, action.key);
					})
				})
			]
		})
	});
}
//#endregion
export { DataTableBulkDock };
