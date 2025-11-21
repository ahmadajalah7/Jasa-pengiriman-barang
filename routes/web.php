<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PembayaranController;
use App\Models\User;
use App\Models\TTransactionTab;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
| Routes accessible without authentication.
*/


Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role->title;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pelanggan' => redirect()->route('pelanggan.dashboard'),
            'driver' => redirect()->route('driver.dashboard'),
            default => abort(403, 'Tidak dikenali'),
        };
    }

    // Kalau belum login, tampilkan halaman profil perusahaan
    return view('landing');
})->name('landing');

Route::get('/profil-perusahaan', function () {return view('landing');})->name('landing.profil');

// berita
Route::view('/blog/peralatan-poton', 'blog.poton')->name('blog.poton');
Route::view('/blog/sulton-awaluddin', 'blog.awaluddin')->name('blog.awaluddin');
Route::view('/blog/sparepart-ikn', 'blog.ikn')->name('blog.ikn');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (role: admin)
|--------------------------------------------------------------------------
*/



Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/dashboard', [OwnerController::class, 'index'])->name('owner.dashboard');
    Route::get('/owner/laporan', [OwnerController::class, 'laporan'])->name('owner.laporan');
    Route::get('/owner/profile', [OwnerController::class, 'profile'])->name('owner.profile');
    Route::put('/owner/profile', [OwnerController::class, 'updateProfile'])->name('owner.profile.update');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/kelola', [AdminController::class, 'kelola'])->name('kelola');
    Route::get('/admin/user', [AdminController::class, 'user'])->name('user');
    Route::get('/admin/status', [AdminController::class, 'status'])->name('status');
    Route::get('/admin/tarif', [AdminController::class, 'tarif'])->name('tarif');
    Route::get('/admin/barang', [AdminController::class, 'barang'])->name('barang');

    // Laporan
    Route::get('/admin/laporan', [AdminController::class, 'laporanIndex'])->name('admin.laporan.index');
    Route::post('/admin/laporan/filter', [AdminController::class, 'laporanFilter'])->name('admin.laporan.filter');
    Route::post('/admin/laporan/result', [AdminController::class, 'laporanFilter'])->name('admin.laporan.result');
    Route::get('/admin/laporan/cetak-pdf/{filter}', [AdminController::class, 'laporanExportPDF'])->name('admin.laporan.cetak.pdf');
    Route::get('/admin/laporan/export/{filter}/pdf', [AdminController::class, 'laporanExportPDF'])->name('admin.laporan.export.pdf');

    // Tracking Driver
    Route::get('/admin/tracking', [AdminController::class, 'trackingPage'])->name('admin.tracking');
    Route::get('/admin/tracking-data', [AdminController::class, 'getDriverTrackingData'])->name('admin.tracking.data');

    // Transaksi
    Route::get('/admin/transaction', [AdminController::class, 'transaction'])->name('admin.transaction');
    Route::get('/admin/transaction/{id}', [AdminController::class, 'showTransaction'])->name('admin.transaction.show');
    Route::post('/admin/transaction/{id}/approve', [AdminController::class, 'approveTransaction'])->name('admin.transaction.approve');
    Route::post('/admin/transaction/{id}/verifikasi', [AdminController::class, 'verifikasiPembayaran'])->name('admin.transaction.verifikasi');
    Route::post('/admin/transaction/{id}/cancel', [AdminController::class, 'cancelTransaction'])->name('admin.transaction.cancel');
    Route::post('/admin/transaction/{id}/finish', [AdminController::class, 'finishTransaction'])->name('admin.transaction.finish');

    // Profile
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::put('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
});

