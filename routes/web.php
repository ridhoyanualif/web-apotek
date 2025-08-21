<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsKasir;
use App\Http\Controllers\Admin\AdminDashboard;
use App\Http\Controllers\Kasir\KasirDashboard;
use App\Http\Controllers\Kasir\CartController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\DiscountController;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Route::get('/', function () {
//     return view('auth.login');
// });

Route::middleware(['auth'])->group(function () {
    Route::get('/profile/photo/{id?}', [ProfileController::class, 'getProfilePhoto'])
        ->name('profile.photo');
    Route::get('/products/labels', [ProductController::class, 'UnduhLabel'])->name('products.labels');
    Route::resource('history', HistoryController::class)->names('history');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('admin/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/selling-report/pdf', [AdminDashboard::class, 'generatePdf'])->name('admin.generate.selling.report');

    Route::get('admin/profile', [ProfileController::class, 'index'])->name('admin.profile.index');
    // Route::get('/profile/photo/{id?}', [ProfileController::class, 'getProfilePhoto'])->name('profile.photo');
    Route::post('admin/profile/update', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('admin/profile/update-photo', [ProfileController::class, 'updatePhoto'])->name('admin.profile.update.photo');
    Route::post('admin/profile/delete-photo', [ProfileController::class, 'deletePhoto'])->name('admin.profile.delete.photo');

    Route::resource('admin/users', UserController::class)->names('admin.users');
    Route::post('admin/users/update-photo/{id}', [UserController::class, 'updatePhoto'])->name('admin.users.update.photo');
    Route::post('admin/users/delete-photo/{id}', [UserController::class, 'deletePhoto'])->name('admin.users.delete.photo');
    Route::put('admin/users/update-password/{id}', [UserController::class, 'updatePassword'])->name('admin.users.update.password');

    Route::resource('admin/categories', CategoryController::class)->names('admin.categories');
    Route::post('admin/categories/update-photo/{id}', [CategoryController::class, 'updatePhoto'])->name('admin.categories.update.photo');

    Route::resource('admin/products', ProductController::class)->names('admin.products');
    Route::post('admin/products/update-photo/{id}', [ProductController::class, 'updatePhoto'])->name('admin.products.update.photo');

    Route::resource('admin/members', MemberController::class)->names('admin.members');

    Route::resource('admin/discounts', DiscountController::class)->names('admin.discounts');
});

Route::middleware(['auth', 'kasir'])->group(function () {
    Route::get('kasir/dashboard', [KasirDashboard::class, 'index'])->name('kasir.dashboard');

    Route::get('kasir/profile', [ProfileController::class, 'index'])->name('kasir.profile.index');
    // Route::get('/profile/photo', [ProfileController::class, 'getProfilePhoto'])->middleware('auth')->name('profile.photo');
    Route::post('kasir/profile/update', [ProfileController::class, 'update'])->name('kasir.profile.update');
    Route::post('kasir/profile/update-photo', [ProfileController::class, 'updatePhoto'])->name('kasir.profile.update.photo');
    Route::post('kasir/profile/delete-photo', [ProfileController::class, 'deletePhoto'])->name('kasir.profile.delete.photo');

    Route::get('kasir/members', [MemberController::class, 'index'])->name('kasir.members.index');
    Route::post('kasir/members', [MemberController::class, 'store'])->name('kasir.members.store');
    Route::post('kasir/members/search', [MemberController::class, 'search']);

    Route::get('add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');
    Route::post('cart/decrease', [CartController::class, 'decreaseQuantity'])->name('cart.decrease');
    Route::delete('remove-from-cart', [CartController::class, 'remove'])->name('remove.from.cart');

    Route::get('pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('pos/add', [PosController::class, 'addToCart'])->name('pos.add');
    Route::post('pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');

    Route::post('pos/clear-session', function () {
        session()->forget('pos_cart');
        return response()->noContent();
    })->name('pos.clear.session');
    Route::post('pos/from-cart', [PosController::class, 'fromCart'])->name('pos.from.cart');
    Route::post('pos/send-message', [PosController::class, 'sendMessage'])->name('pos.send.message');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});
