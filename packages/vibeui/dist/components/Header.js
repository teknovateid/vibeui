'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Header.tsx
var HEADER_VARIANTS = {
	default: "bg-card text-card-foreground border-b border-border",
	header: "vibe-header-variant-header bg-header text-header-foreground border-b border-header-border",
	card: "bg-card text-card-foreground border-b border-border",
	muted: "bg-muted text-muted-foreground border-b border-border",
	glass: "bg-header/80 text-header-foreground backdrop-blur-md border-b border-header-border/70",
	bordered: "bg-card text-card-foreground border border-border rounded-xl",
	transparent: "bg-transparent text-foreground border-b border-transparent",
	primary: "bg-primary text-primary-foreground border-b border-primary/80"
};
var HEADER_SCROLLED_CLASSES = {
	default: "[&.is-scrolled]:bg-card/80 [&.is-scrolled]:border-border/80",
	header: "[&.is-scrolled]:bg-header/80 [&.is-scrolled]:border-header-border/80",
	card: "[&.is-scrolled]:bg-card/80 [&.is-scrolled]:border-border/80",
	muted: "[&.is-scrolled]:bg-muted/80 [&.is-scrolled]:border-border/80",
	glass: "[&.is-scrolled]:bg-header/80 [&.is-scrolled]:border-header-border/80",
	bordered: "[&.is-scrolled]:bg-card/85 [&.is-scrolled]:border-border/80",
	transparent: "[&.is-scrolled]:bg-card/80 [&.is-scrolled]:border-border/80",
	primary: "[&.is-scrolled]:bg-primary/90 [&.is-scrolled]:border-primary/80"
};
var HEADER_SIZES = {
	sm: "py-1.5 px-3 sm:py-2.5 sm:px-4",
	md: "py-4 px-6",
	default: "py-4 px-6",
	lg: "py-6 px-8"
};
function HeaderHeading({ as = "h2", ref, className, children, ...props }) {
	return /* @__PURE__ */ jsx(as, {
		ref,
		className: cn("vibe-header-heading text-lg font-semibold tracking-tight text-inherit group-[.vibe-header-variant-header]/header:text-header-foreground", className),
		...props,
		children
	});
}
function HeaderSubheading({ ref, className, children, ...props }) {
	return /* @__PURE__ */ jsx("p", {
		ref,
		className: cn("vibe-header-subheading text-sm text-muted-foreground group-[.vibe-header-variant-header]/header:text-header-foreground/70 mt-1", className),
		...props,
		children
	});
}
function HeaderActions({ ref, className, children, ...props }) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-header-actions flex items-center gap-3 shrink-0", className),
		...props,
		children
	});
}
function Header({ variant = "default", size = "default", sticky = false, threshold = 10, scrolledClassName, unscrolledClassName, brand, actions, ref, className, children, ...props }) {
	const headerRef = React$1.useRef(null);
	const setMergedRef = React$1.useCallback((node) => {
		headerRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref && "current" in ref) ref.current = node;
	}, [ref]);
	const isSticky = variant === "sticky" || sticky;
	const toneKey = variant === "sticky" ? "header" : variant;
	const [isScrolled, setIsScrolled] = React$1.useState(false);
	React$1.useEffect(() => {
		if (!isSticky || typeof window === "undefined") return;
		let scrollTarget = window;
		let parent = headerRef.current?.parentElement ?? null;
		while (parent && parent !== document.body && parent !== document.documentElement) {
			const st = window.getComputedStyle(parent);
			if (st.overflowY === "auto" || st.overflowY === "scroll") {
				scrollTarget = parent;
				break;
			}
			parent = parent.parentElement;
		}
		const onScroll = () => {
			const containerY = scrollTarget instanceof HTMLElement ? scrollTarget.scrollTop : 0;
			const winY = window.scrollY || document.documentElement.scrollTop || 0;
			setIsScrolled(Math.max(containerY, winY) > threshold);
		};
		onScroll();
		scrollTarget.addEventListener("scroll", onScroll, { passive: true });
		if (scrollTarget !== window) window.addEventListener("scroll", onScroll, { passive: true });
		return () => {
			scrollTarget.removeEventListener("scroll", onScroll);
			if (scrollTarget !== window) window.removeEventListener("scroll", onScroll);
		};
	}, [isSticky, threshold]);
	const hasCustomScrollClasses = Boolean(scrolledClassName || unscrolledClassName);
	return /* @__PURE__ */ jsxs("header", {
		ref: setMergedRef,
		className: cn("vibe-header group/header flex w-full items-center justify-between gap-4 shrink-0 transition-[background-color,border-color,backdrop-filter,box-shadow] duration-200", `vibe-header-variant-${toneKey}`, isSticky && "vibe-header-sticky vibe-header-variant-sticky sticky top-0 z-50", isSticky && hasCustomScrollClasses && "has-custom-scrolled", isSticky && isScrolled && "is-scrolled", isSticky && !hasCustomScrollClasses ? cn("bg-transparent border-b border-transparent [&.is-scrolled]:backdrop-blur-md [&.is-scrolled]:shadow-2xs", HEADER_SCROLLED_CLASSES[toneKey] ?? HEADER_SCROLLED_CLASSES.default) : !isSticky && (HEADER_VARIANTS[toneKey] ?? HEADER_VARIANTS.default), isSticky && isScrolled && scrolledClassName, isSticky && !isScrolled && unscrolledClassName, HEADER_SIZES[size] ?? HEADER_SIZES.default, className),
		...props,
		children: [
			brand ? /* @__PURE__ */ jsx("div", {
				className: "flex items-center gap-2.5 shrink-0 font-semibold",
				children: brand
			}) : null,
			brand || actions ? children ? /* @__PURE__ */ jsx("div", {
				className: "flex items-center gap-2 min-w-0 flex-1",
				children
			}) : /* @__PURE__ */ jsx("div", { className: "flex-1" }) : children,
			actions ? /* @__PURE__ */ jsx(HeaderActions, { children: actions }) : null
		]
	});
}
//#endregion
export { Header, HeaderActions, HeaderHeading, HeaderSubheading };
