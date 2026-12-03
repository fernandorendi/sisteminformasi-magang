<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    public const PEMBIMBING_MENUNGGU = 'menunggu';
    public const PEMBIMBING_DISETUJUI = 'disetujui';
    public const PEMBIMBING_DITOLAK = 'ditolak';

    protected $fillable = [
        'mahasiswa_id',
        'bidang_id',
        'pembimbing_id',
        'kelompok_id',
        'pengajuan_publik_id',
        'alamat_perusahaan',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_khs',
        'file_surat_pengajuan',
        'status',
        'catatan_admin',
        'registrasi_at',
        'persetujuan_pembimbing',
        'catatan_pembimbing',
        'persetujuan_pada',
    ];

    protected function casts(): array
    {
        return [
            'registrasi_at' => 'datetime',
            'persetujuan_pada' => 'datetime',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    /** Pembimbing yang ditunjuk admin sebagai pendamping mahasiswa ini. */
    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    /** Pengajuan landing page yang menjadi asal data ini (bila ada). */
    public function pengajuanPublik()
    {
        return $this->belongsTo(PengajuanPublik::class, 'pengajuan_publik_id');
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

    // ------------------------------------------------------------------
    // Alur: pendaftaran -> verifikasi admin -> registrasi -> pembimbing
    // ------------------------------------------------------------------

    public function sudahRegistrasi(): bool
    {
        return $this->registrasi_at !== null;
    }

    /** Diterima admin tetapi mahasiswa belum registrasi. */
    public function perluRegistrasi(): bool
    {
        return $this->status === 'diterima' && ! $this->sudahRegistrasi();
    }

    public function pembimbingMenyetujui(): bool
    {
        return $this->pembimbing_id !== null
            && $this->persetujuan_pembimbing === self::PEMBIMBING_DISETUJUI;
    }

    /** Logbook hanya boleh diisi setelah diterima, registrasi, dan disetujui pembimbing. */
    public function bolehLogbook(): bool
    {
        return $this->status === 'diterima'
            && $this->sudahRegistrasi()
            && $this->pembimbingMenyetujui();
    }

    /** Ringkasan tahap saat ini (label, warna badge, keterangan) untuk ditampilkan ke mahasiswa. */
    public function tahapAlur(): array
    {
        if ($this->status === 'ditolak') {
            return ['Pendaftaran Ditolak', 'badge-red', 'Pendaftaran Anda ditolak admin. Lihat catatan admin.'];
        }

        if ($this->status === 'diajukan') {
            return ['Menunggu Verifikasi', 'badge-yellow', 'Pendaftaran Anda sedang diperiksa admin.'];
        }

        if ($this->status === 'selesai') {
            return ['Selesai', 'badge-gray', 'Magang Anda telah selesai.'];
        }

        // status = diterima
        if (! $this->sudahRegistrasi()) {
            return ['Perlu Registrasi', 'badge-blue', 'Pendaftaran diterima. Silakan lakukan registrasi untuk melanjutkan.'];
        }

        if ($this->persetujuan_pembimbing === self::PEMBIMBING_DITOLAK) {
            return ['Pembimbing Menolak', 'badge-red', 'Pembimbing tidak dapat membimbing Anda. Admin akan menunjuk pembimbing lain.'];
        }

        if ($this->pembimbing_id === null) {
            return ['Menunggu Pembimbing', 'badge-yellow', 'Registrasi selesai. Admin sedang menentukan pembimbing Anda.'];
        }

        if ($this->persetujuan_pembimbing === self::PEMBIMBING_DISETUJUI) {
            return ['Magang Aktif', 'badge-green', 'Pembimbing telah menyetujui. Anda sudah dapat mengisi logbook.'];
        }

        return ['Menunggu Persetujuan Pembimbing', 'badge-yellow', 'Pembimbing sedang meninjau permintaan bimbingan Anda.'];
    }

    /** Daftar langkah alur beserta statusnya: selesai | berjalan | menunggu | gagal. */
    public function langkahAlur(): array
    {
        $diterima = in_array($this->status, ['diterima', 'selesai'], true);
        $ditolakAdmin = $this->status === 'ditolak';
        $registrasi = $this->sudahRegistrasi();
        $disetujui = $this->pembimbingMenyetujui();
        $ditolakPembimbing = $this->persetujuan_pembimbing === self::PEMBIMBING_DITOLAK;

        return [
            ['judul' => 'Pendaftaran', 'status' => 'selesai'],
            ['judul' => 'Verifikasi Admin', 'status' => $ditolakAdmin ? 'gagal' : ($diterima ? 'selesai' : 'berjalan')],
            ['judul' => 'Registrasi', 'status' => $registrasi ? 'selesai' : ($diterima ? 'berjalan' : 'menunggu')],
            ['judul' => 'Persetujuan Pembimbing', 'status' => $disetujui ? 'selesai' : ($ditolakPembimbing ? 'gagal' : ($registrasi ? 'berjalan' : 'menunggu'))],
            ['judul' => 'Magang Berjalan', 'status' => $this->status === 'selesai' ? 'selesai' : ($this->bolehLogbook() ? 'berjalan' : 'menunggu')],
        ];
    }
}