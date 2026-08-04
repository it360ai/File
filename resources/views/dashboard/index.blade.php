@extends('dashboard.layouts.dashboard')
@section('title', __('account.dashboard_title'))
@section('dashboard-content')
<div class="dashboard-heading"><span class="eyebrow">{{ __('account.title') }}</span><h1>{{ __('account.welcome', ['name' => $user->display_name ?: $user->name]) }}</h1><p>{{ __('account.dashboard_description') }}</p></div>
<div class="account-stat-grid">
    <article class="account-stat"><span>{{ __('account.account_status') }}</span><strong>{{ __('account.status.' . $user->status) }}</strong></article>
    <article class="account-stat"><span>{{ __('account.primary_group') }}</span><strong>{{ $user->primaryGroup?->getLocalizedName() ?? __('common.none') }}</strong></article>
    <article class="account-stat"><span>{{ __('account.last_login') }}</span><strong>{{ $user->last_login_at?->diffForHumans() ?? __('account.never') }}</strong></article>
</div>
<div class="dashboard-card-grid">
    @if ($user->hasPermission('account.edit_profile'))
        <a class="dashboard-card" href="{{ route('dashboard.profile') }}"><span class="dashboard-card-icon">@include('partials.icons.user')</span><h2>{{ __('account.profile_information') }}</h2><p>{{ __('account.profile_description') }}</p></a>
    @endif
    @if ($user->hasPermission('account.manage_security'))
        <a class="dashboard-card" href="{{ route('dashboard.security') }}"><span class="dashboard-card-icon">@include('partials.icons.shield')</span><h2>{{ __('account.security') }}</h2><p>{{ __('account.security_description') }}</p></a>
    @endif
    <a class="dashboard-card" href="{{ route('dashboard.preferences') }}"><span class="dashboard-card-icon">@include('partials.icons.settings')</span><h2>{{ __('account.preferences') }}</h2><p>{{ __('account.preferences_description') }}</p></a>
</div>
@endsection
