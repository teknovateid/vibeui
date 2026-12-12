import { type AnchorHTMLAttributes, type ButtonHTMLAttributes, type HTMLAttributes, type ReactNode, type Ref, useEffect, useRef, useState } from 'react';
import { cn } from '../lib/cn';
import { useOptionalVibeAlert } from '../lib/alert-context';

export type ButtonVariant =
    | 'default'
    | 'primary'
    | 'secondary'
    | 'outline'
    | 'ghost'
    | 'surface'
    | 'destructive'
    | 'danger'
    | 'success'
    | 'warning'
    | 'info'
    | 'link'
    | 'tab'
    | 'plain'
    | 'unstyled';

export type ButtonSize =
    | 'xs'
    | 'sm'
    | 'md'
    | 'lg'
    | 'xl'
    | 'icon-xs'
    | 'icon-sm'
    | 'icon-md'
    | 'icon-lg'
    | 'icon-xl'
    | 'icon-2xl'
    | '10'
    | 'icon-10'
    | '12'
    | 'icon-12'
    | 'auto'
    | 'none';

export type ButtonAnimation = false | 'pulse' | 'shake' | 'pop' | 'bounce' | 'wobble';

const VARIANT_CLASSES: Record<ButtonVariant, string> = {
    default: 'border border-border bg-card text-card-foreground shadow-2xs hover:bg-muted hover:text-foreground',
    primary: 'bg-primary text-primary-foreground shadow-xs hover:bg-primary/90',
    secondary: 'bg-secondary text-secondary-foreground shadow-2xs hover:bg-secondary/80',
    outline: 'border border-input bg-background text-foreground shadow-2xs hover:bg-muted hover:text-foreground',
    ghost: 'text-foreground hover:bg-muted hover:text-foreground active:bg-muted/80',
    surface: 'bg-card border border-border/80 text-card-foreground shadow-2xs hover:bg-muted/60',
    destructive: 'bg-destructive text-destructive-foreground shadow-xs hover:bg-destructive/90 focus-visible:ring-destructive',
    danger: 'bg-destructive text-destructive-foreground shadow-xs hover:bg-destructive/90 focus-visible:ring-destructive',
    success: 'bg-success text-success-foreground shadow-xs hover:bg-success/90 focus-visible:ring-success',
    warning: 'bg-warning text-warning-foreground shadow-xs hover:bg-warning/90 focus-visible:ring-warning',
    info: 'bg-info text-info-foreground shadow-xs hover:bg-info/90 focus-visible:ring-info',
    link: 'vibe-button-link text-primary underline-offset-4 hover:underline p-0 h-auto font-medium shadow-none active:scale-100',
    tab: '',
    plain: '',
    unstyled: '',
};

const SIZE_CLASSES: Record<ButtonSize, string> = {
    xs: 'h-7 px-2.5 text-xs rounded-md gap-1',
    sm: 'h-8 px-3 text-xs rounded-md gap-1.5',
    md: 'h-9 px-3.5 text-sm rounded-lg gap-2',
    lg: 'h-10 px-4 text-sm rounded-lg gap-2',
    xl: 'h-11 px-5 text-base rounded-xl gap-2.5',
    'icon-xs': 'size-7 p-0 rounded-md',
    'icon-sm': 'size-8 p-0 rounded-md',
    'icon-md': 'size-9 p-0 rounded-lg',
    'icon-lg': 'size-10 p-0 rounded-lg',
    'icon-xl': 'size-11 p-0 rounded-xl',
    'icon-2xl': 'size-12 p-0 rounded-xl',
    '10': 'size-10 p-0 rounded-lg',
    'icon-10': 'size-10 p-0 rounded-lg',
    '12': 'size-12 p-0 rounded-xl',
    'icon-12': 'size-12 p-0 rounded-xl',
    auto: 'h-auto py-2 px-3 text-sm gap-2 rounded-lg',
    none: '',
};

