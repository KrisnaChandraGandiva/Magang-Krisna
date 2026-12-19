<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            if (! $user->is_active) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin Utama untuk mengaktifkannya kembali.');
            }

            if ($user->division && ! $user->division->is_active) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Akun Anda tidak dapat digunakan karena divisinya sedang nonaktif.');
            }

            if ($user->status === 'pending') {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Akun Anda masih menunggu persetujuan dari Pengelola Divisi atau Admin.');
            }

            if ($user->status === 'rejected') {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $msg = 'Pendaftaran Anda ditolak. Silakan mendaftar ulang.';
                if ($user->rejection_reason) {
                    $msg .= ' Alasan: '.$user->rejection_reason;
                }

                return redirect()->route('login')->with('error', $msg);
            }
        }

        return $next($request);
    }
}
