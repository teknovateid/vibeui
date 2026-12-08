import * as React from 'react';
import { cn } from '../lib/cn';

export interface GridProps extends React.HTMLAttributes<HTMLDivElement> {
    cols?: 1 | 2 | 3 | 4 | 6 | 12;
    gap?: '2' | '3' | '4' | '6';
}

const GRID_COLS: Record<NonNullable<GridProps['cols']>, string> = {
    1: 'grid-cols-1',
    2: 'grid-cols-1 sm:grid-cols-2',
    3: 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
    4: 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
    6: 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6',
    12: 'grid-cols-1 md:grid-cols-12',
};

const GRID_GAPS: Record<NonNullable<GridProps['gap']>, string> = {
    '2': 'gap-2',
    '3': 'gap-3',
    '4': 'gap-4',
    '6': 'gap-6',
};

export function Grid({ cols = 3, gap = '4', className, children, ...props }: GridProps) {
    return (
        <div
            className={cn('vibe-grid grid w-full', GRID_COLS[cols] ?? GRID_COLS[3], GRID_GAPS[gap] ?? GRID_GAPS['4'], className)}
            {...props}
        >
            {children}
        </div>
    );
}

export interface GridItemProps extends React.HTMLAttributes<HTMLDivElement> {
    colSpan?: 1 | 2 | 3 | 4 | 6 | 8 | 12;
}

const COL_SPANS: Record<NonNullable<GridItemProps['colSpan']>, string> = {
    1: 'md:col-span-1',
    2: 'md:col-span-2',
    3: 'md:col-span-3',
    4: 'md:col-span-4',
    6: 'md:col-span-6',
    8: 'md:col-span-8',
    12: 'md:col-span-12',
};

export function GridItem({ colSpan, className, children, ...props }: GridItemProps) {
    return (
        <div
            className={cn(
                'vibe-grid-card rounded-xl border border-border bg-card p-4 text-card-foreground shadow-xs',
                colSpan && COL_SPANS[colSpan],
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
}
