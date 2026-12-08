<?php
use App\Http\Controllers\{AdminController, AuthController, FlowController, MidtransController, OrderController};
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.beranda')->name('home');
Route::view('/layanan', 'pages.layanan')->name('layanan');
Route::view('/cara-kerja', 'pages.cara')->name('cara');
Route::view('/tentang', 'pages.tentang')->name('tentang');

Route::post('/midtrans/notification', [MidtransController::class, 'notify']);

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('cetak')->name('flow.')->group(function () {
        Route::get('/upload', [FlowController::class, 'upload'])->name('upload');
        Route::post('/upload', [FlowController::class, 'store'])->name('store');
        Route::get('/ringkasan', [FlowController::class, 'summary'])->name('summary');
        Route::post('/checkout', [FlowController::class, 'checkout'])->name('checkout');
        Route::get('/berkas/{item}/spesifikasi', [FlowController::class, 'spec'])->name('spec');
        Route::post('/berkas/{item}/spesifikasi', [FlowController::class, 'saveSpec'])->name('saveSpec');
        Route::delete('/berkas/{item}', [FlowController::class, 'destroy'])->name('destroy');
    });

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/pesanan/{order}/simulasi', [OrderController::class, 'simulate'])->name('orders.simulate');
    Route::get('/pesanan/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::get('/file/{item}', [OrderController::class, 'download'])->name('file.download');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/pesanan/{order}', [AdminController::class, 'update'])->name('update');
    });
});
