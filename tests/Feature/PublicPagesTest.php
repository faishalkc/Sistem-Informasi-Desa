<?php

namespace Tests\Feature;

use App\Models\Bpd;
use App\Models\Download;
use App\Models\Galeri;
use App\Models\Lembaga;
use App\Models\Linmas;
use App\Models\Page;
use App\Models\Penduduk;
use App\Models\Perangkat;
use App\Models\Post;
use App\Services\MediaStorageService;
use App\Services\PrayerScheduleService;
use App\Services\VisitorCounterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'punggurkecil_test_'.uniqid();
        File::ensureDirectoryExists($this->tempDir);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->tempDir);
        parent::tearDown();
    }

    public function test_homepage_renders_with_empty_and_populated_data(): void
    {
        $this->get('/')->assertOk()->assertSee('Desa Punggur Kecil');

        Post::query()->create([
            'title' => 'Berita Uji Desa',
            'content' => '<p><img src="/assets/image/sample.png">Konten berita desa.</p>',
            'category' => 'Pengumuman',
            'image' => '',
            'time' => '2026-12-01',
        ]);
        Post::query()->create([
            'title' => 'Agenda Gotong Royong',
            'content' => '<p>Kegiatan bersama.</p>',
            'category' => 'Agenda Kegiatan',
            'image' => '/assets/image/agenda.png',
            'time' => '2026-12-02',
        ]);
        Galeri::query()->create([
            'name' => 'Foto Kegiatan',
            'file_name' => 'foto.jpg',
            'file_path' => '../assets/image/galery/foto.jpg',
            'time' => '2026-12-02',
        ]);
        Perangkat::query()->create([
            'name' => 'Adi Kusuma Jaya',
            'jabatan' => 'Kepala Desa',
            'file_name' => 'kades.jpg',
            'file_path' => '../assets/image/pegawai/kades.jpg',
            'time' => '2026-12-02',
        ]);
        Penduduk::query()->create([
            'jenis_kelamin' => 'Laki-laki',
            'tingkat_pendidikan' => 'SD',
            'jumlah' => 25,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Uji Desa')
            ->assertSee('Agenda Gotong Royong')
            ->assertSee('Foto Kegiatan')
            ->assertSee('Adi Kusuma Jaya')
            ->assertSee('25');
    }

    public function test_berita_desa_supports_category_search_and_pagination(): void
    {
        Post::query()->create([
            'title' => 'Potensi Wisata Sungai',
            'content' => '<p>Wisata lokal</p>',
            'category' => 'Potensi Desa',
            'image' => '',
            'time' => '2026-12-01',
        ]);

        for ($i = 1; $i <= 6; $i++) {
            Post::query()->create([
                'title' => "Berita Pengumuman {$i}",
                'content' => '<p>Isi berita</p>',
                'category' => 'Pengumuman',
                'image' => '',
                'time' => '2026-12-01',
            ]);
        }

        $this->get('/berita-desa?category=Pengumuman')
            ->assertOk()
            ->assertSee('PENGUMUMAN')
            ->assertSee('Berita Pengumuman 6')
            ->assertDontSee('Potensi Wisata Sungai');

        $this->get('/berita-desa?category=Pengumuman&page=2')
            ->assertOk()
            ->assertSee('Berita Pengumuman 1');

        $searchResponse = $this->get('/berita-desa?search=Wisata')->assertOk();
        $mainSection = explode('<div class="right-section">', $searchResponse->getContent())[0];
        $this->assertStringContainsString('Potensi Wisata Sungai', $mainSection);
        $this->assertStringNotContainsString('Berita Pengumuman 6', $mainSection);
    }

    public function test_post_and_page_routes_work_and_return_404_when_missing(): void
    {
        $post = Post::query()->create([
            'title' => 'Judul Post Detail',
            'content' => '<p>Paragraf detail berita.</p>',
            'category' => 'Pengumuman',
            'image' => '',
            'time' => '2026-12-01',
        ]);

        $page = Page::query()->create([
            'title' => 'Tentang Kami',
            'content' => '<p>Profil lengkap desa.</p>',
            'time' => now(),
        ]);

        $this->get('/post?id='.$post->id)
            ->assertOk()
            ->assertSee('Judul Post Detail')
            ->assertSee('Paragraf detail berita.');

        $this->get('/post/'.$post->id)
            ->assertOk()
            ->assertSee('Judul Post Detail');

        $this->get('/post?id=99999')->assertNotFound();

        $this->get('/page?id='.$page->id)
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('Profil lengkap desa.');

        $this->get('/page/'.$page->id)
            ->assertOk()
            ->assertSee('Tentang Kami');

        $this->get('/page?id=99999')->assertNotFound();
    }

    public function test_wilayah_lokasi_data_penduduk_officials_lembaga_and_galeri_render(): void
    {
        Penduduk::query()->insert([
            ['jenis_kelamin' => 'Laki-laki', 'tingkat_pendidikan' => 'SD', 'jumlah' => 10],
            ['jenis_kelamin' => 'Perempuan', 'tingkat_pendidikan' => 'SMP', 'jumlah' => 15],
        ]);
        Perangkat::query()->create([
            'name' => 'Abu Bakar',
            'jabatan' => 'Sekretaris Desa',
            'file_name' => 'sekdes.jpg',
            'file_path' => '../assets/image/pegawai/sekdes.jpg',
            'time' => '2026-12-01',
        ]);
        Bpd::query()->create([
            'name' => 'Hamdani',
            'jabatan' => 'Ketua',
            'file_name' => 'bpd.jpg',
            'file_path' => '../assets/image/bpd/bpd.jpg',
            'time' => '2026-12-01',
        ]);
        Linmas::query()->create([
            'name' => 'Rojali',
            'jabatan' => 'Anggota',
            'file_name' => 'linmas.jpg',
            'file_path' => '../assets/image/linmas/linmas.jpg',
            'time' => '2026-12-01',
        ]);
        Lembaga::query()->create([
            'kantor' => 'BADAN USAHA MILIK DESA',
            'singkatan' => 'BUMDES',
            'alamat' => 'Jalan Pelita 3',
            'logo' => '/assets/image/logo.png',
        ]);
        Galeri::query()->create([
            'name' => 'Musyawarah Desa',
            'file_name' => 'musdes.jpg',
            'file_path' => '../assets/image/galery/musdes.jpg',
            'time' => '2026-12-01',
        ]);

        $this->get('/wilayah-lokasi')->assertOk()->assertSee('6112092009');
        $this->get('/data-penduduk')->assertOk()->assertSee('25')->assertSee('60%');
        $this->get('/perangkat-desa')->assertOk()->assertSee('Abu Bakar');
        $this->get('/bpd')->assertOk()->assertSee('Hamdani');
        $this->get('/linmas')->assertOk()->assertSee('Rojali');
        $this->get('/lembaga-desa')->assertOk()->assertSee('BADAN USAHA MILIK DESA');
        $this->get('/galeri')->assertOk()->assertSee('Musyawarah Desa');
    }

    public function test_data_penduduk_handles_zero_population_without_division_error(): void
    {
        $this->get('/data-penduduk')
            ->assertOk()
            ->assertSee('0%');
    }

    public function test_download_listing_and_file_streaming(): void
    {
        Storage::fake(MediaStorageService::DISK);
        Storage::disk(MediaStorageService::DISK)->put('file/perdes.pdf', '%PDF-1.4 dummy content');

        $download = Download::query()->create([
            'name' => 'Peraturan Desa 2026',
            'file_name' => 'perdes.pdf',
            'file_path' => '../assets/file/perdes.pdf',
            'time' => '2026-12-01',
        ]);

        $this->get('/download')
            ->assertOk()
            ->assertSee('Peraturan Desa 2026')
            ->assertSee('perdes.pdf');

        $this->get('/download/'.$download->id.'/file')
            ->assertOk()
            ->assertDownload('perdes.pdf');
    }

    public function test_jadwal_solat_uses_cached_json_and_api_fallback(): void
    {
        File::put($this->tempDir.DIRECTORY_SEPARATOR.'prayer_times_202612.json', json_encode([
            [
                'date' => '13-12-2026',
                'day' => 'Minggu',
                'imsak' => '03:59 (WIB)',
                'subuh' => '04:09 (WIB)',
                'dzhuhur' => '11:37 (WIB)',
                'ashar' => '15:02 (WIB)',
                'maghrib' => '17:40 (WIB)',
                'isya' => '18:55 (WIB)',
                'location' => 'Pontianak',
            ],
        ]));

        Http::fake([
            'https://api.aladhan.com/v1/calendarByCity/*' => Http::response([
                'data' => [
                    [
                        'date' => ['gregorian' => ['date' => '01-01-2099']],
                        'timings' => [
                            'Imsak' => '04:00 (WIB)',
                            'Fajr' => '04:10 (WIB)',
                            'Dhuhr' => '11:40 (WIB)',
                            'Asr' => '15:05 (WIB)',
                            'Maghrib' => '17:45 (WIB)',
                            'Isha' => '18:59 (WIB)',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->app->instance(PrayerScheduleService::class, new PrayerScheduleService($this->tempDir));

        $this->get('/jadwal-solat?month=12&year=2026')
            ->assertOk()
            ->assertSee('03:59 (WIB)')
            ->assertSee('13-12-2026');

        $this->get('/jadwal-solat?month=01&year=2099')
            ->assertOk()
            ->assertSee('04:00 (WIB)')
            ->assertSee('01-01-2099');

        $this->assertFileExists($this->tempDir.DIRECTORY_SEPARATOR.'prayer_times_209901.json');
    }

    public function test_visitor_counter_increments_and_returns_json(): void
    {
        $jsonPath = $this->tempDir.DIRECTORY_SEPARATOR.'visitor_data.json';
        $this->app->instance(VisitorCounterService::class, new VisitorCounterService($jsonPath));

        $this->getJson('/visitor-counter')
            ->assertOk()
            ->assertJson([
                'today' => 1,
                'yesterday' => 0,
                'total' => 1,
            ]);

        $this->getJson('/visitor_counter.php')
            ->assertOk()
            ->assertJson([
                'today' => 2,
                'yesterday' => 0,
                'total' => 2,
            ]);
    }
}
