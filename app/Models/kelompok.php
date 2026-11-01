<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    protected $table = 'kelompoks';

    protected $fillable = ['nama_kelompok', 'ketua_id'];

    public function ketua()
    {
        return $this->belongsTo(Mahasiswa::class, 'ketua_id');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}