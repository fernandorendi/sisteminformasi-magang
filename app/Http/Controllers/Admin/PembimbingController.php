<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PembimbingController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
            'filter' => ['nullable', 'in:belum,sudah'],
            'persetujuan' => ['nullable', Rule::in([
                Pengajuan::PEMBIMBING_MENUNGGU,
                Pengajuan::PEMBIMBING_DISETUJUI,
                Pengajuan::PEMBIMBING_DITOLAK,
            ])],
        ]);

        // Hanya mahasiswa yang sudah diterima magang
        $pengajuans = Pengajuan::with('mahasiswa.user', 'mahasiswa.kampus', 'bidang', 'kelompok', 'pembimbing')
            ->where('status', 'diterima')
            ->when($request->filled('bidang_id'), fn ($q) => $q->where('bidang_id', $request->bidang_id))
            ->when($request->filter === 'belum', fn ($q) => $q->whereNull('pembimbing_id'))
            ->when($request->filter === 'sudah', fn ($q) => $q->whereNotNull('pembimbing_id'))
            // Filter status persetujuan pembimbing (hanya yang sudah punya pembimbing)
            ->when($request->filled('persetujuan'), function ($q) use ($request) {
                $q->whereNotNull('pembimbing_id');

                if ($request->persetujuan === Pengajuan::PEMBIMBING_MENUNGGU) {
                    // Data lama yang belum punya status dianggap "menunggu"
                    $q->where(fn ($w) => $w->where('persetujuan_pembimbing', Pengajuan::PEMBIMBING_MENUNGGU)
                        ->orWhereNull('persetujuan_pembimbing'));
                } else {
                    $q->where('persetujuan_pembimbing', $request->persetujuan);
                }
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;

                $query->where(function ($q) use ($keyword) {
                    $q->whereHas('mahasiswa.user', fn ($u) => $u->where('name', 'like', '%' . $keyword . '%'))
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', 'like', '%' . $keyword . '%'))
                        ->orWhereHas('kelompok', fn ($k) => $k->where('nama_kelompok', 'like', '%' . $keyword . '%'));
                });
            })
            // Kelompok tampil lebih dulu (terbaru di atas), pengajuan individu di bagian bawah
            ->orderByRaw('CASE WHEN pengajuans.kelompok_id IS NULL THEN 1 ELSE 0 END')
            ->orderByRaw('COALESCE((SELECT MAX(p2.created_at) FROM pengajuans p2 WHERE p2.kelompok_id = pengajuans.kelompok_id), pengajuans.created_at) DESC')
            ->orderBy('pengajuans.kelompok_id')
            ->orderBy('pengajuans.id')
            ->paginate(15)
            ->withQueryString();

        // Daftar pembimbing dikelompokkan per bidang, dipakai untuk isi dropdown tiap baris
        $pembimbingPerBidang = User::where('role', 'pembimbing')
            ->whereNotNull('bidang_id')
            ->orderBy('name')
            ->get()
            ->groupBy('bidang_id');

        $bidang = Bidang::orderBy('nama_bidang')->get();

        $totalBelum = Pengajuan::where('status', 'diterima')->whereNull('pembimbing_id')->count();

        // Ringkasan keputusan pembimbing (hanya yang sudah punya pembimbing)
        $jumlahPersetujuan = Pengajuan::where('status', 'diterima')
            ->whereNotNull('pembimbing_id')
            ->selectRaw("COALESCE(persetujuan_pembimbing, 'menunggu') as status_persetujuan, COUNT(*) as total")
            ->groupBy('status_persetujuan')
            ->pluck('total', 'status_persetujuan');

        return view('admin.pembimbing.index', compact(
            'pengajuans',
            'pembimbingPerBidang',
            'bidang',
            'totalBelum',
            'jumlahPersetujuan'
        ));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        if ($pengajuan->status !== 'diterima') {
            return back()->with('error', 'Pembimbing hanya dapat ditentukan untuk mahasiswa yang sudah diterima magang.');
        }

        $validated = $request->validate([
            'pembimbing_id' => ['nullable', 'exists:users,id'],
        ]);

        $pembimbingId = $validated['pembimbing_id'] ?? null;

        // Pembimbing harus berasal dari bidang yang sama dengan mahasiswa
        if ($pembimbingId) {
            $sesuaiBidang = User::whereKey($pembimbingId)
                ->where('role', 'pembimbing')
                ->where('bidang_id', $pengajuan->bidang_id)
                ->exists();

            if (! $sesuaiBidang) {
                throw ValidationException::withMessages([
                    'pembimbing_id' => 'Pembimbing harus berasal dari bidang yang sama dengan mahasiswa.',
                ]);
            }
        }

        // Pembimbing ditentukan PER MAHASISWA: anggota satu kelompok boleh berbeda pembimbing.
        // Setiap penunjukan (atau penggantian) pembimbing harus disetujui ulang oleh pembimbing tersebut.
        $pengajuan->update([
            'pembimbing_id' => $pembimbingId,
            'persetujuan_pembimbing' => $pembimbingId ? Pengajuan::PEMBIMBING_MENUNGGU : null,
            'catatan_pembimbing' => null,
            'persetujuan_pada' => null,
        ]);

        $namaMahasiswa = $pengajuan->mahasiswa->user->name ?? 'Mahasiswa';

        if (! $pembimbingId) {
            return back()->with('success', "Pembimbing untuk {$namaMahasiswa} dikosongkan.");
        }

        $nama = User::whereKey($pembimbingId)->value('name');

        return back()->with('success', "{$nama} ditunjuk sebagai pembimbing {$namaMahasiswa}, menunggu persetujuan pembimbing.");
    }
}