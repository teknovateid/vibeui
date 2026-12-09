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

    $colWidths = match (true) {
        $colCount <= 2 => ['w-[24%]', 'w-[76%] min-w-[260px]'],
        $colCount === 3 => ['w-[22%]', 'w-[28%]', 'w-[50%] min-w-[260px]'],
        default => ['w-[18%]', 'w-[34%]', 'w-[12%]', 'w-[36%] min-w-[260px]'],
    };

    $renderTypeCell = static function (?string $raw): string {
        $text = trim((string) $raw);
        if ($text === '') {
            return '<span class="text-muted-foreground/60">—</span>';
        }

        if (str_contains($text, ' | ')) {
            $chips = array_map(
                static fn (string $part): string => '<code class="inline-block px-1.5 py-0.5 rounded bg-muted/80 text-[11px] font-mono text-foreground border border-border/50 leading-snug">'
                    .e(trim($part))
                    .'</code>',
                array_filter(explode(' | ', $text), static fn (string $p): bool => trim($p) !== '')
            );

            return '<div class="flex flex-wrap items-center gap-1">'.implode('', $chips).'</div>';
        }

        return '<span class="font-mono text-xs text-muted-foreground leading-relaxed">'.e($text).'</span>';
    };

    $renderDefaultCell = static function (?string $raw): string {
        $text = trim((string) $raw);
        if ($text === '' || $text === '—') {
            return '<span class="text-muted-foreground/60">—</span>';
        }

        return '<code class="inline-block px-1.5 py-0.5 rounded bg-muted/70 text-[11px] font-mono text-foreground/85 border border-border/50 leading-snug break-words">'
            .e($text)
            .'</code>';
    };
@endphp

<vibe:table containerClass="rounded-lg" {{ $attributes->twMerge(['class' => 'w-full min-w-[740px] table-fixed']) }}>
    <vibe:table.header>
        @foreach ($resolvedHeaders as $idx => $heading)
            <vibe:table.column class="{{ $colWidths[$idx] ?? '' }} whitespace-normal">
                {{ $heading }}
            </vibe:table.column>
        @endforeach
    </vibe:table.header>
    <vibe:table.rows>
        @foreach ($items as $row)
            <vibe:table.row>
                @if ($colCount <= 2)
                    <vibe:table.cell class="w-[24%] align-top font-mono font-semibold text-foreground whitespace-normal [overflow-wrap:anywhere]">{{ $row[0] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="w-[76%] min-w-[260px] align-top text-muted-foreground whitespace-normal break-words">{!! \App\Support\DocsText::inline($row[1] ?? '') !!}</vibe:table.cell>
                @elseif ($colCount === 3)
                    <vibe:table.cell class="w-[22%] align-top font-mono font-semibold text-foreground whitespace-normal [overflow-wrap:anywhere]">{{ $row[0] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="w-[28%] align-top whitespace-normal [overflow-wrap:anywhere]">{!! $renderTypeCell($row[1] ?? '') !!}</vibe:table.cell>
                    <vibe:table.cell class="w-[50%] min-w-[260px] align-top text-muted-foreground whitespace-normal break-words">{!! \App\Support\DocsText::inline($row[2] ?? '') !!}</vibe:table.cell>
                @else
                    <vibe:table.cell class="w-[18%] align-top font-mono font-semibold text-foreground whitespace-normal [overflow-wrap:anywhere]">{{ $row[0] ?? '' }}</vibe:table.cell>
                    <vibe:table.cell class="w-[34%] align-top whitespace-normal [overflow-wrap:anywhere]">{!! $renderTypeCell($row[1] ?? '') !!}</vibe:table.cell>
                    <vibe:table.cell class="w-[12%] align-top whitespace-normal [overflow-wrap:anywhere]">{!! $renderDefaultCell($row[2] ?? '') !!}</vibe:table.cell>
                    <vibe:table.cell class="w-[36%] min-w-[260px] align-top text-muted-foreground whitespace-normal break-words">{!! \App\Support\DocsText::inline($row[3] ?? '') !!}</vibe:table.cell>
                @endif
            </vibe:table.row>
        @endforeach
    </vibe:table.rows>
</vibe:table>
