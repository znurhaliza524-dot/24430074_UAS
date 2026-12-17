<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelas;
use App\Models\BobotKriteria;
use App\Models\KategoriMasalah;
use App\Models\KlasifikasiSiswa;
use App\Models\Kriteria;
use App\Models\PenilaianSaw;
use App\Models\Semester;
use App\Models\SubKriteria;
use App\Services\SawCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SawController extends Controller
{
    public function kriteria(Request $request): View
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $idSemester = (int) ($request->get('id_semester') ?: ($semesters->first()?->id_semester ?? 0));

        $kriterias = Kriteria::with('subKriterias')->orderBy('kode_kriteria')->get();
        $bobotMap = BobotKriteria::where('id_semester', $idSemester)->get()->keyBy('id_kriteria');
        $kategoris = KategoriMasalah::orderBy('nilai_min')->get();

        return view('saw.kriteria', compact('semesters', 'idSemester', 'kriterias', 'bobotMap', 'kategoris'));
    }

    public function storeKriteria(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_kriteria' => ['required', 'string', 'max:10', 'unique:kriterias,kode_kriteria'],
            'nama_kriteria' => ['required', 'string', 'max:150'],
            'atribut' => ['required', 'in:benefit,cost'],
        ]);

        Kriteria::create($data);

        return back()->with('success', 'Kriteria SAW berhasil ditambahkan.');
    }

    public function storeBobot(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_semester' => ['required', 'exists:semesters,id_semester'],
            'bobot' => ['required', 'array'],
            'bobot.*' => ['required', 'numeric', 'min:0', 'max:1'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['bobot'] as $idKriteria => $nilaiBobot) {
                BobotKriteria::updateOrCreate(
                    ['id_semester' => $data['id_semester'], 'id_kriteria' => $idKriteria],
                    ['bobot' => $nilaiBobot]
                );
            }
        });

        return back()->with('success', 'Bobot kriteria untuk semester terpilih berhasil diperbarui.');
    }

    public function storeSubKriteria(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_kriteria' => ['required', 'exists:kriterias,id_kriteria'],
            'nama_sub_kriteria' => ['required', 'string', 'max:150'],
            'range_keterangan' => ['nullable', 'string', 'max:100'],
            'nilai_rating' => ['required', 'numeric', 'min:0.01'],
        ]);

        SubKriteria::create($data);

        return back()->with('success', 'Sub-kriteria berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, KategoriMasalah $kategori): RedirectResponse
    {
        $data = $request->validate([
            'nilai_min' => ['required', 'numeric', 'min:0', 'max:1'],
            'nilai_max' => ['required', 'numeric', 'gte:nilai_min', 'max:1'],
            'keterangan_tindak_lanjut' => ['nullable', 'string'],
        ]);

        $kategori->update($data);

        return back()->with('success', "Rentang kategori {$kategori->nama_kategori} diperbarui.");
    }

    public function penilaian(Request $request): View
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $idSemester = (int) ($request->get('id_semester') ?: ($semesters->first()?->id_semester ?? 0));

        $kriterias = Kriteria::with('subKriterias')->orderBy('kode_kriteria')->get();
        $anggotaList = AnggotaKelas::with([
            'siswa.user',
            'rombonganBelajar.kelas',
            'penilaianSaws.subKriteria',
        ])
            ->whereHas('rombonganBelajar', fn ($q) => $q->where('id_semester', $idSemester))
            ->get()
            ->sortBy(fn ($a) => $a->rombonganBelajar->kelas->nama_kelas . $a->siswa->user->name);

        $selectedIdAnggota = (int) ($request->get('id_anggota_kelas') ?: ($anggotaList->first()?->id_anggota_kelas ?? 0));
        $selectedAnggota = $anggotaList->firstWhere('id_anggota_kelas', $selectedIdAnggota);
        $existingScores = $selectedAnggota
            ? $selectedAnggota->penilaianSaws->keyBy('id_kriteria')
            : collect();

        return view('saw.penilaian', compact(
            'semesters',
            'idSemester',
            'kriterias',
            'anggotaList',
            'selectedAnggota',
            'existingScores'
        ));
    }

    public function storePenilaian(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_semester' => ['required', 'exists:semesters,id_semester'],
            'id_anggota_kelas' => ['required', 'exists:anggota_kelas,id_anggota_kelas'],
            'sub_kriteria' => ['required', 'array'],
            'sub_kriteria.*' => ['required', 'exists:sub_kriterias,id_sub_kriteria'],
        ]);

        // Validasi kecocokan id_kriteria <-> id_sub_kriteria sebelum menyimpan (selaras Composite FK)
        foreach ($data['sub_kriteria'] as $idKriteria => $idSubKriteria) {
            $valid = SubKriteria::where('id_kriteria', $idKriteria)
                ->where('id_sub_kriteria', $idSubKriteria)
                ->exists();
            if (! $valid) {
                return back()->withErrors(['sub_kriteria' => 'Sub-kriteria tidak sesuai dengan kriteria induknya.']);
            }
        }

        $idPenilai = $request->user()->id_user;

        DB::transaction(function () use ($data, $idPenilai) {
            foreach ($data['sub_kriteria'] as $idKriteria => $idSubKriteria) {
                PenilaianSaw::updateOrCreate(
                    [
                        'id_anggota_kelas' => $data['id_anggota_kelas'],
                        'id_kriteria' => $idKriteria,
                    ],
                    [
                        'id_sub_kriteria' => $idSubKriteria,
                        'id_penilai' => $idPenilai,
                    ]
                );
            }
        });

        return redirect()
            ->route('saw.penilaian', ['id_semester' => $data['id_semester'], 'id_anggota_kelas' => $data['id_anggota_kelas']])
            ->with('success', 'Penilaian kriteria SAW siswa berhasil disimpan.');
    }

    public function hasil(Request $request, SawCalculatorService $sawService): View
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $idSemester = (int) ($request->get('id_semester') ?: ($semesters->first()?->id_semester ?? 0));

        $sawResult = $idSemester ? $sawService->hitungSemester($idSemester) : ['kriterias' => collect(), 'rows' => [], 'total_bobot' => 0];
        $viewRows = $idSemester ? $sawService->getViewRows($idSemester) : collect();
        $kategoris = KategoriMasalah::orderBy('nilai_min')->get();

        return view('saw.hasil', compact('semesters', 'idSemester', 'sawResult', 'viewRows', 'kategoris'));
    }

    public function tetapkanKlasifikasi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_semester' => ['required', 'exists:semesters,id_semester'],
            'id_anggota_kelas' => ['required', 'exists:anggota_kelas,id_anggota_kelas'],
            'id_kategori_masalah' => ['required', 'exists:kategori_masalahs,id_kategori_masalah'],
            'catatan_bk' => ['nullable', 'string'],
        ]);

        KlasifikasiSiswa::updateOrCreate(
            ['id_anggota_kelas' => $data['id_anggota_kelas']],
            [
                'id_kategori_masalah' => $data['id_kategori_masalah'],
                'id_penetap_bk' => $request->user()->id_user,
                'tanggal_penetapan' => now(),
                'catatan_bk' => $data['catatan_bk'] ?? null,
            ]
        );

        return redirect()
            ->route('saw.hasil', ['id_semester' => $data['id_semester']])
            ->with('success', 'Klasifikasi resmi tingkat permasalahan siswa berhasil ditetapkan.');
    }
}
