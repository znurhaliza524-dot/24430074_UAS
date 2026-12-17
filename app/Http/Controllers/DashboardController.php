<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelas;
use App\Models\DetailLaporanSiswa;
use App\Models\KlasifikasiSiswa;
use App\Models\LaporanPermasalahan;
use App\Models\Semester;
use App\Services\SawCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, SawCalculatorService $sawService): View
    {
        $user = $request->user();
        $semesterAktif = Semester::where('is_active', true)->first() ?? Semester::latest('id_semester')->first();

        if ($user->role === 'guru_bk') {
            $totalSiswa = $semesterAktif
                ? AnggotaKelas::whereHas('rombonganBelajar', fn ($q) => $q->where('id_semester', $semesterAktif->id_semester))->count()
                : 0;
            $totalLaporan = LaporanPermasalahan::count();
            $laporanAktif = LaporanPermasalahan::whereNotIn('status_penanganan', ['selesai'])->count();
            $kasusBerat = DetailLaporanSiswa::where('is_kategori_berat', true)->count();

            $klasifikasiCounts = KlasifikasiSiswa::with('kategoriMasalah')
                ->when($semesterAktif, fn ($q) => $q->whereHas('anggotaKelas.rombonganBelajar', fn ($r) => $r->where('id_semester', $semesterAktif->id_semester)))
                ->get()
                ->groupBy(fn ($item) => $item->kategoriMasalah->nama_kategori)
                ->map->count();

            $sawResult = $semesterAktif ? $sawService->hitungSemester($semesterAktif->id_semester) : ['rows' => []];
            $recentLaporan = LaporanPermasalahan::with(['pelapor', 'jenisPermasalahan', 'detailLaporanSiswas.anggotaKelas.siswa.user'])
                ->latest('id_laporan')
                ->limit(6)
                ->get();

            return view('dashboard.index', compact(
                'user',
                'semesterAktif',
                'totalSiswa',
                'totalLaporan',
                'laporanAktif',
                'kasusBerat',
                'klasifikasiCounts',
                'sawResult',
                'recentLaporan'
            ));
        }

        if ($user->role === 'wali_kelas') {
            $rombelIds = $user->rombonganBelajars()
                ->when($semesterAktif, fn ($q) => $q->where('id_semester', $semesterAktif->id_semester))
                ->pluck('id_rombongan_belajar');

            $totalSiswaKelas = AnggotaKelas::whereIn('id_rombongan_belajar', $rombelIds)->count();
            $recentLaporan = LaporanPermasalahan::with(['pelapor', 'jenisPermasalahan', 'detailLaporanSiswas.anggotaKelas.siswa.user'])
                ->where(function ($q) use ($rombelIds, $user) {
                    $q->whereHas('detailLaporanSiswas.anggotaKelas', fn ($a) => $a->whereIn('id_rombongan_belajar', $rombelIds))
                      ->orWhere('id_pelapor', $user->id_user)
                      ->orWhere('status_penanganan', 'dilaporkan');
                })
                ->latest('id_laporan')
                ->limit(8)
                ->get();

            $klasifikasiKelas = KlasifikasiSiswa::with(['anggotaKelas.siswa.user', 'anggotaKelas.rombonganBelajar.kelas', 'kategoriMasalah'])
                ->whereHas('anggotaKelas', fn ($q) => $q->whereIn('id_rombongan_belajar', $rombelIds))
                ->get();

            return view('dashboard.index', compact('user', 'semesterAktif', 'totalSiswaKelas', 'recentLaporan', 'klasifikasiKelas'));
        }

        if ($user->role === 'wali_siswa') {
            $wali = $user->waliSiswa;
            $anakIds = $wali ? $wali->siswas()->pluck('id_siswa') : collect();
            $klasifikasiAnak = KlasifikasiSiswa::with(['anggotaKelas.siswa.user', 'anggotaKelas.rombonganBelajar.kelas', 'kategoriMasalah'])
                ->whereHas('anggotaKelas', fn ($q) => $q->whereIn('id_siswa', $anakIds))
                ->get();

            $detailKasusAnak = DetailLaporanSiswa::with(['laporan.jenisPermasalahan', 'anggotaKelas.siswa.user', 'pembinaans', 'suratPanggilans', 'suratPeringatans'])
                ->whereHas('anggotaKelas', fn ($q) => $q->whereIn('id_siswa', $anakIds))
                ->latest('id_detail_laporan')
                ->get();

            return view('dashboard.index', compact('user', 'semesterAktif', 'klasifikasiAnak', 'detailKasusAnak'));
        }

        // Role: siswa
        $siswa = $user->siswa;
        $laporanSaya = LaporanPermasalahan::with(['jenisPermasalahan', 'detailLaporanSiswas.anggotaKelas.siswa.user'])
            ->where(function ($q) use ($user, $siswa) {
                $q->where('id_pelapor', $user->id_user);
                if ($siswa) {
                    $q->orWhereHas('detailLaporanSiswas.anggotaKelas', fn ($a) => $a->where('id_siswa', $siswa->id_siswa));
                }
            })
            ->latest('id_laporan')
            ->get();

        return view('dashboard.index', compact('user', 'semesterAktif', 'laporanSaya'));
    }
}
