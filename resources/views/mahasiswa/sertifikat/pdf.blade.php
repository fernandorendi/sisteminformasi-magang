<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Magang - {{ $pengajuan->mahasiswa->user->name ?? '' }}</title>

    <style>
        @page { size: A4 landscape; margin: 0; }
    </style>

    <link rel="stylesheet" href="{{ public_path('css/sertifikat.css') }}">
</head>
<body>

    <img class="bg-sertifikat" src="{{ public_path('images/bg-sertifikat.png') }}" alt="">

    <div class="logo logo-left">
        <img src="{{ public_path('images/logo-magetan.png') }}" alt="Logo Magetan">
    </div>

    <div class="logo logo-right">
        <img src="{{ public_path('images/logo-kominfo.png') }}" alt="Logo Diskominfo">
    </div>

    <div class="content">
        <div class="title">SERTIFIKAT</div>

        <div class="intro">Dengan ini menyatakan bahwa:</div>

        <div class="nama">{{ $pengajuan->mahasiswa->user->name ?? '-' }}</div>
        <div class="garis"></div>

        <div class="isi">
            Telah melaksanakan dengan baik<br>
            Kegiatan Praktik Kerja Lapangan di Dinas Komunikasi dan Informatika<br>
            Kabupaten Magetan yang diselenggarakan pada tanggal<br>
            <strong>
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d F Y') }}
                sampai dengan
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d F Y') }}
            </strong>
        </div>
    </div>

    <div class="ttd-wrap">
        <div class="ttd-tanggal">Magetan, {{ now()->translatedFormat('d F Y') }}</div>
        <div class="ttd-nama">{{ config('sertifikat.nama_pejabat', 'Cahaya Wijaya, S.STP., M.Si.') }}</div>
        <div class="ttd-jabatan">{{ config('sertifikat.jabatan_pejabat', 'Kepala Dinas Kominfo Kabupaten Magetan') }}</div>
    </div>

</body>
</html>