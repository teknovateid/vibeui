<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Teknovate\VibeUi\Support\AssetPublisher;

test('docs tooltip page renders cleanly with full en/id parity and canonical section order', function () {
    $enLang = require lang_path('en/docs/tooltip.php');
    $idLang = require lang_path('id/docs/tooltip.php');

    expect(array_keys(Arr::dot($enLang)))
        ->toBe(array_keys(Arr::dot($idLang)));

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/tooltip');
        $html = $response->assertStatus(200)->getContent();

        $response->assertSee('php artisan vibe:component tooltip', false);
        $response->assertDontSee('php artisan vibe:install', false);
        $response->assertDontSee('docs/tooltip.', false);
        $response->assertSee('vibe:tooltip', false);

        $installPos = strpos($html, 'id="installation"');
        $usagePos = strpos($html, 'id="usage"');
        $positionsPos = strpos($html, 'id="positions"');
        $variantsPos = strpos($html, 'id="variants"');
        $toggletipPos = strpos($html, 'id="toggletip"');
        $attrPos = strpos($html, 'id="attribute-mode"');
        $apiPos = strpos($html, 'id="api-reference"');

        expect($installPos)->not->toBeFalse()
            ->and($usagePos)->toBeGreaterThan($installPos)
            ->and($positionsPos)->toBeGreaterThan($usagePos)
            ->and($variantsPos)->toBeGreaterThan($positionsPos)
            ->and($toggletipPos)->toBeGreaterThan($variantsPos)
            ->and($attrPos)->toBeGreaterThan($toggletipPos)
            ->and($apiPos)->toBeGreaterThan($attrPos);
    }
});

test('vibe tooltip renders plain attribute mode and toggletip rich mode cleanly', function () {
    $plain = Blade::render(<<<'BLADE'
        <vibe:tooltip text="Save changes" position="bottom" variant="surface">
            <vibe:button variant="secondary">Save</vibe:button>
        </vibe:tooltip>
    BLADE);

    expect($plain)
        ->toContain('vibe:tooltip="Save changes"')
        ->toContain('vibe:tooltip:position="bottom"')
        ->toContain('vibe:tooltip:variant="surface"')
        ->not->toContain('role="tooltip"');

    $toggle = Blade::render(<<<'BLADE'
        <vibe:tooltip id="tip-help" toggletip variant="surface" text="Extra context">
            <vibe:button variant="ghost" size="icon-xs" aria-label="Help">?</vibe:button>
        </vibe:tooltip>
    BLADE);

    expect($toggle)
        ->toContain('vibe:tooltip:target="tip-help"')
        ->toContain('vibe:tooltip:toggletip')
        ->toContain('aria-expanded="false"')
        ->toContain('popover="hint"')
        ->toContain('role="tooltip"')
        ->toContain('data-toggletip')
        ->toContain('Extra context');
});

test('migrated high-visibility controls use vibe:tooltip without duplicate native title', function () {
    $topbar = Blade::render('<x-docs.layouts.topbar><div>Content</div></x-docs.layouts.topbar>');
    expect($topbar)->toContain('vibe:tooltip="Menu"')
        ->not->toContain('title="Menu"');

    $clipboard = Blade::render('<vibe:clipboard value="abc-123" />');
    expect($clipboard)->toContain('vibe:tooltip=');

    $highlight = Blade::render('<vibe:highlight language="js" title="Demo" code="console.log(1);" />');
    expect($highlight)->toContain('vibe:tooltip=')
        ->not->toContain('x-bind:title=');
});

test('asset publisher registers tooltip.js as core asset and component asset', function () {
    expect(AssetPublisher::CORE_JS_FILES)->toContain('tooltip.js')
        ->and(AssetPublisher::COMPONENT_ASSET_MAP['tooltip'] ?? null)->toBe(['js' => ['tooltip.js']]);
});
