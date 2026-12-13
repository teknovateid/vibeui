import * as React from 'react';
import { cn } from '../lib/cn';
import { Avatar, type AvatarColor } from './Avatar';
import { Badge } from './Badge';
import { Empty } from './Empty';
import { ImageLightbox } from './Image';

export type ChatAlign = 'split' | 'left' | 'right';
export type ChatGap = 'sm' | 'md' | 'lg';
export type ChatBubblePosition = 'start' | 'end' | 'left' | 'right' | 'incoming' | 'outgoing';
export type ChatBubbleVariant =
    | 'auto'
    | 'default'
    | 'primary'
    | 'secondary'
    | 'soft'
    | 'bordered'
    | 'minimal'
    | 'info'
    | 'success'
    | 'warning'
    | 'destructive'
    | 'danger';
export type ChatBubbleSize = 'sm' | 'md' | 'lg';
export type ChatBubbleStatus = 'sending' | 'sent' | 'delivered' | 'read' | 'error';
export type ChatAvatarSize = 'xs' | 'sm' | 'md';

export interface ChatAvatarConfig {
    src?: string;
    alt?: string;
    name?: string;
    initials?: string;
    indicator?: 'online' | 'offline' | 'busy' | 'away' | boolean;
    color?: AvatarColor;
}

export interface ChatReply {
    author?: string;
    text?: string;
}

export interface ChatAttachment {
    id?: string;
    name?: string;
    type?: string;
    mime?: string;
    url?: string;
    src?: string;
    size?: string;
}

export interface ChatReaction {
    emoji: string;
    count?: number;
    active?: boolean;
}

interface ChatI18nDictionary {
    thread_label: string;
    typing: string;
    typing_named: string;
    edited: string;
    reply_to: string;
    preview_image_aria: string;
    react_aria: string;
    retry_send: string;
    copy_action: string;
    copied_toast: string;
    empty_title: string;
    empty_desc: string;
    status: Record<ChatBubbleStatus, string>;
}

const CHAT_I18N: Record<'en' | 'id', ChatI18nDictionary> = {
    en: {
        thread_label: 'Conversation messages',
        typing: 'Typing...',
        typing_named: ':name is typing...',
        edited: 'Edited',
        reply_to: 'Replying to :author',
        preview_image_aria: 'Preview attachment :name',
        react_aria: 'React with :emoji (:count)',
        retry_send: 'Retry sending',
        copy_action: 'Copy message',
        copied_toast: 'Message copied to clipboard.',
        empty_title: 'No messages yet',
        empty_desc: 'Start the conversation by sending a message below.',
        status: {
            sending: 'Sending...',
            sent: 'Sent',
            delivered: 'Delivered',
            read: 'Read',
            error: 'Failed to send',
        },
    },
    id: {
        thread_label: 'Pesan percakapan',
        typing: 'Sedang mengetik...',
        typing_named: ':name sedang mengetik...',
        edited: 'Diedit',
        reply_to: 'Membalas :author',
        preview_image_aria: 'Pratinjau lampiran :name',
        react_aria: 'Beri reaksi :emoji (:count)',
        retry_send: 'Kirim ulang',
        copy_action: 'Salin pesan',
        copied_toast: 'Pesan disalin ke clipboard.',
        empty_title: 'Belum ada pesan',
        empty_desc: 'Mulai percakapan dengan mengirim pesan di bawah.',
        status: {
            sending: 'Mengirim...',
            sent: 'Terkirim',
            delivered: 'Diterima',
            read: 'Dibaca',
            error: 'Gagal mengirim',
        },
    },
};

function resolveChatI18n(locale?: string): ChatI18nDictionary {
    const code = typeof locale === 'string' && locale.toLowerCase().startsWith('id') ? 'id' : 'en';
    return CHAT_I18N[code];
}

function useResolvedLocale(explicitLocale?: string, inheritedLocale?: string): string {
    const [detected, setDetected] = React.useState<'en' | 'id'>('en');

    React.useEffect(() => {
        if (explicitLocale || inheritedLocale) return;
        if (typeof document !== 'undefined' && document.documentElement.lang?.toLowerCase().startsWith('id')) {
            setDetected('id');
        }
    }, [explicitLocale, inheritedLocale]);

    return explicitLocale || inheritedLocale || detected;
}

