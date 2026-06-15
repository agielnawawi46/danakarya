<?php

use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Anggota\AngsuranController;
use App\Http\Controllers\Anggota\PinjamanController;
use App\Http\Controllers\Anggota\ProfilController;
use App\Http\Controllers\Anggota\ShuController as AnggotaShuController;
use App\Http\Controllers\Anggota\SimpananController;
use App\Http\Controllers\Pengawas\AuditPinjamanController;
use App\Http\Controllers\Pengawas\AuditSimpananController;
use App\Http\Controllers\Pengawas\DataAnggotaController;
use App\Http\Controllers\Pengawas\LaporanShuController;
use App\Http\Controllers\Pengawas\RekapAngsuranController;
use App\Http\Controllers\Pengurus\InputAngsuranController;
use App\Http\Controllers\Pengurus\KelolaPinjamanController;
use App\Http\Controllers\Pengurus\LaporanHarianController;
use App\Http\Controllers\Pengurus\ShuController as PengurusShuController;
use App\Http\Controllers\Pengurus\TransaksiSimpananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\ProfilController as SuperAdminProfilController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Exceptions\RoleDoesNotExist;

Route::view('/', 'welcome');

Route::get('/dashboard', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    try {
        if ($user->hasRole('super_admin')) {
            return redirect()->route('super-admin.dashboard');
        }
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasRole('anggota')) {
            return redirect()->route('anggota.dashboard');
        }
        if ($user->hasRole('pengurus')) {
            return redirect()->route('pengurus.dashboard');
        }
        if ($user->hasRole('pengawas')) {
            return redirect()->route('pengawas.dashboard');
        }
    } catch (RoleDoesNotExist $e) {
        return redirect()->route('login');
    }

    return redirect()->route('login');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// GROUP SUPER ADMIN
