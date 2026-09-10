<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\LaporanMagang;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanMagangController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        $laporans = LaporanMagang::where('mahasiswa_id', $mahasiswa->id)
            ->with('pengajuan.bidang')
            ->latest()
            ->get();

        // Pengajuan yang statusnya diterima/selesai TAPI belum punya laporan
        $pengajuanBelumLapor = $mahasiswa->pengajuans()
            ->whereIn('status', ['diterima', 'selesai'])
            ->whereDoesntHave('laporanMagang')
            ->get();

        return view('mahasiswa.laporan.index', compact('laporans', 'pengajuanBelumLapor'));
    }

    public function create(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);

        if (!in_array($pengajuan->status, ['diterima', 'selesai'])) {
            return redirect()->route('mahasiswa.laporan.index')
                ->with('info', 'Laporan hanya dapat dibuat untuk pengajuan yang berstatus Diterima atau Selesai.');
        }

        if ($pengajuan->laporanMagang) {
            return redirect()->route('mahasiswa.laporan.index')
                ->with('info', 'Anda sudah pernah mengirim laporan untuk pengajuan ini.');
        }

        return view('mahasiswa.laporan.create', compact('pengajuan'));
    }

    public function store(Request $request, Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);

        if (!in_array($pengajuan->status, ['diterima', 'selesai'])) {
            return redirect()->route('mahasiswa.laporan.index')
                ->with('info', 'Laporan hanya dapat dibuat untuk pengajuan yang berstatus Diterima atau Selesai.');
        }

        if ($pengajuan->laporanMagang) {
            return redirect()->route('mahasiswa.laporan.index')
                ->with('info', 'Anda sudah pernah mengirim laporan untuk pengajuan ini.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan_kegiatan' => 'required|string',
            'file_laporan' => 'required|file|mimes:pdf|max:5120',
        ]);

        $path = $request->file('file_laporan')->store('dokumen/laporan', 'public');

        LaporanMagang::create([
            'pengajuan_id' => $pengajuan->id,
            'mahasiswa_id' => $pengajuan->mahasiswa_id,
            'judul' => $validated['judul'],
            'ringkasan_kegiatan' => $validated['ringkasan_kegiatan'],
            'file_laporan' => $path,
            'status' => 'diajukan',
        ]);

        return redirect()->route('mahasiswa.laporan.index')->with('success', 'Laporan magang berhasil dikirim, menunggu tinjauan admin.');
    }

    public function show(LaporanMagang $laporan)
    {
        $this->authorizeLaporanOwner($laporan);
        $laporan->load('pengajuan.bidang');

        return view('mahasiswa.laporan.show', compact('laporan'));
    }

    public function edit(LaporanMagang $laporan)
    {
        $this->authorizeLaporanOwner($laporan);

        if ($laporan->status !== 'revisi') {
            return redirect()->route('mahasiswa.laporan.show', $laporan)
                ->with('info', 'Laporan hanya dapat diedit ketika berstatus "Revisi".');
        }

        return view('mahasiswa.laporan.edit', compact('laporan'));
    }

    public function update(Request $request, LaporanMagang $laporan)
    {
        $this->authorizeLaporanOwner($laporan);

        if ($laporan->status !== 'revisi') {
            return redirect()->route('mahasiswa.laporan.show', $laporan)
                ->with('info', 'Laporan hanya dapat diedit ketika berstatus "Revisi".');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan_kegiatan' => 'required|string',
            'file_laporan' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('file_laporan')) {
            $validated['file_laporan'] = $request->file('file_laporan')->store('dokumen/laporan', 'public');
        }

        // Kembalikan status ke "diajukan" karena sudah direvisi mahasiswa, menunggu ditinjau ulang
        $validated['status'] = 'diajukan';

        $laporan->update($validated);

        return redirect()->route('mahasiswa.laporan.show', $laporan)->with('success', 'Laporan berhasil diperbarui dan dikirim ulang untuk ditinjau.');
    }

    private function authorizeOwner(Pengajuan $pengajuan): void
    {
        if (!Auth::user()->mahasiswa || $pengajuan->mahasiswa_id !== Auth::user()->mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }
    }

    private function authorizeLaporanOwner(LaporanMagang $laporan): void
    {
        if (!Auth::user()->mahasiswa || $laporan->mahasiswa_id !== Auth::user()->mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }
    }
}