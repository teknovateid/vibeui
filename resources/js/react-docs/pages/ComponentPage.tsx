import { Highlight } from '../../react/components/Highlight';
import { Tabs, TabsList, TabsPanel, TabsPanels, TabsTrigger } from '../../react/components/Tabs';
import { cn } from '../../react/lib/cn';
import type { DocsComponentPage, DocsLocaleOption, DocsUiStrings, LocaleCode } from '../types';
import { DocsCallout } from '../components/DocsCallout';
import { DocsHero } from '../components/DocsHero';
import { DocsInlineText } from '../components/DocsInlineText';
import { DocsPreview } from '../components/DocsPreview';
import { DocsPropsTable } from '../components/DocsPropsTable';
import { DocsSection } from '../components/DocsSection';

export function ComponentPage({
    page,
    locale,
    locales,
    ui,
    onNavigate,
    onSwitchLocale,
}: {
    page: DocsComponentPage;
    locale: LocaleCode;
    locales: DocsLocaleOption[];
    ui: DocsUiStrings;
    onNavigate: (url: string) => void;
    onSwitchLocale: (code: LocaleCode, url: string) => void;
}) {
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

            {page.callout ? (
                <div>
                    <DocsCallout callout={page.callout} onNavigate={onNavigate} />
                </div>
            ) : null}

            {page.heroPreview ? (
                <DocsPreview spec={page.heroPreview} strings={ui.preview} />
            ) : null}

            {page.installation ? (
                <DocsSection
                    id={page.installation.id}
                    title={page.installation.title}
                    description={page.installation.description}
                    copyLinkLabel={ui.copyLink}
                    onNavigate={onNavigate}
                    divider
                >
                    <Highlight
                        language="bash"
                        title="Terminal"
                        copyMode="icon"
                        code={page.installation.command}
                    />
                </DocsSection>
            ) : null}

            {page.usage ? (
                <DocsSection
                    id={page.usage.id}
                    title={page.usage.title}
                    description={page.usage.description}
                    copyLinkLabel={ui.copyLink}
                    onNavigate={onNavigate}
                    divider
                >
                    <Highlight
                        language={page.usage.language}
                        title={page.usage.codeTitle}
                        copyMode="icon"
                        code={page.usage.code}
                    />
                </DocsSection>
            ) : null}

            {page.sections.map((section) => {
                const hasPreviews = Boolean(section.previews && section.previews.length > 0);
                const hasCodeTabs = Boolean(section.codeTabs && section.codeTabs.length > 0);
                const hasHighlights = Boolean(section.highlights && section.highlights.length > 0);
                const hasTables = Boolean(section.tables && section.tables.length > 0);
                return (
                    <DocsSection
                        key={section.id}
                        id={section.id}
                        title={section.title}
                        description={section.description}
                        copyLinkLabel={ui.copyLink}
                        onNavigate={onNavigate}
                        divider={section.divider !== false}
                    >
                        {section.callout ? (
                            <div className="mb-4">
                                <DocsCallout callout={section.callout} onNavigate={onNavigate} />
                            </div>
                        ) : null}

                        {hasPreviews ? (
                            <div className="space-y-6">
                                {section.previews!.map((preview, pIdx) => (
                                    <DocsPreview
                                        key={preview.id ?? preview.demo ?? pIdx}
                                        spec={preview}
                                        strings={ui.preview}
                                    />
                                ))}
                            </div>
                        ) : null}

                        {hasCodeTabs ? (
                            <div className={cn(hasPreviews && 'mt-6')}>
                                <Tabs defaultValue={section.codeTabs![0].id} variant="pill">
                                    <TabsList>
                                        {section.codeTabs!.map((tab) => (
                                            <TabsTrigger key={tab.id} value={tab.id}>
                                                {tab.label}
                                            </TabsTrigger>
                                        ))}
                                    </TabsList>
                                    <TabsPanels>
                                        {section.codeTabs!.map((tab) => (
                                            <TabsPanel key={tab.id} value={tab.id}>
                                                <div className="space-y-3 pt-1">
                                                    {tab.caption ? (
                                                        <p className="text-xs text-muted-foreground leading-relaxed">
                                                            <DocsInlineText text={tab.caption} onNavigate={onNavigate} />
                                                        </p>
                                                    ) : null}
                                                    <Highlight
                                                        language={tab.language ?? 'tsx'}
                                                        title={tab.title ?? undefined}
                                                        lineNumbers={tab.lineNumbers ?? false}
                                                        maxHeight={tab.maxHeight ?? '380px'}
                                                        copyMode="icon"
                                                        code={tab.code}
                                                    />
                                                </div>
                                            </TabsPanel>
                                        ))}
                                    </TabsPanels>
                                </Tabs>
                            </div>
                        ) : null}

                        {hasHighlights ? (
                            <div className={cn('space-y-4', (hasPreviews || hasCodeTabs) && 'mt-6')}>
                                {section.highlights!.map((hl, hIdx) => (
                                    <div key={hIdx} className="space-y-2">
                                        {hl.caption ? (
                                            <p className="text-xs text-muted-foreground leading-relaxed">
                                                <DocsInlineText text={hl.caption} onNavigate={onNavigate} />
                                            </p>
                                        ) : null}
                                        <Highlight
                                            language={hl.language ?? 'tsx'}
                                            title={hl.title ?? undefined}
                                            lineNumbers={hl.lineNumbers ?? false}
                                            maxHeight={hl.maxHeight}
                                            copyMode="icon"
                                            code={hl.code}
                                        />
                                    </div>
                                ))}
                            </div>
                        ) : null}

                        {hasTables ? (
                            <div className={cn('space-y-6', (hasPreviews || hasCodeTabs || hasHighlights) && 'mt-6')}>
                                {section.tables!.map((tbl, tIdx) => (
                                    <div key={tbl.id ?? tIdx} className="space-y-2.5">
                                        {tbl.title ? (
                                            <h3 className="text-sm font-semibold text-foreground">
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

            {page.apiReference ? (
                <DocsSection
                    id={page.apiReference.id}
                    title={page.apiReference.title}
                    description={page.apiReference.description}
                    copyLinkLabel={ui.copyLink}
                    onNavigate={onNavigate}
                    divider
                >
                    <div className="space-y-8">
                        {page.apiReference.tables.map((tbl, tIdx) => (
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
                </DocsSection>
            ) : null}
        </>
    );
}
