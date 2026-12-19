<?php

namespace App\Http\Controllers;

use App\Models\BarangRequest;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $notifications = Notification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id);

            if ($user->division_id !== null) {
                $q->orWhere('division_id', $user->division_id);
            }
        })
            ->latest()
            ->limit(20)
            ->get();

        $unread = $notifications->where('is_read', false)->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unread,
        ]);
    }

    public function markRead(Request $request): JsonResponse
    {
        $user = Auth::user();
        Notification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id);

            if ($user->division_id !== null) {
                $q->orWhere('division_id', $user->division_id);
            }
        })
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function pendingApprovalCount(): JsonResponse
    {
        $user = Auth::user();
        $count = 0;
        $pendingRegistrations = collect();
        $pendingRequests = 0;

        if ($user->isAdminUtama()) {
            $pendingRegistrations = User::with('division:id,name')
                ->where('status', 'pending')
                ->where(function ($query) {
                    $query->whereNull('division_id')
                        ->orWhereHas('division', fn ($divisionQuery) => $divisionQuery->where('is_active', true));
                })
                ->latest()
                ->get(['id', 'name', 'division_id', 'created_at'])
                ->map(fn (User $pendingUser): array => [
                    'name' => $pendingUser->name,
                    'division' => $pendingUser->division?->name ?? 'Tanpa Divisi',
                ]);
            $pendingRequests = BarangRequest::where('status', 'Menunggu')->count();
            $count = $pendingRegistrations->count() + $pendingRequests;
        } elseif ($user->isPengelola()) {
            $userCount = User::where('status', 'pending')
                ->where('division_id', $user->division_id)
                ->count();
            $pendingRequests = BarangRequest::where('status', 'Menunggu')
                ->where('to_division_id', $user->division_id)
                ->count();
            $count = $userCount + $pendingRequests;
        }

        return response()->json([
            'count' => $count,
            'registrations' => $pendingRegistrations,
            'requests_count' => $pendingRequests,
        ]);
    }
}
