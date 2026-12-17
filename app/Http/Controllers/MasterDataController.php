<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelas;
use App\Models\JenisPermasalahan;
use App\Models\Kelas;
use App\Models\RombonganBelajar;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\User;
use App\Models\WaliSiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function akademik(): View
    {
        $semesters = Semester::orderByDesc('tahun_mulai')->orderBy('semester')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $rombels = RombonganBelajar::with(['semester', 'kelas', 'waliKelas'])
            ->withCount('anggotaKelas')
            ->latest('id_rombongan_belajar')
            ->get();
        $waliKelasUsers = User::where('role', 'wali_kelas')->where('is_active', true)->orderBy('name')->get();

        return view('master.akademik', compact('semesters', 'kelasList', 'rombels', 'waliKelasUsers'));
    }

    public function storeSemester(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tahun_mulai' => ['required', 'integer', 'min:2020', 'max:2099'],
            'tahun_selesai' => ['required', 'integer', 'gte:tahun_mulai', 'max:2099'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $aktif = $request->boolean('is_active');
            if ($aktif) {
                Semester::query()->update(['is_active' => false]);
            }
            Semester::create([
                'tahun_mulai' => $data['tahun_mulai'],
                'tahun_selesai' => $data['tahun_selesai'],
                'semester' => $data['semester'],
                'is_active' => $aktif,
            ]);
        });

        return back()->with('success', 'Data semester berhasil ditambahkan.');
    }

    public function activateSemester(Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester) {
            Semester::query()->update(['is_active' => false]);
            $semester->update(['is_active' => true]);
        });

        return back()->with('success', "Semester {$semester->label} diaktifkan.");
    }

    public function storeRombel(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_semester' => ['required', 'exists:semesters,id_semester'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_wali_kelas' => ['required', 'exists:users,id_user'],
        ]);

        RombonganBelajar::updateOrCreate(
            ['id_semester' => $data['id_semester'], 'id_kelas' => $data['id_kelas']],
            ['id_wali_kelas' => $data['id_wali_kelas']]
        );

        return back()->with('success', 'Rombongan belajar & wali kelas berhasil disimpan.');
    }

    public function siswa(Request $request): View
    {
        $semesters = Semester::orderByDesc('is_active')->orderByDesc('tahun_mulai')->get();
        $idSemester = (int) ($request->get('id_semester') ?: ($semesters->first()?->id_semester ?? 0));

        $rombels = RombonganBelajar::with('kelas')
            ->when($idSemester, fn ($q) => $q->where('id_semester', $idSemester))
            ->get();

        $anggotaList = AnggotaKelas::with(['siswa.user', 'siswa.waliSiswa.user', 'rombonganBelajar.kelas', 'rombonganBelajar.semester'])
            ->when($idSemester, fn ($q) => $q->whereHas('rombonganBelajar', fn ($r) => $r->where('id_semester', $idSemester)))
            ->get()
            ->sortBy(fn ($a) => $a->rombonganBelajar->kelas->nama_kelas . $a->siswa->user->name);

        return view('master.siswa', compact('semesters', 'idSemester', 'rombels', 'anggotaList'));
    }

    public function storeSiswa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_siswa' => ['required', 'string', 'max:150'],
            'email_siswa' => ['required', 'email', 'unique:users,email'],
            'no_hp_siswa' => ['nullable', 'string', 'max:20'],
            'nis' => ['required', 'string', 'max:20', 'unique:siswas,nis'],
            'nisn' => ['required', 'string', 'max:20', 'unique:siswas,nisn'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'alamat' => ['nullable', 'string'],
            'id_rombongan_belajar' => ['required', 'exists:rombongan_belajars,id_rombongan_belajar'],
            'nama_wali' => ['required', 'string', 'max:150'],
            'email_wali' => ['required', 'email', 'different:email_siswa', 'unique:users,email'],
            'no_hp_wali' => ['required', 'string', 'max:20'],
            'hubungan' => ['required', 'in:Ayah,Ibu,Wali'],
        ]);

        DB::transaction(function () use ($data) {
            $password = Hash::make('password');

            $uWali = User::create([
                'name' => $data['nama_wali'],
                'email' => $data['email_wali'],
                'password' => $password,
                'no_hp' => $data['no_hp_wali'],
                'role' => 'wali_siswa',
                'is_active' => true,
            ]);

            $waliSiswa = WaliSiswa::create([
                'id_user' => $uWali->id_user,
                'hubungan' => $data['hubungan'],
                'alamat' => $data['alamat'] ?? 'Metro Timur, Kota Metro',
            ]);

            $uSiswa = User::create([
                'name' => $data['nama_siswa'],
                'email' => $data['email_siswa'],
                'password' => $password,
                'no_hp' => $data['no_hp_siswa'] ?? null,
                'role' => 'siswa',
                'is_active' => true,
            ]);

            $siswa = Siswa::create([
                'id_user' => $uSiswa->id_user,
                'id_wali_siswa' => $waliSiswa->id_wali_siswa,
                'nis' => $data['nis'],
                'nisn' => $data['nisn'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'] ?? 'Kota Metro',
                'status_aktif' => true,
            ]);

            AnggotaKelas::create([
                'id_rombongan_belajar' => $data['id_rombongan_belajar'],
                'id_siswa' => $siswa->id_siswa,
            ]);
        });

        return back()->with('success', 'Data siswa, wali siswa, dan penempatan kelas berhasil ditambahkan (password default: password).');
    }

    public function jenisPermasalahan(): View
    {
        $jenisList = JenisPermasalahan::orderBy('kode_masalah')->get();
        return view('master.jenis_permasalahan', compact('jenisList'));
    }

    public function storeJenisPermasalahan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_masalah' => ['required', 'string', 'max:20', 'unique:jenis_permasalahans,kode_masalah'],
            'nama_permasalahan' => ['required', 'string', 'max:200'],
            'bidang_bk' => ['required', 'in:Pribadi,Sosial,Belajar,Karier'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        JenisPermasalahan::create($data);

        return back()->with('success', 'Jenis permasalahan baru berhasil disimpan.');
    }
}
