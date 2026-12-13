import * as React from 'react';
import type { VibeSoundSetting } from './sound';

export type AlertType = 'info' | 'success' | 'warning' | 'error' | 'danger' | 'destructive' | 'confirm';
export type AlertPosition =
    | 'center'
    | 'top-right'
    | 'top-left'
    | 'bottom-right'
    | 'bottom-left'
    | 'top-center'
    | 'bottom-center';
export type AlertAlign = 'start' | 'center' | 'end';
export type AlertBlur = boolean | 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | '3xl' | 'none';
export type AlertAnimation = boolean | 'auto' | 'fade-up' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble';

export interface AlertActionConfig {
    text?: string;
    action?: () => void;
    variant?: 'primary' | 'destructive' | 'secondary';
    className?: string;
}

export interface AlertOptions {
    id?: string;
    type?: AlertType;
    title?: string;
    message: string;
    icon?: React.ReactNode;
    confirmText?: string;
    cancelText?: string;
    confirmButton?: string | AlertActionConfig;
    closeButton?: string | AlertActionConfig;
    primaryAction?: string;
    primaryCallback?: () => void;
    secondaryAction?: string;
    secondaryCallback?: () => void;
    confirmVariant?: 'primary' | 'destructive';
    destructive?: boolean;
    showCancel?: boolean;
    dismissible?: boolean;
    closeOnOutside?: boolean;
    blocking?: boolean;
    blur?: AlertBlur;
    animation?: AlertAnimation;
    position?: AlertPosition;
    align?: AlertAlign;
    buttonLayout?: 'row' | 'col';
    timeout?: number | false;
    sound?: VibeSoundSetting;
    ambient?: boolean;
    persist?: boolean | 'local' | 'session' | string;
}

export interface AlertContextValue {
    alert: (options: AlertOptions | string) => Promise<boolean>;
    confirm: (options: Omit<AlertOptions, 'type'> | string) => Promise<boolean>;
    success: (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) => Promise<boolean>;
    error: (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) => Promise<boolean>;
    warning: (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) => Promise<boolean>;
    info: (message: string, title?: string, opts?: Omit<AlertOptions, 'type' | 'message' | 'title'>) => Promise<boolean>;
    close: (id?: string) => void;
    closeAll: () => void;
    reset: (id?: string) => void;
}

export const AlertContext = React.createContext<AlertContextValue | null>(null);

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
