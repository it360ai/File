<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse as PasskeyLoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class PasskeyLoginResponse implements PasskeyLoginResponseContract
{
    public function toResponse($request): Response
    {
        /** @var Request $request */
        /** @var User $user */
        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->save();

        $target = match (true) {
            $user->isAdminUser() => url('/admin'),
            $user->hasPermission('account.access_dashboard') => route('dashboard'),
            default => route('home'),
        };

        if ($request->wantsJson()) {
            return new JsonResponse(['redirect' => $target]);
        }

        return new RedirectResponse($target);
    }
}
