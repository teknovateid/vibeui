import * as React from 'react';
import { useFloatingPosition } from '../hooks/useFloatingPosition';
import { cn } from '../lib/cn';
import { canAnimateElement, playManagedMotion, VibeMotion } from '../lib/motion';

function assignRef<T>(ref: React.Ref<T> | undefined, node: T | null) {
    if (typeof ref === 'function') {
        ref(node);
    } else if (ref && typeof ref === 'object') {
        (ref as React.MutableRefObject<T | null>).current = node;
    }
}

function getOwnMenuItems(container: HTMLElement | null): HTMLElement[] {
    if (!container) return [];
    return Array.from(
        container.querySelectorAll<HTMLElement>(
            '[role="menuitem"]:not([disabled]):not([aria-disabled="true"])',
        ),
    ).filter((el) => el.closest('[role="menu"]') === container && (el.offsetParent !== null || container.contains(el)));
}

const OPEN_DROPDOWN_EVENT = 'vibe:dropdown:open';
const CLOSE_DROPDOWN_EVENT = 'vibe:dropdown:close';
const TOGGLE_DROPDOWN_EVENT = 'vibe:dropdown:toggle';

function extractDropdownEventTarget(detail: unknown): string | undefined {
    if (typeof detail === 'string') return detail;
    if (Array.isArray(detail)) return typeof detail[0] === 'string' ? detail[0] : undefined;
    if (detail && typeof detail === 'object') {
        const obj = detail as Record<string, unknown>;
        if (typeof obj.id === 'string') return obj.id;
        const first = Object.values(obj)[0];
        return typeof first === 'string' ? first : undefined;
    }
    return undefined;
}

export function openDropdown(id: string): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(OPEN_DROPDOWN_EVENT, { detail: id }));
}

export function closeDropdown(id = '*'): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(CLOSE_DROPDOWN_EVENT, { detail: id }));
}

export function toggleDropdown(id: string): void {
    if (typeof window === 'undefined') return;
    window.dispatchEvent(new CustomEvent<string>(TOGGLE_DROPDOWN_EVENT, { detail: id }));
}

export function closeAllDropdowns(): void {
    closeDropdown('*');
}

export interface DropdownContextValue {
    open: boolean;
    setOpen: (next: boolean) => void;
    animation: boolean | 'auto';
    keyboard: boolean;
    triggerId: string;
    menuId: string;
    popoverRef: React.RefObject<HTMLDivElement | null>;
    triggerRef: React.RefObject<HTMLElement | null>;
    pendingFocusRef: React.MutableRefObject<'first' | 'last' | null>;
}

const DropdownContext = React.createContext<DropdownContextValue | null>(null);

function useDropdownContext(): DropdownContextValue {
    const ctx = React.useContext(DropdownContext);
    if (!ctx) throw new Error('Dropdown primitives must be rendered inside <Dropdown>.');
    return ctx;
}

export interface DropdownProps {
    id?: string;
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    keyboard?: boolean;
    animation?: boolean | 'auto';
    children: React.ReactNode;
    className?: string;
}

