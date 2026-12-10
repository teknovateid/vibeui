import * as React from 'react';
import { Badge } from '../../react/components/Badge';
import { Button } from '../../react/components/Button';
import { Card, CardContent, CardHeader, CardTitle } from '../../react/components/Card';
import { Highlight } from '../../react/components/Highlight';
import { Input } from '../../react/components/Input';
import { cn } from '../../react/lib/cn';
import type {
    DocsFoundationPage,
    DocsFoundationSectionSpec,
    DocsLocaleOption,
    DocsUiStrings,
    LocaleCode,
} from '../types';
import { DocsCallout } from '../components/DocsCallout';
import { DocsHero } from '../components/DocsHero';
import { DocsInlineText } from '../components/DocsInlineText';
import { DocsPreview } from '../components/DocsPreview';
import { DocsPropsTable } from '../components/DocsPropsTable';
import { DocsSection } from '../components/DocsSection';

function CatalogSearchBlock({
    catalogSearch,
    onNavigate,
}: {
    catalogSearch: NonNullable<DocsFoundationSectionSpec['catalogSearch']>;
    onNavigate: (url: string) => void;
}) {
    const [query, setQuery] = React.useState('');
    const needle = query.trim().toLowerCase();

    return (
        <div className="space-y-8">
            <div className="max-w-md">
                <Input
                    type="search"
                    value={query}
                    onChange={(e) => setQuery(e.currentTarget.value)}
                    placeholder={catalogSearch.placeholder}
                />
            </div>

            {catalogSearch.groups.map((group) => {
                const visibleItems = needle
                    ? group.items.filter((item) =>
                          `${item.label} ${item.tag} ${item.description}`.toLowerCase().includes(needle),
                      )
                    : group.items;

                return (
                    <div key={group.key} className="space-y-3">
                        <div className="flex items-center justify-between gap-2">
                            <h3 className="text-sm font-semibold text-foreground uppercase tracking-wider">
                                {group.label}
                            </h3>
                            <Badge variant="outline" className="rounded-full font-mono">
                                {visibleItems.length}
                            </Badge>
                        </div>
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            {visibleItems.map((item) => (
                                <a
                                    key={item.route}
                                    href={item.url}
                                    onClick={(event) => {
                                        if (!event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
                                            event.preventDefault();
                                            onNavigate(item.url);
                                        }
                                    }}
                                    className="group flex flex-col justify-between gap-1.5 rounded-xl border border-border bg-card p-4 transition-colors hover:border-primary/50 hover:bg-muted/30"
                                >
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="font-medium text-sm text-foreground group-hover:text-primary transition-colors">
                                            {item.label}
                                        </span>
                                        <Badge variant="outline" className="rounded-full font-mono">
                                            {item.tag}
                                        </Badge>
                                    </div>
                                    <p className="text-xs text-muted-foreground line-clamp-2">{item.description}</p>
                                </a>
                            ))}
                        </div>
                    </div>
                );
            })}
        </div>
    );
}