interface ChatContextValue {
    align?: ChatAlign;
    variant?: ChatBubbleVariant;
    size?: ChatBubbleSize;
    tail?: boolean;
    locale?: string;
}

const ChatContext = React.createContext<ChatContextValue | null>(null);

const IMAGE_EXT_RE = /\.(png|jpe?g|gif|webp|avif|svg)$/i;
const EMPTY_ATTACHMENTS: ChatAttachment[] = [];
const EMPTY_REACTIONS: ChatReaction[] = [];

function isImageAttachment(att: ChatAttachment): boolean {
    const src = att.src || att.url || '';
    if (!src) return false;
    const type = (att.type || att.mime || '').toLowerCase();
    if (type.startsWith('image/')) return true;
    return IMAGE_EXT_RE.test(att.name || '') || IMAGE_EXT_RE.test(src);
}

function formatFileExtension(att: ChatAttachment): string {
    const name = att.name || '';
    const dotIdx = name.lastIndexOf('.');
    if (dotIdx > 0 && dotIdx < name.length - 1) {
        return name.slice(dotIdx + 1, dotIdx + 5).toUpperCase();
    }
    const mime = att.type || att.mime || '';
    if (mime.includes('/')) {
        return (mime.split('/')[1] || 'FILE').slice(0, 4).toUpperCase();
    }
    return 'FILE';
}

function normalizePosition(position?: ChatBubblePosition): 'start' | 'end' {
    return position === 'end' || position === 'right' || position === 'outgoing' ? 'end' : 'start';
}

function resolveAvatarConfig(avatar: string | ChatAvatarConfig | null | undefined, fallbackName?: string): ChatAvatarConfig {
    if (!avatar) return { name: fallbackName };
    if (typeof avatar === 'string') return { src: avatar, name: fallbackName };
    return { ...avatar, name: avatar.name ?? fallbackName };
}

function getBubbleVariantClass(variant: Exclude<ChatBubbleVariant, 'auto'>): string {
    switch (variant) {
        case 'primary':
            return 'bg-primary text-primary-foreground shadow-2xs';
        case 'secondary':
            return 'bg-secondary text-secondary-foreground border border-border/50';
        case 'soft':
            return 'bg-primary/10 text-foreground border border-primary/20';
        case 'bordered':
            return 'bg-background text-foreground border border-border';
        case 'minimal':
            return 'vibe-chat-bubble-minimal bg-transparent text-foreground border border-transparent px-0 py-0.5 shadow-none';
        case 'info':
            return 'bg-info/15 text-foreground border border-info/25';
        case 'success':
            return 'bg-success/15 text-foreground border border-success/25';
        case 'warning':
            return 'bg-warning/15 text-foreground border border-warning/25';
        case 'destructive':
        case 'danger':
            return 'bg-destructive/15 text-destructive border border-destructive/25';
        case 'default':
        default:
            return 'bg-card text-card-foreground border border-border shadow-2xs';
    }
}

export interface ChatProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Alignment mode: split (left & right), left (all start), or right (all end). */
    align?: ChatAlign;
    /** Vertical gap between rows. */
    gap?: ChatGap;
    /** Scroll to bottom automatically when new messages arrive unless user scrolled up. */
    autoScroll?: boolean;
    /** Default bubble variant inherited by child ChatBubble items. */
    variant?: ChatBubbleVariant;
    /** Default bubble size inherited by child ChatBubble items. */
    size?: ChatBubbleSize;
    /** Default tail corner setting inherited by child ChatBubble items. */
    tail?: boolean;
    /** Wrap conversation log in a bordered surface card frame. */
    surface?: boolean;
    /** Override UI locale ('en' | 'id'). */
    locale?: 'en' | 'id' | string;
    /** Accessible ARIA label for the conversation log. */
    label?: string;
    /** Empty state heading when no messages exist. */
    emptyTitle?: string;
    /** Empty state subtitle when no messages exist. */
    emptyDescription?: string;
    /** Custom empty state element. */
    emptyState?: React.ReactNode;
    /** Optional sticky/top thread header slot. */
    header?: React.ReactNode;
    /** Optional embedded composer footer slot (e.g. Textarea or TextareaPrompt). */
    composer?: React.ReactNode;
    /** Optional subtle bottom footer note slot. */
    footer?: React.ReactNode;
    /** Additional classes applied to the inner log container. */
    logClassName?: string;
}