// ==========================================
Route::prefix('super-admin')->as('super-admin.')->middleware(['auth', 'role.redirect', 'permission:manage-organization|manage-users'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/store-admin', [DashboardController::class, 'storeAdmin'])->name('store-admin');
    Route::delete('/dashboard/user/{user}', [DashboardController::class, 'destroy'])->name('destroy-user');
    Route::put('/dashboard/user/{user}', [DashboardController::class, 'update'])->name('update-user');
    Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
    Route::get('/profil', [SuperAdminProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [SuperAdminProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [SuperAdminProfilController::class, 'updatePassword'])->name('profil.password');
});

// ==========================================
// GROUP ADMIN
// ==========================================
Route::prefix('admin')->as('admin.')->middleware(['auth', 'role.redirect', 'permission:manage-organization|manage-users|manage-payrolls|manage-settings'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Rute Organisasi / Aturan Perusahaan
    Route::get('/organisasi', [OrganizationController::class, 'index'])->middleware('permission:manage-organization')->name('organisasi.index');
    Route::post('/organisasi', [OrganizationController::class, 'store'])->middleware('permission:manage-organization')->name('organisasi.store');
    Route::put('/organisasi', [OrganizationController::class, 'store'])->middleware('permission:manage-organization')->name('organisasi.update');

    // Rute Manajemen Pengguna (CRUD)
    Route::get('/pengguna', [UserManagementController::class, 'index'])->middleware('permission:manage-users')->name('pengguna');
    Route::get('/pengguna/data', [UserManagementController::class, 'getData'])->middleware('permission:manage-users')->name('pengguna.data');
    Route::post('/pengguna', [UserManagementController::class, 'store'])->middleware('permission:manage-users')->name('pengguna.store');
    Route::put('/pengguna/{user}', [UserManagementController::class, 'update'])->middleware('permission:manage-users')->name('pengguna.update');
    Route::patch('/pengguna/{user}/status', [UserManagementController::class, 'toggleStatus'])->middleware('permission:manage-users')->name('pengguna.status');
    Route::delete('/pengguna/{user}', [UserManagementController::class, 'destroy'])->middleware('permission:manage-users')->name('pengguna.destroy');

    // Rute Penggajian
    Route::get('/penggajian', [PayrollController::class, 'index'])->middleware('permission:manage-payrolls')->name('penggajian');
    Route::post('/penggajian/batch', [PayrollController::class, 'batchProcess'])->middleware('permission:manage-payrolls')->name('penggajian.batch');

    // Rute Profil Akun
    Route::get('/profil', [SettingsController::class, 'index'])->middleware('permission:manage-settings')->name('profil');
    Route::put('/profil', [SettingsController::class, 'updateProfile'])->middleware('permission:manage-settings')->name('profil.update');
    Route::put('/profil/password', [SettingsController::class, 'updatePassword'])->middleware('permission:manage-settings')->name('profil.password');
});

// ==========================================
// GROUP ANGGOTA
// ==========================================
Route::prefix('anggota')->as('anggota.')->middleware(['auth', 'role.redirect', 'permission:view-savings|view-loans|view-installments|view-shu|manage-profile'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Anggota\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/simpanan', [SimpananController::class, 'index'])->middleware('permission:view-savings')->name('simpanan');
    Route::post('/simpanan', [SimpananController::class, 'store'])->middleware('permission:view-savings')->name('simpanan.store');
    Route::get('/pinjaman', [PinjamanController::class, 'index'])->middleware('permission:view-loans')->name('pinjaman');
    Route::post('/pinjaman', [PinjamanController::class, 'store'])->middleware('permission:view-loans')->name('pinjaman.store');
    Route::get('/angsuran', [AngsuranController::class, 'index'])->middleware('permission:view-installments')->name('angsuran');
    Route::post('/angsuran/bayar', [AngsuranController::class, 'bayar'])->middleware('permission:view-installments')->name('angsuran.bayar');
    Route::get('/shu', [AnggotaShuController::class, 'index'])->middleware('permission:view-shu')->name('shu');
    Route::post('/shu', [AnggotaShuController::class, 'store'])->middleware('permission:view-shu')->name('shu.store');
    Route::get('/profil', [ProfilController::class, 'index'])->middleware('permission:manage-profile')->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->middleware('permission:manage-profile')->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->middleware('permission:manage-profile')->name('profil.password');
});

// ==========================================
// GROUP PENGURUS
// ==========================================
Route::prefix('pengurus')->as('pengurus.')->middleware(['auth', 'role.redirect', 'permission:manage-savings-transactions|manage-loans|input-installments|view-daily-reports|view-monitoring-data'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Pengurus\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/transsimpanan', [TransaksiSimpananController::class, 'index'])->middleware('permission:manage-savings-transactions')->name('transsimpanan');
    Route::post('/transsimpanan', [TransaksiSimpananController::class, 'store'])->middleware('permission:manage-savings-transactions')->name('transsimpanan.store');
    Route::post('/transsimpanan/{transaction}/approve', [TransaksiSimpananController::class, 'approve'])->middleware('permission:manage-savings-transactions')->name('transsimpanan.approve');
    Route::post('/transsimpanan/{transaction}/reject', [TransaksiSimpananController::class, 'reject'])->middleware('permission:manage-savings-transactions')->name('transsimpanan.reject');
    Route::get('/kelpinjaman', [KelolaPinjamanController::class, 'index'])->middleware('permission:manage-loans')->name('kelpinjaman');
    Route::post('/kelpinjaman', [KelolaPinjamanController::class, 'store'])->middleware('permission:manage-loans')->name('kelpinjaman.store');
    Route::post('/kelpinjaman/{loan}/approve', [KelolaPinjamanController::class, 'approve'])->middleware('permission:manage-loans')->name('kelpinjaman.approve');
    Route::post('/kelpinjaman/{loan}/reject', [KelolaPinjamanController::class, 'reject'])->middleware('permission:manage-loans')->name('kelpinjaman.reject');
    Route::post('/kelpinjaman/{loan}/ready', [KelolaPinjamanController::class, 'readyForDisbursement'])->middleware('permission:manage-loans')->name('kelpinjaman.ready');
    Route::post('/kelpinjaman/{loan}/cairkan', [KelolaPinjamanController::class, 'cairkan'])->middleware('permission:manage-loans')->name('kelpinjaman.cairkan');
    Route::get('/inpangsuran', [InputAngsuranController::class, 'index'])->middleware('permission:input-installments')->name('inpangsuran');
    Route::get('/inpangsuran/data/{loan}', [InputAngsuranController::class, 'getDataPinjaman'])->middleware('permission:input-installments')->name('inpangsuran.data');
    Route::post('/inpangsuran', [InputAngsuranController::class, 'store'])->middleware('permission:input-installments')->name('inpangsuran.store');
    Route::get('/lapharian', [LaporanHarianController::class, 'index'])->middleware('permission:view-daily-reports')->name('lapharian');
    Route::get('/lapharian/data', [LaporanHarianController::class, 'getData'])->middleware('permission:view-daily-reports')->name('lapharian.data');
    Route::get('/monitoring', [App\Http\Controllers\Pengurus\MonitoringController::class, 'index'])->middleware('permission:view-monitoring-data')->name('monitoring');
    Route::get('/shu', [PengurusShuController::class, 'index'])->name('shu');
    Route::post('/shu/calculate', [PengurusShuController::class, 'calculate'])->name('shu.calculate');
    Route::post('/shu/{shu}/distribute', [PengurusShuController::class, 'distribute'])->name('shu.distribute');
    Route::post('/shu/{shu}/close', [PengurusShuController::class, 'close'])->name('shu.close');
    Route::get('/profil', [App\Http\Controllers\Pengurus\ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [App\Http\Controllers\Pengurus\ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [App\Http\Controllers\Pengurus\ProfilController::class, 'updatePassword'])->name('profil.password');
    // Akuntansi
    Route::get('/akuntansi/coa', [App\Http\Controllers\Pengurus\AccountingController::class, 'coa'])->middleware('permission:manage-coa')->name('akuntansi.coa');
    Route::post('/akuntansi/coa', [App\Http\Controllers\Pengurus\AccountingController::class, 'storeCoa'])->middleware('permission:manage-coa')->name('akuntansi.coa.store');
    Route::put('/akuntansi/coa/{coa}', [App\Http\Controllers\Pengurus\AccountingController::class, 'updateCoa'])->middleware('permission:manage-coa')->name('akuntansi.coa.update');
    Route::delete('/akuntansi/coa/{coa}', [App\Http\Controllers\Pengurus\AccountingController::class, 'destroyCoa'])->middleware('permission:manage-coa')->name('akuntansi.coa.destroy');
    Route::get('/akuntansi/jurnal', [App\Http\Controllers\Pengurus\AccountingController::class, 'jurnal'])->middleware('permission:manage-journal')->name('akuntansi.jurnal');
    Route::post('/akuntansi/jurnal', [App\Http\Controllers\Pengurus\AccountingController::class, 'storeJurnal'])->middleware('permission:manage-journal')->name('akuntansi.jurnal.store');
    Route::get('/akuntansi/bukubesar', [App\Http\Controllers\Pengurus\AccountingController::class, 'bukuBesar'])->middleware('permission:view-buku-besar')->name('akuntansi.bukubesar');
    Route::get('/akuntansi/neracasaldo', [App\Http\Controllers\Pengurus\AccountingController::class, 'neracaSaldo'])->middleware('permission:view-neraca-saldo')->name('akuntansi.neracasaldo');
    Route::get('/akuntansi/labarugi', [App\Http\Controllers\Pengurus\AccountingController::class, 'labaRugi'])->middleware('permission:view-laba-rugi')->name('akuntansi.labarugi');
});

// ==========================================
// GROUP PENGAWAS
// ==========================================
Route::prefix('pengawas')->as('pengawas.')->middleware(['auth', 'role.redirect', 'permission:audit-loans|audit-savings|view-members-data|view-installment-recaps|view-shu-reports'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Pengawas\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/audpinjaman', [AuditPinjamanController::class, 'index'])->middleware('permission:audit-loans')->name('audpinjaman');
    Route::get('/audsimpanan', [AuditSimpananController::class, 'index'])->middleware('permission:audit-savings')->name('audsimpanan');
    Route::get('/dataanggota', [DataAnggotaController::class, 'index'])->middleware('permission:view-members-data')->name('dataanggota');
    Route::get('/rekapangsuran', [RekapAngsuranController::class, 'index'])->middleware('permission:view-installment-recaps')->name('rekapangsuran');
    Route::get('/laporannshu', [LaporanShuController::class, 'index'])->middleware('permission:view-shu-reports')->name('laporannshu');
    Route::get('/profil', [App\Http\Controllers\Pengawas\ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [App\Http\Controllers\Pengawas\ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [App\Http\Controllers\Pengawas\ProfilController::class, 'updatePassword'])->name('profil.password');
});

require __DIR__.'/auth.php';
