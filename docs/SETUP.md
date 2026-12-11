# OrrikaWeb — Panduan Setup (Laravel + Breeze)

Folder tujuan: `D:\KULIAH\SEMESTER 7\CBL`  ·  Nama project: `OrrikaWeb`

## 0. Prasyarat
PHP 8.2+ (dengan ekstensi `pdo_pgsql`), Composer, Node.js 18+, dan project Supabase.

## 1. Buat project
```powershell
cd "D:\KULIAH\SEMESTER 7\CBL"
composer create-project laravel/laravel OrrikaWeb
cd OrrikaWeb

composer require laravel/breeze --dev
php artisan breeze:install blade      # pilih: dark mode = bebas, testing = PHPUnit/Pest
```

## 2. Database — Supabase (Postgres)
Aktifkan driver Postgres di PHP: buka `php.ini` (XAMPP: `C:\xampp\php\php.ini`), hapus `;` di depan
`extension=pdo_pgsql` dan `extension=pgsql`, lalu restart terminal/Apache. Cek: `php -m | findstr pgsql`.

Edit `.env` (direct connection Supabase — jika jaringanmu mendukung IPv6, ini yang paling simpel):
```env
APP_NAME=Orrika
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=db.wmivetarfyfrkvzvevzn.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD="<DATABASE-PASSWORD>"
DB_SSLMODE=require
```
Atau satu baris saja (hapus variabel `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD`):
```env
DB_CONNECTION=pgsql
DB_URL="postgresql://postgres:<DATABASE-PASSWORD-URL-ENCODED>@db.wmivetarfyfrkvzvevzn.supabase.co:5432/postgres"
```
Jika muncul error `could not translate host name ... Name or service not known`, artinya host `db.<ref>.supabase.co` hanya punya alamat IPv6 dan jaringanmu tidak bisa meresolusinya. Pakai **Session pooler** (IPv4) dari tombol **Connect** di Supabase:
`DB_HOST=aws-0-<region>.pooler.supabase.com`, `DB_PORT=5432`, `DB_USERNAME=postgres.wmivetarfyfrkvzvevzn`.

- Tanda `[ ]` di `[YOUR-DATABASE-PASSWORD]` hanyalah placeholder, jangan ikut ditulis. Jika password punya karakter spesial, pakai tanda kutip di `DB_PASSWORD`; pada `DB_URL` karakter spesial harus di-URL-encode (`@` → `%40`, `#` → `%23`).
- Pakai port **5432** (session) untuk `migrate`. Port 6543 (transaction pooler) tidak mendukung prepared statements;
  kalau tetap mau dipakai, tambahkan `PDO::ATTR_EMULATE_PREPARES => true` di `options` koneksi `pgsql` pada `config/database.php`.
- Laravel memakai tabel `users` sendiri, **bukan** Supabase Auth. Login tetap lewat Breeze.
- Migrasi `..._999999_enable_rls_on_supabase.php` mengaktifkan Row Level Security di semua tabel, supaya data tidak bisa
  dibaca lewat REST API Supabase memakai anon key. Laravel tetap normal karena role `postgres` mem-bypass RLS.
  Jangan hapus migrasi ini.
- (Opsional) di `config/app.php` ubah `'timezone' => 'Asia/Jakarta'`.

### Upload ke Supabase Storage (opsional, disarankan untuk deploy)
Default-nya upload disimpan lokal (`storage/app/public`). Untuk Supabase Storage:
1. Supabase → Storage → buat bucket `orrika` (Public). Lalu Storage → **S3 Connection** → buat access key.
2. `composer require league/flysystem-aws-s3-v3 "^3.0"`
3. Tambahkan disk di `config/filesystems.php` (dalam array `'disks'`):
```php
'supabase' => [
    'driver' => 's3',
    'key' => env('SUPABASE_S3_KEY'),
    'secret' => env('SUPABASE_S3_SECRET'),
    'region' => env('SUPABASE_S3_REGION'),
    'bucket' => env('SUPABASE_S3_BUCKET'),
    'endpoint' => env('SUPABASE_S3_ENDPOINT'),
    'url' => env('SUPABASE_PUBLIC_URL'),
    'use_path_style_endpoint' => true,
    'throw' => false,
],
```
4. `.env`:
```env
ORRIKA_DISK=supabase
SUPABASE_S3_KEY=...
SUPABASE_S3_SECRET=...
SUPABASE_S3_REGION=<region project, mis. ap-southeast-1>
SUPABASE_S3_BUCKET=orrika
SUPABASE_S3_ENDPOINT=https://<project-ref>.storage.supabase.co/storage/v1/s3
SUPABASE_PUBLIC_URL=https://<project-ref>.supabase.co/storage/v1/object/public/orrika
```
Semua kode upload membaca disk dari `config/orrika.php` (`ORRIKA_DISK`), jadi tidak ada kode lain yang perlu diubah.
Dengan bucket Public, siapa pun yang tahu URL file bisa membukanya. Untuk file komisi yang privat, pakai bucket Private
dan `Storage::temporaryUrl()`.

