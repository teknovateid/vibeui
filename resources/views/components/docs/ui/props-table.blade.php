@props([
    'items' => [],
    'mode' => 'props', // props, slots, events
    'headers' => null,
])

@php
    $resolvedHeaders = $headers ?? match ($mode) {
        'slots' => [__('docs/common.table.slot'), __('docs/common.table.description')],
        'events' => [__('docs/common.table.event'), __('docs/common.table.payload'), __('docs/common.table.description')],
        default => [__('docs/common.table.prop'), __('docs/common.table.type'), __('docs/common.table.default'), __('docs/common.table.description')],
    };
    $colCount = count($resolvedHeaders);
@endphp

<vibe:table {{ $attributes }}>
    <vibe:table.header>
        @foreach ($resolvedHeaders as $idx => $heading)
            <vibe:table.column class="{{ $idx < $colCount - 1 ? 'whitespace-nowrap' : '' }}">
                {{ $heading }}
            </vibe:table.column>
        @endforeach
    </vibe:table.header>
    <vibe:table.rows>
        @foreach ($items as $row)
            <vibe:table.row>
                @if ($colCount <= 2)
                    <vibe:table.cell class="font-mono font-semibold text-foreground whitespace-nowrap">{{ $row[0] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="text-muted-foreground">{!! \App\Support\DocsText::inline($row[1] ?? '') !!}</vibe:table.cell>
                @elseif ($colCount === 3)
                    <vibe:table.cell class="font-mono font-semibold text-foreground whitespace-nowrap">{{ $row[0] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="font-mono text-xs text-muted-foreground whitespace-nowrap">{{ $row[1] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="text-muted-foreground">{!! \App\Support\DocsText::inline($row[2] ?? '') !!}</vibe:table.cell>
                @else
                    <vibe:table.cell class="font-mono font-semibold text-foreground whitespace-nowrap">{{ $row[0] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="font-mono text-xs text-muted-foreground whitespace-nowrap">{{ $row[1] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="font-mono text-xs text-muted-foreground/80 whitespace-nowrap">{{ $row[2] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="text-muted-foreground">{!! \App\Support\DocsText::inline($row[3] ?? '') !!}</vibe:table.cell>
                @endif
            </vibe:table.row>
        @endforeach
    </vibe:table.rows>
</vibe:table>