const FLEX_COL_SIZE_CLASSES: Partial<Record<ButtonSize, string>> = {
    xs: 'h-auto py-1 px-2.5 text-xs gap-1 rounded-md',
    sm: 'h-auto py-1.5 px-3 text-xs gap-1.5 rounded-md',
    md: 'h-auto py-2 px-3.5 text-sm gap-2 rounded-lg',
    lg: 'h-auto py-2.5 px-4 text-sm gap-2 rounded-lg',
    xl: 'h-auto py-3 px-5 text-base gap-2.5 rounded-xl',
    auto: 'h-auto py-2 px-3 text-sm gap-1.5 rounded-lg',
    none: '',
};

const BASE_CLASSES =
    'vibe-button group/vbtn relative inline-flex items-center justify-center font-medium select-none whitespace-nowrap cursor-pointer transition-all duration-150 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:pointer-events-none disabled:opacity-50 aria-disabled:pointer-events-none aria-disabled:opacity-50 [&.is-loading]:pointer-events-none [&.is-loading]:opacity-70 [&_svg]:pointer-events-none [&_svg]:shrink-0';

const ANIMATION_CLASSES: Record<Exclude<ButtonAnimation, false>, string> = {
    pulse: 'animate-vibe-pulse',
    shake: 'animate-vibe-shake',
    pop: 'animate-vibe-pop',
    bounce: 'animate-vibe-pop',
    wobble: 'animate-vibe-wobble',
};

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
    renderAnchor?: (props: AnchorHTMLAttributes<HTMLAnchorElement> & { children: ReactNode }) => ReactNode;
}

const ANCHOR_SAFE_KEYS = new Set([
    'id',
    'title',
    'style',
    'tabIndex',
    'role',
    'onClick',
    'onFocus',
    'onBlur',
    'onMouseEnter',
    'onMouseLeave',
    'onKeyDown',
    'onKeyUp',
    'onPointerDown',
    'onPointerUp',
]);

function pickAnchorProps(
    rest: Record<string, unknown>,
    extra: { target?: string; rel?: string; download?: string | boolean },
): AnchorHTMLAttributes<HTMLAnchorElement> {
    const out: Record<string, unknown> = {};
    for (const [key, value] of Object.entries(rest)) {
        if (value === undefined) continue;
        if (ANCHOR_SAFE_KEYS.has(key) || key.startsWith('aria-') || key.startsWith('data-') || key.startsWith('vibe:')) {
            out[key] = value;
        }
    }
    if (extra.target !== undefined) out.target = extra.target;
    if (extra.rel !== undefined) out.rel = extra.rel;
    if (extra.download !== undefined) out.download = extra.download;
    return out as AnchorHTMLAttributes<HTMLAnchorElement>;
}

