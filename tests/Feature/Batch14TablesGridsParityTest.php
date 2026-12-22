<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

test('blade table includes scope="col", aria-description="Sortable", aria-hidden icons, and collator/data-value sorting in table.js', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:table caption="Invoices">
            <vibe:table.header>
                <vibe:table.column :sortable="true" :sorted="true" direction="asc">Amount</vibe:table.column>
                <vibe:table.column>Note</vibe:table.column>
            </vibe:table.header>
            <vibe:table.rows>
                <vibe:table.empty />
            </vibe:table.rows>
        </vibe:table>
    BLADE);

    expect($html)
        ->toContain('scope="col"')
        ->toContain('aria-description="Sortable"')
        ->toContain('<span class="inline-flex shrink-0" aria-hidden="true">')
        ->toContain('<svg aria-hidden="true" vibe:table:sort-icon="asc"')
        ->toContain('vibe-empty-icon')
        ->toContain('<svg aria-hidden="true"');

    $tableJs = File::get(resource_path('js/vibe/table.js'));
    expect($tableJs)
        ->toContain('const TABLE_TEXT_COLLATOR = new Intl.Collator')
        ->toContain('cell.dataset.value')
        ->toContain("querySelector('time[datetime]')")
        ->toContain("rows.length + ' rows'");
});

test('blade datatable partials enforce region container, scope="col", aria-sort, aria-description="Sortable", focus-visible rings, and aria-hidden SVGs', function () {
    $tableBlade = File::get(resource_path('views/vibe/datatable/components/table.blade.php'));
    $thBlade = File::get(resource_path('views/vibe/datatable/components/table/th.blade.php'));
    $sortIconsBlade = File::get(resource_path('views/vibe/datatable/components/table/th/sort-icons.blade.php'));
    $emptyBlade = File::get(resource_path('views/vibe/datatable/components/table/empty.blade.php'));

    expect($tableBlade)
        ->toContain("'role' => 'region'")
        ->toContain("'tabindex' => '0'")
        ->toContain('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring');

    expect($thBlade)
        ->toContain('scope="col"')
        ->toContain('aria-sort="{{ $direction === \'asc\' ? \'ascending\' : \'descending\' }}"')
        ->toContain('aria-description="Sortable"')
        ->toContain('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring');

    expect($sortIconsBlade)
        ->toContain('aria-hidden="true"')
        ->toContain('<svg aria-hidden="true"');

    expect($emptyBlade)
        ->toContain('<vibe:empty');

    $emptyCoreBlade = File::get(resource_path('views/vibe/empty/index.blade.php'));
    expect($emptyCoreBlade)
        ->toContain('vibe-empty-icon')
        ->toContain('<svg aria-hidden="true"');
});

test('blade grid and grid-list include aria-hidden decorative icons and explicit aria-pressed state', function () {
    $gridHtml = Blade::render(<<<'BLADE'
        <vibe:grid :cols="12">
            <vibe:grid.toolbar title="KPIs" />
            <vibe:grid.card title="Revenue" :col-span="4">Card Body</vibe:grid.card>
        </vibe:grid>
    BLADE);

    expect($gridHtml)
        ->toContain('vibe-grid-resize-handle')
        ->toContain('aria-hidden="true"')
        ->toContain('vibe-grid-toolbar');

    $gridListHtml = Blade::render(<<<'BLADE'
        <vibe:grid-list id="orders-gl" default-layout="grid" title="Orders">
            <vibe:grid-list.empty />
        </vibe:grid-list>
    BLADE);

    $gridListSource = file_get_contents(resource_path('views/vibe/grid-list/index.blade.php'));

    expect($gridListHtml)
        ->toContain('aria-pressed="true"')
        ->toContain('aria-pressed="false"')
        ->toContain("x-bind:aria-pressed=\"layout === 'grid' ? 'true' : 'false'\"")
        ->toContain('vibe-empty-icon')
        ->toContain('<svg aria-hidden="true"');

    expect($gridListSource)
        ->toContain("btnGrid.setAttribute('aria-pressed'")
        ->toContain("btnList.setAttribute('aria-pressed'");
});
