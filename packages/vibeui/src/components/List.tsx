import * as React from 'react';
import { cn } from '../lib/cn';

export type ListAs = 'ul' | 'ol' | 'dl';
export type ListVariant = 'default' | 'bordered' | 'divided' | 'flush';
export type ListSize = 'sm' | 'md' | 'lg';
export type ListMarker = 'none' | 'disc' | 'decimal';

export interface ListProps extends React.HTMLAttributes<HTMLElement> {
    as?: ListAs;
    variant?: ListVariant;
    size?: ListSize;
    marker?: ListMarker;
    hover?: boolean;
    horizontal?: boolean;
}

const VARIANT_CLASSES: Record<ListVariant, string> = {
    bordered: 'vibe-list-surface bg-card border border-border text-card-foreground shadow-2xs overflow-hidden',
    divided: 'vibe-list-surface bg-card border border-border text-card-foreground shadow-2xs overflow-hidden divide-y divide-border/70',
    flush: 'bg-transparent text-foreground divide-y divide-border/70',
    default: 'bg-transparent text-foreground flex flex-col gap-1.5',
};

const MARKER_CLASSES: Record<ListMarker, string> = {
    none: 'list-none',
    disc: 'list-disc list-inside',
    decimal: 'list-decimal list-inside',
};

export const List = React.forwardRef<HTMLElement, ListProps>(function List(
    {
        as = 'ul',
        variant = 'divided',
        size = 'md',
        marker = 'none',
        hover = false,
        horizontal = false,
        className,
        children,
        ...rest
    },
    ref,
) {
    const normalizedMarker: ListMarker = as === 'dl' ? 'none' : marker;
    const baseVariant = VARIANT_CLASSES[variant];
    const variantClass = horizontal && (variant === 'divided' || variant === 'flush')
        ? baseVariant.replace('divide-y divide-border/70', '')
        : baseVariant;
    const layoutClass = horizontal
        ? (variant === 'divided' || variant === 'flush'
            ? 'flex flex-wrap items-stretch divide-y-0 divide-x divide-border/70'
            : 'flex flex-wrap items-center gap-2')
        : '';

    return React.createElement(
        as,
        {
            ...rest,
            ref,
            'data-variant': variant,
            'data-size': size,
            'data-hover': hover ? 'true' : 'false',
            className: cn('vibe-list group/vlist w-full', variantClass, MARKER_CLASSES[normalizedMarker], layoutClass, className),
        },
        children,
    );
});

export interface ListItemProps extends Omit<React.LiHTMLAttributes<HTMLLIElement>, 'title' | 'onClick'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    leading?: React.ReactNode;
    trailing?: React.ReactNode;
    href?: string;
    renderAnchor?: (props: React.AnchorHTMLAttributes<HTMLAnchorElement> & { href: string }) => React.ReactNode;
    onClick?: React.MouseEventHandler<HTMLButtonElement | HTMLAnchorElement>;
    active?: boolean;
    disabled?: boolean;
}

const ITEM_PAD_CLASS =
    'px-4 py-3 group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-2 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-4';

