@extends('layouts.app')

@section('title', 'Persetujuan Akun Pendaftar')
@section('page-title', 'Persetujuan Akun Pendaftar')

@section('content')
<div class="space-y-5">

    {{-- Stats --}}
    @if($pendingCount > 0)
    <div class="flex items-center gap-3 bg-yellow-50 border border-yellow-200 rounded-xl px-5 py-3">
        <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-white font-bold text-sm shrink-0">{{ $pendingCount }}</div>
        <p class="text-yellow-800 font-medium text-sm">pendaftaran baru menunggu persetujuan Anda.</p>
    </div>
    @endif

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-40">
            <label class="block text-xs text-gray-500 mb-1">Cari Pendaftar</label>
            <input name="search" value="{{ request('search') }}" type="text" placeholder="Nama atau email…"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="min-w-40">
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        @if($divisions->count())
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
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Cari</button>
        <a href="{{ route('admin.approvals.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition">Reset</a>
    </form>

    {{-- The bulk form stays separate so individual approval forms are never nested. --}}
    <form id="bulk-form" action="{{ route('admin.approvals.bulk_approve') }}" method="POST" class="hidden"
        data-confirm-title="Setujui akun terpilih?"
        data-confirm-message="Setujui semua akun yang dipilih?"
        data-confirm-label="Setujui"
        data-confirm-tone="success">
        @csrf
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-700">Daftar Pendaftar</span>
                <button type="submit" form="bulk-form" id="bulk-approve-button" disabled
                    class="text-xs bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg font-semibold transition disabled:cursor-not-allowed disabled:opacity-50">
                    ✓ Setujui Dipilih
                </button>
            </div>

            <div class="overflow-x-auto">
                <table style="min-width:auto" class="w-full text-sm divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 w-8">
                                <input type="checkbox" id="check-all" class="rounded">
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pendaftar</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Divisi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Waktu Daftar</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $u)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                @if($u->status === 'pending')
                                <input type="checkbox" name="user_ids[]" value="{{ $u->id }}" form="bulk-form" class="row-check rounded">
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900">{{ $u->name }}</p>
                                <p class="text-xs text-gray-400">{{ $u->email }}</p>
                                @if($u->nip)<p class="text-xs text-gray-400">NIP: {{ $u->nip }}</p>@endif
                                @if($u->phone)<p class="text-xs text-gray-400">HP: {{ $u->phone }}</p>@endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 text-xs">{{ $u->division?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-500 text-xs">
                                {{ $u->created_at->setTimezone('Asia/Makassar')->format('d M Y H:i') }} WITA
                            </td>
                            <td class="px-4 py-3">
                                @if($u->status === 'pending')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Menunggu</span>
                                @else
                                    <div>
                                        <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                                        @if($u->rejection_reason)
                                        <p class="text-xs text-red-400 mt-0.5">{{ $u->rejection_reason }}</p>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($u->status === 'pending')
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.approvals.approve', $u) }}" method="POST"
                                        data-confirm-title="Setujui akun?"
                                        data-confirm-message="Setujui akun {{ $u->name }}?"
                                        data-confirm-label="Setujui"
                                        data-confirm-tone="success">
                                        @csrf
                                        <button type="submit" class="text-xs bg-green-100 hover:bg-green-200 text-green-700 px-2.5 py-1 rounded-lg font-semibold transition">Setujui</button>
                                    </form>

                                    <button type="button" data-user-id="{{ $u->id }}" data-user-name="{{ $u->name }}" onclick="openRejectModal(this.dataset.userId, this.dataset.userName)"
                                        class="text-xs bg-red-100 hover:bg-red-200 text-red-700 px-2.5 py-1 rounded-lg font-semibold transition">Tolak</button>
                                </div>
                                @else
                                    <span class="text-xs text-gray-400">–</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400">Tidak ada pendaftar yang perlu diproses.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">{{ $users->links() }}</div>
</div>

{{-- Reject Modal --}}
<div id="reject-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 mx-4">
        <h3 class="font-bold text-gray-900 mb-1">Tolak Pendaftaran</h3>
        <p id="reject-user-name" class="text-sm text-gray-500 mb-4"></p>
        <form id="reject-form" method="POST">
            @csrf
            <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Penolakan <span class="text-gray-400 text-xs">(opsional)</span></label>
            <textarea name="rejection_reason" rows="3" placeholder="Contoh: Data tidak lengkap atau tidak valid."
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-red-400 resize-none"></textarea>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">Tolak Pendaftaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const checkAll = document.getElementById('check-all');
    const bulkApprovalButton = document.getElementById('bulk-approve-button');
    const updateBulkApprovalButton = () => {
        bulkApprovalButton.disabled = document.querySelectorAll('.row-check:checked').length === 0;
    };

    checkAll.addEventListener('change', function() {
        document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
        updateBulkApprovalButton();
    });

    document.querySelectorAll('.row-check').forEach((checkbox) => {
        checkbox.addEventListener('change', updateBulkApprovalButton);
    });
    updateBulkApprovalButton();

    function openRejectModal(userId, userName) {
        document.getElementById('reject-user-name').textContent = 'Pendaftar: ' + userName;
        document.getElementById('reject-form').action = '/admin/persetujuan/' + userId + '/tolak';
        document.getElementById('reject-modal').classList.remove('hidden');
    }
</script>
@endsection
