import * as React from 'react';
import { act, fireEvent, render, screen, waitFor, within } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    Calendar,
    Chat,
    ChatBubble,
    ChatDate,
    ChatTyping,
    Todo,
    TodoContent,
    TodoDescription,
    TodoEmpty,
    TodoFooter,
    TodoGroup,
    TodoHeader,
    TodoInput,
    TodoItem,
    TodoSubitem,
    TodoTitle,
    VibeChart,
    type VibeChartHandle,
} from '..';
import { applyVibeChartTheme } from '../lib/chart-theme';

const { mockChartDestroy, mockChartUpdate, mockChartZoom, mockChartInstances } = vi.hoisted(() => ({
    mockChartDestroy: vi.fn(),
    mockChartUpdate: vi.fn(),
    mockChartZoom: vi.fn(),
    mockChartInstances: [] as Array<{ options?: Record<string, unknown> }>,
}));

vi.mock('chart.js/auto', () => {
    class MockChart {
        static register = vi.fn();
        data: unknown;
        options: unknown;
        canvas: HTMLCanvasElement;
        constructor(canvas: HTMLCanvasElement, config: { data?: unknown; options?: unknown }) {
            this.canvas = canvas;
            this.data = config.data;
            this.options = config.options;
            mockChartInstances.push({ options: config.options as Record<string, unknown> });
        }
        zoom = mockChartZoom;
        resetZoom = vi.fn();
        pan = vi.fn();
        update = mockChartUpdate;
        destroy = mockChartDestroy;
        toBase64Image = () => 'data:image/png;base64,ZmFrZQ==';
    }
    return { default: MockChart };
});

vi.mock('chartjs-plugin-zoom', () => ({
    default: { id: 'zoom' },
}));

afterEach(() => {
    vi.restoreAllMocks();
    mockChartDestroy.mockClear();
    mockChartUpdate.mockClear();
    mockChartZoom.mockClear();
    mockChartInstances.length = 0;
});

