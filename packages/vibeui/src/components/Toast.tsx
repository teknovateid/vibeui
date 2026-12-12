import * as React from 'react';
import { cn } from '../lib/cn';
import {
    DEFAULT_TOAST_SOUNDS,
    playAudioFeedback,
    preloadAudioFeedback,
    resolveAudioFeedback,
    type VibeSoundSetting,
} from '../lib/sound';

export type ToastType = 'success' | 'error' | 'warning' | 'info' | 'loading';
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
    timeout?: number | false;
    position?: ToastPosition;
    progress?: number | null;
    progressLabel?: string;
    sound?: VibeSoundSetting;
    animation?: boolean | 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'shake' | 'wobble';
    icon?: React.ReactNode;
}

interface ToastItem {
    id: string;
    type: ToastType;
    title?: string;
    message: string;
    timeout: number;
    remaining: number;
    startedAt: number;
    progress: number | null;
    progressLabel?: string;
    animation?: boolean | 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'shake' | 'wobble';
    icon?: React.ReactNode;
}

export interface ToastPromiseMessages<T> {
    loading: string;
    success: string | ((value: T) => string);
    error: string | ((err: unknown) => string);
}

interface ToastContextValue {
    toast: (input: ToastInput | string) => string;
    success: (message: string, title?: string) => string;
    error: (message: string, title?: string) => string;
    warning: (message: string, title?: string) => string;
    info: (message: string, title?: string) => string;
    loading: (message: string, titleOrOpts?: string | Partial<ToastInput>) => string;
    update: (id: string, patch: Partial<ToastInput> | string) => void;
    promise: <T>(promiseOrFn: Promise<T> | (() => Promise<T>), messages: ToastPromiseMessages<T>) => Promise<T>;
    dismiss: (id?: string) => void;
}

const ToastContext = React.createContext<ToastContextValue | null>(null);

const POSITION_CLASSES: Record<ToastPosition, string> = {
    'top-right': 'top-0 left-0 right-0 bottom-auto sm:left-auto sm:right-0',
    'top-left': 'top-0 left-0 right-0 bottom-auto sm:right-auto sm:left-0',
    'bottom-right': 'bottom-0 left-0 right-0 top-auto sm:left-auto sm:right-0',
    'bottom-left': 'bottom-0 left-0 right-0 top-auto sm:right-auto sm:left-0',
    'top-center': 'top-0 left-0 right-0 bottom-auto sm:left-1/2 sm:right-auto sm:-translate-x-1/2',
    'bottom-center': 'bottom-0 left-0 right-0 top-auto sm:left-1/2 sm:right-auto sm:-translate-x-1/2',
};

const MARGIN_CLASSES: Record<ToastPosition, string> = {
    'top-right': 'mt-3.5 sm:mt-5 sm:mr-5',
    'top-left': 'mt-3.5 sm:mt-5 sm:ml-5',
    'bottom-right': 'mb-3.5 sm:mb-5 sm:mr-5',
    'bottom-left': 'mb-3.5 sm:mb-5 sm:ml-5',
    'top-center': 'mt-3.5 sm:mt-5',
    'bottom-center': 'mb-3.5 sm:mb-5',
};

const TYPE_CLASSES: Record<ToastType, string> = {
    success: 'bg-card/95 text-card-foreground border border-success/30',
    error: 'bg-card/95 text-card-foreground border border-destructive/30',
    warning: 'bg-card/95 text-card-foreground border border-warning/30',
    info: 'bg-card/95 text-card-foreground border border-info/30',
    loading: 'bg-card/95 text-card-foreground border border-primary/30',
};

const ICON_CLASSES: Record<ToastType, string> = {
    success: 'bg-success/15 text-success',
    error: 'bg-destructive/15 text-destructive',
    warning: 'bg-warning/15 text-warning',
    info: 'bg-info/15 text-info',
    loading: 'bg-primary/15 text-primary',
};

const PROGRESS_CLASSES: Record<ToastType, string> = {
    success: 'is-success',
    error: 'is-error',
    warning: 'is-warning',
    info: 'is-info',
    loading: '',
};

