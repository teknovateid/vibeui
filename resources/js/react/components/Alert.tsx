import * as React from 'react';
import { getVibeConfig } from '../config';
import { cn } from '../lib/cn';
import {
    canAnimateElement,
    hasWaapiSupport,
    playManagedMotion,
    presetManagedMotion,
    VibeMotion,
} from '../lib/motion';
import {
    playAudioFeedback,
    preloadAudioFeedback,
    resolveAudioFeedback,
    type VibeSoundSetting,
} from '../lib/sound';
import { Button } from './Button';
import { CardAlert, type CardAlertAppearance, type CardAlertSize } from './Card';
import { useDialogController } from '../hooks/useDialogController';
import {
    AlertContext,
    type AlertActionConfig,
    type AlertAlign,
    type AlertAnimation,
    type AlertBlur,
    type AlertContextValue,
    type AlertOptions,
    type AlertPosition,
    type AlertType,
} from '../lib/alert-context';

export {
    useOptionalVibeAlert,
    useVibeAlert,
    type AlertActionConfig,
    type AlertAlign,
    type AlertAnimation,
    type AlertBlur,
    type AlertContextValue,
    type AlertOptions,
    type AlertPosition,
    type AlertType,
} from '../lib/alert-context';

function normalizeAlertTone(type: AlertType | string | undefined): 'success' | 'error' | 'warning' | 'info' {
    if (type === 'error' || type === 'confirm' || type === 'danger' || type === 'destructive') {
        return 'error';
    }
    if (type === 'success' || type === 'warning') {
        return type;
    }
    return 'info';
}

