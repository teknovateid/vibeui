import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from '../components/Button';
import { Sheet, SheetResizeHandle } from '../components/Sheet';
import { useResizableSize } from '../hooks/useResizableSize';
import { useVibeTheme } from '../hooks/useVibeTheme';

export interface VibeNavItem {
    id?: string;
    label: string;
    href: string;
    active?: boolean;
    badge?: string;
    icon?: React.ReactNode;
    children?: VibeNavItem[];
}

export interface VibeNavGroup {
    label?: string;
    collapsible?: boolean;
    defaultOpen?: boolean;
    items: VibeNavItem[];
}

export type SidebarShell = 'inset' | 'floating' | 'flush';
export type SidebarBehavior = 'collapsible' | 'minify' | 'static';

export interface SidebarLayoutProps {
    brand: React.ReactNode;
    brandHref?: string;
    groups?: VibeNavGroup[];
    shell?: SidebarShell;
    sidebarPosition?: 'left' | 'right';
    sidebarHeaderExtra?: React.ReactNode;
    sidebarContent?: React.ReactNode;
    headerStart?: React.ReactNode;
    headerContent?: React.ReactNode;
    headerActions?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
    collapsible?: boolean;
    behavior?: SidebarBehavior;
    resizable?: boolean;
    persist?: boolean;
    sidebarId?: string;
    defaultSize?: number;
    minSize?: number;
    maxSize?: number;
    minifiedSize?: number;
    collapsed?: boolean;
    defaultCollapsed?: boolean;
    onCollapsedChange?: (collapsed: boolean) => void;
    containerMaxWidth?: string;
    showThemeToggle?: boolean;
    renderLink?: (item: VibeNavItem, className: string) => React.ReactNode;
    className?: string;
    mainClassName?: string;
    children: React.ReactNode;
}

function DefaultNavLink(item: VibeNavItem, className: string) {
    return (
        <a href={item.href} aria-current={item.active ? 'page' : undefined} className={className}>
            {item.icon ? <span className="size-4 shrink-0 [&>svg]:size-4">{item.icon}</span> : null}
            <span className="flex-1 truncate">{item.label}</span>
            {item.badge ? (
                <span className="text-[10px] font-mono px-1.5 py-0.5 rounded-md bg-muted text-muted-foreground">
                    {item.badge}
                </span>
            ) : null}
        </a>
    );
}

