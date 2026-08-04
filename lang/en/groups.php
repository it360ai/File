<?php

return [
    'title' => 'User groups',
    'singular' => 'User group',
    'plural' => 'User groups',
    'fields' => [
        'key' => 'Internal key',
        'name_ar' => 'Arabic name',
        'name_en' => 'English name',
        'description_ar' => 'Arabic description',
        'description_en' => 'English description',
        'priority' => 'Priority',
        'display_style' => 'Display style',
        'is_enabled' => 'Enabled',
        'is_system' => 'Protected system group',
        'is_admin_group' => 'Administrative group',
        'members_count' => 'Members',
    ],
    'styles' => [
        'neutral' => 'Neutral',
        'primary' => 'Primary',
        'accent' => 'Accent',
        'success' => 'Success',
        'warning' => 'Warning',
        'danger' => 'Danger',
    ],
    'system' => [
        'guest' => ['name' => 'Guest', 'description' => 'Baseline permissions for visitors who are not signed in.'],
        'registered' => ['name' => 'Registered member', 'description' => 'Default primary group for standard registered users.'],
        'premium' => ['name' => 'Premium member', 'description' => 'Optional group reserved for future premium account benefits.'],
        'moderator' => ['name' => 'Moderator', 'description' => 'Operational group with selected moderation capabilities.'],
        'administrator' => ['name' => 'Administrator', 'description' => 'Administration group with platform-management permissions.'],
        'super_admin' => ['name' => 'Super administrator', 'description' => 'Highest protected administration group.'],
    ],
    'errors' => [
        'system_group_delete' => 'Protected system groups cannot be deleted.',
        'guest_assignment' => 'The guest group cannot be assigned to a registered user.',
        'invalid_key' => 'Group keys may contain only lowercase letters, numbers, dots, underscores, and hyphens.',
        'system_group_disable' => 'System groups cannot be disabled.',
    ],
];
