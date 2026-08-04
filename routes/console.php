<?php

use App\Models\User;
use App\Models\UserGroup;
use App\Services\PermissionResolver;
use Illuminate\Support\Facades\Artisan;

Artisan::command('it360ai:promote-admin {email}', function (string $email): int {
    $user = User::query()->where('email', $email)->first();

    if (! $user) {
        $this->error(__('admin.commands.user_not_found'));

        return 1;
    }

    $group = UserGroup::query()->where('key', 'super_admin')->first();

    if (! $group) {
        $this->error(__('admin.commands.run_seeder_first'));

        return 1;
    }

    $user->forceFill([
        'primary_group_id' => $group->getKey(),
        'is_admin' => true,
        'status' => 'active',
    ])->save();

    app(PermissionResolver::class)->invalidate();

    $this->info(__('admin.commands.promoted', ['email' => $user->email]));

    return 0;
})->purpose(__('admin.commands.promote_purpose'));
