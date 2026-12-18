// @vitest-environment jsdom
import { describe, expect, it, vi } from 'vitest';
import { vibeChat } from '../chat';
import { vibePromptTextarea } from '../textarea';

function mountPromptHarness(configOverrides: Record<string, unknown> = {}) {
    const root = document.createElement('div');
    const textarea = document.createElement('textarea');
    root.appendChild(textarea);

    const mentionPayload = document.createElement('script');
    mentionPayload.type = 'application/json';
    mentionPayload.textContent = JSON.stringify({
        items: configOverrides.mentionItems ?? [],
        selected: configOverrides.selectedMentions ?? [],
    });
    root.appendChild(mentionPayload);
    document.body.appendChild(root);

    const ctrl = vibePromptTextarea({
        id: 'test-prompt',
        mentionsEnabled: true,
        staticMentions: true,
        mentionDebounce: 0,
        mentionTriggers: ['@', '/'],
        mentionItems: [
            {
                id: 'matcha',
                label: 'Uji Matcha Latte',
                subtitle: 'Drinks',
                trigger: '@',
                children: [
                    { id: 'matcha-oat', label: 'Oat Milk', subtitle: 'Rp 36.000' },
                    { id: 'matcha-reg', label: 'Regular Ice', subtitle: 'Rp 32.000' },
                ],
            },
            { id: 'stock', label: 'stock-report', subtitle: 'Check low stock', trigger: '/' },
        ],
        ...configOverrides,
    }) as Record<string, any>;

    ctrl.$el = root;
    ctrl.$refs = { textarea, mentionPayload };
    ctrl.$nextTick = (cb: () => void) => cb();
    ctrl.init();

    return { root, textarea, mentionPayload, ctrl };
}

