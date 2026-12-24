import * as React from 'react';
import type { ControlSize, ControlVariant } from './Checkbox';
export interface RangeMark {
    value: number;
    label: string;
}
export interface RangeProps {
    id?: string;
    name?: string;
    label?: React.ReactNode;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    min?: number;
    max?: number;
    step?: number;
    value?: number | [number, number];
    defaultValue?: number | [number, number];
    onValueChange?: (value: number | [number, number]) => void;
    size?: ControlSize;
    variant?: ControlVariant;
    showValue?: boolean;
    valuePrefix?: string;
    valueSuffix?: string;
    minLabel?: React.ReactNode;
    maxLabel?: React.ReactNode;
    marks?: boolean | Array<string | number | RangeMark> | Record<string | number, string>;
    checkpoints?: Array<number | RangeMark>;
    strict?: boolean;
    required?: boolean;
    disabled?: boolean;
    readOnly?: boolean;
    wrapperClassName?: string;
    className?: string;
}
export declare const Range: React.ForwardRefExoticComponent<RangeProps & React.RefAttributes<HTMLInputElement>>;
