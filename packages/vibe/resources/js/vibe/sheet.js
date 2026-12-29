/**
 * Vibe UI - Sheet / Drawer Component
 * Manages collapsible, static, and minify sheets with mobile awareness, drag resize, and persistence.
 */
import { VibeStorage } from './core.js';
import { VibeMotion } from './motion.js';

const DEFAULT_GROUP_CONFIG = {
    closeMode: 'one',
    escapeMode: 'one',
    stackedEffect: true,
    singleBackdrop: true,
    underlayClick: 'dismiss',
    offset: 16,
    maxVisibleDepth: 3,
    baseZIndex: 60,
    zStep: 10,
};

const sheetGroups = new Map();

function lockGroupDismiss(group, channel) {
    if (!group) return;
    const key = channel === 'escape' ? '_dismissEscapeLock' : '_dismissClickLock';
    group[key] = true;
    setTimeout(() => {
        group[key] = false;
    }, 0);
}

function isGroupDismissLocked(group, channel) {
    if (!group) return false;
    return Boolean(group[channel === 'escape' ? '_dismissEscapeLock' : '_dismissClickLock']);
}

function ensureSheetGroup(groupId, configPatch = null) {
    let group = sheetGroups.get(groupId);
    if (!group) {
        group = {
            id: groupId,
            config: { ...DEFAULT_GROUP_CONFIG },
            entries: new Map(),
            stack: [],
            _lastSig: '',
        };
        sheetGroups.set(groupId, group);
    }
    if (configPatch) {
        const nextCloseMode = configPatch.closeMode === 'all' ? 'all' : 'one';
        const nextEscapeMode = configPatch.escapeMode === 'all' || configPatch.escapeMode === 'one'
            ? configPatch.escapeMode
            : nextCloseMode;
        group.config = {
            ...group.config,
            ...configPatch,
            closeMode: nextCloseMode,
            escapeMode: nextEscapeMode,
            maxVisibleDepth: Math.max(1, Number(configPatch.maxVisibleDepth ?? group.config.maxVisibleDepth) || 3),
            baseZIndex: Number(configPatch.baseZIndex ?? group.config.baseZIndex) || 60,
            zStep: Math.max(1, Number(configPatch.zStep ?? group.config.zStep) || 10),
            offset: Number.isFinite(Number(configPatch.offset)) ? Number(configPatch.offset) : group.config.offset,
            underlayClick: configPatch.underlayClick === 'focus' ? 'focus' : 'dismiss',
        };
        syncGroupVisuals(group);
    }
    return group;
}

function resolveGroupId(sheet) {
    if (sheet.group && typeof sheet.group === 'string') return sheet.group;
    const sheetEl = sheet.getSheetElement();
    const candidates = [
        sheet.$el,
        sheetEl?._x_teleportBack,
        sheetEl,
    ];
    for (const node of candidates) {
        const found = node?.closest?.('.vibe-sheet-group')?.id;
        if (found) return found;
    }
    return null;
}

function getSheetOverlayElements(sheet) {
    const sheetEl = sheet.getSheetElement();
    const overlayEl = sheetEl?.closest?.('.vibe-sheet-overlay-container') || null;
    const backdropScope = overlayEl || sheetEl?.closest?.('.vibe-sheet-root') || null;
    const backdropEl = backdropScope?.querySelector?.('.vibe-sheet-backdrop') || null;
    return { sheetEl, overlayEl, backdropEl };
}

function resetSheetGroupStyles(sheet) {
    const { sheetEl, overlayEl, backdropEl } = getSheetOverlayElements(sheet);
    if (overlayEl?.style) overlayEl.style.zIndex = '';
    if (sheetEl) {
        sheetEl.classList?.remove('vibe-sheet-underlay');
        if (sheetEl.style) {
            sheetEl.style.zIndex = '';
            sheetEl.style.removeProperty('--vibe-sheet-depth');
            sheetEl.style.removeProperty('--vibe-sheet-offset');
        }
    }
    if (backdropEl) {
        backdropEl.classList?.remove('vibe-sheet-backdrop-ghost', 'vibe-sheet-backdrop-passthrough');
        if (backdropEl.style) backdropEl.style.zIndex = '';
    }
}

function syncGroupVisuals(group) {
    group.stack = group.stack.filter((id) => {
        const entry = group.entries.get(id);
        return entry && entry.state !== 'collapsed';
    });

    const activeIds = new Set(group.stack);
    for (const [id, entry] of group.entries.entries()) {
        if (!activeIds.has(id)) {
            resetSheetGroupStyles(entry);
        }
    }

    const total = group.stack.length;
    group.stack.forEach((id, index) => {
        const entry = group.entries.get(id);
        if (!entry) return;
        const { sheetEl, overlayEl, backdropEl } = getSheetOverlayElements(entry);
        const depth = total - 1 - index;
        const clampedDepth = Math.min(depth, Math.max(1, group.config.maxVisibleDepth));
        const z = group.config.baseZIndex + index * group.config.zStep;

        if (overlayEl?.style) {
            overlayEl.style.zIndex = String(z);
        } else if (sheetEl?.style) {
            sheetEl.style.zIndex = String(z);
        }

        if (backdropEl) {
            if (!overlayEl && backdropEl.style) {
                backdropEl.style.zIndex = String(z - 1);
            }
            const isGhost = Boolean(group.config.singleBackdrop && index > 0);
            const isPassthrough = Boolean(isGhost && group.config.underlayClick === 'focus');
            backdropEl.classList?.toggle('vibe-sheet-backdrop-ghost', isGhost);
            backdropEl.classList?.toggle('vibe-sheet-backdrop-passthrough', isPassthrough);
        }

        if (sheetEl) {
            const isUnderlay = Boolean(group.config.stackedEffect && depth > 0);
            sheetEl.classList?.toggle('vibe-sheet-underlay', isUnderlay);
            if (sheetEl.style) {
                if (isUnderlay) {
                    sheetEl.style.setProperty('--vibe-sheet-depth', String(clampedDepth));
                    sheetEl.style.setProperty('--vibe-sheet-offset', `${group.config.offset}px`);
                } else {
                    sheetEl.style.removeProperty('--vibe-sheet-depth');
                    sheetEl.style.removeProperty('--vibe-sheet-offset');
                }
            }
        }
    });

    const sig = group.stack.join('|');
    if (sig !== group._lastSig) {
        group._lastSig = sig;
        if (typeof window !== 'undefined' && typeof CustomEvent === 'function' && typeof window.dispatchEvent === 'function') {
            window.dispatchEvent(new CustomEvent('sheet-group-change', {
                detail: {
                    id: group.id,
                    stack: [...group.stack],
                    count: total,
                    topId: total > 0 ? group.stack[total - 1] : null,
                },
            }));
        }
    }
}

