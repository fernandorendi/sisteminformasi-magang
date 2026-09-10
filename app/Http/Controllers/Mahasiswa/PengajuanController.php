<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Pengajuan;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengajuanController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        $pengajuans = $mahasiswa->pengajuans()->latest()->get();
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

        return view('mahasiswa.pengajuan.create', compact('bidang', 'pending'));
    }

    public function store(Request $request, TelegramService $telegram)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil & data kampus terlebih dahulu sebelum mengajukan magang.');
        }

        $validated = $request->validate([
            'bidang_id' => 'required|exists:bidangs,id',
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'file_khs' => 'required|file|mimes:pdf|max:2048',
            'file_surat_pengajuan' => 'required|file|mimes:pdf|max:2048',
        ]);

        $pengajuanBaru = DB::transaction(function () use ($validated, $request, $mahasiswa) {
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

            $overlapping = $bidang->pengajuans()
                ->whereIn('status', ['diajukan', 'diterima'])
                ->where('tanggal_mulai', '<=', $validated['tanggal_selesai'])
                ->where('tanggal_selesai', '>=', $validated['tanggal_mulai'])
                ->count();

            if ($overlapping >= $bidang->kuota) {
                throw ValidationException::withMessages([
                    'bidang_id' => 'Kuota bidang sudah penuh pada periode yang dipilih. Silakan pilih bidang atau periode lain.',
                ]);
            }

            $pathKhs = $request->file('file_khs')->store('dokumen/khs', 'public');
            $pathSurat = $request->file('file_surat_pengajuan')->store('dokumen/surat', 'public');

            return Pengajuan::create([
                'mahasiswa_id' => $mahasiswa->id,
                'bidang_id' => $bidang->id,
                'nama_perusahaan' => $validated['nama_perusahaan'],
                'alamat_perusahaan' => $validated['alamat_perusahaan'] ?? null,
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'file_khs' => $pathKhs,
                'file_surat_pengajuan' => $pathSurat,
                'status' => 'diajukan',
            ]);
        });

        // Kirim notifikasi Telegram ke admin (di luar transaction, tidak menggagalkan submit jika gagal)
        $pengajuanBaru->load('bidang', 'mahasiswa.user', 'mahasiswa.kampus');
        $namaKampus = $pengajuanBaru->mahasiswa->kampus->nama_kampus ?? 'Kampus belum diisi';
        $teks = "<b>Pengajuan Magang Baru</b>\n\n"
            . "<b>Nama:</b> {$pengajuanBaru->mahasiswa->user->name}\n"
            . "<b>NIM:</b> {$pengajuanBaru->mahasiswa->nim}\n"
            . "<b>Kampus:</b> {$namaKampus}\n"
            . "<b>Bidang:</b> {$pengajuanBaru->bidang->nama_bidang}\n"
            . "<b>Periode:</b> " . \Carbon\Carbon::parse($pengajuanBaru->tanggal_mulai)->translatedFormat('d F Y')
            . " s/d " . \Carbon\Carbon::parse($pengajuanBaru->tanggal_selesai)->translatedFormat('d F Y') . "\n\n"
            . "Silakan buka SIMM untuk melakukan verifikasi.";

        $telegram->sendToAdmin($teks);

        $request->session()->forget('pending_application');

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', 'Pengajuan magang berhasil dikirim.');
    }

    public function show(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        return view('mahasiswa.pengajuan.show', compact('pengajuan'));
    }

    public function edit(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        return view('mahasiswa.pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $pengajuan->update($validated);

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    private function authorizeOwner(Pengajuan $pengajuan): void
    {
        if (!Auth::user()->mahasiswa || $pengajuan->mahasiswa_id !== Auth::user()->mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }
    }
}