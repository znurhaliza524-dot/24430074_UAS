<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\SawController;
use App\Http\Controllers\WaliSiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan Permasalahan (Siswa, Wali Kelas, Guru BK)
    Route::middleware('role:guru_bk,wali_kelas,siswa')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
        Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
    });

    // Penanganan oleh Wali Kelas & Guru BK
    Route::middleware('role:guru_bk,wali_kelas')->group(function () {
        Route::post('/laporan/{laporan}/detail-siswa', [LaporanController::class, 'addDetailSiswa'])->name('laporan.detail.store');
        Route::post('/laporan/{laporan}/status', [LaporanController::class, 'updateStatus'])->name('laporan.status.update');
    });

    // Fitur Khusus Guru BK (Master Data, SAW, Pembinaan, Surat Resmi)
    Route::middleware('role:guru_bk')->group(function () {
        Route::get('/master/akademik', [MasterDataController::class, 'akademik'])->name('master.akademik');
        Route::post('/master/semester', [MasterDataController::class, 'storeSemester'])->name('master.semester.store');
        Route::post('/master/semester/{semester}/aktifkan', [MasterDataController::class, 'activateSemester'])->name('master.semester.activate');
        Route::post('/master/rombel', [MasterDataController::class, 'storeRombel'])->name('master.rombel.store');

        Route::get('/master/siswa', [MasterDataController::class, 'siswa'])->name('master.siswa');
        Route::post('/master/siswa', [MasterDataController::class, 'storeSiswa'])->name('master.siswa.store');

        Route::get('/master/jenis-permasalahan', [MasterDataController::class, 'jenisPermasalahan'])->name('master.jenis');
        Route::post('/master/jenis-permasalahan', [MasterDataController::class, 'storeJenisPermasalahan'])->name('master.jenis.store');

        Route::put('/detail-laporan/{detail}', [LaporanController::class, 'updateDetail'])->name('detail.update');
        Route::post('/detail-laporan/{detail}/pembinaan', [LaporanController::class, 'storePembinaan'])->name('pembinaan.store');
        Route::post('/detail-laporan/{detail}/surat-panggilan', [LaporanController::class, 'storeSuratPanggilan'])->name('surat-panggilan.store');
        Route::post('/surat-panggilan/{surat}/kehadiran', [LaporanController::class, 'updateKehadiranPanggilan'])->name('surat-panggilan.kehadiran');
        Route::post('/detail-laporan/{detail}/surat-peringatan', [LaporanController::class, 'storeSuratPeringatan'])->name('surat-peringatan.store');

        Route::get('/saw/kriteria', [SawController::class, 'kriteria'])->name('saw.kriteria');
        Route::post('/saw/kriteria', [SawController::class, 'storeKriteria'])->name('saw.kriteria.store');
        Route::post('/saw/bobot', [SawController::class, 'storeBobot'])->name('saw.bobot.store');
        Route::post('/saw/sub-kriteria', [SawController::class, 'storeSubKriteria'])->name('saw.sub.store');
        Route::put('/saw/kategori/{kategori}', [SawController::class, 'updateKategori'])->name('saw.kategori.update');

        Route::get('/saw/penilaian', [SawController::class, 'penilaian'])->name('saw.penilaian');
        Route::post('/saw/penilaian', [SawController::class, 'storePenilaian'])->name('saw.penilaian.store');
        Route::get('/saw/hasil', [SawController::class, 'hasil'])->name('saw.hasil');
        Route::post('/saw/klasifikasi', [SawController::class, 'tetapkanKlasifikasi'])->name('saw.klasifikasi.store');
    });

    // Cetak Surat (Guru BK & Wali Siswa terkait)
    Route::middleware('role:guru_bk,wali_siswa')->group(function () {
        Route::get('/surat-panggilan/{surat}/cetak', [LaporanController::class, 'cetakSuratPanggilan'])->name('surat-panggilan.cetak');
        Route::get('/surat-peringatan/{surat}/cetak', [LaporanController::class, 'cetakSuratPeringatan'])->name('surat-peringatan.cetak');
    });

    // Portal Wali Siswa
    Route::middleware('role:wali_siswa')->group(function () {
        Route::get('/wali-siswa', [WaliSiswaController::class, 'index'])->name('wali.index');
        Route::post('/wali-siswa/panggilan/{surat}/terima', [WaliSiswaController::class, 'terimaSuratPanggilan'])->name('wali.panggilan.terima');
        Route::post('/wali-siswa/peringatan/{surat}/terima', [WaliSiswaController::class, 'terimaSuratPeringatan'])->name('wali.peringatan.terima');
    });
});
