import * as React from 'react';
import { type InputProps } from './Input';
export interface InputCurrencyProps extends Omit<InputProps, 'type' | 'value' | 'defaultValue' | 'onChange' | 'inputMode'> {
    thousandSeparator?: string;
    decimalSeparator?: string;
    precision?: number;
    allowNegative?: boolean;
    integer?: boolean;
    stripDecimals?: boolean;
    round?: boolean;
    raw?: boolean;
    keepFormat?: boolean;
    value?: string | number | null;
    defaultValue?: string | number | null;
    onValueChange?: (raw: string, numeric: number | null) => void;
}
export declare const InputCurrency: React.ForwardRefExoticComponent<InputCurrencyProps & React.RefAttributes<HTMLInputElement>>;
