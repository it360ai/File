<?php

namespace Tests\Feature;

use App\Filament\Resources\AppearanceSettingResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\UserGroupResource;
use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Models\UserGroup;
use Database\Seeders\CorePlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CorePlatformSeeder::class);
    }

    public function test_admin_login_uses_the_main_fortify_authentication_flow(): void
    {
        $this->get('/admin/login')->assertRedirect(route('login'));
    }

    public function test_admin_resources_enforce_permissions_server_side(): void
    {
        $normal = $this->userInGroup('registered');
        $this->actingAs($normal);

        $this->assertFalse(UserResource::canViewAny());
        $this->assertFalse(UserGroupResource::canViewAny());
        $this->assertFalse(AppearanceSettingResource::canViewAny());
        $this->assertFalse(PageResource::canViewAny());
        $this->get(UserResource::getUrl())->assertForbidden();

        $admin = $this->userInGroup('administrator');
        $this->actingAs($admin);

        $this->assertTrue(UserResource::canViewAny());
        $this->assertTrue(UserGroupResource::canViewAny());
        $this->assertTrue(AppearanceSettingResource::canViewAny());
        $this->assertTrue(PageResource::canViewAny());
        $this->get(UserResource::getUrl())->assertOk();
    }

    public function test_administrator_locale_switch_persists_and_admin_panel_uses_selected_direction(): void
    {
        $admin = $this->userInGroup('administrator');

        $this->actingAs($admin)
            ->from('/admin')
            ->post(route('locale.switch'), ['locale' => 'en'])
            ->assertRedirect('/admin');

        $this->assertSame('en', $admin->fresh()->locale);

        $this->actingAs($admin->fresh())
            ->get('/admin')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);
    }

    private function userInGroup(string $groupKey): User
    {
        return User::factory()->create([
            'primary_group_id' => UserGroup::query()->where('key', $groupKey)->value('id'),
        ]);
    }
}
