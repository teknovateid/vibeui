'use client';
import { cn } from "../../lib/cn.js";
import { useVibeShortcut } from "../../hooks/useVibeShortcut.js";
import "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/datatable/DataTablePagination.tsx
function buildPageRange(currentPage, totalPages) {
	if (totalPages <= 7) return Array.from({ length: totalPages }, (_, i) => i + 1);
	const pages = [1];
	const start = Math.max(2, currentPage - 1);
	const end = Math.min(totalPages - 1, currentPage + 1);
	if (start > 2) pages.push("ellipsis-left");
	for (let p = start; p <= end; p++) pages.push(p);
	if (end < totalPages - 1) pages.push("ellipsis-right");
	pages.push(totalPages);
	return pages;
}
function DataTablePagination({ tableId, pagination, paginationMethod, showDetails, page, totalPages, totalItems, from, to, currentCount, onPageChange, keyboardShortcuts, isScopeActive, labels }) {
	useVibeShortcut([{
		id: `${tableId}-prev-page`,
		keys: "alt+arrowleft",
		available: () => keyboardShortcuts && pagination && page > 1 && isScopeActive(),
		action: () => onPageChange(Math.max(1, page - 1))
	}, {
		id: `${tableId}-next-page`,
		keys: "alt+arrowright",
		available: () => keyboardShortcuts && pagination && page < totalPages && isScopeActive(),
		action: () => onPageChange(Math.min(totalPages, page + 1))
	}]);
	if (!showDetails && (!pagination || totalPages <= 1)) return null;
	const pageItems = paginationMethod === "standard" ? buildPageRange(page, totalPages) : [];
	return /* @__PURE__ */ jsxs("div", {
		className: "mt-3.5 flex flex-wrap items-center justify-between gap-3",
		children: [showDetails ? /* @__PURE__ */ jsx("div", {
			className: "text-xs text-muted-foreground",
			children: pagination && totalPages > 1 ? /* @__PURE__ */ jsxs("p", {
				className: "tabular-nums",
				children: [
					/* @__PURE__ */ jsx("span", { children: labels.showing }),
					" ",
					/* @__PURE__ */ jsx("span", {
						className: "font-semibold text-foreground",
						children: from
					}),
					" ",
					/* @__PURE__ */ jsx("span", { children: labels.to }),
					" ",
					/* @__PURE__ */ jsx("span", {
						className: "font-semibold text-foreground",
						children: to
					}),
					" ",
					paginationMethod === "standard" ? /* @__PURE__ */ jsxs(Fragment, { children: [
						/* @__PURE__ */ jsx("span", { children: labels.of }),
						" ",
						/* @__PURE__ */ jsx("span", {
							className: "font-semibold text-foreground",
							children: totalItems
						}),
						" "
					] }) : null,
					/* @__PURE__ */ jsx("span", { children: labels.results })
				]
			}) : /* @__PURE__ */ jsxs("p", {
				className: "tabular-nums",
				children: [
					/* @__PURE__ */ jsx("span", { children: labels.showing }),
					" ",
					/* @__PURE__ */ jsx("span", {
						className: "font-semibold text-foreground",
						children: currentCount
					}),
					" ",
					/* @__PURE__ */ jsx("span", { children: labels.results })
				]
			})
		}) : null, pagination && totalPages > 1 ? /* @__PURE__ */ jsxs("nav", {
			role: "navigation",
			"aria-label": "Pagination Navigation",
			className: "vibe-datatable-pagination flex items-center gap-1.5 ml-auto sm:ml-0",
			children: [
				/* @__PURE__ */ jsx("button", {
					type: "button",
					disabled: page <= 1,
					onClick: () => onPageChange(Math.max(1, page - 1)),
					"aria-label": labels.previous,
					className: cn("inline-flex size-8 items-center justify-center rounded-lg border border-border bg-background shadow-2xs transition-colors", page <= 1 ? "text-muted-foreground opacity-40 cursor-not-allowed" : "text-foreground hover:bg-muted cursor-pointer"),
					children: /* @__PURE__ */ jsx("svg", {
						className: "size-4 rtl:rotate-180",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M15 19l-7-7 7-7" })
					})
				}),
				paginationMethod === "standard" ? /* @__PURE__ */ jsx("div", {
					className: "hidden sm:flex items-center gap-1",
					children: pageItems.map((entry) => typeof entry === "string" ? /* @__PURE__ */ jsx("span", {
						className: "inline-flex size-8 items-center justify-center text-xs font-medium text-muted-foreground",
						"aria-hidden": "true",
						children: "..."
					}, entry) : entry === page ? /* @__PURE__ */ jsx("span", {
						"aria-current": "page",
						className: "inline-flex h-8 min-w-8 px-2.5 items-center justify-center rounded-lg bg-primary text-primary-foreground text-xs font-semibold shadow-2xs select-none tabular-nums",
						children: entry
					}, entry) : /* @__PURE__ */ jsx("button", {
						type: "button",
						onClick: () => onPageChange(entry),
						className: "inline-flex h-8 min-w-8 px-2.5 items-center justify-center rounded-lg border border-border bg-background text-foreground hover:bg-muted text-xs font-medium shadow-2xs transition-colors cursor-pointer tabular-nums",
						children: entry
					}, entry))
				}) : null,
				/* @__PURE__ */ jsx("button", {
					type: "button",
					disabled: page >= totalPages,
					onClick: () => onPageChange(Math.min(totalPages, page + 1)),
					"aria-label": labels.next,
					className: cn("inline-flex size-8 items-center justify-center rounded-lg border border-border bg-background shadow-2xs transition-colors", page >= totalPages ? "text-muted-foreground opacity-40 cursor-not-allowed" : "text-foreground hover:bg-muted cursor-pointer"),
					children: /* @__PURE__ */ jsx("svg", {
						className: "size-4 rtl:rotate-180",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M9 5l7 7-7 7" })
					})
				})
			]
		}) : null]
	});
}
//#endregion
export { DataTablePagination };
