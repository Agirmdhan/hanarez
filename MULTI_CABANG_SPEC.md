# Spesifikasi Perombakan: Multi-Cabang Kost (Laravel)

Dokumen ini adalah instruksi untuk coding agent. Baca seluruhnya sebelum mengubah kode. Kerjakan per fase, dan jalankan `php artisan test` di akhir tiap fase.

## 1. Konteks

Aplikasi manajemen kost berbasis Laravel (Blade + Tailwind + Alpine, DB MySQL di produksi). Saat ini hanya melayani **satu kost (Hanarez, 6 kamar)**. Tujuan: mendukung **banyak cabang kost milik satu pemilik** dalam **satu aplikasi dan satu database**.

Stack: Laravel 13, PHP 8.3, Breeze (auth), Blade, Tailwind 3, Vite.

Konvensi project yang harus dipertahankan:
- Primary key kustom: `id_user`, `id_kamar`, `id_pembayaran`, `id_laporan`, `id_pengumuman`, `id_galeri`.
- `User` memakai kolom `nama` (accessor `name`).
- Role: `admin` dan `penghuni`, dicek oleh middleware `role:<nama>`.
- Penghuni terhubung ke kamar lewat `users.id_kamar` (unique).
- Bahasa UI dan pesan: Indonesia.

## 2. Tujuan fitur

1. Admin bisa **mengelola banyak cabang** (tambah, ubah).
2. Admin bisa **menambah, mengubah, dan menonaktifkan kamar di cabang mana pun**. Tidak lagi dibatasi 6 kamar.
3. **Harga ditentukan per kamar**. Tiap cabang punya harga default yang jadi isian awal saat menambah kamar.
4. Penghuni melihat **cabang tempat dia tinggal dan harga kamarnya** di dashboard.
5. Admin punya **pemilih cabang** di dashboard. Semua data mengikuti cabang terpilih, plus opsi "Semua cabang" untuk ringkasan gabungan.
6. Calon penghuni memilih **cabang dulu, baru kamar** saat mendaftar.

Di luar cakupan (jangan dikerjakan sekarang): role admin per cabang, pembayaran online, multi-pemilik.

## 3. Perubahan database

Buat migration baru. **Jangan edit migration lama.** Lakukan secara bertahap supaya data Hanarez yang sudah ada tidak rusak.

### 3.1 Tabel baru `kosts`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id_kost` | id (PK) | |
| `nama` | string | contoh: "Hanarez Putri" |
| `slug` | string unique | |
| `alamat` | text nullable | |
| `deskripsi` | text nullable | untuk halaman about per cabang |
| `logo` | string nullable | path file |
| `harga_default` | decimal(12,2) default 0 | isian awal saat tambah kamar |
| `info_pembayaran` | text nullable | rekening / instruksi bayar, tampil di halaman pembayaran awal |
| `dokumen_syarat` | string nullable | path file S&K cabang ini |
| `aktif` | boolean default true | |
| timestamps | | |

### 3.2 Kolom baru di tabel yang sudah ada

- `kamars`: tambah `id_kost` (FK ke `kosts.id_kost`, `restrictOnDelete`), `aktif` boolean default true. **Ganti** unique `nomor_kamar` menjadi `unique(['id_kost','nomor_kamar'])`.
- `pengumumen`: tambah `id_kost` **nullable** (null = tampil di semua cabang).
- `galeri_kamars`: tambah `id_kost` nullable (null = umum).
- Tabel lain (`users`, `pembayarans`, `laporans`) **tidak** perlu `id_kost`. Cabang diturunkan dari `users.id_kamar -> kamars.id_kost`. Untuk kenyamanan query laporan keuangan, boleh tambah relasi `hasOneThrough` atau join, jangan duplikasi kolom.

### 3.3 Backfill data lama (wajib, dalam satu migration)

