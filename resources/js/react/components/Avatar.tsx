import * as React from 'react';
import { cn } from '../lib/cn';

export type AvatarSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl';
export type AvatarShape = 'circle' | 'square';
export type AvatarColor = 'auto' | 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'info' | 'zinc';
export type AvatarIndicator = 'online' | 'offline' | 'busy' | 'away' | boolean;

export interface AvatarProps extends React.HTMLAttributes<HTMLSpanElement> {
    src?: string | null;
    alt?: string;
    name?: string;
    initials?: string;
    size?: AvatarSize;
    shape?: AvatarShape;
    color?: AvatarColor;
    indicator?: AvatarIndicator;
}

const AVATAR_SIZES: Record<AvatarSize, { box: string; dim: string; font: string; dot: string }> = {
    xs: { box: 'size-6 text-[10px]', dim: '1.5rem', font: '0.625rem', dot: 'size-1.5' },
    sm: { box: 'size-8 text-xs', dim: '2rem', font: '0.75rem', dot: 'size-2' },
    md: { box: 'size-10 text-sm', dim: '2.5rem', font: '0.875rem', dot: 'size-2.5' },
    lg: { box: 'size-12 text-base', dim: '3rem', font: '1rem', dot: 'size-3' },
    xl: { box: 'size-16 text-lg', dim: '4rem', font: '1.125rem', dot: 'size-3.5' },
    '2xl': { box: 'size-20 text-xl', dim: '5rem', font: '1.25rem', dot: 'size-4' },
};

const AVATAR_COLORS: Record<Exclude<AvatarColor, 'auto'>, string> = {
    primary: 'bg-primary text-primary-foreground',
    secondary: 'bg-secondary text-secondary-foreground',
    success: 'bg-success/15 text-success',
    warning: 'bg-warning/15 text-warning',
    danger: 'bg-destructive/15 text-destructive',
    info: 'bg-info/15 text-info',
    zinc: 'bg-muted text-muted-foreground',
};

const INDICATOR_CLASSES: Record<'online' | 'offline' | 'busy' | 'away', string> = {
    online: 'bg-success',
    offline: 'bg-muted-foreground/50',
    busy: 'bg-destructive',
    away: 'bg-warning',
};

function computeInitials(name?: string, explicit?: string): string {
    if (explicit) return explicit.slice(0, 2).toUpperCase();
    if (!name) return '?';
    const parts = name.trim().split(/\s+/);
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return `${parts[0][0] ?? ''}${parts[parts.length - 1][0] ?? ''}`.toUpperCase();
}

function hashColor(seed: string): Exclude<AvatarColor, 'auto'> {
    const keys: Array<Exclude<AvatarColor, 'auto'>> = ['primary', 'info', 'success', 'warning', 'danger', 'secondary'];
    let sum = 0;
    for (let i = 0; i < seed.length; i++) sum += seed.charCodeAt(i);
    return keys[sum % keys.length];
}

export function Avatar({
    src,
    alt,
    name,
    initials,
    size = 'md',
    shape = 'circle',
    color = 'auto',
    indicator,
    className,
    ...props
}: AvatarProps) {
    const [imgError, setImgError] = React.useState(false);
    React.useEffect(() => setImgError(false), [src]);

    const sc = AVATAR_SIZES[size] ?? AVATAR_SIZES.md;
    const resolvedColor =
        color === 'auto' ? (name ? hashColor(name) : 'zinc') : color;
    const radiusClass = shape === 'square' ? 'rounded-xl' : 'rounded-full';
    const resolvedIndicator = indicator === true ? 'online' : indicator;

    return (
        <span
            className={cn(
                'vibe-avatar relative inline-flex shrink-0 items-center justify-center font-semibold select-none border border-border/60 overflow-visible',
                sc.box,
                radiusClass,
                AVATAR_COLORS[resolvedColor],
                className,
            )}
            {...props}
        >
            {src && !imgError ? (
                <img
                    src={src}
                    alt={alt ?? name ?? 'Avatar'}
                    onError={() => setImgError(true)}
                    className={cn('size-full object-cover', radiusClass)}
                />
            ) : (
                <span aria-hidden={Boolean(alt || name)}>{computeInitials(name, initials)}</span>
            )}

            {resolvedIndicator ? (
                <span
                    aria-label={`Status: ${resolvedIndicator}`}
                    className={cn(
                        'absolute bottom-0 right-0 rounded-full ring-2 ring-background',
                        sc.dot,
                        INDICATOR_CLASSES[resolvedIndicator] ?? INDICATOR_CLASSES.online,
                    )}
                />
            ) : null}
        </span>
    );
}

export interface AvatarGroupProps extends React.HTMLAttributes<HTMLDivElement> {
    size?: AvatarSize;
    max?: number;
}

export function AvatarGroup({ size = 'md', max, className, children, ...props }: AvatarGroupProps) {
    const sc = AVATAR_SIZES[size] ?? AVATAR_SIZES.md;
    const items = React.Children.toArray(children);
    const visible = max !== undefined && items.length > max ? items.slice(0, max) : items;
    const remainder = max !== undefined && items.length > max ? items.length - max : 0;

    return (
        <div
            className={cn('vibe-avatar-group flex items-center -space-x-2.5 *:ring-2 *:ring-background', className)}
            style={
                {
                    '--avatar-dim': sc.dim,
                    '--avatar-font': sc.font,
                } as React.CSSProperties
            }
            {...props}
        >
            {visible}
            {remainder > 0 ? (
                <span
                    className={cn(
                        'vibe-avatar inline-flex items-center justify-center rounded-full bg-muted text-muted-foreground font-semibold border border-border',
                        sc.box,
                    )}
                >
                    +{remainder}
                </span>
            ) : null}
        </div>
    );
}
