# PustakaNusa — Perpustakaan Digital

Aplikasi perpustakaan digital — **backend Laravel 12 + frontend
Vue 3 + Vite**, database SQLite, auth Laravel Sanctum (token).

> Buku hanya bisa dibaca di dalam aplikasi selama masa pinjam; **tidak ada
> endpoint unduh file mentah**. Buku contoh: 4 karya domain publik tua +
> 8 karya contoh orisinal, cover gradasi CSS + inisial (bukan cover penerbit).

Versi Python (fallback, jangan dihapus): `~/Projects/elib-ahm-replica`.

## Stack

- PHP 8.3.6, Laravel 12.74.0, Laravel Sanctum 4.5
- Vue 3.5.46 + Vite 7.3.8 (build ke `public/build`, disajikan Laravel — satu port saja)
- SQLite (`database/database.sqlite`)

## Instalasi (sekali, di VM ini)

PHP dan Composer **tidak selamat dari restart VM** (terpasang di luar home),
sedangkan kode proyek di `~/Projects` selamat. Setelah restart, ulangi langkah
ini sebelum menjalankan server:

```bash
# PHP 8.3 + ekstensi yang dibutuhkan Laravel
sudo apt-get update
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y php php-cli php-sqlite3 \
  php-mbstring php-xml php-curl php-zip php-bcmath php-intl php-gd php-common \
  unzip git curl

# Composer (ke /usr/local/bin — juga tidak selamat dari restart)
cd /tmp && curl -sS https://getcomposer.org/installer -o composer-setup.php
php composer-setup.php --install-dir=/usr/local/bin --filename=composer
rm -f composer-setup.php

# Dependensi proyek (vendor/ & node_modules/ ada di home, selamat dari restart)
cd ~/Projects/elib-ahm-laravel
composer install
npm install
npm run build
```

## Menjalankan

```bash
cd ~/Projects/elib-ahm-laravel
php artisan migrate --seed --force   # sekali saja / setelah reset DB
php artisan serve --host=127.0.0.1 --port=8000
# atau: bash start.sh
# buka http://127.0.0.1:8000
```

Port **harus 8000**: tunnel OpenTunnel yang sudah ada
(`~/workspace/system/opentunnel-elib/tunnel.mjs`, route `elib`) meneruskan
`https://elib.g7hepowycxao.opentunnel.xyz` → `127.0.0.1:8000`. Kalau tunnel
mati, hidupkan lagi: `bash ~/workspace/system/opentunnel-elib/start-tunnel.sh`
(background). Server Laravel dan tunnel **tidak selamat dari restart VM** —
jalankan ulang keduanya setelah restart.

Reset data ke seed bersih:

```bash
php artisan migrate:fresh --seed --force
```

## Akun demo

| Role  | Email               | Password |
|-------|---------------------|----------|
| Admin | admin@example.com   | admin123 |
| User  | user@example.com    | user123  |

Register akun baru juga bisa (role `user`).

## Aturan pinjam

- Buku: **4320 menit (3 hari)** · Majalah/koran: **720 menit (12 jam)**
- Cek stok, cegah pinjam ganda, jatuh tempo tercatat
- Denda demo: **Rp 1.000/hari** keterlambatan (dihitung saat pengembalian)

## API (JSON, prefix `/api`)

Auth pakai header `Authorization: Bearer <token>` (Sanctum).

