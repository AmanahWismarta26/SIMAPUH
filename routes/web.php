<?php

use Illuminate\Support\Facades\Route;

// ---------------------------
// LIVEWIRE ADMIN
// ---------------------------
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\KunciNilaiPage;
use App\Livewire\Admin\KelasPage;
use App\Livewire\Admin\KelasDetailPage;
use App\Livewire\Admin\MapelPage;
use App\Livewire\Admin\AspekPenilaianPage;
use App\Livewire\Admin\RekapNilaiPage;
use App\Livewire\Admin\ProsesSpkSaw;
use App\Http\Controllers\Admin\SantriImportExportController;
use App\Livewire\Admin\HasilSpkPage;

// ---------------------------
// LIVEWIRE PENGUJI
// ---------------------------
use App\Livewire\Penguji\InputNilai;
use App\Livewire\Penguji\RekapNilai;
use App\Livewire\Penguji\DetailNilaiSantri;
use App\Http\Controllers\Penguji\ExportNilaiController;

// ---------------------------
// LIVEWIRE PENGASUH
// ---------------------------
use App\Livewire\Pengasuh\DashboardPengasuh;
use App\Livewire\Pengasuh\RekapNilaiKelas;
use App\Livewire\Pengasuh\RekapNilaiSantri;

// ---------------------------
// HALAMAN AWAL
// ---------------------------
Route::get('/', function () {
    return view('landingpage.landing');
});

// ---------------------------
// ROUTE DENGAN MIDDLEWARE LOGIN
// ---------------------------
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard umum
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // ---------------------------
    // ADMIN ROUTES
    // ---------------------------
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::get('/kunci-nilai', KunciNilaiPage::class)->name('kunci-nilai');
        Route::get('/kelas', KelasPage::class)->name('kelas');
        Route::get('/periode', \App\Livewire\Admin\PeriodePage::class)->name('periode');
        Route::get('/tingkatan', \App\Livewire\Admin\TingkatanPage::class)->name('tingkatan');
        Route::get('/kelas/{kelas}/santri', KelasDetailPage::class)->name('kelas.santri');
        Route::get('/mapel', MapelPage::class)->name('mapel');
        Route::get('/mapel/{mapel}/kelas/{kelas}/aspek', AspekPenilaianPage::class)->name('aspek-penilaian');
        Route::get('/penguji', \App\Livewire\Admin\PengujiPage::class)->name('penguji');
        Route::get('/kelola-penguji', \App\Livewire\Admin\KelolaPenguji::class)->name('kelola-penguji');
        Route::get('/rekap-nilai', RekapNilaiPage::class)->name('rekap-nilai');

        Route::get('/spk/periode/{periode}/kelas/{kelas}/mapel/{mapel}', ProsesSpkSaw::class)->name('spk');
        Route::post('/spk/simpan-hasil', [ProsesSpkSaw::class, 'hitungSaw'])->name('spk.simpanHasil');
        Route::get('/hasil-spk', HasilSpkPage::class)->name('hasil-spk');

        // Import/export santri
        Route::prefix('kelas')->name('kelas.')->group(function () {
            Route::get('{kelas}/santri/export', [SantriImportExportController::class, 'export'])->name('santri.export');
            Route::get('santri/template', [SantriImportExportController::class, 'template'])->name('santri.template');
            Route::post('{kelas}/santri/import', [SantriImportExportController::class, 'import'])->name('santri.import');
        });
    });

    // ---------------------------
    // PENGUJI ROUTES
    // ---------------------------
    Route::middleware(['role:penguji'])->prefix('penguji')->name('penguji.')->group(function () {
        Route::get('/input-nilai', \App\Livewire\Penguji\InputNilaiPage::class)->name('input-nilai');

        Route::middleware(['check.penguji.access'])->group(function () {
            Route::get('/nilai/kelas/{kelas}/mapel/{mapel}', InputNilai::class)->name('nilai.input');
        });

        Route::get('/rekap/kelas/{kelas}/mapel/{mapel}', RekapNilai::class)->name('rekap-nilai');
        Route::get('/nilai/santri/{santriId}/mapel/{mapelId}', DetailNilaiSantri::class)->name('nilai.detail');

        Route::get('/rekap/export/kelas/{kelas}/mapel/{mapel}', [ExportNilaiController::class, 'rekap'])->name('rekap.export');
        Route::get('/nilai/santri/{santriId}/mapel/{mapelId}/pdf', [ExportNilaiController::class, 'detail'])->name('nilai.detail.pdf');
    });

    // ---------------------------
    // PENGASUH ROUTES
    // ---------------------------
Route::middleware(['auth', 'role:pengasuh'])
    ->prefix('pengasuh')
    ->name('pengasuh.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', DashboardPengasuh::class)->name('dashboard');

        // Rekap Index
        Route::get('/rekap', RekapNilaiKelas::class)->name('rekap.index');

        // Rekap Detail
        Route::get('/rekap/kelas/{kelas}/mapel/{mapel}', RekapNilaiSantri::class)
            ->name('rekap.detail');
});

});
