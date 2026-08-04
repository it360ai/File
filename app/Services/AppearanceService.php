<?php

namespace App\Services;

use App\Models\AppearanceSetting;
use App\Models\HomepageSection;
use App\Models\PublicNavigation;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AppearanceService
{
    public function defaults(): array
    {
        return [
            ...config('appearance.defaults', []),
            'site_description_ar' => trans('appearance.defaults.site_description', locale: 'ar'),
            'site_description_en' => trans('appearance.defaults.site_description', locale: 'en'),
            'footer_description_ar' => trans('appearance.defaults.footer_description', locale: 'ar'),
            'footer_description_en' => trans('appearance.defaults.footer_description', locale: 'en'),
            'footer_copyright_ar' => trans('appearance.defaults.copyright', ['year' => date('Y')], 'ar'),
            'footer_copyright_en' => trans('appearance.defaults.copyright', ['year' => date('Y')], 'en'),
        ];
    }

    public function settings(): array
    {
        return Cache::remember('it360ai.appearance.settings', now()->addHour(), function (): array {
            $defaults = $this->defaults();

            if (! Schema::hasTable('appearance_settings')) {
                return $defaults;
            }

            $record = AppearanceSetting::query()->where('key', 'default')->first();

            if (! $record) {
                return $defaults;
            }

            return array_replace($defaults, $record->toArray());
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settings()[$key] ?? $default;
    }

    public function localized(string $baseKey, ?string $locale = null, mixed $default = null): mixed
    {
        $locale ??= app()->getLocale();
        $value = $this->get("{$baseKey}_{$locale}");

        if (filled($value)) {
            return $value;
        }

        $fallback = $locale === 'en' ? 'ar' : 'en';

        return $this->get("{$baseKey}_{$fallback}", $default);
    }

    /**
     * @return Collection<int, PublicNavigation>
     */
    public function navigationItems(?User $user, string $location = 'header'): Collection
    {
        if (! Schema::hasTable('public_navigations')) {
            return collect();
        }

        $items = Cache::remember(
            "it360ai.appearance.navigation.{$location}",
            now()->addHour(),
            fn (): Collection => PublicNavigation::query()
                ->where('is_enabled', true)
                ->whereNull('parent_id')
                ->whereIn('location', [$location, 'both'])
                ->with(['children' => fn ($query) => $query->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get(),
        );

        return $items
            ->map(function (PublicNavigation $item): PublicNavigation {
                $copy = $item->replicate();
                $copy->setRawAttributes($item->getAttributes(), true);
                $copy->setRelation(
                    'children',
                    $item->children->map(function (PublicNavigation $child): PublicNavigation {
                        $childCopy = $child->replicate();
                        $childCopy->setRawAttributes($child->getAttributes(), true);

                        return $childCopy;
                    }),
                );

                return $copy;
            })
            ->filter(fn (PublicNavigation $item): bool => $this->navigationVisibleTo($item, $user) && filled($item->resolvedUrl()))
            ->map(function (PublicNavigation $item) use ($user): PublicNavigation {
                $item->setRelation(
                    'children',
                    $item->children
                        ->filter(fn (PublicNavigation $child): bool => $this->navigationVisibleTo($child, $user) && filled($child->resolvedUrl()))
                        ->values(),
                );

                return $item;
            })
            ->values();
    }

    /**
     * @return Collection<int, HomepageSection>
     */
    public function homepageSections(): Collection
    {
        if (! Schema::hasTable('homepage_sections')) {
            return collect();
        }

        return Cache::remember(
            'it360ai.appearance.homepage-sections',
            now()->addHour(),
            fn (): Collection => HomepageSection::query()
                ->where('is_enabled', true)
                ->orderBy('sort_order')
                ->get(),
        );
    }

    public function clearCache(): void
    {
        Cache::forget('it360ai.appearance.settings');
        Cache::forget('it360ai.appearance.navigation.header');
        Cache::forget('it360ai.appearance.navigation.footer');
        Cache::forget('it360ai.appearance.homepage-sections');
    }

    private function navigationVisibleTo(PublicNavigation $item, ?User $user): bool
    {
        if ($user && ! $item->show_for_users) {
            return false;
        }

        if (! $user && ! $item->show_for_guests) {
            return false;
        }

        if (filled($item->required_permission)) {
            return app(PermissionResolver::class)
                ->hasPermission($user, (string) $item->required_permission);
        }

        return true;
    }
}
