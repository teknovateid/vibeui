import * as React from 'react';
import { createRoot, type Root } from 'react-dom/client';
import hljs from 'highlight.js';
import {
    AlertProvider,
    DEFAULT_ALERT_SOUNDS,
    DEFAULT_TOAST_SOUNDS,
    ToastProvider,
    registerVibeHighlightEngine,
} from './react';
import { REACT_DEMO_REGISTRY } from './react/demos';
import { ReactDocsApp } from './react-docs/App';
import type { DocsPayload } from './react-docs/types';

registerVibeHighlightEngine(hljs);
if (typeof window !== 'undefined' && !(window as unknown as { hljs?: unknown }).hljs) {
    (window as unknown as { hljs?: unknown }).hljs = hljs;
}

const roots = new WeakMap<HTMLElement, Root>();
let appRoot: Root | null = null;
let appMountEl: HTMLElement | null = null;

function readInitialPayload(): DocsPayload | null {
    const scriptEl = document.getElementById('vibe-react-docs-payload');
    if (!scriptEl?.textContent) return null;
    try {
        return JSON.parse(scriptEl.textContent) as DocsPayload;
    } catch {
        return null;
    }
}

export function mountReactDocsApp() {
    const el = document.getElementById('vibe-react-docs-root');
    if (!el) return;

    const initialPayload = readInitialPayload();
    if (!initialPayload) return;

    if (appRoot && appMountEl !== el) {
        appRoot.unmount();
        appRoot = null;
    }

    appMountEl = el;
    appRoot ??= createRoot(el);
    appRoot.render(
        <React.StrictMode>
            <ReactDocsApp initialPayload={initialPayload} />
        </React.StrictMode>,
    );
}

export function mountReactDemos() {
    const rootEl = document.getElementById('vibe-react-docs-root');
    if (rootEl) {
        mountReactDocsApp();
        return;
    }

    const targets = document.querySelectorAll<HTMLElement>('[data-vibe-react-demo]');
    targets.forEach((el) => {
        const key = el.getAttribute('data-vibe-react-demo');
        if (!key) return;
        const DemoComponent = REACT_DEMO_REGISTRY[key];
        if (!DemoComponent) return;

        let root = roots.get(el);
        if (!root) {
            root = createRoot(el);
            roots.set(el, root);
        }
        root.render(
            <React.StrictMode>
                <ToastProvider position="top-right" sound={DEFAULT_TOAST_SOUNDS}>
                    <AlertProvider sound={DEFAULT_ALERT_SOUNDS}>
                        <DemoComponent />
                    </AlertProvider>
                </ToastProvider>
            </React.StrictMode>,
        );
    });
}

export function unmountReactDemos() {
    const targets = document.querySelectorAll<HTMLElement>('[data-vibe-react-demo]');
    targets.forEach((el) => {
        const root = roots.get(el);
        if (root) {
            root.unmount();
            roots.delete(el);
        }
    });
}

if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mountReactDemos);
    } else {
        mountReactDemos();
    }
    document.addEventListener('livewire:navigating', unmountReactDemos);
    document.addEventListener('livewire:navigated', mountReactDemos);
}
