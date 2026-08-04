<?php

namespace App\Http\Middleware;

use App\Services\PermissionResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function __construct(private readonly PermissionResolver $permissionResolver) {}

    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (! $this->permissionResolver->hasPermission($request->user(), $permission)) {
            if (! $request->user()) {
                return redirect()->guest(route('login'));
            }

            abort(403);
        }

        return $next($request);
    }
}
