<div class="language-switcher">
    <form action="{{ route('locale.switch') }}" method="POST" class="inline-flex items-center gap-2">
        @csrf
        <label for="locale-select" class="sr-only">{{ __('languages.switch_language') }}</label>
        <select id="locale-select" name="locale" onchange="this.form.submit()" class="bg-gray-100 text-gray-800 text-sm rounded-md px-2 py-1 border border-gray-300 cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @foreach(app(\App\Support\LocaleManager::class)->supportedLocales() as $code => $info)
                <option value="{{ $code }}" {{ app()->getLocale() === $code ? 'selected' : '' }}>
                    {{ $info['native_name'] }}
                </option>
            @endforeach
        </select>
    </form>
</div>
