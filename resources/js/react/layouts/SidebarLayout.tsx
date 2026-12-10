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

export interface SidebarLayoutProps {
    brand: React.ReactNode;
    groups?: VibeNavGroup[];
    sidebarHeaderExtra?: React.ReactNode;
    sidebarContent?: React.ReactNode;
    headerStart?: React.ReactNode;
    headerActions?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
    collapsible?: boolean;
    collapsed?: boolean;
    defaultCollapsed?: boolean;
    onCollapsedChange?: (collapsed: boolean) => void;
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
    sidebarHeaderExtra,
    sidebarContent,
    headerStart,
    headerActions,
    sidebarFooter,
    collapsible = false,
    collapsed: controlledCollapsed,
    defaultCollapsed = false,
    onCollapsedChange,
    renderLink = DefaultNavLink,
    className,
    children,
}: SidebarLayoutProps) {
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const [uncontrolledCollapsed, setUncontrolledCollapsed] = React.useState(defaultCollapsed);
    const drawerId = React.useId();
    const { isDark, toggle } = useVibeTheme();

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
            <div className="h-14 px-4 flex items-center justify-between gap-2 border-b border-sidebar-border shrink-0">
                {brand}
            </div>
            {sidebarHeaderExtra ? (
                <div className="px-3 pt-3 pb-1 shrink-0">{sidebarHeaderExtra}</div>
            ) : null}
            <div className="flex-1 overflow-y-auto px-3 py-4 scrollbar">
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
                                            'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm transition-colors',
                                            item.active
                                                ? 'bg-primary text-primary-foreground font-medium shadow-2xs'
                                                : 'text-muted-foreground hover:text-foreground hover:bg-muted/70',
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
                <div className="p-3 border-t border-sidebar-border shrink-0">{sidebarFooter}</div>
            ) : null}
        </div>
    );

    return (
        <div className={cn('min-h-dvh flex bg-background text-foreground', className)}>
            <aside
                className={cn(
                    'hidden lg:flex lg:shrink-0 lg:flex-col border-sidebar-border bg-sidebar transition-[width] duration-200',
                    isCollapsed ? 'lg:w-0 lg:overflow-hidden lg:border-r-0' : 'lg:w-64 lg:border-r',
                )}
            >
                <div className="sticky top-0 h-dvh flex flex-col w-64">{navContent}</div>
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

            <div className="flex-1 min-w-0 flex flex-col">
                <header className="h-14 sticky top-0 z-30 flex items-center justify-between gap-3 px-4 sm:px-6 border-b border-border/80 bg-background/85 backdrop-blur-md">
                    <div className="flex items-center gap-2 min-w-0">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            className="lg:hidden"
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
                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="3" rx="2" />
                                    <path d="M9 3v18" />
                                </svg>
                            </Button>
                        ) : null}
                        {headerStart}
                    </div>

                    <div className="flex items-center gap-2">
                        {headerActions}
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
                    </div>
                </header>

                <main className="flex-1 p-4 sm:p-6 lg:p-8">{children}</main>
            </div>
        </div>
    );
}
