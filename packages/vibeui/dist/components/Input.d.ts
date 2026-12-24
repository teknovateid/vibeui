import * as React from 'react';
export type InputSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type InputVariant = 'default' | 'primary' | 'outline' | 'filled' | 'flush' | 'ghost';
export type InputAnimation = boolean | 'auto' | 'shake' | 'pop' | 'bounce' | 'pulse' | 'wobble';
export declare function getFieldAnimationClass(animation?: InputAnimation, hasError?: boolean): string;
export interface InputProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'prefix'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    size?: InputSize;
    variant?: InputVariant;
    animation?: InputAnimation;
    icon?: React.ReactNode;
    leadingIcon?: React.ReactNode;
    trailingIcon?: React.ReactNode;
    prefix?: React.ReactNode;
    suffix?: React.ReactNode;
    viewable?: boolean;
    togglePasswordLabel?: string;
    wrapperClassName?: string;
}
export declare const INPUT_SIZE_CONFIG: Record<InputSize, {
    heightText: string;
    radius: string;
    leadingPad: string;
    trailingPad: string;
    plDefault: string;
    prDefault: string;
    iconSize: string;
    affixText: string;
    inputFont: string;
}>;
export declare function getInputVariantClasses(variant: InputVariant, hasError: boolean): string;
export declare const Input: React.ForwardRefExoticComponent<InputProps & React.RefAttributes<HTMLInputElement>>;
