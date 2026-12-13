<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Bpd;
use App\Models\Download;
use App\Models\Galeri;
use App\Models\Lembaga;
use App\Models\Linmas;
use App\Models\Perangkat;
use App\Services\MediaStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMediaOfficialsTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private string $pngBinary;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::query()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('admin'),
        ]);
        $this->pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    }

    public function test_galeri_crud_with_upload_duplicate_guard_and_safe_delete(): void
    {
        Storage::fake(MediaStorageService::DISK);
        $this->actingAs($this->admin);

        $file = UploadedFile::fake()->createWithContent('kegiatan.png', $this->pngBinary);

        $this->post('/admin/galeri', [
            'name' => 'Kegiatan Desa',
            'fileToUpload' => $file,
        ])->assertRedirect('/admin/galeri/create');

        Storage::disk(MediaStorageService::DISK)->assertExists('image/galery/kegiatan.png');
        $item = Galeri::query()->firstOrFail();

        // Duplicate filename rejected
        $dupFile = UploadedFile::fake()->createWithContent('kegiatan.png', $this->pngBinary);
        $this->post('/admin/galeri', [
            'name' => 'Duplikat',
            'fileToUpload' => $dupFile,
        ])->assertSessionHasErrors('fileToUpload');

        $this->put("/admin/galeri/{$item->id}", [
            'name' => 'Kegiatan Desa Revisi',
        ])->assertRedirect('/admin/galeri');

        $this->assertDatabaseHas('galeri', ['id' => $item->id, 'name' => 'Kegiatan Desa Revisi']);

        $this->delete("/admin/galeri/{$item->id}")->assertRedirect('/admin/galeri');
        $this->assertDatabaseMissing('galeri', ['id' => $item->id]);
        Storage::disk(MediaStorageService::DISK)->assertMissing('image/galery/kegiatan.png');
    }

    public function test_download_crud_validates_document_extensions_and_deletes_file(): void
    {
        Storage::fake(MediaStorageService::DISK);
        $this->actingAs($this->admin);

        $badFile = UploadedFile::fake()->create('malware.exe', 10, 'application/octet-stream');
        $this->post('/admin/download', [
            'name' => 'Invalid Doc',
            'fileToUpload' => $badFile,
        ])->assertSessionHasErrors('fileToUpload');

        $pdf = UploadedFile::fake()->createWithContent('apbdes.pdf', '%PDF-1.4 dummy');
        $this->post('/admin/download', [
            'name' => 'Dokumen APBDes',
            'fileToUpload' => $pdf,
        ])->assertRedirect('/admin/download/create');

        Storage::disk(MediaStorageService::DISK)->assertExists('file/apbdes.pdf');
        $doc = Download::query()->firstOrFail();

        $this->put("/admin/download/{$doc->id}", ['name' => 'Dokumen APBDes 2026'])
            ->assertRedirect('/admin/download');

        $this->assertDatabaseHas('download', ['id' => $doc->id, 'name' => 'Dokumen APBDes 2026']);

        $this->delete("/admin/download/{$doc->id}")->assertRedirect('/admin/download');
        $this->assertDatabaseMissing('download', ['id' => $doc->id]);
        Storage::disk(MediaStorageService::DISK)->assertMissing('file/apbdes.pdf');
    }

    public function test_perangkat_bpd_and_linmas_crud_and_proper_linmas_links(): void
    {
        Storage::fake(MediaStorageService::DISK);
        $this->actingAs($this->admin);

        $modules = [
            ['route' => 'perangkat', 'model' => Perangkat::class, 'dir' => 'image/pegawai'],
            ['route' => 'bpd', 'model' => Bpd::class, 'dir' => 'image/bpd'],
            ['route' => 'linmas', 'model' => Linmas::class, 'dir' => 'image/linmas'],
        ];

        foreach ($modules as $mod) {
            $img = UploadedFile::fake()->createWithContent("{$mod['route']}.png", $this->pngBinary);

            $this->post("/admin/{$mod['route']}", [
                'name' => "Nama {$mod['route']}",
                'jabatan' => 'Ketua',
                'fileToUpload' => $img,
            ])->assertRedirect("/admin/{$mod['route']}/create");

            Storage::disk(MediaStorageService::DISK)->assertExists("{$mod['dir']}/{$mod['route']}.png");
            $record = $mod['model']::query()->firstOrFail();

            $this->get("/admin/{$mod['route']}")
                ->assertOk()
                ->assertSee("/admin/{$mod['route']}/{$record->id}/edit");

            $this->put("/admin/{$mod['route']}/{$record->id}", [
                'name' => "Nama Baru {$mod['route']}",
                'jabatan' => 'Sekretaris',
            ])->assertRedirect("/admin/{$mod['route']}");

            $this->assertDatabaseHas($record->getTable(), [
                'id' => $record->id,
                'name' => "Nama Baru {$mod['route']}",
                'jabatan' => 'Sekretaris',
            ]);

            $this->delete("/admin/{$mod['route']}/{$record->id}")->assertRedirect("/admin/{$mod['route']}");
            $this->assertDatabaseMissing($record->getTable(), ['id' => $record->id]);
            Storage::disk(MediaStorageService::DISK)->assertMissing("{$mod['dir']}/{$mod['route']}.png");
        }
    }

    public function test_lembaga_crud(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/lembaga', [
            'kantor' => 'PKK Desa',
            'singkatan' => 'PKK',
            'alamat' => 'Jalan Pelita 3',
            'logo' => '/assets/image/pkk.png',
        ])->assertRedirect('/admin/lembaga');

        $lembaga = Lembaga::query()->firstOrFail();

        $this->put("/admin/lembaga/{$lembaga->id}", [
            'kantor' => 'PKK Desa Punggur Kecil',
            'singkatan' => 'PKK',
            'alamat' => 'Jalan Pelita 3',
            'logo' => '/assets/image/pkk.png',
        ])->assertRedirect('/admin/lembaga');

        $this->assertDatabaseHas('lembaga', [
            'id' => $lembaga->id,
            'kantor' => 'PKK Desa Punggur Kecil',
        ]);

        $this->delete("/admin/lembaga/{$lembaga->id}")->assertRedirect('/admin/lembaga');
        $this->assertDatabaseMissing('lembaga', ['id' => $lembaga->id]);
    }
}
