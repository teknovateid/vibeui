import * as React from 'react';
import { type HighlightTheme } from './Highlight';
export type PreviewTab = 'preview' | 'code';
export type PreviewCanvasTheme = 'auto' | 'light' | 'dark';
export type PreviewViewport = '100%' | '768px' | '375px' | (string & {});
export type PreviewPattern = 'dots' | 'grid' | 'none' | false;
export interface PreviewContentProps extends React.HTMLAttributes<HTMLDivElement> {
    ref?: React.Ref<HTMLDivElement>;
}
export declare function PreviewContent({ className, children, ref, ...rest }: PreviewContentProps): React.JSX.Element;
export declare namespace PreviewContent {
    var displayName: string;
}
export interface PreviewCodeProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    code: string;
    language?: string;
    lang?: string;
    theme?: HighlightTheme;
    lineNumbers?: boolean;
    lines?: boolean;
    copyable?: boolean;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function PreviewCode({ code, language, lang, theme, lineNumbers, lines, copyable, className, ref, ...rest }: PreviewCodeProps): React.JSX.Element;
export declare namespace PreviewCode {
    var displayName: string;
}
export interface PreviewProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'title'> {
    id?: string;
    persist?: boolean;
    title?: React.ReactNode;
    tab?: PreviewTab;
    defaultTab?: PreviewTab;
    onTabChange?: (tab: PreviewTab) => void;
    canvasTheme?: PreviewCanvasTheme;
    defaultCanvasTheme?: PreviewCanvasTheme;
    onCanvasThemeChange?: (theme: PreviewCanvasTheme) => void;
    viewport?: PreviewViewport;
    defaultViewport?: PreviewViewport;
    onViewportChange?: (viewport: PreviewViewport) => void;
    center?: boolean;
    viewports?: boolean;
    themeSwitch?: boolean;
    pattern?: PreviewPattern;
    minHeight?: number | string;
    code?: string | React.ReactNode;
    language?: string;
    lang?: string;
    highlightTheme?: HighlightTheme;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function Preview({ id: providedId, persist, title, tab, defaultTab, onTabChange, canvasTheme, defaultCanvasTheme, onCanvasThemeChange, viewport, defaultViewport, onViewportChange, center, viewports, themeSwitch, pattern, minHeight, code, language, lang, highlightTheme, className, children, ref, ...rest }: PreviewProps): React.JSX.Element;
export declare namespace Preview {
    var displayName: string;
}
