import * as React from 'react';
import { cn } from '../lib/cn';
import {
    playAudioFeedback,
    preloadAudioFeedback,
    resolveAudioFeedback,
    type VibeSoundSetting,
} from '../lib/sound';
import { Button } from './Button';
import { CardAlert, type CardAlertAppearance, type CardAlertSize } from './Card';
import { useDialogController } from '../hooks/useDialogController';

export type AlertType = 'info' | 'success' | 'warning' | 'error' | 'confirm';
export type AlertPosition = 'center' | 'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center';
export type AlertAlign = 'start' | 'center' | 'end';

function normalizeAlertTone(type: AlertType | string | undefined): 'success' | 'error' | 'warning' | 'info' {
    if (type === 'error' || type === 'confirm' || (type as string) === 'danger' || (type as string) === 'destructive') {
        return 'error';
    }
    if (type === 'success' || type === 'warning') {
        return type;
    }
    return 'info';
}

export interface AlertOptions {
    id?: string;
    type?: AlertType;
    title?: string;
    message: string;
    icon?: React.ReactNode;
    confirmText?: string;
    cancelText?: string;
    confirmVariant?: 'primary' | 'destructive';
    destructive?: boolean;
    showCancel?: boolean;
    dismissible?: boolean;
    position?: AlertPosition;
    align?: AlertAlign;
    buttonLayout?: 'row' | 'col';
    timeout?: number | false;
    sound?: VibeSoundSetting;
    ambient?: boolean;
}

const ALERT_ICON_COLORS: Record<AlertType, string> = {
    success: 'text-success',
    error: 'text-destructive',
    confirm: 'text-destructive',
    warning: 'text-warning',
    info: 'text-info',
};

const ALERT_DIALOG_POSITIONS: Record<AlertPosition, string> = {
    center: 'm-auto',
    'top-right': 'mt-4 sm:mt-6 mr-4 sm:mr-6 ml-auto mb-auto',
    'top-left': 'mt-4 sm:mt-6 ml-4 sm:ml-6 mr-auto mb-auto',
    'bottom-right': 'mb-4 sm:mb-6 mr-4 sm:mr-6 ml-auto mt-auto',
    'bottom-left': 'mb-4 sm:mb-6 ml-4 sm:ml-6 mr-auto mt-auto',
    'top-center': 'mt-4 sm:mt-6 mx-auto mb-auto',
    'bottom-center': 'mb-4 sm:mb-6 mx-auto mt-auto',
};

function AlertIcon({ type }: { type: AlertType }) {
    if (type === 'success') {
        return (
            <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path strokeLinecap="round" strokeLinejoin="round" d="M8.5 12.5L10.5 14.5L15.5 9.5" />
            </svg>
        );
    }
    if (type === 'error') {
        return (
            <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path strokeLinecap="round" d="M14.5 9.5L9.5 14.5M9.5 9.5L14.5 14.5" />
            </svg>
        );
    }
    if (type === 'warning') {
        return (
            <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <path d="M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z" />
                <path strokeLinecap="round" d="M12 8V13" />
                <path strokeLinecap="round" strokeLinejoin="round" d="M12 16h.01" />
            </svg>
        );
    }
    return (
        <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path strokeLinecap="round" d="M12 7V13" />
            <path strokeLinecap="round" strokeLinejoin="round" d="M12 16h.01" />
        </svg>
    );
}

interface QueuedAlertItem extends AlertOptions {
    queueId: string;
    resolve: (confirmed: boolean) => void;
}

interface AlertContextValue {
    alert: (options: AlertOptions | string) => Promise<boolean>;
    confirm: (options: Omit<AlertOptions, 'type'> | string) => Promise<boolean>;
}

const AlertContext = React.createContext<AlertContextValue | null>(null);

export interface AlertProviderProps {
    position?: AlertPosition;
    align?: AlertAlign;
    timeout?: number | false;
    sound?: VibeSoundSetting;
    blur?: boolean;
    ambient?: boolean;
    closeOnOutside?: boolean;
    children: React.ReactNode;
}

