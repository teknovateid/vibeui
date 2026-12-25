/**
 * Vibe UI - Tooltip & Toggletip Runtime
 * Single lightweight floating hint engine supporting both zero-wrapper
 * `vibe:tooltip="..."` attributes and `<vibe:tooltip>` rich/toggletip panels.
 * Compliant with WCAG 1.4.13 (dismissible, hoverable, persistent) & 3.2.1.
 */

const VIEWPORT_PADDING = 8;
const ARROW_EDGE_PADDING = 10;
const DEFAULT_OPEN_DELAY = 180;
const DEFAULT_CLOSE_DELAY = 100;
const ATTR_SELECTOR = '[vibe\\:tooltip]';
const RICH_TRIGGER_SELECTOR = '[vibe\\:tooltip\\:target]';

let initialized = false;
let singletonEl = null;
let activeTrigger = null;
let activePanel = null;
let activeIsToggletip = false;
let activeOwnedDescribedBy = false;
let openTimer = null;
let closeTimer = null;
let lastCloseAt = 0;
let attrObserver = null;
let supportsHintCache;

function supportsNativePopover() {
    return typeof HTMLElement !== 'undefined' && Object.hasOwn(HTMLElement.prototype, 'popover');
}

function supportsHintPopover() {
    if (supportsHintCache !== undefined) return supportsHintCache;
    if (!supportsNativePopover() || typeof document === 'undefined') {
        supportsHintCache = false;
        return false;
    }
    const probe = document.createElement('div');
    probe.popover = 'hint';
    supportsHintCache = probe.popover === 'hint';
    return supportsHintCache;
}

function clamp(value, min, max) {
    return Math.max(min, Math.min(value, Math.max(min, max)));
}

function normalizeText(value) {
    return String(value ?? '').replace(/\s+/g, ' ').trim();
}

function getAccessibleName(el) {
    if (!el) return '';
    const labelledBy = el.getAttribute('aria-labelledby');
    if (labelledBy) {
        return normalizeText(
            labelledBy
                .split(/\s+/)
                .map((id) => document.getElementById(id)?.textContent || '')
                .join(' '),
        );
    }
    const ariaLabel = el.getAttribute('aria-label');
    if (ariaLabel) return normalizeText(ariaLabel);
    return normalizeText(el.textContent || '');
}

function clearTimers() {
    clearTimeout(openTimer);
    clearTimeout(closeTimer);
    openTimer = null;
    closeTimer = null;
}

function disconnectObserver() {
    if (attrObserver) {
        attrObserver.disconnect();
        attrObserver = null;
    }
}

function ensureSingleton() {
    if (singletonEl && singletonEl.isConnected) return singletonEl;
    const el = document.createElement('div');
    el.id = 'vibe-tooltip-singleton';
    el.className = 'vibe-tooltip-panel fixed';
    el.setAttribute('role', 'tooltip');
    el.setAttribute('popover', supportsHintPopover() ? 'hint' : 'manual');
    el.hidden = true;

    const surface = document.createElement('div');
    surface.className = 'vibe-tooltip-surface';
    const textNode = document.createElement('span');
    textNode.className = 'vibe-tooltip-text';
    const arrow = document.createElement('span');
    arrow.className = 'vibe-tooltip-arrow';
    arrow.setAttribute('aria-hidden', 'true');

    surface.append(textNode, arrow);
    el.appendChild(surface);

    // WCAG 1.4.13 Hoverable: moving pointer onto tooltip keeps it open
    el.addEventListener('pointerenter', () => {
        clearTimeout(closeTimer);
        closeTimer = null;
    });
    el.addEventListener('pointerleave', () => {
        scheduleClose(DEFAULT_CLOSE_DELAY);
    });

    document.body.appendChild(el);
    singletonEl = el;
    return el;
}

