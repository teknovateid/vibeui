import { useCallback, useEffect, useState } from 'react';

export type VibeColorMode = 'light' | 'dark' | 'system';

const THEME_STORAGE_KEY = 'vibe-theme';
const SCHEME_STORAGE_KEY = 'color-scheme';

function resolveSystemDark(): boolean {
    if (typeof window === 'undefined' || typeof window.matchMedia !== 'function') {
        return false;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches;
}

function isColorMode(value: unknown): value is VibeColorMode {
    return value === 'light' || value === 'dark' || value === 'system';
}

function readStoredMode(): VibeColorMode {
    if (typeof window === 'undefined') {
        return 'system';
    }

    try {
        const storedTheme = window.localStorage.getItem(THEME_STORAGE_KEY);
        if (storedTheme) {
            if (storedTheme.startsWith('{')) {
                const parsed = JSON.parse(storedTheme) as { mode?: unknown };
                if (isColorMode(parsed?.mode)) {
                    return parsed.mode;
                }
            } else if (isColorMode(storedTheme)) {
                return storedTheme;
            }
        }

        const storedScheme = window.localStorage.getItem(SCHEME_STORAGE_KEY);
        if (storedScheme === 'light' || storedScheme === 'dark') {
            return storedScheme;
        }
        if (storedScheme === 'light dark') {
            return 'system';
        }
    } catch {
        // Ignore storage read failures in restricted contexts
    }

    if (typeof document !== 'undefined') {
        if (document.documentElement.classList.contains('dark')) {
            return 'dark';
        }
        if (document.documentElement.classList.contains('light')) {
            return 'light';
        }
    }

    return 'system';
}

function persistColorMode(mode: VibeColorMode): void {
    try {
        const existing = window.localStorage.getItem(THEME_STORAGE_KEY);
        if (existing && existing.startsWith('{')) {
            const parsed = JSON.parse(existing) as Record<string, unknown>;
            if (parsed && typeof parsed === 'object') {
                window.localStorage.setItem(THEME_STORAGE_KEY, JSON.stringify({ ...parsed, mode }));
            }
        } else {
            window.localStorage.setItem(THEME_STORAGE_KEY, mode);
        }

        if (mode === 'system') {
            window.localStorage.removeItem(SCHEME_STORAGE_KEY);
        } else {
            window.localStorage.setItem(SCHEME_STORAGE_KEY, mode);
        }
    } catch {
        // Ignore storage write errors
    }
}

/**
 * Apply color scheme to `<html class="dark|light">` and `<meta name="color-scheme">`
 * so Tailwind `@custom-variant dark` and native UI controls stay synced across Blade and React.
 */
export function applyVibeColorMode(mode: VibeColorMode): boolean {
    if (typeof document === 'undefined') {
        return false;
    }

    const isDark = mode === 'dark' || (mode === 'system' && resolveSystemDark());
    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.classList.toggle('light', !isDark);

    const schemeContent = mode === 'system' ? 'light dark' : mode;
    document.querySelectorAll<HTMLMetaElement>('meta[name="color-scheme"]').forEach((meta) => {
        meta.content = schemeContent;
    });

    persistColorMode(mode);

    window.dispatchEvent(new CustomEvent('vibe-theme-changed', { detail: { mode, isDark } }));

    return isDark;
}

export function useVibeTheme(defaultMode: VibeColorMode = 'system') {
    const [mode, setModeState] = useState<VibeColorMode>(defaultMode);
    const [isDark, setIsDark] = useState<boolean>(false);

    useEffect(() => {
        const initialMode = readStoredMode();
        setModeState(initialMode);
        setIsDark(applyVibeColorMode(initialMode));

        const media = window.matchMedia?.('(prefers-color-scheme: dark)');
        const onMediaChange = () => {
            const current = readStoredMode();
            if (current === 'system') {
                setIsDark(applyVibeColorMode('system'));
            }
        };

        const onExternalChange = (event: Event) => {
            const detail = (event as CustomEvent<{ mode?: VibeColorMode; isDark?: boolean }>).detail;
            if (detail?.mode && isColorMode(detail.mode)) {
                setModeState(detail.mode);
            }
            if (typeof detail?.isDark === 'boolean') {
                setIsDark(detail.isDark);
            } else {
                setIsDark(document.documentElement.classList.contains('dark'));
            }
        };

        const onStorage = (event: StorageEvent) => {
            if (event.key === THEME_STORAGE_KEY || event.key === SCHEME_STORAGE_KEY) {
                const nextMode = readStoredMode();
                setModeState(nextMode);
                setIsDark(applyVibeColorMode(nextMode));
            }
        };

        media?.addEventListener?.('change', onMediaChange);
        window.addEventListener('vibe-theme-changed', onExternalChange);
        window.addEventListener('storage', onStorage);

        return () => {
            media?.removeEventListener?.('change', onMediaChange);
            window.removeEventListener('vibe-theme-changed', onExternalChange);
            window.removeEventListener('storage', onStorage);
        };
    }, []);

    const setMode = useCallback((nextMode: VibeColorMode) => {
        setModeState(nextMode);
        setIsDark(applyVibeColorMode(nextMode));
    }, []);

    const toggle = useCallback(() => {
        setMode(isDark ? 'light' : 'dark');
    }, [isDark, setMode]);

    return { mode, isDark, setMode, toggle };
}
