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
    groups: VibeNavGroup[];
    headerActions?: React.ReactNode;
    sidebarFooter?: React.ReactNode;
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
    groups,
    headerActions,
    sidebarFooter,
    renderLink = DefaultNavLink,
    className,
    children,
}: SidebarLayoutProps) {
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const { isDark, toggle } = useVibeTheme();

    const navContent = (
        <div className="flex flex-col h-full">
            <div className="h-14 px-4 flex items-center border-b border-sidebar-border shrink-0">
                {brand}
            </div>
            <nav aria-label="Sidebar navigation" className="flex-1 overflow-y-auto px-3 py-4 space-y-5 scrollbar">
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
            {sidebarFooter ? (
                <div className="p-3 border-t border-sidebar-border shrink-0">{sidebarFooter}</div>
            ) : null}
        </div>
    );

    return (
        <div className={cn('min-h-dvh flex bg-background text-foreground', className)}>
            <aside className="hidden lg:flex lg:w-64 lg:shrink-0 lg:flex-col border-r border-sidebar-border bg-sidebar">
                {navContent}
            </aside>

            <Sheet
                open={mobileOpen}
                onOpenChange={setMobileOpen}
                position="left"
                size="sm"
                title="Navigation"
                className="p-0"
            >
                <div className="-mx-6 -my-4">{navContent}</div>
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
                        >
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <line x1="4" x2="20" y1="6" y2="6" />
                                <line x1="4" x2="20" y1="12" y2="12" />
                                <line x1="4" x2="20" y1="18" y2="18" />
                            </svg>
                        </Button>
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
