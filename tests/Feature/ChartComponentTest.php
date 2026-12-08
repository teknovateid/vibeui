<?php

declare(strict_types=1);

use App\Livewire\DemoSalesChart;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;

test('renders chart component with canvas and skeleton', function () {
    $html = Blade::render('<vibe:chart id="test-chart" :height="250" />');

    expect($html)
        ->toContain('id="test-chart"')
        ->toContain('vibe:chart')
        ->toContain('vibe-chart')
        ->toContain('vibe-chart-skeleton')
        ->toContain('x-ref="canvas"')
        ->toContain('<canvas')
        ->toContain('min-height: 250px; height: 250px;')
        ->toEndWith("</div>\n");
});

test('renders chart component with sparkline configuration', function () {
    $html = Blade::render('<vibe:chart :sparkline="true" :height="50" />');

    expect($html)
        ->toContain('min-height: 50px; height: 50px;')
        ->toContain('&quot;legend&quot;:{&quot;display&quot;:false}')
        ->toContain('x-ref="canvas"');
});

test('renders chart component with zoom enabled', function () {
    $html = Blade::render('<vibe:chart :zoom="true" />');

    expect($html)
        ->toContain('&quot;zoom&quot;:{&quot;wheel&quot;:{&quot;enabled&quot;:true}')
        ->toContain('x-ref="canvas"');
});

test('renders vertical, horizontal, stacked, radial, scatter, and bubble chart configs', function () {
    $horizontal = Blade::render('<vibe:chart :config="[\'type\' => \'bar\', \'options\' => [\'indexAxis\' => \'y\']]" />');
    $stacked = Blade::render('<vibe:chart :config="[\'type\' => \'bar\', \'options\' => [\'scales\' => [\'x\' => [\'stacked\' => true], \'y\' => [\'stacked\' => true]]]]" />');
    $radar = Blade::render('<vibe:chart type="radar" :data="[\'labels\' => [\'A\', \'B\'], \'datasets\' => [[\'data\' => [10, 20]]]]" />');
    $polar = Blade::render('<vibe:chart type="polarArea" :data="[\'labels\' => [\'A\', \'B\'], \'datasets\' => [[\'data\' => [10, 20]]]]" />');
    $scatter = Blade::render('<vibe:chart type="scatter" :data="[\'datasets\' => [[\'data\' => [[\'x\' => 1, \'y\' => 2]]]]]" />');
    $bubble = Blade::render('<vibe:chart type="bubble" :data="[\'datasets\' => [[\'data\' => [[\'x\' => 1, \'y\' => 2, \'r\' => 6]]]]]" />');

    expect($horizontal)->toContain('&quot;indexAxis&quot;:&quot;y&quot;');
    expect($stacked)->toContain('&quot;stacked&quot;:true');
    expect($radar)->toContain('&quot;type&quot;:&quot;radar&quot;');
    expect($polar)->toContain('&quot;type&quot;:&quot;polarArea&quot;');
    expect($scatter)->toContain('&quot;type&quot;:&quot;scatter&quot;');
    expect($bubble)->toContain('&quot;type&quot;:&quot;bubble&quot;');
});

test('livewire demo sales chart switches period, metric, and horizontal/vertical orientation', function () {
    Livewire::test(DemoSalesChart::class)
        ->assertSet('quarter', 'all')
        ->assertSet('orientation', 'vertical')
        ->assertSet('metric', 'revenue')
        ->set('quarter', 'h1')
        ->assertDispatched('demo-sales-chart-updated')
        ->set('metric', 'orders_count')
        ->assertDispatched('demo-sales-chart-updated')
        ->set('orientation', 'horizontal')
        ->assertDispatched('demo-sales-chart-updated', function (string $name, array $params): bool {
            return ($params['payload']['options']['indexAxis'] ?? null) === 'y';
        });
});

test('forwards aria-label or label prop to canvas role="img" with accessible slot fallback inside canvas', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:chart id="a11y-test-chart" aria-label="Sales distribution chart">
            <table>
                <caption>Sales summary</caption>
                <tbody><tr><td>Q1</td><td>120</td></tr></tbody>
            </table>
        </vibe:chart>
    BLADE);

    $labeled = Blade::render('<vibe:chart id="label-prop-chart" label="Latency percentile chart" />');

    expect($html)
        ->toContain('<canvas')
        ->toContain('role="img"')
        ->toContain('aria-label="Sales distribution chart"')
        ->toContain('<caption>Sales summary</caption>')
        ->toContain('</table>')
        ->and($html)->not->toContain('id="a11y-test-chart" aria-label=')
        ->and($labeled)->toContain('role="img"')
        ->toContain('aria-label="Latency percentile chart"');
});

