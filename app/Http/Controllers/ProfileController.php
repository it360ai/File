<?php

namespace App\Http\Controllers;

use DateTimeZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:80',
                'regex:/^[\pL\pN._-]+$/u',
                Rule::unique('users', 'username')->ignore($user->getKey()),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar_path;
            $newAvatar = $request->file('avatar')->store('avatars', 'public');

            $user->avatar_path = $newAvatar;

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        $user->name = $validated['name'];
        $user->display_name = $validated['display_name'] ?: null;
        $user->username = Str::lower($validated['username']);
        $user->save();

        return back()->with('status', __('account.profile_updated'));
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'locale' => ['required', Rule::in(array_keys(config('locales.supported', [])))],
            'timezone' => ['required', Rule::in(DateTimeZone::listIdentifiers())],
            'appearance_mode' => [
                'required',
                Rule::in(config('appearance.appearance_modes', ['light', 'dark', 'system'])),
            ],
        ]);

        $user->forceFill($validated)->save();

        $request->session()->put('locale', $validated['locale']);
        $request->session()->put('appearance_mode', $validated['appearance_mode']);
        app()->setLocale($validated['locale']);

        return back()->with('status', __('account.preferences_updated'));
    }
}
