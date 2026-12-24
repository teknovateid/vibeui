'use client';
import { cn } from "../lib/cn.js";
import { Button } from "./Button.js";
import { Badge } from "./Badge.js";
import { Modal } from "./Modal.js";
import { Sheet } from "./Sheet.js";
import { Skeleton } from "./Skeleton.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Show.tsx
var ShowDataContext = React$1.createContext({ data: null });
function useShowData() {
	return React$1.useContext(ShowDataContext).data;
}
function ShowProvider({ data = null, children }) {
	return /* @__PURE__ */ jsx(ShowDataContext.Provider, {
		value: { data },
		children
	});
}
function isSafeUrl(url, allowDataImage = false) {
	const trimmed = url.trim();
	if (!trimmed) return false;
	if (trimmed.startsWith("/") || trimmed.startsWith("#") || trimmed.startsWith("./") || trimmed.startsWith("../")) return !trimmed.startsWith("//");
	const lower = trimmed.toLowerCase();
	if (allowDataImage && lower.startsWith("data:image/")) return true;
	return lower.startsWith("http://") || lower.startsWith("https://") || lower.startsWith("mailto:") || lower.startsWith("tel:");
}
function getByPath(source, path) {
	if (source === null || source === void 0) return void 0;
	if (!path || path === ".") return source;
	const normalized = path.replace(/\[(\w+)\]/g, ".$1").replace(/^\./, "");
	let current = source;
	for (const part of normalized.split(".")) {
		if (part === "__proto__" || part === "constructor" || part === "prototype") return void 0;
		if (current === null || current === void 0 || typeof current !== "object") return void 0;
		if (!Object.prototype.hasOwnProperty.call(current, part)) return void 0;
		current = current[part];
	}
	return current;
}
function formatShowValue(raw, format = "text", locale = "en-US", currency = "USD") {
	if (raw === null || raw === void 0 || raw === "") return void 0;
	if (React$1.isValidElement(raw)) return raw;
	if (format === "boolean") return Boolean(raw) && raw !== "0" && raw !== "false" ? "Yes" : "No";
	if (format === "number" && !Number.isNaN(Number(raw))) return new Intl.NumberFormat(locale).format(Number(raw));
	if (format === "currency" && !Number.isNaN(Number(raw))) return new Intl.NumberFormat(locale, {
		style: "currency",
		currency
	}).format(Number(raw));
	if ((format === "date" || format === "datetime") && (typeof raw === "string" || typeof raw === "number" || raw instanceof Date)) {
		const dt = raw instanceof Date ? raw : new Date(raw);
		if (!Number.isNaN(dt.getTime())) return format === "datetime" ? new Intl.DateTimeFormat(locale, {
			dateStyle: "medium",
			timeStyle: "short"
		}).format(dt) : new Intl.DateTimeFormat(locale, { dateStyle: "medium" }).format(dt);
	}
	if (typeof raw === "object") return JSON.stringify(raw);
	return String(raw);
}
function recordToShowFields(payload) {
	const source = payload.data && typeof payload.data === "object" && !Array.isArray(payload.data) ? payload.data : payload;
	return Object.entries(source).map(([key, val]) => ({
		label: key.replace(/[_-]+/g, " ").replace(/\b\w/g, (c) => c.toUpperCase()),
		value: val === null || val === void 0 || val === "" ? "—" : typeof val === "object" ? JSON.stringify(val) : String(val)
	}));
}
function ShowModal({ open, onOpenChange, mode = "modal", sheetPosition = "right", title = "Record Details", description, fields = [], url, method = "GET", headers, mapDataToFields, asyncData, loading = false, columns = 2, variant = "cards", footer, size = "lg", children }) {
	const [remoteFields, setRemoteFields] = React$1.useState(null);
	const [remoteRecord, setRemoteRecord] = React$1.useState(null);
	const [fetchError, setFetchError] = React$1.useState(null);
	const [fetching, setFetching] = React$1.useState(false);
	const asyncDataRef = React$1.useRef(asyncData);
	asyncDataRef.current = asyncData;
	const mapDataToFieldsRef = React$1.useRef(mapDataToFields);
	mapDataToFieldsRef.current = mapDataToFields;
	const headersRef = React$1.useRef(headers);
	headersRef.current = headers;
	const hasRemoteSource = Boolean(asyncData || url);
	React$1.useEffect(() => {
		if (!open) {
			setRemoteFields(null);
			setRemoteRecord(null);
			setFetchError(null);
			setFetching(false);
			return;
		}
		if (!hasRemoteSource) return;
		const controller = typeof AbortController !== "undefined" ? new AbortController() : null;
		let cancelled = false;
		setFetching(true);
		setFetchError(null);
		setRemoteFields(null);
		setRemoteRecord(null);
		const runAsync = async () => {
			if (asyncDataRef.current) {
				const result = await asyncDataRef.current();
				if (!cancelled) setRemoteFields(result);
				return;
			}
			if (!url) return;
			if (!isSafeUrl(url)) throw new Error("Blocked unsafe API endpoint URL.");
			const response = await fetch(url, {
				method,
				headers: {
					Accept: "application/json",
					...headersRef.current
				},
				...controller ? { signal: controller.signal } : {}
			});
			if (!response.ok) throw new Error(`Failed to load record (${response.status})`);
			const json = await response.json();
			if (cancelled) return;
			const unwrapped = json.data && typeof json.data === "object" && !Array.isArray(json.data) ? json.data : json;
			setRemoteRecord(unwrapped);
			setRemoteFields(mapDataToFieldsRef.current ? mapDataToFieldsRef.current(unwrapped) : recordToShowFields(unwrapped));
		};
		runAsync().catch((err) => {
			if (err instanceof Error && err.name === "AbortError") return;
			if (!cancelled) setFetchError(err instanceof Error ? err.message : "Unable to load record.");
		}).finally(() => {
			if (!cancelled) setFetching(false);
		});
		return () => {
			cancelled = true;
			controller?.abort();
		};
	}, [
		hasRemoteSource,
		method,
		open,
		url
	]);
	const resolvedFields = remoteFields ?? fields;
	const isBusy = loading || fetching;
	const defaultFooter = /* @__PURE__ */ jsx(Button, {
		variant: "secondary",
		size: "sm",
		onClick: () => onOpenChange(false),
		children: "Close"
	});
	const body = isBusy ? /* @__PURE__ */ jsxs("div", {
		className: "grid grid-cols-1 sm:grid-cols-2 gap-3.5",
		role: "status",
		"aria-busy": "true",
		children: [/* @__PURE__ */ jsx("span", {
			className: "sr-only",
			children: "Loading details..."
		}), Array.from({ length: 4 }, (_, i) => /* @__PURE__ */ jsxs("div", {
			className: "rounded-xl border border-border/70 p-3 space-y-2",
			children: [/* @__PURE__ */ jsx(Skeleton, { className: "h-3 w-20" }), /* @__PURE__ */ jsx(Skeleton, { className: "h-4 w-3/4" })]
		}, i))]
	}) : fetchError ? /* @__PURE__ */ jsx("div", {
		role: "alert",
		className: "rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive",
		children: fetchError
	}) : children ? /* @__PURE__ */ jsx(ShowProvider, {
		data: remoteRecord,
		children
	}) : /* @__PURE__ */ jsx(ShowList, {
		fields: resolvedFields,
		columns,
		variant
	});
	if (mode === "sheet") return /* @__PURE__ */ jsx(Sheet, {
		open,
		onOpenChange,
		position: sheetPosition,
		size,
		title,
		description,
		footer: footer ?? defaultFooter,
		children: body
	});
	return /* @__PURE__ */ jsx(Modal, {
		open,
		onOpenChange,
		size,
		title,
		description,
		footer: footer ?? defaultFooter,
		children: body
	});
}
var COLUMN_CLASSES = {
	1: "grid-cols-1",
	2: "grid-cols-1 sm:grid-cols-2",
	3: "grid-cols-1 sm:grid-cols-2 lg:grid-cols-3",
	4: "grid-cols-1 sm:grid-cols-2 lg:grid-cols-4"
};
var FULL_WIDTH_SPAN = {
	1: "",
	2: "sm:col-span-2",
	3: "sm:col-span-2 lg:col-span-3",
	4: "sm:col-span-2 lg:col-span-4"
};
var ShowList = React$1.forwardRef(function ShowList({ fields, columns = 2, variant = "cards", className, ...props }, ref) {
	const itemVariantClass = variant === "bordered" ? "py-2.5 border-b border-border/70 space-y-1" : variant === "minimal" ? "py-1 space-y-1" : variant === "flat" ? "rounded-lg bg-muted/40 p-3 space-y-1" : "rounded-xl border border-border/70 bg-muted/20 p-3 space-y-1";
	return /* @__PURE__ */ jsx("dl", {
		ref,
		className: cn("vibe-show-list grid gap-3.5", COLUMN_CLASSES[columns], className),
		...props,
		children: fields.map((field, idx) => {
			const isEmptyVal = field.value === null || field.value === void 0 || field.value === "";
			const renderedVal = isEmptyVal ? "—" : field.value;
			return /* @__PURE__ */ jsxs("div", {
				className: cn(itemVariantClass, field.fullWidth && FULL_WIDTH_SPAN[columns]),
				children: [/* @__PURE__ */ jsx("dt", {
					className: "text-[11px] font-semibold uppercase tracking-wider text-muted-foreground",
					children: field.label
				}), /* @__PURE__ */ jsx("dd", {
					className: cn("text-sm text-foreground break-words", field.mono && "font-mono text-xs"),
					children: field.badge && !isEmptyVal ? /* @__PURE__ */ jsx(Badge, {
						variant: "secondary",
						size: "sm",
						children: renderedVal
					}) : renderedVal
				})]
			}, `${field.label}-${idx}`);
		})
	});
});
ShowList.displayName = "ShowList";
var URL_ATTRS = /* @__PURE__ */ new Set([
	"href",
	"src",
	"action",
	"formaction",
	"poster"
]);
var Show = React$1.forwardRef(function Show({ as: Component = "span", field, record, value, attr, empty = "—", format = "text", locale = "en-US", currency = "USD", className, children, ...props }, ref) {
	const ctxData = useShowData();
	const resolvedSource = record ?? ctxData;
	const rawValue = value !== void 0 ? value : field && resolvedSource ? getByPath(resolvedSource, field) : void 0;
	if (attr) {
		const attrLower = attr.toLowerCase();
		const attrString = rawValue !== void 0 && rawValue !== null ? String(rawValue) : "";
		const safeAttrValue = URL_ATTRS.has(attrLower) ? isSafeUrl(attrString, attrLower === "src") ? attrString : void 0 : rawValue !== void 0 && rawValue !== null ? attrString : void 0;
		const boundProps = {
			...props,
			...safeAttrValue !== void 0 ? { [attr]: safeAttrValue } : {}
		};
		return /* @__PURE__ */ jsx(Component, {
			ref,
			className: cn("vibe-show", className),
			...boundProps,
			children
		});
	}
	const formatted = rawValue !== void 0 && rawValue !== null && rawValue !== "" ? formatShowValue(rawValue, format, locale, currency) : void 0;
	const content = children ?? (formatted !== void 0 ? formatted : empty);
	return /* @__PURE__ */ jsx(Component, {
		ref,
		className: cn("vibe-show", className),
		...props,
		children: content
	});
});
Show.displayName = "Show";
function ShowEachInner({ items, path, record, as: Component = "div", empty = "No items available.", emptyColSpan, className, children, ...props }, ref) {
	const ctxData = useShowData();
	const resolvedFromPath = items === void 0 && path ? getByPath(record ?? ctxData, path) : items;
	const list = Array.isArray(resolvedFromPath) ? resolvedFromPath : [];
	if (list.length === 0) {
		if (Component === "tbody") return /* @__PURE__ */ jsx("tbody", {
			ref,
			className: cn("vibe-show-each", className),
			...props,
			children: /* @__PURE__ */ jsx("tr", {
				className: "vibe-show-empty",
				children: /* @__PURE__ */ jsx("td", {
					colSpan: emptyColSpan,
					className: "py-4 text-center text-xs text-muted-foreground",
					children: empty
				})
			})
		});
		if (Component === "ul" || Component === "ol") return React$1.createElement(Component, {
			ref,
			className: cn("vibe-show-each", className),
			...props
		}, /* @__PURE__ */ jsx("li", {
			className: "vibe-show-empty py-4 text-center text-xs text-muted-foreground list-none",
			children: empty
		}));
		return /* @__PURE__ */ jsx(Component, {
			ref,
			className: cn("vibe-show-each", className),
			...props,
			children: /* @__PURE__ */ jsx("div", {
				className: "vibe-show-empty py-4 text-center text-xs text-muted-foreground",
				children: empty
			})
		});
	}
	return /* @__PURE__ */ jsx(Component, {
		ref,
		className: cn("vibe-show-each", className),
		...props,
		children: list.map((item, idx) => children(item, idx))
	});
}
var ShowEach = React$1.forwardRef(ShowEachInner);
ShowEach.displayName = "ShowEach";
//#endregion
export { Show, ShowEach, ShowList, ShowModal, ShowProvider, useShowData };
