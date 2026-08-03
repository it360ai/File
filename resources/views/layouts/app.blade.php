@php
    $localeManager = app(\App\Support\LocaleManager::class);
    $currentLocale = app()->getLocale();
    $supportedLocale = $localeManager->supportedLocales()[$currentLocale] ?? null;

    $it360aiData = [
        'locale' => $currentLocale,
        'direction' => $localeManager->direction(),
        'phrases' => [
            'common.loading' => __('common.loading'),
            'common.error' => __('common.error'),
            'common.success' => __('common.success'),
            'messages.confirm' => __('messages.confirm'),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $supportedLocale['html_lang'] ?? $currentLocale }}" dir="{{ $localeManager->direction() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? __('common.app_name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/json" id="it360ai-data">{!! json_encode(
        $it360aiData,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    ) !!}</script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col font-sans antialiased">
    @include('partials.header')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
