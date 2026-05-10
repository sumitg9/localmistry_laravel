<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\CategoryController;

// ═══ Public routes ═══
Route::get('/',               [HomeController::class,    'index'])->name('home');
Route::get('/services',       [HomeController::class,    'services'])->name('services');
Route::get('/products',       [ProductController::class, 'index'])->name('products');
Route::get('/about',          [HomeController::class,    'about'])->name('about');
Route::get('/contact',        [ContactController::class, 'index'])->name('contact');
Route::post('/contact',       [ContactController::class, 'store'])->name('contact.store');
Route::get('/privacy-policy', [HomeController::class,    'privacy'])->name('privacy');
Route::get('/terms-condition',[HomeController::class,    'terms'])->name('terms');

// ═══ Admin routes ═══
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth (guest only)
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/',              [DashboardController::class, 'index'])->name('dashboard');

        // Products
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggleActive'])->name('products.toggle');

        // Inquiries
        Route::get('inquiries',                    [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}',          [InquiryController::class, 'show'])->name('inquiries.show');
        Route::delete('inquiries/{inquiry}',       [InquiryController::class, 'destroy'])->name('inquiries.destroy');
        Route::post('inquiries/mark-all-read',     [InquiryController::class, 'markAllRead'])->name('inquiries.markAllRead');

        // Users
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggleAdmin'])->name('users.toggle');

        // Services
        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::patch('services/{service}/toggle', [AdminServiceController::class, 'toggleActive'])->name('services.toggle');

        // Categories
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggleActive'])->name('categories.toggle');
    });
});

