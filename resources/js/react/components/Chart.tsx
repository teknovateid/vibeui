import * as React from 'react';
import Chart, { type ChartConfiguration, type ChartData, type ChartOptions, type ChartType } from 'chart.js/auto';
import { cn } from '../lib/cn';
import { applyVibeChartTheme, cloneChartConfig } from '../lib/chart-theme';

export interface VibeChartProps<TType extends ChartType = ChartType> {
    config?: ChartConfiguration<TType>;
    type?: TType;
    data?: ChartData<TType>;
    options?: ChartOptions<TType>;
    sparkline?: boolean;
    zoom?: boolean | Record<string, unknown>;
    height?: number | string;
    loading?: boolean;
    ariaLabel?: string;
    className?: string;
    fallback?: React.ReactNode;
}

export function VibeChart<TType extends ChartType = ChartType>({
    config,
    type = 'line' as TType,
    data,
    options,
    sparkline = false,
    zoom = false,
    height = 300,
    loading = false,
    ariaLabel = 'Interactive chart',
    className,
    fallback,
}: VibeChartProps<TType>) {
    const containerRef = React.useRef<HTMLDivElement | null>(null);
    const canvasRef = React.useRef<HTMLCanvasElement | null>(null);
    const chartRef = React.useRef<Chart | null>(null);
    const mountedTypeRef = React.useRef<ChartType | null>(null);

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
            plugins.zoom = typeof zoom === 'object' ? { ...defaultZoomConfig, ...zoom } : (plugins.zoom ?? defaultZoomConfig);
        }

        opts.plugins = plugins;
        base.options = opts as ChartConfiguration<TType>['options'];
        return base;
    }, [config, data, options, sparkline, type, zoom]);

    React.useEffect(() => {
        if (loading) return;
        const canvas = canvasRef.current;
        if (!canvas) return;

        const syncChartTheme = (inPlaceOnly: boolean) => {
            const themed = applyVibeChartTheme(resolvedConfig, containerRef.current ?? undefined);
            if (inPlaceOnly && chartRef.current && mountedTypeRef.current === themed.type) {
                chartRef.current.data = themed.data as ChartData;
                chartRef.current.options = (themed.options ?? {}) as ChartOptions;
                chartRef.current.update('none');
                return;
            }
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
            }
            mountedTypeRef.current = themed.type;
            chartRef.current = new Chart(canvas, themed as unknown as ChartConfiguration);
        };

        syncChartTheme(Boolean(chartRef.current && mountedTypeRef.current === resolvedConfig.type));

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

        return () => {
            observer.disconnect();
            mediaQuery?.removeEventListener?.('change', onMediaChange);
        };
    }, [loading, resolvedConfig]);

    React.useEffect(() => {
        return () => {
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
                mountedTypeRef.current = null;
            }
        };
    }, []);

    const styleHeight = typeof height === 'number' ? `${height}px` : height;

    if (loading) {
        return (
            <div
                ref={containerRef}
                style={{ minHeight: styleHeight, height: styleHeight }}
                className={cn(
                    'vibe-chart vibe-chart-skeleton relative w-full overflow-hidden border border-border/60 bg-card/40 animate-pulse',
                    className,
                )}
                aria-busy="true"
                aria-label="Loading chart"
            >
                <div className="h-3/4 w-full flex items-end gap-2 px-4 pb-2">
                    <div className="flex-1 h-1/3 rounded-t-md bg-muted" />
                    <div className="flex-1 h-2/3 rounded-t-md bg-muted" />
                    <div className="flex-1 h-1/2 rounded-t-md bg-muted" />
                    <div className="flex-1 h-5/6 rounded-t-md bg-muted" />
                    <div className="flex-1 h-2/5 rounded-t-md bg-muted" />
                </div>
            </div>
        );
    }

    return (
        <div
            ref={containerRef}
            style={{ minHeight: styleHeight, height: styleHeight }}
            className={cn('vibe-chart relative w-full overflow-hidden transition-all duration-200 select-none', className)}
        >
            <canvas ref={canvasRef} role="img" aria-label={ariaLabel}>
                {fallback ?? <p>{ariaLabel}</p>}
            </canvas>
        </div>
    );
}

