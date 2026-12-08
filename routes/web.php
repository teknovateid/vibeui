<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'docs.index')->name('home');

Route::redirect('/docs', '/docs/blade');
Route::redirect('/docs/livewire', '/docs/blade');

Route::get('/docs/livewire/{legacyPath}', function (string $legacyPath) {
    return redirect('/docs/blade/'.ltrim($legacyPath, '/'));
})->where('legacyPath', '.+');

Route::get('/docs/{legacyPath}', function (string $legacyPath) {
    return redirect('/docs/blade/'.ltrim($legacyPath, '/'));
})->where('legacyPath', '^(?!blade(?:/|$)|livewire(?:/|$)|react(?:/|$)).+');

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('locale.switch');
