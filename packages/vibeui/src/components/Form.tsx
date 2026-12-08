import * as React from 'react';
import { cn } from '../lib/cn';

export type InertiaErrorsMap = Record<string, string | string[] | undefined>;

interface FormErrorsContextValue {
    errors: InertiaErrorsMap;
}

const FormErrorsContext = React.createContext<FormErrorsContextValue>({ errors: {} });

export function normalizeInertiaError(
    errors: InertiaErrorsMap | undefined,
    field: string,
): string | undefined {
    const raw = errors?.[field];
    if (Array.isArray(raw)) return raw[0];
    return typeof raw === 'string' && raw.length > 0 ? raw : undefined;
}

export function useFormErrors(): InertiaErrorsMap {
    return React.useContext(FormErrorsContext).errors;
}

export function useFieldError(field: string): string | undefined {
    const errors = useFormErrors();
    return normalizeInertiaError(errors, field);
}

export interface VibeFormProps extends React.FormHTMLAttributes<HTMLFormElement> {
    errors?: InertiaErrorsMap;
    processing?: boolean;
    onSubmit?: (event: React.FormEvent<HTMLFormElement>) => void;
}

export function VibeForm({
    errors = {},
    processing = false,
    onSubmit,
    className,
    children,
    ...props
}: VibeFormProps) {
    return (
        <FormErrorsContext.Provider value={{ errors }}>
            <form
                onSubmit={(event) => {
                    if (processing) {
                        event.preventDefault();
                        return;
                    }
                    onSubmit?.(event);
                }}
                aria-busy={processing || undefined}
                className={cn('vibe-form space-y-5', className)}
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
