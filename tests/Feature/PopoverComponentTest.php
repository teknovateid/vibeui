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
        $megaMenuPos = strpos($html, 'id="mega-menu"');
        $jsApiPos = strpos($html, 'id="js-api"');
        $apiPos = strpos($html, 'id="api-reference"');

        expect($installPos)->not->toBeFalse()
            ->and($usagePos)->toBeGreaterThan($installPos)
            ->and($placementsPos)->toBeGreaterThan($usagePos)
            ->and($hoverPos)->toBeGreaterThan($placementsPos)
            ->and($megaMenuPos)->toBeGreaterThan($hoverPos)
            ->and($jsApiPos)->toBeGreaterThan($megaMenuPos)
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

test('vibe popover supports compound header, content, footer, and close subcomponents without double wrapping', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:popover id="test-compound" width="w-80">
            <x-slot:trigger>
                <vibe:button variant="secondary">Filters</vibe:button>
            </x-slot:trigger>

            <vibe:popover.header class="flex-row items-start justify-between gap-3">
                <div>
                    <h3>Filter deployments</h3>
                    <p>Narrow down results.</p>
                </div>
                <vibe:popover.close />
            </vibe:popover.header>

            <vibe:popover.content id="test-compound-body" class="space-y-3">
                <p>Compound content</p>
            </vibe:popover.content>

            <vibe:popover.footer>
                <vibe:button variant="secondary" vibe:popover-close>Reset</vibe:button>
                <vibe:button vibe:popover-close>Apply</vibe:button>
            </vibe:popover.footer>
        </vibe:popover>
    BLADE);

    expect($html)
        ->toContain('vibe-popover-header')
        ->toContain('vibe-popover-content')
        ->toContain('id="test-compound-body"')
        ->toContain('vibe-popover-footer')
        ->toContain('vibe-popover-close')
        ->not->toContain('x-ref="body"');

    expect(substr_count($html, 'class="vibe-popover-content'))->toBe(1);
});

test('vibe popover renders floating close button when closeButton is set with compound slots', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:popover id="test-compound-close" closeButton>
            <x-slot:trigger>
                <vibe:button variant="secondary">Open</vibe:button>
            </x-slot:trigger>

            <vibe:popover.header>
                <h3>Heading</h3>
            </vibe:popover.header>

            <vibe:popover.content>
                <p>Body</p>
            </vibe:popover.content>
        </vibe:popover>
    BLADE);

    expect($html)
        ->toContain('vibe-popover-close')
        ->toContain('vibe:popover-close="test-compound-close"')
        ->toContain('absolute top-2.5 inset-e-2.5 z-20')
        ->not->toContain('x-ref="body"');
});

test('asset publisher maps popover component to popover.js', function () {
    expect(AssetPublisher::COMPONENT_ASSET_MAP['popover'] ?? null)
        ->toBe(['js' => ['popover.js']]);
});
