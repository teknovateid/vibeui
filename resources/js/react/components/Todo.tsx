import React, {
    createContext,
    useCallback,
    useContext,
    useEffect,
    useId,
    useMemo,
    useState,
} from 'react';
import { cn } from '../lib/cn';

export interface TodoSubtaskItem {
    id: string;
    title: string;
    completed: boolean;
}

export interface TodoTask {
    id: string;
    title: string;
    description?: string;
    completed: boolean;
    group?: string;
    priority?: 'low' | 'medium' | 'high';
    badge?: string;
    badgeVariant?: 'primary' | 'secondary' | 'success' | 'warning' | 'destructive';
    assignee?: string;
    dueDate?: string;
    tags?: string[];
    locked?: boolean;
    order?: number;
    subtasks?: TodoSubtaskItem[];
}

export interface TodoProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange' | 'onToggle'> {
    items?: TodoTask[];
    defaultItems?: TodoTask[];
    onItemsChange?: (items: TodoTask[]) => void;
    onAdd?: (title: string, group?: string) => void;
    onToggle?: (id: string, completed: boolean) => void;
    onDelete?: (id: string) => void;
    onEdit?: (id: string, updates: Partial<TodoTask>) => void;
    onReorder?: (items: TodoTask[]) => void;
    onMoveGroup?: (id: string, group: string, items: TodoTask[]) => void;
    onLockToggle?: (id: string, locked: boolean) => void;
    onSubtaskToggle?: (taskId: string, subtaskId: string, completed: boolean) => void;
    onSubtaskAdd?: (taskId: string, title: string) => void;
    layout?: 'list' | 'board';
    groups?: string[];
    groupColors?: Record<string, string>;
    columnLimits?: Record<string, number>;
    collapsibleGroups?: boolean;
    reorderable?: boolean;
    searchable?: boolean;
    searchPlaceholder?: string;
    allowSubtasks?: boolean;
    allowInlineEdit?: boolean;
    allowLock?: boolean;
    lock?: boolean;
    navButtons?: boolean;
    quickAdd?: boolean;
    keyboardNavigation?: boolean;
    showProgress?: boolean;
    placeholder?: string;
    disabled?: boolean;
    variant?: 'default' | 'bordered' | 'minimal';
    showCounts?: boolean;
    persistKey?: string;
    children?: React.ReactNode;
}

interface TodoContextValue {
    items: TodoTask[];
    filteredItems: TodoTask[];
    groups: string[];
    groupColors: Record<string, string>;
    layout: 'list' | 'board';
    searchQuery: string;
    setSearchQuery: (q: string) => void;
    disabled: boolean;
    reorderable: boolean;
    allowSubtasks: boolean;
    allowInlineEdit: boolean;
    allowLock: boolean;
    navButtons: boolean;
    quickAdd: boolean;
    showProgress: boolean;
    columnLimits: Record<string, number>;
    draggedId: string | null;
    setDraggedId: (id: string | null) => void;
    addTask: (title: string, group?: string) => void;
    toggleTask: (id: string) => void;
    deleteTask: (id: string) => void;
    editTask: (id: string, updates: Partial<TodoTask>) => void;
    toggleLock: (id: string) => void;
    moveTask: (id: string, direction: -1 | 1) => void;
    moveTaskToGroup: (id: string, group: string) => void;
    reorderTaskTo: (dragId: string, targetId: string) => void;
    toggleSubtask: (taskId: string, subtaskId: string) => void;
    addSubtask: (taskId: string, title: string) => void;
}

const TodoContext = createContext<TodoContextValue | null>(null);

export function useTodo() {
    const ctx = useContext(TodoContext);
    if (!ctx) {
        throw new Error('Todo compound components must be rendered inside <Todo>');
    }
    return ctx;
}

const PRIORITY_TONE: Record<NonNullable<TodoTask['priority']>, string> = {
    high: 'bg-destructive/15 text-destructive border-destructive/30',
    medium: 'bg-warning/15 text-warning-foreground border-warning/30',
    low: 'bg-muted text-muted-foreground border-border',
};

const VARIANT_CLASSES: Record<NonNullable<TodoProps['variant']>, string> = {
    default: 'rounded-xl border border-border bg-card p-4 shadow-xs',
    bordered: 'rounded-xl border-2 border-border bg-background p-4',
    minimal: 'bg-transparent p-0 border-0',
};

export interface TodoHeaderProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    searchable?: boolean;
    searchPlaceholder?: string;
    children?: React.ReactNode;
}

