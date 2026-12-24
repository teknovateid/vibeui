import * as React from 'react';
export type HeaderVariant = 'default' | 'header' | 'muted' | 'card' | 'glass' | 'bordered' | 'transparent' | 'primary' | 'sticky';
export type HeaderSize = 'sm' | 'md' | 'lg' | 'default';
export interface HeaderProps extends React.HTMLAttributes<HTMLElement> {
    variant?: HeaderVariant;
    size?: HeaderSize;
    sticky?: boolean;
    threshold?: number;
    scrolledClassName?: string;
    unscrolledClassName?: string;
    brand?: React.ReactNode;
    actions?: React.ReactNode;
    ref?: React.Ref<HTMLElement>;
}
export interface HeaderHeadingProps extends React.HTMLAttributes<HTMLHeadingElement> {
    as?: 'h1' | 'h2' | 'h3' | 'h4' | 'div';
    ref?: React.Ref<HTMLElement>;
}
export declare function HeaderHeading({ as, ref, className, children, ...props }: HeaderHeadingProps): React.JSX.Element;
export declare function HeaderSubheading({ ref, className, children, ...props }: React.HTMLAttributes<HTMLParagraphElement> & {
    ref?: React.Ref<HTMLParagraphElement>;
}): React.JSX.Element;
export declare function HeaderActions({ ref, className, children, ...props }: React.HTMLAttributes<HTMLDivElement> & {
    ref?: React.Ref<HTMLDivElement>;
}): React.JSX.Element;
export declare function Header({ variant, size, sticky, threshold, scrolledClassName, unscrolledClassName, brand, actions, ref, className, children, ...props }: HeaderProps): React.JSX.Element;
