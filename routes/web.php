<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HalamanDepanController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KeluarBarangController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DetailProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PengajuanBarangMasukController;
use App\Http\Controllers\POController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use App\Http\Controllers\Auth\GoogleController;

Route::get('/login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/', function (){
    return redirect()->route('backend.login');
});
Route::get('backend/beranda',[BerandaController::class,'berandaBackend'])->name('backend.beranda');
// Rute untuk halaman beranda backend
Route::get('/backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda');

// Rute untuk halaman statistik
Route::get('/backend/statistika', [BerandaController::class, 'berandaStatistika'])->name('backend.statistika');
Route::get('/beranda', [DashboardController::class, 'index'])->name('backend.dashboard.index');
Route::get('keluar-barang', [KeluarBarangController::class, 'index'])->name('keluar-barang.index');
Route::get('frontend/HalamanDepan', [HalamanDepanController::class, 'HalamanDepanBackend'])->name('backend.HalamanDepan.index');
Route::get('frontend/HalamanTentang', [AboutController::class, 'HalamanTentang'])->name('backend.HalamanTentang.index');
Route::get('frontend/HalamanLokasi', [LokasiController::class, 'HalamanLokasi'])->name('backend.HalamanLokasi.index');
Route::get('frontend/HalamanTutorial', [TutorialController::class, 'HalamanTutorial'])->name('backend.HalamanTutorial.index');
Route::get('frontend/DetalProduk', [DetailProdukController::class, 'DetailProduk'])->name('backend.DetailProduk.index');
Route::get('/help', [SupportController::class, 'index'])->name('help.index');
Route::get('/documentation', [DocumentationController::class, 'index'])->name('documentation.index');
Route::get('backend/login',[LoginController::class,'loginBackend'])->name('backend.login');
Route::post('backend/login',[LoginController::class,'authenticateBackend'])->name('backend.login');
Route::post('backend/logout',[LoginController::class,'logoutBackend'])->name('backend.logout');
// Route untuk User 
// Route::resource('backend/user', UserController::class)->middleware('auth'); 
Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth'); 
// Route untuk laporan user 
Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])->name('backend.laporan.formuser')->middleware('auth'); 
Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])->name('backend.laporan.cetakuser')->middleware('auth'); 
Route::resource('backend/kategori', KategoriController::class, ['as' => 'backend'])->middleware('auth'); 
Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])->middleware('auth'); 
// Route untuk menambahkan foto 
Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])->name('backend.foto_produk.store')->middleware('auth'); 
// Route untuk menghapus foto 
Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])->name('backend.foto_produk.destroy')->middleware('auth'); 
// Untuk Cetak produk
Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])->name('backend.laporan.formproduk')->middleware('auth'); 
Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])->name('backend.laporan.cetakproduk')->middleware('auth');
// Untuk Cetak produk
Route::get('backend/laporan/formkeluar', [KeluarBarangController::class, 'formKeluar'])->name('backend.laporan.formkeluar')->middleware('auth'); 
Route::post('backend/laporan/cetakkeluar', [KeluarBarangController::class, 'cetakKeluar'])->name('backend.laporan.cetakkeluar')->middleware('auth');
Route::get('keluar-barang/create', [KeluarBarangController::class, 'create'])->name('keluar-barang.create');
Route::post('keluar-barang/store', [KeluarBarangController::class, 'store'])->name('keluar-barang.store');
Route::put('keluar-barang/{id}', [KeluarBarangController::class, 'update'])->name('keluar-barang.update')->middleware('auth');
Route::delete('keluar-barang/destroy/{id}', [KeluarBarangController::class, 'destroy'])->name('keluar-barang.destroy');
Route::get('keluar-barang/edit/{id}', [KeluarBarangController::class, 'edit'])->name('keluar-barang.edit');
// Menampilkan halaman registrasi
Route::get('backend/register', [RegisterController::class, 'showRegistrationForm'])->name('backend.register');

// Menangani pengiriman form registrasi
Route::post('backend/register', [RegisterController::class, 'register'])->name('backend.register');
Route::post('/password/email', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('password.update');
Route::get('/forgot-password', function () {
    return view('auth.passwords.email'); // Pastikan file view ini ada
})->name('password.request');
Route::middleware(['auth'])->group(function () {
    // Resource tanpa metode 'show'
    Route::resource('barang-masuk', BarangMasukController::class)->except(['show']);
    
    // Rute tambahan
    Route::get('barang-masuk/form', [BarangMasukController::class, 'formMasuk'])->name('barang-masuk.form');
    Route::post('barang-masuk/cetak', [BarangMasukController::class, 'cetakMasuk'])->name('barang-masuk.cetak');
});
Route::post('/barang-masuk/{id}/konfirmasi', [BarangMasukController::class, 'konfirmasi'])->name('barang-masuk.konfirmasi');
Route::post('/keluar-barang/konfirmasi/{id}', [KeluarBarangController::class, 'konfirmasi'])->name('keluar-barang.konfirmasi');
// Route untuk Customer
Route::resource('backend/customer', CustomerController::class, ['as' => 'backend'])->middleware('auth');

//API Google
Route::get('/auth/redirect', [CustomerController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/google/callback', [CustomerController::class, 'callback'])->name('auth.callback');
// Logout
Route::post('/logout', [CustomerController::class, 'logout'])->name('logout');
Route::resource('customer', CustomerController::class);
Route::get('/barang-masuk/{id}/detail', [BarangMasukController::class, 'show'])->name('barang-masuk.detail');
Route::get('/keluar-barang/{id}', [KeluarBarangController::class, 'show'])->name('backend.v_keluar_barang.show');
Route::middleware(['auth'])->group(function () {
    Route::get('/pengajuan', [PengajuanBarangMasukController::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan/store', [PengajuanBarangMasukController::class, 'store'])->name('pengajuan.store');
    Route::post('/pengajuan/konfirmasi/{id}', [PengajuanBarangMasukController::class, 'konfirmasi'])->name('pengajuan.konfirmasi');
    Route::delete('/pengajuan/{id}', [PengajuanBarangMasukController::class, 'destroy'])->name('pengajuan.destroy');
});
Route::get('/po', [POController::class, 'index'])->name('po.index');
Route::post('/purchase-order/store', [POController::class, 'store'])->name('po.store');
Route::get('/po/create', [POController::class, 'create'])->name('po.create');
Route::get('/po/{kode}', [POController::class, 'show'])->name('po.show');