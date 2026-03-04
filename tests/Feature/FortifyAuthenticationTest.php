<?php

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FortifyAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_fortify_auth_pages_are_accessible(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.request'))->assertOk();
    }

    public function test_registration_creates_a_visitor_user_with_role(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'New Visitor',
            'email' => 'visitor@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('bundles.public'));

        $user = User::query()->where('email', 'visitor@example.test')->firstOrFail();
        $this->assertSame(UserStatus::Active, $user->status);
        $this->assertTrue($user->hasRole('visitor'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_admin_to_admin_dashboard(): void
    {
        Role::findOrCreate('admin');

        $admin = User::query()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.test',
            'status' => UserStatus::Active,
            'password' => Hash::make('password'),
        ]);
        $admin->syncRoles(['admin']);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard.stats'));
    }
}