export function TodoHeader({
    title,
    searchable = false,
    searchPlaceholder = 'Search tasks...',
    className,
    children,
    ...props
}: TodoHeaderProps) {
    const { items, searchQuery, setSearchQuery, showProgress } = useTodo();
    const completed = items.filter((t) => t.completed).length;

    return (
        <div className={cn('vibe-todo-header flex flex-wrap items-center justify-between gap-2 pb-1.5 border-b border-border/40 w-full text-xs text-muted-foreground', className)} {...props}>
            <div className="flex items-center gap-2 min-w-0">
                {title ? <span className="text-sm font-semibold text-foreground">{title}</span> : null}
                {showProgress && items.length > 0 && (
                    <span className="inline-flex items-center rounded-md bg-muted px-2 py-0.5 text-[11px] font-mono text-muted-foreground">
                        {completed}/{items.length}
                    </span>
                )}
            </div>
            <div className="flex flex-wrap items-center gap-2">
                {searchable && (
                    <div className="relative">
                        <input
                            type="search"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder={searchPlaceholder}
                            aria-label={searchPlaceholder}
                            className="h-8 w-44 sm:w-56 rounded-lg border border-input bg-background px-2.5 text-xs placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-primary"
                        />
                    </div>
                )}
                {children}
            </div>
        </div>
    );
}

export interface TodoInputProps extends React.FormHTMLAttributes<HTMLFormElement> {
    group?: string;
    placeholder?: string;
    buttonLabel?: string;
}

export function TodoInput({
    group,
    placeholder = 'Add a task...',
    buttonLabel = 'Add',
    className,
    ...props
}: TodoInputProps) {
    const { addTask, disabled } = useTodo();
    const [draft, setDraft] = useState('');

    const handleSubmit = (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();
        const trimmed = draft.trim();
        if (!trimmed || disabled) return;
        addTask(trimmed, group);
        setDraft('');
    };

    return (
        <form onSubmit={handleSubmit} className={cn('vibe-todo-input flex items-center gap-2 w-full', className)} {...props}>
            <div className="relative flex-1 min-w-0">
                <input
                    type="text"
                    value={draft}
                    onChange={(e) => setDraft(e.target.value)}
                    disabled={disabled}
                    placeholder={placeholder}
                    aria-label={placeholder}
                    className="w-full h-10 rounded-xl border border-input bg-background px-3.5 pr-10 text-sm text-foreground placeholder:text-muted-foreground transition-all focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary disabled:opacity-50"
                />
                <div className="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground/50">
                    <kbd className="hidden sm:inline-flex items-center rounded border border-border bg-muted px-1.5 py-0.5 font-mono text-[10px]">↵</kbd>
                </div>
            </div>
            <button
                type="submit"
                disabled={disabled || !draft.trim()}
                className="inline-flex shrink-0 items-center gap-1.5 h-10 px-4 rounded-xl bg-primary text-primary-foreground text-xs font-medium hover:bg-primary/90 disabled:opacity-50 disabled:pointer-events-none cursor-pointer transition-colors"
            >
                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>{buttonLabel}</span>
            </button>
        </form>
    );
}

