import * as React from 'react';
export type AvatarSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl';
export type AvatarShape = 'circle' | 'square' | 'rounded';
export type AvatarColor = 'auto' | 'blue' | 'green' | 'red' | 'purple' | 'yellow' | 'pink' | 'orange' | 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info' | 'zinc';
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
export declare function Avatar({ src, alt, name, initials, size, shape, color, indicator, ref, className, children, ...props }: AvatarProps): React.JSX.Element;
export interface AvatarGroupProps extends React.HTMLAttributes<HTMLDivElement> {
    size?: AvatarSize;
    max?: number;
    limit?: number;
    total?: number;
    overlap?: boolean;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function AvatarGroup({ size, max, limit, total, overlap, ref, className, children, ...props }: AvatarGroupProps): React.JSX.Element;
