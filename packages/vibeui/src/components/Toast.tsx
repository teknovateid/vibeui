import * as React from 'react';
import { getVibeConfig } from '../config';
import { cn } from '../lib/cn';
import {
    canAnimateElement,
    playManagedMotion,
    presetManagedMotion,
    VibeMotion,
} from '../lib/motion';
import {
    DEFAULT_TOAST_SOUNDS,
    playAudioFeedback,
    preloadAudioFeedback,
    resolveAudioFeedback,
    type VibeSoundSetting,
} from '../lib/sound';

export type ToastType = 'success' | 'error' | 'danger' | 'destructive' | 'warning' | 'info' | 'loading';
export type ToastPosition =
    | 'top-right'
    | 'top-left'
    | 'bottom-right'
    | 'bottom-left'
    | 'top-center'
    | 'bottom-center';

export type ToastAnimation = boolean | 'auto' | 'fade-up' | 'pop' | 'bounce' | 'pulse' | 'shake' | 'wobble';
export type ToastActionVariant = 'secondary' | 'primary' | 'destructive' | 'ghost';

export interface ToastActionContext {
    id: string;
    dismiss: () => void;
    update: (patch: Partial<ToastInput> | string) => void;
}

export interface ToastAction {
    label?: string;
    text?: string;
    variant?: ToastActionVariant;
    href?: string;
    target?: string;
    icon?: React.ReactNode;
    disabled?: boolean;
    dismissOnClick?: boolean;
    className?: string;
    onClick?: (context: ToastActionContext) => void;
    action?: ((context: ToastActionContext) => void) | string;
}

interface NormalizedToastAction extends ToastAction {
    label: string;
    variant: ToastActionVariant;
}

export interface ToastInput {
    id?: string;
    type?: ToastType;
    variant?: ToastType;
    title?: string;
    message: string;
    keepTitle?: boolean;
    timeout?: number | false;
    position?: ToastPosition;
    progress?: number | boolean | 'indeterminate' | null;
    progressLabel?: string;
    sound?: VibeSoundSetting;
    animation?: ToastAnimation;
    icon?: React.ReactNode;
    action?: ToastAction | string;
    cancel?: ToastAction | string;
    actions?: ToastAction[];
    dismissible?: boolean;
}

interface ToastItem {
    id: string;
    type: ToastType;
    title?: string;
    message: string;
    timeout: number;
    remaining: number;
    startedAt: number;
    progress: number | 'indeterminate' | null;
    progressLabel?: string;
    animation?: ToastAnimation;
    icon?: React.ReactNode;
    actions: NormalizedToastAction[];
    dismissible: boolean;
}

export interface ToastPromiseHandle {
    id: string;
    progress: (progress: number | boolean | 'indeterminate', message?: string, extra?: Partial<ToastInput>) => void;
    update: (patch: Partial<ToastInput> | string) => void;
}

export interface ToastPromiseMessages<T> {
    loading: string | Partial<ToastInput>;
    success: string | Partial<ToastInput> | ((value: T) => string | Partial<ToastInput>);
    error: string | Partial<ToastInput> | ((err: unknown) => string | Partial<ToastInput>);
}

interface ToastContextValue {
    toast: (input: ToastInput | string) => string;
    success: (message: string, titleOrOpts?: string | Partial<ToastInput>, opts?: Partial<ToastInput>) => string;
    error: (message: string, titleOrOpts?: string | Partial<ToastInput>, opts?: Partial<ToastInput>) => string;
    warning: (message: string, titleOrOpts?: string | Partial<ToastInput>, opts?: Partial<ToastInput>) => string;
    info: (message: string, titleOrOpts?: string | Partial<ToastInput>, opts?: Partial<ToastInput>) => string;
    loading: (message: string, titleOrOpts?: string | Partial<ToastInput>, opts?: Partial<ToastInput>) => string;
    update: (id: string, patch: Partial<ToastInput> | string) => void;
    promise: <T>(
        promiseOrFn: Promise<T> | ((handle: ToastPromiseHandle) => Promise<T>),
        messages: ToastPromiseMessages<T>,
    ) => Promise<T>;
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
    danger: 'bg-card/95 text-card-foreground border border-destructive/30',
    destructive: 'bg-card/95 text-card-foreground border border-destructive/30',
    warning: 'bg-card/95 text-card-foreground border border-warning/30',
    info: 'bg-card/95 text-card-foreground border border-info/30',
    loading: 'bg-card/95 text-card-foreground border border-primary/30',
};

