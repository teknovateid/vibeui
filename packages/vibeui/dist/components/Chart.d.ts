import * as React from 'react';
import type Chart from 'chart.js/auto';
import type { ChartConfiguration, ChartData, ChartOptions, ChartType, UpdateMode } from 'chart.js/auto';
import { type EmptyProps } from './Empty';
export interface VibeChartHandle {
    getChart: () => Chart | null;
    getCanvas: () => HTMLCanvasElement | null;
    zoom: (factor?: number) => void;
    zoomIn: (factor?: number) => void;
    zoomOut: (factor?: number) => void;
    resetZoom: () => void;
    pan: (amount: number | {
        x?: number;
        y?: number;
    }) => void;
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
export declare const VibeChart: (<TType extends ChartType = ChartType>(props: VibeChartProps<TType> & {
    ref?: React.ForwardedRef<VibeChartHandle>;
}) => React.ReactElement | null) & {
    displayName?: string;
};
export interface ChartEmptyProps extends EmptyProps {
    height?: number | string;
}
/**
 * Empty-state fallback matching chart dimensions when metric datasets are empty.
 */
export declare const ChartEmpty: React.ForwardRefExoticComponent<Omit<ChartEmptyProps, "ref"> & React.RefAttributes<HTMLDivElement>>;
