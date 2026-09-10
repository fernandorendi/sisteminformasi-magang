<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PengajuanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $pengajuans;

    public function __construct($pengajuans)
    {
        $this->pengajuans = $pengajuans;
    }

    public function collection(): Enumerable
    {
        return $this->pengajuans;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Mahasiswa',
            'NIM',
            'Kampus',
            'Program Studi',
            'Bidang',
            'Nama Perusahaan',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Status',
        ];
    }

    public function map($pengajuan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $pengajuan->mahasiswa->user->name ?? '-',
            $pengajuan->mahasiswa->nim ?? '-',
            $pengajuan->mahasiswa->kampus->nama_kampus ?? '-',
            $pengajuan->mahasiswa->prodi ?? '-',
            $pengajuan->bidang->nama_bidang ?? '-',
            $pengajuan->nama_perusahaan,
            \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d-m-Y'),
            \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d-m-Y'),
            ucfirst($pengajuan->status),
        ];
    }
}