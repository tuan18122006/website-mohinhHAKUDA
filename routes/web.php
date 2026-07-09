<?php

use Illuminate\Support\Facades\Route;

// Auth
use App\Http\Controllers\AuthController;

// Client
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\ArticleController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\ProfileController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\VoucherController;

// ==========================================
// CLIENT ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/san-pham', [ProductController::class, 'index'])->name('product.index');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/tin-tuc', [ArticleController::class, 'index'])->name('article.index');
Route::get('/tin-tuc/{slug}', [ArticleController::class, 'show'])->name('article.show');

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/them-gio-hang', [CartController::class, 'add'])->name('cart.add');
Route::post('/cap-nhat-gio-hang', [CartController::class, 'update'])->name('cart.update');
Route::get('/xoa-gio-hang/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/thanh-toan', [CheckoutController::class, 'process'])->name('checkout.process');
Route::post('/thanh-toan/voucher', [CheckoutController::class, 'applyVoucher'])->name('checkout.voucher');
Route::get('/thanh-toan/vnpay/return', [CheckoutController::class, 'vnpayReturn'])->name('vnpay.return');

Route::middleware(['auth'])->group(function () {
    Route::get('/ho-so', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/ho-so', [ProfileController::class, 'update'])->name('profile.update');
});

// ==========================================
// AUTH ROUTES
// ==========================================
Route::get('/dang-nhap', [AuthController::class, 'loginForm'])->name('login');
Route::post('/dang-nhap', [AuthController::class, 'login']);
Route::get('/dang-ky', [AuthController::class, 'registerForm'])->name('register');
Route::post('/dang-ky', [AuthController::class, 'register']);
Route::get('/dang-xuat', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ADMIN ROUTES
// ==========================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Middleware kiểm tra Role sẽ được xử lý trong controller hoặc tạo thêm middleware (hiện tại xử lý trong controller cho nhanh)
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('vouchers', VoucherController::class)->except(['show']);
    
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});
