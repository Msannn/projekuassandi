@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS (Bootstrap & FontAwesome) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Styling Senada dengan Halaman Index */
    body { background-color: #f3f4f6; }
    .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .form-label { font-weight: 600; font-size: 0.85rem; color: #4b5563; }
    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #d1d5db;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    .text-danger { font-size: 0.8rem; vertical-align: top; }
    .preview-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px dashed #ccc;
        display: none; /* Sembunyikan default */
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            
            {{-- TOMBOL KEMBALI (Di luar card agar rapi) --}}
            <a href="{{ route('pmb.calon-mahasiswa.index') }}" class="btn btn-link text-decoration-none text-muted mb-3 ps-0 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Data
            </a>

            {{-- CARD FORM --}}
            <div class="card rounded-4 overflow-hidden">
                
                {{-- HEADER --}}
                <div class="card-header bg-white py-4 px-4 border-bottom">
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-user-plus me-2 text-primary"></i>Tambah Calon Mahasiswa
                    </h4>
                    <p class="text-muted small mb-0 mt-1">Lengkapi formulir di bawah ini untuk mendaftarkan mahasiswa baru.</p>
                </div>

                {{-- FORM BODY --}}
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('pmb.calon-mahasiswa.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            
                            {{-- KOLOM KIRI: DATA DIRI --}}
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-primary fw-bold mb-3 small border-bottom pb-2">Data Pribadi</h6>
                                
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                        <input type="text" name="nama_lengkap" class="form-control border-start-0" placeholder="Contoh: Budi Santoso" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email Aktif <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                        <input type="email" name="email" class="form-control border-start-0" placeholder="email@contoh.com" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-phone text-muted"></i></span>
                                        <input type="text" name="no_hp" class="form-control border-start-0" placeholder="081234567890" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-school text-muted"></i></span>
                                        <input type="text" name="asal_sekolah" class="form-control border-start-0" placeholder="Nama SMA/SMK/MA" required>
                                    </div>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: DATA AKADEMIK --}}
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-primary fw-bold mb-3 small border-bottom pb-2">Data Pendaftaran</h6>

                                <div class="mb-3">
                                    <label class="form-label">Pilih Program Studi <span class="text-danger">*</span></label>
                                    <select name="prodi_id" class="form-select" required>
                                        <option value="" selected disabled>-- Pilih Jurusan --</option>
                                        @foreach($prodis as $prodi)
                                            <option value="{{ $prodi->id }}">{{ $prodi->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Gelombang Pendaftaran <span class="text-danger">*</span></label>
                                    <select name="gelombang_pmb_id" class="form-select" required>
                                        <option value="" selected disabled>-- Pilih Gelombang --</option>
                                        @foreach($gelombangs as $g)
                                            <option value="{{ $g->id }}">{{ $g->nama_gelombang }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Foto Profil</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*" id="inputFoto" onchange="previewImage()">
                                    <div class="form-text text-muted small">Format: JPG, PNG. Maksimal 2MB.</div>
                                    
                                    {{-- Area Preview --}}
                                    <div class="mt-3">
                                        <img id="preview" class="preview-img" src="#" alt="Preview Foto">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- TOMBOL AKSI --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pmb.calon-mahasiswa.index') }}" class="btn btn-light border fw-bold px-4">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Data
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Sederhana untuk Preview Gambar --}}
<script>
    function previewImage() {
        const input = document.getElementById('inputFoto');
        const preview = document.getElementById('preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }
</script>

@endsection