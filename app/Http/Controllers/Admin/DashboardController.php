<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalonMahasiswa;
use App\Models\Prodi;
use App\Models\GelombangPMB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama
        $totalPendaftar = CalonMahasiswa::count();
        $totalDiterima = CalonMahasiswa::where('status_pendaftaran', 'diterima')->count();
        $totalDitolak  = CalonMahasiswa::where('status_pendaftaran', 'ditolak')->count();

        // Rekap per Prodi
        $rekapProdi = Prodi::withCount('calonMahasiswa')->get();

        // Rekap per Gelombang
        $rekapGelombang = GelombangPMB::withCount('calonMahasiswa')->get();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'totalDiterima',
            'totalDitolak',
            'rekapProdi',
            'rekapGelombang'
        ));
    }
}
