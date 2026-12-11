import { fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { AlertProvider, DataTable, type DataTableColumn } from '..';

interface DemoRow {
    id: number;
    name: string;
    role: string;
}

const ROWS: DemoRow[] = [
    { id: 1, name: 'Ani Wijaya', role: 'Admin' },
    { id: 2, name: 'Budi Santoso', role: 'Editor' },
    { id: 3, name: 'Citra Lestari', role: 'Viewer' },
    { id: 4, name: 'Dodi Pratama', role: 'Editor' },
    { id: 5, name: 'Eka Putri', role: 'Viewer' },
];

const COLUMNS: Array<DataTableColumn<DemoRow>> = [
    { key: 'name', title: 'Name', sortable: true },
    { key: 'role', title: 'Role', sortable: true },
];

describe('DataTable bulk selection & Shift+Click / Shift+Drag parity', () => {
    it('tracks single select, master indeterminate checkbox, and tfoot useHeaderAsFooter sync', () => {
        render(
            <DataTable
                rows={ROWS}
                columns={COLUMNS}
                useHeaderAsFooter
                hideBulkActionsWhenEmpty={false}
                bulkActions={[{ key: 'delete', label: 'Delete Selected', onClick: vi.fn() }]}
            />,
        );

        const masterCheckboxes = screen.getAllByLabelText('Select all') as HTMLInputElement[];
        expect(masterCheckboxes).toHaveLength(2); // thead + tfoot

        const row1 = screen.getByLabelText('Select row 1') as HTMLInputElement;
        fireEvent.click(row1);

        expect(row1.checked).toBe(true);
        for (const master of masterCheckboxes) {
            expect(master.indeterminate).toBe(true);
            expect(master.checked).toBe(false);
        }

        // Clicking footer master selects all rows
        fireEvent.click(masterCheckboxes[1]);
        for (const master of masterCheckboxes) {
            expect(master.checked).toBe(true);
            expect(master.indeterminate).toBe(false);
        }
    });

    it('matches Blade Shift+Click parity: Shift+Click row 1 then Shift+Click row 5 toggles ONLY rows 1 and 5 (never range 1-5)', () => {
        const { container } = render(
            <DataTable
                rows={ROWS}
                columns={COLUMNS}
                bulkActions={[{ key: 'export', label: 'Export', onClick: vi.fn() }]}
            />,
        );

        const row1 = screen.getByLabelText('Select row 1') as HTMLInputElement;
        const row5 = screen.getByLabelText('Select row 5') as HTMLInputElement;

        // Test 1: Shift+Click directly on checkboxes 1 and 5 -> only 1 and 5 selected
        fireEvent.click(row1, { shiftKey: true });
        fireEvent.click(row5, { shiftKey: true });

        expect((screen.getByLabelText('Select row 1') as HTMLInputElement).checked).toBe(true);
        expect((screen.getByLabelText('Select row 2') as HTMLInputElement).checked).toBe(false);
        expect((screen.getByLabelText('Select row 3') as HTMLInputElement).checked).toBe(false);
        expect((screen.getByLabelText('Select row 4') as HTMLInputElement).checked).toBe(false);
        expect((screen.getByLabelText('Select row 5') as HTMLInputElement).checked).toBe(true);

        // Test 2: Shift+Click on non-checkbox cells of row 2 then row 4 -> adds ONLY 2 and 4 (never overwrites row 3!)
        const bodyRows = container.querySelectorAll('tbody tr[data-row-pk]');
        fireEvent.mouseDown(bodyRows[1].querySelectorAll('td')[1], { button: 0, shiftKey: true, clientX: 40, clientY: 160 });
        fireEvent.mouseUp(document, { shiftKey: true });
        fireEvent.mouseDown(bodyRows[3].querySelectorAll('td')[1], { button: 0, shiftKey: true, clientX: 40, clientY: 240 });
        fireEvent.mouseUp(document, { shiftKey: true });

        expect((screen.getByLabelText('Select row 2') as HTMLInputElement).checked).toBe(true);
        expect((screen.getByLabelText('Select row 3') as HTMLInputElement).checked).toBe(false);
        expect((screen.getByLabelText('Select row 4') as HTMLInputElement).checked).toBe(true);
    });

    it('supports Shift+Drag marquee preview & mouseup commit across tbody rows', () => {
        const { container } = render(
            <DataTable
                rows={ROWS}
                columns={COLUMNS}
                bulkActions={[{ key: 'archive', label: 'Archive', onClick: vi.fn() }]}
            />,
        );

        const table = container.querySelector('table.vibe-datatable-drag-select')!;
        const bodyRows = container.querySelectorAll('tbody tr[data-row-pk]');
        expect(bodyRows.length).toBeGreaterThanOrEqual(4);

        bodyRows.forEach((tr, idx) => {
            Object.defineProperty(tr, 'getBoundingClientRect', {
                value: () => ({
                    top: 100 + idx * 40,
                    bottom: 140 + idx * 40,
                    left: 0,
                    right: 600,
                    width: 600,
                    height: 40,
                    x: 0,
                    y: 100 + idx * 40,
                    toJSON: () => ({}),
                }),
            });
        });

        fireEvent.mouseDown(bodyRows[1].querySelectorAll('td')[1], { button: 0, shiftKey: true, clientX: 40, clientY: 160 });
        fireEvent.mouseMove(document, { shiftKey: true, clientX: 40, clientY: 230 });

        expect(table.classList.contains('vibe-table-drag-selecting')).toBe(true);
        expect(bodyRows[1].classList.contains('vibe-row-drag-selecting')).toBe(true);
        expect(bodyRows[3].classList.contains('vibe-row-drag-selecting')).toBe(true);

        fireEvent.mouseUp(document, { shiftKey: true });
        expect(table.classList.contains('vibe-table-drag-selecting')).toBe(false);
        expect((screen.getByLabelText('Select row 2') as HTMLInputElement).checked).toBe(true);
        expect((screen.getByLabelText('Select row 4') as HTMLInputElement).checked).toBe(true);
    });

    it('clears selection cleanly on Escape confirmation through AlertProvider', async () => {
        render(
            <AlertProvider>
                <DataTable
                    rows={ROWS}
                    columns={COLUMNS}
                    bulkActions={[{ key: 'export', label: 'Export', onClick: vi.fn() }]}
                />
            </AlertProvider>,
        );

        fireEvent.click(screen.getByLabelText('Select row 1'));
        expect((screen.getByLabelText('Select row 1') as HTMLInputElement).checked).toBe(true);

        fireEvent.keyDown(document, { key: 'Escape' });

        await waitFor(() => {
            expect(document.querySelector('dialog[open]')).not.toBeNull();
        });

        const dialog = document.querySelector('dialog[open]')!;
        const card = dialog.querySelector('.vibe-alert') as HTMLElement;
        const cancelBtn = dialog.querySelector('.vibe-alert-cancel') as HTMLElement;
        const confirmBtn = Array.from(dialog.querySelectorAll('button')).find((b) =>
            /clear|deselect|hapus|ya|confirm/i.test(b.textContent ?? ''),
        )!;
        expect(confirmBtn).toBeTruthy();
        expect(confirmBtn.className).toContain('bg-destructive');
        expect(document.activeElement).toBe(card);
        expect(document.activeElement).not.toBe(cancelBtn);

        // Pressing Escape while confirmation is open cancels the action without clearing selection
        fireEvent.keyDown(document.activeElement ?? dialog, { key: 'Escape', bubbles: true });
        await waitFor(() => {
            expect(document.querySelector('dialog[open]')).toBeNull();
        });
        expect((screen.getByLabelText('Select row 1') as HTMLInputElement).checked).toBe(true);

        // Wait past 200ms double-Escape debounce, reopen dialog, and Enter continues (confirms Deselect)
        await new Promise((resolve) => setTimeout(resolve, 220));
        fireEvent.keyDown(document, { key: 'Escape' });
        await waitFor(() => {
            expect(document.querySelector('dialog[open]')).not.toBeNull();
        });
        const reopenedCard = document.querySelector('dialog[open] .vibe-alert') as HTMLElement;
        expect(document.activeElement).toBe(reopenedCard);

        fireEvent.keyDown(reopenedCard, { key: 'Enter', bubbles: true });

        await waitFor(() => {
            expect((screen.getByLabelText('Select row 1') as HTMLInputElement).checked).toBe(false);
        });
    });

    it('opens right-click contextMenuItems cleanly via document.body portal and invokes row action', async () => {
        const onEdit = vi.fn();
        const { container } = render(
            <DataTable
                rows={ROWS}
                columns={COLUMNS}
                contextMenuItems={(row) => [
                    { type: 'label', label: row.name },
                    { type: 'separator' },
                    { type: 'item', label: 'Edit Row', onSelect: (r) => onEdit(r.id) },
                ]}
            />,
        );

        const secondRow = container.querySelector('tbody tr[data-row-pk="2"]')!;
        expect(secondRow.className).toContain('cursor-context-menu');

        fireEvent.contextMenu(secondRow, { clientX: 180, clientY: 220 });

        const menu = await screen.findByRole('menu');
        expect(menu.parentElement).toBe(document.body);
        expect(menu).toHaveTextContent('Budi Santoso');

        fireEvent.click(screen.getByRole('menuitem', { name: 'Edit Row' }));
        await waitFor(() => expect(onEdit).toHaveBeenCalledWith(2));
        expect(screen.queryByRole('menu')).toBeNull();
    });

    it('propagates destructive confirm styling from DataTable context menu into AlertProvider', async () => {
        const onDelete = vi.fn();
        const { container } = render(
            <AlertProvider>
                <DataTable
                    rows={ROWS}
                    columns={COLUMNS}
                    contextMenuItems={(row) => [
                        {
                            type: 'item',
                            label: 'Delete User',
                            destructive: true,
                            confirm: `Confirm deleting ${row.name}?`,
                            onSelect: (r) => onDelete(r.id),
                        },
                    ]}
                />
            </AlertProvider>,
        );

        const firstRow = container.querySelector('tbody tr[data-row-pk="1"]')!;
        fireEvent.contextMenu(firstRow, { clientX: 120, clientY: 160 });

        fireEvent.click(await screen.findByRole('menuitem', { name: 'Delete User' }));

        await waitFor(() => expect(screen.getByText('Confirm deleting Ani Wijaya?')).toBeInTheDocument());
        const dialog = document.querySelector('dialog[open]')!;
        const halo = dialog.querySelector('.vibe-alert-ambient-halo')!;
        const confirmBtn = dialog.querySelector('.vibe-alert-confirm')!;
        expect(halo).toHaveClass('vibe-alert-error');
        expect(confirmBtn.className).toContain('bg-destructive');

        fireEvent.click(confirmBtn);
        await waitFor(() => expect(onDelete).toHaveBeenCalledWith(1));
    });
});
