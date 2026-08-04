<?php

namespace App\Models;

use App\Services\AppearanceService;
use App\Services\NavigationUrlResolver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

class PublicNavigation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_ar',
        'title_en',
        'location',
        'url_type',
        'route_name',
        'url_value',
        'icon',
        'parent_id',
        'sort_order',
        'is_enabled',
        'show_for_guests',
        'show_for_users',
        'open_in_new_tab',
        'required_permission',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_enabled' => 'boolean',
            'show_for_guests' => 'boolean',
            'show_for_users' => 'boolean',
            'open_in_new_tab' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (PublicNavigation $item): void {
            if (! in_array($item->url_type, config('appearance.navigation_url_types', []), true)
                || ! in_array($item->location, config('appearance.navigation_locations', []), true)) {
                throw ValidationException::withMessages(['url_type' => __('appearance.navigation.errors.unsafe_destination')]);
            }

            $valid = match ($item->url_type) {
                'route' => filled($item->route_name) && Route::has((string) $item->route_name),
                'internal_path' => filled($item->url_value) && str_starts_with((string) $item->url_value, '/') && ! str_starts_with((string) $item->url_value, '//'),
                'external_url' => filled($item->url_value)
                    && filter_var($item->url_value, FILTER_VALIDATE_URL)
                    && in_array(strtolower((string) parse_url((string) $item->url_value, PHP_URL_SCHEME)), ['http', 'https'], true),
                'page' => filled($item->url_value) && Page::query()->where('key', $item->url_value)->exists(),
                default => false,
            };

            if (! $valid || ($item->exists && (int) $item->parent_id === (int) $item->getKey())) {
                throw ValidationException::withMessages(['url_value' => __('appearance.navigation.errors.unsafe_destination')]);
            }

            if (filled($item->required_permission)
                && ! Permission::query()->where('key', $item->required_permission)->exists()) {
                throw ValidationException::withMessages(['required_permission' => __('appearance.navigation.errors.invalid_permission')]);
            }

            if ($item->parent_id && $item->wouldCreateParentCycle()) {
                throw ValidationException::withMessages(['parent_id' => __('appearance.navigation.errors.parent_cycle')]);
            }
        });

        static::saved(fn (): mixed => app(AppearanceService::class)->clearCache());
        static::deleted(fn (): mixed => app(AppearanceService::class)->clearCache());
    }


    private function wouldCreateParentCycle(): bool
    {
        $visited = [];
        $parentId = (int) $this->parent_id;
        $selfId = (int) $this->getKey();

        for ($depth = 0; $parentId > 0 && $depth < 100; $depth++) {
            if (($selfId > 0 && $parentId === $selfId) || isset($visited[$parentId])) {
                return true;
            }

            $visited[$parentId] = true;
            $parentId = (int) static::query()->whereKey($parentId)->value('parent_id');
        }

        return $parentId > 0;
    }

    public function getLocalizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en'
            ? ($this->title_en ?: $this->title_ar)
            : ($this->title_ar ?: $this->title_en);
    }

    public function resolvedUrl(): ?string
    {
        return app(NavigationUrlResolver::class)->resolve($this);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(PublicNavigation::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(PublicNavigation::class, 'parent_id')
            ->where('is_enabled', true)
            ->orderBy('sort_order');
    }
}
