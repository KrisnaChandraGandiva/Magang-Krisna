@extends('layouts.app')
@section('title', 'Laporan & Ekspor')
@section('page-title', 'Laporan & Ekspor')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <form method="GET" action="{{ route('laporan.index') }}" class="report-filter-form grid gap-3 md:grid-cols-[repeat(14,minmax(0,1fr))] items-end">
            @if(auth()->user()->isAdminUtama() && $divisions->count() > 0)
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Divisi / Bidang</label>
                <select name="division_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                <select name="kategori_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Lokasi</label>
                <select name="lokasi_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" {{ request('lokasi_id') == $lokasi->id ? 'selected' : '' }}>{{ $lokasi->nama_gudang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Kondisi</label>
                <select name="kondisi" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach(['Baik','Rusak Ringan','Rusak Berat','Hilang'] as $kondisi)
                        <option value="{{ $kondisi }}" {{ request('kondisi') == $kondisi ? 'selected' : '' }}>{{ $kondisi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-gray-500 mb-1">Riwayat</label>
                <select name="view" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="stok" {{ $view === 'stok' ? 'selected' : '' }}>Laporan Stok Barang</option>
                    <option value="pembelian" {{ $view === 'pembelian' ? 'selected' : '' }}>Pembelian / Stok Masuk</option>
                    <option value="keluar" {{ $view === 'keluar' ? 'selected' : '' }}>Riwayat Stok Keluar</option>
                    <option value="semua" {{ $view === 'semua' ? 'selected' : '' }}>Semua Laporan</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="md:col-span-full md:col-start-1">
                <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Spesifik</label>
                <div id="tanggal-pilihan" class="flex flex-wrap items-center gap-2 max-w-3xl">
                    @forelse($selectedDates as $selectedDate)
                        <input type="date" name="tanggal[]" value="{{ $selectedDate }}" class="w-[220px] max-w-full shrink-0 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @empty
                        <input type="date" name="tanggal[]" class="w-[220px] max-w-full shrink-0 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @endforelse
                </div>
                <button type="button" id="tambah-tanggal" class="mt-2 text-xs font-medium text-blue-700 hover:text-blue-900">+ Tambah tanggal lain</button>
                <p class="mt-1 text-xs text-gray-400">Pilih satu atau beberapa tanggal.</p>
            </div>
            <div class="md:col-span-full flex justify-end items-center gap-2">
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2 rounded-lg text-sm font-medium">Filter</button>
                <a href="{{ route('laporan.index') }}" class="text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-sm font-medium">Reset</a>
                <details class="relative">
                    <summary class="list-none cursor-pointer bg-slate-700 hover:bg-slate-800 text-white px-5 py-2 rounded-lg text-sm font-medium select-none whitespace-nowrap">
                        Ekspor
                    </summary>
                    <div class="absolute right-0 z-10 mt-2 w-52 rounded-xl border border-gray-200 bg-white shadow-lg overflow-hidden">
                        <a href="{{ route('laporan.export-pdf', request()->query()) }}" class="block px-4 py-2.5 text-sm text-red-700 hover:bg-red-50">PDF</a>
                        <a href="{{ route('laporan.export-excel', request()->query()) }}" class="block px-4 py-2.5 text-sm text-emerald-700 hover:bg-emerald-50">Excel</a>
                    </div>
                </details>
            </div>
        </form>
    </div>

    @if(in_array($view, ['stok', 'semua'], true))
    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wide text-gray-400">Total Barang</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ $barangs->count() }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wide text-gray-400">Total Stok</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ $barangs->sum('stok_akhir') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs uppercase tracking-wide text-gray-400">Total Nilai</p>
            <p class="mt-2 text-3xl font-bold text-gray-800">{{ number_format($totalNilai ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>
    @endif

    @if(in_array($view, ['stok', 'semua'], true))
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Laporan Stok Barang</h3>
            <span class="text-xs text-gray-500">Data persediaan barang</span>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kode</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Barang</th>
                    @if(auth()->user()->isAdminUtama())
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Divisi</th>
                    @endif
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kategori</th>
                    <th class="px-6 py-3.5 text-right font-semibold text-gray-600">Harga Beli</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Stok</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Kondisi</th>
                    <th class="px-6 py-3.5 text-right font-semibold text-gray-600">Nilai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($barangs as $barang)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-gray-700">{{ $barang->kode_barang }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $barang->nama_barang }}</td>
                    @if(auth()->user()->isAdminUtama())
                    <td class="px-6 py-4 text-gray-600">
                        <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-blue-50 text-blue-700">
                            {{ $barang->division?->name ?? '–' }}
                        </span>
                    </td>
                    @endif
                    <td class="px-6 py-4 text-gray-600">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                    <td class="px-6 py-4 text-right text-gray-700">{{ number_format($barang->harga_beli ?? 0, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $barang->stok_akhir }}</td>
                    <td class="px-6 py-4 text-center"><span class="bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ $barang->kondisi }}</span></td>
                    <td class="px-6 py-4 text-right text-gray-700">{{ number_format(($barang->stok_akhir * ($barang->harga_beli ?? 0)), 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="{{ auth()->user()->isAdminUtama() ? 8 : 7 }}" class="px-6 py-12 text-center text-gray-400">Belum ada data untuk laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    @if(in_array($view, ['pembelian', 'semua'], true))

    <div id="riwayat-pembelian" class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Pembelian & Stok Masuk</h3>
            <span class="text-xs text-gray-500">Urut berdasarkan tanggal stok masuk</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Tanggal</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kode</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Barang</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Supplier</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Keterangan</th>
                        <th class="px-6 py-3.5 text-right font-semibold text-gray-600">Harga Beli</th>
                        <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Jumlah</th>
                        <th class="px-6 py-3.5 text-right font-semibold text-gray-600">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($riwayatPembelian as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 text-gray-700">{{ \Illuminate\Support\Carbon::parse($item->tanggal_masuk)->translatedFormat('d F Y') }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $item->barang->kode_barang ?? '-' }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $item->barang->nama_barang ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->keterangan ?? '-' }}</td>
                        <td class="px-6 py-4 text-right text-gray-700">Rp {{ number_format($item->harga_beli_saat_itu ?? 0, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center text-gray-700">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-right text-gray-700">Rp {{ number_format(($item->jumlah ?? 0) * ($item->harga_beli_saat_itu ?? 0), 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-6 py-12 text-center text-gray-400">Belum ada riwayat stok masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(in_array($view, ['keluar', 'semua'], true))
    <div id="riwayat-stok-keluar" class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Stok Keluar</h3>
            <span class="text-xs text-gray-500">Urut berdasarkan tanggal pengeluaran</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Tanggal</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kode</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Barang</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Alasan</th>
                        <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Jumlah</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Lokasi Pemasangan</th>
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Keterangan</th>
                        @if(auth()->user()->role === 'admin')
                        <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Pelaksana</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($riwayatStokKeluar as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 text-gray-700">{{ \Illuminate\Support\Carbon::parse($item->tanggal_keluar)->translatedFormat('d F Y') }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $item->barang->kode_barang ?? '-' }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $item->barang->nama_barang ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ ucfirst($item->alasan_keluar ?? '-') }}</td>
                        <td class="px-6 py-4 text-center text-gray-700">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->lokasi_pemasangan ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->keterangan ?? '-' }}</td>
                        @if(auth()->user()->role === 'admin')
                        <td class="px-6 py-4 text-gray-600">{{ $item->petugas->name ?? 'Akun tidak ditemukan' }}</td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="px-6 py-12 text-center text-gray-400">Belum ada riwayat stok keluar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('tambah-tanggal')?.addEventListener('click', function () {
        const container = document.getElementById('tanggal-pilihan');
        const input = document.createElement('input');
        input.type = 'date';
        input.name = 'tanggal[]';
        input.className = 'w-[220px] max-w-full shrink-0 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500';
        container.appendChild(input);
    });
</script>
@endsection
