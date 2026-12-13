# Legacy System Analysis — Desa Punggur Kecil

## 1. Environment Findings
During Phase 1 inspection on Windows (Laragon + XAMPP):
- **Active CLI PHP**: `C:\xampp\php\php.exe` — **PHP 8.2.12** (ZTS Visual C++ 2019 x64).
- **Laragon PHP**: `C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64` — **PHP 8.1.10**.
- **PHP Extensions Active**: `bcmath`, `bz2`, `calendar`, `Core`, `ctype`, `curl`, `date`, `dom`, `exif`, `fileinfo`, `filter`, `ftp`, `gettext`, `hash`, `iconv`, `json`, `libxml`, `mbstring`, `mysqli`, `mysqlnd`, `openssl`, `pcre`, `PDO`, `pdo_mysql`, `pdo_sqlite`, `Phar`, `random`, `readline`, `Reflection`, `session`, `SimpleXML`, `SPL`, `standard`, `tokenizer`, `xml`, `xmlreader`, `xmlwriter`, `zlib` (`zip` available via `php_zip.dll`).
- **Composer**: `2.11.3`.
- **Database**: Laragon **MariaDB 12.3.3** (`127.0.0.1:3306`, user `root`, empty password), running. Database `punggurkecil` already exists and contains live data across 10 tables.
- **Framework Compatibility Note**: Laravel 13 (`laravel/framework ^13.0`) strictly requires **PHP ^8.3**. Because no PHP 8.3+ binary is installed on the host and system-wide PHP must not be modified without authorization, the rewrite targets **Laravel 12 (`^12.0`)**, which runs natively on PHP 8.2.12 (also noting `laravel/pint` was excluded from `require-dev` due to PHP 8.3+ / advisory constraints on older 8.2 builds).

---

## 2. Existing Project Architecture
The original application (`legacy-source/`) is a procedural PHP native website with Apache clean-URL rewrites:
- **Public root scripts**: `index.php`, `berita-desa.php`, `post.php`, `page.php`, `wilayah-lokasi.php`, `data-penduduk.php`, `perangkat-desa.php`, `lembaga-desa.php`, `bpd.php`, `linmas.php`, `galeri.php`, `download.php`, `jadwal-solat.php`, `visitor_counter.php`.
- **Shared public partials**: `header.php`, `footer.php`, `sidebar.php`, `media-social.php`.
- **Apache `.htaccess`**: Strips `.php` and `.html` extensions with 301 redirects and internally rewrites extensionless URLs (excluding `/admin/`).
- **Admin panel (`/admin/`)**:
  - `admin/koneksi.php`: `mysqli` connection to `localhost`, `root`, `""`, database `punggurkecil`, timezone `Asia/Pontianak`.
  - `admin/session.php`: Session guard checking `$_SESSION["login"]`.
  - `admin/login.php` & `admin/logout.php`: Login and logout handlers.
  - `admin/index.php` & `admin/konten.php`: Front-controller shell routing `?halaman=<action>` to `admin/halaman/*.php`.
  - `admin/tinymce/php/tinymce/upload_image.php`: Unauthenticated image upload endpoint for TinyMCE.
- **Data & Backup files**:
  - `database/web-desa.sql`: phpMyAdmin SQL dump (schema + sample records).
  - `account/list.txt`: Plaintext reference of default test accounts (`admin`/`admin`, `user`/`user`).
  - `data/visitor_data.json`: Daily visitor counter JSON keyed by `Ymd`.
  - `data/prayer_times_YYYYMM.json`: 264 pre-cached monthly prayer schedule JSON files (`202401` through `204512`).

---

## 3. Complete Public Website Inventory

| Legacy URL | Source File | Purpose & Features |
|---|---|---|
| `/` | `index.php` | Hero carousel (3 random posts), 4 Layanan Utama cards (Layanan Masyarakat, Potensi Desa, Pembangunan Desa, Keuangan Desa), Berita Terkini (latest 5), Pengumuman list, Agenda Kegiatan list, Statistik Pengunjung table (`visitor_counter.php` + `ipinfo.io`), Galeri Foto dan Video (latest 6), Perangkat Desa vertical carousel, Data Penduduk gender summary bar. |
| `/berita-desa` | `berita-desa.php` | Paginated post listing (5/page) with optional `?category=` filter and `?search=` title search, breadcrumb, social media buttons, sidebar. |
| `/post?id={id}` | `post.php` | Post detail view with breadcrumb, search bar, date/admin/category metadata, optional featured image, HTML body, Facebook Comments XFBML widget, sidebar. |
| `/page?id={id}` | `page.php` | Static page viewer (IDs 1–5: Tentang Kami, Visi dan Misi, Sejarah, Geografis Desa, Demografi Desa, plus any custom pages). |
| `/wilayah-lokasi` | `wilayah-lokasi.php` | Two Google Maps embeds (Wilayah Desa & Kantor Desa) and two info tables (Kode PUM `6112092009`, Tahun Pembentukan `2007`, Kantor Desa address `Jalan Pelita 3`, etc.). |
| `/data-penduduk` | `data-penduduk.php` | Two Chart.js 2.3.0 pie charts and summary tables: Jenis Kelamin (Laki-laki, Perempuan) & Tingkat Pendidikan (SD, SMP, SMA, Perguruan Tinggi, Lainnya). |
| `/perangkat-desa` | `perangkat-desa.php` | Responsive card grid (`row-cols-2 row-cols-md-6`) displaying photo, name, and jabatan from `perangkat`. |
| `/lembaga-desa` | `lembaga-desa.php` | Table of village institutions (`lembaga`: name, singkatan, alamat, logo). |
| `/bpd` | `bpd.php` | Responsive card grid of BPD members (`bpd`). |
| `/linmas` | `linmas.php` | Responsive card grid of LINMAS members (`linmas`). |
| `/galeri` | `galeri.php` | Paginated 3-column photo gallery grid (`galeri`, 9/page). |
| `/download` | `download.php` | Paginated document download table (`download`, 10/page) with No, Nama File, Nama Asli, Link Download. |
| `/jadwal-solat` | `jadwal-solat.php` | Today's 6 prayer times (Imsak, Subuh, Dzuhur, Ashar, Maghrib, Isya) for Pontianak, Indonesia + month/year selector + monthly schedule table. |
| `/visitor_counter.php` | `visitor_counter.php` | JSON endpoint incrementing today's visit count in `visitor_data.json` and returning `today`, `yesterday`, `total`. |

