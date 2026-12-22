<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('empty component renders semantic markup, icon, title, description, and actions', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:empty title="Belum ada data" description="Tambahkan data baru untuk memulai." icon="search" variant="dashed">
            <x-slot:actions>
                <vibe:button>Tambah Data</vibe:button>
            </x-slot:actions>
        </vibe:empty>
    BLADE);

    expect($html)
        ->toContain('vibe-empty')
        ->toContain('border-dashed')
        ->toContain('Belum ada data')
        ->toContain('Tambahkan data baru untuk memulai.')
        ->toContain('Tambah Data');
});

test('stat component renders KPI value, positive/negative trend badge, and optional href', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:stat
            label="Total Leads"
            value="3.320"
            change="+14.2%"
            trend="up"
            description="vs bulan lalu"
            href="/docs/datatable"
        />
    BLADE);

    expect($html)
        ->toContain('vibe-stat')
        ->toContain('Total Leads')
        ->toContain('3.320')
        ->toContain('+14.2%')
        ->toContain('text-success')
        ->toContain('vs bulan lalu')
        ->toContain('href="/docs/datatable"');
});

test('skeleton component renders accessible busy placeholders for text, circle, and card variants', function () {
    $textHtml = Blade::render('<vibe:skeleton variant="text" :lines="3" />');
    $cardHtml = Blade::render('<vibe:skeleton variant="card" />');

    expect($textHtml)
        ->toContain('vibe-skeleton')
        ->toContain('aria-busy="true"')
        ->toContain('aria-hidden="true"')
        ->toContain('vibe-skeleton-animated');

    expect($cardHtml)
        ->toContain('vibe-skeleton-card')
        ->toContain('aria-busy="true"')
        ->toContain('aria-hidden="true"');

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('prefers-reduced-motion: no-preference')
        ->toContain('forced-colors: active');
});

test('empty component acts as single source of truth across card, grid, chart, grid-list, dynamic-form, and todo', function () {
    $bareHtml = Blade::render('<vibe:empty />');
    $explicitTitleHtml = Blade::render('<vibe:empty title="Custom Only" icon="database" titleTag="p" />');

    expect($bareHtml)
        ->toContain('vibe-empty')
        ->toContain('No data available')
        ->not->toContain('vibe-empty-description');

    expect($explicitTitleHtml)
        ->toContain('<p class="vibe-empty-title')
        ->toContain('Custom Only')
        ->not->toContain('vibe-empty-description');

    $cardHtml = Blade::render('<vibe:card><vibe:card.content><vibe:card.empty /></vibe:card.content></vibe:card>');
    $gridHtml = Blade::render('<vibe:grid><vibe:grid.empty /></vibe:grid>');
    $chartHtml = Blade::render('<vibe:chart.empty :height="220" title="No series" description="Add points." />');
    $gridListHtml = Blade::render('<vibe:grid-list><vibe:grid-list.empty description="Filter empty" /></vibe:grid-list>');
    $dynamicFormHtml = Blade::render('<vibe:dynamic-form.empty title="No rows" description="Click add" />');
    $todoHtml = Blade::render('<vibe:todo.empty title="Inbox zero" description="All done" />');

    expect($cardHtml)
        ->toContain('vibe-card-empty')
        ->toContain('vibe-empty')
        ->toContain('border-0')
        ->toContain('No items in this card');

    expect($gridHtml)
        ->toContain('vibe-grid-empty')
        ->toContain('col-span-full')
        ->toContain('grid-column: 1 / -1')
        ->toContain('vibe-empty')
        ->toContain('No widgets or items yet');

    expect($chartHtml)
        ->toContain('vibe-chart-empty')
        ->toContain('vibe-empty')
        ->toContain('min-height: 220px;')
        ->toContain('No series');

    expect($gridListHtml)
        ->toContain('vibe-grid-list-empty')
        ->toContain('col-span-full')
        ->toContain('vibe-empty');

    expect($dynamicFormHtml)
        ->toContain('vibe-dynamic-form-empty')
        ->toContain('vibe-empty')
        ->toContain('No rows');

    expect($todoHtml)
        ->toContain('vibe-todo-empty')
        ->toContain('vibe-empty')
        ->toContain('Inbox zero');
});

test('renders custom x-slot:icon on vibe:empty and empty wrapper components without duplicate preset icon', function () {
    $directHtml = \Illuminate\Support\Facades\Blade::render(<<<'BLADE'
        <vibe:empty title="Custom" description="Icon slot">
            <x-slot:icon>
                <svg data-custom-empty-icon="direct" viewBox="0 0 24 24"><path d="M12 3l8 4.5v9L12 21z" /></svg>
            </x-slot:icon>
        </vibe:empty>
    BLADE);

    $cardHtml = \Illuminate\Support\Facades\Blade::render(<<<'BLADE'
        <vibe:card.empty>
            <x-slot:icon>
                <svg data-custom-empty-icon="card" viewBox="0 0 24 24"><path d="M12 3l8 4.5v9L12 21z" /></svg>
            </x-slot:icon>
        </vibe:card.empty>
    BLADE);

    expect($directHtml)
        ->toContain('vibe-empty-icon')
        ->toContain('data-custom-empty-icon="direct"')
        ->and(substr_count($directHtml, '<svg'))->toBe(1);

    expect($cardHtml)
        ->toContain('vibe-card-empty')
        ->toContain('vibe-empty-icon')
        ->toContain('data-custom-empty-icon="card"')
        ->and(substr_count($cardHtml, '<svg'))->toBe(1);
});
