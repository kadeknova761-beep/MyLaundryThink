<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner\DashboardController as OwnerController;
use App\Http\Controllers\Staff\DashboardController as StaffController;
use App\Http\Controllers\Customer\OrderController as CustomerController;
use App\Http\Controllers\Staff\WalkinController;

// ─── Public Pages ─────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services');
Route::get('/harga', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/cek-pesanan', [HomeController::class, 'trackOrder'])->name('track');
Route::post('/cek-pesanan', [HomeController::class, 'doTrackOrder'])->name('track.check');

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Owner Panel ──────────────────────────────────────────────────────────────
Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
    Route::get('/orders', [OwnerController::class, 'orders'])->name('orders');
    Route::patch('/orders/{order}/status', [OwnerController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/staff', [OwnerController::class, 'staff'])->name('staff');
    Route::post('/staff', [OwnerController::class, 'storeStaff'])->name('staff.store');
    Route::patch('/staff/{user}/toggle', [OwnerController::class, 'toggleStaffStatus'])->name('staff.toggle');
    Route::get('/services', [OwnerController::class, 'services'])->name('services');
    Route::post('/services', [OwnerController::class, 'storeService'])->name('services.store');
    Route::patch('/services/{service}', [OwnerController::class, 'updateService'])->name('services.update');
    Route::get('/customers', [OwnerController::class, 'customers'])->name('customers');
    Route::get('/settings', [OwnerController::class, 'settings'])->name('settings');
    Route::post('/settings', [OwnerController::class, 'updateSettings'])->name('settings.update');
    Route::get('/reports', [OwnerController::class, 'reports'])->name('reports');
});

// ─── Staff Panel ──────────────────────────────────────────────────────────────
Route::prefix('staff')->name('staff.')->middleware(['auth', 'role:staff,owner'])->group(function () {
    Route::get('/dashboard', [StaffController::class, 'index'])->name('dashboard');
    Route::get('/orders', [StaffController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [StaffController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [StaffController::class, 'updateStatus'])->name('orders.status');
    Route::patch('/orders/{order}/take', [StaffController::class, 'takeOrder'])->name('orders.take');
    Route::patch('/orders/{order}/weight', [StaffController::class, 'updateWeight'])->name('orders.weight');
    // Walk-in & Rak
    Route::get('/walkin', [WalkinController::class, 'create'])->name('walkin.create');
    Route::post('/walkin', [WalkinController::class, 'store'])->name('walkin.store');
    Route::get('/walkin/{order}/receipt', [WalkinController::class, 'receipt'])->name('walkin.receipt');
    Route::get('/racks', [WalkinController::class, 'racks'])->name('racks');
    Route::post('/racks', [WalkinController::class, 'storeRack'])->name('racks.store');
    Route::post('/racks/{rack}/clear', [WalkinController::class, 'clearRack'])->name('racks.clear');
    Route::patch('/orders/{order}/rack', [WalkinController::class, 'assignRack'])->name('orders.rack');
});

// ─── Customer Panel ───────────────────────────────────────────────────────────
Route::prefix('customer')->name('customer.')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [CustomerController::class, 'orderHistory'])->name('orders');
    Route::get('/orders/create', [CustomerController::class, 'createOrder'])->name('orders.create');
    Route::post('/orders', [CustomerController::class, 'storeOrder'])->name('orders.store');
    Route::get('/orders/{order}', [CustomerController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [CustomerController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/{order}/review', [CustomerController::class, 'submitReview'])->name('orders.review');
    Route::get('/profile', [CustomerController::class, 'profile'])->name('profile');
    Route::patch('/profile', [CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::post('/promo/check', [CustomerController::class, 'checkPromo'])->name('promo.check');
    Route::post('/notifications/{notification}/read', [CustomerController::class, 'markNotificationRead'])->name('notifications.read');
});
