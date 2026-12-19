<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#102a2a">
        <title>SIGAP Dishub | Sistem Informasi Gudang dan Aset</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f5f7f4] font-sans text-slate-900 antialiased">
        <header class="mx-auto flex w-full max-w-7xl items-center justify-between gap-6 px-5 py-5 sm:px-8 lg:px-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="SIGAP Dishub, beranda">
                <x-application-logo class="h-12 w-12 rounded-full bg-white object-contain p-1 shadow-sm" />
                <span>
                    <span class="block text-lg font-extrabold leading-tight tracking-tight text-[#123536]">SIGAP <span class="text-[#d79132]">DISHUB</span></span>
                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-500">Kota Banjarmasin</span>
                </span>
            </a>

            <nav class="flex items-center gap-3 sm:gap-5" aria-label="Navigasi akun">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-[#123536] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d4b4b] focus:outline-none focus:ring-2 focus:ring-[#d79132] focus:ring-offset-2">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-2 py-2 text-sm font-semibold text-[#123536] transition hover:text-[#bd7620] focus:outline-none focus:ring-2 focus:ring-[#d79132] focus:ring-offset-2">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#123536] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d4b4b] focus:outline-none focus:ring-2 focus:ring-[#d79132] focus:ring-offset-2">
                        Daftar
                    </a>
                @endauth
            </nav>
        </header>

        <main>
            <section class="mx-auto grid min-h-[620px] w-full max-w-7xl items-center gap-12 px-5 pb-16 pt-10 sm:px-8 md:grid-cols-2 md:gap-8 lg:px-10 lg:pb-24 lg:pt-14">
                <div class="max-w-2xl">
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-[#dce7df] bg-white px-3.5 py-2 text-xs font-bold uppercase tracking-[0.12em] text-[#35645c] shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-[#d79132]"></span>
                        Portal aset dan logistik
                    </div>
                    <h1 class="max-w-xl text-4xl font-extrabold leading-[1.12] tracking-tight text-[#123536] sm:text-5xl lg:text-6xl">
                        Kelola aset dengan <span class="text-[#c27d28]">lebih tertib</span> dan terhubung.
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                        Satu tempat untuk memantau persediaan, mencatat pergerakan barang, dan menghubungkan kebutuhan antar divisi Dinas Perhubungan Kota Banjarmasin.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#123536] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#123536]/15 transition hover:-translate-y-0.5 hover:bg-[#1d4b4b] focus:outline-none focus:ring-2 focus:ring-[#d79132] focus:ring-offset-2">
                                Lanjut ke dashboard
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#123536] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#123536]/15 transition hover:-translate-y-0.5 hover:bg-[#1d4b4b] focus:outline-none focus:ring-2 focus:ring-[#d79132] focus:ring-offset-2">
                                Masuk ke sistem
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-[#cbd9d1] bg-white px-6 py-3.5 text-sm font-bold text-[#123536] transition hover:border-[#123536] hover:bg-[#f9fbf8] focus:outline-none focus:ring-2 focus:ring-[#d79132] focus:ring-offset-2">
                                Daftar akun petugas
                            </a>
                        @endauth
                    </div>
                    @guest
                        <p class="mt-4 text-xs leading-5 text-slate-500">
                            Pendaftaran baru memerlukan persetujuan Pengelola atau Admin sebelum akun dapat digunakan.
                        </p>
                    @endguest

                    <div class="mt-12 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-[#dfe7e1] pt-6 text-sm font-medium text-slate-600">
                        <span class="inline-flex items-center gap-2"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#e5efe9] text-[#35645c]"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.26a1 1 0 0 1-1.42.003L3.29 9.164a1 1 0 1 1 1.42-1.408l4.09 4.125 6.49-6.586a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/></svg></span>Inventaris terpusat</span>
                        <span class="inline-flex items-center gap-2"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#e5efe9] text-[#35645c]"><svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.26a1 1 0 0 1-1.42.003L3.29 9.164a1 1 0 1 1 1.42-1.408l4.09 4.125 6.49-6.586a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd"/></svg></span>Alur barang tercatat</span>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-lg md:ml-auto">
                    <div class="absolute -right-5 -top-7 h-32 w-32 rounded-full bg-[#e9bc72]/25 blur-2xl sm:-right-8 sm:-top-9"></div>
                    <div class="absolute -bottom-8 -left-7 h-36 w-36 rounded-full bg-[#7db7a1]/25 blur-2xl"></div>
                    <div class="relative overflow-hidden rounded-[2rem] bg-[#123536] p-6 text-white shadow-2xl shadow-[#123536]/20 sm:p-8">
                        <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
                        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full border border-white/10"></div>
                        <div class="relative flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#e7b45e]">SIGAP Dishub</p>
                                <p class="mt-2 text-xl font-bold tracking-tight sm:text-2xl">Aktivitas gudang, satu alur.</p>
                            </div>
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/15">
                                <svg class="h-6 w-6 text-[#f0c579]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m3 8.5 9-5 9 5v10l-9 5-9-5v-10Z" stroke-linejoin="round"/><path d="m3.5 8.7 8.5 4.8 8.5-4.8M12 13.5v9M7.5 6l9 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </div>

                        <div class="relative mt-8 rounded-2xl border border-white/10 bg-white/[0.07] p-5">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-medium text-white/55">Ruang kerja terpadu</p>
                                    <p class="mt-1 text-sm font-semibold">Barang bergerak, data mengikuti.</p>
                                </div>
                                <span class="rounded-full bg-[#d79132]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#f0c579]">Terhubung</span>
                            </div>
                            <div class="mt-6 grid grid-cols-3 gap-3">
                                <div class="rounded-xl bg-[#f5f7f4] p-3 text-[#123536]">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#e5efe9] text-[#35645c]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10" stroke-linecap="round"/><path d="M3 4h18v16H3z" stroke-linejoin="round"/></svg>
                                    </div>
                                    <p class="mt-3 text-[11px] font-bold">Inventaris</p>
                                    <p class="mt-1 text-[10px] text-slate-500">Data barang</p>
                                </div>
                                <div class="rounded-xl bg-[#f5f7f4] p-3 text-[#123536]">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#fbf0dc] text-[#bd7620]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 7h14M5 12h9M5 17h6" stroke-linecap="round"/><path d="m17 14 3 3-3 3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </div>
                                    <p class="mt-3 text-[11px] font-bold">Pergerakan</p>
                                    <p class="mt-1 text-[10px] text-slate-500">Masuk & keluar</p>
                                </div>
                                <div class="rounded-xl bg-[#f5f7f4] p-3 text-[#123536]">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#e7ebf6] text-[#596c9d]">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M8 12h8m-4-4v8" stroke-linecap="round"/><circle cx="12" cy="12" r="9"/></svg>
                                    </div>
                                    <p class="mt-3 text-[11px] font-bold">Permintaan</p>
                                    <p class="mt-1 text-[10px] text-slate-500">Antar divisi</p>
                                </div>
                            </div>
                        </div>
                        <p class="relative mt-5 flex items-center gap-2 text-xs text-white/60">
                            <svg class="h-4 w-4 text-[#e7b45e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.7 3.2 8.1 7.5 9.5 4.3-1.4 7.5-4.8 7.5-9.5V6L12 3Z" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Mendukung pengelolaan aset yang akuntabel
                        </p>
                    </div>
                </div>
            </section>

            <section class="border-y border-[#e4e9e4] bg-white">
                <div class="mx-auto grid w-full max-w-7xl gap-8 px-5 py-10 sm:px-8 md:grid-cols-3 lg:px-10">
                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#e5efe9] text-[#35645c]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5h16v15H4zM8 5V3m8 2V3M4 10h16" stroke-linecap="round" stroke-linejoin="round"/><path d="m8 15 2.5 2.5L16 12" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h2 class="font-bold text-[#123536]">Pencatatan yang rapi</h2><p class="mt-1 text-sm leading-6 text-slate-600">Kelola data barang dan riwayat stok dalam satu sistem.</p></div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#fbf0dc] text-[#bd7620]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 7h13v13H7zM4 17H3V4h13v1" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 11h7m-7 4h5" stroke-linecap="round"/></svg>
                        </span>
                        <div><h2 class="font-bold text-[#123536]">Permintaan lebih terarah</h2><p class="mt-1 text-sm leading-6 text-slate-600">Hubungkan kebutuhan barang antar divisi dengan alur persetujuan.</p></div>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#e7ebf6] text-[#596c9d]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19V5m0 14h16" stroke-linecap="round"/><path d="m7 15 4-4 3 2 5-6" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 7h3v3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h2 class="font-bold text-[#123536]">Informasi mudah ditelusuri</h2><p class="mt-1 text-sm leading-6 text-slate-600">Bantu petugas memantau aktivitas dan menyusun laporan.</p></div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-5 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-10">
            <span>SIGAP Dishub · Dinas Perhubungan Kota Banjarmasin</span>
            <span>Sistem Informasi Gudang dan Aset Perhubungan</span>
        </footer>
    </body>
</html>