export function SidebarLayout({
    brand,
    groups = [],
    shell = 'inset',
    sidebarPosition = 'left',
    sidebarHeaderExtra,
    sidebarContent,
    headerStart,
    headerContent,
    headerActions,
    sidebarFooter,
    collapsible = false,
    behavior = 'collapsible',
    resizable = true,
    persist = false,
    sidebarId,
    defaultSize = 260,
    minSize = 150,
    maxSize = 420,
    minifiedSize = 76,
    collapsed: controlledCollapsed,
    defaultCollapsed = false,
    onCollapsedChange,
    containerMaxWidth,
    showThemeToggle = true,
    renderLink = DefaultNavLink,
    className,
    mainClassName,
    children,
}: SidebarLayoutProps) {
    const reactId = React.useId();
    const drawerId = sidebarId ?? `vibe-sidebar-${reactId}`;
    const storageKey = persist ? `vibe-layout:${drawerId}` : null;

    const [mobileOpen, setMobileOpen] = React.useState(false);
    const [uncontrolledCollapsed, setUncontrolledCollapsed] = React.useState(() => {
        if (!storageKey || typeof window === 'undefined') return defaultCollapsed;
        try {
            const raw = window.localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : null;
            return typeof parsed?.collapsed === 'boolean' ? parsed.collapsed : defaultCollapsed;
        } catch {
            return defaultCollapsed;
        }
    });
    const [sidebarWidth, setSidebarWidth] = React.useState(() => {
        if (!storageKey || typeof window === 'undefined') return defaultSize;
        try {
            const raw = window.localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : null;
            return typeof parsed?.width === 'number'
                ? Math.max(minSize, Math.min(maxSize, parsed.width))
                : defaultSize;
        } catch {
            return defaultSize;
        }
    });
    const { isDark, toggle } = useVibeTheme();

    const isInset = shell === 'inset';
    const isFloating = shell === 'floating';
    const isFramed = isInset || isFloating;

    const isCollapsed = controlledCollapsed !== undefined ? controlledCollapsed : uncontrolledCollapsed;
    const isMinified = isCollapsed && behavior === 'minify';
    const isHiddenCollapsed = isCollapsed && behavior !== 'minify';

    React.useEffect(() => {
        if (!storageKey || typeof window === 'undefined') return;
        try {
            window.localStorage.setItem(storageKey, JSON.stringify({ collapsed: isCollapsed, width: sidebarWidth }));
        } catch {
            // ignore
        }
    }, [isCollapsed, sidebarWidth, storageKey]);

    const setCollapsedState = React.useCallback(
        (next: boolean) => {
            if (controlledCollapsed === undefined) {
                setUncontrolledCollapsed(next);
            }
            onCollapsedChange?.(next);
        },
        [controlledCollapsed, onCollapsedChange],
    );

    const toggleCollapsed = () => {
        if (behavior === 'static') return;
        setCollapsedState(!isCollapsed);
    };

    const { isResizing, startResize, stepResize, minBound, maxBound } = useResizableSize({
        enabled: resizable,
        edge: sidebarPosition,
        size: sidebarWidth,
        onSizeChange: setSidebarWidth,
        minSize,
        maxSize,
        behavior,
        minifiedSize,
        isMinified,
        isCollapsed: isHiddenCollapsed,
        onMinifiedChange: (minified) => setCollapsedState(minified),
        onCollapsedChange: (nextCollapsed) => setCollapsedState(nextCollapsed),
        desktopOnly: true,
    });

    const renderNavTree = (minified: boolean) => (
        <div className="flex flex-col h-full">
            <div
                className={cn(
                    'h-14 px-4 flex items-center justify-between gap-2 shrink-0',
                    minified && 'px-0 justify-center',
                    !isInset && 'border-b border-sidebar-border',
                )}
            >
                {minified ? null : brand}
            </div>
            {sidebarHeaderExtra && !minified ? (
                <div className="px-3 pt-1 pb-2 shrink-0">{sidebarHeaderExtra}</div>
            ) : null}
            <div className={cn('flex-1 overflow-y-auto py-2 scrollbar', minified ? 'px-1.5' : 'px-3')}>
                {sidebarContent ? (
                    sidebarContent
                ) : (
                    <nav aria-label="Sidebar navigation" className="space-y-5">
                        {groups.map((group, gIdx) => (
                            <div key={gIdx} className="space-y-1">
                                {group.label && !minified ? (
                                    <div className="px-2.5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                                        {group.label}
                                    </div>
                                ) : null}
                                <div className="space-y-0.5">
                                    {group.items.map((item) => {
                                        const linkClass = cn(
                                            'flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm transition-colors',
                                            minified && 'justify-center px-0 w-11 h-11 mx-auto',
                                            item.active
                                                ? 'bg-nav-active-bg text-nav-active-fg font-semibold'
                                                : 'text-muted-foreground hover:text-nav-hover-fg hover:bg-nav-hover-bg',
                                        );
                                        return (
                                            <React.Fragment key={item.id ?? item.href}>
                                                {renderLink(
                                                    minified ? { ...item, label: '', badge: undefined } : item,
                                                    linkClass,
                                                )}
                                            </React.Fragment>
                                        );
                                    })}
                                </div>
                            </div>
                        ))}
                    </nav>
                )}
            </div>
            {sidebarFooter && !minified ? (
                <div className={cn('px-3 py-2.5 shrink-0', !isInset && 'border-t border-sidebar-border')}>
                    {sidebarFooter}
                </div>
            ) : null}
        </div>
    );

    const desktopWidth = isHiddenCollapsed ? 0 : isMinified && !isResizing ? minifiedSize : sidebarWidth;

    return (
        <div
            style={
                containerMaxWidth
                    ? ({ '--vibe-layout-content-max-width': containerMaxWidth } as React.CSSProperties)
                    : undefined
            }
            className={cn(
                'layout-root layout-sidebar',
                isInset ? 'shell-inset' : isFloating ? 'shell-floating' : 'shell-flush',
                isCollapsed && 'sidebar-state-collapsed',
                'flex h-dvh overflow-hidden overflow-clip w-full text-foreground',
                isFramed
                    ? 'bg-background md:bg-[var(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))] md:py-(--vibe-layout-gap,0.75rem)'
                    : 'bg-background',
                isInset && isHiddenCollapsed && 'md:ps-(--vibe-layout-gap,0.75rem)',
                isFloating && 'md:gap-(--vibe-layout-gap,0.75rem) md:ps-(--vibe-layout-gap,0.75rem)',
                className,
            )}
        >
            <aside
                style={{ width: desktopWidth }}
                className={cn(
                    'relative hidden md:flex md:shrink-0 md:flex-col',
                    !isResizing && 'transition-[width] duration-200',
                    isHiddenCollapsed || !resizable ? 'overflow-hidden' : 'overflow-visible',
                    sidebarPosition === 'right' && 'order-2',
                    isInset && 'bg-transparent border-r-0',
                    isFloating &&
                        'bg-sidebar border border-sidebar-border rounded-[var(--vibe-layout-radius,1.5rem)] shadow-xs',
                    shell === 'flush' && (sidebarPosition === 'right' ? 'border-l border-sidebar-border bg-sidebar' : 'border-r border-sidebar-border bg-sidebar'),
                    isHiddenCollapsed && 'md:border-0',
                )}
            >
                <div
                    style={{ width: isMinified && !isResizing ? minifiedSize : sidebarWidth }}
                    className={cn(
                        'h-full flex flex-col min-h-0 overflow-hidden',
                        isFloating && 'rounded-[var(--vibe-layout-radius,1.5rem)]',
                    )}
                >
                    {renderNavTree(isMinified && !isResizing)}
                </div>

                {resizable && !isHiddenCollapsed ? (
                    <SheetResizeHandle
                        edge={sidebarPosition}
                        isResizing={isResizing}
                        valueNow={desktopWidth}
                        valueMin={minBound}
                        valueMax={maxBound}
                        onStartResize={startResize}
                        onStepResize={stepResize}
                        label="Resize sidebar"
                    />
                ) : null}
            </aside>

            <Sheet
                id={drawerId}
                open={mobileOpen}
                onOpenChange={setMobileOpen}
                position={sidebarPosition === 'right' ? 'right' : 'left'}
                variant="sidebar"
                size="sm"
                title="Navigation"
                className="p-0 md:hidden"
            >
                <div
                    className="h-full overflow-y-auto"
                    onClick={(event) => {
                        const target = event.target as HTMLElement | null;
                        if (target?.closest('a[href]')) {
                            setMobileOpen(false);
                        }
                    }}
                >
                    {renderNavTree(false)}
                </div>
            </Sheet>

            <div
                className={cn(
                    'scroll-main vibe-scroll flex flex-col flex-1 min-w-0 h-full min-h-0 overflow-y-auto overscroll-y-contain overflow-x-hidden scrollbar scroll-pt-[calc(var(--vibe-header-height,3.5rem)+1rem)] has-sticky-header',
                    isFramed && 'md:py-0 md:ps-0.5 md:pe-(--vibe-layout-gap,0.75rem)',
                )}
            >
                <div
                    className={cn(
                        'main-shell flex flex-col flex-auto shrink-0 min-w-0 w-full bg-background',
                        isFramed &&
                            'md:my-0 md:rounded-[var(--vibe-layout-radius,1.5rem)] md:shadow-[0_1px_3px_0_rgb(0_0_0/0.05),0_1px_2px_-1px_rgb(0_0_0/0.03)] md:overflow-visible',
                    )}
                >
                    <div
                        className={cn(
                            'sticky-header-container shell-top-cap sticky top-0 z-40',
                            isFramed &&
                                'md:mx-0 md:bg-[var(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))]',
                        )}
                    >
                        <header
                            className={cn(
                                'sticky-header layout-header h-14 flex items-center justify-between gap-3 px-4 sm:px-6 shrink-0',
                                !isFramed
                                    ? 'border-b border-border/80 bg-background/85 backdrop-blur-md'
                                    : 'bg-background md:rounded-t-[var(--vibe-layout-radius,1.5rem)] md:border-t md:border-x md:border-[var(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))]',
                            )}
                        >
                            <div className="flex items-center gap-2 min-w-0">
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    className="md:hidden text-muted-foreground hover:text-foreground"
                                    onClick={() => setMobileOpen(true)}
                                    aria-label="Open navigation menu"
                                    aria-expanded={mobileOpen}
                                    aria-controls={drawerId}
                                >
                                    <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                        <line x1="4" x2="20" y1="6" y2="6" />
                                        <line x1="4" x2="20" y1="12" y2="12" />
                                        <line x1="4" x2="20" y1="18" y2="18" />
                                    </svg>
                                </Button>
                                {collapsible && behavior !== 'static' ? (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        className="hidden md:inline-flex text-muted-foreground hover:text-foreground"
                                        onClick={toggleCollapsed}
                                        aria-label={isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'}
                                        aria-expanded={!isCollapsed}
                                    >
                                        {isCollapsed ? (
                                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M10.5 9L13.5 12L10.5 15" />
                                                <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" opacity=".5" />
                                            </svg>
                                        ) : (
                                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M13.5 9L10.5 12L13.5 15" />
                                                <path d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z" opacity=".5" />
                                            </svg>
                                        )}
                                    </Button>
                                ) : null}
                                {headerStart ?? headerContent}
                            </div>

                            <div className="flex items-center gap-1.5 shrink-0">
                                {headerActions}
                                {showThemeToggle ? (
                                    <Button
                                        variant="ghost"
                                        size="icon-sm"
                                        className="text-muted-foreground hover:text-foreground"
                                        onClick={toggle}
                                        aria-label={isDark ? 'Switch to light mode' : 'Switch to dark mode'}
                                    >
                                        {isDark ? (
                                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                                <circle cx="12" cy="12" r="4" />
                                                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                                            </svg>
                                        ) : (
                                            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                                            </svg>
                                        )}
                                    </Button>
                                ) : null}
                            </div>
                        </header>
                    </div>

                    <main
                        className={cn(
                            'flex-1 min-w-0 w-full px-4 sm:px-6 lg:px-8 pb-8 pt-2',
                            isFramed &&
                                'md:overflow-x-clip md:border-x md:border-[var(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))]',
                            mainClassName,
                        )}
                    >
                        <div className="mx-auto w-full max-w-[var(--vibe-layout-content-max-width,1600px)] 2xl:max-w-[1800px]">
                            {children}
                        </div>
                    </main>

                    {isFramed ? (
                        <div
                            className="shell-bottom-cap hidden md:block sticky bottom-0 z-40 shrink-0 h-[var(--vibe-layout-radius,1.5rem)] -mt-[var(--vibe-layout-radius,1.5rem)] mx-0 overflow-hidden pointer-events-none"
                            aria-hidden="true"
                        >
                            <div className="h-full w-full rounded-b-[var(--vibe-layout-radius,1.5rem)] border-b border-x border-[var(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))] shadow-[0_0_0_999px_var(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))]" />
                        </div>
                    ) : null}
                </div>
            </div>
        </div>
    );
}
