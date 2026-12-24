import * as React from 'react';
import type { ControlSize, ControlVariant } from './Checkbox';
export type ChoiceGroupMode = 'checkbox' | 'switch';
export type ChoiceGroupOrientation = 'vertical' | 'horizontal' | 'grid';
export type ChoiceGroupColumns = 1 | 2 | 3 | 4;
export interface RegisteredChoiceItem {
    id: string;
    inputRef: React.RefObject<HTMLInputElement | null>;
    getValue: () => string | undefined;
    isDisabled: () => boolean;
    getCheckedProp: () => boolean | undefined;
}
export interface ChoiceGroupContextValue {
    mode: ChoiceGroupMode;
    disabled: boolean;
    hasValueControl: boolean;
    values: string[];
    toggleValue: (itemValue: string, nextChecked: boolean) => void;
    registerItem: (item: RegisteredChoiceItem) => () => void;
    notifyItemChange: () => void;
    allChecked: boolean;
    indeterminate: boolean;
    toggleAll: (nextChecked: boolean) => void;
    variant: ControlVariant;
    size: ControlSize;
    labelPlacement: 'right' | 'left' | 'justify';
}
export declare function useChoiceGroupContext(): ChoiceGroupContextValue | null;
export declare function useChoiceGroupItem({ inputRef, value, checkedProp, disabled, isGroupAll, onChange, onCheckedChange, }: {
    inputRef: React.RefObject<HTMLInputElement | null>;
    value: string | number | readonly string[] | undefined;
    checkedProp: boolean | undefined;
    disabled: boolean;
    isGroupAll: boolean;
    onChange?: (event: React.ChangeEvent<HTMLInputElement>) => void;
    onCheckedChange?: (checked: boolean) => void;
}): {
    group: ChoiceGroupContextValue | null;
    resolvedDisabled: boolean;
    resolvedChecked: boolean | undefined;
    resolvedIndeterminate: boolean | undefined;
    handleChange: (event: React.ChangeEvent<HTMLInputElement>) => void;
};
export interface SharedChoiceGroupProps extends Omit<React.HTMLAttributes<HTMLFieldSetElement>, 'defaultValue' | 'value'> {
    name?: string;
    label?: React.ReactNode;
    legend?: React.ReactNode;
    description?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    orientation?: ChoiceGroupOrientation;
    columns?: ChoiceGroupColumns;
    required?: boolean;
    disabled?: boolean;
    value?: string[];
    defaultValue?: string[];
    onValueChange?: (values: string[]) => void;
    checkAll?: boolean | string;
    checkAllLabel?: React.ReactNode;
    checkAllDescription?: React.ReactNode;
    variant?: ControlVariant;
    size?: ControlSize;
    labelPlacement?: 'right' | 'left' | 'justify';
}
interface ChoiceGroupBaseProps extends SharedChoiceGroupProps {
    mode: ChoiceGroupMode;
    baseClassName: string;
    renderAllControl: (props: {
        label: React.ReactNode;
        description?: React.ReactNode;
        variant: ControlVariant;
        size: ControlSize;
        labelPlacement: 'right' | 'left' | 'justify';
        disabled: boolean;
    }) => React.ReactNode;
}
export declare const ChoiceGroupBase: React.ForwardRefExoticComponent<ChoiceGroupBaseProps & React.RefAttributes<HTMLFieldSetElement>>;
export {};
