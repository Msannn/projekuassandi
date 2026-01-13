<?php

namespace App\Http\Controllers\Pendaftar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CalonMahasiswa;
use App\Models\Prodi;
use App\Models\GelombangPMB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil data pendaftaran (jika ada)
        $calonMahasiswa = CalonMahasiswa::where('user_id', $user->id)->first();

        // Ambil data dropdown (Wajib ada agar form tidak error)
        $prodis = Prodi::orderBy('nama', 'asc')->get();
        $gelombangs = GelombangPMB::orderBy('nama_gelombang', 'asc')->get();

        return view('pendaftar.dashboard', compact('calonMahasiswa', 'prodis', 'gelombangs'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. CEK DATA GANDA (Mencegah Error SQL Duplicate)
        $cekData = CalonMahasiswa::where('user_id', $user->id)
                    ->orWhere('email', $user->email) 
                    ->first();
        
        if ($cekData) {
            // Sinkronisasi user_id jika email sama tapi user beda
            if ($cekData->user_id != $user->id) {
                $cekData->update(['user_id' => $user->id]);
            }
            return redirect()->route('pendaftar.dashboard')
                ->with('success', 'Data pendaftaran Anda sudah ada sebelumnya.');
        }

        // 2. Validasi
        $request->validate([
            'nama_lengkap'     => 'required|string|max:255',
            'no_hp'            => 'required|string|max:20',
            'asal_sekolah'     => 'required|string|max:255',
            'prodi_id'         => 'required|exists:prodi,id',
            'gelombang_pmb_id' => 'required|exists:gelombang_pmb,id',
            'jalur_seleksi'    => 'required|in:reguler,prestasi,beasiswa',
            'foto'             => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'ijazah'           => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048',
            'nilai_rata_rata'  => 'nullable|numeric',
        ]);

        // 3. Generate No Pendaftaran
        $tahun = date('Y');
        $count = CalonMahasiswa::whereYear('created_at', $tahun)->count() + 1;
        $nomorPendaftaran = 'PMB-' . $tahun . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);

        // 4. Upload Files
        $fotoPath = $request->hasFile('foto') ? $request->file('foto')->store('calon-mahasiswa', 'public') : null;
        $ijazahPath = $request->hasFile('ijazah') ? $request->file('ijazah')->store('dokumen-ijazah', 'public') : null;

        // 5. Simpan Database
        CalonMahasiswa::create([
            'user_id'            => $user->id,
            'nomor_pendaftaran'  => $nomorPendaftaran,
            'nama_lengkap'       => $request->nama_lengkap,
            'email'              => $user->email,
            'no_hp'              => $request->no_hp,
            'asal_sekolah'       => $request->asal_sekolah,
            'prodi_id'           => $request->prodi_id,
            'gelombang_pmb_id'   => $request->gelombang_pmb_id,
            'jalur_seleksi'      => $request->jalur_seleksi,
            'nilai_rata_rata'    => $request->nilai_rata_rata,
            'tahun_daftar'       => $tahun,
            'status_pendaftaran' => 'daftar',
            'foto'               => $fotoPath,
            'ijazah'             => $ijazahPath,
        ]);

        return redirect()->route('pendaftar.dashboard')->with('success', 'Pendaftaran berhasil dikirim! Silakan tunggu verifikasi admin.');
    }
}