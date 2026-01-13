<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Calon Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        p {
            text-align: center;
            margin-top: 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>LAPORAN DATA CALON MAHASISWA</h2>
<p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No Pendaftaran</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Prodi</th>
            <th>Gelombang</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->nomor_pendaftaran }}</td>
            <td>{{ $item->nama_lengkap }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->prodi->nama ?? '-' }}</td>
            <td>{{ $item->gelombang->nama_gelombang ?? '-' }}</td>
            <td>{{ ucfirst($item->status_pendaftaran) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