/**
 * Conversation container orchestrating thread alignment, auto-scroll, optional card framing, and empty state.
 */
export const Chat = React.forwardRef<HTMLDivElement, ChatProps>(function Chat(
    {
        align = 'split',
        gap = 'md',
        autoScroll = false,
        variant,
        size,
        tail,
        surface = false,
        locale,
        label,
        emptyTitle,
        emptyDescription,
        emptyState,
        header,
        composer,
        footer,
        className,
        logClassName,
        children,
        id,
        ...props
    },
    ref,
) {
    const generatedId = React.useId().replace(/:/g, '');
    const chatId = id ?? `vibe-chat-${generatedId}`;
    const resolvedLocale = useResolvedLocale(locale);
    const i18n = resolveChatI18n(resolvedLocale);
    const logRef = React.useRef<HTMLDivElement | null>(null);
    const isNearBottomRef = React.useRef(true);

    const isFramed = Boolean(surface || header || composer || footer);
    const childArray = React.Children.toArray(children);
    const hasChildren = childArray.length > 0;

    const alignClass =
        align === 'left'
            ? 'vibe-chat-left'
            : align === 'right'
              ? 'vibe-chat-right'
              : 'vibe-chat-split';

    const gapClass = gap === 'sm' ? 'gap-2' : gap === 'lg' ? 'gap-5' : 'gap-3.5';

    const scrollLogToBottom = React.useCallback((smooth = true) => {
        const el = logRef.current;
        if (!el) return;
        const reduced =
            typeof window !== 'undefined' &&
            typeof window.matchMedia === 'function' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (typeof el.scrollTo === 'function') {
            el.scrollTo({
                top: el.scrollHeight,
                behavior: !smooth || reduced ? 'auto' : 'smooth',
            });
        } else {
            el.scrollTop = el.scrollHeight;
        }
    }, []);

    React.useEffect(() => {
        const el = logRef.current;
        if (!autoScroll || !el) return;
        const onScroll = () => {
            const distanceFromBottom = el.scrollHeight - el.scrollTop - el.clientHeight;
            isNearBottomRef.current = distanceFromBottom <= 120;
        };
        el.addEventListener('scroll', onScroll, { passive: true });
        return () => el.removeEventListener('scroll', onScroll);
    }, [autoScroll]);

    const prevLastElRef = React.useRef<Element | null>(null);
    React.useEffect(() => {
        const el = logRef.current;
        const lastEl = el?.lastElementChild ?? null;
        if (!autoScroll || !hasChildren) {
            prevLastElRef.current = lastEl;
            return;
        }
        const isInitialOrNewLast = lastEl !== prevLastElRef.current;
        prevLastElRef.current = lastEl;
        if (!isInitialOrNewLast) return;

        const hasOutgoingAddition = Boolean(
            lastEl &&
                (lastEl.classList.contains('vibe-chat-row-end') ||
                    lastEl.querySelector?.('.vibe-chat-row-end')),
        );
        if (isNearBottomRef.current || hasOutgoingAddition) {
            scrollLogToBottom(true);
        }
    }, [autoScroll, children, hasChildren, scrollLogToBottom]);

    const ctxValue = React.useMemo<ChatContextValue>(
        () => ({ align, variant, size, tail, locale: resolvedLocale }),
        [align, variant, size, tail, resolvedLocale],
    );

    return (
        <ChatContext.Provider value={ctxValue}>
            <div
                ref={ref}
                id={chatId}
                className={cn(
                    'vibe-chat w-full',
                    isFramed &&
                        'vibe-chat-surface flex flex-col border border-border bg-card text-card-foreground shadow-2xs overflow-hidden',
                    className,
                )}
                {...props}
            >
                {header ? (
                    <div className="vibe-chat-header px-4 py-3 border-b border-border/80 bg-muted/25 flex items-center justify-between gap-3">
                        {header}
                    </div>
                ) : null}

                <div
                    ref={logRef}
                    role="log"
                    aria-live="polite"
                    aria-relevant="additions text"
                    aria-label={label ?? i18n.thread_label}
                    className={cn(
                        'vibe-chat-log flex flex-col',
                        alignClass,
                        gapClass,
                        isFramed && 'p-4 overflow-y-auto scrollbar',
                        logClassName,
                    )}
                >
                    {hasChildren ? (
                        children
                    ) : emptyState ? (
                        emptyState
                    ) : (
                        <Empty
                            variant="dashed"
                            size="sm"
                            title={emptyTitle ?? i18n.empty_title}
                            description={emptyDescription ?? i18n.empty_desc}
                        />
                    )}
                </div>

                {composer ? (
                    <div className="vibe-chat-composer p-3 sm:p-4 border-t border-border/80 bg-background/60">
                        {composer}
                    </div>
                ) : null}

                {footer ? (
                    <div className="vibe-chat-footer px-4 py-2.5 border-t border-border/80 bg-muted/20 text-xs text-muted-foreground">
                        {footer}
                    </div>
                ) : null}
            </div>
        </ChatContext.Provider>
    );
});
Chat.displayName = 'Chat';

