@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS (Bootstrap & FontAwesome) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Styling Tambahan */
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
    .avatar-img { 
        width: 45px; 
        height: 45px; 
        object-fit: cover; 
        border-radius: 50%; 
        border: 2px solid #e5e7eb;
    }
    .badge-custom { padding: 8px 12px; border-radius: 8px; font-weight: 500; }
</style>

<div class="container py-5">
    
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
        <div class="card-header bg-white py-4 px-4 d-md-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold text-dark">Data Calon Mahasiswa</h4>
                <p class="mb-0 text-muted small">Kelola pendaftaran mahasiswa baru</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="{{ route('pmb.calon-mahasiswa.create') }}" class="btn btn-primary fw-bold shadow-sm">
                    <i class="fas fa-plus me-1"></i> Tambah
                </a>
                <div class="btn-group shadow-sm">
                    <a href="{{ route('pmb.calon-mahasiswa.export-excel') }}" class="btn btn-success text-white">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                    <a href="{{ route('pmb.calon-mahasiswa.export-pdf') }}" class="btn btn-danger text-white">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        {{-- FILTER SECTION --}}
        <div class="bg-light px-4 py-3 border-bottom">
            <form method="GET" class="row g-2">
                <div class="col-md-4">
                    <select name="prodi_id" class="form-select border-0 shadow-sm">
                        <option value="">-- Semua Prodi --</option>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ request('prodi_id') == $prodi->id ? 'selected' : '' }}>
                                {{ $prodi->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="gelombang_pmb_id" class="form-select border-0 shadow-sm">
                        <option value="">-- Semua Gelombang --</option>
                        @foreach($gelombangs as $gelombang)
                            <option value="{{ $gelombang->id }}" {{ request('gelombang_pmb_id') == $gelombang->id ? 'selected' : '' }}>
                                {{ $gelombang->nama_gelombang }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex">
                    <button type="submit" class="btn btn-dark w-75 shadow-sm me-2">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('pmb.calon-mahasiswa.index') }}" class="btn btn-outline-secondary w-25">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- TABEL DATA --}}
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">#</th>
                        <th>Kandidat</th>
                        <th>Info Pendaftaran</th>
                        <th>Pilihan Prodi</th>
                        <th class="text-center">Status Saat Ini</th>
                        <th class="text-center" width="20%">Verifikasi & Berkas</th> {{-- Judul Kolom Baru --}}
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($calonMahasiswa as $item)
                        <tr>
                            <td class="text-center fw-bold">{{ $loop->iteration + ($calonMahasiswa->currentPage()-1) * $calonMahasiswa->perPage() }}</td>
                            
                            {{-- Kolom Kandidat --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    @if(!empty($item->foto))
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="avatar-img shadow-sm me-3">
                                    @else
                                        <div class="avatar-img bg-secondary text-white d-flex justify-content-center align-items-center me-3 fs-5">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->nama_lengkap }}</div>
                                        <small class="text-muted d-block">{{ $item->email }}</small>
                                        <small class="text-muted"><i class="fas fa-phone fa-xs me-1"></i> {{ $item->no_hp }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- Info Pendaftaran --}}
                            <td>
                                <span class="badge bg-light text-dark border mb-1">{{ $item->nomor_pendaftaran }}</span>
                                <div class="small text-muted">{{ $item->gelombang->nama_gelombang ?? '-' }}</div>
                            </td>

                            {{-- Prodi --}}
                            <td>
                                <div class="d-flex align-items-center text-primary fw-bold">
                                    <i class="fas fa-graduation-cap me-2"></i>
                                    {{ $item->prodi->nama ?? '-' }}
                                </div>
                            </td>
                            
                            {{-- Label Status (Visual Only) --}}
                            <td class="text-center">
                                <span class="badge-custom 
                                    {{ $item->status_pendaftaran == 'diterima' ? 'bg-success bg-opacity-10 text-success' : 
                                    ($item->status_pendaftaran == 'ditolak' ? 'bg-danger bg-opacity-10 text-danger' : 
                                    ($item->status_pendaftaran == 'verifikasi' ? 'bg-primary bg-opacity-10 text-primary' : 'bg-warning bg-opacity-10 text-warning')) }}">
                                    {{ strtoupper($item->status_pendaftaran) }}
                                </span>
                            </td>

                            {{-- =============================================== --}}
                            {{--  INI ADALAH KODE 1 YANG TELAH DIGABUNGKAN       --}}
                            {{--  (Dropdown Form + Link Download Berkas)         --}}
                            {{-- =============================================== --}}
                            <td class="text-center">
                                
                                {{-- FORM UPDATE STATUS --}}
                                <form action="{{ route('pmb.calon-mahasiswa.verifikasi', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status_pendaftaran" onchange="this.form.submit()" class="form-select form-select-sm border-secondary shadow-sm mb-2" style="border-radius: 20px;">
                                        <option value="daftar" {{ $item->status_pendaftaran=='daftar'?'selected':'' }}>Menunggu</option>
                                        <option value="diterima" {{ $item->status_pendaftaran=='diterima'?'selected':'' }}>Diterima</option>
                                        <option value="ditolak" {{ $item->status_pendaftaran=='ditolak'?'selected':'' }}>Ditolak</option>
                                    </select>
                                </form>

                                {{-- LINK BERKAS (IJAZAH & NILAI) --}}
                                <div class="d-flex justify-content-center gap-1">
                                    @if($item->ijazah)
                                        <a href="{{ asset('storage/'.$item->ijazah) }}" target="_blank" class="btn btn-xs btn-outline-info rounded-pill" title="Lihat Ijazah" style="font-size: 0.7rem; padding: 2px 8px;">
                                            <i class="fas fa-file-alt me-1"></i> Ijazah
                                        </a>
                                    @endif

                                    @if($item->nilai)
                                        <a href="{{ asset('storage/'.$item->nilai) }}" target="_blank" class="btn btn-xs btn-outline-info rounded-pill" title="Lihat Nilai" style="font-size: 0.7rem; padding: 2px 8px;">
                                            <i class="fas fa-clipboard-list me-1"></i> Nilai
                                        </a>
                                    @endif
                                </div>
                            </td>
                            {{-- =============================================== --}}

                            {{-- Aksi --}}
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('pmb.calon-mahasiswa.show', $item->id) }}" class="btn btn-sm btn-light border text-primary" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('pmb.calon-mahasiswa.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" width="200" alt="Empty">
                                <p class="text-muted fw-bold mt-3">Belum ada data pendaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="card-footer bg-white py-3">
            {{ $calonMahasiswa->links() }}
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection