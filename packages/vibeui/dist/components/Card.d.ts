import { type HTMLAttributes, type ReactNode, type Ref } from 'react';
import { type EmptyProps } from './Empty';
export type CardVariant = 'default' | 'outline' | 'ghost' | 'flat' | 'muted' | 'elevated' | 'container';
export type CardPadding = 'none' | 'sm' | 'md' | 'lg';
export interface CardProps extends HTMLAttributes<HTMLDivElement> {
    variant?: CardVariant;
    padding?: CardPadding;
    ref?: Ref<HTMLDivElement>;
}
export declare function Card({ variant, padding, ref, className, children, ...rest }: CardProps): import("react").JSX.Element;
export declare function CardHeader({ ref, className, children, ...rest }: HTMLAttributes<HTMLDivElement> & {
    ref?: Ref<HTMLDivElement>;
}): import("react").JSX.Element;
export declare function CardTitle({ ref, className, children, ...rest }: HTMLAttributes<HTMLHeadingElement> & {
    ref?: Ref<HTMLHeadingElement>;
}): import("react").JSX.Element;
export declare function CardDescription({ ref, className, children, ...rest }: HTMLAttributes<HTMLParagraphElement> & {
    ref?: Ref<HTMLParagraphElement>;
}): import("react").JSX.Element;
export declare function CardContent({ ref, className, children, ...rest }: HTMLAttributes<HTMLDivElement> & {
    ref?: Ref<HTMLDivElement>;
}): import("react").JSX.Element;
export declare function CardFooter({ ref, className, children, ...rest }: HTMLAttributes<HTMLDivElement> & {
    ref?: Ref<HTMLDivElement>;
}): import("react").JSX.Element;
export type CardAlertVariant = 'default' | 'neutral' | 'info' | 'success' | 'warning' | 'destructive' | 'danger' | 'error' | 'primary';
export type CardAlertAppearance = 'subtle' | 'soft' | 'outline' | 'solid' | 'filled' | 'accent-left' | 'border-left';
export type CardAlertSize = 'sm' | 'md' | 'lg';
export interface CardAlertProps extends Omit<HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: CardAlertVariant;
    appearance?: CardAlertAppearance;
    size?: CardAlertSize;
    title?: ReactNode;
    description?: ReactNode;
    icon?: ReactNode | boolean;
    actions?: ReactNode;
    rounded?: 'none' | 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full';
    animation?: boolean | 'auto' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble';
    sparkles?: boolean;
    dismissible?: boolean;
    closeLabel?: string;
    onDismiss?: () => void;
    ref?: Ref<HTMLDivElement>;
}
export declare function CardAlert({ variant, appearance, size, title, description, icon, actions, rounded, animation, sparkles, dismissible, closeLabel, onDismiss, ref, children, className, role, ...rest }: CardAlertProps): import("react").JSX.Element | null;
export type CardEmptyProps = EmptyProps;
/**
 * Empty-state fallback tailored for placement inside a Card or CardContent.
 */
export declare function CardEmpty({ variant, title, description, action, actions, children, className, locale, ...rest }: CardEmptyProps): import("react").JSX.Element;
