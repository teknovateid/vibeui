<?php

use Illuminate\Support\Facades\Route;

Route::prefix('docs/react')->name('docs.react.')->group(function () {
    Route::view('/', 'docs.react.index')->name('index');
    Route::view('/installation', 'docs.react.installation')->name('installation');
    Route::view('/directories', 'docs.react.directories')->name('directories');
    Route::view('/design-system', 'docs.react.design-system')->name('design_system');
    Route::view('/typography', 'docs.react.typography')->name('typography');
    Route::view('/theming', 'docs.react.theming')->name('theming');
    Route::view('/layouts', 'docs.react.layouts')->name('layouts');
    Route::view('/ai', 'docs.react.ai')->name('ai');
    Route::view('/shortcut', 'docs.react.shortcut')->name('shortcut');
    Route::view('/form', 'docs.react.form')->name('form');

    Route::prefix('input')->name('input.')->group(function () {
        Route::view('/', 'docs.react.component', ['pageKey' => 'input'])->name('index');
        Route::view('/otp', 'docs.react.component', ['pageKey' => 'input-otp'])->name('otp');
        Route::view('/currency', 'docs.react.component', ['pageKey' => 'input-currency'])->name('currency');
        Route::view('/number', 'docs.react.component', ['pageKey' => 'input-number'])->name('number');
        Route::view('/phone', 'docs.react.component', ['pageKey' => 'input-phone'])->name('phone');
        Route::view('/quantity', 'docs.react.component', ['pageKey' => 'input-quantity'])->name('quantity');
        Route::view('/generate', 'docs.react.component', ['pageKey' => 'input-generate'])->name('generate');
        Route::view('/multiple', 'docs.react.component', ['pageKey' => 'input-multiple'])->name('multiple');
        Route::view('/file', 'docs.react.component', ['pageKey' => 'input-file'])->name('file');
    });

    Route::view('/textarea', 'docs.react.component', ['pageKey' => 'textarea'])->name('textarea.index');
    Route::view('/select', 'docs.react.component', ['pageKey' => 'select'])->name('select.index');
    Route::view('/checkbox', 'docs.react.component', ['pageKey' => 'checkbox'])->name('checkbox.index');
    Route::view('/radio', 'docs.react.component', ['pageKey' => 'radio'])->name('radio.index');
    Route::view('/switch', 'docs.react.component', ['pageKey' => 'switch'])->name('switch.index');
    Route::view('/range', 'docs.react.component', ['pageKey' => 'range'])->name('range.index');
    Route::view('/date-time', 'docs.react.component', ['pageKey' => 'date-time'])->name('date-time.index');
    Route::view('/editable', 'docs.react.component', ['pageKey' => 'editable'])->name('editable.index');
    Route::view('/dynamic-form', 'docs.react.component', ['pageKey' => 'dynamic-form'])->name('dynamic-form.index');

    Route::view('/button', 'docs.react.component', ['pageKey' => 'button'])->name('button.index');
    Route::view('/swipe', 'docs.react.component', ['pageKey' => 'swipe'])->name('swipe.index');
    Route::view('/dropdown', 'docs.react.component', ['pageKey' => 'dropdown'])->name('dropdown.index');
    Route::view('/context', 'docs.react.component', ['pageKey' => 'context'])->name('context.index');
    Route::view('/clipboard', 'docs.react.component', ['pageKey' => 'clipboard'])->name('clipboard.index');
    Route::view('/badge', 'docs.react.component', ['pageKey' => 'badge'])->name('badge.index');
    Route::view('/avatar', 'docs.react.component', ['pageKey' => 'avatar'])->name('avatar.index');
    Route::view('/separator', 'docs.react.component', ['pageKey' => 'separator'])->name('separator.index');
    Route::view('/card', 'docs.react.component', ['pageKey' => 'card'])->name('card.index');
    Route::view('/header', 'docs.react.component', ['pageKey' => 'header'])->name('header.index');
    Route::view('/nav', 'docs.react.component', ['pageKey' => 'nav'])->name('nav.index');
    Route::view('/breadcrumb', 'docs.react.component', ['pageKey' => 'breadcrumb'])->name('breadcrumb.index');
    Route::view('/grid', 'docs.react.component', ['pageKey' => 'grid'])->name('grid.index');
    Route::view('/grid-list', 'docs.react.component', ['pageKey' => 'grid-list'])->name('grid-list.index');
    Route::view('/skeleton', 'docs.react.component', ['pageKey' => 'skeleton'])->name('skeleton.index');
    Route::view('/empty', 'docs.react.component', ['pageKey' => 'empty'])->name('empty.index');

    Route::view('/modal', 'docs.react.component', ['pageKey' => 'modal'])->name('modal.index');
    Route::view('/sheet', 'docs.react.component', ['pageKey' => 'sheet'])->name('sheet.index');
    Route::view('/tabs', 'docs.react.component', ['pageKey' => 'tabs'])->name('tabs.index');
    Route::view('/accordion', 'docs.react.component', ['pageKey' => 'accordion'])->name('accordion.index');
    Route::view('/stepper', 'docs.react.component', ['pageKey' => 'stepper'])->name('stepper.index');
    Route::view('/slider', 'docs.react.component', ['pageKey' => 'slider'])->name('slider.index');
    Route::view('/image', 'docs.react.component', ['pageKey' => 'image'])->name('image.index');
    Route::view('/alert', 'docs.react.component', ['pageKey' => 'alert'])->name('alert.index');
    Route::view('/toast', 'docs.react.component', ['pageKey' => 'toast'])->name('toast.index');
    Route::view('/table', 'docs.react.component', ['pageKey' => 'table'])->name('table.index');
    Route::view('/datatable', 'docs.react.component', ['pageKey' => 'datatable'])->name('datatable.index');
    Route::view('/stat', 'docs.react.component', ['pageKey' => 'stat'])->name('stat.index');
    Route::view('/highlight', 'docs.react.component', ['pageKey' => 'highlight'])->name('highlight.index');
    Route::view('/todo', 'docs.react.component', ['pageKey' => 'todo'])->name('todo.index');
    Route::view('/display/qrcode', 'docs.react.component', ['pageKey' => 'qrcode'])->name('display.qrcode');
    Route::view('/show', 'docs.react.component', ['pageKey' => 'show'])->name('show.index');
    Route::view('/chart', 'docs.react.component', ['pageKey' => 'chart'])->name('chart.index');
});
