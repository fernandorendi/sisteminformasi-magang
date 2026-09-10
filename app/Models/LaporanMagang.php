<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanMagang extends Model
{
    protected $fillable = [
        'pengajuan_id',
        'mahasiswa_id',
        'judul',
        'ringkasan_kegiatan',
        'file_laporan',
        'status',
        'catatan_admin',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}