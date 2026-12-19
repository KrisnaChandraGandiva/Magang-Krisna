<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Label Stiker Barcode Barang - Dishub Kota Banjarmasin</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8mm;
        }
        .label-card {
            border: 1.5px dashed #000;
            border-radius: 6px;
            padding: 8px;
            box-sizing: border-box;
            text-align: center;
            page-break-inside: avoid;
            background: #fff;
        }
        .header-title {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            color: #0f4c81;
            border-b: 1px solid #ddd;
            padding-bottom: 2px;
        }
        .item-title {
            font-size: 9pt;
            font-weight: bold;
            margin: 4px 0 2px 0;
            color: #111;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .barcode-box {
            margin: 6px 0;
        }
        .barcode-box img {
            max-height: 38px;
            max-width: 90%;
        }
        .qr-box {
            display: inline-block;
            margin-top: 4px;
        }
        .qr-box svg {
            width: 55px;
            height: 55px;
        }
        .item-code {
            font-family: monospace;
            font-size: 9pt;
            font-weight: font-bold;
            letter-spacing: 1px;
            margin-top: 2px;
        }
        .no-print {
            background: #0f4c81;
            color: #fff;
            padding: 12px 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-print {
            background: #f4c75d;
            color: #0a2341;
            border: none;
            padding: 8px 18px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn-print">&#128438; CETAK LABEL STIKER SEKARANG</button>
    <span style="margin-left: 15px; font-size: 12px; color: #cfe1f5;">
        Pastikan ukuran kertas printer diset ke A4 atau Ukuran Stiker khusus.
    </span>
</div>

<div class="grid-container">
    @foreach($barangs as $barang)
    <div class="label-card">
        <div class="header-title">DISHUB BANJARMASIN</div>
        <div class="item-title">{{ $barang->nama_barang }}</div>

        <div class="barcode-box">
            @if($barang->barcode_base64)
                <img src="{{ $barang->barcode_base64 }}" alt="Barcode {{ $barang->kode_barang }}">
            @else
                <div class="qr-box">{!! $barang->qr_code_svg !!}</div>
            @endif
        </div>

        <div class="item-code">{{ $barang->barcode ?? $barang->kode_barang }}</div>
    </div>
    @endforeach
</div>

</body>
</html>
