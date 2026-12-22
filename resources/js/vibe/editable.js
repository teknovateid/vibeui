import { buildApiRequest, isSafeUrl, notifyVibe, parseHttpError } from './core.js';

const SIZE_CLASSES = {
    xs: { control: 'h-6 px-2 text-xs rounded-sm', button: 'size-6 rounded-sm', icon: 'size-3', select: 'h-6 pl-2 pr-6 text-xs rounded-sm', textarea: 'px-2 py-1 text-xs rounded-sm' },
    sm: { control: 'h-7 px-2 text-xs rounded-md', button: 'size-7 rounded-md', icon: 'size-3.5', select: 'h-7 pl-2 pr-7 text-xs rounded-md', textarea: 'px-2.5 py-1.5 text-xs rounded-md' },
    md: { control: 'h-8 px-2.5 text-sm rounded-md', button: 'size-8 rounded-md', icon: 'size-3.5', select: 'h-8 pl-2.5 pr-7 text-sm rounded-md', textarea: 'px-2.5 py-1.5 text-sm rounded-md' },
    lg: { control: 'h-9 px-3 text-sm rounded-lg', button: 'size-9 rounded-lg', icon: 'size-4', select: 'h-9 pl-3 pr-8 text-sm rounded-lg', textarea: 'px-3 py-2 text-sm rounded-lg' },
    xl: { control: 'h-10 px-3.5 text-base rounded-xl', button: 'size-10 rounded-xl', icon: 'size-4', select: 'h-10 pl-3.5 pr-9 text-base rounded-xl', textarea: 'px-3.5 py-2.5 text-base rounded-xl' },
};

const CONTROL_BASE_CLASSES = 'w-full min-w-0 border border-input bg-background text-foreground placeholder:text-muted-foreground shadow-2xs transition-colors focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 focus-visible:outline-none focus-visible:border-primary focus-visible:ring-2 focus-visible:ring-primary/20';

let activeSession = null;
let delegatedBound = false;
let livewireHooksBound = false;

function getI18n() {
    if (typeof window !== 'undefined' && window.VibeEditableI18n && typeof window.VibeEditableI18n === 'object') {
        return window.VibeEditableI18n;
    }
    return {};
}

function t(key, fallback) {
    const dict = getI18n();
    return (dict && typeof dict[key] === 'string' && dict[key] !== '') ? dict[key] : fallback;
}

function announce(message) {
    if (typeof document === 'undefined' || !message) return;
    let region = document.getElementById('vibe-editable-live-region');
    if (!region) {
        region = document.createElement('div');
        region.id = 'vibe-editable-live-region';
        region.className = 'sr-only';
        region.setAttribute('role', 'status');
        region.setAttribute('aria-live', 'polite');
        region.setAttribute('aria-atomic', 'true');
        document.body.appendChild(region);
    }
    region.textContent = '';
    setTimeout(() => {
        region.textContent = String(message);
    }, 10);
}

function safeJsonParse(raw, fallback = null) {
    if (raw === null || raw === undefined || raw === '') return fallback;
    try {
        return JSON.parse(raw);
    } catch {
        return fallback;
    }
}

function valuesEqual(a, b) {
    if (a === b) return true;
    if (Array.isArray(a) || Array.isArray(b) || (typeof a === 'object' && a !== null) || (typeof b === 'object' && b !== null)) {
        try {
            return JSON.stringify(a ?? '') === JSON.stringify(b ?? '');
        } catch {
            return false;
        }
    }
    return String(a ?? '') === String(b ?? '');
}

function createSvgIcon(pathD, extraClass) {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('class', extraClass);
    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', pathD);
    svg.appendChild(path);
    return svg;
}

function createAlertCircleIcon(extraClass) {
    const ns = 'http://www.w3.org/2000/svg';
    const svg = createSvgIcon('', extraClass);
    svg.replaceChildren();
    svg.setAttribute('stroke-width', '1.5');
    const outer = document.createElementNS(ns, 'circle');
    outer.setAttribute('cx', '12');
    outer.setAttribute('cy', '12');
    outer.setAttribute('r', '10');
    const stem = document.createElementNS(ns, 'line');
    stem.setAttribute('x1', '12');
    stem.setAttribute('y1', '7.5');
    stem.setAttribute('x2', '12');
    stem.setAttribute('y2', '12.75');
    const dot = document.createElementNS(ns, 'circle');
    dot.setAttribute('cx', '12');
    dot.setAttribute('cy', '16.25');
    dot.setAttribute('r', '1.15');
    dot.setAttribute('fill', 'currentColor');
    dot.setAttribute('stroke', 'none');
    svg.append(outer, stem, dot);
    return svg;
}

function readBoolAttr(host, attr, defaultVal = false) {
    if (!host.hasAttribute(attr)) return defaultVal;
    const val = host.getAttribute(attr);
    if (val === '' || val === 'true' || val === '1') return true;
    if (val === 'false' || val === '0') return false;
    return defaultVal;
}

function readHostValue(host, isWireModel = false) {
    if (isWireModel) {
        const wireModel = host.getAttribute('vibe:editable:wire-model');
        const wire = resolveLivewire(host);
        if (wire && wireModel && typeof wire.get === 'function') {
            try {
                const liveVal = wire.get(wireModel);
                if (liveVal !== undefined) return liveVal;
            } catch {
                // fallback to attribute
            }
        }
    }
    const raw = host.getAttribute('vibe:editable:value');
    if (host.getAttribute('vibe:editable:value-type') === 'json') {
        const parsed = safeJsonParse(raw, []);
        return parsed !== null ? parsed : [];
    }
    return raw ?? '';
}

function writeHostValue(host, value, displayText = null) {
    const isJson = Array.isArray(value) || (typeof value === 'object' && value !== null);
    if (isJson) {
        host.setAttribute('vibe:editable:value', JSON.stringify(value));
        host.setAttribute('vibe:editable:value-type', 'json');
    } else {
        host.setAttribute('vibe:editable:value', value === null || value === undefined ? '' : String(value));
        host.removeAttribute('vibe:editable:value-type');
    }
    host.setAttribute('vibe:editable:has-value', '1');

    if (displayText !== null && displayText !== undefined) {
        host.setAttribute('vibe:editable:display-value', String(displayText));
    } else {
        host.removeAttribute('vibe:editable:display-value');
    }

    const hidden = host.querySelector(':scope > input.vibe-editable-input-hidden');
    if (hidden) {
        hidden.value = isJson ? JSON.stringify(value) : (value === null || value === undefined ? '' : String(value));
        hidden.dispatchEvent(new Event('input', { bubbles: true }));
        hidden.dispatchEvent(new Event('change', { bubbles: true }));
    }

    const textEl = host.querySelector(':scope > .vibe-editable-trigger .vibe-editable-text, :scope > .vibe-editable-display-wrap .vibe-editable-text');
    if (textEl) {
        const type = host.getAttribute('vibe:editable:type') || 'text';
        const emptyText = host.getAttribute('vibe:editable:empty-text') || t('empty', 'Click to edit');
        let resolvedDisplay = displayText;
        if (resolvedDisplay === null || resolvedDisplay === undefined || resolvedDisplay === '') {
            if (type === 'select') {
                const options = readHostOptions(host);
                const match = options.find((opt) => String(opt.value) === String(value ?? ''));
                resolvedDisplay = match ? match.label : (value ?? '');
            } else if (Array.isArray(value)) {
                resolvedDisplay = value.join(', ');
            } else {
                resolvedDisplay = value === null || value === undefined ? '' : String(value);
            }
        }
        const isEmpty = String(resolvedDisplay ?? '').trim() === '';
        textEl.textContent = isEmpty ? emptyText : String(resolvedDisplay);
        textEl.classList.toggle('text-muted-foreground', isEmpty);
        textEl.classList.toggle('italic', isEmpty);
    }

    const triggerEl = host.querySelector(':scope > .vibe-editable-trigger, :scope > .vibe-editable-display-wrap .vibe-editable-trigger');
    if (triggerEl && triggerEl.hasAttribute('aria-label')) {
        const labelPrefix = host.getAttribute('vibe:editable:label') || '';
        const textPreview = (textEl ? textEl.textContent : String(value ?? '')).trim();
        const editPrefix = t('edit_label', 'Edit');
        triggerEl.setAttribute('aria-label', labelPrefix ? `${editPrefix} ${labelPrefix}: ${textPreview}` : `${editPrefix}: ${textPreview}`);
    }
}

