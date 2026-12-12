import type { ChartConfiguration, ChartType } from 'chart.js';

export function cloneChartConfig<T>(value: T): T {
    if (value === null || typeof value !== 'object') {
        return value;
    }
    if (typeof value === 'function' || value instanceof Date || value instanceof RegExp) {
        return value;
    }
    if (Array.isArray(value)) {
        return value.map((item) => cloneChartConfig(item)) as unknown as T;
    }
    if (typeof Element !== 'undefined' && value instanceof Element) {
        return value;
    }
    const copy: Record<string, unknown> = {};
    for (const [key, val] of Object.entries(value as Record<string, unknown>)) {
        copy[key] = cloneChartConfig(val);
    }
    return copy as T;
}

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
    if (document.documentElement.classList.contains('dark') || document.documentElement.classList.contains('canvas-theme-dark')) {
        return true;
    }

    const metaContent = document.querySelector('meta[name="color-scheme"]')?.getAttribute('content');

    return metaContent === 'dark';
}

function getCssVar(name: string, target?: Element | null): string {
    if (typeof window === 'undefined' || typeof document === 'undefined') return '';
    const el = target ?? document.querySelector('.layout-root') ?? document.body ?? document.documentElement;
    const style = window.getComputedStyle(el);
    let val = style.getPropertyValue(name).trim();
    if (!val && name.startsWith('--')) {
        val = style.getPropertyValue(`--color-${name.slice(2)}`).trim();
    }
    if (!val && el !== document.documentElement) {
        const rootStyle = window.getComputedStyle(document.documentElement);
        val = rootStyle.getPropertyValue(name).trim() || rootStyle.getPropertyValue(`--color-${name.slice(2)}`).trim();
    }
    return val;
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

function applyAlphaToCssColor(color: string, alpha: number): string {
    const clamped = Math.max(0, Math.min(1, alpha));
    if (color.startsWith('#')) {
        return parseHexToRgba(color, clamped);
    }
    const oklchMatch = color.match(/^oklch\(\s*([^)]+?)(?:\s*\/\s*[^)]+)?\s*\)$/i);
    if (oklchMatch) {
        return `oklch(${oklchMatch[1].trim()} / ${clamped})`;
    }
    if (color.startsWith('rgb(')) {
        return color.includes(',')
            ? color.replace(/^rgb\(/i, 'rgba(').replace(/\)$/, `, ${clamped})`)
            : color.replace(/\)$/, ` / ${clamped})`);
    }
    if (color.startsWith('hsl(')) {
        return color.includes(',')
            ? color.replace(/^hsl\(/i, 'hsla(').replace(/\)$/, `, ${clamped})`)
            : color.replace(/\)$/, ` / ${clamped})`);
    }
    if (color.startsWith('rgba(') || color.startsWith('hsla(')) {
        return color.replace(/,\s*[\d.]+\s*\)$/, `, ${clamped})`);
    }
    return `color-mix(in oklab, ${color} ${Math.round(clamped * 100)}%, transparent)`;
}

