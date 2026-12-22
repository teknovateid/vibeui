import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from '../components/Button';
import { Nav, NavGroup, NavItem, NavLabel } from '../components/Nav';
import { Sheet } from '../components/Sheet';
import { useVibeTheme } from '../hooks/useVibeTheme';
import { usePageMotion } from '../lib/motion';
import type { VibeNavGroup, VibeNavItem } from './SidebarLayout';

export interface TopbarLayoutProps {
    brand: React.ReactNode;
    brandHref?: string;
    items?: VibeNavItem[];
    groups?: VibeNavGroup[];
    actions?: React.ReactNode;
    headerActions?: React.ReactNode;
    headerStart?: React.ReactNode;
    headerContent?: React.ReactNode;
    subHeader?: React.ReactNode;
    footer?: React.ReactNode;
    navContent?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
    hoverPreview?: boolean;
    sticky?: boolean;
    collapseMode?: 'auto' | 'md' | 'lg';
    showNav?: boolean;
    showSheetTrigger?: boolean;
    showThemeToggle?: boolean;
    hideThemeToggle?: boolean;
    containerMaxWidth?: string;
    mainScrollId?: string;
    headerClassName?: string;
    mainClassName?: string;
    skipToContent?: boolean;
    mainContentId?: string;
    skipToContentLabel?: string;
    renderLink?: (item: VibeNavItem, className: string) => React.ReactNode;
    className?: string;
    children: React.ReactNode;
}

function hasActiveBranch(item: VibeNavItem): boolean {
    if (item.active) return true;
    return Boolean(item.children?.some(hasActiveBranch));
}

