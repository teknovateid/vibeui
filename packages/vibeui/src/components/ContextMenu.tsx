import * as React from 'react';
import { cn } from '../lib/cn';
import { DropdownItem, DropdownLabel, DropdownSeparator, handleMenuKeyDown, type DropdownItemProps } from './Dropdown';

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
}

const ContextMenuContext = React.createContext<ContextMenuState | null>(null);

export function ContextMenu({ children, className }: ContextMenuProps) {
    const [open, setOpen] = React.useState(false);
    const [coords, setCoords] = React.useState({ x: 0, y: 0 });
    const rootRef = React.useRef<HTMLDivElement | null>(null);

    const openAt = React.useCallback((clientX: number, clientY: number) => {
        const vw = typeof window !== 'undefined' ? window.innerWidth : 1024;
        const vh = typeof window !== 'undefined' ? window.innerHeight : 768;
        setCoords({
            x: Math.min(clientX, Math.max(8, vw - 220)),
            y: Math.min(clientY, Math.max(8, vh - 220)),
        });
        setOpen(true);
    }, []);

    React.useEffect(() => {
        if (!open) return;
        const closeOnOutside = (e: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(e.target as Node)) setOpen(false);
        };
        const closeOnEscape = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setOpen(false);
        };
        document.addEventListener('mousedown', closeOnOutside);
        document.addEventListener('keydown', closeOnEscape);
        return () => {
            document.removeEventListener('mousedown', closeOnOutside);
            document.removeEventListener('keydown', closeOnEscape);
        };
    }, [open]);

    return (
        <ContextMenuContext.Provider value={{ open, x: coords.x, y: coords.y, setOpen, openAt }}>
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

    return (
        <div
            role="menu"
            onKeyDown={(e) => handleMenuKeyDown(e, () => ctx.setOpen(false))}
            style={{ left: ctx.x, top: ctx.y }}
            className={cn(
                'vibe-context-menu fixed z-100 min-w-48 border border-border bg-popover text-popover-foreground p-1.5 shadow-xl animate-vibe-pop',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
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

export { DropdownLabel as ContextMenuLabel, DropdownSeparator as ContextMenuSeparator };
