# Buku Panduan Pengguna SIGAP Dishub
## Manajemen Barang, Permintaan, dan Pemindahan Antar Divisi

## 1. Halaman Sampul

> **Tujuan bagian:** Menyajikan identitas dan edisi panduan yang digunakan.

| Informasi | Keterangan |
|---|---|
| Nama aplikasi | SIGAP Dishub — Sistem Informasi Gudang dan Aset Perhubungan |
| Judul panduan | Buku Panduan Pengguna SIGAP Dishub: Manajemen Barang, Permintaan, dan Pemindahan Antar Divisi |
| Instansi | Dinas Perhubungan Kota Banjarmasin |
| Versi panduan | 1.0 |
| Tahun | 2026 |

**Dokumen untuk pengguna aplikasi**

---

## 2. Kata Pengantar dan Daftar Isi

> **Tujuan bab:** Menjelaskan maksud panduan dan membantu pengguna menemukan petunjuk yang diperlukan.

### Kata Pengantar

Panduan ini menjelaskan penggunaan aplikasi SIGAP Dishub berdasarkan fitur yang tersedia pada aplikasi. Panduan mencakup pendaftaran dan akses akun, pencatatan barang dan transaksi stok, pemeliharaan, permintaan barang antar divisi, pemindahan barang, laporan, serta pengelolaan akun sesuai hak akses.

Nama menu dan tombol ditulis mengikuti teks yang tampil pada aplikasi. Hak akses dapat berubah apabila Admin Utama mengubah role atau izinnya. Jika tampilan akun berbeda dari panduan, mintalah konfirmasi kepada Admin Utama.

### Daftar Isi

