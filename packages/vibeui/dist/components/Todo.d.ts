import React from 'react';
import { type EmptyIconPreset, type EmptySize, type EmptyVariant } from './Empty';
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
    editable?: boolean;
    allowInlineEdit?: boolean;
    lockable?: boolean;
    allowLock?: boolean;
    locked?: boolean;
    lock?: boolean;
    checkbox?: boolean;
    navButtons?: boolean;
    quickAdd?: boolean;
    keyboardNavigation?: boolean;
    showProgress?: boolean;
    placeholder?: string;
    disabled?: boolean;
    variant?: 'default' | 'bordered' | 'minimal';
    showCounts?: boolean;
    storageKey?: string;
    persistKey?: string;
    children?: React.ReactNode;
}
interface PendingTodoFocus {
    id: string;
    control: 'movePrev' | 'moveNext' | 'card';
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
    checkbox: boolean;
    keyboardNavigation: boolean;
    allowSubtasks: boolean;
    allowInlineEdit: boolean;
    allowLock: boolean;
    navButtons: boolean;
    quickAdd: boolean;
    showProgress: boolean;
    columnLimits: Record<string, number>;
    draggedId: string | null;
    setDraggedId: (id: string | null) => void;
    pendingFocus: PendingTodoFocus | null;
    setPendingFocus: (focus: PendingTodoFocus | null) => void;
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
export declare function useTodo(): TodoContextValue;
export interface TodoHeaderProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    searchable?: boolean;
    searchPlaceholder?: string;
    children?: React.ReactNode;
}
export declare const TodoHeader: React.ForwardRefExoticComponent<TodoHeaderProps & React.RefAttributes<HTMLDivElement>>;
export interface TodoInputProps extends React.FormHTMLAttributes<HTMLFormElement> {
    group?: string;
    placeholder?: string;
    buttonLabel?: string;
    buttonText?: string;
}
export declare const TodoInput: React.ForwardRefExoticComponent<TodoInputProps & React.RefAttributes<HTMLFormElement>>;
export declare const TodoContent: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export interface TodoGroupProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    name: string;
    title?: React.ReactNode;
    color?: string;
    limit?: number;
    max?: number;
    wipLimit?: number;
    collapsible?: boolean;
    defaultCollapsed?: boolean;
    quickAdd?: boolean;
    quickAddPlaceholder?: string;
    children?: React.ReactNode;
}
export declare const TodoGroup: React.ForwardRefExoticComponent<TodoGroupProps & React.RefAttributes<HTMLDivElement>>;
export declare const TodoTitle: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLSpanElement> & {
    completed?: boolean;
} & React.RefAttributes<HTMLSpanElement>>;
export declare const TodoDescription: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLParagraphElement> & React.RefAttributes<HTMLParagraphElement>>;
export interface TodoSubitemProps extends React.HTMLAttributes<HTMLLIElement> {
    id: string;
    title: string;
    completed?: boolean;
    onToggle?: () => void;
    disabled?: boolean;
}
export declare const TodoSubitem: React.ForwardRefExoticComponent<TodoSubitemProps & React.RefAttributes<HTMLLIElement>>;
export declare const TodoSubtask: React.ForwardRefExoticComponent<TodoSubitemProps & React.RefAttributes<HTMLLIElement>>;
export interface TodoItemProps extends React.HTMLAttributes<HTMLDivElement> {
    task: TodoTask;
    index?: number;
    total?: number;
}
export declare const TodoItem: React.ForwardRefExoticComponent<TodoItemProps & React.RefAttributes<HTMLDivElement>>;
export declare const TodoFooter: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export interface TodoEmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: EmptyIconPreset | React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
    actions?: React.ReactNode;
}
export declare const TodoEmpty: React.ForwardRefExoticComponent<TodoEmptyProps & React.RefAttributes<HTMLDivElement>>;
export declare const Todo: React.ForwardRefExoticComponent<TodoProps & React.RefAttributes<HTMLDivElement>>;
export {};
