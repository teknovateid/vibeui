<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('renders alert component with default animation false', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain('id="vibe-alert-container"')
        ->toContain('globalAnimation: false')
        ->toContain('getAnimationClass(alert)')
        ->toContain('popAlert(alert)')
        ->toContain('animate-vibe-dismiss-pop');
});

test('renders alert component with custom animation', function () {
    $html = Blade::render('<vibe:alert animation="shake" />');

    expect($html)
        ->toContain("globalAnimation: 'shake'");
});


test('alert docs page returns successful response, full en/id parity, and covers blur, no-blur, sound, mute, and helpers', function () {
    $enKeys = array_keys(\Illuminate\Support\Arr::dot(require lang_path('en/docs/alert.php')));
    $idKeys = array_keys(\Illuminate\Support\Arr::dot(require lang_path('id/docs/alert.php')));
    sort($enKeys);
    sort($idKeys);
    expect($idKeys)->toBe($enKeys);

    foreach (['en', 'id'] as $locale) {
        $response = $this->withSession(['locale' => $locale])->get('/docs/blade/alert');
        $response->assertStatus(200);

        $content = $response->getContent();
        $decoded = html_entity_decode($content, ENT_QUOTES, 'UTF-8');

        expect($content)
            ->toContain('id="usage"')
            ->toContain('id="callback-konfirmasi-cancel"')
            ->toContain('id="background-blur"')
            ->toContain('id="audio-dan-durasi"')
            ->toContain('id="animasi-alert"')
            ->toContain('id="referensi-props"')
            ->toContain('table-fixed')
            ->toContain('vibe-badge vibe-badge-sm')
            ->not->toContain('&#64;vibeAlert')
            ->not->toContain('Js::from')
            ->not->toContain('@js(')
            ->not->toContain('size-9="size-9"')
            ->not->toContain('variant="outline"');

        expect($decoded)
            ->toContain(':blur="false"')
            ->toContain(':sound="false"')
            ->toContain('blur: false')
            ->toContain('sound: false')
            ->toContain('vibeConfirmDelete')
            ->toContain('@vibeAlert')
            ->toContain("animation: 'shake'")
            ->toContain("animation: 'pop'")
            ->toContain("animation: 'pulse'")
            ->toContain("animation: 'wobble'");
    }
});

test('alert component button click handlers use clean method calls without inline try statement', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain('@click="handleClose(alert)"')
        ->toContain('@click="handleConfirm(alert)"')
        ->not->toContain('@click="try');
});

test('renders alert component with backdrop, ambient glow, and bare colored icon for all alert types', function () {
    $html = Blade::render('<vibe:alert :blur="true" />');

    expect($html)
        ->toContain('globalBlur: true')
        ->toContain('hasBackdrop()')
        ->toContain('x-show="hasBackdrop()"')
        ->toContain('getBackdropBlurClass()')
        ->toContain('isBlurEnabled(alert)')
        ->toContain('isAlertCentered(alert)')
        ->toContain('isCenterAmbient(alert)')
        ->toContain('vibe-alert-ambient-halo')
        ->toContain('vibe-alert-ambient-subtle')
        ->toContain('getAmbientClasses(alert)')
        ->toContain("'shadow-2xl': !isBlurEnabled(alert)")
        ->toContain('getIconTypeClass(alert)')
        ->toContain("success: 'text-success'")
        ->toContain("error: 'text-destructive'")
        ->toContain("warning: 'text-warning'")
        ->toContain("info: 'text-info'")
        ->not->toContain('size-16 items-center justify-center rounded-full')
        ->not->toContain('bg-success/15');

    $htmlString = Blade::render('<vibe:alert blur="lg" />');
    expect($htmlString)
        ->toContain("globalBlur: 'lg'")
        ->toContain('getAmbientClasses(alert)');

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    expect($css)
        ->toContain('.vibe-alert.vibe-alert-success')
        ->toContain('.vibe-alert.vibe-alert-error')
        ->toContain('.vibe-alert.vibe-alert-warning')
        ->toContain('.vibe-alert.vibe-alert-info')
        ->toContain('.vibe-alert-ambient-halo')
        ->toContain('.vibe-alert.vibe-alert-ambient')
        ->toContain('.vibe-alert.vibe-alert-ambient-subtle')
        ->not->toContain('box-shadow: inset');
});

test('confirm alert focuses container instead of cancel button so Enter confirms and Esc closes', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain('tabindex="-1"')
        ->toContain('$el.focus({ preventScroll: true })')
        ->not->toContain("querySelector('[vibe\\:alert\\:cancel]")
        ->toContain("if (top.type === 'confirm' || canCloseOutside(top)) handleClose(top);")
        ->toContain('@keydown.enter.window=')
        ->toContain('handleConfirm(top)');
});

test('blade alert queues multiple confirm dialogs instead of dropping them and removes current alert before firing callbacks', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain('queuedConfirmAlerts: []')
        ->toContain('this.queuedConfirmAlerts.push({ ...alert })');

    $handleCloseStart = strpos($html, 'handleClose(alert)');
    $handleConfirmStart = strpos($html, 'handleConfirm(alert)');
    expect($handleCloseStart)->not->toBeFalse()
        ->and($handleConfirmStart)->not->toBeFalse();

    $handleCloseSlice = substr($html, (int) $handleCloseStart, 220);
    $handleConfirmSlice = substr($html, (int) $handleConfirmStart, 220);

    expect(strpos($handleCloseSlice, 'this.remove(alert.id)'))
        ->toBeLessThan(strpos($handleCloseSlice, 'this.executeCallback(action)'));
    expect(strpos($handleConfirmSlice, 'this.remove(alert.id)'))
        ->toBeLessThan(strpos($handleConfirmSlice, 'this.executeCallback(action)'));
});

test('react alert docs include confirm-cancel callback chaining section across EN and ID', function () {
    foreach (['en', 'id'] as $locale) {
        $html = $this->withSession(['locale' => $locale])->get('/docs/react/alert')->assertOk()->getContent();
        expect($html)
            ->toContain('confirm-cancel-callbacks')
            ->toContain('alert-callbacks');
    }
});

test('vibeConfirmDelete uses pop animation and popAlert clears entrance animations to prevent double motion', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain("animation: options.animation !== undefined ? options.animation : 'pop'")
        ->toContain('alert.isEntering = false;')
        ->toContain('alert.isPopping = true;')
        ->toContain("if (alert.isPopping) return '';");
});

test('blade alert uses single-source WAAPI motion without flicker and avoids GPU filter blur on halo', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain('wire:ignore class="vibe-alert-root')
        ->toContain('shouldUseWaapiEntry(alert)')
        ->toContain('if (this.shouldUseWaapiEntry(alert)) return \'\';')
        ->toContain('runEntryMotion($el, alert); $nextTick(')
        ->toContain("halo?.classList?.contains('vibe-alert-ambient-halo')")
        ->toContain('transition-opacity ease-out duration-200')
        ->not->toContain('vibe-alert-backdrop fixed inset-0 bg-black/40 pointer-events-auto transition-all duration-300');

    $css = file_get_contents(resource_path('css/vibe/vibe.css'));
    preg_match('/\.vibe-alert-ambient-halo\s*\{[^}]*\}/s', $css, $haloMatch);
    expect($haloMatch[0] ?? '')
        ->toContain('contain: strict;')
        ->not->toContain('filter: blur(18px)');
});



