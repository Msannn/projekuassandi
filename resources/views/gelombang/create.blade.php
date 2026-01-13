@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS (Bootstrap & FontAwesome) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Styling Konsisten */
    body { background-color: #f3f4f6; }
    .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .form-label { font-weight: 600; font-size: 0.85rem; color: #4b5563; }
    .form-control {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #d1d5db;
        font-size: 0.95rem;
    }
    .form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8"> {{-- Lebar kolom disesuaikan agar proporsional --}}

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ route('admin.gelombang.index') }}" class="btn btn-link text-decoration-none text-muted mb-3 ps-0 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
            </a>

            {{-- CARD FORM --}}
            <div class="card rounded-4 overflow-hidden">
                
                {{-- HEADER --}}
                <div class="card-header bg-white py-4 px-4 border-bottom">
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calendar-plus text-primary me-2"></i>Tambah Gelombang
                    </h4>
                    <p class="text-muted small mb-0 mt-1">Buat jadwal gelombang pendaftaran baru.</p>
                </div>

                {{-- BODY --}}
                <div class="card-body p-4">
                    <form action="{{ route('admin.gelombang.store') }}" method="POST">
                        @csrf

                        {{-- Baris 1: Nama & Tahun --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Nama Gelombang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-tag text-muted"></i></span>
                                    <input type="text" name="nama_gelombang" class="form-control border-start-0" placeholder="Contoh: Gelombang 1" required autofocus>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tahun Akademik <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-calendar-alt text-muted"></i></span>
                                    <input type="number" name="tahun" class="form-control border-start-0" value="{{ date('Y') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Baris 2: Tanggal Mulai & Selesai --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-hourglass-start text-muted"></i></span>
                                    <input type="date" name="tanggal_mulai" class="form-control border-start-0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-hourglass-end text-muted"></i></span>
                                    <input type="date" name="tanggal_selesai" class="form-control border-start-0" required>
                                </div>
                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="d-flex justify-content-end gap-2 border-top pt-4">
                            <a href="{{ route('admin.gelombang.index') }}" class="btn btn-light border fw-bold px-4">Batal</a>
                            <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Simpan Jadwal
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection