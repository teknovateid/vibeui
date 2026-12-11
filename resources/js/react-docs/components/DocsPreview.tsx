import * as React from 'react';
import { Button, ButtonGroup } from '../../react/components/Button';
import { Highlight } from '../../react/components/Highlight';
import { cn } from '../../react/lib/cn';
import { REACT_DEMO_REGISTRY } from '../../react/demos';
import type { DocsPreviewSpec, DocsUiStrings } from '../types';

type PreviewTab = 'preview' | 'code';
type ViewportSize = '100%' | '768px' | '375px';
type CanvasTheme = 'auto' | 'light' | 'dark';

function frameWidth(viewport: ViewportSize): number {
    if (viewport === '768px') return 768;
    if (viewport === '375px') return 375;
    return 1240;
}

function frameHeight(viewport: ViewportSize): number {
    if (viewport === '768px') return 760;
    if (viewport === '375px') return 680;
    return 880;
}

function DemoErrorFallback({ demo }: { demo: string }) {
    return (
        <div className="rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-xs text-destructive">
            Failed to render live React demo <code className="font-mono font-semibold">{demo}</code>.
        </div>
    );
}

class DemoBoundary extends React.Component<
    { demo: string; children: React.ReactNode },
    { hasError: boolean }
> {
    constructor(props: { demo: string; children: React.ReactNode }) {
        super(props);
        this.state = { hasError: false };
    }

    static getDerivedStateFromError() {
        return { hasError: true };
    }

    override componentDidUpdate(prevProps: { demo: string }) {
        if (prevProps.demo !== this.props.demo && this.state.hasError) {
            this.setState({ hasError: false });
        }
    }

    override render() {
        if (this.state.hasError) {
            return <DemoErrorFallback demo={this.props.demo} />;
        }
        return this.props.children;
    }
}

