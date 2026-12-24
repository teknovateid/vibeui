<?php

namespace App\Support\ReactDocs;

final class TocComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.toc.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<Toc>',
            'installSlug' => 'toc',
            'heroPreview' => [
                'titleKey' => 'components.toc.hero_preview_title',
                'center' => false,
                'demo' => 'toc-overview',
                'code' => <<<'TSX'
import { Toc } from '@teknovate/vibeui';

export function TocOverview() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div id="toc-react-preview-article" className="md:col-span-2 space-y-4">
        <h4>1. Introduction</h4>
        <h5>1.1 Zero-FOUC Anti-Flicker</h5>
        <h4>2. Custom Heading Exclusions</h4>
      </div>
      <Toc title="Article Outline" selector="#toc-react-preview-article" levels="h4, h5" offset={80} />
    </div>
  );
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.toc.usage.desc',
                'code' => <<<'TSX'
import { Toc } from '@teknovate/vibeui';

export function ArticlePage() {
  return (
    <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
      <main id="article-content" className="lg:col-span-3">
        <h2>Introduction</h2>
        <h3>Quick Setup</h3>
      </main>
      <Toc selector="#article-content" levels="h2, h3" />
    </div>
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'auto-scan',
                    'titleKey' => 'components.toc.sections.auto_scan.title',
                    'descKey' => 'components.toc.sections.auto_scan.desc',
                    'previewTitleKey' => 'components.toc.sections.auto_scan.preview_title',
                    'demo' => 'toc-auto-scan',
                    'code' => <<<'TSX'
import { Toc } from '@teknovate/vibeui';

export function ScopedToc() {
  return <Toc title="Article Outline" selector="#toc-react-preview-article" levels="h4, h5" offset={80} />;
}
TSX,
                ],
                [
                    'id' => 'manual-variants',
                    'titleKey' => 'components.toc.sections.items_variants.title',
                    'descKey' => 'components.toc.sections.items_variants.desc',
                    'previewTitleKey' => 'components.toc.sections.items_variants.preview_title',
                    'demo' => 'toc-variants',
                    'code' => <<<'TSX'
import { Toc, TocLink, type TocItem } from '@teknovate/vibeui';

const items: TocItem[] = [
  { id: 'overview', label: 'Introduction', depth: 1 },
  { id: 'auth-tokens', label: 'Authentication Setup', depth: 2 },
  { id: 'webhooks', label: 'API Token Scopes', depth: 3 },
  { id: 'rate-limits', label: 'Production Checklist', depth: 1 },
];

export function TocVariants() {
  return (
    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Toc title="Default Bordered Rail" collapsible>
        <TocLink href="#toc-r-intro" depth={1} active>Introduction</TocLink>
        <TocLink href="#toc-r-fouc" depth={2}>Authentication Setup</TocLink>
        <TocLink href="#toc-r-ignore" depth={3}>API Token Scopes</TocLink>
        <TocLink href="#api-reference" depth={1}>Production Checklist</TocLink>
      </Toc>
      <Toc title="Borderless (bordered={false})" bordered={false} items={items} />
    </div>
  );
}
TSX,
                ],
            ],
            'props' => [
                ['title', 'string', "'On this page'", 'components.toc.props.title'],
                ['selector', 'string', "'main'", 'components.toc.props.selector'],
                ['levels', 'string', "'h2, h3'", 'components.toc.props.levels'],
                ['offset', 'number', '72', 'components.toc.props.offset'],
                ['collapsible', 'boolean', 'false', 'components.toc.props.collapsible'],
                ['bordered', 'boolean', 'true', 'components.toc.props.bordered'],
                ['items', 'TocItem[]', '—', 'components.toc.props.items'],
                ['children', 'ReactNode', '—', 'components.toc.props.children'],
                ['className', 'string', '—', 'components.toc.props.className'],
            ],
            'propGroups' => [
                [
                    'id' => 'toc-link-props',
                    'titleKey' => 'components.toc.propGroups.link.title',
                    'descKey' => 'components.toc.propGroups.link.desc',
                    'items' => [
                        ['href', 'string', 'required', 'components.toc.propGroups.link.props.href'],
                        ['depth', 'number', '1', 'components.toc.propGroups.link.props.depth'],
                        ['active', 'boolean', 'false', 'components.toc.propGroups.link.props.active'],
                    ],
                ],
                [
                    'id' => 'toc-item-shape',
                    'titleKey' => 'components.toc.propGroups.item.title',
                    'descKey' => 'components.toc.propGroups.item.desc',
                    'headersKey' => 'components.toc.propGroups.item.headers',
                    'items' => [
                        ['TocItem.id', 'string', 'components.toc.propGroups.item.items.id'],
                        ['TocItem.label', 'string', 'components.toc.propGroups.item.items.label'],
                        ['TocItem.depth', 'number', 'components.toc.propGroups.item.items.depth'],
                    ],
                ],
            ],
        ];
    }
}
