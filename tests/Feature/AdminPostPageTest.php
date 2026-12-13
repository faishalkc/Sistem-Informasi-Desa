<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Page;
use App\Models\Post;
use App\Services\MediaStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPostPageTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::query()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('admin'),
        ]);
    }

    public function test_admin_can_create_edit_and_delete_posts_in_both_modes(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/posts/create')->assertOk();
        $this->get('/admin/posts/create-mudah')->assertOk()->assertSee('tinymce.init');

        $this->post('/admin/posts', [
            'title' => '',
        ])->assertSessionHasErrors('title');

        $this->post('/admin/posts', [
            'title' => 'Berita Baru Desa',
            'content' => '<p>Konten berita desa.</p>',
            'category' => 'Pengumuman',
            'image' => '',
        ])->assertRedirect('/admin/posts');

        $post = Post::query()->firstOrFail();
        $this->assertSame('Berita Baru Desa', $post->title);

        $this->get("/admin/posts/{$post->id}/edit")->assertOk();
        $this->get("/admin/posts/{$post->id}/edit-mudah")->assertOk()->assertSee('tinymce.init');

        $this->put("/admin/posts/{$post->id}", [
            'title' => 'Berita Diperbarui',
            'content' => '<p>Konten baru.</p>',
            'category' => 'Agenda Kegiatan',
            'image' => '/assets/image/banner.png',
        ])->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('post', [
            'id' => $post->id,
            'title' => 'Berita Diperbarui',
            'category' => 'Agenda Kegiatan',
        ]);

        $this->delete("/admin/posts/{$post->id}")->assertRedirect('/admin/posts');
        $this->assertDatabaseMissing('post', ['id' => $post->id]);
    }

    public function test_admin_can_manage_pages_and_cannot_delete_protected_pages(): void
    {
        $this->actingAs($this->admin);

        $protected = Page::query()->create([
            'id' => 1,
            'title' => 'Tentang Kami',
            'content' => '<p>Tentang kami</p>',
            'time' => now(),
        ]);

        foreach ([2, 3, 4, 5] as $coreId) {
            Page::query()->create([
                'id' => $coreId,
                'title' => "Halaman {$coreId}",
                'content' => '<p>Konten</p>',
                'time' => now(),
            ]);
        }

        $this->get('/admin/pages/create')->assertOk();
        $this->get('/admin/pages/create-mudah')->assertOk()->assertSee('tinymce.init');

        $this->post('/admin/pages', [
            'title' => 'Halaman Tambahan',
            'content' => '<p>Isi halaman baru</p>',
        ])->assertRedirect('/admin/pages');

        $custom = Page::query()->where('title', 'Halaman Tambahan')->firstOrFail();

        $this->get("/admin/pages/{$custom->id}/edit")->assertOk();
        $this->get("/admin/pages/{$custom->id}/edit-mudah")->assertOk()->assertSee('tinymce.init');

        $this->put("/admin/pages/{$custom->id}", [
            'title' => 'Halaman Tambahan Revisi',
            'content' => '<p>Revisi isi</p>',
        ])->assertRedirect('/admin/pages');

        $this->assertDatabaseHas('page', [
            'id' => $custom->id,
            'title' => 'Halaman Tambahan Revisi',
        ]);

        // Protected page cannot be deleted
        $this->delete("/admin/pages/{$protected->id}")->assertForbidden();
        $this->assertDatabaseHas('page', ['id' => $protected->id]);

        // Custom page can be deleted
        $this->delete("/admin/pages/{$custom->id}")->assertRedirect('/admin/pages');
        $this->assertDatabaseMissing('page', ['id' => $custom->id]);
    }

    public function test_tinymce_image_upload_requires_auth_and_validates_image(): void
    {
        Storage::fake(MediaStorageService::DISK);

        $pngBinary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $validImage = UploadedFile::fake()->createWithContent('photo.png', $pngBinary);

        $this->postJson('/admin/tinymce/upload', ['file' => $validImage])->assertUnauthorized();

        $this->actingAs($this->admin);

        $response = $this->postJson('/admin/tinymce/upload', [
            'file' => $validImage,
        ])->assertOk();

        $location = $response->json('location');
        $this->assertStringStartsWith('/assets/image/', $location);

        $relative = substr($location, strlen('/assets/'));
        Storage::disk(MediaStorageService::DISK)->assertExists($relative);

        $invalidFile = UploadedFile::fake()->create('script.php', 10, 'text/x-php');
        $this->postJson('/admin/tinymce/upload', ['file' => $invalidFile])->assertUnprocessable();
    }
}
