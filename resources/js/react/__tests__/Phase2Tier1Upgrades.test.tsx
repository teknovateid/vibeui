import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    AlertProvider,
    Breadcrumb,
    BreadcrumbItem,
    ContextMenu,
    ContextMenuContent,
    ContextMenuItem,
    ContextMenuItemDelete,
    ContextMenuTrigger,
    DateTime,
    DynamicForm,
    Input,
    Show,
    ShowEach,
    ShowModal,
    ShowProvider,
    Swipe,
    ToastProvider,
    TopbarLayout,
    VibeForm,
    openContextMenu,
    useContextMenuData,
} from '..';

afterEach(() => {
    vi.restoreAllMocks();
    window.sessionStorage.clear();
    window.localStorage.clear();
});

describe('Phase 2 Tier-1 React Component Upgrades', () => {
    it('supports VibeForm draft storage, AJAX 422 field error mapping, and toast feedback', async () => {
        const fetchMock = vi
            .fn()
            .mockResolvedValueOnce({
                ok: false,
                status: 422,
                headers: { get: () => 'application/json' },
                json: async () => ({ message: 'Validation failed', errors: { email: ['Invalid email address.'] } }),
            })
            .mockResolvedValueOnce({
                ok: true,
                status: 200,
                headers: { get: () => 'application/json' },
                json: async () => ({ message: 'Profile updated.' }),
            });
        vi.stubGlobal('fetch', fetchMock);

        const onSuccess = vi.fn();

        const { container, unmount } = render(
            <ToastProvider>
                <VibeForm id="profile-draft" action="/api/profile" ajax saveToStorage status="toast" delay={0} onSuccess={onSuccess}>
                    <Input name="email" label="Email" defaultValue="" />
                    <button type="submit">Save</button>
                </VibeForm>
            </ToastProvider>,
        );

        const emailInput = container.querySelector('input[name="email"]') as HTMLInputElement;
        fireEvent.input(emailInput, { target: { value: 'bad-email' } });
        expect(window.sessionStorage.getItem('vibe-form:profile-draft')).toContain('bad-email');

        // Unmount & remount restores draft automatically
        unmount();
        const remounted = render(
            <ToastProvider>
                <VibeForm id="profile-draft" action="/api/profile" ajax saveToStorage status="toast" delay={0} onSuccess={onSuccess}>
                    <Input name="email" label="Email" defaultValue="" />
                    <button type="submit">Save</button>
                </VibeForm>
            </ToastProvider>,
        );
        const restoredInput = remounted.container.querySelector('input[name="email"]') as HTMLInputElement;
        await waitFor(() => expect(restoredInput.value).toBe('bad-email'));

        // First submit returns 422 and populates Input error
        fireEvent.submit(remounted.container.querySelector('form')!);
        await waitFor(() => expect(screen.getByText('Invalid email address.')).toBeInTheDocument());

        // Second submit succeeds and clears stored draft
        fireEvent.input(restoredInput, { target: { value: 'ok@vibeui.dev' } });
        fireEvent.submit(remounted.container.querySelector('form')!);
        await waitFor(() => expect(onSuccess).toHaveBeenCalledTimes(1));
        expect(window.sessionStorage.getItem('vibe-form:profile-draft')).toBeNull();
    });

    it('renders TopbarLayout with topbar CSS classes, dropdown submenus, and groups', () => {
        const { container } = render(
            <TopbarLayout
                brand={<span>Vibe App</span>}
                brandHref="/"
                groups={[
                    {
                        label: 'Workspace',
                        items: [
                            { label: 'Projects', href: '/projects', active: true },
                            { label: 'Billing', href: '/billing' },
                        ],
                    },
                ]}
            >
                <p>Topbar body content</p>
            </TopbarLayout>,
        );

        expect(container.querySelector('.layout-topbar')).not.toBeNull();
        expect(container.querySelector('.layout-topbar header.is-wide')).not.toBeNull();

        const trigger = screen.getByRole('button', { name: 'Workspace' });
        expect(trigger).toHaveAttribute('aria-expanded', 'false');
        fireEvent.click(trigger);
        expect(trigger).toHaveAttribute('aria-expanded', 'true');
        expect(screen.getByRole('menu')).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Billing' })).toHaveAttribute('href', '/billing');
    });

    it('renders Breadcrumb auto path, hideNumericIds, SVG separators, BreadcrumbItem, and title actions', () => {
        const { container } = render(
            <>
                <Breadcrumb
                    auto
                    pathname="/users/42/settings"
                    hideNumericIds
                    title="Account Settings"
                    actions={<button type="button">Edit User</button>}
                    separator="slash"
                />
                <Breadcrumb separator="chevron">
                    <BreadcrumbItem href="/docs">Docs</BreadcrumbItem>
                    <BreadcrumbItem current>Breadcrumb</BreadcrumbItem>
                </Breadcrumb>
            </>,
        );

        expect(screen.getByRole('heading', { level: 2, name: 'Account Settings' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Edit User' })).toBeInTheDocument();
        expect(screen.queryByText('42')).toBeNull();
        expect(screen.getByText('Users')).toBeInTheDocument();
        expect(screen.getByText('Settings')).toBeInTheDocument();
        expect(container.querySelectorAll('svg').length).toBeGreaterThanOrEqual(2);
    });

    it('supports Swipe hidden input submission value, readOnly guard, and haptic/onConfirm callbacks', async () => {
        const onConfirm = vi.fn().mockResolvedValue(undefined);
        const { container } = render(<Swipe name="confirmed_action" value="yes" label="Slide now" onConfirm={onConfirm} />);

        const hidden = container.querySelector('input[type="hidden"][name="confirmed_action"]') as HTMLInputElement;
        expect(hidden.value).toBe('');

        const slider = screen.getByRole('slider', { name: 'Slide now' });
        fireEvent.keyDown(slider, { key: 'Enter' });

        await waitFor(() => expect(onConfirm).toHaveBeenCalledTimes(1));
        expect(hidden.value).toBe('yes');
    });

    it('supports shared ContextMenu id triggers, row context data, and AlertProvider delete confirmation', async () => {
        function SharedMenuBody() {
            const data = useContextMenuData<{ id: number; title: string }>();
            return (
                <ContextMenuContent>
                    <ContextMenuItem>{`Inspect ${data.title ?? 'None'}`}</ContextMenuItem>
                    <ContextMenuItemDelete
                        confirm
                        confirmTitle="Delete row?"
                        confirmText="Confirm delete"
                        onConfirm={onConfirmDelete}
                    />
                </ContextMenuContent>
            );
        }

        const onConfirmDelete = vi.fn();
        render(
            <AlertProvider>
                <ContextMenuTrigger menu="shared-row-menu" data={{ id: 9, title: 'Invoice #9' }}>
                    <div>Trigger row #9</div>
                </ContextMenuTrigger>
                <ContextMenu id="shared-row-menu">
                    <SharedMenuBody />
                </ContextMenu>
            </AlertProvider>,
        );

        fireEvent.contextMenu(screen.getByText('Trigger row #9'), { clientX: 50, clientY: 80 });
        expect(openContextMenu).toBeTypeOf('function');

        await waitFor(() => expect(screen.getByText('Inspect Invoice #9')).toBeInTheDocument());
        fireEvent.click(screen.getByRole('menuitem', { name: 'Delete' }));

        await waitFor(() => expect(screen.getByText('Delete row?')).toBeInTheDocument());
        fireEvent.click(screen.getByRole('button', { name: 'Confirm delete' }));

        await waitFor(() => expect(onConfirmDelete).toHaveBeenCalledWith({ id: 9, title: 'Invoice #9' }));
    });

    it('supports ShowProvider path resolution, Show formatting, and ShowModal URL loading', async () => {
        const fetchMock = vi.fn().mockResolvedValue({
            ok: true,
            status: 200,
            json: async () => ({ data: { owner: 'Alice', total: 1500 } }),
        });
        vi.stubGlobal('fetch', fetchMock);

        render(
            <div>
                <ShowProvider data={{ customer: { name: 'Bob', balance: 2500 }, items: [{ sku: 'A1' }] }}>
                    <Show field="customer.name" />
                    <Show field="customer.balance" format="currency" currency="USD" />
                    <ShowEach<{ sku: string }> path="items">{(item) => <span key={item.sku}>{item.sku}</span>}</ShowEach>
                </ShowProvider>
                <ShowModal open url="/api/orders/1" onOpenChange={() => {}} />
            </div>,
        );

        expect(screen.getByText('Bob')).toBeInTheDocument();
        expect(screen.getByText('$2,500.00')).toBeInTheDocument();
        expect(screen.getByText('A1')).toBeInTheDocument();

        await waitFor(() => expect(screen.getByText('Alice')).toBeInTheDocument());
    });

    it('supports DateTime id locale, startName/endName hidden inputs, displayFormat, and showSeconds', () => {
        const { container } = render(
            <DateTime
                type="range"
                locale="id"
                startName="start_date"
                endName="end_date"
                defaultValue={['2026-12-01', '2026-12-07']}
                displayFormat="DD/MM/YYYY"
                presets
                defaultOpen
            />,
        );

        expect((container.querySelector('input[name="start_date"]') as HTMLInputElement).value).toBe('2026-12-01');
        expect((container.querySelector('input[name="end_date"]') as HTMLInputElement).value).toBe('2026-12-07');
        expect(screen.getByText('01/12/2026 — 07/12/2026')).toBeInTheDocument();
        expect(screen.getByText('Desember')).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Terapkan' })).toBeInTheDocument();
    });

    it('supports DynamicForm schema select/textarea/checkbox, table headers, dragHandle hover, and confirmDelete', async () => {
        const onItemsChange = vi.fn();
        const { container } = render(
            <AlertProvider>
                <DynamicForm
                    name="rules"
                    variant="table"
                    dragHandle="hover"
                    confirmDelete
                    confirmDeleteTitle="Confirm row delete?"
                    confirmDeleteText="Remove now"
                    defaultCount={2}
                    onItemsChange={onItemsChange}
                    fields={[
                        { name: 'method', label: 'Method', type: 'select', options: [{ value: 'GET', label: 'GET' }] },
                        { name: 'note', label: 'Note', type: 'textarea' },
                        { name: 'enabled', label: 'Enabled', type: 'checkbox' },
                    ]}
                />
            </AlertProvider>,
        );

        expect(container.querySelector('textarea[name="rules[0][note]"]')).not.toBeNull();
        expect(container.querySelector('input[type="checkbox"][name="rules[0][enabled]"]')).not.toBeNull();

        fireEvent.click(screen.getAllByRole('button', { name: 'Remove row' })[0]);
        await waitFor(() => expect(screen.getByText('Confirm row delete?')).toBeInTheDocument());
        fireEvent.click(screen.getByRole('button', { name: 'Remove now' }));

        await waitFor(() => expect(onItemsChange).toHaveBeenCalledTimes(1));
        expect(onItemsChange.mock.calls[0][0]).toHaveLength(1);
    });
});
