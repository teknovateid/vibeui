import * as React from 'react';
import { useFloatingPosition } from '../hooks/useFloatingPosition';
import { cn } from '../lib/cn';

export interface DropdownContextValue {
    open: boolean;
    setOpen: (next: boolean) => void;
    triggerId: string;
    menuId: string;
    popoverRef: React.RefObject<HTMLDivElement | null>;
    triggerRef: React.RefObject<HTMLElement | null>;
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
    const triggerRef = React.useRef<HTMLElement | null>(null);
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
            const target = e.target as Node | null;
            if (!target) return;
            const insideRoot = rootRef.current?.contains(target) ?? false;
            const insidePopover = popoverRef.current?.contains(target) ?? false;
            if (!insideRoot && !insidePopover) {
                setOpen(false);
            }
        };
        const onKey = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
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
    }, [open, setOpen, triggerId]);

    return (
        <DropdownContext.Provider value={{ open, setOpen, triggerId, menuId, popoverRef, triggerRef }}>
            <div ref={rootRef} className={cn('vibe-dropdown relative inline-block text-left', className)}>
                {children}
            </div>
        </DropdownContext.Provider>
    );
}

export interface DropdownTriggerProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    asChild?: boolean;
}

export function DropdownTrigger({
    children,
    className,
    asChild = false,
    onClick,
    onKeyDown,
    ...props
}: DropdownTriggerProps) {
    const { open, setOpen, triggerId, menuId, triggerRef } = useDropdownContext();

    const handleTriggerClick = (e: React.MouseEvent<HTMLButtonElement>) => {
        onClick?.(e);
        if (!e.defaultPrevented) {
            setOpen(!open);
        }
    };

    const handleTriggerKeyDown = (e: React.KeyboardEvent<HTMLButtonElement>) => {
        onKeyDown?.(e);
        if (e.defaultPrevented) return;
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            setOpen(true);
        }
    };

    if (asChild && React.isValidElement<Record<string, unknown>>(children)) {
        const childProps = children.props;
        return React.cloneElement(children, {
            id: (childProps.id as string | undefined) ?? triggerId,
            ref: (node: HTMLElement | null) => {
                triggerRef.current = node;
            },
            'aria-haspopup': 'menu',
            'aria-expanded': open,
            'aria-controls': menuId,
            onClick: (e: React.MouseEvent<HTMLElement>) => {
                (childProps.onClick as ((ev: React.MouseEvent<HTMLElement>) => void) | undefined)?.(e);
                if (!e.defaultPrevented) setOpen(!open);
            },
            onKeyDown: (e: React.KeyboardEvent<HTMLElement>) => {
                (childProps.onKeyDown as ((ev: React.KeyboardEvent<HTMLElement>) => void) | undefined)?.(e);
                if (!e.defaultPrevented && e.key === 'ArrowDown') {
                    e.preventDefault();
                    setOpen(true);
                }
            },
            className: cn('vibe-dropdown-trigger cursor-pointer', childProps.className as string | undefined, className),
        });
    }

    return (
        <button
            ref={(node) => {
                triggerRef.current = node;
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
}

export type DropdownMenuVariant = 'default' | 'compact';
export type DropdownAlign = 'start' | 'end' | 'left' | 'right' | 'center' | 'top' | 'top-start' | 'top-end';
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
    const items = Array.from(
        event.currentTarget.querySelectorAll<HTMLButtonElement | HTMLAnchorElement>(
            '[role="menuitem"]:not([disabled]):not([aria-disabled="true"])',
        ),
    ).filter((el) => el.offsetParent !== null || el.closest('[role="menu"]') === event.currentTarget);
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
    placement,
    width,
    variant = 'default',
    className,
    children,
    onKeyDown,
    ...props
}: DropdownMenuProps) {
    const { open, triggerId, menuId, popoverRef, triggerRef, setOpen } = useDropdownContext();

    const resolvedAlign: 'start' | 'end' | 'center' =
        align === 'end' || align === 'right' || align === 'top-end'
            ? 'end'
            : align === 'center'
              ? 'center'
              : 'start';

    const resolvedPlacement: 'auto' | 'top' | 'bottom' =
        placement ?? (align === 'top' || align === 'top-start' || align === 'top-end' ? 'top' : 'auto');

    const { flippedUp } = useFloatingPosition({
        open,
        anchorRef: triggerRef,
        floatingRef: popoverRef,
        align: resolvedAlign,
        placement: resolvedPlacement,
        gap: 6,
    });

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
                'vibe-dropdown-menu-panel absolute z-50 min-w-48 shadow-lg',
                verticalPositionClasses,
                alignPositionClasses,
                resolveDropdownWidthClass(width),
            )}
        >
            <div
                id={menuId}
                role="menu"
                aria-orientation="vertical"
                aria-labelledby={triggerId}
                tabIndex={-1}
                onKeyDown={(e) => {
                    onKeyDown?.(e);
                    if (!e.defaultPrevented) {
                        handleMenuKeyDown(e, () => setOpen(false));
                    }
                }}
                className={cn(
                    'vibe-dropdown-items vibe-dropdown-menu flex flex-col gap-0.5 whitespace-normal normal-case tracking-normal font-normal text-left shadow-sm border border-border bg-popover text-popover-foreground focus:outline-none animate-vibe-fade-up',
                    variant === 'compact' ? 'p-1' : 'p-1',
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </div>
    );
}

