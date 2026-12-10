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

export interface HljsLike {
    highlight?: (code: string, opts: { language: string }) => { value: string };
    highlightAuto?: (code: string) => { value: string };
    getLanguage?: (language: string) => unknown;
}

let registeredHljs: HljsLike | null = null;

export function registerVibeHighlightEngine(engine: HljsLike | null) {
    registeredHljs = engine;
}

export interface HighlightProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    code: string;
    language?: string;
    title?: React.ReactNode;
    theme?: HighlightTheme;
    lineNumbers?: boolean;
    copyable?: boolean;
    copyMode?: 'label' | 'icon';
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
    copyMode = 'label',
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
        const winHljs = (window as unknown as { hljs?: HljsLike }).hljs;
        const engine = registeredHljs ?? winHljs;
        if (engine?.highlight && language) {
            try {
                if (!engine.getLanguage || engine.getLanguage(language)) {
                    el.innerHTML = engine.highlight(normalized, { language }).value;
                    return;
                }
            } catch {
                // Fallback below
            }
        }
        if (engine?.highlightAuto) {
            try {
                el.innerHTML = engine.highlightAuto(normalized).value;
                return;
            } catch {
                // Fallback to unhighlighted text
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
                        {title ? <span className="vibe-highlight-title font-mono text-xs font-semibold truncate">{title}</span> : null}
                        {badge && language ? (
                            <span className="vibe-highlight-badge highlight-badge inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase tracking-wider border border-border">
                                {language}
                            </span>
                        ) : null}
                    </div>

                    {copyable ? (
                        <button
                            type="button"
                            onClick={handleCopy}
                            aria-label={copied ? 'Copied!' : 'Copy code'}
                            title={copied ? 'Copied!' : 'Copy code'}
                            className={cn(
                                'vibe-highlight-btn inline-flex items-center justify-center gap-1.5 rounded-md text-xs font-medium cursor-pointer transition-colors shrink-0',
                                copyMode === 'icon' ? 'size-7 p-0' : 'px-2.5 py-1',
                            )}
                        >
                            {copyMode === 'icon' ? (
                                copied ? (
                                    <svg className="size-3.5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M20 6 9 17l-5-5" />
                                    </svg>
                                ) : (
                                    <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                                    </svg>
                                )
                            ) : (
                                <span className={cn(copied && 'vibe-highlight-copied font-semibold')}>
                                    {copied ? 'Copied!' : 'Copy'}
                                </span>
                            )}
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
