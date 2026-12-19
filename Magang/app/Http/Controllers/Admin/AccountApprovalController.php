<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Notification as AppNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = Auth::user();
        $query = User::with('division', 'roleRelation')
            ->where('status', '!=', 'approved')
            ->where(function ($query) {
                $query->whereNull('division_id')
                    ->orWhereHas('division', fn ($divisionQuery) => $divisionQuery->where('is_active', true));
            });

        if (! $currentUser->isAdminUtama()) {
            if (! $currentUser->isPengelola()) {
                abort(403);
            }

            $query->where('division_id', $currentUser->division_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->division_id && $currentUser->isAdminUtama()) {
            $query->where('division_id', $request->division_id);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        $pendingCount = (clone $query)->where('status', 'pending')->count();
        $users = $query->latest()->paginate(15)->withQueryString();

        $divisions = $currentUser->isAdminUtama()
            ? Division::where('is_active', true)->get()
            : collect();

        return view('admin.approvals.index', compact('users', 'pendingCount', 'divisions'));
    }

    public function approve(User $user): RedirectResponse
    {
        $currentUser = Auth::user();
        $this->authorizeAction($currentUser, $user);

        if ($user->division && ! $user->division->is_active) {
            return back()->with('error', 'Akun tidak dapat disetujui karena divisinya sedang nonaktif.');
        }

        $user->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $currentUser->id,
            'is_active' => true,
            'rejected_at' => null,
            'rejected_by' => null,
            'rejection_reason' => null,
        ]);

        ActivityLog::record('account_approved', "Akun pengguna {$user->name} di Divisi {$user->division?->name} disetujui");
        AppNotification::send($user->id, null, 'Akun Anda Disetujui', 'Selamat! Akun Anda telah disetujui. Silakan login untuk memulai.', route('login'));

        return redirect()->route('admin.approvals.index')->with('success', "Akun {$user->name} berhasil disetujui.");
    }

    public function bulkApprove(Request $request): RedirectResponse
    {
        $currentUser = Auth::user();
        $validated = $request->validate([
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);
        $ids = $validated['user_ids'];

        $users = User::whereIn('id', $ids)->get();
        foreach ($users as $user) {
            $this->authorizeAction($currentUser, $user);

            if ($user->division && ! $user->division->is_active) {
                return back()->with('error', "Akun {$user->name} tidak dapat disetujui karena divisinya sedang nonaktif.");
            }
        }

        foreach ($users as $user) {
            $user->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => $currentUser->id,
                'is_active' => true,
            ]);

            ActivityLog::record('account_approved', "Akun pengguna {$user->name} di Divisi {$user->division?->name} disetujui (massal)");
            AppNotification::send($user->id, null, 'Akun Anda Disetujui', 'Selamat! Akun Anda telah disetujui. Silakan login.', route('login'));
        }

        return redirect()->route('admin.approvals.index')->with('success', $users->count().' akun berhasil disetujui.');
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        $currentUser = Auth::user();
        $this->authorizeAction($currentUser, $user);

        if ($user->status !== 'pending') {
            return back()->with('error', 'Hanya pendaftaran yang masih menunggu persetujuan yang dapat ditolak.');
        }

        $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $user->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => $currentUser->id,
            'rejection_reason' => $request->rejection_reason,
        ]);

        ActivityLog::record('account_rejected', "Akun pengguna {$user->name} di Divisi {$user->division?->name} ditolak. Alasan: ".($request->rejection_reason ?? '-'));
        AppNotification::send($user->id, null, 'Akun Anda Ditolak', 'Maaf, pendaftaran akun Anda ditolak. Silakan daftar ulang.', route('register'));

        return redirect()->route('admin.approvals.index')->with('success', "Akun {$user->name} berhasil ditolak.");
    }

    private function authorizeAction(User $currentUser, User $targetUser): void
    {
        if ($currentUser->isAdminUtama()) {
            return;
        }

        if (! $currentUser->isPengelola()) {
            abort(403);
        }

        if ((int) $targetUser->division_id !== (int) $currentUser->division_id) {
            abort(403, 'Anda hanya dapat menyetujui/menolak pendaftar dari divisi Anda sendiri.');
        }
    }
}
