<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\Seksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LogbookController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        $logbooks = Logbook::with('bidang', 'seksi', 'pengajuan.bidang')
            ->whereHas('pengajuan', function ($q) use ($mahasiswa) {
                $q->where('mahasiswa_id', $mahasiswa->id);
            })->latest('tanggal')->get();

        return view('mahasiswa.logbook.index', compact('logbooks'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        // Hanya pengajuan yang sudah diterima, sudah registrasi, dan disetujui pembimbing
        // (sama dengan aturan Pengajuan::bolehLogbook() yang dicek saat simpan).
        // Relasi bidang.seksis dimuat agar pilihan seksi mengikuti bidang pengajuan.
        $pengajuans = $mahasiswa->pengajuans()
            ->with('bidang.seksis', 'pembimbing')
            ->where('status', 'diterima')
            ->whereNotNull('registrasi_at')
            ->whereNotNull('pembimbing_id')
            ->where('persetujuan_pembimbing', 'disetujui')
            ->get();

        return view('mahasiswa.logbook.create', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengajuan_id' => 'required|exists:pengajuans,id',
            'seksi_id' => 'required|exists:seksis,id',
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'seksi_id.required' => 'Pilih seksi / subbagian tempat kegiatan.',
            'seksi_id.exists' => 'Seksi yang dipilih tidak valid.',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuan = $mahasiswa->pengajuans()->where('id', $validated['pengajuan_id'])->first();

        if (!$pengajuan) {
            abort(403, 'Akses ditolak.');
        }

        $seksi = Seksi::findOrFail($validated['seksi_id']);

        // Seksi harus berada di bawah bidang yang diajukan mahasiswa
        if ((int) $seksi->bidang_id !== (int) $pengajuan->bidang_id) {
            return back()->withInput()
                ->withErrors(['seksi_id' => 'Seksi yang dipilih harus sesuai dengan bidang pengajuan Anda.']);
        }

        if (!$pengajuan->bolehLogbook()) {
            return back()->withInput()
                ->with('error', 'Logbook baru dapat diisi setelah pengajuan diterima, Anda sudah registrasi, dan pembimbing menyetujui Anda.');
        }

        // Bidang mengikuti bidang pengajuan (lewat seksi yang dipilih)
        $validated['bidang_id'] = $seksi->bidang_id;

        if ($request->hasFile('file_bukti')) {
            $validated['file_bukti'] = $request->file('file_bukti')->store('dokumen/logbook', 'public');
        }

        Logbook::create($validated);

        return redirect()->route('mahasiswa.logbook.index')->with('success', 'Logbook tanggal ' . Carbon::parse($validated['tanggal'])->translatedFormat('d F Y') . ' berhasil ditambahkan.');
    }

    public function edit(Logbook $logbook)
    {
        $this->authorizeOwner($logbook);

        // Seksi pada form edit mengikuti bidang pada pengajuan logbook ini
        $logbook->load('pengajuan.bidang.seksis');

        return view('mahasiswa.logbook.edit', compact('logbook'));
    }

    public function update(Request $request, Logbook $logbook)
    {
        $this->authorizeOwner($logbook);

        $validated = $request->validate([
            'seksi_id' => 'required|exists:seksis,id',
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
        ], [
            'seksi_id.required' => 'Pilih seksi / subbagian tempat kegiatan.',
            'seksi_id.exists' => 'Seksi yang dipilih tidak valid.',
        ]);

        $seksi = Seksi::findOrFail($validated['seksi_id']);

        // Seksi harus berada di bawah bidang yang diajukan mahasiswa
        if ((int) $seksi->bidang_id !== (int) $logbook->pengajuan->bidang_id) {
            return back()->withInput()
                ->withErrors(['seksi_id' => 'Seksi yang dipilih harus sesuai dengan bidang pengajuan Anda.']);
        }

        // Bidang mengikuti bidang pengajuan (lewat seksi yang dipilih)
        $validated['bidang_id'] = $seksi->bidang_id;

        $logbook->update($validated);

        return redirect()->route('mahasiswa.logbook.index')->with('success', 'Logbook berhasil diperbarui.');
    }

    public function destroy(Logbook $logbook)
    {
        $this->authorizeOwner($logbook);

        $tanggalLogbook = Carbon::parse($logbook->tanggal)->translatedFormat('d F Y');
        $logbook->delete();

        return redirect()->route('mahasiswa.logbook.index')
            ->with('success', 'Logbook tanggal ' . $tanggalLogbook . ' berhasil dihapus.');
    }

    /**
     * Rekap logbook mahasiswa (PDF, format lembar logbook mingguan, lengkap dengan foto dokumentasi).
     * ?mode=lihat -> ditampilkan di browser (pratinjau); tanpa mode -> diunduh.
     */
    public function rekapPdf(Request $request)
    {
        $lihat = $request->query('mode') === 'lihat';
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return $lihat
                ? $this->pesanPratinjau('Lengkapi profil terlebih dahulu.')
                : redirect()->route('mahasiswa.profil.edit')->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        $validator = Validator::make($request->all(), [
            'bidang_id' => ['nullable', 'integer'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', Rule::in([
                Logbook::STATUS_MENUNGGU,
                Logbook::STATUS_DISETUJUI,
                Logbook::STATUS_REVISI,
            ])],
        ], [
            'sampai.after_or_equal' => 'Tanggal "sampai" tidak boleh sebelum tanggal "dari".',
        ]);

        if ($validator->fails()) {
            return $lihat
                ? $this->pesanPratinjau($validator->errors()->first())
                : back()->withErrors($validator)->withInput();
        }

        // whereHas membatasi ke pengajuan milik mahasiswa yang login
        $logbooks = Logbook::with('bidang', 'seksi', 'pengajuan.bidang', 'pengajuan.pembimbing', 'verifikator')
            ->whereHas('pengajuan', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
            ->when($request->filled('bidang_id'), function ($q) use ($request) {
                $id = (int) $request->bidang_id;

                // Bidang pada logbook; jika kosong, memakai bidang pada pengajuan
                $q->where(function ($w) use ($id) {
                    $w->where('bidang_id', $id)
                        ->orWhere(fn ($x) => $x->whereNull('bidang_id')
                            ->whereHas('pengajuan', fn ($p) => $p->where('bidang_id', $id)));
                });
            })
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        if ($logbooks->isEmpty()) {
            $pesan = 'Tidak ada logbook pada bidang / rentang tanggal / status yang dipilih.';

            return $lihat ? $this->pesanPratinjau($pesan) : back()->with('error', $pesan);
        }

        // Memproses banyak foto butuh memori & waktu lebih
        @ini_set('memory_limit', '512M');
        @set_time_limit(180);

        $mahasiswa->load('user', 'kampus');

        $pdf = Pdf::loadView('mahasiswa.logbook.rekap-pdf', [
            'mahasiswa' => $mahasiswa,
            'halaman' => $this->susunHalaman($logbooks),
        ])->setPaper('a4', 'portrait');

        $nama = 'rekap-logbook-' . Str::slug((string) $mahasiswa->nim) . '-' . now()->format('Ymd_His') . '.pdf';

        return $lihat ? $pdf->stream($nama) : $pdf->download($nama);
    }

    /**
     * Kelompokkan logbook per pengajuan + bidang, lalu per minggu.
     * Minggu ke-1 dihitung dari tanggal mulai magang. Satu minggu pada satu bidang = satu halaman PDF.
     */
    private function susunHalaman($logbooks): array
    {
        $halaman = [];

        foreach ($logbooks->groupBy(fn (Logbook $l) => $l->pengajuan_id . '-' . $l->bidangEfektifId()) as $daftar) {
            $contoh = $daftar->first();
            $pengajuan = $contoh->pengajuan;
            $namaBidang = $contoh->namaBidang();

            $awal = Carbon::parse($pengajuan->tanggal_mulai ?? $daftar->min('tanggal'))->startOfDay();
            $batasAkhir = $pengajuan->tanggal_selesai
                ? Carbon::parse($pengajuan->tanggal_selesai)->startOfDay()
                : null;

            $perMinggu = $daftar->groupBy(function (Logbook $logbook) use ($awal) {
                $selisih = (int) $awal->diffInDays(Carbon::parse($logbook->tanggal)->startOfDay(), false);

                return intdiv(max($selisih, 0), 7) + 1;
            })->sortKeys();

            foreach ($perMinggu as $nomor => $isi) {
                $mulai = $awal->copy()->addDays(($nomor - 1) * 7);
                $selesai = $mulai->copy()->addDays(6);

                if ($batasAkhir && $batasAkhir->gte($mulai) && $selesai->gt($batasAkhir)) {
                    $selesai = $batasAkhir->copy();
                }

                $halaman[] = [
                    'pengajuan' => $pengajuan,
                    'bidang' => $namaBidang,
                    'nomor' => $nomor,
                    'mulai' => $mulai,
                    'selesai' => $selesai,
                    'entri' => $isi->sortBy('tanggal')->values()->map(fn (Logbook $logbook) => [
                        'logbook' => $logbook,
                        'gambar' => $logbook->isBuktiGambar() ? $this->siapkanGambar($logbook->file_bukti) : null,
                    ])->all(),
                ];
            }
        }

        // Urutkan menurut waktu agar perpindahan bidang terbaca berurutan
        usort($halaman, fn ($a, $b) => [$a['mulai'], $a['bidang']] <=> [$b['mulai'], $b['bidang']]);

        return $halaman;
    }

    /**
     * Ubah gambar bukti menjadi data URI kecil agar PDF tidak terlalu besar.
     *
     * @return array{uri: string, tampil_w: int, tampil_h: int}|null
     */
    private function siapkanGambar(?string $path): ?array
    {
        if (!$path || !Storage::disk('public')->exists($path)) {
            return null;
        }

        if (!function_exists('imagecreatefromstring')) {
            return null; // ekstensi GD belum aktif
        }

        try {
            $isi = Storage::disk('public')->get($path);
            $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            $gambar = @imagecreatefromstring($isi);
            if (!$gambar) {
                return null;
            }

            // Perkecil: sisi terpanjang maksimal 450 px (di PDF hanya tampil kecil)
            $lebar = imagesx($gambar);
            $tinggi = imagesy($gambar);
            $sisiMaks = 450;

            if (max($lebar, $tinggi) > $sisiMaks) {
                $lebarBaru = (int) round($lebar * $sisiMaks / max($lebar, $tinggi));
                $kecil = imagescale($gambar, max($lebarBaru, 1));
                if ($kecil) {
                    $gambar = $kecil;
                }
            }

            // Foto dari HP: luruskan sesuai orientasi EXIF
            if (in_array($ekstensi, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
                $stream = fopen('php://memory', 'r+');
                fwrite($stream, $isi);
                rewind($stream);
                $exif = @exif_read_data($stream);
                fclose($stream);

                $sudut = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
                if ($sudut !== 0) {
                    $putar = imagerotate($gambar, $sudut, 0);
                    if ($putar) {
                        $gambar = $putar;
                    }
                }
            }

            $lebar = imagesx($gambar);
            $tinggi = imagesy($gambar);

            // Latar putih (untuk PNG transparan), lalu simpan sebagai JPEG
            $kanvas = imagecreatetruecolor($lebar, $tinggi);
            imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
            imagecopy($kanvas, $gambar, 0, 0, 0, 0, $lebar, $tinggi);

            ob_start();
            imagejpeg($kanvas, null, 78);
            $jpeg = ob_get_clean();

            // Ukuran tampil di kolom Dokumentasi (maks 130 x 100 px, proporsional)
            $skala = min(1, 130 / $lebar, 100 / $tinggi);

            return [
                'uri' => 'data:image/jpeg;base64,' . base64_encode($jpeg),
                'tampil_w' => max((int) round($lebar * $skala), 1),
                'tampil_h' => max((int) round($tinggi * $skala), 1),
            ];
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /** Halaman pesan sederhana yang tampil di jendela pratinjau saat PDF tidak bisa dibuat. */
    private function pesanPratinjau(string $pesan)
    {
        $html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pratinjau</title></head>'
            . '<body style="font-family: Arial, sans-serif; color: #374151; margin: 0; padding: 48px 24px;">'
            . '<p style="max-width: 420px; margin: 0 auto; text-align: center; line-height: 1.6;">'
            . e($pesan) . '</p></body></html>';

        return response($html);
    }

    private function authorizeOwner(Logbook $logbook): void
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || $logbook->pengajuan->mahasiswa_id !== $mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }
    }
}