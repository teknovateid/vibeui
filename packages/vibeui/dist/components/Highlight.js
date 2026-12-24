'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Highlight.tsx
var registeredHljs = null;
function registerVibeHighlightEngine(engine) {
	registeredHljs = engine;
}
function HighlightLangIcon({ language, customIcon }) {
	if (customIcon && typeof customIcon !== "string") return /* @__PURE__ */ jsx("span", {
		"aria-hidden": "true",
		className: "size-3.5 shrink-0 inline-flex items-center justify-center",
		children: customIcon
	});
	const lower = (language ?? "").toLowerCase();
	if (customIcon === "terminal" || !customIcon && [
		"bash",
		"sh",
		"shell",
		"zsh",
		"terminal",
		"cmd",
		"powershell"
	].includes(lower)) return /* @__PURE__ */ jsxs("svg", {
		className: "size-3.5 shrink-0 opacity-75",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.75",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("polyline", { points: "4 17 10 11 4 5" }), /* @__PURE__ */ jsx("line", {
			x1: "12",
			x2: "20",
			y1: "19",
			y2: "19"
		})]
	});
	if (customIcon === "file") return /* @__PURE__ */ jsxs("svg", {
		className: "size-3.5 shrink-0 opacity-75",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.5",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("path", { d: "M4 4a2 2 0 0 1 2-2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4z" }), /* @__PURE__ */ jsx("path", { d: "M14 2v6h6" })]
	});
	return /* @__PURE__ */ jsxs("svg", {
		className: "size-3.5 shrink-0 opacity-75",
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: "1.75",
		strokeLinecap: "round",
		strokeLinejoin: "round",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("polyline", { points: "16 18 22 12 16 6" }), /* @__PURE__ */ jsx("polyline", { points: "8 6 2 12 8 18" })]
	});
}
var Highlight = React$1.forwardRef(({ code, language, lang, title, filename, icon, header, theme = "vibe", lineNumbers, lines: linesAlias, copyable = true, copyMode = "label", wrap = false, maxHeight, badge = true, highlighter, className, ...props }, ref) => {
	const codeRef = React$1.useRef(null);
	const [copied, setCopied] = React$1.useState(false);
	const [copyStatus, setCopyStatus] = React$1.useState("");
	const copyTimerRef = React$1.useRef(null);
	React$1.useEffect(() => {
		return () => {
			if (copyTimerRef.current !== null && typeof window !== "undefined") window.clearTimeout(copyTimerRef.current);
		};
	}, []);
	const normalized = React$1.useMemo(() => code.replace(/\r\n?/g, "\n").trimEnd(), [code]);
	const lines = React$1.useMemo(() => normalized.split("\n"), [normalized]);
	const showLineNumbers = linesAlias ?? lineNumbers ?? false;
	const resolvedLang = React$1.useMemo(() => {
		const raw = (language ?? lang ?? "").toLowerCase();
		if (raw) return raw;
		if (/^(php\s+artisan|composer|npm|npx|pnpm|yarn|bun|git|docker|curl|wget|cargo|vp)\b/i.test(normalized.trim())) return "bash";
		return "tsx";
	}, [
		lang,
		language,
		normalized
	]);
	const isTerminalLang = [
		"bash",
		"sh",
		"shell",
		"zsh",
		"terminal",
		"cmd",
		"powershell"
	].includes(resolvedLang);
	const resolvedTitle = title ?? filename ?? (isTerminalLang ? "Terminal" : null);
	const badgeText = typeof badge === "string" ? badge : badge ? resolvedLang.toUpperCase() : "";
	const showHeader = header !== void 0 ? header : Boolean(resolvedTitle || badgeText || copyable);
	const explicitLangLabel = language ?? lang ? resolvedLang.toUpperCase() : "";
	const copyTargetLabel = typeof resolvedTitle === "string" && resolvedTitle.trim() ? resolvedTitle.trim() : explicitLangLabel;
	const copyAriaLabel = copyTargetLabel ? `Copy ${copyTargetLabel}` : "Copy code";
	React$1.useEffect(() => {
		const el = codeRef.current;
		if (!el) return;
		if (highlighter) {
			el.innerHTML = highlighter(normalized, resolvedLang);
			return;
		}
		const winHljs = window.hljs;
		const engine = registeredHljs ?? winHljs;
		if (engine?.highlight && resolvedLang) try {
			if (!engine.getLanguage || engine.getLanguage(resolvedLang)) {
				el.innerHTML = engine.highlight(normalized, { language: resolvedLang }).value;
				return;
			}
		} catch {}
		if (engine?.highlightAuto) try {
			el.innerHTML = engine.highlightAuto(normalized).value;
			return;
		} catch {}
		el.textContent = normalized;
	}, [
		highlighter,
		normalized,
		resolvedLang
	]);
	const handleCopy = () => {
		if (!normalized || typeof navigator === "undefined" || !navigator.clipboard) return;
		navigator.clipboard.writeText(normalized).then(() => {
			setCopied(true);
			setCopyStatus("Copied!");
			if (copyTimerRef.current !== null) window.clearTimeout(copyTimerRef.current);
			copyTimerRef.current = window.setTimeout(() => {
				setCopied(false);
				setCopyStatus("");
			}, 1800);
		}).catch(() => {});
	};
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-highlight group/highlight relative isolate flex flex-col bg-card text-card-foreground border border-border overflow-hidden shadow-xs", `highlight-theme-${theme}`, className),
		...props,
		children: [showHeader ? /* @__PURE__ */ jsxs("div", {
			className: "vibe-highlight-header highlight-header flex items-center justify-between px-4 py-2.5 bg-muted/60 border-b border-border text-xs text-muted-foreground",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2 min-w-0",
				children: [resolvedTitle ? /* @__PURE__ */ jsxs("div", {
					className: "vibe-highlight-title flex items-center gap-1.5 font-mono text-xs font-semibold truncate",
					children: [/* @__PURE__ */ jsx(HighlightLangIcon, {
						language: resolvedLang,
						customIcon: icon
					}), /* @__PURE__ */ jsx("span", {
						className: "truncate",
						children: resolvedTitle
					})]
				}) : null, badgeText ? /* @__PURE__ */ jsx("span", {
					className: "vibe-highlight-badge highlight-badge inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase tracking-wider border border-border",
					children: badgeText
				}) : null]
			}), copyable ? /* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2 shrink-0 ml-2",
				children: [/* @__PURE__ */ jsx("span", {
					role: "status",
					"aria-live": "polite",
					className: "sr-only",
					children: copyStatus
				}), /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: handleCopy,
					"aria-label": copyAriaLabel,
					title: copied ? "Copied!" : "Copy code",
					className: cn("vibe-button vibe-highlight-btn inline-flex items-center justify-center gap-1.5 rounded-md bg-secondary text-secondary-foreground hover:bg-secondary/80 cursor-pointer transition-colors shrink-0 shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background", copyMode === "icon" ? "size-6 p-0" : "h-7 px-2.5 text-xs font-medium"),
					children: copyMode === "icon" ? copied ? /* @__PURE__ */ jsx("svg", {
						className: "vibe-highlight-copied size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "M4 12l5 5L20 7" })
					}) : /* @__PURE__ */ jsxs("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: "1.5",
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: [/* @__PURE__ */ jsx("path", { d: "M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" }), /* @__PURE__ */ jsx("path", { d: "M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" })]
					}) : /* @__PURE__ */ jsx("span", {
						className: cn(copied && "font-semibold"),
						children: copied ? "Copied!" : "Copy"
					})
				})]
			}) : null]
		}) : copyable ? /* @__PURE__ */ jsxs("div", {
			className: "absolute top-2.5 right-2.5 z-10",
			children: [/* @__PURE__ */ jsx("span", {
				role: "status",
				"aria-live": "polite",
				className: "sr-only",
				children: copyStatus
			}), /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: handleCopy,
				"aria-label": copyAriaLabel,
				title: copied ? "Copied!" : "Copy code",
				className: "vibe-button vibe-highlight-btn vibe-highlight-btn--floating inline-flex items-center justify-center size-8 rounded-lg bg-secondary text-secondary-foreground hover:bg-secondary/80 backdrop-blur-xs border border-border shadow-xs cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background",
				children: copied ? /* @__PURE__ */ jsx("svg", {
					className: "vibe-highlight-copied size-4",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.5",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "M4 12l5 5L20 7" })
				}) : /* @__PURE__ */ jsxs("svg", {
					className: "size-4",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "1.5",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("path", { d: "M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" }), /* @__PURE__ */ jsx("path", { d: "M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" })]
				})
			})]
		}) : null, /* @__PURE__ */ jsxs("div", {
			className: cn("relative flex min-w-0 overflow-x-auto scrollbar", maxHeight && "overflow-y-auto"),
			style: maxHeight ? { maxHeight: typeof maxHeight === "number" ? `${maxHeight}px` : maxHeight } : void 0,
			children: [showLineNumbers ? /* @__PURE__ */ jsx("div", {
				"aria-hidden": "true",
				className: "vibe-highlight-gutter highlight-gutter select-none text-right py-4 pr-3 pl-3.5 font-mono text-xs sm:text-sm text-muted-foreground/70 border-r border-border shrink-0 leading-relaxed tabular-nums",
				children: lines.map((_, idx) => /* @__PURE__ */ jsx("div", { children: idx + 1 }, idx))
			}) : null, /* @__PURE__ */ jsx("pre", {
				className: cn("flex-1 py-4 pl-4 m-0 font-mono text-xs sm:text-sm leading-relaxed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset", !showHeader && copyable ? "pr-12" : "pr-4", wrap ? "whitespace-pre-wrap break-words" : "whitespace-pre"),
				children: /* @__PURE__ */ jsx("code", {
					ref: codeRef,
					className: cn("vibe-highlight-code hljs", resolvedLang && `language-${resolvedLang}`),
					children: normalized
				})
			})]
		})]
	});
});
Highlight.displayName = "Highlight";
//#endregion
export { Highlight, registerVibeHighlightEngine };
