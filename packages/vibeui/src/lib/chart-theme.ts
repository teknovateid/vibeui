import type { ChartConfiguration, ChartType } from 'chart.js';

export function isVibeDarkActive(target?: Element | null): boolean {
    if (typeof document === 'undefined') {
        return false;
    }

    if (target?.closest('.canvas-theme-light, .light')) {
        return false;
    }
    if (target?.closest('.canvas-theme-dark')) {
        return true;
    }
    if (document.documentElement.classList.contains('dark')) {
        return true;
    }

    const metaContent = document.querySelector('meta[name="color-scheme"]')?.getAttribute('content');

    return metaContent === 'dark';
}

function parseHexToRgba(hex: string, alpha = 1): string {
    const clean = hex.replace('#', '');
    const normalized =
        clean.length === 3
            ? clean
                  .split('')
                  .map((c) => c + c)
                  .join('')
            : clean;
    const intVal = Number.parseInt(normalized.slice(0, 6), 16);
    const r = (intVal >> 16) & 255;
    const g = (intVal >> 8) & 255;
    const b = intVal & 255;

    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
}

export function resolveVibeColor(token: string, isDark = isVibeDarkActive(), alpha?: number): string {
    if (!token) {
        return isDark ? '#fafafa' : '#09090b';
    }

    const [rawName, slashAlpha] = token.split('/');
    const resolvedAlpha = alpha ?? (slashAlpha ? Number.parseFloat(slashAlpha) / 100 : undefined);

    if (rawName.startsWith('#') || rawName.startsWith('rgb') || rawName.startsWith('hsl')) {
        if (resolvedAlpha !== undefined && rawName.startsWith('#')) {
            return parseHexToRgba(rawName, resolvedAlpha);
        }

        return rawName;
    }

    const lightDefaults: Record<string, string> = {
        background: '#ffffff',
        foreground: '#09090b',
        card: '#ffffff',
        'muted-foreground': '#71717a',
        border: '#e4e4e7',
        primary: '#18181b',
        secondary: '#f4f4f5',
        destructive: '#ef4444',
        success: '#10b981',
        warning: '#f59e0b',
        info: '#0ea5e9',
        'chart-1': '#0ea5e9',
        'chart-2': '#10b981',
        'chart-3': '#f59e0b',
        'chart-4': '#8b5cf6',
        'chart-5': '#ef4444',
    };

    const darkDefaults: Record<string, string> = {
        background: '#09090b',
        foreground: '#fafafa',
        card: '#121215',
        'muted-foreground': '#a1a1aa',
        border: '#27272a',
        primary: '#fafafa',
        secondary: '#27272a',
        destructive: '#f87171',
        success: '#34d399',
        warning: '#fbbf24',
        info: '#38bdf8',
        'chart-1': '#38bdf8',
        'chart-2': '#34d399',
        'chart-3': '#fbbf24',
        'chart-4': '#a78bfa',
        'chart-5': '#f87171',
    };

    let cssVal = '';
    if (typeof window !== 'undefined' && typeof document !== 'undefined') {
        cssVal = getComputedStyle(document.documentElement).getPropertyValue(`--${rawName}`).trim();
    }

    const color = cssVal || (isDark ? darkDefaults[rawName] : lightDefaults[rawName]) || rawName;

    if (resolvedAlpha !== undefined && color.startsWith('#')) {
        return parseHexToRgba(color, resolvedAlpha);
    }

    return color;
}

export function getDefaultChartPalette(isDark: boolean): string[] {
    return ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'].map((t) => resolveVibeColor(t, isDark));
}

