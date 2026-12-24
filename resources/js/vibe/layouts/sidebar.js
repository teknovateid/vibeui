/**
 * Vibe UI - Modern Sidebar Layout Assets (sidebar)
 * Handles sidebar shell root state syncing, shortcut integration,
 * and right-edge scrollbar offset alignment for overlay sheets.
 */
import { registerLayoutHook, syncSidebarLayoutState } from './core';

function syncMainScrollbarOffset() {
    if (typeof document === 'undefined') return;

    (document.body?.querySelectorAll('.layout-sidebar') || []).forEach((root) => {
        if (root._vibeScrollbarSyncCleanup) {
            root._vibeScrollbarSyncCleanup();
        }

        const frame = root.querySelector('.shell-frame');
        const scrollEl = root.querySelector('.scroll-main');
        if (!frame || !scrollEl) {
            root.style.removeProperty('--vibe-scrollbar-width');
            return;
        }

        const update = () => {
            const touchesRight = Math.abs(frame.getBoundingClientRect().right - scrollEl.getBoundingClientRect().right) < 2;
            const sbWidth = touchesRight ? Math.max(0, scrollEl.offsetWidth - scrollEl.clientWidth) : 0;
            root.style.setProperty('--vibe-scrollbar-width', `${sbWidth}px`);
        };

        update();

        if (typeof ResizeObserver !== 'undefined') {
            const ro = new ResizeObserver(update);
            ro.observe(scrollEl);
            if (scrollEl.firstElementChild) {
                ro.observe(scrollEl.firstElementChild);
            }
            root._vibeScrollbarSyncCleanup = () => {
                ro.disconnect();
                delete root._vibeScrollbarSyncCleanup;
            };
        } else {
            window.addEventListener('resize', update, { passive: true });
            root._vibeScrollbarSyncCleanup = () => {
                window.removeEventListener('resize', update);
                delete root._vibeScrollbarSyncCleanup;
            };
        }
    });
}

if (typeof document !== 'undefined' && !window.__vibeSidebarScrollbarCleanup) {
    window.__vibeSidebarScrollbarCleanup = true;
    document.addEventListener('livewire:navigating', () => {
        (document.body?.querySelectorAll('.layout-sidebar') || []).forEach((root) => {
            root._vibeScrollbarSyncCleanup?.();
        });
    });
}

registerLayoutHook('__vibeSidebarModernHook', () => {
    syncSidebarLayoutState('.layout-sidebar');
    syncMainScrollbarOffset();
});