function readHostOptions(host) {
    const raw = host.getAttribute('vibe:editable:options');
    if (raw) {
        return safeJsonParse(raw, []) || [];
    }
    const tplId = host.getAttribute('vibe:editable:template');
    if (tplId && typeof document !== 'undefined') {
        const tplRaw = document.getElementById(tplId)?.getAttribute('data-vibe-options');
        if (tplRaw) {
            return safeJsonParse(tplRaw, []) || [];
        }
    }
    return [];
}

function readConfig(host) {
    const mode = host.getAttribute('vibe:editable:mode') || 'form';
    const type = host.getAttribute('vibe:editable:type') || 'text';
    const actionLayoutRaw = host.getAttribute('vibe:editable:action-layout') || 'auto';
    const actionLayout = actionLayoutRaw === 'auto' ? (type === 'textarea' ? 'below' : 'inline') : actionLayoutRaw;
    const wireModel = host.getAttribute('vibe:editable:wire-model') || null;
    const wireSave = host.getAttribute('vibe:editable:wire-save') || null;
    const actions = readBoolAttr(host, 'vibe:editable:actions', false);

    return {
        id: host.id,
        mode,
        type,
        name: host.getAttribute('vibe:editable:name') || 'value',
        label: host.getAttribute('vibe:editable:label') || '',
        options: readHostOptions(host),
        placeholder: host.getAttribute('vibe:editable:placeholder') || '',
        emptyText: host.getAttribute('vibe:editable:empty-text') || t('empty', 'Click to edit'),
        size: SIZE_CLASSES[host.getAttribute('vibe:editable:size')] ? host.getAttribute('vibe:editable:size') : 'md',
        trigger: host.getAttribute('vibe:editable:trigger') || 'click',
        block: readBoolAttr(host, 'vibe:editable:block', false),
        actions,
        actionLayout,
        saveOnBlur: readBoolAttr(host, 'vibe:editable:save-on-blur', !actions),
        saveOnChange: readBoolAttr(host, 'vibe:editable:save-on-change', false),
        submitOnEnter: readBoolAttr(host, 'vibe:editable:submit-on-enter', true),
        autoResize: readBoolAttr(host, 'vibe:editable:auto-resize', true),
        rows: Math.max(1, parseInt(host.getAttribute('vibe:editable:rows') || '3', 10) || 3),
        required: readBoolAttr(host, 'vibe:editable:required', false),
        disabled: readBoolAttr(host, 'vibe:editable:disabled', false),
        readonly: readBoolAttr(host, 'vibe:editable:readonly', false),
        errorName: host.getAttribute('vibe:editable:error-name') || host.getAttribute('vibe:editable:name') || wireModel || 'value',
        wireModel,
        wireSave,
        wireParams: safeJsonParse(host.getAttribute('vibe:editable:wire-params'), []) || [],
        url: host.getAttribute('vibe:editable:url') || null,
        method: (host.getAttribute('vibe:editable:method') || 'PATCH').toUpperCase(),
        savedToast: host.hasAttribute('vibe:editable:saved-toast') ? host.getAttribute('vibe:editable:saved-toast') : false,
        saveLabel: host.getAttribute('vibe:editable:save-label') || t('save', 'Save'),
        cancelLabel: host.getAttribute('vibe:editable:cancel-label') || t('cancel', 'Cancel'),
    };
}

function resolveLivewire(host) {
    if (typeof window === 'undefined' || !window.Livewire) return null;
    const wireRoot = host.closest('[wire\\:id]');
    if (!wireRoot) return null;
    const wireId = wireRoot.getAttribute('wire:id');
    return wireId && typeof window.Livewire.find === 'function' ? window.Livewire.find(wireId) : null;
}

function getAlpineData(el) {
    if (!el) return null;
    if (el._x_dataStack && el._x_dataStack.length > 0) return el._x_dataStack[0];
    if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.$data === 'function') {
        try {
            return window.Alpine.$data(el);
        } catch {
            return null;
        }
    }
    return null;
}

function resizeTextarea(el) {
    if (!el || el.tagName !== 'TEXTAREA') return;
    if (typeof CSS !== 'undefined' && typeof CSS.supports === 'function' && CSS.supports('field-sizing', 'content')) {
        el.style.fieldSizing = 'content';
        return;
    }
    el.style.height = 'auto';
    el.style.height = `${Math.max(el.scrollHeight, 36)}px`;
}

function parseSerializedArray(val) {
    if (Array.isArray(val)) return val;
    if (typeof val === 'string' && (val.startsWith('[') || val.startsWith('{'))) {
        const parsed = safeJsonParse(val, null);
        if (parsed !== null) return parsed;
    }
    return val;
}

export function extractEditorState(container, config = {}, lastWidgetEvent = null) {
    if (!container) return { value: '', displayText: null };

    // 1. Check Vibe Select inside slot
    const selectRoot = container.querySelector('.vibe-select, [vibe\\:select]');
    if (selectRoot) {
        const selectData = getAlpineData(selectRoot);
        const hiddenInput = selectRoot.querySelector('input[type="hidden"][vibe\\:select\\:input]') || selectRoot.querySelector('input[type="hidden"]');
        if (selectData) {
            const val = selectData.value;
            const displayText = selectData.multiple
                ? (Array.isArray(selectData.selectedItems) ? selectData.selectedItems.map((i) => i.label).join(', ') : null)
                : (selectData.selectedLabel || null);
            return { value: val ?? '', displayText };
        }
        if (lastWidgetEvent && lastWidgetEvent.type === 'vibe-select-change') {
            return { value: lastWidgetEvent.value ?? '', displayText: null };
        }
        if (hiddenInput) {
            return { value: parseSerializedArray(hiddenInput.value), displayText: null };
        }
    }

    // 2. Check Vibe Date-Time inside slot
    const dtRoot = container.querySelector('.vibe-date-time, [vibe\\:date-time]');
    if (dtRoot) {
        const dtData = getAlpineData(dtRoot);
        const hiddenInput = dtRoot.querySelector('input[type="hidden"]');
        const visibleInputs = Array.from(dtRoot.querySelectorAll('input:not([type="hidden"])'));
        const displayText = visibleInputs.map((i) => i.value.trim()).filter(Boolean).join(' - ') || null;
        if (lastWidgetEvent && lastWidgetEvent.type === 'vibe-date-time-change') {
            return { value: lastWidgetEvent.value ?? '', displayText };
        }
        if (dtData && 'formValue' in dtData) {
            return { value: parseSerializedArray(dtData.formValue), displayText: dtData.inputText || displayText };
        }
        if (hiddenInput) {
            return { value: parseSerializedArray(hiddenInput.value), displayText };
        }
    }

    // 3. Check custom Vibe inputs with hiddenInput (currency, phone, range, tags)
    const hiddenCustom = container.querySelector('input[type="hidden"]:not(.vibe-editable-input-hidden)');
    if (hiddenCustom) {
        const visible = container.querySelector('input:not([type="hidden"]), textarea');
        const alpineWrap = hiddenCustom.closest('[x-data]');
        const aData = getAlpineData(alpineWrap);
        if (aData && Array.isArray(aData.tags)) {
            return { value: aData.tags, displayText: aData.tags.join(', ') };
        }
        let formattedText = visible && visible.value !== '' ? visible.value : hiddenCustom.value;
        if (visible && visible.value !== '' && alpineWrap && alpineWrap.classList.contains('vibe-input-control')) {
            const spans = Array.from(alpineWrap.querySelectorAll(':scope > span.select-none'));
            const prefixSpan = spans[0]?.textContent?.trim();
            if (prefixSpan && !formattedText.startsWith(prefixSpan)) {
                formattedText = `${prefixSpan} ${formattedText}`;
            }
        }
        return {
            value: parseSerializedArray(hiddenCustom.value),
            displayText: formattedText,
        };
    }

    // 4. Native controls (built-in or slotted input/select/textarea/switch/checkbox/radio)
    const checkedRadio = container.querySelector('input[type="radio"]:checked');
    if (checkedRadio) {
        const label = checkedRadio.closest('label')?.textContent?.trim() || checkedRadio.value;
        return { value: checkedRadio.value, displayText: label };
    }

    const checkbox = container.querySelector('input[type="checkbox"]');
    if (checkbox) {
        const val = checkbox.checked ? (checkbox.hasAttribute('value') ? checkbox.value : true) : false;
        return { value: val, displayText: checkbox.checked ? t('on', 'Active') : t('off', 'Inactive') };
    }

    const selectEl = container.querySelector('select');
    if (selectEl) {
        const label = selectEl.selectedOptions && selectEl.selectedOptions[0]
            ? selectEl.selectedOptions[0].textContent.trim()
            : selectEl.value;
        return { value: selectEl.value, displayText: label };
    }

    const control = container.querySelector('input:not([type="hidden"]), textarea');
    if (control) {
        return { value: control.value, displayText: config.type === 'password' ? '••••••' : control.value };
    }

    return { value: '', displayText: null };
}

