<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\controllerUmum\HomeController;
use App\Http\Controllers\controllerUmum\ContactController;

use App\Http\Controllers\controllerUser\KamarControllerUser;
use App\Http\Controllers\controllerUser\ReservasiControllerUser;
use App\Http\Controllers\controllerUser\PembayaranControllerUser;
use App\Http\Controllers\controllerUser\PemesananControllerUser;
use App\Http\Controllers\controllerUser\CheckInControllerUser;
use App\Http\Controllers\controllerUser\CheckOutControllerUser;
use App\Http\Controllers\controllerUser\ProfilControllerUser;

use App\Http\Controllers\controllerAdmin\DashboardControllerAdmin;
use App\Http\Controllers\controllerAdmin\KamarControllerAdmin;
use App\Http\Controllers\controllerAdmin\KategoriControllerAdmin;
use App\Http\Controllers\controllerAdmin\PenggunaControllerAdmin;
use App\Http\Controllers\controllerAdmin\PemesananControllerAdmin;
use App\Http\Controllers\controllerAdmin\TransaksiControllerAdmin;
use App\Http\Controllers\controllerAdmin\CheckInControllerAdmin;
use App\Http\Controllers\controllerAdmin\CheckOutControllerAdmin;
use App\Http\Controllers\controllerAdmin\ProfilControllerAdmin;

// ===== POV USER & ADMIN ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.home');
Route::get('/contact', [ContactController::class, 'index'])->name('user.contact');
Route::post('/contact', [ContactController::class, 'kirimPesan'])->name('user.contact.send');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.home');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV USER ===== //
Route::get('/kamar', [KamarControllerUser::class, 'index'])->name('user.kamar.index');
Route::get('/kamar/{id}', [KamarControllerUser::class, 'show'])->name('user.kamar.detail');

Route::get('/reservasi/create', [ReservasiControllerUser::class, 'create'])->name('user.reservasi.create');
Route::post('/reservasi', [ReservasiControllerUser::class, 'store'])->name('user.reservasi.store');
Route::get('/reservasi/{id}', [ReservasiControllerUser::class, 'show'])->name('user.reservasi.detail');

Route::get('/pembayaran', [PembayaranControllerUser::class, 'index'])->name('user.pembayaran.index');
Route::get('/pembayaran/create', [PembayaranControllerUser::class, 'create'])->name('user.pembayaran.create');
Route::post('/pembayaran', [PembayaranControllerUser::class, 'store'])->name('user.pembayaran.store');
Route::get('/riwayat-pembayaran', [PembayaranControllerUser::class, 'riwayat'])->name('user.pembayaran.riwayat');
Route::get('/pembayaran/{id}', [PembayaranControllerUser::class, 'show'])->name('user.pembayaran.detail');
Route::delete('/pembayaran/{id}', [PembayaranControllerUser::class, 'destroy'])->name('user.pembayaran.destroy');

Route::get('/pemesanan', [PemesananControllerUser::class, 'index'])->name('user.pemesanan.index');
Route::get('/pemesanan/{id}', [PemesananControllerUser::class, 'show'])->name('user.pemesanan.detail');
Route::delete('/pemesanan/{id}', [PemesananControllerUser::class, 'destroy'])->name('user.pemesanan.destroy');

Route::get('/check-in', [CheckInControllerUser::class, 'index'])->name('user.checkin.index');
Route::get('/check-in/{id}', [CheckInControllerUser::class, 'show'])->name('user.checkin.detail');
Route::post('/check-in/{id}/konfirmasi', [CheckInControllerUser::class, 'konfirmasi'])->name('user.checkin.konfirmasi');

Route::get('/check-out', [CheckOutControllerUser::class, 'index'])->name('user.checkout.index');
Route::get('/check-out/{id}', [CheckOutControllerUser::class, 'show'])->name('user.checkout.detail');
Route::post('/check-out/{id}/konfirmasi', [CheckOutControllerUser::class, 'ajukan'])->name('user.checkout.konfirmasi');

Route::get('/profil', [ProfilControllerUser::class, 'index'])->name('user.profil');
Route::get('/profil/edit', [ProfilControllerUser::class, 'edit'])->name('user.profile.edit');
Route::put('/profil', [ProfilControllerUser::class, 'update'])->name('user.profile.update');

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardControllerAdmin::class, 'index'])->name('dashboard');

    Route::resource('kamar', KamarControllerAdmin::class);
    Route::resource('kategori', KategoriControllerAdmin::class);
    Route::resource('pengguna', PenggunaControllerAdmin::class);

    Route::get('/pemesanan', [PemesananControllerAdmin::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{id}', [PemesananControllerAdmin::class, 'show'])->name('pemesanan.detail');
    Route::put('/pemesanan/{id}/status', [PemesananControllerAdmin::class, 'updateStatus'])->name('pemesanan.updateStatus');
    Route::delete('/pemesanan/{id}', [PemesananControllerAdmin::class, 'destroy'])->name('pemesanan.destroy');

    Route::get('/transaksi', [TransaksiControllerAdmin::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{id}', [TransaksiControllerAdmin::class, 'show'])->name('transaksi.detail');
    Route::put('/transaksi/{id}/verifikasi', [TransaksiControllerAdmin::class, 'verifikasi'])->name('transaksi.verifikasi');
    Route::put('/transaksi/{id}/status', [TransaksiControllerAdmin::class, 'updateStatus'])->name('transaksi.updateStatus');
    Route::delete('/transaksi/{id}', [TransaksiControllerAdmin::class, 'destroy'])->name('transaksi.destroy');

    Route::get('/check-in', [CheckInControllerAdmin::class, 'index'])->name('checkin.index');
    Route::get('/check-in/{id}', [CheckInControllerAdmin::class, 'show'])->name('checkin.detail');
    Route::post('/check-in/{id}/konfirmasi', [CheckInControllerAdmin::class, 'konfirmasi'])->name('checkin.konfirmasi');
    Route::put('/check-in/{id}', [CheckInControllerAdmin::class, 'update'])->name('checkin.update');
    Route::delete('/check-in/{id}', [CheckInControllerAdmin::class, 'destroy'])->name('checkin.destroy');

    Route::get('/check-out', [CheckOutControllerAdmin::class, 'index'])->name('checkout.index');
    Route::get('/check-out/{id}', [CheckOutControllerAdmin::class, 'show'])->name('checkout.detail');
    Route::post('/check-out/{id}/konfirmasi', [CheckOutControllerAdmin::class, 'konfirmasi'])->name('checkout.konfirmasi');
    Route::put('/check-out/{id}', [CheckOutControllerAdmin::class, 'update'])->name('checkout.update');
    Route::delete('/check-out/{id}', [CheckOutControllerAdmin::class, 'destroy'])->name('checkout.destroy');

    Route::get('/profil', [ProfilControllerAdmin::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilControllerAdmin::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilControllerAdmin::class, 'update'])->name('profil.update');
});

require __DIR__.'/auth.php';