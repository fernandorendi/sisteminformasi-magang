{{-- Seksi/Subbagian mengikuti bidang pada pengajuan magang mahasiswa.
     Butuh: $pengajuans (dengan relasi bidang.seksis), $seksiAwal, dan opsional $pengajuanAwal. --}}
@php
    $petaSeksi = $pengajuans->mapWithKeys(fn ($p) => [
        (string) $p->id => [
            'bidang' => $p->bidang->nama_bidang ?? '-',
            'seksi' => ($p->bidang?->seksis ?? collect())->map(fn ($s) => [
                'id' => $s->id,
                'nama' => $s->nama_seksi,
            ])->values(),
        ],
    ]);

    $pengajuanAwal = $pengajuanAwal ?? $pengajuans->first()?->id;
@endphp

<div id="seksi-box"
     data-peta="{{ json_encode($petaSeksi) }}"
     data-pengajuan="{{ $pengajuanAwal }}"
     data-awal="{{ $seksiAwal ?? '' }}">

    <div class="form-group">
        <label class="form-label" for="seksi_id">Seksi / Subbagian</label>
        <select id="seksi_id" name="seksi_id" class="form-select"></select>
        <p class="mt-1 text-xs text-gray-500">
            Pilih seksi atau subbagian pada bidang
            <span id="seksi-bidang" class="font-semibold text-gray-700"></span>.
        </p>
        @error('seksi_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<script>
    (function () {
        var kotak = document.getElementById('seksi-box');
        var peta = JSON.parse(kotak.dataset.peta);
        var seksiAwal = kotak.dataset.awal;

        var seksiSelect = document.getElementById('seksi_id');
        var namaBidang = document.getElementById('seksi-bidang');

        // Sumber pengajuan: dropdown periode (jika ada) atau input hidden; saat edit pakai nilai bawaan
        var pemicu = document.querySelector('[name="pengajuan_id"]');

        function pengajuanSekarang() {
            return pemicu ? pemicu.value : kotak.dataset.pengajuan;
        }

        function isiSeksi(pilihan) {
            var data = peta[pengajuanSekarang()] || { bidang: '-', seksi: [] };
            var opsi = data.seksi;

            namaBidang.textContent = data.bidang;
            seksiSelect.innerHTML = '';

            var kosong = document.createElement('option');
            kosong.value = '';
            kosong.textContent = opsi.length
                ? '-- Pilih seksi / subbagian --'
                : '-- Bidang ini belum punya seksi --';
            seksiSelect.appendChild(kosong);

            opsi.forEach(function (s) {
                var o = document.createElement('option');
                o.value = s.id;
                o.textContent = s.nama;
                if (String(s.id) === String(pilihan)) {
                    o.selected = true;
                }
                seksiSelect.appendChild(o);
            });
        }

        isiSeksi(seksiAwal);

        // Jika mahasiswa mengganti periode magang, daftar seksi ikut berganti
        if (pemicu && pemicu.tagName === 'SELECT') {
            pemicu.addEventListener('change', function () {
                isiSeksi('');
            });
        }
    })();
</script>