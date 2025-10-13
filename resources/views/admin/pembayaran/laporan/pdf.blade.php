<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembayaran Siswa</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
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
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .school-address {
            font-size: 9px;
            color: #666;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .report-period {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-bottom: 20px;
        }
        .summary-section {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
        }
        .summary-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-row {
            display: table-row;
        }
        .summary-label {
            display: table-cell;
            width: 60%;
            padding: 3px 0;
            border-bottom: 1px dotted #ccc;
        }
        .summary-value {
            display: table-cell;
            width: 40%;
            padding: 3px 0;
            text-align: right;
            border-bottom: 1px dotted #ccc;
            font-weight: bold;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 9px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
        }
        .data-table th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        .status-lunas {
            color: #059669;
            font-weight: bold;
        }
        .status-belum-lunas {
            color: #dc2626;
            font-weight: bold;
        }
        .status-cicilan {
            color: #d97706;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
        .signature-section {
            margin-top: 40px;
            display: table;
            width: 100%;
        }
        .signature-left, .signature-right {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }
        .signature-space {
            height: 50px;
            border-bottom: 1px solid #333;
            margin: 15px 10px 5px 10px;
        }
        .page-break {
            page-break-before: always;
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

    <div class="report-title">LAPORAN PEMBAYARAN SISWA</div>
    <div class="report-period">
        Periode: {{ \Carbon\Carbon::parse($tanggalDari)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSampai)->format('d F Y') }}
    </div>

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-title">RINGKASAN PEMBAYARAN</div>
        <div class="summary-grid">
            <div class="summary-row">
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ number_format($summary['total_transaksi']) }} transaksi</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">Total Nominal Keseluruhan</div>
                <div class="summary-value">Rp {{ number_format($summary['total_nominal'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">Total Pembayaran Lunas</div>
                <div class="summary-value">Rp {{ number_format($summary['total_lunas'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">Total Belum Lunas</div>
                <div class="summary-value">Rp {{ number_format($summary['total_belum_lunas'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">Total Cicilan</div>
                <div class="summary-value">Rp {{ number_format($summary['total_cicilan'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Detail Transactions -->
    <div class="summary-title">DETAIL TRANSAKSI PEMBAYARAN</div>
    
    @if($pembayaran->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="12%">Tanggal</th>
                    <th width="20%">Nama Siswa</th>
                    <th width="25%">Jenis Pembayaran</th>
                    <th width="15%">Jumlah</th>
                    <th width="10%">Status</th>
                    <th width="10%">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembayaran as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->tanggal_bayar->format('d/m/Y') }}</td>
                        <td>{{ $item->siswa->name }}</td>
                        <td>{{ $item->jenisPembayaran->nama_jenis }}</td>
                        <td style="text-align: right;">{{ $item->formatted_jumlah }}</td>
                        <td style="text-align: center;">
                            <span class="status-{{ strtolower(str_replace(' ', '-', $item->status)) }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->petugas->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 20px; color: #666;">
            Tidak ada data transaksi untuk periode yang dipilih
        </div>
    @endif

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-left">
            <div>Mengetahui,</div>
            <div>Kepala Sekolah</div>
            <div class="signature-space"></div>
            <div>{{ config('school.officials.principal.name') }}</div>
            <div style="font-size: 9px;">NIP. {{ config('school.officials.principal.nip') }}</div>
        </div>
        <div class="signature-right">
            <div>{{ \Carbon\Carbon::now()->format('d F Y') }}</div>
            <div>Bendahara Sekolah</div>
            <div class="signature-space"></div>
            <div>{{ config('school.officials.treasurer.name') }}</div>
            <div style="font-size: 9px;">NIP. {{ config('school.officials.treasurer.nip') }}</div>
        </div>
    </div>

    <div class="footer">
        <div>Laporan ini dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</div>
        <div>{{ config('school.system_name') }}</div>
    </div>
</body>
</html>
