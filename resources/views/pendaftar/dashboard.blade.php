@extends('layouts.app')

@section('content')

{{-- 1. LOAD LIBRARY CSS --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body { background-color: #f3f4f6; }
    
    /* Hero Card Style */
    .hero-card {
        background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
        color: white;
        border: none;
    }
    
    .icon-circle {
        width: 60px;
        height: 60px;
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
    }

    /* Form & Card Style */
    .form-label { font-weight: 600; font-size: 0.9rem; color: #4b5563; }
    .form-control, .form-select {
        border-radius: 8px; padding: 10px 15px; border: 1px solid #d1d5db;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    
    /* Status Badge Style */
    .status-card {
        border-left: 5px solid;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">

            {{-- 1. HERO SECTION (SELALU TAMPIL) --}}
            <div class="card hero-card rounded-4 shadow-sm mb-4">
                <div class="card-body p-5 text-center">
                    <div class="d-flex justify-content-center">
                        <div class="icon-circle">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-2">Halo, {{ auth()->user()->name }}! 👋</h2>
                    <p class="mb-0 opacity-75 fs-5">Selamat datang di Portal Pendaftaran Mahasiswa Baru.</p>
                </div>
            </div>

            {{-- Flash Message Success --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            {{-- LOGIKA TAMPILAN: SUDAH DAFTAR ATAU BELUM? --}}
            @if($calonMahasiswa)
                
                {{-- A. TAMPILAN JIKA SUDAH MENDAFTAR (STATUS) --}}
                <div class="card status-card rounded-4 bg-white border-0 mb-4" 
                     style="border-left-color: {{ $calonMahasiswa->status_pendaftaran == 'diterima' ? '#198754' : ($calonMahasiswa->status_pendaftaran == 'ditolak' ? '#dc3545' : '#ffc107') }};">
                    
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="me-3 mt-1">
                                {{-- Ikon Status --}}
                                @if($calonMahasiswa->status_pendaftaran == 'diterima')
                                    <i class="fas fa-check-circle fa-3x text-success"></i>
                                @elseif($calonMahasiswa->status_pendaftaran == 'ditolak')
                                    <i class="fas fa-times-circle fa-3x text-danger"></i>
                                @else
                                    <i class="fas fa-clock fa-3x text-warning"></i>
                                @endif
                            </div>
                            <div class="w-100">
                                <h5 class="fw-bold text-dark mb-1">Status Pendaftaran Anda</h5>
                                
                                {{-- Pesan Status --}}
                                <div class="mb-3">
                                    @if($calonMahasiswa->status_pendaftaran == 'daftar')
                                        <div class="text-warning fw-bold mb-2">
                                            ⏳ Pendaftaran sedang diverifikasi admin.
                                        </div>
                                        <span class="badge bg-warning text-dark px-3 py-2 fs-6 rounded-pill">Menunggu Verifikasi</span>

                                    @elseif($calonMahasiswa->status_pendaftaran == 'diterima')
                                        <div class="text-success fw-bold mb-2">
                                            🎉 Selamat! Anda <b>DITERIMA</b> sebagai mahasiswa baru.
                                        </div>
                                        <span class="badge bg-success px-3 py-2 fs-6 rounded-pill">DITERIMA</span>

                                    @elseif($calonMahasiswa->status_pendaftaran == 'ditolak')
                                        <div class="text-danger fw-bold mb-2">
                                            ❌ Mohon maaf, Anda <b>DITOLAK</b>.
                                        </div>
                                        <span class="badge bg-danger px-3 py-2 fs-6 rounded-pill">DITOLAK</span>
                                    
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 fs-6 rounded-pill">
                                            {{ strtoupper($calonMahasiswa->status_pendaftaran) }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Data Lengkap (Grid Layout) --}}
                                <div class="bg-light p-3 rounded-3">
                                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Data Pendaftaran</h6>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Nama Lengkap</small>
                                            <span class="fw-bold text-dark">{{ $calonMahasiswa->nama_lengkap }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">Nomor Pendaftaran</small>
                                            <span class="fw-bold text-dark">{{ $calonMahasiswa->nomor_pendaftaran }}</span>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <small class="text-muted d-block">Program Studi</small>
                                            <span class="fw-bold text-primary">{{ $calonMahasiswa->prodi->nama ?? '-' }}</span>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <small class="text-muted d-block">Asal Sekolah</small>
                                            <span class="fw-bold text-dark">{{ $calonMahasiswa->asal_sekolah }}</span>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <small class="text-muted d-block">Gelombang</small>
                                            <span>{{ $calonMahasiswa->gelombang->nama_gelombang ?? '-' }}</span>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <small class="text-muted d-block">Tanggal Daftar</small>
                                            <span>{{ $calonMahasiswa->created_at->format('d F Y') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    {{-- 1. TOMBOL CETAK KARTU (Hanya jika DITERIMA) --}}
                                    @if($calonMahasiswa->status_pendaftaran == 'diterima')
                                        <a href="{{ route('pendaftar.kartu', $calonMahasiswa->id) }}" target="_blank" class="btn btn-primary fw-bold shadow-sm py-2">
                                            <i class="fas fa-print me-2"></i> CETAK KARTU PESERTA
                                        </a>
                                    @endif

                                    {{-- 2. TOMBOL UNDUH IJAZAH --}}
                                    @if($calonMahasiswa->ijazah)
                                        <a href="{{ asset('storage/' . $calonMahasiswa->ijazah) }}" target="_blank" class="btn btn-outline-primary fw-bold shadow-sm py-2">
                                            <i class="fas fa-file-alt me-2"></i> LIHAT / UNDUH IJAZAH
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            @else

                {{-- B. TAMPILAN JIKA BELUM MENDAFTAR (FORMULIR) --}}
                <div class="card rounded-4 border-0 shadow-sm">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-edit text-primary me-2"></i>Formulir Pendaftaran</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        {{-- !!! PENAMBAHAN UTAMA: ALERT ERROR VALIDASI !!! --}}
                        @if ($errors->any())
                            <div class="alert alert-danger shadow-sm border-0 mb-4" role="alert" style="background-color: #fef2f2; border-left: 5px solid #dc3545;">
                                <h5 class="alert-heading fw-bold text-danger mb-2"><i class="fas fa-exclamation-triangle me-2"></i> Terjadi Kesalahan!</h5>
                                <ul class="mb-0 ps-3 text-danger">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Alert Info --}}
                        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning-emphasis mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i> Anda belum mengisi formulir pendaftaran. Silakan lengkapi data di bawah ini.
                        </div>

                        <form method="POST" action="{{ route('pendaftar.daftar') }}" enctype="multipart/form-data">
                            @csrf

                            {{-- Data Diri --}}
                            <h6 class="text-primary fw-bold mb-3 small text-uppercase">Data Pribadi</h6>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="{{ auth()->user()->name }}" required>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">No. Handphone / WA</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="08..." value="{{ old('no_hp') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Asal Sekolah</label>
                                    <input type="text" name="asal_sekolah" class="form-control" placeholder="SMA/SMK..." value="{{ old('asal_sekolah') }}" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Data Akademik --}}
                            <h6 class="text-primary fw-bold mb-3 small text-uppercase">Pilihan Akademik</h6>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Pilih Program Studi</label>
                                    <select name="prodi_id" class="form-select" required>
                                        <option value="">-- Pilih Prodi --</option>
                                        @foreach($prodis as $p)
                                            <option value="{{ $p->id }}" {{ old('prodi_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Gelombang</label>
                                    <select name="gelombang_pmb_id" class="form-select" required>
                                        <option value="">-- Pilih Gelombang --</option>
                                        @foreach($gelombangs as $g)
                                            <option value="{{ $g->id }}" {{ old('gelombang_pmb_id') == $g->id ? 'selected' : '' }}>{{ $g->nama_gelombang }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jalur Seleksi</label>
                                <select name="jalur_seleksi" class="form-select" required>
                                    <option value="reguler" {{ old('jalur_seleksi') == 'reguler' ? 'selected' : '' }}>Reguler</option>
                                    <option value="prestasi" {{ old('jalur_seleksi') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                    <option value="beasiswa" {{ old('jalur_seleksi') == 'beasiswa' ? 'selected' : '' }}>Beasiswa</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nilai Rata-rata (Opsional)</label>
                                <input type="number" step="0.01" name="nilai_rata_rata" class="form-control" placeholder="Contoh: 85.5" value="{{ old('nilai_rata_rata') }}">
                            </div>

                            <hr class="my-4">

                            {{-- Upload Berkas --}}
                            <h6 class="text-primary fw-bold mb-3 small text-uppercase">Upload Berkas</h6>
                            <div class="mb-3">
                                <label class="form-label">Pas Foto <span class="text-danger">*</span></label>
                                <input type="file" name="foto" class="form-control" accept="image/*" required>
                                <div class="form-text">Format: JPG/PNG, Maks 2MB.</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Scan Ijazah / SKL</label>
                                <input type="file" name="ijazah" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">Format: PDF/JPG, Maks 2MB (Opsional)</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                                <i class="fas fa-paper-plane me-2"></i> KIRIM PENDAFTARAN
                            </button>
                        </form>
                    </div>
                </div>

            @endif

        </div>
    </div>
</div>

@endsection