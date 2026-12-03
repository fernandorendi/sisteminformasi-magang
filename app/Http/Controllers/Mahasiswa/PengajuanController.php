<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kelompok;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Services\SinkronPengajuanPublik;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengajuanController extends Controller
{
    /** Jumlah anggota selain ketua (total kelompok maksimal 5 orang). */
    private const MAKS_ANGGOTA = 4;

    public function index(SinkronPengajuanPublik $sinkron)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        // Ambil pengajuan landing page yang sudah diterima (dicocokkan lewat NIM).
        $sinkron->untukMahasiswa($mahasiswa);

        $pengajuans = $mahasiswa->pengajuans()->with('kelompok')->latest()->get();
        return view('mahasiswa.pengajuan.index', compact('pengajuans'));
    }

    public function create(SinkronPengajuanPublik $sinkron)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        $sinkron->untukMahasiswa($mahasiswa);

        // Sudah mengajukan lewat beranda dan diterima: tidak perlu mengisi pengajuan lagi.
        if ($this->sudahDiterimaDariLanding($mahasiswa)) {
            return redirect()->route('mahasiswa.pengajuan.index')
                ->with('info', 'Pengajuan magang Anda dari beranda sudah diterima, tidak perlu mengajukan lagi.');
        }

        $pending = session('pending_application', []);
        $bidang = Bidang::orderBy('nama_bidang')->get();
        $bidang->each(function (Bidang $item): void {
            $item->jumlah_pendaftar = $item->getActiveRegistrantCount();
        });

        $maksAnggota = self::MAKS_ANGGOTA;

        return view('mahasiswa.pengajuan.create', compact('bidang', 'pending', 'maksAnggota'));
    }

    /**
     * AJAX: cari mahasiswa berdasarkan NIM untuk anggota kelompok.
     * Hanya mahasiswa dari kampus yang sama dengan ketua yang boleh ditambahkan.
     */
    public function cekAnggota(Request $request)
    {
        $ketua = Auth::user()->mahasiswa;
        $nim = trim((string) $request->query('nim'));

        if ($nim === '') {
            return response()->json(['found' => false, 'message' => 'NIM belum diisi.']);
        }

        if (!$ketua || !$ketua->kampus_id) {
            return response()->json([
                'found' => false,
                'message' => 'Kampus Anda belum diisi. Lengkapi profil terlebih dahulu.',
            ]);
        }

        if ($nim === $ketua->nim) {
            return response()->json([
                'found' => false,
                'message' => 'NIM Anda sendiri tidak perlu dimasukkan sebagai anggota.',
            ]);
        }

        $anggota = Mahasiswa::with(['user', 'kampus'])->where('nim', $nim)->first();

        if (!$anggota) {
            return response()->json([
                'found' => false,
                'message' => 'NIM tidak ditemukan. Anggota harus sudah punya akun SIMM dan melengkapi profil.',
            ]);
        }

        if ((int) $anggota->kampus_id !== (int) $ketua->kampus_id) {
            return response()->json([
                'found' => false,
                'message' => 'Anggota berasal dari kampus berbeda'
                    . ($anggota->kampus ? ' (' . $anggota->kampus->nama_kampus . ')' : '')
                    . '. Anggota kelompok harus satu kampus dengan ketua.',
            ]);
        }

        return response()->json([
            'found' => true,
            'nama' => $anggota->user->name ?? '-',
            'kampus' => $anggota->kampus->nama_kampus ?? '-',
        ]);
    }

    public function store(Request $request, TelegramService $telegram)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        // Rapikan input NIM anggota (hapus spasi & baris kosong)
        if ($request->has('anggota_nim')) {
            $request->merge([
                'anggota_nim' => array_values(array_filter(array_map('trim', (array) $request->input('anggota_nim')))),
            ]);
        }

        $validated = $request->validate([
            'tipe' => 'required|in:individu,kelompok',
            'anggota_nim' => 'required_if:tipe,kelompok|nullable|array|min:1|max:' . self::MAKS_ANGGOTA,
            'anggota_nim.*' => 'required|string|max:50|distinct',
            'bidang_id' => 'required|exists:bidangs,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'file_khs' => 'required|file|mimes:pdf|max:2048',
            'file_surat_pengajuan' => 'required|file|mimes:pdf|max:2048',
        ], [
            'anggota_nim.required_if' => 'Tambahkan minimal 1 anggota kelompok.',
            'anggota_nim.max' => 'Anggota kelompok maksimal ' . self::MAKS_ANGGOTA . ' orang selain ketua.',
            'anggota_nim.*.distinct' => 'NIM anggota tidak boleh ada yang sama.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        $isKelompok = $validated['tipe'] === 'kelompok';
        $nims = $isKelompok ? array_values($validated['anggota_nim'] ?? []) : [];

        $hasil = DB::transaction(function () use ($validated, $request, $mahasiswa, $isKelompok, $nims) {
            $bidang = Bidang::whereKey($validated['bidang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $bidang->isRegistrationOpen()) {
                throw ValidationException::withMessages([
                    'bidang_id' => 'Periode pendaftaran bidang ini sedang ditutup.',
                ]);
            }

            if ($bidang->hasActiveRegistrationForStudent((int) $mahasiswa->id)) {
                throw ValidationException::withMessages([
                    'bidang_id' => 'Anda sudah memiliki pengajuan magang pada bidang tersebut.',
                ]);
            }

            // ---- Validasi anggota kelompok ----
            $anggota = collect();

            if ($isKelompok) {
                if (in_array($mahasiswa->nim, $nims, true)) {
                    throw ValidationException::withMessages([
                        'anggota_nim' => 'NIM Anda sendiri tidak perlu dimasukkan sebagai anggota.',
                    ]);
                }

                $anggota = Mahasiswa::with('user')->whereIn('nim', $nims)->get();

                $tidakDitemukan = array_diff($nims, $anggota->pluck('nim')->all());
                if (!empty($tidakDitemukan)) {
                    throw ValidationException::withMessages([
                        'anggota_nim' => 'NIM berikut belum terdaftar di SIMM: ' . implode(', ', $tidakDitemukan)
                            . '. Minta anggota mendaftar dan melengkapi profil terlebih dahulu.',
                    ]);
                }

                if (!$mahasiswa->kampus_id) {
                    throw ValidationException::withMessages([
                        'anggota_nim' => 'Kampus Anda belum diisi. Lengkapi profil terlebih dahulu.',
                    ]);
                }

                foreach ($anggota as $anggotaMhs) {
                    // Anggota wajib satu kampus dengan ketua
                    if ((int) $anggotaMhs->kampus_id !== (int) $mahasiswa->kampus_id) {
                        throw ValidationException::withMessages([
                            'anggota_nim' => ($anggotaMhs->user->name ?? $anggotaMhs->nim)
                                . ' berasal dari kampus berbeda. Anggota harus satu kampus dengan ketua.',
                        ]);
                    }

                    if ($bidang->hasActiveRegistrationForStudent((int) $anggotaMhs->id)) {
                        throw ValidationException::withMessages([
                            'anggota_nim' => ($anggotaMhs->user->name ?? $anggotaMhs->nim)
                                . ' sudah memiliki pengajuan magang aktif pada bidang ini.',
                        ]);
                    }
                }
            }

            // ---- Cek kuota: setiap orang menempati 1 slot ----
            $jumlahPeserta = 1 + $anggota->count();

            $terpakai = $bidang->pengajuans()
                ->whereIn('status', ['diajukan', 'diterima'])
                ->where('tanggal_mulai', '<=', $validated['tanggal_selesai'])
                ->where('tanggal_selesai', '>=', $validated['tanggal_mulai'])
                ->count();

            if ($terpakai + $jumlahPeserta > $bidang->kuota) {
                $sisa = max($bidang->kuota - $terpakai, 0);
                throw ValidationException::withMessages([
                    'bidang_id' => "Kuota pada periode yang dipilih tidak cukup. Sisa {$sisa} tempat, sedangkan Anda mendaftarkan {$jumlahPeserta} orang.",
                ]);
            }

            // Berkas diunggah sekali dan dipakai bersama oleh seluruh anggota
            $pathKhs = $request->file('file_khs')->store('dokumen/khs', 'public');
            $pathSurat = $request->file('file_surat_pengajuan')->store('dokumen/surat', 'public');

            $kelompok = null;
            if ($isKelompok) {
                // Nama kelompok diisi oleh admin, bukan mahasiswa
                $kelompok = Kelompok::create([
                    'ketua_id' => $mahasiswa->id,
                ]);
            }

            // Ketua dulu, lalu anggota. Masing-masing mendapat 1 pengajuan.
            return collect([$mahasiswa])->merge($anggota)->map(function (Mahasiswa $peserta) use ($validated, $bidang, $kelompok, $pathKhs, $pathSurat) {
                return Pengajuan::create([
                    'mahasiswa_id' => $peserta->id,
                    'bidang_id' => $bidang->id,
                    'kelompok_id' => $kelompok?->id,
                    'tanggal_mulai' => $validated['tanggal_mulai'],
                    'tanggal_selesai' => $validated['tanggal_selesai'],
                    'file_khs' => $pathKhs,
                    'file_surat_pengajuan' => $pathSurat,
                    'status' => 'diajukan',
                ]);
            });
        });

        // Notifikasi Telegram ke admin (tidak menggagalkan submit jika gagal)
        $pengajuanKetua = $hasil->first();
        $pengajuanKetua->load('bidang', 'mahasiswa.user', 'mahasiswa.kampus', 'kelompok');
        $namaKampus = $pengajuanKetua->mahasiswa->kampus->nama_kampus ?? 'Kampus belum diisi';

        $teks = "<b>Pengajuan Magang Baru</b>\n\n"
            . "<b>Jenis:</b> " . ($isKelompok ? "Kelompok ({$hasil->count()} orang)" : 'Individu') . "\n"
            . "<b>Nama:</b> {$pengajuanKetua->mahasiswa->user->name}\n"
            . "<b>NIM:</b> {$pengajuanKetua->mahasiswa->nim}\n"
            . "<b>Kampus:</b> {$namaKampus}\n"
            . "<b>Bidang:</b> {$pengajuanKetua->bidang->nama_bidang}\n"
            . "<b>Periode:</b> " . \Carbon\Carbon::parse($pengajuanKetua->tanggal_mulai)->translatedFormat('d F Y')
            . " s/d " . \Carbon\Carbon::parse($pengajuanKetua->tanggal_selesai)->translatedFormat('d F Y') . "\n\n"
            . "Silakan buka SIMM untuk melakukan verifikasi.";

        $telegram->sendToAdmin($teks);

        $request->session()->forget('pending_application');

        $pesan = $isKelompok
            ? 'Pendaftaran kelompok berhasil dikirim untuk ' . $hasil->count() . ' orang.'
            : 'Pendaftaran magang berhasil dikirim.';

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', $pesan);
    }

    public function show(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);

        $pengajuan->load('bidang', 'pembimbing', 'kelompok.ketua', 'kelompok.pengajuans.mahasiswa.user', 'kelompok.pengajuans.mahasiswa.kampus');

        return view('mahasiswa.pengajuan.show', compact('pengajuan'));
    }

    public function edit(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        $this->authorizeKetua($pengajuan);

        return view('mahasiswa.pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        $this->authorizeKetua($pengajuan);

        // Tanggal mulai boleh dipilih mundur (sebelum hari ini)
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        if ($pengajuan->isKelompok()) {
            // Perubahan oleh ketua berlaku untuk seluruh anggota
            Pengajuan::where('kelompok_id', $pengajuan->kelompok_id)->update($validated);
        } else {
            $pengajuan->update($validated);
        }

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    /** True bila mahasiswa sudah punya pengajuan aktif yang berasal dari landing page. */
    private function sudahDiterimaDariLanding(Mahasiswa $mahasiswa): bool
    {
        return $mahasiswa->pengajuans()
            ->whereNotNull('pengajuan_publik_id')
            ->whereIn('status', ['diajukan', 'diterima'])
            ->exists();
    }

    private function authorizeOwner(Pengajuan $pengajuan): void
    {
        if (!Auth::user()->mahasiswa || $pengajuan->mahasiswa_id !== Auth::user()->mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }
    }

    /** Pada pengajuan kelompok, hanya ketua yang boleh mengubah data. */
    private function authorizeKetua(Pengajuan $pengajuan): void
    {
        if ($pengajuan->isKelompok() && !$pengajuan->isKetua()) {
            abort(403, 'Hanya ketua kelompok yang dapat mengubah pengajuan.');
        }
    }
}