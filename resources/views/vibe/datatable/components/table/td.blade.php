@aware(['row', 'rowIndex', 'tableName', 'primaryKey', 'isTailwind', 'isBootstrap'])
@props(['column', 'colIndex'])

@php
    $customAttributes = $this->getTdAttributes($column, $row, $colIndex, $rowIndex);
    $pinSide = method_exists($this, 'getColumnPinSide') ? $this->getColumnPinSide($column) : null;
    $rowUrl = $column->isClickable() ? trim((string) $this->getTableRowUrl($row)) : null;
    $rowUrlScheme = $rowUrl ? strtolower((string) parse_url($rowUrl, PHP_URL_SCHEME)) : '';
    $isSafeRowUrl = $rowUrl !== null && $rowUrl !== '' && ((str_starts_with($rowUrl, '/') && ! str_starts_with($rowUrl, '//')) || in_array($rowUrlScheme, ['http', 'https'], true));
    $rowTarget = (string) ($this->getTableRowUrlTarget($row) ?? '_self');
    $safeRowTarget = in_array($rowTarget, ['_self', '_blank', '_parent', '_top', 'navigate'], true) ? $rowTarget : '_self';
@endphp

<td
    wire:key="{{ $tableName . '-table-td-'.$row->{$primaryKey}.'-'.$column->getSlug() }}"
    @if ($pinSide) vibe:datatable:pin="{{ $pinSide }}" @endif
    @if ($isSafeRowUrl)
        @if($safeRowTarget === 'navigate') wire:navigate href="{{ $rowUrl }}"
        @else data-row-url="{{ $rowUrl }}" data-row-target="{{ $safeRowTarget }}" onclick="window.open(this.dataset.rowUrl, this.dataset.rowTarget || '_self')"
        @endif
    @endif
    {{
        $attributes->merge($customAttributes)
            ->class([
                'py-3.5 px-4 align-middle text-sm text-foreground whitespace-nowrap' => ($customAttributes['default'] ?? true),
                "vibe-table-pin-{$pinSide}" => (bool) $pinSide,
                'hidden' => $column && $column->shouldCollapseAlways(),
                'hidden md:table-cell' => $column && $column->shouldCollapseOnMobile(),
                'hidden lg:table-cell' => $column && $column->shouldCollapseOnTablet(),
            ])
            ->except(['default', 'default-styling', 'default-colors'])
    }}
>
    {{ $slot }}
</td>
