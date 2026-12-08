import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge } from './Badge';
import { ButtonGroup, Button } from './Button';

export interface GridListProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    badge?: React.ReactNode;
    actions?: React.ReactNode;
    defaultLayout?: 'grid' | 'list';
    showSwitcher?: boolean;
    gridClassName?: string;
    listClassName?: string;
}

export function GridList({
    title,
    description,
    badge,
    actions,
    defaultLayout = 'grid',
    showSwitcher = true,
    gridClassName = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4',
    listClassName = 'flex flex-col gap-3',
    className,
    children,
    ...props
}: GridListProps) {
    const [layout, setLayout] = React.useState<'grid' | 'list'>(defaultLayout);

    return (
        <div className={cn('vibe-grid-list w-full space-y-4', className)} {...props}>
            {title || description || actions || showSwitcher ? (
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div className="space-y-0.5">
                        {title ? (
                            <div className="flex items-center gap-2">
                                <h3 className="text-base font-semibold text-foreground">{title}</h3>
                                {badge ? <Badge variant="secondary" size="xs">{badge}</Badge> : null}
                            </div>
                        ) : null}
                        {description ? <p className="text-xs text-muted-foreground">{description}</p> : null}
                    </div>

                    <div className="flex items-center gap-2">
                        {actions}
                        {showSwitcher ? (
                            <ButtonGroup variant="surface">
                                <Button
                                    size="icon-sm"
                                    variant={layout === 'grid' ? 'primary' : 'ghost'}
                                    aria-label="Grid layout"
                                    aria-pressed={layout === 'grid'}
                                    onClick={() => setLayout('grid')}
                                >
                                    ⊞
                                </Button>
                                <Button
                                    size="icon-sm"
                                    variant={layout === 'list' ? 'primary' : 'ghost'}
                                    aria-label="List layout"
                                    aria-pressed={layout === 'list'}
                                    onClick={() => setLayout('list')}
                                >
                                    ☰
                                </Button>
                            </ButtonGroup>
                        ) : null}
                    </div>
                </div>
            ) : null}

            <div className={layout === 'grid' ? gridClassName : listClassName}>{children}</div>
        </div>
    );
}
