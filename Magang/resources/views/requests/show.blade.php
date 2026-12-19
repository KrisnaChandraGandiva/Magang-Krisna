@extends('layouts.app')

@section('title', 'Detail Permintaan Barang #' . $barangRequest->request_number)
@section('page-title', 'Detail Permintaan Barang')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Top Navigation --}}
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('requests.index') }}"
               class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition" title="Kembali ke Daftar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <span>Permintaan</span>
                    <span class="font-mono text-blue-600">#{{ $barangRequest->request_number }}</span>
                </h2>
                <p class="text-xs text-gray-400">Diajukan pada {{ $barangRequest->created_at->setTimezone('Asia/Makassar')->translatedFormat('d F Y, H:i') }} WITA</p>
            </div>
        </div>

        @php
            $displayStatus = $barangRequest->received_at ? 'Selesai' : $barangRequest->status;
            $statusCls = match($displayStatus) {
                'Menunggu' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                'Disetujui','Selesai' => 'bg-green-100 text-green-800 border-green-200',
                'Ditolak' => 'bg-red-100 text-red-800 border-red-200',
                'Dibatalkan' => 'bg-gray-100 text-gray-700 border-gray-200',
                default => 'bg-gray-100 text-gray-700 border-gray-200',
            };
        @endphp
        <span class="px-3 py-1 text-sm font-bold rounded-full border {{ $statusCls }}">
            {{ $displayStatus }}
        </span>
    </div>

    {{-- Main Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        {{-- Routing Header: From -> To --}}
        <div class="bg-slate-50 border-b border-gray-200 p-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex-1 min-w-[200px]">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Divisi Pemohon</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5">{{ $barangRequest->fromDivision?->name ?? $barangRequest->from_division_name ?? '–' }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Oleh: {{ $barangRequest->requester?->name ?? '–' }} (NIP: {{ $barangRequest->requester?->nip ?? '-' }})</p>
            </div>

            <div class="shrink-0 flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </div>

            <div class="flex-1 min-w-[200px] text-right sm:text-left">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Divisi Tujuan</p>
                <p class="text-lg font-bold text-gray-800 mt-0.5">{{ $barangRequest->toDivision?->name ?? $barangRequest->to_division_name ?? '–' }}</p>
                <p class="text-xs text-gray-500 mt-0.5">
                    Diproses Oleh: {{ $barangRequest->responder?->name ?? ($barangRequest->status === 'Menunggu' ? 'Menunggu tanggapan' : '-') }}
                </p>
            </div>
        </div>

        {{-- Detail Grid --}}
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Info Barang --}}
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider border-b pb-2">Informasi Barang</h3>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Nama Barang</span>
                        <span class="font-semibold text-gray-900">{{ $barangRequest->barang?->nama_barang ?? '–' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Kode Barang</span>
                        <span class="font-mono text-gray-700">{{ $barangRequest->barang?->kode_barang ?? '–' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Kategori</span>
                        <span class="text-gray-800">{{ $barangRequest->barang?->kategori?->nama_kategori ?? '–' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-100">
                        <span class="text-gray-500">Jumlah Diminta</span>
                        <span class="text-lg font-bold text-blue-600">{{ number_format($barangRequest->quantity) }} {{ $barangRequest->barang?->satuan?->simbol ?? 'Unit' }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-gray-500">Stok Tersedia (Divisi Pemberi)</span>
                        <span class="font-semibold {{ ($barangRequest->barang?->stok_akhir ?? 0) < $barangRequest->quantity ? 'text-red-600' : 'text-emerald-600' }}">
                            {{ number_format($barangRequest->barang?->stok_akhir ?? 0) }} unit
                        </span>
                    </div>
                </div>
            </div>

            {{-- Alasan & Tanggapan --}}
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider border-b pb-2">Alasan & Verifikasi</h3>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Keperluan / Alasan Pengajuan:</label>
                        <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 leading-relaxed border border-gray-200">
                            {{ $barangRequest->reason ?: 'Tidak ada keterangan tambahan.' }}
                        </div>
                    </div>

                    @if($barangRequest->rejection_reason)
                    <div>
                        <label class="block text-xs font-semibold text-red-500 mb-1">Alasan Penolakan:</label>
                        <div class="bg-red-50 rounded-lg p-3 text-sm text-red-800 leading-relaxed border border-red-200 font-medium">
                            {{ $barangRequest->rejection_reason }}
                        </div>
                    </div>
                    @endif

                    @if($barangRequest->responded_at)
                    <div class="text-xs text-gray-500 pt-2">
                        Waktu Tanggapan: {{ $barangRequest->responded_at->setTimezone('Asia/Makassar')->translatedFormat('d F Y, H:i') }} WITA
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Action Footer --}}
        @if($barangRequest->status === 'Menunggu')
        <div class="p-6 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                @if(! auth()->user()->isAdminUtama() && auth()->id() === $barangRequest->requester_id)
                <form action="{{ route('requests.cancel', $barangRequest) }}" method="POST"
                    data-confirm-title="Batalkan permintaan?"
                    data-confirm-message="Apakah Anda yakin ingin membatalkan permintaan ini?"
                    data-confirm-label="Batalkan"
                    data-confirm-tone="primary">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm font-semibold transition">
                        Batalkan Pengajuan
                    </button>
                </form>
                @endif
            </div>

            <div class="flex items-center gap-3">
                @if(! auth()->user()->isAdminUtama() && auth()->user()->hasPermission('request.approve') && (int)$barangRequest->to_division_id === (int)auth()->user()->division_id)
                    {{-- Tolak Modal Trigger --}}
                    <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition inline-flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tolak Permintaan
                    </button>

                    {{-- Setujui --}}
                    <form action="{{ route('requests.approve', $barangRequest) }}" method="POST"
                        data-confirm-title="Setujui permintaan?"
                        data-confirm-message="Setujui permintaan ini? Stok divisi pemberi akan dikurangi sebesar {{ $barangRequest->quantity }} unit."
                        data-confirm-label="Setujui"
                        data-confirm-tone="success">
                        @csrf
                        <button type="submit"
                                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold transition inline-flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Setujui Permintaan
                        </button>
                    </form>
                @endif
            </div>
        </div>
        @endif
        @if($barangRequest->status === 'Disetujui' && ! $barangRequest->received_at)
        <div class="p-6 bg-emerald-50 border-t border-emerald-100 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-emerald-800">Stok sudah keluar dari divisi pemberi. Konfirmasikan setelah barang diterima agar tercatat sebagai stok masuk.</p>
            @if(auth()->user()->isAdminUtama() || auth()->id() === $barangRequest->requester_id || ((int) $barangRequest->from_division_id === (int) auth()->user()->division_id && auth()->user()->hasPermission('request.create')))
            <form action="{{ route('requests.receive', $barangRequest) }}" method="POST"
                data-confirm-title="Konfirmasi penerimaan barang?"
                data-confirm-message="Konfirmasi barang sudah diterima? Stok masuk akan dicatat."
                data-confirm-label="Terima barang"
                data-confirm-tone="success">
                @csrf
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold transition">
                    Terima Barang
                </button>
            </form>
            @endif
        </div>
        @endif
    </div>

</div>

{{-- Modal Tolak Permintaan --}}
<div id="rejectModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 max-w-md w-full p-6 space-y-4">
        <h3 class="text-lg font-bold text-gray-900">Tolak Permintaan Barang</h3>
        <p class="text-sm text-gray-500">Berikan alasan penolakan agar pemohon mengetahui kendala yang terjadi.</p>

        <form action="{{ route('requests.reject', $barangRequest) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="rejection_reason" class="block text-xs font-semibold text-gray-700 mb-1">Alasan Penolakan</label>
                <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                          placeholder="Contoh: Stok sedang dialokasikan untuk pemeliharaan rutin..."
                          class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-red-500 focus:outline-none"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t">
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">
                    Tolak Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