1. Insert satu baris `kosts` untuk Hanarez dengan nama "Hanarez Putri", `harga_default = 1900000`, dokumen S&K diisi path `dokumen/Syarat_dan_Ketentuan_Kos_Hanarez_Putri.docx`.
2. Set `id_kost` semua baris `kamars` yang ada ke kost tersebut. Kolom dibuat nullable dulu, di-backfill, baru diubah jadi NOT NULL.
3. Set `kamars.harga` yang bernilai 0 menjadi 1900000.
4. Set `id_kost` pengumuman dan galeri lama ke kost tersebut.
5. Migration harus aman dijalankan dua kali (cek `Schema::hasColumn`) dan punya `down()` yang masuk akal.

## 4. Perubahan kode

### 4.1 Model

- Buat `App\Models\Kost` (PK `id_kost`, relasi `kamars()`, scope `aktif()`).
- `Kamar`: tambah relasi `kost()`, fillable `id_kost` dan `aktif`. **Hapus `ensureDefaultRooms()`** dan semua pemanggilnya (`routes/web.php`, `Admin\DashboardController`, `RegisteredUserController`, `DatabaseSeeder`). Kamar sekarang dibuat admin, bukan otomatis.
- `Pengumuman` dan `GaleriKamar`: relasi `kost()`.
- `User`: helper `kost()` lewat kamar (accessor atau `hasOneThrough`).

### 4.2 Pemilihan cabang untuk admin

- Simpan cabang terpilih di session (`admin_kost_id`, null = semua). Sediakan `PATCH /admin/kost-aktif` untuk mengubahnya.
- Buat helper tunggal (misal `App\Support\KostScope` atau trait di controller admin) yang mengembalikan id cabang terpilih. **Semua query admin harus lewat helper ini**, jangan menyebar `session()` di banyak tempat.
- Tambah dropdown cabang di `layouts/admin.blade.php` (bagian header atau sidebar) dengan opsi "Semua cabang".

### 4.3 Halaman admin

- **Kelola cabang** (baru): `GET/POST/PUT /admin/kost`. Form: nama, alamat, deskripsi, logo, harga default, info pembayaran, dokumen S&K, status aktif.
- **Kelola kamar** (ubah `KamarController` dan view `admin/kamar/index`):
  - Tampilkan kamar sesuai cabang terpilih, kolom: cabang, nomor, tipe, harga, fasilitas, status, penghuni.
  - Form tambah kamar: pilih cabang, nomor, tipe, harga (prefill dari `harga_default`), fasilitas.
  - Edit kamar: nomor, tipe, harga, fasilitas, `aktif`. **Ganti `$request->all()` dengan data tervalidasi** (`$request->validate(...)`). Status `Terisi`/`Dipesan` tidak boleh diubah manual kalau ada penghuni terkait.
  - Kamar yang punya penghuni aktif atau riwayat tidak boleh dihapus. Cukup di-nonaktifkan (`aktif = false`).
  - Validasi unik nomor kamar **per cabang**: `Rule::unique('kamars','nomor_kamar')->where('id_kost', $idKost)`.
- **Dashboard admin**: hapus angka 6 yang di-hardcode. `totalKamar`, `totalPenghuni`, pembayaran menunggu, dan keluhan aktif dihitung sesuai cabang terpilih. Grid kamar menampilkan kamar milik cabang terpilih. Pada mode "Semua cabang", tampilkan kamar dikelompokkan per cabang.
- **Laporan keuangan** (index dan cetak): tambah filter cabang (default ikut cabang terpilih), dan kolom cabang di tabel. Tampilkan subtotal per cabang bila mode "Semua cabang".
- **Pengumuman dan galeri**: saat membuat, admin memilih cabang atau "Semua cabang" (id_kost null).

### 4.4 Harga dan tagihan

