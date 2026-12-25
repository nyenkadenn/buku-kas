# Buku Kas Sekaa Teruna Tunas Harapan, Pingled

Aplikasi kas berbasis web (Laravel 12, PostgreSQL, Vercel): catat pemasukan dan pengeluaran, anggaran, impor Excel/CSV, laporan, dan cetak PDF.
Halaman ringkasan terbuka untuk umum (termasuk saldo dan 5 transaksi terbaru). Semua halaman lain hanya untuk admin yang masuk.

## Memasang di Vercel

1. Buat project **baru** di Supabase. Buka SQL Editor, tempel isi `database/setup.sql`, lalu Run.
2. Impor repositori ini di Vercel dan isi Environment Variables:

| Nama | Isi |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD` | dari Supabase > Connect > Transaction pooler |
| `DB_DATABASE` | `postgres` |
| `ADMIN_USERNAME`, `ADMIN_PASSWORD` | akun admin pertama, minimal 8 karakter |

3. Deploy dan masuk dengan akun admin itu. Lalu hapus `ADMIN_PASSWORD` dari Vercel. Akun lain dibuat dari menu Admin.

Nama dan tempat sudah terisi; bisa diganti lewat `APP_NAME`, `ORG_NAME`, `ORG_CITY`.

Jangan simpan nilai di atas di GitHub.

## Mencoba di komputer

Perlu PHP 8.2+, Composer, dan PostgreSQL.

    composer install
    cp .env.example .env      # isi DB_* dan ADMIN_PASSWORD
    php artisan key:generate
    php artisan migrate --seed   # mengisi data contoh fiktif
    php artisan serve

## Catatan

Menghapus kategori atau pengguna ikut menghapus transaksinya.

`docs/pratinjau-buku-kas.html` adalah pratinjau satu file dengan data fiktif untuk meminta masukan. Isinya potret tampilan saat dibuat dan tidak ikut berubah bila aplikasi diperbarui.
