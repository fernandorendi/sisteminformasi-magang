<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kampus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:mahasiswas,nim,' . optional($user->mahasiswa)->id,
            'kampus_id' => 'required|exists:kampus,id',
            'prodi' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $user->mahasiswa()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        if ($user->mahasiswa->pengajuans()->doesntExist()) {
            return redirect()->route('mahasiswa.pengajuan.create')
                ->with('success', 'Profil berhasil disimpan. Silakan lanjutkan pendaftaran magang.');
        }

        return redirect()->route('mahasiswa.profil.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}