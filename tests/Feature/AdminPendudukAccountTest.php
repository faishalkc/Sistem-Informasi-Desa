<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Penduduk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPendudukAccountTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::query()->create([
            'name' => 'Admin Utama',
            'username' => 'admin',
            'password' => Hash::make('admin'),
        ]);
    }

    public function test_penduduk_overview_and_separate_tab_updates(): void
    {
        $maleSd = Penduduk::query()->create([
            'jenis_kelamin' => 'Laki-laki',
            'tingkat_pendidikan' => 'SD',
            'jumlah' => 10,
        ]);
        $femaleSd = Penduduk::query()->create([
            'jenis_kelamin' => 'Perempuan',
            'tingkat_pendidikan' => 'SD',
            'jumlah' => 20,
        ]);

        $this->actingAs($this->admin);

        $this->get('/admin/penduduk')->assertOk()->assertSee('30');
        $this->get('/admin/penduduk/edit')->assertOk()->assertSee('SD - Laki-laki');

        // Submitting only Laki-laki tab does not overwrite Perempuan
        $this->put('/admin/penduduk', [
            'jumlah_laki_laki' => [$maleSd->id => 50],
        ])->assertRedirect('/admin/penduduk');

        $this->assertSame(50, $maleSd->fresh()->jumlah);
        $this->assertSame(20, $femaleSd->fresh()->jumlah);

        // Submitting only Perempuan tab
        $this->put('/admin/penduduk', [
            'jumlah_perempuan' => [$femaleSd->id => 40],
        ])->assertRedirect('/admin/penduduk');

        $this->assertSame(40, $femaleSd->fresh()->jumlah);
    }

    public function test_account_management_create_validation_and_self_delete_guard(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/akun')->assertOk()->assertSee('Sedang Login');

        // Duplicate username
        $this->post('/admin/akun', [
            'name' => 'Duplicate',
            'username' => 'ADMIN',
            'password' => 'secret123',
            'password2' => 'secret123',
        ])->assertSessionHasErrors('username');

        // Password mismatch
        $this->post('/admin/akun', [
            'name' => 'Operator',
            'username' => 'operator',
            'password' => 'secret123',
            'password2' => 'mismatch',
        ])->assertSessionHasErrors('password2');

        // Valid creation
        $this->post('/admin/akun', [
            'name' => 'Operator Desa',
            'username' => 'Operator',
            'password' => 'secret123',
            'password2' => 'secret123',
        ])->assertRedirect('/admin/akun');

        $created = Admin::query()->where('username', 'operator')->firstOrFail();
        $this->assertTrue(Hash::check('secret123', $created->password));

        // Cannot delete self
        $this->delete("/admin/akun/{$this->admin->id}")->assertForbidden();
        $this->assertDatabaseHas('admin', ['id' => $this->admin->id]);

        // Can delete other account
        $this->delete("/admin/akun/{$created->id}")->assertRedirect('/admin/akun');
        $this->assertDatabaseMissing('admin', ['id' => $created->id]);
    }
}
