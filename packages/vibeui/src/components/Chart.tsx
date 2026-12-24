import * as React from 'react';
import type Chart from 'chart.js/auto';
import type {
    ChartConfiguration,
    ChartData,
    ChartOptions,
    ChartType,
    UpdateMode,
} from 'chart.js/auto';
import { cn } from '../lib/cn';
import { applyVibeChartTheme, cloneChartConfig } from '../lib/chart-theme';
import { Empty, type EmptyProps } from './Empty';

type ChartConstructor = typeof Chart;
let chartConstructor: ChartConstructor | null = null;
let chartConstructorPromise: Promise<ChartConstructor | null> | null = null;
let zoomPluginRegistered = false;
let zoomPluginPromise: Promise<void> | null = null;

async function ensureChartConstructor(): Promise<ChartConstructor | null> {
    if (chartConstructor || typeof window === 'undefined') return chartConstructor;
    if (!chartConstructorPromise) {
        chartConstructorPromise = import('chart.js/auto')
            .then((mod) => {
                const ctor = (mod as { default?: ChartConstructor }).default ?? (mod as unknown as ChartConstructor);
                chartConstructor = ctor;
                return ctor;
            })
            .catch(() => {
                chartConstructorPromise = null;
                return null;
            });
    }
    return chartConstructorPromise;
}

async function ensureZoomPlugin(ChartCtor: ChartConstructor): Promise<void> {
    if (zoomPluginRegistered || typeof window === 'undefined') return;
    if (!zoomPluginPromise) {
        zoomPluginPromise = import('chartjs-plugin-zoom')
            .then((mod) => {
                const plugin = (mod as { default?: unknown }).default ?? mod;
                if (plugin && !zoomPluginRegistered) {
                    ChartCtor.register(plugin as never);
                    zoomPluginRegistered = true;
                }
            })
            .catch(() => {
                zoomPluginPromise = null;
            });
    }
    await zoomPluginPromise;
}

export interface VibeChartHandle {
    getChart: () => Chart | null;
    getCanvas: () => HTMLCanvasElement | null;
    zoom: (factor?: number) => void;
    zoomIn: (factor?: number) => void;
    zoomOut: (factor?: number) => void;
    resetZoom: () => void;
    pan: (amount: number | { x?: number; y?: number }) => void;
    download: (filename?: string) => boolean;
    update: (mode?: UpdateMode) => void;
}

export interface VibeChartProps<TType extends ChartType = ChartType> {
    id?: string;
    config?: ChartConfiguration<TType>;
    type?: TType;
    data?: ChartData<TType>;
    options?: ChartOptions<TType>;
    sparkline?: boolean;
    zoom?: boolean | Record<string, unknown>;
    height?: number | string;
    loading?: boolean;
    label?: string;
    ariaLabel?: string;
    'aria-label'?: string;
    'aria-describedby'?: string;
    className?: string;
    style?: React.CSSProperties;
    fallback?: React.ReactNode;
    children?: React.ReactNode;
}

