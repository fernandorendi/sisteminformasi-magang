<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'user_id', 'kampus_id', 'nim', 'prodi', 'no_hp', 'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kampus()
    {
        return $this->belongsTo(Kampus::class);
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}