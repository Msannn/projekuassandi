@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Edit Data Calon Mahasiswa
    </h1>

    <div class="bg-white rounded-lg shadow-md p-6">

        {{-- Menampilkan Error Validasi Global --}}
        @if ($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-md mb-6 border border-red-200">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('pmb.calon-mahasiswa.update', $calon_mahasiswa->id) }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- FOTO PROFIL PREVIEW --}}
            <div class="flex justify-center mb-6">
                <div class="text-center">
                    @if($calon_mahasiswa->foto)
                        <img src="{{ asset('storage/'.$calon_mahasiswa->foto) }}" 
                             class="w-32 h-32 rounded-full object-cover border-4 border-gray-100 shadow-sm mx-auto mb-2">
                        <span class="text-xs text-gray-500">Foto Saat Ini</span>
                    @else
                        <div class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-2 text-gray-400">
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                        <span class="text-xs text-gray-500">Belum ada foto</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                
                {{-- Nomor Pendaftaran (Readonly) --}}
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Nomor Pendaftaran</label>
                    <input type="text" 
                           value="{{ $calon_mahasiswa->nomor_pendaftaran }}" 
                           class="w-full border border-gray-300 bg-gray-100 text-gray-500 rounded-md px-3 py-2 cursor-not-allowed" 
                           readonly>
                </div>

                {{-- Status Pendaftaran (PENTING BAGI ADMIN) --}}
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Status Pendaftaran</label>
                    <select name="status_pendaftaran" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        <option value="daftar" {{ $calon_mahasiswa->status_pendaftaran == 'daftar' ? 'selected' : '' }}>Mendaftar (Verifikasi)</option>
                        <option value="diterima" {{ $calon_mahasiswa->status_pendaftaran == 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="ditolak" {{ $calon_mahasiswa->status_pendaftaran == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                {{-- Nama Lengkap --}}
                <div class="md:col-span-2">
                    <label class="block mb-2 font-semibold text-gray-700">Nama Lengkap</label>
                    <input type="text" 
                           name="nama_lengkap" 
                           value="{{ old('nama_lengkap', $calon_mahasiswa->nama_lengkap) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                           required>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Email</label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email', $calon_mahasiswa->email) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                           required>
                </div>

                {{-- No HP --}}
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">No. Handphone</label>
                    <input type="text" 
                           name="no_hp" 
                           value="{{ old('no_hp', $calon_mahasiswa->no_hp) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                           required>
                </div>

                {{-- Asal Sekolah --}}
                <div class="md:col-span-2">
                    <label class="block mb-2 font-semibold text-gray-700">Asal Sekolah</label>
                    <input type="text" 
                           name="asal_sekolah" 
                           value="{{ old('asal_sekolah', $calon_mahasiswa->asal_sekolah) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                           required>
                </div>

                {{-- Program Studi --}}
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Program Studi</label>
                    <select name="prodi_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ $calon_mahasiswa->prodi_id == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Gelombang --}}
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Gelombang</label>
                    <select name="gelombang_pmb_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        @foreach($gelombangs as $gelombang)
                            <option value="{{ $gelombang->id }}" {{ $calon_mahasiswa->gelombang_pmb_id == $gelombang->id ? 'selected' : '' }}>
                                {{ $gelombang->nama_gelombang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Upload Foto Baru --}}
                <div class="md:col-span-2">
                    <label class="block mb-2 font-semibold text-gray-700">Ganti Foto (Opsional)</label>
                    <input type="file" 
                           name="foto" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="flex justify-between items-center mt-8 pt-4 border-t">
                <a href="{{ route('pmb.calon-mahasiswa.index') }}" 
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