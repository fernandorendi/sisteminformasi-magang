<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $fillable = [
        'pengajuan_id', 'tanggal', 'kegiatan', 'file_bukti',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}