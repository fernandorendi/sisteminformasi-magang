<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MahasiswaBimbinganController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['menunggu', 'disetujui', 'ditolak'])],
        ]);

        $dasar = fn () => Pengajuan::where('pembimbing_id', Auth::id())
            ->whereIn('status', ['diterima', 'selesai']);

        $pengajuans = $dasar()
            ->with('mahasiswa.user', 'mahasiswa.kampus', 'bidang', 'kelompok')
            // Cari berdasarkan nama atau NIM mahasiswa
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;

                $query->where(function ($w) use ($keyword) {
                    $w->whereHas('mahasiswa.user', fn ($u) => $u->where('name', 'like', '%' . $keyword . '%'))
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', 'like', '%' . $keyword . '%'));
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                // Data lama yang belum punya status persetujuan dianggap "menunggu"
                if ($request->status === Pengajuan::PEMBIMBING_MENUNGGU) {
                    $q->where(fn ($w) => $w->where('persetujuan_pembimbing', Pengajuan::PEMBIMBING_MENUNGGU)
                        ->orWhereNull('persetujuan_pembimbing'));
                } else {
                    $q->where('persetujuan_pembimbing', $request->status);
                }
            })
            // Yang menunggu keputusan tampil paling atas
            ->orderByRaw("CASE WHEN persetujuan_pembimbing IS NULL OR persetujuan_pembimbing = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $jumlah = $dasar()
            ->selectRaw("COALESCE(persetujuan_pembimbing, 'menunggu') as status_persetujuan, COUNT(*) as total")
            ->groupBy('status_persetujuan')
            ->pluck('total', 'status_persetujuan');

        return view('pembimbing.mahasiswa-bimbingan.index', compact('pengajuans', 'jumlah'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        // Hanya pembimbing yang ditunjuk admin yang boleh memutuskan
        abort_unless(
            (int) $pengajuan->pembimbing_id === (int) Auth::id(),
            403,
            'Mahasiswa ini tidak ditugaskan kepada Anda.'
        );

        $statusSekarang = $pengajuan->persetujuan_pembimbing ?? Pengajuan::PEMBIMBING_MENUNGGU;

        if ($statusSekarang !== Pengajuan::PEMBIMBING_MENUNGGU) {
            return back()->with('error', 'Keputusan untuk mahasiswa ini sudah ditetapkan.');
        }

        $validated = $request->validate([
            'keputusan' => ['required', Rule::in([Pengajuan::PEMBIMBING_DISETUJUI, Pengajuan::PEMBIMBING_DITOLAK])],
            'catatan_pembimbing' => ['required_if:keputusan,' . Pengajuan::PEMBIMBING_DITOLAK, 'nullable', 'string', 'max:1000'],
        ], [
            'keputusan.required' => 'Pilih setujui atau tolak.',
            'catatan_pembimbing.required_if' => 'Catatan wajib diisi jika menolak.',
            'catatan_pembimbing.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        // Pengajuan kelompok: keputusan berlaku untuk seluruh anggota yang ditugaskan ke pembimbing ini
        $target = $pengajuan->kelompok_id
            ? Pengajuan::where('kelompok_id', $pengajuan->kelompok_id)
            : Pengajuan::whereKey($pengajuan->id);

        $jumlah = $target
            ->where('pembimbing_id', Auth::id())
            ->where('status', 'diterima')
            ->where(fn ($w) => $w->where('persetujuan_pembimbing', Pengajuan::PEMBIMBING_MENUNGGU)
                ->orWhereNull('persetujuan_pembimbing'))
            ->update([
                'persetujuan_pembimbing' => $validated['keputusan'],
                'catatan_pembimbing' => $validated['catatan_pembimbing'] ?? null,
                'persetujuan_pada' => now(),
            ]);

        $pesan = $validated['keputusan'] === Pengajuan::PEMBIMBING_DISETUJUI
            ? "Anda menyetujui {$jumlah} mahasiswa sebagai bimbingan."
            : "Permintaan bimbingan ditolak untuk {$jumlah} mahasiswa. Admin akan menunjuk pembimbing lain.";

        return back()->with('success', $pesan);
    }
}