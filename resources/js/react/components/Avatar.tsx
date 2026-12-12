import * as React from 'react';
import { cn } from '../lib/cn';

export type AvatarSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl';
export type AvatarShape = 'circle' | 'square' | 'rounded';
export type AvatarColor =
    | 'auto'
    | 'blue'
    | 'green'
    | 'red'
    | 'purple'
    | 'yellow'
    | 'pink'
    | 'orange'
    | 'primary'
    | 'secondary'
    | 'success'
    | 'warning'
    | 'danger'
    | 'destructive'
    | 'info'
    | 'zinc';
export type AvatarIndicator = 'online' | 'offline' | 'busy' | 'away' | boolean;

export interface AvatarProps extends React.HTMLAttributes<HTMLDivElement> {
    src?: string | null;
    alt?: string;
    name?: string;
    initials?: string;
    size?: AvatarSize;
    shape?: AvatarShape;
    color?: AvatarColor;
    indicator?: AvatarIndicator;
    ref?: React.Ref<HTMLDivElement>;
}

const AVATAR_SIZES: Record<AvatarSize, { box: string; groupBadge: string; dim: string; font: string; dot: string; px: number }> = {
    xs: { box: 'size-6 text-xs', groupBadge: 'w-6 h-6 text-xs', dim: '1.5rem', font: '0.75rem', dot: 'size-1.5', px: 24 },
    sm: { box: 'size-8 text-sm', groupBadge: 'w-8 h-8 text-xs', dim: '2rem', font: '0.875rem', dot: 'size-2', px: 32 },
    md: { box: 'size-10 text-base', groupBadge: 'w-10 h-10 text-sm', dim: '2.5rem', font: '1rem', dot: 'size-2.5', px: 40 },
    lg: { box: 'size-12 text-lg', groupBadge: 'w-12 h-12 text-base', dim: '3rem', font: '1.125rem', dot: 'size-3', px: 48 },
    xl: { box: 'size-14 text-xl', groupBadge: 'w-14 h-14 text-lg', dim: '3.5rem', font: '1.25rem', dot: 'size-3.5', px: 56 },
    '2xl': { box: 'size-16 text-2xl', groupBadge: 'w-16 h-16 text-xl', dim: '4rem', font: '1.5rem', dot: 'size-4', px: 64 },
};

const AVATAR_SHAPES: Record<AvatarShape, string> = {
    square: 'rounded-lg',
    rounded: 'rounded-md',
    circle: 'rounded-full',
};

const AVATAR_COLORS: Record<Exclude<AvatarColor, 'auto'>, string> = {
    blue: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
    green: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
    red: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
    purple: 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300',
    yellow: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
    pink: 'bg-pink-100 text-pink-700 dark:bg-pink-900 dark:text-pink-300',
    orange: 'bg-orange-100 text-orange-700 dark:bg-orange-900 dark:text-orange-300',
    primary: 'bg-primary text-primary-foreground',
    secondary: 'bg-secondary text-secondary-foreground',
    success: 'bg-success/15 text-success',
    warning: 'bg-warning/15 text-warning',
    danger: 'bg-destructive/15 text-destructive',
    destructive: 'bg-destructive/15 text-destructive',
    info: 'bg-info/15 text-info',
    zinc: 'bg-secondary text-secondary-foreground',
};

const INDICATOR_CLASSES: Record<'online' | 'offline' | 'busy' | 'away', string> = {
    online: 'bg-success',
    offline: 'bg-muted-foreground',
    busy: 'bg-destructive',
    away: 'bg-warning',
};

function computeInitials(name?: string, explicit?: string): string | null {
    if (explicit !== undefined && explicit.trim() !== '') return explicit.trim().toUpperCase();
    if (!name || name.trim() === '') return null;
    const parts = name.trim().split(/\s+/);
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return `${parts[0][0] ?? ''}${parts[parts.length - 1][0] ?? ''}`.toUpperCase();
}

function hashColor(seed: string): Exclude<AvatarColor, 'auto'> {
    const keys: Array<Exclude<AvatarColor, 'auto'>> = ['blue', 'green', 'purple', 'orange', 'pink', 'yellow', 'red'];
    let sum = 0;
    for (let i = 0; i < seed.length; i++) sum += seed.charCodeAt(i);
    return keys[sum % keys.length];
}

function isUsableAvatarSrc(src?: string | null): src is string {
    if (!src) return false;
    const trimmed = src.trim();
    return (
        trimmed !== '' &&
        trimmed !== 'null' &&
        trimmed !== 'undefined' &&
        trimmed !== '/storage' &&
        trimmed !== '/storage/' &&
        !/^https?:\/\/[^/]+\/storage\/?$/i.test(trimmed)
    );
}

