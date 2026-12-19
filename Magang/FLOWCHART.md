# Flowchart Alur Aplikasi Inventaris Dishub

Diagram berikut menggambarkan alur aplikasi berdasarkan proses pendaftaran, status akun, role, dan fitur yang tersedia.

## Legenda Simbol Flowchart Global

| Simbol | Bentuk pada diagram | Makna |
|---|---|---|
| Terminator | Oval / kapsul | Mulai atau selesai |
| Process | Persegi panjang | Proses atau tindakan sistem/pengguna |
| Decision | Belah ketupat | Keputusan dengan cabang Ya/Tidak |
| Input/Output | Jajar genjang | Data yang dimasukkan atau hasil yang ditampilkan |
| Database | Silinder | Penyimpanan atau pembacaan data |
| Flowline | Panah | Arah urutan alur |

## Alur Utama dan Hak Akses

```mermaid
flowchart TD
    A([Mulai]) --> B{Sudah memiliki akun?}
    B -- Belum --> C[/Isi formulir pendaftaran/]
    C --> D{Data valid dan divisi aktif?}
    D -- Tidak --> E[/Tampilkan kesalahan; perbaiki data/]
    E --> C
    D -- Ya --> F[(Simpan akun berstatus Menunggu)]
    F --> G[Kirim notifikasi kepada Pengelola divisi dan Admin Utama]
    G --> H{Pendaftaran disetujui?}
    H -- Menunggu --> I[/Tunggu keputusan/]
    I --> H
    H -- Ditolak --> J[/Tampilkan alasan; akun dapat didaftarkan ulang/]
    J --> Z([Selesai])
    H -- Disetujui --> K[/Masukkan email dan kata sandi/]
    B -- Sudah --> K
    K --> L{Kredensial benar, akun aktif, dan disetujui?}
    L -- Tidak --> M[/Tampilkan pesan kesalahan/]
    M --> K
    L -- Ya --> N[(Buat sesi pengguna)]
    N --> O[Dashboard sesuai role dan divisi]

    O --> P{Pilih fungsi yang diizinkan}
    P --> Q[Barang, data master, dan scan QR]
    P --> R[Stok masuk/keluar dan pemeliharaan]
    P --> S[Permintaan barang sesuai role]
    P --> T[Transfer barang - Admin Utama]
    P --> U[Pengguna, persetujuan, role, divisi, log]
    P --> V[Laporan dan ekspor]
    P --> W[Profil dan notifikasi]
    Q --> X{Lanjut menggunakan aplikasi?}
    R --> X
    S --> X
    T --> X
    U --> X
    V --> X
    W --> X
    X -- Ya --> O
    X -- Tidak --> Y[/Keluar dari aplikasi/]
    Y --> AA[(Hapus sesi pengguna)]
    AA --> Z
```

## Alur Transaksi Stok

```mermaid
flowchart TD
    A([Mulai transaksi]) --> B{Pilih jenis transaksi}
    B -- Stok masuk --> C[/Pilih barang, supplier, jumlah, harga, tanggal/]
    C --> D{Data transaksi valid?}
    D -- Tidak --> E[/Tampilkan kesalahan validasi/] --> C
    D -- Ya --> F[(Simpan stok masuk dan akun pencatat)]
    F --> G[Tambah jumlah ke stok barang]
    G --> Z([Selesai])

    B -- Stok keluar --> H[/Pilih barang, jumlah, alasan, tanggal/]
    H --> I{Role admin?}
    I -- Ya --> J[/Pilih akun pelaksana/]
    I -- Tidak --> K[Gunakan akun yang sedang login]
    J --> L{Data transaksi valid?}
    K --> L
    L -- Tidak --> M[/Tampilkan kesalahan validasi/] --> H
    L -- Ya --> N{Jumlah keluar tidak melebihi stok?}
    N -- Tidak --> O[/Tampilkan pesan stok tidak cukup/] --> H
    N -- Ya --> P[(Simpan stok keluar dan akun pelaksana)]
    P --> Q[Kurangi jumlah stok barang]
    Q --> R{Stok habis dan alasan dipasang?}
    R -- Ya --> S[Ubah status barang menjadi Terpasang]
    R -- Tidak --> Z
    S --> Z
```

## Alur Laporan, Ekspor, dan Data Pendukung

```mermaid
flowchart TD
    A([Buka aplikasi]) --> B[/Masuk dengan akun aktif dan disetujui/]
    B --> C[Dashboard]
    C --> D{Pilih menu}
    D --> E[Master data]
    E --> F[(Baca atau simpan barang, kategori, satuan, supplier, lokasi)]
    F --> C
    D --> G[Stok masuk atau stok keluar]
    G --> H[(Simpan transaksi dan perubahan stok)]
    H --> C
    D --> I[Pemeliharaan]
    I --> J[(Simpan catatan pemeliharaan dan petugas)]
    J --> C
    D --> K[Laporan dan ekspor]
    K --> L[/Pilih laporan, kategori, lokasi, kondisi, dan tanggal/]
    L --> M{Pilih laporan}
    M -- Stok --> N[(Baca data persediaan barang)]
    M -- Pembelian --> O[(Baca transaksi stok masuk)]
    M -- Stok keluar --> P[(Baca transaksi keluar dan akun pelaksana)]
    M -- Semua --> Q[(Baca ketiga sumber laporan)]
    N --> R[/Tampilkan laporan/]
    O --> R
    P --> R
    Q --> R
    R --> S{Perlu file ekspor?}
    S -- Tidak --> T([Selesai])
    S -- Ya --> U{Pilih format}
    U -- PDF --> V[Proses dokumen PDF]
    U -- Excel --> W[Proses dokumen Excel]
    V --> X[/Unduh file laporan/]
    W --> X
    X --> T
```

## Cakupan Role

- **Admin Utama**: akses lintas divisi untuk master data, transaksi, pemeliharaan, laporan, transfer, dan administrasi. Admin dapat melihat permintaan serta mencatat penerimaan, tetapi controller menolak Admin membuat atau menyetujui/menolak permintaan.
- **Pengelola Divisi**: mengelola barang dan data master, transaksi stok, pemeliharaan, permintaan, pengguna, persetujuan akun, serta laporan pada cakupan divisinya.
- **Petugas Gudang**: melihat barang, melakukan transaksi stok dan pemeliharaan, memindai QR, serta melihat laporan pada divisinya.
- **Pimpinan Divisi**: melihat barang, permintaan terkait, dan laporan pada divisinya.
- Semua pengguna yang masuk dapat mengelola profil dan melihat notifikasi sesuai cakupan akun.
- Halaman utama memerlukan akun yang sudah disetujui dan aktif. Pendaftaran menyimpan akun sebagai **Menunggu** dan tidak membuat sesi login otomatis. Verifikasi email tidak menjadi langkah alur aktif pada model pengguna saat ini.
