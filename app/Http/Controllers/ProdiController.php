<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    // MENAMPILKAN DATA
    public function index()
    {
        $prodis = Prodi::orderBy('nama')->get();
        return view('prodi.index', compact('prodis'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('prodi.create');
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Prodi::create([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Prodi berhasil ditambahkan');
    }

    // FORM EDIT (Baru Ditambahkan)
    public function edit(Prodi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    // UPDATE DATA (Baru Ditambahkan)
    public function update(Request $request, Prodi $prodi)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $prodi->update([
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Prodi berhasil diperbarui');
    }

    // HAPUS DATA (Baru Ditambahkan - Solusi Error Tadi)
    public function destroy(Prodi $prodi)
    {
        try {
            $prodi->delete();
            return redirect()
                ->route('admin.prodi.index')
                ->with('success', 'Prodi berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus. Data mungkin sedang digunakan.');
        }
    }
}