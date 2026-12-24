<?php

namespace App\Support\ReactDocs;

final class PaginationComponentDocs
{
    /**
     * @return array<string, mixed>
     */
    public static function spec(): array
    {
        return [
            'route' => 'docs.react.pagination.index',
            'groupKey' => 'data_nav',
            'secondaryBadge' => '<Pagination>',
            'installSlug' => 'pagination',
            'heroPreview' => [
                'titleKey' => 'components.pagination.hero_preview_title',
                'demo' => 'pagination-overview',
                'code' => <<<'TSX'
import { useState } from 'react';
import { Pagination } from '@teknovate/vibeui';

export function PaginationOverview() {
  const [page, setPage] = useState(2);
  return <Pagination currentPage={page} lastPage={9} total={135} perPage={15} scrollTo={false} onPageChange={setPage} />;
}
TSX,
            ],
            'usage' => [
                'descKey' => 'components.pagination.usage.desc',
                'code' => <<<'TSX'
import { Pagination } from '@teknovate/vibeui';

export function Example({ meta, onPageChange }: { meta: { current_page: number; last_page: number; total: number; per_page: number }; onPageChange: (p: number) => void }) {
  return (
    <Pagination
      currentPage={meta.current_page}
      lastPage={meta.last_page}
      total={meta.total}
      perPage={meta.per_page}
      onPageChange={onPageChange}
    />
  );
}
TSX,
            ],
            'sections' => [
                [
                    'id' => 'scroll-to',
                    'titleKey' => 'components.pagination.sections.labels_scroll.title',
                    'descKey' => 'components.pagination.sections.labels_scroll.desc',
                    'previewTitleKey' => 'components.pagination.sections.labels_scroll.preview_title',
                    'demo' => 'pagination-labels',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Pagination } from '@teknovate/vibeui';

export function LocalizedPagination() {
  const [page, setPage] = useState(2);
  return (
    <Pagination
      currentPage={page}
      lastPage={9}
      total={135}
      perPage={15}
      maxVisible={5}
      scrollTo="#records-container"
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
  );
}
TSX,
                ],
                [
                    'id' => 'modes',
                    'titleKey' => 'components.pagination.sections.modes.title',
                    'descKey' => 'components.pagination.sections.modes.desc',
                    'previewTitleKey' => 'components.pagination.sections.modes.preview_title',
                    'demo' => 'pagination-modes',
                    'code' => <<<'TSX'
import { useState } from 'react';
import { Pagination } from '@teknovate/vibeui';

export function PaginationModes() {
  const [simplePage, setSimplePage] = useState(2);
  const [cursorPage, setCursorPage] = useState(1);

  return (
    <div className="space-y-6">
      <Pagination mode="simple" currentPage={simplePage} lastPage={5} total={50} perPage={10} onPageChange={setSimplePage} />
      <Pagination
        mode="cursor"
        currentPage={cursorPage}
        hasPrevPage={cursorPage > 1}
        hasMorePages={cursorPage < 4}
        onPrevious={() => setCursorPage((p) => Math.max(1, p - 1))}
        onNext={() => setCursorPage((p) => Math.min(4, p + 1))}
      />
    </div>
  );
}
TSX,
                ],
            ],
            'props' => [
                ['currentPage', 'number', 'required', 'components.pagination.props.currentPage'],
                ['lastPage', 'number', '1', 'components.pagination.props.lastPage'],
                ['total', 'number', '—', 'components.pagination.props.total'],
                ['perPage', 'number', '15', 'components.pagination.props.perPage'],
                ['from', 'number', 'auto', 'components.pagination.props.from'],
                ['to', 'number', 'auto', 'components.pagination.props.to'],
                ['mode', "'standard' | 'simple' | 'cursor'", "'standard'", 'components.pagination.props.mode'],
                ['hasMorePages', 'boolean', 'currentPage < lastPage', 'components.pagination.props.hasMorePages'],
                ['hasPrevPage', 'boolean', 'currentPage > 1', 'components.pagination.props.hasPrevPage'],
                ['maxVisible', 'number', '7', 'components.pagination.props.maxVisible'],
                ['scrollTo', 'string | false', 'false', 'components.pagination.props.scrollTo'],
                ['labels', '{ navigation?, showing?, to?, of?, results?, previous?, next?, gotoPage? }', 'English defaults', 'components.pagination.props.labels'],
                ['onPageChange', '(page: number) => void', '—', 'components.pagination.props.onPageChange'],
                ['onPrevious', '() => void', '—', 'components.pagination.props.onPrevious'],
                ['onNext', '() => void', '—', 'components.pagination.props.onNext'],
                ['className', 'string', '—', 'components.pagination.props.className'],
            ],
        ];
    }
}
