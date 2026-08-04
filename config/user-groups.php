<?php

return [
    'system' => [
        'guest' => [
            'priority' => 0,
            'display_style' => 'neutral',
            'is_admin_group' => false,
        ],
        'registered' => [
            'priority' => 10,
            'display_style' => 'primary',
            'is_admin_group' => false,
        ],
        'premium' => [
            'priority' => 20,
            'display_style' => 'accent',
            'is_admin_group' => false,
        ],
        'moderator' => [
            'priority' => 50,
            'display_style' => 'success',
            'is_admin_group' => false,
        ],
        'administrator' => [
            'priority' => 90,
            'display_style' => 'warning',
            'is_admin_group' => true,
        ],
        'super_admin' => [
            'priority' => 100,
            'display_style' => 'danger',
            'is_admin_group' => true,
        ],
    ],
];
