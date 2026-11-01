<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index()
    {
        $bidang = Bidang::latest()->paginate(10);
        $bidang->getCollection()->each(function (Bidang $item): void {
            $item->jumlah_pendaftar = $item->getActiveRegistrantCount();
        });

        return view('super-admin.bidang.index', compact('bidang'));
    }

    public function create()
    {
        return view('super-admin.bidang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|integer|min:1',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
        ]);

        Bidang::create([
            'nama_bidang' => $validated['nama_bidang'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kuota' => $validated['kuota'],
            'tanggal_buka' => $validated['tanggal_buka'],
            'tanggal_tutup' => $validated['tanggal_tutup'],
            'jumlah_pendaftar' => 0,
        ]);

        return redirect()->route('super-admin.bidang.index')
            ->with('success', 'Bidang "' . $validated['nama_bidang'] . '" berhasil ditambahkan.');
    }

    public function show(Bidang $bidang)
    {
        $bidang->jumlah_pendaftar = $bidang->getActiveRegistrantCount();

        return view('super-admin.bidang.show', compact('bidang'));
    }

    public function edit(Bidang $bidang)
    {
        return view('super-admin.bidang.edit', compact('bidang'));
    }

    public function update(Request $request, Bidang $bidang)
    {
        $validated = $request->validate([
            'nama_bidang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kuota' => 'required|integer|min:1',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup' => 'required|date|after_or_equal:tanggal_buka',
        ]);

        $bidang->update([
            'nama_bidang' => $validated['nama_bidang'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kuota' => $validated['kuota'],
            'tanggal_buka' => $validated['tanggal_buka'],
            'tanggal_tutup' => $validated['tanggal_tutup'],
        ]);

        return redirect()->route('super-admin.bidang.index')
            ->with('success', 'Bidang "' . $validated['nama_bidang'] . '" berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang)
    {
        // Cegah hapus bidang yang masih punya pengajuan terkait,
        // supaya data pengajuan tidak jadi yatim (orphan).
        if ($bidang->pengajuans()->exists()) {
            return redirect()->route('super-admin.bidang.index')
                ->with('error', 'Bidang "' . $bidang->nama_bidang . '" tidak bisa dihapus karena masih memiliki pengajuan magang terkait.');
        }

        $namaBidang = $bidang->nama_bidang;
        $bidang->delete();

        return redirect()->route('super-admin.bidang.index')
            ->with('success', 'Bidang "' . $namaBidang . '" berhasil dihapus.');
    }
}
