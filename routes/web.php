<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController; 
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController; // <-- Tambahkan ini
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;

Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Produk (Ini yang membuat route admin.products.index tersedia)
    Route::resource('products', ProductController::class);
    
    // CRUD Pesanan & Pelanggan
    Route::resource('orders', OrderController::class);
    Route::resource('customers', CustomerController::class);
});

Route::middleware('auth')->group(function () {
    Route::post('/pembayaran/cancel/{order}', [PaymentController::class, 'cancel'])->name('payment.cancel');
    // Halaman Profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    
    // Halaman Edit Profil
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    
    // Proses Update Profil
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/pembayaran/upload/{order}', [PaymentController::class, 'uploadProof'])->name('payment.upload');
});

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

// Bisa diakses guest (akan muncul modal login)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');

// --- Area Customer (Wajib Login) ---
Route::middleware('auth')->group(function () {
    // ... route cart & checkout lainnya ...

    // Menampilkan halaman pembayaran
    Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');
    
    // Tombol "Saya Sudah Bayar" (Konfirmasi pembayaran)
    Route::post('/pembayaran/konfirmasi/{order}', [PaymentController::class, 'confirm'])->name('payment.confirm');
});

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');

// --- Halaman Publik ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

// --- Authentication (Login & Register) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // --- Area Pelanggan ---
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    // Tambahkan route lain untuk customer di sini...
});

// --- Area Admin ---
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Pastikan middleware admin Anda sudah benar (cek di App\Http\Kernel atau bootstrap/app.php)
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    // Tambahkan route resource lainnya...
});