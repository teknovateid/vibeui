import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { CardAlert, type CardAlertAppearance, type CardAlertSize } from './Card';
import { useDialogController } from '../hooks/useDialogController';

export type AlertType = 'info' | 'success' | 'warning' | 'error' | 'confirm';

export interface AlertOptions {
    type?: AlertType;
    title?: string;
    message: string;
    confirmText?: string;
    cancelText?: string;
    showCancel?: boolean;
    dismissible?: boolean;
}

const ALERT_BADGE_CLASSES: Record<AlertType, string> = {
    success: 'bg-success/15 text-success',
    error: 'bg-destructive/15 text-destructive',
    confirm: 'bg-destructive/15 text-destructive',
    warning: 'bg-warning/15 text-warning',
    info: 'bg-info/15 text-info',
};

function AlertIcon({ type }: { type: AlertType }) {
    if (type === 'success') {
        return (
            <svg className="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path strokeLinecap="round" strokeLinejoin="round" d="M8.5 12.5L10.5 14.5L15.5 9.5" />
            </svg>
        );
    }
    if (type === 'error') {
        return (
            <svg className="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path strokeLinecap="round" d="M14.5 9.5L9.5 14.5M9.5 9.5L14.5 14.5" />
            </svg>
        );
    }
    if (type === 'warning') {
        return (
            <svg className="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <path d="M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z" />
                <path strokeLinecap="round" d="M12 8V13" />
                <path strokeLinecap="round" strokeLinejoin="round" d="M12 16h.01" />
            </svg>
        );
    }
    return (
        <svg className="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path strokeLinecap="round" d="M12 7V13" />
            <path strokeLinecap="round" strokeLinejoin="round" d="M12 16h.01" />
        </svg>
    );
}

interface InternalAlertState extends AlertOptions {
    open: boolean;
    resolve?: (confirmed: boolean) => void;
}

interface AlertContextValue {
    alert: (options: AlertOptions | string) => Promise<boolean>;
    confirm: (options: Omit<AlertOptions, 'type'> | string) => Promise<boolean>;
}

const AlertContext = React.createContext<AlertContextValue | null>(null);

export function AlertProvider({ children }: { children: React.ReactNode }) {
    const [state, setState] = React.useState<InternalAlertState>({
        open: false,
        type: 'info',
        message: '',
    });

    const settle = React.useCallback((result: boolean) => {
        setState((prev) => {
            prev.resolve?.(result);
            return { ...prev, open: false, resolve: undefined };
        });
    }, []);

    const show = React.useCallback((options: AlertOptions | string): Promise<boolean> => {
        const normalized: AlertOptions =
            typeof options === 'string' ? { message: options, type: 'info' } : options;

        return new Promise<boolean>((resolve) => {
            setState({
                open: true,
                type: normalized.type ?? 'info',
                title: normalized.title,
                message: normalized.message,
                confirmText: normalized.confirmText ?? (normalized.type === 'confirm' ? 'Confirm' : 'OK'),
                cancelText: normalized.cancelText ?? 'Cancel',
                showCancel: normalized.showCancel ?? normalized.type === 'confirm',
                dismissible: normalized.dismissible ?? normalized.type !== 'confirm',
                resolve,
            });
        });
    }, []);

    const confirm = React.useCallback(
        (options: Omit<AlertOptions, 'type'> | string) => {
            const payload =
                typeof options === 'string'
                    ? { message: options, type: 'confirm' as const }
                    : { ...options, type: 'confirm' as const };
            return show(payload);
        },
        [show],
    );

    const type = state.type ?? 'info';
    const { dialogRef, shaking, dialogEventProps } = useDialogController({
        open: state.open,
        onOpenChange: (nextOpen) => {
            if (!nextOpen) settle(false);
        },
        dismissible: state.dismissible ?? true,
    });

    const titleId = React.useId();
    const descId = React.useId();

    return (
        <AlertContext.Provider value={{ alert: show, confirm }}>
            {children}

            <dialog
                ref={dialogRef}
                role="alertdialog"
                aria-labelledby={titleId}
                aria-describedby={descId}
                {...({ closedby: state.dismissible ? 'any' : 'none' } as Record<string, unknown>)}
                {...dialogEventProps}
                className={cn(
                    'vibe-modal vibe-alert relative w-[calc(100%-2rem)] max-w-88 sm:max-w-md m-auto bg-card text-card-foreground select-none shadow-2xl open:flex flex-col overflow-hidden border border-border backdrop:bg-black/40 backdrop:backdrop-blur-xs',
                    shaking && 'animate-vibe-shake',
                )}
            >
                <div className="p-5 sm:p-6 flex flex-col text-center items-center">
                    <div className={cn('flex size-16 items-center justify-center rounded-full mb-4', ALERT_BADGE_CLASSES[type])}>
                        <AlertIcon type={type} />
                    </div>
                    <h3 id={titleId} className="text-lg font-bold text-foreground tracking-tight">
                        {state.title ?? (type === 'error' ? 'Error' : type === 'success' ? 'Success' : type === 'confirm' ? 'Are you sure?' : 'Notice')}
                    </h3>
                    <p id={descId} className="mt-1.5 text-sm text-muted-foreground leading-relaxed">
                        {state.message}
                    </p>
                </div>

                <div className="px-5 pb-5 sm:px-6 sm:pb-6 flex flex-row gap-2.5 sm:gap-3 w-full">
                    {state.showCancel ? (
                        <Button
                            variant="secondary"
                            size="md"
                            className="vibe-alert-cancel flex-1"
                            onClick={() => settle(false)}
                        >
                            {state.cancelText ?? 'Cancel'}
                        </Button>
                    ) : null}
                    <Button
                        variant={type === 'confirm' || type === 'error' ? 'destructive' : 'primary'}
                        size="md"
                        className="vibe-alert-confirm flex-1"
                        onClick={() => settle(true)}
                    >
                        {state.confirmText ?? 'OK'}
                    </Button>
                </div>
            </dialog>
        </AlertContext.Provider>
    );
}

export function useVibeAlert(): AlertContextValue {
    const ctx = React.useContext(AlertContext);
    if (!ctx) {
        throw new Error('useVibeAlert must be used inside <AlertProvider>.');
    }
    return ctx;
}

export function useOptionalVibeAlert(): AlertContextValue | null {
    return React.useContext(AlertContext);
}

export interface AlertBannerProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: Exclude<AlertType, 'confirm'>;
    appearance?: CardAlertAppearance;
    size?: CardAlertSize;
    title?: string;
}

export function AlertBanner({
    variant = 'info',
    appearance = 'accent-left',
    size = 'md',
    title,
    className,
    children,
}: AlertBannerProps) {
    return (
        <CardAlert
            variant={variant === 'error' ? 'destructive' : variant}
            appearance={appearance}
            size={size}
            title={title}
            className={className}
        >
            {children}
        </CardAlert>
    );
}