export const ListItem = React.forwardRef<HTMLLIElement, ListItemProps>(function ListItem(
    {
        title,
        description,
        leading,
        trailing,
        href,
        renderAnchor,
        onClick,
        active = false,
        disabled = false,
        className,
        children,
        ...rest
    },
    ref,
) {
    const isLink = Boolean(href) && !disabled;
    const isButton = !isLink && Boolean(onClick) && !disabled;
    const isInteractive = isLink || isButton;
    const hasStructured = Boolean(title) || Boolean(description) || Boolean(leading) || Boolean(trailing);

    const stateClass = cn(
        active && 'bg-muted/70 text-foreground font-medium',
        disabled && 'opacity-50 pointer-events-none select-none',
        !disabled && !active && 'group-data-[hover=true]/vlist:hover:bg-muted/50 transition-colors',
        isInteractive && 'hover:bg-muted/50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-ring',
    );

    const innerContent = (
        <>
            {leading ? <span className="shrink-0 inline-flex items-center justify-center">{leading}</span> : null}
            <span className="min-w-0 flex-1">
                {title ? <span className="block text-sm font-medium text-foreground truncate">{title}</span> : null}
                {description ? <span className="block text-xs text-muted-foreground leading-relaxed mt-0.5">{description}</span> : null}
                {children}
            </span>
            {trailing ? <span className="shrink-0 inline-flex items-center gap-2 text-xs text-muted-foreground">{trailing}</span> : null}
        </>
    );

    return (
        <li
            ref={ref}
            aria-current={active ? 'true' : undefined}
            aria-disabled={disabled ? 'true' : undefined}
            className={cn('vibe-list-item relative', !isInteractive && cn(ITEM_PAD_CLASS, stateClass), className)}
            {...rest}
        >
            {isLink && href ? (
                renderAnchor ? (
                    renderAnchor({
                        href,
                        'aria-current': active ? 'true' : undefined,
                        onClick: onClick as React.MouseEventHandler<HTMLAnchorElement> | undefined,
                        className: cn('flex items-center gap-3 w-full text-left', ITEM_PAD_CLASS, stateClass),
                        children: innerContent,
                    })
                ) : (
                    <a
                        href={href}
                        aria-current={active ? 'true' : undefined}
                        onClick={onClick as React.MouseEventHandler<HTMLAnchorElement> | undefined}
                        className={cn('flex items-center gap-3 w-full text-left', ITEM_PAD_CLASS, stateClass)}
                    >
                        {innerContent}
                    </a>
                )
            ) : isButton ? (
                <button
                    type="button"
                    aria-current={active ? 'true' : undefined}
                    onClick={onClick as React.MouseEventHandler<HTMLButtonElement>}
                    className={cn('flex items-center gap-3 w-full text-left cursor-pointer', ITEM_PAD_CLASS, stateClass)}
                >
                    {innerContent}
                </button>
            ) : hasStructured ? (
                <div className="flex items-center gap-3 w-full">{innerContent}</div>
            ) : (
                children
            )}
        </li>
    );
});

export interface ListHeaderProps extends React.LiHTMLAttributes<HTMLLIElement> {
    actions?: React.ReactNode;
}

export function ListHeader({ actions, className, children, ...rest }: ListHeaderProps) {
    return (
        <li
            role="presentation"
            className={cn(
                'vibe-list-header flex items-center justify-between gap-3 bg-muted/40 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-muted-foreground group-data-[size=sm]/vlist:px-3 group-data-[size=sm]/vlist:py-1.5 group-data-[size=lg]/vlist:px-5 group-data-[size=lg]/vlist:py-2.5',
                className,
            )}
            {...rest}
        >
            <span className="min-w-0 truncate">{children}</span>
            {actions ? (
                <span className="shrink-0 inline-flex items-center gap-1.5 normal-case tracking-normal font-normal">
                    {actions}
                </span>
            ) : null}
        </li>
    );
}

export interface ListDetailProps extends React.HTMLAttributes<HTMLDivElement> {
    label: React.ReactNode;
    value?: React.ReactNode;
    stacked?: boolean;
}

export function ListDetail({ label, value, stacked = false, className, children, ...rest }: ListDetailProps) {
    return (
        <div
            className={cn(
                'vibe-list-detail',
                ITEM_PAD_CLASS,
                stacked ? 'flex flex-col gap-1' : 'grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4 items-baseline',
                className,
            )}
            {...rest}
        >
            <dt className="text-xs font-medium text-muted-foreground sm:col-span-1">{label}</dt>
            <dd className={cn('text-sm text-foreground min-w-0', !stacked && 'sm:col-span-2')}>
                {children ?? value}
            </dd>
        </div>
    );
}

export interface ListEmptyProps extends Omit<React.LiHTMLAttributes<HTMLLIElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
}

export function ListEmpty({ title, description, className, children, ...rest }: ListEmptyProps) {
    return (
        <li
            className={cn('vibe-list-empty px-4 py-8 text-center flex flex-col items-center justify-center gap-1.5', className)}
            {...rest}
        >
            {title ? <p className="text-sm font-medium text-foreground">{title}</p> : null}
            {description ? <p className="text-xs text-muted-foreground max-w-sm leading-relaxed">{description}</p> : null}
            {children ? <div className="mt-2 flex flex-wrap items-center justify-center gap-2">{children}</div> : null}
        </li>
    );
}