const ICON_CLASSES: Record<ToastType, string> = {
    success: 'bg-success/15 text-success',
    error: 'bg-destructive/15 text-destructive',
    danger: 'bg-destructive/15 text-destructive',
    destructive: 'bg-destructive/15 text-destructive',
    warning: 'bg-warning/15 text-warning',
    info: 'bg-info/15 text-info',
    loading: 'bg-primary/15 text-primary',
};

const PROGRESS_CLASSES: Record<ToastType, string> = {
    success: 'is-success',
    error: 'is-error',
    danger: 'is-error',
    destructive: 'is-error',
    warning: 'is-warning',
    info: 'is-info',
    loading: '',
};

const REDUNDANT_TITLES = new Set([
    'berhasil',
    'berhasil!',
    'sukses',
    'sukses!',
    'tersimpan',
    'tersimpan!',
    'diperbarui',
    'dihapus',
    'info',
    'informasi',
    'pemberitahuan',
    'notifikasi',
    'status diperbarui',
    'pengaturan disimpan',
    'akses ditolak',
    'akses ditolak (403)',
    'akses dibatasi',
    'success',
    'success!',
    'saved',
    'updated',
    'deleted',
    'notice',
    'status updated',
    'settings saved',
    'access restricted',
]);

const TOAST_ACTION_BASE =
    'vibe-toast-action inline-flex items-center justify-center gap-1.5 min-h-7.5 px-3 rounded-lg text-xs font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:opacity-50 disabled:pointer-events-none';

const TOAST_ACTION_VARIANTS: Record<ToastActionVariant, string> = {
    secondary: 'bg-secondary text-secondary-foreground border border-border hover:bg-secondary/80',
    primary: 'bg-primary text-primary-foreground hover:bg-primary/90',
    destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
    ghost: 'text-muted-foreground hover:bg-muted hover:text-foreground',
};

function isSafeToastHref(href: unknown): href is string {
    return typeof href === 'string' && href.trim() !== '' && !/^\s*(javascript|data|vbscript):/i.test(href);
}

function normalizeToastActions(input: Partial<ToastInput>): NormalizedToastAction[] {
    const result: NormalizedToastAction[] = [];
    const push = (entry: ToastAction | string | undefined, isCancel = false) => {
        if (!entry || result.length >= 3) return;
        if (typeof entry === 'string') {
            const label = cleanToastText(entry);
            if (label) {
                result.push({ label, variant: isCancel ? 'ghost' : 'secondary' });
            }
            return;
        }
        const label = cleanToastText(entry.label ?? entry.text);
        if (!label) return;
        result.push({
            ...entry,
            label,
            variant: entry.variant ?? (isCancel ? 'ghost' : 'secondary'),
        });
    };

    if (Array.isArray(input.actions)) {
        input.actions.forEach((a) => push(a, false));
    }
    if (input.action) push(input.action, false);
    if (input.cancel) push(input.cancel, true);
    return result;
}

function cleanToastText(val: unknown): string {
    return typeof val === 'string' ? val.replace(/\s+/g, ' ').trim() : '';
}

function announceToast(title: string | undefined, message: string, type: ToastType, hasActions = false): void {
    if (type === 'loading' || typeof document === 'undefined') return;
    const doc = document as Document & { ariaNotify?: (text: string, options?: { priority?: 'normal' | 'high' }) => void };
    if (typeof doc.ariaNotify !== 'function') return;
    const baseText = [title, message].filter(Boolean).join('. ');
    if (!baseText) return;
    const text = hasActions ? `${baseText}. Actions available` : baseText;
    try {
        const priority = type === 'error' || type === 'danger' || type === 'destructive' ? 'high' : 'normal';
        doc.ariaNotify(text, { priority });
    } catch {
        // Ignore ariaNotify errors in unsupported runtimes
    }
}