export function TodoContent({ className, children, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    const { layout } = useTodo();
    return (
        <div
            className={cn(
                'vibe-todo-content',
                layout === 'board'
                    ? 'flex flex-col md:flex-row items-stretch overflow-x-auto pb-2 gap-4 w-full min-h-0'
                    : 'flex flex-col w-full gap-3',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}

export interface TodoGroupProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    name: string;
    title?: React.ReactNode;
    color?: string;
    limit?: number;
    collapsible?: boolean;
    defaultCollapsed?: boolean;
    quickAdd?: boolean;
    quickAddPlaceholder?: string;
    children?: React.ReactNode;
}

const COLUMN_COLOR_DOTS: Record<string, string> = {
    primary: 'bg-primary',
    success: 'bg-success',
    warning: 'bg-warning',
    destructive: 'bg-destructive',
    info: 'bg-info',
    muted: 'bg-muted-foreground',
};

const TASK_BADGE_TONES: Record<NonNullable<TodoTask['badgeVariant']>, string> = {
    primary: 'bg-primary/10 text-primary border-primary/25',
    secondary: 'bg-secondary text-secondary-foreground border-border/60',
    success: 'bg-success/15 text-success border-success/25',
    warning: 'bg-warning/15 text-warning-foreground border-warning/25',
    destructive: 'bg-destructive/15 text-destructive border-destructive/25',
};

export function TodoGroup({
    name,
    title,
    color,
    limit,
    collapsible = false,
    defaultCollapsed = false,
    quickAdd: groupQuickAdd,
    quickAddPlaceholder = '+ Quick add task...',
    className,
    children,
    ...props
}: TodoGroupProps) {
    const {
        filteredItems,
        columnLimits,
        groupColors,
        quickAdd: ctxQuickAdd,
        addTask,
        draggedId,
        setDraggedId,
        moveTaskToGroup,
        disabled,
    } = useTodo();
    const [collapsed, setCollapsed] = useState(defaultCollapsed);
    const [isDragOver, setIsDragOver] = useState(false);
    const [quickDraft, setQuickDraft] = useState('');

    const groupTasks = filteredItems.filter((t) => (t.group || 'General') === name);
    const resolvedLimit = limit ?? columnLimits[name];
    const resolvedColor = color ?? groupColors[name];
    const atLimit = resolvedLimit !== undefined && groupTasks.length >= resolvedLimit;
    const enableQuickAdd = (groupQuickAdd ?? ctxQuickAdd) && !atLimit;

    return (
        <div
            onDragOver={(e) => {
                if (disabled || !draggedId) return;
                e.preventDefault();
                setIsDragOver(true);
            }}
            onDragLeave={() => setIsDragOver(false)}
            onDrop={(e) => {
                e.preventDefault();
                setIsDragOver(false);
                if (disabled) return;
                const dropId = e.dataTransfer.getData('text/plain') || draggedId;
                if (dropId && !atLimit) {
                    moveTaskToGroup(dropId, name);
                }
                setDraggedId(null);
            }}
            className={cn(
                'vibe-todo-group flex flex-col flex-1 min-w-0 md:min-w-[280px] max-w-full gap-2 border border-border/60 bg-muted/30 dark:bg-muted/10 p-3 sm:p-4 transition-all duration-200 overflow-hidden',
                isDragOver && !atLimit && 'ring-2 ring-primary/50 bg-primary/5 border-primary/40',
                isDragOver && atLimit && 'border-destructive/60 bg-destructive/5',
                className,
            )}
            {...props}
        >
            <div className="flex items-center justify-between gap-2 pb-1 border-b border-border/60">
                <button
                    type="button"
                    disabled={!collapsible}
                    onClick={() => collapsible && setCollapsed((c) => !c)}
                    className={cn(
                        'inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-muted-foreground',
                        collapsible && 'hover:text-foreground cursor-pointer',
                    )}
                >
                    {collapsible && (
                        <svg
                            className={cn('size-3.5 transition-transform', collapsed && '-rotate-90')}
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth={2}
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    )}
                    {resolvedColor ? (
                        <span
                            className={cn('size-2 rounded-full shrink-0', COLUMN_COLOR_DOTS[resolvedColor])}
                            style={!COLUMN_COLOR_DOTS[resolvedColor] ? { backgroundColor: resolvedColor } : undefined}
                            aria-hidden="true"
                        />
                    ) : null}
                    <span>{title ?? name}</span>
                </button>
                <span
                    className={cn(
                        'text-[11px] font-mono',
                        atLimit ? 'text-destructive font-semibold' : 'text-muted-foreground',
                    )}
                >
                    {groupTasks.length}
                    {resolvedLimit !== undefined ? `/${resolvedLimit}` : ''}
                </span>
            </div>
            {!collapsed && <div className="space-y-2">{children}</div>}
            {!collapsed && enableQuickAdd ? (
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        const trimmed = quickDraft.trim();
                        if (!trimmed || disabled) return;
                        addTask(trimmed, name);
                        setQuickDraft('');
                    }}
                    className="pt-1 mt-auto"
                >
                    <input
                        type="text"
                        value={quickDraft}
                        onChange={(e) => setQuickDraft(e.target.value)}
                        disabled={disabled}
                        placeholder={quickAddPlaceholder}
                        aria-label={`Quick add task to ${name}`}
                        className="h-8 w-full rounded-lg border border-dashed border-border/80 bg-background/60 px-2.5 text-xs text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:border-solid"
                    />
                </form>
            ) : null}
        </div>
    );
}

export function TodoTitle({
    className,
    completed = false,
    children,
    ...props
}: React.HTMLAttributes<HTMLSpanElement> & { completed?: boolean }) {
    return (
        <span
            className={cn(
                'vibe-todo-title text-sm font-medium leading-snug text-foreground block wrap-break-word',
                completed && 'line-through text-muted-foreground/80',
                className,
            )}
            {...props}
        >
            {children}
        </span>
    );
}

export function TodoDescription({ className, children, ...props }: React.HTMLAttributes<HTMLParagraphElement>) {
    return (
        <p className={cn('text-xs text-muted-foreground mt-0.5 line-clamp-2', className)} {...props}>
            {children}
        </p>
    );
}

export interface TodoSubitemProps extends React.HTMLAttributes<HTMLLIElement> {
    id: string;
    title: string;
    completed?: boolean;
    onToggle?: () => void;
    disabled?: boolean;
}

export function TodoSubitem({
    id: _id,
    title,
    completed = false,
    onToggle,
    disabled = false,
    className,
    ...props
}: TodoSubitemProps) {
    return (
        <li
            className={cn(
                'vibe-todo-subtask group/subtask flex items-center gap-2 py-1 px-1.5 rounded-lg hover:bg-muted/40 transition-colors text-xs text-foreground/90',
                completed && 'is-completed text-muted-foreground/60 line-through',
                className,
            )}
            {...props}
        >
            <input
                type="checkbox"
                checked={completed}
                disabled={disabled}
                onChange={() => onToggle?.()}
                aria-label={title}
                className="size-3.5 rounded border-input accent-primary cursor-pointer"
            />
            <span className="truncate">{title}</span>
        </li>
    );
}

export const TodoSubtask = TodoSubitem;

export interface TodoItemProps extends React.HTMLAttributes<HTMLDivElement> {
    task: TodoTask;
    index?: number;
    total?: number;
}

export function TodoItem({
    task,
    index = 0,
    total = 1,
    className,
    children,
    ...props
}: TodoItemProps) {
    const {
        layout,
        groups,
        navButtons,
        disabled,
        reorderable,
        allowSubtasks,
        allowInlineEdit,
        allowLock,
        draggedId,
        setDraggedId,
        toggleTask,
        deleteTask,
        editTask,
        toggleLock,
        moveTask,
        moveTaskToGroup,
        reorderTaskTo,
        toggleSubtask,
        addSubtask,
    } = useTodo();

    const currentGroupIndex = groups.indexOf(task.group || 'General');
    const prevGroupName = currentGroupIndex > 0 ? groups[currentGroupIndex - 1] : null;
    const nextGroupName = currentGroupIndex >= 0 && currentGroupIndex < groups.length - 1 ? groups[currentGroupIndex + 1] : null;

    const [editing, setEditing] = useState(false);
    const [editTitle, setEditTitle] = useState(task.title);
    const [subDraft, setSubDraft] = useState('');
    const [isOver, setIsOver] = useState(false);

    const isLocked = Boolean(task.locked);
    const canDrag = reorderable && !disabled && !isLocked;

    const subtasks = task.subtasks ?? [];
    const doneSubtasks = subtasks.filter((s) => s.completed).length;
    const subPct = subtasks.length > 0 ? Math.round((doneSubtasks / subtasks.length) * 100) : 0;

    const saveEdit = () => {
        const next = editTitle.trim();
        if (next && next !== task.title) {
            editTask(task.id, { title: next });
        } else {
            setEditTitle(task.title);
        }
        setEditing(false);
    };

    return (
        <div
            draggable={canDrag}
            onDragStart={(e) => {
                if (!canDrag) return;
                e.dataTransfer.setData('text/plain', task.id);
                e.dataTransfer.effectAllowed = 'move';
                setDraggedId(task.id);
            }}
            onDragEnd={() => {
                setDraggedId(null);
                setIsOver(false);
            }}
            onDragOver={(e) => {
                if (!reorderable || disabled || !draggedId || draggedId === task.id) return;
                e.preventDefault();
                setIsOver(true);
            }}
            onDragLeave={() => setIsOver(false)}
            onDrop={(e) => {
                e.preventDefault();
                setIsOver(false);
                if (!reorderable || disabled) return;
                const dragId = e.dataTransfer.getData('text/plain') || draggedId;
                if (dragId && dragId !== task.id) {
                    reorderTaskTo(dragId, task.id);
                }
                setDraggedId(null);
            }}
            className={cn(
                'vibe-todo-item group relative flex flex-col justify-center gap-2 p-3 sm:p-3.5 text-sm border border-border/70 dark:border-border/40 bg-card shadow-2xs hover:shadow-xs transition-all duration-150 select-none',
                task.completed && 'is-completed opacity-75 bg-muted/30',
                draggedId === task.id && 'opacity-40 scale-[0.99] ring-2 ring-primary/40',
                isOver && 'border-primary ring-1 ring-primary/30',
                canDrag && 'cursor-grab active:cursor-grabbing',
                className,
            )}
            {...props}
        >
            <div className="flex items-start gap-2.5 min-w-0">
                {canDrag && (
                    <span className="mt-1 text-muted-foreground/50 group-hover:text-muted-foreground select-none shrink-0" aria-hidden="true">
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="currentColor">
                            <circle cx="9" cy="6" r="1.5" />
                            <circle cx="15" cy="6" r="1.5" />
                            <circle cx="9" cy="12" r="1.5" />
                            <circle cx="15" cy="12" r="1.5" />
                            <circle cx="9" cy="18" r="1.5" />
                            <circle cx="15" cy="18" r="1.5" />
                        </svg>
                    </span>
                )}
                <input
                    type="checkbox"
                    checked={task.completed}
                    disabled={disabled || isLocked}
                    onChange={() => toggleTask(task.id)}
                    aria-label={task.title}
                    className="mt-0.5 size-4 rounded border-input accent-primary cursor-pointer shrink-0"
                />

                <div className="flex-1 min-w-0">
                    {children ?? (
                        <>
                            {editing ? (
                                <input
                                    type="text"
                                    value={editTitle}
                                    autoFocus
                                    onChange={(e) => setEditTitle(e.target.value)}
                                    onBlur={saveEdit}
                                    onKeyDown={(e) => {
                                        if (e.key === 'Enter') saveEdit();
                                        if (e.key === 'Escape') {
                                            setEditTitle(task.title);
                                            setEditing(false);
                                        }
                                    }}
                                    className="w-full h-7 rounded border border-primary bg-background px-2 text-sm focus:outline-none"
                                />
                            ) : (
                                <div
                                    onDoubleClick={() => {
                                        if (allowInlineEdit && !disabled && !isLocked) {
                                            setEditTitle(task.title);
                                            setEditing(true);
                                        }
                                    }}
                                >
                                    <TodoTitle completed={task.completed}>{task.title}</TodoTitle>
                                    {task.description && <TodoDescription>{task.description}</TodoDescription>}
                                </div>
                            )}
                            {(layout === 'board' && task.priority) || task.badge || task.dueDate || task.assignee || (task.tags && task.tags.length > 0) ? (
                                <div className="mt-1.5 flex items-center gap-1.5 flex-wrap">
                                    {layout === 'board' && task.priority ? (
                                        <span
                                            className={cn(
                                                'text-[10px] font-medium px-1.5 py-0.5 rounded border capitalize',
                                                PRIORITY_TONE[task.priority],
                                            )}
                                        >
                                            {task.priority}
                                        </span>
                                    ) : null}
                                    {task.badge ? (
                                        <span
                                            className={cn(
                                                'text-[10px] font-medium px-1.5 py-0.5 rounded border',
                                                TASK_BADGE_TONES[task.badgeVariant ?? 'primary'],
                                            )}
                                        >
                                            {task.badge}
                                        </span>
                                    ) : null}
                                    {task.dueDate ? (
                                        <span className="text-[10px] text-muted-foreground font-mono">
                                            {task.dueDate}
                                        </span>
                                    ) : null}
                                    {task.assignee ? (
                                        <span className="text-[10px] text-muted-foreground bg-muted/60 px-1.5 py-0.5 rounded">
                                            @{task.assignee}
                                        </span>
                                    ) : null}
                                    {task.tags?.map((tag) => (
                                        <span key={tag} className="text-[10px] text-muted-foreground border border-border/60 px-1.5 py-0.5 rounded">
                                            #{tag}
                                        </span>
                                    ))}
                                </div>
                            ) : null}
                        </>
                    )}
                </div>

                {layout !== 'board' && task.priority && (
                    <span
                        className={cn(
                            'text-[10px] font-medium px-1.5 py-0.5 rounded border capitalize shrink-0 self-center',
                            PRIORITY_TONE[task.priority],
                        )}
                    >
                        {task.priority}
                    </span>
                )}

                <div
                    className={cn(
                        'items-center gap-0.5 shrink-0',
                        isLocked
                            ? 'flex'
                            : 'hidden group-hover:flex group-focus-within:flex',
                    )}
                >
                    {allowLock && (
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={() => toggleLock(task.id)}
                            aria-label={isLocked ? `Unlock "${task.title}"` : `Lock "${task.title}"`}
                            className="inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            {isLocked ? (
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            ) : (
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 9.9-1" />
                                </svg>
                            )}
                        </button>
                    )}

                    {allowInlineEdit && !isLocked && (
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={() => {
                                setEditTitle(task.title);
                                setEditing(true);
                            }}
                            aria-label={`Edit "${task.title}"`}
                            className="inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground hover:text-foreground cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                        </button>
                    )}

                    {layout === 'board' && navButtons && !isLocked && groups.length > 1 && (
                        <>
                            <button
                                type="button"
                                disabled={disabled || !prevGroupName}
                                onClick={() => prevGroupName && moveTaskToGroup(task.id, prevGroupName)}
                                aria-label={`Move "${task.title}" to previous column`}
                                className="inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                disabled={disabled || !nextGroupName}
                                onClick={() => nextGroupName && moveTaskToGroup(task.id, nextGroupName)}
                                aria-label={`Move "${task.title}" to next column`}
                                className="inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </>
                    )}

                    {reorderable && !isLocked && (
                        <>
                            <button
                                type="button"
                                disabled={disabled || index === 0}
                                onClick={() => moveTask(task.id, -1)}
                                aria-label={`Move "${task.title}" up`}
                                className="inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m18 15-6-6-6 6" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                disabled={disabled || index === total - 1}
                                onClick={() => moveTask(task.id, 1)}
                                aria-label={`Move "${task.title}" down`}
                                className="inline-flex size-6 items-center justify-center rounded hover:bg-muted text-muted-foreground disabled:opacity-30 cursor-pointer"
                            >
                                <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                        </>
                    )}

                    {!isLocked && (
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={() => deleteTask(task.id)}
                            aria-label={`Delete "${task.title}"`}
                            className="inline-flex size-6 items-center justify-center rounded hover:bg-destructive/15 text-muted-foreground hover:text-destructive cursor-pointer"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    )}
                </div>
            </div>

            {(subtasks.length > 0 || allowSubtasks) && (
                <div className="pl-6 space-y-1.5">
                    {subtasks.length > 0 && (
                        <>
                            <div className="flex items-center gap-2">
                                <div className="h-1 flex-1 rounded-full bg-muted overflow-hidden">
                                    <div
                                        className="h-full rounded-full bg-primary transition-all duration-300"
                                        style={{ width: `${subPct}%` }}
                                    />
                                </div>
                                <span className="text-[10px] font-mono text-muted-foreground">{subPct}%</span>
                            </div>
                            <ul className="space-y-0.5">
                                {subtasks.map((sub) => (
                                    <TodoSubitem
                                        key={sub.id}
                                        id={sub.id}
                                        title={sub.title}
                                        completed={sub.completed}
                                        disabled={disabled || isLocked}
                                        onToggle={() => toggleSubtask(task.id, sub.id)}
                                    />
                                ))}
                            </ul>
                        </>
                    )}
                    {allowSubtasks && !isLocked && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                const trimmed = subDraft.trim();
                                if (!trimmed || disabled) return;
                                addSubtask(task.id, trimmed);
                                setSubDraft('');
                            }}
                            className="flex items-center gap-1.5 pt-0.5"
                        >
                            <input
                                type="text"
                                value={subDraft}
                                onChange={(e) => setSubDraft(e.target.value)}
                                disabled={disabled}
                                placeholder="Add subtask..."
                                aria-label={`Add subtask to ${task.title}`}
                                className="h-6 flex-1 rounded border border-border/70 bg-muted/20 px-2 text-xs placeholder:text-muted-foreground focus:outline-none focus:border-primary"
                            />
                        </form>
                    )}
                </div>
            )}
        </div>
    );
}

