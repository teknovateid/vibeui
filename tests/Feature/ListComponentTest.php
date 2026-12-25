<?php

declare(strict_types=1);

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

test('docs list page renders cleanly with full en/id parity and canonical section order', function () {
    $enLang = require lang_path('en/docs/list.php');
    $idLang = require lang_path('id/docs/list.php');

    expect(array_keys(Arr::dot($enLang)))
        ->toBe(array_keys(Arr::dot($idLang)));

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/list');
        $html = $response->assertStatus(200)->getContent();

        $response->assertSee('php artisan vibe:component list', false);
        $response->assertDontSee('php artisan vibe:install', false);
        $response->assertDontSee('docs/list.', false);
        $response->assertSee('vibe-list', false);

        $installPos = strpos($html, 'id="installation"');
        $usagePos = strpos($html, 'id="usage"');
        $variantsPos = strpos($html, 'id="variants"');
        $sizesPos = strpos($html, 'id="sizes"');
        $markersPos = strpos($html, 'id="markers"');
        $interactivePos = strpos($html, 'id="interactive"');
        $dlPos = strpos($html, 'id="description-list"');
        $emptyPos = strpos($html, 'id="header-empty"');
        $apiPos = strpos($html, 'id="api-reference"');

        expect($installPos)->not->toBeFalse()
            ->and($usagePos)->toBeGreaterThan($installPos)
            ->and($variantsPos)->toBeGreaterThan($usagePos)
            ->and($sizesPos)->toBeGreaterThan($variantsPos)
            ->and($markersPos)->toBeGreaterThan($sizesPos)
            ->and($interactivePos)->toBeGreaterThan($markersPos)
            ->and($dlPos)->toBeGreaterThan($interactivePos)
            ->and($emptyPos)->toBeGreaterThan($dlPos)
            ->and($apiPos)->toBeGreaterThan($emptyPos);
    }
});

test('vibe list renders semantic ul, ol, and dl variants cleanly', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:list as="ol" variant="bordered" size="lg" marker="decimal" hover>
            <vibe:list.header>Steps</vibe:list.header>
            <vibe:list.item href="/settings" active title="Overview" description="Main view" />
            <vibe:list.item disabled title="Locked" />
            <vibe:list.empty title="None" description="Empty state" />
        </vibe:list>
    BLADE);

    expect($html)
        ->toContain('<ol')
        ->toContain('data-variant="bordered"')
        ->toContain('data-size="lg"')
        ->toContain('data-hover="true"')
        ->toContain('list-decimal')
        ->toContain('role="presentation"')
        ->toContain('href="/settings"')
        ->toContain('wire:navigate')
        ->toContain('aria-current="true"')
        ->toContain('aria-disabled="true"')
        ->toContain('vibe-list-empty');

    $dl = Blade::render(<<<'BLADE'
        <vibe:list as="dl">
            <vibe:list.detail label="Region" value="Singapore" />
        </vibe:list>
    BLADE);

    expect($dl)
        ->toContain('<dl')
        ->toContain('<dt')
        ->toContain('Region')
        ->toContain('<dd')
        ->toContain('Singapore');
});