const ALERT_ICON_COLORS: Record<AlertType, string> = {
    success: 'text-success',
    error: 'text-destructive',
    danger: 'text-destructive',
    destructive: 'text-destructive',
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

const NON_BLOCKING_POSITIONS: Record<AlertPosition, string> = {
    center: 'items-center justify-center p-4 sm:p-6',
    'top-right': 'items-start justify-end pt-4 sm:pt-6 pr-4 sm:pr-6',
    'top-left': 'items-start justify-start pt-4 sm:pt-6 pl-4 sm:pl-6',
    'bottom-right': 'items-end justify-end pb-4 sm:pb-6 pr-4 sm:pr-6',
    'bottom-left': 'items-end justify-start pb-4 sm:pb-6 pl-4 sm:pl-6',
    'top-center': 'items-start justify-center pt-4 sm:pt-6',
    'bottom-center': 'items-end justify-center pb-4 sm:pb-6',
};

const BACKDROP_BLUR_CLASSES: Record<string, string> = {
    xs: 'backdrop:backdrop-blur-xs',
    sm: 'backdrop:backdrop-blur-sm',
    md: 'backdrop:backdrop-blur-md',
    lg: 'backdrop:backdrop-blur-lg',
    xl: 'backdrop:backdrop-blur-xl',
    '2xl': 'backdrop:backdrop-blur-2xl',
    '3xl': 'backdrop:backdrop-blur-3xl',
};

const PERSIST_STORAGE_KEY = 'vibe-alert';

function isBlurActive(blur: AlertBlur | undefined): boolean {
    return blur !== false && blur !== 'none' && blur !== undefined;
}

function resolveBackdropClasses(blur: AlertBlur | undefined, blocking: boolean): string {
    if (!blocking) return 'backdrop:bg-transparent backdrop:backdrop-blur-none';
    if (!isBlurActive(blur)) return 'backdrop:bg-black/40 backdrop:backdrop-blur-none';
    if (blur === true || blur === 'sm') return 'backdrop:bg-black/40 backdrop:backdrop-blur-sm';
    return cn('backdrop:bg-black/40', BACKDROP_BLUR_CLASSES[String(blur)] ?? 'backdrop:backdrop-blur-sm');
}

function resolveAnimationClass(animation: AlertAnimation | undefined, _type: AlertType): string {
    if (!animation || animation === ('none' as AlertAnimation)) return '';
    if (animation === true || animation === 'auto' || animation === 'fade-up') {
        return 'animate-vibe-fade-up';
    }
    if (animation === 'shake') return 'animate-vibe-shake';
    if (animation === 'pop' || animation === 'bounce') return 'animate-vibe-pop';
    if (animation === 'pulse') return 'animate-vibe-pulse';
    if (animation === 'wobble') return 'animate-vibe-wobble';
    return '';
}

function getAlertStorage(persist: AlertOptions['persist']): Storage | null {
    if (typeof window === 'undefined') return null;
    try {
        return persist === 'session' ? window.sessionStorage : window.localStorage;
    } catch {
        return null;
    }
}

function savePersistedAlert(item: AlertOptions, status: 'open' | 'closed'): void {
    const storage = getAlertStorage(item.persist);
    const persistId =
        typeof item.persist === 'string' && item.persist !== 'local' && item.persist !== 'session'
            ? item.persist
            : item.id;
    if (!storage || !persistId) return;
    try {
        const raw = storage.getItem(PERSIST_STORAGE_KEY);
        const list = raw ? (JSON.parse(raw) as Array<{ id: string; status: string; payload: AlertOptions }>) : [];
        const entries = Array.isArray(list) ? list : [];
        const cleanPayload: AlertOptions = {
            id: item.id,
            type: item.type,
            title: item.title,
            message: item.message,
            confirmText: item.confirmText,
            cancelText: item.cancelText,
            showCancel: item.showCancel,
            dismissible: item.dismissible,
            closeOnOutside: item.closeOnOutside,
            blocking: item.blocking,
            blur: item.blur,
            animation: item.animation,
            position: item.position,
            align: item.align,
            buttonLayout: item.buttonLayout,
            timeout: item.timeout,
            ambient: item.ambient,
            persist: item.persist,
        };
        const idx = entries.findIndex((e) => e?.id === persistId);
        const nextEntry = { id: persistId, status, payload: cleanPayload };
        if (idx >= 0) entries[idx] = nextEntry;
        else entries.push(nextEntry);
        storage.setItem(PERSIST_STORAGE_KEY, JSON.stringify(entries));
    } catch {
        // Ignore storage write blocks
    }
}

/** Clears persisted open/dismissed React alert state matching Blade `vibeAlert.reset(id?)`. */
export function resetVibeAlert(id?: string): void {
    if (typeof window === 'undefined') return;
    for (const storage of [window.localStorage, window.sessionStorage]) {
        try {
            if (!id) {
                storage.removeItem(PERSIST_STORAGE_KEY);
                continue;
            }
            const raw = storage.getItem(PERSIST_STORAGE_KEY);
            if (!raw) continue;
            const parsed = JSON.parse(raw) as unknown;
            if (Array.isArray(parsed)) {
                const filtered = parsed.filter((entry) => entry?.id !== id);
                storage.setItem(PERSIST_STORAGE_KEY, JSON.stringify(filtered));
            }
        } catch {
            // Ignore storage access errors
        }
    }
}

function AlertIcon({ type }: { type: AlertType }) {
    if (type === 'success') {
        return (
            <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                <circle cx="12" cy="12" r="10" />
                <path strokeLinecap="round" strokeLinejoin="round" d="M8.5 12.5L10.5 14.5L15.5 9.5" />
            </svg>
        );
    }
    if (type === 'error' || type === 'danger' || type === 'destructive') {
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
                <line x1="12" y1="8.5" x2="12" y2="13.25" strokeLinecap="round" />
                <circle cx="12" cy="16.75" r="1.15" fill="currentColor" stroke="none" />
            </svg>
        );
    }
    return (
        <svg className="size-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="7.5" x2="12" y2="12.75" strokeLinecap="round" />
            <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
        </svg>
    );
}

interface QueuedAlertItem extends AlertOptions {
    queueId: string;
    onConfirmAction?: () => void;
    onCancelAction?: () => void;
    resolve: (confirmed: boolean) => void;
}

export interface AlertProviderProps {
    position?: AlertPosition;
    align?: AlertAlign;
    timeout?: number | false;
    sound?: VibeSoundSetting;
    blur?: AlertBlur;
    ambient?: boolean;
    closeOnOutside?: boolean;
    persist?: boolean;
    animation?: AlertAnimation;
    children: React.ReactNode;
}

