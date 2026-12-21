import React from 'react';
import { describe, it, expect, vi, beforeEach } from 'vitest';
import { render, fireEvent, screen } from '@testing-library/react';
import {
    Table,
    TableHeader,
    TableBody,
    TableRow,
    TableHead,
    TableCell,
    DataTable,
} from '../index';

const SAMPLE_ROWS = [
    { id: '1', name: 'Alice', role: 'Admin' },
    { id: '2', name: 'Bob', role: 'Editor' },
    { id: '3', name: 'Cara', role: 'Viewer' },
];

beforeEach(() => {
    window.localStorage.clear();
});

describe('Table reorder, resize & density size', () => {
    it('supports column resize via keyboard, clamping, dblclick reset, and localStorage persistence', () => {
        const onWidths = vi.fn();
        const { container } = render(
            <Table resizable minColumnWidth={80} storageKey="tbl-test" onColumnWidthsChange={onWidths}>
                <TableHeader>
                    <TableRow>
                        <TableHead columnKey="name" width={120}>Name</TableHead>
                        <TableHead columnKey="role" resizable={false}>Role</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow value="1">
                        <TableCell>Alice</TableCell>
                        <TableCell>Admin</TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        );

        const handles = container.querySelectorAll('[role="separator"]');
        expect(handles).toHaveLength(1);

        const handle = handles[0] as HTMLButtonElement;
        fireEvent.keyDown(handle, { key: 'ArrowRight' });
        expect(onWidths).toHaveBeenLastCalledWith(expect.objectContaining({ name: 132 }));
        expect(JSON.parse(window.localStorage.getItem('tbl-test:widths') || '{}').name).toBe(132);

        // Shift+ArrowLeft shrinks, clamped to minColumnWidth=80
        fireEvent.keyDown(handle, { key: 'ArrowLeft', shiftKey: true });
        fireEvent.keyDown(handle, { key: 'ArrowLeft', shiftKey: true });
        expect(onWidths).toHaveBeenLastCalledWith(expect.objectContaining({ name: 80 }));

        // Home resets column width
        fireEvent.keyDown(handle, { key: 'Home' });
        expect(onWidths).toHaveBeenLastCalledWith(expect.not.objectContaining({ name: expect.anything() }));

        // Pointer drag + Escape cancel leaves widths unchanged
        fireEvent.keyDown(handle, { key: 'ArrowRight' });
        const committedAfterArrow = onWidths.mock.calls.at(-1)?.[0];
        fireEvent.pointerDown(handle, { button: 0, pointerId: 1, clientX: 120 });
        fireEvent.pointerMove(document, { pointerId: 1, clientX: 260 });
        fireEvent.keyDown(document, { key: 'Escape' });
        expect(onWidths.mock.calls.at(-1)?.[0]).toEqual(committedAfterArrow);

        // Double click resets width
        fireEvent.doubleClick(handle);
        expect(onWidths).toHaveBeenLastCalledWith(expect.not.objectContaining({ name: expect.anything() }));
    });

    it('supports keyboard row reorder and column reorder with colspan guard', () => {
        const onRowReorder = vi.fn();
        const onColReorder = vi.fn();

        const { container, rerender } = render(
            <Table reorderRows reorderColumns onRowReorder={onRowReorder} onColumnReorder={onColReorder}>
                <TableHeader>
                    <TableRow>
                        <TableHead columnKey="name">Name</TableHead>
                        <TableHead columnKey="role">Role</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow value="r1">
                        <TableCell>Alice</TableCell>
                        <TableCell>Admin</TableCell>
                    </TableRow>
                    <TableRow value="r2">
                        <TableCell>Bob</TableCell>
                        <TableCell>Editor</TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        );

        const colHandles = container.querySelectorAll('thead .vibe-table-reorder-handle');
        expect(colHandles).toHaveLength(2);
        // Grab -> move -> drop commits onColumnReorder
        fireEvent.keyDown(colHandles[0], { key: ' ' });
        expect(colHandles[0].getAttribute('aria-pressed')).toBe('true');
        fireEvent.keyDown(colHandles[0], { key: 'ArrowRight' });
        fireEvent.keyDown(colHandles[0], { key: ' ' });
        expect(onColReorder).toHaveBeenCalledWith(0, 1, ['role', 'name']);

        // Grab -> move -> Escape cancels without firing callback
        fireEvent.keyDown(colHandles[0], { key: ' ' });
        fireEvent.keyDown(colHandles[0], { key: 'ArrowLeft' });
        fireEvent.keyDown(colHandles[0], { key: 'Escape' });
        expect(onColReorder).toHaveBeenCalledTimes(1);

        const rowHandles = container.querySelectorAll('tbody .vibe-table-reorder-handle');
        expect(rowHandles).toHaveLength(2);
        fireEvent.keyDown(rowHandles[0], { key: 'Enter' });
        fireEvent.keyDown(rowHandles[0], { key: 'ArrowDown' });
        fireEvent.keyDown(rowHandles[0], { key: 'Enter' });
        expect(onRowReorder).toHaveBeenCalledWith(0, 1, ['r2', 'r1']);

        // Merged cells disable column reorder safely
        const onMergedColReorder = vi.fn();
        rerender(
            <Table reorderColumns onColumnReorder={onMergedColReorder}>
                <TableHeader>
                    <TableRow>
                        <TableHead columnKey="a" colSpan={2}>Merged</TableHead>
                        <TableHead columnKey="b">B</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow value="r1">
                        <TableCell>1</TableCell>
                        <TableCell>2</TableCell>
                        <TableCell>3</TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        );
        const mergedHandles = container.querySelectorAll('thead .vibe-table-reorder-handle');
        if (mergedHandles.length > 0) {
            fireEvent.keyDown(mergedHandles[0], { key: ' ' });
            fireEvent.keyDown(mergedHandles[0], { key: 'ArrowRight' });
        }
        expect(onMergedColReorder).not.toHaveBeenCalled();
    });

    it('switches Table density size presets sm/md/lg via showSizeControl', () => {
        const { container } = render(
            <Table size="md" showSizeControl storageKey="tbl-size-test">
                <TableHeader>
                    <TableRow>
                        <TableHead>Name</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow value="1"><TableCell>Alice</TableCell></TableRow>
                </TableBody>
            </Table>
        );

        const table = container.querySelector('table')!;
        expect(table.classList.contains('vibe-table-size-md')).toBe(true);

        const compactBtn = screen.getByRole('button', { name: /compact|sm/i });
        fireEvent.click(compactBtn);
        expect(table.classList.contains('vibe-table-size-sm')).toBe(true);
    });
});

