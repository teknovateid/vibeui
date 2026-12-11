import * as React from 'react';
import { createPortal } from 'react-dom';
import { cn } from '../lib/cn';
import {
    DropdownItem,
    DropdownLabel,
    DropdownSeparator,
    handleMenuKeyDown,
    type DropdownItemProps,
} from './Dropdown';

export interface ContextMenuProps {
    children: React.ReactNode;
    className?: string;
}

interface ContextMenuState {
    open: boolean;
    x: number;
    y: number;
    setOpen: (next: boolean) => void;
    openAt: (x: number, y: number) => void;
    menuRef: React.RefObject<HTMLDivElement | null>;
}

const ContextMenuContext = React.createContext<ContextMenuState | null>(null);

export function ContextMenu({ children, className }: ContextMenuProps) {
    const [open, setOpen] = React.useState(false);
    const [coords, setCoords] = React.useState({ x: 0, y: 0 });
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const menuRef = React.useRef<HTMLDivElement | null>(null);

    const openAt = React.useCallback((clientX: number, clientY: number) => {
        const vw = typeof window !== 'undefined' ? window.innerWidth : 1024;
        const vh = typeof window !== 'undefined' ? window.innerHeight : 768;
        setCoords({
            x: Math.max(8, Math.min(clientX, vw - 220)),
            y: Math.max(8, Math.min(clientY, vh - 220)),
        });
        setOpen(true);
    }, []);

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
            const target = e.target as Node;
            if (menuRef.current?.contains(target)) return;
            if (rootRef.current?.contains(target)) return;
            setOpen(false);
        };
        const closeOnEscape = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setOpen(false);
        };
        const closeOnScrollOrResize = () => setOpen(false);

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
        <ContextMenuContext.Provider value={{ open, x: coords.x, y: coords.y, setOpen, openAt, menuRef }}>
            <div ref={rootRef} className={cn('relative', className)}>
                {children}
            </div>
        </ContextMenuContext.Provider>
    );
}

export function ContextMenuTrigger({
    className,
    children,
    ...props
}: React.HTMLAttributes<HTMLDivElement>) {
    const ctx = React.useContext(ContextMenuContext);
    if (!ctx) throw new Error('ContextMenuTrigger must be rendered inside <ContextMenu>.');

    return (
        <div
            onContextMenu={(e) => {
                e.preventDefault();
                ctx.openAt(e.clientX, e.clientY);
            }}
            className={className}
            {...props}
        >
            {children}
        </div>
    );
}

export function ContextMenuContent({
    className,
    children,
    ...props
}: React.HTMLAttributes<HTMLDivElement>) {
    const ctx = React.useContext(ContextMenuContext);
    if (!ctx || !ctx.open) return null;

    const panel = (
        <div
            ref={ctx.menuRef}
            role="menu"
            onKeyDown={(e) => handleMenuKeyDown(e, () => ctx.setOpen(false))}
            style={{ left: ctx.x, top: ctx.y }}
            className={cn(
                'vibe-context-menu fixed z-[100] min-w-48 rounded-xl border border-border bg-popover text-popover-foreground p-1.5 shadow-xl animate-vibe-fade-up',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );

    if (typeof document !== 'undefined') {
        return createPortal(panel, document.body);
    }
    return panel;
}

export function ContextMenuItem({ onClick, ...props }: DropdownItemProps) {
    const ctx = React.useContext(ContextMenuContext);
    return (
        <DropdownItem
            onClick={(e) => {
                onClick?.(e);
                ctx?.setOpen(false);
            }}
            {...props}
        />
    );
}

export function ContextMenuItemDelete({
    destructive = true,
    children = 'Delete',
    ...props
}: DropdownItemProps) {
    return (
        <ContextMenuItem destructive={destructive} {...props}>
            {children}
        </ContextMenuItem>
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
                className={cn('relative', className)}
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
                'flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-left text-sm text-popover-foreground hover:bg-muted/80 transition-colors cursor-pointer',
                className,
            )}
            {...props}
        >
            <span className="truncate">{children}</span>
            <svg className="size-3.5 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                <path d="m9 18 6-6-6-6" />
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
            role="menu"
            className={cn(
                'absolute top-0 z-20 min-w-44 rounded-xl border border-border bg-popover text-popover-foreground p-1.5 shadow-xl',
                sub.flipLeft ? 'right-full mr-1' : 'left-full ml-1',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}

export { DropdownLabel as ContextMenuLabel, DropdownSeparator as ContextMenuSeparator };
