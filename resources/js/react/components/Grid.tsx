import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { Empty, type EmptyProps } from './Empty';

export interface GridContextValue {
    cols: number;
    reorderable: boolean;
    resizable: boolean;
    dragHandle: 'hover' | 'visible' | 'hidden';
    order: string[];
    spans: Record<string, number>;
    draggingId: string | null;
    dragOverId: string | null;
    registerItem: (id: string, defaultSpan: number) => void;
    startDrag: (id: string) => void;
    dragOver: (id: string) => void;
    endDrag: () => void;
    dropOn: (targetId: string) => void;
    resizeSpan: (id: string, nextSpan: number) => void;
    resetLayout: () => void;
}

const GridContext = React.createContext<GridContextValue | null>(null);

export function useGrid() {
    return React.useContext(GridContext);
}

export interface GridProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange'> {
    cols?: 1 | 2 | 3 | 4 | 6 | 12;
    gap?: '2' | '3' | '4' | '6' | '8';
    responsive?: boolean;
    reorderable?: boolean;
    resizable?: boolean;
    persist?: boolean;
    storageKey?: string;
    dragHandle?: 'hover' | 'visible' | 'hidden';
}

const GRID_GAPS: Record<NonNullable<GridProps['gap']>, string> = {
    '2': 'gap-2',
    '3': 'gap-3',
    '4': 'gap-4',
    '6': 'gap-6',
    '8': 'gap-8',
};

const VALID_TITLE_TAGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span'] as const;
export type GridTitleTag = (typeof VALID_TITLE_TAGS)[number];

