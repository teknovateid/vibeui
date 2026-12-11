import * as React from 'react';
import { Button, Pagination, Toc, type TocItem } from '../index';

export function PaginationOverviewDemo() {
    const [page, setPage] = React.useState(2);

    return (
        <div className="w-full max-w-2xl">
            <Pagination
                currentPage={page}
                lastPage={12}
                total={180}
                perPage={15}
                onPageChange={setPage}
            />
        </div>
    );
}

export function PaginationModesDemo() {
    const [simplePage, setSimplePage] = React.useState(2);
    const [cursorPage, setCursorPage] = React.useState(1);

    return (
        <div className="w-full max-w-2xl space-y-6">
            <div className="space-y-2 rounded-xl border border-border bg-card p-4">
                <p className="text-xs font-mono text-muted-foreground">mode=&quot;simple&quot;</p>
                <Pagination
                    mode="simple"
                    currentPage={simplePage}
                    lastPage={5}
                    total={50}
                    perPage={10}
                    onPageChange={setSimplePage}
                />
            </div>

            <div className="space-y-2 rounded-xl border border-border bg-card p-4">
                <p className="text-xs font-mono text-muted-foreground">mode=&quot;cursor&quot; (hasPrevPage / hasMorePages)</p>
                <Pagination
                    mode="cursor"
                    currentPage={cursorPage}
                    hasPrevPage={cursorPage > 1}
                    hasMorePages={cursorPage < 4}
                    onPrevious={() => setCursorPage((p) => Math.max(1, p - 1))}
                    onNext={() => setCursorPage((p) => Math.min(4, p + 1))}
                />
            </div>
        </div>
    );
}

export function PaginationCustomLabelsDemo() {
    const [page, setPage] = React.useState(4);

    return (
        <div id="pagination-scroll-box" className="w-full max-w-2xl space-y-3">
            <Pagination
                currentPage={page}
                lastPage={20}
                total={200}
                perPage={10}
                maxVisible={5}
                scrollTo="#pagination-scroll-box"
                labels={{
                    showing: 'Menampilkan',
                    to: 'sampai',
                    of: 'dari',
                    results: 'entri',
                    previous: 'Sebelumnya',
                    next: 'Berikutnya',
                }}
                onPageChange={setPage}
            />
            <div className="flex items-center justify-end">
                <Button size="xs" variant="secondary" onClick={() => setPage(1)}>
                    Reset to Page 1
                </Button>
            </div>
        </div>
    );
}

const SAMPLE_TOC_ITEMS: TocItem[] = [
    { id: 'overview', label: 'Architecture Overview', depth: 2 },
    { id: 'auth-tokens', label: 'API Token Scopes', depth: 3 },
    { id: 'webhooks', label: 'Webhook Signing', depth: 3 },
    { id: 'rate-limits', label: 'Rate Limiting', depth: 2 },
    { id: 'rollout', label: 'Production Rollout', depth: 2 },
];

export function TocOverviewDemo() {
    return (
        <div className="w-full max-w-2xl grid grid-cols-1 md:grid-cols-3 gap-5 items-start">
            <div id="toc-react-preview-article" className="md:col-span-2 space-y-3 rounded-xl border border-border bg-card p-4">
                <h4 id="toc-r-intro" className="text-sm font-semibold text-foreground">
                    1. Automatic Heading Scan
                </h4>
                <p className="text-xs text-muted-foreground leading-relaxed">
                    Scans headings matching `selector` and `levels`, assigning slug IDs cleanly when omitted.
                </p>
                <h5 id="toc-r-ignore" className="text-xs font-semibold text-foreground pl-2">
                    1.1 Ignoring Demo Headings
                </h5>
                <p className="text-xs text-muted-foreground leading-relaxed pl-2">
                    Elements inside `.vibe-toc-ignore` or `.vibe-preview-frame` are excluded automatically.
                </p>
                <h4 id="toc-r-scroll" className="text-sm font-semibold text-foreground">
                    2. Scrollspy Offset
                </h4>
                <p className="text-xs text-muted-foreground leading-relaxed">
                    Smoothly highlights the active section with configurable top `offset` clearance.
                </p>
            </div>
            <Toc
                title="Article Outline"
                selector="#toc-react-preview-article"
                levels="h4, h5"
                offset={80}
            />
        </div>
    );
}

export function TocItemsVariantsDemo() {
    const [bordered, setBordered] = React.useState(true);

    return (
        <div className="w-full max-w-xl space-y-4">
            <div className="flex flex-wrap gap-2">
                <Button size="xs" variant={bordered ? 'primary' : 'secondary'} onClick={() => setBordered(true)}>
                    bordered=&#123;true&#125;
                </Button>
                <Button size="xs" variant={!bordered ? 'primary' : 'secondary'} onClick={() => setBordered(false)}>
                    bordered=&#123;false&#125;
                </Button>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="rounded-xl border border-border bg-card p-4">
                    <Toc title="Explicit Items" items={SAMPLE_TOC_ITEMS} bordered={bordered} />
                </div>
                <div className="rounded-xl border border-border bg-card p-4">
                    <Toc title="Collapsible Mobile" items={SAMPLE_TOC_ITEMS} collapsible bordered={bordered} />
                </div>
            </div>
        </div>
    );
}
