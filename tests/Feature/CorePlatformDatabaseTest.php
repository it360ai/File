<?php

namespace Tests\Feature;

use App\Models\AppearanceSetting;
use App\Models\Permission;
use App\Models\User;
use App\Models\UserGroup;
use Database\Seeders\CorePlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use LogicException;
use Tests\TestCase;

class CorePlatformDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_platform_tables_and_columns_are_created_without_duplicate_locale_column(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'locale',
            'display_name',
            'username',
            'avatar_path',
            'timezone',
            'appearance_mode',
            'status',
            'last_login_at',
            'primary_group_id',
        ]));

        foreach (['user_groups', 'user_group_user', 'permissions', 'group_permissions', 'appearance_settings', 'public_navigations', 'homepage_sections', 'pages'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing expected table [{$table}].");
        }
    }

    public function test_core_platform_seeder_is_idempotent_and_creates_protected_system_records(): void
    {
        $this->seed(CorePlatformSeeder::class);

        $firstCounts = [
            UserGroup::query()->count(),
            Permission::query()->count(),
            AppearanceSetting::query()->count(),
        ];

        $this->seed(CorePlatformSeeder::class);

        $this->assertSame($firstCounts, [
            UserGroup::query()->count(),
            Permission::query()->count(),
            AppearanceSetting::query()->count(),
        ]);

        $this->assertSame(6, UserGroup::query()->where('is_system', true)->count());
        $this->assertSame(1, AppearanceSetting::query()->where('key', 'default')->count());
        $this->assertTrue(Permission::query()->where('key', 'admin.access')->where('is_system', true)->exists());
    }

    public function test_seeder_backfills_existing_users_and_assigns_the_correct_primary_group(): void
    {
        $legacyAdmin = User::factory()->create([
            'username' => null,
            'display_name' => null,
            'is_admin' => true,
            'primary_group_id' => null,
        ]);

        $this->seed(CorePlatformSeeder::class);

        $legacyAdmin->refresh();

        $this->assertNotNull($legacyAdmin->username);
        $this->assertSame($legacyAdmin->name, $legacyAdmin->display_name);
        $this->assertSame('super_admin', $legacyAdmin->primaryGroup?->key);
    }

    public function test_protected_system_groups_cannot_be_deleted(): void
    {
        $this->seed(CorePlatformSeeder::class);

        $this->expectException(LogicException::class);

        UserGroup::query()->where('key', 'super_admin')->firstOrFail()->delete();
    }
}
