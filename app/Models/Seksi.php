<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seksi extends Model
{
    protected $table = 'seksis';

    protected $fillable = ['bidang_id', 'nama_seksi'];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }
}