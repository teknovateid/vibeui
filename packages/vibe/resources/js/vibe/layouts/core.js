/**
 * Vibe UI - Shared Layout Runtime & Alpine Shell Controller
 * Centralizes layout root attribute syncing, theme toggles,
 * mobile backdrop tracking, keyboard shortcuts, and sticky scroll-state observers.
 */

const ROOT_STATE_CLASS_PREFIXES = ['layout-', 'layout-group-', 'panel-', 'shell-', 'sidebar-state-'];

const getRootShell = () => document.body?.querySelector('.layout-root, .layout-sidebar, .layout-sidebar-classic, .layout-topbar, .layout-auth-card, .layout-auth-simple, .layout-auth-split') ?? null;

const extractLayoutClass = (el) => Array.from(el?.classList || []).find((cls) => cls.startsWith('layout-') && !cls.startsWith('layout-group-') && cls !== 'layout-root' && cls !== 'layout-header') || '';

const getSheetStateFromClasses = (el) => {
    if (!el) return 'expanded';
    if (el.classList.contains('is-minified')) return 'minified';
    if (el.classList.contains('is-collapsed')) return 'collapsed';
    return 'expanded';
};

const applySidebarStateClass = (target, state) => {
    if (!target) return;
    target.classList.remove('sidebar-state-expanded', 'sidebar-state-minified', 'sidebar-state-collapsed');
    target.classList.add(`sidebar-state-${state}`);
};

const BUILTIN_LAYOUT_STYLES = ['sidebar-classic', 'sidebar', 'topbar', 'auth-card', 'auth-simple', 'auth-split'];