export function Button({
    variant = 'primary',
    size = 'md',
    loading = false,
    pulse = false,
    animation = false,
    disabled,
    href,
    target,
    rel,
    download,
    type = 'button',
    className,
    children,
    ref,
    renderAnchor,
    ...rest
}: ButtonProps) {
    const isUnstyled = variant === 'plain' || variant === 'unstyled' || variant === 'tab';
    void isUnstyled;
    const isLoading = Boolean(loading);
    const loadingText = typeof loading === 'string' && loading.trim() !== '' ? loading : null;
    const hasCustomRadius = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded(?:-[^\s]+)?(?=\s|$)/.test(className);
    const hasCustomHeight = typeof className === 'string' && /(?:^|\s)(?:h-|size-)/.test(className);
    const isFlexCol = typeof className === 'string' && (className.includes('flex-col') || className.includes('flex-column'));
    const animationClass = animation ? ANIMATION_CLASSES[animation] : pulse ? 'animate-vibe-pulse' : '';
    const resolvedSizeClass =
        variant === 'link'
            ? 'text-sm p-0'
            : isFlexCol && !hasCustomHeight && FLEX_COL_SIZE_CLASSES[size]
              ? FLEX_COL_SIZE_CLASSES[size]
              : SIZE_CLASSES[size];

    const classes = cn(
        BASE_CLASSES,
        hasCustomRadius && 'vibe-button-rounded-custom',
        VARIANT_CLASSES[variant],
        resolvedSizeClass,
        animationClass,
        isLoading && 'is-loading',
        className,
    );

    const isIcon = size.startsWith('icon-') || size === '10' || size === '12';
    const hasSlotContent = Boolean(children);
    const spinnerSize =
        size === 'xs' || size === 'icon-xs' || size === 'sm' || size === 'icon-sm'
            ? 'size-3.5'
            : size === 'lg' || size === 'icon-lg'
              ? 'size-4.5'
              : size === 'xl' || size === 'icon-xl' || size === '10' || size === 'icon-10'
                ? 'size-5'
                : size === '12' || size === 'icon-12' || size === 'icon-2xl'
                  ? 'size-6'
                  : 'size-4';
    const spinnerMargin = !isIcon && hasSlotContent && !loadingText ? '-ml-0.5 mr-1.5' : '';
    const spinnerEl = (
        <svg
            className={cn('animate-spin shrink-0 text-current', spinnerSize, spinnerMargin)}
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
        >
            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
            <path
                className="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
        </svg>
    );

    const content = isLoading && loadingText ? (
        <span className="inline-flex items-center justify-center gap-1.5 leading-none">
            {spinnerEl}
            <span className="vibe-button-loading-text">{loadingText}</span>
        </span>
    ) : (
        <>
            {isLoading && spinnerEl}
            {!(isLoading && isIcon) && children}
        </>
    );

    if (href) {
        const isDisabledLink = Boolean(disabled || isLoading);
        const anchorProps = pickAnchorProps(rest as Record<string, unknown>, { target, rel, download });
        if (isDisabledLink) {
            return (
                <a
                    ref={ref as Ref<HTMLAnchorElement>}
                    {...anchorProps}
                    href={undefined}
                    role="link"
                    aria-disabled="true"
                    tabIndex={-1}
                    aria-busy={isLoading || undefined}
                    onClick={(e) => {
                        e.preventDefault();
                    }}
                    className={classes}
                >
                    {content}
                </a>
            );
        }
        if (renderAnchor) {
            return <>{renderAnchor({ ...anchorProps, href, className: classes, children: content })}</>;
        }
        return (
            <a ref={ref as Ref<HTMLAnchorElement>} {...anchorProps} href={href} className={classes}>
                {content}
            </a>
        );
    }

    return (
        <button
            ref={ref as Ref<HTMLButtonElement>}
            type={type}
            disabled={disabled || isLoading}
            aria-busy={isLoading || undefined}
            className={classes}
            {...rest}
        >
            {content}
        </button>
    );
}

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

