'use client';
import "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/datatable/DataTableSkeleton.tsx
var SKELETON_WIDTHS = [
	30,
	65,
	45,
	75,
	40,
	55,
	80,
	50
];
function DataTableLazySkeleton() {
	return /* @__PURE__ */ jsxs("div", {
		className: "vibe-datatable-root w-full space-y-4 animate-pulse antialiased select-none",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsxs("div", {
			className: "flex flex-col sm:flex-row items-center justify-between gap-3 p-1",
			children: [/* @__PURE__ */ jsx("div", { className: "vibe-datatable-skeleton-control h-9 w-64 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60" }), /* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2",
				children: [/* @__PURE__ */ jsx("div", { className: "vibe-datatable-skeleton-control h-9 w-24 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60" }), /* @__PURE__ */ jsx("div", { className: "vibe-datatable-skeleton-control h-9 w-20 bg-muted-foreground/12 dark:bg-muted-foreground/20 rounded-lg border border-border/60" })]
			})]
		}), /* @__PURE__ */ jsxs("div", {
			className: "vibe-datatable-wrapper w-full overflow-hidden border border-table-border bg-card shadow-2xs",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "h-10 bg-table-header border-b border-table-border flex items-center px-4 gap-6",
				children: [
					/* @__PURE__ */ jsx("div", { className: "h-3 w-12 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" }),
					/* @__PURE__ */ jsx("div", { className: "h-3 w-32 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" }),
					/* @__PURE__ */ jsx("div", { className: "h-3 w-40 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" }),
					/* @__PURE__ */ jsx("div", { className: "h-3 w-24 bg-muted-foreground/25 dark:bg-muted-foreground/35 rounded" })
				]
			}), /* @__PURE__ */ jsx("div", {
				className: "divide-y divide-table-border",
				children: [
					0,
					1,
					2,
					3,
					4
				].map((idx) => /* @__PURE__ */ jsxs("div", {
					className: "h-12 flex items-center px-4 gap-6",
					children: [
						/* @__PURE__ */ jsx("div", { className: "h-3.5 w-10 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" }),
						/* @__PURE__ */ jsx("div", { className: "h-3.5 w-28 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" }),
						/* @__PURE__ */ jsx("div", { className: "h-3.5 w-36 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" }),
						/* @__PURE__ */ jsx("div", { className: "h-3.5 w-24 bg-muted-foreground/15 dark:bg-muted-foreground/20 rounded" })
					]
				}, idx))
			})]
		})]
	});
}
function DataTableLoadingRows({ rowCount = 5, columnCount, prefixCells = 0, collapseCellClassName }) {
	const safeRows = Math.min(Math.max(rowCount, 3), 10);
	return /* @__PURE__ */ jsx(Fragment, { children: Array.from({ length: safeRows }, (_, rIdx) => /* @__PURE__ */ jsxs("tr", {
		className: "animate-pulse border-b border-border/60 select-none",
		"aria-hidden": "true",
		children: [
			Array.from({ length: prefixCells }, (_, pIdx) => /* @__PURE__ */ jsx("td", {
				className: "py-3.5 px-4",
				children: /* @__PURE__ */ jsx("div", { className: "size-4 rounded bg-muted-foreground/15 dark:bg-muted-foreground/20 mx-auto" })
			}, `sk-pre-${pIdx}`)),
			collapseCellClassName ? /* @__PURE__ */ jsx("td", {
				className: `py-3.5 px-4 ${collapseCellClassName}`,
				children: /* @__PURE__ */ jsx("div", { className: "size-4 rounded bg-muted-foreground/15 dark:bg-muted-foreground/20 mx-auto" })
			}) : null,
			Array.from({ length: columnCount }, (_, cIdx) => /* @__PURE__ */ jsx("td", {
				className: "py-3.5 px-4 align-middle",
				children: /* @__PURE__ */ jsx("div", {
					className: "h-3.5 rounded bg-muted-foreground/15 dark:bg-muted-foreground/20",
					style: { width: `${SKELETON_WIDTHS[(rIdx + cIdx) % SKELETON_WIDTHS.length]}%` }
				})
			}, `sk-col-${cIdx}`))
		]
	}, `skeleton-row-${rIdx}`)) });
}
//#endregion
export { DataTableLazySkeleton, DataTableLoadingRows };
