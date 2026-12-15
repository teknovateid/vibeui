import * as React from 'react';
import { Avatar } from '../../react/components/Avatar';
import { Badge } from '../../react/components/Badge';
import { Button, ButtonGroup } from '../../react/components/Button';
import { Dropdown, DropdownItem, DropdownMenu, DropdownSeparator, DropdownTrigger } from '../../react/components/Dropdown';
import { Nav, NavGroup, NavItem, NavLabel, NavPinned, type PinnedNavEntry } from '../../react/components/Nav';
import { Sheet } from '../../react/components/Sheet';
import { useVibeTheme } from '../../react/hooks/useVibeTheme';
import { SidebarLayout } from '../../react/layouts/SidebarLayout';
import { cn } from '../../react/lib/cn';
import type { DocsNavGroupEntry, DocsNavLeafItem, DocsPayload, LocaleCode } from '../types';
import { DocsPagination } from './DocsPagination';
import { DocsSearchModal } from './DocsSearchModal';
import { DocsToc } from './DocsToc';
import { NavIcon } from './navIcons';

export function ReactDocsShell({
    payload,
    loading,
    onNavigate,
    onSwitchLocale,
    children,
}: {
    payload: DocsPayload;
    loading: boolean;
    onNavigate: (url: string) => void;
    onSwitchLocale: (code: LocaleCode, url: string) => void;
    children: React.ReactNode;
}) {
    const [searchOpen, setSearchOpen] = React.useState(false);
    const [notificationsOpen, setNotificationsOpen] = React.useState(false);
    const [readNotifIds, setReadNotifIds] = React.useState<string[]>([]);
    const [clearedNotifIds, setClearedNotifIds] = React.useState<string[]>([]);
    const { isDark, toggle } = useVibeTheme();
    const shellUi = payload.ui.shell;
    const notifUi = payload.ui.notifications;

    const notifItems = React.useMemo(() => {
        const rawItems = notifUi?.items ?? [
            {
                id: 'notif-spa',
                title: 'React Docs SPA Active',
                desc: 'Navigated seamlessly via React 19 shell and interactive Vibe UI components.',
                time: 'Just now',
                unread: true,
            },
            {
                id: 'notif-version',
                title: `vibeui v${payload.vibeVersion}`,
                desc: 'SidebarLayout inset geometry, Toasts, and Dialog sheets are running live.',
                time: '12m ago',
                unread: true,
            },
        ];
        return rawItems
            .filter((item) => !clearedNotifIds.includes(item.id))
            .map((item) => ({
                ...item,
                unread: item.unread && !readNotifIds.includes(item.id),
            }));
    }, [notifUi, payload.vibeVersion, clearedNotifIds, readNotifIds]);

    const unreadCount = React.useMemo(() => notifItems.filter((item) => item.unread).length, [notifItems]);

    const handleSpaClick = (url: string) => (event: React.MouseEvent<HTMLAnchorElement>) => {
        if (!event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            onNavigate(url);
        }
    };

    const navLeafByRoute = React.useMemo(() => {
        const map = new Map<string, DocsNavLeafItem>();
        for (const section of payload.navigation) {
            for (const entry of section.items) {
                if (entry.kind === 'group') {
                    for (const child of entry.items) {
                        map.set(child.route, child);
                    }
                } else {
                    map.set(entry.route, entry);
                }
            }
        }
        return map;
    }, [payload.navigation]);

    const renderLeaf = (item: DocsNavLeafItem, showIcon: boolean) => (
        <NavItem
            key={item.route}
            href={item.url}
            pinId={item.route}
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
        <Nav
            variant="sidebar"
            pinnable
            maxPin={5}
            storageKey="vibe-react-docs-pinned"
            pinLabel={shellUi?.pin ?? 'Pin'}
            unpinLabel={shellUi?.unpin ?? 'Unpin'}
            className="gap-2"
        >
            <NavPinned
                title={shellUi?.pinned ?? 'Pinned'}
                resolveEntry={(entry: PinnedNavEntry) => {
                    const matched = navLeafByRoute.get(entry.id);
                    if (!matched) return entry;
                    return {
                        ...entry,
                        label: matched.label,
                        href: matched.url,
                        active: matched.active,
                        icon: <NavIcon name={matched.icon} className="size-5" />,
                    };
                }}
                renderLink={({ href, className, children: linkChildren, 'aria-current': ariaCurrent }) => (
                    <a
                        href={href}
                        aria-current={ariaCurrent}
                        className={className}
                        onClick={href ? handleSpaClick(href) : undefined}
                    >
                        {linkChildren}
                    </a>
                )}
            />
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
        <div className="px-1.5 pb-1 minified:hidden">
            <ButtonGroup
                variant="surface"
                className="w-full grid grid-cols-2 rounded-lg p-0.5 text-xs font-medium"
                aria-label={shellUi?.stackLabel ?? 'Documentation Stack'}
            >
                <a
                    href={payload.bladeHomeUrl}
                    className="vibe-button inline-flex items-center justify-center rounded-md px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground transition-colors"
                >
                    {shellUi?.stackBlade ?? 'Blade'}
                </a>
                <a
                    href={payload.reactHomeUrl}
                    onClick={handleSpaClick(payload.reactHomeUrl)}
                    aria-current="page"
                    className="vibe-button inline-flex items-center justify-center rounded-md px-2.5 py-1.5 text-xs font-semibold bg-card text-foreground shadow-2xs ring-1 ring-border/70 transition-colors"
                >
                    {shellUi?.stackReact ?? 'React'}
                </a>
            </ButtonGroup>
        </div>
    );

    const sidebarFooter = (
        <div className="space-y-2 pb-1">
            <div className="w-full px-3 minified:px-0">
                <Dropdown className="w-full">
                    <DropdownTrigger className="w-full">
                        <div className="w-full minified:w-fit minified:mx-auto minified:rounded-full flex items-center justify-between p-3 rounded-lg bg-card dark:bg-muted/50 text-sidebar-foreground border border-border/80 dark:border-sidebar-border shadow-2xs dark:shadow-none hover:bg-card/80 dark:hover:bg-muted transition-colors cursor-pointer minified:p-0 minified:border-none">
                            <div className="flex items-center gap-2 min-w-0">
                                <div className="relative flex shrink-0">
                                    <Avatar
                                        size="sm"
                                        src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=75&w=64&h=64&auto=format&fit=crop"
                                        alt="Masum Parvej"
                                    />
                                    <span className="absolute minified:hidden bottom-0 right-0 size-2 bg-emerald-500 rounded-full ring-2 ring-sidebar" />
                                </div>
                                <div className="flex flex-col text-left min-w-0 minified:hidden">
                                    <span className="text-xs font-semibold text-sidebar-foreground truncate leading-tight">
                                        Masum Parvej
                                    </span>
                                    <span className="text-[10px] text-muted-foreground truncate leading-tight mt-0.5">
                                        masum@hugeicons.com
                                    </span>
                                </div>
                            </div>
                            <span className="shrink-0 minified:hidden ml-1 inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border border-emerald-300/60 dark:border-emerald-500/30">
                                <svg className="size-2.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M13 2 4.09 12.69a1 1 0 0 0 .77 1.64H11l-1 7.67L19.91 11.3a1 1 0 0 0-.77-1.64H13z" />
                                </svg>
                                <span>{shellUi?.proBadge ?? 'PRO'}</span>
                            </span>
                        </div>
                    </DropdownTrigger>
                    <DropdownMenu align="top-start" className="w-64 max-h-[calc(100vh-6rem)] overflow-y-auto scrollbar">
                        <DropdownItem onClick={() => onNavigate(payload.reactHomeUrl)} className="gap-3">
                            <svg className="size-4 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                <path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z" />
                            </svg>
                            <span>{shellUi?.home ?? 'Home'}</span>
                        </DropdownItem>
                        <DropdownItem onClick={() => onNavigate(`${payload.reactHomeUrl}/layouts`)} className="gap-3">
                            <svg className="size-4 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="3" rx="3" />
                                <path d="M9 3v18M3 9h18" />
                            </svg>
                            <span>{shellUi?.layouts ?? 'Layouts'}</span>
                        </DropdownItem>
                        <DropdownItem onClick={() => onNavigate(`${payload.reactHomeUrl}/theming`)} className="gap-3">
                            <svg className="size-4 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                            </svg>
                            <span>{shellUi?.theming ?? 'Theming'}</span>
                        </DropdownItem>
                        <DropdownItem onClick={() => onNavigate(`${payload.reactHomeUrl}/shortcut`)} className="gap-3">
                            <svg className="size-4 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                <rect width="18" height="12" x="3" y="6" rx="2.5" />
                                <path d="M7 10h.01M11 10h.01M15 10h.01M8 14h8" />
                            </svg>
                            <span>{shellUi?.shortcut ?? 'Shortcuts'}</span>
                        </DropdownItem>
                        <DropdownSeparator />
                        <DropdownItem onClick={toggle} className="justify-between gap-3">
                            <span className="inline-flex items-center gap-3">
                                <svg className="size-4 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                                </svg>
                                <span>{shellUi?.darkMode ?? 'Dark mode'}</span>
                            </span>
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
            </div>

            <div className="pt-2.5 px-3 minified:px-0 flex items-center justify-between minified:justify-center text-[11px] text-muted-foreground border-t border-sidebar-border/40 mt-2">
                <span className="font-medium text-xs text-muted-foreground/80 minified:hidden">Vibe UI</span>
                <span className="font-mono text-[10px] px-1.5 py-0.5 rounded-md bg-card text-muted-foreground font-semibold border border-border/80 dark:bg-muted dark:border-sidebar-border/50">
                    v{payload.vibeVersion}
                </span>
            </div>
        </div>
    );

    const headerActions = (
        <div className="flex items-center gap-1.5">
            <Button
                variant="ghost"
                size="icon-md"
                onClick={() => setSearchOpen(true)}
                className="md:hidden text-muted-foreground hover:text-foreground transition-colors"
                aria-label={shellUi?.searchButtonLabel ?? 'Search...'}
                title="Quick Search (⌘K / Ctrl+K)"
            >
                <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <circle cx="11.5" cy="11.5" r="9.5" />
                    <path d="M18.5 18.5L22 22" />
                </svg>
            </Button>

            <Button
                variant="default"
                size="sm"
                onClick={() => setSearchOpen(true)}
                className="hidden md:inline-flex items-center gap-2 ps-3 pe-1.5 rounded-full text-muted-foreground hover:text-foreground transition-all duration-200 mr-0.5"
                aria-label={shellUi?.searchButtonAria ?? 'Open documentation search'}
                title="Quick Search (⌘K / Ctrl+K)"
            >
                <svg className="size-3.5 text-muted-foreground shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                    <circle cx="11.5" cy="11.5" r="9.5" />
                    <path d="M18.5 18.5L22 22" />
                </svg>
                <span className="vibe-text-trim font-normal leading-none">{shellUi?.searchButtonLabel ?? 'Search...'}</span>
                <kbd className="hidden md:inline-flex items-center justify-center gap-0.5 h-5 px-2 rounded-full bg-muted/70 border border-border/80 text-[11px] font-sans font-medium leading-none text-muted-foreground shrink-0">
                    <span className="vibe-text-trim leading-none" aria-hidden="true">⌘</span><span className="vibe-text-trim leading-none">K</span>
                </kbd>
            </Button>

            <Button
                variant="ghost"
                size="icon-md"
                onClick={() => setNotificationsOpen(true)}
                className="relative text-muted-foreground hover:text-foreground"
                aria-label={shellUi?.notifications ?? 'Notifications'}
                title={shellUi?.notifications ?? 'Notifications'}
            >
                <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                    <path d="M18.7491 9.70957V9.00496C18.7491 5.13623 15.7274 2 12 2C8.27256 2 5.25087 5.13623 5.25087 9.00496V9.70957C5.25087 10.5552 5.00972 11.3818 4.5578 12.0854L3.45036 13.8095C2.43882 15.3843 3.21105 17.5249 4.97036 18.0229C9.57274 19.3257 14.4273 19.3257 19.0296 18.0229C20.789 17.5249 21.5612 15.3843 20.5496 13.8095L19.4422 12.0854C18.9903 11.3818 18.7491 10.5552 18.7491 9.70957Z" />
                    <path strokeLinecap="round" d="M7.5 19C8.15503 20.7478 9.92246 22 12 22C14.0775 22 15.845 20.7478 16.5 19" opacity=".5" />
                </svg>
                {unreadCount > 0 ? (
                    <span className="absolute top-2 right-2 size-2 bg-red-500 rounded-full ring-2 ring-background" />
                ) : null}
            </Button>

            {payload.locales.length > 1 ? (
                <Dropdown>
                    <DropdownTrigger asChild>
                        <Button
                            variant="ghost"
                            size="sm"
                            aria-label={`${payload.ui.language}: ${payload.locale.toUpperCase()}`}
                            className="px-2 text-xs font-semibold text-muted-foreground hover:text-foreground gap-1"
                        >
                            <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.6" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
                            </svg>
                            <span>{payload.locale.toUpperCase()}</span>
                        </Button>
                    </DropdownTrigger>
                    <DropdownMenu align="end" className="w-36">
                        {payload.locales.map((loc) => (
                            <DropdownItem
                                key={loc.code}
                                onClick={() => {
                                    if (loc.code !== payload.locale) {
                                        onSwitchLocale(loc.code, loc.url);
                                    }
                                }}
                                className={cn(
                                    'justify-between',
                                    loc.code === payload.locale && 'font-semibold text-foreground bg-muted/60',
                                )}
                            >
                                <span>{loc.code === 'id' ? 'Indonesia' : 'English'}</span>
                                <span className="font-mono text-[10px] text-muted-foreground">{loc.label}</span>
                            </DropdownItem>
                        ))}
                    </DropdownMenu>
                </Dropdown>
            ) : null}
        </div>
    );

    const notificationSheet = (
        <Sheet
            id="notification-sheet"
            open={notificationsOpen}
            onOpenChange={setNotificationsOpen}
            layout="absolute"
            position="right"
            size={400}
            className="panel-sheet w-full sm:max-w-md shadow-2xl"
            title={
                <span className="inline-flex items-center gap-2 font-semibold text-lg text-foreground">
                    <span>{notifUi?.title ?? 'Notifications'}</span>
                    {unreadCount > 0 ? (
                        <sup>
                            <Badge variant="primary" size="sm" className="rounded-full">
                                {(notifUi?.newCount ?? ':count New').replace(':count', String(unreadCount))}
                            </Badge>
                        </sup>
                    ) : null}
                </span>
            }
            footer={
                notifItems.length > 0 ? (
                    <Button
                        variant="primary"
                        className="w-full"
                        disabled={unreadCount === 0}
                        onClick={() => setReadNotifIds(notifItems.map((i) => i.id))}
                    >
                        {notifUi?.markAllRead ?? 'Mark all as read'}
                    </Button>
                ) : undefined
            }
        >
            <div className="p-2 space-y-1">
                {notifItems.length === 0 ? (
                    <div className="py-10 text-center space-y-1">
                        <p className="text-sm font-semibold text-foreground">{notifUi?.emptyTitle ?? 'All caught up!'}</p>
                        <p className="text-xs text-muted-foreground">{notifUi?.emptyDesc ?? 'No new notifications at the moment.'}</p>
                    </div>
                ) : (
                    notifItems.map((item) => (
                        <button
                            key={item.id}
                            type="button"
                            onClick={() =>
                                setReadNotifIds((prev) => (prev.includes(item.id) ? prev : [...prev, item.id]))
                            }
                            className="w-full text-left p-3 rounded-lg hover:bg-muted transition-colors cursor-pointer flex flex-col gap-1"
                        >
                            <div className="flex items-center justify-between w-full">
                                <span className="font-semibold text-xs text-foreground flex items-center gap-1.5">
                                    <span className={cn('size-2 rounded-full shrink-0', item.unread ? 'bg-primary' : 'bg-muted-foreground/40')} />
                                    {item.title}
                                </span>
                                <span className="text-[10px] text-muted-foreground shrink-0">{item.time}</span>
                            </div>
                            <p className="text-xs text-muted-foreground pl-3.5">{item.desc}</p>
                        </button>
                    ))
                )}
            </div>
        </Sheet>
    );

    return (
        <>
            <SidebarLayout
                shell="inset"
                sidebarId="docs-react-sidebar"
                behavior="minify"
                brand={brand}
                sidebarHeaderExtra={stackSwitcher}
                sidebarContent={sidebarContent}
                sidebarFooter={sidebarFooter}
                headerActions={headerActions}
                frameOverlays={notificationSheet}
                showThemeToggle={false}
                labels={{
                    openMenu: shellUi?.openMenu,
                    collapseSidebar: shellUi?.collapseSidebar,
                    expandSidebar: shellUi?.expandSidebar,
                    toggleTheme: shellUi?.themeToggle,
                    resizeSidebar: shellUi?.resizeSidebar,
                }}
                collapsible
                resizable
                persist
                minSize={150}
                maxSize={420}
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

                    <aside className="col-span-12 order-1 md:order-2 md:col-span-3 w-full md:sticky md:top-6 group-has-[header.sticky]/docs:md:top-20">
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
                    searchModal: payload.ui.searchModal,
                }}
                onNavigate={onNavigate}
                onSwitchLocale={onSwitchLocale}
                locale={payload.locale}
                locales={payload.locales}
                currentPath={payload.path}
                onToggleTheme={toggle}
            />
        </>
    );
}