/*
|--------------------------------------------------------------------------
| Pelanggan Routes (role: pelanggan)
|--------------------------------------------------------------------------
*/
Route::prefix('pelanggan')->middleware(['auth', 'role:pelanggan'])->group(function () {

    // Dashboard
    Route::get('dashboard', [PelangganController::class, 'index'])->name('pelanggan.dashboard');

    // Barang
    Route::get('barang', [PelangganController::class, 'myBarang'])->name('pelanggan.barang.index');
    Route::get('barang/create', [PelangganController::class, 'create'])->name('pelanggan.barang.create');
    Route::post('barang', [PelangganController::class, 'store'])->name('pelanggan.barang.store');
    Route::get('barang/{id}', [PelangganController::class, 'show'])->name('pelanggan.barang.show');
    Route::get('barang/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.barang.edit');
    Route::put('barang/{id}', [PelangganController::class, 'update'])->name('pelanggan.barang.update');
    Route::delete('barang/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.barang.destroy');

    // Estimasi tarif
    Route::post('/cek-tarif', [PelangganController::class, 'hitungEstimasiHarga'])->name('cek.tarif');

    // Transaksi
    Route::get('transaction', [PelangganController::class, 'myTransaction'])->name('pelanggan.transaction.index');
    Route::post('transaksi/{id}/bayar', [PelangganController::class, 'bayar'])->name('pelanggan.transaksi.bayar');
    Route::get('transaksi/pdf/{id}', [PelangganController::class, 'downloadPDF'])->name('pelanggan.transaksi.pdf');
    Route::delete('transaksi/hapus/{id}', [PelangganController::class, 'destroyTransaction'])->name('pelanggan.transaksi.delete');
    Route::post('/cek-tarif', [PelangganController::class, 'cekTarif'])->name('cek.tarif');

    // Profil
    Route::get('/profile', [PelangganController::class, 'profil'])->name('pelanggan.profile');
    Route::put('/profile', [PelangganController::class, 'updateProfil'])->name('pelanggan.profile.update');

    // Tracking
    Route::get('tracking/{id}/map', [PelangganController::class, 'showTrackingMap'])->name('pelanggan.tracking.map');
    Route::get('tracking/{id}/lokasi', [PelangganController::class, 'getDriverLocation'])->name('pelanggan.tracking.lokasi');
    Route::get('tracking', [PelangganController::class, 'tracking'])->name('pelanggan.tracking');

    // pembayaran
    Route::post('/pembayaran/checkout', [PembayaranController::class, 'checkout'])->name('pembayaran.checkout');

});

/*
|--------------------------------------------------------------------------
| Driver Routes (role: driver)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:driver'])->group(function () {
    Route::get('/driver/dashboard', [DriverController::class, 'index'])->name('driver.dashboard');
    Route::post('/driver/approve/{barangId}', [DriverController::class, 'approve'])->name('driver.approve');
    Route::get('/driver/selesai/{barangId}', [DriverController::class, 'selesaikanForm'])->name('driver.selesai.form'); // Form upload bukti
    Route::post('/driver/selesai/{barangId}', [DriverController::class, 'selesai'])->name('driver.selesai');
    Route::get('/driver/barang-diproses', [DriverController::class, 'barangDiproses'])->name('driver.barang.diproses');
    Route::get('/riwayat-transaksi', [DriverController::class, 'riwayatTransaksi'])->name('driver.riwayat');
    Route::get('/driver/riwayat-transaksi/pdf/{id}', [DriverController::class, 'downloadRiwayatSinglePDF'])->name('driver.riwayat.pdf.single');
    Route::post('/driver/update-location', [DriverController::class, 'updateLocation'])->name('driver.update.location');
    Route::post('/driver/update-location-manual', [DriverController::class, 'updateLocation'])->name('driver.update.location.manual');

    // Profile
    Route::get('/driver/profil', [DriverController::class, 'profil'])->name('driver.profile');
    Route::put('/driver/profil', [DriverController::class, 'updateProfil'])->name('driver.profile.update');
});

/*
|--------------------------------------------------------------------------
| Additional Public / Misc Routes
|--------------------------------------------------------------------------
*/

Route::get('/pelanggan/driver-location/{transaksiId}', function ($transaksiId) {
    $transaksi = \App\Models\TTransactionTab::with('user')->findOrFail($transaksiId);
    $driver = $transaksi->user;

    if ($driver && $driver->latitude && $driver->longitude) {
        return response()->json([
            'success' => true,
            'latitude' => $driver->latitude,
            'longitude' => $driver->longitude
        ]);
    }

    return response()->json(['success' => false]);
})->name('pelanggan.driver.location');




// Duplicate route removed (already declared above with middleware)
// Route::post('/driver/update-location', [DriverController::class, 'updateLocation'])->name('driver.updateLocation')->middleware('auth', 'role:driver');

