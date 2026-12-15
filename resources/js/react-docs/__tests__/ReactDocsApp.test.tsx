import { act, fireEvent, render, screen, waitFor, within } from '@testing-library/react';
import hljs from 'highlight.js';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { AlertProvider, ToastProvider, registerVibeHighlightEngine } from '../../react';
import { REACT_DEMO_REGISTRY } from '../../react/demos';
import { ReactDocsApp } from '../App';
import { DocsInlineText } from '../components/DocsInlineText';
import { DocsPropsTable } from '../components/DocsPropsTable';
import type { DocsFoundationPage, DocsPayload } from '../types';

registerVibeHighlightEngine(hljs);

function makeBaseUi() {
    return {
        home: 'Home',
        docs: 'Docs',
        components: 'Components',
        previous: 'Previous',
        next: 'Next',
        language: 'Language',
        copyLink: 'Copy section link',
        table: {
            prop: 'Prop',
            type: 'Type',
            default: 'Default',
            description: 'Description',
            slot: 'Slot',
            event: 'Event',
            payload: 'Payload',
        },
        preview: {
            preview: 'Preview',
            code: 'Code',
            copy: 'Copy',
            copied: 'Copied!',
            open_in_new_tab: 'Open in new tab',
            toggle_theme: 'Toggle Canvas Theme',
            show_preview: 'Show live preview',
            show_code: 'Show source code',
            desktop_view: 'Desktop view (100%)',
            tablet_view: 'Tablet view (768px)',
            mobile_view: 'Mobile view (375px)',
            theme_auto: 'Auto theme (Follow system)',
            theme_light: 'Test light theme',
            theme_dark: 'Test dark theme',
        },
        openLiveDemo: 'Open Live Demo',
        tocTitle: 'On This Page',
        searchPlaceholder: 'Search components, hooks, or tags...',
        searchEmptyTitle: 'No results found',
    };
}

function makeOverviewPayload(): DocsPayload {
    return {
        route: 'docs.react.index',
        path: '/docs/react',
        locale: 'en',
        locales: [
            { code: 'id', label: 'ID', url: '/locale/id' },
            { code: 'en', label: 'EN', url: '/locale/en' },
        ],
        bladeHomeUrl: '/docs/blade',
        reactHomeUrl: '/docs/react',
        payloadEndpoint: '/docs/react/_payload',
        vibeVersion: '1.0.0',
        ui: makeBaseUi(),
        navigation: [
            {
                key: 'get_started',
                title: 'Get Started',
                items: [
                    { route: 'docs.react.index', url: '/docs/react', icon: 'overview', label: 'Overview', active: true },
                    { route: 'docs.react.layouts', url: '/docs/react/layouts', icon: 'layouts', label: 'Layouts', active: false },
                ],
            },
            {
                key: 'components',
                title: 'Components',
                items: [
                    {
                        kind: 'group',
                        icon: 'input_group',
                        label: 'Input',
                        active: false,
                        items: [
                            { route: 'docs.react.input.index', url: '/docs/react/input', label: 'Standard Input', active: false },
                        ],
                    },
                    { route: 'docs.react.button.index', url: '/docs/react/button', icon: 'button', label: 'Button', active: false },
                    { route: 'docs.react.clipboard.index', url: '/docs/react/clipboard', icon: 'clipboard', label: 'Clipboard', active: false },
                ],
            },
        ],
        searchIndex: [
            {
                route: 'docs.react.index',
                url: '/docs/react',
                label: 'Overview',
                description: 'React 19 UI overview',
                group: 'get_started',
                groupLabel: 'Get Started',
                tag: 'React 19',
            },
            {
                route: 'docs.react.button.index',
                url: '/docs/react/button',
                label: 'Button',
                description: 'Interactive buttons and groups',
                group: 'actions',
                groupLabel: 'Actions & Surfaces',
                tag: '<Button>',
            },
        ],
        breadcrumbs: [
            { name: 'Home', url: '/' },
            { name: 'Docs', url: '/docs/blade' },
            { name: 'Overview', url: '/docs/react' },
        ],
        adjacent: {
            prev: null,
            next: { route: 'docs.react.button.index', url: '/docs/react/button', label: 'Button', tag: '<Button>' },
        },
        page: {
            kind: 'foundation',
            key: 'overview',
            title: 'Vibe UI React Overview',
            description: 'Build fast interfaces with `<Button>` and `SidebarLayout`.',
            hero: {
                badge: 'React 19',
                badgeVariant: 'primary',
                secondaryBadge: 'vibeui',
                group: 'React Docs',
                title: 'Vibe UI React Overview',
                description: 'Build fast interfaces with `<Button>` and `SidebarLayout`.',
                actions: [
                    { label: 'View Button', url: '/docs/react/button', variant: 'primary', spa: true },
                    { label: 'Switch to Blade Docs', url: '/docs/blade', variant: 'secondary', spa: false },
                ],
            },
            callout: {
                variant: 'info',
                title: 'Zero PHP Runtime',
                body: 'Works directly with Vite and React 19.',
            },
            sections: [
                {
                    id: 'catalog',
                    title: 'Complete Component Catalog',
                    description: 'Filter components live.',
                    divider: true,
                    catalogSearch: {
                        placeholder: 'Search components, hooks, or tags...',
                        groups: [
                            {
                                key: 'actions',
                                label: 'Actions & Surfaces',
                                items: [
                                    {
                                        label: 'Button',
                                        description: 'Accessible trigger button',
                                        tag: '<Button>',
                                        url: '/docs/react/button',
                                        route: 'docs.react.button.index',
                                    },
                                    {
                                        label: 'Clipboard',
                                        description: 'Copy text cleanly',
                                        tag: '<Clipboard>',
                                        url: '/docs/react/clipboard',
                                        route: 'docs.react.clipboard.index',
                                    },
                                ],
                            },
                        ],
                    },
                },
            ],
        },
    };
}

