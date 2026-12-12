import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from '../components/Button';
import { Nav, NavGroup, NavItem, NavLabel } from '../components/Nav';
import { Sheet } from '../components/Sheet';
import { useVibeTheme } from '../hooks/useVibeTheme';
import type { VibeNavGroup, VibeNavItem } from './SidebarLayout';

export interface TopbarLayoutProps {
    brand: React.ReactNode;
    brandHref?: string;
    items?: VibeNavItem[];
    groups?: VibeNavGroup[];
    actions?: React.ReactNode;
    headerStart?: React.ReactNode;
    headerContent?: React.ReactNode;
    navContent?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
    hideThemeToggle?: boolean;
    renderLink?: (item: VibeNavItem, className: string) => React.ReactNode;
    className?: string;
    children: React.ReactNode;
}

function hasActiveBranch(item: VibeNavItem): boolean {
    if (item.active) return true;
    return Boolean(item.children?.some(hasActiveBranch));
}

export function TopbarLayout({
    brand,
    brandHref,
    items = [],
    groups,
    actions,
    headerStart,
    headerContent,
    navContent,
    sidebarFooter,
    hideThemeToggle = false,
    renderLink,
    className,
    children,
}: TopbarLayoutProps) {
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const [openDropdownKey, setOpenDropdownKey] = React.useState<string | null>(null);
    const navBarRef = React.useRef<HTMLElement | null>(null);
    const { isDark, toggle } = useVibeTheme();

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
        if (!openDropdownKey) return;
        const onDocMouseDown = (e: MouseEvent) => {
            if (navBarRef.current && !navBarRef.current.contains(e.target as Node)) {
                setOpenDropdownKey(null);
            }
        };
        const onKeyDown = (e: KeyboardEvent) => {
            if (e.key === 'Escape') setOpenDropdownKey(null);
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

    return (
        <div className={cn('layout-root layout-topbar layout-group-panel shell-horizontal min-h-dvh w-full bg-background text-foreground', className)}>
            <div className="shell-frame relative overflow-x-clip min-h-dvh flex flex-col">
                <header className="topbar-header is-wide sticky-header sticky top-0 z-45 h-15 border-b border-border/80 bg-background/85 backdrop-blur-md">
                    <div className="topbar-inner flex items-center justify-between gap-4 min-h-(--vibe-header-height,3.75rem) h-full max-w-[var(--vibe-layout-content-max-width,1600px)] mx-auto px-[clamp(1rem,2.5vw,1.5rem)]">
                    <div className="flex items-center gap-5 min-w-0">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            className="topbar-sheet-trigger md:hidden shrink-0"
                            onClick={() => setMobileOpen(true)}
                            aria-label="Open menu"
                        >
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <line x1="4" x2="20" y1="6" y2="6" />
                                <line x1="4" x2="20" y1="12" y2="12" />
                                <line x1="4" x2="20" y1="18" y2="18" />
                            </svg>
                        </Button>
                        {brandNode}
                        {headerStart}

                        <nav ref={navBarRef} aria-label="Primary navigation" className="topbar-nav hidden md:flex items-center gap-1">
                            {navContent ?? (
                                <ul className="topbar-menu flex items-center gap-1 list-none m-0 p-0">
                                    {flattenedItems.map((item) => {
                                        const key = item.id ?? `${item.label}-${item.href}`;
                                        const hasChildren = Boolean(item.children && item.children.length > 0);
                                        const isBranchActive = hasActiveBranch(item);
                                        const isOpen = openDropdownKey === key;

                                        if (!hasChildren) {
                                            return (
                                                <li key={key}>
                                                    {drawLink(
                                                        item,
                                                        cn(
                                                            'topbar-link inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors whitespace-nowrap',
                                                            item.active
                                                                ? 'bg-muted text-foreground font-semibold'
                                                                : 'text-muted-foreground hover:text-foreground hover:bg-muted/60',
                                                        ),
                                                    )}
                                                </li>
                                            );
                                        }

                                        return (
                                            <li
                                                key={key}
                                                className={cn('topbar-dropdown relative', isBranchActive && 'is-active')}
                                            >
                                                <button
                                                    type="button"
                                                    aria-expanded={isOpen}
                                                    aria-haspopup="menu"
                                                    onClick={() => setOpenDropdownKey((prev) => (prev === key ? null : key))}
                                                    className={cn(
                                                        'topbar-subtrigger inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors whitespace-nowrap cursor-pointer',
                                                        isBranchActive
                                                            ? 'bg-muted text-foreground font-semibold'
                                                            : 'text-muted-foreground hover:text-foreground hover:bg-muted/60',
                                                    )}
                                                >
                                                    {item.icon ? <span className="size-4 shrink-0 inline-flex items-center">{item.icon}</span> : null}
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
                                                        role="menu"
                                                        className="topbar-submenu absolute left-0 top-full mt-1.5 z-40 min-w-52 rounded-xl border border-border bg-popover text-popover-foreground p-1.5 shadow-xl animate-vibe-fade-up"
                                                    >
                                                        <div className="flex flex-col gap-0.5">
                                                            {item.children?.map((child) => (
                                                                <React.Fragment key={child.id ?? child.href}>
                                                                    {drawLink(
                                                                        child,
                                                                        cn(
                                                                            'topbar-link flex items-center gap-2 px-2.5 py-2 rounded-lg text-sm transition-colors',
                                                                            child.active
                                                                                ? 'bg-nav-active-bg text-nav-active-fg font-semibold'
                                                                                : 'text-muted-foreground hover:text-foreground hover:bg-muted/70',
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
                    </div>

                    {headerContent ? <div className="hidden lg:flex flex-1 max-w-md px-2">{headerContent}</div> : null}

                    <div className="flex items-center gap-2 shrink-0">
                        {actions}
                        {!hideThemeToggle ? (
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
            </header>

            <Sheet
                open={mobileOpen}
                onOpenChange={setMobileOpen}
                variant="sidebar"
                position="left"
                size={300}
                title={brandNode}
                footer={sidebarFooter}
                className="panel-sheet topbar-menu-sheet w-[290px] sm:w-[300px] shadow-2xl"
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
            </Sheet>

            <div
                id="docs-main-scroll"
                style={{ '--docs-toc-top': '5rem', '--docs-subtabs-top': 'var(--vibe-header-height, 3.75rem)' } as React.CSSProperties}
                className="scroll-main vibe-scroll main-shell group/docs has-sticky-header flex-1 min-w-0 w-full scroll-pt-[calc(var(--vibe-header-height,3.75rem)+1rem)]"
            >
                <main className="main-content-wrap p-[clamp(1rem,2.5vw,var(--vibe-layout-content-padding,1.5rem))] w-full min-w-0 outline-none page-enter">
                    <div className="main-container mx-auto w-full max-w-[var(--vibe-layout-content-max-width,1600px)] 2xl:max-w-[1800px]">
                        {children}
                    </div>
                </main>
            </div>
            </div>
        </div>
    );
}
