<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasienController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasienAuthController;
use App\Http\Controllers\PasienBookingController;
use App\Http\Controllers\ApotekerController;

Route::get('/', function () {
    return view('welcome_klinik');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::resource('pasien', PasienController::class)->names('admin.pasien');
    Route::resource('antrian', AntrianController::class)->names('admin.antrian');
    Route::patch('antrian/{antrian}/status', [AntrianController::class, 'updateStatus'])->name('admin.antrian.updateStatus');
    Route::get('/obat/edit-harga', [ObatController::class, 'editHargaMassal'])->name('admin.obat.edit_harga');
    Route::post('/obat/edit-harga', [ObatController::class, 'updateHargaMassal'])->name('admin.obat.update_harga');
    Route::get('/obat/import', [ObatController::class, 'importForm'])->name('admin.obat.import');
    Route::post('/obat/import', [ObatController::class, 'import'])->name('admin.obat.import.store');
    Route::resource('obat', ObatController::class)->names('admin.obat');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('admin.laporan.export');

});

// Dokter
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        $antrians = \App\Models\Antrian::with('pasien')->whereDate('tanggal', date('Y-m-d'))->where('status', '!=', 'selesai')->get();
        return view('dokter.dashboard', compact('antrians'));
    })->name('dokter.dashboard');

    Route::get('/rekam-medis/{antrian}/create', [RekamMedisController::class, 'create'])->name('dokter.rekam_medis.create');
    Route::post('/rekam-medis/{antrian}', [RekamMedisController::class, 'store'])->name('dokter.rekam_medis.store');
    Route::get('/rekam-medis', [RekamMedisController::class, 'index'])->name('dokter.rekam_medis.index');
    Route::get('/rekam-medis/{rekamMedi}/show', [RekamMedisController::class, 'show'])->name('dokter.rekam_medis.show');
});

// Kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', [PembayaranController::class, 'index'])->name('kasir.dashboard');
    Route::get('/bayar/{antrian}', [PembayaranController::class, 'create'])->name('kasir.create');
    Route::post('/bayar/{antrian}', [PembayaranController::class, 'store'])->name('kasir.store');
    Route::get('/invoice/{pembayaran}', [PembayaranController::class, 'show'])->name('kasir.invoice');
});

// Apoteker
Route::middleware(['auth', 'role:apoteker'])->prefix('apoteker')->group(function () {
    Route::get('/dashboard', [ApotekerController::class, 'dashboard'])->name('apoteker.dashboard');
    Route::get('/obat', [ApotekerController::class, 'obat'])->name('apoteker.obat');
    Route::get('/obat/{obat}/tambah-stok', [ApotekerController::class, 'tambahStok'])->name('apoteker.tambah_stok');
    Route::post('/obat/{obat}/tambah-stok', [ApotekerController::class, 'simpanStok'])->name('apoteker.simpan_stok');
    Route::get('/resep', [ApotekerController::class, 'resep'])->name('apoteker.resep');
    Route::get('/resep/{rekamMedis}/detail', [ApotekerController::class, 'detailResep'])->name('apoteker.detail_resep');
});



// Pasien - Setelah login
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', [PasienBookingController::class, 'dashboard'])->name('pasien.dashboard');
    Route::get('/booking', [PasienBookingController::class, 'create'])->name('pasien.booking.create');
    Route::post('/booking', [PasienBookingController::class, 'store'])->name('pasien.booking.store');
});