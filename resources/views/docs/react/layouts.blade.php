@php
    $layoutCode = <<<'TSX'
import { Link } from '@inertiajs/react';
import { SidebarLayout, type VibeNavGroup } from 'vibeui';

const groups: VibeNavGroup[] = [
  {
    label: 'Workspace',
    items: [
      { label: 'Overview', href: '/', active: true },
      { label: 'Billing', href: '/billing' },
    ],
  },
];

export function AppShell({ children }: { children: React.ReactNode }) {
  return (
    <SidebarLayout
      brand={<span className="font-bold">Teknovate</span>}
      groups={groups}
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

    $props = [
        ['brand', 'ReactNode', '—', 'Logo or workspace title rendered inside the sidebar/header brand slot.'],
        ['groups', 'VibeNavGroup[]', '—', 'Grouped navigation items with optional badges, icons, and active state.'],
        ['renderLink', '(item: VibeNavItem, className: string) => ReactNode', '<a>', 'Optional adapter for `@inertiajs/react` `<Link>` or custom routers.'],
        ['headerActions', 'ReactNode', 'undefined', 'Extra toolbar buttons rendered beside the built-in dark mode toggle.'],
        ['sidebarFooter', 'ReactNode', 'undefined', 'Optional sticky footer area inside the desktop sidebar and mobile sheet.'],
    ];
@endphp

<x-docs.ui.page
    :title="__('docs/react.pages.layouts.title')"
    :description="__('docs/react.pages.layouts.description')"
    :breadcrumbs="[
        ['name' => __('docs/common.breadcrumbs.home'), 'url' => '/'],
        ['name' => __('docs/react.pages.group'), 'url' => route('docs.react.index')],
        ['name' => __('docs/react.nav.layouts'), 'url' => route('docs.react.layouts')],
    ]"
    currentRoute="docs.react.layouts"
>
    <x-docs.ui.hero
        :badge="__('docs/react.pages.badge')"
        :group="__('docs/react.groups.get_started')"
        :title="__('docs/react.pages.layouts.title')"
        :description="__('docs/react.pages.layouts.description')"
    />

    <x-docs.ui.section
        id="layouts-preview"
        :title="__('docs/react.pages.layouts.demo_title')"
        :description="__('docs/react.pages.layouts.demo_desc')"
    >
        <x-docs.ui.react-preview demo="layouts-demo" :code="$layoutCode" :center="false" />
    </x-docs.ui.section>

    <x-docs.ui.section id="layouts-props" :title="__('docs/react.pages.layouts.props_title')" divider>
        <x-docs.ui.props-table :items="$props" />
    </x-docs.ui.section>
</x-docs.ui.page>
