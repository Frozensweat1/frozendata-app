<?php

namespace Tests\Feature;

use App\Livewire\Admin\SettingsManagement;
use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_settings_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Application Settings');
    }

    public function test_admin_can_update_settings(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(SettingsManagement::class)
            ->set('appName', 'FrozenData Ghana')
            ->set('currency', 'GHS')
            ->set('slogan', 'Fast and secure data bundles')
            ->set('customerCareContact', '+233 20 000 0000')
            ->set('supportEmail', 'support@frozendata.test')
            ->set('whatsapp', '+233 20 000 0000')
            ->set('website', 'https://frozendata.test')
            ->set('facebookUrl', 'https://facebook.com/frozendata')
            ->set('instagramUrl', 'https://instagram.com/frozendata')
            ->set('xUrl', 'https://x.com/frozendata')
            ->set('tiktokUrl', 'https://tiktok.com/@frozendata')
            ->set('linkedinUrl', 'https://linkedin.com/company/frozendata')
            ->set('description', 'Production-grade data bundle platform for Ghana.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('app_settings', [
            'app_name' => 'FrozenData Ghana',
            'currency' => 'GHS',
            'support_email' => 'support@frozendata.test',
        ]);
    }

    public function test_non_admin_cannot_access_settings_page(): void
    {
        $visitor = User::factory()->create();

        $this->actingAs($visitor)
            ->get(route('admin.settings'))
            ->assertForbidden();
    }
}
