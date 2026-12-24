import * as React from 'react';
import { type SharedChoiceGroupProps } from './ChoiceGroup';
export type ControlSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export type ControlVariant = 'primary' | 'secondary' | 'success' | 'warning' | 'danger' | 'destructive' | 'info';
export interface CheckboxProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'type'> {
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
    indeterminate?: boolean;
    onCheckedChange?: (checked: boolean) => void;
    wrapperClassName?: string;
}
export declare const Checkbox: React.ForwardRefExoticComponent<CheckboxProps & React.RefAttributes<HTMLInputElement>>;
export type CheckboxGroupAllProps = CheckboxProps;
export declare const CheckboxGroupAll: React.ForwardRefExoticComponent<CheckboxProps & React.RefAttributes<HTMLInputElement>>;
export type CheckboxGroupProps = SharedChoiceGroupProps;
export declare const CheckboxGroup: React.ForwardRefExoticComponent<SharedChoiceGroupProps & React.RefAttributes<HTMLFieldSetElement>>;
