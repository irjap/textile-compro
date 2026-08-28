<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Textile Manufacturing Company Profile
|--------------------------------------------------------------------------
*/

// Public Frontend Routes
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/portfolio', [PublicController::class, 'portfolio'])->name('public.portfolio');
Route::get('/articles', [PublicController::class, 'articles'])->name('public.articles');
Route::get('/articles/{slug}', [PublicController::class, 'articleDetail'])->name('public.articles.detail');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [InquiryController::class, 'storePublic'])->name('public.contact.submit');

// Language Switcher Route
Route::get('/lang/{locale}', [PublicController::class, 'switchLocale'])->name('lang.switch');

// Authentication Routes
Auth::routes();

// Admin Panel Routes (AdminLTE)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');
    Route::resource('articles', ArticleController::class);
    Route::resource('portfolios', PortfolioController::class);
    Route::resource('inquiries', AdminInquiryController::class)->only(['index', 'show', 'destroy']);
    Route::patch('inquiries/{inquiry}/status', [AdminInquiryController::class, 'updateStatus'])->name('inquiries.update-status');
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
