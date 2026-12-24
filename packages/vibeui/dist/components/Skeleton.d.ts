import * as React from 'react';
export type SkeletonVariant = 'text' | 'circle' | 'avatar' | 'rect' | 'card' | 'button';
export interface SkeletonProps extends React.HTMLAttributes<HTMLDivElement> {
    variant?: SkeletonVariant;
    lines?: number;
    width?: string;
    height?: string;
    rounded?: string;
    animated?: boolean;
    loading?: boolean;
    label?: string;
    children?: React.ReactNode;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function Skeleton({ variant, lines, width, height, rounded, animated, loading, label, ref, style, className, children, 'aria-label': ariaLabel, ...props }: SkeletonProps): React.JSX.Element | null;
