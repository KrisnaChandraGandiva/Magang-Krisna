<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Division;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $divisions = Division::where('is_active', true)->get();

        // Simple Math Captcha
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $request->session()->put('captcha_answer', $num1 + $num2);

        return view('auth.register', compact('divisions', 'num1', 'num2'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $expectedCaptcha = $request->session()->get('captcha_answer');
        if (! $expectedCaptcha || (int) $request->input('captcha') !== (int) $expectedCaptcha) {
            return back()->withInput()->withErrors(['captcha' => 'Jawaban verifikasi keamanan (CAPTCHA) salah.']);
        }

        $existingUser = User::where('email', $request->email)->first();

        // If user exists and is NOT rejected, email is taken
        if ($existingUser && $existingUser->status !== 'rejected') {
            return back()->withInput()->withErrors(['email' => 'Alamat email sudah terdaftar.']);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'division_id' => ['required', 'exists:divisions,id'],
        ]);

        $division = Division::findOrFail($request->division_id);
        if (! $division->is_active) {
            return back()->withInput()->withErrors(['division_id' => 'Divisi yang dipilih tidak aktif.']);
        }

        $petugasRole = Role::where('slug', 'petugas_gudang')->first();

        if ($existingUser && $existingUser->status === 'rejected') {
            // Re-registering user: update record
            $existingUser->update([
                'name' => $request->name,
                'nip' => $request->nip,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'division_id' => $division->id,
                'role' => 'petugas_gudang', // Hardcoded for public registration
                'role_id' => $petugasRole?->id,
                'status' => 'pending',
                'approved_at' => null,
                'approved_by' => null,
                'rejected_at' => null,
                'rejected_by' => null,
                'rejection_reason' => null,
            ]);

            $user = $existingUser;
            ActivityLog::record('register', "Pendaftaran ulang pengguna {$user->name} pada Divisi {$division->name} (Menunggu Persetujuan)", null, null, $user);
        } else {
            // New user registration
            $user = User::create([
                'name' => $request->name,
                'nip' => $request->nip,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'division_id' => $division->id,
                'role' => 'petugas_gudang', // Strictly hardcoded on server
                'role_id' => $petugasRole?->id,
                'status' => 'pending',
            ]);

            ActivityLog::record('register', "Pendaftaran akun baru {$user->name} pada Divisi {$division->name} (Menunggu Persetujuan)", null, null, $user);
        }

        $notificationTitle = 'Pendaftaran Akun Baru';
        $notificationMessage = "Pengguna baru {$user->name} mendaftar di Divisi {$division->name} dan memerlukan persetujuan.";
        $notificationLink = route('admin.approvals.index');

        Notification::send(null, $division->id, $notificationTitle, $notificationMessage, $notificationLink);

        return redirect()->route('login')->with('success', 'Pendaftaran akun berhasil! Akun Anda saat ini berstatus Menunggu Persetujuan (Pending). Silakan hubungi Pengelola Divisi atau Admin Utama untuk proses persetujuan.');
    }
}
