<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_users_are_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
        $this->followingRedirects()
            ->get('/')
            ->assertSee('Welcome back');
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Sign in to manage orders');
    }

    public function test_seeded_admin_can_access_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Super Admin Dashboard');
    }

    public function test_seeded_admin_can_render_core_application_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'admin@example.com')->firstOrFail();

        foreach ([
            '/categories',
            '/products',
            '/customers',
            '/orders',
            '/orders/create',
            '/couriers',
            '/settings',
            '/reports/sales',
            '/admin/businesses',
            '/inbox',
        ] as $path) {
            $this->actingAs($user)
                ->get($path)
                ->assertOk();
        }
    }
}
