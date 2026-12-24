import * as React from 'react';
export type HighlightTheme = 'vibe' | 'github-dark' | 'github-light' | 'dracula' | 'tokyo-night' | 'one-dark' | 'monokai' | 'nord';
export interface HljsLike {
    highlight?: (code: string, opts: {
        language: string;
    }) => {
        value: string;
    };
    highlightAuto?: (code: string) => {
        value: string;
    };
    getLanguage?: (language: string) => unknown;
}
export declare function registerVibeHighlightEngine(engine: HljsLike | null): void;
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
export declare const Highlight: React.ForwardRefExoticComponent<HighlightProps & React.RefAttributes<HTMLDivElement>>;
