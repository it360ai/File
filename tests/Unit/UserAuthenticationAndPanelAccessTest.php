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

    public function test_is_admin_is_cast_to_boolean_and_not_mass_assignable(): void
    {
        $user = new User(['name' => 'John', 'email' => 'john@example.com', 'is_admin' => true]);

        // is_admin should not be fillable via mass assignment
        $this->assertNull($user->is_admin);

        $user->is_admin = 1;
        $this->assertIsBool($user->is_admin);
        $this->assertTrue($user->is_admin);
    }

    public function test_can_access_panel_rules(): void
    {
        $adminPanel = new Panel();
        $adminPanel->id('admin');

        $otherPanel = new Panel();
        $otherPanel->id('other');

        $user = new User();
        $user->is_admin = false;

        // Non-admin panel is forbidden
        $this->assertFalse($user->canAccessPanel($otherPanel));

        // Local environment allows access for local dev
        $this->app->detectEnvironment(fn () => 'local');
        $this->assertTrue($user->canAccessPanel($adminPanel));

        // Production environment requires is_admin === true
        $this->app->detectEnvironment(fn () => 'production');
        $this->assertFalse($user->canAccessPanel($adminPanel));

        $adminUser = new User();
        $adminUser->is_admin = true;
        $this->assertTrue($adminUser->canAccessPanel($adminPanel));
    }
}