function registerSheetInGroup(sheet) {
    const groupId = resolveGroupId(sheet);
    sheet._groupId = groupId;
    if (!groupId || !sheet.id) return null;
    const group = ensureSheetGroup(groupId);
    group.entries.set(sheet.id, sheet);
    return group;
}

function promoteSheetInGroup(sheet) {
    if (!sheet._groupId || !sheet.id) return;
    const group = ensureSheetGroup(sheet._groupId);
    group.entries.set(sheet.id, sheet);
    group.stack = group.stack.filter((id) => id !== sheet.id);
    group.stack.push(sheet.id);
    syncGroupVisuals(group);
}

function removeSheetFromGroup(sheet) {
    if (!sheet._groupId || !sheet.id) return;
    const group = sheetGroups.get(sheet._groupId);
    if (!group) return;
    group.stack = group.stack.filter((id) => id !== sheet.id);
    resetSheetGroupStyles(sheet);
    syncGroupVisuals(group);
}

function unregisterSheetFromGroup(sheet) {
    if (!sheet._groupId || !sheet.id) return;
    const group = sheetGroups.get(sheet._groupId);
    if (!group) return;
    group.entries.delete(sheet.id);
    group.stack = group.stack.filter((id) => id !== sheet.id);
    resetSheetGroupStyles(sheet);
    syncGroupVisuals(group);
    if (group.entries.size === 0 && group.stack.length === 0) {
        sheetGroups.delete(sheet._groupId);
    }
}

function isTopInGroup(sheet) {
    if (!sheet._groupId) return true;
    const group = sheetGroups.get(sheet._groupId);
    if (!group || group.stack.length === 0) return true;
    return group.stack[group.stack.length - 1] === sheet.id;
}

function closeSheetGroup(groupId) {
    const group = sheetGroups.get(groupId);
    if (!group) return;
    const order = [...group.stack].reverse();
    for (const id of order) {
        const entry = group.entries.get(id);
        if (!entry || entry.state === 'collapsed') continue;
        if (!entry.closeOnOutsideClick) {
            entry.triggerPop();
            break;
        }
        entry.close();
    }
}

function findGroupSheetByTarget(group, target) {
    if (!group || !target) return null;
    for (let i = group.stack.length - 1; i >= 0; i--) {
        const entry = group.entries.get(group.stack[i]);
        const sheetEl = entry?.getSheetElement?.();
        if (sheetEl && typeof sheetEl.contains === 'function' && sheetEl.contains(target)) {
            return entry;
        }
    }
    return null;
}

export function vibeSheetGroup(config = {}) {
    const id = config.id || null;
    const normalizedCloseMode = config.closeMode === 'all' ? 'all' : 'one';
    const groupConfig = {
        ...DEFAULT_GROUP_CONFIG,
        ...config,
        closeMode: normalizedCloseMode,
        escapeMode: config.escapeMode === 'all' || config.escapeMode === 'one' ? config.escapeMode : normalizedCloseMode,
    };

    return {
        id,
        closeMode: groupConfig.closeMode,
        escapeMode: groupConfig.escapeMode,
        init() {
            if (!this.id) return;
            ensureSheetGroup(this.id, groupConfig);
            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => {
                    const group = sheetGroups.get(this.id);
                    if (group && group.entries.size === 0) {
                        sheetGroups.delete(this.id);
                    }
                });
            }
        },
        closeAll() {
            if (this.id) closeSheetGroup(this.id);
        },
        closeTop() {
            const group = this.id ? sheetGroups.get(this.id) : null;
            const topId = group?.stack?.[group.stack.length - 1];
            if (topId) group.entries.get(topId)?.close?.();
        },
    };
}

function getSlideAxis(position) {
    if (position === 'left') return { prop: 'x', from: '-100%' };
    if (position === 'top') return { prop: 'y', from: '-100%' };
    if (position === 'bottom') return { prop: 'y', from: '100%' };
    return { prop: 'x', from: '100%' };
}

function getSheetEntryMotion(anim, position) {
    if (anim === 'slide') {
        const { prop, from } = getSlideAxis(position);
        return {
            keyframes: { [prop]: [from, '0%'], opacity: [0.6, 1] },
            options: { ...VibeMotion.SPRING.sheet },
        };
    }
    if (anim === 'fade-up') {
        return {
            keyframes: { opacity: [0.001, 1], y: [14, 0] },
            options: { duration: 0.34, ease: VibeMotion.EASE.outExpo },
        };
    }
    if (anim === 'pop') {
        return {
            keyframes: { opacity: [0.001, 1, 1], scale: [0.92, 1.018, 1] },
            options: { duration: 0.38, times: [0, 0.62, 1], ease: VibeMotion.EASE.outExpo },
        };
    }
    if (anim === 'bounce') {
        return {
            keyframes: { opacity: [0.001, 1, 1, 1, 1], scale: [0.88, 1.03, 0.985, 1.008, 1] },
            options: { duration: 0.52, times: [0, 0.42, 0.68, 0.86, 1], ease: VibeMotion.EASE.outQuart },
        };
    }
    if (anim === 'wobble') {
        return {
            keyframes: { opacity: [0.001, 1, 1, 1, 1, 1], rotate: [-2.4, 2, -1.3, 0.8, -0.35, 0] },
            options: { duration: 0.54, ease: VibeMotion.EASE.outQuart },
            centerOrigin: true,
        };
    }
    if (anim === 'shake') {
        return {
            keyframes: { opacity: [0.001, 1, 1, 1, 1, 1], x: [0, -10, 8, -5, 3, 0] },
            options: { duration: 0.46, ease: VibeMotion.EASE.outQuart },
        };
    }
    if (anim === 'pulse') {
        return {
            keyframes: { opacity: [0.001, 1] },
            options: { duration: 0.28, ease: VibeMotion.EASE.outExpo },
        };
    }
    return null;
}

