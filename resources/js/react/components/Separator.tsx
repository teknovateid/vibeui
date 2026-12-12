import * as React from 'react';
import { cn } from '../lib/cn';

export interface SeparatorProps extends React.HTMLAttributes<HTMLDivElement> {
    orientation?: 'horizontal' | 'vertical';
    text?: React.ReactNode;
    decorative?: boolean;
    ref?: React.Ref<HTMLDivElement>;
}

export function Separator({
    orientation = 'horizontal',
    text,
    decorative = false,
    ref,
    className,
    children,
    ...props
}: SeparatorProps) {
    if (orientation === 'vertical') {
        return (
            <div
                ref={ref}
                role={decorative ? 'none' : 'separator'}
                aria-orientation={decorative ? undefined : 'vertical'}
                className={cn('vibe-separator vibe-separator-vertical inline-block self-stretch w-px bg-border my-1 shrink-0', className)}
                {...props}
            />
        );
    }

    const hasText = text !== undefined && text !== null && text !== '';
    const hasChildren = children !== undefined && children !== null && children !== false && children !== '';
    const labelContent = hasText ? text : children;

    if (hasText || hasChildren) {
        return (
            <div
                ref={ref}
                role={decorative ? 'none' : undefined}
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
            ref={ref}
            role={decorative ? 'none' : 'separator'}
            aria-orientation={decorative ? undefined : 'horizontal'}
            className={cn('vibe-separator vibe-separator-horizontal w-full border-t border-border my-4 shrink-0', className)}
            {...props}
        />
    );
}
