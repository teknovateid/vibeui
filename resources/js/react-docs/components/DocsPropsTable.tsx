import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '../../react/components/Table';
import { cn } from '../../react/lib/cn';
import type { DocsTableSpec, DocsUiStrings } from '../types';
import { DocsInlineText, InlineCodeBadge } from './DocsInlineText';

function renderTypeCell(raw: string | undefined) {
    const text = (raw ?? '').trim();
    if (!text) {
        return <span className="text-muted-foreground/60">—</span>;
    }

    if (text.includes(' | ')) {
        const parts = text
            .split(' | ')
            .map((part) => part.trim())
            .filter(Boolean);
        return (
            <div className="flex flex-wrap items-center gap-1">
                {parts.map((part, idx) => (
                    <InlineCodeBadge key={`${part}-${idx}`} code={part} />
                ))}
            </div>
        );
    }

    return <span className="font-mono text-xs text-muted-foreground leading-relaxed">{text}</span>;
}

function renderDefaultCell(raw: string | undefined) {
    const text = (raw ?? '').trim();
    if (!text || text === '—') {
        return <span className="text-muted-foreground/60">—</span>;
    }

    return <InlineCodeBadge code={text} />;
}

export function DocsPropsTable({
    spec,
    tableStrings,
    onNavigate,
}: {
    spec: DocsTableSpec;
    tableStrings: DocsUiStrings['table'];
    onNavigate?: (url: string) => void;
}) {
    const mode = spec.mode ?? 'props';
    const resolvedHeaders =
        spec.headers && spec.headers.length > 0
            ? spec.headers
            : mode === 'slots'
              ? [tableStrings.slot, tableStrings.description]
              : mode === 'events'
                ? [tableStrings.event, tableStrings.payload, tableStrings.description]
                : [tableStrings.prop, tableStrings.type, tableStrings.default, tableStrings.description];

    const colCount = resolvedHeaders.length;
    const colWidths =
        colCount <= 2
            ? ['w-[24%]', 'w-[76%] min-w-[260px]']
            : colCount === 3
              ? ['w-[22%]', 'w-[28%]', 'w-[50%] min-w-[260px]']
              : ['w-[18%]', 'w-[34%]', 'w-[12%]', 'w-[36%] min-w-[260px]'];

    return (
        <Table wrapperClassName="rounded-lg" className="w-full min-w-[740px] table-fixed">
            <TableHeader>
                <TableRow>
                    {resolvedHeaders.map((heading, idx) => (
                        <TableHead key={`${heading}-${idx}`} className={cn(colWidths[idx], 'whitespace-normal')}>
                            {heading}
                        </TableHead>
                    ))}
                </TableRow>
            </TableHeader>
            <TableBody>
                {spec.items.map((row, rowIdx) => (
                    <TableRow key={rowIdx}>
                        {colCount <= 2 ? (
                            <>
                                <TableCell className="w-[24%] align-top font-mono font-semibold text-foreground whitespace-normal [overflow-wrap:anywhere]">
                                    {row[0] ?? ''}
                                </TableCell>
                                <TableCell className="w-[76%] min-w-[260px] align-top text-muted-foreground whitespace-normal break-words">
                                    <DocsInlineText text={row[1] ?? ''} onNavigate={onNavigate} />
                                </TableCell>
                            </>
                        ) : colCount === 3 ? (
                            <>
                                <TableCell className="w-[22%] align-top font-mono font-semibold text-foreground whitespace-normal [overflow-wrap:anywhere]">
                                    {row[0] ?? ''}
                                </TableCell>
                                <TableCell className="w-[28%] align-top whitespace-normal [overflow-wrap:anywhere]">
                                    {renderTypeCell(row[1])}
                                </TableCell>
                                <TableCell className="w-[50%] min-w-[260px] align-top text-muted-foreground whitespace-normal break-words">
                                    <DocsInlineText text={row[2] ?? ''} onNavigate={onNavigate} />
                                </TableCell>
                            </>
                        ) : (
                            <>
                                <TableCell className="w-[18%] align-top font-mono font-semibold text-foreground whitespace-normal [overflow-wrap:anywhere]">
                                    {row[0] ?? ''}
                                </TableCell>
                                <TableCell className="w-[34%] align-top whitespace-normal [overflow-wrap:anywhere]">
                                    {renderTypeCell(row[1])}
                                </TableCell>
                                <TableCell className="w-[12%] align-top whitespace-normal [overflow-wrap:anywhere]">
                                    {renderDefaultCell(row[2])}
                                </TableCell>
                                <TableCell className="w-[36%] min-w-[260px] align-top text-muted-foreground whitespace-normal break-words">
                                    <DocsInlineText text={row[3] ?? ''} onNavigate={onNavigate} />
                                </TableCell>
                            </>
                        )}
                    </TableRow>
                ))}
            </TableBody>
        </Table>
    );
}
