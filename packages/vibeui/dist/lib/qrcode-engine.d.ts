/**
 * Standalone ISO/IEC 18004 QR Code matrix generator in strict TypeScript.
 * Adapted directly from Vibe UI's zero-dependency qrcode engine.
 */
export type QrErrorLevel = 'L' | 'M' | 'Q' | 'H';
export declare function generateQrMatrix(text: string, level?: QrErrorLevel): boolean[][];
