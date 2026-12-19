<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Serah Terima (BAST) - {{ $stokMasuk->no_bast ?? 'BAST-'.$stokMasuk->id }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .kop-surat h3 {
            font-size: 13pt;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-surat h2 {
            font-size: 15pt;
            margin: 2px 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-surat p {
            font-size: 9pt;
            margin: 0;
            font-style: italic;
        }
        .title-doc {
            text-align: center;
            margin-bottom: 20px;
        }
        .title-doc h4 {
            font-size: 12pt;
            text-decoration: underline;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .title-doc p {
            font-size: 10pt;
            margin: 2px 0;
        }
        table.detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table.detail-table th, table.detail-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 10pt;
        }
        table.detail-table th {
            background-color: #f0f0f0;
            text-align: center;
            font-weight: bold;
        }
        .ttd-grid {
            margin-top: 40px;
            width: 100%;
        }
        .ttd-box {
            width: 45%;
            float: left;
            text-align: center;
        }
        .ttd-box-right {
            width: 45%;
            float: right;
            text-align: center;
        }
        .clear { clear: both; }
    </style>
</head>
<body>

<div class="kop-surat">
    <h3>PEMERINTAH KOTA BANJARMASIN</h3>
    <h2>DINAS PERHUBUNGAN</h2>
    <p>Jl. Karya Bakti No. 1, Kertak Baru Ulu, Kec. Banjarmasin Barat, Kota Banjarmasin, Kalimantan Selatan 70111</p>
</div>

<div class="title-doc">
    <h4>BERITA ACARA SERAH TERIMA BARANG (BAST)</h4>
    <p>Nomor BAST: <strong>{{ $stokMasuk->no_bast ?? 'BAST/DISHUB/'.date('Y').'/'.$stokMasuk->id }}</strong></p>
</div>

<p>Pada hari ini, tanggal <strong>{{ \Carbon\Carbon::parse($stokMasuk->tanggal_masuk)->locale('id')->isoFormat('D MMMM Y') }}</strong>, telah dilakukan serah terima penerimaan barang inventaris bidang Lalu Lintas Dinas Perhubungan Kota Banjarmasin dengan rincian sebagai berikut:</p>

<table style="width: 100%; margin: 10px 0; font-size: 10pt;">
    <tr>
        <td style="width: 25%;"><strong>Pemasok / Supplier</strong></td>
        <td style="width: 3%;">:</td>
        <td>{{ $stokMasuk->supplier->nama_supplier ?? 'Pemasok Langsung / Pengadaan Khusus' }}</td>
    </tr>
    <tr>
        <td><strong>Sumber Dana</strong></td>
        <td>:</td>
        <td>{{ $stokMasuk->sumber_dana ?? 'APBD Kota Banjarmasin' }}</td>
    </tr>
    <tr>
        <td><strong>Petugas Penerima</strong></td>
        <td>:</td>
        <td>{{ $stokMasuk->user->name ?? 'Petugas Gudang Dishub' }}</td>
    </tr>
</table>

<table class="detail-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 15%;">Kode Barang</th>
            <th>Nama Barang</th>
            <th style="width: 12%;">Satuan</th>
            <th style="width: 10%;">Jumlah</th>
            <th style="width: 18%;">Harga Beli / Unit</th>
            <th style="width: 20%;">Total Harga</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;">1</td>
            <td style="text-align: center;">{{ $stokMasuk->barang->kode_barang }}</td>
            <td>{{ $stokMasuk->barang->nama_barang }}</td>
            <td style="text-align: center;">{{ $stokMasuk->barang->satuan->nama_satuan ?? 'Unit' }}</td>
            <td style="text-align: center; font-weight: bold;">{{ number_format($stokMasuk->jumlah) }}</td>
            <td style="text-align: right;">Rp {{ number_format($stokMasuk->harga_beli_saat_itu, 0, ',', '.') }}</td>
            <td style="text-align: right; font-weight: bold;">Rp {{ number_format($stokMasuk->harga_beli_saat_itu * $stokMasuk->jumlah, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<p>Demikian Berita Acara Serah Terima (BAST) ini dibuat dalam keadaan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

<div class="ttd-grid">
    <div class="ttd-box">
        <p>Yang Menyerahkan,<br><strong>{{ $stokMasuk->supplier->nama_supplier ?? 'Penyedia / Supplier' }}</strong></p>
        <br><br><br>
        <p>( .................................................... )</p>
    </div>

    <div class="ttd-box-right">
        <p>Banjarmasin, {{ \Carbon\Carbon::parse($stokMasuk->tanggal_masuk)->locale('id')->isoFormat('D MMMM Y') }}<br>Yang Menerima,</p>
        <br><br><br>
        <p><strong><u>{{ $stokMasuk->user->name ?? 'Petugas Gudang' }}</u></strong><br>NIP/NIPPPK. ....................................</p>
    </div>
    <div class="clear"></div>
</div>

</body>
</html>
