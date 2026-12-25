import * as React from 'react';
export type StatVariant = 'default' | 'outline' | 'flat' | 'muted' | 'elevated';
export type StatTrend = 'up' | 'down' | 'neutral' | 'positive' | 'negative' | 'success' | 'destructive';
export type StatChartType = 'area' | 'line' | 'bar';
export type StatChartColor = 'primary' | 'success' | 'destructive' | 'warning' | 'info' | 'muted';
export interface StatProps extends Omit<React.HTMLAttributes<HTMLElement>, 'title'> {
    label?: React.ReactNode;
    title?: React.ReactNode;
    value?: React.ReactNode;
    change?: React.ReactNode;
    trend?: StatTrend;
    description?: React.ReactNode;
    icon?: React.ReactNode;
    variant?: StatVariant;
    chart?: number[];
    chartType?: StatChartType;
    chartColor?: StatChartColor;
    chartHeight?: number;
    chartLabel?: string;
    animation?: boolean | 'auto';
    href?: string;
    target?: string;
    rel?: string;
    ref?: React.Ref<HTMLAnchorElement | HTMLDivElement>;
    renderAnchor?: (props: React.AnchorHTMLAttributes<HTMLAnchorElement> & {
        children: React.ReactNode;
    }) => React.ReactNode;
}
export declare function Stat({ label, title, value, change, trend, description, icon, variant, chart, chartType, chartColor, chartHeight, chartLabel, animation, href, target, rel, ref, renderAnchor, className, children, ...props }: StatProps): React.JSX.Element;