function ToastGlyph({ type }: { type: ToastType }) {
    if (type === 'loading') {
        return (
            <svg className="size-4.5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="3" />
                <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 0 1 4 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
            </svg>
        );
    }
    if (type === 'success') {
        return (
            <svg className="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m8.5 12.5 2 2 5-5" />
            </svg>
        );
    }
    if (type === 'error' || type === 'danger' || type === 'destructive') {
        return (
            <svg className="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path d="m14.5 9.5-5 5m0-5 5 5" />
            </svg>
        );
    }
    if (type === 'warning') {
        return (
            <svg className="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M5.312 10.762C8.23 5.587 9.69 3 12 3c2.31 0 3.77 2.587 6.688 7.762l.364.644c2.425 4.3 3.638 6.45 2.542 8.022C20.498 21 17.786 21 12.364 21h-.728c-5.422 0-8.134 0-9.23-1.572-1.096-1.572.117-3.722 2.542-8.022l.364-.644Z" />
                <line x1="12" y1="8.5" x2="12" y2="13.25" />
                <circle cx="12" cy="16.75" r="1.15" fill="currentColor" stroke="none" />
            </svg>
        );
    }
    return (
        <svg className="size-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="7.5" x2="12" y2="12.75" />
            <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
        </svg>
    );
}

function normalizeProgress(value: number | boolean | 'indeterminate' | null | undefined): number | 'indeterminate' | null {
    if (value === true || value === 'indeterminate') return 'indeterminate';
    if (value === null || value === undefined || value === false) return null;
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
    animation?: ToastAnimation;
    children: React.ReactNode;
}

function resolveToastAnimClass(animation: ToastProviderProps['animation']): string {
    if (animation === false) return '';
    if (animation === undefined || animation === true || animation === 'auto' || animation === 'fade-up') {
        return 'animate-vibe-translate-fade-up';
    }
    if (animation === 'bounce') return 'animate-vibe-pop';
    return `animate-vibe-${animation}`;
}

