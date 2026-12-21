<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

test('react datatable query engine and shift drag selection logic pass runtime node assertions', function () {
    $script = <<<'JS'
import assert from 'node:assert/strict';
import { createJiti } from 'jiti';

const jiti = createJiti(import.meta.url);
const qe = await jiti.import('./resources/js/react/components/datatable/query-engine.ts');
const dr = await jiti.import('./resources/js/react/components/datatable/useShiftDragRowSelection.ts');

const rows = [
    { id: 1, name: 'Budi Santoso', email: 'budi@example.com', role: 'admin', score: 95, active: true, joined: '2026-01-15' },
    { id: 2, name: 'Ani Wijaya', email: 'ani@example.com', role: 'editor', score: 10, active: false, joined: '2026-02-20' },
    { id: 3, name: 'Citra Lestari', email: 'citra@example.com', role: 'viewer', score: 2, active: true, joined: '2026-03-10' },
    { id: 4, name: 'Dodi Pratama', email: 'dodi@example.com', role: 'editor', score: 80, active: true, joined: '2026-04-05' },
    { id: 5, name: 'Item 10', email: 'item10@example.com', role: 'viewer', score: 50, active: false, joined: '2026-01-01' },
    { id: 6, name: 'Item 2', email: 'item2@example.com', role: 'admin', score: 50, active: true, joined: '2026-01-02' },
];

const columns = [
    { key: 'id', title: 'ID', sortable: true, sortType: 'number' },
    { key: 'name', title: 'Name', sortable: true, searchable: true },
    { key: 'email', title: 'Email', searchable: true },
    { key: 'role', title: 'Role', sortable: true },
    { key: 'score', title: 'Score', sortable: true, sortType: 'number' },
    { key: 'joined', title: 'Joined', sortable: true, sortType: 'date' },
];

const filters = [
    { key: 'role', type: 'select', label: 'Role', options: [{ label: 'Admin', value: 'admin' }] },
    { key: 'roles_multi', type: 'multi-select', label: 'Roles', options: [{ label: 'Admin', value: 'admin' }, { label: 'Editor', value: 'editor' }], filterFn: (r, v) => Array.isArray(v) && v.includes(r.role) },
    { key: 'name', type: 'text', label: 'Name' },
    { key: 'active', type: 'boolean', label: 'Active' },
    { key: 'joined', type: 'date', label: 'Joined' },
    { key: 'joined_range', type: 'date-range', label: 'Joined Range', filterFn: (r, [s, e]) => (!s || r.joined >= s) && (!e || r.joined <= e) },
    { key: 'score', type: 'number-range', label: 'Score' },
];

// 1. Global search
const searchRes = qe.applyDataTableQuery(rows, columns, filters, {
    search: 'budi',
    columnSearch: {},
    filters: {},
    sorts: [],
    page: 1,
    perPage: 10,
});
assert.deepEqual(searchRes.pagedRows.map((r) => r.id), [1]);

// 1b. Global search fallback when no column sets searchable: true (ignores columns with searchable: false)
const implicitSearchCols = [
    { key: 'name', title: 'Name' },
    { key: 'email', title: 'Email', searchable: false },
];
const implicitResName = qe.applyDataTableQuery(rows, implicitSearchCols, filters, {
    search: 'citra',
    columnSearch: {},
    filters: {},
    sorts: [],
    page: 1,
    perPage: 10,
});
assert.deepEqual(implicitResName.pagedRows.map((r) => r.id), [3]);

const implicitResSkipped = qe.applyDataTableQuery(rows, implicitSearchCols, filters, {
    search: 'citra@example.com',
    columnSearch: {},
    filters: {},
    sorts: [],
    page: 1,
    perPage: 10,
});
assert.deepEqual(implicitResSkipped.pagedRows.map((r) => r.id), []);

// 2. Column search
const colRes = qe.applyDataTableQuery(rows, columns, filters, {
    search: '',
    columnSearch: { email: 'dodi@' },
    filters: {},
    sorts: [],
    page: 1,
    perPage: 10,
});
assert.deepEqual(colRes.pagedRows.map((r) => r.id), [4]);

// 3. All 7 filter types
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { role: 'admin' }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [1, 6],
);
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { roles_multi: ['admin', 'editor'] }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [1, 2, 4, 6],
);
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { name: 'citra' }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [3],
);
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { active: 'false' }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [2, 5],
);
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { joined: '2026-03-10' }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [3],
);
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { joined_range: ['2026-02-01', '2026-03-31'] }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [2, 3],
);
assert.deepEqual(
    qe.applyDataTableQuery(rows, columns, filters, {
        search: '', columnSearch: {}, filters: { score: ['50', '90'] }, sorts: [], page: 1, perPage: 10,
    }).pagedRows.map((r) => r.id),
    [4, 5, 6],
);

