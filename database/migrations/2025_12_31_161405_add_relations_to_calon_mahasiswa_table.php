<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('calon_mahasiswa', function (Blueprint $table) {
            
            // 1. Cek apakah user_id SUDAH ADA?
            if (!Schema::hasColumn('calon_mahasiswa', 'user_id')) {
                // Jika BELUM ada, baru dibuat
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            }

            // 2. Cek prodi_id
            if (!Schema::hasColumn('calon_mahasiswa', 'prodi_id')) {
                $table->foreignId('prodi_id')
                    ->after('id') // Sesuaikan posisi
                    ->constrained('prodi')
                    ->cascadeOnDelete();
            }

            // 3. Cek gelombang_pmb_id
            if (!Schema::hasColumn('calon_mahasiswa', 'gelombang_pmb_id')) {
                $table->foreignId('gelombang_pmb_id')
                    ->after('prodi_id') // Sesuaikan posisi
                    ->constrained('gelombang_pmb')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('calon_mahasiswa', function (Blueprint $table) {
            // Hapus foreign key dan kolom jika ada
            if (Schema::hasColumn('calon_mahasiswa', 'user_id')) {
                // Cek constraint sebelum drop (opsional, tapi aman langsung dropColumn di mysql modern)
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            if (Schema::hasColumn('calon_mahasiswa', 'prodi_id')) {
                $table->dropForeign(['prodi_id']);
                $table->dropColumn('prodi_id');
            }

            if (Schema::hasColumn('calon_mahasiswa', 'gelombang_pmb_id')) {
                $table->dropForeign(['gelombang_pmb_id']);
                $table->dropColumn('gelombang_pmb_id');
            }
        });
    }
};