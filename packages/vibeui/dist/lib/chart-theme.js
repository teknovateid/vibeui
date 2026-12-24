//#region src/lib/chart-theme.ts
function cloneChartConfig(value) {
	if (value === null || typeof value !== "object") return value;
	if (typeof value === "function" || value instanceof Date || value instanceof RegExp) return value;
	if (Array.isArray(value)) return value.map((item) => cloneChartConfig(item));
	if (typeof Element !== "undefined" && value instanceof Element) return value;
	const copy = {};
	for (const [key, val] of Object.entries(value)) copy[key] = cloneChartConfig(val);
	return copy;
}
function isVibeDarkActive(target) {
	if (typeof document === "undefined") return false;
	if (target?.closest(".canvas-theme-light, .light")) return false;
	if (target?.closest(".canvas-theme-dark")) return true;
	if (document.documentElement.classList.contains("dark") || document.documentElement.classList.contains("canvas-theme-dark")) return true;
	return document.querySelector("meta[name=\"color-scheme\"]")?.getAttribute("content") === "dark";
}
function getCssVar(name, target) {
	if (typeof window === "undefined" || typeof document === "undefined") return "";
	const el = target ?? document.querySelector(".layout-root") ?? document.body ?? document.documentElement;
	const style = window.getComputedStyle(el);
	let val = style.getPropertyValue(name).trim();
	if (!val && name.startsWith("--")) val = style.getPropertyValue(`--color-${name.slice(2)}`).trim();
	if (!val && el !== document.documentElement) {
		const rootStyle = window.getComputedStyle(document.documentElement);
		val = rootStyle.getPropertyValue(name).trim() || rootStyle.getPropertyValue(`--color-${name.slice(2)}`).trim();
	}
	return val;
}
function parseHexToRgba(hex, alpha = 1) {
	const clean = hex.replace("#", "");
	const normalized = clean.length === 3 ? clean.split("").map((c) => c + c).join("") : clean;
	const intVal = Number.parseInt(normalized.slice(0, 6), 16);
	return `rgba(${intVal >> 16 & 255}, ${intVal >> 8 & 255}, ${intVal & 255}, ${alpha})`;
}
function applyAlphaToCssColor(color, alpha) {
	const clamped = Math.max(0, Math.min(1, alpha));
	if (color.startsWith("#")) return parseHexToRgba(color, clamped);
	const oklchMatch = color.match(/^oklch\(\s*([^)]+?)(?:\s*\/\s*[^)]+)?\s*\)$/i);
	if (oklchMatch) return `oklch(${oklchMatch[1].trim()} / ${clamped})`;
	if (color.startsWith("rgb(")) return color.includes(",") ? color.replace(/^rgb\(/i, "rgba(").replace(/\)$/, `, ${clamped})`) : color.replace(/\)$/, ` / ${clamped})`);
	if (color.startsWith("hsl(")) return color.includes(",") ? color.replace(/^hsl\(/i, "hsla(").replace(/\)$/, `, ${clamped})`) : color.replace(/\)$/, ` / ${clamped})`);
	if (color.startsWith("rgba(") || color.startsWith("hsla(")) return color.replace(/,\s*[\d.]+\s*\)$/, `, ${clamped})`);
	return `color-mix(in oklab, ${color} ${Math.round(clamped * 100)}%, transparent)`;
}
function resolveVibeColor(token, isDark = isVibeDarkActive(), alpha, target) {
	if (!token) return isDark ? "#fafafa" : "#09090b";
	const trimmed = token.trim();
	const [rawName, slashAlpha] = !(/^(rgba|hsla|oklch)\(/i.test(trimmed) && trimmed.includes("/")) && trimmed.includes("/") ? trimmed.split("/") : [trimmed, void 0];
	const parsedSlash = slashAlpha !== void 0 ? Number.parseFloat(slashAlpha) : void 0;
	const resolvedAlpha = alpha ?? (parsedSlash !== void 0 && !Number.isNaN(parsedSlash) ? parsedSlash > 1 ? parsedSlash / 100 : parsedSlash : void 0);
	if (rawName.startsWith("var(")) {
		const varVal = getCssVar(rawName.replace(/^var\(\s*/, "").replace(/\s*\)$/, ""), target);
		if (varVal) return resolvedAlpha !== void 0 ? applyAlphaToCssColor(varVal, resolvedAlpha) : varVal;
	}
	if (rawName.startsWith("#") || rawName.startsWith("rgb") || rawName.startsWith("hsl") || rawName.startsWith("oklch")) return resolvedAlpha !== void 0 ? applyAlphaToCssColor(rawName, resolvedAlpha) : rawName;
	const lightDefaults = {
		background: "#ffffff",
		foreground: "#09090b",
		card: "#ffffff",
		"muted-foreground": "#71717a",
		muted: "#71717a",
		border: "#e4e4e7",
		primary: "#18181b",
		secondary: "#f4f4f5",
		destructive: "#ef4444",
		danger: "#ef4444",
		success: "#10b981",
		warning: "#f59e0b",
		info: "#0ea5e9",
		"chart-1": "#0ea5e9",
		"chart-2": "#10b981",
		"chart-3": "#f59e0b",
		"chart-4": "#8b5cf6",
		"chart-5": "#ef4444"
	};
	const darkDefaults = {
		background: "#09090b",
		foreground: "#fafafa",
		card: "#121215",
		"muted-foreground": "#a1a1aa",
		muted: "#a1a1aa",
		border: "#27272a",
		primary: "#fafafa",
		secondary: "#27272a",
		destructive: "#f87171",
		danger: "#f87171",
		success: "#34d399",
		warning: "#fbbf24",
		info: "#38bdf8",
		"chart-1": "#38bdf8",
		"chart-2": "#34d399",
		"chart-3": "#fbbf24",
		"chart-4": "#a78bfa",
		"chart-5": "#f87171"
	};
	const lowerName = rawName.toLowerCase();
	const color = getCssVar(`--${lowerName}`, target) || (isDark ? darkDefaults[lowerName] : lightDefaults[lowerName]) || rawName;
	if (resolvedAlpha !== void 0) return applyAlphaToCssColor(color, resolvedAlpha);
	return color;
}
function getDefaultChartPalette(isDark = isVibeDarkActive(), target) {
	return [
		"chart-1",
		"chart-2",
		"chart-3",
		"chart-4",
		"chart-5"
	].map((t) => resolveVibeColor(t, isDark, void 0, target));
}
function applyVibeChartTheme(userConfig, target) {
	const config = cloneChartConfig(userConfig);
	const isDark = isVibeDarkActive(target);
	const palette = getDefaultChartPalette(isDark, target);
	const fontFamily = getCssVar("--font-sans", target) || "'Figtree', ui-sans-serif, system-ui, sans-serif";
	const textMuted = resolveVibeColor("muted-foreground", isDark, void 0, target);
	const textForeground = resolveVibeColor("foreground", isDark, void 0, target);
	const borderColor = resolveVibeColor("border", isDark, void 0, target);
	const cardBg = resolveVibeColor("card", isDark, void 0, target);
	config.type === "radar" || config.type === "polarArea" || config.type === "doughnut" || config.type;
	const datasets = (config.data?.datasets ?? []).map((ds, index) => {
		const next = { ...ds };
		const dsType = typeof next.type === "string" ? next.type : config.type;
		const fallback = palette[index % palette.length];
		if (typeof next.borderColor === "string") next.borderColor = resolveVibeColor(next.borderColor, isDark, void 0, target);
		else if (Array.isArray(next.borderColor)) next.borderColor = next.borderColor.map((c) => typeof c === "string" ? resolveVibeColor(c, isDark, void 0, target) : c);
		else if (next.borderColor === void 0) {
			if ([
				"pie",
				"doughnut",
				"polarArea"
			].includes(dsType)) {
				next.borderColor = cardBg;
				if (next.borderWidth === void 0) next.borderWidth = 2;
			} else if ([
				"line",
				"bar",
				"radar",
				"scatter",
				"bubble"
			].includes(dsType)) next.borderColor = fallback;
		}
		const baseColorForBg = typeof next.borderColor === "string" ? next.borderColor : fallback;
		if (typeof next.backgroundColor === "string") next.backgroundColor = resolveVibeColor(next.backgroundColor, isDark, void 0, target);
		else if (Array.isArray(next.backgroundColor)) next.backgroundColor = next.backgroundColor.map((entry) => typeof entry === "string" ? resolveVibeColor(entry, isDark, void 0, target) : entry);
		else if (next.backgroundColor === void 0) if (dsType === "bar") next.backgroundColor = applyAlphaToCssColor(baseColorForBg, .85);
		else if (dsType === "line" && Boolean(next.fill)) next.backgroundColor = applyAlphaToCssColor(baseColorForBg, .15);
		else if (dsType === "radar") next.backgroundColor = applyAlphaToCssColor(baseColorForBg, .2);
		else if (dsType === "scatter" || dsType === "bubble") next.backgroundColor = applyAlphaToCssColor(baseColorForBg, .55);
		else if (dsType === "polarArea") {
			next.backgroundColor = palette.map((c) => applyAlphaToCssColor(c, .72));
			if (next.borderColor === void 0) next.borderColor = cardBg;
			if (next.borderWidth === void 0) next.borderWidth = 2;
		} else if (dsType === "doughnut" || dsType === "pie") {
			next.backgroundColor = palette;
			if (next.borderColor === void 0) next.borderColor = cardBg;
			if (next.borderWidth === void 0) next.borderWidth = 2;
		} else next.backgroundColor = fallback;
		if (dsType === "line" || dsType === "radar") {
			if (next.tension === void 0) next.tension = dsType === "line" ? .35 : 0;
			if (next.borderWidth === void 0) next.borderWidth = 2.5;
			if (next.pointRadius === void 0) next.pointRadius = 3;
			if (next.pointHoverRadius === void 0) next.pointHoverRadius = 5;
			if (typeof next.pointBackgroundColor === "string") next.pointBackgroundColor = resolveVibeColor(next.pointBackgroundColor, isDark, void 0, target);
			else if (Array.isArray(next.pointBackgroundColor)) next.pointBackgroundColor = next.pointBackgroundColor.map((c) => typeof c === "string" ? resolveVibeColor(c, isDark, void 0, target) : c);
			else if (next.pointBackgroundColor === void 0) next.pointBackgroundColor = next.borderColor;
		}
		if (next.fill && typeof next.fill === "object") {
			const fillObj = { ...next.fill };
			if (typeof fillObj.above === "string") fillObj.above = resolveVibeColor(fillObj.above, isDark, void 0, target);
			if (typeof fillObj.below === "string") fillObj.below = resolveVibeColor(fillObj.below, isDark, void 0, target);
			next.fill = fillObj;
		}
		if (dsType === "bar" && next.borderRadius === void 0) next.borderRadius = 6;
		return next;
	});
	const userOptions = config.options ?? {};
	const userPlugins = userOptions.plugins ?? {};
	const userLegend = userPlugins.legend ?? {};
	const userTooltip = userPlugins.tooltip ?? {};
	const userTitle = userPlugins.title ?? {};
	const userSubtitle = userPlugins.subtitle ?? {};
	const userScales = userOptions.scales ?? {};
	const buildCartesianScale = (cur = {}, tickPadding = 6) => {
		const curGrid = cur.grid ?? {};
		const curTicks = cur.ticks ?? {};
		const curBorder = cur.border ?? {};
		const curTitle = cur.title;
		return {
			...cur,
			grid: {
				color: borderColor,
				tickColor: "transparent",
				drawBorder: false,
				lineWidth: 1,
				...curGrid
			},
			ticks: {
				color: textMuted,
				font: {
					family: fontFamily,
					size: 11
				},
				padding: tickPadding,
				...curTicks
			},
			border: {
				display: false,
				...curBorder
			},
			...curTitle ? { title: {
				color: textMuted,
				font: {
					family: fontFamily,
					size: 11,
					weight: "500"
				},
				...curTitle
			} } : {}
		};
	};
	const themedScales = { ...userScales };
	if (config.type === "radar" || config.type === "polarArea") {
		const rScale = themedScales.r ?? {};
		themedScales.r = {
			...rScale,
			grid: {
				color: borderColor,
				...rScale.grid ?? {}
			},
			angleLines: {
				color: borderColor,
				...rScale.angleLines ?? {}
			},
			pointLabels: {
				color: textMuted,
				font: {
					family: fontFamily,
					size: 11
				},
				...rScale.pointLabels ?? {}
			},
			ticks: {
				color: textMuted,
				backdropColor: "transparent",
				font: {
					family: fontFamily,
					size: 10
				},
				...rScale.ticks ?? {}
			}
		};
	} else if (config.type !== "doughnut" && config.type !== "pie") {
		themedScales.x = buildCartesianScale(themedScales.x, 6);
		themedScales.y = buildCartesianScale(themedScales.y, 8);
		for (const [axisId, axisCfg] of Object.entries(userScales)) if (axisId !== "x" && axisId !== "y" && axisCfg && typeof axisCfg === "object") themedScales[axisId] = buildCartesianScale(axisCfg, 8);
	}
	const tooltipBg = typeof userTooltip.backgroundColor === "string" ? resolveVibeColor(userTooltip.backgroundColor, isDark, void 0, target) : cardBg;
	const tooltipBorder = typeof userTooltip.borderColor === "string" ? resolveVibeColor(userTooltip.borderColor, isDark, void 0, target) : borderColor;
	const tooltipTitle = typeof userTooltip.titleColor === "string" ? resolveVibeColor(userTooltip.titleColor, isDark, void 0, target) : textForeground;
	const tooltipBody = typeof userTooltip.bodyColor === "string" ? resolveVibeColor(userTooltip.bodyColor, isDark, void 0, target) : textMuted;
	const mergedTooltip = {
		enabled: true,
		padding: {
			top: 8,
			bottom: 8,
			left: 12,
			right: 12
		},
		cornerRadius: 8,
		displayColors: true,
		boxWidth: 8,
		boxHeight: 8,
		usePointStyle: true,
		titleFont: {
			family: fontFamily,
			size: 12,
			weight: "600"
		},
		bodyFont: {
			family: fontFamily,
			size: 12,
			weight: "400"
		},
		...userTooltip,
		backgroundColor: tooltipBg,
		titleColor: tooltipTitle,
		bodyColor: tooltipBody,
		borderColor: tooltipBorder,
		borderWidth: userTooltip.borderWidth ?? 1
	};
	const tooltipPrefix = userTooltip.prefix ?? userTooltip.valuePrefix;
	const tooltipSuffix = userTooltip.suffix ?? userTooltip.valueSuffix;
	const existingTooltipCallbacks = mergedTooltip.callbacks ?? {};
	if ((tooltipPrefix || tooltipSuffix) && !existingTooltipCallbacks.label) {
		const prefix = tooltipPrefix ?? "";
		const suffix = tooltipSuffix ?? "";
		const isHorizontal = userOptions.indexAxis === "y";
		mergedTooltip.callbacks = {
			...existingTooltipCallbacks,
			label(context) {
				let label = context.dataset?.label || "";
				if (label) label += ": ";
				let val;
				if (context.parsed !== null && typeof context.parsed === "object") val = context.parsed.r !== void 0 ? context.parsed.r : isHorizontal ? context.parsed.x ?? context.parsed.y : context.parsed.y ?? context.parsed.x;
				else val = context.parsed ?? context.raw;
				if (typeof val === "number") val = val.toLocaleString("id-ID");
				return `${label}${prefix}${val ?? ""}${suffix}`;
			}
		};
	}
	const userZoomPlugin = userPlugins.zoom;
	let resolvedZoomPlugin = userZoomPlugin;
	if (userZoomPlugin) {
		const zoomSub = userZoomPlugin.zoom;
		if (zoomSub?.drag) {
			const dragObj = typeof zoomSub.drag === "object" ? zoomSub.drag : {};
			const dragBorder = typeof dragObj.borderColor === "string" ? resolveVibeColor(dragObj.borderColor, isDark, void 0, target) : resolveVibeColor("primary", isDark, void 0, target);
			const dragBg = typeof dragObj.backgroundColor === "string" ? resolveVibeColor(dragObj.backgroundColor, isDark, void 0, target) : resolveVibeColor("primary/20", isDark, void 0, target);
			resolvedZoomPlugin = {
				...userZoomPlugin,
				zoom: {
					...zoomSub,
					drag: {
						enabled: true,
						borderWidth: 1,
						...dragObj,
						borderColor: dragBorder,
						backgroundColor: dragBg
					}
				}
			};
		}
	}
	const hasTitle = Boolean(userTitle && (userTitle.display !== void 0 ? userTitle.display : userTitle.text));
	const hasSubtitle = Boolean(userSubtitle && (userSubtitle.display !== void 0 ? userSubtitle.display : userSubtitle.text));
	return {
		...config,
		data: {
			...config.data,
			datasets
		},
		options: {
			responsive: true,
			maintainAspectRatio: false,
			...userOptions,
			plugins: {
				...userPlugins,
				...resolvedZoomPlugin ? { zoom: resolvedZoomPlugin } : {},
				legend: {
					display: userLegend.display !== false,
					position: userLegend.position ?? "top",
					align: userLegend.align ?? "end",
					...userLegend,
					labels: {
						color: textMuted,
						font: {
							family: fontFamily,
							size: 11,
							weight: "500"
						},
						boxWidth: 10,
						boxHeight: 10,
						usePointStyle: true,
						pointStyle: "circle",
						padding: 16,
						...userLegend.labels ?? {}
					}
				},
				tooltip: mergedTooltip,
				title: hasTitle ? {
					...userTitle,
					color: typeof userTitle.color === "string" ? resolveVibeColor(userTitle.color, isDark, void 0, target) : textForeground,
					font: {
						family: fontFamily,
						size: 14,
						weight: "600",
						...userTitle.font ?? {}
					}
				} : userTitle,
				subtitle: hasSubtitle ? {
					...userSubtitle,
					color: typeof userSubtitle.color === "string" ? resolveVibeColor(userSubtitle.color, isDark, void 0, target) : textMuted,
					font: {
						family: fontFamily,
						size: 12,
						weight: "400",
						...userSubtitle.font ?? {}
					}
				} : userSubtitle
			},
			scales: themedScales
		}
	};
}
//#endregion
export { applyVibeChartTheme, cloneChartConfig, getDefaultChartPalette, isVibeDarkActive, resolveVibeColor };
