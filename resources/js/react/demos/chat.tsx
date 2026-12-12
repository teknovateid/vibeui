import * as React from 'react';
import {
    Avatar,
    Badge,
    Button,
    Chat,
    ChatBubble,
    ChatDate,
    ChatTyping,
    Textarea,
    TextareaPrompt,
    useVibeToast,
    type ChatAlign,
    type ChatAttachment,
    type ChatBubbleSize,
    type ChatBubbleStatus,
    type ChatReaction,
} from '../index';

const SARAH_AVATAR = {
    src: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
    name: 'Sarah',
    indicator: 'online' as const,
};

const ALEX_AVATAR = {
    src: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
    name: 'Alex',
    indicator: 'online' as const,
};

const NINA_AVATAR = {
    src: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
    name: 'Nina',
    indicator: 'online' as const,
};

const PREVIEW_IMAGE_SRC =
    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=900&auto=format&fit=crop&q=80';

function formatBytes(bytes: number): string {
    if (!Number.isFinite(bytes) || bytes <= 0) return '0 B';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

function nowTimeLabel(): string {
    const d = new Date();
    const hh = String(d.getHours()).padStart(2, '0');
    const mm = String(d.getMinutes()).padStart(2, '0');
    return `${hh}:${mm}`;
}

function buildAlignmentItems() {
    return (
        <>
            <ChatDate label="Today" />
            <ChatBubble
                position="start"
                avatar={SARAH_AVATAR}
                name="Sarah"
                role="Design"
                time="09:40"
            >
                Updated the button spacing and chat surface tokens. Want to review the diff before launch?
            </ChatBubble>
            <ChatBubble
                position="end"
                avatar={{ name: 'You', indicator: 'online' }}
                name="You"
                time="09:41"
                status="read"
            >
                Yes! Everything looks super crisp in dark mode. Ready when CI finishes.
            </ChatBubble>
            <ChatBubble
                position="end"
                grouped
                avatar={{ name: 'You' }}
                time="09:41"
                status="delivered"
            >
                I also verified keyboard navigation across the composer area.
            </ChatBubble>
        </>
    );
}

export function ChatOverviewDemo() {
    const toast = useVibeToast();

    return (
        <div className="w-full max-w-2xl">
            <Chat
                surface
                autoScroll
                logClassName="max-h-112"
                header={
                    <div className="flex items-center justify-between w-full gap-3">
                        <div className="flex items-center gap-2.5 min-w-0">
                            <Avatar
                                src={SARAH_AVATAR.src}
                                name="Design Sync"
                                size="sm"
                                indicator="online"
                            />
                            <div className="min-w-0">
                                <p className="text-sm font-semibold text-foreground truncate">
                                    Design Review #408
                                </p>
                                <p className="text-xs text-muted-foreground truncate">
                                    3 active collaborators
                                </p>
                            </div>
                        </div>
                        <Badge variant="success" size="xs" dot>
                            Live
                        </Badge>
                    </div>
                }
            >
                <ChatDate label="Today" />

                <ChatBubble
                    position="start"
                    avatar={SARAH_AVATAR}
                    name="Sarah"
                    role="Design"
                    time="09:40"
                    attachments={[
                        {
                            id: 'att-img',
                            name: 'header-tokens-preview.jpg',
                            type: 'image/jpeg',
                            src: PREVIEW_IMAGE_SRC,
                            size: '420 KB',
                        },
                        {
                            id: 'att-pdf',
                            name: 'vibe-tokens-v4.pdf',
                            type: 'application/pdf',
                            size: '1.4 MB',
                        },
                    ]}
                    reactions={[
                        { emoji: '🔥', count: 3, active: true },
                        { emoji: '👀', count: 1 },
                    ]}
                    onReactionClick={(emoji, active, count) =>
                        toast.info(`${emoji} ${active ? 'added' : 'removed'} (${count})`)
                    }
                >
                    Uploaded the revised header tokens and spec PDF — click the thumbnail to inspect it inside the lightbox.
                </ChatBubble>

                <ChatBubble
                    position="end"
                    avatar={{ name: 'You', indicator: 'online' }}
                    name="You"
                    time="09:42"
                    status="read"
                    reply={{
                        author: 'Sarah',
                        text: 'Uploaded the revised header tokens and spec PDF...',
                    }}
                >
                    Mobile spacing looks razor-sharp! Merging this right after checks turn green.
                </ChatBubble>

                <ChatBubble
                    position="end"
                    grouped
                    avatar={{ name: 'You' }}
                    time="09:42"
                    status="read"
                    reactions={[{ emoji: '✅', count: 2 }]}
                >
                    Both Blade and React chat primitives share the exact same bubble tokens.
                </ChatBubble>

                <ChatTyping position="start" name="Alex" avatar={ALEX_AVATAR} />
            </Chat>
        </div>
    );
}

export function ChatAlignmentInteractiveDemo() {
    const [align, setAlign] = React.useState<ChatAlign>('split');

    return (
        <div className="w-full max-w-2xl space-y-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="text-xs font-medium text-muted-foreground">
                    Switch thread layout without modifying child bubbles:
                </span>
                <div className="inline-flex items-center gap-1.5">
                    <Button
                        size="xs"
                        variant={align === 'split' ? 'primary' : 'secondary'}
                        onClick={() => setAlign('split')}
                    >
                        Split (Left &amp; Right)
                    </Button>
                    <Button
                        size="xs"
                        variant={align === 'left' ? 'primary' : 'secondary'}
                        onClick={() => setAlign('left')}
                    >
                        All Left
                    </Button>
                    <Button
                        size="xs"
                        variant={align === 'right' ? 'primary' : 'secondary'}
                        onClick={() => setAlign('right')}
                    >
                        All Right
                    </Button>
                </div>
            </div>

            <Chat surface align={align}>
                {buildAlignmentItems()}
            </Chat>
        </div>
    );
}

export function ChatAlignmentSplitDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Chat surface align="split">
                {buildAlignmentItems()}
            </Chat>
        </div>
    );
}