function syncValueIntoCustomEditor(editorRoot, value) {
    if (!editorRoot || value === null || value === undefined) return;
    const alpineEl = editorRoot.querySelector('[x-data]') || (editorRoot.hasAttribute('x-data') ? editorRoot : null);
    const aData = getAlpineData(alpineEl);

    if (aData && ('selectedLabel' in aData || 'selectedItems' in aData || 'selectedDate' in aData || 'formValue' in aData)) {
        aData.value = value;
        if (typeof aData.updateSelectionFromValue === 'function') {
            aData.updateSelectionFromValue();
        }
        if (typeof aData.setValue === 'function') {
            aData.setValue(value, true);
        }
        return;
    }

    const serialized = Array.isArray(value) || (typeof value === 'object' && value !== null) ? JSON.stringify(value) : String(value);
    const hidden = editorRoot.querySelector('input[type="hidden"]:not(.vibe-editable-input-hidden)');
    if (aData && 'value' in aData) {
        aData.value = value;
    }
    if (hidden) {
        hidden.value = serialized;
        hidden.dispatchEvent(new Event('input', { bubbles: true }));
        hidden.dispatchEvent(new Event('change', { bubbles: true }));
    }

    const directControl = editorRoot.querySelector('input:not([type="hidden"]), textarea, select');
    if (directControl) {
        if (directControl.type === 'checkbox') {
            directControl.checked = Boolean(value) && value !== 'false' && value !== '0';
        } else if (!hidden) {
            directControl.value = String(value);
            if (directControl.tagName === 'TEXTAREA') {
                directControl.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }
    }
}

function positionFloatingPopup(popupEl, anchorEl, matchWidth = true) {
    if (!popupEl || !anchorEl || typeof window === 'undefined') return;
    const rect = anchorEl.getBoundingClientRect();
    const vh = window.innerHeight || document.documentElement?.clientHeight || 800;
    const vw = window.innerWidth || document.documentElement?.clientWidth || 1280;
    const estHeight = Math.min(popupEl.scrollHeight || 220, 260);
    const spaceBelow = vh - rect.bottom - 12;
    const openUp = spaceBelow < estHeight && rect.top > spaceBelow;
    const estWidth = matchWidth ? Math.max(rect.width, 160) : (popupEl.offsetWidth || 280);

    popupEl.style.position = 'fixed';
    popupEl.style.margin = '0';
    popupEl.style.left = `${Math.max(8, Math.min(rect.left, vw - estWidth - 8))}px`;
    popupEl.style.right = 'auto';
    popupEl.style.zIndex = '70';
    if (matchWidth) {
        popupEl.style.width = `${rect.width}px`;
        popupEl.style.minWidth = '10rem';
    }
    if (openUp) {
        popupEl.style.top = 'auto';
        popupEl.style.bottom = `${vh - rect.top + 6}px`;
    } else {
        popupEl.style.bottom = 'auto';
        popupEl.style.top = `${rect.bottom + 6}px`;
    }
}

function attachFloatingPopupFix(host, controlSlot, cleanupFns) {
    if (typeof window === 'undefined' || typeof MutationObserver === 'undefined') return () => {};
    const clippedWrap = host.closest('.overflow-x-auto, .vibe-table-wrapper');
    if (!clippedWrap) return () => {};

    const isOutOfHorizontalBounds = (anchor) => {
        if (!anchor) return false;
        const wrapRect = clippedWrap.getBoundingClientRect();
        const anchorRect = anchor.getBoundingClientRect();
        if (!wrapRect.width || !anchorRect.width) return false;
        return anchorRect.right <= wrapRect.left || anchorRect.left >= wrapRect.right;
    };

    const syncPopups = () => {
        const selectDropdown = controlSlot.querySelector('.vibe-select-dropdown');
        if (selectDropdown && selectDropdown.style.display !== 'none') {
            const anchor = selectDropdown.closest('.relative') || controlSlot.querySelector('.vibe-select-trigger');
            if (isOutOfHorizontalBounds(anchor)) {
                const selectEl = controlSlot.querySelector('.vibe-select, [vibe\\:select]');
                const sData = getAlpineData(selectEl);
                if (sData && typeof sData.close === 'function') {
                    sData.close();
                } else {
                    selectDropdown.style.display = 'none';
                }
            } else {
                positionFloatingPopup(selectDropdown, anchor, true);
            }
        }
        const dtPopover = controlSlot.querySelector('.vibe-date-time [x-ref="popover"]');
        if (dtPopover && dtPopover.style.display !== 'none') {
            const anchor = dtPopover.closest('.relative') || controlSlot.querySelector('.vibe-date-time');
            if (isOutOfHorizontalBounds(anchor)) {
                const dtEl = controlSlot.querySelector('.vibe-date-time, [vibe\\:date-time]');
                const dData = getAlpineData(dtEl);
                if (dData && 'isOpen' in dData) {
                    dData.isOpen = false;
                } else {
                    dtPopover.style.display = 'none';
                }
            } else {
                positionFloatingPopup(dtPopover, anchor, false);
            }
        }
    };

    let popupRaf = null;
    const scheduleSyncPopups = () => {
        if (popupRaf !== null) return;
        popupRaf = requestAnimationFrame(() => {
            popupRaf = null;
            syncPopups();
        });
    };

    const observer = new MutationObserver(scheduleSyncPopups);
    observer.observe(controlSlot, { attributes: true, attributeFilter: ['style'], subtree: true });
    window.addEventListener('scroll', scheduleSyncPopups, true);
    window.addEventListener('resize', scheduleSyncPopups);
    cleanupFns.push(() => {
        if (popupRaf !== null) {
            cancelAnimationFrame(popupRaf);
            popupRaf = null;
        }
        observer.disconnect();
        window.removeEventListener('scroll', scheduleSyncPopups, true);
        window.removeEventListener('resize', scheduleSyncPopups);
    });
    return syncPopups;
}

function hasOpenChildPopup(container) {
    if (!container) return false;
    const alpineNodes = container.querySelectorAll('[x-data]');
    for (const node of alpineNodes) {
        const data = getAlpineData(node);
        if (data && (data.open === true || data.isOpen === true)) return true;
    }
    const dropdown = container.querySelector('.vibe-select-dropdown');
    if (dropdown && dropdown.style.display !== 'none' && (dropdown.style.position === 'fixed' || dropdown.offsetParent !== null)) return true;
    const dtPopup = container.querySelector('.vibe-date-time [x-ref="popover"], .vibe-date-time [role="dialog"], .vibe-date-time-popover');
    if (dtPopup && dtPopup.style.display !== 'none' && (dtPopup.style.position === 'fixed' || dtPopup.offsetParent !== null)) return true;
    return false;
}

function linkControlError(host, control, shown) {
    if (!host || !control) return;
    const errorId = host.id ? `${host.id}-error` : null;
    const descId = host.id ? `${host.id}-description` : null;
    const hasDesc = Boolean(descId && typeof document !== 'undefined' && document.getElementById(descId));
    const currentIds = (control.getAttribute('aria-describedby') || '')
        .split(/\s+/)
        .filter((id) => id && id !== errorId);
    if (hasDesc && !currentIds.includes(descId)) {
        currentIds.unshift(descId);
    }
    if (shown && errorId) {
        currentIds.push(errorId);
    }
    if (currentIds.length > 0) {
        control.setAttribute('aria-describedby', currentIds.join(' '));
    } else {
        control.removeAttribute('aria-describedby');
    }

    control.setAttribute('aria-invalid', shown ? 'true' : 'false');
    if (shown) {
        control.classList.remove('border-input', 'focus:border-primary', 'focus:ring-primary/20', 'focus-visible:border-primary', 'focus-visible:ring-primary/20');
        control.classList.add('border-destructive', 'focus:border-destructive', 'focus:ring-destructive/20', 'focus-visible:border-destructive', 'focus-visible:ring-destructive/20');
    } else {
        control.classList.remove('border-destructive', 'focus:border-destructive', 'focus:ring-destructive/20', 'focus-visible:border-destructive', 'focus-visible:ring-destructive/20');
        control.classList.add('border-input', 'focus:border-primary', 'focus:ring-primary/20', 'focus-visible:border-primary', 'focus-visible:ring-primary/20');
    }
}

function renderHostError(host, message, control = null) {
    if (!host || !message) return;
    if (control) {
        linkControlError(host, control, true);
    } else {
        const trigger = host.querySelector(':scope > .vibe-editable-trigger, :scope > .vibe-editable-display-wrap .vibe-editable-trigger');
        if (trigger) {
            trigger.setAttribute('aria-invalid', 'true');
            trigger.classList.add('border-destructive');
        }
    }

    let errEl = host.querySelector(':scope > .vibe-editable-error');
    if (!errEl) {
        errEl = document.createElement('p');
        errEl.id = `${host.id}-error`;
        errEl.setAttribute('role', 'alert');
        errEl.className = 'vibe-editable-error mt-1 text-xs font-medium text-destructive flex items-center gap-1';
        const icon = createAlertCircleIcon('size-3.5 shrink-0');
        errEl.appendChild(icon);
        const span = document.createElement('span');
        errEl.appendChild(span);
        host.appendChild(errEl);
    }
    const textSpan = errEl.querySelector('span') || errEl;
    textSpan.textContent = message;
}

function clearHostError(host, control = null) {
    if (!host) return;
    const errEl = host.querySelector(':scope > .vibe-editable-error');
    if (errEl) errEl.remove();
    const trigger = host.querySelector(':scope > .vibe-editable-trigger, :scope > .vibe-editable-display-wrap .vibe-editable-trigger');
    if (trigger) {
        trigger.removeAttribute('aria-invalid');
        trigger.classList.remove('border-destructive');
    }
    if (control) {
        linkControlError(host, control, false);
    }
}

function resolveSessionHost(session) {
    if (!session) return null;
    if (session.host && session.host.isConnected !== false) {
        return session.host;
    }
    return (session.id && typeof document !== 'undefined')
        ? (document.getElementById(session.id) || session.host)
        : session.host;
}

function showSessionError(session, message) {
    if (!session || !message) return;
    session.hasError = true;
    const host = resolveSessionHost(session);
    if (!host) return;
    const control = session.groupEl?.querySelector('input:not([type="hidden"]), textarea, select');
    renderHostError(host, message, control);
}

function clearSessionError(session) {
    if (!session) return;
    session.hasError = false;
    const host = resolveSessionHost(session);
    if (!host) return;
    const control = session.groupEl?.querySelector('input:not([type="hidden"]), textarea, select');
    clearHostError(host, control);
}

function setLoadingState(session, loading) {
    if (!session) return;
    session.loading = loading;
    const host = resolveSessionHost(session);
    host?.classList.toggle('is-loading', loading);
    if (session.saveBtn) {
        session.saveBtn.disabled = loading;
        session.saveBtn.setAttribute('aria-busy', loading ? 'true' : 'false');
        session.saveBtn.classList.toggle('opacity-70', loading);
        const iconClass = SIZE_CLASSES[session.config?.size]?.icon || 'size-3.5';
        if (loading) {
            const spinner = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            spinner.setAttribute('viewBox', '0 0 24 24');
            spinner.setAttribute('fill', 'none');
            spinner.setAttribute('aria-hidden', 'true');
            spinner.setAttribute('class', `animate-spin ${iconClass}`);
            const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            circle.setAttribute('cx', '12');
            circle.setAttribute('cy', '12');
            circle.setAttribute('r', '9');
            circle.setAttribute('stroke', 'currentColor');
            circle.setAttribute('stroke-width', '2.5');
            circle.setAttribute('class', 'opacity-25');
            const arc = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            arc.setAttribute('d', 'M12 3a9 9 0 0 1 9 9');
            arc.setAttribute('stroke', 'currentColor');
            arc.setAttribute('stroke-width', '2.5');
            arc.setAttribute('stroke-linecap', 'round');
            spinner.append(circle, arc);
            session.saveBtn.replaceChildren(spinner);
        } else {
            session.saveBtn.replaceChildren(createSvgIcon('M20 6 9 17l-5-5', iconClass));
        }
    }
    if (session.cancelBtn) {
        session.cancelBtn.disabled = loading;
    }
    if (loading) {
        announce(t('saving', 'Saving...'));
    }
}

function teardownSession(session, { restoreFocus = true, clearErrors = true } = {}) {
    if (!session) return;
    if (session.blurTimer) {
        clearTimeout(session.blurTimer);
        session.blurTimer = null;
    }
    if (session.abortController) {
        session.abortController.abort();
        session.abortController = null;
    }
    session.cleanupFns.forEach((fn) => {
        try { fn(); } catch {}
    });
    session.cleanupFns = [];

    const host = resolveSessionHost(session);
    if (session.groupEl && session.groupEl.parentNode) {
        session.groupEl.remove();
    }
    if (host) {
        host.classList.remove('is-editing', 'is-loading');
        if (clearErrors) {
            const errEl = host.querySelector(':scope > .vibe-editable-error');
            if (errEl) errEl.remove();
        }
        const displayWrap = host.querySelector(':scope > .vibe-editable-display-wrap');
        if (displayWrap) {
            displayWrap.classList.remove('hidden');
            displayWrap.style.display = '';
        }
        const trigger = host.querySelector(':scope > .vibe-editable-trigger, :scope > .vibe-editable-display-wrap .vibe-editable-trigger');
        if (trigger) {
            trigger.classList.remove('hidden');
            trigger.style.display = '';
            trigger.setAttribute('aria-expanded', 'false');
            if (restoreFocus) {
                requestAnimationFrame(() => {
                    try { trigger.focus({ preventScroll: true }); } catch { trigger.focus(); }
                });
            }
        }
    }
    if (activeSession === session) {
        activeSession = null;
    }
}

function cancelSession(session = activeSession, opts = {}) {
    if (!session) return;
    const host = resolveSessionHost(session);
    teardownSession(session, { restoreFocus: opts.restoreFocus ?? true, clearErrors: true });
    if (host) {
        host.dispatchEvent(new CustomEvent('vibe:editable:cancel', {
            bubbles: true,
            detail: { id: session.id, value: session.initialValue },
        }));
    }
}

function readDatatableErrors(host) {
    if (!host || typeof host.closest !== 'function') return null;
    const dtRoot = host.closest('.vibe-datatable-root');
    const raw = dtRoot?.getAttribute?.('vibe:datatable:errors');
    return raw ? safeJsonParse(raw, null) : null;
}

function extractLivewireFieldError(wire, errorKey, prevErrors = {}, host = null) {
    const memoErrors = wire?.__instance?.snapshot?.memo?.errors;
    const dtErrors = readDatatableErrors(host);
    const mergedErrors = {
        ...(memoErrors && typeof memoErrors === 'object' ? memoErrors : {}),
        ...(dtErrors && typeof dtErrors === 'object' ? dtErrors : {}),
    };
    if (Object.keys(mergedErrors).length === 0) return null;

    const exact = mergedErrors[errorKey];
    if (Array.isArray(exact) && exact.length > 0) return String(exact[0]);
    if (typeof exact === 'string' && exact) return exact;

    // EditableColumn scopes errorName as "<field>.<rowId>" so sibling rows don't render Blade errors,
    // while Livewire method validators commonly validate under "<field>".
    const dotIdx = typeof errorKey === 'string' ? errorKey.indexOf('.') : -1;
    if (dotIdx > 0) {
        const baseKey = errorKey.slice(0, dotIdx);
        const baseErr = mergedErrors[baseKey];
        if (Array.isArray(baseErr) && baseErr.length > 0) return String(baseErr[0]);
        if (typeof baseErr === 'string' && baseErr) return baseErr;
    }

    for (const [key, msgs] of Object.entries(mergedErrors)) {
        const hadSame = Array.isArray(prevErrors[key]) && JSON.stringify(prevErrors[key]) === JSON.stringify(msgs);
        if (!hadSame && Array.isArray(msgs) && msgs.length > 0) {
            return String(msgs[0]);
        }
    }
    return null;
}

function commitSuccess(session, savedValue, savedDisplay, rawData = null, response = null) {
    const host = resolveSessionHost(session);
    if (host) {
        writeHostValue(host, savedValue, savedDisplay);
    }
    teardownSession(session, { restoreFocus: true, clearErrors: true });
    announce(t('saved', 'Saved'));

    const { savedToast } = session.config;
    if (savedToast && savedToast !== 'false' && savedToast !== '0') {
        const toastMsg = savedToast === 'true' || savedToast === '1'
            ? ((rawData && typeof rawData === 'object' && typeof rawData.message === 'string' && rawData.message !== '')
                ? rawData.message
                : t('saved_toast', 'Changes saved successfully.'))
            : savedToast;
        notifyVibe('success', null, toastMsg, 'toast');
    }

    if (host) {
        const detail = { id: session.id, name: session.config.name, value: savedValue, display: savedDisplay, data: rawData, response };
        host.dispatchEvent(new CustomEvent('vibe:editable:saved', { bubbles: true, detail }));
        host.dispatchEvent(new CustomEvent('editable-saved', { bubbles: true, detail }));
    }
}

function emitSessionFailure(session, message, errData = null, response = null, { notifyToast = false } = {}) {
    const host = resolveSessionHost(session);
    setLoadingState(session, false);
    showSessionError(session, message);

    const control = session.groupEl?.querySelector('input:not([type="hidden"]), textarea, select');
    control?.focus();

    if (notifyToast) {
        notifyVibe('error', null, message, 'toast', getI18n());
    }

    if (host) {
        const detail = { id: session.id, name: session.config.name, message, error: errData, response };
        host.dispatchEvent(new CustomEvent('vibe:editable:error', { bubbles: true, detail }));
        host.dispatchEvent(new CustomEvent('editable-error', { bubbles: true, detail }));
    }
}

function resolveAutoSubmitForm(host) {
    if (!host || typeof host.closest !== 'function') return null;
    const form = host.closest('form.vibe-form');
    if (!form) return null;
    if (form.getAttribute('vibe:form:ajax') === 'false') return null;

    const autoAttr = form.getAttribute('vibe:form:auto-submit');
    if (autoAttr === 'false' || autoAttr === '0') return null;
    if (autoAttr === 'true' || autoAttr === '1' || autoAttr === '') return form;

    // Auto-submit enclosing <vibe:form> when it defines an action and has no explicit submit button
    if (!form.hasAttribute('action')) return null;
    const hasSubmitBtn = Array.from(
        form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"], [vibe\\:form\\:submit]')
    ).some((btn) => !btn.closest('[vibe\\:editable]'));
    return hasSubmitBtn ? null : form;
}

async function submitEnclosingForm(session, form, nextValue, displayText) {
    const host = resolveSessionHost(session);
    const hidden = host?.querySelector(':scope > input.vibe-editable-input-hidden');
    const prevHidden = hidden ? hidden.value : '';
    const serializedNext = Array.isArray(nextValue) || (typeof nextValue === 'object' && nextValue !== null)
        ? JSON.stringify(nextValue)
        : (nextValue === null || nextValue === undefined ? '' : String(nextValue));

    if (hidden) {
        hidden.value = serializedNext;
    }

    const formComp = getAlpineData(form);
    if (!formComp || typeof formComp.submit !== 'function') {
        commitSuccess(session, nextValue, displayText);
        return;
    }

    if (formComp.loading) {
        if (hidden) hidden.value = prevHidden;
        return;
    }

    session.reqSeq += 1;
    const seq = session.reqSeq;
    setLoadingState(session, true);

    const result = await new Promise((resolve) => {
        let settled = false;
        let removeListeners = () => {};

        const finish = (outcome) => {
            if (settled) return;
            settled = true;
            removeListeners();
            resolve(outcome);
        };

        const onSuccess = (e) => finish({ ok: true, detail: e.detail });
        const onError = (e) => finish({ ok: false, detail: e.detail });
        const onAbort = () => finish({ ok: false, detail: { aborted: true } });

        form.addEventListener('vibe-success', onSuccess);
        form.addEventListener('vibe-error', onError);
        form.addEventListener('vibe-confirm-cancelled', onAbort);

        removeListeners = () => {
            form.removeEventListener('vibe-success', onSuccess);
            form.removeEventListener('vibe-error', onError);
            form.removeEventListener('vibe-confirm-cancelled', onAbort);
        };
        session.cleanupFns.push(onAbort);

        // Temporarily disable sibling editable hidden inputs so FormData sends only the edited field
        const siblingHiddens = Array.from(form.querySelectorAll('input.vibe-editable-input-hidden'))
            .filter((el) => el !== hidden && !el.disabled);
        let submitResultPromise;
        try {
            siblingHiddens.forEach((el) => { el.disabled = true; });
            submitResultPromise = Promise.resolve(formComp.submit());
        } finally {
            siblingHiddens.forEach((el) => { el.disabled = false; });
        }

        submitResultPromise.then(() => {
            if (!settled && !formComp.showConfirmPasswordModal) {
                finish({ ok: false, detail: { aborted: true } });
            }
        }).catch((err) => {
            finish({ ok: false, detail: { error: err } });
        });
    });

    if (seq !== session.reqSeq || activeSession !== session) {
        if (hidden && !result.ok) hidden.value = prevHidden;
        return;
    }

    if (!result.ok) {
        if (hidden) hidden.value = prevHidden;
        if (result.detail?.aborted) {
            setLoadingState(session, false);
            return;
        }
        const errStatus = result.detail?.response?.status ?? 422;
        const errData = result.detail?.error ?? null;
        const parsed = parseHttpError(errStatus, errData, getI18n(), session.config.errorName);
        emitSessionFailure(
            session,
            parsed.message || t('save_failed', 'Failed to save changes.'),
            errData,
            result.detail?.response ?? null,
            { notifyToast: false }
        );
        return;
    }

    const data = result.detail?.data;
    const fieldName = session.config.name;
    const savedVal = (data && typeof data === 'object')
        ? (data.values?.[fieldName] ?? ((data.field === undefined || data.field === fieldName) ? (data.value ?? nextValue) : nextValue))
        : nextValue;
    const savedDisp = (data && typeof data === 'object')
        ? (data.displays?.[fieldName] ?? data.display ?? data.label ?? displayText)
        : displayText;

    commitSuccess(session, savedVal, savedDisp, data, result.detail?.response ?? null);
}

async function saveSession(session = activeSession, { fromBlur = false } = {}) {
    if (!session || session.loading) return;
    const host = resolveSessionHost(session);
    if (!host) return;

    const { value: nextValue, displayText } = extractEditorState(session.groupEl, session.config, session.lastWidgetEvent);

    // Defer constraint errors until user modifies an untouched required field or submits explicitly
    if (fromBlur && valuesEqual(nextValue, session.initialValue) && !session.hasError) {
        cancelSession(session, { restoreFocus: false });
        return;
    }

    // HTML5 built-in validity check (except custom template controls without native constraints)
    const primaryControl = session.groupEl.querySelector('input:not([type="hidden"]), textarea, select');
    if (primaryControl && typeof primaryControl.checkValidity === 'function' && !primaryControl.checkValidity()) {
        showSessionError(session, primaryControl.validationMessage || t('validation_failed', 'Invalid value.'));
        primaryControl.focus();
        return;
    }

    if (valuesEqual(nextValue, session.initialValue) && !session.hasError) {
        cancelSession(session);
        return;
    }

    clearSessionError(session);

    const beforeSaveEvent = new CustomEvent('vibe:editable:save', {
        bubbles: true,
        cancelable: true,
        detail: { id: session.id, name: session.config.name, value: nextValue, previousValue: session.initialValue },
    });
    if (!host.dispatchEvent(beforeSaveEvent)) return;

    const { mode, config } = { mode: session.config.mode, config: session.config };

    if (mode === 'livewire') {
        session.reqSeq += 1;
        const seq = session.reqSeq;
        setLoadingState(session, true);
        try {
            const wire = resolveLivewire(host);
            if (!wire) {
                throw new Error(t('livewire_missing', 'Livewire component context not found.'));
            }
            const prevErrors = { ...(wire.__instance?.snapshot?.memo?.errors || {}) };

            if (config.wireModel && config.wireSave) {
                wire.set(config.wireModel, nextValue, false);
                await wire.call(config.wireSave, ...(Array.isArray(config.wireParams) ? config.wireParams : []), nextValue);
            } else if (config.wireSave) {
                await wire.call(config.wireSave, ...(Array.isArray(config.wireParams) ? config.wireParams : []), nextValue);
            } else if (config.wireModel) {
                await wire.set(config.wireModel, nextValue, true);
            }

            if (seq !== session.reqSeq) return;

            const activeHost = resolveSessionHost(session) || host;
            const updatedWire = resolveLivewire(activeHost) || wire;
            const valErr = extractLivewireFieldError(updatedWire, config.errorName, prevErrors, activeHost);
            if (valErr) {
                emitSessionFailure(session, valErr, null, null, { notifyToast: true });
                return;
            }
            commitSuccess(session, nextValue, displayText);
        } catch (err) {
            if (seq !== session.reqSeq) return;
            emitSessionFailure(session, err?.message || t('save_failed', 'Failed to save changes.'), err, null, { notifyToast: true });
        }
        return;
    }

    if (mode === 'api') {
        session.reqSeq += 1;
        const seq = session.reqSeq;
        session.abortController = new AbortController();
        setLoadingState(session, true);
        try {
            if (!config.url) {
                throw new Error(t('url_missing', 'API endpoint URL is missing.'));
            }
            if (!isSafeUrl(config.url)) {
                throw new Error(t('unsafe_url', 'Blocked unsafe API endpoint URL.'));
            }
            const req = await buildApiRequest({
                component: 'editable',
                el: host,
                url: config.url,
                method: config.method || 'PATCH',
                body: { [config.name]: nextValue },
                fetchOptions: { signal: session.abortController.signal },
            });

            const res = await fetch(req.url, req.fetchOptions);
            if (seq !== session.reqSeq) return;

            const ct = res.headers.get('content-type') || '';
            const data = ct.includes('application/json')
                ? await res.json().catch(() => null)
                : await res.text().catch(() => null);

            if (!res.ok) {
                const parsed = parseHttpError(res.status, data, getI18n(), config.errorName);
                emitSessionFailure(session, parsed.message || t('save_failed', 'Failed to save changes.'), data, res, { notifyToast: true });
                return;
            }

            const finalVal = (data && typeof data === 'object') ? (data.value ?? nextValue) : nextValue;
            const finalDisp = (data && typeof data === 'object') ? (data.display ?? data.label ?? displayText) : displayText;
            commitSuccess(session, finalVal, finalDisp, data, res);
        } catch (err) {
            if (err && err.name === 'AbortError') return;
            if (seq !== session.reqSeq) return;
            const parsed = parseHttpError(0, null, getI18n(), config.errorName);
            emitSessionFailure(session, parsed.message || err?.message || t('save_failed', 'Failed to save changes.'), err, null, { notifyToast: true });
        }
        return;
    }

    const autoForm = resolveAutoSubmitForm(host);
    if (autoForm) {
        await submitEnclosingForm(session, autoForm, nextValue, displayText);
        return;
    }

    commitSuccess(session, nextValue, displayText);
}

function applyControlAccessibility(control, config) {
    if (!control) return;
    control.setAttribute('aria-invalid', 'false');
    const accessibleName = config.label || config.placeholder || config.name;
    if (accessibleName) {
        control.setAttribute('aria-label', accessibleName);
    }
    const descId = config.id ? `${config.id}-description` : null;
    if (descId && typeof document !== 'undefined' && document.getElementById(descId)) {
        control.setAttribute('aria-describedby', descId);
    }
}

function buildBuiltinControl(config, initialValue, sizePreset) {
    if (config.type === 'textarea') {
        const ta = document.createElement('textarea');
        ta.rows = config.rows;
        ta.value = String(initialValue ?? '');
        ta.placeholder = config.placeholder || '';
        ta.required = config.required;
        ta.className = `${CONTROL_BASE_CLASSES} ${sizePreset.textarea} resize-y min-h-[2.5rem]`;
        applyControlAccessibility(ta, config);
        if (config.autoResize) {
            requestAnimationFrame(() => resizeTextarea(ta));
            ta.addEventListener('input', () => resizeTextarea(ta));
        }
        return ta;
    }

    if (config.type === 'select') {
        const sel = document.createElement('select');
        sel.required = config.required;
        sel.className = `${CONTROL_BASE_CLASSES} ${sizePreset.select} cursor-pointer`;
        applyControlAccessibility(sel, config);
        config.options.forEach((opt) => {
            const optionEl = document.createElement('option');
            optionEl.value = String(opt.value);
            optionEl.textContent = String(opt.label);
            if (String(opt.value) === String(initialValue ?? '')) {
                optionEl.selected = true;
            }
            sel.appendChild(optionEl);
        });
        return sel;
    }

    const input = document.createElement('input');
    input.type = config.type === 'datetime'
        ? 'datetime-local'
        : (['email', 'url', 'tel', 'number', 'date', 'time', 'password'].includes(config.type) ? config.type : 'text');
    input.value = String(initialValue ?? '');
    input.placeholder = config.placeholder || '';
    input.required = config.required;
    input.className = `${CONTROL_BASE_CLASSES} ${sizePreset.control}`;
    applyControlAccessibility(input, config);
    return input;
}

function initUnmountedAlpineSubtree(root) {
    if (!root || typeof window === 'undefined' || !window.Alpine || typeof window.Alpine.initTree !== 'function') return;
    try {
        window.Alpine.initTree(root);
    } catch (err) {
        console.error('[VibeEditable] Alpine initTree error:', err);
    }
}

export function openSession(host) {
    if (!host || !host.hasAttribute('vibe:editable')) return null;
    const config = readConfig(host);
    if (config.disabled || config.readonly) return null;

    if (activeSession) {
        if (activeSession.host === host) return activeSession;
        cancelSession(activeSession, { restoreFocus: false });
    }

    const initialValue = readHostValue(host, Boolean(config.wireModel));
    const sizePreset = SIZE_CLASSES[config.size] || SIZE_CLASSES.md;

    const triggerEl = host.querySelector(':scope > .vibe-editable-trigger, :scope > .vibe-editable-display-wrap .vibe-editable-trigger');
    const displayWrap = host.querySelector(':scope > .vibe-editable-display-wrap');
    if (displayWrap) {
        displayWrap.classList.add('hidden');
        displayWrap.style.display = 'none';
    }
    if (triggerEl) {
        triggerEl.classList.add('hidden');
        triggerEl.style.display = 'none';
        triggerEl.setAttribute('aria-expanded', 'true');
    }

    host.classList.add('is-editing');
    const existingServerError = host.querySelector(':scope > .vibe-editable-error');

    const groupEl = document.createElement('div');
    groupEl.setAttribute('role', 'group');
    groupEl.className = `vibe-editable-editor flex ${config.actionLayout === 'below' ? 'flex-col items-stretch gap-1.5' : 'items-center gap-1'} w-full min-w-0`;

    const controlSlot = document.createElement('div');
    controlSlot.className = 'vibe-editable-control-wrap flex-1 min-w-0';

    const localTemplate = host.querySelector(':scope > template.vibe-editable-editor-template');
    const sharedTemplateId = host.getAttribute('vibe:editable:template');
    const sharedTemplate = !localTemplate && sharedTemplateId ? document.getElementById(sharedTemplateId) : null;
    const template = localTemplate || sharedTemplate;
    const isSlotted = Boolean(template);
    if (isSlotted) {
        const frag = template.content.cloneNode(true);
        controlSlot.appendChild(frag);
    } else {
        const builtControl = buildBuiltinControl(config, initialValue, sizePreset);
        controlSlot.appendChild(builtControl);
    }
    groupEl.appendChild(controlSlot);

    let saveBtn = null;
    let cancelBtn = null;
    if (config.actions) {
        const actionsWrap = document.createElement('div');
        actionsWrap.className = `vibe-editable-actions inline-flex items-center gap-1 shrink-0 ${config.actionLayout === 'below' ? 'justify-end' : ''}`;

        saveBtn = document.createElement('button');
        saveBtn.type = 'button';
        saveBtn.setAttribute('aria-label', config.saveLabel);
        saveBtn.title = config.saveLabel;
        saveBtn.className = `vibe-editable-save inline-flex items-center justify-center shrink-0 bg-primary text-primary-foreground hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-50 ${sizePreset.button}`;
        saveBtn.appendChild(createSvgIcon('M20 6 9 17l-5-5', sizePreset.icon));

        cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.setAttribute('aria-label', config.cancelLabel);
        cancelBtn.title = config.cancelLabel;
        cancelBtn.className = `vibe-editable-cancel inline-flex items-center justify-center shrink-0 border border-border bg-background text-muted-foreground hover:bg-muted hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring transition-colors cursor-pointer disabled:opacity-50 ${sizePreset.button}`;
        cancelBtn.appendChild(createSvgIcon('M18 6 6 18M6 6l12 12', sizePreset.icon));

        actionsWrap.appendChild(saveBtn);
        actionsWrap.appendChild(cancelBtn);
        groupEl.appendChild(actionsWrap);
    }

    if (existingServerError) {
        host.insertBefore(groupEl, existingServerError);
        const primaryCtrl = groupEl.querySelector('input:not([type="hidden"]), textarea, select');
        if (primaryCtrl) {
            linkControlError(host, primaryCtrl, true);
        }
    } else {
        host.appendChild(groupEl);
    }

    // Elevate enclosing table cell / card while active so dropdowns / popovers render cleanly above siblings
    const cleanupFns = [];
    const tableCell = host.closest('td, .vibe-table-cell, .vibe-card');
    if (tableCell) {
        tableCell.classList.add('relative', 'z-30');
        cleanupFns.push(() => tableCell.classList.remove('z-30'));
    }

    const session = {
        id: config.id,
        host,
        config,
        groupEl,
        saveBtn,
        cancelBtn,
        initialValue,
        isSlotted,
        isSyncing: isSlotted,
        lastWidgetEvent: null,
        isComposing: false,
        hasError: Boolean(existingServerError),
        loading: false,
        reqSeq: 0,
        abortController: null,
        blurTimer: null,
        cleanupFns,
    };
    activeSession = session;

    if (isSlotted) {
        initUnmountedAlpineSubtree(controlSlot);
        const syncPopups = attachFloatingPopupFix(host, controlSlot, cleanupFns);
        let autoOpened = false;
        const autoOpenWidget = () => {
            if (autoOpened || activeSession !== session) return;
            const selectEl = controlSlot.querySelector('.vibe-select, [vibe\\:select]');
            if (selectEl) {
                const sData = getAlpineData(selectEl);
                if (sData && typeof sData.toggle === 'function' && !sData.open) {
                    autoOpened = true;
                    sData.toggle();
                    requestAnimationFrame(() => syncPopups());
                    return;
                }
            }
            const dtEl = controlSlot.querySelector('.vibe-date-time, [vibe\\:date-time]');
            if (dtEl) {
                const dData = getAlpineData(dtEl);
                if (dData && 'isOpen' in dData && !dData.isOpen) {
                    autoOpened = true;
                    dData.isOpen = true;
                    requestAnimationFrame(() => syncPopups());
                }
            }
        };
        const runSync = () => {
            if (activeSession !== session) return;
            session.isSyncing = true;
            syncValueIntoCustomEditor(controlSlot, initialValue);
            requestAnimationFrame(() => {
                if (activeSession !== session) return;
                session.isSyncing = false;
                const openTimer = setTimeout(autoOpenWidget, 20);
                cleanupFns.push(() => clearTimeout(openTimer));
            });
        };
        requestAnimationFrame(runSync);
        ['vibe-select-ready', 'vibe-date-time-ready'].forEach((readyEvt) => {
            const onReady = () => runSync();
            window.addEventListener(readyEvt, onReady, { once: true });
            cleanupFns.push(() => window.removeEventListener(readyEvt, onReady));
        });
    }

    // Wire IME, keyboard, button, and blur listeners
    groupEl.addEventListener('compositionstart', () => { session.isComposing = true; });
    groupEl.addEventListener('compositionend', () => { session.isComposing = false; });

    groupEl.addEventListener('input', () => clearSessionError(session));
    groupEl.addEventListener('change', (e) => {
        if (e.target?.closest?.('[vibe\\:select], [vibe\\:date-time]')) return;
        clearSessionError(session);
        if (config.saveOnChange && !session.isSyncing) {
            saveSession(session);
        }
    });
    groupEl.addEventListener('vibe-select-change', (e) => {
        session.lastWidgetEvent = { type: 'vibe-select-change', value: e.detail?.value };
        clearSessionError(session);
        if (config.saveOnChange && !session.isSyncing) {
            saveSession(session);
        }
    });
    groupEl.addEventListener('vibe-date-time-change', (e) => {
        session.lastWidgetEvent = { type: 'vibe-date-time-change', value: e.detail?.value };
        clearSessionError(session);
        if (config.saveOnChange && !session.isSyncing) {
            saveSession(session);
        }
    });

    groupEl.addEventListener('keydown', (e) => {
        // IME guard: never submit or cancel while IME composition is active
        if (e.isComposing || e.keyCode === 229 || session.isComposing) {
            return;
        }

        if (e.key === 'Escape') {
            if (e.defaultPrevented || hasOpenChildPopup(controlSlot)) return;
            e.preventDefault();
            e.stopPropagation();
            cancelSession(session);
            return;
        }

        if (e.key === 'Enter') {
            if (e.target.closest('button')) return;
            if (hasOpenChildPopup(controlSlot)) return;

            const isTextarea = e.target.tagName === 'TEXTAREA';
            if (isTextarea) {
                if (e.shiftKey && !e.ctrlKey && !e.metaKey) return;
                const shouldCommit = config.submitOnEnter || e.ctrlKey || e.metaKey;
                if (!shouldCommit) return;
                e.preventDefault();
                e.stopPropagation();
                saveSession(session);
            } else if (
                e.target.tagName === 'INPUT'
                || e.target.tagName === 'SELECT'
                || e.target.closest?.('[role="combobox"]')
            ) {
                if (!config.submitOnEnter) return;
                e.preventDefault();
                e.stopPropagation();
                saveSession(session);
            }
        }
    });

    if (saveBtn) {
        saveBtn.addEventListener('mousedown', (e) => e.preventDefault());
        saveBtn.addEventListener('click', () => saveSession(session));
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('mousedown', (e) => e.preventDefault());
        cancelBtn.addEventListener('click', () => cancelSession(session));
    }

    if (config.saveOnBlur) {
        const openedAt = Date.now();
        const onFocusOut = (e) => {
            if (session.blurTimer) clearTimeout(session.blurTimer);
            session.blurTimer = setTimeout(() => {
                if (activeSession !== session || session.loading) return;
                const activeEl = document.activeElement;
                if (activeEl && (groupEl.contains(activeEl) || activeEl.closest('.vibe-select-dropdown, .vibe-date-time'))) {
                    return;
                }
                if (e.relatedTarget && groupEl.contains(e.relatedTarget)) return;
                if (hasOpenChildPopup(controlSlot)) return;
                saveSession(session, { fromBlur: true });
            }, 90);
        };
        groupEl.addEventListener('focusout', onFocusOut);

        if (typeof document !== 'undefined') {
            const onOutsidePointer = (e) => {
                if (Date.now() - openedAt < 60) return;
                if (activeSession !== session || session.loading) return;
                if (host.contains(e.target) || e.target?.closest?.('.vibe-editable') === host || e.target?.closest?.('.vibe-select-dropdown, .vibe-date-time')) return;
                if (hasOpenChildPopup(controlSlot)) {
                    const popupCloseTimer = setTimeout(() => {
                        if (activeSession === session && !session.loading && !hasOpenChildPopup(controlSlot)) {
                            saveSession(session, { fromBlur: true });
                        }
                    }, 60);
                    cleanupFns.push(() => clearTimeout(popupCloseTimer));
                    return;
                }
                saveSession(session, { fromBlur: true });
            };
            document.addEventListener('pointerdown', onOutsidePointer);
            cleanupFns.push(() => document.removeEventListener('pointerdown', onOutsidePointer));
        }
    }

    // Focus first focusable control cleanly
    requestAnimationFrame(() => {
        if (activeSession !== session) return;
        const focusTarget = controlSlot.querySelector('input:not([type="hidden"]), textarea, select, [tabindex="0"], button');
        if (focusTarget) {
            try { focusTarget.focus({ preventScroll: true }); } catch { focusTarget.focus(); }
            if (focusTarget.tagName === 'INPUT' && ['text', 'email', 'url', 'tel', 'search'].includes(focusTarget.type) && typeof focusTarget.select === 'function') {
                try { focusTarget.select(); } catch {}
            }
        }
    });

    host.dispatchEvent(new CustomEvent('vibe:editable:edit', {
        bubbles: true,
        detail: { id: config.id, name: config.name, value: initialValue },
    }));

    return session;
}

export function syncWireModels(root = document) {
    if (typeof document === 'undefined' || typeof window === 'undefined' || !window.Livewire) return;
    const scope = root && typeof root.querySelectorAll === 'function' ? root : document;
    const nodes = scope !== document && scope.matches?.('[vibe\\:editable][vibe\\:editable\\:wire-model]')
        ? [scope, ...scope.querySelectorAll('[vibe\\:editable][vibe\\:editable\\:wire-model]')]
        : scope.querySelectorAll('[vibe\\:editable][vibe\\:editable\\:wire-model]');
    nodes.forEach((host) => {
        if (activeSession && activeSession.host === host) return;
        const wireModel = host.getAttribute('vibe:editable:wire-model');
        if (!wireModel) return;
        const wire = resolveLivewire(host);
        if (!wire || typeof wire.get !== 'function') return;
        try {
            const liveVal = wire.get(wireModel);
            if (liveVal !== undefined) {
                const currentRaw = host.getAttribute('vibe:editable:value');
                const serialized = Array.isArray(liveVal) || (typeof liveVal === 'object' && liveVal !== null) ? JSON.stringify(liveVal) : String(liveVal ?? '');
                if (!host.hasAttribute('vibe:editable:has-value') || currentRaw !== serialized) {
                    writeHostValue(host, liveVal, null);
                }
            }
        } catch {
            // ignore missing path
        }
    });
}

function bindGlobalDelegation() {
    if (typeof document === 'undefined' || delegatedBound) return;
    delegatedBound = true;

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('.vibe-editable-trigger');
        if (!trigger) return;
        const host = trigger.closest('[vibe\\:editable]');
        if (!host) return;
        const triggerMode = host.getAttribute('vibe:editable:trigger') || 'click';
        if (triggerMode === 'dblclick') return;
        openSession(host);
    });

    document.addEventListener('dblclick', (e) => {
        const trigger = e.target.closest('.vibe-editable-trigger');
        if (!trigger) return;
        const host = trigger.closest('[vibe\\:editable]');
        if (!host) return;
        if ((host.getAttribute('vibe:editable:trigger') || 'click') !== 'dblclick') return;
        openSession(host);
    });

    // Global Escape fallback: always exit active edit mode even if focus left the input (unless IME composing, child popup, or top modal open)
    document.addEventListener('keydown', (e) => {
        if (!activeSession || e.key !== 'Escape') return;
        if (e.isComposing || e.keyCode === 229 || activeSession.isComposing) return;
        if (typeof document.querySelector === 'function') {
            const openModal = document.querySelector('dialog[open], .vibe-modal[open], [role="dialog"][aria-modal="true"]');
            if (openModal && !activeSession.host?.contains(openModal)) return;
        }
        const enclosingForm = activeSession.host?.closest?.('form.vibe-form');
        const formComp = enclosingForm ? getAlpineData(enclosingForm) : null;
        if (formComp?.showConfirmPasswordModal) return;
        const controlSlot = activeSession.groupEl?.querySelector('.vibe-editable-control-wrap');
        if (e.defaultPrevented || hasOpenChildPopup(controlSlot)) return;
        e.preventDefault();
        cancelSession(activeSession);
    });

    // Sync batch <vibe:form> 422 validation errors and server-formatted displays onto enclosing editable fields
    document.addEventListener('vibe-error', (e) => {
        const form = e.detail?.form || e.target?.closest?.('form.vibe-form');
        const errors = e.detail?.error?.errors;
        if (!form || !errors || typeof errors !== 'object') return;
        form.querySelectorAll('[vibe\\:editable]').forEach((host) => {
            if (activeSession && activeSession.host === host) return;
            const errorName = host.getAttribute('vibe:editable:error-name') || host.getAttribute('vibe:editable:name') || '';
            if (!errorName || errors[errorName] === undefined) return;
            const firstErr = Array.isArray(errors[errorName]) ? errors[errorName][0] : errors[errorName];
            if (firstErr) renderHostError(host, String(firstErr));
        });
    });

    document.addEventListener('vibe-success', (e) => {
        const form = e.detail?.form || e.target?.closest?.('form.vibe-form');
        const data = e.detail?.data;
        if (!form || !data || typeof data !== 'object') return;
        form.querySelectorAll('[vibe\\:editable]').forEach((host) => {
            if (activeSession && activeSession.host === host) return;
            clearHostError(host);
            const name = host.getAttribute('vibe:editable:name') || '';
            if (!name) return;
            const nextDisp = data.displays?.[name];
            const nextVal = data.values?.[name];
            if (nextDisp !== undefined || nextVal !== undefined) {
                const currentRaw = host.getAttribute('vibe:editable:value') ?? '';
                writeHostValue(host, nextVal ?? currentRaw, nextDisp ?? null);
            }
        });
    });
}

