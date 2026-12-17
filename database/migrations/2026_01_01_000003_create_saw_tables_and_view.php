<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->string('kode_kriteria', 10)->unique();
            $table->string('nama_kriteria');
            $table->enum('atribut', ['benefit', 'cost'])->default('benefit');
            $table->timestamps();
        });

        Schema::create('bobot_kriterias', function (Blueprint $table) {
            $table->id('id_bobot_kriteria');
            $table->unsignedBigInteger('id_semester');
            $table->unsignedBigInteger('id_kriteria');
            $table->decimal('bobot', 5, 4);
            $table->timestamps();

            $table->foreign('id_semester')->references('id_semester')->on('semesters')->cascadeOnDelete();
            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriterias')->cascadeOnDelete();
            $table->unique(['id_semester', 'id_kriteria'], 'uq_bobot_semester_kriteria');
        });

        Schema::create('sub_kriterias', function (Blueprint $table) {
            $table->id('id_sub_kriteria');
            $table->unsignedBigInteger('id_kriteria');
            $table->string('nama_sub_kriteria');
            $table->string('range_keterangan')->nullable();
            $table->decimal('nilai_rating', 8, 2);
            $table->timestamps();

            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriterias')->cascadeOnDelete();
            $table->unique(['id_kriteria', 'id_sub_kriteria'], 'uq_sub_kriteria_composite');
        });

        Schema::create('penilaian_saws', function (Blueprint $table) {
            $table->id('id_penilaian_saw');
            $table->unsignedBigInteger('id_anggota_kelas');
            $table->unsignedBigInteger('id_kriteria');
            $table->unsignedBigInteger('id_sub_kriteria');
            $table->unsignedBigInteger('id_penilai');
            $table->timestamps();

            $table->foreign('id_anggota_kelas')->references('id_anggota_kelas')->on('anggota_kelas')->cascadeOnDelete();
            $table->foreign('id_penilai')->references('id_user')->on('users')->restrictOnDelete();
            // Composite Foreign Key menjaga konsistensi kriteria <-> sub_kriteria langsung di level RDBMS
            $table->foreign(['id_kriteria', 'id_sub_kriteria'], 'fk_penilaian_sub_composite')
                ->references(['id_kriteria', 'id_sub_kriteria'])
                ->on('sub_kriterias')
                ->restrictOnDelete();
            $table->unique(['id_anggota_kelas', 'id_kriteria'], 'uq_penilaian_anggota_kriteria');
        });

        Schema::create('kategori_masalahs', function (Blueprint $table) {
            $table->id('id_kategori_masalah');
            $table->string('nama_kategori', 30)->unique();
            $table->decimal('nilai_min', 6, 4);
            $table->decimal('nilai_max', 6, 4);
            $table->text('keterangan_tindak_lanjut')->nullable();
            $table->timestamps();
        });

        Schema::create('klasifikasi_siswas', function (Blueprint $table) {
            $table->id('id_klasifikasi_siswa');
            $table->unsignedBigInteger('id_anggota_kelas')->unique();
            $table->unsignedBigInteger('id_kategori_masalah');
            $table->unsignedBigInteger('id_penetap_bk');
            $table->dateTime('tanggal_penetapan');
            $table->text('catatan_bk')->nullable();
            $table->timestamps();

            $table->foreign('id_anggota_kelas')->references('id_anggota_kelas')->on('anggota_kelas')->cascadeOnDelete();
            $table->foreign('id_kategori_masalah')->references('id_kategori_masalah')->on('kategori_masalahs')->restrictOnDelete();
            $table->foreign('id_penetap_bk')->references('id_user')->on('users')->restrictOnDelete();
        });

        // SQL View perhitungan normalisasi R_ij dan nilai terbobot w_j * r_ij
        DB::statement("
            CREATE OR REPLACE VIEW v_perhitungan_saw AS
            SELECT
                ps.id_penilaian_saw,
                ak.id_anggota_kelas,
                rb.id_semester,
                rb.id_kelas,
                s.id_siswa,
                u.name AS nama_siswa,
                s.nis,
                k.id_kriteria,
                k.kode_kriteria,
                k.nama_kriteria,
                k.atribut,
                bk.bobot,
                sk.id_sub_kriteria,
                sk.nama_sub_kriteria,
                sk.nilai_rating AS nilai_input,
                CASE
                    WHEN k.atribut = 'benefit' THEN
                        CASE
                            WHEN stats.max_nilai > 0 THEN ROUND(sk.nilai_rating / stats.max_nilai, 4)
                            ELSE 0
                        END
                    ELSE
                        CASE
                            WHEN sk.nilai_rating > 0 THEN ROUND(stats.min_nilai / sk.nilai_rating, 4)
                            ELSE 0
                        END
                END AS nilai_normalisasi,
                ROUND(
                    (
                        CASE
                            WHEN k.atribut = 'benefit' THEN
                                CASE WHEN stats.max_nilai > 0 THEN sk.nilai_rating / stats.max_nilai ELSE 0 END
                            ELSE
                                CASE WHEN sk.nilai_rating > 0 THEN stats.min_nilai / sk.nilai_rating ELSE 0 END
                        END
                    ) * bk.bobot,
                    4
                ) AS nilai_terbobot
            FROM penilaian_saws ps
            JOIN anggota_kelas ak ON ps.id_anggota_kelas = ak.id_anggota_kelas
            JOIN rombongan_belajars rb ON ak.id_rombongan_belajar = rb.id_rombongan_belajar
            JOIN siswas s ON ak.id_siswa = s.id_siswa
            JOIN users u ON s.id_user = u.id_user
            JOIN kriterias k ON ps.id_kriteria = k.id_kriteria
            JOIN bobot_kriterias bk ON bk.id_semester = rb.id_semester AND bk.id_kriteria = k.id_kriteria
            JOIN sub_kriterias sk ON ps.id_sub_kriteria = sk.id_sub_kriteria
            JOIN (
                SELECT
                    rb2.id_semester,
                    ps2.id_kriteria,
                    MAX(sk2.nilai_rating) AS max_nilai,
                    MIN(sk2.nilai_rating) AS min_nilai
                FROM penilaian_saws ps2
                JOIN anggota_kelas ak2 ON ps2.id_anggota_kelas = ak2.id_anggota_kelas
                JOIN rombongan_belajars rb2 ON ak2.id_rombongan_belajar = rb2.id_rombongan_belajar
                JOIN sub_kriterias sk2 ON ps2.id_sub_kriteria = sk2.id_sub_kriteria
                GROUP BY rb2.id_semester, ps2.id_kriteria
            ) stats ON stats.id_semester = rb.id_semester AND stats.id_kriteria = ps.id_kriteria
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_perhitungan_saw');
        Schema::dropIfExists('klasifikasi_siswas');
        Schema::dropIfExists('kategori_masalahs');
        Schema::dropIfExists('penilaian_saws');
        Schema::dropIfExists('sub_kriterias');
        Schema::dropIfExists('bobot_kriterias');
        Schema::dropIfExists('kriterias');
    }
};
