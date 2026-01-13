<?php

namespace App\Http\Controllers\Pendaftar;

use App\Http\Controllers\Controller;
use App\Models\CalonMahasiswa;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class KartuPendaftaranController extends Controller
{
    public function show(CalonMahasiswa $calon_mahasiswa)
    {
        // 1. KEAMANAN: Pastikan yang akses adalah pemilik data
        if ($calon_mahasiswa->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. KEAMANAN: Hanya bisa cetak jika status DITERIMA
        if ($calon_mahasiswa->status_pendaftaran !== 'diterima') {
            abort(403, 'Maaf, status pendaftaran Anda belum diterima.');
        }

        // 3. Persiapkan Data
        $data = [
            'calon' => $calon_mahasiswa,
            'judul' => 'KARTU TANDA PESERTA PMB'
        ];

        // 4. Generate PDF
        $pdf = Pdf::loadView('pendaftar.kartu_pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        // 5. Tampilkan PDF
        return $pdf->stream('Kartu-Peserta-' . $calon_mahasiswa->nomor_pendaftaran . '.pdf');
    }
}