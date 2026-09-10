<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class BidangMagangController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tanggal_mulai' => ['nullable', 'date', 'required_with:tanggal_selesai'],
            'tanggal_selesai' => ['nullable', 'date', 'required_with:tanggal_mulai', 'after_or_equal:tanggal_mulai'],
        ]);

        $tanggalMulai = $request->date('tanggal_mulai');
        $tanggalSelesai = $request->date('tanggal_selesai');

        $query = Bidang::query()
            ->whereDate('tanggal_buka', '<=', today())
            ->whereDate('tanggal_tutup', '>=', today())
            ->latest();

        if ($tanggalMulai && $tanggalSelesai && $tanggalMulai->lte($tanggalSelesai)) {
            $query->withCount([
                'pengajuans as pendaftar_count' => fn ($query) => $query
                    ->whereIn('status', ['diajukan', 'diterima'])
                    ->where('tanggal_mulai', '<=', $tanggalSelesai->toDateString())
                    ->where('tanggal_selesai', '>=', $tanggalMulai->toDateString()),
            ]);
        } else {
            $query->withCount([
                'pengajuans as pendaftar_count' => fn ($query) => $query->where('status', 'diterima'),
            ]);
        }

        if ($request->filled('q')) {
            $query->where('nama_bidang', 'like', '%' . $request->string('q') . '%');
        }

        $bidangs = $query->get();
        $bidangs->each(function (Bidang $bidang): void {
            $bidang->sisa_pendaftar = max($bidang->kuota - $bidang->pendaftar_count, 0);
        });

        if ($tanggalMulai && $tanggalSelesai) {
            $bidangs = $bidangs->filter(fn (Bidang $bidang) => $bidang->sisa_pendaftar > 0)->values();
        }

        return view('bidang-magang.index', [
            'bidangs' => $bidangs,
            'search' => $request->string('q')->toString(),
            'tanggalMulai' => $tanggalMulai?->toDateString(),
            'tanggalSelesai' => $tanggalSelesai?->toDateString(),
        ]);
    }

    public function apply(Request $request, Bidang $bidang): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        abort_unless($bidang->isRegistrationOpen(), 404);

        $pendaftar = $bidang->pengajuans()
            ->whereIn('status', ['diajukan', 'diterima'])
            ->where('tanggal_mulai', '<=', $validated['tanggal_selesai'])
            ->where('tanggal_selesai', '>=', $validated['tanggal_mulai'])
            ->count();

        if ($pendaftar >= $bidang->kuota) {
            return redirect()->route('bidang-magang.show', [
                'bidang' => $bidang,
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
            ])
                ->with('error', 'Kuota bidang ini sudah penuh pada periode yang dipilih.');
        }

        $request->session()->put('pending_application', [
            'bidang_id' => $bidang->id,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
        ]);

        if (! Auth::check()) {
            return redirect()->guest(route('login'));
        }

        return redirect()->route('mahasiswa.pengajuan.create');
    }

    public function show(Request $request, Bidang $bidang): View
    {
        abort_unless($bidang->isRegistrationOpen(), 404);

        $tanggalMulai = $request->date('tanggal_mulai');
        $tanggalSelesai = $request->date('tanggal_selesai');
        $pengajuanQuery = fn ($query) => $query->whereIn('status', ['diajukan', 'diterima']);

        if ($tanggalMulai && $tanggalSelesai && $tanggalMulai->lte($tanggalSelesai)) {
            $pengajuanQuery = fn ($query) => $query
                ->whereIn('status', ['diajukan', 'diterima'])
                ->where('tanggal_mulai', '<=', $tanggalSelesai->toDateString())
                ->where('tanggal_selesai', '>=', $tanggalMulai->toDateString());
        }

        $bidang->loadCount(['pengajuans as pendaftar_count' => $pengajuanQuery]);
        $bidang->sisa_pendaftar = max($bidang->kuota - $bidang->pendaftar_count, 0);

        return view('bidang-magang.show', [
            'bidang' => $bidang,
            'tanggalMulai' => $tanggalMulai?->toDateString(),
            'tanggalSelesai' => $tanggalSelesai?->toDateString(),
        ]);
    }
}
