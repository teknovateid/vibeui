import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from '../components/Button';
import { Nav, NavGroup, NavItem, NavLabel, NavPinned } from '../components/Nav';
import { Sheet, SheetResizeHandle } from '../components/Sheet';
import { useResizableSize } from '../hooks/useResizableSize';
import { useVibeTheme } from '../hooks/useVibeTheme';
import type { SidebarLayoutProps, VibeNavItem } from './SidebarLayout';

export interface SidebarClassicLayoutProps extends SidebarLayoutProps {
    navVariant?: 'line' | 'sidebar' | 'primary' | 'subtle';
    navDensity?: 'compact' | 'default' | 'relaxed';
    navIndicator?: boolean;
    navPinnable?: boolean;
    hideBrandTitle?: boolean;
}

export function SidebarClassicLayout({
    shell = 'flush',
    brand,
    brandHref = '/',
    sidebarHeaderExtra,
    groups = [],
    sidebarContent,
    sidebarFooter,
    sidebarPosition = 'left',
    headerStart,
    headerContent,
    headerActions,
    collapsible = true,
    collapsed: controlledCollapsed,
    defaultCollapsed = false,
    onCollapsedChange,
    behavior = 'minify',
    resizable = true,
    persist = true,
    defaultSize = 260,
    minSize = 200,
    maxSize = 420,
    minifiedSize = 72,
    sidebarId = 'vibe-sidebar-classic',
    mainClassName,
    containerMaxWidth = '1600px',
    showThemeToggle = true,
    renderLink,
    navVariant = 'line',
    navDensity = 'compact',
    navIndicator = true,
    navPinnable = false,
    className,
    children,
}: SidebarClassicLayoutProps) {
    const { isDark, toggle } = useVibeTheme();
    const storageKey = persist ? `vibe-layout:${sidebarId}` : null;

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
    const [width, setWidth] = React.useState(() => {
        if (!storageKey || typeof window === 'undefined') return defaultSize;
        try {
            const raw = window.localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : null;
            return typeof parsed?.width === 'number' ? parsed.width : defaultSize;
        } catch {
            return defaultSize;
        }
    });
    const [mobileOpen, setMobileOpen] = React.useState(false);

    const collapsed = controlledCollapsed !== undefined ? controlledCollapsed : uncontrolledCollapsed;
    const setCollapsed = React.useCallback(
        (next: boolean) => {
            if (controlledCollapsed === undefined) setUncontrolledCollapsed(next);
            onCollapsedChange?.(next);
        },
        [controlledCollapsed, onCollapsedChange],
    );

    React.useEffect(() => {
        if (!storageKey || typeof window === 'undefined') return;
        try {
            window.localStorage.setItem(storageKey, JSON.stringify({ collapsed, width }));
        } catch {
            // ignore
        }
    }, [collapsed, storageKey, width]);

    const isMinified = collapsed && behavior === 'minify';
    const isHiddenDesktop = collapsed && behavior === 'collapsible';

    const { isResizing, startResize, stepResize, minBound, maxBound } = useResizableSize({
        enabled: resizable,
        edge: sidebarPosition,
        size: width,
        onSizeChange: setWidth,
        minSize,
        maxSize,
        behavior,
        minifiedSize,
        isMinified,
        isCollapsed: isHiddenDesktop,
        onMinifiedChange: (minified) => setCollapsed(minified),
        onCollapsedChange: (nextCollapsed) => setCollapsed(nextCollapsed),
        desktopOnly: true,
    });

    const effectiveMinified = isMinified && !isResizing;
    const desktopWidth = isHiddenDesktop ? 0 : effectiveMinified ? minifiedSize : width;

    const adaptRenderLink = (item: VibeNavItem) =>
        renderLink
            ? ({ className: linkCls }: { className: string }) => renderLink(item, linkCls)
            : undefined;

    const renderNavTree = (mini: boolean) => {
        if (sidebarContent) return sidebarContent;
        return (
            <Nav
                variant={navVariant}
                density={navDensity}
                indicator={navIndicator}
                pinnable={navPinnable && !mini}
                className={cn('px-2.5 py-2', mini && 'px-1.5 items-center')}
            >
                {navPinnable && !mini ? <NavPinned /> : null}
                {groups.map((group, gIdx) => (
                    <div key={gIdx} className="space-y-0.5">
                        {group.label && !mini ? (
                            <NavLabel collapsible={group.collapsible} defaultOpen={group.defaultOpen}>
                                {group.label}
                            </NavLabel>
                        ) : null}
                        {group.items.map((item) =>
                            item.children && item.children.length > 0 && !mini ? (
                                <NavGroup key={item.id ?? item.href} title={item.label} icon={item.icon} defaultOpen={item.active}>
                                    {item.children.map((sub) => (
                                        <NavItem
                                            key={sub.id ?? sub.href}
                                            href={sub.href}
                                            active={sub.active}
                                            badge={sub.badge}
                                            renderLink={adaptRenderLink(sub)}
                                        >
                                            {sub.label}
                                        </NavItem>
                                    ))}
                                </NavGroup>
                            ) : (
                                <NavItem
                                    key={item.id ?? item.href}
                                    href={item.href}
                                    active={item.active}
                                    icon={item.icon}
                                    badge={mini ? undefined : item.badge}
                                    pinnable={navPinnable && !mini}
                                    pinId={item.id ?? item.href}
                                    renderLink={adaptRenderLink(item)}
                                    title={mini ? item.label : undefined}
                                    className={mini ? 'justify-center px-0 w-10 h-10 mx-auto' : undefined}
                                >
                                    {!mini ? item.label : null}
                                </NavItem>
                            ),
                        )}
                    </div>
                ))}
            </Nav>
        );
    };

    const isInset = shell === 'inset' || shell === 'floating';

    return (
        <div
            style={
                containerMaxWidth
                    ? ({ '--vibe-layout-content-max-width': containerMaxWidth } as React.CSSProperties)
                    : undefined
            }
            className={cn(
                'layout-root layout-sidebar-classic vibe-layout-sidebar-classic flex h-dvh w-full overflow-hidden overflow-clip bg-background text-foreground',
                collapsed && 'sidebar-state-collapsed',
                isInset && 'md:p-3 md:gap-3 bg-muted/30',
                className,
            )}
        >
            <aside
                id={sidebarId}
                aria-label="Sidebar navigation"
                style={{ width: desktopWidth }}
                className={cn(
                    'relative hidden md:flex shrink-0 flex-col bg-sidebar text-sidebar-foreground border-sidebar-border',
                    !isResizing && 'transition-[width] duration-200',
                    isHiddenDesktop || !resizable ? 'overflow-hidden' : 'overflow-visible',
                    sidebarPosition === 'right' ? 'order-2 border-l' : 'border-r',
                    isHiddenDesktop && 'border-0',
                    effectiveMinified && 'is-minified',
                )}
            >
                <div
                    className={cn(
                        'flex items-center justify-between gap-2 h-14 min-h-14 px-3.5 border-b border-sidebar-border shrink-0',
                        effectiveMinified && 'justify-center px-0',
                    )}
                >
                    {!effectiveMinified && (
                        brand ?? (
                            <a href={brandHref} className="font-bold text-base tracking-tight text-foreground truncate">
                                Vibe UI
                            </a>
                        )
                    )}

                    {collapsible && behavior !== 'static' && (
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            aria-label={collapsed ? 'Expand sidebar' : 'Collapse sidebar'}
                            onClick={() => setCollapsed(!collapsed)}
                            className="text-muted-foreground hover:text-foreground shrink-0"
                        >
                            <svg className={cn('size-4 transition-transform', collapsed && 'rotate-180')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                                <rect width="18" height="18" x="3" y="3" rx="3" />
                                <path d="M9 3v18" />
                            </svg>
                        </Button>
                    )}
                </div>

                {sidebarHeaderExtra && !effectiveMinified ? (
                    <div className="px-3 pt-2.5 shrink-0">{sidebarHeaderExtra}</div>
                ) : null}

                <div className="flex-1 overflow-y-auto overflow-x-hidden scrollbar py-1">{renderNavTree(effectiveMinified)}</div>

                {sidebarFooter && !effectiveMinified ? (
                    <div className="p-3 border-t border-sidebar-border shrink-0">{sidebarFooter}</div>
                ) : null}

                {resizable && !isHiddenDesktop ? (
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
                open={mobileOpen}
                onOpenChange={setMobileOpen}
                position={sidebarPosition === 'right' ? 'right' : 'left'}
                variant="sidebar"
                size="sm"
                title={brand}
                className="md:hidden p-0"
            >
                <div
                    className="flex flex-col h-full"
                    onClick={(event) => {
                        const target = event.target as HTMLElement | null;
                        if (target?.closest('a[href]')) setMobileOpen(false);
                    }}
                >
                    {sidebarHeaderExtra ? <div className="px-3 pt-2">{sidebarHeaderExtra}</div> : null}
                    <div className="flex-1 overflow-y-auto">{renderNavTree(false)}</div>
                    {sidebarFooter ? <div className="px-3 py-3 border-t border-border">{sidebarFooter}</div> : null}
                </div>
            </Sheet>

            <div
                className={cn(
                    'main-shell flex flex-1 min-w-0 flex-col overflow-hidden bg-background',
                    isInset && 'md:rounded-xl md:border md:border-border md:shadow-xs',
                )}
            >
                <header className="flex h-14 shrink-0 items-center justify-between gap-3 border-b border-border px-4 sm:px-6 bg-background">
                    <div className="flex items-center gap-2 min-w-0">
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            aria-label="Open navigation menu"
                            onClick={() => setMobileOpen(true)}
                            className="md:hidden"
                        >
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16" strokeLinecap="round" />
                            </svg>
                        </Button>
                        {collapsible && behavior === 'collapsible' && collapsed ? (
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                aria-label="Expand sidebar"
                                onClick={() => setCollapsed(false)}
                                className="hidden md:inline-flex text-muted-foreground hover:text-foreground shrink-0"
                            >
                                <svg className="size-4 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="3" rx="3" />
                                    <path d="M9 3v18" />
                                </svg>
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

                <main className={cn('scroll-main flex-1 overflow-y-auto scrollbar p-4 sm:p-6', mainClassName)}>
                    <div className="mx-auto w-full max-w-[var(--vibe-layout-content-max-width,1600px)]">
                        {children}
                    </div>
                </main>
            </div>
        </div>
    );
}
