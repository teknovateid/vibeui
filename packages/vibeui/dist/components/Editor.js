'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage } from "./Field.js";
import { useFieldError } from "./Form.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Editor.tsx
function humanizeKey(key) {
	return key.split(/[._-]/).filter(Boolean).map((part) => part.charAt(0).toUpperCase() + part.slice(1)).join(" ");
}
function normalizeEditorVariables(input) {
	if (!input) return {
		flat: [],
		groups: []
	};
	let raw = input;
	if (typeof raw === "string") try {
		raw = JSON.parse(raw);
	} catch {
		raw = [raw];
	}
	const flat = [];
	const groupMap = /* @__PURE__ */ new Map();
	const pushItem = (item) => {
		flat.push(item);
		const groupName = item.group ?? "Variables";
		const bucket = groupMap.get(groupName) ?? [];
		bucket.push(item);
		groupMap.set(groupName, bucket);
	};
	if (Array.isArray(raw)) {
		for (const entry of raw) if (typeof entry === "string") pushItem({
			key: entry,
			label: humanizeKey(entry),
			group: "Variables"
		});
		else if (entry && typeof entry === "object") {
			const record = entry;
			const key = String(record.key ?? record.name ?? "");
			if (key) pushItem({
				key,
				label: String(record.label ?? humanizeKey(key)),
				group: record.group ? String(record.group) : "Variables"
			});
		}
	} else if (raw && typeof raw === "object") {
		for (const [groupKey, groupValue] of Object.entries(raw)) if (typeof groupValue === "string") pushItem({
			key: groupKey,
			label: groupValue,
			group: "Variables"
		});
		else if (Array.isArray(groupValue)) {
			const groupName = humanizeKey(groupKey);
			for (const itemKey of groupValue) {
				const keyStr = String(itemKey);
				pushItem({
					key: keyStr,
					label: humanizeKey(keyStr),
					group: groupName
				});
			}
		} else if (groupValue && typeof groupValue === "object") {
			const obj = groupValue;
			if (obj.items && typeof obj.items === "object") {
				const groupName = String(obj.label ?? humanizeKey(groupKey));
				const items = obj.items;
				if (Array.isArray(items)) for (const entry of items) {
					const keyStr = String(entry);
					pushItem({
						key: keyStr,
						label: humanizeKey(keyStr),
						group: groupName
					});
				}
				else for (const [fk, fl] of Object.entries(items)) pushItem({
					key: fk.includes(".") ? fk : `${groupKey}.${fk}`,
					label: String(fl),
					group: groupName
				});
			} else {
				const groupName = humanizeKey(groupKey);
				for (const [fk, fl] of Object.entries(obj)) pushItem({
					key: fk.includes(".") ? fk : `${groupKey}.${fk}`,
					label: String(fl),
					group: groupName
				});
			}
		}
	}
	return {
		flat,
		groups: Array.from(groupMap.entries()).map(([group, items]) => ({
			group,
			items
		}))
	};
}
function escapeRegExp(str) {
	return str.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
}
function escapeHtmlAttr(str) {
	return str.replace(/&/g, "&amp;").replace(/"/g, "&quot;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
}
function parseEditorTemplate(template, style = "badge", prefix = "{{ ", suffix = " }}") {
	if (!template || style !== "badge") return template;
	const p = escapeRegExp(prefix.trim());
	const s = escapeRegExp(suffix.trim());
	if (!p || !s) return template;
	const re = new RegExp(`${p}\\s*([a-zA-Z0-9_.]+)\\s*${s}`, "g");
	return template.replace(re, (_match, key) => {
		const token = `${prefix}${key}${suffix}`;
		return `<span class="vibe-editor-variable inline-flex items-center px-1.5 py-0.5 mx-0.5 rounded bg-primary/10 text-primary text-xs font-medium select-none" contenteditable="false" data-vibe-var="${escapeHtmlAttr(key)}">${token}</span>`;
	});
}
function serializeEditorHtml(html, style = "badge", prefix = "{{ ", suffix = " }}") {
	if (!html || style !== "badge") return html;
	if (typeof DOMParser === "undefined") return html.replace(/<span[^>]*data-vibe-var="([^"]+)"[^>]*>.*?<\/span>/g, (_m, key) => `${prefix}${key}${suffix}`);
	const doc = new DOMParser().parseFromString(`<div>${html}</div>`, "text/html");
	const wrapper = doc.body.firstElementChild;
	if (!wrapper) return html;
	wrapper.querySelectorAll("[data-vibe-var]").forEach((el) => {
		const key = el.getAttribute("data-vibe-var");
		if (key) el.replaceWith(doc.createTextNode(`${prefix}${key}${suffix}`));
	});
	return wrapper.innerHTML;
}
var TOOL_DEFS = {
	undo: {
		id: "undo",
		label: "Undo",
		command: "undo"
	},
	redo: {
		id: "redo",
		label: "Redo",
		command: "redo"
	},
	bold: {
		id: "bold",
		label: "Bold",
		command: "bold",
		toggle: true
	},
	italic: {
		id: "italic",
		label: "Italic",
		command: "italic",
		toggle: true
	},
	underline: {
		id: "underline",
		label: "Underline",
		command: "underline",
		toggle: true
	},
	strike: {
		id: "strike",
		label: "Strikethrough",
		command: "strikeThrough",
		toggle: true
	},
	heading: {
		id: "heading",
		label: "Heading 2",
		command: "formatBlock",
		value: "H2",
		toggle: true
	},
	bulletList: {
		id: "bulletList",
		label: "Bullet list",
		command: "insertUnorderedList",
		toggle: true
	},
	orderedList: {
		id: "orderedList",
		label: "Numbered list",
		command: "insertOrderedList",
		toggle: true
	},
	blockquote: {
		id: "blockquote",
		label: "Blockquote",
		command: "formatBlock",
		value: "BLOCKQUOTE",
		toggle: true
	},
	code: {
		id: "code",
		label: "Inline code",
		toggle: true
	},
	link: {
		id: "link",
		label: "Insert link"
	},
	hr: {
		id: "hr",
		label: "Horizontal line",
		command: "insertHorizontalRule"
	},
	image: {
		id: "image",
		label: "Insert image"
	},
	clearFormat: {
		id: "clearFormat",
		label: "Clear formatting",
		command: "removeFormat"
	}
};
var PRESET_TOOLS = {
	minimal: [
		"bold",
		"italic",
		"underline",
		"link"
	],
	basic: [
		"bold",
		"italic",
		"underline",
		"strike",
		"bulletList",
		"orderedList",
		"link",
		"clearFormat"
	],
	standard: [
		"undo",
		"redo",
		"bold",
		"italic",
		"underline",
		"strike",
		"heading",
		"bulletList",
		"orderedList",
		"blockquote",
		"code",
		"link"
	],
	full: [
		"undo",
		"redo",
		"bold",
		"italic",
		"underline",
		"strike",
		"heading",
		"bulletList",
		"orderedList",
		"blockquote",
		"code",
		"link",
		"hr",
		"image",
		"clearFormat"
	]
};
function renderToolIcon(id) {
	switch (id) {
		case "undo": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("path", { d: "M9 14 4 9l5-5" }), /* @__PURE__ */ jsx("path", { d: "M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11" })]
		});
		case "redo": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("path", { d: "m15 14 5-5-5-5" }), /* @__PURE__ */ jsx("path", { d: "M20 9H9.5A5.5 5.5 0 0 0 4 14.5v0A5.5 5.5 0 0 0 9.5 20H13" })]
		});
		case "bold": return /* @__PURE__ */ jsx("span", {
			className: "font-bold text-xs leading-none",
			"aria-hidden": "true",
			children: "B"
		});
		case "italic": return /* @__PURE__ */ jsx("span", {
			className: "italic font-serif font-semibold text-xs leading-none",
			"aria-hidden": "true",
			children: "I"
		});
		case "underline": return /* @__PURE__ */ jsx("span", {
			className: "underline font-semibold text-xs leading-none",
			"aria-hidden": "true",
			children: "U"
		});
		case "strike": return /* @__PURE__ */ jsx("span", {
			className: "line-through font-semibold text-xs leading-none",
			"aria-hidden": "true",
			children: "S"
		});
		case "heading": return /* @__PURE__ */ jsx("span", {
			className: "font-semibold text-[11px] leading-none",
			"aria-hidden": "true",
			children: "H2"
		});
		case "bulletList": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("line", {
					x1: "8",
					x2: "21",
					y1: "6",
					y2: "6"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "8",
					x2: "21",
					y1: "12",
					y2: "12"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "8",
					x2: "21",
					y1: "18",
					y2: "18"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "3",
					x2: "3.01",
					y1: "6",
					y2: "6"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "3",
					x2: "3.01",
					y1: "12",
					y2: "12"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "3",
					x2: "3.01",
					y1: "18",
					y2: "18"
				})
			]
		});
		case "orderedList": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("line", {
					x1: "10",
					x2: "21",
					y1: "6",
					y2: "6"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "10",
					x2: "21",
					y1: "12",
					y2: "12"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "10",
					x2: "21",
					y1: "18",
					y2: "18"
				}),
				/* @__PURE__ */ jsx("path", { d: "M4 6h1v4" }),
				/* @__PURE__ */ jsx("path", { d: "M4 10h2" }),
				/* @__PURE__ */ jsx("path", { d: "M6 18H4c0-1 2-2 2-3s-1-1.5-2-1" })
			]
		});
		case "blockquote": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("path", { d: "M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z" }), /* @__PURE__ */ jsx("path", { d: "M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z" })]
		});
		case "code": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("polyline", { points: "16 18 22 12 16 6" }), /* @__PURE__ */ jsx("polyline", { points: "8 6 2 12 8 18" })]
		});
		case "link": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [/* @__PURE__ */ jsx("path", { d: "M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" }), /* @__PURE__ */ jsx("path", { d: "M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" })]
		});
		case "hr": return /* @__PURE__ */ jsx("span", {
			className: "font-semibold text-xs leading-none",
			"aria-hidden": "true",
			children: "―"
		});
		case "image": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("rect", {
					width: "18",
					height: "18",
					x: "3",
					y: "3",
					rx: "2",
					ry: "2"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "9",
					cy: "9",
					r: "2"
				}),
				/* @__PURE__ */ jsx("path", { d: "m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" })
			]
		});
		case "clearFormat": return /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: "1.75",
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("path", { d: "m7 21-4.3-4.3c-1-1-1-2.5 0-3.4l9.6-9.6c1-1 2.5-1 3.4 0l5.6 5.6c1 1 1 2.5 0 3.4L13 21" }),
				/* @__PURE__ */ jsx("path", { d: "M22 21H7" }),
				/* @__PURE__ */ jsx("path", { d: "m5 11 9 9" })
			]
		});
	}
}
function getWordAndCharCount(html) {
	if (!html) return {
		words: 0,
		chars: 0
	};
	const text = html.replace(/<[^>]+>/g, " ").replace(/&nbsp;/gi, " ").trim();
	if (!text) return {
		words: 0,
		chars: 0
	};
	return {
		words: text.split(/\s+/).filter(Boolean).length,
		chars: text.length
	};
}
function Editor({ label, id: providedId, name, value, defaultValue = "", onChange, onValueChange, placeholder, preset = "standard", height = 350, minHeight = 200, maxHeight, autoresize = false, menubar = false, toolbar, toolbarMode = "sliding", toolbarSticky = false, statusbar = true, readonly = false, readOnly = false, disabled = false, required = false, variables, variableStyle = "badge", variablePrefix = "{{ ", variableSuffix = " }}", variableButtonLabel, uploadUrl, uploadParam = "file", headers, params, credentials, onImageUpload, description, info, error, errorName, wrapperClass, className, style, onFocus, onBlur, ref, ...rest }) {
	const reactId = React$1.useId();
	const sanitizedName = name ? name.replace(/[^a-zA-Z0-9_-]+/g, "-").replace(/^-|-$/g, "") : "";
	const id = providedId ?? (sanitizedName ? `editor-${sanitizedName}-${reactId}` : `editor-${reactId}`);
	const contextError = useFieldError(errorName ?? (name ? name.replace(/\]$/, "").replace(/\[|\]/g, ".") : ""));
	const resolvedError = error !== void 0 && error !== null && error !== false ? error : contextError;
	const hasError = Boolean(resolvedError);
	const errorMessage = typeof resolvedError === "string" && resolvedError.trim() !== "" ? resolvedError : null;
	const isReadOnly = readonly || readOnly;
	const isInteractive = !disabled && !isReadOnly;
	const isControlled = value !== void 0;
	const [internalRawHtml, setInternalRawHtml] = React$1.useState(defaultValue);
	const rawHtml = isControlled ? value : internalRawHtml;
	const [isFocused, setIsFocused] = React$1.useState(false);
	const [activeFormats, setActiveFormats] = React$1.useState({});
	const [varMenuOpen, setVarMenuOpen] = React$1.useState(false);
	const surfaceRef = React$1.useRef(null);
	const toolbarRef = React$1.useRef(null);
	const imageInputRef = React$1.useRef(null);
	const lastEmittedRef = React$1.useRef(null);
	const normalizedVars = React$1.useMemo(() => normalizeEditorVariables(variables), [variables]);
	const toolList = React$1.useMemo(() => {
		if (toolbar === false) return [];
		const base = Array.isArray(toolbar) ? toolbar.filter((t) => t in TOOL_DEFS) : typeof toolbar === "string" ? toolbar.split(/[\s|,]+/).map((s) => s.trim()).filter((t) => t in TOOL_DEFS) : [...PRESET_TOOLS[preset]];
		if ((onImageUpload || uploadUrl) && !base.includes("image")) base.push("image");
		return base;
	}, [
		toolbar,
		preset,
		onImageUpload,
		uploadUrl
	]);
	React$1.useEffect(() => {
		const el = surfaceRef.current;
		if (!el) return;
		const parsed = parseEditorTemplate(rawHtml, variableStyle, variablePrefix, variableSuffix);
		if (lastEmittedRef.current === rawHtml && el.innerHTML !== "") return;
		if (el.innerHTML !== parsed) el.innerHTML = parsed;
	}, [
		rawHtml,
		variableStyle,
		variablePrefix,
		variableSuffix
	]);
	React$1.useEffect(() => {
		if (!varMenuOpen) return;
		const onDocClick = (e) => {
			if (toolbarRef.current && !toolbarRef.current.contains(e.target)) setVarMenuOpen(false);
		};
		const onKey = (e) => {
			if (e.key === "Escape") setVarMenuOpen(false);
		};
		document.addEventListener("mousedown", onDocClick);
		document.addEventListener("keydown", onKey);
		return () => {
			document.removeEventListener("mousedown", onDocClick);
			document.removeEventListener("keydown", onKey);
		};
	}, [varMenuOpen]);
	const emitChange = React$1.useCallback((htmlContent) => {
		const serialized = serializeEditorHtml(htmlContent, variableStyle, variablePrefix, variableSuffix);
		lastEmittedRef.current = serialized;
		if (!isControlled) setInternalRawHtml(serialized);
		onChange?.(serialized);
		onValueChange?.(serialized);
	}, [
		isControlled,
		onChange,
		onValueChange,
		variableStyle,
		variablePrefix,
		variableSuffix
	]);
	const refreshFormatState = React$1.useCallback(() => {
		if (typeof document === "undefined" || typeof document.queryCommandState !== "function") return;
		const next = {};
		for (const idKey of [
			"bold",
			"italic",
			"underline",
			"strikeThrough",
			"insertUnorderedList",
			"insertOrderedList"
		]) try {
			next[idKey] = document.queryCommandState(idKey);
		} catch {
			next[idKey] = false;
		}
		setActiveFormats(next);
	}, []);
	const handleSurfaceInput = () => {
		const el = surfaceRef.current;
		if (!el || !isInteractive) return;
		emitChange(el.innerHTML);
		refreshFormatState();
	};
	const insertHtmlAtCursor = (htmlSnippet) => {
		const el = surfaceRef.current;
		if (!el || !isInteractive) return;
		el.focus();
		const sel = window.getSelection();
		if (sel && sel.rangeCount > 0 && el.contains(sel.anchorNode)) {
			const range = sel.getRangeAt(0);
			range.deleteContents();
			const frag = range.createContextualFragment(htmlSnippet);
			const lastNode = frag.lastChild;
			range.insertNode(frag);
			if (lastNode) {
				const after = document.createRange();
				after.setStartAfter(lastNode);
				after.collapse(true);
				sel.removeAllRanges();
				sel.addRange(after);
			}
		} else el.innerHTML = `${el.innerHTML}${htmlSnippet}`;
		emitChange(el.innerHTML);
	};
	const handleToolAction = (tool) => {
		if (!isInteractive) return;
		const el = surfaceRef.current;
		if (!el) return;
		el.focus();
		if (tool.id === "link") {
			const url = typeof window !== "undefined" && typeof window.prompt === "function" ? window.prompt("Enter URL", "https://") : null;
			if (url) try {
				document.execCommand?.("createLink", false, url);
			} catch {
				insertHtmlAtCursor(`<a href="${escapeHtmlAttr(url)}" rel="noopener noreferrer">${escapeHtmlAttr(url)}</a>`);
			}
		} else if (tool.id === "code") {
			const selText = window.getSelection()?.toString() || "code";
			insertHtmlAtCursor(`<code>${escapeHtmlAttr(selText)}</code>`);
			setActiveFormats((prev) => ({
				...prev,
				code: !prev.code
			}));
		} else if (tool.id === "image") {
			if (onImageUpload || uploadUrl) {
				imageInputRef.current?.click();
				return;
			}
			const imgUrl = typeof window !== "undefined" && typeof window.prompt === "function" ? window.prompt("Enter image URL", "https://") : null;
			if (imgUrl) insertHtmlAtCursor(`<img src="${escapeHtmlAttr(imgUrl)}" alt="" />`);
		} else if (tool.command && typeof document.execCommand === "function") {
			try {
				document.execCommand(tool.command, false, tool.value);
			} catch {}
			if (tool.toggle) setActiveFormats((prev) => ({
				...prev,
				[tool.id]: !prev[tool.id]
			}));
		}
		emitChange(el.innerHTML);
		refreshFormatState();
	};
	const handleInsertVariable = (item) => {
		if (!isInteractive) return;
		const token = `${variablePrefix}${item.key}${variableSuffix}`;
		if (variableStyle === "badge") insertHtmlAtCursor(`<span class="vibe-editor-variable inline-flex items-center px-1.5 py-0.5 mx-0.5 rounded bg-primary/10 text-primary text-xs font-medium select-none" contenteditable="false" data-vibe-var="${escapeHtmlAttr(item.key)}">${token}</span>&nbsp;`);
		else insertHtmlAtCursor(token);
		setVarMenuOpen(false);
	};
	const handleImageFileSelected = async (e) => {
		const file = e.target.files?.[0];
		e.target.value = "";
		if (!file || !isInteractive) return;
		let url;
		if (onImageUpload) url = await onImageUpload(file);
		else if (uploadUrl) {
			const fd = new FormData();
			fd.append(uploadParam, file);
			if (params) for (const [k, v] of Object.entries(params)) fd.append(k, v);
			const data = await (await fetch(uploadUrl, {
				method: "POST",
				headers,
				body: fd,
				credentials
			})).json();
			url = data.location ?? data.url;
		}
		if (url) insertHtmlAtCursor(`<img src="${escapeHtmlAttr(url)}" alt="${escapeHtmlAttr(file.name)}" />`);
	};
	const handleToolbarKeyDown = (e) => {
		if (e.key !== "ArrowRight" && e.key !== "ArrowLeft" && e.key !== "Home" && e.key !== "End") return;
		const container = toolbarRef.current;
		if (!container) return;
		const items = Array.from(container.querySelectorAll("[data-editor-tool=\"true\"]"));
		if (items.length === 0) return;
		const currentIndex = items.indexOf(document.activeElement);
		if (currentIndex === -1) return;
		e.preventDefault();
		let nextIndex = currentIndex;
		if (e.key === "ArrowRight") nextIndex = (currentIndex + 1) % items.length;
		else if (e.key === "ArrowLeft") nextIndex = (currentIndex - 1 + items.length) % items.length;
		else if (e.key === "Home") nextIndex = 0;
		else if (e.key === "End") nextIndex = items.length - 1;
		items[nextIndex]?.focus();
	};
	const isToolActive = (tool) => {
		if (!tool.toggle) return false;
		const cmd = tool.command ?? tool.id;
		return Boolean(activeFormats[cmd] ?? activeFormats[tool.id]);
	};
	const describedBy = [
		description ? `${id}-description` : null,
		info ? `${id}-info` : null,
		hasError && errorMessage ? `${id}-error` : null
	].filter(Boolean).join(" ") || void 0;
	const counts = React$1.useMemo(() => getWordAndCharCount(rawHtml), [rawHtml]);
	const resolvedHeight = typeof height === "number" ? `${height}px` : height;
	const resolvedMinHeight = typeof minHeight === "number" ? `${minHeight}px` : minHeight;
	const resolvedMaxHeight = maxHeight ? typeof maxHeight === "number" ? `${maxHeight}px` : maxHeight : void 0;
	const isEmpty = rawHtml.replace(/<[^>]+>/g, "").trim() === "";
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-editor-field space-y-1.5", wrapperClass, className),
		style,
		"data-preset": preset,
		"data-toolbar-mode": toolbarMode,
		"data-menubar": menubar ? "true" : void 0,
		...rest,
		children: [
			label || description ? /* @__PURE__ */ jsx("div", {
				className: "space-y-0.5",
				children: /* @__PURE__ */ jsx(FieldLabel, {
					labelId: `${id}-label`,
					htmlFor: id,
					label,
					required,
					description,
					descriptionId: description ? `${id}-description` : void 0,
					labelClassName: "text-sm font-medium text-foreground mb-0 cursor-pointer",
					descriptionClassName: "mb-0"
				})
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				"data-vibe-editor": name ?? "",
				className: cn("vibe-editor-wrapper relative rounded-lg border border-input bg-card text-card-foreground shadow-2xs transition-colors", isFocused && "is-focused ring-2 ring-ring/20 border-ring", hasError && "has-error border-destructive focus-within:ring-destructive/20", disabled && "is-disabled opacity-60 pointer-events-none select-none"),
				children: [
					toolList.length > 0 || normalizedVars.flat.length > 0 ? /* @__PURE__ */ jsxs("div", {
						ref: toolbarRef,
						role: "toolbar",
						"aria-label": typeof label === "string" && label ? `${label} formatting toolbar` : "Formatting toolbar",
						focusgroup: "toolbar wrap",
						onKeyDown: handleToolbarKeyDown,
						className: cn("relative flex flex-wrap items-center gap-0.5 px-2 py-1.5 border-b border-border bg-muted/40 dark:bg-muted/20 rounded-t-[inherit]", toolbarSticky && "sticky top-0 z-20 backdrop-blur-xs"),
						children: [toolList.map((toolId, idx) => {
							const def = TOOL_DEFS[toolId];
							const pressed = isToolActive(def);
							return /* @__PURE__ */ jsx("button", {
								type: "button",
								"data-editor-tool": "true",
								"data-tool": toolId,
								tabIndex: idx === 0 ? 0 : -1,
								title: def.label,
								"aria-label": def.label,
								"aria-disabled": !isInteractive ? "true" : void 0,
								"aria-pressed": def.toggle ? pressed : void 0,
								onClick: () => handleToolAction(def),
								className: cn("inline-flex items-center justify-center min-w-7 min-h-7 px-1.5 rounded-md text-xs text-foreground/80 hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer aria-disabled:opacity-45 aria-disabled:cursor-not-allowed", pressed && "bg-primary/15 text-primary font-semibold"),
								children: renderToolIcon(toolId)
							}, toolId);
						}), normalizedVars.flat.length > 0 ? /* @__PURE__ */ jsxs("div", {
							className: "relative ml-auto",
							children: [/* @__PURE__ */ jsxs("button", {
								type: "button",
								"data-editor-tool": "true",
								tabIndex: toolList.length === 0 ? 0 : -1,
								"aria-expanded": varMenuOpen,
								"aria-haspopup": "menu",
								"aria-disabled": !isInteractive ? "true" : void 0,
								onClick: () => {
									if (!isInteractive) return;
									setVarMenuOpen((v) => !v);
								},
								className: "inline-flex items-center gap-1 min-h-7 px-2 rounded-md text-xs font-medium bg-background border border-border/80 text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring cursor-pointer aria-disabled:opacity-45",
								children: [/* @__PURE__ */ jsx("span", { children: variableButtonLabel ?? "Insert Variable" }), /* @__PURE__ */ jsx("svg", {
									className: "size-3.5 opacity-70",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "1.75",
									strokeLinecap: "round",
									strokeLinejoin: "round",
									"aria-hidden": "true",
									children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
								})]
							}), varMenuOpen ? /* @__PURE__ */ jsx("div", {
								role: "menu",
								"aria-label": "Template variables",
								className: "absolute right-0 top-full mt-1 z-30 min-w-48 max-h-60 overflow-y-auto rounded-lg border border-border bg-popover text-popover-foreground p-1 shadow-md",
								children: normalizedVars.groups.map((grp) => /* @__PURE__ */ jsxs("div", {
									className: "py-0.5",
									children: [normalizedVars.groups.length > 1 ? /* @__PURE__ */ jsx("div", {
										className: "px-2 py-1 text-[10px] font-semibold uppercase tracking-wider text-muted-foreground",
										children: grp.group
									}) : null, grp.items.map((item) => /* @__PURE__ */ jsxs("button", {
										type: "button",
										role: "menuitem",
										onClick: () => handleInsertVariable(item),
										className: "w-full flex items-center justify-between gap-2 px-2 py-1.5 rounded-md text-xs text-left hover:bg-muted focus-visible:outline-none focus-visible:bg-muted cursor-pointer",
										children: [/* @__PURE__ */ jsx("span", {
											className: "truncate font-medium",
											children: item.label
										}), /* @__PURE__ */ jsx("code", {
											className: "text-[10px] text-muted-foreground font-mono",
											children: `${variablePrefix}${item.key}${variableSuffix}`
										})]
									}, item.key))]
								}, grp.group))
							}) : null]
						}) : null]
					}) : null,
					/* @__PURE__ */ jsxs("div", {
						className: "relative",
						children: [placeholder && isEmpty ? /* @__PURE__ */ jsx("div", {
							"aria-hidden": "true",
							className: "pointer-events-none absolute top-3 left-3.5 text-sm text-muted-foreground/70 select-none",
							children: placeholder
						}) : null, /* @__PURE__ */ jsx("div", {
							ref: surfaceRef,
							id,
							role: "textbox",
							"aria-multiline": "true",
							"aria-label": typeof label === "string" && label ? label : placeholder || "Rich text editor",
							"aria-invalid": hasError ? "true" : "false",
							"aria-required": required ? "true" : void 0,
							"aria-readonly": isReadOnly ? "true" : void 0,
							"aria-disabled": disabled ? "true" : void 0,
							"aria-describedby": describedBy,
							contentEditable: isInteractive,
							suppressContentEditableWarning: true,
							onInput: handleSurfaceInput,
							onKeyUp: refreshFormatState,
							onMouseUp: refreshFormatState,
							onFocus: (e) => {
								setIsFocused(true);
								refreshFormatState();
								onFocus?.(e);
							},
							onBlur: (e) => {
								setIsFocused(false);
								onBlur?.(e);
							},
							style: {
								minHeight: resolvedMinHeight,
								height: autoresize ? "auto" : resolvedHeight,
								maxHeight: resolvedMaxHeight
							},
							className: cn("vibe-editor-surface w-full overflow-y-auto px-3.5 py-3 text-sm leading-relaxed text-foreground focus:outline-none prose prose-sm dark:prose-invert max-w-none", isReadOnly && "bg-muted/20 cursor-default")
						})]
					}),
					statusbar ? /* @__PURE__ */ jsxs("div", {
						className: "flex items-center justify-between px-3 py-1 border-t border-border/70 bg-muted/20 text-[11px] text-muted-foreground rounded-b-[inherit]",
						children: [/* @__PURE__ */ jsx("span", { children: isReadOnly ? "Read-only" : "Rich Text" }), /* @__PURE__ */ jsxs("span", { children: [
							counts.words,
							" ",
							counts.words === 1 ? "word" : "words",
							" · ",
							counts.chars,
							" ",
							counts.chars === 1 ? "char" : "chars"
						] })]
					}) : null,
					/* @__PURE__ */ jsx("input", {
						ref: imageInputRef,
						type: "file",
						accept: "image/*",
						className: "sr-only",
						tabIndex: -1,
						"aria-hidden": "true",
						onChange: (e) => {
							handleImageFileSelected(e);
						}
					}),
					/* @__PURE__ */ jsx("textarea", {
						name,
						required,
						disabled,
						readOnly: isReadOnly,
						"aria-hidden": "true",
						value: rawHtml,
						onChange: (e) => emitChange(e.target.value),
						tabIndex: -1,
						className: "sr-only"
					})
				]
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id,
				error: errorMessage ?? (hasError ? true : null),
				info,
				marginClassName: "mt-1"
			})
		]
	});
}
Editor.displayName = "Editor";
//#endregion
export { Editor, normalizeEditorVariables, parseEditorTemplate, serializeEditorHtml };
