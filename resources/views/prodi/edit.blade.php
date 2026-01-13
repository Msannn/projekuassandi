@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Edit Program Studi
    </h1>

    <div class="bg-white rounded-lg shadow-md p-6">

        {{-- FIX: Route disesuaikan menjadi 'admin.prodi.update' --}}
        <form method="POST" 
              action="{{ route('admin.prodi.update', $prodi->id) }}">
            @csrf
            @method('PUT')

            {{-- 
               CATATAN: Saya menghapus input 'Kode Prodi' karena di Controller 
               kamu sebelumnya hanya ada validasi & update untuk 'nama'. 
               Input yang tidak diproses controller tidak akan tersimpan.
            --}}

            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Nama Prodi
                </label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $prodi->nama) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       placeholder="Contoh: Teknik Informatika"
                       required>
            </div>

            <div class="flex justify-between items-center mt-6">
                {{-- FIX: Route disesuaikan menjadi 'admin.prodi.index' --}}
                <a href="{{ route('admin.prodi.index') }}"
                   class="text-gray-600 hover:text-gray-900 font-medium transition duration-150">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2 rounded-md shadow transition duration-150">
                    Update Data
                </button>
            </div>

        </form>

    </div>
</div>
@endsection