@extends('dashboard.layouts.dashboard')
@section('title', __('account.preferences'))
@section('dashboard-content')
<div class="dashboard-heading"><span class="eyebrow">{{ __('account.title') }}</span><h1>{{ __('account.preferences') }}</h1><p>{{ __('account.preferences_description') }}</p></div>
<form method="POST" action="{{ route('dashboard.preferences.update') }}" class="dashboard-form-card form-stack">@csrf
    <div class="field-group"><label for="locale">{{ __('account.preferred_language') }}</label><select id="locale" name="locale"><option value="ar" @selected(old('locale', $user->locale) === 'ar')>{{ __('languages.arabic') }}</option><option value="en" @selected(old('locale', $user->locale) === 'en')>{{ __('languages.english') }}</option></select></div>
    <div class="field-group"><label for="timezone">{{ __('account.timezone') }}</label><select id="timezone" name="timezone">@foreach ($timezones as $timezone)<option value="{{ $timezone }}" @selected(old('timezone', $user->timezone) === $timezone)>{{ $timezone }}</option>@endforeach</select></div>
    <div class="field-group"><label for="appearance_mode">{{ __('appearance.switcher.label') }}</label><select id="appearance_mode" name="appearance_mode">@foreach (['light','dark','system'] as $mode)<option value="{{ $mode }}" @selected(old('appearance_mode', $user->appearance_mode) === $mode)>{{ __('appearance.modes.' . $mode) }}</option>@endforeach</select></div>
    <button class="button button-primary" type="submit">{{ __('common.save') }}</button>
</form>
@endsection
