import { StrictMode } from 'react';
import { act, fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    Accordion,
    AccordionItem,
    AlertProvider,
    Dropdown,
    DropdownItem,
    DropdownMenu,
    DropdownTrigger,
    Modal,
    Sheet,
    SheetHandle,
    ToastProvider,
    Todo,
    configureVibe,
    getVibeConfig,
    resetVibeConfig,
    useVibeAlert,
    useVibeToast,
} from '..';
import { playAudioFeedback, registerSound, unregisterSound } from '../lib/sound';

describe('Accordion, Alert FIFO queue, Toast promise/loading & Modal parity', () => {
    it('renders Accordion with heading button triggers, Blade active card ring, hidden=until-found, and beforematch', () => {
        const { container } = render(
            <Accordion variant="card" type="single" collapsible defaultValue="first">
                <AccordionItem value="first" title="Billing" subtitle="Invoices & taxes" badge="Pro">
                    Billing content body
                </AccordionItem>
                <AccordionItem value="second" title="Security">
                    SSO & audit logs
                </AccordionItem>
            </Accordion>,
        );

        expect(container.querySelectorAll('details')).toHaveLength(0);

        const firstBtn = screen.getByRole('button', { name: /Billing/i });
        const secondBtn = screen.getByRole('button', { name: /Security/i });
        expect(firstBtn).toHaveAttribute('aria-expanded', 'true');
        expect(secondBtn).toHaveAttribute('aria-expanded', 'false');

        const firstItem = firstBtn.closest('[data-accordion-item]') ?? firstBtn.parentElement?.parentElement;
        expect(firstItem?.className).toContain('border-primary/40');
        expect(firstItem?.className).toContain('ring-1');
        expect(firstItem?.className).toContain('ring-primary/20');

        const secondRegion = document.getElementById(secondBtn.getAttribute('aria-controls')!)!;
        expect(secondRegion).toHaveAttribute('role', 'region');
        expect(secondRegion).toHaveAttribute('hidden', 'until-found');

        // Dispatch beforematch to reveal hidden region automatically
        fireEvent(secondRegion, new Event('beforematch', { bubbles: true }));
        expect(secondBtn).toHaveAttribute('aria-expanded', 'true');
        expect(firstBtn).toHaveAttribute('aria-expanded', 'false');
    });

    it('processes AlertProvider confirm() calls in strict FIFO sequence', async () => {
        const resolved: boolean[] = [];

        function QueueHarness() {
            const { confirm } = useVibeAlert();
            return (
                <button
                    type="button"
                    onClick={() => {
                        void confirm({ title: 'First Confirm', message: 'Step 1?' }).then((v) => resolved.push(v));
                        void confirm({ title: 'Second Confirm', message: 'Step 2?' }).then((v) => resolved.push(v));
                    }}
                >
                    Trigger Queue
                </button>
            );
        }

        render(
            <AlertProvider>
                <QueueHarness />
            </AlertProvider>,
        );

        fireEvent.click(screen.getByRole('button', { name: 'Trigger Queue' }));

        await waitFor(() => expect(screen.getByText('First Confirm')).toBeInTheDocument());
        expect(screen.queryByText('Second Confirm')).toBeNull();

        fireEvent.click(screen.getByRole('button', { name: 'Confirm' }));

        await waitFor(() => expect(screen.getByText('Second Confirm')).toBeInTheDocument());
        fireEvent.click(screen.getByRole('button', { name: 'Cancel' }));

        await waitFor(() => expect(resolved).toEqual([true, false]));
    });

    it('supports ToastProvider loading(), update(), promise(), and compact layout', async () => {
        let controller!: ReturnType<typeof useVibeToast>;

        function ToastHarness() {
            controller = useVibeToast();
            return null;
        }

        render(
            <ToastProvider compact>
                <ToastHarness />
            </ToastProvider>,
        );

        let toastId = '';
        act(() => {
            toastId = controller.loading('Uploading bundle...');
        });
        expect(screen.getByText('Uploading bundle...')).toBeInTheDocument();

        act(() => {
            controller.update(toastId, { type: 'success', title: 'Upload complete', message: '42 KB synced' });
        });
        expect(screen.getByText('Upload complete')).toBeInTheDocument();

        await act(async () => {
            await controller.promise(Promise.resolve('ok'), {
                loading: 'Deploying...',
                success: 'Deployed!',
                error: 'Failed',
            });
        });
        expect(screen.getByText('Deployed!')).toBeInTheDocument();
    });

    it('defaults Modal to size="2xl" and applies pop feedback when non-dismissible backdrop or Escape is triggered', async () => {
        const onOpenChange = vi.fn();
        render(
            <Modal open dismissible={false} animation="pop" onOpenChange={onOpenChange} title="Locked Dialog">
                Body
            </Modal>,
        );

        const dialog = document.querySelector('dialog')!;
        expect(dialog.className).toContain('sm:max-w-2xl');
        expect(dialog.className).toContain('animate-vibe-pop');

        fireEvent.click(dialog);
        expect(onOpenChange).not.toHaveBeenCalled();
        await waitFor(() => expect(dialog.className).toContain('animate-vibe-dismiss-pop'));
        expect(dialog.className).not.toContain('animate-vibe-shake');
        expect(dialog.className).not.toContain('animate-vibe-pop');

        fireEvent.keyDown(dialog, { key: 'Escape' });
        expect(onOpenChange).not.toHaveBeenCalled();
        await waitFor(() => expect(dialog.className).toContain('animate-vibe-dismiss-pop'));

        render(
            <Dropdown>
                <DropdownTrigger>Open Actions</DropdownTrigger>
                <DropdownMenu>
                    <DropdownItem>Edit</DropdownItem>
                </DropdownMenu>
            </Dropdown>,
        );
        fireEvent.click(screen.getByRole('button', { name: 'Open Actions' }));
        const menuPanel = document.querySelector('.vibe-dropdown-menu') as HTMLElement | null;
        expect(menuPanel).not.toBeNull();
        expect(menuPanel!.className).toContain('animate-vibe-fade-up');
        expect(menuPanel!.className).not.toContain('animate-vibe-pop');
    });

    it('keeps Modal default fade-up entrance and applies pop feedback on non-dismissible Sheet and Alert', async () => {
        const onModalChange = vi.fn();
        const onSheetChange = vi.fn();

        function AlertLockedHarness() {
            const { confirm } = useVibeAlert();
            return (
                <>
                    <button type="button" onClick={() => void confirm({ title: 'Locked Confirm', message: 'Cannot backdrop dismiss' })}>
                        Open Locked Confirm
                    </button>
                    <button
                        type="button"
                        onClick={() => void confirm({ title: 'Animated Confirm', message: 'Pop only on blocked dismiss', animation: 'shake' })}
                    >
                        Open Shake Confirm
                    </button>
                </>
            );
        }

        render(
            <AlertProvider sound={false}>
                <Modal open dismissible={false} onOpenChange={onModalChange} title="Default Entrance">
                    Modal body
                </Modal>
                <Sheet open dismissible={false} onOpenChange={onSheetChange} title="Locked Drawer">
                    Sheet body
                </Sheet>
                <AlertLockedHarness />
            </AlertProvider>,
        );

        const dialogs = Array.from(document.querySelectorAll('dialog'));
        const modalDialog = dialogs.find((d) => d.className.includes('vibe-modal-container'))!;
        const sheetDialog = dialogs.find((d) => d.className.includes('vibe-sheet-fixed'))!;

        expect(modalDialog.className).toContain('animate-vibe-fade-up');
        expect(modalDialog.className).not.toContain('animate-vibe-pop');

        fireEvent.click(sheetDialog);
        expect(onSheetChange).not.toHaveBeenCalled();
        await waitFor(() => expect(sheetDialog.className).toContain('animate-vibe-dismiss-pop'));
        expect(sheetDialog.className).not.toContain('animate-vibe-shake');

        fireEvent.click(screen.getByRole('button', { name: 'Open Locked Confirm' }));
        await waitFor(() => expect(screen.getByText('Locked Confirm')).toBeInTheDocument());

        const alertDialog = document.querySelector('dialog[role="alertdialog"][open]') as HTMLDialogElement;
        fireEvent.click(alertDialog);
        await waitFor(() => expect(alertDialog.className).toContain('animate-vibe-dismiss-pop'));
        expect(alertDialog.className).not.toContain('animate-vibe-shake');

        fireEvent.keyDown(alertDialog, { key: 'Escape' });
        await waitFor(() => expect(screen.queryByText('Locked Confirm')).toBeNull());

        fireEvent.click(screen.getByRole('button', { name: 'Open Shake Confirm' }));
        await waitFor(() => expect(screen.getByText('Animated Confirm')).toBeInTheDocument());
        const animatedCard = screen.getByText('Animated Confirm').closest('.isolate') as HTMLElement;
        expect(animatedCard.className).toContain('animate-vibe-shake');
        fireEvent.click(alertDialog);
        await waitFor(() => expect(alertDialog.className).toContain('animate-vibe-dismiss-pop'));
        expect(animatedCard.className).not.toContain('animate-vibe-shake');
    });

    it('removes transparent/semi-transparent Modal variants and avoids double-animation flicker when WAAPI is available', async () => {
        const origAnimate = Element.prototype.animate;
        const origAnimation = (globalThis as Record<string, unknown>).Animation;
        const origKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;
        const origShowModal = HTMLDialogElement.prototype.showModal;
        let managedAtShowModal = false;

        (globalThis as Record<string, unknown>).KeyframeEffect = function FakeKeyframeEffect() {};
        (globalThis as Record<string, unknown>).Animation = function FakeAnimation() {
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
            };
        };
        Element.prototype.animate = vi.fn(() => {
            const anim = {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
            } as unknown as Animation;
            return anim;
        });

        HTMLDialogElement.prototype.showModal = function showModalSpy(this: HTMLDialogElement) {
            managedAtShowModal = this.classList.contains('vibe-motion-managed');
            this.setAttribute('open', '');
        };

        try {
            const onChange = vi.fn();
            const { rerender, unmount } = render(
                <>
                    <Modal open variant="elevated" onOpenChange={onChange} title="Opaque Solid Modal">
                        Body
                    </Modal>
                    <Sheet open onOpenChange={onChange} title="Smooth Sheet">
                        Sheet body
                    </Sheet>
                </>,
            );

            const modalDialog = document.querySelector('dialog.vibe-modal-container') as HTMLDialogElement;
            const sheetDialog = document.querySelector('dialog.vibe-sheet-fixed') as HTMLDialogElement;
            expect(managedAtShowModal).toBe(true);
            expect(modalDialog.className).toContain('bg-card');
            expect(modalDialog.className).not.toContain('bg-transparent');
            expect(modalDialog.className).not.toContain('bg-muted/50');
            expect(modalDialog.className).not.toContain('animate-vibe-fade-up');
            expect(sheetDialog.classList.contains('vibe-motion-managed')).toBe(true);
            expect(sheetDialog.className).not.toContain('animate-vibe-slide-right');

            rerender(
                <>
                    <Modal open variant="container" onOpenChange={onChange} title="Container Modal">
                        Body
                    </Modal>
                    <Sheet open position="left" onOpenChange={onChange} title="Smooth Sheet">
                        Sheet body
                    </Sheet>
                </>,
            );
            expect(modalDialog.className).toContain('bg-container');
            expect(modalDialog.classList.contains('vibe-motion-managed')).toBe(true);
            expect(sheetDialog.classList.contains('vibe-motion-managed')).toBe(true);
            expect(sheetDialog.className).not.toContain('animate-vibe-slide-left');
            expect(Element.prototype.animate).toHaveBeenCalledWith(
                [{ opacity: 0 }, { opacity: 1 }],
                expect.objectContaining({ pseudoElement: '::backdrop' }),
            );
            await new Promise((resolve) => setTimeout(resolve, 30));
            unmount();
        } finally {
            Element.prototype.animate = origAnimate;
            if (origAnimation === undefined) {
                delete (globalThis as Record<string, unknown>).Animation;
            } else {
                (globalThis as Record<string, unknown>).Animation = origAnimation;
            }
            if (origKeyframeEffect === undefined) {
                delete (globalThis as Record<string, unknown>).KeyframeEffect;
            } else {
                (globalThis as Record<string, unknown>).KeyframeEffect = origKeyframeEffect;
            }
            HTMLDialogElement.prototype.showModal = origShowModal;
        }
    });

    it('renders Todo board columns symmetrically with non-truncated titles and metadata below title', () => {
        const { container } = render(
            <Todo
                layout="board"
                defaultItems={[
                    { id: '1', title: 'Wire Inertia useForm errors', completed: true, group: 'Frontend', priority: 'high' },
                    { id: '2', title: 'Review DataTable bulk selection UX', completed: false, group: 'Release', priority: 'low' },
                ]}
            />,
        );

        const titleEl = screen.getByText('Wire Inertia useForm errors');
        expect(titleEl).toBeInTheDocument();
        expect(titleEl.className).not.toContain('truncate');
        expect(screen.getByText('Review DataTable bulk selection UX')).toBeInTheDocument();
        expect(container.querySelector('.md\\:flex-row')).not.toBeNull();
    });

    it('resizes relative sidebar Sheet via drag, minify snap, and keyboard arrow steps', () => {
        const onMinifiedChange = vi.fn();
        render(
            <Sheet
                layout="relative"
                variant="sidebar"
                position="left"
                size={260}
                minSize={150}
                maxSize={420}
                minifiedSize={76}
                behavior="minify"
                resizable
                onMinifiedChange={onMinifiedChange}
                title="Sidebar"
            >
                Nav Items
            </Sheet>,
        );

        const aside = document.querySelector('aside.vibe-sheet') as HTMLElement;
        expect(aside).toHaveStyle({ width: '260px' });
        expect(aside).toHaveClass('overflow-visible');

        const separator = screen.getByRole('separator', { name: 'Resize panel' });
        fireEvent.mouseDown(separator, { clientX: 260 });
        expect(document.body.style.cursor).toBe('col-resize');
        expect(document.body.style.userSelect).toBe('none');
        expect(aside.className).not.toContain('transition-');

        fireEvent.mouseMove(window, { clientX: 340 });
        expect(aside).toHaveStyle({ width: '340px' });

        fireEvent.mouseUp(window);
        expect(document.body.style.cursor).toBe('');
        expect(document.body.style.userSelect).toBe('');

        // Keyboard step resize works identically from Separator ARIA role
        fireEvent.keyDown(separator, { key: 'ArrowRight' });
        expect(aside).toHaveStyle({ width: '356px' });

        // Dragging below minified threshold snaps to minifiedSize, then dragging right restores it
        fireEvent.mouseDown(separator, { clientX: 356 });
        fireEvent.mouseMove(window, { clientX: 90 });
        expect(onMinifiedChange).toHaveBeenLastCalledWith(true);
        fireEvent.mouseUp(window);
        expect(aside).toHaveStyle({ width: '76px' });

        fireEvent.mouseDown(separator, { clientX: 76 });
        fireEvent.mouseMove(window, { clientX: 240 });
        expect(onMinifiedChange).toHaveBeenLastCalledWith(false);
        expect(aside).toHaveStyle({ width: '240px' });
        fireEvent.mouseUp(window);
    });

    it('supports custom SheetHandle indicator, resizeHandle="both", and custom edge SVG resizeHandle', () => {
        const { rerender } = render(
            <Sheet
                layout="relative"
                position="bottom"
                size={260}
                minSize={140}
                maxSize={420}
                resizable
                title="Bottom Sheet"
            >
                <SheetHandle>
                    <svg data-testid="custom-svg-grip" viewBox="0 0 24 8" />
                </SheetHandle>
                <div>Sheet content</div>
            </Sheet>,
        );

        const aside = document.querySelector('aside.vibe-sheet') as HTMLElement;
        const handleEl = aside.querySelector('.vibe-sheet-custom-handle');
        expect(handleEl).not.toBeNull();
        expect(handleEl).toHaveClass('w-fit');
        expect(handleEl).not.toHaveClass('w-full');
        expect(screen.getByTestId('custom-svg-grip')).toBeInTheDocument();
        expect(aside.querySelector('.vibe-sheet-resize-handle')).toBeNull();

        const customSeparator = screen.getByRole('separator', { name: 'Resize panel' });
        fireEvent.mouseDown(customSeparator, { clientY: 300 });
        fireEvent.mouseMove(window, { clientY: 240 });
        expect(aside).toHaveStyle({ height: '320px' });
        fireEvent.mouseUp(window);

        fireEvent.keyDown(customSeparator, { key: 'ArrowUp' });
        expect(aside).toHaveStyle({ height: '336px' });

        rerender(
            <Sheet
                layout="relative"
                position="bottom"
                size={260}
                minSize={140}
                maxSize={420}
                resizable
                resizeHandle="both"
                title="Bottom Sheet"
            >
                <SheetHandle />
                <div>Sheet content</div>
            </Sheet>,
        );
        expect(aside.querySelector('.vibe-sheet-custom-handle')).not.toBeNull();
        expect(aside.querySelector('.vibe-sheet-resize-handle')).not.toBeNull();

        rerender(
            <Sheet
                layout="relative"
                position="left"
                size={260}
                minSize={140}
                maxSize={420}
                resizable
                resizeHandle={<svg data-testid="edge-svg-grip" viewBox="0 0 12 24" />}
                title="Sidebar"
            >
                <div>Sidebar content</div>
            </Sheet>,
        );
        const edgeHandle = aside.querySelector('.vibe-sheet-resize-handle');
        expect(edgeHandle).not.toBeNull();
        expect(edgeHandle).toHaveClass('top-1/2');
        expect(edgeHandle).not.toHaveClass('inset-y-0');
        expect(edgeHandle?.querySelector('[data-testid="edge-svg-grip"]')).not.toBeNull();
    });

    it('keeps fixed resizable Sheet open when drag reaches maxSize and releases pointer outside dialog', () => {
        vi.useFakeTimers();
        try {
            const onOpenChange = vi.fn();
            render(
                <Sheet
                    open
                    layout="fixed"
                    position="right"
                    size={320}
                    minSize={200}
                    maxSize={480}
                    resizable
                    onOpenChange={onOpenChange}
                    title="Resizable Overlay"
                >
                    Sheet body
                </Sheet>,
            );

            const dialog = document.querySelector('dialog.vibe-sheet-fixed') as HTMLDialogElement;
            dialog.getBoundingClientRect = () =>
                ({ left: 800, top: 0, right: 1280, bottom: 800, width: 480, height: 800, x: 800, y: 0, toJSON: () => ({}) }) as DOMRect;

            const separator = screen.getByRole('separator', { name: 'Resize panel' });

            // Drag past maxSize (outside dialog bounds) and release via mouse + click
            fireEvent.pointerDown(separator, { button: 0, clientX: 960, clientY: 200 });
            fireEvent.mouseDown(separator, { button: 0, clientX: 960, clientY: 200 });
            fireEvent.mouseMove(window, { clientX: 100, clientY: 200 });
            expect(dialog).toHaveStyle({ width: '480px' });

            fireEvent.mouseUp(window, { clientX: 100, clientY: 200 });
            fireEvent.pointerUp(dialog, { clientX: 100, clientY: 200 });
            fireEvent.click(dialog, { clientX: 100, clientY: 200 });
            expect(onOpenChange).not.toHaveBeenCalled();

            // Mouse-only sequence without pointerup still suppresses trailing click
            fireEvent.mouseDown(separator, { button: 0, clientX: 800, clientY: 200 });
            fireEvent.mouseMove(window, { clientX: 80, clientY: 200 });
            fireEvent.mouseUp(window, { clientX: 80, clientY: 200 });
            fireEvent.click(dialog, { clientX: 80, clientY: 200 });
            expect(onOpenChange).not.toHaveBeenCalled();

            // Genuine backdrop click after release cooldown dismisses normally
            vi.advanceTimersByTime(200);
            fireEvent.click(dialog, { clientX: 80, clientY: 200 });
            expect(onOpenChange).toHaveBeenCalledWith(false);
        } finally {
            vi.useRealTimers();
        }
    });

    it('renders Alert ambient halo behind an isolated opaque .vibe-alert card with red confirm tone', async () => {
        function AlertConfirmHarness() {
            const { confirm } = useVibeAlert();
            return (
                <button
                    type="button"
                    onClick={() =>
                        void confirm({
                            title: 'Delete User?',
                            message: 'Permanent deletion cannot be undone.',
                            destructive: true,
                        })
                    }
                >
                    Open Delete Confirm
                </button>
            );
        }

        render(
            <AlertProvider>
                <AlertConfirmHarness />
            </AlertProvider>,
        );

        fireEvent.click(screen.getByRole('button', { name: 'Open Delete Confirm' }));

        await waitFor(() => expect(screen.getByText('Delete User?')).toBeInTheDocument());

        const dialog = document.querySelector('dialog[open]') as HTMLElement;
        expect(dialog).not.toHaveClass('vibe-alert');
        expect(dialog.className).toContain('bg-transparent');
        expect(dialog.className).toContain('backdrop:backdrop-blur-sm');

        const card = dialog.querySelector('.vibe-alert') as HTMLElement;
        const halo = dialog.querySelector('.vibe-alert-ambient-halo') as HTMLElement;
        expect(card).toHaveClass('bg-card', 'overflow-hidden', 'vibe-alert-error', 'vibe-alert-ambient');
        expect(card.contains(halo)).toBe(false);
        expect(halo).toHaveClass('vibe-alert-error');

        const confirmBtn = dialog.querySelector('.vibe-alert-confirm') as HTMLElement;
        expect(confirmBtn.className).toContain('bg-destructive');
    });

    it('preloads and plays configured audio assets on AlertProvider and ToastProvider notifications', async () => {
        const playedUrls: string[] = [];
        const constructedUrls: string[] = [];
        vi.stubGlobal(
            'Audio',
            class MockAudio {
                preload = '';
                paused = true;
                ended = false;
                currentTime = 0;
                constructor(src = '') {
                    constructedUrls.push(src);
                    this.src = src;
                }
                src = '';
                load = vi.fn();
                play = vi.fn(() => {
                    playedUrls.push(this.src);
                    return Promise.resolve();
                });
            },
        );

        let alertCtrl!: ReturnType<typeof useVibeAlert>;
        let toastCtrl!: ReturnType<typeof useVibeToast>;

        function AudioHarness() {
            alertCtrl = useVibeAlert();
            toastCtrl = useVibeToast();
            return null;
        }

        try {
            render(
                <ToastProvider sound={{ success: '/vibe/sounds/alert-toast-success.mp3' }}>
                    <AlertProvider
                        sound={{
                            confirm: '/vibe/sounds/alert-confirm.mp3',
                            success: '/vibe/sounds/alert-toast-success.mp3',
                        }}
                    >
                        <AudioHarness />
                    </AlertProvider>
                </ToastProvider>,
            );

            expect(constructedUrls).toContain('/vibe/sounds/alert-confirm.mp3');
            expect(constructedUrls).toContain('/vibe/sounds/alert-toast-success.mp3');

            act(() => {
                void alertCtrl.confirm({ title: 'Delete?', message: 'Proceed?' });
            });
            await waitFor(() => expect(playedUrls).toContain('/vibe/sounds/alert-confirm.mp3'));

            // Default loading toast stays silent, completion plays success audio
            const playCountBeforeLoading = playedUrls.length;
            let loadingId = '';
            act(() => {
                loadingId = toastCtrl.loading('Syncing...');
            });
            expect(playedUrls).toHaveLength(playCountBeforeLoading);

            act(() => {
                toastCtrl.update(loadingId, { type: 'success', message: 'Synced!' });
            });
            expect(playedUrls[playedUrls.length - 1]).toBe('/vibe/sounds/alert-toast-success.mp3');

            // Muting via sound: false skips playback completely
            const playCountBeforeMuted = playedUrls.length;
            act(() => {
                toastCtrl.toast({ type: 'success', message: 'Silent', sound: false });
            });
            expect(playedUrls).toHaveLength(playCountBeforeMuted);
        } finally {
            vi.unstubAllGlobals();
        }
    });

    it('preserves alert tone, icon, and title during close exit transition without flashing info, plays built-in default sounds, and supports non-blocking corner alerts', async () => {
        const playedDefaultUrls: string[] = [];
        vi.stubGlobal(
            'Audio',
            class MockDefaultAudio {
                preload = '';
                paused = true;
                ended = false;
                currentTime = 0;
                constructor(public src = '') {}
                load = vi.fn();
                addEventListener = vi.fn();
                play = vi.fn(() => {
                    playedDefaultUrls.push(this.src);
                    return Promise.resolve();
                });
            },
        );

        let ctrl!: ReturnType<typeof useVibeAlert>;
        function AlertParityHarness() {
            ctrl = useVibeAlert();
            return (
                <button type="button" onClick={() => void ctrl.success('Saved!', 'Deploy Done')}>
                    Background Action
                </button>
            );
        }

        try {
            render(
                <AlertProvider>
                    <AlertParityHarness />
                </AlertProvider>,
            );

            act(() => {
                void ctrl.success('Release synced cleanly.', 'Deploy Done');
            });

            await waitFor(() => expect(screen.getByText('Deploy Done')).toBeInTheDocument());
            await waitFor(() => expect(playedDefaultUrls).toContain('/vibe/sounds/alert-toast-success.mp3'));

            const dialog = document.querySelector('dialog[open]') as HTMLElement;
            const confirmBtn = dialog.querySelector('.vibe-alert-confirm') as HTMLElement;

            // Clicking OK settles the queue immediately, yet the closing snapshot keeps
            // vibe-alert-success & 'Deploy Done' visible instead of flashing 'info' / 'Notice'.
            fireEvent.click(confirmBtn);
            const cardDuringExit = dialog.querySelector('.vibe-alert') as HTMLElement | null;
            expect(cardDuringExit).not.toBeNull();
            expect(cardDuringExit).toHaveClass('vibe-alert-success');
            expect(cardDuringExit).not.toHaveClass('vibe-alert-info');
            expect(cardDuringExit!.textContent).toContain('Deploy Done');
            expect(cardDuringExit!.textContent).not.toContain('Notice');

            fireEvent.transitionEnd(dialog);

            // Non-blocking corner notice (blur: false) must render aria-modal="false" outside showModal()
            // and use fade-up entrance rather than pop bounce
            act(() => {
                void ctrl.alert({
                    type: 'warning',
                    position: 'top-right',
                    blur: false,
                    animation: 'auto',
                    title: 'Corner Sync',
                    message: 'Background stays interactive.',
                });
            });

            await waitFor(() => expect(screen.getByText('Corner Sync')).toBeInTheDocument());
            const cornerDialog = document.querySelector('[role="alertdialog"][aria-modal="false"]') as HTMLElement | null;
            expect(cornerDialog).not.toBeNull();
            expect(cornerDialog!.firstElementChild?.className).toContain('animate-vibe-fade-up');
            expect(cornerDialog!.firstElementChild?.className).not.toContain('animate-vibe-pop');
            expect(document.querySelector('dialog[open]')).toBeNull();

            // Persist & reset clear localStorage cleanly
            act(() => {
                ctrl.closeAll();
            });
            ctrl.reset();
        } finally {
            vi.unstubAllGlobals();
        }
    });

    it('chains Confirm -> Toast and Cancel -> secondary Confirm cleanly in StrictMode without double callbacks', async () => {
        let cancelCallbacksCalled = 0;

        function ChainedHarness() {
            const { confirm } = useVibeAlert();
            const toast = useVibeToast();

            return (
                <div>
                    <button
                        type="button"
                        onClick={() =>
                            void confirm({
                                title: 'Publish Release?',
                                message: 'Publish now or cancel to confirm discarding.',
                                confirmButton: {
                                    text: 'Publish Now',
                                    action: () => toast.success('Release published!'),
                                },
                                closeButton: {
                                    text: 'Cancel Draft',
                                    action: () => {
                                        cancelCallbacksCalled += 1;
                                        void confirm({
                                            title: 'Discard Draft?',
                                            message: 'Really discard?',
                                            confirmText: 'Yes, Discard',
                                            cancelText: 'Keep Draft',
                                            destructive: true,
                                        }).then((ok) => {
                                            if (ok) toast.warning('Draft discarded.');
                                        });
                                    },
                                },
                            })
                        }
                    >
                        Trigger Cancel Chain
                    </button>
                    <button
                        type="button"
                        onClick={() =>
                            void confirm({
                                title: 'Step 1 Verify',
                                message: 'Proceed or cancel?',
                                primaryAction: 'Next Step',
                                primaryCallback: () =>
                                    void confirm({
                                        title: 'Step 2 Final',
                                        message: 'Final step check',
                                        confirmText: 'Finish',
                                    }),
                                secondaryAction: 'Abort',
                                secondaryCallback: () => toast.info('Step 1 cancelled quietly.'),
                            })
                        }
                    >
                        Trigger Confirm Chain
                    </button>
                </div>
            );
        }

        render(
            <StrictMode>
                <ToastProvider>
                    <AlertProvider sound={false}>
                        <ChainedHarness />
                    </AlertProvider>
                </ToastProvider>
            </StrictMode>,
        );

        // 1. Click Cancel -> should fire callback once and open secondary Confirm Alert
        fireEvent.click(screen.getByRole('button', { name: 'Trigger Cancel Chain' }));
        await waitFor(() => expect(screen.getByText('Publish Release?')).toBeInTheDocument());

        fireEvent.click(screen.getByRole('button', { name: 'Cancel Draft' }));
        await waitFor(() => expect(screen.getByText('Discard Draft?')).toBeInTheDocument());
        expect(cancelCallbacksCalled).toBe(1);

        fireEvent.click(screen.getByRole('button', { name: 'Yes, Discard' }));
        await waitFor(() => expect(screen.getByText('Draft discarded.')).toBeInTheDocument());

        // 2. Reversed: Confirm opens Step 2 alert, Cancel triggers Info Toast
        fireEvent.click(screen.getByRole('button', { name: 'Trigger Confirm Chain' }));
        await waitFor(() => expect(screen.getByText('Step 1 Verify')).toBeInTheDocument());
        fireEvent.click(screen.getByRole('button', { name: 'Abort' }));
        await waitFor(() => expect(screen.getByText('Step 1 cancelled quietly.')).toBeInTheDocument());
    });

    it('keeps a sequential await confirm() dialog open when native HTMLDialogElement.close dispatches close asynchronously', async () => {
        const origClose = HTMLDialogElement.prototype.close;
        HTMLDialogElement.prototype.close = function asyncClose(returnValue?: string) {
            this.removeAttribute('open');
            if (returnValue !== undefined) {
                this.returnValue = returnValue;
            }
            window.setTimeout(() => {
                this.dispatchEvent(new Event('close'));
            }, 0);
        };

        try {
            function AsyncSequentialConfirmHarness() {
                const { confirm } = useVibeAlert();
                return (
                    <button
                        type="button"
                        onClick={async () => {
                            const ok = await confirm({
                                title: 'First Async Confirm',
                                message: 'Press Cancel to open second confirm.',
                                confirmText: 'Proceed',
                                cancelText: 'Cancel',
                            });
                            if (!ok) {
                                await confirm({
                                    title: 'Second Async Confirm',
                                    message: 'Must stay open after async close task!',
                                    confirmText: 'Keep',
                                    cancelText: 'Abort',
                                });
                            }
                        }}
                    >
                        Start Async Sequence
                    </button>
                );
            }

            render(
                <AlertProvider sound={false}>
                    <AsyncSequentialConfirmHarness />
                </AlertProvider>,
            );

            fireEvent.click(screen.getByRole('button', { name: 'Start Async Sequence' }));
            await waitFor(() => expect(screen.getByText('First Async Confirm')).toBeInTheDocument());

            fireEvent.click(screen.getByRole('button', { name: 'Cancel' }));
            await waitFor(() => expect(screen.getByText('Second Async Confirm')).toBeInTheDocument());

            // Wait past the queued setTimeout(..., 0) native 'close' task from the first dialog
            await new Promise((r) => window.setTimeout(r, 25));

            expect(screen.getByText('Second Async Confirm')).toBeInTheDocument();
            expect(document.querySelector('dialog[open]')).not.toBeNull();
        } finally {
            HTMLDialogElement.prototype.close = origClose;
        }
    });

    it('synthesizes warm lowpass-filtered multi-harmonic presets and waits for suspended AudioContext resume before scheduling', async () => {
        const filters: Array<{ type: string; freq: number; disconnected: boolean }> = [];
        const oscillators: Array<{ type: string; freqs: number[]; ramps: number[]; onended: (() => void) | null }> = [];
        const gains: Array<{ peaks: number[] }> = [];

        class MockAudioContext {
            state = 'running';
            currentTime = 1.0;
            destination = {};
            resume = vi.fn(async () => {
                this.state = 'running';
            });
            createBiquadFilter = vi.fn(() => {
                const entry = { type: 'lowpass', freq: 0, disconnected: false };
                filters.push(entry);
                return {
                    type: 'lowpass',
                    frequency: {
                        setValueAtTime: vi.fn((val: number) => {
                            entry.freq = val;
                        }),
                    },
                    Q: { setValueAtTime: vi.fn() },
                    connect: vi.fn(),
                    disconnect: vi.fn(() => {
                        entry.disconnected = true;
                    }),
                };
            });
            createOscillator = vi.fn(() => {
                const entry = { type: 'sine', freqs: [] as number[], ramps: [] as number[], onended: null as (() => void) | null };
                oscillators.push(entry);
                return {
                    set type(v: string) {
                        entry.type = v;
                    },
                    get type() {
                        return entry.type;
                    },
                    frequency: {
                        setValueAtTime: vi.fn((val: number) => {
                            entry.freqs.push(val);
                        }),
                        exponentialRampToValueAtTime: vi.fn((val: number) => {
                            entry.ramps.push(val);
                        }),
                    },
                    connect: vi.fn(),
                    start: vi.fn(),
                    stop: vi.fn(),
                    set onended(fn: (() => void) | null) {
                        entry.onended = fn;
                    },
                    get onended() {
                        return entry.onended;
                    },
                };
            });
            createGain = vi.fn(() => {
                const entry = { peaks: [] as number[] };
                gains.push(entry);
                return {
                    gain: {
                        setValueAtTime: vi.fn(),
                        linearRampToValueAtTime: vi.fn((val: number) => {
                            entry.peaks.push(val);
                        }),
                        exponentialRampToValueAtTime: vi.fn(),
                    },
                    connect: vi.fn(),
                };
            });
        }

        const ctxRef: { current: MockAudioContext | null } = { current: null };
        vi.stubGlobal(
            'AudioContext',
            class TrackedMockAudioContext extends MockAudioContext {
                constructor() {
                    super();
                    ctxRef.current = this;
                }
            },
        );

        try {
            // Chime uses 3 notes * (fundamental + harmonic) = 6 warm filtered oscillators & 3200Hz lowpass
            playAudioFeedback('chime', { type: 'info', channel: 'toast' });
            expect(filters).toHaveLength(1);
            expect(filters[0].freq).toBe(3200);
            expect(oscillators).toHaveLength(6);
            expect(oscillators[0].freqs[0]).toBeCloseTo(698.46, 1);
            expect(oscillators[1].freqs[0]).toBeCloseTo(698.46 * 2, 1);

            // Last scheduled voice cleans up the shared BiquadFilter on ended
            oscillators[4].onended?.();
            expect(filters[0].disconnected).toBe(true);

            // Pop applies upward droplet lift + sub thump with lowpass warmth
            oscillators.length = 0;
            filters.length = 0;
            playAudioFeedback('pop', { type: 'info', channel: 'alert' });
            expect(filters[0].freq).toBe(2600);
            expect(oscillators.some((o) => o.freqs[0] === 340 && o.ramps[0] === 540)).toBe(true);

            // Beep & Auto Error mute harsh high frequencies (1650Hz cutoff for error)
            oscillators.length = 0;
            filters.length = 0;
            playAudioFeedback('auto', { type: 'error', channel: 'toast' });
            expect(filters[0].freq).toBe(1650);

            // Suspended AudioContext defers note scheduling until resume() resolves
            oscillators.length = 0;
            ctxRef.current!.state = 'suspended';
            playAudioFeedback('beep', { type: 'info', channel: 'toast' });
            expect(ctxRef.current!.resume).toHaveBeenCalled();
            expect(oscillators).toHaveLength(0);
            await waitFor(() => expect(oscillators).toHaveLength(2));

            // Custom sound registration via patch definition and custom AudioContext callback
            oscillators.length = 0;
            registerSound('coin', {
                cutoff: 3600,
                notes: [
                    { delay: 0, freq: 987.77, duration: 0.12, gain: 0.8 },
                    { delay: 0.08, freq: 1318.51, duration: 0.25, gain: 0.85 },
                ],
            });
            playAudioFeedback('coin', { channel: 'toast' });
            expect(oscillators.some((o) => o.freqs[0] === 987.77)).toBe(true);
            expect(oscillators.some((o) => o.freqs[0] === 1318.51)).toBe(true);

            let customCbCalled = false;
            registerSound('custom-synth', (_ctx, { scheduleTone, volume }) => {
                customCbCalled = true;
                scheduleTone(0, 520, 780, 0.12, volume);
            });
            playAudioFeedback('custom-synth', { channel: 'alert' });
            expect(customCbCalled).toBe(true);
            expect(unregisterSound('coin')).toBe(true);
            expect(unregisterSound('custom-synth')).toBe(true);
        } finally {
            if (ctxRef.current) {
                ctxRef.current.state = 'closed';
            }
            vi.unstubAllGlobals();
        }
    });

    it('applies configureVibe global defaults to ToastProvider and AlertProvider without explicit props', async () => {
        const scheduledFreqs: number[] = [];

        class MockAudioContext {
            state: AudioContextState = 'running';
            currentTime = 0;
            destination = {};
            resume = vi.fn().mockResolvedValue(undefined);
            createDynamicsCompressor() {
                return {
                    threshold: { setValueAtTime: vi.fn() },
                    knee: { setValueAtTime: vi.fn() },
                    ratio: { setValueAtTime: vi.fn() },
                    attack: { setValueAtTime: vi.fn() },
                    release: { setValueAtTime: vi.fn() },
                    connect: vi.fn(),
                };
            }
            createBiquadFilter() {
                return {
                    type: 'lowpass',
                    frequency: { setValueAtTime: vi.fn() },
                    Q: { setValueAtTime: vi.fn() },
                    connect: vi.fn(),
                };
            }
            createGain() {
                return {
                    gain: {
                        setValueAtTime: vi.fn(),
                        linearRampToValueAtTime: vi.fn(),
                        exponentialRampToValueAtTime: vi.fn(),
                    },
                    connect: vi.fn(),
                };
            }
            createOscillator() {
                return {
                    type: 'sine' as OscillatorType,
                    frequency: {
                        setValueAtTime: (freq: number) => scheduledFreqs.push(freq),
                        exponentialRampToValueAtTime: vi.fn(),
                    },
                    connect: vi.fn(),
                    start: vi.fn(),
                    stop: vi.fn(),
                };
            }
        }

        vi.stubGlobal('AudioContext', MockAudioContext);

        configureVibe({
            toast: { position: 'bottom-left', timeout: 3000 },
            alert: { position: 'top-left', blur: false },
            sounds: {
                toast: 'coin-config',
                alert: 'pop',
            },
            customSounds: {
                'coin-config': {
                    notes: [{ delay: 0, freq: 1174.66, duration: 0.14, gain: 0.85 }],
                },
            },
        });

        expect(getVibeConfig().toast.position).toBe('bottom-left');
        expect(getVibeConfig().sounds.toast).toBe('coin-config');
        expect(getVibeConfig().alert.blur).toBe(false);

        function DemoTrigger() {
            const toast = useVibeToast();
            const alert = useVibeAlert();
            return (
                <>
                    <button type="button" onClick={() => toast.success('Saved')}>
                        Trigger Toast
                    </button>
                    <button type="button" onClick={() => alert.info('Heads up')}>
                        Trigger Alert
                    </button>
                </>
            );
        }

        try {
            render(
                <ToastProvider>
                    <AlertProvider>
                        <DemoTrigger />
                    </AlertProvider>
                </ToastProvider>,
            );

            fireEvent.click(screen.getByText('Trigger Toast'));
            expect(scheduledFreqs).toContain(1174.66);

            scheduledFreqs.length = 0;
            fireEvent.click(screen.getByText('Trigger Alert'));
            expect(scheduledFreqs.length).toBeGreaterThan(0);
        } finally {
            unregisterSound('coin-config');
            resetVibeConfig();
            vi.unstubAllGlobals();
        }
    });

    it('uses single-source WAAPI managed motion on AlertProvider blocking dialog without CSS keyframe flicker', async () => {
        const origAnimate = Element.prototype.animate;
        const origAnimation = (globalThis as Record<string, unknown>).Animation;
        const origKeyframeEffect = (globalThis as Record<string, unknown>).KeyframeEffect;
        const origShowModal = HTMLDialogElement.prototype.showModal;
        let managedAtShowModal = false;

        (globalThis as Record<string, unknown>).KeyframeEffect = function FakeKeyframeEffect() {};
        (globalThis as Record<string, unknown>).Animation = function FakeAnimation() {
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
            };
        };
        Element.prototype.animate = vi.fn(() => {
            return {
                finished: Promise.resolve(),
                cancel: vi.fn(),
                pause: vi.fn(),
                play: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
            } as unknown as Animation;
        });

        HTMLDialogElement.prototype.showModal = function showModalAlertSpy(this: HTMLDialogElement) {
            managedAtShowModal = this.classList.contains('vibe-motion-managed');
            this.setAttribute('open', '');
        };

        try {
            let alertCtrl!: ReturnType<typeof useVibeAlert>;
            function AlertSpyHarness() {
                alertCtrl = useVibeAlert();
                return null;
            }

            const { unmount } = render(
                <AlertProvider>
                    <AlertSpyHarness />
                </AlertProvider>,
            );

            act(() => {
                void alertCtrl.alert({ type: 'success', title: 'Single Motion', message: 'No flicker' });
            });

            await waitFor(() => expect(screen.getByText('Single Motion')).toBeInTheDocument());
            const dialog = document.querySelector('dialog[open]') as HTMLDialogElement;
            const alertCardWrapper = dialog.firstElementChild as HTMLElement;
            expect(managedAtShowModal).toBe(true);
            expect(dialog.classList.contains('vibe-motion-managed')).toBe(true);
            expect(alertCardWrapper.className).not.toContain('animate-vibe-fade-up');
            await new Promise((resolve) => setTimeout(resolve, 30));
            unmount();
        } finally {
            Element.prototype.animate = origAnimate;
            if (origAnimation === undefined) {
                delete (globalThis as Record<string, unknown>).Animation;
            } else {
                (globalThis as Record<string, unknown>).Animation = origAnimation;
            }
            if (origKeyframeEffect === undefined) {
                delete (globalThis as Record<string, unknown>).KeyframeEffect;
            } else {
                (globalThis as Record<string, unknown>).KeyframeEffect = origKeyframeEffect;
            }
            HTMLDialogElement.prototype.showModal = origShowModal;
        }
    });
});