export function resolveVibeColor(
    token: string,
    isDark = isVibeDarkActive(),
    alpha?: number,
    target?: Element | null,
): string {
    if (!token) {
        return isDark ? '#fafafa' : '#09090b';
    }

    const trimmed = token.trim();
    const isFnWithSlash = /^(rgba|hsla|oklch)\(/i.test(trimmed) && trimmed.includes('/');
    const [rawName, slashAlpha] = !isFnWithSlash && trimmed.includes('/') ? trimmed.split('/') : [trimmed, undefined];
    const parsedSlash = slashAlpha !== undefined ? Number.parseFloat(slashAlpha) : undefined;
    const resolvedAlpha =
        alpha ??
        (parsedSlash !== undefined && !Number.isNaN(parsedSlash)
            ? parsedSlash > 1
                ? parsedSlash / 100
                : parsedSlash
            : undefined);

    if (rawName.startsWith('var(')) {
        const varName = rawName.replace(/^var\(\s*/, '').replace(/\s*\)$/, '');
        const varVal = getCssVar(varName, target);
        if (varVal) {
            return resolvedAlpha !== undefined ? applyAlphaToCssColor(varVal, resolvedAlpha) : varVal;
        }
    }

    if (
        rawName.startsWith('#') ||
        rawName.startsWith('rgb') ||
        rawName.startsWith('hsl') ||
        rawName.startsWith('oklch')
    ) {
        return resolvedAlpha !== undefined ? applyAlphaToCssColor(rawName, resolvedAlpha) : rawName;
    }

    const lightDefaults: Record<string, string> = {
        background: '#ffffff',
        foreground: '#09090b',
        card: '#ffffff',
        'muted-foreground': '#71717a',
        muted: '#71717a',
        border: '#e4e4e7',
        primary: '#18181b',
        secondary: '#f4f4f5',
        destructive: '#ef4444',
        danger: '#ef4444',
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
        muted: '#a1a1aa',
        border: '#27272a',
        primary: '#fafafa',
        secondary: '#27272a',
        destructive: '#f87171',
        danger: '#f87171',
        success: '#34d399',
        warning: '#fbbf24',
        info: '#38bdf8',
        'chart-1': '#38bdf8',
        'chart-2': '#34d399',
        'chart-3': '#fbbf24',
        'chart-4': '#a78bfa',
        'chart-5': '#f87171',
    };

    const lowerName = rawName.toLowerCase();
    const cssVal = getCssVar(`--${lowerName}`, target);
    const color = cssVal || (isDark ? darkDefaults[lowerName] : lightDefaults[lowerName]) || rawName;

    if (resolvedAlpha !== undefined) {
        return applyAlphaToCssColor(color, resolvedAlpha);
    }

    return color;
}

export function getDefaultChartPalette(isDark = isVibeDarkActive(), target?: Element | null): string[] {
    return ['chart-1', 'chart-2', 'chart-3', 'chart-4', 'chart-5'].map((t) =>
        resolveVibeColor(t, isDark, undefined, target),
    );
}

export function applyVibeChartTheme<T extends ChartType>(
    userConfig: ChartConfiguration<T>,
    target?: Element | null,
): ChartConfiguration<T> {
    const config = cloneChartConfig(userConfig);
    const isDark = isVibeDarkActive(target);
    const palette = getDefaultChartPalette(isDark, target);
    const fontFamily = getCssVar('--font-sans', target) || "'Figtree', ui-sans-serif, system-ui, sans-serif";
    const textMuted = resolveVibeColor('muted-foreground', isDark, undefined, target);
    const textForeground = resolveVibeColor('foreground', isDark, undefined, target);
    const borderColor = resolveVibeColor('border', isDark, undefined, target);
    const cardBg = resolveVibeColor('card', isDark, undefined, target);
    const isRadial =
        config.type === 'radar' ||
        config.type === 'polarArea' ||
        config.type === 'doughnut' ||
        config.type === 'pie';

    const datasets = (config.data?.datasets ?? []).map((ds, index) => {
        const next = { ...ds } as Record<string, unknown>;
        const fallback = palette[index % palette.length];

        if (typeof next.borderColor === 'string') {
            next.borderColor = resolveVibeColor(next.borderColor, isDark, undefined, target);
        } else if (Array.isArray(next.borderColor)) {
            next.borderColor = next.borderColor.map((c) =>
                typeof c === 'string' ? resolveVibeColor(c, isDark, undefined, target) : c,
            );
        } else if (next.borderColor === undefined) {
            next.borderColor = isRadial && (config.type === 'doughnut' || config.type === 'pie') ? cardBg : fallback;
        }

        if (typeof next.backgroundColor === 'string') {
            next.backgroundColor = resolveVibeColor(next.backgroundColor, isDark, undefined, target);
        } else if (Array.isArray(next.backgroundColor)) {
            next.backgroundColor = next.backgroundColor.map((entry) =>
                typeof entry === 'string' ? resolveVibeColor(entry, isDark, undefined, target) : entry,
            );
        } else if (next.backgroundColor === undefined) {
            next.backgroundColor =
                config.type === 'doughnut' || config.type === 'pie'
                    ? palette
                    : config.type === 'polarArea'
                      ? palette.map((c) => applyAlphaToCssColor(c, 0.72))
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

    const buildCartesianScale = (cur: Record<string, unknown> = {}, tickPadding = 6) => {
        const curGrid = (cur.grid as Record<string, unknown>) ?? {};
        const curTicks = (cur.ticks as Record<string, unknown>) ?? {};
        const curBorder = (cur.border as Record<string, unknown>) ?? {};
        const curTitle = cur.title as Record<string, unknown> | undefined;
        return {
            ...cur,
            grid: {
                color: borderColor,
                tickColor: 'transparent',
                drawBorder: false,
                lineWidth: 1,
                ...curGrid,
            },
            ticks: {
                color: textMuted,
                font: { family: fontFamily, size: 11 },
                padding: tickPadding,
                ...curTicks,
            },
            border: {
                display: false,
                ...curBorder,
            },
            ...(curTitle
                ? {
                      title: {
                          color: textMuted,
                          font: { family: fontFamily, size: 11, weight: '500' },
                          ...curTitle,
                      },
                  }
                : {}),
        };
    };

    const themedScales: Record<string, unknown> = { ...userScales };
    if (config.type === 'radar' || config.type === 'polarArea') {
        const rScale = (themedScales.r ?? {}) as Record<string, unknown>;
        themedScales.r = {
            ...rScale,
            grid: { color: borderColor, ...((rScale.grid as Record<string, unknown>) ?? {}) },
            angleLines: { color: borderColor, ...((rScale.angleLines as Record<string, unknown>) ?? {}) },
            pointLabels: {
                color: textMuted,
                font: { family: fontFamily, size: 11 },
                ...((rScale.pointLabels as Record<string, unknown>) ?? {}),
            },
            ticks: {
                color: textMuted,
                backdropColor: 'transparent',
                font: { family: fontFamily, size: 10 },
                ...((rScale.ticks as Record<string, unknown>) ?? {}),
            },
        };
    } else if (config.type !== 'doughnut' && config.type !== 'pie') {
        themedScales.x = buildCartesianScale(themedScales.x as Record<string, unknown> | undefined, 6);
        themedScales.y = buildCartesianScale(themedScales.y as Record<string, unknown> | undefined, 8);
        for (const [axisId, axisCfg] of Object.entries(userScales)) {
            if (axisId !== 'x' && axisId !== 'y' && axisCfg && typeof axisCfg === 'object') {
                themedScales[axisId] = buildCartesianScale(axisCfg, 8);
            }
        }
    }

    const tooltipBg = typeof userTooltip.backgroundColor === 'string'
        ? resolveVibeColor(userTooltip.backgroundColor, isDark, undefined, target)
        : cardBg;
    const tooltipBorder = typeof userTooltip.borderColor === 'string'
        ? resolveVibeColor(userTooltip.borderColor, isDark, undefined, target)
        : borderColor;
    const tooltipTitle = typeof userTooltip.titleColor === 'string'
        ? resolveVibeColor(userTooltip.titleColor, isDark, undefined, target)
        : textForeground;
    const tooltipBody = typeof userTooltip.bodyColor === 'string'
        ? resolveVibeColor(userTooltip.bodyColor, isDark, undefined, target)
        : textMuted;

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
                    display: userLegend.display !== false,
                    position: userLegend.position ?? 'top',
                    align: userLegend.align ?? 'end',
                    ...userLegend,
                    labels: {
                        color: textMuted,
                        font: { family: fontFamily, size: 11, weight: '500' },
                        boxWidth: 10,
                        boxHeight: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        ...((userLegend.labels as Record<string, unknown>) ?? {}),
                    },
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: tooltipBg,
                    titleColor: tooltipTitle,
                    bodyColor: tooltipBody,
                    borderColor: tooltipBorder,
                    borderWidth: 1,
                    padding: { top: 8, bottom: 8, left: 12, right: 12 },
                    cornerRadius: 8,
                    displayColors: true,
                    boxWidth: 8,
                    boxHeight: 8,
                    usePointStyle: true,
                    titleFont: { family: fontFamily, size: 12, weight: '600' },
                    bodyFont: { family: fontFamily, size: 12, weight: '400' },
                    ...userTooltip,
                },
                title: userTitle.display
                    ? {
                          color: textForeground,
                          font: { family: fontFamily, size: 14, weight: '600', ...((userTitle.font as Record<string, unknown>) ?? {}) },
                          ...userTitle,
                      }
                    : userTitle,
                subtitle: userSubtitle.display
                    ? {
                          color: textMuted,
                          font: { family: fontFamily, size: 12, weight: '400', ...((userSubtitle.font as Record<string, unknown>) ?? {}) },
                          ...userSubtitle,
                      }
                    : userSubtitle,
            },
            scales: themedScales as ChartConfiguration<T>['options'] extends { scales?: infer S } ? S : never,
        } as unknown as ChartConfiguration<T>['options'],
    };
}