export function Avatar({
    src,
    alt,
    name,
    initials,
    size = 'md',
    shape = 'circle',
    color,
    indicator,
    ref,
    className,
    children,
    ...props
}: AvatarProps) {
    const [imgError, setImgError] = React.useState(false);
    React.useEffect(() => setImgError(false), [src]);

    const sc = AVATAR_SIZES[size] ?? AVATAR_SIZES.md;
    const computedInitials = computeInitials(name, initials);
    const resolvedColorKey: Exclude<AvatarColor, 'auto'> =
        color === 'auto' ? hashColor(computedInitials ?? alt ?? name ?? 'avatar') : (color ?? 'secondary');
    const radiusClass = AVATAR_SHAPES[shape] ?? AVATAR_SHAPES.circle;
    const resolvedIndicator = indicator === true ? 'online' : indicator;
    const indicatorPosition = shape === 'square' || shape === 'rounded' ? '-top-0.5 -right-0.5' : 'bottom-0 right-0';
    const hasSrc = isUsableAvatarSrc(src) && !imgError;
    const accessibleLabel = alt || name || undefined;

    return (
        <div
            ref={ref}
            className={cn(
                'vibe-avatar relative inline-flex items-center justify-center font-medium shrink-0',
                sc.box,
                radiusClass,
                className,
            )}
            {...props}
        >
            <div
                role={!hasSrc && accessibleLabel ? 'img' : undefined}
                aria-label={!hasSrc && accessibleLabel ? accessibleLabel : undefined}
                className={cn('w-full h-full flex items-center justify-center overflow-hidden relative', radiusClass, AVATAR_COLORS[resolvedColorKey])}
            >
                {hasSrc ? (
                    <img
                        src={src}
                        alt={alt ?? name ?? ''}
                        width={sc.px}
                        height={sc.px}
                        loading="lazy"
                        decoding="async"
                        onError={() => setImgError(true)}
                        className="absolute inset-0 w-full h-full object-cover"
                    />
                ) : computedInitials ? (
                    <span aria-hidden={Boolean(accessibleLabel)} className="font-semibold leading-none select-none">
                        {computedInitials}
                    </span>
                ) : children ? (
                    children
                ) : (
                    <svg className="w-[60%] h-[60%] opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                        <circle cx="12" cy="6" r="4" />
                        <path d="M20 18c0-2.761-3.582-5-8-5s-8 2.239-8 5" />
                    </svg>
                )}
            </div>

            {resolvedIndicator ? (
                <span
                    aria-label={`Status: ${resolvedIndicator}`}
                    className={cn(
                        'absolute block rounded-full ring-2 ring-background z-10',
                        sc.dot,
                        indicatorPosition,
                        INDICATOR_CLASSES[resolvedIndicator] ?? INDICATOR_CLASSES.offline,
                    )}
                />
            ) : null}
        </div>
    );
}

export interface AvatarGroupProps extends React.HTMLAttributes<HTMLDivElement> {
    size?: AvatarSize;
    max?: number;
    limit?: number;
    total?: number;
    overlap?: boolean;
    ref?: React.Ref<HTMLDivElement>;
}

export function AvatarGroup({ size = 'md', max, limit, total, overlap = true, ref, className, children, ...props }: AvatarGroupProps) {
    const sc = AVATAR_SIZES[size] ?? AVATAR_SIZES.md;
    const items = React.Children.toArray(children);
    const effectiveLimit = max ?? limit;
    const totalCount = total ?? items.length;
    const visible = effectiveLimit !== undefined && items.length > effectiveLimit ? items.slice(0, effectiveLimit) : items;
    const remainder = effectiveLimit !== undefined && totalCount > effectiveLimit ? totalCount - effectiveLimit : 0;

    return (
        <div
            ref={ref}
            role="group"
            className={cn(
                'vibe-avatar-group flex items-center [&>.vibe-avatar]:ring-2 [&>.vibe-avatar]:ring-background',
                overlap ? '-space-x-3' : 'gap-2',
                className,
            )}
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
                <div
                    aria-label={`+${remainder} more`}
                    className={cn(
                        'relative inline-flex items-center justify-center font-medium shrink-0 rounded-full bg-muted text-muted-foreground ring-2 ring-background z-10 select-none',
                        sc.groupBadge,
                    )}
                >
                    +{remainder}
                </div>
            ) : null}
        </div>
    );
}
