import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';

export interface TodoTask {
    id: string;
    title: string;
    completed?: boolean;
    group?: string;
    priority?: 'low' | 'medium' | 'high';
}

export interface TodoProps {
    items?: TodoTask[];
    defaultItems?: TodoTask[];
    onItemsChange?: (items: TodoTask[]) => void;
    onAdd?: (title: string, group?: string) => void | Promise<void>;
    onToggle?: (id: string, completed: boolean) => void | Promise<void>;
    onReorder?: (items: TodoTask[]) => void | Promise<void>;
    onDelete?: (id: string) => void | Promise<void>;
    layout?: 'list' | 'board';
    reorderable?: boolean;
    placeholder?: string;
    className?: string;
}

const PRIORITY_BADGE: Record<NonNullable<TodoTask['priority']>, string> = {
    low: 'bg-muted text-muted-foreground',
    medium: 'bg-warning/15 text-warning',
    high: 'bg-destructive/15 text-destructive',
};

export function Todo({
    items,
    defaultItems = [
        { id: '1', title: 'Wire Inertia useForm errors', completed: true, group: 'Frontend', priority: 'high' },
        { id: '2', title: 'Verify Top-Layer modals & sheets', completed: false, group: 'Frontend', priority: 'medium' },
        { id: '3', title: 'Run vp check before production build', completed: false, group: 'Release', priority: 'low' },
    ],
    onItemsChange,
    onAdd,
    onToggle,
    onReorder,
    onDelete,
    layout = 'list',
    reorderable = true,
    placeholder = 'Add a new task...',
    className,
}: TodoProps) {
    const reactId = React.useId();
    const seqRef = React.useRef(10);
    const [uncontrolled, setUncontrolled] = React.useState<TodoTask[]>(defaultItems);
    const [draft, setDraft] = React.useState('');
    const current = items !== undefined ? items : uncontrolled;

    const commit = (next: TodoTask[]) => {
        if (items === undefined) setUncontrolled(next);
        onItemsChange?.(next);
    };

    const handleAdd = async (e: React.FormEvent) => {
        e.preventDefault();
        const title = draft.trim();
        if (!title) return;
        const fresh: TodoTask = {
            id: `${reactId}-${seqRef.current++}`,
            title,
            completed: false,
            group: 'General',
            priority: 'medium',
        };
        commit([fresh, ...current]);
        setDraft('');
        await onAdd?.(title, fresh.group);
    };

    const handleToggle = async (id: string) => {
        const target = current.find((t) => t.id === id);
        if (!target) return;
        const nextCompleted = !target.completed;
        commit(current.map((t) => (t.id === id ? { ...t, completed: nextCompleted } : t)));
        await onToggle?.(id, nextCompleted);
    };

    const handleMove = async (index: number, delta: -1 | 1) => {
        const targetIdx = index + delta;
        if (targetIdx < 0 || targetIdx >= current.length) return;
        const copy = current.slice();
        const [moved] = copy.splice(index, 1);
        copy.splice(targetIdx, 0, moved);
        commit(copy);
        await onReorder?.(copy);
    };

    const handleDelete = async (id: string) => {
        commit(current.filter((t) => t.id !== id));
        await onDelete?.(id);
    };

    const completedCount = current.filter((t) => t.completed).length;

    const renderTask = (task: TodoTask, idx: number) => (
        <div
            key={task.id}
            className={cn(
                'vibe-todo-item flex items-center justify-between gap-2.5 border border-border bg-card px-3.5 py-2.5 shadow-2xs transition-colors',
                task.completed && 'opacity-70 bg-muted/30',
            )}
        >
            <label className="flex flex-1 items-center gap-2.5 min-w-0 cursor-pointer">
                <input
                    type="checkbox"
                    checked={Boolean(task.completed)}
                    onChange={() => void handleToggle(task.id)}
                    className="vibe-todo-checkbox-box size-4 rounded accent-primary cursor-pointer shrink-0"
                />
                <span className={cn('text-sm truncate', task.completed ? 'line-through text-muted-foreground' : 'text-foreground font-medium')}>
                    {task.title}
                </span>
            </label>

            <div className="flex items-center gap-1 shrink-0">
                {task.priority ? (
                    <span className={cn('rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase', PRIORITY_BADGE[task.priority])}>
                        {task.priority}
                    </span>
                ) : null}
                {reorderable && layout === 'list' ? (
                    <>
                        <Button
                            type="button"
                            size="icon-xs"
                            variant="ghost"
                            aria-label={`Move ${task.title} up`}
                            disabled={idx === 0}
                            onClick={() => void handleMove(idx, -1)}
                        >
                            ↑
                        </Button>
                        <Button
                            type="button"
                            size="icon-xs"
                            variant="ghost"
                            aria-label={`Move ${task.title} down`}
                            disabled={idx === current.length - 1}
                            onClick={() => void handleMove(idx, 1)}
                        >
                            ↓
                        </Button>
                    </>
                ) : null}
                <Button
                    type="button"
                    size="icon-xs"
                    variant="ghost"
                    aria-label={`Delete ${task.title}`}
                    onClick={() => void handleDelete(task.id)}
                    className="text-muted-foreground hover:text-destructive"
                >
                    ×
                </Button>
            </div>
        </div>
    );

    return (
        <div className={cn('vibe-todo w-full space-y-3', className)}>
            <form onSubmit={(e) => void handleAdd(e)} className="flex items-center gap-2">
                <input
                    type="text"
                    value={draft}
                    placeholder={placeholder}
                    aria-label="New task title"
                    onChange={(e) => setDraft(e.currentTarget.value)}
                    className="flex-1 h-9 rounded-lg border border-input bg-background px-3 text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                />
                <Button type="submit" size="sm">
                    Add
                </Button>
            </form>

            <div className="flex items-center justify-between text-xs text-muted-foreground">
                <span>
                    {completedCount} of {current.length} completed
                </span>
            </div>

            {current.length === 0 ? (
                <div className="vibe-todo-empty border border-dashed border-border p-6 text-center text-xs text-muted-foreground">
                    All caught up — add a task above.
                </div>
            ) : layout === 'board' ? (
                <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div className="vibe-todo-group border border-border bg-muted/25 p-3 space-y-2">
                        <div className="text-xs font-semibold text-foreground uppercase tracking-wider">Open</div>
                        {current.filter((t) => !t.completed).map((t, i) => renderTask(t, i))}
                    </div>
                    <div className="vibe-todo-group border border-border bg-muted/25 p-3 space-y-2">
                        <div className="text-xs font-semibold text-success uppercase tracking-wider">Done</div>
                        {current.filter((t) => t.completed).map((t, i) => renderTask(t, i))}
                    </div>
                </div>
            ) : (
                <div className="space-y-2">{current.map((t, i) => renderTask(t, i))}</div>
            )}
        </div>
    );
}