1. [Halaman Sampul](#halaman-sampul)
2. [Kata Pengantar dan Daftar Isi](#2-kata-pengantar-dan-daftar-isi)
3. [Pendahuluan](#3-pendahuluan)
4. [Gambaran Umum Sistem dan Hak Akses](#4-gambaran-umum-sistem-dan-hak-akses)
5. [Persyaratan Penggunaan](#5-persyaratan-penggunaan)
6. [Panduan Penggunaan per Role](#6-panduan-penggunaan-per-role)
7. [Alur Permintaan dan Pemindahan Barang](#7-alur-permintaan-dan-pemindahan-barang)
8. [Pesan Error Umum dan Solusinya](#8-pesan-error-umum-dan-solusinya)
9. [FAQ](#9-faq)
10. [Glosarium](#10-glosarium)
11. [Lampiran](#11-lampiran)
12. [Catatan untuk Developer](#12-catatan-untuk-developer)
13. [Dokumentasi Perancangan Sistem](#13-dokumentasi-perancangan-sistem)

---

## 3. Pendahuluan

> **Tujuan bab:** Menjelaskan latar belakang, tujuan, batas cakupan, dan istilah yang digunakan dalam panduan.

### 3.1 Latar Belakang

Pengelolaan barang memerlukan pencatatan yang tertib agar informasi persediaan, transaksi, kondisi barang, dan perpindahan antar divisi dapat ditelusuri. SIGAP Dishub menyediakan fitur untuk mencatat dan melihat data tersebut dalam satu aplikasi.

### 3.2 Tujuan

Panduan ini membantu pegawai untuk:

- memahami menu yang tersedia sesuai role;
- melakukan transaksi stok dan pemeliharaan dengan benar;
- mengajukan, menanggapi, dan menerima permintaan barang;
- mencatat pemindahan barang antar divisi; dan
- menemukan solusi awal saat aplikasi menampilkan pesan error.

### 3.3 Ruang Lingkup

Panduan meliputi halaman dan tindakan yang tersedia pada aplikasi: dashboard, data master, transaksi stok, pemeliharaan, permintaan dan transfer antar divisi, laporan, administrasi pengguna, notifikasi, serta profil. Panduan tidak menetapkan prosedur pengadaan, persetujuan anggaran, atau kebijakan operasional di luar aplikasi.

### 3.4 Istilah Penting

| Istilah | Arti dalam panduan |
|---|---|
| Divisi | Bidang atau unit yang menjadi cakupan data pengguna dan barang. |
| Role | Peran akun yang menentukan menu dan tindakan yang dapat digunakan. |
| Stok masuk | Pencatatan yang menambah jumlah stok barang. |
| Stok keluar | Pencatatan yang mengurangi jumlah stok barang. |
| Permintaan barang | Pengajuan dari suatu divisi untuk memperoleh barang dari divisi lain. |
| Transfer barang | Pemindahan stok antar divisi yang dicatat langsung oleh Admin Utama. |
| BAST | Berita Acara Serah Terima; kolom nomor BAST tersedia pada pencatatan stok masuk dan kolom catatan transfer dapat memuat nomor BAST. |
| CAPTCHA | Pertanyaan hitung sederhana pada formulir pendaftaran untuk verifikasi keamanan. |

---

## 4. Gambaran Umum Sistem dan Hak Akses

> **Tujuan bab:** Memberi gambaran modul aplikasi dan membandingkan kewenangan empat role bawaan.

### 4.1 Gambaran Sistem

Setelah berhasil masuk, pengguna melihat **Dashboard** dan menu sesuai izinnya. Dashboard menampilkan ringkasan barang, nilai stok, stok di bawah minimum, barang mendekati atau melewati tanggal kedaluwarsa, grafik stok masuk dan keluar enam bulan terakhir, serta ringkasan permintaan atau persetujuan yang menunggu.

Menu utama yang tersedia pada aplikasi:

- **Data Barang**, **Kategori Barang**, **Satuan (UOM)**, **Supplier/Rekanan**, dan **Lokasi Gudang**;
- **Stok Masuk**, **Stok Keluar**, dan **Pemeliharaan**;
- **Permintaan Barang** dan **Transfer Barang**;
- **Manajemen Pengguna** dan **Persetujuan Akun**;
- **Kelola Divisi**, **Role & Hak Akses**, dan **Log Aktivitas**; serta
- **Laporan & Ekspor**.

Data barang dan transaksi operasional dibatasi menurut divisi bagi pengguna non-admin. Admin Utama dapat melihat data lintas divisi. Permintaan dapat terlihat oleh divisi pemohon dan divisi tujuan. Master kategori, satuan, supplier, dan lokasi merupakan data bersama yang dipakai dalam formulir barang dan transaksi.

### 4.2 Matriks Hak Akses Role Bawaan

Matriks berikut menggambarkan izin bawaan yang ditentukan aplikasi. Admin Utama memiliki akses luas, tetapi beberapa tindakan permintaan barang memiliki aturan khusus yang dijelaskan pada Bab 7 dan Bab 12.

| Fitur | Admin Utama | Pimpinan Divisi | Pengelola Divisi | Petugas Gudang |
|---|---|---|---|---|
| Dashboard | Semua divisi; dapat memfilter divisi | Ringkasan divisi sendiri | Ringkasan divisi sendiri | Ringkasan divisi sendiri |
| Lihat data barang | Semua divisi | Divisi sendiri | Divisi sendiri | Divisi sendiri |
| Tambah, ubah, hapus barang | Semua divisi | Tidak | Divisi sendiri | Tidak |
| Kelola kategori, satuan, supplier, lokasi | Ya | Tidak | Ya | Tidak |
| Catat stok masuk dan stok keluar | Semua divisi | Tidak | Divisi sendiri | Divisi sendiri |
| Kelola pemeliharaan | Semua divisi | Tidak | Divisi sendiri | Divisi sendiri |
| Lihat permintaan barang | Semua divisi | Permintaan terkait divisi sendiri | Permintaan terkait divisi sendiri | Tidak |
| Ajukan permintaan | Tidak melalui fungsi pengajuan pada aplikasi | Tidak | Ya, dari divisi sendiri | Tidak |
| Proses permintaan di divisi tujuan | Tidak dapat menyetujui; tindakan penolakan memiliki ketidakkonsistenan UI yang dicatat pada Bab 12 | Tidak | Ya, untuk divisinya | Tidak |
| Catat penerimaan permintaan yang disetujui | Diizinkan oleh controller | Tidak | Pemohon atau pengguna berizin di divisi pemohon | Pemohon |
| Transfer barang antar divisi | Ya | Tidak | Tidak | Tidak |
| Lihat dan kelola pengguna | Semua divisi | Tidak | Terbatas pada pengguna tertentu di divisinya | Tidak |
| Setujui atau tolak pendaftaran | Semua divisi | Tidak | Pendaftar dari divisinya | Tidak |
| Kelola role dan divisi | Ya | Tidak | Tidak | Tidak |
| Lihat log aktivitas | Ya | Tidak | Tidak | Tidak |
| Lihat dan ekspor laporan | Semua divisi | Divisi sendiri | Divisi sendiri | Divisi sendiri |
| Kelola profil dan kata sandi sendiri | Ya | Ya | Ya | Ya |

**Catatan:** Role bawaan dapat diubah, ditambah, atau dihapus oleh Admin Utama. Untuk kepastian hak akun yang sedang digunakan, periksa menu yang tampil atau tanyakan kepada Admin Utama.

### 4.3 Batas Cakupan Data

1. Admin Utama dapat memilih divisi pada beberapa dashboard, daftar transaksi, laporan, dan daftar administratif.
2. Pengguna non-admin umumnya hanya melihat barang, transaksi, dan pengguna pada divisinya.
3. Pada daftar permintaan, pengguna dari divisi pemohon maupun divisi tujuan dapat melihat permintaan yang melibatkan divisinya.
4. Data master kategori, satuan, supplier, dan lokasi gudang tidak ditampilkan sebagai data per divisi.

> **Peringatan:** Jangan menganggap semua menu yang terlihat memberikan hak untuk melakukan semua tindakan. Controller aplikasi memeriksa hak akses lagi saat data disimpan.

---

## 5. Persyaratan Penggunaan

> **Tujuan bab:** Menjelaskan perangkat dan koneksi yang diperlukan tanpa menetapkan spesifikasi yang tidak ditentukan aplikasi.

### 5.1 Browser

- Gunakan browser web modern yang masih mendapat pembaruan keamanan.
- Pastikan JavaScript aktif.
- Aplikasi tidak menetapkan versi minimum browser tertentu.

### 5.2 Koneksi

- Perangkat harus dapat mengakses alamat aplikasi melalui jaringan yang ditentukan instansi.
- Tampilan memuat sejumlah aset antarmuka dari layanan eksternal, termasuk Google Fonts dan CDN. Koneksi yang memblokir layanan tersebut dapat memengaruhi tampilan atau komponen halaman.
- Aplikasi tidak menyediakan mode kerja luring.

### 5.3 Perangkat

Aplikasi dapat dibuka melalui komputer, laptop, tablet, atau telepon pintar dengan browser. Komputer atau laptop lebih nyaman untuk mengisi tabel dan formulir yang memiliki banyak kolom. Pada layar kecil, beberapa tabel dapat digulir secara horizontal.

> **Catatan:** Alamat aplikasi, spesifikasi jaringan internal, browser yang disetujui instansi, serta dukungan teknis ditetapkan oleh pengelola sistem; informasi tersebut tidak dicantumkan dalam kode aplikasi.

---

## 6. Panduan Penggunaan per Role

> **Tujuan bab:** Memberikan langkah penggunaan dari akses akun sampai tindakan yang tersedia bagi setiap role.

### 6.1 Pendaftaran Mandiri dan Persetujuan Akun

1. Buka halaman pendaftaran melalui alamat aplikasi dan pilih **Daftar Akun Baru** jika tautan tersebut tersedia. Jika tidak terlihat, buka alamat `/register` pada domain aplikasi.
2. Isi **Nama Lengkap**, **Alamat Email**, **Pilih Divisi / Bidang**, dan kata sandi beserta konfirmasinya. **NIP / ID Pegawai** dan **Nomor HP** bersifat opsional.
3. Jawab pertanyaan **Verifikasi Keamanan** dengan benar.
4. Tekan **Daftar Akun**. Akun mandiri otomatis mendapat role **Petugas Gudang** dan berstatus menunggu persetujuan.
5. Tunggu Pengelola divisi yang dipilih atau Admin Utama menyetujui pendaftaran. Akun yang masih menunggu atau ditolak tidak dapat digunakan untuk masuk.
6. Setelah disetujui, buka halaman masuk dan gunakan email serta kata sandi yang didaftarkan.
7. Jika pendaftaran ditolak, baca alasan yang ditampilkan bila ada, lalu gunakan kembali formulir pendaftaran untuk mendaftar ulang.

[Gambar 6.1: Formulir Pendaftaran Akun]

> **Peringatan:** Pendaftaran mandiri tidak membuat akun Pengelola, Admin Utama, atau Pimpinan. Role tersebut dibuat oleh Admin Utama melalui **Manajemen Pengguna**.

### 6.2 Masuk, Keluar, dan Pengaturan Profil

#### Masuk

1. Buka halaman masuk aplikasi.
2. Isi **Email** dan **Password**.
3. Bila diperlukan, centang **Remember me**.
4. Tekan **Log in**.
5. Jika lupa kata sandi, pilih **Forgot your password?**, masukkan email, lalu ikuti tautan pemulihan yang dikirim ke email.

[Gambar 6.2: Halaman Login]

#### Keluar

1. Tekan ikon atau tombol **Logout** di bagian bawah sidebar.
2. Aplikasi mengakhiri sesi dan mengembalikan pengguna ke halaman awal.

#### Profil

1. Pilih nama atau foto profil di bagian bawah sidebar.
2. Ubah informasi profil yang tersedia, seperti nama, email, nomor telepon, alamat, atau foto.
3. Untuk foto profil, gunakan JPG, PNG, atau WEBP dengan ukuran maksimum 2 MB.
4. Tekan **Save** untuk menyimpan perubahan.
5. Gunakan formulir kata sandi pada halaman profil untuk memperbarui kata sandi. Untuk menghapus akun sendiri, formulir meminta kata sandi saat ini.

[Gambar 6.3: Halaman Profil]

### 6.3 Langkah Umum Membaca Dashboard dan Notifikasi

1. Setelah masuk, buka **Dashboard**.
2. Tinjau jumlah jenis barang, nilai stok, stok minimum, dan informasi kedaluwarsa.
3. Admin Utama dapat memilih **Filter Bidang** untuk menampilkan ringkasan satu divisi; pilih **Semua Divisi (Global)** untuk kembali ke ringkasan global.
4. Jika ada pemberitahuan, tekan ikon lonceng di bagian atas. Pilih pemberitahuan yang relevan untuk membuka halaman terkait.
5. Tekan **Tandai Dibaca** untuk menandai notifikasi sebagai sudah dibaca.

[Gambar 6.4: Dashboard dan Notifikasi]

### 6.4 Admin Utama

Admin Utama memiliki akses lintas divisi untuk sebagian besar modul.

#### Melihat dan mengelola data barang

1. Buka **Data Barang**.
2. Gunakan pencarian atau filter divisi, kategori, kondisi, dan status untuk menemukan barang.
3. Untuk menambahkan barang, buka formulir tambah barang, pilih divisi, isi kode dan nama barang, kategori, satuan, harga beli, stok minimum, kondisi, serta status. Lokasi, tanggal kedaluwarsa, merek, foto, dan deskripsi dapat diisi bila relevan.
4. Tekan **Simpan**. Barang baru mulai dengan stok 0; catat jumlah awal melalui **Stok Masuk**.
5. Buka detail barang untuk melihat riwayat stok dan pemeliharaan. Gunakan fungsi ubah atau hapus hanya bila diperlukan.

[Gambar 6.5: Daftar Data Barang]

#### Mengelola data master pendukung

1. Buka **Kategori Barang**, **Satuan (UOM)**, **Supplier/Rekanan**, atau **Lokasi Gudang**.
2. Tambahkan atau ubah data sesuai formulir, kemudian simpan.
3. Kategori, satuan, dan lokasi yang masih dipakai oleh barang tidak dapat dihapus. Selesaikan keterkaitan barang terlebih dahulu.

#### Mengelola akun dan persetujuan

1. Buka **Persetujuan Akun**.
2. Cari pendaftar atau gunakan filter status dan divisi.
3. Periksa nama, email, divisi, dan keterangan pendaftar.
4. Tekan **Setujui** untuk satu akun, atau pilih beberapa pendaftar lalu tekan **Setujui Dipilih**.
5. Untuk menolak, tekan **Tolak**, isi alasan bila diperlukan, lalu konfirmasikan penolakan.
6. Untuk membuat akun langsung, buka **Manajemen Pengguna**, pilih formulir pengguna baru, tentukan role dan divisi, lalu tekan **Simpan Pengguna**. Akun yang dibuat dari menu ini berstatus disetujui.

[Gambar 6.6: Persetujuan Akun]

> **Catatan:** Admin Utama dapat membuat akun role apa pun yang tersedia. Pengelola hanya dapat membuat akun Petugas Gudang untuk divisinya.

#### Mengelola role, divisi, dan log

1. Buka **Role & Hak Akses** untuk menambah atau mengubah role dan izinnya. Isian **Role Global (akses semua divisi)** memberi cakupan global.
2. Buka **Kelola Divisi** untuk menambah, mengubah, menonaktifkan, atau menghapus divisi.
3. Buka **Log Aktivitas** untuk meninjau atau mengekspor catatan aktivitas.
4. Sebelum menonaktifkan divisi, pastikan tidak ada permintaan berstatus disetujui yang menunggu penerimaan.

> **Peringatan:** Menghapus divisi juga menghapus akun pengguna pada divisi tersebut. Stok barang dan riwayat transaksi dipertahankan oleh aplikasi. Tinjau kembali keputusan ini sebelum menekan **Hapus**.

#### Melakukan transfer barang antar divisi

1. Buka **Transfer Barang**, kemudian tekan **Transfer Barang Baru**.
2. Pilih **Divisi Asal**. Pilih barang yang tersedia dari daftar yang muncul.
3. Pilih **Divisi Tujuan** yang berbeda dari divisi asal.
4. Isi jumlah yang tidak melebihi stok tersedia. Tambahkan **Catatan / Nomor Berita Acara Serah Terima (BAST)** bila ada.
5. Periksa kembali divisi dan jumlah, lalu kirim formulir transfer.
6. Setelah berhasil, sistem mengurangi stok di divisi asal, menambah atau membuat data barang berkode sama di divisi tujuan, dan mencatat transaksi serta log aktivitas.

[Gambar 6.7: Formulir Transfer Barang]

### 6.5 Pengelola Divisi

Pengelola menjalankan operasional di divisinya, mengelola barang dan pengguna yang dibatasi, serta menangani permintaan antar divisi.

#### Mengelola barang dan transaksi

1. Buka **Data Barang** untuk melihat barang divisi sendiri.
2. Tambahkan atau ubah barang bila diperlukan. Divisi pada barang baru otomatis mengikuti divisi akun.
3. Catat penambahan persediaan melalui **Stok Masuk**. Pilih barang, isi jumlah, harga beli saat ini, tanggal, dan informasi pendukung seperti supplier, nomor BAST, sumber dana, atau keterangan. Tekan **Simpan**.
4. Catat pengeluaran melalui **Stok Keluar**. Pilih barang, jumlah, alasan, tanggal, lalu isi lokasi pemasangan atau keterangan bila relevan. Tekan **Simpan**.
5. Buka **Laporan & Ekspor** untuk memeriksa ringkasan stok dan riwayat.
6. Jika riwayat transaksi perlu dibatalkan, gunakan tindakan hapus pada transaksi yang sesuai bila tersedia. Penghapusan stok masuk mengurangi stok kembali; penghapusan stok keluar menambahkan stok kembali.

[Gambar 6.8: Formulir Stok Masuk]

> **Peringatan:** Jumlah stok keluar tidak boleh melebihi stok yang tersedia. Jika alasan keluar adalah **Dipasang** dan stok barang menjadi 0, status barang otomatis menjadi **Terpasang**.

#### Mencatat pemeliharaan

1. Buka **Pemeliharaan**, kemudian pilih formulir tambah pemeliharaan.
2. Pilih **Barang yang sudah terdaftar** jika barang berada di gudang, atau **Barang dari luar / belum terdaftar** untuk aset yang belum ada di data master.
3. Isi jumlah, tanggal, deskripsi kerusakan, tindakan, biaya, dan petugas.
4. Untuk barang yang sudah terdaftar, jumlah yang diperbaiki harus tersedia di stok. Saat disimpan, jumlah tersebut dicatat sebagai stok keluar dan barang berstatus **Dalam Perbaikan**.
5. Setelah barang selesai diperbaiki, buka catatannya dan gunakan tombol **Sudah Diperbaiki** bila tersedia. Sistem menambahkan kembali jumlah ke stok, mengubah kondisi menjadi **Baik**, dan mencatat stok masuk.

[Gambar 6.9: Formulir Pemeliharaan]

#### Mengajukan permintaan barang

1. Buka **Permintaan Barang**, lalu tekan **Ajukan Permintaan Baru**.
2. Pilih **Divisi Tujuan (Pemilik Barang)**. Divisi tujuan harus berbeda dari divisi sendiri.
3. Pilih barang dari daftar yang tersedia, isi jumlah, dan tulis alasan/keperluan.
4. Tekan **Kirim Pengajuan**.
5. Pantau status melalui daftar atau halaman **Detail**. Permintaan dapat dibatalkan oleh pemohon selama statusnya **Menunggu**.
6. Setelah disetujui dan barang diterima, konfirmasikan penerimaan dengan **Terima Barang**.

[Gambar 6.10: Formulir Permintaan Barang]

#### Mengelola pengguna dan persetujuan di divisi

1. Buka **Persetujuan Akun** untuk memeriksa pendaftaran yang masuk ke divisi sendiri.
2. Tinjau data pendaftar, kemudian pilih **Setujui** atau **Tolak**. Pengelola hanya dapat memproses pendaftar dari divisinya.
3. Buka **Manajemen Pengguna** untuk melihat pengguna yang dapat dikelola pada divisi sendiri.
4. Pengelola dapat membuat akun Petugas Gudang dan memperbarui data pengguna yang diizinkan aplikasi. Akun yang dibuat lewat menu ini langsung disetujui.
5. Untuk akun yang sudah disetujui, gunakan tindakan status aktif/nonaktif jika tersedia. Akun nonaktif tidak dapat memakai aplikasi; akun pada divisi nonaktif tidak dapat diaktifkan sampai divisinya aktif kembali.

### 6.6 Petugas Gudang

Petugas Gudang berfokus pada pencatatan operasional barang di divisinya.

1. Buka **Data Barang** untuk mencari dan melihat detail barang pada divisi sendiri. Role bawaan ini tidak memiliki izin menambah, mengubah, atau menghapus data barang.
2. Gunakan **Stok Masuk** untuk mencatat barang yang diterima; lengkapi barang, jumlah, harga beli, tanggal, serta informasi pendukung yang tersedia.
3. Gunakan **Stok Keluar** untuk mencatat jumlah yang dikeluarkan, alasan, tanggal, dan keterangan. Akun yang sedang masuk dicatat sebagai pelaksana.
4. Gunakan **Pemeliharaan** untuk mencatat barang rusak dan memperbarui catatan sampai selesai diperbaiki.
5. Buka **Laporan & Ekspor** untuk melihat atau mengunduh laporan yang diizinkan.
6. Hubungi Pengelola divisi jika perlu membuat permintaan antar divisi atau mengubah data barang.

[Gambar 6.11: Menu Petugas Gudang]

### 6.7 Pimpinan Divisi

Pimpinan memiliki akses baca pada data barang, permintaan yang terkait dengan divisinya, dan laporan.

1. Buka **Dashboard** untuk melihat ringkasan divisi.
2. Buka **Data Barang** untuk mencari barang dan membaca detailnya. Role bawaan ini tidak dapat mengubah data.
3. Buka **Permintaan Barang** untuk melihat permintaan yang melibatkan divisi sendiri. Pengajuan dan pemrosesan dilakukan oleh Pengelola.
4. Buka **Laporan & Ekspor**, pilih jenis laporan dan filter yang tersedia, lalu tekan **Filter**.
5. Untuk mengunduh laporan, pilih **Ekspor**, lalu **PDF** atau **Excel**.

[Gambar 6.12: Tampilan Laporan Pimpinan]

---

## 7. Alur Permintaan dan Pemindahan Barang

> **Tujuan bab:** Menjelaskan perbedaan proses permintaan barang dan transfer langsung, termasuk perubahan stok pada setiap tahap.

### 7.1 Permintaan Barang Antar Divisi

Pengelola divisi pemohon mengajukan permintaan. Pengelola divisi tujuan memeriksa dan menyetujui atau menolak. Setelah disetujui, stok divisi pemberi berkurang; stok divisi pemohon bertambah setelah penerimaan dikonfirmasi.

```mermaid
flowchart TD
    A([Mulai]) --> B[Pengelola divisi pemohon membuka Permintaan Barang]
    B --> C[Pilih divisi tujuan, barang tersedia, jumlah, dan alasan]
    C --> D{Data valid dan stok tujuan mencukupi?}
    D -- Tidak --> E[Tampilkan kesalahan; pemohon memperbaiki data]
    E --> C
    D -- Ya --> F[Permintaan tersimpan dengan status Menunggu]
    F --> G[Pengelola divisi tujuan meninjau permintaan]
    G --> H{Keputusan}
    H -- Ditolak --> I[Catat alasan penolakan dan beri tahu pemohon]
    I --> Z([Selesai])
    H -- Disetujui --> J{Stok masih mencukupi?}
    J -- Tidak --> K[Permintaan tidak dapat dipenuhi; tampilkan pesan stok]
    K --> Z
    J -- Ya --> L[Kurangi stok divisi pemberi dan catat stok keluar]
    L --> M[Status Disetujui; menunggu konfirmasi penerimaan]
    M --> N[Pemohon atau pihak berwenang di divisi pemohon menerima barang]
    N --> O[Tambah stok divisi pemohon dan catat stok masuk]
    O --> P[Status menjadi Selesai]
    P --> Z
    F -. Selama status Menunggu .-> Q[Pemohon dapat membatalkan permintaan]
    Q --> Z
```

**Status yang digunakan:** **Menunggu**, **Disetujui**, **Ditolak**, **Dibatalkan**, dan **Selesai**. Pengajuan yang belum diproses hanya dapat dibatalkan oleh pemohonnya.

### 7.2 Transfer Barang Langsung

Transfer berbeda dari permintaan. Admin Utama menentukan divisi asal, barang, divisi tujuan, jumlah, dan catatan. Perubahan stok berlangsung langsung setelah transfer berhasil disimpan.

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin Utama membuka Transfer Barang]
    B --> C[Pilih divisi asal dan barang]
    C --> D[Pilih divisi tujuan yang berbeda]
    D --> E[Isi jumlah dan catatan atau nomor BAST]
    E --> F{Barang berasal dari divisi asal dan stok mencukupi?}
    F -- Tidak --> G[Tampilkan kesalahan validasi]
    G --> C
    F -- Ya --> H[Kurangi stok barang pada divisi asal]
    H --> I[Tambah atau buat barang berkode sama di divisi tujuan]
    I --> J[Catat transfer, stok keluar, stok masuk, dan log aktivitas]
    J --> K([Selesai])
```

> **Peringatan:** Transfer langsung segera mengubah stok kedua divisi. Periksa kembali divisi asal, divisi tujuan, barang, dan jumlah sebelum mengirim formulir.

---

## 8. Pesan Error Umum dan Solusinya

> **Tujuan bab:** Membantu pengguna memahami pesan yang berasal dari autentikasi, validasi formulir, hak akses, atau ketersediaan stok.

| Pesan atau kondisi | Penyebab umum | Tindakan yang disarankan |
|---|---|---|
| “Jawaban verifikasi keamanan (CAPTCHA) salah.” | Jawaban hitung pada formulir pendaftaran tidak sesuai. | Hitung ulang angka pada pertanyaan CAPTCHA dan kirim kembali formulir. |
| “Alamat email sudah terdaftar.” | Email sudah digunakan oleh akun yang bukan berstatus ditolak. | Masuk dengan akun tersebut atau gunakan **Forgot your password?**. Jika statusnya ditolak, gunakan alur pendaftaran ulang. |
| “Divisi yang dipilih tidak aktif.” | Divisi tidak aktif atau tidak lagi dapat dipilih. | Pilih divisi aktif yang tersedia atau hubungi Admin Utama. |
| Akun masih menunggu persetujuan. | Pendaftaran belum disetujui. | Hubungi Pengelola divisi pilihan atau Admin Utama dan tunggu persetujuan sebelum masuk kembali. |
| Pendaftaran ditolak; alasan dapat ditampilkan. | Pengelola atau Admin menolak pendaftaran. | Periksa alasan penolakan, perbaiki data bila perlu, lalu daftar ulang menggunakan formulir. |
| “Akun Anda sedang dinonaktifkan. Hubungi Admin Utama untuk mengaktifkannya kembali.” | Admin menonaktifkan akun. | Hubungi Admin Utama. |
| Akun tidak dapat digunakan karena divisinya nonaktif. | Divisi akun sedang dinonaktifkan. | Hubungi Admin Utama untuk memastikan status divisi. |
| Kredensial tidak cocok atau terlalu banyak percobaan masuk. | Email/kata sandi salah atau batas percobaan login tercapai. | Periksa email dan kata sandi; gunakan pemulihan kata sandi bila perlu. Jika dibatasi, tunggu durasi yang ditampilkan lalu coba lagi. |
| “Akses ditolak. Anda tidak memiliki izin …” atau halaman tidak dapat dibuka. | Role tidak memiliki izin atau data berada di luar cakupan divisi. | Pastikan memakai akun yang tepat. Minta Admin Utama memeriksa role dan izin. |
| “Stok tidak cukup” atau jumlah melebihi stok tersedia. | Jumlah keluar, diminta, atau ditransfer lebih besar dari stok terbaru. | Periksa stok saat ini dan masukkan jumlah yang tersedia atau lebih kecil. |
| Barang tidak berada di divisi yang dipilih. | Barang tidak cocok dengan divisi sumber/tujuan pada formulir. | Pilih divisi yang benar lalu pilih kembali barang dari daftar divisi tersebut. |
| Permintaan sudah diproses atau tidak dapat dibatalkan. | Status permintaan bukan lagi **Menunggu**. | Buka detail permintaan untuk memeriksa status. Permintaan selesai atau ditanggapi tidak dapat dibatalkan. |
| Data kategori, satuan, atau lokasi tidak dapat dihapus. | Data masih digunakan oleh barang. | Perbarui data barang terkait terlebih dahulu atau pertahankan data master tersebut. |
| Pesan validasi tampil di bawah kolom formulir. | Kolom wajib kosong atau format/nilai tidak sesuai aturan. | Baca pesan di bawah kolom yang ditandai, koreksi isian, lalu kirim ulang. |

> **Catatan:** Pesan validasi email/kata sandi dan kolom lain dapat mengikuti bahasa bawaan Laravel. Gunakan teks yang muncul pada formulir sebagai petunjuk, karena tidak semua pesan validasi dikustomisasi dalam kode.

---

## 9. FAQ

> **Tujuan bab:** Menjawab pertanyaan umum tentang penggunaan dan batas fitur aplikasi.

### Mengapa saya belum dapat masuk setelah mendaftar?

Akun mandiri berstatus menunggu persetujuan. Pengelola divisi pilihan atau Admin Utama harus menyetujui akun terlebih dahulu.

### Apakah saya dapat mendaftar sebagai Pengelola atau Pimpinan?

Tidak melalui pendaftaran mandiri. Formulir mandiri memberikan role Petugas Gudang. Admin Utama membuat akun Pengelola, Pimpinan, dan Admin melalui **Manajemen Pengguna**.

### Mengapa barang dari divisi lain tidak terlihat?

Daftar barang dan transaksi operasional pengguna non-admin dibatasi ke divisinya. Untuk memperoleh barang dari divisi lain, Pengelola dapat menggunakan **Permintaan Barang**.

### Mengapa menu untuk menambah barang atau membuat permintaan tidak tampil?

Role bawaan Petugas Gudang dan Pimpinan tidak memiliki izin tersebut. Hubungi Pengelola divisi atau Admin Utama jika menu diperlukan untuk tugas Anda.

### Kapan stok divisi pemohon bertambah pada proses permintaan?

Setelah divisi tujuan menyetujui, lalu penerimaan dikonfirmasi melalui **Terima Barang**. Persetujuan mengurangi stok divisi pemberi; konfirmasi penerimaan mencatat stok masuk bagi divisi pemohon.

### Apakah Admin Utama dapat menyetujui permintaan barang?

Controller aplikasi melarang Admin Utama menyetujui permintaan. Pemrosesan persetujuan ditujukan kepada Pengelola divisi tujuan. Ada perbedaan tampilan pada tindakan penolakan Admin yang dicatat pada Bab 12.

### Apa beda permintaan dan transfer barang?

Permintaan memerlukan keputusan divisi tujuan dan konfirmasi penerimaan. Transfer dicatat langsung oleh Admin Utama dan segera mengubah stok divisi asal serta tujuan.

### Mengapa saya tidak dapat menghapus kategori, satuan, atau lokasi?

Data master yang masih digunakan oleh satu atau lebih barang tidak dapat dihapus.

### Bagaimana cara mendapatkan laporan?

Buka **Laporan & Ekspor**, pilih jenis laporan dan filter, lalu tekan **Filter**. Untuk mengunduh, pilih **Ekspor**, kemudian **PDF** atau **Excel**.

### Apa yang harus dilakukan jika lupa kata sandi?

Pada halaman masuk, pilih **Forgot your password?**, masukkan email, lalu ikuti tautan pemulihan. Jika email pemulihan tidak diterima, hubungi petugas dukungan instansi.

---

## 10. Glosarium

> **Tujuan bab:** Menyamakan pemahaman atas istilah operasional yang digunakan di dalam aplikasi.

| Istilah | Penjelasan |
|---|---|
| Admin Utama | Role dengan akses administratif lintas divisi, termasuk pengelolaan role, divisi, dan log aktivitas. |
| BAST | Berita Acara Serah Terima; nomor atau keterangannya dapat dicatat pada transaksi yang tersedia. |
| Barang dari luar | Barang/aset yang belum terdaftar sebagai barang master dan dicatat melalui formulir pemeliharaan. |
| Divisi asal | Divisi yang stoknya dikurangi pada transfer langsung. |
| Divisi pemohon | Divisi yang mengajukan permintaan barang. |
| Divisi tujuan | Divisi yang memiliki barang yang diminta atau menerima barang melalui transfer. |
| Ekspor | Mengunduh laporan dalam format PDF atau Excel. |
| Pengelola Divisi | Role yang mengelola kegiatan operasional dan persetujuan tertentu di divisinya. |
| Pimpinan Divisi | Role baca-saja untuk barang, permintaan, dan laporan divisinya. |
| Petugas Gudang | Role operasional untuk melihat barang, mencatat stok, pemeliharaan, dan laporan divisinya. |
| Role Global | Role yang diatur memiliki cakupan akses global melalui konfigurasi izin. |
| Stok minimum | Batas stok yang dipakai aplikasi untuk menandai barang yang perlu diperhatikan pada dashboard. |
| Status pemeliharaan | Keadaan catatan perbaikan, misalnya **Dalam Perbaikan** atau **Sudah Diperbaiki**. |
| Transfer barang | Pencatatan perpindahan stok langsung dari divisi asal ke divisi tujuan oleh Admin Utama. |

---

## 11. Lampiran

> **Tujuan bab:** Menyediakan tempat untuk mencantumkan saluran bantuan yang ditetapkan oleh instansi.

### Kontak Admin atau Helpdesk

- Nama/unit: **[ISI]**
- Nomor telepon/WhatsApp: **[ISI]**
- Alamat email: **[ISI]**
- Jam layanan: **[ISI]**

Saat meminta bantuan, sampaikan nama akun, divisi, nama menu, waktu kejadian, dan pesan error yang tampil. Jangan mengirimkan kata sandi kepada pihak lain.

---

## 12. Catatan untuk Developer

> **Tujuan bab:** Mencatat ketidakjelasan atau perbedaan antara alur UI, dokumentasi yang ada, dan implementasi yang perlu dikonfirmasi sebelum panduan dianggap final.

1. **Verifikasi email:** Route utama memakai middleware `verified`, tetapi model `User` tidak mengimplementasikan `MustVerifyEmail`. Controller pendaftaran juga tidak mengirim email verifikasi dan mengarahkan pengguna ke halaman login, bukan login otomatis. Konfirmasi apakah verifikasi email memang harus diterapkan atau middleware/dokumentasi perlu disesuaikan.
2. **Flowchart lama:** `FLOWCHART.md` menggambarkan pengguna otomatis masuk setelah registrasi dan membahas verifikasi email. Alur tersebut tidak cocok dengan controller pendaftaran saat ini yang menyimpan akun sebagai `pending` dan mengarahkan pengguna ke login.
3. **Branding aplikasi:** Nama yang tertanam pada beberapa judul/tampilan adalah **SIM Stok Dishub Banjarmasin**, sedangkan sampul panduan menggunakan **SIGAP Dishub** sesuai pilihan pemilik proyek. Konfirmasi apakah branding aplikasi juga akan diubah.
4. **Izin permintaan untuk Admin Utama:** Role global Admin Utama melewati pemeriksaan permission umum, tetapi controller permintaan secara eksplisit menolak pembuatan dan persetujuan oleh Admin. Controller penerimaan mengizinkan Admin, sementara tindakan penolakan Admin ditampilkan pada daftar permintaan namun tidak ditampilkan pada detail. Samakan kebijakan dan tampilan tombol agar alurnya jelas.
5. **Ekspor “Semua Laporan”:** Pada ekspor Excel, mode `semua` jatuh ke ekspor laporan stok, sedangkan tampilan laporan menyebut pilihan “Semua Laporan”. Pastikan perilaku ekspor sesuai maksud label.
6. **Versi aplikasi:** Tidak ditemukan deklarasi versi aplikasi yang ditujukan kepada pengguna. Versi 1.0 pada sampul adalah versi dokumen panduan, bukan klaim versi perangkat lunak.
7. **Persyaratan browser/jaringan:** Kode tidak menetapkan versi minimum browser atau spesifikasi koneksi. Beberapa aset antarmuka dimuat dari CDN eksternal; uji pada jaringan operasional Dishub dan nyatakan browser yang didukung setelah diverifikasi.
8. **Penghapusan divisi:** Kode menghapus akun yang terhubung ketika divisi dihapus, mempertahankan stok dan riwayat transaksi, serta membatalkan permintaan yang masih menunggu. Validasi kembali kebijakan penghapusan ini dengan pemilik proses.
9. **Label autentikasi:** Sebagian tampilan autentikasi/profil masih menggunakan label bahasa Inggris, seperti **Log in**, **Remember me**, **Forgot your password?**, dan **Save**. Panduan mempertahankan label yang ada; pertimbangkan konsistensi bahasa jika UI akan dilokalkan.

<div style="page-break-before: always;"></div>

## 13. Dokumentasi Perancangan Sistem

> **Tujuan bab:** Menyajikan gambaran interaksi pengguna, alur proses, urutan komunikasi, dan struktur data aplikasi. Diagram merangkum fitur yang dijelaskan pada panduan ini; sesuaikan kembali apabila implementasi aplikasi berubah.

### 13.1 Use Case Diagram

Diagram berikut menunjukkan fungsi sistem yang dapat digunakan setiap role. Data operasional pengguna non-admin dibatasi pada divisinya.

```mermaid
flowchart LR
    Calon["Calon Pengguna"]
    Admin["Admin Utama"]
    Pengelola["Pengelola Divisi"]
    Petugas["Petugas Gudang"]
    Pimpinan["Pimpinan Divisi"]

    subgraph SIGAP["Sistem SIGAP Dishub"]
        UC0(("Mendaftar akun dan menunggu persetujuan"))
        UC1(("Masuk, keluar, dan mengelola profil"))
        UC2(("Melihat dashboard dan notifikasi"))
        UC3(("Melihat dan memindai QR barang"))
        UC4(("Melihat data barang"))
        UC5(("Mengelola data barang dan data master"))
        UC6(("Mencatat stok masuk dan stok keluar"))
        UC7(("Mengelola pemeliharaan"))
        UC8(("Melihat permintaan sesuai divisi"))
        UC9(("Mengajukan permintaan barang"))
        UC10(("Menyetujui atau menolak permintaan"))
        UC11(("Mencatat penerimaan permintaan"))
        UC12(("Mencatat transfer antar divisi"))
        UC13(("Mengelola akun dan persetujuan pendaftaran"))
        UC14(("Mengelola role, divisi, dan log aktivitas"))
        UC15(("Melihat dan mengekspor laporan"))
    end

    Calon --- UC0
    Admin --- UC1
    Admin --- UC2
    Admin --- UC3
    Admin --- UC4
    Admin --- UC5
    Admin --- UC6
    Admin --- UC7
    Admin --- UC8
    Admin --- UC11
    Admin --- UC12
    Admin --- UC13
    Admin --- UC14
    Admin --- UC15

    Pengelola --- UC1
    Pengelola --- UC2
    Pengelola --- UC3
    Pengelola --- UC4
    Pengelola --- UC5
    Pengelola --- UC6
    Pengelola --- UC7
    Pengelola --- UC8
    Pengelola --- UC9
    Pengelola --- UC10
    Pengelola --- UC11
    Pengelola --- UC13
    Pengelola --- UC15

    Petugas --- UC1
    Petugas --- UC2
    Petugas --- UC3
    Petugas --- UC4
    Petugas --- UC6
    Petugas --- UC7
    Petugas --- UC15

    Pimpinan --- UC1
    Pimpinan --- UC2
    Pimpinan --- UC3
    Pimpinan --- UC4
    Pimpinan --- UC8
    Pimpinan --- UC15
```

#### Fungsi Sistem dan Hak Akses per Aktor

| Fungsi | Admin Utama | Pengelola Divisi | Petugas Gudang | Pimpinan Divisi |
|---|---|---|---|---|
| Dashboard, notifikasi, profil | Lintas divisi; profil sendiri | Divisi sendiri; profil sendiri | Divisi sendiri; profil sendiri | Divisi sendiri; profil sendiri |
| Lihat barang dan scan QR | Semua divisi | Divisi sendiri | Divisi sendiri | Divisi sendiri |
| Tambah, ubah, hapus barang | Semua divisi | Divisi sendiri | Tidak | Tidak |
| Kelola kategori, satuan, supplier, lokasi | Ya | Ya | Tidak | Tidak |
| Transaksi stok masuk/keluar | Semua divisi | Divisi sendiri | Divisi sendiri | Tidak |
| Pemeliharaan barang | Semua divisi | Divisi sendiri | Divisi sendiri | Tidak |
| Lihat permintaan | Semua divisi | Permintaan terkait divisi | Permintaan terkait divisi | Baca permintaan terkait divisi |
| Ajukan dan proses permintaan | Tidak dapat membuat atau menyetujui/menolak | Ya, sesuai divisi asal/tujuan | Tidak | Tidak |
| Catat penerimaan permintaan | Diizinkan controller | Pemohon atau pengguna berizin di divisi pemohon | Tidak memiliki izin pengajuan | Tidak |
| Transfer barang antar divisi | Ya | Tidak | Tidak | Tidak |
| Kelola akun dan persetujuan pendaftaran | Semua divisi | Terbatas pada divisinya | Tidak | Tidak |
| Kelola role, divisi, log aktivitas | Ya | Tidak | Tidak | Tidak |
| Lihat dan ekspor laporan | Semua divisi | Divisi sendiri | Divisi sendiri | Divisi sendiri |

Matriks ini mengikuti role bawaan aplikasi. Admin Utama dapat melihat permintaan lintas divisi, tetapi controller menolak Admin Utama membuat atau menyetujui/menolak permintaan. Hak akses aktual juga bergantung pada permission akun dan pemeriksaan cakupan divisi.

### 13.2 Activity Diagram Permintaan Barang

Alur ini menggambarkan permintaan oleh Pengelola divisi pemohon, keputusan Pengelola divisi tujuan, dan pencatatan penerimaan. Stok divisi tujuan berkurang saat permintaan disetujui, sedangkan stok divisi pemohon bertambah saat penerimaan dicatat.

```mermaid
flowchart TD
    A([Mulai]) --> B[Pengelola pemohon memilih divisi tujuan, barang, jumlah, dan alasan]
    B --> C{Divisi/barang sesuai dan jumlah valid?}
    C -- Tidak --> D[Tampilkan validasi; pemohon memperbaiki data]
    D --> B
    C -- Ya --> E{Stok divisi tujuan cukup saat diajukan?}
    E -- Tidak --> F[Tampilkan pesan stok tidak cukup]
    F --> B
    E -- Ya --> G[Simpan permintaan berstatus Menunggu]
    G --> H[Kirim notifikasi kepada divisi tujuan]
    H --> I{Pemohon membatalkan saat masih Menunggu?}
    I -- Ya --> J[Ubah status menjadi Dibatalkan]
    J --> Z([Selesai])
    I -- Tidak --> K[Pengelola divisi tujuan meninjau permintaan]
    K --> L{Keputusan divisi tujuan}
    L -- Tolak --> M[Simpan status Ditolak dan alasan opsional]
    M --> N[Kirim notifikasi penolakan kepada pemohon]
    N --> Z
    L -- Setujui --> O{Permintaan masih Menunggu?}
    O -- Tidak --> P[Tampilkan pesan bahwa permintaan sudah diproses]
    P --> Z
    O -- Ya --> Q{Stok terkini cukup?}
    Q -- Tidak --> R[Tampilkan pesan; status tetap Menunggu]
    R --> K
    Q -- Ya --> S[Kurangi stok divisi tujuan dan catat stok keluar]
    S --> T[Ubah status menjadi Disetujui dan beri notifikasi]
    T --> U[Pengelola pemohon mencatat penerimaan]
    U --> V{Permintaan Disetujui dan belum diterima?}
    V -- Tidak --> W[Tolak pencatatan penerimaan]
    W --> Z
    V -- Ya --> X[Tambah atau buat barang di divisi pemohon]
    X --> Y[Catat stok masuk, ubah status menjadi Selesai, dan beri notifikasi]
    Y --> Z
```

### 13.3 Sequence Diagram Permintaan Barang

Diagram urutan berikut menunjukkan validasi, persetujuan atau penolakan, perubahan stok, serta notifikasi yang dicatat aplikasi.

```mermaid
sequenceDiagram
    actor Pemohon as Pengelola Divisi Pemohon
    participant App as Aplikasi SIGAP
    participant DB as Database
    actor Tujuan as Pengelola Divisi Tujuan

    Pemohon->>App: Kirim barang, divisi tujuan, jumlah, dan alasan
    App->>DB: Periksa divisi, barang, dan stok tujuan
    alt Data tidak valid atau stok awal tidak cukup
        DB-->>App: Data tidak memenuhi aturan
        App-->>Pemohon: Tampilkan kesalahan validasi
    else Permintaan valid
        App->>DB: Simpan permintaan Menunggu dan notifikasi divisi tujuan
        App-->>Pemohon: Tampilkan konfirmasi pengajuan
        Tujuan->>App: Buka dan tinjau permintaan
        Tujuan->>App: Setujui atau tolak
        App->>DB: Periksa permission, divisi tujuan, dan status terkini
        alt Permintaan ditolak
            App->>DB: Simpan status Ditolak dan alasan opsional
            App->>DB: Simpan notifikasi untuk pemohon
            App-->>Tujuan: Tampilkan konfirmasi penolakan
        else Permintaan disetujui
            App->>DB: Kunci permintaan dan barang; periksa stok terkini
            alt Permintaan sudah diproses atau stok tidak cukup
                DB-->>App: Proses tidak dapat dilanjutkan
                App-->>Tujuan: Tampilkan pesan kesalahan
            else Permintaan masih Menunggu dan stok cukup
                App->>DB: Kurangi stok tujuan dan catat stok keluar
                App->>DB: Ubah status menjadi Disetujui dan simpan notifikasi
                App-->>Tujuan: Tampilkan konfirmasi persetujuan
            end
        end

        opt Pemohon mencatat penerimaan setelah disetujui
            Pemohon->>App: Konfirmasi barang diterima
            App->>DB: Periksa status Disetujui dan hak akses
            App->>DB: Tambah/buat barang pada divisi pemohon
            App->>DB: Catat stok masuk dan ubah status menjadi Selesai
            App->>DB: Simpan notifikasi untuk divisi tujuan
            App-->>Pemohon: Tampilkan konfirmasi penerimaan
        end
    end
```

### 13.4 Desain Database

Struktur berikut merangkum tabel inti aplikasi berdasarkan migrasi database. Kolom `id` menjadi primary key, sedangkan kolom berakhiran `_id` umumnya menjadi foreign key sesuai relasi pada diagram. Tabel bawaan Laravel untuk cache, sesi, antrean, dan reset kata sandi tidak ditampilkan.

```mermaid
erDiagram
    DIVISIONS o|--o{ USERS : "cakupan divisi"
    ROLES o|--o{ USERS : "role pengguna"
    USERS o|--o{ USERS : "persetujuan akun"
    ROLES ||--o{ PERMISSION_ROLE : "memiliki"
    PERMISSIONS ||--o{ PERMISSION_ROLE : "dipakai"

    DIVISIONS o|--o{ BARANGS : "menyimpan"
    KATEGORI_BARANGS ||--o{ BARANGS : "mengelompokkan"
    SATUANS ||--o{ BARANGS : "satuan"
    LOKASI_GUDANGS o|--o{ BARANGS : "lokasi"
    BARANGS ||--o{ STOK_MASUKS : "riwayat masuk"
    SUPPLIERS o|--o{ STOK_MASUKS : "pemasok"
    USERS o|--o{ STOK_MASUKS : "pencatat"
    BARANGS ||--o{ STOK_KELUARS : "riwayat keluar"
    USERS o|--o{ STOK_KELUARS : "petugas"
    BARANGS ||--o{ PEMELIHARAANS : "riwayat perawatan"
    USERS o|--o{ PEMELIHARAANS : "petugas"

    DIVISIONS o|--o{ BARANG_REQUESTS : "asal/tujuan"
    BARANGS ||--o{ BARANG_REQUESTS : "barang diminta"
    BARANGS o|--o{ BARANG_REQUESTS : "barang tujuan opsional"
    USERS o|--o{ BARANG_REQUESTS : "pemohon/penanggap"
    BARANGS ||--o{ BARANG_TRANSFERS : "barang dipindahkan"
    DIVISIONS o|--o{ BARANG_TRANSFERS : "asal atau tujuan"
    USERS o|--o{ BARANG_TRANSFERS : "pencatat transfer"

    USERS o|--o{ ACTIVITY_LOGS : "aktivitas"
    USERS o|--o{ NOTIFICATIONS : "penerima"
    DIVISIONS o|--o{ NOTIFICATIONS : "cakupan notifikasi"
    BARANGS ||--o{ SCAN_LOGS : "hasil pemindaian"
    USERS ||--o{ SCAN_LOGS : "pemindai"

    DIVISIONS {
        bigint id PK
        string name
        string code UK
        boolean is_active
    }
    USERS {
        bigint id PK
        bigint division_id FK
        bigint role_id FK
        bigint approved_by FK
        bigint rejected_by FK
        string email UK
        string role "role lama"
        string status
        boolean is_active
    }
    ROLES {
        bigint id PK
        string name
        string slug UK
        boolean is_global
    }
    PERMISSIONS {
        bigint id PK
        string name
        string slug UK
        string module
    }
    PERMISSION_ROLE {
        bigint role_id PK
        bigint permission_id PK
    }
    KATEGORI_BARANGS {
        bigint id PK
        string nama_kategori
    }
    SATUANS {
        bigint id PK
        string nama_satuan
    }
    SUPPLIERS {
        bigint id PK
        string nama_supplier
        string kontak
    }
    LOKASI_GUDANGS {
        bigint id PK
        string nama_gudang
        string nama_rak
    }
    BARANGS {
        bigint id PK
        bigint division_id FK
        bigint kategori_id FK
        bigint satuan_id FK
        bigint lokasi_gudang_id FK
        string kode_barang
        string nama_barang
        integer stok_akhir
        integer stok_minimum
    }
    STOK_MASUKS {
        bigint id PK
        bigint barang_id FK
        bigint supplier_id FK
        bigint user_id FK
        integer jumlah
        date tanggal_masuk
    }
    STOK_KELUARS {
        bigint id PK
        bigint barang_id FK
        bigint petugas_id FK
        integer jumlah
        string alasan_keluar
        date tanggal_keluar
    }
    PEMELIHARAANS {
        bigint id PK
        bigint barang_id FK
        bigint petugas_id FK
        integer jumlah
        string status
        date tanggal
    }
    BARANG_REQUESTS {
        bigint id PK
        bigint from_division_id FK
        bigint to_division_id FK
        bigint barang_id FK
        bigint target_barang_id FK
        bigint requester_id FK
        bigint responder_id FK
        integer quantity
        string status
    }
    BARANG_TRANSFERS {
        bigint id PK
        bigint barang_id FK
        bigint from_division_id FK
        bigint to_division_id FK
        bigint user_id FK
        integer quantity
    }
    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        string action_type
        text description
    }
    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        bigint division_id FK
        string title
        boolean is_read
    }
    SCAN_LOGS {
        bigint id PK
        bigint barang_id FK
        bigint user_id FK
        string scan_type
        string barcode_scanned
        string ip_address
    }
```

**Ringkasan fungsi tabel:**

- **Akun dan hak akses:** `users`, `divisions`, `roles`, `permissions`, dan `permission_role`.
- **Data inventaris:** `barangs`, `kategori_barangs`, `satuans`, `suppliers`, dan `lokasi_gudangs`.
- **Transaksi operasional:** `stok_masuks`, `stok_keluars`, dan `pemeliharaans`.
- **Perpindahan antar divisi:** `barang_requests` menyimpan proses permintaan dan penerimaan; `barang_transfers` menyimpan transfer langsung.
- **Pendukung aplikasi:** `activity_logs` mencatat aktivitas, `notifications` menyimpan notifikasi pengguna/divisi, dan `scan_logs` mencatat pemindaian barang.

`barangs` memiliki indeks unik gabungan pada `kode_barang` dan `division_id`, serta indeks unik pada `barcode`. Kolom `users.role` menyimpan role lama, sedangkan `role_id` menghubungkan akun dengan tabel role. `target_barang_id` pada permintaan diisi setelah barang diterima dan dicatat pada divisi pemohon.

### 13.5 Penempatan Foto Antarmuka (UI)

Ganti teks **[TEMPATKAN FOTO DI SINI]** dengan gambar tangkapan layar aplikasi. Tambahkan keterangan gambar di bawahnya. Pastikan informasi pribadi atau data sensitif disamarkan sebelum gambar dimasukkan ke dalam dokumen.

#### Foto 13.1 — Halaman Masuk dan Pendaftaran

**[TEMPATKAN FOTO UI HALAMAN MASUK / PENDAFTARAN DI SINI]**

*Gambar 13.1. Halaman masuk atau pendaftaran akun SIGAP Dishub.*

#### Foto 13.2 — Dashboard

**[TEMPATKAN FOTO UI DASHBOARD DI SINI]**

*Gambar 13.2. Dashboard dan ringkasan informasi persediaan.*

#### Foto 13.3 — Data Barang

**[TEMPATKAN FOTO UI DAFTAR ATAU DETAIL BARANG DI SINI]**

*Gambar 13.3. Daftar atau detail data barang.*

#### Foto 13.4 — Transaksi Stok

**[TEMPATKAN FOTO UI STOK MASUK / STOK KELUAR DI SINI]**

*Gambar 13.4. Formulir pencatatan transaksi stok.*

#### Foto 13.5 — Pemeliharaan

**[TEMPATKAN FOTO UI PEMELIHARAAN DI SINI]**

*Gambar 13.5. Daftar atau formulir pemeliharaan barang.*

#### Foto 13.6 — Permintaan dan Transfer Barang

**[TEMPATKAN FOTO UI PERMINTAAN / TRANSFER BARANG DI SINI]**

*Gambar 13.6. Halaman permintaan barang atau transfer antar divisi.*

#### Foto 13.7 — Laporan

**[TEMPATKAN FOTO UI LAPORAN DAN EKSPOR DI SINI]**

*Gambar 13.7. Halaman laporan dan pilihan ekspor.*

#### Foto 13.8 — Pengelolaan Akun

**[TEMPATKAN FOTO UI MANAJEMEN PENGGUNA / PERSETUJUAN AKUN DI SINI]**

*Gambar 13.8. Halaman manajemen pengguna atau persetujuan akun.*

#### Foto 13.9 — Pemindaian QR Barang

**[TEMPATKAN FOTO UI PEMINDAIAN QR BARANG DI SINI]**

*Gambar 13.9. Halaman pemindaian QR dan hasil pencarian detail barang.*

### 13.6 Flowchart Alur Umum Aplikasi

Flowchart berikut merangkum alur pengguna sejak masuk hingga menggunakan fitur sesuai role. Alur transaksi barang dan permintaan antar divisi dijelaskan lebih rinci pada Bab 7 dan subbab sebelumnya.

```mermaid
flowchart TD
    A([Mulai]) --> B{Sudah memiliki akun?}
    B -- Belum --> C[/Isi formulir pendaftaran/]
    C --> D{Data valid dan divisi aktif?}
    D -- Tidak --> E[Tampilkan kesalahan; perbaiki data]
    E --> C
    D -- Ya --> F[(Simpan akun berstatus Menunggu)]
    F --> G[Kirim notifikasi kepada Pengelola divisi dan Admin Utama]
    G --> H{Pendaftaran disetujui?}
    H -- Menunggu --> I[Tunggu keputusan]
    I --> H
    H -- Ditolak --> J[Tampilkan alasan; akun dapat didaftarkan ulang]
    J --> Z([Selesai])
    H -- Disetujui --> K[/Masukkan email dan kata sandi/]
    B -- Sudah --> K
    K --> L{Kredensial benar, akun aktif, dan disetujui?}
    L -- Tidak --> M[Tampilkan pesan kesalahan]
    M --> K
    L -- Ya --> N[Tampilkan dashboard sesuai role dan divisi]
    N --> O{Pilih fungsi yang diizinkan}
    O --> P[Barang, data master, dan scan QR]
    O --> Q[Stok masuk/keluar dan pemeliharaan]
    O --> R[Permintaan atau transfer sesuai role]
    O --> S[Pengguna, persetujuan, role, divisi, dan log]
    O --> T[Laporan dan ekspor]
    O --> U[Profil dan notifikasi]
    P --> V{Lanjut menggunakan aplikasi?}
    Q --> V
    R --> V
    S --> V
    T --> V
    U --> V
    V -- Ya --> N
    V -- Tidak --> W[Keluar dari aplikasi]
    W --> X[(Hapus sesi pengguna)]
    X --> Z
```
