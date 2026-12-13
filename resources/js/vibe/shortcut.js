/**
 * VibeUI Keyboard Shortcut Engine & Registry
 *
 * Add shortcuts quickly via:
 *   VibeShortcut.add('Mod+Shift+E', () => exportCsv(), 'Export CSV')
 *   VibeShortcut.register({ id: 'save', keys: ['Mod', 's'], fallbackTitle: 'Save', action: fn })
 */

(function () {
    'use strict';

    const SHIFTED_SYMBOLS = new Set(['/', '?', '+', '{', '}', '|', ':', '"', '<', '>', '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '~', '_']);
    const DEFAULT_CATEGORIES = ['global', 'crud'];
    const INTERACTIVE_NAV_SELECTOR = '[role="tab"], [role="tablist"], [role="slider"], input[type="range"], [role="spinbutton"], [role="combobox"], [role="listbox"], [role="menu"], [role="menuitem"], [role="option"], [role="radio"], [role="treeitem"], [role="toolbar"], [vibe\\:todo\\:item], [vibe\\:swipe], .vibe-image-zoom, [vibe\\:image], video, audio';
    const SEARCH_SELECTOR = 'input[vibe\\:shortcut\\:search]:not([disabled]), [vibe\\:shortcut\\:search] input:not([disabled]), input.search-data:not([disabled]), .vibe-datatable-root input[wire\\:model*="search"]:not([disabled])';
    const PREV_PAGE_SELECTOR = '[vibe\\:shortcut\\:prev-page]:not([disabled]):not([aria-disabled="true"]), .vibe-datatable-root button[wire\\:click*="previousPage"]:not([disabled]), .vibe-datatable-root button[wire\\:click*="previousCursor"]:not([disabled]), .vibe-datatable-root [rel="prev"]:not([disabled]):not([aria-disabled="true"])';
    const NEXT_PAGE_SELECTOR = '[vibe\\:shortcut\\:next-page]:not([disabled]):not([aria-disabled="true"]), .vibe-datatable-root button[wire\\:click*="nextPage"]:not([disabled]), .vibe-datatable-root button[wire\\:click*="nextCursor"]:not([disabled]), .vibe-datatable-root [rel="next"]:not([disabled]):not([aria-disabled="true"])';
    const ADD_SELECTOR = '[vibe\\:shortcut\\:add]:not([disabled]), .vibe-btn-add:not([disabled])';
    const PRINT_SELECTOR = '[vibe\\:shortcut\\:print]:not([disabled]), #print-button:not([disabled])';
    const CODE_KEY_MAP = { Slash: '/', BracketLeft: '[', BracketRight: ']', Space: 'space' };
    const KEY_LABELS = {
        control: 'Ctrl', ctrl: 'Ctrl', meta: '⌘', cmd: '⌘', shift: 'Shift', plus: '+', space: 'Space',
        arrowleft: '←', arrowright: '→', arrowup: '↑', arrowdown: '↓',
        escape: 'Esc', esc: 'Esc', delete: 'Delete', del: 'Delete', backspace: 'Backspace', enter: 'Enter',
    };

    const isMacPlatform = () => /mac|iphone|ipad|ipod/i.test(navigator.userAgentData?.platform || navigator.platform || '');

    const t = (path, fallback = '') => {
        const val = path.split('.').reduce((cur, k) => (cur && typeof cur === 'object' && k in cur ? cur[k] : undefined), window.VibeShortcutI18n);
        return typeof val === 'string' && val.length > 0 ? val : fallback;
    };

    const isVisibleElement = (el) => {
        if (!el || typeof el.getBoundingClientRect !== 'function') return false;
        const style = window.getComputedStyle(el);
        return style.display !== 'none' && style.visibility !== 'hidden' && (el.offsetWidth > 0 || el.offsetHeight > 0 || el.getClientRects().length > 0);
    };

    const findVisibleElement = (selector, root = document) => Array.from(root?.querySelectorAll(selector) || []).find(isVisibleElement) || null;
    const isInputElement = (el) => Boolean(el && (el.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(el.tagName) || el.closest?.('[contenteditable="true"], [role="textbox"], [role="searchbox"]')));
    function isInteractiveNavigationTarget(el) {
        return Boolean(el?.closest?.(INTERACTIVE_NAV_SELECTOR));
    }
    const isDialogElementOpen = (el) => Boolean(el && (el.tagName === 'DIALOG' ? (el.open || el.hasAttribute('open')) : isVisibleElement(el)));
    const escapeAttr = (v) => (typeof CSS !== 'undefined' && CSS.escape ? CSS.escape(String(v)) : String(v).replace(/["\\]/g, '\\$&'));

    function findSidebarId() {
        const customId = document.querySelector('.layout-root[vibe\\:sidebar\\:id]')?.getAttribute('vibe:sidebar:id');
        if (customId && document.getElementById(customId)) return customId;
        if (document.getElementById('sidebar-menu')) return 'sidebar-menu';
        return document.querySelector('.vibe-sheet-sidebar[id]')?.id || null;
    }

    const getVisibleAlerts = () => {
        const container = document.getElementById('vibe-alert-container');
        return container ? Array.from(container.querySelectorAll('[role="alertdialog"]')).filter(isVisibleElement) : [];
    };

    const getOpenModals = (excludeShortcutModal = false) =>
        Array.from(document.querySelectorAll('dialog.vibe-modal[open], dialog.vibe-modal-container[open], dialog[open]:not(.vibe-modal), .vibe-modal-container:not(dialog)'))
            .filter((el) => !(excludeShortcutModal && el.id === 'shortcut-list-modal') && isDialogElementOpen(el) && isVisibleElement(el));

    const isShortcutModalOpen = () => {
        const el = document.getElementById('shortcut-list-modal');
        return (el && isDialogElementOpen(el)) || Boolean(window.VibeModal?.isOpen?.('shortcut-list-modal'));
    };

    const getExpandedOverlaySheets = () =>
        Array.from(document.querySelectorAll('.vibe-sheet.is-expanded.vibe-sheet-fixed, .vibe-sheet.is-expanded.vibe-sheet-absolute')).filter(isVisibleElement);

    const hasOpenDropdownOrPopover = () =>
        Boolean(findVisibleElement('[role="menu"], [role="listbox"], .flatpickr-calendar.open') || document.querySelector('[role="combobox"][aria-expanded="true"]'));

    const isBlockingOverlayOpen = () => Boolean(
        getVisibleAlerts().length || getOpenModals(true).length || getExpandedOverlaySheets().length ||
        hasOpenDropdownOrPopover() || Boolean(window.Alpine?.store?.('vibeLightbox')?.isOpen)
    );

    function findFormSubmitControl(form) {
        if (!form) return null;
        const inner = findVisibleElement('button[type="submit"]:not([disabled]), button:not([type]):not([disabled]), input[type="submit"]:not([disabled])', form);
        if (inner || !form.id) return inner;
        const fid = escapeAttr(form.id);
        return findVisibleElement(`button[form="${fid}"][type="submit"]:not([disabled]), button[form="${fid}"]:not([type]):not([disabled]), input[form="${fid}"][type="submit"]:not([disabled])`);
    }

    const isPrintableForm = (form) => Boolean(
        form && !form.hasAttribute('vibe:shortcut:ignore') && form.getAttribute('role') !== 'search' &&
        isVisibleElement(form) && !form.closest('#global-search-modal, #shortcut-list-modal') && findFormSubmitControl(form)
    );

    function findActiveForm() {
        for (const container of [...getOpenModals(), ...getExpandedOverlaySheets()].reverse()) {
            if (container.id === 'shortcut-list-modal' || container.id === 'global-search-modal') continue;
            const form = findVisibleElement('form', container);
            if (isPrintableForm(form)) return form;
        }
        const focusedForm = document.activeElement?.closest?.('form');
        return isPrintableForm(focusedForm) ? focusedForm : Array.from(document.querySelectorAll('main form, form')).find(isPrintableForm) || null;
    }

    const getActiveSearchTarget = () => findVisibleElement(SEARCH_SELECTOR, getOpenModals(true).at(-1) || document);
    const findActivePrintButton = () => {
        for (const modal of getOpenModals(true).reverse()) {
            const btn = findVisibleElement(PRINT_SELECTOR, modal);
            if (btn) return btn;
        }
        return findVisibleElement(PRINT_SELECTOR);
    };
    const findBackTarget = () => findVisibleElement('[vibe\\:shortcut\\:back]:not([disabled])') || document.querySelector('[vibe\\:shortcut\\:back][href]');

    function navigateBackWithTarget(el) {
        if (!el) return;
        if (el.tagName === 'A' && el.href && !isVisibleElement(el)) {
            window.Livewire?.navigate && el.hasAttribute('wire:navigate') ? window.Livewire.navigate(el.href) : (window.location.href = el.href);
            return;
        }
        el.click();
    }

    function canGoHistoryBack() {
        if (window.history.length <= 1) return false;
        if (!document.referrer) return true;
        try { return new URL(document.referrer).origin === window.location.origin; } catch { return false; }
    }

    function showToast(message, type = 'info', title = null) {
        if (!message) return;
        if (window.$vibe?.toast?.[type]) return void window.$vibe.toast[type](message, title);
        window.dispatchEvent(new CustomEvent('toast', { detail: { type, title, message } }));
    }

    // ─── Key Parsing, Matching & Formatting ───────────────────────────────────
    const parseCombo = (combo) => {
        if (Array.isArray(combo)) return combo;
        const s = String(combo || '').trim();
        return s === '+' ? ['+'] : s.split('+').map((part) => part.trim()).filter(Boolean);
    };

    function normalizeEventCode(event) {
        const code = event.code || '';
        if (/^Key[A-Z]$/.test(code)) return code.slice(3).toLowerCase();
        if (/^Digit[0-9]$/.test(code)) return code.slice(5);
        return CODE_KEY_MAP[code] || '';
    }

    const TOKEN_ALIASES = { ctrl: 'control', cmd: 'meta', command: 'meta', esc: 'escape', del: 'delete', plus: '+' };
    const normalizeToken = (token) => {
        const lower = String(token).toLowerCase();
        return lower === 'mod' ? (isMacPlatform() ? 'meta' : 'control') : (TOKEN_ALIASES[lower] || lower);
    };

    function matchesCombo(event, combo) {
        if (!Array.isArray(combo) || !combo.length) return false;
        let ctrl = false, meta = false, alt = false, shift = false, target = null;
        for (const raw of combo) {
            const k = normalizeToken(raw);
            if (k === 'control') ctrl = true;
            else if (k === 'meta') meta = true;
            else if (k === 'alt') alt = true;
            else if (k === 'shift') shift = true;
            else target = k;
        }
        if (!target || event.ctrlKey !== ctrl || event.metaKey !== meta || event.altKey !== alt) return false;
        if (shift ? !event.shiftKey : (event.shiftKey && !SHIFTED_SYMBOLS.has(target))) return false;

        const key = event.key === ' ' ? 'space' : String(event.key || '').toLowerCase();
        if (key === target) return true;
        return (alt || ctrl || meta) && normalizeEventCode(event) === target;
    }

    const formatKeyToken = (token) => {
        const k = String(token).toLowerCase();
        if (k === 'mod') return isMacPlatform() ? '⌘' : 'Ctrl';
        if (k === 'alt') return isMacPlatform() ? '⌥' : 'Alt';
        return KEY_LABELS[k] || String(token).toUpperCase();
    };
    const formatComboDisplay = (combo) => (Array.isArray(combo) ? combo.map(formatKeyToken) : []);

    // ─── Shortcut Normalization & Default Shortcuts Registry ──────────────────
    const CUSTOM_CATEGORIES = new Map();

    const defineShortcut = (def) => ({
        id: def.id,
        category: def.category || 'global',
        keys: parseCombo(def.keys),
        altKeys: (def.altKeys || []).map(parseCombo),
        triggerInInputs: def.triggerInInputs ?? false,
        allowWhenShortcutModalOpen: Boolean(def.allowWhenShortcutModalOpen),
        allowRepeat: Boolean(def.allowRepeat),
        preventDefault: def.preventDefault !== false,
        canQuickRun: Boolean(def.canQuickRun),
        fallbackTitle: def.fallbackTitle || def.title || def.id,
        fallbackDescription: def.fallbackDescription || def.description || '',
        available: def.available || (() => true),
        action: typeof def.action === 'function' ? def.action : () => {},
    });

    const SHORTCUT_DEFINITIONS = [
        // Global & Navigation
        {
            id: 'help', keys: 'F1', altKeys: ['?'],
            triggerInInputs: (_, idx) => idx === 0, allowWhenShortcutModalOpen: true,
            fallbackTitle: 'Keyboard Shortcuts', fallbackDescription: 'Open or close the keyboard shortcuts list modal.',
            action: () => toggleShortcutModal(),
        },
        {
            id: 'search', keys: 'Mod+k', altKeys: ['Mod+/'],
            triggerInInputs: true, allowWhenShortcutModalOpen: true, canQuickRun: true,
            fallbackTitle: 'Quick Search (Command Palette)', fallbackDescription: 'Open or toggle the global search modal.',
            available: () => Boolean(document.getElementById('global-search-modal')),
            action: () => {
                if (isShortcutModalOpen()) closeShortcutModal();
                const el = document.getElementById('global-search-modal');
                if (el && isDialogElementOpen(el)) {
                    window.dispatchEvent(new CustomEvent('close-modal', { detail: 'global-search-modal' }));
                    return;
                }
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'global-search-modal' }));
            },
        },
        {
            id: 'sidebar', keys: 'Mod+b', canQuickRun: true,
            fallbackTitle: 'Toggle Navigation Sidebar', fallbackDescription: 'Show or collapse the main navigation sidebar.',
            available: () => Boolean(findSidebarId()),
            action: () => {
                const id = findSidebarId();
                if (!id) return;
                window.$vibe?.sheet ? window.$vibe.sheet(id).toggle() : window.dispatchEvent(new CustomEvent('toggle-sheet', { detail: id }));
            },
        },
        {
            id: 'theme', keys: 'Mod+d', canQuickRun: true,
            fallbackTitle: 'Toggle Light / Dark Theme', fallbackDescription: 'Switch between light and dark appearance mode.',
            action: (e) => (window.VibeTheme?.toggle ? window.VibeTheme.toggle(e) : document.documentElement.classList.toggle('dark')),
        },
        {
            id: 'fullscreen', keys: 'F11', triggerInInputs: true, canQuickRun: true,
            fallbackTitle: 'Toggle Fullscreen Mode', fallbackDescription: 'Enter or exit browser fullscreen mode.',
            available: () => Boolean(document.documentElement.requestFullscreen || document.exitFullscreen),
            action: () => (!document.fullscreenElement ? document.documentElement.requestFullscreen?.() : document.exitFullscreen?.())?.catch?.(() => {}),
        },
        {
            id: 'back', keys: 'Backspace', altKeys: ['Alt+ArrowLeft'],
            fallbackTitle: 'Previous Page (Back)', fallbackDescription: 'Return to the previous page outside text inputs.',
            available: () => !isBlockingOverlayOpen() && !isInteractiveNavigationTarget(document.activeElement) && (Boolean(findBackTarget()) || canGoHistoryBack()),
            action: () => {
                const target = findBackTarget();
                if (target) navigateBackWithTarget(target);
                else if (canGoHistoryBack()) window.history.back();
            },
        },
        {
            id: 'forward', keys: 'Shift+Backspace', altKeys: ['Alt+ArrowRight'],
            fallbackTitle: 'Next Page (Forward)', fallbackDescription: 'Step forward in browser page history.',
            available: () => !isBlockingOverlayOpen() && !isInteractiveNavigationTarget(document.activeElement) && window.history.length > 1,
            action: () => window.history.forward(),
        },
        {
            id: 'close_overlay', keys: 'Escape', triggerInInputs: true, allowWhenShortcutModalOpen: true, preventDefault: false,
            fallbackTitle: 'Close Dialog / Modal / Sheet', fallbackDescription: 'Close the active alert, modal, overlay sheet, or blur focused input.',
            action: (event) => {
                const cancelBtn = getVisibleAlerts().at(-1)?.querySelector('[vibe\\:alert\\:cancel], .vibe-alert-cancel');
                if (cancelBtn && isVisibleElement(cancelBtn)) {
                    event.preventDefault(); event.stopPropagation(); cancelBtn.click(); return;
                }
                if (getOpenModals(false).length || getExpandedOverlaySheets().length || hasOpenDropdownOrPopover() || window.Alpine?.store?.('vibeLightbox')?.isOpen) return;
                if (isInputElement(document.activeElement)) { event.preventDefault(); document.activeElement.blur?.(); }
            },
        },
        {
            id: 'confirm_alert', keys: 'Enter', triggerInInputs: true, preventDefault: false,
            fallbackTitle: 'Confirm Active Alert', fallbackDescription: 'Trigger the primary confirm button on the active alert dialog.',
            available: () => getVisibleAlerts().length > 0,
            action: (event) => {
                if (event.target?.closest?.('button, a')) return;
                const confirmBtn = getVisibleAlerts().at(-1)?.querySelector('[vibe\\:alert\\:confirm], .vibe-alert-confirm');
                if (confirmBtn && isVisibleElement(confirmBtn)) { event.preventDefault(); event.stopPropagation(); confirmBtn.click(); }
            },
        },

        // Tables, Data & Forms
        {
            id: 'search_data', category: 'crud', keys: 'Mod+f', altKeys: ['/'],
            triggerInInputs: (_, idx) => idx === 0, canQuickRun: true,
            fallbackTitle: 'Focus Data Table Search', fallbackDescription: 'Move cursor focus to the active search box.',
            available: () => Boolean(getActiveSearchTarget()),
            action: () => requestAnimationFrame(() => { const el = getActiveSearchTarget(); el?.focus(); el?.select?.(); }),
        },
        {
            id: 'prev_page', category: 'crud', keys: 'ArrowLeft', altKeys: ['['],
            fallbackTitle: 'Previous Table Page', fallbackDescription: 'Go to the previous page on data table pagination.',
            available: () => !isBlockingOverlayOpen() && !isInteractiveNavigationTarget(document.activeElement) && Boolean(findVisibleElement(PREV_PAGE_SELECTOR)),
            action: () => findVisibleElement(PREV_PAGE_SELECTOR)?.click(),
        },
        {
            id: 'next_page', category: 'crud', keys: 'ArrowRight', altKeys: [']'],
            fallbackTitle: 'Next Table Page', fallbackDescription: 'Go to the next page on data table pagination.',
            available: () => !isBlockingOverlayOpen() && !isInteractiveNavigationTarget(document.activeElement) && Boolean(findVisibleElement(NEXT_PAGE_SELECTOR)),
            action: () => findVisibleElement(NEXT_PAGE_SELECTOR)?.click(),
        },
        {
            id: 'add_data', category: 'crud', keys: 'Alt+n', canQuickRun: true,
            fallbackTitle: 'Add New Record', fallbackDescription: 'Open the create modal, sheet, or page.',
            available: () => !isBlockingOverlayOpen() && Boolean(findVisibleElement(ADD_SELECTOR)),
            action: () => findVisibleElement(ADD_SELECTOR)?.click(),
        },
        {
            id: 'save_form', category: 'crud', keys: 'Mod+s', triggerInInputs: true,
            fallbackTitle: 'Save Active Form', fallbackDescription: 'Submit the currently active form on the page, modal, or sheet.',
            available: () => Boolean(findActiveForm()),
            action: () => {
                const f = findActiveForm();
                if (!f) return;
                const btn = findFormSubmitControl(f);
                btn ? btn.click() : f.requestSubmit?.();
            },
        },
        {
            id: 'print', category: 'crud', keys: 'Mod+p',
            fallbackTitle: 'Print Active View', fallbackDescription: 'Trigger the active print button on the current page or modal.',
            available: () => Boolean(findActivePrintButton()),
            action: () => {
                const btn = findActivePrintButton();
                if (btn) btn.click();
                else showToast(t('alerts.no_printable_message', 'No printable action is available on this view.'), 'warning', t('alerts.no_printable_title', 'No Printable Target'));
            },
        },
    ].map(defineShortcut);

    // ─── Built-in F1 Shortcut List Modal ──────────────────────────────────────
    const el = (tag, cls, text, children = []) => {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (text !== undefined && text !== null) node.textContent = text;
        for (const child of children) if (child) node.appendChild(child);
        return node;
    };

    const buildKbdGroup = (tokens) => el('span', 'inline-flex items-center gap-1', null, tokens.map((tk) => el('kbd', 'vibe-kbd', tk)));

    function renderShortcutListModalContent(dialog, queryText) {
        const body = dialog.querySelector('[vibe\\:shortcut\\:modal-body]');
        if (!body || !window.VibeShortcut) return;

        const searchInput = dialog.querySelector('[vibe\\:shortcut\\:search-input]');
        const q = (queryText !== undefined ? String(queryText) : (searchInput ? searchInput.value : '')).trim().toLowerCase();

        const shortcuts = window.VibeShortcut.getShortcuts();
        const sections = window.VibeShortcut.getCategories().map((cat) => {
            const catItems = shortcuts.filter((s) => s.category === cat.id);
            const items = q
                ? catItems.filter((item) => {
                      const hay = [
                          item.title,
                          item.description,
                          item.categoryLabel,
                          ...(item.keys || []),
                          ...((item.altKeys || []).flat()),
                      ]
                          .filter(Boolean)
                          .join(' ')
                          .toLowerCase();
                      return hay.includes(q);
                  })
                : catItems;
            if (!items.length) return null;

            const rows = items.map((item) => {
                const badge = !item.available ? el('span', 'vibe-shortcut-badge text-[10px] px-1.5 py-0.5 rounded bg-muted text-muted-foreground', t('labels.unavailable', 'Unavailable')) : null;
                const info = el('div', 'min-w-0 flex-1', null, [
                    el('div', 'flex items-center gap-2', null, [el('span', 'font-medium text-foreground truncate', item.title), badge]),
                    item.description ? el('p', 'text-xs text-muted-foreground truncate mt-0.5', item.description) : null,
                ]);

                const rightChildren = [buildKbdGroup(item.keys)];
                if (item.altKeys.length) {
                    rightChildren.push(el('span', 'text-xs text-muted-foreground', '/'), buildKbdGroup(item.altKeys[0]));
                }
                if (item.canRun) {
                    const runBtn = el('button', 'vibe-shortcut-run ml-1 px-2 py-1 text-xs font-medium rounded-md border border-border bg-card hover:bg-muted text-foreground cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring', t('labels.run', 'Run'));
                    runBtn.type = 'button';
                    runBtn.addEventListener('click', () => window.VibeShortcut.run(item.id));
                    rightChildren.push(runBtn);
                }

                return el('div', 'flex items-center justify-between gap-3 px-3.5 py-2.5 text-sm', null, [
                    info, el('div', 'flex items-center gap-2 shrink-0', null, rightChildren),
                ]);
            });

            return el('section', 'space-y-2', null, [
                el('div', 'flex items-center justify-between gap-2 px-1', null, [
                    el('h3', 'text-xs font-semibold uppercase tracking-wider text-muted-foreground', cat.label),
                    el('span', 'inline-flex items-center rounded-md bg-muted px-1.5 py-0.5 text-[11px] font-mono text-muted-foreground', String(items.length)),
                ]),
                el('div', 'vibe-shortcut-list divide-y divide-border/70 rounded-lg border border-border/80 bg-background/50 overflow-hidden', null, rows),
            ]);
        }).filter(Boolean);

        if (!sections.length) {
            body.replaceChildren(
                el('div', 'rounded-xl border border-dashed border-border py-8 text-center text-xs text-muted-foreground', t('modal.empty', 'No shortcuts match your filter.')),
            );
            return;
        }

        body.replaceChildren(...sections);
    }

    function ensureBuiltInShortcutModal() {
        let dialog = document.getElementById('shortcut-list-modal');
        if (dialog) return { dialog, isCustom: dialog.getAttribute('vibe:shortcut:builtin') !== 'true' };

        const title = el('h2', 'text-base font-semibold text-foreground', t('modal.title', 'Keyboard Shortcuts'));
        title.id = 'vibe-shortcut-modal-title';

        const subtitle = el('p', 'text-xs text-muted-foreground mt-0.5', t('modal.subtitle', 'Quick keyboard navigation & action commands'));
        subtitle.id = 'vibe-shortcut-modal-description';

        const closeIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        closeIcon.setAttribute('class', 'size-4');
        closeIcon.setAttribute('viewBox', '0 0 24 24');
        closeIcon.setAttribute('fill', 'none');
        closeIcon.setAttribute('stroke', 'currentColor');
        closeIcon.setAttribute('stroke-width', '2');
        closeIcon.setAttribute('aria-hidden', 'true');
        const closePath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        closePath.setAttribute('stroke-linecap', 'round');
        closePath.setAttribute('stroke-linejoin', 'round');
        closePath.setAttribute('d', 'M6 18L18 6M6 6l12 12');
        closeIcon.appendChild(closePath);

        const closeBtn = el('button', 'vibe-shortcut-close inline-flex items-center justify-center size-8 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring', null, [closeIcon]);
        closeBtn.type = 'button';
        closeBtn.setAttribute('aria-label', t('modal.close', 'Close shortcuts modal'));
        closeBtn.addEventListener('click', closeShortcutModal);

        const searchInput = el('input', 'h-9 w-full rounded-lg border border-input bg-background px-3 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring/20 focus:border-primary');
        searchInput.type = 'search';
        searchInput.placeholder = t('modal.search_placeholder', 'Filter shortcuts...');
        searchInput.setAttribute('aria-label', t('modal.search_label', 'Filter shortcuts'));
        searchInput.setAttribute('vibe:shortcut:search-input', 'true');
        searchInput.setAttribute('autofocus', 'autofocus');

        const body = el('div', 'space-y-4');
        body.setAttribute('vibe:shortcut:modal-body', 'true');

        const contentWrap = el('div', 'p-5 space-y-4 overflow-y-auto max-h-[calc(85dvh-5rem)] scrollbar', null, [
            el('div', 'relative', null, [searchInput]),
            body,
        ]);

        dialog = el('dialog', null, null, [
            el('div', 'flex items-center justify-between gap-3 px-5 py-4 border-b border-border bg-card', null, [
                el('div', null, null, [title, subtitle]),
                closeBtn,
            ]),
            contentWrap,
        ]);
        dialog.id = 'shortcut-list-modal';
        dialog.className = 'vibe-modal vibe-modal-container vibe-modal-dismissible bg-card text-card-foreground border border-border shadow-2xl w-[calc(100%-2rem)] sm:max-w-2xl max-h-[85dvh] overflow-hidden m-auto p-0 backdrop:bg-black/60 backdrop:backdrop-blur-xs';
        dialog.setAttribute('vibe:shortcut:builtin', 'true');
        dialog.setAttribute('closedby', 'any');
        dialog.setAttribute('aria-labelledby', 'vibe-shortcut-modal-title');
        dialog.setAttribute('aria-describedby', 'vibe-shortcut-modal-description');
        document.body.appendChild(dialog);

        searchInput.addEventListener('input', () => renderShortcutListModalContent(dialog, searchInput.value));
        window.VibeCore?.bindDialogLightDismissFallback?.(dialog, closeShortcutModal);
        dialog.addEventListener('cancel', (e) => { e.preventDefault(); closeShortcutModal(); });
        renderShortcutListModalContent(dialog, '');
        return { dialog, isCustom: false };
    }

    function openShortcutModal() {
        const { dialog, isCustom } = ensureBuiltInShortcutModal();
        if (isCustom) return void window.dispatchEvent(new CustomEvent('open-modal', { detail: 'shortcut-list-modal' }));
        const searchInput = dialog.querySelector('[vibe\\:shortcut\\:search-input]');
        if (searchInput) searchInput.value = '';
        renderShortcutListModalContent(dialog, '');
        if (!dialog.open) {
            dialog.returnValue = '';
            dialog.showModal ? dialog.showModal() : dialog.setAttribute('open', '');
        }
        searchInput?.focus?.({ preventScroll: true });
    }

    function closeShortcutModal() {
        const dialog = document.getElementById('shortcut-list-modal');
        if (!dialog) return;
        if (dialog.getAttribute('vibe:shortcut:builtin') !== 'true') {
            return void window.dispatchEvent(new CustomEvent('close-modal', { detail: 'shortcut-list-modal' }));
        }
        if (dialog.open || dialog.hasAttribute('open')) dialog.close ? dialog.close() : dialog.removeAttribute('open');
    }

    const toggleShortcutModal = () => (isShortcutModalOpen() ? closeShortcutModal() : openShortcutModal());

    // ─── Event Matching & Public API ──────────────────────────────────────────
    function findMatchingShortcut(event) {
        const inInput = isInputElement(document.activeElement);
        const helpOpen = isShortcutModalOpen();

        for (const s of SHORTCUT_DEFINITIONS) {
            if (helpOpen && !s.allowWhenShortcutModalOpen) continue;
            const combos = [s.keys, ...s.altKeys];
            const idx = combos.findIndex((combo) => matchesCombo(event, combo));
            if (idx === -1) continue;

            const allowInInput = typeof s.triggerInInputs === 'function' ? s.triggerInInputs(event, idx) : Boolean(s.triggerInInputs);
            if ((inInput && !allowInInput) || (event.repeat && !s.allowRepeat) || !s.available(event)) continue;
            return s;
        }
        return null;
    }

    function handleKeydown(event) {
        if (event.isComposing || event.keyCode === 229) return;
        const matched = findMatchingShortcut(event);
        if (!matched) return;
        if (matched.preventDefault) event.preventDefault();
        matched.action(event);
    }

    function handleNavigated() {
        const builtin = document.getElementById('shortcut-list-modal');
        if (builtin?.getAttribute('vibe:shortcut:builtin') === 'true' && isShortcutModalOpen()) closeShortcutModal();
        window.dispatchEvent(new CustomEvent('vibe-shortcuts-refresh'));
    }

    function registerShortcuts(definitionOrList) {
        for (const raw of Array.isArray(definitionOrList) ? definitionOrList : [definitionOrList]) {
            if (!raw?.id || (!Array.isArray(raw.keys) && typeof raw.keys !== 'string')) continue;
            const def = defineShortcut(raw);
            if (!def.keys.length) continue;
            const idx = SHORTCUT_DEFINITIONS.findIndex((item) => item.id === def.id);
            idx >= 0 ? (SHORTCUT_DEFINITIONS[idx] = def) : SHORTCUT_DEFINITIONS.push(def);
        }
        window.dispatchEvent(new CustomEvent('vibe-shortcuts-refresh'));
    }

    if (typeof window !== 'undefined') {
        if (window.__vibeShortcutKeydownHandler) document.removeEventListener('keydown', window.__vibeShortcutKeydownHandler, false);
        if (window.__vibeShortcutNavHandler) document.removeEventListener('livewire:navigated', window.__vibeShortcutNavHandler, false);
        if (window.__vibeShortcutRefreshModalHandler) window.removeEventListener('vibe-shortcuts-refresh', window.__vibeShortcutRefreshModalHandler, false);

        window.__vibeShortcutKeydownHandler = handleKeydown;
        window.__vibeShortcutNavHandler = handleNavigated;
        window.__vibeShortcutRefreshModalHandler = () => {
            const builtin = document.getElementById('shortcut-list-modal');
            if (builtin?.getAttribute('vibe:shortcut:builtin') === 'true' && builtin.open) renderShortcutListModalContent(builtin);
        };

        document.addEventListener('keydown', handleKeydown, false);
        document.addEventListener('livewire:navigated', handleNavigated, false);
        window.addEventListener('vibe-shortcuts-refresh', window.__vibeShortcutRefreshModalHandler, false);

        window.VibeShortcut = {
            isMac: isMacPlatform,
            registerCategory: (id, fallbackLabel) => id && CUSTOM_CATEGORIES.set(id, fallbackLabel || id),
            register: registerShortcuts,
            add(keys, action, optionsOrTitle = {}) {
                if (keys && typeof keys === 'object' && !Array.isArray(keys)) {
                    registerShortcuts(keys);
                    return keys.id;
                }
                const opts = typeof optionsOrTitle === 'string' ? { title: optionsOrTitle } : (optionsOrTitle || {});
                const normalizedKeys = parseCombo(keys);
                const id = opts.id || `custom:${normalizedKeys.join('+')}`;
                registerShortcuts({ ...opts, id, keys: normalizedKeys, action });
                return id;
            },
            getCategories: () => {
                const ids = [...DEFAULT_CATEGORIES, ...CUSTOM_CATEGORIES.keys()];
                for (const def of SHORTCUT_DEFINITIONS) if (def.category && !ids.includes(def.category)) ids.push(def.category);
                return ids.map((id) => ({ id, label: t(`categories.${id}`, CUSTOM_CATEGORIES.get(id) || id) }));
            },
            getShortcuts: () => SHORTCUT_DEFINITIONS.map((s) => {
                const available = Boolean(s.available());
                return {
                    id: s.id, category: s.category,
                    categoryLabel: t(`categories.${s.category}`, CUSTOM_CATEGORIES.get(s.category) || s.category),
                    keys: formatComboDisplay(s.keys), altKeys: s.altKeys.map(formatComboDisplay),
                    title: t(`items.${s.id}.title`, s.fallbackTitle), description: t(`items.${s.id}.description`, s.fallbackDescription),
                    available, canRun: Boolean(s.canQuickRun && available && s.id !== 'help'),
                };
            }),
            run(id) {
                const def = SHORTCUT_DEFINITIONS.find((s) => s.id === id);
                if (!def || !def.available()) return false;
                if (isShortcutModalOpen()) closeShortcutModal();
                def.action(new KeyboardEvent('keydown'));
                return true;
            },
            openModal: openShortcutModal,
            closeModal: closeShortcutModal,
            toggleModal: toggleShortcutModal,
            formatKeys: formatComboDisplay,
        };

        window.dispatchEvent(new CustomEvent('vibe-shortcuts-refresh'));
    }
})();
