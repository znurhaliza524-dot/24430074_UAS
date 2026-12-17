<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelas;
use App\Models\DetailLaporanSiswa;
use App\Models\JenisPermasalahan;
use App\Models\LaporanPermasalahan;
use App\Models\Pembinaan;
use App\Models\RiwayatPenanganan;
use App\Models\Semester;
use App\Models\SuratPanggilan;
use App\Models\SuratPeringatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->get('status');

        $query = LaporanPermasalahan::with([
            'pelapor',
            'jenisPermasalahan',
            'detailLaporanSiswas.anggotaKelas.siswa.user',
            'detailLaporanSiswas.anggotaKelas.rombonganBelajar.kelas',
        ])->latest('id_laporan');

        if ($user->role === 'siswa') {
            $siswa = $user->siswa;
            $query->where(function ($q) use ($user, $siswa) {
                $q->where('id_pelapor', $user->id_user);
                if ($siswa) {
                    $q->orWhereHas('detailLaporanSiswas.anggotaKelas', fn ($a) => $a->where('id_siswa', $siswa->id_siswa));
                }
            });
        } elseif ($user->role === 'wali_kelas') {
            $rombelIds = $user->rombonganBelajars()->pluck('id_rombongan_belajar');
            $query->where(function ($q) use ($rombelIds, $user) {
                $q->whereHas('detailLaporanSiswas.anggotaKelas', fn ($a) => $a->whereIn('id_rombongan_belajar', $rombelIds))
                  ->orWhere('id_pelapor', $user->id_user)
                  ->orWhere('status_penanganan', 'dilaporkan');
            });
        }

        if ($statusFilter) {
            $query->where('status_penanganan', $statusFilter);
        }

        $laporans = $query->get();

        return view('laporan.index', compact('laporans', 'statusFilter'));
    }

    public function create(Request $request): View
    {
        $semesterAktif = Semester::where('is_active', true)->first() ?? Semester::latest('id_semester')->first();
        $anggotaList = AnggotaKelas::with(['siswa.user', 'rombonganBelajar.kelas'])
            ->when($semesterAktif, fn ($q) => $q->whereHas('rombonganBelajar', fn ($r) => $r->where('id_semester', $semesterAktif->id_semester)))
            ->get()
            ->sortBy(fn ($a) => $a->rombonganBelajar->kelas->nama_kelas . $a->siswa->user->name);

        $jenisList = JenisPermasalahan::orderBy('kode_masalah')->get();

        return view('laporan.create', compact('semesterAktif', 'anggotaList', 'jenisList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_jenis_permasalahan' => ['required', 'exists:jenis_permasalahans,id_jenis_permasalahan'],
            'tanggal_kejadian' => ['required', 'date'],
            'uraian_kejadian' => ['required', 'string'],
            'kronologi' => ['nullable', 'string'],
            'dampak' => ['nullable', 'string'],
            'id_anggota_kelas' => ['required', 'array', 'min:1'],
            'id_anggota_kelas.*' => ['required', 'exists:anggota_kelas,id_anggota_kelas'],
            'peran_siswa' => ['required', 'array'],
            'peran_siswa.*' => ['required', 'in:pelaku,korban,saksi'],
        ]);

        $user = $request->user();
        $statusAwal = $user->role === 'wali_kelas' ? 'dicatat_wali' : ($user->role === 'guru_bk' ? 'diperiksa_bk' : 'dilaporkan');

        $laporan = DB::transaction(function () use ($data, $user, $statusAwal) {
            $nextNumber = (LaporanPermasalahan::max('id_laporan') ?? 0) + 1;
            $kode = sprintf('LAP-%s-%03d', date('Y'), $nextNumber);

            $laporan = LaporanPermasalahan::create([
                'kode_laporan' => $kode,
                'id_pelapor' => $user->id_user,
                'id_jenis_permasalahan' => $data['id_jenis_permasalahan'],
                'tanggal_kejadian' => $data['tanggal_kejadian'],
                'uraian_kejadian' => $data['uraian_kejadian'],
                'kronologi' => $data['kronologi'] ?? null,
                'dampak' => $data['dampak'] ?? null,
                'status_penanganan' => $statusAwal,
            ]);

            $seenAnggota = [];
            foreach ($data['id_anggota_kelas'] as $idx => $idAnggota) {
                if (in_array((int) $idAnggota, $seenAnggota, true)) {
                    continue;
                }
                $seenAnggota[] = (int) $idAnggota;
                DetailLaporanSiswa::create([
                    'id_laporan' => $laporan->id_laporan,
                    'id_anggota_kelas' => $idAnggota,
                    'id_guru_bk' => $user->role === 'guru_bk' ? $user->id_user : null,
                    'peran_siswa' => $data['peran_siswa'][$idx] ?? 'pelaku',
                    'is_kategori_berat' => false,
                ]);
            }

            RiwayatPenanganan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user' => $user->id_user,
                'status_penanganan' => $statusAwal,
                'catatan_konfirmasi' => 'Laporan kejadian dibuat oleh ' . $user->name . ' (' . $user->role_label . ').',
                'waktu_aksi' => now(),
            ]);

            return $laporan;
        });

        return redirect()->route('laporan.show', $laporan)->with('success', "Laporan {$laporan->kode_laporan} berhasil dikirim.");
    }

    public function show(Request $request, LaporanPermasalahan $laporan): View
    {
        $laporan->load([
            'pelapor',
            'jenisPermasalahan',
            'detailLaporanSiswas.anggotaKelas.siswa.user',
            'detailLaporanSiswas.anggotaKelas.siswa.waliSiswa.user',
            'detailLaporanSiswas.anggotaKelas.rombonganBelajar.kelas',
            'detailLaporanSiswas.anggotaKelas.rombonganBelajar.waliKelas',
            'detailLaporanSiswas.pembinaans.guruBk',
            'detailLaporanSiswas.suratPanggilans.guruBk',
            'detailLaporanSiswas.suratPeringatans.guruBk',
            'riwayatPenanganans.user',
        ]);

        $semesterAktif = Semester::where('is_active', true)->first() ?? Semester::latest('id_semester')->first();
        $anggotaList = AnggotaKelas::with(['siswa.user', 'rombonganBelajar.kelas'])
            ->when($semesterAktif, fn ($q) => $q->whereHas('rombonganBelajar', fn ($r) => $r->where('id_semester', $semesterAktif->id_semester)))
            ->get()
            ->sortBy(fn ($a) => $a->rombonganBelajar->kelas->nama_kelas . $a->siswa->user->name);

        return view('laporan.show', compact('laporan', 'anggotaList'));
    }

    public function addDetailSiswa(Request $request, LaporanPermasalahan $laporan): RedirectResponse
    {
        $data = $request->validate([
            'id_anggota_kelas' => ['required', 'exists:anggota_kelas,id_anggota_kelas'],
            'peran_siswa' => ['required', 'in:pelaku,korban,saksi'],
            'catatan_klarifikasi' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        DetailLaporanSiswa::updateOrCreate(
            ['id_laporan' => $laporan->id_laporan, 'id_anggota_kelas' => $data['id_anggota_kelas']],
            [
                'peran_siswa' => $data['peran_siswa'],
                'catatan_klarifikasi' => $data['catatan_klarifikasi'] ?? null,
                'id_guru_bk' => $user->role === 'guru_bk' ? $user->id_user : null,
            ]
        );

        return back()->with('success', 'Siswa terlibat berhasil ditambahkan/diperbarui pada laporan.');
    }

    public function updateStatus(Request $request, LaporanPermasalahan $laporan): RedirectResponse
    {
        $data = $request->validate([
            'status_penanganan' => ['required', 'in:dilaporkan,dicatat_wali,konfirmasi_bk,diperiksa_bk,pembinaan,selesai'],
            'catatan_konfirmasi' => ['required', 'string'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($laporan, $data, $user) {
            $laporan->update(['status_penanganan' => $data['status_penanganan']]);

            if ($user->role === 'guru_bk') {
                $laporan->detailLaporanSiswas()->whereNull('id_guru_bk')->update(['id_guru_bk' => $user->id_user]);
            }

            RiwayatPenanganan::create([
                'id_laporan' => $laporan->id_laporan,
                'id_user' => $user->id_user,
                'status_penanganan' => $data['status_penanganan'],
                'catatan_konfirmasi' => $data['catatan_konfirmasi'],
                'waktu_aksi' => now(),
            ]);
        });

        return back()->with('success', 'Status penanganan & catatan konfirmasi berhasil diperbarui.');
    }

    public function updateDetail(Request $request, DetailLaporanSiswa $detail): RedirectResponse
    {
        $data = $request->validate([
            'peran_siswa' => ['required', 'in:pelaku,korban,saksi'],
            'catatan_klarifikasi' => ['nullable', 'string'],
            'is_kategori_berat' => ['nullable', 'boolean'],
        ]);

        $detail->update([
            'peran_siswa' => $data['peran_siswa'],
            'catatan_klarifikasi' => $data['catatan_klarifikasi'] ?? null,
            'is_kategori_berat' => $request->boolean('is_kategori_berat'),
            'id_guru_bk' => $request->user()->id_user,
        ]);

        return back()->with('success', 'Klarifikasi siswa berhasil disimpan.');
    }

    public function storePembinaan(Request $request, DetailLaporanSiswa $detail): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_pembinaan' => ['required', 'date'],
            'jenis_layanan' => ['required', 'string', 'max:100'],
            'uraian_penyelesaian' => ['required', 'string'],
            'perkembangan' => ['nullable', 'string'],
            'tampilkan_ke_wali' => ['nullable', 'boolean'],
        ]);

        Pembinaan::create([
            'id_detail_laporan' => $detail->id_detail_laporan,
            'id_guru_bk' => $request->user()->id_user,
            'tanggal_pembinaan' => $data['tanggal_pembinaan'],
            'jenis_layanan' => $data['jenis_layanan'],
            'uraian_penyelesaian' => $data['uraian_penyelesaian'],
            'perkembangan' => $data['perkembangan'] ?? null,
            'tampilkan_ke_wali' => $request->boolean('tampilkan_ke_wali'),
        ]);

        if (in_array($detail->laporan->status_penanganan, ['dilaporkan', 'dicatat_wali', 'konfirmasi_bk', 'diperiksa_bk'], true)) {
            $detail->laporan->update(['status_penanganan' => 'pembinaan']);
        }

        return back()->with('success', 'Catatan pembinaan BK berhasil disimpan.');
    }

    public function storeSuratPanggilan(Request $request, DetailLaporanSiswa $detail): RedirectResponse
    {
        $data = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:60', 'unique:surat_panggilans,nomor_surat'],
            'tanggal_surat' => ['required', 'date'],
            'tujuan_pemanggilan' => ['required', 'string', 'max:255'],
            'jadwal_pertemuan' => ['required', 'date'],
            'tempat_pertemuan' => ['required', 'string', 'max:255'],
        ]);

        SuratPanggilan::create([
            'id_detail_laporan' => $detail->id_detail_laporan,
            'id_guru_bk' => $request->user()->id_user,
            'nomor_surat' => $data['nomor_surat'],
            'tanggal_surat' => $data['tanggal_surat'],
            'tujuan_pemanggilan' => $data['tujuan_pemanggilan'],
            'jadwal_pertemuan' => $data['jadwal_pertemuan'],
            'tempat_pertemuan' => $data['tempat_pertemuan'],
            'status_kehadiran' => 'dijadwalkan',
        ]);

        $detail->update(['is_kategori_berat' => true, 'id_guru_bk' => $request->user()->id_user]);
        $detail->laporan->update(['status_penanganan' => 'pembinaan']);

        return back()->with('success', 'Surat Panggilan Wali Siswa berhasil diterbitkan.');
    }

    public function updateKehadiranPanggilan(Request $request, SuratPanggilan $surat): RedirectResponse
    {
        $data = $request->validate([
            'status_kehadiran' => ['required', 'in:dijadwalkan,hadir,tidak_hadir'],
        ]);

        $surat->update(['status_kehadiran' => $data['status_kehadiran']]);

        return back()->with('success', 'Status kehadiran panggilan diperbarui.');
    }

    public function storeSuratPeringatan(Request $request, DetailLaporanSiswa $detail): RedirectResponse
    {
        $data = $request->validate([
            'nomor_surat' => ['required', 'string', 'max:60', 'unique:surat_peringatans,nomor_surat'],
            'tanggal_surat' => ['required', 'date'],
            'jenis_surat' => ['required', 'in:Teguran,SP1,SP2,SP3'],
            'arahan_pembinaan' => ['required', 'string'],
            'pernyataan_siswa' => ['nullable', 'string'],
        ]);

        SuratPeringatan::create([
            'id_detail_laporan' => $detail->id_detail_laporan,
            'id_guru_bk' => $request->user()->id_user,
            'nomor_surat' => $data['nomor_surat'],
            'tanggal_surat' => $data['tanggal_surat'],
            'jenis_surat' => $data['jenis_surat'],
            'arahan_pembinaan' => $data['arahan_pembinaan'],
            'pernyataan_siswa' => $data['pernyataan_siswa'] ?? null,
            'status_penyampaian' => 'diterbitkan',
        ]);

        $detail->update(['is_kategori_berat' => true, 'id_guru_bk' => $request->user()->id_user]);
        $detail->laporan->update(['status_penanganan' => 'pembinaan']);

        return back()->with('success', "Dokumen {$data['jenis_surat']} berhasil diterbitkan.");
    }

    public function cetakSuratPanggilan(SuratPanggilan $surat): View
    {
        $surat->load([
            'guruBk',
            'detailLaporan.laporan.jenisPermasalahan',
            'detailLaporan.anggotaKelas.siswa.user',
            'detailLaporan.anggotaKelas.siswa.waliSiswa.user',
            'detailLaporan.anggotaKelas.rombonganBelajar.kelas',
            'detailLaporan.anggotaKelas.rombonganBelajar.waliKelas',
        ]);

        return view('surat.cetak_panggilan', compact('surat'));
    }

    public function cetakSuratPeringatan(SuratPeringatan $surat): View
    {
        $surat->load([
            'guruBk',
            'detailLaporan.laporan.jenisPermasalahan',
            'detailLaporan.anggotaKelas.siswa.user',
            'detailLaporan.anggotaKelas.siswa.waliSiswa.user',
            'detailLaporan.anggotaKelas.rombonganBelajar.kelas',
        ]);

        return view('surat.cetak_peringatan', compact('surat'));
    }
}
