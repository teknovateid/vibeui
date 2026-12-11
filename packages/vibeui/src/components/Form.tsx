import * as React from 'react';
import { cn } from '../lib/cn';

export type InertiaErrorsMap = Record<string, string | string[] | undefined>;

interface FormContextValue {
    errors: InertiaErrorsMap;
    processing: boolean;
    isDirty: boolean;
    hasErrors: boolean;
    clearErrors?: () => void;
}

const FormErrorsContext = React.createContext<FormContextValue>({
    errors: {},
    processing: false,
    isDirty: false,
    hasErrors: false,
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

export interface VibeFormProps extends React.FormHTMLAttributes<HTMLFormElement> {
    errors?: InertiaErrorsMap;
    processing?: boolean;
    isDirty?: boolean;
    preventUnsaved?: boolean;
    autoSubmit?: boolean;
    clearErrors?: () => void;
    onSubmit?: (event: React.FormEvent<HTMLFormElement>) => void;
}

export function VibeForm({
    errors = {},
    processing = false,
    isDirty = false,
    preventUnsaved = false,
    autoSubmit = true,
    clearErrors,
    onSubmit,
    className,
    children,
    ...props
}: VibeFormProps) {
    const submittingRef = React.useRef(false);

    React.useEffect(() => {
        if (!processing) {
            submittingRef.current = false;
        }
    }, [processing]);

    React.useEffect(() => {
        if (!preventUnsaved || !isDirty || typeof window === 'undefined') return;
        const onBeforeUnload = (event: BeforeUnloadEvent) => {
            if (submittingRef.current || processing) return;
            event.preventDefault();
            event.returnValue = '';
        };
        window.addEventListener('beforeunload', onBeforeUnload);
        return () => window.removeEventListener('beforeunload', onBeforeUnload);
    }, [isDirty, preventUnsaved, processing]);

    const hasErrors = React.useMemo(
        () =>
            Object.values(errors).some((v) =>
                Array.isArray(v) ? v.length > 0 : typeof v === 'string' && v.length > 0,
            ),
        [errors],
    );

    const ctxValue = React.useMemo<FormContextValue>(
        () => ({ errors, processing, isDirty, hasErrors, clearErrors }),
        [clearErrors, errors, hasErrors, isDirty, processing],
    );

    return (
        <FormErrorsContext.Provider value={ctxValue}>
            <form
                onSubmit={(event) => {
                    if (processing) {
                        event.preventDefault();
                        return;
                    }
                    submittingRef.current = true;
                    onSubmit?.(event);
                }}
                onKeyDown={(event) => {
                    props.onKeyDown?.(event);
                    if (
                        !autoSubmit &&
                        event.key === 'Enter' &&
                        (event.target as HTMLElement)?.tagName === 'INPUT'
                    ) {
                        event.preventDefault();
                    }
                }}
                aria-busy={processing || undefined}
                className={cn('vibe-form', className)}
                {...props}
            >
                {children}
            </form>
        </FormErrorsContext.Provider>
    );
}

export interface FormSectionProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
}

export function FormSection({ title, description, className, children, ...props }: FormSectionProps) {
    return (
        <div className={cn('grid grid-cols-1 md:grid-cols-3 gap-5 py-5 border-b border-border/70 last:border-b-0', className)} {...props}>
            {(title || description) ? (
                <div className="space-y-1">
                    {title ? <h3 className="text-sm font-semibold text-foreground">{title}</h3> : null}
                    {description ? <p className="text-xs text-muted-foreground leading-relaxed">{description}</p> : null}
                </div>
            ) : null}
            <div className="md:col-span-2 space-y-4">{children}</div>
        </div>
    );
}

export function FormActions({ className, ...props }: React.HTMLAttributes<HTMLDivElement>) {
    return (
        <div className={cn('flex flex-wrap items-center justify-end gap-2.5 pt-2', className)} {...props} />
    );
}
