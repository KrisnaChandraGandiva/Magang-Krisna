<x-guest-layout>
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#b77a2c]">Selamat datang kembali</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#123536]">Masuk ke akun</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan akun SIGAP Dishub yang sudah disetujui untuk melanjutkan.</p>
    </div>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-6 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm leading-6 text-rose-800">
            {{ session('error') }}
        </div>
    @endif

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Alamat email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@dishub.banjarmasinkota.go.id"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#35645c] transition hover:text-[#bd7620]">Lupa kata sandi?</a>
                @endif
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#35645c] focus:ring-[#4d8273]" value="1">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#123536] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#123536]/10 transition hover:bg-[#1d4b4b] focus:outline-none focus:ring-4 focus:ring-[#4d8273]/20">
            Masuk ke SIGAP
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </form>

    <div class="mt-7 border-t border-slate-100 pt-6 text-center">
        <p class="text-sm text-slate-500">Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-bold text-[#35645c] transition hover:text-[#bd7620]">Daftar sebagai petugas</a>
        </p>
    </div>
</x-guest-layout>
