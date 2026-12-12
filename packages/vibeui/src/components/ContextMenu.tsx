import * as React from 'react';
import { createPortal } from 'react-dom';
import { useOptionalVibeAlert } from '../lib/alert-context';
import { cn } from '../lib/cn';
import {
    DropdownItem,
    DropdownLabel,
    DropdownSeparator,
    handleMenuKeyDown,
    type DropdownItemProps,
} from './Dropdown';

const OPEN_CONTEXT_EVENT = 'vibe:context:open';
const CLOSE_CONTEXT_EVENT = 'vibe:context:close';

export interface OpenContextMenuDetail<TData = Record<string, unknown>> {
    menu: string;
    x: number;
    y: number;
    data?: TData;
}

export function openContextMenu<TData = Record<string, unknown>>(
    menu: string,
    x: number,
    y: number,
    data?: TData,
): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<OpenContextMenuDetail<TData>>(OPEN_CONTEXT_EVENT, { detail: { menu, x, y, data } }));
}

export function closeContextMenu(menu = '*'): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(CLOSE_CONTEXT_EVENT, { detail: menu }));
}

export function bindContextMenu<TData = Record<string, unknown>>(
    menu: string,
    data?: TData,
): (event: React.MouseEvent) => void {
    return (event: React.MouseEvent) => {
        event.preventDefault();
        openContextMenu(menu, event.clientX, event.clientY, data);
    };
}

export interface ContextMenuProps {
    id?: string;
    closeOnClick?: boolean;
    children: React.ReactNode;
    className?: string;
}

interface ContextMenuState {
    id?: string;
    open: boolean;
    x: number;
    y: number;
    data: Record<string, unknown>;
    closeOnClick: boolean;
    setOpen: (next: boolean) => void;
    openAt: (x: number, y: number, data?: Record<string, unknown>) => void;
    menuRef: React.RefObject<HTMLDivElement | null>;
}

const ContextMenuContext = React.createContext<ContextMenuState | null>(null);

export function useContextMenuData<TData = Record<string, unknown>>(): TData {
    const ctx = React.useContext(ContextMenuContext);
    return (ctx?.data ?? {}) as TData;
}

