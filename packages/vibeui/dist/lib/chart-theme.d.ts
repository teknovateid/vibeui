import type { ChartConfiguration, ChartType } from 'chart.js';
export declare function cloneChartConfig<T>(value: T): T;
export declare function isVibeDarkActive(target?: Element | null): boolean;
export declare function resolveVibeColor(token: string, isDark?: boolean, alpha?: number, target?: Element | null): string;
export declare function getDefaultChartPalette(isDark?: boolean, target?: Element | null): string[];
export declare function applyVibeChartTheme<T extends ChartType>(userConfig: ChartConfiguration<T>, target?: Element | null): ChartConfiguration<T>;
