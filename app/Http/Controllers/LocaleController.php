<?php

namespace App\Http\Controllers;

use App\Support\LocaleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __construct(private readonly LocaleManager $localeManager) {}

    public function switch(Request $request): RedirectResponse
    {
        $locale = trim((string) $request->input('locale'));

        if (! $this->localeManager->isSupported($locale)) {
            return redirect()->route('home')->with('error', __('messages.invalid_locale'));
        }

        $request->session()->put('locale', $locale);

        if ($request->user()) {
            $request->user()->forceFill(['locale' => $locale])->save();
        }

        app()->setLocale($locale);

        return $this->safeBack($request);
    }

    private function safeBack(Request $request): RedirectResponse
    {
        $previous = (string) url()->previous();
        $base = rtrim((string) url('/'), '/');

        if ($previous === $base
            || str_starts_with($previous, $base . '/')
            || str_starts_with($previous, $base . '?')) {
            return redirect()->to($previous);
        }

        return redirect()->route('home');
    }
}
