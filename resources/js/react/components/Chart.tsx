import * as React from 'react';
import Chart, { type ChartConfiguration, type ChartType } from 'chart.js/auto';
import { cn } from '../lib/cn';
import { applyVibeChartTheme } from '../lib/chart-theme';

export interface VibeChartProps<TType extends ChartType = ChartType> {
    config: ChartConfiguration<TType>;
    height?: number | string;
    loading?: boolean;
    ariaLabel?: string;
    className?: string;
    fallback?: React.ReactNode;
}

export function VibeChart<TType extends ChartType = ChartType>({
    config,
    height = 280,
    loading = false,
    ariaLabel = 'Interactive chart',
    className,
    fallback,
}: VibeChartProps<TType>) {
    const containerRef = React.useRef<HTMLDivElement | null>(null);
    const canvasRef = React.useRef<HTMLCanvasElement | null>(null);
    const chartRef = React.useRef<Chart | null>(null);

    React.useEffect(() => {
        if (loading) return;
        const canvas = canvasRef.current;
        if (!canvas) return;

        const buildAndMount = () => {
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
            }
            const cloned = structuredClone(config);
            const themed = applyVibeChartTheme(cloned, containerRef.current ?? undefined);
            chartRef.current = new Chart(canvas, themed as unknown as ChartConfiguration);
        };

        buildAndMount();

        const observer = new MutationObserver(() => {
            buildAndMount();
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
        const onMediaChange = () => buildAndMount();
        mediaQuery?.addEventListener?.('change', onMediaChange);

        return () => {
            observer.disconnect();
            mediaQuery?.removeEventListener?.('change', onMediaChange);
            if (chartRef.current) {
                chartRef.current.destroy();
                chartRef.current = null;
            }
        };
    }, [config, loading]);

    const styleHeight = typeof height === 'number' ? `${height}px` : height;

    if (loading) {
        return (
            <div
                ref={containerRef}
                style={{ height: styleHeight }}
                className={cn(
                    'vibe-chart vibe-chart-skeleton border border-border/60 bg-muted/40 animate-pulse',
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
            style={{ height: styleHeight }}
            className={cn('vibe-chart relative w-full', className)}
        >
            <canvas ref={canvasRef} role="img" aria-label={ariaLabel}>
                {fallback ?? <p>{ariaLabel}</p>}
            </canvas>
        </div>
    );
}
