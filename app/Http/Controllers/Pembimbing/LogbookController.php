<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $bidangId = $this->bidangId();

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $logbooks = Logbook::with([
                'pengajuan.mahasiswa.user',
                'pengajuan.mahasiswa.kampus',
                'pengajuan.bidang',
            ])
            // Hanya logbook mahasiswa yang memilih bidang pembimbing ini
            ->whereHas('pengajuan', fn ($q) => $q->where('bidang_id', $bidangId))
            // Cari berdasarkan nama mahasiswa
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereHas('pengajuan.mahasiswa.user', function ($user) use ($request) {
                    $user->where('name', 'like', '%' . $request->q . '%');
                });
            })
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('pembimbing.logbook.index', compact('logbooks'));
    }

    private function bidangId(): int
    {
        $id = Auth::user()->bidang_id;

        abort_if(!$id, 403, 'Akun pembimbing belum ditempatkan pada bidang. Hubungi Super Admin.');

        return (int) $id;
    }
}