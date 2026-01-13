@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS (Bootstrap & FontAwesome) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Styling Konsisten */
    body { background-color: #f3f4f6; }
    .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .table thead th { 
        background-color: #f8f9fa; 
        color: #6b7280; 
        font-weight: 600; 
        font-size: 0.85rem; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px;
        border-bottom: 2px solid #edf2f7;
    }
    .table tbody td { 
        padding: 15px; 
        vertical-align: middle; 
        color: #374151;
    }
    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- TOMBOL DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}" class="btn btn-link text-decoration-none text-muted mb-3 ps-0 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>

            {{-- Flash Message --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            {{-- CARD UTAMA --}}
            <div class="card rounded-4 overflow-hidden">
                
                {{-- HEADER --}}
                <div class="card-header bg-white py-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-university text-primary me-2"></i>Data Program Studi
                        </h4>
                        <p class="mb-0 text-muted small">Kelola daftar program studi kampus</p>
                    </div>
                    
                    <a href="{{ route('admin.prodi.create') }}" class="btn btn-primary fw-bold shadow-sm px-3">
                        <i class="fas fa-plus me-1"></i> Tambah Prodi
                    </a>
                </div>

                {{-- TABEL DATA --}}
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="10%" class="text-center">No</th>
                                <th>Nama Program Studi</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($prodis as $prodi)
                                <tr>
                                    <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                    
                                    <td>
                                        <span class="fw-bold text-dark">{{ $prodi->nama }}</span>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Tombol Edit (Dummy Link jika route belum ada) --}}
                                            <a href="{{ route('admin.prodi.edit', $prodi->id) }}" class="btn btn-warning btn-sm btn-action text-white" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('admin.prodi.destroy', $prodi->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus prodi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm btn-action" title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                            <p class="fw-bold mb-0">Belum ada data Program Studi.</p>
                                            <small>Silakan tambahkan data baru.</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Footer Pagination (Jika ada) --}}
                @if(method_exists($prodis, 'links'))
                <div class="card-footer bg-white py-3">
                    {{ $prodis->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- Script Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection