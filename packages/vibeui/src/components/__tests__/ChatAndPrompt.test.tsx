import * as React from 'react';
import { act, fireEvent, render, screen, waitFor } from '@testing-library/react';
import { describe, expect, it, vi } from 'vitest';
import { Chat, ChatBubble, ChatConfirm, ChatContent, ChatFooter, ChatHeader } from '../Chat';
import { TextareaPrompt } from '../TextareaPrompt';

describe('React Chat, ChatBubble & TextareaPrompt', () => {
    it('supports fullHeight, surface variants (transparent/floating/glass), and frameless surface={false}', () => {
        const { container } = render(
            <div>
                <Chat
                    id="react-fh-chat"
                    surface
                    fullHeight
                    headerVariant="transparent"
                    composerVariant="transparent"
                    footerVariant="transparent"
                    header={<span>Header</span>}
                    composer={<TextareaPrompt name="p1" variant="transparent" />}
                    footer={<span>Transparent footer</span>}
                >
                    <ChatBubble>Hello</ChatBubble>
                </Chat>

                <Chat
                    id="react-floating-chat"
                    surface={false}
                    composerVariant="floating"
                    footerVariant="glass"
                    composer={<TextareaPrompt name="p2" variant="glass" />}
                    footer={<span>Glass footer</span>}
                >
                    <ChatBubble>Frameless body</ChatBubble>
                </Chat>

                <TextareaPrompt name="p3" variant="minimal" />
            </div>,
        );

        const fh = container.querySelector('#react-fh-chat');
        expect(fh?.className).toContain('vibe-chat-full-height');
        expect(fh?.className).toContain('overflow-visible');
        expect(fh?.querySelector('.vibe-chat-header')?.className).toContain('bg-transparent');
        expect(fh?.querySelector('.vibe-chat-composer')?.className).toContain('bg-transparent');
        expect(fh?.querySelector('.vibe-chat-composer')?.className).toContain('z-20');
        expect(fh?.querySelector('.vibe-chat-footer')?.className).toContain('bg-transparent');
        expect(fh?.querySelector('.vibe-prompt-composer')?.className).toContain('bg-transparent');

        const fl = container.querySelector('#react-floating-chat');
        expect(fl?.className).not.toContain('vibe-chat-surface');
        expect(fl?.querySelector('.vibe-chat-composer')?.className).toContain('from-background');
        expect(fl?.querySelector('.vibe-chat-footer')?.className).toContain('backdrop-blur-md');
        expect(fl?.querySelector('.vibe-prompt-composer')?.className).toContain('backdrop-blur-md');
    });

    it('renders redesigned reply styles with click-to-jump, XSS-safe rich text, extras, persistent retry, action layouts, and dynamic buttons', () => {
        const onReplyClick = vi.fn();
        const onRetry = vi.fn();
        const onEdit = vi.fn();
        const onDelete = vi.fn();
        const onAction = vi.fn();

        const { container } = render(
            <Chat surface>
                <ChatBubble id="target-1" position="start" name="Nina" time="10:00">
                    Original target message
                </ChatBubble>

                <ChatBubble
                    id="msg-rich-reply"
                    position="end"
                    rich
                    status="error"
                    errorMessage="Gateway timeout"
                    onRetry={onRetry}
                    replyStyle="inset"
                    reply={{
                        id: 'target-1',
                        author: 'Nina',
                        time: '10:00',
                        text: 'Original target message',
                        attachment: 'audit.pdf',
                        image: 'https://example.com/thumb.jpg',
                    }}
                    onReplyClick={onReplyClick}
                    extras={<div>Product Card</div>}
                    footer={<span>2 tool calls</span>}
                    copyable
                    editable
                    deletable
                    actionsVisibility="always"
                    actionsLayout="dropdown"
                    actionButtons={[{ label: 'Pin pesan', action: 'pin', icon: 'pin' }]}
                    onEdit={onEdit}
                    onDelete={onDelete}
                    onAction={onAction}
                >
                    {'**Summary**:\n- Check [Docs](/docs/react/chat)\n- Skip [Bad](javascript:alert(1))'}
                </ChatBubble>

                <ChatBubble
                    position="start"
                    replyStyle="above"
                    reply={{ author: 'Nina', text: 'Above reply quote' }}
                    actionsVisibility="always"
                    actionsLayout="below"
                    buttonsPlacement="inside"
                    buttons={[
                        {
                            label: 'Setujui',
                            action: 'approve',
                            variant: 'primary',
                            icon: 'check',
                            payload: { qty: 2 },
                        },
                        {
                            label: 'Pilih Varian',
                            type: 'dropdown',
                            items: [
                                { label: 'Oat Milk', action: 'variant', payload: { v: 'oat' }, icon: 'sparkles' },
                                { separator: true },
                                { label: 'Regular', action: 'variant', payload: { v: 'reg' } },
                            ],
                        },
                        { type: 'pill', label: 'Detail', action: 'details', variant: 'secondary' },
                        { type: 'icon', title: 'Helpful', action: 'helpful', icon: 'thumbs-up' },
                        { type: 'link', label: 'Open Docs', href: '/docs/react/chat' },
                    ]}
                    buttonsSlot={<span>Slot Extra CTA</span>}
                    onAction={onAction}
                >
                    AI Confirmation Body
                </ChatBubble>
            </Chat>,
        );

        // Rich formatting & XSS protection
        expect(container.querySelector('.vibe-chat-rich strong')?.textContent).toBe('Summary');
        expect(container.querySelector('.vibe-chat-rich a[href="/docs/react/chat"]')).toBeTruthy();
        expect(container.querySelector('.vibe-chat-rich a[href^="javascript:"]')).toBeNull();

        // Redesigned inset & above replies + jump click
        expect(container.querySelector('.vibe-chat-reply-inset')).toBeTruthy();
        expect(container.querySelector('.vibe-chat-reply-above')).toBeTruthy();
        expect(screen.getByText('audit.pdf')).toBeInTheDocument();
        fireEvent.click(container.querySelector('.vibe-chat-reply-inset')!);
        expect(onReplyClick).toHaveBeenCalledWith(
            'target-1',
            expect.objectContaining({ id: 'target-1', author: 'Nina' }),
        );

        // Persistent error + Retry beside custom footer + extras
        expect(screen.getByText('Product Card')).toBeInTheDocument();
        expect(screen.getByText('2 tool calls')).toBeInTheDocument();
        expect(screen.getByText('Gateway timeout')).toBeInTheDocument();
        fireEvent.click(screen.getByText('Retry sending'));
        expect(onRetry).toHaveBeenCalled();

        // Dropdown utility actions layout
        fireEvent.click(screen.getByLabelText('More actions'));
        expect(screen.getByRole('menu')).toBeInTheDocument();
        expect(screen.getByText('Pin pesan')).toBeInTheDocument();
        expect(container.querySelector('.vibe-dropdown-popover')).toBeTruthy();
        expect(container.querySelector('.vibe-dropdown-divider')).toBeTruthy();
        fireEvent.click(screen.getByText('Pin pesan'));
        expect(onAction).toHaveBeenCalledWith('pin', null, expect.objectContaining({ action: 'pin' }));

        // Dynamic inside buttons + pill + icon + link + dropdown + slot
        expect(container.querySelector('.vibe-chat-buttons-inside')).toBeTruthy();
        expect(screen.getByText('Slot Extra CTA')).toBeInTheDocument();
        expect(screen.getByText('Detail').closest('button')?.className).toContain('rounded-full');
        expect(screen.getByLabelText('Helpful')).toBeInTheDocument();
        expect(screen.getByRole('link', { name: 'Open Docs' })).toHaveAttribute('href', '/docs/react/chat');

        fireEvent.click(screen.getByRole('button', { name: 'Setujui' }));
        expect(onAction).toHaveBeenCalledWith('approve', { qty: 2 }, expect.objectContaining({ action: 'approve' }));

        fireEvent.click(screen.getByRole('button', { name: 'Pilih Varian' }));
        fireEvent.click(screen.getByText('Oat Milk'));
        expect(onAction).toHaveBeenCalledWith('variant', { v: 'oat' }, expect.objectContaining({ action: 'variant' }));
    });

    it('supports @, /, # mentions, arrow/Enter/Escape keyboard nav, suggestions, hasContext & spinner mode in TextareaPrompt', async () => {
        const onMentionSelect = vi.fn();
        const onSubmitPrompt = vi.fn();
        const onStop = vi.fn();

        const { rerender } = render(
            <TextareaPrompt
                name="react_mentions"
                loadingMode="spinner"
                hasContext
                mentionDebounce={0}
                mentionTriggers={['@', '/', '#']}
                suggestions={['Check stock today']}
                mentions={[
                    {
                        id: 'matcha',
                        label: 'Uji Matcha Latte',
                        trigger: '@',
                        children: [
                            { id: 'matcha-oat', label: 'Oat Milk' },
                            { id: 'matcha-reg', label: 'Regular' },
                        ],
                    },
                    { id: 'cmd-stock', label: 'stock-report', trigger: '/' },
                    { id: 'tag-vip', label: 'meja-vip', trigger: '#' },
                ]}
                onMentionSelect={onMentionSelect}
                onSubmitPrompt={onSubmitPrompt}
                onStop={onStop}
            />,
        );

        const textarea = screen.getByRole('combobox') as HTMLTextAreaElement;

        // Type "/" -> only "/" items appear; Escape dismisses and stays dismissed on keyUp
        fireEvent.change(textarea, { target: { value: '/', selectionStart: 1 } });
        expect(screen.getByRole('listbox')).toBeInTheDocument();
        expect(screen.getByText('stock-report')).toBeInTheDocument();
        expect(screen.queryByText('Uji Matcha Latte')).toBeNull();

        fireEvent.keyDown(textarea, { key: 'Escape' });
        expect(screen.queryByRole('listbox')).toBeNull();
        fireEvent.keyUp(textarea, { key: 'ArrowRight' });
        expect(screen.queryByRole('listbox')).toBeNull();

        // Type "@mat" -> opens "@", verifies active bg-secondary highlight & .vibe-badge category, ArrowRight drills down to children, ArrowDown moves, Enter selects & cleans token
        fireEvent.change(textarea, { target: { value: 'Check @mat', selectionStart: 10 } });
        expect(screen.getByText('Uji Matcha Latte')).toBeInTheDocument();
        const activeOption = screen.getByRole('option', { selected: true });
        expect(activeOption).toHaveClass('bg-secondary');
        expect(activeOption).not.toHaveClass('bg-accent');
        const popoverEl = screen.getByRole('listbox');
        expect(popoverEl.querySelector('.vibe-badge')).not.toBeNull();
        fireEvent.keyDown(textarea, { key: 'ArrowRight' });
        expect(screen.getByText('Oat Milk')).toBeInTheDocument();
        fireEvent.keyDown(textarea, { key: 'ArrowDown' });
        fireEvent.keyDown(textarea, { key: 'Enter' });

        expect(onMentionSelect).toHaveBeenCalledWith(
            expect.objectContaining({
                trigger: '@',
                item: expect.objectContaining({ id: 'matcha-reg' }),
            }),
        );
        expect(textarea.value).toBe('Check ');
        expect(document.querySelector('.vibe-prompt-mention-chips .vibe-badge')).not.toBeNull();

        // Suggestion button fills prompt text
        fireEvent.click(screen.getByRole('button', { name: 'Check stock today' }));
        expect(textarea.value).toBe('Check stock today');

        // Submit passes mentions
        fireEvent.click(screen.getByLabelText('Send prompt'));
        await waitFor(() => {
            expect(onSubmitPrompt).toHaveBeenCalledWith(
                expect.objectContaining({
                    value: 'Check stock today',
                    mentions: [expect.objectContaining({ id: 'matcha-reg' })],
                }),
            );
        });

        // Spinner loadingMode disables send button & does NOT trigger onStop
        rerender(
            <TextareaPrompt
                name="react_mentions"
                loading
                loadingMode="spinner"
                hasContext
                onStop={onStop}
            />,
        );
        const sendBtn = screen.getByLabelText('Sending...');
        expect(sendBtn).toBeDisabled();
        fireEvent.click(sendBtn);
        expect(onStop).not.toHaveBeenCalled();
    });

    it('supports modular ChatHeader, ChatContent, and ChatFooter subcomponents with inheritance and overrides', () => {
        const { container } = render(
            <div>
                <Chat id="react-composed-chat" align="left" gap="sm">
                    <ChatHeader variant="floating">
                        <span>Workspace Header</span>
                    </ChatHeader>
                    <ChatContent>
                        <ChatBubble position="end" name="You">
                            Modular composed message
                        </ChatBubble>
                    </ChatContent>
                    <ChatFooter variant="floating">
                        <TextareaPrompt name="composed_react_prompt" variant="glass" />
                    </ChatFooter>
                </Chat>

                <Chat id="react-composed-empty" align="left" emptyTitle="Empty Thread">
                    <ChatContent align="right" className="p-6" emptyDescription="Send a message to start" />
                </Chat>
            </div>,
        );

        const composed = container.querySelector('#react-composed-chat')!;
        expect(composed.className).toContain('vibe-chat-surface');
        expect(composed.className).toContain('relative');
        expect(composed.querySelectorAll('[role="log"]')).toHaveLength(1);
        expect(composed.querySelectorAll('.vibe-chat-header')).toHaveLength(1);
        expect(composed.querySelectorAll('.vibe-chat-footer')).toHaveLength(1);
        expect(composed.querySelector('.vibe-chat-header')?.className).toContain('vibe-chat-header-floating');
        expect(composed.querySelector('.vibe-chat-header')?.className).toContain('absolute');
        expect(composed.querySelector('.vibe-chat-header')?.className).toContain('inset-x-3');
        expect(composed.querySelector('.vibe-chat-header')?.className).toContain('top-3');
        expect(composed.querySelector('.vibe-chat-header')?.className).toContain('rounded-xl');
        expect(composed.querySelector('.vibe-chat-header')?.className).toContain('backdrop-blur-md');
        expect(composed.querySelector('.vibe-chat-content')?.className).toContain('vibe-chat-log');
        expect(composed.querySelector('.vibe-chat-content')?.className).toContain('vibe-chat-left');
        expect(composed.querySelector('.vibe-chat-content')?.className).toContain('gap-2');
        expect(composed.querySelector('.vibe-chat-footer')?.className).toContain('vibe-chat-footer-floating');
        expect(composed.querySelector('.vibe-chat-footer')?.className).toContain('absolute');
        expect(composed.querySelector('.vibe-chat-footer')?.className).toContain('bottom-0');
        expect(composed.querySelector('.vibe-chat-footer')?.className).toContain('pointer-events-none');
        expect(composed.querySelector('.vibe-chat-footer')?.className).toContain('from-card');
        expect(screen.getByText('Modular composed message')).toBeInTheDocument();

        const emptyComposed = container.querySelector('#react-composed-empty')!;
        const emptyLog = emptyComposed.querySelector('.vibe-chat-content')!;
        expect(emptyLog.className).toContain('vibe-chat-right');
        expect(emptyLog.className).toContain('p-6');
        expect(emptyLog.className).not.toContain('p-4');
        expect(screen.getByText('Empty Thread')).toBeInTheDocument();
        expect(screen.getByText('Send a message to start')).toBeInTheDocument();

        const customRender = render(
            <Chat id="react-custom-bubble-class">
                <ChatBubble className="text-lg rounded-none px-6" wrapperClassName="mt-4">
                    Direct class bubble
                </ChatBubble>
                <ChatBubble className="text-base px-8 max-w-[60%] mt-3">
                    Routed bubble
                </ChatBubble>
            </Chat>,
        );
        const rows = customRender.container.querySelectorAll('#react-custom-bubble-class .vibe-chat-row');
        expect(rows[0].className).toContain('mt-4');
        expect(rows[0].className).not.toContain('text-lg');
        expect(rows[0].querySelector('.vibe-chat-col')!.className).toContain('max-w-[85%]');
        const firstBubble = rows[0].querySelector('.vibe-chat-bubble')!;
        expect(firstBubble.className).toContain('text-lg');
        expect(firstBubble.className).toContain('rounded-none');
        expect(firstBubble.className).toContain('px-6');
        expect(firstBubble.className).not.toContain('text-sm');
        expect(firstBubble.className).not.toContain('rounded-2xl');
        expect(firstBubble.className).not.toContain('rounded-tl-xs');
        expect(firstBubble.className).not.toContain('px-3.5');

        expect(rows[1].className).toContain('mt-3');
        const secondCol = rows[1].querySelector('.vibe-chat-col')!;
        expect(secondCol.className).toContain('max-w-[60%]');
        expect(secondCol.className).not.toContain('max-w-[85%]');
        expect(secondCol.className).not.toContain('sm:max-w-[75%]');
        const secondBubble = rows[1].querySelector('.vibe-chat-bubble')!;
        expect(secondBubble.className).toContain('text-base');
        expect(secondBubble.className).toContain('px-8');
        expect(secondBubble.className).not.toContain('px-3.5');
        expect(secondBubble.className).not.toContain('max-w-[60%]');
        expect(secondBubble.className).not.toContain('mt-3');
    });

    it('renders ChatConfirm variants (action, code, question, summary), guards double-submit, handles TTL expiry, and locks TextareaPrompt when blocking', async () => {
        const onDecision = vi.fn();

        const { rerender } = render(
            <Chat surface fullHeight>
                <ChatContent>
                    <ChatConfirm
                        id="rc-action"
                        type="action"
                        risk="warning"
                        tool="mcp.pos.discount"
                        title="Apply 25% discount"
                        params={{ invoice: 'INV-1', percent: 25 }}
                        editableParams
                        allowSessionRemember
                        blocking
                        onDecision={onDecision}
                    />
                    <ChatConfirm
                        id="rc-code"
                        type="code"
                        title="Run migration"
                        filename="Terminal"
                        language="bash"
                        code="php artisan migrate"
                        autoResolve
                    />
                    <ChatConfirm
                        id="rc-question"
                        type="question"
                        title="Pick milk"
                        options={[
                            { value: 'oat', label: 'Oat Milk' },
                            { value: 'fresh', label: 'Fresh Milk' },
                        ]}
                        allowOther
                        autoResolve
                    />
                    <ChatConfirm
                        id="rc-summary"
                        type="summary"
                        title="Order #12"
                        summary={[{ label: 'Matcha', value: 'Rp 36.000' }]}
                        total={{ label: 'Total', value: 'Rp 36.000' }}
                        autoResolve
                    />
                </ChatContent>
                <ChatFooter>
                    <TextareaPrompt name="blocked_composer" />
                </ChatFooter>
            </Chat>,
        );

        // Blocking card locks sibling TextareaPrompt
        const promptTextarea = screen.getByRole('textbox') as HTMLTextAreaElement;
        expect(promptTextarea).toBeDisabled();
        expect(screen.getByText('Please respond to the pending confirmation before sending a new message.')).toBeInTheDocument();
        expect(screen.getByRole('button', { name: 'View confirmation' })).toBeInTheDocument();

        // Double-submit guard on pending confirmation (no autoResolve & synchronous ref lock)
        const approveBtn = screen.getByRole('button', { name: 'Approve' });
        fireEvent.click(approveBtn);
        fireEvent.click(approveBtn);
        expect(onDecision).toHaveBeenCalledTimes(1);

        // Code variant uses Highlight
        expect(document.querySelector('.vibe-highlight')).toBeTruthy();
        expect(screen.getByText('php artisan migrate')).toBeInTheDocument();

        // Question variant disables submit until chosen, then resolves to compact locked view
        const submitAnswerBtn = screen.getByRole('button', { name: 'Submit answer' });
        expect(submitAnswerBtn).toBeDisabled();
        fireEvent.click(screen.getByLabelText('Oat Milk'));
        expect(submitAnswerBtn).not.toBeDisabled();
        fireEvent.click(submitAnswerBtn);
        expect(screen.getByText('Answered')).toBeInTheDocument();
        expect(screen.queryByRole('button', { name: 'Submit answer' })).toBeNull();

        // Summary variant renders dl + total
        expect(screen.getByText('Rp 36.000', { selector: 'dd' })).toBeInTheDocument();

        // Resolving blocking card externally unlocks TextareaPrompt
        rerender(
            <Chat surface fullHeight>
                <ChatContent>
                    <ChatConfirm
                        id="rc-action"
                        type="action"
                        status="approved"
                        title="Apply 25% discount"
                        resolvedBy="Fahril"
                        blocking
                    />
                </ChatContent>
                <ChatFooter>
                    <TextareaPrompt name="blocked_composer" />
                </ChatFooter>
            </Chat>,
        );
        expect(screen.getByRole('textbox')).not.toBeDisabled();

        // TTL expiry test
        vi.useFakeTimers();
        try {
            const onExpire = vi.fn();
            render(<ChatConfirm id="rc-ttl" title="Timed check" ttl={2} onExpire={onExpire} />);
            expect(screen.getByText('00:02')).toBeInTheDocument();
            act(() => {
                vi.advanceTimersByTime(2500);
            });
            expect(onExpire).toHaveBeenCalledWith('rc-ttl');
            expect(screen.getAllByText('Expired').length).toBeGreaterThanOrEqual(1);
        } finally {
            vi.useRealTimers();
        }
    });

    it('adds vibe-chat-ready after initial animation frames to gate new-message entry transitions', async () => {
        const { container } = render(
            <Chat id="react-ready-chat">
                <ChatBubble>History message</ChatBubble>
            </Chat>,
        );

        const chatRoot = container.querySelector('#react-ready-chat')!;
        expect(chatRoot.className).not.toContain('vibe-chat-ready');

        await waitFor(() => {
            expect(chatRoot.className).toContain('vibe-chat-ready');
        });
    });
});
