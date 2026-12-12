import * as React from 'react';
import { fireEvent, render, screen } from '@testing-library/react';
import { afterEach, describe, expect, it, vi } from 'vitest';
import {
    Button,
    Chat,
    ChatBubble,
    ChatDate,
    ChatTyping,
    Textarea,
    TextareaPrompt,
} from '..';

afterEach(() => {
    vi.restoreAllMocks();
});

describe('Chat, ChatBubble, ChatTyping, and ChatDate', () => {
    it('applies split, left, and right alignment classes at the Chat container level', () => {
        const { container, rerender } = render(
            <Chat align="split">
                <ChatBubble position="start" name="Sarah">
                    Incoming
                </ChatBubble>
                <ChatBubble position="end" name="You">
                    Outgoing
                </ChatBubble>
            </Chat>,
        );

        const log = container.querySelector('[role="log"]');
        expect(log).not.toBeNull();
        expect(log?.className).toContain('vibe-chat-split');
        expect(container.querySelector('.vibe-chat-row-start')).not.toBeNull();
        expect(container.querySelector('.vibe-chat-row-end')).not.toBeNull();

        rerender(
            <Chat align="left">
                <ChatBubble position="start">Incoming</ChatBubble>
                <ChatBubble position="end">Outgoing</ChatBubble>
            </Chat>,
        );
        expect(log?.className).toContain('vibe-chat-left');

        rerender(
            <Chat align="right">
                <ChatBubble position="start">Incoming</ChatBubble>
                <ChatBubble position="end">Outgoing</ChatBubble>
            </Chat>,
        );
        expect(log?.className).toContain('vibe-chat-right');
    });

    it('renders grouped avatar spacer, disabled tail, reply, edited, status, and retry callback', () => {
        const onRetry = vi.fn();
        const { container } = render(
            <Chat surface>
                <ChatDate label="Today" />
                <ChatBubble
                    position="start"
                    name="Alex"
                    role="Admin"
                    time="10:15"
                    avatar={{ name: 'Alex', indicator: 'online' }}
                >
                    Primary message
                </ChatBubble>
                <ChatBubble
                    position="start"
                    grouped
                    tail={false}
                    time="10:16"
                    edited
                    status="error"
                    onRetry={onRetry}
                    reply={{ author: 'Alex', text: 'Primary message' }}
                >
                    Follow-up message
                </ChatBubble>
                <ChatTyping position="start" name="Nina" label="drafting" />
            </Chat>,
        );

        expect(screen.getByText('Today')).toBeInTheDocument();
        expect(screen.getByText('Admin')).toBeInTheDocument();
        expect(screen.getByText('Edited')).toBeInTheDocument();
        expect(screen.getByText('Failed to send')).toBeInTheDocument();
        expect(screen.getByRole('status', { name: 'drafting' })).toBeInTheDocument();
        expect(container.querySelector('.vibe-chat-avatar-spacer')).not.toBeNull();
        expect(container.querySelectorAll('.vibe-chat-bubble-tail')).toHaveLength(2); // First bubble + ChatTyping (grouped has tail=false)

        fireEvent.click(screen.getByRole('button', { name: 'Retry sending' }));
        expect(onRetry).toHaveBeenCalledTimes(1);
    });

    it('renders uniform size-16 attachment tiles, opens ImageLightbox on image click, and toggles reactions', () => {
        const onReactionClick = vi.fn();

        const { container } = render(
            <Chat surface>
                <ChatBubble
                    position="end"
                    name="You"
                    attachments={[
                        {
                            id: 'img-1',
                            name: 'capture.png',
                            type: 'image/png',
                            src: 'https://example.com/capture.png',
                            size: '250 KB',
                        },
                        {
                            id: 'doc-1',
                            name: 'spec.pdf',
                            type: 'application/pdf',
                            size: '1.2 MB',
                        },
                    ]}
                    reactions={[{ emoji: '🔥', count: 2, active: false }]}
                    onReactionClick={onReactionClick}
                >
                    Check attachments
                </ChatBubble>
            </Chat>,
        );

        expect(container.querySelectorAll('.vibe-chat-attachments .size-16.rounded-xl')).toHaveLength(2);
        expect(screen.getByText('spec.pdf')).toBeInTheDocument();

        const reactionBtn = screen.getByRole('button', { name: /React with 🔥/ });
        fireEvent.click(reactionBtn);
        expect(onReactionClick).toHaveBeenCalledWith('🔥', true, 3);
        expect(reactionBtn).toHaveAttribute('aria-pressed', 'true');

        // Clicking image thumbnail opens top-layer lightbox dialog
        fireEvent.click(screen.getByRole('button', { name: /Preview attachment capture\.png/i }));
        expect(screen.getByRole('dialog')).toBeInTheDocument();
    });

    it('renders localized empty state when thread has no messages', () => {
        render(<Chat surface locale="id" />);
        expect(screen.getByText('Belum ada pesan')).toBeInTheDocument();
    });

    it('supports live composition with standard Textarea and multimodal TextareaPrompt', () => {
        function StandardComposerHarness() {
            const [draft, setDraft] = React.useState('');
            const [items, setItems] = React.useState<string[]>([]);
            return (
                <Chat
                    surface
                    composer={
                        <div>
                            <Textarea
                                label="Reply box"
                                value={draft}
                                onChange={(e) => setDraft(e.currentTarget.value)}
                            />
                            <Button
                                type="button"
                                onClick={() => {
                                    if (!draft.trim()) return;
                                    setItems((prev) => [...prev, draft]);
                                    setDraft('');
                                }}
                            >
                                Send
                            </Button>
                        </div>
                    }
                >
                    {items.map((txt, idx) => (
                        <ChatBubble key={idx} position="end" name="You">
                            {txt}
                        </ChatBubble>
                    ))}
                </Chat>
            );
        }

        render(<StandardComposerHarness />);
        fireEvent.change(screen.getByLabelText('Reply box'), {
            target: { value: 'Hello from Textarea' },
        });
        fireEvent.click(screen.getByRole('button', { name: 'Send' }));
        expect(screen.getByText('Hello from Textarea')).toBeInTheDocument();

        const onSubmitPrompt = vi.fn();
        render(
            <Chat
                surface
                composer={
                    <TextareaPrompt
                        placeholder="Ask AI..."
                        value="Analyze UI"
                        onValueChange={vi.fn()}
                        onSubmitPrompt={onSubmitPrompt}
                    />
                }
            >
                <ChatBubble position="start" name="AI">
                    Ready
                </ChatBubble>
            </Chat>,
        );
        expect(screen.getByPlaceholderText('Ask AI...')).toBeInTheDocument();
        expect(screen.getByText('Ready')).toBeInTheDocument();
    });
});