function makeButtonPayload(): DocsPayload {
    const base = makeOverviewPayload();
    return {
        ...base,
        route: 'docs.react.button.index',
        path: '/docs/react/button',
        breadcrumbs: [
            { name: 'Home', url: '/' },
            { name: 'Docs', url: '/docs/react' },
            { name: 'Button', url: '/docs/react/button' },
        ],
        adjacent: {
            prev: { route: 'docs.react.index', url: '/docs/react', label: 'Overview', tag: 'React 19' },
            next: { route: 'docs.react.clipboard.index', url: '/docs/react/clipboard', label: 'Clipboard', tag: '<Clipboard>' },
        },
        page: {
            kind: 'component',
            key: 'button',
            route: 'docs.react.button.index',
            groupKey: 'actions',
            title: 'Button',
            description: 'Displays a button or link with Semantic OKLCH variants.',
            hero: {
                badge: 'React 19',
                badgeVariant: 'primary',
                secondaryBadge: '<Button>',
                group: 'Actions & Surfaces',
                title: 'Button',
                description: 'Displays a button or link with Semantic OKLCH variants.',
            },
            heroPreview: {
                id: 'preview-button-overview',
                demo: 'button-overview',
                title: 'Featured Button Preview',
                code: '<Button variant="primary">Save</Button>',
                center: true,
                minHeight: '180px',
            },
            installation: {
                id: 'installation',
                title: 'Installation',
                description: 'Install via `npx vibeui add button`.',
                command: 'npx vibeui add button',
            },
            usage: {
                id: 'usage',
                title: 'Usage',
                description: 'Import Button from `vibeui`.',
                language: 'tsx',
                codeTitle: 'Basic Usage',
                code: "import { Button } from 'vibeui';\n\nexport default () => <Button>Save</Button>;",
            },
            sections: [
                {
                    id: 'variants',
                    title: 'Variants',
                    description: 'Semantic and surface variants.',
                    divider: true,
                    previews: [
                        {
                            id: 'preview-button-variants',
                            demo: 'button-variants',
                            title: 'Variants Gallery',
                            code: '<Button variant="secondary">Cancel</Button>',
                            center: true,
                        },
                    ],
                },
            ],
            apiReference: {
                id: 'api-reference',
                title: 'API Reference',
                description: 'TypeScript props for `<Button>`.',
                tables: [
                    {
                        id: 'api-button',
                        title: 'Button Props',
                        mode: 'props',
                        items: [
                            ['variant', "'primary' | 'secondary' | 'destructive'", "'primary'", 'Visual style variant.'],
                            ['loading', 'boolean | string', 'false', 'Shows spinner state.'],
                        ],
                    },
                ],
            },
        },
    };
}

