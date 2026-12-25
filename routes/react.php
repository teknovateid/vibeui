<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\SelectController;
use App\Support\ReactDocsPayload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$renderReactDocs = static function (Request $request) {
    if (app()->bound('livewire')) {
        app('livewire')->flushState();
    }

    $payload = ReactDocsPayload::forCurrentRequest($request);

    if ($request->wantsJson() || $request->query('format') === 'json') {
        return response()->json($payload);
    }

    return view('docs.react.app', ['payload' => $payload]);
};

Route::prefix('docs/react')->name('docs.react.')->group(function () use ($renderReactDocs) {
    Route::get('/_payload', function (Request $request) {
        return response()->json(ReactDocsPayload::forPath((string) $request->query('path', '/docs/react')));
    })->name('payload');

    Route::get('/layouts/demo/{style?}', function (Request $request, ?string $style = 'sidebar') use ($renderReactDocs) {
        if ($request->boolean('embed') && app()->bound('debugbar')) {
            app('debugbar')->disable();
        }

        return $renderReactDocs($request);
    })->where('style', 'sidebar|sidebar-classic|topbar')->name('layouts.demo');

    Route::get('/', $renderReactDocs)->name('index');
    Route::get('/installation', $renderReactDocs)->name('installation');
    Route::get('/directories', $renderReactDocs)->name('directories');
    Route::get('/design-system', $renderReactDocs)->name('design_system');
    Route::get('/typography', $renderReactDocs)->name('typography');
    Route::get('/theming', $renderReactDocs)->name('theming');
    Route::get('/layouts', $renderReactDocs)->name('layouts');
    Route::get('/pages', $renderReactDocs)->name('pages');
    Route::get('/ai', $renderReactDocs)->name('ai');
    Route::get('/shortcut', $renderReactDocs)->name('shortcut');
    Route::get('/sound', $renderReactDocs)->name('sound');
    Route::get('/motion', $renderReactDocs)->name('motion');
    Route::get('/form', $renderReactDocs)->name('form');
    Route::post('/form', [FormController::class, 'store'])->name('form.store');

    Route::prefix('input')->name('input.')->group(function () use ($renderReactDocs) {
        Route::get('/', $renderReactDocs)->defaults('pageKey', 'input')->name('index');
        Route::get('/otp', $renderReactDocs)->defaults('pageKey', 'input-otp')->name('otp');
        Route::get('/currency', $renderReactDocs)->defaults('pageKey', 'input-currency')->name('currency');
        Route::get('/number', $renderReactDocs)->defaults('pageKey', 'input-number')->name('number');
        Route::get('/phone', $renderReactDocs)->defaults('pageKey', 'input-phone')->name('phone');
        Route::get('/quantity', $renderReactDocs)->defaults('pageKey', 'input-quantity')->name('quantity');
        Route::get('/generate', $renderReactDocs)->defaults('pageKey', 'input-generate')->name('generate');
        Route::get('/multiple', $renderReactDocs)->defaults('pageKey', 'input-multiple')->name('multiple');
        Route::get('/file', $renderReactDocs)->defaults('pageKey', 'input-file')->name('file');
    });

    Route::get('/textarea', $renderReactDocs)->defaults('pageKey', 'textarea')->name('textarea.index');
    Route::get('/select', $renderReactDocs)->defaults('pageKey', 'select')->name('select.index');
    Route::get('/select/api', [SelectController::class, 'api'])->name('select.api');
    Route::get('/checkbox', $renderReactDocs)->defaults('pageKey', 'checkbox')->name('checkbox.index');
    Route::get('/radio', $renderReactDocs)->defaults('pageKey', 'radio')->name('radio.index');
    Route::get('/switch', $renderReactDocs)->defaults('pageKey', 'switch')->name('switch.index');
    Route::get('/range', $renderReactDocs)->defaults('pageKey', 'range')->name('range.index');
    Route::get('/date-time', $renderReactDocs)->defaults('pageKey', 'date-time')->name('date-time.index');
    Route::get('/editable', $renderReactDocs)->defaults('pageKey', 'editable')->name('editable.index');
    Route::get('/dynamic-form', $renderReactDocs)->defaults('pageKey', 'dynamic-form')->name('dynamic-form.index');

    Route::get('/button', $renderReactDocs)->defaults('pageKey', 'button')->name('button.index');
    Route::get('/swipe', $renderReactDocs)->defaults('pageKey', 'swipe')->name('swipe.index');
    Route::get('/dropdown', $renderReactDocs)->defaults('pageKey', 'dropdown')->name('dropdown.index');
    Route::get('/popover', $renderReactDocs)->defaults('pageKey', 'popover')->name('popover.index');
    Route::get('/tooltip', $renderReactDocs)->defaults('pageKey', 'tooltip')->name('tooltip.index');
    Route::get('/context', $renderReactDocs)->defaults('pageKey', 'context')->name('context.index');
    Route::get('/clipboard', $renderReactDocs)->defaults('pageKey', 'clipboard')->name('clipboard.index');
    Route::get('/badge', $renderReactDocs)->defaults('pageKey', 'badge')->name('badge.index');
    Route::get('/avatar', $renderReactDocs)->defaults('pageKey', 'avatar')->name('avatar.index');
    Route::get('/separator', $renderReactDocs)->defaults('pageKey', 'separator')->name('separator.index');
    Route::get('/card', $renderReactDocs)->defaults('pageKey', 'card')->name('card.index');
    Route::get('/header', $renderReactDocs)->defaults('pageKey', 'header')->name('header.index');
    Route::get('/nav', $renderReactDocs)->defaults('pageKey', 'nav')->name('nav.index');
    Route::get('/breadcrumb', $renderReactDocs)->defaults('pageKey', 'breadcrumb')->name('breadcrumb.index');
    Route::get('/grid', $renderReactDocs)->defaults('pageKey', 'grid')->name('grid.index');
    Route::get('/grid-list', $renderReactDocs)->defaults('pageKey', 'grid-list')->name('grid-list.index');
    Route::get('/skeleton', $renderReactDocs)->defaults('pageKey', 'skeleton')->name('skeleton.index');
    Route::get('/empty', $renderReactDocs)->defaults('pageKey', 'empty')->name('empty.index');

    Route::get('/modal', $renderReactDocs)->defaults('pageKey', 'modal')->name('modal.index');
    Route::get('/sheet', $renderReactDocs)->defaults('pageKey', 'sheet')->name('sheet.index');
    Route::get('/tabs', $renderReactDocs)->defaults('pageKey', 'tabs')->name('tabs.index');
    Route::get('/accordion', $renderReactDocs)->defaults('pageKey', 'accordion')->name('accordion.index');
    Route::get('/stepper', $renderReactDocs)->defaults('pageKey', 'stepper')->name('stepper.index');
    Route::get('/slider', $renderReactDocs)->defaults('pageKey', 'slider')->name('slider.index');
    Route::get('/image', $renderReactDocs)->defaults('pageKey', 'image')->name('image.index');
    Route::get('/alert', $renderReactDocs)->defaults('pageKey', 'alert')->name('alert.index');
    Route::get('/toast', $renderReactDocs)->defaults('pageKey', 'toast')->name('toast.index');
    Route::get('/table', $renderReactDocs)->defaults('pageKey', 'table')->name('table.index');
    Route::get('/list', $renderReactDocs)->defaults('pageKey', 'list')->name('list.index');
    Route::get('/datatable', $renderReactDocs)->defaults('pageKey', 'datatable')->name('datatable.index');
    Route::get('/pagination', $renderReactDocs)->defaults('pageKey', 'pagination')->name('pagination.index');
    Route::get('/stat', $renderReactDocs)->defaults('pageKey', 'stat')->name('stat.index');
    Route::get('/toc', $renderReactDocs)->defaults('pageKey', 'toc')->name('toc.index');
    Route::get('/highlight', $renderReactDocs)->defaults('pageKey', 'highlight')->name('highlight.index');
    Route::get('/todo', $renderReactDocs)->defaults('pageKey', 'todo')->name('todo.index');
    Route::get('/calendar', $renderReactDocs)->defaults('pageKey', 'calendar')->name('calendar.index');
    Route::get('/chat', $renderReactDocs)->defaults('pageKey', 'chat')->name('chat.index');
    Route::get('/display/qrcode', $renderReactDocs)->defaults('pageKey', 'qrcode')->name('display.qrcode');
    Route::get('/show', $renderReactDocs)->defaults('pageKey', 'show')->name('show.index');
    Route::get('/chart', $renderReactDocs)->defaults('pageKey', 'chart')->name('chart.index');
    Route::get('/document-editor', $renderReactDocs)->defaults('pageKey', 'document-editor')->name('document-editor.index');
});
