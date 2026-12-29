const VIBE_PREFIX = window.VIBE_PREFIX || 'vibe';
const THEME_KEY = `${VIBE_PREFIX}-theme`;

function applyPrimaryFallbackVars(root, source) {
    const activeHex = source?.customHex;
    const isDark = root.classList.contains('dark');
    const isDefaultSlate = activeHex && (activeHex.toLowerCase() === '#18181b' || activeHex.toLowerCase() === '#0a0b0a');
    const activePrimary = isDefaultSlate ? (isDark ? '#f9fafa' : '#0a0b0a') : activeHex;

    if (!activePrimary) {
        ['--primary', '--color-primary', '--ring', '--color-ring', '--primary-foreground', '--color-primary-foreground'].forEach((prop) => {
            root.style.removeProperty(prop);
        });
        return;
    }

    root.style.setProperty('--primary', activePrimary, 'important');
    root.style.setProperty('--color-primary', activePrimary, 'important');
    root.style.setProperty('--ring', activePrimary, 'important');
    root.style.setProperty('--color-ring', activePrimary, 'important');

    const fgMode = isDark ? (source?.primaryFgModeDark || source?.primaryFgMode) : (source?.primaryFgModeLight || source?.primaryFgMode);
    const customFg = normalizeHex(isDark ? (source?.primaryCustomFgDark || source?.primaryCustomFg) : (source?.primaryCustomFgLight || source?.primaryCustomFg));
    const fg = (fgMode === 'custom' && customFg)
        ? customFg
        : getReadableForeground(activePrimary, '#09090b', '#ffffff');

    root.style.setProperty('--primary-foreground', fg, 'important');
    root.style.setProperty('--color-primary-foreground', fg, 'important');
}

function applyInitialOverride() {
    try {
        const globalTheme = window.VIBE_GLOBAL_THEME;
        const isLocked = globalTheme && globalTheme.is_locked;
        const storageMode = window.VIBE_THEME_STORAGE_MODE || 'hybrid';

        const styleId = `${VIBE_PREFIX}-theme-override`;
        const existing = document.getElementById(styleId);
        const ssrGlobalCss = (existing && existing.tagName === 'STYLE' && existing.textContent?.trim())
            ? existing.textContent
            : null;
        const resolvedGlobalCss = globalTheme?.css || ssrGlobalCss;
        const resolvedGlobalCssUrl = !resolvedGlobalCss
            ? (window.VIBE_GLOBAL_THEME_CSS_URL || (existing?.tagName === 'LINK' ? existing.getAttribute('href') : null))
            : null;

        let activeCss = null;
        let activeCssUrl = null;
        let activeTokens = null;

        if (storageMode === 'global_only' || (isLocked && storageMode !== 'local_only')) {
            if (globalTheme || resolvedGlobalCssUrl) {
                activeCss = resolvedGlobalCss;
                activeCssUrl = resolvedGlobalCssUrl;
                activeTokens = globalTheme?.tokens || null;
            }
        } else {
            const stored = localStorage.getItem(THEME_KEY);
            if (stored && stored.startsWith('{')) {
                const parsed = JSON.parse(stored);
                if (parsed) {
                    activeCss = parsed.css;
                    activeTokens = parsed;
                }
            }
            if (!activeCss && !activeTokens?.customHex && storageMode !== 'local_only' && (globalTheme || resolvedGlobalCssUrl)) {
                activeCss = resolvedGlobalCss;
                activeCssUrl = resolvedGlobalCssUrl;
                activeTokens = globalTheme?.tokens || null;
            }
        }

        if (activeCss) {
            syncOverrideStyleElement(styleId, activeCss);
        } else if (activeCssUrl) {
            syncOverrideLinkElement(styleId, activeCssUrl);
        } else {
            syncOverrideStyleElement(styleId, '');
            applyPrimaryFallbackVars(document.documentElement, activeTokens);
        }
    } catch (e) {}
}

