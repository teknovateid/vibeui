import * as React from 'react';

function syncWrapperScrollEdges(wrapper: HTMLElement | null, hasAnyPinned: boolean): void {
    if (!wrapper || !hasAnyPinned) return;
    const maxScroll = Math.max(0, wrapper.scrollWidth - wrapper.clientWidth);
    const absLeft = Math.abs(wrapper.scrollLeft);
    wrapper.classList.toggle('vibe-table-scroll-start', maxScroll > 2 && absLeft > 2);
    wrapper.classList.toggle('vibe-table-scroll-end', maxScroll > 2 && maxScroll - absLeft > 2);
}

export function syncPinnedColumnOffsets(
    tableEl: HTMLTableElement | null,
    hasPinnedClass: string = 'vibe-table-has-pinned',
): void {
    if (!tableEl) return;

    const headerRow = tableEl.querySelector<HTMLTableRowElement>(':scope > thead > tr:first-child');
    const ths = headerRow ? Array.from(headerRow.children).filter((el): el is HTMLTableCellElement => el.tagName === 'TH') : [];
    if (ths.length === 0) return;

    const specs = ths.map((th, idx) => {
        const raw = th.getAttribute('data-vibe-pin');
        const side: 'left' | 'right' | null =
            raw === 'left' || raw === 'right'
                ? raw
                : th.classList.contains('vibe-table-pin-left')
                  ? 'left'
                  : th.classList.contains('vibe-table-pin-right')
                    ? 'right'
                    : null;
        const hidden = typeof getComputedStyle === 'function' && getComputedStyle(th).display === 'none';
        const width = hidden ? 0 : th.getBoundingClientRect().width || th.offsetWidth || 0;
        return { idx, side, hidden, width, offset: 0, edge: false };
    });

    let leftAcc = 0;
    let lastLeftIdx = -1;
    for (let i = 0; i < specs.length; i++) {
        const s = specs[i];
        if (!s.hidden && s.side === 'left') {
            s.offset = Math.round(leftAcc);
            leftAcc += s.width;
            lastLeftIdx = i;
        }
    }
    if (lastLeftIdx >= 0) specs[lastLeftIdx].edge = true;

    let rightAcc = 0;
    let firstRightIdx = -1;
    for (let i = specs.length - 1; i >= 0; i--) {
        const s = specs[i];
        if (!s.hidden && s.side === 'right') {
            s.offset = Math.round(rightAcc);
            rightAcc += s.width;
            firstRightIdx = i;
        }
    }
    if (firstRightIdx >= 0) specs[firstRightIdx].edge = true;

    const hasAnyPinned = specs.some((s) => s.side === 'left' || s.side === 'right');
    tableEl.classList.toggle(hasPinnedClass, hasAnyPinned);

    const rows = Array.from(
        tableEl.querySelectorAll<HTMLTableRowElement>(':scope > thead > tr, :scope > tbody > tr, :scope > tfoot > tr'),
    );
    rows.forEach((tr) => {
        const cells = Array.from(tr.children) as HTMLElement[];
        if (cells.some((c) => Number(c.getAttribute('colspan') || 1) > 1)) return;
        for (let i = 0; i < specs.length && i < cells.length; i++) {
            const cell = cells[i];
            const spec = specs[i];
            cell.classList.toggle('vibe-table-pin-left', spec.side === 'left');
            cell.classList.toggle('vibe-table-pin-right', spec.side === 'right');
            cell.classList.toggle('vibe-table-pin-left-edge', spec.side === 'left' && spec.edge);
            cell.classList.toggle('vibe-table-pin-right-edge', spec.side === 'right' && spec.edge);
            if (spec.side) {
                cell.style.setProperty('--vibe-pin-offset', `${spec.offset}px`);
            } else {
                cell.style.removeProperty('--vibe-pin-offset');
            }
        }
    });

    const wrapper = tableEl.parentElement;
    if (wrapper) {
        if (wrapper.classList.contains('vibe-table-scrollable')) {
            const theadH = headerRow?.parentElement?.getBoundingClientRect().height || 0;
            const tfootH = tableEl.querySelector(':scope > tfoot')?.getBoundingClientRect().height || 0;
            if (theadH > 0) wrapper.style.setProperty('--vibe-table-sticky-top', `${Math.ceil(theadH)}px`);
            if (tfootH > 0) wrapper.style.setProperty('--vibe-table-sticky-bottom', `${Math.ceil(tfootH)}px`);
        }
        syncWrapperScrollEdges(wrapper, hasAnyPinned);
    }
}

export function usePinnedColumns(
    tableRef: React.RefObject<HTMLTableElement | null>,
    options: {
        hasPinnedClass?: string;
        deps?: unknown[];
    } = {},
): void {
    const { hasPinnedClass = 'vibe-table-has-pinned', deps = [] } = options;

    React.useLayoutEffect(() => {
        const el = tableRef.current;
        if (!el) return;
        syncPinnedColumnOffsets(el, hasPinnedClass);

        const wrapper = el.parentElement;
        const onScroll = () => {
            const tbl = tableRef.current;
            syncWrapperScrollEdges(tbl?.parentElement ?? null, Boolean(tbl?.classList.contains(hasPinnedClass)));
        };
        wrapper?.addEventListener('scroll', onScroll, { passive: true });

        if (typeof ResizeObserver === 'undefined') {
            return () => wrapper?.removeEventListener('scroll', onScroll);
        }
        const ro = new ResizeObserver(() => {
            syncPinnedColumnOffsets(tableRef.current, hasPinnedClass);
        });
        ro.observe(el);
        return () => {
            wrapper?.removeEventListener('scroll', onScroll);
            ro.disconnect();
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [tableRef, hasPinnedClass, ...deps]);
}
