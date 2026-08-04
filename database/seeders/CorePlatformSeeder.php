<?php

namespace Database\Seeders;

use App\Models\AppearanceSetting;
use App\Models\GroupPermission;
use App\Models\HomepageSection;
use App\Models\Page;
use App\Models\Permission;
use App\Models\PublicNavigation;
use App\Models\User;
use App\Models\UserGroup;
use App\Services\PermissionResolver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CorePlatformSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $groups = $this->seedGroups();
            $permissions = $this->seedPermissions();
            $this->seedGroupPermissions($groups, $permissions);
            $this->seedAppearance();
            $this->seedPages();
            $this->seedHomepageSections();
            $this->seedNavigation();
            $this->assignExistingUsers($groups);
        });

        app(PermissionResolver::class)->invalidate();
    }

    /**
     * @return array<string, UserGroup>
     */
    private function seedGroups(): array
    {
        $groups = [];

        foreach (config('user-groups.system', []) as $key => $definition) {
            $groups[$key] = UserGroup::query()->firstOrCreate(
                ['key' => $key],
                [
                    'name_ar' => trans("groups.system.{$key}.name", locale: 'ar'),
                    'name_en' => trans("groups.system.{$key}.name", locale: 'en'),
                    'description_ar' => trans("groups.system.{$key}.description", locale: 'ar'),
                    'description_en' => trans("groups.system.{$key}.description", locale: 'en'),
                    'priority' => $definition['priority'],
                    'display_style' => $definition['display_style'],
                    'is_enabled' => true,
                    'is_system' => true,
                    'is_admin_group' => $definition['is_admin_group'],
                ],
            );
        }

        return $groups;
    }

    /**
     * @return array<string, Permission>
     */
    private function seedPermissions(): array
    {
        $permissions = [];

        foreach (config('permissions.definitions', []) as $key => $definition) {
            $permissions[$key] = Permission::query()->firstOrCreate(
                ['key' => $key],
                [
                    'category' => $definition['category'],
                    'title_ar' => trans($definition['title'], locale: 'ar'),
                    'title_en' => trans($definition['title'], locale: 'en'),
                    'description_ar' => trans($definition['description'], locale: 'ar'),
                    'description_en' => trans($definition['description'], locale: 'en'),
                    'value_type' => $definition['value_type'],
                    'is_system' => true,
                ],
            );
        }

        return $permissions;
    }

    /**
     * @param array<string, UserGroup> $groups
     * @param array<string, Permission> $permissions
     */
    private function seedGroupPermissions(array $groups, array $permissions): void
    {
        $normalPermissions = [
            'public.view_site',
            'account.access_dashboard',
            'account.edit_profile',
            'account.manage_security',
            'pages.view',
        ];

        $this->allow($groups['guest'], $permissions, ['public.view_site', 'pages.view']);

        foreach (['registered', 'premium', 'moderator'] as $groupKey) {
            $this->allow($groups[$groupKey], $permissions, $normalPermissions);
        }

        foreach (['administrator', 'super_admin'] as $groupKey) {
            $this->allow($groups[$groupKey], $permissions, array_keys($permissions));
        }
    }

    /**
     * @param array<string, Permission> $permissions
     * @param array<int, string> $keys
     */
    private function allow(UserGroup $group, array $permissions, array $keys): void
    {
        foreach ($keys as $key) {
            if (! isset($permissions[$key])) {
                continue;
            }

            GroupPermission::query()->firstOrCreate(
                [
                    'user_group_id' => $group->getKey(),
                    'permission_id' => $permissions[$key]->getKey(),
                ],
                [
                    'state' => 'allow',
                    'value_integer' => null,
                    'value_string' => null,
                ],
            );
        }
    }

    private function seedAppearance(): void
    {
        AppearanceSetting::query()->firstOrCreate(['key' => 'default'], [
            ...config('appearance.defaults', []),
            'site_description_ar' => trans('appearance.defaults.site_description', locale: 'ar'),
            'site_description_en' => trans('appearance.defaults.site_description', locale: 'en'),
            'footer_description_ar' => trans('appearance.defaults.footer_description', locale: 'ar'),
            'footer_description_en' => trans('appearance.defaults.footer_description', locale: 'en'),
            'footer_copyright_ar' => trans('appearance.defaults.copyright', ['year' => date('Y')], 'ar'),
            'footer_copyright_en' => trans('appearance.defaults.copyright', ['year' => date('Y')], 'en'),
        ]);
    }

    private function seedPages(): void
    {
        foreach (['about', 'contact', 'privacy', 'terms'] as $index => $key) {
            Page::query()->firstOrCreate(
                ['key' => $key],
                [
                    'is_system' => true,
                    'status' => 'published',
                    'title_ar' => trans("pages.system_pages.{$key}.title", locale: 'ar'),
                    'title_en' => trans("pages.system_pages.{$key}.title", locale: 'en'),
                    'slug_ar' => trans("pages.system_pages.{$key}.slug", locale: 'ar'),
                    'slug_en' => trans("pages.system_pages.{$key}.slug", locale: 'en'),
                    'excerpt_ar' => trans("pages.system_pages.{$key}.excerpt", locale: 'ar'),
                    'excerpt_en' => trans("pages.system_pages.{$key}.excerpt", locale: 'en'),
                    'content_ar' => trans("pages.system_pages.{$key}.content", locale: 'ar'),
                    'content_en' => trans("pages.system_pages.{$key}.content", locale: 'en'),
                    'template' => 'default',
                    'show_in_navigation' => in_array($key, ['about', 'contact'], true),
                    'sort_order' => $index + 1,
                    'published_at' => now(),
                ],
            );
        }
    }

    private function seedHomepageSections(): void
    {
        $sections = [
            'hero' => ['type' => 'hero', 'sort_order' => 10],
            'description' => ['type' => 'content', 'sort_order' => 20],
            'tools_placeholder' => ['type' => 'tools', 'sort_order' => 30],
            'cta' => ['type' => 'cta', 'sort_order' => 40],
        ];

        foreach ($sections as $key => $definition) {
            HomepageSection::query()->firstOrCreate(
                ['key' => $key],
                [
                    'type' => $definition['type'],
                    'title_ar' => trans("home.{$key}.title", locale: 'ar'),
                    'title_en' => trans("home.{$key}.title", locale: 'en'),
                    'description_ar' => trans("home.{$key}.description", locale: 'ar'),
                    'description_en' => trans("home.{$key}.description", locale: 'en'),
                    'action_label_ar' => trans("home.{$key}.action", locale: 'ar'),
                    'action_label_en' => trans("home.{$key}.action", locale: 'en'),
                    'action_url' => match ($key) {
                        'hero', 'tools_placeholder' => '#tools',
                        'cta' => '/register',
                        default => null,
                    },
                    'sort_order' => $definition['sort_order'],
                    'is_enabled' => true,
                ],
            );
        }
    }

    private function seedNavigation(): void
    {
        PublicNavigation::query()->firstOrCreate(
            ['url_type' => 'route', 'route_name' => 'home', 'parent_id' => null],
            [
                'title_ar' => trans('navigation.home', locale: 'ar'),
                'title_en' => trans('navigation.home', locale: 'en'),
                'location' => 'both',
                'sort_order' => 10,
                'is_enabled' => true,
                'show_for_guests' => true,
                'show_for_users' => true,
            ],
        );

        foreach (['about', 'contact'] as $index => $pageKey) {
            PublicNavigation::query()->firstOrCreate(
                ['url_type' => 'page', 'url_value' => $pageKey, 'parent_id' => null],
                [
                    'title_ar' => trans("pages.system_pages.{$pageKey}.title", locale: 'ar'),
                    'title_en' => trans("pages.system_pages.{$pageKey}.title", locale: 'en'),
                    'location' => 'both',
                    'sort_order' => 20 + $index,
                    'is_enabled' => true,
                    'show_for_guests' => true,
                    'show_for_users' => true,
                    'required_permission' => 'pages.view',
                ],
            );
        }
    }

    /**
     * @param array<string, UserGroup> $groups
     */
    private function assignExistingUsers(array $groups): void
    {
        User::query()
            ->where('is_admin', true)
            ->whereNull('primary_group_id')
            ->update(['primary_group_id' => $groups['super_admin']->getKey()]);

        User::query()
            ->where('is_admin', false)
            ->whereNull('primary_group_id')
            ->update(['primary_group_id' => $groups['registered']->getKey()]);

        User::query()
            ->where(function ($query): void {
                $query->whereNull('username')->orWhere('username', '');
            })
            ->orderBy('id')
            ->each(function (User $user): void {
                $emailBase = Str::before((string) $user->email, '@');
                $base = Str::lower(Str::slug($emailBase ?: $user->name, '_'));
                $base = trim($base, '._-');

                if (Str::length($base) < 3) {
                    $base = 'user_' . $user->getKey();
                }

                $candidate = Str::limit($base, 70, '');
                $suffix = 1;

                while (User::query()->where('username', $candidate)->where('id', '!=', $user->getKey())->exists()) {
                    $candidate = Str::limit($base, 65, '') . '_' . $suffix++;
                }

                $user->forceFill([
                    'display_name' => $user->display_name ?: $user->name,
                    'username' => $candidate,
                ])->save();
            });
    }
}
