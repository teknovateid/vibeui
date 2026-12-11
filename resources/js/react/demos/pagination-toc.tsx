import * as React from 'react';
import { Button, Pagination, Toc, TocLink, type TocItem } from '../index';

export function PaginationOverviewDemo() {
    const [page, setPage] = React.useState(2);

    return (
        <div className="w-full max-w-2xl">
            <Pagination
                currentPage={page}
                lastPage={9}
                total={135}
                perPage={15}
                scrollTo={false}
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
    const [page, setPage] = React.useState(2);

    return (
        <div id="pagination-scroll-box" className="w-full max-w-2xl space-y-4">
            <p className="text-xs font-medium text-muted-foreground">
                Simulated Paginator Window (135 Total Items)
            </p>
            <Pagination
                currentPage={page}
                lastPage={9}
                total={135}
                perPage={15}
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
            <div className="flex items-center justify-between gap-2">
                <p className="text-xs text-muted-foreground">
                    Tip: Smooth-scrolls `#pagination-scroll-box` into view whenever you switch pages.
                </p>
                <Button size="sm" variant="secondary" onClick={() => setPage(1)}>
                    Reset to Page 1
                </Button>
            </div>
        </div>
    );
}

const SAMPLE_TOC_ITEMS: TocItem[] = [
    { id: 'overview', label: 'Introduction', depth: 1 },
    { id: 'auth-tokens', label: 'Authentication Setup', depth: 2 },
    { id: 'webhooks', label: 'API Token Scopes', depth: 3 },
    { id: 'rate-limits', label: 'Production Checklist', depth: 1 },
];

export function TocOverviewDemo() {
    return (
        <div className="w-full max-w-2xl grid grid-cols-1 md:grid-cols-3 gap-5 items-start">
            <div id="toc-react-preview-article" className="md:col-span-2 space-y-3 rounded-xl border border-border bg-card p-4">
                <h4 id="toc-r-intro" className="text-sm font-semibold text-foreground">
                    1. Introduction
                </h4>
                <p className="text-xs text-muted-foreground leading-relaxed">
                    Automatic DOM scanning collects matching headings cleanly without layout flicker.
                </p>
                <h5 id="toc-r-fouc" className="text-xs font-semibold text-foreground pl-2">
                    1.1 Zero-FOUC Anti-Flicker
                </h5>
                <p className="text-xs text-muted-foreground leading-relaxed pl-2">
                    Deterministic ID assignment ensures outline anchor links work even for unlabeled headings.
                </p>
                <h4 id="toc-r-ignore" className="text-sm font-semibold text-foreground">
                    2. Custom Heading Exclusions
                </h4>
                <p className="text-xs text-muted-foreground leading-relaxed">
                    Elements inside `.vibe-toc-ignore` or `.vibe-preview-frame` are skipped automatically.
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

export function TocAutoScanDemo() {
    return (
        <div className="w-full max-w-xs">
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
    return (
        <div className="w-full max-w-2xl grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
            <Toc title="Default Bordered Rail" collapsible>
                <TocLink href="#toc-r-intro" depth={1} active>
                    Introduction
                </TocLink>
                <TocLink href="#toc-r-fouc" depth={2}>
                    Authentication Setup
                </TocLink>
                <TocLink href="#toc-r-ignore" depth={3}>
                    API Token Scopes
                </TocLink>
                <TocLink href="#api-reference" depth={1}>
                    Production Checklist
                </TocLink>
            </Toc>

            <Toc title="Borderless (bordered={false})" bordered={false} items={SAMPLE_TOC_ITEMS} />
        </div>
    );
}
