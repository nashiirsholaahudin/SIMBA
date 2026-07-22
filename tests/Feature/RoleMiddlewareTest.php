<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan peserta magang tidak bisa mengakses halaman admin.
     */
    public function test_peserta_cannot_access_admin_pages(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $response = $this->actingAs($peserta)->get('/admin/peserta');

        $response->assertStatus(403);
    }

    /**
     * Memastikan pembimbing tidak bisa mengakses halaman admin.
     */
    public function test_pembimbing_cannot_access_admin_pages(): void
    {
        $pembimbing = User::factory()->create(['role' => 'pembimbing']);

        $response = $this->actingAs($pembimbing)->get('/admin/peserta');

        $response->assertStatus(403);
    }

    /**
     * Memastikan admin dapat mengakses halaman admin.
     */
    public function test_admin_can_access_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/peserta');

        $response->assertStatus(200);
    }

    /**
     * Memastikan tamu (tamu belum login) dialihkan ke halaman login.
     */
    public function test_guest_cannot_access_admin_pages(): void
    {
        $response = $this->get('/admin/peserta');

        $response->assertRedirect(route('login'));
    }
}
