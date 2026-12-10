import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from '../components/Button';
import { Sheet } from '../components/Sheet';
import { useVibeTheme } from '../hooks/useVibeTheme';

export interface VibeNavItem {
    label: string;
    href: string;
    active?: boolean;
    badge?: string;
    icon?: React.ReactNode;
}

export interface VibeNavGroup {
    label?: string;
    items: VibeNavItem[];
}

export type SidebarShell = 'inset' | 'floating' | 'flush';

export interface SidebarLayoutProps {
    brand: React.ReactNode;
    groups?: VibeNavGroup[];
    shell?: SidebarShell;
    sidebarHeaderExtra?: React.ReactNode;
    sidebarContent?: React.ReactNode;
    headerStart?: React.ReactNode;
    headerActions?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
    collapsible?: boolean;
    collapsed?: boolean;
    defaultCollapsed?: boolean;
    onCollapsedChange?: (collapsed: boolean) => void;
    showThemeToggle?: boolean;
    renderLink?: (item: VibeNavItem, className: string) => React.ReactNode;
    className?: string;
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
    sidebarHeaderExtra,
    sidebarContent,
    headerStart,
    headerActions,
    sidebarFooter,
    collapsible = false,
    collapsed: controlledCollapsed,
    defaultCollapsed = false,
    onCollapsedChange,
    showThemeToggle = true,
    renderLink = DefaultNavLink,
    className,
    children,
}: SidebarLayoutProps) {
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const [uncontrolledCollapsed, setUncontrolledCollapsed] = React.useState(defaultCollapsed);
    const drawerId = React.useId();
    const { isDark, toggle } = useVibeTheme();

    const isInset = shell === 'inset';
    const isFloating = shell === 'floating';
    const isFramed = isInset || isFloating;

    const isCollapsed = controlledCollapsed !== undefined ? controlledCollapsed : uncontrolledCollapsed;
    const toggleCollapsed = () => {
        const next = !isCollapsed;
        if (controlledCollapsed === undefined) {
            setUncontrolledCollapsed(next);
        }
        onCollapsedChange?.(next);
    };

    const navContent = (
        <div className="flex flex-col h-full">
            <div
                className={cn(
                    'h-14 px-4 flex items-center justify-between gap-2 shrink-0',
                    !isInset && 'border-b border-sidebar-border',
                )}
            >
                {brand}
            </div>
            {sidebarHeaderExtra ? (
                <div className="px-3 pt-1 pb-2 shrink-0">{sidebarHeaderExtra}</div>
            ) : null}
            <div className="flex-1 overflow-y-auto px-3 py-2 scrollbar">
                {sidebarContent ? (
                    sidebarContent
                ) : (
                    <nav aria-label="Sidebar navigation" className="space-y-5">
                        {groups.map((group, gIdx) => (
                            <div key={gIdx} className="space-y-1">
                                {group.label ? (
                                    <div className="px-2.5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                                        {group.label}
                                    </div>
                                ) : null}
                                <div className="space-y-0.5">
                                    {group.items.map((item) => {
                                        const linkClass = cn(
                                            'flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm transition-colors',
                                            item.active
                                                ? 'bg-nav-active-bg text-nav-active-fg font-semibold'
                                                : 'text-muted-foreground hover:text-nav-hover-fg hover:bg-nav-hover-bg',
                                        );
                                        return <React.Fragment key={item.href}>{renderLink(item, linkClass)}</React.Fragment>;
                                    })}
                                </div>
                            </div>
                        ))}
                    </nav>
                )}
            </div>
            {sidebarFooter ? (
                <div className={cn('px-3 py-2.5 shrink-0', !isInset && 'border-t border-sidebar-border')}>
                    {sidebarFooter}
                </div>
            ) : null}
        </div>
    );

    return (
        <div
            className={cn(
                'layout-root layout-sidebar',
                isInset ? 'shell-inset' : isFloating ? 'shell-floating' : 'shell-flush',
                'flex h-dvh overflow-hidden w-full text-foreground',
                isFramed
                    ? 'bg-background md:bg-[var(--vibe-shell-bg,color-mix(in_oklab,var(--muted)_45%,var(--background)))] md:py-(--vibe-layout-gap,0.75rem) md:pe-(--vibe-layout-gap,0.75rem)'
                    : 'bg-background',
                isFramed && isCollapsed && 'md:ps-(--vibe-layout-gap,0.75rem)',
                isFloating && 'md:gap-(--vibe-layout-gap,0.75rem) md:ps-(--vibe-layout-gap,0.75rem)',
                className,
            )}
        >
            <aside
                className={cn(
                    'hidden lg:flex lg:shrink-0 lg:flex-col transition-[width] duration-200',
                    isInset && 'bg-transparent border-r-0',
                    isFloating &&
                        'bg-sidebar border border-sidebar-border rounded-[var(--vibe-layout-radius,1.5rem)] shadow-xs',
                    shell === 'flush' && 'border-r border-sidebar-border bg-sidebar',
                    isCollapsed ? 'lg:w-0 lg:overflow-hidden lg:border-0' : 'lg:w-[260px]',
                )}
            >
                <div className="h-full flex flex-col w-[260px] min-h-0">{navContent}</div>
            </aside>

            <Sheet
                id={drawerId}
                open={mobileOpen}
                onOpenChange={setMobileOpen}
                position="left"
                variant="sidebar"
                size="sm"
                title="Navigation"
                className="p-0"
            >
                <div
                    className="-mx-6 -my-4 h-[calc(100dvh-4.5rem)]"
                    onClick={(event) => {
                        const target = event.target as HTMLElement | null;
                        if (target?.closest('a[href]')) {
                            setMobileOpen(false);
                        }
                    }}
                >
                    {navContent}
                </div>
            </Sheet>

            <div
                className={cn(
                    'main-shell flex-1 min-w-0 flex flex-col h-full min-h-0 overflow-y-auto overscroll-y-contain scrollbar bg-background',
                    isFramed &&
                        'md:rounded-[var(--vibe-layout-radius,1.5rem)] md:border md:border-[var(--vibe-shell-border,color-mix(in_oklab,var(--border)_80%,transparent))] md:shadow-[0_1px_3px_0_rgb(0_0_0/0.05),0_1px_2px_-1px_rgb(0_0_0/0.03)]',
                )}
            >
                <header
                    className={cn(
                        'sticky top-0 z-30 h-14 flex items-center justify-between gap-3 px-4 sm:px-6 bg-background shrink-0',
                        !isFramed ? 'border-b border-border/80 bg-background/85 backdrop-blur-md' : 'md:rounded-t-[calc(var(--vibe-layout-radius,1.5rem)-1px)]',
                    )}
                >
                    <div className="flex items-center gap-2 min-w-0">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            className="lg:hidden text-muted-foreground hover:text-foreground"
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
                        {collapsible ? (
                            <Button
                                variant="ghost"
                                size="icon-sm"
                                className="hidden lg:inline-flex text-muted-foreground hover:text-foreground"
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
                        {headerStart}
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

                <main className="flex-1 px-4 sm:px-6 lg:px-8 pb-8 pt-2">
                    <div className="mx-auto w-full max-w-[var(--vibe-layout-content-max-width,1600px)] 2xl:max-w-[1800px]">
                        {children}
                    </div>
                </main>
            </div>
        </div>
    );
}
