<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

test('vibe:stat renders area, line, and bar inline SVG sparklines with accessible labels', function () {
    $area = Blade::render('<vibe:stat label="Revenue" value="$48,920" trend="up" :chart="[10, 20, 15, 30]" chartType="area" />');
    expect($area)
        ->toContain('vibe-stat-chart')
        ->toContain('text-success')
        ->toContain('<linearGradient')
        ->toContain('vector-effect="non-scaling-stroke"')
        ->toContain('role="img"')
        ->toContain('aria-label="Revenue chart"');

    $line = Blade::render('<vibe:stat label="Latency" value="38 ms" trend="down" :chart="[50, 42, 38]" chartType="line" chartLabel="Latency trend" />');
    expect($line)
        ->toContain('text-destructive')
        ->not->toContain('<linearGradient')
        ->toContain('aria-label="Latency trend"');

    $bar = Blade::render('<vibe:stat label="Signups" value="1,482" :chart="[5, 5, 5]" chartType="bar" chartColor="primary" />');
    expect($bar)
        ->toContain('text-primary')
        ->toContain('<rect')
        ->and(substr_count($bar, '<rect'))->toBe(3);

    $tooShort = Blade::render('<vibe:stat label="Single" value="1" :chart="[42]" />');
    expect($tooShort)->not->toContain('vibe-stat-chart')->not->toContain('<svg');
});

test('stat docs pages render in EN and ID with i18n parity and chart section', function () {
    foreach (['docs/stat.php', 'docs/react/overlays.php'] as $rel) {
        $en = array_keys(Arr::dot(require lang_path("en/{$rel}")));
        $id = array_keys(Arr::dot(require lang_path("id/{$rel}")));
        sort($en);
        sort($id);
        expect($id)->toBe($en);
    }

    foreach (['en', 'id'] as $locale) {
        $this->withSession(['locale' => $locale])
            ->get('/docs/blade/stat')
            ->assertOk()
            ->assertSee('id="chart"', false)
            ->assertSee('vibe-stat-chart', false);

        $this->withSession(['locale' => $locale])
            ->get('/docs/react/stat')
            ->assertOk();
    }
});
