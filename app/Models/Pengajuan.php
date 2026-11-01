<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'bidang_id',
        'kelompok_id',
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

    public function kelompok()
    {
        return $this->belongsTo(Kelompok::class);
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }

    public function laporanMagang()
    {
        return $this->hasOne(LaporanMagang::class);
    }

    public function isKelompok(): bool
    {
        return $this->kelompok_id !== null;
    }

    /** True jika pengajuan ini milik ketua kelompoknya. */
    public function isKetua(): bool
    {
        return $this->kelompok !== null && $this->kelompok->ketua_id === $this->mahasiswa_id;
    }
}