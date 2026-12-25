'use client';
import { cn } from "../lib/cn.js";
import { VibeMotion } from "../lib/motion-engine.js";
import { canAnimateElement, hasWaapiSupport, playManagedMotion } from "../lib/motion.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Stat.tsx
var STAT_VARIANTS = {
	default: "bg-card border border-border shadow-2xs",
	outline: "bg-transparent border border-border shadow-none",
	flat: "bg-muted/50 border border-transparent shadow-none",
	muted: "bg-muted/50 border border-transparent shadow-none",
	elevated: "bg-card border border-border/80 shadow-md"
};
function resolveTrendStyle(trend) {
	if (trend === "up" || trend === "positive" || trend === "success") return {
		className: "bg-success/10 text-success border-success/20",
		dir: "up"
	};
	if (trend === "down" || trend === "negative" || trend === "destructive") return {
		className: "bg-destructive/10 text-destructive border-destructive/20",
		dir: "down"
	};
	return {
		className: "bg-muted text-muted-foreground border-border/60",
		dir: "neutral"
	};
}
function resolveChartColorClass(chartColor, trend) {
	switch (chartColor) {
		case "primary": return "text-primary";
		case "success": return "text-success";
		case "destructive": return "text-destructive";
		case "warning": return "text-warning";
		case "info": return "text-info";
		case "muted": return "text-muted-foreground";
	}
	if (trend === "up" || trend === "positive" || trend === "success") return "text-success";
	if (trend === "down" || trend === "negative" || trend === "destructive") return "text-destructive";
	return "text-primary";
}
function Stat({ label, title, value, change, trend = "neutral", description, icon, variant = "default", chart, chartType = "area", chartColor, chartHeight = 44, chartLabel, animation = "auto", href, target, rel, ref, renderAnchor, className, children, ...props }) {
	const chartGradId = `vibe-stat-grad-${React$1.useId().replace(/:/g, "")}`;
	const displayLabel = label ?? title;
	const trendStyle = resolveTrendStyle(trend);
	const hasChange = change !== void 0 && change !== null;
	const hasDescription = description !== void 0 && description !== null && description !== "";
	const resolvedChartHeight = Math.max(20, Math.min(160, Math.round(chartHeight)));
	const chartGeometry = React$1.useMemo(() => {
		const pts = Array.isArray(chart) ? chart.filter((v) => typeof v === "number" && Number.isFinite(v)) : [];
		if (pts.length < 2) return null;
		const vw = 160;
		const vh = resolvedChartHeight;
		const padX = 1;
		const padY = 4;
		const innerW = vw - padX * 2;
		const innerH = Math.max(8, vh - padY * 2);
		const minVal = Math.min(...pts);
		const maxVal = Math.max(...pts);
		const isFlat = Math.abs(maxVal - minVal) < 1e-9;
		const span = isFlat ? 1 : maxVal - minVal;
		if (chartType === "bar") {
			const gap = pts.length > 16 ? 1.5 : 3;
			const barW = Math.max(1.5, (innerW - gap * (pts.length - 1)) / pts.length);
			return {
				type: "bar",
				vw,
				vh,
				bars: pts.map((pt, idx) => {
					const barH = isFlat ? innerH * .5 : Math.max(4, (pt - minVal) / span * innerH);
					return {
						x: Number((padX + idx * (barW + gap)).toFixed(1)),
						y: Number((vh - barH).toFixed(1)),
						w: Number(barW.toFixed(1)),
						h: Number(barH.toFixed(1)),
						last: idx === pts.length - 1
					};
				})
			};
		}
		const linePath = `M ${pts.map((pt, idx) => {
			return `${(padX + idx / (pts.length - 1) * innerW).toFixed(1)} ${isFlat ? (vh / 2).toFixed(1) : (padY + innerH - (pt - minVal) / span * innerH).toFixed(1)}`;
		}).join(" L ")}`;
		return {
			type: chartType,
			vw,
			vh,
			linePath,
			areaPath: `${linePath} L ${159 .toFixed(1)} ${vh} L ${padX} ${vh} Z`
		};
	}, [
		chart,
		chartType,
		resolvedChartHeight
	]);
	const chartColorClass = resolveChartColorClass(chartColor, trend);
	const chartAriaLabel = chartLabel !== void 0 && chartLabel !== "" ? chartLabel : typeof displayLabel === "string" && displayLabel !== "" ? `${displayLabel} chart` : void 0;
	const rootRef = React$1.useRef(null);
	const valueRef = React$1.useRef(null);
	const iconRef = React$1.useRef(null);
	const trendRef = React$1.useRef(null);
	const chartRef = React$1.useRef(null);
	React$1.useEffect(() => {
		const root = rootRef.current;
		if (!root || !canAnimateElement(animation) || !hasWaapiSupport()) return;
		let stopReveal;
		let countCtrl = null;
		let iconCtrl = null;
		let trendCtrl = null;
		let chartCtrl = null;
		stopReveal = VibeMotion.onReveal(root, () => {
			const v = valueRef.current;
			if (v && /\d/.test(v.textContent ?? "")) countCtrl = VibeMotion.countTo(v);
			if (iconRef.current) iconCtrl = playManagedMotion(iconRef.current, { scale: [
				.82,
				1.06,
				1
			] }, {
				ease: "bouncy",
				duration: .45
			});
			if (trendRef.current) trendCtrl = playManagedMotion(trendRef.current, {
				opacity: [.001, 1],
				y: [4, 0]
			}, {
				duration: .3,
				ease: "outExpo",
				delay: .12
			});
			if (chartRef.current) chartCtrl = playManagedMotion(chartRef.current, {
				opacity: [.001, 1],
				y: [4, 0]
			}, {
				duration: .32,
				ease: "outExpo",
				delay: .08
			});
		});
		return () => {
			stopReveal?.();
			countCtrl?.stop?.();
			iconCtrl?.stop?.();
			trendCtrl?.stop?.();
			chartCtrl?.stop?.();
		};
	}, [animation, value]);
	const content = /* @__PURE__ */ jsxs(Fragment, { children: [
		/* @__PURE__ */ jsxs("div", {
			className: "flex items-start justify-between gap-3",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "min-w-0 space-y-1",
				children: [displayLabel ? /* @__PURE__ */ jsx("p", {
					className: "vibe-stat-label text-xs sm:text-sm font-medium text-muted-foreground truncate",
					children: displayLabel
				}) : null, value !== void 0 && value !== null ? /* @__PURE__ */ jsx("div", {
					ref: valueRef,
					className: "vibe-stat-value text-2xl sm:text-3xl font-bold tracking-tight text-foreground tabular-nums",
					children: value
				}) : null]
			}), icon ? /* @__PURE__ */ jsx("div", {
				ref: iconRef,
				className: "vibe-stat-icon shrink-0 size-10 rounded-lg bg-muted/70 text-muted-foreground border border-border/60 flex items-center justify-center [&>svg]:size-5",
				"aria-hidden": "true",
				children: icon
			}) : null]
		}),
		hasChange || hasDescription ? /* @__PURE__ */ jsxs("div", {
			className: "vibe-stat-meta flex flex-wrap items-center gap-2 text-xs",
			children: [hasChange ? /* @__PURE__ */ jsxs("span", {
				ref: trendRef,
				className: cn("vibe-stat-trend inline-flex items-center gap-1 rounded-full border px-2 py-0.5 font-medium tabular-nums", trendStyle.className),
				children: [trendStyle.dir === "up" ? /* @__PURE__ */ jsxs("svg", {
					className: "size-3",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("path", { d: "m7 17 10-10" }), /* @__PURE__ */ jsx("path", { d: "M7 7h10v10" })]
				}) : trendStyle.dir === "down" ? /* @__PURE__ */ jsxs("svg", {
					className: "size-3",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("path", { d: "m7 7 10 10" }), /* @__PURE__ */ jsx("path", { d: "M17 7v10H7" })]
				}) : null, /* @__PURE__ */ jsx("span", { children: change })]
			}) : null, hasDescription ? /* @__PURE__ */ jsx("span", {
				className: "vibe-stat-description text-muted-foreground",
				children: description
			}) : null]
		}) : null,
		chartGeometry ? /* @__PURE__ */ jsx("div", {
			ref: chartRef,
			className: cn("vibe-stat-chart w-full pt-0.5", chartColorClass),
			style: { height: resolvedChartHeight },
			children: /* @__PURE__ */ jsx("svg", {
				className: "block h-full w-full overflow-visible",
				viewBox: `0 0 ${chartGeometry.vw} ${chartGeometry.vh}`,
				preserveAspectRatio: "none",
				role: chartAriaLabel ? "img" : void 0,
				"aria-label": chartAriaLabel,
				"aria-hidden": chartAriaLabel ? void 0 : true,
				children: chartGeometry.type === "bar" ? chartGeometry.bars.map((bar, idx) => /* @__PURE__ */ jsx("rect", {
					x: bar.x,
					y: bar.y,
					width: bar.w,
					height: bar.h,
					rx: "2",
					fill: "currentColor",
					fillOpacity: bar.last ? .95 : .38
				}, idx)) : /* @__PURE__ */ jsxs(Fragment, { children: [chartGeometry.type === "area" ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("defs", { children: /* @__PURE__ */ jsxs("linearGradient", {
					id: chartGradId,
					x1: "0",
					y1: "0",
					x2: "0",
					y2: "1",
					children: [/* @__PURE__ */ jsx("stop", {
						offset: "0%",
						stopColor: "currentColor",
						stopOpacity: "0.24"
					}), /* @__PURE__ */ jsx("stop", {
						offset: "100%",
						stopColor: "currentColor",
						stopOpacity: "0.01"
					})]
				}) }), /* @__PURE__ */ jsx("path", {
					d: chartGeometry.areaPath,
					fill: `url(#${chartGradId})`
				})] }) : null, /* @__PURE__ */ jsx("path", {
					d: chartGeometry.linePath,
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "2",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					vectorEffect: "non-scaling-stroke"
				})] })
			})
		}) : null,
		children ? /* @__PURE__ */ jsx("div", {
			className: "vibe-stat-extra pt-1",
			children
		}) : null
	] });
	const classes = cn("vibe-stat flex flex-col gap-3 rounded-xl p-4 sm:p-5 text-card-foreground transition-colors", STAT_VARIANTS[variant] ?? STAT_VARIANTS.default, href && "hover:border-primary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background", className);
	if (href) {
		const anchorProps = {
			...props,
			href,
			...target !== void 0 ? { target } : {},
			...rel !== void 0 ? { rel } : {},
			className: classes
		};
		if (renderAnchor) return /* @__PURE__ */ jsx(Fragment, { children: renderAnchor({
			...anchorProps,
			children: content
		}) });
		return /* @__PURE__ */ jsx("a", {
			ref: (node) => {
				rootRef.current = node;
				if (typeof ref === "function") ref(node);
				else if (ref && typeof ref === "object") ref.current = node;
			},
			...anchorProps,
			children: content
		});
	}
	return /* @__PURE__ */ jsx("div", {
		ref: (node) => {
			rootRef.current = node;
			if (typeof ref === "function") ref(node);
			else if (ref && typeof ref === "object") ref.current = node;
		},
		className: classes,
		...props,
		children: content
	});
}
//#endregion
export { Stat };
