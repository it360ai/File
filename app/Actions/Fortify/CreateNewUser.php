<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\UserGroup;
use App\Services\PermissionResolver;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * @param array<string, string> $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:80',
                'regex:/^[\pL\pN._-]+$/u',
                Rule::unique(User::class),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        $primaryGroupId = null;

        if (Schema::hasTable('user_groups')) {
            $primaryGroupId = UserGroup::query()
                ->where('key', 'registered')
                ->where('is_enabled', true)
                ->value('id');
        }

        $locale = session('locale', config('locales.default', 'ar'));

        $user = new User();
        $user->forceFill([
            'name' => $input['name'],
            'display_name' => $input['name'],
            'username' => Str::lower($input['username']),
            'email' => Str::lower($input['email']),
            'password' => Hash::make($input['password']),
            'locale' => in_array($locale, array_keys(config('locales.supported', [])), true)
                ? $locale
                : config('locales.default', 'ar'),
            'timezone' => 'UTC',
            'appearance_mode' => 'system',
            'status' => 'active',
            'primary_group_id' => $primaryGroupId,
        ])->save();

        app(PermissionResolver::class)->invalidate();

        return $user;
    }
}
