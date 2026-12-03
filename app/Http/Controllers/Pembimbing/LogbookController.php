<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LogbookController extends Controller
{
    /** Daftar mahasiswa bimbingan yang punya logbook (satu baris per mahasiswa). */
    public function index(Request $request)
    {
        $pembimbingId = Auth::id();

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([
                Logbook::STATUS_MENUNGGU,
                Logbook::STATUS_DISETUJUI,
                Logbook::STATUS_REVISI,
            ])],
        ]);

        $pengajuans = Pengajuan::with(['mahasiswa.user', 'mahasiswa.kampus', 'bidang'])
            // Hanya mahasiswa yang pembimbingnya adalah akun ini (ditetapkan admin)
            ->where('pembimbing_id', $pembimbingId)
            // Hanya yang sudah punya logbook; jika ada filter status, yang punya logbook dengan status itu
            ->whereHas('logbooks', function ($q) use ($request) {
                if ($request->filled('status')) {
                    $q->where('status', $request->status);
                }
            })
            // Cari berdasarkan nama mahasiswa
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereHas('mahasiswa.user', function ($user) use ($request) {
                    $user->where('name', 'like', '%' . $request->q . '%');
                });
            })
            // Ringkasan jumlah logbook per mahasiswa
            ->withCount([
                'logbooks',
                'logbooks as menunggu_count' => fn ($q) => $q->where('status', Logbook::STATUS_MENUNGGU),
                'logbooks as disetujui_count' => fn ($q) => $q->where('status', Logbook::STATUS_DISETUJUI),
                'logbooks as revisi_count' => fn ($q) => $q->where('status', Logbook::STATUS_REVISI),
            ])
            ->withMax('logbooks', 'tanggal')
            ->orderByDesc('logbooks_max_tanggal')
            ->paginate(15)
            ->withQueryString();

        // Jumlah logbook per status (untuk ringkasan di atas tabel)
        $jumlah = Logbook::whereHas('pengajuan', fn ($q) => $q->where('pembimbing_id', $pembimbingId))
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('pembimbing.logbook.index', compact('pengajuans', 'jumlah'));
    }

    /** Detail satu mahasiswa: semua logbook-nya beserta kegiatan, bukti, tanggal dibuat, dan verifikasi. */
    public function mahasiswa(Pengajuan $pengajuan)
    {
        abort_unless(
            (int) $pengajuan->pembimbing_id === (int) Auth::id(),
            403,
            'Mahasiswa ini bukan mahasiswa yang Anda bimbing.'
        );

        $pengajuan->load(['mahasiswa.user', 'mahasiswa.kampus', 'bidang']);

        $logbooks = $pengajuan->logbooks()
            ->with('verifikator')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('pembimbing.logbook.mahasiswa', compact('pengajuan', 'logbooks'));
    }

    public function show(Logbook $logbook)
    {
        $this->authorizePembimbing($logbook);

        $logbook->load([
            'pengajuan.mahasiswa.user',
            'pengajuan.mahasiswa.kampus',
            'pengajuan.bidang',
            'seksi',
            'verifikator',
        ]);

        return view('pembimbing.logbook.show', compact('logbook'));
    }

    public function updateStatus(Request $request, Logbook $logbook)
    {
        $this->authorizePembimbing($logbook);

        $validated = $request->validate([
            'status' => ['required', Rule::in([Logbook::STATUS_DISETUJUI, Logbook::STATUS_REVISI])],
            'catatan_pembimbing' => ['required_if:status,' . Logbook::STATUS_REVISI, 'nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Pilih status verifikasi terlebih dahulu.',
            'status.in' => 'Status verifikasi tidak valid.',
            'catatan_pembimbing.required_if' => 'Catatan wajib diisi jika meminta revisi.',
            'catatan_pembimbing.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $logbook->update([
            'status' => $validated['status'],
            'catatan_pembimbing' => $validated['catatan_pembimbing'] ?? null,
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
        ]);

        $pesan = $validated['status'] === Logbook::STATUS_DISETUJUI
            ? 'Logbook berhasil disetujui.'
            : 'Logbook dikembalikan ke mahasiswa untuk direvisi.';

        return redirect()->back()->with('success', $pesan);
    }

    /** Pembimbing hanya boleh membuka/memverifikasi logbook mahasiswa yang ditetapkan padanya. */
    private function authorizePembimbing(Logbook $logbook): void
    {
        $logbook->loadMissing('pengajuan');

        abort_unless(
            $logbook->pengajuan && (int) $logbook->pengajuan->pembimbing_id === (int) Auth::id(),
            403,
            'Logbook ini bukan dari mahasiswa yang Anda bimbing.'
        );
    }
}