function ToastGlyph({ type }: { type: ToastType }) {
    if (type === 'loading') {
        return (
            <svg className="size-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="3" />
                <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 0 1 4 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
        );
    }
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

function normalizeProgress(value: number | null | undefined): number | null {
    if (value === null || value === undefined) return null;
    const num = Number(value);
    if (!Number.isFinite(num)) return null;
    return Math.min(100, Math.max(0, Math.round(num)));
}

export interface ToastProviderProps {
    position?: ToastPosition;
    timeout?: number;
    max?: number;
    dedupMs?: number;
    compact?: boolean;
    sound?: VibeSoundSetting;
    animation?: boolean | 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'shake' | 'wobble';
    children: React.ReactNode;
}

function resolveToastAnimClass(animation: ToastProviderProps['animation']): string {
    if (animation === false) return '';
    if (animation === undefined || animation === true || animation === 'fade-up') {
        return 'animate-vibe-translate-fade-up';
    }
    return `animate-vibe-${animation}`;
}

export function ToastProvider({
    position = 'bottom-right',
    timeout = 2800,
    max = 4,
    dedupMs = 1200,
    compact = true,
    sound = DEFAULT_TOAST_SOUNDS,
    animation = true,
    children,
}: ToastProviderProps) {
    const [toasts, setToasts] = React.useState<ToastItem[]>([]);
    const [activePosition, setActivePosition] = React.useState<ToastPosition>(position);
    const [paused, setPaused] = React.useState(false);
    const [heights, setHeights] = React.useState<Record<string, number>>({});

    const popoverRef = React.useRef<HTMLDivElement | null>(null);
    const timersRef = React.useRef<Map<string, number>>(new Map());
    const hoverTimeoutRef = React.useRef<number | null>(null);
    const recentRef = React.useRef<Map<string, number>>(new Map());
    const toastsRef = React.useRef<ToastItem[]>([]);
    toastsRef.current = toasts;
    const soundRef = React.useRef<VibeSoundSetting>(sound);
    soundRef.current = sound;

    React.useEffect(() => {
        preloadAudioFeedback(sound);
    }, [sound]);

    const removeToast = React.useCallback((id: string) => {
        const timer = timersRef.current.get(id);
        if (timer !== undefined) {
            window.clearTimeout(timer);
            timersRef.current.delete(id);
        }
        setToasts((prev) => prev.filter((t) => t.id !== id));
        setHeights((prev) => {
            if (!(id in prev)) return prev;
            const next = { ...prev };
            delete next[id];
            return next;
        });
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

    const formatMessage = React.useCallback(
        (msg: string, type: ToastType) => {
            const cleaned = msg.trim();
            if (compact && type !== 'error' && cleaned.length > 115) {
                return `${cleaned.slice(0, 112).trimEnd()}...`;
            }
            return cleaned;
        },
        [compact],
    );

    const update = React.useCallback(
        (id: string, patchInput: Partial<ToastInput> | string) => {
            const patch: Partial<ToastInput> =
                typeof patchInput === 'string' ? { message: patchInput } : patchInput;
            const now = Date.now();
            const matched = toastsRef.current.find((t) => t.id === id);
            if (matched) {
                const nextType = patch.type ?? matched.type;
                if ((patch.type !== undefined && patch.type !== matched.type) || patch.sound !== undefined) {
                    if (nextType !== 'loading' || patch.sound !== undefined) {
                        const resolvedSound = resolveAudioFeedback(patch.sound, soundRef.current, nextType);
                        if (resolvedSound) {
                            playAudioFeedback(resolvedSound, { type: nextType, channel: 'toast' });
                        }
                    }
                }
            }

            setToasts((prev) =>
                prev.map((current) => {
                    if (current.id !== id) return current;
                    const existingTimer = timersRef.current.get(id);
                    if (existingTimer !== undefined) {
                        window.clearTimeout(existingTimer);
                        timersRef.current.delete(id);
                    }
                    const nextType = patch.type ?? current.type;
                    const nextDuration =
                        patch.timeout === false
                            ? 0
                            : typeof patch.timeout === 'number'
                              ? patch.timeout
                              : nextType !== current.type
                                ? (nextType === 'loading' ? 0 : timeout)
                                : current.timeout;
                    const updated: ToastItem = {
                        ...current,
                        type: nextType,
                        title: patch.title !== undefined ? patch.title : current.title,
                        message: patch.message !== undefined ? formatMessage(patch.message, nextType) : current.message,
                        timeout: nextDuration,
                        remaining: nextDuration,
                        startedAt: now,
                        progress:
                            patch.progress !== undefined
                                ? normalizeProgress(patch.progress)
                                : nextType !== current.type && nextType !== 'loading'
                                  ? null
                                  : current.progress,
                        progressLabel: patch.progressLabel !== undefined ? patch.progressLabel : current.progressLabel,
                        animation: patch.animation !== undefined ? patch.animation : current.animation,
                        icon: patch.icon !== undefined ? patch.icon : current.icon,
                    };
                    if (!paused) {
                        scheduleTimer(updated);
                    }
                    return updated;
                }),
            );
        },
        [formatMessage, paused, scheduleTimer, timeout],
    );

    const addToast = React.useCallback(
        (input: ToastInput | string): string => {
            const payload: ToastInput = typeof input === 'string' ? { message: input } : input;
            const type = payload.type ?? 'info';
            const sig = `${type}:${payload.title ?? ''}:${payload.message}`;
            const now = Date.now();

            if (payload.id && toasts.some((t) => t.id === payload.id)) {
                update(payload.id, payload);
                return payload.id;
            }

            if (dedupMs > 0 && !payload.id && type !== 'loading') {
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
            const duration =
                payload.timeout === false
                    ? 0
                    : typeof payload.timeout === 'number'
                      ? payload.timeout
                      : type === 'loading'
                        ? 0
                        : timeout;

            const item: ToastItem = {
                id,
                type,
                title: payload.title,
                message: formatMessage(payload.message, type),
                timeout: duration,
                remaining: duration,
                startedAt: now,
                progress: normalizeProgress(payload.progress),
                progressLabel: payload.progressLabel,
                animation: payload.animation,
                icon: payload.icon,
            };

            setToasts((prev) => [item, ...prev].slice(0, max));
            if (type !== 'loading' || payload.sound !== undefined) {
                const resolvedSound = resolveAudioFeedback(payload.sound, soundRef.current, type);
                if (resolvedSound) {
                    playAudioFeedback(resolvedSound, { type, channel: 'toast' });
                }
            }
            if (!paused) {
                scheduleTimer(item);
            }
            return id;
        },
        [dedupMs, formatMessage, max, paused, scheduleTimer, timeout, toasts, update],
    );

    const loading = React.useCallback(
        (message: string, titleOrOpts?: string | Partial<ToastInput>) => {
            const extra =
                typeof titleOrOpts === 'string'
                    ? { title: titleOrOpts }
                    : (titleOrOpts ?? {});
            return addToast({ ...extra, type: 'loading', message });
        },
        [addToast],
    );

    const promise = React.useCallback(
        async <T,>(promiseOrFn: Promise<T> | (() => Promise<T>), messages: ToastPromiseMessages<T>): Promise<T> => {
            const id = addToast({ type: 'loading', message: messages.loading, timeout: false });
            try {
                const result = await (typeof promiseOrFn === 'function' ? promiseOrFn() : promiseOrFn);
                const okMsg = typeof messages.success === 'function' ? messages.success(result) : messages.success;
                update(id, { type: 'success', message: okMsg, timeout });
                return result;
            } catch (err) {
                const errMsg = typeof messages.error === 'function' ? messages.error(err) : messages.error;
                update(id, { type: 'error', message: errMsg, timeout });
                throw err;
            }
        },
        [addToast, timeout, update],
    );

    React.useEffect(() => {
        const el = popoverRef.current;
        if (!el) return;

        try {
            if (toasts.length > 0 && typeof el.showPopover === 'function' && Object.hasOwn(HTMLElement.prototype, 'popover')) {
                if (!el.matches(':popover-open')) el.showPopover();
            } else if (toasts.length === 0 && typeof el.hidePopover === 'function' && Object.hasOwn(HTMLElement.prototype, 'popover')) {
                if (el.matches(':popover-open')) el.hidePopover();
            }
        } catch {
            // Fallback gracefully for browsers without manual popover support
        }
    }, [toasts.length]);

    const handlePause = React.useCallback(() => {
        if (hoverTimeoutRef.current !== null) {
            window.clearTimeout(hoverTimeoutRef.current);
            hoverTimeoutRef.current = null;
        }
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
                return { ...item, remaining: item.timeout <= 0 ? 0 : Math.max(400, item.remaining - elapsed) };
            }),
        );
    }, []);

    const handleResume = React.useCallback(() => {
        if (hoverTimeoutRef.current !== null) {
            window.clearTimeout(hoverTimeoutRef.current);
        }
        hoverTimeoutRef.current = window.setTimeout(() => {
            hoverTimeoutRef.current = null;
            setPaused(false);
            const now = Date.now();
            setToasts((prev) =>
                prev.map((item) => {
                    const updated = { ...item, startedAt: now };
                    scheduleTimer(updated);
                    return updated;
                }),
            );
        }, 300);
    }, [scheduleTimer]);

    React.useEffect(() => {
        return () => {
            if (hoverTimeoutRef.current !== null) {
                window.clearTimeout(hoverTimeoutRef.current);
            }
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
            loading,
            update,
            promise,
            dismiss,
        }),
        [addToast, dismiss, loading, promise, update],
    );

    const popoverAttrs: Record<string, unknown> = { popover: 'manual' };
    const isTopStack = activePosition.includes('top');

    const getToastTransform = (index: number): string => {
        if (paused) {
            let offset = 0;
            for (let i = 0; i < index; i++) {
                const t = toasts[i];
                const h = (t && heights[t.id]) ? heights[t.id] : t?.title ? 66 : 46;
                offset += h + 8;
            }
            return `translateY(${isTopStack ? offset : -offset}px) scale(1)`;
        }
        const scale = 1 - index * 0.04;
        const y = index * 9;
        return `translateY(${isTopStack ? y : -y}px) scale(${scale})`;
    };

    const measureToastHeight = (id: string, el: HTMLDivElement | null) => {
        if (!el) return;
        const nextH = el.offsetHeight;
        if (nextH > 0 && heights[id] !== nextH) {
            setHeights((prev) => (prev[id] === nextH ? prev : { ...prev, [id]: nextH }));
        }
    };

    return (
        <ToastContext.Provider value={ctxValue}>
            {children}

            <div
                ref={popoverRef}
                role="region"
                aria-label="Notifications"
                {...popoverAttrs}
                className={cn(
                    'vibe-toast-popover fixed inset-auto z-100 flex-col pointer-events-none m-0 border-0 bg-transparent py-0 px-3.5 sm:px-0 w-full sm:w-fit overflow-visible',
                    toasts.length === 0 ? 'hidden' : 'flex',
                    POSITION_CLASSES[activePosition],
                    MARGIN_CLASSES[activePosition],
                )}
            >
                <div
                    className="relative w-full sm:w-85 flex flex-col items-center pointer-events-none"
                    onMouseEnter={handlePause}
                    onMouseLeave={handleResume}
                    onFocus={handlePause}
                    onBlur={(event) => {
                        if (!event.currentTarget.contains(event.relatedTarget as Node | null)) {
                            handleResume();
                        }
                    }}
                >
                    {toasts.map((item, idx) => (
                        <div
                            key={item.id}
                            ref={(el) => measureToastHeight(item.id, el)}
                            role="status"
                            aria-live="polite"
                            aria-atomic="true"
                            style={{
                                transform: getToastTransform(idx),
                                zIndex: 50 - idx,
                                opacity: idx > 2 && !paused ? 0 : 1,
                                transitionProperty: 'transform, opacity',
                                transitionDuration: '250ms',
                            }}
                            className={cn(
                                'vibe-toast absolute left-0 right-0 px-3.5 py-2.5 backdrop-blur-md shadow-lg pointer-events-auto flex gap-2.5 overflow-hidden',
                                resolveToastAnimClass(item.animation ?? animation),
                                TYPE_CLASSES[item.type],
                                item.title ? 'items-start' : 'items-center',
                                isTopStack ? 'top-0 origin-top' : 'bottom-0 origin-bottom',
                            )}
                        >
                            <div
                                className={cn(
                                    'vibe-toast-icon shrink-0 size-7 rounded-lg flex items-center justify-center',
                                    ICON_CLASSES[item.type],
                                    item.title && 'mt-0.5',
                                )}
                            >
                                {item.icon ?? <ToastGlyph type={item.type} />}
                            </div>

                            <div className="flex-1 flex flex-col min-w-0">
                                {item.title ? (
                                    <div className="flex items-center justify-between gap-2 min-w-0">
                                        <h4 className="text-[13px] font-semibold leading-snug text-foreground truncate">
                                            {item.title}
                                        </h4>
                                        {item.progress !== null ? (
                                            <span className="text-[11px] font-medium tabular-nums text-muted-foreground shrink-0">
                                                {item.progress}%
                                            </span>
                                        ) : null}
                                    </div>
                                ) : null}
                                <div className={cn('flex items-start justify-between gap-2 min-w-0', item.title && 'mt-0.5')}>
                                    <p
                                        className={cn(
                                            'leading-snug line-clamp-2 min-w-0 flex-1',
                                            item.title ? 'text-xs text-muted-foreground' : 'text-[13px] font-medium text-foreground',
                                        )}
                                    >
                                        {item.message}
                                    </p>
                                    {!item.title && item.progress !== null ? (
                                        <span className="text-[11px] font-medium tabular-nums text-muted-foreground shrink-0 mt-0.5">
                                            {item.progress}%
                                        </span>
                                    ) : null}
                                </div>
                                {item.progress !== null ? (
                                    <progress
                                        className={cn('vibe-toast-progress', PROGRESS_CLASSES[item.type])}
                                        max={100}
                                        value={item.progress}
                                        aria-label={item.progressLabel ?? item.title ?? item.message ?? 'Loading'}
                                    />
                                ) : null}
                            </div>

                            <button
                                type="button"
                                onClick={() => removeToast(item.id)}
                                aria-label="Dismiss notification"
                                className="vibe-toast-close shrink-0 text-muted-foreground/60 hover:text-foreground p-1 -mr-1 rounded-lg hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                <svg className="size-3.5" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" aria-hidden="true">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M19 5L5 19M19 19L5 5" />
                                </svg>
                            </button>
                        </div>
                    ))}
                </div>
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