describe('DocsInlineText', () => {
    it('renders backtick tokens as Badges and escapes raw HTML tags safely', () => {
        render(
            <DocsInlineText text="Use `variant` with <dialog>, <canvas>, and `<b>escaped</b>` while <strong>preserving</strong> bold and <a href='javascript:alert(1)'>bad link</a>." />,
        );

        expect(screen.getByText('variant').closest('.vibe-badge')).not.toBeNull();
        expect(screen.getByText((c) => c.includes('<dialog>, <canvas>'))).toBeInTheDocument();
        expect(screen.getByText('preserving').tagName).toBe('STRONG');
        expect(screen.queryByRole('link', { name: 'bad link' })).toBeNull();
        expect(screen.getByText((content) => content.includes('bad link'))).toBeInTheDocument();
    });
});

describe('DocsPropsTable', () => {
    it('renders union type badges and respects 3-col and 4-col schemas', () => {
        const ui = makeBaseUi().table;
        render(
            <>
                <DocsPropsTable
                    tableStrings={ui}
                    spec={{
                        items: [['variant', "'primary' | 'secondary'", "'primary'", 'Visual tone']],
                    }}
                />
                <DocsPropsTable
                    tableStrings={ui}
                    spec={{
                        headers: ['Rule', 'Avoid', 'Use Instead'],
                        items: [['Pill', '`pill={true}`', '`className="rounded-full"`']],
                    }}
                />
            </>,
        );

        const primaryEls = screen.getAllByText("'primary'");
        expect(primaryEls).toHaveLength(2);
        expect(primaryEls[0].closest('.vibe-badge')).not.toBeNull();
        expect(screen.getByText("'secondary'").closest('.vibe-badge')).not.toBeNull();
        expect(screen.getByText('Rule')).toBeInTheDocument();
        expect(screen.getByText('Use Instead')).toBeInTheDocument();
    });
});

