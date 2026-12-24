import * as React from 'react';
import { type VibeSoundSetting } from '../lib/sound';
export type ToastType = 'success' | 'error' | 'danger' | 'destructive' | 'warning' | 'info' | 'loading';
export type ToastPosition = 'top-right' | 'top-left' | 'bottom-right' | 'bottom-left' | 'top-center' | 'bottom-center';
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
    promise: <T>(promiseOrFn: Promise<T> | ((handle: ToastPromiseHandle) => Promise<T>), messages: ToastPromiseMessages<T>) => Promise<T>;
    dismiss: (id?: string) => void;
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
export declare function ToastProvider({ position, timeout, max, dedupMs, compact, sound, animation, children, }: ToastProviderProps): React.JSX.Element;
export declare function useVibeToast(): ToastContextValue;
export declare function useOptionalVibeToast(): ToastContextValue | null;
export interface InertiaFlashPayload {
    toast_success?: string | null;
    toast_error?: string | null;
    toast_warning?: string | null;
    toast_info?: string | null;
}
export declare function useInertiaFlashToast(flash?: InertiaFlashPayload | null): void;
export {};
