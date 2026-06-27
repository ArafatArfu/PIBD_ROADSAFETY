<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_can_be_displayed(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertSee('Administration Panel');
    }

    public function test_active_admin_can_login(): void
    {
        $admin = User::factory()->create([
            'account_type' => 'super_admin',
            'status' => 'active',
            'password' => 'Admin@12345',
        ]);

        $response = $this->post(
            route('admin.login.store'),
            [
                'email' => $admin->email,
                'password' => 'Admin@12345',
            ]
        );

        $this->assertAuthenticatedAs($admin, 'admin');

        $response->assertRedirect(
            route('admin.dashboard')
        );
    }

    public function test_volunteer_cannot_login_to_admin_panel(): void
    {
        $volunteer = User::factory()->create([
            'account_type' => 'volunteer',
            'status' => 'active',
            'password' => 'Volunteer@12345',
        ]);

        $response = $this
            ->from(route('admin.login'))
            ->post(
                route('admin.login.store'),
                [
                    'email' => $volunteer->email,
                    'password' => 'Volunteer@12345',
                ]
            );

        $this->assertGuest('admin');

        $response->assertRedirect(
            route('admin.login')
        );

        $response->assertSessionHasErrors('email');
    }

    public function test_inactive_admin_cannot_login(): void
    {
        $admin = User::factory()->create([
            'account_type' => 'admin',
            'status' => 'suspended',
            'password' => 'Admin@12345',
        ]);

        $response = $this
            ->from(route('admin.login'))
            ->post(
                route('admin.login.store'),
                [
                    'email' => $admin->email,
                    'password' => 'Admin@12345',
                ]
            );

        $this->assertGuest('admin');

        $response->assertSessionHasErrors('email');
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get(
            route('admin.dashboard')
        );

        $response->assertRedirect(
            route('admin.login')
        );
    }

    public function test_admin_can_logout(): void
    {
        $admin = User::factory()->create([
            'account_type' => 'admin',
            'status' => 'active',
        ]);

        $response = $this
            ->actingAs($admin, 'admin')
            ->post(route('admin.logout'));

        $this->assertGuest('admin');

        $response->assertRedirect(
            route('admin.login')
        );
    }
}