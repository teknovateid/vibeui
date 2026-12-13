import * as React from 'react';
import { cn } from '../lib/cn';
import { useOptionalVibeAlert } from '../lib/alert-context';
import { useOptionalVibeToast } from './Toast';

export type InertiaErrorsMap = Record<string, string | string[] | undefined>;
export type FormStatusMode = false | true | 'toast' | 'alert';

export interface FormConfirmConfig {
    title?: string;
    message?: string;
    confirmText?: string;
    cancelText?: string;
    destructive?: boolean;
}

interface FormContextValue {
    errors: InertiaErrorsMap;
    processing: boolean;
    isDirty: boolean;
    hasErrors: boolean;
    clearErrors?: () => void;
    clearDraft: () => void;
}

const FormErrorsContext = React.createContext<FormContextValue>({
    errors: {},
    processing: false,
    isDirty: false,
    hasErrors: false,
    clearDraft: () => {},
});

function toDotKey(field: string): string {
    return field
        .replace(/\[([^\]]*)\]/g, '.$1')
        .replace(/^\.+|\.+$/g, '');
}

export function normalizeInertiaError(
    errors: InertiaErrorsMap | undefined,
    field: string,
): string | undefined {
    if (!errors || !field) return undefined;
    const raw = errors[field] ?? errors[toDotKey(field)];
    if (Array.isArray(raw)) return raw[0];
    return typeof raw === 'string' && raw.length > 0 ? raw : undefined;
}

export function useFormErrors(): InertiaErrorsMap {
    return React.useContext(FormErrorsContext).errors;
}

export function useFormStatus(): FormContextValue {
    return React.useContext(FormErrorsContext);
}

export function useFieldError(field: string): string | undefined {
    const { errors } = React.useContext(FormErrorsContext);
    return normalizeInertiaError(errors, field);
}

export interface UseVibeFormDraftOptions<TValues extends Record<string, unknown>> {
    id?: string;
    enabled?: boolean;
    storageType?: 'session' | 'local';
    expireHours?: number;
    values?: TValues;
    onRestore?: (restored: Partial<TValues>) => void;
}

function getDraftStorage(storageType: 'session' | 'local'): Storage | null {
    if (typeof window === 'undefined') return null;
    try {
        return storageType === 'local' ? window.localStorage : window.sessionStorage;
    } catch {
        return null;
    }
}

export function useVibeFormDraft<TValues extends Record<string, unknown>>({
    id,
    enabled = true,
    storageType = 'session',
    expireHours = 24,
    values,
    onRestore,
}: UseVibeFormDraftOptions<TValues>) {
    const key = id ? `vibe-form:${id}` : null;
    const restoredRef = React.useRef(false);

    const clearDraft = React.useCallback(() => {
        if (!key) return;
        const storage = getDraftStorage(storageType);
        try {
            storage?.removeItem(key);
        } catch {
            // ignore storage errors
        }
    }, [key, storageType]);

    React.useEffect(() => {
        if (!enabled || !key || restoredRef.current) return;
        restoredRef.current = true;
        const storage = getDraftStorage(storageType);
        if (!storage) return;
        try {
            const raw = storage.getItem(key);
            if (!raw) return;
            const parsed = JSON.parse(raw) as { savedAt?: number; data?: Partial<TValues> };
            if (!parsed || typeof parsed !== 'object' || !parsed.data) return;
            const maxAgeMs = expireHours * 60 * 60 * 1000;
            if (typeof parsed.savedAt === 'number' && maxAgeMs > 0 && Date.now() - parsed.savedAt > maxAgeMs) {
                storage.removeItem(key);
                return;
            }
            onRestore?.(parsed.data);
        } catch {
            // ignore corrupt draft payloads
        }
    }, [enabled, expireHours, key, onRestore, storageType]);

    React.useEffect(() => {
        if (!enabled || !key || values === undefined) return;
        const storage = getDraftStorage(storageType);
        if (!storage) return;
        const timer = window.setTimeout(() => {
            try {
                storage.setItem(key, JSON.stringify({ savedAt: Date.now(), data: values }));
            } catch {
                // ignore quota errors
            }
        }, 150);
        return () => window.clearTimeout(timer);
    }, [enabled, key, storageType, values]);

    return { clearDraft };
}

