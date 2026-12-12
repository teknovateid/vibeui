import * as React from 'react';
import { cn } from '../lib/cn';

export interface SeparatorProps extends React.HTMLAttributes<HTMLDivElement> {
    orientation?: 'horizontal' | 'vertical';
    text?: React.ReactNode;
}

export function Separator({
    orientation = 'horizontal',
    text,
    className,
    children,
    ...props
}: SeparatorProps) {
    if (orientation === 'vertical') {
        return (
            <div
                role="separator"
                aria-orientation="vertical"
                className={cn('vibe-separator vibe-separator-vertical inline-block self-stretch w-px bg-border my-1 shrink-0', className)}
                {...props}
            />
        );
    }

    const labelContent = text ?? children;
    if (labelContent) {
        return (
            <div
                role="separator"
                aria-orientation="horizontal"
                className={cn('vibe-separator vibe-separator-horizontal relative flex items-center w-full my-4 text-xs select-none', className)}
                {...props}
            >
                <div className="grow border-t border-border" aria-hidden="true" />
                <span className="shrink-0 px-3 text-muted-foreground font-medium uppercase tracking-wider text-[11px]">
                    {labelContent}
                </span>
                <div className="grow border-t border-border" aria-hidden="true" />
            </div>
        );
    }

    return (
        <div
            role="separator"
            aria-orientation="horizontal"
            className={cn('vibe-separator vibe-separator-horizontal w-full border-t border-border my-4 shrink-0', className)}
            {...props}
        />
    );
}