export function ToastProvider({
    position = getVibeConfig().toast.position,
    timeout = getVibeConfig().toast.timeout,
    max = getVibeConfig().toast.max,
    dedupMs = 1500,
    compact = true,
    sound = getVibeConfig().sounds.toast,
    animation = true,
    children,
}: ToastProviderProps) {
    const [toasts, setToasts] = React.useState<ToastItem[]>([]);
    const [activePosition, setActivePosition] = React.useState<ToastPosition>(position);
    const [paused, setPaused] = React.useState(false);
    const [heights, setHeights] = React.useState<Record<string, number>>({});

    const popoverRef = React.useRef<HTMLDivElement | null>(null);
    const previousFocusRef = React.useRef<HTMLElement | null>(null);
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

    const normalizeTitleAndMessage = React.useCallback(
        (rawTitle: unknown, rawMessage: unknown, type: ToastType, keepTitle?: boolean) => {
            let title = cleanToastText(rawTitle);
            let message = cleanToastText(rawMessage);
            if (!message && title) {
                message = title;
                title = '';
            }
            if (title && message && title.toLowerCase() === message.toLowerCase()) {
                title = '';
            }
            if (compact && !keepTitle && title && message && message.length <= 80 && REDUNDANT_TITLES.has(title.toLowerCase())) {
                title = '';
            }
            const isError = type === 'error' || type === 'danger' || type === 'destructive';
            if (compact && !isError && message.length > 115) {
                message = `${message.slice(0, 112).trimEnd()}...`;
            }
            return { title: title || undefined, message };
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
                const nextType = patch.type ?? patch.variant ?? matched.type;
                if ((nextType !== matched.type) || patch.sound !== undefined) {
                    if (nextType !== 'loading' || patch.sound !== undefined) {
                        const resolvedSound = resolveAudioFeedback(patch.sound, soundRef.current, nextType);
                        if (resolvedSound) {
                            playAudioFeedback(resolvedSound, { type: nextType, channel: 'toast' });
                        }
                    }
                }
                const nextNormalized = normalizeTitleAndMessage(
                    patch.title !== undefined ? patch.title : matched.title,
                    patch.message !== undefined ? patch.message : matched.message,
                    nextType,
                    patch.keepTitle,
                );
                const nextHasActions =
                    (patch.action !== undefined || patch.actions !== undefined || patch.cancel !== undefined
                        ? normalizeToastActions(patch)
                        : matched.actions
                    ).length > 0;
                if (nextType !== 'loading' && (nextType !== matched.type || nextNormalized.title !== matched.title || nextNormalized.message !== matched.message)) {
                    announceToast(nextNormalized.title, nextNormalized.message, nextType, nextHasActions);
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
                    const nextType = patch.type ?? patch.variant ?? current.type;
                    const nextNormalized = normalizeTitleAndMessage(
                        patch.title !== undefined ? patch.title : current.title,
                        patch.message !== undefined ? patch.message : current.message,
                        nextType,
                        patch.keepTitle,
                    );
                    const nextActions =
                        patch.action !== undefined || patch.actions !== undefined || patch.cancel !== undefined
                            ? normalizeToastActions(patch)
                            : current.actions;
                    const nextDuration =
                        patch.timeout === false
                            ? 0
                            : typeof patch.timeout === 'number'
                              ? patch.timeout
                              : nextType !== current.type
                                ? (nextType === 'loading' ? 0 : nextActions.length > 0 ? Math.max(5000, timeout) : timeout)
                                : current.timeout;
                    const updated: ToastItem = {
                        ...current,
                        type: nextType,
                        title: nextNormalized.title,
                        message: nextNormalized.message,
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
                        actions: nextActions,
                        dismissible: patch.dismissible !== undefined ? patch.dismissible !== false : current.dismissible,
                    };
                    if (!paused) {
                        scheduleTimer(updated);
                    }
                    return updated;
                }),
            );
        },
        [normalizeTitleAndMessage, paused, scheduleTimer, timeout],
    );

    const addToast = React.useCallback(
        (input: ToastInput | string): string => {
            const payload: ToastInput = typeof input === 'string' ? { message: input } : input;
            const type = payload.type ?? payload.variant ?? 'info';
            const { title: normTitle, message: normMessage } = normalizeTitleAndMessage(
                payload.title,
                payload.message,
                type,
                payload.keepTitle,
            );
            const sig = `${type}:${normTitle ?? ''}:${normMessage}`;
            const now = Date.now();

            if (!normMessage && !normTitle) {
                return sig;
            }

            if (payload.id && toastsRef.current.some((t) => t.id === payload.id)) {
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
            const actions = normalizeToastActions(payload);
            const duration =
                payload.timeout === false
                    ? 0
                    : typeof payload.timeout === 'number'
                      ? payload.timeout
                      : type === 'loading'
                        ? 0
                        : actions.length > 0
                          ? Math.max(5000, timeout)
                          : timeout;

            const item: ToastItem = {
                id,
                type,
                title: normTitle,
                message: normMessage,
                timeout: duration,
                remaining: duration,
                startedAt: now,
                progress: normalizeProgress(payload.progress),
                progressLabel: payload.progressLabel,
                animation: payload.animation,
                icon: payload.icon,
                actions,
                dismissible: payload.dismissible !== false,
            };

            const evictedIds: string[] = [];
            setToasts((prev) => {
                const next = [item, ...prev];
                if (next.length > max) {
                    for (const dropped of next.slice(max)) {
                        evictedIds.push(dropped.id);
                    }
                    return next.slice(0, max);
                }
                return next;
            });
            for (const evictedId of evictedIds) {
                const timer = timersRef.current.get(evictedId);
                if (timer !== undefined) {
                    window.clearTimeout(timer);
                    timersRef.current.delete(evictedId);
                }
            }
            if (evictedIds.length > 0) {
                setHeights((prev) => {
                    const next = { ...prev };
                    let changed = false;
                    for (const evictedId of evictedIds) {
                        if (evictedId in next) {
                            delete next[evictedId];
                            changed = true;
                        }
                    }
                    return changed ? next : prev;
                });
            }

            if (type !== 'loading' || payload.sound !== undefined) {
                const resolvedSound = resolveAudioFeedback(payload.sound, soundRef.current, type);
                if (resolvedSound) {
                    playAudioFeedback(resolvedSound, { type, channel: 'toast' });
                }
            }
            announceToast(normTitle, normMessage, type, actions.length > 0);
            if (!paused) {
                scheduleTimer(item);
            }
            return id;
        },
        [dedupMs, max, normalizeTitleAndMessage, paused, scheduleTimer, timeout, update],
    );

    const typedToast = React.useCallback(
        (type: ToastType, message: string, titleOrOpts?: string | Partial<ToastInput>, opts?: Partial<ToastInput>) => {
            const extra =
                typeof titleOrOpts === 'string'
                    ? { ...(opts ?? {}), title: titleOrOpts }
                    : { ...(titleOrOpts ?? {}), ...(opts ?? {}) };
            return addToast({ ...extra, type, message });
        },
        [addToast],
    );

    const promise = React.useCallback(
        async <T,>(
            promiseOrFn: Promise<T> | ((handle: ToastPromiseHandle) => Promise<T>),
            messages: ToastPromiseMessages<T>,
        ): Promise<T> => {
            const loadingConfig =
                typeof messages.loading === 'string' ? { message: messages.loading } : messages.loading;
            const id = addToast({
                ...loadingConfig,
                message: loadingConfig.message ?? '',
                type: 'loading',
                timeout: false,
            });
            const handle: ToastPromiseHandle = {
                id,
                progress: (progress, message, extra) =>
                    update(id, { ...(extra ?? {}), ...(message !== undefined ? { message } : {}), progress }),
                update: (patch) => update(id, patch),
            };
            try {
                const result = await (typeof promiseOrFn === 'function' ? promiseOrFn(handle) : promiseOrFn);
                const resolvedOk = typeof messages.success === 'function' ? messages.success(result) : messages.success;
                const okPatch = typeof resolvedOk === 'string' ? { message: resolvedOk } : resolvedOk;
                update(id, { ...okPatch, type: 'success', timeout });
                return result;
            } catch (err) {
                const resolvedErr = typeof messages.error === 'function' ? messages.error(err) : messages.error;
                const errPatch = typeof resolvedErr === 'string' ? { message: resolvedErr } : resolvedErr;
                update(id, { ...errPatch, type: 'error', timeout });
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
            success: (message, titleOrOpts, opts) => typedToast('success', message, titleOrOpts, opts),
            error: (message, titleOrOpts, opts) => typedToast('error', message, titleOrOpts, opts),
            warning: (message, titleOrOpts, opts) => typedToast('warning', message, titleOrOpts, opts),
            info: (message, titleOrOpts, opts) => typedToast('info', message, titleOrOpts, opts),
            loading: (message, titleOrOpts, opts) => typedToast('loading', message, titleOrOpts, opts),
            update,
            promise,
            dismiss,
        }),
        [addToast, dismiss, promise, typedToast, update],
    );

    const popoverAttrs: Record<string, unknown> = { popover: 'manual' };
    const isTopStack = activePosition.includes('top');

    const getToastTransform = (index: number): string => {
        if (paused) {
            let offset = 0;
            for (let i = 0; i < index; i++) {
                const t = toasts[i];
                const fallbackH = (t?.title ? 82 : 60) + (t?.actions.length ? 42 : 0);
                const h = t && heights[t.id] ? heights[t.id] : fallbackH;
                offset += h + 10;
            }
            return `translateY(${isTopStack ? offset : -offset}px) scale(1)`;
        }
        const scale = 1 - index * 0.04;
        const y = index * 9;
        return `translateY(${isTopStack ? y : -y}px) scale(${scale})`;
    };

    const measureToastHeight = React.useCallback((id: string, nextH: number) => {
        if (nextH > 0) {
            setHeights((prev) => (prev[id] === nextH ? prev : { ...prev, [id]: nextH }));
        }
    }, []);

    const dismissByUser = React.useCallback(
        (id: string) => {
            const idx = toastsRef.current.findIndex((t) => t.id === id);
            const region = popoverRef.current;
            const hadFocus = Boolean(typeof document !== 'undefined' && region?.contains(document.activeElement));
            removeToast(id);
            if (!hadFocus) return;
            window.requestAnimationFrame(() => {
                const buttons = region ? Array.from(region.querySelectorAll<HTMLButtonElement>('.vibe-toast-close')) : [];
                if (buttons.length > 0) {
                    buttons[Math.min(Math.max(0, idx), buttons.length - 1)]?.focus({ preventScroll: true });
                    return;
                }
                const prev = previousFocusRef.current;
                previousFocusRef.current = null;
                if (prev && prev.isConnected) {
                    prev.focus({ preventScroll: true });
                }
            });
        },
        [removeToast],
    );

    const runAction = React.useCallback(
        (id: string, action: NormalizedToastAction) => {
            if (action.disabled) return;
            const handler = action.onClick ?? (typeof action.action === 'function' ? action.action : undefined);
            try {
                handler?.({
                    id,
                    dismiss: () => dismissByUser(id),
                    update: (patch) => update(id, patch),
                });
            } catch (err) {
                console.error('Toast action failed:', err);
            }
            if (action.dismissOnClick !== false) {
                dismissByUser(id);
            }
        },
        [dismissByUser, update],
    );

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
                    className="relative w-full sm:w-100 flex flex-col items-center pointer-events-none"
                    onMouseEnter={handlePause}
                    onMouseLeave={handleResume}
                    onFocus={(event) => {
                        const related = event.relatedTarget as HTMLElement | null;
                        if (related && !event.currentTarget.contains(related)) {
                            previousFocusRef.current = related;
                        }
                        handlePause();
                    }}
                    onBlur={(event) => {
                        if (!event.currentTarget.contains(event.relatedTarget as Node | null)) {
                            handleResume();
                        }
                    }}
                >
                    {toasts.map((item, idx) => (
                        <ToastRow
                            key={item.id}
                            item={item}
                            idx={idx}
                            isTopStack={isTopStack}
                            paused={paused}
                            transform={getToastTransform(idx)}
                            providerAnimation={animation}
                            onMeasureHeight={measureToastHeight}
                            onDismissByUser={dismissByUser}
                            onAction={runAction}
                        />
                    ))}
                </div>
            </div>
        </ToastContext.Provider>
    );
}

