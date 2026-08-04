<?php

namespace App\Models;

use App\Services\AppearanceService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'type',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'action_label_ar',
        'action_label_en',
        'action_url',
        'sort_order',
        'is_enabled',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_enabled' => 'boolean',
            'settings' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (HomepageSection $section): void {
            if (! in_array($section->type, config('appearance.homepage_section_types', []), true)) {
                throw ValidationException::withMessages(['type' => __('appearance.homepage.errors.invalid_type')]);
            }

            $url = trim((string) $section->action_url);
            if ($url !== '' && ! str_starts_with($url, '#') && (! str_starts_with($url, '/') || str_starts_with($url, '//'))) {
                throw ValidationException::withMessages(['action_url' => __('appearance.homepage.errors.invalid_action_url')]);
            }
        });

        static::saved(fn (): mixed => app(AppearanceService::class)->clearCache());
        static::deleted(fn (): mixed => app(AppearanceService::class)->clearCache());
    }

    public function getLocalizedTitle(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->title_en ?: $this->title_ar)
            : ($this->title_ar ?: $this->title_en);
    }

    public function getLocalizedDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->description_en ?: $this->description_ar)
            : ($this->description_ar ?: $this->description_en);
    }

    public function resolvedActionUrl(): ?string
    {
        $url = trim((string) $this->action_url);

        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, '#')) {
            return $url;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return url($url);
        }

        return null;
    }

    public function getLocalizedActionLabel(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->action_label_en ?: $this->action_label_ar)
            : ($this->action_label_ar ?: $this->action_label_en);
    }
}
