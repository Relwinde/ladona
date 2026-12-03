<?php

use App\Http\Controllers\Admin\AnnouncementsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\CouponsController;
use App\Http\Controllers\Admin\DeliveryAddressesController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UsersController;
use App\Livewire\Pages\Dashboard;
use App\Livewire\Pages\OrderPage;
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

Route::view('/', 'pages.index')->name('homepage');
Route::view('/about', 'pages.about')->name("about");
Route::get('/shop', Shop::class)->name('shop');
Route::get('/orders/{order}', OrderPage::class)->name('order.track');

Route::prefix('/admin')->middleware(['auth', 'verified', 'isAdmin'])->group(function () {
    Route::get('/', Dashboard::class)->name('admin.dashboard');
    Route::view('/profile', 'pages.admin.profile')->name('admin.profile');
    Route::resource('users', UsersController::class)->except(['create', 'show', 'edit']);
    Route::resource('categories', CategoriesController::class)->except(['create', 'show', 'edit']);
    Route::resource('products', ProductsController::class)->except(['show']);
    Route::get('/products/{product}/stock', [ProductsController::class, 'stock'])->name('products.stock');
    Route::resource('roles', RoleController::class)->except(['create', 'show', 'edit']);
    Route::resource('delivery_addresses', DeliveryAddressesController::class)->except(['create', 'show', 'edit']);
    Route::resource('announcements', AnnouncementsController::class)->except(['create', 'show', 'edit']);
    Route::resource('coupons', CouponsController::class)->except(['create', 'show', 'edit']);
    Route::resource('orders', OrdersController::class)->only(['index']);
    Route::get('/orders/{order}/delivery-slip', [OrdersController::class, 'deliverySlip'])->name('orders.delivery-slip');
});

require __DIR__ . '/auth.php';