export function ButtonGroup({
    orientation = 'horizontal',
    attached = false,
    segmented = false,
    variant = 'default',
    size,
    className,
    children,
    ref,
    ...rest
}: ButtonGroupProps) {
    const isAttached = attached || variant === 'attached';
    const isVertical = orientation === 'vertical';

    const variantHook =
        variant === 'ghost' || variant === 'transparent'
            ? 'vibe-button-group-ghost'
            : variant === 'outline'
              ? 'vibe-button-group-outline'
              : variant === 'surface'
                ? 'vibe-button-group-surface'
                : variant === 'plain' || variant === 'unstyled'
                  ? 'vibe-button-group-plain'
                  : isAttached
                    ? 'vibe-button-group-attached'
                    : 'vibe-button-group-default';

    const sizeClass = !isAttached && (size === 'md' || size === 'lg' || size === 'xl') ? `vibe-button-group-${size}` : '';

    const spacingClasses = isAttached
        ? ''
        : size === 'md'
          ? 'p-1 gap-1'
          : size === 'lg'
            ? 'p-1.5 gap-1.5'
            : size === 'xl'
              ? 'p-2 gap-2'
              : 'p-0.5 gap-0.5';

    const variantSurface =
        variant === 'ghost' || variant === 'transparent' || variant === 'attached' || variant === 'plain' || variant === 'unstyled'
            ? 'bg-transparent border-transparent shadow-none'
            : variant === 'outline'
              ? 'bg-background border border-input shadow-2xs'
              : variant === 'surface'
                ? 'bg-card border border-border/80 shadow-2xs'
                : isAttached
                  ? 'bg-transparent border-transparent shadow-none'
                  : 'bg-card border border-border shadow-2xs';

    const cornerClasses = isAttached
        ? isVertical
            ? '[&>*:not(:first-child):not(:last-child)]:rounded-none! [&>*:first-child:not(:only-child)]:rounded-b-none! [&>*:last-child:not(:only-child)]:rounded-t-none!'
            : '[&>*:not(:first-child):not(:last-child)]:rounded-none! [&>*:first-child:not(:only-child)]:rounded-e-none! [&>*:last-child:not(:only-child)]:rounded-s-none!'
        : '';

    const isPill = typeof className === 'string' && /(?:^|\s)(?:[a-z0-9-]+:)*rounded-full(?=\s|$)/.test(className);
    const pillClasses = !isPill
        ? ''
        : isVertical
          ? isAttached
              ? '[&.rounded-full>*:first-child:not(:only-child)]:rounded-t-full! [&.rounded-full>*:last-child:not(:only-child)]:rounded-b-full! [&.rounded-full>*:not(:first-child):not(:last-child)]:rounded-none!'
              : '[&.rounded-full]:rounded-full [&.rounded-full>*]:rounded-full!'
          : isAttached
            ? '[&.rounded-full>*:first-child:not(:only-child)]:rounded-s-full! [&.rounded-full>*:last-child:not(:only-child)]:rounded-e-full! [&.rounded-full>*:not(:first-child):not(:last-child)]:rounded-none!'
            : '[&.rounded-full]:rounded-full [&.rounded-full>*]:rounded-full!';

    return (
        <div
            ref={ref}
            role="group"
            className={cn(
                'vibe-button-group inline-flex items-center select-none',
                isVertical ? 'vibe-button-group-vertical' : 'vibe-button-group-horizontal',
                variantHook,
                isAttached && variantHook !== 'vibe-button-group-attached' && 'vibe-button-group-attached',
                segmented && 'vibe-button-group-segmented',
                sizeClass,
                isVertical ? (isAttached ? 'flex-col -space-y-px' : 'flex-col') : isAttached ? 'flex-row -space-x-px' : 'flex-row items-center',
                spacingClasses,
                variantSurface,
                cornerClasses,
                pillClasses,
                isAttached && '[&>*]:relative [&>*:hover]:z-10 [&>*:focus-visible]:z-20 [&>*:active]:z-20 [&>*[aria-current=page]]:z-10 [&>*.is-active]:z-10',
                className,
            )}
            {...rest}
        >
            {children}
        </div>
    );
}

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

function resolveActionRequestHeaders(headers?: HeadersInit): Headers {
    const merged = new Headers(headers);
    if (!merged.has('Accept')) merged.set('Accept', 'application/json');
    if (typeof document !== 'undefined' && !merged.has('X-CSRF-TOKEN')) {
        const csrfToken = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content;
        if (csrfToken) merged.set('X-CSRF-TOKEN', csrfToken);
    }
    return merged;
}

function appendQueryParams(url: string, params?: ButtonActionProps['params']): string {
    if (!params) return url;
    const searchParams = new URLSearchParams();
    for (const [k, v] of Object.entries(params)) {
        if (v !== undefined && v !== null) {
            searchParams.set(k, String(v));
        }
    }
    const qs = searchParams.toString();
    if (!qs) return url;
    const hashIdx = url.indexOf('#');
    const base = hashIdx === -1 ? url : url.slice(0, hashIdx);
    const hash = hashIdx === -1 ? '' : url.slice(hashIdx);
    return `${base}${base.includes('?') ? '&' : '?'}${qs}${hash}`;
}