describe('ReactDocsApp SPA navigation & interactive UI', () => {
    beforeEach(() => {
        window.history.replaceState(null, '', '/docs/react');
        vi.restoreAllMocks();
    });

    it('renders sidebar shell, filters catalog live, navigates SPA to Button, and toggles preview controls', async () => {
        const overviewPayload = makeOverviewPayload();
        const buttonPayload = makeButtonPayload();

        const fetchMock = vi.fn().mockImplementation(async (input: RequestInfo | URL) => {
            const url = String(input);
            if (url.includes('path=%2Fdocs%2Freact%2Fbutton')) {
                return new Response(JSON.stringify(buttonPayload), {
                    status: 200,
                    headers: { 'Content-Type': 'application/json' },
                });
            }
            return new Response(JSON.stringify(overviewPayload), {
                status: 200,
                headers: { 'Content-Type': 'application/json' },
            });
        });
        vi.stubGlobal('fetch', fetchMock);

        render(<ReactDocsApp initialPayload={overviewPayload} />);

        // Overview renders with SidebarLayout + Stack Switcher + Search Filter
        expect(screen.getByRole('heading', { level: 1, name: 'Vibe UI React Overview' })).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Blade' })).toHaveAttribute('href', '/docs/blade');

        // Live catalog filtering
        const catalogSection = document.querySelector('section[aria-labelledby="catalog"]')! as HTMLElement;
        const searchInput = within(catalogSection).getByPlaceholderText('Search components, hooks, or tags...');
        fireEvent.change(searchInput, { target: { value: 'Clipboard' } });
        expect(within(catalogSection).getByText('<Clipboard>')).toBeInTheDocument();
        expect(within(catalogSection).queryByText('<Button>')).toBeNull();

        // Collapsible Input group works cleanly inside React Nav
        const inputGroupTrigger = screen.getAllByRole('button', { name: /Input/i })[0];
        fireEvent.click(inputGroupTrigger);
        expect(screen.getAllByText('Standard Input').length).toBeGreaterThan(0);

        // Navigate SPA to Button via sidebar
        const sidebarNavLinks = screen.getAllByRole('link', { name: 'Button' });
        fireEvent.click(sidebarNavLinks[0]);

        await waitFor(() => {
            expect(screen.getByRole('heading', { level: 1, name: 'Button' })).toBeInTheDocument();
        });
        expect(window.location.pathname).toBe('/docs/react/button');
        expect(fetchMock).toHaveBeenCalledTimes(1);

        // Live React demo mounts inside DocsPreview & highlights code on Code tab switch
        const heroPreview = document.getElementById('preview-button-overview')!;
        expect(heroPreview).not.toBeNull();
        expect(within(heroPreview).getByRole('tabpanel')).toBeInTheDocument();

        const previewTab = within(heroPreview).getByRole('tab', { name: /Show live preview/i });
        const codeTab = within(heroPreview).getByRole('tab', { name: /Show source code/i });
        const tablist = within(heroPreview).getByRole('tablist');
        expect(previewTab).toHaveClass('rounded-md');
        expect(codeTab).toHaveClass('rounded-md');
        expect(tablist.className).not.toContain('rounded-');

        fireEvent.click(codeTab);
        expect(codeTab).toHaveAttribute('aria-selected', 'true');
        expect(heroPreview.querySelector('code.hljs')).not.toBeNull();

        // Switch back to Preview and test Tablet viewport & Dark Canvas theme
        fireEvent.click(previewTab);
        fireEvent.click(within(heroPreview).getByRole('button', { name: /Tablet view/i }));
        expect(document.getElementById('preview-button-overview-wrapper')).toHaveStyle({ maxWidth: '768px' });

        fireEvent.click(within(heroPreview).getByRole('button', { name: /Test dark theme/i }));
        const previewPanel = heroPreview.querySelector('[role="tabpanel"]:not([hidden])');
        expect(previewPanel).toHaveClass('dark', 'canvas-theme-dark');
    });

    it('opens Cmd+K search modal, filters results, and supports live LayoutDemoPage switching', () => {
        const layoutDemoPayload: DocsPayload = {
            ...makeOverviewPayload(),
            route: 'docs.react.layouts.demo',
            path: '/docs/react/layouts/demo/topbar',
            page: {
                kind: 'layout-demo',
                key: 'layout-demo',
                style: 'topbar',
                embed: false,
                title: 'Live Layout Switcher Demo — TopbarLayout',
                heading: 'Live Layout Switcher Demo',
                subtitle: 'Previewing topbar',
                switchHint: 'Choose a layout',
                backToDocsLabel: 'Back to Layout Docs',
                docsUrl: '/docs/react/layouts',
                sampleCardTitle: 'Scoped React Shell',
                sampleCardDesc: 'Rendered with real TopbarLayout component.',
                description: 'Live React layout demo',
                options: [
                    { slug: 'sidebar', title: 'SidebarLayout', url: '/docs/react/layouts/demo/sidebar' },
                    { slug: 'topbar', title: 'TopbarLayout', url: '/docs/react/layouts/demo/topbar' },
                ],
            },
        };

        render(<ReactDocsApp initialPayload={layoutDemoPayload} />);
        expect(screen.getByRole('heading', { level: 1, name: 'Live Layout Switcher Demo' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Deploy' })).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Back to Layout Docs' })).toHaveAttribute('href', '/docs/react/layouts');
    });

    it('opens quick search modal via trigger button and filters searchIndex', () => {
        const overviewPayload = makeOverviewPayload();
        render(<ReactDocsApp initialPayload={overviewPayload} />);

        fireEvent.click(screen.getByRole('button', { name: 'Open documentation search' }));
        const modal = screen.getByRole('dialog');
        expect(modal).toHaveAttribute('open');

        const modalSearch = within(modal).getByPlaceholderText('Search components, hooks, or tags...');
        fireEvent.change(modalSearch, { target: { value: 'Button' } });
        expect(within(modal).getByRole('option', { name: /Button/i })).toBeInTheDocument();
    });

    it('switches locale cleanly without page reload and toggles desktop sidebar collapse', async () => {
        const enPayload = makeOverviewPayload();
        const baseOverview = enPayload.page as DocsFoundationPage;
        const idPayload: DocsPayload = {
            ...enPayload,
            locale: 'id',
            page: {
                ...baseOverview,
                title: 'Ringkasan Vibe UI React',
                hero: {
                    ...baseOverview.hero,
                    title: 'Ringkasan Vibe UI React',
                },
            },
        };

        const fetchMock = vi.fn().mockImplementation(async (input: RequestInfo | URL) => {
            const url = String(input);
            if (url.includes('/locale/id')) {
                return new Response('', { status: 200 });
            }
            return new Response(JSON.stringify(idPayload), {
                status: 200,
                headers: { 'Content-Type': 'application/json' },
            });
        });
        vi.stubGlobal('fetch', fetchMock);

        render(<ReactDocsApp initialPayload={enPayload} />);

        const collapseBtn = screen.getByRole('button', { name: 'Collapse sidebar' });
        expect(collapseBtn).toHaveAttribute('aria-expanded', 'true');
        fireEvent.click(collapseBtn);
        expect(screen.getByRole('button', { name: 'Expand sidebar' })).toHaveAttribute('aria-expanded', 'false');

        const idLink = screen.getByRole('link', { name: 'ID' });
        fireEvent.click(idLink);

        await waitFor(() => {
            expect(screen.getByRole('heading', { level: 1, name: 'Ringkasan Vibe UI React' })).toBeInTheDocument();
        });
        expect(document.documentElement.lang).toBe('id');
    });

    it('renders key Vibe UI demo components directly inside React runtime', () => {
        const DataTableDemo = REACT_DEMO_REGISTRY['datatable-overview'];
        const ClipboardBankDemo = REACT_DEMO_REGISTRY['clipboard-bank-account'];
        const CustomShellDemo = REACT_DEMO_REGISTRY['layout-custom'];
        const TokensDemo = REACT_DEMO_REGISTRY['design-system-tokens'];
        const SelectPreselectedDemo = REACT_DEMO_REGISTRY['select-preselected'];

        const { container } = render(
            <ToastProvider>
                <AlertProvider>
                    <DataTableDemo />
                    <ClipboardBankDemo />
                    <CustomShellDemo />
                    <TokensDemo />
                    <SelectPreselectedDemo />
                </AlertProvider>
            </ToastProvider>,
        );

        expect(container.querySelector('table')).not.toBeNull();
        expect(screen.getByText('8801 2345 6789 0120')).toBeInTheDocument();
        expect(screen.getByText('Studio Cockpit')).toBeInTheDocument();
        expect(screen.getByText('--primary')).toBeInTheDocument();
        expect(screen.getByText('--muted')).toBeInTheDocument();
        expect(screen.queryByText('--accent')).toBeNull();
        expect(screen.getByText('Account Status')).toBeInTheDocument();
        expect(screen.getByText('Backend Skills')).toBeInTheDocument();
        expect(screen.queryByText('Department')).toBeNull();
    });

    it('renders a single outer inset vertical scroll container (.scroll-main wrapping .main-shell)', () => {
        const overviewPayload = makeOverviewPayload();
        const { container } = render(<ReactDocsApp initialPayload={overviewPayload} />);

        const layoutRoot = container.querySelector('.layout-sidebar') as HTMLElement | null;
        const scrollMain = container.querySelector('.scroll-main') as HTMLElement | null;
        const mainShell = container.querySelector('.main-shell') as HTMLElement | null;
        const topCap = container.querySelector('.sticky-header-container.shell-top-cap') as HTMLElement | null;
        const bottomCap = container.querySelector('.shell-bottom-cap') as HTMLElement | null;
        const mainEl = mainShell?.querySelector('main') as HTMLElement | null;

        expect(layoutRoot).not.toBeNull();
        expect(layoutRoot).toHaveClass('h-dvh', 'overflow-clip');
        expect(scrollMain).not.toBeNull();
        expect(scrollMain).toHaveClass('overflow-y-auto', 'overscroll-y-contain', 'scrollbar');
        expect(mainShell).not.toBeNull();
        expect(scrollMain?.contains(mainShell)).toBe(true);
        expect(mainShell).not.toHaveClass('overflow-y-auto');
        expect(mainShell).not.toHaveClass('h-full');
        expect(topCap).not.toBeNull();
        expect(bottomCap).not.toBeNull();
        expect(mainEl).toHaveClass('md:overflow-x-clip');
        expect(container.querySelectorAll('.scroll-main')).toHaveLength(1);
    });

    it('renders resizable desktop sidebar with persistent width in React docs shell', () => {
        window.localStorage.clear();
        const overviewPayload = makeOverviewPayload();
        const { container } = render(<ReactDocsApp initialPayload={overviewPayload} />);

        const desktopAside = container.querySelector('.layout-sidebar .vibe-sheet-sidebar') as HTMLElement;
        expect(desktopAside).toHaveStyle({ width: '260px' });
        expect(desktopAside).toHaveClass('overflow-visible');

        const separator = screen.getByRole('separator', { name: 'Resize sidebar' });
        expect(separator).toHaveAttribute('aria-valuemin', '150');
        expect(separator).toHaveAttribute('aria-valuemax', '420');
        expect(separator).toHaveAttribute('aria-valuenow', '260');

        fireEvent.mouseDown(separator, { clientX: 260 });
        expect(desktopAside.className).not.toContain('transition-[width]');
        fireEvent.mouseMove(window, { clientX: 330 });
        expect(desktopAside).toHaveStyle({ width: '330px' });
        fireEvent.mouseUp(window);

        expect(desktopAside.className).toContain('transition-[width]');
        expect(JSON.parse(window.localStorage.getItem('vibe-layout:docs-react-sidebar') ?? '{}')).toEqual({
            collapsed: false,
            width: 330,
        });
    });

    it('switches locale from Quick Search modal without calling /_payload?path=/locale/...', async () => {
        const enPayload = makeOverviewPayload();
        const baseOverview = enPayload.page as DocsFoundationPage;
        const idPayload: DocsPayload = {
            ...enPayload,
            locale: 'id',
            page: {
                ...baseOverview,
                title: 'Ringkasan Vibe UI React (ID)',
                hero: {
                    ...baseOverview.hero,
                    title: 'Ringkasan Vibe UI React (ID)',
                },
            },
        };

        const fetchMock = vi.fn().mockImplementation(async (input: RequestInfo | URL) => {
            const url = String(input);
            if (url.includes('/locale/id')) {
                return new Response('', { status: 200 });
            }
            return new Response(JSON.stringify(idPayload), {
                status: 200,
                headers: { 'Content-Type': 'application/json' },
            });
        });
        vi.stubGlobal('fetch', fetchMock);

        render(<ReactDocsApp initialPayload={enPayload} />);

        fireEvent.click(screen.getByRole('button', { name: 'Open documentation search' }));
        const modal = screen.getByRole('dialog');
        fireEvent.click(within(modal).getByRole('button', { name: /Switch Language/i }));

        await waitFor(() => {
            expect(screen.getByRole('heading', { level: 1, name: 'Ringkasan Vibe UI React (ID)' })).toBeInTheDocument();
        });

        const calledUrls = fetchMock.mock.calls.map(([req]) => String(req));
        expect(calledUrls.some((u) => u === '/locale/id')).toBe(true);
        expect(calledUrls.some((u) => u.includes('%2Flocale%2Fid'))).toBe(false);
    });

    it('renders Indonesian localized strings in LayoutDemoPage when demoStrings are provided', () => {
        const overviewPayload = makeOverviewPayload();
        const layoutDemoPayloadId: DocsPayload = {
            ...overviewPayload,
            locale: 'id',
            page: {
                kind: 'layout-demo',
                key: 'layout-demo',
                style: 'topbar',
                embed: false,
                title: 'Demo Tata Letak — TopbarLayout',
                heading: 'Demo Pengalih Tata Letak',
                subtitle: 'Pratinjau topbar',
                switchHint: 'Pilih tata letak',
                backToDocsLabel: 'Kembali ke Dokumentasi',
                docsUrl: '/docs/react/layouts',
                sampleCardTitle: 'Shell React Terisolasi',
                sampleCardDesc: 'Dirender dengan TopbarLayout.',
                description: 'Demo tata letak React',
                demoStrings: {
                    overview: 'Ringkasan',
                    projects: 'Proyek',
                    billing: 'Penagihan',
                    settings: 'Pengaturan',
                    test_toast: 'Uji Toast',
                    deploy: 'Terbitkan',
                    active_view_label: 'Tampilan Aktif',
                    active_view_badge: 'Interaktif',
                    layout_shell_label: 'Shell Tata Letak',
                    mobile_drawer_label: 'Drawer Seluler',
                    mobile_drawer_value: '<dialog> Native',
                },
                options: [
                    { slug: 'sidebar', title: 'SidebarLayout', url: '/docs/react/layouts/demo/sidebar' },
                    { slug: 'topbar', title: 'TopbarLayout', url: '/docs/react/layouts/demo/topbar' },
                ],
            },
        };

        render(<ReactDocsApp initialPayload={layoutDemoPayloadId} />);
        expect(screen.getByRole('button', { name: 'Uji Toast' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Terbitkan' })).toBeInTheDocument();
        expect(screen.getByText('Tampilan Aktif')).toBeInTheDocument();
    });

    it('renders Skeleton load-more, infinite-scroll, and async modal loading demos', () => {
        const LoadMoreDemo = REACT_DEMO_REGISTRY['skeleton-load-more'];
        const InfiniteScrollDemo = REACT_DEMO_REGISTRY['skeleton-infinite-scroll'];
        const ModalDemo = REACT_DEMO_REGISTRY['skeleton-modal'];

        expect(LoadMoreDemo).toBeDefined();
        expect(InfiniteScrollDemo).toBeDefined();
        expect(ModalDemo).toBeDefined();

        vi.useFakeTimers();
        try {
            const { container } = render(
                <>
                    <LoadMoreDemo />
                    <InfiniteScrollDemo />
                    <ModalDemo />
                </>,
            );

            // Load More demo: starts with 3 items -> clicking Load More appends batch after timer
            expect(screen.getByText('3 / 9')).toBeInTheDocument();
            fireEvent.click(screen.getByRole('button', { name: 'Load More' }));
            expect(container.querySelectorAll('.vibe-skeleton-animated').length).toBeGreaterThan(0);

            act(() => {
                vi.advanceTimersByTime(700);
            });
            expect(screen.getByText('6 / 9')).toBeInTheDocument();

            // Infinite Scroll demo: starts with 5/14 and scrolling near bottom loads next batch
            expect(screen.getByText('5/14')).toBeInTheDocument();
            const scrollContainer = container.querySelector('.overflow-y-auto') as HTMLElement;
            Object.defineProperty(scrollContainer, 'scrollHeight', { value: 600, configurable: true });
            Object.defineProperty(scrollContainer, 'clientHeight', { value: 280, configurable: true });
            Object.defineProperty(scrollContainer, 'scrollTop', { value: 300, configurable: true });
            fireEvent.scroll(scrollContainer);

            act(() => {
                vi.advanceTimersByTime(700);
            });
            expect(screen.getByText('8/14')).toBeInTheDocument();

            // Modal Skeleton demo: opening modal shows skeleton then resolves to member details
            fireEvent.click(screen.getByRole('button', { name: 'Inspect Member in Modal' }));
            const dialog = screen.getByRole('dialog');
            expect(dialog).toHaveAttribute('open');
            expect(dialog.querySelector('[aria-busy="true"]')).not.toBeNull();
            expect(dialog.querySelector('.vibe-skeleton-item')).not.toBeNull();

            act(() => {
                vi.advanceTimersByTime(750);
            });
            expect(dialog.querySelector('[aria-busy="true"]')).toBeNull();
            expect(dialog.querySelector('.vibe-skeleton-item')).toBeNull();
            expect(within(dialog).getByText('Raka Pratama')).toBeInTheDocument();
        } finally {
            vi.useRealTimers();
        }
    });

    it('renders Sound & Audio foundation page with interactive preset channel switcher and MP3 demos', () => {
        const base = makeOverviewPayload();
        const payload = {
            ...base,
            route: 'docs.react.sound',
            path: '/docs/react/sound',
            page: {
                kind: 'foundation' as const,
                key: 'sound',
                title: 'Sound & Audio Feedback',
                description: 'Web Audio presets and bundled MP3 assets.',
                hero: {
                    badge: 'Foundation',
                    badgeVariant: 'primary' as const,
                    secondaryBadge: 'playAudioFeedback()',
                    group: 'Get Started',
                    title: 'Sound & Audio Feedback',
                    description: 'Web Audio presets and bundled MP3 assets.',
                },
                sections: [
                    {
                        id: 'presets',
                        title: 'Web Audio Presets',
                        description: 'Audition chime, pop, and beep presets.',
                        divider: false,
                        demo: 'sound-presets',
                        code: "playAudioFeedback('chime', { channel: 'toast' });",
                    },
                    {
                        id: 'assets',
                        title: 'Bundled MP3 / WAV Assets',
                        description: 'Default MP3 playback.',
                        divider: true,
                        demo: 'sound-assets',
                        code: 'DEFAULT_TOAST_SOUNDS.success',
                    },
                ],
            },
        };

        render(<ReactDocsApp initialPayload={payload} />);

        expect(screen.getByRole('button', { name: 'chime' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'pop' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'beep' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Toast MP3 (Success)' })).toBeInTheDocument();

        fireEvent.click(screen.getByRole('button', { name: 'alert channel' }));
        fireEvent.click(screen.getByRole('button', { name: 'chime' }));
        expect(screen.getByText('chime · alert')).toBeInTheDocument();
    });

    it('renders all Vibe form component showcase demos and opens FormServerPayloadModal on submit', async () => {
        const mockServerResponse = {
            success: true,
            message: 'Formulir berhasil diposting ke FormController!',
            submitted_data: {
                full_name: 'Alex Morgan',
                budget: '12500000',
                department: 'engineering',
            },
            submitted_at: '06:50:00 16 Dec 2026',
        };
        const fetchMock = vi.fn().mockResolvedValue(
            new Response(JSON.stringify(mockServerResponse), {
                status: 200,
                headers: { 'Content-Type': 'application/json' },
            }),
        );
        vi.stubGlobal('fetch', fetchMock);

        try {
            const base = makeOverviewPayload();
            const payload = {
                ...base,
                path: '/docs/react/form',
                route: 'docs.react.form',
                page: {
                    kind: 'component' as const,
                    key: 'form',
                    route: 'docs.react.form',
                    groupKey: 'forms',
                    title: 'Form',
                    description: 'Form submission showcase',
                    hero: {
                        badge: 'Component',
                        badgeVariant: 'primary' as const,
                        secondaryBadge: '<VibeForm>',
                        group: 'Forms',
                        title: 'Form',
                        description: 'Form submission showcase',
                    },
                    sections: [
                        {
                            id: 'all-components',
                            title: 'All Vibe Components in Form',
                            description: 'Complete form controls.',
                            previews: [
                                {
                                    id: 'all-inputs',
                                    title: 'Specialized Inputs & Textareas',
                                    demo: 'form-all-inputs',
                                    code: '<VibeForm />',
                                },
                                {
                                    id: 'all-selection',
                                    title: 'Select, SelectRemote, Choices, Range & DateTime',
                                    demo: 'form-all-selection',
                                    code: '<VibeForm />',
                                },
                                {
                                    id: 'all-rich-media',
                                    title: 'File Uploads, Editor & DynamicForm',
                                    demo: 'form-all-rich-media',
                                    code: '<VibeForm />',
                                },
                            ],
                        },
                    ],
                },
            };

            render(<ReactDocsApp initialPayload={payload} />);

            expect(screen.getByText('Full Name (Input)')).toBeInTheDocument();
            expect(screen.getByText('Assignee (SelectRemote API)')).toBeInTheDocument();
            expect(screen.getByText('Rich Content (Editor)')).toBeInTheDocument();
            expect(screen.getByText('Project Milestones (DynamicForm)')).toBeInTheDocument();

            const submitButtons = screen.getAllByRole('button', { name: /Submit & Inspect Server Data/i });
            expect(submitButtons.length).toBe(3);

            fireEvent.click(submitButtons[0]);

            await waitFor(() => expect(fetchMock).toHaveBeenCalled());
            expect(fetchMock).toHaveBeenCalledWith(
                '/docs/react/form',
                expect.objectContaining({ method: 'POST' }),
            );

            await waitFor(() => expect(screen.getByText('Server Payload Received')).toBeInTheDocument());
            expect(screen.getByText('06:50:00 16 Dec 2026')).toBeInTheDocument();

            fireEvent.click(screen.getByRole('tab', { name: 'Table View' }));
            expect(screen.getByText('full_name')).toBeInTheDocument();
            expect(screen.getByText('12500000')).toBeInTheDocument();
        } finally {
            vi.unstubAllGlobals();
        }
    });
});
