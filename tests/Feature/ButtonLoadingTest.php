<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('button renders with static loading when loading is true', function () {
    $html = Blade::render('<vibe:button :loading="true">Save</vibe:button>');

    expect($html)
        ->toContain('vibe:loading="true"')
        ->toContain('is-loading')
        ->toContain('aria-busy="true"')
        ->toContain('animate-spin')
        ->toContain('Save')
        ->toMatch('/<button[^>]*\sdisabled[\s=>]/');
});

test('button renders normal state when loading is false', function () {
    $html = Blade::render('<vibe:button>Save</vibe:button>');

    expect($html)
        ->toContain('vibe:loading="false"')
        ->toContain('animate-spin')
        ->toContain('group-[.is-loading]/vbtn:inline-flex')
        ->toContain('Save')
        ->not->toContain('aria-busy="true"')
        ->not->toMatch('/<button[^>]*\sdisabled[\s=>]/');
});

test('button auto-wires livewire loading directives when wire:click and loading are present', function () {
    $html = Blade::render('<vibe:button wire:click="saveRecord" loading>Simpan</vibe:button>');

    expect($html)
        ->toContain('wire:loading.attr="disabled"')
        ->toContain('wire:target="saveRecord"')
        ->toContain('wire:loading.inline-flex')
        ->toContain('Simpan');
});

test('button supports custom loading text with livewire target', function () {
    $html = Blade::render('<vibe:button type="submit" loading="Menyimpan..." wire:target="updatePassword">Perbarui Kata Sandi</vibe:button>');

    expect($html)
        ->toContain('wire:loading.attr="disabled"')
        ->toContain('wire:target="updatePassword"')
        ->toContain('wire:loading.remove')
        ->toContain('wire:loading.inline-flex')
        ->toContain('Menyimpan...')
        ->toContain('Perbarui Kata Sandi');
});

test('button supports alpine.js loading bindings', function () {
    $html = Blade::render('<vibe:button ::loading="isSubmitting">Kirim</vibe:button>');

    expect($html)
        ->toContain(':vibe:loading="Boolean(isSubmitting) ? \'true\' : \'false\'"')
        ->toContain(':disabled="Boolean(isSubmitting)"')
        ->toContain(':aria-busy="Boolean(isSubmitting)"')
        ->toContain('Kirim')
        ->not->toContain('::loading');
});

test('button supports x-loading directive as alpine binding without extra js', function () {
    $html = Blade::render('<vibe:button x-loading="isSubmitting">Kirim</vibe:button>');

    expect($html)
        ->toContain(':vibe:loading="Boolean(isSubmitting) ? \'true\' : \'false\'"')
        ->toContain(':disabled="Boolean(isSubmitting)"')
        ->toContain(':aria-busy="Boolean(isSubmitting)"')
        ->toContain('Kirim')
        ->not->toContain('x-loading');
});

test('button as link (href) supports loading state', function () {
    $html = Blade::render('<vibe:button href="/home" :loading="true">Beranda</vibe:button>');

    expect($html)
        ->toContain('<a')
        ->toContain('vibe:loading="true"')
        ->toContain('is-loading')
        ->toContain('aria-disabled="true"')
        ->toContain('animate-spin')
        ->toContain('Beranda');
});

test('button as link includes wire:navigate by default', function () {
    $html = Blade::render('<vibe:button href="/dashboard">Dashboard</vibe:button>');

    expect($html)
        ->toContain('<a')
        ->toContain('wire:navigate')
        ->toContain('href="/dashboard"');
});

test('button as link omits wire:navigate when target is _blank', function () {
    $html = Blade::render('<vibe:button href="/receipt/1" target="_blank">Cetak</vibe:button>');

    expect($html)
        ->toContain('<a')
        ->toContain('target="_blank"')
        ->toContain('href="/receipt/1"')
        ->not->toContain('wire:navigate');
});

test('button as link omits wire:navigate when target is custom or non-self', function () {
    $html = Blade::render('<vibe:button href="/receipt/1" target="__blank">Cetak</vibe:button>');

    expect($html)
        ->toContain('<a')
        ->toContain('target="__blank"')
        ->toContain('href="/receipt/1"')
        ->not->toContain('wire:navigate');
});

test('button as link omits wire:navigate when navigate is false', function () {
    $html = Blade::render('<vibe:button href="/download" :navigate="false">Unduh</vibe:button>');

    expect($html)
        ->toContain('<a')
        ->toContain('href="/download"')
        ->not->toContain('wire:navigate');
});

test('button as link forces wire:navigate when navigate is true even with target', function () {
    $html = Blade::render('<vibe:button href="/dashboard" target="_blank" :navigate="true">Dashboard</vibe:button>');

    expect($html)
        ->toContain('<a')
        ->toContain('wire:navigate')
        ->toContain('target="_blank"');
});