export function ChatAlignmentLeftDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Chat surface align="left">
                {buildAlignmentItems()}
            </Chat>
        </div>
    );
}

export function ChatAlignmentRightDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Chat surface align="right">
                {buildAlignmentItems()}
            </Chat>
        </div>
    );
}

export function ChatVariantsDemo() {
    const [tail, setTail] = React.useState(true);
    const [size, setSize] = React.useState<ChatBubbleSize>('md');

    return (
        <div className="w-full max-w-2xl space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-border bg-muted/30 px-3 py-2">
                <div className="flex items-center gap-1.5">
                    {(['sm', 'md', 'lg'] as const).map((s) => (
                        <Button
                            key={s}
                            size="xs"
                            variant={size === s ? 'primary' : 'secondary'}
                            onClick={() => setSize(s)}
                        >
                            size=&quot;{s}&quot;
                        </Button>
                    ))}
                </div>
                <Button size="xs" variant="secondary" onClick={() => setTail((prev) => !prev)}>
                    {tail ? 'tail={true} (Disable)' : 'tail={false} (Enable)'}
                </Button>
            </div>

            <Chat surface tail={tail} size={size}>
                <ChatBubble position="start" variant="default" avatar={SARAH_AVATAR} name="Default">
                    Card background (`default`) with hairline border.
                </ChatBubble>
                <ChatBubble position="end" variant="primary" avatar={{ name: 'You' }} name="Primary">
                    High-contrast primary brand surface (`primary`).
                </ChatBubble>
                <ChatBubble position="start" variant="secondary" avatar={ALEX_AVATAR} name="Secondary">
                    Subtle muted surface (`secondary`).
                </ChatBubble>
                <ChatBubble position="end" variant="soft" avatar={{ name: 'AI' }} name="Soft AI">
                    Tinted accent container (`soft`).
                </ChatBubble>
                <ChatBubble position="start" variant="bordered" avatar={NINA_AVATAR} name="Bordered">
                    Clean transparent bordered surface (`bordered`).
                </ChatBubble>
                <ChatBubble position="start" variant="minimal" avatar={{ name: 'Copilot' }} name="Minimal Prose">
                    Flush assistant typography without an outer pill box (`minimal`).
                </ChatBubble>
                <ChatBubble position="start" variant="info" showAvatar={false}>
                    Info system notice (`info`).
                </ChatBubble>
                <ChatBubble position="start" variant="success" showAvatar={false}>
                    Deployment checks passed (`success`).
                </ChatBubble>
                <ChatBubble position="start" variant="warning" showAvatar={false}>
                    Webhook latency elevated (`warning`).
                </ChatBubble>
                <ChatBubble position="start" variant="destructive" showAvatar={false}>
                    Payment authorization declined (`destructive`).
                </ChatBubble>
            </Chat>
        </div>
    );
}

