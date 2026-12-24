<?php

namespace App\Support\ReactDocs;

final class TodoComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.todo.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<Todo>',
            'installSlug' => 'todo',
            'heroPreview' => [
                'center' => false,
                'demo' => 'todo-overview',
                'code' => <<<'TSX'
import { Todo } from '@teknovate/vibeui';

export function TodoOverview() {
  return <Todo layout="list" reorderable />;
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.todo.usage.desc',
                'code' => <<<'TSX'
import { Todo } from '@teknovate/vibeui';

export function Example() {
  return (
    <Todo
      defaultItems={[
        { id: '1', title: 'Ship v2.0', completed: false, priority: 'high' },
      ]}
    />
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'variants',
                    'titleKey' => 'components.todo.sections.variants.title',
                    'descKey' => 'components.todo.sections.variants.desc',
                    'center' => false,
                    'previews' => [
                        ['title' => 'layout="list"', 'center' => false, 'demo' => 'todo-variant-list', 'code' => '<Todo layout="list" defaultItems={[{ id: \'1\', title: \'Draft spec\', completed: false }]} />'],
                        ['title' => 'layout="board"', 'center' => false, 'demo' => 'todo-variant-board', 'code' => '<Todo layout="board" defaultItems={[{ id: \'1\', title: \'Draft spec\', completed: false, group: \'Backlog\' }]} />'],
                    ],
                ],
                [
                    'id' => 'kanban-columns',
                    'titleKey' => 'components.todo.sections.kanban_columns.title',
                    'descKey' => 'components.todo.sections.kanban_columns.desc',
                    'center' => false,
                    'demo' => 'todo-kanban-columns',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Todo, type TodoTask } from '@teknovate/vibeui';

export function ReleaseBoard({ initial }: { initial: TodoTask[] }) {
  const [tasks, setTasks] = useState(initial);

  return (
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
  );
}
TSX,
                ],
                [
                    'id' => 'rich-cards',
                    'titleKey' => 'components.todo.sections.rich_cards.title',
                    'descKey' => 'components.todo.sections.rich_cards.desc',
                    'center' => false,
                    'demo' => 'todo-rich-cards',
                    'code' => <<<'TSX'
import { Todo } from '@teknovate/vibeui';

export function RichSprintTodo() {
  return (
    <Todo
      allowSubtasks
      allowInlineEdit
      searchable
      defaultItems={[
        {
          id: 'r-1',
          title: 'Ship Vibe UI React v2 Docs',
          description: 'Double-click any title to edit inline.',
          completed: false,
          badge: 'Milestone',
          badgeVariant: 'primary',
          priority: 'high',
          assignee: 'AR',
          dueDate: 'Today',
          tags: ['React 19', 'A11y'],
          subtasks: [{ id: 's-1', title: 'Audit EN/ID keys', completed: true }],
        },
      ]}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'persistence',
                    'titleKey' => 'components.todo.sections.persistence.title',
                    'descKey' => 'components.todo.sections.persistence.desc',
                    'center' => false,
                    'demo' => 'todo-persist',
                    'code' => <<<'TSX'
import { Todo } from '@teknovate/vibeui';

export function PersistentChecklist({ starter }) {
  return <Todo persistKey="sprint-checklist" defaultItems={starter} />;
}
TSX,
                ],
                [
                    'id' => 'locking',
                    'titleKey' => 'components.todo.sections.locking.title',
                    'descKey' => 'components.todo.sections.locking.desc',
                    'center' => false,
                    'demo' => 'todo-locking',
                    'code' => <<<'TSX'
import { Todo } from '@teknovate/vibeui';

export function LockableBoard({ frozen }: { frozen: boolean }) {
  return (
    <Todo
      lock={frozen}
      allowLock
      defaultItems={[
        { id: '1', title: 'Editable Task', completed: false },
        { id: '2', title: 'Pinned Audit Item', completed: false, locked: true },
      ]}
    />
  );
}
TSX,
                ],
                [
                    'id' => 'composition',
                    'titleKey' => 'components.todo.sections.composition.title',
                    'descKey' => 'components.todo.sections.composition.desc',
                    'center' => false,
                    'demo' => 'todo-composition',
                    'code' => <<<'TSX'
import {
  Todo,
  TodoContent,
  TodoDescription,
  TodoEmpty,
  TodoFooter,
  TodoGroup,
  TodoHeader,
  TodoInput,
  TodoItem,
  TodoTitle,
} from '@teknovate/vibeui';

export function ComposedTodo({ tasks, setTasks }) {
  return (
    <Todo items={tasks} onItemsChange={setTasks} groups={['Release']} variant="bordered">
      <TodoHeader title="Modular Composed Todo" searchable />
      <TodoInput group="Release" placeholder="Add subtask-ready item..." />
      <TodoContent>
        {tasks.length === 0 ? (
          <TodoEmpty>No items yet.</TodoEmpty>
        ) : (
          <TodoGroup name="Release" title="Release Checklist" color="primary" quickAdd>
            {tasks.map((task, idx) => (
              <TodoItem key={task.id} task={task} index={idx} total={tasks.length}>
                <TodoTitle>{task.title}</TodoTitle>
                {task.description && <TodoDescription>{task.description}</TodoDescription>}
              </TodoItem>
            ))}
          </TodoGroup>
        )}
      </TodoContent>
      <TodoFooter />
    </Todo>
  );
}
TSX,
                ],
                [
                    'id' => 'callbacks',
                    'titleKey' => 'components.todo.sections.callbacks.title',
                    'descKey' => 'components.todo.sections.callbacks.desc',
                    'center' => false,
                    'demo' => 'todo-callbacks',
                    'code' => <<<'TSX'
import { Todo, type TodoTask } from '@teknovate/vibeui';

export function BackendSyncedTodo({ starterTasks }: { starterTasks: TodoTask[] }) {
  return (
    <Todo
      reorderable={false}
      defaultItems={starterTasks}
      onAdd={async (title, group) => await api.post('/api/todos', { title, group })}
      onToggle={async (id, completed) => await api.patch(`/api/todos/${id}`, { completed })}
      onMoveGroup={async (id, group) => await api.patch(`/api/todos/${id}`, { group })}
      onReorder={async (ordered) => await api.post('/api/todos/reorder', { ids: ordered.map((t) => t.id) })}
      onDelete={async (id) => await api.delete(`/api/todos/${id}`)}
    />
  );
}
TSX,
                ],
            ],
            'props' => [
                ['items', 'TodoTask[]', '—', 'components.todo.props.items'],
                ['defaultItems', 'TodoTask[]', '[]', 'components.todo.props.defaultItems'],
                ['onItemsChange', '(items: TodoTask[]) => void', '—', 'components.todo.props.onItemsChange'],
                ['layout', "'list' | 'board'", "'list'", 'components.todo.props.layout'],
                ['variant', "'default' | 'bordered' | 'minimal'", "'default'", 'components.todo.props.variant'],
                ['groups', 'string[]', '—', 'components.todo.props.groups'],
                ['groupColors', 'Record<string, string>', '{}', 'components.todo.props.groupColors'],
                ['columnLimits', 'Record<string, number>', '{}', 'components.todo.props.columnLimits'],
                ['collapsibleGroups', 'boolean', 'false', 'components.todo.props.collapsibleGroups'],
                ['showCounts', 'boolean', 'true', 'components.todo.props.showCounts'],
                ['showProgress', 'boolean', 'true', 'components.todo.props.showProgress'],
                ['reorderable', 'boolean', 'true', 'components.todo.props.reorderable'],
                ['searchable', 'boolean', 'false', 'components.todo.props.searchable'],
                ['searchPlaceholder', 'string', "'Search tasks...'", 'components.todo.props.searchPlaceholder'],
                ['allowSubtasks', 'boolean', 'false', 'components.todo.props.allowSubtasks'],
                ['allowInlineEdit', 'boolean', 'true', 'components.todo.props.allowInlineEdit'],
                ['allowLock', 'boolean', 'true', 'components.todo.props.allowLock'],
                ['lock', 'boolean', 'false', 'components.todo.props.lock'],
                ['navButtons', 'boolean', 'false', 'components.todo.props.navButtons'],
                ['quickAdd', 'boolean', 'false', 'components.todo.props.quickAdd'],
                ['keyboardNavigation', 'boolean', 'true', 'components.todo.props.keyboardNavigation'],
                ['persistKey', 'string', '—', 'components.todo.props.persistKey'],
                ['placeholder', 'string', "'Add a task...'", 'components.todo.props.placeholder'],
                ['disabled', 'boolean', 'false', 'components.todo.props.disabled'],
                ['onAdd', '(title: string, group?: string) => void', '—', 'components.todo.props.onAdd'],
                ['onToggle', '(id: string, completed: boolean) => void', '—', 'components.todo.props.onToggle'],
                ['onEdit', '(id: string, updates: Partial<TodoTask>) => void', '—', 'components.todo.props.onEdit'],
                ['onReorder', '(items: TodoTask[]) => void', '—', 'components.todo.props.onReorder'],
                ['onMoveGroup', '(id: string, group: string, items: TodoTask[]) => void', '—', 'components.todo.props.onMoveGroup'],
                ['onLockToggle', '(id: string, locked: boolean) => void', '—', 'components.todo.props.onLockToggle'],
                ['onSubtaskToggle', '(taskId: string, subtaskId: string, completed: boolean) => void', '—', 'components.todo.props.onSubtaskToggle'],
                ['onSubtaskAdd', '(taskId: string, title: string) => void', '—', 'components.todo.props.onSubtaskAdd'],
                ['onDelete', '(id: string) => void', '—', 'components.todo.props.onDelete'],
                ['children', 'ReactNode', '—', 'components.todo.props.children'],
                ['className', 'string', '—', 'components.todo.props.className'],
            ],
            'propGroups' => [
                [
                    'id' => 'todo-task-shape',
                    'titleKey' => 'components.todo.propGroups.task.title',
                    'descKey' => 'components.todo.propGroups.task.desc',
                    'headersKey' => 'components.todo.propGroups.task.headers',
                    'items' => [
                        ['id', 'string', 'components.todo.propGroups.task.items.id'],
                        ['title', 'string', 'components.todo.propGroups.task.items.title'],
                        ['description', 'string?', 'components.todo.propGroups.task.items.description'],
                        ['completed', 'boolean', 'components.todo.propGroups.task.items.completed'],
                        ['group', 'string?', 'components.todo.propGroups.task.items.group'],
                        ['priority', "'low' | 'medium' | 'high'", 'components.todo.propGroups.task.items.priority'],
                        ['badge', 'string?', 'components.todo.propGroups.task.items.badge'],
                        ['badgeVariant', "'primary' | 'secondary' | 'success' | 'warning' | 'destructive'", 'components.todo.propGroups.task.items.badgeVariant'],
                        ['assignee', 'string?', 'components.todo.propGroups.task.items.assignee'],
                        ['dueDate', 'string?', 'components.todo.propGroups.task.items.dueDate'],
                        ['tags', 'string[]?', 'components.todo.propGroups.task.items.tags'],
                        ['locked', 'boolean?', 'components.todo.propGroups.task.items.locked'],
                        ['subtasks', 'TodoSubtaskItem[]?', 'components.todo.propGroups.task.items.subtasks'],
                    ],
                ],
                [
                    'id' => 'todo-subcomponents',
                    'titleKey' => 'components.todo.propGroups.subcomponents.title',
                    'descKey' => 'components.todo.propGroups.subcomponents.desc',
                    'headersKey' => 'components.todo.propGroups.subcomponents.headers',
                    'items' => [
                        ['TodoHeader', 'title, searchable, searchPlaceholder, children', 'components.todo.propGroups.subcomponents.items.TodoHeader'],
                        ['TodoInput', 'group, placeholder, buttonLabel', 'components.todo.propGroups.subcomponents.items.TodoInput'],
                        ['TodoContent', 'children, className', 'components.todo.propGroups.subcomponents.items.TodoContent'],
                        ['TodoGroup', 'name, title, color, limit, collapsible, quickAdd', 'components.todo.propGroups.subcomponents.items.TodoGroup'],
                        ['TodoItem', 'task, index, total, children', 'components.todo.propGroups.subcomponents.items.TodoItem'],
                        ['TodoTitle', 'children, className', 'components.todo.propGroups.subcomponents.items.TodoTitle'],
                        ['TodoDescription', 'children, className', 'components.todo.propGroups.subcomponents.items.TodoDescription'],
                        ['TodoSubitem', 'id, title, completed, onToggle, disabled', 'components.todo.propGroups.subcomponents.items.TodoSubitem'],
                        ['TodoSubtask', 'Alias for TodoSubitem', 'components.todo.propGroups.subcomponents.items.TodoSubtask'],
                        ['TodoFooter', 'children, className', 'components.todo.propGroups.subcomponents.items.TodoFooter'],
                        ['TodoEmpty', 'children, className', 'components.todo.propGroups.subcomponents.items.TodoEmpty'],
                        ['useTodo', '() => TodoContextValue', 'components.todo.propGroups.subcomponents.items.useTodo'],
                    ],
                ],
            ],
        ];
    }
}
