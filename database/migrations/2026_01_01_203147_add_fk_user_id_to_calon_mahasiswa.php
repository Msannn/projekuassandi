<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('calon_mahasiswa', function (Blueprint $table) {
            // KOSONGKAN BAGIAN INI.
            // Foreign Key 'user_id' sudah otomatis dibuat di migration sebelumnya.
            // Jika kode di bawah ini dijalankan, akan error "Duplicate foreign key".
            
            // $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calon_mahasiswa', function (Blueprint $table) {
            // KOSONGKAN JUGA AGAR AMAN SAAT ROLLBACK
            // $table->dropForeign(['user_id']);
        });
    }
};