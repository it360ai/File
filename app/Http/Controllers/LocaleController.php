<?php

namespace App\Http\Controllers;

use App\Support\LocaleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    public function __construct(
        protected LocaleManager $localeManager
    ) {}

    /**
     * Switch application locale safely.
     */
    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string'],
        ]);

        $locale = $validated['locale'];

        if (!$this->localeManager->isSupported($locale)) {
            return redirect()->to('/')->with('error', __('messages.invalid_locale'));
        }

        session(['locale' => $locale]);

        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->locale = $locale;
            $user->save();
        }

        app()->setLocale($locale);

        return redirect()->back(fallback: route('home'));
    }
}
