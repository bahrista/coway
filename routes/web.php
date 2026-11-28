<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Public\ArticleController as PublicArticleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MitraController;
use Illuminate\Support\Facades\Route;

// Public Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/mitra', [MitraController::class, 'index'])->name('mitra');
Route::get('/artikel', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [PublicArticleController::class, 'show'])->name('articles.show');

// Auth Alias
Route::redirect('/login', '/admin/login')->name('login');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    });

    Route::post('/logout', [AdminLoginController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // Authenticated Admin & Health Planner Area
    Route::middleware(['auth', 'admin.access'])->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // A. Content (Administrator & Health Planner)
        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');

        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::resource('promos', AdminPromoController::class)->except(['show']);

        // Own Profile (Health Planner & Administrator)
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // B. User & C. Setting (Administrator ONLY)
        Route::middleware('admin.only')->group(function (): void {
            Route::resource('users', AdminUserController::class)->except(['show']);

            Route::get('/settings/general', [SettingController::class, 'general'])->name('settings.general');
            Route::put('/settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general.update');

            Route::get('/settings/smtp', [SettingController::class, 'smtp'])->name('settings.smtp');
            Route::put('/settings/smtp', [SettingController::class, 'updateSmtp'])->name('settings.smtp.update');
            Route::post('/settings/smtp/test', [SettingController::class, 'sendTestEmail'])->name('settings.smtp.test');

            Route::get('/settings/tracking', [SettingController::class, 'tracking'])->name('settings.tracking');
            Route::put('/settings/tracking', [SettingController::class, 'updateTracking'])->name('settings.tracking.update');
        });
    });
});
