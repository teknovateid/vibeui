import { useEffect, useRef } from 'react';

export interface VibeShortcutBinding {
    id: string;
    keys: string | string[];
    altKeys?: Array<string | string[]>;
    title?: string;
    description?: string;
    category?: string;
    triggerInInputs?: boolean | ((event: KeyboardEvent, comboIndex: number) => boolean);
    allowRepeat?: boolean;
    preventDefault?: boolean;
    available?: () => boolean;
    allowInModal?: boolean;
    action: (event: KeyboardEvent) => void;
}

const SHIFTED_SYMBOLS = new Set(['/', '?', '+', '{', '}', '|', ':', '"', '<', '>', '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '~', '_']);
const CODE_KEY_MAP: Record<string, string> = { Slash: '/', BracketLeft: '[', BracketRight: ']', Space: 'space' };
const TOKEN_ALIASES: Record<string, string> = { ctrl: 'control', cmd: 'meta', command: 'meta', esc: 'escape', del: 'delete', plus: '+' };
const KEY_LABELS: Record<string, string> = {
    control: 'Ctrl',
    ctrl: 'Ctrl',
    meta: '⌘',
    cmd: '⌘',
    shift: 'Shift',
    plus: '+',
    space: 'Space',
    arrowleft: '←',
    arrowright: '→',
    arrowup: '↑',
    arrowdown: '↓',
    escape: 'Esc',
    esc: 'Esc',
    delete: 'Delete',
    del: 'Delete',
    backspace: 'Backspace',
    enter: 'Enter',
};

export function isApplePlatform(): boolean {
    if (typeof navigator === 'undefined') {
        return false;
    }

    const uaData = (navigator as Navigator & { userAgentData?: { platform?: string } }).userAgentData;
    return /mac|iphone|ipad|ipod/i.test(uaData?.platform || navigator.platform || '');
}

export function parseShortcutCombo(combo: string | string[]): string[] {
    if (Array.isArray(combo)) {
        return combo;
    }

    const trimmed = String(combo || '').trim();
    if (trimmed === '+') {
        return ['+'];
    }

    return trimmed
        .split('+')
        .map((part) => part.trim())
        .filter(Boolean);
}

export function formatShortcutKeys(combo: string | string[]): string[] {
    const apple = isApplePlatform();

    return parseShortcutCombo(combo).map((token) => {
        const lower = token.toLowerCase();
        if (lower === 'mod') {
            return apple ? '⌘' : 'Ctrl';
        }
        if (lower === 'alt') {
            return apple ? '⌥' : 'Alt';
        }

        return KEY_LABELS[lower] ?? token.toUpperCase();
    });
}

function normalizeEventCode(event: KeyboardEvent): string {
    const code = event.code || '';
    if (/^Key[A-Z]$/.test(code)) {
        return code.slice(3).toLowerCase();
    }
    if (/^Digit[0-9]$/.test(code)) {
        return code.slice(5);
    }

    return CODE_KEY_MAP[code] || '';
}

function normalizeToken(token: string): string {
    const lower = token.toLowerCase();
    if (lower === 'mod') {
        return isApplePlatform() ? 'meta' : 'control';
    }

    return TOKEN_ALIASES[lower] ?? lower;
}

export function matchesShortcutCombo(event: KeyboardEvent, combo: string[]): boolean {
    if (combo.length === 0) {
        return false;
    }

    let ctrl = false;
    let meta = false;
    let alt = false;
    let shift = false;
    let target: string | null = null;

    for (const raw of combo) {
        const k = normalizeToken(raw);
        if (k === 'control') ctrl = true;
        else if (k === 'meta') meta = true;
        else if (k === 'alt') alt = true;
        else if (k === 'shift') shift = true;
        else target = k;
    }

    if (!target || event.ctrlKey !== ctrl || event.metaKey !== meta || event.altKey !== alt) {
        return false;
    }

    if (shift ? !event.shiftKey : event.shiftKey && !SHIFTED_SYMBOLS.has(target)) {
        return false;
    }

    const key = event.key === ' ' ? 'space' : String(event.key || '').toLowerCase();
    if (key === target) {
        return true;
    }

    return (alt || ctrl || meta) && normalizeEventCode(event) === target;
}

function isEditableElement(el: Element | null): boolean {
    if (!el) {
        return false;
    }

    const htmlEl = el as HTMLElement;

    return Boolean(
        htmlEl.isContentEditable ||
            ['INPUT', 'TEXTAREA', 'SELECT'].includes(el.tagName) ||
            el.closest('[contenteditable="true"], [role="textbox"], [role="searchbox"]')
    );
}

/**
 * Declarative, SSR-safe React hook for registering keyboard shortcuts that automatically
 * clean up on component unmount and guard against IME composition.
 */
export function useVibeShortcut(bindings: VibeShortcutBinding[], enabled = true): void {
    const latestBindings = useRef(bindings);
    latestBindings.current = bindings;

    useEffect(() => {
        if (!enabled || typeof document === 'undefined') {
            return;
        }

        const handleKeydown = (event: KeyboardEvent) => {
            if (event.isComposing || event.keyCode === 229 || event.defaultPrevented) {
                return;
            }

            const inInput = isEditableElement(document.activeElement);
            const hasBlockingModal = Boolean(
                document.querySelector(
                    'dialog[open], [role="alertdialog"], .vibe-sheet.is-expanded.vibe-sheet-fixed, .vibe-sheet.is-expanded.vibe-sheet-absolute, [role="menu"], [role="listbox"], [role="combobox"][aria-expanded="true"]',
                ),
            );

            for (const binding of latestBindings.current) {
                const combos = [parseShortcutCombo(binding.keys), ...(binding.altKeys ?? []).map(parseShortcutCombo)];
                const matchIndex = combos.findIndex((combo) => matchesShortcutCombo(event, combo));
                if (matchIndex === -1) {
                    continue;
                }

                const allowInput =
                    typeof binding.triggerInInputs === 'function'
                        ? binding.triggerInInputs(event, matchIndex)
                        : Boolean(binding.triggerInInputs);

                if ((hasBlockingModal && !binding.allowInModal && !allowInput) || (inInput && !allowInput) || (event.repeat && !binding.allowRepeat)) {
                    continue;
                }
                if (binding.available && !binding.available()) {
                    continue;
                }

                if (binding.preventDefault !== false) {
                    event.preventDefault();
                }

                binding.action(event);

                return;
            }
        };

        document.addEventListener('keydown', handleKeydown);

        return () => {
            document.removeEventListener('keydown', handleKeydown);
        };
    }, [enabled]);
}
