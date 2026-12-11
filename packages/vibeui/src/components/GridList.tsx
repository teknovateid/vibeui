import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge, type BadgeVariant } from './Badge';
import { Card, type CardPadding, type CardVariant } from './Card';
import { ButtonGroup, Button } from './Button';

export interface GridListProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    title?: React.ReactNode;
    description?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    actions?: React.ReactNode;
    defaultLayout?: 'grid' | 'list';
    persist?: boolean;
    showSwitcher?: boolean;
    gridClassName?: string;
    listClassName?: string;
}

export function GridList({
    id,
    title,
    description,
    badge,
    badgeVariant = 'secondary',
    actions,
    defaultLayout = 'list',
    persist = false,
    showSwitcher = true,
    gridClassName = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4',
    listClassName = 'flex flex-col gap-3',
    className,
    children,
    ...props
}: GridListProps) {
    const reactId = React.useId();
    const listId = id ?? `vibe-grid-list-${reactId}`;
    const storageKey = persist ? `vibe-grid-list:${listId}` : null;

    const [layout, setLayout] = React.useState<'grid' | 'list'>(() => {
        if (!storageKey || typeof window === 'undefined') return defaultLayout;
        try {
            const val = window.localStorage.getItem(storageKey);
            return val === 'grid' || val === 'list' ? val : defaultLayout;
        } catch {
            return defaultLayout;
        }
    });

    const changeLayout = (next: 'grid' | 'list') => {
        setLayout(next);
        if (storageKey && typeof window !== 'undefined') {
            try {
                window.localStorage.setItem(storageKey, next);
            } catch {
                // ignore
            }
        }
    };

    return (
        <div className={cn('vibe-grid-list w-full space-y-4', className)} {...props}>
            {title || description || actions || showSwitcher ? (
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div className="space-y-0.5">
                        {title ? (
                            <div className="flex items-center gap-2">
                                <h3 className="text-base sm:text-lg font-semibold text-foreground tracking-tight">{title}</h3>
                                {badge ? <Badge variant={badgeVariant} size="sm" className="rounded-full">{badge}</Badge> : null}
                            </div>
                        ) : null}
                        {description ? <p className="text-xs sm:text-sm text-muted-foreground">{description}</p> : null}
                    </div>

                    <div className="flex items-center gap-2">
                        {actions}
                        {showSwitcher ? (
                            <ButtonGroup variant="surface" aria-label="Grid or List view">
                                <Button
                                    size="icon-sm"
                                    variant={layout === 'grid' ? 'primary' : 'ghost'}
                                    aria-label="Grid layout"
                                    aria-pressed={layout === 'grid'}
                                    onClick={() => changeLayout('grid')}
                                >
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <rect width="7" height="7" x="3" y="3" rx="1" />
                                        <rect width="7" height="7" x="14" y="3" rx="1" />
                                        <rect width="7" height="7" x="14" y="14" rx="1" />
                                        <rect width="7" height="7" x="3" y="14" rx="1" />
                                    </svg>
                                </Button>
                                <Button
                                    size="icon-sm"
                                    variant={layout === 'list' ? 'primary' : 'ghost'}
                                    aria-label="List layout"
                                    aria-pressed={layout === 'list'}
                                    onClick={() => changeLayout('list')}
                                >
                                    <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                    </svg>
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

export interface GridListCardProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: CardVariant;
    padding?: CardPadding;
    hover?: boolean;
    title?: React.ReactNode;
    description?: React.ReactNode;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    footer?: React.ReactNode;
}

export function GridListCard({
    variant = 'default',
    padding = 'sm',
    hover = true,
    title,
    description,
    header,
    actions,
    footer,
    className,
    children,
    ...props
}: GridListCardProps) {
    return (
        <Card
            variant={variant}
            padding={padding}
            className={cn(
                'vibe-grid-list-card transition-all duration-200',
                hover && 'hover:shadow-xs hover:border-border/80',
                className,
            )}
            {...props}
        >
            {(title || description || header || actions) && (
                <div className="flex items-start justify-between gap-3 mb-2">
                    {header ?? (
                        <div className="space-y-1 min-w-0">
                            {title ? <h4 className="font-semibold text-sm text-foreground tracking-tight">{title}</h4> : null}
                            {description ? <p className="text-xs text-muted-foreground leading-relaxed">{description}</p> : null}
                        </div>
                    )}
                    {actions ? <div className="shrink-0 flex items-center gap-2">{actions}</div> : null}
                </div>
            )}

            {children}

            {footer ? (
                <div className="pt-3 mt-3 border-t border-border/50 flex items-center justify-between text-xs text-muted-foreground">
                    {footer}
                </div>
            ) : null}
        </Card>
    );
}

export function GridListItem({ className, ...props }: GridListCardProps) {
    return <GridListCard className={cn('vibe-grid-list-item', className)} {...props} />;
}

export interface GridListEmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
}

export function GridListEmpty({
    title = 'No data available',
    description,
    icon,
    className,
    children,
    ...props
}: GridListEmptyProps) {
    return (
        <Card
            variant="outline"
            padding="lg"
            className={cn('vibe-grid-list-empty w-full text-center py-12', className)}
            {...props}
        >
            <div className="flex flex-col items-center justify-center gap-2 max-w-sm mx-auto">
                <div className="size-10 rounded-full bg-muted flex items-center justify-center text-muted-foreground/70 mb-1">
                    {icon ?? (
                        <svg className="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                            <circle cx="11.5" cy="11.5" r="9.5" />
                            <path d="M18.5 18.5L22 22" />
                        </svg>
                    )}
                </div>
                <p className="text-sm font-semibold text-foreground">{title}</p>
                {description ? <p className="text-xs text-muted-foreground leading-relaxed">{description}</p> : null}
                {children ? <div className="mt-2">{children}</div> : null}
            </div>
        </Card>
    );
}
