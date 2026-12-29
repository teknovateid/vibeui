import * as React from 'react';
export declare function supportsTopLayerExit(): boolean;
export interface UseDialogControllerOptions {
    open: boolean;
    onOpenChange?: (open: boolean) => void;
    onDismiss?: (reason: 'backdrop' | 'escape', point?: {
        clientX: number;
        clientY: number;
    }) => boolean | void;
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
export declare function useDialogController({ open, onOpenChange, onDismiss, dismissible, escapeDismissible, autoFocusFirstField, shouldUseManagedMotion, onEnter, onExit, onPop, }: UseDialogControllerOptions): {
    dialogRef: React.RefObject<HTMLDialogElement | null>;
    popping: boolean;
    shaking: boolean;
    entranceSettled: boolean;
    requestClose: () => void;
    dialogEventProps: {
        onCancel: (event: React.SyntheticEvent<HTMLDialogElement>) => void;
        onClose: () => void;
        onPointerDown: (event: React.MouseEvent<HTMLDialogElement>) => void;
        onMouseDown: (event: React.MouseEvent<HTMLDialogElement>) => void;
        onPointerUp: (event: React.PointerEvent<HTMLDialogElement>) => void;
        onClick: (event: React.MouseEvent<HTMLDialogElement>) => void;
        onAnimationEnd: (event: React.AnimationEvent<HTMLDialogElement>) => void;
    };
};