test('chart docs translations have complete en and id parity and page renders all sections', function () {
    $idTranslations = require lang_path('id/docs/chart.php');
    $enTranslations = require lang_path('en/docs/chart.php');

    $idKeys = array_keys(Arr::dot($idTranslations));
    $enKeys = array_keys(Arr::dot($enTranslations));
    sort($idKeys);
    sort($enKeys);

    expect($idKeys)->toBe($enKeys);

    foreach (['id', 'en'] as $locale) {
        $html = $this->withSession(['locale' => $locale])
            ->get(route('docs.chart.index'))
            ->assertOk()
            ->getContent();

        foreach ([
            'id="cara-penggunaan"',
            'id="metode-pemanggilan"',
            'id="sistem-warna"',
            'id="integrasi-database"',
            'id="bar-chart"',
            'id="line-chart"',
            'id="circular-radial"',
            'id="relational-charts"',
            'id="mixed-sparkline"',
            'id="kustomisasi-skala-tooltip"',
            'id="zoom-pan"',
            'id="states-best-practices"',
            'id="direct-js"',
            'id="skala-chartjs"',
            'id="struktur-data-parsing"',
            'id="plugin-judul-subtitle"',
            'id="animasi-performa"',
            'id="aksesibilitas-chart"',
            'id="referensi-api"',
            'id="demo-livewire-sales-chart"',
            'id="chart-bar-vertical"',
            'id="chart-bar-horizontal"',
            'id="chart-bar-stacked-v"',
            'id="chart-bar-stacked-h"',
            'id="chart-bar-stack-groups"',
            'id="chart-bar-floating"',
            'id="chart-bar-diverging"',
            'id="chart-area-stacked"',
            'id="chart-area-above-below"',
            'id="chart-line-segments-points"',
            'id="chart-gauge-half"',
            'id="chart-pie-multi-series"',
            'id="chart-radar-blade"',
            'id="chart-polar-blade"',
            'id="chart-scatter-demo"',
            'id="chart-bubble-demo"',
            'id="chart-scale-logarithmic"',
            'id="chart-scale-titles-bounds"',
            'id="chart-parsing-objects"',
            'id="chart-plugins-title-subtitle"',
            'id="canvas-plugin-background"',
            'id="canvas-progressive-animation"',
            'id="canvas-decimation-lttb"',
            'id="chart-a11y-accessible"',
        ] as $expectedAttr) {
            expect($html)->toContain($expectedAttr);
        }

        expect($html)
            ->not->toContain('<\vibe:')
            ->not->toContain('</\vibe:')
            ->not->toContain('activeMethod')
            ->not->toContain('barTab')
            ->not->toContain('lineTab')
            ->toContain('VibeChart.update')
            ->toContain('VibeChart.download');

        preg_match_all('/id="(preview-[^"]+-canvas)"/', $html, $previewIds);
        expect(count($previewIds[1]))->toBeGreaterThanOrEqual(35)
            ->and(count($previewIds[1]))->toBe(count(array_unique($previewIds[1])));
    }
});

test('every chart docs preview block contains at most one chart or canvas without tabs', function () {
    foreach (glob(resource_path('views/docs/chart/partials/*.blade.php')) as $partialPath) {
        $source = file_get_contents($partialPath);
        preg_match_all('/<vibe:preview\b.*?>.*?<\/vibe:preview>/s', $source, $previews);

        expect($previews[0])->not->toBeEmpty();

        foreach ($previews[0] as $previewBlock) {
            $withoutCode = preg_replace('/<vibe:preview\.code\b.*?>.*?<\/vibe:preview\.code>/s', '', $previewBlock);
            $chartCount = preg_match_all('/<vibe:chart\b|<canvas\b|<livewire:demo-sales-chart\b/', $withoutCode);

            expect($chartCount)->toBeLessThanOrEqual(1);
        }
    }
});

test('chart js supports axis-aware tooltip, radial dark theme, tick callbacks, and update/download helpers', function () {
    $chartJs = file_get_contents(resource_path('js/vibe/chart.js'));

    expect($chartJs)
        ->toContain("config.options?.indexAxis === 'y'")
        ->toContain("['radar', 'polarArea']")
        ->toContain('syncChartInstanceTheme')
        ->toContain('merged.ticks?.callback')
        ->toContain('options.onClick')
        ->toContain('update(target, nextPayload')
        ->toContain('download(target, filename');
});
