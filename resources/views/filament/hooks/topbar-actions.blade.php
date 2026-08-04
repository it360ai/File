<div class="it360ai-admin-actions">
    <a class="it360ai-admin-action" href="{{ route('home') }}" target="_blank" rel="noopener">
        <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="h-5 w-5" />
        <span class="hidden lg:inline">{{ __('admin.actions.view_site') }}</span>
    </a>

    <form method="POST" action="{{ route('locale.switch') }}">
        @csrf
        <input type="hidden" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
        <button type="submit" class="it360ai-admin-action" title="{{ __('admin.actions.switch_language') }}">
            <x-filament::icon icon="heroicon-o-language" class="h-5 w-5" />
            <span>{{ __('languages.short.' . (app()->getLocale() === 'ar' ? 'en' : 'ar')) }}</span>
        </button>
    </form>
</div>
