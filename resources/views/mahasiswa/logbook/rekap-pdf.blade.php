<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logbook Kegiatan Magang</title>
    <style>
        @page { margin: 40px 45px; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 13px; color: #000; }
        table { border-collapse: collapse; }

        .minggu { width: 100%; }
        .pisah { page-break-after: always; }

        .judul { text-align: center; font-size: 17px; font-weight: bold; margin: 0 0 16px; }

        .identitas { width: 100%; margin-bottom: 12px; }
        .identitas td { padding: 2px 0; vertical-align: top; font-size: 13.5px; }
        .identitas .k { width: 125px; }
        .identitas .t { width: 14px; }

        .tabel { width: 100%; table-layout: fixed; }
        .tabel th, .tabel td { border: 1px solid #000; padding: 4px 6px; vertical-align: top; }
        .tabel th { text-align: center; font-weight: normal; }
        .tabel tr { page-break-inside: avoid; }
        .baris td { height: 40px; }

        .k-no { width: 38px; }
        .k-tanggal { width: 115px; }
        .k-bidang { width: 150px; }
        .k-kegiatan { width: 275px; }
        .k-paraf { width: 126px; }

        .tengah { text-align: center; }
        .kecil { font-size: 10px; color: #555555; }
        .catatan { margin-top: 4px; font-size: 11px; color: #991b1b; }
    </style>
</head>
<body>

    @foreach($halaman as $h)
        @php
            $pengajuan = $h['pengajuan'];
        @endphp

        <div class="{{ $loop->last ? 'minggu' : 'minggu pisah' }}">
            <div class="judul">LOGBOOK KEGIATAN MAGANG</div>

            <table class="identitas">
                <tr>
                    <td class="k">Nama</td><td class="t">:</td>
                    <td>{{ $mahasiswa->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="k">NIM</td><td class="t">:</td>
                    <td>{{ $mahasiswa->nim ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="k">Tempat Magang</td><td class="t">:</td>
                    <td>Dinas Komunikasi dan Informatika Kabupaten Magetan</td>
                </tr>
                <tr>
                    <td class="k">Bidang</td><td class="t">:</td>
                    <td>{{ $h['bidang'] }}</td>
                </tr>
                <tr>
                    <td class="k">Pembimbing</td><td class="t">:</td>
                    <td>{{ $pengajuan->pembimbing->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="k">Minggu ke-</td><td class="t">:</td>
                    <td>{{ $h['nomor'] }} ({{ $h['mulai']->translatedFormat('j F Y') }} &ndash; {{ $h['selesai']->translatedFormat('j F Y') }})</td>
                </tr>
            </table>

            <table class="tabel">
                <thead>
                    <tr>
                        <th class="k-no">No</th>
                        <th class="k-tanggal">Hari, Tanggal</th>
                        <th class="k-bidang">Bidang</th>
                        <th class="k-kegiatan">Kegiatan</th>
                        <th class="k-paraf">Paraf Pembimbing</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($h['entri'] as $e)
                        @php
                            $l = $e['logbook'];
                        @endphp
                        <tr class="baris">
                            <td class="tengah">{{ $loop->iteration }}.</td>
                            <td>{{ \Carbon\Carbon::parse($l->tanggal)->translatedFormat('l, j F Y') }}</td>
                            <td>
                                {{ $l->namaBidang() }}
                                @if($l->namaSeksi())
                                    <div class="kecil">{{ $l->namaSeksi() }}</div>
                                @endif
                            </td>
                            <td>
                                {!! nl2br(e($l->kegiatan)) !!}

                                @if($l->isRevisi() && $l->catatan_pembimbing)
                                    <div class="catatan">Catatan pembimbing: {{ $l->catatan_pembimbing }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="kecil">
                                    @if($l->isDisetujui())
                                        Disetujui
                                        @if($l->verifikator)
                                            <br>{{ $l->verifikator->name }}
                                        @endif
                                        @if($l->diverifikasi_pada)
                                            <br>{{ $l->diverifikasi_pada->translatedFormat('j M Y') }}
                                        @endif
                                    @elseif($l->isRevisi())
                                        Perlu revisi
                                    @else
                                        Menunggu verifikasi
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

</body>
</html>