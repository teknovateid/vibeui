/**
 * Vibe UI - Native <dialog> Modal Controller
 * Handles top-layer entry/exit animations (including Firefox/Safari exit fallback),
 * non-dismissible outside-click/Escape pop feedback, light-dismiss fallback,
 * and preserving open <dialog> modals across Livewire DOM morphs.
 */
import { extractEventTarget } from './core.js';
import { VibeMotion } from './motion.js';

const guardedDialogs = new WeakSet();
const boundDialogs = new WeakSet();
const popTimers = new WeakMap();
const activeDialogControls = new WeakMap();
const outsideHandlers = new WeakMap();

let supportsDisplayTransition;

function canTransitionDisplay() {
    if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
    if (typeof window === 'undefined' || !window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
        return false;
    }

    const probe = document.createElement('div');
    // Shorthand intentionally drops in browsers lacking allow-discrete; !important guards reduced-motion resets
    probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
    document.body.appendChild(probe);
    getComputedStyle(probe).display;
    probe.style.display = 'none';
    supportsDisplayTransition = getComputedStyle(probe).display === 'block';
    probe.remove();

    return supportsDisplayTransition;
}

export function supportsTopLayerExit() {
    return Boolean(
        typeof window !== 'undefined'
        && window.CSS?.supports?.('overlay', 'auto')
        && canTransitionDisplay()
    );
}

function isPointerOutsideDialog(event, dialog) {
    if (!dialog) return false;
    const r = dialog.getBoundingClientRect();
    if (r.width === 0 && r.height === 0) return false;
    return event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom;
}

function getAlpineData(el) {
    if (!el) return null;
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.$data === 'function') {
        try {
            return window.Alpine.$data(el);
        } catch {}
    }
    return el._x_dataStack?.[0] || null;
}

function getModalDialog(modalRoot) {
    if (!modalRoot) return { dialog: null, modalId: null, data: null };
    const data = getAlpineData(modalRoot);
    const modalId = data?.modalId || null;

    if (modalId) {
        const byId = document.getElementById(modalId);
        if (byId) return { dialog: byId, modalId, data };
    }

    const tpl = modalRoot.querySelector('template[data-teleport-template], template[x-teleport]');
    if (tpl?._x_teleport) {
        const dlg = tpl._x_teleport.matches?.('dialog')
            ? tpl._x_teleport
            : tpl._x_teleport.querySelector?.('dialog');
        if (dlg) return { dialog: dlg, modalId: dlg.id || modalId, data };
    }

    const inlineDlg = modalRoot.querySelector('dialog.vibe-modal');
    return { dialog: inlineDlg || null, modalId: inlineDlg?.id || modalId, data };
}

function findModalRoot(dialog, component = null, modalId = null) {
    if (!dialog) return null;
    const direct = dialog._x_teleportBack?.closest?.('.vibe-modal-root') || dialog.closest?.('.vibe-modal-root');
    if (direct) return direct;

    if (component?.el && modalId) {
        const roots = component.el.querySelectorAll('.vibe-modal-root');
        for (const el of roots) {
            if (getAlpineData(el)?.modalId === modalId) return el;
        }
    }

    return null;
}

function hasOpenAutoPopover() {
    if (typeof document === 'undefined') return false;
    try {
        return Boolean(document.querySelector('[popover]:not([popover="manual"]):popover-open'));
    } catch {
        return false;
    }
}

function getTopmostOpenModalDialog() {
    const dialogs = Array.from(document.querySelectorAll('dialog.vibe-modal[open]'));
    for (let i = dialogs.length - 1; i >= 0; i--) {
        const dlg = dialogs[i];
        if (!dlg.classList.contains('is-closing') && (typeof dlg.matches !== 'function' || dlg.matches(':modal'))) {
            return dlg;
        }
    }
    return null;
}