## 3. Salin file dari bundle ini
Ekstrak `OrrikaWeb-files.zip` ke mana saja (mis. `D:\KULIAH\SEMESTER 7\CBL\OrrikaWeb-files`), lalu:
```powershell
robocopy "D:\KULIAH\SEMESTER 7\CBL\OrrikaWeb-files" "D:\KULIAH\SEMESTER 7\CBL\OrrikaWeb" /E
```
Ini menimpa file bawaan Breeze yang memang perlu diganti: `routes/web.php`, `RegisteredUserController`,
`User.php`, `layouts/app.blade.php`, `layouts/navigation.blade.php`, `auth/register.blade.php`, `dashboard.blade.php`, `DatabaseSeeder.php`.

## 4. Migrasi, seed, storage
```powershell
php artisan make:notifications-table     # tabel notifikasi bawaan Laravel
php artisan storage:link                  # hanya jika ORRIKA_DISK=public (upload lokal)
php artisan migrate:fresh --seed
```

## 5. Jalankan (dua terminal)
```powershell
npm install
npm run dev          # terminal 1
php artisan serve    # terminal 2  → http://localhost:8000
```

## Akun demo (password: `password`)
| Role | Email |
|---|---|
| Artist | artist@orrika.test (Kyle), mira@orrika.test |
| Client | client@orrika.test (Aulia) |

## Alur komisi
`pending` → artist **terima** → `awaiting_payment` → client **bayar** (simulasi) → `in_progress`
→ artist upload **sketsa** (opsional, berulang) → artist upload **final** → `review`
→ client **setujui** (`completed`) atau **minta revisi** (`revision`, dibatasi jatah revisi).
Client bisa **batal** saat `pending`/`awaiting_payment`; artist bisa **tolak** saat `pending`.

## Tracker 3 varian (berdasarkan upload)
| Varian | Kondisi | Tampilan |
|---|---|---|
| `none` | artist belum upload apa pun | "Belum ada upload" + info apakah client sudah kirim referensi |
| `sketch` | ada upload tipe `sketch` | pratinjau sketsa/progres terbaru |
| `final` | ada upload tipe `final` | pratinjau + unduh hasil final |
Logika ada di `Order::trackStage()`; tampilan di `resources/views/partials/order-tracker.blade.php`.
(Kalau maksud 3 opsi itu berbeda, cukup ubah method tersebut.)

## Notifikasi
Memakai database notification Laravel (`app/Notifications/OrderUpdated.php`). Dikirim saat: pesanan baru, diterima/ditolak,
dibayar, dibatalkan, sketsa/final/referensi diunggah, revisi diminta, komisi selesai. Lonceng di navbar + halaman `/notifications`.

## Chat bubble
Komponen `resources/views/components/chat-bubble.blade.php` (Alpine.js, polling 5 detik), endpoint di `ChatController`.
Tombol "Chat artist" / "Chat {nama}" membuka bubble lewat event `open-chat`.
Untuk realtime sungguhan nanti: Laravel Reverb + Echo.

## Catatan
- Kode ini **belum dijalankan** saat dibuat — jalankan `php artisan test` setelah setup untuk mengecek alur utama (`tests/Feature/OrderFlowTest.php`).
- Test bawaan Breeze `RegistrationTest` akan gagal karena form daftar sekarang butuh `role` dan `username`; tambahkan dua field itu di test tersebut.
- File upload disimpan di disk `public` dan bisa diakses lewat URL jika tahu path-nya. Untuk produksi, pindahkan ke disk private + route download yang dicek otorisasinya.
- Pembayaran masih simulasi. Ganti aksi `pay` di `OrderController` dengan Midtrans/Xendit bila perlu.

## Pengembangan lanjutan yang disarankan
Review & rating setelah selesai · upload avatar · dark mode · Reverb untuk chat realtime · payment gateway ·
Policy class (`php artisan make:policy OrderPolicy`) · halaman admin · email notifikasi (`mail` channel).

## Upload gambar → Cloudinary (folder `orrika`)
Upload cover layanan, referensi, sketsa, dan hasil final disimpan di Cloudinary (Media Library → folder `orrika`),
sedangkan database hanya menyimpan URL dan `public_id`-nya.
```powershell
composer require cloudinary/cloudinary_php
php artisan config:clear
php artisan migrate
```
`.env` (jangan di-commit ke Git):
```env
CLOUDINARY_URL=cloudinary://<api_key>:<api_secret>@<cloud_name>
CLOUDINARY_FOLDER=orrika
```
Struktur folder: `orrika/covers/` untuk sampul layanan dan `orrika/orders/{id}/` untuk file tiap pesanan.
`storage:link` tidak diperlukan lagi.
