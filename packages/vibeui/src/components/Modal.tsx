import * as React from 'react';
import { cn } from '../lib/cn';
import {
    canAnimateElement,
    hasWaapiSupport,
    playManagedMotion,
    presetManagedMotion,
    VibeMotion,
} from '../lib/motion';
import { Button } from './Button';
import { useDialogController } from '../hooks/useDialogController';

export type ModalSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | '4xl' | '5xl' | '6xl' | '7xl' | 'full';
export type ModalPosition = 'top' | 'center' | 'bottom';
export type ModalVariant = 'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container';

export type ModalAnimation = 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'wobble' | 'shake' | false;

interface ModalContextValue {
    requestClose: () => void;
}

const ModalContext = React.createContext<ModalContextValue | null>(null);

export interface ModalProps extends Omit<React.DialogHTMLAttributes<HTMLDialogElement>, 'title'> {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    dismissible?: boolean;
    showClose?: boolean;
    persist?: boolean;
    size?: ModalSize;
    maxWidth?: ModalSize;
    position?: ModalPosition;
    variant?: ModalVariant;
    animation?: ModalAnimation;
    title?: React.ReactNode;
    description?: React.ReactNode;
    footer?: React.ReactNode;
}

const MODAL_SIZES: Record<ModalSize, string> = {
    xs: 'sm:max-w-xs',
    sm: 'sm:max-w-sm',
    md: 'sm:max-w-md',
    lg: 'sm:max-w-lg',
    xl: 'sm:max-w-xl',
    '2xl': 'sm:max-w-2xl',
    '3xl': 'sm:max-w-3xl',
    '4xl': 'sm:max-w-4xl',
    '5xl': 'sm:max-w-5xl',
    '6xl': 'sm:max-w-6xl',
    '7xl': 'sm:max-w-7xl',
    full: 'sm:max-w-full',
};

const MODAL_POSITIONS: Record<ModalPosition, string> = {
    top: 'mt-16 sm:mt-24 mb-auto mx-auto',
    center: 'm-auto',
    bottom: 'mt-auto mb-16 sm:mb-24 mx-auto',
};

const MODAL_VARIANTS: Record<ModalVariant, string> = {
    default: 'bg-card border border-border',
    outline: 'bg-transparent border border-border shadow-none',
    ghost: 'bg-transparent border-transparent shadow-none',
    flat: 'bg-muted/50 border-transparent shadow-none',
    muted: 'bg-muted/50 border-transparent shadow-none',
    elevated: 'bg-card border border-border/80 shadow-md',
    container: 'bg-container text-container-foreground border border-container-border shadow-xs',
};

function hasModalLayoutSlots(children: React.ReactNode, depth = 0): boolean {
    if (depth > 2) return false;
    return React.Children.toArray(children).some((child) => {
        if (!React.isValidElement<{ children?: React.ReactNode }>(child)) return false;
        if (child.type === ModalHeader || child.type === ModalContent || child.type === ModalFooter) {
            return true;
        }
        if ((child.type === React.Fragment || child.type === 'form') && child.props?.children) {
            return hasModalLayoutSlots(child.props.children, depth + 1);
        }
        return false;
    });
}

