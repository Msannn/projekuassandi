<?php

namespace App\Exports;

use App\Models\CalonMahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CalonMahasiswaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return CalonMahasiswa::with(['prodi', 'gelombang'])
            ->get()
            ->map(function ($item) {
                return [
                    'Nomor Pendaftaran' => $item->nomor_pendaftaran,
                    'Nama Lengkap'      => $item->nama_lengkap,
                    'Email'             => $item->email,
                    'No HP'             => $item->no_hp,
                    'Asal Sekolah'      => $item->asal_sekolah,
                    'Prodi'             => $item->prodi->nama ?? '-',
                    'Gelombang'         => $item->gelombang->nama_gelombang ?? '-',
                    'Tahun Daftar'      => $item->tahun_daftar,
                    'Status'            => $item->status_pendaftaran,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nomor Pendaftaran',
            'Nama Lengkap',
            'Email',
            'No HP',
            'Asal Sekolah',
            'Prodi',
            'Gelombang',
            'Tahun Daftar',
            'Status',
        ];
    }
}