// Injeksi instan override CSS secepat mungkin saat theme.js dimuat
applyInitialOverride();

const ThemeManager = {
    animation: 'curtain', // curtain, shutter, diagonal, wipe
    duration: 700, // Durasi animasi transisi dalam milidetik (misal: 650ms agar terlihat mulus dan elegan)
    _liveGlobalOverride: null,

    defaultConfig: {
        mode: 'system',
        sidebar: null,
        form: null,
        badge: null,
        preset: null,
        radius: null,
        fontName: null,
        fontValue: null,
        themeAnimation: 'curtain',
        css: null,
    },

    init() {
        const config = this.getConfig();
        this.applyTheme(config.mode);
        this.applyComponentThemes(config);
        if (!this._mediaListenerRegistered) {
            this._mediaListenerRegistered = true;
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                if (this.getConfig().mode === 'system') {
                    this.applyTheme('system');
                }
            });
        }
        if (!this._storageListenerRegistered) {
            this._storageListenerRegistered = true;
            window.addEventListener('storage', (e) => {
                if (e.key === THEME_KEY) {
                    this.init();
                }
            });
        }
    },

    syncFromStorageMode() {
        this._liveGlobalOverride = null;
        applyInitialOverride();
        this.init();
    },

    readLocalStored() {
        try {
            const stored = localStorage.getItem(THEME_KEY);
            if (!stored) return null;
            if (stored === 'dark' || stored === 'light' || stored === 'system') {
                const migratedConfig = { ...this.defaultConfig, mode: stored };
                localStorage.setItem(THEME_KEY, JSON.stringify(migratedConfig));
                return migratedConfig;
            }
            const parsed = JSON.parse(stored);
            if (parsed && typeof parsed === 'object') {
                delete parsed.animation;
                return parsed;
            }
        } catch (e) {}
        return null;
    },

    getConfig() {
        try {
            const globalTheme = window.VIBE_GLOBAL_THEME;
            const overrideEl = document.getElementById(`${VIBE_PREFIX}-theme-override`);
            const inlineOverrideCss = overrideEl?.tagName === 'STYLE' ? overrideEl.textContent : '';
            const globalCss = globalTheme?.css || inlineOverrideCss || '';
            const globalCssUrl = (!globalCss && !this._clearedGlobalOverride)
                ? (window.VIBE_GLOBAL_THEME_CSS_URL || (overrideEl?.tagName === 'LINK' ? overrideEl.getAttribute('href') : null))
                : null;
            const isLocked = globalTheme && globalTheme.is_locked;
            const storageMode = window.VIBE_THEME_STORAGE_MODE || 'hybrid';
            const localStored = this.readLocalStored();

            // In global_only: design tokens/CSS come strictly from global theme,
            // while light/dark/system mode remains per-browser in localStorage.
            if (storageMode === 'global_only') {
                const base = (globalTheme && globalTheme.tokens)
                    ? { ...this.defaultConfig, ...globalTheme.tokens, css: globalCss, cssUrl: globalCssUrl }
                    : { ...this.defaultConfig, cssUrl: globalCssUrl };
                if (this._liveGlobalOverride) {
                    if (this._liveGlobalOverride.tokens && typeof this._liveGlobalOverride.tokens === 'object') {
                        Object.assign(base, this._liveGlobalOverride.tokens);
                    }
                    if (typeof this._liveGlobalOverride.css === 'string') {
                        base.css = this._liveGlobalOverride.css;
                        base.cssUrl = null;
                    }
                }
                const localMode = localStored?.mode;
                if (localMode === 'dark' || localMode === 'light' || localMode === 'system') {
                    base.mode = localMode;
                }
                return base;
            }

            if (storageMode === 'local_only') {
                return localStored ? { ...this.defaultConfig, ...localStored } : { ...this.defaultConfig };
            }

            // Hybrid mode: respect lock if active, else localStorage, else global fallback
            if (isLocked && globalTheme && globalTheme.tokens) {
                return { ...this.defaultConfig, ...globalTheme.tokens, css: globalCss, cssUrl: globalCssUrl };
            }

            if (localStored) {
                return { ...this.defaultConfig, ...localStored };
            }

            if (globalTheme && globalTheme.tokens) {
                return { ...this.defaultConfig, ...globalTheme.tokens, css: globalCss, cssUrl: globalCssUrl };
            }
        } catch (e) {
            console.warn("VibeTheme: Gagal mem-parsing konfigurasi tema, kembali ke default.", e);
        }
        return { ...this.defaultConfig };
    },

    saveConfig(config) {
        const globalTheme = window.VIBE_GLOBAL_THEME;
        const isLocked = globalTheme && globalTheme.is_locked;
        const storageMode = window.VIBE_THEME_STORAGE_MODE || 'hybrid';

        try {
            if (storageMode === 'global_only') {
                // Keep non-mode keys intact if user temporarily toggled storage modes,
                // while persisting only light/dark/system mode in localStorage.
                const existing = this.readLocalStored() || {};
                const nextLocal = { ...existing, mode: config.mode || 'system' };
                delete nextLocal.animation;
                localStorage.setItem(THEME_KEY, JSON.stringify(nextLocal));
            } else if (!isLocked || storageMode === 'local_only') {
                const toSave = { ...config };
                delete toSave.animation;
                localStorage.setItem(THEME_KEY, JSON.stringify(toSave));
            }
        } catch (e) {}

        this.applyComponentThemes(config);
        
        window.dispatchEvent(new CustomEvent(`${VIBE_PREFIX}-theme-changed`, { 
            detail: config 
        }));
    },

    setMode(mode, event = null) {
        const config = this.getConfig();
        let targetIsDark = false;
        if (mode === 'dark') {
            targetIsDark = true;
        } else if (mode === 'light') {
            targetIsDark = false;
        } else {
            targetIsDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }

        const currentlyDark = document.documentElement.classList.contains('dark');
        if (config.mode === mode && targetIsDark === currentlyDark) return;

        if (targetIsDark === currentlyDark) {
            config.mode = mode;
            this.saveConfig(config);
            this.applyTheme(mode);
            return;
        }

        this._switchWithTransition(() => {
            config.mode = mode;
            this.saveConfig(config);
            this.applyTheme(mode);
        }, targetIsDark, event);
    },

    setComponent(component, value) {
        const config = this.getConfig();
        if (config.hasOwnProperty(component)) {
            config[component] = value;
            this.saveConfig(config);
        }
    },

    setCssOverride(css, extraData = {}) {
        this._clearedGlobalOverride = false;
        const storageMode = window.VIBE_THEME_STORAGE_MODE || 'hybrid';
        if (storageMode === 'global_only') {
            const sanitizedExtra = { ...extraData };
            delete sanitizedExtra.mode;
            this._liveGlobalOverride = { css, tokens: sanitizedExtra };
        }
        const config = this.getConfig();
        config.css = css;
        config.cssUrl = null;
        Object.assign(config, extraData);
        this.saveConfig(config);
    },

    clearCssOverride() {
        this._liveGlobalOverride = null;
        this._clearedGlobalOverride = true;
        const config = this.getConfig();
        delete config.css;
        delete config.cssUrl;
        delete config.preset;
        delete config.customHex;
        delete config.radius;
        delete config.fontName;
        delete config.fontValue;
        delete config.motionPreset;
        delete config.themeAnimation;
        delete config.sidebarPreset;
        delete config.customSidebarBg;
        delete config.customSidebarFg;
        delete config.customSidebarBorder;
        delete config.headerPreset;
        delete config.customHeaderBg;
        delete config.customHeaderFg;
        delete config.customHeaderBorder;
        delete config.navStyle;
        delete config.navDensity;
        delete config.navIndicator;
        delete config.navCustomActiveBg;
        delete config.navCustomActiveFg;
        delete config.navCustomIndicator;
        delete config.primaryFgMode;
        delete config.primaryFgModeLight;
        delete config.primaryFgModeDark;
        delete config.primaryCustomFg;
        delete config.primaryCustomFgLight;
        delete config.primaryCustomFgDark;
        delete config.surfaceLinkOverlayFg;
        delete config.surfaceLinkOverlayFgLight;
        delete config.surfaceLinkOverlayFgDark;
        [
            'surfaceCustomBg', 'surfaceCustomFg', 'surfaceCustomCard', 'surfaceCustomCardFg',
            'surfaceCustomSecondary', 'surfaceCustomSecondaryFg', 'surfaceCustomMuted', 'surfaceCustomMutedFg',
            'surfaceCustomPopoverFg', 'surfaceCustomContainerFg', 'sidebarCustomFg', 'headerCustomFg',
            'navCustomHoverBg', 'navCustomHoverFg', 'tableCustomHeaderFg',
        ].forEach((base) => {
            delete config[base];
            delete config[`${base}Light`];
            delete config[`${base}Dark`];
        });
        [
            'sidebarFgMode', 'headerFgMode', 'tableFgMode',
        ].forEach((base) => {
            delete config[base];
            delete config[`${base}Light`];
            delete config[`${base}Dark`];
        });
        [
            'semanticCustomSuccess', 'semanticCustomSuccessFg',
            'semanticCustomWarning', 'semanticCustomWarningFg',
            'semanticCustomDestructive', 'semanticCustomDestructiveFg',
            'semanticCustomInfo', 'semanticCustomInfoFg',
        ].forEach((prop) => { delete config[prop]; });
        this.saveConfig(config);

        const root = document.documentElement;
        [
            'primary', 'ring', 'primary-foreground',
            'background', 'foreground', 'card', 'card-foreground',
            'popover', 'popover-foreground', 'container', 'container-foreground',
            'secondary', 'secondary-foreground', 'muted', 'muted-foreground',
            'sidebar-foreground', 'header-foreground', 'table-header-foreground',
            'nav-active-bg', 'nav-active-fg', 'nav-hover-bg', 'nav-hover-fg', 'nav-indicator',
            'success-foreground', 'warning-foreground', 'destructive-foreground', 'info-foreground',
        ].forEach((prop) => {
            root.style.removeProperty(`--${prop}`);
            root.style.removeProperty(`--color-${prop}`);
        });
    },

    setAnimation(animation) {
        const valid = ['curtain', 'shutter', 'diagonal', 'wipe'];
        if (valid.includes(animation)) {
            this.animation = animation;
        }
    },

    getAnimation() {
        const valid = ['curtain', 'shutter', 'diagonal', 'wipe'];
        const configured = this.getConfig()?.themeAnimation;
        if (valid.includes(configured)) {
            return configured;
        }
        return valid.includes(this.animation) ? this.animation : 'curtain';
    },

    toggle(event = null) {
        const isDark = document.documentElement.classList.contains('dark');
        const nextTheme = isDark ? 'light' : 'dark';
        const targetIsDark = nextTheme === 'dark';

        this._switchWithTransition(() => {
            const config = this.getConfig();
            config.mode = nextTheme;
            this.saveConfig(config);
            this.applyTheme(nextTheme);
        }, targetIsDark, event);
    },

    _switchWithTransition(callback, targetIsDarkOrEvent = false, event = null) {
        let targetIsDark = false;
        if (typeof targetIsDarkOrEvent === 'boolean') {
            targetIsDark = targetIsDarkOrEvent;
        } else if (targetIsDarkOrEvent && typeof targetIsDarkOrEvent === 'object') {
            event = targetIsDarkOrEvent;
            targetIsDark = !document.documentElement.classList.contains('dark');
        }

        const isAppearanceTransition = typeof document.startViewTransition === 'function'
            && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
            && !window.VibeMotion?.isReducedMotion?.();

        if (!isAppearanceTransition) {
            document.documentElement.classList.add('theme-switching');
            callback();
            requestAnimationFrame(() => {
                document.documentElement.classList.remove('theme-switching');
            });
            return;
        }

        const animType = this.getAnimation();

        let clipPathKeyframes = [];
        let duration = typeof this.duration === 'number' ? this.duration : 650;

        if (animType === 'shutter') {
            // Cinema Aperture: terbuka simetris dari tengah ke kiri dan kanan
            clipPathKeyframes = ['inset(0 50% 0 50%)', 'inset(0 0 0 0)'];
        } else if (animType === 'diagonal') {
            // Diagonal Cyber Slash: membelah sudut layar secara miring
            clipPathKeyframes = targetIsDark
                ? ['polygon(0 0, 0 0, 0 0, 0 0)', 'polygon(0 0, 200% 0, 0 200%, 0 0)']
                : ['polygon(100% 0, 100% 0, 100% 0, 100% 0)', 'polygon(100% 0, -100% 0, 100% 200%, 100% 0)'];
        } else if (animType === 'wipe') {
            // Horizontal Curtain: menyapu dari kanan ke kiri
            clipPathKeyframes = ['inset(0 0 0 100%)', 'inset(0 0 0 0)'];
        } else {
            // Default: 'curtain' (Dusk & Dawn Horizon):
            // Mode Gelap: Tirai malam turun dari atas ke bawah
            // Mode Terang: Cahaya fajar naik dari bawah ke atas
            clipPathKeyframes = targetIsDark
                ? ['inset(0 0 100% 0)', 'inset(0 0 0 0)']
                : ['inset(100% 0 0 0)', 'inset(0 0 0 0)'];
        }

        document.documentElement.classList.add('theme-switching');

        let transition;
        try {
            transition = document.startViewTransition(() => {
                callback();
            });
        } catch (e) {
            document.documentElement.classList.remove('theme-switching');
            return;
        }

        transition.ready.then(() => {
            document.documentElement.classList.remove('theme-switching');

            try {
                document.documentElement.animate(
                    {
                        clipPath: clipPathKeyframes
                    },
                    {
                        duration: duration,
                        easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
                        pseudoElement: '::view-transition-new(root)'
                    }
                );
            } catch (e) {}
        }).catch(() => {
            document.documentElement.classList.remove('theme-switching');
        });

        if (transition.finished) {
            transition.finished
                .catch(() => {})
                .finally(() => {
                    document.documentElement.classList.remove('theme-switching');
                });
        }

        if (transition.updateCallbackDone) {
            transition.updateCallbackDone.catch(() => {});
        }
    },

    applyTheme(mode) {
        let isDark = false;
        let metaScheme = 'light dark';
        if (mode === 'dark') {
            isDark = true;
            metaScheme = 'dark';
        } else if (mode === 'light') {
            isDark = false;
            metaScheme = 'light';
        } else {
            isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }

        const colorSchemeMeta = document.querySelector('meta[name="color-scheme"]');
        if (colorSchemeMeta) {
            colorSchemeMeta.content = metaScheme;
        }

        if (isDark) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }

        try {
            document.cookie = `${VIBE_PREFIX}_theme=${isDark ? 'dark' : 'light'}; path=/; max-age=31536000; SameSite=Lax`;
        } catch (e) {}
    },

    applyComponentThemes(config) {
        const root = document.documentElement;
        
        // Menyuntikkan class tema per-komponen ke tag <html> (e.g. .theme-sidebar-blue)
        ['sidebar', 'form', 'badge'].forEach(component => {
            const prefix = `theme-${component}-`;
            Array.from(root.classList).forEach(cls => {
                if (cls.startsWith(prefix)) root.classList.remove(cls);
            });
            if (config[component]) {
                root.classList.add(`${prefix}${config[component]}`);
            }
        });

        // Terapkan penimpaan variabel CSS tema (seperti --primary, --ring, --radius) jika ada
        const overrideStyleId = `${VIBE_PREFIX}-theme-override`;
        if (config.css) {
            syncOverrideStyleElement(overrideStyleId, config.css);
        } else if (config.cssUrl) {
            syncOverrideLinkElement(overrideStyleId, config.cssUrl);
        } else {
            syncOverrideStyleElement(overrideStyleId, '');
        }

        let configuredFont = config.fontValue || config.fontName || config.selectedFontValue || config.selectedFontName || null;
        if (!configuredFont && typeof config.css === 'string') {
            const fontMatch = config.css.match(/--font-sans\s*:\s*([^;!]+)/i);
            if (fontMatch && fontMatch[1]) {
                configuredFont = fontMatch[1].trim();
            }
        }
        if (configuredFont) {
            ensureFontLoaded(configuredFont);
        }

        if (config.customHex && !config.css) {
            applyPrimaryFallbackVars(root, config);
        } else {
            ['--primary', '--color-primary', '--ring', '--color-ring', '--primary-foreground', '--color-primary-foreground'].forEach((prop) => {
                root.style.removeProperty(prop);
            });
        }
    }
};

