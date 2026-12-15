import * as React from 'react';
import { cn } from '../lib/cn';

export type NavVariant = 'sidebar' | 'primary' | 'subtle' | 'line';
export type NavDensity = 'compact' | 'default' | 'relaxed';
export type NavBadgeColor =
    | 'vibe'
    | 'secondary'
    | 'primary'
    | 'success'
    | 'green'
    | 'info'
    | 'blue'
    | 'warning'
    | 'yellow'
    | 'destructive'
    | 'danger'
    | 'red';

export interface PinnedNavEntry {
    id: string;
    label: string;
    href?: string;
    icon?: React.ReactNode;
    active?: boolean;
}

interface NavContextValue {
    variant: NavVariant;
    density: NavDensity;
    indicator: boolean;
    pinnable: boolean;
    maxPin?: number;
    inGroup: boolean;
    pinLabel: string;
    unpinLabel: string;
    pinnedIds: string[];
    togglePin: (entry: PinnedNavEntry) => void;
    pinnedEntries: PinnedNavEntry[];
}

const NavContext = React.createContext<NavContextValue>({
    variant: 'sidebar',
    density: 'default',
    indicator: false,
    pinnable: false,
    maxPin: undefined,
    inGroup: false,
    pinLabel: 'Pin',
    unpinLabel: 'Unpin',
    pinnedIds: [],
    togglePin: () => {},
    pinnedEntries: [],
});

function getNodeText(node: React.ReactNode): string {
    if (typeof node === 'string' || typeof node === 'number') return String(node);
    if (Array.isArray(node)) return node.map(getNodeText).join('');
    if (React.isValidElement<{ children?: React.ReactNode }>(node)) {
        return getNodeText(node.props.children);
    }
    return '';
}

function useNavMotionReady(): boolean {
    const [ready, setReady] = React.useState(false);
    React.useEffect(() => {
        setReady(true);
    }, []);
    return ready;
}

interface NavChevronProps {
    open: boolean;
    ready: boolean;
    className?: string;
    strokeWidth?: number;
}

function NavChevron({ open, ready, className, strokeWidth = 1.5 }: NavChevronProps) {
    return (
        <svg
            className={cn('vibe-nav-chevron shrink-0', ready && 'is-ready', !open && '-rotate-90', className)}
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth={strokeWidth}
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
        >
            <path d="M19 9l-7 6-7-6" />
        </svg>
    );
}

interface NavCollapsibleProps {
    id: string;
    open: boolean;
    ready: boolean;
    className?: string;
    children?: React.ReactNode;
}

function NavCollapsible({ id, open, ready, className, children }: NavCollapsibleProps) {
    return (
        <div
            id={id}
            aria-hidden={!open}
            inert={!open ? true : undefined}
            className={cn('vibe-nav-collapsible', open && 'is-open', ready && 'is-ready')}
        >
            <div className="vibe-nav-collapsible-inner">
                <div className={cn('vibe-nav-collapsible-content', className)}>{children}</div>
            </div>
        </div>
    );
}

export interface NavProps extends React.HTMLAttributes<HTMLElement> {
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
    pinnable?: boolean;
    maxPin?: number;
    storageKey?: string;
    pinLabel?: string;
    unpinLabel?: string;
}

