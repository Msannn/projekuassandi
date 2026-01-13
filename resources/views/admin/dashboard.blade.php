@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { background-color: #f3f4f6; }
    .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s; }
    .card:hover { transform: translateY(-5px); }
    .stat-icon {
        width: 50px; height: 50px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 12px; font-size: 1.5rem;
    }
    .table thead th { 
        background-color: #f8f9fa; color: #6b7280; font-weight: 600; 
        font-size: 0.85rem; text-transform: uppercase;
    }
    .fw-medium { font-weight: 500; }
</style>

<div class="container py-5">
    
    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Dashboard Admin PMB</h3>
        <p class="text-muted">Ringkasan statistik pendaftaran mahasiswa baru.</p>
    </div>

    {{-- BAGIAN 1: KARTU STATISTIK UTAMA --}}
    <div class="row g-3 mb-5">
        
        {{-- Card 1: Total Pendaftar --}}
        <div class="col-md-4">
            <div class="card p-3 rounded-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Total Pendaftar</h6>
                        <h3 class="mb-0 fw-bold text-dark">{{ $totalPendaftar }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Diterima --}}
        <div class="col-md-4">
            <div class="card p-3 rounded-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Mahasiswa Diterima</h6>
                        <h3 class="mb-0 fw-bold text-success">{{ $totalDiterima }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Ditolak --}}
        <div class="col-md-4">
            <div class="card p-3 rounded-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger me-3">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Mahasiswa Ditolak</h6>
                        <h3 class="mb-0 fw-bold text-danger">{{ $totalDitolak }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BAGIAN 2: TABEL REKAPITULASI --}}
    <div class="row g-4">
        
        {{-- Tabel Kiri: Rekap Prodi --}}
        <div class="col-md-6">
            <div class="card rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-university text-primary me-2"></i>Pendaftar per Prodi
                    </h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Program Studi</th>
                                <th class="text-center pe-4">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rekapProdi as $item)
                            <tr>
                                <td class="ps-4 fw-medium text-dark">{{ $item->nama }}</td>
                                <td class="text-center pe-4">
                                    <span class="badge bg-primary rounded-pill px-3">{{ $item->calon_mahasiswa_count }}</span>
                                </td>
                            </tr>
                            @endforeach
                            @if($rekapProdi->isEmpty())
                                <tr><td colspan="2" class="text-center py-4 text-muted">Belum ada data</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tabel Kanan: Rekap Gelombang --}}
        <div class="col-md-6">
            <div class="card rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calendar-alt text-info me-2"></i>Pendaftar per Gelombang
                    </h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Gelombang</th>
                                <th class="text-center pe-4">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rekapGelombang as $item)
                            <tr>
                                <td class="ps-4 fw-medium text-dark">{{ $item->nama_gelombang }}</td>
                                <td class="text-center pe-4">
                                    <span class="badge bg-info text-dark rounded-pill px-3">{{ $item->calon_mahasiswa_count }}</span>
                                </td>
                            </tr>
                            @endforeach
                            @if($rekapGelombang->isEmpty())
                                <tr><td colspan="2" class="text-center py-4 text-muted">Belum ada data</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection