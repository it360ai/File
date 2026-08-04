<?php

namespace Tests\Feature;

use App\Models\GroupPermission;
use App\Models\Permission;
use App\Models\User;
use App\Models\UserGroup;
use App\Services\PermissionResolver;
use Database\Seeders\CorePlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PermissionAndAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CorePlatformSeeder::class);
    }

    public function test_guest_permissions_resolve_from_guest_group(): void
    {
        $resolver = app(PermissionResolver::class);

        $this->assertTrue($resolver->hasPermission(null, 'public.view_site'));
        $this->assertTrue($resolver->hasPermission(null, 'pages.view'));
        $this->assertFalse($resolver->hasPermission(null, 'account.access_dashboard'));
    }

    public function test_explicit_deny_overrides_allow_across_primary_and_secondary_groups(): void
    {
        $allowing = $this->group('allowing', 10);
        $denying = $this->group('denying', 90);
        $permission = $this->permission('test.permission');

        $this->setPermission($allowing, $permission, 'allow');
        $this->setPermission($denying, $permission, 'deny');

        $user = User::factory()->create(['primary_group_id' => $allowing->id]);
        $user->secondaryGroups()->attach($denying);

        $this->assertFalse($user->fresh()->hasPermission('test.permission'));
    }

    public function test_allow_grants_permission_when_no_group_denies(): void
    {
        $primary = $this->group('primary-test', 10);
        $secondary = $this->group('secondary-test', 20);
        $permission = $this->permission('test.allow');
        $this->setPermission($secondary, $permission, 'allow');

        $user = User::factory()->create(['primary_group_id' => $primary->id]);
        $user->secondaryGroups()->attach($secondary);

        $this->assertTrue($user->fresh()->hasPermission('test.allow'));
    }

    public function test_inherit_without_allow_resolves_to_denied(): void
    {
        $group = $this->group('inherit-only', 10);
        $permission = $this->permission('test.inherit');
        $this->setPermission($group, $permission, 'inherit');
        $user = User::factory()->create(['primary_group_id' => $group->id]);

        $this->assertFalse($user->hasPermission('test.inherit'));
    }

    public function test_integer_permissions_resolve_to_highest_allowed_value(): void
    {
        $first = $this->group('integer-one', 10);
        $second = $this->group('integer-two', 20);
        $permission = $this->permission('test.integer', 'integer');
        $this->setPermission($first, $permission, 'allow', 5);
        $this->setPermission($second, $permission, 'allow', 25);
        $user = User::factory()->create(['primary_group_id' => $first->id]);
        $user->secondaryGroups()->attach($second);

        $this->assertSame(25, $user->fresh()->getPermissionValue('test.integer'));
    }

    public function test_permission_cache_is_invalidated_after_permission_change(): void
    {
        $group = $this->group('cache-test', 10);
        $permission = $this->permission('test.cache');
        $row = $this->setPermission($group, $permission, 'allow');
        $user = User::factory()->create(['primary_group_id' => $group->id]);

        $this->assertTrue($user->hasPermission('test.cache'));
        $row->update(['state' => 'deny']);
        $this->assertFalse($user->fresh()->hasPermission('test.cache'));
    }

    public function test_disabled_user_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'email' => 'disabled@example.com',
            'password' => Hash::make('password'),
            'status' => 'disabled',
        ]);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_user_is_redirected_away_from_normal_dashboard(): void
    {
        $admin = User::factory()->create(['primary_group_id' => UserGroup::where('key', 'administrator')->value('id')]);

        $this->actingAs($admin)->get(route('dashboard'))->assertRedirect('/admin');
    }

    public function test_normal_user_cannot_access_admin_panel_and_can_access_user_dashboard(): void
    {
        $user = User::factory()->create(['primary_group_id' => UserGroup::where('key', 'registered')->value('id')]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }

    private function group(string $key, int $priority): UserGroup
    {
        return UserGroup::query()->create([
            'key' => $key,
            'name_ar' => $key,
            'name_en' => $key,
            'priority' => $priority,
            'is_enabled' => true,
            'is_admin_group' => false,
        ]);
    }

    private function permission(string $key, string $type = 'boolean'): Permission
    {
        return Permission::query()->create([
            'category' => 'account',
            'key' => $key,
            'title_ar' => $key,
            'title_en' => $key,
            'value_type' => $type,
        ]);
    }

    private function setPermission(UserGroup $group, Permission $permission, string $state, ?int $integer = null): GroupPermission
    {
        return GroupPermission::query()->create([
            'user_group_id' => $group->id,
            'permission_id' => $permission->id,
            'state' => $state,
            'value_integer' => $integer,
        ]);
    }
}