export function triggerDialogPop(dialog, state = null) {
    if (!dialog && !state) return;

    const targetState = state || getAlpineData(findModalRoot(dialog));
    const timerKey = dialog || targetState;

    if (timerKey) {
        clearTimeout(popTimers.get(timerKey));
    }

    const applyPop = () => {
        if (targetState) {
            targetState.isPopping = false;
            if ('isShaking' in targetState) targetState.isShaking = false;
        }
        if (dialog) {
            dialog.classList.remove('animate-vibe-dismiss-pop');
            void dialog.offsetWidth;
        }
        if (targetState) {
            targetState.isPopping = true;
        }
        if (dialog) {
            dialog.classList.add('animate-vibe-dismiss-pop');
            if (!VibeMotion.isReducedMotion()) {
                activeDialogControls.get(dialog)?.stop?.();
                const ctrl = VibeMotion.play(
                    dialog,
                    { scale: [1, 1.03, 0.99, 1] },
                    { duration: 0.28, ease: VibeMotion.EASE.outQuart },
                );
                activeDialogControls.set(dialog, ctrl);
            }
        }

        if (timerKey) {
            popTimers.set(timerKey, setTimeout(() => {
                if (targetState) {
                    targetState.isPopping = false;
                    if ('isShaking' in targetState) targetState.isShaking = false;
                }
                if (dialog) dialog.classList.remove('animate-vibe-dismiss-pop');
            }, 450));
        }
    };

    if (typeof requestAnimationFrame === 'function') {
        requestAnimationFrame(applyPop);
    } else {
        applyPop();
    }
}

export const triggerDialogShake = triggerDialogPop;

export function bindDialogInteractions(dialog, options = {}) {
    if (!dialog) return;

    outsideHandlers.set(dialog, options);

    if (boundDialogs.has(dialog)) return;
    boundDialogs.add(dialog);

    let pressedOutside = false;
    let lastPointerHandledAt = 0;

    const handleOutsideAction = () => {
        const current = outsideHandlers.get(dialog) || {};
        const isDismissible = current.dismissible !== undefined
            ? Boolean(current.dismissible)
            : dialog.getAttribute('closedby') !== 'none';

        if (!isDismissible) {
            if (typeof current.onBlockedDismiss === 'function') {
                current.onBlockedDismiss();
            } else {
                triggerDialogPop(dialog);
            }
            return;
        }

        if (!('closedBy' in HTMLDialogElement.prototype)) {
            if (typeof current.onDismiss === 'function') {
                current.onDismiss();
            } else if (typeof dialog.close === 'function') {
                dialog.close();
            }
        }
    };

    dialog.addEventListener('pointerdown', (e) => {
        pressedOutside = e.target === dialog && dialog.open && !dialog.classList.contains('is-closing') && isPointerOutsideDialog(e, dialog);
    });

    dialog.addEventListener('pointerup', (e) => {
        const wasPressedOutside = pressedOutside;
        pressedOutside = false;
        if (wasPressedOutside && e.target === dialog && dialog.open && !dialog.classList.contains('is-closing') && isPointerOutsideDialog(e, dialog)) {
            lastPointerHandledAt = Date.now();
            handleOutsideAction();
        }
    });

    dialog.addEventListener('pointercancel', () => {
        pressedOutside = false;
    });

    // Fallback for synthetic clicks dispatched without pointer events
    dialog.addEventListener('click', (e) => {
        if (Date.now() - lastPointerHandledAt <= 80) return;
        if (e.target !== dialog || !dialog.open || dialog.classList.contains('is-closing')) return;
        if (isPointerOutsideDialog(e, dialog)) {
            handleOutsideAction();
        }
    });
}