function isPlainBodyObject(value: unknown): value is Record<string, unknown> {
    if (!value || typeof value !== 'object') return false;
    if (typeof FormData !== 'undefined' && value instanceof FormData) return false;
    if (typeof URLSearchParams !== 'undefined' && value instanceof URLSearchParams) return false;
    if (typeof Blob !== 'undefined' && value instanceof Blob) return false;
    if (value instanceof ArrayBuffer || ArrayBuffer.isView(value)) return false;
    return true;
}

async function runActionFetch(
    url: string,
    method: string,
    options: Pick<ButtonActionProps, 'headers' | 'params' | 'body' | 'credentials' | 'beforeRequest'> = {},
): Promise<{ response: Response; data: unknown }> {
    const targetUrl = appendQueryParams(url, options.params);
    const resolvedHeaders = resolveActionRequestHeaders(options.headers);
    let requestBody: BodyInit | undefined;

    if (options.body !== undefined && options.body !== null) {
        if (isPlainBodyObject(options.body)) {
            if (!resolvedHeaders.has('Content-Type')) {
                resolvedHeaders.set('Content-Type', 'application/json');
            }
            requestBody = JSON.stringify(options.body);
        } else {
            requestBody = options.body;
        }
    }

    let init: RequestInit = {
        method,
        headers: resolvedHeaders,
        ...(requestBody !== undefined ? { body: requestBody } : {}),
        ...(options.credentials !== undefined ? { credentials: options.credentials } : {}),
    };

    if (options.beforeRequest) {
        const nextInit = await options.beforeRequest(init, targetUrl);
        if (nextInit) init = nextInit;
    }

    const response = await fetch(targetUrl, init);
    const contentType = response.headers?.get?.('content-type') ?? '';
    const data = contentType.includes('application/json')
        ? await response.json().catch(() => null)
        : await response.text().catch(() => null);
    if (!response.ok) {
        throw Object.assign(new Error(`Request failed with status ${response.status}`), { response, data });
    }
    return { response, data };
}

function useAsyncActionButton(options: {
    url?: string;
    method: string;
    headers?: HeadersInit;
    params?: ButtonActionProps['params'];
    body?: ButtonActionProps['body'];
    credentials?: RequestCredentials;
    beforeRequest?: ButtonActionProps['beforeRequest'];
    onLoad?: () => void | Promise<void>;
    onSuccess?: (data: unknown, response: Response) => void;
    onError?: (error: unknown) => void;
}) {
    const [pending, setPending] = useState(false);
    const mountedRef = useRef(true);
    useEffect(() => {
        mountedRef.current = true;
        return () => {
            mountedRef.current = false;
        };
    }, []);

    const run = async () => {
        if (pending) return;
        setPending(true);
        try {
            if (options.onLoad) {
                await options.onLoad();
            }
            if (options.url) {
                const { response, data } = await runActionFetch(options.url, options.method, {
                    headers: options.headers,
                    params: options.params,
                    body: options.body,
                    credentials: options.credentials,
                    beforeRequest: options.beforeRequest,
                });
                options.onSuccess?.(data, response);
            }
        } catch (err) {
            options.onError?.(err);
        } finally {
            if (mountedRef.current) setPending(false);
        }
    };

    return { pending, run, mountedRef, setPending };
}