export interface DropdownItemProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: 'default' | 'destructive';
    destructive?: boolean;
    href?: string;
    target?: string;
    rel?: string;
    icon?: React.ReactNode;
    shortcut?: string;
}

export function DropdownItem({
    variant = 'default',
    destructive = false,
    href,
    target,
    rel,
    icon,
    shortcut,
    className,
    onClick,
    children,
    ...props
}: DropdownItemProps) {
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
                href={href}
                target={target}
                rel={rel ?? (target === '_blank' ? 'noopener noreferrer' : undefined)}
                role="menuitem"
                tabIndex={-1}
                onClick={(e) => {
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
            type="button"
            role="menuitem"
            tabIndex={-1}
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
}

export function DropdownLabel({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return (
        <div
            className={cn(
                'vibe-dropdown-label px-3 py-1.5 text-xs font-semibold text-muted-foreground uppercase tracking-wider select-none',
                className,
            )}
            {...props}
        />
    );
}

export function DropdownSeparator({ className }: { className?: string }) {
    return <hr aria-hidden="true" className={cn('vibe-dropdown-divider h-px my-1 border-0 bg-border', className)} />;
}

interface DropdownSubContextValue {
    subOpen: boolean;
    setSubOpen: React.Dispatch<React.SetStateAction<boolean>>;
    position: 'absolute' | 'tree';
    align: 'left' | 'right';
    width?: DropdownWidth;
    triggerRef: React.RefObject<HTMLButtonElement | null>;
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

export function DropdownSub({
    label,
    defaultOpen = false,
    position = 'absolute',
    align = 'right',
    width = '48',
    className,
    children,
}: DropdownSubProps) {
    const parentCtx = React.useContext(DropdownContext);
    const [subOpen, setSubOpen] = React.useState(defaultOpen);
    const triggerRef = React.useRef<HTMLButtonElement | null>(null);
    const resolvedAlign: 'left' | 'right' = align === 'left' ? 'left' : 'right';

    React.useEffect(() => {
        if (parentCtx && !parentCtx.open) {
            setSubOpen(defaultOpen);
        }
    }, [parentCtx, defaultOpen]);

    const handleKeyDown = (e: React.KeyboardEvent<HTMLDivElement>) => {
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            e.stopPropagation();
            setSubOpen(true);
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            e.stopPropagation();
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
            }}
        >
            <div onKeyDown={handleKeyDown} className={cn('vibe-dropdown-sub relative w-full', className)}>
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
}

export function DropdownSubTrigger({
    children,
    className,
    onClick,
    ...props
}: React.ButtonHTMLAttributes<HTMLButtonElement>) {
    const subCtx = React.useContext(DropdownSubContext);
    if (!subCtx) {
        throw new Error('DropdownSubTrigger must be rendered inside <DropdownSub>.');
    }

    return (
        <button
            ref={subCtx.triggerRef}
            type="button"
            role="menuitem"
            aria-haspopup="menu"
            aria-expanded={subCtx.subOpen}
            tabIndex={-1}
            onClick={(e) => {
                e.stopPropagation();
                onClick?.(e);
                if (!e.defaultPrevented) {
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
}

export interface DropdownSubItemsProps extends React.HTMLAttributes<HTMLDivElement> {
    position?: 'absolute' | 'tree';
    align?: 'left' | 'right' | 'default';
    width?: DropdownWidth;
}

export function DropdownSubItems({
    position,
    align,
    width,
    className,
    children,
    ...props
}: DropdownSubItemsProps) {
    const subCtx = React.useContext(DropdownSubContext);
    const parentCtx = React.useContext(DropdownContext);
    const menuRef = React.useRef<HTMLDivElement | null>(null);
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

    if (!subCtx?.subOpen) return null;

    if (resolvedPosition === 'tree') {
        const treeStyles =
            "[&>*]:relative " +
            "[&>*:before]:content-[''] [&>*:before]:absolute [&>*:before]:top-0 [&>*:before]:-left-3 [&>*:before]:w-3 [&>*:before]:h-1/2 [&>*:before]:border-l [&>*:before]:border-b [&>*:before]:border-border [&>*:before]:rounded-bl-md " +
            "[&>*:first-child:before]:-top-1 [&>*:first-child:before]:h-[calc(50%+0.25rem)] " +
            "[&>*:not(:last-child):after]:content-[''] [&>*:not(:last-child):after]:absolute [&>*:not(:last-child):after]:top-0 [&>*:not(:last-child):after]:-left-3 [&>*:not(:last-child):after]:w-px [&>*:not(:last-child):after]:h-[calc(100%+0.25rem)] [&>*:not(:last-child):after]:bg-border";

        return (
            <div ref={menuRef} className={cn('vibe-dropdown-sub-items relative w-full mt-1', className)}>
                <div
                    role="menu"
                    aria-orientation="vertical"
                    className={cn('pl-3 ml-3 flex flex-col gap-1', treeStyles)}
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
            ref={menuRef}
            onKeyDown={(e) => {
                if (e.key === 'ArrowLeft') return;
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
                className="vibe-dropdown-sub-surface flex flex-col gap-0.5 shadow-sm p-1 bg-popover text-popover-foreground border border-border"
                role="menu"
                aria-orientation="vertical"
            >
                {children}
            </div>
        </div>
    );
}

