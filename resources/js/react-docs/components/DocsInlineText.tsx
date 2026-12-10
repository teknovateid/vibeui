import * as React from 'react';
import { Badge } from '../../react/components/Badge';

const INLINE_BADGE_CLASSES =
    'min-h-5 h-auto py-0.5 font-mono border border-border/60 select-text whitespace-normal [overflow-wrap:anywhere] align-baseline leading-tight';

function decodeCommonEntities(raw: string): string {
    return raw
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#0?39;/g, "'")
        .replace(/&amp;/g, '&');
}

function isSafeHref(href: string): boolean {
    const trimmed = href.trim();
    return (
        trimmed.startsWith('/') ||
        trimmed.startsWith('#') ||
        /^https?:\/\//i.test(trimmed)
    );
}

const TOKEN_REGEX =
    /(<code\b[^>]*>[\s\S]*?<\/code>|<a\b[^>]*\bhref\s*=\s*(?:"([^"]*)"|'([^']*)')[^>]*>([\s\S]*?)<\/a>|<(strong|em|kbd|b|i|small|u|sup|sub)\b[^>]*>([\s\S]*?)<\/\5>|<br\s*\/?>|`([^`\r\n]+)`)/g;

export function InlineCodeBadge({ code }: { code: string }) {
    return (
        <Badge variant="secondary" size="sm" className={INLINE_BADGE_CLASSES}>
            <code>{decodeCommonEntities(code)}</code>
        </Badge>
    );
}

export function DocsInlineText({
    text,
    onNavigate,
}: {
    text?: string | null;
    onNavigate?: (url: string) => void;
}) {
    if (!text) return null;

    const parts: React.ReactNode[] = [];
    let cursor = 0;
    let key = 0;

    TOKEN_REGEX.lastIndex = 0;
    let match: RegExpExecArray | null;

    while ((match = TOKEN_REGEX.exec(text)) !== null) {
        if (match.index > cursor) {
            parts.push(text.slice(cursor, match.index));
        }

        const full = match[0];
        const backtickInner = match[7];

        if (backtickInner !== undefined) {
            parts.push(<InlineCodeBadge key={key++} code={backtickInner} />);
        } else if (/^<br\s*\/?>$/i.test(full)) {
            parts.push(<br key={key++} />);
        } else if (full.startsWith('<code')) {
            const inner = full.replace(/^<code\b[^>]*>/i, '').replace(/<\/code>$/i, '');
            parts.push(
                <code key={key++} className="font-mono text-xs px-1 py-0.5 rounded bg-muted text-foreground">
                    {decodeCommonEntities(inner)}
                </code>,
            );
        } else if (full.startsWith('<a')) {
            const href = match[2] ?? match[3] ?? '';
            const label = match[4] ?? href;
            if (isSafeHref(href)) {
                parts.push(
                    <a
                        key={key++}
                        href={href}
                        onClick={(event) => {
                            if (
                                onNavigate &&
                                href.startsWith('/docs/react') &&
                                !event.metaKey &&
                                !event.ctrlKey &&
                                !event.shiftKey &&
                                !event.altKey
                            ) {
                                event.preventDefault();
                                onNavigate(href);
                            }
                        }}
                        className="font-medium text-primary underline underline-offset-4 hover:text-primary/80"
                    >
                        {label}
                    </a>,
                );
            } else {
                parts.push(label);
            }
        } else {
            const tag = (match[5] ?? '').toLowerCase();
            const inner = match[6] ?? '';
            if (tag === 'strong' || tag === 'b') {
                parts.push(<strong key={key++}>{inner}</strong>);
            } else if (tag === 'em' || tag === 'i') {
                parts.push(<em key={key++}>{inner}</em>);
            } else if (tag === 'kbd') {
                parts.push(
                    <kbd key={key++} className="px-1.5 py-0.5 rounded border border-border bg-muted font-mono text-[11px]">
                        {inner}
                    </kbd>,
                );
            } else if (tag === 'small') {
                parts.push(<small key={key++}>{inner}</small>);
            } else if (tag === 'u') {
                parts.push(<u key={key++}>{inner}</u>);
            } else if (tag === 'sup') {
                parts.push(<sup key={key++}>{inner}</sup>);
            } else if (tag === 'sub') {
                parts.push(<sub key={key++}>{inner}</sub>);
            } else {
                parts.push(full);
            }
        }

        cursor = match.index + full.length;
    }

    if (cursor < text.length) {
        parts.push(text.slice(cursor));
    }

    return <>{parts}</>;
}
