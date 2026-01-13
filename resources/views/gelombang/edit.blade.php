@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Edit Gelombang PMB
    </h1>

    <div class="bg-white rounded-lg shadow-md p-6">

        {{-- Menampilkan Error Validasi Global (Opsional, karena sudah ada per field) --}}
        @if ($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-md mb-6 border border-red-200">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- FORM UPDATE --}}
        {{-- FIX: Route menggunakan 'admin.gelombang.update' --}}
        <form method="POST" action="{{ route('admin.gelombang.update', $gelombang->id) }}">
            @csrf
            @method('PUT')

            {{-- Nama Gelombang --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Nama Gelombang
                </label>
                {{-- FIX: name="nama" diubah jadi "nama_gelombang" sesuai controller --}}
                <input type="text" 
                       name="nama_gelombang"
                       value="{{ old('nama_gelombang', $gelombang->nama_gelombang) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
                @error('nama_gelombang')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tahun --}}
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Tahun Angkatan
                </label>
                {{-- FIX: name="tahun_ajaran" diubah jadi "tahun" sesuai controller --}}
                <input type="number" 
                       name="tahun"
                       value="{{ old('tahun', $gelombang->tahun) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       required>
                @error('tahun')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Mulai & Selesai (Grid Layout) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">
                        Tanggal Mulai
                    </label>
                    <input type="date" 
                           name="tanggal_mulai"
                           value="{{ old('tanggal_mulai', $gelombang->tanggal_mulai) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           required>
                    @error('tanggal_mulai')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">
                        Tanggal Selesai
                    </label>
                    <input type="date" 
                           name="tanggal_selesai"
                           value="{{ old('tanggal_selesai', $gelombang->tanggal_selesai) }}"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           required>
                    @error('tanggal_selesai')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center mt-6">
                {{-- FIX: Route kembali ke index --}}
                <a href="{{ route('admin.gelombang.index') }}" 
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