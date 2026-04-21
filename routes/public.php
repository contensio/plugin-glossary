<?php

use Contensio\Glossary\Http\Controllers\Frontend\GlossaryController;
use Contensio\Glossary\Support\GlossaryConfig;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    $slug = GlossaryConfig::pageSlug();

    Route::get('/' . $slug,          [GlossaryController::class, 'index']) ->name('contensio-glossary.public.index');
    Route::get('/' . $slug . '/{slug}', [GlossaryController::class, 'show'])  ->name('contensio-glossary.public.show');
});
