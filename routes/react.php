<?php

use Illuminate\Support\Facades\Route;

Route::prefix('docs/react')->name('docs.react.')->group(function () {
    Route::view('/', 'docs.react.index')->name('index');
    Route::view('/installation', 'docs.react.installation')->name('installation');
    Route::view('/theming', 'docs.react.theming')->name('theming');
    Route::view('/layouts', 'docs.react.layouts')->name('layouts');
    Route::view('/shortcut', 'docs.react.shortcut')->name('shortcut');
    Route::view('/form', 'docs.react.form')->name('form');

    Route::view('/button', 'docs.react.component', ['pageKey' => 'button'])->name('button.index');
    Route::view('/badge', 'docs.react.component', ['pageKey' => 'badge'])->name('badge.index');
    Route::view('/card', 'docs.react.component', ['pageKey' => 'card'])->name('card.index');
    Route::view('/input', 'docs.react.component', ['pageKey' => 'input'])->name('input.index');
    Route::view('/textarea', 'docs.react.component', ['pageKey' => 'textarea'])->name('textarea.index');
    Route::view('/select', 'docs.react.component', ['pageKey' => 'select'])->name('select.index');
    Route::view('/switch', 'docs.react.component', ['pageKey' => 'switch'])->name('switch.index');
    Route::view('/checkbox', 'docs.react.component', ['pageKey' => 'checkbox'])->name('checkbox.index');
    Route::view('/radio', 'docs.react.component', ['pageKey' => 'radio'])->name('radio.index');
    Route::view('/modal', 'docs.react.component', ['pageKey' => 'modal'])->name('modal.index');
    Route::view('/sheet', 'docs.react.component', ['pageKey' => 'sheet'])->name('sheet.index');
    Route::view('/tabs', 'docs.react.component', ['pageKey' => 'tabs'])->name('tabs.index');
    Route::view('/alert', 'docs.react.component', ['pageKey' => 'alert'])->name('alert.index');
    Route::view('/toast', 'docs.react.component', ['pageKey' => 'toast'])->name('toast.index');
    Route::view('/table', 'docs.react.component', ['pageKey' => 'table'])->name('table.index');
    Route::view('/chart', 'docs.react.component', ['pageKey' => 'chart'])->name('chart.index');
    Route::view('/clipboard', 'docs.react.component', ['pageKey' => 'clipboard'])->name('clipboard.index');
});
