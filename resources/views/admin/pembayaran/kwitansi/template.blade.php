<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran - {{ $kwitansi->no_kwitansi }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .school-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .school-address {
            font-size: 10px;
            color: #666;
        }
        .kwitansi-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            text-decoration: underline;
        }
        .kwitansi-info {
            margin-bottom: 20px;
        }
        .info-row {
            margin-bottom: 5px;
            overflow: hidden;
        }
        .info-label {
            float: left;
            width: 150px;
            padding: 3px 0;
            font-weight: bold;
        }
        .info-colon {
            float: left;
            width: 20px;
            padding: 3px 0;
        }
        .info-value {
            margin-left: 170px;
            padding: 3px 0;
        }
        .payment-details {
            border: 1px solid #333;
            margin: 20px 0;
            padding: 15px;
        }
        .amount-box {
            border: 2px solid #333;
            padding: 10px;
            text-align: center;
            margin: 15px 0;
            background-color: #f9f9f9;
        }
        .amount-text {
            font-size: 14px;
            font-weight: bold;
        }
        .amount-words {
            font-style: italic;
            margin-top: 5px;
        }
        .signature-section {
            margin-top: 40px;
            overflow: hidden;
        }
        .signature-left, .signature-right {
            float: left;
            width: 48%;
            text-align: center;
        }
        .signature-left {
            margin-right: 4%;
        }
        .signature-space {
            height: 60px;
            border-bottom: 1px solid #333;
            margin: 20px 10px 5px 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            clear: both;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">{{ config('school.name') }}</div>
        <div class="school-address">
            {{ config('school.address') }}<br>
            Telp: {{ config('school.phone') }} | Email: {{ config('school.email') }}
        </div>
    </div>

    <div class="kwitansi-title">KWITANSI PEMBAYARAN</div>

    <div class="kwitansi-info">
        <div class="info-row clearfix">
            <div class="info-label">No. Kwitansi</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $kwitansi->no_kwitansi }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Tanggal</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->tanggal_bayar->format('d F Y') }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Nama Siswa</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->siswa->name }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">NIS/NISN</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->siswa->alumniProfile->nim ?? '-' }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Kelas/Jurusan</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->siswa->alumniProfile->jurusan ?? '-' }}</div>
        </div>
    </div>

    <div class="payment-details">
        <div class="info-row clearfix">
            <div class="info-label">Jenis Pembayaran</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->jenisPembayaran->nama_jenis }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Kategori</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->jenisPembayaran->kategori }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Metode Bayar</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->metode_bayar }}</div>
        </div>
        @if($pembayaran->no_referensi)
        <div class="info-row clearfix">
            <div class="info-label">No. Referensi</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $pembayaran->no_referensi }}</div>
        </div>
        @endif
    </div>

    <div class="amount-box">
        <div class="amount-text">
            JUMLAH YANG DIBAYAR: {{ $pembayaran->formatted_jumlah }}
        </div>
        <div class="amount-words">
            Terbilang: {{ ucwords($pembayaran->terbilang) }} Rupiah
        </div>
    </div>

    @if($pembayaran->catatan)
    <div style="margin: 15px 0;">
        <strong>Catatan:</strong> {{ $pembayaran->catatan }}
    </div>
    @endif

    <div class="signature-section clearfix">
        <div class="signature-left">
            <div>Yang Menerima,</div>
            <div class="signature-space"></div>
            <div>{{ $pembayaran->petugas->name }}</div>
            <div style="font-size: 10px;">Bendahara</div>
        </div>
        <div class="signature-right">
            <div>Yang Membayar,</div>
            <div class="signature-space"></div>
            <div>{{ $pembayaran->siswa->name }}</div>
            <div style="font-size: 10px;">Siswa/Mahasiswa</div>
        </div>
    </div>

    <div class="footer">
        <div>Kwitansi ini sah dan berlaku sebagai bukti pembayaran</div>
        <div>Dicetak pada: {{ $kwitansi->tanggal_cetak->format('d F Y H:i:s') }}</div>
    </div>
</body>
</html>

@php
function terbilang($angka) {
    $angka = abs($angka);
    $baca = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $terbilang = "";
    
    if ($angka < 12) {
        $terbilang = " " . $baca[$angka];
    } else if ($angka < 20) {
        $terbilang = terbilang($angka - 10) . " belas";
    } else if ($angka < 100) {
        $terbilang = terbilang($angka / 10) . " puluh" . terbilang($angka % 10);
    } else if ($angka < 200) {
        $terbilang = " seratus" . terbilang($angka - 100);
    } else if ($angka < 1000) {
        $terbilang = terbilang($angka / 100) . " ratus" . terbilang($angka % 100);
    } else if ($angka < 2000) {
        $terbilang = " seribu" . terbilang($angka - 1000);
    } else if ($angka < 1000000) {
        $terbilang = terbilang($angka / 1000) . " ribu" . terbilang($angka % 1000);
    } else if ($angka < 1000000000) {
        $terbilang = terbilang($angka / 1000000) . " juta" . terbilang($angka % 1000000);
    } else if ($angka < 1000000000000) {
        $terbilang = terbilang($angka / 1000000000) . " milyar" . terbilang(fmod($angka, 1000000000));
    } else if ($angka < 1000000000000000) {
        $terbilang = terbilang($angka / 1000000000000) . " trilyun" . terbilang(fmod($angka, 1000000000000));
    }
    
    return $terbilang;
}
@endphp
