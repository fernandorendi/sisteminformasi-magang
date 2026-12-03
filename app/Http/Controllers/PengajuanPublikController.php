<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kampus;
use App\Models\Mahasiswa;
use App\Models\PengajuanPublik;
use App\Services\SinkronPengajuanPublik;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Pengajuan magang dari landing page (tanpa login) + cek status.
 */
class PengajuanPublikController extends Controller
{
    private const LAINNYA = 'lainnya';

    public function store(Request $request, TelegramService $telegram)
    {
        $nimRule = ['string', 'max:50', 'regex:/^[A-Za-z0-9.\-\/]+$/'];

        $validated = $request->validateWithBag('pengajuanPublik', [
            'tipe' => ['required', 'in:' . PengajuanPublik::TIPE_INDIVIDU . ',' . PengajuanPublik::TIPE_KELOMPOK],
            'anggota' => ['exclude_unless:tipe,kelompok', 'required', 'array', 'min:1', 'max:' . PengajuanPublik::MAKS_ANGGOTA],
            'anggota.*.nim' => array_merge(['exclude_unless:tipe,kelompok', 'required'], $nimRule),
            'anggota.*.nama' => ['exclude_unless:tipe,kelompok', 'required', 'string', 'max:150'],
            'anggota.*.file_khs' => ['exclude_unless:tipe,kelompok', 'required', 'file', 'mimes:pdf', 'max:2048'],
            'nim' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9.\-\/]+$/'],
            'nama' => ['required', 'string', 'max:150'],
            'kampus_id' => ['required', 'string'],
            'universitas_lain' => ['nullable', 'required_if:kampus_id,' . self::LAINNYA, 'string', 'max:150'],
            'bidang_id' => ['required', 'exists:bidangs,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'file_khs' => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'file_surat_pengajuan' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'tipe.required' => 'Pilih jenis pengajuan: individu atau kelompok.',
            'anggota.required' => 'Tambahkan minimal 1 anggota kelompok.',
            'anggota.min' => 'Tambahkan minimal 1 anggota kelompok.',
            'anggota.max' => 'Anggota kelompok maksimal ' . PengajuanPublik::MAKS_ANGGOTA . ' orang (di luar ketua).',
            'anggota.*.nim.required' => 'NIM anggota wajib diisi.',
            'anggota.*.nim.regex' => 'NIM anggota hanya boleh berisi huruf, angka, titik, strip, atau garis miring.',
            'anggota.*.nama.required' => 'Nama anggota wajib diisi.',
            'anggota.*.file_khs.required' => 'File KHS setiap anggota wajib diunggah.',
            'anggota.*.file_khs.mimes' => 'File KHS anggota harus berformat PDF.',
            'anggota.*.file_khs.max' => 'Ukuran file KHS anggota maksimal 2 MB.',
            'nim.regex' => 'NIM hanya boleh berisi huruf, angka, titik, strip, atau garis miring.',
            'kampus_id.required' => 'Pilih universitas / kampus.',
            'universitas_lain.required_if' => 'Isi nama universitas / kampus Anda.',
            'bidang_id.required' => 'Pilih bidang magang.',
            'tanggal_mulai.required' => 'Pilih tanggal mulai magang.',
            'tanggal_selesai.required' => 'Pilih tanggal selesai magang.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'file_khs.required' => 'File KHS wajib diunggah.',
            'file_khs.mimes' => 'File KHS harus berformat PDF.',
            'file_khs.max' => 'Ukuran file KHS maksimal 2 MB.',
            'file_surat_pengajuan.required' => 'Surat pengajuan magang wajib diunggah.',
            'file_surat_pengajuan.mimes' => 'Surat pengajuan harus berformat PDF.',
            'file_surat_pengajuan.max' => 'Ukuran surat pengajuan maksimal 2 MB.',
        ]);

        $bidang = Bidang::findOrFail($validated['bidang_id']);

        if (! $bidang->isRegistrationOpen()) {
            throw ValidationException::withMessages([
                'bidang_id' => 'Pendaftaran bidang ini sedang ditutup.',
            ])->errorBag('pengajuanPublik');
        }

        $isKelompok = $validated['tipe'] === PengajuanPublik::TIPE_KELOMPOK;
        $anggotaInput = $isKelompok ? $validated['anggota'] : [];

        // Semua NIM dalam satu pengajuan harus berbeda.
        $semuaNim = array_map('trim', array_merge([$validated['nim']], array_column($anggotaInput, 'nim')));
        if (count($semuaNim) !== count(array_unique(array_map('strtoupper', $semuaNim)))) {
            throw ValidationException::withMessages([
                'anggota' => 'Terdapat NIM yang sama di dalam pengajuan ini (ketua / anggota).',
            ])->errorBag('pengajuanPublik');
        }

        // Satu NIM (ketua maupun anggota) tidak boleh punya pengajuan aktif pada bidang yang sama.
        $aktif = PengajuanPublik::where('bidang_id', $bidang->id)
            ->whereIn('status', [
                PengajuanPublik::STATUS_MENUNGGU,
                PengajuanPublik::STATUS_DIPROSES,
                PengajuanPublik::STATUS_DITERIMA,
            ])->get();

        foreach ($aktif as $lama) {
            $nimLama = array_map('strtoupper', array_merge([$lama->nim], array_column($lama->anggota ?? [], 'nim')));
            $bentrok = array_intersect(array_map('strtoupper', $semuaNim), $nimLama);

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'nim' => 'NIM ' . implode(', ', $bentrok) . ' sudah punya pengajuan aktif pada bidang tersebut. Gunakan menu Cek Status.',
                ])->errorBag('pengajuanPublik');
            }
        }

        // Mahasiswa yang sudah punya akun tidak boleh punya pengajuan aktif lain di bidang ini.
        $punyaAkun = Mahasiswa::whereIn('nim', $semuaNim)->get();
        foreach ($punyaAkun as $mhs) {
            if ($bidang->hasActiveRegistrationForStudent((int) $mhs->id)) {
                throw ValidationException::withMessages([
                    'nim' => 'NIM ' . $mhs->nim . ' sudah memiliki pengajuan magang aktif pada bidang tersebut.',
                ])->errorBag('pengajuanPublik');
            }
        }

        // Kuota dihitung per periode, setiap orang menempati 1 tempat.
        $jumlahOrang = 1 + count($anggotaInput);
        $terpakai = SinkronPengajuanPublik::terpakai($bidang, $validated['tanggal_mulai'], $validated['tanggal_selesai']);

        if ($terpakai + $jumlahOrang > $bidang->kuota) {
            $sisa = max($bidang->kuota - $terpakai, 0);
            throw ValidationException::withMessages([
                'bidang_id' => "Kuota pada periode yang dipilih tidak cukup. Sisa {$sisa} tempat, sedangkan Anda mendaftarkan {$jumlahOrang} orang.",
            ])->errorBag('pengajuanPublik');
        }

        // Tentukan kampus
        $kampus = null;
        if ($validated['kampus_id'] === self::LAINNYA) {
            $universitas = trim($validated['universitas_lain']);
        } else {
            $kampus = Kampus::find($validated['kampus_id']);
            if (! $kampus) {
                throw ValidationException::withMessages([
                    'kampus_id' => 'Universitas / kampus tidak valid.',
                ])->errorBag('pengajuanPublik');
            }
            $universitas = $kampus->nama_kampus;
        }

        // Berkas anggota (KHS tiap anggota) disimpan di disk privat
        $anggota = [];
        foreach ($anggotaInput as $key => $a) {
            $anggota[] = [
                'nim' => trim($a['nim']),
                'nama' => trim($a['nama']),
                'file_khs' => $request->file("anggota.$key.file_khs")->store('pengajuan-publik/khs', 'local'),
            ];
        }

        // Berkas disimpan di disk privat (hanya admin yang bisa membuka)
        $pengajuan = PengajuanPublik::create([
            'kode' => PengajuanPublik::buatKode(),
            'tipe' => $validated['tipe'],
            'anggota' => $isKelompok ? $anggota : null,
            'nim' => $validated['nim'],
            'nama' => $validated['nama'],
            'kampus_id' => $kampus?->id,
            'universitas' => $universitas,
            'bidang_id' => $bidang->id,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'file_khs' => $request->file('file_khs')->store('pengajuan-publik/khs', 'local'),
            'file_surat_pengajuan' => $request->file('file_surat_pengajuan')->store('pengajuan-publik/surat', 'local'),
            'status' => PengajuanPublik::STATUS_MENUNGGU,
        ]);

        // Notifikasi admin (kegagalan Telegram tidak menggagalkan pengajuan)
        $telegram->sendToAdmin(
            "<b>Pengajuan Magang Baru (Landing Page)</b>\n\n"
            . "<b>Kode:</b> {$pengajuan->kode}\n"
            . "<b>Jenis:</b> " . e($pengajuan->labelTipe()) . "\n"
            . "<b>" . ($pengajuan->isKelompok() ? 'Ketua' : 'Nama') . ":</b> " . e($pengajuan->nama) . "\n"
            . "<b>NIM:</b> " . e($pengajuan->nim) . "\n"
            . "<b>Universitas:</b> " . e($pengajuan->universitas) . "\n"
            . "<b>Bidang:</b> " . e($bidang->nama_bidang) . "\n"
            . "<b>Periode:</b> " . e($pengajuan->labelPeriode()) . "\n\n"
            . "Silakan buka SIMM untuk memverifikasi."
        );

        return redirect()->to(route('landing') . '#cek-status')
            ->with('pengajuan_berhasil', [
                'kode' => $pengajuan->kode,
                'nim' => $pengajuan->nim,
            ]);
    }

    /** Cek status: wajib kode + NIM agar data orang lain tidak bisa ditebak. */
    public function cekStatus(Request $request)
    {
        $validated = $request->validateWithBag('cekStatus', [
            'kode' => ['required', 'string', 'max:20'],
            'nim' => ['required', 'string', 'max:50'],
        ], [
            'kode.required' => 'Kode pengajuan wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
        ]);

        $pengajuan = PengajuanPublik::with('bidang')
            ->where('kode', strtoupper(trim($validated['kode'])))
            ->where('nim', trim($validated['nim']))
            ->first();

        if (! $pengajuan) {
            return redirect()->to(route('landing') . '#cek-status')
                ->withInput($request->only('kode', 'nim'))
                ->with('cek_status_gagal', 'Pengajuan tidak ditemukan. Periksa kembali kode dan NIM Anda.');
        }

        return redirect()->to(route('landing') . '#cek-status')
            ->withInput($request->only('kode', 'nim'))
            ->with('hasil_status', $pengajuan->id);
    }
}