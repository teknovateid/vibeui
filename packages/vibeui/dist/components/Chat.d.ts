import * as React from 'react';
import { type AvatarColor } from './Avatar';
import { type ButtonSize } from './Button';
import { ChatConfirm, type ChatConfirmDecision, type ChatConfirmEventDetail, type ChatConfirmOption, type ChatConfirmProps, type ChatConfirmRisk, type ChatConfirmStatus, type ChatConfirmSummaryItem, type ChatConfirmType } from './ChatConfirm';
export type ChatAlign = 'split' | 'left' | 'right';
export type ChatGap = 'sm' | 'md' | 'lg';
export type ChatSurfaceVariant = 'default' | 'transparent' | 'floating' | 'glass' | 'muted';
export type ChatComposerVariant = 'default' | 'transparent' | 'floating' | 'glass' | 'muted';
export type ChatBubblePosition = 'start' | 'end' | 'left' | 'right' | 'incoming' | 'outgoing';
export type ChatBubbleVariant = 'auto' | 'default' | 'primary' | 'secondary' | 'soft' | 'bordered' | 'minimal' | 'info' | 'success' | 'warning' | 'destructive' | 'danger';
export type ChatBubbleSize = 'sm' | 'md' | 'lg';
export type ChatBubbleStatus = 'sending' | 'sent' | 'delivered' | 'read' | 'error';
export type ChatAvatarSize = 'xs' | 'sm' | 'md';
export type ChatReplyStyle = 'inset' | 'above' | 'minimal';
export type ChatActionsLayout = 'toolbar' | 'dropdown' | 'split' | 'below';
export type ChatActionsVisibility = 'hover' | 'always';
export type ChatButtonType = 'button' | 'pill' | 'icon' | 'dropdown' | 'link';
export type ChatIconName = 'check' | 'x' | 'refresh' | 'sparkles' | 'pin' | 'copy' | 'edit' | 'trash' | 'external' | 'plus' | 'more' | 'chevron-down' | 'thumbs-up' | 'thumbs-down' | 'send' | 'shield' | 'sliders';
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
/**
 * Conversation container orchestrating thread alignment, fullHeight scrolling, auto-scroll, surface framing, and empty state.
 */
export declare const Chat: React.ForwardRefExoticComponent<ChatProps & React.RefAttributes<HTMLDivElement>>;
export interface ChatHeaderProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Visual style of header bar. Defaults to parent Chat headerVariant or 'default'. */
    variant?: ChatSurfaceVariant;
}
/**
 * Top bar inside composed Chat shell (equivalent to Blade <vibe:chat.header>).
 */
export declare const ChatHeader: React.ForwardRefExoticComponent<ChatHeaderProps & React.RefAttributes<HTMLDivElement>>;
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
export declare const ChatContent: React.ForwardRefExoticComponent<ChatContentProps & React.RefAttributes<HTMLDivElement>>;
export interface ChatFooterProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Visual style of composer/footer dock. Defaults to parent footerVariant / composerVariant or 'default'. */
    variant?: ChatComposerVariant;
}
/**
 * Bottom composer/note dock inside composed Chat shell (equivalent to Blade <vibe:chat.footer>).
 */
export declare const ChatFooter: React.ForwardRefExoticComponent<ChatFooterProps & React.RefAttributes<HTMLDivElement>>;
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
/**
 * Individual message bubble supporting avatars, grouped stacks, redesigned replies,
 * size-16 attachments, extras, persistent status, action layouts, and dynamic AI buttons.
 */
export declare const ChatBubble: React.ForwardRefExoticComponent<ChatBubbleProps & React.RefAttributes<HTMLDivElement>>;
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
export declare const ChatTyping: React.ForwardRefExoticComponent<ChatTypingProps & React.RefAttributes<HTMLDivElement>>;
export interface ChatDateProps extends React.HTMLAttributes<HTMLDivElement> {
    /** Centered pill text (e.g. 'Today', 'Yesterday', 'March 18'). */
    label?: React.ReactNode;
}
/**
 * Centered date divider pill separating chronological message groups.
 */
export declare const ChatDate: React.ForwardRefExoticComponent<ChatDateProps & React.RefAttributes<HTMLDivElement>>;
export { ChatConfirm, type ChatConfirmProps, type ChatConfirmType, type ChatConfirmStatus, type ChatConfirmRisk, type ChatConfirmDecision, type ChatConfirmOption, type ChatConfirmSummaryItem, type ChatConfirmEventDetail, };
