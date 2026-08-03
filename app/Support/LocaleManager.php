<?php

namespace App\Support;

class LocaleManager
{
    /**
     * Get all supported locales configuration array.
     */
    public function supportedLocales(): array
    {
        return config('locales.supported', []);
    }

    /**
     * Get array of supported locale codes.
     */
    public function supportedLocaleCodes(): array
    {
        return array_keys($this->supportedLocales());
    }

    /**
     * Check if a locale code is supported.
     */
    public function isSupported(string $locale): bool
    {
        return in_array($locale, $this->supportedLocaleCodes(), true);
    }

    /**
     * Get the current active application locale.
     */
    public function current(): string
    {
        return app()->getLocale();
    }

    /**
     * Get the default application locale code.
     */
    public function default(): string
    {
        return config('locales.default', 'ar');
    }

    /**
     * Get the fallback application locale code.
     */
    public function fallback(): string
    {
        return config('locales.fallback', 'en');
    }

    /**
     * Get text direction ('rtl' or 'ltr') for a locale, defaulting to current.
     */
    public function direction(?string $locale = null): string
    {
        $code = $locale ?? $this->current();

        return config("locales.supported.{$code}.direction", 'rtl');
    }

    /**
     * Check if a locale direction is RTL.
     */
    public function isRtl(?string $locale = null): bool
    {
        return $this->direction($locale) === 'rtl';
    }

    /**
     * Get native display name for a given locale code.
     */
    public function nativeName(string $locale): string
    {
        return config("locales.supported.{$locale}.native_name", $locale);
    }
}
