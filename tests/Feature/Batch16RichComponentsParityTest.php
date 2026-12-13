<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

test('chart blade forwards aria-describedby, aria-busy, skeleton aria-hidden, and merges style without breaking trailing tag', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:chart
            id="parity-chart"
            label="Quarterly revenue"
            aria-describedby="chart-note"
            style="border-radius: 12px;"
            :height="280"
        >
            <p>Fallback summary table</p>
        </vibe:chart>
    BLADE);

    expect($html)
        ->toContain('id="parity-chart"')
        ->toContain(':aria-busy="loading ? \'true\' : \'false\'"')
        ->toContain('aria-hidden="true" class="vibe-chart-skeleton')
        ->toContain('role="img"')
        ->toContain('aria-label="Quarterly revenue"')
        ->toContain('aria-describedby="chart-note"')
        ->toContain('min-height: 280px; height: 280px; border-radius: 12px;')
        ->toContain('Fallback summary table')
        ->not->toContain('id="parity-chart" aria-describedby=')
        ->toEndWith("</div>\n");

    $chartCss = File::get(resource_path('css/vibe/chart.css'));
    $chartJs = File::get(resource_path('js/vibe/chart.js'));

    expect($chartCss)->toContain('prefers-reduced-motion: reduce');
    expect($chartJs)->toContain('...userTooltip,')
        ->toContain('backgroundColor: tooltipBg,');
});

test('calendar blade renders semantic month rows, live period heading, context menu role, color pressed state, and toolbar keydown', function () {
    app()->setLocale('en');

    $html = Blade::render('<vibe:calendar id="parity-cal" date="2026-12-12" />');

    expect($html)
        ->toContain('aria-live="polite" aria-atomic="true"')
        ->toContain('handleViewToolbarKeydown($event)')
        ->toContain('<div role="row" class="grid grid-cols-7 border-b border-border/60 last:border-b-0">')
        ->toContain(':aria-current="day.isToday ? \'date\' : null"')
        ->toContain(':aria-pressed="eventForm.color === \'primary\' ? \'true\' : \'false\'"')
        ->toContain('role="menu"');

    $calendarJs = File::get(resource_path('js/vibe/calendar.js'));
    expect($calendarJs)
        ->toContain('_ctxOpener')
        ->toContain('closeContextMenu(true)')
        ->toContain('handleViewToolbarKeydown(e)');
});

test('chat blade renders dynamic reaction aria-label, min-w-6 target size, lazy async images, and typing avatar color', function () {
    app()->setLocale('en');

    $attachments = [
        ['name' => 'wireframe.png', 'type' => 'image/png', 'src' => 'https://example.com/wireframe.png'],
    ];

    $html = Blade::render(<<<'BLADE'
        <vibe:chat>
            <vibe:chat.bubble
                position="start"
                name="Sarah"
                :attachments="$attachments"
                :reactions="[['emoji' => '👍', 'count' => 3, 'active' => false]]"
            >
                Review attached
            </vibe:chat.bubble>
            <vibe:chat.typing :avatar="['name' => 'Alex', 'color' => 'info']" />
        </vibe:chat>
    BLADE, ['attachments' => $attachments]);

    expect($html)
        ->toContain('loading="lazy" decoding="async"')
        ->toContain(':aria-label=')
        ->toContain('min-w-6')
        ->toContain('<span aria-hidden="true">👍</span>')
        ->toContain('role="status"');

    $typingBlade = File::get(resource_path('views/vibe/chat/typing.blade.php'));
    expect($typingBlade)->toContain('$avatarColor = $avatarCfg[\'color\'] ?? \'auto\';')
        ->toContain(':color="$avatarColor"');
});

test('todo blade renders live region, search type, IME-safe quick add, progressbar, subtask checkbox role, and group aria-expanded', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:todo id="parity-todo" layout="board" :searchable="true" :checkbox="true">
            <vibe:todo.group name="todo" title="To Do" :collapsible="true" :quick-add="true">
                <vibe:todo.item
                    id="task-1"
                    title="Audit parity"
                    :subtasks="[['id' => 'sub-1', 'title' => 'Check ARIA', 'completed' => true]]"
                >
                    <vibe:todo.subitem :total="4" :completed="2" title="Checklist" />
                </vibe:todo.item>
            </vibe:todo.group>
        </vibe:todo>
    BLADE);

    expect($html)
        ->toContain('vibe:todo:live-region role="status" aria-live="polite" aria-atomic="true"')
        ->toContain('type="search"')
        ->toContain('aria-label="Clear search"')
        ->toContain('aria-expanded="false"')
        ->toContain('aria-expanded="true"')
        ->toContain('$event.isComposing || $event.keyCode === 229')
        ->toContain('role="progressbar"')
        ->toContain('aria-valuenow="50"')
        ->toContain('role="checkbox"');

    $todoJs = File::get(resource_path('js/vibe/todo.js'));
    expect($todoJs)
        ->toContain('e.altKey && (e.key === \'ArrowUp\' || e.key === \'ArrowDown\')')
        ->toContain('announce(message)')
        ->toContain('isInnerButton')
        ->toContain('moveBefore');
});
