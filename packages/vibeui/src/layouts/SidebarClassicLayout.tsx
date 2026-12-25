import * as React from 'react';
import { cn } from '../lib/cn';
import { SidebarMinifiedContext } from '../lib/sidebar-context';
import { Button } from '../components/Button';
import { Nav, NavGroup, NavItem, NavLabel, NavPinned } from '../components/Nav';
import { Sheet, SheetResizeHandle } from '../components/Sheet';
import { useResizableSize } from '../hooks/useResizableSize';
import { useVibeTheme } from '../hooks/useVibeTheme';
import { usePageMotion } from '../lib/motion';
import {
    DefaultBrandMiniEmblem,
    hasActiveNavBranch,
    isEditableKeyTarget,
    type SidebarLayoutProps,
    type VibeNavItem,
} from './SidebarLayout';

export interface SidebarClassicLayoutProps extends SidebarLayoutProps {
    navVariant?: 'line' | 'sidebar' | 'primary' | 'subtle';
    navDensity?: 'compact' | 'default' | 'relaxed';
    navIndicator?: boolean;
    navPinnable?: boolean;
    hideBrandTitle?: boolean;
}

export const SidebarClassicLayout = React.forwardRef<HTMLDivElement, SidebarClassicLayoutProps>(function SidebarClassicLayout(
    {
        shell = 'flush',
        brand,
        brandMini,
        brandHref = '/',
        sidebarHeaderExtra,
        groups = [],
        sidebarContent,
        sidebarFooter,
        frameOverlays,
        sidebarPosition = 'left',
        headerStart,
        headerCenter,
        headerContent,
        headerActions,
        subHeader,
        footer,
        skipToContent = true,
        mainContentId = 'vibe-main-content',
        mainScrollId = 'docs-main-scroll',
        skipToContentLabel = 'Skip to content',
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
        headerClassName,
        containerMaxWidth,
        showThemeToggle = true,
        labels,
        renderLink,
        navVariant = 'line',
        navDensity = 'compact',
        navIndicator = true,
        navPinnable = false,
        hideBrandTitle = false,
        className,
        children,
    },
    ref,
) {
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
            return typeof parsed?.width === 'number'
                ? Math.max(minSize, Math.min(maxSize, parsed.width))
                : defaultSize;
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

    const toggleCollapsed = React.useCallback(() => {
        if (behavior === 'static') return;
        setCollapsed(!collapsed);
    }, [behavior, collapsed, setCollapsed]);

    React.useEffect(() => {
        if (!collapsible || behavior === 'static' || typeof document === 'undefined') return;
        const onKeyDown = (e: KeyboardEvent) => {
            if (!(e.metaKey || e.ctrlKey) || e.altKey || e.shiftKey) return;
            if (e.key.toLowerCase() !== 'b') return;
            if (isEditableKeyTarget(e.target)) return;
            e.preventDefault();
            toggleCollapsed();
        };
        document.addEventListener('keydown', onKeyDown);
        return () => document.removeEventListener('keydown', onKeyDown);
    }, [behavior, collapsible, toggleCollapsed]);

    React.useEffect(() => {
        if (!storageKey || typeof window === 'undefined') return;
        try {
            window.localStorage.setItem(storageKey, JSON.stringify({ collapsed, width }));
        } catch {
            // ignore
        }
    }, [collapsed, storageKey, width]);

    const isRightSidebar = sidebarPosition === 'right';
    const isMinified = collapsed && behavior === 'minify';
    const isHiddenDesktop = collapsed && behavior !== 'minify';

    const { isResizing, isSnapping, startResize, stepResize, minBound, maxBound } = useResizableSize({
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

    const effectiveMinified = isMinified;
    const desktopWidth = isHiddenDesktop ? 0 : effectiveMinified ? minifiedSize : width;
    const mainMotionRef = React.useRef<HTMLElement | null>(null);
    usePageMotion(mainMotionRef);

    const adaptRenderLink = (item: VibeNavItem) =>
        renderLink
            ? ({ className: linkCls, children: linkChildren }: { className: string; children: React.ReactNode }) =>
                  renderLink(item, linkCls, linkChildren)
            : undefined;

    const renderNavTree = (mini: boolean) => {
        const tree = sidebarContent ? (
            sidebarContent
        ) : (
            <Nav
                variant={navVariant}
                density={navDensity}
                indicator={navIndicator}
                pinnable={navPinnable && !mini}
                className={cn('px-2.5 py-2', mini && 'px-1.5 items-center')}
            >
                {navPinnable && !mini ? <NavPinned /> : null}
                {groups.map((group, gIdx) => (
                    <div key={group.label ?? gIdx} className="space-y-0.5">
                        {group.label && !mini ? (
                            <NavLabel collapsible={group.collapsible} defaultOpen={group.defaultOpen}>
                                {group.label}
                            </NavLabel>
                        ) : null}
                        {group.items.map((item) =>
                            item.children && item.children.length > 0 && !mini ? (
                                <NavGroup key={item.id ?? item.href} title={item.label} icon={item.icon} defaultOpen={hasActiveNavBranch(item)}>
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

        return <SidebarMinifiedContext.Provider value={mini}>{tree}</SidebarMinifiedContext.Provider>;
    };

    const sidebarStateClass = effectiveMinified
        ? 'sidebar-state-minified'
        : isHiddenDesktop
          ? 'sidebar-state-collapsed'
          : 'sidebar-state-expanded';
    const sheetStateClass = effectiveMinified ? 'is-minified' : isHiddenDesktop ? 'is-collapsed' : 'is-expanded';
    const maxWidthStyle = containerMaxWidth ? ({ maxWidth: containerMaxWidth } as React.CSSProperties) : undefined;

    return (
        <div
            ref={ref}
            className={cn(
                'layout-root layout-sidebar-classic vibe-layout-sidebar-classic layout-group-panel min-h-dvh w-full bg-background text-foreground',
                `shell-${shell}`,
                sidebarStateClass,
                className,
            )}
        >
            {skipToContent ? (
                <a
                    href={`#${mainContentId}`}
                    className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-100 focus:px-3.5 focus:py-2 focus:rounded-lg focus:bg-primary focus:text-primary-foreground focus:text-xs focus:font-semibold focus:shadow-lg"
                >
                    {skipToContentLabel}
                </a>
            ) : null}
            <div className="shell-frame flex h-dvh overflow-hidden relative bg-background">
                <aside
                    id={sidebarId}
                    aria-label="Sidebar navigation"
                    style={{ width: desktopWidth }}
                    className={cn(
                        'vibe-sheet vibe-sheet-variant-sidebar vibe-sheet-sidebar vibe-sheet-relative group/sheet sidebar relative hidden md:flex shrink-0 flex-col bg-sidebar text-sidebar-foreground border-sidebar-border z-30',
                        `vibe-sheet-${sidebarPosition}`,
                        sheetStateClass,
                        (!isResizing || isSnapping) && 'transition-[width] duration-200 ease-out motion-reduce:transition-none',
                        isHiddenDesktop || !resizable ? 'overflow-hidden' : 'overflow-visible',
                        isRightSidebar ? 'order-2 border-l' : 'border-r',
                        isHiddenDesktop && 'border-0',
                    )}
                >
                    <div className="vibe-sheet-header sidebar-header flex items-center justify-between minified:justify-center minified:px-0 gap-2 h-14 min-h-14 px-3.5 py-0 border-b border-sidebar-border shrink-0">
                        {effectiveMinified ? (
                            brandMini ? (
                                <div className="flex items-center justify-center shrink-0">{brandMini}</div>
                            ) : (
                                <DefaultBrandMiniEmblem className="size-9 bg-muted border-0 shadow-none" />
                            )
                        ) : !hideBrandTitle ? (
                            brand ?? (
                                <a href={brandHref} className="font-bold text-base tracking-tight text-foreground truncate">
                                    Vibe UI
                                </a>
                            )
                        ) : null}

                        {collapsible && behavior !== 'static' && !effectiveMinified ? (
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                aria-label={collapsed ? (labels?.expandSidebar ?? 'Expand sidebar') : (labels?.collapseSidebar ?? 'Collapse sidebar')}
                                aria-expanded={!collapsed}
                                aria-controls={sidebarId}
                                onClick={toggleCollapsed}
                                className="text-muted-foreground hover:text-foreground shrink-0"
                            >
                                <svg className={cn('size-4 transition-transform', collapsed && 'rotate-180')} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="3" rx="3" />
                                    <path d="M9 3v18" />
                                </svg>
                            </Button>
                        ) : null}
                    </div>

                    {sidebarHeaderExtra && !effectiveMinified ? (
                        <div className="px-3 pt-2.5 shrink-0">{sidebarHeaderExtra}</div>
                    ) : null}

                    <div className="vibe-sheet-content scroll-sidebar vibe-scroll flex-1 overflow-y-auto overflow-x-hidden scrollbar py-1">
                        {renderNavTree(effectiveMinified)}
                    </div>

                    {sidebarFooter ? (
                        <div className="vibe-sheet-footer px-0 py-3 border-t border-sidebar-border shrink-0 mt-auto">
                            {sidebarFooter}
                        </div>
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
                            label={labels?.resizeSidebar ?? 'Resize sidebar'}
                        />
                    ) : null}
                </aside>

                <Sheet
                    id={`${sidebarId}-mobile`}
                    open={mobileOpen}
                    onOpenChange={setMobileOpen}
                    position={isRightSidebar ? 'right' : 'left'}
                    variant="sidebar"
                    size={280}
                    title={brand}
                    showClose={false}
                    className="md:hidden p-0 shadow-xl"
                >
                    <div
                        className="flex flex-col h-full"
                        onClick={(event) => {
                            const target = event.target as HTMLElement | null;
                            if (target?.closest('a[href]')) setMobileOpen(false);
                        }}
                    >
                        {sidebarHeaderExtra ? <div className="px-3 pt-2">{sidebarHeaderExtra}</div> : null}
                        <div className="flex-1 overflow-y-auto scrollbar">{renderNavTree(false)}</div>
                        {sidebarFooter ? <div className="px-3 py-3 border-t border-sidebar-border">{sidebarFooter}</div> : null}
                    </div>
                </Sheet>

                <div
                    id={mainScrollId}
                    style={{ '--docs-toc-top': '5rem', '--docs-subtabs-top': '3.5rem' } as React.CSSProperties}
                    className="scroll-main vibe-scroll main-shell bg-background flex flex-col flex-1 min-w-0 h-full min-h-0 overflow-y-auto overscroll-y-contain scroll-pt-17 scrollbar group/docs has-sticky-header"
                >
                    <header
                        className={cn(
                            'vibe-header vibe-header-variant-header layout-header sticky-header sticky top-0 z-30 flex items-center justify-between gap-3 h-14 min-h-14 py-0 sm:py-0 px-3 sm:px-4 bg-header text-header-foreground border-b border-header-border shrink-0',
                            headerClassName,
                        )}
                    >
                        <div className="vibe-header-heading flex items-center gap-2 min-w-0">
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-sm"
                                aria-label={labels?.openMenu ?? 'Open navigation menu'}
                                aria-expanded={mobileOpen}
                                aria-controls={`${sidebarId}-mobile`}
                                onClick={() => setMobileOpen(true)}
                                className="md:hidden"
                            >
                                <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                                    <path d="M4 6h16M4 12h16M4 18h16" strokeLinecap="round" />
                                </svg>
                            </Button>
                            {collapsible && (behavior === 'collapsible' || effectiveMinified) && collapsed ? (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-md"
                                    aria-label={labels?.expandSidebar ?? 'Expand sidebar'}
                                    aria-expanded={false}
                                    aria-controls={sidebarId}
                                    onClick={() => setCollapsed(false)}
                                    className="hidden md:inline-flex text-muted-foreground hover:text-foreground transition-colors shrink-0"
                                >
                                    <svg className="size-5 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth={1.75} aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="3" rx="3" />
                                        <path d="M9 3v18" />
                                    </svg>
                                </Button>
                            ) : null}
                            {headerStart ?? headerContent}
                        </div>
                        {headerCenter ? (
                            <div className="hidden lg:flex items-center justify-center min-w-0">
                                {headerCenter}
                            </div>
                        ) : null}
                        <div className="vibe-header-actions flex items-center gap-1.5 shrink-0">
                            {headerActions}
                            {showThemeToggle ? (
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    className="text-muted-foreground hover:text-foreground"
                                    onClick={toggle}
                                    aria-label={labels?.toggleTheme ?? (isDark ? 'Switch to light mode' : 'Switch to dark mode')}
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

                    {subHeader ? (
                        <div className="border-b border-border/60 bg-background/85">
                            <div style={maxWidthStyle} className="main-container content-max-width mx-auto w-full px-4 sm:px-6 py-2">
                                {subHeader}
                            </div>
                        </div>
                    ) : null}

                    <main ref={(node) => { mainMotionRef.current = node; }} id={mainContentId} tabIndex={-1} className={cn('main-content-wrap p-5 flex-1 min-w-0 w-full outline-none', mainClassName)}>
                        <div style={maxWidthStyle} className="main-container content-max-width mx-auto w-full">
                            {children}
                        </div>
                    </main>

                    {footer ? (
                        <footer className="border-t border-border bg-card/40 mt-auto">
                            <div style={maxWidthStyle} className="main-container content-max-width mx-auto w-full px-4 sm:px-6 py-4 text-xs text-muted-foreground">
                                {footer}
                            </div>
                        </footer>
                    ) : null}
                </div>
                {frameOverlays}
            </div>
        </div>
    );
});

SidebarClassicLayout.displayName = 'SidebarClassicLayout';
