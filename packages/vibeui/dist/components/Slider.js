'use client';
import { cn } from "../lib/cn.js";
import React, { createContext, useCallback, useContext, useEffect, useId, useMemo, useRef, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Slider.tsx
var SliderContext = createContext(null);
var SlideIndexContext = createContext(0);
function useSlider() {
	const ctx = useContext(SliderContext);
	if (!ctx) throw new Error("useSlider must be used inside <Slider>");
	return ctx;
}
var STACKED_EFFECTS = /* @__PURE__ */ new Set([
	"fade",
	"zoom-fade",
	"slide-up",
	"ken-burns"
]);
var SCROLL_EFFECTS = /* @__PURE__ */ new Set([
	"scale",
	"coverflow",
	"lift"
]);
var GAP_VALUES = {
	none: "0px",
	xs: "0.5rem",
	sm: "0.75rem",
	md: "1rem",
	lg: "1.5rem",
	xl: "2rem"
};
var VARIANT_CLASSES = {
	default: "",
	card: "vibe-slider-surface bg-card border border-border p-3 sm:p-4 shadow-2xs",
	flush: "vibe-slider-flush rounded-none",
	elevated: "vibe-slider-surface bg-card border border-border/80 p-3 sm:p-4 shadow-sm",
	muted: "vibe-slider-surface bg-muted/40 border border-border/60 p-3 sm:p-4"
};
var ASPECT_CLASSES = {
	video: "aspect-video",
	square: "aspect-square",
	"4/3": "aspect-[4/3]",
	"16/9": "aspect-video",
	"3/2": "aspect-[3/2]"
};
function resolveResponsiveCols(cols) {
	if (cols === "auto") return {
		base: 1,
		isAuto: true,
		vars: {}
	};
	if (typeof cols === "number") {
		const clamped = Math.max(1, cols);
		return {
			base: clamped,
			isAuto: false,
			vars: { "--vibe-slider-cols": String(clamped) }
		};
	}
	const base = Math.max(1, cols.base ?? 1);
	const vars = { "--vibe-slider-cols": String(base) };
	if (cols.sm) vars["--vibe-slider-cols-sm"] = String(cols.sm);
	if (cols.md) vars["--vibe-slider-cols-md"] = String(cols.md);
	if (cols.lg) vars["--vibe-slider-cols-lg"] = String(cols.lg);
	if (cols.xl) vars["--vibe-slider-cols-xl"] = String(cols.xl);
	if (cols["2xl"]) vars["--vibe-slider-cols-2xl"] = String(cols["2xl"]);
	return {
		base,
		isAuto: false,
		vars
	};
}
function getEffectiveCols(cols, width) {
	if (cols === "auto") return 1;
	if (typeof cols === "number") return Math.max(1, cols);
	let current = Math.max(1, cols.base ?? 1);
	if (width >= 640 && cols.sm) current = cols.sm;
	if (width >= 768 && cols.md) current = cols.md;
	if (width >= 1024 && cols.lg) current = cols.lg;
	if (width >= 1280 && cols.xl) current = cols.xl;
	if (width >= 1536 && cols["2xl"]) current = cols["2xl"];
	return Math.max(1, current);
}
function extractRoundedClasses(cls) {
	if (!cls) return "";
	const matches = cls.match(/(?<=^|\s)(?:[a-zA-Z0-9\-_:!]+:)?!?rounded(?:-[a-zA-Z0-9\-_\/[\]().]+)?(?=\s|$)/g);
	return matches ? matches.join(" ") : "";
}
function hasBoundedHeightClass(cls) {
	if (!cls) return false;
	return /(?<=^|\s)!?(?:max-)?h-(?!auto\b|fit\b|min\b|max\b)[a-zA-Z0-9\-_\/[\]().]+(?=\s|$)/.test(cls);
}
var CONTROL_MARKER = Symbol("VibeSliderControlSlot");
function markControlSlot(Component, kind) {
	Component[CONTROL_MARKER] = kind;
	return Component;
}
function getControlSlotKind(node) {
	if (!React.isValidElement(node)) return null;
	const type = node.type;
	if (typeof type === "object" || typeof type === "function") return type[CONTROL_MARKER] ?? null;
	return null;
}
var SLIDE_BADGE_CLASSES = {
	primary: "bg-primary text-primary-foreground",
	secondary: "bg-secondary text-secondary-foreground",
	success: "bg-success text-success-foreground",
	warning: "bg-warning text-warning-foreground",
	destructive: "bg-destructive text-destructive-foreground"
};
var SliderItem = React.forwardRef(({ src, previewSrc, alt = "", imgClassName, video, poster, videoType, muted = true, loopVideo = true, videoControls = false, autoplayVideo = true, playsinline = true, videoWidth = 1280, videoHeight = 720, trackSrc, trackLabel = "Captions", trackSrclang = "en", videoClassName, lazy = true, priority = false, title, subtitle, description, badge, badgeVariant = "primary", textPosition = "overlay-bottom", textAlign = "left", scrim = false, href, contentClassName, overlayClassName, titleClassName, descriptionClassName, caption, thumbnail, fullscreenSrc, aspectRatio, className, children, ...props }, forwardedRef) => {
	const { activeIndex, totalSlides, visibleCols, isStacked, fullscreen, aspect: contextAspect, openFullscreen, registerSlideMedia } = useSlider();
	const index = useContext(SlideIndexContext);
	const itemRef = useRef(null);
	const setItemRef = useCallback((node) => {
		itemRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef && typeof forwardedRef === "object") forwardedRef.current = node;
	}, [forwardedRef]);
	const resolvedThumb = thumbnail ?? poster ?? previewSrc ?? src;
	const resolvedFullscreen = fullscreenSrc ?? previewSrc ?? src ?? thumbnail;
	const hasFullscreenSource = Boolean(resolvedFullscreen);
	const hasStructuredText = Boolean(title || subtitle || description || badge);
	useEffect(() => {
		if (resolvedFullscreen || resolvedThumb) {
			registerSlideMedia(index, {
				src: resolvedFullscreen ?? resolvedThumb ?? "",
				alt: alt || (typeof caption === "string" ? caption : typeof title === "string" ? title : void 0),
				caption: caption ?? title
			});
			return () => registerSlideMedia(index, null);
		}
		const el = itemRef.current;
		if (!el) return;
		const img = el.querySelector("img");
		if (img?.src) {
			registerSlideMedia(index, {
				src: img.currentSrc || img.src,
				alt: img.alt || void 0,
				caption
			});
			return () => registerSlideMedia(index, null);
		}
	}, [
		alt,
		caption,
		index,
		registerSlideMedia,
		resolvedFullscreen,
		resolvedThumb,
		title
	]);
	const effectiveAspect = aspectRatio ?? contextAspect;
	const aspectClass = effectiveAspect ? ASPECT_CLASSES[effectiveAspect] ?? "" : "";
	const mediaNode = children ?? (video ? /* @__PURE__ */ jsxs("video", {
		poster,
		muted,
		loop: loopVideo,
		controls: videoControls,
		autoPlay: autoplayVideo,
		playsInline: playsinline,
		width: videoWidth,
		height: videoHeight,
		preload: priority ? "auto" : lazy ? "metadata" : "auto",
		className: cn("w-full h-full object-cover block", videoClassName),
		children: [/* @__PURE__ */ jsx("source", {
			src: video,
			type: videoType
		}), trackSrc ? /* @__PURE__ */ jsx("track", {
			kind: "captions",
			src: trackSrc,
			label: trackLabel,
			srcLang: trackSrclang
		}) : null]
	}) : src ? /* @__PURE__ */ jsx("img", {
		src,
		alt,
		loading: priority ? "eager" : lazy ? "lazy" : void 0,
		decoding: "async",
		fetchPriority: priority ? "high" : index >= visibleCols ? "low" : void 0,
		className: cn("w-full h-full object-cover block", imgClassName)
	}) : null);
	const structuredTextBlock = hasStructuredText && textPosition !== "none" ? /* @__PURE__ */ jsxs("div", {
		className: cn("flex flex-col gap-1", textAlign === "center" ? "text-center items-center" : textAlign === "right" ? "text-right items-end" : "text-left items-start", textPosition === "card" ? cn("vibe-slider-caption px-4 py-3 bg-card/95 border-t border-border/60 text-foreground", contentClassName) : cn("vibe-slider-caption pointer-events-none absolute inset-x-0 z-10 text-white", textPosition === "overlay-top" ? cn("vibe-slider-caption-overlay-top top-0", scrim && "bg-linear-to-b from-black/75 via-black/40 to-transparent") : textPosition === "overlay-center" ? cn("vibe-slider-caption-overlay-center inset-y-0 flex justify-center", scrim && "bg-black/45") : cn("vibe-slider-caption-overlay-bottom bottom-0", scrim && "bg-linear-to-t from-black/80 via-black/45 to-transparent"), overlayClassName)),
		children: [
			badge ? /* @__PURE__ */ jsx("span", {
				className: cn("inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded-md", SLIDE_BADGE_CLASSES[badgeVariant]),
				children: badge
			}) : null,
			subtitle ? /* @__PURE__ */ jsx("span", {
				className: cn("text-xs font-medium uppercase tracking-wider", textPosition === "card" ? "text-muted-foreground" : "text-white/80"),
				children: subtitle
			}) : null,
			title ? href ? /* @__PURE__ */ jsx("a", {
				href,
				className: cn("pointer-events-auto text-sm sm:text-base font-semibold leading-snug hover:underline", textPosition === "card" ? "text-foreground" : "text-white", titleClassName),
				children: title
			}) : /* @__PURE__ */ jsx("h4", {
				className: cn("text-sm sm:text-base font-semibold leading-snug", textPosition === "card" ? "text-foreground" : "text-white", titleClassName),
				children: title
			}) : null,
			description ? /* @__PURE__ */ jsx("p", {
				className: cn("text-xs leading-relaxed line-clamp-2", textPosition === "card" ? "text-muted-foreground" : "text-white/85", descriptionClassName),
				children: description
			}) : null
		]
	}) : null;
	return /* @__PURE__ */ jsxs("div", {
		ref: setItemRef,
		role: "group",
		"data-slide-index": index,
		"aria-roledescription": "slide",
		"aria-label": props["aria-label"] ?? `Slide ${index + 1} of ${totalSlides}`,
		className: cn("vibe-slider-item group/slide relative overflow-hidden", isStacked && index === activeIndex && "is-active", className),
		...props,
		children: [
			/* @__PURE__ */ jsxs("div", {
				className: cn("vibe-slider-media relative w-full", aspectClass && "vibe-slider-media-aspect overflow-hidden", aspectClass),
				style: effectiveAspect && !ASPECT_CLASSES[effectiveAspect] ? { "--vibe-slider-aspect": effectiveAspect } : void 0,
				children: [
					mediaNode,
					textPosition !== "card" ? structuredTextBlock : null,
					fullscreen && hasFullscreenSource && /* @__PURE__ */ jsx("button", {
						type: "button",
						onClick: (e) => {
							e.stopPropagation();
							openFullscreen(index);
						},
						"aria-label": `Inspect slide ${index + 1} fullscreen`,
						className: "vibe-slider-media-fullscreen vibe-slider-control-btn absolute top-2.5 right-2.5 z-10 inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full bg-black/40 hover:bg-black/70 active:scale-95 text-white/85 hover:text-white shadow-lg border border-white/15 backdrop-blur-md transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80",
						children: /* @__PURE__ */ jsx("svg", {
							className: "size-4",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" })
						})
					})
				]
			}),
			textPosition === "card" ? structuredTextBlock : null,
			caption ? /* @__PURE__ */ jsx(SliderCaption, { children: caption }) : null
		]
	});
});
SliderItem.displayName = "SliderItem";
var SliderCaption = React.forwardRef(({ className, children, ...props }, ref) => {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("px-3 py-2 text-xs text-muted-foreground bg-card/80 border-t border-border/60", className),
		...props,
		children
	});
});
SliderCaption.displayName = "SliderCaption";
var PrevButtonBase = React.forwardRef(({ className, children, onClick, ...props }, ref) => {
	const { prev, canPrev, isVertical } = useSlider();
	return /* @__PURE__ */ jsx("button", {
		ref,
		type: "button",
		"data-vibe-slider-control": "prev",
		disabled: !canPrev,
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented) prev();
		},
		"aria-label": "Previous slide",
		className: cn("vibe-slider-control-btn vibe-slider-prev inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 disabled:opacity-40 disabled:pointer-events-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80", className),
		...props,
		children: children ?? /* @__PURE__ */ jsx("svg", {
			className: cn("size-5 -ml-0.5", isVertical && "ml-0 rotate-90"),
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: 2.2,
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "m15 18-6-6 6-6" })
		})
	});
});
PrevButtonBase.displayName = "SliderPrev";
var NextButtonBase = React.forwardRef(({ className, children, onClick, ...props }, ref) => {
	const { next, canNext, isVertical } = useSlider();
	return /* @__PURE__ */ jsx("button", {
		ref,
		type: "button",
		"data-vibe-slider-control": "next",
		disabled: !canNext,
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented) next();
		},
		"aria-label": "Next slide",
		className: cn("vibe-slider-control-btn vibe-slider-next inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 disabled:opacity-40 disabled:pointer-events-none cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80", className),
		...props,
		children: children ?? /* @__PURE__ */ jsx("svg", {
			className: cn("size-5 -mr-0.5", isVertical && "mr-0 rotate-90"),
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: 2.2,
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "m9 18 6-6-6-6" })
		})
	});
});
NextButtonBase.displayName = "SliderNext";
var FullscreenButtonBase = React.forwardRef(({ className, children, onClick, ...props }, ref) => {
	const { activeIndex, openFullscreen } = useSlider();
	return /* @__PURE__ */ jsx("button", {
		ref,
		type: "button",
		onClick: (e) => {
			onClick?.(e);
			if (!e.defaultPrevented) openFullscreen(activeIndex);
		},
		"aria-label": "View current slide fullscreen",
		className: cn("vibe-slider-media-fullscreen vibe-slider-media-fullscreen-explicit vibe-slider-control-btn inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80", className),
		...props,
		children: children ?? /* @__PURE__ */ jsx("svg", {
			className: "size-4",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: 2,
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" })
		})
	});
});
FullscreenButtonBase.displayName = "SliderFullscreen";
var IndicatorsBase = React.forwardRef(({ className, ...props }, ref) => {
	const { indicators, indicatorVariant, totalSlides, navStops, activeStopIndex, activeIndex, thumbnails, goTo } = useSlider();
	if (indicators === "none" || totalSlides <= 1) return null;
	const inactiveBg = indicatorVariant === "light" ? "bg-white/55 hover:bg-white/85 shadow-[0_1px_2px_rgba(0,0,0,0.35)]" : indicatorVariant === "dark" ? "bg-neutral-900/35 hover:bg-neutral-900/60" : indicatorVariant === "muted" ? "bg-muted-foreground/35 hover:bg-muted-foreground/60" : "bg-muted-foreground/30 hover:bg-muted-foreground/55";
	const activeBg = indicatorVariant === "light" ? "bg-white ring-2 ring-white/50 shadow-[0_1px_3px_rgba(0,0,0,0.45)]" : indicatorVariant === "dark" ? "bg-neutral-900 ring-2 ring-neutral-900/30" : indicatorVariant === "muted" ? "bg-foreground ring-2 ring-foreground/25" : "bg-primary ring-2 ring-primary/30";
	const activeTextTone = indicatorVariant === "light" ? "bg-white text-neutral-900 border-white shadow-xs" : indicatorVariant === "dark" ? "bg-neutral-900 text-white border-neutral-900" : indicatorVariant === "muted" ? "bg-foreground text-background border-foreground" : "bg-primary text-primary-foreground border-primary";
	if (indicators === "fraction") return /* @__PURE__ */ jsxs("nav", {
		ref,
		"aria-label": "Choose a slide",
		className: cn("inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-card/90 backdrop-blur-xs border border-border/80 text-xs font-mono font-medium text-foreground", className),
		...props,
		children: [
			activeIndex + 1,
			" / ",
			totalSlides
		]
	});
	if (indicators === "progress") {
		const pct = totalSlides > 1 ? (activeIndex + 1) / totalSlides * 100 : 100;
		return /* @__PURE__ */ jsx("nav", {
			ref,
			"aria-label": "Choose a slide",
			className: cn("vibe-slider-progress-track relative w-full max-w-xs mx-auto h-1.5 rounded-full bg-muted overflow-hidden", className),
			role: "progressbar",
			"aria-valuemin": 1,
			"aria-valuemax": totalSlides,
			"aria-valuenow": activeIndex + 1,
			...props,
			children: /* @__PURE__ */ jsx("div", {
				className: cn("vibe-slider-progress-fill h-full rounded-full transition-all duration-150 ease-out", indicatorVariant === "light" ? "bg-white" : indicatorVariant === "dark" ? "bg-neutral-900" : indicatorVariant === "muted" ? "bg-foreground" : "bg-primary"),
				style: { width: `${pct}%` }
			})
		});
	}
	if (indicators === "thumbnails" && thumbnails.length > 0) return /* @__PURE__ */ jsx("nav", {
		ref,
		"aria-label": "Choose a slide",
		className: cn("vibe-slider-indicators flex items-center justify-center gap-2 flex-wrap p-1", className),
		...props,
		children: thumbnails.map((thumb, idx) => {
			const isActive = idx === activeIndex;
			return /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: () => goTo(idx, { fromMarker: true }),
				"aria-label": `Go to slide ${idx + 1}`,
				"aria-current": isActive ? "true" : void 0,
				className: cn("vibe-slider-indicator-btn relative shrink-0 size-12 sm:size-14 rounded-lg overflow-hidden border-2 transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isActive ? "border-primary ring-1 ring-primary/15 opacity-100" : "border-border/70 opacity-65 hover:opacity-100"),
				children: /* @__PURE__ */ jsx("img", {
					src: thumb.src,
					alt: thumb.alt ?? `Slide ${idx + 1}`,
					className: "size-full object-cover"
				})
			}, idx);
		})
	});
	return /* @__PURE__ */ jsx("nav", {
		ref,
		"aria-label": "Choose a slide",
		className: cn("vibe-slider-indicators flex items-center justify-center gap-1.5", className),
		...props,
		children: navStops.map((stopIdx, idx) => {
			const isActive = idx === activeStopIndex;
			if (indicators === "numbers") return /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: () => goTo(stopIdx, { fromMarker: true }),
				"aria-label": `Go to slide ${stopIdx + 1}`,
				"aria-current": isActive ? "true" : void 0,
				className: cn("vibe-slider-indicator-btn size-7 rounded-full border text-xs font-mono font-semibold inline-flex items-center justify-center transition-all cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isActive ? cn(activeTextTone, "shadow-xs") : "bg-card border-border text-muted-foreground hover:text-foreground hover:bg-muted"),
				children: stopIdx + 1
			}, stopIdx);
			if (indicators === "bars") return /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: () => goTo(stopIdx, { fromMarker: true }),
				"aria-label": `Go to slide ${stopIdx + 1}`,
				"aria-current": isActive ? "true" : void 0,
				className: "vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
				children: /* @__PURE__ */ jsx("span", { className: cn("block h-1.5 rounded-full transition-all duration-200", isActive ? cn("w-8", activeBg) : cn("w-4", inactiveBg)) })
			}, stopIdx);
			if (indicators === "pills") return /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: () => goTo(stopIdx, { fromMarker: true }),
				"aria-label": `Go to slide ${stopIdx + 1}`,
				"aria-current": isActive ? "true" : void 0,
				className: "vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
				children: /* @__PURE__ */ jsx("span", { className: cn("block rounded-full transition-all duration-200", isActive ? cn("h-2 w-6", activeBg) : cn("size-2", inactiveBg)) })
			}, stopIdx);
			return /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: () => goTo(stopIdx, { fromMarker: true }),
				"aria-label": `Go to slide ${stopIdx + 1}`,
				"aria-current": isActive ? "true" : void 0,
				className: "vibe-slider-indicator-btn group inline-flex items-center justify-center min-w-6 min-h-6 p-1.5 rounded-full cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
				children: /* @__PURE__ */ jsx("span", { className: cn("block rounded-full transition-all duration-200", isActive ? cn("size-2.5 scale-110", activeBg) : cn("size-2", inactiveBg)) })
			}, stopIdx);
		})
	});
});
IndicatorsBase.displayName = "SliderIndicators";
var SliderPrev = markControlSlot(PrevButtonBase, "prev");
var SliderNext = markControlSlot(NextButtonBase, "next");
var SliderFullscreen = markControlSlot(FullscreenButtonBase, "fullscreen");
var SliderIndicators = markControlSlot(IndicatorsBase, "indicators");
var Slider = React.forwardRef(({ label, items, playButton = "auto", cols = 1, gap = "md", variant = "default", effect = "slide", orientation = "horizontal", align = "start", snap = "mandatory", peek, aspect, duration, step = 1, value, defaultValue, initial, loop = true, autoplay = false, pauseOnHover = true, pauseOnFocus = true, controls = true, controlsPosition = "sides", indicators: indicatorsProp, markers = true, indicatorsPosition = "bottom", indicatorVariant: indicatorVariantProp, thumbnails: thumbnailsProp, draggable = true, keyboard = false, counter = false, fullscreen = false, onSlideChange, className, style, children, ...props }, forwardedRef) => {
	const id = useId();
	const rootRef = useRef(null);
	const trackRef = useRef(null);
	const lightboxRef = useRef(null);
	const lastNavRef = useRef(null);
	const [statusMessage, setStatusMessage] = useState("");
	const setRootRef = useCallback((node) => {
		rootRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef && typeof forwardedRef === "object") forwardedRef.current = node;
	}, [forwardedRef]);
	const { slideNodes, customSlots } = useMemo(() => {
		const slides = [];
		const slots = {
			prev: null,
			next: null,
			indicators: null,
			fullscreen: null
		};
		React.Children.forEach(children, (child) => {
			if (child === null || child === void 0 || typeof child === "boolean") return;
			const kind = getControlSlotKind(child);
			if (kind === "prev") slots.prev = child;
			else if (kind === "next") slots.next = child;
			else if (kind === "indicators") slots.indicators = child;
			else if (kind === "fullscreen") slots.fullscreen = child;
			else slides.push(child);
		});
		if (slides.length === 0 && items && items.length > 0) items.forEach(({ id: itemId, key: itemKey, content, ...itemProps }, idx) => {
			slides.push(/* @__PURE__ */ jsx(SliderItem, {
				...itemProps,
				children: content
			}, itemId ?? itemKey ?? idx));
		});
		return {
			slideNodes: slides,
			customSlots: slots
		};
	}, [children, items]);
	const totalSlides = slideNodes.length;
	const isVertical = orientation === "vertical";
	const [visibleCols, setVisibleCols] = useState(() => typeof window === "undefined" ? resolveResponsiveCols(cols).base : getEffectiveCols(cols, window.innerWidth));
	const [uncontrolledIndex, setUncontrolledIndex] = useState(() => Math.max(0, Math.min(value ?? defaultValue ?? initial ?? 0, Math.max(0, totalSlides - 1))));
	const [mediaRegistry, setMediaRegistry] = useState({});
	const [lightboxOpen, setLightboxOpen] = useState(false);
	const [lightboxIndex, setLightboxIndex] = useState(0);
	const [isPlaying, setIsPlaying] = useState(Boolean(autoplay));
	const [isPausedByHover, setIsPausedByHover] = useState(false);
	const [isPausedByFocus, setIsPausedByFocus] = useState(false);
	const [isDragging, setIsDragging] = useState(false);
	const dragState = useRef({
		active: false,
		startPos: 0,
		scrollStart: 0
	});
	const isControlled = value !== void 0;
	const activeIndex = isControlled ? Math.max(0, Math.min(value, Math.max(0, totalSlides - 1))) : uncontrolledIndex;
	const activeIndexRef = useRef(activeIndex);
	activeIndexRef.current = activeIndex;
	const settledIndexRef = useRef(activeIndex);
	const pendingTargetRef = useRef(null);
	const scriptedDeadlineRef = useRef(0);
	const lastScrollPosRef = useRef(0);
	const isCompensatingRef = useRef(false);
	const pendingNavReplayRef = useRef(0);
	const settleTimerRef = useRef(null);
	const scrollRafRef = useRef(null);
	const parkRafRef = useRef({
		r1: null,
		r2: null,
		r3: null
	});
	const isDraggingRef = useRef(false);
	const autoplayMs = typeof autoplay === "number" ? autoplay : autoplay ? 4e3 : 0;
	const resolvedIndicators = indicatorsProp === false || indicatorsProp === "none" ? "none" : indicatorsProp === true ? "dots" : indicatorsProp ?? (markers ? "dots" : "none");
	const indicatorVariant = indicatorVariantProp ?? (indicatorsPosition === "inside" || indicatorsPosition === "bottom-inside" || indicatorsPosition === "top-inside" ? "light" : "default");
	const isStacked = STACKED_EFFECTS.has(effect) && visibleCols <= 1 && !isVertical;
	const isSingleParkingLoop = loop && !isStacked && visibleCols <= 1 && totalSlides >= 3;
	const maxIndex = useMemo(() => {
		if (totalSlides <= 0) return 0;
		if (isSingleParkingLoop || align === "center" && !isVertical && !isStacked) return totalSlides - 1;
		return Math.max(0, totalSlides - Math.max(1, Math.floor(visibleCols)));
	}, [
		align,
		isSingleParkingLoop,
		isStacked,
		isVertical,
		totalSlides,
		visibleCols
	]);
	const pageSize = step === "page" ? Math.max(1, Math.floor(visibleCols)) : Math.max(1, step);
	const navStops = useMemo(() => {
		if (totalSlides <= 1) return [0];
		if (isSingleParkingLoop || pageSize === 1) return Array.from({ length: maxIndex + 1 }, (_, i) => i);
		const stops = [];
		for (let i = 0; i < maxIndex; i += pageSize) stops.push(i);
		if (stops[stops.length - 1] !== maxIndex) stops.push(maxIndex);
		return stops;
	}, [
		isSingleParkingLoop,
		maxIndex,
		pageSize,
		totalSlides
	]);
	const activeStopIndex = useMemo(() => {
		let best = 0;
		let bestDist = Infinity;
		navStops.forEach((stop, idx) => {
			const dist = Math.abs(stop - activeIndex);
			if (dist < bestDist) {
				bestDist = dist;
				best = idx;
			}
		});
		return best;
	}, [activeIndex, navStops]);
	useEffect(() => {
		const update = () => {
			setVisibleCols(getEffectiveCols(cols, window.innerWidth));
		};
		update();
		window.addEventListener("resize", update);
		return () => window.removeEventListener("resize", update);
	}, [cols]);
	const getSlideElements = useCallback(() => {
		const track = trackRef.current;
		if (!track) return [];
		return Array.from(track.children).filter((el) => el.nodeType === 1 && el.getAttribute("aria-roledescription") === "slide");
	}, []);
	const getVisualSlideElements = useCallback(() => {
		const els = getSlideElements();
		return els.slice().sort((a, b) => {
			const oa = Number.parseInt(getComputedStyle(a).order || "0", 10) || 0;
			const ob = Number.parseInt(getComputedStyle(b).order || "0", 10) || 0;
			if (oa !== ob) return oa - ob;
			return els.indexOf(a) - els.indexOf(b);
		});
	}, [getSlideElements]);
	const isRtlTrack = useCallback((track) => {
		if (typeof getComputedStyle !== "function") return false;
		return getComputedStyle(track).direction === "rtl";
	}, []);
	const getSlideOffset = useCallback((track, slideEl) => {
		const trackRect = track.getBoundingClientRect();
		const slideRect = slideEl.getBoundingClientRect();
		if (isVertical) return slideRect.top - trackRect.top + track.scrollTop;
		return slideRect.left - trackRect.left + track.scrollLeft;
	}, [isVertical]);
	const getClampedTargetScroll = useCallback((track, slideEl) => {
		const trackRect = track.getBoundingClientRect();
		const slideRect = slideEl.getBoundingClientRect();
		const elAlign = ((typeof getComputedStyle === "function" ? getComputedStyle(slideEl).getPropertyValue("--vibe-slider-align") : "") || align || "start").trim();
		if (isVertical) {
			const base = track.scrollTop + (slideRect.top - trackRect.top);
			let rawTarget = base;
			if (elAlign === "center") rawTarget = base - (track.clientHeight - slideRect.height) / 2;
			else if (elAlign === "end") rawTarget = base - (track.clientHeight - slideRect.height);
			const maxScroll = Math.max(0, track.scrollHeight - track.clientHeight);
			return Math.max(0, Math.min(maxScroll, rawTarget));
		}
		const base = track.scrollLeft + (slideRect.left - trackRect.left);
		let rawTarget = base;
		if (elAlign === "center") rawTarget = base - (track.clientWidth - slideRect.width) / 2;
		else if (elAlign === "end") rawTarget = base - (track.clientWidth - slideRect.width);
		if (isRtlTrack(track)) return rawTarget;
		const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
		return Math.max(0, Math.min(maxScroll, rawTarget));
	}, [
		align,
		isRtlTrack,
		isVertical
	]);
	const computeNearestIndex = useCallback(() => {
		const track = trackRef.current;
		const els = getSlideElements();
		if (!track || els.length === 0) return activeIndexRef.current;
		const trackRect = track.getBoundingClientRect();
		const firstRect = els[0].getBoundingClientRect();
		if (trackRect.width === 0 && trackRect.height === 0 && firstRect.width === 0 && firstRect.height === 0) return activeIndexRef.current;
		const elAlign = ((typeof getComputedStyle === "function" ? getComputedStyle(els[0]).getPropertyValue("--vibe-slider-align") : "") || align || "start").trim();
		const rtl = isRtlTrack(track);
		let bestIndex = 0;
		let bestDist = Infinity;
		els.forEach((el, idx) => {
			const rect = el.getBoundingClientRect();
			let dist;
			if (isVertical) if (elAlign === "center") dist = Math.abs(rect.top + rect.height / 2 - (trackRect.top + trackRect.height / 2));
			else if (elAlign === "end") dist = Math.abs(rect.bottom - trackRect.bottom);
			else dist = Math.abs(rect.top - trackRect.top);
			else if (elAlign === "center") dist = Math.abs(rect.left + rect.width / 2 - (trackRect.left + trackRect.width / 2));
			else if (elAlign === "end") dist = rtl ? Math.abs(rect.left - trackRect.left) : Math.abs(rect.right - trackRect.right);
			else dist = rtl ? Math.abs(rect.right - trackRect.right) : Math.abs(rect.left - trackRect.left);
			if (dist < bestDist) {
				bestDist = dist;
				bestIndex = idx;
			}
		});
		return bestIndex;
	}, [
		align,
		getSlideElements,
		isRtlTrack,
		isVertical
	]);
	const cancelParkRestore = useCallback(() => {
		const rafs = parkRafRef.current;
		if (rafs.r1 !== null) {
			cancelAnimationFrame(rafs.r1);
			rafs.r1 = null;
		}
		if (rafs.r2 !== null) {
			cancelAnimationFrame(rafs.r2);
			rafs.r2 = null;
		}
		if (rafs.r3 !== null) {
			cancelAnimationFrame(rafs.r3);
			rafs.r3 = null;
		}
		const track = trackRef.current;
		if (track) track.classList.remove("is-snapping-disabled", "is-overflow-locked", "is-instant");
		isCompensatingRef.current = false;
	}, []);
	const updateParkState = useCallback((index, { instant = false, skipLock = false } = {}) => {
		const track = trackRef.current;
		const els = getSlideElements();
		if (!track) return;
		if (!isSingleParkingLoop || els.length < 3) {
			track.classList.remove("is-loop-parked");
			if (track.style.getPropertyValue("--current") && track.style.getPropertyValue("--current") !== "initial") track.style.setProperty("--current", "initial");
			return;
		}
		if (typeof CSS !== "undefined" && typeof CSS.supports === "function" && !CSS.supports("order: sibling-count()")) track.style.setProperty("--children-count", String(els.length));
		track.classList.add("is-loop-parked");
		const currentSlide = els[index];
		if (!currentSlide) return;
		const prevParked = track.style.getPropertyValue("--current");
		const nextVal = String(index);
		if (prevParked === nextVal && !instant) return;
		cancelParkRestore();
		const beforeOffset = getSlideOffset(track, currentSlide);
		isCompensatingRef.current = true;
		track.classList.add("is-instant", "is-snapping-disabled");
		if (!skipLock && !instant) track.classList.add("is-overflow-locked");
		track.style.setProperty("--current", nextVal);
		const delta = getSlideOffset(track, currentSlide) - beforeOffset;
		if (Math.abs(delta) > .5) if (isVertical) track.scrollTop += delta;
		else track.scrollLeft += delta;
		const restore = () => {
			parkRafRef.current.r1 = null;
			parkRafRef.current.r2 = null;
			track.classList.remove("is-snapping-disabled", "is-overflow-locked");
			isCompensatingRef.current = false;
			parkRafRef.current.r3 = requestAnimationFrame(() => {
				parkRafRef.current.r3 = null;
				track.classList.remove("is-instant");
			});
		};
		if (skipLock || instant) restore();
		else parkRafRef.current.r1 = requestAnimationFrame(() => {
			parkRafRef.current.r1 = null;
			parkRafRef.current.r2 = requestAnimationFrame(restore);
		});
	}, [
		cancelParkRestore,
		getSlideElements,
		getSlideOffset,
		isSingleParkingLoop,
		isVertical
	]);
	const applyActiveIndex = useCallback((nextIdx, options) => {
		if (!isControlled) setUncontrolledIndex(nextIdx);
		activeIndexRef.current = nextIdx;
		if (options?.notify !== false) onSlideChange?.(nextIdx);
		if (options?.announce !== false && totalSlides > 0) setStatusMessage(`Slide ${nextIdx + 1} of ${totalSlides}`);
	}, [
		isControlled,
		onSlideChange,
		totalSlides
	]);
	const scrollToSlideEl = useCallback((track, slideEl, instant = false) => {
		const target = getClampedTargetScroll(track, slideEl);
		const current = isVertical ? track.scrollTop : track.scrollLeft;
		lastScrollPosRef.current = current;
		if (settleTimerRef.current !== null) {
			window.clearTimeout(settleTimerRef.current);
			settleTimerRef.current = null;
		}
		if (Math.abs(target - current) < 1) {
			scriptedDeadlineRef.current = 0;
			return false;
		}
		const reduced = typeof window !== "undefined" && window.matchMedia?.("(prefers-reduced-motion: reduce)").matches;
		if (instant || reduced) {
			scriptedDeadlineRef.current = 0;
			track.classList.add("is-instant");
			if (isVertical) track.scrollTop = target;
			else track.scrollLeft = target;
			requestAnimationFrame(() => track.classList.remove("is-instant"));
			return false;
		}
		const distance = Math.abs(target - current);
		scriptedDeadlineRef.current = Date.now() + Math.max(1200, Math.min(2500, Math.round(distance * 1.1) + 500));
		track.scrollTo?.({
			top: isVertical ? target : track.scrollTop,
			left: isVertical ? track.scrollLeft : target,
			behavior: "smooth"
		});
		return true;
	}, [getClampedTargetScroll, isVertical]);
	const commitIndex = useCallback((rawIdx, options) => {
		if (totalSlides === 0) return;
		const nextIdx = isSingleParkingLoop ? (rawIdx % totalSlides + totalSlides) % totalSlides : Math.max(0, Math.min(rawIdx, maxIndex));
		if (isStacked) {
			settledIndexRef.current = nextIdx;
			pendingTargetRef.current = null;
			applyActiveIndex(nextIdx, options);
			return;
		}
		const track = trackRef.current;
		const els = getSlideElements();
		const targetEl = els[nextIdx];
		if (!track || !targetEl) {
			applyActiveIndex(nextIdx, options);
			return;
		}
		cancelParkRestore();
		pendingNavReplayRef.current = 0;
		if (Boolean(options?.fromMarker) && isSingleParkingLoop && (nextIdx !== activeIndexRef.current || pendingTargetRef.current !== null || track.style.getPropertyValue("--current") === "initial")) {
			const currentEl = els[pendingTargetRef.current !== null ? computeNearestIndex() : activeIndexRef.current];
			const before = currentEl ? getSlideOffset(track, currentEl) : 0;
			isCompensatingRef.current = true;
			track.classList.add("is-instant", "is-snapping-disabled");
			track.style.setProperty("--current", "initial");
			if (currentEl) {
				const delta = getSlideOffset(track, currentEl) - before;
				if (Math.abs(delta) > .5) if (isVertical) track.scrollTop += delta;
				else track.scrollLeft += delta;
			}
		}
		pendingTargetRef.current = nextIdx;
		applyActiveIndex(nextIdx, options);
		const didAnimate = scrollToSlideEl(track, targetEl, Boolean(options?.instant));
		if (isCompensatingRef.current) {
			track.classList.remove("is-snapping-disabled");
			isCompensatingRef.current = false;
			parkRafRef.current.r3 = requestAnimationFrame(() => {
				parkRafRef.current.r3 = null;
				track.classList.remove("is-instant");
			});
		}
		if (!didAnimate) {
			pendingTargetRef.current = null;
			scriptedDeadlineRef.current = 0;
			settledIndexRef.current = nextIdx;
			if (isSingleParkingLoop) updateParkState(nextIdx, { instant: true });
		}
	}, [
		applyActiveIndex,
		cancelParkRestore,
		computeNearestIndex,
		getSlideElements,
		getSlideOffset,
		isSingleParkingLoop,
		isStacked,
		isVertical,
		maxIndex,
		scrollToSlideEl,
		totalSlides,
		updateParkState
	]);
	const stepVisual = useCallback((direction) => {
		if (totalSlides <= 1) return;
		const baseIndex = pendingTargetRef.current !== null ? pendingTargetRef.current : activeIndexRef.current;
		if (isStacked) {
			const nextIdx = loop ? (baseIndex + direction + totalSlides) % totalSlides : Math.max(0, Math.min(maxIndex, baseIndex + direction));
			commitIndex(nextIdx);
			return;
		}
		const track = trackRef.current;
		const els = getSlideElements();
		if (isSingleParkingLoop && track) {
			cancelParkRestore();
			if (track.style.getPropertyValue("--current") === "initial") {
				const nextDomIdx = baseIndex + direction;
				if (nextDomIdx >= 0 && nextDomIdx < totalSlides && els[nextDomIdx]) {
					pendingTargetRef.current = nextDomIdx;
					applyActiveIndex(nextDomIdx);
					if (!scrollToSlideEl(track, els[nextDomIdx], false)) {
						pendingTargetRef.current = null;
						scriptedDeadlineRef.current = 0;
						settledIndexRef.current = nextDomIdx;
						updateParkState(nextDomIdx, { instant: true });
					}
					return;
				}
				pendingNavReplayRef.current += direction;
				return;
			}
			let visual = getVisualSlideElements();
			let currentEl = els[baseIndex];
			let visualPos = visual.indexOf(currentEl);
			let nextVisualEl = visual[visualPos + direction];
			if (!nextVisualEl && pendingTargetRef.current !== null) {
				updateParkState(baseIndex, {
					instant: true,
					skipLock: true
				});
				visual = getVisualSlideElements();
				currentEl = els[baseIndex];
				visualPos = visual.indexOf(currentEl);
				nextVisualEl = visual[visualPos + direction];
			}
			if (!nextVisualEl) return;
			const targetDomIdx = els.indexOf(nextVisualEl);
			pendingTargetRef.current = targetDomIdx;
			applyActiveIndex(targetDomIdx);
			if (!scrollToSlideEl(track, nextVisualEl, false)) {
				pendingTargetRef.current = null;
				scriptedDeadlineRef.current = 0;
				settledIndexRef.current = targetDomIdx;
				updateParkState(targetDomIdx, { instant: true });
			}
			return;
		}
		let nextIdx = baseIndex + direction * pageSize;
		if (loop) if (direction > 0 && baseIndex >= maxIndex) nextIdx = 0;
		else if (direction < 0 && baseIndex <= 0) nextIdx = maxIndex;
		else nextIdx = Math.max(0, Math.min(maxIndex, nextIdx));
		else nextIdx = Math.max(0, Math.min(maxIndex, nextIdx));
		if (nextIdx === baseIndex && !loop) return;
		commitIndex(nextIdx);
	}, [
		applyActiveIndex,
		cancelParkRestore,
		commitIndex,
		getSlideElements,
		getVisualSlideElements,
		isSingleParkingLoop,
		isStacked,
		loop,
		maxIndex,
		pageSize,
		scrollToSlideEl,
		totalSlides,
		updateParkState
	]);
	const stepVisualRef = useRef(stepVisual);
	stepVisualRef.current = stepVisual;
	const canPrev = totalSlides > 1 && (loop || activeIndex > 0);
	const canNext = totalSlides > 1 && (loop || activeIndex < maxIndex);
	useEffect(() => {
		const track = trackRef.current;
		if (!track || totalSlides === 0 || isStacked) return;
		if (isSingleParkingLoop) updateParkState(activeIndexRef.current, { instant: true });
		else {
			track.classList.remove("is-loop-parked");
			if (track.style.getPropertyValue("--current") && track.style.getPropertyValue("--current") !== "initial") track.style.setProperty("--current", "initial");
			if (activeIndexRef.current > 0) {
				const els = getSlideElements();
				if (els[activeIndexRef.current]) scrollToSlideEl(track, els[activeIndexRef.current], true);
			}
		}
		const hasSettleEvent = typeof window !== "undefined" && "onscrollend" in window;
		const handleScrollEnd = () => {
			if (isStacked) return;
			if (isCompensatingRef.current && pendingTargetRef.current === null) {
				if (!hasSettleEvent) {
					if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
					settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
				}
				return;
			}
			const currentScroll = isVertical ? track.scrollTop : track.scrollLeft;
			if (pendingTargetRef.current !== null && !isDraggingRef.current) {
				const withinDeadline = Date.now() < scriptedDeadlineRef.current;
				if (Math.abs(currentScroll - lastScrollPosRef.current) < 1 && withinDeadline) {
					if (!hasSettleEvent) {
						if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
						settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
					}
					return;
				}
				const pendingEl = getSlideElements()[pendingTargetRef.current];
				if (pendingEl && withinDeadline) {
					const targetScroll = getClampedTargetScroll(track, pendingEl);
					const nearestNow = computeNearestIndex();
					if (Math.abs(currentScroll - targetScroll) > 4 && nearestNow !== pendingTargetRef.current) {
						if (!hasSettleEvent) {
							if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
							settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
						}
						return;
					}
				}
			}
			const settled = computeNearestIndex();
			pendingTargetRef.current = null;
			scriptedDeadlineRef.current = 0;
			if (settled !== activeIndexRef.current) applyActiveIndex(settled, { announce: settled !== settledIndexRef.current });
			else if (settled !== settledIndexRef.current && totalSlides > 0) setStatusMessage(`Slide ${settled + 1} of ${totalSlides}`);
			settledIndexRef.current = settled;
			if (isSingleParkingLoop) updateParkState(settled, { skipLock: pendingNavReplayRef.current !== 0 });
			if (pendingNavReplayRef.current !== 0) {
				const dir = pendingNavReplayRef.current > 0 ? 1 : -1;
				pendingNavReplayRef.current -= dir;
				requestAnimationFrame(() => stepVisualRef.current(dir));
			}
		};
		const handleScroll = () => {
			if (isCompensatingRef.current || isStacked) return;
			if (!hasSettleEvent) {
				if (settleTimerRef.current !== null) window.clearTimeout(settleTimerRef.current);
				settleTimerRef.current = window.setTimeout(handleScrollEnd, 120);
			}
			if (scrollRafRef.current !== null) return;
			scrollRafRef.current = requestAnimationFrame(() => {
				scrollRafRef.current = null;
				if (pendingTargetRef.current !== null) return;
				const nearest = computeNearestIndex();
				if (nearest !== activeIndexRef.current) applyActiveIndex(nearest, { announce: false });
			});
		};
		track.addEventListener("scroll", handleScroll, { passive: true });
		if (hasSettleEvent) track.addEventListener("scrollend", handleScrollEnd, { passive: true });
		return () => {
			track.removeEventListener("scroll", handleScroll);
			if (hasSettleEvent) track.removeEventListener("scrollend", handleScrollEnd);
			if (scrollRafRef.current !== null) {
				cancelAnimationFrame(scrollRafRef.current);
				scrollRafRef.current = null;
			}
			if (settleTimerRef.current !== null) {
				window.clearTimeout(settleTimerRef.current);
				settleTimerRef.current = null;
			}
			cancelParkRestore();
		};
	}, [
		applyActiveIndex,
		cancelParkRestore,
		computeNearestIndex,
		getClampedTargetScroll,
		getSlideElements,
		isSingleParkingLoop,
		isStacked,
		isVertical,
		scrollToSlideEl,
		totalSlides,
		updateParkState
	]);
	useEffect(() => {
		if (!isControlled) return;
		const clampedVal = Math.max(0, Math.min(value ?? 0, Math.max(0, totalSlides - 1)));
		if (clampedVal !== settledIndexRef.current && clampedVal !== pendingTargetRef.current) commitIndex(clampedVal, {
			announce: false,
			notify: false
		});
	}, [
		commitIndex,
		isControlled,
		totalSlides,
		value
	]);
	useEffect(() => {
		const root = rootRef.current;
		const pendingNav = lastNavRef.current;
		lastNavRef.current = null;
		if (!root || typeof document === "undefined") return;
		const active = document.activeElement;
		const prevBtn = root.querySelector("[data-vibe-slider-control=\"prev\"]");
		const nextBtn = root.querySelector("[data-vibe-slider-control=\"next\"]");
		const prevWasFocused = Boolean(prevBtn && (active === prevBtn || pendingNav === "prev" && (!active || active === document.body)));
		const nextWasFocused = Boolean(nextBtn && (active === nextBtn || pendingNav === "next" && (!active || active === document.body)));
		if (!canPrev && prevWasFocused && canNext && nextBtn) nextBtn.focus();
		else if (!canNext && nextWasFocused && canPrev && prevBtn) prevBtn.focus();
	}, [canNext, canPrev]);
	const prev = useCallback(() => {
		if (!canPrev) return;
		lastNavRef.current = "prev";
		stepVisual(-1);
	}, [canPrev, stepVisual]);
	const next = useCallback(() => {
		if (!canNext) return;
		lastNavRef.current = "next";
		stepVisual(1);
	}, [canNext, stepVisual]);
	const toggleAutoplay = useCallback(() => {
		setIsPlaying((p) => !p);
	}, []);
	useEffect(() => {
		if (!isPlaying || autoplayMs <= 0 || totalSlides <= 1) return;
		if (pauseOnHover && isPausedByHover || pauseOnFocus && isPausedByFocus || lightboxOpen) return;
		if (typeof window !== "undefined" && window.matchMedia?.("(prefers-reduced-motion: reduce)").matches) return;
		const timer = window.setInterval(() => {
			if (canNext) stepVisualRef.current(1);
			else commitIndex(0);
		}, autoplayMs);
		return () => window.clearInterval(timer);
	}, [
		autoplayMs,
		canNext,
		commitIndex,
		isPausedByFocus,
		isPausedByHover,
		isPlaying,
		lightboxOpen,
		pauseOnFocus,
		pauseOnHover,
		totalSlides
	]);
	const registerSlideMedia = useCallback((index, meta) => {
		setMediaRegistry((prev) => {
			if (!meta) {
				if (!(index in prev)) return prev;
				const copy = { ...prev };
				delete copy[index];
				return copy;
			}
			const existing = prev[index];
			if (existing?.src === meta.src && existing?.alt === meta.alt) return prev;
			return {
				...prev,
				[index]: meta
			};
		});
	}, []);
	const openFullscreen = useCallback((idx) => {
		setLightboxIndex(idx ?? activeIndex);
		setLightboxOpen(true);
	}, [activeIndex]);
	useEffect(() => {
		const dialog = lightboxRef.current;
		if (!dialog) return;
		if (lightboxOpen && !dialog.open) if (typeof dialog.showModal === "function") dialog.showModal();
		else dialog.setAttribute("open", "");
		else if (!lightboxOpen && dialog.open) if (typeof dialog.close === "function") dialog.close();
		else dialog.removeAttribute("open");
	}, [lightboxOpen]);
	useEffect(() => {
		if (!lightboxOpen || typeof window === "undefined") return;
		const onLightboxKey = (e) => {
			if (e.metaKey || e.ctrlKey || e.altKey || totalSlides <= 1) return;
			if (e.key === "ArrowLeft") {
				e.preventDefault();
				setLightboxIndex((curr) => {
					const nextIdx = (curr - 1 + totalSlides) % totalSlides;
					commitIndex(nextIdx, { instant: true });
					return nextIdx;
				});
			} else if (e.key === "ArrowRight") {
				e.preventDefault();
				setLightboxIndex((curr) => {
					const nextIdx = (curr + 1) % totalSlides;
					commitIndex(nextIdx, { instant: true });
					return nextIdx;
				});
			}
		};
		window.addEventListener("keydown", onLightboxKey);
		return () => window.removeEventListener("keydown", onLightboxKey);
	}, [
		commitIndex,
		lightboxOpen,
		totalSlides
	]);
	const resolvedThumbnails = useMemo(() => {
		if (thumbnailsProp && thumbnailsProp.length > 0) return thumbnailsProp.map((item, idx) => typeof item === "string" ? {
			src: item,
			alt: `Slide ${idx + 1}`
		} : {
			src: item.src,
			alt: item.alt ?? `Slide ${idx + 1}`
		});
		return slideNodes.map((_, idx) => ({
			src: mediaRegistry[idx]?.src ?? "",
			alt: mediaRegistry[idx]?.alt ?? `Slide ${idx + 1}`
		})).filter((t) => Boolean(t.src));
	}, [
		mediaRegistry,
		slideNodes,
		thumbnailsProp
	]);
	const colConfig = useMemo(() => resolveResponsiveCols(cols), [cols]);
	const trackStyle = {
		...colConfig.vars,
		"--vibe-slider-gap": GAP_VALUES[gap],
		"--vibe-slider-align": align,
		...peek ? { "--vibe-slider-peek": peek } : {},
		...duration ? { "--vibe-slider-duration": `${duration}ms` } : {}
	};
	const isSidePosition = controlsPosition === "sides" || controlsPosition === "inside";
	const isOutsidePosition = controlsPosition === "outside";
	const showSideControls = Boolean(controls && isSidePosition && totalSlides > 1);
	const showOutsideControls = Boolean(controls && isOutsidePosition && totalSlides > 1);
	const showGroupedControls = Boolean(controls && !isSidePosition && !isOutsidePosition && totalSlides > 1);
	const showPlayButton = playButton === true || playButton === "auto" && autoplayMs > 0 || React.isValidElement(playButton);
	const hoverRevealClass = controls === "hover" ? "vibe-slider-controls-hover" : "";
	const effectClass = isStacked ? `vibe-slider-effect-stacked vibe-slider-effect-${effect}` : SCROLL_EFFECTS.has(effect) ? `vibe-slider-effect-${effect}` : "";
	const handleKeyDown = (e) => {
		if (!keyboard) return;
		const target = e.target;
		if ([
			"INPUT",
			"TEXTAREA",
			"SELECT"
		].includes(target.tagName) || target.isContentEditable) return;
		if (e.key === (isVertical ? "ArrowUp" : "ArrowLeft")) {
			e.preventDefault();
			prev();
		} else if (e.key === (isVertical ? "ArrowDown" : "ArrowRight")) {
			e.preventDefault();
			next();
		} else if (e.key === "Home") {
			e.preventDefault();
			commitIndex(0);
		} else if (e.key === "End") {
			e.preventDefault();
			commitIndex(maxIndex);
		}
	};
	const handlePointerDown = (e) => {
		if (!draggable || isStacked || e.button !== 0) return;
		if (e.target.closest("button, a, input, select, textarea, [role=\"button\"]")) return;
		const track = trackRef.current;
		if (!track) return;
		cancelParkRestore();
		pendingTargetRef.current = null;
		scriptedDeadlineRef.current = 0;
		pendingNavReplayRef.current = 0;
		isDraggingRef.current = true;
		dragState.current = {
			active: true,
			startPos: isVertical ? e.clientY : e.clientX,
			scrollStart: isVertical ? track.scrollTop : track.scrollLeft
		};
		setIsDragging(true);
	};
	const handlePointerMove = (e) => {
		if (!dragState.current.active || !trackRef.current) return;
		const delta = dragState.current.startPos - (isVertical ? e.clientY : e.clientX);
		if (isVertical) trackRef.current.scrollTop = dragState.current.scrollStart + delta;
		else trackRef.current.scrollLeft = dragState.current.scrollStart + delta;
	};
	const endDrag = () => {
		if (!dragState.current.active) return;
		dragState.current.active = false;
		isDraggingRef.current = false;
		setIsDragging(false);
	};
	const ctxValue = useMemo(() => ({
		id,
		activeIndex,
		totalSlides,
		visibleCols,
		isStacked,
		isVertical,
		isPlaying,
		canPrev,
		canNext,
		navStops,
		activeStopIndex,
		fullscreen,
		aspect,
		controlsPosition,
		indicators: resolvedIndicators,
		indicatorsPosition,
		indicatorVariant,
		thumbnails: resolvedThumbnails,
		goTo: commitIndex,
		prev,
		next,
		toggleAutoplay,
		openFullscreen,
		registerSlideMedia
	}), [
		activeIndex,
		activeStopIndex,
		aspect,
		canNext,
		canPrev,
		commitIndex,
		controlsPosition,
		fullscreen,
		id,
		indicatorVariant,
		indicatorsPosition,
		isPlaying,
		isStacked,
		isVertical,
		navStops,
		next,
		openFullscreen,
		prev,
		registerSlideMedia,
		resolvedIndicators,
		resolvedThumbnails,
		toggleAutoplay,
		totalSlides,
		visibleCols
	]);
	const renderedIndicators = customSlots.indicators ?? (resolvedIndicators !== "none" && totalSlides > 1 ? /* @__PURE__ */ jsx(SliderIndicators, {}) : null);
	const renderedPrev = customSlots.prev ?? /* @__PURE__ */ jsx(SliderPrev, {});
	const renderedNext = customSlots.next ?? /* @__PURE__ */ jsx(SliderNext, {});
	const topControlsHeader = controlsPosition === "top-right" || indicatorsPosition === "top" || counter ? /* @__PURE__ */ jsxs("div", {
		className: "vibe-slider-outside-chrome mb-3 flex items-center justify-between gap-3",
		children: [/* @__PURE__ */ jsx("div", {
			className: "flex items-center gap-2",
			children: counter && totalSlides > 0 && /* @__PURE__ */ jsxs("span", {
				className: "inline-flex items-center rounded-md bg-muted/80 px-2 py-0.5 text-xs font-mono text-muted-foreground",
				children: [
					activeIndex + 1,
					" / ",
					totalSlides
				]
			})
		}), /* @__PURE__ */ jsxs("div", {
			className: "flex items-center gap-2",
			children: [indicatorsPosition === "top" && renderedIndicators, showGroupedControls && controlsPosition === "top-right" && /* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-1.5",
				children: [renderedPrev, renderedNext]
			})]
		})]
	}) : null;
	const currentLightboxMedia = mediaRegistry[lightboxIndex];
	const customRoundedClasses = extractRoundedClasses(className);
	const hasHeightClass = hasBoundedHeightClass(className);
	const isSingleFlushCols = !colConfig.isAuto && Object.keys(colConfig.vars).length === 1 && colConfig.base <= 1;
	const hasOuterChrome = variant === "card" || variant === "elevated" || variant === "muted" || isOutsidePosition || controlsPosition === "top-right" || controlsPosition.startsWith("bottom") || indicatorsPosition === "top" || indicatorsPosition === "bottom" || Boolean(topControlsHeader) || Boolean(showPlayButton);
	const clipOnRoot = Boolean(customRoundedClasses) && !hasOuterChrome && gap === "none" && isSingleFlushCols;
	const forwardRoundedClasses = clipOnRoot ? "" : customRoundedClasses;
	const insetStyle = {};
	if (renderedIndicators && (indicatorsPosition === "bottom-inside" || indicatorsPosition === "inside")) insetStyle["--vibe-slider-bottom-inset"] = resolvedIndicators === "thumbnails" ? "4rem" : resolvedIndicators === "progress" ? "1rem" : "2.25rem";
	if (renderedIndicators && indicatorsPosition === "top-inside") insetStyle["--vibe-slider-top-inset"] = resolvedIndicators === "thumbnails" ? "4rem" : resolvedIndicators === "progress" ? "1rem" : "2.25rem";
	else if (customSlots.fullscreen) insetStyle["--vibe-slider-top-inset"] = "2.25rem";
	if (showSideControls) insetStyle["--vibe-slider-controls-inset"] = "2.5rem";
	return /* @__PURE__ */ jsx(SliderContext.Provider, {
		value: ctxValue,
		children: /* @__PURE__ */ jsxs("section", {
			ref: setRootRef,
			role: "region",
			"aria-roledescription": "carousel",
			"aria-label": label ?? "Image slider",
			tabIndex: keyboard ? 0 : void 0,
			onKeyDown: handleKeyDown,
			onMouseEnter: () => pauseOnHover && setIsPausedByHover(true),
			onMouseLeave: () => pauseOnHover && setIsPausedByHover(false),
			onFocusCapture: () => pauseOnFocus && setIsPausedByFocus(true),
			onBlurCapture: () => pauseOnFocus && setIsPausedByFocus(false),
			className: cn("vibe-slider group relative", VARIANT_CLASSES[variant], hoverRevealClass, colConfig.isAuto && "vibe-slider-cols-auto", align === "center" && "vibe-slider-align-center", isVertical && "vibe-slider-vertical", snap === "proximity" && "vibe-slider-snap-proximity", snap === "none" && "vibe-slider-snap-none", isSingleParkingLoop && "vibe-slider-loop", effectClass, customSlots.fullscreen && "vibe-slider-custom-fullscreen", hasHeightClass && "vibe-slider-has-height", clipOnRoot && "vibe-slider-root-clip overflow-hidden", forwardRoundedClasses && "vibe-slider-custom-radius", className),
			style: {
				...trackStyle,
				...insetStyle,
				...style
			},
			...props,
			children: [
				topControlsHeader,
				/* @__PURE__ */ jsxs("div", {
					className: cn("vibe-slider-viewport relative", showOutsideControls && "flex items-center gap-2 sm:gap-3", !showOutsideControls && forwardRoundedClasses && cn("overflow-hidden", forwardRoundedClasses)),
					children: [
						showOutsideControls && /* @__PURE__ */ jsx("div", {
							className: "shrink-0 z-20",
							children: renderedPrev
						}),
						showSideControls && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("div", {
							className: cn("pointer-events-none absolute z-10 flex items-center", isVertical ? "top-2 left-1/2 -translate-x-1/2" : "top-1/2 left-2 -translate-y-1/2"),
							children: /* @__PURE__ */ jsx("div", {
								className: "pointer-events-auto",
								children: renderedPrev
							})
						}), /* @__PURE__ */ jsx("div", {
							className: cn("pointer-events-none absolute z-10 flex items-center", isVertical ? "bottom-2 left-1/2 -translate-x-1/2" : "top-1/2 right-2 -translate-y-1/2"),
							children: /* @__PURE__ */ jsx("div", {
								className: "pointer-events-auto",
								children: renderedNext
							})
						})] }),
						indicatorsPosition === "top-inside" && renderedIndicators && /* @__PURE__ */ jsx("div", {
							className: "pointer-events-none absolute inset-x-0 top-3 z-20 flex justify-center px-3",
							children: /* @__PURE__ */ jsx("div", {
								className: "pointer-events-auto",
								children: renderedIndicators
							})
						}),
						/* @__PURE__ */ jsx("div", {
							ref: trackRef,
							role: "group",
							tabIndex: 0,
							"aria-label": "Slides",
							onPointerDown: handlePointerDown,
							onPointerMove: handlePointerMove,
							onPointerUp: endDrag,
							onPointerCancel: endDrag,
							className: cn("vibe-slider-track focus-visible:outline-2 focus-visible:outline-ring focus-visible:outline-offset-2", showOutsideControls && "flex-1 min-w-0", forwardRoundedClasses, isDragging && "is-dragging cursor-grabbing", peek && "px-(--vibe-slider-peek)"),
							children: slideNodes.map((slide, idx) => {
								const isSliderItemElement = React.isValidElement(slide) && slide.type === SliderItem;
								return /* @__PURE__ */ jsx(SlideIndexContext.Provider, {
									value: idx,
									children: isSliderItemElement ? slide : /* @__PURE__ */ jsx("div", {
										role: "group",
										"data-slide-index": idx,
										"aria-roledescription": "slide",
										"aria-label": `Slide ${idx + 1} of ${totalSlides}`,
										className: cn("vibe-slider-item", isStacked && idx === activeIndex && "is-active"),
										children: slide
									})
								}, React.isValidElement(slide) && slide.key || idx);
							})
						}),
						showOutsideControls && /* @__PURE__ */ jsx("div", {
							className: "shrink-0 z-20",
							children: renderedNext
						}),
						customSlots.fullscreen && /* @__PURE__ */ jsx("div", {
							className: "absolute top-2.5 right-2.5 z-10",
							children: customSlots.fullscreen
						}),
						(indicatorsPosition === "inside" || indicatorsPosition === "bottom-inside") && renderedIndicators && /* @__PURE__ */ jsx("div", {
							className: "absolute inset-x-0 bottom-3 z-10 flex justify-center px-3",
							children: renderedIndicators
						})
					]
				}),
				(showPlayButton || indicatorsPosition === "bottom" && renderedIndicators || showGroupedControls && controlsPosition !== "top-right") && /* @__PURE__ */ jsxs("div", {
					className: cn("vibe-slider-outside-chrome mt-3 flex flex-wrap items-center gap-3", controlsPosition === "bottom-right" || controlsPosition === "bottom-between" ? "justify-between" : controlsPosition === "bottom-left" ? "justify-between flex-row-reverse" : "justify-center"),
					children: [
						showPlayButton && (React.isValidElement(playButton) ? playButton : /* @__PURE__ */ jsx("button", {
							type: "button",
							onClick: toggleAutoplay,
							"aria-label": isPlaying ? "Pause autoplay" : "Play autoplay",
							className: "vibe-slider-control-btn inline-flex size-9 min-w-6 min-h-6 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white/85 shadow-lg backdrop-blur-md transition-all hover:bg-black/70 hover:text-white active:scale-95 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80",
							children: isPlaying ? /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "currentColor",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("rect", {
									x: "6",
									y: "4",
									width: "4",
									height: "16",
									rx: "1"
								}), /* @__PURE__ */ jsx("rect", {
									x: "14",
									y: "4",
									width: "4",
									height: "16",
									rx: "1"
								})]
							}) : /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "currentColor",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("polygon", { points: "6 3 20 12 6 21 6 3" })
							})
						})),
						indicatorsPosition === "bottom" && renderedIndicators,
						showGroupedControls && controlsPosition !== "top-right" && /* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-1.5",
							children: [renderedPrev, renderedNext]
						})
					]
				}),
				/* @__PURE__ */ jsx("p", {
					className: "sr-only",
					role: "status",
					"aria-live": "polite",
					children: statusMessage
				}),
				fullscreen && /* @__PURE__ */ jsxs("dialog", {
					ref: lightboxRef,
					"aria-label": "Fullscreen slide preview",
					closedby: "any",
					onClose: () => setLightboxOpen(false),
					onClick: (e) => {
						if (e.target === lightboxRef.current) setLightboxOpen(false);
					},
					className: "vibe-modal vibe-image-lightbox m-auto max-w-4xl w-[94vw] rounded-2xl bg-neutral-950/95 text-white p-4 border border-white/10 shadow-2xl backdrop:bg-black/80",
					children: [/* @__PURE__ */ jsxs("div", {
						className: "flex items-center justify-between gap-3 pb-3 border-b border-white/10",
						children: [/* @__PURE__ */ jsxs("span", {
							className: "text-xs font-mono text-white/75",
							children: [
								lightboxIndex + 1,
								" / ",
								Math.max(1, totalSlides)
							]
						}), /* @__PURE__ */ jsxs("div", {
							className: "flex items-center gap-2",
							children: [
								/* @__PURE__ */ jsx("button", {
									type: "button",
									onClick: () => {
										const nextIdx = (lightboxIndex - 1 + totalSlides) % Math.max(1, totalSlides);
										setLightboxIndex(nextIdx);
										commitIndex(nextIdx, { instant: true });
									},
									"aria-label": "Previous fullscreen slide",
									className: "inline-flex size-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80",
									children: /* @__PURE__ */ jsx("svg", {
										className: "size-4",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "m15 18-6-6 6-6" })
									})
								}),
								/* @__PURE__ */ jsx("button", {
									type: "button",
									onClick: () => {
										const nextIdx = (lightboxIndex + 1) % Math.max(1, totalSlides);
										setLightboxIndex(nextIdx);
										commitIndex(nextIdx, { instant: true });
									},
									"aria-label": "Next fullscreen slide",
									className: "inline-flex size-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80",
									children: /* @__PURE__ */ jsx("svg", {
										className: "size-4",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "m9 18 6-6-6-6" })
									})
								}),
								/* @__PURE__ */ jsx("button", {
									type: "button",
									onClick: () => setLightboxOpen(false),
									"aria-label": "Close fullscreen",
									className: "inline-flex size-8 items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80",
									children: /* @__PURE__ */ jsx("svg", {
										className: "size-4",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M18 6 6 18M6 6l12 12" })
									})
								})
							]
						})]
					}), /* @__PURE__ */ jsxs("div", {
						className: "vibe-lightbox-slide-stage mt-3 flex flex-col items-center justify-center min-h-75",
						children: [currentLightboxMedia?.src ? /* @__PURE__ */ jsx("img", {
							src: currentLightboxMedia.src,
							alt: currentLightboxMedia.alt ?? `Slide ${lightboxIndex + 1}`,
							className: "max-h-[75vh] w-auto rounded-lg object-contain"
						}) : /* @__PURE__ */ jsx("div", {
							className: "w-full p-4",
							children: slideNodes[lightboxIndex]
						}), currentLightboxMedia?.caption && /* @__PURE__ */ jsx("p", {
							className: "mt-2 text-xs text-white/75",
							children: currentLightboxMedia.caption
						})]
					})]
				})
			]
		})
	});
});
Slider.displayName = "Slider";
//#endregion
export { Slider, SliderCaption, SliderFullscreen, SliderIndicators, SliderItem, SliderNext, SliderPrev, useSlider };
