<header class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="font-bold text-xl text-indigo-600 tracking-tight">
                {{ __('common.app_name') }}
            </a>
            <nav class="hidden md:flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 text-sm font-medium">
                    {{ __('navigation.home') }}
                </a>
                <a href="#tools" class="text-gray-700 hover:text-indigo-600 text-sm font-medium">
                    {{ __('navigation.tools') }}
                </a>
            </nav>
        </div>

        <div class="flex items-center gap-4">
            @include('partials.language-switcher')

            @auth
                <a href="{{ url('/admin') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                    {{ __('navigation.dashboard') }}
                </a>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600">
                        {{ __('navigation.login') }}
                    </a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-sm font-medium px-3 py-1.5 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        {{ __('navigation.register') }}
                    </a>
                @endif
            @endauth
        </div>
    </div>
</header>
