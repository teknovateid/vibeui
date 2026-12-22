import * as React from 'react';
import { cn } from '../lib/cn';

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

export function FieldLabel({
    labelId,
    htmlFor,
    label,
    required = false,
    description,
    descriptionId,
    labelClassName,
    descriptionClassName,
}: FieldLabelProps) {
    if (!label && !description) {
        return null;
    }

    return (
        <>
            {label ? (
                <label
                    id={labelId}
                    htmlFor={htmlFor}
                    className={cn(
                        'block text-xs font-semibold text-foreground mb-1.5 select-none',
                        labelClassName,
                    )}
                >
                    {label}
                    {required ? (
                        <span className="text-destructive font-bold ml-0.5" aria-hidden="true">
                            *
                        </span>
                    ) : null}
                </label>
            ) : null}
            {description ? (
                <p
                    id={descriptionId}
                    className={cn('mb-1.5 text-xs text-muted-foreground', descriptionClassName)}
                >
                    {description}
                </p>
            ) : null}
        </>
    );
}

export interface FieldMessageProps {
    id?: string;
    error?: string | boolean | null;
    info?: React.ReactNode;
    marginClassName?: string;
    className?: string;
}

export function FieldMessage({
    id,
    error,
    info,
    marginClassName = 'mt-1.5',
    className,
}: FieldMessageProps) {
    const errorMessage = typeof error === 'string' && error.trim() !== '' ? error : null;

    if (errorMessage) {
        return (
            <p
                id={id ? `${id}-error` : undefined}
                role="alert"
                className={cn(
                    marginClassName,
                    'text-xs font-medium text-destructive flex items-center gap-1',
                    className,
                )}
            >
                <svg
                    className="size-3.5 shrink-0"
                    aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="1.5"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                >
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="7.5" x2="12" y2="12.75" />
                    <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
                </svg>
                <span>{errorMessage}</span>
            </p>
        );
    }

    if (info !== undefined && info !== null && info !== '') {
        return (
            <p id={id ? `${id}-info` : undefined} className={cn(marginClassName, 'text-xs text-muted-foreground')}>
                {info}
            </p>
        );
    }

    return null;
}

export function buildDescribedBy(
    id: string,
    options: { error?: string | boolean | null; description?: React.ReactNode; info?: React.ReactNode },
): string | undefined {
    const ids: string[] = [];
    const hasErrorMessage = typeof options.error === 'string' && options.error.trim() !== '';

    if (hasErrorMessage) {
        ids.push(`${id}-error`);
    }

    if (options.description !== undefined && options.description !== null && options.description !== '') {
        ids.push(`${id}-description`);
    }

    if (options.info !== undefined && options.info !== null && options.info !== '' && !hasErrorMessage) {
        ids.push(`${id}-info`);
    }

    return ids.length > 0 ? ids.join(' ') : undefined;
}
