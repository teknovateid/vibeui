import * as React from 'react';
import type { ControlSize, ControlVariant } from './Checkbox';
import type { ChoiceGroupColumns, ChoiceGroupOrientation } from './ChoiceGroup';
export interface RadioGroupProps extends React.HTMLAttributes<HTMLFieldSetElement> {
    name?: string;
    value?: string;
    defaultValue?: string;
    onValueChange?: (value: string) => void;
    label?: React.ReactNode;
    legend?: React.ReactNode;
    description?: React.ReactNode;
    required?: boolean;
    error?: string | boolean | null;
    errorName?: string;
    disabled?: boolean;
    orientation?: ChoiceGroupOrientation;
    columns?: ChoiceGroupColumns;
}
export declare const RadioGroup: React.ForwardRefExoticComponent<RadioGroupProps & React.RefAttributes<HTMLFieldSetElement>>;
export interface RadioProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'type'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    info?: React.ReactNode;
    size?: ControlSize;
    variant?: ControlVariant;
    color?: ControlVariant;
    card?: boolean;
    indicator?: boolean;
    hideIndicator?: boolean;
    wrapperClassName?: string;
}
export declare const Radio: React.ForwardRefExoticComponent<RadioProps & React.RefAttributes<HTMLInputElement>>;
