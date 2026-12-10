@aware(['tableName', 'primaryKey', 'isTailwind', 'isBootstrap'])
@props(['row', 'rowIndex'])

@if ($this->collapsingColumnsAreEnabled && $this->hasCollapsedColumns)
    @php
        $customAttributes = $this->getTrAttributes($row, $rowIndex);
        $detailsRowId = "{$tableName}-row-{$row->{$primaryKey}}-collapsed-contents";
    @endphp
    <tr
        id="{{ $detailsRowId }}"
        x-data="{ isOpen: false }"
        x-on:toggle-row-content.window="if ($event.detail.tableName === '{{ $tableName }}' && $event.detail.row === {{ $rowIndex }}) { isOpen = typeof $event.detail.open === 'boolean' ? $event.detail.open : !isOpen; }"
        {{
            $attributes->merge([
                    'wire:loading.class.delay' => 'opacity-50',
                    'wire:key' => $detailsRowId,
                ])
                ->merge($customAttributes)
                ->class([
                    'hidden vibe-datatable-collapsed-row bg-muted/30 dark:bg-muted/20 text-foreground transition-colors' => ($isTailwind && ($customAttributes['default'] ?? true)),
                    'd-none' => ($isBootstrap && ($customAttributes['default'] ?? true)),
                ])
                ->except(['default', 'default-styling', 'default-colors'])
        }}
        :class="{ '{{ $isBootstrap ? 'd-none' : 'hidden' }}': !isOpen }"
    >
        <td colspan="{{ $this->getColspanCount }}" class="px-4 py-3.5 sm:px-6 text-left align-top">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-3">
                @foreach($this->getCollapsedColumnsForContent as $colIndex => $column)
                    <div
                        wire:key="{{ $tableName }}-row-{{ $row->{$primaryKey} }}-collapsed-contents-{{ $colIndex }}"
                        @class([
                            'min-w-0',
                            'block' => $isTailwind && $column->shouldCollapseAlways(),
                            'block md:hidden' => $isTailwind && !$column->shouldCollapseAlways() && !$column->shouldCollapseOnTablet() && $column->shouldCollapseOnMobile(),
                            'block lg:hidden' => $isTailwind && !$column->shouldCollapseAlways() && $column->shouldCollapseOnTablet(),
                        ])
                    >
                        <dt class="text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">
                            {{ $column->getTitle() }}
                        </dt>
                        <dd class="mt-0.5 text-sm text-foreground whitespace-normal break-words">
                            @if($column->isHtml())
                                {!! $column->setIndexes($rowIndex, $colIndex)->renderContents($row) !!}
                            @else
                                {{ $column->setIndexes($rowIndex, $colIndex)->renderContents($row) }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </td>
    </tr>
@endif