export function TodoFooter({ className, children, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    const { items } = useTodo();
    const completed = items.filter((t) => t.completed).length;

    return (
        <div
            className={cn(
                'vibe-todo-footer flex items-center justify-between gap-2 pt-2 border-t border-border/40 w-full text-xs text-muted-foreground',
                className,
            )}
            {...props}
        >
            {children ?? (
                <>
                    <span>{completed} of {items.length} completed</span>
                    <span>{items.length - completed} remaining</span>
                </>
            )}
        </div>
    );
}

export interface TodoEmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
}

export function TodoEmpty({
    title = 'No tasks yet',
    description = 'Add a task above to start organizing your list.',
    icon,
    className,
    children,
    ...props
}: TodoEmptyProps) {
    return (
        <div
            className={cn(
                'vibe-todo-empty flex flex-col items-center justify-center p-8 text-center border border-dashed border-border/80 bg-muted/20 text-xs text-muted-foreground',
                className,
            )}
            {...props}
        >
            {children ?? (
                <>
                    <div className="size-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-3" aria-hidden="true">
                        {icon ?? (
                            <svg className="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round">
                                <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        )}
                    </div>
                    {title ? <h4 className="text-sm font-semibold text-foreground">{title}</h4> : null}
                    {description ? <p className="text-xs text-muted-foreground mt-1 max-w-xs">{description}</p> : null}
                </>
            )}
        </div>
    );
}

