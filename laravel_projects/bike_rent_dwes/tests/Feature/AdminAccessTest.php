<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.panel'));

        $response->assertOk()->assertViewIs('admin.panel');
    }

    public function test_regular_user_cannot_access_the_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.panel'))
            ->assertRedirect(route('bikes.index'))
            ->assertSessionHas('error', 'No tienes permisos para acceder al panel de administración.');
    }

    public function test_guest_is_redirected_to_login_from_the_admin_panel(): void
    {
        $this->get(route('admin.panel'))
            ->assertRedirect(route('login'));
    }
}