function VibeChartInner<TType extends ChartType = ChartType>(
    {
        id,
        config,
        type = 'line' as TType,
        data,
        options,
        sparkline = false,
        zoom = false,
        height = 300,
        loading = false,
        label,
        ariaLabel = 'Interactive chart',
        'aria-label': ariaLabelProp,
        'aria-describedby': ariaDescribedBy,
        className,
        style,
        fallback,
        children,
    }: VibeChartProps<TType>,
    ref: React.ForwardedRef<VibeChartHandle>,
) {
    const containerRef = React.useRef<HTMLDivElement | null>(null);
    const canvasRef = React.useRef<HTMLCanvasElement | null>(null);
    const chartRef = React.useRef<Chart | null>(null);
    const mountedTypeRef = React.useRef<ChartType | null>(null);
    const mountedAxisRef = React.useRef<string>('x');
    const effectiveAriaLabel = label ?? ariaLabelProp ?? ariaLabel;

    React.useImperativeHandle(
        ref,
        () => ({
            getChart: () => chartRef.current,
            getCanvas: () => canvasRef.current,
            zoom: (factor = 1.2) => {
                const instance = chartRef.current as (Chart & { zoom?: (amount: number) => void }) | null;
                instance?.zoom?.(factor);
            },
            zoomIn: (factor = 1.2) => {
                const instance = chartRef.current as (Chart & { zoom?: (amount: number) => void }) | null;
                instance?.zoom?.(factor);
            },
            zoomOut: (factor = 0.8) => {
                const instance = chartRef.current as (Chart & { zoom?: (amount: number) => void }) | null;
                instance?.zoom?.(factor);
            },
            resetZoom: () => {
                const instance = chartRef.current as (Chart & { resetZoom?: () => void }) | null;
                instance?.resetZoom?.();
            },
            pan: (amount) => {
                const instance = chartRef.current as (Chart & { pan?: (delta: number | { x?: number; y?: number }) => void }) | null;
                instance?.pan?.(amount);
            },
            download: (filename = 'vibe-chart.png') => {
                const instance = chartRef.current;
                const canvas = canvasRef.current;
                const dataUrl = instance?.toBase64Image?.('image/png', 1) || canvas?.toDataURL?.('image/png');
                if (!dataUrl || typeof document === 'undefined') return false;
                const link = document.createElement('a');
                link.href = dataUrl;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();
                return true;
            },
            update: (mode) => {
                chartRef.current?.update(mode);
            },
        }),
        [],
    );

    const resolvedConfig = React.useMemo<ChartConfiguration<TType>>(() => {
        const base: ChartConfiguration<TType> = config
            ? cloneChartConfig(config)
            : ({
                  type,
                  data: cloneChartConfig(data ?? { labels: [], datasets: [] }),
                  options: cloneChartConfig(options ?? {}),
              } as ChartConfiguration<TType>);

        const opts = ((base.options ?? {}) as Record<string, unknown>);
        const plugins = ((opts.plugins ?? {}) as Record<string, unknown>);

        if (sparkline) {
            plugins.legend = { display: false };
            opts.scales = {
                x: { display: false },
                y: { display: false },
            };
        }

        if (zoom) {
            const defaultZoomConfig = {
                pan: { enabled: true, mode: 'x' },
                zoom: { wheel: { enabled: true }, pinch: { enabled: true }, mode: 'x' },
            };
            if (typeof zoom === 'object') {
                const zoomObj = zoom as Record<string, unknown>;
                plugins.zoom = {
                    ...defaultZoomConfig,
                    ...zoomObj,
                    pan: {
                        ...defaultZoomConfig.pan,
                        ...((zoomObj.pan as Record<string, unknown> | undefined) ?? {}),
                    },
                    zoom: {
                        ...defaultZoomConfig.zoom,
                        ...((zoomObj.zoom as Record<string, unknown> | undefined) ?? {}),
                    },
                };
            } else {
                plugins.zoom = plugins.zoom ?? defaultZoomConfig;
            }
        }

        opts.plugins = plugins;
        base.options = opts as ChartConfiguration<TType>['options'];
        return base;
    }, [config, data, options, sparkline, type, zoom]);

    const hasZoomPlugin = React.useMemo(() => {
        const plugins = ((resolvedConfig.options as Record<string, unknown> | undefined)?.plugins ?? {}) as Record<
            string,
            unknown
        >;
        return Boolean(zoom || plugins.zoom);
    }, [resolvedConfig, zoom]);

    React.useEffect(() => {
        if (loading) {
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
                mountedTypeRef.current = null;
                mountedAxisRef.current = 'x';
            }
            return;
        }
        const canvas = canvasRef.current;
        if (!canvas) return;
        let cancelled = false;

        const syncChartTheme = (inPlaceOnly: boolean, ChartCtor: ChartConstructor | null = chartConstructor) => {
            if (cancelled) return;
            const themed = applyVibeChartTheme(resolvedConfig, containerRef.current ?? undefined);
            const nextAxis = ((themed.options as Record<string, unknown> | undefined)?.indexAxis as string | undefined) ?? 'x';
            if (
                inPlaceOnly &&
                chartRef.current &&
                chartRef.current.canvas === canvas &&
                mountedTypeRef.current === themed.type &&
                mountedAxisRef.current === nextAxis
            ) {
                chartRef.current.data = themed.data as ChartData;
                chartRef.current.options = (themed.options ?? {}) as ChartOptions;
                chartRef.current.update('none');
                return;
            }
            if (!ChartCtor) return;
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
            }
            mountedTypeRef.current = themed.type;
            mountedAxisRef.current = nextAxis;
            chartRef.current = new ChartCtor(canvas, themed as unknown as ChartConfiguration);
        };

        const initChart = async () => {
            const ChartCtor = await ensureChartConstructor();
            if (!ChartCtor || cancelled) return;
            if (hasZoomPlugin) {
                await ensureZoomPlugin(ChartCtor);
            }
            if (!cancelled) {
                const nextAxis =
                    ((resolvedConfig.options as Record<string, unknown> | undefined)?.indexAxis as string | undefined) ??
                    'x';
                syncChartTheme(
                    Boolean(
                        chartRef.current &&
                            chartRef.current.canvas === canvas &&
                            mountedTypeRef.current === resolvedConfig.type &&
                            mountedAxisRef.current === nextAxis,
                    ),
                    ChartCtor,
                );
            }
        };

        void initChart();

        const observer = new MutationObserver(() => {
            syncChartTheme(true);
        });
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class'],
        });

        const metaScheme = document.head.querySelector('meta[name="color-scheme"]');
        if (metaScheme) {
            observer.observe(metaScheme, {
                attributes: true,
                attributeFilter: ['content'],
            });
        }

        const mediaQuery = window.matchMedia?.('(prefers-color-scheme: dark)');
        const onMediaChange = () => syncChartTheme(true);
        mediaQuery?.addEventListener?.('change', onMediaChange);
        const onVibeThemeChange = () => syncChartTheme(true);
        window.addEventListener('vibe:theme-change', onVibeThemeChange);
        window.addEventListener('theme-changed', onVibeThemeChange);

        return () => {
            cancelled = true;
            observer.disconnect();
            mediaQuery?.removeEventListener?.('change', onMediaChange);
            window.removeEventListener('vibe:theme-change', onVibeThemeChange);
            window.removeEventListener('theme-changed', onVibeThemeChange);
        };
    }, [hasZoomPlugin, loading, resolvedConfig]);

    React.useEffect(() => {
        return () => {
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
                mountedTypeRef.current = null;
                mountedAxisRef.current = 'x';
            }
        };
    }, []);

    const styleHeight = typeof height === 'number' ? `${height}px` : height;
    const mergedStyle: React.CSSProperties = {
        minHeight: styleHeight,
        height: styleHeight,
        ...style,
    };

    if (loading) {
        return (
            <div
                ref={containerRef}
                id={id}
                style={mergedStyle}
                className={cn(
                    'vibe-chart relative w-full overflow-hidden transition-all duration-200 select-none',
                    className,
                )}
                aria-busy="true"
                aria-label="Loading chart"
            >
                <div
                    aria-hidden="true"
                    className="vibe-chart-skeleton absolute inset-0 z-10 flex flex-col justify-end gap-2 p-3 bg-card/40 backdrop-blur-[1px] pointer-events-none"
                >
                    <div className="w-full h-full flex items-end gap-2.5 pb-2 px-2">
                        <div className="flex-1 bg-muted/40 rounded-t-md h-[40%] animate-pulse" />
                        <div className="flex-1 bg-muted/50 rounded-t-md h-[70%] animate-pulse" />
                        <div className="flex-1 bg-muted/30 rounded-t-md h-[55%] animate-pulse" />
                        <div className="flex-1 bg-muted/60 rounded-t-md h-[85%] animate-pulse" />
                        <div className="flex-1 bg-muted/40 rounded-t-md h-[60%] animate-pulse" />
                        <div className="flex-1 bg-muted/50 rounded-t-md h-[95%] animate-pulse" />
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div
            ref={containerRef}
            id={id}
            style={mergedStyle}
            aria-busy="false"
            className={cn('vibe-chart relative w-full overflow-hidden transition-all duration-200 select-none', className)}
        >
            <canvas
                ref={canvasRef}
                role="img"
                aria-label={effectiveAriaLabel}
                aria-describedby={ariaDescribedBy}
                className="w-full h-full relative z-0"
            >
                {children ?? fallback ?? <p>{effectiveAriaLabel}</p>}
            </canvas>
        </div>
    );
}