// 4. Natural collator sort + multi-sort fallback + numeric & date sort
const naturalItemSort = qe.applyDataTableQuery(rows.slice(4), columns, filters, {
    search: '', columnSearch: {}, filters: {}, sorts: [{ key: 'name', direction: 'asc' }], page: 1, perPage: 10,
});
assert.deepEqual(naturalItemSort.pagedRows.map((r) => r.name), ['Item 2', 'Item 10']);

const numSortDesc = qe.applyDataTableQuery(rows, columns, filters, {
    search: '', columnSearch: {}, filters: {}, sorts: [{ key: 'score', direction: 'desc' }, { key: 'id', direction: 'asc' }], page: 1, perPage: 10,
});
assert.deepEqual(numSortDesc.pagedRows.map((r) => r.id), [1, 4, 5, 6, 2, 3]);

const dateSortAsc = qe.applyDataTableQuery(rows, columns, filters, {
    search: '', columnSearch: {}, filters: {}, sorts: [{ key: 'joined', direction: 'asc' }], page: 1, perPage: 10,
});
assert.deepEqual(dateSortAsc.pagedRows.map((r) => r.id), [5, 6, 1, 2, 3, 4]);

// 5. Pagination & perPage -1 (All)
const page2 = qe.applyDataTableQuery(rows, columns, filters, {
    search: '', columnSearch: {}, filters: {}, sorts: [], page: 2, perPage: 2,
});
assert.deepEqual(page2.pagedRows.map((r) => r.id), [3, 4]);
assert.equal(page2.totalPages, 3);
assert.equal(page2.from, 3);
assert.equal(page2.to, 4);

const allRows = qe.applyDataTableQuery(rows, columns, filters, {
    search: '', columnSearch: {}, filters: {}, sorts: [], page: 3, perPage: -1,
});
assert.equal(allRows.pagedRows.length, 6);
assert.equal(allRows.currentPage, 1);
assert.equal(allRows.totalPages, 1);
assert.equal(allRows.from, 1);
assert.equal(allRows.to, 6);

// 6. Drag selection inclusive range + reverse + deselect + non-selectable skip
const ordered = ['r1', 'r2', 'r3', 'r4', 'r5'];
const selectable = new Set(['r1', 'r2', 'r4', 'r5']); // r3 disabled

const forwardSelect = dr.computeDragRangeSelection({
    orderedKeys: ordered,
    anchorKey: 'r2',
    targetKey: 'r4',
    baseKeys: new Set(['r1']),
    selectMode: true,
    selectableKeys: selectable,
});
assert.deepEqual(forwardSelect.rangeKeys, ['r2', 'r4']);
assert.deepEqual(forwardSelect.nextKeys, ['r1', 'r2', 'r4']);

const reverseDeselect = dr.computeDragRangeSelection({
    orderedKeys: ordered,
    anchorKey: 'r4',
    targetKey: 'r2',
    baseKeys: new Set(['r1', 'r2', 'r4', 'r5']),
    selectMode: false,
    selectableKeys: selectable,
});
assert.equal(reverseDeselect.deselectedAny, true);
assert.deepEqual(reverseDeselect.nextKeys, ['r1', 'r5']);

const backtracked = dr.computeDragRangeSelection({
    orderedKeys: ordered,
    anchorKey: 'r2',
    targetKey: 'r2',
    baseKeys: new Set(['r1', 'r2']),
    selectMode: true,
    selectableKeys: selectable,
});
assert.deepEqual(backtracked.nextKeys, ['r1', 'r2']);
JS;

    $result = Process::path(base_path())->run([
        'node',
        '--input-type=module',
        '-e',
        $script,
    ]);

    expect($result->successful())->toBeTrue("Node runtime assertions failed:\n".$result->errorOutput()."\n".$result->output());
});