export const Nav = React.forwardRef<HTMLElement, NavProps>(function Nav(
    {
        variant = 'sidebar',
        density = 'default',
        indicator = false,
        pinnable = false,
        maxPin,
        storageKey = 'vibe-nav-pinned',
        pinLabel = 'Pin',
        unpinLabel = 'Unpin',
        className,
        children,
        ...props
    },
    ref,
) {
    const [pinnedEntries, setPinnedEntries] = React.useState<PinnedNavEntry[]>(() => {
        if (!pinnable || typeof window === 'undefined') return [];
        try {
            const raw = window.localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    });

    const togglePin = React.useCallback(
        (entry: PinnedNavEntry) => {
            setPinnedEntries((prev) => {
                const exists = prev.some((p) => p.id === entry.id);
                let next: PinnedNavEntry[];
                if (exists) {
                    next = prev.filter((p) => p.id !== entry.id);
                } else {
                    if (maxPin !== undefined && prev.length >= maxPin) return prev;
                    next = [...prev, { id: entry.id, label: entry.label, href: entry.href, active: entry.active }];
                }
                if (typeof window !== 'undefined') {
                    try {
                        window.localStorage.setItem(storageKey, JSON.stringify(next));
                    } catch {
                        // ignore storage quota errors
                    }
                }
                return next;
            });
        },
        [maxPin, storageKey],
    );

    const pinnedIds = React.useMemo(() => pinnedEntries.map((p) => p.id), [pinnedEntries]);

    return (
        <NavContext.Provider
            value={{
                variant,
                density,
                indicator,
                pinnable,
                maxPin,
                inGroup: false,
                pinLabel,
                unpinLabel,
                pinnedIds,
                togglePin,
                pinnedEntries,
            }}
        >
            <nav
                ref={ref}
                aria-label={props['aria-label'] ?? (props['aria-labelledby'] ? undefined : 'Navigation')}
                className={cn(
                    'vibe-nav flex flex-col gap-1 w-full',
                    variant && `vibe-nav-variant-${variant}`,
                    `vibe-nav-density-${density}`,
                    indicator && 'vibe-nav-indicator',
                    className,
                )}
                {...props}
            >
                {children}
            </nav>
        </NavContext.Provider>
    );
});

Nav.displayName = 'Nav';

export interface NavLabelProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title' | 'onToggle'> {
    collapsible?: boolean;
    defaultOpen?: boolean;
    open?: boolean;
    onToggle?: (open: boolean) => void;
    children?: React.ReactNode;
    title?: string;
}

export const NavLabel = React.forwardRef<HTMLDivElement, NavLabelProps>(function NavLabel(
    {
        collapsible = false,
        defaultOpen = true,
        open: controlledOpen,
        onToggle,
        className,
        children,
        title,
        ...props
    },
    ref,
) {
    const contentId = React.useId();
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(defaultOpen);
    const isOpen = controlledOpen !== undefined ? controlledOpen : uncontrolledOpen;
    const ready = useNavMotionReady();

    if (!collapsible) {
        return (
            <div
                ref={ref}
                className={cn(
                    'px-2.5 pt-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground first:pt-1',
                    className,
                )}
                {...props}
            >
                {title ?? children}
            </div>
        );
    }

    const handleClick = () => {
        const next = !isOpen;
        if (controlledOpen === undefined) {
            setUncontrolledOpen(next);
        }
        onToggle?.(next);
    };

    return (
        <div ref={ref} className={cn('vibe-nav-label w-full flex flex-col pt-2 first:pt-0', className)} {...props}>
            <button
                type="button"
                aria-expanded={isOpen}
                aria-controls={title && children ? contentId : undefined}
                onClick={handleClick}
                className="flex items-center gap-2 w-full py-1.5 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors group/nav-label cursor-pointer select-none"
            >
                <NavChevron open={isOpen} ready={ready} className="size-3" strokeWidth={1.75} />
                <span className="truncate">{title ?? children}</span>
            </button>
            {title && children ? (
                <NavCollapsible id={contentId} open={isOpen} ready={ready} className="flex flex-col gap-1 pt-0.5 pb-1">
                    {children}
                </NavCollapsible>
            ) : null}
        </div>
    );
});

NavLabel.displayName = 'NavLabel';

export interface NavGroupProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title: React.ReactNode;
    icon?: React.ReactNode;
    active?: boolean;
    defaultOpen?: boolean;
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
    children: React.ReactNode;
}

