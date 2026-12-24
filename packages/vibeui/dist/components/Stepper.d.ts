import * as React from 'react';
import { type ButtonSize, type ButtonVariant } from './Button';
export type StepperVariant = 'default' | 'dots' | 'progress' | 'cards' | 'pill';
export type StepperSize = 'sm' | 'md' | 'lg';
export type StepperOrientation = 'horizontal' | 'vertical';
export interface StepperStepItem {
    value?: string | number;
    title: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    completedIcon?: React.ReactNode;
    content?: React.ReactNode;
    disabled?: boolean;
    error?: boolean;
}
export interface StepperProps extends React.HTMLAttributes<HTMLDivElement> {
    steps?: StepperStepItem[];
    step?: number | string;
    value?: string | number;
    defaultStep?: number | string;
    default?: number | string;
    persist?: boolean;
    syncUrl?: boolean | string;
    onStepChange?: (step: number) => void;
    onValueChange?: (value: string) => void;
    onFinish?: () => void;
    variant?: StepperVariant;
    size?: StepperSize;
    orientation?: StepperOrientation;
    clickable?: boolean;
    linear?: boolean;
    animation?: boolean | 'auto';
}
export declare const Stepper: React.ForwardRefExoticComponent<StepperProps & React.RefAttributes<HTMLDivElement>>;
export declare const StepperHeader: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLElement> & React.RefAttributes<HTMLElement>>;
export interface StepperStepProps {
    step?: string | number;
    value?: string | number;
    indexOverride?: number;
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    completedIcon?: React.ReactNode;
    disabled?: boolean;
    error?: boolean;
    clickable?: boolean | null;
    className?: string;
    children?: React.ReactNode;
}
export declare const StepperStep: React.ForwardRefExoticComponent<StepperStepProps & React.RefAttributes<HTMLLIElement>>;
export declare const StepperPanels: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export interface StepperPanelProps extends React.HTMLAttributes<HTMLDivElement> {
    step?: string | number;
    value?: string | number;
    lazy?: boolean;
}
export declare const StepperPanel: React.ForwardRefExoticComponent<StepperPanelProps & React.RefAttributes<HTMLDivElement>>;
export declare const StepperActions: React.ForwardRefExoticComponent<React.HTMLAttributes<HTMLDivElement> & React.RefAttributes<HTMLDivElement>>;
export interface StepperPreviousProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: ButtonVariant;
    size?: ButtonSize;
    icon?: boolean;
}
export declare const StepperPrevious: React.ForwardRefExoticComponent<StepperPreviousProps & React.RefAttributes<HTMLButtonElement>>;
export interface StepperNextProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: ButtonVariant;
    size?: ButtonSize;
    icon?: boolean;
    hideOnLast?: boolean;
}
export declare const StepperNext: React.ForwardRefExoticComponent<StepperNextProps & React.RefAttributes<HTMLButtonElement>>;
export interface StepperFinishProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: ButtonVariant;
    size?: ButtonSize;
    icon?: boolean;
}
export declare const StepperFinish: React.ForwardRefExoticComponent<StepperFinishProps & React.RefAttributes<HTMLButtonElement>>;
