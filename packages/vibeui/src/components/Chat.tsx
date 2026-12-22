import * as React from 'react';
import { cn } from '../lib/cn';
import { Avatar, type AvatarColor } from './Avatar';
import { Badge } from './Badge';
import { Button, type ButtonSize, type ButtonVariant } from './Button';
import { ChatBlockingContext, type ChatBlockingContextValue } from './ChatBlockingContext';
import {
    ChatConfirm,
    type ChatConfirmDecision,
    type ChatConfirmEventDetail,
    type ChatConfirmOption,
    type ChatConfirmProps,
    type ChatConfirmRisk,
    type ChatConfirmStatus,
    type ChatConfirmSummaryItem,
    type ChatConfirmType,
} from './ChatConfirm';
import {
    Dropdown,
    DropdownItem,
    DropdownMenu,
    DropdownSeparator,
    DropdownTrigger,
} from './Dropdown';
import { Empty } from './Empty';
import { ImageLightbox } from './Image';
import { useOptionalVibeToast } from './Toast';

export type ChatAlign = 'split' | 'left' | 'right';
export type ChatGap = 'sm' | 'md' | 'lg';
export type ChatSurfaceVariant = 'default' | 'transparent' | 'floating' | 'glass' | 'muted';
export type ChatComposerVariant = 'default' | 'transparent' | 'floating' | 'glass' | 'muted';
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
export type ChatReplyStyle = 'inset' | 'above' | 'minimal';
export type ChatActionsLayout = 'toolbar' | 'dropdown' | 'split' | 'below';
export type ChatActionsVisibility = 'hover' | 'always';
export type ChatButtonType = 'button' | 'pill' | 'icon' | 'dropdown' | 'link';
export type ChatIconName =
    | 'check'
    | 'x'
    | 'refresh'
    | 'sparkles'
    | 'pin'
    | 'copy'
    | 'edit'
    | 'trash'
    | 'external'
    | 'plus'
    | 'more'
    | 'chevron-down'
    | 'thumbs-up'
    | 'thumbs-down'
    | 'send'
    | 'shield'
    | 'sliders';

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
    time?: string;
    image?: string;
    thumb?: string;
    attachment?: string;
    id?: string;
    targetId?: string;
    href?: string;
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

export interface ChatActionItem {
    label?: string;
    title?: string;
    action?: string;
    payload?: unknown;
    type?: ChatButtonType;
    variant?: string;
    size?: ButtonSize;
    icon?: ChatIconName | React.ReactNode;
    href?: string;
    target?: string;
    placement?: 'inline' | 'menu';
    inMenu?: boolean;
    items?: ChatActionItem[];
    separator?: boolean;
    disabled?: boolean;
    loading?: boolean | string;
    className?: string;
    onClick?: (item: ChatActionItem) => void;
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
    actions_label: string;
    copy_action: string;
    edit_action: string;
    delete_action: string;
    more_actions: string;
    buttons_label: string;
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
        actions_label: 'Message actions',
        copy_action: 'Copy message',
        edit_action: 'Edit message',
        delete_action: 'Delete message',
        more_actions: 'More actions',
        buttons_label: 'Quick actions',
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
        actions_label: 'Aksi pesan',
        copy_action: 'Salin pesan',
        edit_action: 'Edit pesan',
        delete_action: 'Hapus pesan',
        more_actions: 'Aksi lainnya',
        buttons_label: 'Tombol aksi',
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
    gap?: ChatGap;
    variant?: ChatBubbleVariant;
    size?: ChatBubbleSize;
    tail?: boolean;
    surface?: boolean;
    headerVariant?: ChatSurfaceVariant;
    composerVariant?: ChatComposerVariant;
    footerVariant?: ChatSurfaceVariant;
    label?: string;
    emptyTitle?: string;
    emptyDescription?: string;
    autoScroll?: boolean;
    locale?: string;
    registerLogEl?: (node: HTMLDivElement | null) => void;
    notifyContentChange?: () => void;
    jumpToMessage?: (targetId: string) => void;
}

const ChatContext = React.createContext<ChatContextValue | null>(null);

const IMAGE_EXT_RE = /\.(png|jpe?g|gif|webp|avif|svg)$/i;
const BOUNDED_HEIGHT_RE = /(?:^|\s)(?:[a-zA-Z0-9\-_:]+:)?!?(?:(?:max-)?h-(?!auto\b|fit\b|min\b|max\b)\S+|flex-1|grow)(?=\s|$)/;
const EMPTY_ATTACHMENTS: ChatAttachment[] = [];
const EMPTY_REACTIONS: ChatReaction[] = [];
const EMPTY_ACTION_ITEMS: ChatActionItem[] = [];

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

const CHAT_COL_DEFAULT_WIDTH = 'max-w-[85%] sm:max-w-[75%]';

function splitChatBubbleClasses(className?: string): {
    rowClassName: string;
    colClassName: string;
    bubbleClassName: string;
} {
    const col: string[] = [];
    const row: string[] = [];
    const bubble: string[] = [];

    for (const token of (className ?? '').trim().split(/\s+/).filter(Boolean)) {
        const base = token.replace(/^(?:[a-z0-9-]+:)+/i, '').replace(/^!+/, '');
        if (/^(?:max-w-|min-w-|w-)/.test(base)) {
            col.push(token);
        } else if (/^-?(?:m|mx|my|mt|mr|mb|ml|ms|me)-/.test(base)) {
            row.push(token);
        } else {
            bubble.push(token);
        }
    }

    const hasCustomMaxWidth = col.some((token) =>
        token.replace(/^(?:[a-z0-9-]+:)+/i, '').replace(/^!+/, '').startsWith('max-w-'),
    );

    return {
        rowClassName: row.join(' '),
        colClassName: cn(!hasCustomMaxWidth && CHAT_COL_DEFAULT_WIDTH, col.join(' ')),
        bubbleClassName: bubble.join(' '),
    };
}

function extractPlainText(node: React.ReactNode): string {
    if (node === null || node === undefined || typeof node === 'boolean') return '';
    if (typeof node === 'string' || typeof node === 'number') return String(node);
    if (Array.isArray(node)) return node.map(extractPlainText).join('');
    if (React.isValidElement<{ children?: React.ReactNode }>(node)) {
        return extractPlainText(node.props.children);
    }
    return '';
}

function isSafeHref(url: string): boolean {
    const trimmed = url.trim();
    if (trimmed.startsWith('/')) return !trimmed.startsWith('//');
    return /^https?:\/\//i.test(trimmed) || /^mailto:/i.test(trimmed);
}

