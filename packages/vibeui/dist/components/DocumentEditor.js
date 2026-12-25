'use client';
import { cn } from "../lib/cn.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { Editor, Node as Node$1, mergeAttributes } from "@tiptap/core";
import StarterKit from "@tiptap/starter-kit";
import Highlight from "@tiptap/extension-highlight";
import Image from "@tiptap/extension-image";
import Placeholder from "@tiptap/extension-placeholder";
import { Table, TableCell, TableHeader, TableRow } from "@tiptap/extension-table";
import TaskList from "@tiptap/extension-task-list";
import TaskItem from "@tiptap/extension-task-item";
import TextAlign from "@tiptap/extension-text-align";
import { Color, FontFamily, FontSize, TextStyle } from "@tiptap/extension-text-style";
//#region src/components/DocumentEditor.tsx
var PAGE_MM = {
	A4: {
		w: 210,
		h: 297,
		label: "A4 (210 × 297 mm)"
	},
	Letter: {
		w: 215.9,
		h: 279.4,
		label: "Letter (8.5 × 11 in)"
	},
	Legal: {
		w: 215.9,
		h: 355.6,
		label: "Legal (8.5 × 14 in)"
	},
	A5: {
		w: 148,
		h: 210,
		label: "A5 (148 × 210 mm)"
	}
};
var FONT_GROUPS = {
	"Sans-Serif": [
		"Inter",
		"Figtree",
		"Arial",
		"Helvetica",
		"Verdana"
	],
	Serif: [
		"Georgia",
		"Times New Roman",
		"Garamond"
	],
	Monospace: [
		"JetBrains Mono",
		"Courier New",
		"Consolas"
	]
};
var FONT_SIZES = [
	"10pt",
	"11pt",
	"12pt",
	"14pt",
	"16pt",
	"18pt",
	"20pt",
	"24pt",
	"28pt",
	"32pt"
];
var SAFE_TAGS = /* @__PURE__ */ new Set([
	"p",
	"br",
	"hr",
	"h1",
	"h2",
	"h3",
	"h4",
	"h5",
	"h6",
	"strong",
	"b",
	"em",
	"i",
	"u",
	"s",
	"del",
	"sub",
	"sup",
	"mark",
	"code",
	"pre",
	"blockquote",
	"span",
	"div",
	"ul",
	"ol",
	"li",
	"label",
	"input",
	"a",
	"img",
	"table",
	"thead",
	"tbody",
	"tfoot",
	"tr",
	"th",
	"td",
	"colgroup",
	"col"
]);
var DROP_TAGS = /* @__PURE__ */ new Set([
	"script",
	"style",
	"iframe",
	"object",
	"embed",
	"svg",
	"math",
	"template",
	"noscript",
	"form",
	"meta",
	"link"
]);
var SAFE_ATTRS = /* @__PURE__ */ new Set([
	"style",
	"class",
	"dir",
	"data-page-break",
	"href",
	"target",
	"rel",
	"title",
	"src",
	"alt",
	"width",
	"height",
	"data-type",
	"data-checked",
	"type",
	"checked",
	"disabled",
	"colspan",
	"rowspan",
	"colwidth",
	"span",
	"data-color"
]);
var SAFE_STYLE_PROPS = /* @__PURE__ */ new Set([
	"font-family",
	"font-size",
	"font-weight",
	"font-style",
	"text-decoration",
	"color",
	"background-color",
	"text-align",
	"line-height",
	"width"
]);
function isSafeUrl(url, allowDataImage = false) {
	const trimmed = String(url || "").trim();
	if (!trimmed) return false;
	const compact = trimmed.replace(/[\u0000-\u0020]+/g, "").toLowerCase();
	if (compact.startsWith("#") || compact.startsWith("/") && !compact.startsWith("//")) return true;
	if (allowDataImage && /^data:image\/(png|jpeg|jpg|webp|gif|avif);base64,/i.test(compact)) return true;
	try {
		const origin = typeof window !== "undefined" ? window.location.origin : "https://example.com";
		const parsed = new URL(trimmed, origin);
		return [
			"http:",
			"https:",
			"mailto:",
			"tel:"
		].includes(parsed.protocol);
	} catch {
		return false;
	}
}
function sanitizeStyle(rawStyle) {
	const safe = [];
	for (const part of String(rawStyle || "").split(";")) {
		const idx = part.indexOf(":");
		if (idx < 0) continue;
		const prop = part.slice(0, idx).trim().toLowerCase();
		const val = part.slice(idx + 1).trim();
		if (!SAFE_STYLE_PROPS.has(prop) || !val) continue;
		const lower = val.toLowerCase();
		if (lower.includes("expression") || lower.includes("javascript") || lower.includes("vbscript") || lower.includes("url(") || lower.includes("@import")) continue;
		safe.push(`${prop}: ${val}`);
	}
	return safe.join("; ");
}
function sanitizeDocumentFragment(html) {
	const parsed = new DOMParser().parseFromString(String(html || ""), "text/html");
	const frag = document.createDocumentFragment();
	const walk = (src, dest) => {
		for (const node of Array.from(src.childNodes)) {
			if (node.nodeType === Node.TEXT_NODE) {
				dest.appendChild(document.createTextNode(node.textContent || ""));
				continue;
			}
			if (node.nodeType !== Node.ELEMENT_NODE) continue;
			const el = node;
			const tag = el.tagName.toLowerCase();
			if (DROP_TAGS.has(tag)) continue;
			if (!SAFE_TAGS.has(tag)) {
				walk(el, dest);
				continue;
			}
			if (tag === "input" && String(el.getAttribute("type") || "").toLowerCase() !== "checkbox") continue;
			const clean = document.createElement(tag);
			for (const attr of Array.from(el.attributes)) {
				const name = attr.name.toLowerCase();
				if (name.startsWith("on") || !SAFE_ATTRS.has(name)) continue;
				if (name === "href" && !isSafeUrl(attr.value, false)) continue;
				if (name === "src" && !isSafeUrl(attr.value, true)) continue;
				if (name === "style") {
					const cleaned = sanitizeStyle(attr.value);
					if (cleaned) clean.setAttribute("style", cleaned);
					continue;
				}
				clean.setAttribute(attr.name, attr.value);
			}
			if (tag === "a" && clean.getAttribute("target") === "_blank") clean.setAttribute("rel", "noopener noreferrer");
			walk(el, clean);
			dest.appendChild(clean);
		}
	};
	walk(parsed.body, frag);
	return frag;
}
function stripUploadPlaceholders(html) {
	return String(html || "").replace(/<img[^>]*data-vibe-uploading="true"[^>]*>/gi, "");
}
var PageBreak = Node$1.create({
	name: "pageBreak",
	group: "block",
	selectable: true,
	parseHTML() {
		return [{ tag: "hr[data-page-break=\"true\"]" }];
	},
	renderHTML({ HTMLAttributes }) {
		return ["hr", mergeAttributes(HTMLAttributes, { "data-page-break": "true" })];
	},
	addCommands() {
		return { setPageBreak: () => ({ commands }) => commands.insertContent({ type: this.name }) };
	}
});
function cmToTwip(cm) {
	return Math.round((Number(cm) || 0) * 566.929);
}
function parseHexColor(val) {
	if (!val) return void 0;
	const str = String(val).trim();
	if (/^#[0-9a-f]{6}$/i.test(str)) return str.slice(1).toUpperCase();
	if (/^#[0-9a-f]{3}$/i.test(str)) return str.slice(1).split("").map((c) => c + c).join("").toUpperCase();
	const rgb = str.match(/rgb\(\s*(\d+),\s*(\d+),\s*(\d+)\s*\)/i);
	if (rgb) return [
		rgb[1],
		rgb[2],
		rgb[3]
	].map((n) => Math.max(0, Math.min(255, Number(n))).toString(16).padStart(2, "0")).join("").toUpperCase();
}
function parseFontSizeHalfPoints(val) {
	if (!val) return void 0;
	const str = String(val).trim().toLowerCase();
	const num = parseFloat(str);
	if (!Number.isFinite(num) || num <= 0) return void 0;
	if (str.endsWith("pt")) return Math.round(num * 2);
	if (str.endsWith("px")) return Math.round(num * .75 * 2);
}
async function buildAndDownloadDocx(html, opts) {
	const { Document, Packer, Paragraph, TextRun, HeadingLevel, AlignmentType, Table: DocxTable, TableRow: DocxRow, TableCell: DocxCell, WidthType, Header, Footer, PageBreak: DocxPageBreak, PageOrientation, BorderStyle } = await import("docx");
	const alignFromStyle = (el) => {
		const align = (el.style?.textAlign || "").toLowerCase();
		if (align === "center") return AlignmentType.CENTER;
		if (align === "right") return AlignmentType.RIGHT;
		if (align === "justify") return AlignmentType.JUSTIFIED;
	};
	const parsed = new DOMParser().parseFromString(stripUploadPlaceholders(html), "text/html");
	const collectRuns = (node, state = {}) => {
		if (node.nodeType === Node.TEXT_NODE) {
			const text = node.textContent || "";
			if (!text) return [];
			return [new TextRun({
				text,
				bold: Boolean(state.bold),
				italics: Boolean(state.italic),
				underline: state.underline ? {} : void 0,
				strike: Boolean(state.strike),
				color: state.color,
				font: state.font,
				size: state.size,
				shading: state.highlight ? { fill: state.highlight } : void 0
			})];
		}
		if (node.nodeType !== Node.ELEMENT_NODE) return [];
		const el = node;
		const tag = el.tagName.toLowerCase();
		if (tag === "br") return [new TextRun({ break: 1 })];
		const next = { ...state };
		if (tag === "strong" || tag === "b") next.bold = true;
		if (tag === "em" || tag === "i") next.italic = true;
		if (tag === "u") next.underline = true;
		if (tag === "s" || tag === "del") next.strike = true;
		if (tag === "code") next.font = "Courier New";
		if (tag === "mark") next.highlight = "FEF08A";
		if (el.style?.color) next.color = parseHexColor(el.style.color) || next.color;
		if (el.style?.backgroundColor) next.highlight = parseHexColor(el.style.backgroundColor) || next.highlight;
		if (el.style?.fontFamily) next.font = el.style.fontFamily.replace(/['"]/g, "").split(",")[0].trim();
		if (el.style?.fontSize) next.size = parseFontSizeHalfPoints(el.style.fontSize) || next.size;
		const out = [];
		for (const child of Array.from(el.childNodes)) out.push(...collectRuns(child, next));
		return out;
	};
	const children = [];
	for (const rawEl of Array.from(parsed.body.children)) {
		const el = rawEl;
		const tag = el.tagName.toLowerCase();
		if (tag === "hr" && el.getAttribute("data-page-break") === "true") {
			children.push(new Paragraph({ children: [new DocxPageBreak()] }));
			continue;
		}
		if (tag === "h1" || tag === "h2" || tag === "h3" || tag === "h4") {
			const levelMap = {
				h1: HeadingLevel.HEADING_1,
				h2: HeadingLevel.HEADING_2,
				h3: HeadingLevel.HEADING_3,
				h4: HeadingLevel.HEADING_4
			};
			children.push(new Paragraph({
				heading: levelMap[tag],
				alignment: alignFromStyle(el),
				spacing: {
					before: 160,
					after: 80
				},
				children: collectRuns(el, { bold: true })
			}));
			continue;
		}
		if (tag === "blockquote") {
			children.push(new Paragraph({
				indent: { left: 480 },
				border: { left: {
					style: BorderStyle.SINGLE,
					size: 12,
					color: "CBD5E1",
					space: 10
				} },
				spacing: {
					before: 100,
					after: 100
				},
				children: collectRuns(el, {
					italic: true,
					color: "4B5563"
				})
			}));
			continue;
		}
		if (tag === "ul" || tag === "ol") {
			const isOrdered = tag === "ol";
			Array.from(el.children).forEach((liRaw, idx) => {
				const li = liRaw;
				if (li.tagName.toLowerCase() !== "li") return;
				const prefix = isOrdered ? `${idx + 1}. ` : "• ";
				children.push(new Paragraph({
					indent: { left: 360 },
					spacing: { after: 60 },
					children: [new TextRun(prefix), ...collectRuns(li)]
				}));
			});
			continue;
		}
		if (tag === "table") {
			const rows = Array.from(el.querySelectorAll("tr")).map((tr) => {
				const cells = Array.from(tr.children).filter((c) => ["td", "th"].includes(c.tagName.toLowerCase())).map((cell) => new DocxCell({
					shading: cell.tagName.toLowerCase() === "th" ? { fill: "F3F4F6" } : void 0,
					children: [new Paragraph({ children: collectRuns(cell, { bold: cell.tagName.toLowerCase() === "th" }) })]
				}));
				return new DocxRow({ children: cells });
			});
			if (rows.length > 0) children.push(new DocxTable({
				width: {
					size: 100,
					type: WidthType.PERCENTAGE
				},
				rows
			}));
			continue;
		}
		children.push(new Paragraph({
			alignment: alignFromStyle(el),
			spacing: { after: 100 },
			children: collectRuns(el)
		}));
	}
	const fmt = PAGE_MM[opts.pageFormat] || PAGE_MM.A4;
	const isLandscape = opts.orientation === "landscape";
	const defaultFont = (opts.fontFamily || "").replace(/['"]/g, "").split(",")[0].trim() || "Arial";
	const noBorder = {
		style: BorderStyle.NONE,
		size: 0,
		color: "FFFFFF"
	};
	const dividerBorder = {
		style: BorderStyle.SINGLE,
		size: 4,
		color: "E5E7EB",
		space: 4
	};
	const buildHfTable = (items, borderSide) => new DocxTable({
		width: {
			size: 100,
			type: WidthType.PERCENTAGE
		},
		borders: {
			top: borderSide === "top" ? dividerBorder : noBorder,
			bottom: borderSide === "bottom" ? dividerBorder : noBorder,
			left: noBorder,
			right: noBorder,
			insideHorizontal: noBorder,
			insideVertical: noBorder
		},
		rows: [new DocxRow({ children: items.map(({ text, align }) => new DocxCell({
			width: {
				size: Math.round(100 / items.length),
				type: WidthType.PERCENTAGE
			},
			borders: {
				top: noBorder,
				bottom: noBorder,
				left: noBorder,
				right: noBorder
			},
			margins: {
				top: borderSide === "top" ? 120 : 0,
				bottom: borderSide === "bottom" ? 120 : 0,
				left: 0,
				right: 0
			},
			children: [new Paragraph({
				alignment: align,
				spacing: {
					before: 0,
					after: 0
				},
				children: [new TextRun({
					text: text || "",
					size: 16,
					color: "6B7280",
					font: defaultFont
				})]
			})]
		})) })]
	});
	const hasHeader = Boolean(opts.headerLeft || opts.headerRight);
	const hasFooter = Boolean(opts.footerLeft || opts.footerCenter || opts.footerRight);
	const doc = new Document({
		styles: { default: {
			document: {
				run: {
					font: defaultFont,
					size: 22
				},
				paragraph: { spacing: {
					line: 340,
					after: 120
				} }
			},
			heading1: {
				run: {
					font: defaultFont,
					size: 42,
					bold: true,
					color: "auto"
				},
				paragraph: { spacing: {
					before: 240,
					after: 120
				} }
			},
			heading2: {
				run: {
					font: defaultFont,
					size: 32,
					bold: true,
					color: "auto"
				},
				paragraph: { spacing: {
					before: 220,
					after: 100
				} }
			},
			heading3: {
				run: {
					font: defaultFont,
					size: 26,
					bold: true,
					color: "auto"
				},
				paragraph: { spacing: {
					before: 180,
					after: 80
				} }
			},
			heading4: {
				run: {
					font: defaultFont,
					size: 22,
					bold: true,
					color: "auto"
				},
				paragraph: { spacing: {
					before: 160,
					after: 60
				} }
			}
		} },
		sections: [{
			properties: { page: {
				size: {
					width: Math.round(fmt.w * 56.6929),
					height: Math.round(fmt.h * 56.6929),
					orientation: isLandscape ? PageOrientation.LANDSCAPE : PageOrientation.PORTRAIT
				},
				margin: {
					top: cmToTwip(opts.margins.top),
					right: cmToTwip(opts.margins.right),
					bottom: cmToTwip(opts.margins.bottom),
					left: cmToTwip(opts.margins.left)
				}
			} },
			headers: hasHeader ? { default: new Header({ children: [buildHfTable([{
				text: opts.headerLeft,
				align: AlignmentType.LEFT
			}, {
				text: opts.headerRight,
				align: AlignmentType.RIGHT
			}], "bottom")] }) } : void 0,
			footers: hasFooter ? { default: new Footer({ children: [buildHfTable([
				{
					text: opts.footerLeft,
					align: AlignmentType.LEFT
				},
				{
					text: opts.footerCenter,
					align: AlignmentType.CENTER
				},
				{
					text: opts.footerRight,
					align: AlignmentType.RIGHT
				}
			], "top")] }) } : void 0,
			children: children.length ? children : [new Paragraph("")]
		}]
	});
	const blob = await Packer.toBlob(doc);
	const url = URL.createObjectURL(blob);
	const a = document.createElement("a");
	a.href = url;
	a.download = `${(opts.filename || "document").replace(/\.docx$/i, "")}.docx`;
	document.body.appendChild(a);
	a.click();
	a.remove();
	setTimeout(() => URL.revokeObjectURL(url), 1e3);
}
var DEFAULT_ACTIVE = {
	heading: "p",
	font: "",
	size: "",
	bold: false,
	italic: false,
	underline: false,
	strike: false,
	highlight: false,
	alignLeft: false,
	alignCenter: false,
	alignRight: false,
	bulletList: false,
	orderedList: false,
	taskList: false,
	blockquote: false
};
function DocumentEditor({ id, name, value, defaultValue = "", onChange, onValueChange, filename = "document", placeholder = "Start writing your document...", pageFormat: initialPageFormat = "A4", orientation: initialOrientation = "portrait", margins: initialMargins, headerLeft: initialHeaderLeft = "", headerRight: initialHeaderRight = "", footerLeft: initialFooterLeft = "", footerCenter: initialFooterCenter = "", footerRight: initialFooterRight = "", uploadUrl, uploadField = "image", maxImageSize = 5, imageMode, headers, onImageUpload, height = "760px", allowImportDocx = true, allowExportDocx = true, allowExportPdf = true, disabled = false, readonly, readOnly, className, style, ref, ...rest }) {
	const isReadonly = Boolean(readonly ?? readOnly);
	const resolvedImageMode = imageMode ?? (uploadUrl || onImageUpload ? "both" : "url");
	const rootRef = React$1.useRef(null);
	const editorHostRef = React$1.useRef(null);
	const previewBodyRef = React$1.useRef(null);
	const editorRef = React$1.useRef(null);
	const onChangeRef = React$1.useRef(onChange);
	const onValueChangeRef = React$1.useRef(onValueChange);
	onChangeRef.current = onChange;
	onValueChangeRef.current = onValueChange;
	const [pageFormat, setPageFormat] = React$1.useState(initialPageFormat in PAGE_MM ? initialPageFormat : "A4");
	const [orientation, setOrientation] = React$1.useState(initialOrientation);
	const [margins, setMargins] = React$1.useState({
		top: initialMargins?.top ?? 2.54,
		right: initialMargins?.right ?? 2.54,
		bottom: initialMargins?.bottom ?? 2.54,
		left: initialMargins?.left ?? 2.54
	});
	const [headerLeft, setHeaderLeft] = React$1.useState(initialHeaderLeft);
	const [headerRight, setHeaderRight] = React$1.useState(initialHeaderRight);
	const [footerLeft, setFooterLeft] = React$1.useState(initialFooterLeft);
	const [footerCenter, setFooterCenter] = React$1.useState(initialFooterCenter);
	const [footerRight, setFooterRight] = React$1.useState(initialFooterRight);
	const [zoom, setZoomState] = React$1.useState(100);
	const [settingsOpen, setSettingsOpen] = React$1.useState(false);
	const [splitPreview, setSplitPreview] = React$1.useState(false);
	const [fullscreen, setFullscreenState] = React$1.useState(false);
	const [imageModalOpen, setImageModalOpen] = React$1.useState(false);
	const [imageUrlInput, setImageUrlInput] = React$1.useState("");
	const [busyAction, setBusyAction] = React$1.useState("");
	const [statusMessage, setStatusMessage] = React$1.useState("");
	const [wordCount, setWordCount] = React$1.useState(0);
	const [charCount, setCharCount] = React$1.useState(0);
	const [active, setActive] = React$1.useState(DEFAULT_ACTIVE);
	const [syncedHtml, setSyncedHtml] = React$1.useState(value ?? defaultValue);
	const getHTML = React$1.useCallback(() => {
		const ed = editorRef.current;
		if (!ed || ed.isEmpty) return "";
		return stripUploadPlaceholders(ed.getHTML());
	}, []);
	const getText = React$1.useCallback(() => editorRef.current?.getText() || "", []);
	const syncCounts = React$1.useCallback((ed) => {
		const text = (ed?.getText() || "").trim();
		setCharCount(text.length);
		setWordCount(text ? text.split(/\s+/).length : 0);
	}, []);
	const syncPreview = React$1.useCallback(() => {
		if (typeof window === "undefined" || !previewBodyRef.current) return;
		previewBodyRef.current.replaceChildren(sanitizeDocumentFragment(getHTML()));
	}, [getHTML]);
	const syncToolbar = React$1.useCallback((ed) => {
		if (!ed || ed.isDestroyed) return;
		let heading = "p";
		if (ed.isActive("heading", { level: 1 })) heading = "1";
		else if (ed.isActive("heading", { level: 2 })) heading = "2";
		else if (ed.isActive("heading", { level: 3 })) heading = "3";
		const textStyle = ed.getAttributes("textStyle") || {};
		setActive({
			heading,
			font: String(textStyle.fontFamily || ""),
			size: String(textStyle.fontSize || ""),
			bold: ed.isActive("bold"),
			italic: ed.isActive("italic"),
			underline: ed.isActive("underline"),
			strike: ed.isActive("strike"),
			highlight: ed.isActive("highlight"),
			alignLeft: ed.isActive({ textAlign: "left" }),
			alignCenter: ed.isActive({ textAlign: "center" }),
			alignRight: ed.isActive({ textAlign: "right" }),
			bulletList: ed.isActive("bulletList"),
			orderedList: ed.isActive("orderedList"),
			taskList: ed.isActive("taskList"),
			blockquote: ed.isActive("blockquote")
		});
	}, []);
	const splitPreviewRef = React$1.useRef(splitPreview);
	splitPreviewRef.current = splitPreview;
	React$1.useEffect(() => {
		if (typeof window === "undefined" || !editorHostRef.current) return;
		const ed = new Editor({
			element: editorHostRef.current,
			editable: !disabled && !isReadonly,
			content: value ?? defaultValue,
			editorProps: { attributes: { class: "vibe-doc-prose" } },
			extensions: [
				StarterKit.configure({
					horizontalRule: false,
					link: {
						openOnClick: false,
						HTMLAttributes: { rel: "noopener noreferrer" }
					}
				}),
				PageBreak,
				TextStyle,
				Color,
				FontFamily,
				FontSize,
				Highlight.configure({ multicolor: true }),
				TextAlign.configure({ types: ["heading", "paragraph"] }),
				TaskList,
				TaskItem.configure({ nested: true }),
				Table.configure({ resizable: true }),
				TableRow,
				TableHeader,
				TableCell,
				Image.configure({
					inline: false,
					allowBase64: true
				}),
				Placeholder.configure({ placeholder })
			],
			onCreate: ({ editor }) => {
				editorRef.current = editor;
				syncCounts(editor);
				syncToolbar(editor);
			},
			onUpdate: ({ editor }) => {
				const html = editor.isEmpty ? "" : stripUploadPlaceholders(editor.getHTML());
				setSyncedHtml(html);
				syncCounts(editor);
				if (splitPreviewRef.current && previewBodyRef.current) previewBodyRef.current.replaceChildren(sanitizeDocumentFragment(html));
				onChangeRef.current?.(html);
				onValueChangeRef.current?.(html);
			},
			onSelectionUpdate: ({ editor }) => syncToolbar(editor),
			onTransaction: ({ editor }) => syncToolbar(editor)
		});
		editorRef.current = ed;
		return () => {
			ed.destroy();
			editorRef.current = null;
		};
	}, []);
	React$1.useEffect(() => {
		const ed = editorRef.current;
		if (!ed || ed.isDestroyed) return;
		ed.setEditable(!disabled && !isReadonly);
	}, [disabled, isReadonly]);
	React$1.useEffect(() => {
		if (value === void 0) return;
		const ed = editorRef.current;
		if (!ed || ed.isDestroyed) return;
		if (value !== (ed.isEmpty ? "" : stripUploadPlaceholders(ed.getHTML()))) {
			ed.commands.setContent(value, { emitUpdate: false });
			setSyncedHtml(value);
			syncCounts(ed);
			if (splitPreviewRef.current && previewBodyRef.current) previewBodyRef.current.replaceChildren(sanitizeDocumentFragment(value));
		}
	}, [value, syncCounts]);
	React$1.useEffect(() => {
		if (splitPreview) syncPreview();
	}, [splitPreview, syncPreview]);
	const setFullscreen = React$1.useCallback((next) => {
		const el = rootRef.current;
		setFullscreenState(next);
		if (!el || typeof window === "undefined") return;
		const supportsPopover = Object.hasOwn(HTMLElement.prototype, "popover") && typeof el.showPopover === "function";
		if (next) {
			if (supportsPopover) {
				el.setAttribute("popover", "manual");
				try {
					if (!el.matches(":popover-open")) el.showPopover();
				} catch {
					el.removeAttribute("popover");
				}
			}
		} else if (supportsPopover) {
			try {
				if (el.matches(":popover-open")) el.hidePopover();
			} catch {}
			el.removeAttribute("popover");
		}
	}, []);
	React$1.useEffect(() => {
		if (!fullscreen || typeof window === "undefined") return;
		const onKey = (e) => {
			if (e.key === "Escape" && !imageModalOpen) {
				e.preventDefault();
				setFullscreen(false);
			}
		};
		document.addEventListener("keydown", onKey);
		return () => document.removeEventListener("keydown", onKey);
	}, [
		fullscreen,
		imageModalOpen,
		setFullscreen
	]);
	React$1.useEffect(() => {
		return () => {
			const el = rootRef.current;
			if (!el || typeof window === "undefined") return;
			try {
				if (typeof el.hidePopover === "function" && el.matches(":popover-open")) el.hidePopover();
			} catch {}
			el.removeAttribute("popover");
		};
	}, []);
	const setZoom = React$1.useCallback((pct) => {
		setZoomState((prev) => {
			if (pct === "reset") return 100;
			if (pct === "+10") return Math.min(150, prev + 10);
			if (pct === "-10") return Math.max(50, prev - 10);
			return Number.isFinite(pct) ? Math.max(50, Math.min(150, Math.round(pct))) : prev;
		});
	}, []);
	const setContent = React$1.useCallback((html) => {
		const ed = editorRef.current;
		if (!ed) return;
		ed.commands.setContent(html || "", { emitUpdate: true });
	}, []);
	const exportDocx = React$1.useCallback(async (filenameOverride) => {
		setBusyAction("Exporting DOCX...");
		try {
			await buildAndDownloadDocx(getHTML(), {
				filename: filenameOverride || filename,
				pageFormat,
				orientation,
				margins,
				fontFamily: typeof window !== "undefined" ? getComputedStyle(editorHostRef.current || document.body).fontFamily : "Arial",
				headerLeft,
				headerRight,
				footerLeft,
				footerCenter,
				footerRight
			});
			setStatusMessage("DOCX exported.");
		} catch (err) {
			setStatusMessage(err instanceof Error ? err.message : "DOCX export failed.");
		} finally {
			setBusyAction("");
		}
	}, [
		filename,
		footerCenter,
		footerLeft,
		footerRight,
		getHTML,
		headerLeft,
		headerRight,
		margins,
		orientation,
		pageFormat
	]);
	const printPdf = React$1.useCallback(() => {
		if (typeof window === "undefined") return;
		const fmt = PAGE_MM[pageFormat] || PAGE_MM.A4;
		const wMm = orientation === "landscape" ? fmt.h : fmt.w;
		const hMm = orientation === "landscape" ? fmt.w : fmt.h;
		const sizeCss = `${pageFormat} ${orientation}`;
		const editorFontFamily = getComputedStyle(editorHostRef.current || document.body).fontFamily || "Inter, Arial, sans-serif";
		const headerHtml = headerLeft || headerRight ? `<div class="print-hf print-header"><span></span><span></span></div>` : "";
		const footerHtml = footerLeft || footerCenter || footerRight ? `<div class="print-hf print-footer"><span></span><span></span><span></span></div>` : "";
		const iframe = document.createElement("iframe");
		iframe.style.cssText = `position:fixed;left:-10000px;top:0;width:${wMm}mm;height:${hMm}mm;border:0;visibility:hidden;`;
		document.body.appendChild(iframe);
		const doc = iframe.contentDocument || iframe.contentWindow?.document;
		if (!doc) {
			iframe.remove();
			return;
		}
		doc.open();
		doc.write(`<!DOCTYPE html><html><head><meta charset="utf-8"><title></title><style>
            @page { size: ${sizeCss}; margin: 0; }
            *, *::before, *::after { box-sizing: border-box; }
            html, body { margin: 0; padding: 0; background: #ffffff; color: #111827; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .print-page {
                display: flex; flex-direction: column; width: 100%;
                min-height: calc(${hMm}mm - 0.5mm);
                padding: ${margins.top}cm ${margins.right}cm ${margins.bottom}cm ${margins.left}cm;
                background: #ffffff;
            }
            .print-hf { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; min-height: 1.5rem; font-size: 0.72rem; line-height: 1.3; color: #6b7280; }
            .print-header { padding-bottom: 0.5rem; border-bottom: 1px solid #f3f4f6; margin-bottom: 0.75rem; }
            .print-footer { padding-top: 0.5rem; border-top: 1px solid #f3f4f6; margin-top: auto; }
            .print-prose { flex: 1 1 auto; font-size: 11pt; line-height: 1.6; color: #111827; word-break: break-word; }
            .print-prose h1 { font-size: 1.75rem; font-weight: 700; line-height: 1.25; margin: 0.9em 0 0.45em; letter-spacing: -0.02em; }
            .print-prose h2 { font-size: 1.35rem; font-weight: 600; line-height: 1.3; margin: 0.85em 0 0.4em; }
            .print-prose h3 { font-size: 1.1rem; font-weight: 600; line-height: 1.35; margin: 0.75em 0 0.35em; }
            .print-prose p { margin: 0.55em 0; }
            .print-prose ul { list-style: disc; padding-left: 1.4rem; margin: 0.5em 0; }
            .print-prose ol { list-style: decimal; padding-left: 1.4rem; margin: 0.5em 0; }
            .print-prose ul[data-type="taskList"] { list-style: none; padding-left: 0; }
            .print-prose ul[data-type="taskList"] li { display: flex; align-items: flex-start; gap: 0.5rem; margin: 0.3rem 0; }
            .print-prose blockquote { border-left: 3px solid #d1d5db; padding: 0.35rem 0 0.35rem 0.9rem; margin: 0.85em 0; color: #4b5563; font-style: italic; }
            .print-prose table { width: 100%; border-collapse: collapse; margin: 0.9em 0; table-layout: fixed; font-size: 0.92em; }
            .print-prose th, .print-prose td { border: 1px solid #d1d5db; padding: 0.5rem 0.65rem; vertical-align: top; text-align: left; }
            .print-prose th { background-color: #f3f4f6; font-weight: 600; }
            .print-prose a { color: #2563eb; text-decoration: underline; }
            .print-prose code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.88em; background-color: #f3f4f6; padding: 0.1em 0.35em; border-radius: 4px; }
            .print-prose hr[data-page-break="true"] { border: 0; break-after: page; page-break-after: always; margin: 0; }
            .print-prose img { max-width: 100%; height: auto; border-radius: 4px; margin: 0.6rem 0; }
        </style></head><body><div class="print-page">${headerHtml}<main id="doc-main" class="print-prose"></main>${footerHtml}</div></body></html>`);
		doc.close();
		document.querySelectorAll("link[rel=\"stylesheet\"]").forEach((link) => {
			const href = link.getAttribute("href") || "";
			if (/fonts\.(googleapis|bunny)\.com/i.test(href)) {
				const clone = doc.createElement("link");
				clone.rel = "stylesheet";
				clone.href = href;
				doc.head.appendChild(clone);
			}
		});
		doc.title = filename || "document";
		doc.body.style.fontFamily = editorFontFamily;
		doc.getElementById("doc-main")?.replaceChildren(doc.importNode(sanitizeDocumentFragment(getHTML()), true));
		const hdr = doc.querySelectorAll(".print-header span");
		if (hdr.length === 2) {
			hdr[0].textContent = headerLeft;
			hdr[1].textContent = headerRight;
		}
		const ftr = doc.querySelectorAll(".print-footer span");
		if (ftr.length === 3) {
			ftr[0].textContent = footerLeft;
			ftr[1].textContent = footerCenter;
			ftr[2].textContent = footerRight;
		}
		const win = iframe.contentWindow;
		let cleaned = false;
		const cleanup = () => {
			if (cleaned) return;
			cleaned = true;
			clearTimeout(fallbackTimer);
			iframe.remove();
		};
		const fallbackTimer = setTimeout(cleanup, 6e4);
		win?.addEventListener("afterprint", cleanup, { once: true });
		const imgs = Array.from(doc.images || []).filter((img) => !img.complete);
		const waitImages = imgs.length > 0 ? Promise.all(imgs.map((img) => new Promise((resolve) => {
			img.addEventListener("load", () => resolve(), { once: true });
			img.addEventListener("error", () => resolve(), { once: true });
		}))) : Promise.resolve();
		const waitFonts = doc.fonts?.ready || Promise.resolve();
		Promise.all([waitImages, waitFonts]).then(() => {
			setTimeout(() => {
				win?.focus();
				win?.print();
			}, 50);
		});
	}, [
		filename,
		footerCenter,
		footerLeft,
		footerRight,
		getHTML,
		headerLeft,
		headerRight,
		margins,
		orientation,
		pageFormat
	]);
	React$1.useImperativeHandle(ref, () => ({
		get editor() {
			return editorRef.current;
		},
		getHTML,
		getText,
		setContent,
		exportDocx,
		printPdf,
		setZoom,
		setFullscreen
	}), [
		exportDocx,
		getHTML,
		getText,
		printPdf,
		setContent,
		setFullscreen,
		setZoom
	]);
	const runCmd = (fn) => {
		const ed = editorRef.current;
		if (!ed || disabled || isReadonly) return;
		fn(ed);
		syncToolbar(ed);
	};
	const handleLink = () => {
		const ed = editorRef.current;
		if (!ed || disabled || isReadonly) return;
		const prev = String(ed.getAttributes("link")?.href || "");
		const url = window.prompt("Enter URL (leave empty to remove link):", prev);
		if (url === null) return;
		if (url.trim() === "") {
			ed.chain().focus().extendMarkRange("link").unsetLink().run();
			return;
		}
		if (!isSafeUrl(url, false)) {
			setStatusMessage("Unsafe URL rejected.");
			return;
		}
		ed.chain().focus().extendMarkRange("link").setLink({
			href: url.trim(),
			target: "_blank"
		}).run();
	};
	const handleInsertImageUrl = () => {
		const url = imageUrlInput.trim();
		if (!url || !isSafeUrl(url, true)) {
			setStatusMessage("Please provide a valid http(s) or image URL.");
			return;
		}
		editorRef.current?.chain().focus().setImage({ src: url }).run();
		setImageUrlInput("");
		setImageModalOpen(false);
	};
	const handleImageUploadFile = async (e) => {
		const file = e.currentTarget.files?.[0];
		e.currentTarget.value = "";
		if (!file) return;
		if (file.size > maxImageSize * 1024 * 1024) {
			setStatusMessage(`Image exceeds ${maxImageSize} MB limit.`);
			return;
		}
		setBusyAction("Uploading image...");
		try {
			let url = "";
			if (onImageUpload) url = await onImageUpload(file);
			else if (uploadUrl) {
				const formData = new FormData();
				formData.append(uploadField, file);
				const csrf = document.querySelector("meta[name=\"csrf-token\"]")?.getAttribute("content") || "";
				const res = await fetch(uploadUrl, {
					method: "POST",
					headers: {
						Accept: "application/json",
						...csrf ? { "X-CSRF-TOKEN": csrf } : {},
						...headers || {}
					},
					body: formData
				});
				const json = await res.json();
				if (!res.ok || !json?.url) throw new Error(json?.message || "Upload failed.");
				url = json.url;
			}
			if (!url || !isSafeUrl(url, true)) throw new Error("Invalid image URL returned.");
			editorRef.current?.chain().focus().setImage({
				src: url,
				alt: file.name
			}).run();
			setImageModalOpen(false);
			setStatusMessage("Image inserted.");
		} catch (err) {
			setStatusMessage(err instanceof Error ? err.message : "Image upload failed.");
		} finally {
			setBusyAction("");
		}
	};
	const handleDocxImport = async (e) => {
		const file = e.currentTarget.files?.[0];
		e.currentTarget.value = "";
		if (!file) return;
		setBusyAction("Importing DOCX...");
		try {
			const mammoth = await import("mammoth");
			const arrayBuffer = await file.arrayBuffer();
			const converter = mammoth.convertToHtml || mammoth.default?.convertToHtml;
			if (!converter) throw new Error("DOCX converter unavailable.");
			const result = await converter({ arrayBuffer });
			const temp = document.createElement("div");
			temp.replaceChildren(sanitizeDocumentFragment(result.value || ""));
			setContent(temp.innerHTML);
			setStatusMessage(`Imported ${file.name}`);
		} catch (err) {
			setStatusMessage(err instanceof Error ? err.message : "DOCX import failed.");
		} finally {
			setBusyAction("");
		}
	};
	const fmt = PAGE_MM[pageFormat] || PAGE_MM.A4;
	const paperW = orientation === "landscape" ? fmt.h : fmt.w;
	const paperH = orientation === "landscape" ? fmt.w : fmt.h;
	const resolvedHeight = typeof height === "number" ? `${height}px` : height;
	return /* @__PURE__ */ jsxs("div", {
		ref: rootRef,
		id,
		className: cn("vibe-doc-editor", fullscreen && "is-fullscreen", className),
		style: {
			height: resolvedHeight,
			...style
		},
		...rest,
		children: [
			name && /* @__PURE__ */ jsx("textarea", {
				name,
				value: syncedHtml,
				readOnly: true,
				className: "sr-only",
				tabIndex: -1,
				"aria-hidden": "true"
			}),
			!isReadonly && /* @__PURE__ */ jsxs("div", {
				className: "vibe-doc-toolbar",
				role: "toolbar",
				"aria-label": "Document formatting toolbar",
				children: [
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-toolbar-group",
						children: [/* @__PURE__ */ jsx("button", {
							type: "button",
							className: "vibe-doc-tool-btn",
							disabled,
							onClick: () => runCmd((ed) => ed.chain().focus().undo().run()),
							"aria-label": "Undo",
							title: "Undo",
							children: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "2",
								children: [/* @__PURE__ */ jsx("path", { d: "M9 14 4 9l5-5" }), /* @__PURE__ */ jsx("path", { d: "M4 9h10.5a5.5 5.5 0 0 1 0 11H11" })]
							})
						}), /* @__PURE__ */ jsx("button", {
							type: "button",
							className: "vibe-doc-tool-btn",
							disabled,
							onClick: () => runCmd((ed) => ed.chain().focus().redo().run()),
							"aria-label": "Redo",
							title: "Redo",
							children: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: "2",
								children: [/* @__PURE__ */ jsx("path", { d: "m15 14 5-5-5-5" }), /* @__PURE__ */ jsx("path", { d: "M20 9H9.5a5.5 5.5 0 0 0 0 11H13" })]
							})
						})]
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-toolbar-group",
						children: [
							/* @__PURE__ */ jsxs("select", {
								className: "vibe-doc-tool-select",
								"aria-label": "Text style",
								value: active.heading,
								disabled,
								onChange: (e) => {
									const val = e.currentTarget.value;
									runCmd((ed) => {
										if (val === "p") ed.chain().focus().setParagraph().run();
										else ed.chain().focus().toggleHeading({ level: Number(val) }).run();
									});
								},
								children: [
									/* @__PURE__ */ jsx("option", {
										value: "p",
										children: "Normal"
									}),
									/* @__PURE__ */ jsx("option", {
										value: "1",
										children: "Heading 1"
									}),
									/* @__PURE__ */ jsx("option", {
										value: "2",
										children: "Heading 2"
									}),
									/* @__PURE__ */ jsx("option", {
										value: "3",
										children: "Heading 3"
									})
								]
							}),
							/* @__PURE__ */ jsxs("select", {
								className: "vibe-doc-tool-select max-w-32",
								"aria-label": "Font family",
								value: active.font,
								disabled,
								onChange: (e) => {
									const font = e.currentTarget.value;
									runCmd((ed) => {
										if (!font) ed.chain().focus().unsetFontFamily().run();
										else ed.chain().focus().setFontFamily(font).run();
									});
								},
								children: [/* @__PURE__ */ jsx("option", {
									value: "",
									children: "Font"
								}), Object.entries(FONT_GROUPS).map(([group, fonts]) => /* @__PURE__ */ jsx("optgroup", {
									label: group,
									children: fonts.map((f) => /* @__PURE__ */ jsx("option", {
										value: f,
										children: f
									}, f))
								}, group))]
							}),
							/* @__PURE__ */ jsxs("select", {
								className: "vibe-doc-tool-select w-16",
								"aria-label": "Font size",
								value: active.size,
								disabled,
								onChange: (e) => {
									const sz = e.currentTarget.value;
									runCmd((ed) => {
										if (!sz) ed.chain().focus().unsetFontSize().run();
										else ed.chain().focus().setFontSize(sz).run();
									});
								},
								children: [/* @__PURE__ */ jsx("option", {
									value: "",
									children: "Size"
								}), FONT_SIZES.map((sz) => /* @__PURE__ */ jsx("option", {
									value: sz,
									children: sz
								}, sz))]
							})
						]
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-toolbar-group",
						children: [
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn font-bold", active.bold && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleBold().run()),
								"aria-label": "Bold",
								title: "Bold",
								children: "B"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn italic", active.italic && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleItalic().run()),
								"aria-label": "Italic",
								title: "Italic",
								children: "I"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn underline", active.underline && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleUnderline().run()),
								"aria-label": "Underline",
								title: "Underline",
								children: "U"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn line-through", active.strike && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleStrike().run()),
								"aria-label": "Strikethrough",
								title: "Strikethrough",
								children: "S"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.highlight && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleHighlight({ color: "#fef08a" }).run()),
								"aria-label": "Highlight",
								title: "Highlight",
								children: "H"
							}),
							/* @__PURE__ */ jsx("input", {
								type: "color",
								className: "size-6 rounded border border-border cursor-pointer bg-transparent p-0",
								disabled,
								"aria-label": "Text color",
								title: "Text color",
								onInput: (e) => {
									const color = e.currentTarget.value;
									runCmd((ed) => ed.chain().focus().setColor(color).run());
								}
							})
						]
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-toolbar-group",
						children: [
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.alignLeft && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().setTextAlign("left").run()),
								"aria-label": "Align left",
								title: "Align left",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: /* @__PURE__ */ jsx("path", { d: "M3 6h18M3 12h12M3 18h18" })
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.alignCenter && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().setTextAlign("center").run()),
								"aria-label": "Align center",
								title: "Align center",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: /* @__PURE__ */ jsx("path", { d: "M3 6h18M6 12h12M3 18h18" })
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.alignRight && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().setTextAlign("right").run()),
								"aria-label": "Align right",
								title: "Align right",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: /* @__PURE__ */ jsx("path", { d: "M3 6h18M9 12h12M3 18h18" })
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.bulletList && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleBulletList().run()),
								"aria-label": "Bullet list",
								title: "Bullet list",
								children: "•"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.orderedList && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleOrderedList().run()),
								"aria-label": "Numbered list",
								title: "Numbered list",
								children: "1."
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.taskList && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleTaskList().run()),
								"aria-label": "Task list",
								title: "Task list",
								children: "☑"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", active.blockquote && "is-active"),
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().toggleBlockquote().run()),
								"aria-label": "Blockquote",
								title: "Blockquote",
								children: "“"
							})
						]
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-toolbar-group",
						children: [
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								disabled,
								onClick: handleLink,
								"aria-label": "Insert link",
								title: "Insert link",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: [/* @__PURE__ */ jsx("path", { d: "M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" }), /* @__PURE__ */ jsx("path", { d: "M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" })]
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								disabled,
								onClick: () => setImageModalOpen((v) => !v),
								"aria-label": "Insert image",
								title: "Insert image",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: [
										/* @__PURE__ */ jsx("rect", {
											width: "18",
											height: "18",
											x: "3",
											y: "3",
											rx: "2"
										}),
										/* @__PURE__ */ jsx("circle", {
											cx: "9",
											cy: "9",
											r: "2"
										}),
										/* @__PURE__ */ jsx("path", { d: "m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" })
									]
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().insertTable({
									rows: 3,
									cols: 3,
									withHeaderRow: true
								}).run()),
								"aria-label": "Insert table",
								title: "Insert table",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: [/* @__PURE__ */ jsx("rect", {
										width: "18",
										height: "18",
										x: "3",
										y: "3",
										rx: "2"
									}), /* @__PURE__ */ jsx("path", { d: "M3 9h18M3 15h18M12 3v18" })]
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								disabled,
								onClick: () => runCmd((ed) => ed.chain().focus().setPageBreak().run()),
								"aria-label": "Page break",
								title: "Page break",
								children: "PB"
							})
						]
					}),
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-toolbar-group ml-auto",
						children: [
							allowImportDocx && /* @__PURE__ */ jsxs("label", {
								className: "vibe-doc-tool-btn cursor-pointer",
								title: "Import DOCX",
								children: [/* @__PURE__ */ jsx("span", { children: "Import" }), /* @__PURE__ */ jsx("input", {
									type: "file",
									accept: ".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document",
									className: "sr-only",
									disabled,
									onChange: (e) => void handleDocxImport(e)
								})]
							}),
							allowExportDocx && /* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								onClick: () => void exportDocx(),
								title: "Export DOCX",
								children: "DOCX"
							}),
							allowExportPdf && /* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								onClick: printPdf,
								title: "Export PDF / Print",
								children: "PDF"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", splitPreview && "is-active"),
								onClick: () => setSplitPreview((v) => !v),
								title: "Split preview",
								children: "Split"
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", settingsOpen && "is-active"),
								onClick: () => setSettingsOpen((v) => !v),
								"aria-label": "Document settings",
								title: "Document settings",
								children: /* @__PURE__ */ jsxs("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: [/* @__PURE__ */ jsx("circle", {
										cx: "12",
										cy: "12",
										r: "3"
									}), /* @__PURE__ */ jsx("path", { d: "M12 2v2m0 16v2m10-10h-2M4 12H2" })]
								})
							}),
							/* @__PURE__ */ jsx("button", {
								type: "button",
								className: cn("vibe-doc-tool-btn", fullscreen && "is-active"),
								"aria-pressed": fullscreen,
								onClick: () => setFullscreen(!fullscreen),
								"aria-label": "Toggle fullscreen",
								title: "Fullscreen",
								children: /* @__PURE__ */ jsx("svg", {
									className: "size-3.5",
									viewBox: "0 0 24 24",
									fill: "none",
									stroke: "currentColor",
									strokeWidth: "2",
									children: /* @__PURE__ */ jsx("path", { d: "M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3m8 0h3a2 2 0 0 0 2-2v-3" })
								})
							})
						]
					})
				]
			}),
			!isReadonly && imageModalOpen && /* @__PURE__ */ jsxs("div", {
				className: "flex flex-wrap items-center gap-2 px-3 py-2 border-b border-border bg-muted/30 text-xs",
				children: [
					(resolvedImageMode === "url" || resolvedImageMode === "both") && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("input", {
						type: "url",
						value: imageUrlInput,
						onChange: (e) => setImageUrlInput(e.currentTarget.value),
						placeholder: "https://example.com/image.png",
						className: "flex-1 min-w-48 h-8 rounded-md border border-border bg-background px-2.5 text-foreground",
						onKeyDown: (e) => {
							if (e.key === "Enter") {
								e.preventDefault();
								handleInsertImageUrl();
							}
						}
					}), /* @__PURE__ */ jsx("button", {
						type: "button",
						className: "h-8 px-3 rounded-md bg-secondary text-secondary-foreground font-medium cursor-pointer",
						onClick: handleInsertImageUrl,
						children: "Insert URL"
					})] }),
					(uploadUrl || onImageUpload) && (resolvedImageMode === "upload" || resolvedImageMode === "both") && /* @__PURE__ */ jsxs("label", {
						className: "h-8 px-3 inline-flex items-center rounded-md bg-primary text-primary-foreground font-medium cursor-pointer",
						children: [/* @__PURE__ */ jsx("span", { children: "Upload File" }), /* @__PURE__ */ jsx("input", {
							type: "file",
							accept: "image/*",
							className: "sr-only",
							onChange: (e) => void handleImageUploadFile(e)
						})]
					}),
					/* @__PURE__ */ jsx("button", {
						type: "button",
						className: "h-8 px-2 text-muted-foreground hover:text-foreground cursor-pointer",
						onClick: () => setImageModalOpen(false),
						children: "Cancel"
					})
				]
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "vibe-doc-workspace",
				children: [
					/* @__PURE__ */ jsx("div", {
						className: "vibe-doc-canvas-scroll scrollbar",
						children: /* @__PURE__ */ jsx("div", {
							className: "vibe-doc-zoom-wrap",
							style: { transform: `scale(${zoom / 100})` },
							children: /* @__PURE__ */ jsxs("div", {
								className: "vibe-doc-paper",
								style: {
									width: `${paperW}mm`,
									minHeight: `${paperH}mm`,
									padding: `${margins.top}cm ${margins.right}cm ${margins.bottom}cm ${margins.left}cm`
								},
								children: [
									(headerLeft || headerRight) && /* @__PURE__ */ jsxs("div", {
										className: "vibe-doc-header",
										children: [/* @__PURE__ */ jsx("span", { children: headerLeft }), /* @__PURE__ */ jsx("span", { children: headerRight })]
									}),
									/* @__PURE__ */ jsx("div", {
										ref: editorHostRef,
										className: "vibe-doc-content-host"
									}),
									(footerLeft || footerCenter || footerRight) && /* @__PURE__ */ jsxs("div", {
										className: "vibe-doc-footer",
										children: [
											/* @__PURE__ */ jsx("span", { children: footerLeft }),
											/* @__PURE__ */ jsx("span", { children: footerCenter }),
											/* @__PURE__ */ jsx("span", { children: footerRight })
										]
									})
								]
							})
						})
					}),
					splitPreview && /* @__PURE__ */ jsxs("div", {
						className: "vibe-doc-split-pane scrollbar",
						children: [/* @__PURE__ */ jsx("p", {
							className: "text-[11px] font-mono uppercase tracking-wider text-muted-foreground mb-3",
							children: "Preview"
						}), /* @__PURE__ */ jsx("div", {
							className: "bg-white text-[#111827] rounded border border-border shadow-sm p-6",
							children: /* @__PURE__ */ jsx("div", {
								ref: previewBodyRef,
								className: "vibe-doc-preview-body"
							})
						})]
					}),
					!isReadonly && settingsOpen && /* @__PURE__ */ jsxs("aside", {
						className: "vibe-doc-drawer",
						"aria-label": "Document settings",
						children: [/* @__PURE__ */ jsxs("div", {
							className: "flex items-center justify-between px-4 py-3 border-b border-border",
							children: [/* @__PURE__ */ jsx("h3", {
								className: "text-sm font-semibold text-foreground",
								children: "Document Settings"
							}), /* @__PURE__ */ jsx("button", {
								type: "button",
								className: "vibe-doc-tool-btn",
								onClick: () => setSettingsOpen(false),
								"aria-label": "Close settings",
								children: "×"
							})]
						}), /* @__PURE__ */ jsxs("div", {
							className: "flex-1 overflow-y-auto scrollbar p-4 space-y-4 text-xs",
							children: [
								/* @__PURE__ */ jsxs("label", {
									className: "block space-y-1",
									children: [/* @__PURE__ */ jsx("span", {
										className: "font-medium text-foreground",
										children: "Page Format"
									}), /* @__PURE__ */ jsx("select", {
										value: pageFormat,
										onChange: (e) => setPageFormat(e.currentTarget.value),
										className: "vibe-doc-tool-select w-full h-9",
										children: Object.entries(PAGE_MM).map(([code, meta]) => /* @__PURE__ */ jsx("option", {
											value: code,
											children: meta.label
										}, code))
									})]
								}),
								/* @__PURE__ */ jsxs("label", {
									className: "block space-y-1",
									children: [/* @__PURE__ */ jsx("span", {
										className: "font-medium text-foreground",
										children: "Orientation"
									}), /* @__PURE__ */ jsxs("select", {
										value: orientation,
										onChange: (e) => setOrientation(e.currentTarget.value),
										className: "vibe-doc-tool-select w-full h-9",
										children: [/* @__PURE__ */ jsx("option", {
											value: "portrait",
											children: "Portrait"
										}), /* @__PURE__ */ jsx("option", {
											value: "landscape",
											children: "Landscape"
										})]
									})]
								}),
								/* @__PURE__ */ jsxs("div", {
									className: "space-y-2",
									children: [/* @__PURE__ */ jsx("span", {
										className: "font-medium text-foreground block",
										children: "Margins (cm)"
									}), /* @__PURE__ */ jsx("div", {
										className: "grid grid-cols-2 gap-2",
										children: [
											"top",
											"bottom",
											"left",
											"right"
										].map((side) => /* @__PURE__ */ jsxs("label", {
											className: "space-y-1",
											children: [/* @__PURE__ */ jsx("span", {
												className: "text-muted-foreground capitalize",
												children: side
											}), /* @__PURE__ */ jsx("input", {
												type: "number",
												step: "0.1",
												min: "0",
												value: margins[side],
												onChange: (e) => setMargins((prev) => ({
													...prev,
													[side]: Number(e.currentTarget.value) || 0
												})),
												className: "vibe-doc-tool-select w-full"
											})]
										}, side))
									})]
								}),
								/* @__PURE__ */ jsxs("div", {
									className: "space-y-2 pt-2 border-t border-border/70",
									children: [
										/* @__PURE__ */ jsx("span", {
											className: "font-medium text-foreground block",
											children: "Header"
										}),
										/* @__PURE__ */ jsx("input", {
											type: "text",
											value: headerLeft,
											onChange: (e) => setHeaderLeft(e.currentTarget.value),
											placeholder: "Left header",
											className: "vibe-doc-tool-select w-full h-8"
										}),
										/* @__PURE__ */ jsx("input", {
											type: "text",
											value: headerRight,
											onChange: (e) => setHeaderRight(e.currentTarget.value),
											placeholder: "Right header",
											className: "vibe-doc-tool-select w-full h-8"
										})
									]
								}),
								/* @__PURE__ */ jsxs("div", {
									className: "space-y-2 pt-2 border-t border-border/70",
									children: [
										/* @__PURE__ */ jsx("span", {
											className: "font-medium text-foreground block",
											children: "Footer"
										}),
										/* @__PURE__ */ jsx("input", {
											type: "text",
											value: footerLeft,
											onChange: (e) => setFooterLeft(e.currentTarget.value),
											placeholder: "Left footer",
											className: "vibe-doc-tool-select w-full h-8"
										}),
										/* @__PURE__ */ jsx("input", {
											type: "text",
											value: footerCenter,
											onChange: (e) => setFooterCenter(e.currentTarget.value),
											placeholder: "Center footer",
											className: "vibe-doc-tool-select w-full h-8"
										}),
										/* @__PURE__ */ jsx("input", {
											type: "text",
											value: footerRight,
											onChange: (e) => setFooterRight(e.currentTarget.value),
											placeholder: "Right footer",
											className: "vibe-doc-tool-select w-full h-8"
										})
									]
								})
							]
						})]
					})
				]
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "vibe-doc-statusbar",
				children: [/* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-3 min-w-0",
					children: [
						/* @__PURE__ */ jsxs("span", {
							className: "font-mono uppercase",
							children: [
								pageFormat,
								" · ",
								orientation
							]
						}),
						/* @__PURE__ */ jsxs("span", { children: [
							wordCount,
							" words · ",
							charCount,
							" chars"
						] }),
						(busyAction || statusMessage) && /* @__PURE__ */ jsx("span", {
							className: "truncate text-foreground font-medium",
							children: busyAction || statusMessage
						})
					]
				}), /* @__PURE__ */ jsxs("div", {
					className: "flex items-center gap-1.5 shrink-0",
					children: [
						/* @__PURE__ */ jsx("button", {
							type: "button",
							className: "vibe-doc-tool-btn h-6 min-w-6",
							onClick: () => setZoom("-10"),
							"aria-label": "Zoom out",
							children: "−"
						}),
						/* @__PURE__ */ jsxs("button", {
							type: "button",
							className: "font-mono px-1.5 hover:text-foreground cursor-pointer",
							onClick: () => setZoom("reset"),
							children: [zoom, "%"]
						}),
						/* @__PURE__ */ jsx("button", {
							type: "button",
							className: "vibe-doc-tool-btn h-6 min-w-6",
							onClick: () => setZoom("+10"),
							"aria-label": "Zoom in",
							children: "+"
						})
					]
				})]
			})
		]
	});
}
//#endregion
export { DocumentEditor };
