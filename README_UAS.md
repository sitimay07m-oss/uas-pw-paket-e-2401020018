# UAS Praktikum Pemrograman Web (INF11197) - Paket E
Pengajuan Layanan Surat Akademik (Laravel, HTML tanpa CSS, SQLite lokal).

## Cara menjalankan secara lokal
1. composer install
2. copy .env.example .env  (lewati bila .env sudah ada), lalu: php artisan key:generate
3. php artisan migrate:fresh --seed
4. php artisan test
5. php artisan serve  -> buka http://127.0.0.1:8000

## Akun uji (kata sandi semua: Uas12345!)
- admin@uas.test (admin)
- pemohon1@uas.test (pemohon_1)
- pemohon2@uas.test (pemohon_2)

## Data awal
JS01 Surat Aktif Kuliah, JS02 Surat Pengantar Penelitian; SR01 (pemohon_1, JS01, menunggu), SR02 (pemohon_2, JS02, menunggu).