function slugifyId(input: string): string {
    return input
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

const PLAIN_SEGMENT_CLS =
    'inline-flex items-center justify-center cursor-pointer transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring';

export function DocsPreview({
    spec,
    strings,
    className,
}: {
    spec: DocsPreviewSpec;
    strings: DocsUiStrings['preview'];
    className?: string;
}) {
    const reactId = React.useId();
    const baseId = React.useMemo(() => {
        if (spec.id) return spec.id;
        if (spec.demo) return `preview-${slugifyId(spec.demo)}`;
        if (spec.title) return `preview-${slugifyId(spec.title)}`;
        return `preview-${reactId.replace(/:/g, '')}`;
    }, [reactId, spec.demo, spec.id, spec.title]);

    const [tab, setTab] = React.useState<PreviewTab>('preview');
    const [viewport, setViewport] = React.useState<ViewportSize>('100%');
    const [canvasTheme, setCanvasTheme] = React.useState<CanvasTheme>('auto');
    const [activeCodeTab, setActiveCodeTab] = React.useState(0);
    const [containerW, setContainerW] = React.useState<number>(860);
    const iframeRef = React.useRef<HTMLIFrameElement | null>(null);
    const stageRef = React.useRef<HTMLDivElement | null>(null);

    React.useEffect(() => {
        setActiveCodeTab(0);
    }, [spec.demo, spec.id, spec.iframeUrl, spec.title]);

    const codeTabs = React.useMemo(() => {
        if (spec.codeTabs && spec.codeTabs.length > 0) {
            return spec.codeTabs;
        }
        return [
            {
                label: (spec.language ?? 'tsx').toUpperCase(),
                language: spec.language ?? 'tsx',
                code: spec.code,
            },
        ];
    }, [spec.code, spec.codeTabs, spec.language]);

    const currentCode = codeTabs[Math.min(activeCodeTab, codeTabs.length - 1)] ?? codeTabs[0];

    const syncIframeTheme = React.useCallback((theme: CanvasTheme) => {
        const frame = iframeRef.current;
        if (!frame) return;
        try {
            const doc = frame.contentDocument;
            const root = doc?.documentElement;
            if (!root) return;
            const systemDark =
                typeof window !== 'undefined' &&
                window.matchMedia &&
                window.matchMedia('(prefers-color-scheme: dark)').matches;
            const docDark = document.documentElement.classList.contains('dark');
            const docLight = document.documentElement.classList.contains('light');
            const isDark = theme === 'dark' ? true : theme === 'light' ? false : docDark || (!docLight && systemDark);
            root.classList.toggle('dark', isDark);
            root.classList.toggle('light', !isDark);
            const meta = doc.querySelector<HTMLMetaElement>('meta[name="color-scheme"]');
            if (meta) {
                meta.content = isDark ? 'dark' : 'light';
            }
            frame.contentWindow?.dispatchEvent(
                new CustomEvent('vibe-theme-changed', { detail: { mode: theme, isDark } }),
            );
        } catch {
            // Cross-origin guard
        }
    }, []);

    React.useEffect(() => {
        if (!spec.iframeUrl) return;
        syncIframeTheme(canvasTheme);
        const onThemeChanged = () => syncIframeTheme(canvasTheme);
        window.addEventListener('vibe-theme-changed', onThemeChanged);
        return () => window.removeEventListener('vibe-theme-changed', onThemeChanged);
    }, [canvasTheme, spec.iframeUrl, syncIframeTheme]);

    React.useEffect(() => {
        if (!spec.iframeUrl) return;
        const stage = stageRef.current;
        if (!stage) return;
        const updateW = () => {
            if (stage.clientWidth > 0) {
                setContainerW(stage.clientWidth);
            }
        };
        updateW();
        if (typeof ResizeObserver === 'undefined') return;
        const ro = new ResizeObserver(updateW);
        ro.observe(stage);
        return () => ro.disconnect();
    }, [spec.iframeUrl, viewport, tab]);

    const targetW = frameWidth(viewport);
    const targetH = frameHeight(viewport);
    const scaleRatio = containerW > 0 && containerW < targetW ? containerW / targetW : 1;
    const stageH = Math.round(targetH * scaleRatio);

    const DemoComponent = spec.demo ? REACT_DEMO_REGISTRY[spec.demo] : undefined;
    const centerContent = spec.center !== false;
    const minHeight = spec.minHeight ?? (spec.iframeUrl ? '540px' : '180px');

    const handleTabKeyDown = (event: React.KeyboardEvent<HTMLDivElement>) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            setTab((prev) => (prev === 'preview' ? 'code' : 'preview'));
        }
    };

    const canvasTocAttrs: Record<string, string> = { 'vibe:toc:ignore': '' };

    return (
        <div
            id={baseId}
            className={cn(
                'vibe-preview vibe-toc-ignore group/preview relative flex flex-col border border-border bg-card text-card-foreground shadow-xs focus-within:z-30',
                className,
            )}
            {...canvasTocAttrs}
        >
            {/* Preview Toolbar Header */}
            <div className="relative flex items-center justify-between min-h-10.5 px-3.5 py-1.5 rounded-t-[inherit] bg-muted/40 dark:bg-muted/20 border-b border-border text-xs gap-2">
                <div className="relative flex items-center gap-2 shrink-0" onKeyDown={handleTabKeyDown}>
                    <ButtonGroup variant="surface" size="md" segmented role="tablist" aria-label={strings.preview}>
                        <Button
                            id={`${baseId}-tab-preview`}
                            variant="plain"
                            size="none"
                            role="tab"
                            aria-selected={tab === 'preview'}
                            tabIndex={tab === 'preview' ? 0 : -1}
                            onClick={() => setTab('preview')}
                            className={cn(
                                PLAIN_SEGMENT_CLS,
                                'vibe-preview-btn-tab rounded-md px-3 min-h-7 gap-1.5',
                                tab === 'preview' && 'is-active',
                            )}
                            aria-label={strings.show_preview}
                        >
                            <svg className="size-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>{strings.preview}</span>
                        </Button>

                        <Button
                            id={`${baseId}-tab-code`}
                            variant="plain"
                            size="none"
                            role="tab"
                            aria-selected={tab === 'code'}
                            tabIndex={tab === 'code' ? 0 : -1}
                            onClick={() => setTab('code')}
                            className={cn(
                                PLAIN_SEGMENT_CLS,
                                'vibe-preview-btn-tab rounded-md px-3 min-h-7 gap-1.5',
                                tab === 'code' && 'is-active',
                            )}
                            aria-label={strings.show_code}
                        >
                            <svg className="size-4 shrink-0" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                <path d="M17 17l5-5-5-5M7 7l-5 5 5 5" />
                            </svg>
                            <span>{strings.code}</span>
                        </Button>
                    </ButtonGroup>
                </div>

                {spec.title ? (
                    <div className="pointer-events-none absolute inset-x-0 inset-y-0 hidden md:flex items-center justify-center px-32 text-center">
                        <span className="truncate font-semibold text-xs text-foreground">{spec.title}</span>
                    </div>
                ) : null}

                <div className="relative flex items-center justify-end gap-1.5 shrink-0">
                    {tab === 'preview' ? (
                        <>
                            <ButtonGroup variant="surface" size="md" segmented className="hidden sm:inline-flex">
                                <Button
                                    variant="plain"
                                    size="none"
                                    onClick={() => setViewport('100%')}
                                    aria-pressed={viewport === '100%'}
                                    title={strings.desktop_view}
                                    aria-label={strings.desktop_view}
                                    className={cn(
                                        PLAIN_SEGMENT_CLS,
                                        'size-7 p-0 rounded-md vibe-preview-btn-viewport',
                                        viewport === '100%' && 'is-active',
                                    )}
                                >
                                    <svg className="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                        <rect width="20" height="14" x="2" y="3" rx="3" />
                                        <path d="M12 17v4M8 21h8" />
                                    </svg>
                                </Button>
                                <Button
                                    variant="plain"
                                    size="none"
                                    onClick={() => setViewport('768px')}
                                    aria-pressed={viewport === '768px'}
                                    title={strings.tablet_view}
                                    aria-label={strings.tablet_view}
                                    className={cn(
                                        PLAIN_SEGMENT_CLS,
                                        'size-7 p-0 rounded-md vibe-preview-btn-viewport',
                                        viewport === '768px' && 'is-active',
                                    )}
                                >
                                    <svg className="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                        <rect width="18" height="14" x="3" y="5" rx="3" />
                                        <circle cx="12" cy="16" r=".5" fill="currentColor" />
                                    </svg>
                                </Button>
                                <Button
                                    variant="plain"
                                    size="none"
                                    onClick={() => setViewport('375px')}
                                    aria-pressed={viewport === '375px'}
                                    title={strings.mobile_view}
                                    aria-label={strings.mobile_view}
                                    className={cn(
                                        PLAIN_SEGMENT_CLS,
                                        'size-7 p-0 rounded-md vibe-preview-btn-viewport',
                                        viewport === '375px' && 'is-active',
                                    )}
                                >
                                    <svg className="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                        <rect width="12" height="18" x="6" y="3" rx="3" />
                                        <path d="M11 18h2" />
                                    </svg>
                                </Button>
                            </ButtonGroup>

                            <ButtonGroup variant="surface" size="md" segmented>
                                <Button
                                    variant="plain"
                                    size="none"
                                    onClick={() => setCanvasTheme('auto')}
                                    aria-pressed={canvasTheme === 'auto'}
                                    title={strings.theme_auto}
                                    aria-label={strings.theme_auto}
                                    className={cn(
                                        PLAIN_SEGMENT_CLS,
                                        'size-7 p-0 rounded-md vibe-preview-btn-theme',
                                        canvasTheme === 'auto' && 'is-active',
                                    )}
                                >
                                    <svg className="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                        <rect width="20" height="14" x="2" y="3" rx="3" />
                                        <path d="M12 17v4M8 21h8" />
                                    </svg>
                                </Button>
                                <Button
                                    variant="plain"
                                    size="none"
                                    onClick={() => setCanvasTheme('light')}
                                    aria-pressed={canvasTheme === 'light'}
                                    title={strings.theme_light}
                                    aria-label={strings.theme_light}
                                    className={cn(
                                        PLAIN_SEGMENT_CLS,
                                        'size-7 p-0 rounded-md vibe-preview-btn-theme',
                                        canvasTheme === 'light' && 'is-active text-amber-500',
                                    )}
                                >
                                    <svg className="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                        <circle cx="12" cy="12" r="4" />
                                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                                    </svg>
                                </Button>
                                <Button
                                    variant="plain"
                                    size="none"
                                    onClick={() => setCanvasTheme('dark')}
                                    aria-pressed={canvasTheme === 'dark'}
                                    title={strings.theme_dark}
                                    aria-label={strings.theme_dark}
                                    className={cn(
                                        PLAIN_SEGMENT_CLS,
                                        'size-7 p-0 rounded-md vibe-preview-btn-theme',
                                        canvasTheme === 'dark' && 'is-active text-indigo-400',
                                    )}
                                >
                                    <svg className="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round">
                                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                                    </svg>
                                </Button>
                            </ButtonGroup>
                        </>
                    ) : null}
                </div>
            </div>

            {/* Live Preview Canvas Panel */}
            <div
                role="tabpanel"
                aria-labelledby={`${baseId}-tab-preview`}
                hidden={tab !== 'preview'}
                className={cn(
                    'canvas-theme relative w-full rounded-b-[inherit] transition-colors duration-300',
                    canvasTheme === 'dark' && 'dark canvas-theme-dark',
                    canvasTheme === 'light' && 'light canvas-theme-light',
                    canvasTheme === 'auto' && 'canvas-theme-auto',
                )}
            >
                <div className="pointer-events-none absolute inset-0 rounded-b-[inherit] opacity-25 dark:opacity-15 bg-[radial-gradient(#737373_1px,transparent_1px)] dark:bg-[radial-gradient(#d4d4d8_1px,transparent_1px)] bg-size-[16px_16px]" />

                <div
                    id={`${baseId}-wrapper`}
                    className={cn(
                        '@container relative transition-all duration-300 mx-auto w-full vibe-toc-ignore',
                        spec.iframeUrl
                            ? 'p-3 sm:p-4'
                            : centerContent
                              ? 'flex flex-col items-center justify-center p-6 sm:p-10'
                              : 'p-6 sm:p-8',
                    )}
                    style={{ maxWidth: viewport, minHeight }}
                >
                    {spec.iframeUrl ? (
                        <div
                            ref={stageRef}
                            className="relative w-full overflow-hidden rounded-xl border border-border bg-background shadow-2xs"
                            style={{ height: `${stageH}px` }}
                        >
                            <iframe
                                ref={iframeRef}
                                src={spec.iframeUrl}
                                title={spec.title ?? 'Live Layout Preview'}
                                loading="lazy"
                                onLoad={() => syncIframeTheme(canvasTheme)}
                                className="border-0 block origin-top-left bg-background"
                                style={{
                                    width: `${targetW}px`,
                                    height: `${targetH}px`,
                                    transform: `scale(${scaleRatio})`,
                                }}
                            />
                        </div>
                    ) : DemoComponent ? (
                        <div
                            data-vibe-react-demo={spec.demo}
                            className={cn(
                                'w-full min-w-0 vibe-toc-ignore',
                                centerContent && 'flex flex-col items-center justify-center',
                            )}
                        >
                            <DemoBoundary demo={spec.demo ?? baseId}>
                                <DemoComponent />
                            </DemoBoundary>
                        </div>
                    ) : (
                        <div className="text-xs text-muted-foreground">
                            Demo not registered: <code className="font-mono">{spec.demo ?? 'unknown'}</code>
                        </div>
                    )}
                </div>
            </div>

            {/* Code Viewer Panel */}
            <div
                role="tabpanel"
                aria-labelledby={`${baseId}-tab-code`}
                hidden={tab !== 'code'}
                className="rounded-b-[inherit] overflow-hidden"
            >
                {tab === 'code' ? (
                    <div className="flex flex-col">
                        {codeTabs.length > 1 ? (
                            <div className="flex items-center gap-1 px-4 border-b border-border bg-muted/20 overflow-x-auto">
                                {codeTabs.map((ct, idx) => {
                                    const active = activeCodeTab === idx;
                                    return (
                                        <button
                                            key={ct.label}
                                            type="button"
                                            onClick={() => setActiveCodeTab(idx)}
                                            aria-pressed={active}
                                            className={cn(
                                                'px-3 py-2 text-xs font-medium border-b-2 transition-colors cursor-pointer whitespace-nowrap',
                                                active
                                                    ? 'border-primary text-foreground font-semibold'
                                                    : 'border-transparent text-muted-foreground hover:text-foreground',
                                            )}
                                        >
                                            {ct.label}
                                        </button>
                                    );
                                })}
                            </div>
                        ) : null}
                        <Highlight
                            code={currentCode.code}
                            language={currentCode.language}
                            title={currentCode.filename ?? undefined}
                            lineNumbers
                            copyMode="icon"
                            maxHeight={codeTabs.length > 1 || spec.iframeUrl ? '560px' : undefined}
                            className="border-0 rounded-none shadow-none"
                        />
                    </div>
                ) : null}
            </div>
        </div>
    );
}
