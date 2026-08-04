<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        $user->forceFill(['last_login_at' => now()])->save();

        if ($user->isAdminUser()) {
            return redirect()->to('/admin');
        }

        if ($user->hasPermission('account.access_dashboard')) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('home');
    }
}
