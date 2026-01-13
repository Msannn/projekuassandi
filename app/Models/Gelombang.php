<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    protected $table = 'gelombang_pmb';

    protected $fillable = [
        'nama_gelombang',
        'tahun',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
}