export const Modal = React.forwardRef<HTMLDialogElement, ModalProps>(function Modal(
    {
        id,
        open,
        onOpenChange,
        dismissible = true,
        showClose = true,
        persist = false,
        size,
        maxWidth = '2xl',
        position = 'center',
        variant = 'default',
        animation = 'fade-up',
        title,
        description,
        footer,
        className,
        children,
        ...props
    },
    forwardedRef,
) {
    const reactId = React.useId();
    const modalId = id ?? `vibe-modal-${reactId}`;
    const titleId = `${modalId}-title`;
    const descId = `${modalId}-description`;
    const effectiveSize = size ?? maxWidth;
    const persistStorageKey = persist && id ? `vibe-modal:${id}` : null;
    const hydratedPersistRef = React.useRef(false);

    React.useEffect(() => {
        if (!persistStorageKey || typeof window === 'undefined') return;
        if (!hydratedPersistRef.current) {
            hydratedPersistRef.current = true;
            try {
                const raw = window.localStorage.getItem(persistStorageKey);
                if (raw) {
                    const parsed = JSON.parse(raw) as { open?: boolean };
                    if (typeof parsed.open === 'boolean' && parsed.open !== open) {
                        onOpenChange(parsed.open);
                        return;
                    }
                }
            } catch {
                // ignore storage parse error
            }
        }
        try {
            window.localStorage.setItem(persistStorageKey, JSON.stringify({ open }));
        } catch {
            // ignore quota error
        }
    }, [onOpenChange, open, persistStorageKey]);

    const { dialogRef, popping, entranceSettled, requestClose, dialogEventProps } = useDialogController({
        open,
        onOpenChange,
        dismissible,
        onEnter: (dialog, markSettled) => {
            if (!canAnimateElement(animation)) return;
            if (animation === 'fade-up') {
                playManagedMotion(
                    dialog,
                    { opacity: [0.001, 1], scale: [0.95, 1], y: [8, 0] },
                    { ...VibeMotion.SPRING.popover, onSettled: markSettled },
                );
            } else if (animation && animation !== 'pulse') {
                const presetName = animation === 'pop' ? 'popIn' : animation;
                presetManagedMotion(presetName, dialog, { onSettled: markSettled });
            }
        },
        onExit: (dialog, finishClose) => {
            if (!canAnimateElement(animation) || !hasWaapiSupport()) return false;
            const rect = dialog.getBoundingClientRect();
            if (rect.width === 0) return false;
            dialog.classList.add('is-closing');
            playManagedMotion(
                dialog,
                { opacity: [1, 0], scale: [1, 0.96], y: [0, 6] },
                { duration: 0.14, ease: 'exit', onSettled: finishClose },
            );
            return true;
        },
        onPop: (dialog) => {
            if (!canAnimateElement(animation)) return;
            playManagedMotion(
                dialog,
                { scale: [1, 1.028, 0.992, 1] },
                { duration: 0.28, ease: 'outExpo' },
            );
        },
    });

    React.useEffect(() => {
        if (!open) return;
        const autoTarget = dialogRef.current?.querySelector<HTMLElement>('[autofocus]');
        if (autoTarget) {
            autoTarget.focus();
        }
    }, [dialogRef, open]);

    const dialogAttrs: Record<string, unknown> = {
        closedby: dismissible ? 'any' : 'none',
    };

    const hasCompoundSlots = hasModalLayoutSlots(children);
    const {
        'aria-labelledby': callerAriaLabelledBy,
        'aria-describedby': callerAriaDescribedBy,
        ...restProps
    } = props;
    const ariaLabelledBy = callerAriaLabelledBy ?? (props['aria-label'] ? undefined : title ? titleId : undefined);
    const ariaDescribedBy = callerAriaDescribedBy ?? (description ? descId : undefined);

    const setDialogRef = React.useCallback(
        (node: HTMLDialogElement | null) => {
            dialogRef.current = node;
            if (typeof forwardedRef === 'function') {
                forwardedRef(node);
            } else if (forwardedRef) {
                forwardedRef.current = node;
            }
        },
        [dialogRef, forwardedRef],
    );

    return (
        <ModalContext.Provider value={{ requestClose }}>
            <dialog
                ref={setDialogRef}
                id={modalId}
                aria-labelledby={ariaLabelledBy}
                aria-describedby={ariaDescribedBy}
                {...dialogAttrs}
                {...dialogEventProps}
                className={cn(
                    'vibe-modal vibe-modal-container relative p-0 overflow-hidden text-left shadow-2xl w-[calc(100%-2rem)] max-h-[calc(100dvh-2rem)] overflow-y-auto text-card-foreground backdrop:bg-black/60 backdrop:backdrop-blur-xs',
                    MODAL_SIZES[effectiveSize] ?? MODAL_SIZES['2xl'],
                    MODAL_POSITIONS[position] ?? MODAL_POSITIONS.center,
                    MODAL_VARIANTS[variant] ?? MODAL_VARIANTS.default,
                    dismissible && 'vibe-modal-dismissible',
                    open && animation && (animation === 'pulse' || !entranceSettled) && `animate-vibe-${animation}`,
                    popping && 'animate-vibe-dismiss-pop',
                    className,
                )}
                {...restProps}
            >
                {showClose ? (
                    <div className="absolute top-4 right-4 z-10">
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-sm"
                            onClick={requestClose}
                            aria-label="Close modal"
                            className="vibe-modal-close text-muted-foreground hover:text-foreground cursor-pointer rounded-lg"
                        >
                            <svg className="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                <path d="M19 5L5 19M19 19L5 5" />
                            </svg>
                        </Button>
                    </div>
                ) : null}

                {title || description ? (
                    <ModalHeader>
                        {title ? <ModalTitle id={titleId}>{title}</ModalTitle> : null}
                        {description ? <ModalDescription id={descId}>{description}</ModalDescription> : null}
                    </ModalHeader>
                ) : null}

                {children ? (hasCompoundSlots ? children : <ModalContent>{children}</ModalContent>) : null}
                {footer ? <ModalFooter>{footer}</ModalFooter> : null}
            </dialog>
        </ModalContext.Provider>
    );
});
Modal.displayName = 'Modal';