function positionPanel(trigger, panel, preferredPosition = 'top', offset = 6, hasArrow = true) {
    if (!trigger || !panel) return;
    const tr = trigger.getBoundingClientRect();
    const vw = window.innerWidth || 1024;
    const vh = window.innerHeight || 768;
    const gap = Number.isFinite(Number(offset)) ? Number(offset) : 6;

    panel.style.position = 'fixed';
    panel.style.inset = 'auto';
    panel.style.margin = '0';
    panel.style.maxWidth = `calc(100vw - ${VIEWPORT_PADDING * 2}px)`;

    const pr = panel.getBoundingClientRect();
    const space = {
        top: tr.top - VIEWPORT_PADDING,
        bottom: vh - tr.bottom - VIEWPORT_PADDING,
        left: tr.left - VIEWPORT_PADDING,
        right: vw - tr.right - VIEWPORT_PADDING,
    };

    let side = ['top', 'bottom', 'left', 'right'].includes(preferredPosition) ? preferredPosition : 'top';
    if (side === 'top' && space.top < pr.height + gap && space.bottom > space.top) side = 'bottom';
    else if (side === 'bottom' && space.bottom < pr.height + gap && space.top > space.bottom) side = 'top';
    else if (side === 'left' && space.left < pr.width + gap && space.right > space.left) side = 'right';
    else if (side === 'right' && space.right < pr.width + gap && space.left > space.right) side = 'left';

    let top = 0;
    let left = 0;
    if (side === 'top' || side === 'bottom') {
        top = clamp(side === 'top' ? tr.top - gap - pr.height : tr.bottom + gap, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
        left = clamp(tr.left + (tr.width - pr.width) / 2, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
    } else {
        left = clamp(side === 'left' ? tr.left - gap - pr.width : tr.right + gap, VIEWPORT_PADDING, vw - pr.width - VIEWPORT_PADDING);
        top = clamp(tr.top + (tr.height - pr.height) / 2, VIEWPORT_PADDING, vh - pr.height - VIEWPORT_PADDING);
    }

    panel.style.top = `${Math.round(top)}px`;
    panel.style.left = `${Math.round(left)}px`;
    panel.dataset.placement = side;

    const arrow = panel.querySelector('.vibe-tooltip-arrow');
    if (arrow) {
        arrow.style.display = hasArrow ? '' : 'none';
        if (hasArrow) {
            const arrowX = clamp(tr.left + tr.width / 2 - left, ARROW_EDGE_PADDING, pr.width - ARROW_EDGE_PADDING);
            const arrowY = clamp(tr.top + tr.height / 2 - top, ARROW_EDGE_PADDING, pr.height - ARROW_EDGE_PADDING);
            panel.style.setProperty('--vibe-tooltip-arrow-x', `${Math.round(arrowX)}px`);
            panel.style.setProperty('--vibe-tooltip-arrow-y', `${Math.round(arrowY)}px`);
        }
    }
}

function showPanelElement(panel) {
    panel.hidden = false;
    panel.removeAttribute('data-closing');
    if (supportsNativePopover() && typeof panel.showPopover === 'function') {
        try {
            if (!panel.matches(':popover-open')) {
                panel.showPopover();
            }
        } catch {
            // Fallback gracefully when detached
        }
    }
    panel.setAttribute('data-open', 'true');
}

function hideActive(markCooldown = true) {
    clearTimers();
    disconnectObserver();

    if (activeTrigger && activeOwnedDescribedBy && activePanel?.id) {
        const ids = (activeTrigger.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== activePanel.id);
        if (ids.length) activeTrigger.setAttribute('aria-describedby', ids.join(' '));
        else activeTrigger.removeAttribute('aria-describedby');
    }

    if (activeTrigger && activeIsToggletip) {
        activeTrigger.setAttribute('aria-expanded', 'false');
    }

    if (activePanel) {
        activePanel.removeAttribute('data-open');
        if (supportsNativePopover() && typeof activePanel.hidePopover === 'function') {
            try {
                if (activePanel.matches(':popover-open')) activePanel.hidePopover();
            } catch {
                // Ignore detached guards
            }
        }
        activePanel.hidden = true;
    }

    activeTrigger = null;
    activePanel = null;
    activeIsToggletip = false;
    activeOwnedDescribedBy = false;
    if (markCooldown) lastCloseAt = Date.now();
}

function scheduleClose(delay = DEFAULT_CLOSE_DELAY) {
    clearTimeout(openTimer);
    openTimer = null;
    clearTimeout(closeTimer);
    closeTimer = setTimeout(() => hideActive(true), delay);
}

function syncTriggerAria(trigger, panel, text, isToggletip) {
    activeOwnedDescribedBy = false;
    if (!trigger || !panel?.id) return;

    if (isToggletip) {
        trigger.setAttribute('aria-expanded', 'true');
        return;
    }

    // Avoid double-reading when tooltip text duplicates accessible name
    const name = getAccessibleName(trigger);
    if (name && normalizeText(text) === name) return;
    if (trigger.hasAttribute('aria-describedby')) return;

    trigger.setAttribute('aria-describedby', panel.id);
    activeOwnedDescribedBy = true;
}

function openForAttributeTrigger(trigger) {
    if (!trigger || trigger.hasAttribute('vibe:tooltip:disabled')) return;
    const text = normalizeText(trigger.getAttribute('vibe:tooltip'));
    if (!text) return;

    if (activeTrigger === trigger && activePanel === singletonEl && !singletonEl.hidden) {
        return;
    }

    hideActive(false);

    const panel = ensureSingleton();
    const textNode = panel.querySelector('.vibe-tooltip-text');
    if (textNode) textNode.textContent = text;
    panel.dataset.variant = trigger.getAttribute('vibe:tooltip:variant') || 'default';

    const position = trigger.getAttribute('vibe:tooltip:position') || 'top';
    const offset = trigger.getAttribute('vibe:tooltip:offset') ?? '6';
    const hasArrow = trigger.getAttribute('vibe:tooltip:arrow') !== 'false';

    activeTrigger = trigger;
    activePanel = panel;
    activeIsToggletip = false;

    showPanelElement(panel);
    positionPanel(trigger, panel, position, offset, hasArrow);
    syncTriggerAria(trigger, panel, text, false);

    // Keep tooltip text live when Alpine updates vibe:tooltip (e.g. Copy -> Copied!)
    if (typeof MutationObserver !== 'undefined') {
        attrObserver = new MutationObserver(() => {
            if (activeTrigger !== trigger || activePanel !== panel) return;
            const nextText = normalizeText(trigger.getAttribute('vibe:tooltip'));
            if (!nextText) {
                hideActive(false);
                return;
            }
            if (textNode) textNode.textContent = nextText;
            positionPanel(trigger, panel, position, offset, hasArrow);
        });
        attrObserver.observe(trigger, { attributes: true, attributeFilter: ['vibe:tooltip'] });
    }
}

function openForRichTrigger(trigger, isToggletip = false) {
    const targetId = trigger?.getAttribute('vibe:tooltip:target');
    if (!targetId) return;
    const panel = document.getElementById(targetId);
    if (!panel) return;

    if (activeTrigger === trigger && activePanel === panel && !panel.hidden) return;
    hideActive(false);

    if (isToggletip && !supportsHintPopover()) {
        panel.setAttribute('popover', 'auto');
    }

    const position = panel.getAttribute('data-preferred-placement') || 'top';
    const offset = panel.getAttribute('data-offset') ?? '6';
    const hasArrow = panel.getAttribute('data-arrow') !== 'false';

    activeTrigger = trigger;
    activePanel = panel;
    activeIsToggletip = isToggletip;

    showPanelElement(panel);
    positionPanel(trigger, panel, position, offset, hasArrow);
    syncTriggerAria(trigger, panel, panel.textContent || '', isToggletip);
}

function scheduleOpen(trigger, isRich, isToggletip = false) {
    clearTimeout(closeTimer);
    closeTimer = null;
    clearTimeout(openTimer);

    const rawDelay = isRich
        ? Number(document.getElementById(trigger.getAttribute('vibe:tooltip:target'))?.getAttribute('data-delay'))
        : Number(trigger.getAttribute('vibe:tooltip:delay'));
    const warm = activePanel !== null || Date.now() - lastCloseAt < 300;
    const delay = warm ? 0 : (Number.isFinite(rawDelay) && rawDelay >= 0 ? rawDelay : DEFAULT_OPEN_DELAY);

    const run = () => {
        if (!trigger.isConnected) return;
        if (isRich) openForRichTrigger(trigger, isToggletip);
        else openForAttributeTrigger(trigger);
    };

    if (delay === 0) run();
    else openTimer = setTimeout(run, delay);
}

function findTrigger(target) {
    if (!target || typeof target.closest !== 'function') return null;
    const rich = target.closest(RICH_TRIGGER_SELECTOR);
    if (rich) return { el: rich, isRich: true, isToggletip: rich.hasAttribute('vibe:tooltip:toggletip') };
    const attr = target.closest(ATTR_SELECTOR);
    if (attr) return { el: attr, isRich: false, isToggletip: false };
    return null;
}

export function initVibeTooltip() {
    if (initialized || typeof document === 'undefined') return;
    initialized = true;

    // Fallback: switch toggletips to popover="auto" in browsers lacking popover="hint"
    if (supportsNativePopover() && !supportsHintPopover()) {
        document.addEventListener('beforetoggle', (event) => {
            const target = event.target;
            if (event.newState === 'open' && target?.getAttribute?.('popover') === 'hint' && target.hasAttribute('data-toggletip')) {
                target.setAttribute('popover', 'auto');
            }
        }, true);
    }

    document.addEventListener('pointerover', (event) => {
        if (event.pointerType === 'touch') return;
        if (activePanel && activePanel.contains(event.target)) {
            clearTimeout(closeTimer);
            closeTimer = null;
            return;
        }
        const match = findTrigger(event.target);
        if (!match || match.el === activeTrigger) return;
        scheduleOpen(match.el, match.isRich, match.isToggletip);
    });

    document.addEventListener('pointerout', (event) => {
        if (!activeTrigger && !openTimer) return;
        const next = event.relatedTarget;
        if (next && (activeTrigger?.contains(next) || activePanel?.contains(next))) return;
        const match = findTrigger(event.target);
        if (match) {
            if (activeIsToggletip) return;
            scheduleClose(DEFAULT_CLOSE_DELAY);
        }
    });

    document.addEventListener('focusin', (event) => {
        const match = findTrigger(event.target);
        if (!match) return;
        // WCAG 3.2.1: open without ever moving focus inside the tooltip
        scheduleOpen(match.el, match.isRich, match.isToggletip);
    });

    document.addEventListener('focusout', (event) => {
        if (!activeTrigger) return;
        const next = event.relatedTarget;
        if (next && (activeTrigger.contains(next) || activePanel?.contains(next))) return;
        scheduleClose(60);
    });

    document.addEventListener('click', (event) => {
        const match = findTrigger(event.target);
        if (match?.isToggletip) {
            event.preventDefault();
            if (activeTrigger === match.el && activePanel && !activePanel.hidden) {
                hideActive(true);
            } else {
                openForRichTrigger(match.el, true);
            }
            return;
        }
        if (activeIsToggletip && activePanel && !activePanel.contains(event.target) && !activeTrigger?.contains(event.target)) {
            hideActive(true);
        }
    });

    // WCAG 1.4.13: Dismissible via Escape without moving focus
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && activePanel && !activePanel.hidden) {
            hideActive(true);
        }
    });

    window.addEventListener('scroll', () => {
        if (activeTrigger && activePanel && !activePanel.hidden) {
            const isRich = activeTrigger.hasAttribute('vibe:tooltip:target');
            const position = isRich
                ? (activePanel.getAttribute('data-preferred-placement') || 'top')
                : (activeTrigger.getAttribute('vibe:tooltip:position') || 'top');
            const offset = isRich
                ? (activePanel.getAttribute('data-offset') ?? '6')
                : (activeTrigger.getAttribute('vibe:tooltip:offset') ?? '6');
            const hasArrow = isRich
                ? (activePanel.getAttribute('data-arrow') !== 'false')
                : (activeTrigger.getAttribute('vibe:tooltip:arrow') !== 'false');
            positionPanel(activeTrigger, activePanel, position, offset, hasArrow);
        }
    }, { capture: true, passive: true });

    window.addEventListener('resize', () => {
        if (activeTrigger && activePanel && !activePanel.hidden) {
            hideActive(false);
        }
    }, { passive: true });

    document.addEventListener('livewire:navigating', () => {
        hideActive(false);
    });
}

if (typeof window !== 'undefined') {
    window.VibeTooltip = {
        init: initVibeTooltip,
        hide: () => hideActive(false),
    };
    initVibeTooltip();
}