export function applyVibeChartTheme<T extends ChartType>(
    config: ChartConfiguration<T>,
    target?: Element | null
): ChartConfiguration<T> {
    const isDark = isVibeDarkActive(target);
    const palette = getDefaultChartPalette(isDark);
    const textMuted = resolveVibeColor('muted-foreground', isDark);
    const textForeground = resolveVibeColor('foreground', isDark);
    const borderColor = resolveVibeColor('border', isDark);
    const cardBg = resolveVibeColor('card', isDark);
    const isRadial = config.type === 'radar' || config.type === 'polarArea' || config.type === 'doughnut' || config.type === 'pie';

    const datasets = (config.data?.datasets ?? []).map((ds, index) => {
        const next = { ...ds } as Record<string, unknown>;
        const fallback = palette[index % palette.length];

        if (typeof next.borderColor === 'string') {
            next.borderColor = resolveVibeColor(next.borderColor, isDark);
        } else if (next.borderColor === undefined) {
            next.borderColor = isRadial && (config.type === 'doughnut' || config.type === 'pie') ? cardBg : fallback;
        }

        if (typeof next.backgroundColor === 'string') {
            next.backgroundColor = resolveVibeColor(next.backgroundColor, isDark);
        } else if (Array.isArray(next.backgroundColor)) {
            next.backgroundColor = next.backgroundColor.map((entry) =>
                typeof entry === 'string' ? resolveVibeColor(entry, isDark) : entry
            );
        } else if (next.backgroundColor === undefined) {
            next.backgroundColor =
                config.type === 'doughnut' || config.type === 'pie'
                    ? palette
                    : config.type === 'polarArea'
                      ? palette.map((c) => (c.startsWith('#') ? parseHexToRgba(c, 0.72) : c))
                      : fallback;
        }

        return next;
    });

    const userOptions = (config.options ?? {}) as Record<string, unknown>;
    const userPlugins = (userOptions.plugins ?? {}) as Record<string, unknown>;
    const userLegend = (userPlugins.legend ?? {}) as Record<string, unknown>;
    const userTooltip = (userPlugins.tooltip ?? {}) as Record<string, unknown>;
    const userTitle = (userPlugins.title ?? {}) as Record<string, unknown>;
    const userSubtitle = (userPlugins.subtitle ?? {}) as Record<string, unknown>;
    const userScales = (userOptions.scales ?? {}) as Record<string, Record<string, unknown>>;

    const themedScales: Record<string, unknown> = { ...userScales };
    if (config.type === 'radar' || config.type === 'polarArea') {
        const rScale = (themedScales.r ?? {}) as Record<string, unknown>;
        themedScales.r = {
            ...rScale,
            grid: { color: borderColor, ...((rScale.grid as Record<string, unknown>) ?? {}) },
            angleLines: { color: borderColor, ...((rScale.angleLines as Record<string, unknown>) ?? {}) },
            pointLabels: { color: textMuted, ...((rScale.pointLabels as Record<string, unknown>) ?? {}) },
            ticks: { color: textMuted, backdropColor: 'transparent', ...((rScale.ticks as Record<string, unknown>) ?? {}) },
        };
    } else if (config.type !== 'doughnut' && config.type !== 'pie') {
        for (const axis of ['x', 'y']) {
            const cur = (themedScales[axis] ?? {}) as Record<string, unknown>;
            themedScales[axis] = {
                ...cur,
                grid: { color: borderColor, ...((cur.grid as Record<string, unknown>) ?? {}) },
                ticks: { color: textMuted, ...((cur.ticks as Record<string, unknown>) ?? {}) },
            };
        }
    }

    return {
        ...config,
        data: {
            ...config.data,
            datasets: datasets as ChartConfiguration<T>['data']['datasets'],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            ...userOptions,
            plugins: {
                ...userPlugins,
                legend: {
                    labels: { color: textMuted },
                    ...userLegend,
                },
                tooltip: {
                    backgroundColor: cardBg,
                    titleColor: textForeground,
                    bodyColor: textMuted,
                    borderColor,
                    borderWidth: 1,
                    cornerRadius: 8,
                    ...userTooltip,
                },
                title: userTitle.display ? { color: textForeground, ...userTitle } : userTitle,
                subtitle: userSubtitle.display ? { color: textMuted, ...userSubtitle } : userSubtitle,
            },
            scales: themedScales as ChartConfiguration<T>['options'] extends { scales?: infer S } ? S : never,
        } as unknown as ChartConfiguration<T>['options'],
    };
}
