<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        $logbooks = Logbook::whereHas('pengajuan', function ($q) use ($mahasiswa) {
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

        $pengajuans = $mahasiswa->pengajuans()->where('status', 'diterima')->get();
        return view('mahasiswa.logbook.create', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengajuan_id' => 'required|exists:pengajuans,id',
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;
        $ownsPengajuan = $mahasiswa->pengajuans()->where('id', $validated['pengajuan_id'])->exists();

        if (!$ownsPengajuan) {
            abort(403, 'Akses ditolak.');
        }

        if ($request->hasFile('file_bukti')) {
            $validated['file_bukti'] = $request->file('file_bukti')->store('dokumen/logbook', 'public');
        }

        Logbook::create($validated);

        return redirect()->route('mahasiswa.logbook.index')->with('success', 'Logbook tanggal ' . \Carbon\Carbon::parse($validated['tanggal'])->translatedFormat('d F Y') . ' berhasil ditambahkan.');
    }

    public function edit(Logbook $logbook)
    {
        $this->authorizeOwner($logbook);
        return view('mahasiswa.logbook.edit', compact('logbook'));
    }

    public function update(Request $request, Logbook $logbook)
    {
        $this->authorizeOwner($logbook);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
        ]);

        $logbook->update($validated);

        return redirect()->route('mahasiswa.logbook.index')->with('success', 'Logbook berhasil diperbarui.');
    }

    public function destroy(Logbook $logbook)
    {
        $this->authorizeOwner($logbook);

        $tanggalLogbook = \Carbon\Carbon::parse($logbook->tanggal)->translatedFormat('d F Y');
        $logbook->delete();

        return redirect()->route('mahasiswa.logbook.index')
            ->with('success', 'Logbook tanggal ' . $tanggalLogbook . ' berhasil dihapus.');
    }

    private function authorizeOwner(Logbook $logbook): void
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || $logbook->pengajuan->mahasiswa_id !== $mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }
    }
}