test('all react datatable demo components render via react-dom/server without providers or runtime errors', function () {
    $script = <<<'JS'
import assert from 'node:assert/strict';
import React from 'react';
import { renderToStaticMarkup } from 'react-dom/server';
import { createJiti } from 'jiti';

globalThis.React = React;

const jiti = createJiti(import.meta.url, { jsx: true });
const demos = await jiti.import('./resources/js/react/demos/datatable.tsx');

const cases = [
    ['DataTableOverviewDemo', {}],
    ['DataTableVariantDemo', { variant: 'bordered', bordered: true }],
    ['DataTableActionsDemo', {}],
    ['DataTableEditableDemo', {}],
    ['DataTableCollapseAlwaysDemo', {}],
    ['DataTableContextMenuDemo', {}],
    ['DataTableBulkActionsDemo', { mode: 'default' }],
    ['DataTableColumnSearchDemo', { placement: 'secondaryHeader' }],
    ['DataTableColumnSearchDemo', { placement: 'footer' }],
    ['DataTableFiltersDemo', { layout: 'slide-down' }],
    ['DataTableFooterDemo', {}],
    ['DataTableReorderDemo', {}],
    ['DataTablePerformanceLazyDemo', {}],
    ['DataTableServerInertiaDemo', {}],
    ['DataTableFullSpecDemo', {}],
];

for (const [exportName, props] of cases) {
    const Component = demos[exportName];
    assert.equal(typeof Component, 'function', `Expected export ${exportName}`);
    const html = renderToStaticMarkup(React.createElement(Component, props));
    assert.ok(html.length > 100, `Expected non-empty HTML for ${exportName}`);
    if (exportName !== 'DataTablePerformanceLazyDemo') {
        assert.ok(html.includes('search-data'), `Expected search input rendered in ${exportName}`);
    }
}
JS;

    $result = Process::path(base_path())->run([
        'node',
        '--input-type=module',
        '-e',
        $script,
    ]);

    expect($result->successful())->toBeTrue("SSR demo render failed:\n".$result->errorOutput()."\n".$result->output());
});

test('vibeui react datatable docs page renders 200 in en and id with full sections and valid demos', function () {
    $demoRegistry = File::get(resource_path('js/react/demos/index.tsx'));

    $expectedSections = [
        'variants',
        'columns-actions',
        'editable-columns',
        'collapsible-columns',
        'context-menu',
        'bulk-actions',
        'column-search',
        'footer-column-search',
        'filters',
        'footer-calculations',
        'header-as-footer',
        'row-reordering',
        'performance-lazy',
        'server-inertia',
        'full-spec',
        'api-reference',
        'api-datatable-column',
        'api-datatable-editable',
        'api-datatable-slots',
    ];

    $expectedDemos = [
        'datatable-overview',
        'datatable-bordered',
        'datatable-striped',
        'datatable-striped-bordered',
        'datatable-actions',
        'datatable-editable',
        'datatable-collapse-always',
        'datatable-context-menu',
        'datatable-bulk-actions',
        'datatable-bulk-dropdown',
        'datatable-bulk-custom',
        'datatable-column-search',
        'datatable-footer-column-search',
        'datatable-filters',
        'datatable-filters-slidedown',
        'datatable-footer',
        'datatable-header-as-footer',
        'datatable-reorder',
        'datatable-performance-lazy',
        'datatable-server-inertia',
        'datatable-full-spec',
    ];

    foreach ($expectedDemos as $demo) {
        expect($demoRegistry)->toContain("'{$demo}'");
    }

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get(route('docs.react.datatable.index'));
        $response->assertOk();

        $html = $response->getContent();
        $matched = preg_match(
            '/<script\s+id="vibe-react-docs-payload"\s+type="application\/json">(.*?)<\/script>/s',
            $html,
            $captures,
        );
        expect($matched)->toBe(1);

        $payload = json_decode($captures[1], true, 512, JSON_THROW_ON_ERROR);
        $page = $payload['page'];
        $encoded = json_encode($page, JSON_THROW_ON_ERROR);

        expect($encoded)
            ->toContain('DataTable')
            ->toContain('npx vibeui add datatable')
            ->toContain('vibeui')
            ->not->toContain('docs/react.')
            ->not->toContain('/docs/blade/datatable')
            ->not->toContain('variant="outline"');

        $sectionIds = array_merge(
            [$page['installation']['id'], $page['usage']['id'], $page['apiReference']['id']],
            array_column($page['sections'], 'id'),
            array_column($page['apiReference']['tables'], 'id'),
        );
        foreach ($expectedSections as $sectionId) {
            expect($sectionIds)->toContain($sectionId);
        }

        $demos = [$page['heroPreview']['demo']];
        foreach ($page['sections'] as $section) {
            foreach ($section['previews'] ?? [] as $prev) {
                $demos[] = $prev['demo'];
            }
        }
        foreach ($expectedDemos as $demo) {
            expect($demos)->toContain($demo);
        }
    }
});

