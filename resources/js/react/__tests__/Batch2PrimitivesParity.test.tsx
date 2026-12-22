import * as React from 'react';
import { render, screen } from '@testing-library/react';
import { describe, expect, it } from 'vitest';
import { CardEmpty, ChartEmpty, DynamicForm, Empty, GridEmpty, Separator, Skeleton, Stat, TodoEmpty } from '..';

describe('Batch 2 Primitives Parity (Separator, Skeleton, Empty, Stat)', () => {
    it('supports Separator vertical/horizontal ARIA, decorative mode, numeric 0 label, and accessible labeled dividers', () => {
        render(
            <div>
                <Separator orientation="vertical" data-testid="sep-v" />
                <Separator decorative data-testid="sep-dec" />
                <Separator text={0} data-testid="sep-zero" />
            </div>,
        );

        const sepV = screen.getByTestId('sep-v');
        expect(sepV).toHaveAttribute('role', 'separator');
        expect(sepV).toHaveAttribute('aria-orientation', 'vertical');

        const sepDec = screen.getByTestId('sep-dec');
        expect(sepDec).toHaveAttribute('role', 'none');
        expect(sepDec).not.toHaveAttribute('aria-orientation');

        const sepZero = screen.getByTestId('sep-zero');
        expect(sepZero).not.toHaveAttribute('role', 'separator');
        expect(sepZero).toHaveTextContent('0');
    });

    it('avoids contradictory aria-busy + aria-hidden on Skeleton and applies width/height on card and multiline', () => {
        const { container } = render(
            <div>
                <Skeleton variant="text" lines={3} width="240px" data-testid="sk-lines" />
                <Skeleton variant="card" width="320px" data-testid="sk-card" />
                <Skeleton variant="rect" data-testid="sk-rect" />
                <Skeleton variant="rect" label="Loading chart" data-testid="sk-labeled" />
            </div>,
        );

        const skLines = screen.getByTestId('sk-lines');
        expect(skLines).toHaveAttribute('aria-busy', 'true');
        expect(skLines).not.toHaveAttribute('aria-hidden');
        expect(skLines).toHaveStyle({ width: '240px' });
        expect(skLines.querySelectorAll('[aria-hidden="true"]')).toHaveLength(3);

        const skCard = screen.getByTestId('sk-card');
        expect(skCard).toHaveAttribute('aria-busy', 'true');
        expect(skCard).not.toHaveAttribute('aria-hidden');
        expect(skCard).toHaveStyle({ width: '320px' });

        const skRect = screen.getByTestId('sk-rect');
        expect(skRect).toHaveAttribute('aria-hidden', 'true');
        expect(skRect).not.toHaveAttribute('aria-busy');

        const skLabeled = screen.getByTestId('sk-labeled');
        expect(skLabeled).toHaveAttribute('role', 'status');
        expect(skLabeled).toHaveAttribute('aria-busy', 'true');
        expect(skLabeled).toHaveAttribute('aria-label', 'Loading chart');
        expect(skLabeled).not.toHaveAttribute('aria-hidden');
        expect(container.querySelectorAll('[aria-busy="true"][aria-hidden="true"]')).toHaveLength(0);
    });

    it('supports in-place Skeleton loading wrapper preserving exact layout tree without remounting', () => {
        const mountedNodes: HTMLElement[] = [];
        function TrackedLabel() {
            const nodeRef = React.useRef<HTMLSpanElement | null>(null);
            React.useEffect(() => {
                if (nodeRef.current) mountedNodes.push(nodeRef.current);
            }, []);
            return <span ref={nodeRef}>Live Metric Value</span>;
        }

        const { container, rerender } = render(
            <div>
                <Skeleton loading={true} data-testid="sk-wrap" label="Loading metric">
                    <TrackedLabel />
                </Skeleton>
                <Skeleton loading={false} variant="rect" data-testid="sk-empty-off" />
            </div>,
        );

        expect(screen.queryByTestId('sk-empty-off')).toBeNull();
        const wrap = screen.getByTestId('sk-wrap');
        expect(wrap).toHaveAttribute('role', 'status');
        expect(wrap).toHaveAttribute('aria-busy', 'true');
        expect(wrap.querySelector('.vibe-skeleton-item.inset-0')).not.toBeNull();
        expect(wrap.querySelector('[inert][aria-hidden="true"]')).not.toBeNull();
        expect(container.querySelectorAll('[aria-busy="true"][aria-hidden="true"]')).toHaveLength(0);

        rerender(
            <div>
                <Skeleton loading={false} data-testid="sk-wrap" label="Loading metric">
                    <TrackedLabel />
                </Skeleton>
            </div>,
        );

        expect(wrap).not.toHaveAttribute('aria-busy');
        expect(wrap.querySelector('.vibe-skeleton-item')).toBeNull();
        expect(wrap.querySelector('[inert]')).toBeNull();
        expect(mountedNodes).toHaveLength(1);
        expect(wrap).toContainElement(mountedNodes[0]);

        const { container: sizedContainer } = render(
            <div>
                <Skeleton loading data-testid="sk-fit" className="max-w-full">
                    <p className="text-[11px] truncate">2m ago · 18ms p95</p>
                </Skeleton>
                <Skeleton loading lines={2} data-testid="sk-multiline" className="w-full">
                    <p>Long multi-line bio paragraph that should stay staggered when loading.</p>
                </Skeleton>
            </div>,
        );

        const fitWrap = screen.getByTestId('sk-fit');
        expect(fitWrap).toHaveClass('w-fit', 'vibe-skeleton-fit', 'min-w-0', 'max-w-full');
        expect(fitWrap).not.toHaveClass('w-full');

        const multiWrap = screen.getByTestId('sk-multiline');
        expect(multiWrap).toHaveClass('w-full');
        expect(multiWrap).not.toHaveClass('w-fit', 'vibe-skeleton-fit');
        expect(sizedContainer.querySelectorAll('[data-testid="sk-multiline"] .vibe-skeleton-item')).toHaveLength(2);
    });

    it('matches Blade Empty defaults (no unsolicited copy), scales typography, hides icon="none", and renders both actions & children', () => {
        const { container } = render(
            <div>
                <Empty title="Custom Empty" size="lg" icon="none" actions={<button type="button">Primary</button>}>
                    <button type="button">Secondary</button>
                </Empty>
            </div>,
        );

        expect(container.querySelector('.vibe-empty-icon')).toBeNull();
        expect(container.querySelector('.vibe-empty-description')).toBeNull();
        expect(screen.getByRole('heading', { name: 'Custom Empty' }).className).toContain('text-lg');
        expect(screen.getByRole('button', { name: 'Primary' })).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'Secondary' })).toBeInTheDocument();
    });

    it('supports Stat optional value, null change suppression, ref, renderAnchor, and link focus-visible styling', () => {
        const statRef = React.createRef<HTMLAnchorElement | HTMLDivElement>();
        render(
            <div>
                <Stat label="Pending Queue" />
                <Stat label="Total" value="42" change={null} data-testid="stat-no-change" />
                <Stat
                    ref={statRef}
                    label="Docs"
                    value="120"
                    href="/docs"
                    target="_blank"
                    rel="noopener"
                    data-testid="stat-link"
                />
            </div>,
        );

        expect(screen.getByText('Pending Queue')).toBeInTheDocument();
        expect(screen.getByTestId('stat-no-change').querySelector('.vibe-stat-trend')).toBeNull();

        const link = screen.getByTestId('stat-link');
        expect(link.tagName).toBe('A');
        expect(link).toHaveAttribute('target', '_blank');
        expect(link).toHaveAttribute('rel', 'noopener');
        expect(link.className).toContain('focus-visible:ring-2');
        expect(statRef.current).toBe(link);
    });

    it('renders bare Empty default title, CardEmpty, ChartEmpty, GridEmpty, DynamicForm empty state, and TodoEmpty via Empty', () => {
        const { container } = render(
            <div>
                <div data-testid="bare-empty">
                    <Empty />
                </div>
                <div data-testid="card-empty">
                    <CardEmpty />
                </div>
                <div data-testid="chart-empty">
                    <ChartEmpty height={240} />
                </div>
                <div data-testid="grid-empty">
                    <GridEmpty />
                </div>
                <div data-testid="df-empty">
                    <DynamicForm fields={[{ name: 'item', label: 'Item' }]} defaultItems={[]} defaultCount={0} />
                </div>
                <div data-testid="todo-empty">
                    <TodoEmpty />
                </div>
                <div data-testid="todo-empty-custom">
                    <TodoEmpty className="py-4">No tasks in General</TodoEmpty>
                </div>
            </div>,
        );

        expect(container.querySelector('[data-testid="bare-empty"] .vibe-empty')).toBeInTheDocument();
        expect(screen.getByRole('heading', { name: 'No data available' })).toBeInTheDocument();
        expect(container.querySelector('[data-testid="bare-empty"] .vibe-empty-description')).toBeNull();

        expect(container.querySelector('[data-testid="card-empty"] .vibe-card-empty.vibe-empty')).toBeInTheDocument();
        expect(screen.getByRole('heading', { name: 'No items in this card' })).toBeInTheDocument();

        const chartEmptyEl = container.querySelector('[data-testid="chart-empty"] .vibe-chart-empty.vibe-empty')!;
        expect(chartEmptyEl).toHaveStyle('min-height: 240px');
        expect(screen.getByRole('heading', { name: 'No chart data available' })).toBeInTheDocument();

        const gridEmptyEl = container.querySelector('[data-testid="grid-empty"] .vibe-grid-empty.vibe-empty')!;
        expect(gridEmptyEl).toHaveClass('col-span-full');
        expect(gridEmptyEl).toHaveStyle('grid-column: 1 / -1');
        expect(screen.getByRole('heading', { name: 'No widgets or items yet' })).toBeInTheDocument();

        expect(container.querySelector('[data-testid="df-empty"] .vibe-dynamic-form-empty.vibe-empty')).toBeInTheDocument();
        expect(container.querySelector('[data-testid="todo-empty"] .vibe-todo-empty.vibe-empty')).toBeInTheDocument();
        expect(container.querySelector('[data-testid="todo-empty-custom"] .vibe-empty-icon')).toBeNull();
        expect(screen.getByText('No tasks in General')).toBeInTheDocument();
    });
});
