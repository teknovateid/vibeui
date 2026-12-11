import { type AnchorHTMLAttributes, type ButtonHTMLAttributes, type HTMLAttributes, type ReactNode, useEffect, useRef, useState } from 'react';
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
    'vibe-button group/vbtn relative inline-flex items-center justify-center font-medium select-none whitespace-nowrap cursor-pointer transition-all duration-150 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:pointer-events-none disabled:opacity-50 [&.is-loading]:pointer-events-none [&.is-loading]:opacity-70 [&_svg]:pointer-events-none [&_svg]:shrink-0';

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
    renderAnchor?: (props: AnchorHTMLAttributes<HTMLAnchorElement> & { children: ReactNode }) => ReactNode;
}

export function Button({
    variant = 'primary',
    size = 'md',
    loading = false,
    pulse = false,
    animation = false,
    disabled,
    href,
    type = 'button',
    className,
    children,
    renderAnchor,
    ...rest
}: ButtonProps) {
    const isUnstyled = variant === 'plain' || variant === 'unstyled' || variant === 'tab';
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
        !isUnstyled && BASE_CLASSES,
        !isUnstyled && hasCustomRadius && 'vibe-button-rounded-custom',
        VARIANT_CLASSES[variant],
        !isUnstyled && resolvedSizeClass,
        animationClass,
        isLoading && 'is-loading',
        className,
    );

    const content = (
        <>
            {isLoading && (
                <svg
                    className="size-4 animate-spin shrink-0"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z" />
                </svg>
            )}
            {isLoading && loadingText ? <span>{loadingText}</span> : children}
        </>
    );

    if (href && !disabled && !isLoading) {
        if (renderAnchor) {
            return <>{renderAnchor({ href, className: classes, children: content })}</>;
        }
        return (
            <a href={href} className={classes}>
                {content}
            </a>
        );
    }

    return (
        <button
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
}

export function ButtonGroup({
    orientation = 'horizontal',
    attached = false,
    segmented = false,
    variant = 'default',
    size,
    className,
    children,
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

async function runActionFetch(
    url: string,
    method: string,
    headers?: HeadersInit,
): Promise<{ response: Response; data: unknown }> {
    const response = await fetch(url, {
        method,
        headers: resolveActionRequestHeaders(headers),
    });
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
                const { response, data } = await runActionFetch(options.url, options.method, options.headers);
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
    const iconCls = resolvedSize === 'icon-xs' || resolvedSize === 'icon-sm' ? 'size-3.5' : 'size-4';
    const { pending, run } = useAsyncActionButton({ url, method, headers, onLoad, onSuccess, onError });

    return (
        <Button
            variant={variant}
            size={resolvedSize}
            title={typeof title === 'string' ? title : undefined}
            aria-label={!hasContent && typeof title === 'string' ? title : undefined}
            loading={loading || pending}
            disabled={disabled || pending}
            onClick={(e) => {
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
    const iconCls = resolvedSize === 'icon-xs' || resolvedSize === 'icon-sm' ? 'size-3.5' : 'size-4';
    const { pending, run } = useAsyncActionButton({ url, method, headers, onLoad, onSuccess, onError });

    return (
        <Button
            variant={variant}
            size={resolvedSize}
            title={typeof title === 'string' ? title : undefined}
            aria-label={!hasContent && typeof title === 'string' ? title : undefined}
            loading={loading || pending}
            disabled={disabled || pending}
            onClick={(e) => {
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
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
            )}
        </Button>
    );
}

export interface ButtonDeleteProps extends ButtonActionProps {
    confirm?: boolean;
    confirmTitle?: string;
    confirmMessage?: string;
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
    confirmMessage = 'This action cannot be undone.',
    confirmText = 'Delete',
    cancelText = 'Cancel',
    destructive = true,
    url,
    method = 'DELETE',
    headers,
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
    const hasContent = Boolean(children);
    const resolvedSize: ButtonSize =
        !hasContent && (['xs', 'sm', 'md', 'lg', 'xl'] as ButtonSize[]).includes(size)
            ? (`icon-${size}` as ButtonSize)
            : size;
    const iconCls = resolvedSize === 'icon-xs' || resolvedSize === 'icon-sm' ? 'size-3.5' : 'size-4';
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
        variant === 'ghost'
            ? 'text-destructive/80 hover:text-destructive hover:bg-destructive/15'
            : variant === 'outline'
              ? 'border-destructive/30 text-destructive hover:bg-destructive/10'
              : '';

    const handleDeleteClick = async (e: React.MouseEvent<HTMLButtonElement | HTMLAnchorElement>) => {
        onClick?.(e as never);
        if (e.defaultPrevented || deleting) return;
        if (!onConfirm && !url) return;

        if (confirm) {
            let confirmed = true;
            if (vibeAlert) {
                confirmed = await vibeAlert.confirm({
                    title: confirmTitle,
                    message: confirmMessage,
                    confirmText,
                    cancelText,
                    destructive,
                });
            } else if (typeof window !== 'undefined' && typeof window.confirm === 'function') {
                confirmed = window.confirm(`${confirmTitle}\n${confirmMessage || confirmText || cancelText}`);
            }
            if (!confirmed) return;
        }

        if (mountedRef.current) setDeleting(true);
        try {
            if (onConfirm) {
                await onConfirm();
            }
            if (url) {
                const { response, data } = await runActionFetch(url, method, headers);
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
                    <path d="M3 6h18" />
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                </svg>
            )}
        </Button>
    );
}
