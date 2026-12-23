/**
 * Vibe UI - Appearance & Theme Controller
 * Modular Single Source of Truth for Appearance Settings & Theme Customization.
 */

const VIBE_BUNNY_FONT_SLUGS = {
    figtree: 'figtree',
    inter: 'inter',
    'plus jakarta': 'plus-jakarta-sans',
    'plus jakarta sans': 'plus-jakarta-sans',
    outfit: 'outfit',
};

export function ensureFontLoaded(fontNameOrStack) {
    if (typeof document === 'undefined' || !fontNameOrStack || typeof fontNameOrStack !== 'string') return;
    const primary = fontNameOrStack.split(',')[0].replace(/['"]/g, '').trim();
    if (!primary) return;

    const slug = VIBE_BUNNY_FONT_SLUGS[primary.toLowerCase()];
    if (!slug) return;

    const canonicalFamily = slug === 'plus-jakarta-sans' ? 'plus jakarta sans' : slug.replace(/-/g, ' ');
    if (document.fonts) {
        for (const face of document.fonts) {
            const faceFamily = (face.family || '').replace(/['"]/g, '').trim().toLowerCase();
            if (faceFamily === canonicalFamily) {
                return;
            }
        }
    }

    const linkId = `vibe-bunny-font-${slug}`;
    if (document.getElementById(linkId)) return;

    const link = document.createElement('link');
    link.id = linkId;
    link.rel = 'stylesheet';
    link.href = `https://fonts.bunny.net/css?family=${slug}:400,500,600,700&display=swap`;
    link.setAttribute('data-navigate-once', 'true');
    if (document.head) {
        document.head.appendChild(link);
    }
}

export function syncOverrideStyleElement(overrideId, css) {
    if (typeof document === 'undefined' || !overrideId) return null;

    const existing = document.getElementById(overrideId);
    if (css) {
        if (!existing || existing.tagName !== 'STYLE') {
            const styleEl = document.createElement('style');
            styleEl.id = overrideId;
            styleEl.setAttribute('data-navigate-once', 'true');
            styleEl.textContent = css;
            if (existing) {
                existing.replaceWith(styleEl);
            } else if (document.head) {
                document.head.appendChild(styleEl);
            }
            return styleEl;
        }
        if (existing.textContent !== css) {
            existing.textContent = css;
        }
        return existing;
    }

    if (existing) {
        if (existing.tagName === 'STYLE') {
            existing.textContent = '';
        } else {
            existing.remove();
        }
    }

    return null;
}

export function syncOverrideLinkElement(overrideId, href) {
    if (typeof document === 'undefined' || !overrideId || !href) return null;

    const existing = document.getElementById(overrideId);
    if (existing && existing.tagName === 'LINK' && existing.getAttribute('href') === href) {
        return existing;
    }

    const linkEl = document.createElement('link');
    linkEl.id = overrideId;
    linkEl.rel = 'stylesheet';
    linkEl.href = href;
    linkEl.setAttribute('data-navigate-once', 'true');
    linkEl.setAttribute('data-vibe-global-override', 'true');

    if (existing) {
        existing.replaceWith(linkEl);
    } else if (document.head) {
        document.head.appendChild(linkEl);
    }

    return linkEl;
}

export function normalizeHex(val, fallback = null) {
    if (typeof val !== 'string') return fallback;
    const raw = val.trim();
    if (!raw) return fallback;
    let clean = raw.replace(/^#/, '');
    if (/^[0-9a-fA-F]{3}$/.test(clean)) {
        clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
    }
    if (/^[0-9a-fA-F]{6}$/.test(clean)) {
        return `#${clean.toLowerCase()}`;
    }
    return fallback;
}

export function getRelativeLuminance(color) {
    const hex = normalizeHex(color);
    let r8, g8, b8;
    if (hex) {
        r8 = parseInt(hex.slice(1, 3), 16);
        g8 = parseInt(hex.slice(3, 5), 16);
        b8 = parseInt(hex.slice(5, 7), 16);
    } else {
        const m = typeof color === 'string' && color.match(/rgba?\(\s*([\d.]+)\s*,\s*([\d.]+)\s*,\s*([\d.]+)/i);
        if (!m) return 0.5;
        r8 = Number(m[1]);
        g8 = Number(m[2]);
        b8 = Number(m[3]);
    }
    const [r, g, b] = [r8, g8, b8].map((v) => {
        const s = Math.max(0, Math.min(255, v)) / 255;
        return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

export function getContrastRatio(fg, bg) {
    const l1 = getRelativeLuminance(fg);
    const l2 = getRelativeLuminance(bg);
    return (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
}

export function getReadableForeground(bg, darkInk = '#09090b', lightInk = '#fafafa') {
    if (!bg) return darkInk;
    return getContrastRatio(darkInk, bg) >= getContrastRatio(lightInk, bg) ? darkInk : lightInk;
}

export function mixMutedForeground(fgHex, bgHex) {
    const fg = normalizeHex(fgHex, '#09090b');
    const bg = normalizeHex(bgHex, '#ffffff');
    const channels = (h) => [parseInt(h.slice(1, 3), 16), parseInt(h.slice(3, 5), 16), parseInt(h.slice(5, 7), 16)];
    const [fr, fgC, fb] = channels(fg);
    const [br, bgC, bb] = channels(bg);
    const hex = (n) => Math.max(0, Math.min(255, Math.round(n))).toString(16).padStart(2, '0');
    const baseRatio = getContrastRatio('#ffffff', bg) > getContrastRatio('#09090b', bg) ? 0.64 : 0.58;
    for (let ratio = baseRatio; ratio <= 0.92; ratio += 0.06) {
        const candidate = `#${hex(fr * ratio + br * (1 - ratio))}${hex(fgC * ratio + bgC * (1 - ratio))}${hex(fb * ratio + bb * (1 - ratio))}`;
        if (getContrastRatio(candidate, bg) >= 4.5) return candidate;
    }
    return fg;
}

const MODE_SCALAR_BASES = [
    'primaryFgMode',
    'selectedSurface',
    'surfaceLinkOverlayFg',
    'sidebarStyle',
    'sidebarFgMode',
    'sidebarBorderMode',
    'transparentSidebar',
    'headerStyle',
    'headerFgMode',
    'headerBorderMode',
    'headerGlassEffect',
    'navStyle',
    'navDensity',
    'navIndicator',
    'tableStyle',
    'tableFgMode',
];

const MODE_COLOR_BASES = [
    'primaryCustomFg',
    'surfaceCustomBg',
    'surfaceCustomFg',
    'surfaceCustomCard',
    'surfaceCustomCardFg',
    'surfaceCustomSecondary',
    'surfaceCustomSecondaryFg',
    'surfaceCustomMuted',
    'surfaceCustomMutedFg',
    'surfaceCustomPopoverFg',
    'surfaceCustomContainerFg',
    'sidebarCustomBg',
    'sidebarCustomFg',
    'sidebarCustomBorder',
    'headerCustomBg',
    'headerCustomFg',
    'headerCustomBorder',
    'navCustomActiveBg',
    'navCustomActiveFg',
    'navCustomHoverBg',
    'navCustomHoverFg',
    'navCustomIndicator',
    'tableCustomHeaderBg',
    'tableCustomHeaderFg',
    'tableCustomBorder',
    'tableCustomRowHover',
];

const SEMANTIC_CUSTOM_PROPS = [
    'semanticCustomSuccess', 'semanticCustomSuccessFg',
    'semanticCustomWarning', 'semanticCustomWarningFg',
    'semanticCustomDestructive', 'semanticCustomDestructiveFg',
    'semanticCustomInfo', 'semanticCustomInfoFg',
];

const VIBE_THEME_OVERRIDE_PROPS = [
    'primary', 'ring', 'primary-foreground',
    'background', 'foreground', 'card', 'card-foreground',
    'popover', 'popover-foreground', 'container', 'container-foreground',
    'secondary', 'secondary-foreground', 'muted', 'muted-foreground',
    'border', 'input', 'container-border',
    'sidebar', 'sidebar-foreground', 'sidebar-border',
    'header', 'header-foreground', 'header-border',
    'nav-active-bg', 'nav-active-fg', 'nav-hover-bg', 'nav-hover-fg', 'nav-indicator',
    'table-header', 'table-header-foreground', 'table-border', 'table-row-hover',
    'success', 'success-foreground', 'warning', 'warning-foreground',
    'destructive', 'destructive-foreground', 'info', 'info-foreground',
];

export function appearanceController() {
                const prefix = window.VIBE_PREFIX || 'vibe';
                const themeKey = prefix + '-theme-tokens';
                const styleId = prefix + '-theme-override';

                return {
                    // Compatibility with index.blade.php
                    selectedPreset: 'zinc',
                    selectedSidebarPreset: 'default',
                    selectedHeaderPreset: 'default',
                    showCssDrawer: false,
                    appearanceTab: 'theme',
                    appearanceTabOrder: ['theme', 'chrome', 'components', 'effects'],

                    // Dual-Storage Mode State (Local Storage vs Global Database + Cache)
                    scope: (window.VIBE_THEME_STORAGE_MODE === 'global_only') ? 'global' : 'local',
                    canManageGlobal: typeof window.VIBE_CAN_MANAGE_THEME !== 'undefined' ? !!window.VIBE_CAN_MANAGE_THEME : true,
                    isGlobalLocked: !!(window.VIBE_GLOBAL_THEME && window.VIBE_GLOBAL_THEME.is_locked),
                    globalUpdatedBy: window.VIBE_GLOBAL_THEME ? window.VIBE_GLOBAL_THEME.updated_by : null,
                    globalUpdatedAt: window.VIBE_GLOBAL_THEME ? window.VIBE_GLOBAL_THEME.updated_at : null,
                    storageMode: window.VIBE_THEME_STORAGE_MODE || 'hybrid',
                    isSavingGlobal: false,
                    _pendingGlobalSave: false,
                    _debounceSaveTimer: null,
                    _listenersBound: false,
                    _lastReadOnlyToastAt: 0,
                    isResettingGlobal: false,
                    isSavingStorageMode: false,

                    get isReadOnlyGlobal() {
                        return !this.canManageGlobal && (this.storageMode === 'global_only' || (this.isGlobalLocked && this.storageMode !== 'local_only'));
                    },


                    presets: {
                        zinc: {
                            name: 'Zinc',
                            color: '#0a0b0a',
                            light: '#0a0b0a',
                            lightFg: '#f9fafa',
                            dark: '#f9fafa',
                            darkFg: '#0a0b0a'
                        },
                        indigo: {
                            name: 'Indigo',
                            color: '#6366f1',
                            light: '#4f46e5',
                            lightFg: '#ffffff',
                            dark: '#818cf8',
                            darkFg: '#0a0b0a'
                        },
                        violet: {
                            name: 'Violet',
                            color: '#8b5cf6',
                            light: '#7c3aed',
                            lightFg: '#ffffff',
                            dark: '#a78bfa',
                            darkFg: '#0a0b0a'
                        },
                        blue: {
                            name: 'Blue',
                            color: '#2563eb',
                            light: '#2563eb',
                            lightFg: '#ffffff',
                            dark: '#38bdf8',
                            darkFg: '#0a0b0a'
                        },
                        emerald: {
                            name: 'Emerald',
                            color: '#10b981',
                            light: '#059669',
                            lightFg: '#ffffff',
                            dark: '#34d399',
                            darkFg: '#0a0b0a'
                        },
                        rose: {
                            name: 'Rose',
                            color: '#f43f5e',
                            light: '#e11d48',
                            lightFg: '#ffffff',
                            dark: '#fb7185',
                            darkFg: '#0a0b0a'
                        },
                        amber: {
                            name: 'Amber',
                            color: '#f59e0b',
                            light: '#d97706',
                            lightFg: '#ffffff',
                            dark: '#fbbf24',
                            darkFg: '#0a0b0a'
                        },
                        cyan: {
                            name: 'Cyan',
                            color: '#06b6d4',
                            light: '#0891b2',
                            lightFg: '#ffffff',
                            dark: '#22d3ee',
                            darkFg: '#0a0b0a'
                        }
                    },


                    sidebarPresets: {
                        default: {
                            name: 'Default',
                            light: {
                                bg: '#ffffff',
                                fg: '#09090b',
                                border: '#e4e4e7',
                                accent: '#f4f4f5',
                                accentFg: '#09090b'
                            },
                            dark: {
                                bg: '#0f0f12',
                                fg: '#fafafa',
                                border: '#27272a',
                                accent: '#18181b',
                                accentFg: '#fafafa'
                            }
                        },
                        dark: {
                            name: 'Dark Contrast',
                            light: {
                                bg: '#121312',
                                fg: '#f9fafa',
                                border: '#262726',
                                accent: '#1e1f1e',
                                accentFg: '#f9fafa'
                            },
                            dark: {
                                bg: '#0d0e0d',
                                fg: '#f9fafa',
                                border: '#222322',
                                accent: '#191a19',
                                accentFg: '#f9fafa'
                            }
                        },
                        zinc: {
                            name: 'Zinc Slate',
                            light: {
                                bg: '#18181b',
                                fg: '#f4f4f5',
                                border: '#27272a',
                                accent: '#27272a',
                                accentFg: '#f4f4f5'
                            },
                            dark: {
                                bg: '#09090b',
                                fg: '#f4f4f5',
                                border: '#27272a',
                                accent: '#18181b',
                                accentFg: '#f4f4f5'
                            }
                        },
                        subtle: {
                            name: 'Subtle Muted',
                            light: {
                                bg: '#f4f5f5',
                                fg: '#0a0b0a',
                                border: '#e5e6e5',
                                accent: '#e5e6e5',
                                accentFg: '#0a0b0a'
                            },
                            dark: {
                                bg: '#1a1b1a',
                                fg: '#f9fafa',
                                border: '#2b2c2b',
                                accent: '#262726',
                                accentFg: '#f9fafa'
                            }
                        },
                        navy: {
                            name: 'Deep Navy',
                            light: {
                                bg: '#0a0f24',
                                fg: '#f1f5f9',
                                border: '#1e293b',
                                accent: '#1e293b',
                                accentFg: '#f1f5f9'
                            },
                            dark: {
                                bg: '#060919',
                                fg: '#f1f5f9',
                                border: '#172033',
                                accent: '#111827',
                                accentFg: '#f1f5f9'
                            }
                        }
                    },


                    headerPresets: {
                        default: {
                            name: 'Default',
                            light: {
                                bg: '#ffffff',
                                fg: '#0a0b0a',
                                border: '#e5e6e5',
                                accent: '#f4f5f5',
                                accentFg: '#0a0b0a'
                            },
                            dark: {
                                bg: '#121312',
                                fg: '#f9fafa',
                                border: '#262726',
                                accent: '#1e1f1e',
                                accentFg: '#f9fafa'
                            }
                        },
                        glass: {
                            name: 'Translucent Glass',
                            light: {
                                bg: 'rgba(255, 255, 255, 0.85)',
                                fg: '#0a0b0a',
                                border: 'rgba(229, 230, 229, 0.8)',
                                accent: '#f4f5f5',
                                accentFg: '#0a0b0a'
                            },
                            dark: {
                                bg: 'rgba(18, 19, 18, 0.85)',
                                fg: '#f9fafa',
                                border: 'rgba(38, 39, 38, 0.8)',
                                accent: '#1e1f1e',
                                accentFg: '#f9fafa'
                            }
                        },
                        subtle: {
                            name: 'Subtle Muted',
                            light: {
                                bg: '#f4f5f5',
                                fg: '#0a0b0a',
                                border: '#e5e6e5',
                                accent: '#e5e6e5',
                                accentFg: '#0a0b0a'
                            },
                            dark: {
                                bg: '#1a1b1a',
                                fg: '#f9fafa',
                                border: '#2b2c2b',
                                accent: '#262726',
                                accentFg: '#f9fafa'
                            }
                        },
                        dark: {
                            name: 'Dark Contrast',
                            light: {
                                bg: '#121312',
                                fg: '#f9fafa',
                                border: '#262726',
                                accent: '#1e1f1e',
                                accentFg: '#f9fafa'
                            },
                            dark: {
                                bg: '#0d0e0d',
                                fg: '#f9fafa',
                                border: '#222322',
                                accent: '#191a19',
                                accentFg: '#f9fafa'
                            }
                        },
                        navy: {
                            name: 'Deep Navy',
                            light: {
                                bg: '#0a0f24',
                                fg: '#f1f5f9',
                                border: '#1e293b',
                                accent: '#1e293b',
                                accentFg: '#f1f5f9'
                            },
                            dark: {
                                bg: '#060919',
                                fg: '#f1f5f9',
                                border: '#172033',
                                accent: '#111827',
                                accentFg: '#f1f5f9'
                            }
                        }
                    },

                    isDarkNow: false,

                    mode: window.VibeTheme?.getConfig()?.mode || (document.documentElement.classList.contains('dark') ? 'dark' : 'light'),
                    customHex: '#18181b',
                    customHexInput: '18181B',
                    primaryFgMode: 'auto',
                    primaryFgModeLight: 'auto',
                    primaryFgModeDark: 'auto',
                    primaryCustomFg: '#fafafa',
                    primaryCustomFgLight: '#fafafa',
                    primaryCustomFgDark: '#09090b',
                    primaryCustomFgInput: 'FAFAFA',
                    highContrast: false,
                    motionActive: true,

                    // Surface & Canvas Foregrounds
                    selectedSurface: 'zinc',
                    selectedSurfaceLight: 'zinc',
                    selectedSurfaceDark: 'zinc',
                    surfaceLinkOverlayFg: true,
                    surfaceLinkOverlayFgLight: true,
                    surfaceLinkOverlayFgDark: true,
                    surfaceCustomBg: '#fafafa',
                    surfaceCustomBgLight: '#fafafa',
                    surfaceCustomBgDark: '#09090b',
                    surfaceCustomBgInput: 'FAFAFA',
                    surfaceCustomFg: '#09090b',
                    surfaceCustomFgLight: '#09090b',
                    surfaceCustomFgDark: '#fafafa',
                    surfaceCustomFgInput: '09090B',
                    surfaceCustomCard: '#ffffff',
                    surfaceCustomCardLight: '#ffffff',
                    surfaceCustomCardDark: '#121215',
                    surfaceCustomCardInput: 'FFFFFF',
                    surfaceCustomCardFg: '#09090b',
                    surfaceCustomCardFgLight: '#09090b',
                    surfaceCustomCardFgDark: '#fafafa',
                    surfaceCustomCardFgInput: '09090B',
                    surfaceCustomSecondary: '#f4f4f5',
                    surfaceCustomSecondaryLight: '#f4f4f5',
                    surfaceCustomSecondaryDark: '#27272a',
                    surfaceCustomSecondaryInput: 'F4F4F5',
                    surfaceCustomSecondaryFg: '#18181b',
                    surfaceCustomSecondaryFgLight: '#18181b',
                    surfaceCustomSecondaryFgDark: '#fafafa',
                    surfaceCustomSecondaryFgInput: '18181B',
                    surfaceCustomMuted: '#f4f4f5',
                    surfaceCustomMutedLight: '#f4f4f5',
                    surfaceCustomMutedDark: '#1f1f23',
                    surfaceCustomMutedInput: 'F4F4F5',
                    surfaceCustomMutedFg: '#71717a',
                    surfaceCustomMutedFgLight: '#71717a',
                    surfaceCustomMutedFgDark: '#a1a1aa',
                    surfaceCustomMutedFgInput: '71717A',
                    surfaceCustomPopoverFg: '#09090b',
                    surfaceCustomPopoverFgLight: '#09090b',
                    surfaceCustomPopoverFgDark: '#fafafa',
                    surfaceCustomPopoverFgInput: '09090B',
                    surfaceCustomContainerFg: '#09090b',
                    surfaceCustomContainerFgLight: '#09090b',
                    surfaceCustomContainerFgDark: '#fafafa',
                    surfaceCustomContainerFgInput: '09090B',
                    
                    // Sidebar States
                    sidebarStyle: 'default',
                    sidebarStyleLight: 'default',
                    sidebarStyleDark: 'default',
                    sidebarFgMode: 'auto',
                    sidebarFgModeLight: 'auto',
                    sidebarFgModeDark: 'auto',
                    sidebarCustomBg: '#ffffff',
                    sidebarCustomBgLight: '#ffffff',
                    sidebarCustomBgDark: '#0f0f12',
                    sidebarCustomBgInput: 'FFFFFF',
                    sidebarCustomFg: '#09090b',
                    sidebarCustomFgLight: '#09090b',
                    sidebarCustomFgDark: '#fafafa',
                    sidebarCustomFgInput: '09090B',
                    sidebarCustomBorder: '#e4e4e7',
                    sidebarCustomBorderLight: '#e4e4e7',
                    sidebarCustomBorderDark: '#27272a',
                    sidebarCustomBorderInput: 'E4E4E7',
                    sidebarBorderMode: 'default',
                    sidebarBorderModeLight: 'default',
                    sidebarBorderModeDark: 'default',
                    transparentSidebar: false,
                    transparentSidebarLight: false,
                    transparentSidebarDark: false,
                    sidebarFeature: 'Recent changes',

                    // Nav States
                    navStyle: 'harmony',
                    navStyleLight: 'harmony',
                    navStyleDark: 'harmony',
                    navDensity: 'default',
                    navDensityLight: 'default',
                    navDensityDark: 'default',
                    navIndicator: false,
                    navIndicatorLight: false,
                    navIndicatorDark: false,
                    navCustomActiveBg: '#e4e4e7',
                    navCustomActiveBgLight: '#e4e4e7',
                    navCustomActiveBgDark: '#27272a',
                    navCustomActiveBgInput: 'E4E4E7',
                    navCustomActiveFg: '#09090b',
                    navCustomActiveFgLight: '#09090b',
                    navCustomActiveFgDark: '#fafafa',
                    navCustomActiveFgInput: '09090B',
                    navCustomHoverBg: '#f4f4f5',
                    navCustomHoverBgLight: '#f4f4f5',
                    navCustomHoverBgDark: '#1f1f23',
                    navCustomHoverBgInput: 'F4F4F5',
                    navCustomHoverFg: '#09090b',
                    navCustomHoverFgLight: '#09090b',
                    navCustomHoverFgDark: '#fafafa',
                    navCustomHoverFgInput: '09090B',
                    navCustomIndicator: '#18181b',
                    navCustomIndicatorLight: '#18181b',
                    navCustomIndicatorDark: '#fafafa',
                    navCustomIndicatorInput: '18181B',

                    // Header States
                    headerStyle: 'default',
                    headerStyleLight: 'default',
                    headerStyleDark: 'default',
                    headerFgMode: 'auto',
                    headerFgModeLight: 'auto',
                    headerFgModeDark: 'auto',
                    headerCustomBg: '#ffffff',
                    headerCustomBgLight: '#ffffff',
                    headerCustomBgDark: '#0f0f12',
                    headerCustomBgInput: 'FFFFFF',
                    headerCustomFg: '#09090b',
                    headerCustomFgLight: '#09090b',
                    headerCustomFgDark: '#fafafa',
                    headerCustomFgInput: '09090B',
                    headerCustomBorder: '#e4e4e7',
                    headerCustomBorderLight: '#e4e4e7',
                    headerCustomBorderDark: '#27272a',
                    headerCustomBorderInput: 'E4E4E7',
                    headerBorderMode: 'default',
                    headerBorderModeLight: 'default',
                    headerBorderModeDark: 'default',
                    headerGlassEffect: true,
                    headerGlassEffectLight: true,
                    headerGlassEffectDark: true,

                    selectedSemantic: 'vibrant',
                    semanticCustomSuccess: '#10b981',
                    semanticCustomSuccessInput: '10B981',
                    semanticCustomSuccessFg: '#ffffff',
                    semanticCustomSuccessFgInput: 'FFFFFF',
                    semanticCustomWarning: '#f59e0b',
                    semanticCustomWarningInput: 'F59E0B',
                    semanticCustomWarningFg: '#09090b',
                    semanticCustomWarningFgInput: '09090B',
                    semanticCustomDestructive: '#ef4444',
                    semanticCustomDestructiveInput: 'EF4444',
                    semanticCustomDestructiveFg: '#ffffff',
                    semanticCustomDestructiveFgInput: 'FFFFFF',
                    semanticCustomInfo: '#0ea5e9',
                    semanticCustomInfoInput: '0EA5E9',
                    semanticCustomInfoFg: '#ffffff',
                    semanticCustomInfoFgInput: 'FFFFFF',
                    selectedChartPreset: 'rainbow',
                    selectedRadius: '0.5rem',
                    selectedFontName: 'Figtree',
                    selectedFontValue: "'Figtree', ui-sans-serif, system-ui, sans-serif",
                    tablesView: 'default',

                    // Table States
                    tableStyle: 'default',
                    tableStyleLight: 'default',
                    tableStyleDark: 'default',
                    tableFgMode: 'auto',
                    tableFgModeLight: 'auto',
                    tableFgModeDark: 'auto',
                    tableCustomHeaderBg: '#f4f4f5',
                    tableCustomHeaderBgLight: '#f4f4f5',
                    tableCustomHeaderBgDark: '#18181b',
                    tableCustomHeaderBgInput: 'F4F4F5',
                    tableCustomHeaderFg: '#71717a',
                    tableCustomHeaderFgLight: '#71717a',
                    tableCustomHeaderFgDark: '#a1a1aa',
                    tableCustomHeaderFgInput: '71717A',
                    tableCustomBorder: '#e4e4e7',
                    tableCustomBorderLight: '#e4e4e7',
                    tableCustomBorderDark: '#27272a',
                    tableCustomBorderInput: 'E4E4E7',
                    tableCustomRowHover: '#f9f9fa',
                    tableCustomRowHoverLight: '#f9f9fa',
                    tableCustomRowHoverDark: '#1c1c20',
                    tableCustomRowHoverInput: 'F9F9FA',

                    tableStyles: [
                        { id: 'default', name: 'Default' },
                        { id: 'card', name: 'Card' },
                        { id: 'contrast', name: 'Contrast' },
                        { id: 'muted', name: 'Soft Muted' },
                        { id: 'dark', name: 'Dark' },
                        { id: 'custom', name: 'Custom' },
                    ],
                    reduceMotion: false,
                    motionPage: true,
                    motionFeel: 'popover',
                    motionPreset: 'fadeUp',
                    themeAnimation: 'curtain',
                    _themePreviewToDark: true,
                    glassEffect: true,
                    copied: false,

                    primaryColors: [
                        { name: 'Dark Slate', hex: '#18181b' },
                        { name: 'Violet', hex: '#8b5cf6' },
                        { name: 'Indigo', hex: '#6366f1' },
                        { name: 'Blue', hex: '#2563eb' },
                        { name: 'Sky', hex: '#0ea5e9' },
                        { name: 'Teal', hex: '#0d9488' },
                        { name: 'Emerald', hex: '#16a34a' },
                        { name: 'Rose', hex: '#e11d48' },
                        { name: 'Amber', hex: '#d97706' },
                    ],

                    get brandColors() {
                        return this.primaryColors;
                    },

                    surfacePresets: [
                        {
                            id: 'zinc',
                            name: 'Neutral Zinc',
                            desc: 'Balanced neutral palette for modern clean interfaces.',
                            light: { bg: '#fafafa', fg: '#09090b', card: '#ffffff', cardFg: '#09090b', border: '#e4e4e7', secondary: '#f4f4f5', secondaryFg: '#18181b', muted: '#f4f4f5', mutedFg: '#71717a', sidebar: '#ffffff', header: '#ffffff' },
                            dark: { bg: '#09090b', fg: '#fafafa', card: '#121215', cardFg: '#fafafa', border: '#27272a', secondary: '#27272a', secondaryFg: '#fafafa', muted: '#1f1f23', mutedFg: '#a1a1aa', sidebar: '#0f0f12', header: '#0f0f12' }
                        },
                        {
                            id: 'stone',
                            name: 'Warm Stone',
                            desc: 'Soft warm aesthetic inspired by Linear.',
                            light: { bg: '#fafaf9', fg: '#1c1917', card: '#ffffff', cardFg: '#1c1917', border: '#e7e5e4', secondary: '#f5f5f4', secondaryFg: '#292524', muted: '#f5f5f4', mutedFg: '#78716c', sidebar: '#fafaf9', header: '#ffffff' },
                            dark: { bg: '#0c0a09', fg: '#fafaf9', card: '#1c1917', cardFg: '#fafaf9', border: '#292524', secondary: '#292524', secondaryFg: '#fafaf9', muted: '#231f1e', mutedFg: '#a8a29e', sidebar: '#141210', header: '#141210' }
                        },
                        {
                            id: 'slate',
                            name: 'Cool Slate',
                            desc: 'Cool bluish touch inspired by GitHub & Tailwind.',
                            light: { bg: '#f8fafc', fg: '#0f172a', card: '#ffffff', cardFg: '#0f172a', border: '#e2e8f0', secondary: '#f1f5f9', secondaryFg: '#1e293b', muted: '#f1f5f9', mutedFg: '#64748b', sidebar: '#f8fafc', header: '#ffffff' },
                            dark: { bg: '#020617', fg: '#f8fafc', card: '#0f172a', cardFg: '#f8fafc', border: '#1e293b', secondary: '#1e293b', secondaryFg: '#f8fafc', muted: '#172033', mutedFg: '#94a3b8', sidebar: '#0b1120', header: '#0b1120' }
                        },
                        {
                            id: 'oled',
                            name: 'OLED Pure Black',
                            desc: '100% deep black in dark mode for maximum power efficiency.',
                            light: { bg: '#ffffff', fg: '#09090b', card: '#f4f5f5', cardFg: '#09090b', border: '#e5e6e5', secondary: '#f4f4f5', secondaryFg: '#18181b', muted: '#f4f4f5', mutedFg: '#71717a', sidebar: '#ffffff', header: '#ffffff' },
                            dark: { bg: '#000000', fg: '#fafafa', card: '#0a0a0a', cardFg: '#fafafa', border: '#27272a', secondary: '#18181b', secondaryFg: '#fafafa', muted: '#18181b', mutedFg: '#a1a1aa', sidebar: '#000000', header: '#000000' }
                        }
                    ],

                    sidebarStyles: [
                        { id: 'default', name: 'Default' },
                        { id: 'card', name: 'Card' },
                        { id: 'contrast', name: 'Contrast' },
                        { id: 'muted', name: 'Soft Muted' },
                        { id: 'dark', name: 'Dark' },
                        { id: 'custom', name: 'Custom' },
                    ],

                    headerStyles: [
                        { id: 'default', name: 'Default' },
                        { id: 'card', name: 'Card' },
                        { id: 'glass', name: 'Glass Blur' },
                        { id: 'contrast', name: 'Contrast' },
                        { id: 'muted', name: 'Soft Muted' },
                        { id: 'dark', name: 'Dark' },
                        { id: 'custom', name: 'Custom' },
                    ],

                    navStyles: [
                        { id: 'harmony', name: 'Sidebar Harmony' },
                        { id: 'primary', name: 'Primary Filled' },
                        { id: 'subtle', name: 'Subtle Neutral' },
                        { id: 'line', name: 'Indicator Line' },
                        { id: 'custom', name: 'Custom' },
                    ],

                    sidebarFeatures: [
                        { name: 'Recent changes', color: 'bg-emerald-500' },
                        { name: 'Quick shortcuts', color: 'bg-blue-500' },
                        { name: 'Activity feed', color: 'bg-amber-500' },
                        { name: 'None', color: 'bg-zinc-400' },
                    ],

                    semanticPresets: [
                        {
                            id: 'vibrant',
                            name: 'Vibrant Modern',
                            colors: { success: '#10b981', successFg: '#ffffff', warning: '#f59e0b', warningFg: '#09090b', destructive: '#ef4444', destructiveFg: '#ffffff', info: '#0ea5e9', infoFg: '#ffffff' }
                        },
                        {
                            id: 'pastel',
                            name: 'Pastel Soft',
                            colors: { success: '#34d399', successFg: '#09090b', warning: '#fbbf24', warningFg: '#09090b', destructive: '#f87171', destructiveFg: '#09090b', info: '#38bdf8', infoFg: '#09090b' }
                        },
                        {
                            id: 'high',
                            name: 'High Lumens',
                            colors: { success: '#059669', successFg: '#ffffff', warning: '#d97706', warningFg: '#09090b', destructive: '#dc2626', destructiveFg: '#ffffff', info: '#0284c7', infoFg: '#ffffff' }
                        }
                    ],

                    chartPresets: [
                        {
                            id: 'rainbow',
                            name: 'Modern Rainbow',
                            colors: ['#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444']
                        },
                        {
                            id: 'ocean',
                            name: 'Cool Oceanic',
                            colors: ['#06b6d4', '#0ea5e9', '#0d9488', '#6366f1', '#8b5cf6']
                        },
                        {
                            id: 'sunset',
                            name: 'Warm Sunset',
                            colors: ['#f97316', '#f59e0b', '#f43f5e', '#ec4899', '#a855f7']
                        },
                        {
                            id: 'mono',
                            name: 'Monochromatic',
                            colors: ['#2563eb', '#3b82f6', '#60a5fa', '#93c5fd', '#bfdbfe']
                        }
                    ],

                    radii: [
                        { label: 'Sharp', value: '0rem' },
                        { label: 'Small', value: '0.25rem' },
                        { label: 'Medium', value: '0.5rem' },
                        { label: 'Smooth', value: '0.75rem' },
                        { label: 'Rounded', value: '1rem' },
                    ],

                    fonts: [
                        { name: 'Figtree', desc: 'Default font for Vibe UI & Laravel', value: "'Figtree', ui-sans-serif, system-ui, sans-serif" },
                        { name: 'Inter', desc: 'Most popular font for modern web interfaces', value: "'Inter', ui-sans-serif, system-ui, sans-serif" },
                        { name: 'Plus Jakarta', desc: 'Contemporary geometric font with clean proportions', value: "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif" },
                        { name: 'Outfit', desc: 'Dynamic and expressive geometric display font', value: "'Outfit', ui-sans-serif, system-ui, sans-serif" }
                    ],

                    get currentSemanticColors() {
                        if (this.selectedSemantic === 'custom') {
                            return {
                                success: this.semanticCustomSuccess,
                                successFg: this.semanticCustomSuccessFg,
                                warning: this.semanticCustomWarning,
                                warningFg: this.semanticCustomWarningFg,
                                destructive: this.semanticCustomDestructive,
                                destructiveFg: this.semanticCustomDestructiveFg,
                                info: this.semanticCustomInfo,
                                infoFg: this.semanticCustomInfoFg,
                            };
                        }
                        const p = this.semanticPresets.find(s => s.id === this.selectedSemantic);
                        return p ? p.colors : this.semanticPresets[0].colors;
                    },

                    get currentPrimaryResolved() {
                        const resolved = this.getResolvedPrimaryColors();
                        return this.isDarkNow ? resolved.dark : resolved.light;
                    },

                    get currentSurfaceResolved() {
                        const pair = this.getSurfacePalettePair();
                        return this.isDarkNow ? pair.dark : pair.light;
                    },

                    get currentSidebarResolved() {
                        const pair = this.getSurfacePalettePair();
                        const resolved = this.getResolvedSidebarColors({ light: pair.light }, { dark: pair.dark });
                        return this.isDarkNow ? resolved.dark : resolved.light;
                    },

                    get currentHeaderResolved() {
                        const pair = this.getSurfacePalettePair();
                        const resolved = this.getResolvedHeaderColors({ light: pair.light }, { dark: pair.dark });
                        return this.isDarkNow ? resolved.dark : resolved.light;
                    },

                    get currentTableResolved() {
                        const pair = this.getSurfacePalettePair();
                        const resolved = this.getResolvedTableColors({ light: pair.light }, { dark: pair.dark });
                        return this.isDarkNow ? resolved.dark : resolved.light;
                    },

                    contrastRatio(fg, bg) {
                        return getContrastRatio(fg, bg);
                    },

                    formatContrast(fg, bg) {
                        return `${getContrastRatio(fg, bg).toFixed(1)}:1`;
                    },

                    isContrastAA(fg, bg, large = false) {
                        return getContrastRatio(fg, bg) >= (large ? 3.0 : 4.5);
                    },

                    updateIsDarkNow() {
                        if (this.mode === 'dark') {
                            this.isDarkNow = true;
                        } else if (this.mode === 'light') {
                            this.isDarkNow = false;
                        } else {
                            this.isDarkNow = window.matchMedia('(prefers-color-scheme: dark)').matches;
                        }
                    },

                    syncActiveModeValues() {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        MODE_SCALAR_BASES.forEach((base) => {
                            this[base] = this[`${base}${suffix}`];
                        });
                        MODE_COLOR_BASES.forEach((base) => {
                            const val = this[`${base}${suffix}`];
                            this[base] = val;
                            this[`${base}Input`] = (val || '').replace('#', '').toUpperCase();
                        });
                        SEMANTIC_CUSTOM_PROPS.forEach((prop) => {
                            this[`${prop}Input`] = (this[prop] || '').replace('#', '').toUpperCase();
                        });
                    },

                    applyParsedTokens(parsed) {
                        if (!parsed || typeof parsed !== 'object') return;
                        if (parsed.mode) this.mode = parsed.mode;
                        this.updateIsDarkNow();

                        if (parsed.customHex) {
                            this.customHex = parsed.customHex;
                            this.customHexInput = parsed.customHex.replace('#', '').toUpperCase();
                        }
                        if (typeof parsed.highContrast !== 'undefined') this.highContrast = !!parsed.highContrast;

                        MODE_SCALAR_BASES.forEach((base) => {
                            const lightKey = `${base}Light`;
                            const darkKey = `${base}Dark`;
                            const isBool = typeof this[lightKey] === 'boolean';
                            if (typeof parsed[lightKey] !== 'undefined') {
                                this[lightKey] = isBool ? !!parsed[lightKey] : parsed[lightKey];
                            }
                            if (typeof parsed[darkKey] !== 'undefined') {
                                this[darkKey] = isBool ? !!parsed[darkKey] : parsed[darkKey];
                            }
                            if (typeof parsed[base] !== 'undefined' && typeof parsed[lightKey] === 'undefined') {
                                const fallbackVal = isBool ? !!parsed[base] : parsed[base];
                                this[lightKey] = fallbackVal;
                                if (typeof parsed[darkKey] === 'undefined') {
                                    this[darkKey] = fallbackVal;
                                }
                            }
                        });

                        MODE_COLOR_BASES.forEach((base) => {
                            const lightKey = `${base}Light`;
                            const darkKey = `${base}Dark`;
                            if (parsed[lightKey]) this[lightKey] = parsed[lightKey];
                            if (parsed[darkKey]) this[darkKey] = parsed[darkKey];
                            if (parsed[base] && !parsed[lightKey]) {
                                this[lightKey] = parsed[base];
                                if (!parsed[darkKey]) this[darkKey] = parsed[base];
                            }
                        });

                        SEMANTIC_CUSTOM_PROPS.forEach((prop) => {
                            if (parsed[prop]) this[prop] = parsed[prop];
                        });

                        if (parsed.sidebarFeature) this.sidebarFeature = parsed.sidebarFeature;

                        // Global
                        if (parsed.selectedSemantic) this.selectedSemantic = parsed.selectedSemantic;
                        if (parsed.selectedChartPreset) this.selectedChartPreset = parsed.selectedChartPreset;
                        if (parsed.selectedRadius) this.selectedRadius = parsed.selectedRadius;
                        if (parsed.selectedFontName || parsed.fontName || parsed.selectedFontValue || parsed.fontValue) {
                            const resolvedFont = this.resolveFont(
                                parsed.selectedFontName || parsed.fontName,
                                parsed.selectedFontValue || parsed.fontValue
                            );
                            this.selectedFontName = resolvedFont.name;
                            this.selectedFontValue = resolvedFont.value;
                        }
                        if (parsed.tablesView) this.tablesView = parsed.tablesView;

                        if (typeof parsed.reduceMotion !== 'undefined') {
                            this.reduceMotion = !!parsed.reduceMotion;
                            this.motionActive = !this.reduceMotion;
                        }
                        if (typeof parsed.motionPage !== 'undefined') {
                            this.motionPage = !!parsed.motionPage;
                        }
                        if (typeof parsed.motionFeel === 'string' && ['popover', 'snappy', 'soft', 'outExpo'].includes(parsed.motionFeel)) {
                            this.motionFeel = parsed.motionFeel;
                        }
                        if (typeof parsed.motionPreset === 'string' && ['fadeUp', 'fadeIn', 'fadeDown', 'zoomIn', 'blurIn', 'flipUp', 'slideLeft', 'slideRight', 'popIn'].includes(parsed.motionPreset)) {
                            this.motionPreset = parsed.motionPreset;
                        }
                        if (typeof parsed.themeAnimation === 'string' && ['curtain', 'shutter', 'diagonal', 'wipe'].includes(parsed.themeAnimation)) {
                            this.themeAnimation = parsed.themeAnimation;
                        }
                        if (typeof parsed.glassEffect !== 'undefined') this.glassEffect = !!parsed.glassEffect;
                    },

                    init() {
                        const localMode = window.VibeTheme?.getConfig()?.mode;
                        this.updateIsDarkNow();
                        try {
                            if (window.VibeTheme) {
                                const cfg = window.VibeTheme.getConfig();
                                if (cfg && cfg.customHex) {
                                    this.customHex = cfg.customHex;
                                    this.customHexInput = cfg.customHex.replace('#', '').toUpperCase();
                                }
                            }

                            const g = window.VIBE_GLOBAL_THEME;
                            if (g) {
                                this.isGlobalLocked = !!g.is_locked;
                                this.globalUpdatedBy = g.updated_by || null;
                                this.globalUpdatedAt = g.updated_at || null;
                                if (g.storage_mode && ['hybrid', 'local_only', 'global_only'].includes(g.storage_mode)) {
                                    this.storageMode = g.storage_mode;
                                }
                            }

                            let sourceData = null;
                            const stored = localStorage.getItem(themeKey);

                            if (this.scope === 'global' || this.storageMode === 'global_only' || (this.isGlobalLocked && this.storageMode !== 'local_only')) {
                                sourceData = g?.tokens || null;
                            } else if (stored && this.storageMode !== 'global_only') {
                                try {
                                    sourceData = JSON.parse(stored);
                                } catch (e) {}
                            }

                            if (!sourceData && this.storageMode !== 'local_only' && g?.tokens) {
                                sourceData = g.tokens;
                            }

                            if (sourceData) {
                                this.applyParsedTokens(sourceData);
                            }

                            // Under global_only, light/dark/system mode stays strictly per-browser in localStorage.
                            if (this.storageMode === 'global_only' && localMode) {
                                this.mode = localMode;
                            }
                        } catch (e) {}

                        this.updateIsDarkNow();
                        this.syncActiveModeValues();
                        this.syncMotionEngine();

                        const shouldBeDark = this.mode === 'dark' || (this.mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                        if (document.documentElement.classList.contains('dark') !== shouldBeDark) {
                            if (window.VibeTheme?.applyTheme) {
                                window.VibeTheme.applyTheme(this.mode);
                            } else {
                                document.documentElement.classList.toggle('dark', shouldBeDark);
                            }
                        }

                        // Listen for system theme changes
                        if (!this._listenersBound) {
                            this._listenersBound = true;
                            const mediaDark = window.matchMedia('(prefers-color-scheme: dark)');
                            if (mediaDark.addEventListener) {
                                mediaDark.addEventListener('change', () => {
                                    if (!this.$el || !this.$el.isConnected) return;
                                    if (this.mode === 'system') {
                                        this.updateIsDarkNow();
                                        this.syncActiveModeValues();
                                        this.applyTheme(true);
                                    }
                                });
                            }

                            window.addEventListener('vibe-theme-changed', (e) => {
                                if (!this.$el || !this.$el.isConnected) return;
                                if (e.detail && e.detail.mode && e.detail.mode !== this.mode) {
                                    this.mode = e.detail.mode;
                                    this.updateIsDarkNow();
                                    this.syncActiveModeValues();
                                    this.applyTheme(this.storageMode === 'global_only' || this.scope === 'global');
                                }
                            });

                            window.addEventListener('pagehide', () => {
                                if (!this.$el || !this.$el.isConnected) return;
                                this.flushPendingGlobalSave();
                            });

                            window.addEventListener('beforeunload', () => {
                                if (!this.$el || !this.$el.isConnected) return;
                                this.flushPendingGlobalSave();
                            });

                            document.addEventListener('livewire:navigating', () => {
                                if (!this.$el || !this.$el.isConnected) return;
                                this.flushPendingGlobalSave();
                            });
                        }

                        if (Array.isArray(this.fonts)) {
                            this.fonts.forEach((fontItem) => ensureFontLoaded(fontItem.value || fontItem.name));
                        }
                        ensureFontLoaded(this.selectedFontValue || this.selectedFontName);

                        this.applyTheme(true);
                    },

                    setModeColorValue(base, hex, modeOverride = null) {
                        const normalized = normalizeHex(hex);
                        if (!normalized) return;
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        this[`${base}${suffix}`] = normalized;
                        this[base] = normalized;
                        this[`${base}Input`] = normalized.slice(1).toUpperCase();
                        if (modeOverride && typeof modeOverride === 'object') {
                            Object.entries(modeOverride).forEach(([key, val]) => {
                                this[`${key}${suffix}`] = val;
                                this[key] = val;
                            });
                        }
                        this.applyTheme();
                    },

                    onModeColorInput(base, val, modeOverride = null) {
                        const clean = (val || '').replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this[`${base}Input`] = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            this.setModeColorValue(base, '#' + clean, modeOverride);
                        }
                    },

                    setGlobalColorValue(prop, hex) {
                        const normalized = normalizeHex(hex);
                        if (!normalized) return;
                        this[prop] = normalized;
                        this[`${prop}Input`] = normalized.slice(1).toUpperCase();
                        this.applyTheme();
                    },

                    onGlobalColorInput(prop, val) {
                        const clean = (val || '').replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this[`${prop}Input`] = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            this.setGlobalColorValue(prop, '#' + clean);
                        }
                    },

                    syncAutoPrimaryFg() {
                        const resolved = this.getResolvedPrimaryColors();
                        if (this.primaryFgModeLight === 'auto') {
                            this.primaryCustomFgLight = resolved.light.autoFg;
                        }
                        if (this.primaryFgModeDark === 'auto') {
                            this.primaryCustomFgDark = resolved.dark.autoFg;
                        }
                        const activeFg = this.isDarkNow ? this.primaryCustomFgDark : this.primaryCustomFgLight;
                        if ((this.isDarkNow ? this.primaryFgModeDark : this.primaryFgModeLight) === 'auto') {
                            this.primaryCustomFg = activeFg;
                            this.primaryCustomFgInput = activeFg.replace('#', '').toUpperCase();
                        }
                    },

                    setPrimaryFgMode(fgMode) {
                        const modeVal = fgMode === 'custom' ? 'custom' : 'auto';
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        if (modeVal === 'custom') {
                            const resolved = this.getResolvedPrimaryColors();
                            const cur = this.isDarkNow ? resolved.dark : resolved.light;
                            if (!normalizeHex(this[`primaryCustomFg${suffix}`])) {
                                this[`primaryCustomFg${suffix}`] = cur.fg;
                            }
                        }
                        this[`primaryFgMode${suffix}`] = modeVal;
                        this.primaryFgMode = modeVal;
                        this.syncAutoPrimaryFg();
                        this.syncActiveModeValues();
                        this.applyTheme();
                    },

                    autoAdjustPrimaryFg() {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        this[`primaryFgMode${suffix}`] = 'auto';
                        this.primaryFgMode = 'auto';
                        this.syncAutoPrimaryFg();
                        this.applyTheme();
                        this.notify('auto_contrast_title', 'Primary text contrast adjusted automatically.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    selectAppearanceTab(id) {
                        if (this.appearanceTabOrder.includes(id)) {
                            this.appearanceTab = id;
                        }
                    },

                    onAppearanceTabKeydown(event) {
                        const idx = this.appearanceTabOrder.indexOf(this.appearanceTab);
                        if (idx === -1) return;
                        let nextIdx = null;
                        if (event.key === 'ArrowRight') nextIdx = (idx + 1) % this.appearanceTabOrder.length;
                        else if (event.key === 'ArrowLeft') nextIdx = (idx - 1 + this.appearanceTabOrder.length) % this.appearanceTabOrder.length;
                        else if (event.key === 'Home') nextIdx = 0;
                        else if (event.key === 'End') nextIdx = this.appearanceTabOrder.length - 1;
                        if (nextIdx === null) return;
                        event.preventDefault();
                        const nextId = this.appearanceTabOrder[nextIdx];
                        this.selectAppearanceTab(nextId);
                        this.$nextTick(() => {
                            const btn = this.$el.closest('[role="tablist"]')?.querySelectorAll('[role="tab"]')?.[nextIdx];
                            btn?.focus();
                            btn?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                        });
                    },

                    selectPrimaryColor(hex) {
                        this.customHex = hex;
                        this.customHexInput = hex.replace('#', '').toUpperCase();
                        this.syncAutoPrimaryFg();
                        this.updateMonoChart(hex);
                        this.applyTheme();
                        this.notify('color_changed', 'Custom primary color changed to ' + hex, { hex });
                    },

                    selectBrandColor(hex) {
                        this.selectPrimaryColor(hex);
                    },

                    onHexInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.customHexInput = clean.toUpperCase();
                        if (clean.length === 6) {
                            this.customHex = '#' + clean.toLowerCase();
                            this.syncAutoPrimaryFg();
                            this.updateMonoChart(this.customHex);
                            this.applyTheme();
                        } else if (clean.length === 3) {
                            const expanded = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
                            this.customHex = '#' + expanded.toLowerCase();
                            this.syncAutoPrimaryFg();
                            this.updateMonoChart(this.customHex);
                            this.applyTheme();
                        }
                    },

                    onColorPickerChange(val) {
                        this.customHex = val.toLowerCase();
                        this.customHexInput = val.replace('#', '').toUpperCase();
                        this.syncAutoPrimaryFg();
                        this.updateMonoChart(val);
                        this.applyTheme();
                    },

                    seedCustomSurfaceFromPreset(presetId) {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        const preset = this.surfacePresets.find((s) => s.id === presetId);
                        if (!preset) return;
                        const palette = this.isDarkNow ? preset.dark : preset.light;
                        this[`surfaceCustomBg${suffix}`] = palette.bg;
                        this[`surfaceCustomFg${suffix}`] = palette.fg;
                        this[`surfaceCustomCard${suffix}`] = palette.card;
                        this[`surfaceCustomCardFg${suffix}`] = palette.cardFg;
                        this[`surfaceCustomSecondary${suffix}`] = palette.secondary;
                        this[`surfaceCustomSecondaryFg${suffix}`] = palette.secondaryFg;
                        this[`surfaceCustomMuted${suffix}`] = palette.muted;
                        this[`surfaceCustomMutedFg${suffix}`] = palette.mutedFg;
                        this[`surfaceCustomPopoverFg${suffix}`] = palette.cardFg;
                        this[`surfaceCustomContainerFg${suffix}`] = palette.cardFg;
                    },

                    // Surface Selection
                    selectSurfacePreset(id) {
                        const prevId = this.isDarkNow ? this.selectedSurfaceDark : this.selectedSurfaceLight;
                        if (id === 'custom' && prevId !== 'custom') {
                            this.seedCustomSurfaceFromPreset(prevId);
                        }
                        if (this.isDarkNow) {
                            this.selectedSurfaceDark = id;
                        } else {
                            this.selectedSurfaceLight = id;
                        }
                        this.selectedSurface = id;
                        this.syncActiveModeValues();
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify('surface_updated', `Surface canvas (${modeText}) updated.`, { mode: modeText });
                    },

                    toggleSurfaceLinkOverlayFg(val) {
                        const next = typeof val !== 'undefined' ? !!val : !this.surfaceLinkOverlayFg;
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        if (!next) {
                            const cardFg = this[`surfaceCustomCardFg${suffix}`] || (this.isDarkNow ? '#fafafa' : '#09090b');
                            if (!normalizeHex(this[`surfaceCustomPopoverFg${suffix}`])) {
                                this[`surfaceCustomPopoverFg${suffix}`] = cardFg;
                            }
                            if (!normalizeHex(this[`surfaceCustomContainerFg${suffix}`])) {
                                this[`surfaceCustomContainerFg${suffix}`] = cardFg;
                            }
                        }
                        this[`surfaceLinkOverlayFg${suffix}`] = next;
                        this.surfaceLinkOverlayFg = next;
                        this.syncActiveModeValues();
                        this.applyTheme();
                    },

                    autoAdjustSurfaceForegrounds() {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        if (this[`selectedSurface${suffix}`] !== 'custom') {
                            this.seedCustomSurfaceFromPreset(this[`selectedSurface${suffix}`]);
                            this[`selectedSurface${suffix}`] = 'custom';
                            this.selectedSurface = 'custom';
                        }
                        const bg = this[`surfaceCustomBg${suffix}`];
                        const card = this[`surfaceCustomCard${suffix}`];
                        const secondary = this[`surfaceCustomSecondary${suffix}`];
                        const muted = this[`surfaceCustomMuted${suffix}`];
                        const fg = getReadableForeground(bg, '#09090b', '#fafafa');
                        const cardFg = getReadableForeground(card, '#09090b', '#fafafa');
                        const secondaryFg = getReadableForeground(secondary, '#09090b', '#fafafa');
                        const mutedFg = mixMutedForeground(cardFg, muted);
                        this[`surfaceCustomFg${suffix}`] = fg;
                        this[`surfaceCustomCardFg${suffix}`] = cardFg;
                        this[`surfaceCustomSecondaryFg${suffix}`] = secondaryFg;
                        this[`surfaceCustomMutedFg${suffix}`] = mutedFg;
                        this[`surfaceCustomPopoverFg${suffix}`] = cardFg;
                        this[`surfaceCustomContainerFg${suffix}`] = cardFg;
                        this.syncActiveModeValues();
                        this.applyTheme();
                        this.notify('auto_contrast_title', 'Surface foreground contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    autoAdjustSidebarFg() {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        const bg = this[`sidebarCustomBg${suffix}`];
                        const fg = getReadableForeground(bg, '#09090b', '#fafafa');
                        this[`sidebarFgMode${suffix}`] = 'auto';
                        this.sidebarFgMode = 'auto';
                        this[`sidebarCustomFg${suffix}`] = fg;
                        this.sidebarCustomFg = fg;
                        this.sidebarCustomFgInput = fg.slice(1).toUpperCase();
                        this.applyTheme();
                        this.notify('sidebar_contrast', 'Sidebar color contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    autoAdjustHeaderFg() {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        const bg = this[`headerCustomBg${suffix}`];
                        const fg = getReadableForeground(bg, '#09090b', '#fafafa');
                        this[`headerFgMode${suffix}`] = 'auto';
                        this.headerFgMode = 'auto';
                        this[`headerCustomFg${suffix}`] = fg;
                        this.headerCustomFg = fg;
                        this.headerCustomFgInput = fg.slice(1).toUpperCase();
                        this.applyTheme();
                        this.notify('header_contrast', 'Header color contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    autoAdjustTableFg() {
                        const suffix = this.isDarkNow ? 'Dark' : 'Light';
                        const bg = this[`tableCustomHeaderBg${suffix}`];
                        const baseInk = getReadableForeground(bg, '#09090b', '#fafafa');
                        const fg = mixMutedForeground(baseInk, bg);
                        this[`tableFgMode${suffix}`] = 'auto';
                        this.tableFgMode = 'auto';
                        this[`tableCustomHeaderFg${suffix}`] = fg;
                        this.tableCustomHeaderFg = fg;
                        this.tableCustomHeaderFgInput = fg.slice(1).toUpperCase();
                        this.applyTheme();
                        this.notify('auto_contrast_title', 'Table header text contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    autoAdjustSemanticFg() {
                        this.selectedSemantic = 'custom';
                        const pairs = [
                            ['semanticCustomSuccess', 'semanticCustomSuccessFg'],
                            ['semanticCustomWarning', 'semanticCustomWarningFg'],
                            ['semanticCustomDestructive', 'semanticCustomDestructiveFg'],
                            ['semanticCustomInfo', 'semanticCustomInfoFg'],
                        ];
                        pairs.forEach(([bgProp, fgProp]) => {
                            const fg = getReadableForeground(this[bgProp], '#09090b', '#ffffff');
                            this[fgProp] = fg;
                            this[`${fgProp}Input`] = fg.slice(1).toUpperCase();
                        });
                        this.applyTheme();
                        this.notify('auto_contrast_title', 'Semantic badge text contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    // Sidebar Methods
                    selectSidebarStyle(id) {
                        if (this.isDarkNow) {
                            this.sidebarStyleDark = id;
                        } else {
                            this.sidebarStyleLight = id;
                        }
                        this.sidebarStyle = id;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        const styleName = this.styleNames?.[id] || id;
                        this.notify('sidebar_style', `Sidebar style (${modeText}): ${styleName}`, { mode: modeText, style: styleName });
                    },

                    selectSidebarBorderMode(mode) {
                        if (this.isDarkNow) {
                            this.sidebarBorderModeDark = mode;
                        } else {
                            this.sidebarBorderModeLight = mode;
                        }
                        this.sidebarBorderMode = mode;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify('sidebar_border', `Sidebar border (${modeText}): ${mode}`, { mode: modeText, mode_name: mode });
                    },

                    onSidebarCustomBgChange(val) {
                        this.setModeColorValue('sidebarCustomBg', val);
                        if ((this.isDarkNow ? this.sidebarFgModeDark : this.sidebarFgModeLight) === 'auto') {
                            const suffix = this.isDarkNow ? 'Dark' : 'Light';
                            const autoFg = getReadableForeground(this.sidebarCustomBg, '#09090b', '#fafafa');
                            this[`sidebarCustomFg${suffix}`] = autoFg;
                            this.sidebarCustomFg = autoFg;
                            this.sidebarCustomFgInput = autoFg.slice(1).toUpperCase();
                            this.applyTheme();
                        }
                    },

                    onSidebarCustomBgInput(val) {
                        this.onModeColorInput('sidebarCustomBg', val);
                        if ((this.isDarkNow ? this.sidebarFgModeDark : this.sidebarFgModeLight) === 'auto' && normalizeHex(this.sidebarCustomBg)) {
                            const suffix = this.isDarkNow ? 'Dark' : 'Light';
                            const autoFg = getReadableForeground(this.sidebarCustomBg, '#09090b', '#fafafa');
                            this[`sidebarCustomFg${suffix}`] = autoFg;
                            this.sidebarCustomFg = autoFg;
                            this.sidebarCustomFgInput = autoFg.slice(1).toUpperCase();
                            this.applyTheme();
                        }
                    },

                    onSidebarCustomBorderChange(val) {
                        if (this.isDarkNow) {
                            this.sidebarCustomBorderDark = val;
                        } else {
                            this.sidebarCustomBorderLight = val;
                        }
                        this.sidebarCustomBorder = val;
                        this.sidebarCustomBorderInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onSidebarCustomBorderInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.sidebarCustomBorderInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.sidebarCustomBorderDark = hex;
                            } else {
                                this.sidebarCustomBorderLight = hex;
                            }
                            this.sidebarCustomBorder = hex;
                            this.applyTheme();
                        }
                    },

                    toggleTransparentSidebar() {
                        const next = !this.transparentSidebar;
                        if (this.isDarkNow) {
                            this.transparentSidebarDark = next;
                        } else {
                            this.transparentSidebarLight = next;
                        }
                        this.transparentSidebar = next;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify(this.transparentSidebar ? 'sidebar_transparent_on' : 'sidebar_transparent_off', this.transparentSidebar ? `Transparent sidebar (${modeText}) enabled.` : `Solid sidebar (${modeText}) enabled.`, { mode: modeText });
                    },

                    selectSidebarFeature(name) {
                        this.sidebarFeature = name;
                        this.saveState();
                        this.notify('sidebar_feature', 'Sidebar feature: ' + name, { name });
                    },

                    sidebarFeatureBadgeColor(name) {
                        const item = this.sidebarFeatures.find(f => f.name === name);
                        return item ? item.color : 'bg-emerald-500';
                    },

                    // Header Methods
                    selectHeaderStyle(id) {
                        if (this.isDarkNow) {
                            this.headerStyleDark = id;
                        } else {
                            this.headerStyleLight = id;
                        }
                        this.headerStyle = id;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        const styleName = this.styleNames?.[id] || id;
                        this.notify('header_style', `Header style (${modeText}): ${styleName}`, { mode: modeText, style: styleName });
                    },

                    selectHeaderBorderMode(mode) {
                        if (this.isDarkNow) {
                            this.headerBorderModeDark = mode;
                        } else {
                            this.headerBorderModeLight = mode;
                        }
                        this.headerBorderMode = mode;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify('header_border', `Header border (${modeText}): ${mode}`, { mode: modeText, mode_name: mode });
                    },

                    toggleHeaderGlassEffect(val) {
                        const next = typeof val !== 'undefined' ? !!val : !this.headerGlassEffect;
                        if (this.isDarkNow) {
                            this.headerGlassEffectDark = next;
                        } else {
                            this.headerGlassEffectLight = next;
                        }
                        this.headerGlassEffect = next;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify(this.headerGlassEffect ? 'header_glass_on' : 'header_glass_off', this.headerGlassEffect ? `Header glassmorphism (${modeText}) enabled.` : `Header glassmorphism (${modeText}) disabled.`, { mode: modeText });
                    },

                    onHeaderCustomBgChange(val) {
                        this.setModeColorValue('headerCustomBg', val);
                        if ((this.isDarkNow ? this.headerFgModeDark : this.headerFgModeLight) === 'auto') {
                            const suffix = this.isDarkNow ? 'Dark' : 'Light';
                            const autoFg = getReadableForeground(this.headerCustomBg, '#09090b', '#fafafa');
                            this[`headerCustomFg${suffix}`] = autoFg;
                            this.headerCustomFg = autoFg;
                            this.headerCustomFgInput = autoFg.slice(1).toUpperCase();
                            this.applyTheme();
                        }
                    },

                    onHeaderCustomBgInput(val) {
                        this.onModeColorInput('headerCustomBg', val);
                        if ((this.isDarkNow ? this.headerFgModeDark : this.headerFgModeLight) === 'auto' && normalizeHex(this.headerCustomBg)) {
                            const suffix = this.isDarkNow ? 'Dark' : 'Light';
                            const autoFg = getReadableForeground(this.headerCustomBg, '#09090b', '#fafafa');
                            this[`headerCustomFg${suffix}`] = autoFg;
                            this.headerCustomFg = autoFg;
                            this.headerCustomFgInput = autoFg.slice(1).toUpperCase();
                            this.applyTheme();
                        }
                    },

                    onHeaderCustomBorderChange(val) {
                        if (this.isDarkNow) {
                            this.headerCustomBorderDark = val;
                        } else {
                            this.headerCustomBorderLight = val;
                        }
                        this.headerCustomBorder = val;
                        this.headerCustomBorderInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onHeaderCustomBorderInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.headerCustomBorderInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.headerCustomBorderDark = hex;
                            } else {
                                this.headerCustomBorderLight = hex;
                            }
                            this.headerCustomBorder = hex;
                            this.applyTheme();
                        }
                    },

                    // Nav Methods
                    selectNavStyle(id) {
                        if (this.isDarkNow) {
                            this.navStyleDark = id;
                        } else {
                            this.navStyleLight = id;
                        }
                        this.navStyle = id;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        const styleName = this.styleNames?.[id] || id;
                        this.notify('nav_style', `Nav item style (${modeText}): ${styleName}`, { mode: modeText, style: styleName });
                    },

                    selectNavDensity(density) {
                        if (this.isDarkNow) {
                            this.navDensityDark = density;
                        } else {
                            this.navDensityLight = density;
                        }
                        this.navDensity = density;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify('nav_density', `Nav density (${modeText}): ${density}`, { mode: modeText, density });
                    },

                    toggleNavIndicator(val) {
                        const next = typeof val !== 'undefined' ? !!val : !this.navIndicator;
                        if (this.isDarkNow) {
                            this.navIndicatorDark = next;
                        } else {
                            this.navIndicatorLight = next;
                        }
                        this.navIndicator = next;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        this.notify(this.navIndicator ? 'nav_indicator_on' : 'nav_indicator_off', this.navIndicator ? `Indicator line (${modeText}) enabled.` : `Indicator line (${modeText}) disabled.`, { mode: modeText });
                    },

                    onNavCustomActiveBgChange(val) {
                        if (this.isDarkNow) {
                            this.navCustomActiveBgDark = val;
                        } else {
                            this.navCustomActiveBgLight = val;
                        }
                        this.navCustomActiveBg = val;
                        this.navCustomActiveBgInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onNavCustomActiveBgInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.navCustomActiveBgInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.navCustomActiveBgDark = hex;
                            } else {
                                this.navCustomActiveBgLight = hex;
                            }
                            this.navCustomActiveBg = hex;
                            this.applyTheme();
                        }
                    },

                    onNavCustomActiveFgChange(val) {
                        if (this.isDarkNow) {
                            this.navCustomActiveFgDark = val;
                        } else {
                            this.navCustomActiveFgLight = val;
                        }
                        this.navCustomActiveFg = val;
                        this.navCustomActiveFgInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onNavCustomActiveFgInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.navCustomActiveFgInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.navCustomActiveFgDark = hex;
                            } else {
                                this.navCustomActiveFgLight = hex;
                            }
                            this.navCustomActiveFg = hex;
                            this.applyTheme();
                        }
                    },

                    onNavCustomIndicatorChange(val) {
                        if (this.isDarkNow) {
                            this.navCustomIndicatorDark = val;
                        } else {
                            this.navCustomIndicatorLight = val;
                        }
                        this.navCustomIndicator = val;
                        this.navCustomIndicatorInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onNavCustomIndicatorInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.navCustomIndicatorInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.navCustomIndicatorDark = hex;
                            } else {
                                this.navCustomIndicatorLight = hex;
                            }
                            this.navCustomIndicator = hex;
                            this.applyTheme();
                        }
                    },

                    getPreviewNavActiveBg() {
                        const pair = this.getSurfacePalettePair();
                        const sb = this.getResolvedSidebarColors({ light: pair.light }, { dark: pair.dark });
                        const nav = this.getResolvedNavColors({ light: pair.light }, { dark: pair.dark }, sb);
                        return this.isDarkNow ? nav.dark.activeBg : nav.light.activeBg;
                    },

                    getPreviewNavActiveFg() {
                        const pair = this.getSurfacePalettePair();
                        const sb = this.getResolvedSidebarColors({ light: pair.light }, { dark: pair.dark });
                        const nav = this.getResolvedNavColors({ light: pair.light }, { dark: pair.dark }, sb);
                        return this.isDarkNow ? nav.dark.activeFg : nav.light.activeFg;
                    },

                    getPreviewNavIndicator() {
                        const pair = this.getSurfacePalettePair();
                        const sb = this.getResolvedSidebarColors({ light: pair.light }, { dark: pair.dark });
                        const nav = this.getResolvedNavColors({ light: pair.light }, { dark: pair.dark }, sb);
                        return this.isDarkNow ? nav.dark.indicator : nav.light.indicator;
                    },

                    updateMonoChart(hex) {
                        const mono = this.chartPresets.find(c => c.id === 'mono');
                        if (mono) {
                            mono.colors = [hex, hex + 'dd', hex + 'aa', hex + '77', hex + '44'];
                        }
                    },

                    setMode(newMode, event = null) {
                        this.mode = newMode;
                        this.updateIsDarkNow();
                        this.syncActiveModeValues();
                        this.syncMotionEngine();
                        if (window.VibeTheme) {
                            window.VibeTheme.setMode(newMode, event);
                        } else {
                            const isDark = newMode === 'dark' || (newMode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                            document.documentElement.classList.toggle('dark', isDark);
                        }
                        this.applyTheme(this.storageMode === 'global_only' || this.scope === 'global');
                        this.notify('theme_mode', 'Theme mode changed to ' + newMode, { mode: newMode });
                    },

                    toggleHighContrast(val) {
                        this.highContrast = typeof val !== 'undefined' ? !!val : !this.highContrast;
                        this.applyTheme();
                        this.notify(this.highContrast ? 'high_contrast_on' : 'high_contrast_off', this.highContrast ? 'High contrast enabled.' : 'Standard contrast.');
                    },

                    selectSemanticPreset(id) {
                        this.selectedSemantic = id;
                        this.applyTheme();
                        this.notify('semantic_updated', 'Status palette updated.');
                    },

                    selectChartPreset(id) {
                        this.selectedChartPreset = id;
                        this.applyTheme();
                        this.notify('chart_updated', 'Chart palette updated.');
                    },

                    resolveFont(nameOrVal, valOrName = null) {
                        const findMatch = (candidate) => {
                            if (!candidate || typeof candidate !== 'string') return null;
                            const normalized = candidate.trim().toLowerCase();
                            return this.fonts.find(f =>
                                f.name.toLowerCase() === normalized ||
                                f.value.toLowerCase() === normalized ||
                                (normalized === 'plus jakarta sans' && f.name === 'Plus Jakarta')
                            ) || null;
                        };

                        const matched = findMatch(nameOrVal) || findMatch(valOrName);
                        if (matched) {
                            return { name: matched.name, value: matched.value };
                        }

                        const looksLikeStack = (s) => typeof s === 'string' && (s.includes(',') || s.includes("'"));
                        let name = typeof nameOrVal === 'string' && nameOrVal.trim() ? nameOrVal.trim() : 'Figtree';
                        let value = typeof valOrName === 'string' && valOrName.trim()
                            ? valOrName.trim()
                            : `'${name}', ui-sans-serif, system-ui, sans-serif`;

                        if (looksLikeStack(nameOrVal) && valOrName && !looksLikeStack(valOrName)) {
                            name = valOrName.trim();
                            value = nameOrVal.trim();
                        }

                        return { name, value };
                    },

                    selectRadius(val) {
                        this.selectedRadius = val;
                        if (typeof this.updateGeneratedCss === 'function') {
                            this.updateGeneratedCss();
                        }
                        this.applyTheme();
                        this.notify('radius_updated', 'Border radius: ' + val, { val });
                    },

                    selectFont(name, val = null) {
                        const resolved = this.resolveFont(name, val);
                        this.selectedFontName = resolved.name;
                        this.selectedFontValue = resolved.value;
                        ensureFontLoaded(resolved.value || resolved.name);
                        if (typeof this.updateGeneratedCss === 'function') {
                            this.updateGeneratedCss();
                        }
                        this.applyTheme();
                        this.notify('font_updated', 'Font: ' + resolved.name, { name: resolved.name });
                    },

                    setTablesView(view) {
                        this.tablesView = view;
                        this.applyTheme();
                        this.notify('table_view', 'Table density: ' + view, { view });
                    },

                    selectTableStyle(id) {
                        if (this.isDarkNow) {
                            this.tableStyleDark = id;
                        } else {
                            this.tableStyleLight = id;
                        }
                        this.tableStyle = id;
                        this.applyTheme();
                        const modeText = this.isDarkNow ? this.t('mode_dark', 'Dark Mode') : this.t('mode_light', 'Light Mode');
                        const styleName = this.styleNames?.[id] || id;
                        this.notify('table_style', `Table style (${modeText}): ${styleName}`, { mode: modeText, style: styleName });
                    },

                    onTableCustomHeaderBgChange(val) {
                        this.setModeColorValue('tableCustomHeaderBg', val);
                        if ((this.isDarkNow ? this.tableFgModeDark : this.tableFgModeLight) === 'auto') {
                            const suffix = this.isDarkNow ? 'Dark' : 'Light';
                            const baseInk = getReadableForeground(this.tableCustomHeaderBg, '#09090b', '#fafafa');
                            const fg = mixMutedForeground(baseInk, this.tableCustomHeaderBg);
                            this[`tableCustomHeaderFg${suffix}`] = fg;
                            this.tableCustomHeaderFg = fg;
                            this.tableCustomHeaderFgInput = fg.slice(1).toUpperCase();
                            this.applyTheme();
                        }
                    },

                    onTableCustomHeaderBgInput(val) {
                        this.onModeColorInput('tableCustomHeaderBg', val);
                        if ((this.isDarkNow ? this.tableFgModeDark : this.tableFgModeLight) === 'auto' && normalizeHex(this.tableCustomHeaderBg)) {
                            const suffix = this.isDarkNow ? 'Dark' : 'Light';
                            const baseInk = getReadableForeground(this.tableCustomHeaderBg, '#09090b', '#fafafa');
                            const fg = mixMutedForeground(baseInk, this.tableCustomHeaderBg);
                            this[`tableCustomHeaderFg${suffix}`] = fg;
                            this.tableCustomHeaderFg = fg;
                            this.tableCustomHeaderFgInput = fg.slice(1).toUpperCase();
                            this.applyTheme();
                        }
                    },

                    onTableCustomBorderChange(val) {
                        if (this.isDarkNow) {
                            this.tableCustomBorderDark = val;
                        } else {
                            this.tableCustomBorderLight = val;
                        }
                        this.tableCustomBorder = val;
                        this.tableCustomBorderInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onTableCustomBorderInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.tableCustomBorderInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.tableCustomBorderDark = hex;
                            } else {
                                this.tableCustomBorderLight = hex;
                            }
                            this.tableCustomBorder = hex;
                            this.applyTheme();
                        }
                    },

                    onTableCustomRowHoverChange(val) {
                        if (this.isDarkNow) {
                            this.tableCustomRowHoverDark = val;
                        } else {
                            this.tableCustomRowHoverLight = val;
                        }
                        this.tableCustomRowHover = val;
                        this.tableCustomRowHoverInput = val.replace('#', '').toUpperCase();
                        this.applyTheme();
                    },

                    onTableCustomRowHoverInput(val) {
                        let clean = val.replace(/[^0-9A-Fa-f]/g, '').slice(0, 6);
                        this.tableCustomRowHoverInput = clean.toUpperCase();
                        if (clean.length === 6 || clean.length === 3) {
                            const hex = '#' + clean;
                            if (this.isDarkNow) {
                                this.tableCustomRowHoverDark = hex;
                            } else {
                                this.tableCustomRowHoverLight = hex;
                            }
                            this.tableCustomRowHover = hex;
                            this.applyTheme();
                        }
                    },

                    syncMotionEngine() {
                        const root = document.documentElement;
                        root.classList.toggle('vibe-reduce-motion', !!this.reduceMotion);
                        root.classList.toggle('vibe-no-page-motion', !this.motionPage);
                        window.VibeMotion?.configure?.({
                            enabled: !this.reduceMotion,
                            page: !!this.motionPage,
                            feel: this.motionFeel,
                            preset: this.motionPreset,
                        });
                        window.VibeTheme?.setAnimation?.(this.themeAnimation);
                    },

                    toggleMotion(val) {
                        if (typeof val !== 'undefined') {
                            this.motionActive = !!val;
                        } else {
                            this.motionActive = !this.motionActive;
                        }
                        this.reduceMotion = !this.motionActive;
                        this.applyTheme();
                        if (this.motionActive) {
                            this.$nextTick?.(() => this.replayMotionPreview());
                        }
                        this.notify(this.reduceMotion ? 'reduced_motion_on' : 'reduced_motion_off', this.reduceMotion ? 'Reduced motion enabled.' : 'VibeMotion enabled.');
                    },

                    togglePageMotion(val) {
                        this.motionPage = typeof val !== 'undefined' ? !!val : !this.motionPage;
                        this.applyTheme();
                        this.notify(this.motionPage ? 'motion_page_on' : 'motion_page_off', this.motionPage ? 'Page & scroll motion enabled.' : 'Page & scroll motion disabled.');
                    },

                    selectMotionFeel(feel) {
                        if (!['popover', 'snappy', 'soft', 'outExpo'].includes(feel)) return;
                        this.motionFeel = feel;
                        this.applyTheme();
                        if (this.$refs?.motionFeelPreview && window.VibeMotion && this.motionActive) {
                            window.VibeMotion.preset('pop', this.$refs.motionFeelPreview, { ease: feel });
                        }
                        this.replayMotionPreview();
                        const feelLabel = this.i18n?.motion_feels?.[feel] || feel;
                        this.notify('motion_feel_updated', `Motion feel: ${feelLabel}`, { feel: feelLabel });
                    },

                    selectMotionPreset(preset) {
                        const valid = ['fadeUp', 'fadeIn', 'fadeDown', 'zoomIn', 'blurIn', 'flipUp', 'slideLeft', 'slideRight', 'popIn'];
                        if (!valid.includes(preset)) return;
                        this.motionPreset = preset;
                        this.applyTheme();
                        this.replayMotionPreview();
                        const presetLabel = this.motionPresetName(preset);
                        this.notify('motion_preset_updated', `Entrance animation: ${presetLabel}`, { preset: presetLabel });
                    },

                    motionPresetName(preset = this.motionPreset) {
                        const entry = this.motionPresetsI18n?.[preset];
                        if (entry && typeof entry === 'object' && entry.name) {
                            return entry.name;
                        }
                        return typeof entry === 'string' ? entry : preset;
                    },

                    replayMotionPreview() {
                        if (!this.motionActive || !this.$refs?.motionPresetPreview || !window.VibeMotion) return;
                        window.VibeMotion.preset(this.motionPreset, this.$refs.motionPresetPreview, { ease: this.motionFeel });
                    },

                    selectThemeAnimation(anim) {
                        if (!['curtain', 'shutter', 'diagonal', 'wipe'].includes(anim)) return;
                        this.themeAnimation = anim;
                        this.applyTheme();
                        this.previewThemeAnimation(anim);
                        const animEntry = this.themeAnimationsI18n?.[anim];
                        const animLabel = (animEntry && typeof animEntry === 'object' ? animEntry.name : animEntry) || anim;
                        this.notify('theme_animation_updated', `Theme transition: ${animLabel}`, { animation: animLabel });
                    },

                    previewThemeAnimation(anim = this.themeAnimation) {
                        const overlay = this.$refs?.themeAnimOverlay;
                        if (!overlay || typeof overlay.animate !== 'function') return;
                        const valid = ['curtain', 'shutter', 'diagonal', 'wipe'];
                        const resolvedAnim = valid.includes(anim) ? anim : 'curtain';
                        const toDark = !this._themePreviewToDark;
                        this._themePreviewToDark = toDark;

                        const base = this.$refs?.themeAnimBase;
                        if (base) {
                            base.style.backgroundColor = toDark ? '#ffffff' : '#18181b';
                            base.style.color = toDark ? '#09090b' : '#fafafa';
                        }
                        overlay.style.backgroundColor = toDark ? '#18181b' : '#ffffff';
                        overlay.style.color = toDark ? '#fafafa' : '#09090b';
                        overlay.style.opacity = '1';

                        if (this.reduceMotion || window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches) {
                            overlay.style.clipPath = 'inset(0 0 0 0)';
                            return;
                        }

                        let clipPathFrames;
                        if (resolvedAnim === 'shutter') {
                            clipPathFrames = ['inset(0 50% 0 50%)', 'inset(0 0 0 0)'];
                        } else if (resolvedAnim === 'diagonal') {
                            clipPathFrames = toDark
                                ? ['polygon(0 0, 0 0, 0 0, 0 0)', 'polygon(0 0, 200% 0, 0 200%, 0 0)']
                                : ['polygon(100% 0, 100% 0, 100% 0, 100% 0)', 'polygon(100% 0, -100% 0, 100% 200%, 100% 0)'];
                        } else if (resolvedAnim === 'wipe') {
                            clipPathFrames = ['inset(0 0 0 100%)', 'inset(0 0 0 0)'];
                        } else {
                            clipPathFrames = toDark
                                ? ['inset(0 0 100% 0)', 'inset(0 0 0 0)']
                                : ['inset(100% 0 0 0)', 'inset(0 0 0 0)'];
                        }

                        overlay.getAnimations?.().forEach((a) => a.cancel());
                        const ctrl = overlay.animate(
                            { clipPath: clipPathFrames },
                            { duration: 650, easing: 'cubic-bezier(0.25, 1, 0.5, 1)', fill: 'forwards' },
                        );
                        ctrl.finished?.then?.(() => {
                            if (base && overlay.isConnected) {
                                base.style.backgroundColor = toDark ? '#18181b' : '#ffffff';
                                base.style.color = toDark ? '#fafafa' : '#09090b';
                            }
                        })?.catch?.(() => {});
                    },

                    toggleGlassEffect(val) {
                        this.glassEffect = typeof val !== 'undefined' ? !!val : !this.glassEffect;
                        this.applyTheme();
                        this.notify(this.glassEffect ? 'glassmorphism_on' : 'glassmorphism_off', this.glassEffect ? 'Glassmorphism enabled.' : 'Glassmorphism disabled.');
                    },

                    resetToDefaultsInternal() {
                        this.mode = 'system';
                        this.updateIsDarkNow();
                        this.customHex = '#18181b';
                        this.customHexInput = '18181B';
                        this.primaryFgModeLight = 'auto';
                        this.primaryFgModeDark = 'auto';
                        this.primaryCustomFgLight = '#fafafa';
                        this.primaryCustomFgDark = '#09090b';
                        this.highContrast = false;
                        this.motionActive = true;

                        // Reset Surface & Canvas Foregrounds
                        this.selectedSurfaceLight = 'zinc';
                        this.selectedSurfaceDark = 'zinc';
                        this.surfaceLinkOverlayFgLight = true;
                        this.surfaceLinkOverlayFgDark = true;
                        this.surfaceCustomBgLight = '#fafafa';
                        this.surfaceCustomBgDark = '#09090b';
                        this.surfaceCustomFgLight = '#09090b';
                        this.surfaceCustomFgDark = '#fafafa';
                        this.surfaceCustomCardLight = '#ffffff';
                        this.surfaceCustomCardDark = '#121215';
                        this.surfaceCustomCardFgLight = '#09090b';
                        this.surfaceCustomCardFgDark = '#fafafa';
                        this.surfaceCustomSecondaryLight = '#f4f4f5';
                        this.surfaceCustomSecondaryDark = '#27272a';
                        this.surfaceCustomSecondaryFgLight = '#18181b';
                        this.surfaceCustomSecondaryFgDark = '#fafafa';
                        this.surfaceCustomMutedLight = '#f4f4f5';
                        this.surfaceCustomMutedDark = '#1f1f23';
                        this.surfaceCustomMutedFgLight = '#71717a';
                        this.surfaceCustomMutedFgDark = '#a1a1aa';
                        this.surfaceCustomPopoverFgLight = '#09090b';
                        this.surfaceCustomPopoverFgDark = '#fafafa';
                        this.surfaceCustomContainerFgLight = '#09090b';
                        this.surfaceCustomContainerFgDark = '#fafafa';

                        // Reset Sidebar
                        this.sidebarStyleLight = 'default';
                        this.sidebarStyleDark = 'default';
                        this.sidebarFgModeLight = 'auto';
                        this.sidebarFgModeDark = 'auto';
                        this.sidebarCustomBgLight = '#ffffff';
                        this.sidebarCustomBgDark = '#121312';
                        this.sidebarCustomFgLight = '#09090b';
                        this.sidebarCustomFgDark = '#fafafa';
                        this.sidebarCustomBorderLight = '#e5e6e5';
                        this.sidebarCustomBorderDark = '#262726';
                        this.sidebarBorderModeLight = 'default';
                        this.sidebarBorderModeDark = 'default';
                        this.transparentSidebarLight = false;
                        this.transparentSidebarDark = false;
                        this.sidebarFeature = 'Recent changes';

                        // Reset Header
                        this.headerStyleLight = 'default';
                        this.headerStyleDark = 'default';
                        this.headerFgModeLight = 'auto';
                        this.headerFgModeDark = 'auto';
                        this.headerCustomBgLight = '#ffffff';
                        this.headerCustomBgDark = '#121312';
                        this.headerCustomFgLight = '#09090b';
                        this.headerCustomFgDark = '#fafafa';
                        this.headerCustomBorderLight = '#e5e6e5';
                        this.headerCustomBorderDark = '#262726';
                        this.headerBorderModeLight = 'default';
                        this.headerBorderModeDark = 'default';
                        this.headerGlassEffectLight = true;
                        this.headerGlassEffectDark = true;

                        // Reset Table
                        this.tableStyleLight = 'default';
                        this.tableStyleDark = 'default';
                        this.tableFgModeLight = 'auto';
                        this.tableFgModeDark = 'auto';
                        this.tableCustomHeaderBgLight = '#f4f4f5';
                        this.tableCustomHeaderBgDark = '#18181b';
                        this.tableCustomHeaderFgLight = '#71717a';
                        this.tableCustomHeaderFgDark = '#a1a1aa';
                        this.tableCustomBorderLight = '#e4e4e7';
                        this.tableCustomBorderDark = '#27272a';
                        this.tableCustomRowHoverLight = '#f9f9fa';
                        this.tableCustomRowHoverDark = '#1c1c20';

                        // Reset Nav
                        this.navStyleLight = 'harmony';
                        this.navStyleDark = 'harmony';
                        this.navDensityLight = 'default';
                        this.navDensityDark = 'default';
                        this.navIndicatorLight = false;
                        this.navIndicatorDark = false;
                        this.navCustomActiveBgLight = '#f4f5f5';
                        this.navCustomActiveBgDark = '#1e1f1e';
                        this.navCustomActiveFgLight = '#0a0b0a';
                        this.navCustomActiveFgDark = '#f9fafa';
                        this.navCustomHoverBgLight = '#f4f4f5';
                        this.navCustomHoverBgDark = '#1f1f23';
                        this.navCustomHoverFgLight = '#09090b';
                        this.navCustomHoverFgDark = '#fafafa';
                        this.navCustomIndicatorLight = '#18181b';
                        this.navCustomIndicatorDark = '#f9fafa';

                        this.selectedSemantic = 'vibrant';
                        this.semanticCustomSuccess = '#10b981';
                        this.semanticCustomSuccessFg = '#ffffff';
                        this.semanticCustomWarning = '#f59e0b';
                        this.semanticCustomWarningFg = '#09090b';
                        this.semanticCustomDestructive = '#ef4444';
                        this.semanticCustomDestructiveFg = '#ffffff';
                        this.semanticCustomInfo = '#0ea5e9';
                        this.semanticCustomInfoFg = '#ffffff';
                        this.selectedChartPreset = 'rainbow';
                        this.selectedRadius = '0.5rem';
                        this.selectedFontName = 'Figtree';
                        this.selectedFontValue = "'Figtree', ui-sans-serif, system-ui, sans-serif";
                        this.tablesView = 'default';
                        this.motionActive = true;
                        this.reduceMotion = false;
                        this.motionPage = true;
                        this.motionFeel = 'popover';
                        this.motionPreset = 'fadeUp';
                        this.themeAnimation = 'curtain';
                        this.glassEffect = true;
                        this.syncMotionEngine();

                        this.syncActiveModeValues();

                        const root = document.documentElement;
                        VIBE_THEME_OVERRIDE_PROPS.forEach((prop) => {
                            root.style.removeProperty(`--${prop}`);
                            root.style.removeProperty(`--color-${prop}`);
                        });

                        if (window.VibeTheme?.clearCssOverride) {
                            window.VibeTheme.clearCssOverride();
                        }
                        syncOverrideStyleElement(styleId, '');
                    },

                    resetToDefault() {
                        if (this.scope === 'global' || this.storageMode === 'global_only') {
                            this.resetGlobalSettings();
                            return;
                        }

                        this.resetToDefaultsInternal();
                        try {
                            localStorage.removeItem(themeKey);
                        } catch (e) {}

                        this.setMode('system');
                        this.applyTheme();
                        this.notify('reset_all', 'All theme tokens reset to default.');
                    },

                    isLight(hex) {
                        if (!hex) return true;
                        return getContrastRatio('#09090b', hex) >= getContrastRatio('#fafafa', hex);
                    },

                    getSurfacePalettePair() {
                        const buildSide = (isDark) => {
                            const suffix = isDark ? 'Dark' : 'Light';
                            const id = this[`selectedSurface${suffix}`];
                            const preset = this.surfacePresets.find((s) => s.id === id) || this.surfacePresets[0];
                            const base = isDark ? preset.dark : preset.light;
                            if (id !== 'custom') {
                                return {
                                    ...base,
                                    popoverFg: base.cardFg,
                                    containerFg: base.cardFg,
                                };
                            }
                            const cardFg = this[`surfaceCustomCardFg${suffix}`] || base.cardFg;
                            const linkOverlay = !!this[`surfaceLinkOverlayFg${suffix}`];
                            const card = this[`surfaceCustomCard${suffix}`] || base.card;
                            return {
                                bg: this[`surfaceCustomBg${suffix}`] || base.bg,
                                fg: this[`surfaceCustomFg${suffix}`] || base.fg,
                                card,
                                cardFg,
                                popoverFg: linkOverlay ? cardFg : (this[`surfaceCustomPopoverFg${suffix}`] || cardFg),
                                containerFg: linkOverlay ? cardFg : (this[`surfaceCustomContainerFg${suffix}`] || cardFg),
                                secondary: this[`surfaceCustomSecondary${suffix}`] || base.secondary,
                                secondaryFg: this[`surfaceCustomSecondaryFg${suffix}`] || base.secondaryFg,
                                muted: this[`surfaceCustomMuted${suffix}`] || base.muted,
                                mutedFg: this[`surfaceCustomMutedFg${suffix}`] || base.mutedFg,
                                border: base.border,
                                sidebar: card || base.sidebar,
                                header: card || base.header,
                            };
                        };
                        return { light: buildSide(false), dark: buildSide(true) };
                    },

                    getResolvedPrimaryColors() {
                        const isDefaultSlate = (this.customHex.toLowerCase() === '#18181b' || this.customHex.toLowerCase() === '#0a0b0a');
                        const lightBg = isDefaultSlate ? '#0a0b0a' : this.customHex;
                        const darkBg = isDefaultSlate ? '#f9fafa' : this.customHex;
                        const lightAutoFg = getReadableForeground(lightBg, '#09090b', '#ffffff');
                        const darkAutoFg = getReadableForeground(darkBg, '#09090b', '#ffffff');
                        const lightFg = (this.primaryFgModeLight === 'custom' && normalizeHex(this.primaryCustomFgLight))
                            ? this.primaryCustomFgLight
                            : lightAutoFg;
                        const darkFg = (this.primaryFgModeDark === 'custom' && normalizeHex(this.primaryCustomFgDark))
                            ? this.primaryCustomFgDark
                            : darkAutoFg;
                        return {
                            light: { bg: lightBg, fg: lightFg, autoFg: lightAutoFg },
                            dark: { bg: darkBg, fg: darkFg, autoFg: darkAutoFg },
                        };
                    },

                    getResolvedSemanticColors() {
                        if (this.selectedSemantic === 'custom') {
                            return {
                                success: this.semanticCustomSuccess,
                                successFg: this.semanticCustomSuccessFg,
                                warning: this.semanticCustomWarning,
                                warningFg: this.semanticCustomWarningFg,
                                destructive: this.semanticCustomDestructive,
                                destructiveFg: this.semanticCustomDestructiveFg,
                                info: this.semanticCustomInfo,
                                infoFg: this.semanticCustomInfoFg,
                            };
                        }
                        const semantic = this.semanticPresets.find(s => s.id === this.selectedSemantic) || this.semanticPresets[0];
                        return semantic.colors;
                    },

                    getResolvedSidebarColors(surfaceLight, surfaceDark) {
                        let lightBg = surfaceLight.light.sidebar;
                        let darkBg = surfaceDark.dark.sidebar;
                        let lightBorder = this.highContrast ? '#a1a1aa' : surfaceLight.light.border;
                        let darkBorder = this.highContrast ? '#3f3f46' : surfaceDark.dark.border;

                        if (this.sidebarStyleLight === 'card') {
                            lightBg = surfaceLight.light.card;
                        } else if (this.sidebarStyleLight === 'contrast') {
                            lightBg = '#ffffff';
                        } else if (this.sidebarStyleLight === 'muted') {
                            lightBg = surfaceLight.light.muted || '#f4f5f5';
                        } else if (this.sidebarStyleLight === 'dark') {
                            lightBg = '#121312';
                            lightBorder = '#262726';
                        } else if (this.sidebarStyleLight === 'custom') {
                            lightBg = this.sidebarCustomBgLight;
                            lightBorder = this.sidebarCustomBorderLight;
                        }

                        if (this.sidebarBorderModeLight === 'none') {
                            lightBorder = 'transparent';
                        } else if (this.sidebarBorderModeLight === 'high') {
                            lightBorder = '#a1a1aa';
                        }

                        if (this.sidebarStyleDark === 'card') {
                            darkBg = surfaceDark.dark.card;
                        } else if (this.sidebarStyleDark === 'contrast') {
                            darkBg = '#0a0b0a';
                        } else if (this.sidebarStyleDark === 'muted') {
                            darkBg = surfaceDark.dark.muted || '#181918';
                        } else if (this.sidebarStyleDark === 'dark') {
                            darkBg = '#121312';
                            darkBorder = '#262726';
                        } else if (this.sidebarStyleDark === 'custom') {
                            darkBg = this.sidebarCustomBgDark;
                            darkBorder = this.sidebarCustomBorderDark;
                        }

                        if (this.sidebarBorderModeDark === 'none') {
                            darkBorder = 'transparent';
                        } else if (this.sidebarBorderModeDark === 'high') {
                            darkBorder = '#3f3f46';
                        }

                        const lightAutoFg = getReadableForeground(lightBg, '#09090b', '#fafafa');
                        const darkAutoFg = getReadableForeground(darkBg, '#09090b', '#fafafa');
                        const lightFg = (this.sidebarStyleLight === 'custom' && this.sidebarFgModeLight === 'custom' && normalizeHex(this.sidebarCustomFgLight))
                            ? this.sidebarCustomFgLight
                            : (this.sidebarStyleLight === 'default' && surfaceLight.light.fg && surfaceLight.light.sidebar === surfaceLight.light.bg ? surfaceLight.light.fg : lightAutoFg);
                        const darkFg = (this.sidebarStyleDark === 'custom' && this.sidebarFgModeDark === 'custom' && normalizeHex(this.sidebarCustomFgDark))
                            ? this.sidebarCustomFgDark
                            : (this.sidebarStyleDark === 'default' && surfaceDark.dark.fg && surfaceDark.dark.sidebar === surfaceDark.dark.bg ? surfaceDark.dark.fg : darkAutoFg);

                        return {
                            light: { bg: lightBg, fg: lightFg, border: lightBorder },
                            dark: { bg: darkBg, fg: darkFg, border: darkBorder }
                        };
                    },

                    getResolvedHeaderColors(surfaceLight, surfaceDark) {
                        let lightBg = surfaceLight.light.header;
                        let darkBg = surfaceDark.dark.header;
                        let lightBorder = this.highContrast ? '#a1a1aa' : surfaceLight.light.border;
                        let darkBorder = this.highContrast ? '#3f3f46' : surfaceDark.dark.border;

                        if (this.headerStyleLight === 'card') {
                            lightBg = surfaceLight.light.card;
                        } else if (this.headerStyleLight === 'glass') {
                            lightBg = 'rgba(255, 255, 255, 0.82)';
                        } else if (this.headerStyleLight === 'contrast') {
                            lightBg = '#ffffff';
                        } else if (this.headerStyleLight === 'muted') {
                            lightBg = surfaceLight.light.muted || '#f4f5f5';
                        } else if (this.headerStyleLight === 'dark') {
                            lightBg = '#121312';
                            lightBorder = '#262726';
                        } else if (this.headerStyleLight === 'custom') {
                            lightBg = this.headerCustomBgLight;
                            lightBorder = this.headerCustomBorderLight;
                        }

                        if (this.headerBorderModeLight === 'none') {
                            lightBorder = 'transparent';
                        } else if (this.headerBorderModeLight === 'high') {
                            lightBorder = '#71717a';
                        }

                        if (this.headerStyleDark === 'card') {
                            darkBg = surfaceDark.dark.card;
                        } else if (this.headerStyleDark === 'glass') {
                            darkBg = 'rgba(18, 19, 18, 0.82)';
                        } else if (this.headerStyleDark === 'contrast') {
                            darkBg = '#0a0b0a';
                        } else if (this.headerStyleDark === 'muted') {
                            darkBg = surfaceDark.dark.muted || '#181918';
                        } else if (this.headerStyleDark === 'dark') {
                            darkBg = '#121312';
                            darkBorder = '#262726';
                        } else if (this.headerStyleDark === 'custom') {
                            darkBg = this.headerCustomBgDark;
                            darkBorder = this.headerCustomBorderDark;
                        }

                        if (this.headerBorderModeDark === 'none') {
                            darkBorder = 'transparent';
                        } else if (this.headerBorderModeDark === 'high') {
                            darkBorder = '#a1a1aa';
                        }

                        const lightAutoFg = getReadableForeground(lightBg, '#09090b', '#fafafa');
                        const darkAutoFg = getReadableForeground(darkBg, '#09090b', '#fafafa');
                        const lightFg = (this.headerStyleLight === 'custom' && this.headerFgModeLight === 'custom' && normalizeHex(this.headerCustomFgLight))
                            ? this.headerCustomFgLight
                            : lightAutoFg;
                        const darkFg = (this.headerStyleDark === 'custom' && this.headerFgModeDark === 'custom' && normalizeHex(this.headerCustomFgDark))
                            ? this.headerCustomFgDark
                            : darkAutoFg;

                        return {
                            light: { bg: lightBg, fg: lightFg, border: lightBorder },
                            dark: { bg: darkBg, fg: darkFg, border: darkBorder }
                        };
                    },

                    getResolvedTableColors(surfaceLight, surfaceDark) {
                        let lightHeaderBg = '#f4f4f5';
                        let darkHeaderBg = '#18181b';
                        let lightBorder = this.highContrast ? '#a1a1aa' : surfaceLight.light.border;
                        let darkBorder = this.highContrast ? '#3f3f46' : surfaceDark.dark.border;
                        let lightHover = '#f9f9fa';
                        let darkHover = '#1c1c20';

                        if (this.tableStyleLight === 'card') {
                            lightHeaderBg = surfaceLight.light.card;
                        } else if (this.tableStyleLight === 'contrast') {
                            lightHeaderBg = '#e4e4e7';
                        } else if (this.tableStyleLight === 'muted') {
                            lightHeaderBg = surfaceLight.light.muted || '#f4f5f5';
                        } else if (this.tableStyleLight === 'dark') {
                            lightHeaderBg = '#121312';
                            lightBorder = '#262726';
                        } else if (this.tableStyleLight === 'custom') {
                            lightHeaderBg = this.tableCustomHeaderBgLight;
                            lightBorder = this.tableCustomBorderLight;
                            lightHover = this.tableCustomRowHoverLight;
                        }

                        if (this.tableStyleDark === 'card') {
                            darkHeaderBg = surfaceDark.dark.card;
                        } else if (this.tableStyleDark === 'contrast') {
                            darkHeaderBg = '#0a0b0a';
                        } else if (this.tableStyleDark === 'muted') {
                            darkHeaderBg = surfaceDark.dark.muted || '#181918';
                        } else if (this.tableStyleDark === 'dark') {
                            darkHeaderBg = '#121312';
                            darkBorder = '#262726';
                        } else if (this.tableStyleDark === 'custom') {
                            darkHeaderBg = this.tableCustomHeaderBgDark;
                            darkBorder = this.tableCustomBorderDark;
                            darkHover = this.tableCustomRowHoverDark;
                        }

                        const lightAutoFg = mixMutedForeground(getReadableForeground(lightHeaderBg, '#09090b', '#fafafa'), lightHeaderBg);
                        const darkAutoFg = mixMutedForeground(getReadableForeground(darkHeaderBg, '#09090b', '#fafafa'), darkHeaderBg);
                        const lightFg = (this.tableStyleLight === 'custom' && this.tableFgModeLight === 'custom' && normalizeHex(this.tableCustomHeaderFgLight))
                            ? this.tableCustomHeaderFgLight
                            : (this.tableStyleLight === 'default' && surfaceLight.light.mutedFg ? surfaceLight.light.mutedFg : lightAutoFg);
                        const darkFg = (this.tableStyleDark === 'custom' && this.tableFgModeDark === 'custom' && normalizeHex(this.tableCustomHeaderFgDark))
                            ? this.tableCustomHeaderFgDark
                            : (this.tableStyleDark === 'default' && surfaceDark.dark.mutedFg ? surfaceDark.dark.mutedFg : darkAutoFg);

                        return {
                            light: { headerBg: lightHeaderBg, fg: lightFg, border: lightBorder, hover: lightHover },
                            dark: { headerBg: darkHeaderBg, fg: darkFg, border: darkBorder, hover: darkHover }
                        };
                    },

                    getResolvedNavColors(surfaceLight, surfaceDark, sb) {
                        const primary = this.getResolvedPrimaryColors();
                        let lightActiveBg = '#f4f5f5';
                        let darkActiveBg = '#1e1f1e';
                        let lightActiveFg = '#0a0b0a';
                        let darkActiveFg = '#f9fafa';
                        let lightHoverBg = '#f4f5f5';
                        let darkHoverBg = '#1e1f1e';
                        let lightHoverFg = '#0a0b0a';
                        let darkHoverFg = '#f9fafa';
                        let lightIndicator = primary.light.bg;
                        let darkIndicator = primary.dark.bg;

                        if (this.navStyleLight === 'primary') {
                            lightActiveBg = primary.light.bg;
                            lightActiveFg = primary.light.fg;
                            lightIndicator = primary.light.bg;
                        } else if (this.navStyleLight === 'line') {
                            lightActiveBg = 'transparent';
                            lightActiveFg = sb.light.fg;
                            lightIndicator = primary.light.bg;
                        } else if (this.navStyleLight === 'subtle') {
                            lightActiveBg = surfaceLight.light.muted || '#f4f5f5';
                            lightActiveFg = surfaceLight.light.fg || '#0a0b0a';
                            lightIndicator = primary.light.bg;
                        } else if (this.navStyleLight === 'custom') {
                            lightActiveBg = this.navCustomActiveBgLight;
                            lightActiveFg = this.navCustomActiveFgLight;
                            lightHoverBg = this.navCustomHoverBgLight || this.navCustomActiveBgLight;
                            lightHoverFg = this.navCustomHoverFgLight || this.navCustomActiveFgLight;
                            lightIndicator = this.navCustomIndicatorLight;
                        } else {
                            if (this.sidebarStyleLight === 'custom') {
                                const isSidebarLight = this.isLight(this.sidebarCustomBgLight);
                                lightActiveBg = isSidebarLight ? 'rgba(0, 0, 0, 0.06)' : 'rgba(255, 255, 255, 0.12)';
                                lightActiveFg = sb.light.fg;
                                lightHoverBg = isSidebarLight ? 'rgba(0, 0, 0, 0.04)' : 'rgba(255, 255, 255, 0.08)';
                                lightHoverFg = sb.light.fg;
                            } else {
                                lightActiveBg = surfaceLight.light.muted || '#f4f5f5';
                                lightActiveFg = sb.light.fg || '#0a0b0a';
                                lightHoverBg = surfaceLight.light.muted || '#f4f5f5';
                                lightHoverFg = sb.light.fg || '#0a0b0a';
                            }
                            lightIndicator = primary.light.bg;
                        }

                        if (this.navStyleDark === 'primary') {
                            darkActiveBg = primary.dark.bg;
                            darkActiveFg = primary.dark.fg;
                            darkIndicator = primary.dark.bg;
                        } else if (this.navStyleDark === 'line') {
                            darkActiveBg = 'transparent';
                            darkActiveFg = sb.dark.fg;
                            darkIndicator = primary.dark.bg;
                        } else if (this.navStyleDark === 'subtle') {
                            darkActiveBg = surfaceDark.dark.muted || '#181918';
                            darkActiveFg = surfaceDark.dark.fg || '#f9fafa';
                            darkIndicator = primary.dark.bg;
                        } else if (this.navStyleDark === 'custom') {
                            darkActiveBg = this.navCustomActiveBgDark;
                            darkActiveFg = this.navCustomActiveFgDark;
                            darkHoverBg = this.navCustomHoverBgDark || this.navCustomActiveBgDark;
                            darkHoverFg = this.navCustomHoverFgDark || this.navCustomActiveFgDark;
                            darkIndicator = this.navCustomIndicatorDark;
                        } else {
                            if (this.sidebarStyleDark === 'custom') {
                                const isSidebarLight = this.isLight(this.sidebarCustomBgDark);
                                darkActiveBg = isSidebarLight ? 'rgba(0, 0, 0, 0.06)' : 'rgba(255, 255, 255, 0.12)';
                                darkActiveFg = sb.dark.fg;
                                darkHoverBg = isSidebarLight ? 'rgba(0, 0, 0, 0.04)' : 'rgba(255, 255, 255, 0.08)';
                                darkHoverFg = sb.dark.fg;
                            } else {
                                darkActiveBg = surfaceDark.dark.muted || '#1e1f1e';
                                darkActiveFg = sb.dark.fg || '#f9fafa';
                                darkHoverBg = surfaceDark.dark.muted || '#1e1f1e';
                                darkHoverFg = sb.dark.fg || '#f9fafa';
                            }
                            darkIndicator = primary.dark.bg;
                        }

                        return {
                            light: {
                                activeBg: lightActiveBg,
                                activeFg: lightActiveFg,
                                hoverBg: lightHoverBg,
                                hoverFg: lightHoverFg,
                                indicator: lightIndicator
                            },
                            dark: {
                                activeBg: darkActiveBg,
                                activeFg: darkActiveFg,
                                hoverBg: darkHoverBg,
                                hoverFg: darkHoverFg,
                                indicator: darkIndicator
                            }
                        };
                    },

                    buildThemeCss() {
                        const primary = this.getResolvedPrimaryColors();
                        const sf = this.getSurfacePalettePair();
                        const semantic = this.getResolvedSemanticColors();
                        const chart = this.chartPresets.find(c => c.id === this.selectedChartPreset) || this.chartPresets[0];

                        const sb = this.getResolvedSidebarColors({ light: sf.light }, { dark: sf.dark });
                        const hd = this.getResolvedHeaderColors({ light: sf.light }, { dark: sf.dark });
                        const nav = this.getResolvedNavColors({ light: sf.light }, { dark: sf.dark }, sb);
                        const tbl = this.getResolvedTableColors({ light: sf.light }, { dark: sf.dark });

                        const buildPaletteBlock = (isDark) => {
                            const pCol = isDark ? primary.dark : primary.light;
                            const sCol = isDark ? sf.dark : sf.light;
                            const sbCol = isDark ? sb.dark : sb.light;
                            const hdCol = isDark ? hd.dark : hd.light;
                            const navCol = isDark ? nav.dark : nav.light;
                            const tblCol = isDark ? tbl.dark : tbl.light;
                            const borderCol = this.highContrast ? (isDark ? '#3f3f46' : '#a1a1aa') : sCol.border;

                            return `
                                --primary: ${pCol.bg} !important;
                                --primary-foreground: ${pCol.fg} !important;
                                --ring: ${pCol.bg} !important;
                                --color-primary: ${pCol.bg} !important;
                                --color-primary-foreground: ${pCol.fg} !important;
                                --color-ring: ${pCol.bg} !important;

                                --background: ${sCol.bg} !important;
                                --foreground: ${sCol.fg} !important;
                                --card: ${sCol.card} !important;
                                --card-foreground: ${sCol.cardFg} !important;
                                --popover: ${sCol.card} !important;
                                --popover-foreground: ${sCol.popoverFg} !important;
                                --container: ${sCol.card} !important;
                                --container-foreground: ${sCol.containerFg} !important;
                                --container-border: ${borderCol} !important;
                                --secondary: ${sCol.secondary} !important;
                                --secondary-foreground: ${sCol.secondaryFg} !important;
                                --muted: ${sCol.muted} !important;
                                --muted-foreground: ${sCol.mutedFg} !important;
                                --border: ${borderCol} !important;
                                --input: ${borderCol} !important;
                                --color-background: ${sCol.bg} !important;
                                --color-foreground: ${sCol.fg} !important;
                                --color-card: ${sCol.card} !important;
                                --color-card-foreground: ${sCol.cardFg} !important;
                                --color-popover: ${sCol.card} !important;
                                --color-popover-foreground: ${sCol.popoverFg} !important;
                                --color-container: ${sCol.card} !important;
                                --color-container-foreground: ${sCol.containerFg} !important;
                                --color-container-border: ${borderCol} !important;
                                --color-secondary: ${sCol.secondary} !important;
                                --color-secondary-foreground: ${sCol.secondaryFg} !important;
                                --color-muted: ${sCol.muted} !important;
                                --color-muted-foreground: ${sCol.mutedFg} !important;
                                --color-border: ${borderCol} !important;
                                --color-input: ${borderCol} !important;

                                --sidebar: ${sbCol.bg} !important;
                                --sidebar-foreground: ${sbCol.fg} !important;
                                --sidebar-border: ${sbCol.border} !important;
                                --color-sidebar: ${sbCol.bg} !important;
                                --color-sidebar-foreground: ${sbCol.fg} !important;
                                --color-sidebar-border: ${sbCol.border} !important;

                                --header: ${hdCol.bg} !important;
                                --header-foreground: ${hdCol.fg} !important;
                                --header-border: ${hdCol.border} !important;
                                --color-header: ${hdCol.bg} !important;
                                --color-header-foreground: ${hdCol.fg} !important;
                                --color-header-border: ${hdCol.border} !important;

                                --nav-active-bg: ${navCol.activeBg} !important;
                                --nav-active-fg: ${navCol.activeFg} !important;
                                --nav-hover-bg: ${navCol.hoverBg} !important;
                                --nav-hover-fg: ${navCol.hoverFg} !important;
                                --nav-indicator: ${navCol.indicator} !important;
                                --color-nav-active-bg: ${navCol.activeBg} !important;
                                --color-nav-active-fg: ${navCol.activeFg} !important;
                                --color-nav-hover-bg: ${navCol.hoverBg} !important;
                                --color-nav-hover-fg: ${navCol.hoverFg} !important;
                                --color-nav-indicator: ${navCol.indicator} !important;

                                --table-header: ${tblCol.headerBg} !important;
                                --table-header-foreground: ${tblCol.fg} !important;
                                --table-border: ${tblCol.border} !important;
                                --table-row-hover: ${tblCol.hover} !important;
                                --color-table-header: ${tblCol.headerBg} !important;
                                --color-table-header-foreground: ${tblCol.fg} !important;
                                --color-table-border: ${tblCol.border} !important;
                                --color-table-row-hover: ${tblCol.hover} !important;
                            `;
                        };

                        const r = this.selectedRadius;
                        const radZero = r === '0rem';
                        let css = `
                            :root, html, body, .canvas-theme {
                                --font-sans: ${this.selectedFontValue} !important;
                                font-family: ${this.selectedFontValue} !important;
                                --radius: ${r} !important;
                                --radius-xs: ${radZero ? '0rem' : `calc(${r} * 0.3)`} !important;
                                --radius-sm: ${radZero ? '0rem' : `calc(${r} * 0.5)`} !important;
                                --radius-md: ${radZero ? '0rem' : `calc(${r} * 0.75)`} !important;
                                --radius-lg: ${r} !important;
                                --radius-xl: ${radZero ? '0rem' : `calc(${r} * 1.25)`} !important;
                                --radius-2xl: ${radZero ? '0rem' : `calc(${r} * 1.5)`} !important;
                                --radius-3xl: ${radZero ? '0rem' : `calc(${r} * 2)`} !important;
                                --radius-4xl: ${radZero ? '0rem' : `calc(${r} * 2.5)`} !important;
                                --radius-5xl: ${radZero ? '0rem' : `calc(${r} * 3)`} !important;

                                --success: ${semantic.success} !important;
                                --success-foreground: ${semantic.successFg} !important;
                                --warning: ${semantic.warning} !important;
                                --warning-foreground: ${semantic.warningFg} !important;
                                --destructive: ${semantic.destructive} !important;
                                --destructive-foreground: ${semantic.destructiveFg} !important;
                                --info: ${semantic.info} !important;
                                --info-foreground: ${semantic.infoFg} !important;
                                --color-success: ${semantic.success} !important;
                                --color-success-foreground: ${semantic.successFg} !important;
                                --color-warning: ${semantic.warning} !important;
                                --color-warning-foreground: ${semantic.warningFg} !important;
                                --color-destructive: ${semantic.destructive} !important;
                                --color-destructive-foreground: ${semantic.destructiveFg} !important;
                                --color-info: ${semantic.info} !important;
                                --color-info-foreground: ${semantic.infoFg} !important;

                                --chart-1: ${chart.colors[0]} !important;
                                --chart-2: ${chart.colors[1]} !important;
                                --chart-3: ${chart.colors[2]} !important;
                                --chart-4: ${chart.colors[3]} !important;
                                --chart-5: ${chart.colors[4]} !important;
                            }
                            html .layout-sidebar, html body:has(.layout-sidebar) {
                                --vibe-layout-radius: ${radZero ? '0rem' : `min(2rem, calc(${r} * 3))`} !important;
                                --vibe-nav-item-radius: ${radZero ? '0rem' : `min(1rem, calc(${r} * 1.5))`} !important;
                            }
                            html .layout-sidebar-classic, html body:has(.layout-sidebar-classic) {
                                --vibe-layout-radius: ${radZero ? '0rem' : `calc(${r} * 0.75)`} !important;
                            }
                            html .layout-topbar, html body:has(.layout-topbar) {
                                --vibe-layout-radius: ${radZero ? '0rem' : `min(1.25rem, calc(${r} * 1.5))`} !important;
                            }

                            :root:root, html:root:root, html:not(.dark), html.light, .light, .canvas-theme-light {
                                ${buildPaletteBlock(false)}
                            }

                            html.dark:root:root, html.dark, .dark, .canvas-theme-dark {
                                ${buildPaletteBlock(true)}
                            }

                            body {
                                font-family: ${this.selectedFontValue} !important;
                            }
                        `;

                        const modes = [
                            {
                                isDark: false,
                                p: 'html:not(.dark)',
                                surfaceId: this.selectedSurfaceLight,
                                sbStyle: this.sidebarStyleLight,
                                sbFgMode: this.sidebarFgModeLight,
                                sbColors: sb.light,
                                sbBorderMode: this.sidebarBorderModeLight,
                                transparentSb: this.transparentSidebarLight,
                                hdStyle: this.headerStyleLight,
                                hdFgMode: this.headerFgModeLight,
                                hdColors: hd.light,
                                hdBorderMode: this.headerBorderModeLight,
                                hdGlass: this.headerGlassEffectLight,
                                navStyle: this.navStyleLight,
                                navDensity: this.navDensityLight,
                                navIndicator: this.navIndicatorLight,
                            },
                            {
                                isDark: true,
                                p: 'html.dark',
                                surfaceId: this.selectedSurfaceDark,
                                sbStyle: this.sidebarStyleDark,
                                sbFgMode: this.sidebarFgModeDark,
                                sbColors: sb.dark,
                                sbBorderMode: this.sidebarBorderModeDark,
                                transparentSb: this.transparentSidebarDark,
                                hdStyle: this.headerStyleDark,
                                hdFgMode: this.headerFgModeDark,
                                hdColors: hd.dark,
                                hdBorderMode: this.headerBorderModeDark,
                                hdGlass: this.headerGlassEffectDark,
                                navStyle: this.navStyleDark,
                                navDensity: this.navDensityDark,
                                navIndicator: this.navIndicatorDark,
                            },
                        ];

                        for (const m of modes) {
                            const hasCustomSurface = m.surfaceId !== 'zinc';
                            const hasCustomSb = m.sbStyle !== 'default';
                            const hasCustomSbBorder = m.sbBorderMode !== 'default';
                            const contrastingSb = m.isDark ? this.isLight(m.sbColors.bg) : !this.isLight(m.sbColors.bg);

                            if (m.transparentSb) {
                                css += `
                                    ${m.p} aside,
                                    ${m.p} .vibe-sheet-sidebar,
                                    ${m.p} .sidebar,
                                    ${m.p} .layout-sidebar.shell-floating .vibe-sheet-sidebar,
                                    ${m.p} .layout-sidebar-classic .vibe-sheet-sidebar,
                                    ${m.p} body:has(.layout-topbar) .vibe-sheet-fixed.panel-sheet.topbar-menu-sheet,
                                    ${m.p} .topbar-menu-sheet {
                                        background-color: transparent !important;
                                        backdrop-filter: blur(10px) !important;
                                        -webkit-backdrop-filter: blur(10px) !important;
                                    }
                                    ${m.p} .layout-sidebar.shell-inset {
                                        --vibe-shell-bg: transparent !important;
                                        background-color: transparent !important;
                                    }
                                `;
                            } else if (hasCustomSb || hasCustomSurface) {
                                const insetShellBg = hasCustomSb
                                    ? 'var(--sidebar)'
                                    : (m.isDark
                                        ? 'color-mix(in oklab, var(--sidebar) 72%, var(--background))'
                                        : 'color-mix(in oklab, var(--sidebar) 90%, var(--border) 10%)');
                                css += `
                                    ${m.p} .layout-sidebar.shell-inset,
                                    ${m.p} .layout-sidebar.shell-floating {
                                        --vibe-shell-bg: ${insetShellBg} !important;
                                    }
                                `;
                                if (hasCustomSb) {
                                    css += `
                                        ${m.p} .layout-sidebar .vibe-sheet-sidebar,
                                        ${m.p} .layout-sidebar-classic .vibe-sheet-sidebar,
                                        ${m.p} body:has(.layout-topbar) .vibe-sheet-fixed.panel-sheet.topbar-menu-sheet,
                                        ${m.p} .topbar-menu-sheet {
                                            color: var(--sidebar-foreground) !important;
                                        }
                                        ${m.p} .layout-sidebar.shell-floating .vibe-sheet-sidebar,
                                        ${m.p} .layout-sidebar-classic .vibe-sheet-sidebar,
                                        ${m.p} body:has(.layout-topbar) .vibe-sheet-fixed.panel-sheet.topbar-menu-sheet,
                                        ${m.p} .topbar-menu-sheet {
                                            background-color: var(--sidebar) !important;
                                        }
                                    `;
                                }
                            }

                            if (contrastingSb || (hasCustomSb && m.sbFgMode === 'custom')) {
                                css += `
                                    ${m.p} .vibe-sheet-sidebar,
                                    ${m.p} .topbar-menu-sheet {
                                        color: var(--sidebar-foreground) !important;
                                        --foreground: var(--sidebar-foreground) !important;
                                        --muted-foreground: color-mix(in oklab, var(--sidebar-foreground) 72%, transparent) !important;
                                    }
                                    ${m.p} .vibe-sheet-sidebar [role="menu"],
                                    ${m.p} .topbar-menu-sheet [role="menu"] {
                                        color: var(--popover-foreground) !important;
                                        --foreground: var(--popover-foreground) !important;
                                        --muted-foreground: color-mix(in oklab, var(--popover-foreground) 65%, transparent) !important;
                                    }
                                `;
                            }

                            if (hasCustomSbBorder || hasCustomSb) {
                                const sbBorderColor = m.sbBorderMode === 'none' ? 'transparent' : 'var(--sidebar-border)';
                                css += `
                                    ${m.p} .layout-sidebar.shell-inset,
                                    ${m.p} .layout-sidebar.shell-floating {
                                        --vibe-shell-border: ${sbBorderColor} !important;
                                    }
                                    ${m.p} .layout-sidebar.shell-floating .vibe-sheet-sidebar,
                                    ${m.p} .layout-sidebar-classic .vibe-sheet-sidebar,
                                    ${m.p} body:has(.layout-topbar) .vibe-sheet-fixed.panel-sheet.topbar-menu-sheet,
                                    ${m.p} .topbar-menu-sheet {
                                        border-color: ${sbBorderColor} !important;
                                    }
                                `;
                            }

                            const isEffectiveGlass = (m.hdGlass || m.hdStyle === 'glass') && this.glassEffect;
                            const hasCustomHd = m.hdStyle !== 'default';
                            const hasCustomHdBorder = m.hdBorderMode !== 'default';
                            const contrastingHd = m.isDark ? this.isLight(m.hdColors.bg) : !this.isLight(m.hdColors.bg);
                            const glassBg = m.hdStyle === 'glass' ? 'var(--header)' : 'color-mix(in oklab, var(--header) 84%, transparent)';
                            const hdBg = isEffectiveGlass ? glassBg : 'var(--header)';
                            const stickySidebarHdBg = hasCustomHd ? hdBg : 'var(--background)';
                            const stickySidebarBackdrop = (hasCustomHd && isEffectiveGlass) ? 'blur(12px)' : 'none';
                            const hdBorderCss = m.hdBorderMode === 'none' ? '0' : '1px solid var(--header-border)';

                            css += `
                                ${m.p} header,
                                ${m.p} .layout-header,
                                ${m.p} .vibe-header,
                                ${m.p} .layout-topbar .topbar-header {
                                    backdrop-filter: ${isEffectiveGlass ? 'blur(12px)' : 'none'} !important;
                                    -webkit-backdrop-filter: ${isEffectiveGlass ? 'blur(12px)' : 'none'} !important;
                                }
                                ${m.p} .layout-topbar .topbar-header {
                                    --vibe-topbar-header-bg: ${hdBg} !important;
                                    --vibe-topbar-header-blur: ${isEffectiveGlass ? 'blur(12px)' : 'none'} !important;
                                    --vibe-topbar-header-border: ${m.hdBorderMode === 'none' ? 'transparent' : 'var(--header-border)'} !important;
                                    ${hasCustomHdBorder || hasCustomHd ? `border-bottom: ${hdBorderCss} !important;` : ''}
                                }
                                ${m.p} .layout-sidebar .layout-header,
                                ${m.p} .layout-sidebar .sticky-header.is-stuck,
                                ${m.p} .layout-sidebar .sticky-header.is-scrolled {
                                    backdrop-filter: ${stickySidebarBackdrop} !important;
                                    -webkit-backdrop-filter: ${stickySidebarBackdrop} !important;
                                }
                                ${m.p} .layout-sidebar .sticky-header.is-stuck,
                                ${m.p} .layout-sidebar .sticky-header.is-scrolled {
                                    background-color: ${stickySidebarHdBg} !important;
                                    color: ${hasCustomHd ? 'var(--header-foreground)' : 'var(--foreground)'} !important;
                                    ${m.hdBorderMode === 'high' ? 'border-bottom: 1px solid var(--header-border) !important;' : ''}
                                }
                            `;

                            if (isEffectiveGlass || hasCustomHd || hasCustomHdBorder) {
                                css += `
                                    ${m.p} .layout-sidebar-classic .layout-header,
                                    ${m.p} .layout-sidebar-classic header {
                                        ${isEffectiveGlass || hasCustomHd ? `background-color: ${hdBg} !important; color: var(--header-foreground) !important;` : ''}
                                        ${hasCustomHdBorder || hasCustomHd ? `border-bottom: ${hdBorderCss} !important;` : ''}
                                    }
                                `;
                            }

                            if (hasCustomHd || hasCustomHdBorder) {
                                css += `
                                    ${m.p} .layout-sidebar .layout-header {
                                        ${hasCustomHd ? `background-color: ${hdBg} !important; color: var(--header-foreground) !important;` : ''}
                                        ${m.hdBorderMode === 'high' ? 'border-bottom: 1px solid var(--header-border) !important;' : 'border-bottom: 0 !important; box-shadow: none !important;'}
                                    }
                                `;
                            }

                            if (contrastingHd || (hasCustomHd && m.hdFgMode === 'custom')) {
                                css += `
                                    ${m.p} .layout-topbar .topbar-header,
                                    ${hasCustomHd ? `${m.p} .layout-sidebar .layout-header,` : ''}
                                    ${m.p} .layout-sidebar-classic .layout-header {
                                        color: var(--header-foreground) !important;
                                        --foreground: var(--header-foreground) !important;
                                        --muted-foreground: color-mix(in oklab, var(--header-foreground) 72%, transparent) !important;
                                    }
                                    ${m.p} .layout-topbar .topbar-header .topbar-submenu,
                                    ${m.p} .layout-header [role="menu"],
                                    ${m.p} .topbar-header [role="menu"] {
                                        color: var(--popover-foreground) !important;
                                        --foreground: var(--popover-foreground) !important;
                                        --muted-foreground: color-mix(in oklab, var(--popover-foreground) 65%, transparent) !important;
                                    }
                                `;
                            }

                            const hasCustomNav = m.navStyle !== 'harmony';
                            if (hasCustomNav) {
                                css += `
                                    ${!m.navIndicator && m.navStyle !== 'line' ? `
                                        ${m.p} .layout-sidebar-classic .vibe-nav.vibe-nav-indicator .vibe-nav-type-item.vibe-nav-item-active::before,
                                        ${m.p} .layout-sidebar-classic .vibe-nav.vibe-nav-indicator .vibe-nav-group .vibe-nav-group-trigger.vibe-nav-item-active::before {
                                            content: none !important;
                                        }
                                    ` : ''}
                                    ${m.navStyle === 'line' ? `
                                        ${m.p} .layout-topbar .topbar-link[aria-current="page"],
                                        ${m.p} .layout-topbar .topbar-dropdown.is-active > .topbar-subtrigger {
                                            background-color: transparent !important;
                                            box-shadow: none !important;
                                        }
                                    ` : (m.navStyle === 'primary' || m.navStyle === 'custom' ? `
                                        ${m.p} .layout-topbar .topbar-link[aria-current="page"],
                                        ${m.p} .layout-topbar .topbar-dropdown.is-active > .topbar-subtrigger {
                                            box-shadow: none !important;
                                        }
                                    ` : '')}
                                `;
                            }

                            if (m.navDensity === 'compact') {
                                css += `
                                    ${m.p} .vibe-nav .vibe-nav-item,
                                    ${m.p} .vibe-nav .vibe-nav-group .vibe-nav-group-trigger,
                                    ${m.p} .layout-sidebar-classic .vibe-nav .vibe-nav-type-item,
                                    ${m.p} .layout-sidebar-classic .vibe-nav .vibe-nav-group .vibe-nav-group-trigger {
                                        min-height: 2rem !important;
                                        padding-top: 0.35rem !important;
                                        padding-bottom: 0.35rem !important;
                                        font-size: 0.75rem !important;
                                    }
                                    ${m.p} .layout-topbar .topbar-header .topbar-link,
                                    ${m.p} .layout-topbar .topbar-header .topbar-subtrigger {
                                        padding-block: 0.3125rem !important;
                                        padding-inline: 0.625rem !important;
                                        font-size: 0.75rem !important;
                                    }
                                `;
                            } else if (m.navDensity === 'default') {
                                css += `
                                    ${m.p} .layout-sidebar-classic .vibe-nav .vibe-nav-type-item,
                                    ${m.p} .layout-sidebar-classic .vibe-nav .vibe-nav-group .vibe-nav-group-trigger {
                                        min-height: 2.25rem !important;
                                        padding-top: 0.5rem !important;
                                        padding-bottom: 0.5rem !important;
                                        font-size: 0.875rem !important;
                                    }
                                `;
                            } else if (m.navDensity === 'relaxed') {
                                css += `
                                    ${m.p} .vibe-nav .vibe-nav-item,
                                    ${m.p} .vibe-nav .vibe-nav-group .vibe-nav-group-trigger,
                                    ${m.p} .layout-sidebar-classic .vibe-nav .vibe-nav-type-item,
                                    ${m.p} .layout-sidebar-classic .vibe-nav .vibe-nav-group .vibe-nav-group-trigger {
                                        min-height: 2.5rem !important;
                                        padding-top: 0.6rem !important;
                                        padding-bottom: 0.6rem !important;
                                        font-size: 0.875rem !important;
                                    }
                                    ${m.p} .layout-topbar .topbar-header .topbar-link,
                                    ${m.p} .layout-topbar .topbar-header .topbar-subtrigger {
                                        padding-block: 0.5625rem !important;
                                        padding-inline: 0.9375rem !important;
                                        font-size: 0.9375rem !important;
                                    }
                                `;
                            }

                            if (m.navIndicator || m.navStyle === 'line') {
                                css += `
                                    ${m.p} .vibe-nav .vibe-nav-item.vibe-nav-item-active,
                                    ${m.p} .vibe-nav .vibe-nav-group .vibe-nav-group-trigger.vibe-nav-item-active,
                                    ${m.p} .vibe-nav-item.vibe-nav-item-active,
                                    ${m.p} .vibe-sheet-sidebar .vibe-nav-item.vibe-nav-item-active,
                                    ${m.p} .topbar-menu-sheet .vibe-nav-item.vibe-nav-item-active,
                                    ${m.p} .layout-topbar .topbar-header.is-wide .topbar-link[aria-current="page"],
                                    ${m.p} .layout-topbar .topbar-header.is-wide .topbar-dropdown.is-active > .topbar-subtrigger {
                                        position: relative !important;
                                    }
                                    ${m.p} .vibe-nav .vibe-nav-item.vibe-nav-item-active::before,
                                    ${m.p} .vibe-nav .vibe-nav-group .vibe-nav-group-trigger.vibe-nav-item-active::before,
                                    ${m.p} .vibe-nav-item.vibe-nav-item-active::before,
                                    ${m.p} .vibe-sheet-sidebar .vibe-nav-item.vibe-nav-item-active::before,
                                    ${m.p} .topbar-menu-sheet .vibe-nav-item.vibe-nav-item-active::before,
                                    ${m.p} .layout-topbar .topbar-header.is-wide .topbar-submenu .topbar-link[aria-current="page"]::before {
                                        content: "" !important;
                                        position: absolute !important;
                                        left: 0 !important;
                                        top: 0.375rem !important;
                                        bottom: 0.375rem !important;
                                        width: 0.25rem !important;
                                        border-top-right-radius: 0.25rem !important;
                                        border-bottom-right-radius: 0.25rem !important;
                                        background-color: var(--nav-indicator) !important;
                                    }
                                    ${m.p} .layout-topbar .topbar-header.is-wide .topbar-link[aria-current="page"]::after,
                                    ${m.p} .layout-topbar .topbar-header.is-wide .topbar-dropdown.is-active > .topbar-subtrigger::after {
                                        content: "" !important;
                                        position: absolute !important;
                                        inset-inline: 0.5rem !important;
                                        inset-block-end: 0.125rem !important;
                                        block-size: 2px !important;
                                        border-radius: 9999px !important;
                                        background-color: var(--nav-indicator) !important;
                                    }
                                    ${m.p} .layout-topbar .topbar-header.is-wide .topbar-submenu .topbar-link[aria-current="page"]::after {
                                        content: none !important;
                                    }
                                `;
                            }
                        }

                        // Table compact density
                        if (this.tablesView === 'compact') {
                            css += `
                                table td, table th {
                                    padding-top: 0.35rem !important;
                                    padding-bottom: 0.35rem !important;
                                }
                            `;
                        }

                        // Reduced motion (disable spatial keyframes & page transitions without global 0.01ms override)
                        if (this.reduceMotion) {
                            css += `
                                .page-enter,
                                .animate-vibe-fade-up,
                                .animate-vibe-translate-fade-up,
                                .animate-vibe-shake,
                                .animate-vibe-pop,
                                .animate-vibe-bounce,
                                .animate-vibe-pulse,
                                .animate-vibe-wobble,
                                .animate-vibe-dismiss-pop,
                                [class*="animate-vibe-slide-"] {
                                    animation: none !important;
                                    transform: none !important;
                                    translate: none !important;
                                }
                            `;
                        }

                        // Global Glassmorphism toggle
                        if (!this.glassEffect) {
                            css += `
                                [class*="backdrop-blur"],
                                .topbar-header,
                                .layout-header,
                                .vibe-sheet-sidebar,
                                .topbar-menu-sheet {
                                    backdrop-filter: none !important;
                                    -webkit-backdrop-filter: none !important;
                                }
                                .layout-topbar .topbar-header {
                                    --vibe-topbar-header-blur: none !important;
                                    --vibe-topbar-header-bg: var(--header) !important;
                                }
                            `;
                        }

                        return css.replace(/^ {24}/gm, '').trim();
                    },

                    applyTheme(skipSave = false) {
                        // Hapus inline style dari documentElement agar stylesheet berperan sebagai single source of truth
                        const root = document.documentElement;
                        VIBE_THEME_OVERRIDE_PROPS.forEach((prop) => {
                            root.style.removeProperty(`--${prop}`);
                            root.style.removeProperty(`--color-${prop}`);
                        });

                        const css = this.buildThemeCss();

                        syncOverrideStyleElement(styleId, css);
                        this.syncMotionEngine();

                        // Sinkronkan ke ThemeManager agar persisten lintas navigasi
                        if (window.VibeTheme && typeof window.VibeTheme.setCssOverride === 'function') {
                            const overrideTokens = this.collectCurrentTokens();
                            overrideTokens.radius = this.selectedRadius;
                            overrideTokens.fontName = this.selectedFontName;
                            overrideTokens.fontValue = this.selectedFontValue;
                            if (this.storageMode === 'global_only') {
                                delete overrideTokens.mode;
                            }
                            window.VibeTheme.setCssOverride(css, overrideTokens);
                        }

                        if (!skipSave) {
                            this.saveState();
                        }
                    },

                    generateCssText() {
                        return this.buildThemeCss();
                    },

                    copyCssVariables() {
                        const css = this.generateCssText();
                        navigator.clipboard?.writeText(css).then(() => {
                            this.copied = true;
                            this.notify('css_copied', 'Design tokens CSS copied to clipboard!', {}, 'success', this.t('css_copied_title', 'CSS Copied'));
                            setTimeout(() => this.copied = false, 2500);
                        }).catch(() => {
                            this.notify('css_copy_failed', 'Failed to copy CSS tokens.', {}, 'destructive');
                        });
                    },

                    collectCurrentTokens() {
                        const tokens = {
                            mode: this.mode,
                            customHex: this.customHex,
                            highContrast: this.highContrast,
                            sidebarFeature: this.sidebarFeature,
                            selectedSemantic: this.selectedSemantic,
                            selectedChartPreset: this.selectedChartPreset,
                            selectedRadius: this.selectedRadius,
                            selectedFontName: this.selectedFontName,
                            selectedFontValue: this.selectedFontValue,
                            tablesView: this.tablesView,
                            reduceMotion: this.reduceMotion,
                            motionPage: this.motionPage,
                            motionFeel: this.motionFeel,
                            motionPreset: this.motionPreset,
                            themeAnimation: this.themeAnimation,
                            glassEffect: this.glassEffect,
                        };

                        MODE_SCALAR_BASES.forEach((base) => {
                            tokens[base] = this[base];
                            tokens[`${base}Light`] = this[`${base}Light`];
                            tokens[`${base}Dark`] = this[`${base}Dark`];
                        });

                        MODE_COLOR_BASES.forEach((base) => {
                            tokens[base] = this[base];
                            tokens[`${base}Light`] = this[`${base}Light`];
                            tokens[`${base}Dark`] = this[`${base}Dark`];
                        });

                        SEMANTIC_CUSTOM_PROPS.forEach((prop) => {
                            tokens[prop] = this[prop];
                        });

                        return tokens;
                    },

                    saveState() {
                        try {
                            if (this.storageMode === 'local_only' || (this.scope === 'local' && this.storageMode !== 'global_only')) {
                                if (!this.isGlobalLocked || this.storageMode === 'local_only') {
                                    localStorage.setItem(themeKey, JSON.stringify(this.collectCurrentTokens()));
                                }
                            } else if (this.scope === 'global' || this.storageMode === 'global_only') {
                                this.debounceSaveGlobal();
                            }
                        } catch (e) {}
                    },

                    buildGlobalSavePayload() {
                        const tokens = this.collectCurrentTokens();
                        if (this.storageMode === 'global_only') {
                            tokens.mode = window.VIBE_GLOBAL_THEME?.tokens?.mode || 'system';
                        }
                        return {
                            tokens: tokens,
                            css: this.buildThemeCss(),
                            is_locked: !!this.isGlobalLocked,
                            storage_mode: this.storageMode
                        };
                    },

                    debounceSaveGlobal() {
                        if (!this.canManageGlobal) return;
                        if (this._debounceSaveTimer) {
                            clearTimeout(this._debounceSaveTimer);
                            this._debounceSaveTimer = null;
                        }
                        const activeEl = typeof document !== 'undefined' ? document.activeElement : null;
                        const isContinuousInput = !!(
                            activeEl
                            && activeEl.tagName === 'INPUT'
                            && ['text', 'color', 'range', 'search'].includes(activeEl.type)
                        );
                        if (!isContinuousInput) {
                            this.saveGlobalSettings(true);
                            return;
                        }
                        this._debounceSaveTimer = setTimeout(() => {
                            this._debounceSaveTimer = null;
                            this.saveGlobalSettings(true);
                        }, 180);
                    },

                    flushPendingGlobalSave() {
                        if (!this._debounceSaveTimer) return;
                        clearTimeout(this._debounceSaveTimer);
                        this._debounceSaveTimer = null;
                        if (!this.canManageGlobal) return;

                        const payload = this.buildGlobalSavePayload();
                        window.VIBE_GLOBAL_THEME = {
                            ...(window.VIBE_GLOBAL_THEME || {}),
                            storage_mode: this.storageMode,
                            tokens: payload.tokens,
                            css: payload.css,
                            is_locked: payload.is_locked
                        };

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                        try {
                            fetch('/vibe-api/theme/global', {
                                method: 'POST',
                                keepalive: true,
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken || ''
                                },
                                body: JSON.stringify(payload)
                            }).catch(() => {});
                        } catch (e) {}
                    },

                    switchScope(targetScope) {
                        if (this.storageMode !== 'hybrid') {
                            this.scope = this.storageMode === 'global_only' ? 'global' : 'local';
                            return;
                        }
                        if (this.scope === targetScope) return;
                        this.scope = targetScope;

                        if (targetScope === 'global') {
                            const g = window.VIBE_GLOBAL_THEME;
                            if (g && g.tokens) {
                                this.applyParsedTokens(g.tokens);
                                this.isGlobalLocked = !!g.is_locked;
                            }
                        } else {
                            try {
                                const stored = localStorage.getItem(themeKey);
                                if (stored) {
                                    this.applyParsedTokens(JSON.parse(stored));
                                } else if (window.VIBE_GLOBAL_THEME?.tokens) {
                                    this.applyParsedTokens(window.VIBE_GLOBAL_THEME.tokens);
                                }
                            } catch (e) {}
                        }

                        this.updateIsDarkNow();
                        this.syncActiveModeValues();
                        this.syncMotionEngine();
                        this.applyTheme(true);
                    },

                    storageModeLabel(mode = null) {
                        const target = mode || this.storageMode || 'hybrid';
                        const i18nModes = this.storageModesI18n || {};
                        if (i18nModes[target]?.title) {
                            return i18nModes[target].title;
                        }
                        if (target === 'local_only') return 'Local Storage Only';
                        if (target === 'global_only') return 'Global Database Only';
                        return 'Hybrid';
                    },

                    async changeStorageMode(nextMode) {
                        const allowed = ['hybrid', 'local_only', 'global_only'];
                        const previousMode = window.VIBE_THEME_STORAGE_MODE || 'hybrid';
                        if (!allowed.includes(nextMode)) {
                            this.storageMode = previousMode;
                            return;
                        }
                        if (!this.canManageGlobal) {
                            this.storageMode = previousMode;
                            return;
                        }
                        if (nextMode === previousMode && !this.isSavingStorageMode) {
                            return;
                        }

                        if (this._debounceSaveTimer) {
                            clearTimeout(this._debounceSaveTimer);
                            this._debounceSaveTimer = null;
                        }

                        this.isSavingStorageMode = true;

                        try {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                            const response = await fetch('/vibe-api/theme/global/storage-mode', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken || ''
                                },
                                body: JSON.stringify({
                                    storage_mode: nextMode
                                })
                            });

                            const data = await response.json();
                            if (!response.ok || !data.success) {
                                throw new Error(data.message || this.t('storage_mode_save_failed_msg', 'Failed to update storage method.'));
                            }

                            const activeMode = data.storage_mode || nextMode;
                            window.VIBE_THEME_STORAGE_MODE = activeMode;
                            this.storageMode = activeMode;
                            if (data.theme) {
                                window.VIBE_GLOBAL_THEME = data.theme;
                                this.isGlobalLocked = !!data.theme.is_locked;
                                this.globalUpdatedBy = data.theme.updated_by || null;
                                this.globalUpdatedAt = data.theme.updated_at || null;
                            }

                            this.scope = activeMode === 'global_only' ? 'global' : 'local';

                            const preservedLocalMode = window.VibeTheme?.getConfig()?.mode || this.mode;
                            this.resetToDefaultsInternal();

                            if (activeMode === 'global_only') {
                                if (window.VIBE_GLOBAL_THEME?.tokens) {
                                    this.applyParsedTokens(window.VIBE_GLOBAL_THEME.tokens);
                                }
                                if (preservedLocalMode) {
                                    this.mode = preservedLocalMode;
                                }
                            } else {
                                let loaded = false;
                                try {
                                    const stored = localStorage.getItem(themeKey);
                                    if (stored) {
                                        this.applyParsedTokens(JSON.parse(stored));
                                        loaded = true;
                                    }
                                } catch (e) {}
                                if (!loaded && activeMode === 'hybrid' && window.VIBE_GLOBAL_THEME?.tokens) {
                                    this.applyParsedTokens(window.VIBE_GLOBAL_THEME.tokens);
                                }
                            }

                            if (window.VibeTheme?.syncFromStorageMode) {
                                window.VibeTheme.syncFromStorageMode();
                            }

                            const activeThemeMode = window.VibeTheme?.getConfig()?.mode;
                            if (activeThemeMode) {
                                this.mode = activeThemeMode;
                            }

                            this.updateIsDarkNow();
                            this.syncActiveModeValues();
                            this.applyTheme(true);

                            this.notify(
                                'storage_mode_saved_msg',
                                'Storage method updated to :mode.',
                                { mode: this.storageModeLabel(activeMode) },
                                'success',
                                this.t('storage_mode_saved_title', 'Storage Method Updated')
                            );
                        } catch (err) {
                            this.storageMode = previousMode;
                            this.notify(
                                'storage_mode_save_failed_msg',
                                err.message || 'Failed to update storage method.',
                                {},
                                'destructive',
                                this.t('global_save_failed_title', 'Save Failed')
                            );
                        } finally {
                            this.isSavingStorageMode = false;
                        }
                    },

                    async saveGlobalSettings(isAuto = false) {
                        if (this._debounceSaveTimer) {
                            clearTimeout(this._debounceSaveTimer);
                            this._debounceSaveTimer = null;
                        }
                        if (this.isSavingGlobal) {
                            this._pendingGlobalSave = true;
                            return;
                        }
                        this.isSavingGlobal = true;

                        try {
                            const payload = this.buildGlobalSavePayload();
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

                            const response = await fetch('/vibe-api/theme/global', {
                                method: 'POST',
                                keepalive: true,
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken || ''
                                },
                                body: JSON.stringify(payload)
                            });

                            let data = {};
                            try {
                                data = await response.json();
                            } catch (parseErr) {}

                            if (response.ok && data.success) {
                                window.VIBE_GLOBAL_THEME = data.theme;
                                window.VIBE_GLOBAL_THEME_CSS_URL = null;
                                if (data.storage_mode) {
                                    window.VIBE_THEME_STORAGE_MODE = data.storage_mode;
                                    this.storageMode = data.storage_mode;
                                }
                                this.isGlobalLocked = !!data.theme.is_locked;
                                this.globalUpdatedBy = data.theme.updated_by;
                                this.globalUpdatedAt = data.theme.updated_at;

                                if (window.VibeTheme?.setCssOverride) {
                                    const localMode = window.VibeTheme?.getConfig()?.mode;
                                    const overrideTokens = this.storageMode === 'global_only' && localMode
                                        ? { ...payload.tokens, mode: localMode }
                                        : { ...payload.tokens };
                                    window.VibeTheme.setCssOverride(payload.css, overrideTokens);
                                }

                                if (!isAuto) {
                                    this.notify('global_saved_msg', 'Global appearance has been saved to database & cache for all users.', {}, 'success', this.t('global_saved_title', 'Global Appearance Saved'));
                                }
                            } else {
                                const errMsg = data?.message || (response.status === 419
                                    ? 'Session expired (CSRF mismatch). Please reload the page.'
                                    : `HTTP ${response.status}`);
                                throw new Error(errMsg);
                            }
                        } catch (err) {
                            if (err?.name !== 'AbortError') {
                                console.error('[VibeUI] Failed to save global theme:', err);
                                this.notify('global_save_failed_msg', err.message || 'An error occurred while saving the global theme.', {}, 'destructive', this.t('global_save_failed_title', 'Save Failed'));
                            }
                        } finally {
                            this.isSavingGlobal = false;
                            if (this._pendingGlobalSave) {
                                this._pendingGlobalSave = false;
                                this.saveGlobalSettings(true);
                            }
                        }
                    },

                    async resetGlobalSettings() {
                        if (this._debounceSaveTimer) {
                            clearTimeout(this._debounceSaveTimer);
                            this._debounceSaveTimer = null;
                        }
                        this._pendingGlobalSave = false;
                        if (this.isResettingGlobal) return;
                        this.isResettingGlobal = true;

                        try {
                            const preservedLocalMode = this.storageMode === 'global_only'
                                ? (window.VibeTheme?.getConfig()?.mode || this.mode)
                                : null;
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                            const response = await fetch('/vibe-api/theme/global/reset', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken || ''
                                }
                            });

                            const data = await response.json();
                            if (response.ok && data.success) {
                                window.VIBE_GLOBAL_THEME_CSS_URL = null;
                                window.VIBE_GLOBAL_THEME = {
                                    storage_mode: this.storageMode,
                                    tokens: null,
                                    css: null,
                                    is_locked: false,
                                    updated_by: null,
                                    updated_at: null
                                };
                                this.isGlobalLocked = false;
                                this.globalUpdatedBy = null;
                                this.globalUpdatedAt = null;

                                this.resetToDefaultsInternal();
                                if (preservedLocalMode) {
                                    this.mode = preservedLocalMode;
                                }
                                this.updateIsDarkNow();
                                this.syncActiveModeValues();
                                this.applyTheme(true);

                                this.notify('global_reset_msg', 'Global appearance has been reset to system defaults.', {}, 'success', this.t('global_reset_title', 'Global Appearance Reset'));
                            } else {
                                throw new Error(data.message || this.t('global_reset_failed_msg', 'Failed to reset global theme.'));
                            }
                        } catch (err) {
                            this.notify('global_reset_failed_msg', err.message || 'An error occurred while resetting the global theme.', {}, 'destructive', this.t('global_reset_failed_title', 'Reset Failed'));
                        } finally {
                            this.isResettingGlobal = false;
                        }
                    },

                    resetLocalOverrides() {
                        try {
                            localStorage.removeItem(themeKey);
                        } catch (e) {}

                        if (this.storageMode !== 'local_only' && window.VIBE_GLOBAL_THEME?.tokens) {
                            this.applyParsedTokens(window.VIBE_GLOBAL_THEME.tokens);
                        } else {
                            this.resetToDefaultsInternal();
                        }

                        this.updateIsDarkNow();
                        this.syncActiveModeValues();
                        this.syncMotionEngine();
                        this.applyTheme(true);
                        this.notify('local_reset_msg', 'Local preferences reset to global theme defaults.', {}, 'success', this.t('local_reset_title', 'Preferences Reset'));
                    },

                    t(key, fallback, replacements = {}) {
                        let msg = (this.i18n && this.i18n[key]) ? this.i18n[key] : fallback;
                        for (const [k, v] of Object.entries(replacements)) {
                            msg = msg.replace(`:${k}`, v);
                        }
                        return msg;
                    },

                    notify(keyOrText, fallback = '', replacements = {}, type = 'info', title = null) {
                        if (this.isReadOnlyGlobal && !['css_copied', 'css_copied_title', 'css_copy_failed', 'auto_contrast_title', 'read_only_preview', 'theme_mode'].includes(keyOrText)) {
                            const now = Date.now();
                            if (now - (this._lastReadOnlyToastAt || 0) < 3000) return;
                            this._lastReadOnlyToastAt = now;
                            keyOrText = 'read_only_preview';
                            fallback = 'Preview only (not saved). Sign in to save global theme changes.';
                            replacements = {};
                            type = 'warning';
                            title = this.t('read_only_banner_title', 'Global theme is enforced (Read-only)');
                        }
                        if (window.vibeToast) {
                            let text = keyOrText;
                            if (this.i18n && this.i18n[keyOrText]) {
                                text = this.i18n[keyOrText];
                                for (const [k, v] of Object.entries(replacements)) {
                                    text = text.replace(`:${k}`, v);
                                }
                            } else if (fallback) {
                                text = fallback;
                                for (const [k, v] of Object.entries(replacements)) {
                                    text = text.replace(`:${k}`, v);
                                }
                            }
                            const resolvedTitle = title || (this.i18n?.toast_title || 'Appearance & Tokens');
                            window.vibeToast(text, { type: type || 'info', title: resolvedTitle });
                        }
                    },

                    // Compatibility methods for index.blade.php
                    selectPreset(key) {
                        this.selectedPreset = key;
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomHex(hex) {
                        this.selectedPreset = 'custom';
                        this.customHex = hex;
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    isLightColor(hex) {
                        if (!hex) return true;
                        let c = hex.replace('#', '');
                        if (c.length === 3) c = c[0] + c[0] + c[1] + c[1] + c[2] + c[2];
                        if (c.length < 6) return true;
                        const r = parseInt(c.substring(0, 2), 16) || 0;
                        const g = parseInt(c.substring(2, 4), 16) || 0;
                        const b = parseInt(c.substring(4, 6), 16) || 0;
                        return ((r * 299) + (g * 587) + (b * 114)) / 1000 > 128;
                    },

                    getActiveColorName() {
                        if (this.selectedPreset === 'custom') return this.customHex;
                        return this.presets[this.selectedPreset]?.name || 'Zinc';
                    },

                    getActiveColors() {
                        if (this.selectedPreset === 'custom') {
                            return {
                                light: this.customHex,
                                lightFg: '#ffffff',
                                dark: this.customHex,
                                darkFg: '#ffffff'
                            };
                        }
                        return this.presets[this.selectedPreset] || this.presets.zinc;
                    },

                    getActivePrimaryColor() {
                        if (this.selectedPreset === 'custom') return this.customHex;
                        return this.presets[this.selectedPreset]?.color || '#0a0b0a';
                    },

                    getActivePrimaryFg() {
                        if (this.selectedPreset === 'custom') {
                            return this.isLightColor(this.customHex) ? '#0a0b0a' : '#ffffff';
                        }
                        const p = this.presets[this.selectedPreset] || this.presets.zinc;
                        return (this.mode === 'dark') ? p.darkFg : p.lightFg;
                    },

                    getActiveSidebarName() {
                        if (this.selectedSidebarPreset === 'custom') return this.customSidebarBg;
                        return this.sidebarPresets[this.selectedSidebarPreset]?.name || 'Default';
                    },

                    getActiveHeaderName() {
                        if (this.selectedHeaderPreset === 'custom') return this.customHeaderBg;
                        return this.headerPresets[this.selectedHeaderPreset]?.name || 'Default';
                    },

                    getSidebarColors() {
                        if (this.selectedSidebarPreset === 'custom') {
                            const isLight = this.isLightColor(this.customSidebarBg);
                            const autoFg = isLight ? '#0a0b0a' : '#f9fafa';
                            const autoBorder = isLight ? '#e5e6e5' : '#262726';
                            const autoAccent = isLight ? '#f4f5f5' : '#1e1f1e';
                            const fg = this.customSidebarFg || autoFg;
                            const border = this.customSidebarBorder || autoBorder;
                            return {
                                light: {
                                    bg: this.customSidebarBg,
                                    fg: fg,
                                    border: border,
                                    accent: autoAccent,
                                    accentFg: fg
                                },
                                dark: {
                                    bg: this.customSidebarBg,
                                    fg: fg,
                                    border: border,
                                    accent: autoAccent,
                                    accentFg: fg
                                }
                            };
                        }
                        return this.sidebarPresets[this.selectedSidebarPreset] || this.sidebarPresets.default;
                    },

                    getActiveSidebarBg() {
                        const s = this.getSidebarColors();
                        return (this.mode === 'dark') ? s.dark.bg : s.light.bg;
                    },

                    getActiveSidebarFg() {
                        const s = this.getSidebarColors();
                        return (this.mode === 'dark') ? s.dark.fg : s.light.fg;
                    },

                    getActiveSidebarBorder() {
                        const s = this.getSidebarColors();
                        return (this.mode === 'dark') ? s.dark.border : s.light.border;
                    },

                    getHeaderColors() {
                        if (this.selectedHeaderPreset === 'custom') {
                            const isLight = this.isLightColor(this.customHeaderBg);
                            const autoFg = isLight ? '#0a0b0a' : '#f9fafa';
                            const autoBorder = isLight ? '#e5e6e5' : '#262726';
                            const autoAccent = isLight ? '#f4f5f5' : '#1e1f1e';
                            const fg = this.customHeaderFg || autoFg;
                            const border = this.customHeaderBorder || autoBorder;
                            return {
                                light: {
                                    bg: this.customHeaderBg,
                                    fg: fg,
                                    border: border,
                                    accent: autoAccent,
                                    accentFg: fg
                                },
                                dark: {
                                    bg: this.customHeaderBg,
                                    fg: fg,
                                    border: border,
                                    accent: autoAccent,
                                    accentFg: fg
                                }
                            };
                        }
                        return this.headerPresets[this.selectedHeaderPreset] || this.headerPresets.default;
                    },

                    getActiveHeaderBg() {
                        const h = this.getHeaderColors();
                        return (this.mode === 'dark') ? h.dark.bg : h.light.bg;
                    },

                    getActiveHeaderFg() {
                        const h = this.getHeaderColors();
                        return (this.mode === 'dark') ? h.dark.fg : h.light.fg;
                    },

                    getActiveHeaderBorder() {
                        const h = this.getHeaderColors();
                        return (this.mode === 'dark') ? h.dark.border : h.light.border;
                    },

                    selectSidebarPreset(key) {
                        this.selectedSidebarPreset = key;
                        if (key !== 'custom') {
                            const preset = this.sidebarPresets[key];
                            const active = this.mode === 'dark' ? preset.dark : preset.light;
                            this.customSidebarBg = active.bg;
                            this.customSidebarFg = active.fg;
                            this.customSidebarBorder = active.border;
                        }
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomSidebarBg(val) {
                        this.selectedSidebarPreset = 'custom';
                        this.customSidebarBg = val;
                        const isLight = this.isLightColor(val);
                        this.customSidebarFg = isLight ? '#0a0b0a' : '#f9fafa';
                        this.customSidebarBorder = isLight ? '#e5e6e5' : '#262726';
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomSidebarFg(val) {
                        this.selectedSidebarPreset = 'custom';
                        this.customSidebarFg = val;
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomSidebarBorder(val) {
                        this.selectedSidebarPreset = 'custom';
                        this.customSidebarBorder = val;
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    autoAdjustSidebarColors() {
                        const isLight = this.isLightColor(this.customSidebarBg);
                        this.customSidebarFg = isLight ? '#0a0b0a' : '#f9fafa';
                        this.customSidebarBorder = isLight ? '#e5e6e5' : '#262726';
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                        this.notify('sidebar_contrast', 'Sidebar color contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    selectHeaderPreset(key) {
                        this.selectedHeaderPreset = key;
                        if (key !== 'custom') {
                            const preset = this.headerPresets[key];
                            const active = this.mode === 'dark' ? preset.dark : preset.light;
                            this.customHeaderBg = active.bg;
                            this.customHeaderFg = active.fg;
                            this.customHeaderBorder = active.border;
                        }
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomHeaderBg(val) {
                        this.selectedHeaderPreset = 'custom';
                        this.customHeaderBg = val;
                        const isLight = this.isLightColor(val);
                        this.customHeaderFg = isLight ? '#0a0b0a' : '#f9fafa';
                        this.customHeaderBorder = isLight ? '#e5e6e5' : '#262726';
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomHeaderFg(val) {
                        this.selectedHeaderPreset = 'custom';
                        this.customHeaderFg = val;
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    applyCustomHeaderBorder(val) {
                        this.selectedHeaderPreset = 'custom';
                        this.customHeaderBorder = val;
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                    },

                    autoAdjustHeaderColors() {
                        const isLight = this.isLightColor(this.customHeaderBg);
                        this.customHeaderFg = isLight ? '#0a0b0a' : '#f9fafa';
                        this.customHeaderBorder = isLight ? '#e5e6e5' : '#262726';
                        this.updateGeneratedCss();
                        this.injectOverrideCss();
                        this.notify('header_contrast', 'Header color contrast automatically adjusted.', {}, 'info', this.t('auto_contrast_title', 'Auto Contrast'));
                    },

                    updateGeneratedCss() {
                        this.generatedCss = this.buildThemeCss();
                    },

                    injectOverrideCss() {
                        if (window.VibeTheme?.applyComponentThemes) {
                            window.VibeTheme.applyComponentThemes({
                                css: this.generatedCss
                            });
                        } else {
                            syncOverrideStyleElement(styleId, this.generatedCss);
                        }
                    },

                    copyCss() {
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(this.generatedCss).then(() => {
                                this.copied = true;
                                this.notify('css_copied', 'Design tokens CSS copied to clipboard!', {}, 'success', this.t('css_copied_title', 'CSS Copied'));
                                setTimeout(() => {
                                    this.copied = false;
                                }, 2500);
                            });
                        }
                    },

                    savePreferences() {
                        const extraData = {
                            mode: this.mode,
                            preset: this.selectedPreset,
                            customHex: this.customHex,
                            radius: this.selectedRadius,
                            fontName: this.selectedFontName,
                            fontValue: this.selectedFontValue,
                            sidebarPreset: this.selectedSidebarPreset,
                            customSidebarBg: this.customSidebarBg,
                            customSidebarFg: this.customSidebarFg,
                            customSidebarBorder: this.customSidebarBorder,
                            headerPreset: this.selectedHeaderPreset,
                            customHeaderBg: this.customHeaderBg,
                            customHeaderFg: this.customHeaderFg,
                            customHeaderBorder: this.customHeaderBorder,
                        };

                        if (window.VibeTheme?.setCssOverride) {
                            window.VibeTheme.setCssOverride(this.generatedCss, extraData);
                        } else {
                            let currentConfig = {};
                            try {
                                const stored = localStorage.getItem(themeKey);
                                if (stored) currentConfig = JSON.parse(stored);
                            } catch (e) {}

                            Object.assign(currentConfig, extraData);
                            currentConfig.css = this.generatedCss;
                            localStorage.setItem(themeKey, JSON.stringify(currentConfig));
                        }

                        try {
                            localStorage.removeItem(prefix + '-app-css-overrides');
                        } catch (e) {}

                        this.notify('theme_saved', 'Theme preferences saved successfully.', {}, 'success', this.t('theme_saved_title', 'Theme Saved'));
                    },
};
            }

if (typeof window !== 'undefined') {
    window.appearanceController = appearanceController;
    if (window.Alpine) {
        window.Alpine.data('appearanceController', appearanceController);
    } else {
        document.addEventListener('alpine:init', () => {
            window.Alpine.data('appearanceController', appearanceController);
        });
    }
}
