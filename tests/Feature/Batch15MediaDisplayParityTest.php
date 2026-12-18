<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;

test('vibe media download proxy validates SSRF, enforces image mime, and streams attachment header', function () {
    $this->get(route('vibe.media.download', ['url' => 'http://127.0.0.1/internal.png']))
        ->assertStatus(403);

    $this->get(route('vibe.media.download', ['url' => 'http://169.254.169.254/latest/meta-data']))
        ->assertStatus(403);

    Http::fake([
        'https://93.184.216.34/page.html' => Http::response('<html>bad</html>', 200, ['Content-Type' => 'text/html']),
        'https://93.184.216.34/matcha.jpg' => Http::response('FAKE_JPEG_BYTES', 200, ['Content-Type' => 'image/jpeg']),
    ]);

    $this->get(route('vibe.media.download', ['url' => 'https://93.184.216.34/page.html']))
        ->assertStatus(415);

    $res = $this->get(route('vibe.media.download', [
        'url' => 'https://93.184.216.34/matcha.jpg',
        'name' => 'matcha-latte',
    ]));

    $res->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg')
        ->assertHeader('Content-Disposition', 'attachment; filename="matcha-latte.jpg"')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $lightboxJs = file_get_contents(resource_path('js/vibe/image-lightbox.js'));
    expect($lightboxJs)
        ->toContain("cache: 'no-store'")
        ->toContain("credentials: 'omit'")
        ->toContain('/vibe-api/media/download')
        ->toContain("a.target = '_blank'")
        ->toContain('handleWheel(e)')
        ->toContain('if (!e.ctrlKey && !e.metaKey) return;');
});

test('blade image follows optimize-image-priority rules, supports zoom focus-visible, and marks decorative icons aria-hidden', function () {
    $lazyHtml = Blade::render('<vibe:image src="/images/photo.jpg" alt="Scenic view" zoom />');

    expect($lazyHtml)
        ->toContain('loading="lazy"')
        ->toContain('decoding="async"')
        ->not->toContain('fetchpriority=')
        ->toContain('focus-visible:ring-2 focus-visible:ring-ring')
        ->toContain('aria-hidden="true" class="vibe-image-skeleton')
        ->toContain('<svg aria-hidden="true" class="size-full"');

    $priorityHtml = Blade::render('<vibe:image src="/images/hero.jpg" alt="Hero" priority />');
    expect($priorityHtml)
        ->toContain('loading="eager"')
        ->toContain('fetchpriority="high"');

    $explicitLowHtml = Blade::render('<vibe:image src="/images/hidden.jpg" alt="Hidden" fetchpriority="low" />');
    expect($explicitLowHtml)->toContain('fetchpriority="low"');

    $lightboxHtml = Blade::render('<vibe:image.lightbox />');
    expect($lightboxHtml)
        ->toContain('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/80')
        ->toContain('<svg aria-hidden="true"');
});

test('blade slider meets 24px indicator targets and includes disabled control focus redirection in JS', function () {
    $html = Blade::render(<<<'BLADE'
        <vibe:slider>
            <vibe:slider.item src="/img/one.jpg" />
            <vibe:slider.item src="/img/two.jpg" />
        </vibe:slider>
    BLADE);

    expect($html)
        ->toContain('min-w-6 min-h-6')
        ->toContain('<nav')
        ->toContain('vibe:slider:indicators="dots"');

    $sliderJs = file_get_contents(resource_path('js/vibe/slider.js'));
    expect($sliderJs)->toContain('redirectDisabledControlFocus');
});

test('blade qrcode avoids dynamic tailwind arbitrary classes, provides accessible copy live region, and adds svg img role', function () {
    $html = Blade::render('<vibe:display.qrcode value="https://example.com" :size="200" label="Scan link" downloadable copyable />');

    expect($html)
        ->toContain('style="max-width: 220px;"')
        ->not->toContain('max-w-[220px]')
        ->toContain('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring')
        ->toContain('role="status" aria-live="polite"')
        ->toContain('<svg aria-hidden="true"');

    $qrJs = file_get_contents(resource_path('js/vibe/qrcode.js'));
    expect($qrJs)
        ->toContain('role="img"')
        ->toContain('aria-label="');
});

test('blade highlight marks line-number gutter and decorative icons aria-hidden with tabular-nums and focus-visible ring', function () {
    $html = Blade::render('<vibe:highlight language="php" title="Example.php" lineNumbers code="echo 1;" />');

    expect($html)
        ->toContain('aria-hidden="true" class="size-3.5 opacity-75 shrink-0"')
        ->toContain('aria-hidden="true" class="vibe-highlight-gutter highlight-gutter')
        ->toContain('tabular-nums')
        ->toContain('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset');
});
