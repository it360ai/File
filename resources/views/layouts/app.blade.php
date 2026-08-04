@php
    $localeManager = app(\App\Support\LocaleManager::class);
    $appearanceService = app(\App\Services\AppearanceService::class);
    $currentUser = auth()->user();
    $headerNavigation = $appearanceService->navigationItems($currentUser, 'header');
    $footerNavigation = $appearanceService->navigationItems($currentUser, 'footer');
    $siteName = $appearanceSettings['site_name'] ?? __('common.app_name');
    $pageTitle = trim($__env->yieldContent('title'));
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: $appearanceService->localized('site_description');
@endphp
<!DOCTYPE html>
<html lang="{{ $localeManager->current() }}" dir="{{ $localeManager->direction() }}" data-appearance="{{ $appearanceMode ?? 'system' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="color-scheme" content="light dark">
    <title>{{ $pageTitle !== '' ? $pageTitle . ' — ' . $siteName : $siteName }}</title>
    @if (! empty($appearanceSettings['favicon']))
        <link rel="icon" href="{{ asset('storage/' . $appearanceSettings['favicon']) }}">
    @endif
    <link rel="stylesheet" href="{{ route('appearance.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-body">
    <a class="skip-link" href="#main-content">{{ __('common.skip_to_content') }}</a>

    @include('partials.header', ['navigationItems' => $headerNavigation])

    @if (session('status'))
        <div class="flash-wrap"><div class="flash flash-success" role="status">{{ session('status') }}</div></div>
    @endif
    @if (session('error'))
        <div class="flash-wrap"><div class="flash flash-error" role="alert">{{ session('error') }}</div></div>
    @endif

    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    @include('partials.footer', ['navigationItems' => $footerNavigation])

    <script type="application/json" id="it360ai-data">{!! json_encode([
        'locale' => $localeManager->current(),
        'direction' => $localeManager->direction(),
        'appearance' => $appearanceMode ?? 'system',
        'phrases' => [
            'common.loading' => __('common.loading'),
            'common.error' => __('common.error'),
            'common.success' => __('common.success'),
            'messages.confirm' => __('messages.confirm'),
            'navigation.open_menu' => __('navigation.open_menu'),
            'navigation.close_menu' => __('navigation.close_menu'),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @stack('scripts')
</body>
</html>
