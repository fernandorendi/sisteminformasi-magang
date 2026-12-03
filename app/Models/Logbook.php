<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_REVISI = 'revisi';

    protected $fillable = [
        'pengajuan_id', 'bidang_id', 'seksi_id', 'tanggal', 'kegiatan', 'file_bukti',
        'status', 'catatan_pembimbing', 'diverifikasi_oleh', 'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    /** Bidang tempat kegiatan ini dilakukan. */
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    /** Seksi / subbagian tempat kegiatan ini dilakukan. */
    public function seksi()
    {
        return $this->belongsTo(Seksi::class);
    }

    /** Pembimbing yang memverifikasi logbook ini. */
    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /** ID bidang kegiatan; jika belum diisi, memakai bidang pada pengajuan. */
    public function bidangEfektifId(): ?int
    {
        return $this->bidang_id ?? $this->pengajuan?->bidang_id;
    }

    /** Nama bidang kegiatan; jika belum diisi, memakai bidang pada pengajuan. */
    public function namaBidang(): string
    {
        return $this->bidang?->nama_bidang
            ?? $this->pengajuan?->bidang?->nama_bidang
            ?? '-';
    }

    /** Nama seksi / subbagian kegiatan (null jika belum diisi). */
    public function namaSeksi(): ?string
    {
        return $this->seksi?->nama_seksi;
    }

    public function isMenunggu(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function isDisetujui(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function isRevisi(): bool
    {
        return $this->status === self::STATUS_REVISI;
    }

    /** Logbook yang sudah disetujui tidak boleh diubah/dihapus mahasiswa. */
    public function isTerkunci(): bool
    {
        return $this->isDisetujui();
    }

    /** True jika bukti kegiatan berupa gambar (JPG/PNG), bukan dokumen PDF. */
    public function isBuktiGambar(): bool
    {
        return $this->file_bukti
            && in_array(strtolower(pathinfo($this->file_bukti, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true);
    }
}