import * as React from 'react';
import { cn } from '../lib/cn';
import { Button } from './Button';
import { generateQrMatrix, type QrErrorLevel } from '../lib/qrcode-engine';

export interface QrCodeProps {
    value: string;
    size?: number;
    level?: QrErrorLevel;
    color?: string;
    background?: string;
    margin?: number;
    label?: React.ReactNode;
    downloadable?: boolean;
    copyable?: boolean;
    className?: string;
}

export function QrCode({
    value,
    size = 180,
    level = 'M',
    color = '#09090b',
    background = '#ffffff',
    margin = 2,
    label,
    downloadable = false,
    copyable = false,
    className,
}: QrCodeProps) {
    const svgRef = React.useRef<SVGSVGElement | null>(null);
    const [copied, setCopied] = React.useState(false);

    const matrix = React.useMemo(() => generateQrMatrix(value, level), [level, value]);
    const count = matrix.length;
    const totalSize = count + margin * 2;

    const pathData = React.useMemo(() => {
        const segments: string[] = [];
        for (let r = 0; r < count; r++) {
            for (let c = 0; c < count; c++) {
                if (matrix[r][c]) {
                    segments.push(`M${c + margin},${r + margin}h1v1h-1z`);
                }
            }
        }
        return segments.join('');
    }, [count, margin, matrix]);

    const handleDownloadSvg = () => {
        const el = svgRef.current;
        if (!el || typeof URL === 'undefined') return;
        const xml = new XMLSerializer().serializeToString(el);
        const blob = new Blob([xml], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'qrcode.svg';
        a.click();
        URL.revokeObjectURL(url);
    };

    const handleCopy = () => {
        if (!value || typeof navigator === 'undefined' || !navigator.clipboard) return;
        navigator.clipboard
            .writeText(value)
            .then(() => {
                setCopied(true);
                window.setTimeout(() => setCopied(false), 1800);
            })
            .catch(() => {});
    };

    return (
        <div className={cn('vibe-qrcode inline-flex flex-col items-center gap-3 border border-border bg-card p-4 shadow-xs', className)}>
            <svg
                ref={svgRef}
                xmlns="http://www.w3.org/2000/svg"
                role="img"
                aria-label={typeof label === 'string' ? label : `QR code for ${value}`}
                viewBox={`0 0 ${totalSize} ${totalSize}`}
                width={size}
                height={size}
                shapeRendering="crispEdges"
                className="rounded-lg border border-border/40 max-w-full h-auto"
            >
                {background !== 'transparent' ? (
                    <rect width={totalSize} height={totalSize} fill={background} />
                ) : null}
                <path d={pathData} fill={color} />
            </svg>

            {label ? <span className="text-xs font-medium text-muted-foreground">{label}</span> : null}

            {downloadable || copyable ? (
                <div className="flex flex-wrap items-center justify-center gap-2">
                    {downloadable ? (
                        <Button type="button" size="xs" variant="secondary" onClick={handleDownloadSvg}>
                            Download SVG
                        </Button>
                    ) : null}
                    {copyable ? (
                        <Button type="button" size="xs" variant="ghost" onClick={handleCopy}>
                            {copied ? 'Copied!' : 'Copy Value'}
                        </Button>
                    ) : null}
                </div>
            ) : null}
        </div>
    );
}
