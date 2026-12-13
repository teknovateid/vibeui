import * as React from 'react';

let cachedSupportsTopLayerExit: boolean | undefined;

export function supportsTopLayerExit(): boolean {
    if (cachedSupportsTopLayerExit !== undefined) return cachedSupportsTopLayerExit;
    if (typeof window === 'undefined' || !window.CSS?.supports?.('overlay', 'auto')) {
        return false;
    }
    if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
        return false;
    }
    try {
        const probe = document.createElement('div');
        probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
        document.body.appendChild(probe);
        window.getComputedStyle(probe).display;
        probe.style.display = 'none';
        cachedSupportsTopLayerExit = window.getComputedStyle(probe).display === 'block';
        probe.remove();
        return cachedSupportsTopLayerExit;
    } catch {
        return false;
    }
}

function isPointerOutsideDialog(event: React.PointerEvent<HTMLDialogElement>, dialog: HTMLDialogElement): boolean {
    if (event.target !== dialog) return false;
    const rect = dialog.getBoundingClientRect();
    if (rect.width === 0 && rect.height === 0) {
        return true; // Fallback in jsdom/unlaid-out tests where target === dialog is reliable
    }
    return event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom;
}

function hasOpenAutoPopover(dialog: HTMLDialogElement | null): boolean {
    if (!dialog) return false;
    try {
        return Boolean(dialog.querySelector('[popover]:not([popover="manual"]):popover-open'));
    } catch {
        return false;
    }
}

export interface UseDialogControllerOptions {
    open: boolean;
    onOpenChange?: (open: boolean) => void;
    dismissible?: boolean;
    escapeDismissible?: boolean;
}

/**
 * Shared controller for native <dialog> Top Layer overlays (Modal & Sheet).
 * Uses closedby="any"|"closerequest"|"none" where supported, bounding-rect light-dismiss guard,
 * returnValue reset before showModal(), autofocus recovery, and transition exit fallback.
 */
export function useDialogController({
    open,
    onOpenChange,
    dismissible = true,
    escapeDismissible,
}: UseDialogControllerOptions) {
    const canEscapeDismiss = escapeDismissible ?? dismissible;
    const dialogRef = React.useRef<HTMLDialogElement | null>(null);
    const pointerDownOnBackdrop = React.useRef(false);
    const closeTimerRef = React.useRef<number | null>(null);
    const pendingProgrammaticClosesRef = React.useRef(0);
    const [shaking, setShaking] = React.useState(false);

    const requestClose = React.useCallback(() => {
        onOpenChange?.(false);
    }, [onOpenChange]);

    const triggerShake = React.useCallback(() => {
        setShaking(false);
        requestAnimationFrame(() => {
            setShaking(true);
            window.setTimeout(() => setShaking(false), 500);
        });
    }, []);

    React.useEffect(() => {
        const dialog = dialogRef.current;
        if (!dialog) return;

        if (closeTimerRef.current !== null) {
            window.clearTimeout(closeTimerRef.current);
            closeTimerRef.current = null;
        }

        if (open) {
            dialog.classList.remove('is-closing');
            if (!dialog.open) {
                dialog.returnValue = '';
                dialog.showModal();
                const autoTarget = dialog.querySelector<HTMLElement>('[autofocus], .vibe-alert[tabindex="-1"]');
                if (autoTarget) {
                    autoTarget.focus({ preventScroll: true });
                }
            }
        } else if (dialog.open) {
            const rect = dialog.getBoundingClientRect();
            const cs = typeof window !== 'undefined' ? window.getComputedStyle(dialog) : null;
            const hasActiveTransition =
                rect.width > 0 &&
                Boolean(cs?.transitionDuration && cs.transitionDuration !== '0s');

            if (!supportsTopLayerExit() && hasActiveTransition) {
                dialog.classList.add('is-closing');
                closeTimerRef.current = window.setTimeout(() => {
                    closeTimerRef.current = null;
                    dialog.classList.remove('is-closing');
                    if (dialog.open) {
                        pendingProgrammaticClosesRef.current += 1;
                        dialog.close();
                    }
                }, 380);
            } else {
                dialog.classList.remove('is-closing');
                if (dialog.open) {
                    pendingProgrammaticClosesRef.current += 1;
                    dialog.close();
                }
            }
        }
    }, [open]);

    React.useEffect(() => {
        const dialog = dialogRef.current;
        if (!dialog || !open) return;
        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape' && dialog.open) {
                if (hasOpenAutoPopover(dialog)) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();
                if (canEscapeDismiss) {
                    requestClose();
                } else {
                    triggerShake();
                }
            }
        };
        dialog.addEventListener('keydown', onKeyDown);
        return () => dialog.removeEventListener('keydown', onKeyDown);
    }, [canEscapeDismiss, open, requestClose, triggerShake]);

    React.useEffect(() => {
        return () => {
            if (closeTimerRef.current !== null) {
                window.clearTimeout(closeTimerRef.current);
            }
        };
    }, []);

    const handleCancel = React.useCallback(
        (event: React.SyntheticEvent<HTMLDialogElement>) => {
            const dialog = dialogRef.current;
            if (hasOpenAutoPopover(dialog)) {
                event.preventDefault();
                return;
            }
            event.preventDefault();
            event.stopPropagation();
            if (canEscapeDismiss) {
                requestClose();
            } else {
                triggerShake();
            }
        },
        [canEscapeDismiss, requestClose, triggerShake],
    );

    const handleClose = React.useCallback(() => {
        const dialog = dialogRef.current;
        if (dialog && 'returnValue' in dialog) {
            dialog.returnValue = '';
        }
        if (pendingProgrammaticClosesRef.current > 0) {
            pendingProgrammaticClosesRef.current -= 1;
            return;
        }
        if (open && (!dialog || !dialog.open)) {
            requestClose();
        }
    }, [open, requestClose]);

    const handlePointerDown = React.useCallback((event: React.PointerEvent<HTMLDialogElement>) => {
        const dialog = dialogRef.current;
        pointerDownOnBackdrop.current = Boolean(
            dialog && dialog.open && !dialog.classList.contains('is-closing') && isPointerOutsideDialog(event, dialog),
        );
    }, []);

    const handlePointerUp = React.useCallback(
        (event: React.PointerEvent<HTMLDialogElement>) => {
            const dialog = dialogRef.current;
            const startedAndEndedOnBackdrop =
                pointerDownOnBackdrop.current &&
                Boolean(dialog && dialog.open && !dialog.classList.contains('is-closing') && isPointerOutsideDialog(event, dialog));
            pointerDownOnBackdrop.current = false;

            if (!startedAndEndedOnBackdrop) return;
            if (dismissible) {
                requestClose();
            } else {
                triggerShake();
            }
        },
        [dismissible, requestClose, triggerShake],
    );

    return {
        dialogRef,
        shaking,
        requestClose,
        dialogEventProps: {
            onCancel: handleCancel,
            onClose: handleClose,
            onPointerDown: handlePointerDown,
            onPointerUp: handlePointerUp,
        },
    };
}
