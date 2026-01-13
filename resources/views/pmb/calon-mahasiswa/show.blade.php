@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Styling Konsisten */
    body { background-color: #f3f4f6; }
    .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    
    /* Styling Foto Profil Besar */
    .profile-img-container {
        width: 100%;
        max-width: 250px;
        aspect-ratio: 3/4;
        overflow: hidden;
        border-radius: 15px;
        margin: 0 auto;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border: 4px solid #fff;
    }
    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    /* Styling Tabel Detail */
    .table-detail th {
        color: #6c757d;
        font-weight: 600;
        width: 35%;
        border-bottom: 1px solid #f0f0f0;
        padding: 12px 0;
        vertical-align: middle;
    }
    .table-detail td {
        font-weight: 500;
        color: #212529;
        border-bottom: 1px solid #f0f0f0;
        padding: 12px 0;
        vertical-align: middle;
    }
    .table-detail tr:last-child th, 
    .table-detail tr:last-child td {
        border-bottom: none;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ route('pmb.calon-mahasiswa.index') }}" class="btn btn-link text-decoration-none text-muted mb-3 ps-0 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
            </a>

            {{-- CARD UTAMA --}}
            <div class="card rounded-4 overflow-hidden">
                
                {{-- HEADER --}}
                <div class="card-header bg-white py-4 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-id-card text-primary me-2"></i>Detail Calon Mahasiswa
                        </h4>
                        <p class="mb-0 text-muted small">Informasi lengkap pendaftaran.</p>
                    </div>
                    
                    {{-- Badge Status di Header --}}
                    @php
                        $statusColor = match($calon_mahasiswa->status_pendaftaran) {
                            'diterima' => 'success',
                            'ditolak' => 'danger',
                            'verifikasi' => 'primary',
                            default => 'warning'
                        };
                    @endphp
                    <span class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-3 py-2 rounded-pill border border-{{ $statusColor }}">
                        <i class="fas fa-circle small me-1"></i> {{ strtoupper($calon_mahasiswa->status_pendaftaran) }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-5">
                        
                        {{-- KOLOM KIRI: FOTO & INFO UTAMA --}}
                        <div class="col-md-4 text-center border-end-md">
                            
                            {{-- Foto Profil --}}
                            <div class="profile-img-container mb-3 bg-light d-flex align-items-center justify-content-center">
                                @if($calon_mahasiswa->foto)
                                    <img src="{{ asset('storage/'.$calon_mahasiswa->foto) }}" class="profile-img" alt="Foto Profil">
                                @else
                                    <div class="text-muted">
                                        <i class="fas fa-user fa-5x mb-3 opacity-25"></i>
                                        <p class="small mb-0">Tidak ada foto</p>
                                    </div>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-0">{{ $calon_mahasiswa->nama_lengkap }}</h5>
                            <p class="text-muted small">{{ $calon_mahasiswa->email }}</p>

                            <div class="bg-light p-3 rounded-3 mt-3 text-start">
                                <div class="small text-muted text-uppercase fw-bold mb-1">No. Pendaftaran</div>
                                <div class="h5 fw-bold text-primary mb-0">{{ $calon_mahasiswa->nomor_pendaftaran }}</div>
                            </div>

                        </div>

                        {{-- KOLOM KANAN: TABEL DETAIL --}}
                        <div class="col-md-8">
                            <h6 class="text-uppercase text-primary fw-bold mb-3 small">
                                <i class="fas fa-info-circle me-1"></i> Data Pribadi & Akademik
                            </h6>

                            <table class="table-detail w-100">
                                <tr>
                                    <th><i class="fas fa-phone me-2 text-secondary"></i> No. Handphone</th>
                                    <td>{{ $calon_mahasiswa->no_hp }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-school me-2 text-secondary"></i> Asal Sekolah</th>
                                    <td>{{ $calon_mahasiswa->asal_sekolah }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-graduation-cap me-2 text-secondary"></i> Program Studi</th>
                                    <td>{{ $calon_mahasiswa->prodi->nama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-calendar-alt me-2 text-secondary"></i> Gelombang</th>
                                    <td>{{ $calon_mahasiswa->gelombang->nama_gelombang ?? '-' }}</td>
                                </tr>
                                
                                {{-- === BAGIAN KODE 1 (IJAZAH) DIGABUNGKAN DI SINI === --}}
                                <tr>
                                    <th><i class="fas fa-file-alt me-2 text-secondary"></i> Berkas Ijazah</th>
                                    <td>
                                        @if($calon_mahasiswa->ijazah)
                                            <a href="{{ asset('storage/' . $calon_mahasiswa->ijazah) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3">
                                                <i class="fas fa-eye me-1"></i> Lihat Ijazah
                                            </a>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-25 text-secondary rounded-pill">
                                                <i class="fas fa-times-circle me-1"></i> Belum diupload
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                {{-- ================================================= --}}

                                <tr>
                                    <th><i class="fas fa-calendar-check me-2 text-secondary"></i> Tahun Daftar</th>
                                    <td>{{ $calon_mahasiswa->tahun_daftar }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-clock me-2 text-secondary"></i> Tanggal Input</th>
                                    <td>{{ $calon_mahasiswa->created_at->format('d F Y H:i') }}</td>
                                </tr>
                            </table>

                            {{-- Tombol Aksi Cepat --}}
                            <div class="mt-4 pt-3 border-top d-flex gap-2">
                                <a href="{{ route('pmb.calon-mahasiswa.edit', $calon_mahasiswa->id) }}" class="btn btn-warning btn-sm text-white fw-bold px-3">
                                    <i class="fas fa-edit me-1"></i> Edit Data
                                </a>
                                <button onclick="window.print()" class="btn btn-secondary btn-sm fw-bold px-3">
                                    <i class="fas fa-print me-1"></i> Cetak Halaman
                                </button>
                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection