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
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ContactController;

// ===================
// 🔓 Halaman Publik
// ===================
 Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::prefix('umkm')->group(function () {
    Route::get('/', fn() => view('umkm.index'))->name('umkm.index');
    Route::get('/{id}', fn($id) => view('umkm.show', ['id' => $id]))->name('umkm.show');
});


Route::get('/profile-desa', fn() => view('profile_desa'))->name('profile_desa');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');
Route::get('/terms', fn() => view('terms'))->name('terms');
Route::get('/privacy', fn() => view('privacy'))->name('privacy');

Route::get('/produk/{id}', [ProdukController::class, 'show_public'])->name('produk.show');
Route::get('/dokumentasi/{id}', [DokumentasiController::class, 'show_public'])->name('dokumentasi.show');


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
