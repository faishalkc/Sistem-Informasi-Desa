<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/posts')->assertRedirect('/admin/login');
        $this->get('/admin/penduduk')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_view_dashboard_and_logout(): void
    {
        Admin::query()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('secret123'),
        ]);

        $this->get('/admin/login')->assertOk()->assertSee('SISTEM MANAJEMEN DESA PUNGGUR KECIL');

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('auth');

        $this->assertGuest();

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang')
            ->assertSee('Administrator');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }
}
