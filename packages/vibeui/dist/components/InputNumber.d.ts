import * as React from 'react';
import { type InputProps } from './Input';
export interface InputNumberProps extends Omit<InputProps, 'type' | 'value' | 'defaultValue' | 'onChange' | 'inputMode'> {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
    integer?: boolean;
    stripDecimals?: boolean;
    round?: boolean;
    raw?: boolean;
    keepFormat?: boolean;
    min?: number;
    max?: number;
    step?: number;
    clamp?: boolean;
    stepper?: boolean;
    keyboard?: boolean;
    value?: number | string | null;
    defaultValue?: number | string | null;
    onValueChange?: (value: number | null) => void;
}
export declare const InputNumber: React.ForwardRefExoticComponent<InputNumberProps & React.RefAttributes<HTMLInputElement>>;