export function FoundationPage({
    page,
    locale,
    locales,
    ui,
    onNavigate,
    onSwitchLocale,
}: {
    page: DocsFoundationPage;
    locale: LocaleCode;
    locales: DocsLocaleOption[];
    ui: DocsUiStrings;
    onNavigate: (url: string) => void;
    onSwitchLocale: (code: LocaleCode, url: string) => void;
}) {
    const handleSpaClick = (url: string) => (event: React.MouseEvent<HTMLAnchorElement>) => {
        if (!event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            onNavigate(url);
        }
    };

    return (
        <>
            <DocsHero
                hero={page.hero}
                locale={locale}
                locales={locales}
                languageLabel={ui.language}
                onSwitchLocale={onSwitchLocale}
                onNavigate={onNavigate}
            />

            {page.callout ? <DocsCallout callout={page.callout} onNavigate={onNavigate} /> : null}

            {page.sections.map((section) => {
                const hasPreview = Boolean(section.demo);
                const hlColsClass = section.highlightColumns === 2 ? 'grid grid-cols-1 lg:grid-cols-2 gap-4' : 'space-y-4';

                return (
                    <DocsSection
                        key={section.id}
                        id={section.id}
                        title={section.title}
                        description={section.description}
                        copyLinkLabel={ui.copyLink}
                        onNavigate={onNavigate}
                        divider={Boolean(section.divider)}
                    >
                        {section.callout ? (
                            <DocsCallout callout={section.callout} onNavigate={onNavigate} />
                        ) : null}

                        {section.calloutGrid ? (
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {section.calloutGrid.map((co, cIdx) => (
                                    <DocsCallout key={cIdx} callout={co} onNavigate={onNavigate} />
                                ))}
                            </div>
                        ) : null}

                        {section.cards ? (
                            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                                {section.cards.map((card, cIdx) => (
                                    <Card key={cIdx} variant="default">
                                        <CardHeader>
                                            <CardTitle className="text-base">{card.title}</CardTitle>
                                        </CardHeader>
                                        <CardContent className="text-sm text-muted-foreground leading-relaxed">
                                            <DocsInlineText text={card.desc} onNavigate={onNavigate} />
                                        </CardContent>
                                    </Card>
                                ))}
                            </div>
                        ) : null}

                        {section.guideLinks ? (
                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                {section.guideLinks.map((item) => (
                                    <a
                                        key={item.route}
                                        href={item.url}
                                        onClick={handleSpaClick(item.url)}
                                        className="group flex flex-col justify-between gap-2 rounded-xl border border-border bg-card p-4 transition-colors hover:border-primary/50 hover:bg-muted/30"
                                    >
                                        <div className="flex items-start justify-between gap-2">
                                            <span className="font-semibold text-sm text-foreground group-hover:text-primary transition-colors">
                                                {item.label}
                                            </span>
                                            <Badge variant="secondary" className="rounded-full font-mono">
                                                {item.tag}
                                            </Badge>
                                        </div>
                                        <p className="text-xs text-muted-foreground leading-relaxed">{item.description}</p>
                                    </a>
                                ))}
                            </div>
                        ) : null}

                        {section.catalogSearch ? (
                            <CatalogSearchBlock catalogSearch={section.catalogSearch} onNavigate={onNavigate} />
                        ) : null}

                        {section.formControls ? (
                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                {section.formControls.map((ctrl) => (
                                    <a
                                        key={ctrl.route}
                                        href={ctrl.url}
                                        onClick={handleSpaClick(ctrl.url)}
                                        className="flex items-center justify-between gap-2 rounded-xl border border-border bg-card px-3.5 py-2.5 text-sm hover:border-primary/50 hover:bg-muted/30 transition-colors"
                                    >
                                        <span className="font-medium text-foreground">{ctrl.label}</span>
                                        <Badge variant="outline" className="rounded-full font-mono">
                                            {ctrl.tag}
                                        </Badge>
                                    </a>
                                ))}
                            </div>
                        ) : null}

                        {section.liveLayoutDemos ? (
                            <div className="space-y-8">
                                {section.liveLayoutDemos.map((layout) => (
                                    <div key={layout.slug} className="space-y-3">
                                        <div className="flex flex-wrap items-center justify-between gap-3">
                                            <div className="flex flex-wrap items-center gap-2 min-w-0">
                                                <h3 id={`layout-${layout.slug}`} className="text-base font-semibold text-foreground">
                                                    {layout.title}
                                                </h3>
                                                <Badge variant="secondary" className="rounded-full">
                                                    {layout.badge}
                                                </Badge>
                                            </div>
                                            <div className="flex flex-wrap items-center gap-2 shrink-0">
                                                {layout.sourceFiles.map((file) => (
                                                    <Badge key={file} variant="outline" className="font-mono text-[11px]">
                                                        {file}
                                                    </Badge>
                                                ))}
                                                <Button
                                                    variant="secondary"
                                                    size="xs"
                                                    href={layout.liveDemoUrl}
                                                >
                                                    {ui.openLiveDemo}
                                                </Button>
                                            </div>
                                        </div>

                                        <DocsPreview
                                            spec={{
                                                id: `preview-layout-${layout.slug}`,
                                                title: layout.title,
                                                iframeUrl: layout.iframeUrl,
                                                code: layout.code,
                                                codeTabs: layout.codeTabs,
                                                minHeight: '540px',
                                            }}
                                            strings={ui.preview}
                                        />
                                    </div>
                                ))}
                            </div>
                        ) : null}

                        {section.demo ? (
                            <DocsPreview
                                spec={{
                                    id: `preview-${section.id}`,
                                    demo: section.demo,
                                    title: section.previewTitle,
                                    code: section.code ?? '',
                                }}
                                strings={ui.preview}
                            />
                        ) : null}

                        {section.highlights && section.highlights.length > 0 ? (
                            <div className={cn(hlColsClass, hasPreview && 'mt-6')}>
                                {section.highlights.map((hl, hIdx) => (
                                    <div key={hIdx} className="space-y-2.5">
                                        {hl.heading ? (
                                            <h3 className="text-sm font-semibold text-foreground">{hl.heading}</h3>
                                        ) : null}
                                        {hl.caption ? (
                                            <p className="text-xs text-muted-foreground leading-relaxed">
                                                <DocsInlineText text={hl.caption} onNavigate={onNavigate} />
                                            </p>
                                        ) : null}
                                        <Highlight
                                            language={hl.language ?? 'tsx'}
                                            title={hl.title ?? undefined}
                                            lineNumbers={hl.lineNumbers ?? false}
                                            copyMode="icon"
                                            code={hl.code}
                                        />
                                    </div>
                                ))}
                            </div>
                        ) : null}

                        {section.promptExamples ? (
                            <div className="grid grid-cols-1 gap-3">
                                {section.promptExamples.map((prompt, pIdx) => (
                                    <div
                                        key={pIdx}
                                        className="rounded-xl border border-border bg-card px-4 py-3 text-sm text-foreground font-mono"
                                    >
                                        "{prompt}"
                                    </div>
                                ))}
                            </div>
                        ) : null}

                        {section.tables && section.tables.length > 0 ? (
                            <div className={cn('space-y-8', (hasPreview || section.highlights?.length) && 'mt-6')}>
                                {section.tables.map((tbl, tIdx) => (
                                    <div key={tbl.id ?? tIdx} className="space-y-2.5">
                                        {tbl.title ? (
                                            <h3 id={tbl.id} className="text-base font-semibold text-foreground">
                                                <DocsInlineText text={tbl.title} onNavigate={onNavigate} />
                                            </h3>
                                        ) : null}
                                        {tbl.description ? (
                                            <p className="text-xs text-muted-foreground leading-relaxed">
                                                <DocsInlineText text={tbl.description} onNavigate={onNavigate} />
                                            </p>
                                        ) : null}
                                        <DocsPropsTable spec={tbl} tableStrings={ui.table} onNavigate={onNavigate} />
                                    </div>
                                ))}
                            </div>
                        ) : null}
                    </DocsSection>
                );
            })}
        </>
    );
}
