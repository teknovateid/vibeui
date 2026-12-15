import { fireEvent, render, screen } from '@testing-library/react';
import * as React from 'react';
import { describe, expect, it, vi } from 'vitest';
import {
    Breadcrumb,
    BreadcrumbItem,
    Nav,
    NavGroup,
    NavHistory,
    NavItem,
    NavLabel,
    NavPinned,
    Pagination,
    SidebarClassicLayout,
    SidebarLayout,
    Toc,
    TocLink,
    TopbarLayout,
} from '../index';

describe('Batch 10: Nav, Breadcrumb, Pagination, Toc & Layouts parity', () => {
    it('supports ref forwarding, aria-controls, controlled NavGroup, and NavHistory removal in Nav', () => {
        const navRef = React.createRef<HTMLElement>();
        const groupRef = React.createRef<HTMLDivElement>();
        const onGroupChange = vi.fn();
        const onRemoveHistory = vi.fn();

        const { container } = render(
            <Nav ref={navRef} pinnable maxPin={3}>
                <NavPinned items={[{ id: 'dash', label: 'Dashboard', href: '/dashboard', active: true }]} />
                <NavLabel collapsible defaultOpen title="Resources">
                    <NavItem href="/docs">Docs</NavItem>
                </NavLabel>
                <NavGroup ref={groupRef} title="Admin" open={false} onOpenChange={onGroupChange}>
                    <NavItem href="/users">Users</NavItem>
                </NavGroup>
                <NavHistory
                    limit={5}
                    currentUrl="/orders/1"
                    items={[
                        { url: '/orders/1', title: 'Order #1' },
                        { url: '/orders/2', title: 'Order #2' },
                    ]}
                    onRemoveItem={onRemoveHistory}
                />
            </Nav>,
        );

        expect(navRef.current).toBeInstanceOf(HTMLElement);
        expect(navRef.current).toHaveAttribute('aria-label', 'Navigation');
        expect(groupRef.current).toBeInstanceOf(HTMLDivElement);

        const labelBtn = screen.getByRole('button', { name: 'Resources' });
        expect(labelBtn).toHaveAttribute('aria-controls');
        expect(labelBtn).toHaveAttribute('aria-expanded', 'true');
        const labelRegion = document.getElementById(labelBtn.getAttribute('aria-controls')!)!;
        expect(labelRegion).toHaveClass('vibe-nav-collapsible', 'is-open', 'is-ready');
        expect(labelRegion).toHaveAttribute('aria-hidden', 'false');
        expect(labelRegion).not.toHaveAttribute('inert');

        const groupBtn = screen.getByRole('button', { name: 'Admin' });
        expect(groupBtn).toHaveAttribute('aria-controls');
        expect(groupBtn).toHaveAttribute('aria-expanded', 'false');
        const groupRegion = document.getElementById(groupBtn.getAttribute('aria-controls')!)!;
        expect(groupRegion).toHaveClass('vibe-nav-collapsible', 'is-ready');
        expect(groupRegion).not.toHaveClass('is-open');
        expect(groupRegion).toHaveAttribute('aria-hidden', 'true');
        expect(groupRegion).toHaveAttribute('inert');
        fireEvent.click(groupBtn);
        expect(onGroupChange).toHaveBeenCalledWith(true);

        fireEvent.click(labelBtn);
        expect(labelBtn).toHaveAttribute('aria-expanded', 'false');
        expect(labelRegion).not.toHaveClass('is-open');
        expect(labelRegion).toHaveAttribute('aria-hidden', 'true');
        expect(labelRegion).toHaveAttribute('inert');

        expect(screen.getByText('2 / 5')).toBeInTheDocument();
        const activeHistLink = screen.getByRole('link', { name: 'Order #1' });
        expect(activeHistLink).toHaveAttribute('aria-current', 'page');

        const removeBtn = container.querySelector('button[aria-label="Remove Order #2 from history"]')!;
        fireEvent.click(removeBtn);
        expect(onRemoveHistory).toHaveBeenCalledWith({ url: '/orders/2', title: 'Order #2' });
    });

    it('supports ref forwarding, custom aria-label, z-index focus lift, and forced-colors underline in Breadcrumb', () => {
        const navRef = React.createRef<HTMLElement>();
        const itemRef = React.createRef<HTMLLIElement>();

        render(
            <Breadcrumb ref={navRef} aria-label="Course path">
                <BreadcrumbItem ref={itemRef} href="/courses">
                    Courses
                </BreadcrumbItem>
                <BreadcrumbItem href="/courses/react" current>
                    React
                </BreadcrumbItem>
            </Breadcrumb>,
        );

        expect(navRef.current).toHaveAttribute('aria-label', 'Course path');
        expect(itemRef.current).toBeInstanceOf(HTMLLIElement);
        const link = screen.getByRole('link', { name: 'Courses' });
        expect(link.className).toContain('focus-visible:z-1');
        const currentLink = screen.getByRole('link', { name: 'React' });
        expect(currentLink).toHaveAttribute('aria-current', 'page');
        expect(currentLink.className).toContain('forced-colors:underline');
    });

    it('supports ref forwarding, aria-current, and non-interactive hidden ellipsis in Pagination', () => {
        const pageRef = React.createRef<HTMLDivElement>();
        const { container } = render(<Pagination ref={pageRef} currentPage={5} lastPage={12} total={180} />);

        expect(pageRef.current).toBeInstanceOf(HTMLDivElement);
        expect(screen.getByRole('button', { name: 'Go to page 5' })).toHaveAttribute('aria-current', 'page');

        const ellipses = Array.from(container.querySelectorAll('button')).filter((b) => b.textContent === '...');
        expect(ellipses.length).toBeGreaterThanOrEqual(1);
        expect(ellipses[0]).toHaveAttribute('aria-hidden', 'true');
        expect(ellipses[0]).toHaveAttribute('tabindex', '-1');
    });

    it('supports ref forwarding, mobile aria-controls, aria-current="location", and heading focus on jump in Toc', () => {
        const tocRef = React.createRef<HTMLElement>();
        const linkRef = React.createRef<HTMLAnchorElement>();
        const heading = document.createElement('h2');
        heading.id = 'api-spec';
        heading.textContent = 'API Spec';
        heading.scrollIntoView = vi.fn();
        document.body.appendChild(heading);

        render(
            <Toc ref={tocRef} collapsible items={[{ id: 'api-spec', label: 'API Spec', depth: 1 }]} />,
        );
        render(
            <Toc>
                <TocLink ref={linkRef} href="#api-spec" active>
                    API Spec
                </TocLink>
            </Toc>,
        );

        expect(tocRef.current).toBeInstanceOf(HTMLElement);
        expect(linkRef.current).toHaveAttribute('aria-current', 'location');

        const toggleBtn = screen.getByRole('button', { name: /On this page/i });
        const mobileId = toggleBtn.getAttribute('aria-controls');
        expect(mobileId).toBeTruthy();
        expect(toggleBtn).toHaveAttribute('aria-expanded', 'false');

        fireEvent.click(toggleBtn);
        expect(toggleBtn).toHaveAttribute('aria-expanded', 'true');
        expect(document.getElementById(mobileId!)).toBeInTheDocument();

        fireEvent.click(screen.getAllByRole('link', { name: 'API Spec' })[0]);
        expect(heading).toHaveAttribute('tabindex', '-1');
        expect(heading).toHaveFocus();
        heading.remove();
    });

    it('renders SidebarLayout, SidebarClassicLayout, and TopbarLayout parity slots, skip links, aria-controls, and keyboard dismissal', () => {
        const sbRef = React.createRef<HTMLDivElement>();
        const classicRef = React.createRef<HTMLDivElement>();
        const topbarRef = React.createRef<HTMLDivElement>();

        render(
            <SidebarLayout
                ref={sbRef}
                sidebarId="sb-main"
                brand={<span>Modern Brand</span>}
                collapsible
                headerCenter={<span>Search Center</span>}
            >
                <p>Modern Body</p>
            </SidebarLayout>,
        );
        expect(sbRef.current).toBeInstanceOf(HTMLDivElement);
        expect(screen.getByText('Search Center')).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Skip to content' })).toHaveAttribute('href', '#vibe-main-content');
        expect(sbRef.current?.querySelector('main#vibe-main-content[tabindex="-1"]')).not.toBeNull();
        expect(screen.getByRole('button', { name: 'Collapse sidebar' })).toHaveAttribute('aria-controls', 'sb-main');

        render(
            <SidebarClassicLayout
                ref={classicRef}
                shell="inset"
                sidebarId="sb-classic"
                brand={<span>Classic Brand</span>}
                headerCenter={<span>Classic Center</span>}
            >
                <p>Classic Body</p>
            </SidebarClassicLayout>,
        );
        expect(classicRef.current).toHaveClass('shell-inset');
        expect(screen.getByText('Classic Center')).toBeInTheDocument();

        render(
            <TopbarLayout
                ref={topbarRef}
                brand={<span>Topbar Brand</span>}
                subHeader={<div>Subheader Ribbon</div>}
                footer={<div>Site Footer</div>}
                items={[
                    {
                        label: 'Modules',
                        href: '/modules',
                        children: [{ label: 'Analytics', href: '/modules/analytics' }],
                    },
                ]}
            >
                <p>Topbar Content</p>
            </TopbarLayout>,
        );

        expect(topbarRef.current).toBeInstanceOf(HTMLDivElement);
        expect(screen.getByText('Subheader Ribbon')).toBeInTheDocument();
        expect(screen.getByText('Site Footer')).toBeInTheDocument();

        const mobileTrigger = topbarRef.current!.querySelector('.topbar-sheet-trigger')!;
        expect(mobileTrigger).toHaveAttribute('aria-controls', 'topbar-menu-sheet');
        expect(mobileTrigger).toHaveAttribute('aria-expanded', 'false');

        const dropdownTrigger = screen.getByRole('button', { name: 'Modules' });
        fireEvent.click(dropdownTrigger);
        expect(dropdownTrigger).toHaveAttribute('aria-expanded', 'true');
        expect(screen.getByRole('menu')).toBeInTheDocument();

        fireEvent.keyDown(document, { key: 'Escape' });
        expect(screen.queryByRole('menu')).toBeNull();
    });
});
