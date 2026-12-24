'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage, buildDescribedBy } from "./Field.js";
import { useOptionalVibeToast } from "./Toast.js";
import { useFieldError } from "./Form.js";
import { DateTime } from "./DateTime.js";
import { Select } from "./Select.js";
import * as React$1 from "react";
import { jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Editable.tsx
var SIZE_PRESETS = {
	xs: {
		triggerHeightText: "min-h-6 py-0.5 text-xs gap-1",
		triggerPadRadius: "px-1.5 rounded-sm",
		iconBox: "size-3 [&>svg]:size-3",
		editBtn: "min-h-6 min-w-6 text-xs rounded-sm",
		actionBtn: "size-6 rounded-sm",
		actionIcon: "size-3",
		control: "h-6 px-2 text-xs rounded-sm",
		select: "h-6 pl-2 pr-6 text-xs rounded-sm",
		textarea: "px-2 py-1 text-xs rounded-sm"
	},
	sm: {
		triggerHeightText: "min-h-7 py-0.5 text-xs gap-1.5",
		triggerPadRadius: "px-2 rounded-md",
		iconBox: "size-3.5 [&>svg]:size-3.5",
		editBtn: "min-h-7 min-w-7 text-xs rounded-md",
		actionBtn: "size-7 rounded-md",
		actionIcon: "size-3.5",
		control: "h-7 px-2 text-xs rounded-md",
		select: "h-7 pl-2 pr-7 text-xs rounded-md",
		textarea: "px-2.5 py-1.5 text-xs rounded-md"
	},
	md: {
		triggerHeightText: "min-h-8 py-1 text-sm gap-1.5",
		triggerPadRadius: "px-2.5 rounded-md",
		iconBox: "size-3.5 [&>svg]:size-3.5",
		editBtn: "min-h-7 min-w-7 text-xs rounded-md",
		actionBtn: "size-8 rounded-md",
		actionIcon: "size-3.5",
		control: "h-8 px-2.5 text-sm rounded-md",
		select: "h-8 pl-2.5 pr-7 text-sm rounded-md",
		textarea: "px-2.5 py-1.5 text-sm rounded-md"
	},
	lg: {
		triggerHeightText: "min-h-9 py-1.5 text-sm gap-2",
		triggerPadRadius: "px-3 rounded-lg",
		iconBox: "size-4 [&>svg]:size-4",
		editBtn: "min-h-8 min-w-8 text-sm rounded-lg",
		actionBtn: "size-9 rounded-lg",
		actionIcon: "size-4",
		control: "h-9 px-3 text-sm rounded-lg",
		select: "h-9 pl-3 pr-8 text-sm rounded-lg",
		textarea: "px-3 py-2 text-sm rounded-lg"
	},
	xl: {
		triggerHeightText: "min-h-10 py-2 text-base gap-2",
		triggerPadRadius: "px-3.5 rounded-xl",
		iconBox: "size-4 [&>svg]:size-4",
		editBtn: "min-h-9 min-w-9 text-sm rounded-xl",
		actionBtn: "size-10 rounded-xl",
		actionIcon: "size-4",
		control: "h-10 px-3.5 text-base rounded-xl",
		select: "h-10 pl-3.5 pr-9 text-base rounded-xl",
		textarea: "px-3.5 py-2.5 text-base rounded-xl"
	}
};
var EDITABLE_VARIANTS = {
	ghost: "border border-transparent hover:bg-muted/70 hover:text-foreground",
	outline: "border border-border/80 bg-background hover:border-primary/50 hover:bg-muted/30 shadow-2xs",
	underline: "border-b border-dashed border-muted-foreground/45 rounded-none px-0.5 hover:border-primary hover:bg-muted/40",
	flush: "border border-transparent px-1.5 hover:bg-muted/60 rounded-md"
};
var CONTROL_BASE_CLASSES = "w-full min-w-0 border border-input bg-background text-foreground placeholder:text-muted-foreground shadow-2xs transition-colors focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:outline-none focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20";
var ERROR_CONTROL_CLASSES = "border-destructive focus:border-destructive focus:ring-destructive/20 focus-visible:border-destructive focus-visible:ring-destructive/20";
function syncTextareaHeight(el, enabled, supportsFieldSizing) {
	if (!el || !enabled || supportsFieldSizing) return;
	el.style.height = "auto";
	el.style.height = `${Math.max(el.scrollHeight, 36)}px`;
}
var Editable = React$1.forwardRef(function Editable({ id, name, label, description, error, errorName, value, defaultValue = "", displayValue, display, prefix, suffix, onValueChange, onSave, onEditStart, onSaved, onCancel, onError, type = "text", options = [], native = false, searchable = false, clearable = false, block = false, formatDisplay, renderEditor, placeholder = "Enter value...", emptyText = "Click to edit", variant = "ghost", size = "md", trigger = "click", icon, showEditIcon = true, editLabel = "Edit", actions = false, actionLayout = "auto", saveLabel = "Save", cancelLabel = "Cancel", saveOnBlur = "auto", saveOnChange = "auto", submitOnEnter = true, autoResize = true, rows = 3, savedToast = false, required = false, disabled = false, readOnly = false, wrapperClassName, className, "aria-label": ariaLabelProp }, forwardedRef) {
	const reactId = React$1.useId();
	const fieldId = id ?? name ?? `vibe-editable-${reactId}`;
	const toast = useOptionalVibeToast();
	const formError = useFieldError(errorName ?? name ?? "");
	const [internalError, setInternalError] = React$1.useState(null);
	const resolvedError = error ?? internalError ?? formError;
	const hasError = Boolean(resolvedError);
	const describedBy = buildDescribedBy(fieldId, {
		error: resolvedError,
		description
	});
	const [uncontrolled, setUncontrolled] = React$1.useState(defaultValue);
	const current = value !== void 0 ? value : uncontrolled;
	const [editing, setEditing] = React$1.useState(false);
	const [draft, setDraft] = React$1.useState(current);
	const [saving, setSaving] = React$1.useState(false);
	const [statusMessage, setStatusMessage] = React$1.useState("");
	const hostRef = React$1.useRef(null);
	const setHostRef = React$1.useCallback((node) => {
		hostRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef) forwardedRef.current = node;
	}, [forwardedRef]);
	const triggerRef = React$1.useRef(null);
	const editorContainerRef = React$1.useRef(null);
	const textInputRef = React$1.useRef(null);
	const textareaRef = React$1.useRef(null);
	const composingRef = React$1.useRef(false);
	const [supportsFieldSizing, setSupportsFieldSizing] = React$1.useState(false);
	React$1.useEffect(() => {
		if (typeof CSS !== "undefined" && typeof CSS.supports === "function") setSupportsFieldSizing(CSS.supports("field-sizing", "content"));
	}, []);
	React$1.useEffect(() => {
		if (!editing) setDraft(current);
	}, [current, editing]);
	const resolvedSaveOnBlur = saveOnBlur === "auto" ? !actions : Boolean(saveOnBlur);
	const resolvedSaveOnChange = saveOnChange === "auto" ? !actions && (type === "select" || type === "date" || type === "datetime" || type === "time") : Boolean(saveOnChange);
	const resolvedActionLayout = actionLayout === "auto" ? type === "textarea" ? "below" : "inline" : actionLayout;
	React$1.useEffect(() => {
		if (!editing || !hostRef.current) return;
		const container = hostRef.current.closest("td, .vibe-table-cell, .vibe-card");
		if (!container) return;
		container.classList.add("relative", "z-30");
		return () => {
			container.classList.remove("z-30");
		};
	}, [editing]);
	const restoreTriggerFocus = React$1.useCallback(() => {
		if (typeof requestAnimationFrame === "undefined") return;
		requestAnimationFrame(() => {
			try {
				triggerRef.current?.focus({ preventScroll: true });
			} catch {
				triggerRef.current?.focus();
			}
		});
	}, []);
	const cancel = React$1.useCallback((restoreFocus = true) => {
		setDraft(current);
		setInternalError(null);
		setEditing(false);
		onCancel?.();
		if (restoreFocus) restoreTriggerFocus();
	}, [
		current,
		onCancel,
		restoreTriggerFocus
	]);
	const commit = React$1.useCallback(async (nextValue, { fromBlur = false } = {}) => {
		if (saving) return;
		const targetValue = nextValue !== void 0 ? nextValue : draft;
		if (fromBlur && targetValue === current && !internalError) {
			cancel(false);
			return;
		}
		const activeCtrl = textInputRef.current ?? textareaRef.current;
		if (activeCtrl && typeof activeCtrl.checkValidity === "function" && !activeCtrl.checkValidity()) {
			const msg = activeCtrl.validationMessage || "Invalid value.";
			setInternalError(msg);
			onError?.(msg, null);
			activeCtrl.focus();
			return;
		}
		if (targetValue === current && !internalError) {
			cancel(!fromBlur);
			return;
		}
		setInternalError(null);
		setSaving(true);
		setStatusMessage("Saving...");
		try {
			await onSave?.(targetValue);
			if (value === void 0) setUncontrolled(targetValue);
			onValueChange?.(targetValue);
			setEditing(false);
			setStatusMessage("Saved");
			if (!fromBlur) restoreTriggerFocus();
			if (savedToast && toast) {
				const msg = typeof savedToast === "string" && savedToast.trim() !== "" ? savedToast : "Changes saved successfully.";
				toast.success(msg);
			}
			onSaved?.(targetValue);
		} catch (err) {
			const message = err instanceof Error ? err.message : String(err || "Validation failed.");
			setInternalError(message);
			setStatusMessage("");
			onError?.(message, err);
			if (savedToast && toast) toast.error(message);
		} finally {
			setSaving(false);
		}
	}, [
		cancel,
		current,
		draft,
		internalError,
		onError,
		onSave,
		onSaved,
		onValueChange,
		restoreTriggerFocus,
		savedToast,
		saving,
		toast,
		value
	]);
	const isRichPicker = Boolean(renderEditor) || !native && (type === "select" || type === "date" || type === "datetime" || type === "time");
	React$1.useEffect(() => {
		if (!editing) return;
		if (type === "textarea" && textareaRef.current) {
			try {
				textareaRef.current.focus({ preventScroll: true });
			} catch {
				textareaRef.current.focus();
			}
			syncTextareaHeight(textareaRef.current, autoResize, supportsFieldSizing);
		} else if (textInputRef.current) {
			try {
				textInputRef.current.focus({ preventScroll: true });
			} catch {
				textInputRef.current.focus();
			}
			if ([
				"text",
				"email",
				"url",
				"tel"
			].includes(type)) try {
				textInputRef.current.select();
			} catch {}
		}
	}, [
		autoResize,
		editing,
		supportsFieldSizing,
		type
	]);
	React$1.useEffect(() => {
		if (!editing || !isRichPicker || !resolvedSaveOnBlur) return;
		const onPointerDownOutside = (event) => {
			const target = event.target;
			if (editorContainerRef.current && target && !editorContainerRef.current.contains(target)) {
				if (target.closest(".vibe-select-dropdown, .vibe-date-time-panel")) return;
				commit(void 0, { fromBlur: true });
			}
		};
		document.addEventListener("mousedown", onPointerDownOutside);
		return () => {
			document.removeEventListener("mousedown", onPointerDownOutside);
		};
	}, [
		commit,
		editing,
		isRichPicker,
		resolvedSaveOnBlur
	]);
	React$1.useEffect(() => {
		if (!editing || !isRichPicker) return;
		const onEscape = (event) => {
			if (event.isComposing || event.keyCode === 229 || composingRef.current) return;
			if (event.key === "Escape") {
				if (event.defaultPrevented) return;
				if (editorContainerRef.current?.querySelector(".vibe-select-dropdown, .vibe-date-time-panel")) return;
				event.preventDefault();
				cancel(true);
			}
		};
		document.addEventListener("keydown", onEscape);
		return () => {
			document.removeEventListener("keydown", onEscape);
		};
	}, [
		cancel,
		editing,
		isRichPicker
	]);
	const sizePreset = SIZE_PRESETS[size] ?? SIZE_PRESETS.md;
	const isInteractive = !disabled && !readOnly;
	const selectLabel = type === "select" ? options.find((o) => o.value === current)?.label ?? current : current;
	const computedDisplay = display !== void 0 && display !== null ? display : formatDisplay ? formatDisplay(current) : displayValue !== void 0 && displayValue !== null ? displayValue : selectLabel;
	const isEmpty = display === void 0 && displayValue === void 0 && !formatDisplay && String(selectLabel ?? "").trim() === "";
	const renderedIdle = isEmpty ? emptyText : computedDisplay;
	const beginEdit = () => {
		if (!isInteractive) return;
		setInternalError(null);
		setDraft(current);
		setEditing(true);
		onEditStart?.();
	};
	const showIconMode = showEditIcon === false ? "none" : showEditIcon === "hover" ? "hover" : "always";
	const hasCustomIcon = icon !== void 0 && icon !== null && icon !== false && showIconMode !== "none";
	const iconVisibilityClasses = showIconMode === "always" ? "opacity-65 group-hover/editable:opacity-100" : "opacity-0 group-hover/editable:opacity-75 group-focus-within/editable:opacity-100";
	const triggerSizeClasses = `${sizePreset.triggerHeightText}${variant === "flush" ? "" : ` ${sizePreset.triggerPadRadius}`}`;
	const controlMinWidthClass = block ? "min-w-0" : "min-w-36 sm:min-w-44";
	const textFlowClass = type === "textarea" ? "whitespace-pre-line break-words" : block ? "truncate" : "whitespace-nowrap";
	const labelText = typeof label === "string" && label ? `${label}: ` : "";
	const resolvedAriaLabel = ariaLabelProp ?? `${editLabel} ${labelText}${typeof renderedIdle === "string" ? renderedIdle : String(selectLabel || emptyText)}`.trim();
	return /* @__PURE__ */ jsxs("div", {
		ref: setHostRef,
		"vibe:editable": "",
		...size !== "md" ? { "vibe:editable:size": size } : {},
		className: cn("vibe-editable", `vibe-editable-${size}`, "relative group/editable max-w-full", block ? "flex flex-col w-full" : "inline-flex flex-col align-middle", editing && "is-editing", saving && "is-loading", disabled && "opacity-55 pointer-events-none", wrapperClassName),
		children: [
			/* @__PURE__ */ jsx("span", {
				className: "sr-only",
				role: "status",
				"aria-live": "polite",
				"aria-atomic": "true",
				children: statusMessage
			}),
			/* @__PURE__ */ jsx(FieldLabel, {
				htmlFor: fieldId,
				label,
				required,
				description,
				descriptionId: description ? `${fieldId}-description` : void 0
			}),
			name ? /* @__PURE__ */ jsx("input", {
				type: "hidden",
				name,
				value: current,
				className: "vibe-editable-input-hidden"
			}) : null,
			!editing ? !isInteractive ? /* @__PURE__ */ jsxs("span", {
				className: cn("vibe-editable-static inline-flex items-center max-w-full text-foreground", triggerSizeClasses, block && "w-full", className),
				children: [
					prefix ? /* @__PURE__ */ jsx("span", {
						className: "vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground",
						children: prefix
					}) : null,
					/* @__PURE__ */ jsx("span", {
						className: cn("vibe-editable-text min-w-0", textFlowClass, isEmpty && "text-muted-foreground italic"),
						children: renderedIdle
					}),
					suffix ? /* @__PURE__ */ jsx("span", {
						className: "vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground",
						children: suffix
					}) : null
				]
			}) : trigger === "button" ? /* @__PURE__ */ jsxs("span", {
				className: cn("vibe-editable-display-wrap inline-flex items-center gap-1.5 max-w-full", block && "w-full justify-between"),
				children: [
					prefix ? /* @__PURE__ */ jsx("span", {
						className: "vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground",
						children: prefix
					}) : null,
					/* @__PURE__ */ jsx("span", {
						className: cn("vibe-editable-text min-w-0", textFlowClass, isEmpty ? "text-muted-foreground italic" : "text-foreground"),
						children: renderedIdle
					}),
					suffix ? /* @__PURE__ */ jsx("span", {
						className: "vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground",
						children: suffix
					}) : null,
					/* @__PURE__ */ jsx("button", {
						ref: triggerRef,
						id: fieldId,
						type: "button",
						onClick: beginEdit,
						"aria-label": resolvedAriaLabel,
						"aria-expanded": false,
						"aria-invalid": hasError ? "true" : void 0,
						"aria-describedby": describedBy,
						className: cn("vibe-editable-trigger inline-flex items-center justify-center gap-1 shrink-0 border text-muted-foreground hover:text-foreground hover:bg-muted/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer", hasCustomIcon ? "border-transparent" : "border-border/80 bg-background px-2 font-medium shadow-2xs", sizePreset.editBtn, hasError && "border-destructive", className),
						children: hasCustomIcon ? /* @__PURE__ */ jsx("span", {
							className: cn("vibe-editable-icon inline-flex items-center justify-center shrink-0 [&>svg]:shrink-0", sizePreset.iconBox),
							"aria-hidden": "true",
							children: icon
						}) : /* @__PURE__ */ jsx("span", { children: editLabel })
					})
				]
			}) : /* @__PURE__ */ jsxs("button", {
				ref: triggerRef,
				id: fieldId,
				type: "button",
				onClick: () => trigger === "click" && beginEdit(),
				onDoubleClick: () => trigger === "dblclick" && beginEdit(),
				"aria-label": resolvedAriaLabel,
				"aria-expanded": false,
				"aria-invalid": hasError ? "true" : void 0,
				"aria-describedby": describedBy,
				className: cn("vibe-editable-trigger inline-flex items-center max-w-full text-left text-foreground transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", triggerSizeClasses, EDITABLE_VARIANTS[variant] ?? EDITABLE_VARIANTS.ghost, block && "w-full justify-between", hasError && "border-destructive", className),
				children: [
					prefix ? /* @__PURE__ */ jsx("span", {
						className: "vibe-editable-prefix inline-flex items-center shrink-0 text-muted-foreground",
						children: prefix
					}) : null,
					/* @__PURE__ */ jsx("span", {
						className: cn("vibe-editable-text min-w-0", textFlowClass, isEmpty && "text-muted-foreground italic"),
						children: renderedIdle
					}),
					suffix ? /* @__PURE__ */ jsx("span", {
						className: "vibe-editable-suffix inline-flex items-center shrink-0 text-muted-foreground",
						children: suffix
					}) : null,
					hasCustomIcon ? /* @__PURE__ */ jsx("span", {
						className: cn("vibe-editable-icon inline-flex items-center justify-center shrink-0 text-muted-foreground transition-opacity [&>svg]:shrink-0", iconVisibilityClasses, sizePreset.iconBox),
						"aria-hidden": "true",
						children: icon
					}) : null
				]
			}) : /* @__PURE__ */ jsxs("div", {
				ref: editorContainerRef,
				role: "group",
				onCompositionStart: () => {
					composingRef.current = true;
				},
				onCompositionEnd: () => {
					composingRef.current = false;
				},
				className: cn("vibe-editable-editor flex w-full min-w-0", resolvedActionLayout === "below" ? "flex-col items-stretch gap-1.5" : "items-center gap-1"),
				children: [/* @__PURE__ */ jsx("div", {
					className: cn("vibe-editable-control-wrap flex-1 min-w-0", controlMinWidthClass),
					children: renderEditor ? renderEditor({
						id: fieldId,
						value: draft,
						setValue: (nextVal) => {
							setInternalError(null);
							setDraft(nextVal);
						},
						commit: (nextVal) => commit(nextVal),
						cancel: () => cancel(true),
						saving,
						error: resolvedError,
						describedBy
					}) : type === "textarea" ? /* @__PURE__ */ jsx("textarea", {
						ref: textareaRef,
						id: fieldId,
						rows,
						required,
						value: draft,
						disabled: saving,
						placeholder,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onChange: (e) => {
							setInternalError(null);
							setDraft(e.currentTarget.value);
							syncTextareaHeight(e.currentTarget, autoResize, supportsFieldSizing);
						},
						onBlur: () => resolvedSaveOnBlur && void commit(void 0, { fromBlur: true }),
						onKeyDown: (e) => {
							if (e.nativeEvent.isComposing || e.keyCode === 229 || composingRef.current) return;
							if (e.key === "Escape") {
								e.preventDefault();
								e.stopPropagation();
								cancel(true);
							} else if (e.key === "Enter") {
								if (e.shiftKey && !e.ctrlKey && !e.metaKey) return;
								if (!(submitOnEnter || e.ctrlKey || e.metaKey)) return;
								e.preventDefault();
								e.stopPropagation();
								commit();
							}
						},
						className: cn(CONTROL_BASE_CLASSES, sizePreset.textarea, autoResize && supportsFieldSizing && "field-sizing-content", hasError && ERROR_CONTROL_CLASSES, "resize-y min-h-[2.5rem]")
					}) : type === "select" && !native ? /* @__PURE__ */ jsx(Select, {
						id: fieldId,
						value: draft,
						options,
						searchable,
						clearable,
						defaultOpen: true,
						size,
						disabled: saving,
						error: hasError ? true : void 0,
						placeholder,
						onValueChange: (next) => {
							const nextStr = typeof next === "string" ? next : next[0] ?? "";
							setDraft(nextStr);
							setInternalError(null);
							if (resolvedSaveOnChange) commit(nextStr);
						}
					}) : type === "select" ? /* @__PURE__ */ jsx("select", {
						id: fieldId,
						autoFocus: true,
						required,
						value: draft,
						disabled: saving,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onChange: (e) => {
							const next = e.currentTarget.value;
							setDraft(next);
							setInternalError(null);
							if (resolvedSaveOnChange) commit(next);
						},
						onBlur: () => resolvedSaveOnBlur && void commit(void 0, { fromBlur: true }),
						onKeyDown: (e) => {
							if (e.nativeEvent.isComposing || e.keyCode === 229 || composingRef.current) return;
							if (e.key === "Escape") {
								e.preventDefault();
								e.stopPropagation();
								cancel(true);
							} else if (e.key === "Enter" && submitOnEnter) {
								e.preventDefault();
								e.stopPropagation();
								commit();
							}
						},
						className: cn(CONTROL_BASE_CLASSES, sizePreset.select, hasError && ERROR_CONTROL_CLASSES, "cursor-pointer"),
						children: options.map((opt) => /* @__PURE__ */ jsx("option", {
							value: opt.value,
							children: opt.label
						}, opt.value))
					}) : (type === "date" || type === "datetime" || type === "time") && !native ? /* @__PURE__ */ jsx(DateTime, {
						id: fieldId,
						type: type === "date" ? "single" : type,
						value: draft,
						size,
						clearable,
						defaultOpen: true,
						disabled: saving,
						error: hasError ? true : void 0,
						placeholder,
						onValueChange: (next) => {
							const nextStr = typeof next === "string" ? next : next[0] ?? "";
							setDraft(nextStr);
							setInternalError(null);
							if (resolvedSaveOnChange && (type === "date" || saveOnChange === true)) commit(nextStr);
						}
					}) : /* @__PURE__ */ jsx("input", {
						ref: textInputRef,
						id: fieldId,
						required,
						type: type === "datetime" ? "datetime-local" : type,
						value: draft,
						disabled: saving,
						placeholder,
						"aria-invalid": hasError ? "true" : "false",
						"aria-describedby": describedBy,
						onChange: (e) => {
							setInternalError(null);
							setDraft(e.currentTarget.value);
						},
						onBlur: () => resolvedSaveOnBlur && void commit(void 0, { fromBlur: true }),
						onKeyDown: (e) => {
							if (e.nativeEvent.isComposing || e.keyCode === 229 || composingRef.current) return;
							if (e.key === "Escape") {
								e.preventDefault();
								e.stopPropagation();
								cancel(true);
							} else if (e.key === "Enter" && submitOnEnter) {
								e.preventDefault();
								e.stopPropagation();
								commit();
							}
						},
						className: cn(CONTROL_BASE_CLASSES, sizePreset.control, hasError && ERROR_CONTROL_CLASSES)
					})
				}), actions ? /* @__PURE__ */ jsxs("div", {
					className: cn("vibe-editable-actions inline-flex items-center gap-1 shrink-0", resolvedActionLayout === "below" && "justify-end"),
					children: [/* @__PURE__ */ jsx("button", {
						type: "button",
						"aria-label": saveLabel,
						title: saveLabel,
						"aria-busy": saving,
						disabled: saving,
						onMouseDown: (e) => e.preventDefault(),
						onClick: () => void commit(),
						className: cn("vibe-editable-save inline-flex items-center justify-center shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-50", sizePreset.actionBtn),
						children: saving ? /* @__PURE__ */ jsxs("svg", {
							className: cn("animate-spin", sizePreset.actionIcon),
							viewBox: "0 0 24 24",
							fill: "none",
							"aria-hidden": "true",
							children: [/* @__PURE__ */ jsx("circle", {
								cx: "12",
								cy: "12",
								r: "9",
								stroke: "currentColor",
								strokeWidth: "2.5",
								className: "opacity-25"
							}), /* @__PURE__ */ jsx("path", {
								d: "M12 3a9 9 0 0 1 9 9",
								stroke: "currentColor",
								strokeWidth: "2.5",
								strokeLinecap: "round"
							})]
						}) : /* @__PURE__ */ jsx("svg", {
							className: sizePreset.actionIcon,
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M20 6 9 17l-5-5" })
						})
					}), /* @__PURE__ */ jsx("button", {
						type: "button",
						"aria-label": cancelLabel,
						title: cancelLabel,
						disabled: saving,
						onMouseDown: (e) => e.preventDefault(),
						onClick: () => cancel(true),
						className: cn("vibe-editable-cancel inline-flex items-center justify-center shrink-0 border border-border bg-background text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-50", sizePreset.actionBtn),
						children: /* @__PURE__ */ jsx("svg", {
							className: sizePreset.actionIcon,
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "M18 6 6 18M6 6l12 12" })
						})
					})]
				}) : null]
			}),
			/* @__PURE__ */ jsx(FieldMessage, {
				id: fieldId,
				error: resolvedError,
				marginClassName: "mt-1",
				className: "vibe-editable-error"
			})
		]
	});
});
Editable.displayName = "Editable";
//#endregion
export { Editable };
