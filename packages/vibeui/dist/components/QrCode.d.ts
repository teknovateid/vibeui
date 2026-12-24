import * as React from 'react';
import { type QrErrorLevel } from '../lib/qrcode-engine';
export interface QrCodeProps extends React.HTMLAttributes<HTMLDivElement> {
    value: string;
    size?: number;
    level?: QrErrorLevel;
    color?: string;
    background?: string;
    margin?: number;
    label?: React.ReactNode;
    downloadable?: boolean;
    copyable?: boolean;
}
export declare const QrCode: React.ForwardRefExoticComponent<QrCodeProps & React.RefAttributes<HTMLDivElement>>;
