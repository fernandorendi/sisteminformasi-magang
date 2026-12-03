<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kampus;
use App\Models\User;
use App\Services\PeriksaProfilPengajuanPublik;
use App\Services\SinkronPengajuanPublik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ProfilController extends Controller
{
    public function edit()
    {
        /** @var User $user */
        $user = Auth::user();

        $mahasiswa = $user->mahasiswa;
        $kampus = Kampus::all();

        return view('mahasiswa.profil.edit', compact('mahasiswa', 'kampus'));
    }

    public function update(
        Request $request,
        SinkronPengajuanPublik $sinkron,
        PeriksaProfilPengajuanPublik $periksa
    ) {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:mahasiswas,nim,' . optional($user->mahasiswa)->id,
            'kampus_id' => 'required|exists:kampus,id',
            'prodi' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        // Cocokkan NIM & kampus dengan pengajuan landing page yang sudah diterima
        $galat = $periksa->periksa($user, $validated['nim'], (int) $validated['kampus_id']);

        if ($galat) {
            throw ValidationException::withMessages($galat);
        }

        $user->mahasiswa()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        // NIM baru tersimpan: ambil pengajuan landing page yang sudah diterima, bila ada.
        $dibuat = $sinkron->untukMahasiswa($user->mahasiswa()->first());

        return redirect()->route('mahasiswa.pengajuan.index')
            ->with('success', $dibuat > 0
                ? 'Profil berhasil disimpan. Pengajuan magang Anda dari beranda sudah diterima dan otomatis ditambahkan.'
                : 'Profil berhasil disimpan');
    }
}