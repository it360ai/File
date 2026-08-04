@extends('dashboard.layouts.dashboard')
@section('title', __('account.profile_information'))
@section('dashboard-content')
<div class="dashboard-heading"><span class="eyebrow">{{ __('account.title') }}</span><h1>{{ __('account.profile_information') }}</h1><p>{{ __('account.profile_description') }}</p></div>
<form method="POST" action="{{ route('dashboard.profile.update') }}" enctype="multipart/form-data" class="dashboard-form-card form-stack">@csrf
    <div class="field-grid">
        <div class="field-group"><label for="name">{{ __('auth.name') }}</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
        <div class="field-group"><label for="display_name">{{ __('account.display_name') }}</label><input id="display_name" name="display_name" value="{{ old('display_name', $user->display_name) }}"></div>
    </div>
    <div class="field-group"><label for="username">{{ __('account.username') }}</label><input id="username" name="username" value="{{ old('username', $user->username) }}" required></div>
    <div class="field-group"><label for="avatar">{{ __('account.avatar') }}</label><input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"><small>{{ __('account.avatar_hint') }}</small></div>
    <button class="button button-primary" type="submit">{{ __('account.update_profile') }}</button>
</form>
@endsection