- Nominal tagihan **selalu** diambil dari `kamar->harga` milik penghuni, **bukan** konstanta 1900000. Ganti di:
  - `Admin\DashboardController@remind` (`$pembayaran->nominal = 1900000`)
  - `Penghuni\PembayaranController@store` (`'nominal' => 1900000`)
  - `routes/web.php` dashboard penghuni (`'nominalTagihan' => 1900000`)
  - `resources/views/penghuni/pembayaran-awal.blade.php` (teks "Rp1.900.000")
- `pembayarans.nominal` tetap disimpan sebagai snapshot saat tagihan dibuat. Perubahan harga kamar **tidak** boleh mengubah tagihan lama.

### 4.5 Sisi penghuni

- Dashboard penghuni dan halaman pembayaran awal menampilkan: **nama cabang, alamat cabang, nomor kamar, harga per bulan**. Info rekening diambil dari `kost->info_pembayaran`.
- Header dan logo di layout penghuni mengikuti cabang penghuni (bukan teks "Hanarez" tetap).
- Pengumuman: tampilkan yang `id_kost` null **atau** sama dengan cabang penghuni.
- Link S&K di halaman daftar dan pembayaran awal mengambil dokumen dari cabang kamar yang dipilih.

### 4.6 Pendaftaran calon penghuni

- Halaman depan (`/`): tampilkan daftar cabang aktif, tiap cabang berisi kamar tersedia dengan harganya.
- `RegisteredUserController`:
  - Hapus batas global `>= 6`. Ketersediaan ditentukan per kamar: `status = 'Tersedia'` dan `aktif = true`.
  - `kamar_id` jadi **wajib**. Hapus perilaku "ambil kamar kosong pertama" (yang sekarang bisa memilih kamar cabang mana saja).
  - Gunakan transaksi dan `lockForUpdate()` saat mengecek dan mengunci kamar, supaya dua orang tidak bisa mengambil kamar yang sama.
- Halaman register menampilkan kamar dikelompokkan per cabang, lengkap dengan harga.
- Halaman login dan register untuk tamu memakai branding netral (nama aplikasi). Branding cabang baru dipakai setelah login.

### 4.7 Otorisasi dan keamanan

- Saat ini hanya ada satu role `admin` yang boleh melihat semua cabang. Pastikan **setiap query admin lewat helper cabang** supaya nanti mudah dibatasi per admin.
- Route model binding admin (`Kamar`, `Pembayaran`, `Laporan`, dst.) tidak perlu dibatasi cabang untuk sekarang, tapi jangan sampai ada query yang diam-diam mengabaikan filter cabang terpilih.
- File upload:
  - Bukti pembayaran dan dokumen S&K penghuni **jangan** disimpan di disk `public`. Pindah ke disk privat dan sajikan lewat route yang mengecek otorisasi (admin, atau pemilik berkas).
  - Pastikan disk file bisa persisten di hosting yang dipakai (kalau deploy di platform serverless atau container, gunakan S3 atau R2 lewat `FILESYSTEM_DISK`, jangan disk lokal).

## 5. Bug yang HARUS diperbaiki lebih dulu (Fase 0)

Ditemukan saat membaca kode. Perbaiki sebelum fitur cabang, karena memengaruhi alur yang akan dipakai lebih banyak orang.

