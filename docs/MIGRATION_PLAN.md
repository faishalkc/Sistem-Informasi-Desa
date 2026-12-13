# Migration Plan — PHP Native to Laravel 12

## 1. Framework & Environment Strategy
- **Laravel Version**: Laravel 12 (`laravel/laravel:^12.0`), chosen because the active Windows environment runs **PHP 8.2.12** (and Laragon PHP 8.1.10), whereas Laravel 13 requires PHP 8.3+.
- **Legacy Preservation**: Original files remain untouched in `legacy-source/` as a read-only reference.
- **Database Protection**: Existing MariaDB database `punggurkecil` is preserved. Laravel migrations check `Schema::hasTable(...)` before creating tables, `SESSION_DRIVER=file` and `CACHE_STORE=file` avoid creating extra framework tables inside `punggurkecil`, and PHPUnit runs strictly against `sqlite` `:memory:`.

---

## 2. Proposed Laravel Architecture

### Models (`app/Models/`)
- `Admin` (`Authenticatable`, table `admin`, `remember_token` disabled via `getRememberTokenName()` returning `''`, password cast `'hashed'`)
- `Post` (`table = 'post'`, `timestamps = false`, `thumbnail_url` & `excerpt()` accessors)
- `Page` (`table = 'page'`, `timestamps = false`, `PROTECTED_IDS = [1, 2, 3, 4, 5]`)
- `Galeri`, `Download`, `Perangkat`, `Bpd`, `Linmas` (`timestamps = false`, shared `HasAssetPath` trait normalizing `../assets/...` → `/assets/...`)
- `Lembaga` (`table = 'lembaga'`, `timestamps = false`)
- `Penduduk` (`table = 'penduduk'`, `timestamps = false`)

### Services (`app/Services/`)
- `PopulationStatisticsService`: Aggregates gender & education statistics with zero-division protection.
- `PrayerScheduleService`: Reads/writes `storage/app/data/prayer_times_YYYYMM.json` (preserving all 264 pre-cached files `202401`–`204512`), falls back to Aladhan API via Laravel `Http` client.
- `VisitorCounterService`: Thread-safe JSON counter (`flock`) at `storage/app/data/visitor_data.json`.
- `MediaStorageService`: Manages uploads/deletes on the `public_assets` filesystem disk (`public/assets/`).

### Controllers & Routing
- **Public Controllers**: `HomeController`, `NewsController`, `PageController`, `VillageProfileController`, `PopulationController`, `OfficialController`, `InstitutionController`, `GalleryController`, `DownloadController`, `PrayerScheduleController`, `VisitorCounterController`.
- **Admin Controllers** (`App\Http\Controllers\Admin`, behind `auth` middleware + CSRF): `AuthController`, `DashboardController`, `PostController`, `PageController`, `TinyMceUploadController`, `GaleriController`, `DownloadController`, `PendudukController`, `LembagaController`, `PerangkatController`, `BpdController`, `LinmasController`, `AccountController`.
- **View Composer**: `SidebarComposer` binds `$categories` and `$latestPosts` to `public.partials.sidebar`.

### Feature-to-Feature Route Mapping

| Legacy Path | Laravel Route(s) |
|---|---|
| `/` | `GET /` (`home`) |
| `/berita-desa` | `GET /berita-desa` (`berita.index`) |
| `/post?id=X` | `GET /post` (`post.query`) & `GET /post/{post}` (`post.show`) |
| `/page?id=X` | `GET /page` (`page.query`) & `GET /page/{page}` (`page.show`) |
| `/wilayah-lokasi` | `GET /wilayah-lokasi` (`wilayah.index`) |
| `/data-penduduk` | `GET /data-penduduk` (`penduduk.index`) |
| `/perangkat-desa` | `GET /perangkat-desa` (`perangkat.index`) |
| `/lembaga-desa` | `GET /lembaga-desa` (`lembaga.index`) |
| `/bpd` | `GET /bpd` (`bpd.index`) |
| `/linmas` | `GET /linmas` (`linmas.index`) |
| `/galeri` | `GET /galeri` (`galeri.index`) |
| `/download` | `GET /download` (`download.index`) & `GET /download/{download}/file` (`download.file`) |
| `/jadwal-solat` | `GET /jadwal-solat` (`jadwal-solat.index`) |
| `/visitor_counter.php` | `GET /visitor-counter` & `GET /visitor_counter.php` (`visitor.counter`) |
| `/admin/login.php` | `GET /admin/login`, `POST /admin/login`, redirect `/admin/login.php` |
| `/admin/` (`?halaman=...`) | RESTful `/admin/*` routes (`dashboard`, `posts`, `pages`, `galeri`, `download`, `penduduk`, `lembaga`, `perangkat`, `bpd`, `linmas`, `akun`, `tinymce/upload`, `logout`) |

---

## 3. Asset Migration Strategy
- Public assets (`favicon.ico`, `logo.png`, `custom/`, `dist/`, `fontawesome/`, `assets/`) copied to `public/`.
- Admin assets (`admin/css`, `admin/fonts`, `admin/js`, `admin/tinymce/js`, `background.jpg`, `favicon.ico`, `form.css`, `icon.png`, `logo.png`, `style.css`) copied to `public/admin-assets/` to avoid colliding with `/admin` routes in Apache/Laragon.
- JSON data caches (`data/*.json`) copied to `storage/app/data/` outside `public/`.

---

## 4. Testing Strategy
- Feature tests in `tests/Feature/` using `RefreshDatabase` (SQLite `:memory:`), `Storage::fake('public_assets')`, and `Http::fake()`.
- Coverage targets: all public routes, admin auth/session lifecycle, all 9 admin CRUD modules, TinyMCE upload, protected page guard, self-deletion guard, validation rules, and download streaming.
- Live MariaDB read-only verification against `punggurkecil` after `php artisan migrate`.