export function openDialog(dialog, options = {}) {
    if (!dialog) return;

    dialog.classList.remove('is-closing');
    if (dialog.style) {
        dialog.style.opacity = '';
        dialog.style.transform = '';
    }
    bindDialogInteractions(dialog, options);

    const animOption = options.animation;
    const motionEnabled = animOption !== false && animOption !== 'false' && animOption !== 'none';
    const normalizedAnim = animOption === true || animOption === 'auto' || !animOption ? 'fade-up' : animOption;
    const shouldWaapiEntry = motionEnabled && normalizedAnim !== 'pulse' && !VibeMotion.isReducedMotion() && typeof dialog.animate === 'function';

    if (shouldWaapiEntry || !motionEnabled) {
        dialog.classList.add('vibe-motion-managed');
    } else {
        dialog.classList.remove('vibe-motion-managed');
    }

    const isModalOpen = dialog.open && (typeof dialog.matches !== 'function' || dialog.matches(':modal'));
    if (!isModalOpen) {
        if (dialog.open && typeof dialog.close === 'function') {
            guardedDialogs.add(dialog);
            try {
                dialog.close();
            } catch {}
        }

        try {
            if ('returnValue' in dialog) {
                dialog.returnValue = '';
            }
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
        } catch {
            dialog.setAttribute('open', '');
        } finally {
            queueMicrotask(() => guardedDialogs.delete(dialog));
        }

        if (shouldWaapiEntry) {
            activeDialogControls.get(dialog)?.stop?.();
            const ctrl = normalizedAnim === 'fade-up'
                ? VibeMotion.play(dialog, { opacity: [0, 1], scale: [0.95, 1], y: [8, 0] }, { ...VibeMotion.SPRING.popover })
                : VibeMotion.preset(normalizedAnim, dialog);
            if (!ctrl || ctrl.length === 0) {
                dialog.classList.remove('vibe-motion-managed');
            }
            activeDialogControls.set(dialog, ctrl);

            try {
                dialog.animate([{ opacity: 0 }, { opacity: 1 }], {
                    duration: 220,
                    easing: 'ease-out',
                    fill: 'both',
                    pseudoElement: '::backdrop',
                });
            } catch {}
        }
    }

    if (options.autoFocus !== false) {
        setTimeout(() => {
            if (!dialog.open || !dialog.isConnected) return;
            const active = document.activeElement;
            if (active && active !== dialog && active !== document.body && dialog.contains(active)) return;
            const autoTarget = dialog.querySelector('[autofocus]');
            if (autoTarget && typeof autoTarget.focus === 'function') {
                autoTarget.focus();
                return;
            }
            const input = dialog.querySelector('input:not([type=hidden]):not([disabled]), textarea:not([disabled]), select:not([disabled])');
            if (input && typeof input.focus === 'function') input.focus();
        }, 60);
    }
}

export async function closeDialog(dialog, options = {}) {
    if (!dialog) return;
    if (!dialog.open && !dialog.hasAttribute('open')) {
        dialog.classList.remove('is-closing');
        options.onAfterClose?.();
        return;
    }

    const animOption = options.animation;
    const motionEnabled = animOption !== false && animOption !== 'false' && animOption !== 'none';
    const shouldMotionExit = motionEnabled && !VibeMotion.isReducedMotion() && typeof dialog.animate === 'function';
    let backdropAnim = null;

    if (shouldMotionExit || !supportsTopLayerExit()) {
        if (dialog.classList.contains('is-closing')) return;

        options.onBeforeClose?.();
        dialog.classList.add('is-closing');

        if (shouldMotionExit) {
            const rawOpacity = Number.parseFloat(typeof getComputedStyle === 'function' ? getComputedStyle(dialog).opacity : '1');
            const startOpacity = Number.isFinite(rawOpacity) && rawOpacity > 0 ? Math.min(1, rawOpacity) : 1;

            dialog.classList.add('vibe-motion-managed');
            activeDialogControls.get(dialog)?.stop?.();
            const exitCtrl = VibeMotion.play(
                dialog,
                { opacity: [startOpacity, 0], scale: [1, 0.96], y: [0, 8] },
                { duration: 0.38, ease: [0.4, 0, 0.2, 1], keepTransform: true },
            );
            activeDialogControls.set(dialog, exitCtrl);

            try {
                backdropAnim = dialog.animate([{ opacity: startOpacity }, { opacity: 0 }], {
                    duration: 380,
                    easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                    fill: 'forwards',
                    pseudoElement: '::backdrop',
                });
            } catch {}

            await Promise.race([
                Promise.allSettled([exitCtrl?.finished, backdropAnim?.finished].filter(Boolean)),
                new Promise((resolve) => setTimeout(resolve, 550)),
            ]);
        } else if (typeof dialog.getAnimations === 'function') {
            const animations = dialog.getAnimations().filter((a) => {
                const timing = a.effect?.getComputedTiming?.();
                return !timing || timing.iterations !== Infinity;
            });

            if (animations.length > 0) {
                await Promise.race([
                    Promise.allSettled(animations.map((a) => a.finished)),
                    new Promise((resolve) => setTimeout(resolve, 450)),
                ]);
            }
        }

        // Abort close if the modal was reopened while exiting
        if (!dialog.classList.contains('is-closing')) {
            try { backdropAnim?.cancel?.(); } catch {}
            if (dialog.style) {
                dialog.style.opacity = '';
                dialog.style.transform = '';
            }
            options.onAfterClose?.();
            return;
        }
    }

    // Close the top-layer dialog while .is-closing and final opacity: 0 are still active to avoid a 1-frame flash.
    if (dialog.open || dialog.hasAttribute('open')) {
        if (typeof dialog.close === 'function') {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
        }
    }

    try { backdropAnim?.cancel?.(); } catch {}
    dialog.classList.remove('is-closing', 'vibe-motion-managed');
    if (dialog.style) {
        dialog.style.opacity = '';
        dialog.style.transform = '';
    }

    if ('returnValue' in dialog) {
        dialog.returnValue = '';
    }

    options.onAfterClose?.();
}

