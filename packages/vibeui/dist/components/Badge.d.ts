import { type HTMLAttributes, type ReactNode, type Ref } from 'react';
export type BadgeVariant = 'default' | 'primary' | 'secondary' | 'outline' | 'ghost' | 'destructive' | 'danger' | 'success' | 'warning' | 'info';
export type BadgeSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type BadgeAnimation = false | 'pulse' | 'pop' | 'bounce' | 'shake' | 'wobble';
export interface BadgeProps extends Omit<HTMLAttributes<HTMLSpanElement>, 'prefix'> {
    variant?: BadgeVariant;
    size?: BadgeSize;
    dot?: boolean;
    dotPulse?: boolean;
    pulse?: boolean;
    animation?: BadgeAnimation;
    dismissible?: boolean;
    onDismiss?: () => void;
    dismissLabel?: string;
    icon?: ReactNode;
    trailingIcon?: ReactNode;
    prefix?: ReactNode;
    suffix?: ReactNode;
    href?: string;
    target?: string;
    rel?: string;
    download?: string | boolean;
    ref?: Ref<HTMLSpanElement | HTMLAnchorElement>;
}
export declare function Badge({ variant, size, dot, dotPulse, pulse, animation, dismissible, onDismiss, dismissLabel, icon, trailingIcon, prefix, suffix, href, target, rel, download, ref, className, children, ...rest }: BadgeProps): import("react").JSX.Element | null;
