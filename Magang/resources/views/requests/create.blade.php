@extends('layouts.app')

@section('title', 'Ajukan Permintaan Barang Antar Divisi')
@section('page-title', 'Ajukan Permintaan Barang')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Breadcrumb / Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Permintaan Barang Antar Divisi</h2>
            <p class="text-sm text-gray-500">Ajukan permohonan stok barang dari bidang/divisi lain di lingkungan Dishub</p>
        </div>
        <a href="{{ route('requests.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    {{-- Info Card --}}
    <div class="bg-blue-50/70 border border-blue-200 rounded-xl p-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="text-sm text-blue-900 leading-relaxed">
            <p class="font-semibold">Informasi Pengajuan</p>
            <p class="text-blue-700 mt-0.5">
                Permintaan ini diajukan oleh Divisi <strong>{{ auth()->user()->division?->name ?? 'Admin' }}</strong>.
                Pengelola dari divisi tujuan akan menerima notifikasi dan melakukan verifikasi ketersediaan stok sebelum menyetujui.
            </p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('requests.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Divisi Tujuan --}}
            <div>
                <label for="to_division_id" class="block text-sm font-semibold text-gray-700 mb-1">
                    Divisi Tujuan (Pemilik Barang) <span class="text-red-500">*</span>
                </label>
                <select id="to_division_id" name="to_division_id"
                        class="w-full border @error('to_division_id') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    <option value="">-- Pilih Divisi Tujuan --</option>
                    @foreach($targetDivisions as $div)
                        <option value="{{ $div->id }}" {{ old('to_division_id') == $div->id ? 'selected' : '' }}>
                            {{ $div->name }} ({{ $div->code }})
                        </option>
                    @endforeach
                </select>
                @error('to_division_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Barang --}}
            <div>
                <label for="barang_id" class="block text-sm font-semibold text-gray-700 mb-1">
                    Pilih Barang yang Diminta <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <select id="barang_id" name="barang_id" data-initial-barang="{{ old('barang_id') }}" disabled
                            class="w-full border @error('barang_id') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:bg-gray-100 disabled:cursor-not-allowed" required>
                        <option value="">-- Pilih divisi tujuan terlebih dahulu --</option>
                    </select>
                </div>
                @error('barang_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <p id="barang-status" class="text-xs text-gray-500 mt-1" aria-live="polite">
                    Pilih divisi tujuan untuk melihat barang dan stok yang tersedia.
                </p>
                <p id="stok-tersedia" class="hidden text-xs text-emerald-600 font-medium mt-1">
                    Stok tersedia di divisi tujuan: <span id="jumlah-stok" class="font-bold">0</span> unit
                </p>
            </div>

            {{-- Jumlah (Quantity) --}}
            <div>
                <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-1">
                    Jumlah / Volume <span class="text-red-500">*</span>
                </label>
                <div class="relative max-w-xs">
                    <input type="number" id="quantity" name="quantity" min="1"
                           value="{{ old('quantity', 1) }}"
                           class="w-full border @error('quantity') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                </div>
                @error('quantity')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alasan / Kebutuhan --}}
            <div>
                <label for="reason" class="block text-sm font-semibold text-gray-700 mb-1">
                    Alasan / Keperluan Permintaan <span class="text-red-500">*</span>
                </label>
                <textarea id="reason" name="reason" rows="4" placeholder="Jelaskan kebutuhan dan peruntukan barang ini secara rinci..."
                          class="w-full border @error('reason') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit & Cancel --}}
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <a href="{{ route('requests.index') }}"
                   class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const divisionSelect = document.getElementById('to_division_id');
    const barangSelect = document.getElementById('barang_id');
    const quantityInput = document.getElementById('quantity');
    const statusMessage = document.getElementById('barang-status');
    const availableStock = document.getElementById('stok-tersedia');
    const availableStockValue = document.getElementById('jumlah-stok');
    const catalogUrl = @json(route('requests.barang_by_divisi'));
    let initialBarangId = barangSelect.dataset.initialBarang;

    function updateSelectedStock() {
        const selectedOption = barangSelect.selectedOptions[0];
        const stock = Number(selectedOption?.dataset.stock || 0);

        availableStockValue.textContent = stock;
        availableStock.classList.toggle('hidden', stock < 1);
        quantityInput.max = stock > 0 ? stock : '';
        if (stock > 0 && Number(quantityInput.value) > stock) {
            quantityInput.value = stock;
        }
    }

    async function loadDivisionGoods() {
        barangSelect.replaceChildren(new Option('-- Pilih Barang --', ''));
        barangSelect.disabled = true;
        availableStock.classList.add('hidden');
        quantityInput.removeAttribute('max');

        if (!divisionSelect.value) {
            statusMessage.textContent = 'Pilih divisi tujuan untuk melihat barang dan stok yang tersedia.';
            return;
        }

        statusMessage.textContent = 'Memuat barang dari divisi tujuan...';

        try {
            const url = new URL(catalogUrl, window.location.origin);
            url.searchParams.set('division_id', divisionSelect.value);
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Gagal memuat daftar barang. Periksa akses Anda lalu coba lagi.');
            }

            const goods = await response.json();
            if (!Array.isArray(goods)) {
                throw new Error('Format daftar barang tidak valid.');
            }

            goods.forEach((item) => {
                const option = new Option(
                    `${item.nama_barang} (${item.kode_barang}) - Stok tersedia: ${item.stok_akhir}`,
                    item.id,
                );
                option.dataset.stock = item.stok_akhir;
                barangSelect.add(option);
            });

            barangSelect.disabled = goods.length === 0;
            statusMessage.textContent = goods.length > 0
                ? `${goods.length} barang tersedia di divisi tujuan.`
                : 'Tidak ada barang dengan stok tersedia di divisi ini.';

            if (initialBarangId && goods.some((item) => String(item.id) === initialBarangId)) {
                barangSelect.value = initialBarangId;
            }
            initialBarangId = '';
            updateSelectedStock();
        } catch (error) {
            barangSelect.replaceChildren(new Option('-- Daftar barang tidak dapat dimuat --', ''));
            statusMessage.textContent = error.message || 'Gagal memuat barang. Silakan coba lagi.';
        }
    }

    divisionSelect.addEventListener('change', () => {
        initialBarangId = '';
        loadDivisionGoods();
    });
    barangSelect.addEventListener('change', updateSelectedStock);

    if (divisionSelect.value) {
        loadDivisionGoods();
    }
});
</script>
@endsection
