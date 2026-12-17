<?php

namespace Database\Seeders;

use App\Models\AnggotaKelas;
use App\Models\BobotKriteria;
use App\Models\DetailLaporanSiswa;
use App\Models\JenisPermasalahan;
use App\Models\KategoriMasalah;
use App\Models\Kelas;
use App\Models\KlasifikasiSiswa;
use App\Models\Kriteria;
use App\Models\LaporanPermasalahan;
use App\Models\Pembinaan;
use App\Models\PenilaianSaw;
use App\Models\RiwayatPenanganan;
use App\Models\RombonganBelajar;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\SubKriteria;
use App\Models\SuratPanggilan;
use App\Models\SuratPeringatan;
use App\Models\User;
use App\Models\WaliSiswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Akun Guru BK & Wali Kelas
        $guruBk = User::create([
            'name' => 'Antonia Wahyuningsih, S.Pd',
            'email' => 'bk@xaverius.sch.id',
            'password' => $password,
            'no_hp' => '081279001101',
            'role' => 'guru_bk',
            'is_active' => true,
        ]);

        $wali8A = User::create([
            'name' => 'Robertus Dani S, S.Pd',
            'email' => 'walikelas8a@xaverius.sch.id',
            'password' => $password,
            'no_hp' => '081279001102',
            'role' => 'wali_kelas',
            'is_active' => true,
        ]);

        $wali8B = User::create([
            'name' => 'Maria Lestari, S.Pd',
            'email' => 'walikelas8b@xaverius.sch.id',
            'password' => $password,
            'no_hp' => '081279001103',
            'role' => 'wali_kelas',
            'is_active' => true,
        ]);

        $wali8C = User::create([
            'name' => 'Yohanes Budi Santoso, S.Pd',
            'email' => 'walikelas8c@xaverius.sch.id',
            'password' => $password,
            'no_hp' => '081279001104',
            'role' => 'wali_kelas',
            'is_active' => true,
        ]);

        // 2. Semester & Kelas VIII
        $semLalu = Semester::create([
            'tahun_mulai' => 2025,
            'tahun_selesai' => 2026,
            'semester' => 'Genap',
            'is_active' => false,
        ]);

        $semAktif = Semester::create([
            'tahun_mulai' => 2026,
            'tahun_selesai' => 2027,
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $kelas8A = Kelas::create(['nama_kelas' => 'VIII A', 'tingkat' => 'VIII']);
        $kelas8B = Kelas::create(['nama_kelas' => 'VIII B', 'tingkat' => 'VIII']);
        $kelas8C = Kelas::create(['nama_kelas' => 'VIII C', 'tingkat' => 'VIII']);

        $rombel8A = RombonganBelajar::create([
            'id_semester' => $semAktif->id_semester,
            'id_kelas' => $kelas8A->id_kelas,
            'id_wali_kelas' => $wali8A->id_user,
        ]);
        $rombel8B = RombonganBelajar::create([
            'id_semester' => $semAktif->id_semester,
            'id_kelas' => $kelas8B->id_kelas,
            'id_wali_kelas' => $wali8B->id_user,
        ]);
        $rombel8C = RombonganBelajar::create([
            'id_semester' => $semAktif->id_semester,
            'id_kelas' => $kelas8C->id_kelas,
            'id_wali_kelas' => $wali8C->id_user,
        ]);

        // 3. Wali Siswa & Siswa Kelas VIII (diambil dari nama-nama Buku Anekdot BK Lampiran 7)
        $dataSiswa = [
            ['nama' => 'Felicita Anggraini', 'email' => 'felic@xaverius.sch.id', 'nis' => '8401', 'nisn' => '0125200801', 'jk' => 'P', 'rombel' => $rombel8B, 'wali_nama' => 'Bapak Andreas Pratama', 'wali_email' => 'wali.felic@xaverius.sch.id', 'hubungan' => 'Ayah'],
            ['nama' => 'Satya Mahendra', 'email' => 'satya@xaverius.sch.id', 'nis' => '8402', 'nisn' => '0125200802', 'jk' => 'L', 'rombel' => $rombel8B, 'wali_nama' => 'Ibu Bernadeta Sari', 'wali_email' => 'wali.satya@xaverius.sch.id', 'hubungan' => 'Ibu'],
            ['nama' => 'Lintang Permana', 'email' => 'lintang@xaverius.sch.id', 'nis' => '8403', 'nisn' => '0125200803', 'jk' => 'L', 'rombel' => $rombel8B, 'wali_nama' => 'Bapak Hendro Permana', 'wali_email' => 'wali.lintang@xaverius.sch.id', 'hubungan' => 'Ayah'],
            ['nama' => 'Viona Kusuma', 'email' => 'viona@xaverius.sch.id', 'nis' => '8404', 'nisn' => '0125200804', 'jk' => 'P', 'rombel' => $rombel8B, 'wali_nama' => 'Ibu Clara Kusuma', 'wali_email' => 'wali.viona@xaverius.sch.id', 'hubungan' => 'Ibu'],
            ['nama' => 'Novena Putri', 'email' => 'novena@xaverius.sch.id', 'nis' => '8405', 'nisn' => '0125200805', 'jk' => 'P', 'rombel' => $rombel8C, 'wali_nama' => 'Bapak Lukas Wijaya', 'wali_email' => 'wali.novena@xaverius.sch.id', 'hubungan' => 'Ayah'],
            ['nama' => 'Bara Nugraha', 'email' => 'bara@xaverius.sch.id', 'nis' => '8406', 'nisn' => '0125200806', 'jk' => 'L', 'rombel' => $rombel8C, 'wali_nama' => 'Bapak Antonius Nugraha', 'wali_email' => 'wali.bara@xaverius.sch.id', 'hubungan' => 'Ayah'],
            ['nama' => 'Faka Ramadhan', 'email' => 'faka@xaverius.sch.id', 'nis' => '8407', 'nisn' => '0125200807', 'jk' => 'L', 'rombel' => $rombel8C, 'wali_nama' => 'Bapak Hendra Kusuma', 'wali_email' => 'wali@xaverius.sch.id', 'hubungan' => 'Ayah'],
            ['nama' => 'Daren Kurniawan', 'email' => 'daren@xaverius.sch.id', 'nis' => '8408', 'nisn' => '0125200808', 'jk' => 'L', 'rombel' => $rombel8A, 'wali_nama' => 'Ibu Veronica Kurnia', 'wali_email' => 'wali.daren@xaverius.sch.id', 'hubungan' => 'Ibu'],
            ['nama' => 'Abraham Setiawan', 'email' => 'siswa@xaverius.sch.id', 'nis' => '8409', 'nisn' => '0125200809', 'jk' => 'L', 'rombel' => $rombel8A, 'wali_nama' => 'Bapak Yosef Setiawan', 'wali_email' => 'wali.abraham@xaverius.sch.id', 'hubungan' => 'Ayah'],
        ];

        $anggotaMap = [];
        foreach ($dataSiswa as $idx => $item) {
            $uWali = User::create([
                'name' => $item['wali_nama'],
                'email' => $item['wali_email'],
                'password' => $password,
                'no_hp' => '08137910020' . ($idx + 1),
                'role' => 'wali_siswa',
                'is_active' => true,
            ]);

            $waliSiswa = WaliSiswa::create([
                'id_user' => $uWali->id_user,
                'hubungan' => $item['hubungan'],
                'alamat' => 'Jl. Krakatau, Yosorejo, Metro Timur, Kota Metro',
            ]);

            $uSiswa = User::create([
                'name' => $item['nama'],
                'email' => $item['email'],
                'password' => $password,
                'no_hp' => '08527920030' . ($idx + 1),
                'role' => 'siswa',
                'is_active' => true,
            ]);

            $siswa = Siswa::create([
                'id_user' => $uSiswa->id_user,
                'id_wali_siswa' => $waliSiswa->id_wali_siswa,
                'nis' => $item['nis'],
                'nisn' => $item['nisn'],
                'jenis_kelamin' => $item['jk'],
                'alamat' => 'Kota Metro, Lampung',
                'status_aktif' => true,
            ]);

            $anggotaMap[$item['nis']] = AnggotaKelas::create([
                'id_rombongan_belajar' => $item['rombel']->id_rombongan_belajar,
                'id_siswa' => $siswa->id_siswa,
            ]);
        }

        // 4. Jenis Permasalahan (berdasarkan wawancara & buku anekdot BK)
        $mBullying = JenisPermasalahan::create([
            'kode_masalah' => 'M01',
            'nama_permasalahan' => 'Bullying Verbal (Mengejek / Mengucilkan)',
            'bidang_bk' => 'Sosial',
            'deskripsi' => 'Tindakan mengejek fisik, nama orang tua, atau mengucilkan teman.',
        ]);
        $mMerokok = JenisPermasalahan::create([
            'kode_masalah' => 'M02',
            'nama_permasalahan' => 'Pelanggaran Tata Tertib (Merokok / Atribut)',
            'bidang_bk' => 'Pribadi',
            'deskripsi' => 'Pelanggaran aturan sekolah seperti merokok di lingkungan sekolah.',
        ]);
        $mTerlambat = JenisPermasalahan::create([
            'kode_masalah' => 'M03',
            'nama_permasalahan' => 'Keterlambatan & Ketidakhadiran',
            'bidang_bk' => 'Pribadi',
            'deskripsi' => 'Terlambat masuk/keluar sekolah atau tidak masuk tanpa keterangan.',
        ]);
        $mBelajar = JenisPermasalahan::create([
            'kode_masalah' => 'M04',
            'nama_permasalahan' => 'Keluhan Belajar & Tugas Mata Pelajaran',
            'bidang_bk' => 'Belajar',
            'deskripsi' => 'Kesulitan memahami pelajaran, tugas menumpuk, atau keluhan cara mengajar.',
        ]);
        $mInteraksi = JenisPermasalahan::create([
            'kode_masalah' => 'M05',
            'nama_permasalahan' => 'Kesulitan Interaksi Sosial / Kebersihan Diri',
            'bidang_bk' => 'Sosial',
            'deskripsi' => 'Hambatan adaptasi pergaulan di kelas.',
        ]);

        // 5. Laporan Permasalahan (termasuk kasus multi-siswa seperti "Bara dkk" & "Satya & Lintang")
        $lap1 = LaporanPermasalahan::create([
            'kode_laporan' => 'LAP-2026-001',
            'id_pelapor' => $anggotaMap['8406']->siswa->id_user,
            'id_jenis_permasalahan' => $mBullying->id_jenis_permasalahan,
            'tanggal_kejadian' => '2026-10-14',
            'uraian_kejadian' => 'Perundungan verbal mengejek fisik dan nama orang tua di kelas VIII C.',
            'kronologi' => 'Siswa Faka, Daren, dan Abraham berulang kali melontarkan julukan fisik dan mengejek nama orang tua Bara di jam istirahat.',
            'dampak' => 'Korban merasa tidak nyaman, tertekan, dan enggan bergabung dalam kelompok kelas.',
            'status_penanganan' => 'pembinaan',
        ]);

        $detLap1Bara = DetailLaporanSiswa::create([
            'id_laporan' => $lap1->id_laporan,
            'id_anggota_kelas' => $anggotaMap['8406']->id_anggota_kelas,
            'id_guru_bk' => $guruBk->id_user,
            'peran_siswa' => 'korban',
            'catatan_klarifikasi' => 'Korban didampingi dan diberikan penguatan penerimaan diri.',
            'is_kategori_berat' => false,
        ]);

        $detLap1Faka = DetailLaporanSiswa::create([
            'id_laporan' => $lap1->id_laporan,
            'id_anggota_kelas' => $anggotaMap['8407']->id_anggota_kelas,
            'id_guru_bk' => $guruBk->id_user,
            'peran_siswa' => 'pelaku',
            'catatan_klarifikasi' => 'Pelaku utama yang menginisiasi ejekan verbal secara berulang.',
            'is_kategori_berat' => true,
        ]);

        $detLap1Daren = DetailLaporanSiswa::create([
            'id_laporan' => $lap1->id_laporan,
            'id_anggota_kelas' => $anggotaMap['8408']->id_anggota_kelas,
            'id_guru_bk' => $guruBk->id_user,
            'peran_siswa' => 'pelaku',
            'catatan_klarifikasi' => 'Ikut mengejek bersama Faka.',
            'is_kategori_berat' => false,
        ]);

        RiwayatPenanganan::create([
            'id_laporan' => $lap1->id_laporan,
            'id_user' => $anggotaMap['8406']->siswa->id_user,
            'status_penanganan' => 'dilaporkan',
            'catatan_konfirmasi' => 'Bara melaporkan kejadian bullying verbal kepada Wali Kelas.',
            'waktu_aksi' => '2026-10-14 09:30:00',
        ]);
        RiwayatPenanganan::create([
            'id_laporan' => $lap1->id_laporan,
            'id_user' => $wali8C->id_user,
            'status_penanganan' => 'dicatat_wali',
            'catatan_konfirmasi' => 'Wali Kelas mencatat keterlibatan Faka, Daren, dan Abraham lalu meneruskan ke Guru BK.',
            'waktu_aksi' => '2026-10-14 10:15:00',
        ]);
        RiwayatPenanganan::create([
            'id_laporan' => $lap1->id_laporan,
            'id_user' => $guruBk->id_user,
            'status_penanganan' => 'konfirmasi_bk',
            'catatan_konfirmasi' => 'Guru BK meminta konfirmasi Wali Kelas terkait intensitas kejadian selama sebulan terakhir.',
            'waktu_aksi' => '2026-10-14 11:00:00',
        ]);
        RiwayatPenanganan::create([
            'id_laporan' => $lap1->id_laporan,
            'id_user' => $wali8C->id_user,
            'status_penanganan' => 'diperiksa_bk',
            'catatan_konfirmasi' => 'Wali Kelas mengonfirmasi kejadian sudah berlangsung lebih dari 3 kali.',
            'waktu_aksi' => '2026-10-14 11:45:00',
        ]);

        Pembinaan::create([
            'id_detail_laporan' => $detLap1Bara->id_detail_laporan,
            'id_guru_bk' => $guruBk->id_user,
            'tanggal_pembinaan' => '2026-10-15',
            'jenis_layanan' => 'Konseling Pribadi & Mediasi',
            'uraian_penyelesaian' => 'Mendengarkan keluhan siswa, mediasi antar siswa, dan menguatkan siswa untuk menerima diri.',
            'perkembangan' => 'Kondisi psikologis siswa membaik dan kembali aktif di kelas.',
            'tampilkan_ke_wali' => true,
        ]);

        Pembinaan::create([
            'id_detail_laporan' => $detLap1Faka->id_detail_laporan,
            'id_guru_bk' => $guruBk->id_user,
            'tanggal_pembinaan' => '2026-10-15',
            'jenis_layanan' => 'Konseling Pribadi & Mediasi',
            'uraian_penyelesaian' => 'Pemanggilan pelaku untuk klarifikasi dan membuat komitmen tidak mengulangi perundungan.',
            'perkembangan' => 'Wali siswa sudah dihubungi untuk pembinaan lanjutan bersama.',
            'tampilkan_ke_wali' => true,
        ]);

        SuratPanggilan::create([
            'id_detail_laporan' => $detLap1Faka->id_detail_laporan,
            'id_guru_bk' => $guruBk->id_user,
            'nomor_surat' => '012/SU/SMP.XM/X-2026',
            'tanggal_surat' => '2026-10-15',
            'tujuan_pemanggilan' => 'Koordinasi pembinaan kasus bullying verbal berulang di kelas VIII C',
            'jadwal_pertemuan' => '2026-10-17 09:00:00',
            'tempat_pertemuan' => 'Ruang BK SMP Xaverius Metro',
            'status_kehadiran' => 'hadir',
            'tanggal_diterima_wali' => '2026-10-15 16:00:00',
        ]);

        SuratPeringatan::create([
            'id_detail_laporan' => $detLap1Faka->id_detail_laporan,
            'id_guru_bk' => $guruBk->id_user,
            'nomor_surat' => '421/118/SP/SMP.XM/X-2026',
            'tanggal_surat' => '2026-10-17',
            'jenis_surat' => 'SP1',
            'arahan_pembinaan' => 'Siswa wajib menjaga tutur kata terhadap teman dan mengikuti konseling berkala selama 1 bulan.',
            'pernyataan_siswa' => 'Saya berjanji tidak mengulangi perbuatan mengejek teman di lingkungan sekolah.',
            'status_penyampaian' => 'diterima_wali',
            'tanggal_diterima_wali' => '2026-10-17 11:30:00',
        ]);

        // Laporan kedua (Felic - Konseling sosial)
        $lap2 = LaporanPermasalahan::create([
            'kode_laporan' => 'LAP-2026-002',
            'id_pelapor' => $wali8B->id_user,
            'id_jenis_permasalahan' => $mInteraksi->id_jenis_permasalahan,
            'tanggal_kejadian' => '2026-09-02',
            'uraian_kejadian' => 'Siswa kesulitan berkomunikasi dengan teman sekelompok dan sering berbicara ketus.',
            'kronologi' => 'Terjadi ketegangan saat pembagian kelompok TIK di kelas VIII B.',
            'dampak' => 'Siswa cenderung pasif dalam diskusi kelompok.',
            'status_penanganan' => 'selesai',
        ]);

        $detLap2 = DetailLaporanSiswa::create([
            'id_laporan' => $lap2->id_laporan,
            'id_anggota_kelas' => $anggotaMap['8401']->id_anggota_kelas,
            'id_guru_bk' => $guruBk->id_user,
            'peran_siswa' => 'pelaku',
            'catatan_klarifikasi' => 'Sudah diberikan pembinaan komunikasi asertif.',
            'is_kategori_berat' => false,
        ]);

        Pembinaan::create([
            'id_detail_laporan' => $detLap2->id_detail_laporan,
            'id_guru_bk' => $guruBk->id_user,
            'tanggal_pembinaan' => '2026-09-03',
            'jenis_layanan' => 'Konseling Pribadi',
            'uraian_penyelesaian' => 'Menghilangkan rasa canggung dengan teman dan berkoordinasi dengan ketua kelompok.',
            'perkembangan' => 'Sudah membaur dengan baik.',
            'tampilkan_ke_wali' => true,
        ]);

        // Laporan ketiga (baru dilaporkan, menunggu tindak lanjut Wali Kelas / BK)
        $lap3 = LaporanPermasalahan::create([
            'kode_laporan' => 'LAP-2026-003',
            'id_pelapor' => $anggotaMap['8409']->siswa->id_user,
            'id_jenis_permasalahan' => $mMerokok->id_jenis_permasalahan,
            'tanggal_kejadian' => '2026-11-05',
            'uraian_kejadian' => 'Ditemukan siswa membawa dan mencoba merokok di belakang area kantin saat jam pulang.',
            'kronologi' => 'Dilaporkan oleh siswa kelas VIII A setelah jam pelajaran selesai.',
            'dampak' => 'Melanggar tata tertib berat sekolah.',
            'status_penanganan' => 'dilaporkan',
        ]);

        DetailLaporanSiswa::create([
            'id_laporan' => $lap3->id_laporan,
            'id_anggota_kelas' => $anggotaMap['8402']->id_anggota_kelas,
            'id_guru_bk' => null,
            'peran_siswa' => 'pelaku',
            'catatan_klarifikasi' => null,
            'is_kategori_berat' => false,
        ]);

        RiwayatPenanganan::create([
            'id_laporan' => $lap3->id_laporan,
            'id_user' => $anggotaMap['8409']->siswa->id_user,
            'status_penanganan' => 'dilaporkan',
            'catatan_konfirmasi' => 'Laporan awal dikirim oleh siswa ke sistem.',
            'waktu_aksi' => '2026-11-05 14:20:00',
        ]);

        // 6. Kriteria, Bobot Semester Aktif, Sub-Kriteria, & Kategori Masalah SAW
        $c1 = Kriteria::create(['kode_kriteria' => 'C1', 'nama_kriteria' => 'Jenis & Tingkat Pelanggaran', 'atribut' => 'benefit']);
        $c2 = Kriteria::create(['kode_kriteria' => 'C2', 'nama_kriteria' => 'Frekuensi Kejadian (Semester)', 'atribut' => 'benefit']);
        $c3 = Kriteria::create(['kode_kriteria' => 'C3', 'nama_kriteria' => 'Dampak terhadap Korban / Lingkungan', 'atribut' => 'benefit']);
        $c4 = Kriteria::create(['kode_kriteria' => 'C4', 'nama_kriteria' => 'Riwayat Keterlambatan & Kedisiplinan', 'atribut' => 'benefit']);

        BobotKriteria::create(['id_semester' => $semAktif->id_semester, 'id_kriteria' => $c1->id_kriteria, 'bobot' => 0.3500]);
        BobotKriteria::create(['id_semester' => $semAktif->id_semester, 'id_kriteria' => $c2->id_kriteria, 'bobot' => 0.3000]);
        BobotKriteria::create(['id_semester' => $semAktif->id_semester, 'id_kriteria' => $c3->id_kriteria, 'bobot' => 0.2000]);
        BobotKriteria::create(['id_semester' => $semAktif->id_semester, 'id_kriteria' => $c4->id_kriteria, 'bobot' => 0.1500]);

        $subs = [];
        $subDefs = [
            $c1->id_kriteria => [
                ['Keluhan Belajar / Ringan', 'Skala 1', 1],
                ['Keterlambatan / Atribut', 'Skala 2', 2],
                ['Bullying Verbal / Konflik Sosial', 'Skala 3', 3],
                ['Bullying Berat / Merokok / Pelanggaran Berat', 'Skala 4', 4],
            ],
            $c2->id_kriteria => [
                ['1 Kali dalam Semester', '1x', 1],
                ['2 Kali dalam Semester', '2x', 2],
                ['3 Kali dalam Semester', '3x', 3],
                ['Lebih dari 3 Kali (>3x)', '>3x', 4],
            ],
            $c3->id_kriteria => [
                ['Dampak Minimal (Personal)', 'Ringan', 1],
                ['Mengganggu Kenyamanan Belajar', 'Cukup', 2],
                ['Korban Tertekan / Dijauhi', 'Tinggi', 3],
                ['Membahayakan / Resiko Fatal', 'Sangat Tinggi', 4],
            ],
            $c4->id_kriteria => [
                ['Tertib (0–1 Keterlambatan)', 'Baik', 1],
                ['Kadang Terlambat (2–3x)', 'Cukup', 2],
                ['Sering Terlambat (4–6x)', 'Kurang', 3],
                ['Sangat Sering / Alpa Berulang (>6x)', 'Buruk', 4],
            ],
        ];

        foreach ($subDefs as $idK => $list) {
            foreach ($list as $idx => [$nama, $ket, $rating]) {
                $subs[$idK][$idx + 1] = SubKriteria::create([
                    'id_kriteria' => $idK,
                    'nama_sub_kriteria' => $nama,
                    'range_keterangan' => $ket,
                    'nilai_rating' => $rating,
                ]);
            }
        }

        $katRendah = KategoriMasalah::create([
            'nama_kategori' => 'Rendah',
            'nilai_min' => 0.0000,
            'nilai_max' => 0.4500,
            'keterangan_tindak_lanjut' => 'Pembinaan ringan dan konseling individu oleh Guru BK.',
        ]);
        $katSedang = KategoriMasalah::create([
            'nama_kategori' => 'Sedang',
            'nilai_min' => 0.4501,
            'nilai_max' => 0.7000,
            'keterangan_tindak_lanjut' => 'Konseling intensif, mediasi, dan pemantauan rutin Wali Kelas.',
        ]);
        $katTinggi = KategoriMasalah::create([
            'nama_kategori' => 'Tinggi',
            'nilai_min' => 0.7001,
            'nilai_max' => 1.0000,
            'keterangan_tindak_lanjut' => 'Kategori Berat: Pemanggilan Wali Siswa dan penerbitan Teguran / SP1–SP3.',
        ]);

        // Sampel Penilaian SAW untuk 5 siswa agar matriks X -> R -> V_i langsung terlihat jelas
        $sampleScores = [
            '8407' => [4, 4, 3, 3], // Faka -> Tinggi
            '8408' => [3, 2, 2, 2], // Daren -> Sedang
            '8402' => [4, 1, 2, 2], // Satya -> Sedang
            '8401' => [1, 1, 2, 1], // Felic -> Rendah
            '8404' => [1, 1, 1, 1], // Viona -> Rendah
        ];

        $kriteriaIds = [$c1->id_kriteria, $c2->id_kriteria, $c3->id_kriteria, $c4->id_kriteria];
        foreach ($sampleScores as $nis => $ratings) {
            $ak = $anggotaMap[$nis];
            foreach ($ratings as $idx => $ratingLevel) {
                $idK = $kriteriaIds[$idx];
                PenilaianSaw::create([
                    'id_anggota_kelas' => $ak->id_anggota_kelas,
                    'id_kriteria' => $idK,
                    'id_sub_kriteria' => $subs[$idK][$ratingLevel]->id_sub_kriteria,
                    'id_penilai' => $guruBk->id_user,
                ]);
            }
        }

        // Tetapkan contoh klasifikasi resmi untuk Faka (Tinggi) dan Felic (Rendah)
        KlasifikasiSiswa::create([
            'id_anggota_kelas' => $anggotaMap['8407']->id_anggota_kelas,
            'id_kategori_masalah' => $katTinggi->id_kategori_masalah,
            'id_penetap_bk' => $guruBk->id_user,
            'tanggal_penetapan' => '2026-10-17 12:00:00',
            'catatan_bk' => 'Ditetapkan kategori Tinggi berdasarkan perhitungan SAW dan laporan berulang.',
        ]);

        KlasifikasiSiswa::create([
            'id_anggota_kelas' => $anggotaMap['8401']->id_anggota_kelas,
            'id_kategori_masalah' => $katRendah->id_kategori_masalah,
            'id_penetap_bk' => $guruBk->id_user,
            'tanggal_penetapan' => '2026-09-05 10:00:00',
            'catatan_bk' => 'Permasalahan interaksi sosial ringan, sudah membaik setelah konseling.',
        ]);
    }
}
