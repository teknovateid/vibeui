import * as React from 'react';
import {
    Badge,
    Button,
    Todo,
    TodoContent,
    TodoDescription,
    TodoEmpty,
    TodoFooter,
    TodoGroup,
    TodoHeader,
    TodoInput,
    TodoItem,
    TodoSubitem,
    TodoTitle,
    type TodoTask,
} from '../index';

const DEMO_TODO_TASKS: TodoTask[] = [
    { id: '1', title: 'Wire Inertia useForm errors', completed: true, group: 'Frontend', priority: 'high' },
    { id: '2', title: 'Verify Top-Layer modals & sheets', completed: false, group: 'Frontend', priority: 'medium' },
    { id: '3', title: 'Review DataTable bulk selection UX', completed: false, group: 'Release', priority: 'low' },
];

const KANBAN_INITIAL: TodoTask[] = [
    {
        id: 'k-1',
        title: 'Audit SQL N+1 Queries',
        group: 'Backlog',
        completed: false,
        badge: 'Perf',
        badgeVariant: 'warning',
        priority: 'high',
    },
    {
        id: 'k-2',
        title: 'Dark Mode Contrast Check',
        group: 'In Progress',
        completed: false,
        badge: 'UI',
        badgeVariant: 'primary',
        priority: 'medium',
    },
    {
        id: 'k-3',
        title: 'JWT Rotation Tests',
        group: 'Review',
        completed: false,
        badge: 'Security',
        badgeVariant: 'destructive',
        priority: 'high',
    },
    {
        id: 'k-4',
        title: 'Deploy Vite Release Artifact',
        group: 'Done',
        completed: true,
        badge: 'Release',
        badgeVariant: 'success',
        priority: 'low',
    },
];

const RICH_TASKS: TodoTask[] = [
    {
        id: 'r-1',
        title: 'Ship Vibe UI React v2 Docs (Double-click to edit title)',
        description: 'Finalize API reference tables across charts, sliders, forms, and Kanban components.',
        completed: false,
        group: 'Sprint 14',
        priority: 'high',
        badge: 'Milestone',
        badgeVariant: 'primary',
        assignee: 'AR',
        dueDate: 'Today',
        tags: ['React 19', 'A11y', 'Docs'],
        subtasks: [
            { id: 'r-1a', title: 'Verify Chart zoom/pan handle docs', completed: true },
            { id: 'r-1b', title: 'Audit EN/ID dictionary parity', completed: true },
            { id: 'r-1c', title: 'Run Vitest + Pest full suite', completed: false },
        ],
    },
    {
        id: 'r-2',
        title: 'Automate Lightbox Keyboard Shortcuts',
        description: 'Support ArrowLeft/Right, +, -, 0 reset, and Escape inside native dialogs.',
        completed: false,
        group: 'Sprint 14',
        priority: 'medium',
        badge: 'Feature',
        badgeVariant: 'secondary',
        assignee: 'FD',
        dueDate: 'Fri',
        tags: ['Keyboard', 'Dialog'],
        subtasks: [
            { id: 'r-2a', title: 'Bind zoom reset shortcut (0)', completed: true },
            { id: 'r-2b', title: 'Add ARIA labels on pan controls', completed: false },
        ],
    },
];

export function TodoOverviewDemo() {
    return (
        <div className="w-full">
            <Todo layout="list" reorderable defaultItems={DEMO_TODO_TASKS} />
        </div>
    );
}

export function TodoVariantDemo({ layout }: { layout: 'list' | 'board' }) {
    return (
        <div className="w-full">
            <Todo layout={layout} reorderable={layout === 'list'} defaultItems={DEMO_TODO_TASKS} />
        </div>
    );
}

export function TodoKanbanColumnsDemo() {
    const [tasks, setTasks] = React.useState<TodoTask[]>(KANBAN_INITIAL);

    return (
        <div className="w-full space-y-3">
            <div className="flex items-center justify-between gap-2">
                <span className="text-xs text-muted-foreground">
                    Drag cards or click ← / → arrows to move across columns with WIP limits.
                </span>
                <Button size="xs" variant="secondary" onClick={() => setTasks(KANBAN_INITIAL)}>
                    Reset Board
                </Button>
            </div>
            <Todo
                layout="board"
                items={tasks}
                onItemsChange={setTasks}
                groups={['Backlog', 'In Progress', 'Review', 'Done']}
                groupColors={{ Backlog: 'muted', 'In Progress': 'warning', Review: 'info', Done: 'success' }}
                columnLimits={{ 'In Progress': 2, Review: 3 }}
                navButtons
                quickAdd
                collapsibleGroups
            />
        </div>
    );
}

export function TodoRichCardsDemo() {
    return (
        <div className="w-full">
            <Todo
                defaultItems={RICH_TASKS}
                allowSubtasks
                allowInlineEdit
                searchable
                placeholder="Add milestone task..."
            />
        </div>
    );
}

