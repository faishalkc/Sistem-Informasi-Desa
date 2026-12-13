# Migration Checklist — Desa Punggur Kecil

| Area | Feature | Migration Status | Testing Status | Notes |
|---|---|---|---|---|
| Setup | Preserve legacy source in `legacy-source/` | Done | Verified | Untouched read-only reference |
| Setup | Fresh Laravel 12.77.0 install (PHP 8.2.12 compatible) | Done | Verified | Laravel 13 requires PHP 8.3+; documented |
| Setup | Copy public, admin, media, and JSON data files | Done | Verified | `public/admin-assets/` avoids `/admin` collision |
| Database | Idempotent migrations for all 10 tables | Done | Verified | Live `punggurkecil` data 100% preserved |
| Database | Eloquent models & `InitialVillageSeeder` | Done | Verified | `Admin`, `Post`, `Page`, `Galeri`, `Download`, `Perangkat`, `Bpd`, `Linmas`, `Lembaga`, `Penduduk` |
| Public | Homepage (`/`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Berita Desa (`/berita-desa`) + filter/search/pagination | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Post Detail (`/post?id=`) + Facebook comments + sidebar | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Static Page (`/page?id=`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Wilayah & Lokasi (`/wilayah-lokasi`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Data Penduduk (`/data-penduduk`) + Chart.js | Done | Verified | PHPUnit + Live DB HTTP 200 + zero-div guard |
| Public | Perangkat Desa (`/perangkat-desa`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Lembaga Desa (`/lembaga-desa`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Anggota BPD (`/bpd`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Anggota LINMAS (`/linmas`) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Galeri (`/galeri`) + pagination | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Download (`/download` + file stream) | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Jadwal Solat (`/jadwal-solat`) + 264 JSON caches + API | Done | Verified | PHPUnit + Live DB HTTP 200 |
| Public | Visitor Counter (`/visitor-counter` & `/visitor_counter.php`) | Done | Verified | PHPUnit verified |
| Admin | Login / Logout / Session guard (`/admin/login`) | Done | Verified | PHPUnit + Live DB HTTP 200 / 302 |
| Admin | Dashboard (`/admin`) | Done | Verified | PHPUnit verified |
| Admin | Postingan CRUD (Standard + Mudah TinyMCE) | Done | Verified | PHPUnit verified |
| Admin | Halaman CRUD (Standard + Mudah TinyMCE + ID 1-5 guard) | Done | Verified | PHPUnit verified |
| Admin | TinyMCE Image Upload (`/admin/tinymce/upload`) | Done | Verified | Auth + CSRF + validation verified |
| Admin | Galeri CRUD + Image Upload/Delete | Done | Verified | PHPUnit verified |
| Admin | Daftar Download CRUD + Document Upload/Delete | Done | Verified | PHPUnit verified |
| Admin | Data Penduduk View & Tabbed Edit | Done | Verified | Protected by `auth` middleware |
| Admin | Daftar Lembaga CRUD | Done | Verified | PHPUnit verified |
| Admin | Perangkat Desa CRUD + Photo Upload/Delete | Done | Verified | PHPUnit verified |
| Admin | Anggota BPD CRUD + Photo Upload/Delete | Done | Verified | PHPUnit verified |
| Admin | Anggota LINMAS CRUD + Photo Upload/Delete | Done | Verified | Fixed legacy BPD cross-link bug |
| Admin | Kelola Akun CRUD + Self-delete guard | Done | Verified | PHPUnit verified |
