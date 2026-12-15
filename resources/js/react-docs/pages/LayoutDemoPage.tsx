import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Button } from '../../react/components/Button';
import { Card } from '../../react/components/Card';
import { Dropdown, DropdownItem, DropdownMenu, DropdownTrigger } from '../../react/components/Dropdown';
import { Stat } from '../../react/components/Stat';
import { useVibeToast } from '../../react/components/Toast';
import { SidebarLayout, type VibeNavGroup, type VibeNavItem } from '../../react/layouts/SidebarLayout';
import { SidebarClassicLayout } from '../../react/layouts/SidebarClassicLayout';
import { TopbarLayout } from '../../react/layouts/TopbarLayout';
import { cn } from '../../react/lib/cn';
import type { DocsLayoutDemoPage, DocsLocaleOption, DocsUiStrings, LocaleCode } from '../types';

export function LayoutDemoPage({
    page,
    locale,
    locales = [],
    ui,
    onNavigate,
    onSwitchLocale,
}: {
    page: DocsLayoutDemoPage;
    locale?: LocaleCode;
    locales?: DocsLocaleOption[];
    ui?: DocsUiStrings;
    onNavigate: (url: string) => void;
    onSwitchLocale?: (code: LocaleCode, url: string) => void;
}) {
    const toast = useVibeToast();
    const [activeSection, setActiveSection] = React.useState<'overview' | 'projects' | 'billing' | 'settings'>('overview');
    const ds = page.demoStrings;
    const layoutName = page.style === 'topbar' ? 'TopbarLayout' : page.style === 'sidebar-classic' ? 'SidebarClassicLayout' : 'SidebarLayout';

    const brand = (
        <div className="flex items-center gap-2">
            <span className="flex size-7 items-center justify-center rounded-lg bg-primary text-primary-foreground text-xs font-bold">
                V
            </span>
            <span className="font-bold tracking-tight text-foreground">Vibe Cloud</span>
        </div>
    );

    const topbarItems: VibeNavItem[] = [
        { label: ds?.overview ?? 'Overview', href: '#overview', active: activeSection === 'overview' },
        { label: ds?.projects ?? 'Projects', href: '#projects', active: activeSection === 'projects', badge: '12' },
        { label: ds?.billing ?? 'Billing', href: '#billing', active: activeSection === 'billing' },
        { label: ds?.settings ?? 'Settings', href: '#settings', active: activeSection === 'settings' },
    ];

    const sidebarGroups: VibeNavGroup[] = [
        {
            label: ds?.workspace ?? 'Workspace',
            items: topbarItems,
        },
        {
            label: ds?.resources ?? 'Resources',
            items: [
                { label: ds?.api_keys ?? 'API Keys', href: '#settings' },
                { label: ds?.audit_logs ?? 'Audit Logs', href: '#overview', badge: ds?.badge_new ?? 'New' },
            ],
        },
    ];

    const activeSectionLabel =
        activeSection === 'projects'
            ? (ds?.projects ?? 'Projects')
            : activeSection === 'billing'
              ? (ds?.billing ?? 'Billing')
              : activeSection === 'settings'
                ? (ds?.settings ?? 'Settings')
                : (ds?.overview ?? 'Overview');

    const renderDemoLink = (item: VibeNavItem, className: string) => (
        <a
            href={item.href}
            aria-current={item.active ? 'page' : undefined}
            className={className}
            onClick={(event) => {
                event.preventDefault();
                const clean = item.href.replace('#', '') as typeof activeSection;
                if (['overview', 'projects', 'billing', 'settings'].includes(clean)) {
                    setActiveSection(clean);
                }
            }}
        >
            <span className="flex-1 truncate">{item.label}</span>
            {item.badge ? (
                <Badge variant="secondary" size="xs" className="rounded-full font-mono">
                    {item.badge}
                </Badge>
            ) : null}
        </a>
    );

    const demoBody = (
        <div className="mx-auto w-full max-w-5xl space-y-6">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="space-y-1">
                    <div className="flex items-center gap-2">
                        <Badge variant="primary" className="font-mono">
                            {page.style}
                        </Badge>
                        <span className="text-xs text-muted-foreground">{page.subtitle}</span>
                    </div>
                    <h1 className="text-2xl font-bold tracking-tight text-foreground">{page.heading}</h1>
                </div>

                <div className="flex items-center gap-2">
                    <Button
                        variant="secondary"
                        onClick={() =>
                            toast.success(
                                ds?.toast_tested
                                    ? ds.toast_tested.replace(':layout', layoutName)
                                    : `Tested interactive action inside ${layoutName}`,
                            )
                        }
                    >
                        {ds?.test_toast ?? 'Test Toast'}
                    </Button>
                    {!page.embed && locales.length > 1 && onSwitchLocale && locale ? (
                        <Dropdown>
                            <DropdownTrigger asChild>
                                <Button variant="secondary" size="sm" aria-label={`${ui?.language ?? 'Language'}: ${locale.toUpperCase()}`}>
                                    {locale.toUpperCase()}
                                </Button>
                            </DropdownTrigger>
                            <DropdownMenu align="end" className="w-36">
                                {locales.map((loc) => (
                                    <DropdownItem
                                        key={loc.code}
                                        onClick={() => {
                                            if (loc.code !== locale) {
                                                onSwitchLocale(loc.code, loc.url);
                                            }
                                        }}
                                        className={cn(
                                            'justify-between',
                                            loc.code === locale && 'font-semibold text-foreground bg-muted/60',
                                        )}
                                    >
                                        <span>{loc.code === 'id' ? 'Indonesia' : 'English'}</span>
                                        <span className="font-mono text-[10px] text-muted-foreground">{loc.label}</span>
                                    </DropdownItem>
                                ))}
                            </DropdownMenu>
                        </Dropdown>
                    ) : null}
                    {!page.embed ? (
                        <Button
                            variant="secondary"
                            href={page.docsUrl}
                            onClick={(event) => {
                                if (!event.metaKey && !event.ctrlKey) {
                                    event.preventDefault();
                                    onNavigate(page.docsUrl);
                                }
                            }}
                        >
                            {page.backToDocsLabel}
                        </Button>
                    ) : null}
                </div>
            </div>

            <Card className="p-5 space-y-4">
                <p className="text-sm text-muted-foreground">{page.switchHint}</p>
                <div className="flex flex-wrap items-center gap-2">
                    {page.options.map((opt) => (
                        <Button
                            key={opt.slug}
                            href={opt.url}
                            variant={page.style === opt.slug ? 'primary' : 'secondary'}
                            onClick={(event) => {
                                if (!event.metaKey && !event.ctrlKey) {
                                    event.preventDefault();
                                    onNavigate(opt.url);
                                }
                            }}
                        >
                            {opt.title}
                        </Button>
                    ))}
                </div>
            </Card>

            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <Stat label={ds?.active_view_label ?? 'Active View'} value={activeSectionLabel} trend="up" change={ds?.active_view_badge ?? 'Interactive'} />
                <Stat label={ds?.layout_shell_label ?? 'Layout Shell'} value={layoutName} />
                <Stat label={ds?.mobile_drawer_label ?? 'Mobile Drawer'} value={ds?.mobile_drawer_value ?? 'Native <dialog>'} />
            </div>

            <Card className="p-6 space-y-2">
                <h2 className="text-lg font-semibold text-foreground">{page.sampleCardTitle}</h2>
                <p className="text-sm text-muted-foreground leading-relaxed">{page.sampleCardDesc}</p>
            </Card>
        </div>
    );

    const sidebarLabels = ui?.shell
        ? {
              openMenu: ui.shell.openMenu,
              collapseSidebar: ui.shell.collapseSidebar,
              expandSidebar: ui.shell.expandSidebar,
              toggleTheme: ui.shell.themeToggle,
              resizeSidebar: ui.shell.resizeSidebar,
          }
        : undefined;

    if (page.style === 'topbar') {
        return (
            <TopbarLayout
                brand={brand}
                items={topbarItems}
                renderLink={renderDemoLink}
                actions={
                    <Button size="xs" variant="primary" onClick={() => toast.info(ds?.deploy_toast ?? 'Deploy action from TopbarLayout')}>
                        {ds?.deploy ?? 'Deploy'}
                    </Button>
                }
            >
                {demoBody}
            </TopbarLayout>
        );
    }

    if (page.style === 'sidebar-classic') {
        return (
            <SidebarClassicLayout
                sidebarId="demo-sidebar-classic"
                brand={brand}
                groups={sidebarGroups}
                renderLink={renderDemoLink}
                labels={sidebarLabels}
                collapsible
                resizable
                persist
                headerActions={
                    <Button
                        size="xs"
                        variant="secondary"
                        onClick={() =>
                            toast.info(
                                ds?.header_action_toast
                                    ? ds.header_action_toast.replace(':layout', 'SidebarClassicLayout')
                                    : 'Action triggered from SidebarClassicLayout header',
                            )
                        }
                    >
                        {ds?.new_release ?? 'New Release'}
                    </Button>
                }
                sidebarFooter={
                    <div className="text-xs text-muted-foreground flex items-center justify-between">
                        <span>{ds?.classic_demo ?? 'Classic Shell Demo'}</span>
                        <Badge variant="outline" size="xs" className="font-mono">
                            v19
                        </Badge>
                    </div>
                }
            >
                {demoBody}
            </SidebarClassicLayout>
        );
    }

    return (
        <SidebarLayout
            sidebarId="demo-sidebar"
            brand={brand}
            groups={sidebarGroups}
            renderLink={renderDemoLink}
            labels={sidebarLabels}
            collapsible
            resizable
            persist
            headerActions={
                <Button
                    size="xs"
                    variant="secondary"
                    onClick={() =>
                        toast.info(
                            ds?.header_action_toast
                                ? ds.header_action_toast.replace(':layout', 'SidebarLayout')
                                : 'Action triggered from SidebarLayout header',
                        )
                    }
                >
                    {ds?.new_release ?? 'New Release'}
                </Button>
            }
            sidebarFooter={
                <div className="text-xs text-muted-foreground flex items-center justify-between">
                    <span>{ds?.react_demo ?? 'React Shell Demo'}</span>
                    <Badge variant="outline" size="xs" className="font-mono">
                        v19
                    </Badge>
                </div>
            }
        >
            {demoBody}
        </SidebarLayout>
    );
}
