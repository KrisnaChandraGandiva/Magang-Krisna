@extends('layouts.app')

@section('title', 'Permintaan Barang Antar Divisi')
@section('page-title', 'Permintaan Barang')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-gray-500 text-sm">Permintaan barang keluar dan masuk divisi Anda</p>
        @if(! auth()->user()->isAdminUtama() && auth()->user()->hasPermission('request.create'))
        <a href="{{ route('requests.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajukan Permintaan Baru
        </a>
        @endif
    </div>

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-wrap gap-3 items-end">
        <div class="min-w-40">
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                @foreach(['Menunggu','Disetujui','Ditolak','Dibatalkan','Selesai'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        @if(auth()->user()->isAdminUtama())
        <div class="min-w-48">
            <label class="block text-xs text-gray-500 mb-1">Filter Divisi</label>
            <select name="division_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Filter</button>
        <a href="{{ route('requests.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Reset</a>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table style="min-width:auto;table-layout:auto" class="w-full text-sm divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No. Permintaan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Dari → Ke</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Barang</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Qty</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pemohon</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $req)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-blue-600">{{ $req->request_number }}</td>
                        <td class="px-4 py-3 text-xs text-gray-700">
                            <span class="font-medium">{{ $req->fromDivision?->name ?? $req->from_division_name ?? '–' }}</span>
                            <span class="text-gray-400 mx-1">→</span>
                            <span class="font-medium">{{ $req->toDivision?->name ?? $req->to_division_name ?? '–' }}</span>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $req->barang?->nama_barang ?? '–' }}</td>
                        <td class="px-4 py-3 text-gray-700 font-semibold">{{ number_format($req->quantity) }}</td>
                        <td class="px-4 py-3">
                            @php
                                $displayStatus = $req->received_at ? 'Selesai' : $req->status;
                                $cls = match($displayStatus) {
                                    'Menunggu' => 'bg-yellow-100 text-yellow-700',
                                    'Disetujui','Selesai' => 'bg-green-100 text-green-700',
                                    'Ditolak' => 'bg-red-100 text-red-700',
                                    'Dibatalkan' => 'bg-gray-100 text-gray-500',
                                    default => 'bg-gray-100 text-gray-500',
                                };
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ $cls }}">{{ $displayStatus }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $req->requester?->name ?? '–' }}</td>
                        <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap">{{ $req->created_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2 flex-wrap">
                                <a href="{{ route('requests.show', $req) }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Detail</a>

                                @if($req->status === 'Menunggu')
                                    @if(! auth()->user()->isAdminUtama() && auth()->user()->hasPermission('request.approve') && (int)$req->to_division_id === (int)auth()->user()->division_id)
                                    <form action="{{ route('requests.approve', $req) }}" method="POST"
                                        data-confirm-title="Setujui permintaan?"
                                        data-confirm-message="Setujui permintaan ini?"
                                        data-confirm-label="Setujui"
                                        data-confirm-tone="success">
                                        @csrf
                                        <button type="submit" class="text-xs text-green-600 hover:text-green-800 font-medium">Setujui</button>
                                    </form>
                                    @endif

                                    @if(auth()->user()->isAdminUtama() || (auth()->user()->hasPermission('request.approve') && (int)$req->to_division_id === (int)auth()->user()->division_id))
                                    <button type="button" onclick="openRejectModal({{ $req->id }})" class="text-xs text-red-600 hover:text-red-800 font-medium">Tolak</button>
                                    @endif

                                    @if(! auth()->user()->isAdminUtama() && $req->requester_id === auth()->id())
                                    <form action="{{ route('requests.cancel', $req) }}" method="POST"
                                        data-confirm-title="Batalkan permintaan?"
                                        data-confirm-message="Batalkan permintaan ini?"
                                        data-confirm-label="Batalkan"
                                        data-confirm-tone="primary">
                                        @csrf
                                        <button type="submit" class="text-xs text-gray-500 hover:text-gray-700 font-medium">Batalkan</button>
                                    </form>
                                    @endif
                                @endif

                                @if(auth()->user()->isAdminUtama() && $req->status === 'Disetujui' && ! $req->received_at)
                                <form action="{{ route('requests.receive', $req) }}" method="POST"
                                    data-confirm-title="Konfirmasi penerimaan barang?"
                                    data-confirm-message="Konfirmasi barang sudah diterima? Stok masuk akan dicatat."
                                    data-confirm-label="Terima barang"
                                    data-confirm-tone="success">
                                    @csrf
                                    <button type="submit" class="text-xs text-emerald-600 hover:text-emerald-800 font-medium">Terima</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-400">Tidak ada permintaan barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">{{ $requests->links() }}</div>
    </div>

</div>

{{-- Reject Modal --}}
<div id="reject-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 mx-4">
        <h3 class="font-bold text-gray-900 mb-4">Tolak Permintaan Barang</h3>
        <form id="reject-form" method="POST">
            @csrf
            <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan <span class="text-gray-400 text-xs">(opsional)</span></label>
            <textarea name="rejection_reason" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:ring-2 focus:ring-red-400"></textarea>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold">Tolak</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openRejectModal(reqId) {
        document.getElementById('reject-form').action = '/permintaan/' + reqId + '/tolak';
        document.getElementById('reject-modal').classList.remove('hidden');
    }
</script>
@endsection
