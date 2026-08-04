<?php

namespace App\Providers;

use App\Http\Responses\PasskeyLoginResponse;
use App\Models\User;
use App\Services\AppearanceService;
use App\Services\HtmlSanitizer;
use App\Services\NavigationUrlResolver;
use App\Services\PermissionResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse as PasskeyLoginResponseContract;
use Laravel\Passkeys\Passkey;
use Laravel\Passkeys\Passkeys;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PermissionResolver::class);
        $this->app->singleton(AppearanceService::class);
        $this->app->singleton(NavigationUrlResolver::class);
        $this->app->singleton(HtmlSanitizer::class);
        $this->app->singleton(PasskeyLoginResponseContract::class, PasskeyLoginResponse::class);
    }

    public function boot(): void
    {
        Passkeys::authorizeLoginUsing(
            fn (Request $request, $user, Passkey $passkey): bool => $user instanceof User && $user->isActive(),
        );

        foreach (array_keys(config('permissions.definitions', [])) as $permissionKey) {
            Gate::define(
                $permissionKey,
                fn (User $user): bool => $user->hasPermission($permissionKey),
            );
        }
    }
}
