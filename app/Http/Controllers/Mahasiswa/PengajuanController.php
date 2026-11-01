<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Kelompok;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengajuanController extends Controller
{
    /** Jumlah anggota selain ketua (total kelompok maksimal 5 orang). */
    private const MAKS_ANGGOTA = 4;

    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        $pengajuans = $mahasiswa->pengajuans()->with('kelompok')->latest()->get();
        return view('mahasiswa.pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        $pending = session('pending_application', []);
        $bidang = Bidang::orderBy('nama_bidang')->get();
        $bidang->each(function (Bidang $item): void {
            $item->jumlah_pendaftar = $item->getActiveRegistrantCount();
        });

        $maksAnggota = self::MAKS_ANGGOTA;

        return view('mahasiswa.pengajuan.create', compact('bidang', 'pending', 'maksAnggota'));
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
            'nama_kelompok' => 'required_if:tipe,kelompok|nullable|string|max:100',
            'anggota_nim' => 'required_if:tipe,kelompok|nullable|array|min:1|max:' . self::MAKS_ANGGOTA,
            'anggota_nim.*' => 'required|string|max:50|distinct',
            'bidang_id' => 'required|exists:bidangs,id',
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'file_khs' => 'required|file|mimes:pdf|max:2048',
            'file_surat_pengajuan' => 'required|file|mimes:pdf|max:2048',
        ], [
            'nama_kelompok.required_if' => 'Nama kelompok wajib diisi.',
            'anggota_nim.required_if' => 'Tambahkan minimal 1 anggota kelompok.',
            'anggota_nim.max' => 'Anggota kelompok maksimal ' . self::MAKS_ANGGOTA . ' orang selain ketua.',
            'anggota_nim.*.distinct' => 'NIM anggota tidak boleh ada yang sama.',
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

                foreach ($anggota as $anggotaMhs) {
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
                $kelompok = Kelompok::create([
                    'nama_kelompok' => $validated['nama_kelompok'],
                    'ketua_id' => $mahasiswa->id,
                ]);
            }

            // Ketua dulu, lalu anggota. Masing-masing mendapat 1 pengajuan.
            return collect([$mahasiswa])->merge($anggota)->map(function (Mahasiswa $peserta) use ($validated, $bidang, $kelompok, $pathKhs, $pathSurat) {
                return Pengajuan::create([
                    'mahasiswa_id' => $peserta->id,
                    'bidang_id' => $bidang->id,
                    'kelompok_id' => $kelompok?->id,
                    'nama_perusahaan' => $validated['nama_perusahaan'],
                    'alamat_perusahaan' => $validated['alamat_perusahaan'] ?? null,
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
            . "<b>Jenis:</b> " . ($isKelompok ? "Kelompok ({$pengajuanKetua->kelompok->nama_kelompok}, {$hasil->count()} orang)" : 'Individu') . "\n"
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
            ? 'Pengajuan kelompok berhasil dikirim untuk ' . $hasil->count() . ' orang.'
            : 'Pengajuan magang berhasil dikirim.';

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', $pesan);
    }

    public function show(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);

        $pengajuan->load('bidang.pembimbings', 'kelompok.ketua', 'kelompok.pengajuans.mahasiswa.user', 'kelompok.pengajuans.mahasiswa.kampus');
        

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

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        if ($pengajuan->isKelompok()) {
            // Perubahan oleh ketua berlaku untuk seluruh anggota
            Pengajuan::where('kelompok_id', $pengajuan->kelompok_id)->update($validated);
        } else {
            $pengajuan->update($validated);
        }

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', 'Pengajuan berhasil diperbarui.');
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