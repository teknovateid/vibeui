import * as React from 'react';
import { createPortal } from 'react-dom';
import { useOptionalVibeAlert } from '../lib/alert-context';
import { cn } from '../lib/cn';
import { canAnimateElement, playManagedMotion, VibeMotion } from '../lib/motion';
import {
    DropdownItem,
    DropdownLabel,
    DropdownSeparator,
    handleMenuKeyDown,
    type DropdownItemProps,
} from './Dropdown';

function assignRef<T>(ref: React.Ref<T> | undefined, node: T | null) {
    if (typeof ref === 'function') {
        ref(node);
    } else if (ref && typeof ref === 'object') {
        (ref as React.MutableRefObject<T | null>).current = node;
    }
}

function getOwnContextMenuItems(container: HTMLElement | null): HTMLElement[] {
    if (!container) return [];
    return Array.from(
        container.querySelectorAll<HTMLElement>(
            '[role="menuitem"]:not([disabled]):not([aria-disabled="true"])',
        ),
    ).filter((el) => el.closest('[role="menu"]') === container);
}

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
    animation?: boolean | 'auto';
    children: React.ReactNode;
    className?: string;
}

interface ContextMenuState {
    id?: string;
    open: boolean;
    animation: boolean | 'auto';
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

export const ContextMenu = React.forwardRef<HTMLDivElement, ContextMenuProps>(function ContextMenu(
    { id, closeOnClick = true, animation = 'auto', children, className },
    forwardedRef,
) {
    const [open, setOpen] = React.useState(false);
    const [coords, setCoords] = React.useState({ x: 0, y: 0 });
    const [data, setData] = React.useState<Record<string, unknown>>({});
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const menuRef = React.useRef<HTMLDivElement | null>(null);
    const openedAtRef = React.useRef<number>(0);
    const previousFocusRef = React.useRef<HTMLElement | null>(null);

    const openAt = React.useCallback((clientX: number, clientY: number, payload: Record<string, unknown> = {}) => {
        const vw = typeof window !== 'undefined' ? window.innerWidth : 1024;
        const vh = typeof window !== 'undefined' ? window.innerHeight : 768;
        if (typeof document !== 'undefined' && document.activeElement instanceof HTMLElement) {
            previousFocusRef.current = document.activeElement;
        }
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
        const items = getOwnContextMenuItems(menuRef.current);
        items[0]?.focus({ preventScroll: true });

        const closeOnOutside = (e: MouseEvent) => {
            if (Date.now() - openedAtRef.current < 80) return;
            const target = e.target as Node;
            if (menuRef.current?.contains(target)) return;
            if (rootRef.current?.contains(target)) return;
            setOpen(false);
        };
        const closeOnEscape = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                if (e.defaultPrevented) return;
                e.preventDefault();
                setOpen(false);
                if (previousFocusRef.current?.isConnected) {
                    previousFocusRef.current.focus();
                }
                previousFocusRef.current = null;
            }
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
            value={{ id, open, animation, x: coords.x, y: coords.y, data, closeOnClick, setOpen, openAt, menuRef }}
        >
            <div
                ref={(node) => {
                    rootRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                className={cn('vibe-context relative', className)}
            >
                {children}
            </div>
        </ContextMenuContext.Provider>
    );
});
ContextMenu.displayName = 'ContextMenu';

export interface ContextMenuTriggerProps extends React.HTMLAttributes<HTMLDivElement> {
    menu?: string;
    data?: Record<string, unknown>;
}

export const ContextMenuTrigger = React.forwardRef<HTMLDivElement, ContextMenuTriggerProps>(
    function ContextMenuTrigger({ menu, data, className, children, onContextMenu, ...props }, ref) {
        const ctx = React.useContext(ContextMenuContext);

        return (
            <div
                ref={ref}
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
    },
);
ContextMenuTrigger.displayName = 'ContextMenuTrigger';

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

export const ContextMenuContent = React.forwardRef<HTMLDivElement, ContextMenuContentProps>(
    function ContextMenuContent({ width, className, children, onKeyDown, ...props }, forwardedRef) {
        const ctx = React.useContext(ContextMenuContext);
        const surfaceRef = React.useRef<HTMLDivElement | null>(null);

        React.useLayoutEffect(() => {
            const el = surfaceRef.current;
            if (!ctx?.open || !el || !canAnimateElement(ctx.animation)) return;
            el.style.transformOrigin = 'top left';
            const ctrl = playManagedMotion(
                el,
                { opacity: [0.001, 1], scale: [0.95, 1], y: [-6, 0] },
                VibeMotion.SPRING.popover,
            );
            return () => ctrl?.stop?.();
        }, [ctx?.open, ctx?.x, ctx?.y, ctx?.animation]);

        if (!ctx || !ctx.open) return null;

        const widthCls = width ? (WIDTH_CLASSES[width] ?? (width.startsWith('w-') ? width : `w-${width}`)) : undefined;
        const { 'aria-label': ariaLabel, 'aria-labelledby': ariaLabelledBy, ...restProps } = props;

        const panel = (
            <div
                ref={(node) => {
                    ctx.menuRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                role="menu"
                aria-orientation="vertical"
                aria-label={ariaLabel ?? (ariaLabelledBy ? undefined : 'Context menu')}
                aria-labelledby={ariaLabelledBy}
                tabIndex={-1}
                onKeyDown={(e) => {
                    onKeyDown?.(e);
                    if (!e.defaultPrevented) {
                        handleMenuKeyDown(e, () => ctx.setOpen(false));
                    }
                }}
                style={{ left: ctx.x, top: ctx.y }}
                className={cn('fixed z-50 shadow-lg', widthCls ?? 'w-48')}
            >
                <div
                    ref={surfaceRef}
                    className={cn(
                        'vibe-context-menu w-full flex flex-col gap-0.5 shadow-sm p-1 bg-popover text-popover-foreground border border-border animate-vibe-fade-up',
                        className,
                    )}
                    {...restProps}
                >
                    {children}
                </div>
            </div>
        );

        if (typeof document !== 'undefined') {
            return createPortal(panel, document.body);
        }
        return panel;
    },
);
ContextMenuContent.displayName = 'ContextMenuContent';

export interface ContextMenuItemProps extends DropdownItemProps {
    closeOnClick?: boolean;
}

export const ContextMenuItem = React.forwardRef<HTMLElement, ContextMenuItemProps>(function ContextMenuItem(
    { closeOnClick, className, onClick, ...props },
    ref,
) {
    const ctx = React.useContext(ContextMenuContext);
    const shouldClose = closeOnClick ?? ctx?.closeOnClick ?? true;

    return (
        <DropdownItem
            ref={ref}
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
});
ContextMenuItem.displayName = 'ContextMenuItem';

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

export const ContextMenuItemDelete = React.forwardRef<HTMLElement, ContextMenuItemDeleteProps>(
    function ContextMenuItemDelete(
        {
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
        },
        ref,
    ) {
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
                ref={ref}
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
    },
);
ContextMenuItemDelete.displayName = 'ContextMenuItemDelete';

interface SubContextValue {
    open: boolean;
    setOpen: (next: boolean) => void;
    flipLeft: boolean;
    width?: ContextMenuWidth;
    triggerRef: React.RefObject<HTMLButtonElement | null>;
    subMenuId: string;
    pendingSubFocusRef: React.MutableRefObject<boolean>;
}

const ContextMenuSubContext = React.createContext<SubContextValue | null>(null);

export interface ContextMenuSubProps {
    align?: 'left' | 'right';
    width?: ContextMenuWidth;
    className?: string;
    children: React.ReactNode;
}

export const ContextMenuSub = React.forwardRef<HTMLDivElement, ContextMenuSubProps>(function ContextMenuSub(
    { align = 'right', width = '48', className, children },
    forwardedRef,
) {
    const parentCtx = React.useContext(ContextMenuContext);
    const subMenuId = `vibe-context-sub-${React.useId()}`;
    const [open, setOpen] = React.useState(false);
    const [flipLeft, setFlipLeft] = React.useState(align === 'left');
    const ref = React.useRef<HTMLDivElement | null>(null);
    const triggerRef = React.useRef<HTMLButtonElement | null>(null);
    const pendingSubFocusRef = React.useRef(false);

    React.useEffect(() => {
        if (parentCtx && !parentCtx.open) {
            pendingSubFocusRef.current = false;
            setOpen(false);
        }
    }, [parentCtx]);

    const handleEnter = () => {
        if (align === 'left') {
            setFlipLeft(true);
        } else if (ref.current && typeof window !== 'undefined') {
            const rect = ref.current.getBoundingClientRect();
            setFlipLeft(rect.right + 190 > window.innerWidth - 8);
        } else {
            setFlipLeft(false);
        }
        setOpen(true);
    };

    const handleKeyDown = (e: React.KeyboardEvent<HTMLDivElement>) => {
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            e.stopPropagation();
            pendingSubFocusRef.current = true;
            handleEnter();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            e.stopPropagation();
            pendingSubFocusRef.current = false;
            setOpen(false);
            triggerRef.current?.focus();
        } else if (e.key === 'Escape' && open) {
            e.preventDefault();
            e.stopPropagation();
            pendingSubFocusRef.current = false;
            setOpen(false);
            triggerRef.current?.focus();
        }
    };

    return (
        <ContextMenuSubContext.Provider
            value={{ open, setOpen, flipLeft, width, triggerRef, subMenuId, pendingSubFocusRef }}
        >
            <div
                ref={(node) => {
                    ref.current = node;
                    assignRef(forwardedRef, node);
                }}
                className={cn('vibe-context-sub relative w-full', className)}
                onMouseEnter={handleEnter}
                onMouseLeave={() => setOpen(false)}
                onKeyDown={handleKeyDown}
            >
                {children}
            </div>
        </ContextMenuSubContext.Provider>
    );
});
ContextMenuSub.displayName = 'ContextMenuSub';

export const ContextMenuSubTrigger = React.forwardRef<HTMLButtonElement, React.ButtonHTMLAttributes<HTMLButtonElement>>(
    function ContextMenuSubTrigger({ className, children, onClick, ...props }, forwardedRef) {
        const sub = React.useContext(ContextMenuSubContext);
        return (
            <button
                ref={(node) => {
                    if (sub) sub.triggerRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                type="button"
                role="menuitem"
                aria-haspopup="menu"
                aria-expanded={sub?.open ?? false}
                aria-controls={sub?.subMenuId}
                tabIndex={-1}
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented && sub) {
                        sub.pendingSubFocusRef.current = false;
                        sub.setOpen(!sub.open);
                    }
                }}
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
    },
);
ContextMenuSubTrigger.displayName = 'ContextMenuSubTrigger';

export interface ContextMenuSubItemsProps extends React.HTMLAttributes<HTMLDivElement> {
    width?: ContextMenuWidth;
}

export const ContextMenuSubItems = React.forwardRef<HTMLDivElement, ContextMenuSubItemsProps>(
    function ContextMenuSubItems({ width, className, children, onKeyDown, ...props }, forwardedRef) {
        const sub = React.useContext(ContextMenuSubContext);
        const parentCtx = React.useContext(ContextMenuContext);
        const innerMenuRef = React.useRef<HTMLDivElement | null>(null);
        const subPanelRef = React.useRef<HTMLDivElement | null>(null);

        React.useEffect(() => {
            if (!sub?.open || !sub.pendingSubFocusRef.current) return;
            sub.pendingSubFocusRef.current = false;
            const items = getOwnContextMenuItems(innerMenuRef.current);
            items[0]?.focus();
        }, [sub?.open, sub]);

        React.useLayoutEffect(() => {
            const el = subPanelRef.current;
            if (!sub?.open || !el || !canAnimateElement(parentCtx?.animation)) return;
            el.style.transformOrigin = sub.flipLeft ? 'right top' : 'left top';
            const ctrl = playManagedMotion(
                el,
                { opacity: [0.001, 1], scale: [0.95, 1], x: [sub.flipLeft ? 6 : -6, 0] },
                VibeMotion.SPRING.popover,
            );
            return () => ctrl?.stop?.();
        }, [sub?.open, sub?.flipLeft, parentCtx?.animation]);

        if (!sub?.open) return null;

        const resolvedWidth = width ?? sub.width ?? '48';
        const widthCls = WIDTH_CLASSES[resolvedWidth] ?? (resolvedWidth.startsWith('w-') ? resolvedWidth : `w-${resolvedWidth}`);

        return (
            <div
                ref={(node) => {
                    subPanelRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                onKeyDown={(e) => {
                    onKeyDown?.(e);
                    if (e.defaultPrevented || e.key === 'ArrowLeft' || e.key === 'Escape') return;
                    handleMenuKeyDown(e, () => {
                        sub.setOpen(false);
                        parentCtx?.setOpen(false);
                    });
                }}
                className={cn(
                    'vibe-context-sub-menu absolute top-0 z-50 rounded-md shadow-lg animate-vibe-fade-up',
                    widthCls,
                    sub.flipLeft ? 'right-full mr-1' : 'left-full ml-1',
                    className,
                )}
                {...props}
            >
                <div
                    ref={innerMenuRef}
                    id={sub.subMenuId}
                    className="flex flex-col gap-0.5 rounded-md shadow-sm p-1 bg-popover text-popover-foreground border border-border"
                    role="menu"
                    aria-orientation="vertical"
                >
                    {children}
                </div>
            </div>
        );
    },
);
ContextMenuSubItems.displayName = 'ContextMenuSubItems';

export const ContextMenuLabel = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function ContextMenuLabel({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-context-static vibe-context-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none',
                    className,
                )}
                {...props}
            />
        );
    },
);
ContextMenuLabel.displayName = 'ContextMenuLabel';

export const ContextMenuSeparator = React.forwardRef<HTMLHRElement, React.HTMLAttributes<HTMLHRElement>>(
    function ContextMenuSeparator({ className, ...props }, ref) {
        return (
            <hr
                ref={ref}
                aria-hidden="true"
                className={cn('vibe-context-divider h-px my-1 border-0 bg-border', className)}
                {...props}
            />
        );
    },
);
ContextMenuSeparator.displayName = 'ContextMenuSeparator';
