<?php

use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\UsersController;
use App\Livewire\Pages\Shop;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded from bootstrap/app.php and assigned to the "web"
| middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('pages.index');
});

Route::get('/about', function () {
    return view('pages.about');
})->name("about");

Route::get('/shop', Shop::class);

Route::prefix('/admin')->middleware(['auth', 'verified', 'isAdmin'])->group(function () {
    Route::get('/', DashboardController::class)->name('admin.dashboard');
    Route::view('/profile', 'pages.admin.profile')->name('admin.profile');
    Route::resource('users', UsersController::class)->except(['create', 'show', 'edit']);
    Route::resource('categories', CategoriesController::class)->except(['create', 'show', 'edit']);
    Route::resource('products', ProductsController::class)->except(['show']);
});

require_once __DIR__ . '/auth.php';
