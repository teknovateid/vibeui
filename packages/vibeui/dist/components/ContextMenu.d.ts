import * as React from 'react';
import { type DropdownItemProps } from './Dropdown';
export interface OpenContextMenuDetail<TData = Record<string, unknown>> {
    menu: string;
    x: number;
    y: number;
    data?: TData;
}
export declare function openContextMenu<TData = Record<string, unknown>>(menu: string, x: number, y: number, data?: TData): void;
export declare function closeContextMenu(menu?: string): void;
export declare function bindContextMenu<TData = Record<string, unknown>>(menu: string, data?: TData): (event: React.MouseEvent) => void;
export interface ContextMenuProps {
    id?: string;
    closeOnClick?: boolean;
    animation?: boolean | 'auto';
    children: React.ReactNode;
    className?: string;
}
export declare function useContextMenuData<TData = Record<string, unknown>>(): TData;
export declare const ContextMenu: React.ForwardRefExoticComponent<ContextMenuProps & React.RefAttributes<HTMLDivElement>>;
export interface ContextMenuTriggerProps extends React.HTMLAttributes<HTMLDivElement> {
    menu?: string;
    data?: Record<string, unknown>;
}
export declare const ContextMenuTrigger: React.ForwardRefExoticComponent<ContextMenuTriggerProps & React.RefAttributes<HTMLDivElement>>;
export type ContextMenuWidth = '36' | '40' | '44' | '48' | '52' | '56' | '64' | '72' | '80' | '96' | 'auto' | string;
export interface ContextMenuContentProps extends React.HTMLAttributes<HTMLDivElement> {
    width?: ContextMenuWidth;
}
export declare const ContextMenuContent: React.ForwardRefExoticComponent<ContextMenuContentProps & React.RefAttributes<HTMLDivElement>>;
export interface ContextMenuItemProps extends DropdownItemProps {
    closeOnClick?: boolean;
}
export declare const ContextMenuItem: React.ForwardRefExoticComponent<ContextMenuItemProps & React.RefAttributes<HTMLElement>>;
export interface ContextMenuItemDeleteProps extends ContextMenuItemProps {
    confirm?: boolean;
    confirmTitle?: string;
    confirmMessage?: string;
    confirmText?: string;
    cancelText?: string;
    destructive?: boolean;
    url?: string;
    method?: 'DELETE' | 'POST' | 'PUT' | 'PATCH';
    headers?: HeadersInit;
    onConfirm?: (data: Record<string, unknown>) => void | Promise<void>;
    onSuccess?: (result: unknown, response: Response) => void;
    onError?: (error: unknown) => void;
}
export declare const ContextMenuItemDelete: React.ForwardRefExoticComponent<ContextMenuItemDeleteProps & React.RefAttributes<HTMLElement>>;
export interface ContextMenuSubProps {
    align?: 'left' | 'right';
    width?: ContextMenuWidth;
    className?: string;
    children: React.ReactNode;
}
export declare const ContextMenuSub: React.ForwardRefExoticComponent<ContextMenuSubProps & React.RefAttributes<HTMLDivElement>>;
export declare const ContextMenuSubTrigger: React.ForwardRefExoticComponent<React.ButtonHTMLAttributes<HTMLButtonElement> & React.RefAttributes<HTMLButtonElement>>;
export interface ContextMenuSubItemsProps extends React.HTMLAttributes<HTMLDivElement> {
    width?: ContextMenuWidth;
}
export declare const ContextMenuSubItems: React.ForwardRefExoticComponent<ContextMenuSubItemsProps & React.RefAttributes<HTMLDivElement>>;
export declare const ContextMenuLabel: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export declare const ContextMenuSeparator: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLHRElement> & React.RefAttributes<HTMLHRElement>>;
