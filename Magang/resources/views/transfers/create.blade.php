@extends('layouts.app')

@section('title', 'Mutasi / Transfer Barang Antar Divisi')
@section('page-title', 'Transfer Barang Antar Divisi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Breadcrumb / Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Transfer Barang Antar Divisi</h2>
            <p class="text-sm text-gray-500">Pindahkan aset/stok barang secara langsung dari satu bidang ke bidang lain (Hak Khusus Admin Utama)</p>
        </div>
        <a href="{{ route('transfers.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    {{-- Alert --}}
    <div class="bg-amber-50/80 border border-amber-200 rounded-xl p-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <div class="text-sm text-amber-900 leading-relaxed">
            <p class="font-semibold">Perhatian</p>
            <p class="text-amber-800 mt-0.5">
                Proses transfer ini akan langsung memindahkan kepemilikan dan stok barang ke divisi penerima, serta tercatat di Log Aktivitas resmi Dishub.
            </p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6" x-data="transferForm()">
        <form action="{{ route('transfers.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Divisi Asal --}}
            <div>
                <label for="from_division_id" class="block text-sm font-semibold text-gray-700 mb-1">
                    Divisi Asal (Pemilik Aset Saat Ini) <span class="text-red-500">*</span>
                </label>
                <select id="from_division_id" name="from_division_id" x-model="fromDivision" @change="onFromDivisionChange()"
                        class="w-full border @error('from_division_id') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    <option value="">-- Pilih Divisi Asal --</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}" {{ old('from_division_id') == $div->id ? 'selected' : '' }}>
                            {{ $div->name }} ({{ $div->code }})
                        </option>
                    @endforeach
                </select>
                @error('from_division_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilih Barang --}}
            <div>
                <label for="barang_id" class="block text-sm font-semibold text-gray-700 mb-1">
                    Barang yang Dipindahkan <span class="text-red-500">*</span>
                </label>
                <select id="barang_id" name="barang_id" x-model="selectedBarangId" @change="updateSelectedBarang()"
                        :disabled="!fromDivision || filteredBarangs.length === 0"
                        class="w-full border @error('barang_id') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:bg-gray-100 disabled:cursor-not-allowed" required>
                    <option value="" x-text="!fromDivision ? '-- Pilih Divisi Asal terlebih dahulu --' : (filteredBarangs.length === 0 ? '-- Tidak ada barang dengan stok di divisi ini --' : '-- Pilih Barang --')"></option>
                    <template x-for="b in filteredBarangs" :key="b.id">
                        <option :value="b.id" x-text="`${b.nama_barang} (${b.kode_barang}) - Tersedia: ${b.stok_akhir}`"></option>
                    </template>
                </select>
                @error('barang_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <p x-show="maxStock > 0" class="text-xs text-emerald-600 font-medium mt-1">
                    ✓ Stok siap dipindahkan: <span class="font-bold" x-text="maxStock"></span> unit
                </p>
            </div>

            {{-- Divisi Tujuan --}}
            <div>
                <label for="to_division_id" class="block text-sm font-semibold text-gray-700 mb-1">
                    Divisi Tujuan (Penerima) <span class="text-red-500">*</span>
                </label>
                <select id="to_division_id" name="to_division_id" x-model="toDivision"
                        :disabled="!fromDivision"
                        class="w-full border @error('to_division_id') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:bg-gray-100 disabled:cursor-not-allowed" required>
                    <option value="">-- Pilih Divisi Tujuan --</option>
                    <template x-for="d in availableTargetDivisions" :key="d.id">
                        <option :value="d.id" x-text="`${d.name} (${d.code})`"></option>
                    </template>
                </select>
                @error('to_division_id')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jumlah (Quantity) --}}
            <div>
                <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-1">
                    Jumlah Barang yang Dipindahkan <span class="text-red-500">*</span>
                </label>
                <div class="relative max-w-xs">
                    <input type="number" id="quantity" name="quantity" min="1" :max="maxStock > 0 ? maxStock : null"
                           value="{{ old('quantity', 1) }}"
                           class="w-full border @error('quantity') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                </div>
                @error('quantity')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan Transfer --}}
            <div>
                <label for="notes" class="block text-sm font-semibold text-gray-700 mb-1">
                    Catatan / Nomor Berita Acara Serah Terima (BAST)
                </label>
                <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Berdasarkan Nota Dinas No. 021/Dishub/2026 tanggal 12 Oktober 2026..."
                          class="w-full border @error('notes') border-red-500 @else border-gray-300 @enderror rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit & Cancel --}}
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <a href="{{ route('transfers.index') }}"
                   class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Eksekusi Pemindahan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
function transferForm() {
    const rawDivisions = @json($divisions);
    const rawBarangs = @json($barangs);

    return {
        allDivisions: rawDivisions,
        allBarangs: rawBarangs,
        fromDivision: '{{ old('from_division_id') }}',
        toDivision: '{{ old('to_division_id') }}',
        selectedBarangId: '{{ old('barang_id') }}',
        maxStock: 0,

        get filteredBarangs() {
            if (!this.fromDivision) return [];
            return this.allBarangs.filter(b => b.division_id == this.fromDivision && b.stok_akhir > 0);
        },

        get availableTargetDivisions() {
            if (!this.fromDivision) return this.allDivisions;
            return this.allDivisions.filter(d => d.id != this.fromDivision);
        },

        init() {
            if (this.fromDivision) {
                this.updateSelectedBarang();
            }
        },

        onFromDivisionChange() {
            this.selectedBarangId = '';
            this.maxStock = 0;
            if (this.toDivision == this.fromDivision) {
                this.toDivision = '';
            }
        },

        updateSelectedBarang() {
            const found = this.filteredBarangs.find(b => b.id == this.selectedBarangId);
            this.maxStock = found ? found.stok_akhir : 0;
        }
    }
}
</script>
@endsection
