import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Button } from '../../react/components/Button';
import { Card } from '../../react/components/Card';
import { Stat } from '../../react/components/Stat';
import { useVibeToast } from '../../react/components/Toast';
import { SidebarLayout, type VibeNavGroup, type VibeNavItem } from '../../react/layouts/SidebarLayout';
import { SidebarClassicLayout } from '../../react/layouts/SidebarClassicLayout';
import { TopbarLayout } from '../../react/layouts/TopbarLayout';
import type { DocsLayoutDemoPage } from '../types';

export function LayoutDemoPage({
    page,
    onNavigate,
}: {
    page: DocsLayoutDemoPage;
    onNavigate: (url: string) => void;
}) {
    const toast = useVibeToast();
    const [activeSection, setActiveSection] = React.useState<'overview' | 'projects' | 'billing' | 'settings'>('overview');

    const brand = (
        <div className="flex items-center gap-2">
            <span className="flex size-7 items-center justify-center rounded-lg bg-primary text-primary-foreground text-xs font-bold">
                V
            </span>
            <span className="font-bold tracking-tight text-foreground">Vibe Cloud</span>
        </div>
    );

    const topbarItems: VibeNavItem[] = [
        { label: 'Overview', href: '#overview', active: activeSection === 'overview' },
        { label: 'Projects', href: '#projects', active: activeSection === 'projects', badge: '12' },
        { label: 'Billing', href: '#billing', active: activeSection === 'billing' },
        { label: 'Settings', href: '#settings', active: activeSection === 'settings' },
    ];

    const sidebarGroups: VibeNavGroup[] = [
        {
            label: 'Workspace',
            items: topbarItems,
        },
        {
            label: 'Resources',
            items: [
                { label: 'API Keys', href: '#settings' },
                { label: 'Audit Logs', href: '#overview', badge: 'New' },
            ],
        },
    ];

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
                            toast.success(`Tested interactive action inside ${page.style === 'topbar' ? 'TopbarLayout' : page.style === 'sidebar-classic' ? 'SidebarClassicLayout' : 'SidebarLayout'}`)
                        }
                    >
                        Test Toast
                    </Button>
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
                <Stat label="Active View" value={activeSection} trend="up" change="Interactive" />
                <Stat label="Layout Shell" value={page.style === 'topbar' ? 'TopbarLayout' : page.style === 'sidebar-classic' ? 'SidebarClassicLayout' : 'SidebarLayout'} />
                <Stat label="Mobile Drawer" value="Native <dialog>" />
            </div>

            <Card className="p-6 space-y-2">
                <h2 className="text-lg font-semibold text-foreground">{page.sampleCardTitle}</h2>
                <p className="text-sm text-muted-foreground leading-relaxed">{page.sampleCardDesc}</p>
            </Card>
        </div>
    );

    if (page.style === 'topbar') {
        return (
            <TopbarLayout
                brand={brand}
                items={topbarItems}
                renderLink={renderDemoLink}
                actions={
                    <Button size="xs" variant="primary" onClick={() => toast.info('Deploy action from TopbarLayout')}>
                        Deploy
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
                collapsible
                resizable
                persist
                headerActions={
                    <Button size="xs" variant="secondary" onClick={() => toast.info('Action triggered from SidebarClassicLayout header')}>
                        New Release
                    </Button>
                }
                sidebarFooter={
                    <div className="text-xs text-muted-foreground flex items-center justify-between">
                        <span>Classic Shell Demo</span>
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
            collapsible
            resizable
            persist
            headerActions={
                <Button size="xs" variant="secondary" onClick={() => toast.info('Action triggered from SidebarLayout header')}>
                    New Release
                </Button>
            }
            sidebarFooter={
                <div className="text-xs text-muted-foreground flex items-center justify-between">
                    <span>React Shell Demo</span>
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
