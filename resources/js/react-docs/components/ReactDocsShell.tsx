import * as React from 'react';
import { Avatar } from '../../react/components/Avatar';
import { Badge } from '../../react/components/Badge';
import { Button, ButtonGroup } from '../../react/components/Button';
import { Dropdown, DropdownItem, DropdownMenu, DropdownSeparator, DropdownTrigger } from '../../react/components/Dropdown';
import { Nav, NavGroup, NavItem, NavLabel } from '../../react/components/Nav';
import { Sheet } from '../../react/components/Sheet';
import { useVibeTheme } from '../../react/hooks/useVibeTheme';
import { SidebarLayout } from '../../react/layouts/SidebarLayout';
import { cn } from '../../react/lib/cn';
import type { DocsNavGroupEntry, DocsNavLeafItem, DocsPayload } from '../types';
import { DocsPagination } from './DocsPagination';
import { DocsSearchModal } from './DocsSearchModal';
import { DocsToc } from './DocsToc';
import { NavIcon } from './navIcons';

export function ReactDocsShell({
    payload,
    loading,
    onNavigate,
    children,
}: {
    payload: DocsPayload;
    loading: boolean;
    onNavigate: (url: string) => void;
    children: React.ReactNode;
}) {
    const [searchOpen, setSearchOpen] = React.useState(false);
    const [notificationsOpen, setNotificationsOpen] = React.useState(false);
    const { isDark, toggle } = useVibeTheme();

    const handleSpaClick = (url: string) => (event: React.MouseEvent<HTMLAnchorElement>) => {
        if (!event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            onNavigate(url);
        }
    };

    const renderLeaf = (item: DocsNavLeafItem, showIcon: boolean) => (
        <NavItem
            key={item.route}
            href={item.url}
            active={item.active}
            icon={showIcon ? <NavIcon name={item.icon} className="size-5" /> : undefined}
            renderLink={({ href, className, children: linkChildren, 'aria-current': ariaCurrent }) => (
                <a
                    href={href}
                    aria-current={ariaCurrent}
                    className={className}
                    onClick={handleSpaClick(item.url)}
                >
                    {linkChildren}
                </a>
            )}
        >
            {item.label}
        </NavItem>
    );

    const renderGroup = (entry: DocsNavGroupEntry) => (
        <NavGroup
            key={entry.label}
            title={entry.label}
            icon={<NavIcon name={entry.icon} className="size-5" />}
            defaultOpen={entry.active}
        >
            {entry.items.map((child) => renderLeaf(child, false))}
        </NavGroup>
    );

    const sidebarContent = (
        <Nav variant="sidebar" className="gap-2">
            {payload.navigation.map((section) => (
                <NavLabel key={section.key} collapsible defaultOpen title={section.title}>
                    {section.items.map((entry) =>
                        entry.kind === 'group' ? renderGroup(entry) : renderLeaf(entry, true),
                    )}
                </NavLabel>
            ))}
        </Nav>
    );

    const brand = (
        <a
            href={payload.reactHomeUrl}
            onClick={handleSpaClick(payload.reactHomeUrl)}
            className="flex items-center gap-2 min-w-0"
        >
            <span className="text-2xl font-bold leading-none tracking-tight text-foreground truncate">
                VibeUI
            </span>
        </a>
    );

    const stackSwitcher = (
        <ButtonGroup
            variant="surface"
            size="md"
            segmented
            className="w-full grid grid-cols-2 rounded-lg p-0.5 text-xs font-medium bg-muted/40"
            aria-label="Documentation stack"
        >
            <a
                href={payload.bladeHomeUrl}
                className="inline-flex items-center justify-center rounded-md px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground transition-colors"
            >
                Blade
            </a>
            <a
                href={payload.reactHomeUrl}
                onClick={handleSpaClick(payload.reactHomeUrl)}
                aria-current="page"
                className="inline-flex items-center justify-center rounded-md px-2.5 py-1.5 text-xs font-semibold bg-card text-foreground shadow-2xs ring-1 ring-border/70 transition-colors"
            >
                React
            </a>
        </ButtonGroup>
    );

    const sidebarFooter = (
        <div className="space-y-2 pb-1">
            <Dropdown className="w-full">
                <DropdownTrigger className="w-full">
                    <div className="w-full flex items-center justify-between p-2.5 rounded-xl bg-card dark:bg-muted/50 text-sidebar-foreground border border-border/80 dark:border-sidebar-border shadow-2xs dark:shadow-none hover:bg-card/80 dark:hover:bg-muted transition-colors cursor-pointer">
                        <div className="flex items-center gap-2 min-w-0">
                            <div className="relative flex shrink-0">
                                <Avatar
                                    size="sm"
                                    src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=75&w=64&h=64&auto=format&fit=crop"
                                    alt="Masum Parvej"
                                />
                                <span className="absolute bottom-0 right-0 size-2 bg-emerald-500 rounded-full ring-2 ring-sidebar" />
                            </div>
                            <div className="flex flex-col text-left min-w-0">
                                <span className="text-xs font-semibold text-sidebar-foreground truncate leading-tight">
                                    Masum Parvej
                                </span>
                                <span className="text-[10px] text-muted-foreground truncate leading-tight mt-0.5">
                                    masum@hugeicons.com
                                </span>
                            </div>
                        </div>
                        <span className="shrink-0 ml-1 inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border border-emerald-300/60 dark:border-emerald-500/30">
                            PRO
                        </span>
                    </div>
                </DropdownTrigger>
                <DropdownMenu align="start" className="w-60">
                    <DropdownItem onClick={() => onNavigate(payload.reactHomeUrl)}>Home</DropdownItem>
                    <DropdownItem onClick={() => onNavigate(`${payload.reactHomeUrl}/layouts`)}>Layouts</DropdownItem>
                    <DropdownSeparator />
                    <DropdownItem onClick={toggle} className="justify-between">
                        <span>Dark mode</span>
                        <span
                            className={cn(
                                'w-8 h-4.5 rounded-full p-0.5 transition-colors inline-flex items-center',
                                isDark ? 'bg-primary justify-end' : 'bg-muted justify-start',
                            )}
                        >
                            <span className="size-3.5 rounded-full bg-background shadow-xs" />
                        </span>
                    </DropdownItem>
                </DropdownMenu>
            </Dropdown>

            <div className="pt-2 flex items-center justify-between text-[11px] text-muted-foreground border-t border-sidebar-border/40">
                <span className="font-medium text-xs text-muted-foreground/80">Vibe UI</span>
                <span className="font-mono text-[10px] px-1.5 py-0.5 rounded-md bg-card text-muted-foreground font-semibold border border-border/80 dark:bg-muted dark:border-sidebar-border/50">
                    v{payload.vibeVersion}
                </span>
            </div>
        </div>
    );

    const headerActions = (
        <div className="flex items-center gap-1.5">
            <Button
                variant="default"
                size="sm"
                onClick={() => setSearchOpen(true)}
                className="inline-flex items-center gap-2 ps-3 pe-1.5 rounded-full text-muted-foreground hover:text-foreground transition-all duration-200 mr-0.5"
                aria-label="Open documentation search"
                title="Quick Search (⌘K / Ctrl+K)"
            >
                <svg className="size-3.5 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <circle cx="11.5" cy="11.5" r="9.5" />
                    <path d="M18.5 18.5L22 22" />
                </svg>
                <span className="hidden sm:inline font-normal leading-none">Search...</span>
                <kbd className="hidden md:inline-flex items-center justify-center gap-0.5 h-5 px-2 rounded-full bg-muted/70 border border-border/80 text-[11px] font-sans font-medium leading-none text-muted-foreground shrink-0">
                    ⌘K
                </kbd>
            </Button>

            <Button
                variant="ghost"
                size="icon-md"
                onClick={() => setNotificationsOpen(true)}
                className="relative text-muted-foreground hover:text-foreground"
                aria-label="Toggle notifications"
                title="Notifications"
            >
                <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                    <path d="M18.7491 9.70957V9.00496C18.7491 5.13623 15.7274 2 12 2C8.27256 2 5.25087 5.13623 5.25087 9.00496V9.70957C5.25087 10.5552 5.00972 11.3818 4.5578 12.0854L3.45036 13.8095C2.43882 15.3843 3.21105 17.5249 4.97036 18.0229C9.57274 19.3257 14.4273 19.3257 19.0296 18.0229C20.789 17.5249 21.5612 15.3843 20.5496 13.8095L19.4422 12.0854C18.9903 11.3818 18.7491 10.5552 18.7491 9.70957Z" />
                    <path strokeLinecap="round" d="M7.5 19C8.15503 20.7478 9.92246 22 12 22C14.0775 22 15.845 20.7478 16.5 19" opacity=".5" />
                </svg>
                <span className="absolute top-2 right-2 size-2 bg-red-500 rounded-full ring-2 ring-background" />
            </Button>
        </div>
    );

    return (
        <>
            <SidebarLayout
                shell="inset"
                brand={brand}
                sidebarHeaderExtra={stackSwitcher}
                sidebarContent={sidebarContent}
                sidebarFooter={sidebarFooter}
                headerActions={headerActions}
                showThemeToggle={false}
                collapsible
            >
                <div
                    className={cn(
                        'mx-auto w-full max-w-7xl grid grid-cols-12 gap-6 lg:gap-10 items-start transition-opacity duration-150',
                        loading && 'opacity-70',
                    )}
                >
                    <div
                        id="docs-content"
                        className="docs-content col-span-12 order-2 md:order-1 md:col-span-9 min-w-0 w-full space-y-12 sm:space-y-14"
                    >
                        {children}

                        <DocsPagination
                            adjacent={payload.adjacent}
                            ui={payload.ui}
                            onNavigate={onNavigate}
                        />
                    </div>

                    <aside className="col-span-12 order-1 md:order-2 md:col-span-3 w-full md:sticky md:top-20">
                        <DocsToc
                            title={payload.ui.tocTitle}
                            pageKey={`${payload.route}:${payload.locale}`}
                        />
                    </aside>
                </div>
            </SidebarLayout>

            <DocsSearchModal
                open={searchOpen}
                onOpenChange={setSearchOpen}
                entries={payload.searchIndex}
                strings={{
                    searchPlaceholder: payload.ui.searchPlaceholder,
                    searchEmptyTitle: payload.ui.searchEmptyTitle,
                }}
                onNavigate={onNavigate}
            />

            <Sheet
                open={notificationsOpen}
                onOpenChange={setNotificationsOpen}
                position="right"
                size="md"
                title={
                    <span className="inline-flex items-center gap-2">
                        <span>Notifications</span>
                        <Badge variant="primary" size="sm" className="rounded-full">
                            2 new
                        </Badge>
                    </span>
                }
            >
                <div className="space-y-2">
                    <div className="p-3 rounded-xl bg-muted/40 border border-border/60 space-y-1">
                        <p className="text-xs font-semibold text-foreground">React Docs SPA Active</p>
                        <p className="text-xs text-muted-foreground">
                            Navigated seamlessly via React 19 shell and interactive Vibe UI components.
                        </p>
                    </div>
                    <div className="p-3 rounded-xl bg-muted/40 border border-border/60 space-y-1">
                        <p className="text-xs font-semibold text-foreground">vibeui v{payload.vibeVersion}</p>
                        <p className="text-xs text-muted-foreground">
                            SidebarLayout inset geometry, Toasts, and Dialog sheets are running live.
                        </p>
                    </div>
                </div>
            </Sheet>
        </>
    );
}
