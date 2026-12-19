<?php

use App\Http\Controllers\Admin\AccountApprovalController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BarangRequestController;
use App\Http\Controllers\BarangTransferController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Master\BarangController;
use App\Http\Controllers\Master\KategoriBarangController;
use App\Http\Controllers\Master\LokasiGudangController;
use App\Http\Controllers\Master\SatuanController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\Transaksi\StokKeluarController;
use App\Http\Controllers\Transaksi\StokMasukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ============================================================
// SEMUA ROUTE DI BAWAH MEMERLUKAN LOGIN DAN AKUN DISETUJUI
// ============================================================
Route::middleware(['auth', 'verified', 'approved'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('scan')->name('scan.')->middleware('permission:barang.view')->group(function () {
        Route::get('/', [ScanController::class, 'index'])->name('index');
        Route::post('/lookup', [ScanController::class, 'lookup'])->name('lookup');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --------------------------------------------------------
    // NOTIFIKASI (Ajax)
    // --------------------------------------------------------
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read', [NotificationController::class, 'markRead'])->name('read');
        Route::get('/pending-count', [NotificationController::class, 'pendingApprovalCount'])->name('pending_count');
    });

    // --------------------------------------------------------
    // MASTER DATA
    // --------------------------------------------------------
    Route::prefix('master')->name('master.')->middleware('permission:barang.view')->group(function () {
        // Kategori Barang (pengelola+)
        Route::resource('kategori', KategoriBarangController::class)->middleware('role:admin,pengelola');

        // Satuan
        Route::resource('satuan', SatuanController::class)->middleware('role:admin,pengelola');

        // Supplier
        Route::resource('supplier', SupplierController::class)->middleware('role:admin,pengelola');

        // Lokasi Gudang
        Route::resource('lokasi', LokasiGudangController::class)->parameters(['lokasi' => 'lokasi'])->middleware('role:admin,pengelola');

        // Barang (all authorized roles can view via permission:barang.view)
        Route::resource('barang', BarangController::class);
    });

    // --------------------------------------------------------
    // TRANSAKSI STOK
    // --------------------------------------------------------
    Route::prefix('transaksi')->name('transaksi.')->middleware('permission:stok.masuk,stok.keluar')->group(function () {
        Route::resource('masuk', StokMasukController::class)->except(['edit', 'update'])->parameters(['masuk' => 'masuk']);
        Route::resource('keluar', StokKeluarController::class)->except(['edit', 'update'])->parameters(['keluar' => 'keluar']);
    });

    // --------------------------------------------------------
    // PEMELIHARAAN
    // --------------------------------------------------------
    Route::post('/pemeliharaan/{pemeliharaan}/selesai', [PemeliharaanController::class, 'complete'])
        ->name('pemeliharaan.complete')
        ->middleware('permission:pemeliharaan.manage');
    Route::resource('pemeliharaan', PemeliharaanController::class)->middleware('permission:pemeliharaan.manage');

    // --------------------------------------------------------
    // LAPORAN (Semua Role yang Login)
    // --------------------------------------------------------
    Route::prefix('laporan')->name('laporan.')->middleware('permission:laporan.view')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/export-pdf', [LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [LaporanController::class, 'exportExcel'])->name('export-excel');
    });

    // --------------------------------------------------------
    // PERMINTAAN BARANG ANTAR DIVISI
    // --------------------------------------------------------
    Route::prefix('permintaan')->name('requests.')->middleware('permission:request.view')->group(function () {
        Route::get('/', [BarangRequestController::class, 'index'])->name('index');
        Route::get('/buat', [BarangRequestController::class, 'create'])->name('create')->middleware('permission:request.create');
        Route::post('/', [BarangRequestController::class, 'store'])->name('store')->middleware('permission:request.create');
        Route::get('/barang-by-divisi', [BarangRequestController::class, 'getBarangByDivision'])->name('barang_by_divisi');
        Route::get('/{barangRequest}', [BarangRequestController::class, 'show'])->name('show');
        Route::post('/{barangRequest}/setujui', [BarangRequestController::class, 'approve'])->name('approve')->middleware('permission:request.approve');
        Route::post('/{barangRequest}/terima', [BarangRequestController::class, 'receive'])->name('receive');
        Route::post('/{barangRequest}/tolak', [BarangRequestController::class, 'reject'])->name('reject')->middleware('permission:request.approve');
        Route::post('/{barangRequest}/batalkan', [BarangRequestController::class, 'cancel'])->name('cancel');
    });

    // --------------------------------------------------------
    // TRANSFER BARANG ANTAR DIVISI (Admin Only)
    // --------------------------------------------------------
    Route::prefix('transfer')->name('transfers.')->middleware('permission:barang.transfer')->group(function () {
        Route::get('/', [BarangTransferController::class, 'index'])->name('index');
        Route::get('/buat', [BarangTransferController::class, 'create'])->name('create');
        Route::post('/', [BarangTransferController::class, 'store'])->name('store');
    });

    // --------------------------------------------------------
    // ADMIN: Manajemen Pengguna
    // --------------------------------------------------------
    Route::prefix('admin')->name('admin.')->group(function () {
        // User Management (Admin + Pengelola)
        Route::middleware('permission:user.view')->group(function () {
            Route::resource('users', UserController::class);
            Route::post('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle_active');
        });

        // Account Approvals (Admin + Pengelola)
        Route::middleware('permission:account_approval.manage')->prefix('persetujuan')->name('approvals.')->group(function () {
            Route::get('/', [AccountApprovalController::class, 'index'])->name('index');
            Route::post('/{user}/setujui', [AccountApprovalController::class, 'approve'])->name('approve');
            Route::post('/bulk-setujui', [AccountApprovalController::class, 'bulkApprove'])->name('bulk_approve');
            Route::post('/{user}/tolak', [AccountApprovalController::class, 'reject'])->name('reject');
        });

        // Role Management (Admin Utama only)
        Route::middleware('role:admin')->prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        });

        // Division Management (Admin Utama only)
        Route::middleware('role:admin')->prefix('divisi')->name('divisions.')->group(function () {
            Route::get('/', [DivisionController::class, 'index'])->name('index');
            Route::post('/', [DivisionController::class, 'store'])->name('store');
            Route::put('/{division}', [DivisionController::class, 'update'])->name('update');
            Route::delete('/{division}', [DivisionController::class, 'destroy'])->name('destroy');
        });

        // Activity Log (Admin Utama only)
        Route::middleware('role:admin')->prefix('log-aktivitas')->name('activity_logs.')->group(function () {
            Route::get('/', [ActivityLogController::class, 'index'])->name('index');
            Route::get('/export-excel', [ActivityLogController::class, 'exportExcel'])->name('export_excel');
        });
    });
});

require __DIR__.'/auth.php';