ThemeManager.init();
window.VibeTheme = ThemeManager;

// Safely track registered Alpine.data components and prevent single-argument calls from wiping data callbacks
const registeredAlpineData = new Set();

function patchAlpineData(alpine = window.Alpine) {
    if (!alpine || alpine._vibePatched) return;
    alpine._vibePatched = true;

    const originalData = alpine.data;
    alpine.data = function (name, callback) {
        if (arguments.length < 2 || typeof callback !== 'function') {
            return registeredAlpineData.has(name);
        }
        registeredAlpineData.add(name);
        return originalData.call(alpine, name, callback);
    };
}

if (window.Alpine) {
    patchAlpineData(window.Alpine);
}
document.addEventListener('alpine:init', () => {
    if (window.Alpine) {
        patchAlpineData(window.Alpine);
    }
}, { capture: true });
document.addEventListener('livewire:init', () => {
    if (window.Alpine) {
        patchAlpineData(window.Alpine);
    }
});

// Re-apply theme before and after Livewire SPA navigation
document.addEventListener('livewire:navigating', () => {
    ThemeManager.init();
});

document.addEventListener('livewire:navigated', () => {
    ThemeManager.init();

    const mainEl = document.querySelector('main');
    if (mainEl && !window.VibeMotion) {
        const clearPageEnter = () => mainEl.classList.remove('page-enter');
        mainEl.classList.remove('page-enter');
        void mainEl.offsetWidth;
        mainEl.classList.add('page-enter');
        mainEl.addEventListener('animationend', clearPageEnter, { once: true });
        mainEl.addEventListener('animationcancel', clearPageEnter, { once: true });
    }

    if (typeof window.VibeInitDataTable === 'function') {
        window.VibeInitDataTable(document);
    }
});

// Safely catch and suppress browser View Transition abort errors (e.g. viewport size changes or tab visibility changes)
if (typeof window !== 'undefined' && !window.__vibe_vt_handler_registered__) {
    window.__vibe_vt_handler_registered__ = true;
    window.addEventListener('unhandledrejection', (event) => {
        const err = event.reason;
        if (
            err &&
            (err.name === 'InvalidStateError' || err.name === 'AbortError') &&
            typeof err.message === 'string' &&
            err.message.toLowerCase().includes('transition was aborted')
        ) {
            event.preventDefault();
        }
    });
}

import { appearanceController, ensureFontLoaded, normalizeHex, getReadableForeground, syncOverrideStyleElement, syncOverrideLinkElement } from './appearance.js';
export { appearanceController, ensureFontLoaded, normalizeHex, getReadableForeground, syncOverrideStyleElement, syncOverrideLinkElement };


