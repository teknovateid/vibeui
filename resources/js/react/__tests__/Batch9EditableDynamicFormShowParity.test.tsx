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

    it('reorders DynamicForm rows via pointer drag in card and table variants, guards interactive controls, and cancels on Escape', () => {
        const originalRect = Element.prototype.getBoundingClientRect;
        Element.prototype.getBoundingClientRect = function () {
            if (this instanceof HTMLElement && this.hasAttribute('data-df-row-id')) {
                const siblings = Array.from(this.parentElement?.children ?? []).filter(
                    (el): el is HTMLElement => el instanceof HTMLElement && el.hasAttribute('data-df-row-id'),
                );
                const rowIdx = siblings.indexOf(this);
                const top = Math.max(0, rowIdx) * 100;
                return {
                    top,
                    bottom: top + 80,
                    left: 0,
                    right: 400,
                    width: 400,
                    height: 80,
                    x: 0,
                    y: top,
                    toJSON: () => ({}),
                } as DOMRect;
            }
            return originalRect.call(this);
        };

        const dispatchPointer = (
            target: EventTarget,
            type: 'pointerdown' | 'pointermove' | 'pointerup' | 'pointercancel',
            { pointerId = 1, clientX = 0, clientY = 0, button = 0 } = {},
        ) => {
            const ev = new MouseEvent(type, {
                bubbles: true,
                cancelable: true,
                clientX,
                clientY,
                button,
            });
            Object.defineProperty(ev, 'pointerId', { value: pointerId, configurable: true });
            Object.defineProperty(ev, 'pointerType', { value: 'mouse', configurable: true });
            target.dispatchEvent(ev);
        };

        try {
            const onCardChange = vi.fn();
            const { container } = render(
                <DynamicForm
                    name="skills"
                    allowReorder
                    fields={[{ name: 'skill', label: 'Skill' }]}
                    defaultItems={[
                        { id: 'row-a', skill: 'React 19' },
                        { id: 'row-b', skill: 'TypeScript' },
                    ]}
                    onItemsChange={onCardChange}
                />,
            );

            // Card rows must not rely on native HTML5 draggable attribute
            const getCardRows = () =>
                Array.from(container.querySelectorAll<HTMLElement>('[data-df-row-id]'));
            expect(getCardRows()[0]).not.toHaveAttribute('draggable');

            // 1. Drag row 0 down past row 1 midpoint
            const firstHandle = getCardRows()[0].querySelector('.vibe-drag-handle') as HTMLElement;
            act(() => {
                dispatchPointer(firstHandle, 'pointerdown', { clientY: 20 });
                dispatchPointer(window, 'pointermove', { clientY: 160 });
            });
            expect(document.documentElement.classList.contains('vibe-df-dragging')).toBe(true);
            expect(getCardRows()[0].style.transform).toContain('140px');

            act(() => {
                dispatchPointer(window, 'pointerup', { clientY: 160 });
            });
            expect(document.documentElement.classList.contains('vibe-df-dragging')).toBe(false);
            expect(getCardRows().map((el) => el.dataset.dfRowId)).toEqual(['row-b', 'row-a']);
            expect(onCardChange).toHaveBeenLastCalledWith([
                { id: 'row-b', skill: 'TypeScript' },
                { id: 'row-a', skill: 'React 19' },
            ]);
            expect(screen.getByText('Moved row to position 2 of 2.')).toBeInTheDocument();

            // 2. Drag row 1 up back to position 0
            const secondHandle = getCardRows()[1].querySelector('.vibe-drag-handle') as HTMLElement;
            act(() => {
                dispatchPointer(secondHandle, 'pointerdown', { clientY: 120 });
                dispatchPointer(window, 'pointermove', { clientY: 10 });
                dispatchPointer(window, 'pointerup', { clientY: 10 });
            });
            expect(getCardRows().map((el) => el.dataset.dfRowId)).toEqual(['row-a', 'row-b']);

            // 3. Pressing Escape cancels an active drag without reordering
            const resetHandle = getCardRows()[0].querySelector('.vibe-drag-handle') as HTMLElement;
            act(() => {
                dispatchPointer(resetHandle, 'pointerdown', { clientY: 20 });
                dispatchPointer(window, 'pointermove', { clientY: 160 });
            });
            expect(document.documentElement.classList.contains('vibe-df-dragging')).toBe(true);
            act(() => {
                window.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape', bubbles: true }));
                dispatchPointer(window, 'pointerup', { clientY: 160 });
            });
            expect(document.documentElement.classList.contains('vibe-df-dragging')).toBe(false);
            expect(getCardRows().map((el) => el.dataset.dfRowId)).toEqual(['row-a', 'row-b']);

            // 4. Interactive <input> elements must not start row dragging
            const firstInput = getCardRows()[0].querySelector('input') as HTMLInputElement;
            act(() => {
                dispatchPointer(firstInput, 'pointerdown', { clientY: 20 });
                dispatchPointer(window, 'pointermove', { clientY: 160 });
                dispatchPointer(window, 'pointerup', { clientY: 160 });
            });
            expect(document.documentElement.classList.contains('vibe-df-dragging')).toBe(false);
            expect(getCardRows().map((el) => el.dataset.dfRowId)).toEqual(['row-a', 'row-b']);

            // 5. Table variant drag via .vibe-drag-handle also reorders rows
            const table = render(
                <DynamicForm
                    name="table_skills"
                    variant="table"
                    allowReorder
                    fields={[{ name: 'skill', label: 'Skill' }]}
                    defaultItems={[
                        { id: 't-1', skill: 'Alpha' },
                        { id: 't-2', skill: 'Beta' },
                    ]}
                />,
            );
            const getTableRows = () =>
                Array.from(table.container.querySelectorAll<HTMLElement>('[data-df-row-id]'));
            const tableHandle = getTableRows()[0].querySelector('.vibe-drag-handle') as HTMLElement;
            act(() => {
                dispatchPointer(tableHandle, 'pointerdown', { clientY: 20 });
                dispatchPointer(window, 'pointermove', { clientY: 160 });
                dispatchPointer(window, 'pointerup', { clientY: 160 });
            });
            expect(getTableRows().map((el) => el.dataset.dfRowId)).toEqual(['t-2', 't-1']);
        } finally {
            Element.prototype.getBoundingClientRect = originalRect;
            document.documentElement.classList.remove('vibe-df-dragging');
        }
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
