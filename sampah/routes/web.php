<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RwController;
use App\Http\Controllers\RtController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\KategoriTarifController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\IuranController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);
    Route::patch('users/{user}/toggle-aktif', [UserController::class, 'toggleAktif'])->name('users.toggle-aktif');

    // Master Data
    Route::resource('rw', RwController::class);
    Route::resource('rt', RtController::class);
    Route::post('warga/import', [WargaController::class, 'import'])->name('warga.import');
    Route::resource('warga', WargaController::class);
    Route::resource('kategori-tarif', KategoriTarifController::class);
    Route::resource('periode', PeriodeController::class);
    Route::patch('periode/{periode}/tutup', [PeriodeController::class, 'tutup'])->name('periode.tutup');
    Route::patch('periode/{periode}/aktifkan', [PeriodeController::class, 'aktifkan'])->name('periode.aktifkan');

    // Input Iuran Warga
    Route::get('/iuran', [IuranController::class, 'index'])->name('iuran.index');
    Route::get('/iuran/{periode}', [IuranController::class, 'show'])->name('iuran.show');
    Route::post('/iuran/{iuran}/bayar', [IuranController::class, 'bayar'])->name('iuran.bayar');
    Route::patch('/iuran/{iuran}/batal', [IuranController::class, 'batalBayar'])->name('iuran.batal');
    Route::get('/iuran/{iuran}/kwitansi', [IuranController::class, 'kwitansi'])->name('iuran.kwitansi');

    // Laporan
    Route::get('laporan/iuran', [LaporanController::class, 'iuran'])->name('laporan.iuran');
    Route::get('laporan/iuran/export-pdf', [LaporanController::class, 'iuranPdf'])->name('laporan.iuran.pdf');
    Route::get('laporan/iuran/export-excel', [LaporanController::class, 'iuranExcel'])->name('laporan.iuran.excel');
    Route::get('laporan/per-rt', [LaporanController::class, 'perRt'])->name('laporan.per-rt');
    Route::get('laporan/cetak-nota-rt', [LaporanController::class, 'cetakNotaRt'])->name('laporan.cetak-nota-rt');
    Route::get('laporan/cetak-nota-sensus', [LaporanController::class, 'cetakNotaRtSensus'])->name('laporan.cetak-nota-sensus');
    Route::post('laporan/sensus-rt/import', [LaporanController::class, 'importSensusRt'])->name('laporan.sensus-rt.import');
    Route::put('laporan/sensus-rt/{sensusRt}', [LaporanController::class, 'updateSensusRt'])->name('laporan.sensus-rt.update');
});