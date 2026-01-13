<!DOCTYPE html>
<html>
<head>
    <title>Kartu Pendaftaran PMB</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .kartu {
            width: 100%;
            border: 2px solid #333;
            padding: 20px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 { margin: 0; }
        .header h3 { margin: 5px 0 0; font-weight: normal; }
        
        .content {
            width: 100%;
            overflow: hidden; /* Clearfix */
        }
        
        /* Layout Foto & Tabel untuk PDF (Table-based layout lebih aman di dompdf) */
        .layout-table { width: 100%; }
        .col-foto { width: 140px; vertical-align: top; padding-right: 20px; }
        .col-data { vertical-align: top; }

        .foto-box {
            width: 3cm;
            height: 4cm;
            border: 1px solid #999;
            object-fit: cover;
        }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table td { padding: 6px 0; vertical-align: top; }
        .label { width: 140px; font-weight: bold; }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .ttd-area {
            margin-top: 50px;
            border-top: 1px solid #333;
            display: inline-block;
            width: 200px;
            text-align: center;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="kartu">
        <div class="header">
            <h2>KARTU TANDA PESERTA PMB</h2>
            {{-- Ensure $calon is passed from controller --}}
            <h3>TAHUN AKADEMIK {{ $calon->tahun_daftar }}/{{ $calon->tahun_daftar + 1 }}</h3>
        </div>

        <table class="layout-table">
            <tr>
                {{-- KOLOM FOTO --}}
                <td class="col-foto">
                    @if($calon->foto)
                        {{-- public_path wajib untuk dompdf --}}
                        <img src="{{ public_path('storage/'.$calon->foto) }}" class="foto-box">
                    @else
                        <div class="foto-box" style="display:flex;align-items:center;justify-content:center;background:#eee;">
                            No Photo
                        </div>
                    @endif
                </td>

                {{-- KOLOM DATA --}}
                <td class="col-data">
                    <table class="data-table">
                        <tr>
                            <td class="label">No. Pendaftaran</td>
                            <td>: <strong>{{ $calon->nomor_pendaftaran }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">Nama Lengkap</td>
                            <td>: {{ $calon->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <td class="label">Asal Sekolah</td>
                            <td>: {{ $calon->asal_sekolah }}</td>
                        </tr>
                        <tr>
                            <td class="label">Email</td>
                            <td>: {{ $calon->email }}</td>
                        </tr>
                        <tr>
                            <td class="label">No. Handphone</td>
                            <td>: {{ $calon->no_hp }}</td>
                        </tr>
                        <tr>
                            <td class="label">Program Studi</td>
                            <td>: {{ $calon->prodi->nama }}</td>
                        </tr>
                        <tr>
                            <td class="label">Gelombang</td>
                            <td>: {{ $calon->gelombang->nama_gelombang }}</td>
                        </tr>
                        <tr>
                            <td class="label">Status</td>
                            <td>: <span style="background:green;color:white;padding:2px 6px;border-radius:3px;font-size:12px">DITERIMA</span></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="footer">
            <p>Dicetak pada: {{ date('d F Y') }}</p>
            <br>
            <div class="ttd-area">
                Panitia PMB
            </div>
        </div>
    </div>

</body>
</html>