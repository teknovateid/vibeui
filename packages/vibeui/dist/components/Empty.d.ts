import * as React from 'react';
export type EmptyVariant = 'default' | 'card' | 'dashed' | 'compact';
export type EmptySize = 'sm' | 'md' | 'lg';
export type EmptyIconPreset = 'inbox' | 'search' | 'folder' | 'users' | 'file' | 'database' | 'chart' | 'checklist';
export type EmptyTitleTag = 'h2' | 'h3' | 'h4' | 'p' | 'div';
export interface EmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: EmptyIconPreset | React.ReactNode;
    action?: React.ReactNode;
    actions?: React.ReactNode;
    variant?: EmptyVariant;
    size?: EmptySize;
    titleTag?: EmptyTitleTag;
    locale?: 'en' | 'id' | string;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function Empty({ title, description, icon, action, actions, variant, size, titleTag, locale, ref, className, children, ...props }: EmptyProps): React.JSX.Element;
