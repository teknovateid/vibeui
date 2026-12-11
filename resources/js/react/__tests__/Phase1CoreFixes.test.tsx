import * as React from 'react';
import { act, fireEvent, render, screen, waitFor, within } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    AlertProvider,
    ButtonDelete,
    ButtonEdit,
    ButtonShow,
    ImageGallery,
    InputFile,
    InputQuantity,
    Nav,
    NavGroup,
    NavItem,
    NavLabel,
    NavPinned,
    VibeChart,
    VibeImage,
    type VibeChartHandle,
} from '..';

const {
    mockChartZoom,
    mockChartResetZoom,
    mockChartPan,
    mockChartUpdate,
    mockChartDestroy,
    mockChartRegister,
} = vi.hoisted(() => ({
    mockChartZoom: vi.fn(),
    mockChartResetZoom: vi.fn(),
    mockChartPan: vi.fn(),
    mockChartUpdate: vi.fn(),
    mockChartDestroy: vi.fn(),
    mockChartRegister: vi.fn(),
}));

vi.mock('chart.js/auto', () => {
    class MockChart {
        static register = mockChartRegister;
        data: unknown;
        options: unknown;
        canvas: HTMLCanvasElement;
        constructor(canvas: HTMLCanvasElement, config: { data?: unknown; options?: unknown }) {
            this.canvas = canvas;
            this.data = config.data;
            this.options = config.options;
        }
        zoom = mockChartZoom;
        resetZoom = mockChartResetZoom;
        pan = mockChartPan;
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
    vi.useRealTimers();
    window.localStorage.clear();
});

describe('Phase 1 Core Parity & Bug Fixes', () => {
    it('registers chartjs-plugin-zoom lazily and exposes imperative VibeChartHandle controls', async () => {
        mockChartRegister.mockClear();
        mockChartZoom.mockClear();
        mockChartResetZoom.mockClear();
        mockChartPan.mockClear();

        const chartRef = React.createRef<VibeChartHandle>();

        render(
            <VibeChart
                ref={chartRef}
                id="revenue-chart"
                label="Monthly Revenue"
                type="line"
                zoom
                data={{ labels: ['Jan', 'Feb'], datasets: [{ label: 'Rev', data: [10, 20] }] }}
            />,
        );

        expect(document.getElementById('revenue-chart')).not.toBeNull();
        expect(screen.getByRole('img', { name: 'Monthly Revenue' })).toBeInTheDocument();

        await waitFor(() => expect(mockChartRegister).toHaveBeenCalledTimes(1));
        await waitFor(() => expect(chartRef.current?.getChart()).not.toBeNull());

        chartRef.current?.zoom(1.4);
        chartRef.current?.pan({ x: 25 });
        chartRef.current?.resetZoom();
        chartRef.current?.update('none');

        expect(mockChartZoom).toHaveBeenCalledWith(1.4);
        expect(mockChartPan).toHaveBeenCalledWith({ x: 25 });
        expect(mockChartResetZoom).toHaveBeenCalledTimes(1);
        expect(mockChartUpdate).toHaveBeenCalledWith('none');
    });

    it('uses AlertProvider confirm dialog instead of window.confirm in ButtonDelete and supports async fetch/onLoad', async () => {
        const confirmSpy = vi.spyOn(window, 'confirm').mockImplementation(() => true);
        const onConfirm = vi.fn().mockResolvedValue(undefined);
        const fetchMock = vi.fn().mockResolvedValue({
            ok: true,
            status: 200,
            headers: { get: () => 'application/json' },
            json: async () => ({ deleted: true }),
        });
        vi.stubGlobal('fetch', fetchMock);

        render(
            <AlertProvider>
                <ButtonDelete
                    confirm
                    confirmTitle="Remove invoice?"
                    confirmMessage="This cannot be restored."
                    confirmText="Delete invoice"
                    cancelText="Keep"
                    url="/api/invoices/42"
                    onConfirm={onConfirm}
                />
            </AlertProvider>,
        );

        fireEvent.click(screen.getByRole('button', { name: 'Delete' }));
        expect(confirmSpy).not.toHaveBeenCalled();

        await waitFor(() => expect(screen.getByText('Remove invoice?')).toBeInTheDocument());
        fireEvent.click(screen.getByRole('button', { name: 'Delete invoice' }));

        await waitFor(() => expect(onConfirm).toHaveBeenCalledTimes(1));
        await waitFor(() => expect(fetchMock).toHaveBeenCalledWith('/api/invoices/42', expect.objectContaining({ method: 'DELETE' })));

        // ButtonShow & ButtonEdit support async onLoad callbacks
        const onLoadShow = vi.fn().mockResolvedValue(undefined);
        const onLoadEdit = vi.fn().mockResolvedValue(undefined);
        render(
            <div>
                <ButtonShow onLoad={onLoadShow} />
                <ButtonEdit onLoad={onLoadEdit} />
            </div>,
        );
        fireEvent.click(screen.getByRole('button', { name: 'View' }));
        fireEvent.click(screen.getByRole('button', { name: 'Edit' }));
        await waitFor(() => {
            expect(onLoadShow).toHaveBeenCalledTimes(1);
            expect(onLoadEdit).toHaveBeenCalledTimes(1);
        });
    });

    it('clears all selected files in default InputFile multi-mode and displays existingUrl preview in dropzone', () => {
        const onFilesChange = vi.fn();
        const { container } = render(
            <InputFile
                name="attachments[]"
                multiple
                placeholder="Choose documents"
                removeText="Clear"
                onFilesChange={onFilesChange}
            />,
        );

        const input = container.querySelector('input[type="file"]') as HTMLInputElement;
        const f1 = new File(['a'], 'alpha.pdf', { type: 'application/pdf' });
        const f2 = new File(['b'], 'beta.pdf', { type: 'application/pdf' });
        fireEvent.change(input, { target: { files: [f1, f2] } });

        expect(screen.getByText('alpha.pdf, beta.pdf')).toBeInTheDocument();

        fireEvent.click(screen.getByRole('button', { name: 'Clear' }));
        expect(screen.getByText('Choose documents')).toBeInTheDocument();
        expect(onFilesChange).toHaveBeenLastCalledWith([]);

        const onRemoveExisting = vi.fn();
        render(
            <InputFile
                variant="dropzone"
                existingUrl="/images/banner.jpg"
                dropText="Upload banner"
                removeText="Remove banner"
                onRemoveExisting={onRemoveExisting}
            />,
        );

        expect(screen.getByRole('img', { name: 'Preview' })).toHaveAttribute('src', '/images/banner.jpg');
        fireEvent.click(screen.getByRole('button', { name: 'Remove banner preview' }));
        expect(onRemoveExisting).toHaveBeenCalledTimes(1);
        expect(screen.queryByRole('img', { name: 'Preview' })).toBeNull();
    });

    it('supports gap/subtle InputQuantity layouts, keyboard clicks, SVG icons, and longPress gating', () => {
        const onGapChange = vi.fn();
        const { container } = render(
            <InputQuantity layout="gap" defaultValue={2} min={0} max={10} onValueChange={onGapChange} />,
        );
        expect(container.querySelectorAll('svg')).toHaveLength(2);
        fireEvent.click(screen.getByRole('button', { name: 'Increase quantity' }));
        expect(onGapChange).toHaveBeenCalledWith(3);

        vi.useFakeTimers();
        const onHoldChange = vi.fn();
        render(<InputQuantity layout="subtle" defaultValue={1} min={0} max={10} longPress onValueChange={onHoldChange} />);
        const incButtons = screen.getAllByRole('button', { name: 'Increase quantity' });
        const subtleInc = incButtons[incButtons.length - 1];

        fireEvent.pointerDown(subtleInc, { button: 0 });
        expect(onHoldChange).toHaveBeenCalledWith(2);

        act(() => {
            vi.advanceTimersByTime(520);
        });
        expect(onHoldChange.mock.calls.length).toBeGreaterThanOrEqual(3);
        fireEvent.pointerUp(subtleInc);
    });

    it('supports VibeImage class props and ImageLightbox keyboard/pan controls without raw glyph strings', async () => {
        render(
            <ImageGallery>
                <VibeImage
                    src="/one.jpg"
                    alt="First photo"
                    zoom
                    imgClassName="custom-img-cls"
                />
                <VibeImage
                    src="/two.jpg"
                    alt="Second photo"
                    zoom
                />
                <VibeImage
                    fallback="initials"
                    name="Jane Doe"
                    initialsClassName="custom-initials-cls"
                />
            </ImageGallery>,
        );

        expect(screen.getByText('JD').className).toContain('custom-initials-cls');
        expect(screen.getByRole('img', { name: 'First photo' }).className).toContain('custom-img-cls');

        fireEvent.click(screen.getByRole('button', { name: 'Zoom image: First photo' }));
        const dialog = screen.getByRole('dialog');
        expect(dialog).toBeInTheDocument();
        expect(screen.getByText('1 / 2')).toBeInTheDocument();

        // Keyboard navigation and zoom
        fireEvent.keyDown(window, { key: 'ArrowRight' });
        await waitFor(() => expect(screen.getByText('2 / 2')).toBeInTheDocument());

        fireEvent.keyDown(window, { key: '+' });
        expect(screen.getByText('150%')).toBeInTheDocument();

        // Pointer drag panning while zoomed
        const zoomedImg = dialog.querySelector('img') as HTMLImageElement;
        fireEvent.pointerDown(zoomedImg, { button: 0, clientX: 100, clientY: 100 });
        fireEvent.pointerMove(zoomedImg, { clientX: 135, clientY: 80 });
        fireEvent.pointerUp(zoomedImg);
        expect(zoomedImg.style.transform).toContain('translate3d(35px, -20px, 0px)');

        fireEvent.keyDown(window, { key: '0' });
        expect(screen.getByText('100%')).toBeInTheDocument();
    });

    it('renders NavItem pin buttons as valid sibling buttons outside <a> and syncs NavPinned', () => {
        const onSpaSelect = vi.fn();
        render(
            <Nav variant="sidebar" pinnable maxPin={5} storageKey="test-nav-pins">
                <NavPinned
                    title="Pinned"
                    renderLink={({ href, className, children: linkChildren, 'aria-current': ariaCurrent }) => (
                        <a
                            href={href}
                            className={className}
                            aria-current={ariaCurrent}
                            onClick={(e) => {
                                e.preventDefault();
                                onSpaSelect(href);
                            }}
                        >
                            {linkChildren}
                        </a>
                    )}
                />
                <NavLabel collapsible defaultOpen title="Components">
                    <NavItem href="/docs/react/chart" pinId="chart">
                        Chart
                    </NavItem>
                    <NavGroup title="Input" defaultOpen>
                        <NavItem href="/docs/react/input" pinId="input">
                            Text Input
                        </NavItem>
                    </NavGroup>
                </NavLabel>
            </Nav>,
        );

        const chartLink = screen.getByRole('link', { name: 'Chart' });
        expect(chartLink.querySelector('button')).toBeNull();
        expect(chartLink.className).toContain('flex-1');
        expect(chartLink.className).toContain('min-w-0');

        // NavGroup suppresses automatic pin button
        expect(screen.queryByRole('button', { name: 'Pin Text Input' })).toBeNull();

        const pinChartBtn = screen.getByRole('button', { name: 'Pin Chart' });
        expect(pinChartBtn.className).toContain('shrink-0');
        expect(pinChartBtn.className).not.toContain('absolute');

        fireEvent.click(pinChartBtn);
        expect(screen.getByText('Pinned')).toBeInTheDocument();
        expect(screen.getByText('1 / 5')).toBeInTheDocument();

        const pinnedLinks = screen.getAllByRole('link', { name: 'Chart' });
        expect(pinnedLinks).toHaveLength(2);
        fireEvent.click(pinnedLinks[0]);
        expect(onSpaSelect).toHaveBeenCalledWith('/docs/react/chart');

        const pinnedContainer = screen.getByText('Pinned').closest('.vibe-nav-pinned-container') as HTMLElement;
        const pinnedShortcutLink = within(pinnedContainer).getByRole('link', { name: 'Chart' });
        expect(pinnedShortcutLink.className).toContain('flex-1');
        expect(pinnedShortcutLink.className).toContain('min-w-0');
        const pinnedUnpinBtn = within(pinnedContainer).getByRole('button', { name: 'Unpin Chart' });
        expect(pinnedUnpinBtn.className).toContain('shrink-0');
        expect(pinnedUnpinBtn.className).not.toContain('absolute');
        expect(pinnedUnpinBtn.className).toContain('lg:opacity-0');
        expect(pinnedUnpinBtn.className).toContain('lg:group-hover/nav-item:opacity-100');
        expect(pinnedUnpinBtn.className).toContain('focus-visible:opacity-100');

        fireEvent.click(pinnedUnpinBtn);
        expect(screen.queryByText('Pinned')).toBeNull();
        expect(screen.getByRole('button', { name: 'Pin Chart' })).toBeInTheDocument();
    });
});