describe('DataTable reorder, resize & density', () => {
    it('supports DataTable column resize, keyboard column reorder, density toggle, and sort/bulk compatibility', () => {
        const onColOrder = vi.fn();
        const onWidths = vi.fn();
        const onDensity = vi.fn();

        const { container } = render(
            <DataTable
                rows={SAMPLE_ROWS}
                columns={[
                    { key: 'id', title: 'ID', width: 90, sortable: true },
                    { key: 'name', title: 'Name', width: 180, sortable: true },
                    { key: 'role', title: 'Role', width: 140 },
                ]}
                resizableColumns
                reorderableColumns
                showDensityToggle
                storageKey="dt-test"
                bulkActions={[{ key: 'noop', label: 'Noop', onClick: () => {} }]}
                onColumnOrderChange={onColOrder}
                onColumnWidthsChange={onWidths}
                onDensityChange={onDensity}
                pagination={false}
            />
        );

        const table = container.querySelector('table')!;
        expect(table.classList.contains('vibe-datatable-resizable')).toBe(true);
        expect(table.classList.contains('vibe-datatable-density-default')).toBe(true);

        // Resize via keyboard does not trigger sort (uses declared column width 90px + 12px = 102px)
        const sep = container.querySelector('thead [role="separator"]') as HTMLButtonElement;
        fireEvent.keyDown(sep, { key: 'ArrowRight' });
        expect(onWidths).toHaveBeenCalledWith(expect.objectContaining({ id: 102 }));
        expect(container.querySelector('th[aria-sort]')).toBeNull();

        // Column reorder via keyboard grip handle
        const grip = container.querySelector('thead .vibe-table-reorder-handle') as HTMLButtonElement;
        fireEvent.keyDown(grip, { key: ' ' });
        fireEvent.keyDown(grip, { key: 'ArrowRight' });
        expect(onColOrder).toHaveBeenCalledWith(['name', 'id', 'role']);

        // Density toggle switches to compact
        const densityTrigger = screen.getByRole('button', { name: /density/i });
        fireEvent.click(densityTrigger);
        const compactOpt = screen.getByRole('menuitem', { name: /compact/i });
        fireEvent.click(compactOpt);
        expect(onDensity).toHaveBeenCalledWith('compact');
        expect(table.classList.contains('vibe-datatable-density-compact')).toBe(true);

        // Sorting still works cleanly
        const nameSortBtn = screen.getByRole('button', { name: /^name$/i });
        fireEvent.click(nameSortBtn);
        expect(nameSortBtn.closest('th')?.getAttribute('aria-sort')).toBe('ascending');
    });

    it('commits pointer-drag resize on Table and DataTable even with inline onColumnWidthsChange callbacks', async () => {
        const rafSpy = vi.spyOn(window, 'requestAnimationFrame').mockImplementation((cb) => {
            cb(0);
            return 1;
        });
        try {
            const tblWidths = vi.fn();
            const tblRender = render(
                <Table resizable minColumnWidth={64} onColumnWidthsChange={(w) => tblWidths(w)}>
                    <TableHeader>
                        <TableRow>
                            <TableHead columnKey="name" width={120}>Name</TableHead>
                            <TableHead columnKey="role">Role</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow value="1">
                            <TableCell>Alice</TableCell>
                            <TableCell>Admin</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            );
            const tblHandle = tblRender.container.querySelector('thead [role="separator"]') as HTMLButtonElement;
            const tblCol = tblRender.container.querySelector('colgroup > col') as HTMLTableColElement;
            fireEvent.pointerDown(tblHandle, { button: 0, pointerId: 1, clientX: 120 });
            fireEvent.pointerMove(document, { pointerId: 1, clientX: 200 });
            expect(tblCol.style.width).toBe('200px');
            fireEvent.pointerUp(document, { pointerId: 1, clientX: 200 });
            expect(tblWidths).toHaveBeenCalledWith(expect.objectContaining({ name: 200 }));
            tblRender.unmount();

            const dtWidths = vi.fn();
            const dtRender = render(
                <DataTable
                    rows={SAMPLE_ROWS}
                    columns={[
                        { key: 'id', title: 'ID', width: 90, sortable: true },
                        { key: 'name', title: 'Name', width: 180, sortable: true },
                    ]}
                    resizableColumns
                    onColumnWidthsChange={(w) => dtWidths(w)}
                    pagination={false}
                />
            );
            const dtTable = dtRender.container.querySelector('table') as HTMLTableElement;
            const dtHandle = dtRender.container.querySelector('thead [role="separator"]') as HTMLButtonElement;
            const dtCol = dtRender.container.querySelector('colgroup > col') as HTMLTableColElement;
            fireEvent.pointerDown(dtHandle, { button: 0, pointerId: 2, clientX: 100 });
            expect(dtTable.classList.contains('vibe-datatable-resized')).toBe(true);
            fireEvent.pointerMove(document, { pointerId: 2, clientX: 180 });
            expect(dtCol.style.width).toBe('170px');
            fireEvent.pointerMove(document, { pointerId: 2, clientX: 80 });
            expect(dtCol.style.width).toBe('70px');
            fireEvent.pointerUp(document, { pointerId: 2, clientX: 80 });
            expect(dtWidths).toHaveBeenCalledWith(expect.objectContaining({ id: 70 }));
        } finally {
            rafSpy.mockRestore();
        }
    });
});
