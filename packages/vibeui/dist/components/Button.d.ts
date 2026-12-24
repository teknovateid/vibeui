import { type AnchorHTMLAttributes, type ButtonHTMLAttributes, type HTMLAttributes, type ReactNode, type Ref } from 'react';
export type ButtonVariant = 'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'surface' | 'destructive' | 'danger' | 'success' | 'warning' | 'info' | 'link' | 'tab' | 'plain' | 'unstyled';
export type ButtonSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl' | 'icon-xs' | 'icon-sm' | 'icon-md' | 'icon-lg' | 'icon-xl' | 'icon-2xl' | '10' | 'icon-10' | '12' | 'icon-12' | 'auto' | 'none';
export type ButtonAnimation = false | 'pulse' | 'shake' | 'pop' | 'bounce' | 'wobble';
export interface ButtonProps extends ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: ButtonVariant;
    size?: ButtonSize;
    loading?: boolean | string;
    pulse?: boolean;
    animation?: ButtonAnimation;
    href?: string;
    target?: string;
    rel?: string;
    download?: string | boolean;
    ref?: Ref<HTMLButtonElement | HTMLAnchorElement>;
    renderAnchor?: (props: AnchorHTMLAttributes<HTMLAnchorElement> & {
        children: ReactNode;
    }) => ReactNode;
}
export declare function Button({ variant, size, loading, pulse, animation, disabled, href, target, rel, download, type, className, children, ref, renderAnchor, ...rest }: ButtonProps): import("react").JSX.Element;
export type ButtonGroupOrientation = 'horizontal' | 'vertical';
export type ButtonGroupVariant = 'default' | 'outline' | 'ghost' | 'transparent' | 'surface' | 'attached' | 'plain' | 'unstyled';
export type ButtonGroupSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export interface ButtonGroupProps extends HTMLAttributes<HTMLDivElement> {
    orientation?: ButtonGroupOrientation;
    attached?: boolean;
    segmented?: boolean;
    variant?: ButtonGroupVariant;
    size?: ButtonGroupSize;
    ref?: Ref<HTMLDivElement>;
}
export declare function ButtonGroup({ orientation, attached, segmented, variant, size, className, children, ref, ...rest }: ButtonGroupProps): import("react").JSX.Element;
export interface ButtonActionProps extends Omit<ButtonProps, 'children'> {
    children?: ReactNode;
    iconSizeClass?: string;
    url?: string;
    method?: string;
    headers?: HeadersInit;
    params?: Record<string, string | number | boolean | null | undefined>;
    body?: BodyInit | Record<string, unknown> | null;
    credentials?: RequestCredentials;
    beforeRequest?: (init: RequestInit, url: string) => RequestInit | void | Promise<RequestInit | void>;
    stopPropagation?: boolean;
    onLoad?: () => void | Promise<void>;
    onSuccess?: (data: unknown, response: Response) => void;
    onError?: (error: unknown) => void;
}
export declare function ButtonShow({ variant, size, title, url, method, headers, params, body, credentials, beforeRequest, stopPropagation, onLoad, onSuccess, onError, onClick, loading, disabled, className, children, ...rest }: ButtonActionProps): import("react").JSX.Element;
export declare function ButtonEdit({ variant, size, title, url, method, headers, params, body, credentials, beforeRequest, stopPropagation, onLoad, onSuccess, onError, onClick, loading, disabled, className, children, ...rest }: ButtonActionProps): import("react").JSX.Element;
export interface ButtonDeleteProps extends ButtonActionProps {
    confirm?: boolean;
    confirmTitle?: string;
    confirmMessage?: string;
    message?: string;
    confirmText?: string;
    cancelText?: string;
    destructive?: boolean;
    method?: 'DELETE' | 'POST' | 'PUT' | 'PATCH';
    onConfirm?: () => void | Promise<void>;
}
export declare function ButtonDelete({ variant, size, title, confirm, confirmTitle, confirmMessage, message, confirmText, cancelText, destructive, url, method, headers, params, body, credentials, beforeRequest, stopPropagation, onConfirm, onSuccess, onError, onClick, loading, disabled, className, children, ...rest }: ButtonDeleteProps): import("react").JSX.Element;
