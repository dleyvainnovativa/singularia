<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public catalog
|--------------------------------------------------------------------------
*/
Route::get('/', [CatalogController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Admin panel (requires the manager to be signed in)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products + their images
    Route::resource('products', ProductController::class)->except('show');
    Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])
        ->name('products.images.destroy');
    Route::put('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])
        ->name('products.images.primary');

    // Taxonomy
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('subcategories', SubcategoryController::class)->except('show');

    // Site content + contact/social settings
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // Manager account (change password)
    Route::get('account', [PasswordController::class, 'edit'])->name('account.edit');
    Route::put('account/password', [PasswordController::class, 'update'])->name('account.password');
});

require __DIR__ . '/auth.php';
