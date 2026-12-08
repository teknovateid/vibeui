import * as React from 'react';
import { cn } from '../lib/cn';

export type HighlightTheme =
    | 'vibe'
    | 'github-dark'
    | 'github-light'
    | 'dracula'
    | 'tokyo-night'
    | 'one-dark'
    | 'monokai'
    | 'nord';

export interface HighlightProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    code: string;
    language?: string;
    title?: React.ReactNode;
    theme?: HighlightTheme;
    lineNumbers?: boolean;
    copyable?: boolean;
    wrap?: boolean;
    maxHeight?: number | string;
    badge?: boolean;
    highlighter?: (code: string, language?: string) => string;
}

export function Highlight({
    code,
    language = 'tsx',
    title,
    theme = 'vibe',
    lineNumbers = false,
    copyable = true,
    wrap = false,
    maxHeight,
    badge = true,
    highlighter,
    className,
    ...props
}: HighlightProps) {
    const codeRef = React.useRef<HTMLElement | null>(null);
    const [copied, setCopied] = React.useState(false);

    const normalized = React.useMemo(() => code.replace(/\r\n?/g, '\n').trimEnd(), [code]);
    const lines = React.useMemo(() => normalized.split('\n'), [normalized]);

    React.useEffect(() => {
        const el = codeRef.current;
        if (!el) return;
        if (highlighter) {
            el.innerHTML = highlighter(normalized, language);
            return;
        }
        const winHljs = (
            window as unknown as {
                hljs?: { highlight?: (code: string, opts: { language: string }) => { value: string }; highlightElement?: (node: HTMLElement) => void };
            }
        ).hljs;
        if (winHljs?.highlight && language) {
            try {
                el.innerHTML = winHljs.highlight(normalized, { language }).value;
                return;
            } catch {
                // Fallback to unhighlighted text if language grammar isn't registered
            }
        }
        el.textContent = normalized;
    }, [highlighter, language, normalized]);

    const handleCopy = () => {
        if (!normalized || typeof navigator === 'undefined' || !navigator.clipboard) return;
        navigator.clipboard
            .writeText(normalized)
            .then(() => {
                setCopied(true);
                window.setTimeout(() => setCopied(false), 1800);
            })
            .catch(() => {});
    };

    const showHeader = Boolean(title || (badge && language) || copyable);

    return (
        <div
            className={cn(
                'vibe-highlight relative isolate flex flex-col bg-card text-card-foreground border border-border overflow-hidden shadow-xs',
                `highlight-theme-${theme}`,
                className,
            )}
            {...props}
        >
            {showHeader ? (
                <div className="vibe-highlight-header highlight-header flex items-center justify-between px-4 py-2.5 bg-muted/60 border-b border-border text-xs text-muted-foreground">
                    <div className="flex items-center gap-2 min-w-0">
                        {title ? <span className="font-mono text-xs font-semibold text-foreground truncate">{title}</span> : null}
                        {badge && language ? (
                            <span className="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase tracking-wider bg-muted text-foreground border border-border">
                                {language}
                            </span>
                        ) : null}
                    </div>

                    {copyable ? (
                        <button
                            type="button"
                            onClick={handleCopy}
                            className="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1 text-xs font-medium text-muted-foreground hover:bg-muted hover:text-foreground cursor-pointer transition-colors"
                        >
                            <span className={cn(copied && 'text-success font-semibold')}>
                                {copied ? 'Copied!' : 'Copy'}
                            </span>
                        </button>
                    ) : null}
                </div>
            ) : null}

            <div
                className={cn('relative flex min-w-0 overflow-x-auto scrollbar', maxHeight && 'overflow-y-auto')}
                style={maxHeight ? { maxHeight: typeof maxHeight === 'number' ? `${maxHeight}px` : maxHeight } : undefined}
            >
                {lineNumbers ? (
                    <div
                        aria-hidden="true"
                        className="vibe-highlight-gutter highlight-gutter select-none text-right py-4 pr-3 pl-3.5 font-mono text-xs sm:text-sm text-muted-foreground/70 border-r border-border shrink-0 leading-relaxed tabular-nums"
                    >
                        {lines.map((_, idx) => (
                            <div key={idx}>{idx + 1}</div>
                        ))}
                    </div>
                ) : null}

                <pre
                    className={cn(
                        'flex-1 p-4 m-0 font-mono text-xs sm:text-sm leading-relaxed focus:outline-none',
                        wrap ? 'whitespace-pre-wrap break-words' : 'whitespace-pre overflow-x-auto',
                    )}
                >
                    <code
                        ref={codeRef}
                        className={cn('vibe-highlight-code hljs', language && `language-${language}`)}
                    >
                        {normalized}
                    </code>
                </pre>
            </div>
        </div>
    );
}
