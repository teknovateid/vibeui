'use client';
import { cn } from "../lib/cn.js";
import { FieldLabel, FieldMessage } from "./Field.js";
import { useOptionalVibeAlert } from "../lib/alert-context.js";
import { Button } from "./Button.js";
import { Empty } from "./Empty.js";
import { useFieldError } from "./Form.js";
import { Input } from "./Input.js";
import { DateTime } from "./DateTime.js";
import { Select } from "./Select.js";
import { Checkbox } from "./Checkbox.js";
import { Switch } from "./Switch.js";
import { Textarea } from "./Textarea.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/DynamicForm.tsx
var VARIANT_CLASSES = {
	card: "vibe-dynamic-form-card group/df-row w-full border border-border bg-card text-card-foreground shadow-2xs relative transition-all duration-150 focus-within:z-30",
	bordered: "vibe-dynamic-form-card group/df-row w-full border border-border bg-background p-4 relative transition-all duration-150 focus-within:z-30",
	table: "group/df-row py-3 px-4 border-b border-border last:border-b-0 flex flex-col sm:flex-row sm:items-end gap-3 relative transition-all duration-150 focus-within:z-30",
	ghost: "group/df-row w-full border-b border-border/60 pb-4 pt-2 relative transition-all duration-150 focus-within:z-30"
};
var DynamicFormRow = React$1.forwardRef(function DynamicFormRow({ index, total, rowId, title, variant = "card", dragHandle = "visible", collapsible = false, collapsed = false, onToggleCollapse, allowReorder = true, allowDuplicate = true, canRemove = true, canAddMore = true, draggable = false, isDragged = false, isDragOver = false, dragOffsetY = 0, dropIndicator = null, onDragHandlePointerDown, onDragStart, onDragEnd, onDragOver, onDragLeave, onDrop, onMoveUp, onMoveDown, onDuplicate, onRemove, children }, ref) {
	const gripElement = allowReorder && dragHandle !== "hidden" ? /* @__PURE__ */ jsx("span", {
		onPointerDown: allowReorder ? onDragHandlePointerDown : void 0,
		className: cn("vibe-drag-handle text-muted-foreground/60 hover:text-foreground cursor-grab active:cursor-grabbing select-none touch-none transition-opacity p-0.5 rounded", dragHandle === "hover" && "opacity-100 md:opacity-0 md:group-hover/df-row:opacity-100 md:group-focus-within/df-row:opacity-100"),
		"aria-hidden": "true",
		children: /* @__PURE__ */ jsxs("svg", {
			className: "size-3.5",
			viewBox: "0 0 24 24",
			fill: "currentColor",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx("circle", {
					cx: "9",
					cy: "6",
					r: "1.5"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "15",
					cy: "6",
					r: "1.5"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "9",
					cy: "12",
					r: "1.5"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "15",
					cy: "12",
					r: "1.5"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "9",
					cy: "18",
					r: "1.5"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "15",
					cy: "18",
					r: "1.5"
				})
			]
		})
	}) : null;
	const actionButtons = /* @__PURE__ */ jsxs("div", {
		className: "flex items-center gap-1 shrink-0",
		children: [
			allowReorder ? /* @__PURE__ */ jsxs(Fragment, { children: [
				/* @__PURE__ */ jsx(Button, {
					type: "button",
					variant: "ghost",
					size: "icon-xs",
					"aria-label": "Move row up",
					disabled: index === 0,
					onClick: onMoveUp,
					className: "vibe-dynamic-form-move-up",
					children: /* @__PURE__ */ jsx("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: 2,
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "m18 15-6-6-6 6" })
					})
				}),
				/* @__PURE__ */ jsx(Button, {
					type: "button",
					variant: "ghost",
					size: "icon-xs",
					"aria-label": "Move row down",
					disabled: index === total - 1,
					onClick: onMoveDown,
					className: "vibe-dynamic-form-move-down",
					children: /* @__PURE__ */ jsx("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "none",
						stroke: "currentColor",
						strokeWidth: 2,
						strokeLinecap: "round",
						strokeLinejoin: "round",
						"aria-hidden": "true",
						children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
					})
				}),
				/* @__PURE__ */ jsx("span", {
					className: "w-px h-3.5 bg-border mx-0.5",
					"aria-hidden": "true"
				})
			] }) : null,
			allowDuplicate ? /* @__PURE__ */ jsx(Button, {
				type: "button",
				variant: "ghost",
				size: "icon-xs",
				"aria-label": "Duplicate row",
				disabled: !canAddMore,
				onClick: onDuplicate,
				className: "vibe-dynamic-form-duplicate",
				children: /* @__PURE__ */ jsxs("svg", {
					className: "size-3.5",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 1.75,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: [/* @__PURE__ */ jsx("rect", {
						x: "9",
						y: "9",
						width: "13",
						height: "13",
						rx: "2"
					}), /* @__PURE__ */ jsx("path", { d: "M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" })]
				})
			}) : null,
			collapsible ? /* @__PURE__ */ jsx(Button, {
				type: "button",
				variant: "ghost",
				size: "icon-xs",
				"aria-label": collapsed ? "Expand row" : "Collapse row",
				"aria-expanded": !collapsed,
				onClick: onToggleCollapse,
				className: "vibe-dynamic-form-collapse",
				children: /* @__PURE__ */ jsx("svg", {
					className: cn("vibe-dynamic-form-chevron size-3.5 transition-transform duration-200", collapsed && "-rotate-90"),
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 1.75,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
				})
			}) : null,
			/* @__PURE__ */ jsx(Button, {
				type: "button",
				variant: "ghost",
				size: "icon-xs",
				"aria-label": "Remove row",
				disabled: !canRemove,
				onClick: onRemove,
				className: "vibe-dynamic-form-delete text-destructive/80 hover:text-destructive hover:bg-destructive/10",
				children: /* @__PURE__ */ jsx("svg", {
					className: "size-3.5",
					viewBox: "0 0 24 24",
					fill: "none",
					stroke: "currentColor",
					strokeWidth: 1.5,
					strokeLinecap: "round",
					strokeLinejoin: "round",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsx("path", { d: "M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" })
				})
			})
		]
	});
	const dragTransformStyle = isDragged ? { transform: `translate3d(0, ${dragOffsetY}px, 0) scale(1.01)` } : void 0;
	if (variant === "table") return /* @__PURE__ */ jsxs("div", {
		ref,
		"data-df-row-id": rowId,
		draggable: draggable || void 0,
		onDragStart,
		onDragEnd,
		onDragOver,
		onDragLeave,
		onDrop,
		style: dragTransformStyle,
		className: cn(VARIANT_CLASSES.table, "relative", isDragged && "transition-none z-20 shadow-lg opacity-95 ring-2 ring-primary/40 bg-card", isDragOver && !dropIndicator && "ring-2 ring-primary/40 bg-primary/5", dropIndicator === "before" && "before:content-[\"\"] before:absolute before:inset-x-2 before:-top-0.5 before:h-0.5 before:rounded-full before:bg-primary before:pointer-events-none", dropIndicator === "after" && "after:content-[\"\"] after:absolute after:inset-x-2 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-primary after:pointer-events-none"),
		children: [
			/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2 shrink-0 sm:self-center",
				children: [gripElement, /* @__PURE__ */ jsxs("span", {
					className: "vibe-dynamic-form-badge inline-flex items-center justify-center text-xs font-mono font-bold px-2 py-1 rounded bg-muted text-muted-foreground shrink-0",
					children: ["#", index + 1]
				})]
			}),
			!collapsed ? /* @__PURE__ */ jsx("div", {
				className: "flex-1 min-w-0",
				children
			}) : /* @__PURE__ */ jsx("div", {
				className: "flex-1 text-xs text-muted-foreground italic",
				children: "Collapsed"
			}),
			actionButtons
		]
	});
	const isCard = variant === "card";
	return /* @__PURE__ */ jsxs("div", {
		ref,
		"data-df-row-id": rowId,
		draggable: draggable || void 0,
		onDragStart,
		onDragEnd,
		onDragOver,
		onDragLeave,
		onDrop,
		style: dragTransformStyle,
		className: cn(VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.card, "relative", isDragged && "transition-none z-20 shadow-lg opacity-95 ring-2 ring-primary/40", isDragOver && !dropIndicator && "ring-2 ring-primary/40 border-primary", dropIndicator === "before" && "before:content-[\"\"] before:absolute before:inset-x-1 before:-top-2 before:h-0.5 before:rounded-full before:bg-primary before:pointer-events-none", dropIndicator === "after" && "after:content-[\"\"] after:absolute after:inset-x-1 after:-bottom-2 after:h-0.5 after:rounded-full after:bg-primary after:pointer-events-none"),
		children: [/* @__PURE__ */ jsxs("div", {
			onPointerDown: allowReorder ? onDragHandlePointerDown : void 0,
			className: cn("flex items-center justify-between gap-2 select-none group/header", allowReorder && "cursor-grab active:cursor-grabbing", isCard ? cn("px-4 py-2.5 bg-muted/40 border-b border-border/60 rounded-t-[inherit]", collapsed && "rounded-[inherit] border-b-0") : "pb-2 mb-3 border-b border-border/50"),
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2 min-w-0",
				children: [
					gripElement,
					/* @__PURE__ */ jsxs("span", {
						className: cn("vibe-dynamic-form-badge text-xs font-semibold font-mono shrink-0", isCard ? "inline-flex items-center justify-center text-[11px] font-bold px-2 py-0.5 rounded-md bg-primary/10 text-primary" : "text-primary"),
						children: ["#", index + 1]
					}),
					title ? /* @__PURE__ */ jsx("span", {
						className: "vibe-dynamic-form-title text-xs font-semibold text-foreground truncate",
						children: title
					}) : null
				]
			}), actionButtons]
		}), !collapsed && /* @__PURE__ */ jsx("div", {
			className: cn("vibe-dynamic-form-body", isCard && "p-4 rounded-b-[inherit]"),
			children
		})]
	});
});
DynamicFormRow.displayName = "DynamicFormRow";
function AddRowButton({ variant, size, disabled, label, onClick }) {
	return /* @__PURE__ */ jsxs(Button, {
		type: "button",
		variant: variant === "secondary" ? "secondary" : variant,
		size,
		disabled,
		onClick,
		children: [/* @__PURE__ */ jsx("svg", {
			className: "size-3.5 mr-1.5",
			viewBox: "0 0 24 24",
			fill: "none",
			stroke: "currentColor",
			strokeWidth: 1.5,
			strokeLinecap: "round",
			strokeLinejoin: "round",
			"aria-hidden": "true",
			children: /* @__PURE__ */ jsx("path", { d: "M12 5v14M5 12h14" })
		}), /* @__PURE__ */ jsx("span", { children: label })]
	});
}
var DynamicForm = React$1.forwardRef(function DynamicForm({ id, name, label, description, error, errorName, required = false, items, defaultItems, defaultCount = 1, onItemsChange, fields = [{
	name: "key",
	label: "Key",
	placeholder: "APP_ENV"
}, {
	name: "value",
	label: "Value",
	placeholder: "production"
}], schema, createItem, renderItem, min = 0, max, allowReorder = true, allowDuplicate = true, collapsible = true, confirmDelete = false, confirmDeleteTitle = "Delete row?", confirmDeleteMessage = "Are you sure you want to remove this row?", confirmDeleteText = "Delete", confirmCancelText = "Cancel", dragHandle = "visible", variant = "card", addText = "Add row", addButtonVariant = "secondary", addButtonSize = "sm", emptyTitle = "No entries yet", emptyDescription = "Add a new item to start building this collection.", itemsLabel = "items", maxReachedText, itemTitlePrefix = "Item #:index", getItemTitle, wrapperClassName, className }, forwardedRef) {
	const reactId = React$1.useId();
	const formError = useFieldError(errorName ?? name ?? "");
	const resolvedError = error !== void 0 ? error : formError;
	const vibeAlert = useOptionalVibeAlert();
	const activeFields = schema ?? fields;
	const rootRef = React$1.useRef(null);
	const setRootRef = React$1.useCallback((node) => {
		rootRef.current = node;
		if (typeof forwardedRef === "function") forwardedRef(node);
		else if (forwardedRef) forwardedRef.current = node;
	}, [forwardedRef]);
	const buildBlankItem = React$1.useCallback((idStr) => {
		if (createItem) return createItem();
		const item = { id: idStr };
		for (const f of activeFields) if (f.defaultValue !== void 0) item[f.name] = f.defaultValue;
		else if (f.type === "checkbox" || f.type === "switch") item[f.name] = false;
		return item;
	}, [createItem, activeFields]);
	const containerRef = React$1.useRef(null);
	const nextCounterRef = React$1.useRef(100);
	const [uncontrolled, setUncontrolled] = React$1.useState(() => {
		if (defaultItems) return defaultItems;
		const targetCount = Math.max(min, max !== void 0 ? Math.min(max, defaultCount) : defaultCount);
		return Array.from({ length: targetCount }, (_, i) => buildBlankItem(`${reactId}-${i}`));
	});
	const [collapsedIds, setCollapsedIds] = React$1.useState({});
	const [dragState, setDragState] = React$1.useState(null);
	const [statusMessage, setStatusMessage] = React$1.useState("");
	const pendingFocusRef = React$1.useRef(null);
	const current = items !== void 0 ? items : uncontrolled;
	const currentRef = React$1.useRef(current);
	currentRef.current = current;
	React$1.useLayoutEffect(() => {
		const pending = pendingFocusRef.current;
		if (!pending || !rootRef.current) return;
		pendingFocusRef.current = null;
		const rowEl = rootRef.current.querySelector(`[data-df-row-id="${CSS.escape ? CSS.escape(pending.itemId) : pending.itemId}"]`);
		if (!rowEl) return;
		if (typeof rowEl.scrollIntoView === "function") rowEl.scrollIntoView({
			block: "nearest",
			inline: "nearest"
		});
		const preferredSelector = pending.direction === -1 ? ".vibe-dynamic-form-move-up" : ".vibe-dynamic-form-move-down";
		const fallbackSelector = pending.direction === -1 ? ".vibe-dynamic-form-move-down" : ".vibe-dynamic-form-move-up";
		const preferred = rowEl.querySelector(preferredSelector);
		const fallback = rowEl.querySelector(fallbackSelector);
		const targetBtn = preferred && !preferred.disabled ? preferred : fallback;
		if (targetBtn) try {
			targetBtn.focus({ preventScroll: true });
		} catch {
			targetBtn.focus();
		}
	}, [current]);
	const commit = (next) => {
		if (items === void 0) setUncontrolled(next);
		onItemsChange?.(next);
	};
	const commitRef = React$1.useRef(commit);
	commitRef.current = commit;
	const nextId = () => {
		let candidate = `${reactId}-${nextCounterRef.current++}`;
		while (currentRef.current.some((item) => item.id === candidate)) candidate = `${reactId}-${nextCounterRef.current++}`;
		return candidate;
	};
	const activeDragRef = React$1.useRef(null);
	React$1.useEffect(() => {
		return () => {
			activeDragRef.current?.cleanup();
		};
	}, []);
	const handleAdd = () => {
		if (max !== void 0 && current.length >= max) return;
		const fresh = buildBlankItem(nextId());
		const next = [...current, fresh];
		commit(next);
		setStatusMessage(`Added item ${next.length} of ${next.length}.`);
	};
	const handleDuplicate = (idx) => {
		if (max !== void 0 && current.length >= max) return;
		const clone = {
			...current[idx],
			id: nextId()
		};
		const next = [
			...current.slice(0, idx + 1),
			clone,
			...current.slice(idx + 1)
		];
		commit(next);
		setStatusMessage(`Duplicated item ${idx + 1}.`);
	};
	const handleMove = (idx, dir) => {
		const target = idx + dir;
		if (target < 0 || target >= current.length) return;
		const copy = current.slice();
		const [moved] = copy.splice(idx, 1);
		copy.splice(target, 0, moved);
		pendingFocusRef.current = {
			itemId: moved.id,
			direction: dir
		};
		commit(copy);
		setStatusMessage(`Moved row to position ${target + 1} of ${copy.length}.`);
	};
	const handleDropRow = (fromIdx, toIdx) => {
		const latest = currentRef.current;
		if (fromIdx === toIdx || fromIdx < 0 || toIdx < 0 || fromIdx >= latest.length || toIdx >= latest.length) return;
		const copy = latest.slice();
		const [moved] = copy.splice(fromIdx, 1);
		copy.splice(toIdx, 0, moved);
		commitRef.current(copy);
		setStatusMessage(`Moved row to position ${toIdx + 1} of ${copy.length}.`);
	};
	const startPointerDrag = (e, itemId, fromIdx) => {
		if (!allowReorder || currentRef.current.length < 2) return;
		if (e.button > 0) return;
		if (activeDragRef.current !== null) return;
		const targetEl = e.target;
		if (targetEl && !targetEl.closest(".vibe-drag-handle") && targetEl.closest("button, a, input, select, textarea, label, [contenteditable], [role=\"button\"]")) return;
		const container = containerRef.current;
		if (!container) return;
		const rowEls = Array.from(container.querySelectorAll(":scope > [data-df-row-id]"));
		if (rowEls.length < 2) return;
		e.preventDefault();
		const pointerId = e.pointerId;
		const startX = e.clientX;
		const startY = e.clientY;
		const startScrollY = window.scrollY || 0;
		const captureEl = e.currentTarget;
		const snapshots = rowEls.map((el) => {
			const rect = el.getBoundingClientRect();
			const top = rect.top + startScrollY;
			return {
				id: el.dataset.dfRowId ?? "",
				midY: top + rect.height / 2
			};
		});
		try {
			captureEl.setPointerCapture?.(pointerId);
		} catch {}
		let started = false;
		let targetIdx = fromIdx;
		const teardown = () => {
			window.removeEventListener("pointermove", onPointerMove);
			window.removeEventListener("pointerup", onPointerUp);
			window.removeEventListener("pointercancel", onPointerCancel);
			window.removeEventListener("keydown", onKeyDown);
			document.documentElement.classList.remove("vibe-df-dragging");
			try {
				if (captureEl.hasPointerCapture?.(pointerId)) captureEl.releasePointerCapture(pointerId);
			} catch {}
			activeDragRef.current = null;
			setDragState(null);
		};
		const computeTargetIdx = (offsetY, fallbackClientY) => {
			const origin = snapshots[fromIdx];
			const draggedMidY = origin ? origin.midY + offsetY : fallbackClientY + (window.scrollY || 0);
			let slot = 0;
			for (let i = 0; i < snapshots.length; i++) if (i !== fromIdx && snapshots[i].midY < draggedMidY) slot++;
			return slot;
		};
		const onPointerMove = (ev) => {
			if (ev.pointerId !== pointerId) return;
			const dx = ev.clientX - startX;
			const dy = ev.clientY - startY;
			if (!started) {
				if (Math.hypot(dx, dy) < 4) return;
				started = true;
				document.documentElement.classList.add("vibe-df-dragging");
			}
			const offsetY = dy + ((window.scrollY || 0) - startScrollY);
			targetIdx = computeTargetIdx(offsetY, ev.clientY);
			setDragState({
				activeId: itemId,
				fromIdx,
				targetIdx,
				offsetY
			});
		};
		const onPointerUp = (ev) => {
			if (ev.pointerId !== pointerId) return;
			const shouldDrop = started && targetIdx !== fromIdx;
			const dropTo = targetIdx;
			teardown();
			if (shouldDrop) handleDropRow(fromIdx, dropTo);
		};
		const onPointerCancel = (ev) => {
			if (ev.pointerId !== pointerId) return;
			teardown();
		};
		const onKeyDown = (ev) => {
			if (ev.key !== "Escape") return;
			ev.preventDefault();
			teardown();
		};
		activeDragRef.current = { cleanup: teardown };
		window.addEventListener("pointermove", onPointerMove);
		window.addEventListener("pointerup", onPointerUp);
		window.addEventListener("pointercancel", onPointerCancel);
		window.addEventListener("keydown", onKeyDown);
	};
	const handleRemove = async (idx) => {
		if (current.length <= min) return;
		if (confirmDelete) {
			let confirmed = true;
			if (vibeAlert) confirmed = await vibeAlert.confirm({
				title: confirmDeleteTitle,
				message: confirmDeleteMessage,
				confirmText: confirmDeleteText,
				cancelText: confirmCancelText,
				destructive: true
			});
			else if (typeof window !== "undefined" && typeof window.confirm === "function") confirmed = window.confirm(`${confirmDeleteTitle}\n${confirmDeleteMessage}`);
			if (!confirmed) return;
		}
		const next = current.filter((_, i) => i !== idx);
		commit(next);
		setStatusMessage(`Removed row ${idx + 1}. ${next.length} ${itemsLabel} remaining.`);
	};
	const renderFieldControl = (item, idx, field) => {
		const fieldName = name ? `${name}[${idx}][${field.name}]` : void 0;
		const val = item[field.name];
		const updateVal = (nextVal) => {
			const next = current.map((row, i) => i === idx ? {
				...row,
				[field.name]: nextVal
			} : row);
			commit(next);
		};
		if (field.type === "select") return /* @__PURE__ */ jsx(Select, {
			name: fieldName,
			size: "sm",
			label: variant === "table" ? void 0 : field.label,
			placeholder: field.placeholder ?? field.label,
			required: field.required,
			options: field.options ?? [],
			value: String(val ?? ""),
			onValueChange: (nextVal) => updateVal(Array.isArray(nextVal) ? nextVal[0] ?? "" : nextVal)
		}, field.name);
		if (field.type === "textarea") return /* @__PURE__ */ jsx(Textarea, {
			name: fieldName,
			size: "sm",
			rows: field.rows ?? 2,
			label: variant === "table" ? void 0 : field.label,
			placeholder: field.placeholder ?? field.label,
			required: field.required,
			value: String(val ?? ""),
			onChange: (e) => updateVal(e.currentTarget.value)
		}, field.name);
		if (field.type === "checkbox") return /* @__PURE__ */ jsx(Checkbox, {
			name: fieldName,
			size: "sm",
			label: field.label,
			checked: Boolean(val),
			onCheckedChange: (checked) => updateVal(checked),
			wrapperClassName: variant === "table" ? "self-center" : "pt-2"
		}, field.name);
		if (field.type === "switch") return /* @__PURE__ */ jsx(Switch, {
			name: fieldName,
			size: "sm",
			label: field.label,
			checked: Boolean(val),
			onCheckedChange: (checked) => updateVal(checked),
			wrapperClassName: variant === "table" ? "self-center" : "pt-2"
		}, field.name);
		if (field.type === "date-time" || field.type === "datetime" || field.type === "time") return /* @__PURE__ */ jsx(DateTime, {
			name: fieldName,
			size: "sm",
			type: field.mode ?? (field.type === "datetime" ? "datetime" : field.type === "time" ? "time" : "single"),
			label: variant === "table" ? void 0 : field.label,
			placeholder: field.placeholder ?? field.label,
			clearable: field.clearable,
			required: field.required,
			value: String(val ?? ""),
			onValueChange: (nextVal) => updateVal(Array.isArray(nextVal) ? nextVal[0] ?? "" : nextVal)
		}, field.name);
		return /* @__PURE__ */ jsx(Input, {
			name: fieldName,
			size: "sm",
			type: field.type === "input" || !field.type ? "text" : field.type,
			label: variant === "table" ? void 0 : field.label,
			placeholder: field.placeholder ?? (variant === "table" ? field.label : void 0),
			required: field.required,
			value: String(val ?? ""),
			onChange: (e) => updateVal(e.currentTarget.value)
		}, field.name);
	};
	const canAddMore = max === void 0 || current.length < max;
	return /* @__PURE__ */ jsxs("div", {
		ref: setRootRef,
		id,
		className: cn("vibe-dynamic-form w-full space-y-3.5", wrapperClassName, className),
		children: [
			/* @__PURE__ */ jsx("p", {
				role: "status",
				"aria-live": "polite",
				"aria-atomic": "true",
				className: "sr-only",
				children: statusMessage
			}),
			label || description ? /* @__PURE__ */ jsxs("div", {
				className: "flex items-start justify-between gap-4 pb-1",
				children: [/* @__PURE__ */ jsxs("div", {
					className: "space-y-0.5",
					children: [label ? /* @__PURE__ */ jsxs("div", {
						className: "flex items-center gap-2",
						children: [/* @__PURE__ */ jsx(FieldLabel, {
							label,
							required
						}), max !== void 0 ? /* @__PURE__ */ jsxs("span", {
							className: "text-[10px] font-mono text-muted-foreground px-1.5 py-0.5 rounded bg-muted",
							children: ["max: ", max]
						}) : null]
					}) : null, description ? /* @__PURE__ */ jsx("p", {
						className: "text-xs text-muted-foreground",
						children: description
					}) : null]
				}), current.length > 0 ? /* @__PURE__ */ jsxs("span", {
					className: "text-[11px] font-mono font-medium text-muted-foreground bg-muted/60 px-2 py-0.5 rounded-full shrink-0 select-none",
					children: [
						current.length,
						max !== void 0 ? /* @__PURE__ */ jsxs("span", {
							className: "text-muted-foreground/60",
							children: ["/", max]
						}) : null,
						" ",
						itemsLabel
					]
				}) : null]
			}) : null,
			current.length === 0 ? /* @__PURE__ */ jsx(Empty, {
				variant: "dashed",
				size: "md",
				icon: "checklist",
				titleTag: "h4",
				title: emptyTitle,
				description: emptyDescription,
				className: "vibe-dynamic-form-empty rounded-none border-border/80 bg-muted/20 p-8 gap-2",
				actions: /* @__PURE__ */ jsx(AddRowButton, {
					variant: addButtonVariant,
					size: addButtonSize,
					disabled: false,
					label: addText,
					onClick: handleAdd
				})
			}) : /* @__PURE__ */ jsxs("div", {
				ref: containerRef,
				className: cn("vibe-dynamic-form-container w-full", variant === "table" ? "vibe-dynamic-form-table rounded-xl border border-border bg-card" : "space-y-3"),
				children: [variant === "table" && !renderItem ? /* @__PURE__ */ jsxs("div", {
					className: "hidden sm:flex items-center gap-3 px-4 py-2 bg-muted/40 border-b border-border text-[11px] font-semibold uppercase tracking-wider text-muted-foreground",
					children: [
						/* @__PURE__ */ jsx("span", {
							className: "w-12 shrink-0",
							children: "#"
						}),
						/* @__PURE__ */ jsx("div", {
							className: "flex-1 grid gap-3",
							style: { gridTemplateColumns: `repeat(${Math.max(1, activeFields.length)}, minmax(0, 1fr))` },
							children: activeFields.map((field) => /* @__PURE__ */ jsx("span", {
								className: "truncate",
								children: field.label
							}, field.name))
						}),
						/* @__PURE__ */ jsx("span", {
							className: "w-20 text-right shrink-0",
							children: "Actions"
						})
					]
				}) : null, current.map((item, idx) => {
					const isDraggedRow = dragState?.activeId === item.id;
					const dropIndicator = dragState && dragState.targetIdx !== dragState.fromIdx && dragState.targetIdx === idx ? dragState.targetIdx > dragState.fromIdx ? "after" : "before" : null;
					return /* @__PURE__ */ jsx(DynamicFormRow, {
						rowId: item.id,
						index: idx,
						total: current.length,
						title: getItemTitle ? getItemTitle(item, idx) : itemTitlePrefix.replace(":index", String(idx + 1)),
						variant,
						dragHandle,
						collapsible,
						collapsed: Boolean(collapsedIds[item.id]),
						onToggleCollapse: () => setCollapsedIds((prev) => ({
							...prev,
							[item.id]: !prev[item.id]
						})),
						allowReorder,
						allowDuplicate,
						canRemove: current.length > min,
						canAddMore,
						isDragged: isDraggedRow,
						dragOffsetY: isDraggedRow ? dragState.offsetY : 0,
						dropIndicator,
						onDragHandlePointerDown: (e) => startPointerDrag(e, item.id, idx),
						onMoveUp: () => handleMove(idx, -1),
						onMoveDown: () => handleMove(idx, 1),
						onDuplicate: () => handleDuplicate(idx),
						onRemove: () => {
							handleRemove(idx);
						},
						children: renderItem ? renderItem(item, idx, (patch) => {
							const next = current.map((row, i) => i === idx ? {
								...row,
								...patch
							} : row);
							commit(next);
						}) : /* @__PURE__ */ jsx("div", {
							className: cn("grid gap-4", variant === "table" ? "grid-cols-1 items-center" : "grid-cols-1 md:grid-cols-2"),
							style: variant === "table" ? { gridTemplateColumns: `repeat(${Math.max(1, activeFields.length)}, minmax(0, 1fr))` } : void 0,
							children: activeFields.map((field) => /* @__PURE__ */ jsx("div", {
								className: cn(field.colSpan === 2 && "md:col-span-2"),
								children: renderFieldControl(item, idx, field)
							}, field.name))
						})
					}, item.id);
				})]
			}),
			current.length > 0 ? /* @__PURE__ */ jsxs("div", {
				className: "pt-1 flex items-center justify-between gap-3",
				children: [/* @__PURE__ */ jsx(AddRowButton, {
					variant: addButtonVariant,
					size: addButtonSize,
					disabled: !canAddMore,
					label: addText,
					onClick: handleAdd
				}), max !== void 0 && !canAddMore ? /* @__PURE__ */ jsx("p", {
					className: "text-xs text-muted-foreground",
					children: maxReachedText ?? `Maximum of ${max} items reached.`
				}) : null]
			}) : null,
			/* @__PURE__ */ jsx(FieldMessage, {
				id: reactId,
				error: resolvedError
			})
		]
	});
});
DynamicForm.displayName = "DynamicForm";
//#endregion
export { DynamicForm, DynamicFormRow };
