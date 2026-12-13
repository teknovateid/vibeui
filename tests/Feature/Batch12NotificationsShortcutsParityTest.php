<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

test('blade alert includes aria-hidden icons, focus restoration, focus timer pause/resume, dynamic aria-modal, and destructive confirm styling', function () {
    $html = Blade::render('<vibe:alert />');

    expect($html)
        ->toContain("success: `<svg aria-hidden='true'")
        ->toContain("error: `<svg aria-hidden='true'")
        ->toContain("confirm: `<svg aria-hidden='true'")
        ->toContain("warning: `<svg aria-hidden='true'")
        ->toContain("info: `<svg aria-hidden='true'")
        ->toContain('_previousFocus: null')
        ->toContain('restorePreviousFocus()')
        ->toContain('this._previousFocus = document.activeElement;')
        ->toContain('x-bind:aria-modal="alert.blocking === false ? \'false\' : \'true\'"')
        ->toContain('@focusin="pauseTimer(alert)"')
        ->toContain('@focusout="if (!$el.contains($event.relatedTarget)) resumeTimer(alert)"')
        ->toContain('getDefaultTitle(alert)')
        ->toContain('x-text="alert.title || getDefaultTitle(alert)"')
        ->toContain("alert.confirmButton.variant === 'destructive'");
});

test('blade toast includes aria-hidden icons, 24px close target, progressive ariaNotify, and manual dismiss focus management', function () {
    $html = Blade::render('<vibe:toast />');

    expect($html)
        ->toContain("success: `<svg aria-hidden='true'")
        ->toContain("error: `<svg aria-hidden='true'")
        ->toContain("warning: `<svg aria-hidden='true'")
        ->toContain("info: `<svg aria-hidden='true'")
        ->toContain('<svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">')
        ->toContain('min-w-6 min-h-6 inline-flex items-center justify-center')
        ->toContain('focus-visible:ring-2 focus-visible:ring-ring')
        ->toContain('announceToast(item)')
        ->toContain('document.ariaNotify(text, { priority })')
        ->toContain("if (!item || item.type === 'loading') return;")
        ->toContain('previousFocus: null')
        ->toContain('dismissByUser(id)')
        ->toContain('@click="dismissByUser(toast.id)"')
        ->toContain('@keydown.escape.stop="dismissByUser(toast.id)"');
});

test('builtin F1 shortcut modal provides aria-describedby, svg close icon, search filter input, category counts, and clean dialog returnValue reset', function () {
    $shortcutJs = File::get(resource_path('js/vibe/shortcut.js'));

    expect($shortcutJs)
        ->toContain("dialog.setAttribute('aria-describedby', 'vibe-shortcut-modal-description')")
        ->toContain("subtitle.id = 'vibe-shortcut-modal-description'")
        ->toContain("closeIcon.setAttribute('aria-hidden', 'true')")
        ->toContain("searchInput.type = 'search'")
        ->toContain("searchInput.setAttribute('vibe:shortcut:search-input', 'true')")
        ->toContain("searchInput.setAttribute('autofocus', 'autofocus')")
        ->toContain('dialog.returnValue = \'\'')
        ->toContain('String(items.length)')
        ->toContain('focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring');
});
