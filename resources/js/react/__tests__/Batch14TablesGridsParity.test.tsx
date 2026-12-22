import * as React from 'react';
import { fireEvent, render, screen } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    DataTable,
    Grid,
    GridCard,
    GridItem,
    GridList,
    GridListCard,
    GridListEmpty,
    GridToolbar,
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableFooter,
    TableHead,
    TableHeader,
    TablePagination,
    TableRow,
} from '..';

describe('Batch 14: Table, DataTable, Grid & GridList React parity', () => {
    it('supports Table suite forwardRef, scope="col", aria-description, data-value sorting, and row-count announcement', () => {
        const tableRef = React.createRef<HTMLTableElement>();
        const headRef = React.createRef<HTMLTableCellElement>();
        const rowRef = React.createRef<HTMLTableRowElement>();
        const emptyRef = React.createRef<HTMLTableRowElement>();

        render(
            <>
                <Table ref={tableRef} containerClass="custom-wrap" caption="Orders">
                    <TableHeader>
                        <TableRow ref={rowRef}>
                            <TableHead ref={headRef} sortable>
                                Total
                            </TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow value="2">
                            <TableCell data-value="250">$250</TableCell>
                        </TableRow>
                        <TableRow value="1">
                            <TableCell data-value="40">$40</TableCell>
                        </TableRow>
                    </TableBody>
                    <TableFooter>
                        <TableRow>
                            <TableCell>Summary</TableCell>
                        </TableRow>
                    </TableFooter>
                </Table>

                <Table>
                    <TableBody>
                        <TableEmpty ref={emptyRef} title="Nothing here" />
                    </TableBody>
                </Table>
                <TablePagination page={1} totalPages={2} onPageChange={() => {}} />
            </>,
        );

        expect(Table.displayName).toBe('Table');
        expect(TableHeader.displayName).toBe('TableHeader');
        expect(TableBody.displayName).toBe('TableBody');
        expect(TableFooter.displayName).toBe('TableFooter');
        expect(TableRow.displayName).toBe('TableRow');
        expect(TableHead.displayName).toBe('TableHead');
        expect(TableCell.displayName).toBe('TableCell');
        expect(TableEmpty.displayName).toBe('TableEmpty');
        expect(TablePagination.displayName).toBe('TablePagination');

        expect(tableRef.current).toBeInstanceOf(HTMLTableElement);
        expect(tableRef.current?.closest('.vibe-table-wrapper')).toHaveClass('custom-wrap');
        expect(headRef.current).toHaveAttribute('scope', 'col');
        expect(rowRef.current).toBeInstanceOf(HTMLTableRowElement);
        expect(emptyRef.current).toBeInstanceOf(HTMLTableRowElement);

        const sortBtn = screen.getByRole('button', { name: 'Total' });
        expect(sortBtn).toHaveAttribute('aria-description', 'Sortable');
        fireEvent.click(sortBtn);

        expect(headRef.current).toHaveAttribute('aria-sort', 'ascending');
        const bodyRows = Array.from(tableRef.current!.querySelectorAll('tbody tr'));
        expect(bodyRows.map((r) => r.getAttribute('data-row-pk'))).toEqual(['1', '2']);
        expect(document.querySelector('.vibe-table-status')?.textContent).toBe('Sorted by Total, ascending, 2 rows');
    });

    it('supports DataTable polite sort status announcements and accessible Row actions context menu', () => {
        const { container } = render(
            <DataTable
                rows={[
                    { id: 1, name: 'Beta' },
                    { id: 2, name: 'Alpha' },
                ]}
                columns={[{ key: 'name', title: 'Name', sortable: true }]}
                contextMenuItems={() => [
                    { type: 'item', label: 'Inspect', onSelect: () => {} },
                ]}
            />,
        );

        expect(DataTable.displayName).toBe('DataTable');

        fireEvent.click(screen.getByRole('button', { name: 'Name' }));
        const liveStatus = container.querySelector('.vibe-visually-hidden[role="status"]');
        expect(liveStatus?.textContent).toBe('Sorted by Name, ascending');

        const firstRow = container.querySelector('tbody tr')!;
        fireEvent.contextMenu(firstRow, { clientX: 50, clientY: 60 });
        expect(screen.getByRole('menu', { name: 'Row actions' })).toBeInTheDocument();
    });

    it('supports Grid forwardRef, CSS variable tracks without Tailwind grid-cols overrides, per-card dragHandle, header-only draggable, and resize controls', () => {
        const gridRef = React.createRef<HTMLDivElement>();
        const cardRef = React.createRef<HTMLDivElement>();
        const itemRef = React.createRef<HTMLDivElement>();
        const toolbarRef = React.createRef<HTMLDivElement>();

        render(
            <Grid ref={gridRef} cols={12} responsive={false} reorderable resizable dragHandle="hover">
                <GridToolbar ref={toolbarRef} title="Analytics" />
                <GridCard ref={cardRef} id="c1" title="Sales" titleTag="h2" colSpan={4} dragHandle="visible">
                    <p>Selectable text</p>
                </GridCard>
                <GridItem ref={itemRef} colSpan={8} title="Summary">
                    Static card
                </GridItem>
            </Grid>,
        );

        expect(Grid.displayName).toBe('Grid');
        expect(GridCard.displayName).toBe('GridCard');
        expect(GridItem.displayName).toBe('GridItem');
        expect(GridToolbar.displayName).toBe('GridToolbar');

        expect(gridRef.current).toBeInstanceOf(HTMLDivElement);
        expect(gridRef.current?.className).not.toContain('vibe-grid-responsive');
        expect(gridRef.current?.className).not.toContain('md:grid-cols-12');
        expect(gridRef.current).toHaveStyle('--grid-cols: 12');

        expect(cardRef.current?.className).not.toContain('md:col-span-4');
        expect(cardRef.current).not.toHaveAttribute('draggable', 'true');
        expect(cardRef.current?.querySelector('.group\\/header')).toHaveAttribute('draggable', 'true');
        expect(cardRef.current?.querySelector('.vibe-drag-handle')?.className).toContain('flex');
        expect(cardRef.current?.querySelector('h2')).toHaveTextContent('Sales');
        expect(itemRef.current?.className).not.toContain('md:col-span-8');
        expect(toolbarRef.current).toBeInstanceOf(HTMLDivElement);

        fireEvent.click(screen.getByRole('button', { name: 'Increase card width' }));
        expect(cardRef.current).toHaveStyle('--vibe-col-span: 5');
    });

    it('supports GridList forwardRef, controlled layout switching, header prop, titleTag, and aria-pressed sync', () => {
        const listRef = React.createRef<HTMLDivElement>();
        const cardRef = React.createRef<HTMLDivElement>();
        const emptyRef = React.createRef<HTMLDivElement>();
        const onLayoutChange = vi.fn();

        render(
            <GridList
                ref={listRef}
                layout="grid"
                onLayoutChange={onLayoutChange}
                header={<div data-testid="custom-gl-header">Custom Banner</div>}
            >
                <GridListCard ref={cardRef} title="Row 1" titleTag="h2">
                    Item body
                </GridListCard>
                <GridListEmpty ref={emptyRef} title="No matches" />
            </GridList>,
        );

        expect(GridList.displayName).toBe('GridList');
        expect(GridListCard.displayName).toBe('GridListCard');
        expect(GridListEmpty.displayName).toBe('GridListEmpty');

        expect(listRef.current).toBeInstanceOf(HTMLDivElement);
        expect(cardRef.current).toBeInstanceOf(HTMLDivElement);
        expect(emptyRef.current).toBeInstanceOf(HTMLDivElement);
        expect(screen.getByTestId('custom-gl-header')).toBeInTheDocument();
        expect(cardRef.current?.querySelector('h2')).toHaveTextContent('Row 1');

        const gridBtn = screen.getByRole('button', { name: 'Grid layout' });
        const listBtn = screen.getByRole('button', { name: 'List layout' });
        expect(gridBtn).toHaveAttribute('aria-pressed', 'true');
        expect(listBtn).toHaveAttribute('aria-pressed', 'false');

        fireEvent.click(listBtn);
        expect(onLayoutChange).toHaveBeenCalledWith('list');

        expect(emptyRef.current).toHaveClass('vibe-empty', 'col-span-full');

        const { container: dtEmptyContainer } = render(
            <>
                <Table>
                    <TableBody>
                        <TableEmpty colSpan={2} title="Zero table rows" description="Try later." />
                    </TableBody>
                </Table>
                <DataTable rows={[]} columns={[{ key: 'name', title: 'Name' }]} emptyTitle="No DT rows" />
                <DataTable
                    rows={[]}
                    columns={[{ key: 'name', title: 'Name' }]}
                    emptyState={<div data-testid="dt-custom-empty">Custom Empty</div>}
                />
            </>,
        );

        expect(dtEmptyContainer.querySelector('.vibe-table-empty .vibe-empty .vibe-empty-title')?.tagName).toBe('P');
        expect(screen.getByText('Zero table rows')).toBeInTheDocument();
        expect(dtEmptyContainer.querySelector('.vibe-datatable-empty .vibe-empty')).toBeInTheDocument();
        expect(screen.getByText('No DT rows')).toBeInTheDocument();
        expect(screen.getByTestId('dt-custom-empty')).toBeInTheDocument();
    });
});
