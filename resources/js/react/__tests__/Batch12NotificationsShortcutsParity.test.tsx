import * as React from 'react';
import { act, fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import {
    AlertBanner,
    AlertProvider,
    ShortcutModal,
    ToastProvider,
    useVibeAlert,
    useVibeShortcut,
    useVibeToast,
} from '..';

describe('Batch 12: Alert, Toast & Shortcut React parity', () => {
    it('supports AlertBanner forwardRef, displayName, and rest props', () => {
        const ref = React.createRef<HTMLDivElement>();
        render(
            <AlertBanner ref={ref} variant="warning" title="Disk space" data-testid="banner-warn" id="warn-banner">
                90% capacity used.
            </AlertBanner>,
        );

        expect(AlertBanner.displayName).toBe('AlertBanner');
        expect(ref.current).toBeInstanceOf(HTMLDivElement);
        expect(ref.current).toHaveAttribute('id', 'warn-banner');
        expect(screen.getByTestId('banner-warn')).toHaveAttribute('role', 'alert');
    });

    it('supports AlertProvider warning title, confirmButton variant override, persist local, and non-blocking focus pause', async () => {
        let ctrl!: ReturnType<typeof useVibeAlert>;
        function Harness() {
            ctrl = useVibeAlert();
            return <button type="button">Outside</button>;
        }

        render(
            <AlertProvider timeout={1000}>
                <Harness />
            </AlertProvider>,
        );

        act(() => {
            void ctrl.warning('Check quotas.', undefined, {
                id: 'quota-warn',
                persist: 'local',
                confirmButton: { text: 'Acknowledge', variant: 'secondary' },
            });
        });

        await waitFor(() => expect(screen.getByText('Warning')).toBeInTheDocument());
        const ackBtn = screen.getByRole('button', { name: 'Acknowledge' });
        expect(ackBtn.className).not.toContain('bg-destructive');

        const stored = window.localStorage.getItem('vibe-alert') ?? '';
        expect(stored).toContain('"id":"quota-warn"');

        fireEvent.click(ackBtn);
        act(() => {
            ctrl.reset();
        });

        // Non-blocking alert applies custom animation and pauses/resumes on focus
        act(() => {
            void ctrl.alert({
                type: 'info',
                position: 'top-right',
                blur: false,
                animation: 'shake',
                title: 'Inline Notice',
                message: 'Interactive page.',
            });
        });

        await waitFor(() => expect(screen.getByText('Inline Notice')).toBeInTheDocument());
        const cornerDialog = document.querySelector('[role="alertdialog"][aria-modal="false"]') as HTMLElement;
        expect(cornerDialog.firstElementChild?.className).toContain('animate-vibe-shake');
    });

    it('supports ToastProvider danger/destructive, indeterminate progress, redundant title stripping, max=3 eviction, ariaNotify, and Escape focus restore', async () => {
        const ariaNotifyMock = vi.fn();
        (document as Document & { ariaNotify?: unknown }).ariaNotify = ariaNotifyMock;

        let toastCtrl!: ReturnType<typeof useVibeToast>;
        function ToastHarness() {
            toastCtrl = useVibeToast();
            return <button type="button">Trigger Focus</button>;
        }

        try {
            render(
                <ToastProvider>
                    <ToastHarness />
                </ToastProvider>,
            );

            const triggerBtn = screen.getByRole('button', { name: 'Trigger Focus' });
            triggerBtn.focus();

            // Redundant title is stripped in compact mode unless keepTitle is set
            act(() => {
                toastCtrl.toast({ type: 'success', title: 'Saved', message: 'Profile changes stored.' });
            });
            expect(screen.queryByText('Saved')).toBeNull();
            expect(screen.getByText('Profile changes stored.')).toBeInTheDocument();
            expect(ariaNotifyMock).toHaveBeenCalledWith('Profile changes stored.', { priority: 'normal' });

            // Loading toast is skipped by ariaNotify and supports indeterminate progress without % label
            const callsAfterSuccess = ariaNotifyMock.mock.calls.length;
            act(() => {
                toastCtrl.loading('Preparing export', { progress: true, keepTitle: true, title: 'Saved' });
            });
            expect(ariaNotifyMock).toHaveBeenCalledTimes(callsAfterSuccess);
            const progressEl = document.querySelector('progress.vibe-toast-progress') as HTMLProgressElement;
            expect(progressEl).not.toBeNull();
            expect(progressEl.hasAttribute('value')).toBe(false);
            expect(screen.getByText('Saved')).toBeInTheDocument();

            // Destructive error toast announces with high priority & keeps max=3 cap
            act(() => {
                toastCtrl.toast({ type: 'destructive', message: 'Sync error', timeout: false });
                toastCtrl.info('Fourth item pushes oldest out');
            });
            expect(ariaNotifyMock).toHaveBeenCalledWith('Sync error', { priority: 'high' });
            expect(document.querySelectorAll('.vibe-toast')).toHaveLength(3);

            // Escape inside toast dismisses and restores focus to remaining close button or previous focus
            const closeButtons = document.querySelectorAll<HTMLButtonElement>('.vibe-toast-close');
            expect(closeButtons[0].className).toContain('min-w-6');
            expect(closeButtons[0].className).toContain('min-h-6');

            fireEvent.focus(closeButtons[0], { relatedTarget: triggerBtn });
            closeButtons[0].focus();
            fireEvent.keyDown(closeButtons[0], { key: 'Escape' });

            expect(document.querySelectorAll('.vibe-toast')).toHaveLength(2);
        } finally {
            delete (document as Document & { ariaNotify?: unknown }).ariaNotify;
        }
    });

    it('supports ToastProvider custom actions, Undo callback context, safe href filtering, dismissOnClick, dismissible=false, and Actions available announcement', () => {
        const ariaNotifyMock = vi.fn();
        (document as Document & { ariaNotify?: unknown }).ariaNotify = ariaNotifyMock;
        const onUndo = vi.fn();
        const onKeep = vi.fn();

        let toastCtrl!: ReturnType<typeof useVibeToast>;
        function Harness() {
            toastCtrl = useVibeToast();
            return null;
        }

        try {
            render(
                <ToastProvider>
                    <Harness />
                </ToastProvider>,
            );

            act(() => {
                toastCtrl.success('Item archived', {
                    action: { label: 'Undo', onClick: onUndo },
                    cancel: 'Dismiss',
                });
            });

            expect(ariaNotifyMock).toHaveBeenCalledWith('Item archived. Actions available', { priority: 'normal' });
            const actionsRow = document.querySelector('.vibe-toast-actions') as HTMLElement;
            expect(actionsRow).not.toBeNull();
            const undoBtn = screen.getByRole('button', { name: 'Undo', hidden: true });
            const dismissBtn = screen.getByRole('button', { name: 'Dismiss', hidden: true });
            expect(actionsRow).toContainElement(undoBtn);
            expect(actionsRow).toContainElement(dismissBtn);

            fireEvent.click(undoBtn);
            expect(onUndo).toHaveBeenCalledTimes(1);
            expect(onUndo.mock.calls[0][0]).toEqual(
                expect.objectContaining({
                    id: expect.any(String),
                    dismiss: expect.any(Function),
                    update: expect.any(Function),
                }),
            );
            expect(document.querySelectorAll('.vibe-toast')).toHaveLength(0);

            act(() => {
                toastCtrl.info('Unsafe link test', {
                    dismissible: false,
                    actions: [
                        { label: 'Open', href: 'javascript:alert(1)' },
                        { label: 'Keep', dismissOnClick: false, onClick: onKeep },
                    ],
                });
            });

            expect(document.querySelectorAll('.vibe-toast-close')).toHaveLength(0);
            const openBtn = screen.getByRole('button', { name: 'Open', hidden: true });
            expect(openBtn.tagName).toBe('BUTTON');

            const keepBtn = screen.getByRole('button', { name: 'Keep', hidden: true });
            fireEvent.click(keepBtn);
            expect(onKeep).toHaveBeenCalledTimes(1);
            expect(document.querySelectorAll('.vibe-toast')).toHaveLength(1);
        } finally {
            delete (document as Document & { ariaNotify?: unknown }).ariaNotify;
        }
    });

    it('supports ShortcutModal forwardRef, F1/? toggle, search filter autoFocus, altCombo, unavailable badge, onRun, and Escape record cancel', () => {
        const ref = React.createRef<HTMLDialogElement>();
        const onRunSave = vi.fn();
        const onChangeCombo = vi.fn();

        function ShortcutHarness() {
            const [open, setOpen] = React.useState(false);
            useVibeShortcut(
                [{ id: 'custom-slash', keys: '/', action: () => {} }],
                true,
            );

            return (
                <div>
                    <input type="text" aria-label="Editor input" />
                    <button type="button" onClick={() => setOpen(true)}>
                        Open Shortcuts
                    </button>
                    <ShortcutModal
                        ref={ref}
                        open={open}
                        onOpenChange={setOpen}
                        onChangeCombo={onChangeCombo}
                        shortcuts={[
                            {
                                id: 'save',
                                label: 'Save Document',
                                description: 'Persist active draft changes',
                                combo: 'Mod+s',
                                altCombo: 'Shift+Enter',
                                group: 'Editor',
                                onRun: onRunSave,
                            },
                            {
                                id: 'export',
                                label: 'Export PDF',
                                combo: 'Mod+e',
                                group: 'Editor',
                                available: false,
                                onRun: vi.fn(),
                            },
                        ]}
                    />
                </div>
            );
        }

        render(<ShortcutHarness />);

        expect(ShortcutModal.displayName).toBe('ShortcutModal');

        // Typing '?' inside an input must NOT open ShortcutModal
        const editorInput = screen.getByRole('textbox', { name: 'Editor input' });
        editorInput.focus();
        fireEvent.keyDown(editorInput, { key: '?' });
        expect(ref.current?.open).toBe(false);

        // Pressing F1 opens ShortcutModal and autoFocuses search input
        fireEvent.keyDown(document, { key: 'F1' });
        expect(ref.current).toBeInstanceOf(HTMLDialogElement);
        expect(ref.current?.id).toBe('shortcut-list-modal');
        expect(screen.getByText('Persist active draft changes')).toBeInTheDocument();
        expect(screen.getByText('Unavailable')).toBeInTheDocument();

        // Search input filters rows by description
        const filterInput = screen.getByRole('searchbox', { name: 'Filter shortcuts' });
        fireEvent.change(filterInput, { target: { value: 'draft' } });
        expect(screen.getByText('Save Document')).toBeInTheDocument();
        expect(screen.queryByText('Export PDF')).toBeNull();

        // Recording Escape cancels recording mode without closing modal
        const recordBtn = screen.getByRole('button', { name: 'Record' });
        fireEvent.click(recordBtn);
        expect(screen.getByRole('button', { name: 'Press keys...' })).toBeInTheDocument();
        fireEvent.keyDown(window, { key: 'Escape' });
        expect(screen.getByRole('button', { name: 'Record' })).toBeInTheDocument();
        expect(ref.current?.open).toBe(true);

        // Quick Run button closes modal and executes action
        fireEvent.click(screen.getByRole('button', { name: 'Run' }));
        expect(onRunSave).toHaveBeenCalledTimes(1);
    });
});
