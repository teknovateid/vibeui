import * as React from 'react';
export interface FieldLabelProps {
    labelId?: string;
    htmlFor?: string;
    label?: React.ReactNode;
    required?: boolean;
    description?: React.ReactNode;
    descriptionId?: string;
    labelClassName?: string;
    descriptionClassName?: string;
}
export declare function FieldLabel({ labelId, htmlFor, label, required, description, descriptionId, labelClassName, descriptionClassName, }: FieldLabelProps): React.JSX.Element | null;
export interface FieldMessageProps {
    id?: string;
    error?: string | boolean | null;
    info?: React.ReactNode;
    marginClassName?: string;
    className?: string;
}
export declare function FieldMessage({ id, error, info, marginClassName, className, }: FieldMessageProps): React.JSX.Element | null;
export declare function buildDescribedBy(id: string, options: {
    error?: string | boolean | null;
    description?: React.ReactNode;
    info?: React.ReactNode;
}): string | undefined;