interface ToastRowProps {
    item: ToastItem;
    idx: number;
    isTopStack: boolean;
    paused: boolean;
    transform: string;
    providerAnimation: ToastAnimation;
    onMeasureHeight: (id: string, height: number) => void;
    onDismissByUser: (id: string) => void;
    onAction: (id: string, action: NormalizedToastAction) => void;
}

function ToastRow({
    item,
    idx,
    isTopStack,
    paused,
    transform,
    providerAnimation,
    onMeasureHeight,
    onDismissByUser,
    onAction,
}: ToastRowProps) {
    const rowRef = React.useRef<HTMLDivElement | null>(null);
    const transformRef = React.useRef(transform);
    transformRef.current = transform;

    React.useLayoutEffect(() => {
        const el = rowRef.current;
        const effectiveAnim = item.animation ?? providerAnimation;
        if (!el || !canAnimateElement(effectiveAnim)) return;

        const settleTransform = () => {
            if (el.isConnected) {
                el.style.transform = transformRef.current;
            }
        };

        const presetMap: Record<string, string> = {
            bounce: 'popIn',
            pop: 'popIn',
            shake: 'shake',
            pulse: 'pulse',
            wobble: 'wiggle',
        };
        if (typeof effectiveAnim === 'string' && effectiveAnim in presetMap) {
            const ctrl = presetManagedMotion(presetMap[effectiveAnim], el, {
                keepTransform: true,
                onSettled: settleTransform,
            });
            return () => ctrl?.stop?.();
        }

        const ctrl = playManagedMotion(
            el,
            { opacity: [0.001, 1], y: [isTopStack ? -14 : 14, 0], scale: [0.95, 1] },
            { ...VibeMotion.SPRING.popover, keepTransform: true, onSettled: settleTransform },
        );
        return () => ctrl?.stop?.();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [item.id]);

    React.useLayoutEffect(() => {
        const el = rowRef.current;
        if (!el) return;
        onMeasureHeight(item.id, el.offsetHeight);
        if (typeof ResizeObserver === 'undefined') return;
        const ro = new ResizeObserver(() => {
            onMeasureHeight(item.id, el.offsetHeight);
        });
        ro.observe(el);
        return () => ro.disconnect();
    }, [item.id, item.message, item.title, item.progress, item.actions.length, onMeasureHeight]);

    return (
        <div
            ref={rowRef}
            role="status"
            aria-live="polite"
            aria-atomic="true"
            onKeyDown={(event) => {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    event.stopPropagation();
                    onDismissByUser(item.id);
                }
            }}
            style={{
                transform,
                zIndex: 50 - idx,
                opacity: idx > 2 && !paused ? 0 : 1,
                transitionProperty: 'transform, opacity',
                transitionDuration: '250ms',
            }}
            className={cn(
                'vibe-toast absolute left-0 right-0 p-4 backdrop-blur-md pointer-events-auto flex gap-3.5 overflow-hidden',
                resolveToastAnimClass(item.animation ?? providerAnimation),
                TYPE_CLASSES[item.type] ?? TYPE_CLASSES.info,
                item.title || item.actions.length > 0 ? 'items-start' : 'items-center',
                isTopStack ? 'top-0 origin-top' : 'bottom-0 origin-bottom',
            )}
        >
            <div
                className={cn(
                    'vibe-toast-icon shrink-0 size-9 rounded-xl flex items-center justify-center ring-1 ring-inset ring-current/15',
                    ICON_CLASSES[item.type] ?? ICON_CLASSES.info,
                    (item.title || item.actions.length > 0) && 'mt-0.5',
                )}
            >
                {item.icon ?? <ToastGlyph type={item.type} />}
            </div>

            <div className="flex-1 flex flex-col min-w-0">
                {item.title ? (
                    <div className="flex items-center justify-between gap-2 min-w-0">
                        <h4 className="text-sm font-semibold leading-snug text-foreground truncate">
                            {item.title}
                        </h4>
                        {typeof item.progress === 'number' ? (
                            <span className="text-[11px] font-medium tabular-nums text-muted-foreground shrink-0">
                                {item.progress}%
                            </span>
                        ) : null}
                    </div>
                ) : null}
                <div className={cn('flex items-start justify-between gap-2 min-w-0', item.title && 'mt-1')}>
                    <p
                        className={cn(
                            'leading-relaxed line-clamp-3 min-w-0 flex-1',
                            item.title ? 'text-[13px] text-muted-foreground' : 'text-sm font-medium text-foreground',
                        )}
                    >
                        {item.message}
                    </p>
                    {!item.title && typeof item.progress === 'number' ? (
                        <span className="text-[11px] font-medium tabular-nums text-muted-foreground shrink-0 mt-0.5">
                            {item.progress}%
                        </span>
                    ) : null}
                </div>
                {item.progress !== null ? (
                    <progress
                        className={cn('vibe-toast-progress', PROGRESS_CLASSES[item.type])}
                        max={100}
                        value={typeof item.progress === 'number' ? item.progress : undefined}
                        aria-label={item.progressLabel ?? item.title ?? item.message ?? 'Loading'}
                    />
                ) : null}
                {item.actions.length > 0 ? (
                    <div className="vibe-toast-actions">
                        {item.actions.map((act, bi) => {
                            const actionClasses = cn(
                                TOAST_ACTION_BASE,
                                TOAST_ACTION_VARIANTS[act.variant] ?? TOAST_ACTION_VARIANTS.secondary,
                                act.className,
                            );
                            if (isSafeToastHref(act.href)) {
                                return (
                                    <a
                                        key={bi}
                                        href={act.href}
                                        target={act.target}
                                        rel={act.target === '_blank' ? 'noopener noreferrer' : undefined}
                                        className={actionClasses}
                                        onClick={() => onAction(item.id, act)}
                                    >
                                        {act.icon}
                                        {act.label}
                                    </a>
                                );
                            }
                            return (
                                <button
                                    key={bi}
                                    type="button"
                                    disabled={act.disabled}
                                    className={actionClasses}
                                    onClick={() => onAction(item.id, act)}
                                >
                                    {act.icon}
                                    {act.label}
                                </button>
                            );
                        })}
                    </div>
                ) : null}
            </div>

            {item.dismissible ? (
                <button
                    type="button"
                    onClick={() => onDismissByUser(item.id)}
                    aria-label="Close"
                    className="vibe-toast-close shrink-0 min-w-6 min-h-6 inline-flex items-center justify-center text-muted-foreground/60 hover:text-foreground p-1 -mr-1 rounded-lg hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <svg className="size-3.5" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" aria-hidden="true">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 5L5 19M19 19L5 5" />
                    </svg>
                </button>
            ) : null}
        </div>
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
