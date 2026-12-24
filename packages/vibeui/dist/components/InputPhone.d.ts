import * as React from 'react';
import { type InputAnimation, type InputSize, type InputVariant } from './Input';
export interface PhoneCountryPreset {
    code: string;
    dial: string;
    name: string;
    mask: string;
    placeholder: string;
}
export interface InputPhoneProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    country?: string;
    mask?: string;
    onCountryChange?: (countryCode: string) => void;
    value?: string;
    defaultValue?: string;
    onValueChange?: (formatted: string, rawDigits: string) => void;
    size?: InputSize;
    variant?: InputVariant;
    animation?: InputAnimation;
    placeholder?: string;
    clean?: boolean | 'local' | 'intl';
    cleanPrefix?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    required?: boolean;
    wrapperClassName?: string;
    className?: string;
}
export declare const InputPhone: React.ForwardRefExoticComponent<InputPhoneProps & React.RefAttributes<HTMLInputElement>>;