export const ModalClose = React.forwardRef<HTMLButtonElement, React.ButtonHTMLAttributes<HTMLButtonElement>>(
    function ModalClose({ children, onClick, className, ...props }, ref) {
        const ctx = React.useContext(ModalContext);
        return (
            <Button
                ref={ref}
                type="button"
                variant="secondary"
                onClick={(e) => {
                    onClick?.(e);
                    if (!e.defaultPrevented) ctx?.requestClose();
                }}
                className={className}
                {...props}
            >
                {children ?? 'Close'}
            </Button>
        );
    },
);
ModalClose.displayName = 'ModalClose';

export const ModalHeader = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function ModalHeader({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-modal-header relative px-6 py-4 flex flex-col gap-1 text-lg font-semibold text-foreground shrink-0 border-b border-border/80',
                    className,
                )}
                {...props}
            />
        );
    },
);
ModalHeader.displayName = 'ModalHeader';

export const ModalTitle = React.forwardRef<HTMLHeadingElement, React.HTMLAttributes<HTMLHeadingElement>>(
    function ModalTitle({ className, ...props }, ref) {
        return (
            <h3
                ref={ref}
                className={cn('text-lg font-semibold leading-none tracking-tight text-foreground pr-8', className)}
                {...props}
            />
        );
    },
);
ModalTitle.displayName = 'ModalTitle';

export const ModalDescription = React.forwardRef<HTMLParagraphElement, React.HTMLAttributes<HTMLParagraphElement>>(
    function ModalDescription({ className, ...props }, ref) {
        return <p ref={ref} className={cn('text-sm font-normal text-muted-foreground', className)} {...props} />;
    },
);
ModalDescription.displayName = 'ModalDescription';

export const ModalContent = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function ModalContent({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-modal-content p-6 overflow-y-auto max-h-[calc(85vh-130px)] min-h-0 text-sm text-card-foreground space-y-4',
                    className,
                )}
                {...props}
            />
        );
    },
);
ModalContent.displayName = 'ModalContent';

export const ModalFooter = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    function ModalFooter({ className, ...props }, ref) {
        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-modal-footer px-6 py-4 flex items-center justify-end gap-3 border-t border-border/80 bg-muted/20 shrink-0',
                    className,
                )}
                {...props}
            />
        );
    },
);
ModalFooter.displayName = 'ModalFooter';
