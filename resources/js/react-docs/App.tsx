import * as React from 'react';
import { AlertProvider } from '../react/components/Alert';
import { ToastProvider } from '../react/components/Toast';
import { animatePage, canAnimateElement, hasWaapiSupport } from '../react/lib/motion';
import { FormServerPayloadModal } from './components/FormServerPayloadModal';
import { ReactDocsShell } from './components/ReactDocsShell';
import { ComponentPage } from './pages/ComponentPage';
import { FoundationPage } from './pages/FoundationPage';
import { LayoutDemoPage } from './pages/LayoutDemoPage';
import type { DocsPayload, LocaleCode } from './types';

function getDocsScrollContainer(): HTMLElement | null {
    if (typeof document === 'undefined') return null;
    const candidates = document.querySelectorAll<HTMLElement>('.scroll-main, #docs-main-scroll, .main-shell');
    for (const el of candidates) {
        const overflowY = window.getComputedStyle(el).overflowY;
        if (overflowY === 'auto' || overflowY === 'scroll') {
            return el;
        }
    }
    return document.querySelector<HTMLElement>('.scroll-main, #docs-main-scroll');
}

function scrollToTargetOrTop(rawUrl: string, behavior: ScrollBehavior = 'smooth') {
    if (typeof window === 'undefined') return;
    const hashIndex = rawUrl.indexOf('#');
    if (hashIndex !== -1) {
        const hashId = decodeURIComponent(rawUrl.slice(hashIndex + 1));
        if (hashId) {
            window.requestAnimationFrame(() => {
                const sc = getDocsScrollContainer();
                const el = document.getElementById(hashId);
                if (el) {
                    if (sc) {
                        const header = sc.querySelector<HTMLElement>('header.sticky, header.layout-header');
                        const offset = header ? (header.offsetHeight || 56) + 24 : 80;
                        const top = sc.scrollTop + (el.getBoundingClientRect().top - sc.getBoundingClientRect().top) - offset;
                        sc.scrollTo({ top: Math.max(0, top), behavior });
                    } else {
                        el.scrollIntoView({ behavior, block: 'start' });
                    }
                    return;
                }
                sc?.scrollTo({ top: 0, behavior: 'auto' });
            });
            return;
        }
    }
    const sc = getDocsScrollContainer();
    if (sc) {
        sc.scrollTo({ top: 0, behavior: 'auto' });
    } else {
        window.scrollTo({ top: 0, behavior: 'auto' });
    }
}

export function ReactDocsApp({ initialPayload }: { initialPayload: DocsPayload }) {
    const [payload, setPayload] = React.useState<DocsPayload>(initialPayload);
    const [loading, setLoading] = React.useState(false);
    const cacheRef = React.useRef<Map<string, DocsPayload>>(new Map([[initialPayload.path, initialPayload]]));
    const didMountRouteRef = React.useRef(false);

    React.useEffect(() => {
        if (typeof window === 'undefined') return;
        if (didMountRouteRef.current) {
            const mainEl = document.getElementById('vibe-main-content') || document.querySelector('main');
            if (mainEl) {
                mainEl.classList.remove('page-enter');
                void (mainEl as HTMLElement).offsetWidth;
                mainEl.classList.add('page-enter');
            }
        } else {
            didMountRouteRef.current = true;
        }
        if (!canAnimateElement() || !hasWaapiSupport()) return;
        return animatePage(document, { force: true });
    }, [payload.route, payload.locale]);

    React.useEffect(() => {
        if (typeof window !== 'undefined' && window.location.hash) {
            scrollToTargetOrTop(window.location.href, 'auto');
        }
    }, []);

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
    const toastSound = payload.sounds?.toast ?? true;
    const alertSound = payload.sounds?.alert ?? true;
    if (payload.page.kind === 'layout-demo') {
        return (
            <ToastProvider position="top-right" sound={toastSound}>
                <AlertProvider sound={alertSound}>
                    <LayoutDemoPage
                        page={payload.page}
                        ui={payload.ui}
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
        <ToastProvider position="top-right" sound={toastSound}>
            <AlertProvider sound={alertSound}>
                <ReactDocsShell
                    payload={payload}
                    loading={loading}
                    onNavigate={(url) => void loadPath(url, true)}
                    onSwitchLocale={(code, url) => void switchLocale(code, url)}
                >
                    {pageContent}
                </ReactDocsShell>
                <FormServerPayloadModal locale={payload.locale} />
            </AlertProvider>
        </ToastProvider>
    );
}