export function ButtonShow({
    variant = 'ghost',
    size = 'md',
    title = 'View',
    url,
    method = 'GET',
    headers,
    params,
    body,
    credentials,
    beforeRequest,
    stopPropagation = true,
    onLoad,
    onSuccess,
    onError,
    onClick,
    loading = false,
    disabled = false,
    className,
    children,
    ...rest
}: ButtonActionProps) {
    const hasContent = Boolean(children);
    const resolvedSize: ButtonSize =
        !hasContent && (['xs', 'sm', 'md', 'lg', 'xl'] as ButtonSize[]).includes(size)
            ? (`icon-${size}` as ButtonSize)
            : size;
    const iconCls =
        resolvedSize === 'icon-xs' || resolvedSize === 'icon-sm'
            ? 'size-3.5'
            : resolvedSize === 'icon-lg' ||
                resolvedSize === 'icon-xl' ||
                resolvedSize === 'icon-2xl' ||
                resolvedSize === '10' ||
                resolvedSize === 'icon-10' ||
                resolvedSize === '12' ||
                resolvedSize === 'icon-12'
              ? 'size-5'
              : 'size-4';
    const { pending, run } = useAsyncActionButton({ url, method, headers, params, body, credentials, beforeRequest, onLoad, onSuccess, onError });

    return (
        <Button
            variant={variant}
            size={resolvedSize}
            title={typeof title === 'string' ? title : undefined}
            aria-label={!hasContent && typeof title === 'string' ? title : undefined}
            loading={loading || pending}
            disabled={disabled || pending}
            onClick={(e) => {
                if (stopPropagation) e.stopPropagation();
                onClick?.(e as never);
                if (e.defaultPrevented) return;
                if (url || onLoad) {
                    void run();
                }
            }}
            className={cn('vibe-button-show', className)}
            {...rest}
        >
            {children ?? (
                <svg className={iconCls} aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                    <path d="M3.275 15.296C2.425 14.192 2 13.639 2 12c0-1.639.425-2.192 1.275-3.296C4.972 6.5 7.818 4 12 4s7.028 2.5 8.725 4.704C21.575 9.808 22 10.36 22 12c0 1.639-.425 2.192-1.275 3.296C19.028 17.5 16.182 20 12 20s-7.028-2.5-8.725-4.704Z" />
                    <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            )}
        </Button>
    );
}

export function ButtonEdit({
    variant = 'ghost',
    size = 'md',
    title = 'Edit',
    url,
    method = 'GET',
    headers,
    params,
    body,
    credentials,
    beforeRequest,
    stopPropagation = true,
    onLoad,
    onSuccess,
    onError,
    onClick,
    loading = false,
    disabled = false,
    className,
    children,
    ...rest
}: ButtonActionProps) {
    const hasContent = Boolean(children);
    const resolvedSize: ButtonSize =
        !hasContent && (['xs', 'sm', 'md', 'lg', 'xl'] as ButtonSize[]).includes(size)
            ? (`icon-${size}` as ButtonSize)
            : size;
    const iconCls =
        resolvedSize === 'icon-xs' || resolvedSize === 'icon-sm'
            ? 'size-3.5'
            : resolvedSize === 'icon-lg' ||
                resolvedSize === 'icon-xl' ||
                resolvedSize === 'icon-2xl' ||
                resolvedSize === '10' ||
                resolvedSize === 'icon-10' ||
                resolvedSize === '12' ||
                resolvedSize === 'icon-12'
              ? 'size-5'
              : 'size-4';
    const { pending, run } = useAsyncActionButton({ url, method, headers, params, body, credentials, beforeRequest, onLoad, onSuccess, onError });

    return (
        <Button
            variant={variant}
            size={resolvedSize}
            title={typeof title === 'string' ? title : undefined}
            aria-label={!hasContent && typeof title === 'string' ? title : undefined}
            loading={loading || pending}
            disabled={disabled || pending}
            onClick={(e) => {
                if (stopPropagation) e.stopPropagation();
                onClick?.(e as never);
                if (e.defaultPrevented) return;
                if (url || onLoad) {
                    void run();
                }
            }}
            className={cn('vibe-button-edit', className)}
            {...rest}
        >
            {children ?? (
                <svg className={iconCls} aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                    <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                    <path d="m15 5 4 4" />
                </svg>
            )}
        </Button>
    );
}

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

