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
    lang?: string;
    title?: React.ReactNode;
    filename?: React.ReactNode;
    icon?: 'terminal' | 'file' | 'code' | React.ReactNode;
    header?: boolean;
    theme?: HighlightTheme;
    lineNumbers?: boolean;
    lines?: boolean;
    copyable?: boolean;
    copyMode?: 'label' | 'icon';
    wrap?: boolean;
    maxHeight?: number | string;
    badge?: boolean | string;
    highlighter?: (code: string, language?: string) => string;
}

function HighlightLangIcon({ language, customIcon }: { language?: string; customIcon?: HighlightProps['icon'] }) {
    if (customIcon && typeof customIcon !== 'string') {
        return <span aria-hidden="true" className="size-3.5 shrink-0 inline-flex items-center justify-center">{customIcon}</span>;
    }
    const lower = (language ?? '').toLowerCase();
    const isTerminal =
        customIcon === 'terminal' || (!customIcon && ['bash', 'sh', 'shell', 'zsh', 'terminal', 'cmd', 'powershell'].includes(lower));
    if (isTerminal) {
        return (
            <svg className="size-3.5 shrink-0 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <polyline points="4 17 10 11 4 5" />
                <line x1="12" x2="20" y1="19" y2="19" />
            </svg>
        );
    }
    if (customIcon === 'file') {
        return (
            <svg className="size-3.5 shrink-0 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <path d="M4 4a2 2 0 0 1 2-2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4z" />
                <path d="M14 2v6h6" />
            </svg>
        );
    }
    return (
        <svg className="size-3.5 shrink-0 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
            <polyline points="16 18 22 12 16 6" />
            <polyline points="8 6 2 12 8 18" />
        </svg>
    );
}

