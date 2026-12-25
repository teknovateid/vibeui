import * as React from 'react';
import { Editor } from '@tiptap/core';
export type DocumentPageFormat = 'A4' | 'Letter' | 'Legal' | 'A5';
export type DocumentOrientation = 'portrait' | 'landscape';
export type DocumentImageMode = 'url' | 'upload' | 'both';
export interface DocumentMargins {
    top: number;
    right: number;
    bottom: number;
    left: number;
}
export interface DocumentEditorHandle {
    readonly editor: Editor | null;
    getHTML: () => string;
    getText: () => string;
    setContent: (html: string) => void;
    exportDocx: (filename?: string) => Promise<void>;
    printPdf: () => void;
    setZoom: (pct: number | '+10' | '-10' | 'reset') => void;
    setFullscreen: (next: boolean) => void;
}
export interface DocumentEditorProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'defaultValue' | 'onChange'> {
    id?: string;
    name?: string;
    value?: string;
    defaultValue?: string;
    onChange?: (html: string) => void;
    onValueChange?: (html: string) => void;
    filename?: string;
    placeholder?: string;
    pageFormat?: DocumentPageFormat;
    orientation?: DocumentOrientation;
    margins?: Partial<DocumentMargins>;
    headerLeft?: string;
    headerRight?: string;
    footerLeft?: string;
    footerCenter?: string;
    footerRight?: string;
    uploadUrl?: string;
    uploadField?: string;
    maxImageSize?: number;
    imageMode?: DocumentImageMode;
    headers?: Record<string, string>;
    onImageUpload?: (file: File) => Promise<string>;
    height?: number | string;
    allowImportDocx?: boolean;
    allowExportDocx?: boolean;
    allowExportPdf?: boolean;
    disabled?: boolean;
    readonly?: boolean;
    readOnly?: boolean;
    ref?: React.Ref<DocumentEditorHandle>;
}
export declare function DocumentEditor({ id, name, value, defaultValue, onChange, onValueChange, filename, placeholder, pageFormat: initialPageFormat, orientation: initialOrientation, margins: initialMargins, headerLeft: initialHeaderLeft, headerRight: initialHeaderRight, footerLeft: initialFooterLeft, footerCenter: initialFooterCenter, footerRight: initialFooterRight, uploadUrl, uploadField, maxImageSize, imageMode, headers, onImageUpload, height, allowImportDocx, allowExportDocx, allowExportPdf, disabled, readonly, readOnly, className, style, ref, ...rest }: DocumentEditorProps): React.JSX.Element;