export function ChatGroupingStatusDemo() {
    const toast = useVibeToast();
    const [retryStatus, setRetryStatus] = React.useState<ChatBubbleStatus>('error');

    const triggerRetry = () => {
        setRetryStatus('sending');
        window.setTimeout(() => {
            setRetryStatus('delivered');
            toast.success('Message resent and delivered.');
        }, 700);
    };

    return (
        <div className="w-full max-w-2xl">
            <Chat surface>
                <ChatBubble
                    position="start"
                    avatar={ALEX_AVATAR}
                    name="Alex"
                    time="10:12"
                >
                    First message renders the avatar and header row.
                </ChatBubble>
                <ChatBubble position="start" grouped avatar={ALEX_AVATAR} time="10:12">
                    Second consecutive bubble collapses the avatar while preserving exact alignment indent.
                </ChatBubble>
                <ChatBubble position="start" grouped avatar={ALEX_AVATAR} time="10:13">
                    Third grouped bubble sits tightly in the stack.
                </ChatBubble>

                <ChatBubble
                    position="end"
                    avatar={{ name: 'You' }}
                    name="You"
                    time="10:14"
                    status="sending"
                >
                    Uploading release checksum...
                </ChatBubble>
                <ChatBubble
                    position="end"
                    grouped
                    avatar={{ name: 'You' }}
                    time="10:14"
                    status="read"
                    edited
                >
                    Updated version tag to v1.9.4.
                </ChatBubble>
                <ChatBubble
                    position="end"
                    grouped
                    avatar={{ name: 'You' }}
                    time="10:15"
                    status={retryStatus}
                    onRetry={triggerRetry}
                >
                    Trigger webhook notification to staging cluster.
                </ChatBubble>
            </Chat>
        </div>
    );
}

export function ChatRichFeaturesDemo() {
    const toast = useVibeToast();

    return (
        <div className="w-full max-w-2xl">
            <Chat surface>
                <ChatDate label="Yesterday" />
                <ChatBubble
                    position="start"
                    avatar={NINA_AVATAR}
                    name="Nina"
                    role="PM"
                    time="17:45"
                    actions={
                        <Button
                            size="xs"
                            variant="secondary"
                            onClick={() => toast.success('Copied message to clipboard')}
                        >
                            Copy
                        </Button>
                    }
                >
                    Can you share the latest dashboard screenshot plus the audit PDF?
                </ChatBubble>

                <ChatDate label="Today" />
                <ChatBubble
                    position="end"
                    avatar={{ name: 'You', indicator: 'online' }}
                    name="You"
                    time="09:10"
                    status="read"
                    reply={{
                        author: 'Nina',
                        text: 'Can you share the latest dashboard screenshot plus the audit PDF?',
                    }}
                    attachments={[
                        {
                            id: 'rich-img',
                            name: 'dashboard-capture.jpg',
                            type: 'image/jpeg',
                            src: PREVIEW_IMAGE_SRC,
                            size: '384 KB',
                        },
                        {
                            id: 'rich-pdf',
                            name: 'ui-audit-summary.pdf',
                            type: 'application/pdf',
                            size: '2.1 MB',
                        },
                    ]}
                    reactions={[
                        { emoji: '👍', count: 4, active: true },
                        { emoji: '🚀', count: 2 },
                    ]}
                >
                    Attached both below! Click the image tile to zoom inside ImageLightbox.
                </ChatBubble>

                <ChatTyping
                    position="start"
                    name="Nina"
                    avatar={NINA_AVATAR}
                    label="reviewing attachments"
                />
            </Chat>
        </div>
    );
}

