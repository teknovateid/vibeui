(function () {
    'use strict';

    var config = {};
    try {
        var configEl = document.getElementById('vibe-config');
        if (configEl && configEl.textContent) {
            config = JSON.parse(configEl.textContent) || {};
        }
    } catch (e) {}

    var prefix = (typeof config.prefix === 'string' && config.prefix) ? config.prefix : 'vibe';
    window.VIBE_PREFIX = prefix;
    window.VIBE_GLOBAL_THEME = config.globalTheme !== undefined ? config.globalTheme : null;
    window.VIBE_GLOBAL_THEME_CSS_URL = config.globalOverrideCssUrl || null;
    window.VIBE_THEME_STORAGE_MODE = config.storageMode || 'hybrid';
    window.VIBE_CAN_MANAGE_THEME = !!config.canManageTheme;
    window.VIBE_HISTORY_CONFIG = config.historyConfig || {};
    window.VIBE_CONFIRM_URL = config.confirmUrl || '/confirm-password';
    window.VIBE_IDLE_LOCK_URL = config.idleLockUrl || '/confirm-password/idle-lock';
    window.VIBE_KEEP_ALIVE_URL = config.keepAliveUrl || '/keep-alive';

    var root = document.documentElement;
    root.classList.add('vibe-preload');

    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    function applyOverrideCss(overrideId, css) {
        var existing = document.getElementById(overrideId);
        if (css) {
            if (!existing || existing.tagName !== 'STYLE') {
                var styleEl = document.createElement('style');
                styleEl.id = overrideId;
                styleEl.setAttribute('data-navigate-once', 'true');
                styleEl.textContent = css;
                if (existing) {
                    existing.replaceWith(styleEl);
                } else {
                    document.head.appendChild(styleEl);
                }
                return;
            }
            if (existing.textContent !== css) {
                existing.textContent = css;
            }
            return;
        }
        if (existing) {
            if (existing.tagName === 'STYLE') {
                existing.textContent = '';
            } else {
                existing.remove();
            }
        }
    }

    function compileLocalFallbackCss(parsed) {
        var presets = {
            zinc: { light: '#0a0b0a', lightFg: '#f9fafa', dark: '#f9fafa', darkFg: '#0a0b0a' },
            indigo: { light: '#4f46e5', lightFg: '#ffffff', dark: '#818cf8', darkFg: '#0a0b0a' },
            violet: { light: '#7c3aed', lightFg: '#ffffff', dark: '#a78bfa', darkFg: '#0a0b0a' },
            blue: { light: '#2563eb', lightFg: '#ffffff', dark: '#38bdf8', darkFg: '#0a0b0a' },
            emerald: { light: '#059669', lightFg: '#ffffff', dark: '#34d399', darkFg: '#0a0b0a' },
            rose: { light: '#e11d48', lightFg: '#ffffff', dark: '#fb7185', darkFg: '#0a0b0a' },
            amber: { light: '#d97706', lightFg: '#ffffff', dark: '#fbbf24', darkFg: '#0a0b0a' },
            cyan: { light: '#0891b2', lightFg: '#ffffff', dark: '#22d3ee', darkFg: '#0a0b0a' }
        };

        var vibePickFg = function (hex) {
            var c = (hex || '').replace('#', '');
            if (c.length === 3) c = c[0] + c[0] + c[1] + c[1] + c[2] + c[2];
            if (c.length !== 6) return '#ffffff';
            var lin = function (v) {
                var s = v / 255;
                return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
            };
            var lum = 0.2126 * lin(parseInt(c.substr(0, 2), 16))
                + 0.7152 * lin(parseInt(c.substr(2, 2), 16))
                + 0.0722 * lin(parseInt(c.substr(4, 2), 16));
            return lum > 0.17913 ? '#09090b' : '#ffffff';
        };

        var preset = presets[parsed.preset] || presets.zinc;
        var lightP = parsed.customHex || preset.light;
        var darkP = parsed.customHex || preset.dark;
        var lightFg = (parsed.primaryFgModeLight === 'custom' && parsed.primaryCustomFgLight)
            ? parsed.primaryCustomFgLight
            : (parsed.customHex ? vibePickFg(lightP) : preset.lightFg);
        var darkFg = (parsed.primaryFgModeDark === 'custom' && parsed.primaryCustomFgDark)
            ? parsed.primaryCustomFgDark
            : (parsed.customHex ? vibePickFg(darkP) : preset.darkFg);

        var rad = parsed.radius || '0.5rem';
        var font = parsed.fontValue || "'Figtree', ui-sans-serif, system-ui, sans-serif";
        var lightFgExtra = '';
        var darkFgExtra = '';

        if (parsed.selectedSurfaceLight === 'custom' || parsed.selectedSurface === 'custom') {
            if (parsed.surfaceCustomBgLight) lightFgExtra += '--background:' + parsed.surfaceCustomBgLight + ' !important;--color-background:' + parsed.surfaceCustomBgLight + ' !important;';
            if (parsed.surfaceCustomFgLight) lightFgExtra += '--foreground:' + parsed.surfaceCustomFgLight + ' !important;--color-foreground:' + parsed.surfaceCustomFgLight + ' !important;';
            if (parsed.surfaceCustomCardLight) lightFgExtra += '--card:' + parsed.surfaceCustomCardLight + ' !important;--color-card:' + parsed.surfaceCustomCardLight + ' !important;';
            if (parsed.surfaceCustomCardFgLight) lightFgExtra += '--card-foreground:' + parsed.surfaceCustomCardFgLight + ' !important;--color-card-foreground:' + parsed.surfaceCustomCardFgLight + ' !important;';
            if (parsed.surfaceCustomMutedFgLight) lightFgExtra += '--muted-foreground:' + parsed.surfaceCustomMutedFgLight + ' !important;--color-muted-foreground:' + parsed.surfaceCustomMutedFgLight + ' !important;';
        }
        if (parsed.selectedSurfaceDark === 'custom' || parsed.selectedSurface === 'custom') {
            if (parsed.surfaceCustomBgDark) darkFgExtra += '--background:' + parsed.surfaceCustomBgDark + ' !important;--color-background:' + parsed.surfaceCustomBgDark + ' !important;';
            if (parsed.surfaceCustomFgDark) darkFgExtra += '--foreground:' + parsed.surfaceCustomFgDark + ' !important;--color-foreground:' + parsed.surfaceCustomFgDark + ' !important;';
            if (parsed.surfaceCustomCardDark) darkFgExtra += '--card:' + parsed.surfaceCustomCardDark + ' !important;--color-card:' + parsed.surfaceCustomCardDark + ' !important;';
            if (parsed.surfaceCustomCardFgDark) darkFgExtra += '--card-foreground:' + parsed.surfaceCustomCardFgDark + ' !important;--color-card-foreground:' + parsed.surfaceCustomCardFgDark + ' !important;';
            if (parsed.surfaceCustomMutedFgDark) darkFgExtra += '--muted-foreground:' + parsed.surfaceCustomMutedFgDark + ' !important;--color-muted-foreground:' + parsed.surfaceCustomMutedFgDark + ' !important;';
        }

        var radRules = rad === '0rem'
            ? '--radius:0rem !important;--radius-xs:0rem !important;--radius-sm:0rem !important;--radius-md:0rem !important;--radius-lg:0rem !important;--radius-xl:0rem !important;--radius-2xl:0rem !important;--radius-3xl:0rem !important;--radius-4xl:0rem !important;--radius-5xl:0rem !important;'
            : '--radius:' + rad + ' !important;--radius-xs:calc(' + rad + '*0.3) !important;--radius-sm:calc(' + rad + '*0.5) !important;--radius-md:calc(' + rad + '*0.75) !important;--radius-lg:' + rad + ' !important;--radius-xl:calc(' + rad + '*1.25) !important;--radius-2xl:calc(' + rad + '*1.5) !important;--radius-3xl:calc(' + rad + '*2) !important;--radius-4xl:calc(' + rad + '*2.5) !important;--radius-5xl:calc(' + rad + '*3) !important;';

        var layoutRadCss = rad === '0rem'
            ? 'html .layout-sidebar,html body:has(.layout-sidebar){--vibe-layout-radius:0rem !important;--vibe-nav-item-radius:0rem !important;}html .layout-sidebar-classic,html body:has(.layout-sidebar-classic){--vibe-layout-radius:0rem !important;}html .layout-topbar,html body:has(.layout-topbar){--vibe-layout-radius:0rem !important;}'
            : 'html .layout-sidebar,html body:has(.layout-sidebar){--vibe-layout-radius:min(2rem,calc(' + rad + '*3)) !important;--vibe-nav-item-radius:min(1rem,calc(' + rad + '*1.5)) !important;}html .layout-sidebar-classic,html body:has(.layout-sidebar-classic){--vibe-layout-radius:calc(' + rad + '*0.75) !important;}html .layout-topbar,html body:has(.layout-topbar){--vibe-layout-radius:min(1.25rem,calc(' + rad + '*1.5)) !important;}';

        return ':root:root,html:root:root,html.light:root,html:not(#__vibe_shield__):root{--primary:' + lightP + ' !important;--primary-foreground:' + lightFg + ' !important;--color-primary-foreground:' + lightFg + ' !important;--ring:' + lightP + ' !important;--font-sans:' + font + ' !important;font-family:' + font + ' !important;' + lightFgExtra + radRules + '}'
            + 'html.dark:root:root,html.dark:not(#__vibe_shield__):root{--primary:' + darkP + ' !important;--primary-foreground:' + darkFg + ' !important;--color-primary-foreground:' + darkFg + ' !important;--ring:' + darkP + ' !important;--font-sans:' + font + ' !important;font-family:' + font + ' !important;' + darkFgExtra + radRules + '}'
            + 'body{font-family:' + font + ' !important;}' + layoutRadCss;
    }

    try {
        var themeKey = prefix + '-theme';
        var mode = window.VIBE_THEME_STORAGE_MODE || 'hybrid';
        var g = window.VIBE_GLOBAL_THEME;
        var isLocked = !!(g && g.is_locked);
        var allowLocalMode = (mode === 'global_only') || !isLocked;
        var allowLocalTokens = (mode === 'local_only') || (mode === 'hybrid' && !isLocked);
        var storedRaw = null;

        if (allowLocalMode) {
            try {
                storedRaw = localStorage.getItem(themeKey);
            } catch (e) {}
        }

        var isDark = false;
        var metaScheme = 'light dark';
        var parsed = null;
        var prefersDark = function () {
            return !!(window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
        };

        if (storedRaw) {
            if (storedRaw === 'dark') {
                isDark = true;
                metaScheme = 'dark';
            } else if (storedRaw === 'system') {
                isDark = prefersDark();
            } else if (storedRaw === 'light') {
                isDark = false;
                metaScheme = 'light';
            } else {
                try {
                    parsed = JSON.parse(storedRaw);
                    if (parsed && parsed.mode === 'dark') {
                        isDark = true;
                        metaScheme = 'dark';
                    } else if (parsed && parsed.mode === 'light') {
                        isDark = false;
                        metaScheme = 'light';
                    } else {
                        isDark = prefersDark();
                    }
                } catch (e) {}
            }
        } else if (mode !== 'local_only' && g && g.tokens && g.tokens.mode) {
            if (g.tokens.mode === 'dark') {
                isDark = true;
                metaScheme = 'dark';
            } else if (g.tokens.mode === 'light') {
                isDark = false;
                metaScheme = 'light';
            } else {
                isDark = prefersDark();
            }
        } else {
            try {
                var csFallback = localStorage.getItem('color-scheme');
                if (csFallback === 'dark') {
                    isDark = true;
                    metaScheme = 'dark';
                } else if (csFallback === 'light') {
                    isDark = false;
                    metaScheme = 'light';
                } else {
                    isDark = prefersDark();
                }
            } catch (e) {
                isDark = prefersDark();
            }
        }

        var csMeta = document.querySelector('meta[name="color-scheme"]');
        if (csMeta) csMeta.content = metaScheme;

        root.classList.toggle('dark', isDark);
        root.classList.toggle('light', !isDark);

        try {
            document.cookie = prefix + '_theme=' + (isDark ? 'dark' : 'light') + '; path=/; max-age=31536000; SameSite=Lax';
        } catch (e) {}

        // Apply client theme overrides only when local overrides supersede server CSS
        var activeCss = null;
        if (allowLocalTokens && parsed && parsed.css) {
            activeCss = parsed.css;
        } else if (mode !== 'local_only' && g && g.css) {
            activeCss = g.css;
        } else if (allowLocalTokens && parsed && (parsed.preset || parsed.customHex)) {
            activeCss = compileLocalFallbackCss(parsed);
        }

        var overrideId = prefix + '-theme-override';
        if (activeCss) {
            applyOverrideCss(overrideId, activeCss);
        } else if (mode === 'local_only') {
            var staleLink = document.getElementById(overrideId);
            if (staleLink && staleLink.hasAttribute('data-vibe-global-override')) {
                staleLink.remove();
            }
        }

        var activeMotionTokens = null;
        if (allowLocalTokens) {
            try {
                var rawTokens = localStorage.getItem(prefix + '-theme-tokens');
                if (rawTokens) activeMotionTokens = JSON.parse(rawTokens);
            } catch (e) {}
        }
        if (!activeMotionTokens && mode !== 'local_only' && g && g.tokens) {
            activeMotionTokens = g.tokens;
        }
        if (activeMotionTokens && typeof activeMotionTokens === 'object') {
            root.classList.toggle('vibe-reduce-motion', !!activeMotionTokens.reduceMotion);
            root.classList.toggle('vibe-no-page-motion', activeMotionTokens.motionPage === false);
        }

        if ('onpagereveal' in window && !window.__vibePageRevealBound) {
            window.__vibePageRevealBound = true;
            window.addEventListener('pagereveal', function (event) {
                if (!event || !event.viewTransition) return;
                var navType = window.navigation && window.navigation.activation
                    ? window.navigation.activation.navigationType
                    : null;
                if (!navType && typeof performance !== 'undefined' && performance.getEntriesByType) {
                    var navEntries = performance.getEntriesByType('navigation');
                    navType = navEntries && navEntries[0] ? navEntries[0].type : null;
                }
                if (navType === 'reload') {
                    event.viewTransition.skipTransition();
                }
            });
        }

        var prefersReducedMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
        if (!prefersReducedMotion && !root.classList.contains('vibe-reduce-motion') && !root.classList.contains('vibe-no-page-motion')) {
            root.classList.add('vibe-page-pending');
            setTimeout(function () {
                root.classList.remove('vibe-page-pending');
            }, 900);
        }

        // Prevent Alpine / Livewire wire:navigate from stripping the active theme class
        if (!window.__vibe_remove_attr_patched__) {
            window.__vibe_remove_attr_patched__ = true;
            var origRemoveAttr = Element.prototype.removeAttribute;
            Element.prototype.removeAttribute = function (attr) {
                if (this === document.documentElement && attr === 'class') {
                    var keepDark = document.documentElement.classList.contains('dark');
                    var keepLight = document.documentElement.classList.contains('light');
                    if (keepDark || keepLight) {
                        this.className = keepDark ? 'dark' : 'light';
                        return;
                    }
                }
                return origRemoveAttr.apply(this, arguments);
            };
        }
    } catch (e) {}

    // Scroll Anti-FOUC (Instant Micro-Shielding) & Preload Transition Cleanup
    try {
        var mainKey = prefix + '-scroll-' + window.location.pathname;
        var sideKey = prefix + '-scroll-sidebar-menu-body';
        var ms = parseInt(sessionStorage.getItem(mainKey) || '0', 10);
        var ss = parseInt(sessionStorage.getItem(sideKey) || '0', 10);

        if (ms > 0) root.classList.add('vibe-restoring-main');
        if (ss > 0) root.classList.add('vibe-restoring-side');

        var unshieldMain = function () {
            root.classList.remove('vibe-restoring-main');
        };
        var unshieldSide = function () {
            root.classList.remove('vibe-restoring-side');
        };

        var scrollSel = (typeof CSS !== 'undefined' && CSS.escape) ? CSS.escape('vibe:scroll') : null;
        var enforceScroll = function () {
            if (ms > 0) {
                var main = document.getElementById('docs-main-scroll')
                    || document.querySelector('.scroll-main' + (scrollSel ? ', [' + scrollSel + '="main"]' : ''));
                if (main) {
                    main.scrollTop = ms;
                    if (main.scrollTop >= ms - 15) unshieldMain();
                }
            }
            if (ss > 0) {
                var side = document.getElementById('sidebar-menu-body')
                    || document.querySelector('.scroll-sidebar' + (scrollSel ? ', [' + scrollSel + '="sidebar"]' : ''));
                if (side) {
                    side.scrollTop = ss;
                    if (side.scrollTop >= ss - 15) unshieldSide();
                }
            }
            var others = document.querySelectorAll('.vibe-scroll' + (scrollSel ? ', [' + scrollSel + ']' : ''));
            for (var i = 0; i < others.length; i++) {
                var id = others[i].getAttribute('vibe:scroll');
                if (id) {
                    var val = parseInt(sessionStorage.getItem(prefix + '-scroll-' + id) || '0', 10);
                    if (val > 0 && others[i].scrollTop < val) others[i].scrollTop = val;
                }
            }
        };

        var obs = ('MutationObserver' in window) ? new MutationObserver(enforceScroll) : null;
        if (obs) {
            obs.observe(root, { childList: true, subtree: true });
        }

        var cleanup = function () {
            enforceScroll();
            if (obs) obs.disconnect();
            unshieldMain();
            unshieldSide();
            root.classList.remove('vibe-preload');
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', cleanup, { once: true });
        } else {
            setTimeout(cleanup, 0);
        }
        document.addEventListener('livewire:navigated', cleanup);
        setTimeout(cleanup, 80);
    } catch (e) {
        root.classList.remove('vibe-preload');
    }
})();
