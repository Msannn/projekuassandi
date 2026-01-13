<?php

namespace App\Http\Controllers\PMB;

use App\Http\Controllers\Controller;
use App\Models\CalonMahasiswa;
use App\Models\Prodi;
use App\Models\GelombangPMB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Import tambahan untuk Excel & PDF
use App\Exports\CalonMahasiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CalonMahasiswaController extends Controller
{
    // --- MENAMPILKAN DATA (DENGAN FILTER) ---
    public function index(Request $request)
    {
        $query = CalonMahasiswa::with(['prodi', 'gelombang']);

        if ($request->filled('prodi_id')) {
            $query->where('prodi_id', $request->prodi_id);
        }

        if ($request->filled('gelombang_pmb_id')) {
            $query->where('gelombang_pmb_id', $request->gelombang_pmb_id);
        }

        $calonMahasiswa = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $prodis = Prodi::orderBy('nama', 'asc')->get();
        $gelombangs = GelombangPMB::orderBy('nama_gelombang', 'asc')->get();

        return view('pmb.calon-mahasiswa.index', compact(
            'calonMahasiswa',
            'prodis',
            'gelombangs'
        ));
    }

    // --- METHOD EXPORT EXCEL ---
    public function exportExcel()
    {
        return Excel::download(
            new CalonMahasiswaExport,
            'data-calon-mahasiswa.xlsx'
        );
    }

    // --- METHOD EXPORT PDF ---
    public function exportPdf()
    {
        $data = CalonMahasiswa::with(['prodi', 'gelombang'])
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'pmb.calon-mahasiswa.report',
            compact('data')
        );

        return $pdf->download('laporan-calon-mahasiswa.pdf');
    }

    // --- FORM CREATE ---
    public function create()
    {
        $prodis = Prodi::orderBy('nama', 'asc')->get();
        $gelombangs = GelombangPMB::orderBy('nama_gelombang', 'asc')->get();

        return view('pmb.calon-mahasiswa.create', compact('prodis', 'gelombangs'));
    }

    // --- SIMPAN DATA BARU ---
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'     => 'required|string|max:255',
            'email'            => 'required|email',
            'no_hp'            => 'required',
            'asal_sekolah'     => 'required',
            'prodi_id'         => 'required|exists:prodi,id',
            'gelombang_pmb_id' => 'required|exists:gelombang_pmb,id',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $tahun = date('Y');
        $last = CalonMahasiswa::whereYear('created_at', $tahun)->count() + 1;
        $nomorPendaftaran = 'PMB' . $tahun . '-' . str_pad($last, 5, '0', STR_PAD_LEFT);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('calon-mahasiswa', 'public');
        }

        CalonMahasiswa::create([
            'nomor_pendaftaran'  => $nomorPendaftaran,
            'nama_lengkap'       => $request->nama_lengkap,
            'email'              => $request->email,
            'no_hp'              => $request->no_hp,
            'asal_sekolah'       => $request->asal_sekolah,
            'prodi_id'           => $request->prodi_id,
            'gelombang_pmb_id'   => $request->gelombang_pmb_id,
            'foto'               => $fotoPath,
            'tahun_daftar'       => $tahun,
            'status_pendaftaran' => 'daftar',
        ]);

        return redirect()
            ->route('pmb.calon-mahasiswa.index')
            ->with('success', 'Calon mahasiswa berhasil ditambahkan');
    }

    // --- DETAIL DATA ---
    public function show(CalonMahasiswa $calon_mahasiswa)
    {
        return view('pmb.calon-mahasiswa.show', compact('calon_mahasiswa'));
    }

    // --- FORM EDIT ---
    public function edit(CalonMahasiswa $calon_mahasiswa)
    {
        $prodis = Prodi::orderBy('nama', 'asc')->get();
        $gelombangs = GelombangPMB::orderBy('nama_gelombang', 'asc')->get();

        return view('pmb.calon-mahasiswa.edit', compact(
            'calon_mahasiswa',
            'prodis',
            'gelombangs'
        ));
    }

    // --- UPDATE DATA ---
    public function update(Request $request, CalonMahasiswa $calon_mahasiswa)
    {
        $request->validate([
            'nama_lengkap'       => 'required|string|max:255',
            'email'              => 'required|email|max:255',
            'no_hp'              => 'required|string|max:20',
            'asal_sekolah'       => 'required|string|max:255',
            'prodi_id'           => 'required|exists:prodi,id',
            'gelombang_pmb_id'   => 'required|exists:gelombang_pmb,id',
            'status_pendaftaran' => 'required|in:daftar,verifikasi,diterima,ditolak',
            'foto'               => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $dataToUpdate = [
            'nama_lengkap'       => $request->nama_lengkap,
            'email'              => $request->email,
            'no_hp'              => $request->no_hp,
            'asal_sekolah'       => $request->asal_sekolah,
            'prodi_id'           => $request->prodi_id,
            'gelombang_pmb_id'   => $request->gelombang_pmb_id,
            'status_pendaftaran' => $request->status_pendaftaran,
        ];

        if ($request->hasFile('foto')) {
            if ($calon_mahasiswa->foto && Storage::exists('public/' . $calon_mahasiswa->foto)) {
                Storage::delete('public/' . $calon_mahasiswa->foto);
            }
            $dataToUpdate['foto'] = $request->file('foto')->store('calon-mahasiswa', 'public');
        }

        $calon_mahasiswa->update($dataToUpdate);

        return redirect()
            ->route('pmb.calon-mahasiswa.index')
            ->with('success', 'Data calon mahasiswa berhasil diperbarui!');
    }

    // --- METHOD VERIFIKASI (FIXED: ADDED THIS METHOD) ---
    public function verifikasi(Request $request, CalonMahasiswa $calon_mahasiswa)
    {
        // Default status to 'verifikasi' if not provided, or handle specific logic
        // Assuming this route is hit when verifying a student, perhaps setting status to 'verifikasi' or 'diterima'
        // If the request contains a status, validate it. Otherwise set a default.
        
        // Example: If verification button sets it to 'verifikasi' or 'diterima'
        $status = $request->input('status_pendaftaran', 'verifikasi'); 

        $calon_mahasiswa->update([
            'status_pendaftaran' => $status,
        ]);

        return redirect()
            ->route('pmb.calon-mahasiswa.index')
            ->with('success', 'Status pendaftaran berhasil diperbarui');
    }

    // --- METHOD UPDATE STATUS (VIA AJAX/JSON) ---
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:daftar,verifikasi,diterima,ditolak'
        ]);

        $calon = CalonMahasiswa::findOrFail($id);
        $calon->status_pendaftaran = $request->status;
        $calon->save();

        return response()->json([
            'success' => true,
            'status'  => $calon->status_pendaftaran,
            'message' => 'Status berhasil diperbarui secara realtime'
        ]);
    }

    // --- HAPUS DATA ---
    public function destroy(CalonMahasiswa $calon_mahasiswa)
    {
        if ($calon_mahasiswa->foto) {
            Storage::disk('public')->delete($calon_mahasiswa->foto);
        }
        
        if ($calon_mahasiswa->ijazah) {
            Storage::disk('public')->delete($calon_mahasiswa->ijazah);
        }

        $calon_mahasiswa->delete();

        return redirect()
            ->route('pmb.calon-mahasiswa.index')
            ->with('success', 'Data berhasil dihapus');
    }
}