export function ContextMenu({ id, closeOnClick = true, children, className }: ContextMenuProps) {
    const [open, setOpen] = React.useState(false);
    const [coords, setCoords] = React.useState({ x: 0, y: 0 });
    const [data, setData] = React.useState<Record<string, unknown>>({});
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const menuRef = React.useRef<HTMLDivElement | null>(null);
    const openedAtRef = React.useRef<number>(0);

    const openAt = React.useCallback((clientX: number, clientY: number, payload: Record<string, unknown> = {}) => {
        const vw = typeof window !== 'undefined' ? window.innerWidth : 1024;
        const vh = typeof window !== 'undefined' ? window.innerHeight : 768;
        openedAtRef.current = Date.now();
        setData(payload);
        setCoords({
            x: Math.max(8, Math.min(clientX, vw - 220)),
            y: Math.max(8, Math.min(clientY, vh - 220)),
        });
        setOpen(true);
    }, []);

    React.useEffect(() => {
        if (!id || typeof window === 'undefined') return;
        const handleOpen = (e: Event) => {
            const detail = (e as CustomEvent<OpenContextMenuDetail>).detail;
            if (!detail || detail.menu !== id) return;
            openAt(detail.x ?? 0, detail.y ?? 0, (detail.data as Record<string, unknown>) ?? {});
        };
        const handleClose = (e: Event) => {
            const target = (e as CustomEvent<string>).detail;
            if (!target || target === id || target === '*') {
                setOpen(false);
            }
        };
        window.addEventListener(OPEN_CONTEXT_EVENT, handleOpen);
        window.addEventListener(CLOSE_CONTEXT_EVENT, handleClose);
        return () => {
            window.removeEventListener(OPEN_CONTEXT_EVENT, handleOpen);
            window.removeEventListener(CLOSE_CONTEXT_EVENT, handleClose);
        };
    }, [id, openAt]);

    React.useLayoutEffect(() => {
        if (!open || !menuRef.current || typeof window === 'undefined') return;
        const rect = menuRef.current.getBoundingClientRect();
        const pad = 8;
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        let nextX = coords.x;
        let nextY = coords.y;
        if (nextX + rect.width > vw - pad) nextX = Math.max(pad, coords.x - rect.width);
        if (nextY + rect.height > vh - pad) nextY = Math.max(pad, coords.y - rect.height);
        if (nextX !== coords.x || nextY !== coords.y) {
            setCoords({ x: nextX, y: nextY });
        }
    }, [open, coords.x, coords.y]);

    React.useEffect(() => {
        if (!open) return;
        const closeOnOutside = (e: MouseEvent) => {
            if (Date.now() - openedAtRef.current < 80) return;
            const target = e.target as Node;
            if (menuRef.current?.contains(target)) return;
            if (rootRef.current?.contains(target)) return;
            setOpen(false);
        };
        const closeOnEscape = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setOpen(false);
        };
        const closeOnScrollOrResize = () => {
            if (Date.now() - openedAtRef.current > 60) {
                setOpen(false);
            }
        };

        document.addEventListener('mousedown', closeOnOutside);
        document.addEventListener('keydown', closeOnEscape);
        window.addEventListener('scroll', closeOnScrollOrResize, true);
        window.addEventListener('resize', closeOnScrollOrResize);
        return () => {
            document.removeEventListener('mousedown', closeOnOutside);
            document.removeEventListener('keydown', closeOnEscape);
            window.removeEventListener('scroll', closeOnScrollOrResize, true);
            window.removeEventListener('resize', closeOnScrollOrResize);
        };
    }, [open]);

    return (
        <ContextMenuContext.Provider
            value={{ id, open, x: coords.x, y: coords.y, data, closeOnClick, setOpen, openAt, menuRef }}
        >
            <div ref={rootRef} className={cn('vibe-context relative', className)}>
                {children}
            </div>
        </ContextMenuContext.Provider>
    );
}

export interface ContextMenuTriggerProps extends React.HTMLAttributes<HTMLDivElement> {
    menu?: string;
    data?: Record<string, unknown>;
}

export function ContextMenuTrigger({
    menu,
    data,
    className,
    children,
    onContextMenu,
    ...props
}: ContextMenuTriggerProps) {
    const ctx = React.useContext(ContextMenuContext);

    return (
        <div
            onContextMenu={(e) => {
                onContextMenu?.(e);
                if (e.defaultPrevented) return;
                e.preventDefault();
                if (menu) {
                    openContextMenu(menu, e.clientX, e.clientY, data);
                    return;
                }
                if (!ctx) {
                    throw new Error('ContextMenuTrigger without `menu` prop must be rendered inside <ContextMenu>.');
                }
                ctx.openAt(e.clientX, e.clientY, data ?? {});
            }}
            className={className}
            {...props}
        >
            {children}
        </div>
    );
}

export type ContextMenuWidth = '36' | '40' | '44' | '48' | '52' | '56' | '64' | '72' | '80' | '96' | 'auto' | string;

const WIDTH_CLASSES: Record<string, string> = {
    '36': 'w-36',
    '40': 'w-40',
    '44': 'w-44',
    '48': 'w-48',
    xs: 'w-48',
    '52': 'w-52',
    '56': 'w-56',
    sm: 'w-56',
    '64': 'w-64',
    md: 'w-64',
    '72': 'w-72',
    '80': 'w-80',
    lg: 'w-80',
    '96': 'w-96',
    xl: 'w-96',
    auto: 'w-max min-w-40',
    fit: 'w-max min-w-40',
    max: 'w-max min-w-40',
};

export interface ContextMenuContentProps extends React.HTMLAttributes<HTMLDivElement> {
    width?: ContextMenuWidth;
}

