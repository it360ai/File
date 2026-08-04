<?php

namespace App\Models;

use App\Services\AppearanceService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class AppearanceSetting extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'key'];

    protected function casts(): array
    {
        return [
            'container_width' => 'integer',
            'border_radius' => 'integer',
            'header_enabled' => 'boolean',
            'header_sticky' => 'boolean',
            'header_show_logo' => 'boolean',
            'header_show_nav' => 'boolean',
            'header_show_account' => 'boolean',
            'header_show_language_switcher' => 'boolean',
            'header_show_appearance_switcher' => 'boolean',
            'footer_enabled' => 'boolean',
            'footer_show_language' => 'boolean',
            'footer_show_appearance' => 'boolean',
            'social_links' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (AppearanceSetting $setting): void {
            if (! preg_match('/^#[0-9a-fA-F]{6}$/', (string) $setting->primary_color)
                || ! preg_match('/^#[0-9a-fA-F]{6}$/', (string) $setting->accent_color)) {
                throw ValidationException::withMessages(['primary_color' => __('appearance.errors.invalid_color')]);
            }

            if (! in_array($setting->default_appearance, config('appearance.appearance_modes', []), true)) {
                throw ValidationException::withMessages(['default_appearance' => __('appearance.errors.invalid_mode')]);
            }

            if ((int) $setting->container_width < 960 || (int) $setting->container_width > 1920) {
                throw ValidationException::withMessages(['container_width' => __('appearance.errors.invalid_container_width')]);
            }

            if ((int) $setting->border_radius < 0 || (int) $setting->border_radius > 32) {
                throw ValidationException::withMessages(['border_radius' => __('appearance.errors.invalid_radius')]);
            }

            foreach ((array) $setting->social_links as $network => $url) {
                if (! in_array((string) $network, config('appearance.social_networks', []), true)) {
                    throw ValidationException::withMessages(['social_links' => __('appearance.errors.invalid_social_network')]);
                }
                if (blank($url)) {
                    continue;
                }

                $scheme = strtolower((string) parse_url((string) $url, PHP_URL_SCHEME));
                if (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array($scheme, ['http', 'https'], true)) {
                    throw ValidationException::withMessages(['social_links' => __('appearance.errors.invalid_social_url')]);
                }
            }
        });

        static::saved(fn (): mixed => app(AppearanceService::class)->clearCache());
        static::deleted(fn (): mixed => app(AppearanceService::class)->clearCache());
    }
}
