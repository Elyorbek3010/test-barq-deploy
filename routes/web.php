<?php

use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\NewsController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Storage;

Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Admin routes (ko'p tilli emas, faqat /admin prefix)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // NEWS ROUTES
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news/store', [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
    Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

    // NEWS CATEGORY ROUTES
    Route::get('/news-categories', [NewsCategoryController::class, 'index'])->name('news-categories.index');
    Route::get('/news-categories/create', [NewsCategoryController::class, 'create'])->name('news-categories.create');
    Route::post('/news-categories/store', [NewsCategoryController::class, 'store'])->name('news-categories.store');
    Route::get('/news-categories/{category}/edit', [NewsCategoryController::class, 'edit'])->name('news-categories.edit');
    Route::put('/news-categories/{category}', [NewsCategoryController::class, 'update'])->name('news-categories.update');
    Route::delete('/news-categories/{category}', [NewsCategoryController::class, 'destroy'])->name('news-categories.destroy');
    Route::get('/news-categories/{category}', [NewsCategoryController::class, 'show'])->name('news-categories.show');
});

// Route::get('/test-file', function () {
//     $written = Storage::disk('local')->put('news/test.txt', 'Hello World');
//     return $written ? 'File created' : 'Failed';
// });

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
