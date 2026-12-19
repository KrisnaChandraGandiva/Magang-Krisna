<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#123536">
        <title>SIGAP Dishub · Akses Akun</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-slate-900 antialiased">
        <div class="grid min-h-screen lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
            <aside class="relative hidden min-h-full overflow-hidden bg-[#123536] px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="absolute -right-40 top-1/4 h-96 w-96 rounded-full border border-white/[0.07]"></div>
                <div class="absolute -right-24 top-[30%] h-64 w-64 rounded-full border border-white/[0.07]"></div>
                <div class="absolute -bottom-36 -left-24 h-80 w-80 rounded-full bg-[#d79132]/10 blur-3xl"></div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                    <x-application-logo class="h-14 w-14 rounded-full bg-white object-contain p-1.5" />
                    <span>
                        <span class="block text-lg font-extrabold tracking-tight">SIGAP <span class="text-[#e7b45e]">DISHUB</span></span>
                        <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.16em] text-white/60">Kota Banjarmasin</span>
                    </span>
                </a>

                <div class="relative max-w-lg py-16">
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#e7b45e]">Sistem informasi gudang dan aset</p>
                    <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight xl:text-5xl">Dukung layanan publik dengan pengelolaan aset yang lebih baik.</h1>
                    <p class="mt-6 max-w-md text-base leading-7 text-white/65">Akses inventaris, pencatatan barang, dan koordinasi kebutuhan antar divisi melalui satu portal.</p>

                    <div class="mt-10 grid gap-4">
                        <div class="flex items-center gap-3 text-sm font-medium text-white/80">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-[#e7b45e]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10" stroke-linecap="round"/><path d="M3 4h18v16H3z" stroke-linejoin="round"/></svg></span>
                            Inventaris dan pergerakan stok
                        </div>
                        <div class="flex items-center gap-3 text-sm font-medium text-white/80">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-[#e7b45e]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 12h8m-4-4v8" stroke-linecap="round"/><circle cx="12" cy="12" r="9"/></svg></span>
                            Permintaan barang antar divisi
                        </div>
                    </div>
                </div>

                <p class="relative text-xs text-white/45">Dinas Perhubungan Kota Banjarmasin</p>
            </aside>

            <main class="flex min-h-screen items-center justify-center px-5 py-8 sm:px-10 lg:px-12 xl:px-16">
                <div class="w-full max-w-xl">
                    <a href="{{ route('home') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                        <x-application-logo class="h-11 w-11 rounded-full bg-[#f2f5f1] object-contain p-1" />
                        <span>
                            <span class="block text-base font-extrabold tracking-tight text-[#123536]">SIGAP <span class="text-[#c27d28]">DISHUB</span></span>
                            <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">Kota Banjarmasin</span>
                        </span>
                    </a>

                    {{ $slot }}

                    <p class="mt-8 text-center text-xs text-slate-400">
                        <a href="{{ route('home') }}" class="font-medium text-slate-500 transition hover:text-[#123536]">Kembali ke beranda</a>
                        <span class="px-2">·</span>
                        Dinas Perhubungan Kota Banjarmasin
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