export interface VibeFormProps extends Omit<React.FormHTMLAttributes<HTMLFormElement>, 'onSubmit' | 'onError'> {
    errors?: InertiaErrorsMap;
    processing?: boolean;
    isDirty?: boolean;
    preventUnsaved?: boolean;
    autoSubmit?: boolean | 'auto';
    saveToStorage?: boolean;
    storageType?: 'session' | 'local';
    expireHours?: number;
    ajax?: boolean;
    headers?: HeadersInit;
    params?: Record<string, string | number | boolean | null | undefined>;
    credentials?: RequestCredentials;
    beforeRequest?: (ctx: { form: HTMLFormElement; formData: FormData; init: RequestInit }) => RequestInit | void | boolean;
    requestInit?: RequestInit;
    status?: FormStatusMode;
    statusMessages?: {
        success?: string;
        error?: string;
        validationError?: string;
    };
    confirmSubmit?: boolean | FormConfirmConfig;
    delay?: number;
    redirectTo?: string;
    clearErrors?: () => void;
    onSuccess?: (data: unknown, response: Response) => void;
    onError?: (error: unknown) => void;
    onSubmit?: (event: React.FormEvent<HTMLFormElement>) => void;
}

export const VibeForm = React.forwardRef<HTMLFormElement, VibeFormProps>(function VibeForm(
    {
        id,
        errors = {},
        processing = false,
        isDirty = false,
        preventUnsaved = false,
        autoSubmit = 'auto',
        saveToStorage = false,
        storageType = 'session',
        expireHours = 24,
        ajax = false,
        headers,
        params,
        credentials,
        beforeRequest,
        requestInit,
        status = false,
        statusMessages,
        confirmSubmit = false,
        delay,
        redirectTo,
        clearErrors,
        onSuccess,
        onError,
        onSubmit,
        action,
        method = 'POST',
        className,
        children,
        ...props
    },
    ref,
) {
    const formRef = React.useRef<HTMLFormElement | null>(null);
    const setFormRefs = React.useCallback(
        (node: HTMLFormElement | null) => {
            formRef.current = node;
            if (typeof ref === 'function') ref(node);
            else if (ref) ref.current = node;
        },
        [ref],
    );
    const submittingRef = React.useRef(false);
    const [ajaxProcessing, setAjaxProcessing] = React.useState(false);
    const [serverErrors, setServerErrors] = React.useState<InertiaErrorsMap>({});
    const vibeToast = useOptionalVibeToast();
    const vibeAlert = useOptionalVibeAlert();

    const effectiveProcessing = processing || ajaxProcessing;
    const draftKey = saveToStorage && id ? `vibe-form:${id}` : null;

    const mergedErrors = React.useMemo<InertiaErrorsMap>(
        () => ({ ...serverErrors, ...errors }),
        [errors, serverErrors],
    );

    const clearDraft = React.useCallback(() => {
        if (!draftKey) return;
        try {
            getDraftStorage(storageType)?.removeItem(draftKey);
        } catch {
            // ignore
        }
    }, [draftKey, storageType]);

    React.useEffect(() => {
        if (!effectiveProcessing) {
            submittingRef.current = false;
        }
    }, [effectiveProcessing]);

    // Restore HTML form field drafts cleanly when saveToStorage + id are enabled
    React.useEffect(() => {
        if (!draftKey || !formRef.current || typeof window === 'undefined') return;
        const storage = getDraftStorage(storageType);
        if (!storage) return;
        try {
            const raw = storage.getItem(draftKey);
            if (!raw) return;
            const parsed = JSON.parse(raw) as { savedAt?: number; data?: Record<string, string | string[] | boolean> };
            const maxAgeMs = expireHours * 60 * 60 * 1000;
            if (typeof parsed.savedAt === 'number' && maxAgeMs > 0 && Date.now() - parsed.savedAt > maxAgeMs) {
                storage.removeItem(draftKey);
                return;
            }
            if (!parsed.data) return;
            const form = formRef.current;
            for (const [fieldName, savedVal] of Object.entries(parsed.data)) {
                const elements = Array.from(form.elements).filter(
                    (el): el is HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement =>
                        el instanceof HTMLElement && 'name' in el && (el as HTMLInputElement).name === fieldName,
                );
                for (const el of elements) {
                    const inputType = el instanceof HTMLInputElement ? el.type.toLowerCase() : '';
                    if (inputType === 'password' || inputType === 'file' || inputType === 'hidden') continue;
                    if (el instanceof HTMLInputElement && (inputType === 'checkbox' || inputType === 'radio')) {
                        if (Array.isArray(savedVal)) {
                            el.checked = savedVal.includes(el.value);
                        } else if (typeof savedVal === 'boolean') {
                            el.checked = savedVal;
                        } else {
                            el.checked = el.value === String(savedVal);
                        }
                    } else if (savedVal !== undefined && !Array.isArray(savedVal)) {
                        el.value = String(savedVal);
                    }
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        } catch {
            // ignore restore errors
        }
    }, [draftKey, expireHours, storageType]);

    React.useEffect(() => {
        if (!preventUnsaved || !isDirty || typeof window === 'undefined') return;
        const onBeforeUnload = (event: BeforeUnloadEvent) => {
            if (submittingRef.current || effectiveProcessing) return;
            event.preventDefault();
            event.returnValue = '';
        };
        window.addEventListener('beforeunload', onBeforeUnload);
        return () => window.removeEventListener('beforeunload', onBeforeUnload);
    }, [effectiveProcessing, isDirty, preventUnsaved]);

    const saveDraftFromDom = React.useCallback(() => {
        if (!draftKey || !formRef.current) return;
        const storage = getDraftStorage(storageType);
        if (!storage) return;
        const data: Record<string, string | string[] | boolean> = {};
        const form = formRef.current;
        for (const el of Array.from(form.elements)) {
            if (!(el instanceof HTMLInputElement || el instanceof HTMLSelectElement || el instanceof HTMLTextAreaElement)) {
                continue;
            }
            const fieldName = el.name;
            if (!fieldName || fieldName === '_token' || fieldName === '_method') continue;
            const inputType = el instanceof HTMLInputElement ? el.type.toLowerCase() : '';
            if (inputType === 'password' || inputType === 'file' || inputType === 'hidden') continue;
            if (el instanceof HTMLInputElement && inputType === 'checkbox') {
                if (fieldName.endsWith('[]')) {
                    const list = Array.isArray(data[fieldName]) ? (data[fieldName] as string[]) : [];
                    if (el.checked) list.push(el.value);
                    data[fieldName] = list;
                } else {
                    data[fieldName] = el.checked;
                }
            } else if (el instanceof HTMLInputElement && inputType === 'radio') {
                if (el.checked) data[fieldName] = el.value;
            } else {
                data[fieldName] = el.value;
            }
        }
        try {
            storage.setItem(draftKey, JSON.stringify({ savedAt: Date.now(), data }));
        } catch {
            // ignore quota errors
        }
    }, [draftKey, storageType]);

    const notifyStatus = React.useCallback(
        (kind: 'success' | 'error', message: string) => {
            if (!status) return;
            if (status === 'alert' && vibeAlert) {
                void (kind === 'success' ? vibeAlert.success(message) : vibeAlert.error(message));
            } else if (vibeToast) {
                if (kind === 'success') vibeToast.success(message);
                else vibeToast.error(message);
            }
        },
        [status, vibeAlert, vibeToast],
    );

    const hasErrors = React.useMemo(
        () =>
            Object.values(mergedErrors).some((v) =>
                Array.isArray(v) ? v.length > 0 : typeof v === 'string' && v.length > 0,
            ),
        [mergedErrors],
    );

    const ctxClearErrors = React.useCallback(() => {
        setServerErrors({});
        clearErrors?.();
    }, [clearErrors]);

    const ctxValue = React.useMemo<FormContextValue>(
        () => ({
            errors: mergedErrors,
            processing: effectiveProcessing,
            isDirty,
            hasErrors,
            clearErrors: ctxClearErrors,
            clearDraft,
        }),
        [clearDraft, ctxClearErrors, effectiveProcessing, hasErrors, isDirty, mergedErrors],
    );

    const handleFormSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
        if (effectiveProcessing) {
            event.preventDefault();
            return;
        }

        if (confirmSubmit) {
            event.preventDefault();
            const cfg = typeof confirmSubmit === 'object' ? confirmSubmit : {};
            const title = cfg.title ?? 'Confirm submission';
            const message = cfg.message ?? 'Are you sure you want to submit this form?';
            let confirmed = true;
            if (vibeAlert) {
                confirmed = await vibeAlert.confirm({
                    title,
                    message,
                    confirmText: cfg.confirmText ?? 'Continue',
                    cancelText: cfg.cancelText ?? 'Cancel',
                    destructive: cfg.destructive ?? false,
                });
            } else if (typeof window !== 'undefined' && typeof window.confirm === 'function') {
                confirmed = window.confirm(`${title}\n${message}`);
            }
            if (!confirmed) return;
        }

        submittingRef.current = true;
        onSubmit?.(event);

        if (event.defaultPrevented && !ajax) {
            return;
        }

        if (!ajax) {
            return;
        }

        event.preventDefault();
        const form = formRef.current;
        if (!form) return;

        setServerErrors({});
        setAjaxProcessing(true);

        try {
            const formData = new FormData(form);
            const rawMethod = (method || 'POST').toUpperCase();
            let targetUrl: string =
                typeof action === 'string' && action.length > 0
                    ? action
                    : typeof window !== 'undefined'
                      ? window.location.href
                      : '/';

            if (params && Object.keys(params).length > 0) {
                const search = new URLSearchParams();
                for (const [k, v] of Object.entries(params)) {
                    if (v !== undefined && v !== null) search.set(k, String(v));
                }
                const glue = targetUrl.includes('?') ? '&' : '?';
                targetUrl = `${targetUrl}${glue}${search.toString()}`;
            }

            const mergedHeaders = new Headers(headers);
            if (!mergedHeaders.has('Accept')) mergedHeaders.set('Accept', 'application/json');
            if (typeof document !== 'undefined' && !mergedHeaders.has('X-CSRF-TOKEN')) {
                const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
                if (csrfToken) mergedHeaders.set('X-CSRF-TOKEN', csrfToken);
            }

            let init: RequestInit = {
                method: rawMethod,
                headers: mergedHeaders,
                credentials,
                ...requestInit,
            };
            if (rawMethod === 'GET' || rawMethod === 'HEAD') {
                const query = new URLSearchParams();
                formData.forEach((v, k) => {
                    if (typeof v === 'string') query.append(k, v);
                });
                const qs = query.toString();
                if (qs) {
                    targetUrl = `${targetUrl}${targetUrl.includes('?') ? '&' : '?'}${qs}`;
                }
            } else {
                init.body = formData;
            }

            if (beforeRequest) {
                const maybe = beforeRequest({ form, formData, init });
                if (maybe === false) {
                    setAjaxProcessing(false);
                    return;
                }
                if (maybe && typeof maybe === 'object') {
                    init = maybe;
                }
            }

            const response = await fetch(targetUrl, init);
            const contentType = response.headers?.get?.('content-type') ?? '';
            const payload = contentType.includes('application/json')
                ? await response.json().catch(() => null)
                : await response.text().catch(() => null);

            if (!response.ok) {
                const jsonPayload = payload as { errors?: InertiaErrorsMap; message?: string } | null;
                if (response.status === 422 && jsonPayload?.errors) {
                    setServerErrors(jsonPayload.errors);
                    if (typeof window !== 'undefined') {
                        window.requestAnimationFrame(() => {
                            formRef.current?.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus();
                        });
                    }
                }
                const errMessage =
                    jsonPayload?.message ??
                    statusMessages?.error ??
                    (response.status === 422
                        ? (statusMessages?.validationError ?? 'Please check the highlighted fields.')
                        : `Request failed (${response.status}).`);
                notifyStatus('error', errMessage);
                onError?.(Object.assign(new Error(errMessage), { response, payload }));
                return;
            }

            clearDraft();
            const jsonSuccess = (payload as { message?: string; redirect?: string } | null);
            const okMsg = jsonSuccess?.message ?? statusMessages?.success ?? 'Changes saved successfully.';
            notifyStatus('success', okMsg);

            const redirectTarget = redirectTo ?? jsonSuccess?.redirect;
            const resolvedDelay = delay ?? (status && (onSuccess || redirectTarget) ? 900 : 0);

            if (resolvedDelay > 0) {
                window.setTimeout(() => {
                    onSuccess?.(payload, response);
                    if (redirectTarget && typeof window !== 'undefined') {
                        window.location.assign(redirectTarget);
                    }
                }, resolvedDelay);
            } else {
                onSuccess?.(payload, response);
                if (redirectTarget && typeof window !== 'undefined') {
                    window.location.assign(redirectTarget);
                }
            }
        } catch (err) {
            const errMessage = err instanceof Error ? err.message : (statusMessages?.error ?? 'Network request failed.');
            notifyStatus('error', errMessage);
            onError?.(err);
        } finally {
            setAjaxProcessing(false);
        }
    };

    return (
        <FormErrorsContext.Provider value={ctxValue}>
            <form
                ref={setFormRefs}
                id={id}
                action={action}
                method={method}
                onInput={(event) => {
                    props.onInput?.(event);
                    saveDraftFromDom();
                }}
                onChange={(event) => {
                    props.onChange?.(event);
                    saveDraftFromDom();
                }}
                onSubmit={(event) => {
                    void handleFormSubmit(event);
                }}
                onKeyDown={(event) => {
                    props.onKeyDown?.(event);
                    if (
                        autoSubmit === false &&
                        event.key === 'Enter' &&
                        !event.nativeEvent.isComposing &&
                        event.target instanceof HTMLInputElement &&
                        !['submit', 'button', 'reset', 'checkbox', 'radio'].includes(event.target.type.toLowerCase())
                    ) {
                        event.preventDefault();
                    }
                }}
                aria-busy={effectiveProcessing || undefined}
                className={cn('vibe-form', className)}
                {...props}
            >
                {children}
            </form>
        </FormErrorsContext.Provider>
    );
});

export interface FormSectionProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
}

export const FormSection = React.forwardRef<HTMLDivElement, FormSectionProps>(function FormSection(
    { title, description, className, children, ...props },
    ref,
) {
    return (
        <div ref={ref} className={cn('grid grid-cols-1 md:grid-cols-3 gap-5 py-5 border-b border-border/70 last:border-b-0', className)} {...props}>
            {(title || description) ? (
                <div className="space-y-1">
                    {title ? <h3 className="text-sm font-semibold text-foreground">{title}</h3> : null}
                    {description ? <p className="text-xs text-muted-foreground leading-relaxed">{description}</p> : null}
                </div>
            ) : null}
            <div className="md:col-span-2 space-y-4">{children}</div>
        </div>
    );
});

export const FormActions = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(function FormActions(
    { className, ...props },
    ref,
) {
    return (
        <div ref={ref} className={cn('flex flex-wrap items-center justify-end gap-2.5 pt-2', className)} {...props} />
    );
});
