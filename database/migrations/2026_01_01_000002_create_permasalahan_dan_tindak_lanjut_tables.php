<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_permasalahans', function (Blueprint $table) {
            $table->id('id_jenis_permasalahan');
            $table->string('kode_masalah', 20)->unique();
            $table->string('nama_permasalahan');
            $table->enum('bidang_bk', ['Pribadi', 'Sosial', 'Belajar', 'Karier']);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('laporan_permasalahans', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->string('kode_laporan', 30)->unique();
            $table->unsignedBigInteger('id_pelapor');
            $table->unsignedBigInteger('id_jenis_permasalahan');
            $table->date('tanggal_kejadian');
            $table->text('uraian_kejadian');
            $table->text('kronologi')->nullable();
            $table->text('dampak')->nullable();
            $table->enum('status_penanganan', [
                'dilaporkan',
                'dicatat_wali',
                'konfirmasi_bk',
                'diperiksa_bk',
                'pembinaan',
                'selesai',
            ])->default('dilaporkan');
            $table->timestamps();

            $table->foreign('id_pelapor')->references('id_user')->on('users')->restrictOnDelete();
            $table->foreign('id_jenis_permasalahan')->references('id_jenis_permasalahan')->on('jenis_permasalahans')->restrictOnDelete();
        });

        Schema::create('detail_laporan_siswas', function (Blueprint $table) {
            $table->id('id_detail_laporan');
            $table->unsignedBigInteger('id_laporan');
            $table->unsignedBigInteger('id_anggota_kelas');
            $table->unsignedBigInteger('id_guru_bk')->nullable();
            $table->enum('peran_siswa', ['pelaku', 'korban', 'saksi'])->default('pelaku');
            $table->text('catatan_klarifikasi')->nullable();
            $table->boolean('is_kategori_berat')->default(false);
            $table->timestamps();

            $table->foreign('id_laporan')->references('id_laporan')->on('laporan_permasalahans')->cascadeOnDelete();
            $table->foreign('id_anggota_kelas')->references('id_anggota_kelas')->on('anggota_kelas')->restrictOnDelete();
            $table->foreign('id_guru_bk')->references('id_user')->on('users')->nullOnDelete();
            $table->unique(['id_laporan', 'id_anggota_kelas'], 'uq_detail_laporan_anggota');
        });

        Schema::create('riwayat_penanganans', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->unsignedBigInteger('id_laporan');
            $table->unsignedBigInteger('id_user');
            $table->enum('status_penanganan', [
                'dilaporkan',
                'dicatat_wali',
                'konfirmasi_bk',
                'diperiksa_bk',
                'pembinaan',
                'selesai',
            ]);
            $table->text('catatan_konfirmasi')->nullable();
            $table->dateTime('waktu_aksi');
            $table->timestamps();

            $table->foreign('id_laporan')->references('id_laporan')->on('laporan_permasalahans')->cascadeOnDelete();
            $table->foreign('id_user')->references('id_user')->on('users')->restrictOnDelete();
        });

        Schema::create('pembinaans', function (Blueprint $table) {
            $table->id('id_pembinaan');
            $table->unsignedBigInteger('id_detail_laporan');
            $table->unsignedBigInteger('id_guru_bk');
            $table->date('tanggal_pembinaan');
            $table->string('jenis_layanan', 100);
            $table->text('uraian_penyelesaian');
            $table->text('perkembangan')->nullable();
            $table->boolean('tampilkan_ke_wali')->default(true);
            $table->timestamps();

            $table->foreign('id_detail_laporan')->references('id_detail_laporan')->on('detail_laporan_siswas')->cascadeOnDelete();
            $table->foreign('id_guru_bk')->references('id_user')->on('users')->restrictOnDelete();
        });

        Schema::create('surat_panggilans', function (Blueprint $table) {
            $table->id('id_surat_panggilan');
            $table->unsignedBigInteger('id_detail_laporan');
            $table->unsignedBigInteger('id_guru_bk');
            $table->string('nomor_surat', 60)->unique();
            $table->date('tanggal_surat');
            $table->string('tujuan_pemanggilan');
            $table->dateTime('jadwal_pertemuan');
            $table->string('tempat_pertemuan');
            $table->enum('status_kehadiran', ['dijadwalkan', 'hadir', 'tidak_hadir'])->default('dijadwalkan');
            $table->dateTime('tanggal_diterima_wali')->nullable();
            $table->timestamps();

            $table->foreign('id_detail_laporan')->references('id_detail_laporan')->on('detail_laporan_siswas')->cascadeOnDelete();
            $table->foreign('id_guru_bk')->references('id_user')->on('users')->restrictOnDelete();
        });

        Schema::create('surat_peringatans', function (Blueprint $table) {
            $table->id('id_surat_peringatan');
            $table->unsignedBigInteger('id_detail_laporan');
            $table->unsignedBigInteger('id_guru_bk');
            $table->string('nomor_surat', 60)->unique();
            $table->date('tanggal_surat');
            $table->enum('jenis_surat', ['Teguran', 'SP1', 'SP2', 'SP3']);
            $table->text('arahan_pembinaan');
            $table->text('pernyataan_siswa')->nullable();
            $table->enum('status_penyampaian', ['diterbitkan', 'diterima_wali'])->default('diterbitkan');
            $table->dateTime('tanggal_diterima_wali')->nullable();
            $table->timestamps();

            $table->foreign('id_detail_laporan')->references('id_detail_laporan')->on('detail_laporan_siswas')->cascadeOnDelete();
            $table->foreign('id_guru_bk')->references('id_user')->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_peringatans');
        Schema::dropIfExists('surat_panggilans');
        Schema::dropIfExists('pembinaans');
        Schema::dropIfExists('riwayat_penanganans');
        Schema::dropIfExists('detail_laporan_siswas');
        Schema::dropIfExists('laporan_permasalahans');
        Schema::dropIfExists('jenis_permasalahans');
    }
};