export function ButtonDelete({
    variant = 'ghost',
    size = 'md',
    title = 'Delete',
    confirm = false,
    confirmTitle = 'Delete item?',
    confirmMessage,
    message,
    confirmText = 'Delete',
    cancelText = 'Cancel',
    destructive = true,
    url,
    method = 'DELETE',
    headers,
    params,
    body,
    credentials,
    beforeRequest,
    stopPropagation = true,
    onConfirm,
    onSuccess,
    onError,
    onClick,
    loading = false,
    disabled = false,
    className,
    children,
    ...rest
}: ButtonDeleteProps) {
    const resolvedConfirmMessage = confirmMessage ?? message ?? 'This action cannot be undone.';
    const hasContent = Boolean(children);
    const resolvedSize: ButtonSize =
        !hasContent && (['xs', 'sm', 'md', 'lg', 'xl'] as ButtonSize[]).includes(size)
            ? (`icon-${size}` as ButtonSize)
            : size;
    const iconCls =
        resolvedSize === 'icon-xs' || resolvedSize === 'icon-sm'
            ? 'size-3.5'
            : resolvedSize === 'icon-lg' ||
                resolvedSize === 'icon-xl' ||
                resolvedSize === 'icon-2xl' ||
                resolvedSize === '10' ||
                resolvedSize === 'icon-10' ||
                resolvedSize === '12' ||
                resolvedSize === 'icon-12'
              ? 'size-5'
              : 'size-4';
    const vibeAlert = useOptionalVibeAlert();
    const [deleting, setDeleting] = useState(false);
    const mountedRef = useRef(true);
    useEffect(() => {
        mountedRef.current = true;
        return () => {
            mountedRef.current = false;
        };
    }, []);

    const toneClass =
        variant === 'ghost' || variant === 'default'
            ? 'text-destructive/80 hover:text-destructive hover:bg-destructive/30'
            : variant === 'outline'
              ? 'border-destructive/30 text-destructive hover:bg-destructive/10'
              : '';

    const handleDeleteClick = async (e: React.MouseEvent<HTMLButtonElement | HTMLAnchorElement>) => {
        if (stopPropagation) e.stopPropagation();
        onClick?.(e as never);
        if (e.defaultPrevented || deleting) return;
        if (!onConfirm && !url) return;

        if (confirm) {
            let confirmed = true;
            if (vibeAlert) {
                confirmed = await vibeAlert.confirm({
                    title: confirmTitle,
                    message: resolvedConfirmMessage,
                    confirmText,
                    cancelText,
                    destructive,
                });
            } else if (typeof window !== 'undefined' && typeof window.confirm === 'function') {
                confirmed = window.confirm(`${confirmTitle}\n${resolvedConfirmMessage || confirmText || cancelText}`);
            }
            if (!confirmed) return;
        }

        if (mountedRef.current) setDeleting(true);
        try {
            if (onConfirm) {
                await onConfirm();
            }
            if (url) {
                const { response, data } = await runActionFetch(url, method, { headers, params, body, credentials, beforeRequest });
                onSuccess?.(data, response);
            }
        } catch (err) {
            onError?.(err);
        } finally {
            if (mountedRef.current) setDeleting(false);
        }
    };

    return (
        <Button
            variant={variant}
            size={resolvedSize}
            title={typeof title === 'string' ? title : undefined}
            aria-label={!hasContent && typeof title === 'string' ? title : undefined}
            loading={loading || deleting}
            disabled={disabled || deleting}
            onClick={(e) => {
                void handleDeleteClick(e);
            }}
            className={cn('vibe-button-delete', toneClass, className)}
            {...rest}
        >
            {children ?? (
                <svg className={iconCls} aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                    <path d="M9.17 4a3.001 3.001 0 0 1 5.66 0M20.5 6H3.5m15.333 2.5l-.46 6.899c-.177 2.655-.265 3.983-1.13 4.792C16.378 21 15.047 21 12.387 21h-.774c-2.66 0-3.991 0-4.856-.809-.865-.809-.953-2.137-1.13-4.792L5.167 8.5M9.5 11l.5 5m4.5-5l-.5 5" />
                </svg>
            )}
        </Button>
    );
}
