<?php

use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\VacancyCategoryController;
use App\Http\Controllers\Admin\VacancyController;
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
    Route::get('/news/json', [NewsController::class, 'indexJson'])->name('news.index-json');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news/store', [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
    Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

    // NEWS CATEGORY ROUTES
    Route::get('/news-categories', [NewsCategoryController::class, 'index'])->name('news-categories.index');
    Route::get('/news-categories/json', [NewsCategoryController::class, 'indexJson'])->name('news-categories.index-json');
    Route::get('/news-categories/create', [NewsCategoryController::class, 'create'])->name('news-categories.create');
    Route::post('/news-categories/store', [NewsCategoryController::class, 'store'])->name('news-categories.store');
    Route::get('/news-categories/{category}/edit', [NewsCategoryController::class, 'edit'])->name('news-categories.edit');
    Route::put('/news-categories/{category}', [NewsCategoryController::class, 'update'])->name('news-categories.update');
    Route::delete('/news-categories/{category}', [NewsCategoryController::class, 'destroy'])->name('news-categories.destroy');
    Route::get('/news-categories/{category}', [NewsCategoryController::class, 'show'])->name('news-categories.show');

    // VACANCY ROUTES
    Route::get('/vacancies', [VacancyController::class, 'index'])->name('vacancy.index');
    Route::get('/vacancies/json', [VacancyController::class, 'indexJson'])->name('vacancy.index-json');
    Route::get('/vacancies/create', [VacancyController::class, 'create'])->name('vacancy.create');
    Route::post('/vacancies/store', [VacancyController::class, 'store'])->name('vacancy.store');
    Route::get('/vacancies/{vacancy}/edit', [VacancyController::class, 'edit'])->name('vacancy.edit');
    Route::put('/vacancies/{vacancy}', [VacancyController::class, 'update'])->name('vacancy.update');
    Route::delete('/vacancies/{vacancy}', [VacancyController::class, 'destroy'])->name('vacancy.destroy');
    Route::get('/vacancies/{vacancy}', [VacancyController::class, 'show'])->name('vacancy.show');

    // VACANCY CATEGORY ROUTES
    Route::get('/vacancy-categories', [VacancyCategoryController::class, 'index'])->name('vacancy-categories.index');
    Route::get('/vacancy-categories/json', [VacancyCategoryController::class, 'indexJson'])->name('vacancy-categories.index-json');
    Route::get('/vacancy-categories/create', [VacancyCategoryController::class, 'create'])->name('vacancy-categories.create');
    Route::post('/vacancy-categories/store', [VacancyCategoryController::class, 'store'])->name('vacancy-categories.store');
    Route::get('/vacancy-categories/{category}/edit', [VacancyCategoryController::class, 'edit'])->name('vacancy-categories.edit');
    Route::put('/vacancy-categories/{category}', [VacancyCategoryController::class, 'update'])->name('vacancy-categories.update');
    Route::delete('/vacancy-categories/{category}', [VacancyCategoryController::class, 'destroy'])->name('vacancy-categories.destroy');
    Route::get('/vacancy-categories/{category}', [VacancyCategoryController::class, 'show'])->name('vacancy-categories.show');
    
    // PRODUCT ROUTES
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::get('/products/json', [ProductController::class, 'indexJson'])->name('product.index-json');
    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('product.show');

    // PRODUCT CATEGORY ROUTES
    Route::get('/product-categories', [ProductCategoryController::class, 'index'])->name('product-categories.index');
    Route::get('/product-categories/json', [ProductCategoryController::class, 'indexJson'])->name('product-categories.index-json');
    Route::get('/product-categories/create', [ProductCategoryController::class, 'create'])->name('product-categories.create');
    Route::post('/product-categories/store', [ProductCategoryController::class, 'store'])->name('product-categories.store');
    Route::get('/product-categories/{category}/edit', [ProductCategoryController::class, 'edit'])->name('product-categories.edit');
    Route::put('/product-categories/{category}', [ProductCategoryController::class, 'update'])->name('product-categories.update');
    Route::delete('/product-categories/{category}', [ProductCategoryController::class, 'destroy'])->name('product-categories.destroy');
    Route::get('/product-categories/{category}', [ProductCategoryController::class, 'show'])->name('product-categories.show');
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

    Route::get('/phpinfo', function () {
        phpinfo();
    });

});