export const Grid = React.forwardRef<HTMLDivElement, GridProps>(function Grid(
    {
        id,
        cols = 12,
        gap = '4',
        responsive = true,
        reorderable = false,
        resizable = false,
        persist = true,
        storageKey,
        dragHandle = 'hover',
        className,
        style,
        children,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const gridId = id ?? `vibe-grid-${reactId}`;
    const resolvedStorageKey = persist ? (storageKey ?? `vibe-grid:${gridId}`) : null;

    const [order, setOrder] = React.useState<string[]>(() => {
        if (!resolvedStorageKey || typeof window === 'undefined') return [];
        try {
            const raw = window.localStorage.getItem(resolvedStorageKey);
            const parsed = raw ? JSON.parse(raw) : null;
            return Array.isArray(parsed?.order) ? parsed.order : [];
        } catch {
            return [];
        }
    });
    const [spans, setSpans] = React.useState<Record<string, number>>(() => {
        if (!resolvedStorageKey || typeof window === 'undefined') return {};
        try {
            const raw = window.localStorage.getItem(resolvedStorageKey);
            const parsed = raw ? JSON.parse(raw) : null;
            return parsed?.spans && typeof parsed.spans === 'object' ? parsed.spans : {};
        } catch {
            return {};
        }
    });
    const [draggingId, setDraggingId] = React.useState<string | null>(null);
    const [dragOverId, setDragOverId] = React.useState<string | null>(null);
    const defaultsRef = React.useRef<Record<string, number>>({});

    React.useEffect(() => {
        if (!resolvedStorageKey || typeof window === 'undefined') return;
        try {
            window.localStorage.setItem(resolvedStorageKey, JSON.stringify({ order, spans }));
        } catch {
            // ignore
        }
    }, [order, resolvedStorageKey, spans]);

    const registerItem = React.useCallback((itemId: string, defaultSpan: number) => {
        defaultsRef.current[itemId] = defaultSpan;
        setOrder((prev) => (prev.includes(itemId) ? prev : [...prev, itemId]));
    }, []);

    const dropOn = React.useCallback(
        (targetId: string) => {
            if (!draggingId || draggingId === targetId) return;
            setOrder((prev) => {
                const list = [...prev];
                const from = list.indexOf(draggingId);
                const to = list.indexOf(targetId);
                if (from === -1 || to === -1) return prev;
                const [moved] = list.splice(from, 1);
                list.splice(to, 0, moved);
                return list;
            });
            setDraggingId(null);
            setDragOverId(null);
        },
        [draggingId],
    );

    const resizeSpan = React.useCallback((itemId: string, nextSpan: number) => {
        setSpans((prev) => ({ ...prev, [itemId]: nextSpan }));
    }, []);

    const resetLayout = React.useCallback(() => {
        setOrder(Object.keys(defaultsRef.current));
        setSpans({});
        if (resolvedStorageKey && typeof window !== 'undefined') {
            try {
                window.localStorage.removeItem(resolvedStorageKey);
            } catch {
                // ignore
            }
        }
    }, [resolvedStorageKey]);

    const ctxValue = React.useMemo<GridContextValue>(
        () => ({
            cols,
            reorderable,
            resizable,
            dragHandle,
            order,
            spans,
            draggingId,
            dragOverId,
            registerItem,
            startDrag: (itemId) => setDraggingId(itemId),
            dragOver: (itemId) => setDragOverId(itemId),
            endDrag: () => {
                setDraggingId(null);
                setDragOverId(null);
            },
            dropOn,
            resizeSpan,
            resetLayout,
        }),
        [cols, dragHandle, dragOverId, draggingId, dropOn, order, registerItem, reorderable, resetLayout, resizable, resizeSpan, spans],
    );

    return (
        <GridContext.Provider value={ctxValue}>
            <div
                ref={ref}
                id={gridId}
                style={{ '--grid-cols': cols, ...style } as React.CSSProperties}
                className={cn(
                    'vibe-grid vibe-grid-board grid w-full relative transition-all duration-150',
                    responsive && 'vibe-grid-responsive',
                    GRID_GAPS[gap] ?? GRID_GAPS['4'],
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </GridContext.Provider>
    );
});

Grid.displayName = 'Grid';

export interface GridItemProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    colSpan?: 1 | 2 | 3 | 4 | 6 | 8 | 12;
    rowSpan?: number;
    title?: React.ReactNode;
    description?: React.ReactNode;
    variant?: 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
    padding?: 'none' | 'sm' | 'default' | 'lg';
}

export const GridItem = React.forwardRef<HTMLDivElement, GridItemProps>(function GridItem(
    {
        colSpan,
        rowSpan = 1,
        title,
        description,
        variant = 'default',
        padding = 'default',
        className,
        style,
        children,
        ...props
    },
    ref,
) {
    const variantCls =
        variant === 'outline'
            ? 'bg-transparent border border-border shadow-none'
            : variant === 'flat' || variant === 'muted'
              ? 'bg-muted/50 border-transparent shadow-none'
              : variant === 'elevated'
                ? 'bg-card border border-border/80 shadow-md'
                : 'bg-card border border-border shadow-2xs';

    const padCls =
        padding === 'none'
            ? 'p-0'
            : padding === 'sm'
              ? 'p-3 sm:p-4'
              : padding === 'lg'
                ? 'p-6 sm:p-8'
                : 'p-4 sm:p-5';

    return (
        <div
            ref={ref}
            style={
                {
                    ...(colSpan !== undefined
                        ? { '--vibe-col-span': colSpan, gridColumn: `span var(--vibe-col-span, ${colSpan})` }
                        : {}),
                    ...(rowSpan !== 1
                        ? { '--vibe-row-span': rowSpan, gridRow: `span var(--vibe-row-span, ${rowSpan})` }
                        : {}),
                    ...style,
                } as React.CSSProperties
            }
            className={cn(
                'vibe-grid-card vibe-grid-item group relative flex flex-col min-w-0 text-card-foreground overflow-hidden select-text',
                colSpan !== undefined && `vibe-grid-col-span-${colSpan}`,
                variantCls,
                padCls,
                className,
            )}
            {...props}
        >
            {(title || description) ? (
                <div className="mb-2 min-w-0">
                    {title ? <h3 className="text-sm font-semibold text-foreground tracking-tight truncate">{title}</h3> : null}
                    {description ? <p className="text-xs text-muted-foreground truncate">{description}</p> : null}
                </div>
            ) : null}
            {children}
        </div>
    );
});

GridItem.displayName = 'GridItem';

export interface GridCardProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    title?: React.ReactNode;
    titleTag?: GridTitleTag;
    description?: React.ReactNode;
    header?: React.ReactNode;
    actions?: React.ReactNode;
    footer?: React.ReactNode;
    colSpan?: number;
    rowSpan?: number;
    minColSpan?: number;
    maxColSpan?: number;
    resizable?: boolean;
    reorderable?: boolean;
    dragHandle?: 'hover' | 'visible' | 'hidden';
    variant?: 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
    padding?: 'none' | 'sm' | 'default' | 'lg';
}

export const GridCard = React.forwardRef<HTMLDivElement, GridCardProps>(function GridCard(
    {
        id,
        title,
        titleTag = 'h3',
        description,
        header,
        actions,
        footer,
        colSpan = 4,
        rowSpan = 1,
        minColSpan = 2,
        maxColSpan = 12,
        resizable: cardResizable = true,
        reorderable: cardReorderable = true,
        dragHandle: cardDragHandle,
        variant = 'default',
        padding = 'default',
        className,
        style,
        children,
        ...props
    },
    ref,
) {
    const reactId = React.useId();
    const cardId = id ?? `card-${reactId}`;
    const grid = useGrid();

    React.useEffect(() => {
        grid?.registerItem(cardId, colSpan);
    }, [cardId, colSpan, grid]);

    const currentSpan = grid?.spans[cardId] ?? colSpan;
    const orderIdx = grid ? grid.order.indexOf(cardId) : -1;
    const canReorder = Boolean(grid?.reorderable && cardReorderable);
    const canResize = Boolean(grid?.resizable && cardResizable);
    const effectiveDragHandle = cardDragHandle ?? grid?.dragHandle ?? 'hover';
    const isDragged = grid?.draggingId === cardId;
    const isDragOver = grid?.dragOverId === cardId && grid?.draggingId !== cardId;
    const lockType =
        grid && (!cardReorderable || !cardResizable)
            ? !cardReorderable && !cardResizable
                ? 'both'
                : !cardReorderable
                  ? 'reorder'
                  : 'resize'
            : 'none';
    const TitleTag = VALID_TITLE_TAGS.includes(titleTag) ? titleTag : 'h3';

    const variantCls =
        variant === 'outline'
            ? 'bg-transparent border border-border shadow-none'
            : variant === 'flat' || variant === 'muted'
              ? 'bg-muted/50 border-transparent shadow-none'
              : variant === 'elevated'
                ? 'bg-card border border-border/80 shadow-md'
                : 'bg-card border border-border shadow-2xs';

    const bodyPadding =
        padding === 'none'
            ? 'p-0'
            : padding === 'sm'
              ? 'p-3 sm:p-4'
              : padding === 'lg'
                ? 'p-6 sm:p-8'
                : 'p-4 sm:p-5';

    const headerPadding =
        padding === 'none'
            ? 'px-0 pt-0 pb-2'
            : padding === 'sm'
              ? 'px-3 sm:px-4 pt-3 sm:pt-4 pb-2'
              : padding === 'lg'
                ? 'px-6 sm:px-8 pt-6 sm:pt-8 pb-3'
                : 'px-4 sm:px-5 pt-4 sm:pt-5 pb-2.5';

    const footerPadding =
        padding === 'none'
            ? 'px-0 pb-0 pt-2'
            : padding === 'sm'
              ? 'px-3 sm:px-4 pb-3 sm:pb-4 pt-2'
              : padding === 'lg'
                ? 'px-6 sm:px-8 pb-6 sm:pb-8 pt-3'
                : 'px-4 sm:px-5 pb-4 sm:pb-5 pt-2.5';

    const maxCols = Math.min(maxColSpan, grid?.cols ?? 12);
    const hasHeaderBar = Boolean(header || title || description || actions || canReorder || canResize);

    return (
        <div
            ref={ref}
            draggable={hasHeaderBar ? undefined : canReorder}
            onDragStart={
                !hasHeaderBar && canReorder
                    ? (e) => {
                          e.dataTransfer?.setData('text/plain', cardId);
                          grid?.startDrag(cardId);
                      }
                    : undefined
            }
            onDragEnd={!hasHeaderBar ? () => grid?.endDrag() : undefined}
            onDragOver={(e) => {
                if (!canReorder) return;
                e.preventDefault();
                grid?.dragOver(cardId);
            }}
            onDrop={(e) => {
                if (!canReorder) return;
                e.preventDefault();
                grid?.dropOn(cardId);
            }}
            style={
                {
                    '--vibe-col-span': currentSpan,
                    '--vibe-row-span': rowSpan,
                    gridColumn: `span var(--vibe-col-span, ${currentSpan})`,
                    gridRow: `span var(--vibe-row-span, ${rowSpan})`,
                    order: orderIdx !== -1 ? orderIdx + 1 : 1,
                    ...style,
                } as React.CSSProperties
            }
            className={cn(
                'vibe-grid-card vibe-grid-item group group/gridcard relative flex flex-col min-w-0 text-card-foreground overflow-hidden min-h-[120px] select-text transition-all duration-200 ease-out',
                `vibe-grid-col-span-${currentSpan}`,
                variantCls,
                isDragged && 'opacity-25 scale-[0.97] saturate-0',
                isDragOver && 'scale-[1.015] shadow-lg ring-1 ring-primary/50 border-primary/30',
                className,
            )}
            {...props}
        >
            {header ? (
                <div
                    draggable={canReorder}
                    onDragStart={(e) => {
                        if (!canReorder) return;
                        e.dataTransfer?.setData('text/plain', cardId);
                        grid?.startDrag(cardId);
                    }}
                    onDragEnd={() => grid?.endDrag()}
                    className={cn(
                        'group/header flex items-center justify-between border-b border-border/60',
                        headerPadding,
                        canReorder && 'cursor-grab active:cursor-grabbing select-none hover:bg-muted/30 transition-colors touch-none',
                    )}
                >
                    {header}
                </div>
            ) : hasHeaderBar ? (
                <div
                    draggable={canReorder}
                    onDragStart={(e) => {
                        if (!canReorder) return;
                        e.dataTransfer?.setData('text/plain', cardId);
                        grid?.startDrag(cardId);
                    }}
                    onDragEnd={() => grid?.endDrag()}
                    className={cn(
                        'group/header flex items-center justify-between gap-2 border-b border-border/50',
                        headerPadding,
                        canReorder && 'cursor-grab active:cursor-grabbing select-none hover:bg-muted/30 transition-colors touch-none',
                    )}
                >
                    <div className="min-w-0 flex-1">
                        {title ? <TitleTag className="text-sm font-semibold text-foreground tracking-tight truncate">{title}</TitleTag> : null}
                        {description ? <p className="text-xs text-muted-foreground truncate">{description}</p> : null}
                    </div>

                    <div className="flex items-center gap-1 shrink-0">
                        {actions ? (
                            <div
                                className="flex items-center gap-1 shrink-0"
                                onMouseDown={(e) => e.stopPropagation()}
                                onDragStart={(e) => {
                                    e.stopPropagation();
                                    e.preventDefault();
                                }}
                            >
                                {actions}
                            </div>
                        ) : null}

                        {canResize && (
                            <div
                                className="flex items-center gap-1 opacity-0 group-hover/gridcard:opacity-100 focus-within:opacity-100 transition-opacity shrink-0"
                                onMouseDown={(e) => e.stopPropagation()}
                            >
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-xs"
                                    aria-label="Decrease card width"
                                    disabled={currentSpan <= minColSpan}
                                    onClick={() => grid?.resizeSpan(cardId, Math.max(minColSpan, currentSpan - 1))}
                                >
                                    −
                                </Button>
                                <span className="text-[10px] font-mono text-muted-foreground">{currentSpan}</span>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-xs"
                                    aria-label="Increase card width"
                                    disabled={currentSpan >= maxCols}
                                    onClick={() => grid?.resizeSpan(cardId, Math.min(maxCols, currentSpan + 1))}
                                >
                                    +
                                </Button>
                            </div>
                        )}

                        {lockType !== 'none' ? (
                            <div
                                aria-hidden="true"
                                title={
                                    lockType === 'reorder'
                                        ? 'Position locked'
                                        : lockType === 'resize'
                                          ? 'Size locked'
                                          : 'Locked'
                                }
                                className="vibe-grid-card-lock hidden group-hover/header:flex size-7 rounded-md text-muted-foreground/50 hover:text-muted-foreground items-center justify-center shrink-0 transition-all duration-150 pointer-events-none"
                            >
                                <svg className="size-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                    <rect width="18" height="12" x="3" y="10" rx="3" />
                                    <path d="M7 10V7a5 5 0 0 1 10 0v3" />
                                </svg>
                            </div>
                        ) : null}

                        {canReorder && effectiveDragHandle !== 'hidden' && (
                            <div
                                aria-hidden="true"
                                className={cn(
                                    'vibe-drag-handle size-7 rounded-md text-muted-foreground/60 hover:text-foreground hover:bg-muted/50 items-center justify-center shrink-0 transition-all duration-150 pointer-events-none',
                                    effectiveDragHandle === 'visible' ? 'flex' : 'flex md:hidden md:group-hover/header:flex',
                                )}
                            >
                                <svg className="size-4 pointer-events-none" viewBox="0 0 24 24">
                                    <circle cx="9" cy="6" r="1.2" fill="currentColor" />
                                    <circle cx="9" cy="12" r="1.2" fill="currentColor" />
                                    <circle cx="9" cy="18" r="1.2" fill="currentColor" />
                                    <circle cx="15" cy="6" r="1.2" fill="currentColor" />
                                    <circle cx="15" cy="12" r="1.2" fill="currentColor" />
                                    <circle cx="15" cy="18" r="1.2" fill="currentColor" />
                                </svg>
                            </div>
                        )}
                    </div>
                </div>
            ) : null}

            <div className={cn('flex-1', bodyPadding)}>{children}</div>

            {footer ? (
                <div className={cn('border-t border-border/50 bg-muted/20', footerPadding)}>{footer}</div>
            ) : null}

            {canResize && (
                <div
                    aria-hidden="true"
                    className="vibe-grid-resize-handle hidden lg:flex absolute bottom-0 right-0 size-10 pointer-events-none items-end justify-end p-2.5 text-muted-foreground/0 group-hover/gridcard:text-muted-foreground/35 rounded-tl-xl transition-all select-none z-20"
                >
                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                        <path d="M21 15l-6 6M21 9l-12 12" />
                    </svg>
                </div>
            )}
        </div>
    );
});

GridCard.displayName = 'GridCard';

export interface GridToolbarProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    showReset?: boolean;
    resetLabel?: string;
}