export function vibeSheet(config = {}) {
    return {
        id: null,
        group: null,
        _groupId: null,
        layout: 'fixed',
        behavior: 'collapsible',
        position: 'right',
        animation: 'slide',
        isResizing: false,
        isExpanding: false,
        isEntering: false,
        isClosing: false,
        isPopping: false,
        isInitialized: false,
        lastTriggerTime: 0,
        startSize: 0,
        startPos: 0,
        _expandTimer: null,
        _enterTimer: null,
        _popTimer: null,
        _releaseManagedRaf: null,
        _motionCtrl: null,
        _previousFocus: null,
        _resizeMoveHandler: null,
        _resizeEndHandler: null,
        _activePointerId: null,
        _lastDispatchedState: null,
        _onWindowBlur: null,
        _onDocumentPointerCancel: null,
        _onDocumentClick: null,
        _navigatingHandler: null,
        minifiedSize: 80,
        minSize: 0,
        maxSize: 600,
        mobileSize: '280',
        defaultSize: 350,
        size: 350,
        state: 'collapsed',
        persist: false,
        persistKey: 'vibe-sheet',
        resizable: false,
        closeOnOutsideClick: true,
        teleport: false,
        isMobile: typeof window !== 'undefined' ? window.innerWidth < 768 : false,
        ...config,

        get isHorizontal() {
            return this.position === 'left' || this.position === 'right';
        },

        get normalizedAnimation() {
            if (!this.animation || this.animation === false || this.animation === 'false' || this.animation === 'none') return null;
            if (this.animation === true || this.animation === 'auto' || this.animation === 'slide') return 'slide';
            if (['fade-up', 'pop', 'bounce', 'pulse', 'wobble', 'shake'].includes(this.animation)) return this.animation;
            return null;
        },

        get usesOverlayGpuTransition() {
            return (this.layout === 'fixed' || this.layout === 'absolute') && this.behavior === 'collapsible';
        },

        get usesOverlayEntryKeyframe() {
            const anim = this.normalizedAnimation;
            return Boolean(anim && anim !== 'pulse' && (this.layout === 'fixed' || this.layout === 'absolute'));
        },

        get activeAnimationClass() {
            const classes = [];
            if (this.isPopping) {
                classes.push('animate-vibe-dismiss-pop');
            }
            const anim = this.normalizedAnimation;
            if (this.state !== 'collapsed' && anim === 'pulse') {
                classes.push('animate-vibe-pulse');
            }
            if (this.isEntering) {
                if (anim === 'slide' && (this.layout === 'fixed' || this.layout === 'absolute')) classes.push(`animate-vibe-slide-${this.position || 'right'}`);
                else if (anim === 'fade-up') classes.push('animate-vibe-fade-up');
                else if (anim === 'pop') classes.push('animate-vibe-pop');
                else if (anim === 'bounce') classes.push('animate-vibe-bounce');
                else if (anim === 'wobble') classes.push('animate-vibe-wobble');
                else if (anim === 'shake' && !classes.includes('animate-vibe-shake')) classes.push('animate-vibe-shake');
            }
            return classes.join(' ');
        },

        getSheetElement() {
            if (this.$el?.classList?.contains('vibe-sheet') || this.$el?.classList?.contains('sheet')) {
                return this.$el;
            }
            return this.id ? document.getElementById(this.id) : null;
        },

        notifyStateTransition(nextState, prevState = this._lastDispatchedState) {
            if (nextState === prevState) return;
            this._lastDispatchedState = nextState;
            if (this._groupId) {
                if (nextState === 'collapsed') {
                    removeSheetFromGroup(this);
                } else {
                    promoteSheetInGroup(this);
                }
            }
            if (typeof window === 'undefined' || typeof CustomEvent !== 'function') return;
            const eventName = nextState === 'collapsed'
                ? 'sheet-closed'
                : (prevState === 'collapsed' ? 'sheet-opened' : null);
            if (!eventName) return;
            const detail = { id: this.id, state: nextState, previousState: prevState };
            const sheetEl = this.getSheetElement();
            if (sheetEl?.isConnected && typeof sheetEl.dispatchEvent === 'function') {
                sheetEl.dispatchEvent(new CustomEvent(eventName, { detail, bubbles: true }));
                return;
            }
            if (typeof window.dispatchEvent === 'function') {
                window.dispatchEvent(new CustomEvent(eventName, { detail }));
            }
        },

        startEntryAnimation() {
            clearTimeout(this._enterTimer);
            if (this._releaseManagedRaf !== null && typeof cancelAnimationFrame === 'function') {
                cancelAnimationFrame(this._releaseManagedRaf);
                this._releaseManagedRaf = null;
            }
            this._motionCtrl?.stop?.();
            this._motionCtrl = null;
            this.isClosing = false;
            const anim = this.normalizedAnimation;
            const isOverlay = this.layout === 'fixed' || this.layout === 'absolute';
            const sheetEl = this.getSheetElement();

            if (sheetEl) {
                sheetEl.classList.remove('is-closing');
                if (sheetEl.style) sheetEl.style.transformOrigin = '';
            }

            if (!anim) {
                this.isEntering = false;
                if (isOverlay && sheetEl) {
                    sheetEl.classList.remove('vibe-motion-managed');
                    VibeMotion.reset?.(sheetEl);
                }
                return;
            }

            if (isOverlay && sheetEl && !VibeMotion.isReducedMotion()) {
                const spec = getSheetEntryMotion(anim, this.position);
                if (spec) {
                    sheetEl.classList.add('vibe-motion-managed');
                    this.isEntering = false;
                    VibeMotion.reset?.(sheetEl);

                    const runMotion = () => {
                        if (this.state === 'collapsed') return;
                        if (spec.centerOrigin && sheetEl.style) {
                            sheetEl.style.transformOrigin = 'center';
                        }
                        const ctrl = VibeMotion.play(sheetEl, spec.keyframes, spec.options);
                        this._motionCtrl = ctrl;
                        ctrl?.finished?.finally?.(() => {
                            if (this._motionCtrl === ctrl) {
                                this._motionCtrl = null;
                                if (sheetEl.style) sheetEl.style.transformOrigin = '';
                                sheetEl.classList.remove('vibe-motion-managed');
                            }
                        });
                    };

                    if (typeof this.$nextTick === 'function') {
                        this.$nextTick(runMotion);
                    } else {
                        runMotion();
                    }
                    return;
                }
            }

            const hasEntryKeyframe = Boolean(anim && anim !== 'pulse' && (anim !== 'slide' || isOverlay));
            if (!hasEntryKeyframe) {
                this.isEntering = false;
                return;
            }
            this.isEntering = true;
            this._enterTimer = setTimeout(() => {
                this.isEntering = false;
            }, 800);
        },

        startExitAnimation() {
            const anim = this.normalizedAnimation;
            const isOverlay = (this.layout === 'fixed' || this.layout === 'absolute') && this.behavior === 'collapsible';
            const sheetEl = this.getSheetElement();
            if (this._releaseManagedRaf !== null && typeof cancelAnimationFrame === 'function') {
                cancelAnimationFrame(this._releaseManagedRaf);
                this._releaseManagedRaf = null;
            }
            const rawOpacity = sheetEl && typeof getComputedStyle === 'function'
                ? Number.parseFloat(getComputedStyle(sheetEl).opacity)
                : 1;
            const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;

            this._motionCtrl?.stop?.();
            this._motionCtrl = null;
            if (sheetEl?.style) {
                sheetEl.style.transformOrigin = '';
            }

            if (!isOverlay || !sheetEl || !anim || VibeMotion.isReducedMotion()) {
                this.isClosing = false;
                sheetEl?.classList?.remove('is-closing', 'vibe-motion-managed');
                if (sheetEl) VibeMotion.reset?.(sheetEl);
                return;
            }

            sheetEl.classList.add('vibe-motion-managed');
            this.isClosing = true;
            const { prop, from } = getSlideAxis(this.position);
            const ctrl = VibeMotion.play(
                sheetEl,
                { [prop]: ['0%', from], opacity: [startOpacity, 0] },
                { duration: 0.42, ease: [0.4, 0, 0.2, 1], keepTransform: true },
            );
            this._motionCtrl = ctrl;
            ctrl?.finished?.finally?.(() => {
                if (this._motionCtrl !== ctrl) return;
                this._motionCtrl = null;
                this.isClosing = false;
                // Keep vibe-motion-managed active across style flush so .vibe-sheet-transition-gpu does not rebound on close.
                sheetEl.classList.remove('is-closing');
                VibeMotion.reset?.(sheetEl);
                void sheetEl.offsetWidth;
                const releaseManaged = () => {
                    this._releaseManagedRaf = null;
                    if (this.state === 'collapsed' && !this.isClosing) {
                        sheetEl.classList.remove('vibe-motion-managed');
                    }
                };
                if (typeof requestAnimationFrame === 'function') {
                    this._releaseManagedRaf = requestAnimationFrame(releaseManaged);
                } else {
                    releaseManaged();
                }
            });
        },

        triggerPop() {
            if (this.state === 'collapsed') return;
            clearTimeout(this._enterTimer);
            clearTimeout(this._popTimer);
            this.isEntering = false;
            this.isPopping = false;
            const sheetEl = this.getSheetElement();
            if (sheetEl) {
                sheetEl.classList.remove('animate-vibe-dismiss-pop');
                void sheetEl.offsetWidth;
            }
            const applyPop = () => {
                this.isPopping = true;
                if (sheetEl) {
                    sheetEl.classList.add('animate-vibe-dismiss-pop');
                    if (!VibeMotion.isReducedMotion()) {
                        this._motionCtrl?.stop?.();
                        this._motionCtrl = VibeMotion.play(
                            sheetEl,
                            { scale: [1, 1.025, 0.994, 1] },
                            { duration: 0.34, ease: VibeMotion.EASE.outQuart },
                        );
                    }
                }
                this._popTimer = setTimeout(() => {
                    this.isPopping = false;
                    if (sheetEl) {
                        sheetEl.classList.remove('animate-vibe-dismiss-pop');
                    }
                }, 450);
            };
            if (typeof requestAnimationFrame === 'function') {
                requestAnimationFrame(applyPop);
            } else {
                applyPop();
            }
        },

        handleAnimationEnd(event) {
            const sheetEl = this.getSheetElement();
            if (!event || (sheetEl && event.target !== sheetEl)) return;
            if ((event.animationName === 'vibe-dismiss-pop' || event.animationName === 'vibe-sheet-dismiss-pop') && this.isPopping) return;
            clearTimeout(this._enterTimer);
            this.isEntering = false;
        },

        init() {
            if (!this._vibeResizeListenerAttached) {
                this._vibeResizeListenerAttached = true;
                this._onWindowResize = () => {
                    this.isMobile = window.innerWidth < 768;
                    if (this.isMobile && this.behavior === 'minify' && this.state === 'minified') {
                        this.state = 'collapsed';
                    }
                };
                window.addEventListener('resize', this._onWindowResize);
            }

            if (!this._onWindowBlur && typeof window !== 'undefined' && typeof window.addEventListener === 'function') {
                this._onWindowBlur = () => this.clearResizeState();
                window.addEventListener('blur', this._onWindowBlur);
            }

            if (!this._onDocumentPointerCancel && typeof document !== 'undefined' && typeof document.addEventListener === 'function') {
                this._onDocumentPointerCancel = () => this.clearResizeState();
                document.addEventListener('pointercancel', this._onDocumentPointerCancel);
            }

            if (!this._onDocumentClick && typeof document !== 'undefined' && typeof document.addEventListener === 'function') {
                this._onDocumentClick = (e) => {
                    if (!this.isResizing || (e?.buttons ?? 0) > 0) return;
                    if (e?.target?.closest?.('.vibe-sheet-resize-handle, .vibe-sheet-custom-handle')) return;
                    this.clearResizeState();
                };
                document.addEventListener('click', this._onDocumentClick, true);
            }

            if (!this._navigatingHandler && typeof document !== 'undefined' && typeof document.addEventListener === 'function') {
                this._navigatingHandler = () => this.clearResizeState();
                document.addEventListener('livewire:navigating', this._navigatingHandler);
            }

            let persistedOverlayState = null;
            if (this.persist) {
                try {
                    const stored = localStorage.getItem(this.persistKey);
                    if (stored) {
                        const data = JSON.parse(stored);
                        const item = Array.isArray(data) ? data.find(i => i.id === this.id) : (data && data[this.id] ? data[this.id] : null);
                        if (item) {
                            this.size = item.size ?? this.size;
                            const storedState = item.status ?? this.state;
                            const isOverlayCollapsible = (this.layout === 'fixed' || this.layout === 'absolute') && this.behavior === 'collapsible';
                            if (isOverlayCollapsible && storedState !== 'collapsed' && this.state === 'collapsed') {
                                persistedOverlayState = storedState;
                            } else {
                                this.state = storedState;
                            }
                        }
                    }
                } catch (e) {}
            }

            if (this.isMobile && this.behavior === 'minify' && this.state === 'minified') {
                this.state = 'collapsed';
            }

            this._lastDispatchedState = this.state;

            registerSheetInGroup(this);
            if (this._groupId && this.state !== 'collapsed') {
                promoteSheetInGroup(this);
            }

            this.$nextTick(() => {
                const sheetEl = this.getSheetElement();
                if (
                    sheetEl
                    && typeof sheetEl.getAttribute === 'function'
                    && typeof sheetEl.hasAttribute === 'function'
                    && sheetEl.getAttribute('role') === 'dialog'
                    && !sheetEl.hasAttribute('aria-labelledby')
                    && !sheetEl.hasAttribute('aria-label')
                ) {
                    const headerEl = sheetEl.querySelector('.vibe-sheet-header');
                    if (headerEl) {
                        if (!headerEl.id && this.id) {
                            headerEl.id = `${this.id}-title`;
                        }
                        if (headerEl.id) {
                            sheetEl.setAttribute('aria-labelledby', headerEl.id);
                        }
                    }
                }
                if (persistedOverlayState) {
                    const openPersisted = () => {
                        this.isInitialized = true;
                        if (this.state === 'collapsed') {
                            this.state = persistedOverlayState;
                        }
                    };
                    if (typeof requestAnimationFrame === 'function') {
                        requestAnimationFrame(openPersisted);
                    } else {
                        setTimeout(openPersisted, 0);
                    }
                } else {
                    setTimeout(() => {
                        this.isInitialized = true;
                    }, 50);
                }
            });

            this.$watch('state', (value, oldValue) => {
                this.notifyStateTransition(value, oldValue);
                const isOverlay = this.layout === 'fixed' || this.layout === 'absolute';
                if (oldValue === 'collapsed' && value !== 'collapsed') {
                    if (isOverlay && typeof document !== 'undefined' && document.activeElement && typeof document.activeElement.focus === 'function') {
                        const sheetEl = this.getSheetElement();
                        if (!sheetEl || !sheetEl.contains(document.activeElement)) {
                            this._previousFocus = document.activeElement;
                        }
                    }
                    this.startEntryAnimation();
                    clearTimeout(this._expandTimer);
                    if (this.usesOverlayGpuTransition || this.usesOverlayEntryKeyframe) {
                        this.isExpanding = false;
                    } else {
                        this.isExpanding = true;
                        this._expandTimer = setTimeout(() => {
                            this.isExpanding = false;
                        }, 320);
                    }
                } else if (value === 'collapsed') {
                    clearTimeout(this._expandTimer);
                    clearTimeout(this._enterTimer);
                    clearTimeout(this._popTimer);
                    this.isExpanding = false;
                    this.isEntering = false;
                    this.isPopping = false;
                    if (oldValue !== 'collapsed' && this.isInitialized) {
                        this.startExitAnimation();
                    }
                    if (isOverlay && this._previousFocus && this._previousFocus.isConnected && typeof this._previousFocus.focus === 'function') {
                        const targetFocus = this._previousFocus;
                        this._previousFocus = null;
                        this.$nextTick(() => {
                            if (targetFocus.isConnected) {
                                try { targetFocus.focus(); } catch {}
                            }
                        });
                    } else {
                        this._previousFocus = null;
                    }
                }

                if ((value === 'expanded' || value === 'minified') && oldValue === 'collapsed') {
                    setTimeout(() => {
                        const sheetEl = this.getSheetElement();
                        const autoTarget = sheetEl?.querySelector('[autofocus]');
                        if (autoTarget && typeof autoTarget.focus === 'function') {
                            autoTarget.focus();
                            return;
                        }
                        const input = sheetEl?.querySelector('input:not([type=hidden]):not([disabled]), textarea:not([disabled]), select:not([disabled])');
                        if (input && typeof input.focus === 'function') input.focus();
                    }, 100);
                }
            });

            if (typeof this.$cleanup === 'function') {
                this.$cleanup(() => {
                    clearTimeout(this._expandTimer);
                    clearTimeout(this._enterTimer);
                    clearTimeout(this._popTimer);
                    if (this._releaseManagedRaf !== null && typeof cancelAnimationFrame === 'function') {
                        cancelAnimationFrame(this._releaseManagedRaf);
                        this._releaseManagedRaf = null;
                    }
                    this.detachResizeListeners();
                    if (this._onWindowResize && typeof window !== 'undefined' && typeof window.removeEventListener === 'function') {
                        window.removeEventListener('resize', this._onWindowResize);
                    }
                    if (this._onWindowBlur && typeof window !== 'undefined' && typeof window.removeEventListener === 'function') {
                        window.removeEventListener('blur', this._onWindowBlur);
                        this._onWindowBlur = null;
                    }
                    if (this._onDocumentPointerCancel && typeof document !== 'undefined' && typeof document.removeEventListener === 'function') {
                        document.removeEventListener('pointercancel', this._onDocumentPointerCancel);
                        this._onDocumentPointerCancel = null;
                    }
                    if (this._onDocumentClick && typeof document !== 'undefined' && typeof document.removeEventListener === 'function') {
                        document.removeEventListener('click', this._onDocumentClick, true);
                        this._onDocumentClick = null;
                    }
                    if (this._navigatingHandler && typeof document !== 'undefined' && typeof document.removeEventListener === 'function') {
                        document.removeEventListener('livewire:navigating', this._navigatingHandler);
                        this._navigatingHandler = null;
                    }
                    unregisterSheetFromGroup(this);
                });
            }
        },

        saveToStorage() {
            if (!this.persist) return;
            VibeStorage.upsertItem(this.persistKey, this.id, {
                id: this.id,
                size: this.size,
                status: this.state,
            });
        },

        get currentSize() {
            if (this.isResizing) return this.size;
            if (this.behavior === 'static') return this.size;
            if (!this.usesOverlayGpuTransition && this.state === 'collapsed') return 0;
            if (this.state === 'minified') return this.isMobile ? 0 : this.minifiedSize;
            if (this.isMobile) {
                if (this.mobileSize === 'full') {
                    return '100%';
                }
                if (this.resizable && !this.isHorizontal) {
                    return Math.max(0, Math.min(this.size, window.innerHeight - 48));
                }
                const numericMobileSize = parseInt(this.mobileSize, 10) || 280;
                const maxMobile = this.isHorizontal
                    ? Math.min(numericMobileSize, window.innerWidth - 48)
                    : Math.min(numericMobileSize, window.innerHeight - 48);
                return Math.max(0, maxMobile);
            }
            return this.size;
        },

        detachResizeListeners() {
            if (typeof document === 'undefined' || typeof document.removeEventListener !== 'function') {
                this._resizeMoveHandler = null;
                this._resizeEndHandler = null;
                return;
            }
            if (this._resizeMoveHandler) {
                document.removeEventListener('pointermove', this._resizeMoveHandler);
                document.removeEventListener('mousemove', this._resizeMoveHandler);
                document.removeEventListener('touchmove', this._resizeMoveHandler);
                this._resizeMoveHandler = null;
            }
            if (this._resizeEndHandler) {
                document.removeEventListener('pointerup', this._resizeEndHandler);
                document.removeEventListener('pointercancel', this._resizeEndHandler);
                document.removeEventListener('mouseup', this._resizeEndHandler);
                document.removeEventListener('touchend', this._resizeEndHandler);
                document.removeEventListener('touchcancel', this._resizeEndHandler);
                this._resizeEndHandler = null;
            }
        },

        startResize(e) {
            if (e && (e.type === 'pointerdown' || e.type === 'mousedown') && e.button !== undefined && e.button !== 0) return;
            if (this.isMobile && this.isHorizontal && this.mobileSize === 'full') return;
            if (this.behavior === 'static' && !this.resizable) return;
            this.isResizing = true;
            this._activePointerId = e?.pointerId ?? null;
            const rectSize = this.getSheetElement()?.getBoundingClientRect()?.[this.isHorizontal ? 'width' : 'height'];
            this.startSize = typeof this.currentSize === 'number' ? this.currentSize : (rectSize || this.size);

            const clientX = (e?.touches && e.touches.length > 0) ? e.touches[0].clientX : (e?.clientX !== undefined ? e.clientX : 0);
            const clientY = (e?.touches && e.touches.length > 0) ? e.touches[0].clientY : (e?.clientY !== undefined ? e.clientY : 0);

            if (this.isHorizontal) {
                this.startPos = clientX;
                document.body.style.cursor = 'col-resize';
            } else {
                this.startPos = clientY;
                document.body.style.cursor = 'row-resize';
            }

            document.body.style.webkitUserSelect = 'none';
            document.body.style.userSelect = 'none';

            this.detachResizeListeners();
            if (typeof document !== 'undefined' && typeof document.addEventListener === 'function') {
                this._resizeMoveHandler = (ev) => this.doResize(ev);
                this._resizeEndHandler = (ev) => {
                    if (ev?.type === 'pointercancel' || ev?.type === 'touchcancel') {
                        this.clearResizeState();
                        return;
                    }
                    this.stopResize();
                };
                document.addEventListener('pointermove', this._resizeMoveHandler);
                document.addEventListener('pointerup', this._resizeEndHandler);
                document.addEventListener('pointercancel', this._resizeEndHandler);
                if (!e || e.type !== 'pointerdown') {
                    document.addEventListener('mousemove', this._resizeMoveHandler);
                    document.addEventListener('mouseup', this._resizeEndHandler);
                    document.addEventListener('touchmove', this._resizeMoveHandler, { passive: true });
                    document.addEventListener('touchend', this._resizeEndHandler);
                    document.addEventListener('touchcancel', this._resizeEndHandler);
                }
            }
        },

        doResize(e) {
            if (!this.isResizing) return;

            const clientX = (e.touches && e.touches.length > 0) ? e.touches[0].clientX : (e.clientX !== undefined ? e.clientX : 0);
            const clientY = (e.touches && e.touches.length > 0) ? e.touches[0].clientY : (e.clientY !== undefined ? e.clientY : 0);

            let delta = 0;
            if (this.position === 'left') delta = clientX - this.startPos;
            else if (this.position === 'right') delta = this.startPos - clientX;
            else if (this.position === 'top') delta = clientY - this.startPos;
            else if (this.position === 'bottom') delta = this.startPos - clientY;

            let newSize = this.startSize + delta;

            let dynamicMaxSize = this.maxSize;
            if (this.isHorizontal) {
                if (window.innerWidth - 16 < dynamicMaxSize) dynamicMaxSize = Math.max(0, window.innerWidth - 16);
            } else {
                if (window.innerHeight - 16 < dynamicMaxSize) dynamicMaxSize = Math.max(0, window.innerHeight - 16);
            }

            const effectiveMinSize = Math.min(this.minSize, dynamicMaxSize);

            if (newSize > dynamicMaxSize) newSize = dynamicMaxSize;

            if (this.behavior === 'static') {
                if (newSize < effectiveMinSize) newSize = effectiveMinSize;
            } else if (this.behavior === 'collapsible') {
                if (effectiveMinSize > 0) {
                    if (newSize < effectiveMinSize) newSize = effectiveMinSize;
                } else if (newSize < 0) {
                    newSize = 0;
                }
            } else if (this.behavior === 'minify') {
                if (this.isMobile) {
                    if (newSize < 0) newSize = 0;
                } else {
                    if (effectiveMinSize > 0 && newSize < effectiveMinSize && newSize > this.minifiedSize + 20) {
                        newSize = effectiveMinSize;
                    }
                    if (newSize < 0) newSize = 0;
                }
            } else if (newSize < 0) {
                newSize = 0;
            }

            this.size = newSize;
            const prevState = this.state;

            if (this.behavior === 'minify') {
                if (this.isMobile) {
                    this.state = this.size < (effectiveMinSize > 0 ? effectiveMinSize / 2 : 80) ? 'collapsed' : 'expanded';
                } else if (this.size < this.minifiedSize / 2) {
                    this.state = 'collapsed';
                } else if (this.size <= this.minifiedSize + 20) {
                    this.state = 'minified';
                } else {
                    this.state = 'expanded';
                }
            } else {
                this.state = this.size === 0 ? 'collapsed' : 'expanded';
            }
            this.notifyStateTransition(this.state, prevState);
        },

        clearResizeState() {
            this.detachResizeListeners();
            if (!this.isResizing) return false;
            this.isResizing = false;
            this._activePointerId = null;
            if (typeof document !== 'undefined' && document.body?.style) {
                document.body.style.cursor = '';
                document.body.style.webkitUserSelect = '';
                document.body.style.userSelect = '';
            }
            return true;
        },

        stopResize() {
            if (this.clearResizeState()) {
                this.saveToStorage();
                // Ignore the synthetic click immediately dispatched when pointer release occurs outside the sheet.
                this.lastTriggerTime = Date.now();
            }
        },

        stepResize(e) {
            if (this.isMobile && this.isHorizontal) return;
            if (!this.resizable && this.behavior === 'static') return;

            let dynamicMaxSize = this.maxSize;
            if (typeof window !== 'undefined') {
                if (this.isHorizontal && window.innerWidth - 16 < dynamicMaxSize) {
                    dynamicMaxSize = Math.max(0, window.innerWidth - 16);
                } else if (!this.isHorizontal && window.innerHeight - 16 < dynamicMaxSize) {
                    dynamicMaxSize = Math.max(0, window.innerHeight - 16);
                }
            }
            const effectiveMinSize = Math.min(this.minSize, dynamicMaxSize);
            const step = e?.shiftKey ? 40 : 16;
            const current = typeof this.currentSize === 'number' ? this.currentSize : this.size;
            let newSize = null;

            if (e.key === 'Home') {
                newSize = effectiveMinSize;
            } else if (e.key === 'End') {
                newSize = dynamicMaxSize;
            } else if (this.isHorizontal && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) {
                const dir = this.position === 'left'
                    ? (e.key === 'ArrowRight' ? 1 : -1)
                    : (e.key === 'ArrowLeft' ? 1 : -1);
                newSize = current + dir * step;
            } else if (!this.isHorizontal && (e.key === 'ArrowUp' || e.key === 'ArrowDown')) {
                const dir = this.position === 'top'
                    ? (e.key === 'ArrowDown' ? 1 : -1)
                    : (e.key === 'ArrowUp' ? 1 : -1);
                newSize = current + dir * step;
            }

            if (newSize === null) return;
            e.preventDefault();

            newSize = Math.max(0, Math.min(dynamicMaxSize, newSize));
            if (effectiveMinSize > 0 && (this.behavior === 'static' || this.behavior === 'collapsible')) {
                newSize = Math.max(effectiveMinSize, newSize);
            } else if (this.behavior === 'minify' && effectiveMinSize > 0 && newSize < effectiveMinSize && newSize > this.minifiedSize + 20) {
                newSize = effectiveMinSize;
            }

            this.size = newSize;
            const prevState = this.state;
            if (this.behavior === 'minify') {
                if (this.size < this.minifiedSize / 2) {
                    this.state = 'collapsed';
                } else if (this.size <= this.minifiedSize + 20) {
                    this.state = 'minified';
                } else {
                    this.state = 'expanded';
                }
            } else {
                this.state = this.size === 0 ? 'collapsed' : 'expanded';
            }
            this.notifyStateTransition(this.state, prevState);

            this.saveToStorage();
        },

        toggle() {
            this.lastTriggerTime = Date.now();
            if (this.behavior === 'static') return;
            this.clearResizeState();
            const prevState = this.state;

            if (this.behavior === 'collapsible' || (this.behavior === 'minify' && this.isMobile)) {
                this.state = this.state === 'expanded' ? 'collapsed' : 'expanded';
            } else if (this.behavior === 'minify') {
                this.state = this.state === 'expanded' ? 'minified' : 'expanded';
            }

            if (this.state === 'expanded' && this.size < this.minifiedSize + 50) {
                this.size = this.defaultSize;
            }

            this.notifyStateTransition(this.state, prevState);
            this.saveToStorage();
        },

        close(_fromEscape = false) {
            if (this.behavior === 'static') return;
            this.clearResizeState();
            const group = this._groupId ? sheetGroups.get(this._groupId) : null;
            if (group && this.state !== 'collapsed' && !_fromEscape) {
                lockGroupDismiss(group, 'click');
            }
            const prevState = this.state;
            this.state = 'collapsed';
            this.notifyStateTransition(this.state, prevState);
            this.saveToStorage();
        },

        open() {
            this.lastTriggerTime = Date.now();
            if (this.behavior === 'static') return;
            this.clearResizeState();
            const prevState = this.state;
            this.state = 'expanded';
            this.notifyStateTransition(this.state, prevState);
            this.saveToStorage();
        },

        handleBackdropClick() {
            if (this.state === 'collapsed') return;
            if (this.isResizing || Date.now() - this.lastTriggerTime <= 150) return;
            const group = this._groupId ? sheetGroups.get(this._groupId) : null;
            if (isGroupDismissLocked(group, 'click')) return;
            if (!isTopInGroup(this)) return;
            if (!this.closeOnOutsideClick) {
                if (this.behavior !== 'static') this.triggerPop();
                return;
            }
            lockGroupDismiss(group, 'click');
            if (group && group.config.closeMode === 'all') {
                closeSheetGroup(this._groupId);
                return;
            }
            this.close();
        },

        handleOutsideClick(event) {
            if (this.state === 'collapsed') return;
            if (this.isResizing || Date.now() - this.lastTriggerTime <= 150) return;
            const group = this._groupId ? sheetGroups.get(this._groupId) : null;
            if (isGroupDismissLocked(group, 'click')) return;
            if (!isTopInGroup(this)) return;
            if (group && event?.target) {
                const hitSheet = findGroupSheetByTarget(group, event.target);
                if (hitSheet && hitSheet.id !== this.id && group.config.underlayClick === 'focus') {
                    promoteSheetInGroup(hitSheet);
                    return;
                }
            }
            if (event && event.target && event.target.closest('dialog, [role=dialog], [role=alertdialog], [vibe\\:sheet\\:ignore], [vibe\\:portal], .vibe-sheet-ignore, .vibe-modal, .vibe-dropdown-menu, .vibe-select-dropdown, #vibe-alert-container, .flatpickr-calendar')) return;
            if (!this.closeOnOutsideClick) {
                if (this.behavior !== 'static' && (this.layout === 'fixed' || this.layout === 'absolute')) {
                    this.triggerPop();
                }
                return;
            }
            lockGroupDismiss(group, 'click');
            if (group && group.config.closeMode === 'all') {
                closeSheetGroup(this._groupId);
                return;
            }
            this.close();
        },

        handleEscape() {
            if (this.state === 'collapsed' || this.behavior === 'static') return;
            const group = this._groupId ? sheetGroups.get(this._groupId) : null;
            if (isGroupDismissLocked(group, 'escape')) return;
            if (!isTopInGroup(this)) return;
            if (typeof document !== 'undefined') {
                try {
                    if (document.querySelector('dialog.vibe-modal[open], [popover]:not([popover="manual"]):popover-open')) return;
                } catch {
                    if (document.querySelector('dialog.vibe-modal[open]')) return;
                }
            }
            if (!this.closeOnOutsideClick) {
                if (this.layout === 'fixed' || this.layout === 'absolute') {
                    this.triggerPop();
                }
                return;
            }
            lockGroupDismiss(group, 'escape');
            if (group && group.config.escapeMode === 'all') {
                closeSheetGroup(this._groupId);
                return;
            }
            this.close(true);
        }
    };
}