export const VibeChart = React.forwardRef(VibeChartInner) as (<TType extends ChartType = ChartType>(
    props: VibeChartProps<TType> & { ref?: React.ForwardedRef<VibeChartHandle> },
) => React.ReactElement | null) & { displayName?: string };
VibeChart.displayName = 'VibeChart';

export interface ChartEmptyProps extends EmptyProps {
    height?: number | string;
}

/**
 * Empty-state fallback matching chart dimensions when metric datasets are empty.
 */
export const ChartEmpty = React.forwardRef<HTMLDivElement, ChartEmptyProps>(function ChartEmpty(
    {
        variant = 'card',
        icon = 'chart',
        height,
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
    const resolvedTitle = isBare ? (isId ? 'Belum ada data grafik' : 'No chart data available') : title;
    const minHeight = height !== undefined && height !== null && String(height).trim() !== '' ? height : undefined;

    return (
        <Empty
            ref={ref}
            variant={variant}
            icon={icon}
            title={resolvedTitle}
            description={description}
            action={action}
            actions={actions}
            locale={locale}
            className={cn('vibe-chart-empty', className)}
            style={minHeight !== undefined ? { minHeight, ...style } : style}
            {...props}
        >
            {children}
        </Empty>
    );
});

ChartEmpty.displayName = 'ChartEmpty';