export const GridToolbar = React.forwardRef<HTMLDivElement, GridToolbarProps>(function GridToolbar(
    {
        title,
        description,
        showReset = true,
        resetLabel = 'Reset layout',
        className,
        style,
        children,
        ...props
    },
    ref,
) {
    const grid = useGrid();

    return (
        <div
            ref={ref}
            style={{ order: 0, ...style }}
            className={cn(
                'vibe-grid-toolbar col-span-full w-full flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-border/50',
                className,
            )}
            {...props}
        >
            {(title || description) && (
                <div className="space-y-0.5 min-w-0">
                    {title ? <h3 className="text-base sm:text-lg font-semibold text-foreground tracking-tight">{title}</h3> : null}
                    {description ? <p className="text-xs sm:text-sm text-muted-foreground">{description}</p> : null}
                </div>
            )}

            <div className="flex items-center gap-2 shrink-0 sm:ml-auto">
                {children}
                {showReset && grid ? (
                    <Button type="button" variant="secondary" size="sm" onClick={grid.resetLayout}>
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" aria-hidden="true">
                            <path d="M19.728 10.686A8 8 0 1 0 12 20a7.97 7.97 0 0 0 5.657-2.343M19.728 10.686V5m0 5.686H14.042" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                        <span>{resetLabel}</span>
                    </Button>
                ) : null}
            </div>
        </div>
    );
});

