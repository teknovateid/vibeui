export type VibeColorMode = 'light' | 'dark' | 'system';
/**
 * Apply color scheme to `<html class="dark|light">` and `<meta name="color-scheme">`
 * so Tailwind `@custom-variant dark` and native UI controls stay synced across Blade and React.
 */
export declare function applyVibeColorMode(mode: VibeColorMode): boolean;
export declare function useVibeTheme(defaultMode?: VibeColorMode): {
    mode: VibeColorMode;
    isDark: boolean;
    setMode: (nextMode: VibeColorMode) => void;
    toggle: () => void;
};
