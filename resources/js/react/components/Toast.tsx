import * as React from 'react';
import { cn } from '../lib/cn';

export type ToastType = 'success' | 'error' | 'warning' | 'info';
export type ToastPosition =
    | 'top-right'
    | 'top-left'
    | 'bottom-right'
    | 'bottom-left'
    | 'top-center'
    | 'bottom-center';

export interface ToastInput {
    id?: string;
    type?: ToastType;
    title?: string;
    message: string;
    timeout?: number;
    position?: ToastPosition;
}

interface ToastItem extends Required<Pick<ToastInput, 'id' | 'type' | 'message'>> {
    title?: string;
    timeout: number;
    remaining: number;
    startedAt: number;
}

interface ToastContextValue {
    toast: (input: ToastInput | string) => string;
    success: (message: string, title?: string) => string;
    error: (message: string, title?: string) => string;
    warning: (message: string, title?: string) => string;
    info: (message: string, title?: string) => string;
    dismiss: (id?: string) => void;
}

const ToastContext = React.createContext<ToastContextValue | null>(null);

const POSITION_CLASSES: Record<ToastPosition, string> = {
    'top-right': 'top-4 right-4 left-auto bottom-auto items-end',
    'top-left': 'top-4 left-4 right-auto bottom-auto items-start',
    'bottom-right': 'bottom-4 right-4 left-auto top-auto items-end',
    'bottom-left': 'bottom-4 left-4 right-auto top-auto items-start',
    'top-center': 'top-4 left-1/2 -translate-x-1/2 bottom-auto items-center',
    'bottom-center': 'bottom-4 left-1/2 -translate-x-1/2 top-auto items-center',
};

const TYPE_CLASSES: Record<ToastType, string> = {
    success: 'bg-card/95 text-card-foreground border border-border/80',
    error: 'bg-card/95 text-card-foreground border border-destructive/30',
    warning: 'bg-card/95 text-card-foreground border border-warning/30',
    info: 'bg-card/95 text-card-foreground border border-border/80',
};

const ICON_CLASSES: Record<ToastType, string> = {
    success: 'bg-success/15 text-success',
    error: 'bg-destructive/15 text-destructive',
    warning: 'bg-warning/15 text-warning',
    info: 'bg-info/15 text-info',
};

function ToastGlyph({ type }: { type: ToastType }) {
    if (type === 'success') {
        return (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m8.5 12.5 2 2 5-5" />
            </svg>
        );
    }
    if (type === 'error') {
        return (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m14.5 9.5-5 5m0-5 5 5" />
            </svg>
        );
    }
    if (type === 'warning') {
        return (
            <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z" />
                <path d="M12 8v5M12 16h.01" />
            </svg>
        );
    }
    return (
        <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <path d="M12 7v6M12 16h.01" />
        </svg>
    );
}

export interface ToastProviderProps {
    position?: ToastPosition;
    timeout?: number;
    max?: number;
    dedupMs?: number;
    children: React.ReactNode;
}

