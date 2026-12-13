import * as React from 'react';
import { cn } from '../lib/cn';
import { Badge, type BadgeVariant } from './Badge';
import { Card, type CardPadding, type CardVariant } from './Card';
import { ButtonGroup, Button } from './Button';

const VALID_TITLE_TAGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span'] as const;
export type GridListTitleTag = (typeof VALID_TITLE_TAGS)[number];

export interface GridListProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    title?: React.ReactNode;
    description?: React.ReactNode;
    badge?: React.ReactNode;
    badgeVariant?: BadgeVariant;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    layout?: 'grid' | 'list';
    defaultLayout?: 'grid' | 'list';
    onLayoutChange?: (layout: 'grid' | 'list') => void;
    persist?: boolean;
    showSwitcher?: boolean;
    gridClassName?: string;
    listClassName?: string;
}

export const GridList = React.forwardRef<HTMLDivElement, GridListProps>(function GridList(
    {
        id,
        title,
        description,
        badge,
        badgeVariant = 'secondary',
        header,
        actions,
        layout: controlledLayout,
        defaultLayout = 'list',
        onLayoutChange,
        persist = false,
        showSwitcher = true,
        gridClassName = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4',
        listClassName = 'flex flex-col gap-4',
        className,
        children,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const listId = id ?? `vibe-grid-list-${reactId}`;
    const storageKey = persist ? `vibe-grid-list:${listId}` : null;
    const isControlled = controlledLayout !== undefined;

    const [uncontrolledLayout, setUncontrolledLayout] = React.useState<'grid' | 'list'>(() => {
        if (!storageKey || typeof window === 'undefined') return defaultLayout;
        try {
            const val = window.localStorage.getItem(storageKey);
            return val === 'grid' || val === 'list' ? val : defaultLayout;
        } catch {
            return defaultLayout;
        }
    });

    const layout = isControlled ? controlledLayout : uncontrolledLayout;

    const changeLayout = (next: 'grid' | 'list') => {
        if (!isControlled) setUncontrolledLayout(next);
        onLayoutChange?.(next);
        if (storageKey && typeof window !== 'undefined') {
            try {
                window.localStorage.setItem(storageKey, next);
            } catch {
                // ignore
            }
        }
    };

    const activeBtnCls = 'bg-muted text-card-foreground shadow-2xs font-semibold ring-1 ring-border/60';
    const inactiveBtnCls = 'text-muted-foreground hover:text-card-foreground hover:bg-muted/50 font-medium';
    const baseBtnCls = 'inline-flex items-center gap-1.5 px-3 py-1.5 text-xs transition-all duration-200 rounded-md';

    return (
        <div ref={ref} className={cn('vibe-grid-list w-full mx-auto', className)} {...props}>
            {header || title || description || badge || actions || showSwitcher ? (
                <div className="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
                    <div className="w-full min-w-0">
                        {header ? (
                            header
                        ) : title || description || badge ? (
                            <div className="space-y-1 min-w-0">
                                {(title || badge) ? (
                                    <div className="flex items-center gap-2">
                                        {title ? <h3 className="text-base sm:text-lg font-semibold text-foreground tracking-tight">{title}</h3> : null}
                                        {badge ? <Badge variant={badgeVariant} size="sm" className="rounded-full">{badge}</Badge> : null}
                                    </div>
                                ) : null}
                                {description ? <p className="text-xs sm:text-sm text-muted-foreground">{description}</p> : null}
                            </div>
                        ) : null}
                    </div>

                    <div className="flex items-center gap-2 shrink-0 sm:ml-auto">
                        {actions ? <div className="flex items-center gap-2">{actions}</div> : null}
                        {showSwitcher ? (
                            <ButtonGroup variant="surface" size="md" className="rounded-lg shrink-0" aria-label="Grid / List">
                                <Button
                                    type="button"
                                    size="sm"
                                    variant="plain"
                                    aria-label="Grid layout"
                                    aria-pressed={layout === 'grid'}
                                    onClick={() => changeLayout('grid')}
                                    className={cn(baseBtnCls, layout === 'grid' ? activeBtnCls : inactiveBtnCls)}
                                >
                                    <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <rect width="7" height="7" x="3" y="3" rx="2" />
                                        <rect width="7" height="7" x="14" y="3" rx="2" />
                                        <rect width="7" height="7" x="3" y="14" rx="2" />
                                        <rect width="7" height="7" x="14" y="14" rx="2" />
                                    </svg>
                                    <span>Grid</span>
                                </Button>
                                <Button
                                    type="button"
                                    size="sm"
                                    variant="plain"
                                    aria-label="List layout"
                                    aria-pressed={layout === 'list'}
                                    onClick={() => changeLayout('list')}
                                    className={cn(baseBtnCls, layout === 'list' ? activeBtnCls : inactiveBtnCls)}
                                >
                                    <svg className="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                        <path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01" />
                                    </svg>
                                    <span>List</span>
                                </Button>
                            </ButtonGroup>
                        ) : null}
                    </div>
                </div>
            ) : null}

            <div className={layout === 'grid' ? gridClassName : listClassName}>{children}</div>
        </div>
    );
});

GridList.displayName = 'GridList';

export interface GridListCardProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    variant?: CardVariant;
    padding?: CardPadding;
    hover?: boolean;
    title?: React.ReactNode;
    titleTag?: GridListTitleTag;
    description?: React.ReactNode;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    footer?: React.ReactNode;
}

export const GridListCard = React.forwardRef<HTMLDivElement, GridListCardProps>(function GridListCard(
    {
        variant = 'default',
        padding = 'sm',
        hover = true,
        title,
        titleTag = 'h4',
        description,
        header,
        actions,
        footer,
        className,
        children,
        ...props
    },
    ref,
) {
    const TitleTag = VALID_TITLE_TAGS.includes(titleTag) ? titleTag : 'h4';
    return (
        <Card
            ref={ref}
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
                            {title ? <TitleTag className="font-semibold text-sm text-foreground tracking-tight">{title}</TitleTag> : null}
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
});

GridListCard.displayName = 'GridListCard';

export const GridListItem = React.forwardRef<HTMLDivElement, GridListCardProps>(function GridListItem(
    { className, ...props },
    ref,
) {
    return <GridListCard ref={ref} className={cn('vibe-grid-list-item', className)} {...props} />;
});

GridListItem.displayName = 'GridListItem';

export interface GridListEmptyProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    icon?: React.ReactNode;
}

export const GridListEmpty = React.forwardRef<HTMLDivElement, GridListEmptyProps>(function GridListEmpty(
    {
        title = 'No data available',
        description,
        icon,
        className,
        children,
        ...props
    },
    ref,
) {
    return (
        <Card
            ref={ref}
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
});

GridListEmpty.displayName = 'GridListEmpty';