---

## 4. Complete Administrative Dashboard Inventory

| Module | Legacy Files | Features |
|---|---|---|
| Auth | `login.php`, `logout.php`, `session.php` | Username + bcrypt password login (`password_verify`), session guard, logout. |
| Dashboard | `halaman/home.php` | Welcome jumbotron with link to Posts. |
| Postingan | `post.php`, `post_tambah.php`, `post_tambah_mudah.php`, `post_ubah.php`, `post_ubah_mudah.php`, `post_hapus.php` | Paginated list (5/page), standard textarea & TinyMCE "(Mudah)" create/edit modes, delete, view on site. |
| Halaman | `page.php`, `page_tambah.php`, `page_tambah_mudah.php`, `page_ubah.php`, `page_ubah_mudah.php`, `page_hapus.php` | Paginated list (5/page), standard & TinyMCE "(Mudah)" create/edit modes, delete (pages 1–5 protected in UI), view on site. |
| Galeri | `galeri.php`, `galeri_tambah.php`, `galeri_ubah.php`, `galeri_hapus.php` | Paginated list (6/page), upload image (`jpg/jpeg/png/gif`, <= 50MB, stored in `assets/image/galery/`), edit name, delete file + DB record. |
| Daftar Download | `download.php`, `download_tambah.php`, `download_ubah.php`, `download_hapus.php` | Paginated list (6/page), upload document (`pdf/doc/docx/xls/xlsx/ppt/pptx`, <= 50MB, stored in `assets/file/`), edit name, delete file + DB record. |
| Data Penduduk | `data_penduduk.php`, `data_penduduk_ubah.php` | Summary cards by gender & education, tabbed edit form (Laki-laki & Perempuan tabs). |
| Daftar Lembaga | `lembaga.php`, `lembaga_tambah.php`, `lembaga_ubah.php`, `lembaga_hapus.php` | Paginated list (5/page), create/edit/delete `kantor`, `singkatan`, `alamat`, `logo` URL. |
| Perangkat Desa | `perangkat.php`, `perangkat_tambah.php`, `perangkat_ubah.php`, `perangkat_hapus.php` | Paginated list (5/page), upload photo (`assets/image/pegawai/`), edit name/jabatan, delete file + DB record. |
| Anggota BPD | `bpd.php`, `bpd_tambah.php`, `bpd_ubah.php`, `bpd_hapus.php` | Paginated list (5/page), upload photo (`assets/image/bpd/`), edit name/jabatan, delete file + DB record. |
| Anggota LINMAS | `linmas.php`, `linmas_tambah.php`, `linmas_ubah.php`, `linmas_hapus.php` | Paginated list (5/page), upload photo (`assets/image/linmas/`), edit name/jabatan, delete file + DB record. |
| Kelola Akun | `akun.php`, `akun_tambah.php`, `akun_hapus.php` | Paginated list (5/page, ordered by `name ASC`), create admin with bcrypt hash, delete other admins (cannot delete current user). |
| TinyMCE Upload | `tinymce/php/tinymce/upload_image.php` | Image upload to `/assets/image/{uniqid}.{ext}` returning `{ "location": "..." }`. |

---

## 5. Database Schema & Live Row Counts (`punggurkecil`)

All 10 tables verified in both `database/web-desa.sql` and live MariaDB `punggurkecil`:

1. **`admin`** (3 rows): `id` `int(3)` AI PK, `name` `varchar(30) NULL`, `username` `varchar(30) NULL`, `password` `varchar(60) NULL` (bcrypt `$2y$10$...`), `created_at` `timestamp`, `updated_at` `timestamp`.
2. **`bpd`** (6 rows): `id` `int(11)` AI PK, `name` `varchar(255)`, `file_name` `varchar(255)`, `file_path` `varchar(255)` (`../assets/image/bpd/...`), `time` `date`, `jabatan` `varchar(50) NULL`.
3. **`download`** (0 rows): `id` `int(11)` AI PK, `name` `varchar(255)`, `file_name` `varchar(255)`, `file_path` `varchar(255)` (`../assets/file/...`), `time` `date`.
4. **`galeri`** (7 rows): `id` `int(11)` AI PK, `name` `varchar(255)`, `file_name` `varchar(255)`, `file_path` `varchar(255)` (`../assets/image/galery/...`), `time` `date`.
5. **`lembaga`** (3 rows): `id` `int(11)` AI PK, `kantor` `varchar(255) NULL`, `singkatan` `varchar(255) NULL`, `alamat` `varchar(255) NULL`, `logo` `varchar(255) NULL`.
6. **`linmas`** (5 rows): `id` `int(11)` AI PK, `name` `varchar(255)`, `file_name` `varchar(255)`, `file_path` `varchar(255)` (`../assets/image/linmas/...`), `time` `date`, `jabatan` `varchar(50) NULL`.
7. **`page`** (5 rows): `id` `int(50)` AI PK, `title` `varchar(100) NULL`, `content` `longtext NULL`, `time` `datetime NULL`.
8. **`penduduk`** (10 rows): `id` `int(11)` AI PK, `jenis_kelamin` `varchar(10)`, `tingkat_pendidikan` `varchar(50)`, `jumlah` `int(11)`.
9. **`perangkat`** (14 rows): `id` `int(11)` AI PK, `name` `varchar(255)`, `file_name` `varchar(255)`, `file_path` `varchar(255)` (`../assets/image/pegawai/...`), `time` `date`, `jabatan` `varchar(50) NULL`.
10. **`post`** (7 rows): `id` `int(50)` AI PK, `title` `varchar(100) NULL`, `content` `longtext NULL`, `category` `varchar(20) NULL`, `image` `varchar(255) NOT NULL`, `time` `date`.

No foreign keys exist in the legacy schema.

---

## 6. External Integrations, Assets & Dependencies
- **Public CSS/JS**: Bootstrap `v5.3.3` (`dist/`), Font Awesome Free `5.15.4` (`fontawesome/`), Chart.js `v2.3.0` (`admin/js/chart.js`), 17 custom stylesheets (`custom/*.css`).
- **Admin CSS/JS**: Bootstrap `v3.x` (`admin/css/bootstrap.min.css`, `sticky-footer.css`), jQuery (`admin/js/jquery.min.js`), `admin/js/bootstrap.min.js`, `admin/style.css`, `admin/form.css`, TinyMCE (`admin/tinymce/js/tinymce/tinymce.min.js`).
- **External Services**:
  - `http://api.aladhan.com/v1/calendarByCity/{year}/{month}` (Method 20 Kemenag RI, School 0 Shafi'i, City Pontianak, Indonesia), backed by 264 local JSON files (`data/prayer_times_202401.json` .. `204512.json`).
  - `https://ipinfo.io/json` (client-side IP/ISP/location widget on homepage).
  - Google Maps Embed iframes (footer & `wilayah-lokasi`).
  - Facebook Comments SDK (`https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v14.0` on post detail).

---

## 7. Legacy Bugs & Security Issues Identified (To Fix in Laravel)
1. **Unprotected Admin Pages**: `data_penduduk.php`, `data_penduduk_ubah.php`, and `upload_image.php` missed `include "session.php"`. In Laravel, all admin routes including TinyMCE upload sit behind `auth` middleware.
2. **LINMAS Admin Action Links Bug**: `admin/halaman/linmas.php` linked edit/delete buttons to `bpd_ubah` and `bpd_hapus` instead of `linmas_ubah` and `linmas_hapus`. Fixed in Laravel routes/views.
3. **BPD Create Back-Link Bug**: `admin/halaman/bpd_tambah.php` linked "Lihat Semua Foto" to `index.php?halaman=linmas`. Fixed to `bpd.index`.
4. **Malformed HTML**: `lembaga-desa.php` had an unclosed `<img src="..."` tag, and `admin/index.php` had `<as href=...>`. Fixed in Blade templates.
5. **Unlinked "selanjutnya" button**: `berita-desa.php` rendered `<button class="selanjutnya-button">` without a link to the post. Fixed to link to `/post?id={id}`.
6. **SQL Injection, XSS & CSRF**: Legacy code interpolated `$_GET` / `$_POST` directly into SQL and lacked CSRF tokens. Laravel uses Eloquent/Query Builder parameter binding, Form Requests, CSRF tokens, and Blade escaping (`{{ }}`), using `{!! !!}` only for intentional TinyMCE HTML content.
7. **Division by Zero**: `data-penduduk.php` divided by `$total` without checking `$total > 0`. Guarded in `PopulationStatisticsService`.
8. **MySQL-Only Queries**: `index.php`, `berita-desa.php`, `sidebar.php` used `REGEXP_REPLACE`, `LOCATE`, `SUBSTRING(file_path, 3)`. Moved to portable Eloquent accessors so SQLite tests and MariaDB behave identically.