export function TodoPersistDemo() {
    const [resetSeq, setResetSeq] = React.useState(0);

    const handleReset = () => {
        if (typeof window !== 'undefined') {
            window.localStorage.removeItem('vibe-todo:docs-todo-persist-demo');
        }
        setResetSeq((s) => s + 1);
    };

    return (
        <div className="w-full space-y-3">
            <div className="flex items-center justify-between gap-2">
                <span className="text-xs text-muted-foreground">
                    Saved automatically under <code className="font-mono">localStorage[&quot;vibe-todo:docs-todo-persist-demo&quot;]</code>.
                </span>
                <Button size="xs" variant="secondary" onClick={handleReset}>
                    Clear Storage
                </Button>
            </div>
            <Todo key={resetSeq} persistKey="docs-todo-persist-demo" defaultItems={DEMO_TODO_TASKS} />
        </div>
    );
}

export function TodoLockingDemo() {
    const [boardLocked, setBoardLocked] = React.useState(false);

    const lockStarter: TodoTask[] = [
        { id: 'lk-1', title: 'Editable Release Task (Toggle padlock icon)', completed: false, group: 'Release', priority: 'medium' },
        { id: 'lk-2', title: 'Frozen Security Audit Task (locked: true)', completed: false, group: 'Release', priority: 'high', locked: true },
    ];

    return (
        <div className="w-full space-y-3">
            <div className="flex items-center justify-between gap-2">
                <Badge variant={boardLocked ? 'warning' : 'secondary'} size="xs">
                    Board Status: {boardLocked ? 'Global Read-Only Lock' : 'Interactive'}
                </Badge>
                <Button size="xs" variant="secondary" onClick={() => setBoardLocked((v) => !v)}>
                    {boardLocked ? 'Unlock Board' : 'Lock Entire Board'}
                </Button>
            </div>
            <Todo lock={boardLocked} allowLock defaultItems={lockStarter} />
        </div>
    );
}

export function TodoCompositionDemo() {
    const [tasks, setTasks] = React.useState<TodoTask[]>([
        {
            id: 'c-1',
            title: 'Verify TypeScript exports',
            description: 'Ensure all props and context hooks export cleanly from vibeui.',
            completed: true,
            group: 'Release',
            subtasks: [{ id: 'c-1a', title: 'Run tsc --noEmit', completed: true }],
        },
        {
            id: 'c-2',
            title: 'Check Vitest smoke specs',
            description: 'Confirm accessible dialogs and keyboard arrow shortcuts.',
            completed: false,
            group: 'Release',
        },
    ]);

    return (
        <div className="w-full">
            <Todo items={tasks} onItemsChange={setTasks} allowSubtasks groups={['Release']} variant="bordered">
                <TodoHeader title="Modular Composed Todo" searchable />
                <TodoInput group="Release" placeholder="Add subtask-ready checklist item..." />
                <TodoContent>
                    {tasks.length === 0 ? (
                        <TodoEmpty>No items in Release group. Add one above.</TodoEmpty>
                    ) : (
                        <TodoGroup name="Release" title="Release Checklist" color="primary" quickAdd>
                            {tasks.map((task, idx) => (
                                <TodoItem key={task.id} task={task} index={idx} total={tasks.length}>
                                    <TodoTitle>{task.title}</TodoTitle>
                                    {task.description ? <TodoDescription>{task.description}</TodoDescription> : null}
                                    {task.subtasks?.length ? (
                                        <ul className="mt-1 space-y-0.5 pl-1">
                                            {task.subtasks.map((sub) => (
                                                <TodoSubitem
                                                    key={sub.id}
                                                    id={sub.id}
                                                    title={sub.title}
                                                    completed={sub.completed}
                                                    onToggle={() =>
                                                        setTasks((prev) =>
                                                            prev.map((item) =>
                                                                item.id === task.id
                                                                    ? {
                                                                          ...item,
                                                                          subtasks: item.subtasks?.map((s) =>
                                                                              s.id === sub.id ? { ...s, completed: !s.completed } : s,
                                                                          ),
                                                                      }
                                                                    : item,
                                                            ),
                                                        )
                                                    }
                                                />
                                            ))}
                                        </ul>
                                    ) : null}
                                </TodoItem>
                            ))}
                        </TodoGroup>
                    )}
                </TodoContent>
                <TodoFooter />
            </Todo>
        </div>
    );
}

export function TodoCallbacksDemo() {
    const [lastEvent, setLastEvent] = React.useState('Interact with tasks to log callbacks');

    return (
        <div className="space-y-3 w-full">
            <Todo
                reorderable={false}
                defaultItems={DEMO_TODO_TASKS}
                placeholder="Type task and press Enter..."
                onAdd={(title, group) => setLastEvent(`onAdd("${title}", "${group ?? 'General'}")`)}
                onToggle={(id, completed) => setLastEvent(`onToggle(${id}, ${String(completed)})`)}
                onDelete={(id) => setLastEvent(`onDelete(${id})`)}
                onReorder={(ordered) => setLastEvent(`onReorder(${ordered.length} items)`)}
                onMoveGroup={(id, group) => setLastEvent(`onMoveGroup(${id}, "${group}")`)}
            />
            <p className="text-xs font-mono text-muted-foreground">Callback: {lastEvent}</p>
        </div>
    );
}
