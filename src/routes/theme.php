<?php

use Illuminate\Support\Facades\Route;
use Teknovate\VibeUi\Http\Controllers\MediaDownloadController;
use Teknovate\VibeUi\Http\Controllers\ThemeSettingController;

Route::get('vibe-api/media/download', [MediaDownloadController::class, 'download'])->name('vibe.media.download');

Route::prefix('vibe-api/theme')->name('vibe.theme.')->group(function () {
    Route::get('/fonts.css', [ThemeSettingController::class, 'fontsCss'])->name('fonts-css');
    Route::get('/override.css', [ThemeSettingController::class, 'overrideCss'])->name('override-css');
    Route::get('/init.js', [ThemeSettingController::class, 'initJs'])->name('init-js');
});

Route::middleware(['web'])->prefix('vibe-api/theme')->name('vibe.theme.')->group(function () {
    Route::get('/global', [ThemeSettingController::class, 'show'])->name('global.show');
    Route::post('/global', [ThemeSettingController::class, 'save'])->name('global.save');
    Route::post('/global/storage-mode', [ThemeSettingController::class, 'saveStorageMode'])->name('global.storage-mode');
    Route::post('/global/reset', [ThemeSettingController::class, 'reset'])->name('global.reset');
});