export function Todo({
    items,
    defaultItems = [],
    onItemsChange,
    onAdd,
    onToggle,
    onDelete,
    onEdit,
    onReorder,
    onMoveGroup,
    onLockToggle,
    onSubtaskToggle,
    onSubtaskAdd,
    layout = 'list',
    groups: groupsProp,
    groupColors = {},
    columnLimits = {},
    collapsibleGroups = false,
    reorderable = true,
    searchable = false,
    searchPlaceholder = 'Search tasks...',
    allowSubtasks = false,
    allowInlineEdit = true,
    allowLock = true,
    lock = false,
    navButtons = false,
    quickAdd = false,
    keyboardNavigation = true,
    showProgress = true,
    placeholder = 'Add a task...',
    disabled: disabledProp = false,
    variant = 'default',
    showCounts = true,
    persistKey,
    onKeyDown,
    className,
    children,
    ...props
}: TodoProps) {
    const reactId = useId();
    const disabled = disabledProp || lock;
    const storageKey = persistKey ? `vibe-todo:${persistKey}` : null;

    const [uncontrolledItems, setUncontrolledItems] = useState<TodoTask[]>(() => {
        if (storageKey && typeof window !== 'undefined') {
            try {
                const raw = window.localStorage.getItem(storageKey);
                if (raw) {
                    const parsed = JSON.parse(raw);
                    if (Array.isArray(parsed)) return parsed;
                }
            } catch {
                // ignore corrupt storage
            }
        }
        return defaultItems;
    });
    const [searchQuery, setSearchQuery] = useState('');
    const [draggedId, setDraggedId] = useState<string | null>(null);

    const isControlled = items !== undefined;
    const currentItems = isControlled ? items : uncontrolledItems;

    useEffect(() => {
        if (!storageKey || isControlled || typeof window === 'undefined') return;
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(uncontrolledItems));
        } catch {
            // ignore quota errors
        }
    }, [isControlled, storageKey, uncontrolledItems]);

    const commit = useCallback(
        (next: TodoTask[]) => {
            if (!isControlled) setUncontrolledItems(next);
            onItemsChange?.(next);
        },
        [isControlled, onItemsChange],
    );

    const addTask = useCallback(
        (title: string, group?: string) => {
            const trimmed = title.trim();
            if (!trimmed || disabled) return;
            const targetGroup = group ?? groupsProp?.[0] ?? 'General';
            const nextTask: TodoTask = {
                id: `${reactId}-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
                title: trimmed,
                completed: false,
                group: targetGroup,
                priority: 'medium',
                subtasks: [],
            };
            commit([...currentItems, nextTask]);
            onAdd?.(trimmed, targetGroup);
        },
        [commit, currentItems, disabled, groupsProp, onAdd, reactId],
    );

    const toggleTask = useCallback(
        (id: string) => {
            if (disabled) return;
            const target = currentItems.find((t) => t.id === id);
            if (!target || target.locked) return;
            const nextCompleted = !target.completed;
            commit(
                currentItems.map((t) => (t.id === id ? { ...t, completed: nextCompleted } : t)),
            );
            onToggle?.(id, nextCompleted);
        },
        [commit, currentItems, disabled, onToggle],
    );

    const deleteTask = useCallback(
        (id: string) => {
            if (disabled) return;
            const target = currentItems.find((t) => t.id === id);
            if (target?.locked) return;
            commit(currentItems.filter((t) => t.id !== id));
            onDelete?.(id);
        },
        [commit, currentItems, disabled, onDelete],
    );

    const editTask = useCallback(
        (id: string, updates: Partial<TodoTask>) => {
            if (disabled) return;
            const target = currentItems.find((t) => t.id === id);
            if (!target || target.locked) return;
            commit(currentItems.map((t) => (t.id === id ? { ...t, ...updates } : t)));
            onEdit?.(id, updates);
        },
        [commit, currentItems, disabled, onEdit],
    );

    const toggleLock = useCallback(
        (id: string) => {
            if (disabled) return;
            const target = currentItems.find((t) => t.id === id);
            const nextLocked = !target?.locked;
            commit(currentItems.map((t) => (t.id === id ? { ...t, locked: !t.locked } : t)));
            onLockToggle?.(id, nextLocked);
        },
        [commit, currentItems, disabled, onLockToggle],
    );

    const moveTask = useCallback(
        (id: string, direction: -1 | 1) => {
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
        },
        [commit, currentItems, disabled, onReorder, reorderable],
    );

    const moveTaskToGroup = useCallback(
        (id: string, group: string) => {
            if (disabled) return;
            const target = currentItems.find((t) => t.id === id);
            if (!target || target.locked) return;
            const updated = currentItems.map((t) => (t.id === id ? { ...t, group } : t));
            commit(updated);
            onMoveGroup?.(id, group, updated);
        },
        [commit, currentItems, disabled, onMoveGroup],
    );

    const reorderTaskTo = useCallback(
        (dragId: string, targetId: string) => {
            if (disabled || !reorderable || dragId === targetId) return;
            const fromIdx = currentItems.findIndex((t) => t.id === dragId);
            const toIdx = currentItems.findIndex((t) => t.id === targetId);
            if (fromIdx === -1 || toIdx === -1 || currentItems[fromIdx].locked) return;
            const copy = [...currentItems];
            const [dragged] = copy.splice(fromIdx, 1);
            if (dragged.group !== copy[toIdx]?.group && copy[toIdx]?.group) {
                dragged.group = copy[toIdx].group;
            }
            copy.splice(toIdx, 0, dragged);
            commit(copy);
            onReorder?.(copy);
        },
        [commit, currentItems, disabled, onReorder, reorderable],
    );

    const toggleSubtask = useCallback(
        (taskId: string, subtaskId: string) => {
            if (disabled) return;
            let toggledState = false;
            commit(
                currentItems.map((task) => {
                    if (task.id !== taskId || task.locked) return task;
                    return {
                        ...task,
                        subtasks: (task.subtasks ?? []).map((sub) => {
                            if (sub.id !== subtaskId) return sub;
                            toggledState = !sub.completed;
                            return { ...sub, completed: toggledState };
                        }),
                    };
                }),
            );
            onSubtaskToggle?.(taskId, subtaskId, toggledState);
        },
        [commit, currentItems, disabled, onSubtaskToggle],
    );

    const addSubtask = useCallback(
        (taskId: string, title: string) => {
            const trimmed = title.trim();
            if (!trimmed || disabled) return;
            const newSub: TodoSubtaskItem = {
                id: `sub-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
                title: trimmed,
                completed: false,
            };
            commit(
                currentItems.map((task) => {
                    if (task.id !== taskId || task.locked) return task;
                    return { ...task, subtasks: [...(task.subtasks ?? []), newSub] };
                }),
            );
            onSubtaskAdd?.(taskId, trimmed);
        },
        [commit, currentItems, disabled, onSubtaskAdd],
    );

    const filteredItems = useMemo(() => {
        const q = searchQuery.trim().toLowerCase();
        if (!q) return currentItems;
        return currentItems.filter(
            (t) =>
                t.title.toLowerCase().includes(q) ||
                (t.description && t.description.toLowerCase().includes(q)) ||
                (t.group && t.group.toLowerCase().includes(q)),
        );
    }, [currentItems, searchQuery]);

    const resolvedGroups = useMemo(() => {
        if (groupsProp && groupsProp.length > 0) return groupsProp;
        const seen = new Set<string>();
        currentItems.forEach((t) => seen.add(t.group || 'General'));
        return seen.size > 0 ? Array.from(seen) : ['General'];
    }, [currentItems, groupsProp]);

    const ctxValue = useMemo<TodoContextValue>(
        () => ({
            items: currentItems,
            filteredItems,
            groups: resolvedGroups,
            groupColors,
            layout,
            searchQuery,
            setSearchQuery,
            disabled,
            reorderable,
            allowSubtasks,
            allowInlineEdit,
            allowLock,
            navButtons,
            quickAdd,
            showProgress,
            columnLimits,
            draggedId,
            setDraggedId,
            addTask,
            toggleTask,
            deleteTask,
            editTask,
            toggleLock,
            moveTask,
            moveTaskToGroup,
            reorderTaskTo,
            toggleSubtask,
            addSubtask,
        }),
        [
            addSubtask,
            addTask,
            allowInlineEdit,
            allowLock,
            allowSubtasks,
            columnLimits,
            currentItems,
            deleteTask,
            disabled,
            draggedId,
            editTask,
            filteredItems,
            groupColors,
            layout,
            moveTask,
            moveTaskToGroup,
            navButtons,
            quickAdd,
            reorderTaskTo,
            reorderable,
            resolvedGroups,
            searchQuery,
            showProgress,
            toggleLock,
            toggleSubtask,
            toggleTask,
        ],
    );

    const handleRootKeyDown = (e: React.KeyboardEvent<HTMLDivElement>) => {
        onKeyDown?.(e);
        if (e.defaultPrevented || !keyboardNavigation) return;
        if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
        const target = e.target as HTMLElement;
        if (target.tagName === 'TEXTAREA' || (target.tagName === 'INPUT' && (target as HTMLInputElement).type === 'text')) {
            return;
        }
        const checkBoxes = Array.from(
            e.currentTarget.querySelectorAll<HTMLInputElement>('.vibe-todo-item input[type="checkbox"]:not(:disabled)'),
        );
        const currentIdx = checkBoxes.indexOf(target as HTMLInputElement);
        if (currentIdx === -1) return;
        const nextIdx = e.key === 'ArrowDown' ? currentIdx + 1 : currentIdx - 1;
        if (nextIdx >= 0 && nextIdx < checkBoxes.length) {
            e.preventDefault();
            checkBoxes[nextIdx].focus();
        }
    };

    return (
        <TodoContext.Provider value={ctxValue}>
            <div onKeyDown={handleRootKeyDown} className={cn('vibe-todo space-y-3', VARIANT_CLASSES[variant], className)} {...props}>
                {children ? (
                    children
                ) : (
                    <>
                        {(searchable || showCounts) && (
                            <TodoHeader
                                searchable={searchable}
                                searchPlaceholder={searchPlaceholder}
                            />
                        )}
                        <TodoInput placeholder={placeholder} />
                        {filteredItems.length === 0 && layout === 'list' ? (
                            <TodoEmpty />
                        ) : layout === 'board' ? (
                            <TodoContent>
                                {resolvedGroups.map((group) => {
                                    const groupTasks = filteredItems.filter(
                                        (t) => (t.group || 'General') === group,
                                    );
                                    return (
                                        <TodoGroup
                                            key={group}
                                            name={group}
                                            collapsible={collapsibleGroups}
                                        >
                                            {groupTasks.length === 0 ? (
                                                <TodoEmpty className="py-4">No tasks in {group}</TodoEmpty>
                                            ) : (
                                                groupTasks.map((task, idx) => (
                                                    <TodoItem
                                                        key={task.id}
                                                        task={task}
                                                        index={idx}
                                                        total={groupTasks.length}
                                                    />
                                                ))
                                            )}
                                        </TodoGroup>
                                    );
                                })}
                            </TodoContent>
                        ) : (
                            <TodoContent>
                                {filteredItems.map((task, idx) => (
                                    <TodoItem
                                        key={task.id}
                                        task={task}
                                        index={idx}
                                        total={filteredItems.length}
                                    />
                                ))}
                            </TodoContent>
                        )}
                        {showCounts && currentItems.length > 0 && <TodoFooter />}
                    </>
                )}
            </div>
        </TodoContext.Provider>
    );
}