function bindLivewireHooks() {
    if (typeof document === 'undefined' || typeof window === 'undefined' || livewireHooksBound) return;
    const attach = () => {
        if (livewireHooksBound || !window.Livewire) return;
        livewireHooksBound = true;
        if (typeof window.Livewire.hook === 'function') {
            // Preserve the active editor DOM when Livewire re-renders during validation failure
            window.Livewire.hook('morph.updating', ({ el, skip }) => {
                if (!activeSession || !el || el.nodeType !== 1) return;
                if (el === activeSession.host || (activeSession.host?.isConnected === false && activeSession.id && el.id === activeSession.id)) {
                    if (typeof skip === 'function') skip();
                }
            });
            window.Livewire.hook('commit', ({ component, succeed }) => {
                succeed(() => {
                    queueMicrotask(() => syncWireModels(component?.el || document));
                });
            });
        }
        syncWireModels();
    };
    if (window.Livewire) {
        attach();
    } else {
        document.addEventListener('livewire:init', attach, { once: true });
    }
    document.addEventListener('livewire:navigated', () => {
        if (activeSession) cancelSession(activeSession, { restoreFocus: false });
        syncWireModels();
    });
}

export const VibeEditable = {
    open: openSession,
    save: saveSession,
    cancel: cancelSession,
    syncWireModels,
    extractEditorState,
    getActiveSession: () => activeSession,
    destroy() {
        if (activeSession) cancelSession(activeSession, { restoreFocus: false });
    },
};

if (typeof window !== 'undefined') {
    window.VibeEditable = VibeEditable;
    bindGlobalDelegation();
    bindLivewireHooks();
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => syncWireModels(), { once: true });
    } else {
        syncWireModels();
    }
}

export default VibeEditable;
