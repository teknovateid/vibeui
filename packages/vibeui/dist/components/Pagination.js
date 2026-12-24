'use client';
import { cn } from "../lib/cn.js";
import { Button } from "./Button.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Pagination.tsx
function buildPageWindow(current, last, maxVisible = 7) {
	if (last <= maxVisible) return Array.from({ length: last }, (_, i) => i + 1);
	const items = [1];
	const side = Math.max(1, Math.floor((maxVisible - 3) / 2));
	const start = Math.max(2, current - side);
	const end = Math.min(last - 1, current + side);
	if (start > 2) items.push("...");
	for (let p = start; p <= end; p++) items.push(p);
	if (end < last - 1) items.push("...");
	if (last > 1) items.push(last);
	return items;
}
var Pagination = React$1.forwardRef(function Pagination({ currentPage, lastPage = 1, total, perPage = 15, from: fromProp, to: toProp, mode = "standard", hasMorePages, hasPrevPage, maxVisible = 7, scrollTo = false, labels, onPageChange, onPrevious, onNext, className, ...props }, ref) {
	const resolvedHasMore = hasMorePages ?? currentPage < lastPage;
	const resolvedHasPrev = hasPrevPage ?? currentPage > 1;
	const isSimpleOrCursor = mode === "simple" || mode === "cursor";
	if (lastPage <= 1 && !resolvedHasMore && !resolvedHasPrev && total === void 0) return null;
	const from = fromProp ?? (total === 0 ? 0 : (currentPage - 1) * perPage + 1);
	const to = toProp ?? (total !== void 0 ? Math.min(currentPage * perPage, total) : currentPage * perPage);
	const scrollIfNeeded = (el) => {
		if (!scrollTo || typeof document === "undefined") return;
		const target = el.closest(scrollTo) || document.querySelector(scrollTo);
		const prefersReduced = typeof window !== "undefined" && typeof window.matchMedia === "function" && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		target?.scrollIntoView?.({
			behavior: prefersReduced ? "auto" : "smooth",
			block: "start"
		});
	};
	const goPage = (page, el) => {
		onPageChange?.(page);
		scrollIfNeeded(el);
	};
	const prevText = labels?.previous ?? "Previous";
	const nextText = labels?.next ?? "Next";
	const elements = isSimpleOrCursor ? [] : buildPageWindow(currentPage, Math.max(1, lastPage), maxVisible);
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-pagination w-full", className),
		...props,
		children: /* @__PURE__ */ jsxs("nav", {
			role: "navigation",
			"aria-label": labels?.navigation ?? "Pagination Navigation",
			className: "flex items-center justify-between gap-4",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex justify-between flex-1 sm:hidden gap-2",
				children: [/* @__PURE__ */ jsx(Button, {
					size: "sm",
					variant: "secondary",
					disabled: !resolvedHasPrev,
					onClick: (e) => {
						if (onPrevious) onPrevious();
						else goPage(Math.max(1, currentPage - 1), e.currentTarget);
					},
					children: prevText
				}), /* @__PURE__ */ jsx(Button, {
					size: "sm",
					variant: "secondary",
					disabled: !resolvedHasMore,
					onClick: (e) => {
						if (onNext) onNext();
						else goPage(currentPage + 1, e.currentTarget);
					},
					children: nextText
				})]
			}), /* @__PURE__ */ jsxs("div", {
				className: "hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4",
				children: [/* @__PURE__ */ jsx("p", {
					className: "text-sm text-muted-foreground",
					children: isSimpleOrCursor ? total !== void 0 ? /* @__PURE__ */ jsxs(Fragment, { children: [
						/* @__PURE__ */ jsx("span", { children: labels?.showing ?? "Showing" }),
						" ",
						/* @__PURE__ */ jsx("span", {
							className: "font-medium text-foreground",
							children: from
						}),
						" ",
						/* @__PURE__ */ jsx("span", { children: labels?.to ?? "to" }),
						" ",
						/* @__PURE__ */ jsx("span", {
							className: "font-medium text-foreground",
							children: to
						})
					] }) : /* @__PURE__ */ jsxs("span", { children: ["Page ", currentPage] }) : total !== void 0 && /* @__PURE__ */ jsxs(Fragment, { children: [
						/* @__PURE__ */ jsx("span", { children: labels?.showing ?? "Showing" }),
						" ",
						/* @__PURE__ */ jsx("span", {
							className: "font-medium text-foreground",
							children: from
						}),
						" ",
						/* @__PURE__ */ jsx("span", { children: labels?.to ?? "to" }),
						" ",
						/* @__PURE__ */ jsx("span", {
							className: "font-medium text-foreground",
							children: to
						}),
						" ",
						/* @__PURE__ */ jsx("span", { children: labels?.of ?? "of" }),
						" ",
						/* @__PURE__ */ jsx("span", {
							className: "font-medium text-foreground",
							children: total
						}),
						" ",
						/* @__PURE__ */ jsx("span", { children: labels?.results ?? "results" })
					] })
				}), /* @__PURE__ */ jsxs("span", {
					className: "relative z-0 inline-flex rtl:flex-row-reverse gap-1.5 items-center",
					children: [
						/* @__PURE__ */ jsx(Button, {
							size: "icon-sm",
							variant: "secondary",
							disabled: !resolvedHasPrev,
							"aria-label": prevText,
							onClick: (e) => {
								if (onPrevious) onPrevious();
								else goPage(Math.max(1, currentPage - 1), e.currentTarget);
							},
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-4",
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
						elements.map((item, idx) => item === "..." ? /* @__PURE__ */ jsx(Button, {
							size: "sm",
							variant: "secondary",
							className: "min-w-8",
							disabled: true,
							"aria-hidden": "true",
							tabIndex: -1,
							children: "..."
						}, `ellipsis-${idx}`) : /* @__PURE__ */ jsx(Button, {
							size: "sm",
							variant: item === currentPage ? "primary" : "secondary",
							"aria-current": item === currentPage ? "page" : void 0,
							"aria-label": labels?.gotoPage ? labels.gotoPage.replace(":page", String(item)) : `Go to page ${item}`,
							className: "min-w-8",
							onClick: (e) => item !== currentPage && goPage(item, e.currentTarget),
							children: item
						}, item)),
						/* @__PURE__ */ jsx(Button, {
							size: "icon-sm",
							variant: "secondary",
							disabled: !resolvedHasMore,
							"aria-label": nextText,
							onClick: (e) => {
								if (onNext) onNext();
								else goPage(currentPage + 1, e.currentTarget);
							},
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-4",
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
				})]
			})]
		})
	});
});
Pagination.displayName = "Pagination";
//#endregion
export { Pagination };
