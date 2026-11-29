<?php

use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\BerkasPermintaanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PermintaanController;
use App\Http\Controllers\Admin\PermintaanIdentitasController;
use App\Http\Controllers\Admin\PermintaanStatusController;
use App\Http\Controllers\Admin\UmurBarangController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\Pengawas\LaporanController;
use App\Http\Controllers\Pengawas\PemusnahanController;
use App\Http\Controllers\RiwayatPengambilanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])
    ->middleware('throttle:120,1')
    ->name('beranda');

/*
|--------------------------------------------------------------------------
| Rute Publik: Pengajuan Pengambilan Barang (W5)
|--------------------------------------------------------------------------
| Tanpa middleware auth karena pengunjung tidak memiliki akun. POST dibatasi
| throttle agar tidak ada pengajuan berulang yang membanjiri server.
*/
Route::get('/barang/{barang}/ajukan', [PengajuanController::class, 'create'])
    ->middleware('throttle:30,1')
    ->name('pengajuan.create');

Route::post('/barang/{barang}/ajukan', [PengajuanController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('pengajuan.store');

Route::get('/pengajuan/berhasil', [PengajuanController::class, 'berhasil'])
    ->middleware('throttle:30,1')
    ->name('pengajuan.berhasil');

Route::get('/cek-status', [CekStatusController::class, 'index'])
    ->middleware('throttle:10,1')
    ->name('pengajuan.cek-status');

Route::get('/barang/{barang}', [BerandaController::class, 'show'])
    ->middleware('throttle:120,1')
    ->name('beranda.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->middleware('throttle:30,1')
        ->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kata-sandi', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/kata-sandi', [PasswordController::class, 'update'])->name('password.update');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// Area khusus Admin; peran lain mendapat 403 dan tamu diarahkan ke login.
Route::middleware(['auth', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
        Route::get('/permintaan/{permintaan}/identitas', [PermintaanIdentitasController::class, 'show'])->name('permintaan.identitas');
        Route::get('/permintaan/{permintaan}/identitas/{jenis}', [PermintaanIdentitasController::class, 'berkas'])
            ->whereIn('jenis', ['identitas', 'selfie'])
            ->name('permintaan.identitas.berkas');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Pengelolaan data master kategori dan barang temuan (W4).
        Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
        Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
        Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
        Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

        // Aksi perubahan status permintaan (W6); hanya Admin yang boleh memproses.
        Route::patch('/permintaan/{permintaan}/setujui', [PermintaanStatusController::class, 'setujui'])->name('permintaan.setujui');
        Route::patch('/permintaan/{permintaan}/tolak', [PermintaanStatusController::class, 'tolak'])->name('permintaan.tolak');
        Route::patch('/permintaan/{permintaan}/diambil', [PermintaanStatusController::class, 'tandaiDiambil'])->name('permintaan.diambil');

        // Verifikasi identitas pemohon (UC-15); berkas disajikan dari disk privat.
        Route::get('/permintaan/{permintaan}/berkas', [BerkasPermintaanController::class, 'show'])->name('permintaan.berkas.show');
        Route::get('/permintaan/{permintaan}/berkas/identitas', [BerkasPermintaanController::class, 'identitas'])->name('permintaan.berkas.identitas');
        Route::get('/permintaan/{permintaan}/berkas/selfie', [BerkasPermintaanController::class, 'selfie'])->name('permintaan.berkas.selfie');

        // Pemantauan umur barang dan usulan pemusnahan (UC-17/UC-19).
        Route::get('/umur-barang', [UmurBarangController::class, 'index'])->name('umur-barang.index');
        Route::post('/umur-barang/{barang}/ajukan-pemusnahan', [UmurBarangController::class, 'ajukan'])->name('umur-barang.ajukan');

        // Riwayat pengambilan (UC-18).
        Route::get('/riwayat', [RiwayatPengambilanController::class, 'index'])->name('riwayat.index');
    });

// Area khusus Pengawas; peran lain mendapat 403 dan tamu diarahkan ke login.
Route::middleware(['auth', 'active', 'role:pengawas'])
    ->prefix('pengawas')
    ->name('pengawas.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'pengawas'])->name('dashboard');

        // Persetujuan pemusnahan barang tua (UC-19).
        Route::get('/pemusnahan', [PemusnahanController::class, 'index'])->name('pemusnahan.index');
        Route::patch('/pemusnahan/{usulan}/setujui', [PemusnahanController::class, 'setujui'])->name('pemusnahan.setujui');
        Route::patch('/pemusnahan/{usulan}/tolak', [PemusnahanController::class, 'tolak'])->name('pemusnahan.tolak');

        // Riwayat pengambilan (UC-18).
        Route::get('/riwayat', [RiwayatPengambilanController::class, 'index'])->name('riwayat.index');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
            ->middleware('throttle:10,1')
            ->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])
            ->middleware('throttle:10,1')
            ->name('laporan.excel');
    });