export function AlertProvider({
    position = 'center',
    align = 'center',
    timeout = false,
    sound = true,
    blur = true,
    ambient = true,
    closeOnOutside,
    children,
}: AlertProviderProps) {
    const [queue, setQueue] = React.useState<QueuedAlertItem[]>([]);
    const current = queue[0] ?? null;
    const isOpen = current !== null;
    const timerRef = React.useRef<number | null>(null);
    const remainingRef = React.useRef<number>(0);
    const startedAtRef = React.useRef<number>(0);

    const settleCurrent = React.useCallback((result: boolean) => {
        if (timerRef.current !== null) {
            window.clearTimeout(timerRef.current);
            timerRef.current = null;
        }
        setQueue((prev) => {
            if (prev.length === 0) return prev;
            const [head, ...rest] = prev;
            head.resolve(result);
            return rest;
        });
    }, []);

    const show = React.useCallback((options: AlertOptions | string): Promise<boolean> => {
        const normalized: AlertOptions =
            typeof options === 'string' ? { message: options, type: 'info' } : options;

        return new Promise<boolean>((resolve) => {
            const item: QueuedAlertItem = {
                ...normalized,
                queueId: normalized.id ?? `alert-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`,
                type: normalized.type ?? 'info',
                confirmText: normalized.confirmText ?? (normalized.type === 'confirm' ? 'Confirm' : 'OK'),
                cancelText: normalized.cancelText ?? 'Cancel',
                showCancel: normalized.showCancel ?? normalized.type === 'confirm',
                dismissible: normalized.dismissible ?? (normalized.type === 'confirm' ? false : closeOnOutside ?? true),
                resolve,
            };
            setQueue((prev) => [...prev, item]);
        });
    }, [closeOnOutside]);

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

    const activeQueueId = current?.queueId;
    const activeType = current?.type ?? 'info';
    const activeTimeout = activeType === 'confirm' ? false : (current?.timeout ?? timeout);
    const activeExplicitSound = current?.sound;
    const soundRef = React.useRef<VibeSoundSetting>(sound);
    soundRef.current = sound;

    React.useEffect(() => {
        preloadAudioFeedback(sound);
    }, [sound]);

    React.useEffect(() => {
        if (!activeQueueId) return;
        const resolvedSound = resolveAudioFeedback(activeExplicitSound, soundRef.current, activeType);
        if (resolvedSound) {
            playAudioFeedback(resolvedSound, { type: activeType, channel: 'alert' });
        }
        if (typeof activeTimeout === 'number' && activeTimeout > 0) {
            remainingRef.current = activeTimeout;
            startedAtRef.current = Date.now();
            timerRef.current = window.setTimeout(() => settleCurrent(true), activeTimeout);
            return () => {
                if (timerRef.current !== null) {
                    window.clearTimeout(timerRef.current);
                    timerRef.current = null;
                }
            };
        }
        remainingRef.current = 0;
        return undefined;
    }, [activeExplicitSound, activeQueueId, activeTimeout, activeType, settleCurrent]);

    const pauseAutoTimer = React.useCallback(() => {
        if (timerRef.current !== null) {
            window.clearTimeout(timerRef.current);
            timerRef.current = null;
            const elapsed = Date.now() - startedAtRef.current;
            remainingRef.current = Math.max(300, remainingRef.current - elapsed);
        }
    }, []);

    const resumeAutoTimer = React.useCallback(() => {
        if (typeof activeTimeout === 'number' && activeTimeout > 0 && remainingRef.current > 0 && timerRef.current === null) {
            startedAtRef.current = Date.now();
            timerRef.current = window.setTimeout(() => settleCurrent(true), remainingRef.current);
        }
    }, [activeTimeout, settleCurrent]);

    const dismissible = current?.dismissible ?? true;
    const escapeDismissible = activeType === 'confirm' ? true : dismissible;
    const { dialogRef, shaking, dialogEventProps } = useDialogController({
        open: isOpen,
        onOpenChange: (nextOpen) => {
            if (!nextOpen) settleCurrent(false);
        },
        dismissible,
        escapeDismissible,
    });

    const titleId = React.useId();
    const descId = React.useId();
    const effectivePosition = current?.position ?? position;
    const effectiveAlign = current?.align ?? align;
    const effectiveAmbient = current?.ambient ?? ambient;
    const ambientTone = normalizeAlertTone(activeType);
    const confirmIsDestructive =
        current?.destructive === true ||
        current?.confirmVariant === 'destructive' ||
        activeType === 'error';

    const alignBodyClasses =
        effectiveAlign === 'start'
            ? 'text-left items-start'
            : effectiveAlign === 'end'
              ? 'text-right items-end'
              : 'text-center items-center';

    const footerLayoutClasses =
        current?.buttonLayout === 'col'
            ? 'flex-col-reverse gap-2.5'
            : effectiveAlign === 'center' || current?.buttonLayout === 'row'
              ? 'flex-row gap-2.5 sm:gap-3'
              : 'justify-end gap-2.5 sm:gap-3';

    return (
        <AlertContext.Provider value={{ alert: show, confirm }}>
            {children}

            <dialog
                ref={dialogRef}
                role="alertdialog"
                aria-labelledby={titleId}
                aria-describedby={descId}
                onMouseEnter={pauseAutoTimer}
                onMouseLeave={resumeAutoTimer}
                onFocus={pauseAutoTimer}
                onBlur={(event) => {
                    if (!event.currentTarget.contains(event.relatedTarget as Node | null)) {
                        resumeAutoTimer();
                    }
                }}
                onKeyDown={(event) => {
                    if (event.key === 'Enter' && isOpen && !event.defaultPrevented) {
                        const target = event.target as HTMLElement | null;
                        if (!target?.closest('button, a, input, textarea, select, [contenteditable="true"]')) {
                            event.preventDefault();
                            event.stopPropagation();
                            settleCurrent(true);
                        }
                    }
                }}
                {...({
                    closedby: dismissible ? 'any' : escapeDismissible ? 'closerequest' : 'none',
                } as Record<string, unknown>)}
                {...dialogEventProps}
                className={cn(
                    'vibe-modal relative w-[calc(100%-2rem)] max-w-88 sm:max-w-md bg-transparent border-0 p-0 shadow-none select-none open:flex flex-col overflow-visible focus:outline-none focus-visible:outline-none',
                    blur ? 'backdrop:bg-black/40 backdrop:backdrop-blur-sm' : 'backdrop:bg-black/40',
                    ALERT_DIALOG_POSITIONS[effectivePosition] ?? ALERT_DIALOG_POSITIONS.center,
                    shaking && 'animate-vibe-shake',
                )}
            >
                <div className="relative w-full isolate">
                    {effectiveAmbient && isOpen ? (
                        <div
                            aria-hidden="true"
                            className={cn('vibe-alert-ambient-halo pointer-events-none', `vibe-alert-${ambientTone}`)}
                        />
                    ) : null}

                    <div
                        tabIndex={-1}
                        className={cn(
                            'vibe-alert relative z-10 w-full bg-card text-card-foreground select-none flex flex-col overflow-hidden border border-border focus:outline-none focus-visible:outline-none',
                            `vibe-alert-${ambientTone}`,
                            effectiveAmbient && (effectivePosition === 'center' ? 'vibe-alert-ambient' : 'vibe-alert-ambient-subtle'),
                            !blur && 'shadow-2xl',
                        )}
                    >
                        <div className={cn('p-5 sm:p-6 flex flex-col', alignBodyClasses)}>
                            <div className={cn('inline-flex items-center justify-center mb-3.5 shrink-0 [&>svg]:size-9', ALERT_ICON_COLORS[activeType])}>
                                {current?.icon ?? <AlertIcon type={activeType} />}
                            </div>
                            <h3 id={titleId} className="text-lg font-bold text-foreground tracking-tight">
                                {current?.title ??
                                    (activeType === 'error'
                                        ? 'Error'
                                        : activeType === 'success'
                                          ? 'Success'
                                          : activeType === 'confirm'
                                            ? 'Are you sure?'
                                            : 'Notice')}
                            </h3>
                            <p id={descId} className="mt-1.5 text-sm text-muted-foreground leading-relaxed">
                                {current?.message ?? ''}
                            </p>
                        </div>

                        <div className={cn('px-5 pb-5 sm:px-6 sm:pb-6 flex w-full', footerLayoutClasses)}>
                            {current?.showCancel ? (
                                <Button
                                    variant="secondary"
                                    size="md"
                                    className="vibe-alert-cancel flex-1"
                                    onClick={() => settleCurrent(false)}
                                >
                                    {current.cancelText ?? 'Cancel'}
                                </Button>
                            ) : null}
                            <Button
                                variant={confirmIsDestructive ? 'destructive' : 'primary'}
                                size="md"
                                className="vibe-alert-confirm flex-1"
                                onClick={() => settleCurrent(true)}
                            >
                                {current?.confirmText ?? 'OK'}
                            </Button>
                        </div>
                    </div>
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

