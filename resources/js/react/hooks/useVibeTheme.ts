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

function readStoredMode(): VibeColorMode {
    if (typeof window === 'undefined') {
        return 'system';
    }

    try {
        const stored = window.localStorage.getItem(THEME_STORAGE_KEY) || window.localStorage.getItem(SCHEME_STORAGE_KEY);
        if (stored === 'light' || stored === 'dark' || stored === 'system') {
            return stored;
        }
    } catch {
        // Ignore storage read failures in restricted contexts
    }

    if (typeof document !== 'undefined' && document.documentElement.classList.contains('dark')) {
        return 'dark';
    }

    return 'system';
}

/**
 * Apply color scheme to both `<html class="dark">` and `<meta name="color-scheme">`
 * so styles work identically in Vibe UI PHP and Laravel for Rust Inertia apps.
 */
export function applyVibeColorMode(mode: VibeColorMode): boolean {
    if (typeof document === 'undefined') {
        return false;
    }

    const isDark = mode === 'dark' || (mode === 'system' && resolveSystemDark());
    document.documentElement.classList.toggle('dark', isDark);

    const meta = document.querySelector<HTMLMetaElement>('meta[name="color-scheme"]');
    if (meta) {
        meta.content = mode === 'system' ? 'light dark' : mode;
    }

    try {
        window.localStorage.setItem(THEME_STORAGE_KEY, mode);
        window.localStorage.setItem(SCHEME_STORAGE_KEY, mode === 'system' ? 'light dark' : mode);
    } catch {
        // Ignore storage write errors
    }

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
            if (detail?.mode) {
                setModeState(detail.mode);
            }
            if (typeof detail?.isDark === 'boolean') {
                setIsDark(detail.isDark);
            } else {
                setIsDark(document.documentElement.classList.contains('dark'));
            }
        };

        media?.addEventListener?.('change', onMediaChange);
        window.addEventListener('vibe-theme-changed', onExternalChange);

        return () => {
            media?.removeEventListener?.('change', onMediaChange);
            window.removeEventListener('vibe-theme-changed', onExternalChange);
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