test('packages vibeui cli installs datatable and editable with all internal dependencies cleanly', function () {
    $tempRoot = sys_get_temp_dir().'/vibeui-cli-test-'.uniqid('', true);
    $installDir = $tempRoot.'/src/vibe';

    try {
        File::ensureDirectoryExists($installDir);

        $dtResult = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'add',
            'datatable',
            '--dir',
            'src/vibe',
        ]);
        expect($dtResult->successful())->toBeTrue($dtResult->errorOutput()."\n".$dtResult->output());

        $expectedFiles = [
            'components/DataTable.tsx',
            'components/datatable/types.ts',
            'components/datatable/query-engine.ts',
            'components/datatable/useShiftDragRowSelection.ts',
            'components/datatable/DataTableToolbar.tsx',
            'components/datatable/DataTableBulkDock.tsx',
            'components/datatable/DataTableCellEditor.tsx',
            'components/datatable/DataTablePagination.tsx',
            'components/datatable/DataTableSkeleton.tsx',
            'components/Alert.tsx',
            'components/Toast.tsx',
            'components/Modal.tsx',
            'components/Editable.tsx',
            'components/Select.tsx',
            'components/DateTime.tsx',
            'components/Dropdown.tsx',
            'components/Checkbox.tsx',
            'components/ChoiceGroup.tsx',
            'components/Button.tsx',
            'components/Field.tsx',
            'components/Input.tsx',
            'components/Card.tsx',
            'hooks/useDialogController.ts',
            'hooks/useVibeShortcut.ts',
            'lib/cn.ts',
        ];

        foreach ($expectedFiles as $relPath) {
            expect(File::exists($installDir.'/'.$relPath))->toBeTrue("Missing installed file: {$relPath}");
        }

        $editDir = $tempRoot.'/src/vibe-editable';
        $editResult = Process::path($tempRoot)->run([
            'node',
            base_path('packages/vibeui/bin/cli.mjs'),
            'add',
            'editable',
            '--dir',
            'src/vibe-editable',
        ]);
        expect($editResult->successful())->toBeTrue($editResult->errorOutput()."\n".$editResult->output());

        foreach ([
            'components/Editable.tsx',
            'components/Button.tsx',
            'components/Select.tsx',
            'components/DateTime.tsx',
            'components/Field.tsx',
            'components/Input.tsx',
        ] as $relPath) {
            expect(File::exists($editDir.'/'.$relPath))->toBeTrue("Missing editable dependency: {$relPath}");
        }
    } finally {
        File::deleteDirectory($tempRoot);
    }
});

test('react datatable sources expose full exports, accessibility hooks, and conform to AGENTS rules', function () {
    $indexTs = File::get(resource_path('js/react/index.ts'));
    $dataTableTsx = File::get(resource_path('js/react/components/DataTable.tsx'));
    $toolbarTsx = File::get(resource_path('js/react/components/datatable/DataTableToolbar.tsx'));
    $bulkDockTsx = File::get(resource_path('js/react/components/datatable/DataTableBulkDock.tsx'));
    $alertTsx = File::get(resource_path('js/react/components/Alert.tsx'));
    $alertContextTs = File::get(resource_path('js/react/lib/alert-context.ts'));
    $toastTsx = File::get(resource_path('js/react/components/Toast.tsx'));
    $vibeCss = File::get(resource_path('css/vibe/vibe.css'));
    $syncedDt = base_path('packages/vibeui/src/components/DataTable.tsx');
    $skillMd = File::get(base_path('.agents/skills/vibeui-react/SKILL.md'));

    expect($indexTs)
        ->toContain('export { DataTable')
        ->toContain('TableSize')
        ->toContain('DataTableDensity')
        ->toContain('applyDataTableQuery')
        ->toContain('useDataTableState')
        ->toContain('computeDragRangeSelection')
        ->toContain('useOptionalVibeAlert')
        ->toContain('useOptionalVibeToast');

    expect($dataTableTsx)
        ->toContain('useOptionalVibeAlert()')
        ->toContain('aria-sort={ariaSort}')
        ->toContain('aria-description="Sortable"')
        ->toContain('role="status"')
        ->toContain('vibe-datatable-drag-select')
        ->not->toContain('variant="outline"');

    expect($bulkDockTsx)
        ->toContain('data-vibe-bulk-toolbar="true"')
        ->not->toContain('variant="outline"');

    expect($toolbarTsx)
        ->toContain('className="flex flex-col gap-3')
        ->not->toContain('variant="outline"');

    expect($alertTsx)->toContain('useOptionalVibeAlert');
    expect($alertContextTs)->toContain('export function useOptionalVibeAlert');
    expect($toastTsx)->toContain('export function useOptionalVibeToast');

    expect($vibeCss)
        ->toContain('.vibe-datatable-dragging')
        ->toContain('.vibe-datatable-highlight-top')
        ->toContain('.vibe-datatable-highlight-bottom')
        ->toContain('.vibe-visually-hidden')
        ->toContain('table.vibe-datatable-drag-select')
        ->toContain('table[vibe\:datatable\:drag-select] tbody tr.vibe-row-drag-selecting');

    expect(File::exists($syncedDt))->toBeTrue();
    expect($skillMd)->toContain('DataTable');
});