const syncActiveLayoutStylesheets = (layoutClass) => {
    if (typeof document === 'undefined' || !layoutClass) return;
    const activeStyle = layoutClass.replace(/^layout-/, '');
    if (!activeStyle) return;

    const layoutPathRegex = /\/layouts\/([a-z0-9-]+)\.css(?:[?#].*)?$/i;
    const builtAssetRegex = /\/assets\/(sidebar-classic|sidebar|topbar|auth-card|auth-simple|auth-split)(?:-[a-z0-9_-]+)?\.css(?:[?#].*)?$/i;

    const resolveLayoutStyle = (path) => {
        if (!path) return null;
        const pathMatch = path.match(layoutPathRegex);
        if (pathMatch) return pathMatch[1];
        const builtMatch = path.match(builtAssetRegex);
        return builtMatch ? builtMatch[1] : null;
    };

    const isMatchingLayout = (styleName) =>
        styleName === activeStyle || styleName.endsWith(`-${activeStyle}`);

    document.querySelectorAll('link[rel="stylesheet"]').forEach((link) => {
        const styleName = resolveLayoutStyle(link.getAttribute('href'));
        if (!styleName || (!BUILTIN_LAYOUT_STYLES.includes(styleName) && !link.getAttribute('href')?.includes('/layouts/'))) {
            return;
        }
        const shouldDisable = !isMatchingLayout(styleName);
        if (link.disabled !== shouldDisable) {
            link.disabled = shouldDisable;
        }
    });

    document.querySelectorAll('style[data-vite-dev-id*="/layouts/"]').forEach((styleEl) => {
        const styleName = resolveLayoutStyle(styleEl.getAttribute('data-vite-dev-id'));
        if (!styleName) return;
        const shouldDisable = !isMatchingLayout(styleName);
        if (styleEl.disabled !== shouldDisable) {
            styleEl.disabled = shouldDisable;
        }
    });
};

export function syncRootAttributes() {
    if (typeof document === 'undefined') return null;

    const root = document.documentElement;
    const shellEl = getRootShell();
    const prevLayout = extractLayoutClass(root);

    Array.from(root.classList).forEach((cls) => {
        if (ROOT_STATE_CLASS_PREFIXES.some((prefix) => cls.startsWith(prefix))) {
            root.classList.remove(cls);
        }
    });

    if (!shellEl) {
        return null;
    }

    Array.from(shellEl.classList).forEach((cls) => {
        if (ROOT_STATE_CLASS_PREFIXES.some((prefix) => cls.startsWith(prefix))) {
            root.classList.add(cls);
        }
    });

    const nextLayout = extractLayoutClass(root);
    syncActiveLayoutStylesheets(nextLayout);
    if (prevLayout !== nextLayout) {
        window.dispatchEvent(new CustomEvent('vibe:layout-changed', {
            detail: { previous: prevLayout || null, current: nextLayout || null },
        }));
    }

    return shellEl;
}

export function extractSheetTarget(detail) {
    if (Array.isArray(detail)) return detail[0];
    if (detail !== null && typeof detail === 'object') return Object.values(detail)[0];
    return detail;
}

export function bindSidebarToggleShortcut() {
    if (typeof document === 'undefined' || window.__vibeLayoutShortcutBound) return;
    window.__vibeLayoutShortcutBound = true;

    document.addEventListener('keydown', (e) => {
        if (window.VibeShortcut) return;
        if (!(e.metaKey || e.ctrlKey) || e.altKey || e.shiftKey) return;
        if (String(e.key).toLowerCase() !== 'b') return;

        const target = e.target;
        if (target && (target.closest('input, textarea, select, [contenteditable="true"], .tox-tinymce') || target.isContentEditable)) {
            return;
        }

        const shell = getRootShell();
        const sidebarId = shell?.getAttribute('vibe:sidebar:id') || (document.getElementById('sidebar-menu') ? 'sidebar-menu' : null);
        if (!sidebarId) return;

        const sidebarEl = document.getElementById(sidebarId);
        if (!sidebarEl) return;

        e.preventDefault();
        if (window.$vibe?.sheet) {
            window.$vibe.sheet(sidebarId).toggle();
        } else {
            window.dispatchEvent(new CustomEvent('toggle-sheet', { detail: sidebarId }));
        }
    });
}

export function initStickyHeaders(scope = document) {
    if (typeof document === 'undefined' || typeof IntersectionObserver === 'undefined') return;
    if (typeof CSS !== 'undefined' && CSS.supports?.('container-type: scroll-state')) {
        return;
    }

    const headers = scope.querySelectorAll('.sticky-header');
    headers.forEach((header) => {
        if (header._vibeStickyObserved) return;
        header._vibeStickyObserved = true;

        const scrollRoot = header.closest('.vibe-scroll, [vibe\\:scroll]') || header.closest('#docs-main-scroll');
        const sentinel = document.createElement('div');
        sentinel.setAttribute('aria-hidden', 'true');
        sentinel.style.cssText = 'position:relative;block-size:1px;margin-block-end:-1px;pointer-events:none;visibility:hidden;';
        header.parentNode?.insertBefore(sentinel, header);

        const obs = new IntersectionObserver(
            (entries) => {
                const entry = entries.at(-1);
                if (!entry) return;
                const topEdge = entry.rootBounds?.top ?? 0;
                const stuck = !entry.isIntersecting && entry.boundingClientRect.top <= topEdge + 1;
                header.classList.toggle('is-stuck', stuck);
            },
            {
                root: scrollRoot || null,
                threshold: [0, 1],
            }
        );

        obs.observe(sentinel);
        header._vibeStickyCleanup = () => {
            obs.disconnect();
            sentinel.remove();
            delete header._vibeStickyObserved;
        };
    });
}

export function vibeLayoutShell(config = {}) {
    return {
        sidebarId: config.sidebarId || 'sidebar-menu',
        isDark: typeof document !== 'undefined' ? document.documentElement.classList.contains('dark') : false,
        isMobileBackdropOpen: false,
        sidebarState: 'expanded',
        _obs: null,
        _onThemeChanged: null,
        _onResize: null,
        _backdropTimer: null,

        init() {
            syncRootAttributes();
            this.syncThemeState();
            this.checkSidebarState();

            const el = document.getElementById(this.sidebarId);
            if (el && typeof MutationObserver !== 'undefined') {
                this._obs = new MutationObserver(() => this.checkSidebarState());
                this._obs.observe(el, { attributes: true, attributeFilter: ['class'] });
            }

            this._onThemeChanged = () => this.syncThemeState();
            this._onResize = () => this.checkSidebarState();

            window.addEventListener('vibe-theme-changed', this._onThemeChanged);
            window.addEventListener('resize', this._onResize, { passive: true });
        },

        destroy() {
            clearTimeout(this._backdropTimer);
            if (this._obs) {
                this._obs.disconnect();
                this._obs = null;
            }
            if (this._onThemeChanged) window.removeEventListener('vibe-theme-changed', this._onThemeChanged);
            if (this._onResize) window.removeEventListener('resize', this._onResize);
        },

        syncThemeState() {
            this.isDark = document.documentElement.classList.contains('dark');
        },

        toggleTheme(event = null) {
            if (window.VibeTheme) {
                window.VibeTheme.toggle(event);
            } else {
                document.documentElement.classList.toggle('dark');
            }
            this.syncThemeState();
        },

        checkSidebarState() {
            const el = document.getElementById(this.sidebarId);
            if (!el) {
                this.isMobileBackdropOpen = false;
                return;
            }
            const state = getSheetStateFromClasses(el);
            this.sidebarState = state;
            this.isMobileBackdropOpen = state === 'expanded' && window.innerWidth < 768;

            const shell = this.$el?.closest('.layout-root') || getRootShell();
            if (shell) {
                applySidebarStateClass(shell, state);
                applySidebarStateClass(document.documentElement, state);
            }
        },

        handleSheetEvent(type, detail) {
            const target = extractSheetTarget(detail);
            if (type === 'open') {
                if (target === this.sidebarId && window.innerWidth < 768) {
                    this.isMobileBackdropOpen = true;
                }
            } else if (type === 'close') {
                if (target === this.sidebarId || target === '*' || !target) {
                    this.isMobileBackdropOpen = false;
                }
            } else if (type === 'toggle' && target === this.sidebarId) {
                clearTimeout(this._backdropTimer);
                this._backdropTimer = setTimeout(() => this.checkSidebarState(), 60);
            }
        },
    };
}

export function syncSidebarLayoutState(layoutSelector) {
    const shell = document.body?.querySelector(layoutSelector) ?? null;
    if (!shell) return;

    const sidebarId = shell.getAttribute('vibe:sidebar:id') || 'sidebar-menu';
    const sidebarEl = document.getElementById(sidebarId);
    if (sidebarEl) {
        const state = getSheetStateFromClasses(sidebarEl);
        applySidebarStateClass(shell, state);
        applySidebarStateClass(document.documentElement, state);
    }
}

export function syncPersistedNavActiveState() {
    if (typeof document === 'undefined' || typeof window === 'undefined') return;

    const normalizePath = (value) => {
        try {
            const url = new URL(value, window.location.origin);
            return url.pathname.replace(/\/+$/, '') || '/';
        } catch (e) {
            return '';
        }
    };

    const currentPath = normalizePath(window.location.href);
    const variantActiveClasses = {
        primary: ['bg-primary', 'text-primary-foreground', 'font-semibold', 'shadow-xs'],
        subtle: ['bg-muted', 'text-foreground', 'font-semibold'],
        line: ['bg-transparent', 'text-foreground', 'font-semibold'],
        default: ['bg-[var(--nav-active-bg)]', 'text-[var(--nav-active-fg)]', 'font-semibold'],
    };
    const variantInactiveClasses = {
        primary: ['text-muted-foreground', 'hover:bg-primary/10', 'hover:text-primary'],
        subtle: ['text-muted-foreground', 'hover:bg-muted/80', 'hover:text-foreground'],
        line: ['text-muted-foreground', 'hover:bg-[var(--nav-hover-bg)]', 'hover:text-[var(--nav-hover-fg)]'],
        default: ['text-muted-foreground', 'hover:bg-[var(--nav-hover-bg)]', 'hover:text-[var(--nav-hover-fg)]'],
    };
    const indicatorClasses = [
        'before:absolute',
        'before:left-0',
        'before:top-1.5',
        'before:bottom-1.5',
        'before:w-1',
        'before:rounded-r-sm',
        'before:bg-[var(--nav-indicator)]',
    ];

    const resolveVariant = (el, nav) => {
        const clsList = `${el.className || ''} ${nav?.className || ''}`;
        if (clsList.includes('vibe-nav-variant-primary')) return 'primary';
        if (clsList.includes('vibe-nav-variant-subtle')) return 'subtle';
        if (clsList.includes('vibe-nav-variant-line')) return 'line';
        return 'default';
    };

    const applyActiveClasses = (el, nav, isActive) => {
        const variant = resolveVariant(el, nav);
        const hasIndicator = variant === 'line'
            || el.classList.contains('vibe-nav-indicator')
            || Boolean(nav?.classList.contains('vibe-nav-indicator'));

        el.classList.remove(...variantActiveClasses[variant], ...variantInactiveClasses[variant], ...indicatorClasses);
        if (isActive) {
            el.classList.add(...variantActiveClasses[variant], 'vibe-nav-item-active');
            if (hasIndicator) el.classList.add(...indicatorClasses);
        } else {
            el.classList.add(...variantInactiveClasses[variant]);
            el.classList.remove('vibe-nav-item-active');
        }

        const icon = el.querySelector('.vibe-nav-pin-icon, [vibe\\:nav\\:pin-icon]');
        if (icon) {
            icon.classList.toggle('text-current', isActive);
            icon.classList.toggle('text-muted-foreground', !isActive);
            icon.classList.toggle('group-hover/nav-item:text-foreground', !isActive);
        }
    };

    document.querySelectorAll('[x-persist] nav.vibe-nav').forEach((nav) => {
        nav.querySelectorAll('.vibe-nav-type-item[href]:not(.vibe-nav-pinned-shortcut):not([vibe\\:nav\\:pinned-shortcut-for])').forEach((item) => {
            const href = item.getAttribute('href');
            if (!href || href === '#') return;
            const isActive = normalizePath(href) === currentPath;
            applyActiveClasses(item, nav, isActive);
            if (isActive) {
                item.setAttribute('aria-current', 'page');
            } else {
                item.removeAttribute('aria-current');
            }
        });

        nav.querySelectorAll('.vibe-nav-group:not(.vibe-nav-pinned-shortcut):not([vibe\\:nav\\:pinned-shortcut-for])').forEach((group) => {
            const hasActiveChild = Boolean(group.querySelector('.vibe-nav-group-content .vibe-nav-type-item.vibe-nav-item-active'));
            group.classList.toggle('vibe-nav-group-active', hasActiveChild);

            const trigger = group.querySelector('.vibe-nav-group-trigger');
            if (trigger) {
                applyActiveClasses(trigger, nav, hasActiveChild);
            }

            if (hasActiveChild) {
                const alpineData = group._x_dataStack && group._x_dataStack[0];
                if (alpineData && 'open' in alpineData && !alpineData.open) {
                    alpineData.open = true;
                }
            }
        });
    });

    if (window.innerWidth < 768) {
        const shell = getRootShell();
        const sidebarId = shell?.getAttribute('vibe:sidebar:id') || (document.getElementById('sidebar-menu') ? 'sidebar-menu' : null);
        const sidebarEl = sidebarId ? document.getElementById(sidebarId) : null;
        if (sidebarEl && (sidebarEl.hasAttribute('x-persist') || Boolean(sidebarEl.closest('[x-persist]'))) && sidebarEl.classList.contains('is-expanded')) {
            window.dispatchEvent(new CustomEvent('close-sheet', { detail: sidebarId }));
        }
    }
}

export function registerLayoutRuntime(onReady = null) {
    if (typeof window === 'undefined') return;

    const registerAlpine = () => {
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            window.Alpine.data('vibeLayoutShell', vibeLayoutShell);
        }
    };

    const boot = () => {
        syncRootAttributes();
        initStickyHeaders();
        bindSidebarToggleShortcut();
        registerAlpine();
        if (typeof onReady === 'function') onReady();
    };

    if (!window.VibeLayout) {
        window.VibeLayout = {
            syncRootAttributes,
            vibeLayoutShell,
            initStickyHeaders,
            bindSidebarToggleShortcut,
            extractSheetTarget,
        };
    }

    if (!window.__vibeLayoutRuntimeListeners) {
        window.__vibeLayoutRuntimeListeners = true;
        document.addEventListener('alpine:init', registerAlpine);
        document.addEventListener('livewire:navigated', () => {
            syncRootAttributes();
            syncPersistedNavActiveState();
            initStickyHeaders();
        });
    }

    boot();
}

export function registerLayoutHook(flag, callback) {
    if (typeof window === 'undefined') return;
    registerLayoutRuntime(callback);
    if (!window[flag]) {
        window[flag] = true;
        document.addEventListener('livewire:navigated', callback);
    }
}
