'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Toc.tsx
var TocContext = React$1.createContext(null);
var TOC_DEPTH_CLASSES = {
	1: "ps-3 text-xs",
	2: "ps-5 text-[11.5px]",
	3: "ps-8 text-[11px]"
};
function getScrollContainer(el) {
	if (typeof window === "undefined") return globalThis;
	const namedContainer = document.querySelector(".scroll-main, #docs-main-scroll");
	if (namedContainer && el && namedContainer.contains(el)) {
		const st = window.getComputedStyle(namedContainer);
		if (st.overflowY === "auto" || st.overflowY === "scroll") return namedContainer;
	}
	let parent = el?.parentElement ?? null;
	while (parent && parent !== document.body && parent !== document.documentElement) {
		const st = window.getComputedStyle(parent);
		if (st.overflowY === "auto" || st.overflowY === "scroll") return parent;
		parent = parent.parentElement;
	}
	return window;
}
var TocLink = React$1.forwardRef(function TocLink({ href, depth = 1, active = false, onSelectTarget, className, children, onClick, ...props }, ref) {
	const ctx = React$1.useContext(TocContext);
	const targetId = href.replace(/^#/, "");
	const isActive = ctx ? ctx.activeId ? ctx.activeId === targetId : active : active;
	return /* @__PURE__ */ jsx("li", {
		className: "relative",
		children: /* @__PURE__ */ jsx("a", {
			ref,
			href,
			"aria-current": isActive ? "location" : void 0,
			onClick: (e) => {
				onClick?.(e);
				if (ctx) ctx.onSelect(targetId, e);
				onSelectTarget?.(targetId);
			},
			className: cn("vibe-toc-link group flex items-center py-1 pe-2 transition-all duration-150 border-s-2 -ms-px rounded-e-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", TOC_DEPTH_CLASSES[depth >= 3 ? 3 : depth === 2 ? 2 : 1], isActive ? "text-card-foreground font-semibold border-primary bg-muted/60" : "text-muted-foreground hover:text-card-foreground hover:border-border border-transparent", className),
			...props,
			children: /* @__PURE__ */ jsx("span", {
				className: "truncate leading-relaxed",
				children
			})
		})
	});
});
TocLink.displayName = "TocLink";
var Toc = React$1.forwardRef(function Toc({ title = "On this page", selector = "main", levels = "h2, h3", offset = 72, collapsible = false, bordered = true, items: itemsProp, children, className, ...props }, forwardedRef) {
	const mobileListId = React$1.useId();
	const rootRef = React$1.useRef(null);
	const setRootRef = React$1.useCallback((node) => {
		rootRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef) forwardedRef.current = node;
	}, [forwardedRef]);
	const [scannedItems, setScannedItems] = React$1.useState([]);
	const [activeId, setActiveId] = React$1.useState("");
	const [mobileOpen, setMobileOpen] = React$1.useState(false);
	const clickLockRef = React$1.useRef(null);
	const hasChildren = React$1.Children.count(children) > 0;
	const items = itemsProp ?? (hasChildren ? [] : scannedItems);
	React$1.useEffect(() => {
		if (itemsProp || hasChildren || typeof document === "undefined") return;
		const container = selector ? document.querySelector(selector) : document.body;
		if (!container) return;
		const headings = Array.from(container.querySelectorAll(levels));
		const next = [];
		const used = /* @__PURE__ */ new Set();
		headings.forEach((h) => {
			if (h.closest(".vibe-toc-ignore, [vibe\\:toc\\:ignore], .vibe-preview-frame, [id$=\"-canvas\"], [id$=\"-wrapper\"]")) return;
			const text = h.textContent?.trim() ?? "";
			if (!text) return;
			let id = h.id;
			if (!id) {
				id = text.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)/g, "");
				let unique = id;
				let count = 2;
				while (used.has(unique) || document.getElementById(unique)) unique = `${id}-${count++}`;
				id = unique;
				h.id = id;
			}
			used.add(id);
			const rawDepth = Number.parseInt(h.tagName.replace(/\D/g, ""), 10) || 2;
			const depth = Math.max(1, rawDepth - 1);
			next.push({
				id,
				label: text,
				depth
			});
		});
		setScannedItems(next);
		if (next.length > 0) setActiveId((prev) => prev || next[0].id);
	}, [
		hasChildren,
		itemsProp,
		levels,
		selector
	]);
	const { trackedIds, explicitActiveId } = React$1.useMemo(() => {
		if (items.length > 0) return {
			trackedIds: items.map((i) => i.id),
			explicitActiveId: ""
		};
		if (!hasChildren) return {
			trackedIds: [],
			explicitActiveId: ""
		};
		const ids = [];
		let foundActive = "";
		React$1.Children.forEach(children, (child) => {
			if (React$1.isValidElement(child) && typeof child.props.href === "string") {
				const tid = child.props.href.replace(/^#/, "");
				ids.push(tid);
				if (child.props.active && !foundActive) foundActive = tid;
			}
		});
		return {
			trackedIds: ids,
			explicitActiveId: foundActive
		};
	}, [
		children,
		hasChildren,
		items
	]);
	const resolvedActiveId = activeId || explicitActiveId || items[0]?.id || "";
	React$1.useEffect(() => {
		if (trackedIds.length === 0 || typeof window === "undefined") return;
		const scrollTarget = getScrollContainer(document.getElementById(trackedIds[0]));
		const onScroll = () => {
			if (clickLockRef.current !== null) return;
			const isWin = !(scrollTarget instanceof HTMLElement);
			const scrollTop = isWin ? window.scrollY : scrollTarget.scrollTop;
			const scrollHeight = isWin ? document.documentElement.scrollHeight : scrollTarget.scrollHeight;
			const clientHeight = isWin ? window.innerHeight : scrollTarget.clientHeight;
			if (scrollTop < 50) {
				setActiveId(trackedIds[0]);
				return;
			}
			if (scrollHeight > 0 && clientHeight > 0 && scrollTop + clientHeight >= scrollHeight - 30) {
				setActiveId(trackedIds[trackedIds.length - 1]);
				return;
			}
			const containerTop = isWin ? 0 : scrollTarget.getBoundingClientRect().top;
			let current = trackedIds[0];
			for (const tid of trackedIds) {
				const el = document.getElementById(tid);
				if (!el) continue;
				if (el.getBoundingClientRect().top - containerTop <= offset + 24) current = tid;
			}
			setActiveId(current);
		};
		onScroll();
		scrollTarget.addEventListener("scroll", onScroll, { passive: true });
		if (scrollTarget !== window) window.addEventListener("scroll", onScroll, { passive: true });
		window.addEventListener("resize", onScroll, { passive: true });
		return () => {
			scrollTarget.removeEventListener("scroll", onScroll);
			if (scrollTarget !== window) window.removeEventListener("scroll", onScroll);
			window.removeEventListener("resize", onScroll);
		};
	}, [offset, trackedIds]);
	const scrollToHeading = React$1.useCallback((id, e) => {
		e?.preventDefault();
		const target = document.getElementById(id);
		setActiveId(id);
		setMobileOpen(false);
		if (!target) return;
		if (!target.hasAttribute("tabindex")) target.setAttribute("tabindex", "-1");
		try {
			target.focus({ preventScroll: true });
		} catch {}
		const prefersReduced = typeof window !== "undefined" && typeof window.matchMedia === "function" && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		const behavior = prefersReduced ? "auto" : "smooth";
		if (clickLockRef.current !== null) window.clearTimeout(clickLockRef.current);
		if (!prefersReduced) clickLockRef.current = window.setTimeout(() => {
			clickLockRef.current = null;
		}, 800);
		else clickLockRef.current = null;
		const scrollContainer = getScrollContainer(target);
		if (scrollContainer instanceof HTMLElement) {
			const containerRect = scrollContainer.getBoundingClientRect();
			const elRect = target.getBoundingClientRect();
			scrollContainer.scrollTo({
				top: scrollContainer.scrollTop + (elRect.top - containerRect.top) - offset,
				behavior
			});
		} else {
			const top = target.getBoundingClientRect().top + window.scrollY - offset;
			window.scrollTo({
				top,
				behavior
			});
		}
	}, [offset]);
	if (!hasChildren && items.length === 0) return null;
	const desktopListBody = /* @__PURE__ */ jsx(TocContext.Provider, {
		value: {
			activeId: resolvedActiveId,
			onSelect: scrollToHeading
		},
		children: /* @__PURE__ */ jsx("ul", {
			className: "vibe-toc-items space-y-0.5",
			children: hasChildren ? children : items.map((item) => /* @__PURE__ */ jsx(TocLink, {
				href: `#${item.id}`,
				depth: item.depth,
				children: item.label
			}, item.id))
		})
	});
	const mobileListBody = /* @__PURE__ */ jsx("ul", {
		className: "space-y-1",
		children: items.map((item) => {
			const isActive = resolvedActiveId === item.id;
			return /* @__PURE__ */ jsx("li", { children: /* @__PURE__ */ jsx("a", {
				href: `#${item.id}`,
				"aria-current": isActive ? "location" : void 0,
				onClick: (e) => scrollToHeading(item.id, e),
				style: item.depth >= 3 ? { paddingInlineStart: "2.25rem" } : item.depth === 2 ? { paddingInlineStart: "1.5rem" } : void 0,
				className: cn("vibe-toc-link block py-1.5 px-2 rounded-md transition-colors text-xs cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isActive ? "bg-muted text-foreground font-semibold" : "text-muted-foreground hover:text-card-foreground hover:bg-muted/60"),
				children: item.label
			}) }, item.id);
		})
	});
	const outlineIcon = /* @__PURE__ */ jsx("svg", {
		className: "size-3.5 text-muted-foreground shrink-0",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: 1.5,
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsx("path", { d: "M20 7H4M14 12H4M16 17H4" })
	});
	return /* @__PURE__ */ jsxs("aside", {
		ref: setRootRef,
		className: cn("vibe-toc w-full text-xs bg-card text-card-foreground border border-border p-4 shadow-2xs", className),
		...props,
		children: [collapsible ? /* @__PURE__ */ jsxs("div", {
			className: "md:hidden",
			children: [/* @__PURE__ */ jsxs("button", {
				type: "button",
				"aria-expanded": mobileOpen,
				"aria-controls": mobileListId,
				onClick: () => setMobileOpen((o) => !o),
				className: "flex w-full items-center justify-between font-medium text-card-foreground text-xs select-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-md",
				children: [/* @__PURE__ */ jsxs("span", {
					className: "flex items-center gap-2",
					children: [outlineIcon, /* @__PURE__ */ jsx("span", { children: title })]
				}), /* @__PURE__ */ jsx("svg", {
					className: cn("size-4 text-muted-foreground transition-transform duration-200", mobileOpen && "rotate-180"),
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 1.5,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "M19 9l-7 6-7-6" })
				})]
			}), mobileOpen ? /* @__PURE__ */ jsx("nav", {
				id: mobileListId,
				"aria-label": title || "Table of contents",
				className: "vibe-toc-mobile-items mt-3 pt-3 border-t border-border space-y-1",
				children: hasChildren ? desktopListBody : mobileListBody
			}) : null]
		}) : null, /* @__PURE__ */ jsxs("nav", {
			"aria-label": title || "Table of contents",
			className: cn(collapsible ? "hidden md:flex" : "flex", "flex-col gap-3"),
			children: [title ? /* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-card-foreground",
				children: [outlineIcon, /* @__PURE__ */ jsx("span", { children: title })]
			}) : null, /* @__PURE__ */ jsx("div", {
				className: cn("relative", bordered && "border-l border-border"),
				children: desktopListBody
			})]
		})]
	});
});
Toc.displayName = "Toc";
//#endregion
export { Toc, TocLink };
