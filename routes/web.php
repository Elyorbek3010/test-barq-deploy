<?php

use App\Http\Controllers\Admin\NewsController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Admin routes (ko'p tilli emas, faqat /admin prefix)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news/store', [NewsController::class, 'store'])->name('news.store');
});

// Frontend routes (ko'p tilli)
Route::group(['prefix' => LaravelLocalization::setLocale()], function () {

    // Homepage
    Route::get('/', function () {
        return view('frontend.home'); // frontend layout ichida
    });

    // About page
    Route::get('/about', function () {
        return view('frontend.about'); // frontend layout ichida
    });

    // News
    Route::get('/news', function () {
        return view('frontend.news');
    });

    // Products
    Route::get('/products', function () {
        return view('frontend.products');
    });

});