interface TextareaMessage {
    id: string;
    position: 'start' | 'end';
    name: string;
    role?: string;
    time: string;
    text: string;
    status?: ChatBubbleStatus;
    grouped?: boolean;
}

const INITIAL_TEXTAREA_MESSAGES: TextareaMessage[] = [
    {
        id: 'tx-1',
        position: 'start',
        name: 'Nina',
        role: 'Support',
        time: '10:02',
        text: 'Hi there! How can we help with your Vibe UI integration today?',
    },
    {
        id: 'tx-2',
        position: 'end',
        name: 'You',
        time: '10:03',
        status: 'read',
        text: 'Testing the standard Textarea composer inside <Chat>.',
    },
];

export function ChatComposerTextareaDemo() {
    const [align, setAlign] = React.useState<ChatAlign>('split');
    const [draft, setDraft] = React.useState('');
    const [messages, setMessages] = React.useState<TextareaMessage[]>(INITIAL_TEXTAREA_MESSAGES);
    const [isTyping, setIsTyping] = React.useState(false);

    const handleSend = () => {
        const trimmed = draft.trim();
        if (!trimmed) return;

        const msgId = `tx-${Date.now()}`;
        const prev = messages[messages.length - 1];
        const isGrouped = prev?.position === 'end';

        setMessages((list) => [
            ...list,
            {
                id: msgId,
                position: 'end',
                name: 'You',
                time: nowTimeLabel(),
                status: 'sending',
                grouped: isGrouped,
                text: trimmed,
            },
        ]);
        setDraft('');
        setIsTyping(true);

        window.setTimeout(() => {
            setMessages((list) =>
                list.map((m) => (m.id === msgId ? { ...m, status: 'sent' } : m)),
            );
        }, 350);

        window.setTimeout(() => {
            setIsTyping(false);
            setMessages((list) => [
                ...list.map((m) => (m.id === msgId ? { ...m, status: 'read' as const } : m)),
                {
                    id: `tx-reply-${Date.now()}`,
                    position: 'start',
                    name: 'Nina',
                    role: 'Support',
                    time: nowTimeLabel(),
                    text: `Received "${trimmed.slice(0, 72)}${trimmed.length > 72 ? '...' : ''}". Your message rendered smoothly inside <Chat align="${align}">!`,
                },
            ]);
        }, 900);
    };

    const handleReset = () => {
        setIsTyping(false);
        setDraft('');
        setMessages(INITIAL_TEXTAREA_MESSAGES);
    };

    return (
        <div className="w-full max-w-2xl">
            <Chat
                surface
                autoScroll
                align={align}
                logClassName="h-72"
                header={
                    <div className="flex flex-wrap items-center justify-between w-full gap-2">
                        <div className="flex items-center gap-2 min-w-0">
                            <Avatar src={NINA_AVATAR.src} name="Nina" size="sm" indicator="online" />
                            <div className="min-w-0">
                                <p className="text-sm font-semibold text-foreground truncate">
                                    Product Support Channel
                                </p>
                                <p className="text-xs text-muted-foreground truncate">
                                    Standard &lt;Textarea&gt; live composer
                                </p>
                            </div>
                        </div>
                        <div className="flex items-center gap-1.5">
                            {(['split', 'left', 'right'] as const).map((mode) => (
                                <Button
                                    key={mode}
                                    size="xs"
                                    variant={align === mode ? 'primary' : 'secondary'}
                                    onClick={() => setAlign(mode)}
                                >
                                    {mode}
                                </Button>
                            ))}
                            <Button size="xs" variant="secondary" onClick={handleReset}>
                                Reset
                            </Button>
                        </div>
                    </div>
                }
                composer={
                    <div className="space-y-2">
                        <Textarea
                            name="chat_standard_textarea"
                            rows={2}
                            autoResize
                            placeholder="Write a message (Enter to send, Shift+Enter for new line)..."
                            value={draft}
                            onChange={(e) => setDraft(e.currentTarget.value)}
                            onKeyDown={(e) => {
                                if (e.key === 'Enter' && !e.shiftKey) {
                                    e.preventDefault();
                                    handleSend();
                                }
                            }}
                        />
                        <div className="flex items-center justify-between gap-2">
                            <span className="text-[11px] text-muted-foreground">
                                Press <kbd className="font-mono px-1 py-0.5 rounded bg-muted">Enter</kbd> to send
                            </span>
                            <Button
                                size="sm"
                                variant="primary"
                                disabled={!draft.trim()}
                                onClick={handleSend}
                            >
                                Send Message
                            </Button>
                        </div>
                    </div>
                }
            >
                <ChatDate label="Today" />
                {messages.map((msg) => (
                    <ChatBubble
                        key={msg.id}
                        position={msg.position}
                        grouped={msg.grouped}
                        avatar={msg.position === 'start' ? NINA_AVATAR : { name: 'You', indicator: 'online' }}
                        name={msg.name}
                        role={msg.role}
                        time={msg.time}
                        status={msg.status}
                    >
                        {msg.text}
                    </ChatBubble>
                ))}
                {isTyping ? <ChatTyping position="start" name="Nina" avatar={NINA_AVATAR} /> : null}
            </Chat>
        </div>
    );
}

