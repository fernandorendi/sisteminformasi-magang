<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'bidang_id',
        'nama_perusahaan',
        'alamat_perusahaan',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_khs',
        'file_surat_pengajuan',
        'status',
        'catatan_admin',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }

    public function laporanMagang()
    {
    return $this->hasOne(LaporanMagang::class);
    }
}