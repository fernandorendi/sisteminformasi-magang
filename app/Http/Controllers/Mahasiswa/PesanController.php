<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesanController extends Controller
{
    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        $riwayat = Pesan::where('mahasiswa_id', $mahasiswa->id)->latest()->get();

        return view('mahasiswa.pesan.create', compact('riwayat'));
    }

    public function store(Request $request, TelegramService $telegram)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || !$mahasiswa->nim) {
            return redirect()->route('mahasiswa.profil.edit')
                ->with('info', 'Lengkapi profil terlebih dahulu.');
        }

        $validated = $request->validate([
            'isi_pesan' => 'required|string|max:1000',
        ]);

        $namaMahasiswa = Auth::user()->name;
        $nim = $mahasiswa->nim;

        $teksTelegram = "<b>Pesan Baru dari Mahasiswa</b>\n\n"
            . "<b>Nama:</b> {$namaMahasiswa}\n"
            . "<b>NIM:</b> {$nim}\n"
            . "<b>Pesan:</b>\n" . e($validated['isi_pesan']);

        $terkirim = $telegram->sendToAdmin($teksTelegram);

        Pesan::create([
            'mahasiswa_id' => $mahasiswa->id,
            'isi_pesan' => $validated['isi_pesan'],
            'terkirim_telegram' => $terkirim,
        ]);

        if ($terkirim) {
            return redirect()->route('mahasiswa.pesan.create')
                ->with('success', 'Pesan berhasil dikirim ke admin melalui Telegram.');
        }

        return redirect()->route('mahasiswa.pesan.create')
            ->with('info', 'Pesan tersimpan, namun gagal terkirim ke Telegram admin. Admin tetap bisa melihatnya di sistem.');
    }
}