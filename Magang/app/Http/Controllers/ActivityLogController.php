<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Tampilkan Audit Trail / Log Aktivitas Pengguna
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%'.$request->search.'%')
                    ->orWhere('module', 'like', '%'.$request->search.'%')
                    ->orWhere('action', 'like', '%'.$request->search.'%')
                    ->orWhere('ip_address', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->action) {
            $query->where('action', $request->action);
        }

        if ($request->module) {
            $query->where('module', $request->module);
        }

        if ($request->tanggal_mulai && $request->tanggal_selesai) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai.' 00:00:00',
                $request->tanggal_selesai.' 23:59:59',
            ]);
        }

        $logs = $query->latest()->paginate(20)->withQueryString();

        $modules = ActivityLog::select('module')->distinct()->pluck('module');
        $actions = ActivityLog::select('action')->distinct()->pluck('action');

        return view('admin.activity_logs.index', compact('logs', 'modules', 'actions'));
    }

    /**
     * Detail log aktivitas (menampilkan JSON old vs new values)
     */
    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user');

        return view('admin.activity_logs.show', compact('activityLog'));
    }
}
