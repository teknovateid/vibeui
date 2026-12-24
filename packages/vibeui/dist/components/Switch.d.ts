import * as React from 'react';
import { type SharedChoiceGroupProps } from './ChoiceGroup';
import type { ControlSize, ControlVariant } from './Checkbox';
export interface SwitchProps extends Omit<React.InputHTMLAttributes<HTMLInputElement>, 'size' | 'type' | 'children'> {
    label?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    info?: React.ReactNode;
    size?: ControlSize;
    variant?: ControlVariant;
    labelPlacement?: 'right' | 'left' | 'justify';
    thumbContent?: React.ReactNode;
    onCheckedChange?: (checked: boolean) => void;
    wrapperClassName?: string;
}
export declare const Switch: React.ForwardRefExoticComponent<SwitchProps & React.RefAttributes<HTMLInputElement>>;
export type SwitchGroupAllProps = SwitchProps;
export declare const SwitchGroupAll: React.ForwardRefExoticComponent<SwitchProps & React.RefAttributes<HTMLInputElement>>;
export type SwitchGroupProps = SharedChoiceGroupProps;
export declare const SwitchGroup: React.ForwardRefExoticComponent<SharedChoiceGroupProps & React.RefAttributes<HTMLFieldSetElement>>;
