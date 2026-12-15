<?php

use App\Http\Controllers\Admin\ArsipDataController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\BerkasPermintaanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PermintaanController;
use App\Http\Controllers\Admin\PermintaanStatusController;
use App\Http\Controllers\Admin\UmurBarangController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\Pengawas\LaporanController;
use App\Http\Controllers\Pengawas\PemusnahanController;
use App\Http\Controllers\RiwayatPengambilanController;
use App\Http\Controllers\TimPengembangController;
use App\Http\Controllers\UserAvatarController;
use Illuminate\Support\Facades\Route;

Route::post('/locale', [LocaleController::class, 'update'])
    ->middleware('throttle:60,1,locale')
    ->name('locale.update');

Route::get('/', [BerandaController::class, 'index'])
    ->middleware('throttle:120,1,beranda')
    ->name('beranda');

/*
|--------------------------------------------------------------------------
| Rute Publik: Pengajuan Pengambilan Barang
|--------------------------------------------------------------------------
| Tanpa middleware auth karena pengunjung tidak memiliki akun. POST dibatasi
| throttle agar tidak ada pengajuan berulang yang membanjiri server.
*/
Route::get('/barang/{barang}/ajukan', [PengajuanController::class, 'create'])
    ->middleware('throttle:30,1,form')
    ->name('pengajuan.create');

Route::post('/barang/{barang}/ajukan', [PengajuanController::class, 'store'])
    ->middleware(['throttle:5,1,ajukan', 'throttle:20,1440,ajukan-hari'])
    ->name('pengajuan.store');

Route::get('/pengajuan/berhasil', [PengajuanController::class, 'berhasil'])
    ->middleware('throttle:30,1,berhasil')
    ->name('pengajuan.berhasil');

Route::get('/cek-status', [CekStatusController::class, 'index'])
    ->middleware('throttle:10,1,cek-resi')
    ->name('pengajuan.cek-status');

// Halaman tim pengembang (dulu popover di footer).
Route::get('/tim-pengembang', [TimPengembangController::class, 'index'])
    ->middleware('throttle:120,1,beranda')
    ->name('tim-pengembang');

// Halaman tanya jawab publik; teksnya murni dari berkas bahasa.
Route::get('/faq', [FaqController::class, 'index'])
    ->middleware('throttle:120,1,beranda')
    ->name('faq');

Route::get('/barang/{barang}', [BerandaController::class, 'show'])
    ->middleware('throttle:120,1,detail')
    ->name('beranda.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->middleware('throttle:30,1,login-get')
        ->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1,login-post')
        ->name('login.store');
});

Route::middleware(['auth', 'active', 'password.changed'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/panel/users/{user}/avatar', [UserAvatarController::class, 'show'])
        ->middleware('throttle:120,1,user-avatar')
        ->name('panel.users.avatar');
    Route::get('/kata-sandi', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/kata-sandi', [PasswordController::class, 'update'])
        ->middleware('throttle:6,1,kata-sandi')
        ->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

// Area khusus Admin; peran lain mendapat 403 dan tamu diarahkan ke login.
Route::middleware(['auth', 'active', 'password.changed', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        // Impor dan ekspor arsip data ZIP (khusus Admin).
        Route::get('/arsip', [ArsipDataController::class, 'index'])->name('arsip.index');
        Route::post('/arsip/ekspor', [ArsipDataController::class, 'ekspor'])
            ->middleware('throttle:10,1,arsip-ekspor')
            ->name('arsip.ekspor');
        Route::post('/arsip/impor', [ArsipDataController::class, 'impor'])
            ->middleware('throttle:10,1,arsip-impor')
            ->name('arsip.impor');

        // Pengelolaan data master kategori dan barang temuan.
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

        // Aksi perubahan status permintaan; hanya Admin yang boleh memproses.
        Route::patch('/permintaan/{permintaan}/setujui', [PermintaanStatusController::class, 'setujui'])->name('permintaan.setujui');
        Route::patch('/permintaan/{permintaan}/tolak', [PermintaanStatusController::class, 'tolak'])->name('permintaan.tolak');
        Route::patch('/permintaan/{permintaan}/diambil', [PermintaanStatusController::class, 'tandaiDiambil'])->name('permintaan.diambil');

        // Verifikasi identitas pemohon (UC-15); berkas disajikan dari disk privat.
        Route::get('/permintaan/{permintaan}/berkas', [BerkasPermintaanController::class, 'show'])
            ->middleware('throttle:60,1,berkas')
            ->name('permintaan.berkas.show');
        Route::get('/permintaan/{permintaan}/berkas/identitas', [BerkasPermintaanController::class, 'identitas'])
            ->middleware('throttle:60,1,berkas')
            ->name('permintaan.berkas.identitas');
        Route::get('/permintaan/{permintaan}/berkas/selfie', [BerkasPermintaanController::class, 'selfie'])
            ->middleware('throttle:60,1,berkas')
            ->name('permintaan.berkas.selfie');

        // Pemantauan umur barang dan usulan pemusnahan (UC-17/UC-19).
        Route::get('/umur-barang', [UmurBarangController::class, 'index'])->name('umur-barang.index');
        Route::post('/umur-barang/{barang}/ajukan-pemusnahan', [UmurBarangController::class, 'ajukan'])->name('umur-barang.ajukan');

        // Riwayat pengambilan (UC-18).
        Route::get('/riwayat', [RiwayatPengambilanController::class, 'index'])->name('riwayat.index');
    });

// Area khusus Pengawas; peran lain mendapat 403 dan tamu diarahkan ke login.
Route::middleware(['auth', 'active', 'password.changed', 'role:pengawas'])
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
            ->middleware('throttle:10,1,laporan')
            ->name('laporan.pdf');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])
            ->middleware('throttle:10,1,laporan')
            ->name('laporan.excel');
    });
