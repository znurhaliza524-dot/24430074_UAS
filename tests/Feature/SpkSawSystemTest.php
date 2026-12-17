<?php

namespace Tests\Feature;

use App\Models\AnggotaKelas;
use App\Models\DetailLaporanSiswa;
use App\Models\JenisPermasalahan;
use App\Models\Kriteria;
use App\Models\LaporanPermasalahan;
use App\Models\PenilaianSaw;
use App\Models\Semester;
use App\Models\SubKriteria;
use App\Models\SuratPanggilan;
use App\Models\User;
use App\Services\SawCalculatorService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SpkSawSystemTest extends TestCase
{
    use DatabaseTransactions;

    public function test_semua_halaman_utama_dapat_diakses_sesuai_role(): void
    {
        $guruBk = User::where('email', 'bk@xaverius.sch.id')->firstOrFail();
        $waliKelas = User::where('email', 'walikelas8c@xaverius.sch.id')->firstOrFail();
        $waliSiswa = User::where('email', 'wali@xaverius.sch.id')->firstOrFail();
        $siswa = User::where('email', 'siswa@xaverius.sch.id')->firstOrFail();

        $this->actingAs($guruBk)->get('/dashboard')->assertOk();
        $this->actingAs($guruBk)->get('/saw/kriteria')->assertOk();
        $this->actingAs($guruBk)->get('/saw/penilaian')->assertOk();
        $this->actingAs($guruBk)->get('/saw/hasil')->assertOk();
        $this->actingAs($guruBk)->get('/master/akademik')->assertOk();
        $this->actingAs($guruBk)->get('/master/siswa')->assertOk();
        $this->actingAs($guruBk)->get('/master/jenis-permasalahan')->assertOk();

        $this->actingAs($waliKelas)->get('/dashboard')->assertOk();
        $this->actingAs($waliKelas)->get('/laporan')->assertOk();
        $this->actingAs($waliKelas)->get('/saw/hasil')->assertForbidden();

        $this->actingAs($waliSiswa)->get('/dashboard')->assertOk();
        $this->actingAs($waliSiswa)->get('/wali-siswa')->assertOk();
        $this->actingAs($waliSiswa)->get('/laporan')->assertForbidden();

        $this->actingAs($siswa)->get('/dashboard')->assertOk();
        $this->actingAs($siswa)->get('/laporan/buat')->assertOk();
        $this->actingAs($siswa)->get('/wali-siswa')->assertForbidden();
    }

    public function test_alur_laporan_multi_siswa_konfirmasi_dan_tindak_lanjut(): void
    {
        $siswa = User::where('email', 'siswa@xaverius.sch.id')->firstOrFail();
        $waliKelas = User::where('email', 'walikelas8c@xaverius.sch.id')->firstOrFail();
        $guruBk = User::where('email', 'bk@xaverius.sch.id')->firstOrFail();
        $waliSiswa = User::where('email', 'wali@xaverius.sch.id')->firstOrFail();

        $jenis = JenisPermasalahan::firstOrFail();
        $anggota = AnggotaKelas::take(2)->get();

        // Siswa membuat laporan dengan 2 siswa terlibat
        $response = $this->actingAs($siswa)->post('/laporan', [
            'id_jenis_permasalahan' => $jenis->id_jenis_permasalahan,
            'tanggal_kejadian' => '2026-11-10',
            'uraian_kejadian' => 'Kasus uji multi-siswa di kelas',
            'id_anggota_kelas' => [$anggota[0]->id_anggota_kelas, $anggota[1]->id_anggota_kelas],
            'peran_siswa' => ['korban', 'pelaku'],
        ]);

        $laporan = LaporanPermasalahan::latest('id_laporan')->firstOrFail();
        $response->assertRedirect(route('laporan.show', $laporan));
        $this->assertCount(2, $laporan->detailLaporanSiswas);

        // Wali Kelas meneruskan & mencatat status
        $this->actingAs($waliKelas)->post(route('laporan.status.update', $laporan), [
            'status_penanganan' => 'dicatat_wali',
            'catatan_konfirmasi' => 'Sudah dicatat oleh wali kelas.',
        ])->assertRedirect();

        // Guru BK meminta konfirmasi
        $this->actingAs($guruBk)->post(route('laporan.status.update', $laporan), [
            'status_penanganan' => 'konfirmasi_bk',
            'catatan_konfirmasi' => 'Mohon pastikan waktu kejadian.',
        ])->assertRedirect();

        $this->assertDatabaseHas('riwayat_penanganans', [
            'id_laporan' => $laporan->id_laporan,
            'status_penanganan' => 'konfirmasi_bk',
        ]);

        // Guru BK menerbitkan pembinaan dan surat panggilan untuk detail siswa milik waliSiswa
        $fakaDetail = DetailLaporanSiswa::whereHas('anggotaKelas.siswa', fn ($q) => $q->where('id_wali_siswa', $waliSiswa->waliSiswa->id_wali_siswa))
            ->firstOrFail();

        $this->actingAs($guruBk)->post(route('surat-panggilan.store', $fakaDetail), [
            'nomor_surat' => '999/TEST/SMP.XM/XI-2026',
            'tanggal_surat' => '2026-11-11',
            'tujuan_pemanggilan' => 'Uji pemanggilan orang tua',
            'jadwal_pertemuan' => '2026-11-13 09:00:00',
            'tempat_pertemuan' => 'Ruang BK',
        ])->assertRedirect();

        $surat = SuratPanggilan::where('nomor_surat', '999/TEST/SMP.XM/XI-2026')->firstOrFail();
        $this->actingAs($guruBk)->get(route('surat-panggilan.cetak', $surat))->assertOk();

        // Wali Siswa mengonfirmasi penerimaan surat
        $this->actingAs($waliSiswa)->post(route('wali.panggilan.terima', $surat))->assertRedirect();
        $this->assertNotNull($surat->fresh()->tanggal_diterima_wali);
    }

    public function test_perhitungan_saw_dan_composite_fk_sub_kriteria(): void
    {
        $sem = Semester::where('is_active', true)->firstOrFail();
        $saw = app(SawCalculatorService::class)->hitungSemester($sem->id_semester);

        $this->assertNotEmpty($saw['rows']);
        $top = $saw['rows'][0];
        $this->assertEquals('Faka Ramadhan', $top['anggota']->siswa->user->name);
        $this->assertEquals(1.0000, $top['total_preferensi']);
        $this->assertEquals('Tinggi', $top['rekomendasi_kategori']->nama_kategori);

        // Uji Composite FK di MySQL: sub_kriteria milik C2 tidak boleh dipasangkan dengan kriteria C1
        $c1 = Kriteria::where('kode_kriteria', 'C1')->firstOrFail();
        $c2 = Kriteria::where('kode_kriteria', 'C2')->firstOrFail();
        $subC2 = SubKriteria::where('id_kriteria', $c2->id_kriteria)->firstOrFail();
        $guruBk = User::where('email', 'bk@xaverius.sch.id')->firstOrFail();
        $anggotaBelumDinilai = AnggotaKelas::doesntHave('penilaianSaws')->firstOrFail();

        $this->expectException(QueryException::class);
        PenilaianSaw::create([
            'id_anggota_kelas' => $anggotaBelumDinilai->id_anggota_kelas,
            'id_kriteria' => $c1->id_kriteria,
            'id_sub_kriteria' => $subC2->id_sub_kriteria,
            'id_penilai' => $guruBk->id_user,
        ]);
    }
}