const INLINE_TOKEN_RE = /(\*\*[^*\n]+\*\*|\*[^*\n]+\*|`[^`\n]+`|\[[^\]]+\]\([^)\s]+\))/g;

function renderSafeInline(text: string, keyPrefix: string): React.ReactNode[] {
    const parts: React.ReactNode[] = [];
    let lastIdx = 0;
    INLINE_TOKEN_RE.lastIndex = 0;
    let match: RegExpExecArray | null;
    let seq = 0;

    while ((match = INLINE_TOKEN_RE.exec(text)) !== null) {
        if (match.index > lastIdx) {
            parts.push(text.slice(lastIdx, match.index));
        }
        const token = match[0];
        const k = `${keyPrefix}-${seq++}`;
        if (token.startsWith('**') && token.endsWith('**')) {
            parts.push(<strong key={k}>{token.slice(2, -2)}</strong>);
        } else if (token.startsWith('*') && token.endsWith('*')) {
            parts.push(<em key={k}>{token.slice(1, -1)}</em>);
        } else if (token.startsWith('`') && token.endsWith('`')) {
            parts.push(<code key={k}>{token.slice(1, -1)}</code>);
        } else if (token.startsWith('[')) {
            const closeBracket = token.indexOf('](');
            const label = token.slice(1, closeBracket);
            const href = token.slice(closeBracket + 2, -1);
            if (isSafeHref(href)) {
                const external = /^https?:\/\//i.test(href);
                parts.push(
                    <a
                        key={k}
                        href={href}
                        target={external ? '_blank' : undefined}
                        rel={external ? 'noopener noreferrer' : undefined}
                    >
                        {label}
                    </a>,
                );
            } else {
                parts.push(label);
            }
        }
        lastIdx = match.index + token.length;
    }

    if (lastIdx < text.length) {
        parts.push(text.slice(lastIdx));
    }

    return parts;
}

function renderRichText(raw: string): React.ReactNode {
    const lines = raw.replace(/\r\n?/g, '\n').trim().split('\n');
    const blocks: React.ReactNode[] = [];
    let listType: 'ul' | 'ol' | null = null;
    let listItems: React.ReactNode[] = [];
    let paraLines: string[] = [];

    const flushList = () => {
        if (!listType || listItems.length === 0) return;
        const key = `list-${blocks.length}`;
        if (listType === 'ul') {
            blocks.push(<ul key={key}>{listItems}</ul>);
        } else {
            blocks.push(<ol key={key}>{listItems}</ol>);
        }
        listType = null;
        listItems = [];
    };

    const flushPara = () => {
        if (paraLines.length === 0) return;
        const key = `p-${blocks.length}`;
        blocks.push(
            <p key={key}>
                {paraLines.map((line, i) => (
                    <React.Fragment key={i}>
                        {i > 0 ? <br /> : null}
                        {renderSafeInline(line, `${key}-${i}`)}
                    </React.Fragment>
                ))}
            </p>,
        );
        paraLines = [];
    };

    for (let i = 0; i < lines.length; i += 1) {
        const line = lines[i].trim();
        if (line === '') {
            flushPara();
            flushList();
            continue;
        }
        const ulMatch = /^[-*•]\s+(.+)$/.exec(line);
        if (ulMatch) {
            flushPara();
            if (listType === 'ol') flushList();
            listType = 'ul';
            listItems.push(<li key={`li-${i}`}>{renderSafeInline(ulMatch[1], `ul-${i}`)}</li>);
            continue;
        }
        const olMatch = /^\d+[.)]\s+(.+)$/.exec(line);
        if (olMatch) {
            flushPara();
            if (listType === 'ul') flushList();
            listType = 'ol';
            listItems.push(<li key={`li-${i}`}>{renderSafeInline(olMatch[1], `ol-${i}`)}</li>);
            continue;
        }
        flushList();
        paraLines.push(line);
    }

    flushPara();
    flushList();
    return blocks;
}

function renderChatIcon(icon: ChatIconName | React.ReactNode | undefined, className = 'size-3.5 shrink-0'): React.ReactNode {
    if (!icon) return null;
    if (typeof icon !== 'string') return icon;

    const svgProps = {
        className,
        'aria-hidden': true as const,
        viewBox: '0 0 24 24',
        fill: 'none',
        stroke: 'currentColor',
        strokeWidth: 2,
        strokeLinecap: 'round' as const,
        strokeLinejoin: 'round' as const,
    };

    switch (icon.toLowerCase()) {
        case 'check':
            return (
                <svg {...svgProps}>
                    <path d="M20 6 9 17l-5-5" />
                </svg>
            );
        case 'x':
        case 'close':
            return (
                <svg {...svgProps}>
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            );
        case 'refresh':
        case 'regenerate':
        case 'retry':
            return (
                <svg {...svgProps}>
                    <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                    <path d="M21 3v5h-5" />
                    <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                    <path d="M8 16H3v5" />
                </svg>
            );
        case 'sparkles':
        case 'ai':
            return (
                <svg {...svgProps}>
                    <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z" />
                    <path d="M20 3v4" />
                    <path d="M22 5h-4" />
                </svg>
            );
        case 'pin':
            return (
                <svg {...svgProps}>
                    <path d="M12 17v5" />
                    <path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z" />
                </svg>
            );
        case 'copy':
            return (
                <svg {...svgProps}>
                    <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                    <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                </svg>
            );
        case 'edit':
        case 'pencil':
            return (
                <svg {...svgProps}>
                    <path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                    <path d="m15 5 4 4" />
                </svg>
            );
        case 'trash':
        case 'delete':
            return (
                <svg {...svgProps}>
                    <path d="M3 6h18" />
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                    <line x1="10" x2="10" y1="11" y2="17" />
                    <line x1="14" x2="14" y1="11" y2="17" />
                </svg>
            );
        case 'external':
            return (
                <svg {...svgProps}>
                    <path d="M15 3h6v6" />
                    <path d="M10 14 21 3" />
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                </svg>
            );
        case 'plus':
            return (
                <svg {...svgProps}>
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
            );
        case 'more':
        case 'dots':
            return (
                <svg {...svgProps}>
                    <circle cx="12" cy="12" r="1" />
                    <circle cx="19" cy="12" r="1" />
                    <circle cx="5" cy="12" r="1" />
                </svg>
            );
        case 'chevron-down':
            return (
                <svg {...svgProps}>
                    <path d="m6 9 6 6 6-6" />
                </svg>
            );
        case 'thumbs-up':
            return (
                <svg {...svgProps}>
                    <path d="M7 10v12" />
                    <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z" />
                </svg>
            );
        case 'thumbs-down':
            return (
                <svg {...svgProps}>
                    <path d="M17 14V2" />
                    <path d="M9 18.12 10 14H4.17a2 2 0 0 1-1.92-2.56l2.33-8A2 2 0 0 1 6.5 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-2.76a2 2 0 0 0-1.79 1.11L12 22a3.13 3.13 0 0 1-3-3.88Z" />
                </svg>
            );
        case 'send':
            return (
                <svg {...svgProps}>
                    <path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z" />
                    <path d="m21.854 2.147-10.94 10.939" />
                </svg>
            );
        case 'shield':
            return (
                <svg {...svgProps}>
                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                </svg>
            );
        case 'sliders':
            return (
                <svg {...svgProps}>
                    <line x1="21" x2="14" y1="4" y2="4" />
                    <line x1="10" x2="3" y1="4" y2="4" />
                    <line x1="21" x2="12" y1="12" y2="12" />
                    <line x1="8" x2="3" y1="12" y2="12" />
                    <line x1="21" x2="16" y1="20" y2="20" />
                    <line x1="12" x2="3" y1="20" y2="20" />
                    <line x1="14" x2="14" y1="2" y2="6" />
                    <line x1="8" x2="8" y1="10" y2="14" />
                    <line x1="16" x2="16" y1="18" y2="22" />
                </svg>
            );
        default:
            return null;
    }
}

function normalizeActionVariant(raw?: string): ButtonVariant {
    switch (raw) {
        case 'outline':
        case 'default':
            return 'secondary';
        case 'danger':
            return 'destructive';
        case 'primary':
        case 'secondary':
        case 'ghost':
        case 'surface':
        case 'destructive':
        case 'success':
        case 'warning':
        case 'info':
        case 'link':
            return raw;
        default:
            return 'secondary';
    }
}

function slugifyAction(label?: string): string {
    return (label || 'action')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '') || 'action';
}

export interface ChatProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Alignment mode: split (left & right), left (all start), or right (all end). */
    align?: ChatAlign;
    /** Vertical gap between rows. */
    gap?: ChatGap;
    /** Scroll to bottom automatically when new messages arrive unless user scrolled up. */
    autoScroll?: boolean;
    /** Turn Chat into h-full min-h-0 flex-col so inner log scrolls automatically. */
    fullHeight?: boolean;
    /** Default bubble variant inherited by child ChatBubble items. */
    variant?: ChatBubbleVariant;
    /** Default bubble size inherited by child ChatBubble items. */
    size?: ChatBubbleSize;
    /** Default tail corner setting inherited by child ChatBubble items. */
    tail?: boolean;
    /** Wrap conversation log in a bordered surface card frame (null = auto when header/composer/footer exist). */
    surface?: boolean | null;
    /** Visual style of top header bar. */
    headerVariant?: ChatSurfaceVariant;
    /** Visual style of bottom composer dock. */
    composerVariant?: ChatComposerVariant;
    /** Visual style of bottom footer strip. */
    footerVariant?: ChatSurfaceVariant;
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

function getChatHeaderVariantClass(variant: ChatSurfaceVariant = 'default', isFramed = true): string {
    switch (variant) {
        case 'transparent':
            return 'border-b-0 bg-transparent';
        case 'floating':
            return isFramed
                ? 'vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-card/85 backdrop-blur-md shadow-md shadow-black/15'
                : 'vibe-chat-header-floating absolute inset-x-3 top-3 z-20 rounded-xl border border-border/75 bg-background/85 backdrop-blur-md shadow-md shadow-black/15';
        case 'glass':
            return 'border-b border-border/50 bg-background/55 backdrop-blur-md';
        case 'muted':
            return 'border-b border-border/75 bg-muted/40';
        default:
            return 'border-b border-border/80 bg-muted/25';
    }
}

function getChatFooterVariantClass(variant: ChatComposerVariant = 'default', isFramed = true): string {
    switch (variant) {
        case 'transparent':
            return 'border-t-0 bg-transparent';
        case 'floating':
            return isFramed
                ? 'border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent'
                : 'border-t-0 pt-8 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent';
        case 'glass':
            return 'border-t border-border/50 bg-background/55 backdrop-blur-md';
        case 'muted':
            return 'border-t border-border/75 bg-muted/30';
        default:
            return 'border-t border-border/80 bg-background/60';
    }
}

function getChatAlignClass(align: ChatAlign = 'split'): string {
    return align === 'left' ? 'vibe-chat-left' : align === 'right' ? 'vibe-chat-right' : 'vibe-chat-split';
}

function getChatGapClass(gap: ChatGap = 'md'): string {
    return gap === 'sm' ? 'gap-2' : gap === 'lg' ? 'gap-5' : 'gap-3.5';
}

/**
 * Conversation container orchestrating thread alignment, fullHeight scrolling, auto-scroll, surface framing, and empty state.
 */
export const Chat = React.forwardRef<HTMLDivElement, ChatProps>(function Chat(
    {
        align = 'split',
        gap = 'md',
        autoScroll = false,
        fullHeight = false,
        variant,
        size,
        tail,
        surface = null,
        headerVariant = 'default',
        composerVariant = 'default',
        footerVariant = 'default',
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
    const rootRef = React.useRef<HTMLDivElement | null>(null);
    const logRef = React.useRef<HTMLDivElement | null>(null);
    const [logEl, setLogEl] = React.useState<HTMLDivElement | null>(null);
    const [isReady, setIsReady] = React.useState(false);
    const isNearBottomRef = React.useRef(true);

    React.useEffect(() => {
        if (typeof requestAnimationFrame !== 'function') {
            setIsReady(true);
            return;
        }
        let raf2 = 0;
        const raf1 = requestAnimationFrame(() => {
            raf2 = requestAnimationFrame(() => {
                setIsReady(true);
            });
        });
        return () => {
            cancelAnimationFrame(raf1);
            if (raf2) cancelAnimationFrame(raf2);
        };
    }, []);

    const registerLogEl = React.useCallback((node: HTMLDivElement | null) => {
        logRef.current = node;
        setLogEl((prev) => (prev === node ? prev : node));
    }, []);

    const hasHeader = Boolean(header);
    const hasComposer = Boolean(composer);
    const hasFooter = Boolean(footer);
    const childArray = React.Children.toArray(children);
    const hasChildren = childArray.length > 0;
    const hasComposedParts = childArray.some(
        (child) =>
            React.isValidElement(child) &&
            (child.type === ChatHeader || child.type === ChatContent || child.type === ChatFooter),
    );
    const isFramed = surface === null ? Boolean(hasHeader || hasComposer || hasFooter || hasComposedParts) : Boolean(surface);
    const hasBoundedHeight = Boolean(fullHeight) || (typeof className === 'string' && BOUNDED_HEIGHT_RE.test(className));
    const useFlexShell = isFramed || fullHeight || hasBoundedHeight || hasComposedParts;

    const alignClass = getChatAlignClass(align);
    const gapClass = getChatGapClass(gap);
    const headerVariantClass = getChatHeaderVariantClass(headerVariant, isFramed);
    const composerVariantClass = getChatFooterVariantClass(composerVariant, isFramed);
    const footerVariantClass =
        footerVariant === 'transparent'
            ? 'border-t-0 bg-transparent'
            : footerVariant === 'floating'
              ? isFramed
                  ? 'vibe-chat-footer-floating absolute inset-x-0 bottom-0 z-20 border-t-0 pt-6 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-card via-card/85 to-transparent'
                  : 'vibe-chat-footer-floating absolute inset-x-0 bottom-0 z-20 border-t-0 pt-6 pointer-events-none [&>*]:pointer-events-auto bg-linear-to-t from-background via-background/85 to-transparent'
              : footerVariant === 'glass'
                ? 'border-t border-border/50 bg-background/55 backdrop-blur-md'
                : footerVariant === 'muted'
                  ? 'border-t border-border/75 bg-muted/35'
                  : 'border-t border-border/80 bg-muted/20';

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
        const el = logEl;
        if (!autoScroll || !el) return;
        const onScroll = () => {
            const distanceFromBottom = el.scrollHeight - el.scrollTop - el.clientHeight;
            isNearBottomRef.current = distanceFromBottom <= 120;
        };
        const onMediaLoad = (event: Event) => {
            const tag = (event.target as HTMLElement | null)?.tagName;
            if ((tag === 'IMG' || tag === 'VIDEO') && isNearBottomRef.current) {
                scrollLogToBottom(true);
            }
        };
        el.addEventListener('scroll', onScroll, { passive: true });
        el.addEventListener('load', onMediaLoad, true);
        const onDetailsToggle = () => {
            if (isNearBottomRef.current) scrollLogToBottom(false);
        };
        el.addEventListener('toggle', onDetailsToggle, true);

        let ro: ResizeObserver | null = null;
        if (typeof ResizeObserver !== 'undefined') {
            ro = new ResizeObserver(() => {
                if (isNearBottomRef.current) scrollLogToBottom(false);
            });
            ro.observe(el);
        }

        return () => {
            el.removeEventListener('scroll', onScroll);
            el.removeEventListener('load', onMediaLoad, true);
            el.removeEventListener('toggle', onDetailsToggle, true);
            ro?.disconnect();
        };
    }, [autoScroll, logEl, scrollLogToBottom]);

    const prevLastElRef = React.useRef<Element | null>(null);
    const notifyContentChange = React.useCallback(() => {
        const el = logRef.current;
        const lastEl = el?.lastElementChild ?? null;
        if (!autoScroll || !el || !lastEl) {
            prevLastElRef.current = lastEl;
            return;
        }
        const isInitialOrNewLast = lastEl !== prevLastElRef.current;
        prevLastElRef.current = lastEl;
        if (!isInitialOrNewLast) return;

        const hasOutgoingAddition = Boolean(
            lastEl.classList.contains('vibe-chat-row-end') || lastEl.querySelector?.('.vibe-chat-row-end'),
        );
        if (isNearBottomRef.current || hasOutgoingAddition) {
            scrollLogToBottom(true);
        }
    }, [autoScroll, scrollLogToBottom]);

    React.useEffect(() => {
        if (!hasComposedParts && hasChildren) {
            notifyContentChange();
        } else if (!hasComposedParts && !hasChildren) {
            prevLastElRef.current = null;
        }
    }, [children, hasChildren, hasComposedParts, notifyContentChange]);

    const jumpToMessage = React.useCallback((targetId: string) => {
        if (typeof document === 'undefined' || !targetId) return;
        const escaped =
            typeof CSS !== 'undefined' && typeof CSS.escape === 'function'
                ? CSS.escape(targetId)
                : targetId.replace(/([^a-zA-Z0-9_-])/g, '\\$1');
        const target =
            rootRef.current?.querySelector<HTMLElement>(`#${escaped}`) ??
            document.getElementById(targetId);
        if (!target) return;
        const reduced =
            typeof window !== 'undefined' &&
            typeof window.matchMedia === 'function' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (typeof target.scrollIntoView === 'function') {
            target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
        }
        const bubbleEl = target.querySelector<HTMLElement>('.vibe-chat-bubble') ?? target;
        bubbleEl.classList.add('vibe-chat-reply-highlight');
        setTimeout(() => {
            bubbleEl.classList.remove('vibe-chat-reply-highlight');
        }, 1400);
    }, []);

    const ctxValue = React.useMemo<ChatContextValue>(
        () => ({
            align,
            gap,
            variant,
            size,
            tail,
            surface: isFramed,
            headerVariant,
            composerVariant,
            footerVariant,
            label,
            emptyTitle,
            emptyDescription,
            autoScroll,
            locale: resolvedLocale,
            registerLogEl,
            notifyContentChange,
            jumpToMessage,
        }),
        [
            align,
            gap,
            variant,
            size,
            tail,
            isFramed,
            headerVariant,
            composerVariant,
            footerVariant,
            label,
            emptyTitle,
            emptyDescription,
            autoScroll,
            resolvedLocale,
            registerLogEl,
            notifyContentChange,
            jumpToMessage,
        ],
    );

    React.useEffect(() => {
        const root = rootRef.current;
        if (!root) return;

        const syncFloatingInsets = () => {
            const directChildren = Array.from(root.children);
            const floatHdr = directChildren.find((el): el is HTMLElement =>
                el instanceof HTMLElement && el.classList.contains('vibe-chat-header-floating'),
            );
            const floatFtr = directChildren.find(
                (el): el is HTMLElement =>
                    el instanceof HTMLElement &&
                    (el.classList.contains('vibe-chat-footer-floating') ||
                        el.classList.contains('vibe-chat-composer-floating')),
            );
            if (floatHdr) {
                const topH = floatHdr.offsetHeight || 60;
                root.style.setProperty('--vibe-chat-floating-top', `${Math.ceil(topH + 24)}px`);
            } else {
                root.style.removeProperty('--vibe-chat-floating-top');
            }
            if (floatFtr) {
                const botH = floatFtr.offsetHeight || 156;
                root.style.setProperty('--vibe-chat-floating-bottom', `${Math.ceil(botH + 12)}px`);
            } else {
                root.style.removeProperty('--vibe-chat-floating-bottom');
            }
        };

        syncFloatingInsets();

        const tracked = Array.from(root.children).filter(
            (el): el is HTMLElement =>
                el instanceof HTMLElement &&
                (el.classList.contains('vibe-chat-header') ||
                    el.classList.contains('vibe-chat-footer') ||
                    el.classList.contains('vibe-chat-composer')),
        );

        let ro: ResizeObserver | null = null;
        if (typeof ResizeObserver !== 'undefined') {
            ro = new ResizeObserver(() => syncFloatingInsets());
            tracked.forEach((el) => ro?.observe(el));
        }

        let mo: MutationObserver | null = null;
        if (typeof MutationObserver !== 'undefined') {
            mo = new MutationObserver(() => syncFloatingInsets());
            tracked.forEach((el) => mo?.observe(el, { attributes: true, attributeFilter: ['class'] }));
        }

        return () => {
            ro?.disconnect();
            mo?.disconnect();
        };
    }, [headerVariant, composerVariant, footerVariant, children]);

    const blockingEntriesRef = React.useRef<Map<string, { message: string; element: HTMLElement | null }>>(new Map());
    const [blockingState, setBlockingState] = React.useState<{ isLocked: boolean; lockMessage: string }>({
        isLocked: false,
        lockMessage: '',
    });

    const syncBlockingState = React.useCallback(() => {
        const first = blockingEntriesRef.current.values().next().value as { message: string } | undefined;
        const nextLocked = blockingEntriesRef.current.size > 0;
        const nextMsg = first?.message || '';
        setBlockingState((prev) =>
            prev.isLocked === nextLocked && prev.lockMessage === nextMsg
                ? prev
                : { isLocked: nextLocked, lockMessage: nextMsg },
        );
    }, []);

    const registerBlocking = React.useCallback(
        (confirmId: string, message: string, element: HTMLElement | null) => {
            const existing = blockingEntriesRef.current.get(confirmId);
            if (existing && existing.message === message && existing.element === element) return;
            blockingEntriesRef.current.set(confirmId, { message, element });
            syncBlockingState();
        },
        [syncBlockingState],
    );

    const unregisterBlocking = React.useCallback(
        (confirmId: string) => {
            if (!blockingEntriesRef.current.has(confirmId)) return;
            blockingEntriesRef.current.delete(confirmId);
            syncBlockingState();
        },
        [syncBlockingState],
    );

    const jumpToBlocking = React.useCallback(() => {
        const first = blockingEntriesRef.current.entries().next().value as
            | [string, { message: string; element: HTMLElement | null }]
            | undefined;
        if (!first) return;
        const target = first[1].element ?? document.getElementById(first[0]);
        if (!target) return;
        const reduced =
            typeof window !== 'undefined' &&
            typeof window.matchMedia === 'function' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (typeof target.scrollIntoView === 'function') {
            target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
        }
        const focusable = target.querySelector<HTMLElement>(
            'button:not([disabled]), input:not([disabled]), textarea:not([disabled]), summary',
        );
        if (focusable) {
            focusable.focus({ preventScroll: true });
        } else {
            if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
            target.focus({ preventScroll: true });
        }
    }, []);

    const notifyConfirmResize = React.useCallback(() => {
        if (autoScroll && isNearBottomRef.current) {
            scrollLogToBottom(false);
        }
    }, [autoScroll, scrollLogToBottom]);

    const blockingCtxValue = React.useMemo<ChatBlockingContextValue>(
        () => ({
            isLocked: blockingState.isLocked,
            lockMessage: blockingState.lockMessage,
            locale: resolvedLocale,
            registerBlocking,
            unregisterBlocking,
            jumpToBlocking,
            notifyConfirmResize,
        }),
        [
            blockingState.isLocked,
            blockingState.lockMessage,
            resolvedLocale,
            registerBlocking,
            unregisterBlocking,
            jumpToBlocking,
            notifyConfirmResize,
        ],
    );

    const setRefs = React.useCallback(
        (node: HTMLDivElement | null) => {
            rootRef.current = node;
            if (typeof ref === 'function') {
                ref(node);
            } else if (ref) {
                ref.current = node;
            }
        },
        [ref],
    );

    return (
        <ChatContext.Provider value={ctxValue}>
            <ChatBlockingContext.Provider value={blockingCtxValue}>
                <div
                ref={setRefs}
                id={chatId}
                className={cn(
                    'vibe-chat relative w-full',
                    isReady && 'vibe-chat-ready',
                    useFlexShell && 'flex flex-col',
                    fullHeight && 'vibe-chat-full-height h-full min-h-0',
                    hasBoundedHeight && !fullHeight && 'vibe-chat-bounded min-h-0',
                    isFramed &&
                        'vibe-chat-surface border border-border bg-card text-card-foreground shadow-2xs overflow-visible',
                    className,
                )}
                {...props}
            >
                {hasHeader ? (
                    <div
                        className={cn(
                            'vibe-chat-header shrink-0 flex items-center justify-between gap-3',
                            headerVariant === 'floating'
                                ? 'px-3.5 py-2.5'
                                : cn('px-4 py-3', isFramed && 'rounded-t-[inherit]'),
                            headerVariantClass,
                        )}
                    >
                        {header}
                    </div>
                ) : null}

                {hasComposedParts ? (
                    children
                ) : (
                    <div
                        ref={registerLogEl}
                        role="log"
                        aria-live="polite"
                        aria-relevant="additions text"
                        aria-label={label ?? i18n.thread_label}
                        className={cn(
                            'vibe-chat-log flex flex-col',
                            alignClass,
                            gapClass,
                            useFlexShell && 'flex-1 min-h-0',
                            isFramed
                                ? cn(
                                      'p-4 overflow-y-auto overflow-x-hidden scrollbar',
                                      !hasHeader && 'rounded-t-[inherit]',
                                      !hasComposer && !hasFooter && 'rounded-b-[inherit]',
                                  )
                                : useFlexShell
                                  ? 'overflow-y-auto overflow-x-hidden scrollbar'
                                  : undefined,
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
                )}

                {hasComposer ? (
                    <div
                        className={cn(
                            'vibe-chat-composer z-20 shrink-0 p-3 sm:p-4',
                            composerVariant === 'floating'
                                ? 'vibe-chat-composer-floating absolute inset-x-0 bottom-0'
                                : 'relative',
                            composerVariantClass,
                            isFramed && !hasFooter && 'rounded-b-[inherit]',
                        )}
                    >
                        {composer}
                    </div>
                ) : null}

                {hasFooter ? (
                    <div
                        className={cn(
                            'vibe-chat-footer shrink-0 px-4 py-2.5 text-xs text-muted-foreground',
                            footerVariantClass,
                            isFramed && 'rounded-b-[inherit]',
                        )}
                    >
                        {footer}
                    </div>
                ) : null}
            </div>
            </ChatBlockingContext.Provider>
        </ChatContext.Provider>
    );
});
Chat.displayName = 'Chat';

