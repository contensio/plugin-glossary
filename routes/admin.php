<?php

use Contensio\Glossary\Http\Controllers\Admin\GlossaryController;
use Contensio\Glossary\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->name('contensio-glossary.')
    ->group(function () {

        Route::prefix('glossary')->name('admin.')->group(function () {
            Route::get('/',          [GlossaryController::class, 'index'])   ->name('index');
            Route::get('/create',    [GlossaryController::class, 'create'])  ->name('create');
            Route::post('/',         [GlossaryController::class, 'store'])   ->name('store');
            Route::get('/{id}/edit', [GlossaryController::class, 'edit'])    ->name('edit');
            Route::put('/{id}',      [GlossaryController::class, 'update'])  ->name('update');
            Route::delete('/{id}',   [GlossaryController::class, 'destroy']) ->name('destroy');
        });

        Route::prefix('glossary/settings')->name('settings.')->group(function () {
            Route::get('/',  [SettingsController::class, 'index'])  ->name('index');
            Route::post('/', [SettingsController::class, 'update']) ->name('update');
        });
    });
