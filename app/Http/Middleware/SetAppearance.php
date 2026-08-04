<?php

namespace App\Http\Middleware;

use App\Services\AppearanceService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetAppearance
{
    public function __construct(private readonly AppearanceService $appearanceService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $allowed = config('appearance.appearance_modes', ['light', 'dark', 'system']);
        $default = (string) $this->appearanceService->get('default_appearance', 'system');
        $mode = $request->user()?->appearance_mode
            ?: ($request->hasSession() ? $request->session()->get('appearance_mode', $default) : $default);

        if (! in_array($mode, $allowed, true)) {
            $mode = 'system';
        }

        if ($request->hasSession()) {
            $request->session()->put('appearance_mode', $mode);
        }

        view()->share('appearanceMode', $mode);
        view()->share('appearanceSettings', $this->appearanceService->settings());

        return $next($request);
    }
}
