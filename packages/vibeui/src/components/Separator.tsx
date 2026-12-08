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
    ...props
}: SeparatorProps) {
    if (orientation === 'vertical') {
        return (
            <div
                role="separator"
                aria-orientation="vertical"
                className={cn('vibe-separator inline-block w-px self-stretch bg-border shrink-0', className)}
                {...props}
            />
        );
    }

    if (text) {
        return (
            <div
                role="separator"
                aria-orientation="horizontal"
                className={cn('vibe-separator flex items-center gap-3 w-full text-xs text-muted-foreground', className)}
                {...props}
            >
                <span className="flex-1 h-px bg-border" />
                <span className="shrink-0 font-medium">{text}</span>
                <span className="flex-1 h-px bg-border" />
            </div>
        );
    }

    return (
        <div
            role="separator"
            aria-orientation="horizontal"
            className={cn('vibe-separator h-px w-full bg-border shrink-0', className)}
            {...props}
        />
    );
}