interface PromptMessage {
    id: string;
    position: 'start' | 'end';
    name: string;
    role?: string;
    variant?: 'auto' | 'soft';
    time: string;
    text: string;
    attachments?: ChatAttachment[];
    reactions?: ChatReaction[];
    status?: ChatBubbleStatus;
}

const INITIAL_PROMPT_MESSAGES: PromptMessage[] = [
    {
        id: 'ai-1',
        position: 'start',
        name: 'Vibe AI',
        role: 'Copilot',
        variant: 'soft',
        time: '10:15',
        text: 'Drop screenshots or PDF files anywhere, paste from clipboard (Ctrl/Cmd+V), and ask any question.',
        reactions: [{ emoji: '✨', count: 1 }],
    },
];

export function ChatComposerPromptDemo() {
    const [align, setAlign] = React.useState<ChatAlign>('split');
    const [prompt, setPrompt] = React.useState('');
    const [files, setFiles] = React.useState<File[]>([]);
    const [streaming, setStreaming] = React.useState(false);
    const [messages, setMessages] = React.useState<PromptMessage[]>(INITIAL_PROMPT_MESSAGES);
    const streamTimerRef = React.useRef<number | null>(null);
    const createdUrlsRef = React.useRef<string[]>([]);

    React.useEffect(() => {
        return () => {
            if (streamTimerRef.current !== null) window.clearTimeout(streamTimerRef.current);
            createdUrlsRef.current.forEach((url) => URL.revokeObjectURL(url));
        };
    }, []);

    const handleSubmitPrompt = ({ value, files: submittedFiles }: { value: string; files: File[] }) => {
        const trimmed = value.trim();
        if (!trimmed && submittedFiles.length === 0) return;

        const mappedAttachments: ChatAttachment[] = submittedFiles.map((file, idx) => {
            const isImg = file.type.startsWith('image/');
            const objectUrl = isImg ? URL.createObjectURL(file) : undefined;
            if (objectUrl) createdUrlsRef.current.push(objectUrl);
            return {
                id: `att-${Date.now()}-${idx}`,
                name: file.name,
                type: file.type,
                src: objectUrl,
                size: formatBytes(file.size),
            };
        });

        setMessages((list) => [
            ...list,
            {
                id: `u-${Date.now()}`,
                position: 'end',
                name: 'You',
                time: nowTimeLabel(),
                status: 'read',
                text: trimmed || `Sent ${submittedFiles.length} attachment(s).`,
                attachments: mappedAttachments,
            },
        ]);

        setStreaming(true);
        streamTimerRef.current = window.setTimeout(() => {
            streamTimerRef.current = null;
            setStreaming(false);
            const attachmentSummary =
                mappedAttachments.length > 0
                    ? ` Reviewed ${mappedAttachments.length} attachment(s) rendered as uniform size-16 tiles.`
                    : '';
            setMessages((list) => [
                ...list,
                {
                    id: `ai-${Date.now()}`,
                    position: 'start',
                    name: 'Vibe AI',
                    role: 'Copilot',
                    variant: 'soft',
                    time: nowTimeLabel(),
                    text: `Analyzed "${(trimmed || 'attached assets').slice(0, 64)}".${attachmentSummary} Ask a follow-up anytime.`,
                    reactions: [{ emoji: '👍', count: 1 }],
                },
            ]);
        }, 950);
    };

    const handleStop = () => {
        if (streamTimerRef.current !== null) {
            window.clearTimeout(streamTimerRef.current);
            streamTimerRef.current = null;
        }
        setStreaming(false);
        setMessages((list) => [
            ...list,
            {
                id: `ai-stop-${Date.now()}`,
                position: 'start',
                name: 'Vibe AI',
                role: 'Copilot',
                variant: 'soft',
                time: nowTimeLabel(),
                text: 'Generation stopped before completion.',
            },
        ]);
    };

    const handleReset = () => {
        if (streamTimerRef.current !== null) {
            window.clearTimeout(streamTimerRef.current);
            streamTimerRef.current = null;
        }
        setStreaming(false);
        setPrompt('');
        setFiles([]);
        setMessages(INITIAL_PROMPT_MESSAGES);
    };

    return (
        <div className="w-full max-w-2xl">
            <Chat
                surface
                autoScroll
                align={align}
                logClassName="h-72"
                header={
                    <div className="flex flex-wrap items-center justify-between w-full gap-2">
                        <div className="flex items-center gap-2 min-w-0">
                            <Avatar name="Vibe AI" color="primary" size="sm" indicator="online" />
                            <div className="min-w-0">
                                <p className="text-sm font-semibold text-foreground truncate">
                                    Vibe AI Copilot
                                </p>
                                <p className="text-xs text-muted-foreground truncate">
                                    Multimodal &lt;TextareaPrompt&gt; + Lightbox attachments
                                </p>
                            </div>
                        </div>
                        <div className="flex items-center gap-1.5">
                            {(['split', 'left', 'right'] as const).map((mode) => (
                                <Button
                                    key={mode}
                                    size="xs"
                                    variant={align === mode ? 'primary' : 'secondary'}
                                    onClick={() => setAlign(mode)}
                                >
                                    {mode}
                                </Button>
                            ))}
                            <Button size="xs" variant="secondary" onClick={handleReset}>
                                Reset Thread
                            </Button>
                        </div>
                    </div>
                }
                composer={
                    <TextareaPrompt
                        name="chat_ai_prompt"
                        placeholder="Ask anything, paste a screenshot (Ctrl/Cmd+V), or drag files..."
                        info="Sent images render as size-16 tiles and open in ImageLightbox."
                        accept="image/*,.pdf,.md,.txt"
                        maxFiles={4}
                        maxSize="5MB"
                        clearOnSubmit
                        lightbox
                        loading={streaming}
                        value={prompt}
                        onValueChange={setPrompt}
                        files={files}
                        onFilesChange={setFiles}
                        onSubmitPrompt={handleSubmitPrompt}
                        onStop={handleStop}
                    />
                }
            >
                <ChatDate label="Today" />
                {messages.map((msg) => (
                    <ChatBubble
                        key={msg.id}
                        position={msg.position}
                        variant={msg.variant ?? 'auto'}
                        avatar={
                            msg.position === 'start'
                                ? { name: 'Vibe AI', color: 'primary', indicator: 'online' }
                                : { name: 'You', indicator: 'online' }
                        }
                        name={msg.name}
                        role={msg.role}
                        time={msg.time}
                        status={msg.status}
                        attachments={msg.attachments}
                        reactions={msg.reactions}
                    >
                        {msg.text}
                    </ChatBubble>
                ))}
                {streaming ? (
                    <ChatTyping
                        position="start"
                        variant="soft"
                        name="Vibe AI"
                        avatar={{ name: 'Vibe AI', color: 'primary', indicator: 'online' }}
                        label="thinking..."
                    />
                ) : null}
            </Chat>
        </div>
    );
}