export const Dropdown = React.forwardRef<HTMLDivElement, DropdownProps>(function Dropdown(
    { id, open: controlledOpen, onOpenChange, keyboard = true, animation = 'auto', children, className },
    forwardedRef,
) {
    const reactId = React.useId();
    const triggerId = id ? `${id}-trigger` : `vibe-dropdown-trigger-${reactId}`;
    const menuId = id ? `${id}-menu` : `vibe-dropdown-menu-${reactId}`;
    const popoverRef = React.useRef<HTMLDivElement | null>(null);
    const triggerRef = React.useRef<HTMLElement | null>(null);
    const pendingFocusRef = React.useRef<'first' | 'last' | null>(null);
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(false);
    const isControlled = controlledOpen !== undefined;
    const open = isControlled ? controlledOpen : uncontrolledOpen;
    const openRef = React.useRef(open);
    openRef.current = open;

    const setOpen = React.useCallback(
        (next: boolean) => {
            if (!next) {
                pendingFocusRef.current = null;
            }
            if (!isControlled) setUncontrolledOpen(next);
            onOpenChange?.(next);
        },
        [isControlled, onOpenChange],
    );

    React.useEffect(() => {
        if (!id || typeof window === 'undefined') return;
        const onOpen = (e: Event) => {
            if (extractDropdownEventTarget((e as CustomEvent).detail) === id) setOpen(true);
        };
        const onClose = (e: Event) => {
            const target = extractDropdownEventTarget((e as CustomEvent).detail);
            if (!target || target === id || target === '*') setOpen(false);
        };
        const onToggle = (e: Event) => {
            if (extractDropdownEventTarget((e as CustomEvent).detail) === id) setOpen(!openRef.current);
        };
        window.addEventListener(OPEN_DROPDOWN_EVENT, onOpen);
        window.addEventListener(CLOSE_DROPDOWN_EVENT, onClose);
        window.addEventListener(TOGGLE_DROPDOWN_EVENT, onToggle);
        window.addEventListener('open-dropdown', onOpen);
        window.addEventListener('close-dropdown', onClose);
        window.addEventListener('toggle-dropdown', onToggle);
        return () => {
            window.removeEventListener(OPEN_DROPDOWN_EVENT, onOpen);
            window.removeEventListener(CLOSE_DROPDOWN_EVENT, onClose);
            window.removeEventListener(TOGGLE_DROPDOWN_EVENT, onToggle);
            window.removeEventListener('open-dropdown', onOpen);
            window.removeEventListener('close-dropdown', onClose);
            window.removeEventListener('toggle-dropdown', onToggle);
        };
    }, [id, setOpen]);

    React.useEffect(() => {
        if (!open) return;
        const onDocClick = (e: MouseEvent) => {
            const target = e.target as Node | null;
            if (!target) return;
            const insideRoot = rootRef.current?.contains(target) ?? false;
            const insidePopover = popoverRef.current?.contains(target) ?? false;
            if (!insideRoot && !insidePopover) {
                setOpen(false);
            }
        };
        const onKey = (e: KeyboardEvent) => {
            if (keyboard && e.key === 'Escape') {
                if (e.defaultPrevented) return;
                e.preventDefault();
                setOpen(false);
                triggerRef.current?.focus();
                if (!triggerRef.current) {
                    document.getElementById(triggerId)?.focus();
                }
            }
        };
        document.addEventListener('mousedown', onDocClick);
        document.addEventListener('keydown', onKey);
        return () => {
            document.removeEventListener('mousedown', onDocClick);
            document.removeEventListener('keydown', onKey);
        };
    }, [keyboard, open, setOpen, triggerId]);

    return (
        <DropdownContext.Provider value={{ open, setOpen, animation, keyboard, triggerId, menuId, popoverRef, triggerRef, pendingFocusRef }}>
            <div
                ref={(node) => {
                    rootRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                id={id}
                className={cn('vibe-dropdown relative inline-block text-left', className)}
            >
                {children}
            </div>
        </DropdownContext.Provider>
    );
});
Dropdown.displayName = 'Dropdown';

export interface DropdownTriggerProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    asChild?: boolean;
}

export const DropdownTrigger = React.forwardRef<HTMLElement, DropdownTriggerProps>(function DropdownTrigger(
    { children, className, asChild = false, onClick, onKeyDown, ...props },
    forwardedRef,
) {
    const { open, setOpen, keyboard, triggerId, menuId, triggerRef, pendingFocusRef } = useDropdownContext();

    const handleTriggerClick = (e: React.MouseEvent<HTMLButtonElement>) => {
        onClick?.(e);
        if (!e.defaultPrevented) {
            pendingFocusRef.current = null;
            setOpen(!open);
        }
    };

    const handleTriggerKeyDown = (e: React.KeyboardEvent<HTMLButtonElement>) => {
        onKeyDown?.(e);
        if (e.defaultPrevented || !keyboard) return;
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            pendingFocusRef.current = 'first';
            if (open) {
                const container = document.getElementById(menuId);
                const items = getOwnMenuItems(container);
                items[0]?.focus();
                pendingFocusRef.current = null;
            } else {
                setOpen(true);
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            pendingFocusRef.current = 'last';
            if (open) {
                const container = document.getElementById(menuId);
                const items = getOwnMenuItems(container);
                items[items.length - 1]?.focus();
                pendingFocusRef.current = null;
            } else {
                setOpen(true);
            }
        }
    };

    if (asChild && React.isValidElement<Record<string, unknown>>(children)) {
        const childProps = children.props;
        return React.cloneElement(children, {
            id: (childProps.id as string | undefined) ?? triggerId,
            ref: (node: HTMLElement | null) => {
                triggerRef.current = node;
                assignRef(forwardedRef, node);
            },
            'aria-haspopup': 'menu',
            'aria-expanded': open,
            'aria-controls': menuId,
            onClick: (e: React.MouseEvent<HTMLElement>) => {
                (childProps.onClick as ((ev: React.MouseEvent<HTMLElement>) => void) | undefined)?.(e);
                if (!e.defaultPrevented) {
                    pendingFocusRef.current = null;
                    setOpen(!open);
                }
            },
            onKeyDown: (e: React.KeyboardEvent<HTMLElement>) => {
                (childProps.onKeyDown as ((ev: React.KeyboardEvent<HTMLElement>) => void) | undefined)?.(e);
                if (e.defaultPrevented || !keyboard) return;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    pendingFocusRef.current = 'first';
                    if (open) {
                        const items = getOwnMenuItems(document.getElementById(menuId));
                        items[0]?.focus();
                        pendingFocusRef.current = null;
                    } else {
                        setOpen(true);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    pendingFocusRef.current = 'last';
                    if (open) {
                        const items = getOwnMenuItems(document.getElementById(menuId));
                        items[items.length - 1]?.focus();
                        pendingFocusRef.current = null;
                    } else {
                        setOpen(true);
                    }
                }
            },
            className: cn('vibe-dropdown-trigger cursor-pointer', childProps.className as string | undefined, className),
        });
    }

    return (
        <button
            ref={(node) => {
                triggerRef.current = node;
                assignRef(forwardedRef, node);
            }}
            id={triggerId}
            type="button"
            aria-haspopup="menu"
            aria-expanded={open}
            aria-controls={menuId}
            onClick={handleTriggerClick}
            onKeyDown={handleTriggerKeyDown}
            className={cn('vibe-dropdown-trigger cursor-pointer', className)}
            {...props}
        >
            {children}
        </button>
    );
});
DropdownTrigger.displayName = 'DropdownTrigger';

export type DropdownMenuVariant = 'default' | 'compact';
export type DropdownAlign =
    | 'start'
    | 'end'
    | 'left'
    | 'right'
    | 'center'
    | 'top'
    | 'top-start'
    | 'top-end'
    | 'top-left'
    | 'top-right'
    | 'top-center'
    | 'bottom'
    | 'bottom-left'
    | 'bottom-right'
    | 'bottom-center';
export type DropdownWidth = '48' | '56' | '64' | '72' | '80' | '96' | 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'min' | 'full' | 'auto' | (string & {});

const DROPDOWN_WIDTH_CLASSES: Record<string, string> = {
    '48': 'w-48',
    xs: 'w-48',
    '56': 'w-56',
    '64': 'w-64',
    sm: 'w-64',
    '72': 'w-72',
    '80': 'w-80',
    md: 'w-80',
    '96': 'w-96',
    lg: 'w-96',
    xl: 'w-[28rem]',
    '2xl': 'w-[32rem]',
    min: 'min-w-min',
    full: 'w-full',
};

function resolveDropdownWidthClass(width?: DropdownWidth): string | undefined {
    if (!width || width === 'auto') return undefined;
    if (width in DROPDOWN_WIDTH_CLASSES) return DROPDOWN_WIDTH_CLASSES[width];
    if (width.startsWith('w-') || width.startsWith('max-w-') || width.startsWith('min-w-')) {
        return width;
    }
    return `w-${width}`;
}

export interface DropdownMenuProps extends React.HTMLAttributes<HTMLDivElement> {
    align?: DropdownAlign;
    placement?: 'auto' | 'top' | 'bottom';
    width?: DropdownWidth;
    variant?: DropdownMenuVariant;
}

export function handleMenuKeyDown(
    event: React.KeyboardEvent<HTMLDivElement>,
    onClose: () => void,
): void {
    const items = getOwnMenuItems(event.currentTarget);
    if (items.length === 0) return;
    const current = items.indexOf(document.activeElement as HTMLElement);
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

export const DropdownMenu = React.forwardRef<HTMLDivElement, DropdownMenuProps>(function DropdownMenu(
    { align = 'start', placement, width, variant = 'default', className, children, onKeyDown, ...props },
    forwardedRef,
) {
    const { open, triggerId, menuId, popoverRef, triggerRef, pendingFocusRef, setOpen, animation, keyboard } = useDropdownContext();
    const menuSurfaceRef = React.useRef<HTMLDivElement | null>(null);

    const resolvedAlign: 'start' | 'end' | 'center' =
        align === 'end' || align === 'right' || align === 'top-end' || align === 'top-right' || align === 'bottom-right'
            ? 'end'
            : align === 'center' || align === 'top-center' || align === 'bottom-center'
              ? 'center'
              : 'start';

    const resolvedPlacement: 'auto' | 'top' | 'bottom' =
        placement ??
        (align === 'top' || align === 'top-start' || align === 'top-end' || align === 'top-left' || align === 'top-right' || align === 'top-center'
            ? 'top'
            : align === 'bottom' || align === 'bottom-left' || align === 'bottom-right' || align === 'bottom-center'
              ? 'bottom'
              : 'auto');

    const { flippedUp } = useFloatingPosition({
        open,
        anchorRef: triggerRef,
        floatingRef: popoverRef,
        align: resolvedAlign,
        placement: resolvedPlacement,
        gap: 6,
    });

    React.useLayoutEffect(() => {
        const surface = menuSurfaceRef.current;
        if (!open || !surface || !canAnimateElement(animation)) return;
        const alignOrigin = resolvedAlign === 'end' ? 'right' : resolvedAlign === 'center' ? 'center' : 'left';
        surface.style.transformOrigin = `${flippedUp ? 'bottom' : 'top'} ${alignOrigin}`;
        const ctrl = playManagedMotion(
            surface,
            { opacity: [0.001, 1], scale: [0.95, 1], y: [flippedUp ? 6 : -6, 0] },
            VibeMotion.SPRING.popover,
        );
        return () => ctrl?.stop?.();
    }, [open, animation, flippedUp, resolvedAlign]);

    React.useEffect(() => {
        if (!open || !pendingFocusRef.current) return;
        const target = pendingFocusRef.current;
        pendingFocusRef.current = null;
        const items = getOwnMenuItems(menuSurfaceRef.current);
        if (items.length > 0) {
            (target === 'last' ? items[items.length - 1] : items[0])?.focus();
        }
    }, [open, pendingFocusRef]);

    if (!open) return null;

    const alignPositionClasses =
        resolvedAlign === 'end'
            ? flippedUp
                ? 'right-0 origin-bottom-right'
                : 'right-0 origin-top-right'
            : resolvedAlign === 'center'
              ? flippedUp
                  ? 'left-1/2 -translate-x-1/2 origin-bottom'
                  : 'left-1/2 -translate-x-1/2 origin-top'
              : flippedUp
                ? 'left-0 origin-bottom-left'
                : 'left-0 origin-top-left';

    const verticalPositionClasses = flippedUp ? 'bottom-full mb-2' : 'top-full mt-2';

    return (
        <div
            ref={popoverRef}
            className={cn(
                'vibe-dropdown-menu-panel vibe-dropdown-popover absolute z-50 min-w-48 bg-transparent border-0 p-0 overflow-visible',
                verticalPositionClasses,
                alignPositionClasses,
                resolveDropdownWidthClass(width),
            )}
        >
            <div
                ref={(node) => {
                    menuSurfaceRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                id={menuId}
                role="menu"
                aria-orientation="vertical"
                aria-labelledby={triggerId}
                tabIndex={-1}
                onKeyDown={(e) => {
                    onKeyDown?.(e);
                    if (!e.defaultPrevented && keyboard) {
                        handleMenuKeyDown(e, () => setOpen(false));
                    }
                }}
                className={cn(
                    'vibe-dropdown-items vibe-dropdown-menu flex flex-col gap-0.5 whitespace-normal normal-case tracking-normal font-normal text-left shadow-sm border border-border bg-popover text-popover-foreground focus:outline-none animate-vibe-fade-up',
                    variant === 'compact' ? 'p-0.5' : 'p-1',
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </div>
    );
});
DropdownMenu.displayName = 'DropdownMenu';

export interface DropdownItemProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: 'default' | 'destructive';
    destructive?: boolean;
    href?: string;
    target?: string;
    rel?: string;
    icon?: React.ReactNode;
    shortcut?: string;
}

export const DropdownItem = React.forwardRef<HTMLElement, DropdownItemProps>(function DropdownItem(
    { variant = 'default', destructive = false, disabled, href, target, rel, icon, shortcut, className, onClick, children, ...props },
    forwardedRef,
) {
    const ctx = React.useContext(DropdownContext);
    const isDestructive =
        destructive ||
        variant === 'destructive' ||
        (typeof className === 'string' && (className.includes('text-destructive') || className.includes('destructive')));

    const itemClasses = cn(
        'vibe-dropdown-item flex w-full items-center justify-start gap-2 rounded-md px-3 py-1.5 min-h-9 text-left text-sm font-normal transition-colors cursor-pointer focus:outline-none disabled:opacity-45 disabled:pointer-events-none',
        isDestructive
            ? 'text-destructive hover:bg-destructive/10 hover:text-destructive focus-visible:bg-destructive/10 focus-visible:text-destructive active:bg-destructive/20'
            : 'text-popover-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground',
        disabled && 'opacity-45 pointer-events-none',
        className,
    );

    const wrapLabel = icon !== undefined || shortcut !== undefined || typeof children === 'string' || typeof children === 'number';
    const content = (
        <>
            {icon ? <span className="size-4 shrink-0 text-current flex items-center justify-center">{icon}</span> : null}
            {wrapLabel ? <span className="flex-1 truncate">{children}</span> : children}
            {shortcut ? (
                <span aria-hidden="true" className="ml-auto font-mono text-[11px] text-muted-foreground">
                    {shortcut}
                </span>
            ) : null}
        </>
    );

    if (href) {
        return (
            <a
                ref={(node) => assignRef(forwardedRef, node)}
                href={disabled ? undefined : href}
                target={target}
                rel={rel ?? (target === '_blank' ? 'noopener noreferrer' : undefined)}
                role="menuitem"
                aria-disabled={disabled ? 'true' : undefined}
                tabIndex={-1}
                onClick={(e) => {
                    if (disabled) {
                        e.preventDefault();
                        return;
                    }
                    onClick?.(e as unknown as React.MouseEvent<HTMLButtonElement>);
                    ctx?.setOpen(false);
                }}
                className={itemClasses}
            >
                {content}
            </a>
        );
    }

    return (
        <button
            ref={(node) => assignRef(forwardedRef, node)}
            type="button"
            role="menuitem"
            tabIndex={-1}
            disabled={disabled}
            onClick={(e) => {
                onClick?.(e);
                ctx?.setOpen(false);
            }}
            className={itemClasses}
            {...props}
        >
            {content}
        </button>
    );
});
DropdownItem.displayName = 'DropdownItem';

export const DropdownLabel = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function DropdownLabel({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-dropdown-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none',
                    className,
                )}
                {...props}
            />
        );
    },
);
DropdownLabel.displayName = 'DropdownLabel';

export const DropdownSeparator = React.forwardRef<HTMLHRElement, React.HTMLAttributes<HTMLHRElement>>(
    function DropdownSeparator({ className, ...props }, ref) {
        return (
            <hr
                ref={ref}
                aria-hidden="true"
                className={cn('vibe-dropdown-divider h-px my-1 border-0 bg-border', className)}
                {...props}
            />
        );
    },
);
DropdownSeparator.displayName = 'DropdownSeparator';

interface DropdownSubContextValue {
    subOpen: boolean;
    setSubOpen: React.Dispatch<React.SetStateAction<boolean>>;
    position: 'absolute' | 'tree';
    align: 'left' | 'right';
    width?: DropdownWidth;
    triggerRef: React.RefObject<HTMLButtonElement | null>;
    subMenuId: string;
    pendingSubFocusRef: React.MutableRefObject<boolean>;
}

const DropdownSubContext = React.createContext<DropdownSubContextValue | null>(null);

export interface DropdownSubProps {
    label?: React.ReactNode;
    defaultOpen?: boolean;
    position?: 'absolute' | 'tree';
    align?: 'left' | 'right' | 'default';
    width?: DropdownWidth;
    className?: string;
    children: React.ReactNode;
}

export const DropdownSub = React.forwardRef<HTMLDivElement, DropdownSubProps>(function DropdownSub(
    { label, defaultOpen = false, position = 'absolute', align = 'right', width = '48', className, children },
    forwardedRef,
) {
    const parentCtx = React.useContext(DropdownContext);
    const subMenuId = `vibe-dropdown-sub-${React.useId()}`;
    const [subOpen, setSubOpen] = React.useState(defaultOpen);
    const triggerRef = React.useRef<HTMLButtonElement | null>(null);
    const pendingSubFocusRef = React.useRef(false);
    const resolvedAlign: 'left' | 'right' = align === 'left' ? 'left' : 'right';

    React.useEffect(() => {
        if (parentCtx && !parentCtx.open) {
            pendingSubFocusRef.current = false;
            setSubOpen(defaultOpen);
        }
    }, [parentCtx, defaultOpen]);

    const handleKeyDown = (e: React.KeyboardEvent<HTMLDivElement>) => {
        if (parentCtx && !parentCtx.keyboard) return;
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            e.stopPropagation();
            pendingSubFocusRef.current = true;
            setSubOpen(true);
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            e.stopPropagation();
            pendingSubFocusRef.current = false;
            setSubOpen(false);
            triggerRef.current?.focus();
        } else if (e.key === 'Escape' && subOpen) {
            e.preventDefault();
            e.stopPropagation();
            pendingSubFocusRef.current = false;
            setSubOpen(false);
            triggerRef.current?.focus();
        }
    };

    const hasExplicitTrigger = React.Children.toArray(children).some(
        (child) => React.isValidElement(child) && child.type === DropdownSubTrigger,
    );

    return (
        <DropdownSubContext.Provider
            value={{
                subOpen,
                setSubOpen,
                position,
                align: resolvedAlign,
                width,
                triggerRef,
                subMenuId,
                pendingSubFocusRef,
            }}
        >
            <div ref={forwardedRef} onKeyDown={handleKeyDown} className={cn('vibe-dropdown-sub relative w-full', className)}>
                {hasExplicitTrigger ? (
                    children
                ) : (
                    <>
                        <DropdownSubTrigger>{label}</DropdownSubTrigger>
                        <DropdownSubItems position={position} align={resolvedAlign} width={width}>
                            {children}
                        </DropdownSubItems>
                    </>
                )}
            </div>
        </DropdownSubContext.Provider>
    );
});
DropdownSub.displayName = 'DropdownSub';

export const DropdownSubTrigger = React.forwardRef<HTMLButtonElement, React.ButtonHTMLAttributes<HTMLButtonElement>>(
    function DropdownSubTrigger({ children, className, onClick, ...props }, forwardedRef) {
        const subCtx = React.useContext(DropdownSubContext);
        if (!subCtx) {
            throw new Error('DropdownSubTrigger must be rendered inside <DropdownSub>.');
        }

        return (
            <button
                ref={(node) => {
                    subCtx.triggerRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                type="button"
                role="menuitem"
                aria-haspopup="menu"
                aria-expanded={subCtx.subOpen}
                aria-controls={subCtx.subMenuId}
                tabIndex={-1}
                onClick={(e) => {
                    e.stopPropagation();
                    onClick?.(e);
                    if (!e.defaultPrevented) {
                        subCtx.pendingSubFocusRef.current = false;
                        subCtx.setSubOpen((prev) => !prev);
                    }
                }}
                className={cn(
                    'vibe-dropdown-sub-trigger w-full flex items-center justify-between gap-2 rounded-md px-3 py-1.5 min-h-9 text-left text-sm font-normal text-foreground hover:bg-muted hover:text-foreground focus-visible:bg-muted focus-visible:text-foreground cursor-pointer transition-colors',
                    className,
                )}
                {...props}
            >
                <span className="flex items-center gap-2 min-w-0 truncate">{children}</span>
                <svg
                    className={cn(
                        'size-4 shrink-0 text-muted-foreground transition-transform duration-200',
                        subCtx.subOpen && 'rotate-90',
                    )}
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
DropdownSubTrigger.displayName = 'DropdownSubTrigger';

export interface DropdownSubItemsProps extends React.HTMLAttributes<HTMLDivElement> {
    position?: 'absolute' | 'tree';
    align?: 'left' | 'right' | 'default';
    width?: DropdownWidth;
}

export const DropdownSubItems = React.forwardRef<HTMLDivElement, DropdownSubItemsProps>(function DropdownSubItems(
    { position, align, width, className, children, onKeyDown, ...props },
    forwardedRef,
) {
    const subCtx = React.useContext(DropdownSubContext);
    const parentCtx = React.useContext(DropdownContext);
    const menuRef = React.useRef<HTMLDivElement | null>(null);
    const innerMenuRef = React.useRef<HTMLDivElement | null>(null);
    const [dynamicPos, setDynamicPos] = React.useState<'left' | 'right' | 'below'>('right');

    const resolvedPosition = position ?? subCtx?.position ?? 'absolute';
    const resolvedAlign: 'left' | 'right' =
        align === 'left' ? 'left' : align === 'right' ? 'right' : subCtx?.align ?? 'right';
    const resolvedWidth = width ?? subCtx?.width ?? '48';

    React.useLayoutEffect(() => {
        if (!subCtx?.subOpen || resolvedPosition !== 'absolute') return;
        const menuEl = menuRef.current;
        if (!menuEl) return;

        const baseSide = resolvedAlign === 'left' ? 'left' : 'right';
        setDynamicPos(baseSide);

        const rect = menuEl.getBoundingClientRect();
        if (baseSide === 'right' && rect.right > window.innerWidth) {
            setDynamicPos('left');
            const flippedRect = menuEl.getBoundingClientRect();
            if (flippedRect.left < 0) {
                setDynamicPos('below');
            }
        } else if (baseSide === 'left' && rect.left < 0) {
            setDynamicPos('below');
        }
    }, [subCtx?.subOpen, resolvedPosition, resolvedAlign]);

    React.useEffect(() => {
        if (!subCtx?.subOpen || !subCtx.pendingSubFocusRef.current) return;
        subCtx.pendingSubFocusRef.current = false;
        const items = getOwnMenuItems(innerMenuRef.current);
        items[0]?.focus();
    }, [subCtx?.subOpen, subCtx]);

    React.useLayoutEffect(() => {
        const panel = menuRef.current;
        if (!subCtx?.subOpen || resolvedPosition !== 'absolute' || !panel || !canAnimateElement(parentCtx?.animation)) return;
        panel.style.transformOrigin = dynamicPos === 'left' ? 'right top' : 'left top';
        const ctrl = playManagedMotion(
            panel,
            { opacity: [0.001, 1], scale: [0.95, 1], x: [dynamicPos === 'left' ? 6 : -6, 0] },
            VibeMotion.SPRING.popover,
        );
        return () => ctrl?.stop?.();
    }, [subCtx?.subOpen, resolvedPosition, dynamicPos, parentCtx?.animation]);

    if (!subCtx?.subOpen) return null;

    if (resolvedPosition === 'tree') {
        const treeStyles =
            "[&>*]:relative " +
            "[&>*:before]:content-[''] [&>*:before]:absolute [&>*:before]:top-0 [&>*:before]:-left-3 [&>*:before]:w-3 [&>*:before]:h-1/2 [&>*:before]:border-l [&>*:before]:border-b [&>*:before]:border-border [&>*:before]:rounded-bl-md " +
            "[&>*:first-child:before]:-top-1 [&>*:first-child:before]:h-[calc(50%+0.25rem)] " +
            "[&>*:not(:last-child):after]:content-[''] [&>*:not(:last-child):after]:absolute [&>*:not(:last-child):after]:top-0 [&>*:not(:last-child):after]:-left-3 [&>*:not(:last-child):after]:w-px [&>*:not(:last-child):after]:h-[calc(100%+0.25rem)] [&>*:not(:last-child):after]:bg-border";

        return (
            <div
                ref={(node) => {
                    menuRef.current = node;
                    assignRef(forwardedRef, node);
                }}
                className={cn('vibe-dropdown-sub-items relative w-full mt-1', className)}
            >
                <div
                    ref={innerMenuRef}
                    id={subCtx.subMenuId}
                    role="menu"
                    aria-orientation="vertical"
                    className={cn('pl-3 ml-3 flex flex-col gap-1', treeStyles)}
                    onKeyDown={(e) => {
                        onKeyDown?.(e);
                        if (e.defaultPrevented || e.key === 'ArrowLeft' || e.key === 'Escape') return;
                        handleMenuKeyDown(e, () => {
                            subCtx.setSubOpen(false);
                            parentCtx?.setOpen(false);
                        });
                    }}
                    {...props}
                >
                    {children}
                </div>
            </div>
        );
    }

    const posClasses =
        dynamicPos === 'left'
            ? 'absolute top-0 right-full mr-1 z-50'
            : dynamicPos === 'below'
              ? 'absolute top-0 left-0 mt-10 z-50'
              : 'absolute top-0 left-full ml-1 z-50';

    return (
        <div
            ref={(node) => {
                menuRef.current = node;
                assignRef(forwardedRef, node);
            }}
            onKeyDown={(e) => {
                onKeyDown?.(e);
                if (e.defaultPrevented || e.key === 'ArrowLeft' || e.key === 'Escape') return;
                handleMenuKeyDown(e, () => {
                    subCtx.setSubOpen(false);
                    parentCtx?.setOpen(false);
                });
            }}
            className={cn(
                'vibe-dropdown-sub-items vibe-dropdown-sub-menu shadow-lg animate-vibe-fade-up',
                posClasses,
                resolveDropdownWidthClass(resolvedWidth) ?? 'w-48',
                className,
            )}
            {...props}
        >
            <div
                ref={innerMenuRef}
                id={subCtx.subMenuId}
                className="vibe-dropdown-sub-surface flex flex-col gap-0.5 shadow-sm p-1 bg-popover text-popover-foreground border border-border"
                role="menu"
                aria-orientation="vertical"
            >
                {children}
            </div>
        </div>
    );
});
DropdownSubItems.displayName = 'DropdownSubItems';

