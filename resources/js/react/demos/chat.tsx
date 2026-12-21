import * as React from 'react';
import {
    Avatar,
    Badge,
    Button,
    Chat,
    ChatHeader,
    ChatContent,
    ChatFooter,
    ChatBubble,
    ChatConfirm,
    ChatDate,
    ChatTyping,
    Select,
    Textarea,
    TextareaPrompt,
    useVibeToast,
    type ChatAlign,
    type ChatAttachment,
    type ChatBubbleSize,
    type ChatBubbleStatus,
    type ChatComposerVariant,
    type ChatConfirmEventDetail,
    type ChatReaction,
    type ChatSurfaceVariant,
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
                <ChatBubble position="start" variant="auto" avatar={SARAH_AVATAR} name="Auto (Incoming)">
                    Automatic incoming tone (`variant="auto"` -&gt; `secondary`).
                </ChatBubble>
                <ChatBubble position="end" variant="auto" avatar={{ name: 'You' }} name="Auto (Outgoing)">
                    Automatic outgoing tone (`variant="auto"` -&gt; `primary`).
                </ChatBubble>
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
                    id="react-rich-nina"
                    position="start"
                    avatar={NINA_AVATAR}
                    name="Nina"
                    role="PM"
                    time="17:45"
                    copyable
                    actionsLayout="toolbar"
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
                    replyStyle="inset"
                    reply={{
                        id: 'react-rich-nina',
                        author: 'Nina',
                        time: '17:45',
                        text: 'Can you share the latest dashboard screenshot plus the audit PDF?',
                        image: PREVIEW_IMAGE_SRC,
                        attachment: '2 files',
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
    {
        id: 'tx-3',
        position: 'end',
        name: 'You',
        time: '10:03',
        status: 'read',
        grouped: true,
        text: 'We also want to verify how multiple turns scroll cleanly above the docked composer.',
    },
    {
        id: 'tx-4',
        position: 'start',
        name: 'Nina',
        role: 'Support',
        time: '10:04',
        text: 'Great! Try switching between Split, Left, and Right alignment above or pressing Enter to send a new message.',
    },
    {
        id: 'tx-5',
        position: 'start',
        name: 'Nina',
        role: 'Support',
        time: '10:04',
        grouped: true,
        text: 'Consecutive grouped messages keep avatar alignment automatically.',
    },
    {
        id: 'tx-6',
        position: 'end',
        name: 'You',
        time: '10:05',
        status: 'read',
        text: 'Looks crisp — autoScroll keeps the newest reply anchored in view.',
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
                logClassName="h-104"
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
    {
        id: 'ai-2',
        position: 'end',
        name: 'You',
        time: '10:16',
        status: 'read',
        text: 'Can you review our checkout spacing and contrast before we ship v1.9?',
    },
    {
        id: 'ai-3',
        position: 'start',
        name: 'Vibe AI',
        role: 'Copilot',
        variant: 'soft',
        time: '10:16',
        text: 'Checked your cards and summary panel: primary CTA contrast passes AA cleanly, and increasing vertical padding between line items improves scanability.',
    },
    {
        id: 'ai-4',
        position: 'end',
        name: 'You',
        time: '10:17',
        status: 'read',
        text: 'Perfect. Drop another screenshot here if we want to compare mobile breakpoints!',
    },
    {
        id: 'ai-5',
        position: 'start',
        name: 'Vibe AI',
        role: 'Copilot',
        variant: 'soft',
        time: '10:18',
        text: 'Ready whenever you are — send or paste any image to inspect it with ImageLightbox.',
        reactions: [{ emoji: '👍', count: 2 }],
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
                logClassName="h-104"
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

export function ChatSizesDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Chat surface>
                <ChatBubble position="start" size="sm" avatar={SARAH_AVATAR} name="Small (sm)">
                    Compact padding and `text-xs` (`size="sm"`).
                </ChatBubble>
                <ChatBubble position="start" size="md" avatar={ALEX_AVATAR} name="Medium (md)">
                    Default spacing and `text-sm` (`size="md"`).
                </ChatBubble>
                <ChatBubble position="end" size="lg" avatar={{ name: 'You' }} name="Large (lg) • No Tail" tail={false} status="read">
                    Roomy padding (`size="lg"`) with uniform rounded corners (`tail={false}`).
                </ChatBubble>
            </Chat>
        </div>
    );
}

export function ChatRepliesDemo() {
    return (
        <div className="w-full max-w-2xl">
            <Chat surface>
                <ChatBubble id="react-reply-src" position="start" avatar={NINA_AVATAR} name="Nina" role="PM" time="10:02">
                    Can you review the revised token contrast &amp; PDF summary before launch?
                </ChatBubble>

                <ChatBubble
                    position="end"
                    avatar={{ name: 'You', indicator: 'online' }}
                    name="You"
                    time="10:04"
                    status="read"
                    replyStyle="inset"
                    reply={{
                        id: 'react-reply-src',
                        author: 'Nina',
                        time: '10:02',
                        text: 'Can you review the revised token contrast & PDF summary before launch?',
                        attachment: 'ui-audit-v4.pdf',
                        image: PREVIEW_IMAGE_SRC,
                    }}
                >
                    Inset card (`replyStyle="inset"`) with accent pill bar, thumbnail &amp; click-to-jump!
                </ChatBubble>

                <ChatBubble
                    position="start"
                    avatar={ALEX_AVATAR}
                    name="Alex"
                    time="10:06"
                    replyStyle="above"
                    reply={{
                        id: 'react-reply-src',
                        author: 'Nina',
                        time: '10:02',
                        text: 'Can you review the revised token contrast & PDF summary before launch?',
                    }}
                >
                    Floating quote positioned cleanly above the bubble (`replyStyle="above"`).
                </ChatBubble>

                <ChatBubble
                    position="end"
                    variant="soft"
                    avatar={{ name: 'Vibe AI', color: 'primary' }}
                    name="Vibe AI"
                    time="10:07"
                    replyStyle="minimal"
                    reply={{
                        id: 'react-reply-src',
                        author: 'Nina',
                        text: 'Can you review the revised token contrast & PDF summary before launch?',
                    }}
                >
                    Compact single-line reference (`replyStyle="minimal"`).
                </ChatBubble>
            </Chat>
        </div>
    );
}

export function ChatActionsButtonsDemo() {
    const toast = useVibeToast();
    const [lastEvent, setLastEvent] = React.useState('');

    return (
        <div className="w-full max-w-2xl">
            <Chat surface>
                <ChatBubble
                    id="react-actions-toolbar"
                    position="end"
                    name="Toolbar Capsule"
                    avatar={{ name: 'You' }}
                    copyable
                    editable
                    deletable
                    actionsVisibility="always"
                    actionsLayout="toolbar"
                    actionButtons={[{ label: 'Pin', action: 'pin', icon: 'pin', placement: 'menu' }]}
                    onEdit={() => toast.info('Edit requested')}
                    onDelete={() => toast.warning('Delete requested')}
                    onAction={(act) => toast.info(`Action: ${act}`)}
                >
                    `actionsLayout="toolbar"` keeps icon actions &amp; menu inside one floating capsule.
                </ChatBubble>

                <ChatBubble
                    id="react-actions-dropdown"
                    position="end"
                    name="Dropdown Menu"
                    avatar={{ name: 'You' }}
                    copyable
                    editable
                    deletable
                    actionsVisibility="always"
                    actionsLayout="dropdown"
                    actionButtons={[{ label: 'Bookmark', action: 'bookmark', icon: 'pin' }]}
                    onEdit={() => toast.info('Edit requested')}
                    onDelete={() => toast.warning('Delete requested')}
                    onAction={(act) => toast.info(`Action: ${act}`)}
                >
                    `actionsLayout="dropdown"` collapses all utilities into a crisp `⋯` `&lt;Dropdown&gt;`.
                </ChatBubble>

                <ChatBubble
                    id="react-actions-split"
                    position="start"
                    name="Split Capsule"
                    avatar={SARAH_AVATAR}
                    copyable
                    editable
                    deletable
                    actionsVisibility="always"
                    actionsLayout="split"
                    actionButtons={[{ label: 'Follow up', action: 'followup', icon: 'sparkles' }]}
                    onAction={(act) => toast.info(`Action: ${act}`)}
                >
                    `actionsLayout="split"` pairs 1-click Copy with a `⋯` dropdown for everything else.
                </ChatBubble>

                <ChatBubble
                    id="react-actions-ai"
                    position="start"
                    name="Vibe AI"
                    role="Copilot"
                    variant="soft"
                    avatar={{ name: 'Vibe AI', color: 'primary' }}
                    copyable
                    actionsVisibility="always"
                    actionsLayout="below"
                    actionButtons={[{ label: 'Regenerate', action: 'regenerate', icon: 'refresh' }]}
                    buttonsPlacement="inside"
                    buttons={[
                        { label: 'Setujui Tool Call', action: 'approve-tool', variant: 'primary', icon: 'check', payload: { scope: 'stock' } },
                        {
                            label: 'Mode Eksekusi',
                            type: 'dropdown',
                            variant: 'secondary',
                            icon: 'sliders',
                            items: [
                                { label: 'Dry Run (Preview)', action: 'mode-dry', icon: 'sparkles' },
                                { label: 'Apply Immediately', action: 'mode-apply', icon: 'check' },
                                { separator: true },
                                { label: 'Tolak & Laporkan', action: 'mode-reject', variant: 'destructive', icon: 'x' },
                            ],
                        },
                        { type: 'pill', label: 'Lihat Log', action: 'view-log', variant: 'secondary' },
                        { type: 'icon', title: 'Helpful', action: 'helpful', icon: 'thumbs-up' },
                    ]}
                    onAction={(act, payload) => {
                        setLastEvent(`${act}${payload ? ` ${JSON.stringify(payload)}` : ''}`);
                        toast.info(`Action: ${act}`);
                    }}
                    footer={lastEvent ? <span>Triggered: {lastEvent}</span> : undefined}
                >
                    `actionsLayout="below"` + `buttons` (`primary`, `dropdown`, `pill`, `icon`) for AI confirmations.
                </ChatBubble>
            </Chat>
        </div>
    );
}

const SURFACE_VARIANT_OPTIONS = [
    { value: 'default', label: 'Default' },
    { value: 'transparent', label: 'Transparent' },
    { value: 'floating', label: 'Floating' },
    { value: 'glass', label: 'Glass' },
    { value: 'muted', label: 'Muted' },
];

export function ChatComposerStylesDemo() {
    const [headerMode, setHeaderMode] = React.useState<ChatSurfaceVariant>('transparent');
    const [footerMode, setFooterMode] = React.useState<ChatComposerVariant>('transparent');
    const promptVariant =
        footerMode === 'floating' || footerMode === 'glass'
            ? 'glass'
            : footerMode === 'transparent'
              ? 'transparent'
              : 'primary';

    return (
        <div className="w-full max-w-2xl">
            <Chat surface fullHeight className="h-[600px]">
                <ChatHeader variant={headerMode}>
                    <div className="flex items-center justify-between gap-3 w-full">
                        <span className="text-xs font-semibold text-foreground truncate">Chat Shell Surface</span>
                        <div className="flex items-center gap-2 shrink-0">
                            <span className="text-[11px] text-muted-foreground">Header</span>
                            <Select
                                name="chat_react_header_mode"
                                size="xs"
                                variant="filled"
                                wrapperClassName="w-32!"
                                clearable={false}
                                value={headerMode}
                                onValueChange={(v) => {
                                    if (typeof v === 'string' && v) setHeaderMode(v as ChatSurfaceVariant);
                                }}
                                options={SURFACE_VARIANT_OPTIONS}
                                aria-label="Header variant"
                            />
                        </div>
                    </div>
                </ChatHeader>

                <ChatContent>
                    <ChatDate label="Today" />
                    <ChatBubble position="start" variant="minimal" avatar={{ name: 'Vibe AI', color: 'primary' }} name="Vibe AI" time="09:42">
                        Compose <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;ChatHeader&gt;</code>, <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;ChatContent&gt;</code>, and <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;ChatFooter&gt;</code> (<code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">transparent</code>, <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">floating</code>, <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">glass</code>, <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">muted</code>) with <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">&lt;TextareaPrompt variant=&quot;{promptVariant}&quot; /&gt;</code>.
                    </ChatBubble>
                    <ChatBubble position="end" avatar={{ name: 'You' }} name="You" time="09:43" status="read">
                        Modular seperti komponen Sheet dan Card!
                    </ChatBubble>
                    <ChatBubble position="start" variant="secondary" avatar={{ name: 'Vibe AI', color: 'primary' }} name="Vibe AI" time="09:44">
                        Saat mode <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">floating</code> aktif, header dan komposer melayang di atas area scroll dengan efek blur dan fade gradasi.
                    </ChatBubble>
                    <ChatBubble position="end" avatar={{ name: 'You' }} name="You" time="09:45" status="read">
                        Scroll utas pesan ini untuk melihat gelembung mengalir halus di balik komposer.
                    </ChatBubble>
                    <ChatBubble position="end" grouped avatar={{ name: 'You' }} time="09:45" status="read">
                        Mode <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">transparent</code> juga menghilangkan garis pemisah agar terasa seperti satu kanvas utuh.
                    </ChatBubble>
                    <ChatBubble position="start" variant="minimal" avatar={{ name: 'Vibe AI', color: 'primary' }} name="Vibe AI" time="09:46">
                        Betul! Anda bisa mencampur varian berbeda, misalnya header <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">glass</code> dengan footer <code className="font-mono text-xs px-1 py-0.5 rounded bg-muted">floating</code> sesuai karakter aplikasi.
                    </ChatBubble>
                    <ChatBubble position="end" avatar={{ name: 'You' }} name="You" time="09:47" status="read">
                        Mantap, tinggi ruang scroll sekarang juga lebih lega untuk percakapan panjang.
                    </ChatBubble>
                    <ChatBubble position="start" variant="soft" avatar={{ name: 'Vibe AI', color: 'primary' }} name="Vibe AI" time="09:48">
                        Pilih varian langsung dari Select di header atau footer untuk mencampur tampilan secara independen.
                    </ChatBubble>
                </ChatContent>

                <ChatFooter variant={footerMode}>
                    <TextareaPrompt
                        name="chat_react_composer_style"
                        variant={promptVariant}
                        showPasteHint={false}
                        suggestions={['Mode Transparan', 'Mode Glass']}
                    />
                    <div className="flex items-center justify-between gap-2 text-[11px] text-muted-foreground px-0.5">
                        <span>Shift+Enter untuk baris baru</span>
                        <div className="flex items-center gap-2 shrink-0">
                            <span>Footer</span>
                            <Select
                                name="chat_react_footer_mode"
                                size="xs"
                                variant="filled"
                                placement="top"
                                wrapperClassName="w-32!"
                                clearable={false}
                                value={footerMode}
                                onValueChange={(v) => {
                                    if (typeof v === 'string' && v) setFooterMode(v as ChatComposerVariant);
                                }}
                                options={SURFACE_VARIANT_OPTIONS}
                                aria-label="Footer variant"
                            />
                        </div>
                    </div>
                </ChatFooter>
            </Chat>
        </div>
    );
}

export function ChatFullHeightAssistantDemo() {
    const toast = useVibeToast();
    const [aiStatus, setAiStatus] = React.useState<'pending' | 'approved' | 'cancelled'>('pending');
    const [variantName, setVariantName] = React.useState('Oat Milk');
    const [lastAction, setLastAction] = React.useState('');

    return (
        <div className="w-full max-w-2xl h-160">
            <Chat
                surface
                fullHeight
                autoScroll
                header={
                    <div className="flex items-center justify-between w-full">
                        <span className="text-sm font-semibold text-foreground">Assistant Full-Height Preview</span>
                        <Badge variant="secondary" size="xs">fullHeight</Badge>
                    </div>
                }
                composer={
                    <TextareaPrompt
                        name="chat_react_fullheight_prompt"
                        accept="image/*,.pdf,.md,.txt"
                        maxFiles={4}
                        maxSize="5MB"
                        loadingMode="spinner"
                        placeholder="Type @ to mention products, / for commands, # for tags, or drop/paste files..."
                        mentionTriggers={['@', '/', '#']}
                        mentions={[
                            {
                                id: 'matcha',
                                label: 'Matcha Latte',
                                subtitle: 'Beverage',
                                category: 'Menu',
                                trigger: '@',
                                children: [
                                    { id: 'matcha-oat', label: 'Matcha Latte — Oat Milk', subtitle: 'Rp 36.000' },
                                    { id: 'matcha-almond', label: 'Matcha Latte — Almond Milk', subtitle: 'Rp 38.000' },
                                ],
                            },
                            { id: 'croissant', label: 'Butter Croissant', subtitle: 'Bakery', category: 'Menu', trigger: '@' },
                            { id: 'kopi-susu', label: 'Es Kopi Susu', subtitle: 'Signature Coffee', category: 'Menu', trigger: '@' },
                            { id: 'cmd-stock', label: 'stock-report', subtitle: 'Cek stok menipis', category: 'Command', trigger: '/' },
                            { id: 'cmd-sales', label: 'sales-summary', subtitle: 'Ringkas penjualan hari ini', category: 'Command', trigger: '/' },
                            { id: 'tag-seasonal', label: 'menu-musiman', subtitle: 'Koleksi menu musiman', category: 'Tag', trigger: '#' },
                            { id: 'tag-vip', label: 'meja-vip', subtitle: 'Pesanan area VIP', category: 'Tag', trigger: '#' },
                        ]}
                        suggestions={['Cek stok hari ini', 'Ringkas penjualan']}
                        onSubmitPrompt={({ value, files, mentions }) => {
                            toast.success(`Submitted (${value.length} chars, ${files.length} files, ${mentions.length} tags)`);
                        }}
                    />
                }
            >
                <ChatDate label="Today" />

                <ChatBubble position="end" name="You" time="10:28" status="read">
                    Halo Vibe AI, tolong cek ringkasan penjualan minuman terlaris pagi ini.
                </ChatBubble>

                <ChatBubble position="start" name="Vibe AI" role="MCP" time="10:28">
                    Pagi ini Matcha Latte memimpin dengan 38 cup terjual, disusul Es Kopi Susu (29 cup) dan Butter Croissant (21 pcs).
                </ChatBubble>

                <ChatBubble position="end" name="You" time="10:29" status="read">
                    Sip! Menu apa yang paling cocok direkomendasikan untuk stok varian susu oat?
                </ChatBubble>

                <ChatBubble position="start" name="Vibe AI" role="MCP" time="10:29">
                    Saya siapkan rekomendasi pesanan &amp; opsi varian di bawah agar bisa langsung disetujui satu klik.
                </ChatBubble>
                <ChatBubble
                    position="start"
                    name="Vibe AI"
                    role="MCP"
                    time="10:30"
                    rich
                    copyable
                    actionsLayout="below"
                    actionButtons={[
                        { label: 'Regenerate', action: 'regenerate', icon: 'refresh' },
                        { label: 'Pin', action: 'pin', icon: 'pin', placement: 'menu' },
                    ]}
                    buttonsPlacement="inside"
                    buttons={[
                        { label: 'Setujui & Tambah', action: 'approve-order', variant: 'primary', icon: 'check', payload: { qty: 2 } },
                        {
                            label: 'Ubah Varian',
                            type: 'dropdown',
                            variant: 'secondary',
                            icon: 'sliders',
                            items: [
                                { label: 'Oat Milk (Rp 36.000)', action: 'set-variant', payload: { variant: 'Oat Milk' }, icon: 'sparkles' },
                                { label: 'Almond Milk (Rp 38.000)', action: 'set-variant', payload: { variant: 'Almond Milk' }, icon: 'sparkles' },
                                { separator: true },
                                { label: 'Tanpa Tambahan', action: 'set-variant', payload: { variant: 'Regular' } },
                            ],
                        },
                        { label: 'Batalkan', action: 'cancel-order', variant: 'ghost', icon: 'x' },
                        { type: 'pill', label: 'Lihat Resep', action: 'view-recipe', variant: 'secondary' },
                    ]}
                    onAction={(act, payload) => {
                        if (act === 'approve-order') {
                            setAiStatus('approved');
                            setLastAction(`Pesanan (${variantName}) disetujui`);
                        } else if (act === 'cancel-order') {
                            setAiStatus('cancelled');
                            setLastAction('Dibatalkan pengguna');
                        } else if (act === 'set-variant' && payload && typeof payload === 'object' && 'variant' in payload) {
                            const nextV = String((payload as { variant: string }).variant);
                            setVariantName(nextV);
                            setAiStatus('pending');
                            setLastAction(`Varian diubah ke ${nextV}`);
                        } else {
                            setLastAction(`Aksi: ${act}`);
                        }
                    }}
                    extras={
                        <div className="rounded-xl border border-border/80 bg-card p-3 flex items-center justify-between gap-3">
                            <div className="min-w-0">
                                <p className="text-xs font-semibold text-foreground truncate">Uji Matcha Latte</p>
                                <p className="text-[11px] text-muted-foreground">
                                    {variantName} • {lastAction || 'Menunggu konfirmasi'}
                                </p>
                            </div>
                            <Badge
                                size="xs"
                                variant="secondary"
                                className={
                                    aiStatus === 'approved'
                                        ? 'bg-success/15 text-success border-success/30'
                                        : aiStatus === 'cancelled'
                                          ? 'bg-destructive/15 text-destructive border-destructive/30'
                                          : undefined
                                }
                            >
                                {aiStatus === 'approved' ? 'Approved' : aiStatus === 'cancelled' ? 'Cancelled' : 'Pending'}
                            </Badge>
                        </div>
                    }
                    footer={<span>Tool: catalog_lookup</span>}
                >
                    {`Rekomendasi **Matcha Latte**:\n- Gunakan susu oat untuk tekstur lebih lembut\n- Detail resep ada di [Dokumen Menu](/docs/react/chat)`}
                </ChatBubble>

                <ChatBubble
                    position="end"
                    name="You"
                    time="10:31"
                    status="error"
                    errorMessage="Timeout menghubungi server."
                    copyable
                    editable
                    deletable
                    actionsVisibility="always"
                    actionsLayout="dropdown"
                    actionButtons={[{ label: 'Pin pesan', action: 'pin', icon: 'pin' }]}
                    onRetry={() => toast.info('Retrying message...')}
                    footer={<span>Draft tersimpan</span>}
                >
                    Tampilkan stok varian oat ukuran Large
                </ChatBubble>
            </Chat>
        </div>
    );
}

const DIFF_SAMPLE = `--- a/config/vibe.php
+++ b/config/vibe.php
-    'rate_limit' => 60,
+    'rate_limit' => 120,`;

export function ChatConfirmDemo() {
    const toast = useVibeToast();
    const [lastEvent, setLastEvent] = React.useState<ChatConfirmEventDetail | null>(null);

    return (
        <div className="w-full max-w-2xl h-165">
            <Chat surface fullHeight autoScroll locale="id">
                <ChatHeader>
                    <div className="flex items-center justify-between gap-2 w-full">
                        <div className="flex items-center gap-2 min-w-0">
                            <span className="text-sm font-semibold text-foreground truncate">
                                AI Agent Approval Flow
                            </span>
                            <Badge variant="secondary" size="xs">
                                Human-in-the-Loop
                            </Badge>
                        </div>
                        {lastEvent ? (
                            <span className="text-[11px] font-mono text-muted-foreground truncate">
                                {lastEvent.id}: {lastEvent.decision}
                            </span>
                        ) : null}
                    </div>
                </ChatHeader>

                <ChatContent>
                    <ChatBubble position="end" name="You" time="10:30" status="read">
                        Terapkan diskon #INV-2041, siapkan diff rate limit, tanya varian susu, dan ringkas order #12.
                    </ChatBubble>

                    <ChatConfirm
                        id="react-confirm-action"
                        type="action"
                        risk="warning"
                        tool="mcp.pos.apply_discount"
                        title="Terapkan diskon 25% ke Order #INV-2041"
                        description="Setujui atau tolak kartu blocking ini untuk membuka komposer di bawah."
                        params={{ invoice_id: 'INV-2041', discount_percent: 25, reason: 'Member loyalty' }}
                        editableParams
                        allowSessionRemember
                        blocking
                        autoResolve
                        onDecision={(detail) => {
                            setLastEvent(detail);
                            toast.info(`${detail.id}: ${detail.decision}`);
                        }}
                    />

                    <ChatConfirm
                        id="react-confirm-code"
                        type="code"
                        risk="destructive"
                        title="Perbarui batas rate limiter API"
                        filename="config/vibe.php"
                        language="diff"
                        lineNumbers
                        code={DIFF_SAMPLE}
                        autoResolve
                        onDecision={(detail) => setLastEvent(detail)}
                    />

                    <ChatConfirm
                        id="react-confirm-question"
                        type="question"
                        title="Pilih jenis susu untuk Matcha Latte"
                        description="Pilih satu opsi radio atau ketik jawaban khusus di Lainnya."
                        optionsLayout="list"
                        allowOther
                        allowSkip
                        options={[
                            {
                                value: 'oat',
                                label: 'Oat Milk',
                                description: 'Lembut dan creamy, cocok untuk matcha',
                                badge: '+Rp 6.000',
                            },
                            {
                                value: 'almond',
                                label: 'Almond Milk',
                                description: 'Lebih ringan dengan aroma kacang',
                                badge: '+Rp 8.000',
                            },
                            {
                                value: 'fresh',
                                label: 'Fresh Milk',
                                description: 'Susu segar standar',
                            },
                        ]}
                        autoResolve
                        onDecision={(detail) => setLastEvent(detail)}
                    />

                    <ChatConfirm
                        id="react-confirm-question-multi"
                        type="question"
                        title="Pilih topping & penyesuaian tambahan"
                        description="Pilih satu atau lebih opsi checkbox sebelum mengirim jawaban."
                        multiple
                        optionsLayout="list"
                        allowOther
                        options={[
                            {
                                value: 'espresso',
                                label: 'Extra Espresso Shot',
                                description: 'Tambah 1 shot arabika',
                                badge: '+Rp 8.000',
                            },
                            {
                                value: 'cheese_foam',
                                label: 'Cheese Foam',
                                description: 'Lapisan krim keju gurih di atas',
                                badge: '+Rp 7.000',
                            },
                            {
                                value: 'less_sugar',
                                label: 'Less Sugar & Less Ice',
                                description: 'Kurangi gula 50% dan es batu',
                            },
                        ]}
                        autoResolve
                        onDecision={(detail) => setLastEvent(detail)}
                    />

                    <ChatConfirm
                        id="react-confirm-summary"
                        type="summary"
                        risk="warning"
                        title="Konfirmasi pesanan meja #12"
                        summary={[
                            { label: 'Uji Matcha Latte (Oat Milk)', value: 'Rp 36.000', meta: '2x · Less Ice' },
                            { label: 'Butter Croissant', value: 'Rp 32.000', meta: '1x · Warmed' },
                        ]}
                        total={{ label: 'Total Pembayaran', value: 'Rp 104.000' }}
                        autoResolve
                        onDecision={(detail) => setLastEvent(detail)}
                    />

                    <ChatConfirm
                        id="react-confirm-locked"
                        type="action"
                        status="approved"
                        tool="mcp.pos.sync_menu"
                        title="Sinkronisasi katalog menu"
                        params={{ outlet: 'Flagship Jakarta', force: false }}
                        resolvedBy="Fahril"
                        resolvedAt="10:28"
                        resolvedSummary="Allowed for session"
                    />
                </ChatContent>

                <ChatFooter>
                    <TextareaPrompt
                        name="react_confirm_prompt"
                        placeholder="Komposer otomatis terbuka setelah konfirmasi blocking diselesaikan..."
                        onSubmitPrompt={({ value }) => {
                            toast.success(`Sent: ${value}`);
                        }}
                    />
                </ChatFooter>
            </Chat>
        </div>
    );
}