export interface ChatBubbleProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    /** Message direction side relative to the current user. */
    position?: ChatBubblePosition;
    /** Surface style; 'auto' maps incoming to secondary and outgoing to primary. */
    variant?: ChatBubbleVariant;
    /** Padding and font size scale. */
    size?: ChatBubbleSize;
    /** Render directional sharp bubble corner toward sender edge. */
    tail?: boolean;
    /** Collapse consecutive bubble header & avatar, preserving indent spacer. */
    grouped?: boolean;
    /** Avatar image URL or Avatar config object. */
    avatar?: string | ChatAvatarConfig | null;
    /** Avatar size dimension. */
    avatarSize?: ChatAvatarSize;
    /** Toggle avatar / grouped spacer reservation. */
    showAvatar?: boolean;
    /** Custom avatar element replacing built-in Avatar. */
    avatarSlot?: React.ReactNode;
    /** Sender display name. */
    name?: string;
    /** Optional short sender role badge (e.g. 'AI', 'Admin', 'Support'). */
    role?: string;
    /** Formatted timestamp string. */
    time?: string;
    /** Edited indicator boolean or custom label. */
    edited?: boolean | string;
    /** Delivery status indicator. */
    status?: ChatBubbleStatus | null;
    /** Quoted reply reference. */
    reply?: ChatReply | null;
    /** Custom reply banner content replacing default reply prop UI. */
    replySlot?: React.ReactNode;
    /** Media / file attachments rendered as uniform size-16 tiles. */
    attachments?: ChatAttachment[];
    /** Enable click-to-zoom ImageLightbox on image attachment tiles. */
    lightbox?: boolean;
    /** Custom attachment content replacing default attachments array rendering. */
    attachmentsSlot?: React.ReactNode;
    /** Interactive reaction pills rendered beneath the bubble. */
    reactions?: ChatReaction[];
    /** Callback fired when a reaction pill is toggled. */
    onReactionClick?: (emoji: string, nextActive: boolean, nextCount: number) => void;
    /** Callback fired when the Retry button is clicked on error status. */
    onRetry?: () => void;
    /** Custom metadata header replacing name/role/time row. */
    header?: React.ReactNode;
    /** Custom footer replacing status/edited readout row. */
    footer?: React.ReactNode;
    /** Hover / focus-within action buttons displayed beside the bubble. */
    actions?: React.ReactNode;
    /** Maximum column width constraint. */
    maxWidth?: string;
    /** Override UI locale ('en' | 'id'). */
    locale?: 'en' | 'id' | string;
    /** Extra classes on the bubble surface element itself. */
    bubbleClassName?: string;
}

/**
 * Individual message bubble supporting avatars, grouped stacks, replies, size-16 attachments, Lightbox zoom, reactions, and status.
 */
