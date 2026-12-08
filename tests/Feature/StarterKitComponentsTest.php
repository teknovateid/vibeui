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
