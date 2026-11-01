<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kampus;
use Illuminate\Http\Request;

class KampusController extends Controller
{
    public function index()
    {
        $kampus = Kampus::latest()->paginate(10);
        return view('super-admin.kampus.index', compact('kampus'));
    }

    public function create()
    {
        return view('super-admin.kampus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kampus' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        Kampus::create($validated);

        return redirect()->route('super-admin.kampus.index')->with('success', 'Data kampus berhasil ditambahkan.');
    }

    public function show(Kampus $kampus)
    {
        return view('super-admin.kampus.show', compact('kampus'));
    }

    public function edit(Kampus $kampus)
    {
        return view('super-admin.kampus.edit', compact('kampus'));
    }

    public function update(Request $request, Kampus $kampus)
    {
        $validated = $request->validate([
            'nama_kampus' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $kampus->update($validated);

        return redirect()->route('super-admin.kampus.index')->with('success', 'Data kampus berhasil diperbarui.');
    }

    public function destroy(Kampus $kampus)
    {
        // Cegah hapus data kampus yang masih dipakai mahasiswa,
        // supaya tidak ada data mahasiswa yang jadi yatim (orphan).
        if ($kampus->mahasiswas()->exists()) {
            return redirect()->route('super-admin.kampus.index')
                ->with('error', 'Kampus "' . $kampus->nama_kampus . '" tidak bisa dihapus karena masih memiliki data mahasiswa terkait.');
        }

        $namaKampus = $kampus->nama_kampus;
        $kampus->delete();

        return redirect()->route('super-admin.kampus.index')
            ->with('success', 'Data kampus "' . $namaKampus . '" berhasil dihapus.');
    }
}
