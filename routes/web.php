<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BpdController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController as AdminDownloadController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\LembagaController;
use App\Http\Controllers\Admin\LinmasController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\PerangkatController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TinyMceUploadController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OfficialController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PopulationController;
use App\Http\Controllers\PrayerScheduleController;
use App\Http\Controllers\VillageProfileController;
use App\Http\Controllers\VisitorCounterController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita-desa', [NewsController::class, 'index'])->name('berita.index');
Route::get('/post', [NewsController::class, 'showByQuery'])->name('post.query');
Route::get('/post/{post}', [NewsController::class, 'show'])->name('post.show');
Route::get('/page', [PageController::class, 'showByQuery'])->name('page.query');
Route::get('/page/{page}', [PageController::class, 'show'])->name('page.show');
Route::get('/wilayah-lokasi', [VillageProfileController::class, 'location'])->name('wilayah.index');
Route::get('/data-penduduk', [PopulationController::class, 'index'])->name('penduduk.index');
Route::get('/perangkat-desa', [OfficialController::class, 'perangkat'])->name('perangkat.index');
Route::get('/lembaga-desa', [InstitutionController::class, 'index'])->name('lembaga.index');
Route::get('/bpd', [OfficialController::class, 'bpd'])->name('bpd.index');
Route::get('/linmas', [OfficialController::class, 'linmas'])->name('linmas.index');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');
Route::get('/download', [DownloadController::class, 'index'])->name('download.index');
Route::get('/download/{download}/file', [DownloadController::class, 'file'])->name('download.file');
Route::get('/jadwal-solat', [PrayerScheduleController::class, 'index'])->name('jadwal-solat.index');
Route::get('/visitor-counter', [VisitorCounterController::class, 'index'])->name('visitor.counter');
Route::get('/visitor_counter.php', [VisitorCounterController::class, 'index'])->name('visitor.counter.legacy');

// Legacy Admin Login Redirect
Route::get('/admin/login.php', fn () => redirect()->route('admin.login'));

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::post('/tinymce/upload', [TinyMceUploadController::class, 'store'])->name('tinymce.upload');

        // Posts (Standard + Mudah)
        Route::get('/posts/create-mudah', [PostController::class, 'createMudah'])->name('posts.create-mudah');
        Route::get('/posts/{post}/edit-mudah', [PostController::class, 'editMudah'])->name('posts.edit-mudah');
        Route::resource('posts', PostController::class)->except(['show']);

        // Pages (Standard + Mudah)
        Route::get('/pages/create-mudah', [AdminPageController::class, 'createMudah'])->name('pages.create-mudah');
        Route::get('/pages/{page}/edit-mudah', [AdminPageController::class, 'editMudah'])->name('pages.edit-mudah');
        Route::resource('pages', AdminPageController::class)->except(['show']);

        // Media & Documents
        Route::resource('galeri', GaleriController::class)
            ->except(['show'])
            ->parameters(['galeri' => 'galeri']);
        Route::resource('download', AdminDownloadController::class)
            ->except(['show'])
            ->parameters(['download' => 'download']);

        // Population
        Route::get('/penduduk', [PendudukController::class, 'index'])->name('penduduk.index');
        Route::get('/penduduk/edit', [PendudukController::class, 'edit'])->name('penduduk.edit');
        Route::put('/penduduk', [PendudukController::class, 'update'])->name('penduduk.update');

        // Institutions & Officials
        Route::resource('lembaga', LembagaController::class)
            ->except(['show'])
            ->parameters(['lembaga' => 'lembaga']);
        Route::resource('perangkat', PerangkatController::class)
            ->except(['show'])
            ->parameters(['perangkat' => 'perangkat']);
        Route::resource('bpd', BpdController::class)
            ->except(['show'])
            ->parameters(['bpd' => 'bpd']);
        Route::resource('linmas', LinmasController::class)
            ->except(['show'])
            ->parameters(['linmas' => 'linmas']);

        // Admin Accounts
        Route::get('/akun', [AccountController::class, 'index'])->name('akun.index');
        Route::get('/akun/create', [AccountController::class, 'create'])->name('akun.create');
        Route::post('/akun', [AccountController::class, 'store'])->name('akun.store');
        Route::delete('/akun/{admin}', [AccountController::class, 'destroy'])->name('akun.destroy');
    });
});
