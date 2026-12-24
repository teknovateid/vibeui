import * as React from 'react';
import { type BadgeVariant } from './Badge';
export type AccordionVariant = 'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted';
export type AccordionSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';
export interface AccordionProps extends React.HTMLAttributes<HTMLDivElement> {
    type?: 'single' | 'multiple';
    collapsible?: boolean;
    disabled?: boolean;
    variant?: AccordionVariant;
    size?: AccordionSize;
    chevron?: boolean;
    chevronPosition?: 'left' | 'right';
    value?: string | string[];
    selected?: string | string[];
    defaultValue?: string | string[];
    onValueChange?: (value: string | string[]) => void;
    animation?: boolean | 'auto';
}
export declare const Accordion: React.ForwardRefExoticComponent<AccordionProps & React.RefAttributes<HTMLDivElement>>;
export interface AccordionHeadingProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
    headingLevel?: 'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'div';
    subtitle?: React.ReactNode;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    chevron?: boolean;
    chevronPosition?: 'left' | 'right';
}
export declare const AccordionHeading: React.ForwardRefExoticComponent<AccordionHeadingProps & React.RefAttributes<HTMLButtonElement>>;
export declare const AccordionTrigger: React.ForwardRefExoticComponent<AccordionHeadingProps & React.RefAttributes<HTMLButtonElement>>;
export interface AccordionContentProps extends React.HTMLAttributes<HTMLDivElement> {
    forceMount?: boolean;
}
export declare const AccordionContent: React.ForwardRefExoticComponent<AccordionContentProps & React.RefAttributes<HTMLDivElement>>;
export declare const AccordionPanel: React.ForwardRefExoticComponent<AccordionContentProps & React.RefAttributes<HTMLDivElement>>;
export interface AccordionItemProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    value?: string;
    title?: React.ReactNode;
    subtitle?: React.ReactNode;
    icon?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    defaultOpen?: boolean;
    open?: boolean;
    disabled?: boolean;
    headingLevel?: 'h2' | 'h3' | 'h4' | 'h5' | 'h6' | 'div';
    children: React.ReactNode;
}
export declare const AccordionItem: React.ForwardRefExoticComponent<AccordionItemProps & React.RefAttributes<HTMLDivElement>>;
