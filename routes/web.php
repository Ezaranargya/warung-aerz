<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| ✅ PUBLIC ROUTES (Tanpa Login) - UNTUK GUEST/CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'index'])->name('public.home');

// ✅✅✅ PENTING: Public routes HARUS pakai prefix /public/
Route::get('/public/categories/{id}', [CategoryController::class, 'showPublic'])->name('public.categories.show');
Route::get('/public/products/{id}', [ProductController::class, 'showPublic'])->name('public.products.show'); // ✅ Updated untuk carousel

// ✅ PUBLIC TRANSACTION ROUTES - UNTUK GUEST (TANPA LOGIN)
Route::prefix('public')->name('public.')->group(function () {
    Route::get('/cart', [PublicController::class, 'cart'])->name('cart');
    Route::match(['GET', 'POST'], '/cart/summary', [PublicController::class, 'cartSummary'])->name('cart.summary');
    Route::post('/cart/order', [PublicController::class, 'storeOrder'])->name('cart.order');
    Route::get('/order/{orderCode}', [PublicController::class, 'orderStatus'])->name('order.status');
});

/*
|--------------------------------------------------------------------------
| ✅ ADMIN PORTAL - URL TERSEMBUNYI 
|--------------------------------------------------------------------------
*/

Route::get('/warung-aerz-admin-portal-2025', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('admin.portal');

/*
|--------------------------------------------------------------------------
| ✅ AUTHENTICATED ROUTES (Setelah Login) - UNTUK ADMIN/STAFF/OPERATOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // About page
    Route::get('/about', function () {
        return view('about');
    })->name('about');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ============================================
    // ✅ CATEGORIES - UNTUK AUTHENTICATED USERS
    // ============================================
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{id}', [CategoryController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // ✅ PRODUCTS - UNTUK AUTHENTICATED USERS
    // ============================================
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}', [ProductController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // ✅ TRANSACTIONS - UNTUK AUTHENTICATED USERS
    // ============================================
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/create', [TransactionController::class, 'create'])->name('create');
        Route::post('/summary', [TransactionController::class, 'summary'])->name('summary');
        Route::get('/confirmation', [TransactionController::class, 'confirmation'])->name('confirmation');
        Route::get('/history', [TransactionController::class, 'history'])->name('history');
        Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
        Route::get('/{transaction}/print', [TransactionController::class, 'printReceipt'])->name('print'); // ✅ TAMBAHKAN INI
        Route::post('/', [TransactionController::class, 'store'])->name('store');
        Route::post('/store-cart', [TransactionController::class, 'storeCart'])->name('store-cart');
        Route::post('/store-multiple', [TransactionController::class, 'storeMultiple'])->name('store-multiple');
        Route::delete('/{transaction}', [TransactionController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // ✅ USERS - UNTUK AUTHENTICATED USERS
    // ============================================
    Route::resource('users', UserController::class);
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/{user}/change-role', [UserController::class, 'changeRole'])->name('users.change-role');
});

// ============================================
// ✅ ORDERS - UNTUK AUTHENTICATED USERS
// ============================================
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/{orderCode}', [OrderController::class, 'show'])->name('show');
    Route::post('/{orderCode}/approve', [OrderController::class, 'approve'])->name('approve');
    Route::post('/{orderCode}/reject', [OrderController::class, 'reject'])->name('reject');
    Route::post('/{orderCode}/complete', [OrderController::class, 'complete'])->name('complete');
    Route::delete('/{orderCode}', [OrderController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';