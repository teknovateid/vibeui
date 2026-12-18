import * as React from 'react';

export interface UseFloatingPositionOptions {
    open: boolean;
    anchorRef: React.RefObject<HTMLElement | null>;
    floatingRef: React.RefObject<HTMLElement | null>;
    align?: 'start' | 'end' | 'center';
    placement?: 'auto' | 'top' | 'bottom';
    gap?: number;
    matchAnchorWidth?: boolean;
    /** Force fixed + top-layer positioning even without clipping ancestors (e.g. viewport collision flip). */
    forceViewportFixed?: boolean;
}

function hasClippingAncestor(el: HTMLElement | null): boolean {
    let p = el?.parentElement ?? null;
    while (p && p !== document.body && p !== document.documentElement) {
        const cs = window.getComputedStyle(p);
        if (/(auto|scroll|hidden|clip)/.test(`${cs.overflow}${cs.overflowX}${cs.overflowY}`)) {
            return true;
        }
        p = p.parentElement;
    }
    return false;
}

function resetFloatingElement(el: HTMLElement | null) {
    if (!el) return;
    const anyEl = el as HTMLElement & {
        _vibeFixed?: boolean;
        hidePopover?: () => void;
    };
    if (!anyEl._vibeFixed) return;
    if (typeof el.matches === 'function') {
        try {
            if (el.matches(':popover-open')) {
                anyEl.hidePopover?.();
            }
        } catch {
            // Ignore popover polyfill/browser guards
        }
    }
    el.removeAttribute('popover');
    el.style.position = '';
    el.style.inset = '';
    el.style.margin = '';
    el.style.top = '';
    el.style.left = '';
    el.style.width = '';
    el.style.minWidth = '';
    el.style.maxWidth = '';
    el.style.background = '';
    el.style.border = '';
    el.style.padding = '';
    el.style.overflow = '';
    anyEl._vibeFixed = false;
}

/**
 * Mirrors Blade's dropdown/select clipping-ancestor detection and Top Layer
 * `popover="manual"` escape so menus/selects/date-pickers inside `overflow-x-auto`
 * DataTables, Modals, and Sheets never clip and auto-flip cleanly near viewport edges.
 */
export function useFloatingPosition({
    open,
    anchorRef,
    floatingRef,
    align = 'start',
    placement = 'auto',
    gap = 6,
    matchAnchorWidth = false,
    forceViewportFixed = false,
}: UseFloatingPositionOptions) {
    const [flippedUp, setFlippedUp] = React.useState(false);

    const updatePosition = React.useCallback(() => {
        if (typeof window === 'undefined') return;
        const anchor = anchorRef.current;
        const floating = floatingRef.current as (HTMLElement & {
            _vibeFixed?: boolean;
            showPopover?: () => void;
            hidePopover?: () => void;
        }) | null;
        if (!anchor || !floating) return;

        const clipped = forceViewportFixed || hasClippingAncestor(anchor);
        const anchorRect = anchor.getBoundingClientRect();

        if (clipped) {
            floating.style.position = 'fixed';
            floating.style.inset = 'auto';
            floating.style.margin = '0';
            floating.style.background = 'transparent';
            floating.style.border = '0';
            floating.style.padding = '0';
            floating.style.overflow = 'visible';
            floating.style.maxWidth = 'calc(100vw - 16px)';
            if (matchAnchorWidth) {
                const targetW = anchorRect.width > 0 ? `${Math.round(anchorRect.width)}px` : '10rem';
                floating.style.width = targetW;
                floating.style.minWidth = anchorRect.width > 0 ? `${Math.max(Math.round(anchorRect.width), 160)}px` : '10rem';
            } else {
                floating.style.width = '';
            }

            if (Object.hasOwn(HTMLElement.prototype, 'popover') && typeof floating.showPopover === 'function') {
                if (floating.getAttribute('popover') !== 'manual') {
                    floating.setAttribute('popover', 'manual');
                }
                try {
                    if (!floating.matches(':popover-open')) {
                        floating.showPopover();
                    }
                } catch {
                    // Fallback gracefully when detached or blocked
                }
            }
            floating._vibeFixed = true;

            const menuRect = floating.getBoundingClientRect();
            const vw = window.innerWidth || 1024;
            const vh = window.innerHeight || 768;
            const spaceBelow = vh - anchorRect.bottom - 8;
            const spaceAbove = anchorRect.top - 8;

            const shouldOpenUp =
                placement === 'top'
                    ? spaceAbove >= menuRect.height || spaceAbove > spaceBelow
                    : placement === 'bottom'
                      ? false
                      : spaceBelow < menuRect.height + gap && spaceAbove > spaceBelow;

            const top = shouldOpenUp
                ? Math.max(8, anchorRect.top - gap - menuRect.height)
                : Math.min(Math.max(8, vh - menuRect.height - 8), anchorRect.bottom + gap);

            let left: number;
            if (align === 'end') {
                left = anchorRect.right - menuRect.width;
                if (left < 8) left = anchorRect.left;
            } else if (align === 'center') {
                left = anchorRect.left + (anchorRect.width - menuRect.width) / 2;
            } else {
                left = anchorRect.left;
                if (left + menuRect.width > vw - 8) left = anchorRect.right - menuRect.width;
            }
            left = Math.max(8, Math.min(left, Math.max(8, vw - menuRect.width - 8)));

            floating.style.top = `${Math.round(top)}px`;
            floating.style.left = `${Math.round(left)}px`;
            setFlippedUp(shouldOpenUp);
            return;
        }

        resetFloatingElement(floating);
        const menuRect = floating.getBoundingClientRect();
        const vh = window.innerHeight || 768;
        const spaceBelow = vh - anchorRect.bottom - 8;
        const spaceAbove = anchorRect.top - 8;
        const shouldOpenUp =
            placement === 'top'
                ? true
                : placement === 'bottom'
                  ? false
                  : spaceBelow < menuRect.height + gap && spaceAbove > spaceBelow;
        setFlippedUp(shouldOpenUp);
    }, [align, anchorRef, floatingRef, forceViewportFixed, gap, matchAnchorWidth, placement]);

    React.useLayoutEffect(() => {
        if (!open) {
            resetFloatingElement(floatingRef.current);
            setFlippedUp(false);
            return;
        }

        updatePosition();

        const onViewportChange = () => updatePosition();
        window.addEventListener('resize', onViewportChange, { passive: true });
        window.addEventListener('scroll', onViewportChange, { capture: true, passive: true });

        return () => {
            window.removeEventListener('resize', onViewportChange);
            window.removeEventListener('scroll', onViewportChange, { capture: true });
            resetFloatingElement(floatingRef.current);
        };
    }, [floatingRef, open, updatePosition]);

    return { flippedUp, updatePosition };
}
