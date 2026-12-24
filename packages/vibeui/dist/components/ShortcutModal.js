'use client';
import { cn } from "../lib/cn.js";
import { formatShortcutKeys, useVibeShortcut } from "../hooks/useVibeShortcut.js";
import { Button } from "./Button.js";
import { Modal } from "./Modal.js";
import * as React$1 from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/ShortcutModal.tsx
var ShortcutModal = React$1.forwardRef(function ShortcutModal({ id = "shortcut-list-modal", open: controlledOpen, onOpenChange, shortcuts, toggleCombo = "F1", altToggleCombo = "?", title = "Keyboard Shortcuts", description = "Speed up your workflow using keyboard shortcuts. Click Record to customize any binding.", className, onChangeCombo, onResetDefaults }, ref) {
	const [uncontrolledOpen, setUncontrolledOpen] = React$1.useState(false);
	const [recordingId, setRecordingId] = React$1.useState(null);
	const [recordingStatus, setRecordingStatus] = React$1.useState("");
	const isControlled = controlledOpen !== void 0;
	const isOpen = isControlled ? controlledOpen : uncontrolledOpen;
	const setOpen = React$1.useCallback((next) => {
		if (!isControlled) setUncontrolledOpen(next);
		onOpenChange?.(next);
		if (!next) {
			setRecordingId(null);
			setRecordingStatus("");
		}
	}, [isControlled, onOpenChange]);
	useVibeShortcut([{
		id: "vibe-shortcut-modal-toggle",
		keys: toggleCombo,
		altKeys: React$1.useMemo(() => {
			if (altToggleCombo === false) return [];
			return Array.isArray(altToggleCombo) ? altToggleCombo : [altToggleCombo];
		}, [altToggleCombo]),
		triggerInInputs: (_, idx) => idx === 0,
		allowInModal: true,
		action: () => setOpen(!isOpen)
	}], !recordingId);
	React$1.useEffect(() => {
		if (!recordingId) return;
		const handleCapture = (event) => {
			event.preventDefault();
			event.stopPropagation();
			if (event.key === "Escape") {
				setRecordingId(null);
				setRecordingStatus("Shortcut recording cancelled.");
				return;
			}
			if ([
				"Control",
				"Meta",
				"Alt",
				"Shift"
			].includes(event.key)) return;
			const parts = [];
			if (event.ctrlKey || event.metaKey) parts.push("mod");
			if (event.altKey) parts.push("alt");
			if (event.shiftKey) parts.push("shift");
			const normalizedKey = event.key === " " ? "Space" : event.key.length === 1 ? event.key.toUpperCase() : event.key;
			parts.push(normalizedKey);
			const nextCombo = parts.join("+");
			onChangeCombo?.(recordingId, nextCombo);
			setRecordingId(null);
			setRecordingStatus(`Shortcut updated to ${nextCombo}.`);
		};
		window.addEventListener("keydown", handleCapture, { capture: true });
		return () => window.removeEventListener("keydown", handleCapture, { capture: true });
	}, [recordingId, onChangeCombo]);
	const handleToggleRecord = React$1.useCallback((itemId) => {
		if (recordingId === itemId) {
			setRecordingId(null);
			setRecordingStatus("Shortcut recording cancelled.");
		} else {
			setRecordingId(itemId);
			setRecordingStatus("Press any key combination to assign shortcut, or Escape to cancel.");
		}
	}, [recordingId]);
	return /* @__PURE__ */ jsxs(Modal, {
		ref,
		id,
		open: isOpen,
		onOpenChange: setOpen,
		size: "2xl",
		title,
		description,
		className,
		footer: /* @__PURE__ */ jsxs("div", {
			className: "flex w-full items-center justify-between gap-2",
			children: [/* @__PURE__ */ jsx("div", { children: onResetDefaults ? /* @__PURE__ */ jsx(Button, {
				variant: "ghost",
				size: "sm",
				onClick: onResetDefaults,
				children: "Reset defaults"
			}) : null }), /* @__PURE__ */ jsx(Button, {
				variant: "secondary",
				size: "sm",
				onClick: () => setOpen(false),
				children: "Close"
			})]
		}),
		children: [/* @__PURE__ */ jsx("div", {
			role: "status",
			"aria-live": "polite",
			className: "sr-only",
			children: recordingStatus
		}), /* @__PURE__ */ jsx(ShortcutGroupList, {
			open: isOpen,
			shortcuts,
			recordingId,
			onToggleRecord: handleToggleRecord,
			onRequestClose: () => setOpen(false),
			canRecord: Boolean(onChangeCombo)
		})]
	});
});
ShortcutModal.displayName = "ShortcutModal";
function ShortcutGroupList({ open, shortcuts, recordingId, onToggleRecord, onRequestClose, canRecord }) {
	const [search, setSearch] = React$1.useState("");
	React$1.useEffect(() => {
		if (!open) setSearch("");
	}, [open]);
	const filtered = shortcuts.filter((item) => {
		const q = search.trim().toLowerCase();
		if (!q) return true;
		const altStr = Array.isArray(item.altCombo) ? item.altCombo.join("+") : item.altCombo ?? "";
		return item.label.toLowerCase().includes(q) || (item.description ?? "").toLowerCase().includes(q) || item.combo.toLowerCase().includes(q) || altStr.toLowerCase().includes(q) || (item.group ?? "General").toLowerCase().includes(q);
	});
	const grouped = /* @__PURE__ */ new Map();
	for (const item of filtered) {
		const groupName = item.group || "General";
		const list = grouped.get(groupName) ?? [];
		list.push(item);
		grouped.set(groupName, list);
	}
	return /* @__PURE__ */ jsxs("div", {
		className: "space-y-4",
		children: [/* @__PURE__ */ jsx("div", {
			className: "relative",
			children: /* @__PURE__ */ jsx("input", {
				type: "search",
				autoFocus: true,
				value: search,
				onChange: (e) => setSearch(e.target.value),
				placeholder: "Filter shortcuts...",
				"aria-label": "Filter shortcuts",
				className: "h-9 w-full rounded-lg border border-input bg-background px-3 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-primary"
			})
		}), grouped.size === 0 ? /* @__PURE__ */ jsxs("div", {
			className: "rounded-xl border border-dashed border-border py-8 text-center text-xs text-muted-foreground",
			children: [
				"No shortcuts match “",
				search,
				"”."
			]
		}) : /* @__PURE__ */ jsx("div", {
			className: "space-y-4",
			children: Array.from(grouped.entries()).map(([groupName, groupItems]) => /* @__PURE__ */ jsxs("section", {
				className: "space-y-2",
				children: [/* @__PURE__ */ jsxs("div", {
					className: "flex items-center justify-between gap-2 px-1",
					children: [/* @__PURE__ */ jsx("h4", {
						className: "text-xs font-semibold uppercase tracking-wider text-muted-foreground",
						children: groupName
					}), /* @__PURE__ */ jsx("span", {
						className: "inline-flex items-center rounded-md bg-muted px-1.5 py-0.5 text-[11px] font-mono text-muted-foreground",
						children: groupItems.length
					})]
				}), /* @__PURE__ */ jsx("div", {
					className: "vibe-shortcut-list divide-y divide-border/70 rounded-lg border border-border/80 bg-background/50 overflow-hidden",
					children: groupItems.map((item) => {
						const isRecording = recordingId === item.id;
						const keys = formatShortcutKeys(item.combo);
						const altKeys = item.altCombo ? formatShortcutKeys(item.altCombo) : [];
						const isUnavailable = item.available === false;
						return /* @__PURE__ */ jsxs("div", {
							className: "flex items-center justify-between gap-3 px-3.5 py-2.5 text-sm hover:bg-muted/40 transition-colors",
							children: [/* @__PURE__ */ jsxs("div", {
								className: "min-w-0 flex-1",
								children: [/* @__PURE__ */ jsxs("div", {
									className: "flex items-center gap-2",
									children: [/* @__PURE__ */ jsx("span", {
										className: "font-medium text-foreground truncate",
										children: item.label
									}), isUnavailable ? /* @__PURE__ */ jsx("span", {
										className: "vibe-shortcut-badge text-[10px] px-1.5 py-0.5 rounded bg-muted text-muted-foreground",
										children: "Unavailable"
									}) : null]
								}), item.description ? /* @__PURE__ */ jsx("p", {
									className: "text-xs text-muted-foreground truncate mt-0.5",
									children: item.description
								}) : null]
							}), /* @__PURE__ */ jsxs("div", {
								className: "flex items-center gap-2 shrink-0",
								children: [
									canRecord ? /* @__PURE__ */ jsx(Button, {
										type: "button",
										variant: isRecording ? "primary" : "ghost",
										size: "xs",
										onClick: () => onToggleRecord(item.id),
										children: isRecording ? "Press keys..." : "Record"
									}) : null,
									/* @__PURE__ */ jsx("span", {
										className: "inline-flex items-center gap-1",
										children: keys.map((k, idx) => /* @__PURE__ */ jsx("kbd", {
											className: cn("vibe-kbd", isRecording && "border-primary text-primary"),
											children: k
										}, `${item.id}-${idx}`))
									}),
									altKeys.length > 0 ? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("span", {
										className: "text-xs text-muted-foreground",
										children: "/"
									}), /* @__PURE__ */ jsx("span", {
										className: "inline-flex items-center gap-1",
										children: altKeys.map((k, idx) => /* @__PURE__ */ jsx("kbd", {
											className: "vibe-kbd",
											children: k
										}, `${item.id}-alt-${idx}`))
									})] }) : null,
									item.onRun && !isUnavailable ? /* @__PURE__ */ jsx(Button, {
										type: "button",
										variant: "secondary",
										size: "xs",
										className: "vibe-shortcut-run ml-1",
										onClick: () => {
											onRequestClose();
											item.onRun?.();
										},
										children: "Run"
									}) : null
								]
							})]
						}, item.id);
					})
				})]
			}, groupName))
		})]
	});
}
//#endregion
export { ShortcutModal };