if (typeof window !== 'undefined') {
    window.vibeSheet = vibeSheet;
    window.vibeSheetGroup = vibeSheetGroup;
    window.vibeSheetGroups = {
        closeAll: (id) => closeSheetGroup(id),
        closeTop: (id) => {
            const group = sheetGroups.get(id);
            const topId = group?.stack?.[group.stack.length - 1];
            if (topId) group.entries.get(topId)?.close?.();
        },
        getStack: (id) => {
            const group = sheetGroups.get(id);
            return group ? [...group.stack] : [];
        },
        count: (id) => sheetGroups.get(id)?.stack?.length || 0,
        top: (id) => {
            const group = sheetGroups.get(id);
            return group?.stack?.[group.stack.length - 1] ?? null;
        },
    };

    document.addEventListener('alpine:init', () => {
        if (window.Alpine && typeof window.Alpine.data === 'function') {
            window.Alpine.data('vibeSheet', vibeSheet);
            window.Alpine.data('vibeSheetGroup', vibeSheetGroup);
        }
    });

    if (window.Alpine && typeof window.Alpine.data === 'function') {
        window.Alpine.data('vibeSheet', vibeSheet);
        window.Alpine.data('vibeSheetGroup', vibeSheetGroup);
    }

    window.dispatchEvent(new CustomEvent('vibe-sheet-ready'));
}