| Method | Endpoint | Auth | Keterangan |
|--------|----------|------|------------|
| GET | `/api/health` | – | status |
| POST | `/api/register` | – | `{name, email, password}` → 201 `{token, user}` |
| POST | `/api/login` | – | `{email, password}` → `{token, user}` |
| POST | `/api/logout` | token | hapus token saat ini |
| GET | `/api/me` | token | user saat ini |
| GET | `/api/books?search=&category=&type=` | – | katalog |
| GET | `/api/books/{id}` | – | detail buku |
| GET | `/api/categories` | – | daftar kategori |
| GET | `/api/read/{id}` | token | isi contoh — hanya peminjam aktif / admin (403 bila belum pinjam) |
| POST | `/api/borrow` | token | `{book_id}` → 201 `{loan}` |
| POST | `/api/return` | token | `{loan_id}` → `{loan_id, fine, message}` |
| GET | `/api/my-borrows` | token | pinjaman aktif (Rak Saya) |
| GET | `/api/history` | token | semua pinjaman (Riwayat) |
| GET | `/api/loans?status=` | token | alias my-borrows/history |
| GET | `/api/wishlist` | token | wishlist user |
| POST | `/api/wishlist` | token | `{book_id}` |
| DELETE | `/api/wishlist/{book_id}` | token | hapus dari wishlist |
| GET | `/api/books/{id}/file` | token | file PDF/EPUB — hanya admin / peminjam aktif (403 bila belum pinjam), disajikan inline di viewer, bukan unduhan |
| POST | `/api/admin/books` | admin | tambah buku (bisa multipart dengan `book_file`) |
| PUT | `/api/admin/books/{id}` | admin | edit buku (bila upload file baru, kirim multipart POST + `_method=PUT`) |
| DELETE | `/api/admin/books/{id}` | admin | hapus buku |
| GET | `/api/admin/loans` | admin | semua peminjaman |
| GET | `/api/admin/users` | admin | semua pengguna |

Alias kompatibilitas versi Python: `GET /api/books/{id}/content`,
`POST /api/loans/{id}/return`.

## Upload file buku (admin)

Dari HP: login sebagai admin → menu **Admin** → isi form **Tambah Buku** →
ketuk **File buku (PDF / EPUB, maks 50 MB)** → pilih file dari HP → **Tambah
Buku**. Di katalog/detail, buku berfile ditandai badge 📄 PDF / 📖 EPUB.
Saat **Edit Buku**, file lama tetap dipakai kalau tidak upload file baru;
kalau upload file baru, file lama dihapus dan diganti.

- Format: **PDF (.pdf)** atau **EPUB (.epub)** saja, maksimal **50 MB**.
- File disimpan privat di `storage/app/private/books/` dengan nama acak
  (bukan di `public/`), dan hanya disajikan lewat `GET /api/books/{id}/file`
  kepada **admin atau peminjam aktif** (tanpa login 401, belum pinjam 403).
  Tidak ada tombol unduh file mentah ke Downloads.
- Reader: PDF dibuka di dalam aplikasi (iframe, file diambil lewat token
  Sanctum sebagai blob); EPUB dibuka dengan epub.js (CDN jsDelivr) dengan
  tombol halaman sebelumnya/berikutnya — bila pustaka EPUB gagal dimuat
  (misal tanpa internet), tampil pesan jelas dan isi contoh tetap bisa dibaca.
  Buku tanpa file tetap memakai reader isi contoh seperti sebelumnya.

## Struktur

```
app/Http/Controllers/  Auth, Book, Loan, Wishlist, Admin
app/Models/            User, Book, Loan, Wishlist
database/migrations/   books, loans, wishlist, users.role
database/seeders/      12 buku contoh + 2 akun demo
resources/js/App.vue   SPA Vue (katalog, detail, reader, rak, wishlist, riwayat, admin)
resources/views/app.blade.php  + routes/web.php (SPA fallback)
routes/api.php         semua endpoint API
```

## Keterbatasan

- Reader menampilkan **isi contoh orisinal**, bukan file EPUB/PDF ber-DRM asli.
- Token Sanctum sederhana tanpa refresh; cocok untuk demo/lokal, bukan
  produksi publik tanpa HTTPS + hardening (URL publik saat ini hanya tunnel
  demo, tanpa password di depan aplikasi — demo login ada di dalam aplikasi).
- Tidak ada push/FCM, pembayaran, atau sinkronisasi antar-perangkat; data
  lokal di SQLite server ini.
- `php artisan serve` adalah server development PHP (single-threaded) —
  cukup untuk demo, bukan untuk beban produksi.
