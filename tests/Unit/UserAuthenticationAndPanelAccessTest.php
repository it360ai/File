<?php

namespace Tests\Unit;

use App\Models\User;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Tests\TestCase;

class UserAuthenticationAndPanelAccessTest extends TestCase
{
    public function test_user_implements_required_interfaces(): void
    {
        $user = new User();

        $this->assertInstanceOf(FilamentUser::class, $user);
        $this->assertInstanceOf(PasskeyUser::class, $user);
    }

    public function test_user_uses_required_fortify_traits(): void
    {
        $traits = class_uses_recursive(User::class);

        $this->assertArrayHasKey(TwoFactorAuthenticatable::class, $traits);
        $this->assertArrayHasKey(PasskeyAuthenticatable::class, $traits);
    }

    public function test_privileged_fields_are_not_mass_assignable(): void
    {
        $user = new User([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'is_admin' => true,
            'status' => 'disabled',
            'primary_group_id' => 9,
        ]);

        $this->assertNull($user->is_admin);
        $this->assertNull($user->status);
        $this->assertNull($user->primary_group_id);

        $user->is_admin = 1;
        $this->assertTrue($user->is_admin);
    }

    public function test_only_active_admin_users_can_access_admin_panel(): void
    {
        $adminPanel = (new Panel())->id('admin');
        $otherPanel = (new Panel())->id('other');

        $normal = new User();
        $normal->forceFill(['status' => 'active', 'is_admin' => false]);
        $this->assertFalse($normal->canAccessPanel($adminPanel));
        $this->assertFalse($normal->canAccessPanel($otherPanel));

        $admin = new User();
        $admin->forceFill(['status' => 'active', 'is_admin' => true]);
        $this->assertTrue($admin->canAccessPanel($adminPanel));
        $this->assertFalse($admin->canAccessPanel($otherPanel));

        $admin->status = 'disabled';
        $this->assertFalse($admin->canAccessPanel($adminPanel));
    }
}