export function AlertProvider({
    position = getVibeConfig().alert.position,
    align = 'center',
    timeout = false,
    sound = getVibeConfig().sounds.alert,
    blur = getVibeConfig().alert.blur,
    ambient = getVibeConfig().alert.ambient,
    closeOnOutside,
    persist = false,
    animation = 'auto',
    children,
}: AlertProviderProps) {
    const [queue, setQueue] = React.useState<QueuedAlertItem[]>([]);
    const queueRef = React.useRef<QueuedAlertItem[]>([]);
    const current = queue[0] ?? null;
    const isOpen = current !== null;

    const commitQueue = React.useCallback((updater: (prev: QueuedAlertItem[]) => QueuedAlertItem[]) => {
        const next = updater(queueRef.current);
        queueRef.current = next;
        setQueue(next);
        return next;
    }, []);

    // Preserves outgoing alert type/title/icon/halo while CSS dialog exit fades out (0.38s),
    // preventing a transient flash back to default blue 'info' / 'Notice'.
    const [closingAlert, setClosingAlert] = React.useState<QueuedAlertItem | null>(null);
    const clearClosingTimerRef = React.useRef<number | null>(null);

    React.useLayoutEffect(() => {
        if (current) {
            if (clearClosingTimerRef.current !== null) {
                window.clearTimeout(clearClosingTimerRef.current);
                clearClosingTimerRef.current = null;
            }
            setClosingAlert(current);
        } else if (closingAlert) {
            clearClosingTimerRef.current = window.setTimeout(() => {
                clearClosingTimerRef.current = null;
                setClosingAlert(null);
            }, 420);
        }
        return () => {
            if (clearClosingTimerRef.current !== null) {
                window.clearTimeout(clearClosingTimerRef.current);
                clearClosingTimerRef.current = null;
            }
        };
    }, [current, closingAlert]);

    const timerRef = React.useRef<number | null>(null);
    const remainingRef = React.useRef<number>(0);
    const startedAtRef = React.useRef<number>(0);
    const nonBlockingRef = React.useRef<HTMLDivElement | null>(null);
    const cardMotionRef = React.useRef<HTMLDivElement | null>(null);

    const settleItem = React.useCallback((target: QueuedAlertItem | null, result: boolean) => {
        if (target?.persist) {
            savePersistedAlert(target, 'closed');
        }
        if (result) target?.onConfirmAction?.();
        else target?.onCancelAction?.();
        target?.resolve(result);
    }, []);

    const settleCurrent = React.useCallback(
        (result: boolean) => {
            if (timerRef.current !== null) {
                window.clearTimeout(timerRef.current);
                timerRef.current = null;
            }
            const head = queueRef.current[0] ?? null;
            if (!head) return;
            commitQueue((prev) => prev.slice(1));
            settleItem(head, result);
        },
        [commitQueue, settleItem],
    );

    const closeById = React.useCallback(
        (id?: string) => {
            if (!id || id === '*') {
                if (timerRef.current !== null) {
                    window.clearTimeout(timerRef.current);
                    timerRef.current = null;
                }
                const items = queueRef.current;
                if (items.length === 0) return;
                commitQueue(() => []);
                items.forEach((item) => settleItem(item, false));
                return;
            }
            const prev = queueRef.current;
            const target = prev.find((item) => item.id === id || item.queueId === id);
            if (!target) return;
            if (prev[0] === target && timerRef.current !== null) {
                window.clearTimeout(timerRef.current);
                timerRef.current = null;
            }
            commitQueue((list) => list.filter((item) => item !== target));
            settleItem(target, false);
        },
        [commitQueue, settleItem],
    );

    const closeAll = React.useCallback(() => closeById('*'), [closeById]);

    const buildQueueItem = React.useCallback(
        (options: AlertOptions | string, resolve: (confirmed: boolean) => void): QueuedAlertItem => {
            const normalized: AlertOptions =
                typeof options === 'string' ? { message: options, type: 'info' } : options;
            const resolvedConfirm =
                typeof normalized.confirmButton === 'object' ? normalized.confirmButton : undefined;
            const resolvedClose =
                typeof normalized.closeButton === 'object' ? normalized.closeButton : undefined;
            const type = normalized.type ?? 'info';

            const confirmLabel =
                typeof normalized.confirmButton === 'string'
                    ? normalized.confirmButton
                    : resolvedConfirm?.text ?? normalized.primaryAction ?? normalized.confirmText ?? (type === 'confirm' ? 'Confirm' : 'OK');

            const cancelLabel =
                typeof normalized.closeButton === 'string'
                    ? normalized.closeButton
                    : resolvedClose?.text ?? normalized.secondaryAction ?? normalized.cancelText ?? 'Cancel';

            return {
                ...normalized,
                queueId: normalized.id ?? `alert-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`,
                type,
                confirmText: confirmLabel,
                cancelText: cancelLabel,
                confirmVariant:
                    normalized.confirmVariant ??
                    (resolvedConfirm?.variant === 'destructive' ? 'destructive' : undefined),
                showCancel:
                    normalized.showCancel ??
                    (type === 'confirm' ||
                        normalized.closeButton !== undefined ||
                        normalized.secondaryAction !== undefined ||
                        normalized.secondaryCallback !== undefined),
                dismissible:
                    normalized.closeOnOutside ??
                    normalized.dismissible ??
                    (type === 'confirm' ? false : closeOnOutside ?? true),
                onConfirmAction: resolvedConfirm?.action ?? normalized.primaryCallback,
                onCancelAction: resolvedClose?.action ?? normalized.secondaryCallback,
                resolve,
            };
        },
        [closeOnOutside],
    );

    const show = React.useCallback(
        (options: AlertOptions | string): Promise<boolean> => {
            return new Promise<boolean>((resolve) => {
                const item = buildQueueItem(options, resolve);
                const shouldPersist = item.persist !== undefined ? Boolean(item.persist && item.persist !== 'none') : Boolean(persist && item.id);
                if (shouldPersist && item.persist === undefined) {
                    item.persist = true;
                }
                if (item.persist) {
                    savePersistedAlert(item, 'open');
                }
                commitQueue((prev) => [...prev, item]);
            });
        },
        [buildQueueItem, commitQueue, persist],
    );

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

    const success = React.useCallback(
        (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) =>
            show({ ...opts, type: 'success', title, message }),
        [show],
    );
    const error = React.useCallback(
        (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) =>
            show({ ...opts, type: 'error', title, message }),
        [show],
    );
    const warning = React.useCallback(
        (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) =>
            show({ ...opts, type: 'warning', title, message }),
        [show],
    );
    const info = React.useCallback(
        (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) =>
            show({ ...opts, type: 'info', title, message }),
        [show],
    );

    // Rehydrate persisted open alerts cleanly on mount.
    React.useEffect(() => {
        if (typeof window === 'undefined') return;
        const hydrated: QueuedAlertItem[] = [];
        for (const storage of [window.localStorage, window.sessionStorage]) {
            try {
                const raw = storage.getItem(PERSIST_STORAGE_KEY);
                if (!raw) continue;
                const parsed = JSON.parse(raw) as Array<{ id?: string; status?: string; payload?: AlertOptions }>;
                if (!Array.isArray(parsed)) continue;
                parsed.forEach((entry) => {
                    if (entry?.status === 'open' && entry.payload) {
                        hydrated.push(buildQueueItem(entry.payload, () => {}));
                    }
                });
            } catch {
                // Ignore invalid storage entries
            }
        }
        if (hydrated.length > 0) {
            commitQueue((prev) => (prev.length === 0 ? hydrated : prev));
        }
    }, [buildQueueItem, commitQueue]);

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

    // Use rendered snapshot while dialog fades out so color/icon/title never flash back to 'info'.
    const displayAlert = current ?? closingAlert;
    const displayType: AlertType = displayAlert?.type ?? 'info';
    const displayBlur = displayAlert?.blur !== undefined ? displayAlert.blur : blur;
    const displayBlurActive = isBlurActive(displayBlur);
    const displayBlocking =
        displayAlert?.blocking !== undefined
            ? displayAlert.blocking
            : displayType === 'confirm' || displayBlurActive;
    const isModalOpen = isOpen && displayBlocking;
    const isNonBlockingOpen = isOpen && !displayBlocking;

    const dismissible = displayAlert?.dismissible ?? true;
    const escapeDismissible = displayType === 'confirm' ? true : dismissible;
    const effectiveAlertAnim = displayAlert?.animation ?? animation;
    const shouldWaapiEntry = Boolean(
        effectiveAlertAnim &&
            effectiveAlertAnim !== ('none' as AlertAnimation) &&
            effectiveAlertAnim !== 'pulse' &&
            canAnimateElement(effectiveAlertAnim) &&
            hasWaapiSupport(),
    );
    const isManagedMotion =
        shouldWaapiEntry || !effectiveAlertAnim || effectiveAlertAnim === ('none' as AlertAnimation);

    const { dialogRef, popping, entranceSettled, dialogEventProps } = useDialogController({
        open: isModalOpen,
        onOpenChange: (nextOpen) => {
            if (!nextOpen) settleCurrent(false);
        },
        dismissible,
        escapeDismissible,
        shouldUseManagedMotion: isManagedMotion,
        onPop: (dialog) => {
            if (!canAnimateElement(effectiveAlertAnim)) return;
            playManagedMotion(dialog, { scale: [1, 1.028, 0.992, 1] }, { duration: 0.28, ease: 'outExpo', keepManagedClass: true });
        },
    });
    const [cardEntranceSettled, setCardEntranceSettled] = React.useState(false);

    React.useLayoutEffect(() => {
        setCardEntranceSettled(false);
    }, [activeQueueId]);

    React.useEffect(() => {
        if (!isModalOpen || !activeQueueId) return;
        const dialog = dialogRef.current;
        if (!dialog || !dialog.open) return;
        const target =
            dialog.querySelector<HTMLElement>('[autofocus]') ??
            dialog.querySelector<HTMLElement>('.vibe-alert[tabindex="-1"]');
        target?.focus({ preventScroll: true });
    }, [activeQueueId, dialogRef, isModalOpen]);

    React.useEffect(() => {
        const el = nonBlockingRef.current as (HTMLDivElement & { showPopover?: () => void; hidePopover?: () => void }) | null;
        if (!el) return;
        if (isNonBlockingOpen && Object.hasOwn(HTMLElement.prototype, 'popover')) {
            if (el.getAttribute('popover') !== 'manual') {
                el.setAttribute('popover', 'manual');
            }
            try {
                if (!el.matches(':popover-open')) {
                    el.showPopover?.();
                }
            } catch {
                // Fallback safely when detached
            }
        } else if (!isNonBlockingOpen && typeof el.hidePopover === 'function') {
            try {
                if (el.matches(':popover-open')) {
                    el.hidePopover();
                }
            } catch {
                // Ignore
            }
        }
    }, [isNonBlockingOpen]);

    React.useEffect(() => {
        if (!isNonBlockingOpen) return;
        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape' && escapeDismissible) {
                event.preventDefault();
                settleCurrent(false);
            } else if (event.key === 'Enter' && !event.defaultPrevented) {
                const target = event.target as HTMLElement | null;
                if (!target?.closest('button, a, input, textarea, select, [contenteditable="true"]')) {
                    event.preventDefault();
                    settleCurrent(true);
                }
            }
        };
        document.addEventListener('keydown', onKeyDown);
        return () => document.removeEventListener('keydown', onKeyDown);
    }, [escapeDismissible, isNonBlockingOpen, settleCurrent]);

    const titleId = React.useId();
    const descId = React.useId();
    const effectivePosition = displayAlert?.position ?? position;
    const effectiveAlign = displayAlert?.align ?? align;
    const effectiveAmbient = (displayAlert?.ambient ?? ambient) && displayBlurActive;
    const ambientTone = normalizeAlertTone(displayType);
    const animClass = resolveAnimationClass(displayAlert?.animation ?? animation, displayType);
    const nonBlockingAnimClass =
        animClass || (displayAlert?.animation === false || animation === false ? '' : 'animate-vibe-fade-up');
    const confirmIsDestructive =
        displayAlert?.destructive === true ||
        displayAlert?.confirmVariant === 'destructive' ||
        displayType === 'error' ||
        displayType === 'danger' ||
        displayType === 'destructive';

    const alignBodyClasses =
        effectiveAlign === 'start'
            ? 'text-left items-start'
            : effectiveAlign === 'end'
              ? 'text-right items-end'
              : 'text-center items-center';

    const resolvedConfirmBtn = typeof displayAlert?.confirmButton === 'object' ? displayAlert.confirmButton : undefined;
    const resolvedCloseBtn = typeof displayAlert?.closeButton === 'object' ? displayAlert.closeButton : undefined;

    const isCol = displayAlert?.buttonLayout === 'col';
    const isRow = displayAlert?.buttonLayout === 'row';
    const isStretch = isCol || isRow || (!displayAlert?.buttonLayout && effectiveAlign === 'center');
    const closeHasTransparent = Boolean(resolvedCloseBtn?.className?.includes('bg-transparent'));
    const resolvedConfirmVariant =
        resolvedConfirmBtn?.variant ?? (confirmIsDestructive ? 'destructive' : 'primary');

    const showBlockingCardAnimation =
        !isNonBlockingOpen &&
        !popping &&
        Boolean(animClass) &&
        (effectiveAlertAnim === 'pulse' || (!shouldWaapiEntry && !entranceSettled && !cardEntranceSettled));

    React.useLayoutEffect(() => {
        const target = cardMotionRef.current;
        if (!current || !shouldWaapiEntry) {
            target?.classList.remove('vibe-motion-managed');
            return;
        }
        if (!target || !canAnimateElement(effectiveAlertAnim)) return;
        const isAlertDanger =
            current.type === 'error' ||
            current.type === 'danger' ||
            current.type === 'destructive' ||
            current.type === 'confirm';
        if (effectiveAlertAnim === 'auto' || effectiveAlertAnim === true) {
            const ctrl = isAlertDanger
                ? playManagedMotion(
                      target,
                      { scale: [0.94, 1], x: [0, -5, 5, -3, 3, 0], opacity: [0.001, 1] },
                      { duration: 0.42, ease: 'outExpo', keepManagedClass: true, onSettled: () => setCardEntranceSettled(true) },
                  )
                : playManagedMotion(
                      target,
                      { opacity: [0.001, 1], scale: [0.95, 1], y: [8, 0] },
                      { ...VibeMotion.SPRING.popover, keepManagedClass: true, onSettled: () => setCardEntranceSettled(true) },
                  );
            return () => ctrl?.stop?.();
        }
        if (effectiveAlertAnim === 'fade-up') {
            const ctrl = playManagedMotion(
                target,
                { opacity: [0.001, 1], y: [10, 0] },
                { duration: 0.24, ease: 'outExpo', keepManagedClass: true, onSettled: () => setCardEntranceSettled(true) },
            );
            return () => ctrl?.stop?.();
        }
        if (effectiveAlertAnim && effectiveAlertAnim !== 'pulse') {
            const presetName = effectiveAlertAnim === 'pop' ? 'popIn' : effectiveAlertAnim;
            const ctrl = presetManagedMotion(presetName, target, {
                keepManagedClass: true,
                onSettled: () => setCardEntranceSettled(true),
            });
            return () => ctrl?.stop?.();
        }
        return undefined;
    }, [current?.queueId, effectiveAlertAnim, shouldWaapiEntry]);

    const alertCard = (
        <div
            ref={cardMotionRef}
            onAnimationEnd={(event) => {
                if (event.target === event.currentTarget && event.animationName !== 'vibe-dismiss-pop') {
                    setCardEntranceSettled(true);
                }
            }}
            className={cn('relative w-full isolate', showBlockingCardAnimation && animClass)}
        >
            {effectiveAmbient && displayAlert ? (
                <div
                    aria-hidden="true"
                    className={cn('vibe-alert-ambient-halo pointer-events-none', `vibe-alert-${ambientTone}`)}
                />
            ) : null}

            <div
                tabIndex={-1}
                className={cn(
                    'vibe-alert relative z-10 w-full bg-card text-card-foreground select-none flex flex-col overflow-hidden border border-border pointer-events-auto focus:outline-none focus-visible:outline-none',
                    `vibe-alert-${ambientTone}`,
                    effectiveAmbient && (effectivePosition === 'center' ? 'vibe-alert-ambient' : 'vibe-alert-ambient-subtle'),
                    !displayBlurActive && 'shadow-2xl',
                )}
            >
                <div className={cn('p-5 sm:p-6 flex flex-col', alignBodyClasses)}>
                    <div className={cn('inline-flex items-center justify-center mb-3.5 shrink-0 [&>svg]:size-9', ALERT_ICON_COLORS[displayType] ?? 'text-info')}>
                        {displayAlert?.icon ?? <AlertIcon type={displayType} />}
                    </div>
                    <h3 id={titleId} className="text-lg font-bold text-foreground tracking-tight">
                        {displayAlert?.title ??
                            (displayType === 'error' || displayType === 'danger' || displayType === 'destructive'
                                ? 'Error'
                                : displayType === 'success'
                                  ? 'Success'
                                  : displayType === 'warning'
                                    ? 'Warning'
                                    : displayType === 'confirm'
                                      ? 'Are you sure?'
                                      : 'Notice')}
                    </h3>
                    <p id={descId} className="mt-1.5 text-sm text-muted-foreground leading-relaxed">
                        {displayAlert?.message ?? ''}
                    </p>
                </div>

                <div
                    className={cn(
                        'px-5 pb-5 sm:px-6 sm:pb-6 flex w-full',
                        isCol
                            ? 'flex-col-reverse gap-2.5'
                            : isRow || (!displayAlert?.buttonLayout && effectiveAlign === 'center')
                              ? 'flex-row gap-2.5 sm:gap-3'
                              : 'justify-end gap-2.5 sm:gap-3',
                    )}
                >
                    {displayAlert?.showCancel ? (
                        <Button
                            variant="secondary"
                            size="md"
                            autoFocus={confirmIsDestructive}
                            className={cn(
                                'vibe-alert-cancel',
                                closeHasTransparent && 'bg-transparent! border-transparent! shadow-none!',
                                isCol && closeHasTransparent
                                    ? 'w-full h-10 text-sm font-medium text-muted-foreground'
                                    : isCol
                                      ? 'w-full h-12! text-sm sm:text-base font-semibold'
                                      : 'h-9 px-4 text-sm font-medium',
                                isStretch && 'flex-1',
                                resolvedCloseBtn?.className,
                            )}
                            onClick={() => settleCurrent(false)}
                        >
                            {displayAlert.cancelText ?? 'Cancel'}
                        </Button>
                    ) : null}
                    <Button
                        variant={resolvedConfirmVariant}
                        size="md"
                        className={cn(
                            'vibe-alert-confirm',
                            isCol ? 'w-full h-12! text-sm sm:text-base font-semibold' : 'h-9 px-4 text-sm font-medium',
                            isStretch && 'flex-1',
                            resolvedConfirmBtn?.className,
                        )}
                        onClick={() => settleCurrent(true)}
                    >
                        {displayAlert?.confirmText ?? 'OK'}
                    </Button>
                </div>
            </div>
        </div>
    );

    return (
        <AlertContext.Provider
            value={{
                alert: show,
                confirm,
                success,
                error,
                warning,
                info,
                close: closeById,
                closeAll,
                reset: resetVibeAlert,
            }}
        >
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
                onTransitionEnd={(event) => {
                    if (event.target === dialogRef.current && !isOpen) {
                        if (clearClosingTimerRef.current !== null) {
                            window.clearTimeout(clearClosingTimerRef.current);
                            clearClosingTimerRef.current = null;
                        }
                        setClosingAlert(null);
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
                    resolveBackdropClasses(displayBlur, displayBlocking),
                    ALERT_DIALOG_POSITIONS[effectivePosition] ?? ALERT_DIALOG_POSITIONS.center,
                    popping && (!canAnimateElement(effectiveAlertAnim) || !hasWaapiSupport()) && 'animate-vibe-dismiss-pop',
                )}
            >
                {displayBlocking ? alertCard : null}
            </dialog>

            {isNonBlockingOpen ? (
                <div
                    ref={nonBlockingRef}
                    role="alertdialog"
                    aria-modal="false"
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
                    className={cn(
                        'fixed inset-0 z-100 m-0 w-auto h-auto max-w-none max-h-none bg-transparent border-0 p-0 flex pointer-events-none',
                        NON_BLOCKING_POSITIONS[effectivePosition] ?? NON_BLOCKING_POSITIONS['top-right'],
                    )}
                >
                    <div className={cn('w-[calc(100%-2rem)] max-w-88 sm:max-w-md pointer-events-auto', !shouldWaapiEntry && nonBlockingAnimClass)}>
                        {alertCard}
                    </div>
                </div>
            ) : null}
        </AlertContext.Provider>
    );
}

export interface AlertBannerProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: Exclude<AlertType, 'confirm' | 'danger' | 'destructive'> | 'danger' | 'destructive';
    appearance?: CardAlertAppearance;
    size?: CardAlertSize;
    title?: string;
}

export const AlertBanner = React.forwardRef<HTMLDivElement, AlertBannerProps>(function AlertBanner(
    {
        variant = 'info',
        appearance = 'accent-left',
        size = 'md',
        title,
        className,
        children,
        ...rest
    },
    ref,
) {
    const mappedVariant =
        variant === 'error' || variant === 'danger' || variant === 'destructive' ? 'destructive' : variant;
    return (
        <CardAlert
            ref={ref}
            variant={mappedVariant}
            appearance={appearance}
            size={size}
            title={title}
            className={className}
            {...rest}
        >
            {children}
        </CardAlert>
    );
});

AlertBanner.displayName = 'AlertBanner';
