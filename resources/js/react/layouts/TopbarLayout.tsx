import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from '../components/Button';
import { Sheet } from '../components/Sheet';
import { useVibeTheme } from '../hooks/useVibeTheme';
import type { VibeNavItem } from './SidebarLayout';

export interface TopbarLayoutProps {
    brand: React.ReactNode;
    items: VibeNavItem[];
    actions?: React.ReactNode;
    renderLink?: (item: VibeNavItem, className: string) => React.ReactNode;
    className?: string;
    children: React.ReactNode;
}

export function TopbarLayout({
    brand,
    items,
    actions,
    renderLink,
    className,
    children,
}: TopbarLayoutProps) {
    const [mobileOpen, setMobileOpen] = React.useState(false);
    const { isDark, toggle } = useVibeTheme();

    const drawLink = renderLink ?? ((item: VibeNavItem, linkClass: string) => (
        <a href={item.href} aria-current={item.active ? 'page' : undefined} className={linkClass}>
            {item.label}
        </a>
    ));

    return (
        <div className={cn('min-h-dvh flex flex-col bg-background text-foreground', className)}>
            <header className="sticky top-0 z-30 h-14 border-b border-border/80 bg-background/85 backdrop-blur-md">
                <div className="max-w-7xl mx-auto h-full px-4 sm:px-6 flex items-center justify-between gap-4">
                    <div className="flex items-center gap-6 min-w-0">
                        <Button
                            variant="ghost"
                            size="icon-sm"
                            className="md:hidden"
                            onClick={() => setMobileOpen(true)}
                            aria-label="Open menu"
                        >
                            <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                <line x1="4" x2="20" y1="6" y2="6" />
                                <line x1="4" x2="20" y1="12" y2="12" />
                                <line x1="4" x2="20" y1="18" y2="18" />
                            </svg>
                        </Button>
                        {brand}
                        <nav aria-label="Primary navigation" className="hidden md:flex items-center gap-1">
                            {items.map((item) => (
                                <React.Fragment key={item.href}>
                                    {drawLink(
                                        item,
                                        cn(
                                            'px-3 py-1.5 rounded-lg text-sm transition-colors',
                                            item.active
                                                ? 'bg-muted text-foreground font-medium'
                                                : 'text-muted-foreground hover:text-foreground hover:bg-muted/60',
                                        ),
                                    )}
                                </React.Fragment>
                            ))}
                        </nav>
                    </div>

                    <div className="flex items-center gap-2 shrink-0">
                        {actions}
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
                </div>
            </header>

            <Sheet open={mobileOpen} onOpenChange={setMobileOpen} position="left" size="sm" title="Menu">
                <nav className="flex flex-col gap-1">
                    {items.map((item) => (
                        <React.Fragment key={item.href}>
                            {drawLink(
                                item,
                                cn(
                                    'px-3 py-2 rounded-lg text-sm transition-colors',
                                    item.active ? 'bg-primary text-primary-foreground font-medium' : 'text-foreground hover:bg-muted',
                                ),
                            )}
                        </React.Fragment>
                    ))}
                </nav>
            </Sheet>

            <main className="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6">{children}</main>
        </div>
    );
}
