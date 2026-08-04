<div class="mb-5 flex justify-center">
    <form method="POST" action="{{ route('locale.switch') }}">
        @csrf
        <input type="hidden" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
        <button type="submit" class="it360ai-admin-action">
            <x-filament::icon icon="heroicon-o-language" class="h-5 w-5" />
            <span>{{ __('languages.switch_language') }}</span>
        </button>
    </form>
</div>
