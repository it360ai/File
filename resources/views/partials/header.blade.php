@if (($appearanceSettings['header_enabled'] ?? true))
<header class="site-header {{ ($appearanceSettings['header_sticky'] ?? true) ? 'is-sticky' : '' }}">
    <div class="site-container header-inner">
        @if (($appearanceSettings['header_show_logo'] ?? true))
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteName }}">
                @if (! empty($appearanceSettings['logo_light']) || ! empty($appearanceSettings['logo_dark']))
                    @if (! empty($appearanceSettings['logo_light']))
                        <img class="brand-logo brand-logo-light" src="{{ asset('storage/' . $appearanceSettings['logo_light']) }}" alt="{{ $siteName }}">
                    @endif
                    @if (! empty($appearanceSettings['logo_dark']))
                        <img class="brand-logo brand-logo-dark" src="{{ asset('storage/' . $appearanceSettings['logo_dark']) }}" alt="{{ $siteName }}">
                    @endif
                @else
                    <span class="brand-mark" aria-hidden="true">{{ __('common.brand_mark') }}</span>
                    <span class="brand-name">{{ $siteName }}</span>
                @endif
            </a>
        @endif

        @if (($appearanceSettings['header_show_nav'] ?? true))
            <nav class="desktop-nav" aria-label="{{ __('navigation.primary_navigation') }}">
                @forelse ($navigationItems as $item)
                    @if ($item->resolvedUrl())
                        @if ($item->children->isNotEmpty())
                            <div class="nav-dropdown">
                                <a class="nav-link nav-link-parent" href="{{ $item->resolvedUrl() }}" @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $item->getLocalizedTitle() }}
                                    <span class="nav-chevron" aria-hidden="true">⌄</span>
                                </a>
                                <div class="nav-dropdown-menu">
                                    @foreach ($item->children as $child)
                                        <a href="{{ $child->resolvedUrl() }}" @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $child->getLocalizedTitle() }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a class="nav-link" href="{{ $item->resolvedUrl() }}" @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                {{ $item->getLocalizedTitle() }}
                            </a>
                        @endif
                    @endif
                @empty
                    <a class="nav-link" href="{{ route('home') }}">{{ __('navigation.home') }}</a>
                    <a class="nav-link" href="{{ route('home') }}#tools">{{ __('navigation.tools') }}</a>
                @endforelse
            </nav>
        @endif

        <div class="header-actions">
            @if (($appearanceSettings['header_show_language_switcher'] ?? true))
                @include('partials.language-switcher')
            @endif
            @if (($appearanceSettings['header_show_appearance_switcher'] ?? true))
                @include('partials.appearance-switcher')
            @endif

            @if (($appearanceSettings['header_show_account'] ?? true))
                @auth
                    <a class="button button-ghost header-account" href="{{ auth()->user()->isAdminUser() ? url('/admin') : route('dashboard') }}">
                        <span class="button-icon" aria-hidden="true">@include('partials.icons.user')</span>
                        <span>{{ auth()->user()->isAdminUser() ? __('navigation.admin_panel') : __('navigation.dashboard') }}</span>
                    </a>
                @else
                    @if (Route::has('login'))
                        <a class="button button-ghost header-login" href="{{ route('login') }}">{{ __('navigation.login') }}</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="button button-primary header-register" href="{{ route('register') }}">{{ __('navigation.register') }}</a>
                    @endif
                @endauth
            @endif

            <button class="mobile-menu-button" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-navigation" aria-label="{{ __('navigation.open_menu') }}">
                <span aria-hidden="true">@include('partials.icons.menu')</span>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" class="mobile-navigation" data-mobile-menu hidden>
        <div class="site-container mobile-navigation-inner">
            @forelse ($navigationItems as $item)
                @if ($item->resolvedUrl())
                    <a class="mobile-nav-link" href="{{ $item->resolvedUrl() }}" @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $item->getLocalizedTitle() }}</a>
                    @foreach ($item->children as $child)
                        <a class="mobile-nav-link mobile-nav-child" href="{{ $child->resolvedUrl() }}" @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>{{ $child->getLocalizedTitle() }}</a>
                    @endforeach
                @endif
            @empty
                <a class="mobile-nav-link" href="{{ route('home') }}">{{ __('navigation.home') }}</a>
                <a class="mobile-nav-link" href="{{ route('home') }}#tools">{{ __('navigation.tools') }}</a>
            @endforelse
            @auth
                <a class="mobile-nav-link" href="{{ auth()->user()->isAdminUser() ? url('/admin') : route('dashboard') }}">{{ auth()->user()->isAdminUser() ? __('navigation.admin_panel') : __('navigation.dashboard') }}</a>
            @else
                <a class="mobile-nav-link" href="{{ route('login') }}">{{ __('navigation.login') }}</a>
                <a class="mobile-nav-link" href="{{ route('register') }}">{{ __('navigation.register') }}</a>
            @endauth
        </div>
    </div>
</header>
@endif
