@php
    $sidebarCode = <<<'TSX'
import { Link } from '@inertiajs/react';
import { Button, SidebarLayout, type VibeNavGroup } from 'vibeui';

const groups: VibeNavGroup[] = [
  {
    label: 'Workspace',
    items: [
      { label: 'Overview', href: '/dashboard', active: true },
      { label: 'Projects', href: '/projects', badge: '12' },
    ],
  },
];

export function AppShell({ children }: { children: React.ReactNode }) {
  return (
    <SidebarLayout
      brand={<span className="font-bold tracking-tight">Vibe App</span>}
      groups={groups}
      headerActions={<Button variant="primary">New Project</Button>}
      renderLink={(item, className) => (
        <Link href={item.href} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </SidebarLayout>
  );
}
TSX;

    $topbarCode = <<<'TSX'
import { Link } from '@inertiajs/react';
import { TopbarLayout, type VibeNavItem } from 'vibeui';

const items: VibeNavItem[] = [
  { label: 'Overview', href: '/dashboard', active: true },
  { label: 'Billing', href: '/billing' },
  { label: 'Settings', href: '/settings' },
];

export function MarketingShell({ children }: { children: React.ReactNode }) {
  return (
    <TopbarLayout
      brand={<span className="font-bold tracking-tight">Vibe Cloud</span>}
      items={items}
      renderLink={(item, className) => (
        <Link href={item.href} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </TopbarLayout>
  );
}
TSX;

    $inertiaLinkCode = <<<'TSX'
import { Link, usePage } from '@inertiajs/react';
import { SidebarLayout } from 'vibeui';

export function InertiaShell({ children }: { children: React.ReactNode }) {
  const { url } = usePage();
  const groups = [
    {
      label: 'Core',
      items: [
        { label: 'Overview', href: '/app', active: url === '/app' },
        { label: 'Invoices', href: '/app/invoices', active: url.startsWith('/app/invoices') },
      ],
    },
  ];

  return (
    <SidebarLayout
      brand={<span className="font-bold">Acme Rust</span>}
      groups={groups}
      renderLink={(item, className) => (
        <Link href={item.href} aria-current={item.active ? 'page' : undefined} className={className}>
          {item.label}
        </Link>
      )}
    >
      {children}
    </SidebarLayout>
  );
}
TSX;

    $customShellCode = <<<'TSX'
import { Badge, Header, Nav, NavGroup, NavItem, NavLabel } from 'vibeui';

export function StudioShell() {
  return (
    <div className="rounded-xl border border-border overflow-hidden">
      <Header
        variant="bordered"
        brand={<span className="font-bold">Studio Cockpit</span>}
        actions={<Badge variant="secondary" className="rounded-full">Prod v2</Badge>}
      />
      <Nav variant="sidebar" density="compact">
        <NavLabel>Workspace</NavLabel>
        <NavItem active>Overview</NavItem>
        <NavGroup title="Telemetry" defaultOpen>
          <NavItem>Live Traces</NavItem>
          <NavItem>Job Queues</NavItem>
        </NavGroup>
      </Nav>
    </div>
  );
}
TSX;
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.layouts.title')"
    :description="__('docs/react.pages.layouts.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.home'), 'url' => '/'],
        ['name' => __('docs/common.docs'), 'url' => route('docs.index')],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.layouts'), 'url' => route('docs.react.layouts')],
    ]"
    currentRoute="docs.react.layouts"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        badgeVariant="primary"
        secondaryBadge="Sidebar / Topbar"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.layouts.title')"
        :description="__('docs/react.pages.layouts.description')"
        currentRoute="docs.react.layouts"
    />

    <x-docs.ui.section id="shells" :title="__('docs/react.pages.layouts.demo_title')" :description="__('docs/react.pages.layouts.demo_desc')" divider>
        <div class="space-y-6">
            <x-docs.ui.react-preview demo="layout-sidebar" title="SidebarLayout Shell" :code="$sidebarCode" />
            <x-docs.ui.react-preview demo="layout-topbar" title="TopbarLayout Shell" :code="$topbarCode" />
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="inertia-router" :title="__('docs/react.pages.layouts.inertia_title')" :description="__('docs/react.pages.layouts.inertia_desc')" divider>
        <vibe:highlight language="tsx" title="Inertia v3 <Link> Adapter" :lineNumbers="true" :code="$inertiaLinkCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="custom-composition" :title="__('docs/react.pages.layouts.custom_title')" :description="__('docs/react.pages.layouts.custom_desc')" divider>
        <x-docs.ui.react-preview demo="layout-custom" title="Header + Nav + NavGroup Composition" :code="$customShellCode" />
    </x-docs.ui.section>

    <x-docs.ui.section id="guidelines" :title="__('docs/react.pages.layouts.guidelines_title')" divider>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-docs.ui.callout variant="success" :title="__('docs/react.pages.layouts.dos_title')">
                {!! \App\Support\DocsText::inline(__('docs/react.pages.layouts.dos_body')) !!}
            </x-docs.ui.callout>
            <x-docs.ui.callout variant="destructive" :title="__('docs/react.pages.layouts.donts_title')">
                {!! \App\Support\DocsText::inline(__('docs/react.pages.layouts.donts_body')) !!}
            </x-docs.ui.callout>
        </div>
    </x-docs.ui.section>

    <x-docs.ui.section id="api-reference" :title="__('docs/react.pages.layouts.api_title')" :description="__('docs/react.pages.layouts.api_desc')" divider>
        <div class="space-y-8">
            <div class="space-y-2.5">
                <h3 id="layouts-props" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/react.pages.layouts.props_title')) !!}</h3>
                <x-docs.ui.props-table :items="__('docs/react.pages.layouts.sidebar_rows')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="topbar-props" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/react.pages.layouts.topbar_props_title')) !!}</h3>
                <x-docs.ui.props-table :items="__('docs/react.pages.layouts.topbar_rows')" />
            </div>

            <div class="space-y-2.5">
                <h3 id="nav-types" class="text-base font-semibold text-foreground">{!! \App\Support\DocsText::inline(__('docs/react.pages.layouts.nav_types_title')) !!}</h3>
                <x-docs.ui.props-table :items="__('docs/react.pages.layouts.nav_types_rows')" />
            </div>
        </div>
    </x-docs.ui.section>
</x-docs.ui.page>
