<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PengajuanPublik extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIPROSES,
        self::STATUS_DITERIMA,
        self::STATUS_DITOLAK,
    ];

    public const TIPE_INDIVIDU = 'individu';
    public const TIPE_KELOMPOK = 'kelompok';
    public const MAKS_ANGGOTA = 5; // di luar ketua

    protected $fillable = [
        'kode', 'tipe', 'anggota', 'nim', 'nama', 'kampus_id', 'universitas', 'bidang_id',
        'tanggal_mulai', 'tanggal_selesai',
        'file_khs', 'file_surat_pengajuan', 'status', 'catatan_admin', 'status_diubah_at',
    ];

    protected function casts(): array
    {
        return [
            'status_diubah_at' => 'datetime',
            'anggota' => 'array',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function isKelompok(): bool
    {
        return $this->tipe === self::TIPE_KELOMPOK;
    }

    /** Jumlah orang dalam pengajuan (ketua + anggota). */
    public function jumlahOrang(): int
    {
        return 1 + count($this->anggota ?? []);
    }

    public function labelTipe(): string
    {
        return $this->isKelompok() ? 'Kelompok (' . $this->jumlahOrang() . ' orang)' : 'Individu';
    }

    /** Pengajuan mahasiswa yang dibuat otomatis dari pengajuan landing ini. */
    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'pengajuan_publik_id');
    }

    /** Ketua + seluruh anggota: [['nim','nama','file_khs','ketua'], ...] */
    public function semuaPeserta(): array
    {
        $peserta = [[
            'nim' => $this->nim,
            'nama' => $this->nama,
            'file_khs' => $this->file_khs,
            'ketua' => true,
        ]];

        foreach ($this->anggota ?? [] as $a) {
            $peserta[] = [
                'nim' => $a['nim'],
                'nama' => $a['nama'],
                'file_khs' => $a['file_khs'] ?? null,
                'ketua' => false,
            ];
        }

        return $peserta;
    }

    public function labelPeriode(): string
    {
        if (! $this->tanggal_mulai || ! $this->tanggal_selesai) {
            return '-';
        }

        return $this->tanggal_mulai->translatedFormat('d F Y') . ' s/d ' . $this->tanggal_selesai->translatedFormat('d F Y');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function kampus()
    {
        return $this->belongsTo(Kampus::class);
    }

    /** Buat kode unik, contoh: MGG-7K3QX9PA */
    public static function buatKode(): string
    {
        do {
            $kode = 'MGG-' . strtoupper(Str::random(8));
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function labelStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DIPROSES => 'Sedang Diproses',
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_DITOLAK => 'Ditolak',
            default => 'Menunggu Verifikasi',
        };
    }

    /** Kelas badge sesuai CSS yang sudah ada di app.css. */
    public function badgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DIPROSES => 'badge-blue',
            self::STATUS_DITERIMA => 'badge-green',
            self::STATUS_DITOLAK => 'badge-red',
            default => 'badge-yellow',
        };
    }

    public function keteranganStatus(): string
    {
        return match ($this->status) {
            self::STATUS_DIPROSES => 'Berkas Anda sedang diperiksa oleh admin.',
            self::STATUS_DITERIMA => 'Selamat! Pengajuan magang Anda diterima. Silakan hubungi admin / cek email untuk langkah selanjutnya.',
            self::STATUS_DITOLAK => 'Mohon maaf, pengajuan Anda belum dapat diterima. Lihat catatan admin di bawah.',
            default => 'Pengajuan Anda sudah kami terima dan menunggu verifikasi admin.',
        };
    }

    /** Langkah progres untuk landing: selesai | berjalan | menunggu | gagal */
    public function langkah(): array
    {
        $s = $this->status;

        return [
            ['judul' => 'Terkirim', 'status' => 'selesai'],
            ['judul' => 'Diverifikasi', 'status' => match ($s) {
                self::STATUS_MENUNGGU => 'berjalan',
                self::STATUS_DIPROSES => 'berjalan',
                default => 'selesai',
            }],
            ['judul' => $s === self::STATUS_DITOLAK ? 'Ditolak' : 'Diterima', 'status' => match ($s) {
                self::STATUS_DITERIMA => 'selesai',
                self::STATUS_DITOLAK => 'gagal',
                default => 'menunggu',
            }],
        ];
    }
}