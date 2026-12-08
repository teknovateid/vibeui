import * as React from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { AlertProvider, ToastProvider } from './react';
import { REACT_DEMO_REGISTRY } from './react/demos';

const mountedRoots = new Map<HTMLElement, Root>();

function mountReactDemos(): void {
    if (typeof document === 'undefined') return;

    const nodes = document.querySelectorAll<HTMLElement>('[data-vibe-react-demo]');
    nodes.forEach((node) => {
        if (mountedRoots.has(node)) return;

        const key = node.dataset.vibeReactDemo;
        if (!key) return;

        const DemoComponent = REACT_DEMO_REGISTRY[key];
        if (!DemoComponent) return;

        const root = createRoot(node);
        root.render(
            <React.StrictMode>
                <ToastProvider>
                    <AlertProvider>
                        <DemoComponent />
                    </AlertProvider>
                </ToastProvider>
            </React.StrictMode>,
        );
        mountedRoots.set(node, root);
    });
}

function unmountReactDemos(): void {
    mountedRoots.forEach((root) => {
        root.unmount();
    });
    mountedRoots.clear();
}

if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mountReactDemos, { once: true });
    } else {
        mountReactDemos();
    }

    document.addEventListener('livewire:navigating', unmountReactDemos);
    document.addEventListener('livewire:navigated', mountReactDemos);
}
