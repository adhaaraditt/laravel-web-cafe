<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Frontend (Public)
Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');
Route::get('/uploaded-menu-images/{filename}', function (string $filename) {
    abort_if(str_contains($filename, '..'), 404);

    $path = 'menu_images/' . basename($filename);

    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = Storage::disk('public');

    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path));
})->where('filename', '[^/]+')->name('menu.uploaded_image');
Route::get('/menu', [FrontendController::class, 'menu'])->name('frontend.menu');
Route::get('/menu/{menu}', [FrontendController::class, 'menuDetail'])->name('frontend.menu.detail');

// Reservasi
Route::get('/reservasi', [ReservationController::class, 'create'])->middleware('auth')->name('frontend.reservation');
Route::post('/reservasi', [ReservationController::class, 'store'])->middleware(['auth', 'verified.required'])->name('frontend.reservation.store');
Route::post('/reservasi/notification', [ReservationController::class, 'notificationHandler'])->middleware('throttle:60,1')->name('frontend.reservation.notification');
Route::post('/reservasi/{id}/batal', [ReservationController::class, 'cancel'])->middleware(['auth', 'verified.required'])->name('frontend.reservation.cancel');
Route::post('/reservasi/{id}/bayar-dp', [ReservationController::class, 'payDp'])->middleware(['auth', 'verified.required', 'throttle:10,1'])->name('frontend.reservation.pay_dp');
Route::post('/reservasi/{id}/confirm-payment', [ReservationController::class, 'confirmPayment'])->middleware(['auth', 'verified.required', 'throttle:10,1'])->name('frontend.reservation.confirm_payment');
Route::post('/reservasi/{id}/bayar-sisa', [ReservationController::class, 'payRemaining'])->middleware(['auth', 'verified.required', 'throttle:10,1'])->name('frontend.reservation.pay_remaining');
Route::get('/reservasi/available-tables', [ReservationController::class, 'availableTables'])->middleware('auth')->name('frontend.reservation.available_tables');
Route::get('/status', [ReservationController::class, 'status'])->middleware('auth')->name('frontend.status');

// Keranjang & Checkout
Route::get('/keranjang', [FrontendController::class, 'cart'])->name('frontend.cart');
Route::post('/keranjang/checkout', [FrontendController::class, 'cartCheckout'])->middleware(['auth', 'verified.required', 'throttle:10,1'])->name('frontend.cart.checkout');
Route::get('/keranjang/selesai', [FrontendController::class, 'cartFinish'])->middleware('auth')->name('frontend.cart.finish');
Route::post('/keranjang/notification', [FrontendController::class, 'cartNotification'])->middleware('throttle:60,1')->name('frontend.cart.notification');

// Auth Frontend
Route::get('/masuk', function () {
    return view('frontend.login');
})->name('login');
Route::post('/masuk', [AuthController::class, 'customerLogin'])->middleware('throttle:20,1')->name('frontend.login.submit');
Route::get('/daftar', function () {
    return view('frontend.register');
})->name('frontend.register');
Route::post('/daftar', [AuthController::class, 'customerRegister'])->middleware('throttle:10,1')->name('frontend.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('frontend.logout');
Route::get('/profil', [AuthController::class, 'profileEdit'])->middleware('auth')->name('frontend.profile');
Route::post('/profil', [AuthController::class, 'profileUpdate'])->middleware('auth')->name('frontend.profile.update');

// Verifikasi email
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Google OAuth
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Admin (wajib login & role admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::get('/customers/export', [AdminCustomerController::class, 'export'])->name('customers.export');
    Route::patch('/customers/{customer}/toggle', [AdminCustomerController::class, 'toggle'])->name('customers.toggle');
    Route::resource('customers', AdminCustomerController::class)->except(['show']);
    Route::resource('menus', AdminMenuController::class)->except(['show']);
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory');
    Route::post('/inventory/restock', [AdminInventoryController::class, 'restock'])->name('inventory.restock');

    Route::get('/sales', [AdminDashboardController::class, 'sales'])->name('sales');
    Route::get('/sales/export-pdf', [AdminDashboardController::class, 'salesExportPdf'])->name('sales.export_pdf');

    Route::get('/reservations', [ReservationController::class, 'backendIndex'])->name('reservations');
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::patch('/reservations/{id}/status', [ReservationController::class, 'updateStatusBackend'])->name('reservations.update_status');
});

// Kasir (wajib login & role kasir)
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/menu', [KasirController::class, 'menu'])->name('menu');
    Route::get('/stock', [KasirController::class, 'stock'])->name('stock');
    Route::post('/stock/restock', [KasirController::class, 'stockRestock'])->name('stock.restock');
    Route::get('/report', [KasirController::class, 'report'])->name('report');
    Route::get('/report/export-pdf', [KasirController::class, 'reportExportPdf'])->name('report.export_pdf');
    Route::get('/reservations', [ReservationController::class, 'backendIndex'])->name('reservations');
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::patch('/reservations/{id}/status', [ReservationController::class, 'updateStatusBackend'])->name('reservations.update_status');
    Route::get('/order', [KasirController::class, 'order'])->name('order');
    Route::post('/order/checkout', [KasirController::class, 'orderCheckout'])->name('order.checkout');
    Route::post('/order/midtrans-pay', [KasirController::class, 'midtransPay'])->name('order.midtrans_pay');
    Route::post('/order/confirm-midtrans', [KasirController::class, 'confirmMidtrans'])->name('order.confirm_midtrans');
    Route::get('/order-status', [KasirController::class, 'orderStatus'])->name('order_status');
    Route::patch('/order-status/{id}/update', [KasirController::class, 'updateOrderStatus'])->name('order_status.update');
});
