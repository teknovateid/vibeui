import { act, fireEvent, render, screen, waitFor } from '@testing-library/react';
import * as React from 'react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    DynamicForm,
    DynamicFormRow,
    Editable,
    Show,
    ShowEach,
    ShowList,
    ShowModal,
    ShowProvider,
} from '../index';

describe('Batch 9: Editable, DynamicForm & Show parity', () => {
    afterEach(() => {
        vi.unstubAllGlobals();
    });

    it('supports ref forwarding, error ARIA/borders, blur validity parity, and Escape popup precedence in Editable', async () => {
        const hostRef = React.createRef<HTMLDivElement>();
        const onSave = vi.fn().mockResolvedValue(undefined);

        const { container } = render(
            <div>
                <Editable
                    ref={hostRef}
                    id="profile-email"
                    label="Work Email"
                    description="Used for receipts"
                    defaultValue=""
                    type="email"
                    required
                    error="Invalid address"
                    onSave={onSave}
                />
                <Editable
                    id="status-pick"
                    label="Status"
                    type="select"
                    defaultValue="open"
                    options={[
                        { value: 'open', label: 'Open' },
                        { value: 'closed', label: 'Closed' },
                    ]}
                    error="Status error"
                />
            </div>,
        );

        expect(hostRef.current).toBeInstanceOf(HTMLDivElement);
        const emailTrigger = screen.getByRole('button', { name: /Edit Work Email/i });
        expect(emailTrigger).toHaveAttribute('aria-invalid', 'true');
        expect(emailTrigger.className).toContain('border-destructive');
        expect(emailTrigger.getAttribute('aria-describedby')).toContain('profile-email-description');
        expect(emailTrigger.getAttribute('aria-describedby')).toContain('profile-email-error');

        // Enter edit mode on required email input -> built-in input keeps destructive border + single error alert
        fireEvent.click(emailTrigger);
        const emailInput = container.querySelector('input[type="email"]') as HTMLInputElement;
        expect(emailInput.className).toContain('border-destructive');

        // Enter invalid email and blur -> stays in editing mode & rejects invalid input
        fireEvent.change(emailInput, { target: { value: 'not-an-email' } });
        fireEvent.blur(emailInput);
        expect(onSave).not.toHaveBeenCalled();
        expect(container.querySelector('input[type="email"]')).not.toBeNull();

        // Rich Select error inside Editable renders single FieldMessage alert (not duplicated inside Select)
        const statusEditable = container.querySelector('#status-pick')!.closest('.vibe-editable')!;
        expect(statusEditable.querySelectorAll('[role="alert"]')).toHaveLength(1);
        fireEvent.click(screen.getByRole('button', { name: /Edit Status/i }));
        expect(statusEditable.querySelectorAll('[role="alert"]')).toHaveLength(1);
        expect(statusEditable.querySelector('.vibe-select-dropdown')).not.toBeNull();

        // First Escape on inner Select closes inner dropdown while keeping Editable open; second Escape exits Editable
        const innerSelectTrigger = statusEditable.querySelector('.vibe-select-trigger')!;
        fireEvent.keyDown(innerSelectTrigger, { key: 'Escape' });
        expect(statusEditable.querySelector('.vibe-select-dropdown')).toBeNull();
        expect(statusEditable).toHaveClass('is-editing');
        fireEvent.keyDown(document, { key: 'Escape' });
        expect(statusEditable).not.toHaveClass('is-editing');
    });

    it('announces live status on Editable save and sets aria-busy when actions are enabled', async () => {
        let resolveSave!: () => void;
        const onSave = vi.fn(
            () =>
                new Promise<void>((resolve) => {
                    resolveSave = resolve;
                }),
        );

        const { container } = render(
            <Editable label="Title" defaultValue="Alpha" actions onSave={onSave} />,
        );

        fireEvent.click(screen.getByRole('button', { name: /Edit Title/i }));
        const input = screen.getByRole('textbox') as HTMLInputElement;
        fireEvent.change(input, { target: { value: 'Beta' } });

        const saveBtn = screen.getByRole('button', { name: 'Save' });
        fireEvent.click(saveBtn);

        expect(saveBtn).toHaveAttribute('aria-busy', 'true');
        expect(container.firstElementChild).toHaveClass('is-loading');
        expect(container.querySelector('[role="status"]')).toHaveTextContent('Saving...');

        await act(async () => {
            resolveSave();
        });

        await waitFor(() => {
            expect(container.querySelector('[role="status"]')).toHaveTextContent('Saved');
        });
    });

    it('aligns DynamicForm visual chrome, counter badge, ref forwarding, move focus safeguard, and announcements', () => {
        const dfRef = React.createRef<HTMLDivElement>();
        const rowRef = React.createRef<HTMLDivElement>();

        const { container } = render(
            <div>
                <DynamicForm
                    ref={dfRef}
                    label="Routes"
                    description="API routes"
                    required
                    max={3}
                    itemsLabel="routes"
                    maxReachedText="Limit reached"
                    defaultItems={[
                        { id: 'r1', path: '/a', runAt: '09:00' },
                        { id: 'r2', path: '/b', runAt: '10:00' },
                    ]}
                    fields={[
                        { name: 'path', label: 'Path' },
                        { name: 'runAt', label: 'Run At', type: 'time', clearable: true },
                    ]}
                />
                <DynamicFormRow ref={rowRef} index={0} total={1} title="Standalone Row">
                    <div>Body</div>
                </DynamicFormRow>
            </div>,
        );

        expect(dfRef.current).toBeInstanceOf(HTMLDivElement);
        expect(rowRef.current).toBeInstanceOf(HTMLDivElement);
        expect(screen.getByText('max: 3')).toBeInTheDocument();
        expect(screen.getByText('/3')).toBeInTheDocument();
        expect(container.querySelector('.vibe-dynamic-form-card')?.className).not.toContain('overflow-hidden');

        // Reordering row 0 down to last position disables its Move Down button and safeguards focus onto Move Up
        const moveDownButtons = screen.getAllByRole('button', { name: 'Move row down' });
        fireEvent.click(moveDownButtons[0]);

        const updatedMoveUpButtons = screen.getAllByRole('button', { name: 'Move row up' });
        expect(updatedMoveUpButtons[1]).toHaveFocus();
        expect(dfRef.current?.querySelector('[role="status"]')).toHaveTextContent('Moved row to position 2 of 2.');

        // Collapse toggles aria-expanded on the header toolbar button
        const collapseBtn = screen.getAllByRole('button', { name: 'Collapse row' })[0];
        expect(collapseBtn).toHaveAttribute('aria-expanded', 'true');
        fireEvent.click(collapseBtn);
        expect(screen.getAllByRole('button', { name: 'Expand row' })[0]).toHaveAttribute('aria-expanded', 'false');

        // Adding 3rd item reaches max and displays maxReachedText
        fireEvent.click(screen.getByRole('button', { name: 'Add row' }));
        expect(screen.getByText('Limit reached')).toBeInTheDocument();
    });

    it('aligns Show, ShowEach, ShowList, and ShowModal safety, refs, semantic list empty state, and AbortController cleanup', async () => {
        const showRef = React.createRef<HTMLElement>();
        const listRef = React.createRef<HTMLDListElement>();
        const eachRef = React.createRef<HTMLElement>();

        const fetchSpy = vi.fn().mockImplementation(
            (_url: string, init?: RequestInit) =>
                new Promise((resolve, reject) => {
                    init?.signal?.addEventListener('abort', () => {
                        reject(Object.assign(new Error('Aborted'), { name: 'AbortError' }));
                    });
                    setTimeout(() => {
                        resolve({
                            ok: true,
                            status: 200,
                            json: async () => ({ data: { title: 'Order #99' } }),
                        });
                    }, 50);
                }),
        );
        vi.stubGlobal('fetch', fetchSpy);

        const { rerender, unmount } = render(
            <div>
                <ShowProvider data={{ site: 'https://vibe.test', bad: 'javascript:alert(1)' }}>
                    <Show ref={showRef} field="__proto__" empty="Blocked" />
                    <Show as="a" field="site" attr="href">
                        Visit
                    </Show>
                    <Show as="a" field="bad" attr="href">
                        Unsafe
                    </Show>
                    <ShowEach<{ label: string }> ref={eachRef} as="ul" path="missing" empty="Empty UL">
                        {(item) => <li key={item.label}>{item.label}</li>}
                    </ShowEach>
                </ShowProvider>
                <ShowList ref={listRef} fields={[{ label: 'Note', value: '' }]} />
                <ShowModal
                    open
                    url="/api/orders/99"
                    headers={{ 'X-Trace': '1' }}
                    mapDataToFields={(r) => [{ label: 'Title', value: String(r.title) }]}
                    onOpenChange={() => {}}
                />
            </div>,
        );

        expect(showRef.current).toBeInstanceOf(HTMLSpanElement);
        expect(listRef.current).toBeInstanceOf(HTMLDListElement);
        expect(eachRef.current).toBeInstanceOf(HTMLUListElement);
        expect(showRef.current).toHaveTextContent('Blocked');
        expect(screen.getByText('Visit').closest('a')).toHaveAttribute('href', 'https://vibe.test');
        expect(screen.getByText('Unsafe').closest('a')).not.toHaveAttribute('href');
        expect(eachRef.current?.querySelector('li.vibe-show-empty')).toHaveTextContent('Empty UL');
        expect(screen.getByText('—')).toBeInTheDocument();

        // Inline headers / callback props across re-render of the same ShowModal instance should NOT re-trigger fetch
        rerender(
            <div>
                <ShowProvider data={{ site: 'https://vibe.test', bad: 'javascript:alert(1)' }}>
                    <Show ref={showRef} field="__proto__" empty="Blocked" />
                    <Show as="a" field="site" attr="href">
                        Visit
                    </Show>
                    <Show as="a" field="bad" attr="href">
                        Unsafe
                    </Show>
                    <ShowEach<{ label: string }> ref={eachRef} as="ul" path="missing" empty="Empty UL">
                        {(item) => <li key={item.label}>{item.label}</li>}
                    </ShowEach>
                </ShowProvider>
                <ShowList ref={listRef} fields={[{ label: 'Note', value: '' }]} />
                <ShowModal
                    open
                    url="/api/orders/99"
                    headers={{ 'X-Trace': '2' }}
                    mapDataToFields={(r) => [{ label: 'Title', value: String(r.title) }]}
                    onOpenChange={() => {}}
                />
            </div>,
        );
        expect(fetchSpy).toHaveBeenCalledTimes(1);
        expect(screen.getByRole('status')).toHaveAttribute('aria-busy', 'true');

        await waitFor(() => expect(screen.getByText('Order #99')).toBeInTheDocument());

        // Closing and re-opening fetches cleanly again; unmounting aborts in-flight fetch
        rerender(
            <ShowModal open url="/api/orders/100" onOpenChange={() => {}} />,
        );
        expect(fetchSpy).toHaveBeenCalledTimes(2);
        const secondSignal = fetchSpy.mock.calls[1][1]?.signal as AbortSignal;
        expect(secondSignal.aborted).toBe(false);
        unmount();
        expect(secondSignal.aborted).toBe(true);
    });
});
