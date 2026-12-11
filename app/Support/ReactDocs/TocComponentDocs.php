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
                'center' => false,
                'demo' => 'toc-overview',
                'code' => <<<'TSX'
import { Toc } from 'vibeui';

export function TocOverview() {
  return <Toc title="Article Outline" selector="#article-body" levels="h2, h3" offset={80} />;
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.toc.usage.desc',
                'code' => <<<'TSX'
import { Toc } from 'vibeui';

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
                    'id' => 'items-variants',
                    'titleKey' => 'components.toc.sections.items_variants.title',
                    'descKey' => 'components.toc.sections.items_variants.desc',
                    'demo' => 'toc-variants',
                    'code' => <<<'TSX'
import { Toc, type TocItem } from 'vibeui';

const items: TocItem[] = [
  { id: 'overview', label: 'Architecture Overview', depth: 2 },
  { id: 'auth-tokens', label: 'API Token Scopes', depth: 3 },
  { id: 'rate-limits', label: 'Rate Limiting', depth: 2 },
];

export function TocVariants() {
  return <Toc title="Explicit Items" items={items} collapsible bordered />;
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
                ['className', 'string', '—', 'components.toc.props.className'],
            ],
            'propGroups' => [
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
