<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    /**
     * Halaman beranda: menampilkan bidang magang yang pendaftarannya masih dibuka.
     */
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        // Hanya bidang yang pendaftarannya MASIH DIBUKA hari ini
        $query = Bidang::query()
            ->whereDate('tanggal_buka', '<=', today())
            ->whereDate('tanggal_tutup', '>=', today())
            ->withCount([
                'pengajuans as pendaftar_count' => fn ($q) => $q->where('status', 'diterima'),
            ])
            ->latest();

        // Pencarian berdasarkan nama bidang
        if ($request->filled('q')) {
            $query->where('nama_bidang', 'like', '%' . $request->string('q') . '%');
        }

        $bidangs = $query->get();

        // Hitung sisa kuota tiap bidang
        $bidangs->each(function (Bidang $bidang): void {
            $bidang->sisa_pendaftar = max($bidang->kuota - $bidang->pendaftar_count, 0);
        });

        return view('landing', [
            'bidangs' => $bidangs,
            'search' => $request->string('q')->toString(),
        ]);
    }

    /**
     * Arahkan user ke dashboard sesuai role setelah login.
     */
    public function redirectDashboard()
    {
        $user = Auth::user();

        return match ($user->role) {
            'super_admin' => redirect()->route('super-admin.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'pembimbing' => redirect()->route('pembimbing.dashboard'),
            default => redirect()->route('mahasiswa.dashboard'),
        };
    }
}