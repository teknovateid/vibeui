import * as React from 'react';
export type FilepondVariant = 'default' | 'compact' | 'avatar';
export type FilepondSize = 'sm' | 'md' | 'lg';
export type FilepondDragHandle = 'visible' | 'hover' | 'hidden';
export type FilepondIcon = 'cloud' | 'upload' | 'folder' | 'none' | React.ReactNode;
export interface FilepondExistingFile {
    source?: string;
    url?: string;
    key?: string;
    name?: string;
    size?: number;
    type?: string;
}
export interface FilepondItem {
    id: string;
    name: string;
    size: number;
    type: string;
    file?: File;
    source?: string;
    previewUrl?: string;
    isImage: boolean;
    status: 'idle' | 'uploading' | 'done' | 'error';
    progress: number;
    serverKey?: string;
    errorMessage?: string;
}
export interface FilepondProps extends Omit<React.HTMLAttributes<HTMLDivElement>, 'onChange' | 'onError'> {
    label?: React.ReactNode;
    id?: string;
    name?: string;
    description?: React.ReactNode;
    info?: React.ReactNode;
    error?: string | boolean | null;
    errorName?: string;
    wrapperClass?: string;
    title?: string;
    subtitle?: string;
    hint?: string;
    browseLabel?: string;
    buttonText?: string;
    icon?: FilepondIcon;
    variant?: FilepondVariant;
    size?: FilepondSize;
    dashed?: boolean;
    dropHeight?: number | string;
    multiple?: boolean;
    maxFiles?: number;
    maxFileSize?: number | string;
    minFileSize?: number | string;
    maxTotalFileSize?: number | string;
    acceptedFileTypes?: string[] | string;
    accept?: string[] | string;
    imagePreview?: boolean;
    avatar?: boolean;
    existingFiles?: Array<string | FilepondExistingFile>;
    value?: FilepondItem[];
    disabled?: boolean;
    required?: boolean;
    instantUpload?: boolean;
    reorder?: boolean;
    allowReorder?: boolean;
    dragHandle?: FilepondDragHandle;
    dragIndicator?: boolean;
    handle?: FilepondDragHandle;
    onChange?: (items: FilepondItem[]) => void;
    onFilesChange?: (files: File[]) => void;
    onUpload?: (file: File, helpers: {
        onProgress: (pct: number) => void;
    }) => Promise<string | void>;
    onRemove?: (item: FilepondItem) => void;
    onReorder?: (items: FilepondItem[]) => void;
    onError?: (message: string) => void;
    ref?: React.Ref<HTMLDivElement>;
}
export declare function parseFileSizeLimit(limit?: number | string | null): number | null;
export declare function formatFileSize(bytes: number): string;
export declare function matchesAcceptedType(file: File, acceptList: string[]): boolean;
export declare function Filepond({ label, id: providedId, name, description, info, error, errorName, wrapperClass, title, subtitle, hint, browseLabel, buttonText, icon, variant, size, dashed, dropHeight, multiple, maxFiles, maxFileSize, minFileSize, maxTotalFileSize, acceptedFileTypes, accept, imagePreview, avatar, existingFiles, value, disabled, required, instantUpload, reorder, allowReorder, dragHandle, dragIndicator, handle, className, style, onChange, onFilesChange, onUpload, onRemove, onReorder, onError, ref, ...rest }: FilepondProps): React.JSX.Element;
export declare namespace Filepond {
    var displayName: string;
}