export function ContextMenuContent({
    width,
    className,
    children,
    ...props
}: ContextMenuContentProps) {
    const ctx = React.useContext(ContextMenuContext);
    if (!ctx || !ctx.open) return null;

    const widthCls = width ? (WIDTH_CLASSES[width] ?? (width.startsWith('w-') ? width : `w-${width}`)) : undefined;

    const panel = (
        <div
            ref={ctx.menuRef}
            role="menu"
            aria-orientation="vertical"
            onKeyDown={(e) => handleMenuKeyDown(e, () => ctx.setOpen(false))}
            style={{ left: ctx.x, top: ctx.y }}
            className={cn('fixed z-40 shadow-lg', widthCls ?? 'w-48')}
        >
            <div
                className={cn(
                    'vibe-context-menu w-full flex flex-col gap-0.5 shadow-sm p-1 bg-popover text-popover-foreground border border-border animate-vibe-fade-up',
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </div>
    );

    if (typeof document !== 'undefined') {
        return createPortal(panel, document.body);
    }
    return panel;
}

export interface ContextMenuItemProps extends DropdownItemProps {
    closeOnClick?: boolean;
}

export function ContextMenuItem({ closeOnClick, className, onClick, ...props }: ContextMenuItemProps) {
    const ctx = React.useContext(ContextMenuContext);
    const shouldClose = closeOnClick ?? ctx?.closeOnClick ?? true;

    return (
        <DropdownItem
            className={cn('vibe-context-item', className)}
            onClick={(e) => {
                onClick?.(e);
                if (shouldClose && !e.defaultPrevented) {
                    ctx?.setOpen(false);
                }
            }}
            {...props}
        />
    );
}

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

export function ContextMenuItemDelete({
    confirm = true,
    confirmTitle = 'Delete item?',
    confirmMessage = 'This action cannot be undone.',
    confirmText = 'Delete',
    cancelText = 'Cancel',
    destructive = true,
    url,
    method = 'DELETE',
    headers,
    onConfirm,
    onSuccess,
    onError,
    icon,
    className,
    onClick,
    closeOnClick = true,
    children = 'Delete',
    ...props
}: ContextMenuItemDeleteProps) {
    const ctx = React.useContext(ContextMenuContext);
    const vibeAlert = useOptionalVibeAlert();

    const handleClick = async (e: React.MouseEvent<HTMLButtonElement>) => {
        onClick?.(e);
        if (e.defaultPrevented) return;
        const snapshotData = ctx?.data ?? {};
        if (closeOnClick) {
            ctx?.setOpen(false);
        }

        if (!onConfirm && !url) return;

        if (confirm) {
            let confirmed = true;
            if (vibeAlert) {
                confirmed = await vibeAlert.confirm({
                    title: confirmTitle,
                    message: confirmMessage,
                    confirmText,
                    cancelText,
                    destructive,
                });
            } else if (typeof window !== 'undefined' && typeof window.confirm === 'function') {
                confirmed = window.confirm(`${confirmTitle}\n${confirmMessage}`);
            }
            if (!confirmed) return;
        }

        try {
            if (onConfirm) {
                await onConfirm(snapshotData);
            }
            if (url) {
                const mergedHeaders = new Headers(headers);
                if (!mergedHeaders.has('Accept')) mergedHeaders.set('Accept', 'application/json');
                if (typeof document !== 'undefined' && !mergedHeaders.has('X-CSRF-TOKEN')) {
                    const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
                    if (csrfToken) mergedHeaders.set('X-CSRF-TOKEN', csrfToken);
                }
                const response = await fetch(url, { method, headers: mergedHeaders });
                const contentType = response.headers?.get?.('content-type') ?? '';
                const payload = contentType.includes('application/json')
                    ? await response.json().catch(() => null)
                    : await response.text().catch(() => null);
                if (!response.ok) {
                    throw Object.assign(new Error(`Delete request failed (${response.status})`), { response, payload });
                }
                onSuccess?.(payload, response);
            }
        } catch (err) {
            onError?.(err);
        }
    };

    return (
        <DropdownItem
            destructive={destructive}
            icon={
                icon ?? (
                    <svg
                        className="size-4 shrink-0 text-destructive"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="1.5"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M9.17 4a3.001 3.001 0 0 1 5.66 0M20.5 6H3.5m15.333 2.5l-.46 6.899c-.177 2.655-.265 3.983-1.13 4.792C16.378 21 15.047 21 12.387 21h-.774c-2.66 0-3.991 0-4.856-.809-.865-.809-.953-2.137-1.13-4.792L5.167 8.5M9.5 11l.5 5m4.5-5l-.5 5" />
                    </svg>
                )
            }
            className={cn(
                'vibe-context-item vibe-context-delete text-destructive hover:text-destructive hover:bg-destructive/15 dark:hover:bg-destructive/25 focus-visible:bg-destructive/15 focus-visible:text-destructive active:bg-destructive/25',
                className,
            )}
            onClick={(e) => {
                void handleClick(e);
            }}
            {...props}
        >
            {children}
        </DropdownItem>
    );
}

interface SubContextValue {
    open: boolean;
    setOpen: (next: boolean) => void;
    flipLeft: boolean;
}

const ContextMenuSubContext = React.createContext<SubContextValue | null>(null);

export function ContextMenuSub({
    className,
    children,
}: {
    className?: string;
    children: React.ReactNode;
}) {
    const [open, setOpen] = React.useState(false);
    const [flipLeft, setFlipLeft] = React.useState(false);
    const ref = React.useRef<HTMLDivElement | null>(null);

    const handleEnter = () => {
        if (ref.current && typeof window !== 'undefined') {
            const rect = ref.current.getBoundingClientRect();
            setFlipLeft(rect.right + 190 > window.innerWidth - 8);
        }
        setOpen(true);
    };

    return (
        <ContextMenuSubContext.Provider value={{ open, setOpen, flipLeft }}>
            <div
                ref={ref}
                className={cn('vibe-context-sub relative w-full', className)}
                onMouseEnter={handleEnter}
                onMouseLeave={() => setOpen(false)}
            >
                {children}
            </div>
        </ContextMenuSubContext.Provider>
    );
}

export function ContextMenuSubTrigger({
    className,
    children,
    ...props
}: React.ButtonHTMLAttributes<HTMLButtonElement>) {
    const sub = React.useContext(ContextMenuSubContext);
    return (
        <button
            type="button"
            role="menuitem"
            aria-haspopup="menu"
            aria-expanded={sub?.open ?? false}
            onClick={() => sub?.setOpen(!sub.open)}
            className={cn(
                'vibe-context-sub-trigger w-full flex items-center justify-between gap-2 rounded-md px-3 py-1.5 min-h-9 text-left text-sm font-normal text-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground transition-colors cursor-pointer',
                className,
            )}
            {...props}
        >
            <span className="flex items-center gap-2 min-w-0 truncate">{children}</span>
            <svg
                className={cn('size-4 shrink-0 text-muted-foreground transition-transform duration-200', sub?.open && 'rotate-90')}
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.5"
                strokeLinecap="round"
                strokeLinejoin="round"
                aria-hidden="true"
            >
                <path d="M9 5l7 7-7 7" />
            </svg>
        </button>
    );
}

export function ContextMenuSubItems({
    className,
    children,
    ...props
}: React.HTMLAttributes<HTMLDivElement>) {
    const sub = React.useContext(ContextMenuSubContext);
    if (!sub?.open) return null;

    return (
        <div
            className={cn(
                'vibe-context-sub-menu absolute top-0 z-50 w-48 rounded-md shadow-lg animate-vibe-fade-up',
                sub.flipLeft ? 'right-full mr-1' : 'left-full ml-1',
                className,
            )}
            {...props}
        >
            <div className="flex flex-col gap-0.5 rounded-md shadow-sm p-1 bg-popover text-popover-foreground border border-border" role="menu">
                {children}
            </div>
        </div>
    );
}

export function ContextMenuLabel({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return (
        <div
            className={cn(
                'vibe-context-static vibe-context-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none',
                className,
            )}
            {...props}
        />
    );
}

export function ContextMenuSeparator({ className }: { className?: string }) {
    return <div role="separator" aria-hidden="true" className={cn('vibe-context-divider h-px my-1 bg-border', className)} />;
}