GridToolbar.displayName = 'GridToolbar';

export type GridEmptyProps = EmptyProps;

/**
 * Full-span empty-state fallback rendered inside Grid boards when no widgets exist.
 */
export const GridEmpty = React.forwardRef<HTMLDivElement, GridEmptyProps>(function GridEmpty(
    {
        variant = 'dashed',
        title,
        description,
        action,
        actions,
        children,
        className,
        style,
        locale,
        ...props
    },
    ref,
) {
    const isId = locale
        ? String(locale).toLowerCase().startsWith('id')
        : typeof document !== 'undefined' && document.documentElement.lang?.toLowerCase().startsWith('id');
    const isBare =
        (title === undefined || title === null || title === '') &&
        (description === undefined || description === null || description === '') &&
        !action &&
        !actions &&
        !children;
    const resolvedTitle = isBare ? (isId ? 'Belum ada widget atau item' : 'No widgets or items yet') : title;

    return (
        <Empty
            ref={ref}
            variant={variant}
            title={resolvedTitle}
            description={description}
            action={action}
            actions={actions}
            locale={locale}
            className={cn('vibe-grid-empty col-span-full', className)}
            style={{ gridColumn: '1 / -1', ...style }}
            {...props}
        >
            {children}
        </Empty>
    );
});

GridEmpty.displayName = 'GridEmpty';
