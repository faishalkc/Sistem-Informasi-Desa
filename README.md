# Sistem Informasi Desa Punggur Kecil (Laravel 12)

Sistem Informasi Desa Punggur Kecil adalah aplikasi web resmi pemerintahan desa untuk menyampaikan berita, pengumuman, agenda kegiatan, profil desa, statistik penduduk, struktur pemerintahan, galeri kegiatan, jadwal sholat, serta dokumen publik — dilengkapi dashboard admin untuk pengelolaan seluruh konten.

Aplikasi ini merupakan hasil rewrite arsitektur penuh dari aplikasi PHP native (`legacy-source/`) ke **Laravel 12**.

---

## Technology Stack

- **Backend**: PHP 8.2+, Laravel 12 (`v12.77.0`), Eloquent ORM
- **Database**: MySQL / MariaDB (Laragon MariaDB 12.3.3)
- **Frontend (Public)**: Blade, Bootstrap 5.3.3, Font Awesome 5.15.4, Chart.js 2.3.0
- **Frontend (Admin)**: Blade, Bootstrap 3, jQuery, TinyMCE 7.2.0
- **Testing**: PHPUnit 11 (SQLite `:memory:` for isolated automated tests)

---

## Requirements (Windows / Laragon)

- **PHP**: 8.2+ (`ctype`, `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `session`, `tokenizer`, `xml`)
  > **Catatan**: Target awal Laravel 13 membutuhkan PHP 8.3+. Karena environment lokal aktif menggunakan PHP 8.2.12, aplikasi ini dibangun di atas **Laravel 12 (`^12.0`)** agar berjalan dan lolos pengujian secara native.
- **Database**: MySQL 8.0+ atau MariaDB 10.4+ (via Laragon)
- **Composer**: 2.x
- **Web Server**: Apache / Nginx (via Laragon, dengan Document Root diarahkan ke folder `public/`)

---

## Installation & Setup (Windows PowerShell)

1. **Install dependencies** (jika `vendor/` belum ada):
   ```powershell
   composer install
   ```
   *(Jika ekstensi `zip` belum aktif di `php.ini`, jalankan: `php -d extension=zip "C:\ProgramData\ComposerSetup\bin\composer.phar" install`)*

2. **Konfigurasi Environment**:
   Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan koneksi database:
   ```env
   APP_NAME="Desa Punggur Kecil"
   APP_URL=http://localhost
   APP_TIMEZONE=Asia/Pontianak

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=punggurkecil
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
   Generate application key jika `APP_KEY` masih kosong:
   ```powershell
   php artisan key:generate
   ```

3. **Setup Database**:
   - **Jika menggunakan database existing (`punggurkecil`)**:
     Pastikan database `punggurkecil` sudah ada di MariaDB/MySQL Laragon, lalu jalankan migrasi aman (idempoten, tidak menimpa tabel/data yang sudah ada):
     ```powershell
     php artisan migrate
     ```
     > **PENTING**: Jangan jalankan `php artisan migrate:fresh` pada database yang berisi data produksi/existing.

   - **Jika instalasi baru (database kosong)**:
     Buat database kosong `punggurkecil`, lalu jalankan migrasi dan seeder awal:
     ```powershell
     php artisan migrate --seed
     ```

4. **Storage & Assets**:
   Media publik (gambar galeri, foto perangkat/BPD/LINMAS, dokumen download, dan unggahan TinyMCE) disimpan pada disk `public_assets` (`public/assets/`), sedangkan cache jadwal sholat (`prayer_times_YYYYMM.json`) dan statistik pengunjung (`visitor_data.json`) berada di `storage/app/data/`. Pastikan folder `storage/` dan `public/assets/` dapat ditulis oleh web server.

---

## Running with Laragon

1. Jalankan **Laragon** dan pastikan **Apache** serta **MySQL/MariaDB** aktif.
2. Pastikan Document Root virtual host Laragon (mis. `punggurkecil.test`) mengarah ke:
   ```
   d:\Aplikasi, Program, atau Web\Web Laravel\punggurkecil\public
   ```
3. Atau jalankan server pengembangan bawaan Laravel:
   ```powershell
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` (Publik) dan `http://127.0.0.1:8000/admin/login` (Admin).

---

## Testing & Diagnostic Commands

Suite pengujian otomatis menggunakan SQLite `:memory:` (`phpunit.xml`), `Storage::fake()`, dan `Http::fake()` sehingga tidak menyentuh database MariaDB aktif maupun file cache produksi.

```powershell
php artisan test
php artisan route:list
php artisan migrate:status
php artisan about
```

---

## Project Structure

```text
punggurkecil/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Public & Admin controllers
│   │   └── Requests/Admin/       # Form Request validation classes
│   ├── Models/                   # Eloquent models + HasAssetPath trait
│   ├── Providers/                # AppServiceProvider (SidebarComposer)
│   ├── Services/                 # PopulationStatistics, PrayerSchedule, VisitorCounter, MediaStorage
│   └── View/Composers/           # SidebarComposer
├── config/                       # auth.php, filesystems.php (public_assets), app.php
├── database/
│   ├── migrations/               # 10 idempotent schema migrations
│   └── seeders/                  # InitialVillageSeeder & DatabaseSeeder
├── docs/                         # LEGACY_ANALYSIS.md, MIGRATION_PLAN.md, MIGRATION_CHECKLIST.md, MIGRATION_REPORT.md
├── legacy-source/                # Original PHP native app (read-only reference)
├── public/
│   ├── admin-assets/             # Bootstrap 3, jQuery, Chart.js, TinyMCE 7.2.0, admin CSS/images
│   ├── assets/                   # Public images & downloadable documents
│   ├── custom/                   # 17 public CSS files
│   ├── dist/                     # Bootstrap 5.3.3
│   └── fontawesome/              # Font Awesome 5.15.4
├── resources/views/
│   ├── layouts/                  # public.blade.php & admin.blade.php
│   ├── public/                   # Public pages & partials
│   └── admin/                    # Admin login, dashboard, and CRUD views
├── routes/web.php                # Public & /admin/* routes
├── storage/app/data/             # 264 prayer_times_*.json files & visitor_data.json
└── tests/Feature/                # Automated feature test suites
```
