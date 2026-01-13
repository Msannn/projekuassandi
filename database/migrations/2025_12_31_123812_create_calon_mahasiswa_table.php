<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Menggunakan Schema::create karena ini membuat tabel baru
        Schema::create('calon_mahasiswa', function (Blueprint $table) {
            $table->id();

            // --- TAMBAHAN DARI KODE 1 (Foreign Key) ---
            // Ditaruh di atas agar urutannya rapi setelah ID
            // Pastikan tabel 'users' sudah ada sebelum migrasi ini jalan
            $table->foreignId('user_id')
                  ->constrained('users') // Menyambung ke tabel users
                  ->cascadeOnDelete();

            $table->string('nomor_pendaftaran')->unique();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('no_hp');
            $table->string('asal_sekolah');
            $table->year('tahun_daftar');

            // --- TAMBAHAN DARI KODE 1 (Data Akademik) ---
            $table->string('jalur_seleksi'); // Misal: Reguler, Prestasi
            $table->string('nilai')->nullable(); // Nilai rata-rata/raport
            $table->string('ijazah')->nullable(); // Path file ijazah

            $table->enum('status_pendaftaran', [
                'daftar',
                'verifikasi',
                'diterima',
                'ditolak'
            ])->default('daftar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calon_mahasiswa');
    }
};