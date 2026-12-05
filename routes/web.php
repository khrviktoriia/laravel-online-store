<?php

use App\Http\Controllers\Web\CatalogController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::redirect('/shop', '/catalog', 301);

Route::resource('catalog', CatalogController::class)
    ->parameters(['catalog' => 'product'])
    ->only(['index', 'show']);

Route::middleware('auth')->group(function () {
    Route::view('/profile', 'welcome')->name('profile');
});
