<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use Teknovate\VibeUi\Support\AssetPublisher;

test('docs popover page renders cleanly with full en/id parity and canonical section order', function () {
    $enLang = require lang_path('en/docs/popover.php');
    $idLang = require lang_path('id/docs/popover.php');

    expect(array_keys(Arr::dot($enLang)))
        ->toBe(array_keys(Arr::dot($idLang)));

    foreach ($enLang['api']['main_props'] as $row) {
        expect($row)->toHaveCount(4)
            ->and($row[0])->not->toContain(' / ');
    }
    foreach ($idLang['api']['main_props'] as $row) {
        expect($row)->toHaveCount(4)
            ->and($row[0])->not->toContain(' / ');
    }

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/popover');
        $html = $response->assertStatus(200)->getContent();

        $response->assertSee('php artisan vibe:component popover', false);
        $response->assertDontSee('php artisan vibe:install', false);
        $response->assertDontSee('docs/popover.', false);
        $response->assertSee('vibe-popover', false);
        $response->assertSee('window.VibePopover', false);
        $response->assertSee('$vibe.popover', false);
        $response->assertSee('vibe:popover-close', false);

        $installPos = strpos($html, 'id="installation"');
        $usagePos = strpos($html, 'id="usage"');
        $placementsPos = strpos($html, 'id="placements"');
        $hoverPos = strpos($html, 'id="hover-bare"');
        $jsApiPos = strpos($html, 'id="js-api"');
        $apiPos = strpos($html, 'id="api-reference"');

        expect($installPos)->not->toBeFalse()
            ->and($usagePos)->toBeGreaterThan($installPos)
            ->and($placementsPos)->toBeGreaterThan($usagePos)
            ->and($hoverPos)->toBeGreaterThan($placementsPos)
            ->and($jsApiPos)->toBeGreaterThan($hoverPos)
            ->and($apiPos)->toBeGreaterThan($jsApiPos);
    }
});

test('vibe popover renders accessible click mode without menu role', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:popover id="test-click" title="Filter" description="Choose status" position="top-start" width="w-80" arrow closeButton>
            <x-slot:trigger>
                <vibe:button variant="secondary">Open</vibe:button>
            </x-slot:trigger>
            <p>Panel content</p>
            <x-slot:footer>
                <vibe:button vibe:popover-close>Done</vibe:button>
            </x-slot:footer>
        </vibe:popover>
    BLADE);

    expect($html)
        ->toContain('id="test-click"')
        ->toContain('id="test-click-panel"')
        ->toContain('data-placement="top"')
        ->toContain('w-80')
        ->toContain('aria-controls="test-click-panel"')
        ->toContain(':aria-expanded="open ? \'true\' : \'false\'"')
        ->toContain('aria-labelledby="test-click-title"')
        ->not->toContain('aria-haspopup="menu"')
        ->not->toContain('role="menu"')
        ->toContain('vibe-popover-arrow')
        ->toContain('vibe:popover-close="test-click"')
        ->toContain('Done');
});

test('vibe popover renders hover and bare mode cleanly', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:popover id="test-hover" hover bare title="Ignored" position="right">
            <x-slot:trigger>
                <vibe:button variant="ghost">@nadia</vibe:button>
            </x-slot:trigger>
            <div class="p-4">Profile card</div>
            <x-slot:footer>
                <span>Ignored footer</span>
            </x-slot:footer>
        </vibe:popover>
    BLADE);

    expect($html)
        ->toContain('aria-describedby="test-hover-panel"')
        ->toContain('role="tooltip"')
        ->toContain('data-placement="right"')
        ->toContain('Profile card')
        ->not->toContain('aria-expanded=')
        ->not->toContain('Ignored')
        ->not->toContain('Ignored footer');
});

test('asset publisher maps popover component to popover.js', function () {
    expect(AssetPublisher::COMPONENT_ASSET_MAP['popover'] ?? null)
        ->toBe(['js' => ['popover.js']]);
});