export interface ChatHeaderProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Visual style of header bar. Defaults to parent Chat headerVariant or 'default'. */
    variant?: ChatSurfaceVariant;
}

/**
 * Top bar inside composed Chat shell (equivalent to Blade <vibe:chat.header>).
 */
export const ChatHeader = React.forwardRef<HTMLDivElement, ChatHeaderProps>(function ChatHeader(
    { variant, className, children, ...props },
    ref,
) {
    const ctx = React.useContext(ChatContext);
    const resolvedVariant = variant ?? ctx?.headerVariant ?? 'default';

    return (
        <div
            ref={ref}
            className={cn(
                'vibe-chat-header shrink-0 flex items-center justify-between gap-3',
                resolvedVariant === 'floating' ? 'px-3.5 py-2.5' : 'px-4 py-3 first:rounded-t-[inherit]',
                getChatHeaderVariantClass(resolvedVariant, ctx?.surface !== false),
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
});
ChatHeader.displayName = 'ChatHeader';

export interface ChatContentProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Alignment mode overriding parent Chat align. */
    align?: ChatAlign;
    /** Vertical gap between rows overriding parent Chat gap. */
    gap?: ChatGap;
    /** Accessible ARIA label for the conversation log. */
    label?: string;
    /** Empty state heading when no messages exist. */
    emptyTitle?: string;
    /** Empty state subtitle when no messages exist. */
    emptyDescription?: string;
    /** Custom empty state element. */
    emptyState?: React.ReactNode;
    /** Override UI locale ('en' | 'id'). */
    locale?: 'en' | 'id' | string;
}

/**
 * Scrollable conversation log inside composed Chat shell (equivalent to Blade <vibe:chat.content>).
 */
export const ChatContent = React.forwardRef<HTMLDivElement, ChatContentProps>(function ChatContent(
    {
        align,
        gap,
        label,
        emptyTitle,
        emptyDescription,
        emptyState,
        locale,
        className,
        children,
        ...props
    },
    ref,
) {
    const ctx = React.useContext(ChatContext);
    const resolvedLocale = useResolvedLocale(locale, ctx?.locale);
    const i18n = resolveChatI18n(resolvedLocale);
    const resolvedAlign = align ?? ctx?.align ?? 'split';
    const resolvedGap = gap ?? ctx?.gap ?? 'md';
    const paddingClass = ctx?.surface === false ? 'p-0' : 'p-4';

    const hasChildren = React.Children.count(children) > 0;
    const registerLogEl = ctx?.registerLogEl;
    const notifyContentChange = ctx?.notifyContentChange;

    const setMergedRef = React.useCallback(
        (node: HTMLDivElement | null) => {
            registerLogEl?.(node);
            if (typeof ref === 'function') {
                ref(node);
            } else if (ref) {
                ref.current = node;
            }
        },
        [ref, registerLogEl],
    );

    React.useEffect(() => {
        if (hasChildren) {
            notifyContentChange?.();
        }
    }, [children, hasChildren, notifyContentChange]);

    const childContent = hasChildren ? (
        children
    ) : emptyState ? (
        emptyState
    ) : (
        <Empty
            variant="dashed"
            size="sm"
            title={emptyTitle ?? ctx?.emptyTitle ?? i18n.empty_title}
            description={emptyDescription ?? ctx?.emptyDescription ?? i18n.empty_desc}
        />
    );

    const wrappedChildren =
        ctx && align !== undefined && align !== ctx.align ? (
            <ChatContext.Provider value={{ ...ctx, align: resolvedAlign }}>{childContent}</ChatContext.Provider>
        ) : (
            childContent
        );

    return (
        <div
            ref={setMergedRef}
            role="log"
            aria-live="polite"
            aria-relevant="additions text"
            aria-label={label ?? ctx?.label ?? i18n.thread_label}
            className={cn(
                'vibe-chat-content vibe-chat-log flex-1 min-h-0 flex flex-col overflow-y-auto overflow-x-hidden scrollbar first:rounded-t-[inherit] last:rounded-b-[inherit]',
                getChatAlignClass(resolvedAlign),
                getChatGapClass(resolvedGap),
                paddingClass,
                className,
            )}
            {...props}
        >
            {wrappedChildren}
        </div>
    );
});
ChatContent.displayName = 'ChatContent';

export interface ChatFooterProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Visual style of composer/footer dock. Defaults to parent footerVariant / composerVariant or 'default'. */
    variant?: ChatComposerVariant;
}

/**
 * Bottom composer/note dock inside composed Chat shell (equivalent to Blade <vibe:chat.footer>).
 */
export const ChatFooter = React.forwardRef<HTMLDivElement, ChatFooterProps>(function ChatFooter(
    { variant, className, children, ...props },
    ref,
) {
    const ctx = React.useContext(ChatContext);
    const resolvedVariant = variant ?? ctx?.footerVariant ?? ctx?.composerVariant ?? 'default';

    return (
        <div
            ref={ref}
            className={cn(
                'vibe-chat-footer z-20 shrink-0 px-3 py-3 sm:px-4 flex flex-col gap-2 last:rounded-b-[inherit]',
                resolvedVariant === 'floating'
                    ? 'vibe-chat-footer-floating absolute inset-x-0 bottom-0'
                    : 'relative',
                getChatFooterVariantClass(resolvedVariant, ctx?.surface !== false),
                className,
            )}
            {...props}
        >
            {children}
        </div>
    );
});
ChatFooter.displayName = 'ChatFooter';

export interface ChatBubbleProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title' | 'onCopy'> {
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
    /** Optional specific error text displayed next to Retry when status === 'error'. */
    errorMessage?: string;
    /** Show visible label beside status icon (false keeps sr-only text). */
    showStatusLabel?: boolean;
    /** Enable XSS-safe rich text formatting (**bold**, *italic*, `code`, lists, safe links). */
    rich?: boolean;
    /** Keep outer leading/trailing whitespace instead of trimming. */
    preserveWhitespace?: boolean;
    /** Quoted reply reference. */
    reply?: ChatReply | null;
    /** Visual layout for quoted reply ('inset' | 'above' | 'minimal'). */
    replyStyle?: ChatReplyStyle;
    /** Custom reply banner content replacing default reply prop UI. */
    replySlot?: React.ReactNode;
    /** Callback fired when clicking a quoted reply with `id`/`targetId`. */
    onReplyClick?: (targetId: string, reply: ChatReply) => void;
    /** Media / file attachments rendered as uniform size-16 tiles. */
    attachments?: ChatAttachment[];
    /** Enable click-to-zoom ImageLightbox on image attachment tiles. */
    lightbox?: boolean;
    /** Custom attachment content replacing default attachments array rendering. */
    attachmentsSlot?: React.ReactNode;
    /** Full-width extra content area (product cards, MCP chips, tables) below the bubble. */
    extras?: React.ReactNode;
    /** Interactive reaction pills rendered beneath the bubble. */
    reactions?: ChatReaction[];
    /** Show built-in Copy icon button. */
    copyable?: boolean;
    /** Show built-in Edit icon button. */
    editable?: boolean;
    /** Show built-in Delete icon button. */
    deletable?: boolean;
    /** Declarative utility action items rendered in toolbar/dropdown/split/below layouts. */
    actionButtons?: ChatActionItem[];
    /** Layout style for bubble utility actions ('toolbar' | 'dropdown' | 'split' | 'below'). */
    actionsLayout?: ChatActionsLayout;
    /** Visibility mode for utility actions ('hover' | 'always'). */
    actionsVisibility?: ChatActionsVisibility;
    /** Dynamic CTA / AI confirmation buttons rendered inside or below bubble. */
    buttons?: ChatActionItem[];
    /** Custom JSX buttons bar alongside or instead of `buttons`. */
    buttonsSlot?: React.ReactNode;
    /** Placement for dynamic `buttons` bar ('below' | 'inside'). */
    buttonsPlacement?: 'below' | 'inside';
    /** Callback fired when copy button is clicked. */
    onCopy?: (text: string) => void;
    /** Callback fired when edit button is clicked. */
    onEdit?: (id: string | undefined, text: string) => void;
    /** Callback fired when delete button is clicked. */
    onDelete?: (id: string | undefined, text: string) => void;
    /** Callback fired when any custom actionButton or dynamic button item is clicked. */
    onAction?: (action: string, payload: unknown, item: ChatActionItem) => void;
    /** Callback fired when a reaction pill is toggled. */
    onReactionClick?: (emoji: string, nextActive: boolean, nextCount: number) => void;
    /** Callback fired when the Retry button is clicked on error status. */
    onRetry?: () => void;
    /** Custom metadata header replacing name/role/time row. */
    header?: React.ReactNode;
    /** Custom footer rendered beside persistent status / Retry indicators. */
    footer?: React.ReactNode;
    /** Custom action controls placed alongside built-in actions. */
    actions?: React.ReactNode;
    /** Override UI locale ('en' | 'id'). */
    locale?: 'en' | 'id' | string;
    /** Extra classes applied to the outer row wrapper element (.vibe-chat-row). */
    wrapperClassName?: string;
}

