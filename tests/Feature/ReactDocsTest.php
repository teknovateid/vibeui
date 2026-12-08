<?php

declare(strict_types=1);

use App\Support\DocsCatalog;
use Illuminate\Support\Arr;

test('root url keeps serving 200 and legacy /docs routes redirect cleanly to /docs/livewire', function () {
    $this->get('/')->assertStatus(200);

    $this->get('/docs')->assertRedirect('/docs/livewire');
    $this->get('/docs/button')->assertRedirect('/docs/livewire/button');
    $this->get('/docs/auth/installation')->assertRedirect('/docs/livewire/auth/installation');
});

test('all react catalog routes render 200 in en and id locales without translation leaks or Livewire exclusions', function () {
    $catalog = DocsCatalog::react();

    expect(count($catalog))->toBe(23);

    foreach (['en', 'id'] as $locale) {
        foreach ($catalog as $entry) {
            $response = $this->withSession(['locale' => $locale])->get(route($entry['route']));
            $response->assertStatus(200);

            $html = $response->getContent();
            $visible = preg_replace('#<pre[^>]*>.*?</pre>#is', '', $html);
            $visible = preg_replace('#<code[^>]*>.*?</code>#is', '', $visible);

            expect($visible)->not->toMatch('/\bdocs\/[a-z0-9_-]+\.[a-z0-9_.-]+/i');

            expect($html)
                ->not->toContain('/docs/livewire/datatable')
                ->not->toContain('/docs/react/datatable')
                ->not->toContain('/docs/react/auth');

            $adjacent = DocsCatalog::adjacent($entry['route']);
            if ($adjacent['next']) {
                expect($html)->toContain(route($adjacent['next']['route']));
            }
            if ($adjacent['prev']) {
                expect($html)->toContain(route($adjacent['prev']['route']));
            }
        }
    }
});

test('react docs installation page covers npm/npx and Tera setup without PHP/Composer commands', function () {
    $this->withVite();

    $response = $this->get(route('docs.react.installation'));
    $response->assertStatus(200)
        ->assertSee('npm install vibeui', false)
        ->assertSee('npx vibeui init', false)
        ->assertSee('meta name="color-scheme"', false)
        ->assertSee('react-docs.tsx', false)
        ->assertDontSee('composer require teknovate/vibeui', false)
        ->assertDontSee('php artisan vibe:install', false);
});

test('react docs component previews expose island hooks and separate standalone chart cards', function () {
    $buttonHtml = $this->get(route('docs.react.button.index'))->assertOk()->getContent();
    expect($buttonHtml)
        ->toContain('id="preview-button-variants-wrapper"')
        ->toContain('id="preview-button-sizes-wrapper"')
        ->toContain('id="preview-button-states-wrapper"')
        ->toContain('data-vibe-react-demo="button-variants"')
        ->toContain('data-vibe-react-demo="button-sizes"')
        ->toContain('data-vibe-react-demo="button-states"');

    $alertTsx = file_get_contents(resource_path('js/react/components/Alert.tsx'));
    $sheetTsx = file_get_contents(resource_path('js/react/components/Sheet.tsx'));
    expect($alertTsx)
        ->toContain('open:flex open:flex-col')
        ->not->toMatch("/dialog[^>]+className=\\{cn\\([^)]*'[^']*\\bflex flex-col\\b/s");
    expect($sheetTsx)->toContain('open:flex open:flex-col');

    $chartHtml = $this->get(route('docs.react.chart.index'))->assertOk()->getContent();
    expect($chartHtml)
        ->toContain('data-vibe-react-demo="chart-bar"')
        ->toContain('data-vibe-react-demo="chart-line"')
        ->toContain('data-vibe-react-demo="chart-doughnut"');
});

test('en and id react docs translation files share identical key parity', function () {
    $enKeys = array_keys(Arr::dot(require base_path('lang/en/docs/react.php')));
    $idKeys = array_keys(Arr::dot(require base_path('lang/id/docs/react.php')));

    sort($enKeys);
    sort($idKeys);

    expect($idKeys)->toBe($enKeys);
});
