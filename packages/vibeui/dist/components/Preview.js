'use client';
import { cn } from "../lib/cn.js";
import { Button, ButtonGroup } from "./Button.js";
import { Highlight } from "./Highlight.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Preview.tsx
function PreviewContent({ className, children, ref, ...rest }) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-preview-content", className),
		...rest,
		children
	});
}
PreviewContent.displayName = "PreviewContent";
function PreviewCode({ code, language = "tsx", lang, theme, lineNumbers = false, lines = false, copyable = true, className, ref, ...rest }) {
	return /* @__PURE__ */ jsx("div", {
		ref,
		"data-vibe-preview-code": "",
		className: cn("vibe-preview-code w-full", className),
		...rest,
		children: /* @__PURE__ */ jsx(Highlight, {
			code,
			language: lang ?? language,
			theme,
			lineNumbers: lineNumbers || lines,
			copyable,
			header: false,
			className: "rounded-none! border-none! shadow-none!"
		})
	});
}
PreviewCode.displayName = "PreviewCode";
function getPreviewStorageKey() {
	return `${typeof window !== "undefined" && window.VIBE_PREFIX ? window.VIBE_PREFIX : "vibe"}-preview`;
}
function readPersistedPreviewState(id) {
	if (typeof window === "undefined") return null;
	try {
		const raw = window.localStorage.getItem(getPreviewStorageKey());
		if (!raw) return null;
		const parsed = JSON.parse(raw);
		if (Array.isArray(parsed)) return parsed.find((item) => item && item.id === id) ?? null;
		if (parsed && typeof parsed === "object") return parsed[id] ?? null;
	} catch {}
	return null;
}
function writePersistedPreviewState(id, state) {
	if (typeof window === "undefined") return;
	try {
		const key = getPreviewStorageKey();
		const raw = window.localStorage.getItem(key);
		const parsed = raw ? JSON.parse(raw) : {};
		const nextMap = parsed && typeof parsed === "object" && !Array.isArray(parsed) ? { ...parsed } : {};
		nextMap[id] = {
			id,
			...state
		};
		window.localStorage.setItem(key, JSON.stringify(nextMap));
	} catch {}
}
function isPreviewCodeElement(node) {
	return React$1.isValidElement(node) && node.type === PreviewCode;
}
function Preview({ id: providedId, persist = false, title, tab, defaultTab = "preview", onTabChange, canvasTheme, defaultCanvasTheme = "auto", onCanvasThemeChange, viewport, defaultViewport = "100%", onViewportChange, center = true, viewports = true, themeSwitch = true, pattern = "dots", minHeight, code, language = "tsx", lang, highlightTheme, className, children, ref, ...rest }) {
	const reactId = React$1.useId();
	const slugTitle = typeof title === "string" && title ? title.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "") : "";
	const previewId = providedId ?? (slugTitle ? `preview-${slugTitle}-${reactId}` : `preview-${reactId}`);
	const resolvedLang = lang ?? language;
	const initialStored = React$1.useMemo(() => persist ? readPersistedPreviewState(previewId) : null, [persist, previewId]);
	const [internalTab, setInternalTab] = React$1.useState(() => initialStored?.tab ?? defaultTab);
	const [internalCanvasTheme, setInternalCanvasTheme] = React$1.useState(() => initialStored?.canvasTheme ?? defaultCanvasTheme);
	const [internalViewport, setInternalViewport] = React$1.useState(() => initialStored?.viewport ?? defaultViewport);
	const activeTab = tab ?? internalTab;
	const activeCanvasTheme = canvasTheme ?? internalCanvasTheme;
	const activeViewport = viewport ?? internalViewport;
	const toolbarRef = React$1.useRef(null);
	const updateState = React$1.useCallback((next) => {
		const finalTab = next.tab ?? activeTab;
		const finalTheme = next.canvasTheme ?? activeCanvasTheme;
		const finalVp = next.viewport ?? activeViewport;
		if (next.tab !== void 0) {
			if (tab === void 0) setInternalTab(next.tab);
			onTabChange?.(next.tab);
		}
		if (next.canvasTheme !== void 0) {
			if (canvasTheme === void 0) setInternalCanvasTheme(next.canvasTheme);
			onCanvasThemeChange?.(next.canvasTheme);
		}
		if (next.viewport !== void 0) {
			if (viewport === void 0) setInternalViewport(next.viewport);
			onViewportChange?.(next.viewport);
		}
		if (persist) writePersistedPreviewState(previewId, {
			tab: finalTab,
			canvasTheme: finalTheme,
			viewport: finalVp
		});
	}, [
		activeTab,
		activeCanvasTheme,
		activeViewport,
		tab,
		canvasTheme,
		viewport,
		onTabChange,
		onCanvasThemeChange,
		onViewportChange,
		persist,
		previewId
	]);
	const handleToolbarKeyDown = (e) => {
		if (e.key !== "ArrowRight" && e.key !== "ArrowLeft" && e.key !== "Home" && e.key !== "End") return;
		const container = toolbarRef.current;
		if (!container) return;
		const buttons = Array.from(container.querySelectorAll("button[data-preview-tool=\"true\"]")).filter((btn) => btn.offsetParent !== null || btn.closest("[hidden]") === null);
		if (buttons.length === 0) return;
		const currentIndex = buttons.indexOf(document.activeElement);
		if (currentIndex === -1) return;
		e.preventDefault();
		let nextIndex = currentIndex;
		if (e.key === "ArrowRight") nextIndex = (currentIndex + 1) % buttons.length;
		else if (e.key === "ArrowLeft") nextIndex = (currentIndex - 1 + buttons.length) % buttons.length;
		else if (e.key === "Home") nextIndex = 0;
		else if (e.key === "End") nextIndex = buttons.length - 1;
		buttons[nextIndex]?.focus();
	};
	const previewChildren = [];
	const childCodeNodes = [];
	React$1.Children.forEach(children, (child) => {
		if (isPreviewCodeElement(child)) childCodeNodes.push(child);
		else previewChildren.push(child);
	});
	const minHeightCss = minHeight ? typeof minHeight === "number" ? `${minHeight}px` : minHeight : "180px";
	return /* @__PURE__ */ jsxs("div", {
		ref,
		id: previewId,
		className: cn("vibe-preview vibe-toc-ignore group/preview relative flex flex-col rounded-xl border border-border bg-card text-card-foreground shadow-xs focus-within:z-30", className),
		...rest,
		children: [
			/* @__PURE__ */ jsxs("div", {
				ref: toolbarRef,
				role: "toolbar",
				"aria-label": typeof title === "string" && title ? `${title} controls` : "Preview controls",
				focusgroup: "toolbar wrap",
				onKeyDown: handleToolbarKeyDown,
				className: "relative flex items-center justify-between min-h-10.5 px-3.5 py-1.5 rounded-t-[inherit] bg-muted/40 dark:bg-muted/20 border-b border-border text-xs",
				children: [
					/* @__PURE__ */ jsx("div", {
						className: "relative flex items-center gap-2 shrink-0",
						children: /* @__PURE__ */ jsxs(ButtonGroup, {
							variant: "surface",
							size: "md",
							segmented: true,
							"aria-label": "View mode",
							children: [/* @__PURE__ */ jsxs(Button, {
								size: "xs",
								variant: "plain",
								type: "button",
								"data-preview-tool": "true",
								"data-vibe-preview-tab": "preview",
								"aria-label": "Show preview",
								"aria-pressed": activeTab === "preview",
								onClick: () => updateState({ tab: "preview" }),
								className: cn("vibe-preview-btn-tab px-3 min-h-7 gap-1.5", activeTab === "preview" && "is-active bg-background text-foreground shadow-2xs"),
								children: [/* @__PURE__ */ jsxs("svg", {
									className: "size-4 shrink-0",
									"aria-hidden": "true",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.5",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									children: [/* @__PURE__ */ jsx("path", { d: "M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" }), /* @__PURE__ */ jsx("circle", {
										cx: "12",
										cy: "12",
										r: "3"
									})]
								}), /* @__PURE__ */ jsx("span", { children: "Preview" })]
							}), /* @__PURE__ */ jsxs(Button, {
								size: "xs",
								variant: "plain",
								type: "button",
								"data-preview-tool": "true",
								"data-vibe-preview-tab": "code",
								"aria-label": "Show code",
								"aria-pressed": activeTab === "code",
								onClick: () => updateState({ tab: "code" }),
								className: cn("vibe-preview-btn-tab px-3 min-h-7 gap-1.5", activeTab === "code" && "is-active bg-background text-foreground shadow-2xs"),
								children: [/* @__PURE__ */ jsx("svg", {
									className: "size-4 shrink-0",
									"aria-hidden": "true",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.5",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									children: /* @__PURE__ */ jsx("path", { d: "M17 17l5-5-5-5M7 7l-5 5 5 5" })
								}), /* @__PURE__ */ jsx("span", { children: "Code" })]
							})]
						})
					}),
					title ? /* @__PURE__ */ jsx("div", {
						className: "pointer-events-none absolute inset-x-0 inset-y-0 hidden md:flex items-center justify-center px-32 text-center",
						children: /* @__PURE__ */ jsx("span", {
							className: "truncate font-semibold text-xs text-foreground",
							children: title
						})
					}) : null,
					/* @__PURE__ */ jsxs("div", {
						className: "relative flex items-center justify-end gap-1.5 shrink-0",
						children: [viewports && activeTab === "preview" ? /* @__PURE__ */ jsxs(ButtonGroup, {
							id: `${previewId}-viewport-group`,
							variant: "surface",
							size: "md",
							segmented: true,
							"aria-label": "Viewport size",
							className: "hidden sm:inline-flex",
							children: [
								/* @__PURE__ */ jsx(Button, {
									size: "icon-xs",
									variant: "plain",
									type: "button",
									"data-preview-tool": "true",
									"data-vibe-preview-viewport": "100%",
									title: "Desktop view",
									"aria-label": "Desktop view",
									"aria-pressed": activeViewport === "100%",
									onClick: () => updateState({ viewport: "100%" }),
									className: cn("vibe-preview-btn-viewport min-w-7 min-h-7", activeViewport === "100%" && "is-active bg-background text-foreground shadow-2xs"),
									children: /* @__PURE__ */ jsxs("svg", {
										className: "size-4",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: [/* @__PURE__ */ jsx("rect", {
											width: "20",
											height: "14",
											x: "2",
											y: "3",
											rx: "3"
										}), /* @__PURE__ */ jsx("path", { d: "M12 17v4M8 21h8" })]
									})
								}),
								/* @__PURE__ */ jsx(Button, {
									size: "icon-xs",
									variant: "plain",
									type: "button",
									"data-preview-tool": "true",
									"data-vibe-preview-viewport": "768px",
									title: "Tablet view",
									"aria-label": "Tablet view",
									"aria-pressed": activeViewport === "768px",
									onClick: () => updateState({ viewport: "768px" }),
									className: cn("vibe-preview-btn-viewport min-w-7 min-h-7", activeViewport === "768px" && "is-active bg-background text-foreground shadow-2xs"),
									children: /* @__PURE__ */ jsxs("svg", {
										className: "size-4",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: [/* @__PURE__ */ jsx("rect", {
											width: "18",
											height: "14",
											x: "3",
											y: "5",
											rx: "3"
										}), /* @__PURE__ */ jsx("circle", {
											cx: "12",
											cy: "16",
											r: ".5",
											fill: "currentColor"
										})]
									})
								}),
								/* @__PURE__ */ jsx(Button, {
									size: "icon-xs",
									variant: "plain",
									type: "button",
									"data-preview-tool": "true",
									"data-vibe-preview-viewport": "375px",
									title: "Mobile view",
									"aria-label": "Mobile view",
									"aria-pressed": activeViewport === "375px",
									onClick: () => updateState({ viewport: "375px" }),
									className: cn("vibe-preview-btn-viewport min-w-7 min-h-7", activeViewport === "375px" && "is-active bg-background text-foreground shadow-2xs"),
									children: /* @__PURE__ */ jsxs("svg", {
										className: "size-4",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: [/* @__PURE__ */ jsx("rect", {
											width: "12",
											height: "18",
											x: "6",
											y: "3",
											rx: "3"
										}), /* @__PURE__ */ jsx("path", { d: "M11 18h2" })]
									})
								})
							]
						}) : null, themeSwitch && activeTab === "preview" ? /* @__PURE__ */ jsxs(ButtonGroup, {
							id: `${previewId}-theme-group`,
							variant: "surface",
							size: "md",
							segmented: true,
							"aria-label": "Canvas theme",
							children: [
								/* @__PURE__ */ jsx(Button, {
									size: "icon-xs",
									variant: "plain",
									type: "button",
									"data-preview-tool": "true",
									"data-vibe-preview-theme": "auto",
									title: "Auto theme",
									"aria-label": "Auto theme",
									"aria-pressed": activeCanvasTheme === "auto",
									onClick: () => updateState({ canvasTheme: "auto" }),
									className: cn("vibe-preview-btn-theme min-w-7 min-h-7", activeCanvasTheme === "auto" && "is-active bg-background text-foreground shadow-2xs"),
									children: /* @__PURE__ */ jsxs("svg", {
										className: "size-4",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: [/* @__PURE__ */ jsx("rect", {
											width: "20",
											height: "14",
											x: "2",
											y: "3",
											rx: "3"
										}), /* @__PURE__ */ jsx("path", { d: "M12 17v4M8 21h8" })]
									})
								}),
								/* @__PURE__ */ jsx(Button, {
									size: "icon-xs",
									variant: "plain",
									type: "button",
									"data-preview-tool": "true",
									"data-vibe-preview-theme": "light",
									title: "Light theme",
									"aria-label": "Light theme",
									"aria-pressed": activeCanvasTheme === "light",
									onClick: () => updateState({ canvasTheme: "light" }),
									className: cn("vibe-preview-btn-theme min-w-7 min-h-7", activeCanvasTheme === "light" && "is-active bg-background text-amber-500 shadow-2xs"),
									children: /* @__PURE__ */ jsxs("svg", {
										className: "size-4",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: [/* @__PURE__ */ jsx("circle", {
											cx: "12",
											cy: "12",
											r: "4"
										}), /* @__PURE__ */ jsx("path", { d: "M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" })]
									})
								}),
								/* @__PURE__ */ jsx(Button, {
									size: "icon-xs",
									variant: "plain",
									type: "button",
									"data-preview-tool": "true",
									"data-vibe-preview-theme": "dark",
									title: "Dark theme",
									"aria-label": "Dark theme",
									"aria-pressed": activeCanvasTheme === "dark",
									onClick: () => updateState({ canvasTheme: "dark" }),
									className: cn("vibe-preview-btn-theme min-w-7 min-h-7", activeCanvasTheme === "dark" && "is-active bg-background text-indigo-400 shadow-2xs"),
									children: /* @__PURE__ */ jsx("svg", {
										className: "size-4",
										"aria-hidden": "true",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: "1.5",
										strokeLinecap: "round",
										strokeLinejoin: "round",
										children: /* @__PURE__ */ jsx("path", { d: "M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" })
									})
								})
							]
						}) : null]
					})
				]
			}),
			/* @__PURE__ */ jsxs("div", {
				id: `${previewId}-canvas`,
				hidden: activeTab !== "preview",
				className: cn("canvas-theme relative w-full rounded-b-[inherit] transition-colors duration-300", `canvas-theme-${activeCanvasTheme}`, activeCanvasTheme === "dark" && "dark bg-zinc-950 text-zinc-50", activeCanvasTheme === "light" && "light bg-white text-zinc-950"),
				children: [pattern === "dots" ? /* @__PURE__ */ jsx("div", {
					"aria-hidden": "true",
					className: "pointer-events-none absolute inset-0 rounded-b-[inherit] opacity-25 dark:opacity-15 bg-[radial-gradient(#737373_1px,transparent_1px)] dark:bg-[radial-gradient(#d4d4d8_1px,transparent_1px)] bg-size-[16px_16px]"
				}) : pattern === "grid" ? /* @__PURE__ */ jsx("div", {
					"aria-hidden": "true",
					className: "pointer-events-none absolute inset-0 rounded-b-[inherit] opacity-25 dark:opacity-20 bg-[linear-gradient(to_right,#8080801a_1px,transparent_1px),linear-gradient(to_bottom,#8080801a_1px,transparent_1px)] dark:bg-[linear-gradient(to_right,#ffffff1a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff1a_1px,transparent_1px)] bg-size-[24px_24px]"
				}) : null, /* @__PURE__ */ jsx("div", {
					id: `${previewId}-wrapper`,
					className: cn("@container relative transition-all duration-300 mx-auto w-full p-6", center ? "flex items-center justify-center sm:p-10" : "sm:p-8"),
					style: {
						maxWidth: activeViewport,
						minHeight: minHeightCss
					},
					children: previewChildren
				})]
			}),
			/* @__PURE__ */ jsx("div", {
				id: `${previewId}-code`,
				hidden: activeTab !== "code",
				className: "rounded-b-[inherit] overflow-hidden",
				children: childCodeNodes.length > 0 ? childCodeNodes : typeof code === "string" && code.length > 0 ? /* @__PURE__ */ jsx(PreviewCode, {
					code,
					language: resolvedLang,
					theme: highlightTheme
				}) : code ? code : /* @__PURE__ */ jsx("div", {
					className: "p-6 text-center text-xs text-muted-foreground",
					children: "No source code provided."
				})
			})
		]
	});
}
Preview.displayName = "Preview";
//#endregion
export { Preview, PreviewCode, PreviewContent };