export const NavGroup = React.forwardRef<HTMLDivElement, NavGroupProps>(function NavGroup(
    {
        title,
        icon,
        active = false,
        defaultOpen = false,
        open: controlledOpen,
        onOpenChange,
        variant: propVariant,
        density: propDensity,
        indicator: propIndicator,
        children,
        className,
        ...props
    },
    ref,
) {
    const contentId = React.useId();
    const [uncontrolledOpen, setUncontrolledOpen] = React.useState(defaultOpen || active);
    const open = controlledOpen !== undefined ? controlledOpen : uncontrolledOpen;
    const ready = useNavMotionReady();
    const toggleOpen = () => {
        const next = !open;
        if (controlledOpen === undefined) {
            setUncontrolledOpen(next);
        }
        onOpenChange?.(next);
    };
    const parentCtx = React.useContext(NavContext);
    const variant = propVariant ?? parentCtx.variant;
    const density = propDensity ?? parentCtx.density;
    const indicator = propIndicator ?? parentCtx.indicator;
    const hasIndicator = indicator || variant === 'line';
    const pad =
        density === 'compact'
            ? 'min-h-8 px-2.5 py-1 text-xs'
            : density === 'relaxed'
              ? 'min-h-11 sm:min-h-10 px-4 sm:px-3.5 py-2.5 text-sm'
              : 'min-h-10 sm:min-h-9 px-3.5 sm:px-3 py-2 text-sm';

    const activeGroupCls: Record<NavVariant, string> = {
        sidebar: 'bg-[var(--nav-active-bg)] text-[var(--nav-active-fg)] font-semibold',
        primary: 'bg-primary text-primary-foreground font-semibold shadow-xs',
        subtle: 'bg-muted text-foreground font-semibold',
        line: 'bg-transparent text-foreground font-semibold',
    };

    const inactiveGroupCls: Record<NavVariant, string> = {
        sidebar: 'text-muted-foreground hover:bg-[var(--nav-hover-bg)] hover:text-[var(--nav-hover-fg)]',
        primary: 'text-muted-foreground hover:bg-primary/10 hover:text-primary',
        subtle: 'text-muted-foreground hover:bg-muted/80 hover:text-foreground',
        line: 'text-muted-foreground hover:bg-[var(--nav-hover-bg)] hover:text-[var(--nav-hover-fg)]',
    };

    return (
        <div
            ref={ref}
            className={cn('vibe-nav-group vibe-nav-type-group w-full flex flex-col', active && 'vibe-nav-group-active', className)}
            {...props}
        >
            <button
                type="button"
                aria-expanded={open}
                aria-controls={contentId}
                onClick={toggleOpen}
                className={cn(
                    'vibe-nav-group-trigger group/nav-item flex w-full items-center justify-between gap-2 rounded-lg font-medium relative overflow-hidden cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors',
                    pad,
                    active
                        ? cn(
                              'vibe-nav-item-active',
                              activeGroupCls[variant],
                              hasIndicator &&
                                  'before:absolute before:left-0 before:top-1.5 before:bottom-1.5 before:w-1 before:rounded-r-sm before:bg-[var(--nav-indicator)]',
                          )
                        : inactiveGroupCls[variant],
                )}
            >
                <span className="flex items-center gap-3 min-w-0">
                    {icon ? <span aria-hidden="true" className={cn('vibe-nav-pin-icon w-5 h-5 flex items-center justify-center shrink-0', active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground')}>{icon}</span> : null}
                    <span className="truncate">{title}</span>
                </span>
                <NavChevron
                    open={open}
                    ready={ready}
                    className={cn('size-3.5', active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground')}
                />
            </button>
            <NavContext.Provider value={{ ...parentCtx, variant, density, indicator, inGroup: true }}>
                <NavCollapsible id={contentId} open={open} ready={ready} className="vibe-nav-group-content flex flex-col gap-1 pt-1">
                    {children}
                </NavCollapsible>
            </NavContext.Provider>
        </div>
    );
});

NavGroup.displayName = 'NavGroup';

const NAV_BADGE_COLORS: Record<NavBadgeColor, string> = {
    vibe: 'bg-secondary text-secondary-foreground',
    secondary: 'bg-secondary text-secondary-foreground',
    primary: 'bg-primary/15 text-primary border border-primary/20',
    success: 'bg-success/15 text-success border border-success/20',
    green: 'bg-success/15 text-success border border-success/20',
    info: 'bg-info/15 text-info border border-info/20',
    blue: 'bg-info/15 text-info border border-info/20',
    warning: 'bg-warning/15 text-warning border border-warning/20',
    yellow: 'bg-warning/15 text-warning border border-warning/20',
    destructive: 'bg-destructive/15 text-destructive border border-destructive/20',
    danger: 'bg-destructive/15 text-destructive border border-destructive/20',
    red: 'bg-destructive/15 text-destructive border border-destructive/20',
};

export interface NavItemProps extends React.AnchorHTMLAttributes<HTMLAnchorElement> {
    active?: boolean;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    badgeColor?: NavBadgeColor;
    variant?: NavVariant;
    density?: NavDensity;
    indicator?: boolean;
    pinnable?: boolean;
    pinId?: string;
    renderLink?: (props: {
        href?: string;
        className: string;
        children: React.ReactNode;
        'aria-current'?: 'page';
    }) => React.ReactNode;
}

const NavPinnedSectionContext = React.createContext(false);

export const NavItem = React.forwardRef<HTMLAnchorElement, NavItemProps>(function NavItem(
    {
        href,
        active = false,
        icon,
        badge,
        badgeColor = 'vibe',
        variant: propVariant,
        density: propDensity,
        indicator: propIndicator,
        pinnable: itemPinnable,
        pinId,
        renderLink,
        className,
        children,
        ...props
    },
    ref,
) {
    const ctx = React.useContext(NavContext);
    const inPinnedSection = React.useContext(NavPinnedSectionContext);
    const variant = propVariant ?? ctx.variant;
    const density = propDensity ?? ctx.density;
    const indicator = propIndicator ?? ctx.indicator;
    const {
        pinnable: navPinnable,
        inGroup,
        pinLabel,
        unpinLabel,
        pinnedIds,
        togglePin,
    } = ctx;
    const pad =
        density === 'compact'
            ? 'min-h-8 px-2.5 py-1 text-xs'
            : density === 'relaxed'
              ? 'min-h-11 sm:min-h-10 px-4 sm:px-3.5 py-2.5 text-sm'
              : 'min-h-10 sm:min-h-9 px-3.5 sm:px-3 py-2 text-sm';

    const hasIndicator = indicator || variant === 'line';
    const showPin = Boolean(itemPinnable !== undefined ? itemPinnable : navPinnable && !inGroup);
    const labelText = getNodeText(children).trim();
    const resolvedPinId = pinId ?? href ?? labelText;
    const isPinned = resolvedPinId ? pinnedIds.includes(resolvedPinId) : false;

    const activeClasses: Record<NavVariant, string> = {
        sidebar: 'bg-[var(--nav-active-bg)] text-[var(--nav-active-fg)] font-semibold',
        primary: 'bg-primary text-primary-foreground font-semibold shadow-xs',
        subtle: 'bg-muted text-foreground font-semibold',
        line: 'bg-transparent text-foreground font-semibold',
    };

    const inactiveClasses: Record<NavVariant, string> = {
        sidebar: 'text-muted-foreground hover:bg-[var(--nav-hover-bg)] hover:text-[var(--nav-hover-fg)]',
        primary: 'text-muted-foreground hover:bg-primary/10 hover:text-primary',
        subtle: 'text-muted-foreground hover:bg-muted/80 hover:text-foreground',
        line: 'text-muted-foreground hover:bg-[var(--nav-hover-bg)] hover:text-[var(--nav-hover-fg)]',
    };

    const isPinnableRow = Boolean(showPin && resolvedPinId);
    const pillClass = cn(
        'vibe-nav-item vibe-nav-type-item group/nav-item relative flex items-center rounded-lg transition-colors font-medium w-full',
        isPinnableRow
            ? 'gap-2 has-[>a:focus-visible]:outline-none has-[>a:focus-visible]:ring-2 has-[>a:focus-visible]:ring-ring'
            : 'gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
        `vibe-nav-variant-${variant}`,
        `vibe-nav-density-${density}`,
        hasIndicator && 'vibe-nav-indicator',
        pad,
        active
            ? cn(
                  'vibe-nav-item-active font-semibold',
                  activeClasses[variant],
                  hasIndicator &&
                      'before:content-[""] before:absolute before:left-0 before:top-1.5 before:bottom-1.5 before:w-1 before:rounded-r-sm before:bg-[var(--nav-indicator)]',
              )
            : inactiveClasses[variant],
        className,
    );
    const linkClass = isPinnableRow
        ? 'flex-1 min-w-0 flex items-center gap-3 text-inherit cursor-pointer focus-visible:outline-none after:content-[""] after:absolute after:inset-0 after:rounded-[inherit]'
        : pillClass;

    const content = (
        <>
            {icon ? <span aria-hidden="true" className={cn('vibe-nav-pin-icon shrink-0 flex items-center justify-center w-5 h-5', active ? 'text-current' : 'text-muted-foreground group-hover/nav-item:text-foreground')}>{icon}</span> : null}
            <span className="flex-1 min-w-0 truncate">{children}</span>
            {badge ? (
                <span className="ml-auto flex items-center gap-2 shrink-0">
                    <span
                        className={cn(
                            'inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-semibold rounded-sm leading-none',
                            NAV_BADGE_COLORS[badgeColor] ?? NAV_BADGE_COLORS.vibe,
                        )}
                    >
                        {badge}
                    </span>
                </span>
            ) : null}
        </>
    );

    const linkElement = renderLink ? (
        <>
            {renderLink({
                href,
                className: linkClass,
                children: content,
                'aria-current': active ? 'page' : undefined,
            })}
        </>
    ) : (
        <a ref={ref} href={href ?? '#'} aria-current={active ? 'page' : undefined} className={linkClass} {...props}>
            {content}
        </a>
    );

    if (isPinnableRow) {
        const pinActionText = isPinned ? `${unpinLabel} ${labelText || resolvedPinId}` : `${pinLabel} ${labelText || resolvedPinId}`;
        return (
            <div className={pillClass}>
                {linkElement}
                <button
                    type="button"
                    onClick={() => {
                        togglePin({
                            id: resolvedPinId,
                            label: labelText || resolvedPinId,
                            href,
                            active,
                        });
                    }}
                    aria-pressed={isPinned}
                    aria-label={pinActionText}
                    title={isPinned ? unpinLabel : pinLabel}
                    className={cn(
                        'vibe-nav-pin-btn group/pin relative z-10 -my-0.5 shrink-0 inline-flex size-6 items-center justify-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-all cursor-pointer',
                        active && variant === 'primary'
                            ? 'text-primary-foreground/80 hover:text-primary-foreground hover:bg-primary-foreground/15'
                            : 'hover:bg-muted text-muted-foreground hover:text-foreground',
                        isPinned && !inPinnedSection
                            ? cn('is-pinned opacity-100', !(active && variant === 'primary') && 'text-foreground')
                            : 'opacity-100 lg:opacity-0 lg:group-hover/nav-item:opacity-100 focus-visible:opacity-100',
                    )}
                >
                    {isPinned ? (
                        <>
                            {!inPinnedSection ? (
                                <svg
                                    className="size-3 pointer-events-none block group-hover/nav-item:hidden group-focus-visible/pin:hidden"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                    aria-hidden="true"
                                >
                                    <path d="M19.184 7.805l-2.965-2.967C14.192 2.809 13.18 1.795 12.09 2.035c-1.088.24-1.581 1.586-2.568 4.28L8.854 8.138c-.263.718-.395 1.077-.632 1.355a2.5 2.5 0 0 1-.36.331c-.296.213-.664.315-1.4.518-1.661.458-2.492.687-2.804 1.23-.136.235-.206.502-.204.773.004.627.613 1.236 1.83 2.455l1.415 1.416-4.476 4.48a.75.75 0 1 0 1.079 1.08l4.476-4.48 1.466 1.467c1.225 1.227 1.838 1.84 2.469 1.841.266 0 .527-.069.758-.201.548-.312.778-1.149 1.238-2.821.202-.735.304-1.103.516-1.399.093-.13.201-.248.322-.352.275-.239.632-.373 1.345-.641l1.844-.693c2.664-1.001 3.996-1.501 4.23-2.587.235-1.085-.77-2.092-2.783-4.106Z" />
                                </svg>
                            ) : null}
                            <svg
                                className={cn(
                                    'size-3 pointer-events-none',
                                    inPinnedSection
                                        ? 'block'
                                        : 'hidden group-hover/nav-item:block group-focus-visible/pin:block',
                                )}
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth={1.5}
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z" />
                                <path d="M4 4l16 16" />
                            </svg>
                        </>
                    ) : (
                        <svg
                            className="size-3 pointer-events-none"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth={1.5}
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2 22l4.653-4.658M19.072 8.036L15.99 4.95C13.882 2.84 12.829 1.786 11.697 2.036c-1.131.25-1.644 1.65-2.67 4.45L8.332 8.382c-.273.746-.41 1.12-.656 1.408a2.5 2.5 0 0 1-.374.345c-.308.222-.69.327-1.457.538-1.726.476-2.589.714-2.914 1.279a1.5 1.5 0 0 0-.212.803c.004.652.637 1.286 1.903 2.553l4.117 4.12c1.274 1.276 1.911 1.914 2.567 1.915a1.5 1.5 0 0 0 .788-.208c.57-.325.809-1.195 1.288-2.934.21-.764.315-1.147.536-1.455.097-.134.209-.257.334-.366.286-.248.657-.387 1.399-.666l1.917-.72c2.77-1.04 4.154-1.56 4.398-2.69.244-1.128-.802-2.175-2.894-4.269Z" />
                        </svg>
                    )}
                </button>
            </div>
        );
    }

    return linkElement;
});

NavItem.displayName = 'NavItem';

export interface NavPinnedProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    defaultOpen?: boolean;
    items?: PinnedNavEntry[];
    onItemSelect?: (entry: PinnedNavEntry) => void;
    resolveEntry?: (entry: PinnedNavEntry) => PinnedNavEntry;
    renderLink?: NavItemProps['renderLink'];
}

export const NavPinned = React.forwardRef<HTMLDivElement, NavPinnedProps>(function NavPinned(
    {
        title = 'Pinned',
        defaultOpen = true,
        items,
        onItemSelect,
        resolveEntry,
        renderLink,
        className,
        children,
        ...props
    },
    ref,
) {
    const contentId = React.useId();
    const ctx = React.useContext(NavContext);
    const [open, setOpen] = React.useState(defaultOpen);
    const ready = useNavMotionReady();
    const rawEntries = items ?? ctx.pinnedEntries;
    const entries = React.useMemo(
        () => (resolveEntry ? rawEntries.map((entry) => resolveEntry(entry)) : rawEntries),
        [rawEntries, resolveEntry],
    );

    if (entries.length === 0 && !children) return null;

    return (
        <div ref={ref} className={cn('vibe-nav-pinned vibe-nav-pinned-container w-full flex flex-col', className)} {...props}>
            <button
                type="button"
                aria-expanded={open}
                aria-controls={contentId}
                onClick={() => setOpen((o) => !o)}
                className="flex items-center justify-between gap-2 w-full py-1.5 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors group/nav-label cursor-pointer select-none"
            >
                <span className="flex items-center gap-2 min-w-0">
                    <NavChevron open={open} ready={ready} className="size-3" strokeWidth={1.75} />
                    <span className="truncate">{title}</span>
                </span>
                {ctx.maxPin ? (
                    <span className="font-normal normal-case tracking-normal text-muted-foreground mr-2 tabular-nums">
                        {entries.length} / {ctx.maxPin}
                    </span>
                ) : null}
            </button>
            <NavPinnedSectionContext.Provider value={true}>
                <NavCollapsible id={contentId} open={open} ready={ready} className="vibe-nav-pinned-items flex flex-col gap-1 pt-0.5 pb-1">
                    {children ??
                        entries.map((entry) => (
                            <NavItem
                                key={entry.id}
                                href={entry.href}
                                active={entry.active}
                                icon={entry.icon}
                                pinnable={ctx.pinnable}
                                pinId={entry.id}
                                renderLink={renderLink}
                                onClick={(e) => {
                                    if (onItemSelect) {
                                        e.preventDefault();
                                        onItemSelect(entry);
                                    }
                                }}
                            >
                                {entry.label}
                            </NavItem>
                        ))}
                </NavCollapsible>
            </NavPinnedSectionContext.Provider>
        </div>
    );
});

NavPinned.displayName = 'NavPinned';

export interface NavHistoryEntry {
    url: string;
    title: string;
}

export interface NavHistoryProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title' | 'onSelect'> {
    title?: React.ReactNode;
    defaultOpen?: boolean;
    limit?: number;
    storageKey?: string;
    items?: NavHistoryEntry[];
    currentUrl?: string;
    onClear?: () => void;
    onRemoveItem?: (entry: NavHistoryEntry) => void;
    onSelect?: (entry: NavHistoryEntry) => void;
}

export const NavHistory = React.forwardRef<HTMLDivElement, NavHistoryProps>(function NavHistory(
    {
        title = 'Recent',
        defaultOpen = true,
        limit = 10,
        storageKey = 'vibe-page-history',
        items: itemsProp,
        currentUrl,
        onClear,
        onRemoveItem,
        onSelect,
        className,
        ...props
    },
    ref,
) {
    const contentId = React.useId();
    const [open, setOpen] = React.useState(defaultOpen);
    const ready = useNavMotionReady();
    const [stored, setStored] = React.useState<NavHistoryEntry[]>(() => {
        if (itemsProp) return itemsProp;
        if (typeof window === 'undefined') return [];
        try {
            const raw = window.localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed.slice(0, limit) : [];
        } catch {
            return [];
        }
    });

    React.useEffect(() => {
        if (itemsProp || typeof window === 'undefined') return;
        const onStorage = (e: StorageEvent) => {
            if (e.key !== storageKey) return;
            try {
                const parsed = e.newValue ? JSON.parse(e.newValue) : [];
                setStored(Array.isArray(parsed) ? parsed.slice(0, limit) : []);
            } catch {
                setStored([]);
            }
        };
        window.addEventListener('storage', onStorage);
        return () => window.removeEventListener('storage', onStorage);
    }, [itemsProp, limit, storageKey]);

    const entries = itemsProp ?? stored;
    if (entries.length === 0) return null;

    const resolvedCurrentUrl =
        currentUrl ?? (typeof window !== 'undefined' ? window.location.pathname + window.location.search : '');

    const handleClear = () => {
        if (typeof window !== 'undefined') {
            try {
                window.localStorage.removeItem(storageKey);
            } catch {
                // ignore
            }
        }
        setStored([]);
        onClear?.();
    };

    const handleRemoveItem = (entry: NavHistoryEntry) => {
        const next = entries.filter((item) => item.url !== entry.url);
        if (typeof window !== 'undefined') {
            try {
                window.localStorage.setItem(storageKey, JSON.stringify(next));
            } catch {
                // ignore
            }
        }
        if (itemsProp === undefined) {
            setStored(next);
        }
        onRemoveItem?.(entry);
    };

    return (
        <div ref={ref} className={cn('vibe-nav-history vibe-nav-history-container w-full flex flex-col', className)} {...props}>
            <div className="flex items-center justify-between gap-2 py-1.5">
                <button
                    type="button"
                    aria-expanded={open}
                    aria-controls={contentId}
                    onClick={() => setOpen((o) => !o)}
                    className="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded-sm transition-colors cursor-pointer select-none min-w-0"
                >
                    <NavChevron open={open} ready={ready} className="size-3" strokeWidth={1.75} />
                    <svg
                        className="size-3 shrink-0 opacity-75"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="1.75"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    <span className="truncate">{title}</span>
                </button>
                <div className="flex items-center gap-1.5 shrink-0">
                    <span className="text-[11px] font-normal tabular-nums text-muted-foreground">
                        {entries.length} / {limit}
                    </span>
                    <button
                        type="button"
                        onClick={handleClear}
                        aria-label="Clear history"
                        title="Clear history"
                        className="inline-flex size-5 items-center justify-center rounded-sm text-muted-foreground hover:text-destructive hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer"
                    >
                        <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                            <path d="M3 6h18M8 6V4h8v2M6 6v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V6" />
                        </svg>
                    </button>
                </div>
            </div>
            <NavCollapsible id={contentId} open={open} ready={ready} className="flex flex-col gap-0.5 pt-0.5 pb-1">
                {entries.slice(0, limit).map((item) => {
                    const isActive = resolvedCurrentUrl === item.url;
                    return (
                        <div key={item.url} className="group/hist relative flex items-center gap-1 rounded-md">
                            <NavItem
                                href={item.url}
                                active={isActive}
                                density="compact"
                                className="pe-7"
                                onClick={(e) => {
                                    if (onSelect) {
                                        e.preventDefault();
                                        onSelect(item);
                                    }
                                }}
                            >
                                {item.title}
                            </NavItem>
                            <button
                                type="button"
                                onClick={() => handleRemoveItem(item)}
                                aria-label={`Remove ${item.title} from history`}
                                title="Remove from history"
                                className="vibe-nav-history-delete absolute right-1 inline-flex size-5 items-center justify-center rounded text-muted-foreground hover:text-foreground hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring opacity-0 pointer-events-none group-hover/hist:opacity-100 group-hover/hist:pointer-events-auto group-focus-within/hist:opacity-100 group-focus-within/hist:pointer-events-auto focus-visible:opacity-100 focus-visible:pointer-events-auto [@media(hover:none)]:opacity-100 [@media(hover:none)]:pointer-events-auto transition-opacity cursor-pointer"
                            >
                                <svg className="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    );
                })}
            </NavCollapsible>
        </div>
    );
});

NavHistory.displayName = 'NavHistory';
