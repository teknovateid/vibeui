import * as React from 'react';

export interface UseDialogControllerOptions {
    open: boolean;
    onOpenChange?: (open: boolean) => void;
    dismissible?: boolean;
}

/**
 * Shared controller for native <dialog> Top Layer overlays (Modal & Sheet).
 * Uses closedby="any"|"none" where supported plus pointerdown/pointerup fallback
 * and explicit returnValue reset before showModal().
 */
export function useDialogController({
    open,
    onOpenChange,
    dismissible = true,
}: UseDialogControllerOptions) {
    const dialogRef = React.useRef<HTMLDialogElement | null>(null);
    const pointerDownOnBackdrop = React.useRef(false);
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

        if (open) {
            if (!dialog.open) {
                dialog.returnValue = '';
                dialog.showModal();
            }
        } else if (dialog.open) {
            dialog.close();
        }
    }, [open]);

    const handleCancel = React.useCallback(
        (event: React.SyntheticEvent<HTMLDialogElement>) => {
            event.preventDefault();
            if (dismissible) {
                requestClose();
            } else {
                triggerShake();
            }
        },
        [dismissible, requestClose, triggerShake],
    );

    const handleClose = React.useCallback(() => {
        if (open) {
            requestClose();
        }
    }, [open, requestClose]);

    const handlePointerDown = React.useCallback(
        (event: React.PointerEvent<HTMLDialogElement>) => {
            pointerDownOnBackdrop.current = event.target === dialogRef.current;
        },
        [],
    );

    const handlePointerUp = React.useCallback(
        (event: React.PointerEvent<HTMLDialogElement>) => {
            const startedAndEndedOnBackdrop =
                pointerDownOnBackdrop.current && event.target === dialogRef.current;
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
