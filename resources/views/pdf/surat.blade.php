<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan RT 26 — {{ $surat->nomor_surat }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 20px 30px;
            color: #000;
            line-height: 1.5;
        }

        /* ===== KOP SURAT ===== */
        .kop-surat {
            text-align: center;
            position: relative;
            margin-bottom: 20px;
        }

        .kop-title-large {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 1px;
        }

        .kop-title-medium {
            font-size: 15px;
            font-weight: bold;
            margin: 2px 0 0 0;
        }

        .kop-subtitle {
            font-size: 12px;
            margin: 4px 0 0 0;
            font-style: italic;
        }

        .double-line {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 3px;
            margin-top: 10px;
            margin-bottom: 25px;
        }

        /* ===== SURAT BODY ===== */
        .surat-title-block {
            text-align: center;
            margin-bottom: 30px;
        }

        .surat-title {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .surat-number {
            font-size: 13px;
            margin: 5px 0 0 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .opening-text, .closing-text {
            font-size: 14px;
            text-align: justify;
            text-indent: 40px;
            margin-bottom: 15px;
        }

        /* ===== TABLES ===== */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 25px 0;
        }

        .data-table td {
            padding: 6px 4px;
            vertical-align: top;
            font-size: 14px;
        }

        .data-table .label {
            width: 32%;
            color: #333;
        }

        .data-table .col-separator {
            width: 3%;
            text-align: center;
        }

        .data-table .value {
            width: 65%;
            font-weight: bold;
        }

        /* ===== TTE BOX ===== */
        .tte-container {
            width: 100%;
            margin-top: 50px;
            border-top: 1px dashed #ccc;
            padding-top: 20px;
        }

        .tte-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tte-table td {
            vertical-align: top;
        }

        .tte-details-cell {
            width: 70%;
            padding-right: 20px;
        }

        .tte-qr-cell {
            width: 30%;
            text-align: right;
        }

        .tte-title {
            font-size: 12px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tte-description {
            font-size: 11px;
            color: #555;
            line-height: 1.4;
            text-align: justify;
        }

        .tte-qr-img {
            border: 1px solid #ddd;
            padding: 3px;
            background: #fff;
            width: 90px;
            height: 90px;
        }
        
        .tte-date {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            margin-top: 6px;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <h2 class="kop-title-large">PENGURUS RUKUN TETANGGA (RT) 26</h2>
        <h3 class="kop-title-medium">KELURAHAN SIRA ONLINE, KECAMATAN MODERN DIGITAL</h3>
        <p class="kop-subtitle">Sekretariat: Jl. Raya RT 26 No. 1, Kota Administrasi SIRA, Indonesia</p>
    </div>

    {{-- Garis Ganda Pemisah --}}
    <div class="double-line"></div>

    {{-- JUDUL SURAT --}}
    <div class="surat-title-block">
        <h4 class="surat-title">SURAT KETERANGAN PENGANTAR</h4>
        <p class="surat-number">Nomor: {{ $surat->nomor_surat }}</p>
    </div>

    {{-- ISI SURAT --}}
    <p class="opening-text">
        Yang bertanda tangan di bawah ini, Pengurus Rukun Tetangga (RT) 26 Kelurahan Sira Online, Kecamatan Modern Digital, dengan ini menerangkan bahwa warga di bawah ini:
    </p>

    {{-- IDENTITAS WARGA --}}
    <table class="data-table">
        <tr>
            <td class="label">Nama Lengkap</td>
            <td class="col-separator">:</td>
            <td class="value">{{ $surat->user->name }}</td>
        </tr>
        <tr>
            <td class="label">Nomor Induk Kependudukan</td>
            <td class="col-separator">:</td>
            <td class="value" style="font-family: monospace; font-size: 14.5px;">{{ $surat->user->nik }}</td>
        </tr>
        <tr>
            <td class="label">Status Kependudukan</td>
            <td class="col-separator">:</td>
            <td class="value">Warga RT 26</td>
        </tr>
    </table>

    <p class="opening-text">
        Adalah benar merupakan warga dilingkungan Rukun Tetangga (RT) 26 dan yang bersangkutan telah mengajukan permohonan resmi <strong>Surat Keterangan {{ $surat->jenis_surat }}</strong> dengan rincian parameter terstruktur sebagai berikut:
    </p>

    {{-- PARAMETER DETAIL --}}
    <table class="data-table" style="border: 1px solid #ddd; background: #fafafa; margin-bottom: 30px;">
        @foreach($surat->keperluan_detail as $key => $value)
            <tr>
                <td class="label" style="padding: 8px 12px; font-weight: bold; color: #555; text-transform: uppercase; font-size: 11px;">{{ $key }}</td>
                <td class="col-separator" style="padding: 8px 0;">:</td>
                <td class="value" style="padding: 8px 12px; color: #111;">{!! nl2br(e($value)) !!}</td>
            </tr>
        @endforeach
    </table>

    <p class="closing-text">
        Demikian surat keterangan pengantar ini diberikan kepada yang bersangkutan untuk dipergunakan sebagaimana mestinya dan agar pihak yang berkepentingan dapat maklum adanya.
    </p>

    {{-- TTE SECTION --}}
    <div class="tte-container">
        <table class="tte-table">
            <tr>
                <td class="tte-details-cell">
                    <p class="tte-title"><i class="bi bi-shield-fill-check"></i> Tanda Tangan Elektronik Resmi (TTE)</p>
                    <p class="tte-description">
                        Dokumen ini diterbitkan secara sah dan ditandatangani secara elektronik (TTE) oleh <strong>Ketua RT 26</strong> menggunakan Sistem Informasi Administrasi RT (SIRA) terintegrasi. Dokumen ini dilindungi secara hukum dan dapat diverifikasi validitas datanya secara publik dengan memindai QR Code di samping melalui kamera ponsel pintar Anda.
                    </p>
                    <div class="tte-date">
                        Diterbitkan pada: {{ $surat->updated_at->format('d F Y, H:i') }} WIB
                    </div>
                </td>
                <td class="tte-qr-cell">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode(route('surat.show', $surat->id)) }}&color=000000" class="tte-qr-img" alt="QR Code TTE">
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
