<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->id('id_semester');
            $table->year('tahun_mulai');
            $table->year('tahun_selesai');
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['tahun_mulai', 'tahun_selesai', 'semester'], 'uq_semester_periode');
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('nama_kelas', 20)->unique();
            $table->string('tingkat', 10)->default('VIII');
            $table->timestamps();
        });

        Schema::create('rombongan_belajars', function (Blueprint $table) {
            $table->id('id_rombongan_belajar');
            $table->unsignedBigInteger('id_semester');
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_wali_kelas');
            $table->timestamps();

            $table->foreign('id_semester')->references('id_semester')->on('semesters')->cascadeOnDelete();
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->cascadeOnDelete();
            $table->foreign('id_wali_kelas')->references('id_user')->on('users')->restrictOnDelete();
            $table->unique(['id_semester', 'id_kelas'], 'uq_rombel_semester_kelas');
        });

        Schema::create('wali_siswas', function (Blueprint $table) {
            $table->id('id_wali_siswa');
            $table->unsignedBigInteger('id_user')->unique();
            $table->enum('hubungan', ['Ayah', 'Ibu', 'Wali'])->default('Wali');
            $table->text('alamat')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
        });

        Schema::create('siswas', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->unsignedBigInteger('id_user')->unique();
            $table->unsignedBigInteger('id_wali_siswa');
            $table->string('nis', 20)->unique();
            $table->string('nisn', 20)->unique();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
            $table->foreign('id_wali_siswa')->references('id_wali_siswa')->on('wali_siswas')->restrictOnDelete();
        });

        Schema::create('anggota_kelas', function (Blueprint $table) {
            $table->id('id_anggota_kelas');
            $table->unsignedBigInteger('id_rombongan_belajar');
            $table->unsignedBigInteger('id_siswa');
            $table->timestamps();

            $table->foreign('id_rombongan_belajar')->references('id_rombongan_belajar')->on('rombongan_belajars')->cascadeOnDelete();
            $table->foreign('id_siswa')->references('id_siswa')->on('siswas')->cascadeOnDelete();
            $table->unique(['id_rombongan_belajar', 'id_siswa'], 'uq_anggota_rombel_siswa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_kelas');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('wali_siswas');
        Schema::dropIfExists('rombongan_belajars');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('semesters');
    }
};