function ensureTopLayerModal(dialog, modalRoot) {
    if (!dialog || !dialog.isConnected) return;

    const data = getAlpineData(modalRoot);
    if (data && data.open !== true) {
        data.open = true;
    }

    const isModalOpen = dialog.open && (typeof dialog.matches !== 'function' || dialog.matches(':modal'));
    if (isModalOpen) return;

    guardedDialogs.add(dialog);
    try {
        if (dialog.open && typeof dialog.close === 'function') {
            dialog.close();
        }
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }
    } catch {
        dialog.setAttribute('open', '');
    } finally {
        queueMicrotask(() => guardedDialogs.delete(dialog));
    }
}

function wasClosedByServer(dispatches, modalId) {
    return dispatches.some((evt) => {
        if (!evt || evt.name !== 'close-modal') return false;
        const target = extractEventTarget(evt.params);
        return target === modalId || target === '*' || !target;
    });
}

function setupLivewireModalMorphGuard() {
    if (typeof window === 'undefined' || !window.Livewire || window.Livewire.__vibeModalMorphGuardInitialized) return;
    window.Livewire.__vibeModalMorphGuardInitialized = true;

    window.Livewire.hook('morph.updating', ({ el, toEl }) => {
        if (!el || el.nodeType !== 1 || !toEl || toEl.nodeType !== 1) return;

        // Prevent Alpine MutationObserver from re-evaluating x-data on .vibe-modal-root when server props (like :show) change
        if (el.classList.contains('vibe-modal-root') && el._x_dataStack) {
            if (el.hasAttribute('x-data') && toEl.hasAttribute('x-data')) {
                toEl.setAttribute('x-data', el.getAttribute('x-data'));
            }
            const prevShow = el.getAttribute('vibe:show');
            const nextShow = toEl.getAttribute('vibe:show');
            if (prevShow !== null && nextShow !== null && prevShow !== nextShow) {
                const data = getAlpineData(el);
                if (data) {
                    if (nextShow === 'true') {
                        data.open = true;
                    } else if (typeof data.close === 'function') {
                        data.close();
                    } else {
                        data.open = false;
                    }
                }
            }
        }

        if (el.tagName === 'DIALOG' && el.classList.contains('vibe-modal') && el.open) {
            guardedDialogs.add(el);
            if (!toEl.hasAttribute('open')) {
                toEl.setAttribute('open', el.getAttribute('open') ?? '');
            }
            if (el.classList.contains('is-closing') && !toEl.classList.contains('is-closing')) {
                toEl.classList.add('is-closing');
            }
            if (el.classList.contains('animate-vibe-dismiss-pop') && !toEl.classList.contains('animate-vibe-dismiss-pop')) {
                toEl.classList.add('animate-vibe-dismiss-pop');
            }
            if (el.classList.contains('animate-vibe-shake') && !toEl.classList.contains('animate-vibe-shake')) {
                toEl.classList.add('animate-vibe-shake');
            }
        }
    });

    window.Livewire.hook('commit', ({ component, respond, succeed, fail }) => {
        const openBeforeCommit = [];

        respond(() => {
            const roots = component?.el?.querySelectorAll?.('.vibe-modal-root') || [];
            roots.forEach((root) => {
                const { dialog, modalId, data } = getModalDialog(root);
                if (!modalId) return;

                const isClosing = Boolean(dialog?.classList?.contains('is-closing') || data?.isClosing);
                const isOpen = Boolean((data ? data.open === true : dialog?.open === true) && !isClosing);
                if (!isOpen) return;

                if (dialog) guardedDialogs.add(dialog);
                openBeforeCommit.push({ modalId, dialog });
            });
        });

        succeed((response) => {
            if (openBeforeCommit.length === 0) return;

            const dispatches = Array.isArray(response?.effects?.dispatches)
                ? response.effects.dispatches
                : [];

            openBeforeCommit.forEach(({ modalId, dialog: prevDialog }) => {
                const dialog = document.getElementById(modalId) || (prevDialog?.isConnected ? prevDialog : null);
                if (!dialog) return;

                const root = findModalRoot(dialog, component, modalId);
                const data = getAlpineData(root);

                if (wasClosedByServer(dispatches, modalId) || data?.open === false) {
                    guardedDialogs.delete(dialog);
                    return;
                }

                ensureTopLayerModal(dialog, root);
                queueMicrotask(() => {
                    const currentDialog = document.getElementById(modalId) || (dialog.isConnected ? dialog : null);
                    if (!currentDialog) return;

                    guardedDialogs.delete(currentDialog);
                    const currentRoot = findModalRoot(currentDialog, component, modalId);
                    const currentData = getAlpineData(currentRoot);
                    if (!wasClosedByServer(dispatches, modalId) && currentData?.open !== false) {
                        ensureTopLayerModal(currentDialog, currentRoot);
                    }
                });
            });
        });

        fail(() => {
            openBeforeCommit.forEach(({ dialog }) => {
                if (dialog) guardedDialogs.delete(dialog);
            });
        });
    });
}

