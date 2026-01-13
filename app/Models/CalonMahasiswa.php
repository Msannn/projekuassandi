<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalonMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'calon_mahasiswa';

    // ✅ FIX: Menambahkan 'jalur_seleksi' ke dalam fillable
    protected $fillable = [
        'user_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'email',
        'no_hp',
        'asal_sekolah',
        'prodi_id',
        'gelombang_pmb_id',
        'jalur_seleksi', // <--- PENTING: Ini yang menyebabkan error tadi
        'foto',
        'ijazah',
        'tahun_daftar',
        'status_pendaftaran',
        'nilai_rata_rata',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    public function gelombang()
    {
        return $this->belongsTo(GelombangPMB::class, 'gelombang_pmb_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}