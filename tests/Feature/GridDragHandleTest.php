<?php

use Illuminate\Support\Facades\Blade;

test('vibe:grid supports drag-handle="hover", "visible", and "hidden"', function () {
    // 1. Default (card header grip is hover: mobile flex, desktop hover)
    $htmlDefault = Blade::render(
        '<vibe:grid.card title="Card 1" :reorderable="true" />'
    );
    expect($htmlDefault)
        ->toContain('flex md:hidden md:group-hover/header:flex size-7')
        ->toContain('circle cx="9" cy="6"');

    // 2. Visible mode
    $htmlVisible = Blade::render(
        '<vibe:grid.card title="Card 1" :reorderable="true" drag-handle="visible" />'
    );
    expect($htmlVisible)
        ->toContain('class="vibe-drag-handle flex size-7')
        ->toContain('circle cx="9" cy="6"');

    // 3. Hidden mode
    $htmlHidden = Blade::render(
        '<vibe:grid.card title="Card 1" :reorderable="true" drag-handle="hidden" />'
    );
    expect($htmlHidden)
        ->not->toContain('circle cx="9" cy="6"');

    // 4. Boolean :drag-handle="false"
    $htmlFalse = Blade::render(
        '<vibe:grid.card title="Card 1" :reorderable="true" :drag-handle="false" />'
    );
    expect($htmlFalse)
        ->not->toContain('circle cx="9" cy="6"');
});

test('vibe:grid passes drag-handle to nested cards via @aware', function () {
    $html = Blade::render(
        '<vibe:grid drag-handle="hidden">
            <vibe:grid.card title="Card A" :reorderable="true" />
        </vibe:grid>'
    );

    expect($html)
        ->not->toContain('circle cx="9" cy="6"');

    $htmlVisible = Blade::render(
        '<vibe:grid drag-handle="visible">
            <vibe:grid.card title="Card A" :reorderable="true" />
        </vibe:grid>'
    );

    expect($htmlVisible)
        ->toContain('class="vibe-drag-handle flex size-7')
        ->toContain('circle cx="9" cy="6"');
});

test('vibe:grid omits sm:grid-cols-2 utility override so CSS variable grid tracks apply cleanly at desktop', function () {
    $html = Blade::render(
        '<vibe:grid id="grid-cols-regression" :cols="12">
            <vibe:grid.toolbar title="Overview" />
            <vibe:grid.card id="c1" title="Card 1" :colSpan="4" />
            <vibe:grid.card id="c2" title="Card 2" :colSpan="8" />
        </vibe:grid>'
    );

    expect($html)
        ->toContain('vibe-grid-board')
        ->toContain('style="--grid-cols: 12;"')
        ->toContain('vibe-grid-toolbar col-span-full')
        ->toContain('min-w-0')
        ->not->toContain('sm:grid-cols-2')
        ->not->toContain('lg:grid-cols-12');

    $vibeCss = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($vibeCss)
        ->toContain(':where(.vibe-grid-board)')
        ->toContain('grid-template-columns: repeat(var(--grid-cols, 12), minmax(0, 1fr));');
});

