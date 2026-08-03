<?php

namespace App\Http\Middleware;

use App\Support\LocaleManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function __construct(
        protected LocaleManager $localeManager
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        // 1. Authenticated user locale, when supported
        if (Auth::check() && Auth::user()->locale) {
            $userLocale = (string) Auth::user()->locale;
            if ($this->localeManager->isSupported($userLocale)) {
                $locale = $userLocale;
            }
        }

        // 2. Session locale, when supported
        if (!$locale && $request->hasSession() && $request->session()->has('locale')) {
            $sessionLocale = (string) $request->session()->get('locale');
            if ($this->localeManager->isSupported($sessionLocale)) {
                $locale = $sessionLocale;
            }
        }

        // 3. Fallback to default configured locale
        if (!$locale || !$this->localeManager->isSupported($locale)) {
            $locale = $this->localeManager->default();
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
