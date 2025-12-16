<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: sans-serif;
            padding: 30px;
            font-size: 14px;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .ttd {
            text-align: right;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <h3>SURAT KETERANGAN {{ strtoupper($surat->jenis_surat) }}</h3>

    <p>Nomor: <strong>{{ $surat->nomor_surat }}</strong></p>

    <p>Dengan ini Ketua RT 26 menerangkan bahwa pemohon atas nama:</p>

    {{-- Kamu bisa desain sendiri data Nama jika nanti tabel user sudah lengkap --}}

    <p>Keperluan: {{ $surat->keperluan }}</p>

    <div class="ttd">
        Ketua RT 26<br><br>
        <img src="{{ public_path('images/ttd_rt.png') }}" width="120"><br>
        (Irsan Sukendar)
    </div>

</body>
</html>