describe('Blade vibePromptTextarea & vibeChat JS engine', () => {
    it('triggers @mention at word boundary, ignores email mid-word, navigates variants with keyboard, and cleans token on select', () => {
        const searchEvents: Array<{ trigger: string; query: string }> = [];
        const selectEvents: Array<any> = [];
        const removeEvents: Array<any> = [];
        const { root, textarea, ctrl } = mountPromptHarness();

        root.addEventListener('vibe:prompt-mention-search', (e: Event) => {
            searchEvents.push((e as CustomEvent).detail);
        });
        root.addEventListener('vibe:prompt-mention-select', (e: Event) => {
            selectEvents.push((e as CustomEvent).detail);
        });
        root.addEventListener('vibe:prompt-mention-remove', (e: Event) => {
            removeEvents.push((e as CustomEvent).detail);
        });

        // Email address should NOT trigger mention picker
        textarea.value = 'user@example.com';
        textarea.setSelectionRange(16, 16);
        ctrl.onInput({ target: textarea });
        expect(ctrl.mentionOpen).toBe(false);

        // Typing "@mat" triggers picker and search event
        textarea.value = 'Check @mat';
        textarea.setSelectionRange(10, 10);
        ctrl.onInput({ target: textarea });
        expect(ctrl.mentionOpen).toBe(true);
        expect(ctrl.mentionTrigger).toBe('@');
        expect(ctrl.mentionQuery).toBe('mat');
        expect(searchEvents.at(-1)).toEqual({ id: 'test-prompt', trigger: '@', query: 'mat' });
        expect(ctrl.filteredMentionItems).toHaveLength(1);

        // ArrowRight drills into children variants; Enter selects child & strips "@mat"
        ctrl.handleKeydown({ key: 'ArrowRight', preventDefault: vi.fn() });
        expect(ctrl.mentionParent?.id).toBe('matcha');
        expect(ctrl.filteredMentionItems).toHaveLength(2);

        const enterPrevent = vi.fn();
        ctrl.handleKeydown({ key: 'Enter', preventDefault: enterPrevent });
        expect(enterPrevent).toHaveBeenCalled();
        expect(ctrl.mentionOpen).toBe(false);
        expect(textarea.value).toBe('Check ');
        expect(ctrl.selectedMentions).toHaveLength(1);
        expect(ctrl.selectedMentions[0].id).toBe('matcha-oat');
        expect(selectEvents).toHaveLength(1);

        // Remove chip emits event cleanly
        ctrl.removeMention(0);
        expect(removeEvents).toHaveLength(1);
        expect(ctrl.selectedMentions).toHaveLength(0);
    });

    it('supports /, #, @ trigger switching, ArrowDown/Up/Right/Left without keyup reset, Enter select, and Escape persistence', () => {
        const { textarea, ctrl } = mountPromptHarness({
            mentionTriggers: ['@', '/', '#'],
            mentionItems: [
                {
                    id: 'matcha',
                    label: 'Uji Matcha Latte',
                    trigger: '@',
                    children: [
                        { id: 'matcha-oat', label: 'Oat Milk' },
                        { id: 'matcha-almond', label: 'Almond Milk' },
                    ],
                },
                { id: 'croissant', label: 'Butter Croissant', trigger: '@' },
                { id: 'cmd-stock', label: 'stock-report', trigger: '/' },
                { id: 'cmd-sales', label: 'sales-summary', trigger: '/' },
                { id: 'tag-vip', label: 'meja-vip', trigger: '#' },
            ],
        });

        // Typing "/" shows only "/" items
        textarea.value = '/';
        textarea.setSelectionRange(1, 1);
        ctrl.onInput({ target: textarea });
        expect(ctrl.mentionOpen).toBe(true);
        expect(ctrl.mentionTrigger).toBe('/');
        expect(ctrl.filteredMentionItems.map((i: any) => i.id)).toEqual(['cmd-stock', 'cmd-sales']);

        // ArrowDown & ArrowUp cycle through items and stopPropagation
        const arrowDown = { key: 'ArrowDown', preventDefault: vi.fn(), stopPropagation: vi.fn() };
        ctrl.handleKeydown(arrowDown);
        expect(arrowDown.preventDefault).toHaveBeenCalled();
        expect(arrowDown.stopPropagation).toHaveBeenCalled();
        expect(ctrl.mentionActiveIndex).toBe(1);

        const arrowUp = { key: 'ArrowUp', preventDefault: vi.fn(), stopPropagation: vi.fn() };
        ctrl.handleKeydown(arrowUp);
        expect(ctrl.mentionActiveIndex).toBe(0);

        // Escape dismisses popup and keeps it closed if detectMention runs again (e.g. click/keyup)
        const escEvt = { key: 'Escape', preventDefault: vi.fn(), stopPropagation: vi.fn() };
        ctrl.handleKeydown(escEvt);
        expect(escEvt.preventDefault).toHaveBeenCalled();
        expect(escEvt.stopPropagation).toHaveBeenCalled();
        expect(ctrl.mentionOpen).toBe(false);
        ctrl.detectMention();
        expect(ctrl.mentionOpen).toBe(false);

        // Typing "#" opens "#" items
        textarea.value = '#meja';
        textarea.setSelectionRange(5, 5);
        ctrl.onInput({ target: textarea });
        expect(ctrl.mentionOpen).toBe(true);
        expect(ctrl.mentionTrigger).toBe('#');
        expect(ctrl.filteredMentionItems.map((i: any) => i.id)).toEqual(['tag-vip']);

        // Typing "@" opens "@" items; ArrowRight drills down and subsequent detectMention (@keyup.right) does NOT reset drilldown
        textarea.value = '@';
        textarea.setSelectionRange(1, 1);
        ctrl.onInput({ target: textarea });
        expect(ctrl.filteredMentionItems.map((i: any) => i.id)).toEqual(['matcha', 'croissant']);

        ctrl.handleKeydown({ key: 'ArrowRight', preventDefault: vi.fn(), stopPropagation: vi.fn() });
        expect(ctrl.mentionParent?.id).toBe('matcha');
        ctrl.handleKeydown({ key: 'ArrowDown', preventDefault: vi.fn(), stopPropagation: vi.fn() });
        expect(ctrl.mentionActiveIndex).toBe(1);

        // Simulate @keyup.right="detectMention()" firing right after ArrowRight
        ctrl.detectMention();
        expect(ctrl.mentionParent?.id).toBe('matcha');
        expect(ctrl.mentionActiveIndex).toBe(1);

        // ArrowLeft returns to parent level
        ctrl.handleKeydown({ key: 'ArrowLeft', preventDefault: vi.fn(), stopPropagation: vi.fn() });
        expect(ctrl.mentionParent).toBeNull();
        expect(ctrl.mentionActiveIndex).toBe(0);

        // ArrowRight again + Enter selects first child and cleans "@" token
        ctrl.handleKeydown({ key: 'ArrowRight', preventDefault: vi.fn(), stopPropagation: vi.fn() });
        ctrl.handleKeydown({ key: 'Enter', preventDefault: vi.fn(), stopPropagation: vi.fn() });
        expect(ctrl.mentionOpen).toBe(false);
        expect(textarea.value).toBe('');
        expect(ctrl.selectedMentions.some((m: any) => m.id === 'matcha-oat')).toBe(true);
    });

    it('supports hasContext, loadingMode="spinner", suggestions, and vibe:prompt-reset synchronization', () => {
        const stopEvents = vi.fn();
        const suggestionEvents: Array<any> = [];
        const { root, textarea, ctrl } = mountPromptHarness({
            mentionsEnabled: false,
            hasContext: true,
            loading: true,
            loadingMode: 'spinner',
        });

        root.addEventListener('vibe:prompt-stop', stopEvents);
        root.addEventListener('vibe:prompt-suggestion', (e: Event) => {
            suggestionEvents.push((e as CustomEvent).detail);
        });

        // Empty text allowed because hasContext is true, but blocked while loading
        expect(ctrl.hasContent).toBe(true);
        expect(ctrl.canSubmit).toBe(false);

        // Spinner mode must NOT dispatch stop event
        const clickPrevent = vi.fn();
        ctrl.handleActionClick({ preventDefault: clickPrevent });
        expect(clickPrevent).toHaveBeenCalled();
        expect(stopEvents).not.toHaveBeenCalled();

        // Attribute mutation from Livewire disables loading
        root.setAttribute('vibe:prompt:loading', '0');
        ctrl.syncPropsFromDom();
        expect(ctrl.isLoading).toBe(false);
        expect(ctrl.canSubmit).toBe(true);

        // Applying suggestion updates value + count + dispatches event
        ctrl.applySuggestion({ label: 'Check stock', prompt: 'Check today stock levels' });
        expect(textarea.value).toBe('Check today stock levels');
        expect(ctrl.count).toBe('Check today stock levels'.length);
        expect(suggestionEvents).toHaveLength(1);

        // Dispatching vibe:prompt-reset resets text and counter cleanly
        window.dispatchEvent(new CustomEvent('vibe:prompt-reset', { detail: { id: 'test-prompt' } }));
        expect(textarea.value).toBe('');
        expect(ctrl.count).toBe(0);
    });

    it('renders XSS-safe optimistic bubbles + typing indicator in wire:ignore layer and clears cleanly', () => {
        const root = document.createElement('div');
        const log = document.createElement('div');
        const optimistic = document.createElement('div');
        optimistic.setAttribute('wire:ignore', '');
        log.appendChild(optimistic);
        root.appendChild(log);
        document.body.appendChild(root);

        const chat = vibeChat({ id: 'live-chat', autoScroll: true }) as Record<string, any>;
        chat.$el = root;
        chat.$refs = { log, optimistic };
        chat.init();

        window.dispatchEvent(
            new CustomEvent('vibe:chat-optimistic', {
                detail: {
                    id: 'live-chat',
                    text: '<img src=x onerror=alert(1)> Hello AI',
                    showTyping: true,
                    typingLabel: 'Thinking...',
                },
            }),
        );

        expect(optimistic.querySelectorAll('[vibe\\:chat\\:optimistic]')).toHaveLength(2);
        expect(optimistic.innerHTML).not.toContain('<img');
        expect(optimistic.textContent).toContain('<img src=x onerror=alert(1)> Hello AI');
        expect(optimistic.textContent).toContain('Thinking...');

        window.dispatchEvent(new CustomEvent('vibe:chat-optimistic-clear', { detail: { id: 'live-chat' } }));
        expect(optimistic.children).toHaveLength(0);
        chat.destroy();
    });
});
