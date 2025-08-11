<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProfilDesaController;
use App\Http\Controllers\AuthController; // Jika login manual
use App\Http\Controllers\DashboardController;

// ===================
// 🔓 Halaman Publik
// ===================
Route::get('/', fn() => view('beranda'))->name('beranda');

Route::prefix('produk')->group(function () {
    Route::get('/', fn() => view('produk.index'))->name('produk.index');
    Route::get('/{id}', fn($id) => view('produk.show', ['id' => $id]))->name('produk.show');
});

Route::prefix('umkm')->group(function () {
    Route::get('/', fn() => view('umkm.index'))->name('umkm.index');
    Route::get('/{id}', fn($id) => view('umkm.show', ['id' => $id]))->name('umkm.show');
});


Route::get('/profile-desa', fn() => view('profile_desa'))->name('profile_desa');
Route::get('/dokumentasi', fn() => view('dokumentasi.index'))->name('dokumentasi.index');
Route::get('/kontak', fn() => view('kontak'))->name('kontak');


// ===================
// 🔐 Login Admin
// ===================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ===================
// 🔒 Admin (pakai auth middleware jika tersedia)
// ===================
Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Kategori Produk
    Route::resource('kategori', KategoriProdukController::class)->names('admin.kategori');

    // CRUD Produk
    Route::resource('produk', ProdukController::class)->names('admin.produk');

    // CRUD UMKM
    Route::resource('umkm', UmkmController::class)->names('admin.umkm');

    // CRUD Dokumentasi
    Route::resource('dokumentasi', DokumentasiController::class)->names('admin.dokumentasi');

 // CRUD Dokumentasi
    Route::resource('profile-desa', ProfilDesaController::class)->names('admin.profile_desa');
	
    // About (optional static page)
    Route::resource('kontak', KontakController::class)->names('admin.kontak');
	
	
    Route::resource('about', AboutController::class)->names('admin.about'); // Terms & Privacy
    Route::get('/terms', [TermsController::class, 'index'])->name('admin.terms');
    Route::get('/privacy', [PrivacyController::class, 'index'])->name('admin.privacy');
});