export const Highlight = React.forwardRef<HTMLDivElement, HighlightProps>(
    (
        {
            code,
            language,
            lang,
            title,
            filename,
            icon,
            header,
            theme = 'vibe',
            lineNumbers,
            lines: linesAlias,
            copyable = true,
            copyMode = 'label',
            wrap = false,
            maxHeight,
            badge = true,
            highlighter,
            className,
            ...props
        },
        ref,
    ) => {
        const codeRef = React.useRef<HTMLElement | null>(null);
        const [copied, setCopied] = React.useState(false);
        const [copyStatus, setCopyStatus] = React.useState('');
        const copyTimerRef = React.useRef<number | null>(null);

        React.useEffect(() => {
            return () => {
                if (copyTimerRef.current !== null && typeof window !== 'undefined') {
                    window.clearTimeout(copyTimerRef.current);
                }
            };
        }, []);

        const normalized = React.useMemo(() => code.replace(/\r\n?/g, '\n').trimEnd(), [code]);
        const lines = React.useMemo(() => normalized.split('\n'), [normalized]);
        const showLineNumbers = linesAlias ?? lineNumbers ?? false;

        const resolvedLang = React.useMemo(() => {
            const raw = (language ?? lang ?? '').toLowerCase();
            if (raw) return raw;
            if (/^(php\s+artisan|composer|npm|npx|pnpm|yarn|bun|git|docker|curl|wget|cargo|vp)\b/i.test(normalized.trim())) {
                return 'bash';
            }
            return 'tsx';
        }, [lang, language, normalized]);

        const isTerminalLang = ['bash', 'sh', 'shell', 'zsh', 'terminal', 'cmd', 'powershell'].includes(resolvedLang);
        const resolvedTitle = title ?? filename ?? (isTerminalLang ? 'Terminal' : null);
        const badgeText = typeof badge === 'string' ? badge : badge ? resolvedLang.toUpperCase() : '';
        const showHeader = header !== undefined ? header : Boolean(resolvedTitle || badgeText || copyable);
        const explicitLangLabel = language ?? lang ? resolvedLang.toUpperCase() : '';
        const copyTargetLabel =
            typeof resolvedTitle === 'string' && resolvedTitle.trim()
                ? resolvedTitle.trim()
                : explicitLangLabel;
        const copyAriaLabel = copyTargetLabel ? `Copy ${copyTargetLabel}` : 'Copy code';

        React.useEffect(() => {
            const el = codeRef.current;
            if (!el) return;
            if (highlighter) {
                el.innerHTML = highlighter(normalized, resolvedLang);
                return;
            }
            const winHljs = (window as unknown as { hljs?: HljsLike }).hljs;
            const engine = registeredHljs ?? winHljs;
            if (engine?.highlight && resolvedLang) {
                try {
                    if (!engine.getLanguage || engine.getLanguage(resolvedLang)) {
                        el.innerHTML = engine.highlight(normalized, { language: resolvedLang }).value;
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
        }, [highlighter, normalized, resolvedLang]);

        const handleCopy = () => {
            if (!normalized || typeof navigator === 'undefined' || !navigator.clipboard) return;
            navigator.clipboard
                .writeText(normalized)
                .then(() => {
                    setCopied(true);
                    setCopyStatus('Copied!');
                    if (copyTimerRef.current !== null) {
                        window.clearTimeout(copyTimerRef.current);
                    }
                    copyTimerRef.current = window.setTimeout(() => {
                        setCopied(false);
                        setCopyStatus('');
                    }, 1800);
                })
                .catch(() => {});
        };

        return (
            <div
                ref={ref}
                className={cn(
                    'vibe-highlight group/highlight relative isolate flex flex-col bg-card text-card-foreground border border-border overflow-hidden shadow-xs',
                    `highlight-theme-${theme}`,
                    className,
                )}
                {...props}
            >
                {showHeader ? (
                    <div className="vibe-highlight-header highlight-header flex items-center justify-between px-4 py-2.5 bg-muted/60 border-b border-border text-xs text-muted-foreground">
                        <div className="flex items-center gap-2 min-w-0">
                            {resolvedTitle ? (
                                <div className="vibe-highlight-title flex items-center gap-1.5 font-mono text-xs font-semibold truncate">
                                    <HighlightLangIcon language={resolvedLang} customIcon={icon} />
                                    <span className="truncate">{resolvedTitle}</span>
                                </div>
                            ) : null}
                            {badgeText ? (
                                <span className="vibe-highlight-badge highlight-badge inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase tracking-wider border border-border">
                                    {badgeText}
                                </span>
                            ) : null}
                        </div>

                        {copyable ? (
                            <div className="flex items-center gap-2 shrink-0 ml-2">
                                <span role="status" aria-live="polite" className="sr-only">
                                    {copyStatus}
                                </span>
                                <button
                                    type="button"
                                    onClick={handleCopy}
                                    aria-label={copyAriaLabel}
                                    title={copied ? 'Copied!' : 'Copy code'}
                                    className={cn(
                                        'vibe-button vibe-highlight-btn inline-flex items-center justify-center gap-1.5 rounded-md bg-secondary text-secondary-foreground hover:bg-secondary/80 cursor-pointer transition-colors shrink-0 shadow-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background',
                                        copyMode === 'icon' ? 'size-6 p-0' : 'h-7 px-2.5 text-xs font-medium',
                                    )}
                                >
                                    {copyMode === 'icon' ? (
                                        copied ? (
                                            <svg className="vibe-highlight-copied size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M4 12l5 5L20 7" />
                                            </svg>
                                        ) : (
                                            <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                                <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                                                <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                                            </svg>
                                        )
                                    ) : (
                                        <span className={cn(copied && 'font-semibold')}>
                                            {copied ? 'Copied!' : 'Copy'}
                                        </span>
                                    )}
                                </button>
                            </div>
                        ) : null}
                    </div>
                ) : copyable ? (
                    <div className="absolute top-2.5 right-2.5 z-10">
                        <span role="status" aria-live="polite" className="sr-only">
                            {copyStatus}
                        </span>
                        <button
                            type="button"
                            onClick={handleCopy}
                            aria-label={copyAriaLabel}
                            title={copied ? 'Copied!' : 'Copy code'}
                            className="vibe-button vibe-highlight-btn vibe-highlight-btn--floating inline-flex items-center justify-center size-8 rounded-lg bg-secondary text-secondary-foreground hover:bg-secondary/80 backdrop-blur-xs border border-border shadow-xs cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                        >
                            {copied ? (
                                <svg className="vibe-highlight-copied size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M4 12l5 5L20 7" />
                                </svg>
                            ) : (
                                <svg className="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                                    <path d="M16 12.9V17.1C16 20.6 14.6 22 11.1 22H6.9C3.4 22 2 20.6 2 17.1V12.9C2 9.4 3.4 8 6.9 8H11.1C14.6 8 16 9.4 16 12.9Z" />
                                    <path d="M22 6.9V11.1C22 14.6 20.6 16 17.1 16H16V12.9C16 9.4 14.6 8 11.1 8H8V6.9C8 3.4 9.4 2 12.9 2H17.1C20.6 2 22 3.4 22 6.9Z" />
                                </svg>
                            )}
                        </button>
                    </div>
                ) : null}

                <div
                    className={cn('relative flex min-w-0 overflow-x-auto scrollbar', maxHeight && 'overflow-y-auto')}
                    style={maxHeight ? { maxHeight: typeof maxHeight === 'number' ? `${maxHeight}px` : maxHeight } : undefined}
                >
                    {showLineNumbers ? (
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
                            'flex-1 py-4 pl-4 m-0 font-mono text-xs sm:text-sm leading-relaxed focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset',
                            !showHeader && copyable ? 'pr-12' : 'pr-4',
                            wrap ? 'whitespace-pre-wrap break-words' : 'whitespace-pre',
                        )}
                    >
                        <code
                            ref={codeRef}
                            className={cn('vibe-highlight-code hljs', resolvedLang && `language-${resolvedLang}`)}
                        >
                            {normalized}
                        </code>
                    </pre>
                </div>
            </div>
        );
    },
);
Highlight.displayName = 'Highlight';
