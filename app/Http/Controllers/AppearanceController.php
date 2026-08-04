<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppearanceController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mode' => [
                'required',
                'string',
                Rule::in(config('appearance.appearance_modes', ['light', 'dark', 'system'])),
            ],
        ]);

        $request->session()->put('appearance_mode', $validated['mode']);

        if ($request->user()) {
            $request->user()->forceFill(['appearance_mode' => $validated['mode']])->save();
        }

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
