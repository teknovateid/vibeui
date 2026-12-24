'use client';
import { cn } from "../lib/cn.js";
import { applyVibeChartTheme, cloneChartConfig } from "../lib/chart-theme.js";
import { Empty } from "./Empty.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Chart.tsx
var chartConstructor = null;
var chartConstructorPromise = null;
var zoomPluginRegistered = false;
var zoomPluginPromise = null;
async function ensureChartConstructor() {
	if (chartConstructor || typeof window === "undefined") return chartConstructor;
	if (!chartConstructorPromise) chartConstructorPromise = import("chart.js/auto").then((mod) => {
		const ctor = mod.default ?? mod;
		chartConstructor = ctor;
		return ctor;
	}).catch(() => {
		chartConstructorPromise = null;
		return null;
	});
	return chartConstructorPromise;
}
async function ensureZoomPlugin(ChartCtor) {
	if (zoomPluginRegistered || typeof window === "undefined") return;
	if (!zoomPluginPromise) zoomPluginPromise = import("chartjs-plugin-zoom").then((mod) => {
		const plugin = mod.default ?? mod;
		if (plugin && !zoomPluginRegistered) {
			ChartCtor.register(plugin);
			zoomPluginRegistered = true;
		}
	}).catch(() => {
		zoomPluginPromise = null;
	});
	await zoomPluginPromise;
}
function VibeChartInner({ id, config, type = "line", data, options, sparkline = false, zoom = false, height = 300, loading = false, label, ariaLabel = "Interactive chart", "aria-label": ariaLabelProp, "aria-describedby": ariaDescribedBy, className, style, fallback, children }, ref) {
	const containerRef = React$1.useRef(null);
	const canvasRef = React$1.useRef(null);
	const chartRef = React$1.useRef(null);
	const mountedTypeRef = React$1.useRef(null);
	const mountedAxisRef = React$1.useRef("x");
	const effectiveAriaLabel = label ?? ariaLabelProp ?? ariaLabel;
	React$1.useImperativeHandle(ref, () => ({
		getChart: () => chartRef.current,
		getCanvas: () => canvasRef.current,
		zoom: (factor = 1.2) => {
			chartRef.current?.zoom?.(factor);
		},
		zoomIn: (factor = 1.2) => {
			chartRef.current?.zoom?.(factor);
		},
		zoomOut: (factor = .8) => {
			chartRef.current?.zoom?.(factor);
		},
		resetZoom: () => {
			chartRef.current?.resetZoom?.();
		},
		pan: (amount) => {
			chartRef.current?.pan?.(amount);
		},
		download: (filename = "vibe-chart.png") => {
			const instance = chartRef.current;
			const canvas = canvasRef.current;
			const dataUrl = instance?.toBase64Image?.("image/png", 1) || canvas?.toDataURL?.("image/png");
			if (!dataUrl || typeof document === "undefined") return false;
			const link = document.createElement("a");
			link.href = dataUrl;
			link.download = filename;
			document.body.appendChild(link);
			link.click();
			link.remove();
			return true;
		},
		update: (mode) => {
			chartRef.current?.update(mode);
		}
	}), []);
	const resolvedConfig = React$1.useMemo(() => {
		const base = config ? cloneChartConfig(config) : {
			type,
			data: cloneChartConfig(data ?? {
				labels: [],
				datasets: []
			}),
			options: cloneChartConfig(options ?? {})
		};
		const opts = base.options ?? {};
		const plugins = opts.plugins ?? {};
		if (sparkline) {
			plugins.legend = { display: false };
			opts.scales = {
				x: { display: false },
				y: { display: false }
			};
		}
		if (zoom) {
			const defaultZoomConfig = {
				pan: {
					enabled: true,
					mode: "x"
				},
				zoom: {
					wheel: { enabled: true },
					pinch: { enabled: true },
					mode: "x"
				}
			};
			if (typeof zoom === "object") {
				const zoomObj = zoom;
				plugins.zoom = {
					...defaultZoomConfig,
					...zoomObj,
					pan: {
						...defaultZoomConfig.pan,
						...zoomObj.pan ?? {}
					},
					zoom: {
						...defaultZoomConfig.zoom,
						...zoomObj.zoom ?? {}
					}
				};
			} else plugins.zoom = plugins.zoom ?? defaultZoomConfig;
		}
		opts.plugins = plugins;
		base.options = opts;
		return base;
	}, [
		config,
		data,
		options,
		sparkline,
		type,
		zoom
	]);
	const hasZoomPlugin = React$1.useMemo(() => {
		const plugins = resolvedConfig.options?.plugins ?? {};
		return Boolean(zoom || plugins.zoom);
	}, [resolvedConfig, zoom]);
	React$1.useEffect(() => {
		if (loading) {
			if (chartRef.current) {
				chartRef.current.destroy();
				chartRef.current = null;
				mountedTypeRef.current = null;
				mountedAxisRef.current = "x";
			}
			return;
		}
		const canvas = canvasRef.current;
		if (!canvas) return;
		let cancelled = false;
		const syncChartTheme = (inPlaceOnly, ChartCtor = chartConstructor) => {
			if (cancelled) return;
			const themed = applyVibeChartTheme(resolvedConfig, containerRef.current ?? void 0);
			const nextAxis = themed.options?.indexAxis ?? "x";
			if (inPlaceOnly && chartRef.current && chartRef.current.canvas === canvas && mountedTypeRef.current === themed.type && mountedAxisRef.current === nextAxis) {
				chartRef.current.data = themed.data;
				chartRef.current.options = themed.options ?? {};
				chartRef.current.update("none");
				return;
			}
			if (!ChartCtor) return;
			if (chartRef.current) {
				chartRef.current.destroy();
				chartRef.current = null;
			}
			mountedTypeRef.current = themed.type;
			mountedAxisRef.current = nextAxis;
			chartRef.current = new ChartCtor(canvas, themed);
		};
		const initChart = async () => {
			const ChartCtor = await ensureChartConstructor();
			if (!ChartCtor || cancelled) return;
			if (hasZoomPlugin) await ensureZoomPlugin(ChartCtor);
			if (!cancelled) {
				const nextAxis = resolvedConfig.options?.indexAxis ?? "x";
				syncChartTheme(Boolean(chartRef.current && chartRef.current.canvas === canvas && mountedTypeRef.current === resolvedConfig.type && mountedAxisRef.current === nextAxis), ChartCtor);
			}
		};
		initChart();
		const observer = new MutationObserver(() => {
			syncChartTheme(true);
		});
		observer.observe(document.documentElement, {
			attributes: true,
			attributeFilter: ["class"]
		});
		const metaScheme = document.head.querySelector("meta[name=\"color-scheme\"]");
		if (metaScheme) observer.observe(metaScheme, {
			attributes: true,
			attributeFilter: ["content"]
		});
		const mediaQuery = window.matchMedia?.("(prefers-color-scheme: dark)");
		const onMediaChange = () => syncChartTheme(true);
		mediaQuery?.addEventListener?.("change", onMediaChange);
		const onVibeThemeChange = () => syncChartTheme(true);
		window.addEventListener("vibe:theme-change", onVibeThemeChange);
		window.addEventListener("theme-changed", onVibeThemeChange);
		return () => {
			cancelled = true;
			observer.disconnect();
			mediaQuery?.removeEventListener?.("change", onMediaChange);
			window.removeEventListener("vibe:theme-change", onVibeThemeChange);
			window.removeEventListener("theme-changed", onVibeThemeChange);
		};
	}, [
		hasZoomPlugin,
		loading,
		resolvedConfig
	]);
	React$1.useEffect(() => {
		return () => {
			if (chartRef.current) {
				chartRef.current.destroy();
				chartRef.current = null;
				mountedTypeRef.current = null;
				mountedAxisRef.current = "x";
			}
		};
	}, []);
	const styleHeight = typeof height === "number" ? `${height}px` : height;
	const mergedStyle = {
		minHeight: styleHeight,
		height: styleHeight,
		...style
	};
	if (loading) return /* @__PURE__ */ jsx("div", {
		ref: containerRef,
		id,
		style: mergedStyle,
		className: cn("vibe-chart relative w-full overflow-hidden transition-all duration-200 select-none", className),
		"aria-busy": "true",
		"aria-label": "Loading chart",
		children: /* @__PURE__ */ jsx("div", {
			"aria-hidden": "true",
			className: "vibe-chart-skeleton absolute inset-0 z-10 flex flex-col justify-end gap-2 p-3 bg-card/40 backdrop-blur-[1px] pointer-events-none",
			children: /* @__PURE__ */ jsxs("div", {
				className: "w-full h-full flex items-end gap-2.5 pb-2 px-2",
				children: [
					/* @__PURE__ */ jsx("div", { className: "flex-1 bg-muted/40 rounded-t-md h-[40%] animate-pulse" }),
					/* @__PURE__ */ jsx("div", { className: "flex-1 bg-muted/50 rounded-t-md h-[70%] animate-pulse" }),
					/* @__PURE__ */ jsx("div", { className: "flex-1 bg-muted/30 rounded-t-md h-[55%] animate-pulse" }),
					/* @__PURE__ */ jsx("div", { className: "flex-1 bg-muted/60 rounded-t-md h-[85%] animate-pulse" }),
					/* @__PURE__ */ jsx("div", { className: "flex-1 bg-muted/40 rounded-t-md h-[60%] animate-pulse" }),
					/* @__PURE__ */ jsx("div", { className: "flex-1 bg-muted/50 rounded-t-md h-[95%] animate-pulse" })
				]
			})
		})
	});
	return /* @__PURE__ */ jsx("div", {
		ref: containerRef,
		id,
		style: mergedStyle,
		"aria-busy": "false",
		className: cn("vibe-chart relative w-full overflow-hidden transition-all duration-200 select-none", className),
		children: /* @__PURE__ */ jsx("canvas", {
			ref: canvasRef,
			role: "img",
			"aria-label": effectiveAriaLabel,
			"aria-describedby": ariaDescribedBy,
			className: "w-full h-full relative z-0",
			children: children ?? fallback ?? /* @__PURE__ */ jsx("p", { children: effectiveAriaLabel })
		})
	});
}
var VibeChart = React$1.forwardRef(VibeChartInner);
VibeChart.displayName = "VibeChart";
/**
* Empty-state fallback matching chart dimensions when metric datasets are empty.
*/
var ChartEmpty = React$1.forwardRef(function ChartEmpty({ variant = "card", icon = "chart", height, title, description, action, actions, children, className, style, locale, ...props }, ref) {
	const isId = locale ? String(locale).toLowerCase().startsWith("id") : typeof document !== "undefined" && document.documentElement.lang?.toLowerCase().startsWith("id");
	const resolvedTitle = (title === void 0 || title === null || title === "") && (description === void 0 || description === null || description === "") && !action && !actions && !children ? isId ? "Belum ada data grafik" : "No chart data available" : title;
	const minHeight = height !== void 0 && height !== null && String(height).trim() !== "" ? height : void 0;
	return /* @__PURE__ */ jsx(Empty, {
		ref,
		variant,
		icon,
		title: resolvedTitle,
		description,
		action,
		actions,
		locale,
		className: cn("vibe-chart-empty", className),
		style: minHeight !== void 0 ? {
			minHeight,
			...style
		} : style,
		...props,
		children
	});
});
ChartEmpty.displayName = "ChartEmpty";
//#endregion
export { ChartEmpty, VibeChart };
