<?php

namespace App\Http\Controllers;

use App\Models\DetailLaporanSiswa;
use App\Models\KlasifikasiSiswa;
use App\Models\SuratPanggilan;
use App\Models\SuratPeringatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WaliSiswaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $wali = $user->waliSiswa;
        $anakIds = $wali ? $wali->siswas()->pluck('id_siswa') : collect();

        $klasifikasiAnak = KlasifikasiSiswa::with(['anggotaKelas.siswa.user', 'anggotaKelas.rombonganBelajar.kelas', 'anggotaKelas.rombonganBelajar.semester', 'kategoriMasalah'])
            ->whereHas('anggotaKelas', fn ($q) => $q->whereIn('id_siswa', $anakIds))
            ->get();

        $detailKasus = DetailLaporanSiswa::with([
            'laporan.jenisPermasalahan',
            'anggotaKelas.siswa.user',
            'anggotaKelas.rombonganBelajar.kelas',
            'pembinaans' => fn ($q) => $q->where('tampilkan_ke_wali', true),
            'suratPanggilans',
            'suratPeringatans',
        ])
            ->whereHas('anggotaKelas', fn ($q) => $q->whereIn('id_siswa', $anakIds))
            ->latest('id_detail_laporan')
            ->get();

        return view('wali.index', compact('wali', 'klasifikasiAnak', 'detailKasus'));
    }

    public function terimaSuratPanggilan(Request $request, SuratPanggilan $surat): RedirectResponse
    {
        $waliId = $request->user()->waliSiswa?->id_wali_siswa;
        abort_unless(
            $waliId && $surat->detailLaporan->anggotaKelas->siswa->id_wali_siswa === $waliId,
            403
        );

        $surat->update(['tanggal_diterima_wali' => now()]);

        return back()->with('success', "Konfirmasi penerimaan Surat Panggilan ({$surat->nomor_surat}) tercatat.");
    }

    public function terimaSuratPeringatan(Request $request, SuratPeringatan $surat): RedirectResponse
    {
        $waliId = $request->user()->waliSiswa?->id_wali_siswa;
        abort_unless(
            $waliId && $surat->detailLaporan->anggotaKelas->siswa->id_wali_siswa === $waliId,
            403
        );

        $surat->update([
            'status_penyampaian' => 'diterima_wali',
            'tanggal_diterima_wali' => now(),
        ]);

        return back()->with('success', "Konfirmasi penerimaan {$surat->jenis_surat} ({$surat->nomor_surat}) tercatat.");
    }
}
