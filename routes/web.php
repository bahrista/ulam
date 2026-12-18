<?php

use App\Http\Controllers\PartnerController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');

Route::prefix('products')->name('products.')->group(function (): void {
    Route::get('/', [SiteController::class, 'productsIndex'])->name('index');
    Route::get('/{slug}', [SiteController::class, 'productsShow'])->name('show');
});

Route::prefix('insight')->name('insight.')->group(function (): void {
    Route::get('/sustainability', [SiteController::class, 'sustainability'])->name('sustainability');
    Route::get('/recipe', [SiteController::class, 'recipesIndex'])->name('recipes.index');
    Route::get('/recipe/{slug}', [SiteController::class, 'recipesShow'])->name('recipes.show');
    Route::get('/article', [SiteController::class, 'articlesIndex'])->name('articles.index');
    Route::get('/article/{slug}', [SiteController::class, 'articlesShow'])->name('articles.show');
});

Route::get('/partner', [PartnerController::class, 'create'])->name('partner');
Route::post('/partner', [PartnerController::class, 'store'])->name('partner.store');

Route::match(['get', 'post'], '/locale/{locale}', [SiteController::class, 'switchLocale'])
    ->whereIn('locale', ['en', 'id'])
    ->name('locale.switch');
