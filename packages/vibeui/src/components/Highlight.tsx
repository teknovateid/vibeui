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
        return <span className="size-3.5 shrink-0 inline-flex items-center justify-center">{customIcon}</span>;
    }
    const lower = (language ?? '').toLowerCase();
    const isTerminal =
        customIcon === 'terminal' || ['bash', 'sh', 'shell', 'zsh', 'terminal', 'cmd', 'powershell'].includes(lower);
    if (isTerminal) {
        return (
            <svg className="size-3.5 shrink-0 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
                <polyline points="4 17 10 11 4 5" />
                <line x1="12" x2="20" y1="19" y2="19" />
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

export function Highlight({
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
}: HighlightProps) {
    const codeRef = React.useRef<HTMLElement | null>(null);
    const [copied, setCopied] = React.useState(false);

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

    const resolvedTitle = title ?? filename ?? (['bash', 'sh', 'shell', 'terminal'].includes(resolvedLang) ? 'Terminal' : null);
    const badgeText = typeof badge === 'string' ? badge : badge ? resolvedLang.toUpperCase() : '';
    const showHeader = header !== undefined ? header : Boolean(resolvedTitle || badgeText || copyable);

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
                window.setTimeout(() => setCopied(false), 1800);
            })
            .catch(() => {});
    };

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
                        <HighlightLangIcon language={resolvedLang} customIcon={icon} />
                        {resolvedTitle ? <span className="vibe-highlight-title font-mono text-xs font-semibold truncate">{resolvedTitle}</span> : null}
                        {badgeText ? (
                            <span className="vibe-highlight-badge highlight-badge inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase tracking-wider border border-border">
                                {badgeText}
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
                                copied && 'vibe-highlight-copied',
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
                                <span className={cn(copied && 'font-semibold')}>
                                    {copied ? 'Copied!' : 'Copy'}
                                </span>
                            )}
                        </button>
                    ) : null}
                </div>
            ) : copyable ? (
                <button
                    type="button"
                    onClick={handleCopy}
                    aria-label={copied ? 'Copied!' : 'Copy code'}
                    title={copied ? 'Copied!' : 'Copy code'}
                    className={cn(
                        'vibe-highlight-btn absolute top-2.5 right-2.5 z-10 inline-flex items-center justify-center size-7 rounded-md text-xs font-medium cursor-pointer transition-colors',
                        copied && 'vibe-highlight-copied',
                    )}
                >
                    {copied ? (
                        <svg className="size-3.5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M20 6 9 17l-5-5" />
                        </svg>
                    ) : (
                        <svg className="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                            <rect width="14" height="14" x="8" y="8" rx="2" ry="2" />
                            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />
                        </svg>
                    )}
                </button>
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
                        'flex-1 py-4 pl-4 m-0 font-mono text-xs sm:text-sm leading-relaxed focus:outline-none',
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
}
