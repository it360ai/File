@if (($appearanceSettings['footer_enabled'] ?? true))
<footer class="site-footer">
    <div class="site-container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">{{ __('common.brand_mark') }}</span>
                <span class="brand-name">{{ $siteName }}</span>
            </a>
            <p>{{ $appearanceService->localized('footer_description') }}</p>
        </div>

        <nav class="footer-navigation" aria-label="{{ __('navigation.footer_navigation') }}">
            @foreach ($navigationItems as $item)
                @if ($item->resolvedUrl())
                    <div class="footer-navigation-column">
                        <a class="footer-navigation-title" href="{{ $item->resolvedUrl() }}" @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $item->getLocalizedTitle() }}</a>
                        @foreach ($item->children as $child)
                            <a href="{{ $child->resolvedUrl() }}" @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $child->getLocalizedTitle() }}</a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="footer-controls">
            @if (($appearanceSettings['footer_show_language'] ?? true))
                @include('partials.language-switcher')
            @endif
            @if (($appearanceSettings['footer_show_appearance'] ?? true))
                @include('partials.appearance-switcher')
            @endif
        </div>
    </div>
    <div class="site-container footer-bottom">
        <span>{{ $appearanceService->localized('footer_copyright') }}</span>
        <div class="social-links">
            @foreach (($appearanceSettings['social_links'] ?? []) as $network => $url)
                @if (filter_var($url, FILTER_VALIDATE_URL))
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer nofollow">{{ __('appearance.social.' . $network) }}</a>
                @endif
            @endforeach
        </div>
    </div>
</footer>
@endif
