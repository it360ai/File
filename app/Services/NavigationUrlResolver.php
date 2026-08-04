<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PublicNavigation;
use Illuminate\Support\Facades\Route;

class NavigationUrlResolver
{
    public function resolve(PublicNavigation $item): ?string
    {
        return match ($item->url_type) {
            'route' => $this->routeUrl($item->route_name),
            'internal_path' => $this->internalPath($item->url_value),
            'external_url' => $this->externalUrl($item->url_value),
            'page' => $this->pageUrl($item->url_value),
            default => null,
        };
    }

    private function routeUrl(?string $routeName): ?string
    {
        if (! $routeName || ! Route::has($routeName)) {
            return null;
        }

        return route($routeName);
    }

    private function internalPath(?string $path): ?string
    {
        if (! $path || ! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return null;
        }

        return url($path);
    }

    private function externalUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }

    private function pageUrl(?string $pageKey): ?string
    {
        if (! $pageKey) {
            return null;
        }

        $page = Page::query()->published()->where('key', $pageKey)->first();

        return $page ? route('pages.show', ['slug' => $page->getLocalizedSlug()]) : null;
    }
}
