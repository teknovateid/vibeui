import * as React from 'react';
export type TooltipPosition = 'top' | 'bottom' | 'left' | 'right';
export type TooltipVariant = 'default' | 'surface';
export interface TooltipProps {
    id?: string;
    content: React.ReactNode;
    position?: TooltipPosition;
    variant?: TooltipVariant;
    delay?: number;
    offset?: number;
    arrow?: boolean;
    toggletip?: boolean;
    disabled?: boolean;
    open?: boolean;
    defaultOpen?: boolean;
    onOpenChange?: (open: boolean) => void;
    className?: string;
    panelClassName?: string;
    children: React.ReactNode;
}
export declare function Tooltip({ id, content, position, variant, delay, offset, arrow, toggletip, disabled, open: controlledOpen, defaultOpen, onOpenChange, className, panelClassName, children, }: TooltipProps): React.JSX.Element;
