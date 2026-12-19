<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laporan Stok Barang' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 24px;
            background: #ffffff;
        }

        .header-wrap {
            border-bottom: 3px solid #1d4f91;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }

        .topline {
            font-size: 10px;
            letter-spacing: 1.6px;
            color: #0b3d91;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .title-block {
            display: block;
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .subtitle {
            font-size: 11px;
            color: #475569;
            margin-top: 6px;
        }

        .meta-box {
            margin-top: 18px;
            width: 100%;
            border: 1px solid #dbe3ef;
            background: #f8fafc;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 11px;
            color: #334155;
        }

        .meta-box strong {
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            font-size: 10px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #0b3d91;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            background: #dbeafe;
            color: #1e3a8a;
            font-weight: bold;
        }

        .footer-total {
            margin-top: 22px;
            font-size: 12px;
            border-top: 2px solid #1d4f91;
            padding-top: 12px;
            text-align: right;
            font-weight: bold;
            color: #0f172a;
        }

        .footer-total span {
            color: #0b3d91;
        }
    </style>
</head>
<body>
    <div class="header-wrap">
        <div class="topline">Dinas Perhubungan Kota Banjarmasin</div>
        <div class="title-block">Laporan Stok Barang</div>
        <div class="subtitle">{{ $title ?? 'Dishub Kota Banjarmasin' }}</div>
    </div>

    <div class="meta-box">
        <strong>Tanggal Cetak:</strong> {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Bidang / Divisi:</strong> {{ auth()->user()->division ? auth()->user()->division->name : 'Semua Bidang (Admin Utama)' }}
    </div>

    @if(($view ?? 'stok') === 'stok')
    <table>
        <thead>
            <tr>
                <th style="width: 9%;">Kode</th>
                <th style="width: 22%;">Barang</th>
                <th style="width: 18%;">Kategori</th>
                <th style="width: 12%;" class="text-right">Harga Beli</th>
                <th style="width: 9%;" class="text-center">Stok</th>
                <th style="width: 12%;" class="text-center">Kondisi</th>
                <th style="width: 18%;" class="text-right">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $barang)
            <tr>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                <td class="text-right">{{ number_format($barang->harga_beli ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">{{ $barang->stok_akhir }}</td>
                <td class="text-center"><span class="badge">{{ $barang->kondisi }}</span></td>
                <td class="text-right">{{ number_format(($barang->stok_akhir * ($barang->harga_beli ?? 0)), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @elseif(($view ?? 'stok') === 'pembelian')
    <div class="meta-box" style="margin-top: 24px;">
        <strong>Riwayat Pembelian & Stok Masuk</strong>
    </div>

    <table style="margin-top: 12px;">
        <thead>
            <tr>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 9%;">Kode</th>
                <th style="width: 15%;">Barang</th>
                <th style="width: 12%;">Supplier</th>
                <th style="width: 24%;">Keterangan</th>
                <th style="width: 10%;" class="text-right">Harga Beli</th>
                <th style="width: 8%;" class="text-center">Jumlah</th>
                <th style="width: 10%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($riwayatPembelian as $item)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_masuk)->translatedFormat('d F Y') }}</td>
                <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                <td class="text-right">{{ number_format($item->harga_beli_saat_itu ?? 0, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td class="text-right">{{ number_format(($item->jumlah ?? 0) * ($item->harga_beli_saat_itu ?? 0), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="meta-box" style="margin-top: 24px;">
        <strong>Riwayat Stok Keluar</strong>
    </div>
    <table style="margin-top: 12px;">
        <thead>
            <tr>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 10%;">Kode</th>
                <th style="width: 17%;">Barang</th>
                <th style="width: 11%;">Alasan</th>
                <th style="width: 8%;" class="text-center">Jumlah</th>
                <th style="width: 11%;">Lokasi</th>
                <th style="width: 21%;">Keterangan</th>
                @if(auth()->user()->role === 'admin')
                <th style="width: 10%;">Pelaksana</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($riwayatStokKeluar as $item)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_keluar)->translatedFormat('d F Y') }}</td>
                <td>{{ $item->barang->kode_barang ?? '-' }}</td>
                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                <td>{{ ucfirst($item->alasan_keluar ?? '-') }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td>{{ $item->lokasi_pemasangan ?? '-' }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
                @if(auth()->user()->role === 'admin')
                <td>{{ $item->petugas->name ?? 'Akun tidak ditemukan' }}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if(($view ?? 'stok') === 'stok')
    <div class="footer-total">
        Total Nilai Keseluruhan: <span>Rp {{ number_format($totalNilai ?? 0, 0, ',', '.') }}</span>
    </div>
    @endif
</body>
</html>
