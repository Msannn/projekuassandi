<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GelombangPMB extends Model
{
    use HasFactory;

    protected $table = 'gelombang_pmb';

    protected $fillable = [
        'nama_gelombang',
        'tahun',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

   public function calonMahasiswa()
{
    return $this->hasMany(CalonMahasiswa::class, 'gelombang_pmb_id');
}

}