export function ToastProvider({
    position = 'bottom-right',
    timeout = 3200,
    max = 4,
    dedupMs = 1200,
    children,
}: ToastProviderProps) {
    const [toasts, setToasts] = React.useState<ToastItem[]>([]);
    const [activePosition, setActivePosition] = React.useState<ToastPosition>(position);
    const [paused, setPaused] = React.useState(false);

    const popoverRef = React.useRef<HTMLDivElement | null>(null);
    const timersRef = React.useRef<Map<string, number>>(new Map());
    const recentRef = React.useRef<Map<string, number>>(new Map());

    const removeToast = React.useCallback((id: string) => {
        const timer = timersRef.current.get(id);
        if (timer !== undefined) {
            window.clearTimeout(timer);
            timersRef.current.delete(id);
        }
        setToasts((prev) => prev.filter((t) => t.id !== id));
    }, []);

    const dismiss = React.useCallback(
        (id?: string) => {
            if (!id || id === '*') {
                timersRef.current.forEach((timer) => window.clearTimeout(timer));
                timersRef.current.clear();
                setToasts([]);
                return;
            }
            removeToast(id);
        },
        [removeToast],
    );

    const scheduleTimer = React.useCallback(
        (item: ToastItem) => {
            if (item.timeout <= 0) return;
            const existing = timersRef.current.get(item.id);
            if (existing !== undefined) {
                window.clearTimeout(existing);
            }
            const handle = window.setTimeout(() => removeToast(item.id), item.remaining);
            timersRef.current.set(item.id, handle);
        },
        [removeToast],
    );

    const addToast = React.useCallback(
        (input: ToastInput | string): string => {
            const payload: ToastInput = typeof input === 'string' ? { message: input } : input;
            const type = payload.type ?? 'info';
            const sig = `${type}:${payload.title ?? ''}:${payload.message}`;
            const now = Date.now();

            if (dedupMs > 0) {
                const last = recentRef.current.get(sig);
                if (last && now - last < dedupMs) {
                    return sig;
                }
                recentRef.current.set(sig, now);
            }

            if (payload.position) {
                setActivePosition(payload.position);
            }

            const id = payload.id ?? `toast-${now}-${Math.random().toString(36).slice(2, 7)}`;
            const duration = payload.timeout ?? timeout;
            const item: ToastItem = {
                id,
                type,
                title: payload.title,
                message: payload.message,
                timeout: duration,
                remaining: duration,
                startedAt: now,
            };

            setToasts((prev) => [item, ...prev].slice(0, max));
            if (!paused) {
                scheduleTimer(item);
            }
            return id;
        },
        [dedupMs, max, paused, scheduleTimer, timeout],
    );

    React.useEffect(() => {
        const el = popoverRef.current;
        if (!el) return;

        try {
            if (toasts.length > 0 && typeof el.showPopover === 'function') {
                if (!el.matches(':popover-open')) el.showPopover();
            } else if (toasts.length === 0 && typeof el.hidePopover === 'function') {
                if (el.matches(':popover-open')) el.hidePopover();
            }
        } catch {
            // Fallback gracefully for browsers without manual popover support
        }
    }, [toasts.length]);

    const handlePause = React.useCallback(() => {
        setPaused(true);
        const now = Date.now();
        setToasts((prev) =>
            prev.map((item) => {
                const timer = timersRef.current.get(item.id);
                if (timer !== undefined) {
                    window.clearTimeout(timer);
                    timersRef.current.delete(item.id);
                }
                const elapsed = now - item.startedAt;
                return { ...item, remaining: Math.max(400, item.remaining - elapsed) };
            }),
        );
    }, []);

    const handleResume = React.useCallback(() => {
        setPaused(false);
        const now = Date.now();
        setToasts((prev) =>
            prev.map((item) => {
                const updated = { ...item, startedAt: now };
                scheduleTimer(updated);
                return updated;
            }),
        );
    }, [scheduleTimer]);

    React.useEffect(() => {
        return () => {
            timersRef.current.forEach((timer) => window.clearTimeout(timer));
            timersRef.current.clear();
        };
    }, []);

    const ctxValue = React.useMemo<ToastContextValue>(
        () => ({
            toast: addToast,
            success: (message, title) => addToast({ type: 'success', message, title }),
            error: (message, title) => addToast({ type: 'error', message, title }),
            warning: (message, title) => addToast({ type: 'warning', message, title }),
            info: (message, title) => addToast({ type: 'info', message, title }),
            dismiss,
        }),
        [addToast, dismiss],
    );

    const popoverAttrs: Record<string, unknown> = { popover: 'manual' };

    return (
        <ToastContext.Provider value={ctxValue}>
            {children}

            <div
                ref={popoverRef}
                role="region"
                aria-label="Notifications"
                {...popoverAttrs}
                onMouseEnter={handlePause}
                onMouseLeave={handleResume}
                onFocus={handlePause}
                onBlur={(event) => {
                    if (!event.currentTarget.contains(event.relatedTarget as Node | null)) {
                        handleResume();
                    }
                }}
                className={cn(
                    'vibe-toast-popover fixed z-100 gap-2.5 w-[min(21.25rem,calc(100vw-2rem))] border-0 bg-transparent p-0 m-0 overflow-visible pointer-events-none',
                    toasts.length === 0 ? 'hidden' : 'flex flex-col',
                    POSITION_CLASSES[activePosition],
                )}
            >
                {toasts.map((item) => (
                    <div
                        key={item.id}
                        role="status"
                        aria-live="polite"
                        aria-atomic="true"
                        className={cn(
                            'vibe-toast w-full px-3.5 py-2.5 backdrop-blur-md shadow-lg pointer-events-auto flex gap-2.5 overflow-hidden',
                            TYPE_CLASSES[item.type],
                            item.title ? 'items-start' : 'items-center',
                        )}
                    >
                        <div
                            className={cn(
                                'vibe-toast-icon shrink-0 size-7 rounded-lg flex items-center justify-center',
                                ICON_CLASSES[item.type],
                                item.title && 'mt-0.5',
                            )}
                        >
                            <ToastGlyph type={item.type} />
                        </div>

                        <div className="flex-1 flex flex-col min-w-0">
                            {item.title ? (
                                <h4 className="text-[13px] font-semibold leading-snug text-foreground truncate">
                                    {item.title}
                                </h4>
                            ) : null}
                            <p
                                className={cn(
                                    'leading-snug line-clamp-2',
                                    item.title ? 'text-xs text-muted-foreground mt-0.5' : 'text-[13px] font-medium text-foreground',
                                )}
                            >
                                {item.message}
                            </p>
                        </div>

                        <button
                            type="button"
                            onClick={() => removeToast(item.id)}
                            aria-label="Dismiss notification"
                            className="shrink-0 size-6 inline-flex items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                ))}
            </div>
        </ToastContext.Provider>
    );
}

export function useVibeToast(): ToastContextValue {
    const ctx = React.useContext(ToastContext);
    if (!ctx) {
        throw new Error('useVibeToast must be used inside <ToastProvider>.');
    }
    return ctx;
}

export function useOptionalVibeToast(): ToastContextValue | null {
    return React.useContext(ToastContext);
}

export interface InertiaFlashPayload {
    toast_success?: string | null;
    toast_error?: string | null;
    toast_warning?: string | null;
    toast_info?: string | null;
}

export function useInertiaFlashToast(flash?: InertiaFlashPayload | null) {
    const { success, error, warning, info } = useVibeToast();

    React.useEffect(() => {
        if (!flash) return;
        if (flash.toast_success) success(flash.toast_success);
        if (flash.toast_error) error(flash.toast_error);
        if (flash.toast_warning) warning(flash.toast_warning);
        if (flash.toast_info) info(flash.toast_info);
    }, [flash, success, error, warning, info]);
}
