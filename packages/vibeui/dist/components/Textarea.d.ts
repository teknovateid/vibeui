import * as React from 'react';
import { type InputAnimation, type InputSize, type InputVariant } from './Input';
export type TextareaSize = InputSize;
export type TextareaVariant = InputVariant;
export interface TextareaProps extends React.TextareaHTMLAttributes<HTMLTextAreaElement> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    size?: TextareaSize;
    variant?: TextareaVariant;
    animation?: InputAnimation;
    autoResize?: boolean;
    showCount?: boolean;
    wrapperClassName?: string;
}
export declare const Textarea: React.ForwardRefExoticComponent<TextareaProps & React.RefAttributes<HTMLTextAreaElement>>;
