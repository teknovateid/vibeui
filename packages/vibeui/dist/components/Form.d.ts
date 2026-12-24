import * as React from 'react';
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
export declare function normalizeInertiaError(errors: InertiaErrorsMap | undefined, field: string): string | undefined;
export declare function useFormErrors(): InertiaErrorsMap;
export declare function useFormStatus(): FormContextValue;
export declare function useFieldError(field: string): string | undefined;
export interface UseVibeFormDraftOptions<TValues extends Record<string, unknown>> {
    id?: string;
    enabled?: boolean;
    storageType?: 'session' | 'local';
    expireHours?: number;
    values?: TValues;
    onRestore?: (restored: Partial<TValues>) => void;
}
export declare function useVibeFormDraft<TValues extends Record<string, unknown>>({ id, enabled, storageType, expireHours, values, onRestore, }: UseVibeFormDraftOptions<TValues>): {
    clearDraft: () => void;
};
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
    beforeRequest?: (ctx: {
        form: HTMLFormElement;
        formData: FormData;
        init: RequestInit;
    }) => RequestInit | void | boolean;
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
export declare const VibeForm: React.ForwardRefExoticComponent<VibeFormProps & React.RefAttributes<HTMLFormElement>>;
export interface FormSectionProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
}
export declare const FormSection: React.ForwardRefExoticComponent<FormSectionProps & React.RefAttributes<HTMLDivElement>>;
export declare const FormActions: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export {};
