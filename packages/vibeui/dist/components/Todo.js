'use client';
import { cn } from "../lib/cn.js";
import { Empty } from "./Empty.js";
import React, { createContext, useCallback, useContext, useEffect, useId, useMemo, useRef, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
//#region src/components/Todo.tsx
var TodoContext = createContext(null);
function useTodo() {
	const ctx = useContext(TodoContext);
	if (!ctx) throw new Error("Todo compound components must be rendered inside <Todo>");
	return ctx;
}
var PRIORITY_TONE = {
	high: "bg-destructive/15 text-destructive border-destructive/30",
	medium: "bg-warning/15 text-warning-foreground border-warning/30",
	low: "bg-muted text-muted-foreground border-border"
};
var VARIANT_CLASSES = {
	default: "rounded-xl border border-border bg-card p-4 shadow-xs",
	bordered: "rounded-xl border-2 border-border bg-background p-4",
	minimal: "bg-transparent p-0 border-0"
};
var TodoHeader = React.forwardRef(function TodoHeader({ title, searchable = false, searchPlaceholder = "Search tasks...", className, children, ...props }, ref) {
	const { items, searchQuery, setSearchQuery, showProgress } = useTodo();
	const completed = items.filter((t) => t.completed).length;
	return /* @__PURE__ */ jsxs("div", {
		ref,
		className: cn("vibe-todo-header flex flex-wrap items-center justify-between gap-2 pb-1.5 border-b border-border/40 w-full text-xs text-muted-foreground", className),
		...props,
		children: [/* @__PURE__ */ jsxs("div", {
			className: "flex items-center gap-2 min-w-0",
			children: [title ? /* @__PURE__ */ jsx("span", {
				className: "text-sm font-semibold text-foreground",
				children: title
			}) : null, showProgress && items.length > 0 && /* @__PURE__ */ jsxs("span", {
				className: "inline-flex items-center rounded-md bg-muted px-2 py-0.5 text-[11px] font-mono text-muted-foreground tabular-nums",
				children: [
					completed,
					"/",
					items.length
				]
			})]
		}), /* @__PURE__ */ jsxs("div", {
			className: "flex flex-wrap items-center gap-2",
			children: [searchable && /* @__PURE__ */ jsx("div", {
				className: "relative",
				children: /* @__PURE__ */ jsx("input", {
					type: "search",
					value: searchQuery,
					onChange: (e) => setSearchQuery(e.target.value),
					placeholder: searchPlaceholder,
					"aria-label": searchPlaceholder,
					className: "h-8 w-44 sm:w-56 rounded-lg border border-input bg-background px-2.5 text-xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-primary"
				})
			}), children]
		})]
	});
});
TodoHeader.displayName = "TodoHeader";
var TodoInput = React.forwardRef(function TodoInput({ group, placeholder = "Add a task...", buttonLabel, buttonText, className, ...props }, ref) {
	const { addTask, disabled } = useTodo();
	const [draft, setDraft] = useState("");
	const resolvedButtonLabel = buttonText ?? buttonLabel ?? "Add";
	const handleSubmit = (e) => {
		e.preventDefault();
		const trimmed = draft.trim();
		if (!trimmed || disabled) return;
		addTask(trimmed, group);
		setDraft("");
	};
	return /* @__PURE__ */ jsxs("form", {
		ref,
		onSubmit: handleSubmit,
		className: cn("vibe-todo-input flex items-center gap-2 w-full", className),
		...props,
		children: [/* @__PURE__ */ jsxs("div", {
			className: "relative flex-1 min-w-0",
			children: [/* @__PURE__ */ jsx("input", {
				type: "text",
				value: draft,
				onChange: (e) => setDraft(e.target.value),
				onKeyDown: (e) => {
					if (e.key === "Escape") setDraft("");
				},
				disabled,
				placeholder,
				"aria-label": placeholder,
				className: "w-full h-10 rounded-xl border border-input bg-background px-3.5 pr-10 text-sm text-foreground placeholder:text-muted-foreground transition-all focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary disabled:opacity-50"
			}), /* @__PURE__ */ jsx("div", {
				"aria-hidden": "true",
				className: "pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground/50",
				children: /* @__PURE__ */ jsx("kbd", {
					className: "hidden sm:inline-flex items-center rounded border border-border bg-muted px-1.5 py-0.5 font-mono text-[10px]",
					children: "↵"
				})
			})]
		}), /* @__PURE__ */ jsxs("button", {
			type: "submit",
			disabled: disabled || !draft.trim(),
			className: "inline-flex shrink-0 items-center gap-1.5 h-10 px-4 rounded-xl bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 disabled:opacity-50 disabled:pointer-events-none cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
			children: [/* @__PURE__ */ jsxs("svg", {
				className: "size-4",
				viewBox: "0 0 24 24",
				fill: "none",
				stroke: "currentColor",
				strokeWidth: 2,
				strokeLinecap: "round",
				strokeLinejoin: "round",
				"aria-hidden": "true",
				children: [/* @__PURE__ */ jsx("line", {
					x1: "12",
					y1: "5",
					x2: "12",
					y2: "19"
				}), /* @__PURE__ */ jsx("line", {
					x1: "5",
					y1: "12",
					x2: "19",
					y2: "12"
				})]
			}), /* @__PURE__ */ jsx("span", { children: resolvedButtonLabel })]
		})]
	});
});
TodoInput.displayName = "TodoInput";
var TodoContent = React.forwardRef(function TodoContent({ className, children, ...props }, ref) {
	const { layout } = useTodo();
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-todo-content", layout === "board" ? "flex flex-col md:flex-row items-stretch overflow-x-auto pb-2 gap-4 w-full min-h-0" : "flex flex-col w-full gap-3", className),
		...props,
		children
	});
});
TodoContent.displayName = "TodoContent";
var COLUMN_COLOR_DOTS = {
	primary: "bg-primary",
	success: "bg-success",
	warning: "bg-warning",
	destructive: "bg-destructive",
	info: "bg-info",
	muted: "bg-muted-foreground"
};
var TASK_BADGE_TONES = {
	primary: "bg-primary/10 text-primary border-primary/25",
	secondary: "bg-secondary text-secondary-foreground border-border/60",
	success: "bg-success/15 text-success border-success/25",
	warning: "bg-warning/15 text-warning-foreground border-warning/25",
	destructive: "bg-destructive/15 text-destructive border-destructive/25"
};
var TodoGroup = React.forwardRef(function TodoGroup({ name, title, color, limit, max, wipLimit, collapsible = false, defaultCollapsed = false, quickAdd: groupQuickAdd, quickAddPlaceholder = "+ Quick add task...", className, children, ...props }, ref) {
	const { filteredItems, columnLimits, groupColors, quickAdd: ctxQuickAdd, addTask, draggedId, setDraggedId, moveTaskToGroup, disabled } = useTodo();
	const [collapsed, setCollapsed] = useState(defaultCollapsed);
	const [isDragOver, setIsDragOver] = useState(false);
	const [quickDraft, setQuickDraft] = useState("");
	const groupTasks = filteredItems.filter((t) => (t.group || "General") === name);
	const resolvedLimit = limit ?? wipLimit ?? max ?? columnLimits[name];
	const resolvedColor = color ?? groupColors[name];
	const atLimit = resolvedLimit !== void 0 && groupTasks.length >= resolvedLimit;
	const enableQuickAdd = (groupQuickAdd ?? ctxQuickAdd) && !atLimit;
	return /* @__PURE__ */ jsxs("div", {
		ref,
		onDragOver: (e) => {
			if (disabled || !draggedId) return;
			e.preventDefault();
			setIsDragOver(true);
		},
		onDragLeave: () => setIsDragOver(false),
		onDrop: (e) => {
			e.preventDefault();
			setIsDragOver(false);
			if (disabled) return;
			const dropId = e.dataTransfer.getData("text/plain") || draggedId;
			if (dropId && !atLimit) moveTaskToGroup(dropId, name);
			setDraggedId(null);
		},
		className: cn("vibe-todo-group flex flex-col flex-1 min-w-0 md:min-w-[280px] max-w-full gap-2 border border-border/60 bg-muted/30 dark:bg-muted/10 p-3 sm:p-4 transition-all duration-200 overflow-hidden", isDragOver && !atLimit && "ring-2 ring-primary/50 bg-primary/5 border-primary/40", isDragOver && atLimit && "border-destructive/60 bg-destructive/5", className),
		...props,
		children: [
			/* @__PURE__ */ jsxs("div", {
				className: "flex items-center justify-between gap-2 pb-1 border-b border-border/60",
				children: [/* @__PURE__ */ jsxs("button", {
					type: "button",
					disabled: !collapsible,
					"aria-expanded": collapsible ? !collapsed : void 0,
					onClick: () => collapsible && setCollapsed((c) => !c),
					className: cn("inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-md", collapsible && "hover:text-foreground cursor-pointer"),
					children: [
						collapsible && /* @__PURE__ */ jsx("svg", {
							className: cn("size-3.5 transition-transform", collapsed && "-rotate-90"),
							viewBox: "0 0 24 24",
							fill: "none",
							stroke: "currentColor",
							strokeWidth: 2,
							strokeLinecap: "round",
							strokeLinejoin: "round",
							"aria-hidden": "true",
							children: /* @__PURE__ */ jsx("path", { d: "m6 9 6 6 6-6" })
						}),
						resolvedColor ? /* @__PURE__ */ jsx("span", {
							className: cn("size-2 rounded-full shrink-0", COLUMN_COLOR_DOTS[resolvedColor]),
							style: !COLUMN_COLOR_DOTS[resolvedColor] ? { backgroundColor: resolvedColor } : void 0,
							"aria-hidden": "true"
						}) : null,
						/* @__PURE__ */ jsx("span", { children: title ?? name })
					]
				}), /* @__PURE__ */ jsxs("span", {
					className: cn("text-[11px] font-mono tabular-nums", atLimit ? "text-destructive font-semibold" : "text-muted-foreground"),
					children: [groupTasks.length, resolvedLimit !== void 0 ? `/${resolvedLimit}` : ""]
				})]
			}),
			!collapsed && /* @__PURE__ */ jsx("div", {
				className: "space-y-2",
				children
			}),
			!collapsed && enableQuickAdd ? /* @__PURE__ */ jsx("form", {
				onSubmit: (e) => {
					e.preventDefault();
					const trimmed = quickDraft.trim();
					if (!trimmed || disabled) return;
					addTask(trimmed, name);
					setQuickDraft("");
				},
				className: "pt-1 mt-auto",
				children: /* @__PURE__ */ jsx("input", {
					type: "text",
					value: quickDraft,
					onChange: (e) => setQuickDraft(e.target.value),
					onKeyDown: (e) => {
						if (e.key === "Escape") setQuickDraft("");
					},
					disabled,
					placeholder: quickAddPlaceholder,
					"aria-label": `Quick add task to ${name}`,
					className: "h-8 w-full rounded-lg border border-dashed border-border/80 bg-background/60 px-2.5 text-xs text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:border-solid"
				})
			}) : null
		]
	});
});
TodoGroup.displayName = "TodoGroup";
var TodoTitle = React.forwardRef(function TodoTitle({ className, completed = false, children, ...props }, ref) {
	return /* @__PURE__ */ jsx("span", {
		ref,
		className: cn("vibe-todo-title text-sm font-medium leading-snug text-foreground block wrap-break-word", completed && "line-through text-muted-foreground/80", className),
		...props,
		children
	});
});
TodoTitle.displayName = "TodoTitle";
var TodoDescription = React.forwardRef(function TodoDescription({ className, children, ...props }, ref) {
	return /* @__PURE__ */ jsx("p", {
		ref,
		className: cn("text-xs text-muted-foreground mt-0.5 line-clamp-2", className),
		...props,
		children
	});
});
TodoDescription.displayName = "TodoDescription";
var TodoSubitem = React.forwardRef(function TodoSubitem({ id: _id, title, completed = false, onToggle, disabled = false, className, ...props }, ref) {
	return /* @__PURE__ */ jsxs("li", {
		ref,
		className: cn("vibe-todo-subtask group/subtask flex items-center gap-2 py-1 px-1.5 rounded-lg hover:bg-muted/40 transition-colors text-xs text-foreground/90", completed && "is-completed text-muted-foreground/60 line-through", className),
		...props,
		children: [/* @__PURE__ */ jsx("input", {
			type: "checkbox",
			checked: completed,
			disabled,
			onChange: () => onToggle?.(),
			"aria-label": title,
			className: "size-3.5 rounded border-input accent-primary cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
		}), /* @__PURE__ */ jsx("span", {
			className: "truncate",
			children: title
		})]
	});
});
TodoSubitem.displayName = "TodoSubitem";
var TodoSubtask = TodoSubitem;
function resolveDueDateUrgencyClass(dueDate) {
	if (!dueDate) return "text-muted-foreground";
	if (!/^(\d{4})-(\d{2})-(\d{2})$/.exec(dueDate.trim())) return "text-muted-foreground";
	const now = /* @__PURE__ */ new Date();
	const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, "0")}-${String(now.getDate()).padStart(2, "0")}`;
	if (dueDate.trim() < todayStr) return "text-destructive bg-destructive/10 px-1.5 py-0.5 rounded font-semibold";
	if (dueDate.trim() === todayStr) return "text-amber-600 dark:text-amber-400 bg-amber-500/10 px-1.5 py-0.5 rounded font-semibold";
	return "text-muted-foreground";
}
var TodoItem = React.forwardRef(function TodoItem({ task, index = 0, total = 1, onKeyDown, className, children, ...props }, ref) {
	const { layout, groups, navButtons, disabled, reorderable, checkbox, keyboardNavigation, allowSubtasks, allowInlineEdit, allowLock, draggedId, setDraggedId, pendingFocus, setPendingFocus, toggleTask, deleteTask, editTask, toggleLock, moveTask, moveTaskToGroup, reorderTaskTo, toggleSubtask, addSubtask } = useTodo();
	const currentGroupIndex = groups.indexOf(task.group || "General");
	const prevGroupName = currentGroupIndex > 0 ? groups[currentGroupIndex - 1] : null;
	const nextGroupName = currentGroupIndex >= 0 && currentGroupIndex < groups.length - 1 ? groups[currentGroupIndex + 1] : null;
	const [editing, setEditing] = useState(false);
	const [editTitle, setEditTitle] = useState(task.title);
	const [subDraft, setSubDraft] = useState("");
	const [isOver, setIsOver] = useState(false);
	const cardRef = useRef(null);
	const moveUpBtnRef = useRef(null);
	const moveDownBtnRef = useRef(null);
	const movePrevColBtnRef = useRef(null);
	const moveNextColBtnRef = useRef(null);
	const setCombinedCardRef = useCallback((node) => {
		cardRef.current = node;
		if (typeof ref === "function") ref(node);
		else if (ref && typeof ref === "object") ref.current = node;
	}, [ref]);
	const isLocked = Boolean(task.locked);
	const canDrag = reorderable && !disabled && !isLocked;
	const subtasks = task.subtasks ?? [];
	const doneSubtasks = subtasks.filter((s) => s.completed).length;
	const subPct = subtasks.length > 0 ? Math.round(doneSubtasks / subtasks.length * 100) : 0;
	useEffect(() => {
		if (!pendingFocus || pendingFocus.id !== task.id) return;
		const control = pendingFocus.control;
		setPendingFocus(null);
		requestAnimationFrame(() => {
			if (control === "movePrev") if (prevGroupName) movePrevColBtnRef.current?.focus();
			else moveNextColBtnRef.current?.focus();
			else if (control === "moveNext") if (nextGroupName) moveNextColBtnRef.current?.focus();
			else movePrevColBtnRef.current?.focus();
			else if (control === "card") cardRef.current?.focus();
		});
	}, [
		nextGroupName,
		pendingFocus,
		prevGroupName,
		setPendingFocus,
		task.id
	]);
	const saveEdit = () => {
		const next = editTitle.trim();
		if (next && next !== task.title) editTask(task.id, { title: next });
		else setEditTitle(task.title);
		setEditing(false);
	};
	const handleCardKeyDown = (e) => {
		onKeyDown?.(e);
		if (e.defaultPrevented || !keyboardNavigation || disabled || isLocked) return;
		const target = e.target;
		if (target.tagName === "INPUT" || target.tagName === "TEXTAREA" || target.isContentEditable) return;
		if (e.altKey && (e.key === "ArrowUp" || e.key === "ArrowDown")) {
			if (!reorderable) return;
			e.preventDefault();
			const dir = e.key === "ArrowUp" ? -1 : 1;
			moveTask(task.id, dir);
			setPendingFocus({
				id: task.id,
				control: "card"
			});
		} else if ((e.altKey || target === cardRef.current) && e.key === "ArrowLeft" && prevGroupName) {
			e.preventDefault();
			moveTaskToGroup(task.id, prevGroupName);
			setPendingFocus({
				id: task.id,
				control: "card"
			});
		} else if ((e.altKey || target === cardRef.current) && e.key === "ArrowRight" && nextGroupName) {
			e.preventDefault();
			moveTaskToGroup(task.id, nextGroupName);
			setPendingFocus({
				id: task.id,
				control: "card"
			});
		}
	};
	return /* @__PURE__ */ jsxs("div", {
		ref: setCombinedCardRef,
		tabIndex: keyboardNavigation ? 0 : void 0,
		onKeyDown: handleCardKeyDown,
		draggable: canDrag,
		onDragStart: (e) => {
			if (!canDrag) return;
			e.dataTransfer.setData("text/plain", task.id);
			e.dataTransfer.effectAllowed = "move";
			setDraggedId(task.id);
		},
		onDragEnd: () => {
			setDraggedId(null);
			setIsOver(false);
		},
		onDragOver: (e) => {
			if (!reorderable || disabled || !draggedId || draggedId === task.id) return;
			e.preventDefault();
			setIsOver(true);
		},
		onDragLeave: () => setIsOver(false),
		onDrop: (e) => {
			e.preventDefault();
			setIsOver(false);
			if (!reorderable || disabled) return;
			const dragId = e.dataTransfer.getData("text/plain") || draggedId;
			if (dragId && dragId !== task.id) reorderTaskTo(dragId, task.id);
			setDraggedId(null);
		},
		className: cn("vibe-todo-item group relative flex flex-col justify-center gap-2 p-3 sm:p-3.5 text-sm border border-border/70 dark:border-border/40 bg-card shadow-2xs hover:shadow-xs transition-all duration-150 select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring", task.completed && "is-completed opacity-75 bg-muted/30", draggedId === task.id && "opacity-40 scale-[0.99] ring-2 ring-primary/40", isOver && "border-primary ring-1 ring-primary/30", canDrag && "cursor-grab active:cursor-grabbing", className),
		...props,
		children: [/* @__PURE__ */ jsxs("div", {
			className: "flex items-start gap-2.5 min-w-0",
			children: [
				canDrag && /* @__PURE__ */ jsx("span", {
					className: "mt-1 text-muted-foreground/50 group-hover:text-muted-foreground select-none shrink-0",
					"aria-hidden": "true",
					children: /* @__PURE__ */ jsxs("svg", {
						className: "size-3.5",
						viewBox: "0 0 24 24",
						fill: "currentColor",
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
				}),
				checkbox ? /* @__PURE__ */ jsx("input", {
					type: "checkbox",
					checked: task.completed,
					disabled: disabled || isLocked,
					onChange: () => toggleTask(task.id),
					"aria-label": task.title,
					className: "mt-0.5 size-4 rounded border-input accent-primary cursor-pointer shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
				}) : null,
				/* @__PURE__ */ jsx("div", {
					className: "flex-1 min-w-0",
					children: children ?? /* @__PURE__ */ jsxs(Fragment, { children: [editing ? /* @__PURE__ */ jsx("input", {
						type: "text",
						value: editTitle,
						autoFocus: true,
						"aria-label": "Edit task title",
						onChange: (e) => setEditTitle(e.target.value),
						onBlur: saveEdit,
						onKeyDown: (e) => {
							if (e.key === "Enter") {
								e.preventDefault();
								if (e.nativeEvent.isComposing || e.keyCode === 229) return;
								saveEdit();
							} else if (e.key === "Escape") {
								e.preventDefault();
								setEditTitle(task.title);
								setEditing(false);
							}
						},
						className: "w-full h-7 rounded border border-primary bg-background px-2 text-sm focus:outline-none"
					}) : /* @__PURE__ */ jsxs("div", {
						onDoubleClick: () => {
							if (allowInlineEdit && !disabled && !isLocked) {
								setEditTitle(task.title);
								setEditing(true);
							}
						},
						children: [/* @__PURE__ */ jsx(TodoTitle, {
							completed: task.completed,
							children: task.title
						}), task.description && /* @__PURE__ */ jsx(TodoDescription, { children: task.description })]
					}), layout === "board" && task.priority || task.badge || task.dueDate || task.assignee || task.tags && task.tags.length > 0 ? /* @__PURE__ */ jsxs("div", {
						className: "mt-1.5 flex items-center gap-1.5 flex-wrap",
						children: [
							layout === "board" && task.priority ? /* @__PURE__ */ jsx("span", {
								className: cn("text-[10px] font-medium px-1.5 py-0.5 rounded border capitalize", PRIORITY_TONE[task.priority]),
								children: task.priority
							}) : null,
							task.badge ? /* @__PURE__ */ jsx("span", {
								className: cn("text-[10px] font-medium px-1.5 py-0.5 rounded border", TASK_BADGE_TONES[task.badgeVariant ?? "primary"]),
								children: task.badge
							}) : null,
							task.dueDate ? /* @__PURE__ */ jsx("span", {
								className: cn("text-[10px] font-mono tabular-nums", resolveDueDateUrgencyClass(task.dueDate)),
								children: task.dueDate
							}) : null,
							task.assignee ? /* @__PURE__ */ jsxs("span", {
								className: "text-[10px] text-muted-foreground bg-muted/60 px-1.5 py-0.5 rounded",
								children: ["@", task.assignee]
							}) : null,
							task.tags?.map((tag) => /* @__PURE__ */ jsxs("span", {
								className: "text-[10px] text-muted-foreground border border-border/60 px-1.5 py-0.5 rounded",
								children: ["#", tag]
							}, tag))
						]
					}) : null] })
				}),
				layout !== "board" && task.priority && /* @__PURE__ */ jsx("span", {
					className: cn("text-[10px] font-medium px-1.5 py-0.5 rounded border capitalize shrink-0 self-center", PRIORITY_TONE[task.priority]),
					children: task.priority
				}),
				/* @__PURE__ */ jsxs("div", {
					className: cn("items-center gap-0.5 shrink-0", isLocked ? "flex" : "hidden group-hover:flex group-focus-within:flex"),
					children: [
						allowLock && /* @__PURE__ */ jsx("button", {
							type: "button",
							disabled,
							"aria-pressed": isLocked,
							onClick: () => toggleLock(task.id),
							"aria-label": isLocked ? `Unlock "${task.title}"` : `Lock "${task.title}"`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground hover:text-foreground cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: isLocked ? /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("rect", {
									width: "18",
									height: "11",
									x: "3",
									y: "11",
									rx: "2"
								}), /* @__PURE__ */ jsx("path", { d: "M7 11V7a5 5 0 0 1 10 0v4" })]
							}) : /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("rect", {
									width: "18",
									height: "11",
									x: "3",
									y: "11",
									rx: "2"
								}), /* @__PURE__ */ jsx("path", { d: "M7 11V7a5 5 0 0 1 9.9-1" })]
							})
						}),
						allowInlineEdit && !isLocked && /* @__PURE__ */ jsx("button", {
							type: "button",
							disabled,
							onClick: () => {
								setEditTitle(task.title);
								setEditing(true);
							},
							"aria-label": `Edit "${task.title}"`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground hover:text-foreground cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: /* @__PURE__ */ jsxs("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: [/* @__PURE__ */ jsx("path", { d: "M12 20h9" }), /* @__PURE__ */ jsx("path", { d: "M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" })]
							})
						}),
						layout === "board" && navButtons && !isLocked && groups.length > 1 && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("button", {
							ref: movePrevColBtnRef,
							type: "button",
							disabled: disabled || !prevGroupName,
							onClick: () => {
								if (!prevGroupName) return;
								moveTaskToGroup(task.id, prevGroupName);
								setPendingFocus({
									id: task.id,
									control: "movePrev"
								});
							},
							"aria-label": `Move "${task.title}" to previous column`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "m15 18-6-6 6-6" })
							})
						}), /* @__PURE__ */ jsx("button", {
							ref: moveNextColBtnRef,
							type: "button",
							disabled: disabled || !nextGroupName,
							onClick: () => {
								if (!nextGroupName) return;
								moveTaskToGroup(task.id, nextGroupName);
								setPendingFocus({
									id: task.id,
									control: "moveNext"
								});
							},
							"aria-label": `Move "${task.title}" to next column`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "m9 18 6-6-6-6" })
							})
						})] }),
						reorderable && !isLocked && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx("button", {
							ref: moveUpBtnRef,
							type: "button",
							disabled: disabled || index === 0,
							onClick: () => {
								moveTask(task.id, -1);
								if (index === 1) requestAnimationFrame(() => moveDownBtnRef.current?.focus());
							},
							"aria-label": `Move "${task.title}" up`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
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
						}), /* @__PURE__ */ jsx("button", {
							ref: moveDownBtnRef,
							type: "button",
							disabled: disabled || index === total - 1,
							onClick: () => {
								moveTask(task.id, 1);
								if (index === total - 2) requestAnimationFrame(() => moveUpBtnRef.current?.focus());
							},
							"aria-label": `Move "${task.title}" down`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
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
						})] }),
						!isLocked && /* @__PURE__ */ jsx("button", {
							type: "button",
							disabled,
							onClick: () => deleteTask(task.id),
							"aria-label": `Delete "${task.title}"`,
							className: "inline-flex size-6 items-center justify-center rounded hover:bg-destructive/15 text-muted-foreground hover:text-destructive cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring",
							children: /* @__PURE__ */ jsx("svg", {
								className: "size-3.5",
								viewBox: "0 0 24 24",
								fill: "none",
								stroke: "currentColor",
								strokeWidth: 2,
								strokeLinecap: "round",
								strokeLinejoin: "round",
								"aria-hidden": "true",
								children: /* @__PURE__ */ jsx("path", { d: "M18 6 6 18M6 6l12 12" })
							})
						})
					]
				})
			]
		}), (subtasks.length > 0 || allowSubtasks) && /* @__PURE__ */ jsxs("div", {
			className: "pl-6 space-y-1.5",
			children: [subtasks.length > 0 && /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs("div", {
				className: "flex items-center gap-2",
				children: [/* @__PURE__ */ jsx("div", {
					role: "progressbar",
					"aria-valuenow": subPct,
					"aria-valuemin": 0,
					"aria-valuemax": 100,
					"aria-label": "Subtasks progress",
					className: "h-1 flex-1 rounded-full bg-muted overflow-hidden",
					children: /* @__PURE__ */ jsx("div", {
						className: "h-full rounded-full bg-primary transition-all duration-300",
						style: { width: `${subPct}%` }
					})
				}), /* @__PURE__ */ jsxs("span", {
					className: "text-[10px] font-mono text-muted-foreground tabular-nums",
					children: [subPct, "%"]
				})]
			}), /* @__PURE__ */ jsx("ul", {
				className: "space-y-0.5",
				children: subtasks.map((sub) => /* @__PURE__ */ jsx(TodoSubitem, {
					id: sub.id,
					title: sub.title,
					completed: sub.completed,
					disabled: disabled || isLocked,
					onToggle: () => toggleSubtask(task.id, sub.id)
				}, sub.id))
			})] }), allowSubtasks && !isLocked && /* @__PURE__ */ jsx("form", {
				onSubmit: (e) => {
					e.preventDefault();
					const trimmed = subDraft.trim();
					if (!trimmed || disabled) return;
					addSubtask(task.id, trimmed);
					setSubDraft("");
				},
				className: "flex items-center gap-1.5 pt-0.5",
				children: /* @__PURE__ */ jsx("input", {
					type: "text",
					value: subDraft,
					onChange: (e) => setSubDraft(e.target.value),
					disabled,
					placeholder: "Add subtask...",
					"aria-label": `Add subtask to ${task.title}`,
					className: "h-6 flex-1 rounded border border-border/70 bg-muted/20 px-2 text-xs placeholder:text-muted-foreground focus:outline-none focus:border-primary"
				})
			})]
		})]
	});
});
TodoItem.displayName = "TodoItem";
var TodoFooter = React.forwardRef(function TodoFooter({ className, children, ...props }, ref) {
	const { items } = useTodo();
	const completed = items.filter((t) => t.completed).length;
	return /* @__PURE__ */ jsx("div", {
		ref,
		className: cn("vibe-todo-footer flex items-center justify-between gap-2 pt-2 border-t border-border/40 w-full text-xs text-muted-foreground", className),
		...props,
		children: children ?? /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsxs("span", { children: [
			completed,
			" of ",
			items.length,
			" completed"
		] }), /* @__PURE__ */ jsxs("span", { children: [items.length - completed, " remaining"] })] })
	});
});
TodoFooter.displayName = "TodoFooter";
var TodoEmpty = React.forwardRef(function TodoEmpty({ title = "No tasks yet", description = "Add a task above to start organizing your list.", icon = "checklist", variant = "dashed", size = "md", actions, className, children, ...props }, ref) {
	const hasCustomBody = Boolean(children);
	return /* @__PURE__ */ jsx(Empty, {
		ref,
		variant,
		size,
		icon: hasCustomBody ? false : icon,
		titleTag: "h4",
		title: hasCustomBody ? void 0 : title,
		description: hasCustomBody ? void 0 : description,
		actions,
		className: cn("vibe-todo-empty rounded-none border-border/80 bg-muted/20 p-8 gap-2 text-xs text-muted-foreground", className),
		...props,
		children
	});
});
TodoEmpty.displayName = "TodoEmpty";
var Todo = React.forwardRef(function Todo({ items, defaultItems = [], onItemsChange, onAdd, onToggle, onDelete, onEdit, onReorder, onMoveGroup, onLockToggle, onSubtaskToggle, onSubtaskAdd, layout = "list", groups: groupsProp, groupColors = {}, columnLimits = {}, collapsibleGroups = false, reorderable = true, searchable = false, searchPlaceholder = "Search tasks...", allowSubtasks = false, editable, allowInlineEdit, lockable, allowLock, locked = false, lock = false, checkbox = true, navButtons = false, quickAdd = false, keyboardNavigation = true, showProgress = true, placeholder = "Add a task...", disabled: disabledProp = false, variant = "default", showCounts = true, storageKey: storageKeyProp, persistKey, onKeyDown, className, children, ...props }, ref) {
	const reactId = useId();
	const resolvedEditable = editable ?? allowInlineEdit ?? true;
	const resolvedLockable = lockable ?? allowLock ?? true;
	const resolvedLocked = Boolean(lock || locked);
	const resolvedPersistKey = persistKey ?? storageKeyProp;
	const disabled = disabledProp || resolvedLocked;
	const storageKey = resolvedPersistKey ? `vibe-todo:${resolvedPersistKey}` : null;
	const [uncontrolledItems, setUncontrolledItems] = useState(() => {
		if (storageKey && typeof window !== "undefined") try {
			const raw = window.localStorage.getItem(storageKey);
			if (raw) {
				const parsed = JSON.parse(raw);
				if (Array.isArray(parsed)) return parsed;
			}
		} catch {}
		return defaultItems;
	});
	const [searchQuery, setSearchQuery] = useState("");
	const [draggedId, setDraggedId] = useState(null);
	const [pendingFocus, setPendingFocus] = useState(null);
	const [announcement, setAnnouncement] = useState("");
	const announce = useCallback((msg) => {
		setAnnouncement("");
		requestAnimationFrame(() => {
			setAnnouncement(msg);
		});
	}, []);
	const isControlled = items !== void 0;
	const currentItems = isControlled ? items : uncontrolledItems;
	useEffect(() => {
		if (!storageKey || isControlled || typeof window === "undefined") return;
		try {
			window.localStorage.setItem(storageKey, JSON.stringify(uncontrolledItems));
		} catch {}
	}, [
		isControlled,
		storageKey,
		uncontrolledItems
	]);
	const commit = useCallback((next) => {
		if (!isControlled) setUncontrolledItems(next);
		onItemsChange?.(next);
	}, [isControlled, onItemsChange]);
	const addTask = useCallback((title, group) => {
		const trimmed = title.trim();
		if (!trimmed || disabled) return;
		const targetGroup = group ?? groupsProp?.[0] ?? "General";
		const nextTask = {
			id: `${reactId}-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
			title: trimmed,
			completed: false,
			group: targetGroup,
			priority: "medium",
			subtasks: []
		};
		commit([...currentItems, nextTask]);
		onAdd?.(trimmed, targetGroup);
	}, [
		commit,
		currentItems,
		disabled,
		groupsProp,
		onAdd,
		reactId
	]);
	const toggleTask = useCallback((id) => {
		if (disabled) return;
		const target = currentItems.find((t) => t.id === id);
		if (!target || target.locked) return;
		const nextCompleted = !target.completed;
		commit(currentItems.map((t) => t.id === id ? {
			...t,
			completed: nextCompleted
		} : t));
		onToggle?.(id, nextCompleted);
	}, [
		commit,
		currentItems,
		disabled,
		onToggle
	]);
	const deleteTask = useCallback((id) => {
		if (disabled) return;
		if (currentItems.find((t) => t.id === id)?.locked) return;
		commit(currentItems.filter((t) => t.id !== id));
		onDelete?.(id);
	}, [
		commit,
		currentItems,
		disabled,
		onDelete
	]);
	const editTask = useCallback((id, updates) => {
		if (disabled) return;
		const target = currentItems.find((t) => t.id === id);
		if (!target || target.locked) return;
		commit(currentItems.map((t) => t.id === id ? {
			...t,
			...updates
		} : t));
		onEdit?.(id, updates);
	}, [
		commit,
		currentItems,
		disabled,
		onEdit
	]);
	const toggleLock = useCallback((id) => {
		if (disabled) return;
		const nextLocked = !currentItems.find((t) => t.id === id)?.locked;
		commit(currentItems.map((t) => t.id === id ? {
			...t,
			locked: !t.locked
		} : t));
		onLockToggle?.(id, nextLocked);
	}, [
		commit,
		currentItems,
		disabled,
		onLockToggle
	]);
	const moveTask = useCallback((id, direction) => {
		if (disabled || !reorderable) return;
		const idx = currentItems.findIndex((t) => t.id === id);
		const target = idx + direction;
		if (idx === -1 || target < 0 || target >= currentItems.length) return;
		if (currentItems[idx].locked) return;
		const copy = [...currentItems];
		const [item] = copy.splice(idx, 1);
		copy.splice(target, 0, item);
		commit(copy);
		onReorder?.(copy);
		announce(`${item.title} moved to position ${target + 1} of ${copy.length}`);
	}, [
		announce,
		commit,
		currentItems,
		disabled,
		onReorder,
		reorderable
	]);
	const moveTaskToGroup = useCallback((id, group) => {
		if (disabled) return;
		const target = currentItems.find((t) => t.id === id);
		if (!target || target.locked) return;
		const updated = currentItems.map((t) => t.id === id ? {
			...t,
			group
		} : t);
		commit(updated);
		onMoveGroup?.(id, group, updated);
		announce(`${target.title} moved to ${group}`);
	}, [
		announce,
		commit,
		currentItems,
		disabled,
		onMoveGroup
	]);
	const reorderTaskTo = useCallback((dragId, targetId) => {
		if (disabled || !reorderable || dragId === targetId) return;
		const fromIdx = currentItems.findIndex((t) => t.id === dragId);
		const toIdx = currentItems.findIndex((t) => t.id === targetId);
		if (fromIdx === -1 || toIdx === -1 || currentItems[fromIdx].locked) return;
		const copy = [...currentItems];
		const [dragged] = copy.splice(fromIdx, 1);
		if (dragged.group !== copy[toIdx]?.group && copy[toIdx]?.group) dragged.group = copy[toIdx].group;
		copy.splice(toIdx, 0, dragged);
		commit(copy);
		onReorder?.(copy);
		announce(`${dragged.title} moved to position ${toIdx + 1} of ${copy.length}`);
	}, [
		announce,
		commit,
		currentItems,
		disabled,
		onReorder,
		reorderable
	]);
	const toggleSubtask = useCallback((taskId, subtaskId) => {
		if (disabled) return;
		let toggledState = false;
		commit(currentItems.map((task) => {
			if (task.id !== taskId || task.locked) return task;
			return {
				...task,
				subtasks: (task.subtasks ?? []).map((sub) => {
					if (sub.id !== subtaskId) return sub;
					toggledState = !sub.completed;
					return {
						...sub,
						completed: toggledState
					};
				})
			};
		}));
		onSubtaskToggle?.(taskId, subtaskId, toggledState);
	}, [
		commit,
		currentItems,
		disabled,
		onSubtaskToggle
	]);
	const addSubtask = useCallback((taskId, title) => {
		const trimmed = title.trim();
		if (!trimmed || disabled) return;
		const newSub = {
			id: `sub-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
			title: trimmed,
			completed: false
		};
		commit(currentItems.map((task) => {
			if (task.id !== taskId || task.locked) return task;
			return {
				...task,
				subtasks: [...task.subtasks ?? [], newSub]
			};
		}));
		onSubtaskAdd?.(taskId, trimmed);
	}, [
		commit,
		currentItems,
		disabled,
		onSubtaskAdd
	]);
	const filteredItems = useMemo(() => {
		const q = searchQuery.trim().toLowerCase();
		if (!q) return currentItems;
		return currentItems.filter((t) => t.title.toLowerCase().includes(q) || t.description && t.description.toLowerCase().includes(q) || t.group && t.group.toLowerCase().includes(q));
	}, [currentItems, searchQuery]);
	const resolvedGroups = useMemo(() => {
		if (groupsProp && groupsProp.length > 0) return groupsProp;
		const seen = /* @__PURE__ */ new Set();
		currentItems.forEach((t) => seen.add(t.group || "General"));
		return seen.size > 0 ? Array.from(seen) : ["General"];
	}, [currentItems, groupsProp]);
	const ctxValue = useMemo(() => ({
		items: currentItems,
		filteredItems,
		groups: resolvedGroups,
		groupColors,
		layout,
		searchQuery,
		setSearchQuery,
		disabled,
		reorderable,
		checkbox,
		keyboardNavigation,
		allowSubtasks,
		allowInlineEdit: resolvedEditable,
		allowLock: resolvedLockable,
		navButtons,
		quickAdd,
		showProgress,
		columnLimits,
		draggedId,
		setDraggedId,
		pendingFocus,
		setPendingFocus,
		addTask,
		toggleTask,
		deleteTask,
		editTask,
		toggleLock,
		moveTask,
		moveTaskToGroup,
		reorderTaskTo,
		toggleSubtask,
		addSubtask
	}), [
		addSubtask,
		addTask,
		checkbox,
		columnLimits,
		currentItems,
		deleteTask,
		disabled,
		draggedId,
		editTask,
		filteredItems,
		groupColors,
		keyboardNavigation,
		layout,
		moveTask,
		moveTaskToGroup,
		navButtons,
		pendingFocus,
		quickAdd,
		reorderTaskTo,
		reorderable,
		resolvedEditable,
		resolvedGroups,
		resolvedLockable,
		searchQuery,
		showProgress,
		toggleLock,
		toggleSubtask,
		toggleTask
	]);
	const handleRootKeyDown = (e) => {
		onKeyDown?.(e);
		if (e.defaultPrevented || !keyboardNavigation || e.altKey) return;
		if (e.key !== "ArrowDown" && e.key !== "ArrowUp") return;
		const target = e.target;
		if (target.tagName === "TEXTAREA" || target.tagName === "INPUT" && target.type === "text") return;
		const checkBoxes = Array.from(e.currentTarget.querySelectorAll(".vibe-todo-item input[type=\"checkbox\"]:not(:disabled)"));
		const currentIdx = checkBoxes.indexOf(target);
		if (currentIdx === -1) return;
		const nextIdx = e.key === "ArrowDown" ? currentIdx + 1 : currentIdx - 1;
		if (nextIdx >= 0 && nextIdx < checkBoxes.length) {
			e.preventDefault();
			checkBoxes[nextIdx].focus();
		}
	};
	return /* @__PURE__ */ jsx(TodoContext.Provider, {
		value: ctxValue,
		children: /* @__PURE__ */ jsxs("div", {
			ref,
			onKeyDown: handleRootKeyDown,
			className: cn("vibe-todo space-y-3", VARIANT_CLASSES[variant], className),
			...props,
			children: [/* @__PURE__ */ jsx("div", {
				role: "status",
				"aria-live": "polite",
				"aria-atomic": "true",
				className: "sr-only",
				children: announcement
			}), children ? children : /* @__PURE__ */ jsxs(Fragment, { children: [
				(searchable || showCounts) && /* @__PURE__ */ jsx(TodoHeader, {
					searchable,
					searchPlaceholder
				}),
				/* @__PURE__ */ jsx(TodoInput, { placeholder }),
				filteredItems.length === 0 && layout === "list" ? /* @__PURE__ */ jsx(TodoEmpty, {}) : layout === "board" ? /* @__PURE__ */ jsx(TodoContent, { children: resolvedGroups.map((group) => {
					const groupTasks = filteredItems.filter((t) => (t.group || "General") === group);
					return /* @__PURE__ */ jsx(TodoGroup, {
						name: group,
						collapsible: collapsibleGroups,
						children: groupTasks.length === 0 ? /* @__PURE__ */ jsxs(TodoEmpty, {
							className: "py-4",
							children: ["No tasks in ", group]
						}) : groupTasks.map((task, idx) => /* @__PURE__ */ jsx(TodoItem, {
							task,
							index: idx,
							total: groupTasks.length
						}, task.id))
					}, group);
				}) }) : /* @__PURE__ */ jsx(TodoContent, { children: filteredItems.map((task, idx) => /* @__PURE__ */ jsx(TodoItem, {
					task,
					index: idx,
					total: filteredItems.length
				}, task.id)) }),
				showCounts && currentItems.length > 0 && /* @__PURE__ */ jsx(TodoFooter, {})
			] })]
		})
	});
});
Todo.displayName = "Todo";
//#endregion
export { Todo, TodoContent, TodoDescription, TodoEmpty, TodoFooter, TodoGroup, TodoHeader, TodoInput, TodoItem, TodoSubitem, TodoSubtask, TodoTitle, useTodo };