export const ChatBubble = React.forwardRef<HTMLDivElement, ChatBubbleProps>(function ChatBubble(
    {
        position = 'start',
        variant,
        size,
        tail,
        grouped = false,
        avatar,
        avatarSize = 'sm',
        showAvatar = true,
        avatarSlot,
        name,
        role,
        time,
        edited = false,
        status = null,
        reply = null,
        replySlot,
        attachments = EMPTY_ATTACHMENTS,
        lightbox = true,
        attachmentsSlot,
        reactions = EMPTY_REACTIONS,
        onReactionClick,
        onRetry,
        header,
        footer,
        actions,
        maxWidth = 'max-w-[85%] sm:max-w-[75%]',
        locale,
        className,
        bubbleClassName,
        children,
        ...props
    },
    ref,
) {
    const chatCtx = React.useContext(ChatContext);
    const resolvedLocale = useResolvedLocale(locale, chatCtx?.locale);
    const i18n = resolveChatI18n(resolvedLocale);

    const normalizedPosition = normalizePosition(position);
    const rowPositionClass = normalizedPosition === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start';

    const requestedVariant = variant ?? chatCtx?.variant ?? 'auto';
    const resolvedVariant: Exclude<ChatBubbleVariant, 'auto'> =
        requestedVariant === 'auto'
            ? normalizedPosition === 'end'
                ? 'primary'
                : 'secondary'
            : requestedVariant;

    const resolvedSize = size ?? chatCtx?.size ?? 'md';
    const resolvedTail = tail ?? chatCtx?.tail ?? true;

    const sizeClasses =
        resolvedSize === 'sm'
            ? 'px-3 py-1.5 text-xs'
            : resolvedSize === 'lg'
              ? 'px-4 py-3 text-sm sm:text-base'
              : 'px-3.5 py-2.5 text-sm';

    const avatarSpacerSize =
        avatarSize === 'xs' ? 'size-6' : avatarSize === 'md' ? 'size-10' : 'size-8';

    const isPrimarySurface = resolvedVariant === 'primary';
    const tailClass = resolvedTail && resolvedVariant !== 'minimal' ? 'vibe-chat-bubble-tail' : '';

    const avatarCfg = React.useMemo(() => resolveAvatarConfig(avatar, name), [avatar, name]);
    const hasCustomAvatar = Boolean(avatarSlot);
    const shouldRenderAvatar =
        !grouped &&
        (hasCustomAvatar || showAvatar) &&
        Boolean(hasCustomAvatar || avatarCfg.src || avatarCfg.name || avatarCfg.initials);

    const [lightboxAtt, setLightboxAtt] = React.useState<{
        src: string;
        name: string;
        size?: string;
    } | null>(null);

    const [localReactions, setLocalReactions] = React.useState<ChatReaction[]>(reactions);
    React.useEffect(() => {
        setLocalReactions(reactions);
    }, [reactions]);

    const handleReactionToggle = (index: number) => {
        const target = localReactions[index];
        if (!target) return;
        const nextActive = !target.active;
        const baseCount = typeof target.count === 'number' ? target.count : 1;
        const nextCount = Math.max(0, baseCount + (nextActive ? 1 : -1));
        setLocalReactions((prev) =>
            prev.map((item, idx) =>
                idx === index ? { ...item, active: nextActive, count: nextCount } : item,
            ),
        );
        onReactionClick?.(target.emoji, nextActive, nextCount);
    };

    const editedLabel = typeof edited === 'string' && edited !== '' ? edited : i18n.edited;
    const statusLabel = status ? (i18n.status[status] ?? status) : null;

    const hasImageAttachments = React.useMemo(
        () => attachments.some((att) => isImageAttachment(att)),
        [attachments],
    );

    const hasFooterRow = Boolean(footer || status || edited || (grouped && time));

    return (
        <div
            ref={ref}
            className={cn(
                'vibe-chat-row group/chatrow flex items-start gap-2.5 w-full',
                rowPositionClass,
                className,
            )}
            {...props}
        >
            {shouldRenderAvatar ? (
                <div className="vibe-chat-avatar shrink-0 mt-0.5">
                    {avatarSlot ?? (
                        <Avatar
                            src={avatarCfg.src}
                            alt={avatarCfg.alt}
                            name={avatarCfg.name}
                            initials={avatarCfg.initials}
                            size={avatarSize}
                            indicator={avatarCfg.indicator}
                            color={avatarCfg.color}
                        />
                    )}
                </div>
            ) : grouped && showAvatar ? (
                <span className={cn('vibe-chat-avatar-spacer shrink-0', avatarSpacerSize)} aria-hidden="true" />
            ) : null}

            <div className={cn('vibe-chat-col flex flex-col gap-1 min-w-0', maxWidth)}>
                {!grouped && (header || name || role || time) ? (
                    <div className="vibe-chat-meta flex items-center flex-wrap gap-1.5 px-1 text-xs">
                        {header ?? (
                            <>
                                {name ? <span className="font-semibold text-foreground">{name}</span> : null}
                                {role ? (
                                    <Badge variant="secondary" size="xs">
                                        {role}
                                    </Badge>
                                ) : null}
                                {time ? (
                                    <span className="text-[11px] text-muted-foreground tabular-nums">{time}</span>
                                ) : null}
                            </>
                        )}
                    </div>
                ) : null}

                <div className="flex items-start gap-1.5 max-w-full">
                    <div
                        className={cn(
                            'vibe-chat-bubble relative min-w-0 leading-relaxed transition-colors',
                            sizeClasses,
                            getBubbleVariantClass(resolvedVariant),
                            tailClass,
                            bubbleClassName,
                        )}
                    >
                        {replySlot ? (
                            <div
                                className={cn(
                                    'mb-2 rounded-lg px-2.5 py-1.5 text-xs',
                                    isPrimarySurface
                                        ? 'bg-primary-foreground/12 border-l-2 border-primary-foreground/60 text-primary-foreground'
                                        : 'bg-background/60 border-l-2 border-primary text-foreground',
                                )}
                            >
                                {replySlot}
                            </div>
                        ) : reply && (reply.author || reply.text) ? (
                            <div
                                className={cn(
                                    'mb-2 rounded-lg px-2.5 py-1.5 text-xs',
                                    isPrimarySurface
                                        ? 'bg-primary-foreground/12 border-l-2 border-primary-foreground/60 text-primary-foreground'
                                        : 'bg-background/60 border-l-2 border-primary text-foreground',
                                )}
                            >
                                {reply.author ? (
                                    <p className="font-semibold text-[11px] opacity-90 truncate">{reply.author}</p>
                                ) : null}
                                {reply.text ? (
                                    <p className="opacity-80 line-clamp-2 wrap-break-word">{reply.text}</p>
                                ) : null}
                            </div>
                        ) : null}

                        {children !== undefined && children !== null && children !== false ? (
                            <div className="vibe-chat-text whitespace-pre-wrap">{children}</div>
                        ) : null}

                        {attachmentsSlot ? (
                            <div className="vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2">
                                {attachmentsSlot}
                            </div>
                        ) : attachments.length > 0 ? (
                            <div className="vibe-chat-attachments mt-2 flex flex-wrap items-center gap-2">
                                {attachments.map((att, idx) => {
                                    const attName = att.name || 'attachment';
                                    const attSize = att.size || '';
                                    const attSrc = att.src || att.url || '';
                                    const isImg = isImageAttachment(att);
                                    const key = att.id || `${attName}-${idx}`;

                                    if (isImg && attSrc) {
                                        return (
                                            <div
                                                key={key}
                                                className="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs shrink-0"
                                            >
                                                {lightbox ? (
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            setLightboxAtt({
                                                                src: attSrc,
                                                                name: attName,
                                                                size: attSize || undefined,
                                                            })
                                                        }
                                                        aria-label={i18n.preview_image_aria.replace(':name', attName)}
                                                        title={attName}
                                                        className="block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                                    >
                                                        <img
                                                            src={attSrc}
                                                            alt={attName}
                                                            loading="lazy"
                                                            decoding="async"
                                                            className="size-full object-cover transition-transform duration-150 hover:scale-105"
                                                        />
                                                    </button>
                                                ) : (
                                                    <img
                                                        src={attSrc}
                                                        alt={attName}
                                                        loading="lazy"
                                                        decoding="async"
                                                        className="size-full object-cover"
                                                    />
                                                )}
                                            </div>
                                        );
                                    }

                                    const ext = formatFileExtension(att);
                                    return (
                                        <div
                                            key={key}
                                            className="size-16 rounded-xl border border-border bg-background/95 text-foreground overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left shrink-0 select-none"
                                            title={attSize ? `${attName} (${attSize})` : attName}
                                        >
                                            <div className="flex items-center gap-1 min-w-0">
                                                <div className="size-5 rounded-md bg-muted border border-border/80 flex items-center justify-center shrink-0 text-muted-foreground">
                                                    <svg
                                                        className="size-3"
                                                        aria-hidden="true"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        strokeWidth="1.75"
                                                        strokeLinecap="round"
                                                        strokeLinejoin="round"
                                                    >
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                        <polyline points="14 2 14 8 20 8" />
                                                    </svg>
                                                </div>
                                                <span className="text-[9px] font-bold leading-none tracking-tight uppercase text-muted-foreground truncate">
                                                    {ext}
                                                </span>
                                            </div>
                                            <div className="min-w-0">
                                                <p className="text-[10px] font-medium text-foreground leading-tight truncate">
                                                    {attName}
                                                </p>
                                                {attSize ? (
                                                    <p className="text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5">
                                                        {attSize}
                                                    </p>
                                                ) : null}
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        ) : null}
                    </div>

                    {actions ? (
                        <div className="vibe-chat-actions shrink-0 opacity-0 group-hover/chatrow:opacity-100 focus-within:opacity-100 transition-opacity pt-1">
                            {actions}
                        </div>
                    ) : null}
                </div>

                {localReactions.length > 0 ? (
                    <div className="vibe-chat-reactions flex flex-wrap items-center gap-1 px-0.5">
                        {localReactions.map((rx, idx) => {
                            const count = typeof rx.count === 'number' ? rx.count : 1;
                            const isActive = Boolean(rx.active);
                            return (
                                <button
                                    key={`${rx.emoji}-${idx}`}
                                    type="button"
                                    aria-pressed={isActive}
                                    aria-label={i18n.react_aria
                                        .replace(':emoji', rx.emoji)
                                        .replace(':count', String(count))}
                                    onClick={() => handleReactionToggle(idx)}
                                    className={cn(
                                        'inline-flex items-center justify-center gap-1 h-6 min-w-6 px-2 rounded-full border text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                        isActive
                                            ? 'bg-primary/12 border-primary/35 text-primary'
                                            : 'bg-card border-border text-muted-foreground hover:text-foreground hover:bg-muted/60',
                                    )}
                                >
                                    <span aria-hidden="true">{rx.emoji}</span>
                                    <span className="tabular-nums text-[10px]">{count}</span>
                                </button>
                            );
                        })}
                    </div>
                ) : null}

                {hasFooterRow ? (
                    <div className="vibe-chat-status flex items-center gap-1.5 px-1 text-[11px] text-muted-foreground">
                        {footer ?? (
                            <>
                                {grouped && time ? <span className="tabular-nums">{time}</span> : null}
                                {edited ? <span>{editedLabel}</span> : null}
                                {status ? (
                                    <span
                                        className={cn(
                                            'inline-flex items-center gap-1',
                                            status === 'error'
                                                ? 'text-destructive font-medium'
                                                : status === 'read'
                                                  ? 'text-info'
                                                  : undefined,
                                        )}
                                    >
                                        {status === 'sending' ? (
                                            <svg
                                                className="size-3 animate-spin"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2"
                                                aria-hidden="true"
                                            >
                                                <circle className="opacity-25" cx="12" cy="12" r="10" />
                                                <path d="M12 2a10 10 0 0 1 10 10" />
                                            </svg>
                                        ) : null}
                                        {status === 'sent' ? (
                                            <svg
                                                className="size-3"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        ) : null}
                                        {status === 'delivered' || status === 'read' ? (
                                            <svg
                                                className="size-3.5"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M18 6 7 17l-5-5" />
                                                <path d="m22 10-7.5 7.5L13 16" />
                                            </svg>
                                        ) : null}
                                        {status === 'error' ? (
                                            <svg
                                                className="size-3"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                                aria-hidden="true"
                                            >
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="M12 8v4M12 16h.01" />
                                            </svg>
                                        ) : null}
                                        <span>{statusLabel}</span>
                                        {status === 'error' ? (
                                            <button
                                                type="button"
                                                onClick={onRetry}
                                                className="underline underline-offset-2 hover:text-destructive/80 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded"
                                            >
                                                {i18n.retry_send}
                                            </button>
                                        ) : null}
                                    </span>
                                ) : null}
                            </>
                        )}
                    </div>
                ) : null}
            </div>

            {lightbox && hasImageAttachments ? (
                <ImageLightbox
                    open={Boolean(lightboxAtt)}
                    onOpenChange={(nextOpen) => {
                        if (!nextOpen) setLightboxAtt(null);
                    }}
                    src={lightboxAtt?.src}
                    alt={lightboxAtt?.name}
                    caption={
                        lightboxAtt?.size
                            ? `${lightboxAtt.name} (${lightboxAtt.size})`
                            : lightboxAtt?.name
                    }
                />
            ) : null}
        </div>
    );
});
ChatBubble.displayName = 'ChatBubble';

export interface ChatTypingProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Message direction side. */
    position?: ChatBubblePosition;
    /** Surface variant. */
    variant?: 'secondary' | 'primary' | 'soft' | 'bordered';
    /** Avatar source string or config. */
    avatar?: string | ChatAvatarConfig | null;
    /** Avatar size. */
    avatarSize?: ChatAvatarSize;
    /** Toggle avatar rendering. */
    showAvatar?: boolean;
    /** Sender name displayed above typing bubble. */
    name?: string;
    /** Optional visible helper text & aria-label override. */
    label?: string;
    /** Directional bubble corner tail. */
    tail?: boolean;
    /** Override UI locale ('en' | 'id'). */
    locale?: 'en' | 'id' | string;
}

/**
 * Animated three-dot typing indicator bubble supporting reduced motion.
 */
export const ChatTyping = React.forwardRef<HTMLDivElement, ChatTypingProps>(function ChatTyping(
    {
        position = 'start',
        variant = 'secondary',
        avatar,
        avatarSize = 'sm',
        showAvatar = true,
        name,
        label,
        tail,
        locale,
        className,
        ...props
    },
    ref,
) {
    const chatCtx = React.useContext(ChatContext);
    const resolvedLocale = useResolvedLocale(locale, chatCtx?.locale);
    const i18n = resolveChatI18n(resolvedLocale);

    const normalizedPosition = normalizePosition(position);
    const rowPositionClass = normalizedPosition === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start';
    const resolvedTail = tail ?? chatCtx?.tail ?? true;
    const avatarCfg = React.useMemo(() => resolveAvatarConfig(avatar, name), [avatar, name]);
    const shouldRenderAvatar = showAvatar && Boolean(avatarCfg.src || avatarCfg.name || avatarCfg.initials);

    const resolvedAria =
        label ?? (name ? i18n.typing_named.replace(':name', name) : i18n.typing);

    const variantClass = getBubbleVariantClass(variant);

    return (
        <div
            ref={ref}
            role="status"
            aria-label={resolvedAria}
            className={cn(
                'vibe-chat-row vibe-chat-typing flex items-start gap-2.5 w-full',
                rowPositionClass,
                className,
            )}
            {...props}
        >
            {shouldRenderAvatar ? (
                <div className="vibe-chat-avatar shrink-0 mt-0.5">
                    <Avatar
                        src={avatarCfg.src}
                        alt={avatarCfg.alt}
                        name={avatarCfg.name}
                        initials={avatarCfg.initials}
                        size={avatarSize}
                        indicator={avatarCfg.indicator}
                        color={avatarCfg.color}
                    />
                </div>
            ) : null}

            <div className="vibe-chat-col flex flex-col gap-1 min-w-0">
                {name ? <span className="px-1 text-xs font-semibold text-foreground">{name}</span> : null}

                <div
                    className={cn(
                        'vibe-chat-bubble px-3.5 py-3 inline-flex items-center gap-1.5',
                        variantClass,
                        resolvedTail && 'vibe-chat-bubble-tail',
                    )}
                >
                    <span
                        className="vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60"
                        aria-hidden="true"
                    />
                    <span
                        className="vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60"
                        aria-hidden="true"
                    />
                    <span
                        className="vibe-chat-typing-dot size-1.5 rounded-full bg-current opacity-60"
                        aria-hidden="true"
                    />
                    {label ? <span className="ml-1.5 text-xs text-muted-foreground">{label}</span> : null}
                </div>
            </div>
        </div>
    );
});
ChatTyping.displayName = 'ChatTyping';

export interface ChatDateProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Centered pill text (e.g. 'Today', 'Yesterday', 'March 18'). */
    label?: React.ReactNode;
}

/**
 * Centered date divider pill separating chronological message groups.
 */
export const ChatDate = React.forwardRef<HTMLDivElement, ChatDateProps>(function ChatDate(
    { label, children, className, ...props },
    ref,
) {
    return (
        <div ref={ref} className={cn('vibe-chat-date flex items-center gap-3 my-1 w-full', className)} {...props}>
            <span className="flex-1 h-px bg-border/70" aria-hidden="true" />
            <span className="inline-flex items-center rounded-full border border-border/80 bg-muted/60 px-2.5 py-0.5 text-[11px] font-medium text-muted-foreground select-none">
                {label ?? children}
            </span>
            <span className="flex-1 h-px bg-border/70" aria-hidden="true" />
        </div>
    );
});
ChatDate.displayName = 'ChatDate';