1. **`pembayarans.bukti_pembayaran` NOT NULL tanpa default**, tetapi `Admin\DashboardController@remind` membuat tagihan tanpa bukti, dan `Admin\PembayaranController@reject` mengisinya `null`. Keduanya error pada MySQL strict. Solusi: migration baru membuat kolom `nullable`.
2. **`laporans.status` hanya enum `aktif|selesai`**, tetapi controller menyimpan `proses` dan `dibatalkan`. Solusi: migration mengubah enum menjadi `aktif|proses|selesai|dibatalkan` (atau string dengan validasi), lalu sesuaikan query dashboard yang menghitung `keluhanAktif` (sekarang hanya `aktif`; putuskan apakah `proses` ikut dihitung).
3. **`Admin\KamarController@update`** memakai `$request->all()`. Ganti dengan validasi eksplisit (lihat 4.3).
4. **`Admin\PenghuniController@destroy`** menghapus user, dan `cascadeOnDelete` ikut menghapus semua riwayat pembayaran sehingga laporan keuangan berubah. Ganti: set `status = 'nonaktif'`, kosongkan `id_kamar`, set kamar ke `Tersedia`, dan **pertahankan** riwayat pembayaran. Pastikan `id_kamar` kosong tidak melanggar relasi yang ada.
5. **`payment_deadline` pendaftaran = `now()->addMinutes(5)`**. Konfirmasi dengan pemilik apakah ini memang disengaja. Jika tidak, jadikan konfigurasi (`config/kost.php`, default 24 jam). Pastikan `php artisan penghuni:expire-pending` benar-benar terjadwal (cek `routes/console.php`, tambahkan ke scheduler bila belum) dan cron di server memanggil `schedule:run`.
6. `users.id_kamar` bersifat `unique`. Ini tetap benar (satu kamar satu penghuni), tapi pastikan penghuni `expired`/`nonaktif` melepas `id_kamar` supaya kamar bisa dipakai lagi.

## 6. Urutan kerja

**Fase 0, bug fix** (bagian 5). Tambah test untuk: remind menghasilkan tagihan tanpa bukti, reject mengosongkan bukti, ubah status laporan ke `proses` dan `dibatalkan`.

**Fase 1, fondasi data.** Migration `kosts`, kolom `id_kost`, backfill, unique baru. Model `Kost` dan relasi. Hapus `ensureDefaultRooms()`. Aplikasi harus tetap berjalan persis seperti sebelumnya untuk data Hanarez (tidak ada perubahan perilaku yang terlihat).

**Fase 2, admin multi-cabang.** Helper cabang terpilih dan dropdown, CRUD cabang, CRUD kamar penuh, dashboard dan laporan keuangan terfilter.

**Fase 3, harga dan penghuni.** Ganti semua 1900000 hardcode, tampilan cabang dan harga di sisi penghuni, branding per cabang, pengumuman per cabang.

**Fase 4, pendaftaran.** Halaman depan per cabang, register wajib pilih kamar, penguncian kamar dengan transaksi.

**Fase 5, hardening.** File privat, scheduler, pembersihan teks "Hanarez" yang tersisa (`grep -rni hanarez resources app`).

## 7. Kriteria selesai

- Admin bisa menambah cabang baru, lalu menambah kamar dengan harga berbeda di cabang itu, tanpa menyentuh kode.
- Dua cabang boleh punya nomor kamar yang sama.
- Dashboard admin menampilkan angka yang benar per cabang dan gabungan.
- Penghuni melihat nama cabang, nomor kamar, dan harga yang benar. Tagihan bulanan memakai harga kamarnya.
- Mengubah harga kamar tidak mengubah tagihan yang sudah dibuat.
- Data Hanarez lama tetap utuh setelah migration (penghuni, pembayaran, laporan, galeri).
- Menghapus penghuni tidak menghilangkan riwayat pembayaran dari laporan keuangan.
- Dua pendaftar tidak bisa mengambil kamar yang sama secara bersamaan.
- `php artisan test` hijau, dengan test baru untuk: backfill, unique nomor kamar per cabang, nominal tagihan dari harga kamar, filter cabang di laporan keuangan, dan pendaftaran kamar yang sudah terisi.

## 8. Aturan untuk agent

- Jangan menjalankan `migrate:fresh` atau perintah yang menghapus data. Selalu minta backup database sebelum menjalankan migration backfill di data nyata.
- Ubah sesedikit mungkin file di luar cakupan. Jangan refactor gaya kode yang tidak terkait.
- Jika ada keputusan yang belum jelas (misal arti `proses` pada hitungan keluhan aktif), tulis asumsi di deskripsi commit, jangan menebak diam-diam.
- Satu fase satu commit (atau lebih), dengan pesan commit yang jelas.
