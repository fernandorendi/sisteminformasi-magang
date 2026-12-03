<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Bidang extends Model
{
    protected $table = 'bidangs';

    protected $fillable = [
        'nama_bidang',
        'slug',
        'deskripsi',
        'tanggal_buka',
        'tanggal_tutup',
        'kuota',
        'jumlah_pendaftar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_buka' => 'date',
            'tanggal_tutup' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $bidang) {
            if (empty($bidang->slug)) {
                $bidang->slug = Str::slug($bidang->nama_bidang);
            }
        });
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }

    /** Seksi / subbagian yang berada di bawah bidang ini. */
    public function seksis()
    {
        return $this->hasMany(Seksi::class)->orderBy('id');
    }

    public function pembimbings()
    {
        return $this->hasMany(User::class, 'bidang_id')->where('role', 'pembimbing');
    }

    public function getSisaKuotaAttribute(): int
    {
        return max((int) $this->kuota - (int) $this->jumlah_pendaftar, 0);
    }

    public function isRegistrationOpen(?\Carbon\CarbonInterface $date = null): bool
    {
        $date ??= now();

        return $this->tanggal_buka !== null
            && $this->tanggal_tutup !== null
            && $date->toDateString() >= $this->tanggal_buka->toDateString()
            && $date->toDateString() <= $this->tanggal_tutup->toDateString();
    }

    public function getKuotaStatusAttribute(): string
    {
        if (! $this->isRegistrationOpen()) {
            return 'Pendaftaran Ditutup';
        }

        return $this->jumlah_pendaftar >= $this->kuota ? 'Kuota Penuh' : 'Tersedia';
    }

    public function isKuotaPenuh(): bool
    {
        return $this->jumlah_pendaftar >= $this->kuota;
    }

    public function isPendaftaranTersedia(): bool
    {
        return $this->isRegistrationOpen() && ! $this->isKuotaPenuh();
    }

    /**
     * Cek apakah mahasiswa masih punya pengajuan yang berjalan (belum selesai/ditolak)
     * di bidang ini, supaya tidak bisa daftar dobel selagi masih aktif magang.
     */
    public function hasActiveRegistrationForStudent(int $mahasiswaId): bool
    {
        return $this->pengajuans()
            ->where('mahasiswa_id', $mahasiswaId)
            ->whereIn('status', ['diajukan', 'diterima'])
            ->exists();
    }

    /**
     * Hitung jumlah mahasiswa yang SAAT INI sedang menempati slot kuota —
     * HANYA status 'diterima' yang dihitung.
     *
     * 'diajukan' & 'ditolak'  -> tidak pernah menempati slot
     * 'selesai'               -> sudah SELESAI magang, slot dibebaskan kembali
     */
    public function getActiveRegistrantCount(): int
    {
        return $this->pengajuans()
            ->where('status', 'diterima')
            ->count();
    }

    public function refreshPendaftarCount(): void
    {
        $this->updateQuietly([
            'jumlah_pendaftar' => $this->getActiveRegistrantCount(),
        ]);
    }
}