import * as React from 'react';
import { cn } from '../lib/cn';

export interface DropdownContextValue {
    open: boolean;
    setOpen: (next: boolean) => void;
    triggerId: string;
    menuId: string;
    popoverRef: React.RefObject<HTMLDivElement | null>;
}

const DropdownContext = React.createContext<DropdownContextValue | null>(null);

function useDropdownContext(): DropdownContextValue {
    const ctx = React.useContext(DropdownContext);
    if (!ctx) throw new Error('Dropdown primitives must be rendered inside <Dropdown>.');
    return ctx;
}

export interface DropdownProps {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    children: React.ReactNode;
    className?: string;
}

export function Dropdown({ open: controlledOpen, onOpenChange, children, className }: DropdownProps) {
    const reactId = React.useId();
    const triggerId = `vibe-dropdown-trigger-${reactId}`;
    const menuId = `vibe-dropdown-menu-${reactId}`;
    const popoverRef = React.useRef<HTMLDivElement | null>(null);
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(false);
    const isControlled = controlledOpen !== undefined;
    const open = isControlled ? controlledOpen : uncontrolledOpen;

    const setOpen = React.useCallback(
        (next: boolean) => {
            if (!isControlled) setUncontrolledOpen(next);
            onOpenChange?.(next);
        },
        [isControlled, onOpenChange],
    );

    React.useEffect(() => {
        if (!open) return;
        const onDocClick = (e: MouseEvent) => {
            if (rootRef.current && !rootRef.current.contains(e.target as Node)) {
                setOpen(false);
            }
        };
        const onKey = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                setOpen(false);
                document.getElementById(triggerId)?.focus();
            }
        };
        document.addEventListener('mousedown', onDocClick);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onDocClick);
            document.removeEventListener('keydown', onKey);
        };
    }, [open, setOpen, triggerId]);

    return (
        <DropdownContext.Provider value={{ open, setOpen, triggerId, menuId, popoverRef }}>
            <div ref={rootRef} className={cn('vibe-dropdown relative inline-block', className)}>
                {children}
            </div>
        </DropdownContext.Provider>
    );
}

export function DropdownTrigger({
    children,
    className,
    ...props
}: React.ButtonHTMLAttributes<HTMLButtonElement>) {
    const { open, setOpen, triggerId, menuId } = useDropdownContext();
    return (
        <button
            id={triggerId}
            type="button"
            aria-haspopup="menu"
            aria-expanded={open}
            aria-controls={menuId}
            onClick={() => setOpen(!open)}
            onKeyDown={(e) => {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    setOpen(true);
                }
            }}
            className={cn('cursor-pointer', className)}
            {...props}
        >
            {children}
        </button>
    );
}

export type DropdownMenuVariant = 'default' | 'compact';

export interface DropdownMenuProps extends React.HTMLAttributes<HTMLDivElement> {
    align?: 'start' | 'end';
    variant?: DropdownMenuVariant;
}

export function handleMenuKeyDown(
    event: React.KeyboardEvent<HTMLDivElement>,
    onClose: () => void,
): void {
    const items = Array.from(
        event.currentTarget.querySelectorAll<HTMLButtonElement | HTMLAnchorElement>(
            '[role="menuitem"]:not([disabled])',
        ),
    );
    if (items.length === 0) return;
    const current = items.indexOf(document.activeElement as HTMLButtonElement);
    if (event.key === 'ArrowDown') {
        event.preventDefault();
        items[(current + 1) % items.length]?.focus();
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        items[(current - 1 + items.length) % items.length]?.focus();
    } else if (event.key === 'Home') {
        event.preventDefault();
        items[0]?.focus();
    } else if (event.key === 'End') {
        event.preventDefault();
        items[items.length - 1]?.focus();
    } else if (event.key === 'Tab') {
        onClose();
    }
}

export function DropdownMenu({
    align = 'start',
    variant = 'default',
    className,
    children,
    ...props
}: DropdownMenuProps) {
    const { open, triggerId, menuId, popoverRef, setOpen } = useDropdownContext();

    if (!open) return null;

    return (
        <div
            ref={popoverRef}
            id={menuId}
            role="menu"
            aria-labelledby={triggerId}
            onKeyDown={(e) => handleMenuKeyDown(e, () => setOpen(false))}
            className={cn(
                'vibe-dropdown-menu vibe-dropdown-menu-panel absolute top-full z-50 mt-1.5 min-w-48 border border-border bg-popover text-popover-foreground shadow-lg focus:outline-none animate-vibe-pop',
                variant === 'compact' ? 'p-1' : 'p-1.5',
                align === 'end' ? 'right-0' : 'left-0',
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}

export interface DropdownItemProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: 'default' | 'destructive';
    icon?: React.ReactNode;
    shortcut?: string;
}

export function DropdownItem({
    variant = 'default',
    icon,
    shortcut,
    className,
    onClick,
    children,
    ...props
}: DropdownItemProps) {
    const ctx = React.useContext(DropdownContext);

    return (
        <button
            type="button"
            role="menuitem"
            onClick={(e) => {
                onClick?.(e);
                ctx?.setOpen(false);
            }}
            className={cn(
                'vibe-dropdown-item flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-sm transition-colors cursor-pointer focus:outline-none focus:bg-muted disabled:opacity-45 disabled:pointer-events-none',
                variant === 'destructive'
                    ? 'text-destructive hover:bg-destructive/10'
                    : 'text-foreground hover:bg-muted',
                className,
            )}
            {...props}
        >
            {icon ? <span className="size-4 shrink-0 text-muted-foreground flex items-center justify-center">{icon}</span> : null}
            <span className="flex-1 truncate">{children}</span>
            {shortcut ? (
                <span aria-hidden="true" className="ml-auto font-mono text-[11px] text-muted-foreground">
                    {shortcut}
                </span>
            ) : null}
        </button>
    );
}

export function DropdownLabel({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return (
        <div
            className={cn('px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground', className)}
            {...props}
        />
    );
}

export function DropdownSeparator({ className }: { className?: string }) {
    return <hr aria-hidden="true" className={cn('my-1 border-t border-border/80', className)} />;
}
