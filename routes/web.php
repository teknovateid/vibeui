<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'docs.index')->name('home');

Route::redirect('/docs', '/docs/livewire');

Route::get('/docs/{legacyPath}', function (string $legacyPath) {
    return redirect('/docs/livewire/'.ltrim($legacyPath, '/'));
})->where('legacyPath', '^(?!livewire(?:/|$)|react(?:/|$)).+');

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('locale.switch');
