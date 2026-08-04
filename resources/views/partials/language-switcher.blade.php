<form method="POST" action="{{ route('locale.switch') }}" class="compact-control">
    @csrf
    <input type="hidden" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
    <button type="submit" class="icon-button language-button" title="{{ __('languages.switch_language') }}" aria-label="{{ __('languages.switch_language') }}">
        <span class="icon-button-symbol" aria-hidden="true">@include('partials.icons.globe')</span>
        <span class="language-code">{{ __('languages.short.' . (app()->getLocale() === 'ar' ? 'en' : 'ar')) }}</span>
    </button>
</form>
