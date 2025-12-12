<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DriverCOntroller;
use App\Http\Controllers\DriverOrderController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\RoleDriver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;


// Route Utama - bisa di akses siapa saja
Route::get('/', [AdminController::class, 'landing'])->name('landing');

// register driver
Route::post('/driver/register', [DriverCOntroller::class, 'store'])->name('driver.register');


// Menampilkan form login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Proses Login
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
// Proses Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Menampilkan form register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Menginput data user / register
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// REGISTER DRIVER
Route::post('/driver/register', [DriverCOntroller::class, 'store'])->name('driver.register');
// SUBMIT LOGIN DRIVER
Route::post('/driver/login', [DriverCOntroller::class, 'login'])->name('driver.login.submit');


// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('//admin/data-mitra', [AdminController::class, 'dataMitra'])->name('dataMitra');
    Route::get('/admin/data-driver', [AdminController::class, 'dataDriver'])->name('dataDriver');
    Route::get('/admin/data-pelanggan', [AdminController::class, 'dataPelanggan'])->name('dataPelanggan');
    Route::get('/admin/data-pesanan', [AdminController::class, 'dataPesanan'])->name('dataPesanan');
    Route::get('/admin/data-transaksi', [AdminController::class, 'dataTransaksi'])->name('dataTransaksi');
    Route::get('/admin/laporan-pendapatan', [AdminController::class, 'laporan'])->name('laporan');
    Route::get('/admin/kelola-crm', [AdminController::class, 'kelolaCRM'])->name('kelolaCRM');
    Route::post('/admin/drivers/{id}/verify', [DriverCOntroller::class, 'verify'])->name('drivers.verify');
    // profile
    // PROFILE
    Route::put('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/admin/mitra/{id}/status', [AdminController::class, 'updateMitraStatus'])
        ->name('admin.mitra.updateStatus');

    // masih gagal
    Route::post('/admin/drivers/{id}/upload-photo', [DriverCOntroller::class, 'uploadPhoto'])->name('drivers.uploadPhoto');
});


// MITRA
Route::middleware(['auth', 'role:mitra'])->group(function () {
    Route::get('/mitra/dashboard', [MitraController::class, 'dashboard'])->name('mitra.dashboard');
    Route::get('/mitra/pesanan-masuk', [MitraController::class, 'pesananMasuk'])->name('mitra.pesananMasuk');
    Route::get('/mitra/data-pesanan', [MitraController::class, 'dataPesanan'])->name('mitra.dataPesanan');
    Route::get('/mitra/data-pelanggan', [MitraController::class, 'dataPelanggan'])->name('mitra.dataPelanggan');
    Route::get('/mitra/layanan-laundry', [MitraController::class, 'layananLaundry'])->name('mitra.layananLaundry');
    Route::get('/mitra/ulasan', [MitraController::class, 'ulasan'])->name('mitra.ulasan');
    Route::get('/mitra/data-transaksi', [MitraController::class, 'dataTransaksi'])->name('mitra.dataTransaksi');
    Route::get('/mitra/laporan-pendapatan', [MitraController::class, 'laporanPendapatan'])->name('mitra.laporanPendapatan');
    Route::get('/mitra/kelola-crm', [MitraController::class, 'kelolaCRM'])->name('mitra.kelolaCRM');
    // PROFILE
    Route::put('/mitra/profile/update', [MitraController::class, 'updateProfile'])->name('mitra.profile.update');

    // KELOLA LAYANAN
    Route::post('/mitra/service/store', [ServiceController::class, 'store'])->name('mitra.service.store');
    Route::get('/mitra/service/{id}/edit', [ServiceController::class, 'edit'])->name('mitra.service.edit');
    Route::put('/mitra/service/update/{id}', [ServiceController::class, 'update'])->name('mitra.service.update');
    Route::delete('/mitra/service/{id}/delete', [ServiceController::class, 'destroy'])->name('mitra.service.delete');
});

// PELANGGAN
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/customer/pesanan', [CustomerController::class, 'pesanan'])->name('customer.pesanan');
    Route::get('/customer/mitra/{id}', [CustomerController::class, 'detailMitra'])->name('customer.mitra.detail');
    // Tambah ke keranjang
    Route::post('/customer/cart/add/{service_id}', [CartController::class, 'add'])->name('cart.add');
    // Halaman keranjang
    Route::post('/cart/ajax/increase/{id}', [CartController::class, 'ajaxIncrease'])->name('cart.ajax.increase');
    Route::post('/cart/ajax/decrease/{id}', [CartController::class, 'ajaxDecrease'])->name('cart.ajax.decrease');

    // untuk ngambil data review
    Route::get('/cart/ajax/review', [CartController::class, 'reviewCart']);
    Route::get('/checkout', [CartController::class, 'review'])->name('checkout.page');

    // ubah status
    Route::post('/midtrans/callback', [MidtransController::class, 'callback']);
    // untuk ulasan
    Route::post('/customer/review/{mitra}', [CustomerController::class, 'storeUlasan'])->name('customer.review.store');
    // proses checkout
    Route::post('/customer/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/customer/calc-shipping', [CartController::class, 'calcShipping'])->name('calc.shipping');

    // detail pesanan
    // Route::get('/customer/orders/{id}', [CustomerController::class, 'show']);
    Route::post('/voucher/check', [CartController::class, 'checkVoucher'])
        ->name('voucher.check');
});

// DRIVER
Route::middleware([RoleDriver::class])->group(function () {

    // List & mengambil order
    Route::get('/driver/orders', [DriverOrderController::class, 'index'])->name('driver.orders');
    Route::post('/driver/orders/{order}/take', [DriverOrderController::class, 'take'])->name('driver.orders.take');

    // Order aktif
    Route::get('/driver/active', [DriverOrderController::class, 'active'])->name('driver.active');

    // Update status order
    Route::post('/driver/order/{id}/status', [DriverOrderController::class, 'updateStatus'])
        ->name('driver.order.updateStatus');

    // Map order
    Route::get('/driver/orders/{order}/map', [DriverOrderController::class, 'showMap'])
        ->name('driver.order.map');

    // Profile (DriverOrderController?)
    Route::get('/driver/profile', [DriverOrderController::class, 'profile'])
        ->name('driver.profile');

    // DriverController → hanya fitur non-order
    Route::post('/driver/logout', [DriverController::class, 'logout'])->name('driver.logout');
    Route::post('/driver/update-location', [DriverController::class, 'updateLocation'])->name('driver.updateLocation');
    Route::post('/driver/toggle-online', [DriverController::class, 'toggleOnline'])->name('driver.toggleOnline');
});
