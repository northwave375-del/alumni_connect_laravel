<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran Alumni</title>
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
        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            text-decoration: underline;
        }
        .receipt-info {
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
            margin: 20px 0;
            text-align: center;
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

    <div class="receipt-title">KWITANSI PEMBAYARAN ALUMNI</div>

    <div class="receipt-info">
        <div class="info-row clearfix">
            <div class="info-label">No. Kwitansi</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->receipt_number }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Tanggal</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->payment_date ? $alumniPayment->payment_date->format('d F Y') : now()->format('d F Y') }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Nama Alumni</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->alumni->name }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Email</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->alumni->email }}</div>
        </div>
        @if($alumniPayment->alumni->alumniProfile)
        <div class="info-row clearfix">
            <div class="info-label">NIM</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->alumni->alumniProfile->nim ?? '-' }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Jurusan</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->alumni->alumniProfile->jurusan ?? '-' }}</div>
        </div>
        @endif
    </div>

    <div class="payment-details">
        <div class="info-row clearfix">
            <div class="info-label">Tipe Pembayaran</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->payment_type }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Deskripsi</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->description }}</div>
        </div>
        <div class="info-row clearfix">
            <div class="info-label">Metode Bayar</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->payment_method }}</div>
        </div>
        @if($alumniPayment->reference_number)
        <div class="info-row clearfix">
            <div class="info-label">No. Referensi</div>
            <div class="info-colon">:</div>
            <div class="info-value">{{ $alumniPayment->reference_number }}</div>
        </div>
        @endif
    </div>

    <div class="amount-box">
        <div class="amount-text">
            JUMLAH YANG DIBAYAR: {{ $alumniPayment->formatted_amount }}
        </div>
        <div class="amount-words">
            Terbilang: {{ ucwords($alumniPayment->terbilang) }} Rupiah
        </div>
    </div>

    @if($alumniPayment->notes)
    <div style="margin: 15px 0;">
        <strong>Catatan:</strong> {{ $alumniPayment->notes }}
    </div>
    @endif

    <div class="signature-section clearfix">
        <div class="signature-left">
            <div>Yang Menerima,</div>
            <div class="signature-space"></div>
            <div>{{ $alumniPayment->processedBy->name ?? 'Admin' }}</div>
            <div style="font-size: 10px;">Bendahara</div>
        </div>
        <div class="signature-right">
            <div>Yang Membayar,</div>
            <div class="signature-space"></div>
            <div>{{ $alumniPayment->alumni->name }}</div>
            <div style="font-size: 10px;">Alumni</div>
        </div>
    </div>

    <div class="footer">
        <div>Kwitansi ini sah dan berlaku sebagai bukti pembayaran</div>
        <div>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</div>
        <div>{{ config('school.system_name') }}</div>
    </div>
</body>
</html>
