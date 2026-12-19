<x-guest-layout>
    <div class="mb-7">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#b77a2c]">Bergabung di SIGAP</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#123536]">Daftar akun petugas</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Lengkapi data di bawah untuk mengajukan akses ke sistem.</p>
    </div>

    @if (session('success'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-6 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex gap-3 rounded-xl border border-[#f0dfbd] bg-[#fff9ed] p-4 text-sm leading-6 text-[#76551f]">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#b77a2c]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01" stroke-linecap="round"/></svg>
        <p>Akun baru akan berstatus <strong>menunggu persetujuan</strong>. Anda dapat masuk setelah Pengelola atau Admin menyetujui pendaftaran.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap <span class="text-rose-600">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama sesuai identitas"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <label for="nip" class="mb-2 block text-sm font-semibold text-slate-700">NIP / ID pegawai <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="nip" name="nip" type="text" value="{{ old('nip') }}" autocomplete="off" placeholder="Nomor identitas pegawai"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
                <x-input-error :messages="$errors->get('nip')" class="mt-2" />
            </div>
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Alamat email <span class="text-rose-600">*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@dishub.banjarmasinkota.go.id"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Nomor HP <span class="font-normal text-slate-400">(opsional)</span></label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" autocomplete="tel" placeholder="Contoh: 08123456789"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
            <div>
                <label for="division_id" class="mb-2 block text-sm font-semibold text-slate-700">Divisi / bidang <span class="text-rose-600">*</span></label>
                <select id="division_id" name="division_id" required
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
                    <option value="">Pilih divisi</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" @selected(old('division_id') == $division->id)>{{ $division->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('division_id')" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Kata sandi <span class="text-rose-600">*</span></label>
                <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Buat kata sandi"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi kata sandi <span class="text-rose-600">*</span></label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi kata sandi"
                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <label for="captcha" class="mb-2 block text-sm font-semibold text-slate-700">Verifikasi keamanan <span class="text-rose-600">*</span></label>
            <p class="mb-3 text-sm text-slate-600">Berapa hasil dari <strong class="text-[#123536]">{{ $num1 }} + {{ $num2 }}</strong>?</p>
            <input id="captcha" name="captcha" type="number" required inputmode="numeric" placeholder="Jawaban"
                class="block w-32 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#4d8273] focus:ring-4 focus:ring-[#4d8273]/10">
            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
        </div>

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#123536] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#123536]/10 transition hover:bg-[#1d4b4b] focus:outline-none focus:ring-4 focus:ring-[#4d8273]/20">
            Ajukan pendaftaran
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </form>

    <div class="mt-7 border-t border-slate-100 pt-6 text-center">
        <p class="text-sm text-slate-500">Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-[#35645c] transition hover:text-[#bd7620]">Masuk di sini</a>
        </p>
    </div>
</x-guest-layout>
