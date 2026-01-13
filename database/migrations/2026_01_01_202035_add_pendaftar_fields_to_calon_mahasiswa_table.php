<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('calon_mahasiswa', function (Blueprint $table) {
            
            // --- BAGIAN INI DIHAPUS/DIKOMENTARI ---
            // Karena user_id sudah ada di migration sebelumnya
            // $table->unsignedBigInteger('user_id')->nullable()->after('id'); 
            
            // --- TAMBAHKAN KOLOM LAIN (Gunakan pengecekan agar aman) ---

            if (!Schema::hasColumn('calon_mahasiswa', 'jalur_seleksi')) {
                $table->enum('jalur_seleksi', ['reguler', 'prestasi', 'beasiswa'])
                    ->nullable()
                    ->after('gelombang_pmb_id'); // Pastikan kolom gelombang_pmb_id sudah ada
            }

            if (!Schema::hasColumn('calon_mahasiswa', 'nilai_rata_rata')) {
                $table->decimal('nilai_rata_rata', 5, 2)
                    ->nullable()
                    ->after('jalur_seleksi');
            }

            if (!Schema::hasColumn('calon_mahasiswa', 'ijazah')) {
                $table->string('ijazah')
                    ->nullable()
                    ->after('foto'); // Pastikan kolom foto sudah ada
            }
            
            // Tambahan tahun_daftar jika belum ada
            if (!Schema::hasColumn('calon_mahasiswa', 'tahun_daftar')) {
                 $table->string('tahun_daftar')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('calon_mahasiswa', function (Blueprint $table) {
            // Hapus kolom hanya jika ada
            $columns = ['jalur_seleksi', 'nilai_rata_rata', 'ijazah', 'tahun_daftar'];
            
            // Jangan drop user_id di sini, karena user_id milik migration lain
            $table->dropColumn($columns);
        });
    }
};