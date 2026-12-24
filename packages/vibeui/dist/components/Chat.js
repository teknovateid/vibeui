'use client';
import { cn } from "../lib/cn.js";
import { Button } from "./Button.js";
import { Badge } from "./Badge.js";
import { Empty } from "./Empty.js";
import { useOptionalVibeToast } from "./Toast.js";
import { ChatBlockingContext } from "./ChatBlockingContext.js";
import { ImageLightbox } from "./Image.js";
import { Dropdown, DropdownItem, DropdownMenu, DropdownSeparator, DropdownTrigger } from "./Dropdown.js";
import { Avatar } from "./Avatar.js";
import { ChatConfirm } from "./ChatConfirm.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Chat.tsx
var CHAT_I18N = {
	en: {
		thread_label: "Conversation messages",
		typing: "Typing...",
		typing_named: ":name is typing...",
		edited: "Edited",
		reply_to: "Replying to :author",
		preview_image_aria: "Preview attachment :name",
		react_aria: "React with :emoji (:count)",
		retry_send: "Retry sending",
		actions_label: "Message actions",
		copy_action: "Copy message",
		edit_action: "Edit message",
		delete_action: "Delete message",
		more_actions: "More actions",
		buttons_label: "Quick actions",
		copied_toast: "Message copied to clipboard.",
		empty_title: "No messages yet",
		empty_desc: "Start the conversation by sending a message below.",
		status: {
			sending: "Sending...",
			sent: "Sent",
			delivered: "Delivered",
			read: "Read",
			error: "Failed to send"
		}
	},
	id: {
		thread_label: "Pesan percakapan",
		typing: "Sedang mengetik...",
		typing_named: ":name sedang mengetik...",
		edited: "Diedit",
		reply_to: "Membalas :author",
		preview_image_aria: "Pratinjau lampiran :name",
		react_aria: "Beri reaksi :emoji (:count)",
		retry_send: "Kirim ulang",
		actions_label: "Aksi pesan",
		copy_action: "Salin pesan",
		edit_action: "Edit pesan",
		delete_action: "Hapus pesan",
		more_actions: "Aksi lainnya",
		buttons_label: "Tombol aksi",
		copied_toast: "Pesan disalin ke clipboard.",
		empty_title: "Belum ada pesan",
		empty_desc: "Mulai percakapan dengan mengirim pesan di bawah.",
		status: {
			sending: "Mengirim...",
			sent: "Terkirim",
			delivered: "Diterima",
			read: "Dibaca",
			error: "Gagal mengirim"
		}
	}
};
function resolveChatI18n(locale) {
	return CHAT_I18N[typeof locale === "string" && locale.toLowerCase().startsWith("id") ? "id" : "en"];
}
function useResolvedLocale(explicitLocale, inheritedLocale) {
	const [detected, setDetected] = React$1.useState("en");
	React$1.useEffect(() => {
		if (explicitLocale || inheritedLocale) return;
		if (typeof document !== "undefined" && document.documentElement.lang?.toLowerCase().startsWith("id")) setDetected("id");
	}, [explicitLocale, inheritedLocale]);
	return explicitLocale || inheritedLocale || detected;
}
var ChatContext = React$1.createContext(null);
var IMAGE_EXT_RE = /\.(png|jpe?g|gif|webp|avif|svg)$/i;
var BOUNDED_HEIGHT_RE = /(?:^|\s)(?:[a-zA-Z0-9\-_:]+:)?!?(?:(?:max-)?h-(?!auto\b|fit\b|min\b|max\b)\S+|flex-1|grow)(?=\s|$)/;
var EMPTY_ATTACHMENTS = [];
var EMPTY_REACTIONS = [];
var EMPTY_ACTION_ITEMS = [];
function isImageAttachment(att) {
	const src = att.src || att.url || "";
	if (!src) return false;
	if ((att.type || att.mime || "").toLowerCase().startsWith("image/")) return true;
	return IMAGE_EXT_RE.test(att.name || "") || IMAGE_EXT_RE.test(src);
}
function formatFileExtension(att) {
	const name = att.name || "";
	const dotIdx = name.lastIndexOf(".");
	if (dotIdx > 0 && dotIdx < name.length - 1) return name.slice(dotIdx + 1, dotIdx + 5).toUpperCase();
	const mime = att.type || att.mime || "";
	if (mime.includes("/")) return (mime.split("/")[1] || "FILE").slice(0, 4).toUpperCase();
	return "FILE";
}
function normalizePosition(position) {
	return position === "end" || position === "right" || position === "outgoing" ? "end" : "start";
}
function resolveAvatarConfig(avatar, fallbackName) {
	if (!avatar) return { name: fallbackName };
	if (typeof avatar === "string") return {
		src: avatar,
		name: fallbackName
	};
	return {
		...avatar,
		name: avatar.name ?? fallbackName
	};
}
function getBubbleVariantClass(variant) {
	switch (variant) {
		case "primary": return "bg-primary text-primary-foreground shadow-2xs";
		case "secondary": return "bg-secondary text-secondary-foreground border border-border/50";
		case "soft": return "bg-primary/10 text-foreground border border-primary/20";
		case "bordered": return "bg-background text-foreground border border-border";
		case "minimal": return "vibe-chat-bubble-minimal bg-transparent text-foreground border border-transparent px-0 py-0.5 shadow-none";
		case "info": return "bg-info/15 text-foreground border border-info/25";
		case "success": return "bg-success/15 text-foreground border border-success/25";
		case "warning": return "bg-warning/15 text-foreground border border-warning/25";
		case "destructive":
		case "danger": return "bg-destructive/15 text-destructive border border-destructive/25";
		default: return "bg-card text-card-foreground border border-border shadow-2xs";
	}
}
var CHAT_COL_DEFAULT_WIDTH = "max-w-[85%] sm:max-w-[75%]";
function splitChatBubbleClasses(className) {
	const col = [];
	const row = [];
	const bubble = [];
	for (const token of (className ?? "").trim().split(/\s+/).filter(Boolean)) {
		const base = token.replace(/^(?:[a-z0-9-]+:)+/i, "").replace(/^!+/, "");
		if (/^(?:max-w-|min-w-|w-)/.test(base)) col.push(token);
		else if (/^-?(?:m|mx|my|mt|mr|mb|ml|ms|me)-/.test(base)) row.push(token);
		else bubble.push(token);
	}
	const hasCustomMaxWidth = col.some((token) => token.replace(/^(?:[a-z0-9-]+:)+/i, "").replace(/^!+/, "").startsWith("max-w-"));
	return {
		rowClassName: row.join(" "),
		colClassName: cn(!hasCustomMaxWidth && CHAT_COL_DEFAULT_WIDTH, col.join(" ")),
		bubbleClassName: bubble.join(" ")
	};
}
function extractPlainText(node) {
	if (node === null || node === void 0 || typeof node === "boolean") return "";
	if (typeof node === "string" || typeof node === "number") return String(node);
	if (Array.isArray(node)) return node.map(extractPlainText).join("");
	if (React$1.isValidElement(node)) return extractPlainText(node.props.children);
	return "";
}
function isSafeHref(url) {
	const trimmed = url.trim();
	if (trimmed.startsWith("/")) return !trimmed.startsWith("//");
	return /^https?:\/\//i.test(trimmed) || /^mailto:/i.test(trimmed);
}
var INLINE_TOKEN_RE = /(\*\*[^*\n]+\*\*|\*[^*\n]+\*|`[^`\n]+`|\[[^\]]+\]\([^)\s]+\))/g;
function renderSafeInline(text, keyPrefix) {
	const parts = [];
	let lastIdx = 0;
	INLINE_TOKEN_RE.lastIndex = 0;
	let match;
	let seq = 0;
	while ((match = INLINE_TOKEN_RE.exec(text)) !== null) {
		if (match.index > lastIdx) parts.push(text.slice(lastIdx, match.index));
		const token = match[0];
		const k = `${keyPrefix}-${seq++}`;
		if (token.startsWith("**") && token.endsWith("**")) parts.push(/* @__PURE__ */ jsx("strong", { children: token.slice(2, -2) }, k));
		else if (token.startsWith("*") && token.endsWith("*")) parts.push(/* @__PURE__ */ jsx("em", { children: token.slice(1, -1) }, k));
		else if (token.startsWith("`") && token.endsWith("`")) parts.push(/* @__PURE__ */ jsx("code", { children: token.slice(1, -1) }, k));
		else if (token.startsWith("[")) {
			const closeBracket = token.indexOf("](");
			const label = token.slice(1, closeBracket);
			const href = token.slice(closeBracket + 2, -1);
			if (isSafeHref(href)) {
				const external = /^https?:\/\//i.test(href);
				parts.push(/* @__PURE__ */ jsx("a", {
					href,
					target: external ? "_blank" : void 0,
					rel: external ? "noopener noreferrer" : void 0,
					children: label
				}, k));
			} else parts.push(label);
		}
		lastIdx = match.index + token.length;
	}
	if (lastIdx < text.length) parts.push(text.slice(lastIdx));
	return parts;
}
function renderRichText(raw) {
	const lines = raw.replace(/\r\n?/g, "\n").trim().split("\n");
	const blocks = [];
	let listType = null;
	let listItems = [];
	let paraLines = [];
	const flushList = () => {
		if (!listType || listItems.length === 0) return;
		const key = `list-${blocks.length}`;
		if (listType === "ul") blocks.push(/* @__PURE__ */ jsx("ul", { children: listItems }, key));
		else blocks.push(/* @__PURE__ */ jsx("ol", { children: listItems }, key));
		listType = null;
		listItems = [];
	};
	const flushPara = () => {
		if (paraLines.length === 0) return;
		const key = `p-${blocks.length}`;
		blocks.push(/* @__PURE__ */ jsx("p", { children: paraLines.map((line, i) => /* @__PURE__ */ jsxs(React$1.Fragment, { children: [i > 0 ? /* @__PURE__ */ jsx("br", {}) : null, renderSafeInline(line, `${key}-${i}`)] }, i)) }, key));
		paraLines = [];
	};
	for (let i = 0; i < lines.length; i += 1) {
		const line = lines[i].trim();
		if (line === "") {
			flushPara();
			flushList();
			continue;
		}
		const ulMatch = /^[-*•]\s+(.+)$/.exec(line);
		if (ulMatch) {
			flushPara();
			if (listType === "ol") flushList();
			listType = "ul";
			listItems.push(/* @__PURE__ */ jsx("li", { children: renderSafeInline(ulMatch[1], `ul-${i}`) }, `li-${i}`));
			continue;
		}
		const olMatch = /^\d+[.)]\s+(.+)$/.exec(line);
		if (olMatch) {
			flushPara();
			if (listType === "ul") flushList();
			listType = "ol";
			listItems.push(/* @__PURE__ */ jsx("li", { children: renderSafeInline(olMatch[1], `ol-${i}`) }, `li-${i}`));
			continue;
		}
		flushList();
		paraLines.push(line);
	}
	flushPara();
	flushList();
	return blocks;
}
function renderChatIcon(icon, className = "size-3.5 shrink-0") {
	if (!icon) return null;
	if (typeof icon !== "string") return icon;
	const svgProps = {
		className,
		"aria-hidden": true,
		viewBox: "0 0 24 24",
		fill: "none",
		stroke: "currentColor",
		strokeWidth: 2,
		strokeLinecap: "round",
		strokeLinejoin: "round"
	};
	switch (icon.toLowerCase()) {
		case "check": return /* @__PURE__ */ jsx("svg", {
			...svgProps,
			children: /* @__PURE__ */ jsx("path", { d: "M20 6 9 17l-5-5" })
		});
		case "x":
		case "close": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M18 6 6 18" }), /* @__PURE__ */ jsx("path", { d: "m6 6 12 12" })]
		});
		case "refresh":
		case "regenerate":
		case "retry": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [
				/* @__PURE__ */ jsx("path", { d: "M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" }),
				/* @__PURE__ */ jsx("path", { d: "M21 3v5h-5" }),
				/* @__PURE__ */ jsx("path", { d: "M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" }),
				/* @__PURE__ */ jsx("path", { d: "M8 16H3v5" })
			]
		});
		case "sparkles":
		case "ai": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [
				/* @__PURE__ */ jsx("path", { d: "M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z" }),
				/* @__PURE__ */ jsx("path", { d: "M20 3v4" }),
				/* @__PURE__ */ jsx("path", { d: "M22 5h-4" })
			]
		});
		case "pin": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M12 17v5" }), /* @__PURE__ */ jsx("path", { d: "M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z" })]
		});
		case "copy": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("rect", {
				width: "14",
				height: "14",
				x: "8",
				y: "8",
				rx: "2",
				ry: "2"
			}), /* @__PURE__ */ jsx("path", { d: "M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" })]
		});
		case "edit":
		case "pencil": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" }), /* @__PURE__ */ jsx("path", { d: "m15 5 4 4" })]
		});
		case "trash":
		case "delete": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [
				/* @__PURE__ */ jsx("path", { d: "M3 6h18" }),
				/* @__PURE__ */ jsx("path", { d: "M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" }),
				/* @__PURE__ */ jsx("path", { d: "M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" }),
				/* @__PURE__ */ jsx("line", {
					x1: "10",
					x2: "10",
					y1: "11",
					y2: "17"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "14",
					x2: "14",
					y1: "11",
					y2: "17"
				})
			]
		});
		case "external": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [
				/* @__PURE__ */ jsx("path", { d: "M15 3h6v6" }),
				/* @__PURE__ */ jsx("path", { d: "M10 14 21 3" }),
				/* @__PURE__ */ jsx("path", { d: "M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" })
			]
		});
		case "plus": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M5 12h14" }), /* @__PURE__ */ jsx("path", { d: "M12 5v14" })]
		});
		case "more":
		case "dots": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [
				/* @__PURE__ */ jsx("circle", {
					cx: "12",
					cy: "12",
					r: "1"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "19",
					cy: "12",
					r: "1"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "5",
					cy: "12",
					r: "1"
				})
			]
		});
		case "chevron-down": return /* @__PURE__ */ jsx("svg", {
			...svgProps,
			children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
		});
		case "thumbs-up": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M7 10v12" }), /* @__PURE__ */ jsx("path", { d: "M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" })]
		});
		case "thumbs-down": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M17 14V2" }), /* @__PURE__ */ jsx("path", { d: "M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" })]
		});
		case "send": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [/* @__PURE__ */ jsx("path", { d: "M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z" }), /* @__PURE__ */ jsx("path", { d: "m21.854 2.147-10.94 10.939" })]
		});
		case "shield": return /* @__PURE__ */ jsx("svg", {
			...svgProps,
			children: /* @__PURE__ */ jsx("path", { d: "M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" })
		});
		case "sliders": return /* @__PURE__ */ jsxs("svg", {
			...svgProps,
			children: [
				/* @__PURE__ */ jsx("line", {
					x1: "21",
					x2: "14",
					y1: "4",
					y2: "4"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "10",
					x2: "3",
					y1: "4",
					y2: "4"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "21",
					x2: "12",
					y1: "12",
					y2: "12"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "8",
					x2: "3",
					y1: "12",
					y2: "12"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "21",
					x2: "16",
					y1: "20",
					y2: "20"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "12",
					x2: "3",
					y1: "20",
					y2: "20"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "14",
					x2: "14",
					y1: "2",
					y2: "6"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "8",
					x2: "8",
					y1: "10",
					y2: "14"
				}),
				/* @__PURE__ */ jsx("line", {
					x1: "16",
					x2: "16",
					y1: "18",
					y2: "22"
				})
			]
		});
		default: return null;
	}
}
function normalizeActionVariant(raw) {
	switch (raw) {
		case "outline":
		case "default": return "secondary";
		case "danger": return "destructive";
		case "primary":
		case "secondary":
		case "ghost":
		case "surface":
		case "destructive":
		case "success":
		case "warning":
		case "info":
		case "link": return raw;
		default: return "secondary";
	}
}
function slugifyAction(label) {
	return (label || "action").toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "") || "action";
}
function getChatHeaderVariantClass(variant = "default", isFramed = true) {
	switch (variant) {
		case "transparent": return "border-b-0 bg-transparent";
		case "floating": return isFramed ? "vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-card/85 backdrop-blur-md shadow-md shadow-black/15" : "vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-background/85 backdrop-blur-md shadow-md shadow-black/15";
		case "glass": return "border-b border-border/50 bg-background/55 backdrop-blur-md";
		case "muted": return "border-b border-border/75 bg-muted/40";
		default: return "border-b border-border/80 bg-muted/25";
	}
}
function getChatFooterVariantClass(variant = "default", isFramed = true) {
	switch (variant) {
		case "transparent": return "border-t-0 bg-transparent";
		case "floating": return isFramed ? "border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent" : "border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent";
		case "glass": return "border-t border-border/50 bg-background/55 backdrop-blur-md";
		case "muted": return "border-t border-border/75 bg-muted/30";
		default: return "border-t border-border/80 bg-background/60";
	}
}
function getChatAlignClass(align = "split") {
	return align === "left" ? "vibe-chat-left" : align === "right" ? "vibe-chat-right" : "vibe-chat-split";
}
function getChatGapClass(gap = "md") {
	return gap === "sm" ? "gap-2" : gap === "lg" ? "gap-5" : "gap-3.5";
}
/**
* Conversation container orchestrating thread alignment, fullHeight scrolling, auto-scroll, surface framing, and empty state.
*/
var Chat = React$1.forwardRef(function Chat({ align = "split", gap = "md", autoScroll = false, fullHeight = false, variant, size, tail, surface = null, headerVariant = "default", composerVariant = "default", footerVariant = "default", locale, label, emptyTitle, emptyDescription, emptyState, header, composer, footer, className, logClassName, children, id, ...props }, ref) {
	const generatedId = React$1.useId().replace(/:/g, "");
	const chatId = id ?? `vibe-chat-${generatedId}`;
	const resolvedLocale = useResolvedLocale(locale);
	const i18n = resolveChatI18n(resolvedLocale);
	const rootRef = React$1.useRef(null);
	const logRef = React$1.useRef(null);
	const [logEl, setLogEl] = React$1.useState(null);
	const [isReady, setIsReady] = React$1.useState(false);
	const isNearBottomRef = React$1.useRef(true);
	React$1.useEffect(() => {
		if (typeof requestAnimationFrame !== "function") {
			setIsReady(true);
			return;
		}
		let raf2 = 0;
		const raf1 = requestAnimationFrame(() => {
			raf2 = requestAnimationFrame(() => {
				setIsReady(true);
			});
		});
		return () => {
			cancelAnimationFrame(raf1);
			if (raf2) cancelAnimationFrame(raf2);
		};
	}, []);
	const registerLogEl = React$1.useCallback((node) => {
		logRef.current = node;
		setLogEl((prev) => prev === node ? prev : node);
	}, []);
	const hasHeader = Boolean(header);
	const hasComposer = Boolean(composer);
	const hasFooter = Boolean(footer);
	const childArray = React$1.Children.toArray(children);
	const hasChildren = childArray.length > 0;
	const hasComposedParts = childArray.some((child) => React$1.isValidElement(child) && (child.type === ChatHeader || child.type === ChatContent || child.type === ChatFooter));
	const isFramed = surface === null ? Boolean(hasHeader || hasComposer || hasFooter || hasComposedParts) : Boolean(surface);
	const hasBoundedHeight = Boolean(fullHeight) || typeof className === "string" && BOUNDED_HEIGHT_RE.test(className);
	const useFlexShell = isFramed || fullHeight || hasBoundedHeight || hasComposedParts;
	const alignClass = getChatAlignClass(align);
	const gapClass = getChatGapClass(gap);
	const headerVariantClass = getChatHeaderVariantClass(headerVariant, isFramed);
	const composerVariantClass = getChatFooterVariantClass(composerVariant, isFramed);
	const footerVariantClass = footerVariant === "transparent" ? "border-t-0 bg-transparent" : footerVariant === "floating" ? isFramed ? "vibe-chat-footer-floating absolute inset-x-0 bottom-0 z-20 border-t-0 pt-6 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent" : "vibe-chat-footer-floating absolute inset-x-0 bottom-0 z-20 border-t-0 pt-6 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent" : footerVariant === "glass" ? "border-t border-border/50 bg-background/55 backdrop-blur-md" : footerVariant === "muted" ? "border-t border-border/75 bg-muted/35" : "border-t border-border/80 bg-muted/20";
	const scrollLogToBottom = React$1.useCallback((smooth = true) => {
		const el = logRef.current;
		if (!el) return;
		const reduced = typeof window !== "undefined" && typeof window.matchMedia === "function" && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		if (typeof el.scrollTo === "function") el.scrollTo({
			top: el.scrollHeight,
			behavior: !smooth || reduced ? "auto" : "smooth"
		});
		else el.scrollTop = el.scrollHeight;
	}, []);
	React$1.useEffect(() => {
		const el = logEl;
		if (!autoScroll || !el) return;
		const onScroll = () => {
			const distanceFromBottom = el.scrollHeight - el.scrollTop - el.clientHeight;
			isNearBottomRef.current = distanceFromBottom <= 120;
		};
		const onMediaLoad = (event) => {
			const tag = event.target?.tagName;
			if ((tag === "IMG" || tag === "VIDEO") && isNearBottomRef.current) scrollLogToBottom(true);
		};
		el.addEventListener("scroll", onScroll, { passive: true });
		el.addEventListener("load", onMediaLoad, true);
		const onDetailsToggle = () => {
			if (isNearBottomRef.current) scrollLogToBottom(false);
		};
		el.addEventListener("toggle", onDetailsToggle, true);
		let ro = null;
		if (typeof ResizeObserver !== "undefined") {
			ro = new ResizeObserver(() => {
				if (isNearBottomRef.current) scrollLogToBottom(false);
			});
			ro.observe(el);
		}
		return () => {
			el.removeEventListener("scroll", onScroll);
			el.removeEventListener("load", onMediaLoad, true);
			el.removeEventListener("toggle", onDetailsToggle, true);
			ro?.disconnect();
		};
	}, [
		autoScroll,
		logEl,
		scrollLogToBottom
	]);
	const prevLastElRef = React$1.useRef(null);
	const notifyContentChange = React$1.useCallback(() => {
		const el = logRef.current;
		const lastEl = el?.lastElementChild ?? null;
		if (!autoScroll || !el || !lastEl) {
			prevLastElRef.current = lastEl;
			return;
		}
		const isInitialOrNewLast = lastEl !== prevLastElRef.current;
		prevLastElRef.current = lastEl;
		if (!isInitialOrNewLast) return;
		const hasOutgoingAddition = Boolean(lastEl.classList.contains("vibe-chat-row-end") || lastEl.querySelector?.(".vibe-chat-row-end"));
		if (isNearBottomRef.current || hasOutgoingAddition) scrollLogToBottom(true);
	}, [autoScroll, scrollLogToBottom]);
	React$1.useEffect(() => {
		if (!hasComposedParts && hasChildren) notifyContentChange();
		else if (!hasComposedParts && !hasChildren) prevLastElRef.current = null;
	}, [
		children,
		hasChildren,
		hasComposedParts,
		notifyContentChange
	]);
	const jumpToMessage = React$1.useCallback((targetId) => {
		if (typeof document === "undefined" || !targetId) return;
		const escaped = typeof CSS !== "undefined" && typeof CSS.escape === "function" ? CSS.escape(targetId) : targetId.replace(/([^a-zA-Z0-9_-])/g, "\\$1");
		const target = rootRef.current?.querySelector(`#${escaped}`) ?? document.getElementById(targetId);
		if (!target) return;
		const reduced = typeof window !== "undefined" && typeof window.matchMedia === "function" && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		if (typeof target.scrollIntoView === "function") target.scrollIntoView({
			behavior: reduced ? "auto" : "smooth",
			block: "center"
		});
		const bubbleEl = target.querySelector(".vibe-chat-bubble") ?? target;
		bubbleEl.classList.add("vibe-chat-reply-highlight");
		setTimeout(() => {
			bubbleEl.classList.remove("vibe-chat-reply-highlight");
		}, 1400);
	}, []);
	const ctxValue = React$1.useMemo(() => ({
		align,
		gap,
		variant,
		size,
		tail,
		surface: isFramed,
		headerVariant,
		composerVariant,
		footerVariant,
		label,
		emptyTitle,
		emptyDescription,
		autoScroll,
		locale: resolvedLocale,
		registerLogEl,
		notifyContentChange,
		jumpToMessage
	}), [
		align,
		gap,
		variant,
		size,
		tail,
		isFramed,
		headerVariant,
		composerVariant,
		footerVariant,
		label,
		emptyTitle,
		emptyDescription,
		autoScroll,
		resolvedLocale,
		registerLogEl,
		notifyContentChange,
		jumpToMessage
	]);
	React$1.useEffect(() => {
		const root = rootRef.current;
		if (!root) return;
		const syncFloatingInsets = () => {
			const directChildren = Array.from(root.children);
			const floatHdr = directChildren.find((el) => el instanceof HTMLElement && el.classList.contains("vibe-chat-header-floating"));
			const floatFtr = directChildren.find((el) => el instanceof HTMLElement && (el.classList.contains("vibe-chat-footer-floating") || el.classList.contains("vibe-chat-composer-floating")));
			if (floatHdr) {
				const topH = floatHdr.offsetHeight || 60;
				root.style.setProperty("--vibe-chat-floating-top", `${Math.ceil(topH + 24)}px`);
			} else root.style.removeProperty("--vibe-chat-floating-top");
			if (floatFtr) {
				const botH = floatFtr.offsetHeight || 156;
				root.style.setProperty("--vibe-chat-floating-bottom", `${Math.ceil(botH + 12)}px`);
			} else root.style.removeProperty("--vibe-chat-floating-bottom");
		};
		syncFloatingInsets();
		const tracked = Array.from(root.children).filter((el) => el instanceof HTMLElement && (el.classList.contains("vibe-chat-header") || el.classList.contains("vibe-chat-footer") || el.classList.contains("vibe-chat-composer")));
		let ro = null;
		if (typeof ResizeObserver !== "undefined") {
			ro = new ResizeObserver(() => syncFloatingInsets());
			tracked.forEach((el) => ro?.observe(el));
		}
		let mo = null;
		if (typeof MutationObserver !== "undefined") {
			mo = new MutationObserver(() => syncFloatingInsets());
			tracked.forEach((el) => mo?.observe(el, {
				attributes: true,
				attributeFilter: ["class"]
			}));
		}
		return () => {
			ro?.disconnect();
			mo?.disconnect();
		};
	}, [
		headerVariant,
		composerVariant,
		footerVariant,
		children
	]);
	const blockingEntriesRef = React$1.useRef(/* @__PURE__ */ new Map());
	const [blockingState, setBlockingState] = React$1.useState({
		isLocked: false,
		lockMessage: ""
	});
	const syncBlockingState = React$1.useCallback(() => {
		const first = blockingEntriesRef.current.values().next().value;
		const nextLocked = blockingEntriesRef.current.size > 0;
		const nextMsg = first?.message || "";
		setBlockingState((prev) => prev.isLocked === nextLocked && prev.lockMessage === nextMsg ? prev : {
			isLocked: nextLocked,
			lockMessage: nextMsg
		});
	}, []);
	const registerBlocking = React$1.useCallback((confirmId, message, element) => {
		const existing = blockingEntriesRef.current.get(confirmId);
		if (existing && existing.message === message && existing.element === element) return;
		blockingEntriesRef.current.set(confirmId, {
			message,
			element
		});
		syncBlockingState();
	}, [syncBlockingState]);
	const unregisterBlocking = React$1.useCallback((confirmId) => {
		if (!blockingEntriesRef.current.has(confirmId)) return;
		blockingEntriesRef.current.delete(confirmId);
		syncBlockingState();
	}, [syncBlockingState]);
	const jumpToBlocking = React$1.useCallback(() => {
		const first = blockingEntriesRef.current.entries().next().value;
		if (!first) return;
		const target = first[1].element ?? document.getElementById(first[0]);
		if (!target) return;
		const reduced = typeof window !== "undefined" && typeof window.matchMedia === "function" && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		if (typeof target.scrollIntoView === "function") target.scrollIntoView({
			behavior: reduced ? "auto" : "smooth",
			block: "center"
		});
		const focusable = target.querySelector("button:not([disabled]), input:not([disabled]), textarea:not([disabled]), summary");
		if (focusable) focusable.focus({ preventScroll: true });
		else {
			if (!target.hasAttribute("tabindex")) target.setAttribute("tabindex", "-1");
			target.focus({ preventScroll: true });
		}
	}, []);
	const notifyConfirmResize = React$1.useCallback(() => {
		if (autoScroll && isNearBottomRef.current) scrollLogToBottom(false);
	}, [autoScroll, scrollLogToBottom]);
	const blockingCtxValue = React$1.useMemo(() => ({
		isLocked: blockingState.isLocked,
		lockMessage: blockingState.lockMessage,
		locale: resolvedLocale,
		registerBlocking,
		unregisterBlocking,
		jumpToBlocking,
		notifyConfirmResize
	}), [
		blockingState.isLocked,
		blockingState.lockMessage,
		resolvedLocale,
		registerBlocking,
		unregisterBlocking,
		jumpToBlocking,
		notifyConfirmResize
	]);
	const setRefs = React$1.useCallback((node) => {
		rootRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref]);
	return /* @__PURE__ */ jsx(ChatContext.Provider, {
		value: ctxValue,
		children: /* @__PURE__ */ jsx(ChatBlockingContext.Provider, {
			value: blockingCtxValue,
			children: /* @__PURE__ */ jsxs("div", {
				ref: setRefs,
				id: chatId,
				className: cn("vibe-chat relative w-full", isReady && "vibe-chat-ready", useFlexShell && "flex flex-col", fullHeight && "vibe-chat-full-height h-full min-h-0", hasBoundedHeight && !fullHeight && "vibe-chat-bounded min-h-0", isFramed && "vibe-chat-surface border border-border bg-card text-card-foreground shadow-2xs overflow-visible", className),
				...props,
				children: [
					hasHeader ? /* @__PURE__ */ jsx("div", {
						className: cn("vibe-chat-header shrink-0 flex items-center justify-between gap-3", headerVariant === "floating" ? "px-3.5 py-2.5" : cn("px-4 py-3", isFramed && "rounded-t-[inherit]"), headerVariantClass),
						children: header
					}) : null,
					hasComposedParts ? children : /* @__PURE__ */ jsx("div", {
						ref: registerLogEl,
						role: "log",
						"aria-live": "polite",
						"aria-relevant": "additions text",
						"aria-label": label ?? i18n.thread_label,
						className: cn("vibe-chat-log flex flex-col", alignClass, gapClass, useFlexShell && "flex-1 min-h-0", isFramed ? cn("p-4 overflow-y-auto overflow-x-hidden scrollbar", !hasHeader && "rounded-t-[inherit]", !hasComposer && !hasFooter && "rounded-b-[inherit]") : useFlexShell ? "overflow-y-auto overflow-x-hidden scrollbar" : void 0, logClassName),
						children: hasChildren ? children : emptyState ? emptyState : /* @__PURE__ */ jsx(Empty, {
							variant: "dashed",
							size: "sm",
							title: emptyTitle ?? i18n.empty_title,
							description: emptyDescription ?? i18n.empty_desc
						})
					}),
					hasComposer ? /* @__PURE__ */ jsx("div", {
						className: cn("vibe-chat-composer z-20 shrink-0 p-3 sm:p-4", composerVariant === "floating" ? "vibe-chat-composer-floating absolute inset-x-0 bottom-0" : "relative", composerVariantClass, isFramed && !hasFooter && "rounded-b-[inherit]"),
						children: composer
					}) : null,
					hasFooter ? /* @__PURE__ */ jsx("div", {
						className: cn("vibe-chat-footer shrink-0 px-4 py-2.5 text-xs text-muted-foreground", footerVariantClass, isFramed && "rounded-b-[inherit]"),
						children: footer
					}) : null
				]
			})
		})
	});
});
Chat.displayName = "Chat";
/**
* Top bar inside composed Chat shell (equivalent to Blade <vibe:chat.header>).
*/
var ChatHeader = React$1.forwardRef(function ChatHeader({ variant, className, children, ...props }, ref) {
	const ctx = React$1.useContext(ChatContext);
	const resolvedVariant = variant ?? ctx?.headerVariant ?? "default";
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-chat-header shrink-0 flex items-center justify-between gap-3", resolvedVariant === "floating" ? "px-3.5 py-2.5" : "px-4 py-3 first:rounded-t-[inherit]", getChatHeaderVariantClass(resolvedVariant, ctx?.surface !== false), className),
		...props,
		children
	});
});
ChatHeader.displayName = "ChatHeader";
/**
* Scrollable conversation log inside composed Chat shell (equivalent to Blade <vibe:chat.content>).
*/
var ChatContent = React$1.forwardRef(function ChatContent({ align, gap, label, emptyTitle, emptyDescription, emptyState, locale, className, children, ...props }, ref) {
	const ctx = React$1.useContext(ChatContext);
	const i18n = resolveChatI18n(useResolvedLocale(locale, ctx?.locale));
	const resolvedAlign = align ?? ctx?.align ?? "split";
	const resolvedGap = gap ?? ctx?.gap ?? "md";
	const paddingClass = ctx?.surface === false ? "p-0" : "p-4";
	const hasChildren = React$1.Children.count(children) > 0;
	const registerLogEl = ctx?.registerLogEl;
	const notifyContentChange = ctx?.notifyContentChange;
	const setMergedRef = React$1.useCallback((node) => {
		registerLogEl?.(node);
		if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	}, [ref, registerLogEl]);
	React$1.useEffect(() => {
		if (hasChildren) notifyContentChange?.();
	}, [
		children,
		hasChildren,
		notifyContentChange
	]);
	const childContent = hasChildren ? children : emptyState ? emptyState : /* @__PURE__ */ jsx(Empty, {
		variant: "dashed",
		size: "sm",
		title: emptyTitle ?? ctx?.emptyTitle ?? i18n.empty_title,
		description: emptyDescription ?? ctx?.emptyDescription ?? i18n.empty_desc
	});
	const wrappedChildren = ctx && align !== void 0 && align !== ctx.align ? /* @__PURE__ */ jsx(ChatContext.Provider, {
		value: {
			...ctx,
			align: resolvedAlign
		},
		children: childContent
	}) : childContent;
	return /* @__PURE__ */ jsx("div", {
		ref: setMergedRef,
		role: "log",
		"aria-live": "polite",
		"aria-relevant": "additions text",
		"aria-label": label ?? ctx?.label ?? i18n.thread_label,
		className: cn("vibe-chat-content vibe-chat-log flex-1 min-h-0 flex flex-col overflow-y-auto overflow-x-hidden scrollbar first:rounded-t-[inherit] last:rounded-b-[inherit]", getChatAlignClass(resolvedAlign), getChatGapClass(resolvedGap), paddingClass, className),
		...props,
		children: wrappedChildren
	});
});
ChatContent.displayName = "ChatContent";
/**
* Bottom composer/note dock inside composed Chat shell (equivalent to Blade <vibe:chat.footer>).
*/
var ChatFooter = React$1.forwardRef(function ChatFooter({ variant, className, children, ...props }, ref) {
	const ctx = React$1.useContext(ChatContext);
	const resolvedVariant = variant ?? ctx?.footerVariant ?? ctx?.composerVariant ?? "default";
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-chat-footer z-20 shrink-0 px-3 py-3 sm:px-4 flex flex-col gap-2 last:rounded-b-[inherit]", resolvedVariant === "floating" ? "vibe-chat-footer-floating absolute inset-x-0 bottom-0" : "relative", getChatFooterVariantClass(resolvedVariant, ctx?.surface !== false), className),
		...props,
		children
	});
});
ChatFooter.displayName = "ChatFooter";
var ReplyArrowIcon = ({ className = "size-3 shrink-0 opacity-70" }) => /* @__PURE__ */ jsxs("svg", {
	className,
	"aria-hidden": "true",
	viewBox: "0 0 24 24",
	fill: "none",
	stroke: "currentColor",
	strokeWidth: 2,
	strokeLinecap: "round",
	strokeLinejoin: "round",
	children: [/* @__PURE__ */ jsx("polyline", { points: "9 17 4 12 9 7" }), /* @__PURE__ */ jsx("path", { d: "M20 18v-2a4 4 0 0 0-4-4H4" })]
});
/**
* Individual message bubble supporting avatars, grouped stacks, redesigned replies,
* size-16 attachments, extras, persistent status, action layouts, and dynamic AI buttons.
*/
var ChatBubble = React$1.forwardRef(function ChatBubble({ id, position = "start", variant, size, tail, grouped = false, avatar, avatarSize = "sm", showAvatar = true, avatarSlot, name, role, time, edited = false, status = null, errorMessage, showStatusLabel = true, rich = false, preserveWhitespace = false, reply = null, replyStyle = "inset", replySlot, onReplyClick, attachments = EMPTY_ATTACHMENTS, lightbox = true, attachmentsSlot, extras, reactions = EMPTY_REACTIONS, copyable = false, editable = false, deletable = false, actionButtons = EMPTY_ACTION_ITEMS, actionsLayout = "toolbar", actionsVisibility = "hover", buttons = EMPTY_ACTION_ITEMS, buttonsSlot, buttonsPlacement = "below", onCopy, onEdit, onDelete, onAction, onReactionClick, onRetry, header, footer, actions, locale, className, wrapperClassName, children, ...props }, ref) {
	const chatCtx = React$1.useContext(ChatContext);
	const toast = useOptionalVibeToast();
	const i18n = resolveChatI18n(useResolvedLocale(locale, chatCtx?.locale));
	const normalizedPosition = normalizePosition(position);
	const rowPositionClass = normalizedPosition === "end" ? "vibe-chat-row-end" : "vibe-chat-row-start";
	const dropdownAlign = normalizedPosition === "end" ? "bottom-right" : "bottom-left";
	const requestedVariant = variant ?? chatCtx?.variant ?? "auto";
	const splitClasses = React$1.useMemo(() => splitChatBubbleClasses(className), [className]);
	const resolvedVariant = requestedVariant === "auto" ? normalizedPosition === "end" ? "primary" : "secondary" : requestedVariant;
	const resolvedSize = size ?? chatCtx?.size ?? "md";
	const resolvedTail = tail ?? chatCtx?.tail ?? true;
	const sizeClasses = resolvedSize === "sm" ? "px-3 py-1.5 text-xs" : resolvedSize === "lg" ? "px-4 py-3 text-sm sm:text-base" : "px-3.5 py-2.5 text-sm";
	const avatarSpacerSize = avatarSize === "xs" ? "size-6" : avatarSize === "md" ? "size-10" : "size-8";
	const isPrimarySurface = resolvedVariant === "primary";
	const tailClass = resolvedTail && resolvedVariant !== "minimal" ? "vibe-chat-bubble-tail" : "";
	const effectiveAlign = chatCtx?.align ?? "split";
	const radiusClasses = resolvedVariant === "minimal" ? "" : resolvedTail ? effectiveAlign === "right" || effectiveAlign !== "left" && normalizedPosition === "end" ? "rounded-2xl rounded-tr-xs" : "rounded-2xl rounded-tl-xs" : "rounded-2xl";
	const avatarCfg = React$1.useMemo(() => resolveAvatarConfig(avatar, name), [avatar, name]);
	const hasCustomAvatar = Boolean(avatarSlot);
	const shouldRenderAvatar = !grouped && (hasCustomAvatar || showAvatar) && Boolean(hasCustomAvatar || avatarCfg.src || avatarCfg.name || avatarCfg.initials);
	const [copied, setCopied] = React$1.useState(false);
	const [lightboxAtt, setLightboxAtt] = React$1.useState(null);
	const [localReactions, setLocalReactions] = React$1.useState(reactions);
	React$1.useEffect(() => {
		setLocalReactions(reactions);
	}, [reactions]);
	const plainText = React$1.useMemo(() => extractPlainText(children).trim(), [children]);
	const handleReactionToggle = (index) => {
		const target = localReactions[index];
		if (!target) return;
		const nextActive = !target.active;
		const baseCount = typeof target.count === "number" ? target.count : 1;
		const nextCount = Math.max(0, baseCount + (nextActive ? 1 : -1));
		setLocalReactions((prev) => prev.map((item, idx) => idx === index ? {
			...item,
			active: nextActive,
			count: nextCount
		} : item));
		onReactionClick?.(target.emoji, nextActive, nextCount);
	};
	const handleCopy = () => {
		if (typeof navigator !== "undefined" && navigator.clipboard?.writeText) navigator.clipboard.writeText(plainText).catch(() => {});
		setCopied(true);
		setTimeout(() => setCopied(false), 1600);
		toast?.success(i18n.copied_toast);
		onCopy?.(plainText);
	};
	const triggerCustomAction = (item) => {
		const actionKey = item.action ?? slugifyAction(item.label ?? item.title);
		item.onClick?.(item);
		onAction?.(actionKey, item.payload ?? null, item);
	};
	const editedLabel = typeof edited === "string" && edited !== "" ? edited : i18n.edited;
	const statusLabel = status ? i18n.status[status] ?? status : null;
	const resolvedErrorText = status === "error" && errorMessage && errorMessage.trim() !== "" ? errorMessage.trim() : statusLabel;
	const hasImageAttachments = React$1.useMemo(() => attachments.some((att) => isImageAttachment(att)), [attachments]);
	const hasFooterRow = Boolean(footer || Boolean(grouped && time || edited || status));
	const hasReply = Boolean(replySlot || reply && (reply.author || reply.text || reply.image || reply.thumb || reply.attachment));
	const renderReplyBlock = () => {
		if (!hasReply) return null;
		const cfg = reply ?? {};
		const rAuthor = (cfg.author ?? "").trim();
		const rText = (cfg.text ?? "").trim();
		const rTime = (cfg.time ?? "").trim();
		const rImage = (cfg.image ?? cfg.thumb ?? "").trim();
		const rAttachment = (cfg.attachment ?? "").trim();
		const rTargetId = (cfg.id ?? cfg.targetId ?? "").trim();
		const rHref = (cfg.href ?? "").trim();
		const isInteractive = Boolean(rHref || rTargetId);
		const handleJump = () => {
			if (!rTargetId) return;
			if (onReplyClick) onReplyClick(rTargetId, cfg);
			else chatCtx?.jumpToMessage?.(rTargetId);
		};
		if (replyStyle === "above") {
			const replyingLabel = rAuthor ? i18n.reply_to.replace(":author", rAuthor) : "";
			const cardCls = cn("vibe-chat-reply vibe-chat-reply-above rounded-2xl px-3 py-1.5 text-xs bg-muted/65 border border-border/60 text-muted-foreground flex items-center gap-2 max-w-full", isInteractive && "hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring");
			const inner = /* @__PURE__ */ jsxs(Fragment, { children: [rImage ? /* @__PURE__ */ jsx("img", {
				src: rImage,
				alt: rAuthor || "Reply",
				loading: "lazy",
				className: "size-7 rounded-md object-cover shrink-0 ring-1 ring-border/40"
			}) : null, replySlot ?? /* @__PURE__ */ jsx("span", {
				className: "truncate",
				children: rText || rAttachment
			})] });
			return /* @__PURE__ */ jsxs("div", {
				className: cn("vibe-chat-reply-above-wrap flex flex-col gap-1 max-w-full", normalizedPosition === "end" ? "items-end" : "items-start"),
				children: [replyingLabel ? /* @__PURE__ */ jsxs("div", {
					className: "inline-flex items-center gap-1 px-1 text-[11px] text-muted-foreground",
					children: [
						/* @__PURE__ */ jsx(ReplyArrowIcon, { className: "size-3 shrink-0 opacity-75" }),
						/* @__PURE__ */ jsx("span", {
							className: "truncate",
							children: replyingLabel
						}),
						rTime ? /* @__PURE__ */ jsxs("span", {
							className: "opacity-70 tabular-nums",
							children: ["• ", rTime]
						}) : null
					]
				}) : null, rHref && isSafeHref(rHref) ? /* @__PURE__ */ jsx("a", {
					href: rHref,
					className: cardCls,
					children: inner
				}) : rTargetId ? /* @__PURE__ */ jsx("button", {
					type: "button",
					onClick: handleJump,
					className: cn(cardCls, "text-left"),
					children: inner
				}) : /* @__PURE__ */ jsx("div", {
					className: cardCls,
					children: inner
				})]
			});
		}
		if (replyStyle === "minimal") {
			const cls = cn("vibe-chat-reply vibe-chat-reply-minimal mb-1.5 flex items-center gap-1.5 text-[11px] opacity-80 min-w-0", isInteractive && "hover:opacity-100 transition-opacity cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded");
			const inner = replySlot ?? /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsx(ReplyArrowIcon, { className: "size-3 shrink-0 opacity-75" }),
				rAuthor ? /* @__PURE__ */ jsx("span", {
					className: "font-semibold shrink-0",
					children: rAuthor
				}) : null,
				rText ? /* @__PURE__ */ jsx("span", {
					className: "truncate opacity-85",
					children: rText
				}) : null
			] });
			if (rHref && isSafeHref(rHref)) return /* @__PURE__ */ jsx("a", {
				href: rHref,
				className: cls,
				children: inner
			});
			if (rTargetId) return /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: handleJump,
				className: cn(cls, "w-full text-left"),
				children: inner
			});
			return /* @__PURE__ */ jsx("div", {
				className: cls,
				children: inner
			});
		}
		const insetTone = isPrimarySurface ? cn("bg-primary-foreground/8 ring-1 ring-inset ring-primary-foreground/15 text-primary-foreground", isInteractive && "hover:bg-primary-foreground/14") : cn("bg-background/75 dark:bg-background/45 ring-1 ring-inset ring-border/75 text-foreground", isInteractive && "hover:bg-background/95");
		const accentTone = isPrimarySurface ? "bg-primary-foreground/65" : "bg-primary";
		const insetCls = cn("vibe-chat-reply vibe-chat-reply-inset mb-2 rounded-xl px-2.5 py-2 flex items-stretch gap-2.5 text-xs transition-colors", insetTone, isInteractive && "focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring");
		const insetInner = /* @__PURE__ */ jsxs(Fragment, { children: [
			/* @__PURE__ */ jsx("span", {
				"aria-hidden": "true",
				className: cn("w-0.75 rounded-full shrink-0", accentTone)
			}),
			/* @__PURE__ */ jsx("div", {
				className: "min-w-0 flex-1 space-y-0.5",
				children: replySlot ?? /* @__PURE__ */ jsxs(Fragment, { children: [
					rAuthor || rTime ? /* @__PURE__ */ jsxs("div", {
						className: "flex items-center gap-1.5 min-w-0",
						children: [
							/* @__PURE__ */ jsx(ReplyArrowIcon, {}),
							rAuthor ? /* @__PURE__ */ jsx("span", {
								className: "font-semibold text-[11px] leading-tight truncate",
								children: rAuthor
							}) : null,
							rTime ? /* @__PURE__ */ jsx("span", {
								className: "text-[10px] opacity-60 tabular-nums shrink-0",
								children: rTime
							}) : null
						]
					}) : null,
					rText ? /* @__PURE__ */ jsx("p", {
						className: "text-[11.5px] leading-snug opacity-80 line-clamp-2 wrap-break-word",
						children: rText
					}) : null,
					rAttachment ? /* @__PURE__ */ jsxs("span", {
						className: "inline-flex items-center gap-1 text-[10px] opacity-75",
						children: [/* @__PURE__ */ jsx("svg", {
							className: "size-2.5 shrink-0",
							"aria-hidden": "true",
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							children: /* @__PURE__ */ jsx("path", { d: "m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" })
						}), /* @__PURE__ */ jsx("span", {
							className: "truncate",
							children: rAttachment
						})]
					}) : null
				] })
			}),
			!replySlot && rImage ? /* @__PURE__ */ jsx("img", {
				src: rImage,
				alt: rAuthor || "Reply thumbnail",
				loading: "lazy",
				className: "size-9 rounded-lg object-cover shrink-0 ring-1 ring-border/40"
			}) : null
		] });
		if (!replySlot && rHref && isSafeHref(rHref)) return /* @__PURE__ */ jsx("a", {
			href: rHref,
			className: insetCls,
			children: insetInner
		});
		if (!replySlot && rTargetId) return /* @__PURE__ */ jsx("button", {
			type: "button",
			onClick: handleJump,
			className: cn(insetCls, "text-left w-full cursor-pointer"),
			children: insetInner
		});
		return /* @__PURE__ */ jsx("div", {
			className: insetCls,
			children: insetInner
		});
	};
	const validActionButtons = React$1.useMemo(() => actionButtons.filter((b) => Boolean(b.label || b.title || b.icon)), [actionButtons]);
	const inlineActionButtons = React$1.useMemo(() => validActionButtons.filter((b) => !b.inMenu && b.placement !== "menu"), [validActionButtons]);
	const menuActionButtons = React$1.useMemo(() => validActionButtons.filter((b) => b.inMenu || b.placement === "menu"), [validActionButtons]);
	const hasAnyUtilityActions = Boolean(copyable || editable || deletable || validActionButtons.length > 0 || actions);
	const visibilityClass = actionsVisibility === "always" ? "opacity-100" : "opacity-0 group-hover/chatrow:opacity-100 focus-within:opacity-100";
	const renderUtilityDropdownItems = (items) => {
		const hasAnyIcon = items.some((it) => Boolean(it.icon || it.href));
		return items.map((mBtn, idx) => {
			if (mBtn.separator) return /* @__PURE__ */ jsx(DropdownSeparator, {}, `sep-${idx}`);
			const mLabel = mBtn.label ?? mBtn.title ?? "Action";
			const mIcon = mBtn.icon ?? (mBtn.href ? "external" : void 0);
			const isDestructive = mBtn.variant === "destructive" || mBtn.variant === "danger";
			return /* @__PURE__ */ jsx(DropdownItem, {
				href: mBtn.href,
				target: mBtn.target,
				variant: isDestructive ? "destructive" : "default",
				className: "gap-2 text-xs",
				icon: hasAnyIcon ? /* @__PURE__ */ jsx("span", {
					className: "inline-flex size-3.5 items-center justify-center shrink-0",
					children: renderChatIcon(mIcon)
				}) : void 0,
				onClick: mBtn.href ? void 0 : (e) => {
					e.stopPropagation();
					triggerCustomAction(mBtn);
				},
				children: mLabel
			}, `${mLabel}-${idx}`);
		});
	};
	const renderActionsBlock = () => {
		if (!hasAnyUtilityActions) return null;
		const hasMenuContent = actionsLayout === "dropdown" ? Boolean(copyable || editable || deletable || validActionButtons.length > 0) : actionsLayout === "split" ? Boolean(editable || deletable || validActionButtons.length > 0) : actionsLayout === "below" ? Boolean(menuActionButtons.length > 0 || deletable && (copyable || editable || inlineActionButtons.length > 0)) : menuActionButtons.length > 0;
		const wrapCapsule = actionsLayout === "toolbar" || actionsLayout === "split";
		const hasCapsuleChildren = Boolean(copyable || editable || deletable || actionsLayout === "toolbar" && inlineActionButtons.length > 0 || hasMenuContent);
		const includeCopyInMenu = actionsLayout === "dropdown" && Boolean(copyable);
		const includeEditInMenu = (actionsLayout === "dropdown" || actionsLayout === "split") && Boolean(editable);
		const includeDeleteInMenu = (actionsLayout === "dropdown" || actionsLayout === "split" || actionsLayout === "below") && Boolean(deletable);
		const menuList = actionsLayout === "dropdown" || actionsLayout === "split" ? validActionButtons : menuActionButtons;
		const controls = /* @__PURE__ */ jsxs(Fragment, { children: [actionsLayout !== "dropdown" ? /* @__PURE__ */ jsxs(Fragment, { children: [
			copyable ? /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: (e) => {
					e.stopPropagation();
					handleCopy();
				},
				"aria-label": i18n.copy_action,
				title: i18n.copy_action,
				className: "inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
				children: copied ? /* @__PURE__ */ jsx("span", {
					className: "inline-flex text-success",
					children: renderChatIcon("check")
				}) : renderChatIcon("copy")
			}) : null,
			editable && actionsLayout !== "split" ? /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: (e) => {
					e.stopPropagation();
					onEdit?.(id, plainText);
				},
				"aria-label": i18n.edit_action,
				title: i18n.edit_action,
				className: "inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
				children: renderChatIcon("edit")
			}) : null,
			deletable && (actionsLayout === "toolbar" || actionsLayout === "below" && !hasMenuContent) ? /* @__PURE__ */ jsx("button", {
				type: "button",
				onClick: (e) => {
					e.stopPropagation();
					onDelete?.(id, plainText);
				},
				"aria-label": i18n.delete_action,
				title: i18n.delete_action,
				className: "inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
				children: renderChatIcon("trash")
			}) : null,
			actionsLayout !== "split" && inlineActionButtons.length > 0 ? /* @__PURE__ */ jsxs(Fragment, { children: [actionsLayout === "toolbar" && (copyable || editable || deletable) ? /* @__PURE__ */ jsx("span", {
				"aria-hidden": "true",
				className: "w-px h-3.5 bg-border/70 mx-0.5 shrink-0"
			}) : null, inlineActionButtons.map((btn, idx) => {
				const btnLabel = btn.label ?? btn.title ?? "Action";
				const btnTitle = btn.title ?? btnLabel;
				const isPillBtn = btn.type === "pill";
				const isIconBtn = btn.type === "icon";
				const btnCls = cn("inline-flex items-center justify-center gap-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring whitespace-nowrap", isIconBtn ? "size-7 px-0" : "h-7 px-2", isPillBtn ? "rounded-full" : "rounded-lg", btn.variant === "destructive" || btn.variant === "danger" ? "text-destructive hover:bg-destructive/10" : btn.variant === "primary" ? "bg-primary text-primary-foreground hover:bg-primary/90 shadow-2xs" : btn.variant === "success" ? "text-success hover:bg-success/10" : btn.variant === "warning" ? "text-warning hover:bg-warning/10" : "text-muted-foreground hover:text-foreground hover:bg-muted/80");
				if (btn.type === "dropdown" && btn.items?.length) return /* @__PURE__ */ jsxs(Dropdown, {
					className: "w-auto",
					children: [/* @__PURE__ */ jsx(DropdownTrigger, {
						asChild: true,
						children: /* @__PURE__ */ jsxs("button", {
							type: "button",
							title: btnTitle,
							"aria-label": btnTitle,
							className: btnCls,
							children: [
								renderChatIcon(btn.icon),
								!isIconBtn ? /* @__PURE__ */ jsx("span", { children: btnLabel }) : null,
								renderChatIcon("chevron-down", "size-3 shrink-0 opacity-70")
							]
						})
					}), /* @__PURE__ */ jsx(DropdownMenu, {
						align: dropdownAlign,
						width: "48",
						children: renderUtilityDropdownItems(btn.items)
					})]
				}, `${btnLabel}-${idx}`);
				if (btn.href) return /* @__PURE__ */ jsxs("a", {
					href: btn.href,
					target: btn.target,
					rel: btn.target === "_blank" ? "noopener noreferrer" : void 0,
					title: btnTitle,
					"aria-label": btnTitle,
					className: btnCls,
					children: [renderChatIcon(btn.icon), !isIconBtn ? /* @__PURE__ */ jsx("span", { children: btnLabel }) : null]
				}, `${btnLabel}-${idx}`);
				return /* @__PURE__ */ jsxs("button", {
					type: "button",
					title: btnTitle,
					"aria-label": btnTitle,
					onClick: (e) => {
						e.stopPropagation();
						triggerCustomAction(btn);
					},
					className: btnCls,
					children: [renderChatIcon(btn.icon), !isIconBtn ? /* @__PURE__ */ jsx("span", { children: btnLabel }) : null]
				}, `${btnLabel}-${idx}`);
			})] }) : null
		] }) : null, hasMenuContent ? /* @__PURE__ */ jsxs(Dropdown, {
			className: "w-auto",
			children: [/* @__PURE__ */ jsx(DropdownTrigger, {
				asChild: true,
				children: /* @__PURE__ */ jsx("button", {
					type: "button",
					"aria-label": i18n.more_actions,
					title: i18n.more_actions,
					className: "inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
					children: renderChatIcon("more")
				})
			}), /* @__PURE__ */ jsxs(DropdownMenu, {
				align: dropdownAlign,
				width: "48",
				children: [
					includeCopyInMenu ? /* @__PURE__ */ jsx(DropdownItem, {
						className: "gap-2 text-xs",
						icon: /* @__PURE__ */ jsx("span", {
							className: "inline-flex size-3.5 items-center justify-center text-muted-foreground",
							children: renderChatIcon("copy")
						}),
						onClick: (e) => {
							e.stopPropagation();
							handleCopy();
						},
						children: i18n.copy_action
					}) : null,
					includeEditInMenu ? /* @__PURE__ */ jsx(DropdownItem, {
						className: "gap-2 text-xs",
						icon: /* @__PURE__ */ jsx("span", {
							className: "inline-flex size-3.5 items-center justify-center text-muted-foreground",
							children: renderChatIcon("edit")
						}),
						onClick: (e) => {
							e.stopPropagation();
							onEdit?.(id, plainText);
						},
						children: i18n.edit_action
					}) : null,
					renderUtilityDropdownItems(menuList),
					includeDeleteInMenu ? /* @__PURE__ */ jsxs(Fragment, { children: [includeCopyInMenu || includeEditInMenu || menuList.length > 0 ? /* @__PURE__ */ jsx(DropdownSeparator, {}) : null, /* @__PURE__ */ jsx(DropdownItem, {
						variant: "destructive",
						className: "gap-2 text-xs",
						icon: /* @__PURE__ */ jsx("span", {
							className: "inline-flex size-3.5 items-center justify-center",
							children: renderChatIcon("trash")
						}),
						onClick: (e) => {
							e.stopPropagation();
							onDelete?.(id, plainText);
						},
						children: i18n.delete_action
					})] }) : null
				]
			})]
		}) : null] });
		return /* @__PURE__ */ jsxs("div", {
			role: "group",
			"aria-label": i18n.actions_label,
			className: cn("vibe-chat-actions shrink-0 flex flex-wrap items-center gap-1 transition-opacity", actionsLayout === "below" ? "vibe-chat-actions-below w-full pt-0.5" : "pt-0.5", visibilityClass),
			children: [wrapCapsule && hasCapsuleChildren ? /* @__PURE__ */ jsx("div", {
				className: "vibe-chat-actions-capsule inline-flex items-center gap-0.5 rounded-xl border border-border/75 bg-card/95 p-0.5 shadow-xs backdrop-blur-xs",
				children: controls
			}) : controls, actions]
		});
	};
	const validDynamicButtons = React$1.useMemo(() => buttons.filter((b) => Boolean(b.label || b.title || b.icon)), [buttons]);
	const hasAnyDynamicButtons = validDynamicButtons.length > 0 || Boolean(buttonsSlot);
	const renderDynamicButtons = (placement) => {
		if (!hasAnyDynamicButtons || buttonsPlacement !== placement) return null;
		return /* @__PURE__ */ jsxs("div", {
			role: "group",
			"aria-label": i18n.buttons_label,
			className: cn("vibe-chat-buttons flex flex-wrap items-center gap-1.5", placement === "inside" ? cn("vibe-chat-buttons-inside mt-2.5 pt-2.5 border-t", isPrimarySurface ? "border-primary-foreground/20" : "border-border/70") : "vibe-chat-buttons-below w-full pt-1"),
			children: [validDynamicButtons.map((btn, idx) => {
				const btnLabel = btn.label ?? btn.title ?? "";
				const btnTitle = btn.title ?? (btnLabel || "Action");
				const btnType = btn.type ?? "button";
				const btnVariant = normalizeActionVariant(btn.variant);
				const btnSize = btnType === "icon" ? btn.size && String(btn.size).startsWith("icon-") ? btn.size : "icon-xs" : btn.size ?? "xs";
				const btnClass = cn(btnType === "pill" && "rounded-full", btn.className);
				if (btnType === "dropdown" && btn.items?.length) {
					const hasAnySubIcon = btn.items.some((s) => Boolean(s.icon));
					return /* @__PURE__ */ jsxs(Dropdown, {
						className: "w-auto",
						children: [/* @__PURE__ */ jsx(DropdownTrigger, {
							asChild: true,
							children: /* @__PURE__ */ jsxs(Button, {
								type: "button",
								variant: btnVariant,
								size: btnSize,
								disabled: btn.disabled,
								loading: btn.loading,
								title: btnTitle,
								"aria-label": btnTitle,
								className: btnClass,
								children: [
									renderChatIcon(btn.icon),
									btnLabel !== "" ? /* @__PURE__ */ jsx("span", { children: btnLabel }) : null,
									renderChatIcon("chevron-down", "size-3 shrink-0 opacity-75")
								]
							})
						}), /* @__PURE__ */ jsx(DropdownMenu, {
							align: dropdownAlign,
							width: "56",
							children: btn.items.map((sub, sIdx) => {
								if (sub.separator) return /* @__PURE__ */ jsx(DropdownSeparator, {}, `sub-sep-${sIdx}`);
								const sLabel = sub.label ?? "Action";
								const sDestructive = sub.variant === "destructive" || sub.variant === "danger";
								return /* @__PURE__ */ jsx(DropdownItem, {
									href: sub.href,
									target: sub.target,
									variant: sDestructive ? "destructive" : "default",
									className: "gap-2 text-xs",
									icon: hasAnySubIcon ? /* @__PURE__ */ jsx("span", {
										className: "inline-flex size-3.5 items-center justify-center shrink-0",
										children: renderChatIcon(sub.icon)
									}) : void 0,
									onClick: sub.href ? void 0 : (e) => {
										e.stopPropagation();
										triggerCustomAction(sub);
									},
									children: sLabel
								}, `${sLabel}-${sIdx}`);
							})
						})]
					}, `${btnTitle}-${idx}`);
				}
				if (btn.href || btnType === "link") return /* @__PURE__ */ jsxs(Button, {
					href: btn.href ?? "#",
					target: btn.target,
					variant: btnVariant,
					size: btnSize,
					disabled: btn.disabled,
					title: btnTitle,
					"aria-label": btnTitle,
					className: btnClass,
					children: [renderChatIcon(btn.icon), btnType !== "icon" && btnLabel !== "" ? /* @__PURE__ */ jsx("span", { children: btnLabel }) : null]
				}, `${btnTitle}-${idx}`);
				return /* @__PURE__ */ jsxs(Button, {
					type: "button",
					variant: btnVariant,
					size: btnSize,
					disabled: btn.disabled,
					loading: btn.loading,
					title: btnTitle,
					"aria-label": btnTitle,
					className: btnClass,
					onClick: (e) => {
						e.stopPropagation();
						triggerCustomAction(btn);
					},
					children: [renderChatIcon(btn.icon), btnType !== "icon" && btnLabel !== "" ? /* @__PURE__ */ jsx("span", { children: btnLabel }) : null]
				}, `${btnTitle}-${idx}`);
			}), buttonsSlot]
		});
	};
	const renderedBody = React$1.useMemo(() => {
		if (children === void 0 || children === null || children === false) return null;
		if (rich && typeof children === "string") return /* @__PURE__ */ jsx("div", {
			className: "vibe-chat-text wrap-anywhere vibe-chat-rich",
			children: renderRichText(children)
		});
		if (!preserveWhitespace && typeof children === "string") return /* @__PURE__ */ jsx("div", {
			className: "vibe-chat-text wrap-anywhere whitespace-pre-wrap",
			children: children.trim()
		});
		return /* @__PURE__ */ jsx("div", {
			className: "vibe-chat-text wrap-anywhere whitespace-pre-wrap",
			children
		});
	}, [
		children,
		preserveWhitespace,
		rich
	]);
	return /* @__PURE__ */ jsxs("div", {
		ref,
		id,
		className: cn("vibe-chat-row group/chatrow flex items-start gap-2.5 w-full", rowPositionClass, splitClasses.rowClassName, wrapperClassName),
		...props,
		children: [
			shouldRenderAvatar ? /* @__PURE__ */ jsx("div", {
				className: "vibe-chat-avatar shrink-0 mt-0.5",
				children: avatarSlot ?? /* @__PURE__ */ jsx(Avatar, {
					src: avatarCfg.src,
					alt: avatarCfg.alt,
					name: avatarCfg.name,
					initials: avatarCfg.initials,
					size: avatarSize,
					indicator: avatarCfg.indicator,
					color: avatarCfg.color
				})
			}) : grouped && showAvatar ? /* @__PURE__ */ jsx("span", {
				className: cn("vibe-chat-avatar-spacer shrink-0", avatarSpacerSize),
				"aria-hidden": "true"
			}) : null,
			/* @__PURE__ */ jsxs("div", {
				className: cn("vibe-chat-col flex flex-col gap-1 min-w-0", splitClasses.colClassName),
				children: [
					!grouped && (header || name || role || time) ? /* @__PURE__ */ jsx("div", {
						className: "vibe-chat-meta flex items-center flex-wrap gap-1.5 px-1 text-xs",
						children: header ?? /* @__PURE__ */ jsxs(Fragment, { children: [
							name ? /* @__PURE__ */ jsx("span", {
								className: "font-semibold text-foreground",
								children: name
							}) : null,
							role ? /* @__PURE__ */ jsx(Badge, {
								variant: "secondary",
								size: "xs",
								children: role
							}) : null,
							time ? /* @__PURE__ */ jsx("span", {
								className: "text-[11px] text-muted-foreground tabular-nums",
								children: time
							}) : null
						] })
					}) : null,
					replyStyle === "above" ? renderReplyBlock() : null,
					/* @__PURE__ */ jsxs("div", {
						className: "vibe-chat-bubble-row flex items-start gap-1.5 max-w-full",
						children: [/* @__PURE__ */ jsxs("div", {
							className: cn("vibe-chat-bubble relative min-w-0 leading-relaxed transition-colors", radiusClasses, sizeClasses, getBubbleVariantClass(resolvedVariant), tailClass, splitClasses.bubbleClassName),
							children: [
								replyStyle !== "above" ? renderReplyBlock() : null,
								renderedBody,
								attachmentsSlot ? /* @__PURE__ */ jsx("div", {
									className: "vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2",
									children: attachmentsSlot
								}) : attachments.length > 0 ? /* @__PURE__ */ jsx("div", {
									className: "vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2",
									children: attachments.map((att, idx) => {
										const attName = att.name || "attachment";
										const attSize = att.size || "";
										const attSrc = att.src || att.url || "";
										const isImg = isImageAttachment(att);
										const key = att.id || `${attName}-${idx}`;
										if (isImg && attSrc) return /* @__PURE__ */ jsx("div", {
											className: "size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs shrink-0",
											children: lightbox ? /* @__PURE__ */ jsx("button", {
												type: "button",
												onClick: () => setLightboxAtt({
													src: attSrc,
													name: attName,
													size: attSize || void 0
												}),
												"aria-label": i18n.preview_image_aria.replace(":name", attName),
												title: attName,
												className: "block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
												children: /* @__PURE__ */ jsx("img", {
													src: attSrc,
													alt: attName,
													loading: "lazy",
													decoding: "async",
													className: "size-full object-cover transition-transform duration-150 hover:scale-105"
												})
											}) : /* @__PURE__ */ jsx("img", {
												src: attSrc,
												alt: attName,
												loading: "lazy",
												decoding: "async",
												className: "size-full object-cover"
											})
										}, key);
										const ext = formatFileExtension(att);
										return /* @__PURE__ */ jsxs("div", {
											className: "size-16 rounded-xl border border-border bg-background/95 text-foreground overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left shrink-0 select-none",
											title: attSize ? `${attName} (${attSize})` : attName,
											children: [/* @__PURE__ */ jsxs("div", {
												className: "flex items-center gap-1 min-w-0",
												children: [/* @__PURE__ */ jsx("div", {
													className: "size-5 rounded-md bg-muted border border-border/80 flex items-center justify-center shrink-0 text-muted-foreground",
													children: /* @__PURE__ */ jsxs("svg", {
														className: "size-3",
														"aria-hidden": "true",
														viewBox: "0 0 24 24",
														fill: "none",
														stroke: "currentColor",
														strokeWidth: 1.75,
														strokeLinecap: "round",
														strokeLinejoin: "round",
														children: [/* @__PURE__ */ jsx("path", { d: "M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" }), /* @__PURE__ */ jsx("polyline", { points: "14 2 14 8 20 8" })]
													})
												}), /* @__PURE__ */ jsx("span", {
													className: "text-[9px] font-bold leading-none tracking-tight uppercase text-muted-foreground truncate",
													children: ext
												})]
											}), /* @__PURE__ */ jsxs("div", {
												className: "min-w-0",
												children: [/* @__PURE__ */ jsx("p", {
													className: "text-[10px] font-medium text-foreground leading-tight truncate",
													children: attName
												}), attSize ? /* @__PURE__ */ jsx("p", {
													className: "text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5",
													children: attSize
												}) : null]
											})]
										}, key);
									})
								}) : null,
								renderDynamicButtons("inside")
							]
						}), actionsLayout !== "below" ? renderActionsBlock() : null]
					}),
					actionsLayout === "below" ? renderActionsBlock() : null,
					renderDynamicButtons("below"),
					localReactions.length > 0 ? /* @__PURE__ */ jsx("div", {
						className: "vibe-chat-reactions flex flex-wrap items-center gap-1 px-0.5",
						children: localReactions.map((rx, idx) => {
							const count = typeof rx.count === "number" ? rx.count : 1;
							const isActive = Boolean(rx.active);
							return /* @__PURE__ */ jsxs("button", {
								type: "button",
								"aria-pressed": isActive,
								"aria-label": i18n.react_aria.replace(":emoji", rx.emoji).replace(":count", String(count)),
								onClick: () => handleReactionToggle(idx),
								className: cn("inline-flex items-center justify-center gap-1 h-6 min-w-6 px-2 rounded-full border text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", isActive ? "bg-primary/12 border-primary/35 text-primary" : "bg-card border-border text-muted-foreground hover:text-foreground hover:bg-muted/60"),
								children: [/* @__PURE__ */ jsx("span", {
									"aria-hidden": "true",
									children: rx.emoji
								}), /* @__PURE__ */ jsx("span", {
									className: "tabular-nums text-[10px]",
									children: count
								})]
							}, `${rx.emoji}-${idx}`);
						})
					}) : null,
					extras ? /* @__PURE__ */ jsx("div", {
						className: "vibe-chat-extras w-full flex flex-col gap-2 mt-0.5",
						children: extras
					}) : null,
					hasFooterRow ? /* @__PURE__ */ jsxs("div", {
						className: "vibe-chat-status w-full flex flex-wrap items-center gap-x-2 gap-y-1 px-1 text-[11px] text-muted-foreground",
						children: [
							grouped && time ? /* @__PURE__ */ jsx("span", {
								className: "tabular-nums",
								children: time
							}) : null,
							edited ? /* @__PURE__ */ jsx("span", { children: editedLabel }) : null,
							status ? /* @__PURE__ */ jsxs("span", {
								className: cn("inline-flex items-center gap-1", status === "error" ? "text-destructive font-medium" : status === "read" ? "text-info" : void 0),
								children: [
									status === "sending" ? /* @__PURE__ */ jsxs("svg", {
										className: "size-3.5 shrink-0 animate-spin",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										"aria-hidden": "true",
										children: [/* @__PURE__ */ jsx("circle", {
											className: "opacity-25",
											cx: "12",
											cy: "12",
											r: "10"
										}), /* @__PURE__ */ jsx("path", { d: "M12 2a10 10 0 0 1 10 10" })]
									}) : null,
									status === "sent" ? /* @__PURE__ */ jsx("svg", {
										className: "size-3.5 shrink-0",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: /* @__PURE__ */ jsx("path", { d: "M20 6 9 17l-5-5" })
									}) : null,
									status === "delivered" || status === "read" ? /* @__PURE__ */ jsxs("svg", {
										className: "size-3.5 shrink-0",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: [/* @__PURE__ */ jsx("path", { d: "M18 6 7 17l-5-5" }), /* @__PURE__ */ jsx("path", { d: "m22 10-7.5 7.5L13 16" })]
									}) : null,
									status === "error" ? /* @__PURE__ */ jsxs("svg", {
										className: "size-3.5 shrink-0",
										viewBox: "0 0 24 24",
										fill: "none",
										stroke: "currentColor",
										strokeWidth: 2,
										strokeLinecap: "round",
										strokeLinejoin: "round",
										"aria-hidden": "true",
										children: [
											/* @__PURE__ */ jsx("circle", {
												cx: "12",
												cy: "12",
												r: "9.5"
											}),
											/* @__PURE__ */ jsx("line", {
												x1: "12",
												y1: "7.5",
												x2: "12",
												y2: "12.75"
											}),
											/* @__PURE__ */ jsx("circle", {
												cx: "12",
												cy: "16.25",
												r: "1.15",
												fill: "currentColor",
												stroke: "none"
											})
										]
									}) : null,
									status === "error" ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("span", { children: resolvedErrorText }), /* @__PURE__ */ jsx("button", {
										type: "button",
										onClick: onRetry,
										className: "underline underline-offset-2 hover:text-destructive/80 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded",
										children: i18n.retry_send
									})] }) : showStatusLabel ? /* @__PURE__ */ jsx("span", { children: statusLabel }) : /* @__PURE__ */ jsx("span", {
										className: "sr-only",
										children: statusLabel
									})
								]
							}) : null,
							footer ? /* @__PURE__ */ jsx("div", {
								className: "vibe-chat-footer-custom flex flex-wrap items-center gap-1.5",
								children: footer
							}) : null
						]
					}) : null
				]
			}),
			lightbox && hasImageAttachments ? /* @__PURE__ */ jsx(ImageLightbox, {
				open: Boolean(lightboxAtt),
				onOpenChange: (nextOpen) => {
					if (!nextOpen) setLightboxAtt(null);
				},
				src: lightboxAtt?.src,
				alt: lightboxAtt?.name,
				caption: lightboxAtt?.size ? `${lightboxAtt.name} (${lightboxAtt.size})` : lightboxAtt?.name
			}) : null
		]
	});
});
ChatBubble.displayName = "ChatBubble";
/**
* Animated three-dot typing indicator bubble supporting reduced motion.
*/
var ChatTyping = React$1.forwardRef(function ChatTyping({ position = "start", variant = "secondary", avatar, avatarSize = "sm", showAvatar = true, name, label, tail, wrapperClassName, locale, className, ...props }, ref) {
	const chatCtx = React$1.useContext(ChatContext);
	const i18n = resolveChatI18n(useResolvedLocale(locale, chatCtx?.locale));
	const normalizedPosition = normalizePosition(position);
	const rowPositionClass = normalizedPosition === "end" ? "vibe-chat-row-end" : "vibe-chat-row-start";
	const resolvedTail = tail ?? chatCtx?.tail ?? true;
	const effectiveAlign = chatCtx?.align ?? "split";
	const radiusClasses = resolvedTail ? effectiveAlign === "right" || effectiveAlign !== "left" && normalizedPosition === "end" ? "rounded-2xl rounded-tr-xs" : "rounded-2xl rounded-tl-xs" : "rounded-2xl";
	const avatarCfg = React$1.useMemo(() => resolveAvatarConfig(avatar, name), [avatar, name]);
	const shouldRenderAvatar = showAvatar && Boolean(avatarCfg.src || avatarCfg.name || avatarCfg.initials);
	const resolvedAria = label ?? (name ? i18n.typing_named.replace(":name", name) : i18n.typing);
	const variantClass = getBubbleVariantClass(variant);
	return /* @__PURE__ */ jsxs("div", {
		ref,
		role: "status",
		"aria-label": resolvedAria,
		className: cn("vibe-chat-row vibe-chat-typing flex items-start gap-2.5 w-full", rowPositionClass, wrapperClassName),
		...props,
		children: [shouldRenderAvatar ? /* @__PURE__ */ jsx("div", {
			className: "vibe-chat-avatar shrink-0 mt-0.5",
			children: /* @__PURE__ */ jsx(Avatar, {
				src: avatarCfg.src,
				alt: avatarCfg.alt,
				name: avatarCfg.name,
				initials: avatarCfg.initials,
				size: avatarSize,
				indicator: avatarCfg.indicator,
				color: avatarCfg.color
			})
		}) : null, /* @__PURE__ */ jsxs("div", {
			className: "vibe-chat-col flex flex-col gap-1 min-w-0",
			children: [name ? /* @__PURE__ */ jsx("span", {
				className: "px-1 text-xs font-semibold text-foreground",
				children: name
			}) : null, /* @__PURE__ */ jsxs("div", {
				className: cn("vibe-chat-bubble px-3.5 py-3 inline-flex items-center gap-1.5", radiusClasses, variantClass, resolvedTail && "vibe-chat-bubble-tail", className),
				children: [
					/* @__PURE__ */ jsx("span", {
						className: "vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60",
						"aria-hidden": "true"
					}),
					/* @__PURE__ */ jsx("span", {
						className: "vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60",
						"aria-hidden": "true"
					}),
					/* @__PURE__ */ jsx("span", {
						className: "vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60",
						"aria-hidden": "true"
					}),
					label ? /* @__PURE__ */ jsx("span", {
						className: "ml-1.5 text-xs text-muted-foreground",
						children: label
					}) : null
				]
			})]
		})]
	});
});
ChatTyping.displayName = "ChatTyping";
/**
* Centered date divider pill separating chronological message groups.
*/
var ChatDate = React$1.forwardRef(function ChatDate({ label, children, className, ...props }, ref) {
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-chat-date flex items-center gap-3 my-1 w-full", className),
		...props,
		children: [
			/* @__PURE__ */ jsx("span", {
				className: "flex-1 h-px bg-border/70",
				"aria-hidden": "true"
			}),
			/* @__PURE__ */ jsx("span", {
				className: "inline-flex items-center rounded-full border border-border/80 bg-muted/60 px-2.5 py-0.5 text-[11px] font-medium text-muted-foreground select-none",
				children: label ?? children
			}),
			/* @__PURE__ */ jsx("span", {
				className: "flex-1 h-px bg-border/70",
				"aria-hidden": "true"
			})
		]
	});
});
ChatDate.displayName = "ChatDate";
//#endregion
export { Chat, ChatBubble, ChatConfirm, ChatContent, ChatDate, ChatFooter, ChatHeader, ChatTyping };
