import * as React from 'react';
import { AlertProvider } from '../react/components/Alert';
import { ToastProvider } from '../react/components/Toast';
import { ReactDocsShell } from './components/ReactDocsShell';
import { ComponentPage } from './pages/ComponentPage';
import { FoundationPage } from './pages/FoundationPage';
import { LayoutDemoPage } from './pages/LayoutDemoPage';
import type { DocsPayload, LocaleCode } from './types';

function scrollToTargetOrTop(rawUrl: string) {
    if (typeof window === 'undefined') return;
    const hashIndex = rawUrl.indexOf('#');
    if (hashIndex !== -1) {
        const hashId = decodeURIComponent(rawUrl.slice(hashIndex + 1));
        if (hashId) {
            window.requestAnimationFrame(() => {
                const el = document.getElementById(hashId);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    return;
                }
                window.scrollTo({ top: 0, behavior: 'auto' });
            });
            return;
        }
    }
    window.scrollTo({ top: 0, behavior: 'auto' });
}

export function ReactDocsApp({ initialPayload }: { initialPayload: DocsPayload }) {
    const [payload, setPayload] = React.useState<DocsPayload>(initialPayload);
    const [loading, setLoading] = React.useState(false);
    const cacheRef = React.useRef<Map<string, DocsPayload>>(new Map([[initialPayload.path, initialPayload]]));

    React.useEffect(() => {
        if (typeof document !== 'undefined' && payload.page?.title) {
            document.title = `${payload.page.title} — VibeUI`;
        }
    }, [payload]);

    const loadPath = React.useCallback(
        async (targetUrl: string, pushHistory = true) => {
            if (typeof window === 'undefined') return;
            const resolved = new URL(targetUrl, window.location.origin);
            const pathWithQuery = `${resolved.pathname}${resolved.search}`;
            const fullUrl = `${pathWithQuery}${resolved.hash}`;

            if (pathWithQuery === `${window.location.pathname}${window.location.search}` && resolved.hash) {
                if (pushHistory) {
                    window.history.pushState({ path: pathWithQuery }, '', fullUrl);
                }
                scrollToTargetOrTop(fullUrl);
                return;
            }

            const cached = cacheRef.current.get(pathWithQuery);
            if (cached) {
                setPayload(cached);
                if (pushHistory) {
                    window.history.pushState({ path: pathWithQuery }, '', fullUrl);
                }
                scrollToTargetOrTop(fullUrl);
                return;
            }

            setLoading(true);
            try {
                const endpoint = `${payload.payloadEndpoint}?path=${encodeURIComponent(pathWithQuery)}`;
                const res = await fetch(endpoint, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (!res.ok) {
                    window.location.assign(fullUrl);
                    return;
                }
                const nextPayload = (await res.json()) as DocsPayload;
                cacheRef.current.set(pathWithQuery, nextPayload);
                setPayload(nextPayload);
                if (pushHistory) {
                    window.history.pushState({ path: pathWithQuery }, '', fullUrl);
                }
                scrollToTargetOrTop(fullUrl);
            } catch {
                window.location.assign(fullUrl);
            } finally {
                setLoading(false);
            }
        },
        [payload.payloadEndpoint],
    );

    const switchLocale = React.useCallback(
        async (code: LocaleCode, localeUrl: string) => {
            if (typeof window === 'undefined') return;
            setLoading(true);
            try {
                await fetch(localeUrl, {
                    method: 'GET',
                    credentials: 'same-origin',
                });
                cacheRef.current.clear();
                document.documentElement.lang = code;
                const currentPath = `${window.location.pathname}${window.location.search}`;
                const res = await fetch(
                    `${payload.payloadEndpoint}?path=${encodeURIComponent(currentPath)}`,
                    { headers: { Accept: 'application/json' }, credentials: 'same-origin' },
                );
                if (!res.ok) {
                    window.location.assign(localeUrl);
                    return;
                }
                const nextPayload = (await res.json()) as DocsPayload;
                cacheRef.current.set(currentPath, nextPayload);
                setPayload(nextPayload);
            } catch {
                window.location.assign(localeUrl);
            } finally {
                setLoading(false);
            }
        },
        [payload.payloadEndpoint],
    );

    React.useEffect(() => {
        const handlePopState = () => {
            const pathWithQuery = `${window.location.pathname}${window.location.search}`;
            void loadPath(pathWithQuery, false);
        };
        window.addEventListener('popstate', handlePopState);
        return () => window.removeEventListener('popstate', handlePopState);
    }, [loadPath]);

    let pageContent: React.ReactNode;
    if (payload.page.kind === 'layout-demo') {
        return (
            <ToastProvider position="top-right">
                <AlertProvider>
                    <LayoutDemoPage
                        page={payload.page}
                        onNavigate={(url) => void loadPath(url, true)}
                    />
                </AlertProvider>
            </ToastProvider>
        );
    }

    if (payload.page.kind === 'component') {
        pageContent = (
            <ComponentPage
                page={payload.page}
                locale={payload.locale}
                locales={payload.locales}
                ui={payload.ui}
                onNavigate={(url) => void loadPath(url, true)}
                onSwitchLocale={(code, url) => void switchLocale(code, url)}
            />
        );
    } else {
        pageContent = (
            <FoundationPage
                page={payload.page}
                locale={payload.locale}
                locales={payload.locales}
                ui={payload.ui}
                onNavigate={(url) => void loadPath(url, true)}
                onSwitchLocale={(code, url) => void switchLocale(code, url)}
            />
        );
    }

    return (
        <ToastProvider position="top-right">
            <AlertProvider>
                <ReactDocsShell
                    payload={payload}
                    loading={loading}
                    onNavigate={(url) => void loadPath(url, true)}
                >
                    {pageContent}
                </ReactDocsShell>
            </AlertProvider>
        </ToastProvider>
    );
}