const ReplyArrowIcon = ({ className = 'size-3 shrink-0 opacity-70' }: { className?: string }) => (
    <svg
        className={className}
        aria-hidden="true"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        strokeWidth={2}
        strokeLinecap="round"
        strokeLinejoin="round"
    >
        <polyline points="9 17 4 12 9 7" />
        <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
    </svg>
);

/**
 * Individual message bubble supporting avatars, grouped stacks, redesigned replies,
 * size-16 attachments, extras, persistent status, action layouts, and dynamic AI buttons.
 */
export const ChatBubble = React.forwardRef<HTMLDivElement, ChatBubbleProps>(function ChatBubble(
    {
        id,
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
        errorMessage,
        showStatusLabel = true,
        rich = false,
        preserveWhitespace = false,
        reply = null,
        replyStyle = 'inset',
        replySlot,
        onReplyClick,
        attachments = EMPTY_ATTACHMENTS,
        lightbox = true,
        attachmentsSlot,
        extras,
        reactions = EMPTY_REACTIONS,
        copyable = false,
        editable = false,
        deletable = false,
        actionButtons = EMPTY_ACTION_ITEMS,
        actionsLayout = 'toolbar',
        actionsVisibility = 'hover',
        buttons = EMPTY_ACTION_ITEMS,
        buttonsSlot,
        buttonsPlacement = 'below',
        onCopy,
        onEdit,
        onDelete,
        onAction,
        onReactionClick,
        onRetry,
        header,
        footer,
        actions,
        locale,
        className,
        wrapperClassName,
        children,
        ...props
    },
    ref,
) {
    const chatCtx = React.useContext(ChatContext);
    const toast = useOptionalVibeToast();
    const resolvedLocale = useResolvedLocale(locale, chatCtx?.locale);
    const i18n = resolveChatI18n(resolvedLocale);

    const normalizedPosition = normalizePosition(position);
    const rowPositionClass = normalizedPosition === 'end' ? 'vibe-chat-row-end' : 'vibe-chat-row-start';
    const dropdownAlign = normalizedPosition === 'end' ? 'bottom-right' : 'bottom-left';

    const requestedVariant = variant ?? chatCtx?.variant ?? 'auto';
    const splitClasses = React.useMemo(() => splitChatBubbleClasses(className), [className]);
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
    const effectiveAlign = chatCtx?.align ?? 'split';
    const radiusClasses =
        resolvedVariant === 'minimal'
            ? ''
            : resolvedTail
              ? effectiveAlign === 'right' || (effectiveAlign !== 'left' && normalizedPosition === 'end')
                  ? 'rounded-2xl rounded-tr-xs'
                  : 'rounded-2xl rounded-tl-xs'
              : 'rounded-2xl';

    const avatarCfg = React.useMemo(() => resolveAvatarConfig(avatar, name), [avatar, name]);
    const hasCustomAvatar = Boolean(avatarSlot);
    const shouldRenderAvatar =
        !grouped &&
        (hasCustomAvatar || showAvatar) &&
        Boolean(hasCustomAvatar || avatarCfg.src || avatarCfg.name || avatarCfg.initials);

    const [copied, setCopied] = React.useState(false);
    const [lightboxAtt, setLightboxAtt] = React.useState<{
        src: string;
        name: string;
        size?: string;
    } | null>(null);

    const [localReactions, setLocalReactions] = React.useState<ChatReaction[]>(reactions);
    React.useEffect(() => {
        setLocalReactions(reactions);
    }, [reactions]);

    const plainText = React.useMemo(() => extractPlainText(children).trim(), [children]);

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

    const handleCopy = () => {
        if (typeof navigator !== 'undefined' && navigator.clipboard?.writeText) {
            navigator.clipboard.writeText(plainText).catch(() => {});
        }
        setCopied(true);
        setTimeout(() => setCopied(false), 1600);
        toast?.success(i18n.copied_toast);
        onCopy?.(plainText);
    };

    const triggerCustomAction = (item: ChatActionItem) => {
        const actionKey = item.action ?? slugifyAction(item.label ?? item.title);
        item.onClick?.(item);
        onAction?.(actionKey, item.payload ?? null, item);
    };

    const editedLabel = typeof edited === 'string' && edited !== '' ? edited : i18n.edited;
    const statusLabel = status ? (i18n.status[status] ?? status) : null;
    const resolvedErrorText =
        status === 'error' && errorMessage && errorMessage.trim() !== ''
            ? errorMessage.trim()
            : statusLabel;

    const hasImageAttachments = React.useMemo(
        () => attachments.some((att) => isImageAttachment(att)),
        [attachments],
    );

    const hasBuiltInFooter = Boolean((grouped && time) || edited || status);
    const hasFooterRow = Boolean(footer || hasBuiltInFooter);

    const hasReply = Boolean(
        replySlot ||
            (reply && (reply.author || reply.text || reply.image || reply.thumb || reply.attachment)),
    );

    const renderReplyBlock = () => {
        if (!hasReply) return null;
        const cfg = reply ?? {};
        const rAuthor = (cfg.author ?? '').trim();
        const rText = (cfg.text ?? '').trim();
        const rTime = (cfg.time ?? '').trim();
        const rImage = (cfg.image ?? cfg.thumb ?? '').trim();
        const rAttachment = (cfg.attachment ?? '').trim();
        const rTargetId = (cfg.id ?? cfg.targetId ?? '').trim();
        const rHref = (cfg.href ?? '').trim();
        const isInteractive = Boolean(rHref || rTargetId);

        const handleJump = () => {
            if (!rTargetId) return;
            if (onReplyClick) {
                onReplyClick(rTargetId, cfg);
            } else {
                chatCtx?.jumpToMessage?.(rTargetId);
            }
        };

        if (replyStyle === 'above') {
            const replyingLabel = rAuthor ? i18n.reply_to.replace(':author', rAuthor) : '';
            const cardCls = cn(
                'vibe-chat-reply vibe-chat-reply-above rounded-2xl px-3 py-1.5 text-xs bg-muted/65 border border-border/60 text-muted-foreground flex items-center gap-2 max-w-full',
                isInteractive && 'hover:bg-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
            );
            const inner = (
                <>
                    {rImage ? (
                        <img
                            src={rImage}
                            alt={rAuthor || 'Reply'}
                            loading="lazy"
                            className="size-7 rounded-md object-cover shrink-0 ring-1 ring-border/40"
                        />
                    ) : null}
                    {replySlot ?? <span className="truncate">{rText || rAttachment}</span>}
                </>
            );
            return (
                <div
                    className={cn(
                        'vibe-chat-reply-above-wrap flex flex-col gap-1 max-w-full',
                        normalizedPosition === 'end' ? 'items-end' : 'items-start',
                    )}
                >
                    {replyingLabel ? (
                        <div className="inline-flex items-center gap-1 px-1 text-[11px] text-muted-foreground">
                            <ReplyArrowIcon className="size-3 shrink-0 opacity-75" />
                            <span className="truncate">{replyingLabel}</span>
                            {rTime ? <span className="opacity-70 tabular-nums">• {rTime}</span> : null}
                        </div>
                    ) : null}
                    {rHref && isSafeHref(rHref) ? (
                        <a href={rHref} className={cardCls}>
                            {inner}
                        </a>
                    ) : rTargetId ? (
                        <button type="button" onClick={handleJump} className={cn(cardCls, 'text-left')}>
                            {inner}
                        </button>
                    ) : (
                        <div className={cardCls}>{inner}</div>
                    )}
                </div>
            );
        }

        if (replyStyle === 'minimal') {
            const cls = cn(
                'vibe-chat-reply vibe-chat-reply-minimal mb-1.5 flex items-center gap-1.5 text-[11px] opacity-80 min-w-0',
                isInteractive && 'hover:opacity-100 transition-opacity cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded',
            );
            const inner = replySlot ?? (
                <>
                    <ReplyArrowIcon className="size-3 shrink-0 opacity-75" />
                    {rAuthor ? <span className="font-semibold shrink-0">{rAuthor}</span> : null}
                    {rText ? <span className="truncate opacity-85">{rText}</span> : null}
                </>
            );
            if (rHref && isSafeHref(rHref)) {
                return (
                    <a href={rHref} className={cls}>
                        {inner}
                    </a>
                );
            }
            if (rTargetId) {
                return (
                    <button type="button" onClick={handleJump} className={cn(cls, 'w-full text-left')}>
                        {inner}
                    </button>
                );
            }
            return <div className={cls}>{inner}</div>;
        }

        const insetTone = isPrimarySurface
            ? cn(
                  'bg-primary-foreground/8 ring-1 ring-inset ring-primary-foreground/15 text-primary-foreground',
                  isInteractive && 'hover:bg-primary-foreground/14',
              )
            : cn(
                  'bg-background/75 dark:bg-background/45 ring-1 ring-inset ring-border/75 text-foreground',
                  isInteractive && 'hover:bg-background/95',
              );
        const accentTone = isPrimarySurface ? 'bg-primary-foreground/65' : 'bg-primary';
        const insetCls = cn(
            'vibe-chat-reply vibe-chat-reply-inset mb-2 rounded-xl px-2.5 py-2 flex items-stretch gap-2.5 text-xs transition-colors',
            insetTone,
            isInteractive && 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
        );
        const insetInner = (
            <>
                <span aria-hidden="true" className={cn('w-0.75 rounded-full shrink-0', accentTone)} />
                <div className="min-w-0 flex-1 space-y-0.5">
                    {replySlot ?? (
                        <>
                            {rAuthor || rTime ? (
                                <div className="flex items-center gap-1.5 min-w-0">
                                    <ReplyArrowIcon />
                                    {rAuthor ? (
                                        <span className="font-semibold text-[11px] leading-tight truncate">
                                            {rAuthor}
                                        </span>
                                    ) : null}
                                    {rTime ? (
                                        <span className="text-[10px] opacity-60 tabular-nums shrink-0">{rTime}</span>
                                    ) : null}
                                </div>
                            ) : null}
                            {rText ? (
                                <p className="text-[11.5px] leading-snug opacity-80 line-clamp-2 wrap-break-word">
                                    {rText}
                                </p>
                            ) : null}
                            {rAttachment ? (
                                <span className="inline-flex items-center gap-1 text-[10px] opacity-75">
                                    <svg
                                        className="size-2.5 shrink-0"
                                        aria-hidden="true"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                    >
                                        <path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                    </svg>
                                    <span className="truncate">{rAttachment}</span>
                                </span>
                            ) : null}
                        </>
                    )}
                </div>
                {!replySlot && rImage ? (
                    <img
                        src={rImage}
                        alt={rAuthor || 'Reply thumbnail'}
                        loading="lazy"
                        className="size-9 rounded-lg object-cover shrink-0 ring-1 ring-border/40"
                    />
                ) : null}
            </>
        );

        if (!replySlot && rHref && isSafeHref(rHref)) {
            return (
                <a href={rHref} className={insetCls}>
                    {insetInner}
                </a>
            );
        }
        if (!replySlot && rTargetId) {
            return (
                <button type="button" onClick={handleJump} className={cn(insetCls, 'text-left w-full cursor-pointer')}>
                    {insetInner}
                </button>
            );
        }
        return <div className={insetCls}>{insetInner}</div>;
    };

    const validActionButtons = React.useMemo(
        () => actionButtons.filter((b) => Boolean(b.label || b.title || b.icon)),
        [actionButtons],
    );
    const inlineActionButtons = React.useMemo(
        () => validActionButtons.filter((b) => !b.inMenu && b.placement !== 'menu'),
        [validActionButtons],
    );
    const menuActionButtons = React.useMemo(
        () => validActionButtons.filter((b) => b.inMenu || b.placement === 'menu'),
        [validActionButtons],
    );
    const hasAnyUtilityActions = Boolean(
        copyable || editable || deletable || validActionButtons.length > 0 || actions,
    );
    const visibilityClass =
        actionsVisibility === 'always'
            ? 'opacity-100'
            : 'opacity-0 group-hover/chatrow:opacity-100 focus-within:opacity-100';

    const renderUtilityDropdownItems = (items: ChatActionItem[]) => {
        const hasAnyIcon = items.some((it) => Boolean(it.icon || it.href));
        return items.map((mBtn, idx) => {
            if (mBtn.separator) {
                return <DropdownSeparator key={`sep-${idx}`} />;
            }
            const mLabel = mBtn.label ?? mBtn.title ?? 'Action';
            const mIcon = mBtn.icon ?? (mBtn.href ? 'external' : undefined);
            const isDestructive = mBtn.variant === 'destructive' || mBtn.variant === 'danger';
            return (
                <DropdownItem
                    key={`${mLabel}-${idx}`}
                    href={mBtn.href}
                    target={mBtn.target}
                    variant={isDestructive ? 'destructive' : 'default'}
                    className="gap-2 text-xs"
                    icon={
                        hasAnyIcon ? (
                            <span className="inline-flex size-3.5 items-center justify-center shrink-0">
                                {renderChatIcon(mIcon)}
                            </span>
                        ) : undefined
                    }
                    onClick={
                        mBtn.href
                            ? undefined
                            : (e) => {
                                  e.stopPropagation();
                                  triggerCustomAction(mBtn);
                              }
                    }
                >
                    {mLabel}
                </DropdownItem>
            );
        });
    };

    const renderActionsBlock = () => {
        if (!hasAnyUtilityActions) return null;
        const hasMenuContent =
            actionsLayout === 'dropdown'
                ? Boolean(copyable || editable || deletable || validActionButtons.length > 0)
                : actionsLayout === 'split'
                  ? Boolean(editable || deletable || validActionButtons.length > 0)
                  : actionsLayout === 'below'
                    ? Boolean(
                          menuActionButtons.length > 0 ||
                              (deletable && (copyable || editable || inlineActionButtons.length > 0)),
                      )
                    : menuActionButtons.length > 0;

        const wrapCapsule = actionsLayout === 'toolbar' || actionsLayout === 'split';
        const hasCapsuleChildren = Boolean(
            copyable ||
                editable ||
                deletable ||
                (actionsLayout === 'toolbar' && inlineActionButtons.length > 0) ||
                hasMenuContent,
        );
        const includeCopyInMenu = actionsLayout === 'dropdown' && Boolean(copyable);
        const includeEditInMenu =
            (actionsLayout === 'dropdown' || actionsLayout === 'split') && Boolean(editable);
        const includeDeleteInMenu =
            (actionsLayout === 'dropdown' || actionsLayout === 'split' || actionsLayout === 'below') &&
            Boolean(deletable);
        const menuList =
            actionsLayout === 'dropdown' || actionsLayout === 'split'
                ? validActionButtons
                : menuActionButtons;

        const controls = (
            <>
                {actionsLayout !== 'dropdown' ? (
                    <>
                        {copyable ? (
                            <button
                                type="button"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    handleCopy();
                                }}
                                aria-label={i18n.copy_action}
                                title={i18n.copy_action}
                                className="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                {copied ? (
                                    <span className="inline-flex text-success">{renderChatIcon('check')}</span>
                                ) : (
                                    renderChatIcon('copy')
                                )}
                            </button>
                        ) : null}

                        {editable && actionsLayout !== 'split' ? (
                            <button
                                type="button"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    onEdit?.(id, plainText);
                                }}
                                aria-label={i18n.edit_action}
                                title={i18n.edit_action}
                                className="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                {renderChatIcon('edit')}
                            </button>
                        ) : null}

                        {deletable && (actionsLayout === 'toolbar' || (actionsLayout === 'below' && !hasMenuContent)) ? (
                            <button
                                type="button"
                                onClick={(e) => {
                                    e.stopPropagation();
                                    onDelete?.(id, plainText);
                                }}
                                aria-label={i18n.delete_action}
                                title={i18n.delete_action}
                                className="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                {renderChatIcon('trash')}
                            </button>
                        ) : null}

                        {actionsLayout !== 'split' && inlineActionButtons.length > 0 ? (
                            <>
                                {actionsLayout === 'toolbar' && (copyable || editable || deletable) ? (
                                    <span aria-hidden="true" className="w-px h-3.5 bg-border/70 mx-0.5 shrink-0" />
                                ) : null}
                                {inlineActionButtons.map((btn, idx) => {
                                    const btnLabel = btn.label ?? btn.title ?? 'Action';
                                    const btnTitle = btn.title ?? btnLabel;
                                    const isPillBtn = btn.type === 'pill';
                                    const isIconBtn = btn.type === 'icon';
                                    const btnCls = cn(
                                        'inline-flex items-center justify-center gap-1 text-[11px] font-medium transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring whitespace-nowrap',
                                        isIconBtn ? 'size-7 px-0' : 'h-7 px-2',
                                        isPillBtn ? 'rounded-full' : 'rounded-lg',
                                        btn.variant === 'destructive' || btn.variant === 'danger'
                                            ? 'text-destructive hover:bg-destructive/10'
                                            : btn.variant === 'primary'
                                              ? 'bg-primary text-primary-foreground hover:bg-primary/90 shadow-2xs'
                                              : btn.variant === 'success'
                                                ? 'text-success hover:bg-success/10'
                                                : btn.variant === 'warning'
                                                  ? 'text-warning hover:bg-warning/10'
                                                  : 'text-muted-foreground hover:text-foreground hover:bg-muted/80',
                                    );

                                    if (btn.type === 'dropdown' && btn.items?.length) {
                                        return (
                                            <Dropdown key={`${btnLabel}-${idx}`} className="w-auto">
                                                <DropdownTrigger asChild>
                                                    <button
                                                        type="button"
                                                        title={btnTitle}
                                                        aria-label={btnTitle}
                                                        className={btnCls}
                                                    >
                                                        {renderChatIcon(btn.icon)}
                                                        {!isIconBtn ? <span>{btnLabel}</span> : null}
                                                        {renderChatIcon('chevron-down', 'size-3 shrink-0 opacity-70')}
                                                    </button>
                                                </DropdownTrigger>
                                                <DropdownMenu align={dropdownAlign} width="48">
                                                    {renderUtilityDropdownItems(btn.items)}
                                                </DropdownMenu>
                                            </Dropdown>
                                        );
                                    }

                                    if (btn.href) {
                                        return (
                                            <a
                                                key={`${btnLabel}-${idx}`}
                                                href={btn.href}
                                                target={btn.target}
                                                rel={btn.target === '_blank' ? 'noopener noreferrer' : undefined}
                                                title={btnTitle}
                                                aria-label={btnTitle}
                                                className={btnCls}
                                            >
                                                {renderChatIcon(btn.icon)}
                                                {!isIconBtn ? <span>{btnLabel}</span> : null}
                                            </a>
                                        );
                                    }

                                    return (
                                        <button
                                            key={`${btnLabel}-${idx}`}
                                            type="button"
                                            title={btnTitle}
                                            aria-label={btnTitle}
                                            onClick={(e) => {
                                                e.stopPropagation();
                                                triggerCustomAction(btn);
                                            }}
                                            className={btnCls}
                                        >
                                            {renderChatIcon(btn.icon)}
                                            {!isIconBtn ? <span>{btnLabel}</span> : null}
                                        </button>
                                    );
                                })}
                            </>
                        ) : null}
                    </>
                ) : null}

                {hasMenuContent ? (
                    <Dropdown className="w-auto">
                        <DropdownTrigger asChild>
                            <button
                                type="button"
                                aria-label={i18n.more_actions}
                                title={i18n.more_actions}
                                className="inline-flex items-center justify-center size-7 rounded-lg text-muted-foreground hover:text-foreground hover:bg-muted/80 transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                {renderChatIcon('more')}
                            </button>
                        </DropdownTrigger>
                        <DropdownMenu align={dropdownAlign} width="48">
                            {includeCopyInMenu ? (
                                <DropdownItem
                                    className="gap-2 text-xs"
                                    icon={<span className="inline-flex size-3.5 items-center justify-center text-muted-foreground">{renderChatIcon('copy')}</span>}
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        handleCopy();
                                    }}
                                >
                                    {i18n.copy_action}
                                </DropdownItem>
                            ) : null}
                            {includeEditInMenu ? (
                                <DropdownItem
                                    className="gap-2 text-xs"
                                    icon={<span className="inline-flex size-3.5 items-center justify-center text-muted-foreground">{renderChatIcon('edit')}</span>}
                                    onClick={(e) => {
                                        e.stopPropagation();
                                        onEdit?.(id, plainText);
                                    }}
                                >
                                    {i18n.edit_action}
                                </DropdownItem>
                            ) : null}
                            {renderUtilityDropdownItems(menuList)}
                            {includeDeleteInMenu ? (
                                <>
                                    {(includeCopyInMenu || includeEditInMenu || menuList.length > 0) ? (
                                        <DropdownSeparator />
                                    ) : null}
                                    <DropdownItem
                                        variant="destructive"
                                        className="gap-2 text-xs"
                                        icon={<span className="inline-flex size-3.5 items-center justify-center">{renderChatIcon('trash')}</span>}
                                        onClick={(e) => {
                                            e.stopPropagation();
                                            onDelete?.(id, plainText);
                                        }}
                                    >
                                        {i18n.delete_action}
                                    </DropdownItem>
                                </>
                            ) : null}
                        </DropdownMenu>
                    </Dropdown>
                ) : null}
            </>
        );

        return (
            <div
                role="group"
                aria-label={i18n.actions_label}
                className={cn(
                    'vibe-chat-actions shrink-0 flex flex-wrap items-center gap-1 transition-opacity',
                    actionsLayout === 'below' ? 'vibe-chat-actions-below w-full pt-0.5' : 'pt-0.5',
                    visibilityClass,
                )}
            >
                {wrapCapsule && hasCapsuleChildren ? (
                    <div className="vibe-chat-actions-capsule inline-flex items-center gap-0.5 rounded-xl border border-border/75 bg-card/95 p-0.5 shadow-xs backdrop-blur-xs">
                        {controls}
                    </div>
                ) : (
                    controls
                )}
                {actions}
            </div>
        );
    };

    const validDynamicButtons = React.useMemo(
        () => buttons.filter((b) => Boolean(b.label || b.title || b.icon)),
        [buttons],
    );
    const hasAnyDynamicButtons = validDynamicButtons.length > 0 || Boolean(buttonsSlot);

    const renderDynamicButtons = (placement: 'inside' | 'below') => {
        if (!hasAnyDynamicButtons || buttonsPlacement !== placement) return null;
        return (
            <div
                role="group"
                aria-label={i18n.buttons_label}
                className={cn(
                    'vibe-chat-buttons flex flex-wrap items-center gap-1.5',
                    placement === 'inside'
                        ? cn(
                              'vibe-chat-buttons-inside mt-2.5 pt-2.5 border-t',
                              isPrimarySurface ? 'border-primary-foreground/20' : 'border-border/70',
                          )
                        : 'vibe-chat-buttons-below w-full pt-1',
                )}
            >
                {validDynamicButtons.map((btn, idx) => {
                    const btnLabel = btn.label ?? btn.title ?? '';
                    const btnTitle = btn.title ?? (btnLabel || 'Action');
                    const btnType = btn.type ?? 'button';
                    const btnVariant = normalizeActionVariant(btn.variant);
                    const btnSize: ButtonSize =
                        btnType === 'icon'
                            ? btn.size && String(btn.size).startsWith('icon-')
                                ? btn.size
                                : 'icon-xs'
                            : btn.size ?? 'xs';
                    const btnClass = cn(btnType === 'pill' && 'rounded-full', btn.className);

                    if (btnType === 'dropdown' && btn.items?.length) {
                        const hasAnySubIcon = btn.items.some((s) => Boolean(s.icon));
                        return (
                            <Dropdown key={`${btnTitle}-${idx}`} className="w-auto">
                                <DropdownTrigger asChild>
                                    <Button
                                        type="button"
                                        variant={btnVariant}
                                        size={btnSize}
                                        disabled={btn.disabled}
                                        loading={btn.loading}
                                        title={btnTitle}
                                        aria-label={btnTitle}
                                        className={btnClass}
                                    >
                                        {renderChatIcon(btn.icon)}
                                        {btnLabel !== '' ? <span>{btnLabel}</span> : null}
                                        {renderChatIcon('chevron-down', 'size-3 shrink-0 opacity-75')}
                                    </Button>
                                </DropdownTrigger>
                                <DropdownMenu align={dropdownAlign} width="56">
                                    {btn.items.map((sub, sIdx) => {
                                        if (sub.separator) {
                                            return <DropdownSeparator key={`sub-sep-${sIdx}`} />;
                                        }
                                        const sLabel = sub.label ?? 'Action';
                                        const sDestructive =
                                            sub.variant === 'destructive' || sub.variant === 'danger';
                                        return (
                                            <DropdownItem
                                                key={`${sLabel}-${sIdx}`}
                                                href={sub.href}
                                                target={sub.target}
                                                variant={sDestructive ? 'destructive' : 'default'}
                                                className="gap-2 text-xs"
                                                icon={
                                                    hasAnySubIcon ? (
                                                        <span className="inline-flex size-3.5 items-center justify-center shrink-0">
                                                            {renderChatIcon(sub.icon)}
                                                        </span>
                                                    ) : undefined
                                                }
                                                onClick={
                                                    sub.href
                                                        ? undefined
                                                        : (e) => {
                                                              e.stopPropagation();
                                                              triggerCustomAction(sub);
                                                          }
                                                }
                                            >
                                                {sLabel}
                                            </DropdownItem>
                                        );
                                    })}
                                </DropdownMenu>
                            </Dropdown>
                        );
                    }

                    if (btn.href || btnType === 'link') {
                        return (
                            <Button
                                key={`${btnTitle}-${idx}`}
                                href={btn.href ?? '#'}
                                target={btn.target}
                                variant={btnVariant}
                                size={btnSize}
                                disabled={btn.disabled}
                                title={btnTitle}
                                aria-label={btnTitle}
                                className={btnClass}
                            >
                                {renderChatIcon(btn.icon)}
                                {btnType !== 'icon' && btnLabel !== '' ? <span>{btnLabel}</span> : null}
                            </Button>
                        );
                    }

                    return (
                        <Button
                            key={`${btnTitle}-${idx}`}
                            type="button"
                            variant={btnVariant}
                            size={btnSize}
                            disabled={btn.disabled}
                            loading={btn.loading}
                            title={btnTitle}
                            aria-label={btnTitle}
                            className={btnClass}
                            onClick={(e) => {
                                e.stopPropagation();
                                triggerCustomAction(btn);
                            }}
                        >
                            {renderChatIcon(btn.icon)}
                            {btnType !== 'icon' && btnLabel !== '' ? <span>{btnLabel}</span> : null}
                        </Button>
                    );
                })}
                {buttonsSlot}
            </div>
        );
    };

    const renderedBody = React.useMemo(() => {
        if (children === undefined || children === null || children === false) return null;
        if (rich && typeof children === 'string') {
            return <div className="vibe-chat-text wrap-anywhere vibe-chat-rich">{renderRichText(children)}</div>;
        }
        if (!preserveWhitespace && typeof children === 'string') {
            return <div className="vibe-chat-text wrap-anywhere whitespace-pre-wrap">{children.trim()}</div>;
        }
        return <div className="vibe-chat-text wrap-anywhere whitespace-pre-wrap">{children}</div>;
    }, [children, preserveWhitespace, rich]);

    return (
        <div
            ref={ref}
            id={id}
            className={cn(
                'vibe-chat-row group/chatrow flex items-start gap-2.5 w-full',
                rowPositionClass,
                splitClasses.rowClassName,
                wrapperClassName,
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

            <div className={cn('vibe-chat-col flex flex-col gap-1 min-w-0', splitClasses.colClassName)}>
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

                {replyStyle === 'above' ? renderReplyBlock() : null}

                <div className="vibe-chat-bubble-row flex items-start gap-1.5 max-w-full">
                    <div
                        className={cn(
                            'vibe-chat-bubble relative min-w-0 leading-relaxed transition-colors',
                            radiusClasses,
                            sizeClasses,
                            getBubbleVariantClass(resolvedVariant),
                            tailClass,
                            splitClasses.bubbleClassName,
                        )}
                    >
                        {replyStyle !== 'above' ? renderReplyBlock() : null}

                        {renderedBody}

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
                                                        strokeWidth={1.75}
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

                        {renderDynamicButtons('inside')}
                    </div>

                    {actionsLayout !== 'below' ? renderActionsBlock() : null}
                </div>

                {actionsLayout === 'below' ? renderActionsBlock() : null}
                {renderDynamicButtons('below')}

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

                {extras ? <div className="vibe-chat-extras w-full flex flex-col gap-2 mt-0.5">{extras}</div> : null}

                {hasFooterRow ? (
                    <div className="vibe-chat-status w-full flex flex-wrap items-center gap-x-2 gap-y-1 px-1 text-[11px] text-muted-foreground">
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
                                        className="size-3.5 shrink-0 animate-spin"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        aria-hidden="true"
                                    >
                                        <circle className="opacity-25" cx="12" cy="12" r="10" />
                                        <path d="M12 2a10 10 0 0 1 10 10" />
                                    </svg>
                                ) : null}
                                {status === 'sent' ? (
                                    <svg
                                        className="size-3.5 shrink-0"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                ) : null}
                                {status === 'delivered' || status === 'read' ? (
                                    <svg
                                        className="size-3.5 shrink-0"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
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
                                        className="size-3.5 shrink-0"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="12" r="9.5" />
                                        <line x1="12" y1="7.5" x2="12" y2="12.75" />
                                        <circle cx="12" cy="16.25" r="1.15" fill="currentColor" stroke="none" />
                                    </svg>
                                ) : null}
                                {status === 'error' ? (
                                    <>
                                        <span>{resolvedErrorText}</span>
                                        <button
                                            type="button"
                                            onClick={onRetry}
                                            className="underline underline-offset-2 hover:text-destructive/80 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring rounded"
                                        >
                                            {i18n.retry_send}
                                        </button>
                                    </>
                                ) : showStatusLabel ? (
                                    <span>{statusLabel}</span>
                                ) : (
                                    <span className="sr-only">{statusLabel}</span>
                                )}
                            </span>
                        ) : null}
                        {footer ? (
                            <div className="vibe-chat-footer-custom flex flex-wrap items-center gap-1.5">{footer}</div>
                        ) : null}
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
    /** Extra classes applied to the outer row wrapper element (.vibe-chat-row). */
    wrapperClassName?: string;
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
        wrapperClassName,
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
    const effectiveAlign = chatCtx?.align ?? 'split';
    const radiusClasses = resolvedTail
        ? effectiveAlign === 'right' || (effectiveAlign !== 'left' && normalizedPosition === 'end')
            ? 'rounded-2xl rounded-tr-xs'
            : 'rounded-2xl rounded-tl-xs'
        : 'rounded-2xl';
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
                wrapperClassName,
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
                        radiusClasses,
                        variantClass,
                        resolvedTail && 'vibe-chat-bubble-tail',
                        className,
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

export {
    ChatConfirm,
    type ChatConfirmProps,
    type ChatConfirmType,
    type ChatConfirmStatus,
    type ChatConfirmRisk,
    type ChatConfirmDecision,
    type ChatConfirmOption,
    type ChatConfirmSummaryItem,
    type ChatConfirmEventDetail,
};