export const TopbarLayout = React.forwardRef<HTMLDivElement, TopbarLayoutProps>(function TopbarLayout(
    {
        brand,
        brandHref,
        items = [],
        groups,
        actions,
        headerActions,
        headerStart,
        headerContent,
        subHeader,
        footer,
        navContent,
        sidebarFooter,
        hoverPreview = true,
        sticky = true,
        collapseMode = 'auto',
        showNav = true,
        showSheetTrigger = true,
        showThemeToggle,
        hideThemeToggle = false,
        containerMaxWidth,
        mainScrollId = 'docs-main-scroll',
        headerClassName,
        mainClassName,
        skipToContent = true,
        mainContentId = 'vibe-main-content',
        skipToContentLabel = 'Skip to content',
        renderLink,
        className,
        children,
    },
    ref,
) {
    const baseId = React.useId();
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const [openDropdownKey, setOpenDropdownKey] = React.useState<string | null>(null);
    const [isHoverPreview, setIsHoverPreview] = React.useState(false);
    const [isWide, setIsWide] = React.useState(true);
    const headerRef = React.useRef<HTMLElement | null>(null);
    const innerRef = React.useRef<HTMLDivElement | null>(null);
    const navBarRef = React.useRef<HTMLElement | null>(null);
    const menuListRef = React.useRef<HTMLUListElement | null>(null);
    const triggerRefs = React.useRef<Record<string, HTMLButtonElement | null>>({});
    const { isDark, toggle } = useVibeTheme();

    const resolvedActions = headerActions ?? actions;
    const shouldShowThemeToggle = showThemeToggle ?? !hideThemeToggle;

    const flattenedItems = React.useMemo<VibeNavItem[]>(() => {
        if (items.length > 0) return items;
        if (!groups || groups.length === 0) return [];
        const combined: VibeNavItem[] = [];
        for (const group of groups) {
            if (group.label) {
                combined.push({
                    id: `group:${group.label}`,
                    label: group.label,
                    href: group.items[0]?.href ?? '#',
                    active: group.items.some(hasActiveBranch),
                    children: group.items,
                });
            } else {
                combined.push(...group.items);
            }
        }
        return combined;
    }, [groups, items]);

    React.useEffect(() => {
        if (!showNav || typeof window === 'undefined') {
            setIsWide(true);
            return;
        }

        const measure = () => {
            if (collapseMode !== 'auto') {
                const minBp = collapseMode === 'lg' ? 1024 : 768;
                setIsWide(window.innerWidth >= minBp);
                return;
            }
            const headerEl = headerRef.current;
            const innerEl = innerRef.current;
            if (!headerEl || !innerEl || headerEl.clientWidth === 0) {
                setIsWide(true);
                return;
            }
            setIsWide(innerEl.scrollWidth <= innerEl.clientWidth + 1);
        };

        measure();
        window.addEventListener('resize', measure, { passive: true });
        if (typeof ResizeObserver === 'undefined') {
            return () => window.removeEventListener('resize', measure);
        }

        const ro = new ResizeObserver(measure);
        if (headerRef.current) ro.observe(headerRef.current);
        if (menuListRef.current) ro.observe(menuListRef.current);
        return () => {
            ro.disconnect();
            window.removeEventListener('resize', measure);
        };
    }, [collapseMode, showNav, flattenedItems.length]);

    React.useEffect(() => {
        if (!openDropdownKey) return;
        const onDocMouseDown = (e: MouseEvent) => {
            if (navBarRef.current && !navBarRef.current.contains(e.target as Node)) {
                setOpenDropdownKey(null);
                setIsHoverPreview(false);
            }
        };
        const onKeyDown = (e: KeyboardEvent) => {
            if (e.key === 'Escape') {
                const closingKey = openDropdownKey;
                setOpenDropdownKey(null);
                setIsHoverPreview(false);
                if (closingKey && triggerRefs.current[closingKey]) {
                    requestAnimationFrame(() => triggerRefs.current[closingKey]?.focus());
                }
            }
        };
        document.addEventListener('mousedown', onDocMouseDown);
        document.addEventListener('keydown', onKeyDown);
        return () => {
            document.removeEventListener('mousedown', onDocMouseDown);
            document.removeEventListener('keydown', onKeyDown);
        };
    }, [openDropdownKey]);

    const drawLink =
        renderLink ??
        ((item: VibeNavItem, linkClass: string) => (
            <a href={item.href} aria-current={item.active ? 'page' : undefined} className={linkClass}>
                {item.icon ? <span className="size-4 shrink-0 inline-flex items-center justify-center">{item.icon}</span> : null}
                <span>{item.label}</span>
            </a>
        ));

    const brandNode = brandHref ? (
        <a
            href={brandHref}
            className="inline-flex items-center gap-2 shrink-0 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
        >
            {brand}
        </a>
    ) : (
        brand
    );

    const maxWidthStyle = containerMaxWidth ? ({ maxWidth: containerMaxWidth } as React.CSSProperties) : undefined;
    const subHeaderSpacingVar = sticky ? '3.5rem' : '0px';
    const mainMotionRef = React.useRef<HTMLElement | null>(null);
    usePageMotion(mainMotionRef);

    return (
        <div
            ref={ref}
            className={cn(
                'layout-root layout-topbar layout-group-panel shell-horizontal min-h-dvh w-full bg-background text-foreground',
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
            <div className="shell-frame relative overflow-x-clip min-h-dvh flex flex-col">
                <header
                    ref={headerRef}
                    className={cn(
                        'bg-header/88 text-header-foreground border-b border-header-border/88 backdrop-blur-md',
                        sticky ? 'sticky-header sticky top-0 z-45' : 'relative z-30',
                        `collapse-mode-${collapseMode}`,
                        hoverPreview && 'has-hover-preview',
                        isWide && 'is-wide',
                        headerClassName,
                    )}
                >
                    <div
                        ref={innerRef}
                        style={maxWidthStyle}
                        className="content-max-width flex items-center justify-between gap-4 min-h-14 mx-auto px-[clamp(1rem,2.5vw,1.5rem)] *:shrink-0 *:whitespace-nowrap"
                    >
                        <div className="flex items-center gap-2.5 min-w-0">
                            {showSheetTrigger ? (
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
                                    className="topbar-sheet-trigger text-muted-foreground hover:text-foreground shrink-0"
                                    onClick={() => setMobileOpen(true)}
                                    aria-label="Toggle navigation menu"
                                    aria-expanded={mobileOpen}
                                    aria-controls="topbar-menu-sheet"
                                >
                                    <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.65" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="3" rx="4" />
                                        <path d="M9 3v18" />
                                    </svg>
                                </Button>
                            ) : null}
                            {brandNode}
                            {headerStart}
                        </div>

                        {showNav ? (
                            <nav ref={navBarRef} aria-label="Primary navigation" className={isWide ? 'hidden md:flex items-center min-w-0' : 'hidden'}>
                                {navContent ?? (
                                    <ul ref={menuListRef} className="flex items-center gap-1 list-none m-0 p-0">
                                        {flattenedItems.map((item, idx) => {
                                            const key = item.id ?? `${item.label}-${item.href}`;
                                            const submenuId = `${baseId}-submenu-${idx}`;
                                            const hasChildren = Boolean(item.children && item.children.length > 0);
                                            const isBranchActive = hasActiveBranch(item);
                                            const isOpen = openDropdownKey === key;

                                            if (!hasChildren) {
                                                return (
                                                    <li key={key}>
                                                        {drawLink(
                                                            item,
                                                            cn(
                                                                'topbar-link inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                                item.active
                                                                    ? 'bg-nav-active-bg text-nav-active-fg font-semibold shadow-[inset_0_0_0_1px_color-mix(in_oklab,var(--border)_85%,transparent)]'
                                                                    : 'text-header-foreground/75 hover:bg-nav-hover-bg hover:text-nav-hover-fg',
                                                            ),
                                                        )}
                                                    </li>
                                                );
                                            }

                                            return (
                                                <li
                                                    key={key}
                                                    className={cn('topbar-dropdown relative', isBranchActive && 'is-active')}
                                                    onPointerEnter={(e) => {
                                                        if (!hoverPreview || e.pointerType === 'touch') return;
                                                        if (typeof window === 'undefined' || typeof window.matchMedia !== 'function') return;
                                                        if (!window.matchMedia('(hover: hover)').matches) return;
                                                        setIsHoverPreview(true);
                                                        setOpenDropdownKey(key);
                                                    }}
                                                    onPointerLeave={() => {
                                                        if (hoverPreview && isHoverPreview && openDropdownKey === key) {
                                                            setOpenDropdownKey(null);
                                                            setIsHoverPreview(false);
                                                        }
                                                    }}
                                                    onBlur={(e) => {
                                                        const nextTarget = e.relatedTarget as Node | null;
                                                        if (nextTarget && !e.currentTarget.contains(nextTarget) && openDropdownKey === key) {
                                                            setOpenDropdownKey(null);
                                                            setIsHoverPreview(false);
                                                        }
                                                    }}
                                                >
                                                    <button
                                                        ref={(el) => {
                                                            triggerRefs.current[key] = el;
                                                        }}
                                                        type="button"
                                                        aria-expanded={isOpen}
                                                        aria-controls={submenuId}
                                                        aria-haspopup="menu"
                                                        onClick={() => {
                                                            if (isOpen && isHoverPreview) {
                                                                setIsHoverPreview(false);
                                                                return;
                                                            }
                                                            setIsHoverPreview(false);
                                                            setOpenDropdownKey((prev) => (prev === key ? null : key));
                                                        }}
                                                        className={cn(
                                                            'topbar-subtrigger inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors whitespace-nowrap cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                            isBranchActive
                                                                ? 'bg-nav-active-bg text-nav-active-fg font-semibold shadow-[inset_0_0_0_1px_color-mix(in_oklab,var(--border)_85%,transparent)]'
                                                                : 'text-header-foreground/75 hover:bg-nav-hover-bg hover:text-nav-hover-fg',
                                                        )}
                                                    >
                                                        {item.icon ? <span className="size-4 shrink-0 inline-flex items-center" aria-hidden="true">{item.icon}</span> : null}
                                                        <span>{item.label}</span>
                                                        <svg
                                                            className={cn('size-3.5 transition-transform duration-150', isOpen && 'rotate-180')}
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            strokeWidth="2"
                                                            aria-hidden="true"
                                                        >
                                                            <path strokeLinecap="round" strokeLinejoin="round" d="m6 9 6 6 6-6" />
                                                        </svg>
                                                    </button>
                                                    {isOpen ? (
                                                        <div
                                                            id={submenuId}
                                                            role="menu"
                                                            className="topbar-submenu block absolute left-0 top-full mt-1.5 z-60 min-w-52 rounded-2xl border border-border bg-popover text-popover-foreground p-2 shadow-xl animate-vibe-fade-up"
                                                        >
                                                            <div className="flex flex-col gap-0.5">
                                                                {item.children?.map((child) => (
                                                                    <React.Fragment key={child.id ?? child.href}>
                                                                        {drawLink(
                                                                            child,
                                                                            cn(
                                                                                'topbar-link flex w-full items-center gap-2 px-2.5 py-1.5 rounded-lg text-[13px] font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                                                                child.active
                                                                                    ? 'bg-nav-active-bg text-nav-active-fg font-semibold'
                                                                                    : 'text-muted-foreground hover:text-nav-hover-fg hover:bg-nav-hover-bg',
                                                                            ),
                                                                        )}
                                                                    </React.Fragment>
                                                                ))}
                                                            </div>
                                                        </div>
                                                    ) : null}
                                                </li>
                                            );
                                        })}
                                    </ul>
                                )}
                            </nav>
                        ) : null}

                        {headerContent ? <div className="hidden lg:flex flex-1 max-w-md px-2">{headerContent}</div> : null}

                        <div className="flex items-center gap-1.5 shrink-0">
                            {resolvedActions}
                            {shouldShowThemeToggle ? (
                                <Button
                                    variant="ghost"
                                    size="icon-sm"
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
                    </div>
                    {subHeader ? (
                        <div className="border-t border-border/60 bg-background/80">
                            <div style={maxWidthStyle} className="main-container content-max-width mx-auto w-full px-4 sm:px-6 py-2">
                                {subHeader}
                            </div>
                        </div>
                    ) : null}
                </header>

                <Sheet
                    id="topbar-menu-sheet"
                    open={mobileOpen}
                    onOpenChange={setMobileOpen}
                    variant="sidebar"
                    position="left"
                    size={300}
                    title={brandNode}
                    footer={sidebarFooter}
                    className="panel-sheet bg-sidebar text-sidebar-foreground border border-sidebar-border w-72.5 sm:w-75 shadow-2xl"
                >
                    <div
                        onClick={(event) => {
                            const target = event.target as HTMLElement | null;
                            if (target?.closest('a[href]')) {
                                setMobileOpen(false);
                            }
                        }}
                    >
                        <Nav variant="sidebar" className="gap-1.5">
                            {groups && groups.length > 0
                                ? groups.map((group, gi) => (
                                      <React.Fragment key={group.label ?? gi}>
                                          {group.label ? (
                                              <NavLabel collapsible={group.collapsible} defaultOpen={group.defaultOpen ?? true} title={group.label}>
                                                  {group.items.map((item) =>
                                                      item.children && item.children.length > 0 ? (
                                                          <NavGroup
                                                              key={item.id ?? item.href}
                                                              title={item.label}
                                                              icon={item.icon}
                                                              defaultOpen={hasActiveBranch(item)}
                                                          >
                                                              {item.children.map((child) => (
                                                                  <NavItem
                                                                      key={child.id ?? child.href}
                                                                      href={child.href}
                                                                      active={child.active}
                                                                      icon={child.icon}
                                                                      badge={child.badge}
                                                                      renderLink={
                                                                          renderLink
                                                                              ? ({ className: itemClass }) =>
                                                                                    renderLink(child, itemClass)
                                                                              : undefined
                                                                      }
                                                                  >
                                                                      {child.label}
                                                                  </NavItem>
                                                              ))}
                                                          </NavGroup>
                                                      ) : (
                                                          <NavItem
                                                              key={item.id ?? item.href}
                                                              href={item.href}
                                                              active={item.active}
                                                              icon={item.icon}
                                                              badge={item.badge}
                                                              renderLink={
                                                                  renderLink
                                                                      ? ({ className: itemClass }) => renderLink(item, itemClass)
                                                                      : undefined
                                                              }
                                                          >
                                                              {item.label}
                                                          </NavItem>
                                                      ),
                                                  )}
                                              </NavLabel>
                                          ) : (
                                              group.items.map((item) => (
                                                  <NavItem
                                                      key={item.id ?? item.href}
                                                      href={item.href}
                                                      active={item.active}
                                                      icon={item.icon}
                                                      badge={item.badge}
                                                      renderLink={
                                                          renderLink ? ({ className: itemClass }) => renderLink(item, itemClass) : undefined
                                                      }
                                                  >
                                                      {item.label}
                                                  </NavItem>
                                              ))
                                          )}
                                      </React.Fragment>
                                  ))
                                : flattenedItems.map((item) =>
                                      item.children && item.children.length > 0 ? (
                                          <NavGroup
                                              key={item.id ?? item.href}
                                              title={item.label}
                                              icon={item.icon}
                                              defaultOpen={hasActiveBranch(item)}
                                          >
                                              {item.children.map((child) => (
                                                  <NavItem
                                                      key={child.id ?? child.href}
                                                      href={child.href}
                                                      active={child.active}
                                                      icon={child.icon}
                                                      badge={child.badge}
                                                      renderLink={
                                                          renderLink ? ({ className: itemClass }) => renderLink(child, itemClass) : undefined
                                                      }
                                                  >
                                                      {child.label}
                                                  </NavItem>
                                              ))}
                                          </NavGroup>
                                      ) : (
                                          <NavItem
                                              key={item.id ?? item.href}
                                              href={item.href}
                                              active={item.active}
                                              icon={item.icon}
                                              badge={item.badge}
                                              renderLink={
                                                  renderLink ? ({ className: itemClass }) => renderLink(item, itemClass) : undefined
                                              }
                                          >
                                              {item.label}
                                          </NavItem>
                                      ),
                                  )}
                        </Nav>
                    </div>
                </Sheet>

                <div
                    id={mainScrollId}
                    style={{ '--docs-toc-top': '5rem', '--docs-subtabs-top': subHeaderSpacingVar } as React.CSSProperties}
                    className={cn(
                        'scroll-main vibe-scroll main-shell group/docs flex-1 min-w-0 w-full scroll-pt-18',
                        sticky && 'has-sticky-header',
                    )}
                >
                    <main
                        ref={mainMotionRef}
                        id={mainContentId}
                        tabIndex={-1}
                        className={cn(
                            'main-content-wrap p-[clamp(1rem,2.5vw,1.5rem)] w-full min-w-0 outline-none page-enter',
                            mainClassName,
                        )}
                    >
                        <div style={maxWidthStyle} className="main-container content-max-width mx-auto w-full">
                            {children}
                        </div>
                    </main>
                </div>

                {footer ? (
                    <footer className="border-t border-border bg-card/40 mt-auto">
                        <div style={maxWidthStyle} className="main-container content-max-width mx-auto w-full px-4 sm:px-6 py-4 text-xs text-muted-foreground">
                            {footer}
                        </div>
                    </footer>
                ) : null}
            </div>
        </div>
    );
});

TopbarLayout.displayName = 'TopbarLayout';
