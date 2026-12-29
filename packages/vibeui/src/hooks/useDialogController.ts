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

function isPointerOutsideDialog(event: React.MouseEvent<HTMLDialogElement>, dialog: HTMLDialogElement): boolean {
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
    onDismiss?: (reason: 'backdrop' | 'escape', point?: { clientX: number; clientY: number }) => boolean | void;
    dismissible?: boolean;
    escapeDismissible?: boolean;
    autoFocusFirstField?: boolean;
    shouldUseManagedMotion?: boolean;
    onEnter?: (dialog: HTMLDialogElement, markSettled: () => void) => void;
    onExit?: (dialog: HTMLDialogElement, finishClose: () => void) => boolean | void;
    onPop?: (dialog: HTMLDialogElement) => void;
}

/**
 * Shared controller for native <dialog> Top Layer overlays (Modal & Sheet).
 * Uses closedby="any"|"closerequest"|"none" where supported, bounding-rect light-dismiss guard,
 * returnValue reset before showModal(), autofocus recovery, and transition exit fallback.
 */
export function useDialogController({
    open,
    onOpenChange,
    onDismiss,
    dismissible = true,
    escapeDismissible,
    autoFocusFirstField = false,
    shouldUseManagedMotion = false,
    onEnter,
    onExit,
    onPop,
}: UseDialogControllerOptions) {
    const canEscapeDismiss = escapeDismissible ?? dismissible;
    const dialogRef = React.useRef<HTMLDialogElement | null>(null);
    const pointerDownOnBackdrop = React.useRef(false);
    const pointerDownInsideRef = React.useRef(false);
    const insideReleaseCleanupRef = React.useRef<(() => void) | null>(null);
    const closeTimerRef = React.useRef<number | null>(null);
    const feedbackTimerRef = React.useRef<number | null>(null);
    const feedbackRafRef = React.useRef<number | null>(null);
    const lastPointerActivityAtRef = React.useRef<number>(0);
    const pendingProgrammaticClosesRef = React.useRef(0);
    const [popping, setPopping] = React.useState(false);
    const [entranceSettled, setEntranceSettled] = React.useState(false);

    const requestClose = React.useCallback(() => {
        onOpenChange?.(false);
    }, [onOpenChange]);

    const clearFeedbackTimers = React.useCallback(() => {
        if (feedbackRafRef.current !== null && typeof cancelAnimationFrame === 'function') {
            cancelAnimationFrame(feedbackRafRef.current);
            feedbackRafRef.current = null;
        }
        if (feedbackTimerRef.current !== null) {
            window.clearTimeout(feedbackTimerRef.current);
            feedbackTimerRef.current = null;
        }
    }, []);

    const onEnterRef = React.useRef(onEnter);
    onEnterRef.current = onEnter;
    const onExitRef = React.useRef(onExit);
    onExitRef.current = onExit;
    const onPopRef = React.useRef(onPop);
    onPopRef.current = onPop;
    const onDismissRef = React.useRef(onDismiss);
    onDismissRef.current = onDismiss;

    const triggerPop = React.useCallback(() => {
        clearFeedbackTimers();
        setEntranceSettled(true);
        setPopping(false);
        const start = () => {
            setPopping(true);
            if (dialogRef.current) {
                onPopRef.current?.(dialogRef.current);
            }
            feedbackTimerRef.current = window.setTimeout(() => {
                feedbackTimerRef.current = null;
                setPopping(false);
            }, 450);
        };
        if (typeof requestAnimationFrame === 'function') {
            feedbackRafRef.current = requestAnimationFrame(() => {
                feedbackRafRef.current = null;
                start();
            });
        } else {
            start();
        }
    }, [clearFeedbackTimers]);

    React.useLayoutEffect(() => {
        const dialog = dialogRef.current;
        if (!dialog) return;

        if (closeTimerRef.current !== null) {
            window.clearTimeout(closeTimerRef.current);
            closeTimerRef.current = null;
        }

        let cancelled = false;

        if (open) {
            dialog.classList.remove('is-closing');
            dialog.style.opacity = '';
            dialog.style.transform = '';
            if (shouldUseManagedMotion) {
                dialog.classList.add('vibe-motion-managed');
            } else {
                dialog.classList.remove('vibe-motion-managed');
            }
            const wasOpen = dialog.open;
            if (!wasOpen) {
                setEntranceSettled(false);
                dialog.returnValue = '';
                dialog.showModal();
                const autoTarget = dialog.querySelector<HTMLElement>('[autofocus], .vibe-alert[tabindex="-1"]');
                if (autoTarget) {
                    autoTarget.focus({ preventScroll: true });
                } else if (autoFocusFirstField) {
                    const active = typeof document !== 'undefined' ? document.activeElement : null;
                    const alreadyFocusedInside =
                        active && active !== dialog && active !== document.body && dialog.contains(active);
                    if (!alreadyFocusedInside) {
                        const firstField = dialog.querySelector<HTMLElement>(
                            'input:not([type="hidden"]):not([disabled]), textarea:not([disabled]), select:not([disabled])',
                        );
                        firstField?.focus({ preventScroll: true });
                    }
                }
                onEnterRef.current?.(dialog, () => {
                    if (!cancelled) setEntranceSettled(true);
                });
            }
        } else {
            clearFeedbackTimers();
            setPopping(false);
            setEntranceSettled(false);
            if (dialog.open) {
                const finishClose = () => {
                    if (cancelled) return;
                    // Close before stripping .is-closing / .vibe-motion-managed / inline styles to prevent a 1-frame flash.
                    if (dialog.open) {
                        pendingProgrammaticClosesRef.current += 1;
                        dialog.close();
                    }
                    dialog.classList.remove('is-closing', 'vibe-motion-managed');
                    dialog.style.opacity = '';
                    dialog.style.transform = '';
                };

                const customExitHandled = onExitRef.current?.(dialog, finishClose) === true;
                if (!customExitHandled) {
                    const rect = dialog.getBoundingClientRect();
                    const cs = typeof window !== 'undefined' ? window.getComputedStyle(dialog) : null;
                    const hasActiveTransition =
                        rect.width > 0 &&
                        Boolean(cs?.transitionDuration && cs.transitionDuration !== '0s');

                    if (!supportsTopLayerExit() && hasActiveTransition) {
                        dialog.classList.add('is-closing');
                        closeTimerRef.current = window.setTimeout(() => {
                            closeTimerRef.current = null;
                            finishClose();
                        }, 550);
                    } else {
                        finishClose();
                    }
                }
            }
        }

        return () => {
            cancelled = true;
        };
    }, [clearFeedbackTimers, open]);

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
                    if (onDismissRef.current?.('escape') === true) return;
                    requestClose();
                } else {
                    triggerPop();
                }
            }
        };
        dialog.addEventListener('keydown', onKeyDown);
        return () => dialog.removeEventListener('keydown', onKeyDown);
    }, [canEscapeDismiss, open, requestClose, triggerPop]);

    const clearInsideReleaseListener = React.useCallback(() => {
        insideReleaseCleanupRef.current?.();
        insideReleaseCleanupRef.current = null;
    }, []);

    const trackInsidePress = React.useCallback(() => {
        if (pointerDownInsideRef.current) return;
        pointerDownInsideRef.current = true;
        clearInsideReleaseListener();
        if (typeof window === 'undefined') return;
        const handleRelease = () => {
            pointerDownInsideRef.current = false;
            lastPointerActivityAtRef.current = Date.now();
            clearInsideReleaseListener();
        };
        window.addEventListener('pointerup', handleRelease, { capture: true, once: true });
        window.addEventListener('mouseup', handleRelease, { capture: true, once: true });
        window.addEventListener('pointercancel', handleRelease, { capture: true, once: true });
        window.addEventListener('touchend', handleRelease, { capture: true, once: true });
        insideReleaseCleanupRef.current = () => {
            window.removeEventListener('pointerup', handleRelease, { capture: true });
            window.removeEventListener('mouseup', handleRelease, { capture: true });
            window.removeEventListener('pointercancel', handleRelease, { capture: true });
            window.removeEventListener('touchend', handleRelease, { capture: true });
        };
    }, [clearInsideReleaseListener]);

    React.useEffect(() => {
        return () => {
            if (closeTimerRef.current !== null) {
                window.clearTimeout(closeTimerRef.current);
            }
            clearInsideReleaseListener();
            clearFeedbackTimers();
        };
    }, [clearFeedbackTimers, clearInsideReleaseListener]);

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
                if (onDismissRef.current?.('escape') === true) return;
                requestClose();
            } else {
                triggerPop();
            }
        },
        [canEscapeDismiss, requestClose, triggerPop],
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

    const handlePressStart = React.useCallback(
        (event: React.MouseEvent<HTMLDialogElement>) => {
            lastPointerActivityAtRef.current = Date.now();
            const dialog = dialogRef.current;
            if (!dialog || !dialog.open || dialog.classList.contains('is-closing')) {
                pointerDownOnBackdrop.current = false;
                pointerDownInsideRef.current = false;
                clearInsideReleaseListener();
                return;
            }
            const outside = isPointerOutsideDialog(event, dialog);
            pointerDownOnBackdrop.current = outside;
            if (outside) {
                pointerDownInsideRef.current = false;
                clearInsideReleaseListener();
            } else {
                trackInsidePress();
            }
        },
        [clearInsideReleaseListener, trackInsidePress],
    );

    const handlePointerUp = React.useCallback(
        (event: React.PointerEvent<HTMLDialogElement>) => {
            lastPointerActivityAtRef.current = Date.now();
            const dialog = dialogRef.current;
            const startedAndEndedOnBackdrop =
                pointerDownOnBackdrop.current &&
                Boolean(dialog && dialog.open && !dialog.classList.contains('is-closing') && isPointerOutsideDialog(event, dialog));
            pointerDownOnBackdrop.current = false;
            pointerDownInsideRef.current = false;
            clearInsideReleaseListener();

            if (!startedAndEndedOnBackdrop) return;
            if (dismissible) {
                if (onDismissRef.current?.('backdrop', { clientX: event.clientX, clientY: event.clientY }) === true) return;
                requestClose();
            } else {
                triggerPop();
            }
        },
        [clearInsideReleaseListener, dismissible, requestClose, triggerPop],
    );

    const handleClick = React.useCallback(
        (event: React.MouseEvent<HTMLDialogElement>) => {
            if (pointerDownInsideRef.current || Date.now() - lastPointerActivityAtRef.current <= 150) return;
            const dialog = dialogRef.current;
            if (!dialog || !dialog.open || dialog.classList.contains('is-closing')) return;
            if (!isPointerOutsideDialog(event, dialog)) return;
            if (dismissible) {
                if (onDismissRef.current?.('backdrop', { clientX: event.clientX, clientY: event.clientY }) === true) return;
                requestClose();
            } else {
                triggerPop();
            }
        },
        [dismissible, requestClose, triggerPop],
    );

    const handleAnimationEnd = React.useCallback(
        (event: React.AnimationEvent<HTMLDialogElement>) => {
            const dialog = dialogRef.current;
            if (!dialog || event.target !== dialog) return;
            if ((event.animationName === 'vibe-dismiss-pop' || event.animationName === 'vibe-sheet-dismiss-pop') && popping) {
                return;
            }
            setEntranceSettled(true);
        },
        [popping],
    );

    return {
        dialogRef,
        popping,
        shaking: popping,
        entranceSettled,
        requestClose,
        dialogEventProps: {
            onCancel: handleCancel,
            onClose: handleClose,
            onPointerDown: handlePressStart,
            onMouseDown: handlePressStart,
            onPointerUp: handlePointerUp,
            onClick: handleClick,
            onAnimationEnd: handleAnimationEnd,
        },
    };
}
