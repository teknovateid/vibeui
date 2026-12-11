import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';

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
    '8': 'gap-8',
};

const COL_SPANS: Record<number, string> = {
    1: 'md:col-span-1',
    2: 'md:col-span-2',
    3: 'md:col-span-3',
    4: 'md:col-span-4',
    5: 'md:col-span-5',
    6: 'md:col-span-6',
    7: 'md:col-span-7',
    8: 'md:col-span-8',
    9: 'md:col-span-9',
    10: 'md:col-span-10',
    11: 'md:col-span-11',
    12: 'md:col-span-12',
};

export function Grid({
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
}: GridProps) {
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
                id={gridId}
                style={{ '--grid-cols': cols, ...style } as React.CSSProperties}
                className={cn(
                    'vibe-grid vibe-grid-board grid w-full relative transition-all duration-150',
                    responsive && 'vibe-grid-responsive',
                    GRID_COLS[cols] ?? GRID_COLS[12],
                    GRID_GAPS[gap] ?? GRID_GAPS['4'],
                    className,
                )}
                {...props}
            >
                {children}
            </div>
        </GridContext.Provider>
    );
}

export interface GridItemProps extends React.HTMLAttributes<HTMLDivElement> {
    colSpan?: 1 | 2 | 3 | 4 | 6 | 8 | 12;
}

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

export interface GridCardProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    title?: React.ReactNode;
    description?: React.ReactNode;
    colSpan?: number;
    minColSpan?: number;
    maxColSpan?: number;
    resizable?: boolean;
    reorderable?: boolean;
    variant?: 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
    padding?: 'none' | 'sm' | 'default' | 'lg';
}

export function GridCard({
    id,
    title,
    description,
    colSpan = 4,
    minColSpan = 2,
    maxColSpan = 12,
    resizable: cardResizable = true,
    reorderable: cardReorderable = true,
    variant = 'default',
    padding = 'default',
    className,
    style,
    children,
    ...props
}: GridCardProps) {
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
    const isDragged = grid?.draggingId === cardId;
    const isDragOver = grid?.dragOverId === cardId && grid?.draggingId !== cardId;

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
            draggable={canReorder}
            onDragStart={(e) => {
                if (!canReorder) return;
                e.dataTransfer.setData('text/plain', cardId);
                grid?.startDrag(cardId);
            }}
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
            onDragEnd={() => grid?.endDrag()}
            style={{ order: orderIdx !== -1 ? orderIdx + 1 : 1, ...style }}
            className={cn(
                'vibe-grid-card group/gridcard relative rounded-xl text-card-foreground transition-all duration-150',
                COL_SPANS[currentSpan] ?? 'md:col-span-4',
                variantCls,
                padCls,
                isDragged && 'opacity-30 scale-[0.98]',
                isDragOver && 'ring-2 ring-primary/50 border-primary',
                className,
            )}
            {...props}
        >
            {(title || description || canReorder || canResize) && (
                <div className="flex items-start justify-between gap-2 pb-2.5">
                    <div className="flex items-start gap-2 min-w-0">
                        {canReorder && grid?.dragHandle !== 'hidden' && (
                            <span
                                aria-hidden="true"
                                className={cn(
                                    'mt-0.5 text-muted-foreground cursor-grab active:cursor-grabbing transition-opacity',
                                    grid?.dragHandle === 'visible' ? 'opacity-100' : 'opacity-40 group-hover/gridcard:opacity-100',
                                )}
                            >
                                <svg className="size-4" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="9" cy="6" r="1.5" />
                                    <circle cx="15" cy="6" r="1.5" />
                                    <circle cx="9" cy="12" r="1.5" />
                                    <circle cx="15" cy="12" r="1.5" />
                                    <circle cx="9" cy="18" r="1.5" />
                                    <circle cx="15" cy="18" r="1.5" />
                                </svg>
                            </span>
                        )}
                        {(title || description) && (
                            <div className="min-w-0">
                                {title ? <h3 className="text-sm font-semibold text-foreground">{title}</h3> : null}
                                {description ? <p className="text-xs text-muted-foreground mt-0.5">{description}</p> : null}
                            </div>
                        )}
                    </div>

                    {canResize && (
                        <div className="flex items-center gap-1 opacity-0 group-hover/gridcard:opacity-100 focus-within:opacity-100 transition-opacity shrink-0">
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
                                disabled={currentSpan >= Math.min(maxColSpan, grid?.cols ?? 12)}
                                onClick={() =>
                                    grid?.resizeSpan(cardId, Math.min(Math.min(maxColSpan, grid?.cols ?? 12), currentSpan + 1))
                                }
                            >
                                +
                            </Button>
                        </div>
                    )}
                </div>
            )}

            {children}
        </div>
    );
}

export interface GridToolbarProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    title?: React.ReactNode;
    description?: React.ReactNode;
    showReset?: boolean;
    resetLabel?: string;
}

export function GridToolbar({
    title,
    description,
    showReset = true,
    resetLabel = 'Reset layout',
    className,
    style,
    children,
    ...props
}: GridToolbarProps) {
    const grid = useGrid();

    return (
        <div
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
}