function initModalRuntime() {
    if (typeof window === 'undefined' || window.__vibeModalRuntimeInitialized) return;
    window.__vibeModalRuntimeInitialized = true;

    // Suppress native close events triggered solely by Livewire morphs or showModal() upgrades
    document.addEventListener('close', (e) => {
        const target = e.target;
        if (target?.tagName === 'DIALOG' && (guardedDialogs.has(target) || target.dataset?.vibeMorphGuard === '1')) {
            e.stopImmediatePropagation();
        }
    }, true);

    // Trigger pop on Escape when a non-dismissible dialog uses closedby="none" (which suppresses cancel)
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape' || e.defaultPrevented) return;
        if (hasOpenAutoPopover()) return;

        const topDialog = getTopmostOpenModalDialog();
        if (!topDialog || topDialog.getAttribute('closedby') !== 'none') return;

        const handler = outsideHandlers.get(topDialog);
        if (handler && handler.dismissible === false && typeof handler.onBlockedDismiss === 'function') {
            handler.onBlockedDismiss();
        } else {
            triggerDialogPop(topDialog);
        }
    });

    if (window.Livewire) {
        setupLivewireModalMorphGuard();
    } else {
        document.addEventListener('livewire:init', setupLivewireModalMorphGuard);
    }
}

export const VibeModalCore = {
    supportsTopLayerExit,
    bindDialogInteractions,
    triggerDialogPop,
    triggerDialogShake,
    openDialog,
    closeDialog,
};

if (typeof window !== 'undefined') {
    window.VibeModalCore = VibeModalCore;
    initModalRuntime();
    if (typeof window.dispatchEvent === 'function' && typeof CustomEvent === 'function') {
        window.dispatchEvent(new CustomEvent('vibe-modal-ready'));
    }
}
