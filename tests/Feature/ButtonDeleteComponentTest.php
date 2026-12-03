<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('button.delete renders with default trash icon and destructive styling', function () {
    $html = Blade::render('<vibe:button.delete />');

    expect($html)
        ->toContain('vibeConfirmDelete')
        ->toContain('<svg')
        ->toContain('text-destructive/80')
        ->toContain('vibe:confirm:title')
        ->toContain('vibe:confirm:message')
        ->toContain('vibe:confirm:text')
        ->toContain('vibe:confirm:cancel');
});

test('button.delete supports wire:click action callback', function () {
    $htmlWithArgs = Blade::render('<vibe:button.delete wire:click="delete(42)" />');
    expect($htmlWithArgs)
        ->toContain('$wire.delete(42)')
        ->not->toMatch('/<button[^>]*\swire:click[\s=>]/');

    $htmlWithoutArgs = Blade::render('<vibe:button.delete wire:click="delete" />');
    expect($htmlWithoutArgs)
        ->toContain('$wire.delete()')
        ->not->toMatch('/<button[^>]*\swire:click[\s=>]/');
});

test('context.item.delete supports wire:click with and without parentheses', function () {
    $htmlWithoutArgs = Blade::render('<vibe:context.item.delete wire:click="destroy" />');
    expect($htmlWithoutArgs)
        ->toContain('$wire.destroy()')
        ->not->toMatch('/<button[^>]*\swire:click[\s=>]/');

    $htmlWithArgs = Blade::render('<vibe:context.item.delete wire:click="destroy(10)" />');
    expect($htmlWithArgs)
        ->toContain('$wire.destroy(10)')
        ->not->toMatch('/<button[^>]*\swire:click[\s=>]/');
});

test('button.delete supports url delete submission', function () {
    $html = Blade::render('<vibe:button.delete url="/users/5" />');

    expect($html)
        ->toContain('window.vibeSubmitDelete')
        ->toContain('/users/5')
        ->toContain('vibe:url="/users/5"');
});

test('button.delete supports custom action expression', function () {
    $html = Blade::render('<vibe:button.delete action="handleDelete()" />');

    expect($html)
        ->toContain('handleDelete()');
});

test('button.delete supports custom title, message, and button texts', function () {
    $html = Blade::render(
        '<vibe:button.delete title="Hapus Akun?" message="Semua data Anda akan hilang selamanya." confirm-text="Hapus Sekarang" cancel-text="Batalkan" />'
    );

    expect($html)
        ->toContain('vibe:confirm:title="Hapus Akun?"')
        ->toContain('vibe:confirm:message="Semua data Anda akan hilang selamanya."')
        ->toContain('vibe:confirm:text="Hapus Sekarang"')
        ->toContain('vibe:confirm:cancel="Batalkan"');
});

test('button.delete supports custom slot content and variants', function () {
    $html = Blade::render(
        '<vibe:button.delete variant="outline">Hapus Data Permanen</vibe:button.delete>'
    );

    expect($html)
        ->toContain('Hapus Data Permanen')
        ->toContain('border-destructive/30');

    $destructiveHtml = Blade::render(
        '<vibe:button.delete variant="destructive" size="xs">Hapus Terpilih</vibe:button.delete>'
    );

    expect($destructiveHtml)
        ->toContain('Hapus Terpilih')
        ->toContain('bg-destructive text-destructive-foreground')
        ->not->toContain('text-destructive/80');
});
