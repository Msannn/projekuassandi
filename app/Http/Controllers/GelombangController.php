<?php

namespace App\Http\Controllers;

use App\Models\Gelombang; // Pastikan nama Model benar (Gelombang atau GelombangPMB)
use Illuminate\Http\Request;

class GelombangController extends Controller
{
    // MENAMPILKAN DATA
    public function index()
    {
        $gelombangs = Gelombang::orderBy('created_at', 'desc')->get();
        return view('gelombang.index', compact('gelombangs'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('gelombang.create');
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_gelombang'  => 'required|string|max:255',
            'tahun'           => 'required|digits:4', // Harus 4 digit angka
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        Gelombang::create([
            'nama_gelombang'  => $request->nama_gelombang,
            'tahun'           => $request->tahun,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect()
            ->route('admin.gelombang.index')
            ->with('success', 'Gelombang berhasil ditambahkan');
    }

    // FORM EDIT (Baru Ditambahkan)
    public function edit(Gelombang $gelombang)
    {
        return view('gelombang.edit', compact('gelombang'));
    }

    // UPDATE DATA (Baru Ditambahkan)
    public function update(Request $request, Gelombang $gelombang)
    {
        $request->validate([
            'nama_gelombang'  => 'required|string|max:255',
            'tahun'           => 'required|digits:4',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $gelombang->update([
            'nama_gelombang'  => $request->nama_gelombang,
            'tahun'           => $request->tahun,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        return redirect()
            ->route('admin.gelombang.index')
            ->with('success', 'Gelombang berhasil diperbarui');
    }

    // HAPUS DATA (Baru Ditambahkan - Solusi Error "undefined method destroy")
    public function destroy(Gelombang $gelombang)
    {
        try {
            $gelombang->delete();
            
            return redirect()
                ->route('admin.gelombang.index')
                ->with('success', 'Gelombang berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus. Data mungkin sedang digunakan oleh pendaftar.');
        }
    }
}