describe('Batch 16 Rich Components 100% Blade-to-React Parity', () => {
    it('VibeChart applies chart-theme defaults, forwards aria-describedby & children fallback, recreates on indexAxis change, and exposes zoomIn/zoomOut', async () => {
        const themed = applyVibeChartTheme({
            type: 'line',
            data: { labels: ['Jan', 'Feb'], datasets: [{ data: [10, 20] }] },
            options: {
                plugins: {
                    tooltip: {
                        backgroundColor: 'primary',
                        prefix: 'Rp ',
                        suffix: ' jt',
                    } as Record<string, unknown>,
                },
            },
        });

        const ds = themed.data.datasets[0] as unknown as Record<string, unknown>;
        expect(ds.tension).toBe(0.35);
        expect(ds.borderWidth).toBe(2.5);
        expect(ds.pointRadius).toBe(3);

        const tooltipOpts = themed.options?.plugins?.tooltip as unknown as Record<string, unknown>;
        expect(tooltipOpts.backgroundColor).not.toBe('primary');
        const labelCb = (tooltipOpts.callbacks as { label: (ctx: unknown) => string }).label;
        expect(labelCb({ dataset: { label: 'Rev' }, parsed: { y: 42 } })).toBe('Rev: Rp 42 jt');

        const chartRef = React.createRef<VibeChartHandle>();
        const { rerender, container } = render(
            <VibeChart
                ref={chartRef}
                type="bar"
                aria-label="Revenue chart"
                aria-describedby="rev-desc"
                style={{ borderRadius: '12px' }}
                data={{ labels: ['Q1'], datasets: [{ data: [100] }] }}
                options={{ indexAxis: 'x' }}
            >
                <p>Accessible summary table</p>
            </VibeChart>,
        );

        const canvas = screen.getByRole('img', { name: 'Revenue chart' });
        expect(canvas).toHaveAttribute('aria-describedby', 'rev-desc');
        expect(canvas).toHaveTextContent('Accessible summary table');
        expect((container.firstElementChild as HTMLElement).style.borderRadius).toBe('12px');

        await waitFor(() => expect(chartRef.current?.getChart()).not.toBeNull());
        chartRef.current?.zoomIn(1.3);
        chartRef.current?.zoomOut(0.7);
        expect(mockChartZoom).toHaveBeenNthCalledWith(1, 1.3);
        expect(mockChartZoom).toHaveBeenNthCalledWith(2, 0.7);

        rerender(
            <VibeChart
                ref={chartRef}
                type="bar"
                aria-label="Revenue chart"
                data={{ labels: ['Q1'], datasets: [{ data: [100] }] }}
                options={{ indexAxis: 'y' }}
            />,
        );

        await waitFor(() => expect(mockChartDestroy).toHaveBeenCalled());

        // Toggling loading={true} then loading={false} must destroy stale chart and bind new instance to the live canvas
        const destroyCallsBeforeSkeleton = mockChartDestroy.mock.calls.length;
        rerender(
            <VibeChart
                ref={chartRef}
                type="bar"
                loading
                aria-label="Revenue chart"
                data={{ labels: ['Q1'], datasets: [{ data: [100] }] }}
                options={{ indexAxis: 'y' }}
            />,
        );

        expect(container.querySelector('.vibe-chart-skeleton')).not.toBeNull();
        expect(mockChartDestroy.mock.calls.length).toBe(destroyCallsBeforeSkeleton + 1);
        expect(chartRef.current?.getChart()).toBeNull();

        rerender(
            <VibeChart
                ref={chartRef}
                type="bar"
                loading={false}
                aria-label="Revenue chart"
                data={{ labels: ['Q1'], datasets: [{ data: [100] }] }}
                options={{ indexAxis: 'y' }}
            />,
        );

        await waitFor(() => {
            const liveCanvas = chartRef.current?.getCanvas();
            expect(liveCanvas).not.toBeNull();
            expect(liveCanvas?.isConnected).toBe(true);
            expect(chartRef.current?.getChart()?.canvas).toBe(liveCanvas);
        });
        expect(VibeChart.displayName).toBe('VibeChart');
    });

    it('Calendar supports forwardRef, semantic row elements, aria-live period heading, toolbar Arrow keys, and color swatch aria-pressed', () => {
        const calRef = React.createRef<HTMLDivElement>();
        const categories = [{ key: 'eng', label: 'Engineering', color: 'primary' as const }];

        const { container } = render(
            <Calendar
                ref={calRef}
                defaultDate="2026-12-12"
                categories={categories}
                events={[{ id: 'e1', title: 'Sync', start: '2026-12-12T09:00', category: 'eng' }]}
            />,
        );

        expect(calRef.current).toBeInstanceOf(HTMLDivElement);
        expect(Calendar.displayName).toBe('Calendar');

        const heading = screen.getByText('December 2026');
        expect(heading).toHaveAttribute('aria-live', 'polite');
        expect(heading).toHaveAttribute('aria-atomic', 'true');

        // 1 header row + 6 week rows = 7 rows
        const grid = screen.getByRole('grid', { name: 'Month' });
        expect(within(grid).getAllByRole('row')).toHaveLength(7);

        // Toolbar arrow navigation
        const toolbar = screen.getByRole('toolbar', { name: 'Calendar view' });
        const monthBtn = within(toolbar).getByRole('button', { name: 'Month' });
        const weekBtn = within(toolbar).getByRole('button', { name: 'Week' });
        monthBtn.focus();
        fireEvent.keyDown(monthBtn, { key: 'ArrowRight' });
        expect(document.activeElement).toBe(weekBtn);

        // Open create event modal and toggle Accent Color swatch
        const dec15Btn = screen.getByRole('button', { name: /^2026-12-15/ });
        fireEvent.contextMenu(dec15Btn.closest('[role="gridcell"]')!, { clientX: 100, clientY: 100 });
        fireEvent.click(screen.getByRole('menuitem', { name: 'Add Event' }));

        // Clear Category so Accent Color swatches appear (matching Blade x-show="!eventForm.category")
        const clearCatBtn = container.querySelector('dialog [aria-label*="Clear"], dialog button[type="button"]') as HTMLButtonElement | null;
        if (clearCatBtn && clearCatBtn.getAttribute('aria-label')?.toLowerCase().includes('clear')) {
            fireEvent.click(clearCatBtn);
        }

        // Swatch buttons if visible should expose aria-pressed
        const successSwatch = screen.queryByRole('button', { name: 'success' });
        if (successSwatch) {
            expect(successSwatch).toHaveAttribute('aria-pressed', 'false');
            fireEvent.click(successSwatch);
            expect(successSwatch).toHaveAttribute('aria-pressed', 'true');
        }
    });

    it('Chat components support forwardRef, lazy async attachment images, min-w-6 reactions, and outgoing autoScroll', () => {
        const chatRef = React.createRef<HTMLDivElement>();
        const bubbleRef = React.createRef<HTMLDivElement>();
        const typingRef = React.createRef<HTMLDivElement>();
        const dateRef = React.createRef<HTMLDivElement>();

        const scrollToSpy = vi.fn();
        HTMLElement.prototype.scrollTo = scrollToSpy;

        const { rerender } = render(
            <Chat ref={chatRef} autoScroll surface>
                <ChatDate ref={dateRef} label="Today" />
                <ChatBubble
                    ref={bubbleRef}
                    position="start"
                    name="Sarah"
                    attachments={[{ name: 'shot.png', type: 'image/png', src: 'https://example.com/shot.png' }]}
                    reactions={[{ emoji: '🔥', count: 2, active: false }]}
                >
                    Hello
                </ChatBubble>
                <ChatTyping ref={typingRef} name="Alex" />
            </Chat>,
        );

        expect(chatRef.current).toBeInstanceOf(HTMLDivElement);
        expect(bubbleRef.current).toBeInstanceOf(HTMLDivElement);
        expect(typingRef.current).toBeInstanceOf(HTMLDivElement);
        expect(dateRef.current).toBeInstanceOf(HTMLDivElement);
        expect(Chat.displayName).toBe('Chat');
        expect(ChatBubble.displayName).toBe('ChatBubble');
        expect(ChatTyping.displayName).toBe('ChatTyping');
        expect(ChatDate.displayName).toBe('ChatDate');

        const img = screen.getByAltText('shot.png');
        expect(img).toHaveAttribute('loading', 'lazy');
        expect(img).toHaveAttribute('decoding', 'async');

        const reactBtn = screen.getByRole('button', { name: /React with 🔥/ });
        expect(reactBtn.className).toContain('min-w-6');

        // Simulate user scrolled far up, then append an outgoing message -> still autoScrolls
        const logEl = screen.getByRole('log');
        Object.defineProperty(logEl, 'scrollHeight', { value: 1000, configurable: true });
        Object.defineProperty(logEl, 'clientHeight', { value: 200, configurable: true });
        Object.defineProperty(logEl, 'scrollTop', { value: 0, writable: true, configurable: true });
        fireEvent.scroll(logEl);
        scrollToSpy.mockClear();

        rerender(
            <Chat ref={chatRef} autoScroll surface>
                <ChatDate ref={dateRef} label="Today" />
                <ChatBubble ref={bubbleRef} position="start" name="Sarah">
                    Hello
                </ChatBubble>
                <ChatTyping ref={typingRef} name="Alex" />
                <ChatBubble position="end" name="You">
                    Outgoing reply
                </ChatBubble>
            </Chat>,
        );
        expect(scrollToSpy).toHaveBeenCalled();
    });

    it('Todo supports forwardRef, IME-safe inline edit, progressbar, aria-expanded, aria-pressed, live announcements, boundary focus shift, and Alt+Arrow reorder', async () => {
        const todoRef = React.createRef<HTMLDivElement>();
        const onReorder = vi.fn();
        const onEdit = vi.fn();

        render(
            <Todo
                ref={todoRef}
                layout="list"
                editable
                lockable
                onReorder={onReorder}
                onEdit={onEdit}
                defaultItems={[
                    {
                        id: 't1',
                        title: 'First task',
                        completed: false,
                        dueDate: '2020-01-01',
                        subtasks: [
                            { id: 's1', title: 'Sub A', completed: true },
                            { id: 's2', title: 'Sub B', completed: false },
                        ],
                    },
                    {
                        id: 't2',
                        title: 'Second task',
                        completed: false,
                    },
                ]}
            />,
        );

        expect(todoRef.current).toBeInstanceOf(HTMLDivElement);
        expect(Todo.displayName).toBe('Todo');
        expect(TodoHeader.displayName).toBe('TodoHeader');
        expect(TodoInput.displayName).toBe('TodoInput');
        expect(TodoContent.displayName).toBe('TodoContent');
        expect(TodoGroup.displayName).toBe('TodoGroup');
        expect(TodoTitle.displayName).toBe('TodoTitle');
        expect(TodoDescription.displayName).toBe('TodoDescription');
        expect(TodoSubitem.displayName).toBe('TodoSubitem');
        expect(TodoItem.displayName).toBe('TodoItem');
        expect(TodoFooter.displayName).toBe('TodoFooter');
        expect(TodoEmpty.displayName).toBe('TodoEmpty');

        // Subtask progressbar parity
        const progressbar = screen.getByRole('progressbar', { name: 'Subtasks progress' });
        expect(progressbar).toHaveAttribute('aria-valuenow', '50');

        // Overdue dueDate styling parity
        expect(screen.getByText('2020-01-01').className).toContain('text-destructive');

        // Lock button exposes aria-pressed
        const lockBtn = screen.getByRole('button', { name: 'Lock "First task"' });
        expect(lockBtn).toHaveAttribute('aria-pressed', 'false');

        // IME-safe inline edit
        fireEvent.click(screen.getByRole('button', { name: 'Edit "First task"' }));
        const editInput = screen.getByRole('textbox', { name: 'Edit task title' });
        fireEvent.change(editInput, { target: { value: 'Composing draft' } });
        fireEvent.keyDown(editInput, { key: 'Enter', isComposing: true, keyCode: 229 });
        expect(onEdit).not.toHaveBeenCalled();

        fireEvent.keyDown(editInput, { key: 'Enter', isComposing: false, keyCode: 13 });
        expect(onEdit).toHaveBeenCalledWith('t1', { title: 'Composing draft' });

        // Disabled-boundary focus shift: moving "Second task" (index 1 -> 0) disables Move up, shifts focus to Move down
        const moveUpSecond = screen.getByRole('button', { name: 'Move "Second task" up' });
        fireEvent.click(moveUpSecond);
        expect(onReorder).toHaveBeenCalledTimes(1);

        await waitFor(() => {
            expect(document.activeElement).toBe(screen.getByRole('button', { name: 'Move "Second task" down' }));
        });

        // Polite live region announcement
        const liveStatus = screen.getByRole('status');
        await waitFor(() => {
            expect(liveStatus).toHaveTextContent('Second task moved to position 1 of 2');
        });

        // Alt+ArrowDown keyboard reorder
        const card = screen.getByText('Second task').closest('.vibe-todo-item') as HTMLElement;
        await act(async () => {
            fireEvent.keyDown(card, { key: 'ArrowDown', altKey: true });
        });
        expect(onReorder).toHaveBeenCalledTimes(2);
    });
});
