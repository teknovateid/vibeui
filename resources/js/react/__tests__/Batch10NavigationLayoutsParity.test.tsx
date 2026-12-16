import { fireEvent, render, screen, within } from '@testing-library/react';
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

    it('minifies Nav labels, items, groups, tooltips, and flyouts cleanly inside SidebarLayout behavior="minify"', () => {
        const homeIcon = (
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 10.5 12 3l9 7.5V20h-6v-6H9v6H3z" />
            </svg>
        );
        const folderIcon = (
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 6h7l2 2h9v10H3z" />
            </svg>
        );

        const { container } = render(
            <SidebarLayout
                sidebarId="sb-mini"
                behavior="minify"
                collapsible
                defaultCollapsed
                brand={<span>Mini Brand</span>}
                sidebarContent={
                    <Nav pinnable>
                        <NavPinned items={[{ id: 'pin-home', label: 'Pinned Home', href: '/home', icon: homeIcon }]} />
                        <NavLabel collapsible defaultOpen={false} title="Workspace">
                            <NavItem href="/dashboard" icon={homeIcon} badge="3">
                                Dashboard
                            </NavItem>
                            <NavGroup title="Components" icon={folderIcon}>
                                <NavItem href="/components/button">Button</NavItem>
                                <NavItem href="/components/input">Input</NavItem>
                            </NavGroup>
                        </NavLabel>
                        <NavHistory
                            currentUrl="/recent-1"
                            items={[{ url: '/recent-1', title: 'Recent Page' }]}
                        />
                    </Nav>
                }
            >
                <p>Minified Body</p>
            </SidebarLayout>,
        );

        const aside = container.querySelector('aside#sb-mini')!;
        expect(aside).toHaveClass('is-minified');

        // 1. Headers, pin buttons, chevrons, and inline group submenus carry minified:hidden!
        const workspaceBtn = aside.querySelector('.vibe-nav-label > button')!;
        expect(workspaceBtn.className).toContain('minified:hidden!');

        const pinnedBtn = aside.querySelector('.vibe-nav-pinned > button')!;
        expect(pinnedBtn.className).toContain('minified:hidden!');

        const historyHeader = aside.querySelector('.vibe-nav-history > div')!;
        expect(historyHeader.className).toContain('minified:hidden!');

        const dashLink = screen.getByRole('link', { name: /Dashboard/ });
        const dashPill = dashLink.closest('.vibe-nav-item')!;
        expect(dashLink.querySelector('.minified\\:hidden\\!')).toHaveTextContent('3');
        const pinBtn = dashPill.querySelector('.vibe-nav-pin-btn')!;
        expect(pinBtn.className).toContain('minified:hidden!');

        const groupTrigger = screen.getByRole('button', { name: 'Components' });
        const groupChevron = groupTrigger.querySelector('.vibe-nav-chevron')!;
        expect(groupChevron.getAttribute('class')).toContain('minified:hidden!');

        const inlineGroupCollapsible = document.getElementById(
            aside.querySelector('.vibe-nav-group .vibe-nav-collapsible')!.id,
        )!;
        expect(inlineGroupCollapsible.className).toContain('minified:hidden!');

        // 2. NavItem pills & NavGroup triggers get 44x44 minified icon classes & sr-only labels
        for (const cls of ['minified:w-11!', 'minified:h-11!', 'minified:px-0!', 'minified:justify-center!', 'minified:mx-auto!']) {
            expect(dashPill.className).toContain(cls);
            expect(groupTrigger.className).toContain(cls);
        }
        expect(dashLink.querySelector('span.minified\\:sr-only')).toHaveTextContent('Dashboard');
        expect(groupTrigger.querySelector('span.minified\\:sr-only')).toHaveTextContent('Components');

        // 3a. Collapsed NavLabel lifts aria-hidden/inert while minified so items stay reachable
        const workspaceRegion = document.getElementById(workspaceBtn.getAttribute('aria-controls')!)!;
        expect(workspaceRegion).toHaveAttribute('aria-hidden', 'false');
        expect(workspaceRegion).not.toHaveAttribute('inert');

        // 4. Hovering a minified NavItem opens floating tooltip in document.body & Escape closes it
        fireEvent.mouseEnter(dashPill);
        const tooltip = document.body.querySelector('.vibe-nav-tooltip')!;
        expect(tooltip).toBeInTheDocument();
        expect(tooltip).toHaveTextContent('Dashboard');
        expect(tooltip).toHaveAttribute('aria-hidden', 'true');

        fireEvent.keyDown(window, { key: 'Escape' });
        expect(document.body.querySelector('.vibe-nav-tooltip')).toBeNull();

        // 5. Clicking/hovering a minified NavGroup opens floating flyout in document.body; Escape & link click close it
        fireEvent.click(groupTrigger);
        const flyout = document.body.querySelector('.vibe-nav-flyout')!;
        expect(flyout).toBeInTheDocument();
        expect(flyout).toHaveTextContent('Components');
        const flyoutButtonLink = flyout.querySelector('a[href="/components/button"]')!;
        expect(flyoutButtonLink).toHaveTextContent('Button');

        fireEvent.keyDown(window, { key: 'Escape' });
        expect(document.body.querySelector('.vibe-nav-flyout')).toBeNull();

        fireEvent.mouseEnter(groupTrigger);
        const reopenedFlyout = document.body.querySelector('.vibe-nav-flyout')!;
        expect(reopenedFlyout).toBeInTheDocument();
        fireEvent.click(reopenedFlyout.querySelector('a[href="/components/input"]')!);
        expect(document.body.querySelector('.vibe-nav-flyout')).toBeNull();

        // 3b. Expanding sidebar restores collapsed NavLabel aria-hidden & inert
        fireEvent.click(screen.getByRole('button', { name: 'Expand sidebar' }));
        expect(aside).not.toHaveClass('is-minified');
        expect(workspaceRegion).toHaveAttribute('aria-hidden', 'true');
        expect(workspaceRegion).toHaveAttribute('inert');
    });

    it('snaps SidebarLayout smoothly to minified width live during drag and preserves hysteresis when dragging back open', () => {
        const { container } = render(
            <SidebarLayout
                sidebarId="sb-drag-minify"
                behavior="minify"
                collapsible
                resizable
                defaultSize={260}
                minSize={150}
                minifiedSize={76}
                brand={<span>Drag Brand</span>}
            >
                <p>Body</p>
            </SidebarLayout>,
        );

        const aside = container.querySelector('aside#sb-drag-minify') as HTMLElement;
        const handle = screen.getByRole('separator', { name: 'Resize sidebar' });

        expect(aside).toHaveClass('is-expanded');
        expect(aside.style.width).toBe('260px');

        // 1. Free drag within expanded range updates width 1:1 with no transition lag
        fireEvent.mouseDown(handle, { clientX: 260 });
        fireEvent.mouseMove(window, { clientX: 180 });
        expect(aside).toHaveClass('is-expanded');
        expect(aside.style.width).toBe('180px');
        expect(aside.className).not.toContain('transition-[width]');

        // 2. Dragging across collapse threshold snaps live to minified (76px) with smooth snap transition BEFORE mouseup
        fireEvent.mouseMove(window, { clientX: 100 });
        expect(aside).toHaveClass('is-minified');
        expect(aside.style.width).toBe('76px');
        expect(aside.className).toContain('transition-[width]');

        // 3. Releasing mouse keeps minified state with zero jump
        fireEvent.mouseUp(window);
        expect(aside).toHaveClass('is-minified');
        expect(aside.style.width).toBe('76px');

        // 4. Starting drag on minified handle does NOT pop wide open; hysteresis holds until expand threshold
        fireEvent.mouseDown(handle, { clientX: 76 });
        expect(aside).toHaveClass('is-minified');
        expect(aside.style.width).toBe('76px');

        fireEvent.mouseMove(window, { clientX: 110 });
        expect(aside).toHaveClass('is-minified');
        expect(aside.style.width).toBe('76px');

        // Dragging past expand threshold (125px) snaps smoothly back to expanded live during drag
        fireEvent.mouseMove(window, { clientX: 160 });
        expect(aside).toHaveClass('is-expanded');
        expect(aside.style.width).toBe('160px');
        expect(aside.className).toContain('transition-[width]');
        fireEvent.mouseUp(window);
    });

    it('supports Tailwind-first headerClassName, nested nav groups, right symmetry, Cmd+B, and SidebarClassicLayout footer/clamping parity', () => {
        window.localStorage.setItem(
            'vibe-layout:sb-classic-clamped',
            JSON.stringify({ collapsed: true, width: 9999 }),
        );

        try {
            const { container } = render(
                <>
                    <SidebarLayout
                        sidebarId="sb-right-parity"
                        sidebarPosition="right"
                        shell="floating"
                        collapsible
                        behavior="collapsible"
                        brand={<span>Right Brand</span>}
                        headerClassName="bg-card"
                        subHeader={<div>Modern Subheader</div>}
                        footer={<div>Modern Footer</div>}
                        groups={[
                            {
                                label: 'Manage',
                                items: [
                                    {
                                        label: 'Catalog',
                                        href: '/catalog',
                                        active: true,
                                        children: [{ label: 'Products', href: '/catalog/products', active: true }],
                                    },
                                ],
                            },
                        ]}
                    >
                        <p>Right Body</p>
                    </SidebarLayout>

                    <SidebarClassicLayout
                        sidebarId="sb-classic-clamped"
                        persist
                        minSize={200}
                        maxSize={420}
                        minifiedSize={72}
                        behavior="minify"
                        collapsible
                        brand={<span>Classic Mini Brand</span>}
                        sidebarFooter={<div>Pinned Classic Footer</div>}
                        frameOverlays={<div data-testid="classic-overlay">Overlay</div>}
                        labels={{ expandSidebar: 'Expand Classic Now' }}
                    >
                        <p>Classic Clamped Body</p>
                    </SidebarClassicLayout>

                    <TopbarLayout
                        brand={<span>POS Brand</span>}
                        headerActions={<button type="button">Quick Action</button>}
                        headerClassName="py-3 bg-card"
                        showNav={false}
                        showSheetTrigger={false}
                        showThemeToggle={false}
                        mainScrollId="pos-react-scroll"
                    >
                        <p>POS React Body</p>
                    </TopbarLayout>
                </>,
            );

            // SidebarClassicLayout keeps sidebarFooter rendered when minified & uses labels/frameOverlays
            const classicAside = container.querySelector('aside#sb-classic-clamped') as HTMLElement;
            expect(classicAside).toHaveClass('is-minified');
            expect(classicAside.style.width).toBe('72px');
            expect(within(classicAside).getByText('Pinned Classic Footer')).toBeInTheDocument();
            expect(screen.getByTestId('classic-overlay')).toBeInTheDocument();
            fireEvent.click(screen.getByRole('button', { name: 'Expand Classic Now' }));
            expect(classicAside.style.width).toBe('420px');

            // SidebarLayout right symmetry, nested children, subHeader, footer, and Cmd+B toggle
            const rightAside = container.querySelector('aside#sb-right-parity') as HTMLElement;
            expect(rightAside).toHaveClass('order-2', 'vibe-sheet-right');
            expect(container.querySelector('.shell-floating .shell-frame')).toHaveClass('md:ps-0');
            expect(screen.getByText('Modern Subheader')).toBeInTheDocument();
            expect(screen.getByText('Modern Footer')).toBeInTheDocument();
            expect(within(rightAside).getByRole('link', { name: 'Products' })).toBeInTheDocument();

            fireEvent.keyDown(document, { key: 'b', ctrlKey: true });
            expect(rightAside).toHaveClass('is-collapsed');

            // TopbarLayout supports Tailwind-first headerClassName, headerActions, showNav=false, showSheetTrigger=false, mainScrollId, and content-max-width
            const posHeader = container.querySelector('.layout-topbar header')!;
            expect(posHeader.className).toContain('py-3');
            expect(posHeader.className).toContain('bg-card');
            expect(container.querySelector('.layout-topbar .content-max-width')).not.toBeNull();
            expect(container.querySelector('.layout-sidebar .content-max-width')).not.toBeNull();
            expect(container.querySelector('.layout-sidebar-classic .content-max-width')).not.toBeNull();
            expect(screen.getByRole('button', { name: 'Quick Action' })).toBeInTheDocument();
            expect(container.querySelector('.layout-topbar header nav')).toBeNull();
            expect(container.querySelector('[aria-controls="topbar-menu-sheet"]')).toBeNull();
            expect(document.getElementById('pos-react-scroll')).toBeInTheDocument();
        } finally {
            window.localStorage.removeItem('vibe-layout:sb-classic-clamped');
        }
    });
});
