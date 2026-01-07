<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
        // (optionnel) 'localeCookieRedirect',
    ],
], function () {

    Route::get('/', [AccueilController::class, 'index'])->name('acceuil');

    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::get('/contact', [ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

    // IMPORTANT: Toujours en dernier
    Route::get('/{slug}', [PageController::class, 'show'])
        ->where('slug', '^(?!api|storage|vendor).*$') // optionnel, anti-collisions
        ->name('pages.show');
});
