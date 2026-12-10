import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Breadcrumb } from '../../react/components/Breadcrumb';
import { Button, ButtonGroup } from '../../react/components/Button';
import { Nav, NavGroup, NavItem, NavLabel } from '../../react/components/Nav';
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
            icon={showIcon ? <NavIcon name={item.icon} className="size-4" /> : undefined}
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
            icon={<NavIcon name={entry.icon} className="size-4" />}
            defaultOpen={entry.active}
        >
            {entry.items.map((child) => renderLeaf(child, false))}
        </NavGroup>
    );

    const sidebarContent = (
        <Nav variant="sidebar" indicator className="gap-1.5">
            {payload.navigation.map((section) => (
                <React.Fragment key={section.key}>
                    <NavLabel>{section.title}</NavLabel>
                    <div className="space-y-0.5">
                        {section.items.map((entry) =>
                            entry.kind === 'group' ? renderGroup(entry) : renderLeaf(entry, true),
                        )}
                    </div>
                </React.Fragment>
            ))}
        </Nav>
    );

    const brand = (
        <a
            href={payload.reactHomeUrl}
            onClick={handleSpaClick(payload.reactHomeUrl)}
            className="flex items-center gap-2.5 min-w-0"
        >
            <span className="flex size-8 items-center justify-center rounded-lg bg-primary/10 border border-border/70 p-1.5 shrink-0">
                <img src="/vibe/logo/logo.svg" alt="Vibe UI Logo" className="size-full object-contain" />
            </span>
            <span className="font-bold tracking-tight text-foreground truncate">VibeUI</span>
            <Badge variant="primary" size="xs" className="rounded-full font-mono">
                React
            </Badge>
        </a>
    );

    const stackSwitcher = (
        <ButtonGroup
            variant="surface"
            size="md"
            segmented
            className="w-full grid grid-cols-2 rounded-lg"
            aria-label="Documentation stack"
        >
            <a
                href={payload.bladeHomeUrl}
                className="inline-flex items-center justify-center rounded-md py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
            >
                Blade
            </a>
            <a
                href={payload.reactHomeUrl}
                onClick={handleSpaClick(payload.reactHomeUrl)}
                aria-current="page"
                className="is-active inline-flex items-center justify-center rounded-md py-1.5 text-xs font-semibold text-card-foreground bg-muted transition-colors"
            >
                React
            </a>
        </ButtonGroup>
    );

    const sidebarFooter = (
        <div className="flex items-center justify-between text-[11px] text-muted-foreground">
            <span className="font-medium text-xs text-muted-foreground/80">Vibe UI React</span>
            <span className="font-mono text-[10px] px-1.5 py-0.5 rounded-md bg-card text-muted-foreground font-semibold border border-border/80 dark:bg-muted">
                v{payload.vibeVersion}
            </span>
        </div>
    );

    const headerStart = (
        <div
            className="hidden sm:block min-w-0"
            onClick={(event) => {
                const anchor = (event.target as HTMLElement | null)?.closest('a[href]') as HTMLAnchorElement | null;
                if (anchor) {
                    const href = anchor.getAttribute('href') ?? '';
                    if (href.startsWith('/docs/react') && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
                        event.preventDefault();
                        onNavigate(href);
                    }
                }
            }}
        >
            <Breadcrumb
                showHome={false}
                items={payload.breadcrumbs.map((crumb, idx) => ({
                    label: crumb.name,
                    href: crumb.url,
                    current: idx === payload.breadcrumbs.length - 1,
                }))}
            />
        </div>
    );

    const headerActions = (
        <div className="flex items-center gap-2">
            <Button
                variant="secondary"
                size="sm"
                onClick={() => setSearchOpen(true)}
                className="gap-2 text-xs text-muted-foreground hover:text-foreground"
                aria-label="Open documentation search"
            >
                <svg className="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <span className="hidden sm:inline">Search...</span>
                <kbd className="hidden md:inline-flex px-1.5 py-0.5 rounded border border-border bg-muted font-mono text-[10px]">
                    ⌘K
                </kbd>
            </Button>
        </div>
    );

    return (
        <>
            <SidebarLayout
                brand={brand}
                sidebarHeaderExtra={stackSwitcher}
                sidebarContent={sidebarContent}
                sidebarFooter={sidebarFooter}
                headerStart={headerStart}
                headerActions={headerActions}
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
        </>
    );
}
